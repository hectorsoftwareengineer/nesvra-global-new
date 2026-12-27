<?php

declare(strict_types=1);
/**
 * Corporate Workspace Single Source of Truth Data Store (app/corporate/partials/corporate-data.php)
 * Keeps Northstar Trading spend, budgets, approvals, campaigns, recipients, wallet balances,
 * invoices, staff, and reports mathematically consistent across all 14 Corporate pages.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvCorpApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for SSR hydration via nv_corp_api_fetch()
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' or '/backend' for live client fetch() calls
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        'overview.snapshot'               => ['method' => 'GET',  'path' => '/api/corporate/overview'],
        'analytics.export'                => ['method' => 'POST', 'path' => '/api/corporate/analytics/export'],
        'notifications.mark_read'         => ['method' => 'POST', 'path' => '/api/corporate/notifications/read'],
        'notifications.mark_all_read'     => ['method' => 'POST', 'path' => '/api/corporate/notifications/read-all'],
        'approvals.create'                => ['method' => 'POST', 'path' => '/api/corporate/approvals'],
        'approvals.decide'                => ['method' => 'POST', 'path' => '/api/corporate/approvals/decide'],
        'approvals.bulk_decide'           => ['method' => 'POST', 'path' => '/api/corporate/approvals/bulk-decide'],
        'budgets.create'                  => ['method' => 'POST', 'path' => '/api/corporate/budgets'],
        'budgets.update'                  => ['method' => 'POST', 'path' => '/api/corporate/budgets/update'],
        'budgets.delete'                  => ['method' => 'POST', 'path' => '/api/corporate/budgets/delete'],
        'catalogue.order'                 => ['method' => 'POST', 'path' => '/api/corporate/catalogue/orders'],
        'bulk.submit_csv'                 => ['method' => 'POST', 'path' => '/api/corporate/bulk/csv'],
        'bulk.submit_manual'              => ['method' => 'POST', 'path' => '/api/corporate/bulk/manual'],
        'bulk.retry_item'                 => ['method' => 'POST', 'path' => '/api/corporate/bulk/items/retry'],
        'bulk.retry_failed'               => ['method' => 'POST', 'path' => '/api/corporate/bulk/retry-failed'],
        'campaigns.create'                => ['method' => 'POST', 'path' => '/api/corporate/campaigns'],
        'campaigns.toggle_status'         => ['method' => 'POST', 'path' => '/api/corporate/campaigns/status'],
        'campaigns.save_automation'       => ['method' => 'POST', 'path' => '/api/corporate/campaigns/automations'],
        'campaigns.add_recipient'         => ['method' => 'POST', 'path' => '/api/corporate/campaigns/recipients'],
        'campaigns.resend_delivery'       => ['method' => 'POST', 'path' => '/api/corporate/campaigns/delivery/resend'],
        'campaigns.resend_all_failed'     => ['method' => 'POST', 'path' => '/api/corporate/campaigns/delivery/resend-all'],
        'wallet.fund'                     => ['method' => 'POST', 'path' => '/api/corporate/wallet/fund'],
        'wallet.add_method'               => ['method' => 'POST', 'path' => '/api/corporate/wallet/methods'],
        'wallet.set_default_method'       => ['method' => 'POST', 'path' => '/api/corporate/wallet/methods/default'],
        'wallet.remove_method'            => ['method' => 'POST', 'path' => '/api/corporate/wallet/methods/remove'],
        'wallet.download_statement'       => ['method' => 'POST', 'path' => '/api/corporate/wallet/statements/download'],
        'invoices.pay'                    => ['method' => 'POST', 'path' => '/api/corporate/invoices/pay'],
        'invoices.request_refund'         => ['method' => 'POST', 'path' => '/api/corporate/invoices/refunds'],
        'organisation.save_profile'       => ['method' => 'POST', 'path' => '/api/corporate/organisation/profile'],
        'organisation.upload_kyb'         => ['method' => 'POST', 'path' => '/api/corporate/organisation/kyb'],
        'organisation.save_location'      => ['method' => 'POST', 'path' => '/api/corporate/organisation/locations'],
        'organisation.set_primary_location' => ['method' => 'POST', 'path' => '/api/corporate/organisation/locations/primary'],
        'organisation.remove_location'    => ['method' => 'POST', 'path' => '/api/corporate/organisation/locations/remove'],
        'organisation.save_billing'       => ['method' => 'POST', 'path' => '/api/corporate/organisation/billing'],
        'organisation.save_policy'        => ['method' => 'POST', 'path' => '/api/corporate/organisation/policy'],
        'staff.invite'                    => ['method' => 'POST', 'path' => '/api/corporate/staff/invite'],
        'staff.update'                    => ['method' => 'POST', 'path' => '/api/corporate/staff/update'],
        'staff.toggle_status'             => ['method' => 'POST', 'path' => '/api/corporate/staff/status'],
        'staff.remove'                    => ['method' => 'POST', 'path' => '/api/corporate/staff/remove'],
        'staff.resend_invite'             => ['method' => 'POST', 'path' => '/api/corporate/staff/resend-invite'],
        'staff.save_approvers'            => ['method' => 'POST', 'path' => '/api/corporate/staff/approvers'],
        'employees.create'                => ['method' => 'POST', 'path' => '/api/corporate/employees'],
        'employees.update'                => ['method' => 'POST', 'path' => '/api/corporate/employees/update'],
        'employees.import_csv'            => ['method' => 'POST', 'path' => '/api/corporate/employees/import'],
        'employees.update_status'         => ['method' => 'POST', 'path' => '/api/corporate/employees/status'],
        'employees.bulk_action'           => ['method' => 'POST', 'path' => '/api/corporate/employees/bulk'],
        'employees.remove'                => ['method' => 'POST', 'path' => '/api/corporate/employees/remove'],
        'security.update_2fa'             => ['method' => 'POST', 'path' => '/api/corporate/security/2fa'],
        'security.send_otp'               => ['method' => 'POST', 'path' => '/api/corporate/security/otp'],
        'security.reset_password'         => ['method' => 'POST', 'path' => '/api/corporate/security/password'],
        'security.reset_pin'              => ['method' => 'POST', 'path' => '/api/corporate/security/pin'],
        'security.toggle_alerts'          => ['method' => 'POST', 'path' => '/api/corporate/security/alerts'],
        'security.revoke_device'          => ['method' => 'POST', 'path' => '/api/corporate/security/devices/revoke'],
        'security.signout_session'        => ['method' => 'POST', 'path' => '/api/corporate/security/sessions/signout'],
        'security.signout_others'         => ['method' => 'POST', 'path' => '/api/corporate/security/sessions/signout-others'],
        'support.create_ticket'           => ['method' => 'POST', 'path' => '/api/corporate/support/tickets'],
        'support.reply_ticket'            => ['method' => 'POST', 'path' => '/api/corporate/support/reply'],
        'support.update_status'           => ['method' => 'POST', 'path' => '/api/corporate/support/status'],
    ],
];

if (!function_exists('nv_corp_api_fetch')) {
    /**
     * Server-side hydration helper. Returns live JSON API payload when
     * $nvCorpApi['server_base'] is configured, or falls back cleanly to local seed data.
     */
    function nv_corp_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvCorpApi;
        $base = rtrim((string) ($nvCorpApi['server_base'] ?? ''), '/');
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

