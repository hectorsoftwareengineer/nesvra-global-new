<?php

declare(strict_types=1);
/**
 * Admin Payment Transactions (app/admin/pages/transactions.php)
 * Dedicated single-function view for all payment transactions with status dropdown filter
 * and Resolve modal enforcing the Unknown upstream safety lock.
 */

$txE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$txProfile = nv_adm_get_profile();
$txCan = !empty($txProfile['permissions']['can_manage_finance']);
$txRows = array_values(nv_adm_get_transactions());

$txPendUnk = 0;
$txFailRev = 0;
$txRefunds = 0;
$txDisputes = 0;
foreach ($txRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    $tp = strtolower(trim((string) ($r['type'] ?? '')));
    if ($st === 'pending' || $st === 'unknown') {
        $txPendUnk++;
    }
    if ($st === 'failed' || $st === 'reversed') {
        $txFailRev++;
    }
    if ($tp === 'refund') {
        $txRefunds++;
    }
    if ($tp === 'dispute' || $st === 'disputed') {
        $txDisputes++;
    }
}

$txCards = [
    [
        'label' => 'Pending / Unknown',
        'value' => number_format($txPendUnk),
        'sub'   => 'Verify outcome before retry/refund',
        'tone'  => 'amber',
        'icon'  => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>',
    ],
    [
        'label' => 'Failed / Reversed',
        'value' => number_format($txFailRev),
        'sub'   => 'Failed captures & auto-reversals',
        'tone'  => 'rose',
        'icon'  => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
    ],
    [
        'label' => 'Open Refunds',
        'value' => number_format($txRefunds),
        'sub'   => 'Refund entries in ledger',
        'tone'  => 'blue',
        'icon'  => '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>',
    ],
    [
        'label' => 'Active Disputes',
        'value' => number_format($txDisputes),
        'sub'   => 'Chargebacks with evidence deadlines',
        'tone'  => 'violet',
        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    ],
];

