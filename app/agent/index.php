<?php

declare(strict_types=1);
/**
 * Agent Workspace Router (app/agent/index.php)
 * Plugs directly into the shared multi-workspace shell in app/dashboard/partials/.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/agent-data.php';

// Hydrate unread alerts badge dynamically from $nvAgentNotifs
$nvAgentUnreadCount = count(array_filter($nvAgentNotifs, static fn(array $n): bool => !empty($n['unread'])));
foreach ($dashNav as &$__grp) {
    foreach ($__grp['items'] as &$__it) {
        if (($__it['slug'] ?? '') === 'notifications') {
            $__it['badge'] = $nvAgentUnreadCount > 0 ? (string) $nvAgentUnreadCount : '';
        }
    }
}
unset($__grp, $__it);

$nvAgentAliases = [
    ''                         => 'overview',
    'home'                     => 'overview',
    'alerts'                   => 'notifications',
    'sell/airtime'             => 'sell',
    'sell/data'                => 'sell',
    'sell/gift-cards'          => 'sell',
    'sell/gaming'              => 'sell',
    'sell/esim'                => 'sell',
    'sell/digital'             => 'sell',
    'sell/bills'               => 'sell',
    'recipients'               => 'customers',
    'sub-agents/applications'  => 'sub-agents',
    'branches/staff'           => 'branches',
    'branches/permissions'     => 'branches',
    'branches/approvals'       => 'branches',
    'float/ledger'             => 'float',
    'float/top-up'             => 'float',
    'float/allocations'        => 'float',
    'float/reconciliation'     => 'float',
    'fx'                       => 'float',
    'commissions/rules'        => 'commissions',
    'commissions/history'      => 'commissions',
    'commissions/statements'   => 'commissions',
    'payouts/new'              => 'payouts',
    'payouts/methods'          => 'payouts',
    'batches'                  => 'bulk',
    'scheduled'                => 'bulk',
    'reports'                  => 'analytics',
    'exports'                  => 'analytics',
    'terms'                    => 'profile',
    'api'                      => 'profile',
    'settings'                 => 'profile',
    'help'                     => 'support',
];

$nvWorkspace = [
    'id'               => 'agent',
    'name'             => 'Agent workspace',
    'titleSuffix'      => 'NESVRA Agent',
    'navAriaLabel'     => 'Agent dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvAgentAliases,
    'extraTitles'      => [],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => $nvAgentNotifs,
    'user'             => [
        'name'   => $nvAgentProfile['name'],
        'role'   => $nvAgentProfile['role'],
        'email'  => $nvAgentProfile['email'],
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Welcome back, ' . $nvAgentProfile['name'],
    'overviewSubtitle' => 'Track today\'s counter sales, multi-currency float, commissions, and branch requests.',
    'spotlight'        => [
        'title' => 'Available commission: ' . nv_fmt_local((float) $nvAgentProfile['comm_avail_usd']),
        'sub'   => 'Ready for payout',
        'href'  => 'index.php?page=payouts',
        'aria'  => 'Request commission payout',
    ],
    'profileHref'      => 'index.php?page=profile',
    'profileMenu'      => [
        [
            'label' => 'Agent profile & KYB',
            'href'  => 'index.php?page=profile',
            'svg'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        ],
        [
            'label' => 'Float wallet',
            'href'  => 'index.php?page=float',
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
        This Agent module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Agent overview</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Agent overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
