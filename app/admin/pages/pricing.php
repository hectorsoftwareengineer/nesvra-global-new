<?php

declare(strict_types=1);
/**
 * Admin Dedicated Pricing Rules, Margin Guardrails & Bulk Markup Simulator (app/admin/pages/pricing.php)
 * Strictly single-purpose: govern margin floor alerts and simulate/apply division-wide markup changes.
 */
$pgE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pgProfile = nv_adm_get_profile();
$pgCan     = !empty($pgProfile['permissions']['can_manage_catalogue']);
$pgRows    = array_values(nv_adm_get_products());
$pgBrands  = array_values(nv_adm_get_brands());

$pgTotal   = count($pgRows);
$pgAvgM    = $pgTotal > 0 ? array_sum(array_map(static fn(array $r): float => (float) ($r['margin_pct'] ?? 0), $pgRows)) / $pgTotal : 0.0;
$pgBreach  = count(array_filter($pgRows, static fn(array $r): bool => (float) ($r['margin_pct'] ?? 0) < (float) ($r['min_margin_pct'] ?? 0)));

$pgMinRow = null;
$pgDivSum = [];
$pgDivCnt = [];
$pgDivs   = [];
foreach ($pgRows as $r) {
    $d = (string) ($r['division'] ?? 'Other');
    if (!in_array($d, $pgDivs, true)) { $pgDivs[] = $d; }
    $m = (float) ($r['margin_pct'] ?? 0);
    $pgDivSum[$d] = ($pgDivSum[$d] ?? 0.0) + $m;
    $pgDivCnt[$d] = ($pgDivCnt[$d] ?? 0) + 1;
    if ($pgMinRow === null || $m < (float) ($pgMinRow['margin_pct'] ?? 0)) { $pgMinRow = $r; }
}
sort($pgDivs);
$pgBestDiv = 'N/A'; $pgBestAvg = -1.0;
foreach ($pgDivSum as $d => $s) {
    $avg = $pgDivCnt[$d] ? $s / $pgDivCnt[$d] : 0;
    if ($avg > $pgBestAvg) { $pgBestAvg = $avg; $pgBestDiv = $d; }
}