$txPayload = [
    'canManage' => $txCan,
    'roleLabel' => (string) ($txProfile['role_label'] ?? 'Read only'),
    'rows'      => array_map(static fn(array $r): array => array_merge($r, [
        'amount_fmt' => nv_adm_fmt((float) ($r['amount_usd'] ?? 0)),
    ]), $txRows),
];
$txJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-txn { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-txn-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-txn-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-txn-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-txn-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-txn-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--tx-bg); color: var(--tx-fg);
}
.nv-adm-txn-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-txn-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-txn-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.tx-tone-blue   { --tx-bg: rgba(43, 91, 255, 0.12);  --tx-fg: #2b5bff; }
.tx-tone-violet { --tx-bg: rgba(123, 92, 250, 0.13); --tx-fg: #6d4aff; }
.tx-tone-amber  { --tx-bg: rgba(245, 158, 11, 0.14); --tx-fg: #b45309; }
.tx-tone-rose   { --tx-bg: rgba(225, 29, 72, 0.12);  --tx-fg: #be123c; }
html[data-theme="dark"] .tx-tone-blue   { --tx-bg: rgba(96, 165, 250, 0.18); --tx-fg: #93c5fd; }
html[data-theme="dark"] .tx-tone-violet { --tx-bg: rgba(167, 139, 250, 0.18);--tx-fg: #c4b5fd; }
html[data-theme="dark"] .tx-tone-amber  { --tx-bg: rgba(245, 189, 92, 0.18); --tx-fg: #f5bd5c; }
html[data-theme="dark"] .tx-tone-rose   { --tx-bg: rgba(251, 113, 133, 0.18);--tx-fg: #fda4af; }

.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { background: rgba(245, 189, 92, 0.12); color: #f5bd5c; border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-txn-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 14px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-txn-search {
    flex: 1 1 240px; min-width: 190px; height: 36px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-txn-search { background: var(--nv-card-2); }
.nv-adm-txn-sel {
    height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600;
}
.nv-adm-txn-count { font-size: 12px; font-weight: 600; color: var(--nv-muted); margin-left: auto; white-space: nowrap; }

.nv-adm-txn .nv-table th:first-child, .nv-adm-txn .nv-table td:first-child { padding-left: 20px; }
.nv-adm-txn .nv-table th:last-child, .nv-adm-txn .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-txn-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-txn-reason {
    max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    font-size: 12.5px; color: var(--nv-ink-2);
}
.nv-adm-txn-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-txn-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-txn-dm[hidden] { display: none; }
.nv-adm-txn-dm-box {
    width: 100%; max-width: 540px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-txn-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-txn-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-txn-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-txn-kvgrid { background: var(--nv-card-2); }
.nv-adm-txn-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-txn-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-txn-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }

.nv-adm-txn-alert {
    margin: 14px 0; padding: 12px 14px; border-radius: 12px; font-size: 12.5px; line-height: 1.48;
}
.nv-adm-txn-alert--lock {
    border: 1px solid rgba(225, 29, 72, 0.38); background: rgba(225, 29, 72, 0.08); color: #be123c;
}
html[data-theme="dark"] .nv-adm-txn-alert--lock {
    background: rgba(251, 113, 133, 0.12); color: #fda4af; border-color: rgba(251, 113, 133, 0.35);
}
.nv-adm-txn-alert--dispute {
    border: 1px solid rgba(123, 92, 250, 0.36); background: rgba(123, 92, 250, 0.08); color: #5b21b6;
}
html[data-theme="dark"] .nv-adm-txn-alert--dispute {
    background: rgba(167, 139, 250, 0.13); color: #c4b5fd; border-color: rgba(167, 139, 250, 0.35);
}
.nv-adm-txn-alert--info {
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-adm-txn-alert--info { background: var(--nv-card-2); }
.nv-adm-txn-alert a { color: inherit; font-weight: 700; text-decoration: underline; }

@media (max-width: 1080px) { .nv-adm-txn-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-txn-kgrid, .nv-adm-txn-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-txn">
    <?php if (!$txCan): ?>
        <div class="nv-adm-rbac">Read-only view for <strong><?= $txE($txProfile['role_label'] ?? 'Read only') ?></strong>. Refund and chargeback dispute actions require Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-txn-kgrid" aria-label="Transaction KPIs">
        <?php foreach ($txCards as $c): ?>
            <article class="nv-adm-txn-kcard tx-tone-<?= $txE($c['tone']) ?>">
                <div class="nv-adm-txn-kcard__top">
                    <span class="nv-adm-txn-kcard__lbl"><?= $txE($c['label']) ?></span>
                    <span class="nv-adm-txn-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $c['icon'] ?></svg></span>
                </div>
                <b class="nv-adm-txn-kcard__val" data-tx-kpi="<?= $txE($c['label']) ?>"><?= $txE($c['value']) ?></b>
                <span class="nv-adm-txn-kcard__sub"><?= $txE($c['sub']) ?></span>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>All payment transactions</h2>
                <small>Every resolution requires an audit reason and idempotency key; Unknown upstream outcomes are safety-locked</small>
            </div>
        </div>
        <div class="nv-adm-txn-filters">
            <input type="search" id="tx-search" class="nv-adm-txn-search" placeholder="Search Txn ID, Order ID, account, or reason..." aria-label="Search transactions">
            <select id="tx-status-filter" class="nv-adm-txn-sel" aria-label="Filter by status">
                <option value="all">All statuses</option>
                <option value="pending">Pending</option>
                <option value="failed">Failed</option>
                <option value="unknown">Unknown</option>
                <option value="reversed">Reversed</option>
                <option value="refunded">Refunded</option>
                <option value="disputed">Disputed</option>
                <option value="completed">Completed</option>
            </select>
            <span class="nv-adm-txn-count" id="tx-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Txn ID / Order ID</th>
                        <th>Account</th>
                        <th>Type</th>
                        <th>Rail</th>
                        <th class="is-right">Amount</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="tx-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-txn-dm" id="tx-modal" hidden role="dialog" aria-modal="true" aria-labelledby="tx-m-title">
    <div class="nv-adm-txn-dm-box">
        <div class="nv-adm-txn-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="tx-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Resolve transaction</h3>
                        <span id="tx-m-status" class="nv-pill"></span>
                    </div>
                    <p id="tx-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="tx-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <div class="nv-adm-txn-kvgrid" id="tx-m-kv"></div>
            <div id="tx-m-banner"></div>

            <div id="tx-m-actions" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px solid var(--nv-line)"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($txPayload, $txJsonFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const canManage = Boolean(data.canManage);

    const body = document.getElementById('tx-body');
    const countEl = document.getElementById('tx-count');
    const searchEl = document.getElementById('tx-search');
    const statusEl = document.getElementById('tx-status-filter');
    const modal = document.getElementById('tx-modal');

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function fmtUtc(iso) {
        const s = String(iso || '');
        if (!s) return '-';
        return s.replace('T', ' ').replace('Z', ' UTC').slice(0, 20);
    }
    function statusCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'completed' || s === 'refunded' || s === 'evidence submitted') return 'is-good';
        if (s === 'pending' || s === 'reversed' || s === 'dispute accepted') return 'is-warn';
        return 'is-bad';
    }
    function typeCls(tp) {
        const t = String(tp || '').toLowerCase();
        if (t === 'dispute') return 'is-bad';
        if (t === 'refund') return 'is-warn';
        return 'is-info';
    }
    function updateKpis() {
        let pendUnk = 0, failRev = 0, refunds = 0, disputes = 0;
        rows.forEach((r) => {
            const st = String(r.status || '').toLowerCase();
            const tp = String(r.type || '').toLowerCase();
            if (st === 'pending' || st === 'unknown') pendUnk++;
            if (st === 'failed' || st === 'reversed') failRev++;
            if (tp === 'refund') refunds++;
            if (tp === 'dispute' || st === 'disputed') disputes++;
        });
        const set = (lbl, val) => {
            const el = document.querySelector('[data-tx-kpi="' + CSS.escape(lbl) + '"]');
            if (el) el.textContent = Number(val).toLocaleString();
        };
        set('Pending / Unknown', pendUnk);
        set('Failed / Reversed', failRev);
        set('Open Refunds', refunds);
        set('Active Disputes', disputes);
    }

    function openActionModal(r) {
        const st = String(r.status || '').toLowerCase();
        const tp = String(r.type || '').toLowerCase();
        const isUnknown = st === 'unknown';
        const isDispute = tp === 'dispute' || st === 'disputed';
        const isRefundable = !isUnknown && !isDispute && (['failed', 'pending'].includes(st) || (tp === 'refund' && st !== 'refunded' && st !== 'reversed'));

        document.getElementById('tx-m-title').textContent = (isDispute ? 'Review dispute ' : 'Resolve ') + r.id;
        const stEl = document.getElementById('tx-m-status');
        stEl.className = 'nv-pill ' + statusCls(r.status);
        stEl.textContent = r.status;
        document.getElementById('tx-m-sub').textContent = 'Order ' + r.order_id + ' · ' + r.amount_fmt + ' · ' + fmtUtc(r.date_utc);

        const kv = document.getElementById('tx-m-kv');
        kv.innerHTML =
            '<div class="nv-adm-txn-kv"><span>Account</span><strong>' + esc(r.account) + '</strong></div>' +
            '<div class="nv-adm-txn-kv"><span>Type / Rail</span><strong>' + esc(r.type) + ' · ' + esc(r.rail) + '</strong></div>' +
            '<div class="nv-adm-txn-kv"><span>Amount</span><strong class="nv-mono">' + esc(r.amount_fmt) + '</strong></div>' +
            '<div class="nv-adm-txn-kv"><span>Order ID</span><strong class="nv-mono">' + esc(r.order_id) + '</strong></div>' +
            '<div class="nv-adm-txn-kv" style="grid-column:1 / -1"><span>Reason / detail</span><strong>' + esc(r.reason || '-') + '</strong></div>';

        const banner = document.getElementById('tx-m-banner');
        const actions = document.getElementById('tx-m-actions');
        banner.innerHTML = '';
        actions.innerHTML = '';

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'nv-pbtn nv-pbtn--ghost';
        cancelBtn.style.cssText = 'height:34px;padding:0 14px;font-size:12.5px';
        cancelBtn.textContent = 'Cancel';
        cancelBtn.addEventListener('click', () => { modal.hidden = true; });
        actions.appendChild(cancelBtn);

        if (isUnknown) {
            banner.innerHTML =
                '<div class="nv-adm-txn-alert nv-adm-txn-alert--lock">' +
                '<strong>Safety lock active: Unknown upstream outcome.</strong> Blind retries and direct refunds are blocked until the provider status check confirms whether funds were delivered. ' +
                '<a href="../ops/index?page=fulfilment">Confirm outcome in Ops &rarr;</a>' +
                '</div>';
            const lockedBtn = document.createElement('button');
            lockedBtn.type = 'button';
            lockedBtn.className = 'nv-pbtn nv-pbtn--ghost';
            lockedBtn.disabled = true;
            lockedBtn.style.cssText = 'height:34px;padding:0 15px;font-size:12.5px;opacity:.6';
            lockedBtn.textContent = 'Refund locked pending Ops check';
            actions.appendChild(lockedBtn);
        } else if (isDispute && st === 'disputed') {
            banner.innerHTML =
                '<div class="nv-adm-txn-alert nv-adm-txn-alert--dispute">' +
                '<strong>Chargeback evidence due: ' + esc(r.dispute_due || 'TBD') + '.</strong> ' +
                'Reason: ' + esc(r.reason || 'Disputed transaction') +
                '</div>';

            const accBtn = document.createElement('button');
            accBtn.type = 'button';
            accBtn.className = 'nv-pbtn nv-pbtn--ghost';
            accBtn.disabled = !canManage;
            accBtn.style.cssText = 'height:34px;padding:0 14px;font-size:12.5px';
            accBtn.textContent = 'Accept dispute';
            accBtn.addEventListener('click', () => triggerDisputeDecision(r, 'accept', 'Dispute accepted'));

            const subBtn = document.createElement('button');
            subBtn.type = 'button';
            subBtn.className = 'nv-pbtn nv-pbtn--add';
            subBtn.disabled = !canManage;
            subBtn.style.cssText = 'height:34px;padding:0 16px;font-size:12.5px';
            subBtn.textContent = 'Submit evidence';
            subBtn.addEventListener('click', () => triggerDisputeDecision(r, 'submit_evidence', 'Evidence submitted'));

            actions.appendChild(accBtn);
            actions.appendChild(subBtn);
        } else if (isRefundable) {
            banner.innerHTML =
                '<div class="nv-adm-txn-alert nv-adm-txn-alert--info">' +
                'Initiating a refund credits <strong>' + esc(r.amount_fmt) + '</strong> back to the source rail (<strong>' + esc(r.rail) + '</strong>) with an idempotent ledger entry and permanent audit log record.' +
                '</div>';
            const refBtn = document.createElement('button');
            refBtn.type = 'button';
            refBtn.className = 'nv-pbtn nv-pbtn--add';
            refBtn.disabled = !canManage;
            refBtn.style.cssText = 'height:34px;padding:0 16px;font-size:12.5px';
            refBtn.textContent = 'Initiate refund';
            refBtn.addEventListener('click', () => triggerRefund(r));
            actions.appendChild(refBtn);
        } else {
            banner.innerHTML =
                '<div class="nv-adm-txn-alert nv-adm-txn-alert--info">' +
                'This entry is currently in terminal status <strong>' + esc(r.status) + '</strong>. No further refund or dispute mutation is required.' +
                '</div>';
            cancelBtn.textContent = 'Done';
        }

        modal.hidden = false;
    }

    function triggerRefund(r) {
        if (!canManage) return;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Refund ' + r.id + ' (' + r.amount_fmt + ')',
            desc: 'Credits ' + r.account + ' via ' + r.rail + ' for order ' + r.order_id + '. Recorded permanently in the audit log.',
            confirmLabel: 'Confirm refund',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('transactions.refund', {
                    id: r.id,
                    order_id: r.order_id,
                    amount_usd: r.amount_usd,
                    rail: r.rail,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Refund request failed.');
                    return false;
                }
                r.status = 'Refunded';
                updateKpis();
                render();
                window.nvAdminUi.toast(r.id + ' refunded and audit-logged.');
                return true;
            },
        });
    }

    function triggerDisputeDecision(r, decision, nextStatus) {
        if (!canManage) return;
        modal.hidden = true;
        const label = decision === 'submit_evidence' ? 'Submit evidence for ' : 'Accept dispute ';
        window.nvAdminUi.openAuditReasonModal({
            title: label + r.id + ' (' + r.amount_fmt + ')',
            desc: 'Records chargeback decision for order ' + r.order_id + ' (' + r.rail + '). Due date: ' + (r.dispute_due || 'TBD') + '.',
            confirmLabel: decision === 'submit_evidence' ? 'Submit & log' : 'Accept & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('transactions.dispute_decide', {
                    id: r.id,
                    order_id: r.order_id,
                    decision,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Dispute update failed.');
                    return false;
                }
                r.status = nextStatus;
                updateKpis();
                render();
                window.nvAdminUi.toast(r.id + ' updated to ' + nextStatus + '.');
                return true;
            },
        });
    }

    function render() {
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const stFilter = (statusEl ? statusEl.value : 'all').toLowerCase();
        const filtered = rows.filter((r) => {
            if (stFilter !== 'all' && String(r.status || '').toLowerCase() !== stFilter) return false;
            if (q) {
                const hay = [r.id, r.order_id, r.account, r.type, r.rail, r.reason, r.status].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (countEl) countEl.textContent = filtered.length + ' of ' + rows.length + ' entries';
        body.innerHTML = '';

        if (!filtered.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="8" class="nv-adm-txn-empty">No transactions match this filter.</td>';
            body.appendChild(tr);
            return;
        }

        filtered.forEach((r) => {
            const isDispute = String(r.type || '').toLowerCase() === 'dispute' || String(r.status || '').toLowerCase() === 'disputed';
            const btnLabel = isDispute ? 'Review' : 'Resolve';
            const btnClass = isDispute ? 'nv-pbtn nv-pbtn--add' : 'nv-pbtn nv-pbtn--ghost';
            const dueNote = (isDispute && r.dispute_due) ? '<div class="nv-adm-txn-sub">Due ' + esc(r.dispute_due) + '</div>' : '';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Txn / Order"><b class="nv-mono">' + esc(r.id) + '</b><div class="nv-adm-txn-sub nv-mono">' + esc(r.order_id) + '</div></td>' +
                '<td data-label="Account"><b>' + esc(r.account) + '</b>' + dueNote + '</td>' +
                '<td data-label="Type"><span class="nv-pill ' + typeCls(r.type) + '">' + esc(r.type) + '</span></td>' +
                '<td data-label="Rail">' + esc(r.rail) + '</td>' +
                '<td class="is-right nv-mono" data-label="Amount"><b>' + esc(r.amount_fmt) + '</b></td>' +
                '<td data-label="Reason"><div class="nv-adm-txn-reason" title="' + esc(r.reason) + '">' + esc(r.reason) + '</div></td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="' + btnClass + '" style="height:30px;padding:0 13px;font-size:12px">' + btnLabel + '</button></td>';

            tr.querySelector('button').addEventListener('click', () => openActionModal(r));
            body.appendChild(tr);
        });
    }

    searchEl?.addEventListener('input', render);
    statusEl?.addEventListener('change', render);

    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('tx-m-close')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });

    render();
})();
</script>
