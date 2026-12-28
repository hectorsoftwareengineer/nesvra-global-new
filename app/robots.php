<?php

declare(strict_types=1);

/**
 * Dynamic robots.txt (app/robots.php)
 */

header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/data/seo.php';

$base = nv_seo_base_url();

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /dashboard/\n";
echo "Disallow: /agent/\n";
echo "Disallow: /merchant/\n";
echo "Disallow: /corporate/\n";
echo "Disallow: /developer/\n";
echo "Disallow: /partner/\n";
echo "Disallow: /admin/\n";
echo "Disallow: /ops/\n";
echo "Disallow: /data/\n";
echo "Disallow: /lib/\n";
echo "Disallow: /partials/\n";
echo "Disallow: /login\n";
echo "Disallow: /register\n";
echo "Disallow: /verify\n";
echo "Disallow: /account-type\n";
echo "Disallow: /onboarding\n";
echo "Disallow: /cart\n";
echo "Disallow: /favourites\n";
echo "Sitemap: " . $base . "/sitemap.xml\n";
