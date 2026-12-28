<?php

declare(strict_types=1);
/**
 * Admin Dedicated Categories & Divisions Page (app/admin/pages/categories.php)
 * Strictly single-purpose: govern the 6 platform divisions, sub-category rollups, margin floors, and division status.
 */
$ctE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ctProfile = nv_adm_get_profile();
$ctCan     = !empty($ctProfile['permissions']['can_manage_catalogue']);
$ctRows    = array_values(nv_adm_get_products());

$ctDivMap = [];
foreach ($ctRows as $r) {
    $d = (string) ($r['division'] ?? 'Other');
    if (!isset($ctDivMap[$d])) {
        $ctDivMap[$d] = ['division' => $d, 'total' => 0, 'published' => 0, 'margin_sum' => 0.0, 'min_floor' => 999.0, 'breaches' => 0, 'subs' => [], 'status' => 'Active'];
    }
    $ctDivMap[$d]['total']++;
    if (($r['status'] ?? '') === 'Published') { $ctDivMap[$d]['published']++; }
    $ctDivMap[$d]['margin_sum'] += (float) ($r['margin_pct'] ?? 0);
    $fl = (float) ($r['min_margin_pct'] ?? 0);
    if ($fl < $ctDivMap[$d]['min_floor']) { $ctDivMap[$d]['min_floor'] = $fl; }
    if ((float) ($r['margin_pct'] ?? 0) < $fl) { $ctDivMap[$d]['breaches']++; }
    $sub = trim((string) ($r['sub'] ?? ''));
    if ($sub !== '' && !in_array($sub, $ctDivMap[$d]['subs'], true)) { $ctDivMap[$d]['subs'][] = $sub; }
}
ksort($ctDivMap);
$ctDivList = [];
foreach ($ctDivMap as $g) {
    $g['avg_margin'] = $g['total'] > 0 ? round($g['margin_sum'] / $g['total'], 1) : 0.0;
    $g['min_floor']  = $g['min_floor'] < 999.0 ? $g['min_floor'] : 0.0;
    $ctDivList[] = $g;
}

