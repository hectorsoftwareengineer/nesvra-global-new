<?php

declare(strict_types=1);
/**
 * Operations & Support Single Source of Truth (app/ops/partials/ops-data.php)
 * Covers all 13 Ops pages across Transactions, Finance Ops, Support/Rihana,
 * Provider Ops, Audit Log, and Security.
 * All queue counts, KPIs, and chart totals derive dynamically from the datasets below.
 * Setting server_base / endpoint_base connects directly to the live backend with zero page rewrites.
 */

$nvOpsApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        // GET reads
        'overview.get'            => ['method' => 'GET',  'path' => '/api/ops/overview'],
        'monitor.list'            => ['method' => 'GET',  'path' => '/api/ops/transactions'],
        'fulfilment.list'         => ['method' => 'GET',  'path' => '/api/ops/fulfilment'],
        'codes.list'              => ['method' => 'GET',  'path' => '/api/ops/codes'],
        'batches.list'            => ['method' => 'GET',  'path' => '/api/ops/batches'],
        'investigate.lookup'      => ['method' => 'GET',  'path' => '/api/ops/investigate'],
        'approvals.list'          => ['method' => 'GET',  'path' => '/api/ops/finance/approvals'],
        'reconciliation.list'     => ['method' => 'GET',  'path' => '/api/ops/finance/reconciliation'],
        'tickets.list'            => ['method' => 'GET',  'path' => '/api/ops/support/tickets'],
        'disputes.list'           => ['method' => 'GET',  'path' => '/api/ops/support/disputes'],
        'sla.get'                 => ['method' => 'GET',  'path' => '/api/ops/support/sla'],
        'providers.list'          => ['method' => 'GET',  'path' => '/api/ops/providers'],
        'incidents.list'          => ['method' => 'GET',  'path' => '/api/ops/providers/incidents'],
        'routing.list'            => ['method' => 'GET',  'path' => '/api/ops/providers/routing'],
        'provider_logs.list'      => ['method' => 'GET',  'path' => '/api/ops/providers/logs'],
        'audit.list'              => ['method' => 'GET',  'path' => '/api/ops/audit'],
        'notifications.list'      => ['method' => 'GET',  'path' => '/api/ops/notifications'],
        'profile.get'             => ['method' => 'GET',  'path' => '/api/ops/profile'],
        // POST writes: Transactions & Fulfilment safety engine
        'fulfilment.check_status'  => ['method' => 'POST', 'path' => '/api/ops/fulfilment/check-status'],
        'fulfilment.retry'         => ['method' => 'POST', 'path' => '/api/ops/fulfilment/retry'],
        'fulfilment.reconcile'     => ['method' => 'POST', 'path' => '/api/ops/fulfilment/reconcile'],
        'fulfilment.force_resolve' => ['method' => 'POST', 'path' => '/api/ops/fulfilment/force-resolve'],
        'fulfilment.manual_fill'   => ['method' => 'POST', 'path' => '/api/ops/fulfilment/manual-fill'],
        'fulfilment.send_refund'   => ['method' => 'POST', 'path' => '/api/ops/fulfilment/send-refund'],
        'codes.reveal'            => ['method' => 'POST', 'path' => '/api/ops/codes/reveal'],
        'codes.reissue'           => ['method' => 'POST', 'path' => '/api/ops/codes/reissue'],
        'batches.retry_failed'    => ['method' => 'POST', 'path' => '/api/ops/batches/retry-failed'],
        'batches.refund_failed'   => ['method' => 'POST', 'path' => '/api/ops/batches/refund-failed'],
        // POST writes: Finance Ops (4-eyes maker-checker enforced)
        'approvals.decide'        => ['method' => 'POST', 'path' => '/api/ops/finance/approvals/decide'],
        'reconciliation.match'    => ['method' => 'POST', 'path' => '/api/ops/finance/reconciliation/match'],
        'reconciliation.resolve'  => ['method' => 'POST', 'path' => '/api/ops/finance/reconciliation/resolve'],
        // POST writes: Support & Disputes
        'tickets.claim'           => ['method' => 'POST', 'path' => '/api/ops/support/tickets/claim'],
        'tickets.reply'           => ['method' => 'POST', 'path' => '/api/ops/support/tickets/reply'],
        'tickets.resend_delivery' => ['method' => 'POST', 'path' => '/api/ops/support/tickets/resend-delivery'],
        'tickets.escalate'        => ['method' => 'POST', 'path' => '/api/ops/support/tickets/escalate'],
        'tickets.resolve'         => ['method' => 'POST', 'path' => '/api/ops/support/tickets/resolve'],
        'disputes.update'         => ['method' => 'POST', 'path' => '/api/ops/support/disputes/update'],
        'sla.update'              => ['method' => 'POST', 'path' => '/api/ops/support/sla'],
        // POST writes: Provider Ops
        'incidents.create'        => ['method' => 'POST', 'path' => '/api/ops/providers/incidents'],
        'incidents.update'        => ['method' => 'POST', 'path' => '/api/ops/providers/incidents/update'],
        'routing.save'            => ['method' => 'POST', 'path' => '/api/ops/providers/routing'],
        // POST writes: Notifications
        'notifications.mark_read' => ['method' => 'POST', 'path' => '/api/ops/notifications/read'],
        'notifications.mark_all'  => ['method' => 'POST', 'path' => '/api/ops/notifications/read-all'],
        // Shared Security
        'security.update_2fa'      => ['method' => 'POST', 'path' => '/api/ops/security/2fa'],
        'security.send_otp'        => ['method' => 'POST', 'path' => '/api/ops/security/otp'],
        'security.reset_password'  => ['method' => 'POST', 'path' => '/api/ops/security/password'],
        'security.reset_pin'       => ['method' => 'POST', 'path' => '/api/ops/security/pin'],
        'security.toggle_alerts'   => ['method' => 'POST', 'path' => '/api/ops/security/alerts'],
        'security.revoke_device'   => ['method' => 'POST', 'path' => '/api/ops/security/devices/revoke'],
        'security.signout_session' => ['method' => 'POST', 'path' => '/api/ops/security/sessions/signout'],
        'security.signout_others'  => ['method' => 'POST', 'path' => '/api/ops/security/sessions/signout-others'],
    ],
];

if (!function_exists('nv_ops_api_fetch')) {
    function nv_ops_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvOpsApi;
        $base = rtrim((string) ($nvOpsApi['server_base'] ?? ''), '/');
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

if (!function_exists('nv_ops_fmt')) {
    function nv_ops_fmt(float $usdAmount, string $currency = 'USD'): string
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
        return $sym . number_format($usdAmount * $rate, $dec);
    }
}

