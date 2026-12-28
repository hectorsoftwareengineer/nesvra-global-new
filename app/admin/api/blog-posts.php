<?php

declare(strict_types=1);
/**
 * Local Persistence API for Admin Blog Posts (app/admin/api/blog-posts.php)
 * Saves uploaded cover images to app/assets/img/media/ and persists article
 * changes/creations/deletions to app/data/blog-posts.json so updates appear
 * immediately across the Blog, Blog Post pages, and Homepage.
 */
header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

require_once dirname(__DIR__, 2) . '/data/blog.php';

$rawBody = file_get_contents('php://input');
$body = is_string($rawBody) && trim($rawBody) !== '' ? json_decode($rawBody, true) : null;
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload.']);
    exit;
}

/**
 * Generates a clean URL slug.
 */
function nv_blog_api_slugify(string $value): string
{
    $s = strtolower(trim($value));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?: '';
    $s = trim($s, '-');
    return substr($s, 0, 120);
}

/**
 * Sanitizes or paragraph-formats blog article HTML body safely.
 */
function nv_blog_api_sanitize_body(string $raw): string
{
    $text = str_replace(["\r\n", "\r"], "\n", trim($raw));
    if ($text === '') {
        return '';
    }

    if (!preg_match('/<(p|h2|h3|ul|ol|div)\b/i', $text)) {
        $blocks = preg_split('/\n{2,}/', $text) ?: [];
        $out = [];
        foreach ($blocks as $block) {
            $b = trim($block);
            if ($b === '') {
                continue;
            }
            $escaped = htmlspecialchars($b, ENT_QUOTES, 'UTF-8');
            $out[] = '<p>' . str_replace("\n", "<br>\n", $escaped) . '</p>';
        }
        return implode("\n", $out);
    }

    // Strip dangerous container tags with their contents first.
    $html = preg_replace('#<(script|style|iframe|object|embed)\b[^>]*>.*?</\1>#is', '', $text) ?? $text;
    $html = preg_replace('#<(script|style|iframe|object|embed)\b[^>]*\/?>#is', '', $html) ?? $html;

    $allowedTags = '<h2><h3><h4><p><ul><ol><li><strong><b><em><i><a><blockquote><div><span><br>';
    $html = strip_tags($html, $allowedTags);

    $allowedTagNames = ['h2', 'h3', 'h4', 'p', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'a', 'blockquote', 'div', 'span', 'br'];

    if (class_exists('DOMDocument')) {
        $prevErr = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="__nv_root__">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prevErr);

        if ($loaded) {
            $root = $dom->getElementById('__nv_root__');
            if ($root) {
                $cleanNode = static function (DOMNode $node) use (&$cleanNode, $allowedTagNames): void {
                    if ($node->hasChildNodes()) {
                        $children = [];
                        foreach ($node->childNodes as $child) {
                            $children[] = $child;
                        }
                        foreach ($children as $child) {
                            $cleanNode($child);
                        }
                    }
                    if (!($node instanceof DOMElement)) {
                        return;
                    }
                    $tag = strtolower($node->tagName);
                    if ($node->getAttribute('id') === '__nv_root__') {
                        return;
                    }
                    if (!in_array($tag, $allowedTagNames, true)) {
                        $parent = $node->parentNode;
                        if ($parent) {
                            while ($node->firstChild) {
                                $parent->insertBefore($node->firstChild, $node);
                            }
                            $parent->removeChild($node);
                        }
                        return;
                    }

                    $toRemove = [];
                    foreach ($node->attributes as $attr) {
                        $name = strtolower($attr->name);
                        $val  = trim($attr->value);

                        if (str_starts_with($name, 'on')) {
                            $toRemove[] = $attr->name;
                            continue;
                        }
                        if ($tag === 'a' && $name === 'href') {
                            $valNoWs = strtolower(preg_replace('/\s+/', '', $val) ?: '');
                            if (
                                $valNoWs === ''
                                || str_starts_with($valNoWs, 'javascript:')
                                || str_starts_with($valNoWs, 'vbscript:')
                                || str_starts_with($valNoWs, 'data:')
                            ) {
                                $toRemove[] = $attr->name;
                            }
                            continue;
                        }
                        if ($tag === 'a' && $name === 'target') {
                            if ($val !== '_blank') {
                                $toRemove[] = $attr->name;
                            }
                            continue;
                        }
                        if ($tag === 'a' && $name === 'rel') {
                            continue;
                        }
                        if ($name === 'class') {
                            $safeCls = trim(preg_replace('/[^a-zA-Z0-9 _-]/', '', $val) ?: '');
                            if ($safeCls === '') {
                                $toRemove[] = $attr->name;
                            } else {
                                $node->setAttribute('class', $safeCls);
                            }
                            continue;
                        }
                        $toRemove[] = $attr->name;
                    }
                    foreach ($toRemove as $attrName) {
                        $node->removeAttribute($attrName);
                    }
                    if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
                        $node->setAttribute('rel', 'noopener noreferrer');
                    }
                };

                $cleanNode($root);
                $inner = '';
                foreach ($root->childNodes as $child) {
                    $inner .= $dom->saveHTML($child);
                }
                return trim($inner);
            }
        }
    }

    // Fallback attribute sanitizer if DOMDocument unavailable
    $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
    $html = preg_replace('/href\s*=\s*(?:"\s*javascript:[^"]*"|\'\s*javascript:[^\']*\'|javascript:[^\s>]+)/i', '', $html) ?? $html;
    return trim($html);
}

