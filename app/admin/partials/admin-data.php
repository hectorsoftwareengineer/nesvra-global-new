<?php

declare(strict_types=1);
/**
 * Administration 360-Degree Single Source of Truth (app/admin/partials/admin-data.php)
 * Covers all 35 dedicated Admin pages spanning Executive, Accounts, Catalogue, Orders,
 * Finance/Treasury, Providers, Platform Modules, CMS/Editorial/Marketing, Rihana AI, Risk,
 * Audit, Reports, and Security.
 * Setting server_base / endpoint_base connects directly to live backend APIs with zero rewrites.
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';
require_once dirname(__DIR__, 2) . '/data/promotions.php';
require_once dirname(__DIR__, 2) . '/data/popup-banner.php';
require_once dirname(__DIR__, 2) . '/data/site-config.php';
require_once dirname(__DIR__, 2) . '/data/pwa-config.php';
require_once dirname(__DIR__, 2) . '/data/blog.php';

$nvAdmApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        // GET reads
        'profile.get'        => ['method' => 'GET',  'path' => '/api/admin/profile'],
        'executive.get'      => ['method' => 'GET',  'path' => '/api/admin/executive'],
        'health.get'         => ['method' => 'GET',  'path' => '/api/admin/health'],
        'users.list'         => ['method' => 'GET',  'path' => '/api/admin/users'],
        'agents.list'        => ['method' => 'GET',  'path' => '/api/admin/agents'],
        'merchants.list'     => ['method' => 'GET',  'path' => '/api/admin/merchants'],
        'corporates.list'    => ['method' => 'GET',  'path' => '/api/admin/corporates'],
        'developers.list'    => ['method' => 'GET',  'path' => '/api/admin/developers'],
        'partners.list'      => ['method' => 'GET',  'path' => '/api/admin/partners'],
        'kyc.list'           => ['method' => 'GET',  'path' => '/api/admin/kyc'],
        'staff.list'         => ['method' => 'GET',  'path' => '/api/admin/staff'],
        'brands.list'        => ['method' => 'GET',  'path' => '/api/admin/brands'],
        'products.list'      => ['method' => 'GET',  'path' => '/api/admin/products'],
        'inventory.list'     => ['method' => 'GET',  'path' => '/api/admin/inventory'],
        'promotions.list'    => ['method' => 'GET',  'path' => '/api/admin/promotions'],
        'orders.list'        => ['method' => 'GET',  'path' => '/api/admin/orders'],
        'transactions.list'  => ['method' => 'GET',  'path' => '/api/admin/transactions'],
        'batches.list'       => ['method' => 'GET',  'path' => '/api/admin/batches'],
        'finance.get'        => ['method' => 'GET',  'path' => '/api/admin/finance'],
        'ledger.list'        => ['method' => 'GET',  'path' => '/api/admin/ledger'],
        'treasury.get'       => ['method' => 'GET',  'path' => '/api/admin/treasury'],
        'settlements.list'   => ['method' => 'GET',  'path' => '/api/admin/settlements'],
        'recon.get'          => ['method' => 'GET',  'path' => '/api/admin/reconciliation'],
        'providers.list'     => ['method' => 'GET',  'path' => '/api/admin/providers'],
        'incidents.list'     => ['method' => 'GET',  'path' => '/api/admin/incidents'],
        'routing.list'       => ['method' => 'GET',  'path' => '/api/admin/routing'],
        'modules.list'       => ['method' => 'GET',  'path' => '/api/admin/modules'],
        'markets.get'        => ['method' => 'GET',  'path' => '/api/admin/markets'],
        'settings.get'       => ['method' => 'GET',  'path' => '/api/admin/settings'],
        'cms.get'            => ['method' => 'GET',  'path' => '/api/admin/cms'],
        'popup.get'          => ['method' => 'GET',  'path' => '/api/admin/site-popup'],
        'editorial.get'      => ['method' => 'GET',  'path' => '/api/admin/editorial'],
        'marketing.get'      => ['method' => 'GET',  'path' => '/api/admin/marketing'],
        'rihana.get'         => ['method' => 'GET',  'path' => '/api/admin/rihana'],
        'risk.get'           => ['method' => 'GET',  'path' => '/api/admin/risk'],
        'audit.list'         => ['method' => 'GET',  'path' => '/api/admin/audit'],
        'reports.list'       => ['method' => 'GET',  'path' => '/api/admin/reports'],
        'security.get'       => ['method' => 'GET',  'path' => '/api/admin/security'],
        'notifications.list' => ['method' => 'GET',  'path' => '/api/admin/notifications'],
        'dossier.get'        => ['method' => 'GET',  'path' => '/api/admin/dossier'],
        // POST writes
        'health.restart_worker'  => ['method' => 'POST', 'path' => '/api/admin/health/workers/restart'],
        'health.trigger_backup'  => ['method' => 'POST', 'path' => '/api/admin/health/backups/run'],
        'users.toggle_status'    => ['method' => 'POST', 'path' => '/api/admin/users/status'],
        'users.hold'             => ['method' => 'POST', 'path' => '/api/admin/users/hold'],
        'users.force_signout'    => ['method' => 'POST', 'path' => '/api/admin/users/force-signout'],
        'users.add_note'         => ['method' => 'POST', 'path' => '/api/admin/entities/notes'],
        'ledger.request_adjustment' => ['method' => 'POST', 'path' => '/api/admin/ledger/request-adjustment'],
        'agents.decide'          => ['method' => 'POST', 'path' => '/api/admin/agents/decide'],
        'agents.freeze_float'    => ['method' => 'POST', 'path' => '/api/admin/agents/freeze-float'],
        'merchants.decide'       => ['method' => 'POST', 'path' => '/api/admin/merchants/decide'],
        'merchants.hold_settlement' => ['method' => 'POST', 'path' => '/api/admin/merchants/hold-settlement'],
        'corporates.update'      => ['method' => 'POST', 'path' => '/api/admin/corporates/update'],
        'developers.decide'      => ['method' => 'POST', 'path' => '/api/admin/developers/decide'],
        'developers.throttle'    => ['method' => 'POST', 'path' => '/api/admin/developers/throttle'],
        'partners.decide'        => ['method' => 'POST', 'path' => '/api/admin/partners/decide'],
        'partners.approve_market'=> ['method' => 'POST', 'path' => '/api/admin/partners/approve-market'],
        'kyc.decide'             => ['method' => 'POST', 'path' => '/api/admin/kyc/decide'],
        'kyc.review_doc'         => ['method' => 'POST', 'path' => '/api/admin/kyc/documents/review'],
        'staff.invite'           => ['method' => 'POST', 'path' => '/api/admin/staff/invite'],
        'staff.update_role'      => ['method' => 'POST', 'path' => '/api/admin/staff/role'],
        'brands.save'            => ['method' => 'POST', 'path' => '/api/admin/brands'],
        'categories.save'        => ['method' => 'POST', 'path' => '/api/admin/categories'],
        'products.save'          => ['method' => 'POST', 'path' => '/api/admin/products'],
        'products.toggle'        => ['method' => 'POST', 'path' => '/api/admin/products/status'],
        'inventory.upload'       => ['method' => 'POST', 'path' => '/api/admin/inventory/upload'],
        'inventory.reveal'       => ['method' => 'POST', 'path' => '/api/admin/inventory/reveal'],
        'promotions.save'        => ['method' => 'POST', 'path' => '/api/admin/promotions'],
        'promotions.toggle'      => ['method' => 'POST', 'path' => '/api/admin/promotions/status'],
        'transactions.refund'    => ['method' => 'POST', 'path' => '/api/admin/transactions/refund'],
        'transactions.dispute_decide' => ['method' => 'POST', 'path' => '/api/admin/transactions/disputes/decide'],
        'ledger.adjust'          => ['method' => 'POST', 'path' => '/api/admin/ledger/adjust'],
        'treasury.rebalance'     => ['method' => 'POST', 'path' => '/api/admin/treasury/rebalance'],
        'settlements.decide'     => ['method' => 'POST', 'path' => '/api/admin/settlements/decide'],
        'recon.resolve'          => ['method' => 'POST', 'path' => '/api/admin/reconciliation/resolve'],
        'recon.save_fx'          => ['method' => 'POST', 'path' => '/api/admin/reconciliation/fx'],
        'providers.toggle'       => ['method' => 'POST', 'path' => '/api/admin/providers/status'],
        'incidents.update'       => ['method' => 'POST', 'path' => '/api/admin/incidents/update'],
        'routing.save'           => ['method' => 'POST', 'path' => '/api/admin/routing'],
        'modules.toggle'         => ['method' => 'POST', 'path' => '/api/admin/modules/toggle'],
        'markets.toggle'         => ['method' => 'POST', 'path' => '/api/admin/markets/toggle'],
        'settings.save'          => ['method' => 'POST', 'path' => '/api/admin/settings'],
        'cms.save'               => ['method' => 'POST', 'path' => '/api/admin/cms'],
        'popup.save'             => ['method' => 'POST', 'path' => '/api/admin/site-popup'],
        'editorial.save'         => ['method' => 'POST', 'path' => '/api/admin/editorial'],
        'marketing.save'         => ['method' => 'POST', 'path' => '/api/admin/marketing'],
        'rihana.save'            => ['method' => 'POST', 'path' => '/api/admin/rihana'],
        'rihana.simulate'        => ['method' => 'POST', 'path' => '/api/admin/rihana/simulate'],
        'risk.decide'            => ['method' => 'POST', 'path' => '/api/admin/risk/decide'],
        'reports.generate'       => ['method' => 'POST', 'path' => '/api/admin/reports/generate'],
        'notifications.mark_read'=> ['method' => 'POST', 'path' => '/api/admin/notifications/read'],
        'notifications.mark_all' => ['method' => 'POST', 'path' => '/api/admin/notifications/read-all'],
        // Shared Security
        'security.update_2fa'      => ['method' => 'POST', 'path' => '/api/admin/security/2fa'],
        'security.send_otp'        => ['method' => 'POST', 'path' => '/api/admin/security/otp'],
        'security.reset_password'  => ['method' => 'POST', 'path' => '/api/admin/security/password'],
        'security.reset_pin'       => ['method' => 'POST', 'path' => '/api/admin/security/pin'],
        'security.toggle_alerts'   => ['method' => 'POST', 'path' => '/api/admin/security/alerts'],
        'security.revoke_device'   => ['method' => 'POST', 'path' => '/api/admin/security/devices/revoke'],
        'security.signout_session' => ['method' => 'POST', 'path' => '/api/admin/security/sessions/signout'],
        'security.signout_others'  => ['method' => 'POST', 'path' => '/api/admin/security/sessions/signout-others'],
    ],
];

if (!function_exists('nv_adm_api_fetch')) {
    function nv_adm_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvAdmApi;
        $base = rtrim((string) ($nvAdmApi['server_base'] ?? ''), '/');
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

if (!function_exists('nv_adm_fmt')) {
    function nv_adm_fmt(float $usdAmount, string $currency = 'USD'): string
    {
        $map = [
            'USD' => ['$', 1.0, 2],
            'NGN' => ['₦', 1520.0, 0],
            'GBP' => ['£', 0.79, 2],
            'EUR' => ['€', 0.92, 2],
            'KES' => ['KSh ', 129.0, 0],
            'GHS' => ['GH₵', 15.4, 2],
            'ZAR' => ['R', 18.2, 2],
            'CAD' => ['CA$', 1.38, 2],
        ];
        $c = strtoupper(trim($currency));
        [$sym, $rate, $dec] = $map[$c] ?? $map['USD'];
        $neg = $usdAmount < 0 ? '-' : '';
        return $neg . $sym . number_format(abs($usdAmount) * $rate, $dec);
    }
}

if (!function_exists('nv_adm_flag_svg')) {
    function nv_adm_flag_svg(string $k): string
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
        } elseif ($k === 'ng') {
            $o .= '<rect width="72" height="72" fill="#fff"/><rect width="24" height="72" fill="#0a9a46"/><rect x="48" width="24" height="72" fill="#0a9a46"/>';
        } elseif ($k === 'gb') {
            $o .= '<rect width="72" height="72" fill="#1f3a8a"/><path d="M0 0L72 72M72 0L0 72" stroke="#fff" stroke-width="13"/><path d="M0 0L72 72M72 0L0 72" stroke="#d8283a" stroke-width="4.5"/><path d="M36 0V72M0 36H72" stroke="#fff" stroke-width="20"/><path d="M36 0V72M0 36H72" stroke="#d8283a" stroke-width="11"/>';
        } elseif ($k === 'gh') {
            $o .= '<rect width="72" height="24" fill="#ce1126"/><rect y="24" width="72" height="24" fill="#fcd116"/><rect y="48" width="72" height="24" fill="#006b3f"/><polygon points="' . $star(36, 36.5, 9.8) . '" fill="#111111"/>';
        } elseif ($k === 'ke') {
            $o .= '<rect width="72" height="21" fill="#111111"/><rect y="21" width="72" height="4" fill="#fff"/><rect y="25" width="72" height="22" fill="#bb0000"/><rect y="47" width="72" height="4" fill="#fff"/><rect y="51" width="72" height="21" fill="#006600"/><ellipse cx="36" cy="36" rx="9" ry="16" fill="#bb0000" stroke="#111" stroke-width="2"/>';
        } elseif ($k === 'za') {
            $o .= '<rect width="72" height="36" fill="#e03c31"/><rect y="36" width="72" height="36" fill="#001489"/><path d="M0 0L36 36L0 72" fill="#111111"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#fff" stroke-width="10" fill="none"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#007749" stroke-width="6" fill="none"/>';
        } elseif ($k === 'eu') {
            $o .= '<rect width="72" height="72" fill="#1c3a9f"/>';
            for ($i = 0; $i < 12; $i++) {
                $a = $i * M_PI / 6;
                $o .= '<polygon points="' . $star(36 + 20 * cos($a), 36 + 20 * sin($a), 3.3) . '" fill="#ffd400"/>';
            }
        } elseif ($k === 'ca') {
            $o .= '<rect width="72" height="72" fill="#fff"/><rect width="18" height="72" fill="#d8283a"/><rect x="54" width="18" height="72" fill="#d8283a"/><path d="M36 18l3 9 8-3-4 8 7 3-8 4 2 6h-5v9h-6v-9h-5l2-6-8-4 7-3-4-8 8 3z" fill="#d8283a"/>';
        } elseif ($k === 'ae') {
            $o .= '<rect width="72" height="24" fill="#00732f"/><rect y="24" width="72" height="24" fill="#fff"/><rect y="48" width="72" height="24" fill="#111111"/><rect width="20" height="72" fill="#ff0000"/>';
        } else {
            $o .= '<rect width="72" height="72" fill="#2b5bff"/><text x="36" y="43" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' . strtoupper(substr($k, 0, 2)) . '</text>';
        }
        return $o . '</svg>';
    }
}

// 7-Role Admin RBAC Registry
$nvAdmRoles = [
    'super_admin' => ['label' => 'Super administrator', 'can_manage_users' => true,  'can_approve_kyc' => true,  'can_manage_catalogue' => true,  'can_manage_finance' => true,  'can_manage_providers' => true,  'can_toggle_modules' => true,  'can_manage_cms' => true,  'can_manage_rihana' => true,  'can_manage_risk' => true,  'can_manage_staff' => true],
    'finance'     => ['label' => 'Finance manager',     'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_catalogue' => false, 'can_manage_finance' => true,  'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_rihana' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
    'operations'  => ['label' => 'Operations agent',    'can_manage_users' => true,  'can_approve_kyc' => false, 'can_manage_catalogue' => true,  'can_manage_finance' => false, 'can_manage_providers' => true,  'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_rihana' => true,  'can_manage_risk' => false, 'can_manage_staff' => false],
    'support'     => ['label' => 'Support agent',       'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_catalogue' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_rihana' => true,  'can_manage_risk' => false, 'can_manage_staff' => false],
    'compliance'  => ['label' => 'Compliance officer',  'can_manage_users' => true,  'can_approve_kyc' => true,  'can_manage_catalogue' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_rihana' => false, 'can_manage_risk' => true,  'can_manage_staff' => false],
    'content'     => ['label' => 'Content editor',      'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_catalogue' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => true,  'can_manage_rihana' => true,  'can_manage_risk' => false, 'can_manage_staff' => false],
    'read_only'   => ['label' => 'Read only',           'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_catalogue' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_rihana' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
];

$nvAdmActiveRoleKey = 'super_admin';
if (trim((string) ($nvAdmApi['endpoint_base'] ?? '')) === '') {
    $__arc = strtolower(trim((string) ($_COOKIE['nv_admin_role'] ?? '')));
    if (isset($nvAdmRoles[$__arc])) {
        $nvAdmActiveRoleKey = $__arc;
    }
}
$nvAdmRole = $nvAdmRoles[$nvAdmActiveRoleKey];

$nvAdmProfile = [
    'name'        => 'Grace Mwangi',
    'email'       => 'grace.mwangi@nesvra.example',
    'phone'       => '+254 700 555 010',
    'role_key'    => $nvAdmActiveRoleKey,
    'role_label'  => $nvAdmRole['label'],
    'permissions' => $nvAdmRole,
];

// Executive Overview Metrics & Series
$nvAdmExecutive = [
    'kpis' => [
        'gtv_usd'          => 1284520.00,
        'gtv_delta'        => '+11.2%',
        'revenue_usd'      => 68240.00,
        'revenue_delta'    => '+9.8%',
        'profit_usd'       => 31480.00,
        'profit_delta'     => '+7.1%',
        'liabilities_usd'  => 412300.00,
        'fulfilment_pct'   => 98.4,
        'pending_orders'   => 126,
        'unknown_orders'   => 7,
        'refunds_usd'      => 2140.00,
        'refunds_delta'    => '-3.0%',
    ],
    'monthly' => [
        ['month' => 'Jun', 'gtv' => 812000,  'revenue' => 42100, 'cost' => 21000, 'profit' => 19100],
        ['month' => 'Jul', 'gtv' => 905000,  'revenue' => 46800, 'cost' => 23100, 'profit' => 21500],
        ['month' => 'Aug', 'gtv' => 968000,  'revenue' => 50200, 'cost' => 24900, 'profit' => 22800],
        ['month' => 'Sep', 'gtv' => 1041000, 'revenue' => 55400, 'cost' => 27100, 'profit' => 25300],
        ['month' => 'Oct', 'gtv' => 1155000, 'revenue' => 61900, 'cost' => 30200, 'profit' => 28600],
        ['month' => 'Nov', 'gtv' => 1284520, 'revenue' => 68240, 'cost' => 33100, 'profit' => 31480],
    ],
    'divisions' => [
        ['name' => 'Gift cards',     'share' => 34, 'tone' => 'orange'],
        ['name' => 'Airtime & data', 'share' => 28, 'tone' => 'emerald'],
        ['name' => 'eSIM',           'share' => 12, 'tone' => 'blue'],
        ['name' => 'Gaming',         'share' => 11, 'tone' => 'violet'],
        ['name' => 'Digital',        'share' => 9,  'tone' => 'sky'],
        ['name' => 'Bills',          'share' => 6,  'tone' => 'amber'],
    ],
    'top_countries' => [
        ['code' => 'NG', 'name' => 'Nigeria',        'share' => 31],
        ['code' => 'GH', 'name' => 'Ghana',          'share' => 14],
        ['code' => 'KE', 'name' => 'Kenya',          'share' => 12],
        ['code' => 'GB', 'name' => 'United Kingdom', 'share' => 10],
        ['code' => 'US', 'name' => 'United States',  'share' => 9],
    ],
];

// Platform Health, Queues, Backups, Environment
$nvAdmHealth = [
    'services' => [
        ['name' => 'Core Partner API (/v1)',  'status' => 'Operational', 'uptime' => '99.98%', 'latency_ms' => 118],
        ['name' => 'Wallet & Ledger Engine',  'status' => 'Operational', 'uptime' => '100.0%', 'latency_ms' => 42],
        ['name' => 'Fulfilment Dispatcher',   'status' => 'Degraded',    'uptime' => '99.41%', 'latency_ms' => 620],
        ['name' => 'Webhook Delivery Queue',  'status' => 'Operational', 'uptime' => '99.92%', 'latency_ms' => 185],
        ['name' => 'Rihana AI Gateway',       'status' => 'Operational', 'uptime' => '99.95%', 'latency_ms' => 410],
        ['name' => 'Primary Postgres Cluster','status' => 'Operational', 'uptime' => '100.0%', 'latency_ms' => 14],
    ],
    'queues' => [
        ['id' => 'Q-FUL', 'name' => 'fulfilment.dispatch', 'depth' => 14, 'failed' => 2, 'workers' => 8, 'status' => 'Active'],
        ['id' => 'Q-WHK', 'name' => 'webhooks.outbound',   'depth' => 3,  'failed' => 0, 'workers' => 4, 'status' => 'Active'],
        ['id' => 'Q-REC', 'name' => 'scheduled.recharges', 'depth' => 28, 'failed' => 0, 'workers' => 2, 'status' => 'Scheduled'],
        ['id' => 'Q-STL', 'name' => 'finance.settlements', 'depth' => 1,  'failed' => 0, 'workers' => 2, 'status' => 'Active'],
    ],
    'backups' => [
        ['id' => 'BKP-20261228', 'type' => 'Full encrypted', 'size' => '18.4 GB', 'retention' => '90 days', 'time_utc' => '2026-12-28T03:00:00Z', 'status' => 'Verified'],
        ['id' => 'BKP-20261227', 'type' => 'Full encrypted', 'size' => '18.2 GB', 'retention' => '90 days', 'time_utc' => '2026-12-27T03:00:00Z', 'status' => 'Verified'],
        ['id' => 'BKP-20261226', 'type' => 'Incremental WAL','size' => '2.1 GB',  'retention' => '30 days', 'time_utc' => '2026-12-26T15:00:00Z', 'status' => 'Verified'],
    ],
    'environment' => [
        'version'     => 'NESVRA Platform v2.14.0',
        'php_runtime' => 'PHP 8.2+ (Strict Types)',
        'environment' => 'Production Control Plane',
        'region'      => 'eu-west-1 (Primary) / af-south-1 (DR)',
        'deploy_sha'  => '5225af2',
    ],
];

// Accounts & Access Datasets (Phase 2)
$nvAdmUsers = [
    ['id' => 'USR-1042', 'name' => 'Ada Okafor',    'email' => 'ada.okafor@example.com',    'country' => 'NG', 'kyc' => 'Verified L1', 'wallet_usd' => 248.50,  'orders' => 18, 'status' => 'Active'],
    ['id' => 'USR-1041', 'name' => 'Nadia Bello',   'email' => 'nadia.bello@example.com',   'country' => 'GH', 'kyc' => 'Verified L2', 'wallet_usd' => 612.00,  'orders' => 31, 'status' => 'Active'],
    ['id' => 'USR-1040', 'name' => 'Daniel Kimani', 'email' => 'd.kimani@example.com',      'country' => 'KE', 'kyc' => 'Pending',     'wallet_usd' => 45.00,   'orders' => 4,  'status' => 'Active'],
    ['id' => 'USR-1039', 'name' => 'Samir Patel',   'email' => 's.patel@example.com',       'country' => 'GB', 'kyc' => 'Verified L1', 'wallet_usd' => 190.20,  'orders' => 12, 'status' => 'Flagged'],
    ['id' => 'USR-1038', 'name' => 'Chidi Nwosu',   'email' => 'chidi.n@example.com',       'country' => 'NG', 'kyc' => 'Unverified',  'wallet_usd' => 0.00,    'orders' => 1,  'status' => 'Suspended'],
];

$nvAdmAgents = [
    ['id' => 'AGT-201', 'name' => 'Kofi Mensah',      'branch' => 'Ikeja Main',     'country' => 'NG', 'tier' => 'Gold',     'float_usd' => 4820.00, 'sub_agents' => 6, 'status' => 'Active'],
    ['id' => 'AGT-202', 'name' => 'Accra Express POS','branch' => 'Osu High St',    'country' => 'GH', 'tier' => 'Silver',   'float_usd' => 1950.00, 'sub_agents' => 2, 'status' => 'Pending'],
    ['id' => 'AGT-203', 'name' => 'Savannah TopUp',   'branch' => 'Nairobi CBD',    'country' => 'KE', 'tier' => 'Standard', 'float_usd' => 0.00,    'sub_agents' => 0, 'status' => 'Pending'],
];

$nvAdmMerchants = [
    ['id' => 'MRC-301', 'name' => 'Brightpath Retail', 'country' => 'GB', 'volume_usd' => 84200.00, 'api_access' => 'Production', 'balance_usd' => 12400.00, 'status' => 'Active'],
    ['id' => 'MRC-302', 'name' => 'Zuri Digital Hub',  'country' => 'KE', 'volume_usd' => 14800.00, 'api_access' => 'Sandbox',    'balance_usd' => 2100.00,  'status' => 'In review'],
    ['id' => 'MRC-303', 'name' => 'Apex Vouchers Ltd', 'country' => 'US', 'volume_usd' => 0.00,     'api_access' => 'None',       'balance_usd' => 0.00,     'status' => 'In review'],
];

$nvAdmCorporates = [
    ['id' => 'CRP-401', 'name' => 'Northstar Trading', 'country' => 'NG', 'departments' => 5, 'approvers' => 3, 'spend_usd' => 42800.00, 'wallet_usd' => 15400.00, 'status' => 'Active'],
    ['id' => 'CRP-402', 'name' => 'Crestline Bank',    'country' => 'GH', 'departments' => 8, 'approvers' => 4, 'spend_usd' => 61200.00, 'wallet_usd' => 28900.00, 'status' => 'Active'],
];

$nvAdmDevelopers = [
    ['id' => 'DEV-501', 'org' => 'Nimbus Labs',     'env' => 'Live requested', 'currency' => 'USD', 'requests_30d' => 18420, 'error_pct' => 0.8, 'status' => 'In review'],
    ['id' => 'DEV-502', 'org' => 'KwikPay Systems', 'env' => 'Live',           'currency' => 'NGN', 'requests_30d' => 94110, 'error_pct' => 0.3, 'status' => 'Approved'],
    ['id' => 'DEV-503', 'org' => 'Tenda Mobile',    'env' => 'Sandbox',        'currency' => 'KES', 'requests_30d' => 1120,  'error_pct' => 2.1, 'status' => 'Sandbox'],
];

$nvAdmPartners = [
    ['id' => 'TNT-010372', 'org' => 'Coral Media',   'track' => 'Affiliate + White-label', 'domain' => 'shop.coralmedia.com', 'gmv_usd' => 48620.00, 'wl_status' => 'In review', 'status' => 'Approved'],
    ['id' => 'TNT-010408', 'org' => 'Orbit Travel',  'track' => 'Reseller partner',        'domain' => 'gifts.orbittravel.io','gmv_usd' => 22190.00, 'wl_status' => 'Approved',  'status' => 'Approved'],
];

$nvAdmKycQueue = [
    ['id' => 'KYC-801', 'entity' => 'Zuri Digital Hub',   'type' => 'Merchant KYB',   'country' => 'KE', 'docs' => 'Cert. of Inc., Director ID', 'risk' => 'Low',    'submitted' => '2026-12-27', 'status' => 'Pending'],
    ['id' => 'KYC-802', 'entity' => 'Nimbus Labs',        'type' => 'Developer Live', 'country' => 'US', 'docs' => 'EIN, Security Questionnaire','risk' => 'Low',    'submitted' => '2026-12-27', 'status' => 'Pending'],
    ['id' => 'KYC-803', 'entity' => 'Coral Media',        'type' => 'White-label KYB','country' => 'GH', 'docs' => 'DNS ownership, Reg. Cert.',  'risk' => 'Medium', 'submitted' => '2026-12-26', 'status' => 'More info needed'],
    ['id' => 'KYC-804', 'entity' => 'Daniel Kimani',      'type' => 'Customer L2',    'country' => 'KE', 'docs' => 'Passport, Utility Bill',     'risk' => 'Low',    'submitted' => '2026-12-26', 'status' => 'Pending'],
];

$nvAdmStaff = [
    ['id' => 'STF-01', 'name' => 'Grace Mwangi', 'email' => 'grace.mwangi@nesvra.example', 'role' => 'super_admin', 'mfa' => 'Enforced', 'last_seen' => 'Active now',  'status' => 'Active'],
    ['id' => 'STF-02', 'name' => 'Lina Brooks',  'email' => 'lina.brooks@nesvra.example',  'role' => 'finance',     'mfa' => 'Enforced', 'last_seen' => '14m ago',     'status' => 'Active'],
    ['id' => 'STF-03', 'name' => 'Omar Haddad',  'email' => 'omar.haddad@nesvra.example',  'role' => 'operations',  'mfa' => 'Enforced', 'last_seen' => 'Active now',  'status' => 'Active'],
    ['id' => 'STF-04', 'name' => 'Maya Osei',    'email' => 'maya.osei@nesvra.example',    'role' => 'compliance',  'mfa' => 'Enforced', 'last_seen' => '2h ago',      'status' => 'Active'],
    ['id' => 'STF-05', 'name' => 'Toby Grant',   'email' => 'toby.grant@nesvra.example',   'role' => 'content',     'mfa' => 'Enforced', 'last_seen' => 'Yesterday',   'status' => 'Active'],
];

// Global Brand Registry & Unified Master Catalogue hydrated from app/data/platform-api.php
$nvAdmBrands = [];
foreach (nv_data_brands() as $__bid => $__b) {
    $__dir  = (string) ($__b['logo_dir'] ?? 'none');
    $__file = (string) ($__b['logo_file'] ?? '');
    $__logoUrl = ($__dir !== 'none' && $__file !== '') ? ('../assets/images/' . $__dir . '/' . $__file) : '';
    $__cols = is_array($__b['colors'] ?? null) ? array_values($__b['colors']) : ['#061B52', '#2B5BFF'];
    $__c1 = (string) ($__cols[0] ?? '#061B52');
    $__c2 = (string) ($__cols[1] ?? $__c1);
    $__ctry = is_array($__b['countries'] ?? null) ? implode(', ', $__b['countries']) : 'GLOBAL';
    $nvAdmBrands[(string) $__bid] = [
        'id'            => (string) $__bid,
        'name'          => (string) ($__b['name'] ?? $__bid),
        'category'      => (string) ($__b['category'] ?? 'gift_card'),
        'logo_dir'      => $__dir,
        'logo_file'     => $__file,
        'logo_url'      => $__logoUrl,
        'colors'        => [$__c1, $__c2],
        'bg'            => (string) ($__b['bg'] ?? '#FFFFFF'),
        'mono'          => strtoupper((string) ($__b['mono'] ?? substr((string) ($__b['name'] ?? $__bid), 0, 2))),
        'countries'     => $__ctry,
        'product_count' => 0,
        'status'        => 'Active',
    ];
}

$__nvAdmBrandMeta = static function (string $brandId, string $fallbackName = '', string $fallbackColor = '#061B52', string $fallbackMono = '') use (&$nvAdmBrands): array {
    $bid = strtolower(trim($brandId));
    if ($bid !== '' && isset($nvAdmBrands[$bid])) {
        $nvAdmBrands[$bid]['product_count']++;
        $b = $nvAdmBrands[$bid];
        return [
            'brand_id'        => $b['id'],
            'brand_name'      => $b['name'],
            'color_primary'   => $b['colors'][0],
            'color_secondary' => $b['colors'][1],
            'bg'              => $b['bg'],
            'logo_url'        => $b['logo_url'],
            'mono'            => $b['mono'],
        ];
    }
    $mono = $fallbackMono !== '' ? strtoupper($fallbackMono) : strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $fallbackName ?: 'NV') ?: 'NV', 0, 2));
    return [
        'brand_id'        => $bid !== '' ? $bid : 'generic',
        'brand_name'      => $fallbackName !== '' ? $fallbackName : 'NESVRA',
        'color_primary'   => $fallbackColor,
        'color_secondary' => '#111827',
        'bg'              => $fallbackColor,
        'logo_url'        => '',
        'mono'            => $mono,
    ];
};

$__nvAdmDivMap = [
    'gift-cards'       => 'Gift cards',
    'gaming'           => 'Gaming',
    'digital-products' => 'Digital',
];

$nvAdmProducts = [];

// 1. Gift Cards, Gaming & Digital Products
foreach (nv_data_gift_cards() as $__gc) {
    $__bm = $__nvAdmBrandMeta((string) ($__gc['brand_id'] ?? ''), (string) ($__gc['name'] ?? ''));
    $__divRaw = (string) ($__gc['division'] ?? 'gift-cards');
    $__denoms = is_array($__gc['denominations'] ?? null) ? $__gc['denominations'] : [];
    $__spec = count($__denoms) > 1
        ? ('$' . min($__denoms) . ' - $' . max($__denoms))
        : (count($__denoms) === 1 ? ('$' . $__denoms[0]) : 'Variable');
    $__retail = (float) ($__gc['price_from'] ?? ($__denoms[0] ?? 10.0));
    $__margin = (float) ($__gc['margin_pct'] ?? 6.0);
    $__cost   = round($__retail * (1.0 - ($__margin / 100.0)), 2);
    $nvAdmProducts[] = array_merge($__bm, [
        'sku'            => (string) ($__gc['sku'] ?? 'GC-SKU'),
        'name'           => (string) ($__gc['name'] ?? 'Digital Product'),
        'division'       => $__nvAdmDivMap[$__divRaw] ?? 'Gift cards',
        'sub'            => (string) ($__gc['sub'] ?? ''),
        'source'         => (string) ($__gc['stock_mode'] ?? 'Instant API'),
        'cost_usd'       => $__cost,
        'retail_usd'     => $__retail,
        'margin_pct'     => $__margin,
        'min_margin_pct' => $__divRaw === 'digital-products' ? 8.0 : 4.0,
        'countries'      => strtoupper((string) ($__gc['region'] ?? 'GLOBAL')),
        'spec'           => $__spec,
        'stock_state'    => (string) ($__gc['stock_mode'] ?? 'In stock'),
        'status'         => 'Published',
    ]);
}

// 2. Travel eSIM Plans (Flag-first identity: destination country flag or region badge)
$__nvAdmEsimFlagMap = [
    'europe'        => 'eu',
    'middle-east'   => 'ae',
    'north-america' => 'us',
    'africa'        => 'af',
    'asia'          => 'as',
    'latin-america' => 'la',
    'global'        => 'gl',
];
foreach (nv_data_esim_plans() as $__es) {
    $__retail = (float) ($__es['price'] ?? 15.0);
    $__margin = 22.0;
    $__cost   = round($__retail * (1.0 - ($__margin / 100.0)), 2);
    $__gb     = (int) ($__es['data_gb'] ?? 0);
    $__days   = (int) ($__es['days'] ?? 30);
    $__fiveG  = !empty($__es['five_g']);
    $__hot    = !empty($__es['hotspot']);
    $__scope  = strtolower(trim((string) ($__es['scope'] ?? 'country')));
    $__target = strtoupper(trim((string) ($__es['target'] ?? 'GLOBAL')));
    $__targetLower = strtolower($__target);
    $__flagKey = $__scope === 'country' ? $__targetLower : ($__nvAdmEsimFlagMap[$__targetLower] ?? 'gl');
    $__dest   = (string) ($__es['destination'] ?? ($__es['name'] ?? 'Global'));
    $__nets   = is_array($__es['networks'] ?? null) ? implode(', ', $__es['networks']) : 'Partner networks';
    $__slug   = (string) ($__es['slug'] ?? 'esim');
    $nvAdmProducts[] = [
        'brand_id'         => 'esim_' . ($__scope === 'country' ? $__targetLower : str_replace('-', '_', $__targetLower)),
        'brand_name'       => $__dest,
        'color_primary'    => '#0B63CE',
        'color_secondary'  => '#0EA5E9',
        'bg'               => '#FFFFFF',
        'logo_url'         => '',
        'mono'             => strlen($__target) <= 3 ? $__target : 'ES',
        'is_esim'          => true,
        'esim_scope'       => $__scope,
        'esim_target'      => $__target,
        'esim_destination' => $__dest,
        'flag_svg'         => nv_adm_flag_svg($__flagKey),
        'data_gb'          => $__gb,
        'days'             => $__days,
        'five_g'           => $__fiveG,
        'hotspot'          => $__hot,
        'networks'         => $__nets,
        'sku'              => 'ES-' . strtoupper(substr(md5($__slug), 0, 6)),
        'name'             => (string) ($__es['name'] ?? 'Travel eSIM') . ' eSIM',
        'division'         => 'eSIM',
        'sub'              => ucfirst($__scope) . ' eSIM',
        'source'           => 'eSIM Go',
        'cost_usd'         => $__cost,
        'retail_usd'       => $__retail,
        'margin_pct'       => $__margin,
        'min_margin_pct'   => 15.0,
        'countries'        => $__target,
        'spec'             => ($__gb > 0 ? $__gb . ' GB' : 'Unlimited') . ' · ' . $__days . 'd' . ($__fiveG ? ' · 5G' : ''),
        'stock_state'      => 'API live',
        'status'           => 'Published',
    ];
}

// 3. Country-Keyed Telecom Operators (Airtime & Data)
foreach (nv_data_telecom_countries() as $__cc => $__cMeta) {
    $__cName = (string) ($__cMeta['name'] ?? $__cc);
    $__cur   = (string) ($__cMeta['currency'] ?? 'USD');
    foreach (($__cMeta['operators'] ?? []) as $__op) {
        $__opName = (string) ($__op['name'] ?? 'Operator');
        $__opId   = (string) ($__op['id'] ?? 'op');
        $__opCol  = (string) ($__op['color'] ?? '#061B52');
        $__bm     = $__nvAdmBrandMeta((string) ($__op['brand_id'] ?? $__opId), $__opName, $__opCol);
        $__plans  = is_array($__op['data_plans'] ?? null) ? $__op['data_plans'] : [];
        $__presetsUsd = is_array($__op['airtime']['presets_usd'] ?? null) ? $__op['airtime']['presets_usd'] : [];
        $__retail = (float) ($__presetsUsd[0] ?? 5.00);
        if ($__retail <= 0) {
            $__retail = 1.00;
        }
        $__margin = (float) ($__op['airtime']['commission_pct'] ?? 4.0);
        $__cost   = round($__retail * (1.0 - ($__margin / 100.0)), 2);
        $nvAdmProducts[] = array_merge($__bm, [
            'sku'            => 'TEL-' . strtoupper((string) $__cc) . '-' . strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $__opId) ?: 'OP'),
            'name'           => $__opName . ' (' . $__cName . ')',
            'division'       => 'Airtime & data',
            'sub'            => count($__plans) . ' data plans + airtime',
            'source'         => 'Reloadly / DT One',
            'cost_usd'       => $__cost,
            'retail_usd'     => $__retail,
            'margin_pct'     => $__margin,
            'min_margin_pct' => 2.5,
            'countries'      => strtoupper((string) $__cc),
            'spec'           => $__cur . ' · ' . count($__plans) . ' plans',
            'stock_state'    => 'API live',
            'status'         => 'Published',
        ]);
    }
}

// 4. Utility & Bill Providers
foreach (nv_data_bill_providers() as $__bp) {
    $__cc     = strtoupper((string) ($__bp['cc'] ?? 'NG'));
    $__slug   = (string) ($__bp['slug'] ?? 'biller');
    $__fee    = (float) ($__bp['fee_usd'] ?? 0.45);
    $__retail = 25.00;
    $__margin = max(1.5, round(($__fee / $__retail) * 100.0, 1));
    $__cost   = round($__retail * (1.0 - ($__margin / 100.0)), 2);
    $__bm     = $__nvAdmBrandMeta(
        (string) ($__bp['brand_id'] ?? $__slug),
        (string) ($__bp['name'] ?? 'Biller'),
        (string) ($__bp['color'] ?? '#061B52'),
        (string) ($__bp['mono'] ?? '')
    );
    $nvAdmProducts[] = array_merge($__bm, [
        'sku'            => 'BIL-' . $__cc . '-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $__slug) ?: 'BLR', 0, 6)),
        'name'           => (string) ($__bp['name'] ?? 'Utility Biller'),
        'division'       => 'Bills',
        'sub'            => ucfirst((string) ($__bp['cat'] ?? 'utility')),
        'source'         => 'VTpass / Direct',
        'cost_usd'       => $__cost,
        'retail_usd'     => $__retail,
        'margin_pct'     => $__margin,
        'min_margin_pct' => 2.0,
        'countries'      => $__cc,
        'spec'           => 'Fee ' . nv_adm_fmt($__fee),
        'stock_state'    => 'API live',
        'status'         => 'Published',
    ]);
}

$nvAdmInventory = [
    ['id' => 'VLT-901', 'sku' => 'GM-PSN-50', 'brand' => 'PlayStation $50', 'masked' => 'PSN4-****-****-1129', 'sample_clear_code' => 'PSN4-89KL-M2PQ-1129', 'cost_usd' => 46.50, 'batch_ref' => 'VBT-2026-12A', 'expires' => '2028-06-30', 'status' => 'Available', 'uploaded' => '2026-12-20'],
    ['id' => 'VLT-902', 'sku' => 'GC-AMZ-US', 'brand' => 'Amazon US $100',  'masked' => 'K7QM-****-****-8812', 'sample_clear_code' => 'K7QM-44TZ-X9RN-8812', 'cost_usd' => 94.00, 'batch_ref' => 'VBT-2026-12A', 'expires' => '2030-12-31', 'status' => 'Reserved',  'uploaded' => '2026-12-18'],
    ['id' => 'VLT-903', 'sku' => 'GC-AMZ-US', 'brand' => 'Amazon US $50',   'masked' => 'AMZ9-****-****-4401', 'sample_clear_code' => 'AMZ9-31BC-V6LW-4401', 'cost_usd' => 47.00, 'batch_ref' => 'VBT-2026-11C', 'expires' => '2030-12-31', 'status' => 'Available', 'uploaded' => '2026-12-15'],
    ['id' => 'VLT-904', 'sku' => 'GM-PSN-50', 'brand' => 'PlayStation $50', 'masked' => 'PSN7-****-****-5520', 'sample_clear_code' => 'PSN7-12DF-Q8YZ-5520', 'cost_usd' => 46.50, 'batch_ref' => 'VBT-2026-11C', 'expires' => '2028-06-30', 'status' => 'Redeemed',  'uploaded' => '2026-12-11'],
    ['id' => 'VLT-905', 'sku' => 'GC-APL-GB', 'brand' => 'Apple UK £50',    'masked' => 'XPL2-****-****-9043', 'sample_clear_code' => 'XPL2-77GH-W4KM-9043', 'cost_usd' => 59.80, 'batch_ref' => 'VBT-2026-10B', 'expires' => '2026-12-01', 'status' => 'Expired',   'uploaded' => '2025-12-01'],
];

// Promotions hydrated directly from app/data/promotions.php (shared with Customer dashboard)
$nvAdmPromotions = [];
foreach (nv_data_promotions() as $__pr) {
    $nvAdmPromotions[] = [
        'code'       => (string) ($__pr['code'] ?? ''),
        'type'       => (string) ($__pr['type_label'] ?? 'Percent off'),
        'value'      => (string) ($__pr['value'] ?? '0%'),
        'badge'      => (string) ($__pr['badge'] ?? ''),
        'min'        => (float) ($__pr['min'] ?? 0),
        'scope'      => (string) ($__pr['scope'] ?? 'Global'),
        'used'       => (int) ($__pr['used'] ?? 0),
        'limit'      => (int) ($__pr['limit'] ?? 100),
        'budget_usd' => (float) ($__pr['budget_usd'] ?? 0),
        'spent_usd'  => (float) ($__pr['spent_usd'] ?? 0),
        'title'      => (string) ($__pr['title'] ?? ''),
        'desc'       => (string) ($__pr['desc'] ?? ''),
        'terms'      => (string) ($__pr['terms'] ?? ''),
        'expires'    => (string) ($__pr['expires'] ?? ''),
        'status'     => (string) ($__pr['status'] ?? 'Active'),
    ];
}

// Orders, Transactions & Batches (Phase 3)
$nvAdmOrders = [
    ['id' => 'ORD-010294', 'channel' => 'API',       'account' => 'Nimbus Labs',       'account_href' => './?page=developers&id=DEV-501',  'service' => 'Airtime',    'amount_usd' => 3.30,   'provider' => 'Reloadly',       'provider_ref' => 'RLD-8839201', 'rail' => 'API Wallet',   'status' => 'Unknown',   'date_utc' => '2026-12-28T11:42:00Z'],
    ['id' => 'ORD-010293', 'channel' => 'Corporate', 'account' => 'Northstar Trading', 'account_href' => './?page=corporates&id=CRP-401',  'service' => 'Gift card',  'amount_usd' => 100.00, 'provider' => 'Internal Vault', 'provider_ref' => 'VLT-902',     'rail' => 'Corp Wallet',  'status' => 'Pending',   'date_utc' => '2026-12-28T11:36:00Z'],
    ['id' => 'ORD-010292', 'channel' => 'Customer',  'account' => 'Ada Okafor',        'account_href' => './?page=users&id=USR-1042',      'service' => 'eSIM',       'amount_usd' => 24.00,  'provider' => 'eSIM Go',        'provider_ref' => 'ESG-441029',  'rail' => 'Paystack',     'status' => 'Pending',   'date_utc' => '2026-12-28T11:29:00Z'],
    ['id' => 'ORD-010291', 'channel' => 'Merchant',  'account' => 'Brightpath Retail', 'account_href' => './?page=merchants&id=MRC-301',   'service' => 'Gaming',     'amount_usd' => 50.00,  'provider' => 'Tillo',          'provider_ref' => 'TLO-771204',  'rail' => 'Merchant Bal', 'status' => 'Failed',    'date_utc' => '2026-12-28T11:18:00Z'],
    ['id' => 'ORD-010290', 'channel' => 'Agent',     'account' => 'Kofi Mensah',       'account_href' => './?page=agents&id=AGT-201',      'service' => 'Bills',      'amount_usd' => 18.50,  'provider' => 'VTpass',         'provider_ref' => 'VTP-229103',  'rail' => 'Agent Float',  'status' => 'Pending',   'date_utc' => '2026-12-28T11:10:00Z'],
    ['id' => 'ORD-010289', 'channel' => 'Customer',  'account' => 'Nadia Bello',       'account_href' => './?page=users&id=USR-1041',      'service' => 'Mobile data','amount_usd' => 11.20,  'provider' => 'DT One',         'provider_ref' => 'DTO-550192',  'rail' => 'USD Wallet',   'status' => 'Completed', 'date_utc' => '2026-12-28T11:02:00Z'],
    ['id' => 'ORD-010288', 'channel' => 'Partner',   'account' => 'Coral Media',       'account_href' => './?page=partners&id=TNT-010372', 'service' => 'Gift card',  'amount_usd' => 100.00, 'provider' => 'Tillo',          'provider_ref' => 'TLO-771190',  'rail' => 'Stripe Card',  'status' => 'Completed', 'date_utc' => '2026-12-28T10:44:00Z'],
];

$nvAdmTransactions = [
    ['id' => 'TXN-904821', 'order_id' => 'ORD-010294', 'account' => 'Nimbus Labs',       'type' => 'Payment', 'rail' => 'API Wallet', 'amount_usd' => 3.30,   'status' => 'Unknown',   'reason' => 'Upstream Reloadly timeout; verify before refund', 'dispute_due' => '',           'date_utc' => '2026-12-28T11:42:00Z'],
    ['id' => 'TXN-904819', 'order_id' => 'ORD-010292', 'account' => 'Ada Okafor',        'type' => 'Payment', 'rail' => 'Paystack',   'amount_usd' => 24.00,  'status' => 'Pending',   'reason' => 'eSIM QR activation webhook pending',              'dispute_due' => '',           'date_utc' => '2026-12-28T11:29:00Z'],
    ['id' => 'TXN-904818', 'order_id' => 'ORD-010291', 'account' => 'Brightpath Retail', 'type' => 'Refund',  'rail' => 'Merchant',   'amount_usd' => 50.00,  'status' => 'Failed',    'reason' => 'Supplier out of stock; awaiting refund sign-off', 'dispute_due' => '',           'date_utc' => '2026-12-28T11:18:00Z'],
    ['id' => 'TXN-904810', 'order_id' => 'ORD-010283', 'account' => 'Daniel Kimani',     'type' => 'Refund',  'rail' => 'Stripe',     'amount_usd' => 28.00,  'status' => 'Reversed',  'reason' => 'Duplicate debit auto-reversed to source card',    'dispute_due' => '',           'date_utc' => '2026-12-28T09:12:00Z'],
    ['id' => 'DSP-7011',   'order_id' => 'ORD-010142', 'account' => 'Samir Patel',       'type' => 'Dispute', 'rail' => 'Stripe',     'amount_usd' => 145.00, 'status' => 'Disputed',  'reason' => 'Cardholder claims unrecognised voucher purchase', 'dispute_due' => '2027-01-03', 'date_utc' => '2026-12-26T14:20:00Z'],
    ['id' => 'DSP-7008',   'order_id' => 'ORD-010098', 'account' => 'Chidi Nwosu',       'type' => 'Dispute', 'rail' => 'Paystack',   'amount_usd' => 60.00,  'status' => 'Disputed',  'reason' => 'Item not received chargeback (pre-arbitration)',  'dispute_due' => '2027-01-06', 'date_utc' => '2026-12-25T08:40:00Z'],
];

$nvAdmBatches = [
    'batches' => [
        ['id' => 'BAT-2091', 'account' => 'Brightpath Retail', 'channel' => 'Merchant',  'rows' => 10, 'ok' => 8,  'failed' => 2, 'total_usd' => 820.00,  'status' => 'Partial',   'created_utc' => '2026-12-28T11:15:00Z'],
        ['id' => 'BAT-2089', 'account' => 'Northstar Trading', 'channel' => 'Corporate', 'rows' => 42, 'ok' => 42, 'failed' => 0, 'total_usd' => 4200.00, 'status' => 'Completed', 'created_utc' => '2026-12-28T09:40:00Z'],
        ['id' => 'BAT-2085', 'account' => 'Kofi Mensah',       'channel' => 'Agent',     'rows' => 25, 'ok' => 23, 'failed' => 2, 'total_usd' => 310.00,  'status' => 'Partial',   'created_utc' => '2026-12-27T16:22:00Z'],
    ],
    'travel' => [
        ['id' => 'TRV-410', 'pnr' => 'NV8K2Q', 'account' => 'Orbit Travel',      'itinerary' => 'LOS -> LHR (Return)',     'traveller' => 'T. Adeyemi',  'amount_usd' => 940.00, 'status' => 'Confirmed', 'date' => '2027-01-12'],
        ['id' => 'TRV-409', 'pnr' => 'NV4M9P', 'account' => 'Northstar Trading', 'itinerary' => 'NBO -> DXB (Hotel + Flt)','traveller' => 'J. Wanjiku',  'amount_usd' => 1280.00,'status' => 'Pending',   'date' => '2027-01-08'],
        ['id' => 'TRV-406', 'pnr' => 'NV2B7X', 'account' => 'Ada Okafor',        'itinerary' => 'ACC -> CDG (One-way)',    'traveller' => 'A. Okafor',   'amount_usd' => 520.00, 'status' => 'Cancelled', 'date' => '2026-12-29'],
    ],
    'esim' => [
        ['id' => 'ESM-882', 'order_id' => 'ORD-010292', 'account' => 'Ada Okafor',   'region' => 'Europe 10 GB (30d)', 'iccid' => '89014103211118510720', 'provider' => 'eSIM Go', 'state' => 'QR pending',  'case_href' => '../ops/index.php?page=inbox&case=SUP-880'],
        ['id' => 'ESM-881', 'order_id' => 'ORD-010275', 'account' => 'Nadia Bello',  'region' => 'UK 5 GB (14d)',      'iccid' => '89014103211118510699', 'provider' => 'Airalo',  'state' => 'Activated',   'case_href' => ''],
        ['id' => 'ESM-878', 'order_id' => 'ORD-010241', 'account' => 'Samir Patel',  'region' => 'Global 20 GB (30d)', 'iccid' => '89014103211118510514', 'provider' => 'eSIM Go', 'state' => 'Install err', 'case_href' => '../ops/index.php?page=fulfilment'],
    ],
];

// Finance, Ledger, Treasury, Settlements & Reconciliation (Phase 3)
$nvAdmFinance = [
    'summary' => [
        'gtv_usd'                  => 1284520.00,
        'revenue_usd'              => 68240.00,
        'cost_usd'                 => 36760.00,
        'profit_usd'               => 31480.00,
        'wallet_liabilities_usd'   => 412300.00,
        'provider_prepayments_usd' => 186400.00,
        'settlements_due_usd'      => 58210.00,
        'safeguarding_ratio_pct'   => 104.8,
    ],
    'pnl_by_division' => [
        ['division' => 'Gift cards',     'gtv_usd' => 436736.80, 'cost_usd' => 410532.59, 'margin_usd' => 26204.21, 'margin_pct' => 6.0],
        ['division' => 'Airtime & data', 'gtv_usd' => 359665.60, 'cost_usd' => 343480.65, 'margin_usd' => 16184.95, 'margin_pct' => 4.5],
        ['division' => 'eSIM',           'gtv_usd' => 154142.40, 'cost_usd' => 141811.01, 'margin_usd' => 12331.39, 'margin_pct' => 8.0],
        ['division' => 'Gaming',         'gtv_usd' => 141297.20, 'cost_usd' => 134232.34, 'margin_usd' => 7064.86,  'margin_pct' => 5.0],
        ['division' => 'Digital',        'gtv_usd' => 115606.80, 'cost_usd' => 111444.96, 'margin_usd' => 4161.84,  'margin_pct' => 3.6],
        ['division' => 'Bills',          'gtv_usd' => 77071.20,  'cost_usd' => 74778.45,  'margin_usd' => 2292.75,  'margin_pct' => 3.0],
    ],
    'wallets' => [
        ['account_id' => 'USR-1042',   'entity' => 'Ada Okafor',        'type' => 'Customer',  'currency' => 'USD', 'available_usd' => 248.50,   'reserved_usd' => 12.00,   'dossier_href' => './?page=users&id=USR-1042'],
        ['account_id' => 'AGT-201',    'entity' => 'Kofi Mensah',       'type' => 'Agent',     'currency' => 'USD', 'available_usd' => 4820.00,  'reserved_usd' => 180.00,  'dossier_href' => './?page=agents&id=AGT-201'],
        ['account_id' => 'MRC-301',    'entity' => 'Brightpath Retail', 'type' => 'Merchant',  'currency' => 'USD', 'available_usd' => 12400.00, 'reserved_usd' => 480.00,  'dossier_href' => './?page=merchants&id=MRC-301'],
        ['account_id' => 'CRP-401',    'entity' => 'Northstar Trading', 'type' => 'Corporate', 'currency' => 'USD', 'available_usd' => 15400.00, 'reserved_usd' => 1250.00, 'dossier_href' => './?page=corporates&id=CRP-401'],
        ['account_id' => 'DEV-502',    'entity' => 'KwikPay Systems',   'type' => 'Developer', 'currency' => 'NGN', 'available_usd' => 3850.00,  'reserved_usd' => 210.00,  'dossier_href' => './?page=developers&id=DEV-502'],
        ['account_id' => 'TNT-010372', 'entity' => 'Coral Media',       'type' => 'Partner',   'currency' => 'USD', 'available_usd' => 2190.40,  'reserved_usd' => 640.00,  'dossier_href' => './?page=partners&id=TNT-010372'],
    ],
    'controls' => [
        ['name' => 'General ledger trial balance',     'detail' => 'Total debits equal total credits ($0.00 variance).', 'status' => 'Pass'],
        ['name' => 'Customer funds safeguarding ratio','detail' => 'Safeguarded + ring-fenced cash covers 104.8% of liabilities.', 'status' => 'Pass'],
        ['name' => 'Orphaned wallet holds > 24h',      'detail' => '2 reserved holds awaiting Reloadly/eSIM Go outcome check.', 'status' => 'Watch'],
        ['name' => '4-eyes settlement enforcement',    'detail' => '100% of payouts above $0 require maker + checker sign-off.', 'status' => 'Pass'],
    ],
];

$nvAdmLedger = [
    'accounts' => [
        ['code' => '1010', 'name' => 'Operating Bank (USD)',     'type' => 'Asset',     'balance_usd' => 742000.00],
        ['code' => '1020', 'name' => 'Provider Prepayments',     'type' => 'Asset',     'balance_usd' => 186400.00],
        ['code' => '1030', 'name' => 'Safeguarding Bank Account','type' => 'Asset',     'balance_usd' => 432100.00],
        ['code' => '2010', 'name' => 'Customer Wallet Liability','type' => 'Liability', 'balance_usd' => 412300.00],
        ['code' => '2020', 'name' => 'Merchant Settlements Due', 'type' => 'Liability', 'balance_usd' => 58210.00],
        ['code' => '4010', 'name' => 'Platform Margin Revenue',  'type' => 'Revenue',   'balance_usd' => 68240.00],
        ['code' => '5010', 'name' => 'Fulfilment Cost of Goods', 'type' => 'Expense',   'balance_usd' => 36760.00],
    ],
    'journals' => [
        ['id' => 'JRN-4410', 'memo' => 'Brightpath settlement accrual', 'debit_acct' => '2020', 'credit_acct' => '1010', 'debit_usd' => 6420.00, 'credit_usd' => 6420.00, 'balanced' => true, 'maker' => 'Lina Brooks', 'status' => 'Posted', 'date' => '2026-12-28'],
        ['id' => 'JRN-4409', 'memo' => 'Reloadly prepayment top-up',    'debit_acct' => '1020', 'credit_acct' => '1010', 'debit_usd' => 8900.00, 'credit_usd' => 8900.00, 'balanced' => true, 'maker' => 'Grace Mwangi','status' => 'Posted', 'date' => '2026-12-27'],
        ['id' => 'JRN-4411', 'memo' => 'Pending customer goodwill adj.', 'debit_acct' => '5010', 'credit_acct' => '2010', 'debit_usd' => 24.00,   'credit_usd' => 24.00,   'balanced' => true, 'maker' => 'Lina Brooks', 'status' => 'Awaiting 4-eyes', 'date' => '2026-12-28'],
    ],
];

$nvAdmTreasury = [
    'positions' => [
        ['name' => 'Operating bank account',     'amount_usd' => 742000.00, 'tone' => 'blue'],
        ['name' => 'Provider prepayments',       'amount_usd' => 186400.00, 'tone' => 'violet'],
        ['name' => 'Customer funds safeguarding','amount_usd' => 432100.00, 'tone' => 'emerald'],
    ],
    'currencies' => [
        ['code' => 'USD', 'flag' => 'us', 'available' => 420000, 'committed' => 120000],
        ['code' => 'NGN', 'flag' => 'ng', 'available' => 210000, 'committed' => 90000],
        ['code' => 'GHS', 'flag' => 'gh', 'available' => 52000,  'committed' => 12000],
        ['code' => 'KES', 'flag' => 'ke', 'available' => 41000,  'committed' => 9000],
        ['code' => 'EUR', 'flag' => 'eu', 'available' => 61000,  'committed' => 15000],
        ['code' => 'GBP', 'flag' => 'gb', 'available' => 44000,  'committed' => 8000],
    ],
];

$nvAdmSettlements = [
    ['id' => 'SET-882', 'category' => 'settlement', 'type' => 'Merchant settlement', 'entity' => 'Brightpath Retail', 'currency' => 'USD', 'amount_usd' => 6420.00, 'bank_ref' => 'BRK-UK-8821', 'maker' => 'Lina Brooks',  'created_at' => '2026-12-28T09:10:00Z', 'status' => 'Awaiting approval'],
    ['id' => 'PAY-910', 'category' => 'payout',     'type' => 'Agent payout',        'entity' => 'Kofi Mensah',       'currency' => 'USD', 'amount_usd' => 1280.00, 'bank_ref' => 'GTB-NG-4420', 'maker' => 'System Queue', 'created_at' => '2026-12-28T08:45:00Z', 'status' => 'Under review'],
    ['id' => 'SET-881', 'category' => 'topup',      'type' => 'Provider top-up',     'entity' => 'Reloadly',          'currency' => 'USD', 'amount_usd' => 8900.00, 'bank_ref' => 'RLD-WIRE-91', 'maker' => 'Grace Mwangi', 'created_at' => '2026-12-27T17:20:00Z', 'status' => 'Awaiting approval'],
    ['id' => 'DEP-441', 'category' => 'deposit',    'type' => 'Corporate deposit',   'entity' => 'Northstar Trading', 'currency' => 'USD', 'amount_usd' => 15000.00,'bank_ref' => 'WIRE-NST-44', 'maker' => 'Bank Feed',    'created_at' => '2026-12-27T14:00:00Z', 'status' => 'Approved'],
    ['id' => 'WDL-308', 'category' => 'withdrawal', 'type' => 'Partner withdrawal',  'entity' => 'Coral Media',       'currency' => 'USD', 'amount_usd' => 808.20,  'bank_ref' => 'ECO-GH-1102', 'maker' => 'System Queue', 'created_at' => '2026-12-28T07:30:00Z', 'status' => 'Awaiting approval'],
    ['id' => 'COM-512', 'category' => 'commission', 'type' => 'Affiliate commission','entity' => 'Orbit Travel',      'currency' => 'USD', 'amount_usd' => 450.00,  'bank_ref' => 'INT-COM-512', 'maker' => 'Commission Job','created_at' => '2026-12-26T22:00:00Z','status' => 'Under review'],
];

$nvAdmRecon = [
    'items' => [
        ['id' => 'REC-101', 'source' => 'Paystack',    'ref' => 'PSK-9928401', 'expected_usd' => 24.00,  'actual_usd' => 22.20,  'variance_usd' => -1.80, 'date' => '2026-12-28', 'status' => 'Unmatched'],
        ['id' => 'PRS-201', 'source' => 'Reloadly',    'ref' => 'DEC-W4-RLD',  'expected_usd' => 4820.00,'actual_usd' => 4816.70,'variance_usd' => -3.30, 'date' => '2026-12-27', 'status' => 'Variance'],
        ['id' => 'REC-104', 'source' => 'Stripe',      'ref' => 'ch_3Q9xkL20', 'expected_usd' => 100.00, 'actual_usd' => 97.10,  'variance_usd' => -2.90, 'date' => '2026-12-27', 'status' => 'Unmatched'],
        ['id' => 'PRS-202', 'source' => 'eSIM Go',     'ref' => 'DEC-W4-ESG',  'expected_usd' => 1910.00,'actual_usd' => 1910.00,'variance_usd' => 0.00,  'date' => '2026-12-26', 'status' => 'Reconciled'],
    ],
    'fx' => [
        ['pair' => 'USD / NGN', 'mid' => '1520.00', 'spread_pct' => 0.8, 'spread' => '0.8%', 'updated' => '10m ago'],
        ['pair' => 'USD / GHS', 'mid' => '15.40',   'spread_pct' => 0.9, 'spread' => '0.9%', 'updated' => '10m ago'],
        ['pair' => 'USD / KES', 'mid' => '129.00',  'spread_pct' => 0.7, 'spread' => '0.7%', 'updated' => '10m ago'],
        ['pair' => 'USD / GBP', 'mid' => '0.79',    'spread_pct' => 0.4, 'spread' => '0.4%', 'updated' => '5m ago'],
        ['pair' => 'USD / EUR', 'mid' => '0.92',    'spread_pct' => 0.4, 'spread' => '0.4%', 'updated' => '5m ago'],
    ],
];

// Providers & Routing (Phase 4)
$nvAdmProviders = [
    'suppliers' => [
        ['name' => 'Reloadly',    'cat' => 'Airtime, Data & Gift cards', 'success' => 97.8, 'p95' => 1240, 'balance_usd' => 18420.00, 'status' => 'Degraded'],
        ['name' => 'eSIM Go',     'cat' => 'Travel eSIM',                'success' => 96.4, 'p95' => 1890, 'balance_usd' => 9150.00,  'status' => 'Degraded'],
        ['name' => 'DT One',      'cat' => 'Airtime & Data',             'success' => 99.1, 'p95' => 680,  'balance_usd' => 14200.00, 'status' => 'Healthy'],
        ['name' => 'Tillo',       'cat' => 'Gift cards & Gaming',        'success' => 99.4, 'p95' => 540,  'balance_usd' => 22600.00, 'status' => 'Healthy'],
        ['name' => 'Airalo',      'cat' => 'Travel eSIM',                'success' => 99.5, 'p95' => 810,  'balance_usd' => 6300.00,  'status' => 'Healthy'],
        ['name' => 'VTpass',      'cat' => 'Bills (NG)',                 'success' => 98.7, 'p95' => 1120, 'balance_usd' => 4650.00,  'status' => 'Healthy'],
    ],
    'gateways' => [
        ['name' => 'Stripe',      'regions' => 'US, GB, EU, CA', 'methods' => 'Cards, Apple Pay',       'status' => 'Active'],
        ['name' => 'Paystack',    'regions' => 'NG, GH, KE, ZA', 'methods' => 'Cards, Transfer, USSD',  'status' => 'Active'],
        ['name' => 'Flutterwave', 'regions' => 'Pan-African',    'methods' => 'Cards, Mobile money',    'status' => 'Standby'],
        ['name' => 'Adyen',       'regions' => 'Global Enterprise','methods' => 'Cards, Local APMs',    'status' => 'Candidate'],
    ],
];

$nvAdmIncidents = [
    ['id' => 'INC-402', 'provider' => 'Reloadly', 'severity' => 'Major', 'status' => 'Investigating', 'title' => 'Elevated timeout rate on MTN Nigeria route'],
    ['id' => 'INC-401', 'provider' => 'eSIM Go',  'severity' => 'Minor', 'status' => 'Monitoring',    'title' => 'Intermittent HTTP 504 on Europe regional QR'],
    ['id' => 'INC-399', 'provider' => 'Tillo',    'severity' => 'Minor', 'status' => 'Resolved',      'title' => 'Brief PlayStation UK denomination restock lag'],
];

$nvAdmRouting = [
    ['id' => 'RT-01', 'service' => 'Airtime (NG)',        'primary' => 'Reloadly', 'secondary' => 'DT One',   'standby' => 'DingConnect',    'version' => 'v14', 'options' => ['Reloadly', 'DT One', 'DingConnect', 'None']],
    ['id' => 'RT-02', 'service' => 'Gift cards (Global)', 'primary' => 'Tillo',    'secondary' => 'Reloadly', 'standby' => 'Internal Vault', 'version' => 'v11', 'options' => ['Tillo', 'Reloadly', 'Internal Vault', 'None']],
    ['id' => 'RT-03', 'service' => 'eSIM (Global)',       'primary' => 'eSIM Go',  'secondary' => 'Airalo',   'standby' => 'None',           'version' => 'v6',  'options' => ['eSIM Go', 'Airalo', 'None']],
    ['id' => 'RT-04', 'service' => 'Bills (NG)',          'primary' => 'VTpass',   'secondary' => 'None',     'standby' => 'None',           'version' => 'v5',  'options' => ['VTpass', 'None']],
];

// Central 28 Platform Modules hydrated directly from app/data/modules.php
$__coreModsPath = dirname(__DIR__, 2) . '/data/modules.php';
$__rawMods = is_file($__coreModsPath) ? (array) require $__coreModsPath : [];
$nvAdmModules = [];
foreach ($__rawMods as $mk => $mv) {
    $nvAdmModules[] = [
        'key'       => (string) $mk,
        'name'      => (string) ($mv[0] ?? $mk),
        'group'     => (string) ($mv[1] ?? 'Platform'),
        'enabled'   => !empty($mv[2]),
        'countries' => $mv[7] === '*' ? 'All' : (is_array($mv[7]) && count($mv[7]) ? implode(', ', $mv[7]) : 'Licensed only'),
        'provider'  => (string) ($mv[8] ?? 'Internal'),
        'status'    => (string) ($mv[9] ?? 'Enabled'),
        'note'      => (string) ($mv[11] ?? ''),
        'regulated' => !empty($mv[12]),
    ];
}

// Markets, Currencies, Languages & Licensing hydrated from app/data/telecom.php & app/data/geo-currencies.php
$__nvGeoCurPath = dirname(__DIR__, 2) . '/data/geo-currencies.php';
$__nvGeoCurReg  = is_file($__nvGeoCurPath) ? (array) require $__nvGeoCurPath : [];
$__nvAdmLicMap  = [
    'NG' => 'Partner rail',
    'GH' => 'Pending review',
    'KE' => 'Partner rail',
    'ZA' => 'Pending review',
    'GB' => 'Not required',
    'US' => 'State review',
];
$__nvAdmCountries = [];
$__nvAdmCurCodes  = ['USD', 'NGN', 'GHS', 'KES', 'ZAR', 'GBP', 'EUR', 'CAD'];
foreach (nv_data_telecom_countries() as $__tcc => $__tmeta) {
    $__cc = strtoupper((string) $__tcc);
    $__cur = strtoupper((string) ($__tmeta['currency'] ?? 'USD'));
    if (!in_array($__cur, $__nvAdmCurCodes, true)) {
        $__nvAdmCurCodes[] = $__cur;
    }
    $__nvAdmCountries[] = [
        'code'           => $__cc,
        'name'           => (string) ($__tmeta['name'] ?? $__cc),
        'currency'       => $__cur,
        'dial'           => (string) ($__tmeta['dial'] ?? ''),
        'operators_count'=> is_array($__tmeta['operators'] ?? null) ? count($__tmeta['operators']) : 0,
        'wallet_licence' => $__nvAdmLicMap[$__cc] ?? 'Partner rail',
        'enabled'        => true,
    ];
}
usort($__nvAdmCountries, static fn(array $a, array $b): int => strcmp($a['name'], $b['name']));

$__nvAdmSettReady = ['USD', 'NGN', 'GHS', 'KES', 'GBP', 'EUR'];
$__nvAdmCurrencies = [];
foreach ($__nvAdmCurCodes as $__ccode) {
    $__meta = $__nvGeoCurReg[$__ccode] ?? null;
    if (!is_array($__meta)) {
        continue;
    }
    $__nvAdmCurrencies[] = [
        'code'             => $__ccode,
        'name'             => (string) ($__meta['name'] ?? $__ccode),
        'symbol'           => (string) ($__meta['symbol'] ?? $__ccode),
        'decimals'         => (int) ($__meta['decimals'] ?? 2),
        'settlement_ready' => in_array($__ccode, $__nvAdmSettReady, true),
        'status'           => in_array($__ccode, $__nvAdmSettReady, true) ? 'Active' : ($__ccode === 'ZAR' ? 'Review' : 'Active'),
    ];
}

$nvAdmMarkets = [
    'countries'  => $__nvAdmCountries,
    'currencies' => $__nvAdmCurrencies,
    'languages'  => [
        ['code' => 'en', 'name' => 'English',   'coverage' => 100, 'status' => 'Live'],
        ['code' => 'fr', 'name' => 'French',    'coverage' => 94,  'status' => 'Live'],
        ['code' => 'es', 'name' => 'Spanish',   'coverage' => 86,  'status' => 'Review'],
        ['code' => 'pt', 'name' => 'Portuguese','coverage' => 72,  'status' => 'Draft'],
    ],
];

$__nvPwaCfg = nv_data_pwa_config();
$nvAdmSettings = [
    'site_name'                => 'NESVRA Global',
    'default_currency'         => 'USD',
    'default_lang'             => 'en',
    'primary_color'            => '#061B52',
    'accent_color'             => '#FF8A00',
    'guest_checkout'           => true,
    'staff_2fa'                => true,
    'session_minutes'          => 30,
    'pwa_enabled'              => !empty($__nvPwaCfg['pwa_enabled']),
    'download_section_enabled' => !empty($__nvPwaCfg['download_section_enabled']),
    'download_eyebrow'         => (string) ($__nvPwaCfg['download_eyebrow'] ?? 'Mobile App'),
    'download_title'           => (string) ($__nvPwaCfg['download_title'] ?? 'Download the NESVRA app'),
    'download_subtitle'        => (string) ($__nvPwaCfg['download_subtitle'] ?? ''),
    'ios_url'                  => (string) ($__nvPwaCfg['ios_url'] ?? 'https://apps.apple.com/app/nesvra'),
    'android_url'              => (string) ($__nvPwaCfg['android_url'] ?? 'https://play.google.com/store/apps/details?id=com.nesvra.global'),
    'maintenance_on'           => false,
    'maintenance_msg'          => 'We are making improvements and will be back shortly.',
    'email_provider'           => 'Amazon SES',
    'sms_provider'             => 'Termii',
];

// CMS, Editorial & Marketing hydrated from real on-ground sources
$__nvAdmRealBanners = nv_data_banners();
$nvAdmCms = [
    'pages'        => nv_site_public_pages(),
    'sections'     => nv_site_homepage_sections(),
    'banners'      => $__nvAdmRealBanners,
    'announcement' => (string) ($__nvAdmRealBanners[0]['text'] ?? ''),
];

$nvAdmSitePopups = [];
foreach (nv_data_site_popups() as $__spRow) {
    $nvAdmSitePopups[] = array_merge($__spRow, [
        'admin_image_url' => '../' . ltrim((string) ($__spRow['image_url'] ?? ''), '/'),
    ]);
}
$nvAdmSitePopup = $nvAdmSitePopups[0] ?? array_merge(nv_data_site_popup(), [
    'admin_image_url' => '../assets/images/banners/site-popup-default.svg',
]);

$nvAdmEditorial = [];
$__bi = 1;
foreach (nv_blog_all(true) as $__slug => $__art) {
    $__img = (string) ($__art['image'] ?? 'assets/img/media/happy-customer.webp');
    $nvAdmEditorial[] = [
        'id'              => 'ART-' . str_pad((string) $__bi++, 3, '0', STR_PAD_LEFT),
        'slug'            => (string) $__slug,
        'type'            => 'Blog',
        'category'        => (string) ($__art['category'] ?? 'Guide'),
        'read'            => (int) ($__art['read_mins'] ?? 5),
        'title'           => (string) ($__art['title'] ?? $__slug),
        'author'          => (string) ($__art['author'] ?? 'NESVRA Editorial Team'),
        'status'          => (string) ($__art['status'] ?? 'Published'),
        'date'            => (string) ($__art['date_iso'] ?? '2026-11-01'),
        'image'           => $__img,
        'admin_image_url' => '../' . ltrim($__img, '/'),
        'excerpt'         => (string) ($__art['excerpt'] ?? ''),
        'seo_title'       => (string) ($__art['seo_title'] ?? ''),
        'meta'            => (string) ($__art['meta'] ?? ''),
        'body'            => (string) ($__art['body'] ?? ''),
    ];
}
$__nvPressPath = dirname(__DIR__, 2) . '/../core/data/content-press.php';
if (is_file($__nvPressPath)) {
    $__nvPressData = (array) require $__nvPressPath;
    $__pi = 1;
    foreach ($__nvPressData as $__slug => $__pr) {
        $nvAdmEditorial[] = [
            'id'       => 'PRS-' . str_pad((string) $__pi++, 3, '0', STR_PAD_LEFT),
            'slug'     => (string) $__slug,
            'type'     => 'Press release',
            'category' => (string) ($__pr['category'] ?? 'Company News'),
            'read'     => (int) ($__pr['read'] ?? 3),
            'title'    => (string) ($__pr['title'] ?? $__slug),
            'author'   => (string) ($__pr['author'] ?? 'NESVRA Communications'),
            'status'   => 'Published',
            'date'     => (string) ($__pr['date'] ?? '2026-11-01'),
        ];
    }
}
$nvAdmEditorial[] = ['id' => 'MED-088', 'slug' => 'techcabal-q4-roundup', 'type' => 'Media record', 'category' => 'Press coverage', 'read' => 0, 'title' => 'TechCabal Q4 Digital Commerce Roundup (verified)', 'author' => 'PR Team',   'status' => 'Verified', 'date' => '2026-12-12'];
$nvAdmEditorial[] = ['id' => 'JRN-014', 'slug' => 'amaka-eze',            'type' => 'PR contact',   'category' => 'Fintech beat',   'read' => 0, 'title' => 'Amaka Eze · Fintech & Payments Beat',             'author' => 'TechCabal', 'status' => 'Active',   'date' => '2026-12-05'];
$nvAdmEditorial[] = ['id' => 'JRN-015', 'slug' => 'david-kariuki',        'type' => 'PR contact',   'category' => 'East Africa',    'read' => 0, 'title' => 'David Kariuki · East Africa Tech Desk',           'author' => 'Techweez',  'status' => 'Active',   'date' => '2026-11-28'];

$nvAdmMarketing = [
    'seo_suffix'  => ' | NESVRA Global',
    'sitemaps'    => true,
    'llms_txt'    => false,
    'subscribers' => 14280,
    'redirects'   => [
        ['from' => '/giftcards', 'to' => '/gift-cards', 'code' => 301],
        ['from' => '/api-docs',  'to' => '/developers', 'code' => 301],
    ],
];

// Rihana AI Centre hydrated from core/data/content-knowledge.php
$__nvKbPath = dirname(__DIR__, 2) . '/../core/data/content-knowledge.php';
$__nvAdmKnowledge = [];
if (is_file($__nvKbPath)) {
    foreach ((array) require $__nvKbPath as $__kslug => $__kitem) {
        $__words = str_word_count(strip_tags((string) ($__kitem['body'] ?? '')));
        $__nvAdmKnowledge[] = [
            'slug'     => (string) $__kslug,
            'doc'      => (string) ($__kitem['title'] ?? $__kslug),
            'category' => (string) ($__kitem['category'] ?? 'Guide'),
            'chunks'   => max(4, (int) ceil($__words / 45)),
            'updated'  => (string) ($__kitem['date'] ?? '2026-11-01'),
        ];
    }
}
$nvAdmRihana = [
    'kpis' => ['convos_7d' => 1284, 'resolved_pct' => 71, 'handover_pct' => 18, 'helpful_pct' => 86],
    'persona' => 'Warm, precise fintech assistant. Never promises refunds before status checks.',
    'provider' => 'Google Gemini (Server-managed key)',
    'retention_days' => 180,
    'redact_pii' => true,
    'knowledge' => $__nvAdmKnowledge,
    'convos' => [
        ['id' => 'RHC-901', 'user' => 'Kofi Mensah',  'topic' => 'Data wallet debit', 'outcome' => 'Escalated', 'csat' => 'Pending'],
        ['id' => 'RHC-900', 'user' => 'Ada Okafor',   'topic' => 'eSIM QR missing',   'outcome' => 'Escalated', 'csat' => 'Pending'],
        ['id' => 'RHC-899', 'user' => 'Nadia Bello',  'topic' => 'Gift card choice',  'outcome' => 'Resolved',  'csat' => 'Helpful'],
        ['id' => 'RHC-898', 'user' => 'Daniel Kimani','topic' => 'eSIM install',      'outcome' => 'Resolved',  'csat' => 'Helpful'],
    ],
];

// Risk, Privacy, Audit & Reports (Phase 5)
$nvAdmRisk = [
    'alerts' => [
        ['id' => 'FRD-501', 'user' => 'Samir Patel', 'rule' => 'Velocity > 4 cards / 10m', 'score' => 82, 'status' => 'Investigating'],
        ['id' => 'FRD-500', 'user' => 'Chidi Nwosu', 'rule' => 'Geo mismatch (VPN + NG)',  'score' => 76, 'status' => 'Suspended'],
    ],
    'privacy' => [
        ['id' => 'PRV-201', 'user' => 'guest***@mail.example', 'type' => 'Data export (NDPR)', 'due' => '2027-01-04', 'status' => 'Open'],
        ['id' => 'PRV-200', 'user' => 'old***@mail.example',   'type' => 'Account deletion',   'due' => '2027-01-08', 'status' => 'Pending'],
    ],
];

$nvAdmAudit = [
    ['id' => 'AAD-904', 'actor' => 'Grace Mwangi', 'role' => 'Super administrator', 'action' => 'SETTLEMENT_APPROVE', 'target' => 'SET-880',   'reason' => 'Dual approval complete for November payout run', 'time_utc' => '2026-12-28T11:05:00Z'],
    ['id' => 'AAD-903', 'actor' => 'Maya Osei',    'role' => 'Compliance officer',  'action' => 'KYC_MORE_INFO',      'target' => 'KYC-803',   'reason' => 'Requested DNS verification screenshot',          'time_utc' => '2026-12-28T10:12:00Z'],
    ['id' => 'AAD-902', 'actor' => 'Omar Haddad',  'role' => 'Operations agent',    'action' => 'ROUTING_SAVED',      'target' => 'RT-01',     'reason' => 'Set DT One secondary during Reloadly lag',       'time_utc' => '2026-12-28T08:05:00Z'],
    ['id' => 'AAD-901', 'actor' => 'Grace Mwangi', 'role' => 'Super administrator', 'action' => 'MODULE_TOGGLE',      'target' => 'virtual_cards','reason' => 'Kept licence-gated pending issuing partner',    'time_utc' => '2026-12-27T17:40:00Z'],
];

$nvAdmReports = [
    ['id' => 'RPT-301', 'name' => 'Executive GTV & Revenue Pack', 'family' => 'Executive',  'period' => 'Dec 2026', 'rows' => 18420, 'status' => 'Ready'],
    ['id' => 'RPT-302', 'name' => 'General Ledger Trial Balance', 'family' => 'Finance',    'period' => 'Nov 2026', 'rows' => 9410,  'status' => 'Ready'],
    ['id' => 'RPT-303', 'name' => 'KYC & Compliance Audit Trail', 'family' => 'Compliance', 'period' => 'Q4 2026',  'rows' => 412,   'status' => 'Ready'],
];

$nvAdmNotifs = [
    ['id' => 'ANF-101', 'cat' => 'finance',    'tone' => 'blue',   'href' => './?page=settlements', 'title' => 'Dual sign-off pending on SET-882 ($6,420.00)', 'msg' => 'Lina Brooks submitted Brightpath Retail settlement.', 'ref' => 'SET-882', 'time' => '18m ago', 'unread' => true],
    ['id' => 'ANF-102', 'cat' => 'compliance', 'tone' => 'amber',  'href' => './?page=kyc',         'title' => '4 KYC / KYB reviews waiting in queue',          'msg' => 'Includes Zuri Digital Hub, Nimbus Labs Live API, and Coral Media.', 'ref' => 'KYC-801', 'time' => '45m ago', 'unread' => true],
    ['id' => 'ANF-103', 'cat' => 'providers',  'tone' => 'orange', 'href' => './?page=providers',   'title' => 'Reloadly & eSIM Go showing degraded latency',   'msg' => 'p95 above 1,200ms; failover routes stand ready.',   'ref' => 'INC-402', 'time' => '1h ago',  'unread' => true],
    ['id' => 'ANF-104', 'cat' => 'security',   'tone' => 'rose',   'href' => './?page=risk',        'title' => 'High velocity fraud alert FRD-501',             'msg' => 'Flagged account Samir Patel for review.',           'ref' => 'FRD-501', 'time' => '3h ago',  'unread' => false],
];

$nvAdmSecurity = [
    'totp_key'       => 'NSVR-ADMN-9910-GRAC',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit Super Admin PIN authorizes module kill-switches, financial adjustments, and role changes.',
    'devices'        => [
        ['id' => 'DEV-A01', 'name' => 'Chrome on macOS · Grace Admin', 'loc' => 'Nairobi, KE', 'seen' => 'Active now', 'current' => true],
    ],
    'sessions'       => [
        ['id' => 'SES-A01', 'user' => 'Grace Mwangi (' . $nvAdmRole['label'] . ')', 'role' => $nvAdmRole['label'], 'ip' => '197.232.10.42', 'seen' => 'Active now'],
    ],
    'api'            => [
        'endpoint_base' => $nvAdmApi['endpoint_base'],
        'csrf_header'   => $nvAdmApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvAdmApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvAdmApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvAdmApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvAdmApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvAdmApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvAdmApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvAdmApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvAdmApi['routes']['security.signout_others']['path'],
        ],
    ],
];

// Single SSR Getter Layer
foreach ([
    'profile'        => ['profile.get',        'nvAdmProfile'],
    'executive'      => ['executive.get',      'nvAdmExecutive'],
    'health'         => ['health.get',         'nvAdmHealth'],
    'users'          => ['users.list',         'nvAdmUsers'],
    'agents'         => ['agents.list',        'nvAdmAgents'],
    'merchants'      => ['merchants.list',     'nvAdmMerchants'],
    'corporates'     => ['corporates.list',    'nvAdmCorporates'],
    'developers'     => ['developers.list',    'nvAdmDevelopers'],
    'partners'       => ['partners.list',      'nvAdmPartners'],
    'kyc'            => ['kyc.list',           'nvAdmKycQueue'],
    'staff'          => ['staff.list',         'nvAdmStaff'],
    'brands'         => ['brands.list',        'nvAdmBrands'],
    'products'       => ['products.list',      'nvAdmProducts'],
    'inventory'      => ['inventory.list',     'nvAdmInventory'],
    'promotions'     => ['promotions.list',    'nvAdmPromotions'],
    'orders'         => ['orders.list',        'nvAdmOrders'],
    'transactions'   => ['transactions.list',  'nvAdmTransactions'],
    'batches'        => ['batches.list',       'nvAdmBatches'],
    'finance'        => ['finance.get',        'nvAdmFinance'],
    'ledger'         => ['ledger.list',        'nvAdmLedger'],
    'treasury'       => ['treasury.get',       'nvAdmTreasury'],
    'settlements'    => ['settlements.list',   'nvAdmSettlements'],
    'reconciliation' => ['recon.get',          'nvAdmRecon'],
    'providers'      => ['providers.list',     'nvAdmProviders'],
    'incidents'      => ['incidents.list',     'nvAdmIncidents'],
    'routing'        => ['routing.list',       'nvAdmRouting'],
    'modules'        => ['modules.list',       'nvAdmModules'],
    'markets'        => ['markets.get',        'nvAdmMarkets'],
    'settings'       => ['settings.get',       'nvAdmSettings'],
    'cms'            => ['cms.get',            'nvAdmCms'],
    'site_popup'     => ['popup.get',          'nvAdmSitePopup'],
    'site_popups'    => ['popup.get',          'nvAdmSitePopups'],
    'editorial'      => ['editorial.get',      'nvAdmEditorial'],
    'marketing'      => ['marketing.get',      'nvAdmMarketing'],
    'rihana'         => ['rihana.get',         'nvAdmRihana'],
    'risk'           => ['risk.get',           'nvAdmRisk'],
    'audit'          => ['audit.list',         'nvAdmAudit'],
    'reports'        => ['reports.list',       'nvAdmReports'],
    'security'       => ['security.get',       'nvAdmSecurity'],
    'notifications'  => ['notifications.list', 'nvAdmNotifs'],
] as $__fn => [$__rk, $__gv]) {
    $__full = 'nv_adm_get_' . $__fn;
    if (!function_exists($__full)) {
        eval("function {$__full}(): array { global \${$__gv}, \$nvAdmApi; return (array) nv_adm_api_fetch(\$nvAdmApi['routes']['{$__rk}']['path'], \${$__gv}); }");
    }
}

if (!function_exists('nv_adm_get_entity_dossier')) {
    /**
     * Hydrates a rich 360-degree dossier for any Customer, Agent, Merchant, Corporate, Developer, or Partner.
     * Routes live requests to GET /api/admin/dossier/{type}/{id} when server_base is configured.
     */
    function nv_adm_get_entity_dossier(string $type, string $id): ?array
    {
        $type = strtolower(trim($type));
        $id = strtoupper(trim($id));
        if ($id === '') {
            return null;
        }
        $sourceMap = [
            'users'      => nv_adm_get_users(),
            'agents'     => nv_adm_get_agents(),
            'merchants'  => nv_adm_get_merchants(),
            'corporates' => nv_adm_get_corporates(),
            'developers' => nv_adm_get_developers(),
            'partners'   => nv_adm_get_partners(),
        ];
        if (!isset($sourceMap[$type])) {
            return null;
        }
        $row = null;
        foreach ($sourceMap[$type] as $r) {
            if (strtoupper((string) ($r['id'] ?? '')) === $id) {
                $row = $r;
                break;
            }
        }
        if ($row === null) {
            return null;
        }

        $name = (string) ($row['name'] ?? ($row['org'] ?? $id));
        $country = strtoupper((string) ($row['country'] ?? 'US'));
        $status = (string) ($row['status'] ?? 'Active');
        $fallback = null;

        if ($type === 'users') {
            $wal = (float) ($row['wallet_usd'] ?? 0);
            $fallback = [
                'type' => 'users', 'page' => 'users', 'dir_label' => 'Customers', 'id' => $id,
                'name' => $name, 'subtitle' => (string) ($row['email'] ?? '') . ' · Individual customer account',
                'country' => $country, 'status' => $status, 'badge_secondary' => (string) ($row['kyc'] ?? 'Unverified'),
                'risk_score' => $status === 'Flagged' ? '68 / 100 (Elevated)' : ($status === 'Suspended' ? '84 / 100 (High)' : '14 / 100 (Low)'),
                'created_at' => '2026-03-14 UTC', 'last_active' => '12 mins ago · Chrome on Windows',
                'deep_tab_label' => 'Security & devices',
                'kpis' => [
                    ['label' => 'Available wallet', 'value' => nv_adm_fmt($wal), 'sub' => 'Primary USD balance'],
                    ['label' => 'Reserved / Held',  'value' => nv_adm_fmt(12.00), 'sub' => 'In-flight eSIM/airtime hold'],
                    ['label' => 'Monthly limit',    'value' => nv_adm_fmt(str_contains((string) $row['kyc'], 'L2') ? 10000 : 1000), 'sub' => (string) $row['kyc']],
                    ['label' => 'Completed orders', 'value' => number_format((int) ($row['orders'] ?? 0)), 'sub' => 'Lifetime across all divisions'],
                ],
                'wallets' => [
                    ['currency' => 'USD', 'available' => nv_adm_fmt($wal), 'reserved' => nv_adm_fmt(12.00), 'state' => 'Active'],
                    ['currency' => 'NGN', 'available' => nv_adm_fmt(56.18, 'NGN'), 'reserved' => nv_adm_fmt(0.00, 'NGN'), 'state' => 'Active'],
                    ['currency' => 'EUR', 'available' => nv_adm_fmt(34.89, 'EUR'), 'reserved' => nv_adm_fmt(0.00, 'EUR'), 'state' => 'Active'],
                ],
                'docs' => [
                    ['id' => 'DOC-U01', 'name' => 'National Passport / NIN Slip', 'category' => 'Identity proof', 'submitted' => '2026-12-10', 'status' => str_starts_with((string) $row['kyc'], 'Verified') ? 'Verified' : 'In review', 'note' => 'Name and DOB match profile record.'],
                    ['id' => 'DOC-U02', 'name' => 'Selfie Liveness Check',        'category' => 'Biometric check','submitted' => '2026-12-10', 'status' => str_starts_with((string) $row['kyc'], 'Verified') ? 'Verified' : 'In review', 'note' => '98.4% facial match confidence.'],
                    ['id' => 'DOC-U03', 'name' => 'Utility Bill (Lagos Address)', 'category' => 'Address (L2)',   'submitted' => '2026-12-26', 'status' => str_contains((string) $row['kyc'], 'L2') ? 'Verified' : 'In review', 'note' => 'Required to lift limit above $1,000/mo.'],
                ],
                'orders' => [
                    ['id' => 'ORD-010292', 'item' => 'Europe 10 GB eSIM (30d)', 'amount' => nv_adm_fmt(24.00), 'rail' => 'Paystack Card', 'status' => 'Pending',   'date' => '2026-12-28 11:29 UTC'],
                    ['id' => 'NV-84877',   'item' => 'Amazon Gift Card $50',    'amount' => nv_adm_fmt(50.00), 'rail' => 'USD Wallet',    'status' => 'Completed', 'date' => '2026-12-11 16:40 UTC'],
                    ['id' => 'NV-84711',   'item' => 'IKEDC Prepaid Meter',     'amount' => nv_adm_fmt(18.50), 'rail' => 'NGN Wallet',    'status' => 'Completed', 'date' => '2026-12-02 09:15 UTC'],
                    ['id' => 'NV-84650',   'item' => 'Steam Wallet $20',        'amount' => nv_adm_fmt(20.00), 'rail' => 'USD Wallet',    'status' => 'Refunded',  'date' => '2026-11-28 19:02 UTC'],
                ],
                'tickets' => [
                    ['id' => 'SUP-880', 'subject' => 'Paid for Europe 10 GB eSIM, QR code not received', 'channel' => 'Rihana handover', 'status' => 'Open', 'ops_href' => '../ops/index.php?page=inbox&case=SUP-880'],
                ],
                'domain_rows' => [
                    ['title' => 'Two-factor authentication (2FA)', 'meta' => 'Authenticator App (TOTP)', 'badge' => 'Enabled', 'tone' => 'is-good'],
                    ['title' => 'Transaction PIN',                 'meta' => 'Last rotated 42 days ago', 'badge' => 'Active',  'tone' => 'is-good'],
                    ['title' => 'Trusted Device: Chrome / Windows','meta' => 'IP 102.89.34.18 · Lagos, NG', 'badge' => 'Current', 'tone' => 'is-info'],
                    ['title' => 'Mobile App: iPhone 15',           'meta' => 'Last seen 3 hours ago', 'badge' => 'Active',  'tone' => 'is-good'],
                ],
                'actions' => [
                    ['key' => 'hold',    'label' => 'Hold wallet',       'route' => 'users.hold',          'tone' => 'ghost', 'next_status' => 'Wallet Held', 'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'signout', 'label' => 'Force sign-out',    'route' => 'users.force_signout', 'tone' => 'ghost', 'next_status' => '',            'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'adjust',  'label' => 'Request adj. (4-eyes)','route' => 'ledger.request_adjustment', 'tone' => 'ghost', 'next_status' => '',    'perm' => 'can_manage_finance', 'is_adj' => true],
                    ['key' => 'toggle',  'label' => $status === 'Suspended' ? 'Reactivate' : 'Suspend', 'route' => 'users.toggle_status', 'tone' => 'add', 'next_status' => $status === 'Suspended' ? 'Active' : 'Suspended', 'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        } elseif ($type === 'agents') {
            $flt = (float) ($row['float_usd'] ?? 0);
            $fallback = [
                'type' => 'agents', 'page' => 'agents', 'dir_label' => 'Agents', 'id' => $id,
                'name' => $name, 'subtitle' => (string) ($row['branch'] ?? '') . ' · Field Agent Network',
                'country' => $country, 'status' => $status, 'badge_secondary' => (string) ($row['tier'] ?? 'Standard') . ' tier',
                'risk_score' => '18 / 100 (Low)', 'created_at' => '2026-04-02 UTC', 'last_active' => '8 mins ago · Agent POS',
                'deep_tab_label' => 'Branches & sub-agents',
                'kpis' => [
                    ['label' => 'Available float', 'value' => nv_adm_fmt($flt), 'sub' => 'Ready for walk-in sales'],
                    ['label' => 'Reserved float',  'value' => nv_adm_fmt(180.00), 'sub' => 'Pending bill/data ack'],
                    ['label' => 'Sub-agents',      'value' => (string) ($row['sub_agents'] ?? 0), 'sub' => 'Linked child accounts'],
                    ['label' => 'Commission tier', 'value' => (string) ($row['tier'] ?? 'Standard'), 'sub' => '3.0% - 6.0% rate band'],
                ],
                'wallets' => [
                    ['currency' => 'USD', 'available' => nv_adm_fmt($flt), 'reserved' => nv_adm_fmt(180.00), 'state' => 'Active'],
                    ['currency' => 'NGN', 'available' => nv_adm_fmt(1150.00, 'NGN'), 'reserved' => nv_adm_fmt(0, 'NGN'), 'state' => 'Active'],
                ],
                'docs' => [
                    ['id' => 'DOC-A01', 'name' => 'Business Registration / Shop Lease', 'category' => 'KYB proof', 'submitted' => '2026-03-30', 'status' => $status === 'Active' ? 'Verified' : 'In review', 'note' => 'Verified physical outlet address.'],
                    ['id' => 'DOC-A02', 'name' => 'Guarantor & Owner ID',               'category' => 'Identity',  'submitted' => '2026-03-30', 'status' => $status === 'Active' ? 'Verified' : 'In review', 'note' => 'Matches bank payout name.'],
                ],
                'orders' => [
                    ['id' => 'ORD-010290', 'item' => 'IKEDC Prepaid Meter', 'amount' => nv_adm_fmt(18.50), 'rail' => 'Agent Float', 'status' => 'Pending',   'date' => '2026-12-28 11:10 UTC'],
                    ['id' => 'ORD-010284', 'item' => 'Airtel NG 20 GB',     'amount' => nv_adm_fmt(8.40),  'rail' => 'Agent Float', 'status' => 'Pending',   'date' => '2026-12-28 09:55 UTC'],
                    ['id' => 'BAT-2090',   'item' => 'Bulk Airtime (25 rows)','amount' => nv_adm_fmt(310.00),'rail' => 'Agent Float','status' => 'Partial',  'date' => '2026-12-28 09:30 UTC'],
                ],
                'tickets' => [
                    ['id' => 'SUP-882', 'subject' => 'Wallet debited for 20 GB Airtel data, bundle not received', 'channel' => 'Rihana handover', 'status' => 'Open', 'ops_href' => '../ops/index.php?page=inbox&case=SUP-882'],
                ],
                'domain_rows' => [
                    ['title' => 'Primary Branch: ' . ($row['branch'] ?? 'Main'), 'meta' => '3 tellers · Daily limit $2,500', 'badge' => 'Active', 'tone' => 'is-good'],
                    ['title' => 'Sub-agent: Lekki Hub POS', 'meta' => 'Float allocated: $600.00 · Active sales', 'badge' => 'Verified', 'tone' => 'is-good'],
                    ['title' => 'Sub-agent: Surulere Express', 'meta' => 'Float allocated: $320.00 · Active sales', 'badge' => 'Verified', 'tone' => 'is-good'],
                ],
                'actions' => [
                    ['key' => 'freeze', 'label' => 'Freeze float',        'route' => 'agents.freeze_float', 'tone' => 'ghost', 'next_status' => 'Float Frozen', 'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'adjust', 'label' => 'Float adj. (4-eyes)', 'route' => 'ledger.request_adjustment', 'tone' => 'ghost', 'next_status' => '', 'perm' => 'can_manage_finance', 'is_adj' => true],
                    ['key' => 'approve','label' => $status === 'Active' ? 'Suspend' : 'Approve agent', 'route' => 'agents.decide', 'tone' => 'add', 'next_status' => $status === 'Active' ? 'Suspended' : 'Active', 'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        } elseif ($type === 'merchants') {
            $bal = (float) ($row['balance_usd'] ?? 0);
            $vol = (float) ($row['volume_usd'] ?? 0);
            $fallback = [
                'type' => 'merchants', 'page' => 'merchants', 'dir_label' => 'Merchants', 'id' => $id,
                'name' => $name, 'subtitle' => 'Merchant Business · API Access: ' . ($row['api_access'] ?? 'Sandbox'),
                'country' => $country, 'status' => $status, 'badge_secondary' => (string) ($row['api_access'] ?? 'None') . ' API',
                'risk_score' => '21 / 100 (Low)', 'created_at' => '2026-02-11 UTC', 'last_active' => '3 mins ago · Merchant API',
                'deep_tab_label' => 'API apps & webhooks',
                'kpis' => [
                    ['label' => '30d Volume',         'value' => nv_adm_fmt($vol), 'sub' => 'Gross wholesale & API orders'],
                    ['label' => 'Available balance',  'value' => nv_adm_fmt($bal), 'sub' => 'Eligible for payout/orders'],
                    ['label' => 'Pending settlement', 'value' => nv_adm_fmt(6420.00), 'sub' => 'SET-882 awaiting 4-eyes'],
                    ['label' => 'API access tier',    'value' => (string) ($row['api_access'] ?? 'None'), 'sub' => '600 req/min rate limit'],
                ],
                'wallets' => [
                    ['currency' => 'USD', 'available' => nv_adm_fmt($bal), 'reserved' => nv_adm_fmt(480.00), 'state' => 'Active'],
                    ['currency' => 'GBP', 'available' => nv_adm_fmt(3120.00, 'GBP'), 'reserved' => nv_adm_fmt(0, 'GBP'), 'state' => 'Active'],
                ],
                'docs' => [
                    ['id' => 'DOC-M01', 'name' => 'Certificate of Incorporation', 'category' => 'KYB legal', 'submitted' => '2026-02-09', 'status' => $status === 'Active' ? 'Verified' : 'In review', 'note' => 'Verified corporate registry.'],
                    ['id' => 'DOC-M02', 'name' => 'UBO Declaration (>25% owners)','category' => 'AML / UBO', 'submitted' => '2026-02-09', 'status' => $status === 'Active' ? 'Verified' : 'In review', 'note' => '2 directors cleared sanctions screen.'],
                    ['id' => 'DOC-M03', 'name' => 'Bank Settlement Confirmation', 'category' => 'Treasury',  'submitted' => '2026-02-10', 'status' => 'Verified', 'note' => 'Barclays UK Business ****8821.'],
                ],
                'orders' => [
                    ['id' => 'ORD-010291', 'item' => 'PlayStation Store $50', 'amount' => nv_adm_fmt(50.00), 'rail' => 'Merchant API', 'status' => 'Failed',  'date' => '2026-12-28 11:18 UTC'],
                    ['id' => 'BAT-2091',   'item' => 'Bulk Gift Cards (10 rows)','amount' => nv_adm_fmt(820.00),'rail' => 'Portal Bulk','status' => 'Partial', 'date' => '2026-12-28 11:15 UTC'],
                ],
                'tickets' => [
                    ['id' => 'SUP-879', 'subject' => 'Refund status for PlayStation batch', 'channel' => 'Web portal', 'status' => 'Escalated', 'ops_href' => '../ops/index.php?page=inbox&case=SUP-879'],
                ],
                'domain_rows' => [
                    ['title' => 'Production App: Checkout Live', 'meta' => 'Key pk_live_***4a9 · Scopes: orders, catalogue, balance', 'badge' => (string) ($row['api_access'] ?? 'Sandbox'), 'tone' => 'is-good'],
                    ['title' => 'Webhook: https://api.' . strtolower(str_replace(' ', '', $name)) . '.example/hooks', 'meta' => 'Delivery rate 99.4% · HMAC SHA-256 signed', 'badge' => 'Active', 'tone' => 'is-good'],
                    ['title' => 'IP Allowlist', 'meta' => '34.241.10.22, 34.241.10.23', 'badge' => 'Enforced', 'tone' => 'is-info'],
                ],
                'actions' => [
                    ['key' => 'hold',    'label' => 'Hold settlements', 'route' => 'merchants.hold_settlement', 'tone' => 'ghost', 'next_status' => 'Settlement Hold', 'perm' => 'can_manage_finance', 'is_adj' => false],
                    ['key' => 'adjust',  'label' => 'Ledger adj. (4-eyes)','route' => 'ledger.request_adjustment','tone' => 'ghost', 'next_status' => '', 'perm' => 'can_manage_finance', 'is_adj' => true],
                    ['key' => 'approve', 'label' => $status === 'Active' ? 'Suspend' : 'Approve live', 'route' => 'merchants.decide', 'tone' => 'add', 'next_status' => $status === 'Active' ? 'Suspended' : 'Active', 'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        } elseif ($type === 'corporates') {
            $wal = (float) ($row['wallet_usd'] ?? 0);
            $spd = (float) ($row['spend_usd'] ?? 0);
            $fallback = [
                'type' => 'corporates', 'page' => 'corporates', 'dir_label' => 'Corporate accounts', 'id' => $id,
                'name' => $name, 'subtitle' => 'Enterprise Corporate Workspace · ' . ($row['departments'] ?? 0) . ' departments',
                'country' => $country, 'status' => $status, 'badge_secondary' => ($row['approvers'] ?? 0) . ' approvers',
                'risk_score' => '11 / 100 (Low)', 'created_at' => '2026-01-20 UTC', 'last_active' => '18 mins ago · Corporate Portal',
                'deep_tab_label' => 'Departments & budgets',
                'kpis' => [
                    ['label' => 'Corporate wallet', 'value' => nv_adm_fmt($wal), 'sub' => 'Pre-funded reward balance'],
                    ['label' => 'Total spend',      'value' => nv_adm_fmt($spd), 'sub' => 'Lifetime rewards & bulk'],
                    ['label' => 'Departments',      'value' => (string) ($row['departments'] ?? 0), 'sub' => 'Budget cost centres'],
                    ['label' => 'Approval rule',    'value' => 'Over $500', 'sub' => ($row['approvers'] ?? 0) . ' designated approvers'],
                ],
                'wallets' => [
                    ['currency' => 'USD', 'available' => nv_adm_fmt($wal), 'reserved' => nv_adm_fmt(1250.00), 'state' => 'Active'],
                ],
                'docs' => [
                    ['id' => 'DOC-C01', 'name' => 'Corporate Incorporation & Tax ID', 'category' => 'KYB legal', 'submitted' => '2026-01-18', 'status' => 'Verified', 'note' => 'Annual billing verified.'],
                    ['id' => 'DOC-C02', 'name' => 'Board Resolution (Signatories)',   'category' => 'Governance','submitted' => '2026-01-19', 'status' => 'Verified', 'note' => '3 approvers authorized.'],
                ],
                'orders' => [
                    ['id' => 'ORD-010293', 'item' => 'Amazon US $100 (Vault)', 'amount' => nv_adm_fmt(100.00), 'rail' => 'Corporate Wallet', 'status' => 'Pending',   'date' => '2026-12-28 11:36 UTC'],
                    ['id' => 'BAT-2089',   'item' => 'Employee Rewards (42 staff)','amount' => nv_adm_fmt(4200.00),'rail' => 'Corporate Wallet','status' => 'Completed', 'date' => '2026-12-27 16:40 UTC'],
                ],
                'tickets' => [],
                'domain_rows' => [
                    ['title' => 'Sales Department',       'meta' => 'Monthly budget: $15,000 · Used: $9,420', 'badge' => '63% used', 'tone' => 'is-good'],
                    ['title' => 'Engineering Department', 'meta' => 'Monthly budget: $10,000 · Used: $4,180', 'badge' => '42% used', 'tone' => 'is-good'],
                    ['title' => 'People & Culture',       'meta' => 'Monthly budget: $8,000 · Used: $6,900',  'badge' => '86% used', 'tone' => 'is-warn'],
                ],
                'actions' => [
                    ['key' => 'adjust', 'label' => 'Wallet adj. (4-eyes)', 'route' => 'ledger.request_adjustment', 'tone' => 'ghost', 'next_status' => '', 'perm' => 'can_manage_finance', 'is_adj' => true],
                    ['key' => 'freeze', 'label' => $status === 'Active' ? 'Freeze spend' : 'Reactivate', 'route' => 'corporates.update', 'tone' => 'add', 'next_status' => $status === 'Active' ? 'Frozen' : 'Active', 'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        } elseif ($type === 'developers') {
            $fallback = [
                'type' => 'developers', 'page' => 'developers', 'dir_label' => 'Developers & API', 'id' => $id,
                'name' => $name, 'subtitle' => 'External Developer API · Settlement: ' . ($row['currency'] ?? 'USD'),
                'country' => 'US', 'status' => $status, 'badge_secondary' => (string) ($row['env'] ?? 'Sandbox'),
                'risk_score' => '16 / 100 (Low)', 'created_at' => '2026-10-05 UTC', 'last_active' => '2 mins ago · /v1 API',
                'deep_tab_label' => 'Apps, keys & webhooks',
                'kpis' => [
                    ['label' => '30d API requests', 'value' => number_format((int) ($row['requests_30d'] ?? 0)), 'sub' => 'Across sandbox & live'],
                    ['label' => 'Error rate',       'value' => ($row['error_pct'] ?? 0) . '%', 'sub' => '4xx/5xx ratio'],
                    ['label' => 'Settlement ccy',   'value' => (string) ($row['currency'] ?? 'USD'), 'sub' => 'Locked single billing currency'],
                    ['label' => 'Environment',      'value' => (string) ($row['env'] ?? 'Sandbox'), 'sub' => 'Go-live compliance tracked'],
                ],
                'wallets' => [
                    ['currency' => (string) ($row['currency'] ?? 'USD'), 'available' => nv_adm_fmt(2450.00, (string) ($row['currency'] ?? 'USD')), 'reserved' => nv_adm_fmt(0, (string) ($row['currency'] ?? 'USD')), 'state' => 'Active'],
                ],
                'docs' => [
                    ['id' => 'DOC-D01', 'name' => 'Business Registration / EIN',  'category' => 'Compliance', 'submitted' => '2026-12-27', 'status' => $status === 'Approved' ? 'Verified' : 'In review', 'note' => 'Required prior to live keys.'],
                    ['id' => 'DOC-D02', 'name' => 'Webhook Signature Proof',      'category' => 'Technical',  'submitted' => '2026-12-27', 'status' => 'Verified', 'note' => 'HMAC verification passed in sandbox.'],
                ],
                'orders' => [
                    ['id' => 'ORD-010294', 'item' => 'MTN Nigeria Airtime', 'amount' => nv_adm_fmt(3.30), 'rail' => 'API Live Key', 'status' => 'Unknown', 'date' => '2026-12-28 11:42 UTC'],
                ],
                'tickets' => [
                    ['id' => 'SUP-881', 'subject' => 'MTN airtime delayed after timeout', 'channel' => 'Rihana handover', 'status' => 'Open', 'ops_href' => '../ops/index.php?page=inbox&case=SUP-881'],
                ],
                'domain_rows' => [
                    ['title' => 'Sandbox Key: sk_test_***8b2', 'meta' => 'Scopes: catalogue, recharge, webhooks', 'badge' => 'Active', 'tone' => 'is-good'],
                    ['title' => 'Webhook: https://hooks.' . strtolower(str_replace(' ', '', $name)) . '.dev/nesvra', 'meta' => 'Last HTTP 200 · 142ms avg', 'badge' => 'Healthy', 'tone' => 'is-good'],
                    ['title' => 'Plan Subscription', 'meta' => 'Growth Tier ($49/mo) · Starts after live approval', 'badge' => 'Sandbox free', 'tone' => 'is-info'],
                ],
                'actions' => [
                    ['key' => 'throttle', 'label' => 'Throttle limit',  'route' => 'developers.throttle', 'tone' => 'ghost', 'next_status' => 'Throttled', 'perm' => 'can_manage_providers', 'is_adj' => false],
                    ['key' => 'revoke',   'label' => 'Revoke live',     'route' => 'developers.decide',   'tone' => 'ghost', 'next_status' => 'Revoked',   'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'approve',  'label' => 'Approve live keys','route' => 'developers.decide',  'tone' => 'add',   'next_status' => 'Approved',  'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        } else { // partners
            $gmv = (float) ($row['gmv_usd'] ?? 0);
            $fallback = [
                'type' => 'partners', 'page' => 'partners', 'dir_label' => 'Partners & tenants', 'id' => $id,
                'name' => $name, 'subtitle' => (string) ($row['track'] ?? 'Partner') . ' · ' . ($row['domain'] ?? ''),
                'country' => 'GH', 'status' => (string) ($row['wl_status'] ?? $status), 'badge_secondary' => (string) ($row['track'] ?? 'Partner'),
                'risk_score' => '15 / 100 (Low)', 'created_at' => '2026-10-02 UTC', 'last_active' => '18 mins ago · Partner Portal',
                'deep_tab_label' => 'Domain, DNS & markets',
                'kpis' => [
                    ['label' => 'Storefront GMV', 'value' => nv_adm_fmt($gmv), 'sub' => 'Across 7 approved markets'],
                    ['label' => 'Affiliate earned','value' => nv_adm_fmt(2099.00), 'sub' => '14,080 clicks · 625 conversions'],
                    ['label' => 'Eligible payout','value' => nv_adm_fmt(808.20), 'sub' => 'Cleared after hold window'],
                    ['label' => 'White-label',    'value' => (string) ($row['wl_status'] ?? 'In review'), 'sub' => (string) ($row['domain'] ?? '')],
                ],
                'wallets' => [
                    ['currency' => 'USD', 'available' => nv_adm_fmt(808.20), 'reserved' => nv_adm_fmt(195.80), 'state' => 'Payout Account Verified'],
                ],
                'docs' => [
                    ['id' => 'DOC-P01', 'name' => 'Business KYB & Partner Agreement', 'category' => 'KYB legal', 'submitted' => '2026-10-05', 'status' => 'Verified', 'note' => 'Signed data privacy addendum.'],
                    ['id' => 'DOC-P02', 'name' => 'Custom Domain DNS Ownership',      'category' => 'Technical', 'submitted' => '2026-12-26', 'status' => ($row['wl_status'] ?? '') === 'Approved' ? 'Verified' : 'In review', 'note' => 'CNAME tenants.nesvra.com + TXT token.'],
                ],
                'orders' => [
                    ['id' => 'PAY-P304', 'item' => 'December Affiliate Payout', 'amount' => nv_adm_fmt(420.00), 'rail' => 'Wise Business', 'status' => 'Paid',    'date' => '2026-12-01 10:00 UTC'],
                    ['id' => 'PAY-P301', 'item' => 'Queued Affiliate Payout',   'amount' => nv_adm_fmt(190.00), 'rail' => 'Wise Business', 'status' => 'Pending', 'date' => '2026-12-22 15:30 UTC'],
                ],
                'tickets' => [
                    ['id' => 'SUP-878', 'subject' => 'How to whitelist new production IP', 'channel' => 'Email', 'status' => 'Open', 'ops_href' => '../ops/index.php?page=inbox&case=SUP-878'],
                ],
                'domain_rows' => [
                    ['title' => 'Domain: ' . ($row['domain'] ?? 'shop.partner.com'), 'meta' => 'CNAME: tenants.nesvra.com · TTL Auto', 'badge' => ($row['wl_status'] ?? '') === 'Approved' ? 'HTTPS Live' : 'Pending DNS', 'tone' => ($row['wl_status'] ?? '') === 'Approved' ? 'is-good' : 'is-warn'],
                    ['title' => 'Enabled Modules (7)', 'meta' => 'Gift cards, Airtime, Data, eSIM, Gaming, Digital, Rihana', 'badge' => 'Licensed', 'tone' => 'is-good'],
                    ['title' => 'Approved Markets (7)', 'meta' => 'NG, GH, KE, ZA, GB, US, AE', 'badge' => 'Active', 'tone' => 'is-info'],
                ],
                'actions' => [
                    ['key' => 'market',  'label' => 'Approve market',      'route' => 'partners.approve_market', 'tone' => 'ghost', 'next_status' => '',         'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'pause',   'label' => 'Pause tenant',        'route' => 'partners.decide',         'tone' => 'ghost', 'next_status' => 'Paused',   'perm' => 'can_manage_users', 'is_adj' => false],
                    ['key' => 'approve', 'label' => 'Approve white-label', 'route' => 'partners.decide',         'tone' => 'add',   'next_status' => 'Approved', 'perm' => 'can_manage_users', 'is_adj' => false],
                ],
            ];
        }

        $fallback['notes'] = [
            ['author' => 'Maya Osei (Compliance)', 'time' => '2026-12-27 10:12 UTC', 'body' => 'Routine risk screening passed. No sanctions hits found.'],
        ];
        $fallback['audit'] = [
            ['id' => 'AAD-903', 'actor' => 'Grace Mwangi', 'action' => 'PROFILE_VIEWED', 'reason' => '360-degree dossier inspection', 'time' => '2026-12-28 11:05 UTC'],
        ];

        $apiRes = nv_adm_api_fetch('/api/admin/dossier/' . rawurlencode($type) . '/' . rawurlencode($id), $fallback);
        return is_array($apiRes) ? $apiRes : $fallback;
    }
}

if (!function_exists('nv_adm_get_catalog_markets')) {
    /**
     * Returns canonical markets (Global, ISO Countries, and eSIM Regions) with circular SVG flags
     * for assured market dropdown selectors on the Admin Product Editor & Brand Registry.
     *
     * @return list<array{code:string,name:string,currency:string,group:string,flag_svg:string}>
     */
    function nv_adm_get_catalog_markets(): array
    {
        $extraNames = [
            'FR' => ['France', 'EUR'],
            'AE' => ['United Arab Emirates', 'AED'],
            'JP' => ['Japan', 'JPY'],
            'TR' => ['Turkiye', 'TRY'],
            'DE' => ['Germany', 'EUR'],
            'ES' => ['Spain', 'EUR'],
            'IT' => ['Italy', 'EUR'],
            'CA' => ['Canada', 'CAD'],
            'AU' => ['Australia', 'AUD'],
            'IN' => ['India', 'INR'],
            'BR' => ['Brazil', 'BRL'],
            'MX' => ['Mexico', 'MXN'],
            'SG' => ['Singapore', 'SGD'],
            'PH' => ['Philippines', 'PHP'],
            'EG' => ['Egypt', 'EGP'],
            'SA' => ['Saudi Arabia', 'SAR'],
            'NL' => ['Netherlands', 'EUR'],
        ];

        $countries = [];
        foreach (nv_data_telecom_countries() as $cc => $meta) {
            $code = strtoupper(trim((string) $cc));
            if ($code === '') {
                continue;
            }
            $countries[$code] = [
                'code'     => $code,
                'name'     => (string) ($meta['name'] ?? $code),
                'currency' => (string) ($meta['currency'] ?? 'USD'),
                'group'    => 'Country',
                'flag_svg' => nv_adm_flag_svg(strtolower($code)),
            ];
        }

        foreach (nv_data_esim_plans() as $es) {
            if (($es['scope'] ?? '') === 'country') {
                $code = strtoupper(trim((string) ($es['target'] ?? '')));
                if ($code !== '' && strlen($code) === 2 && !isset($countries[$code])) {
                    [$nm, $cur] = $extraNames[$code] ?? [(string) ($es['destination'] ?? $code), 'USD'];
                    $countries[$code] = [
                        'code'     => $code,
                        'name'     => $nm,
                        'currency' => $cur,
                        'group'    => 'Country',
                        'flag_svg' => nv_adm_flag_svg(strtolower($code)),
                    ];
                }
            }
        }

        foreach (nv_data_bill_providers() as $bp) {
            $code = strtoupper(trim((string) ($bp['cc'] ?? '')));
            if ($code !== '' && strlen($code) === 2 && !isset($countries[$code])) {
                [$nm, $cur] = $extraNames[$code] ?? [$code, 'USD'];
                $countries[$code] = [
                    'code'     => $code,
                    'name'     => $nm,
                    'currency' => $cur,
                    'group'    => 'Country',
                    'flag_svg' => nv_adm_flag_svg(strtolower($code)),
                ];
            }
        }

        foreach ($extraNames as $code => [$nm, $cur]) {
            if (!isset($countries[$code])) {
                $countries[$code] = [
                    'code'     => $code,
                    'name'     => $nm,
                    'currency' => $cur,
                    'group'    => 'Country',
                    'flag_svg' => nv_adm_flag_svg(strtolower($code)),
                ];
            }
        }

        uasort($countries, static fn(array $a, array $b): int => strcmp($a['name'], $b['name']));

        $regions = [
            ['code' => 'AFRICA',        'name' => 'Africa (Regional)',        'currency' => 'USD', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('af')],
            ['code' => 'ASIA',          'name' => 'Asia (Regional)',          'currency' => 'USD', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('as')],
            ['code' => 'EUROPE',        'name' => 'Europe (Regional)',        'currency' => 'EUR', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('eu')],
            ['code' => 'LATIN-AMERICA', 'name' => 'Latin America (Regional)', 'currency' => 'USD', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('la')],
            ['code' => 'MIDDLE-EAST',   'name' => 'Middle East (Regional)',   'currency' => 'USD', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('ae')],
            ['code' => 'NORTH-AMERICA', 'name' => 'North America (Regional)', 'currency' => 'USD', 'group' => 'Region', 'flag_svg' => nv_adm_flag_svg('us')],
        ];

        $out = [
            [
                'code'     => 'GLOBAL',
                'name'     => 'Global (All markets)',
                'currency' => 'USD',
                'group'    => 'Global',
                'flag_svg' => nv_adm_flag_svg('gl'),
            ],
        ];
        foreach ($countries as $c) {
            $out[] = $c;
        }
        foreach ($regions as $r) {
            $out[] = $r;
        }
        return $out;
    }
}