if (!function_exists('nv_ops_flag_svg')) {
    function nv_ops_flag_svg(string $k): string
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
        } else {
            $o .= '<rect width="72" height="72" fill="#2b5bff"/><text x="36" y="43" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' . strtoupper(substr($k, 0, 2)) . '</text>';
        }
        return $o . '</svg>';
    }
}

// 4-Role Ops RBAC Registry (preview switcher active when endpoint_base === '')
$nvOpsRoles = [
    'ops_agent' => [
        'label'               => 'Operations agent',
        'can_retry'           => true,
        'can_approve_finance' => false,
        'can_dual_approve'    => false,
        'can_edit_routing'    => false,
        'can_reveal_codes'    => true,
        'can_edit_sla'        => false,
    ],
    'support_agent' => [
        'label'               => 'Support agent',
        'can_retry'           => false,
        'can_approve_finance' => false,
        'can_dual_approve'    => false,
        'can_edit_routing'    => false,
        'can_reveal_codes'    => false,
        'can_edit_sla'        => false,
    ],
    'finance_ops' => [
        'label'               => 'Finance operations',
        'can_retry'           => false,
        'can_approve_finance' => true,
        'can_dual_approve'    => true,
        'can_edit_routing'    => false,
        'can_reveal_codes'    => false,
        'can_edit_sla'        => false,
    ],
    'supervisor' => [
        'label'               => 'Supervisor',
        'can_retry'           => true,
        'can_approve_finance' => true,
        'can_dual_approve'    => true,
        'can_edit_routing'    => true,
        'can_reveal_codes'    => true,
        'can_edit_sla'        => true,
    ],
];

$nvOpsActiveRoleKey = 'supervisor';
if (trim((string) ($nvOpsApi['endpoint_base'] ?? '')) === '') {
    $__rc = strtolower(trim((string) ($_COOKIE['nv_ops_role'] ?? '')));
    if (isset($nvOpsRoles[$__rc])) {
        $nvOpsActiveRoleKey = $__rc;
    }
}
$nvOpsRole = $nvOpsRoles[$nvOpsActiveRoleKey];

// Operator Profile
$nvOpsProfile = [
    'name'        => 'Omar Haddad',
    'email'       => 'omar.haddad@nesvra.example',
    'role_key'    => $nvOpsActiveRoleKey,
    'role_label'  => $nvOpsRole['label'],
    'team'        => 'Global Operations Desk',
    'shift'       => 'EMEA / WAT Shift B',
    'permissions' => $nvOpsRole,
];