$nvCorpProfile = [
    'legal'               => 'Northstar Trading Ltd',
    'trading'             => 'Northstar Trading',
    'reg_no'              => 'RC-2901844',
    'country'             => 'Nigeria',
    'role'                => 'Corporate · 3 approvers',
    'email'               => 'finance@northstar.example',
    'phone'               => '+234 809 555 0240',
    'owner_name'          => 'Adaobi Nnaji',
    'website'             => 'https://northstar.example',
    'industry'            => 'Wholesale & Trading',
    'kyb_status'          => 'Verified',
    'spend_month_usd'     => 18420.00,
    'budget_total_usd'    => 30000.00,
    'budget_used_pct'     => 61,
    'rewards_delivered'   => 1206,
    'rewards_failed'      => 14,
    'single_approval_usd' => 500.00,
    'dual_approval_usd'   => 5000.00,
    'approver_1'          => 'USR-102',
    'approver_2'          => 'USR-103',
];

$nvCorpDefaultCountry = nv_platform_country_code((string) ($nvCorpProfile['country'] ?? 'Nigeria'), 'NG');
$nvCorpTelecomByCountry = nv_platform_telecom(null, '../');

$nvCorpWallets = nv_get_wallets(55.0);
$nvCorpTotalUsd = nv_wallets_usd_total($nvCorpWallets);

// Default corporate billing wallet follows company home country currency (e.g. NG -> NGN, KE -> KES)
$nvCorpHomeCur = strtoupper((string) ($nvCorpTelecomByCountry[$nvCorpDefaultCountry]['currency'] ?? 'USD'));
$nvCorpDefaultWallet = 'USD';
foreach ($nvCorpWallets as $wRow) {
    if (strtoupper((string) ($wRow['code'] ?? '')) === $nvCorpHomeCur && (float) ($wRow['amount'] ?? 0) > 0) {
        $nvCorpDefaultWallet = $nvCorpHomeCur;
        break;
    }
}

$nvCorpDepartments = [
    ['id' => 'DPT-01', 'name' => 'Sales',              'head' => 'Emeka Nwosu',    'staff' => 42, 'budget_usd' => 9000.00, 'spent_usd' => 7840.00, 'cc' => 'CC-101'],
    ['id' => 'DPT-02', 'name' => 'People and Culture', 'head' => 'Bisi Ogunleye',  'staff' => 18, 'budget_usd' => 6500.00, 'spent_usd' => 4120.00, 'cc' => 'CC-102'],
    ['id' => 'DPT-03', 'name' => 'Operations',         'head' => 'Sadiq Bello',    'staff' => 65, 'budget_usd' => 6000.00, 'spent_usd' => 3480.00, 'cc' => 'CC-103'],
    ['id' => 'DPT-04', 'name' => 'Marketing',          'head' => 'Chioma Eze',     'staff' => 24, 'budget_usd' => 4000.00, 'spent_usd' => 1890.00, 'cc' => 'CC-104'],
    ['id' => 'DPT-05', 'name' => 'Engineering',        'head' => 'Tunde Ade',      'staff' => 31, 'budget_usd' => 2500.00, 'spent_usd' => 690.00,  'cc' => 'CC-105'],
    ['id' => 'DPT-06', 'name' => 'Customer Care',      'head' => 'Halima Lawal',   'staff' => 29, 'budget_usd' => 2000.00, 'spent_usd' => 400.00,  'cc' => 'CC-106'],
];

$nvCorpApprovals = [
    ['id' => 'APR-4410', 'date' => 'Nov 24, 2:10 PM', 'requester' => 'Emeka Nwosu',   'dept' => 'Sales',              'type' => 'Bulk gift cards',   'usd' => 5400.00, 'wallet_cur' => 'USD', 'rule' => 'Dual approval',   'status' => 'Awaiting approval', 'note' => 'Q4 top-performer Amazon & Apple gift cards'],
    ['id' => 'APR-4409', 'date' => 'Nov 24, 11:45 AM','requester' => 'Chioma Eze',    'dept' => 'Marketing',          'type' => 'Budget exception',  'usd' => 1850.00, 'wallet_cur' => 'NGN', 'rule' => 'Single approver', 'status' => 'Awaiting approval', 'note' => 'Webinar attendee airtime & data giveaway'],
    ['id' => 'APR-4408', 'date' => 'Nov 24, 9:30 AM', 'requester' => 'Bisi Ogunleye', 'dept' => 'People and Culture', 'type' => 'Employee rewards',  'usd' => 2200.00, 'wallet_cur' => 'USD', 'rule' => 'Single approver', 'status' => 'Awaiting approval', 'note' => 'November birthdays & long-service awards'],
    ['id' => 'APR-4407', 'date' => 'Nov 23, 4:20 PM', 'requester' => 'Sadiq Bello',   'dept' => 'Operations',         'type' => 'Bulk airtime',      'usd' => 980.00,  'wallet_cur' => 'NGN', 'rule' => 'Single approver', 'status' => 'Awaiting approval', 'note' => 'Field team monthly MTN & Airtel allowance'],
    ['id' => 'APR-4406', 'date' => 'Nov 22, 3:00 PM', 'requester' => 'Tunde Ade',     'dept' => 'Engineering',        'type' => 'Software licences', 'usd' => 690.00,  'wallet_cur' => 'USD', 'rule' => 'Single approver', 'status' => 'Approved',          'note' => 'Annual NordVPN & Figma seats'],
    ['id' => 'APR-4405', 'date' => 'Nov 20, 1:15 PM', 'requester' => 'Halima Lawal',  'dept' => 'Customer Care',      'type' => 'Bulk data',         'usd' => 400.00,  'wallet_cur' => 'NGN', 'rule' => 'Auto-approved',   'status' => 'Approved',          'note' => 'Remote support team backup data'],
    ['id' => 'APR-4404', 'date' => 'Nov 18, 10:00 AM','requester' => 'Emeka Nwosu',   'dept' => 'Sales',              'type' => 'Budget exception',  'usd' => 3100.00, 'wallet_cur' => 'USD', 'rule' => 'Rejected',        'status' => 'Rejected',          'note' => 'Missing cost-centre sign-off'],
];

$nvCorpCampaigns = [
    ['id' => 'CMP-301', 'name' => 'Q4 sales incentives',     'brand' => 'Amazon',  'dept' => 'Sales',              'recipients' => 48,  'delivered' => 46,  'failed' => 2, 'date' => 'Nov 24, 2026', 'usd' => 4800.00, 'status' => 'Partial'],
    ['id' => 'CMP-302', 'name' => 'Year-end staff thank you','brand' => 'Apple',   'dept' => 'People and Culture', 'recipients' => 209, 'delivered' => 0,   'failed' => 0, 'date' => 'Dec 18, 2026', 'usd' => 10450.00,'status' => 'Scheduled'],
    ['id' => 'CMP-303', 'name' => 'Long service awards',     'brand' => 'Netflix', 'dept' => 'People and Culture', 'recipients' => 16,  'delivered' => 16,  'failed' => 0, 'date' => 'Nov 15, 2026', 'usd' => 960.00,  'status' => 'Completed'],
    ['id' => 'CMP-304', 'name' => 'Customer care heroes',    'brand' => 'Spotify', 'dept' => 'Customer Care',      'recipients' => 29,  'delivered' => 28,  'failed' => 1, 'date' => 'Nov 10, 2026', 'usd' => 870.00,  'status' => 'Partial'],
    ['id' => 'CMP-305', 'name' => 'New joiner welcome pack', 'brand' => 'Steam',   'dept' => 'Engineering',        'recipients' => 8,   'delivered' => 8,   'failed' => 0, 'date' => 'Nov 02, 2026', 'usd' => 400.00,  'status' => 'Completed'],
];

