<?php

declare(strict_types=1);
/**
 * Agent Workspace Single Source of Truth Data Store (app/agent/partials/agent-data.php)
 * Keeps Kofi Mensah (Gold Agent, Ikeja Main) float balances, sales, commissions, branches,
 * sub-agents, payouts, alerts, catalogue, and reports mathematically consistent across all 17 Agent pages.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvAgentApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        'overview.snapshot'        => ['method' => 'GET',  'path' => '/api/agent/overview'],
        'sell.charge'              => ['method' => 'POST', 'path' => '/api/agent/sell'],
        'sell.verify_meter'        => ['method' => 'POST', 'path' => '/api/agent/bills/verify'],
        'catalogue.sell'           => ['method' => 'POST', 'path' => '/api/agent/catalogue/sell'],
        'bulk.submit_csv'          => ['method' => 'POST', 'path' => '/api/agent/bulk/csv'],
        'bulk.submit_manual'       => ['method' => 'POST', 'path' => '/api/agent/bulk/manual'],
        'bulk.retry_item'          => ['method' => 'POST', 'path' => '/api/agent/bulk/items/retry'],
        'bulk.retry_failed'        => ['method' => 'POST', 'path' => '/api/agent/bulk/retry-failed'],
        'bulk.schedule_create'     => ['method' => 'POST', 'path' => '/api/agent/scheduled'],
        'bulk.schedule_toggle'     => ['method' => 'POST', 'path' => '/api/agent/scheduled/status'],
        'sales.flag'               => ['method' => 'POST', 'path' => '/api/agent/sales/flag'],
        'sales.export'             => ['method' => 'POST', 'path' => '/api/agent/sales/export'],
        'float.topup'              => ['method' => 'POST', 'path' => '/api/agent/float/topup'],
        'float.allocate'           => ['method' => 'POST', 'path' => '/api/agent/float/allocate'],
        'float.fx_convert'         => ['method' => 'POST', 'path' => '/api/agent/float/fx/convert'],
        'float.reconcile_export'   => ['method' => 'POST', 'path' => '/api/agent/float/reconciliation/export'],
        'commissions.export'       => ['method' => 'POST', 'path' => '/api/agent/commissions/export'],
        'payouts.create'           => ['method' => 'POST', 'path' => '/api/agent/payouts'],
        'payouts.add_method'       => ['method' => 'POST', 'path' => '/api/agent/payouts/methods'],
        'payouts.set_default'      => ['method' => 'POST', 'path' => '/api/agent/payouts/methods/default'],
        'customers.create'         => ['method' => 'POST', 'path' => '/api/agent/customers'],
        'customers.create_recipient' => ['method' => 'POST', 'path' => '/api/agent/recipients'],
        'customers.delete_recipient' => ['method' => 'POST', 'path' => '/api/agent/recipients/delete'],
        'referrals.create_link'    => ['method' => 'POST', 'path' => '/api/agent/referrals/links'],
        'sub_agents.allocate'      => ['method' => 'POST', 'path' => '/api/agent/sub-agents/allocate'],
        'sub_agents.decide'        => ['method' => 'POST', 'path' => '/api/agent/sub-agents/applications/decide'],
        'sub_agents.invite'        => ['method' => 'POST', 'path' => '/api/agent/sub-agents/invite'],
        'branches.create'          => ['method' => 'POST', 'path' => '/api/agent/branches'],
        'branches.add_staff'       => ['method' => 'POST', 'path' => '/api/agent/branches/staff'],
        'branches.decide_approval' => ['method' => 'POST', 'path' => '/api/agent/branches/approvals/decide'],
        'analytics.export'         => ['method' => 'POST', 'path' => '/api/agent/analytics/export'],
        'notifications.mark_read'  => ['method' => 'POST', 'path' => '/api/agent/notifications/read'],
        'notifications.mark_all'   => ['method' => 'POST', 'path' => '/api/agent/notifications/read-all'],
        'notifications.decide'     => ['method' => 'POST', 'path' => '/api/agent/notifications/decide'],
        'profile.save'             => ['method' => 'POST', 'path' => '/api/agent/profile'],
        'profile.upload_kyb'       => ['method' => 'POST', 'path' => '/api/agent/profile/kyb'],
        'profile.save_settings'    => ['method' => 'POST', 'path' => '/api/agent/settings'],
        'profile.rotate_key'       => ['method' => 'POST', 'path' => '/api/agent/api-keys/rotate'],
        'security.update_2fa'      => ['method' => 'POST', 'path' => '/api/agent/security/2fa'],
        'security.send_otp'        => ['method' => 'POST', 'path' => '/api/agent/security/otp'],
        'security.reset_password'  => ['method' => 'POST', 'path' => '/api/agent/security/password'],
        'security.reset_pin'       => ['method' => 'POST', 'path' => '/api/agent/security/pin'],
        'security.toggle_alerts'   => ['method' => 'POST', 'path' => '/api/agent/security/alerts'],
        'security.revoke_device'   => ['method' => 'POST', 'path' => '/api/agent/security/devices/revoke'],
        'security.signout_session' => ['method' => 'POST', 'path' => '/api/agent/security/sessions/signout'],
        'security.signout_others'  => ['method' => 'POST', 'path' => '/api/agent/security/sessions/signout-others'],
        'support.create_ticket'    => ['method' => 'POST', 'path' => '/api/agent/support/tickets'],
        'support.reply_ticket'     => ['method' => 'POST', 'path' => '/api/agent/support/reply'],
        'support.update_status'    => ['method' => 'POST', 'path' => '/api/agent/support/status'],
    ],
];

if (!function_exists('nv_agent_api_fetch')) {
    function nv_agent_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvAgentApi;
        $base = rtrim((string) ($nvAgentApi['server_base'] ?? ''), '/');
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

$nvAgentProfile = [
    'name'                => 'Kofi Mensah',
    'business'            => 'Mensah Digital Point',
    'tier'                => 'Gold agent',
    'branch_primary'      => 'Ikeja Main',
    'role'                => 'Gold agent · Ikeja Main',
    'agent_code'          => 'AGT-04192',
    'email'               => 'ops@kofi-agent.example',
    'phone'               => '+234 803 555 0192',
    'country'             => 'Nigeria',
    'kyb_status'          => 'Verified',
    'sales_today_usd'     => 1284.50,
    'orders_today'        => 48,
    'float_avail_usd'     => 0.00, // derived below from $nvAgentWallets
    'float_reserved_usd'  => 0.00, // derived below from pending allocations
    'allocated_float_usd' => 0.00, // derived below from branches + sub-agents
    'comm_month_usd'      => 1374.00, // matches $nvAgentYear2026 Nov comm
    'comm_avail_usd'      => 1240.00, // covers PAY-411 ($1,150.00)
    'comm_pending_usd'    => 134.00,  // 1240 + 134 = 1374
    'comm_ytd_usd'        => 12439.00, // exact sum of Jan-Nov $nvAgentYear2026 comm
    'pending_sales'       => 4,
    'pending_approvals'   => 2,
    'low_float_threshold' => 200.00,
    'daily_limit_usd'     => 2000.00,
    'branches_count'      => 4,
    'sub_agents_count'    => 4,
    'referral_code'       => 'KOFI-GOLD-92',
    'api_live_key'        => 'nv_live_agt_8821xK0fI92pQ',
    'api_test_key'        => 'nv_test_agt_1104mN7aR55vT',
    'api_webhook_url'     => 'https://pos.kofi-agent.example/webhooks/nesvra',
];

$nvAgentDefaultCountry = nv_platform_country_code((string) ($nvAgentProfile['country'] ?? 'Nigeria'), 'NG');
$nvAgentCountryWalletMap = [
    'NG' => 'NGN',
    'GH' => 'GHS',
    'KE' => 'KES',
    'GB' => 'GBP',
    'US' => 'USD',
];
$nvAgentDefaultWallet = $nvAgentCountryWalletMap[$nvAgentDefaultCountry] ?? 'USD';

// Scale wallets so available multi-currency float cleanly covers all branches + sub-agents + counter reserve
$nvAgentWallets = nv_get_wallets(25.0);
// Reserve $850.00 on USD wallet matching awaiting allocations ALC-908 ($350) + ALC-907 ($500)
foreach ($nvAgentWallets as &$__w) {
    if (strtoupper((string) $__w['code']) === 'USD') {
        $__w['reserved'] = 850.00;
    }
}
unset($__w);
$nvAgentTotalUsd = nv_wallets_usd_total($nvAgentWallets);

// Confirm default home wallet exists with balance; otherwise fall back to first funded wallet
$nvAgentHasDefaultWallet = false;
foreach ($nvAgentWallets as $__w) {
    if (strtoupper((string) $__w['code']) === $nvAgentDefaultWallet) {
        $nvAgentHasDefaultWallet = true;
        break;
    }
}
if (!$nvAgentHasDefaultWallet && !empty($nvAgentWallets)) {
    $nvAgentDefaultWallet = strtoupper((string) ($nvAgentWallets[0]['code'] ?? 'USD'));
}

// Recent & Historical Sales (14 rows across real brands & 4 branches)
$nvAgentSales = [
    ['id' => 'SAL-88412', 'date' => 'Nov 24, 2:18 PM', 'service' => 'Airtime',      'brand' => 'MTN',         'item' => 'MTN Airtime Recharge',       'recipient' => '+234 803 118 4402', 'customer' => 'Chinedu Okafor',  'branch' => 'Ikeja Main',   'cur' => 'NGN', 'usd' => 16.50,  'comm' => 0.83, 'rate' => 5.0, 'status' => 'Completed', 'ref' => 'TXN-88412'],
    ['id' => 'SAL-88411', 'date' => 'Nov 24, 1:52 PM', 'service' => 'Mobile data',  'brand' => 'Airtel',      'item' => 'Airtel 15GB Monthly Data',   'recipient' => '+234 802 904 1187', 'customer' => 'Amaka Bello',     'branch' => 'Yaba Kiosk',   'cur' => 'NGN', 'usd' => 12.00,  'comm' => 0.66, 'rate' => 5.5, 'status' => 'Completed', 'ref' => 'TXN-88411'],
    ['id' => 'SAL-88410', 'date' => 'Nov 24, 1:11 PM', 'service' => 'Gift card',    'brand' => 'Amazon',      'item' => 'Amazon Gift Card $50',       'recipient' => 'tunde@example.com', 'customer' => 'Tunde Balogun',   'branch' => 'Lekki Store',  'cur' => 'USD', 'usd' => 50.00,  'comm' => 2.00, 'rate' => 4.0, 'status' => 'Completed', 'ref' => 'TXN-88410'],
    ['id' => 'SAL-88409', 'date' => 'Nov 24, 12:40 PM','service' => 'Bill payment', 'brand' => 'IKEDC',       'item' => 'IKEDC Prepaid Meter Token',  'recipient' => '04182290118',       'customer' => 'Ngozi Eze',       'branch' => 'Ikeja Main',   'cur' => 'NGN', 'usd' => 35.00,  'comm' => 0.88, 'rate' => 2.5, 'status' => 'Pending',   'ref' => 'TXN-88409'],
    ['id' => 'SAL-88408', 'date' => 'Nov 24, 11:55 AM','service' => 'Gaming',       'brand' => 'Steam',       'item' => 'Steam PC Wallet Code $25',   'recipient' => 'kemi@example.com',  'customer' => 'Kemi Adeyemi',    'branch' => 'Surulere Hub', 'cur' => 'USD', 'usd' => 25.00,  'comm' => 1.38, 'rate' => 5.5, 'status' => 'Completed', 'ref' => 'TXN-88408'],
    ['id' => 'SAL-88407', 'date' => 'Nov 24, 11:20 AM','service' => 'eSIM',         'brand' => 'Airalo',      'item' => 'Airalo Europe 10GB eSIM',    'recipient' => 'femi@example.com',  'customer' => 'Femi Adewale',    'branch' => 'Lekki Store',  'cur' => 'EUR', 'usd' => 24.00,  'comm' => 1.44, 'rate' => 6.0, 'status' => 'Pending',   'ref' => 'TXN-88407'],
    ['id' => 'SAL-88406', 'date' => 'Nov 23, 6:05 PM', 'service' => 'Gift card',    'brand' => 'PlayStation', 'item' => 'PlayStation Store Card $75', 'recipient' => 'yusuf@example.com', 'customer' => 'Yusuf Ibrahim',   'branch' => 'Ikeja Main',   'cur' => 'USD', 'usd' => 75.00,  'comm' => 3.38, 'rate' => 4.5, 'status' => 'Completed', 'ref' => 'TXN-88406'],
    ['id' => 'SAL-88405', 'date' => 'Nov 23, 4:32 PM', 'service' => 'Airtime',      'brand' => 'MTN',         'item' => 'MTN Airtime Recharge',       'recipient' => '+234 806 332 7100', 'customer' => 'Bola Ajayi',      'branch' => 'Yaba Kiosk',   'cur' => 'NGN', 'usd' => 20.00,  'comm' => 1.00, 'rate' => 5.0, 'status' => 'Completed', 'ref' => 'TXN-88405'],
    ['id' => 'SAL-88404', 'date' => 'Nov 23, 3:14 PM', 'service' => 'Digital',      'brand' => 'NordVPN',     'item' => 'NordVPN 1-Year Licence',     'recipient' => 'sadiq@example.com', 'customer' => 'Sadiq Musa',      'branch' => 'Surulere Hub', 'cur' => 'USD', 'usd' => 31.20,  'comm' => 2.50, 'rate' => 8.0, 'status' => 'Completed', 'ref' => 'TXN-88404'],
    ['id' => 'SAL-88403', 'date' => 'Nov 23, 1:48 PM', 'service' => 'Mobile data',  'brand' => 'MTN',         'item' => 'MTN 20GB SME Data Bundle',   'recipient' => '+234 803 771 5012', 'customer' => 'Halima Lawal',    'branch' => 'Ikeja Main',   'cur' => 'NGN', 'usd' => 18.00,  'comm' => 0.99, 'rate' => 5.5, 'status' => 'Pending',   'ref' => 'TXN-88403'],
    ['id' => 'SAL-88402', 'date' => 'Nov 22, 5:10 PM', 'service' => 'Gift card',    'brand' => 'Apple',       'item' => 'Apple Store Card $100',      'recipient' => 'dara@example.com',  'customer' => 'Dara Nwosu',      'branch' => 'Lekki Store',  'cur' => 'USD', 'usd' => 100.00, 'comm' => 3.50, 'rate' => 3.5, 'status' => 'Completed', 'ref' => 'TXN-88402'],
    ['id' => 'SAL-88401', 'date' => 'Nov 22, 2:22 PM', 'service' => 'Airtime',      'brand' => 'Airtel',      'item' => 'Airtel Bulk Float Top-up',   'recipient' => '+234 808 551 9034', 'customer' => 'Grace Olatunji',  'branch' => 'Yaba Kiosk',   'cur' => 'NGN', 'usd' => 45.00,  'comm' => 2.25, 'rate' => 5.0, 'status' => 'Pending',   'ref' => 'TXN-88401'],
    ['id' => 'SAL-88400', 'date' => 'Nov 21, 7:15 PM', 'service' => 'Gift card',    'brand' => 'Netflix',     'item' => 'Netflix Gift Card $30',      'recipient' => 'ruth@example.com',  'customer' => 'Ruth Danjuma',    'branch' => 'Surulere Hub', 'cur' => 'USD', 'usd' => 30.00,  'comm' => 1.20, 'rate' => 4.0, 'status' => 'Completed', 'ref' => 'TXN-88400'],
    ['id' => 'SAL-88399', 'date' => 'Nov 21, 4:09 PM', 'service' => 'Mobile data',  'brand' => 'Airtel',      'item' => 'Airtel 10GB Bundle',         'recipient' => '+234 812 004 2219', 'customer' => 'Peter Uche',      'branch' => 'Ikeja Main',   'cur' => 'NGN', 'usd' => 9.00,   'comm' => 0.50, 'rate' => 5.5, 'status' => 'Failed',    'ref' => 'TXN-88399'],
];

// Weekly performance chart series (Mon-Sun)
$nvAgentWeekSeries = [
    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    'this'   => [820, 940, 760, 1120, 1380, 1650, 1284.50],
    'last'   => [700, 820, 790, 980, 1150, 1400, 1100],
];

// Last 4 weeks breakdown (used in Overview Monthly view toggle)
$nvAgentWeekLast4 = [
    ['l' => 'Week 1', 'v' => 6200],
    ['l' => 'Week 2', 'v' => 7100],
    ['l' => 'Week 3', 'v' => 6900],
    ['l' => 'Week 4', 'v' => 7954],
];

// Monthly performance chart & ledger series (Jan-Dec 2026; Dec is forecast)
$nvAgentYear2026 = [
    ['m' => 'Jan', 'sales' => 18400, 'cost' => 17560, 'comm' => 840,  'orders' => 612,  'forecast' => false],
    ['m' => 'Feb', 'sales' => 19850, 'cost' => 18940, 'comm' => 910,  'orders' => 658,  'forecast' => false],
    ['m' => 'Mar', 'sales' => 22100, 'cost' => 21065, 'comm' => 1035, 'orders' => 740,  'forecast' => false],
    ['m' => 'Apr', 'sales' => 21450, 'cost' => 20460, 'comm' => 990,  'orders' => 718,  'forecast' => false],
    ['m' => 'May', 'sales' => 24600, 'cost' => 23430, 'comm' => 1170, 'orders' => 825,  'forecast' => false],
    ['m' => 'Jun', 'sales' => 23900, 'cost' => 22780, 'comm' => 1120, 'orders' => 804,  'forecast' => false],
    ['m' => 'Jul', 'sales' => 25800, 'cost' => 24560, 'comm' => 1240, 'orders' => 862,  'forecast' => false],
    ['m' => 'Aug', 'sales' => 24100, 'cost' => 22950, 'comm' => 1150, 'orders' => 798,  'forecast' => false],
    ['m' => 'Sep', 'sales' => 26900, 'cost' => 25610, 'comm' => 1290, 'orders' => 905,  'forecast' => false],
    ['m' => 'Oct', 'sales' => 27400, 'cost' => 26080, 'comm' => 1320, 'orders' => 924,  'forecast' => false],
    ['m' => 'Nov', 'sales' => 28154, 'cost' => 26780, 'comm' => 1374, 'orders' => 948,  'forecast' => false],
    ['m' => 'Dec', 'sales' => 31200, 'cost' => 29640, 'comm' => 1560, 'orders' => 1040, 'forecast' => true],
];

// Monthly commission trend (Jun-Nov) synced strictly from $nvAgentYear2026
$nvAgentCommTrend = [
    ['m' => 'Jun', 'comm' => 1120.00],
    ['m' => 'Jul', 'comm' => 1240.00],
    ['m' => 'Aug', 'comm' => 1150.00],
    ['m' => 'Sep', 'comm' => 1290.00],
    ['m' => 'Oct', 'comm' => 1320.00],
    ['m' => 'Nov', 'comm' => 1374.00],
];

// Product mix (Donut chart; sums strictly to $28,154.00 Nov sales)
$nvAgentProductMix = [
    ['label' => 'Airtime',       'pct' => 42, 'usd' => 11824.68, 'color' => '#FF8A00'],
    ['label' => 'Mobile data',   'pct' => 26, 'usd' => 7320.04,  'color' => '#2B5BFF'],
    ['label' => 'Gift cards',    'pct' => 14, 'usd' => 3941.56,  'color' => '#0A8F5E'],
    ['label' => 'Bill payments', 'pct' => 12, 'usd' => 3378.48,  'color' => '#7B5CFA'],
    ['label' => 'Gaming & eSIM', 'pct' => 6,  'usd' => 1689.24,  'color' => '#00B5E2'],
];

// Top selling products for Analytics tab 2
$nvAgentProductAnalytics = [
    ['brand' => 'MTN',         'name' => 'MTN Airtime & SME Data',  'cat' => 'Telecom',   'orders' => 2840, 'rev_ytd' => 78400.00, 'comm_rate' => 5.2, 'margin_usd' => 4076.80],
    ['brand' => 'Airtel',      'name' => 'Airtel Recharge Bundles', 'cat' => 'Telecom',   'orders' => 1920, 'rev_ytd' => 49200.00, 'comm_rate' => 5.0, 'margin_usd' => 2460.00],
    ['brand' => 'Amazon',      'name' => 'Amazon Gift Cards',       'cat' => 'Gift card', 'orders' => 640,  'rev_ytd' => 38500.00, 'comm_rate' => 4.0, 'margin_usd' => 1540.00],
    ['brand' => 'PlayStation', 'name' => 'PlayStation Store Cards', 'cat' => 'Gaming',    'orders' => 490,  'rev_ytd' => 26900.00, 'comm_rate' => 4.5, 'margin_usd' => 1210.50],
    ['brand' => 'Steam',       'name' => 'Steam PC Wallet Codes',   'cat' => 'Gaming',    'orders' => 580,  'rev_ytd' => 21400.00, 'comm_rate' => 5.5, 'margin_usd' => 1177.00],
    ['brand' => 'Airalo',      'name' => 'Airalo Travel eSIMs',     'cat' => 'eSIM',      'orders' => 320,  'rev_ytd' => 14800.00, 'comm_rate' => 6.0, 'margin_usd' => 888.00],
    ['brand' => 'NordVPN',     'name' => 'NordVPN Annual Licences', 'cat' => 'Digital',   'orders' => 185,  'rev_ytd' => 9650.00,  'comm_rate' => 8.0, 'margin_usd' => 772.00],
];

// Delivery SLA breakdown (Analytics tab 1)
$nvAgentSlaRows = [
    ['label' => 'Delivered instantly', 'pct' => 95.8, 'color' => '#0A8F5E'],
    ['label' => 'Pending network',     'pct' => 2.6,  'color' => '#D97706'],
    ['label' => 'Auto-reversed',       'pct' => 1.1,  'color' => '#DC2626'],
    ['label' => 'Manual review',       'pct' => 0.5,  'color' => '#64748B'],
];

// Branches (4 active branches; BR-04 float synced to ANF-103 low-float alert = $215.00; sales_30d sums to $28,154.00)
$nvAgentBranches = [
    ['id' => 'BR-01', 'name' => 'Ikeja Main',   'location' => 'Allen Ave, Ikeja',      'manager' => 'Kofi Mensah',    'staff' => 4, 'float_usd' => 1840.00, 'sales_30d' => 11420.00, 'orders' => 384, 'status' => 'Active'],
    ['id' => 'BR-02', 'name' => 'Lekki Store',  'location' => 'Admiralty Way, Lekki',  'manager' => 'Damilola Sanni', 'staff' => 3, 'float_usd' => 1420.00, 'sales_30d' => 7890.00,  'orders' => 256, 'status' => 'Active'],
    ['id' => 'BR-03', 'name' => 'Yaba Kiosk',   'location' => 'Herbert Macaulay, Yaba','manager' => 'Seyi Ogunleye',  'staff' => 2, 'float_usd' => 1260.00, 'sales_30d' => 5144.00,  'orders' => 182, 'status' => 'Active'],
    ['id' => 'BR-04', 'name' => 'Surulere Hub', 'location' => 'Adeniran Ogunsanya',    'manager' => 'Chidi Nwankwo',  'staff' => 2, 'float_usd' => 215.00,  'sales_30d' => 3700.00,  'orders' => 126, 'status' => 'Active'],
];

// Branch role permissions matrix
$nvAgentBranchPermMatrix = [
    ['Quick sell (airtime, data, gift cards)', true,  true,  true],
    ['View branch sales & receipts',           true,  true,  true],
    ['Issue refunds & flag transactions',      true,  true,  false],
    ['Allocate float to tellers',              true,  true,  false],
    ['Approve branch float requests',          true,  false, false],
    ['Withdraw earned commission',             true,  false, false],
];

// Branch staff (6 staff members)
$nvAgentStaff = [
    ['id' => 'STF-201', 'name' => 'Seyi Ogunleye',  'email' => 'seyi@kofi-agent.example',    'role' => 'Branch manager', 'branch' => 'Yaba Kiosk',   'limit_usd' => 1500.00, 'sales_30d' => 5144.00, 'status' => 'Active'],
    ['id' => 'STF-202', 'name' => 'Damilola Sanni', 'email' => 'dami@kofi-agent.example',    'role' => 'Branch manager', 'branch' => 'Lekki Store',  'limit_usd' => 1800.00, 'sales_30d' => 7890.00, 'status' => 'Active'],
    ['id' => 'STF-203', 'name' => 'Chidi Nwankwo',  'email' => 'chidi@kofi-agent.example',   'role' => 'Branch manager', 'branch' => 'Surulere Hub', 'limit_usd' => 1200.00, 'sales_30d' => 3700.00, 'status' => 'Active'],
    ['id' => 'STF-204', 'name' => 'Nadia Osei',     'email' => 'nadia@kofi-agent.example',   'role' => 'Teller',         'branch' => 'Ikeja Main',   'limit_usd' => 600.00,  'sales_30d' => 4120.00, 'status' => 'Active'],
    ['id' => 'STF-205', 'name' => 'Ibrahim Tanko',  'email' => 'ibrahim@kofi-agent.example', 'role' => 'Teller',         'branch' => 'Lekki Store',  'limit_usd' => 500.00,  'sales_30d' => 2940.00, 'status' => 'Active'],
    ['id' => 'STF-206', 'name' => 'Joy Adebayo',    'email' => 'joy@kofi-agent.example',     'role' => 'Teller',         'branch' => 'Ikeja Main',   'limit_usd' => 400.00,  'sales_30d' => 1880.00, 'status' => 'Pending'],
];

// Sub-agents (4 active + 2 pending applications)
$nvAgentSubAgents = [
    ['id' => 'SUB-301', 'name' => 'Amina Diallo',  'location' => 'Victoria Island, Lagos', 'tier' => 'Gold',   'sales_30d' => 6420.00, 'float_usd' => 980.00, 'status' => 'Active',  'applied' => 'Aug 12, 2026'],
    ['id' => 'SUB-302', 'name' => 'Kwame Boateng', 'location' => 'Osu, Accra',             'tier' => 'Silver', 'sales_30d' => 3890.00, 'float_usd' => 540.00, 'status' => 'Active',  'applied' => 'Sep 04, 2026'],
    ['id' => 'SUB-303', 'name' => 'Zainab Bello',  'location' => 'Wuse II, Abuja',         'tier' => 'Silver', 'sales_30d' => 3120.00, 'float_usd' => 410.00, 'status' => 'Active',  'applied' => 'Oct 01, 2026'],
    ['id' => 'SUB-304', 'name' => 'Emeka Obi',     'location' => 'GRA, Port Harcourt',     'tier' => 'Bronze', 'sales_30d' => 1440.00, 'float_usd' => 220.00, 'status' => 'Active',  'applied' => 'Oct 18, 2026'],
    ['id' => 'SUB-305', 'name' => 'Tobi Adesina',  'location' => 'Bodija, Ibadan',         'tier' => 'Bronze', 'sales_30d' => 0.00,    'float_usd' => 0.00,   'status' => 'Pending', 'applied' => 'Nov 23, 2026'],
    ['id' => 'SUB-306', 'name' => 'Mariam Yusuf',  'location' => 'Garki, Abuja',           'tier' => 'Bronze', 'sales_30d' => 0.00,    'float_usd' => 0.00,   'status' => 'Pending', 'applied' => 'Nov 24, 2026'],
];

// Float allocations (including 2 Awaiting approval totaling $850.00)
$nvAgentAllocations = [
    ['id' => 'ALC-908', 'date' => 'Nov 24, 1:30 PM', 'to' => 'Yaba Kiosk',             'by' => 'Seyi Ogunleye', 'usd' => 350.00, 'status' => 'Awaiting approval', 'note' => 'Afternoon airtime & data rush refill'],
    ['id' => 'ALC-907', 'date' => 'Nov 24, 10:15 AM','to' => 'Sub-agent Amina Diallo', 'by' => 'Amina Diallo',  'usd' => 500.00, 'status' => 'Awaiting approval', 'note' => 'Weekend gift card demand buffer'],
    ['id' => 'ALC-906', 'date' => 'Nov 23, 9:00 AM', 'to' => 'Lekki Store',            'by' => 'Kofi Mensah',   'usd' => 600.00, 'status' => 'Completed',         'note' => 'Daily opening float allocation'],
    ['id' => 'ALC-905', 'date' => 'Nov 22, 4:45 PM', 'to' => 'Surulere Hub',           'by' => 'Kofi Mensah',   'usd' => 400.00, 'status' => 'Completed',         'note' => 'Utility bill payments replenishment'],
    ['id' => 'ALC-904', 'date' => 'Nov 21, 11:10 AM','to' => 'Sub-agent Kwame Boateng','by' => 'Kofi Mensah',   'usd' => 250.00, 'status' => 'Completed',         'note' => 'Cross-border GHS top-up support'],
    ['id' => 'ALC-903', 'date' => 'Nov 20, 2:00 PM', 'to' => 'Ikeja Main',             'by' => 'Kofi Mensah',   'usd' => 800.00, 'status' => 'Rejected',          'note' => 'Duplicate request submitted in error'],
];

// Derive reconciled float KPIs on $nvAgentProfile
$__branchFloatSum = array_sum(array_column($nvAgentBranches, 'float_usd'));
$__subAgentFloatSum = array_sum(array_column($nvAgentSubAgents, 'float_usd'));
$__pendingAllocSum = array_sum(array_map(
    static fn(array $al): float => ($al['status'] === 'Awaiting approval') ? (float) $al['usd'] : 0.0,
    $nvAgentAllocations
));
$__pendingAllocCount = count(array_filter(
    $nvAgentAllocations,
    static fn(array $al): bool => $al['status'] === 'Awaiting approval'
));
$nvAgentProfile['float_avail_usd']     = round($nvAgentTotalUsd, 2);
$nvAgentProfile['float_reserved_usd']  = round($__pendingAllocSum, 2);
$nvAgentProfile['allocated_float_usd'] = round($__branchFloatSum + $__subAgentFloatSum, 2);
$nvAgentProfile['pending_approvals']   = $__pendingAllocCount;
$nvAgentProfile['branches_count']      = count($nvAgentBranches);
$nvAgentProfile['sub_agents_count']    = count(array_filter($nvAgentSubAgents, static fn($s) => $s['status'] === 'Active'));

// Float ledger (currencies & references aligned with $nvAgentSales & $nvAgentCommissions)
$nvAgentFloatLedger = [
    ['id' => 'FLT-4410', 'date' => 'Nov 24, 2:18 PM', 'entry' => 'Sale debit',        'ref' => 'SAL-88412', 'cur' => 'NGN', 'debit' => 23818.00, 'credit' => 0.00,    'status' => 'Posted'],
    ['id' => 'FLT-4409', 'date' => 'Nov 24, 1:52 PM', 'entry' => 'Commission credit', 'ref' => 'COM-7108',  'cur' => 'USD', 'debit' => 0.00,     'credit' => 0.83,    'status' => 'Posted'],
    ['id' => 'FLT-4408', 'date' => 'Nov 24, 12:10 PM','entry' => 'Top-up',            'ref' => 'DEP-9910',  'cur' => 'USD', 'debit' => 0.00,     'credit' => 1500.00, 'status' => 'Posted'],
    ['id' => 'FLT-4407', 'date' => 'Nov 24, 11:55 AM','entry' => 'Sale debit',        'ref' => 'SAL-88408', 'cur' => 'USD', 'debit' => 23.62,    'credit' => 0.00,    'status' => 'Posted'],
    ['id' => 'FLT-4406', 'date' => 'Nov 24, 10:15 AM','entry' => 'Allocation out',    'ref' => 'ALC-907',   'cur' => 'USD', 'debit' => 500.00,   'credit' => 0.00,    'status' => 'Pending'],
    ['id' => 'FLT-4405', 'date' => 'Nov 23, 9:00 AM', 'entry' => 'Allocation out',    'ref' => 'ALC-906',   'cur' => 'USD', 'debit' => 600.00,   'credit' => 0.00,    'status' => 'Posted'],
    ['id' => 'FLT-4404', 'date' => 'Nov 22, 6:18 PM', 'entry' => 'Reversal',          'ref' => 'SAL-88399', 'cur' => 'NGN', 'debit' => 0.00,     'credit' => 12920.00,'status' => 'Posted'],
    ['id' => 'FLT-4403', 'date' => 'Nov 21, 1:40 PM', 'entry' => 'Top-up',            'ref' => 'DEP-9884',  'cur' => 'NGN', 'debit' => 0.00,     'credit' => 1200000, 'status' => 'Posted'],
];

// Exportable Reports (Analytics tab 4)
$nvAgentReports = [
    ['id' => 'RPT-501', 'name' => 'Daily sales summary',       'period' => 'Last 7 days',   'format' => 'CSV', 'generated' => 'Nov 24, 2026', 'size' => '142 KB', 'status' => 'Ready'],
    ['id' => 'RPT-502', 'name' => 'Monthly commission ledger', 'period' => 'November 2026', 'format' => 'CSV', 'generated' => 'Nov 24, 2026', 'size' => '98 KB',  'status' => 'Ready'],
    ['id' => 'RPT-503', 'name' => 'Branch performance deck',   'period' => 'November 2026', 'format' => 'PDF', 'generated' => 'Nov 23, 2026', 'size' => '1.4 MB', 'status' => 'Ready'],
    ['id' => 'RPT-504', 'name' => 'Float reconciliation pack', 'period' => 'November 2026', 'format' => 'CSV', 'generated' => 'Nov 23, 2026', 'size' => '214 KB', 'status' => 'Ready'],
    ['id' => 'RPT-505', 'name' => 'Sub-agent network report',  'period' => 'October 2026',  'format' => 'PDF', 'generated' => 'Nov 02, 2026', 'size' => '890 KB', 'status' => 'Ready'],
    ['id' => 'RPT-506', 'name' => 'Customer activity export',  'period' => 'Q3 2026',       'format' => 'CSV', 'generated' => 'Oct 10, 2026', 'size' => '310 KB', 'status' => 'Ready'],
];

// Customers & Recipients
$nvAgentCustomers = [
    ['id' => 'CUS-701', 'name' => 'Chinedu Okafor', 'phone' => '+234 803 118 4402', 'country' => 'Nigeria', 'segment' => 'Regular',  'orders' => 28, 'spent_usd' => 642.00,  'since' => 'Jan 2026'],
    ['id' => 'CUS-702', 'name' => 'Amaka Bello',    'phone' => '+234 802 904 1187', 'country' => 'Nigeria', 'segment' => 'Regular',  'orders' => 22, 'spent_usd' => 418.50,  'since' => 'Feb 2026'],
    ['id' => 'CUS-703', 'name' => 'Tunde Balogun',  'phone' => '+234 809 441 0082', 'country' => 'Nigeria', 'segment' => 'Business', 'orders' => 19, 'spent_usd' => 1240.00, 'since' => 'Mar 2026'],
    ['id' => 'CUS-704', 'name' => 'Kemi Adeyemi',   'phone' => '+234 805 662 1900', 'country' => 'Nigeria', 'segment' => 'New',      'orders' => 5,  'spent_usd' => 145.00,  'since' => 'Oct 2026'],
    ['id' => 'CUS-705', 'name' => 'Femi Adewale',   'phone' => '+234 806 882 3144', 'country' => 'Nigeria', 'segment' => 'Regular',  'orders' => 14, 'spent_usd' => 388.00,  'since' => 'Apr 2026'],
    ['id' => 'CUS-706', 'name' => 'Yusuf Ibrahim',  'phone' => '+234 810 773 5521', 'country' => 'Nigeria', 'segment' => 'Business', 'orders' => 16, 'spent_usd' => 980.00,  'since' => 'May 2026'],
];

// Alerts, Tasks & Notifications (6 items across Approvals, Float alerts, Sales & system)
$nvAgentNotifs = [
    [
        'id'       => 'ANF-101',
        'cat'      => 'approvals',
        'tone'     => 'amber',
        'href'     => 'index.php?page=notifications',
        'title'    => 'Float request from Yaba Kiosk',
        'msg'      => 'Seyi Ogunleye requested $350.00 float replenishment for afternoon airtime and data demand.',
        'ref'      => 'ALC-908',
        'branch'   => 'Yaba Kiosk',
        'usd'      => 350.00,
        'time'     => '12 mins ago',
        'unread'   => true,
        'severity' => 'warn',
        'action'   => 'approve',
        'cta_url'  => 'index.php?page=branches&tab=approvals',
        'cta_lbl'  => 'Open approvals',
    ],
    [
        'id'       => 'ANF-102',
        'cat'      => 'approvals',
        'tone'     => 'amber',
        'href'     => 'index.php?page=notifications',
        'title'    => 'Sub-agent float request: Amina Diallo',
        'msg'      => 'Amina Diallo requested $500.00 float buffer ahead of weekend gift card sales in Victoria Island.',
        'ref'      => 'ALC-907',
        'branch'   => 'Sub-agent network',
        'usd'      => 500.00,
        'time'     => '48 mins ago',
        'unread'   => true,
        'severity' => 'warn',
        'action'   => 'approve',
        'cta_url'  => 'index.php?page=branches&tab=approvals',
        'cta_lbl'  => 'Open approvals',
    ],
    [
        'id'       => 'ANF-103',
        'cat'      => 'float',
        'tone'     => 'orange',
        'href'     => 'index.php?page=float&tab=allocations',
        'title'    => 'Low float warning: Surulere Hub',
        'msg'      => 'Branch float ($215.00) dropped near your configured $200.00 threshold after utility bill payments.',
        'ref'      => 'BR-04',
        'branch'   => 'Surulere Hub',
        'usd'      => 215.00,
        'time'     => '2 hours ago',
        'unread'   => true,
        'severity' => 'bad',
        'action'   => 'info',
        'cta_url'  => 'index.php?page=float&tab=allocations',
        'cta_lbl'  => 'Allocate float',
    ],
    [
        'id'       => 'ANF-104',
        'cat'      => 'approvals',
        'tone'     => 'blue',
        'href'     => 'index.php?page=sub-agents&tab=applications',
        'title'    => 'New sub-agent application: Mariam Yusuf',
        'msg'      => 'Business documents uploaded for Garki, Abuja outlet. Ready for tier review and approval.',
        'ref'      => 'SUB-306',
        'branch'   => 'Abuja',
        'usd'      => 0.00,
        'time'     => '4 hours ago',
        'unread'   => false,
        'severity' => 'info',
        'action'   => 'info',
        'cta_url'  => 'index.php?page=sub-agents&tab=applications',
        'cta_lbl'  => 'Review application',
    ],
    [
        'id'       => 'ANF-105',
        'cat'      => 'system',
        'tone'     => 'emerald',
        'href'     => 'index.php?page=payouts',
        'title'    => 'Commission payout PAY-412 completed',
        'msg'      => 'Earned commission transfer to Business account ending 4417 has settled.',
        'ref'      => 'PAY-412',
        'branch'   => 'Ikeja Main',
        'usd'      => 420.00,
        'time'     => 'Yesterday',
        'unread'   => false,
        'severity' => 'good',
        'action'   => 'info',
        'cta_url'  => 'index.php?page=payouts',
        'cta_lbl'  => 'View payouts',
    ],
    [
        'id'       => 'ANF-106',
        'cat'      => 'system',
        'tone'     => 'emerald',
        'href'     => 'index.php?page=sell',
        'title'    => 'MTN Nigeria airtime API latency resolved',
        'msg'      => 'Average recharge delivery time is back to 1.4 seconds across all Nigerian networks.',
        'ref'      => 'INC-309',
        'branch'   => 'All branches',
        'usd'      => 0.00,
        'time'     => '2 days ago',
        'unread'   => false,
        'severity' => 'good',
        'action'   => 'info',
        'cta_url'  => 'index.php?page=sell',
        'cta_lbl'  => 'Open Quick sell',
    ],
];

// Bulk Batches (with per-row items for Breakdown modal, failed CSV export & live retry)
$nvAgentBatches = [
    [
        'id'      => 'BAT-6104',
        'name'    => 'Ikeja Field Staff Airtime',
        'date'    => 'Nov 24, 2:00 PM',
        'type'    => 'Bulk airtime',
        'rows'    => 5,
        'ok'      => 4,
        'failed'  => 1,
        'usd'     => 65.00,
        'comm'    => 3.25,
        'branch'  => 'Ikeja Main',
        'status'  => 'Partial',
        'items'   => [
            ['recipient' => '+234 803 118 4402', 'product' => 'MTN Airtime',     'usd' => 15.00, 'comm' => 0.75, 'status' => 'Completed', 'reason' => 'Delivered in 1.2s'],
            ['recipient' => '+234 802 904 1187', 'product' => 'Airtel Airtime',  'usd' => 10.00, 'comm' => 0.50, 'status' => 'Completed', 'reason' => 'Delivered in 1.5s'],
            ['recipient' => '+234 806 332 7100', 'product' => 'MTN Airtime',     'usd' => 20.00, 'comm' => 1.00, 'status' => 'Completed', 'reason' => 'Delivered in 1.1s'],
            ['recipient' => '+234 809 441 0082', 'product' => '9mobile Airtime', 'usd' => 10.00, 'comm' => 0.50, 'status' => 'Completed', 'reason' => 'Delivered in 1.8s'],
            ['recipient' => '+234 812 004 2219', 'product' => 'Airtel Airtime',  'usd' => 10.00, 'comm' => 0.50, 'status' => 'Failed',    'reason' => 'Carrier timeout (504 gateway) during recharge handshake; float auto-held for retry'],
        ],
    ],
    [
        'id'      => 'BAT-6103',
        'name'    => 'Lekki Estate SME Data Run',
        'date'    => 'Nov 23, 4:15 PM',
        'type'    => 'Bulk data',
        'rows'    => 4,
        'ok'      => 4,
        'failed'  => 0,
        'usd'     => 72.00,
        'comm'    => 3.96,
        'branch'  => 'Lekki Store',
        'status'  => 'Completed',
        'items'   => [
            ['recipient' => '+234 803 771 5012', 'product' => 'MTN 20GB SME', 'usd' => 18.00, 'comm' => 0.99, 'status' => 'Completed', 'reason' => 'Bundle activated'],
            ['recipient' => '+234 805 662 1900', 'product' => 'MTN 20GB SME', 'usd' => 18.00, 'comm' => 0.99, 'status' => 'Completed', 'reason' => 'Bundle activated'],
            ['recipient' => '+234 806 882 3144', 'product' => 'Airtel 15GB',  'usd' => 18.00, 'comm' => 0.99, 'status' => 'Completed', 'reason' => 'Bundle activated'],
            ['recipient' => '+234 810 773 5521', 'product' => 'Airtel 15GB',  'usd' => 18.00, 'comm' => 0.99, 'status' => 'Completed', 'reason' => 'Bundle activated'],
        ],
    ],
    [
        'id'      => 'BAT-6102',
        'name'    => 'Weekend Gift Card Rewards',
        'date'    => 'Nov 22, 11:30 AM',
        'type'    => 'Gift cards',
        'rows'    => 4,
        'ok'      => 3,
        'failed'  => 1,
        'usd'     => 150.00,
        'comm'    => 6.50,
        'branch'  => 'Yaba Kiosk',
        'status'  => 'Partial',
        'items'   => [
            ['recipient' => 'tunde@example.com', 'product' => 'Amazon Gift Card $50',       'usd' => 50.00, 'comm' => 2.00, 'status' => 'Completed', 'reason' => 'Emailed digital code'],
            ['recipient' => 'dara@example.com',  'product' => 'Apple Store Card $25',       'usd' => 25.00, 'comm' => 1.00, 'status' => 'Completed', 'reason' => 'Emailed digital code'],
            ['recipient' => 'ruth@example.com',  'product' => 'Netflix Gift Card $25',      'usd' => 25.00, 'comm' => 1.25, 'status' => 'Completed', 'reason' => 'Emailed digital code'],
            ['recipient' => 'yusuf@example.com', 'product' => 'PlayStation Store Card $50', 'usd' => 50.00, 'comm' => 2.25, 'status' => 'Failed',    'reason' => 'PlayStation supplier 503 outage (auto-refunded to float until retry)'],
        ],
    ],
    [
        'id'      => 'BAT-6101',
        'name'    => 'Surulere Retail Weekly Refill',
        'date'    => 'Nov 20, 9:05 AM',
        'type'    => 'Bulk airtime',
        'rows'    => 3,
        'ok'      => 3,
        'failed'  => 0,
        'usd'     => 45.00,
        'comm'    => 2.25,
        'branch'  => 'Surulere Hub',
        'status'  => 'Completed',
        'items'   => [
            ['recipient' => '+234 808 551 9034', 'product' => 'Airtel Airtime', 'usd' => 15.00, 'comm' => 0.75, 'status' => 'Completed', 'reason' => 'Delivered in 1.3s'],
            ['recipient' => '+234 803 229 8810', 'product' => 'MTN Airtime',    'usd' => 15.00, 'comm' => 0.75, 'status' => 'Completed', 'reason' => 'Delivered in 1.4s'],
            ['recipient' => '+234 805 110 4491', 'product' => 'Glo Airtime',    'usd' => 15.00, 'comm' => 0.75, 'status' => 'Completed', 'reason' => 'Delivered in 1.9s'],
        ],
    ],
];

// Scheduled Recurring Customer Sales
$nvAgentScheduled = [
    ['id' => 'SCH-301', 'customer' => 'Chinedu Okafor', 'recipient' => '+234 803 118 4402', 'service' => 'Airtime',      'product' => 'MTN Airtime',         'frequency' => 'Weekly',        'next' => 'Nov 30, 2026', 'usd' => 10.00, 'comm' => 0.50, 'status' => 'Active'],
    ['id' => 'SCH-302', 'customer' => 'Amaka Bello',    'recipient' => '+234 802 904 1187', 'service' => 'Mobile data',  'product' => 'Airtel 15GB Monthly', 'frequency' => 'Monthly',       'next' => 'Dec 01, 2026', 'usd' => 12.00, 'comm' => 0.66, 'status' => 'Active'],
    ['id' => 'SCH-303', 'customer' => 'Tunde Balogun',  'recipient' => '04182290118',       'service' => 'Bill payment', 'product' => 'IKEDC Prepaid Power', 'frequency' => 'Monthly',       'next' => 'Dec 05, 2026', 'usd' => 35.00, 'comm' => 0.88, 'status' => 'Active'],
    ['id' => 'SCH-304', 'customer' => 'Femi Adewale',   'recipient' => '+234 806 882 3144', 'service' => 'Mobile data',  'product' => 'MTN 20GB SME',        'frequency' => 'Every 2 weeks', 'next' => 'Dec 08, 2026', 'usd' => 18.00, 'comm' => 0.99, 'status' => 'Paused'],
    ['id' => 'SCH-305', 'customer' => 'Yusuf Ibrahim',  'recipient' => '+234 810 773 5521', 'service' => 'Airtime',      'product' => 'Airtel Airtime',      'frequency' => 'Weekly',        'next' => 'Dec 02, 2026', 'usd' => 15.00, 'comm' => 0.75, 'status' => 'Active'],
];

// Saved Recipients (repeat counter sales)
$nvAgentRecipients = [
    ['id' => 'REC-101', 'name' => 'Chinedu Primary',  'recipient' => '+234 803 118 4402', 'brand' => 'MTN',    'service' => 'Airtime & Data', 'last_used' => 'Today, 2:18 PM'],
    ['id' => 'REC-102', 'name' => 'Amaka Office',     'recipient' => '+234 802 904 1187', 'brand' => 'Airtel', 'service' => 'Mobile data',    'last_used' => 'Today, 1:52 PM'],
    ['id' => 'REC-103', 'name' => 'Tunde Gift Mail',  'recipient' => 'tunde@example.com', 'brand' => 'Amazon', 'service' => 'Gift cards',     'last_used' => 'Today, 1:11 PM'],
    ['id' => 'REC-104', 'name' => 'Ngozi Ikeja Meter','recipient' => '04182290118',       'brand' => 'IKEDC',  'service' => 'Bill payment',   'last_used' => 'Today, 12:40 PM'],
    ['id' => 'REC-105', 'name' => 'Kemi Steam Email', 'recipient' => 'kemi@example.com',  'brand' => 'Steam',  'service' => 'Gaming',         'last_used' => 'Today, 11:55 AM'],
    ['id' => 'REC-106', 'name' => 'Femi Travel Mail', 'recipient' => 'femi@example.com',  'brand' => 'Airalo', 'service' => 'eSIM',           'last_used' => 'Today, 11:20 AM'],
];

// Referrals
$nvAgentReferrals = [
    ['id' => 'REF-801', 'name' => 'Amina Diallo',  'date' => 'Aug 12, 2026', 'type' => 'Sub-agent', 'orders' => 184, 'bonus_usd' => 45.00, 'status' => 'Paid'],
    ['id' => 'REF-802', 'name' => 'Kwame Boateng', 'date' => 'Sep 04, 2026', 'type' => 'Sub-agent', 'orders' => 112, 'bonus_usd' => 25.00, 'status' => 'Paid'],
    ['id' => 'REF-803', 'name' => 'Zainab Bello',  'date' => 'Oct 01, 2026', 'type' => 'Sub-agent', 'orders' => 76,  'bonus_usd' => 20.00, 'status' => 'Pending'],
    ['id' => 'REF-804', 'name' => 'Dara Nwosu',    'date' => 'Nov 10, 2026', 'type' => 'Customer',  'orders' => 6,   'bonus_usd' => 5.00,  'status' => 'Paid'],
];

// Float Reconciliation (latest closing matches $nvAgentProfile['float_avail_usd'])
$nvAgentClosingUsd = $nvAgentProfile['float_avail_usd'];
$nvAgentReconciliation = [
    ['id' => 'REC-405', 'date' => 'Nov 24, 2026', 'opening_usd' => round($nvAgentClosingUsd - 1500.00 + 1392.50, 2), 'topups_usd' => 1500.00, 'sales_usd' => 1392.50, 'closing_usd' => $nvAgentClosingUsd, 'variance_usd' => 0.00, 'status' => 'Matched'],
    ['id' => 'REC-404', 'date' => 'Nov 23, 2026', 'opening_usd' => round($nvAgentClosingUsd - 107.50 - 500.00 + 1367.50, 2), 'topups_usd' => 500.00, 'sales_usd' => 1367.50, 'closing_usd' => round($nvAgentClosingUsd - 107.50, 2), 'variance_usd' => 0.00, 'status' => 'Matched'],
    ['id' => 'REC-403', 'date' => 'Nov 22, 2026', 'opening_usd' => round($nvAgentClosingUsd + 760.00 - 1200.00 + 920.00, 2), 'topups_usd' => 1200.00, 'sales_usd' => 920.00, 'closing_usd' => round($nvAgentClosingUsd + 760.00, 2), 'variance_usd' => 0.00, 'status' => 'Matched'],
    ['id' => 'REC-402', 'date' => 'Nov 21, 2026', 'opening_usd' => round($nvAgentClosingUsd + 480.00 + 331.50 + 8.50, 2), 'topups_usd' => 0.00, 'sales_usd' => 331.50, 'closing_usd' => round($nvAgentClosingUsd + 480.00, 2), 'variance_usd' => -8.50, 'status' => 'Unmatched'],
    ['id' => 'REC-401', 'date' => 'Nov 20, 2026', 'opening_usd' => round($nvAgentClosingUsd + 820.00 - 1000.00 + 560.00, 2), 'topups_usd' => 1000.00, 'sales_usd' => 560.00, 'closing_usd' => round($nvAgentClosingUsd + 820.00, 2), 'variance_usd' => 0.00, 'status' => 'Matched'],
];

// Commissions History
$nvAgentCommissions = [
    ['id' => 'COM-7108', 'date' => 'Nov 24, 2:18 PM', 'service' => 'Airtime',      'sale' => 'SAL-88412', 'rate' => 5.0, 'usd' => 0.83, 'status' => 'Pending'],
    ['id' => 'COM-7107', 'date' => 'Nov 24, 1:52 PM', 'service' => 'Mobile data',  'sale' => 'SAL-88411', 'rate' => 5.5, 'usd' => 0.66, 'status' => 'Pending'],
    ['id' => 'COM-7106', 'date' => 'Nov 24, 1:11 PM', 'service' => 'Gift card',    'sale' => 'SAL-88410', 'rate' => 4.0, 'usd' => 2.00, 'status' => 'Settled'],
    ['id' => 'COM-7105', 'date' => 'Nov 24, 11:55 AM','service' => 'Gaming',       'sale' => 'SAL-88408', 'rate' => 5.5, 'usd' => 1.38, 'status' => 'Settled'],
    ['id' => 'COM-7104', 'date' => 'Nov 23, 6:05 PM', 'service' => 'Gift card',    'sale' => 'SAL-88406', 'rate' => 4.5, 'usd' => 3.38, 'status' => 'Settled'],
    ['id' => 'COM-7103', 'date' => 'Nov 23, 3:14 PM', 'service' => 'Digital',      'sale' => 'SAL-88404', 'rate' => 8.0, 'usd' => 2.50, 'status' => 'Settled'],
    ['id' => 'COM-7102', 'date' => 'Nov 22, 5:10 PM', 'service' => 'Gift card',    'sale' => 'SAL-88402', 'rate' => 3.5, 'usd' => 3.50, 'status' => 'Settled'],
    ['id' => 'COM-7101', 'date' => 'Nov 21, 4:09 PM', 'service' => 'Mobile data',  'sale' => 'SAL-88399', 'rate' => 5.5, 'usd' => 0.50, 'status' => 'Reversed'],
];

// Commission Rate Rules
$nvAgentCommissionRules = [
    ['id' => 'RULE-01', 'service' => 'Airtime',           'market' => 'Nigeria', 'rate' => 5.0, 'tier' => 'Gold',             'effective' => 'Jan 01, 2026'],
    ['id' => 'RULE-02', 'service' => 'Mobile data',       'market' => 'Nigeria', 'rate' => 5.5, 'tier' => 'Gold',             'effective' => 'Jan 01, 2026'],
    ['id' => 'RULE-03', 'service' => 'Gift cards',        'market' => 'Global',  'rate' => 4.0, 'tier' => 'Silver and above', 'effective' => 'Mar 15, 2026'],
    ['id' => 'RULE-04', 'service' => 'Gaming vouchers',   'market' => 'Global',  'rate' => 5.5, 'tier' => 'Gold',             'effective' => 'Mar 15, 2026'],
    ['id' => 'RULE-05', 'service' => 'Travel eSIM',       'market' => 'Global',  'rate' => 6.0, 'tier' => 'All tiers',        'effective' => 'May 01, 2026'],
    ['id' => 'RULE-06', 'service' => 'Software licences', 'market' => 'Global',  'rate' => 8.0, 'tier' => 'Gold',             'effective' => 'Jun 10, 2026'],
    ['id' => 'RULE-07', 'service' => 'Bill payments',     'market' => 'Nigeria', 'rate' => 2.5, 'tier' => 'All tiers',        'effective' => 'Jan 01, 2026'],
];

// Bill category commission lookup (shared across sell.php & catalogue hydration)
$nvAgentBillCatComm = [
    'electricity' => 2.5,
    'cable-tv'    => 3.0,
    'internet'    => 3.5,
    'water'       => 2.5,
];

// Commission Statements (synced strictly with $nvAgentYear2026)
$nvAgentCommStatements = [
    ['id' => 'CST-2026-11', 'period' => 'November 2026',  'sales_usd' => 28154.00, 'comm_usd' => 1374.00, 'orders' => 948, 'status' => 'In progress'],
    ['id' => 'CST-2026-10', 'period' => 'October 2026',   'sales_usd' => 27400.00, 'comm_usd' => 1320.00, 'orders' => 924, 'status' => 'Ready'],
    ['id' => 'CST-2026-09', 'period' => 'September 2026', 'sales_usd' => 26900.00, 'comm_usd' => 1290.00, 'orders' => 905, 'status' => 'Ready'],
    ['id' => 'CST-2026-08', 'period' => 'August 2026',    'sales_usd' => 24100.00, 'comm_usd' => 1150.00, 'orders' => 798, 'status' => 'Ready'],
];

// Payouts & Verified Payout Methods
$nvAgentPayoutMethods = [
    ['id' => 'PM-01', 'label' => 'Business account ending 4417',   'bank' => 'First Heritage Bank', 'account' => '•••• 4417', 'cur' => 'NGN', 'is_default' => true,  'status' => 'Verified'],
    ['id' => 'PM-02', 'label' => 'Settlement account ending 2208', 'bank' => 'Wise Business',       'account' => '•••• 2208', 'cur' => 'USD', 'is_default' => false, 'status' => 'Verified'],
    ['id' => 'PM-03', 'label' => 'Mobile money ending 5531',       'bank' => 'MTN MoMo Ghana',      'account' => '•••• 5531', 'cur' => 'GHS', 'is_default' => false, 'status' => 'Verified'],
];

$nvAgentPayouts = [
    ['id' => 'PAY-412', 'date' => 'Nov 23, 2026', 'method' => 'Business account ending 4417',   'cur' => 'NGN', 'amount' => 638400.00, 'usd' => 420.00,  'fee_usd' => 1.50, 'approvals' => 'Not required', 'status' => 'Paid',              'ref' => 'TXN-P412'],
    ['id' => 'PAY-411', 'date' => 'Nov 19, 2026', 'method' => 'Settlement account ending 2208', 'cur' => 'USD', 'amount' => 1150.00,   'usd' => 1150.00, 'fee_usd' => 2.50, 'approvals' => '1 of 2',       'status' => 'Awaiting approval', 'ref' => 'TXN-P411'],
    ['id' => 'PAY-410', 'date' => 'Nov 12, 2026', 'method' => 'Mobile money ending 5531',       'cur' => 'GHS', 'amount' => 2310.00,   'usd' => 150.00,  'fee_usd' => 0.75, 'approvals' => 'Not required', 'status' => 'Paid',              'ref' => 'TXN-P410'],
    ['id' => 'PAY-409', 'date' => 'Nov 04, 2026', 'method' => 'Business account ending 4417',   'cur' => 'NGN', 'amount' => 456000.00, 'usd' => 300.00,  'fee_usd' => 1.50, 'approvals' => 'Not required', 'status' => 'Paid',              'ref' => 'TXN-P409'],
    ['id' => 'PAY-408', 'date' => 'Oct 28, 2026', 'method' => 'Settlement account ending 2208', 'cur' => 'USD', 'amount' => 280.00,    'usd' => 280.00,  'fee_usd' => 1.00, 'approvals' => 'Not required', 'status' => 'Processing',        'ref' => 'TXN-P408'],
];

// Unified Agent Catalogue hydrated strictly from app/data/platform-api.php
$nvAgentTelecomAll = nv_platform_telecom(null, '../');
$nvAgentCatalogue = [];
$nvAgentDivMap = [
    'gift-cards'       => 'Gift cards',
    'gaming'           => 'Gaming',
    'digital-products' => 'Digital products',
];
foreach (nv_platform_gift_cards('../') as $gc) {
    $divKey = (string) ($gc['division'] ?? 'gift-cards');
    $catLbl = $nvAgentDivMap[$divKey] ?? 'Gift cards';
    $defaultComm = $divKey === 'digital-products' ? 8.0 : ($divKey === 'gaming' ? 5.5 : 4.0);
    $commPct = (float) ($gc['margin_pct'] ?? $defaultComm);
    $denoms = !empty($gc['denominations']) && is_array($gc['denominations']) ? $gc['denominations'] : [(float) ($gc['price_from'] ?? 10.0)];
    $nvAgentCatalogue[] = [
        'sku'           => (string) ($gc['sku'] ?? 'GC-ITEM'),
        'slug'          => (string) ($gc['slug'] ?? ''),
        'name'          => (string) ($gc['name'] ?? ''),
        'brand'         => (string) ($gc['brand'] ?? 'NESVRA'),
        'division'      => $divKey,
        'category'      => $catLbl,
        'region'        => (string) ($gc['region'] ?? 'Global'),
        'denominations' => $denoms,
        'price_from'    => (float) ($gc['price_from'] ?? $denoms[0]),
        'margin_pct'    => $commPct,
        'colors'        => $gc['colors'] ?? ['#061B52', '#2B5BFF'],
        'logo'          => (string) ($gc['logo'] ?? ''),
        'bg'            => (string) ($gc['bg'] ?? '#061B52'),
        'mono'          => (string) ($gc['mono'] ?? 'NV'),
        'stock_mode'    => (string) ($gc['stock_mode'] ?? 'Instant API'),
    ];
}
// Append home-country real telecom operators (Airtime + representative Data bundle)
$__homeTel = $nvAgentTelecomAll[$nvAgentDefaultCountry] ?? [];
foreach (($__homeTel['operators'] ?? []) as $op) {
    $opComm = (float) ($op['airtime']['commission_pct'] ?? 5.0);
    $opPresets = !empty($op['airtime']['presets_usd']) ? $op['airtime']['presets_usd'] : [2, 5, 10, 20, 50];
    $nvAgentCatalogue[] = [
        'sku'           => 'AIR-' . strtoupper(str_replace('-', '_', (string) ($op['id'] ?? 'OP'))),
        'slug'          => 'airtime-' . (string) ($op['id'] ?? 'op'),
        'name'          => (string) ($op['name'] ?? 'Carrier') . ' Airtime',
        'brand'         => (string) ($op['name'] ?? 'Carrier'),
        'division'      => 'telecom',
        'category'      => 'Airtime & data',
        'region'        => (string) ($__homeTel['name'] ?? 'Nigeria'),
        'denominations' => $opPresets,
        'price_from'    => (float) ($opPresets[0] ?? 5.0),
        'margin_pct'    => $opComm,
        'colors'        => [(string) ($op['color'] ?? '#2B5BFF'), '#061B52'],
        'logo'          => (string) ($op['logo'] ?? ''),
        'bg'            => (string) ($op['bg'] ?? '#061B52'),
        'mono'          => (string) ($op['mono'] ?? 'NV'),
        'stock_mode'    => 'Instant API',
    ];
    if (!empty($op['data_plans'][0])) {
        $dp = $op['data_plans'][count($op['data_plans']) > 2 ? 2 : 0];
        $dpPrice = (float) ($dp['price_usd'] ?? 5.0);
        $nvAgentCatalogue[] = [
            'sku'           => (string) ($dp['sku'] ?? 'DAT-BUNDLE'),
            'slug'          => 'data-' . strtolower(str_replace([' ', '_'], '-', (string) ($dp['sku'] ?? 'bundle'))),
            'name'          => (string) ($op['name'] ?? 'Carrier') . ' ' . (string) ($dp['label'] ?? 'Data'),
            'brand'         => (string) ($op['name'] ?? 'Carrier'),
            'division'      => 'telecom',
            'category'      => 'Airtime & data',
            'region'        => (string) ($__homeTel['name'] ?? 'Nigeria'),
            'denominations' => [$dpPrice],
            'price_from'    => $dpPrice,
            'margin_pct'    => max($opComm, 5.5),
            'colors'        => [(string) ($op['color'] ?? '#2B5BFF'), '#061B52'],
            'logo'          => (string) ($op['logo'] ?? ''),
            'bg'            => (string) ($op['bg'] ?? '#061B52'),
            'mono'          => (string) ($op['mono'] ?? 'NV'),
            'stock_mode'    => 'Instant API',
        ];
    }
}
// Append 4 featured Travel eSIM plans
foreach (array_slice(nv_platform_esims(null, '../'), 0, 4) as $ep) {
    $epPrice = (float) ($ep['price'] ?? 15.0);
    $nvAgentCatalogue[] = [
        'sku'           => 'ES-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($ep['slug'] ?? 'ESIM')), 0, 10)),
        'slug'          => (string) ($ep['slug'] ?? ''),
        'name'          => (string) ($ep['name'] ?? 'Travel eSIM') . ' (' . (int) ($ep['days'] ?? 30) . 'd)',
        'brand'         => 'Airalo',
        'division'      => 'esim',
        'category'      => 'Travel eSIM',
        'region'        => ucfirst((string) ($ep['scope'] ?? 'Global')),
        'denominations' => [$epPrice],
        'price_from'    => $epPrice,
        'margin_pct'    => 6.0,
        'colors'        => ['#00B5E2', '#061B52'],
        'logo'          => (string) ($ep['logo'] ?? ''),
        'bg'            => '#061B52',
        'mono'          => 'ES',
        'stock_mode'    => 'Instant API',
    ];
}
// Append top 4 home-country billers
$__homeBills = nv_platform_bills($nvAgentDefaultCountry, '../');
foreach (array_slice($__homeBills, 0, 4) as $bp) {
    $bCat = (string) ($bp['cat'] ?? 'electricity');
    $bComm = (float) ($nvAgentBillCatComm[$bCat] ?? 2.5);
    $bPresets = [10, 25, 50, 100];
    $nvAgentCatalogue[] = [
        'sku'           => 'BIL-' . strtoupper(str_replace('-', '_', (string) ($bp['id'] ?? 'BILLER'))),
        'slug'          => 'bill-' . (string) ($bp['id'] ?? 'biller'),
        'name'          => (string) ($bp['name'] ?? 'Utility Biller'),
        'brand'         => (string) ($bp['name'] ?? 'Utility'),
        'division'      => 'bills',
        'category'      => 'Bill payments',
        'region'        => (string) ($__homeTel['name'] ?? 'Nigeria'),
        'denominations' => $bPresets,
        'price_from'    => 10.0,
        'margin_pct'    => $bComm,
        'colors'        => ['#7B5CFA', '#061B52'],
        'logo'          => (string) ($bp['logo'] ?? ''),
        'bg'            => (string) ($bp['bg'] ?? '#1E293B'),
        'mono'          => (string) ($bp['mono'] ?? 'BL'),
        'stock_mode'    => 'Instant API',
    ];
}

// Centralized KYB documents (used in profile.php)
$nvAgentKybDocs = [
    ['doc' => 'Government-issued ID (Passport / NIN)', 'ref' => 'DOC-ID-882',  'updated' => 'Jan 12, 2026', 'status' => 'Verified'],
    ['doc' => 'Business registration certificate',     'ref' => 'DOC-CAC-419', 'updated' => 'Jan 12, 2026', 'status' => 'Verified'],
    ['doc' => 'Proof of outlet address (Ikeja Main)',  'ref' => 'DOC-ADR-104', 'updated' => 'Feb 03, 2026', 'status' => 'Verified'],
    ['doc' => 'Signed Agent Programme Agreement',      'ref' => 'DOC-AGT-092', 'updated' => 'Feb 05, 2026', 'status' => 'Verified'],
];

// Centralized Security config (consumed by shared security-module.php)
$nvAgentSecurity = [
    'totp_key'       => 'NSVR-AGNT-0419-KOFI',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit agent PIN authorizes commission payouts and large branch float allocations.',
    'devices'        => [
        ['id' => 'DEV-A01', 'name' => 'Chrome on Windows · Ikeja Main PC', 'loc' => 'Lagos, NG', 'seen' => 'Active now',  'current' => true],
        ['id' => 'DEV-A02', 'name' => 'iPhone 15 · Kofi Mobile',         'loc' => 'Lagos, NG', 'seen' => '2 hours ago', 'current' => false],
        ['id' => 'DEV-A03', 'name' => 'Android POS · Lekki Store',       'loc' => 'Lagos, NG', 'seen' => 'Yesterday',   'current' => false],
    ],
    'sessions'       => [
        ['id' => 'SES-A01', 'user' => 'Kofi Mensah (Owner)', 'role' => 'Ikeja Main',  'ip' => '102.89.32.14', 'seen' => 'Active now'],
        ['id' => 'SES-A02', 'user' => 'Damilola Sanni',      'role' => 'Lekki Store', 'ip' => '102.89.44.88', 'seen' => '18 mins ago'],
        ['id' => 'SES-A03', 'user' => 'Seyi Ogunleye',       'role' => 'Yaba Kiosk',  'ip' => '197.210.52.9', 'seen' => '1 hour ago'],
    ],
    'api'            => [
        'endpoint_base' => $nvAgentApi['endpoint_base'],
        'csrf_header'   => $nvAgentApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvAgentApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvAgentApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvAgentApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvAgentApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvAgentApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvAgentApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvAgentApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvAgentApi['routes']['security.signout_others']['path'],
        ],
    ],
];

// Agent Support Tickets
$nvAgentTickets = [
    [
        'id' => 'TKT-904', 'subject' => 'Pending PlayStation card in batch BAT-6102', 'category' => 'Bulk & Fulfilment', 'branch' => 'Yaba Kiosk', 'priority' => 'High', 'updated' => '25 mins ago', 'status' => 'Open',
        'messages' => [
            ['from' => 'Kofi Mensah',   'time' => 'Today, 1:40 PM', 'body' => 'One PlayStation $50 card returned 503 during BAT-6102. Float shows held. Can you confirm supplier status?'],
            ['from' => 'Agent Support', 'time' => 'Today, 1:55 PM', 'body' => 'Supplier endpoint recovered 10 minutes ago. You can retry the item directly from Batch history with zero duplicate charge.'],
        ],
    ],
    [
        'id' => 'TKT-903', 'subject' => 'Float top-up DEP-9910 bank confirmation delay', 'category' => 'Float & Money', 'branch' => 'Ikeja Main', 'priority' => 'High', 'updated' => '3 hours ago', 'status' => 'In progress',
        'messages' => [
            ['from' => 'Kofi Mensah',   'time' => 'Today, 10:12 AM', 'body' => 'Sent bank wire for $1,500 refill. Sharing session ID 0000142611241012.'],
            ['from' => 'Agent Support', 'time' => 'Today, 11:05 AM', 'body' => 'Received and matched with treasury. Credited to your USD float wallet now.'],
        ],
    ],
    [
        'id' => 'TKT-902', 'subject' => 'Upgrade Lekki Store daily selling limit', 'category' => 'Limits & KYB', 'branch' => 'Lekki Store', 'priority' => 'Normal', 'updated' => 'Yesterday', 'status' => 'Resolved',
        'messages' => [
            ['from' => 'Kofi Mensah',   'time' => 'Nov 23, 2:10 PM', 'body' => 'Please increase Damilola Sanni daily limit to $1,800 for weekend gift card volume.'],
            ['from' => 'Agent Support', 'time' => 'Nov 23, 3:00 PM', 'body' => 'Approved and updated under Branches & staff.'],
        ],
    ],
    [
        'id' => 'TKT-901', 'subject' => 'Commission rate clarification on NordVPN', 'category' => 'Commissions', 'branch' => 'Surulere Hub', 'priority' => 'Normal', 'updated' => '3 days ago', 'status' => 'Resolved',
        'messages' => [
            ['from' => 'Kofi Mensah',   'time' => 'Nov 21, 9:30 AM', 'body' => 'Confirming Gold tier receives 8% on annual NordVPN software licences.'],
            ['from' => 'Agent Support', 'time' => 'Nov 21, 10:05 AM', 'body' => 'Yes, RULE-06 grants 8.0% on Software licences for Gold tier agents globally.'],
        ],
    ],
];

// Centralized Help Guides & Support metadata (consumed by shared support-module.php)
$nvAgentHelpGuides = [
    ['q' => 'How do I top up my selling float and switch currencies?', 'a' => 'Open Float wallet -> Top up float, choose the currency wallet (USD, NGN, EUR, GBP, GHS, or KES), select your payment rail, and complete payment. Bank transfer carries 0% fee and posts instantly after confirmation.'],
    ['q' => 'How does the counter double-check phone number feature work?', 'a' => 'On Quick sell (POS), keep Confirm number twice enabled so tellers re-type the recipient number before float is debited. You can toggle this default inside Profile & settings -> Selling & receipt settings.'],
    ['q' => 'How do I retry failed rows in a bulk recharge batch?', 'a' => 'Open Bulk & scheduled -> Batch history, click View items on any Partial batch, inspect each failure reason, download the failed CSV if needed, or click Retry all failed to re-submit instantly.'],
    ['q' => 'How do I allocate float to a branch or sub-agent?', 'a' => 'Open Float wallet -> Allocations and click + Allocate float, or go to Sub-agents and click Allocate beside any active sub-agent. Requests above your branch threshold appear under Branches & staff -> Float approvals.'],
    ['q' => 'When are earned commissions eligible for payout?', 'a' => 'Commissions credit automatically after each completed sale and move from Pending to Available once the transaction settles. Payouts above the dual-approval threshold require a second sign-off.'],
];

$nvAgentSupportMeta = [
    'desk_badge'    => 'Priority Agent Desk',
    'desk_title'    => 'Dedicated agent support',
    'desk_sub'      => 'Average response time under 15 minutes for float and counter POS issues.',
    'ticket_prefix' => 'TKT',
    'categories'    => ['Float & Money', 'Bulk & Fulfilment', 'Commissions', 'Limits & KYB'],
    'priorities'    => ['Normal', 'High', 'Urgent'],
    'default_tab'   => 'tickets',
    'api'           => [
        'endpoint_base' => $nvAgentApi['endpoint_base'],
        'csrf_header'   => $nvAgentApi['csrf_header'],
        'routes'        => [
            'create_ticket' => $nvAgentApi['routes']['support.create_ticket']['path'],
            'reply_ticket'  => $nvAgentApi['routes']['support.reply_ticket']['path'],
            'update_status' => $nvAgentApi['routes']['support.update_status']['path'],
        ],
    ],
];