// Cross-Channel Transactions & Fulfilment Orders (source of truth for monitor, fulfilment, investigate)
$nvOpsTransactions = [
    [
        'id'             => 'ORD-010294',
        'txn_id'         => 'TXN-904821',
        'provider_ref'   => 'RLD-7741029',
        'channel'        => 'API',
        'account'        => 'Nimbus Labs',
        'service'        => 'Airtime',
        'product'        => 'MTN Nigeria ₦5,000',
        'recipient'      => '+234 803 *** 4421',
        'country'        => 'NG',
        'country_name'   => 'Nigeria',
        'provider'       => 'Reloadly',
        'amount_usd'     => 3.30,
        'latency_ms'     => 14820,
        'status'         => 'Unknown',
        'status_checked' => false,
        'check_result'   => '',
        'attempts'         => 1,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '18m',
        'backup_providers' => ['DT One', 'DingConnect'],
        'reason'           => 'Socket timeout waiting for Reloadly ack',
        'date_utc'       => '2026-12-28T11:42:00Z',
        'timeline'       => [
            ['time' => '11:42:00 UTC', 'actor' => 'Partner API', 'event' => 'Order created via live key pk_live_***9a1'],
            ['time' => '11:42:01 UTC', 'actor' => 'Wallet Core', 'event' => 'Reserved $3.30 from Nimbus Labs USD ledger'],
            ['time' => '11:42:16 UTC', 'actor' => 'Reloadly',    'event' => 'Connection timed out after 14,820ms. Marked Unknown.'],
        ],
    ],
    [
        'id'             => 'ORD-010293',
        'txn_id'         => 'TXN-904820',
        'provider_ref'   => 'DTO-5518902',
        'channel'        => 'Corporate',
        'account'        => 'Northstar Trading',
        'service'        => 'Gift card',
        'product'        => 'Amazon US $100',
        'recipient'      => 's.okafor@northstar.example',
        'country'        => 'US',
        'country_name'   => 'United States',
        'provider'       => 'Internal Vault',
        'amount_usd'     => 100.00,
        'latency_ms'     => 0,
        'status'         => 'Manual',
        'status_checked' => true,
        'check_result'   => 'Awaiting vault assignment',
        'attempts'         => 0,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '24m',
        'backup_providers' => ['Tillo', 'Reloadly'],
        'reason'           => 'High-value gift card routed to manual fulfilment',
        'date_utc'       => '2026-12-28T11:36:00Z',
        'timeline'       => [
            ['time' => '11:36:00 UTC', 'actor' => 'Corporate Portal', 'event' => 'Bulk reward order approved by finance'],
            ['time' => '11:36:02 UTC', 'actor' => 'Routing Engine',   'event' => 'Routed to manual vault queue (value >= $100)'],
        ],
    ],
    [
        'id'             => 'ORD-010292',
        'txn_id'         => 'TXN-904819',
        'provider_ref'   => 'ESG-330218',
        'channel'        => 'Customer',
        'account'        => 'Ada Okafor',
        'service'        => 'eSIM',
        'product'        => 'Europe 10 GB · 30 days',
        'recipient'      => 'ada.okafor@example.com',
        'country'        => 'EU',
        'country_name'   => 'European Union',
        'provider'       => 'eSIM Go',
        'amount_usd'     => 24.00,
        'latency_ms'     => 12140,
        'status'         => 'Timeout',
        'status_checked' => false,
        'check_result'   => '',
        'attempts'         => 1,
        'ledger_state'     => 'Captured',
        'stuck_age'        => '31m',
        'backup_providers' => ['Airalo'],
        'reason'           => 'Upstream provisioning exceeded 12s SLA',
        'date_utc'       => '2026-12-28T11:29:00Z',
        'timeline'       => [
            ['time' => '11:29:00 UTC', 'actor' => 'Checkout', 'event' => 'Card payment captured via Paystack'],
            ['time' => '11:29:12 UTC', 'actor' => 'eSIM Go',  'event' => 'Gateway timeout (HTTP 504)'],
        ],
    ],
    [
        'id'             => 'ORD-010291',
        'txn_id'         => 'TXN-904818',
        'provider_ref'   => 'TLL-889104',
        'channel'        => 'Merchant',
        'account'        => 'Brightpath Retail',
        'service'        => 'Gaming',
        'product'        => 'PlayStation Store $50',
        'recipient'      => 'bulk@brightpath.example',
        'country'        => 'GB',
        'country_name'   => 'United Kingdom',
        'provider'       => 'Tillo',
        'amount_usd'     => 50.00,
        'latency_ms'     => 840,
        'status'         => 'Failed',
        'status_checked' => true,
        'check_result'   => 'Confirmed failed (503 out of stock)',
        'attempts'         => 2,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '42m',
        'backup_providers' => ['Reloadly', 'Internal Vault'],
        'reason'           => 'PlayStation supplier 503 outage (status confirmed failed)',
        'date_utc'       => '2026-12-28T11:18:00Z',
        'timeline'       => [
            ['time' => '11:18:00 UTC', 'actor' => 'Merchant API', 'event' => 'Order queued from batch BAT-2091'],
            ['time' => '11:18:02 UTC', 'actor' => 'Tillo',        'event' => 'HTTP 503 stock exhausted'],
            ['time' => '11:20:10 UTC', 'actor' => 'Status Check', 'event' => 'Confirmed not fulfilled. Safe to retry or refund.'],
        ],
    ],
    [
        'id'             => 'ORD-010290',
        'txn_id'         => 'TXN-904817',
        'provider_ref'   => 'VTP-110294',
        'channel'        => 'Agent',
        'account'        => 'Kofi Mensah',
        'service'        => 'Bills',
        'product'        => 'IKEDC Prepaid Meter',
        'recipient'      => 'Meter 4501 *** 882',
        'country'        => 'NG',
        'country_name'   => 'Nigeria',
        'provider'       => 'VTpass',
        'amount_usd'     => 18.50,
        'latency_ms'     => 1650,
        'status'         => 'Pending',
        'status_checked' => true,
        'check_result'   => 'Awaiting disco token',
        'attempts'         => 1,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '50m',
        'backup_providers' => ['VTpass'],
        'reason'           => 'Waiting for IKEDC meter token response',
        'date_utc'       => '2026-12-28T11:10:00Z',
        'timeline'       => [
            ['time' => '11:10:00 UTC', 'actor' => 'Agent POS', 'event' => 'Float debited $18.50 at Ikeja Main'],
            ['time' => '11:10:02 UTC', 'actor' => 'VTpass',    'event' => 'Transaction accepted, pending token generation'],
        ],
    ],
    [
        'id'             => 'ORD-010289',
        'txn_id'         => 'TXN-904816',
        'provider_ref'   => 'DNG-992104',
        'channel'        => 'Customer',
        'account'        => 'Nadia Bello',
        'service'        => 'Mobile data',
        'product'        => 'MTN Ghana 15 GB',
        'recipient'      => '+233 24 *** 9104',
        'country'        => 'GH',
        'country_name'   => 'Ghana',
        'provider'       => 'DingConnect',
        'amount_usd'     => 11.20,
        'latency_ms'     => 510,
        'status'         => 'Delivered',
        'status_checked' => true,
        'check_result'   => 'Completed',
        'attempts'       => 1,
        'reason'         => '',
        'date_utc'       => '2026-12-28T11:02:00Z',
        'timeline'       => [
            ['time' => '11:02:00 UTC', 'actor' => 'Checkout',    'event' => 'Payment confirmed'],
            ['time' => '11:02:01 UTC', 'actor' => 'DingConnect', 'event' => 'Bundle delivered in 510ms'],
        ],
    ],
    [
        'id'             => 'ORD-010288',
        'txn_id'         => 'TXN-904815',
        'provider_ref'   => 'RLD-7740188',
        'channel'        => 'Partner',
        'account'        => 'Coral Media',
        'service'        => 'Gift card',
        'product'        => 'Apple Store $25',
        'recipient'      => 'user***@mail.example',
        'country'        => 'US',
        'country_name'   => 'United States',
        'provider'       => 'Reloadly',
        'amount_usd'     => 25.00,
        'latency_ms'     => 620,
        'status'         => 'Delivered',
        'status_checked' => true,
        'check_result'   => 'Completed',
        'attempts'       => 1,
        'reason'         => '',
        'date_utc'       => '2026-12-28T10:50:00Z',
        'timeline'       => [
            ['time' => '10:50:00 UTC', 'actor' => 'Partner Ref', 'event' => 'Attributed to AFL-103'],
            ['time' => '10:50:01 UTC', 'actor' => 'Reloadly',    'event' => 'Digital code issued in 620ms'],
        ],
    ],
    [
        'id'             => 'ORD-010287',
        'txn_id'         => 'TXN-904814',
        'provider_ref'   => 'AIR-228410',
        'channel'        => 'Customer',
        'account'        => 'Daniel Kimani',
        'service'        => 'eSIM',
        'product'        => 'Kenya 5 GB · 15 days',
        'recipient'      => 'd.kimani@example.com',
        'country'        => 'KE',
        'country_name'   => 'Kenya',
        'provider'       => 'Airalo',
        'amount_usd'     => 16.50,
        'latency_ms'     => 940,
        'status'         => 'Delivered',
        'status_checked' => true,
        'check_result'   => 'Completed',
        'attempts'       => 1,
        'reason'         => '',
        'date_utc'       => '2026-12-28T10:34:00Z',
        'timeline'       => [
            ['time' => '10:34:00 UTC', 'actor' => 'Checkout', 'event' => 'M-Pesa payment confirmed'],
            ['time' => '10:34:01 UTC', 'actor' => 'Airalo',   'event' => 'QR code provisioned'],
        ],
    ],
    [
        'id'             => 'ORD-010286',
        'txn_id'         => 'TXN-904813',
        'provider_ref'   => 'DTO-5518711',
        'channel'        => 'Merchant',
        'account'        => 'Brightpath Retail',
        'service'        => 'Airtime',
        'product'        => 'Vodacom SA R200',
        'recipient'      => '+27 82 *** 1904',
        'country'        => 'ZA',
        'country_name'   => 'South Africa',
        'provider'       => 'DT One',
        'amount_usd'     => 11.00,
        'latency_ms'     => 15200,
        'status'         => 'Unknown',
        'status_checked' => false,
        'check_result'   => '',
        'attempts'         => 1,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '1h 39m',
        'backup_providers' => ['Reloadly', 'DingConnect'],
        'reason'           => 'Ambiguous HTTP 502 from DT One aggregator',
        'date_utc'       => '2026-12-28T10:21:00Z',
        'timeline'       => [
            ['time' => '10:21:00 UTC', 'actor' => 'Merchant API', 'event' => 'Request dispatched to DT One'],
            ['time' => '10:21:15 UTC', 'actor' => 'DT One',       'event' => 'Bad Gateway 502. Status unknown.'],
        ],
    ],
    [
        'id'             => 'ORD-010285',
        'txn_id'         => 'TXN-904812',
        'provider_ref'   => 'TLL-889044',
        'channel'        => 'Corporate',
        'account'        => 'Northstar Trading',
        'service'        => 'Gift card',
        'product'        => 'Uber Eats $50',
        'recipient'      => 'team@northstar.example',
        'country'        => 'CA',
        'country_name'   => 'Canada',
        'provider'       => 'Internal Vault',
        'amount_usd'     => 50.00,
        'latency_ms'     => 0,
        'status'         => 'Manual',
        'status_checked' => true,
        'check_result'   => 'Queued for code review',
        'attempts'         => 0,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '1h 52m',
        'backup_providers' => ['Tillo', 'Reloadly'],
        'reason'           => 'Manual vault batch allocation requested',
        'date_utc'       => '2026-12-28T10:08:00Z',
        'timeline'       => [
            ['time' => '10:08:00 UTC', 'actor' => 'Corporate Portal', 'event' => 'Approved purchase request PR-441'],
        ],
    ],
    [
        'id'             => 'ORD-010284',
        'txn_id'         => 'TXN-904811',
        'provider_ref'   => 'RLD-7739920',
        'channel'        => 'Agent',
        'account'        => 'Kofi Mensah',
        'service'        => 'Mobile data',
        'product'        => 'Airtel NG 20 GB',
        'recipient'      => '+234 802 *** 8810',
        'country'        => 'NG',
        'country_name'   => 'Nigeria',
        'provider'       => 'Reloadly',
        'amount_usd'     => 8.40,
        'latency_ms'     => 710,
        'status'         => 'Pending',
        'status_checked' => true,
        'check_result'   => 'Queued at carrier',
        'attempts'         => 1,
        'ledger_state'     => 'Reserved',
        'stuck_age'        => '2h 05m',
        'backup_providers' => ['DT One', 'DingConnect'],
        'reason'           => 'Awaiting Airtel carrier delivery callback',
        'date_utc'       => '2026-12-28T09:55:00Z',
        'timeline'       => [
            ['time' => '09:55:00 UTC', 'actor' => 'Agent POS', 'event' => 'Order accepted'],
            ['time' => '09:55:01 UTC', 'actor' => 'Reloadly',  'event' => 'Pending carrier confirmation'],
        ],
    ],
    [
        'id'             => 'ORD-010283',
        'txn_id'         => 'TXN-904810',
        'provider_ref'   => 'ESG-330109',
        'channel'        => 'Customer',
        'account'        => 'Samir Patel',
        'service'        => 'eSIM',
        'product'        => 'Global 3 GB · 30 days',
        'recipient'      => 's.patel@example.com',
        'country'        => 'GB',
        'country_name'   => 'United Kingdom',
        'provider'       => 'eSIM Go',
        'amount_usd'     => 28.00,
        'latency_ms'     => 410,
        'status'         => 'Reversed',
        'status_checked' => true,
        'check_result'   => 'Refunded to card',
        'attempts'       => 1,
        'reason'         => 'Customer cancelled before QR activation',
        'date_utc'       => '2026-12-28T09:12:00Z',
        'timeline'       => [
            ['time' => '09:12:00 UTC', 'actor' => 'Customer', 'event' => 'Purchased Global 3 GB eSIM'],
            ['time' => '09:20:00 UTC', 'actor' => 'Ops Desk', 'event' => 'Reversed and refunded $28.00 (unactivated)'],
        ],
    ],
];

