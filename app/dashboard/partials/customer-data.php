<?php

declare(strict_types=1);
/**
 * Customer Workspace Single Source of Truth Data Store (app/dashboard/partials/customer-data.php)
 * Keeps Ada Okafor's multi-currency wallets, orders, receipts, ledger, monthly limits,
 * shop/travel seeds, and API route registry consistent across all 48 Customer views.
 */
require_once __DIR__ . '/wallets-data.php';
require_once dirname(__DIR__, 2) . '/data/platform-api.php';
require_once __DIR__ . '/shop-data.php';
require_once __DIR__ . '/travel-data.php';
require_once __DIR__ . '/notifications-data.php';
require_once __DIR__ . '/support-data.php';

$nvCustomerApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch()
    'csrf_header'   => 'X-CSRF-Token',
    'timeout_ms'    => 10000,
    'routes'        => [
        'overview.snapshot'        => ['method' => 'GET',  'path' => '/api/customer/overview'],
        'wallet.deposit'           => ['method' => 'POST', 'path' => '/api/customer/wallet/deposit'],
        'wallet.send'              => ['method' => 'POST', 'path' => '/api/customer/wallet/send'],
        'wallet.withdraw'          => ['method' => 'POST', 'path' => '/api/customer/wallet/withdraw'],
        'wallet.exchange'          => ['method' => 'POST', 'path' => '/api/customer/wallet/exchange'],
        'wallet.card_action'       => ['method' => 'POST', 'path' => '/api/customer/wallet/cards/action'],
        'wallet.add_beneficiary'   => ['method' => 'POST', 'path' => '/api/customer/wallet/beneficiaries'],
        'recharge.airtime'         => ['method' => 'POST', 'path' => '/api/customer/recharge/airtime'],
        'recharge.data'            => ['method' => 'POST', 'path' => '/api/customer/recharge/data'],
        'recharge.bulk'            => ['method' => 'POST', 'path' => '/api/customer/recharge/bulk'],
        'recharge.schedule_create' => ['method' => 'POST', 'path' => '/api/customer/recharge/scheduled'],
        'recharge.schedule_toggle' => ['method' => 'POST', 'path' => '/api/customer/recharge/scheduled/status'],
        'recharge.save_number'     => ['method' => 'POST', 'path' => '/api/customer/recharge/numbers'],
        'recharge.delete_number'   => ['method' => 'POST', 'path' => '/api/customer/recharge/numbers/delete'],
        'bills.pay'                => ['method' => 'POST', 'path' => '/api/customer/bills/pay'],
        'bills.verify'             => ['method' => 'POST', 'path' => '/api/customer/bills/verify'],
        'bills.save_biller'        => ['method' => 'POST', 'path' => '/api/customer/bills/saved'],
        'bills.delete_biller'      => ['method' => 'POST', 'path' => '/api/customer/bills/saved/delete'],
        'esim.buy'                 => ['method' => 'POST', 'path' => '/api/customer/esims/buy'],
        'esim.topup'               => ['method' => 'POST', 'path' => '/api/customer/esims/topup'],
        'catalog.buy'              => ['method' => 'POST', 'path' => '/api/customer/catalog/buy'],
        'catalog.add_cart'         => ['method' => 'POST', 'path' => '/api/customer/cart/add'],
        'catalog.toggle_wishlist'  => ['method' => 'POST', 'path' => '/api/customer/wishlist/toggle'],
        'cart.checkout'            => ['method' => 'POST', 'path' => '/api/customer/cart/checkout'],
        'cart.update'              => ['method' => 'POST', 'path' => '/api/customer/cart/update'],
        'orders.reorder'           => ['method' => 'POST', 'path' => '/api/customer/orders/reorder'],
        'orders.export'            => ['method' => 'POST', 'path' => '/api/customer/orders/export'],
        'codes.reveal'             => ['method' => 'POST', 'path' => '/api/customer/codes/reveal'],
        'gifts.add_recipient'      => ['method' => 'POST', 'path' => '/api/customer/gifts/recipients'],
        'gifts.delete_recipient'   => ['method' => 'POST', 'path' => '/api/customer/gifts/recipients/delete'],
        'travel.book_flight'       => ['method' => 'POST', 'path' => '/api/customer/travel/flights/book'],
        'travel.book_hotel'        => ['method' => 'POST', 'path' => '/api/customer/travel/hotels/book'],
        'travel.cancel_booking'    => ['method' => 'POST', 'path' => '/api/customer/travel/bookings/cancel'],
        'travel.save_passenger'    => ['method' => 'POST', 'path' => '/api/customer/travel/passengers'],
        'travel.delete_passenger'  => ['method' => 'POST', 'path' => '/api/customer/travel/passengers/delete'],
        'offers.apply'             => ['method' => 'POST', 'path' => '/api/customer/offers/apply'],
        'rewards.redeem'           => ['method' => 'POST', 'path' => '/api/customer/rewards/redeem'],
        'referrals.share'          => ['method' => 'POST', 'path' => '/api/customer/referrals/share'],
        'support.create_ticket'    => ['method' => 'POST', 'path' => '/api/customer/support/tickets'],
        'support.reply_ticket'     => ['method' => 'POST', 'path' => '/api/customer/support/reply'],
        'support.update_status'    => ['method' => 'POST', 'path' => '/api/customer/support/status'],
        'support.feedback'         => ['method' => 'POST', 'path' => '/api/customer/support/feedback'],
        'notifications.mark_read'  => ['method' => 'POST', 'path' => '/api/customer/notifications/read'],
        'notifications.mark_all'   => ['method' => 'POST', 'path' => '/api/customer/notifications/read-all'],
        'account.save_profile'     => ['method' => 'POST', 'path' => '/api/customer/account/profile'],
        'account.save_prefs'       => ['method' => 'POST', 'path' => '/api/customer/account/preferences'],
        'account.save_payment'     => ['method' => 'POST', 'path' => '/api/customer/account/payment-methods'],
        'account.close'            => ['method' => 'POST', 'path' => '/api/customer/account/close'],
        'verify.submit'            => ['method' => 'POST', 'path' => '/api/customer/verify/submit'],
        'security.update_2fa'      => ['method' => 'POST', 'path' => '/api/customer/security/2fa'],
        'security.revoke_device'   => ['method' => 'POST', 'path' => '/api/customer/security/devices/revoke'],
        'security.signout_session' => ['method' => 'POST', 'path' => '/api/customer/security/sessions/signout'],
        'security.reset_password'  => ['method' => 'POST', 'path' => '/api/customer/security/password'],
        'security.reset_pin'       => ['method' => 'POST', 'path' => '/api/customer/security/pin'],
    ],
];

