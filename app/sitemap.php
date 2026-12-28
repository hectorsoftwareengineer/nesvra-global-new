<?php

declare(strict_types=1);

/**
 * Dynamic XML Sitemap (app/sitemap.php)
 */

header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/data/seo.php';
require_once __DIR__ . '/data/blog.php';

$base = nv_seo_base_url();
$publicPages = [
    './', 'esim', 'esim-setup', 'airtime', 'bulk-airtime',
    'mobile-data', 'gift-cards', 'gaming', 'software', 'travel',
    'flights', 'hotels', 'bills', 'marketplace', 'deals',
    'brands', 'business', 'business-agents', 'business-merchants',
    'business-corporate', 'business-partners', 'business-affiliate',
    'business-white-label', 'business-contact', 'developers', 'about',
    'country-guides', 'security', 'help', 'faqs', 'guides',
    'blog', 'newsroom', 'contact', 'careers', 'legal',
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($publicPages as $p) {
    $fileCheck = $p === './' ? 'index.php' : $p . '.php';
    if (!is_file(__DIR__ . '/' . $fileCheck)) {
        continue;
    }
    $slug = $p === './' ? '' : $p;
    $loc = $base . '/' . $slug;
    $prio = $p === './' ? '1.0' : '0.8';
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . '</loc><changefreq>weekly</changefreq><priority>' . $prio . '</priority></url>' . "\n";
}
foreach (nv_blog_posts() as $bp) {
    $bLoc = $base . '/' . $bp['href'];
    echo '  <url><loc>' . htmlspecialchars($bLoc, ENT_XML1, 'UTF-8') . '</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>' . "\n";
}
echo '</urlset>' . "\n";