$nvCorpRecipients = [
    ['id' => 'DRC-801', 'name' => 'Kemi Adeyemi',   'contact' => 'kemi@northstar.example',   'brand' => 'Amazon',  'item' => 'Amazon Gift Card $100',  'campaign' => 'Q4 sales incentives',  'usd' => 100.00, 'status' => 'Delivered', 'reason' => 'Emailed digital code'],
    ['id' => 'DRC-802', 'name' => 'Yusuf Ibrahim',  'contact' => 'yusuf@northstar.example',  'brand' => 'Amazon',  'item' => 'Amazon Gift Card $100',  'campaign' => 'Q4 sales incentives',  'usd' => 100.00, 'status' => 'Failed',    'reason' => 'Mailbox bounced (550 user unknown); resend with updated email'],
    ['id' => 'DRC-803', 'name' => 'Dara Nwosu',     'contact' => 'dara@northstar.example',   'brand' => 'Spotify', 'item' => 'Spotify Gift Card $30',  'campaign' => 'Customer care heroes', 'usd' => 30.00,  'status' => 'Failed',    'reason' => 'Supplier timeout during dispatch; eligible for instant resend'],
    ['id' => 'DRC-804', 'name' => 'Chinedu Okafor', 'contact' => '+234 803 118 4402',      'brand' => 'MTN',     'item' => 'MTN 20GB SME Data',      'campaign' => 'Field ops allowance',  'usd' => 18.00,  'status' => 'Delivered', 'reason' => 'Bundle activated'],
    ['id' => 'DRC-805', 'name' => 'Amaka Bello',    'contact' => 'amaka@northstar.example',  'brand' => 'Netflix', 'item' => 'Netflix Gift Card $60',  'campaign' => 'Long service awards',  'usd' => 60.00,  'status' => 'Delivered', 'reason' => 'Emailed digital code'],
    ['id' => 'DRC-806', 'name' => 'Femi Adewale',   'contact' => 'femi@northstar.example',   'brand' => 'Steam',   'item' => 'Steam Wallet $50',       'campaign' => 'New joiner welcome',   'usd' => 50.00,  'status' => 'Delivered', 'reason' => 'Emailed digital code'],
];

$nvCorpBatches = [
    [
        'id' => 'CBAT-204', 'name' => 'Q4 Sales Amazon Rewards', 'date' => 'Nov 24, 1:15 PM', 'dept' => 'Sales', 'type' => 'Gift cards', 'rows' => 4, 'ok' => 3, 'failed' => 1, 'usd' => 400.00, 'status' => 'Partial',
        'items' => [
            ['recipient' => 'kemi@northstar.example',  'product' => 'Amazon Gift Card $100', 'usd' => 100.00, 'status' => 'Completed', 'reason' => 'Delivered via email'],
            ['recipient' => 'bola@northstar.example',  'product' => 'Amazon Gift Card $100', 'usd' => 100.00, 'status' => 'Completed', 'reason' => 'Delivered via email'],
            ['recipient' => 'ruth@northstar.example',  'product' => 'Amazon Gift Card $100', 'usd' => 100.00, 'status' => 'Completed', 'reason' => 'Delivered via email'],
            ['recipient' => 'yusuf@northstar.example', 'product' => 'Amazon Gift Card $100', 'usd' => 100.00, 'status' => 'Failed',    'reason' => 'Mailbox bounced (550 user unknown); verify recipient address before retry'],
        ],
    ],
    [
        'id' => 'CBAT-203', 'name' => 'Operations Monthly Data', 'date' => 'Nov 22, 9:00 AM', 'dept' => 'Operations', 'type' => 'Airtime & data', 'rows' => 3, 'ok' => 3, 'failed' => 0, 'usd' => 54.00, 'status' => 'Completed',
        'items' => [
            ['recipient' => '+234 803 118 4402', 'product' => 'MTN 20GB SME', 'usd' => 18.00, 'status' => 'Completed', 'reason' => 'Activated'],
            ['recipient' => '+234 802 904 1187', 'product' => 'Airtel 15GB',  'usd' => 18.00, 'status' => 'Completed', 'reason' => 'Activated'],
            ['recipient' => '+234 806 332 7100', 'product' => 'MTN 20GB SME', 'usd' => 18.00, 'status' => 'Completed', 'reason' => 'Activated'],
        ],
    ],
];

$nvCorpYear2026 = [
    ['m' => 'Jan', 'gift' => 7200,  'airtime' => 1900, 'data' => 1400, 'digital' => 280, 'orders' => 190, 'forecast' => false],
    ['m' => 'Feb', 'gift' => 7800,  'airtime' => 2050, 'data' => 1500, 'digital' => 320, 'orders' => 205, 'forecast' => false],
    ['m' => 'Mar', 'gift' => 8600,  'airtime' => 2200, 'data' => 1650, 'digital' => 350, 'orders' => 224, 'forecast' => false],
    ['m' => 'Apr', 'gift' => 8100,  'airtime' => 2100, 'data' => 1550, 'digital' => 310, 'orders' => 211, 'forecast' => false],
    ['m' => 'May', 'gift' => 9400,  'airtime' => 2400, 'data' => 1800, 'digital' => 410, 'orders' => 248, 'forecast' => false],
    ['m' => 'Jun', 'gift' => 8200,  'airtime' => 2100, 'data' => 1500, 'digital' => 300, 'orders' => 219, 'forecast' => false],
    ['m' => 'Jul', 'gift' => 9100,  'airtime' => 2300, 'data' => 1600, 'digital' => 400, 'orders' => 241, 'forecast' => false],
    ['m' => 'Aug', 'gift' => 7600,  'airtime' => 2200, 'data' => 1900, 'digital' => 350, 'orders' => 226, 'forecast' => false],
    ['m' => 'Sep', 'gift' => 10400, 'airtime' => 2600, 'data' => 2100, 'digital' => 500, 'orders' => 278, 'forecast' => false],
    ['m' => 'Oct', 'gift' => 11200, 'airtime' => 2800, 'data' => 2400, 'digital' => 520, 'orders' => 296, 'forecast' => false],
    ['m' => 'Nov', 'gift' => 12100, 'airtime' => 3100, 'data' => 2600, 'digital' => 620, 'orders' => 324, 'forecast' => false],
    ['m' => 'Dec', 'gift' => 14500, 'airtime' => 3600, 'data' => 2900, 'digital' => 850, 'orders' => 380, 'forecast' => true],
];

$nvCorpReports = [
    ['id' => 'CRP-101', 'name' => 'Department spend summary',     'period' => 'November 2026', 'format' => 'CSV', 'generated' => 'Nov 24, 2026', 'size' => '184 KB'],
    ['id' => 'CRP-102', 'name' => 'Approval audit trail',         'period' => 'November 2026', 'format' => 'PDF', 'generated' => 'Nov 24, 2026', 'size' => '640 KB'],
    ['id' => 'CRP-103', 'name' => 'Campaign delivery outcomes',   'period' => 'Q4 2026',       'format' => 'CSV', 'generated' => 'Nov 23, 2026', 'size' => '218 KB'],
    ['id' => 'CRP-104', 'name' => 'Cost-centre ledger export',    'period' => 'October 2026',  'format' => 'CSV', 'generated' => 'Nov 02, 2026', 'size' => '310 KB'],
    ['id' => 'CRP-105', 'name' => 'Annual rewards governance pack','period'=> 'YTD 2026',      'format' => 'PDF', 'generated' => 'Nov 01, 2026', 'size' => '1.9 MB'],
];

