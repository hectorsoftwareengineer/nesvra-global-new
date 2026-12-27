<?php

declare(strict_types=1);
/**
 * Shared Shop & Rewards Data Model (app/dashboard/partials/shop-data.php)
 * Single source of truth for cart, wishlist, compare, offers, rewards, and referrals.
 * Syncs via localStorage: nv_cart_v1, nv_saved_later_v1, nv_wishlist_v1, nv_cart_promo_v1, nv_rewards_v1.
 */

$nvShopCartSeed = [
    ['id' => 'PRD-APL-25',  'name' => 'Apple Gift Card ($25)',          'cat' => 'Gift cards', 'region' => 'United States', 'logo' => '../assets/images/brands/apple.svg',       'bg' => '#1D1D1F', 'usd' => 25.00,  'qty' => 1],
    ['id' => 'PRD-PSN-50',  'name' => 'PlayStation Store ($50)',        'cat' => 'Gaming',     'region' => 'United States', 'logo' => '../assets/images/brands/playstation.svg', 'bg' => '#00439C', 'usd' => 50.00,  'qty' => 1],
    ['id' => 'PRD-ESM-EU10','name' => 'Europe 10 GB Travel eSIM',       'cat' => 'eSIM',       'region' => '34 EU Countries','logo' => '',                                     'bg' => '#2B5BFF', 'usd' => 14.50,  'qty' => 1, 'mono' => 'EU'],
];

$nvShopSavedLaterSeed = [
    ['id' => 'PRD-FIG-PRO', 'name' => 'Figma Professional (Annual)',    'cat' => 'Software',   'region' => 'Global',        'logo' => '../assets/images/brands/figma.svg',       'bg' => '#7C3AED', 'usd' => 107.10, 'qty' => 1],
];

$nvShopWishlistSeed = [
    ['id' => 'PRD-AMZ-50',  'name' => 'Amazon Gift Card ($50)',         'cat' => 'Gift cards', 'region' => 'United States', 'logo' => '../assets/images/brands/amazon.svg',      'bg' => '#FF9900', 'usd' => 50.00],
    ['id' => 'PRD-STM-20',  'name' => 'Steam Wallet ($20)',             'cat' => 'Gaming',     'region' => 'Global USD',    'logo' => '../assets/images/brands/steam.svg',       'bg' => '#1B2838', 'usd' => 20.00],
    ['id' => 'PRD-NVPN-1Y', 'name' => 'NordVPN Complete (1-Year Key)',  'cat' => 'Software',   'region' => '6 Devices',     'logo' => '../assets/images/brands/nordvpn.svg',     'bg' => '#2563EB', 'usd' => 31.20],
    ['id' => 'PRD-NFLX-30', 'name' => 'Netflix Gift Card ($30)',        'cat' => 'Gift cards', 'region' => 'United States', 'logo' => '../assets/images/brands/netflix.svg',     'bg' => '#E50914', 'usd' => 30.00],
    ['id' => 'PRD-ESM-UK5', 'name' => 'United Kingdom 5 GB eSIM',       'cat' => 'eSIM',       'region' => 'UK (5G Ready)', 'logo' => '',                                      'bg' => '#061B52', 'usd' => 9.50, 'mono' => 'UK'],
];

$nvShopComparePlans = [];
if (is_file(dirname(__DIR__, 2) . '/data/platform-api.php')) {
    require_once dirname(__DIR__, 2) . '/data/platform-api.php';
    foreach (array_slice(nv_platform_esims(null, '../'), 0, 5) as $idx => $ep) {
        $gbVal = (float) ($ep['data_gb'] ?? 0);
        $dataLbl = $gbVal > 0 ? (rtrim(rtrim(number_format($gbVal, 1), '0'), '.') . ' GB') : 'Unlimited';
        $scopeLbl = (string) ($ep['coverage'] ?? ucfirst((string) ($ep['scope'] ?? 'Global')));
        $nvShopComparePlans[] = [
            'id'      => 'PRD-ESM-' . strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) ($ep['slug'] ?? ('PLAN' . $idx))), 0, 6)),
            'slug'    => (string) ($ep['slug'] ?? ''),
            'name'    => (string) ($ep['name'] ?? 'Travel eSIM'),
            'region'  => $scopeLbl,
            'data'    => $dataLbl,
            'gb'      => $gbVal > 0 ? $gbVal : 50,
            'days'    => (int) ($ep['days'] ?? 30) . ' days',
            'speed'   => (string) ($ep['network'] ?? '5G / LTE'),
            'hotspot' => 'Included',
            'usd'     => (float) ($ep['price'] ?? 15.00),
            'best'    => $idx === 0,
        ];
    }
}
if (!$nvShopComparePlans) {
    $nvShopComparePlans = [
        ['id' => 'PRD-ESM-EU10', 'name' => 'Europe 10 GB',         'region' => '34 EU Countries', 'data' => '10 GB', 'gb' => 10, 'days' => '30 days', 'speed' => '5G / LTE', 'hotspot' => 'Included', 'usd' => 14.50, 'best' => true],
        ['id' => 'PRD-ESM-UK5',  'name' => 'United Kingdom 5 GB',  'region' => 'United Kingdom',  'data' => '5 GB',  'gb' => 5,  'days' => '15 days', 'speed' => '5G / LTE', 'hotspot' => 'Included', 'usd' => 9.50,  'best' => false],
        ['id' => 'PRD-ESM-US10', 'name' => 'United States 10 GB',  'region' => 'USA (T-Mobile)',  'data' => '10 GB', 'gb' => 10, 'days' => '30 days', 'speed' => '5G Ultra', 'hotspot' => 'Included', 'usd' => 16.00, 'best' => false],
        ['id' => 'PRD-ESM-GL3',  'name' => 'Global Explorer 3 GB', 'region' => '112 Countries',   'data' => '3 GB',  'gb' => 3,  'days' => '30 days', 'speed' => '4G / 5G',  'hotspot' => 'Included', 'usd' => 19.00, 'best' => false],
        ['id' => 'PRD-ESM-AF5',  'name' => 'Africa Regional 5 GB', 'region' => '14 African Mkts', 'data' => '5 GB',  'gb' => 5,  'days' => '15 days', 'speed' => '4G LTE',   'hotspot' => 'Included', 'usd' => 13.50, 'best' => false],
    ];
}

