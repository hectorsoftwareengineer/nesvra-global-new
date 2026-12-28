<?php

declare(strict_types=1);

/**
 * NESVRA Blog Database & API-Ready Repository (app/data/blog.php)
 *
 * Central source of truth for all blog articles, categories, cover images,
 * SEO metadata, FAQs, and related product links. Merges core articles from
 * blog-content.php with admin overlay changes persisted in blog-posts.json.
 */

if (!function_exists('nv_blog_overlay_path')) {
    function nv_blog_overlay_path(): string
    {
        return __DIR__ . '/blog-posts.json';
    }
}

if (!function_exists('nv_blog_default_image_map')) {
    /**
     * @return array<string, string>
     */
    function nv_blog_default_image_map(): array
    {
        return [
            'Gift Cards' => 'assets/img/media/happy-customer.webp',
            'Airtime'    => 'assets/img/media/phone-hand.webp',
            'eSIM'       => 'assets/img/media/happy-traveller.webp',
            'Gaming'     => 'assets/img/media/in-flight.webp',
            'Travel'     => 'assets/img/media/travel-flight.webp',
            'Bills'      => 'assets/img/media/phone-app.webp',
            'Security'   => 'assets/img/media/security-shield.webp',
        ];
    }
}

if (!function_exists('nv_blog_default_image_for_category')) {
    function nv_blog_default_image_for_category(string $category): string
    {
        $map = nv_blog_default_image_map();
        if (isset($map[$category])) {
            return $map[$category];
        }
        foreach ($map as $catName => $imgPath) {
            if (strcasecmp($catName, trim($category)) === 0) {
                return $imgPath;
            }
        }
        return 'assets/img/media/happy-customer.webp';
    }
}

if (!function_exists('nv_blog_reset_cache')) {
    function nv_blog_reset_cache(): void
    {
        $GLOBALS['__nv_blog_cache'] = ['pub' => null, 'all' => null];
    }
}

if (!function_exists('nv_blog_read_overlay')) {
    /**
     * Reads app/data/blog-posts.json safely. Returns [] if missing or invalid.
     *
     * @return array<string, array<string, mixed>>
     */
    function nv_blog_read_overlay(): array
    {
        $path = nv_blog_overlay_path();
        if (!is_file($path)) {
            return [];
        }
        $raw = @file_get_contents($path);
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $out = [];
        foreach ($decoded as $slug => $entry) {
            if (!is_string($slug) || $slug === '' || !is_array($entry)) {
                continue;
            }
            $out[$slug] = $entry;
        }
        return $out;
    }
}

if (!function_exists('nv_blog_save_overlay')) {
    /**
     * Writes app/data/blog-posts.json atomically with LOCK_EX and clears cache.
     *
     * @param array<string, array<string, mixed>> $overlay
     */
    function nv_blog_save_overlay(array $overlay): bool
    {
        $path = nv_blog_overlay_path();
        $dir  = dirname($path);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return false;
        }
        $json = json_encode(
            $overlay,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
        if (!is_string($json)) {
            return false;
        }

        $tmp = $path . '.tmp.' . getmypid() . '.' . mt_rand(1000, 9999);
        $ok = false;
        if (@file_put_contents($tmp, $json . "\n", LOCK_EX) !== false) {
            if (@rename($tmp, $path)) {
                $ok = true;
            } else {
                @unlink($tmp);
            }
        }
        if (!$ok) {
            $ok = @file_put_contents($path, $json . "\n", LOCK_EX) !== false;
        }
        if ($ok) {
            nv_blog_reset_cache();
        }
        return $ok;
    }
}

if (!function_exists('nv_blog_normalize_status')) {
    function nv_blog_normalize_status(string $status): string
    {
        $s = strtolower(trim($status));
        if ($s === 'draft' || $s === 'in review') {
            return 'Draft';
        }
        if ($s === 'archived') {
            return 'Archived';
        }
        return 'Published';
    }
}

if (!function_exists('nv_blog_sanitize_image_path')) {
    function nv_blog_sanitize_image_path(string $candidate, string $fallback): string
    {
        $img = trim($candidate);
        $lower = strtolower($img);
        if (
            $img === ''
            || str_contains($img, '..')
            || str_starts_with($lower, 'javascript:')
            || str_starts_with($lower, 'data:')
            || str_starts_with($lower, 'vbscript:')
        ) {
            return $fallback;
        }
        return ltrim($img, '/');
    }
}