$nvCorpPaymentMethods = [
    ['id' => 'CPM-01', 'label' => 'Corporate Virtual Account ··8812', 'provider' => 'First Heritage Bank', 'cur' => 'NGN', 'default' => true,  'status' => 'Active'],
    ['id' => 'CPM-02', 'label' => 'Treasury Wire Account ··4401',     'provider' => 'Wise Business',       'cur' => 'USD', 'default' => false, 'status' => 'Active'],
    ['id' => 'CPM-03', 'label' => 'Corporate Visa ending 9042',       'provider' => 'Visa Commercial',     'cur' => 'USD', 'default' => false, 'status' => 'Active'],
];

$nvCorpTransactions = [
    ['id' => 'CTX-908', 'date' => 'Nov 24, 1:15 PM', 'desc' => 'Campaign CMP-301 Amazon rewards',            'dept' => 'Sales',              'type' => 'Purchase', 'cur' => 'USD', 'amount' => -4800.00,    'usd' => 4800.00,  'status' => 'Completed', 'ref' => 'TXN-C908'],
    ['id' => 'CTX-907', 'date' => 'Nov 23, 10:00 AM','desc' => 'Treasury wire wallet funding',               'dept' => 'Finance',            'type' => 'Funding',  'cur' => 'USD', 'amount' => 15000.00,    'usd' => 15000.00, 'status' => 'Completed', 'ref' => 'TXN-C907'],
    ['id' => 'CTX-906', 'date' => 'Nov 22, 9:00 AM', 'desc' => 'Operations monthly data batch',              'dept' => 'Operations',         'type' => 'Purchase', 'cur' => 'NGN', 'amount' => -82080.00,   'usd' => 54.00,    'status' => 'Completed', 'ref' => 'TXN-C906'],
    ['id' => 'CTX-905', 'date' => 'Nov 20, 3:30 PM', 'desc' => 'Refund: bounced reward DRC-781',             'dept' => 'Sales',              'type' => 'Refund',   'cur' => 'USD', 'amount' => 100.00,      'usd' => 100.00,   'status' => 'Completed', 'ref' => 'TXN-C905'],
    ['id' => 'CTX-904', 'date' => 'Nov 15, 2:00 PM', 'desc' => 'Long service awards CMP-303',                'dept' => 'People and Culture', 'type' => 'Purchase', 'cur' => 'USD', 'amount' => -960.00,     'usd' => 960.00,   'status' => 'Completed', 'ref' => 'TXN-C904'],
    ['id' => 'CTX-903', 'date' => 'Nov 12, 4:05 PM', 'desc' => 'Sales partner gift cards batch',             'dept' => 'Sales',              'type' => 'Purchase', 'cur' => 'USD', 'amount' => -3040.00,    'usd' => 3040.00,  'status' => 'Completed', 'ref' => 'TXN-C903'],
    ['id' => 'CTX-902', 'date' => 'Nov 10, 11:20 AM','desc' => 'Employee birthday & wellness rewards',       'dept' => 'People and Culture', 'type' => 'Purchase', 'cur' => 'NGN', 'amount' => -4803200.00, 'usd' => 3160.00,  'status' => 'Completed', 'ref' => 'TXN-C902'],
    ['id' => 'CTX-901', 'date' => 'Nov 08, 9:45 AM', 'desc' => 'Field team MTN & Airtel allowances',         'dept' => 'Operations',         'type' => 'Purchase', 'cur' => 'NGN', 'amount' => -5207520.00, 'usd' => 3426.00,  'status' => 'Completed', 'ref' => 'TXN-C901'],
    ['id' => 'CTX-900', 'date' => 'Nov 06, 2:30 PM', 'desc' => 'Webinar & social giveaway vouchers',         'dept' => 'Marketing',          'type' => 'Purchase', 'cur' => 'NGN', 'amount' => -2872800.00, 'usd' => 1890.00,  'status' => 'Completed', 'ref' => 'TXN-C900'],
    ['id' => 'CTX-899', 'date' => 'Nov 04, 3:10 PM', 'desc' => 'Annual NordVPN & Figma seats (APR-4406)',    'dept' => 'Engineering',        'type' => 'Purchase', 'cur' => 'USD', 'amount' => -690.00,     'usd' => 690.00,   'status' => 'Completed', 'ref' => 'TXN-C899'],
    ['id' => 'CTX-898', 'date' => 'Nov 02, 10:15 AM','desc' => 'Remote support backup data (APR-4405)',      'dept' => 'Customer Care',      'type' => 'Purchase', 'cur' => 'NGN', 'amount' => -608000.00,  'usd' => 400.00,   'status' => 'Completed', 'ref' => 'TXN-C898'],
];

// Single-truth spend & budget reconciliation derived strictly from ledger + departments
$nvCorpNovOutflowUsd = 0.0;
foreach ($nvCorpTransactions as $txRow) {
    if ((float) ($txRow['amount'] ?? 0) < 0 && str_starts_with((string) ($txRow['date'] ?? ''), 'Nov')) {
        $nvCorpNovOutflowUsd += (float) ($txRow['usd'] ?? 0);
    }
}
$nvCorpBudgetTotalUsd = (float) array_sum(array_column($nvCorpDepartments, 'budget_usd'));
$nvCorpProfile['spend_month_usd']  = round($nvCorpNovOutflowUsd, 2);
$nvCorpProfile['budget_total_usd'] = round($nvCorpBudgetTotalUsd, 2);
$nvCorpProfile['budget_used_pct']  = $nvCorpBudgetTotalUsd > 0 ? (int) round(($nvCorpNovOutflowUsd / $nvCorpBudgetTotalUsd) * 100) : 0;

$nvCorpStatements = [
    ['id' => 'CST-2611', 'period' => 'November 2026',  'txns' => count($nvCorpTransactions), 'spend_usd' => $nvCorpProfile['spend_month_usd'], 'status' => 'In progress'],
    ['id' => 'CST-2610', 'period' => 'October 2026',   'txns' => 38, 'spend_usd' => 16920.00, 'status' => 'Ready'],
    ['id' => 'CST-2609', 'period' => 'September 2026', 'txns' => 34, 'spend_usd' => 15600.00, 'status' => 'Ready'],
];

$nvCorpInvoices = [
    ['id' => 'INV-N904', 'period' => 'November 2026', 'desc' => 'Corporate rewards & platform billing', 'due' => 'Dec 05, 2026', 'usd' => 6420.00, 'status' => 'Open', 'ref' => 'INV-904'],
    ['id' => 'INV-N903', 'period' => 'October 2026',  'desc' => 'Corporate rewards & platform billing', 'due' => 'Nov 05, 2026', 'usd' => 5890.00, 'status' => 'Paid', 'ref' => 'INV-903'],
    ['id' => 'INV-N902', 'period' => 'September 2026','desc' => 'Corporate rewards & platform billing', 'due' => 'Oct 05, 2026', 'usd' => 4920.00, 'status' => 'Paid', 'ref' => 'INV-902'],
];

$nvCorpRefunds = [
    ['id' => 'RFD-502', 'date' => 'Nov 24, 2026', 'ref' => 'DRC-802', 'reason' => 'Mailbox bounced (550)', 'usd' => 100.00, 'status' => 'Processing'],
    ['id' => 'RFD-501', 'date' => 'Nov 20, 2026', 'ref' => 'DRC-781', 'reason' => 'Duplicate send reversed','usd'=> 100.00, 'status' => 'Completed'],
];