// Digital Codes flagged for review (masked by default; reveal requires reason)
$nvOpsCodes = [
    ['id' => 'COD-409', 'order_id' => 'ORD-010293', 'brand' => 'Amazon US',     'face' => '$100.00', 'masked' => 'K7QM-****-****-8812', 'plain' => 'K7QM-92XD-4PLA-8812', 'status' => 'Flagged',   'flag_reason' => 'Customer reported invalid region', 'issued_utc' => '2026-12-28T09:40:00Z'],
    ['id' => 'COD-408', 'order_id' => 'ORD-010291', 'brand' => 'PlayStation',   'face' => '$50.00',  'masked' => 'PSN4-****-****-1129', 'plain' => 'PSN4-71MR-90QX-1129', 'status' => 'Held',      'flag_reason' => 'Duplicate retry guard triggered',  'issued_utc' => '2026-12-28T08:55:00Z'],
    ['id' => 'COD-407', 'order_id' => 'ORD-010288', 'brand' => 'Apple Store',   'face' => '$25.00',  'masked' => 'APL9-****-****-3304', 'plain' => 'APL9-28HK-77PL-3304', 'status' => 'Delivered', 'flag_reason' => 'None',                             'issued_utc' => '2026-12-28T08:10:00Z'],
    ['id' => 'COD-406', 'order_id' => 'ORD-010285', 'brand' => 'Uber Eats CA',  'face' => '$50.00',  'masked' => 'UBE2-****-****-9910', 'plain' => 'UBE2-44MV-12ZX-9910', 'status' => 'Flagged',   'flag_reason' => 'Email bounce detected on delivery','issued_utc' => '2026-12-28T07:25:00Z'],
];

// Bulk Batches across Customer, Agent, Merchant, Corporate
$nvOpsBatches = [
    [
        'id' => 'BAT-2091', 'account' => 'Brightpath Retail', 'channel' => 'Merchant', 'type' => 'Gift cards',
        'total_rows' => 10, 'succeeded' => 8, 'failed' => 2, 'pending' => 0, 'total_usd' => 820.00, 'status' => 'Partial failure', 'date_utc' => '2026-12-28T11:15:00Z',
        'failed_rows' => [
            ['row' => 4, 'recipient' => 'j.adams@brightpath.example', 'item' => 'PlayStation $50', 'amount_usd' => 50.00, 'reason' => 'Supplier HTTP 503 outage'],
            ['row' => 9, 'recipient' => 'm.chen@brightpath.example',  'item' => 'PlayStation $50', 'amount_usd' => 50.00, 'reason' => 'Supplier HTTP 503 outage'],
        ],
    ],
    [
        'id' => 'BAT-2090', 'account' => 'Kofi Mensah', 'channel' => 'Agent', 'type' => 'Airtime & Data',
        'total_rows' => 25, 'succeeded' => 24, 'failed' => 1, 'pending' => 0, 'total_usd' => 310.00, 'status' => 'Partial failure', 'date_utc' => '2026-12-28T09:30:00Z',
        'failed_rows' => [
            ['row' => 17, 'recipient' => '+234 805 *** 1120', 'item' => 'Glo NG ₦2,000', 'amount_usd' => 1.32, 'reason' => 'Carrier invalid subscriber number'],
        ],
    ],
    [
        'id' => 'BAT-2089', 'account' => 'Northstar Trading', 'channel' => 'Corporate', 'type' => 'Employee rewards',
        'total_rows' => 42, 'succeeded' => 42, 'failed' => 0, 'pending' => 0, 'total_usd' => 4200.00, 'status' => 'Completed', 'date_utc' => '2026-12-27T16:40:00Z',
        'failed_rows' => [],
    ],
];