if (!function_exists('nv_blog_all')) {
    /**
     * Returns all blog articles keyed by slug, sorted newest-first (date_iso DESC, title ASC).
     * When $includeDrafts is false, only Published articles are returned.
     *
     * @return array<string, array<string, mixed>>
     */
    function nv_blog_all(bool $includeDrafts = false): array
    {
        if (!isset($GLOBALS['__nv_blog_cache']) || !is_array($GLOBALS['__nv_blog_cache'])) {
            $GLOBALS['__nv_blog_cache'] = ['pub' => null, 'all' => null];
        }
        $cacheKey = $includeDrafts ? 'all' : 'pub';
        if (is_array($GLOBALS['__nv_blog_cache'][$cacheKey] ?? null)) {
            return $GLOBALS['__nv_blog_cache'][$cacheKey];
        }

        $rawPath = __DIR__ . '/blog-content.php';
        $raw = is_file($rawPath) ? require $rawPath : [];
        if (!is_array($raw)) {
            $raw = [];
        }

        $entries = [];
        foreach ($raw as $slug => $post) {
            if (!is_array($post)) {
                continue;
            }
            $s = (string) $slug;
            $products = [];
            foreach ((array) ($post['products'] ?? []) as $href => $label) {
                $cleanHref = ltrim((string) $href, '/');
                $cleanHref = str_replace(
                    ['gift-cards/brands', 'guides/redeem-gift-card', 'help/recharge-recipient', 'help/esim-setup', 'travel/flights', 'travel/hotels'],
                    ['brands', 'guides', 'help', 'esim-setup', 'flights', 'hotels'],
                    $cleanHref
                );
                $products[$cleanHref] = (string) $label;
            }
            $cat = (string) ($post['category'] ?? 'Guides');
            $entries[$s] = [
                'slug'      => $s,
                'title'     => (string) ($post['title'] ?? ''),
                'category'  => $cat,
                'author'    => (string) ($post['author'] ?? 'NESVRA Editorial Team'),
                'date_iso'  => (string) ($post['date'] ?? '2026-11-01'),
                'read_mins' => max(1, (int) ($post['read'] ?? 5)),
                'status'    => 'Published',
                'image'     => nv_blog_default_image_for_category($cat),
                'excerpt'   => (string) ($post['excerpt'] ?? ''),
                'seo_title' => (string) ($post['seo_title'] ?? ($post['title'] ?? '')),
                'meta'      => (string) ($post['meta'] ?? ($post['excerpt'] ?? '')),
                'body'      => (string) ($post['body'] ?? ''),
                'faqs'      => (array) ($post['faqs'] ?? []),
                'products'  => $products,
                'related'   => (array) ($post['related'] ?? []),
                'source'    => 'core',
                'deleted'   => false,
            ];
        }

        $overlay = nv_blog_read_overlay();
        $mergeFields = [
            'title', 'category', 'author', 'date_iso', 'read_mins', 'status',
            'image', 'excerpt', 'seo_title', 'meta', 'body', 'faqs', 'products', 'related',
        ];
        foreach ($overlay as $slug => $ov) {
            if (!empty($ov['deleted'])) {
                unset($entries[$slug]);
                continue;
            }
            $isExisting = isset($entries[$slug]);
            $base = $isExisting ? $entries[$slug] : [
                'slug'      => $slug,
                'title'     => '',
                'category'  => 'Guides',
                'author'    => 'NESVRA Editorial Team',
                'date_iso'  => date('Y-m-d'),
                'read_mins' => 5,
                'status'    => 'Published',
                'image'     => '',
                'excerpt'   => '',
                'seo_title' => '',
                'meta'      => '',
                'body'      => '',
                'faqs'      => [],
                'products'  => [],
                'related'   => [],
                'source'    => 'admin',
                'deleted'   => false,
            ];

            foreach ($mergeFields as $field) {
                if (!array_key_exists($field, $ov)) {
                    continue;
                }
                if ($field === 'image' && trim((string) $ov['image']) === '') {
                    continue;
                }
                $base[$field] = $ov[$field];
            }
            if (isset($ov['date']) && !isset($ov['date_iso'])) {
                $base['date_iso'] = (string) $ov['date'];
            }
            if (isset($ov['read']) && !isset($ov['read_mins'])) {
                $base['read_mins'] = max(1, (int) $ov['read']);
            }
            $base['source'] = $isExisting ? 'core' : 'admin';
            $base['deleted'] = false;
            $entries[$slug] = $base;
        }

        $all = [];
        foreach ($entries as $slug => $post) {
            $cat = trim((string) ($post['category'] ?? 'Guides'));
            if ($cat === '') {
                $cat = 'Guides';
            }
            $title = (string) ($post['title'] ?? '');
            $excerpt = (string) ($post['excerpt'] ?? '');
            $ts = strtotime((string) ($post['date_iso'] ?? 'now')) ?: time();
            $readMins = max(1, (int) ($post['read_mins'] ?? 5));
            $status = nv_blog_normalize_status((string) ($post['status'] ?? 'Published'));
            $defaultImg = nv_blog_default_image_for_category($cat);
            $img = nv_blog_sanitize_image_path((string) ($post['image'] ?? ''), $defaultImg);

            $all[$slug] = [
                'slug'      => $slug,
                'title'     => $title,
                'cat'       => $cat,
                'category'  => $cat,
                'author'    => trim((string) ($post['author'] ?? '')) !== '' ? (string) $post['author'] : 'NESVRA Editorial Team',
                'date_iso'  => date('Y-m-d', $ts),
                'date'      => date('M d, Y', $ts),
                'read_mins' => $readMins,
                'read'      => $readMins . ' min read',
                'excerpt'   => $excerpt,
                'seo_title' => trim((string) ($post['seo_title'] ?? '')) !== '' ? (string) $post['seo_title'] : $title,
                'meta'      => trim((string) ($post['meta'] ?? '')) !== '' ? (string) $post['meta'] : $excerpt,
                'image'     => $img,
                'alt'       => $title !== '' ? $title : 'NESVRA article',
                'href'      => 'blog-post?slug=' . rawurlencode($slug),
                'body'      => (string) ($post['body'] ?? ''),
                'faqs'      => is_array($post['faqs'] ?? null) ? $post['faqs'] : [],
                'products'  => is_array($post['products'] ?? null) ? $post['products'] : [],
                'related'   => is_array($post['related'] ?? null) ? $post['related'] : [],
                'status'    => $status,
                'source'    => (string) ($post['source'] ?? 'core'),
            ];
        }

        uasort($all, static function (array $a, array $b): int {
            $cmp = strcmp((string) $b['date_iso'], (string) $a['date_iso']);
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcasecmp((string) $a['title'], (string) $b['title']);
        });

        $pub = [];
        foreach ($all as $slug => $post) {
            if (strtolower((string) $post['status']) === 'published') {
                $pub[$slug] = $post;
            }
        }

        $GLOBALS['__nv_blog_cache']['all'] = $all;
        $GLOBALS['__nv_blog_cache']['pub'] = $pub;

        return $GLOBALS['__nv_blog_cache'][$cacheKey];
    }
}