$nvCorpStaff = [
    ['id' => 'USR-101', 'name' => 'Adaobi Nnaji',   'email' => 'finance@northstar.example', 'role' => 'Corporate admin', 'dept' => 'Finance',            'twofa' => true,  'status' => 'Active'],
    ['id' => 'USR-102', 'name' => 'Emeka Nwosu',    'email' => 'emeka@northstar.example',   'role' => 'Approver',        'dept' => 'Sales',              'twofa' => true,  'status' => 'Active'],
    ['id' => 'USR-103', 'name' => 'Bisi Ogunleye',  'email' => 'bisi@northstar.example',    'role' => 'Approver',        'dept' => 'People and Culture', 'twofa' => true,  'status' => 'Active'],
    ['id' => 'USR-104', 'name' => 'Chioma Eze',     'email' => 'chioma@northstar.example',  'role' => 'Requester',       'dept' => 'Marketing',          'twofa' => true,  'status' => 'Active'],
    ['id' => 'USR-105', 'name' => 'Sadiq Bello',    'email' => 'sadiq@northstar.example',   'role' => 'Requester',       'dept' => 'Operations',         'twofa' => false, 'status' => 'Active'],
    ['id' => 'USR-106', 'name' => 'Tunde Ade',      'email' => 'tunde@northstar.example',   'role' => 'Finance viewer',  'dept' => 'Engineering',        'twofa' => true,  'status' => 'Invited'],
];

$nvCorpEmployees = [
    // Sales
    ['id' => 'EMP-101', 'name' => 'Emeka Nwosu',     'email' => 'emeka@northstar.example',   'phone' => '+234 803 441 0101', 'dept' => 'Sales',              'title' => 'VP of Sales',               'birthday' => '03-14', 'start_date' => '2021-02-01', 'status' => 'Active'],
    ['id' => 'EMP-102', 'name' => 'Kemi Adeyemi',    'email' => 'kemi@northstar.example',    'phone' => '+234 803 441 0102', 'dept' => 'Sales',              'title' => 'Enterprise Account Exec',   'birthday' => '11-28', 'start_date' => '2022-06-15', 'status' => 'Active'],
    ['id' => 'EMP-103', 'name' => 'Yusuf Ibrahim',   'email' => 'yusuf@northstar.example',   'phone' => '+234 802 441 0103', 'dept' => 'Sales',              'title' => 'Regional Sales Lead',       'birthday' => '07-09', 'start_date' => '2023-01-10', 'status' => 'Active'],
    ['id' => 'EMP-104', 'name' => 'Bola Adesina',    'email' => 'bola@northstar.example',    'phone' => '+234 809 441 0104', 'dept' => 'Sales',              'title' => 'Partnerships Manager',      'birthday' => '05-22', 'start_date' => '2024-03-04', 'status' => 'Active'],
    ['id' => 'EMP-105', 'name' => 'Ruth Mensah',     'email' => 'ruth@northstar.example',    'phone' => '+234 806 441 0105', 'dept' => 'Sales',              'title' => 'Sales Operations Analyst',  'birthday' => '09-03', 'start_date' => '2026-10-01', 'status' => 'Paused'],
    // People and Culture
    ['id' => 'EMP-106', 'name' => 'Bisi Ogunleye',   'email' => 'bisi@northstar.example',    'phone' => '+234 803 441 0106', 'dept' => 'People and Culture', 'title' => 'Head of People',            'birthday' => '04-18', 'start_date' => '2020-08-17', 'status' => 'Active'],
    ['id' => 'EMP-107', 'name' => 'Amaka Bello',     'email' => 'amaka@northstar.example',   'phone' => '+234 805 441 0107', 'dept' => 'People and Culture', 'title' => 'HR Business Partner',       'birthday' => '11-19', 'start_date' => '2021-11-15', 'status' => 'Active'],
    ['id' => 'EMP-108', 'name' => 'Lola Ojo',        'email' => 'lola@northstar.example',    'phone' => '+234 802 441 0108', 'dept' => 'People and Culture', 'title' => 'Talent Acquisition Lead',   'birthday' => '02-07', 'start_date' => '2023-07-01', 'status' => 'Active'],
    // Operations
    ['id' => 'EMP-109', 'name' => 'Sadiq Bello',     'email' => 'sadiq@northstar.example',   'phone' => '+234 803 441 0109', 'dept' => 'Operations',         'title' => 'Director of Operations',    'birthday' => '08-25', 'start_date' => '2021-04-12', 'status' => 'Active'],
    ['id' => 'EMP-110', 'name' => 'Chinedu Okafor',  'email' => 'chinedu@northstar.example', 'phone' => '+234 803 118 4402', 'dept' => 'Operations',         'title' => 'Field Operations Lead',     'birthday' => '06-11', 'start_date' => '2022-09-05', 'status' => 'Active'],
    ['id' => 'EMP-111', 'name' => 'Ngozi Umeh',      'email' => 'ngozi@northstar.example',   'phone' => '+234 802 904 1187', 'dept' => 'Operations',         'title' => 'Logistics Coordinator',     'birthday' => '10-30', 'start_date' => '2023-11-20', 'status' => 'Paused'],
    // Marketing
    ['id' => 'EMP-112', 'name' => 'Chioma Eze',      'email' => 'chioma@northstar.example',  'phone' => '+234 809 441 0112', 'dept' => 'Marketing',          'title' => 'Head of Marketing',         'birthday' => '01-21', 'start_date' => '2022-01-17', 'status' => 'Active'],
    ['id' => 'EMP-113', 'name' => 'David Osei',      'email' => 'david@northstar.example',   'phone' => '+234 806 332 7100', 'dept' => 'Marketing',          'title' => 'Growth Marketing Manager',  'birthday' => '12-04', 'start_date' => '2024-05-13', 'status' => 'Active'],
    // Engineering
    ['id' => 'EMP-114', 'name' => 'Tunde Ade',       'email' => 'tunde@northstar.example',   'phone' => '+234 803 441 0114', 'dept' => 'Engineering',        'title' => 'VP of Engineering',         'birthday' => '09-16', 'start_date' => '2021-05-03', 'status' => 'Active'],
    ['id' => 'EMP-115', 'name' => 'Femi Adewale',    'email' => 'femi@northstar.example',    'phone' => '+234 805 441 0115', 'dept' => 'Engineering',        'title' => 'Senior Backend Engineer',   'birthday' => '03-29', 'start_date' => '2024-11-01', 'status' => 'Active'],
    ['id' => 'EMP-116', 'name' => 'Zainab Musa',     'email' => 'zainab@northstar.example',  'phone' => '+234 802 441 0116', 'dept' => 'Engineering',        'title' => 'Frontend Engineer',         'birthday' => '07-23', 'start_date' => '2025-02-10', 'status' => 'Active'],
    // Customer Care
    ['id' => 'EMP-117', 'name' => 'Halima Lawal',    'email' => 'halima@northstar.example',  'phone' => '+234 803 441 0117', 'dept' => 'Customer Care',      'title' => 'Customer Care Manager',     'birthday' => '05-05', 'start_date' => '2022-03-21', 'status' => 'Active'],
    ['id' => 'EMP-118', 'name' => 'Dara Nwosu',      'email' => 'dara@northstar.example',    'phone' => '+234 809 441 0118', 'dept' => 'Customer Care',      'title' => 'Support Specialist',        'birthday' => '11-12', 'start_date' => '2023-08-14', 'status' => 'Offboarded'],
];

