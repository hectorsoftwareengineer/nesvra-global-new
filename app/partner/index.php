<?php

declare(strict_types=1);
/**
 * Partner Workspace Router (app/partner/index.php)
 * Plugs directly into the shared Tostra multi-workspace shell in app/dashboard/partials/.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/partner-data.php';

$nvPartAliases = [
    ''            => 'overview',
    'home'        => 'overview',
    'campaigns'   => 'links',
    'access'      => 'tenant',
    'reports'     => 'usage',
    'permissions' => 'profile',
    'alerts'      => 'notifications',
    'help'        => 'support',
];

$nvWorkspace = [
    'id'               => 'partner',
    'name'             => 'Partner workspace',
    'titleSuffix'      => 'NESVRA Partner',
    'navAriaLabel'     => 'Partner dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvPartAliases,
    'extraTitles'      => [
        'notifications' => ['Alerts', 'Notifications'],
    ],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => $nvPartNotifs,
    'user'             => [
        'name'   => $nvPartProfile['org'],
        'role'   => $nvPartProfile['tier'],
        'email'  => $nvPartProfile['email'],
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Welcome back, ' . $nvPartProfile['org'],
    'overviewSubtitle' => 'Track affiliate links, attributed conversions, commissions, and white-label launch status.',
    'pageSubtitles'    => [
        'application'   => 'Track your Affiliate, White-label, and Reseller programme approvals and KYB onboarding.',
        'links'         => 'Create tracked referral links, build UTM campaigns, and monitor conversion ROI.',
        'conversions'   => 'Privacy-safe attributed orders across your referral links and campaigns. Customer PII is masked.',
        'commissions'   => 'Review division commission rates, refund hold windows, and monthly earnings statements.',
        'payouts'       => 'Withdraw eligible earnings to ' . $nvPartProfile['payout_bank'] . ' and download paid receipts.',
        'tenant'        => 'Manage tenant ' . $nvPartTenant['id'] . ', enabled storefront modules, and approved market countries.',
        'branding'      => 'Customize your white-label storefront colours, logo, and copy with a live preview.',
        'domain'        => 'Connect your custom domain, verify DNS records, and monitor HTTPS certificate status.',
        'usage'         => 'Storefront traffic, orders by division, and top market performance in ' . $nvPartCurrency . '.',
        'profile'       => 'Manage company details, settlement bank account, payout currency, and partner permissions.',
        'security'      => 'Protect payout requests, bank edits, and domain settings with 2FA and active session controls.',
        'support'       => 'Contact the NESVRA Partnerships Desk or browse affiliate and white-label guides.',
        'notifications' => 'Recent conversion alerts, DNS checks, and payout updates across your partner account.',
    ],
    'spotlight'        => [
        'title' => 'Eligible: ' . nv_part_fmt((float) $nvPartMetrics['eligible_payout_usd']),
        'sub'   => 'Ready for payout',
        'href'  => 'index.php?page=payouts',
        'aria'  => 'Open partner payouts',
    ],
    'profileHref'      => 'index.php?page=profile',
    'profileMenu'      => [
        [
            'label' => 'Links & campaigns',
            'href'  => 'index.php?page=links',
            'svg'   => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        ],
        [
            'label' => 'Storefront & access',
            'href'  => 'index.php?page=tenant',
            'svg'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>',
        ],
        [
            'label' => 'Partner profile',
            'href'  => 'index.php?page=profile',
            'svg'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
    ],
];

require dirname(__DIR__) . '/dashboard/partials/layout-start.php';
require __DIR__ . '/partials/api-client.php';
require __DIR__ . '/partials/top-bar.php';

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
        This Partner module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Partner overview</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Partner overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
