<?php

declare(strict_types=1);
/**
 * Single Source of Truth: Public Landing Pages & Homepage Sections Registry
 * (app/data/site-config.php)
 * Reads real public scripts in app/*.php via app/data/seo.php and exact DOM sections of app/index.php.
 */
require_once __DIR__ . '/seo.php';

if (!function_exists('nv_site_public_pages')) {
    /**
     * Returns all real public-facing landing pages verified to exist in app/.
     *
     * @return list<array<string, mixed>>
     */
    function nv_site_public_pages(): array
    {
        $catalog = [
            // Storefront
            ['file' => 'index.php',        'title' => 'Landing Homepage',         'group' => 'Storefront'],
            ['file' => 'marketplace.php',  'title' => 'Marketplace Hub',          'group' => 'Storefront'],
            ['file' => 'deals.php',        'title' => 'Deals & Offers',           'group' => 'Storefront'],
            ['file' => 'brands.php',       'title' => 'Brand Directory',          'group' => 'Storefront'],
            ['file' => 'gift-cards.php',   'title' => 'Gift Cards',               'group' => 'Storefront'],
            ['file' => 'gift-card.php',    'title' => 'Gift Card Detail',         'group' => 'Storefront'],
            ['file' => 'esim.php',         'title' => 'Travel eSIM',              'group' => 'Storefront'],
            ['file' => 'esim-plan.php',    'title' => 'eSIM Plan Detail',         'group' => 'Storefront'],
            ['file' => 'esim-setup.php',   'title' => 'eSIM Setup Guide',         'group' => 'Storefront'],
            ['file' => 'airtime.php',      'title' => 'International Airtime',    'group' => 'Storefront'],
            ['file' => 'bulk-airtime.php', 'title' => 'Bulk Airtime',             'group' => 'Storefront'],
            ['file' => 'mobile-data.php',  'title' => 'Mobile Data Bundles',      'group' => 'Storefront'],
            ['file' => 'gaming.php',       'title' => 'Gaming Store',             'group' => 'Storefront'],
            ['file' => 'gaming-item.php',  'title' => 'Gaming Item Detail',       'group' => 'Storefront'],
            ['file' => 'gaming-regions.php','title' => 'Gaming Regions Guide',    'group' => 'Storefront'],
            ['file' => 'software.php',     'title' => 'Software & Licences',      'group' => 'Storefront'],
            ['file' => 'software-item.php','title' => 'Software Item Detail',     'group' => 'Storefront'],
            ['file' => 'bills.php',        'title' => 'Bill Payments',            'group' => 'Storefront'],
            ['file' => 'travel.php',       'title' => 'Travel Hub',               'group' => 'Storefront'],
            ['file' => 'flights.php',      'title' => 'Flights Search',           'group' => 'Storefront'],
            ['file' => 'hotels.php',       'title' => 'Hotels Search',            'group' => 'Storefront'],
            ['file' => 'travel-help.php',  'title' => 'Travel Help',              'group' => 'Storefront'],
            ['file' => 'travel-manage.php','title' => 'Manage Travel Booking',    'group' => 'Storefront'],
            // Business & Developers
            ['file' => 'business.php',             'title' => 'Business Overview',     'group' => 'Business'],
            ['file' => 'business-agents.php',      'title' => 'Agents Programme',      'group' => 'Business'],
            ['file' => 'business-merchants.php',   'title' => 'Merchants Programme',   'group' => 'Business'],
            ['file' => 'business-corporate.php',   'title' => 'Corporate Solutions',   'group' => 'Business'],
            ['file' => 'business-partners.php',    'title' => 'Partners Overview',     'group' => 'Business'],
            ['file' => 'business-affiliate.php',   'title' => 'Affiliate Programme',   'group' => 'Business'],
            ['file' => 'business-white-label.php', 'title' => 'White-Label Storefront','group' => 'Business'],
            ['file' => 'business-contact.php',     'title' => 'Business Contact',      'group' => 'Business'],
            ['file' => 'developers.php',           'title' => 'Developer API Portal',  'group' => 'Business'],
            // Company & Help
            ['file' => 'about.php',          'title' => 'About NESVRA',       'group' => 'Company & Help'],
            ['file' => 'blog.php',           'title' => 'Blog',               'group' => 'Company & Help'],
            ['file' => 'newsroom.php',       'title' => 'Newsroom',           'group' => 'Company & Help'],
            ['file' => 'guides.php',         'title' => 'Knowledge Guides',   'group' => 'Company & Help'],
            ['file' => 'country-guides.php', 'title' => 'Country Guides',     'group' => 'Company & Help'],
            ['file' => 'help.php',           'title' => 'Help Centre',        'group' => 'Company & Help'],
            ['file' => 'faqs.php',           'title' => 'FAQs',               'group' => 'Company & Help'],
            ['file' => 'careers.php',        'title' => 'Careers',            'group' => 'Company & Help'],
            ['file' => 'contact.php',        'title' => 'Contact Us',         'group' => 'Company & Help'],
            ['file' => 'security.php',       'title' => 'Security Overview',  'group' => 'Company & Help'],
            ['file' => 'legal.php',          'title' => 'Legal & Policies',   'group' => 'Company & Help'],
        ];

        $appDir = dirname(__DIR__);
        $out = [];
        foreach ($catalog as $item) {
            $file = $item['file'];
            $path = $appDir . '/' . $file;
            if (!is_file($path)) {
                continue;
            }
            $slug = $file === 'index.php' ? 'home' : basename($file, '.php');
            $seoKey = $file === 'index.php' ? './' : $slug;
            $meta = nv_seo_meta($seoKey);
            $mtime = @filemtime($path);
            $out[] = [
                'slug'    => $slug,
                'file'    => $file,
                'href'    => '../' . $file,
                'title'   => $item['title'],
                'group'   => $item['group'],
                'desc'    => (string) ($meta['desc'] ?? ''),
                'og'      => (string) ($meta['og'] ?? 'assets/img/og/og-default.png'),
                'robots'  => (string) ($meta['robots'] ?? 'index,follow'),
                'updated' => $mtime ? gmdate('Y-m-d', $mtime) : '2026-12-28',
                'status'  => 'Published',
            ];
        }
        return $out;
    }
}