/**
 * Loads core blog slugs from blog-content.php.
 *
 * @return array<string, bool>
 */
function nv_blog_api_core_slugs(): array
{
    $path = dirname(__DIR__, 2) . '/data/blog-content.php';
    if (!is_file($path)) {
        return [];
    }
    $raw = require $path;
    if (!is_array($raw)) {
        return [];
    }
    $map = [];
    foreach (array_keys($raw) as $slug) {
        $map[(string) $slug] = true;
    }
    return $map;
}

$action  = strtolower(trim((string) ($body['action'] ?? '')));
$overlay = nv_blog_read_overlay();
$all     = nv_blog_all(true);
$core    = nv_blog_api_core_slugs();

if ($action === 'save') {
    $title   = trim((string) ($body['title'] ?? ''));
    $author  = trim((string) ($body['author'] ?? ''));
    $rawHtml = (string) ($body['body'] ?? '');

    if ($title === '' || $author === '' || trim($rawHtml) === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Title, author, and article content are required.']);
        exit;
    }

    $sanitizedBody = nv_blog_api_sanitize_body($rawHtml);
    if ($sanitizedBody === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Article content cannot be empty after sanitization.']);
        exit;
    }

    $origSlug = nv_blog_api_slugify((string) ($body['orig_slug'] ?? ''));
    $slug     = nv_blog_api_slugify((string) ($body['slug'] ?? ''));
    if ($slug === '') {
        $slug = nv_blog_api_slugify($title);
    }
    if ($slug === '') {
        $slug = 'article-' . time();
    }

    $isEditing = ($origSlug !== '' && isset($all[$origSlug]));
    if ($slug !== $origSlug && isset($all[$slug])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'URL slug "' . $slug . '" is already in use by another article.']);
        exit;
    }

    $existing = $isEditing ? $all[$origSlug] : null;
    $category = trim((string) ($body['category'] ?? ($existing['category'] ?? 'Guides')));
    if ($category === '') {
        $category = 'Guides';
    }

    $dateIso = trim((string) ($body['date_iso'] ?? ($body['date'] ?? ($existing['date_iso'] ?? date('Y-m-d')))));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateIso)) {
        $ts = strtotime($dateIso);
        $dateIso = $ts ? date('Y-m-d', $ts) : date('Y-m-d');
    }

    $readMins = isset($body['read_mins']) ? (int) $body['read_mins'] : (isset($body['read']) ? (int) $body['read'] : (int) ($existing['read_mins'] ?? 5));
    $readMins = max(1, min(60, $readMins));

    $statusRaw = isset($body['status']) ? (string) $body['status'] : ($existing['status'] ?? 'Published');
    $status = nv_blog_normalize_status($statusRaw);

    $defaultImg = nv_blog_default_image_for_category($category);
    $imagePath  = $existing ? (string) ($existing['image'] ?? $defaultImg) : $defaultImg;

    if (!empty($body['reset_image'])) {
        $imagePath = $defaultImg;
    } elseif (isset($body['image']) && trim((string) $body['image']) !== '') {
        $imagePath = nv_blog_sanitize_image_path((string) $body['image'], $imagePath);
    }

    $dataUrl = isset($body['image_data_url']) ? trim((string) $body['image_data_url']) : '';
    if ($dataUrl !== '') {
        if (!preg_match('/^data:(image\/(?:png|jpeg|webp|svg\+xml));base64,(.+)$/si', $dataUrl, $m)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Unsupported cover image format. Use PNG, JPG, WebP, or SVG.']);
            exit;
        }
        $mime = strtolower($m[1]);
        $extMap = [
            'image/png'     => 'png',
            'image/jpeg'    => 'jpg',
            'image/webp'    => 'webp',
            'image/svg+xml' => 'svg',
        ];
        $ext = $extMap[$mime] ?? 'png';
        $decodedImg = base64_decode($m[2], true);
        if ($decodedImg === false || $decodedImg === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Failed to decode uploaded cover image data.']);
            exit;
        }
        if (strlen($decodedImg) > 2 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Uploaded cover image exceeds the 2 MB limit.']);
            exit;
        }

        $mediaDir = dirname(__DIR__, 2) . '/assets/img/media';
        if (!is_dir($mediaDir) && !@mkdir($mediaDir, 0775, true)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Could not create media upload directory.']);
            exit;
        }

        $safeSlug = substr(preg_replace('/[^a-z0-9-]+/', '-', $slug) ?: 'article', 0, 48);
        $fileName = 'blog-' . $safeSlug . '-' . time() . '.' . $ext;
        $destPath = $mediaDir . '/' . $fileName;
        if (@file_put_contents($destPath, $decodedImg, LOCK_EX) === false) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to write uploaded cover image to disk.']);
            exit;
        }
        $imagePath = 'assets/img/media/' . $fileName;
    }

    $excerpt  = trim((string) ($body['excerpt'] ?? ($existing['excerpt'] ?? '')));
    if ($excerpt === '') {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($sanitizedBody)) ?: '');
        $excerpt = mb_strlen($plain, 'UTF-8') > 160 ? rtrim(mb_substr($plain, 0, 157, 'UTF-8')) . '...' : $plain;
    }
    $seoTitle = trim((string) ($body['seo_title'] ?? ($existing['seo_title'] ?? $title)));
    if ($seoTitle === '') {
        $seoTitle = $title;
    }
    $metaDesc = trim((string) ($body['meta'] ?? ($existing['meta'] ?? $excerpt)));
    if ($metaDesc === '') {
        $metaDesc = $excerpt;
    }

    $faqs     = isset($body['faqs']) && is_array($body['faqs']) ? $body['faqs'] : ($existing['faqs'] ?? []);
    $products = isset($body['products']) && is_array($body['products']) ? $body['products'] : ($existing['products'] ?? []);
    $related  = isset($body['related']) && is_array($body['related']) ? $body['related'] : ($existing['related'] ?? []);

    if ($isEditing && $origSlug !== $slug) {
        if (isset($core[$origSlug])) {
            $overlay[$origSlug] = [
                'deleted'    => true,
                'updated_at' => gmdate('c'),
            ];
        } else {
            unset($overlay[$origSlug]);
        }
    }

    $overlay[$slug] = [
        'title'      => $title,
        'category'   => $category,
        'author'     => $author,
        'date_iso'   => $dateIso,
        'read_mins'  => $readMins,
        'status'     => $status,
        'image'      => $imagePath,
        'excerpt'    => $excerpt,
        'seo_title'  => $seoTitle,
        'meta'       => $metaDesc,
        'body'       => $sanitizedBody,
        'faqs'       => $faqs,
        'products'   => $products,
        'related'    => $related,
        'deleted'    => false,
        'updated_at' => gmdate('c'),
    ];

    if (!nv_blog_save_overlay($overlay)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save app/data/blog-posts.json.']);
        exit;
    }

    $savedPost = nv_blog_post($slug, true);
    echo json_encode(['ok' => true, 'post' => $savedPost]);
    exit;
}

