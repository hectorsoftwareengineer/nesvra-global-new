<?php

declare(strict_types=1);
/**
 * Admin Statement Reconciliation (app/admin/pages/reconciliation.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$rcE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rcProfile = nv_adm_get_profile();
$rcCan     = !empty($rcProfile['permissions']['can_manage_finance']);
$rcData    = nv_adm_get_reconciliation();
$rcItems   = is_array($rcData['items'] ?? null) ? array_values($rcData['items']) : [];

$rcPayload = [
    'canManage' => $rcCan,
    'items'     => $rcItems,
];
$rcFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rec { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-rec-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rec-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-rec-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rec-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rec-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rc-bg); color: var(--rc-fg);
}
.nv-adm-rec-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-rec-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-rec-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.rc-tone-rose    { --rc-bg: rgba(225, 29, 72, 0.12);  --rc-fg: #be123c; }
.rc-tone-amber   { --rc-bg: rgba(245, 158, 11, 0.14); --rc-fg: #b45309; }
.rc-tone-emerald { --rc-bg: rgba(10, 143, 94, 0.12);  --rc-fg: #0a8f5e; }
.rc-tone-blue    { --rc-bg: rgba(43, 91, 255, 0.12);  --rc-fg: #2b5bff; }
html[data-theme="dark"] .rc-tone-rose    { --rc-bg: rgba(251, 113, 133, 0.18); --rc-fg: #fda4af; }
html[data-theme="dark"] .rc-tone-amber   { --rc-bg: rgba(245, 189, 92, 0.18);  --rc-fg: #f5bd5c; }
html[data-theme="dark"] .rc-tone-emerald { --rc-bg: rgba(52, 211, 153, 0.18);  --rc-fg: #6ee7b7; }
html[data-theme="dark"] .rc-tone-blue    { --rc-bg: rgba(96, 165, 250, 0.18);  --rc-fg: #93c5fd; }

.nv-adm-rec .nv-table th:first-child, .nv-adm-rec .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rec .nv-table th:last-child, .nv-adm-rec .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rec-num { font-variant-numeric: tabular-nums; }
.nv-adm-rec button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rec-varneg { color: var(--nv-bad, #d92d20); font-weight: 700; }
.nv-adm-rec-varpos { color: var(--nv-warn, #b45309); font-weight: 700; }
.nv-adm-rec-varok  { color: var(--nv-good, #0a8f5e); font-weight: 700; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 490px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rec-in, .nv-adm-rec-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px;
}
html[data-theme="dark"] .nv-adm-rec-in, html[data-theme="dark"] .nv-adm-rec-sel { background: var(--nv-card-2); }
.nv-adm-rec-kv {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;
    padding: 12px 13px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    margin: 12px 0; font-size: 12px;
}
html[data-theme="dark"] .nv-adm-rec-kv { background: var(--nv-card-2); }
.nv-adm-rec-kv small { display: block; color: var(--nv-muted); margin-bottom: 2px; font-size: 11px; }
.nv-adm-rec-kv b { color: var(--nv-ink); font-variant-numeric: tabular-nums; font-size: 13.5px; }

@media (max-width: 1180px) { .nv-adm-rec-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-rec-kgrid, .nv-adm-rec-kv { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-rec">
    <?php if (!$rcCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only reconciliation view for <strong><?= $rcE($rcProfile['role_label'] ?? 'Read only') ?></strong>. Resolving statement variances requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-rec-kgrid" aria-label="Reconciliation KPIs">
        <article class="nv-adm-rec-kcard rc-tone-rose">
            <div class="nv-adm-rec-kcard__top">
                <span class="nv-adm-rec-kcard__lbl">Unmatched items</span>
                <span class="nv-adm-rec-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            </div>
            <b class="nv-adm-rec-kcard__val" id="rc-kpi-unm">0</b>
            <span class="nv-adm-rec-kcard__sub">Open statement exceptions</span>
        </article>
        <article class="nv-adm-rec-kcard rc-tone-amber">
            <div class="nv-adm-rec-kcard__top">
                <span class="nv-adm-rec-kcard__lbl">Total variance USD</span>
                <span class="nv-adm-rec-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-rec-kcard__val" id="rc-kpi-var">$0.00</b>
            <span class="nv-adm-rec-kcard__sub">Net expected vs actual delta</span>
        </article>
        <article class="nv-adm-rec-kcard rc-tone-emerald">
            <div class="nv-adm-rec-kcard__top">
                <span class="nv-adm-rec-kcard__lbl">Reconciled rate</span>
                <span class="nv-adm-rec-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-rec-kcard__val" id="rc-kpi-rate">0.0%</b>
            <span class="nv-adm-rec-kcard__sub">Matched or cleared statements</span>
        </article>
        <article class="nv-adm-rec-kcard rc-tone-blue">
            <div class="nv-adm-rec-kcard__top">
                <span class="nv-adm-rec-kcard__lbl">Statements tracked</span>
                <span class="nv-adm-rec-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-rec-kcard__val" id="rc-kpi-total"><?= count($rcItems) ?></b>
            <span class="nv-adm-rec-kcard__sub">Gateway &amp; provider feeds</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Gateway &amp; provider statement reconciliation</h2>
                <small>Compare internal expected ledger totals against settled external statements</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID / Date</th>
                        <th>Source / Reference</th>
                        <th class="is-right">Expected USD</th>
                        <th class="is-right">Actual USD</th>
                        <th class="is-right">Variance USD</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="rc-sbody"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="rc-res-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rc-rm-title">
    <div class="nv-adm-dm-box">
        <div class="nv-adm-dm-in">
            <div style="display:flex;justify-content:space-between;gap:12px">
                <div>
                    <h3 id="rc-rm-title" style="margin:0;font-size:17px">Resolve statement variance</h3>
                    <p id="rc-rm-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rc-rm-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-rec-kv" id="rc-rm-kv"></div>
            <form id="rc-res-form" style="display:flex;flex-direction:column;gap:12px">
                <div>
                    <label for="rc-rm-action" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Resolution action</label>
                    <select id="rc-rm-action" name="resolution" class="nv-adm-rec-sel">
                        <option value="Match to Order">Match to Order</option>
                        <option value="Write-off to Suspense">Write-off to Suspense</option>
                        <option value="Escalate">Escalate</option>
                    </select>
                </div>
                <div id="rc-rm-ref-wrap">
                    <label for="rc-rm-ref" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Matching order / journal ref (optional)</label>
                    <input id="rc-rm-ref" name="order_ref" type="text" class="nv-adm-rec-in" placeholder="e.g. ORD-010294 or JRN-4410">
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rc-rm-cancel" style="height:35px;padding:0 14px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$rcCan ? ' disabled' : '' ?>>Continue to audit log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($rcPayload, $rcFlags) ?>;
    let curItem = null;

    const sBody = document.getElementById('rc-sbody');
    const resModal = document.getElementById('rc-res-modal');
    const resAction = document.getElementById('rc-rm-action');
    const resRefWrap = document.getElementById('rc-rm-ref-wrap');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        const num = Number(n || 0);
        const neg = num < 0 ? '-' : '';
        return neg + '$' + Math.abs(num).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function isCleared(st) {
        const s = String(st || '').toLowerCase();
        return s === 'reconciled' || s === 'matched' || s === 'written off';
    }
    function statusTone(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'reconciled' || s === 'matched') return 'is-good';
        if (s === 'unmatched') return 'is-bad';
        if (s === 'written off') return 'is-info';
        return 'is-warn';
    }
    function updateKpis() {
        const items = data.items || [];
        let unmatched = 0, cleared = 0, variance = 0;
        items.forEach((it) => {
            if (isCleared(it.status)) {
                cleared += 1;
            } else {
                unmatched += 1;
                variance += Number(it.variance_usd || 0);
            }
        });
        const rate = items.length ? (cleared / items.length) * 100 : 100;
        document.getElementById('rc-kpi-unm').textContent = String(unmatched);
        document.getElementById('rc-kpi-var').textContent = fmtUsd(variance);
        document.getElementById('rc-kpi-rate').textContent = rate.toFixed(1) + '%';
        document.getElementById('rc-kpi-total').textContent = String(items.length);
    }
    function renderStatements() {
        if (!sBody) return;
        sBody.innerHTML = '';
        const list = data.items || [];
        if (!list.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="7" style="text-align:center;color:var(--nv-muted);padding:24px">No statement variance items found.</td>';
            sBody.appendChild(tr);
            return;
        }
        list.forEach((it) => {
            const v = Number(it.variance_usd || 0);
            const vCls = Math.abs(v) < 0.005 ? 'nv-adm-rec-varok' : (v < 0 ? 'nv-adm-rec-varneg' : 'nv-adm-rec-varpos');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(it.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(it.date) + '</div></td>' +
                '<td><b>' + esc(it.source) + '</b><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(it.ref) + '</div></td>' +
                '<td class="is-right nv-adm-rec-num">' + esc(fmtUsd(it.expected_usd)) + '</td>' +
                '<td class="is-right nv-adm-rec-num">' + esc(fmtUsd(it.actual_usd)) + '</td>' +
                '<td class="is-right nv-adm-rec-num ' + vCls + '">' + esc(fmtUsd(v)) + '</td>' +
                '<td><span class="nv-pill ' + statusTone(it.status) + '">' + esc(it.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px"' + (!data.canManage ? ' disabled' : '') + '>Resolve</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                if (!data.canManage) return;
                curItem = it;
                document.getElementById('rc-rm-title').textContent = 'Resolve ' + it.id;
                document.getElementById('rc-rm-sub').textContent = it.source + ' ref ' + it.ref + ' (' + it.date + ')';
                document.getElementById('rc-rm-kv').innerHTML =
                    '<div><small>Expected</small><b>' + esc(fmtUsd(it.expected_usd)) + '</b></div>' +
                    '<div><small>Actual</small><b>' + esc(fmtUsd(it.actual_usd)) + '</b></div>' +
                    '<div><small>Variance</small><b>' + esc(fmtUsd(it.variance_usd)) + '</b></div>';
                document.getElementById('rc-rm-ref').value = '';
                resAction.value = 'Match to Order';
                resRefWrap.hidden = false;
                resModal.hidden = false;
            });
            sBody.appendChild(tr);
        });
    }

    resAction?.addEventListener('change', () => {
        resRefWrap.hidden = resAction.value !== 'Match to Order';
    });

    document.getElementById('rc-res-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!curItem || !data.canManage) return;
        const item = curItem;
        const resolution = resAction.value;
        const order_ref = document.getElementById('rc-rm-ref').value.trim();
        resModal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: resolution + ': ' + item.id,
            desc: item.source + ' ref ' + item.ref + ' (variance ' + fmtUsd(item.variance_usd) + '). Logged to audit trail.',
            confirmLabel: 'Confirm resolution',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('recon.resolve', {
                    id: item.id,
                    resolution,
                    order_ref,
                    variance_usd: item.variance_usd,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to resolve item.');
                    return false;
                }
                if (resolution === 'Match to Order') {
                    item.status = 'Matched';
                    item.variance_usd = 0;
                } else if (resolution === 'Write-off to Suspense') {
                    item.status = 'Written off';
                    item.variance_usd = 0;
                } else {
                    item.status = 'Escalated';
                }
                updateKpis();
                renderStatements();
                window.nvAdminUi.toast(item.id + ' resolved: ' + resolution + '.');
                return true;
            },
        });
    });

    ['rc-rm-close', 'rc-rm-cancel'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', () => { resModal.hidden = true; });
    });
    resModal?.addEventListener('click', (e) => { if (e.target === resModal) resModal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && resModal && !resModal.hidden) resModal.hidden = true;
    });

    updateKpis();
    renderStatements();
})();
</script>