// Finance Ops Approval Queue (enforces 4-eyes Maker-Checker against $nvOpsProfile['name'])
$nvOpsFinanceQueue = [
    ['id' => 'FIN-501', 'kind' => 'dual_approval', 'title' => 'Merchant settlement release #SET-882', 'account' => 'Brightpath Retail', 'amount_usd' => 6420.00, 'initiator' => 'Lina Brooks',   'checker_needed' => true,  'status' => 'Awaiting approval', 'age' => '24m', 'note' => 'Second approver required (> $5,000 threshold).'],
    ['id' => 'FIN-502', 'kind' => 'dual_approval', 'title' => 'Manual adjustment #ADJ-104',           'account' => 'Nimbus Labs',       'amount_usd' => 450.00,  'initiator' => 'Omar Haddad',   'checker_needed' => true,  'status' => 'Awaiting approval', 'age' => '1h',  'note' => 'API outage SLA credit. Maker cannot self-approve.'],
    ['id' => 'FIN-503', 'kind' => 'withdrawal',    'title' => 'Agent payout withdrawal #PAY-910',     'account' => 'Kofi Mensah',       'amount_usd' => 1280.00, 'initiator' => 'System Queue',  'checker_needed' => false, 'status' => 'Under review',      'age' => '2h',  'note' => 'Bank account verified. Routine release check.'],
    ['id' => 'FIN-504', 'kind' => 'refund',        'title' => 'Failed batch refund #REF-302',         'account' => 'Brightpath Retail', 'amount_usd' => 100.00,  'initiator' => 'Support Desk',  'checker_needed' => false, 'status' => 'Requested',         'age' => '45m', 'note' => '2 failed PlayStation codes confirmed by Tillo.'],
    ['id' => 'FIN-505', 'kind' => 'deposit',       'title' => 'Wire deposit confirmation #DEP-771',   'account' => 'Northstar Trading', 'amount_usd' => 15000.00,'initiator' => 'Treasury Feed', 'checker_needed' => true,  'status' => 'Pending',           'age' => '3h',  'note' => 'Incoming SWIFT ref SWIFT-881209 matched memo.'],
    ['id' => 'FIN-506', 'kind' => 'settlement',    'title' => 'Weekly provider settlement #PRV-209',  'account' => 'Reloadly',          'amount_usd' => 8900.00, 'initiator' => 'Lina Brooks',   'checker_needed' => true,  'status' => 'Pending',           'age' => '4h',  'note' => 'Prepayment top-up for NG & GH airtime float.'],
];

// Reconciliation Items (payment_matching, provider_recon, close packs)
$nvOpsReconciliation = [
    'unmatched' => [
        ['id' => 'REC-101', 'source' => 'Paystack',    'ref' => 'PSK-9928401', 'expected_usd' => 120.00, 'received_usd' => 118.20, 'variance_usd' => -1.80, 'status' => 'Unmatched',  'date_utc' => '2026-12-28T08:15:00Z', 'note' => 'FX fee deducted by gateway'],
        ['id' => 'REC-102', 'source' => 'Flutterwave', 'ref' => 'FLW-4410298', 'expected_usd' => 250.00, 'received_usd' => 250.00, 'variance_usd' => 0.00,  'status' => 'Unmatched',  'date_utc' => '2026-12-28T06:40:00Z', 'note' => 'Missing order webhook correlation'],
    ],
    'provider_statements' => [
        ['id' => 'PRS-201', 'source' => 'Reloadly', 'period' => 'Dec 21 - Dec 27, 2026', 'expected_usd' => 14820.00, 'statement_usd' => 14816.70, 'variance_usd' => -3.30, 'status' => 'Variance',   'note' => 'Matches unknown order ORD-010294'],
        ['id' => 'PRS-202', 'source' => 'eSIM Go',  'period' => 'Dec 21 - Dec 27, 2026', 'expected_usd' => 9410.00,  'statement_usd' => 9410.00,  'variance_usd' => 0.00,  'status' => 'Reconciled', 'note' => 'Zero discrepancy'],
        ['id' => 'PRS-203', 'source' => 'Tillo',    'period' => 'Dec 21 - Dec 27, 2026', 'expected_usd' => 11250.00, 'statement_usd' => 11250.00, 'variance_usd' => 0.00,  'status' => 'Reconciled', 'note' => 'Zero discrepancy'],
    ],
    'close_packs' => [
        ['id' => 'CLS-2026-11', 'month' => 'November 2026', 'status' => 'Finalized', 'generated' => '2026-12-03', 'rows' => 18420, 'net_usd' => 142810.50],
        ['id' => 'CLS-2026-10', 'month' => 'October 2026',  'status' => 'Finalized', 'generated' => '2026-11-03', 'rows' => 16915, 'net_usd' => 128490.20],
    ],
];

