<?php

declare(strict_types=1);
/**
 * Global Brand SVG Registry & Badge Renderer (app/dashboard/partials/brands.php)
 * Thin adapter delegating to the single platform source of truth in app/data/platform-api.php.
 * Automatically loaded by layout-start.php across Customer, Merchant, Agent, and Corporate.
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

if (!function_exists('nv_brand_registry')) {
    /**
     * Returns canonical brand definitions (gift cards, gaming, software, eSIM, telecom, billers)
     * in backward-compatible shape for all existing dashboard callers.
     */
    function nv_brand_registry(): array
    {
        $brands = nv_data_brands();
        $out = [];
        foreach ($brands as $key => $b) {
            $out[$key] = [
                'name'      => (string) $b['name'],
                'file'      => (string) ($b['logo_file'] ?? ''),
                'logo_dir'  => (string) ($b['logo_dir'] ?? 'none'),
                'colors'    => $b['colors'],
                'bg'        => (string) $b['bg'],
                'mono'      => (string) ($b['mono'] ?? strtoupper(substr((string) $b['name'], 0, 2))),
                'category'  => (string) ($b['category'] ?? 'gift_card'),
                'countries' => $b['countries'] ?? ['GLOBAL'],
                'aliases'   => $b['aliases'] ?? [],
            ];
        }
        return $out;
    }
}

if (!function_exists('nv_brand_resolve')) {
    /**
     * Resolves a brand key or product title (e.g. "Amazon US Gift Card $50", "Safaricom")
     * to its canonical brand metadata and correctly resolved SVG path.
     */
    function nv_brand_resolve(string $keyOrName, string $base = '../assets/images/brands/'): array
    {
        $registry = nv_brand_registry();
        $clean = strtolower(trim($keyOrName));
        $baseClean = rtrim($base, '/');
        // Derive assets/images root from caller's base (usually '../assets/images/brands')
        $imagesRoot = preg_replace('#/(brands|networks)$#i', '', $baseClean) ?: '../assets/images';

        $format = static function (string $key, array $b) use ($imagesRoot): array {
            $dir  = (string) ($b['logo_dir'] ?? 'none');
            $file = (string) ($b['file'] ?? '');
            $src  = ($dir !== 'none' && $file !== '') ? ($imagesRoot . '/' . $dir . '/' . $file) : '';
            return [
                'key'    => $key,
                'name'   => (string) $b['name'],
                'src'    => $src,
                'colors' => $b['colors'],
                'bg'     => (string) $b['bg'],
                'short'  => (string) ($b['mono'] ?? strtoupper(substr((string) $b['name'], 0, 2))),
            ];
        };

        if ($clean !== '' && isset($registry[$clean])) {
            return $format($clean, $registry[$clean]);
        }

        if ($clean !== '') {
            foreach ($registry as $key => $b) {
                if (strpos($clean, strtolower((string) $b['name'])) !== false) {
                    return $format($key, $b);
                }
                foreach (($b['aliases'] ?? []) as $alias) {
                    if ($alias !== '' && strpos($clean, (string) $alias) !== false) {
                        return $format($key, $b);
                    }
                }
            }
        }

        $short = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $keyOrName) ?: 'NV', 0, 2));
        return [
            'key'    => 'generic',
            'name'   => trim($keyOrName) !== '' ? trim($keyOrName) : 'NESVRA',
            'src'    => '',
            'colors' => ['#061B52', '#2B5BFF'],
            'bg'     => '#061B52',
            'short'  => $short,
        ];
    }
}

if (!function_exists('nv_brand_badge_html')) {
    /**
     * Renders a crisp rounded-square brand SVG badge for tables, cards, and modals.
     */
    function nv_brand_badge_html(string $keyOrName, int $size = 36, string $base = '../assets/images/brands/'): string
    {
        $b = nv_brand_resolve($keyOrName, $base);
        $sz = max(20, $size);
        $pad = in_array($b['key'], ['mtn', 'airalo', 'safaricom', 'telkom_ke', 'cellc', 'ee', 'jio'], true) ? 2 : 5;
        $bg = htmlspecialchars($b['bg'], ENT_QUOTES, 'UTF-8');
        $alt = htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8');
        $radius = $sz <= 28 ? 7 : 10;

        if ($b['src'] !== '') {
            $src = htmlspecialchars($b['src'], ENT_QUOTES, 'UTF-8');
            return '<span class="nv-ord-item__ico nv-brand-ico" style="width:' . $sz . 'px;height:' . $sz . 'px;background:' . $bg . ';border:1px solid rgba(15,23,42,0.10);padding:' . $pad . 'px;border-radius:' . $radius . 'px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;overflow:hidden">'
                . '<img src="' . $src . '" alt="' . $alt . '" loading="lazy" style="width:100%;height:100%;object-fit:contain;display:block">'
                . '</span>';
        }

        $short = htmlspecialchars($b['short'], ENT_QUOTES, 'UTF-8');
        return '<span class="nv-ord-item__ico nv-brand-ico" style="width:' . $sz . 'px;height:' . $sz . 'px;background:' . $bg . ';color:#FFFFFF;border:1px solid rgba(15,23,42,0.10);border-radius:' . $radius . 'px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;font-weight:800;font-size:11px;letter-spacing:.02em">'
            . $short
            . '</span>';
    }
}
