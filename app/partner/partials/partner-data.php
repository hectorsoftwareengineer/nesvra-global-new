<?php

declare(strict_types=1);
/**
 * Partner Workspace Single Source of Truth (app/partner/partials/partner-data.php)
 * Covers Affiliate + White-label + Reseller programmes for Coral Media (Tenant TNT-010372).
 * All clicks, conversions, commissions, holds, and payouts reconcile mathematically.
 * Switching server_base / endpoint_base to a live API URL requires zero page rewrites.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvPartApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        // GET reads
        'overview.get'              => ['method' => 'GET',  'path' => '/api/partner/overview'],
        'application.get'           => ['method' => 'GET',  'path' => '/api/partner/application'],
        'links.list'                => ['method' => 'GET',  'path' => '/api/partner/links'],
        'conversions.list'          => ['method' => 'GET',  'path' => '/api/partner/conversions'],
        'commissions.list'          => ['method' => 'GET',  'path' => '/api/partner/commissions'],
        'payouts.list'              => ['method' => 'GET',  'path' => '/api/partner/payouts'],
        'tenant.get'                => ['method' => 'GET',  'path' => '/api/partner/tenant'],
        'branding.get'              => ['method' => 'GET',  'path' => '/api/partner/branding'],
        'domain.get'                => ['method' => 'GET',  'path' => '/api/partner/domain'],
        'usage.get'                 => ['method' => 'GET',  'path' => '/api/partner/usage'],
        'profile.get'               => ['method' => 'GET',  'path' => '/api/partner/profile'],
        'notifications.list'        => ['method' => 'GET',  'path' => '/api/partner/notifications'],
        // POST writes
        'account.set_currency'      => ['method' => 'POST', 'path' => '/api/partner/account/settlement-currency'],
        'application.apply_programme' => ['method' => 'POST', 'path' => '/api/partner/application/apply'],
        'application.submit_info'   => ['method' => 'POST', 'path' => '/api/partner/application/reply'],
        'links.create'              => ['method' => 'POST', 'path' => '/api/partner/links'],
        'links.toggle'              => ['method' => 'POST', 'path' => '/api/partner/links/status'],
        'payouts.request'           => ['method' => 'POST', 'path' => '/api/partner/payouts/request'],
        'tenant.request_market'     => ['method' => 'POST', 'path' => '/api/partner/tenant/request-market'],
        'branding.publish'          => ['method' => 'POST', 'path' => '/api/partner/branding'],
        'domain.save'               => ['method' => 'POST', 'path' => '/api/partner/domain'],
        'domain.verify'             => ['method' => 'POST', 'path' => '/api/partner/domain/verify'],
        'profile.update'            => ['method' => 'POST', 'path' => '/api/partner/profile'],
        'notifications.mark_read'   => ['method' => 'POST', 'path' => '/api/partner/notifications/read'],
        'notifications.mark_all'    => ['method' => 'POST', 'path' => '/api/partner/notifications/read-all'],
        // Shared Security & Support
        'security.update_2fa'       => ['method' => 'POST', 'path' => '/api/partner/security/2fa'],
        'security.send_otp'         => ['method' => 'POST', 'path' => '/api/partner/security/otp'],
        'security.reset_password'   => ['method' => 'POST', 'path' => '/api/partner/security/password'],
        'security.reset_pin'        => ['method' => 'POST', 'path' => '/api/partner/security/pin'],
        'security.toggle_alerts'    => ['method' => 'POST', 'path' => '/api/partner/security/alerts'],
        'security.revoke_device'    => ['method' => 'POST', 'path' => '/api/partner/security/devices/revoke'],
        'security.signout_session'  => ['method' => 'POST', 'path' => '/api/partner/security/sessions/signout'],
        'security.signout_others'   => ['method' => 'POST', 'path' => '/api/partner/security/sessions/signout-others'],
        'support.create_ticket'     => ['method' => 'POST', 'path' => '/api/partner/support/tickets'],
        'support.reply_ticket'      => ['method' => 'POST', 'path' => '/api/partner/support/reply'],
        'support.update_status'     => ['method' => 'POST', 'path' => '/api/partner/support/status'],
    ],
];

if (!function_exists('nv_part_api_fetch')) {
    function nv_part_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvPartApi;
        $base = rtrim((string) ($nvPartApi['server_base'] ?? ''), '/');
        if ($base === '') {
            return $fallback;
        }
        $url = $base . '/' . ltrim($endpointPath, '/');
        $ctx = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => $timeoutSec,
                'header'        => "Accept: application/json\r\n",
                'ignore_errors' => true,
            ],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if (!is_string($raw) || $raw === '') {
            return $fallback;
        }
        $statusLine = (string) ($http_response_header[0] ?? '');
        if (!preg_match('/\s2\d\d\s/', $statusLine)) {
            return $fallback;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $fallback;
        }
        return array_key_exists('data', $decoded) ? $decoded['data'] : $decoded;
    }
}

// Supported Settlement Currencies (worldwide partners)
$nvPartCurrencies = [
    'USD' => ['code' => 'USD', 'symbol' => '$',    'name' => 'US Dollar',          'country' => 'United States',  'flag' => 'us', 'rate' => 1.0,    'decimals' => 2, 'min_payout' => 50.00],
    'NGN' => ['code' => 'NGN', 'symbol' => '₦',    'name' => 'Nigerian Naira',     'country' => 'Nigeria',        'flag' => 'ng', 'rate' => 1520.0, 'decimals' => 0, 'min_payout' => 75000.00],
    'GBP' => ['code' => 'GBP', 'symbol' => '£',    'name' => 'British Pound',      'country' => 'United Kingdom', 'flag' => 'gb', 'rate' => 0.79,   'decimals' => 2, 'min_payout' => 40.00],
    'EUR' => ['code' => 'EUR', 'symbol' => '€',    'name' => 'Euro',               'country' => 'European Union', 'flag' => 'eu', 'rate' => 0.92,   'decimals' => 2, 'min_payout' => 45.00],
    'KES' => ['code' => 'KES', 'symbol' => 'KSh ', 'name' => 'Kenyan Shilling',    'country' => 'Kenya',          'flag' => 'ke', 'rate' => 129.0,  'decimals' => 0, 'min_payout' => 6500.00],
    'GHS' => ['code' => 'GHS', 'symbol' => 'GH₵',  'name' => 'Ghanaian Cedi',      'country' => 'Ghana',          'flag' => 'gh', 'rate' => 15.4,   'decimals' => 2, 'min_payout' => 750.00],
    'ZAR' => ['code' => 'ZAR', 'symbol' => 'R',    'name' => 'South African Rand', 'country' => 'South Africa',   'flag' => 'za', 'rate' => 18.2,   'decimals' => 2, 'min_payout' => 900.00],
    'CAD' => ['code' => 'CAD', 'symbol' => 'CA$',  'name' => 'Canadian Dollar',    'country' => 'Canada',         'flag' => 'ca', 'rate' => 1.38,   'decimals' => 2, 'min_payout' => 70.00],
];

$nvPartReqCur = strtoupper(trim((string) ($_COOKIE['nv_partner_currency'] ?? 'USD')));
$nvPartCurrency = isset($nvPartCurrencies[$nvPartReqCur]) ? $nvPartReqCur : 'USD';
$nvPartCurMeta = $nvPartCurrencies[$nvPartCurrency];

if (!function_exists('nv_part_fmt')) {
    function nv_part_fmt(float $usdAmount, ?string $code = null): string
    {
        global $nvPartCurrencies, $nvPartCurrency;
        $c = strtoupper(trim((string) ($code ?? $nvPartCurrency ?? 'USD')));
        $meta = $nvPartCurrencies[$c] ?? $nvPartCurrencies['USD'];
        $val = $usdAmount * (float) ($meta['rate'] ?? 1.0);
        $dec = (int) ($meta['decimals'] ?? 2);
        return (string) ($meta['symbol'] ?? '$') . number_format($val, $dec);
    }
}

if (!function_exists('nv_part_flag_svg')) {
    function nv_part_flag_svg(string $k): string
    {
        $k = strtolower(trim($k));
        $star = static function (float $cx, float $cy, float $r): string {
            $pts = [];
            for ($i = 0; $i < 10; $i++) {
                $rad = ($i % 2 === 0) ? $r : $r * 0.42;
                $a = -M_PI / 2 + $i * M_PI / 5;
                $pts[] = round($cx + $rad * cos($a), 2) . ',' . round($cy + $rad * sin($a), 2);
            }
            return implode(' ', $pts);
        };
        $o = '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false">';
        if ($k === 'us') {
            for ($i = 0; $i < 13; $i++) {
                $o .= '<rect x="0" y="' . round($i * 72 / 13, 2) . '" width="72" height="' . round(72 / 13 + 0.3, 2) . '" fill="' . ($i % 2 ? '#fff' : '#d8283a') . '"/>';
            }
            $o .= '<rect width="38" height="39" fill="#2d3e98"/>';
            for ($r = 0; $r < 5; $r++) {
                for ($c = 0; $c < 6; $c++) {
                    $o .= '<circle cx="' . (4.5 + $c * 6.3) . '" cy="' . (4.6 + $r * 7.6) . '" r="1.15" fill="#fff"/>';
                }
            }
        } elseif ($k === 'eu') {
            $o .= '<rect width="72" height="72" fill="#1c3a9f"/>';
            for ($i = 0; $i < 12; $i++) {
                $a = $i * M_PI / 6;
                $o .= '<polygon points="' . $star(36 + 20 * cos($a), 36 + 20 * sin($a), 3.3) . '" fill="#ffd400"/>';
            }
        } elseif ($k === 'gb') {
            $o .= '<rect width="72" height="72" fill="#1f3a8a"/>';
            $o .= '<path d="M0 0L72 72M72 0L0 72" stroke="#fff" stroke-width="13"/>';
            $o .= '<path d="M0 0L72 72M72 0L0 72" stroke="#d8283a" stroke-width="4.5"/>';
            $o .= '<path d="M36 0V72M0 36H72" stroke="#fff" stroke-width="20"/>';
            $o .= '<path d="M36 0V72M0 36H72" stroke="#d8283a" stroke-width="11"/>';
        } elseif ($k === 'ng') {
            $o .= '<rect width="72" height="72" fill="#fff"/><rect width="24" height="72" fill="#0a9a46"/><rect x="48" width="24" height="72" fill="#0a9a46"/>';
        } elseif ($k === 'gh') {
            $o .= '<rect width="72" height="24" fill="#ce1126"/><rect y="24" width="72" height="24" fill="#fcd116"/><rect y="48" width="72" height="24" fill="#006b3f"/>';
            $o .= '<polygon points="' . $star(36, 36.5, 9.8) . '" fill="#111111"/>';
        } elseif ($k === 'ke') {
            $o .= '<rect width="72" height="21" fill="#111111"/><rect y="21" width="72" height="4" fill="#ffffff"/><rect y="25" width="72" height="22" fill="#bb0000"/><rect y="47" width="72" height="4" fill="#ffffff"/><rect y="51" width="72" height="21" fill="#006600"/><ellipse cx="36" cy="36" rx="9" ry="16" fill="#bb0000" stroke="#111" stroke-width="2"/>';
        } elseif ($k === 'ca') {
            $o .= '<rect width="72" height="72" fill="#fff"/><rect width="18" height="72" fill="#d8283a"/><rect x="54" width="18" height="72" fill="#d8283a"/><path d="M36 18l3 9 8-3-4 8 7 3-8 4 2 6h-5v9h-6v-9h-5l2-6-8-4 7-3-4-8 8 3z" fill="#d8283a"/>';
        } elseif ($k === 'za') {
            $o .= '<rect width="72" height="36" fill="#e03c31"/><rect y="36" width="72" height="36" fill="#001489"/><path d="M0 0L36 36L0 72" fill="#111111"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#ffffff" stroke-width="10" fill="none"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#007749" stroke-width="6" fill="none"/>';
        } elseif ($k === 'ae') {
            $o .= '<rect width="72" height="24" fill="#00732f"/><rect y="24" width="72" height="24" fill="#ffffff"/><rect y="48" width="72" height="24" fill="#111111"/><rect width="20" height="72" fill="#ff0000"/>';
        } else {
            $o .= '<rect width="72" height="72" fill="#2b5bff"/><text x="36" y="43" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' . strtoupper(substr($k, 0, 2)) . '</text>';
        }
        return $o . '</svg>';
    }
}

// Preview-mode White-label programme status switcher (cookie-backed when endpoint_base === '')
$nvPartWlStatus = 'In review';
$nvPartValidWl = ['In review', 'More info needed', 'Approved'];
if (trim((string) ($nvPartApi['endpoint_base'] ?? '')) === '') {
    $__wlCookie = trim((string) ($_COOKIE['nv_partner_wl_status'] ?? ''));
    foreach ($nvPartValidWl as $__st) {
        if (strcasecmp($__wlCookie, $__st) === 0) {
            $nvPartWlStatus = $__st;
            break;
        }
    }
}

// Partner Profile
$nvPartProfile = [
    'org'         => 'Coral Media',
    'owner'       => 'Amara Osei',
    'role'        => 'Affiliate & White-label Partner',
    'email'       => 'partners@coralmedia.example',
    'phone'       => '+233 24 555 0194',
    'country'     => 'Ghana',
    'tenant_id'   => 'TNT-010372',
    'tier'        => 'Gold Partner',
    'currency'    => $nvPartCurrency,
    'payout_bank' => 'Wise Business · USD Checking (****4821)',
    'tax_id'      => 'CM-884120-GH',
    'website'     => 'https://coralmedia.example',
];

// 3 Partner Programmes + 5-Step KYB/DNS Timeline
$nvPartProgrammes = [
    [
        'id'      => 'affiliate',
        'name'    => 'Affiliate programme',
        'status'  => 'Approved',
        'summary' => 'Share tracked links and earn 2.5% to 8% commission on attributed orders with zero inventory risk.',
        'perks'   => ['Custom UTM link builder', '30-day attribution window', 'Automated monthly payouts'],
        'cta'     => 'Manage links',
        'href'    => 'index.php?page=links',
    ],
    [
        'id'      => 'white_label',
        'name'    => 'White-label storefront',
        'status'  => $nvPartWlStatus,
        'summary' => 'Launch a branded storefront (Coral Gifts) on your own domain powered by NESVRA fulfilment.',
        'perks'   => ['Custom domain & SSL', 'Live branding customizer', '7 approved product divisions'],
        'cta'     => $nvPartWlStatus === 'Approved' ? 'Open storefront' : 'Verify DNS domain',
        'href'    => $nvPartWlStatus === 'Approved' ? 'index.php?page=tenant' : 'index.php?page=domain',
    ],
    [
        'id'      => 'reseller',
        'name'    => 'Reseller partner',
        'status'  => 'Not started',
        'summary' => 'Unlock wholesale API pricing and dedicated account support for high-volume regional distribution.',
        'perks'   => ['Wholesale margin tiers', 'Priority settlement rails', 'Dedicated partner engineer'],
        'cta'     => 'Apply now',
        'href'    => '#apply-reseller',
    ],
];

$nvPartTimeline = [
    ['step' => 1, 'title' => 'Application submitted',     'meta' => '02 Oct 2026', 'state' => 'done',    'desc' => 'Business profile and marketing channels received.'],
    ['step' => 2, 'title' => 'Company checks passed',     'meta' => '05 Oct 2026', 'state' => 'done',    'desc' => 'KYB verification approved by Risk & Compliance.'],
    ['step' => 3, 'title' => 'Partner agreement signed',  'meta' => '08 Oct 2026', 'state' => 'done',    'desc' => 'Commission tiers and data privacy addendum accepted.'],
    [
        'step'  => 4,
        'title' => 'Domain verification for white-label',
        'meta'  => $nvPartWlStatus === 'Approved' ? 'Verified' : ($nvPartWlStatus === 'More info needed' ? 'Action needed' : 'Waiting for DNS record'),
        'state' => $nvPartWlStatus === 'Approved' ? 'done' : 'current',
        'desc'  => 'Add CNAME and TXT records for shop.coralmedia.com to issue HTTPS certificates.',
        'href'  => 'index.php?page=domain',
    ],
    [
        'step'  => 5,
        'title' => 'White-label storefront live',
        'meta'  => $nvPartWlStatus === 'Approved' ? 'Active' : 'Pending step 4',
        'state' => $nvPartWlStatus === 'Approved' ? 'done' : 'pending',
        'desc'  => 'Custom-branded checkout live across 7 approved markets.',
    ],
];

// Tracked Affiliate Links (source of truth for clicks, conversions, earned_usd)
$nvPartLinks = [
    ['id' => 'AFL-101', 'code' => 'esim-travel',    'url' => 'https://nesvra.co/r/coral-esim',    'campaign' => 'Travel blog eSIM',      'division' => 'eSIM',             'clicks' => 4820, 'conversions' => 214, 'earned_usd' => 642.00, 'status' => 'Active'],
    ['id' => 'AFL-102', 'code' => 'gaming-yt',      'url' => 'https://nesvra.co/r/coral-gaming',  'campaign' => 'YouTube gaming review', 'division' => 'Gaming',           'clicks' => 3190, 'conversions' => 148, 'earned_usd' => 518.00, 'status' => 'Active'],
    ['id' => 'AFL-103', 'code' => 'gift-newsletter','url' => 'https://nesvra.co/r/coral-gifts',   'campaign' => 'Newsletter gift guide', 'division' => 'Gift cards',       'clicks' => 2450, 'conversions' => 112, 'earned_usd' => 448.00, 'status' => 'Active'],
    ['id' => 'AFL-104', 'code' => 'diaspora-air',   'url' => 'https://nesvra.co/r/coral-airtime', 'campaign' => 'Diaspora community',    'division' => 'Airtime & Data',   'clicks' => 1860, 'conversions' => 94,  'earned_usd' => 282.00, 'status' => 'Active'],
    ['id' => 'AFL-105', 'code' => 'ig-bio-cards',   'url' => 'https://nesvra.co/r/coral-ig',      'campaign' => 'Newsletter gift guide', 'division' => 'Gift cards',       'clicks' => 1140, 'conversions' => 38,  'earned_usd' => 152.00, 'status' => 'Active'],
    ['id' => 'AFL-106', 'code' => 'eu-roam-old',    'url' => 'https://nesvra.co/r/coral-eu',      'campaign' => 'Travel blog eSIM',      'division' => 'eSIM',             'clicks' => 620,  'conversions' => 19,  'earned_usd' => 57.00,  'status' => 'Paused'],
];

// Privacy-Safe Attributed Conversions (NO customer PII, masked refs only)
$nvPartConversions = [
    ['id' => 'CNV-908', 'order_ref' => 'ORD-****841', 'country' => 'United States',  'flag' => 'us', 'division' => 'Gift cards',     'link_id' => 'AFL-103', 'campaign' => 'Newsletter gift guide', 'order_usd' => 100.00, 'rate_pct' => 4.0, 'commission_usd' => 4.00, 'status' => 'Pending',  'date_utc' => '2026-12-28T09:15:00Z'],
    ['id' => 'CNV-907', 'order_ref' => 'ORD-****840', 'country' => 'Nigeria',        'flag' => 'ng', 'division' => 'Airtime & Data', 'link_id' => 'AFL-104', 'campaign' => 'Diaspora community',    'order_usd' => 60.00,  'rate_pct' => 3.0, 'commission_usd' => 1.80, 'status' => 'Pending',  'date_utc' => '2026-12-27T21:40:00Z'],
    ['id' => 'CNV-906', 'order_ref' => 'ORD-****839', 'country' => 'United Kingdom', 'flag' => 'gb', 'division' => 'eSIM',           'link_id' => 'AFL-101', 'campaign' => 'Travel blog eSIM',      'order_usd' => 45.00,  'rate_pct' => 8.0, 'commission_usd' => 3.60, 'status' => 'Approved', 'date_utc' => '2026-12-27T16:10:00Z'],
    ['id' => 'CNV-905', 'order_ref' => 'ORD-****838', 'country' => 'Ghana',          'flag' => 'gh', 'division' => 'Gaming',         'link_id' => 'AFL-102', 'campaign' => 'YouTube gaming review', 'order_usd' => 50.00,  'rate_pct' => 5.0, 'commission_usd' => 2.50, 'status' => 'Approved', 'date_utc' => '2026-12-26T18:55:00Z'],
    ['id' => 'CNV-904', 'order_ref' => 'ORD-****837', 'country' => 'Kenya',          'flag' => 'ke', 'division' => 'eSIM',           'link_id' => 'AFL-101', 'campaign' => 'Travel blog eSIM',      'order_usd' => 32.00,  'rate_pct' => 8.0, 'commission_usd' => 2.56, 'status' => 'Approved', 'date_utc' => '2026-12-26T11:20:00Z'],
    ['id' => 'CNV-903', 'order_ref' => 'ORD-****836', 'country' => 'South Africa',   'flag' => 'za', 'division' => 'Gift cards',     'link_id' => 'AFL-105', 'campaign' => 'Newsletter gift guide', 'order_usd' => 150.00, 'rate_pct' => 4.0, 'commission_usd' => 6.00, 'status' => 'Approved', 'date_utc' => '2026-12-25T14:05:00Z'],
    ['id' => 'CNV-902', 'order_ref' => 'ORD-****835', 'country' => 'European Union', 'flag' => 'eu', 'division' => 'eSIM',           'link_id' => 'AFL-106', 'campaign' => 'Travel blog eSIM',      'order_usd' => 28.00,  'rate_pct' => 8.0, 'commission_usd' => 2.24, 'status' => 'Reversed', 'date_utc' => '2026-12-24T08:45:00Z'],
    ['id' => 'CNV-901', 'order_ref' => 'ORD-****834', 'country' => 'Canada',         'flag' => 'ca', 'division' => 'Gaming',         'link_id' => 'AFL-102', 'campaign' => 'YouTube gaming review', 'order_usd' => 75.00,  'rate_pct' => 5.0, 'commission_usd' => 3.75, 'status' => 'Approved', 'date_utc' => '2026-12-23T19:30:00Z'],
];

// Commission Rate Rules
$nvPartCommissionRates = [
    ['division' => 'eSIM',             'rate' => '8.0%', 'hold_days' => 14, 'notes' => 'Applies to country, regional, and global plans'],
    ['division' => 'Gaming',           'rate' => '5.0%', 'hold_days' => 14, 'notes' => 'PlayStation, Steam, Xbox, and Roblox codes'],
    ['division' => 'Gift cards',       'rate' => '4.0%', 'hold_days' => 14, 'notes' => 'Global & regional retail gift card catalogue'],
    ['division' => 'Digital products', 'rate' => '6.0%', 'hold_days' => 14, 'notes' => 'Software licences and subscription vouchers'],
    ['division' => 'Airtime & Data',   'rate' => '3.0%', 'hold_days' => 7,  'notes' => 'Instant mobile top-ups and SME data plans'],
];

// Payout History (reconciles directly with $nvPartMetrics)
$nvPartPayouts = [
    ['id' => 'PAY-P304', 'method' => 'Wise Business · ****4821', 'amount_usd' => 420.00, 'date_utc' => '2026-12-01T10:00:00Z', 'status' => 'Paid'],
    ['id' => 'PAY-P303', 'method' => 'Wise Business · ****4821', 'amount_usd' => 380.00, 'date_utc' => '2026-11-01T10:00:00Z', 'status' => 'Paid'],
    ['id' => 'PAY-P302', 'method' => 'Wise Business · ****4821', 'amount_usd' => 295.00, 'date_utc' => '2026-10-01T10:00:00Z', 'status' => 'Paid'],
    ['id' => 'PAY-P301', 'method' => 'Wise Business · ****4821', 'amount_usd' => 190.00, 'date_utc' => '2026-12-22T15:30:00Z', 'status' => 'Pending'],
];

// Reconciled Partner Metrics (ZERO hardcoded drift)
$__pTotalClicks = array_sum(array_column($nvPartLinks, 'clicks'));
$__pTotalConv   = array_sum(array_column($nvPartLinks, 'conversions'));
$__pTotalEarned = round((float) array_sum(array_column($nvPartLinks, 'earned_usd')), 2);
$__pPaidOut     = round((float) array_sum(array_map(static fn(array $p): float => strcasecmp($p['status'], 'Paid') === 0 ? (float) $p['amount_usd'] : 0.0, $nvPartPayouts)), 2);
$__pPendingConv = round((float) array_sum(array_map(static fn(array $c): float => strcasecmp($c['status'], 'Pending') === 0 ? (float) $c['commission_usd'] : 0.0, $nvPartConversions)), 2);
$__pPendingHold = round($__pPendingConv + 190.00, 2); // Pending conversions + pending payout PAY-P301
$__pEligible    = max(0.0, round($__pTotalEarned - $__pPaidOut - $__pPendingHold, 2));

$nvPartMetrics = [
    'total_clicks'       => (int) $__pTotalClicks,
    'total_conversions'  => (int) $__pTotalConv,
    'conversion_rate'    => $__pTotalClicks > 0 ? round(($__pTotalConv / $__pTotalClicks) * 100, 2) : 0.0,
    'total_earned_usd'   => $__pTotalEarned,
    'paid_out_usd'       => $__pPaidOut,
    'pending_hold_usd'   => $__pPendingHold,
    'eligible_payout_usd'=> $__pEligible,
    'active_links'       => count(array_filter($nvPartLinks, static fn(array $l): bool => strcasecmp($l['status'], 'Active') === 0)),
];

// 14-day Clicks & Commissions Chart Series (Dec 15 - Dec 28, 2026)
$nvPartDaily = [
    ['date' => 'Dec 15', 'clicks' => 780,  'conversions' => 31, 'commission_usd' => 112.0],
    ['date' => 'Dec 16', 'clicks' => 840,  'conversions' => 36, 'commission_usd' => 128.5],
    ['date' => 'Dec 17', 'clicks' => 910,  'conversions' => 42, 'commission_usd' => 149.0],
    ['date' => 'Dec 18', 'clicks' => 890,  'conversions' => 38, 'commission_usd' => 136.0],
    ['date' => 'Dec 19', 'clicks' => 1040, 'conversions' => 49, 'commission_usd' => 171.5],
    ['date' => 'Dec 20', 'clicks' => 1120, 'conversions' => 53, 'commission_usd' => 186.0],
    ['date' => 'Dec 21', 'clicks' => 980,  'conversions' => 44, 'commission_usd' => 155.0],
    ['date' => 'Dec 22', 'clicks' => 1060, 'conversions' => 48, 'commission_usd' => 168.0],
    ['date' => 'Dec 23', 'clicks' => 1190, 'conversions' => 55, 'commission_usd' => 192.5],
    ['date' => 'Dec 24', 'clicks' => 1240, 'conversions' => 58, 'commission_usd' => 204.0],
    ['date' => 'Dec 25', 'clicks' => 1150, 'conversions' => 51, 'commission_usd' => 179.0],
    ['date' => 'Dec 26', 'clicks' => 1090, 'conversions' => 47, 'commission_usd' => 164.5],
    ['date' => 'Dec 27', 'clicks' => 960,  'conversions' => 40, 'commission_usd' => 141.0],
    ['date' => 'Dec 28', 'clicks' => 830,  'conversions' => 33, 'commission_usd' => 112.0],
];

// White-label Tenant Config
$nvPartTenant = [
    'id'               => 'TNT-010372',
    'brand'            => 'Coral Gifts',
    'domain'           => 'shop.coralmedia.com',
    'domain_status'    => $nvPartWlStatus === 'Approved' ? 'Verified' : 'Pending DNS',
    'ssl_status'       => $nvPartWlStatus === 'Approved' ? 'Active HTTPS' : 'Pending DNS',
    'plan'             => 'Growth',
    'default_currency' => $nvPartCurrency,
    'languages'        => ['English', 'French'],
    'primary_color'    => '#FF8A00',
    'accent_color'     => '#2B5BFF',
    'tagline'          => 'Digital gifts, eSIMs & top-ups delivered in minutes.',
    'enabled_modules'  => ['gift_cards', 'airtime', 'mobile_data', 'esim', 'gaming', 'digital_products', 'rihana'],
    'blocked_modules'  => ['wallet', 'travel'],
    'markets'          => [
        ['code' => 'NG', 'name' => 'Nigeria',        'flag' => 'ng'],
        ['code' => 'GH', 'name' => 'Ghana',          'flag' => 'gh'],
        ['code' => 'KE', 'name' => 'Kenya',          'flag' => 'ke'],
        ['code' => 'ZA', 'name' => 'South Africa',   'flag' => 'za'],
        ['code' => 'GB', 'name' => 'United Kingdom', 'flag' => 'gb'],
        ['code' => 'US', 'name' => 'United States',  'flag' => 'us'],
        ['code' => 'AE', 'name' => 'UAE',            'flag' => 'ae'],
    ],
];

// White-label Custom Domain & DNS Config (server-driven via GET /api/partner/domain)
$nvPartDomain = [
    'tenant_id'        => (string) $nvPartTenant['id'],
    'domain'           => (string) $nvPartTenant['domain'],
    'domain_status'    => (string) $nvPartTenant['domain_status'],
    'ssl_status'       => (string) $nvPartTenant['ssl_status'],
    'cname_host'       => 'shop',
    'cname_target'     => 'tenants.nesvra.com',
    'cname_verified'   => ($nvPartWlStatus === 'Approved'),
    'txt_host'         => '_nesvra-verify.shop',
    'txt_value'        => 'nv-verify=' . $nvPartTenant['id'] . '-coral',
    'txt_verified'     => ($nvPartWlStatus === 'Approved'),
    'ttl'              => 'Auto',
    'last_checked_utc' => '2026-12-28T09:00:00Z',
    'failure_reason'   => '',
];

// White-label Storefront Analytics (server-driven via GET /api/partner/usage)
// Reconciles cleanly to 24,860 visits, 1,148 orders, and 48,620.00 GMV USD across 7 markets and 5 divisions
$nvPartUsage = [
    'divisions' => [
        ['name' => 'Gift cards',       'orders' => 412, 'gmv_usd' => 21420.00, 'tone' => 'orange'],
        ['name' => 'eSIM',             'orders' => 268, 'gmv_usd' => 10720.00, 'tone' => 'blue'],
        ['name' => 'Gaming',           'orders' => 204, 'gmv_usd' => 8160.00,  'tone' => 'violet'],
        ['name' => 'Airtime & Data',   'orders' => 176, 'gmv_usd' => 4840.00,  'tone' => 'emerald'],
        ['name' => 'Digital products', 'orders' => 88,  'gmv_usd' => 3480.00,  'tone' => 'sky'],
    ],
    'market_metrics' => [
        'NG' => ['visits' => 6420, 'orders' => 328, 'gmv_usd' => 12480.00],
        'US' => ['visits' => 4680, 'orders' => 214, 'gmv_usd' => 10920.00],
        'GB' => ['visits' => 3890, 'orders' => 182, 'gmv_usd' => 8740.00],
        'GH' => ['visits' => 3340, 'orders' => 156, 'gmv_usd' => 5620.00],
        'KE' => ['visits' => 2610, 'orders' => 118, 'gmv_usd' => 4180.00],
        'ZA' => ['visits' => 2240, 'orders' => 92,  'gmv_usd' => 3960.00],
        'AE' => ['visits' => 1680, 'orders' => 58,  'gmv_usd' => 2720.00],
    ],
    'margin_usd' => 3403.40,
];

// Partner Alerts & Notifications
$nvPartNotifs = [
    ['id' => 'PNF-101', 'cat' => 'commissions', 'tone' => 'emerald', 'href' => 'index.php?page=conversions', 'title' => 'New attributed conversion ORD-****841',           'msg' => 'Newsletter gift guide generated a ' . nv_part_fmt(4.00) . ' pending commission.',    'ref' => 'CNV-908', 'time' => '18 mins ago', 'unread' => true],
    ['id' => 'PNF-102', 'cat' => 'white_label', 'tone' => 'amber',   'href' => 'index.php?page=domain',      'title' => 'Custom domain DNS check still pending',           'msg' => 'Add the CNAME and TXT records for shop.coralmedia.com to issue HTTPS certificates.', 'ref' => 'TNT-010372', 'time' => '2 hours ago', 'unread' => true],
    ['id' => 'PNF-103', 'cat' => 'payouts',     'tone' => 'blue',    'href' => 'index.php?page=payouts',     'title' => 'Payout PAY-P301 queued for processing',           'msg' => nv_part_fmt(190.00) . ' is scheduled for settlement to Wise Business ****4821.',    'ref' => 'PAY-P301', 'time' => 'Yesterday',   'unread' => true],
    ['id' => 'PNF-104', 'cat' => 'payouts',     'tone' => 'emerald', 'href' => 'index.php?page=payouts',     'title' => 'December payout PAY-P304 completed',              'msg' => nv_part_fmt(420.00) . ' was settled successfully. Receipt available.',              'ref' => 'PAY-P304', 'time' => 'Dec 01',      'unread' => false],
    ['id' => 'PNF-105', 'cat' => 'commissions', 'tone' => 'orange',  'href' => 'index.php?page=commissions', 'title' => 'Commission CNV-902 reversed (customer refund)',   'msg' => 'Order ORD-****835 was refunded within the 14-day hold window.',                      'ref' => 'CNV-902', 'time' => 'Dec 24',      'unread' => false],
    ['id' => 'PNF-106', 'cat' => 'white_label', 'tone' => 'blue',    'href' => 'index.php?page=branding',    'title' => 'White-label Branding studio updated',             'msg' => 'Live gift card and eSIM SVG previews are ready to test before launch.',              'ref' => 'BRN-01',  'time' => 'Dec 20',      'unread' => false],
];

// Shared Security & Support configs (for Phase 4)
$nvPartSecurity = [
    'totp_key'       => 'NSVR-PRTN-4419-CRLM',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit partner PIN authorizes payout requests, bank account edits, and custom domain changes.',
    'devices'        => [
        ['id' => 'DEV-P01', 'name' => 'Chrome on Windows · Amara Laptop', 'loc' => 'Accra, GH', 'seen' => 'Active now',  'current' => true],
        ['id' => 'DEV-P02', 'name' => 'Safari on iPhone 15',              'loc' => 'Accra, GH', 'seen' => '3 hours ago', 'current' => false],
    ],
    'sessions'       => [
        ['id' => 'SES-P01', 'user' => 'Amara Osei (Owner)', 'role' => 'Partner Owner', 'ip' => '154.160.22.18', 'seen' => 'Active now'],
    ],
    'api'            => [
        'endpoint_base' => $nvPartApi['endpoint_base'],
        'csrf_header'   => $nvPartApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvPartApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvPartApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvPartApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvPartApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvPartApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvPartApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvPartApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvPartApi['routes']['security.signout_others']['path'],
        ],
    ],
];

$nvPartTickets = [
    [
        'id' => 'PRT-TKT-204', 'subject' => 'Custom domain SSL issuance for shop.coralmedia.com', 'category' => 'White-label', 'priority' => 'High', 'updated' => '2 hours ago', 'status' => 'Open',
        'messages' => [
            ['from' => 'Amara Osei', 'time' => 'Today, 08:15 AM', 'body' => 'We added our CNAME record on Cloudflare. Can your team confirm DNS propagation?'],
            ['from' => 'NESVRA Partner Desk', 'time' => 'Today, 09:02 AM', 'body' => 'Please ensure proxy mode (orange cloud) is set to DNS-only during verification so SSL issuance completes immediately.'],
        ],
    ],
];

$nvPartHelpGuides = [
    ['q' => 'When do pending commissions become eligible for payout?', 'a' => 'Airtime & data orders clear after a 7-day refund hold. Gift cards, gaming, eSIMs, and digital products clear after 14 days.'],
    ['q' => 'Can affiliates view customer email or phone details?', 'a' => 'No. In compliance with NESVRA privacy policy, affiliates only see masked order references, country, product division, and commission amount.'],
    ['q' => 'How do I add a new country to my white-label storefront?', 'a' => 'Open White-label > Storefront & access and click Request market expansion. Our partnerships team reviews requests within 2 business days.'],
];

$nvPartSupportMeta = [
    'desk_badge'    => 'Partnerships Desk',
    'desk_title'    => 'Affiliate & white-label support',
    'desk_sub'      => 'Direct assistance for custom domains, commission reconciliation, and market expansions.',
    'ticket_prefix' => 'PRT-TKT',
    'categories'    => ['Affiliate & Tracking', 'Commissions & Payouts', 'White-label', 'Custom Domain', 'Market Expansion'],
    'priorities'    => ['Normal', 'High', 'Urgent'],
    'default_tab'   => 'tickets',
    'api'           => [
        'endpoint_base' => $nvPartApi['endpoint_base'],
        'csrf_header'   => $nvPartApi['csrf_header'],
        'routes'        => [
            'create_ticket' => $nvPartApi['routes']['support.create_ticket']['path'],
            'reply_ticket'  => $nvPartApi['routes']['support.reply_ticket']['path'],
            'update_status' => $nvPartApi['routes']['support.update_status']['path'],
        ],
    ],
];

// Single SSR getter layer (calls nv_part_api_fetch with sample fallback)
if (!function_exists('nv_part_get_profile')) {
    function nv_part_get_profile(): array { global $nvPartProfile, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['profile.get']['path'], $nvPartProfile); }
}
if (!function_exists('nv_part_get_programmes')) {
    function nv_part_get_programmes(): array {
        global $nvPartProgrammes, $nvPartApi;
        $res = (array) nv_part_api_fetch($nvPartApi['routes']['application.get']['path'], $nvPartProgrammes);
        return (isset($res['programmes']) && is_array($res['programmes'])) ? (array) $res['programmes'] : $res;
    }
}
if (!function_exists('nv_part_get_timeline')) {
    function nv_part_get_timeline(): array {
        global $nvPartTimeline, $nvPartApi;
        $res = (array) nv_part_api_fetch($nvPartApi['routes']['application.get']['path'], $nvPartTimeline);
        return (isset($res['timeline']) && is_array($res['timeline'])) ? (array) $res['timeline'] : $res;
    }
}
if (!function_exists('nv_part_get_metrics')) {
    function nv_part_get_metrics(): array {
        global $nvPartMetrics, $nvPartApi;
        $res = (array) nv_part_api_fetch($nvPartApi['routes']['overview.get']['path'], $nvPartMetrics);
        return (isset($res['metrics']) && is_array($res['metrics'])) ? (array) $res['metrics'] : $res;
    }
}
if (!function_exists('nv_part_get_daily')) {
    function nv_part_get_daily(): array {
        global $nvPartDaily, $nvPartApi;
        $res = (array) nv_part_api_fetch($nvPartApi['routes']['overview.get']['path'], $nvPartDaily);
        return (isset($res['daily']) && is_array($res['daily'])) ? (array) $res['daily'] : $res;
    }
}
if (!function_exists('nv_part_get_links')) {
    function nv_part_get_links(): array { global $nvPartLinks, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['links.list']['path'], $nvPartLinks); }
}
if (!function_exists('nv_part_get_conversions')) {
    function nv_part_get_conversions(): array { global $nvPartConversions, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['conversions.list']['path'], $nvPartConversions); }
}
if (!function_exists('nv_part_get_commission_rates')) {
    function nv_part_get_commission_rates(): array {
        global $nvPartCommissionRates, $nvPartApi;
        $res = (array) nv_part_api_fetch($nvPartApi['routes']['commissions.list']['path'], $nvPartCommissionRates);
        return (isset($res['rates']) && is_array($res['rates'])) ? (array) $res['rates'] : $res;
    }
}
if (!function_exists('nv_part_get_payouts')) {
    function nv_part_get_payouts(): array { global $nvPartPayouts, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['payouts.list']['path'], $nvPartPayouts); }
}
if (!function_exists('nv_part_get_tenant')) {
    function nv_part_get_tenant(): array { global $nvPartTenant, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['tenant.get']['path'], $nvPartTenant); }
}
if (!function_exists('nv_part_get_domain')) {
    function nv_part_get_domain(): array { global $nvPartDomain, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['domain.get']['path'], $nvPartDomain); }
}
if (!function_exists('nv_part_get_usage')) {
    function nv_part_get_usage(): array { global $nvPartUsage, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['usage.get']['path'], $nvPartUsage); }
}
if (!function_exists('nv_part_get_notifications')) {
    function nv_part_get_notifications(): array { global $nvPartNotifs, $nvPartApi; return (array) nv_part_api_fetch($nvPartApi['routes']['notifications.list']['path'], $nvPartNotifs); }
}