// Support & Rihana AI Handover Tickets
$nvOpsTickets = [
    [
        'id' => 'SUP-882', 'subject' => 'Wallet debited for 20 GB Airtel data, bundle not received', 'customer' => 'Kofi Mensah', 'channel' => 'Rihana handover',
        'assignee' => 'Unassigned', 'priority' => 'Urgent', 'status' => 'Open', 'sla_due' => '12m left', 'order_id' => 'ORD-010284',
        'rihana_summary' => 'Verified $8.40 was debited from Agent float / wallet for Airtel NG 20 GB (+234 802 *** 8810). Reloadly status is still Pending carrier confirmation.',
        'messages' => [
            ['from' => 'Kofi Mensah', 'role' => 'customer', 'time' => '11:46 UTC', 'body' => 'Hello, I subscribed for 20 GB Airtel data for my customer (+234 802 *** 8810). My wallet was already debited $8.40, but the data has not dropped.'],
            ['from' => 'Rihana AI',   'role' => 'bot',      'time' => '11:46 UTC', 'body' => 'I checked ORD-010284 and confirmed $8.40 was debited while Reloadly is still waiting on the carrier callback. Connecting you to an Ops agent now so we can verify or refund safely.'],
        ],
    ],
    [
        'id' => 'SUP-880', 'subject' => 'Paid for Europe 10 GB eSIM, QR code not received', 'customer' => 'Ada Okafor', 'channel' => 'Rihana handover',
        'assignee' => 'Omar Haddad', 'priority' => 'High', 'status' => 'Open', 'sla_due' => '1h 12m left', 'order_id' => 'ORD-010292',
        'rihana_summary' => 'Verified $24.00 card payment captured via Paystack. eSIM Go provisioning hit HTTP 504 timeout before QR code generation.',
        'messages' => [
            ['from' => 'Ada Okafor',  'role' => 'customer', 'time' => '11:32 UTC', 'body' => 'Hi, I paid $24 for my Europe 10 GB eSIM about 30 minutes ago and my card was charged, but I still have no QR code in my email or dashboard. I fly tonight.'],
            ['from' => 'Rihana AI',   'role' => 'bot',      'time' => '11:32 UTC', 'body' => 'I confirmed your payment for ORD-010292 succeeded and flagged the provisioning timeout to our Operations Desk as High priority.'],
            ['from' => 'Omar Haddad', 'role' => 'agent',    'time' => '11:39 UTC', 'body' => 'Hi Ada, I am on this right now. Checking eSIM Go status so we can issue your QR code immediately without double-charging you.'],
        ],
    ],
    [
        'id' => 'SUP-881', 'subject' => 'MTN airtime delayed after timeout', 'customer' => 'Nimbus Labs', 'channel' => 'Rihana handover',
        'assignee' => 'Unassigned', 'priority' => 'Urgent', 'status' => 'Open', 'sla_due' => '18m left', 'order_id' => 'ORD-010294',
        'rihana_summary' => 'Bot confirmed HTTP timeout on Reloadly. Could not verify delivery; escalated safely to Ops.',
        'messages' => [
            ['from' => 'Nimbus Labs', 'role' => 'customer', 'time' => '11:44 UTC', 'body' => 'Our live API call for ORD-010294 timed out. Should we retry it on our end?'],
            ['from' => 'Rihana AI',   'role' => 'bot',      'time' => '11:44 UTC', 'body' => 'Please do not retry yet. I escalated this order to our Operations team to check carrier status first.'],
        ],
    ],
    [
        'id' => 'SUP-879', 'subject' => 'Refund status for PlayStation batch', 'customer' => 'Brightpath Retail', 'channel' => 'Web portal',
        'assignee' => 'Omar Haddad', 'priority' => 'Normal', 'status' => 'Escalated', 'sla_due' => '3h 40m left', 'order_id' => 'ORD-010291',
        'rihana_summary' => 'Merchant requested immediate refund for 2 failed rows in BAT-2091.',
        'messages' => [
            ['from' => 'Brightpath Retail', 'role' => 'customer', 'time' => '11:20 UTC', 'body' => 'Rows 4 and 9 failed with supplier 503. Please credit our wallet.'],
        ],
    ],
    [
        'id' => 'SUP-878', 'subject' => 'How to whitelist new production IP', 'customer' => 'Coral Media', 'channel' => 'Email',
        'assignee' => 'Unassigned', 'priority' => 'Normal', 'status' => 'Open', 'sla_due' => '16h left', 'order_id' => '',
        'rihana_summary' => '',
        'messages' => [
            ['from' => 'Coral Media', 'role' => 'customer', 'time' => '10:15 UTC', 'body' => 'Where do we update our server IP allowlist after migrating hosting?'],
        ],
    ],
];

// Disputes & SLA Settings
$nvOpsDisputes = [
    ['id' => 'DSP-301', 'order_id' => 'ORD-010293', 'customer' => 'Northstar Trading', 'amount_usd' => 100.00, 'reason' => 'Code invalid / region mismatch', 'deadline' => '2026-12-30', 'status' => 'Open'],
    ['id' => 'DSP-302', 'order_id' => 'ORD-010283', 'customer' => 'Samir Patel',       'amount_usd' => 28.00,  'reason' => 'Duplicate charge inquiry',       'deadline' => '2027-01-02', 'status' => 'Resolved'],
];

$nvOpsSla = [
    'urgent_minutes' => 30,
    'high_hours'     => 4,
    'normal_hours'   => 24,
    'auto_assign'    => true,
];

// Provider Health Board & Incidents
$nvOpsProviders = [
    ['id' => 'reloadly',    'name' => 'Reloadly',     'category' => 'Airtime, Data & Gift cards', 'success_rate' => 97.8, 'p95_ms' => 1240, 'balance_usd' => 18420.00, 'status' => 'Degraded', 'circuit' => 'Half-open'],
    ['id' => 'esim_go',     'name' => 'eSIM Go',      'category' => 'Travel eSIM',                'success_rate' => 96.4, 'p95_ms' => 1890, 'balance_usd' => 9150.00,  'status' => 'Degraded', 'circuit' => 'Closed'],
    ['id' => 'dt_one',      'name' => 'DT One',       'category' => 'Airtime & Data',             'success_rate' => 99.1, 'p95_ms' => 680,  'balance_usd' => 14200.00, 'status' => 'Healthy',  'circuit' => 'Closed'],
    ['id' => 'tillo',       'name' => 'Tillo',        'category' => 'Gift cards & Gaming',        'success_rate' => 99.4, 'p95_ms' => 540,  'balance_usd' => 22600.00, 'status' => 'Healthy',  'circuit' => 'Closed'],
    ['id' => 'dingconnect', 'name' => 'DingConnect',  'category' => 'Airtime & Data',             'success_rate' => 99.6, 'p95_ms' => 490,  'balance_usd' => 7800.00,  'status' => 'Healthy',  'circuit' => 'Closed'],
    ['id' => 'vtpass',      'name' => 'VTpass',       'category' => 'Utility Bills (NG)',         'success_rate' => 98.7, 'p95_ms' => 1120, 'balance_usd' => 4650.00,  'status' => 'Healthy',  'circuit' => 'Closed'],
    ['id' => 'airalo',      'name' => 'Airalo',       'category' => 'Travel eSIM',                'success_rate' => 99.5, 'p95_ms' => 810,  'balance_usd' => 6300.00,  'status' => 'Healthy',  'circuit' => 'Closed'],
];

$nvOpsIncidents = [
    ['id' => 'INC-402', 'provider' => 'Reloadly', 'severity' => 'Major', 'status' => 'Investigating', 'title' => 'Elevated timeout rate on MTN Nigeria route', 'started' => '2026-12-28T11:25:00Z', 'impact' => '3 orders queued for status check'],
    ['id' => 'INC-401', 'provider' => 'eSIM Go',  'severity' => 'Minor', 'status' => 'Monitoring',    'title' => 'Intermittent HTTP 504 on Europe regional QR', 'started' => '2026-12-28T10:50:00Z', 'impact' => 'Auto-failover to Airalo prepared'],
];

