<?php

declare(strict_types=1);
/**
 * Admin Partner & Merchant Withdrawals (app/admin/pages/withdrawals.php)
 * Hydrated strictly via nv_adm_get_*() getters with 4-Eyes Finance Decision Modal.
 */
$wdE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$wdProfile = nv_adm_get_profile();
$wdCan     = !empty($wdProfile['permissions']['can_manage_finance']);
$wdRows    = array_values(array_filter(
    nv_adm_get_settlements(),
    static fn(array $r): bool => strtolower((string) ($r['category'] ?? '')) === 'withdrawal'
));

$wdPayload = [
    'canManage' => $wdCan,
    'rows'      => $wdRows,
];
$wdFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-wd { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-wd-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-wd-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-wd-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-wd-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-wd-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--wd-bg); color: var(--wd-fg);
}
.nv-adm-wd-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-wd-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-wd-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.wd-tone-amber   { --wd-bg: rgba(245, 158, 11, 0.14); --wd-fg: #b45309; }
.wd-tone-blue    { --wd-bg: rgba(43, 91, 255, 0.12);  --wd-fg: #2b5bff; }
.wd-tone-emerald { --wd-bg: rgba(10, 143, 94, 0.12);  --wd-fg: #0a8f5e; }
.wd-tone-violet  { --wd-bg: rgba(123, 92, 250, 0.13); --wd-fg: #6d4aff; }
html[data-theme="dark"] .wd-tone-amber   { --wd-bg: rgba(245, 189, 92, 0.18); --wd-fg: #f5bd5c; }
html[data-theme="dark"] .wd-tone-blue    { --wd-bg: rgba(96, 165, 250, 0.18); --wd-fg: #93c5fd; }
html[data-theme="dark"] .wd-tone-emerald { --wd-bg: rgba(52, 211, 153, 0.18); --wd-fg: #6ee7b7; }
html[data-theme="dark"] .wd-tone-violet  { --wd-bg: rgba(167, 139, 250, 0.18);--wd-fg: #c4b5fd; }

.nv-adm-wd-notice {
    padding: 11px 15px; border-radius: 13px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-wd-notice { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-wd-notice strong { color: var(--nv-ink); }

.nv-adm-wd .nv-table th:first-child, .nv-adm-wd .nv-table td:first-child { padding-left: 20px; }
.nv-adm-wd .nv-table th:last-child, .nv-adm-wd .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-wd-num { font-variant-numeric: tabular-nums; }
.nv-adm-wd button[disabled] { opacity: 0.48; cursor: not-allowed; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 520px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-wd-kv {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    padding: 13px 14px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    margin: 14px 0; font-size: 12.5px;
}
html[data-theme="dark"] .nv-adm-wd-kv { background: var(--nv-card-2); }
.nv-adm-wd-kv small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-adm-wd-kv b { color: var(--nv-ink); }
.nv-adm-wd-reject { border-color: rgba(225, 29, 72, 0.38) !important; color: #be123c !important; }
html[data-theme="dark"] .nv-adm-wd-reject { color: #fda4af !important; border-color: rgba(251, 113, 133, 0.4) !important; }

@media (max-width: 1180px) { .nv-adm-wd-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-wd-kgrid, .nv-adm-wd-kv { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-wd">
    <?php if (!$wdCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only queue for <strong><?= $wdE($wdProfile['role_label'] ?? 'Read only') ?></strong>. Approving, holding, or rejecting partner and merchant withdrawals requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-wd-kgrid" aria-label="Withdrawals queue KPIs">
        <article class="nv-adm-wd-kcard wd-tone-amber">
            <div class="nv-adm-wd-kcard__top">
                <span class="nv-adm-wd-kcard__lbl">Awaiting 4-eyes approval</span>
                <span class="nv-adm-wd-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-wd-kcard__val" id="wd-kpi-await">0</b>
            <span class="nv-adm-wd-kcard__sub">Maker-checker sign-off required</span>
        </article>
        <article class="nv-adm-wd-kcard wd-tone-blue">
            <div class="nv-adm-wd-kcard__top">
                <span class="nv-adm-wd-kcard__lbl">Under review</span>
                <span class="nv-adm-wd-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
            </div>
            <b class="nv-adm-wd-kcard__val" id="wd-kpi-review">0</b>
            <span class="nv-adm-wd-kcard__sub">Active compliance &amp; bank checks</span>
        </article>
        <article class="nv-adm-wd-kcard wd-tone-emerald">
            <div class="nv-adm-wd-kcard__top">
                <span class="nv-adm-wd-kcard__lbl">Approved / settled</span>
                <span class="nv-adm-wd-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-wd-kcard__val" id="wd-kpi-approved">0</b>
            <span class="nv-adm-wd-kcard__sub">Cleared for bank execution</span>
        </article>
        <article class="nv-adm-wd-kcard wd-tone-violet">
            <div class="nv-adm-wd-kcard__top">
                <span class="nv-adm-wd-kcard__lbl">Total withdrawal value</span>
                <span class="nv-adm-wd-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-wd-kcard__val" id="wd-kpi-total">$0.00</b>
            <span class="nv-adm-wd-kcard__sub">Partner &amp; merchant outflows</span>
        </article>
    </section>

    <div class="nv-adm-wd-notice" role="note">
        <strong>Maker-Checker / 4-Eyes Enforcement:</strong> Every partner and merchant withdrawal requires dual sign-off with a mandatory audit reason. Original makers cannot self-approve their own withdrawal requests.
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Partner &amp; merchant withdrawals</h2>
                <small>Category: withdrawal, governed by 4-eyes approval</small>
            </div>
            <span class="nv-pill is-info"><?= count($wdRows) ?> items</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID / Type</th>
                        <th>Entity</th>
                        <th>Category</th>
                        <th>Bank ref</th>
                        <th class="is-right">Amount</th>
                        <th>Maker / Created</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="wd-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="wd-modal" hidden role="dialog" aria-modal="true" aria-labelledby="wd-m-title">
    <div class="nv-adm-dm-box">
        <div class="nv-adm-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="wd-m-title" style="margin:0;font-size:17px">4-Eyes Withdrawal Decision</h3>
                    <p id="wd-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="wd-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>

            <div class="nv-adm-wd-kv" id="wd-m-kv"></div>

            <div class="nv-adm-wd-notice" style="margin-bottom:16px">
                <strong>Maker-Checker Notice:</strong> Selecting Approve, Hold, or Reject triggers a mandatory audit reason modal and logs your checker decision to the immutable audit trail.
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap">
                <button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-wd-reject" data-wd-dec="Rejected" style="height:35px;padding:0 14px"<?= !$wdCan ? ' disabled' : '' ?>>Reject</button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-wd-dec="On hold" style="height:35px;padding:0 14px"<?= !$wdCan ? ' disabled' : '' ?>>Hold</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-wd-dec="Approved" style="height:35px;padding:0 16px"<?= !$wdCan ? ' disabled' : '' ?>>Approve</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($wdPayload, $wdFlags) ?>;
    let currentRow = null;
    const body = document.getElementById('wd-body');
    const modal = document.getElementById('wd-modal');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        return '$' + Math.abs(Number(n || 0)).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function fmtTime(iso) {
        return String(iso || '').replace('T', ' ').replace('Z', ' UTC');
    }
    function statusTone(st) {
        const s = String(st || '').toLowerCase();
        if (s.includes('approved') || s.includes('settled')) return 'is-good';
        if (s.includes('reject')) return 'is-bad';
        if (s.includes('hold') || s.includes('awaiting') || s.includes('review')) return 'is-warn';
        return 'is-info';
    }
    function updateKpis() {
        let awaiting = 0, reviewing = 0, approved = 0, total = 0;
        (data.rows || []).forEach((r) => {
            total += Number(r.amount_usd || 0);
            const s = String(r.status || '').toLowerCase();
            if (s.includes('awaiting')) awaiting += 1;
            else if (s.includes('review') || s.includes('hold')) reviewing += 1;
            else if (s.includes('approved') || s.includes('settled')) approved += 1;
        });
        document.getElementById('wd-kpi-await').textContent = String(awaiting);
        document.getElementById('wd-kpi-review').textContent = String(reviewing);
        document.getElementById('wd-kpi-approved').textContent = String(approved);
        document.getElementById('wd-kpi-total').textContent = fmtUsd(total);
    }
    function openDecisionModal(r) {
        currentRow = r;
        document.getElementById('wd-m-title').textContent = r.id + ': 4-Eyes Withdrawal Decision';
        document.getElementById('wd-m-sub').textContent = r.type + ' for ' + r.entity;
        document.getElementById('wd-m-kv').innerHTML =
            '<div><small>Currency &amp; amount</small><b>' + esc(r.currency) + ' ' + esc(fmtUsd(r.amount_usd)) + '</b></div>' +
            '<div><small>Bank / rail reference</small><b class="nv-mono">' + esc(r.bank_ref) + '</b></div>' +
            '<div><small>Submitted by (Maker)</small><b>' + esc(r.maker) + '</b></div>' +
            '<div><small>Created at</small><b class="nv-mono" style="font-size:11.5px">' + esc(fmtTime(r.created_at)) + '</b></div>' +
            '<div><small>Category</small><span class="nv-pill is-info">' + esc(r.category) + '</span></div>' +
            '<div><small>Current status</small><span class="nv-pill ' + statusTone(r.status) + '">' + esc(r.status) + '</span></div>';
        modal.hidden = false;
    }
    function render() {
        if (!body) return;
        body.innerHTML = '';
        const list = data.rows || [];
        if (!list.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="8" style="text-align:center;color:var(--nv-muted);padding:24px">No withdrawal records in queue.</td>';
            body.appendChild(tr);
            return;
        }
        list.forEach((r) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(r.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(r.type) + '</div></td>' +
                '<td><b>' + esc(r.entity) + '</b></td>' +
                '<td><span class="nv-pill is-info">' + esc(r.category) + '</span></td>' +
                '<td><span class="nv-mono" style="font-size:12px">' + esc(r.bank_ref) + '</span></td>' +
                '<td class="is-right nv-adm-wd-num"><b>' + esc(fmtUsd(r.amount_usd)) + '</b><div style="font-size:11px;color:var(--nv-muted)">' + esc(r.currency) + '</div></td>' +
                '<td><div>' + esc(r.maker) + '</div><div style="font-size:11px;color:var(--nv-muted)">' + esc(fmtTime(r.created_at)) + '</div></td>' +
                '<td><span class="nv-pill ' + statusTone(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 13px;font-size:12px">Review</button></td>';
            tr.querySelector('button').addEventListener('click', () => openDecisionModal(r));
            body.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-wd-dec]').forEach((b) => {
        b.addEventListener('click', () => {
            if (!currentRow || !data.canManage) return;
            const nextStatus = b.getAttribute('data-wd-dec') || 'Approved';
            const row = currentRow;
            modal.hidden = true;
            window.nvAdminUi.openAuditReasonModal({
                title: nextStatus + ' ' + row.id + ' (' + fmtUsd(row.amount_usd) + ')',
                desc: '4-eyes withdrawal decision for ' + row.entity + ' (ref ' + row.bank_ref + ', maker ' + row.maker + ').',
                confirmLabel: 'Confirm ' + nextStatus,
                onConfirm: async (reason) => {
                    const res = await window.nvAdminApi.dispatch('settlements.decide', {
                        id: row.id,
                        status: nextStatus,
                        decision: nextStatus,
                        reason,
                        amount_usd: row.amount_usd,
                        bank_ref: row.bank_ref,
                        maker: row.maker,
                    });
                    if (!res || !res.ok) {
                        window.nvAdminUi.toast((res && res.error) || 'Failed to save decision.');
                        return false;
                    }
                    row.status = nextStatus;
                    updateKpis();
                    render();
                    window.nvAdminUi.toast(row.id + ' marked ' + nextStatus + '.');
                    return true;
                },
            });
        });
    });

    document.getElementById('wd-m-close')?.addEventListener('click', () => { modal.hidden = true; });
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) modal.hidden = true; });

    updateKpis();
    render();
})();
</script>
