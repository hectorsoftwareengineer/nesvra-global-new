<?php
/**
 * XML sitemaps. /sitemap.xml returns a sitemap index; ?type=pages|products|blog|press|knowledge returns each sitemap.
 * Only indexable public pages are listed. Thin or parameter-only pages are excluded.
 */
header('Content-Type: application/xml; charset=utf-8');
$type = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$today = date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
if ($type === '') {
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (['pages', 'products', 'blog', 'press', 'knowledge'] as $t) {
        echo '  <sitemap><loc>' . e(site_origin() . url('/sitemap.xml', ['type' => $t])) . '</loc><lastmod>' . $today . '</lastmod></sitemap>' . "\n";
    }
    echo '</sitemapindex>';
    return;
}
$urls = [];
if ($type === 'pages') {
    foreach ($GLOBALS['NV_ROUTES'] as $path => $r) {
        if (($r['env'] ?? '') !== 'public' || !empty($r['template']) || !empty($r['redirect']) || str_contains((string) ($r['robots'] ?? ''), 'noindex')) continue;
        $urls[] = [$path, '0.7'];
    }
} elseif ($type === 'products') {
    foreach ($GLOBALS['NV_DATA']['products'] as $p) $urls[] = ['/' . $p['division'] . '/' . $p['slug'], '0.8'];
    foreach ($GLOBALS['NV_DATA']['esim'] as $p) $urls[] = ['/esim/' . $p['slug'], '0.8'];
} elseif ($type === 'blog') {
    foreach (db()->articles() as $a) $urls[] = ['/blog/' . $a['slug'], '0.6'];
} elseif ($type === 'press') {
    foreach (db()->press() as $a) $urls[] = ['/newsroom/press-releases/' . $a['slug'], '0.5'];
} elseif ($type === 'knowledge') {
    foreach (db()->knowledge() as $a) $urls[] = ['/knowledge/' . $a['slug'], '0.5'];
}
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$p, $prio]) {
    echo '  <url><loc>' . e(site_origin() . url($p)) . '</loc><lastmod>' . $today . '</lastmod><priority>' . $prio . '</priority></url>' . "\n";
}
echo '</urlset>';