// Routing Rules & Provider Logs
$nvOpsRouting = [
    ['id' => 'RT-01', 'service' => 'Airtime (NG)',        'primary' => 'Reloadly',     'secondary' => 'DT One',          'standby' => 'DingConnect',    'rule' => 'After 2 status checks', 'version' => 'v14', 'options' => ['Reloadly', 'DT One', 'DingConnect', 'None']],
    ['id' => 'RT-02', 'service' => 'Mobile data (GH)',    'primary' => 'DingConnect',  'secondary' => 'Reloadly',        'standby' => 'None',           'rule' => 'After 2 status checks', 'version' => 'v8',  'options' => ['DingConnect', 'Reloadly', 'DT One', 'None']],
    ['id' => 'RT-03', 'service' => 'Gift cards (Global)', 'primary' => 'Tillo',        'secondary' => 'Reloadly',        'standby' => 'Internal Vault', 'rule' => 'After 1 stock miss',    'version' => 'v11', 'options' => ['Tillo', 'Reloadly', 'Internal Vault', 'None']],
    ['id' => 'RT-04', 'service' => 'eSIM (Global)',       'primary' => 'eSIM Go',      'secondary' => 'Airalo',          'standby' => 'None',           'rule' => 'After 2 status checks', 'version' => 'v6',  'options' => ['eSIM Go', 'Airalo', 'None']],
    ['id' => 'RT-05', 'service' => 'Bills (NG)',          'primary' => 'VTpass',       'secondary' => 'None',            'standby' => 'None',           'rule' => 'Manual review only',    'version' => 'v5',  'options' => ['VTpass', 'None']],
];

$nvOpsProviderLogs = [
    ['id' => 'PLG-901', 'provider' => 'Reloadly',    'endpoint' => 'POST /topups',           'http' => 504, 'latency_ms' => 14820, 'ref' => 'ORD-010294', 'time_utc' => '2026-12-28T11:42:16Z'],
    ['id' => 'PLG-900', 'provider' => 'eSIM Go',     'endpoint' => 'POST /orders/esim',      'http' => 504, 'latency_ms' => 12140, 'ref' => 'ORD-010292', 'time_utc' => '2026-12-28T11:29:12Z'],
    ['id' => 'PLG-899', 'provider' => 'Tillo',       'endpoint' => 'POST /v2/digital/issue', 'http' => 503, 'latency_ms' => 840,   'ref' => 'ORD-010291', 'time_utc' => '2026-12-28T11:18:02Z'],
    ['id' => 'PLG-898', 'provider' => 'DingConnect', 'endpoint' => 'POST /SendTransfer',     'http' => 200, 'latency_ms' => 510,   'ref' => 'ORD-010289', 'time_utc' => '2026-12-28T11:02:01Z'],
    ['id' => 'PLG-897', 'provider' => 'Airalo',      'endpoint' => 'POST /v2/orders',        'http' => 200, 'latency_ms' => 940,   'ref' => 'ORD-010287', 'time_utc' => '2026-12-28T10:34:01Z'],
];

// Immutable Operations Audit Log
$nvOpsAuditLog = [
    ['id' => 'AUD-704', 'actor' => 'Omar Haddad', 'role' => 'Supervisor',         'action' => 'STATUS_CHECK',   'target' => 'ORD-010291', 'reason' => 'Confirmed Tillo 503 stock outage before refund routing', 'time_utc' => '2026-12-28T11:20:10Z'],
    ['id' => 'AUD-703', 'actor' => 'Lina Brooks', 'role' => 'Finance operations', 'action' => 'FIN_SUBMIT',     'target' => 'FIN-501',    'reason' => 'Submitted weekly Brightpath settlement for 4-eyes sign-off', 'time_utc' => '2026-12-28T11:10:00Z'],
    ['id' => 'AUD-702', 'actor' => 'Omar Haddad', 'role' => 'Supervisor',         'action' => 'ORDER_REVERSED', 'target' => 'ORD-010283', 'reason' => 'Customer requested cancellation prior to QR activation', 'time_utc' => '2026-12-28T09:20:00Z'],
    ['id' => 'AUD-701', 'actor' => 'Omar Haddad', 'role' => 'Supervisor',         'action' => 'ROUTING_SAVED',  'target' => 'RT-01',      'reason' => 'Moved DT One to secondary during Reloadly peak latency', 'time_utc' => '2026-12-28T08:05:00Z'],
];

// 24h Fulfilment Outcomes Chart Series (00:00 - 21:00 UTC)
$nvOpsHourly = [
    ['hour' => '00', 'delivered' => 120, 'pending' => 4,  'failed' => 1],
    ['hour' => '03', 'delivered' => 80,  'pending' => 2,  'failed' => 0],
    ['hour' => '06', 'delivered' => 140, 'pending' => 6,  'failed' => 2],
    ['hour' => '09', 'delivered' => 320, 'pending' => 12, 'failed' => 3],
    ['hour' => '12', 'delivered' => 410, 'pending' => 15, 'failed' => 4],
    ['hour' => '15', 'delivered' => 380, 'pending' => 11, 'failed' => 2],
    ['hour' => '18', 'delivered' => 450, 'pending' => 9,  'failed' => 3],
    ['hour' => '21', 'delivered' => 300, 'pending' => 6,  'failed' => 1],
];

// Dynamically Reconciled Queue Counts (ZERO hardcoded drift)
$nvOpsQueueCounts = [
    'pending'        => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Pending')),
    'unknown'        => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Unknown')),
    'timeouts'       => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Timeout')),
    'manual'         => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Manual')),
    'failed'         => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Failed')),
    'refunds'        => count(array_filter($nvOpsFinanceQueue, static fn(array $f): bool => $f['kind'] === 'refund')),
    'dual_approvals' => count(array_filter($nvOpsFinanceQueue, static fn(array $f): bool => $f['kind'] === 'dual_approval')),
    'unassigned'     => count(array_filter($nvOpsTickets,      static fn(array $k): bool => $k['assignee'] === 'Unassigned')),
    'handovers'      => count(array_filter($nvOpsTickets,      static fn(array $k): bool => $k['channel'] === 'Rihana handover')),
    'incidents_open' => count(array_filter($nvOpsIncidents,    static fn(array $i): bool => $i['status'] !== 'Resolved')),
    'total_txns'     => count($nvOpsTransactions),
    'delivered'      => count(array_filter($nvOpsTransactions, static fn(array $t): bool => $t['status'] === 'Delivered')),
];