if (!function_exists('nv_blog_categories')) {
    /**
     * @return list<string>
     */
    function nv_blog_categories(bool $includeDrafts = false): array
    {
        $cats = ['All'];
        foreach (nv_blog_all($includeDrafts) as $post) {
            if (!in_array($post['category'], $cats, true)) {
                $cats[] = $post['category'];
            }
        }
        return $cats;
    }
}

if (!function_exists('nv_blog_posts')) {
    /**
     * Filter blog posts by optional category and search query.
     *
     * @return list<array<string, mixed>>
     */
    function nv_blog_posts(?string $category = null, ?string $query = null, bool $includeDrafts = false): array
    {
        $cat = trim((string) $category);
        $q = mb_strtolower(trim((string) $query), 'UTF-8');
        $items = [];

        foreach (nv_blog_all($includeDrafts) as $post) {
            if ($cat !== '' && strcasecmp($cat, 'All') !== 0 && strcasecmp($post['category'], $cat) !== 0) {
                continue;
            }
            if ($q !== '') {
                $hay = mb_strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category'], 'UTF-8');
                if (!str_contains($hay, $q)) {
                    continue;
                }
            }
            $items[] = $post;
        }
        return $items;
    }
}

if (!function_exists('nv_blog_post')) {
    /**
     * @return array<string, mixed>|null
     */
    function nv_blog_post(string $slug, bool $includeDrafts = false): ?array
    {
        $all = nv_blog_all($includeDrafts);
        $clean = trim($slug);
        if ($clean !== '' && isset($all[$clean])) {
            return $all[$clean];
        }
        return null;
    }
}

if (!function_exists('nv_blog_related')) {
    /**
     * @param array<string, mixed> $post
     * @return list<array<string, mixed>>
     */
    function nv_blog_related(array $post, int $limit = 3): array
    {
        $all = nv_blog_all(false);
        $out = [];
        $seen = [];
        $selfSlug = (string) ($post['slug'] ?? '');

        foreach ((array) ($post['related'] ?? []) as $relSlug) {
            $rs = (string) $relSlug;
            if (isset($all[$rs]) && $rs !== $selfSlug && !isset($seen[$rs])) {
                $out[] = $all[$rs];
                $seen[$rs] = true;
            }
            if (count($out) >= $limit) {
                return $out;
            }
        }
        foreach ($all as $slug => $candidate) {
            if ($slug === $selfSlug || isset($seen[$slug])) {
                continue;
            }
            $out[] = $candidate;
            $seen[$slug] = true;
            if (count($out) >= $limit) {
                break;
            }
        }
        return $out;
    }
}
