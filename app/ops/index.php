<?php

declare(strict_types=1);
/**
 * Operations & Support Workspace Router (app/ops/index.php)
 * Consolidates 30 legacy demo slugs into 13 focused Tostra-native pages.
 * All legacy slugs remain valid aliases with automatic preset tab selection.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/ops-data.php';

$nvOpsRawPage = strtolower(trim((string) ($_GET['page'] ?? 'overview')));
$nvOpsRawTab  = strtolower(trim((string) ($_GET['tab'] ?? '')));

// Map legacy demo slugs -> [canonicalPage, defaultTab]
$nvOpsLegacyTabs = [
    'pending'           => ['fulfilment',     'pending'],
    'unknown'           => ['fulfilment',     'unknown'],
    'timeouts'          => ['fulfilment',     'timeout'],
    'retry'             => ['fulfilment',     'failed'],
    'manual'            => ['fulfilment',     'manual'],
    'code-review'       => ['codes',          'codes'],
    'batches'           => ['codes',          'batches'],
    'finance-queue'     => ['approvals',      'all'],
    'deposit-review'    => ['approvals',      'deposit'],
    'refund-review'     => ['approvals',      'refund'],
    'settlement-review' => ['approvals',      'settlement'],
    'dual-approval'     => ['approvals',      'dual_approval'],
    'payment-matching'  => ['reconciliation', 'unmatched'],
    'provider-recon'    => ['reconciliation', 'statements'],
    'close'             => ['reconciliation', 'close'],
    'assigned'          => ['inbox',          'assigned'],
    'unassigned'        => ['inbox',          'unassigned'],
    'handover'          => ['inbox',          'handover'],
    'escalations'       => ['inbox',          'escalated'],
    'sla'               => ['disputes',       'sla'],
    'incidents'         => ['providers',      'incidents'],
    'coverage'          => ['routing',        'coverage'],
    'provider-logs'     => ['routing',        'logs'],
];

$nvOpsAliases = [
    ''       => 'overview',
    'home'   => 'overview',
    'alerts' => 'notifications',
];
foreach ($nvOpsLegacyTabs as $legacySlug => [$targetPage]) {
    $nvOpsAliases[$legacySlug] = $targetPage;
}

$nvOpsPresetTab = $nvOpsRawTab !== ''
    ? $nvOpsRawTab
    : ($nvOpsLegacyTabs[$nvOpsRawPage][1] ?? '');

$nvOpsProfileHead = nv_ops_get_profile();
$nvOpsCountsHead  = nv_ops_get_queue_counts();
$nvOpsAttention   = (int) ($nvOpsCountsHead['unknown'] ?? 0) + (int) ($nvOpsCountsHead['timeouts'] ?? 0) + (int) ($nvOpsCountsHead['dual_approvals'] ?? 0);

$nvWorkspace = [
    'id'               => 'ops',
    'name'             => 'Operations & support',
    'titleSuffix'      => 'NESVRA Ops',
    'navAriaLabel'     => 'Operations dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvOpsAliases,
    'extraTitles'      => [
        'notifications' => ['Alerts', 'Ops alerts'],
    ],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => nv_ops_get_notifications(),
    'user'             => [
        'name'   => (string) ($nvOpsProfileHead['name'] ?? 'Omar Haddad'),
        'role'   => (string) ($nvOpsProfileHead['role_label'] ?? 'Operations'),
        'email'  => (string) ($nvOpsProfileHead['email'] ?? ''),
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Operations command centre',
    'overviewSubtitle' => 'Live fulfilment queues, safe retry controls, maker-checker finance approvals, and Rihana handovers.',
    'pageSubtitles'    => [
        'monitor'        => 'Cross-channel transaction stream across Customer, Agent, Merchant, Corporate, and API orders.',
        'fulfilment'     => 'Safe fulfilment engine. Orders in Unknown or Timeout state require a provider status check before retry.',
        'codes'          => 'Review masked digital codes with audit-logged reveals and drill into partial bulk batch failures.',
        'investigate'    => '360-degree lookup unifying order details, payment capture, provider references, and audit timeline.',
        'approvals'      => 'Finance work queue enforcing 4-eyes maker-checker rules and mandatory audit reasons.',
        'reconciliation' => 'Match gateway payments, reconcile provider statements, and export monthly close packs.',
        'inbox'          => 'Unified customer support and Rihana AI handover queue with live SLA countdowns.',
        'disputes'       => 'Manage refund and dispute evidence deadlines alongside queue SLA response targets.',
        'providers'      => 'Real-time supplier success rates, p95 latency, float balances, and incident management.',
        'routing'        => 'Configure primary, secondary, and standby failover routes, market coverage, and raw provider logs.',
        'audit'          => 'Immutable, read-only trail of every manual retry, approval, code reveal, and routing change.',
        'security'       => 'Protect operator actions with 2FA, PIN step-up checks, trusted devices, and active sessions.',
        'notifications'  => 'Operational alerts covering unknown orders, Rihana escalations, provider incidents, and approvals.',
    ],
    'spotlight'        => [
        'title' => $nvOpsAttention . ' items need attention',
        'sub'   => 'Unknown, timeouts & dual sign-off',
        'href'  => 'index.php?page=fulfilment&tab=unknown',
        'aria'  => 'Open urgent fulfilment queue',
    ],
    'profileHref'      => 'index.php?page=security',
    'profileMenu'      => [
        [
            'label' => 'Fulfilment queues',
            'href'  => 'index.php?page=fulfilment',
            'svg'   => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>',
        ],
        [
            'label' => 'Audit log',
            'href'  => 'index.php?page=audit',
            'svg'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>',
        ],
        [
            'label' => 'Security settings',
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
        This Operations module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Work queues</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Work queues</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
