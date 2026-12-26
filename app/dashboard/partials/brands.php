<?php

declare(strict_types=1);
/**
 * Global Brand SVG Registry & Badge Renderer (app/dashboard/partials/brands.php)
 * Shared across Customer, Merchant, and future NESVRA workspaces.
 * Automatically loaded by layout-start.php so every page can render authentic
 * brand SVGs and names from a single source of truth.
 */

if (!function_exists('nv_brand_registry')) {
    /**
     * Canonical registry of real global brands and their SVG files under
     * app/assets/images/brands/. Brands whose SVGs use pure white paths specify
     * their authentic dark/brand background color so every icon stays crisp.
     */
    function nv_brand_registry(): array
    {
        return [
            'amazon' => [
                'name'    => 'Amazon',
                'file'    => 'amazon.svg',
                'colors'  => ['#FF9900', '#E47911'],
                'bg'      => '#FFFFFF',
                'aliases' => ['amazon', 'amzn', 'aws'],
            ],
            'apple' => [
                'name'    => 'Apple',
                'file'    => 'apple.svg',
                'colors'  => ['#2C2C30', '#111113'],
                'bg'      => '#FFFFFF',
                'aliases' => ['apple', 'itunes', 'app store', 'icloud'],
            ],
            'netflix' => [
                'name'    => 'Netflix',
                'file'    => 'netflix.svg',
                'colors'  => ['#E50914', '#831010'],
                'bg'      => '#FFFFFF',
                'aliases' => ['netflix', 'nflx'],
            ],
            'playstation' => [
                'name'    => 'PlayStation',
                'file'    => 'playstation.svg',
                'colors'  => ['#00439C', '#001F5C'],
                'bg'      => '#FFFFFF',
                'aliases' => ['playstation', 'psn', 'ps4', 'ps5'],
            ],
            'spotify' => [
                'name'    => 'Spotify',
                'file'    => 'spotify.svg',
                'colors'  => ['#1DB954', '#0F6B2F'],
                'bg'      => '#1DB954',
                'aliases' => ['spotify', 'spt'],
            ],
            'steam' => [
                'name'    => 'Steam',
                'file'    => 'steam.svg',
                'colors'  => ['#2A475E', '#171A21'],
                'bg'      => '#171A21',
                'aliases' => ['steam', 'stm'],
            ],
            'roblox' => [
                'name'    => 'Roblox',
                'file'    => 'roblox.svg',
                'colors'  => ['#3949AB', '#1A237E'],
                'bg'      => '#1A237E',
                'aliases' => ['roblox', 'robux'],
            ],
            'epicgames' => [
                'name'    => 'Epic Games',
                'file'    => 'epicgames.svg',
                'colors'  => ['#313131', '#121212'],
                'bg'      => '#121212',
                'aliases' => ['epic games', 'epicgames', 'fortnite', 'v-bucks'],
            ],
            'nordvpn' => [
                'name'    => 'NordVPN',
                'file'    => 'nordvpn.svg',
                'colors'  => ['#4687FF', '#1E40AF'],
                'bg'      => '#3E5FFF',
                'aliases' => ['nordvpn', 'nord vpn'],
            ],
            'notion' => [
                'name'    => 'Notion',
                'file'    => 'notion.svg',
                'colors'  => ['#27272A', '#09090B'],
                'bg'      => '#111111',
                'aliases' => ['notion'],
            ],
            'figma' => [
                'name'    => 'Figma',
                'file'    => 'figma.svg',
                'colors'  => ['#A259FF', '#6D28D9'],
                'bg'      => '#6D28D9',
                'aliases' => ['figma'],
            ],
            'microsoft' => [
                'name'    => 'Microsoft',
                'file'    => 'microsoft.svg',
                'colors'  => ['#0078D4', '#005A9E'],
                'bg'      => '#FFFFFF',
                'aliases' => ['microsoft', 'ms365', 'office 365', 'xbox'],
            ],
            'mtn' => [
                'name'    => 'MTN',
                'file'    => 'mtn.svg',
                'colors'  => ['#FFCC00', '#E5B800'],
                'bg'      => '#FFCC00',
                'aliases' => ['mtn'],
            ],
            'airtel' => [
                'name'    => 'Airtel',
                'file'    => 'airtel.svg',
                'colors'  => ['#E40000', '#B30000'],
                'bg'      => '#FFFFFF',
                'aliases' => ['airtel'],
            ],
            'airalo' => [
                'name'    => 'Airalo',
                'file'    => 'airalo.svg',
                'colors'  => ['#061B52', '#2B5BFF'],
                'bg'      => '#FFFFFF',
                'aliases' => ['airalo', 'travel esim', 'esim'],
            ],
        ];
    }
}

if (!function_exists('nv_brand_resolve')) {
    /**
     * Resolves a brand key or product title (e.g. "Amazon US Gift Card $50")
     * to its canonical brand metadata and SVG path.
     */
    function nv_brand_resolve(string $keyOrName, string $base = '../assets/images/brands/'): array
    {
        $registry = nv_brand_registry();
        $clean = strtolower(trim($keyOrName));
        $base = rtrim($base, '/') . '/';

        if ($clean !== '' && isset($registry[$clean])) {
            $b = $registry[$clean];
            return [
                'key'    => $clean,
                'name'   => $b['name'],
                'src'    => $base . $b['file'],
                'colors' => $b['colors'],
                'bg'     => $b['bg'],
                'short'  => strtoupper(substr($b['name'], 0, 2)),
            ];
        }

        if ($clean !== '') {
            foreach ($registry as $key => $b) {
                if (strpos($clean, strtolower($b['name'])) !== false) {
                    return [
                        'key'    => $key,
                        'name'   => $b['name'],
                        'src'    => $base . $b['file'],
                        'colors' => $b['colors'],
                        'bg'     => $b['bg'],
                        'short'  => strtoupper(substr($b['name'], 0, 2)),
                    ];
                }
                foreach ($b['aliases'] as $alias) {
                    if ($alias !== '' && strpos($clean, $alias) !== false) {
                        return [
                            'key'    => $key,
                            'name'   => $b['name'],
                            'src'    => $base . $b['file'],
                            'colors' => $b['colors'],
                            'bg'     => $b['bg'],
                            'short'  => strtoupper(substr($b['name'], 0, 2)),
                        ];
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
        $pad = ($b['key'] === 'mtn' || $b['key'] === 'airalo') ? 2 : 5;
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
