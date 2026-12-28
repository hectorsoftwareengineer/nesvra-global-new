<?php

declare(strict_types=1);
/**
 * Developer Workspace Single Source of Truth Data Store (app/developer/partials/developer-data.php)
 * Keeps Nimbus Labs API requests, error rates, p95 latency, checklist, apps, sandbox/live keys,
 * webhooks, deliveries, request logs, usage invoices, team/audit, alerts, security, and support
 * mathematically reconciled across all Developer pages.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvDevApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        'overview.snapshot'        => ['method' => 'GET',  'path' => '/api/developer/overview'],
        'checklist.toggle'         => ['method' => 'POST', 'path' => '/api/developer/checklist/toggle'],
        'checklist.reset'          => ['method' => 'POST', 'path' => '/api/developer/checklist/reset'],
        'apps.create'              => ['method' => 'POST', 'path' => '/api/developer/apps'],
        'apps.update'              => ['method' => 'POST', 'path' => '/api/developer/apps/update'],
        'apps.toggle_status'       => ['method' => 'POST', 'path' => '/api/developer/apps/status'],
        'keys.create'              => ['method' => 'POST', 'path' => '/api/developer/keys'],
        'keys.rotate'              => ['method' => 'POST', 'path' => '/api/developer/keys/rotate'],
        'keys.revoke'              => ['method' => 'POST', 'path' => '/api/developer/keys/revoke'],
        'ip_allowlist.add'         => ['method' => 'POST', 'path' => '/api/developer/ip-allowlist'],
        'ip_allowlist.remove'      => ['method' => 'POST', 'path' => '/api/developer/ip-allowlist/remove'],
        'production.request'       => ['method' => 'POST', 'path' => '/api/developer/production-access'],
        'webhooks.create'          => ['method' => 'POST', 'path' => '/api/developer/webhooks'],
        'webhooks.toggle'          => ['method' => 'POST', 'path' => '/api/developer/webhooks/status'],
        'webhooks.delete'          => ['method' => 'POST', 'path' => '/api/developer/webhooks/delete'],
        'webhooks.rotate_secret'   => ['method' => 'POST', 'path' => '/api/developer/webhooks/rotate-secret'],
        'webhooks.ping'            => ['method' => 'POST', 'path' => '/api/developer/webhooks/ping'],
        'webhooks.retry_delivery'  => ['method' => 'POST', 'path' => '/api/developer/webhooks/deliveries/retry'],
        'console.execute'          => ['method' => 'POST', 'path' => '/api/developer/console/execute'],
        'logs.export'              => ['method' => 'POST', 'path' => '/api/developer/logs/export'],
        'team.invite'              => ['method' => 'POST', 'path' => '/api/developer/team/invite'],
        'team.update_role'         => ['method' => 'POST', 'path' => '/api/developer/team/role'],
        'team.revoke'              => ['method' => 'POST', 'path' => '/api/developer/team/revoke'],
        'billing.pay_invoice'      => ['method' => 'POST', 'path' => '/api/developer/billing/invoices/pay'],
        'billing.export'           => ['method' => 'POST', 'path' => '/api/developer/billing/export'],
        'billing.topup'            => ['method' => 'POST', 'path' => '/api/developer/billing/wallet/topup'],
        'billing.save_autopay'     => ['method' => 'POST', 'path' => '/api/developer/billing/autopay'],
        'billing.change_plan'      => ['method' => 'POST', 'path' => '/api/developer/billing/plan'],
        'notifications.mark_read'  => ['method' => 'POST', 'path' => '/api/developer/notifications/read'],
        'notifications.mark_all'   => ['method' => 'POST', 'path' => '/api/developer/notifications/read-all'],
        'security.update_2fa'      => ['method' => 'POST', 'path' => '/api/developer/security/2fa'],
        'security.send_otp'        => ['method' => 'POST', 'path' => '/api/developer/security/otp'],
        'security.reset_password'  => ['method' => 'POST', 'path' => '/api/developer/security/password'],
        'security.reset_pin'       => ['method' => 'POST', 'path' => '/api/developer/security/pin'],
        'security.toggle_alerts'   => ['method' => 'POST', 'path' => '/api/developer/security/alerts'],
        'security.revoke_device'   => ['method' => 'POST', 'path' => '/api/developer/security/devices/revoke'],
        'security.signout_session' => ['method' => 'POST', 'path' => '/api/developer/security/sessions/signout'],
        'security.signout_others'  => ['method' => 'POST', 'path' => '/api/developer/security/sessions/signout-others'],
        'support.create_ticket'    => ['method' => 'POST', 'path' => '/api/developer/support/tickets'],
        'support.reply_ticket'     => ['method' => 'POST', 'path' => '/api/developer/support/reply'],
        'support.update_status'    => ['method' => 'POST', 'path' => '/api/developer/support/status'],
    ],
];

if (!function_exists('nv_dev_api_fetch')) {
    function nv_dev_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvDevApi;
        $base = rtrim((string) ($nvDevApi['server_base'] ?? ''), '/');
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

$nvDevProfile = [
    'org'            => 'Nimbus Labs',
    'owner'          => 'Tobi Adeyemi',
    'role'           => 'Owner · Sandbox',
    'email'          => 'dev@nimbuslabs.example',
    'phone'          => '+234 809 555 0177',
    'country'        => 'Nigeria',
    'env'            => 'Sandbox',
    'plan'           => 'Growth API',
    'prod_status'    => 'Not requested',
    'rate_limit_rpm' => 600,
    'monthly_quota'  => 250000,
    'overage_per_1k' => 0.45,
];

$nvDevDefaultCountry = nv_platform_country_code((string) ($nvDevProfile['country'] ?? 'Nigeria'), 'NG');
$nvDevCountryWalletMap = [
    'NG' => 'NGN',
    'GH' => 'GHS',
    'KE' => 'KES',
    'GB' => 'GBP',
    'US' => 'USD',
];
$nvDevDefaultWallet = $nvDevCountryWalletMap[$nvDevDefaultCountry] ?? 'USD';

$nvDevWallets = nv_get_wallets(10.0);
$nvDevTotalUsd = nv_wallets_usd_total($nvDevWallets);

// Reconciled 14-day API usage series (Nov 12 - Nov 25, 2026)
$nvDevDailyUsage = [
    ['date' => 'Nov 12', 'requests' => 2100, 'errors' => 20, 'p95_ms' => 212],
    ['date' => 'Nov 13', 'requests' => 2400, 'errors' => 31, 'p95_ms' => 205],
    ['date' => 'Nov 14', 'requests' => 2250, 'errors' => 18, 'p95_ms' => 198],
    ['date' => 'Nov 15', 'requests' => 3100, 'errors' => 40, 'p95_ms' => 219],
    ['date' => 'Nov 16', 'requests' => 3500, 'errors' => 25, 'p95_ms' => 194],
    ['date' => 'Nov 17', 'requests' => 2900, 'errors' => 22, 'p95_ms' => 189],
    ['date' => 'Nov 18', 'requests' => 3800, 'errors' => 38, 'p95_ms' => 201],
    ['date' => 'Nov 19', 'requests' => 4100, 'errors' => 41, 'p95_ms' => 196],
    ['date' => 'Nov 20', 'requests' => 3900, 'errors' => 30, 'p95_ms' => 188],
    ['date' => 'Nov 21', 'requests' => 4300, 'errors' => 35, 'p95_ms' => 191],
    ['date' => 'Nov 22', 'requests' => 4600, 'errors' => 44, 'p95_ms' => 195],
    ['date' => 'Nov 23', 'requests' => 4200, 'errors' => 29, 'p95_ms' => 179],
    ['date' => 'Nov 24', 'requests' => 4700, 'errors' => 37, 'p95_ms' => 186],
    ['date' => 'Nov 25', 'requests' => 4812, 'errors' => 39, 'p95_ms' => 184],
];

// Derive all overview KPIs directly from $nvDevDailyUsage (zero hardcoded drift)
$__today = $nvDevDailyUsage[count($nvDevDailyUsage) - 1];
$__prev  = $nvDevDailyUsage[count($nvDevDailyUsage) - 2];
$__sum14Req = array_sum(array_column($nvDevDailyUsage, 'requests'));
$__sum14Err = array_sum(array_column($nvDevDailyUsage, 'errors'));
$nvDevMetrics = [
    'requests_today'     => (int) $__today['requests'],
    'requests_yesterday' => (int) $__prev['requests'],
    'requests_delta_pct' => $__prev['requests'] > 0 ? round((($__today['requests'] - $__prev['requests']) / $__prev['requests']) * 100, 1) : 0.0,
    'errors_today'       => (int) $__today['errors'],
    'error_rate_today'   => $__today['requests'] > 0 ? round(($__today['errors'] / $__today['requests']) * 100, 2) : 0.0,
    'p95_ms_today'       => (int) $__today['p95_ms'],
    'requests_14d'       => (int) $__sum14Req,
    'errors_14d'         => (int) $__sum14Err,
    'error_rate_14d'     => $__sum14Req > 0 ? round(($__sum14Err / $__sum14Req) * 100, 2) : 0.0,
    'monthly_used'       => (int) $__sum14Req + 41288, // Reconciled 30d window
];

// 9-step Go-Live Integration Checklist (synced across overview.php and checklist.php)
$nvDevChecklist = [
    ['id' => 'ck-app',      'title' => 'Create a sandbox application',                  'sub' => 'Register an app under Apps & credentials to obtain scoped keys.',   'page' => 'apps',     'tab' => 'apps',       'done' => true,  'category' => 'Setup',       'required' => true],
    ['id' => 'ck-secret',   'title' => 'Store secret keys on your server only',         'sub' => 'Never expose nv_test_ or nv_live_ keys in browsers or mobile apps.','page' => 'apps',     'tab' => 'keys',       'done' => true,  'category' => 'Setup',       'required' => true],
    ['id' => 'ck-cat',      'title' => 'List the catalogue for one country',            'sub' => 'Call GET /v1/catalogue/products?country=NG from the sandbox.',      'page' => 'console',  'tab' => '',           'done' => true,  'category' => 'Testing',     'required' => true],
    ['id' => 'ck-order',    'title' => 'Create a test order with an Idempotency-Key',   'sub' => 'Execute POST /v1/orders safely without risking duplicate charges.', 'page' => 'console',  'tab' => '',           'done' => true,  'category' => 'Testing',     'required' => true],
    ['id' => 'ck-pending',  'title' => 'Handle pending and unknown results',            'sub' => 'Poll GET /v1/orders/{id} before initiating any retry attempt.',     'page' => 'console',  'tab' => '',           'done' => false, 'category' => 'Testing',     'required' => true],
    ['id' => 'ck-webhook',  'title' => 'Add an HTTPS webhook endpoint',                 'sub' => 'Subscribe to order.completed, order.failed, and payout.paid.',      'page' => 'webhooks', 'tab' => 'endpoints',  'done' => false, 'category' => 'Reliability', 'required' => true],
    ['id' => 'ck-hmac',     'title' => 'Verify webhook HMAC-SHA256 signatures',         'sub' => 'Validate X-Nesvra-Signature and timestamp header before handling.', 'page' => 'docs',     'tab' => '',           'done' => false, 'category' => 'Reliability', 'required' => true],
    ['id' => 'ck-ratelimit','title' => 'Handle 429 rate limits with backoff',           'sub' => 'Respect Retry-After headers when approaching 600 req/min.',         'page' => 'logs',     'tab' => 'usage',      'done' => false, 'category' => 'Reliability', 'required' => false],
    ['id' => 'ck-prod',     'title' => 'Submit production access request',              'sub' => 'Share expected volume and use case for compliance review.',         'page' => 'apps',     'tab' => 'production', 'done' => false, 'category' => 'Go-live',     'required' => true],
];

$nvDevChecklistDone  = count(array_filter($nvDevChecklist, static fn(array $c): bool => !empty($c['done'])));
$nvDevChecklistTotal = count($nvDevChecklist);

// Applications
$nvDevApps = [
    ['id' => 'APP-201', 'name' => 'Storefront Checkout',  'env' => 'Sandbox', 'scopes' => ['catalogue.read', 'orders.write', 'webhooks.read'], 'rpm' => 300, 'req_24h' => 2840, 'status' => 'Active', 'created' => 'Sep 14, 2026'],
    ['id' => 'APP-202', 'name' => 'Rewards Engine',       'env' => 'Sandbox', 'scopes' => ['catalogue.read', 'orders.write'],                  'rpm' => 200, 'req_24h' => 1420, 'status' => 'Active', 'created' => 'Oct 08, 2026'],
    ['id' => 'APP-203', 'name' => 'Mobile Top-up Worker', 'env' => 'Sandbox', 'scopes' => ['recharge.write', 'esim.read'],                     'rpm' => 100, 'req_24h' => 552,  'status' => 'Paused', 'created' => 'Nov 02, 2026'],
];

// API Keys (masked prefix only; full secrets shown once on create/rotate)
$nvDevApiKeys = [
    ['id' => 'KEY-901', 'app' => 'Storefront Checkout',  'label' => 'Primary server key', 'env' => 'Sandbox', 'prefix' => 'nv_test_91a8...4f2c', 'scopes' => 'catalogue.read, orders.write', 'created' => 'Sep 14, 2026', 'last_used' => '2 mins ago',  'status' => 'Active'],
    ['id' => 'KEY-902', 'app' => 'Rewards Engine',       'label' => 'CI pipeline runner', 'env' => 'Sandbox', 'prefix' => 'nv_test_38d1...8b9e', 'scopes' => 'catalogue.read, orders.write', 'created' => 'Oct 08, 2026', 'last_used' => '18 mins ago', 'status' => 'Active'],
    ['id' => 'KEY-903', 'app' => 'Mobile Top-up Worker', 'label' => 'Staging worker key', 'env' => 'Sandbox', 'prefix' => 'nv_test_72c4...1a0d', 'scopes' => 'recharge.write, esim.read',    'created' => 'Nov 02, 2026', 'last_used' => '2 days ago',  'status' => 'Active'],
    ['id' => 'KEY-904', 'app' => 'Storefront Checkout',  'label' => 'Backup rotated key', 'env' => 'Sandbox', 'prefix' => 'nv_test_14f0...9c3a', 'scopes' => 'catalogue.read',               'created' => 'Aug 01, 2026', 'last_used' => 'Oct 20, 2026','status' => 'Revoked'],
];

$nvDevIpAllowlist = [
    ['id' => 'IP-11', 'cidr' => '102.89.32.14/32', 'label' => 'Lagos primary NAT',   'added' => 'Sep 18, 2026', 'status' => 'Active'],
    ['id' => 'IP-12', 'cidr' => '52.214.18.0/24',  'label' => 'AWS eu-west-1 worker','added' => 'Oct 09, 2026', 'status' => 'Active'],
    ['id' => 'IP-13', 'cidr' => '197.210.52.9/32', 'label' => 'Staging bastion',     'added' => 'Nov 04, 2026', 'status' => 'Active'],
];

// Webhooks & Delivery History
$nvDevWebhooks = [
    ['id' => 'WHK-401', 'url' => 'https://hooks.nimbuslabs.example/nesvra/orders',  'events' => ['order.completed', 'order.failed', 'order.pending'], 'secret_mask' => 'whsec_7a2f...91de', 'secret_full' => 'whsec_7a2f84c1b0e291de', 'status' => 'Active', 'success_rate' => 99.4, 'last_delivery' => '4 mins ago'],
    ['id' => 'WHK-402', 'url' => 'https://hooks.nimbuslabs.example/nesvra/payouts', 'events' => ['payout.paid', 'settlement.created'],                'secret_mask' => 'whsec_3d90...44ac', 'secret_full' => 'whsec_3d90c71aa2f144ac', 'status' => 'Active', 'success_rate' => 97.8, 'last_delivery' => '38 mins ago'],
    ['id' => 'WHK-403', 'url' => 'https://staging.nimbuslabs.example/events',       'events' => ['order.completed'],                                  'secret_mask' => 'whsec_9b12...60ef', 'secret_full' => 'whsec_9b12e45f810360ef', 'status' => 'Paused', 'success_rate' => 84.0, 'last_delivery' => '3 days ago'],
];

$nvDevWebhookDeliveries = [
    ['id' => 'EVT-7808', 'whk_id' => 'WHK-401', 'date' => 'Nov 25, 2:14 PM', 'event' => 'order.completed',    'http' => 200, 'attempt' => 1, 'duration' => 142, 'status' => 'Delivered', 'payload' => ['event' => 'order.completed', 'id' => 'EVT-7808', 'data' => ['order_id' => 'ORD-88241', 'amount_usd' => 50.00, 'status' => 'completed']], 'response' => '{"received":true}'],
    ['id' => 'EVT-7807', 'whk_id' => 'WHK-401', 'date' => 'Nov 25, 1:58 PM', 'event' => 'order.failed',       'http' => 500, 'attempt' => 3, 'duration' => 812, 'status' => 'Failed',    'payload' => ['event' => 'order.failed', 'id' => 'EVT-7807', 'data' => ['order_id' => 'ORD-88239', 'reason' => 'provider_timeout']], 'response' => '{"error":"upstream database timeout"}'],
    ['id' => 'EVT-7806', 'whk_id' => 'WHK-402', 'date' => 'Nov 25, 1:32 PM', 'event' => 'payout.paid',        'http' => 200, 'attempt' => 1, 'duration' => 118, 'status' => 'Delivered', 'payload' => ['event' => 'payout.paid', 'id' => 'EVT-7806', 'data' => ['payout_id' => 'PAY-1042', 'currency' => 'NGN', 'amount' => 450000]], 'response' => '{"ok":true}'],
    ['id' => 'EVT-7805', 'whk_id' => 'WHK-401', 'date' => 'Nov 25, 12:49 PM','event' => 'order.pending',      'http' => 200, 'attempt' => 1, 'duration' => 165, 'status' => 'Delivered', 'payload' => ['event' => 'order.pending', 'id' => 'EVT-7805', 'data' => ['order_id' => 'ORD-88235', 'status' => 'pending']], 'response' => '{"queued":true}'],
    ['id' => 'EVT-7804', 'whk_id' => 'WHK-403', 'date' => 'Nov 24, 6:10 PM', 'event' => 'order.completed',    'http' => 504, 'attempt' => 5, 'duration' => 5000,'status' => 'Failed',    'payload' => ['event' => 'order.completed', 'id' => 'EVT-7804', 'data' => ['order_id' => 'ORD-88210']], 'response' => 'Gateway Timeout'],
    ['id' => 'EVT-7803', 'whk_id' => 'WHK-402', 'date' => 'Nov 24, 4:02 PM', 'event' => 'settlement.created', 'http' => 200, 'attempt' => 1, 'duration' => 134, 'status' => 'Delivered', 'payload' => ['event' => 'settlement.created', 'id' => 'EVT-7803', 'data' => ['batch_id' => 'STL-442', 'net_usd' => 1280.40]], 'response' => '{"ok":true}'],
];

// API Request Logs (hydrated with realistic JSON payloads for Request Inspector modal)
$nvDevLogs = [
    [
        'id' => 'REQ-50912', 'date' => 'Nov 25, 2:18 PM', 'method' => 'POST', 'path' => '/v1/orders', 'status_code' => 201, 'duration' => 184, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => ['sku' => 'GC-AMZ-050', 'amount_usd' => 50.00, 'recipient' => 'buyer@nimbuslabs.example', 'idempotency_key' => 'idem_8f2a901b'],
        'res' => ['id' => 'ORD-88241', 'status' => 'completed', 'charged_usd' => 48.00, 'code_masked' => 'AMZN-****-8F2K'],
    ],
    [
        'id' => 'REQ-50911', 'date' => 'Nov 25, 2:15 PM', 'method' => 'GET',  'path' => '/v1/catalogue/products?country=NG', 'status_code' => 200, 'duration' => 62, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => ['query' => ['country' => 'NG', 'division' => 'gift-cards']],
        'res' => ['count' => 15, 'currency' => 'USD', 'items' => [['sku' => 'GC-AMZ-050', 'name' => 'Amazon Gift Card']]],
    ],
    [
        'id' => 'REQ-50910', 'date' => 'Nov 25, 2:09 PM', 'method' => 'POST', 'path' => '/v1/recharge/lookup', 'status_code' => 200, 'duration' => 94, 'key' => 'nv_test_72c4...1a0d', 'app' => 'Mobile Top-up Worker', 'ip' => '52.214.18.42',
        'req' => ['country' => 'NG', 'phone' => '+2348035510912'],
        'res' => ['valid' => true, 'operator' => ['id' => 'mtn-ng', 'name' => 'MTN Nigeria', 'confidence' => 0.99]],
    ],
    [
        'id' => 'REQ-50909', 'date' => 'Nov 25, 1:58 PM', 'method' => 'POST', 'path' => '/v1/orders', 'status_code' => 500, 'duration' => 812, 'key' => 'nv_test_38d1...8b9e', 'app' => 'Rewards Engine', 'ip' => '52.214.18.42',
        'req' => ['sku' => 'GM-PSN-050', 'amount_usd' => 50.00, 'idempotency_key' => 'idem_1c9e442d'],
        'res' => ['error' => ['code' => 'provider_timeout', 'message' => 'Supplier did not respond in time. Poll status before retrying.']],
    ],
    [
        'id' => 'REQ-50908', 'date' => 'Nov 25, 1:47 PM', 'method' => 'GET',  'path' => '/v1/esim/plans?scope=regional', 'status_code' => 200, 'duration' => 78, 'key' => 'nv_test_72c4...1a0d', 'app' => 'Mobile Top-up Worker', 'ip' => '52.214.18.42',
        'req' => ['query' => ['scope' => 'regional']],
        'res' => ['count' => 7, 'sample' => ['slug' => 'europe-10gb-30d', 'price_usd' => 14.50]],
    ],
    [
        'id' => 'REQ-50907', 'date' => 'Nov 25, 1:35 PM', 'method' => 'POST', 'path' => '/v1/bills/validate', 'status_code' => 422, 'duration' => 112, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => ['biller_id' => 'ikedc-ng', 'reference' => '04182'],
        'res' => ['error' => ['code' => 'invalid_reference', 'message' => 'Meter number must be at least 11 digits.']],
    ],
    [
        'id' => 'REQ-50906', 'date' => 'Nov 25, 1:22 PM', 'method' => 'GET',  'path' => '/v1/orders/ORD-88241', 'status_code' => 200, 'duration' => 48, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => ['path_param' => ['id' => 'ORD-88241']],
        'res' => ['id' => 'ORD-88241', 'status' => 'completed', 'delivered_at' => '2026-11-25T14:18:02Z'],
    ],
    [
        'id' => 'REQ-50905', 'date' => 'Nov 25, 12:59 PM','method' => 'POST', 'path' => '/v1/orders', 'status_code' => 429, 'duration' => 19, 'key' => 'nv_test_38d1...8b9e', 'app' => 'Rewards Engine', 'ip' => '197.210.52.9',
        'req' => ['sku' => 'AIR-MTN-NG', 'amount_usd' => 10.00],
        'res' => ['error' => ['code' => 'rate_limited', 'message' => 'Rate limit exceeded. Retry after 4 seconds.', 'retry_after' => 4]],
    ],
    [
        'id' => 'REQ-50904', 'date' => 'Nov 25, 12:41 PM','method' => 'GET',  'path' => '/v1/webhooks', 'status_code' => 200, 'duration' => 44, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => [],
        'res' => ['count' => 3, 'active' => 2],
    ],
    [
        'id' => 'REQ-50903', 'date' => 'Nov 25, 12:18 PM','method' => 'DELETE','path' => '/v1/webhooks/WHK-399', 'status_code' => 204, 'duration' => 56, 'key' => 'nv_test_91a8...4f2c', 'app' => 'Storefront Checkout', 'ip' => '102.89.32.14',
        'req' => ['path_param' => ['id' => 'WHK-399']],
        'res' => ['deleted' => true],
    ],
];

// API Component Health Status
$nvDevComponents = [
    ['name' => 'Authentication & OAuth', 'status' => 'Operational', 'uptime' => '99.99%', 'p95_ms' => 42],
    ['name' => 'Catalogue & Search API', 'status' => 'Operational', 'uptime' => '99.98%', 'p95_ms' => 64],
    ['name' => 'Orders & Fulfilment',    'status' => 'Operational', 'uptime' => '99.95%', 'p95_ms' => 184],
    ['name' => 'Webhooks Dispatcher',    'status' => 'Degraded',    'uptime' => '99.41%', 'p95_ms' => 410],
    ['name' => 'Sandbox Environment',    'status' => 'Operational', 'uptime' => '100.0%', 'p95_ms' => 76],
];

// Team Members, Role Matrix & Audit Log
$nvDevTeam = [
    ['id' => 'TM-01', 'name' => 'Tobi Adeyemi', 'email' => 'dev@nimbuslabs.example',     'role' => 'Owner',     'last_seen' => 'Active now',  'status' => 'Active'],
    ['id' => 'TM-02', 'name' => 'Kemi Balogun', 'email' => 'kemi@nimbuslabs.example',    'role' => 'Developer', 'last_seen' => '24 mins ago', 'status' => 'Active'],
    ['id' => 'TM-03', 'name' => 'Femi Olatunji','email' => 'femi@nimbuslabs.example',    'role' => 'Developer', 'last_seen' => '3 hours ago', 'status' => 'Active'],
    ['id' => 'TM-04', 'name' => 'Chidi Nwosu',  'email' => 'finance@nimbuslabs.example', 'role' => 'Billing',   'last_seen' => 'Yesterday',   'status' => 'Active'],
];

$nvDevRoleMatrix = [
    ['cap' => 'View logs, usage & API docs',       'owner' => true, 'dev' => true,  'billing' => true],
    ['cap' => 'Create apps & rotate sandbox keys', 'owner' => true, 'dev' => true,  'billing' => false],
    ['cap' => 'Configure webhooks & IP allowlist', 'owner' => true, 'dev' => true,  'billing' => false],
    ['cap' => 'Request production access',         'owner' => true, 'dev' => false, 'billing' => false],
    ['cap' => 'Manage team & pay usage invoices',  'owner' => true, 'dev' => false, 'billing' => true],
];

$nvDevAudit = [
    ['id' => 'AUD-308', 'date' => 'Nov 25, 1:10 PM', 'actor' => 'Tobi Adeyemi', 'action' => 'Created IP allowlist entry 197.210.52.9/32', 'ip' => '102.89.32.14', 'result' => 'Completed'],
    ['id' => 'AUD-307', 'date' => 'Nov 24, 5:44 PM', 'actor' => 'Kemi Balogun', 'action' => 'Rotated key nv_test_38d1...8b9e',             'ip' => '102.89.44.88', 'result' => 'Completed'],
    ['id' => 'AUD-306', 'date' => 'Nov 24, 2:15 PM', 'actor' => 'Femi Olatunji','action' => 'Paused webhook WHK-403 (staging)',            'ip' => '197.210.52.9', 'result' => 'Completed'],
    ['id' => 'AUD-305', 'date' => 'Nov 23, 11:02 AM','actor' => 'Chidi Nwosu',  'action' => 'Downloaded October usage invoice DEV-2026-10','ip' => '102.89.32.14', 'result' => 'Completed'],
];

// Developer API Subscription Plans (single source of truth for Billing & Plan Switching)
$nvDevPlans = [
    [
        'id'              => 'sandbox',
        'name'            => 'Sandbox Free',
        'price_usd'       => 0.00,
        'rpm'             => 60,
        'monthly_quota'   => 10000,
        'overage_per_1k'  => 0.00,
        'webhook_retries' => '3 retries (sandbox only)',
        'sla'             => 'Community docs',
        'tagline'         => 'Explore contracts, test edge cases, and build your proof of concept.',
        'features'        => [
            'Full sandbox API access (no real funds)',
            'All 6 simulated webhook & error scenarios',
            'Up to 2 team members & 2 sandbox apps',
            '7-day request log retention',
        ],
        'current'         => false,
    ],
    [
        'id'              => 'starter',
        'name'            => 'Starter API',
        'price_usd'       => 19.00,
        'rpm'             => 180,
        'monthly_quota'   => 75000,
        'overage_per_1k'  => 0.65,
        'webhook_retries' => '5 retries with backoff',
        'sla'             => '99.5% uptime target',
        'tagline'         => 'For early-stage apps launching gift cards, airtime, or eSIM sales.',
        'features'        => [
            'Sandbox + Live API credentials (nv_live_)',
            'HMAC-SHA256 signed webhook deliveries',
            'Up to 5 team members & 5 apps',
            '14-day request log retention',
        ],
        'current'         => false,
    ],
    [
        'id'              => 'growth',
        'name'            => 'Growth API',
        'price_usd'       => 49.00,
        'rpm'             => 600,
        'monthly_quota'   => 250000,
        'overage_per_1k'  => 0.45,
        'webhook_retries' => '7 retries + auto-dead-letter',
        'sla'             => '99.9% uptime SLA',
        'tagline'         => 'Production scale for fintechs, wallets, and high-volume platforms.',
        'features'        => [
            'Auto-deduct wallet billing & low-balance alerts',
            'CIDR IP allowlisting & 24h key rotation grace',
            'Up to 15 team members & unlimited apps',
            '30-day logs + CSV export & priority desk',
        ],
        'current'         => true,
    ],
    [
        'id'              => 'enterprise',
        'name'            => 'Enterprise API',
        'price_usd'       => 199.00,
        'rpm'             => 3000,
        'monthly_quota'   => 1500000,
        'overage_per_1k'  => 0.25,
        'webhook_retries' => '10 retries + replay queue',
        'sla'             => '99.99% uptime SLA',
        'tagline'         => 'Custom routing, dedicated throughput, and direct engineering Slack.',
        'features'        => [
            'Dedicated rate limits & custom volume pricing',
            'Multi-region failover & dedicated account engineer',
            'Unlimited team members, SSO & audit exports',
            '90-day searchable logs & compliance packs',
        ],
        'current'         => false,
    ],
];

// Developer Billing & Auto-Pay Preferences
$nvDevBillingPrefs = [
    'auto_deduct'          => true,
    'billing_wallet'       => $nvDevDefaultWallet,
    'low_balance_usd'      => 150.00,
    'next_billing_date'    => 'Dec 05, 2026',
    'est_7d_api_spend_usd' => 280.00,
];

// Canonical Sandbox Test Scenarios (shared by docs.php and console.php)
$nvDevSandboxScenarios = [
    [
        'id'       => 'happy_201',
        'label'    => 'Happy path (201)',
        'http'     => 201,
        'tone'     => 'good',
        'endpoint' => 'POST /v1/orders',
        'trigger'  => 'sku: "GC-AMZ-050", amount_usd: 50',
        'summary'  => 'Completes instantly and returns masked digital code.',
        'payload'  => [
            'sku'        => 'GC-AMZ-050',
            'amount_usd' => 50,
            'recipient'  => 'sandbox-buyer@nimbuslabs.example',
            'scenario'   => 'success',
        ],
        'headers'  => [],
        'webhook'  => [
            'event' => 'order.completed',
            'data'  => ['order_id' => 'ORD-SBX-201', 'sku' => 'GC-AMZ-050', 'status' => 'completed', 'amount_usd' => 50.00],
        ],
    ],
    [
        'id'       => 'pending_202',
        'label'    => 'Async pending (202)',
        'http'     => 202,
        'tone'     => 'warn',
        'endpoint' => 'POST /v1/orders',
        'trigger'  => 'scenario: "pending"',
        'summary'  => 'Returns 202 Accepted; poll GET /v1/orders/{id} or await webhook.',
        'payload'  => [
            'sku'        => 'GM-PSN-050',
            'amount_usd' => 50,
            'recipient'  => 'sandbox-async@nimbuslabs.example',
            'scenario'   => 'pending',
        ],
        'headers'  => [],
        'webhook'  => [
            'event' => 'order.completed',
            'data'  => ['order_id' => 'ORD-SBX-202', 'sku' => 'GM-PSN-050', 'status' => 'completed', 'note' => 'Resolved asynchronously after carrier confirmation'],
        ],
    ],
    [
        'id'       => 'insufficient_402',
        'label'    => 'Low wallet (402)',
        'http'     => 402,
        'tone'     => 'bad',
        'endpoint' => 'POST /v1/orders',
        'trigger'  => 'scenario: "insufficient_balance"',
        'summary'  => 'Simulates insufficient API wallet balance before debit.',
        'payload'  => [
            'sku'        => 'GC-APL-100',
            'amount_usd' => 100,
            'recipient'  => 'sandbox-lowbal@nimbuslabs.example',
            'scenario'   => 'insufficient_balance',
        ],
        'headers'  => [],
        'webhook'  => null,
    ],
    [
        'id'       => 'validation_422',
        'label'    => 'Validation error (422)',
        'http'     => 422,
        'tone'     => 'warn',
        'endpoint' => 'POST /v1/bills/validate',
        'trigger'  => 'reference: "0418"',
        'summary'  => 'Invalid meter reference triggers field-level 422 details.',
        'payload'  => [
            'biller_id' => 'ikedc-ng',
            'reference' => '0418',
        ],
        'headers'  => [],
        'webhook'  => null,
    ],
    [
        'id'       => 'ratelimit_429',
        'label'    => 'Rate limit (429)',
        'http'     => 429,
        'tone'     => 'warn',
        'endpoint' => 'POST /v1/orders',
        'trigger'  => 'scenario: "rate_limited"',
        'summary'  => 'Returns 429 with Retry-After header to test backoff logic.',
        'payload'  => [
            'sku'        => 'GC-AMZ-050',
            'amount_usd' => 50,
            'recipient'  => 'sandbox-rl@nimbuslabs.example',
            'scenario'   => 'rate_limited',
        ],
        'headers'  => ['Retry-After' => '4'],
        'webhook'  => null,
    ],
    [
        'id'       => 'timeout_500',
        'label'    => 'Provider timeout (500)',
        'http'     => 500,
        'tone'     => 'bad',
        'endpoint' => 'POST /v1/orders',
        'trigger'  => 'scenario: "provider_timeout"',
        'summary'  => 'Simulates supplier 500. Poll status first, retry with same Idempotency-Key.',
        'payload'  => [
            'sku'        => 'GM-STM-025',
            'amount_usd' => 25,
            'recipient'  => 'sandbox-500@nimbuslabs.example',
            'scenario'   => 'provider_timeout',
        ],
        'headers'  => [],
        'webhook'  => [
            'event' => 'order.failed',
            'data'  => ['order_id' => 'ORD-SBX-500', 'reason' => 'provider_timeout', 'refunded' => true],
        ],
    ],
];

// Usage Invoices (Billing tab)
$nvDevInvoices = [
    ['id' => 'DEV-2026-11', 'period' => 'November 2026',  'requests' => $nvDevMetrics['monthly_used'], 'plan_usd' => 49.00, 'overage_usd' => 0.00,  'usd' => 49.00, 'due' => 'Dec 05, 2026', 'status' => 'Due'],
    ['id' => 'DEV-2026-10', 'period' => 'October 2026',   'requests' => 198420,                        'plan_usd' => 49.00, 'overage_usd' => 0.00,  'usd' => 49.00, 'due' => 'Nov 05, 2026', 'status' => 'Paid'],
    ['id' => 'DEV-2026-09', 'period' => 'September 2026', 'requests' => 274500,                        'plan_usd' => 49.00, 'overage_usd' => 11.25, 'usd' => 60.25, 'due' => 'Oct 05, 2026', 'status' => 'Paid'],
];

// Developer Alerts & Events (every item carries 'href' and 'tone' required by layout-start.php)
$nvDevNotifs = [
    [
        'id'       => 'DNF-101',
        'cat'      => 'webhooks',
        'tone'     => 'orange',
        'href'     => 'index.php?page=webhooks&tab=deliveries',
        'title'    => 'Webhook delivery EVT-7807 failed after 3 retries',
        'msg'      => 'Endpoint https://hooks.nimbuslabs.example/nesvra/orders returned HTTP 500 for order.failed.',
        'ref'      => 'EVT-7807',
        'time'     => '18 mins ago',
        'unread'   => true,
        'severity' => 'bad',
        'cta_url'  => 'index.php?page=webhooks&tab=deliveries',
        'cta_lbl'  => 'Inspect delivery',
    ],
    [
        'id'       => 'DNF-102',
        'cat'      => 'limits',
        'tone'     => 'amber',
        'href'     => 'index.php?page=logs&tab=usage',
        'title'    => 'Rate limit (HTTP 429) hit on Rewards Engine',
        'msg'      => 'Key nv_test_38d1...8b9e exceeded burst quota on POST /v1/orders. Implement Retry-After backoff.',
        'ref'      => 'REQ-50905',
        'time'     => '1 hour ago',
        'unread'   => true,
        'severity' => 'warn',
        'cta_url'  => 'index.php?page=logs&tab=usage',
        'cta_lbl'  => 'View usage',
    ],
    [
        'id'       => 'DNF-103',
        'cat'      => 'keys',
        'tone'     => 'blue',
        'href'     => 'index.php?page=apps&tab=keys',
        'title'    => 'Sandbox key rotated successfully',
        'msg'      => 'Kemi Balogun rotated nv_test_38d1...8b9e. Old key expires after the 24-hour grace window.',
        'ref'      => 'KEY-902',
        'time'     => 'Yesterday',
        'unread'   => true,
        'severity' => 'info',
        'cta_url'  => 'index.php?page=apps&tab=keys',
        'cta_lbl'  => 'Manage keys',
    ],
    [
        'id'       => 'DNF-104',
        'cat'      => 'system',
        'tone'     => 'emerald',
        'href'     => 'index.php?page=checklist',
        'title'    => 'Integration checklist is ' . $nvDevChecklistDone . '/' . $nvDevChecklistTotal . ' complete',
        'msg'      => 'Complete webhook signature verification and pending-order polling to unlock production review.',
        'ref'      => 'GO-LIVE',
        'time'     => '2 days ago',
        'unread'   => false,
        'severity' => 'info',
        'cta_url'  => 'index.php?page=checklist',
        'cta_lbl'  => 'Open checklist',
    ],
    [
        'id'       => 'DNF-105',
        'cat'      => 'webhooks',
        'tone'     => 'emerald',
        'href'     => 'index.php?page=logs&tab=status',
        'title'    => 'Webhooks dispatcher p95 latency notice',
        'msg'      => 'Outbound webhook delivery is currently degraded (410 ms p95). No events have been dropped.',
        'ref'      => 'INC-412',
        'time'     => '3 hours ago',
        'unread'   => false,
        'severity' => 'warn',
        'cta_url'  => 'index.php?page=logs&tab=status',
        'cta_lbl'  => 'View status',
    ],
    [
        'id'       => 'DNF-106',
        'cat'      => 'system',
        'tone'     => 'blue',
        'href'     => 'index.php?page=docs',
        'title'    => 'API v1.4 telecom & eSIM schemas published',
        'msg'      => 'Updated operator bundle and regional eSIM payloads are live in the Sandbox Console.',
        'ref'      => 'REL-140',
        'time'     => '4 days ago',
        'unread'   => false,
        'severity' => 'good',
        'cta_url'  => 'index.php?page=console',
        'cta_lbl'  => 'Open console',
    ],
];

// Shared Security Module config
$nvDevSecurity = [
    'totp_key'       => 'NSVR-DEVL-8824-NMBS',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit developer PIN authorizes live key rotation, IP allowlist edits, and production requests.',
    'devices'        => [
        ['id' => 'DEV-D01', 'name' => 'Chrome on macOS · Tobi MacBook Pro', 'loc' => 'Lagos, NG', 'seen' => 'Active now',  'current' => true],
        ['id' => 'DEV-D02', 'name' => 'Firefox on Ubuntu · Dev Workstation','loc' => 'Lagos, NG', 'seen' => '2 hours ago', 'current' => false],
    ],
    'sessions'       => [
        ['id' => 'SES-D01', 'user' => 'Tobi Adeyemi (Owner)', 'role' => 'Owner',     'ip' => '102.89.32.14', 'seen' => 'Active now'],
        ['id' => 'SES-D02', 'user' => 'Kemi Balogun',         'role' => 'Developer', 'ip' => '102.89.44.88', 'seen' => '24 mins ago'],
    ],
    'api'            => [
        'endpoint_base' => $nvDevApi['endpoint_base'],
        'csrf_header'   => $nvDevApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvDevApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvDevApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvDevApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvDevApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvDevApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvDevApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvDevApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvDevApi['routes']['security.signout_others']['path'],
        ],
    ],
];

// Shared Support Module config
$nvDevTickets = [
    [
        'id' => 'DEV-TKT-104', 'subject' => 'Production access pre-review for Storefront Checkout', 'category' => 'Production Access', 'priority' => 'High', 'updated' => '1 hour ago', 'status' => 'Open',
        'messages' => [
            ['from' => 'Tobi Adeyemi', 'time' => 'Today, 1:02 PM', 'body' => 'We finished catalogue and idempotent order tests in sandbox. Sharing our expected launch volume: 12,000 orders/month.'],
            ['from' => 'NESVRA Support', 'time' => 'Today, 1:25 PM', 'body' => 'Thanks Tobi! Complete the webhook HMAC check on your checklist and submit the Production Access form under Apps & credentials.'],
        ],
    ],
    [
        'id' => 'DEV-TKT-103', 'subject' => 'HTTP 500 retries on webhook WHK-401', 'category' => 'Webhooks', 'priority' => 'Normal', 'updated' => 'Yesterday', 'status' => 'In progress',
        'messages' => [
            ['from' => 'Kemi Balogun', 'time' => 'Nov 24, 4:10 PM', 'body' => 'Could you confirm the exact signing header format for retried order.failed events?'],
            ['from' => 'NESVRA Support', 'time' => 'Nov 24, 4:38 PM', 'body' => 'Every attempt computes HMAC-SHA256 over "{timestamp}.{raw_body}" in the X-Nesvra-Signature header.'],
        ],
    ],
];

$nvDevHelpGuides = [
    ['q' => 'How does Idempotency-Key prevent duplicate charges?', 'a' => 'Send a unique Idempotency-Key header (e.g. UUID v4) on every POST /v1/orders request. Retries with the same key within 24 hours return the original response instead of charging again.'],
    ['q' => 'How do I verify X-Nesvra-Signature on webhooks?', 'a' => 'Compute HMAC-SHA256 using your endpoint whsec_ secret over the string "{timestamp}.{raw_body}" and compare with constant-time equality before returning HTTP 200.'],
    ['q' => 'How do I handle HTTP 429 rate limits cleanly?', 'a' => 'Back off exponentially using the Retry-After header seconds. Your Growth API plan permits 600 requests per minute across active sandbox and live applications.'],
    ['q' => 'When should I rotate API keys?', 'a' => 'Rotate keys every 90 days or immediately if exposed. Old keys continue working during the 24-hour grace period so you can deploy zero-downtime updates.'],
];

$nvDevSupportMeta = [
    'desk_badge'    => 'Developer Engineering Desk',
    'desk_title'    => 'API & integration support',
    'desk_sub'      => 'Direct engineering assistance for sandbox, webhooks, and production onboarding.',
    'ticket_prefix' => 'DEV-TKT',
    'categories'    => ['Production Access', 'Webhooks', 'API Keys & Auth', 'Sandbox Console', 'Billing'],
    'priorities'    => ['Normal', 'High', 'Urgent'],
    'default_tab'   => 'tickets',
    'api'           => [
        'endpoint_base' => $nvDevApi['endpoint_base'],
        'csrf_header'   => $nvDevApi['csrf_header'],
        'routes'        => [
            'create_ticket' => $nvDevApi['routes']['support.create_ticket']['path'],
            'reply_ticket'  => $nvDevApi['routes']['support.reply_ticket']['path'],
            'update_status' => $nvDevApi['routes']['support.update_status']['path'],
        ],
    ],
];
