<?php

declare(strict_types=1);
/**
 * Developer Workspace Router (app/developer/index.php)
 * Plugs directly into the shared multi-workspace shell in app/dashboard/partials/.
 * Default entry is Get started until Production access is Approved.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/developer-data.php';

$nvDevSession = nv_dev_require_session();
$nvDevDefaultPage = !empty($nvDevIsLiveApproved) ? 'overview' : 'get-started';

$nvDevAliases = [
    ''                 => $nvDevDefaultPage,
    'home'             => $nvDevDefaultPage,
    'checklist'        => 'get-started',
    'sandbox'          => 'keys',
    'webhooks/history' => 'webhooks',
    'test'             => 'console',
    'alerts'           => 'notifications',
    'help'             => 'support',
    'billing'          => 'wallet',
];

$nvWorkspace = [
    'id'               => 'developer',
    'name'             => 'Developer workspace',
    'titleSuffix'      => 'NESVRA Developer',
    'navAriaLabel'     => 'Developer dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvDevAliases,
    'extraTitles'      => [
        'notifications' => ['Alerts', 'Notifications'],
    ],
    'extraCss'         => [
        'assets/developer-tostra.css?v=' . (@filemtime(__DIR__ . '/assets/developer-tostra.css') ?: 1),
    ],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => $nvDevNotifs,
    'user'             => [
        'name'   => $nvDevProfile['org'],
        'role'   => $nvDevProfile['role'],
        'email'  => $nvDevProfile['email'],
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Welcome back, ' . $nvDevProfile['org'],
    'overviewSubtitle' => 'Guided sandbox integration, API credentials, webhooks, and go-live readiness.',
    'spotlight'        => [
        'title' => 'Setup progress: ' . $nvDevChecklistDone . '/' . $nvDevChecklistTotal,
        'sub'   => !empty($nvDevIsLiveApproved) ? 'Live mode unlocked' : 'Complete steps to go live',
        'href'  => 'index.php?page=get-started',
        'aria'  => 'Open Get started checklist',
    ],
    'profileHref'      => 'index.php?page=keys',
    'profileMenu'      => [
        [
            'label' => 'API keys',
            'href'  => 'index.php?page=keys',
            'svg'   => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
        ],
        [
            'label' => 'Wallet',
            'href'  => 'index.php?page=wallet',
            'svg'   => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
        ],
        [
            'label' => 'Security',
            'href'  => 'index.php?page=security',
            'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        ],
    ],
];

require dirname(__DIR__) . '/dashboard/partials/layout-start.php';
require __DIR__ . '/partials/api-client.php';
require __DIR__ . '/partials/env-bar.php';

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
        This Developer module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Get started</strong>.
    </p>
    <a href="index.php?page=get-started" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Get started</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