$nvShopOffers = [
    ['code' => 'NESVRA10',  'badge' => '10% OFF', 'type' => 'pct',   'val' => 10, 'min' => 25, 'title' => '10% off gift cards & gaming',   'desc' => 'Applies to orders of $25.00 or more across Gift cards and Gaming.', 'ends' => 'Dec 31, 2026', 'status' => 'Active',        'terms' => 'Valid once per customer on orders of $25.00 USD or above. Cannot be combined with another promo code.'],
    ['code' => 'ESIM5',     'badge' => '$5 OFF',  'type' => 'fixed', 'val' => 5,  'min' => 12, 'title' => 'Save $5 on any Travel eSIM',    'desc' => 'Instant $5.00 discount on any regional or global eSIM plan.',       'ends' => 'Jan 15, 2027', 'status' => 'Active',        'terms' => 'Valid on eSIM plans priced at $12.00 USD or more. Automatically deducted at checkout.'],
    ['code' => 'WELCOME5',  'badge' => '$5 OFF',  'type' => 'fixed', 'val' => 5,  'min' => 15, 'title' => 'Member appreciation credit',    'desc' => 'Flat $5.00 off software licences or digital gift bundles.',         'ends' => 'Nov 30, 2026', 'status' => 'Expiring soon', 'terms' => 'Minimum cart subtotal of $15.00 USD required. Expires Nov 30, 2026 at 23:59 UTC.'],
    ['code' => 'GAMING15',  'badge' => '15% OFF', 'type' => 'pct',   'val' => 15, 'min' => 40, 'title' => 'Weekend Gaming Wallet Boost',   'desc' => '15% off PlayStation, Steam, and Roblox top-ups over $40.',          'ends' => 'Dec 28, 2026', 'status' => 'Active',        'terms' => 'Applies to Gaming orders of $40.00 USD or more. Maximum discount $15.00 USD.'],
];

$nvRewardsSeed = [
    'points'   => 1240,
    'tier'     => 'Silver',
    'nextTier' => 'Gold',
    'nextAt'   => 2500,
    'expiring' => 120,
    'ledger'   => [
        ['id' => 'RWD-904', 'date' => 'Nov 22, 2026', 'source' => 'Cashback on PlayStation Store ($50)', 'pts' => 150,  'status' => 'Completed'],
        ['id' => 'RWD-891', 'date' => 'Nov 16, 2026', 'source' => 'Referral bonus: Tunde Adebayo',       'pts' => 500,  'status' => 'Completed'],
        ['id' => 'RWD-874', 'date' => 'Nov 09, 2026', 'source' => 'Cashback on Europe 10 GB eSIM',       'pts' => 90,   'status' => 'Completed'],
        ['id' => 'RWD-860', 'date' => 'Oct 28, 2026', 'source' => 'Points redeemed at Cart checkout',    'pts' => -300, 'status' => 'Completed'],
        ['id' => 'RWD-842', 'date' => 'Oct 14, 2026', 'source' => 'Welcome bonus & first recharge',      'pts' => 800,  'status' => 'Completed'],
    ],
];

$nvReferralsSeed = [
    ['id' => 'REF-401', 'friend' => 'Tunde Adebayo', 'email' => 'tunde.a@example.com', 'joined' => 'Nov 12, 2026', 'ordered' => true,  'usd' => 5.00, 'status' => 'Paid'],
    ['id' => 'REF-396', 'friend' => 'Amara Mensah',  'email' => 'amara.m@example.com', 'joined' => 'Nov 04, 2026', 'ordered' => true,  'usd' => 5.00, 'status' => 'Paid'],
    ['id' => 'REF-389', 'friend' => 'Zainab Bello',  'email' => 'zainab@example.com',  'joined' => 'Nov 19, 2026', 'ordered' => false, 'usd' => 5.00, 'status' => 'Pending'],
    ['id' => 'REF-371', 'friend' => 'David Kariuki', 'email' => 'david.k@example.com', 'joined' => 'Oct 02, 2026', 'ordered' => false, 'usd' => 5.00, 'status' => 'Expired'],
];
