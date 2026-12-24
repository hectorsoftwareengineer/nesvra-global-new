<?php
/**
 * robots.txt, generated so it always matches core/config.php (seo.indexing) and the install path.
 * Public marketing pages are indexable; workspaces, account, checkout and private routes are excluded.
 */
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$b = base_path();
if (!cfg('seo.indexing', true)) {
    echo "# Indexing is switched off for this installation (core/config.php seo.indexing).\nUser-agent: *\nDisallow: /\n";
    return;
}
$private = ['/app', '/agent', '/merchant', '/corporate', '/developer', '/partner', '/admin', '/ops', '/workspaces', '/checkout', '/cart', '/order/', '/orders/', '/auth/',
    '/login', '/register', '/verify-', '/two-factor', '/forgot-password', '/reset-password', '/security/devices', '/session-expired', '/account/', '/onboarding/',
    '/search', '/wishlist', '/recently-viewed', '/support/ticket/', '/flights/results', '/flights/offer/', '/flights/passengers', '/flights/review', '/flights/confirmation/',
    '/flights/manage/', '/hotels/results', '/hotels/booking', '/hotels/confirmation/', '/hotels/manage/', '/track-order/lookup', '/search-index.json'];
echo "User-agent: *\n";
foreach ($private as $p) {
    echo 'Disallow: ' . $b . $p . "\n";
}
echo "Allow: " . ($b ?: '') . "/\n\n";
echo 'Sitemap: ' . site_origin() . $b . "/sitemap.xml\n";