// Single-truth headcounts derived strictly from $nvCorpEmployees
foreach ($nvCorpDepartments as &$deptRef) {
    $dName = (string) $deptRef['name'];
    $deptEmps = array_filter($nvCorpEmployees, static fn($e) => (string) $e['dept'] === $dName);
    $deptRef['staff']        = count($deptEmps);
    $deptRef['active_staff'] = count(array_filter($deptEmps, static fn($e) => (string) $e['status'] === 'Active'));
}
unset($deptRef);

$nvCorpActivity = [
    ['id' => 'ACT-410', 'time' => 'Nov 24, 2:10 PM', 'actor' => 'Emeka Nwosu',   'action' => 'Submitted APR-4410 ($5,400 bulk gift cards)', 'ip' => '102.89.32.14', 'status' => 'Completed'],
    ['id' => 'ACT-409', 'time' => 'Nov 24, 1:15 PM', 'actor' => 'Adaobi Nnaji',  'action' => 'Launched campaign CMP-301 (48 recipients)',   'ip' => '102.89.32.10', 'status' => 'Completed'],
    ['id' => 'ACT-408', 'time' => 'Nov 23, 4:20 PM', 'actor' => 'Sadiq Bello',   'action' => 'Submitted APR-4407 ($980 bulk airtime)',      'ip' => '197.210.52.8', 'status' => 'Completed'],
    ['id' => 'ACT-407', 'time' => 'Nov 22, 3:05 PM', 'actor' => 'Bisi Ogunleye', 'action' => 'Approved APR-4406 (Software licences)',       'ip' => '102.89.44.88', 'status' => 'Completed'],
];

$nvCorpNotifs = [
    ['id' => 'CNF-01', 'cat' => 'approvals', 'tone' => 'amber',   'href' => 'index.php?page=approvals',           'title' => 'Dual approval needed: APR-4410',       'msg' => 'Emeka Nwosu submitted a $5,400.00 Amazon & Apple gift card request for Sales.', 'ref' => 'APR-4410', 'dept' => 'Sales',              'usd' => 5400.00, 'time' => '15 mins ago', 'unread' => true,  'severity' => 'warn', 'action' => 'approve', 'cta_url' => 'index.php?page=approvals',            'cta_lbl' => 'Open approval inbox'],
    ['id' => 'CNF-02', 'cat' => 'budgets',   'tone' => 'orange',  'href' => 'index.php?page=budgets',             'title' => 'Sales budget at 87% utilization',      'msg' => 'Sales department has spent $7,840 of its $9,000 monthly budget.',                'ref' => 'CC-101',   'dept' => 'Sales',              'usd' => 7840.00, 'time' => '1 hour ago',  'unread' => true,  'severity' => 'warn', 'action' => 'info',    'cta_url' => 'index.php?page=budgets',              'cta_lbl' => 'Manage budgets'],
    ['id' => 'CNF-03', 'cat' => 'delivery',  'tone' => 'orange',  'href' => 'index.php?page=campaigns&tab=delivery','title'=> '3 reward deliveries failed',           'msg' => '2 Amazon cards in CMP-301 and 1 Spotify card in CMP-304 need resend or review.', 'ref' => 'CMP-301',  'dept' => 'People & Sales',     'usd' => 230.00,  'time' => '2 hours ago', 'unread' => true,  'severity' => 'bad',  'action' => 'info',    'cta_url' => 'index.php?page=campaigns&tab=delivery','cta_lbl'=> 'Fix failed deliveries'],
    ['id' => 'CNF-04', 'cat' => 'approvals', 'tone' => 'blue',    'href' => 'index.php?page=approvals&tab=exceptions','title'=>'Budget exception request: APR-4409', 'msg' => 'Chioma Eze requested a $1,850 Marketing exception for webinar giveaways.',       'ref' => 'APR-4409', 'dept' => 'Marketing',          'usd' => 1850.00, 'time' => '4 hours ago', 'unread' => false, 'severity' => 'info', 'action' => 'approve', 'cta_url' => 'index.php?page=approvals&tab=exceptions','cta_lbl'=> 'Review exception'],
];

$nvCorpTickets = [
    ['id' => 'CTK-402', 'subject' => 'Increase monthly dual-approval limit', 'category' => 'Governance', 'updated' => '40 mins ago', 'status' => 'Open',     'messages' => [['from' => 'Adaobi Nnaji', 'time' => 'Today, 1:10 PM', 'body' => 'Can we raise the dual-approval threshold from $5,000 to $10,000 for December?'], ['from' => 'Corporate Support', 'time' => 'Today, 1:30 PM', 'body' => 'Received. Our compliance team is reviewing your board resolution.']]],
    ['id' => 'CTK-401', 'subject' => 'CSV mapping for employee birthday campaign', 'category' => 'Campaigns', 'updated' => 'Yesterday', 'status' => 'Resolved', 'messages' => [['from' => 'Bisi Ogunleye', 'time' => 'Nov 23, 11:00 AM', 'body' => 'Should cost_centre be included in the upload CSV?'], ['from' => 'Corporate Support', 'time' => 'Nov 23, 11:18 AM', 'body' => 'Yes, optional column cost_centre maps spend automatically in Spend reports.']]],
];

$nvCorpSecurity = [
    'totp_key'       => 'NSVR-CORP-8841-NSTR',
    'twofa_method'   => 'Authenticator',
    'alerts_enabled' => true,
    'pin_desc'       => 'A 4 to 6 digit corporate approval PIN confirms dual-approval releases, bulk orders, and wallet funding.',
    'devices'        => [
        ['id' => 'DEV-01', 'name' => 'Chrome on Windows', 'loc' => 'Lagos HQ, NG',         'seen' => 'Active now',  'current' => true],
        ['id' => 'DEV-02', 'name' => 'MacBook Pro (Arc)', 'loc' => 'Nairobi Hub, KE',      'seen' => '2 hours ago', 'current' => false],
        ['id' => 'DEV-03', 'name' => 'Safari on iPhone',  'loc' => 'London Finance, UK',   'seen' => 'Yesterday',   'current' => false],
    ],
    'sessions'       => [
        ['id' => 'SES-01', 'user' => $nvCorpStaff[0]['name'], 'role' => $nvCorpStaff[0]['role'], 'ip' => '102.89.32.14', 'seen' => 'Active now'],
        ['id' => 'SES-02', 'user' => $nvCorpStaff[1]['name'], 'role' => $nvCorpStaff[1]['role'], 'ip' => '102.89.44.21', 'seen' => '18 mins ago'],
        ['id' => 'SES-03', 'user' => $nvCorpStaff[2]['name'], 'role' => $nvCorpStaff[2]['role'], 'ip' => '102.89.44.88', 'seen' => '1 hour ago'],
    ],
    'api'            => [
        'endpoint_base' => $nvCorpApi['endpoint_base'],
        'csrf_header'   => $nvCorpApi['csrf_header'],
        'routes'        => [
            'update_2fa'      => $nvCorpApi['routes']['security.update_2fa']['path'],
            'send_otp'        => $nvCorpApi['routes']['security.send_otp']['path'],
            'reset_password'  => $nvCorpApi['routes']['security.reset_password']['path'],
            'reset_pin'       => $nvCorpApi['routes']['security.reset_pin']['path'],
            'toggle_alerts'   => $nvCorpApi['routes']['security.toggle_alerts']['path'],
            'revoke_device'   => $nvCorpApi['routes']['security.revoke_device']['path'],
            'signout_session' => $nvCorpApi['routes']['security.signout_session']['path'],
            'signout_others'  => $nvCorpApi['routes']['security.signout_others']['path'],
        ],
    ],
];