$pgPayload = ['canManage' => $pgCan, 'rows' => $pgRows, 'brands' => $pgBrands, 'divisions' => $pgDivs];
$pgFlags   = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pg { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pg button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }
.nv-adm-pg-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-pg-kcard { padding: 16px 18px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16); }
.nv-adm-pg-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-pg-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); }
.nv-adm-pg-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-pg-alert {
    padding: 12px 16px; border-radius: 14px; border: 1px solid rgba(225, 29, 72, 0.3);
    background: rgba(225, 29, 72, 0.06); color: #9f1239; font-size: 12.5px; line-height: 1.45;
}
.nv-adm-pg-alert.is-clear { border-color: rgba(10, 143, 94, 0.3); background: rgba(10, 143, 94, 0.07); color: #065f46; }
html[data-theme="dark"] .nv-adm-pg-alert { color: #fda4af; background: rgba(225, 29, 72, 0.12); }
html[data-theme="dark"] .nv-adm-pg-alert.is-clear { color: #6ee7b7; background: rgba(52, 211, 153, 0.12); }
.nv-adm-pg-simbar { display: flex; align-items: flex-end; gap: 14px; flex-wrap: wrap; padding: 16px 20px; border-bottom: 1px solid var(--nv-line); }
.nv-adm-pg-sel { height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-weight: 500; }
.nv-adm-pg-range { width: 180px; accent-color: #ff8a00; }
.nv-adm-pg-simval { width: 68px; height: 34px; padding: 0 9px; border-radius: 9px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-family: var(--nv-mono); font-size: 12.5px; font-weight: 700; text-align: right; }
.nv-adm-pg-mwarn { color: #be123c; font-weight: 700; }
html[data-theme="dark"] .nv-adm-pg-mwarn { color: #fda4af; }
.nv-adm-pg-mok { color: #0a8f5e; font-weight: 700; }
html[data-theme="dark"] .nv-adm-pg-mok { color: #6ee7b7; }
.nv-adm-pg .nv-table th:first-child, .nv-adm-pg .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pg .nv-table th:last-child, .nv-adm-pg .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
@media (max-width: 1020px) { .nv-adm-pg-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-pg-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-pg">
    <?php if (!$pgCan): ?>
        <div class="nv-adm-rbac">Read-only pricing view for <strong><?= $pgE($pgProfile['role_label']) ?></strong>. Applying bulk retail markups requires Catalogue or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-pg-kgrid">
        <div class="nv-adm-pg-kcard"><span class="nv-adm-pg-kcard__lbl">Avg gross margin</span><span class="nv-adm-pg-kcard__val" id="pg-k-avg"><?= number_format($pgAvgM, 1) ?>%</span><span class="nv-adm-pg-kcard__sub">Across <?= $pgTotal ?> global SKUs</span></div>
        <div class="nv-adm-pg-kcard"><span class="nv-adm-pg-kcard__lbl">Floor breaches</span><span class="nv-adm-pg-kcard__val" id="pg-k-breach"><?= $pgBreach ?></span><span class="nv-adm-pg-kcard__sub">Below minimum margin floor</span></div>
        <div class="nv-adm-pg-kcard"><span class="nv-adm-pg-kcard__lbl">Lowest margin SKU</span><span class="nv-adm-pg-kcard__val"><?= $pgMinRow ? number_format((float) $pgMinRow['margin_pct'], 1) . '%' : '0.0%' ?></span><span class="nv-adm-pg-kcard__sub nv-mono"><?= $pgMinRow ? $pgE($pgMinRow['sku']) : 'None' ?></span></div>
        <div class="nv-adm-pg-kcard"><span class="nv-adm-pg-kcard__lbl">Highest margin division</span><span class="nv-adm-pg-kcard__val"><?= $pgE($pgBestDiv) ?></span><span class="nv-adm-pg-kcard__sub"><?= number_format(max(0, $pgBestAvg), 1) ?>% avg gross margin</span></div>
    </div>

    <div class="nv-adm-pg-alert" id="pg-alert"></div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Margin guardrail alerts</h2><small>SKUs sitting below their configured minimum gross margin floor. Click Adjust to edit pricing in the dedicated Product Editor.</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Product &amp; SKU</th>
                        <th>Division</th>
                        <th class="is-right">Cost</th>
                        <th class="is-right">Retail</th>
                        <th class="is-right">Margin</th>
                        <th class="is-right">Min floor</th>
                        <th class="is-right">Suggested retail</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="pg-breach-body"></tbody>
            </table>
        </div>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Bulk markup simulator</h2><small>Safely preview division-wide retail price changes before applying with a mandatory audit reason</small></div></div>
        <div class="nv-adm-pg-simbar">
            <div style="display:flex;flex-direction:column;gap:4px">
                <label for="pg-sim-div" style="font-size:11.5px;font-weight:600;color:var(--nv-muted)">Target division</label>
                <select id="pg-sim-div" class="nv-adm-pg-sel">
                    <option value="All">All divisions</option>
                    <?php foreach ($pgDivs as $d): ?>
                        <option value="<?= $pgE($d) ?>"><?= $pgE($d) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;flex-direction:column;gap:4px">
                <label for="pg-sim-range" style="font-size:11.5px;font-weight:600;color:var(--nv-muted)">Retail adjustment (%)</label>
                <div style="display:flex;align-items:center;gap:10px">
                    <input type="range" id="pg-sim-range" class="nv-adm-pg-range" min="-5" max="20" step="0.5" value="2">
                    <input type="text" id="pg-sim-val" class="nv-adm-pg-simval" value="+2.0%" readonly>
                </div>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="pg-sim-apply" style="height:36px;padding:0 16px;margin-left:auto"<?= !$pgCan ? ' disabled' : '' ?>>Apply markup</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Product &amp; SKU</th>
                        <th>Division</th>
                        <th class="is-right">Cost</th>
                        <th class="is-right">Current retail</th>
                        <th class="is-right">Projected retail</th>
                        <th class="is-right">Current margin</th>
                        <th class="is-right">Projected margin</th>
                    </tr>
                </thead>
                <tbody id="pg-sim-body"></tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($pgPayload, $pgFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows.slice() : [];
    const canManage = Boolean(data.canManage);
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const usd = (v) => '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: Number(v || 0) < 2 ? 3 : 2 });
    const calcM = (c, r) => r > 0 ? ((r - c) / r) * 100 : 0;

    function renderBreaches() {
        const list = rows.filter((r) => Number(r.margin_pct || 0) < Number(r.min_margin_pct || 0));
        $('pg-k-breach').textContent = String(list.length);
        const avg = rows.length ? rows.reduce((s, r) => s + Number(r.margin_pct || 0), 0) / rows.length : 0;
        $('pg-k-avg').textContent = avg.toFixed(1) + '%';
        const al = $('pg-alert');
        if (list.length > 0) {
            al.classList.remove('is-clear');
            al.innerHTML = '<strong>' + list.length + ' margin guardrail breach' + (list.length > 1 ? 'es' : '') + ':</strong> Retail price sits below the configured minimum margin floor.';
        } else {
            al.classList.add('is-clear');
            al.innerHTML = '<strong>All global SKUs healthy:</strong> Every product meets or exceeds its minimum gross margin floor.';
        }
        const body = $('pg-breach-body');
        body.innerHTML = '';
        if (!list.length) {
            body.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:26px;color:var(--nv-muted)">Zero margin floor breaches across all divisions.</td></tr>';
            return;
        }
        list.forEach((r) => {
            const f = Number(r.min_margin_pct || 0) / 100;
            const sug = f < 1 ? Number(r.cost_usd || 0) / (1 - f) : Number(r.retail_usd || 0);
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><strong>' + esc(r.name) + '</strong><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(r.sku) + '</div></td>' +
                '<td><span class="nv-pill is-info">' + esc(r.division) + '</span></td>' +
                '<td class="is-right nv-mono">' + usd(r.cost_usd) + '</td>' +
                '<td class="is-right nv-mono">' + usd(r.retail_usd) + '</td>' +
                '<td class="is-right"><span class="nv-adm-pg-mwarn">' + Number(r.margin_pct || 0).toFixed(1) + '%</span></td>' +
                '<td class="is-right nv-mono">' + Number(r.min_margin_pct || 0).toFixed(1) + '%</td>' +
                '<td class="is-right nv-mono"><strong>' + usd(sug) + '</strong></td>' +
                '<td class="is-right"><a href="./?page=products&amp;sku=' + encodeURIComponent(r.sku) + '" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 13px;font-size:12px;text-decoration:none">Adjust &rarr;</a></td>';
            body.appendChild(tr);
        });
    }

    function renderSim() {
        const div = $('pg-sim-div').value;
        const pct = parseFloat($('pg-sim-range').value || '0');
        $('pg-sim-val').value = (pct >= 0 ? '+' : '') + pct.toFixed(1) + '%';
        const body = $('pg-sim-body');
        body.innerHTML = '';
        rows.filter((r) => div === 'All' || r.division === div).slice(0, 20).forEach((r) => {
            const proj = Math.max(0.01, Number(r.retail_usd || 0) * (1 + pct / 100));
            const pm = calcM(Number(r.cost_usd || 0), proj);
            const br = pm < Number(r.min_margin_pct || 0);
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><strong>' + esc(r.name) + '</strong><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(r.sku) + '</div></td>' +
                '<td><span class="nv-pill is-info">' + esc(r.division) + '</span></td>' +
                '<td class="is-right nv-mono">' + usd(r.cost_usd) + '</td>' +
                '<td class="is-right nv-mono">' + usd(r.retail_usd) + '</td>' +
                '<td class="is-right nv-mono"><strong>' + usd(proj) + '</strong></td>' +
                '<td class="is-right nv-mono">' + Number(r.margin_pct || 0).toFixed(1) + '%</td>' +
                '<td class="is-right"><span class="' + (br ? 'nv-adm-pg-mwarn' : 'nv-adm-pg-mok') + '">' + pm.toFixed(1) + '%</span></td>';
            body.appendChild(tr);
        });
    }

    $('pg-sim-div').addEventListener('change', renderSim);
    $('pg-sim-range').addEventListener('input', renderSim);
    $('pg-sim-apply').addEventListener('click', () => {
        if (!canManage) return;
        const div = $('pg-sim-div').value;
        const pct = parseFloat($('pg-sim-range').value || '0');
        if (pct === 0) { window.nvAdminUi.toast('Adjust the markup slider before applying.'); return; }
        window.nvAdminUi.openAuditReasonModal({
            title: 'Apply ' + (pct > 0 ? '+' : '') + pct.toFixed(1) + '% markup (' + div + ')',
            desc: 'Updates retail prices across matching global SKUs and records an audit log entry.',
            confirmLabel: 'Apply markup',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('products.save', { action: 'bulk_markup', division: div, pct, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                rows.forEach((r) => {
                    if (div === 'All' || r.division === div) {
                        r.retail_usd = Math.max(0.01, Math.round(Number(r.retail_usd || 0) * (1 + pct / 100) * 100) / 100);
                        r.margin_pct = Math.round(calcM(Number(r.cost_usd || 0), r.retail_usd) * 10) / 10;
                    }
                });
                renderBreaches(); renderSim();
                window.nvAdminUi.toast('Bulk markup applied to ' + div + '.');
                return true;
            },
        });
    });

    renderBreaches();
    renderSim();
})();
</script>
