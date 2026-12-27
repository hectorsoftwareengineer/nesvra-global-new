<?php

declare(strict_types=1);
/**
 * Merchant Workspace Router (app/merchant/index.php)
 * Plugs directly into the shared multi-workspace shell in app/dashboard/partials/.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/merchant-data.php';

$nvMerchantAliases = [
    ''                  => 'overview',
    'home'              => 'overview',
    'notices'           => 'notifications',
    'exports'           => 'analytics',
    'fulfilment'        => 'orders',
    'bulk-order'        => 'bulk-orders',
    'pricing-rules'     => 'pricing',
    'fees'              => 'pricing',
    'top-up'            => 'balances',
    'fx'                => 'balances',
    'ledger'            => 'transactions',
    'statements'        => 'settlements',
    'reconciliation'    => 'settlements',
    'billing'           => 'invoices',
    'profile'           => 'business',
    'verification'      => 'business',
    'owners'            => 'business',
    'locations'         => 'business',
    'tax'               => 'business',
    'roles'             => 'team',
    'activity'          => 'team',
    'terms'             => 'settings',
    'account-manager'   => 'support',
];

$nvWorkspace = [
    'id'               => 'merchant',
    'name'             => 'Merchant workspace',
    'titleSuffix'      => 'NESVRA Merchant',
    'navAriaLabel'     => 'Merchant dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvMerchantAliases,
    'extraTitles'      => [],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => $nvMerchantNotifs,
    'user'             => [
        'name'   => $nvMerchantProfile['trading'],
        'role'   => $nvMerchantProfile['role'],
        'email'  => $nvMerchantProfile['email'],
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Welcome back, ' . $nvMerchantProfile['trading'],
    'overviewSubtitle' => 'Monitor wholesale orders, multi-currency settlements, API health, and payouts.',
    'spotlight'        => [
        'title' => 'Next settlement: ' . nv_fmt_local((float) $nvMerchantProfile['next_settle_usd']),
        'sub'   => 'Scheduled for tomorrow',
        'href'  => 'index.php?page=settlements',
        'aria'  => 'View settlements',
    ],
    'profileHref'      => 'index.php?page=business',
    'profileMenu'      => [
        [
            'label' => 'Business profile',
            'href'  => 'index.php?page=business',
            'svg'   => '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>',
        ],
        [
            'label' => 'KYB verification',
            'href'  => 'index.php?page=business&tab=kyb',
            'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        ],
        [
            'label' => 'Business settings',
            'href'  => 'index.php?page=settings',
            'svg'   => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.68.3 1.15.96 1.15 1.72S20.08 14.7 19.4 15z"/>',
        ],
    ],
];

require dirname(__DIR__) . '/dashboard/partials/layout-start.php';
require __DIR__ . '/partials/api-client.php';

$pageFile = __DIR__ . '/pages/' . $activeSlug . '.php';
if (preg_match('/^[a-z0-9-]+$/', $activeSlug) && is_file($pageFile)) {
    require $pageFile;
} else {
?>
<div class="nv-stage-blank">
    <span class="nv-stage-blank__badge">
        <?= htmlspecialchars($activeGroup . ' / ' . $activeLabel, ENT_QUOTES, 'UTF-8') ?>
    </span>
    <h2><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></h2>
    <p>
        This Merchant module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Business overview</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Business overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