$nvCorpBudgetAudit = [
    ['id' => 'BAL-102', 'date' => 'Nov 14, 10:20 AM', 'dept' => 'Sales',     'cc' => 'CC-101', 'old_usd' => 7500.00, 'new_usd' => 9000.00, 'by' => $nvCorpProfile['owner_name'], 'reason' => 'Q4 partner incentive expansion approved by finance.'],
    ['id' => 'BAL-101', 'date' => 'Nov 03, 4:05 PM',  'dept' => 'Marketing', 'cc' => 'CC-104', 'old_usd' => 3500.00, 'new_usd' => 4000.00, 'by' => $nvCorpProfile['owner_name'], 'reason' => 'Added webinar attendee airtime and data allocation.'],
];

$nvCorpGiftCardsAll = nv_platform_gift_cards('../');
$nvCorpBulkGiftCards = [];
$nvCorpBulkDigital = [];
foreach ($nvCorpGiftCardsAll as $gcItem) {
    $gcName = trim((string) ($gcItem['name'] ?? ''));
    if ($gcName === '') {
        continue;
    }
    $gcDiv = (string) ($gcItem['division'] ?? '');
    if ($gcDiv === 'gift-cards') {
        $nvCorpBulkGiftCards[] = $gcName;
    } elseif ($gcDiv === 'gaming' || $gcDiv === 'digital-products') {
        $nvCorpBulkDigital[] = $gcName;
    }
}
$nvCorpBulkAirtime = [];
$nvCorpDefaultTelecom = $nvCorpTelecomByCountry[$nvCorpDefaultCountry] ?? [];
foreach (($nvCorpDefaultTelecom['operators'] ?? []) as $op) {
    $opName = trim((string) ($op['name'] ?? ''));
    if ($opName === '') {
        continue;
    }
    $nvCorpBulkAirtime[] = $opName . ' Airtime';
    foreach (($op['data_plans'] ?? []) as $dp) {
        $dpLabel = trim((string) ($dp['label'] ?? ''));
        $dpValid = trim((string) ($dp['validity'] ?? ''));
        if ($dpLabel === '') {
            continue;
        }
        $nvCorpBulkAirtime[] = $dpValid !== ''
            ? ($opName . ' ' . $dpLabel . ' (' . $dpValid . ')')
            : ($opName . ' ' . $dpLabel);
    }
}
$nvCorpBulkProducts = [
    'Gift cards'       => $nvCorpBulkGiftCards,
    'Airtime & data'   => $nvCorpBulkAirtime,
    'Digital products' => $nvCorpBulkDigital,
];

$nvCorpAutomations = [
    [
        'id'         => 'AUTO-01',
        'title'      => 'Birthdays',
        'brand'      => 'Amazon',
        'usd'        => 50.00,
        'status'     => 'Active',
        'trigger'    => 'Sends automatically on each employee birthday at 9:00 AM local time',
        'enrolled'   => 209,
        'sent_month' => 18,
        'template'   => 'Happy birthday, {{first_name}}! Enjoy this {{amount}} {{brand}} gift card from everyone at Northstar Trading.',
    ],
    [
        'id'         => 'AUTO-02',
        'title'      => 'Long service anniversaries',
        'brand'      => 'Netflix',
        'usd'        => 75.00,
        'status'     => 'Active',
        'trigger'    => 'Triggers automatically on 1, 3, 5, and 10-year work anniversaries',
        'enrolled'   => 209,
        'sent_month' => 6,
        'template'   => 'Congratulations on your milestone with us, {{first_name}}! Here is a {{amount}} {{brand}} thank-you reward.',
    ],
    [
        'id'         => 'AUTO-03',
        'title'      => 'Spot awards',
        'brand'      => 'Apple',
        'usd'        => 30.00,
        'status'     => 'Paused',
        'trigger'    => 'Manager-nominated instant recognition for standout customer and team impact',
        'enrolled'   => 0,
        'sent_month' => 9,
        'template'   => 'Great work, {{first_name}}! Your manager nominated you for a {{amount}} {{brand}} spot award.',
    ],
];

// Single-truth enrolment counts derived from active $nvCorpEmployees
$nvCorpActiveEmpCount = count(array_filter($nvCorpEmployees, static fn($e) => (string) $e['status'] === 'Active'));
$nvCorpActiveSalesCount = count(array_filter($nvCorpEmployees, static fn($e) => (string) $e['status'] === 'Active' && (string) $e['dept'] === 'Sales'));
$nvCorpAutomations[0]['enrolled'] = $nvCorpActiveEmpCount;
$nvCorpAutomations[1]['enrolled'] = $nvCorpActiveEmpCount;
$nvCorpAutomations[2]['enrolled'] = $nvCorpActiveSalesCount;

$nvCorpKybDocs = [
    [
        'id'       => 'DOC-KYB-01',
        'title'    => 'Certificate of Incorporation',
        'ref'      => 'CAC-RC-2901844-COI',
        'issuer'   => 'Corporate Affairs Commission',
        'filename' => 'certificate_of_incorporation.pdf',
        'size'     => '1.4 MB',
        'date'     => 'Oct 12, 2026',
        'status'   => 'Verified',
        'hash'     => 'sha256:9f2c...81e4',
        'note'     => 'Primary incorporation record verified against public corporate registry.',
    ],
    [
        'id'       => 'DOC-KYB-02',
        'title'    => 'Tax Identification Certificate',
        'ref'      => 'FIRS-TIN-20841920',
        'issuer'   => 'Federal Inland Revenue Service',
        'filename' => 'tax_clearance_certificate_2026.pdf',
        'size'     => '860 KB',
        'date'     => 'Oct 12, 2026',
        'status'   => 'Verified',
        'hash'     => 'sha256:4a10...c3d9',
        'note'     => 'Active tax clearance and TIN matched to Northstar Trading Ltd.',
    ],
    [
        'id'       => 'DOC-KYB-03',
        'title'    => 'Beneficial Ownership Declaration',
        'ref'      => 'UBO-DECL-2026-01',
        'issuer'   => 'Signed by Managing Director',
        'filename' => 'beneficial_ownership_declaration.pdf',
        'size'     => '1.1 MB',
        'date'     => 'Oct 14, 2026',
        'status'   => 'Verified',
        'hash'     => 'sha256:7d8b...20fa',
        'note'     => 'All shareholders holding 25% or more equity disclosed and screened.',
    ],
    [
        'id'       => 'DOC-KYB-04',
        'title'    => 'Board Resolution / Authorised Signatory Mandate',
        'ref'      => 'BRD-RES-2026-09',
        'issuer'   => 'Board of Directors',
        'filename' => 'board_resolution_signatories.pdf',
        'size'     => '920 KB',
        'date'     => 'Oct 15, 2026',
        'status'   => 'Verified',
        'hash'     => 'sha256:2e65...b47c',
        'note'     => 'Authorises Adaobi Nnaji, Emeka Nwosu, and Bisi Ogunleye for corporate disbursements.',
    ],
];