if ($action === 'toggle_status') {
    $slug = nv_blog_api_slugify((string) ($body['slug'] ?? ''));
    if ($slug === '' || !isset($all[$slug])) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Article not found.']);
        exit;
    }
    $status = nv_blog_normalize_status((string) ($body['status'] ?? 'Published'));
    $existingOv = isset($overlay[$slug]) && is_array($overlay[$slug]) ? $overlay[$slug] : [];
    $existingOv['status'] = $status;
    $existingOv['deleted'] = false;
    $existingOv['updated_at'] = gmdate('c');
    $overlay[$slug] = $existingOv;

    if (!nv_blog_save_overlay($overlay)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to update article status.']);
        exit;
    }
    echo json_encode(['ok' => true, 'slug' => $slug, 'status' => $status]);
    exit;
}

if ($action === 'delete') {
    $slug = nv_blog_api_slugify((string) ($body['slug'] ?? ''));
    if ($slug === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Article slug is required.']);
        exit;
    }

    if (isset($core[$slug])) {
        $overlay[$slug] = [
            'deleted'    => true,
            'updated_at' => gmdate('c'),
        ];
    } elseif (isset($overlay[$slug])) {
        unset($overlay[$slug]);
    } else {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Article not found.']);
        exit;
    }

    if (!nv_blog_save_overlay($overlay)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save deletion to blog-posts.json.']);
        exit;
    }
    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Unknown action. Use save, toggle_status, or delete.']);
