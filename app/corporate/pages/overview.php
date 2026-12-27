<?php

declare(strict_types=1);
/**
 * Corporate Organisation Overview (app/corporate/pages/overview.php)
 * - Row 1: Compact multi-currency wallet-balance.php + 3 companion KPIs
 * - Row 2: 8 Quick Corporate Actions
 * - Row 3: Department budget bars + live Approval Inbox preview (Review modal + billing wallet)
 * - Row 4: Full-width Recent activity (Ledger transactions | Approvals & team)
 * - Row 5: Monthly spend by product stacked bars
 */
$c = $nvCorpProfile;
$pendingAp = array_values(array_filter($nvCorpApprovals, static fn($a) => ($a['status'] ?? '') === 'Awaiting approval'));
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$curCode = (string) ($nvActiveCur ?? ($nvCurMeta['code'] ?? 'USD'));
$ownerName = (string) ($c['owner_name'] ?? 'Adaobi Nnaji');
$corpName  = (string) ($c['trading'] ?? 'Northstar Trading');

$walletsHydrated = [];
foreach ($nvCorpWallets as $w) {
    $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
    $wAmt  = (float) ($w['amount'] ?? 0);
    $walletsHydrated[] = [
        'code'     => $wCode,
        'name'     => (string) ($w['name'] ?? $wCode),
        'symbol'   => (string) ($w['symbol'] ?? '$'),
        'amount'   => $wAmt,
        'decimals' => (int) ($w['decimals'] ?? 2),
        'rate'     => (float) ($w['rate'] ?? 1.0),
        'usd_val'  => round(nv_wallet_to_usd($wAmt, $wCode), 2),
    ];
}

