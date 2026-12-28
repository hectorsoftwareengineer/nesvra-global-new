<?php

declare(strict_types=1);
/**
 * Admin Fulfilment Suppliers (app/admin/pages/providers.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$pvE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pvProfile   = nv_adm_get_profile();
$pvCan       = !empty($pvProfile['permissions']['can_manage_providers']);
$pvData      = nv_adm_get_providers();
$pvSuppliers = is_array($pvData['suppliers'] ?? null) ? array_values(array_map(static function (array $sup): array {
    $sup['balance_fmt'] = nv_adm_fmt((float) ($sup['balance_usd'] ?? 0), 'USD');
    return $sup;
}, $pvData['suppliers'])) : [];

$pvSupActive   = 0;
$pvSupHealthy  = 0;
$pvSupDegraded = 0;
$pvSupDrained  = 0;
$pvSupSumPct   = 0.0;
$pvSupSumUsd   = 0.0;
foreach ($pvSuppliers as $sup) {
    $st = strtolower(trim((string) ($sup['status'] ?? '')));
    if (!in_array($st, ['paused', 'drain'], true)) {
        $pvSupActive++;
    }
    if ($st === 'healthy') {
        $pvSupHealthy++;
    } elseif ($st === 'degraded') {
        $pvSupDegraded++;
    } elseif (in_array($st, ['drain', 'paused'], true)) {
        $pvSupDrained++;
    }
    $pvSupSumPct += (float) ($sup['success'] ?? 0);
    $pvSupSumUsd += (float) ($sup['balance_usd'] ?? 0);
}
$pvAvgSuccess = count($pvSuppliers) > 0 ? $pvSupSumPct / count($pvSuppliers) : 0.0;

$pvPayload = [
    'canManage' => $pvCan,
    'suppliers' => $pvSuppliers,
];
$pvFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-prv { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-prv-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-prv-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-prv-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-prv-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-prv-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--pv-bg); color: var(--pv-fg);
}
.nv-adm-prv-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-prv-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-prv-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.pv-tone-blue    { --pv-bg: rgba(43, 91, 255, 0.12);  --pv-fg: #2b5bff; }
.pv-tone-emerald { --pv-bg: rgba(10, 143, 94, 0.12);  --pv-fg: #0a8f5e; }
.pv-tone-amber   { --pv-bg: rgba(245, 158, 11, 0.14); --pv-fg: #b45309; }
.pv-tone-violet  { --pv-bg: rgba(123, 92, 250, 0.13); --pv-fg: #6d4aff; }
html[data-theme="dark"] .pv-tone-blue    { --pv-bg: rgba(96, 165, 250, 0.18);  --pv-fg: #93c5fd; }
html[data-theme="dark"] .pv-tone-emerald { --pv-bg: rgba(52, 211, 153, 0.18);  --pv-fg: #6ee7b7; }
html[data-theme="dark"] .pv-tone-amber   { --pv-bg: rgba(245, 189, 92, 0.18);  --pv-fg: #f5bd5c; }
html[data-theme="dark"] .pv-tone-violet  { --pv-bg: rgba(167, 139, 250, 0.18); --pv-fg: #c4b5fd; }

.nv-adm-prv .nv-table th:first-child, .nv-adm-prv .nv-table td:first-child { padding-left: 20px; }
.nv-adm-prv .nv-table th:last-child, .nv-adm-prv .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-prv-num { font-variant-numeric: tabular-nums; }
.nv-adm-prv-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-prv-rowbtn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-adm-prv button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-prv-lat.is-slow { color: var(--nv-warn, #b45309); font-weight: 600; }
.nv-adm-prv-lat.is-bad  { color: var(--nv-bad, #d92d20); font-weight: 700; }
html[data-theme="dark"] .nv-adm-prv-lat.is-slow { color: #f5bd5c; }
html[data-theme="dark"] .nv-adm-prv-lat.is-bad  { color: #fda4af; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-prv-sel, .nv-adm-prv-ta {
    width: 100%; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
.nv-adm-prv-sel { height: 38px; }
.nv-adm-prv-ta { min-height: 76px; padding: 9px 11px; resize: vertical; }
html[data-theme="dark"] .nv-adm-prv-sel,
html[data-theme="dark"] .nv-adm-prv-ta { background: var(--nv-card-2); }
.nv-adm-prv-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-prv-kv {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;
    padding: 12px 13px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    font-size: 12px;
}
html[data-theme="dark"] .nv-adm-prv-kv { background: var(--nv-card-2); }
.nv-adm-prv-kv small { display: block; color: var(--nv-muted); margin-bottom: 2px; font-size: 11px; }
.nv-adm-prv-kv b { color: var(--nv-ink); font-variant-numeric: tabular-nums; font-size: 13.5px; }
.nv-adm-prv-links { display: flex; flex-wrap: wrap; gap: 8px; }
.nv-adm-prv-link {
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 11px; border-radius: 10px;
    border: 1px solid var(--nv-line); background: var(--nv-surface); color: var(--nv-ink);
    font-size: 12px; font-weight: 600; text-decoration: none;
}
.nv-adm-prv-link:hover { border-color: var(--nv-line-2); }
html[data-theme="dark"] .nv-adm-prv-link { background: var(--nv-card-2); }

@media (max-width: 1180px) { .nv-adm-prv-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-prv-kgrid, .nv-adm-prv-kv { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-prv">
    <?php if (!$pvCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only fulfilment suppliers view for <strong><?= $pvE($pvProfile['role_label'] ?? 'Read only') ?></strong>. Changing supplier operational state requires Provider Operations or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-prv-kgrid" aria-label="Supplier KPIs">
        <article class="nv-adm-prv-kcard pv-tone-blue">
            <div class="nv-adm-prv-kcard__top">
                <span class="nv-adm-prv-kcard__lbl">Active Suppliers</span>
                <span class="nv-adm-prv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/><line x1="6" y1="7" x2="6.01" y2="7"/><line x1="6" y1="17" x2="6.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-prv-kcard__val" id="pv-kpi-sup"><?= $pvE($pvSupActive . ' / ' . count($pvSuppliers)) ?></b>
            <span class="nv-adm-prv-kcard__sub" id="pv-kpi-sup-sub"><?= $pvE((string) $pvSupHealthy) ?> Healthy &middot; <?= $pvE((string) $pvSupDegraded) ?> Degraded</span>
        </article>
        <article class="nv-adm-prv-kcard pv-tone-emerald">
            <div class="nv-adm-prv-kcard__top">
                <span class="nv-adm-prv-kcard__lbl">Avg Success Rate %</span>
                <span class="nv-adm-prv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
            </div>
            <b class="nv-adm-prv-kcard__val" id="pv-kpi-rate"><?= $pvE(number_format($pvAvgSuccess, 1) . '%') ?></b>
            <span class="nv-adm-prv-kcard__sub">Across <?= count($pvSuppliers) ?> fulfilment suppliers</span>
        </article>
        <article class="nv-adm-prv-kcard pv-tone-amber">
            <div class="nv-adm-prv-kcard__top">
                <span class="nv-adm-prv-kcard__lbl">Drained / Paused</span>
                <span class="nv-adm-prv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="10" y1="15" x2="10" y2="9"/><line x1="14" y1="15" x2="14" y2="9"/></svg></span>
            </div>
            <b class="nv-adm-prv-kcard__val" id="pv-kpi-drain"><?= $pvE((string) $pvSupDrained) ?></b>
            <span class="nv-adm-prv-kcard__sub">Excluded from new traffic</span>
        </article>
        <article class="nv-adm-prv-kcard pv-tone-violet">
            <div class="nv-adm-prv-kcard__top">
                <span class="nv-adm-prv-kcard__lbl">Total Prepayment Float</span>
                <span class="nv-adm-prv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-prv-kcard__val" id="pv-kpi-float"><?= $pvE(nv_adm_fmt($pvSupSumUsd, 'USD')) ?></b>
            <span class="nv-adm-prv-kcard__sub">Combined USD upstream balances</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Fulfilment suppliers</h2>
                <small>Live success rates, p95 latency, prepayment float, and routing status across upstream APIs</small>
            </div>
            <span class="nv-pill is-info"><?= count($pvSuppliers) ?> suppliers</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Category</th>
                        <th>Success %</th>
                        <th class="is-right">p95 latency</th>
                        <th class="is-right">Prepayment balance</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="pv-sup-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Supplier Manage / Drain Modal -->
<div class="nv-adm-dm" id="pv-sup-modal" hidden role="dialog" aria-modal="true" aria-labelledby="pv-sm-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="pv-sm-title" style="margin:0;font-size:17px">Manage supplier</h3>
                <p id="pv-sm-cat" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-pv-close="pv-sup-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="pv-sup-form" style="display:flex;flex-direction:column;gap:13px;margin-top:14px">
            <div class="nv-adm-prv-kv">
                <div><small>Success rate</small><b id="pv-sm-succ">0%</b></div>
                <div><small>p95 latency</small><b id="pv-sm-lat">0 ms</b></div>
                <div><small>Prepayment USD</small><b id="pv-sm-bal">$0.00</b></div>
            </div>
            <div>
                <label for="pv-sm-status" class="nv-adm-prv-lbl">Supplier operational state</label>
                <select id="pv-sm-status" name="status" class="nv-adm-prv-sel">
                    <option value="Healthy">Healthy (full traffic)</option>
                    <option value="Degraded">Degraded (monitor &amp; shed spikes)</option>
                    <option value="Drain">Drain (finish in-flight only)</option>
                    <option value="Paused">Paused (block new traffic)</option>
                </select>
            </div>
            <div>
                <label for="pv-sm-note" class="nv-adm-prv-lbl">Operational note (optional)</label>
                <textarea id="pv-sm-note" name="note" class="nv-adm-prv-ta" placeholder="e.g. Switching MTN NG volume to DT One until p95 recovers below 900ms."></textarea>
            </div>
            <div class="nv-adm-prv-links">
                <a href="./?page=routing" class="nv-adm-prv-link">Edit failover routes &rarr;</a>
                <a href="./?page=treasury" class="nv-adm-prv-link">Top up treasury float &rarr;</a>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-pv-close="pv-sup-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$pvCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const state = <?= json_encode($pvPayload, $pvFlags) ?>;
    const supBody = document.getElementById('pv-sup-body');
    const supModal = document.getElementById('pv-sup-modal');
    let activeSupIdx = -1;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function fmtUsd(val) {
        const n = Number(val || 0);
        return (n < 0 ? '-' : '') + '$' + Math.abs(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function supStatusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'healthy' || s === 'active') return 'is-good';
        if (s === 'degraded' || s === 'standby') return 'is-warn';
        if (s === 'drain' || s === 'candidate') return 'is-info';
        return 'is-bad';
    }
    function succClass(pct) {
        const n = Number(pct || 0);
        if (n >= 99) return 'is-good';
        if (n >= 97) return 'is-warn';
        return 'is-bad';
    }
    function closeModal(el) { if (el) el.hidden = true; }

    function updateKpis() {
        const sups = state.suppliers || [];
        const activeSups = sups.filter((s) => !['paused', 'drain'].includes(String(s.status || '').toLowerCase())).length;
        const healthySups = sups.filter((s) => String(s.status || '').toLowerCase() === 'healthy').length;
        const degradedSups = sups.filter((s) => String(s.status || '').toLowerCase() === 'degraded').length;
        const drainedSups = sups.filter((s) => ['paused', 'drain'].includes(String(s.status || '').toLowerCase())).length;
        const avgSucc = sups.length ? (sups.reduce((a, s) => a + Number(s.success || 0), 0) / sups.length) : 0;
        const sumFloat = sups.reduce((a, s) => a + Number(s.balance_usd || 0), 0);

        const elSup = document.getElementById('pv-kpi-sup');
        const elSupSub = document.getElementById('pv-kpi-sup-sub');
        const elRate = document.getElementById('pv-kpi-rate');
        const elDrain = document.getElementById('pv-kpi-drain');
        const elFloat = document.getElementById('pv-kpi-float');

        if (elSup) elSup.textContent = activeSups + ' / ' + sups.length;
        if (elSupSub) elSupSub.textContent = healthySups + ' Healthy \u00B7 ' + degradedSups + ' Degraded';
        if (elRate) elRate.textContent = avgSucc.toFixed(1) + '%';
        if (elDrain) elDrain.textContent = String(drainedSups);
        if (elFloat) elFloat.textContent = fmtUsd(sumFloat);
    }

    function renderSuppliers() {
        supBody.innerHTML = '';
        state.suppliers.forEach((s, idx) => {
            const p95 = Number(s.p95 || 0);
            const latCls = p95 >= 1500 ? ' is-bad' : (p95 >= 1000 ? ' is-slow' : '');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b>' + esc(s.name) + '</b>' + (s.last_note ? '<div class="nv-adm-prv-sub">' + esc(s.last_note) + '</div>' : '') + '</td>' +
                '<td>' + esc(s.cat) + '</td>' +
                '<td><span class="nv-pill ' + succClass(s.success) + '">' + Number(s.success || 0).toFixed(1) + '%</span></td>' +
                '<td class="is-right nv-adm-prv-num"><span class="nv-adm-prv-lat' + latCls + '">' + p95.toLocaleString('en-US') + ' ms</span></td>' +
                '<td class="is-right nv-adm-prv-num">' + esc(s.balance_fmt || fmtUsd(s.balance_usd)) + '</td>' +
                '<td><span class="nv-pill ' + supStatusClass(s.status) + '">' + esc(s.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-prv-rowbtn"' + (!state.canManage ? ' disabled' : '') + '>Manage</button></td>';
            tr.querySelector('button').addEventListener('click', () => openSupplierModal(idx));
            supBody.appendChild(tr);
        });
    }

    function openSupplierModal(idx) {
        const s = state.suppliers[idx];
        if (!s) return;
        activeSupIdx = idx;
        document.getElementById('pv-sm-title').textContent = 'Manage ' + s.name;
        document.getElementById('pv-sm-cat').textContent = s.cat;
        document.getElementById('pv-sm-succ').textContent = Number(s.success || 0).toFixed(1) + '%';
        document.getElementById('pv-sm-lat').textContent = Number(s.p95 || 0).toLocaleString('en-US') + ' ms';
        document.getElementById('pv-sm-bal').textContent = fmtUsd(s.balance_usd);
        document.getElementById('pv-sm-status').value = s.status || 'Healthy';
        document.getElementById('pv-sm-note').value = s.last_note || '';
        supModal.hidden = false;
    }

    document.querySelectorAll('[data-pv-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(document.getElementById(btn.getAttribute('data-pv-close'))));
    });
    if (supModal) {
        supModal.addEventListener('click', (e) => { if (e.target === supModal) closeModal(supModal); });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (supModal && !supModal.hidden) closeModal(supModal);
    });

    document.getElementById('pv-sup-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const s = state.suppliers[activeSupIdx];
        if (!s || !state.canManage) return;
        const status = document.getElementById('pv-sm-status').value;
        const note = document.getElementById('pv-sm-note').value.trim();
        closeModal(supModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Set ' + s.name + ' to ' + status,
            desc: 'Changes live supplier traffic eligibility from ' + s.status + ' to ' + status + '.',
            confirmLabel: 'Apply & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('providers.toggle', {
                    kind: 'supplier',
                    name: s.name,
                    previous_status: s.status,
                    status,
                    note,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to update supplier.');
                    return false;
                }
                s.status = status;
                s.last_note = note;
                renderSuppliers();
                updateKpis();
                window.nvAdminUi.toast(s.name + ' updated to ' + status + '.');
                return true;
            },
        });
    });

    renderSuppliers();
    updateKpis();
})();
</script>