$ctTotalSkus = count($ctRows);
$ctPubSkus   = count(array_filter($ctRows, static fn(array $r): bool => ($r['status'] ?? '') === 'Published'));
$ctAlertDivs = count(array_filter($ctDivList, static fn(array $g): bool => $g['breaches'] > 0));
$ctPayload   = ['canManage' => $ctCan, 'divisions' => $ctDivList];
$ctFlags     = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ct { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-ct button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }
.nv-adm-ct-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ct-kcard { padding: 16px 18px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16); }
.nv-adm-ct-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ct-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); }
.nv-adm-ct-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-ct .nv-table th:first-child, .nv-adm-ct .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ct .nv-table th:last-child, .nv-adm-ct .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-ct-modal { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-ct-modal[hidden] { display: none; }
.nv-adm-ct-mbox { width: 100%; max-width: 480px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-ct-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-ct-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-ct-in, .nv-adm-ct-sel { width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; }
@media (max-width: 1020px) { .nv-adm-ct-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-ct-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-ct">
    <?php if (!$ctCan): ?>
        <div class="nv-adm-rbac">Read-only divisions view for <strong><?= $ctE($ctProfile['role_label']) ?></strong>. Configuring margin floors or pausing divisions requires Catalogue or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-ct-kgrid">
        <div class="nv-adm-ct-kcard"><span class="nv-adm-ct-kcard__lbl">Platform divisions</span><span class="nv-adm-ct-kcard__val"><?= count($ctDivList) ?></span><span class="nv-adm-ct-kcard__sub">Core storefront verticals</span></div>
        <div class="nv-adm-ct-kcard"><span class="nv-adm-ct-kcard__lbl">Total global SKUs</span><span class="nv-adm-ct-kcard__val"><?= number_format($ctTotalSkus) ?></span><span class="nv-adm-ct-kcard__sub">Aggregated across divisions</span></div>
        <div class="nv-adm-ct-kcard"><span class="nv-adm-ct-kcard__lbl">Published SKUs</span><span class="nv-adm-ct-kcard__val"><?= number_format($ctPubSkus) ?></span><span class="nv-adm-ct-kcard__sub">Active on channels</span></div>
        <div class="nv-adm-ct-kcard"><span class="nv-adm-ct-kcard__lbl">Floor alert divisions</span><span class="nv-adm-ct-kcard__val"><?= $ctAlertDivs ?></span><span class="nv-adm-ct-kcard__sub">Containing below-floor SKUs</span></div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Categories &amp; divisions</h2><small>Control default minimum margin floors, division status, and inspect sub-category distribution</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Division &amp; sub-categories</th>
                        <th class="is-right">Total SKUs</th>
                        <th class="is-right">Published</th>
                        <th class="is-right">Avg margin</th>
                        <th class="is-right">Min floor</th>
                        <th class="is-right">Floor alerts</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="ct-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-ct-modal" id="ct-modal" hidden role="dialog" aria-modal="true" aria-labelledby="ct-m-title">
    <div class="nv-adm-ct-mbox"><div class="nv-adm-ct-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="ct-m-title" style="margin:0;font-size:17px">Configure division</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="ct-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <p id="ct-m-sub" style="margin:6px 0 14px;font-size:12.5px;color:var(--nv-muted)"></p>
        <form id="ct-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div><label for="ct-f-floor" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Default minimum margin floor (%)</label><input type="number" id="ct-f-floor" class="nv-adm-ct-in nv-mono" step="0.1" min="0" max="90"></div>
            <div><label for="ct-f-status" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Division status</label><select id="ct-f-status" class="nv-adm-ct-sel"><option value="Active">Active</option><option value="Paused">Paused</option></select></div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:8px;flex-wrap:wrap">
                <a id="ct-m-link" href="./?page=products" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 12px;font-size:12px;text-decoration:none">View SKUs &rarr;</a>
                <div style="display:flex;gap:8px"><button type="button" class="nv-pbtn nv-pbtn--ghost" id="ct-m-cancel" style="height:34px;padding:0 14px">Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 16px"<?= !$ctCan ? ' disabled' : '' ?>>Save division</button></div>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($ctPayload, $ctFlags) ?>;
    const divs = Array.isArray(data.divisions) ? data.divisions : [];
    const canManage = Boolean(data.canManage);
    let cur = null;
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const modal = $('ct-modal');

    function render() {
        const body = $('ct-body');
        body.innerHTML = '';
        divs.forEach((g) => {
            const subPreview = (g.subs || []).slice(0, 4).join(', ') + ((g.subs || []).length > 4 ? (' +' + (g.subs.length - 4) + ' more') : '');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><strong>' + esc(g.division) + '</strong><div style="font-size:11.5px;color:var(--nv-muted);margin-top:2px">' + esc(subPreview || 'Standard') + '</div></td>' +
                '<td class="is-right nv-mono">' + g.total + '</td>' +
                '<td class="is-right nv-mono">' + g.published + '</td>' +
                '<td class="is-right nv-mono">' + Number(g.avg_margin || 0).toFixed(1) + '%</td>' +
                '<td class="is-right nv-mono">' + Number(g.min_floor || 0).toFixed(1) + '%</td>' +
                '<td class="is-right">' + (g.breaches > 0 ? '<span class="nv-pill is-bad">' + g.breaches + ' alert</span>' : '<span class="nv-pill is-good">0</span>') + '</td>' +
                '<td><span class="nv-pill ' + (g.status === 'Active' ? 'is-good' : 'is-warn') + '">' + esc(g.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Configure</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                cur = g;
                $('ct-m-title').textContent = 'Configure: ' + g.division;
                $('ct-m-sub').textContent = g.total + ' global SKUs · ' + (g.subs || []).length + ' sub-categories registered.';
                $('ct-f-floor').value = Number(g.min_floor || 0).toFixed(1);
                $('ct-f-status').value = g.status || 'Active';
                $('ct-m-link').href = './?page=products&division=' + encodeURIComponent(g.division);
                modal.hidden = false;
            });
            body.appendChild(tr);
        });
    }

    ['ct-m-close', 'ct-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    $('ct-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !cur) return;
        const floor = parseFloat($('ct-f-floor').value || '0');
        const status = $('ct-f-status').value;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update division ' + cur.division,
            desc: 'Sets default minimum margin floor to ' + floor.toFixed(1) + '% and status to ' + status + '.',
            confirmLabel: 'Save division',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('categories.save', { division: cur.division, min_margin_pct: floor, status, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                cur.min_floor = floor; cur.status = status; render();
                window.nvAdminUi.toast(cur.division + ' updated.');
                return true;
            },
        });
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) modal.hidden = true; });
    render();
})();
</script>
