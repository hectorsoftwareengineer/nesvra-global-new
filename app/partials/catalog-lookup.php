<?php

declare(strict_types=1);

/**
 * Global Product Catalog Lookup JSON (app/partials/catalog-lookup.php)
 * Exposes window.NV_CATALOG keyed by slug so Favourites and Cart can always
 * resolve exact brand colors, logo SVGs, flags, and product URLs.
 */

require_once dirname(__DIR__) . '/data/platform-api.php';
require_once dirname(__DIR__) . '/data/esim.php';

$nvCatalogMap = [];

foreach (nv_platform_gift_cards('') as $item) {
    $div = (string) ($item['division'] ?? 'gift-cards');
    $detailPage = match ($div) {
        'gaming'                     => 'gaming-item',
        'software', 'digital-products' => 'software-item',
        default                      => 'gift-card',
    };
    $label = match ($div) {
        'gaming'                     => 'Gaming',
        'software', 'digital-products' => 'Software',
        default                      => 'Gift Card',
    };
    $slug = (string) ($item['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $colors = (array) ($item['colors'] ?? ['#081F5C', '#2563FF']);
    $nvCatalogMap[$slug] = [
        'slug'  => $slug,
        'name'  => (string) ($item['name'] ?? $slug),
        'brand' => (string) ($item['brand'] ?? ''),
        'cat'   => $div,
        'label' => $label,
        'sub'   => (string) ($item['sub'] ?? '') . ' · ' . (string) ($item['region'] ?? 'Global'),
        'price' => (float) ($item['price_from'] ?? 0),
        'img'   => (string) ($item['logo'] ?? ''),
        'c1'    => (string) ($colors[0] ?? '#081F5C'),
        'c2'    => (string) ($colors[1] ?? ($colors[0] ?? '#2563FF')),
        'href'  => $detailPage . '?slug=' . rawurlencode($slug),
    ];
}

// Legacy slug aliases used on gaming.php & software.php cards
$nvSlugAliases = [
    'gameforge-pc-wallet'      => 'steam-pc-wallet',
    'playvault-console-credit' => 'playstation-console-credit',
    'legends-arena-gems'       => 'roblox-digital-credit',
    'streamwave-premium'       => 'spotify-premium',
    'secureshield-vpn'         => 'nordvpn-1-year',
    'docflow-office-suite'     => 'notion-plus-1-year',
];
foreach ($nvSlugAliases as $alias => $canonical) {
    if (isset($nvCatalogMap[$canonical]) && !isset($nvCatalogMap[$alias])) {
        $nvCatalogMap[$alias] = $nvCatalogMap[$canonical];
        $nvCatalogMap[$alias]['slug'] = $alias;
    }
}

foreach (nv_data_esim_plans() as $plan) {
    $slug = (string) ($plan['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $isGlobal = ($plan['scope'] ?? '') === 'global';
    $flagPath = ($plan['scope'] ?? '') === 'country'
        ? 'assets/img/flags/' . strtolower((string) ($plan['target'] ?? '')) . '.svg'
        : '';
    $dataGb = (int) ($plan['data_gb'] ?? 0);
    $dataLabel = $dataGb > 0 ? $dataGb . ' GB' : 'Unlimited';
    $speed = !empty($plan['five_g']) ? '5G' : '4G';
    $nvCatalogMap[$slug] = [
        'slug'  => $slug,
        'name'  => (string) ($plan['name'] ?? $slug),
        'brand' => (string) ($plan['destination'] ?? 'NESVRA eSIM'),
        'cat'   => 'esim',
        'label' => $isGlobal ? 'Global eSIM' : (($plan['scope'] ?? '') === 'regional' ? 'Regional eSIM' : 'Country eSIM'),
        'sub'   => $dataLabel . ' · ' . (int) ($plan['days'] ?? 0) . ' days · ' . $speed,
        'price' => (float) ($plan['price'] ?? 0),
        'img'   => $flagPath,
        'c1'    => $isGlobal ? '#081F5C' : '#2563FF',
        'c2'    => $isGlobal ? '#2563FF' : '#081F5C',
        'href'  => 'esim-plan?plan=' . rawurlencode($slug),
    ];
}
?>
<script>
window.NV_CATALOG = <?= json_encode($nvCatalogMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
