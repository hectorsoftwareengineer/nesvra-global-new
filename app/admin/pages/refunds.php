<?php

declare(strict_types=1);
/**
 * Admin Refunds & Reversals (app/admin/pages/refunds.php)
 * Dedicated single-function view for refunds and auto-reversals with audited Initiate refund modal.
 */

$rfE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$rfProfile = nv_adm_get_profile();
$rfCan = !empty($rfProfile['permissions']['can_manage_finance']);
$rfAll = array_values(nv_adm_get_transactions());

$rfRows = array_values(array_filter($rfAll, static function (array $r): bool {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    $tp = strtolower(trim((string) ($r['type'] ?? '')));
    return $tp === 'refund' || in_array($st, ['refunded', 'reversed', 'failed'], true);
}));

$rfOpen = 0;
$rfReversed = 0;
$rfVolume = 0.0;
foreach ($rfRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    if ($st === 'failed' || $st === 'pending') {
        $rfOpen++;
    }
    if ($st === 'reversed' || $st === 'refunded') {
        $rfReversed++;
    }
    $rfVolume += (float) ($r['amount_usd'] ?? 0);
}

$rfPayload = [
    'canManage' => $rfCan,
    'roleLabel' => (string) ($rfProfile['role_label'] ?? 'Read only'),
    'rows'      => array_map(static fn(array $r): array => array_merge($r, [
        'amount_fmt' => nv_adm_fmt((float) ($r['amount_usd'] ?? 0)),
    ]), $rfRows),
];
$rfJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rf { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-rf-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rf-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-rf-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rf-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rf-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rf-bg); color: var(--rf-fg);
}
.nv-adm-rf-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-rf-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-rf-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.rf-tone-amber   { --rf-bg: rgba(245, 158, 11, 0.14); --rf-fg: #b45309; }
.rf-tone-emerald { --rf-bg: rgba(10, 143, 94, 0.12);  --rf-fg: #0a8f5e; }
.rf-tone-blue    { --rf-bg: rgba(43, 91, 255, 0.12);  --rf-fg: #2b5bff; }
html[data-theme="dark"] .rf-tone-amber   { --rf-bg: rgba(245, 189, 92, 0.18); --rf-fg: #f5bd5c; }
html[data-theme="dark"] .rf-tone-emerald { --rf-bg: rgba(52, 211, 153, 0.18); --rf-fg: #6ee7b7; }
html[data-theme="dark"] .rf-tone-blue    { --rf-bg: rgba(96, 165, 250, 0.18); --rf-fg: #93c5fd; }

.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { background: rgba(245, 189, 92, 0.12); color: #f5bd5c; border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-rf-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 14px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-rf-search {
    flex: 1 1 240px; min-width: 190px; height: 36px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-rf-search { background: var(--nv-card-2); }
.nv-adm-rf-sel {
    height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600;
}
.nv-adm-rf-count { font-size: 12px; font-weight: 600; color: var(--nv-muted); margin-left: auto; white-space: nowrap; }

.nv-adm-rf .nv-table th:first-child, .nv-adm-rf .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rf .nv-table th:last-child, .nv-adm-rf .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rf-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-rf-reason { max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12.5px; color: var(--nv-ink-2); }
.nv-adm-rf-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-rf-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-rf-dm[hidden] { display: none; }
.nv-adm-rf-dm-box {
    width: 100%; max-width: 540px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-rf-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-rf-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rf-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-rf-kvgrid { background: var(--nv-card-2); }
.nv-adm-rf-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-rf-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-rf-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-rf-alert {
    margin: 14px 0; padding: 12px 14px; border-radius: 12px; font-size: 12.5px; line-height: 1.48;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-adm-rf-alert { background: var(--nv-card-2); }
@media (max-width: 900px) { .nv-adm-rf-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-rf-kgrid, .nv-adm-rf-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-rf">
    <?php if (!$rfCan): ?>
        <div class="nv-adm-rbac">Read-only view for <strong><?= $rfE($rfProfile['role_label'] ?? 'Read only') ?></strong>. Initiating refunds requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-rf-kgrid" aria-label="Refunds and reversals KPIs">
        <article class="nv-adm-rf-kcard rf-tone-amber">
            <div class="nv-adm-rf-kcard__top">
                <span class="nv-adm-rf-kcard__lbl">Awaiting refund action</span>
                <span class="nv-adm-rf-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg></span>
            </div>
            <b class="nv-adm-rf-kcard__val" id="rf-kpi-open"><?= $rfE(number_format($rfOpen)) ?></b>
            <span class="nv-adm-rf-kcard__sub">Failed captures pending sign-off</span>
        </article>
        <article class="nv-adm-rf-kcard rf-tone-emerald">
            <div class="nv-adm-rf-kcard__top">
                <span class="nv-adm-rf-kcard__lbl">Refunded / Reversed</span>
                <span class="nv-adm-rf-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-rf-kcard__val" id="rf-kpi-done"><?= $rfE(number_format($rfReversed)) ?></b>
            <span class="nv-adm-rf-kcard__sub">Completed reversals on ledger</span>
        </article>
        <article class="nv-adm-rf-kcard rf-tone-blue">
            <div class="nv-adm-rf-kcard__top">
                <span class="nv-adm-rf-kcard__lbl">Total refund volume</span>
                <span class="nv-adm-rf-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-rf-kcard__val"><?= $rfE(nv_adm_fmt($rfVolume)) ?></b>
            <span class="nv-adm-rf-kcard__sub">Across <?= $rfE(number_format(count($rfRows))) ?> refund entries</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Refunds &amp; reversals</h2>
                <small>Every initiated refund creates an idempotent ledger credit via transactions.refund with audit reason</small>
            </div>
        </div>
        <div class="nv-adm-rf-filters">
            <input type="search" id="rf-search" class="nv-adm-rf-search" placeholder="Search Txn ID, Order ID, account, or reason..." aria-label="Search refunds">
            <select id="rf-status" class="nv-adm-rf-sel" aria-label="Filter by status">
                <option value="all">All statuses</option>
                <option value="failed">Failed</option>
                <option value="reversed">Reversed</option>
                <option value="refunded">Refunded</option>
            </select>
            <span class="nv-adm-rf-count" id="rf-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Txn ID / Order ID</th>
                        <th>Account</th>
                        <th>Rail</th>
                        <th class="is-right">Amount</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="rf-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-rf-dm" id="rf-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rf-m-title">
    <div class="nv-adm-rf-dm-box">
        <div class="nv-adm-rf-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="rf-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Refund detail</h3>
                        <span id="rf-m-status" class="nv-pill"></span>
                    </div>
                    <p id="rf-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rf-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-rf-kvgrid" id="rf-m-kv"></div>
            <div class="nv-adm-rf-alert" id="rf-m-note"></div>
            <div id="rf-m-actions" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px solid var(--nv-line)"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($rfPayload, $rfJsonFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const canManage = Boolean(data.canManage);
    const body = document.getElementById('rf-body');
    const countEl = document.getElementById('rf-count');
    const searchEl = document.getElementById('rf-search');
    const statusEl = document.getElementById('rf-status');
    const modal = document.getElementById('rf-modal');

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
        if (s === 'refunded' || s === 'completed') return 'is-good';
        if (s === 'reversed' || s === 'pending') return 'is-warn';
        return 'is-bad';
    }
    function updateKpis() {
        const open = rows.filter((r) => ['failed', 'pending'].includes(String(r.status || '').toLowerCase())).length;
        const done = rows.filter((r) => ['reversed', 'refunded'].includes(String(r.status || '').toLowerCase())).length;
        const oEl = document.getElementById('rf-kpi-open');
        const dEl = document.getElementById('rf-kpi-done');
        if (oEl) oEl.textContent = open.toLocaleString();
        if (dEl) dEl.textContent = done.toLocaleString();
    }
    function openRefundModal(r) {
        const st = String(r.status || '').toLowerCase();
        const canRefund = st !== 'refunded' && st !== 'reversed';

        document.getElementById('rf-m-title').textContent = (canRefund ? 'Initiate refund ' : 'Refund ') + r.id;
        const stEl = document.getElementById('rf-m-status');
        stEl.className = 'nv-pill ' + statusCls(r.status);
        stEl.textContent = r.status;
        document.getElementById('rf-m-sub').textContent = 'Order ' + r.order_id + ' · ' + r.amount_fmt + ' · ' + fmtUtc(r.date_utc);

        document.getElementById('rf-m-kv').innerHTML =
            '<div class="nv-adm-rf-kv"><span>Account</span><strong>' + esc(r.account) + '</strong></div>' +
            '<div class="nv-adm-rf-kv"><span>Source rail</span><strong>' + esc(r.rail) + '</strong></div>' +
            '<div class="nv-adm-rf-kv"><span>Amount</span><strong class="nv-mono">' + esc(r.amount_fmt) + '</strong></div>' +
            '<div class="nv-adm-rf-kv"><span>Order ID</span><strong class="nv-mono">' + esc(r.order_id) + '</strong></div>' +
            '<div class="nv-adm-rf-kv" style="grid-column:1 / -1"><span>Reason</span><strong>' + esc(r.reason || '-') + '</strong></div>';

        document.getElementById('rf-m-note').innerHTML = canRefund
            ? 'Initiating a refund credits <strong>' + esc(r.amount_fmt) + '</strong> back to the source rail (<strong>' + esc(r.rail) + '</strong>) with an idempotent ledger entry and permanent audit log record.'
            : 'This entry is already in status <strong>' + esc(r.status) + '</strong>. No further refund action is required.';

        const actions = document.getElementById('rf-m-actions');
        actions.innerHTML = '';
        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'nv-pbtn nv-pbtn--ghost';
        cancelBtn.style.cssText = 'height:34px;padding:0 14px;font-size:12.5px';
        cancelBtn.textContent = canRefund ? 'Cancel' : 'Done';
        cancelBtn.addEventListener('click', () => { modal.hidden = true; });
        actions.appendChild(cancelBtn);

        if (canRefund) {
            const refBtn = document.createElement('button');
            refBtn.type = 'button';
            refBtn.className = 'nv-pbtn nv-pbtn--add';
            refBtn.disabled = !canManage;
            refBtn.style.cssText = 'height:34px;padding:0 16px;font-size:12.5px';
            refBtn.textContent = 'Initiate refund';
            refBtn.addEventListener('click', () => {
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
            });
            actions.appendChild(refBtn);
        }
        modal.hidden = false;
    }

    function render() {
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const stF = (statusEl ? statusEl.value : 'all').toLowerCase();
        const filtered = rows.filter((r) => {
            if (stF !== 'all' && String(r.status || '').toLowerCase() !== stF) return false;
            if (q && ![r.id, r.order_id, r.account, r.rail, r.reason, r.status].join(' ').toLowerCase().includes(q)) return false;
            return true;
        });

        if (countEl) countEl.textContent = filtered.length + ' of ' + rows.length + ' entries';
        body.innerHTML = '';
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="7" class="nv-adm-rf-empty">No refunds or reversals match this filter.</td></tr>';
            return;
        }
        filtered.forEach((r) => {
            const st = String(r.status || '').toLowerCase();
            const canRefund = st !== 'refunded' && st !== 'reversed';
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Txn / Order"><b class="nv-mono">' + esc(r.id) + '</b><div class="nv-adm-rf-sub nv-mono">' + esc(r.order_id) + '</div></td>' +
                '<td data-label="Account"><b>' + esc(r.account) + '</b></td>' +
                '<td data-label="Rail">' + esc(r.rail) + '</td>' +
                '<td class="is-right nv-mono" data-label="Amount"><b>' + esc(r.amount_fmt) + '</b></td>' +
                '<td data-label="Reason"><div class="nv-adm-rf-reason" title="' + esc(r.reason) + '">' + esc(r.reason) + '</div></td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn ' + (canRefund ? 'nv-pbtn--add' : 'nv-pbtn--ghost') + '" style="height:30px;padding:0 13px;font-size:12px">' + (canRefund ? 'Refund' : 'Inspect') + '</button></td>';
            tr.querySelector('button').addEventListener('click', () => openRefundModal(r));
            body.appendChild(tr);
        });
    }

    searchEl?.addEventListener('input', render);
    statusEl?.addEventListener('change', render);
    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('rf-m-close')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    render();
})();
</script>