$kpiCards = [
    ['key' => 'spend',    'label' => 'Spend this month',  'value' => nv_fmt_local((float) $c['spend_month_usd']), 'sub' => '+4.1% vs October', 'spark' => '2,20 14,17 26,18 38,14 50,12 62,9 72,7', 'href' => 'index.php?page=analytics', 'svg' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
    ['key' => 'budget',   'label' => 'Budget used',       'value' => (int) $c['budget_used_pct'] . '%',           'sub' => 'Across ' . count($nvCorpDepartments) . ' departments', 'spark' => '2,18 14,16 26,15 38,13 50,11 62,9 72,8', 'href' => 'index.php?page=budgets', 'svg' => '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>'],
    ['key' => 'pending',  'label' => 'Awaiting approval', 'value' => count($pendingAp) . (count($pendingAp) === 1 ? ' request' : ' requests'), 'sub' => (int) $c['rewards_failed'] . ' failed deliveries to fix', 'spark' => '2,10 14,12 26,9 38,13 50,10 62,11 72,8', 'href' => 'index.php?page=approvals', 'svg' => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
];

$quickActions = [
    ['approvals&tab=request', 'New request',       'Ask approval',    'qa-orange',  '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>'],
    ['approvals',             'Approval inbox',    count($pendingAp) . ' waiting', 'qa-amber', '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
    ['bulk',                  'Bulk order',        'CSV & batches',   'qa-sky',     '<rect x="3" y="4" width="18" height="4" rx="1"/><rect x="3" y="10" width="18" height="4" rx="1"/><rect x="3" y="16" width="18" height="4" rx="1"/>'],
    ['campaigns',             'New campaign',      'Staff rewards',   'qa-coral',   '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5" rx="1"/><line x1="12" y1="22" x2="12" y2="7"/>'],
    ['campaigns&tab=delivery','Delivery tracking', 'Fix failed',      'qa-violet',  '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'],
    ['budgets',               'Departments',       'Cost centres',    'qa-teal',    '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>'],
    ['wallet&tab=fund',       'Fund wallet',       'Treasury top-up', 'qa-emerald', '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>'],
    ['analytics',             'Spend reports',     'Exports & KPIs',  'qa-indigo',  '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>'],
];

$last6 = array_slice($nvCorpYear2026, 5, 6);
$maxBar = 1;
foreach ($last6 as $m) {
    $maxBar = max($maxBar, (int) ($m['gift'] + $m['airtime'] + $m['data'] + $m['digital']));
}

$statusCls = static function (string $s): string {
    $s = strtolower($s);
    if ($s === 'completed' || $s === 'approved') return 'is-good';
    if ($s === 'rejected' || $s === 'failed') return 'is-bad';
    return 'is-warn';
};

$wPillCls = static function (string $code): string {
    return strtoupper($code) === 'NGN' ? 'is-good' : 'is-info';
};
?>
<style>
.nv-ov .nv-figs { grid-template-columns: minmax(0, 1.42fr) repeat(3, minmax(0, 1fr)); align-items: stretch; }
@media (max-width: 1160px) { .nv-ov .nv-figs { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-ov .nv-figs { grid-template-columns: minmax(0, 1fr); } }
.nv-ov .nv-figs > .wb { height: 100%; }
.nv-ov .nv-figs .nv-fig { height: 100%; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; }
.nv-ov-qa-full .nv-qa-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
@media (max-width: 1120px) { .nv-ov-qa-full .nv-qa-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 760px) { .nv-ov-qa-full .nv-qa-row { display: flex; overflow-x: auto; padding-bottom: 4px; } .nv-ov-qa-full .nv-qa { flex: 0 0 156px; } }
.nv-cov-grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.05fr); gap: var(--nv-gap); align-items: stretch; }
@media (max-width: 1020px) { .nv-cov-grid { grid-template-columns: minmax(0, 1fr); } }
.nv-cov-bud { display: flex; flex-direction: column; gap: 13px; margin-top: 12px; }
.nv-cov-bud__top { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; }
.nv-cov-bud__bar { height: 8px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-cov-bud__fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2B5BFF, #00B5E2); }
.nv-cov-bud__fill.is-high { background: linear-gradient(90deg, #FF8A00, #DC2626); }
.nv-cov-aprow { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 11px 0; border-bottom: 1px solid var(--nv-line); flex-wrap: wrap; }
.nv-cov-aprow:last-child { border-bottom: 0; }
.nv-cov-aprow__meta { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-top: 3px; font-size: 12px; color: var(--nv-muted); }
.nv-cov-aprow__right { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; margin-left: auto; }
.nv-cov-wpill { display: inline-flex; align-items: center; padding: 2px 7px; border-radius: 999px; font-family: var(--nv-mono); font-size: 10.5px; font-weight: 700; letter-spacing: 0.03em; background: rgba(43, 91, 255, 0.1); color: #2B5BFF; }
.nv-cov-wpill.is-ngn { background: rgba(10, 143, 94, 0.12); color: #0A8F5E; }
.nv-cov-wpill.is-other { background: rgba(123, 92, 250, 0.12); color: #6D4DF2; }
html[data-theme="dark"] .nv-cov-wpill { background: rgba(96, 165, 250, 0.18); color: #93C5FD; }
html[data-theme="dark"] .nv-cov-wpill.is-ngn { background: rgba(52, 211, 153, 0.16); color: #6EE7B7; }
html[data-theme="dark"] .nv-cov-wpill.is-other { background: rgba(167, 139, 250, 0.18); color: #C4B5FD; }
.nv-cov-ap-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 28px 16px; color: var(--nv-muted); gap: 6px; }
.nv-cov-ap-empty[hidden] { display: none !important; }
.nv-cov-ap-empty b { color: var(--nv-ink); font-size: 14px; }
.nv-cov-ap-empty p { margin: 0; font-size: 12.5px; max-width: 280px; }
.nv-cov-ap-empty__ico { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; background: rgba(10, 143, 94, 0.12); color: #0A8F5E; margin-bottom: 4px; }
.nv-cov-bars { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px; align-items: end; height: 210px; padding-top: 18px; }
.nv-cov-bcol { display: flex; flex-direction: column; align-items: center; gap: 6px; height: 100%; justify-content: flex-end; }
.nv-cov-stack { width: 100%; max-width: 48px; display: flex; flex-direction: column-reverse; border-radius: 8px 8px 4px 4px; overflow: hidden; }
.nv-cov-act-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 18px 22px 0; }
.nv-cov-act-tabs { padding: 0 22px; margin-top: 12px; border-bottom: 1px solid var(--nv-line); }
.nv-cov-act-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 22px; border-top: 1px solid var(--nv-line); font-size: 12.5px; color: var(--nv-muted); flex-wrap: wrap; }
.nv-cov-act-foot a { font-weight: 700; color: var(--nv-accent); text-decoration: none; }
.nv-cov-act-foot a:hover { text-decoration: underline; }
.nv-cov-pos { color: #0A8F5E; font-weight: 700; font-variant-numeric: tabular-nums; }
.nv-cov-neg { color: var(--nv-ink); font-weight: 700; font-variant-numeric: tabular-nums; }
.nv-cov-mono { font-family: var(--nv-mono); font-size: 12px; font-weight: 600; color: var(--nv-muted); }
.nv-cov-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-cov-dgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 14px 0; }
@media (max-width: 520px) { .nv-cov-dgrid { grid-template-columns: minmax(0, 1fr); } }
.nv-cov-kv { padding: 10px 12px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); }
.nv-cov-kv small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-cov-kv strong { font-size: 13.5px; color: var(--nv-ink); word-break: break-word; }
.nv-cov-note { padding: 10px 12px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-card); font-size: 13px; color: var(--nv-ink); margin-bottom: 14px; line-height: 1.45; }
.nv-cov-note small { display: block; font-size: 11px; font-weight: 600; color: var(--nv-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
.nv-cov-wwarn { margin-top: 8px; padding: 9px 12px; border-radius: 10px; font-size: 12.5px; font-weight: 600; border: 1px solid rgba(10, 143, 94, 0.28); background: rgba(10, 143, 94, 0.07); color: #0A8F5E; }
.nv-cov-wwarn.is-short { border-color: rgba(220, 38, 38, 0.35); background: rgba(220, 38, 38, 0.08); color: #DC2626; }
.nv-cov-btn-reject { background: transparent; border: 1px solid rgba(220, 38, 38, 0.35); color: #DC2626; }
.nv-cov-btn-reject:hover { background: rgba(220, 38, 38, 0.08); border-color: #DC2626; }
</style>

<div class="nv-ov">
    <section class="nv-figs" aria-label="Corporate wallet and KPIs">
        <?php
        $wbWallets = $nvCorpWallets; $wbDefaultCur = $nvCorpDefaultWallet; $wbMode = 'compact'; $wbFill = true; $wbWalletHref = 'index.php?page=wallet';
        require dirname(__DIR__, 2) . '/dashboard/partials/wallet-balance.php';
        ?>
        <?php foreach ($kpiCards as $w): ?>
            <a href="<?= htmlspecialchars($w['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-fig"<?= $w['key'] === 'pending' ? ' data-cov-kpi="pending"' : '' ?>>
                <div class="nv-fig__top">
                    <span class="nv-fig__label"><?= htmlspecialchars($w['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="nv-fig__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $w['svg'] ?></svg></span>
                </div>
                <b class="nv-fig__value"<?= $w['key'] === 'pending' ? ' id="nv-cov-kpi-pending"' : '' ?>><?= htmlspecialchars($w['value'], ENT_QUOTES, 'UTF-8') ?></b>
                <div class="nv-fig__foot">
                    <span class="nv-fig__sub"><?= htmlspecialchars($w['sub'], ENT_QUOTES, 'UTF-8') ?></span>
                    <svg class="nv-fig__spark" viewBox="0 0 74 26" fill="none" aria-hidden="true"><polyline points="<?= $w['spark'] ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </a>
        <?php endforeach; ?>
    </section>

    <section class="nv-qa-sec nv-ov-qa-full" aria-label="Quick actions">
        <div class="nv-qa-head"><h2>Quick actions</h2></div>
        <div class="nv-qa-scroller"><div class="nv-qa-row">
            <?php foreach ($quickActions as [$slug, $label, $sub, $tone, $svg]): ?>
                <a href="index.php?page=<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" class="nv-qa <?= htmlspecialchars($tone, ENT_QUOTES, 'UTF-8') ?>">
                    <span class="nv-qa__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?= $svg ?></svg></span>
                    <span class="nv-qa__copy"><b><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></b><small<?= $slug === 'approvals' ? ' id="nv-cov-qa-pending"' : '' ?>><?= htmlspecialchars($sub, ENT_QUOTES, 'UTF-8') ?></small></span>
                </a>
            <?php endforeach; ?>
        </div></div>
    </section>

    <section class="nv-cov-grid">
        <article class="nv-card">
            <div class="nv-chead">
                <div><h2 class="nv-card__title" style="margin:0">Department budgets</h2><small class="nv-muted">Monthly utilization across <?= count($nvCorpDepartments) ?> cost centres</small></div>
                <a href="index.php?page=budgets" class="nv-link-pill">Manage</a>
            </div>
            <div class="nv-cov-bud">
                <?php foreach ($nvCorpDepartments as $d):
                    $pct = min(100, round(($d['spent_usd'] / max(1, $d['budget_usd'])) * 100));
                ?>
                    <div>
                        <div class="nv-cov-bud__top">
                            <strong><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?> <span class="nv-muted" style="font-weight:500">&middot; <?= $pct ?>%</span></strong>
                            <span><?= nv_fmt_local((float) $d['spent_usd']) ?> <span class="nv-muted">/ <?= nv_fmt_local((float) $d['budget_usd']) ?></span></span>
                        </div>
                        <div class="nv-cov-bud__bar"><div class="nv-cov-bud__fill<?= $pct >= 85 ? ' is-high' : '' ?>" style="width:<?= $pct ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="nv-card">
            <div class="nv-chead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Approval inbox</h2>
                    <small class="nv-muted" id="nv-cov-ap-sub"><?= count($pendingAp) ?> <?= count($pendingAp) === 1 ? 'request' : 'requests' ?> awaiting decision</small>
                </div>
                <a href="index.php?page=approvals" class="nv-link-pill">Open inbox</a>
            </div>
            <div id="nv-cov-ap-list">
                <?php foreach ($pendingAp as $ap):
                    $wCur = strtoupper((string) ($ap['wallet_cur'] ?? $nvCorpDefaultWallet));
                    $wCls = $wCur === 'NGN' ? ' is-ngn' : ($wCur === 'USD' ? '' : ' is-other');
                ?>
                    <div class="nv-cov-aprow" data-cov-ap="<?= htmlspecialchars($ap['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <div style="min-width:0">
                            <strong style="font-size:13.5px;display:block"><?= htmlspecialchars($ap['type'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="nv-cov-aprow__meta">
                                <span><?= htmlspecialchars($ap['requester'] . ' · ' . $ap['dept'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="nv-cov-wpill<?= $wCls ?>" title="Billing wallet"><?= htmlspecialchars($wCur, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                        <div class="nv-cov-aprow__right">
                            <strong style="font-size:13.5px"><?= nv_fmt_local((float) $ap['usd']) ?></strong>
                            <button type="button" class="nv-btn-ghost" data-cov-review="<?= htmlspecialchars($ap['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:11.5px">Review</button>
                            <button type="button" class="nv-pbtn nv-pbtn--add" data-cov-ok="<?= htmlspecialchars($ap['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:11.5px">Approve</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="nv-cov-ap-empty" id="nv-cov-ap-empty"<?= count($pendingAp) > 0 ? ' hidden' : '' ?>>
                <span class="nv-cov-ap-empty__ico" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <b>All caught up</b>
                <p>No pending approval requests remain. New submissions will appear here automatically.</p>
                <a href="index.php?page=approvals&tab=request" class="nv-btn-ghost" style="margin-top:6px;height:32px;padding:0 12px;font-size:12px;display:inline-flex;align-items:center">New purchase request</a>
            </div>
        </article>
    </section>

    <section class="nv-card nv-card--flush" id="nv-cov-recent" aria-label="Recent corporate activity">
        <div class="nv-cov-act-head">
            <div>
                <h2 class="nv-card__title" style="margin:0">Recent activity</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Live ledger debits, wallet funding, approvals, and team audit events.</p>
            </div>
            <span class="nv-muted" style="font-size:12px">Default home wallet: <strong><?= htmlspecialchars($nvCorpDefaultWallet, ENT_QUOTES, 'UTF-8') ?></strong></span>
        </div>

        <nav class="nv-tabs nv-cov-act-tabs" role="tablist" aria-label="Recent activity tabs">
            <button type="button" class="nv-tabs__item is-active" data-cov-tab="ledger" role="tab" aria-selected="true">
                Ledger transactions <span class="nv-tabs__badge" id="nv-cov-tx-cnt"><?= count($nvCorpTransactions) ?></span>
            </button>
            <button type="button" class="nv-tabs__item" data-cov-tab="team" role="tab" aria-selected="false">
                Approvals &amp; team <span class="nv-tabs__badge" id="nv-cov-act-cnt"><?= count($nvCorpActivity) ?></span>
            </button>
            <span class="nv-tabs__line" id="nv-cov-tabs-line" aria-hidden="true"></span>
        </nav>

        <div data-cov-panel="ledger">
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Department</th>
                            <th>Wallet</th>
                            <th class="is-num">Native amount</th>
                            <th class="is-num"><?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equiv.</th>
                            <th>Status</th>
                            <th class="is-num">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cov-tx-body">
                        <?php foreach ($nvCorpTransactions as $tx):
                            $txCur   = strtoupper((string) ($tx['cur'] ?? 'USD'));
                            $txAmt   = (float) ($tx['amount'] ?? 0);
                            $txUsd   = (float) ($tx['usd'] ?? 0);
                            $txSign  = $txAmt >= 0 ? '+' : '-';
                            $txCls   = $txAmt >= 0 ? 'nv-cov-pos' : 'nv-cov-neg';
                            $txStat  = (string) ($tx['status'] ?? 'Completed');
                            $txLocal = nv_fmt_local($txUsd);
                            $txWC    = $txCur === 'NGN' ? ' is-ngn' : ($txCur === 'USD' ? '' : ' is-other');
                        ?>
                            <tr>
                                <td data-label="Date"><span class="nv-cov-mono"><?= htmlspecialchars((string) $tx['id'], ENT_QUOTES, 'UTF-8') ?></span><div class="nv-cov-sub"><?= htmlspecialchars((string) $tx['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Description"><strong><?= htmlspecialchars((string) $tx['desc'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-cov-sub">Ref: <?= htmlspecialchars((string) $tx['ref'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Department"><?= htmlspecialchars((string) $tx['dept'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Wallet"><span class="nv-cov-wpill<?= $txWC ?>"><?= htmlspecialchars($txCur, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Native amount" class="is-num"><span class="<?= $txCls ?>"><?= $txSign . htmlspecialchars(nv_fmt_money(abs($txAmt), $txCur), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equiv." class="is-num"><strong><?= htmlspecialchars($txLocal, ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $statusCls($txStat) ?>"><?= htmlspecialchars($txStat, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Receipt" class="is-num">
                                    <?php if (strtolower($txStat) === 'completed'): ?>
                                        <button type="button" class="nv-rcp-btn"
                                            data-rcp-open="1"
                                            data-rcp-inv="<?= htmlspecialchars((string) $tx['id'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-order="<?= htmlspecialchars((string) $tx['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-ref="<?= htmlspecialchars((string) $tx['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-item="<?= htmlspecialchars((string) $tx['desc'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-date="<?= htmlspecialchars((string) $tx['date'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-method="<?= htmlspecialchars($txCur . ' Corporate Wallet', ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-sub="<?= htmlspecialchars($txLocal, ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-fee="<?= htmlspecialchars(nv_fmt_local(0.0), ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-total="<?= htmlspecialchars($txLocal, ENT_QUOTES, 'UTF-8') ?>"
                                            data-rcp-billed="<?= htmlspecialchars($corpName, ENT_QUOTES, 'UTF-8') ?>">View receipt</button>
                                    <?php else: ?>
                                        <span class="nv-muted" style="font-size:12px">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="nv-cov-act-foot">
                <span>Showing recent corporate wallet debits and credits</span>
                <a href="index.php?page=wallet&tab=transactions">View full ledger -&gt;</a>
            </div>
        </div>

        <div data-cov-panel="team" hidden>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Actor</th>
                            <th>Action</th>
                            <th>IP</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cov-act-body">
                        <?php foreach ($nvCorpActivity as $act):
                            $actStat = (string) ($act['status'] ?? 'Completed');
                        ?>
                            <tr>
                                <td data-label="Time"><span class="nv-cov-mono"><?= htmlspecialchars((string) $act['time'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Actor"><strong><?= htmlspecialchars((string) $act['actor'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Action"><?= htmlspecialchars((string) $act['action'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="IP"><span class="nv-cov-mono"><?= htmlspecialchars((string) $act['ip'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Status"><span class="nv-pill <?= $statusCls($actStat) ?>"><?= htmlspecialchars($actStat, ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="nv-cov-act-foot">
                <span>Includes live approval decisions from this session</span>
                <a href="index.php?page=staff&tab=activity">Open audit log -&gt;</a>
            </div>
        </div>
    </section>

    <section class="nv-card">
        <div class="nv-chead">
            <div><h2 class="nv-card__title" style="margin:0">Spend by product (Jun-Nov 2026)</h2><small class="nv-muted">Stacked monthly procurement across Gift cards, Airtime, Data, and Digital.</small></div>
            <div style="display:flex;gap:12px;font-size:12px;flex-wrap:wrap">
                <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#FF8A00;margin-right:4px"></i>Gift cards</span>
                <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#2B5BFF;margin-right:4px"></i>Airtime</span>
                <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#0A8F5E;margin-right:4px"></i>Data</span>
                <span><i style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#7B5CFA;margin-right:4px"></i>Digital</span>
            </div>
        </div>
        <div class="nv-cov-bars">
            <?php foreach ($last6 as $m):
                $tot = $m['gift'] + $m['airtime'] + $m['data'] + $m['digital'];
                $hPct = round(($tot / $maxBar) * 100, 1);
            ?>
                <div class="nv-cov-bcol" title="<?= htmlspecialchars($m['m'] . ': ' . nv_fmt_local((float) $tot), ENT_QUOTES, 'UTF-8') ?>">
                    <small style="font-size:11px;font-weight:700;color:var(--nv-ink)"><?= nv_fmt_local((float) $tot) ?></small>
                    <div class="nv-cov-stack" style="height:<?= max(14, $hPct) ?>%">
                        <div style="height:<?= round(($m['gift'] / $tot) * 100, 1) ?>%;background:#FF8A00"></div>
                        <div style="height:<?= round(($m['airtime'] / $tot) * 100, 1) ?>%;background:#2B5BFF"></div>
                        <div style="height:<?= round(($m['data'] / $tot) * 100, 1) ?>%;background:#0A8F5E"></div>
                        <div style="height:<?= round(($m['digital'] / $tot) * 100, 1) ?>%;background:#7B5CFA"></div>
                    </div>
                    <span class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($m['m'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="nv-footnote">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span><strong>Corporate multi-currency portfolio: <?= nv_fmt_local($nvCorpTotalUsd) ?> <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> equiv.</strong> Orders above <?= nv_fmt_local((float) $c['single_approval_usd']) ?> require 1 approver; above <?= nv_fmt_local((float) $c['dual_approval_usd']) ?> require dual approval.</span>
    </div>
</div>

<!-- Overview Approval Review Modal -->
<div class="nv-modal" id="nv-cov-ap-modal" hidden>
    <div class="nv-modal__backdrop" data-cov-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cov-md-title" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cov-close>&times;</button>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
            <span class="nv-modal__cat" id="nv-cov-md-id">APR-0000</span>
            <span class="nv-pill is-info" id="nv-cov-md-rule">Single approver</span>
        </div>
        <h3 class="nv-modal__title" id="nv-cov-md-title" style="margin:4px 0 2px">Approval request</h3>
        <p class="nv-muted" id="nv-cov-md-sub" style="margin:0;font-size:12.5px">Review details and choose a billing wallet.</p>

        <div class="nv-cov-dgrid">
            <div class="nv-cov-kv"><small>Requester</small><strong id="nv-cov-md-req">-</strong></div>
            <div class="nv-cov-kv"><small>Department</small><strong id="nv-cov-md-dept">-</strong></div>
            <div class="nv-cov-kv"><small>USD amount</small><strong id="nv-cov-md-usd">$0.00</strong></div>
            <div class="nv-cov-kv"><small>Display amount (<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?>)</small><strong id="nv-cov-md-local">$0.00</strong></div>
        </div>

        <div class="nv-cov-note">
            <small>Request note</small>
            <span id="nv-cov-md-note">-</span>
        </div>

        <div class="nv-field" style="margin-bottom:16px">
            <label class="nv-label" for="nv-cov-ap-wallet">Pay from / Billing wallet</label>
            <select class="nv-select" id="nv-cov-ap-wallet"></select>
            <div class="nv-cov-wwarn" id="nv-cov-ap-warn" role="status"></div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap">
            <button type="button" class="nv-btn-ghost" data-cov-close style="height:38px;padding:0 14px">Cancel</button>
            <button type="button" class="nv-btn-ghost nv-cov-btn-reject" id="nv-cov-md-reject" style="height:38px;padding:0 16px">Reject</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cov-md-approve" style="height:38px;padding:0 18px">Approve &amp; debit</button>
        </div>
    </div>
</div>

<script>
// Central API snapshot hook for overview hydration when endpoint_base is configured.
window.nvCorpOverviewApi = {
    route: 'overview.snapshot',
    refresh: () => window.nvCorpApi?.dispatch('overview.snapshot', {}),
};
// Listen via window.addEventListener('nv:corporate:api', (e) => { ... }) to observe dispatches.

(() => {
    const curRate       = <?= json_encode($curRate) ?>;
    const curSym        = <?= json_encode($curSym) ?>;
    const curDec        = <?= json_encode($curDec) ?>;
    const curCode       = <?= json_encode($curCode) ?>;
    const defaultWallet = <?= json_encode($nvCorpDefaultWallet) ?>;
    const ownerName     = <?= json_encode($ownerName) ?>;
    const corpName      = <?= json_encode($corpName) ?>;
    const wallets       = <?= json_encode($walletsHydrated, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const approvals     = <?= json_encode(array_values($pendingAp), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    let txCount  = <?= (int) count($nvCorpTransactions) ?>;
    let actCount = <?= (int) count($nvCorpActivity) ?>;
    let txSeq    = 909;
    let activeApId = null;

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fmtUsd = (u) => '$' + Number(u || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const getWallet = (code) => wallets.find((w) => w.code === String(code || '').toUpperCase()) || wallets[0];
    const fmtNative = (amt, code) => {
        const w = getWallet(code);
        const dec = w ? Number(w.decimals || 0) : 2;
        const sym = w ? w.symbol : '$';
        return sym + Math.abs(Number(amt || 0)).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const walletPillCls = (code) => {
        const c = String(code || '').toUpperCase();
        if (c === 'NGN') return ' is-ngn';
        if (c === 'USD') return '';
        return ' is-other';
    };
    const nowStamp = () => {
        const d = new Date();
        const mo = d.toLocaleString(undefined, { month: 'short' });
        const day = d.getDate();
        const tm = d.toLocaleString(undefined, { hour: 'numeric', minute: '2-digit' });
        return `${mo} ${day}, ${tm}`;
    };
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };

    // Sliding tabs for Recent activity
    const tabBtns = Array.from(document.querySelectorAll('[data-cov-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-cov-panel]'));
    const tabLine = document.getElementById('nv-cov-tabs-line');

    function moveTabLine(el) {
        if (!tabLine || !el) return;
        tabLine.style.width = el.offsetWidth + 'px';
        tabLine.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setActTab(key) {
        tabBtns.forEach((b) => {
            const on = b.dataset.covTab === key;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveTabLine(b));
        });
        tabPanels.forEach((p) => { p.hidden = p.dataset.covPanel !== key; });
    }

    tabBtns.forEach((b) => b.addEventListener('click', () => setActTab(b.dataset.covTab)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-cov-recent .nv-tabs__item.is-active');
        if (act) moveTabLine(act);
    });
    const initTab = document.querySelector('#nv-cov-recent .nv-tabs__item.is-active');
    if (initTab) requestAnimationFrame(() => moveTabLine(initTab));

    function updatePendingCounts() {
        const remain = approvals.filter((a) => a.status === 'Awaiting approval').length;
        const kpiEl = document.getElementById('nv-cov-kpi-pending');
        if (kpiEl) kpiEl.textContent = `${remain} ${remain === 1 ? 'request' : 'requests'}`;
        const subEl = document.getElementById('nv-cov-ap-sub');
        if (subEl) subEl.textContent = `${remain} ${remain === 1 ? 'request' : 'requests'} awaiting decision`;
        const qaEl = document.getElementById('nv-cov-qa-pending');
        if (qaEl) qaEl.textContent = `${remain} waiting`;
        const emptyEl = document.getElementById('nv-cov-ap-empty');
        if (emptyEl) emptyEl.hidden = remain > 0;
    }

    function prependActivityRow(ap, status, walletCode, stamp) {
        const body = document.getElementById('nv-cov-act-body');
        if (!body) return;
        const badgeCls = status === 'Approved' ? 'is-good' : 'is-bad';
        const actionText = `${status} ${ap.id} (${ap.type}, ${fmtUsd(ap.usd)} via ${walletCode})`;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td data-label="Time"><span class="nv-cov-mono">${esc(stamp)}</span></td>
            <td data-label="Actor"><strong>${esc(ownerName)}</strong></td>
            <td data-label="Action">${esc(actionText)}</td>
            <td data-label="IP"><span class="nv-cov-mono">102.89.32.10</span></td>
            <td data-label="Status"><span class="nv-pill ${badgeCls}">${esc(status)}</span></td>
        `;
        body.prepend(tr);
        actCount += 1;
        const cntEl = document.getElementById('nv-cov-act-cnt');
        if (cntEl) cntEl.textContent = String(actCount);
    }

    function prependLedgerDebit(ap, walletCode, nativeDebit, stamp) {
        const body = document.getElementById('nv-cov-tx-body');
        if (!body) return;
        const txId = `CTX-${txSeq++}`;
        const ref  = `TXN-C${txSeq - 1}`;
        const desc = `${ap.type} (${ap.id})`;
        const localStr = fmtLocal(ap.usd);
        const zeroFee  = fmtLocal(0);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td data-label="Date"><span class="nv-cov-mono">${esc(txId)}</span><div class="nv-cov-sub">${esc(stamp)}</div></td>
            <td data-label="Description"><strong>${esc(desc)}</strong><div class="nv-cov-sub">Ref: ${esc(ref)}</div></td>
            <td data-label="Department">${esc(ap.dept)}</td>
            <td data-label="Wallet"><span class="nv-cov-wpill${walletPillCls(walletCode)}">${esc(walletCode)}</span></td>
            <td data-label="Native amount" class="is-num"><span class="nv-cov-neg">-${esc(fmtNative(nativeDebit, walletCode))}</span></td>
            <td data-label="${esc(curCode)} equiv." class="is-num"><strong>${esc(localStr)}</strong></td>
            <td data-label="Status"><span class="nv-pill is-good">Completed</span></td>
            <td data-label="Receipt" class="is-num">
                <button type="button" class="nv-rcp-btn"
                    data-rcp-open="1"
                    data-rcp-inv="${esc(txId)}"
                    data-rcp-order="${esc(ref)}"
                    data-rcp-ref="${esc(ref)}"
                    data-rcp-item="${esc(desc)}"
                    data-rcp-date="${esc(stamp)}"
                    data-rcp-method="${esc(walletCode + ' Corporate Wallet')}"
                    data-rcp-sub="${esc(localStr)}"
                    data-rcp-fee="${esc(zeroFee)}"
                    data-rcp-total="${esc(localStr)}"
                    data-rcp-billed="${esc(corpName)}">View receipt</button>
            </td>
        `;
        body.prepend(tr);
        txCount += 1;
        const cntEl = document.getElementById('nv-cov-tx-cnt');
        if (cntEl) cntEl.textContent = String(txCount);
    }

    function executeDecision(ap, status, walletCode) {
        if (!ap || ap.status !== 'Awaiting approval') return false;
        const w = getWallet(walletCode || ap.wallet_cur || defaultWallet);
        const wCode = w ? w.code : defaultWallet;
        const rate = w ? Number(w.rate || 1) : 1;
        const dec  = w ? Number(w.decimals || 0) : 2;
        const nativeDebit = Math.round(Number(ap.usd || 0) * rate * Math.pow(10, dec)) / Math.pow(10, dec);

        if (status === 'Approved' && w && Number(w.amount || 0) + 0.0001 < nativeDebit) {
            toast(`${wCode} wallet balance is insufficient for ${ap.id}. Select another wallet.`, 'bad');
            return false;
        }

        ap.status = status;
        ap.wallet_cur = wCode;
        const stamp = nowStamp();

        if (status === 'Approved' && w) {
            w.amount = Math.max(0, Number(w.amount || 0) - nativeDebit);
            w.usd_val = rate > 0 ? Math.round((w.amount / rate) * 100) / 100 : w.amount;
            prependLedgerDebit(ap, wCode, nativeDebit, stamp);
        }

        prependActivityRow(ap, status, wCode, stamp);

        const row = document.querySelector(`[data-cov-ap="${CSS.escape(ap.id)}"]`);
        if (row) row.remove();
        updatePendingCounts();

        window.nvCorpApi?.dispatch('approvals.decide', {
            id: ap.id,
            status,
            wallet_code: wCode,
            debit_native: nativeDebit,
            source: 'overview',
        })?.catch((err) => toast(err?.message || 'Approval decision failed.', 'bad'));

        const actTabBtn = document.querySelector('#nv-cov-recent .nv-tabs__item.is-active');
        if (actTabBtn) requestAnimationFrame(() => moveTabLine(actTabBtn));

        if (status === 'Approved') {
            toast(`Approved ${ap.id} and debited ${fmtNative(nativeDebit, wCode)} from ${wCode} wallet.`, 'good');
        } else {
            toast(`Rejected ${ap.id}. Logged in Approvals & team.`, 'warn');
        }
        return true;
    }

    // Modal logic
    const modal = document.getElementById('nv-cov-ap-modal');
    const walletSel = document.getElementById('nv-cov-ap-wallet');
    const warnEl = document.getElementById('nv-cov-ap-warn');
    const approveBtn = document.getElementById('nv-cov-md-approve');

    function populateWalletSelect(preferredCode) {
        walletSel.innerHTML = wallets.map((w) => {
            const label = `${w.code} (${w.name}) - ${fmtNative(w.amount, w.code)} (${fmtUsd(w.usd_val)} equiv.)`;
            return `<option value="${esc(w.code)}">${esc(label)}</option>`;
        }).join('');
        const target = wallets.some((w) => w.code === preferredCode) ? preferredCode : defaultWallet;
        walletSel.value = target;
    }

    function updateModalWalletCheck() {
        const ap = approvals.find((x) => x.id === activeApId);
        if (!ap) return;
        const w = getWallet(walletSel.value);
        if (!w) return;
        const rate = Number(w.rate || 1);
        const dec  = Number(w.decimals || 0);
        const debitNative = Math.round(Number(ap.usd || 0) * rate * Math.pow(10, dec)) / Math.pow(10, dec);
        const bal = Number(w.amount || 0);
        const rem = bal - debitNative;
        const isShort = rem < -0.0001;

        warnEl.classList.toggle('is-short', isShort);
        if (isShort) {
            warnEl.textContent = `Insufficient ${w.code} balance: need ${fmtNative(debitNative, w.code)}, short by ${fmtNative(Math.abs(rem), w.code)}. Choose another wallet or fund ${w.code}.`;
            approveBtn.disabled = true;
        } else {
            warnEl.textContent = `Debit ${fmtNative(debitNative, w.code)} from ${w.code} wallet. Remaining after approval: ${fmtNative(Math.max(0, rem), w.code)}.`;
            approveBtn.disabled = false;
        }
    }

    function openReviewModal(id) {
        const ap = approvals.find((x) => x.id === id);
        if (!ap || ap.status !== 'Awaiting approval') return;
        activeApId = id;
        document.getElementById('nv-cov-md-id').textContent = ap.id;
        document.getElementById('nv-cov-md-rule').textContent = ap.rule || 'Single approver';
        document.getElementById('nv-cov-md-title').textContent = ap.type;
        document.getElementById('nv-cov-md-sub').textContent = `Submitted ${ap.date || 'today'}`;
        document.getElementById('nv-cov-md-req').textContent = ap.requester;
        document.getElementById('nv-cov-md-dept').textContent = ap.dept;
        document.getElementById('nv-cov-md-usd').textContent = fmtUsd(ap.usd);
        document.getElementById('nv-cov-md-local').textContent = fmtLocal(ap.usd);
        document.getElementById('nv-cov-md-note').textContent = ap.note || 'No additional note provided.';
        populateWalletSelect(String(ap.wallet_cur || defaultWallet).toUpperCase());
        updateModalWalletCheck();
        modal.hidden = false;
    }

    function closeReviewModal() {
        modal.hidden = true;
        activeApId = null;
    }

    walletSel.addEventListener('change', updateModalWalletCheck);
    document.querySelectorAll('[data-cov-close]').forEach((el) => el.addEventListener('click', closeReviewModal));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeReviewModal(); });

    approveBtn.addEventListener('click', () => {
        const ap = approvals.find((x) => x.id === activeApId);
        if (!ap) return;
        if (executeDecision(ap, 'Approved', walletSel.value)) {
            closeReviewModal();
        }
    });

    document.getElementById('nv-cov-md-reject').addEventListener('click', () => {
        const ap = approvals.find((x) => x.id === activeApId);
        if (!ap) return;
        executeDecision(ap, 'Rejected', walletSel.value);
        closeReviewModal();
    });

    // Bind inline Approve & Review buttons in Approval inbox
    const apList = document.getElementById('nv-cov-ap-list');
    apList?.addEventListener('click', (e) => {
        const revBtn = e.target.closest('[data-cov-review]');
        if (revBtn) {
            openReviewModal(revBtn.dataset.covReview);
            return;
        }
        const okBtn = e.target.closest('[data-cov-ok]');
        if (okBtn) {
            const id = okBtn.dataset.covOk || '';
            const ap = approvals.find((x) => x.id === id);
            if (!ap) return;
            const preferred = String(ap.wallet_cur || defaultWallet).toUpperCase();
            const ok = executeDecision(ap, 'Approved', preferred);
            if (!ok) openReviewModal(id);
        }
    });
})();
</script>
