<?php

declare(strict_types=1);
/**
 * Merchant Workspace Single Source of Truth Data Store (app/merchant/partials/merchant-data.php)
 * Keeps Brightpath Retail Ltd balances, orders, settlements, API metrics, reports, and
 * notifications mathematically consistent across all 23 Merchant pages.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvMerchantApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        'overview.snapshot'       => ['method' => 'GET',  'path' => '/api/merchant/overview'],
        'catalogue.order'         => ['method' => 'POST', 'path' => '/api/merchant/catalogue/orders'],
        'bulk.submit_csv'         => ['method' => 'POST', 'path' => '/api/merchant/bulk/csv'],
        'bulk.submit_manual'      => ['method' => 'POST', 'path' => '/api/merchant/bulk/manual'],
        'bulk.retry_item'         => ['method' => 'POST', 'path' => '/api/merchant/bulk/items/retry'],
        'bulk.retry_failed'       => ['method' => 'POST', 'path' => '/api/merchant/bulk/retry-failed'],
        'inventory.import'        => ['method' => 'POST', 'path' => '/api/merchant/inventory/import'],
        'pricing.save_rule'       => ['method' => 'POST', 'path' => '/api/merchant/pricing/rules'],
        'pricing.toggle_rule'     => ['method' => 'POST', 'path' => '/api/merchant/pricing/rules/status'],
        'customers.create'        => ['method' => 'POST', 'path' => '/api/merchant/customers'],
        'invoices.create'         => ['method' => 'POST', 'path' => '/api/merchant/invoices'],
        'invoices.send'           => ['method' => 'POST', 'path' => '/api/merchant/invoices/send'],
        'invoices.remind'         => ['method' => 'POST', 'path' => '/api/merchant/invoices/remind'],
        'invoices.pay_platform'   => ['method' => 'POST', 'path' => '/api/merchant/invoices/platform/pay'],
        'payment_links.create'    => ['method' => 'POST', 'path' => '/api/merchant/payment-links'],
        'payment_links.toggle'    => ['method' => 'POST', 'path' => '/api/merchant/payment-links/status'],
        'balances.fund'           => ['method' => 'POST', 'path' => '/api/merchant/balances/fund'],
        'balances.convert'        => ['method' => 'POST', 'path' => '/api/merchant/balances/convert'],
        'payouts.create'          => ['method' => 'POST', 'path' => '/api/merchant/payouts'],
        'payouts.decide'          => ['method' => 'POST', 'path' => '/api/merchant/payouts/decide'],
        'payouts.add_beneficiary' => ['method' => 'POST', 'path' => '/api/merchant/payouts/beneficiaries'],
        'settlements.export'      => ['method' => 'POST', 'path' => '/api/merchant/settlements/export'],
        'developers.create_app'   => ['method' => 'POST', 'path' => '/api/merchant/developers/apps'],
        'developers.generate_key' => ['method' => 'POST', 'path' => '/api/merchant/developers/keys'],
        'developers.rotate_key'   => ['method' => 'POST', 'path' => '/api/merchant/developers/keys/rotate'],
        'developers.revoke_key'   => ['method' => 'POST', 'path' => '/api/merchant/developers/keys/revoke'],
        'developers.add_ip'       => ['method' => 'POST', 'path' => '/api/merchant/developers/ip-allowlist'],
        'developers.remove_ip'    => ['method' => 'POST', 'path' => '/api/merchant/developers/ip-allowlist/remove'],
        'webhooks.create'         => ['method' => 'POST', 'path' => '/api/merchant/webhooks'],
        'webhooks.toggle'         => ['method' => 'POST', 'path' => '/api/merchant/webhooks/status'],
        'webhooks.ping'           => ['method' => 'POST', 'path' => '/api/merchant/webhooks/ping'],
        'webhooks.retry_event'    => ['method' => 'POST', 'path' => '/api/merchant/webhooks/events/retry'],
        'business.save_profile'   => ['method' => 'POST', 'path' => '/api/merchant/business/profile'],
        'business.save_tax'       => ['method' => 'POST', 'path' => '/api/merchant/business/tax'],
        'business.upload_kyb'     => ['method' => 'POST', 'path' => '/api/merchant/business/kyb'],
        'business.add_location'   => ['method' => 'POST', 'path' => '/api/merchant/business/locations'],
        'team.invite'             => ['method' => 'POST', 'path' => '/api/merchant/team/invite'],
        'team.save_roles'         => ['method' => 'POST', 'path' => '/api/merchant/team/roles'],
        'settings.save'           => ['method' => 'POST', 'path' => '/api/merchant/settings'],
        'settings.toggle_notif'   => ['method' => 'POST', 'path' => '/api/merchant/settings/notifications'],
        'notifications.mark_all_read' => ['method' => 'POST', 'path' => '/api/merchant/notifications/read-all'],
        'security.update_2fa'     => ['method' => 'POST', 'path' => '/api/merchant/security/2fa'],
        'security.send_otp'       => ['method' => 'POST', 'path' => '/api/merchant/security/otp'],
        'security.reset_password' => ['method' => 'POST', 'path' => '/api/merchant/security/password'],
        'security.reset_pin'      => ['method' => 'POST', 'path' => '/api/merchant/security/pin'],
        'security.toggle_alerts'  => ['method' => 'POST', 'path' => '/api/merchant/security/alerts'],
        'security.revoke_device'  => ['method' => 'POST', 'path' => '/api/merchant/security/devices/revoke'],
        'security.signout_session'=> ['method' => 'POST', 'path' => '/api/merchant/security/sessions/signout'],
        'security.signout_others' => ['method' => 'POST', 'path' => '/api/merchant/security/sessions/signout-others'],
        'support.create_ticket'   => ['method' => 'POST', 'path' => '/api/merchant/support/tickets'],
        'support.reply_ticket'    => ['method' => 'POST', 'path' => '/api/merchant/support/reply'],
        'support.update_status'   => ['method' => 'POST', 'path' => '/api/merchant/support/status'],
    ],
];

if (!function_exists('nv_merchant_api_fetch')) {
    function nv_merchant_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvMerchantApi;
        $base = rtrim((string) ($nvMerchantApi['server_base'] ?? ''), '/');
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

$nvMerchantProfile = [
    'legal'          => 'Brightpath Retail Ltd',
    'trading'        => 'Brightpath Retail',
    'reg_no'         => 'RC-1846203',
    'country'        => 'Nigeria',
    'email'          => 'ops@brightpath.example',
    'phone'          => '+234 809 555 0144',
    'owner_name'     => 'Kola Adeyemi',
    'role'           => 'Owner · Production',
    'kyb_status'     => 'Verified',
    'env'            => 'Production',
    'next_settle_usd'=> 2310.00,
    'gross_sales_30d'=> 48210.00,
    'orders_30d'     => 3184,
    'margin_30d'     => 3420.00,
    'fulfilment_pct' => 96.1,
    'pending_orders' => 70,
    'api_apps'       => 4,
    'api_req_today'  => 4812,
    'webhook_rate'   => 99.2,
    'key_rotate_days'=> 21,
];

$nvMerchantDefaultCountry = nv_platform_country_code((string) ($nvMerchantProfile['country'] ?? 'Nigeria'), 'NG');
$nvMerchantTelecom = nv_platform_telecom(null, '../');

// Multi-currency merchant wallets reconciled with settled inflows, pending settlements & reserved payouts
$nvMerchantWallets = nv_get_wallets(40.0);
foreach ($nvMerchantWallets as &$mw) {
    $mc = strtoupper((string) ($mw['code'] ?? ''));
    if ($mc === 'USD') {
        $mw['pending']  = 2310.00; // STL-8841 scheduled settlement
        $mw['reserved'] = 4250.00; // PAY-7745 ($1,850) + PAY-7741 ($2,400) pending approval
    } elseif ($mc === 'GBP') {
        $mw['amount']   = 2618.00; // Covers INV-7039 (£980) + PLK-5018 (£1,638) + STL-8837 (£872.20)
    } elseif ($mc === 'KES') {
        $mw['amount']   = 183200.00; // Covers BTH-9031 (KES 83,200)
    } elseif ($mc === 'GHS') {
        $mw['pending']  = 12544.00; // STL-8838 reconciling
    }
}
unset($mw);
$nvMerchantTotalUsd = nv_wallets_usd_total($nvMerchantWallets);

// Default merchant wallet matches home country currency (NG -> NGN)
$nvMerchantHomeCur = strtoupper((string) ($nvMerchantTelecom[$nvMerchantDefaultCountry]['currency'] ?? 'USD'));
$nvMerchantDefaultWallet = 'USD';
foreach ($nvMerchantWallets as $wRow) {
    if (strtoupper((string) ($wRow['code'] ?? '')) === $nvMerchantHomeCur && (float) ($wRow['amount'] ?? 0) > 0) {
        $nvMerchantDefaultWallet = $nvMerchantHomeCur;
        break;
    }
}

// Consistent merchant orders across Portal, API, and Bulk upload (standardized FX: EUR/0.92, GHS/15.4, KES/129)
$nvMerchantOrders = [
    ['id' => 'MOR-9104', 'date' => 'Nov 24, 3:12 PM', 'product' => 'Amazon Gift Card $50',          'qty' => 25,  'channel' => 'API',         'cur' => 'USD', 'value' => 1187.50,   'margin' => 62.50,  'usd' => 1187.50, 'customer' => 'api@kora-retail.example',   'ref' => 'TXN-994104', 'status' => 'Completed'],
    ['id' => 'MOR-9103', 'date' => 'Nov 24, 1:45 PM', 'product' => 'MTN Nigeria 5GB Data Bundle',   'qty' => 120, 'channel' => 'Bulk upload', 'cur' => 'NGN', 'value' => 1550400.0, 'margin' => 46512.0,'usd' => 1020.00, 'customer' => 'Batch BTH-9041 (120 rows)', 'ref' => 'TXN-994103', 'status' => 'Completed'],
    ['id' => 'MOR-9102', 'date' => 'Nov 24, 11:20 AM','product' => 'Europe 10 GB eSIM',             'qty' => 18,  'channel' => 'Portal',      'cur' => 'EUR', 'value' => 432.00,    'margin' => 51.84,  'usd' => 469.57,  'customer' => 'tunde.bello@roamhub.ng',    'ref' => 'TXN-994102', 'status' => 'Pending'],
    ['id' => 'MOR-9101', 'date' => 'Nov 23, 6:08 PM', 'product' => 'Steam PC Wallet Code',          'qty' => 40,  'channel' => 'API',         'cur' => 'USD', 'value' => 1000.00,   'margin' => 45.00,  'usd' => 1000.00, 'customer' => 'fulfil@lagosgamers.ng',     'ref' => 'TXN-994101', 'status' => 'Completed'],
    ['id' => 'MOR-9100', 'date' => 'Nov 23, 4:30 PM', 'product' => 'Microsoft 365 Business 1-Year', 'qty' => 10,  'channel' => 'Portal',      'cur' => 'USD', 'value' => 990.00,    'margin' => 79.20,  'usd' => 990.00,  'customer' => 'it@apexconsulting.example', 'ref' => 'TXN-994100', 'status' => 'Completed'],
    ['id' => 'MOR-9099', 'date' => 'Nov 23, 2:15 PM', 'product' => 'Apple Store Card',              'qty' => 15,  'channel' => 'API',         'cur' => 'USD', 'value' => 1500.00,   'margin' => 60.00,  'usd' => 1500.00, 'customer' => 'orders@paygrid.africa',     'ref' => 'TXN-994099', 'status' => 'Processing'],
    ['id' => 'MOR-9098', 'date' => 'Nov 22, 5:40 PM', 'product' => 'MTN Ghana Airtime Top-up',      'qty' => 85,  'channel' => 'Bulk upload', 'cur' => 'GHS', 'value' => 8500.00,   'margin' => 255.00, 'usd' => 551.95,  'customer' => 'Batch BTH-9039 (85 rows)',  'ref' => 'TXN-994098', 'status' => 'Completed'],
    ['id' => 'MOR-9097', 'date' => 'Nov 22, 12:19 PM','product' => 'Spotify Premium Membership',    'qty' => 30,  'channel' => 'Portal',      'cur' => 'USD', 'value' => 1800.00,   'margin' => 90.00,  'usd' => 1800.00, 'customer' => 'gift@streamdesk.example',   'ref' => 'TXN-994097', 'status' => 'Completed'],
    ['id' => 'MOR-9096', 'date' => 'Nov 21, 9:55 AM', 'product' => 'PlayStation Console Credit',    'qty' => 12,  'channel' => 'API',         'cur' => 'USD', 'value' => 600.00,    'margin' => 24.00,  'usd' => 600.00,  'customer' => 'api@kora-retail.example',   'ref' => 'TXN-994096', 'status' => 'Failed'],
    ['id' => 'MOR-9095', 'date' => 'Nov 20, 3:05 PM', 'product' => 'Global 3 GB eSIM',              'qty' => 22,  'channel' => 'Portal',      'cur' => 'USD', 'value' => 528.00,    'margin' => 63.36,  'usd' => 528.00,  'customer' => 'desk@atlasfly.example',     'ref' => 'TXN-994095', 'status' => 'Completed'],
];

// Single-source Wholesale Catalogue hydrated strictly from app/data/platform-api.php
$nvMerchantCatalogue = [];
$nvDivCatMap = [
    'gift-cards'       => 'Gift cards',
    'gaming'           => 'Gaming',
    'digital-products' => 'Software & cloud',
];
foreach (nv_platform_gift_cards('../') as $gc) {
    $mPct   = (float) ($gc['margin_pct'] ?? 5.0);
    $retUsd = (float) ($gc['denominations'][0] ?? $gc['price_from'] ?? 10.00);
    $whoUsd = round($retUsd * (1 - $mPct / 100), 2);
    $nvMerchantCatalogue[] = [
        'sku'           => (string) $gc['sku'],
        'name'          => (string) $gc['name'],
        'brand'         => (string) $gc['brand'],
        'category'      => $nvDivCatMap[(string) ($gc['division'] ?? 'gift-cards')] ?? 'Gift cards',
        'region'        => (string) ($gc['region'] ?? 'Global'),
        'denominations' => $gc['denominations'] ?? [$retUsd],
        'wholesale_usd' => $whoUsd,
        'retail_usd'    => $retUsd,
        'margin_pct'    => $mPct,
        'stock_mode'    => (string) ($gc['stock_mode'] ?? 'Instant API'),
        'min_qty'       => (int) ($gc['min_qty'] ?? 5),
        'status'        => 'Active',
        'logo'          => (string) ($gc['logo'] ?? ''),
        'bg'            => (string) ($gc['bg'] ?? '#061B52'),
        'fg'            => '#FFFFFF',
        'short'         => (string) ($gc['mono'] ?? 'NV'),
        'colors'        => $gc['colors'] ?? ['#061B52', '#2B5BFF'],
    ];
}
// Append home-country real telecom operators (Airtime + popular Data plan)
$nvHomeTel = $nvMerchantTelecom[$nvMerchantDefaultCountry] ?? [];
foreach (($nvHomeTel['operators'] ?? []) as $op) {
    $opComm = (float) ($op['airtime']['commission_pct'] ?? 4.0);
    $airRet = 10.00;
    $nvMerchantCatalogue[] = [
        'sku'           => 'AIR-' . strtoupper(str_replace('-', '_', (string) $op['id'])),
        'name'          => (string) $op['name'] . ' Airtime',
        'brand'         => (string) $op['name'],
        'category'      => 'Airtime',
        'region'        => (string) ($nvHomeTel['name'] ?? 'Nigeria'),
        'denominations' => $op['airtime']['presets_usd'] ?? [5, 10, 20, 50],
        'wholesale_usd' => round($airRet * (1 - $opComm / 100), 2),
        'retail_usd'    => $airRet,
        'margin_pct'    => $opComm,
        'stock_mode'    => 'Instant API',
        'min_qty'       => 10,
        'status'        => 'Active',
        'logo'          => (string) ($op['logo'] ?? ''),
        'bg'            => (string) ($op['bg'] ?? '#061B52'),
        'fg'            => '#FFFFFF',
        'short'         => (string) ($op['mono'] ?? 'NV'),
        'colors'        => [(string) ($op['color'] ?? '#2B5BFF'), '#061B52'],
    ];
    if (!empty($op['data_plans'][0])) {
        $dp = $op['data_plans'][count($op['data_plans']) > 2 ? 2 : 0];
        $dpRet = (float) ($dp['price_usd'] ?? 5.00);
        $nvMerchantCatalogue[] = [
            'sku'           => (string) $dp['sku'],
            'name'          => (string) $op['name'] . ' ' . (string) $dp['label'] . ' (' . (string) $dp['validity'] . ')',
            'brand'         => (string) $op['name'],
            'category'      => 'Mobile data',
            'region'        => (string) ($nvHomeTel['name'] ?? 'Nigeria'),
            'denominations' => [$dpRet],
            'wholesale_usd' => round($dpRet * (1 - $opComm / 100), 2),
            'retail_usd'    => $dpRet,
            'margin_pct'    => $opComm,
            'stock_mode'    => 'Instant API',
            'min_qty'       => 10,
            'status'        => 'Active',
            'logo'          => (string) ($op['logo'] ?? ''),
            'bg'            => (string) ($op['bg'] ?? '#061B52'),
            'fg'            => '#FFFFFF',
            'short'         => (string) ($op['mono'] ?? 'NV'),
            'colors'        => [(string) ($op['color'] ?? '#2B5BFF'), '#061B52'],
        ];
    }
}
// Append featured Travel eSIM plans from app/data/esim.php
foreach (array_slice(nv_platform_esims(null, '../'), 0, 4) as $ep) {
    $epRet = (float) ($ep['price'] ?? 15.00);
    $nvMerchantCatalogue[] = [
        'sku'           => 'ES-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $ep['slug']), 0, 10)),
        'name'          => (string) $ep['name'] . ' eSIM (' . (int) $ep['days'] . ' days)',
        'brand'         => 'Airalo',
        'category'      => 'Travel eSIMs',
        'region'        => (string) ($ep['destination'] ?? 'Global'),
        'denominations' => [$epRet],
        'wholesale_usd' => round($epRet * 0.88, 2),
        'retail_usd'    => $epRet,
        'margin_pct'    => 12.0,
        'stock_mode'    => 'Instant API',
        'min_qty'       => 5,
        'status'        => 'Active',
        'logo'          => nv_platform_asset_url('assets/images/brands/airalo.svg', '../'),
        'bg'            => '#FFFFFF',
        'fg'            => '#061B52',
        'short'         => 'ES',
        'colors'        => ['#061B52', '#2B5BFF'],
    ];
}

// Reconciled Bulk order batches + centralized per-row breakdowns
$nvMerchantBatches = [
    ['id' => 'BTH-9041', 'date' => 'Nov 24, 1:45 PM', 'title' => 'Lagos field staff 5GB data',    'channel' => 'CSV upload',     'rows' => 120, 'ok' => 120, 'failed' => 0, 'cur' => 'NGN', 'total' => 1550400.0, 'usd' => 1020.00, 'status' => 'Completed', 'ref' => 'TXN-994103'],
    ['id' => 'BTH-9039', 'date' => 'Nov 22, 5:40 PM', 'title' => 'Accra partner airtime run',     'channel' => 'CSV upload',     'rows' => 85,  'ok' => 85,  'failed' => 0, 'cur' => 'GHS', 'total' => 8500.00,   'usd' => 551.95,  'status' => 'Completed', 'ref' => 'TXN-994098'],
    ['id' => 'BTH-9036', 'date' => 'Nov 19, 10:15 AM','title' => 'Holiday Amazon $50 incentives', 'channel' => 'Manual builder', 'rows' => 30,  'ok' => 28,  'failed' => 2, 'cur' => 'USD', 'total' => 1425.00,   'usd' => 1425.00, 'status' => 'Partial',   'ref' => 'TXN-993910'],
    ['id' => 'BTH-9031', 'date' => 'Nov 15, 4:02 PM', 'title' => 'Nairobi Safaricom data batch',  'channel' => 'CSV upload',     'rows' => 64,  'ok' => 64,  'failed' => 0, 'cur' => 'KES', 'total' => 83200.00,  'usd' => 644.96,  'status' => 'Completed', 'ref' => 'TXN-993640'],
    ['id' => 'BTH-9024', 'date' => 'Nov 09, 9:30 AM', 'title' => 'PlayStation $50 distributor',   'channel' => 'CSV upload',     'rows' => 15,  'ok' => 0,   'failed' => 15,'cur' => 'USD', 'total' => 720.00,    'usd' => 720.00,  'status' => 'Failed',    'ref' => 'TXN-993102'],
];

$nvMerchantBatchItems = [
    'BTH-9041' => [
        ['sku' => 'MTN-NG-10GB-30D', 'name' => 'MTN Nigeria 5GB Data Bundle', 'recipient' => '+234 803 551 0912', 'qty' => 40, 'usd' => 340.00, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'MTN-NG-10GB-30D', 'name' => 'MTN Nigeria 5GB Data Bundle', 'recipient' => '+234 806 218 4401', 'qty' => 40, 'usd' => 340.00, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'MTN-NG-10GB-30D', 'name' => 'MTN Nigeria 5GB Data Bundle', 'recipient' => '+234 809 772 1903', 'qty' => 40, 'usd' => 340.00, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-9039' => [
        ['sku' => 'AIR-MTN_GH', 'name' => 'MTN Ghana Airtime Top-up', 'recipient' => '+233 24 890 1122', 'qty' => 30, 'usd' => 194.81, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'AIR-MTN_GH', 'name' => 'MTN Ghana Airtime Top-up', 'recipient' => '+233 55 412 8830', 'qty' => 30, 'usd' => 194.81, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'AIR-MTN_GH', 'name' => 'MTN Ghana Airtime Top-up', 'recipient' => '+233 24 301 9944', 'qty' => 25, 'usd' => 162.33, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-9036' => [
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'ada.okafor@client-a.example',   'qty' => 5, 'usd' => 237.50, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'tunde.bello@roamhub.ng',        'qty' => 5, 'usd' => 237.50, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'invalid-box@bounce.example',    'qty' => 1, 'usd' => 47.50,  'status' => 'Failed',    'reason' => 'Recipient email bounced (auto-refunded)'],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'kofi.mensah@paygrid.africa',    'qty' => 6, 'usd' => 285.00, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'ops@apexconsulting.example',    'qty' => 6, 'usd' => 285.00, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'gift@streamdesk.example',       'qty' => 6, 'usd' => 285.00, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'GC-AMZ-US', 'name' => 'Amazon US Gift Card $50', 'recipient' => 'blocked@old-domain.example',    'qty' => 1, 'usd' => 47.50,  'status' => 'Failed',    'reason' => 'Supplier rate limit timeout (retryable)'],
    ],
    'BTH-9031' => [
        ['sku' => 'SAF-KE-10GB-30D', 'name' => 'Safaricom 10GB Data Bundle', 'recipient' => '+254 722 410 903', 'qty' => 32, 'usd' => 322.48, 'status' => 'Delivered', 'reason' => ''],
        ['sku' => 'SAF-KE-10GB-30D', 'name' => 'Safaricom 10GB Data Bundle', 'recipient' => '+254 701 889 214', 'qty' => 32, 'usd' => 322.48, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-9024' => [
        ['sku' => 'GC-PSN-GL', 'name' => 'PlayStation Store $50', 'recipient' => 'fulfil@lagosgamers.ng',    'qty' => 8, 'usd' => 384.00, 'status' => 'Failed', 'reason' => 'PlayStation supplier 503 outage (auto-refunded)'],
        ['sku' => 'GC-PSN-GL', 'name' => 'PlayStation Store $50', 'recipient' => 'desk@atlasfly.example',    'qty' => 7, 'usd' => 336.00, 'status' => 'Failed', 'reason' => 'PlayStation supplier 503 outage (auto-refunded)'],
    ],
];

// Code Vault (Inventory) - real global brands & masked pins
$nvMerchantInventory = [
    ['id' => 'INV-5501', 'sku' => 'GC-AMZ-050',  'product' => 'Amazon US Gift Card $50',       'brand' => 'Amazon',      'code' => 'AMZN-****-****-91K2', 'batch' => 'STK-2611A', 'cost_usd' => 47.50, 'expiry' => 'Dec 2028', 'status' => 'Available'],
    ['id' => 'INV-5502', 'sku' => 'GC-AMZ-050',  'product' => 'Amazon US Gift Card $50',       'brand' => 'Amazon',      'code' => 'AMZN-****-****-48M7', 'batch' => 'STK-2611A', 'cost_usd' => 47.50, 'expiry' => 'Dec 2028', 'status' => 'Available'],
    ['id' => 'INV-5503', 'sku' => 'GC-APL-100',  'product' => 'Apple Gift Card $100',          'brand' => 'Apple',       'code' => 'X9P2-****-****-77LQ', 'batch' => 'STK-2611B', 'cost_usd' => 96.00, 'expiry' => 'No expiry','status' => 'Reserved'],
    ['id' => 'INV-5504', 'sku' => 'GC-NFLX-030', 'product' => 'Netflix Gift Card $30',         'brand' => 'Netflix',     'code' => 'NFLX-****-****-30D8', 'batch' => 'STK-2610C', 'cost_usd' => 28.50, 'expiry' => 'Jun 2027', 'status' => 'Available'],
    ['id' => 'INV-5505', 'sku' => 'GM-STM-025',  'product' => 'Steam PC Wallet $25',           'brand' => 'Steam',       'code' => 'STM8-****-****-55TR', 'batch' => 'STK-2610D', 'cost_usd' => 23.88, 'expiry' => 'No expiry','status' => 'Delivered'],
    ['id' => 'INV-5506', 'sku' => 'GM-PSN-050',  'product' => 'PlayStation Store $50',         'brand' => 'PlayStation', 'code' => 'PSN4-****-****-12WX', 'batch' => 'STK-2609A', 'cost_usd' => 48.00, 'expiry' => 'Sep 2027', 'status' => 'Available'],
    ['id' => 'INV-5507', 'sku' => 'SW-SPT-006',  'product' => 'Spotify Premium 6-Month Code',  'brand' => 'Spotify',     'code' => 'SPT6-****-****-88BZ', 'batch' => 'STK-2611E', 'cost_usd' => 57.00, 'expiry' => 'Mar 2027', 'status' => 'Delivered'],
    ['id' => 'INV-5508', 'sku' => 'SW-MS365-1Y', 'product' => 'Microsoft 365 Business 1-Year', 'brand' => 'Microsoft',   'code' => 'MS36-****-****-64HY', 'batch' => 'STK-2611F', 'cost_usd' => 91.08, 'expiry' => 'Nov 2027', 'status' => 'Available'],
    ['id' => 'INV-5509', 'sku' => 'SW-NVPN-1Y',  'product' => 'NordVPN Complete 1-Year Key',   'brand' => 'NordVPN',     'code' => 'NVPN-****-****-19CV', 'batch' => 'STK-2608B', 'cost_usd' => 27.60, 'expiry' => 'Oct 2026', 'status' => 'Expired'],
];

// Customer markup rules
$nvMerchantPricingRules = [
    ['id' => 'RUL-101', 'name' => 'Retail Gift Card Standard',  'category' => 'Gift cards',       'channel' => 'All channels', 'type' => 'Percentage markup', 'value' => '+5.0%',  'min_order' => '$10.00',  'margin' => '5.0%',  'status' => 'Active'],
    ['id' => 'RUL-102', 'name' => 'API Partner Telecom Tier',   'category' => 'Airtime & Data',   'channel' => 'API',          'type' => 'Percentage markup', 'value' => '+3.0%',  'min_order' => '$25.00',  'margin' => '3.0%',  'status' => 'Active'],
    ['id' => 'RUL-103', 'name' => 'Travel eSIM Roaming Markup', 'category' => 'Travel eSIMs',     'channel' => 'Portal',       'type' => 'Percentage markup', 'value' => '+12.0%', 'min_order' => '$15.00',  'margin' => '12.0%', 'status' => 'Active'],
    ['id' => 'RUL-104', 'name' => 'B2B Software Bundle Rate',   'category' => 'Software & cloud', 'channel' => 'Portal',       'type' => 'Fixed + Percent',   'value' => '+8.0%',  'min_order' => '$50.00',  'margin' => '8.0%',  'status' => 'Active'],
    ['id' => 'RUL-105', 'name' => 'High-Volume Gaming Rebate',  'category' => 'Gaming',           'channel' => 'API',          'type' => 'Tiered discount',   'value' => '+4.2%',  'min_order' => '$500.00', 'margin' => '4.2%',  'status' => 'Active'],
    ['id' => 'RUL-106', 'name' => 'Weekend Flash Promo',        'category' => 'Gift cards',       'channel' => 'Payment Link', 'type' => 'Percentage markup', 'value' => '+2.5%',  'min_order' => '$20.00',  'margin' => '2.5%',  'status' => 'Paused'],
];

// Plan & fee schedule
$nvMerchantFeeSchedule = [
    ['item' => 'Wholesale API & Portal Orders',  'rate' => '0.0% platform fee',  'notes' => 'Included in wholesale buy price'],
    ['item' => 'Customer Invoice Collections',   'rate' => '1.2% + $0.25',       'notes' => 'Capped at $12.00 per settled invoice'],
    ['item' => 'Payment Link Checkouts',         'rate' => '1.5% local / 2.9% intl','notes' => 'Settled straight to native currency wallet'],
    ['item' => 'Multi-Currency FX Conversion',   'rate' => '0.45% spread',       'notes' => 'Locked 60s quote via wallet.fx.execute'],
    ['item' => 'Bank & Mobile Money Payouts',    'rate' => '$0.50 / NGN 50 flat','notes' => 'Dual-control approval required above $1,000'],
    ['item' => 'Code Vault Storage & Delivery',  'rate' => 'Free up to 50k codes','notes' => 'AES-256 encrypted PIN storage'],
];

$nvMerchantMonthly = [
    ['m' => 'Jun', 'sales' => 31200, 'margin' => 2100],
    ['m' => 'Jul', 'sales' => 35800, 'margin' => 2480],
    ['m' => 'Aug', 'sales' => 38900, 'margin' => 2610],
    ['m' => 'Sep', 'sales' => 41200, 'margin' => 2890],
    ['m' => 'Oct', 'sales' => 45100, 'margin' => 3150],
    ['m' => 'Nov', 'sales' => 48210, 'margin' => 3420],
];

$nvMerchantMix = [
    ['label' => 'Gift cards',       'pct' => 38, 'color' => 'var(--nv-brand-orange)'],
    ['label' => 'Airtime',          'pct' => 22, 'color' => 'var(--nv-brand-blue)'],
    ['label' => 'Mobile data',      'pct' => 14, 'color' => '#0A8F5E'],
    ['label' => 'Travel eSIMs',     'pct' => 10, 'color' => 'var(--nv-brand-violet)'],
    ['label' => 'Gaming',           'pct' => 9,  'color' => '#E05237'],
    ['label' => 'Software & cloud', 'pct' => 7,  'color' => '#DC2A6C'],
];

$nvMerchantCountries = [
    ['code' => 'NG', 'name' => 'Nigeria',        'orders' => 1240],
    ['code' => 'GH', 'name' => 'Ghana',          'orders' => 520],
    ['code' => 'KE', 'name' => 'Kenya',          'orders' => 410],
    ['code' => 'ZA', 'name' => 'South Africa',   'orders' => 380],
    ['code' => 'GB', 'name' => 'United Kingdom', 'orders' => 290],
    ['code' => 'US', 'name' => 'United States',  'orders' => 210],
];

$nvMerchantExports = [
    ['id' => 'RPT-4091', 'name' => 'Daily sales & margin summary',    'period' => 'Nov 01 - Nov 24, 2026', 'format' => 'CSV', 'generated' => 'Nov 24, 2026', 'rows' => 3184, 'status' => 'Ready'],
    ['id' => 'RPT-4088', 'name' => 'Multi-currency settlement batch', 'period' => 'November 2026',         'format' => 'CSV', 'generated' => 'Nov 23, 2026', 'rows' => 18,   'status' => 'Ready'],
    ['id' => 'RPT-4082', 'name' => 'API request & latency audit',     'period' => 'Last 7 days',           'format' => 'CSV', 'generated' => 'Nov 22, 2026', 'rows' => 4812, 'status' => 'Ready'],
    ['id' => 'RPT-4075', 'name' => 'Wholesale margin & fee report',   'period' => 'October 2026',          'format' => 'PDF', 'generated' => 'Nov 01, 2026', 'rows' => 2890, 'status' => 'Ready'],
    ['id' => 'RPT-4069', 'name' => 'Customer spend & channel export', 'period' => 'Q3 2026',               'format' => 'CSV', 'generated' => 'Oct 05, 2026', 'rows' => 7420, 'status' => 'Ready'],
];

// Header bell + notifications page data
$nvMerchantNotifs = [
    [
        'id'     => 'MNT-201',
        'cat'    => 'Wallet',
        'tone'   => 'emerald',
        'title'  => 'Settlement of $2,310.00 scheduled for tomorrow',
        'body'   => 'Your net settlement batch STL-8841 for USD & NGN collections has cleared reconciliation and is queued for payout.',
        'time'   => '25m ago',
        'unread' => true,
        'cta'    => 'View settlements',
        'href'   => 'index.php?page=settlements',
    ],
    [
        'id'     => 'MNT-202',
        'cat'    => 'Security',
        'tone'   => 'orange',
        'title'  => 'API key rotation due in 21 days',
        'body'   => 'Production key nv_live_49a2... approaches your 90-day rotation policy. Rotate safely with zero downtime.',
        'time'   => '2h ago',
        'unread' => true,
        'cta'    => 'Manage keys',
        'href'   => 'index.php?page=developers&tab=keys',
    ],
    [
        'id'     => 'MNT-203',
        'cat'    => 'Order',
        'tone'   => 'blue',
        'title'  => 'Bulk order MOR-9103 delivered (120/120)',
        'body'   => 'All 120 MTN Nigeria 5GB bundles in your bulk CSV batch were confirmed by the carrier.',
        'time'   => 'Yesterday',
        'unread' => false,
        'cta'    => 'View orders',
        'href'   => 'index.php?page=orders',
    ],
    [
        'id'     => 'MNT-204',
        'cat'    => 'Account',
        'tone'   => 'violet',
        'title'  => 'Payout PAY-7741 approved by Finance',
        'body'   => 'Dual-control approval completed for ₦850,000 payout to First Heritage Bank ending 4417.',
        'time'   => 'Nov 22',
        'unread' => false,
        'cta'    => 'View payouts',
        'href'   => 'index.php?page=payouts',
    ],
];

$nvMerchantIncidents = [
    [
        'id'       => 'INC-314',
        'title'    => 'Airtime carrier latency in East Africa',
        'service'  => 'Airtime & Data API',
        'severity' => 'Medium',
        'status'   => 'Investigating',
        'updated'  => 'Nov 24, 1:40 PM',
        'impact'   => 'Kenya and Tanzania top-up confirmations may take up to 45 seconds. Automatic fallback route is active.',
    ],
    [
        'id'       => 'INC-311',
        'title'    => 'Webhook delivery queue spike cleared',
        'service'  => 'Outbound Webhooks',
        'severity' => 'Low',
        'status'   => 'Resolved',
        'updated'  => 'Nov 22, 6:15 PM',
        'impact'   => 'All queued order.completed events were delivered with 99.2% 2xx success.',
    ],
    [
        'id'       => 'INC-306',
        'title'    => 'EU eSIM QR provisioning maintenance',
        'service'  => 'Travel eSIM',
        'severity' => 'Low',
        'status'   => 'Resolved',
        'updated'  => 'Nov 19, 3:00 AM',
        'impact'   => 'Scheduled 15-minute supplier upgrade completed with zero failed orders.',
    ],
];

// Dedicated Merchant customer schema (email, phone, acquisition channel, orders, multi-currency spend)
$nvMerchantCustomers = [
    ['id' => 'CUS-4108', 'name' => 'Kora Retail Ltd',       'email' => 'api@kora-retail.example',   'phone' => '+234 803 551 0912', 'country' => 'Nigeria',        'channel' => 'API',          'orders' => 142, 'cur' => 'USD', 'spent' => 18420.00,  'usd' => 18420.00, 'last_active' => '2h ago',     'status' => 'VIP'],
    ['id' => 'CUS-4107', 'name' => 'RoamHub Travel Ltd',    'email' => 'tunde.bello@roamhub.ng',    'phone' => '+234 809 221 7780', 'country' => 'Nigeria',        'channel' => 'Invoice',      'orders' => 38,  'cur' => 'EUR', 'spent' => 6420.00,   'usd' => 6978.26,  'last_active' => 'Today',      'status' => 'VIP'],
    ['id' => 'CUS-4106', 'name' => 'PayGrid Africa',        'email' => 'orders@paygrid.africa',     'phone' => '+233 24 890 1122',  'country' => 'Ghana',          'channel' => 'API',          'orders' => 94,  'cur' => 'GHS', 'spent' => 94500.00,  'usd' => 6136.36,  'last_active' => 'Yesterday',  'status' => 'Active'],
    ['id' => 'CUS-4105', 'name' => 'Apex Consulting Group', 'email' => 'it@apexconsulting.example', 'phone' => '+44 20 7946 0821',  'country' => 'United Kingdom', 'channel' => 'Portal',       'orders' => 19,  'cur' => 'GBP', 'spent' => 4120.00,   'usd' => 5215.19,  'last_active' => 'Nov 23',     'status' => 'Active'],
    ['id' => 'CUS-4104', 'name' => 'Lagos Gamers Arena',    'email' => 'fulfil@lagosgamers.ng',     'phone' => '+234 802 908 4412', 'country' => 'Nigeria',        'channel' => 'Payment Link', 'orders' => 67,  'cur' => 'NGN', 'spent' => 5928000.0, 'usd' => 3900.00,  'last_active' => 'Nov 23',     'status' => 'Active'],
    ['id' => 'CUS-4103', 'name' => 'StreamDesk Media',      'email' => 'gift@streamdesk.example',   'phone' => '+1 415 555 0198',   'country' => 'United States',  'channel' => 'Invoice',      'orders' => 24,  'cur' => 'USD', 'spent' => 3180.00,   'usd' => 3180.00,  'last_active' => 'Nov 22',     'status' => 'Active'],
    ['id' => 'CUS-4102', 'name' => 'Savanna Tech Kenya',    'email' => 'ops@savannatech.co.ke',     'phone' => '+254 722 410 903',  'country' => 'Kenya',          'channel' => 'Payment Link', 'orders' => 16,  'cur' => 'KES', 'spent' => 219300.00, 'usd' => 1700.00,  'last_active' => 'Nov 19',     'status' => 'Active'],
    ['id' => 'CUS-4101', 'name' => 'AtlasFly Concierge',    'email' => 'desk@atlasfly.example',     'phone' => '+44 20 7946 0332',  'country' => 'United Kingdom', 'channel' => 'Portal',       'orders' => 6,   'cur' => 'USD', 'spent' => 640.00,    'usd' => 640.00,   'last_active' => 'Oct 28',     'status' => 'Inactive'],
];

// Customer invoices issued by Brightpath Retail Ltd (separate from NESVRA platform billing)
$nvMerchantInvoices = [
    ['id' => 'INV-7041', 'customer' => 'RoamHub Travel Ltd',    'email' => 'tunde.bello@roamhub.ng',    'date' => 'Nov 24, 2026', 'due' => 'Dec 08, 2026', 'cur' => 'EUR', 'amount' => 1440.00,   'usd' => 1565.22, 'items_count' => 3, 'status' => 'Sent',    'ref' => 'TXN-995041'],
    ['id' => 'INV-7040', 'customer' => 'Kora Retail Ltd',       'email' => 'api@kora-retail.example',   'date' => 'Nov 22, 2026', 'due' => 'Nov 29, 2026', 'cur' => 'USD', 'amount' => 2500.00,   'usd' => 2500.00, 'items_count' => 5, 'status' => 'Paid',    'ref' => 'TXN-995040'],
    ['id' => 'INV-7039', 'customer' => 'Apex Consulting Group', 'email' => 'it@apexconsulting.example', 'date' => 'Nov 20, 2026', 'due' => 'Dec 04, 2026', 'cur' => 'GBP', 'amount' => 980.00,    'usd' => 1240.51, 'items_count' => 2, 'status' => 'Paid',    'ref' => 'TXN-995039'],
    ['id' => 'INV-7038', 'customer' => 'Lagos Gamers Arena',    'email' => 'fulfil@lagosgamers.ng',     'date' => 'Nov 12, 2026', 'due' => 'Nov 19, 2026', 'cur' => 'NGN', 'amount' => 1216000.0, 'usd' => 800.00,  'items_count' => 4, 'status' => 'Overdue', 'ref' => 'TXN-995038'],
    ['id' => 'INV-7037', 'customer' => 'StreamDesk Media',      'email' => 'gift@streamdesk.example',   'date' => 'Nov 10, 2026', 'due' => 'Nov 24, 2026', 'cur' => 'USD', 'amount' => 1800.00,   'usd' => 1800.00, 'items_count' => 1, 'status' => 'Paid',    'ref' => 'TXN-995037'],
    ['id' => 'INV-7036', 'customer' => 'PayGrid Africa',        'email' => 'orders@paygrid.africa',     'date' => 'Nov 08, 2026', 'due' => 'Nov 22, 2026', 'cur' => 'GHS', 'amount' => 15400.00,  'usd' => 1000.00, 'items_count' => 2, 'status' => 'Paid',    'ref' => 'TXN-995036'],
    ['id' => 'INV-7035', 'customer' => 'Savanna Tech Kenya',    'email' => 'ops@savannatech.co.ke',     'date' => 'Nov 05, 2026', 'due' => 'Nov 19, 2026', 'cur' => 'KES', 'amount' => 96750.00,  'usd' => 750.00,  'items_count' => 3, 'status' => 'Overdue', 'ref' => 'TXN-995035'],
    ['id' => 'INV-7034', 'customer' => 'AtlasFly Concierge',    'email' => 'desk@atlasfly.example',     'date' => 'Nov 24, 2026', 'due' => 'Dec 15, 2026', 'cur' => 'USD', 'amount' => 528.00,    'usd' => 528.00,  'items_count' => 1, 'status' => 'Draft',   'ref' => 'TXN-995034'],
];

// Separate NESVRA platform fee bills (fixes core demo duplicate dataset bug)
$nvMerchantPlatformBills = [
    ['id' => 'NBL-3091', 'period' => 'November 2026 (MTD)', 'desc' => 'Payment link & invoice processing fees', 'date' => 'Nov 24, 2026', 'cur' => 'USD', 'amount' => 142.80, 'status' => 'Due',  'ref' => 'FEE-3091'],
    ['id' => 'NBL-3090', 'period' => 'October 2026',        'desc' => 'Monthly platform & payout rail fees',    'date' => 'Nov 01, 2026', 'cur' => 'USD', 'amount' => 186.40, 'status' => 'Paid', 'ref' => 'FEE-3090'],
    ['id' => 'NBL-3089', 'period' => 'September 2026',      'desc' => 'Monthly platform & payout rail fees',    'date' => 'Oct 01, 2026', 'cur' => 'USD', 'amount' => 164.15, 'status' => 'Paid', 'ref' => 'FEE-3089'],
    ['id' => 'NBL-3088', 'period' => 'August 2026',         'desc' => 'Monthly platform & FX spread statement', 'date' => 'Sep 01, 2026', 'cur' => 'USD', 'amount' => 151.90, 'status' => 'Paid', 'ref' => 'FEE-3088'],
    ['id' => 'NBL-3087', 'period' => 'July 2026',           'desc' => 'Monthly platform & payout rail fees',    'date' => 'Aug 01, 2026', 'cur' => 'USD', 'amount' => 129.50, 'status' => 'Paid', 'ref' => 'FEE-3087'],
];

// Multi-currency payment links
$nvMerchantPaymentLinks = [
    ['id' => 'PLK-5021', 'title' => 'Amazon $50 Gift Card Checkout', 'slug' => 'amazon-50',       'url' => 'https://pay.nesvra.example/brightpath/amazon-50',       'cur' => 'USD', 'amount' => 50.00,    'type' => 'Fixed',  'payments' => 128, 'collected' => 6400.00,   'usd' => 6400.00, 'status' => 'Active'],
    ['id' => 'PLK-5020', 'title' => 'Lagos Wholesale Top-up Link',    'slug' => 'lagos-topup',     'url' => 'https://pay.nesvra.example/brightpath/lagos-topup',     'cur' => 'NGN', 'amount' => null,     'type' => 'Custom', 'payments' => 64,  'collected' => 4864000.0, 'usd' => 3200.00, 'status' => 'Active'],
    ['id' => 'PLK-5019', 'title' => 'Europe Travel eSIM 10GB',        'slug' => 'eu-esim-10gb',    'url' => 'https://pay.nesvra.example/brightpath/eu-esim-10gb',    'cur' => 'EUR', 'amount' => 24.00,    'type' => 'Fixed',  'payments' => 92,  'collected' => 2208.00,   'usd' => 2400.00, 'status' => 'Active'],
    ['id' => 'PLK-5018', 'title' => 'Microsoft 365 Annual Seat',      'slug' => 'ms365-annual',    'url' => 'https://pay.nesvra.example/brightpath/ms365-annual',    'cur' => 'GBP', 'amount' => 78.00,    'type' => 'Fixed',  'payments' => 21,  'collected' => 1638.00,   'usd' => 2073.42, 'status' => 'Active'],
    ['id' => 'PLK-5017', 'title' => 'Accra Airtime Partner Deposit',  'slug' => 'accra-deposit',   'url' => 'https://pay.nesvra.example/brightpath/accra-deposit',   'cur' => 'GHS', 'amount' => null,     'type' => 'Custom', 'payments' => 35,  'collected' => 19250.00,  'usd' => 1250.00, 'status' => 'Active'],
    ['id' => 'PLK-5016', 'title' => 'Holiday Gaming Bundle Promo',    'slug' => 'gaming-holiday',  'url' => 'https://pay.nesvra.example/brightpath/gaming-holiday',  'cur' => 'USD', 'amount' => 75.00,    'type' => 'Fixed',  'payments' => 14,  'collected' => 1050.00,   'usd' => 1050.00, 'status' => 'Paused'],
];

// Merchant payouts (multi-currency with maker-checker approvals)
$nvMerchantPayouts = [
    ['id' => 'PAY-7745', 'date' => 'Nov 24, 2:30 PM', 'beneficiary' => 'Brightpath Operating USD',  'bank' => 'Mercury Bank ··8821',      'cur' => 'USD', 'amount' => 1850.00,  'usd' => 1850.00, 'fee' => 0.50,  'status' => 'Pending approval', 'approver' => 'Pending Finance', 'ref' => 'POT-997745'],
    ['id' => 'PAY-7744', 'date' => 'Nov 24, 11:05 AM','beneficiary' => 'First Heritage Bank NGN',   'bank' => 'First Heritage ··4417',    'cur' => 'NGN', 'amount' => 850000.0, 'usd' => 559.21,  'fee' => 50.00, 'status' => 'Completed',        'approver' => 'Kola Adeyemi',    'ref' => 'POT-997744'],
    ['id' => 'PAY-7743', 'date' => 'Nov 23, 4:18 PM', 'beneficiary' => 'Accra Treasury MoMo',       'bank' => 'MTN MoMo ··3309',          'cur' => 'GHS', 'amount' => 4200.00,  'usd' => 272.73,  'fee' => 8.00,  'status' => 'Processing',       'approver' => 'Tomiwa Ojo',      'ref' => 'POT-997743'],
    ['id' => 'PAY-7742', 'date' => 'Nov 22, 9:40 AM', 'beneficiary' => 'Brightpath EU Settlement',  'bank' => 'Wise Business EUR ··1104', 'cur' => 'EUR', 'amount' => 920.00,   'usd' => 1000.00, 'fee' => 0.50,  'status' => 'Completed',        'approver' => 'Kola Adeyemi',    'ref' => 'POT-997742'],
    ['id' => 'PAY-7741', 'date' => 'Nov 21, 5:12 PM', 'beneficiary' => 'Brightpath Operating USD',  'bank' => 'Mercury Bank ··8821',      'cur' => 'USD', 'amount' => 2400.00,  'usd' => 2400.00, 'fee' => 0.50,  'status' => 'Pending approval', 'approver' => 'Pending Owner',   'ref' => 'POT-997741'],
    ['id' => 'PAY-7740', 'date' => 'Nov 19, 3:02 PM', 'beneficiary' => 'UK Reserve Account GBP',    'bank' => 'Monzo Business ··6042',    'cur' => 'GBP', 'amount' => 640.00,   'usd' => 810.13,  'fee' => 0.50,  'status' => 'Rejected',         'approver' => 'Tomiwa Ojo',      'ref' => 'POT-997740'],
];

// Verified payout beneficiaries per currency
$nvMerchantBeneficiaries = [
    ['id' => 'BEN-201', 'name' => 'Brightpath Operating USD', 'bank' => 'Mercury Bank',           'account' => 'US89 ··8821',  'cur' => 'USD', 'rail' => 'ACH / Wire',      'status' => 'Verified'],
    ['id' => 'BEN-202', 'name' => 'First Heritage Bank NGN',  'bank' => 'First Heritage Bank',    'account' => '0124 ··4417',  'cur' => 'NGN', 'rail' => 'NIBSS Instant',   'status' => 'Verified'],
    ['id' => 'BEN-203', 'name' => 'Brightpath EU Settlement', 'bank' => 'Wise Business EUR',      'account' => 'BE68 ··1104',  'cur' => 'EUR', 'rail' => 'SEPA Instant',    'status' => 'Verified'],
    ['id' => 'BEN-204', 'name' => 'Accra Treasury MoMo',      'bank' => 'MTN Mobile Money Ghana', 'account' => '+233 ··3309',  'cur' => 'GHS', 'rail' => 'MTN MoMo',        'status' => 'Verified'],
    ['id' => 'BEN-205', 'name' => 'UK Reserve Account GBP',   'bank' => 'Monzo Business',         'account' => '04-00 ··6042', 'cur' => 'GBP', 'rail' => 'Faster Payments', 'status' => 'Verified'],
];

// Settlement batches per currency
$nvMerchantSettlements = [
    ['id' => 'STL-8841', 'date' => 'Nov 25, 2026', 'cur' => 'USD', 'orders' => 118, 'gross' => 2350.00,   'fees' => 40.00,    'net' => 2310.00,   'usd' => 2310.00, 'status' => 'Scheduled',   'ref' => 'SET-998841'],
    ['id' => 'STL-8840', 'date' => 'Nov 24, 2026', 'cur' => 'NGN', 'orders' => 240, 'gross' => 2450000.0, 'fees' => 38000.0,  'net' => 2412000.0, 'usd' => 1586.84, 'status' => 'Settled',     'ref' => 'SET-998840'],
    ['id' => 'STL-8839', 'date' => 'Nov 23, 2026', 'cur' => 'EUR', 'orders' => 44,  'gross' => 1120.00,   'fees' => 22.40,    'net' => 1097.60,   'usd' => 1193.04, 'status' => 'Settled',     'ref' => 'SET-998839'],
    ['id' => 'STL-8838', 'date' => 'Nov 22, 2026', 'cur' => 'GHS', 'orders' => 96,  'gross' => 12800.00,  'fees' => 256.00,   'net' => 12544.00,  'usd' => 814.55,  'status' => 'Reconciling', 'ref' => 'SET-998838'],
    ['id' => 'STL-8837', 'date' => 'Nov 21, 2026', 'cur' => 'GBP', 'orders' => 31,  'gross' => 890.00,    'fees' => 17.80,    'net' => 872.20,    'usd' => 1104.05, 'status' => 'Settled',     'ref' => 'SET-998837'],
    ['id' => 'STL-8836', 'date' => 'Nov 20, 2026', 'cur' => 'USD', 'orders' => 102, 'gross' => 1980.00,   'fees' => 31.20,    'net' => 1948.80,   'usd' => 1948.80, 'status' => 'Settled',     'ref' => 'SET-998836'],
];

// Reconciliation runs
$nvMerchantReconciliation = [
    ['id' => 'REC-904', 'period' => 'Nov 18 - Nov 24, 2026', 'cur' => 'USD', 'matched' => 220, 'exceptions' => 0, 'variance' => '$0.00',       'status' => 'Matched'],
    ['id' => 'REC-903', 'period' => 'Nov 18 - Nov 24, 2026', 'cur' => 'NGN', 'matched' => 239, 'exceptions' => 1, 'variance' => '₦4,500',      'status' => 'Action required'],
    ['id' => 'REC-902', 'period' => 'Nov 11 - Nov 17, 2026', 'cur' => 'EUR', 'matched' => 86,  'exceptions' => 0, 'variance' => '€0.00',       'status' => 'Matched'],
    ['id' => 'REC-901', 'period' => 'Nov 11 - Nov 17, 2026', 'cur' => 'GHS', 'matched' => 96,  'exceptions' => 0, 'variance' => 'GH₵0.00',     'status' => 'Matched'],
];

// Multi-currency merchant wallet transactions
$nvMerchantTransactions = [
    ['id' => 'MTX-6108', 'date' => 'Nov 24, 3:12 PM', 'desc' => 'Wholesale API order MOR-9104',     'type' => 'Debit',      'cur' => 'USD', 'amount' => -1187.50,   'usd' => 1187.50, 'status' => 'Completed',  'ref' => 'TXN-994104'],
    ['id' => 'MTX-6107', 'date' => 'Nov 24, 1:45 PM', 'desc' => 'Settlement batch STL-8840',        'type' => 'Settlement', 'cur' => 'NGN', 'amount' => 2412000.0,  'usd' => 1586.84, 'status' => 'Completed',  'ref' => 'SET-998840'],
    ['id' => 'MTX-6106', 'date' => 'Nov 24, 11:05 AM','desc' => 'Payout to First Heritage ··4417',  'type' => 'Payout',     'cur' => 'NGN', 'amount' => -850000.0,  'usd' => 559.21,  'status' => 'Completed',  'ref' => 'POT-997744'],
    ['id' => 'MTX-6105', 'date' => 'Nov 23, 6:15 PM', 'desc' => 'FX Convert NGN to USD (locked)',   'type' => 'FX',         'cur' => 'USD', 'amount' => 1000.00,    'usd' => 1000.00, 'status' => 'Completed',  'ref' => 'FX-996105'],
    ['id' => 'MTX-6104', 'date' => 'Nov 23, 4:02 PM', 'desc' => 'Customer invoice INV-7040 paid',   'type' => 'Credit',     'cur' => 'USD', 'amount' => 2500.00,    'usd' => 2500.00, 'status' => 'Completed',  'ref' => 'TXN-995040'],
    ['id' => 'MTX-6103', 'date' => 'Nov 22, 5:40 PM', 'desc' => 'Bulk airtime run MOR-9098',        'type' => 'Debit',      'cur' => 'GHS', 'amount' => -8500.00,   'usd' => 551.95,  'status' => 'Completed',  'ref' => 'TXN-994098'],
    ['id' => 'MTX-6102', 'date' => 'Nov 22, 9:40 AM', 'desc' => 'Payout to Wise Business ··1104',   'type' => 'Payout',     'cur' => 'EUR', 'amount' => -920.00,    'usd' => 1000.00, 'status' => 'Completed',  'ref' => 'POT-997742'],
    ['id' => 'MTX-6101', 'date' => 'Nov 20, 2:10 PM', 'desc' => 'Customer invoice INV-7039 paid',   'type' => 'Credit',     'cur' => 'GBP', 'amount' => 980.00,     'usd' => 1240.51, 'status' => 'Completed',  'ref' => 'TXN-995039'],
];

// Balanced double-entry ledger entries (matches docs/DATA-CONTRACTS.md LedgerEntry)
$nvMerchantLedger = [
    ['journal_id' => 'JRN-4404', 'date' => 'Nov 24, 3:12 PM', 'account_code' => '2100', 'account_name' => 'Merchant Wallet Liability', 'cur' => 'USD', 'debit' => 1187.50,   'credit' => 0.00,      'source_ref' => 'MOR-9104'],
    ['journal_id' => 'JRN-4404', 'date' => 'Nov 24, 3:12 PM', 'account_code' => '4100', 'account_name' => 'Wholesale Catalogue Rev',   'cur' => 'USD', 'debit' => 0.00,      'credit' => 1187.50,   'source_ref' => 'MOR-9104'],
    ['journal_id' => 'JRN-4403', 'date' => 'Nov 24, 1:45 PM', 'account_code' => '1120', 'account_name' => 'Settlement Clearing NGN',   'cur' => 'NGN', 'debit' => 2412000.0, 'credit' => 0.00,      'source_ref' => 'STL-8840'],
    ['journal_id' => 'JRN-4403', 'date' => 'Nov 24, 1:45 PM', 'account_code' => '2100', 'account_name' => 'Merchant Wallet Liability', 'cur' => 'NGN', 'debit' => 0.00,      'credit' => 2412000.0, 'source_ref' => 'STL-8840'],
    ['journal_id' => 'JRN-4402', 'date' => 'Nov 23, 4:02 PM', 'account_code' => '1100', 'account_name' => 'Collection Receivable USD', 'cur' => 'USD', 'debit' => 2500.00,   'credit' => 0.00,      'source_ref' => 'INV-7040'],
    ['journal_id' => 'JRN-4402', 'date' => 'Nov 23, 4:02 PM', 'account_code' => '2100', 'account_name' => 'Merchant Wallet Liability', 'cur' => 'USD', 'debit' => 0.00,      'credit' => 2500.00,   'source_ref' => 'INV-7040'],
    ['journal_id' => 'JRN-4401', 'date' => 'Nov 22, 9:40 AM', 'account_code' => '2100', 'account_name' => 'Merchant Wallet Liability', 'cur' => 'EUR', 'debit' => 920.00,    'credit' => 0.00,      'source_ref' => 'PAY-7742'],
    ['journal_id' => 'JRN-4401', 'date' => 'Nov 22, 9:40 AM', 'account_code' => '1050', 'account_name' => 'SEPA Payout Clearing EUR',  'cur' => 'EUR', 'debit' => 0.00,      'credit' => 920.00,    'source_ref' => 'PAY-7742'],
];

// Developer API apps (Live & Sandbox)
$nvMerchantApiApps = [
    ['id' => 'APP-301', 'name' => 'Kora Checkout Bridge',  'env' => 'Live',    'scopes' => 'orders:write, wallets:read, fx:quote', 'requests_24h' => 3140, 'status' => 'Active'],
    ['id' => 'APP-302', 'name' => 'RoamHub eSIM Fulfil',   'env' => 'Live',    'scopes' => 'orders:write, catalogue:read',         'requests_24h' => 1120, 'status' => 'Active'],
    ['id' => 'APP-303', 'name' => 'Finance Ledger Sync',   'env' => 'Live',    'scopes' => 'wallets:read, settlements:read',       'requests_24h' => 552,  'status' => 'Active'],
    ['id' => 'APP-304', 'name' => 'Staging QA Harness',    'env' => 'Sandbox', 'scopes' => 'orders:write, webhooks:test',          'requests_24h' => 840,  'status' => 'Active'],
];

// API keys with proper environment prefixes (nv_live_* for Production, nv_test_* for Sandbox)
$nvMerchantApiKeys = [
    ['id' => 'KEY-801', 'label' => 'Primary Production Key', 'env' => 'Live',    'prefix' => 'nv_live_49a2...c81e', 'app' => 'Kora Checkout Bridge', 'last_used' => '2m ago',    'rotates_in' => '21 days', 'status' => 'Active'],
    ['id' => 'KEY-802', 'label' => 'eSIM Server Worker',     'env' => 'Live',    'prefix' => 'nv_live_81c0...9f04', 'app' => 'RoamHub eSIM Fulfil',  'last_used' => '14m ago',   'rotates_in' => '64 days', 'status' => 'Active'],
    ['id' => 'KEY-803', 'label' => 'Sandbox Integration',    'env' => 'Sandbox', 'prefix' => 'nv_test_17f9...22ab', 'app' => 'Staging QA Harness',   'last_used' => '1h ago',    'rotates_in' => 'Never',   'status' => 'Active'],
    ['id' => 'KEY-804', 'label' => 'Legacy CI Runner',       'env' => 'Sandbox', 'prefix' => 'nv_test_63d4...0e77', 'app' => 'Staging QA Harness',   'last_used' => 'Nov 12',    'rotates_in' => '-',       'status' => 'Revoked'],
];

// IP allowlist (CIDR rules)
$nvMerchantIpAllowlist = [
    ['id' => 'IPR-11', 'cidr' => '52.214.18.42/32', 'label' => 'AWS eu-west-1 API Gateway', 'env' => 'Live',    'added' => 'Oct 18, 2026', 'status' => 'Active'],
    ['id' => 'IPR-12', 'cidr' => '34.248.109.0/24', 'label' => 'Kora Production Cluster',   'env' => 'Live',    'added' => 'Nov 02, 2026', 'status' => 'Active'],
    ['id' => 'IPR-13', 'cidr' => '102.89.32.14/32', 'label' => 'Lagos Office Static IP',    'env' => 'Sandbox', 'added' => 'Sep 11, 2026', 'status' => 'Active'],
    ['id' => 'IPR-14', 'cidr' => '18.203.77.91/32', 'label' => 'CI Staging Runner',         'env' => 'Sandbox', 'added' => 'Nov 14, 2026', 'status' => 'Active'],
];

// Outbound webhook endpoints
$nvMerchantWebhooks = [
    ['id' => 'WHK-401', 'url' => 'https://api.brightpath.example/webhooks/nesvra',  'events' => 'order.completed, order.failed, settlement.settled', 'secret' => 'whsec_live_9f82e1a4d7c0b338', 'success_rate' => '99.4%', 'status' => 'Active'],
    ['id' => 'WHK-402', 'url' => 'https://erp.brightpath.example/hooks/payouts',    'events' => 'payout.approved, payout.completed',                 'secret' => 'whsec_live_3c11a8b904f2d771', 'success_rate' => '98.9%', 'status' => 'Active'],
    ['id' => 'WHK-403', 'url' => 'https://staging.brightpath.example/hooks/test',   'events' => '*',                                                 'secret' => 'whsec_test_7e44c2d10a8b5520', 'success_rate' => '94.1%', 'status' => 'Disabled'],
];

// Outbound webhook event delivery logs
$nvMerchantWebhookLogs = [
    ['id' => 'EVT-9206', 'event' => 'order.completed',    'endpoint' => 'api.brightpath.example/webhooks/nesvra', 'http' => 200, 'latency_ms' => 142, 'date' => 'Nov 24, 3:12 PM', 'payload' => '{"id":"EVT-9206","type":"order.completed","order_id":"MOR-9104","currency":"USD","amount":1250.00}'],
    ['id' => 'EVT-9205', 'event' => 'settlement.settled', 'endpoint' => 'api.brightpath.example/webhooks/nesvra', 'http' => 200, 'latency_ms' => 188, 'date' => 'Nov 24, 1:45 PM', 'payload' => '{"id":"EVT-9205","type":"settlement.settled","batch_id":"STL-8840","currency":"NGN","net":2412000}'],
    ['id' => 'EVT-9204', 'event' => 'payout.completed',   'endpoint' => 'erp.brightpath.example/hooks/payouts',   'http' => 200, 'latency_ms' => 214, 'date' => 'Nov 24, 11:06 AM','payload' => '{"id":"EVT-9204","type":"payout.completed","payout_id":"PAY-7744","currency":"NGN","amount":850000}'],
    ['id' => 'EVT-9203', 'event' => 'order.failed',       'endpoint' => 'api.brightpath.example/webhooks/nesvra', 'http' => 502, 'latency_ms' => 3012,'date' => 'Nov 21, 9:56 AM', 'payload' => '{"id":"EVT-9203","type":"order.failed","order_id":"MOR-9096","reason":"supplier_timeout"}'],
    ['id' => 'EVT-9202', 'event' => 'payout.approved',    'endpoint' => 'erp.brightpath.example/hooks/payouts',   'http' => 504, 'latency_ms' => 5000,'date' => 'Nov 21, 5:14 PM', 'payload' => '{"id":"EVT-9202","type":"payout.approved","payout_id":"PAY-7741","currency":"USD","amount":2400.00}'],
    ['id' => 'EVT-9201', 'event' => 'order.completed',    'endpoint' => 'api.brightpath.example/webhooks/nesvra', 'http' => 200, 'latency_ms' => 119, 'date' => 'Nov 20, 3:05 PM', 'payload' => '{"id":"EVT-9201","type":"order.completed","order_id":"MOR-9095","currency":"USD","amount":528.00}'],
];

// API request logs
$nvMerchantApiLogs = [
    ['id' => 'REQ-708', 'method' => 'POST', 'path' => '/v1/orders',           'status' => 201, 'latency_ms' => 184, 'key_prefix' => 'nv_live_49a2...', 'date' => 'Nov 24, 3:12 PM', 'env' => 'Live'],
    ['id' => 'REQ-707', 'method' => 'GET',  'path' => '/v1/wallets/balances', 'status' => 200, 'latency_ms' => 48,  'key_prefix' => 'nv_live_49a2...', 'date' => 'Nov 24, 3:09 PM', 'env' => 'Live'],
    ['id' => 'REQ-706', 'method' => 'POST', 'path' => '/v1/fx/quote',         'status' => 200, 'latency_ms' => 92,  'key_prefix' => 'nv_live_49a2...', 'date' => 'Nov 24, 2:55 PM', 'env' => 'Live'],
    ['id' => 'REQ-705', 'method' => 'GET',  'path' => '/v1/catalogue',        'status' => 200, 'latency_ms' => 61,  'key_prefix' => 'nv_live_81c0...', 'date' => 'Nov 24, 2:40 PM', 'env' => 'Live'],
    ['id' => 'REQ-704', 'method' => 'POST', 'path' => '/v1/orders',           'status' => 429, 'latency_ms' => 14,  'key_prefix' => 'nv_live_81c0...', 'date' => 'Nov 24, 2:31 PM', 'env' => 'Live'],
    ['id' => 'REQ-703', 'method' => 'POST', 'path' => '/v1/payouts',          'status' => 201, 'latency_ms' => 240, 'key_prefix' => 'nv_live_49a2...', 'date' => 'Nov 24, 11:05 AM','env' => 'Live'],
    ['id' => 'REQ-702', 'method' => 'POST', 'path' => '/v1/orders',           'status' => 400, 'latency_ms' => 33,  'key_prefix' => 'nv_test_17f9...', 'date' => 'Nov 23, 6:40 PM', 'env' => 'Sandbox'],
    ['id' => 'REQ-701', 'method' => 'GET',  'path' => '/v1/settlements',      'status' => 200, 'latency_ms' => 74,  'key_prefix' => 'nv_live_49a2...', 'date' => 'Nov 23, 4:10 PM', 'env' => 'Live'],
];

// KYB Verification documents (5/5 approved -> consistent with Verified / Production active)
$nvMerchantKybDocs = [
    ['id' => 'KYB-01', 'doc' => 'Certificate of Incorporation (CAC)',  'ref' => 'RC-1846203',    'updated' => 'Sep 12, 2026', 'status' => 'Approved'],
    ['id' => 'KYB-02', 'doc' => 'Memorandum & Articles of Association','ref' => 'MEMART-2026',   'updated' => 'Sep 12, 2026', 'status' => 'Approved'],
    ['id' => 'KYB-03', 'doc' => 'Director Government ID (Kola A.)',    'ref' => 'PASS-NG-8821',  'updated' => 'Sep 14, 2026', 'status' => 'Approved'],
    ['id' => 'KYB-04', 'doc' => 'Utility Bill Proof of Address',       'ref' => 'IKEDC-44109',   'updated' => 'Sep 15, 2026', 'status' => 'Approved'],
    ['id' => 'KYB-05', 'doc' => 'Tax Clearance Certificate (TIN)',     'ref' => 'TIN-20881492',  'updated' => 'Sep 16, 2026', 'status' => 'Approved'],
];

// Beneficial owners (UBOs)
$nvMerchantOwners = [
    ['id' => 'UBO-01', 'name' => 'Kola Adeyemi',  'pct' => '65%', 'role' => 'Managing Director', 'nationality' => 'Nigerian', 'status' => 'Verified'],
    ['id' => 'UBO-02', 'name' => 'Adaora Nwosu',  'pct' => '35%', 'role' => 'Co-Founder & CFO',  'nationality' => 'Nigerian', 'status' => 'Verified'],
];

// Registered business locations
$nvMerchantLocations = [
    ['id' => 'LOC-01', 'label' => 'Lagos Headquarters',      'address' => '14 Admiralty Way, Lekki Phase 1, Lagos',       'country' => 'Nigeria', 'type' => 'Primary HQ', 'status' => 'Active'],
    ['id' => 'LOC-02', 'label' => 'Abuja Operations Desk',   'address' => '28 Aminu Kano Crescent, Wuse II, Abuja',       'country' => 'Nigeria', 'type' => 'Branch',     'status' => 'Active'],
];

// Team members
$nvMerchantTeam = [
    ['id' => 'TM-01', 'name' => 'Kola Adeyemi',   'email' => 'kola@brightpath.example',   'role' => 'Owner',     'tfa' => 'Enabled', 'last_active' => 'Online now', 'status' => 'Active'],
    ['id' => 'TM-02', 'name' => 'Tomiwa Ojo',     'email' => 'tomiwa@brightpath.example', 'role' => 'Finance',   'tfa' => 'Enabled', 'last_active' => '18m ago',    'status' => 'Active'],
    ['id' => 'TM-03', 'name' => 'Seyi Balogun',   'email' => 'seyi@brightpath.example',   'role' => 'Developer', 'tfa' => 'Enabled', 'last_active' => '1h ago',     'status' => 'Active'],
    ['id' => 'TM-04', 'name' => 'Ngozi Eze',      'email' => 'ngozi@brightpath.example',  'role' => 'Support',   'tfa' => 'Enabled', 'last_active' => 'Today',      'status' => 'Active'],
    ['id' => 'TM-05', 'name' => 'Femi Ajayi',     'email' => 'femi@brightpath.example',   'role' => 'Viewer',    'tfa' => 'Enabled', 'last_active' => 'Nov 22',     'status' => 'Active'],
];

// Immutable team audit log
$nvMerchantAuditLog = [
    ['id' => 'AUD-506', 'time' => 'Nov 24, 3:10 PM', 'actor' => 'Seyi Balogun', 'action' => 'Generated API key',         'target' => 'nv_live_81c0...9f04',  'ip' => '102.89.32.14'],
    ['id' => 'AUD-505', 'time' => 'Nov 24, 11:05 AM','actor' => 'Kola Adeyemi', 'action' => 'Approved payout',           'target' => 'PAY-7744 (₦850,000)',  'ip' => '102.89.32.14'],
    ['id' => 'AUD-504', 'time' => 'Nov 23, 5:40 PM', 'actor' => 'Tomiwa Ojo',   'action' => 'Updated markup rule',       'target' => 'RUL-103 (+12.0%)',     'ip' => '197.210.44.8'],
    ['id' => 'AUD-503', 'time' => 'Nov 22, 2:15 PM', 'actor' => 'Kola Adeyemi', 'action' => 'Added IP allowlist CIDR',   'target' => '34.248.109.0/24',      'ip' => '102.89.32.14'],
    ['id' => 'AUD-502', 'time' => 'Nov 20, 4:02 PM', 'actor' => 'Ngozi Eze',    'action' => 'Submitted support ticket',  'target' => 'TCK-3019',             'ip' => '105.112.19.6'],
    ['id' => 'AUD-501', 'time' => 'Nov 18, 9:20 AM', 'actor' => 'Kola Adeyemi', 'action' => 'Changed team member role',  'target' => 'Femi Ajayi -> Viewer', 'ip' => '102.89.32.14'],
];

// Active sessions & devices
$nvMerchantSessions = [
    ['id' => 'SES-01', 'member' => 'Kola Adeyemi', 'device' => 'MacBook Pro · Chrome 131',   'location' => 'Lagos, NG',  'ip' => '102.89.32.14', 'last' => 'Current session', 'current' => true],
    ['id' => 'SES-02', 'member' => 'Tomiwa Ojo',   'device' => 'Windows 11 · Edge 131',      'location' => 'Lagos, NG',  'ip' => '197.210.44.8', 'last' => '18m ago',         'current' => false],
    ['id' => 'SES-03', 'member' => 'Seyi Balogun', 'device' => 'Ubuntu · Firefox 133',       'location' => 'Abuja, NG',  'ip' => '105.112.71.2', 'last' => '1h ago',          'current' => false],
    ['id' => 'SES-04', 'member' => 'Ngozi Eze',    'device' => 'iPhone 16 · NESVRA App',     'location' => 'Lagos, NG',  'ip' => '105.112.19.6', 'last' => '3h ago',          'current' => false],
];

// Login history
$nvMerchantLogins = [
    ['time' => 'Nov 24, 9:04 AM',  'member' => 'Kola Adeyemi', 'device' => 'MacBook Pro · Chrome', 'ip' => '102.89.32.14 · Lagos, NG', 'status' => 'Success'],
    ['time' => 'Nov 24, 8:52 AM',  'member' => 'Tomiwa Ojo',   'device' => 'Windows 11 · Edge',    'ip' => '197.210.44.8 · Lagos, NG', 'status' => 'Success'],
    ['time' => 'Nov 23, 11:41 PM', 'member' => 'Seyi Balogun', 'device' => 'Ubuntu · Firefox',     'ip' => '105.112.71.2 · Abuja, NG', 'status' => 'Success'],
    ['time' => 'Nov 22, 6:19 PM',  'member' => 'Unknown',      'device' => 'Linux · curl/8.4',     'ip' => '45.142.19.8 · Unknown',    'status' => 'Blocked'],
    ['time' => 'Nov 21, 10:08 AM', 'member' => 'Ngozi Eze',    'device' => 'iPhone 16 · Safari',   'ip' => '105.112.19.6 · Lagos, NG', 'status' => 'Success'],
];

// Support tickets & dedicated Account Manager
$nvMerchantTickets = [
    ['id' => 'TCK-3019', 'subject' => 'East Africa airtime fallback routing latency', 'topic' => 'API & Fulfilment', 'priority' => 'High',   'updated' => '2h ago',       'status' => 'Open'],
    ['id' => 'TCK-3014', 'subject' => 'Raise monthly USD payout dual-control limit',  'topic' => 'Finance & Payouts','priority' => 'Medium', 'updated' => 'Yesterday',    'status' => 'In progress'],
    ['id' => 'TCK-3008', 'subject' => 'Enable GBP Faster Payments virtual account',   'topic' => 'Business Wallet',  'priority' => 'Medium', 'updated' => 'Nov 20, 2026', 'status' => 'Resolved'],
    ['id' => 'TCK-2995', 'subject' => 'Webhook HMAC signature verification question', 'topic' => 'Developers',       'priority' => 'Low',    'updated' => 'Nov 14, 2026', 'status' => 'Resolved'],
];

$nvMerchantAccountManager = [
    'name'  => 'Chidi Okonkwo',
    'title' => 'Senior Merchant Success Manager',
    'sla'   => 'Priority SLA: under 2 hours',
    'email' => 'chidi.okonkwo@nesvra.example',
    'phone' => '+234 809 555 0144',
    'hours' => 'Mon - Fri, 8:00 AM - 6:00 PM WAT',
];

// Full 2026 analytics ledger for Tostra-style Merchant Analytics (Dec is forecast; Jun-Nov match $nvMerchantMonthly)
$nvMerchantYear2026 = [
    ['m' => 'Jan', 'full' => 'January',   'revenue' => 22400.0, 'cost' => 20940.0, 'profit' => 1460.0, 'orders' => 1480, 'api_bulk' => 12990.0, 'portal_checkout' => 9410.0,  'forecast' => false],
    ['m' => 'Feb', 'full' => 'February',  'revenue' => 24100.0, 'cost' => 22480.0, 'profit' => 1620.0, 'orders' => 1595, 'api_bulk' => 14050.0, 'portal_checkout' => 10050.0, 'forecast' => false],
    ['m' => 'Mar', 'full' => 'March',     'revenue' => 26800.0, 'cost' => 24970.0, 'profit' => 1830.0, 'orders' => 1764, 'api_bulk' => 15720.0, 'portal_checkout' => 11080.0, 'forecast' => false],
    ['m' => 'Apr', 'full' => 'April',     'revenue' => 28500.0, 'cost' => 26550.0, 'profit' => 1950.0, 'orders' => 1890, 'api_bulk' => 16780.0, 'portal_checkout' => 11720.0, 'forecast' => false],
    ['m' => 'May', 'full' => 'May',       'revenue' => 29900.0, 'cost' => 27860.0, 'profit' => 2040.0, 'orders' => 1978, 'api_bulk' => 17640.0, 'portal_checkout' => 12260.0, 'forecast' => false],
    ['m' => 'Jun', 'full' => 'June',      'revenue' => 31200.0, 'cost' => 29100.0, 'profit' => 2100.0, 'orders' => 2090, 'api_bulk' => 18410.0, 'portal_checkout' => 12790.0, 'forecast' => false],
    ['m' => 'Jul', 'full' => 'July',      'revenue' => 35800.0, 'cost' => 33320.0, 'profit' => 2480.0, 'orders' => 2380, 'api_bulk' => 21240.0, 'portal_checkout' => 14560.0, 'forecast' => false],
    ['m' => 'Aug', 'full' => 'August',    'revenue' => 38900.0, 'cost' => 36290.0, 'profit' => 2610.0, 'orders' => 2560, 'api_bulk' => 23180.0, 'portal_checkout' => 15720.0, 'forecast' => false],
    ['m' => 'Sep', 'full' => 'September', 'revenue' => 41200.0, 'cost' => 38310.0, 'profit' => 2890.0, 'orders' => 2740, 'api_bulk' => 24620.0, 'portal_checkout' => 16580.0, 'forecast' => false],
    ['m' => 'Oct', 'full' => 'October',   'revenue' => 45100.0, 'cost' => 41950.0, 'profit' => 3150.0, 'orders' => 2985, 'api_bulk' => 26810.0, 'portal_checkout' => 18290.0, 'forecast' => false],
    ['m' => 'Nov', 'full' => 'November',  'revenue' => 48210.0, 'cost' => 44790.0, 'profit' => 3420.0, 'orders' => 3184, 'api_bulk' => 28444.0, 'portal_checkout' => 19766.0, 'forecast' => false],
    ['m' => 'Dec', 'full' => 'December',  'revenue' => 53400.0, 'cost' => 49550.0, 'profit' => 3850.0, 'orders' => 3520, 'api_bulk' => 31620.0, 'portal_checkout' => 21780.0, 'forecast' => true],
];

// SKU-level velocity, vault stock cover, and 11-month sparkline series
$nvMerchantProductAnalytics = [
    ['sku' => 'GC-AMZ-050',  'name' => 'Amazon US Gift Card $50',       'brand' => 'Amazon',      'sub' => 'Gift cards · United States', 'mode' => 'Instant API', 'buy_usd' => 47.50, 'stock' => 340, 'stock_max' => 400, 'cover_wk' => 7.4, 'rev_ytd' => 84250.0, 'hue' => '#FF8A00', 'sold' => [112, 124, 138, 146, 152, 160, 174, 185, 196, 210, 226]],
    ['sku' => 'GC-APL-100',  'name' => 'Apple Gift Card $100',          'brand' => 'Apple',       'sub' => 'Gift cards · United States', 'mode' => 'Instant API', 'buy_usd' => 96.00, 'stock' => 215, 'stock_max' => 400, 'cover_wk' => 5.2, 'rev_ytd' => 62800.0, 'hue' => '#151515', 'sold' => [48, 52, 59, 64, 66, 71, 78, 84, 89, 96, 108]],
    ['sku' => 'DT-MTN-5GB',  'name' => 'MTN Nigeria 5GB Data Bundle',   'brand' => 'MTN',         'sub' => 'Mobile data · Nigeria',      'mode' => 'Instant API', 'buy_usd' => 8.24,  'stock' => 380, 'stock_max' => 400, 'cover_wk' => 9.8, 'rev_ytd' => 54920.0, 'hue' => '#E5A900', 'sold' => [390, 415, 442, 468, 495, 512, 548, 590, 622, 655, 704]],
    ['sku' => 'SW-SPT-006',  'name' => 'Spotify Premium 6-Month Code',  'brand' => 'Spotify',     'sub' => 'Software & cloud · Global',  'mode' => 'Code Vault',  'buy_usd' => 57.00, 'stock' => 168, 'stock_max' => 400, 'cover_wk' => 4.9, 'rev_ytd' => 41640.0, 'hue' => '#0A8F5E', 'sold' => [44, 49, 53, 55, 61, 63, 69, 72, 76, 82, 88]],
    ['sku' => 'ES-EUR-10G',  'name' => 'Europe Travel eSIM · 10GB',     'brand' => 'Airalo EU',   'sub' => 'Travel eSIMs · Europe (34)', 'mode' => 'Instant API', 'buy_usd' => 21.12, 'stock' => 290, 'stock_max' => 400, 'cover_wk' => 8.1, 'rev_ytd' => 36840.0, 'hue' => '#2B5BFF', 'sold' => [96, 102, 118, 129, 134, 152, 178, 194, 182, 191, 205]],
    ['sku' => 'GM-STM-025',  'name' => 'Steam PC Wallet $25',           'brand' => 'Steam',       'sub' => 'Gaming · Global',            'mode' => 'Instant API', 'buy_usd' => 23.88, 'stock' => 195, 'stock_max' => 400, 'cover_wk' => 4.3, 'rev_ytd' => 33910.0, 'hue' => '#061B52', 'sold' => [88, 92, 99, 104, 112, 119, 128, 135, 144, 152, 164]],
    ['sku' => 'GM-PSN-050',  'name' => 'PlayStation Store $50',         'brand' => 'PlayStation', 'sub' => 'Gaming · United States',     'mode' => 'Code Vault',  'buy_usd' => 48.00, 'stock' => 42,  'stock_max' => 400, 'cover_wk' => 1.6, 'rev_ytd' => 29850.0, 'hue' => '#7B5CFA', 'sold' => [42, 46, 51, 49, 54, 58, 61, 66, 69, 73, 79]],
    ['sku' => 'GC-NFLX-030', 'name' => 'Netflix Gift Card $30',         'brand' => 'Netflix',     'sub' => 'Gift cards · Global',        'mode' => 'Code Vault',  'buy_usd' => 28.50, 'stock' => 84,  'stock_max' => 400, 'cover_wk' => 2.8, 'rev_ytd' => 27900.0, 'hue' => '#E05237', 'sold' => [54, 58, 62, 65, 69, 72, 76, 79, 85, 92, 98]],
];

// November channel mix summing to $48,210 exact revenue
$nvMerchantChannelNov = [
    ['id' => 'api',     'label' => 'API integrations',  'v' => 21212, 'color' => '#FF8A00'],
    ['id' => 'portal',  'label' => 'Wholesale portal',  'v' => 11088, 'color' => '#2B5BFF'],
    ['id' => 'bulk',    'label' => 'Bulk CSV batches',  'v' => 7232,  'color' => '#0A8F5E'],
    ['id' => 'invoice', 'label' => 'Customer invoices', 'v' => 5303,  'color' => '#151515'],
    ['id' => 'links',   'label' => 'Payment links',     'v' => 3375,  'color' => '#7B5CFA'],
];

// Centralized page-local seeds (eliminating page-level static bluff arrays)
$nvMerchantSlaRows = [
    ['label' => 'Instant delivery (<10s)',  'pct' => 96.1, 'count' => 3060, 'tone' => 'is-good', 'color' => '#0A8F5E'],
    ['label' => 'Pending / queued',         'pct' => 2.2,  'count' => 70,   'tone' => 'is-warn', 'color' => '#D97706'],
    ['label' => 'Failed (auto-refunded)',   'pct' => 1.1,  'count' => 35,   'tone' => 'is-bad',  'color' => '#DC2626'],
    ['label' => 'Manual review / refunded', 'pct' => 0.6,  'count' => 19,   'tone' => 'is-info', 'color' => '#2B5BFF'],
];

$nvMerchantApiLogStats = [
    'requests_today' => 4812,
    'success_rate'   => 99.6,
    'p95_latency_ms' => 184,
    'errors_24h'     => 1,
    'rate_limit'     => '412 / 600 req/min',
    'endpoints'      => [
        ['method' => 'POST', 'path' => '/v1/orders',           'calls' => 1840, 'p95' => '184 ms', 'err' => '0.4%'],
        ['method' => 'GET',  'path' => '/v1/wallets/balances', 'calls' => 1260, 'p95' => '48 ms',  'err' => '0.0%'],
        ['method' => 'GET',  'path' => '/v1/catalogue',        'calls' => 890,  'p95' => '61 ms',  'err' => '0.0%'],
        ['method' => 'POST', 'path' => '/v1/fx/quote',         'calls' => 540,  'p95' => '92 ms',  'err' => '0.1%'],
        ['method' => 'POST', 'path' => '/v1/payouts',          'calls' => 282,  'p95' => '240 ms', 'err' => '0.0%'],
    ],
];

$nvMerchantTeamMatrix = [
    ['cap' => 'View orders, analytics & catalogue', 'owner' => true, 'finance' => true,  'developer' => true,  'support' => true,  'viewer' => true],
    ['cap' => 'Place wholesale & bulk orders',      'owner' => true, 'finance' => true,  'developer' => false, 'support' => false, 'viewer' => false],
    ['cap' => 'Approve & release payouts',          'owner' => true, 'finance' => true,  'developer' => false, 'support' => false, 'viewer' => false],
    ['cap' => 'Manage API keys, IPs & webhooks',    'owner' => true, 'finance' => false, 'developer' => true,  'support' => false, 'viewer' => false],
    ['cap' => 'Manage team members & security',     'owner' => true, 'finance' => false, 'developer' => false, 'support' => false, 'viewer' => false],
];

$nvMerchantNotifPrefs = [
    ['id' => 'np_orders',   'label' => 'Wholesale & bulk order alerts',     'sub' => 'Notify when CSV batches complete or fail.',           'enabled' => true],
    ['id' => 'np_settle',   'label' => 'Daily settlement confirmations',    'sub' => 'Send summary when multi-currency settlements clear.', 'enabled' => true],
    ['id' => 'np_payouts',  'label' => 'Payout approval requests',          'sub' => 'Require instant alert above dual-control threshold.', 'enabled' => true],
    ['id' => 'np_webhooks', 'label' => 'Webhook failure digests',           'sub' => 'Alert after 3 consecutive non-2xx deliveries.',       'enabled' => true],
    ['id' => 'np_keys',     'label' => 'API key rotation reminders',        'sub' => 'Notify 21 days prior to 90-day key expiry.',          'enabled' => true],
];

$nvMerchantStatementPeriods = [
    ['period' => 'November 2026',  'cur' => 'Multi-currency', 'batches' => 18, 'gross_usd' => 48210.00, 'status' => 'In progress'],
    ['period' => 'October 2026',   'cur' => 'Multi-currency', 'batches' => 24, 'gross_usd' => 45100.00, 'status' => 'Ready'],
    ['period' => 'September 2026', 'cur' => 'Multi-currency', 'batches' => 22, 'gross_usd' => 41200.00, 'status' => 'Ready'],
];

$nvMerchantSecurity = [
    'totp_key'       => 'NSVR-MRCH-7712-BRPT',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit merchant approval PIN confirms wholesale orders, API key rotation, and payout releases.',
    'devices'        => array_map(static fn($s) => [
        'id'      => (string) $s['id'],
        'name'    => (string) $s['device'],
        'loc'     => (string) $s['location'],
        'seen'    => (string) $s['last'],
        'current' => !empty($s['current']),
    ], $nvMerchantSessions),
    'sessions'       => array_map(static fn($s) => [
        'id'   => (string) $s['id'],
        'user' => (string) $s['member'],
        'role' => (string) $s['device'],
        'ip'   => (string) $s['ip'],
        'seen' => (string) $s['last'],
    ], $nvMerchantSessions),
    'api'            => [
        'endpoint_base' => $nvMerchantApi['endpoint_base'],
        'csrf_header'   => $nvMerchantApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvMerchantApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvMerchantApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvMerchantApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvMerchantApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvMerchantApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvMerchantApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvMerchantApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvMerchantApi['routes']['security.signout_others']['path'],
        ],
    ],
];

$nvMerchantHelpGuides = [
    ['q' => 'How do wholesale API keys and IP allowlisting work?', 'a' => 'Live keys use the nv_live_ prefix and require approved CIDR IP allowlist entries in Developers. Rotate keys every 90 days with zero downtime using the dual-active rotation window.'],
    ['q' => 'How do multi-currency wallets and FX conversions settle?', 'a' => 'Customer collections settle directly into their native currency wallets (NGN, USD, EUR, GBP, GHS, KES). Use Balances to convert currencies at a locked 60-second FX quote with a 0.45% spread.'],
    ['q' => 'When is dual-control approval required for payouts?', 'a' => 'Payouts exceeding the configured USD equivalent threshold are held in Pending approval and reserved from your available wallet balance until a second Owner or Finance member signs off.'],
    ['q' => 'How are failed bulk CSV rows handled and refunded?', 'a' => 'Rows that fail supplier fulfilment are flagged clearly inside the Batch Breakdown modal with the exact reason. Retryable rows can be retried individually or all at once; unrecoverable failures auto-refund to the source wallet.'],
    ['q' => 'How do I verify outbound webhook signatures?', 'a' => 'Every webhook event includes an HMAC-SHA256 signature header computed with your endpoint whsec_ signing secret. Use Webhooks to send test pings and inspect exact delivery payloads.'],
];

$nvMerchantSupportMeta = [
    'desk_badge'    => 'Merchant Priority Desk',
    'desk_title'    => 'Dedicated merchant support',
    'desk_sub'      => 'Account Manager: ' . $nvMerchantAccountManager['name'] . ' (' . $nvMerchantAccountManager['sla'] . ')',
    'ticket_prefix' => 'TCK',
    'categories'    => ['API & Fulfilment', 'Finance & Payouts', 'Business Wallet', 'Developers', 'KYB & Compliance'],
    'priorities'    => ['Normal', 'High', 'Urgent'],
    'default_tab'   => 'tickets',
    'api'           => [
        'endpoint_base' => $nvMerchantApi['endpoint_base'],
        'csrf_header'   => $nvMerchantApi['csrf_header'],
        'routes'        => [
            'create_ticket' => $nvMerchantApi['routes']['support.create_ticket']['path'],
            'reply_ticket'  => $nvMerchantApi['routes']['support.reply_ticket']['path'],
            'update_status' => $nvMerchantApi['routes']['support.update_status']['path'],
        ],
    ],
];