if (!function_exists('nv_customer_api_fetch')) {
    function nv_customer_api_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvCustomerApi;
        $base = rtrim((string) ($nvCustomerApi['server_base'] ?? ''), '/');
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

$nvCustomerProfile = [
    'name'              => 'Ada Okafor',
    'email'             => 'ada.okafor@nesvra.example',
    'phone'             => '+234 803 551 0912',
    'country'           => 'Nigeria',
    'tier'              => 'Level 1',
    'role'              => 'Customer · Level 1',
    'reward_pts'        => 1240,
    'reward_usd'        => 12.40,
    'monthly_limit_usd' => 1000.00,
    'referral_code'     => 'ADA-NSV-24',
];

$nvCustomerDefaultCountry = nv_platform_country_code((string) ($nvCustomerProfile['country'] ?? 'Nigeria'), 'NG');
$nvCustomerCountryWalletMap = [
    'NG' => 'NGN',
    'GH' => 'GHS',
    'KE' => 'KES',
    'GB' => 'GBP',
    'US' => 'USD',
];
$nvCustomerDefaultWallet = $nvCustomerCountryWalletMap[$nvCustomerDefaultCountry] ?? 'USD';

$nvCustomerWallets = nv_get_wallets(1.0);
$nvCustomerTotalUsd = nv_wallets_usd_total($nvCustomerWallets);

// Canonical 12 orders (November completed spend sums to exact $294.80)
$nvCustomerOrders = [
    ['id' => 'ORD-8421', 'item' => 'Amazon Gift Card $50',       'service' => 'Gift cards',       'group' => 'Gift cards',       'tone' => 'orange',  'date' => 'Nov 24, 2:14 PM',  'date_short' => 'Nov 24, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'TXN-991042', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 50.00,  'fee' => 0.00],
    ['id' => 'ORD-8418', 'item' => 'MTN 5GB Data Bundle',        'service' => 'Mobile data',      'group' => 'Connectivity',     'tone' => 'sky',     'date' => 'Nov 23, 6:40 PM',  'date_short' => 'Nov 23, 2026', 'recipient' => '+234 803 551 0912',         'method' => 'NGN Wallet',       'ref' => 'TXN-990817', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 8.50,   'fee' => 0.00],
    ['id' => 'ORD-8412', 'item' => 'Europe Travel eSIM · 10 GB', 'service' => 'eSIM',             'group' => 'Connectivity',     'tone' => 'violet',  'date' => 'Nov 22, 11:05 AM', 'date_short' => 'Nov 22, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'EUR Wallet',       'ref' => 'TXN-990411', 'status' => 'Pending',   'cls' => 'is-warn', 'usd' => 24.00,  'fee' => 0.00],
    ['id' => 'ORD-8407', 'item' => 'Steam PC Wallet Code $25',   'service' => 'Gaming',           'group' => 'Gaming',           'tone' => 'blue',    'date' => 'Nov 20, 9:32 PM',  'date_short' => 'Nov 20, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'TXN-989744', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 25.00,  'fee' => 0.00],
    ['id' => 'ORD-8401', 'item' => 'IKEDC Prepaid Power',        'service' => 'Bills',            'group' => 'Connectivity',     'tone' => 'teal',    'date' => 'Nov 18, 4:19 PM',  'date_short' => 'Nov 18, 2026', 'recipient' => 'Meter 0419-8820-11',        'method' => 'NGN Wallet',       'ref' => 'TXN-989210', 'status' => 'Pending',   'cls' => 'is-warn', 'usd' => 30.00,  'fee' => 0.00],
    ['id' => 'ORD-8396', 'item' => 'NordVPN, 1 year licence',    'service' => 'Digital products', 'group' => 'Digital products', 'tone' => 'blue',    'date' => 'Nov 16, 1:08 PM',  'date_short' => 'Nov 16, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'TXN-988632', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 31.20,  'fee' => 0.00],
    ['id' => 'ORD-8392', 'item' => 'Netflix Gift Card $30',      'service' => 'Gift cards',       'group' => 'Gift cards',       'tone' => 'orange',  'date' => 'Nov 14, 7:55 PM',  'date_short' => 'Nov 14, 2026', 'recipient' => 'kofi.m@example.com',        'method' => 'USD Wallet',       'ref' => 'TXN-988190', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 30.00,  'fee' => 0.00],
    ['id' => 'ORD-8389', 'item' => 'PlayStation Credit $15',     'service' => 'Gaming',           'group' => 'Gaming',           'tone' => 'blue',    'date' => 'Nov 12, 10:22 AM', 'date_short' => 'Nov 12, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'TXN-987740', 'status' => 'Cancelled', 'cls' => 'is-info', 'usd' => 15.00,  'fee' => 0.00],
    ['id' => 'ORD-8384', 'item' => 'Airtel Airtime Top-up',      'service' => 'Airtime',          'group' => 'Connectivity',     'tone' => 'emerald', 'date' => 'Nov 10, 3:47 PM',  'date_short' => 'Nov 10, 2026', 'recipient' => '+234 802 908 4412',         'method' => 'NGN Wallet',       'ref' => 'TXN-987205', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 10.00,  'fee' => 0.00],
    ['id' => 'ORD-8379', 'item' => 'Figma Pro, 1 year licence',  'service' => 'Digital products', 'group' => 'Digital products', 'tone' => 'violet',  'date' => 'Nov 08, 5:14 PM',  'date_short' => 'Nov 08, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'EUR Wallet',       'ref' => 'TXN-986599', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 107.10, 'fee' => 0.00],
    ['id' => 'ORD-8374', 'item' => 'Apple Store Card $25',       'service' => 'Gift cards',       'group' => 'Gift cards',       'tone' => 'slate',   'date' => 'Nov 05, 12:30 PM', 'date_short' => 'Nov 05, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'TXN-986121', 'status' => 'Failed',    'cls' => 'is-bad',  'usd' => 25.00,  'fee' => 0.00],
    ['id' => 'ORD-8368', 'item' => 'Spotify Premium, 3 months',  'service' => 'Digital products', 'group' => 'Digital products', 'tone' => 'emerald', 'date' => 'Nov 02, 8:11 AM',  'date_short' => 'Nov 02, 2026', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'TXN-985418', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 33.00,  'fee' => 0.00],
];

// Historical completed receipts (for receipts.php Oct archive)
$nvCustomerArchiveReceipts = [
    ['inv' => 'INV-8354', 'order' => 'ORD-8354', 'item' => 'PlayStation Credit $50', 'group' => 'Gaming',     'date' => 'Oct 29, 2026', 'method' => 'USD Wallet',       'ref' => 'TXN-984901', 'usd' => 50.00, 'fee' => 0.00],
    ['inv' => 'INV-8341', 'order' => 'ORD-8341', 'item' => 'Apple Store Card $25',   'group' => 'Gift cards', 'date' => 'Oct 21, 2026', 'method' => 'Card ending 4417', 'ref' => 'TXN-984122', 'usd' => 25.00, 'fee' => 0.00],
];

// Single reconciled November spend ($294.80 exact)
$nvCustomerNovSpendUsd = round(array_sum(array_map(
    static fn(array $o): float => ($o['status'] === 'Completed') ? (float) $o['usd'] : 0.0,
    $nvCustomerOrders
)), 2);

// Monthly spending stacked chart (Nov total = 276.30 + 18.50 + 0.00 = $294.80)
$nvCustomerMonthly = [
    ['m' => 'Jun', 'gc' => 40.00,  'rc' => 22.00, 'es' => 0.00],
    ['m' => 'Jul', 'gc' => 65.00,  'rc' => 18.00, 'es' => 24.00],
    ['m' => 'Aug', 'gc' => 30.00,  'rc' => 30.00, 'es' => 0.00],
    ['m' => 'Sep', 'gc' => 80.00,  'rc' => 26.00, 'es' => 13.00],
    ['m' => 'Oct', 'gc' => 75.00,  'rc' => 34.00, 'es' => 0.00],
    ['m' => 'Nov', 'gc' => 276.30, 'rc' => 18.50, 'es' => 0.00],
];

// Canonical multi-currency wallet ledger (reconciled with $nvCustomerOrders & $nvCustomerStatements)
$nvCustomerLedger = [
    ['id' => 'TXN-991042', 'order' => 'ORD-8421', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Amazon Gift Card $50',          'date' => 'Nov 24, 2026 · 2:14 PM',  'iso' => '2026-11-24', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 50.00],
    ['id' => 'TXN-990910', 'order' => 'DEP-4402', 'cur' => 'NGN', 'type' => 'Deposit',       'dir' => 'in',  'desc' => 'Bank transfer funding',         'date' => 'Nov 24, 2026 · 1:02 PM',  'iso' => '2026-11-24', 'method' => 'NGN Bank transfer', 'balance' => 'Available', 'status' => 'Completed', 'usd' => 45000.00],
    ['id' => 'TXN-990884', 'order' => 'FX-3012',  'cur' => 'EUR', 'type' => 'Exchange',      'dir' => 'in',  'desc' => 'Converted $35.00 USD to EUR',   'date' => 'Nov 23, 2026 · 8:11 PM',  'iso' => '2026-11-23', 'method' => 'FX conversion',     'balance' => 'Available', 'status' => 'Completed', 'usd' => 32.10],
    ['id' => 'TXN-990817', 'order' => 'ORD-8418', 'cur' => 'NGN', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'MTN 5GB Data Bundle',           'date' => 'Nov 23, 2026 · 6:40 PM',  'iso' => '2026-11-23', 'method' => 'NGN Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 12920.00],
    ['id' => 'TXN-989904', 'order' => 'ORD-8389', 'cur' => 'USD', 'type' => 'Refund',        'dir' => 'in',  'desc' => 'Cancelled PlayStation credit',  'date' => 'Nov 21, 2026 · 9:15 AM',  'iso' => '2026-11-21', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 15.00],
    ['id' => 'TXN-989744', 'order' => 'ORD-8407', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Steam PC Wallet Code $25',      'date' => 'Nov 20, 2026 · 9:32 PM',  'iso' => '2026-11-20', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 25.00],
    ['id' => 'TXN-989320', 'order' => 'TRF-1184', 'cur' => 'GHS', 'type' => 'Transfer',      'dir' => 'out', 'desc' => 'Sent to Kofi Mensah',           'date' => 'Nov 19, 2026 · 3:20 PM',  'iso' => '2026-11-19', 'method' => 'GHS MoMo rail',     'balance' => 'Available', 'status' => 'Completed', 'usd' => 120.00],
    ['id' => 'TXN-989112', 'order' => 'RWD-0092', 'cur' => 'USD', 'type' => 'Reward credit', 'dir' => 'in',  'desc' => 'Referral bonus credited',       'date' => 'Nov 18, 2026 · 5:45 PM',  'iso' => '2026-11-18', 'method' => 'Rewards',           'balance' => 'Available', 'status' => 'Completed', 'usd' => 5.00],
    ['id' => 'TXN-988740', 'order' => 'WDR-2104', 'cur' => 'NGN', 'type' => 'Withdrawal',    'dir' => 'out', 'desc' => 'Bank payout ending 4417',       'date' => 'Nov 15, 2026 · 11:10 AM', 'iso' => '2026-11-15', 'method' => 'Bank ending 4417',  'balance' => 'Pending',   'status' => 'Pending',   'usd' => 5000.00],
    ['id' => 'TXN-988632', 'order' => 'ORD-8396', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'NordVPN, 1 year licence',       'date' => 'Nov 16, 2026 · 4:05 PM',  'iso' => '2026-11-16', 'method' => 'Card ending 4417',  'balance' => 'Available', 'status' => 'Completed', 'usd' => 31.20],
    ['id' => 'TXN-988190', 'order' => 'ORD-8392', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Netflix Gift Card $30',         'date' => 'Nov 14, 2026 · 7:55 PM',  'iso' => '2026-11-14', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 30.00],
    ['id' => 'TXN-987501', 'order' => 'DEP-4381', 'cur' => 'USD', 'type' => 'Deposit',       'dir' => 'in',  'desc' => 'Card funding · Visa 4417',      'date' => 'Nov 12, 2026 · 8:28 AM',  'iso' => '2026-11-12', 'method' => 'Card ending 4417',  'balance' => 'Available', 'status' => 'Completed', 'usd' => 200.00],
    ['id' => 'TXN-987205', 'order' => 'ORD-8384', 'cur' => 'NGN', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Airtel Airtime Top-up',         'date' => 'Nov 10, 2026 · 3:47 PM',  'iso' => '2026-11-10', 'method' => 'NGN Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 15200.00],
    ['id' => 'TXN-986599', 'order' => 'ORD-8379', 'cur' => 'EUR', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Figma Pro, 1 year licence',     'date' => 'Nov 08, 2026 · 10:42 AM', 'iso' => '2026-11-08', 'method' => 'EUR Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 98.53],
    ['id' => 'TXN-986120', 'order' => 'TRF-1169', 'cur' => 'USD', 'type' => 'Transfer',      'dir' => 'out', 'desc' => 'Sent to Amina Diallo',          'date' => 'Nov 05, 2026 · 2:51 PM',  'iso' => '2026-11-05', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 25.00],
    ['id' => 'TXN-985418', 'order' => 'ORD-8368', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Spotify Premium, 3 months',     'date' => 'Nov 02, 2026 · 8:11 AM',  'iso' => '2026-11-02', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 33.00],
    ['id' => 'TXN-984901', 'order' => 'ORD-8354', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'PlayStation Credit $50',        'date' => 'Oct 29, 2026 · 1:17 PM',  'iso' => '2026-10-29', 'method' => 'USD Wallet',        'balance' => 'Available', 'status' => 'Completed', 'usd' => 50.00],
];

// Monthly statements reconciled with closing wallet balances
$nvCustomerStatements = [
    ['id' => 'STM-2026-11-USD', 'cur' => 'USD', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 192.70,   'inflows' => 220.00,   'outflows' => 164.20,   'closing' => 248.50,   'txns' => 8,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-NGN', 'cur' => 'NGN', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 73520.00, 'inflows' => 45000.00, 'outflows' => 33120.00, 'closing' => 85400.00, 'txns' => 4,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-EUR', 'cur' => 'EUR', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 98.53,    'inflows' => 32.10,    'outflows' => 98.53,    'closing' => 32.10,    'txns' => 2,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-GHS', 'cur' => 'GHS', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 0.00,     'inflows' => 260.00,   'outflows' => 120.00,   'closing' => 140.00,   'txns' => 2,  'status' => 'Ready'],
    ['id' => 'STM-2026-10-USD', 'cur' => 'USD', 'period' => 'October 2026',   'range' => 'Oct 01 to Oct 31, 2026', 'opening' => 249.20,   'inflows' => 252.50,   'outflows' => 309.00,   'closing' => 192.70,   'txns' => 14, 'status' => 'Ready'],
    ['id' => 'STM-2026-09-USD', 'cur' => 'USD', 'period' => 'September 2026', 'range' => 'Sep 01 to Sep 30, 2026', 'opening' => 301.50,   'inflows' => 180.00,   'outflows' => 232.30,   'closing' => 249.20,   'txns' => 11, 'status' => 'Ready'],
];

// Combined USD-equivalent limits reconciled with $nvCustomerNovSpendUsd ($294.80)
$nvCustomerLimits = [
    ['label' => 'Daily spend',        'desc' => 'Purchases across gift cards, eSIMs and bills', 'used' => 50.00,                  'cap' => 500.00,  'reset' => 'Resets daily at 00:00 UTC'],
    ['label' => 'Monthly spend',      'desc' => 'Combined purchases and wallet activity',       'used' => $nvCustomerNovSpendUsd, 'cap' => 1000.00, 'reset' => 'Resets Dec 01, 2026'],
    ['label' => 'Single transfer',    'desc' => 'Maximum per peer or bank transfer',            'used' => 25.00,                  'cap' => 250.00,  'reset' => 'Per transaction limit'],
    ['label' => 'Daily withdrawal',   'desc' => 'Bank and mobile money payouts',                'used' => 3.29,                   'cap' => 300.00,  'reset' => 'Resets daily at 00:00 UTC'],
    ['label' => 'Virtual card spend', 'desc' => 'Online checkout via virtual USD card',         'used' => 138.30,                 'cap' => 500.00,  'reset' => 'Resets Dec 01, 2026'],
];