if (!function_exists('nv_site_homepage_sections')) {
    /**
     * Exact ordered list of all 20 sections rendered in app/index.php.
     *
     * @return list<array<string, mixed>>
     */
    function nv_site_homepage_sections(): array
    {
        return [
            ['order' => 1,  'anchor' => '#hero',        'name' => 'Hero Showcase',              'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 2,  'anchor' => '#marketplace', 'name' => 'Marketplace Stage',          'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 3,  'anchor' => '#coverage',    'name' => 'Global Coverage Map',        'partial' => 'partials/coverage-section.php', 'theme' => 'light', 'enabled' => true],
            ['order' => 4,  'anchor' => '#esim',        'name' => 'Travel eSIM Plans',          'partial' => 'partials/esim-card.php',        'theme' => 'light', 'enabled' => true],
            ['order' => 5,  'anchor' => '#airtime',     'name' => 'Airtime & Data Top-Up',      'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 6,  'anchor' => '#gift-cards',  'name' => 'Gift Cards Grid',            'partial' => 'partials/gift-card.php',        'theme' => 'light', 'enabled' => true],
            ['order' => 7,  'anchor' => '#gaming',      'name' => 'Gaming Store & Credits',     'partial' => 'partials/gaming-card.php',      'theme' => 'dark',  'enabled' => true],
            ['order' => 8,  'anchor' => '#software',    'name' => 'Software & Licences',        'partial' => 'partials/software-card.php',    'theme' => 'light', 'enabled' => true],
            ['order' => 9,  'anchor' => '#travel',      'name' => 'Travel Flights & Hotels',    'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 10, 'anchor' => '#bills',       'name' => 'Utility Bill Payments',      'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 11, 'anchor' => '#moments',     'name' => 'Moments Showcase',           'partial' => 'app/index.php',                 'theme' => 'dark',  'enabled' => true],
            ['order' => 12, 'anchor' => '#benefits',    'name' => 'Platform Benefits & Arcs',   'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 13, 'anchor' => '#merchants',   'name' => 'Merchants Programme',        'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 14, 'anchor' => '#agents',      'name' => 'Agents Network',             'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 15, 'anchor' => '#corporate',   'name' => 'Corporate Rewards',          'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 16, 'anchor' => '#developers',  'name' => 'Developers & API',           'partial' => 'app/index.php',                 'theme' => 'dark',  'enabled' => true],
            ['order' => 17, 'anchor' => '#partners',    'name' => 'Partners & White-Label',     'partial' => 'app/index.php',                 'theme' => 'light', 'enabled' => true],
            ['order' => 18, 'anchor' => '#security',    'name' => 'How It Works, Security & FAQ','partial' => 'partials/steps-section.php',   'theme' => 'dark',  'enabled' => true],
            ['order' => 19, 'anchor' => '#app-download','name' => 'Download Our App',           'partial' => 'partials/app-download-section.php','theme' => 'light','enabled' => true],
            ['order' => 20, 'anchor' => '#resources',   'name' => 'Resources & Blog Articles',  'partial' => 'partials/blog-card.php',        'theme' => 'light', 'enabled' => true],
        ];
    }
}