// Bell Alerts & Notifications
$nvOpsNotifs = [
    ['id' => 'ONF-101', 'cat' => 'fulfilment', 'tone' => 'orange',  'href' => 'index.php?page=fulfilment&tab=unknown',       'title' => '2 orders in Unknown status need checks',      'msg' => 'Run provider status checks on ORD-010294 and ORD-010286 before any retry.', 'ref' => 'ORD-010294', 'time' => '5 mins ago',  'unread' => true],
    ['id' => 'ONF-102', 'cat' => 'support',    'tone' => 'violet',  'href' => 'index.php?page=inbox&tab=handover',           'title' => 'Rihana escalated SUP-881 (Urgent)',           'msg' => 'Nimbus Labs asked whether to retry timed-out airtime order ORD-010294.',     'ref' => 'SUP-881',    'time' => '8 mins ago',  'unread' => true],
    ['id' => 'ONF-103', 'cat' => 'providers',  'tone' => 'amber',   'href' => 'index.php?page=providers',                    'title' => 'Reloadly circuit moved to Half-open',         'msg' => 'p95 latency rose to 1,240ms on MTN Nigeria routes.',                         'ref' => 'INC-402',    'time' => '22 mins ago', 'unread' => true],
    ['id' => 'ONF-104', 'cat' => 'finance',    'tone' => 'blue',    'href' => 'index.php?page=approvals&tab=dual_approval',  'title' => 'Dual approval requested for FIN-501',         'msg' => 'Lina Brooks submitted Brightpath settlement ($6,420.00) for second sign-off.','ref' => 'FIN-501',   'time' => '24 mins ago', 'unread' => false],
    ['id' => 'ONF-105', 'cat' => 'fulfilment', 'tone' => 'emerald', 'href' => 'index.php?page=codes&tab=batches',            'title' => 'Batch BAT-2089 completed (42/42)',            'msg' => 'Northstar Trading employee rewards delivered cleanly.',                      'ref' => 'BAT-2089',   'time' => 'Yesterday',   'unread' => false],
];

// Shared Security Module Config (Phase 4)
$nvOpsSecurity = [
    'totp_key'       => 'NSVR-OPSX-8824-OMAR',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit Operations PIN confirms dual approvals, code reveals, and provider routing changes.',
    'devices'        => [
        ['id' => 'DEV-O01', 'name' => 'Chrome on Windows · Ops Workstation', 'loc' => 'Dubai, AE', 'seen' => 'Active now',  'current' => true],
        ['id' => 'DEV-O02', 'name' => 'Safari on iPhone 15 Pro',             'loc' => 'Dubai, AE', 'seen' => '1 hour ago',  'current' => false],
    ],
    'sessions'       => [
        ['id' => 'SES-O01', 'user' => 'Omar Haddad (' . $nvOpsRole['label'] . ')', 'role' => $nvOpsRole['label'], 'ip' => '185.44.12.90', 'seen' => 'Active now'],
    ],
    'api'            => [
        'endpoint_base' => $nvOpsApi['endpoint_base'],
        'csrf_header'   => $nvOpsApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvOpsApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvOpsApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvOpsApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvOpsApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvOpsApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvOpsApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvOpsApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvOpsApi['routes']['security.signout_others']['path'],
        ],
    ],
];

// Single SSR Getter Layer (every page hydrates strictly via nv_ops_get_*())
if (!function_exists('nv_ops_get_profile')) {
    function nv_ops_get_profile(): array { global $nvOpsProfile, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['profile.get']['path'], $nvOpsProfile); }
}
if (!function_exists('nv_ops_get_queue_counts')) {
    function nv_ops_get_queue_counts(): array {
        global $nvOpsQueueCounts, $nvOpsApi;
        $res = (array) nv_ops_api_fetch($nvOpsApi['routes']['overview.get']['path'], $nvOpsQueueCounts);
        return (isset($res['counts']) && is_array($res['counts'])) ? (array) $res['counts'] : $res;
    }
}
if (!function_exists('nv_ops_get_hourly')) {
    function nv_ops_get_hourly(): array {
        global $nvOpsHourly, $nvOpsApi;
        $res = (array) nv_ops_api_fetch($nvOpsApi['routes']['overview.get']['path'], $nvOpsHourly);
        return (isset($res['hourly']) && is_array($res['hourly'])) ? (array) $res['hourly'] : $res;
    }
}
if (!function_exists('nv_ops_get_transactions')) {
    function nv_ops_get_transactions(): array { global $nvOpsTransactions, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['monitor.list']['path'], $nvOpsTransactions); }
}
if (!function_exists('nv_ops_get_codes')) {
    function nv_ops_get_codes(): array { global $nvOpsCodes, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['codes.list']['path'], $nvOpsCodes); }
}
if (!function_exists('nv_ops_get_batches')) {
    function nv_ops_get_batches(): array { global $nvOpsBatches, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['batches.list']['path'], $nvOpsBatches); }
}
if (!function_exists('nv_ops_get_finance_queue')) {
    function nv_ops_get_finance_queue(): array { global $nvOpsFinanceQueue, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['approvals.list']['path'], $nvOpsFinanceQueue); }
}
if (!function_exists('nv_ops_get_reconciliation')) {
    function nv_ops_get_reconciliation(): array { global $nvOpsReconciliation, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['reconciliation.list']['path'], $nvOpsReconciliation); }
}
if (!function_exists('nv_ops_get_tickets')) {
    function nv_ops_get_tickets(): array { global $nvOpsTickets, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['tickets.list']['path'], $nvOpsTickets); }
}
if (!function_exists('nv_ops_get_disputes')) {
    function nv_ops_get_disputes(): array { global $nvOpsDisputes, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['disputes.list']['path'], $nvOpsDisputes); }
}
if (!function_exists('nv_ops_get_sla')) {
    function nv_ops_get_sla(): array { global $nvOpsSla, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['sla.get']['path'], $nvOpsSla); }
}
if (!function_exists('nv_ops_get_providers')) {
    function nv_ops_get_providers(): array { global $nvOpsProviders, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['providers.list']['path'], $nvOpsProviders); }
}
if (!function_exists('nv_ops_get_incidents')) {
    function nv_ops_get_incidents(): array { global $nvOpsIncidents, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['incidents.list']['path'], $nvOpsIncidents); }
}
if (!function_exists('nv_ops_get_routing')) {
    function nv_ops_get_routing(): array { global $nvOpsRouting, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['routing.list']['path'], $nvOpsRouting); }
}
if (!function_exists('nv_ops_get_provider_logs')) {
    function nv_ops_get_provider_logs(): array { global $nvOpsProviderLogs, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['provider_logs.list']['path'], $nvOpsProviderLogs); }
}
if (!function_exists('nv_ops_get_audit_log')) {
    function nv_ops_get_audit_log(): array { global $nvOpsAuditLog, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['audit.list']['path'], $nvOpsAuditLog); }
}
if (!function_exists('nv_ops_get_notifications')) {
    function nv_ops_get_notifications(): array { global $nvOpsNotifs, $nvOpsApi; return (array) nv_ops_api_fetch($nvOpsApi['routes']['notifications.list']['path'], $nvOpsNotifs); }
}
