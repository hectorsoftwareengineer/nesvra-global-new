<?php

declare(strict_types=1);
/**
 * Admin Chargeback Disputes (app/admin/pages/disputes.php)
 * Dedicated single-function view for chargeback disputes, evidence deadlines,
 * and audited Submit evidence / Accept decisions via transactions.dispute_decide.
 */

$dpE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$dpProfile = nv_adm_get_profile();
$dpCan = !empty($dpProfile['permissions']['can_manage_finance']);
$dpAll = array_values(nv_adm_get_transactions());

$dpRows = array_values(array_filter($dpAll, static function (array $r): bool {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    $tp = strtolower(trim((string) ($r['type'] ?? '')));
    return $tp === 'dispute' || in_array($st, ['disputed', 'evidence submitted', 'dispute accepted'], true);
}));

$dpOpen = 0;
$dpAtRisk = 0.0;
$dpResolved = 0;
foreach ($dpRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    if ($st === 'disputed') {
        $dpOpen++;
        $dpAtRisk += (float) ($r['amount_usd'] ?? 0);
    } else {
        $dpResolved++;
    }
}

$dpPayload = [
    'canManage' => $dpCan,
    'roleLabel' => (string) ($dpProfile['role_label'] ?? 'Read only'),
    'rows'      => array_map(static fn(array $r): array => array_merge($r, [
        'amount_fmt' => nv_adm_fmt((float) ($r['amount_usd'] ?? 0)),
    ]), $dpRows),
];
$dpJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-dp { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-dp-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-dp-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-dp-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-dp-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-dp-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--dp-bg); color: var(--dp-fg);
}
.nv-adm-dp-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-dp-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-dp-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.dp-tone-violet  { --dp-bg: rgba(123, 92, 250, 0.13); --dp-fg: #6d4aff; }
.dp-tone-rose    { --dp-bg: rgba(225, 29, 72, 0.12);  --dp-fg: #be123c; }
.dp-tone-emerald { --dp-bg: rgba(10, 143, 94, 0.12);  --dp-fg: #0a8f5e; }
html[data-theme="dark"] .dp-tone-violet  { --dp-bg: rgba(167, 139, 250, 0.18);--dp-fg: #c4b5fd; }
html[data-theme="dark"] .dp-tone-rose    { --dp-bg: rgba(251, 113, 133, 0.18);--dp-fg: #fda4af; }
html[data-theme="dark"] .dp-tone-emerald { --dp-bg: rgba(52, 211, 153, 0.18); --dp-fg: #6ee7b7; }

.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { background: rgba(245, 189, 92, 0.12); color: #f5bd5c; border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-dp-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 14px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-dp-search {
    flex: 1 1 240px; max-width: 380px; height: 36px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-dp-search { background: var(--nv-card-2); }
.nv-adm-dp-count { font-size: 12px; font-weight: 600; color: var(--nv-muted); margin-left: auto; white-space: nowrap; }

.nv-adm-dp .nv-table th:first-child, .nv-adm-dp .nv-table td:first-child { padding-left: 20px; }
.nv-adm-dp .nv-table th:last-child, .nv-adm-dp .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-dp-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-dp-reason { max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12.5px; color: var(--nv-ink-2); }
.nv-adm-dp-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-dp-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-dp-dm[hidden] { display: none; }
.nv-adm-dp-dm-box {
    width: 100%; max-width: 540px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-dp-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dp-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-dp-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-dp-kvgrid { background: var(--nv-card-2); }
.nv-adm-dp-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-dp-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-dp-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-dp-alert {
    margin: 14px 0; padding: 12px 14px; border-radius: 12px; font-size: 12.5px; line-height: 1.48;
    border: 1px solid rgba(123, 92, 250, 0.36); background: rgba(123, 92, 250, 0.08); color: #5b21b6;
}
html[data-theme="dark"] .nv-adm-dp-alert {
    background: rgba(167, 139, 250, 0.13); color: #c4b5fd; border-color: rgba(167, 139, 250, 0.35);
}
@media (max-width: 900px) { .nv-adm-dp-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-dp-kgrid, .nv-adm-dp-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-dp">
    <?php if (!$dpCan): ?>
        <div class="nv-adm-rbac">Read-only view for <strong><?= $dpE($dpProfile['role_label'] ?? 'Read only') ?></strong>. Chargeback dispute decisions require Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-dp-kgrid" aria-label="Disputes KPIs">
        <article class="nv-adm-dp-kcard dp-tone-violet">
            <div class="nv-adm-dp-kcard__top">
                <span class="nv-adm-dp-kcard__lbl">Active disputes</span>
                <span class="nv-adm-dp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <b class="nv-adm-dp-kcard__val" id="dp-kpi-open"><?= $dpE(number_format($dpOpen)) ?></b>
            <span class="nv-adm-dp-kcard__sub">Awaiting evidence or acceptance</span>
        </article>
        <article class="nv-adm-dp-kcard dp-tone-rose">
            <div class="nv-adm-dp-kcard__top">
                <span class="nv-adm-dp-kcard__lbl">Amount at risk</span>
                <span class="nv-adm-dp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-dp-kcard__val" id="dp-kpi-risk"><?= $dpE(nv_adm_fmt($dpAtRisk)) ?></b>
            <span class="nv-adm-dp-kcard__sub">Total open chargeback exposure</span>
        </article>
        <article class="nv-adm-dp-kcard dp-tone-emerald">
            <div class="nv-adm-dp-kcard__top">
                <span class="nv-adm-dp-kcard__lbl">Actioned disputes</span>
                <span class="nv-adm-dp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-dp-kcard__val" id="dp-kpi-done"><?= $dpE(number_format($dpResolved)) ?></b>
            <span class="nv-adm-dp-kcard__sub">Evidence submitted or accepted</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Chargeback disputes</h2>
                <small>Track evidence deadlines and record decisions via transactions.dispute_decide with audit reason</small>
            </div>
        </div>
        <div class="nv-adm-dp-filters">
            <input type="search" id="dp-search" class="nv-adm-dp-search" placeholder="Search dispute ID, Order ID, account, or reason..." aria-label="Search disputes">
            <span class="nv-adm-dp-count" id="dp-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Dispute / Order ID</th>
                        <th>Account</th>
                        <th>Rail</th>
                        <th class="is-right">Amount</th>
                        <th>Evidence deadline</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="dp-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dp-dm" id="dp-modal" hidden role="dialog" aria-modal="true" aria-labelledby="dp-m-title">
    <div class="nv-adm-dp-dm-box">
        <div class="nv-adm-dp-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="dp-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Review dispute</h3>
                        <span id="dp-m-status" class="nv-pill"></span>
                    </div>
                    <p id="dp-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="dp-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-dp-kvgrid" id="dp-m-kv"></div>
            <div class="nv-adm-dp-alert" id="dp-m-alert"></div>
            <div id="dp-m-actions" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px solid var(--nv-line)"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($dpPayload, $dpJsonFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const canManage = Boolean(data.canManage);
    const body = document.getElementById('dp-body');
    const countEl = document.getElementById('dp-count');
    const searchEl = document.getElementById('dp-search');
    const modal = document.getElementById('dp-modal');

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
        if (s === 'evidence submitted') return 'is-good';
        if (s === 'dispute accepted') return 'is-warn';
        return 'is-bad';
    }
    function updateKpis() {
        let open = 0, done = 0, risk = 0;
        rows.forEach((r) => {
            if (String(r.status || '').toLowerCase() === 'disputed') {
                open++;
                risk += Number(r.amount_usd || 0);
            } else {
                done++;
            }
        });
        const oEl = document.getElementById('dp-kpi-open');
        const dEl = document.getElementById('dp-kpi-done');
        const rEl = document.getElementById('dp-kpi-risk');
        if (oEl) oEl.textContent = open.toLocaleString();
        if (dEl) dEl.textContent = done.toLocaleString();
        if (rEl) rEl.textContent = '$' + risk.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function triggerDecision(r, decision, nextStatus) {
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
    function openDisputeModal(r) {
        const isOpen = String(r.status || '').toLowerCase() === 'disputed';
        document.getElementById('dp-m-title').textContent = 'Review dispute ' + r.id;
        const stEl = document.getElementById('dp-m-status');
        stEl.className = 'nv-pill ' + statusCls(r.status);
        stEl.textContent = r.status;
        document.getElementById('dp-m-sub').textContent = 'Order ' + r.order_id + ' · ' + r.amount_fmt + ' · ' + fmtUtc(r.date_utc);

        document.getElementById('dp-m-kv').innerHTML =
            '<div class="nv-adm-dp-kv"><span>Account</span><strong>' + esc(r.account) + '</strong></div>' +
            '<div class="nv-adm-dp-kv"><span>Rail</span><strong>' + esc(r.rail) + '</strong></div>' +
            '<div class="nv-adm-dp-kv"><span>Amount</span><strong class="nv-mono">' + esc(r.amount_fmt) + '</strong></div>' +
            '<div class="nv-adm-dp-kv"><span>Evidence due</span><strong class="nv-mono">' + esc(r.dispute_due || 'TBD') + '</strong></div>' +
            '<div class="nv-adm-dp-kv" style="grid-column:1 / -1"><span>Chargeback reason</span><strong>' + esc(r.reason || '-') + '</strong></div>';

        document.getElementById('dp-m-alert').innerHTML =
            '<strong>Chargeback evidence due: ' + esc(r.dispute_due || 'TBD') + '.</strong> ' +
            (isOpen
                ? 'Choose whether to contest by submitting evidence or accept the chargeback.'
                : 'Current decision recorded as <strong>' + esc(r.status) + '</strong>.');

        const actions = document.getElementById('dp-m-actions');
        actions.innerHTML = '';
        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'nv-pbtn nv-pbtn--ghost';
        cancelBtn.style.cssText = 'height:34px;padding:0 14px;font-size:12.5px';
        cancelBtn.textContent = isOpen ? 'Cancel' : 'Done';
        cancelBtn.addEventListener('click', () => { modal.hidden = true; });
        actions.appendChild(cancelBtn);

        if (isOpen) {
            const accBtn = document.createElement('button');
            accBtn.type = 'button';
            accBtn.className = 'nv-pbtn nv-pbtn--ghost';
            accBtn.disabled = !canManage;
            accBtn.style.cssText = 'height:34px;padding:0 14px;font-size:12.5px';
            accBtn.textContent = 'Accept dispute';
            accBtn.addEventListener('click', () => triggerDecision(r, 'accept', 'Dispute accepted'));

            const subBtn = document.createElement('button');
            subBtn.type = 'button';
            subBtn.className = 'nv-pbtn nv-pbtn--add';
            subBtn.disabled = !canManage;
            subBtn.style.cssText = 'height:34px;padding:0 16px;font-size:12.5px';
            subBtn.textContent = 'Submit evidence';
            subBtn.addEventListener('click', () => triggerDecision(r, 'submit_evidence', 'Evidence submitted'));

            actions.appendChild(accBtn);
            actions.appendChild(subBtn);
        }
        modal.hidden = false;
    }

    function render() {
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const filtered = rows.filter((r) => !q || [r.id, r.order_id, r.account, r.rail, r.reason, r.status, r.dispute_due].join(' ').toLowerCase().includes(q));
        if (countEl) countEl.textContent = filtered.length + ' of ' + rows.length + ' disputes';
        body.innerHTML = '';
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-dp-empty">No chargeback disputes match your search.</td></tr>';
            return;
        }
        filtered.forEach((r) => {
            const isOpen = String(r.status || '').toLowerCase() === 'disputed';
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Dispute / Order"><b class="nv-mono">' + esc(r.id) + '</b><div class="nv-adm-dp-sub nv-mono">' + esc(r.order_id) + '</div></td>' +
                '<td data-label="Account"><b>' + esc(r.account) + '</b></td>' +
                '<td data-label="Rail">' + esc(r.rail) + '</td>' +
                '<td class="is-right nv-mono" data-label="Amount"><b>' + esc(r.amount_fmt) + '</b></td>' +
                '<td class="nv-mono" data-label="Evidence deadline" style="font-size:12px;font-weight:700">' + esc(r.dispute_due || 'TBD') + '</td>' +
                '<td data-label="Reason"><div class="nv-adm-dp-reason" title="' + esc(r.reason) + '">' + esc(r.reason) + '</div></td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn ' + (isOpen ? 'nv-pbtn--add' : 'nv-pbtn--ghost') + '" style="height:30px;padding:0 13px;font-size:12px">' + (isOpen ? 'Review' : 'Inspect') + '</button></td>';
            tr.querySelector('button').addEventListener('click', () => openDisputeModal(r));
            body.appendChild(tr);
        });
    }

    searchEl?.addEventListener('input', render);
    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('dp-m-close')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    render();
})();
</script>