$nvCorpLocations = [
    [
        'id'      => 'LOC-01',
        'name'    => 'Lagos HQ',
        'address' => '14 Adeola Odeku Street, Victoria Island',
        'city'    => 'Lagos',
        'country' => 'Nigeria',
        'postal'  => '101241',
        'primary' => true,
        'staff'   => 148,
        'status'  => 'Active',
    ],
    [
        'id'      => 'LOC-02',
        'name'    => 'Nairobi East Africa Hub',
        'address' => '4th Floor, Westlands Business Park',
        'city'    => 'Nairobi',
        'country' => 'Kenya',
        'postal'  => '00100',
        'primary' => false,
        'staff'   => 39,
        'status'  => 'Active',
    ],
    [
        'id'      => 'LOC-03',
        'name'    => 'London Finance Office',
        'address' => '22 Bishopsgate, Level 18',
        'city'    => 'London',
        'country' => 'United Kingdom',
        'postal'  => 'EC2N 4BQ',
        'primary' => false,
        'staff'   => 22,
        'status'  => 'Active',
    ],
];

$nvCorpBilling = [
    'billing_email' => 'ap@northstar.example',
    'legal_address' => '14 Adeola Odeku Street, Victoria Island, Lagos 101241, Nigeria',
    'tax_id'        => 'TIN-20841920-0001',
    'currency'      => 'USD',
    'terms'         => 'Prefunded wallet',
    'po_required'   => true,
];

$nvCorpPolicy = [
    'single_approval_usd' => (float) $nvCorpProfile['single_approval_usd'],
    'dual_approval_usd'   => (float) $nvCorpProfile['dual_approval_usd'],
    'req_single'          => true,
    'req_dual'            => true,
    'req_po_bulk'         => true,
    'block_over_budget'   => true,
    'verified_emails'     => true,
    'notify_failed_batch' => true,
];

$nvCorpCountries = ['Nigeria', 'Kenya', 'Ghana', 'South Africa', 'United Kingdom', 'United States', 'Canada'];
$nvCorpIndustries = ['Wholesale & Trading', 'Technology & SaaS', 'Financial Services', 'Logistics & Retail', 'Manufacturing', 'Professional Services'];

$nvCorpRoleMeta = [
    ['role' => 'Corporate admin', 'tone' => 'is-info',  'desc' => 'Full workspace ownership, wallet funding, policy governance, staff access, and approvals.'],
    ['role' => 'Approver',        'tone' => 'is-good',  'desc' => 'Reviews and signs off reward batches, budget exceptions, and bulk gift card requests.'],
    ['role' => 'Requester',       'tone' => 'is-warn',  'desc' => 'Submits department reward requests and prepares bulk campaign drafts within budget.'],
    ['role' => 'Finance viewer',  'tone' => 'is-plain', 'desc' => 'Read-only visibility into wallets, invoices, spend analytics, and immutable audit trails.'],
];

$nvCorpPermissionMatrix = [
    ['group' => 'Budgets & Approvals', 'rows' => [
        ['View department budgets & utilization',          'yes', 'yes', 'lim', 'yes'],
        ['Create or edit budgets & cost centres',          'yes', 'no',  'no',  'no'],
        ['Submit reward & exception requests',             'yes', 'yes', 'yes', 'no'],
        ['Approve single & dual threshold requests',       'yes', 'yes', 'no',  'no'],
    ]],
    ['group' => 'Catalogue & Bulk Orders', 'rows' => [
        ['Browse corporate gift card & airtime catalogue', 'yes', 'yes', 'yes', 'yes'],
        ['Upload CSV bulk order batches',                  'yes', 'yes', 'yes', 'no'],
        ['Retry or refund failed reward deliveries',       'yes', 'yes', 'no',  'no'],
    ]],
    ['group' => 'Wallet & Billing', 'rows' => [
        ['View wallet balances & transactions',            'yes', 'lim', 'no',  'yes'],
        ['Fund corporate wallets & manage methods',        'yes', 'no',  'no',  'no'],
        ['Download statements & monthly invoices',         'yes', 'no',  'no',  'yes'],
    ]],
    ['group' => 'Organisation & Staff', 'rows' => [
        ['Edit organisation profile & KYB documents',      'yes', 'no',  'no',  'no'],
        ['Manage office locations & billing details',      'yes', 'no',  'no',  'no'],
        ['Invite, suspend, or change staff roles',         'yes', 'no',  'no',  'no'],
        ['Configure approver routing & thresholds',        'yes', 'no',  'no',  'no'],
    ]],
    ['group' => 'Security & Audit Logs', 'rows' => [
        ['View staff activity & approval audit logs',      'yes', 'lim', 'no',  'yes'],
        ['Export CSV / PDF compliance reports',            'yes', 'yes', 'no',  'yes'],
    ]],
];

$nvCorpWalletFees = [
    'rates_pct' => [
        'Bank transfer'  => 0.0,
        'Mobile money'   => 0.5,
        'Corporate card' => 1.5,
    ],
    'presets' => [
        'low_rate'  => [500, 1000, 2500, 5000],
        'high_rate' => [100000, 500000, 1000000, 2500000],
        'high_rate_threshold' => 100,
    ],
];

$nvCorpSupportMeta = [
    'desk_badge'    => 'Corporate Priority Desk',
    'desk_title'    => 'Dedicated corporate support',
    'desk_sub'      => 'Direct assistance for approval limits, bulk CSV mapping, invoices, and multi-currency wallets.',
    'ticket_prefix' => 'CTK',
    'categories'    => ['Governance', 'Approvals', 'Campaigns', 'Bulk orders', 'Wallet & Billing', 'Security'],
    'priorities'    => ['Normal', 'High', 'Urgent'],
    'default_tab'   => 'tickets',
    'api'           => [
        'endpoint_base' => $nvCorpApi['endpoint_base'],
        'csrf_header'   => $nvCorpApi['csrf_header'],
        'routes'        => [
            'create_ticket' => $nvCorpApi['routes']['support.create_ticket']['path'],
            'reply_ticket'  => $nvCorpApi['routes']['support.reply_ticket']['path'],
            'update_status' => $nvCorpApi['routes']['support.update_status']['path'],
        ],
    ],
];

$nvCorpHelpGuides = [
    ['q' => 'How does dual-approval governance work for high-value orders?', 'a' => 'Orders below your single-approval threshold auto-approve immediately. Requests between the single and dual thresholds require one authorised approver, while requests above the dual threshold require sign-off from two distinct approvers before fulfilment.'],
    ['q' => 'How do department budgets and exception requests interact?', 'a' => 'Every reward request, campaign, and bulk batch is mapped to a department cost centre. When a request exceeds the remaining monthly budget, it is routed to the Exceptions tab in Approvals so finance admins can approve, reject, or adjust the budget limit.'],
    ['q' => 'How do I upload a bulk CSV and retry failed deliveries?', 'a' => 'Upload a CSV with columns recipient, product, and amount_usd in Bulk orders. Rows are validated immediately in your browser before submission. If any item fails at the supplier after submission, open the batch breakdown modal to edit the recipient and retry failed rows individually or all at once.'],
    ['q' => 'How does multi-currency wallet prefunding and invoicing work?', 'a' => 'Fund your USD, NGN, GBP, EUR, or KES corporate wallets via bank transfer, card, or mobile money. Native wallet balances are held separately from pending and reserved amounts, and paid invoices immediately expose downloadable receipts and monthly CSV statements.'],
    ['q' => 'How are staff role permissions and 2FA enforced?', 'a' => 'Corporate admins manage all settings and signatories, Approvers sign off requests within thresholds, Requesters submit reward orders, and Finance viewers get read-only reporting access. Enforce 2FA across all team roles under Security and audit sign-ins inside Staff activity.'],
];
