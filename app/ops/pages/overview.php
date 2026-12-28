<?php

declare(strict_types=1);
/**
 * Ops Work Queues Overview (app/ops/pages/overview.php)
 * All queue counts, chart series, and priority rows derive dynamically from ops-data.php getters.
 */

$ovE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ovIsPreview = (trim((string) ($nvOpsApi['endpoint_base'] ?? '')) === '');
$ovProfile   = nv_ops_get_profile();
$ovCounts    = nv_ops_get_queue_counts();
$ovHourly    = array_values(nv_ops_get_hourly());
$ovTxns      = nv_ops_get_transactions();
$ovIncidents = nv_ops_get_incidents();
$ovTickets   = nv_ops_get_tickets();
$ovRoleKey   = (string) ($ovProfile['role_key'] ?? 'supervisor');

$ovQueues = [
    ['label' => 'Pending fulfilment', 'count' => (int) ($ovCounts['pending'] ?? 0),        'href' => 'index.php?page=fulfilment&tab=pending',      'tone' => 'amber',   'icon' => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>'],
    ['label' => 'Unknown status',     'count' => (int) ($ovCounts['unknown'] ?? 0),        'href' => 'index.php?page=fulfilment&tab=unknown',      'tone' => 'rose',    'icon' => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>'],
    ['label' => 'Provider timeouts',  'count' => (int) ($ovCounts['timeouts'] ?? 0),       'href' => 'index.php?page=fulfilment&tab=timeout',      'tone' => 'rose',    'icon' => '<polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>'],
    ['label' => 'Manual fulfilment',  'count' => (int) ($ovCounts['manual'] ?? 0),         'href' => 'index.php?page=fulfilment&tab=manual',       'tone' => 'violet',  'icon' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>'],
    ['label' => 'Refund reviews',     'count' => (int) ($ovCounts['refunds'] ?? 0),        'href' => 'index.php?page=approvals&tab=refund',        'tone' => 'blue',    'icon' => '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>'],
    ['label' => 'Dual approvals',     'count' => (int) ($ovCounts['dual_approvals'] ?? 0), 'href' => 'index.php?page=approvals&tab=dual_approval', 'tone' => 'emerald', 'icon' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>'],
    ['label' => 'Unassigned tickets', 'count' => (int) ($ovCounts['unassigned'] ?? 0),     'href' => 'index.php?page=inbox&tab=unassigned',        'tone' => 'amber',   'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
    ['label' => 'Rihana handovers',   'count' => (int) ($ovCounts['handovers'] ?? 0),      'href' => 'index.php?page=inbox&tab=handover',          'tone' => 'violet',  'icon' => '<rect x="3" y="11" width="18" height="10" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" y1="16" x2="8" y2="16.01"/><line x1="16" y1="16" x2="16" y2="16.01"/>'],
];

// Priority action rows (non-delivered orders needing operator attention)
$ovPriority = array_values(array_filter($ovTxns, static fn(array $t): bool => in_array($t['status'], ['Unknown', 'Timeout', 'Failed', 'Manual', 'Pending'], true)));
$ovStatusClass = static function (string $s): string {
    $l = strtolower(trim($s));
    if ($l === 'delivered' || $l === 'completed' || $l === 'resolved') return 'is-good';
    if ($l === 'unknown' || $l === 'timeout' || $l === 'failed' || $l === 'urgent') return 'is-bad';
    if ($l === 'manual') return 'is-info';
    return 'is-warn';
};

$ovTotalDelivered = (int) array_sum(array_column($ovHourly, 'delivered'));
$ovTotalPending   = (int) array_sum(array_column($ovHourly, 'pending'));
$ovTotalFailed    = (int) array_sum(array_column($ovHourly, 'failed'));

$ovChartPayload = [
    'hourly' => $ovHourly,
];
$ovJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-ov { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-rolebar {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px 16px;
    padding: 11px 16px; border-radius: 14px; border: 1.5px dashed rgba(255, 138, 0, 0.54);
    background: rgba(255, 138, 0, 0.06);
}
html[data-theme="dark"] .nv-ops-rolebar { background: rgba(255, 138, 0, 0.11); border-color: rgba(255, 168, 58, 0.45); }
.nv-ops-rolebar__lbl { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--nv-accent-text, #c26500); }
.nv-ops-rolebar__badge {
    display: inline-flex; align-items: center; height: 22px; padding: 0 8px; border-radius: 999px;
    background: #ff8a00; color: #fff; font-size: 10.5px; font-weight: 700; letter-spacing: 0.03em; text-transform: uppercase;
}
.nv-ops-rolebar__btns { display: flex; flex-wrap: wrap; gap: 6px; }
.nv-ops-rbtn {
    height: 30px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-ops-rbtn:hover { border-color: #ff8a00; color: var(--nv-accent-text, #c26500); }
.nv-ops-rbtn.is-active { background: #151518; border-color: #151518; color: #fff; }
html[data-theme="dark"] .nv-ops-rbtn.is-active { background: #ff8a00; border-color: #ff8a00; color: #fff; }

.nv-ops-qgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-ops-qcard {
    display: flex; flex-direction: column; gap: 10px; padding: 16px 18px; border-radius: 18px;
    background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.18);
    text-decoration: none; color: inherit; transition: transform .18s var(--nv-ease), box-shadow .18s ease;
}
.nv-ops-qcard:hover { transform: translateY(-2px); box-shadow: inset 0 0 0 1px var(--nv-line-2), 0 14px 28px -18px rgba(15, 23, 42, 0.24); }
.nv-ops-qcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-ops-qcard__label { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-ops-qcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--ov-bg); color: var(--ov-fg);
}
.nv-ops-qcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-ops-qcard__val { font-size: 28px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.05; font-variant-numeric: tabular-nums; }
.nv-ops-qcard__foot { font-size: 12px; font-weight: 600; color: var(--nv-brand-blue, #2b5bff); }
html[data-theme="dark"] .nv-ops-qcard__foot { color: #93c5fd; }

.is-tone-amber   { --ov-bg: rgba(245, 158, 11, 0.14); --ov-fg: #b45309; }
.is-tone-rose    { --ov-bg: rgba(225, 29, 72, 0.12);  --ov-fg: #be123c; }
.is-tone-violet  { --ov-bg: rgba(123, 92, 250, 0.13); --ov-fg: #6d4aff; }
.is-tone-blue    { --ov-bg: rgba(43, 91, 255, 0.12);  --ov-fg: #2b5bff; }
.is-tone-emerald { --ov-bg: rgba(10, 143, 94, 0.12);  --ov-fg: #0a8f5e; }
html[data-theme="dark"] .is-tone-amber   { --ov-bg: rgba(245, 189, 92, 0.18); --ov-fg: #f5bd5c; }
html[data-theme="dark"] .is-tone-rose    { --ov-bg: rgba(251, 113, 133, 0.18); --ov-fg: #fda4af; }
html[data-theme="dark"] .is-tone-violet  { --ov-bg: rgba(167, 139, 250, 0.18); --ov-fg: #c4b5fd; }
html[data-theme="dark"] .is-tone-blue    { --ov-bg: rgba(96, 165, 250, 0.18); --ov-fg: #93c5fd; }
html[data-theme="dark"] .is-tone-emerald { --ov-bg: rgba(52, 211, 153, 0.18); --ov-fg: #6ee7b7; }

.nv-ops-policy {
    display: flex; align-items: flex-start; gap: 12px; padding: 13px 16px; border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.22); background: rgba(43, 91, 255, 0.06);
    font-size: 13px; line-height: 1.48; color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-ops-policy { border-color: rgba(147, 197, 253, 0.24); background: rgba(43, 91, 255, 0.12); }
.nv-ops-policy svg { width: 18px; height: 18px; color: var(--nv-brand-blue, #2b5bff); flex: none; margin-top: 2px; }
html[data-theme="dark"] .nv-ops-policy svg { color: #93c5fd; }

.nv-ops-ov-mid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(300px, 1fr); gap: 18px; align-items: stretch; }
.nv-ops-ov-legend { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.nv-ops-lg {
    display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px;
    border: 1px solid var(--nv-line); background: var(--nv-card-2); font-size: 12px; font-weight: 600;
    color: var(--nv-ink-2); cursor: pointer;
}
.nv-ops-lg.is-off { opacity: 0.4; }
.nv-ops-lg i { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }

.nv-ops-chart { display: grid; grid-template-columns: repeat(8, minmax(0, 1fr)); gap: 12px; align-items: end; height: 220px; padding: 26px 6px 0; }
.nv-ops-bcol { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.nv-ops-bstack { width: 100%; max-width: 36px; display: flex; flex-direction: column-reverse; border-radius: 8px 8px 3px 3px; overflow: hidden; }
.nv-ops-seg { width: 100%; transition: height .35s var(--nv-ease); }
.nv-ops-seg--del { background: linear-gradient(180deg, #10b981 0%, #059669 100%); }
.nv-ops-seg--pen { background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%); }
.nv-ops-seg--fai { background: linear-gradient(180deg, #f43f5e 0%, #be123c 100%); }
.nv-ops-blbl { margin-top: 8px; font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); }
.nv-ops-btip {
    position: absolute; top: 0; left: 50%; transform: translateX(-50%); z-index: 8;
    padding: 6px 9px; border-radius: 9px; background: #151518; color: #fff; font-size: 11px;
    white-space: nowrap; pointer-events: none; opacity: 0; transition: opacity .15s ease;
}
.nv-ops-bcol:hover .nv-ops-btip { opacity: 1; }

.nv-ops-watchlist { display: flex; flex-direction: column; gap: 10px; }
.nv-ops-witem {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
    padding: 12px 14px; border-radius: 13px; border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-ops-witem { background: var(--nv-card-2); }
.nv-ops-witem b { display: block; font-size: 13px; color: var(--nv-ink); }
.nv-ops-witem small { display: block; margin-top: 3px; font-size: 12px; color: var(--nv-muted); line-height: 1.4; }

.nv-ops-ov .nv-table th:first-child, .nv-ops-ov .nv-table td:first-child { padding-left: 20px; }
.nv-ops-ov .nv-table th:last-child, .nv-ops-ov .nv-table td:last-child { padding-right: 20px; }

@media (max-width: 1180px) { .nv-ops-qgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .nv-ops-ov-mid { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 560px)  { .nv-ops-qgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-ops-ov">
    <?php if ($ovIsPreview): ?>
        <div class="nv-ops-rolebar" role="region" aria-label="Preview operator role switcher">
            <span class="nv-ops-rolebar__lbl">
                <span class="nv-ops-rolebar__badge">Preview</span>
                <span>Simulate operator role (RBAC):</span>
            </span>
            <div class="nv-ops-rolebar__btns">
                <?php foreach ([
                    'ops_agent'     => 'Ops agent',
                    'support_agent' => 'Support agent',
                    'finance_ops'   => 'Finance ops',
                    'supervisor'    => 'Supervisor',
                ] as $rk => $rl): ?>
                    <button type="button" class="nv-ops-rbtn<?= $ovRoleKey === $rk ? ' is-active' : '' ?>" data-ops-role="<?= $ovE($rk) ?>"><?= $ovE($rl) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- 8 Dynamically Reconciled Queue Cards (4x2) -->
    <section class="nv-ops-qgrid" aria-label="Live work queue counts">
        <?php foreach ($ovQueues as $q): ?>
            <a class="nv-ops-qcard is-tone-<?= $ovE($q['tone']) ?>" href="<?= $ovE($q['href']) ?>">
                <div class="nv-ops-qcard__top">
                    <span class="nv-ops-qcard__label"><?= $ovE($q['label']) ?></span>
                    <span class="nv-ops-qcard__ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $q['icon'] ?></svg>
                    </span>
                </div>
                <b class="nv-ops-qcard__val"><?= $ovE($q['count']) ?></b>
                <span class="nv-ops-qcard__foot">Open queue &rarr;</span>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Safe Retry & Maker-Checker Policy Banner -->
    <aside class="nv-ops-policy" aria-label="Operations safety rules">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div>
            <strong>Safe retries &amp; 4-eyes enforcement.</strong> Orders with an <em>Unknown</em> or <em>Timeout</em> status are locked against retry until a provider status check confirms failure. Every manual action requires an audit reason and is written to the immutable audit log.
        </div>
    </aside>

    <!-- 24h Fulfilment Chart + Active Incident & SLA Watch -->
    <div class="nv-ops-ov-mid">
        <section class="nv-card" aria-label="Fulfilment outcomes today">
            <div class="nv-chead">
                <div>
                    <h2>Fulfilment outcomes today</h2>
                    <small><?= $ovE(number_format($ovTotalDelivered)) ?> delivered &middot; <?= $ovE(number_format($ovTotalPending)) ?> pending &middot; <?= $ovE(number_format($ovTotalFailed)) ?> failed (UTC)</small>
                </div>
                <div class="nv-ops-ov-legend" role="group" aria-label="Toggle chart series">
                    <button type="button" class="nv-ops-lg" data-ov-series="delivered"><i style="background:#10b981"></i>Delivered</button>
                    <button type="button" class="nv-ops-lg" data-ov-series="pending"><i style="background:#f59e0b"></i>Pending</button>
                    <button type="button" class="nv-ops-lg" data-ov-series="failed"><i style="background:#f43f5e"></i>Failed</button>
                </div>
            </div>
            <div class="nv-ops-chart" id="nv-ops-ov-chart"></div>
        </section>

        <section class="nv-card" aria-label="Active incidents and urgent tickets">
            <div class="nv-chead">
                <div>
                    <h2>SLA &amp; incident watch</h2>
                    <small>Live supplier alerts and urgent handovers</small>
                </div>
                <a href="index.php?page=providers" class="nv-link-pill">Health board</a>
            </div>
            <div class="nv-ops-watchlist">
                <?php foreach ($ovIncidents as $inc): ?>
                    <div class="nv-ops-witem">
                        <div>
                            <b><?= $ovE($inc['provider']) ?>: <?= $ovE($inc['title']) ?></b>
                            <small><?= $ovE($inc['impact']) ?></small>
                        </div>
                        <span class="nv-pill <?= strcasecmp($inc['severity'], 'Major') === 0 ? 'is-bad' : 'is-warn' ?>"><?= $ovE($inc['severity']) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php foreach (array_slice($ovTickets, 0, 2) as $tk): ?>
                    <div class="nv-ops-witem">
                        <div>
                            <b><?= $ovE($tk['id']) ?>: <?= $ovE($tk['subject']) ?></b>
                            <small><?= $ovE($tk['customer']) ?> &middot; <?= $ovE($tk['channel']) ?></small>
                        </div>
                        <span class="nv-pill <?= strcasecmp($tk['priority'], 'Urgent') === 0 ? 'is-bad' : 'is-warn' ?>"><?= $ovE($tk['sla_due']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Priority Action Queue -->
    <section class="nv-card nv-card--flush" aria-label="Priority action queue">
        <div class="nv-chead">
            <div>
                <h2>Priority action queue</h2>
                <small>Orders currently awaiting status verification, manual vault delivery, or retry decision</small>
            </div>
            <a href="index.php?page=fulfilment" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 14px;font-size:12.5px">Open fulfilment queues</a>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Order / Ref</th>
                        <th>Channel</th>
                        <th>Product</th>
                        <th>Provider</th>
                        <th class="is-right">Amount</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ovPriority as $t): ?>
                        <tr>
                            <td data-label="Order / Ref">
                                <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $ovE($t['id']) ?></b>
                                <div style="font-size:11.5px;color:var(--nv-muted)"><?= $ovE($t['account']) ?></div>
                            </td>
                            <td data-label="Channel"><span class="nv-pill is-info"><?= $ovE($t['channel']) ?></span></td>
                            <td data-label="Product">
                                <span style="font-weight:600;color:var(--nv-ink)"><?= $ovE($t['product']) ?></span>
                                <div style="font-size:11.5px;color:var(--nv-muted)"><?= $ovE($t['reason']) ?></div>
                            </td>
                            <td data-label="Provider"><?= $ovE($t['provider']) ?></td>
                            <td class="is-right nv-mono" data-label="Amount"><b><?= $ovE(nv_ops_fmt((float) $t['amount_usd'])) ?></b></td>
                            <td data-label="Status"><span class="nv-pill <?= $ovE($ovStatusClass((string) $t['status'])) ?>"><?= $ovE($t['status']) ?></span></td>
                            <td class="is-right" data-label="Action">
                                <a href="index.php?page=investigate&amp;q=<?= urlencode((string) $t['id']) ?>" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px">Inspect</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($ovChartPayload, $ovJsonFlags) ?>;
    const chartEl = document.getElementById('nv-ops-ov-chart');
    const visible = { delivered: true, pending: true, failed: true };

    document.querySelectorAll('[data-ops-role]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const role = btn.getAttribute('data-ops-role') || 'supervisor';
            document.cookie = 'nv_ops_role=' + encodeURIComponent(role) + '; path=/; max-age=31536000; SameSite=Lax';
            window.location.reload();
        });
    });

    function renderChart() {
        if (!chartEl) return;
        const rows = Array.isArray(data.hourly) ? data.hourly : [];
        let maxVal = 1;
        rows.forEach((r) => {
            const sum = (visible.delivered ? r.delivered : 0) + (visible.pending ? r.pending : 0) + (visible.failed ? r.failed : 0);
            if (sum > maxVal) maxVal = sum;
        });

        chartEl.innerHTML = '';
        rows.forEach((r) => {
            const dH = visible.delivered ? Math.round((r.delivered / maxVal) * 165) : 0;
            const pH = visible.pending ? Math.max(r.pending > 0 ? 5 : 0, Math.round((r.pending / maxVal) * 165)) : 0;
            const fH = visible.failed ? Math.max(r.failed > 0 ? 4 : 0, Math.round((r.failed / maxVal) * 165)) : 0;

            const col = document.createElement('div');
            col.className = 'nv-ops-bcol';

            const tip = document.createElement('div');
            tip.className = 'nv-ops-btip';
            tip.textContent = r.hour + ':00 UTC | Del ' + r.delivered + ' | Pen ' + r.pending + ' | Fail ' + r.failed;

            const stack = document.createElement('div');
            stack.className = 'nv-ops-bstack';
            if (dH > 0) { const s = document.createElement('div'); s.className = 'nv-ops-seg nv-ops-seg--del'; s.style.height = dH + 'px'; stack.appendChild(s); }
            if (pH > 0) { const s = document.createElement('div'); s.className = 'nv-ops-seg nv-ops-seg--pen'; s.style.height = pH + 'px'; stack.appendChild(s); }
            if (fH > 0) { const s = document.createElement('div'); s.className = 'nv-ops-seg nv-ops-seg--fai'; s.style.height = fH + 'px'; stack.appendChild(s); }

            const lbl = document.createElement('span');
            lbl.className = 'nv-ops-blbl';
            lbl.textContent = r.hour + 'h';

            col.appendChild(tip);
            col.appendChild(stack);
            col.appendChild(lbl);
            chartEl.appendChild(col);
        });
    }

    document.querySelectorAll('[data-ov-series]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-ov-series');
            if (!key || !(key in visible)) return;
            visible[key] = !visible[key];
            btn.classList.toggle('is-off', !visible[key]);
            renderChart();
        });
    });

    renderChart();
})();
</script>
