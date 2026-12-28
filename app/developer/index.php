<?php

declare(strict_types=1);
/**
 * Developer Workspace Router (app/developer/index.php)
 * Plugs directly into the shared multi-workspace shell in app/dashboard/partials/.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/developer-data.php';

// Hydrate unread alerts badge dynamically from $nvDevNotifs
$nvDevUnreadCount = count(array_filter($nvDevNotifs, static fn(array $n): bool => !empty($n['unread'])));
foreach ($dashNav as &$__grp) {
    foreach ($__grp['items'] as &$__it) {
        if (($__it['slug'] ?? '') === 'notifications') {
            $__it['badge'] = $nvDevUnreadCount > 0 ? (string) $nvDevUnreadCount : '';
        }
    }
}
unset($__grp, $__it);

$nvDevAliases = [
    ''                 => 'overview',
    'home'             => 'overview',
    'sandbox'          => 'apps',
    'keys'             => 'apps',
    'production'       => 'apps',
    'webhooks/history' => 'webhooks',
    'test'             => 'console',
    'usage'            => 'logs',
    'status'           => 'logs',
    'alerts'           => 'notifications',
    'help'             => 'support',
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
    'extraTitles'      => [],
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
    'overviewSubtitle' => 'Monitor API traffic, sandbox credentials, webhook deliveries, and go-live readiness.',
    'spotlight'        => [
        'title' => 'Go-live checklist: ' . $nvDevChecklistDone . '/' . $nvDevChecklistTotal,
        'sub'   => 'Complete steps for production',
        'href'  => 'index.php?page=checklist',
        'aria'  => 'Open integration checklist',
    ],
    'profileHref'      => 'index.php?page=apps',
    'profileMenu'      => [
        [
            'label' => 'Apps & credentials',
            'href'  => 'index.php?page=apps',
            'svg'   => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        ],
        [
            'label' => 'Billing & usage',
            'href'  => 'index.php?page=billing',
            'svg'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="13" y2="12"/>',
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
        This Developer module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Developer overview</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Developer overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
