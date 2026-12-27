<?php

declare(strict_types=1);
/**
 * Corporate Workspace Router (app/corporate/index.php)
 * Plugs directly into the shared multi-workspace shell in app/dashboard/partials/.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/corporate-data.php';

$nvCorpAliases = [
    ''                 => 'overview',
    'home'             => 'overview',
    'profile'          => 'organisation',
    'verification'     => 'organisation',
    'locations'        => 'organisation',
    'billing'          => 'organisation',
    'terms'            => 'organisation',
    'settings'         => 'organisation',
    'departments'      => 'budgets',
    'cost-centres'     => 'budgets',
    'roles'            => 'staff',
    'approvers'        => 'staff',
    'staff-activity'   => 'staff',
    'bulk-order'       => 'bulk',
    'bulk-airtime'     => 'bulk',
    'rewards'          => 'campaigns',
    'recipients'       => 'campaigns',
    'delivery'         => 'campaigns',
    'orders'           => 'bulk',
    'request'          => 'approvals',
    'approval-history' => 'approvals',
    'exceptions'       => 'approvals',
    'payment-methods'  => 'wallet',
    'transactions'     => 'wallet',
    'statements'       => 'wallet',
    'refunds'          => 'invoices',
    'reports'          => 'analytics',
    'exports'          => 'analytics',
];

$nvWorkspace = [
    'id'               => 'corporate',
    'name'             => 'Corporate workspace',
    'titleSuffix'      => 'NESVRA Corporate',
    'navAriaLabel'     => 'Corporate dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvCorpAliases,
    'extraTitles'      => [],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => $nvCorpNotifs,
    'user'             => [
        'name'   => $nvCorpProfile['trading'],
        'role'   => $nvCorpProfile['role'],
        'email'  => $nvCorpProfile['email'],
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Welcome back, ' . $nvCorpProfile['trading'],
    'overviewSubtitle' => 'Monitor department budgets, approval requests, employee rewards, and corporate spend.',
    'spotlight'        => [
        'title' => '4 requests awaiting approval',
        'sub'   => 'Open approval inbox',
        'href'  => 'index.php?page=approvals',
        'aria'  => 'Open approval inbox',
    ],
    'profileHref'      => 'index.php?page=organisation',
    'profileMenu'      => [
        ['label' => 'Organisation & KYB', 'href' => 'index.php?page=organisation', 'svg' => '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>'],
        ['label' => 'Employees',          'href' => 'index.php?page=employees',    'svg' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['label' => 'Dashboard access',   'href' => 'index.php?page=staff',        'svg' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>'],
        ['label' => 'Security',           'href' => 'index.php?page=security',     'svg' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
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
    <span class="nv-stage-blank__badge"><?= htmlspecialchars($activeGroup . ' / ' . $activeLabel, ENT_QUOTES, 'UTF-8') ?></span>
    <h2><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></h2>
    <p>This Corporate module is queued in the next build phase. Use the sidebar to return to <strong>Organisation overview</strong>.</p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
