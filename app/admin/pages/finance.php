<?php

declare(strict_types=1);
/**
 * Admin Finance Overview & Division P&L (app/admin/pages/finance.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$fnE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$fnProfile = nv_adm_get_profile();
$fnCan     = !empty($fnProfile['permissions']['can_manage_finance']);
$fnData    = nv_adm_get_finance();

$fnSummary  = is_array($fnData['summary'] ?? null) ? $fnData['summary'] : [];
$fnPnl      = is_array($fnData['pnl_by_division'] ?? null) ? array_values($fnData['pnl_by_division']) : [];
$fnControls = is_array($fnData['controls'] ?? null) ? array_values($fnData['controls']) : [];

$fnKpis = [
    [
        'label' => 'Platform revenue',
        'value' => nv_adm_fmt((float) ($fnSummary['revenue_usd'] ?? 0)),
        'sub'   => 'GTV ' . nv_adm_fmt((float) ($fnSummary['gtv_usd'] ?? 0)),
        'tone'  => 'emerald',
        'icon'  => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
    ],
    [
        'label' => 'Realised profit',
        'value' => nv_adm_fmt((float) ($fnSummary['profit_usd'] ?? 0)),
        'sub'   => 'Cost ' . nv_adm_fmt((float) ($fnSummary['cost_usd'] ?? 0)),
        'tone'  => 'orange',
        'icon'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10"/><path d="M9 10h6"/><path d="M9 14h6"/>',
    ],
    [
        'label' => 'Customer wallet liabilities',
        'value' => nv_adm_fmt((float) ($fnSummary['wallet_liabilities_usd'] ?? 0)),
        'sub'   => 'Settlements due ' . nv_adm_fmt((float) ($fnSummary['settlements_due_usd'] ?? 0)),
        'tone'  => 'violet',
        'icon'  => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    ],
    [
        'label' => 'Safeguarding coverage',
        'value' => number_format((float) ($fnSummary['safeguarding_ratio_pct'] ?? 0), 1) . '%',
        'sub'   => 'Prepayments ' . nv_adm_fmt((float) ($fnSummary['provider_prepayments_usd'] ?? 0)),
        'tone'  => 'blue',
        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>',
    ],
];

$fnTotals = ['gtv' => 0.0, 'cost' => 0.0, 'margin' => 0.0];
foreach ($fnPnl as $row) {
    $fnTotals['gtv']    += (float) ($row['gtv_usd'] ?? 0);
    $fnTotals['cost']   += (float) ($row['cost_usd'] ?? 0);
    $fnTotals['margin'] += (float) ($row['margin_usd'] ?? 0);
}
$fnTotalMarginPct = $fnTotals['gtv'] > 0 ? ($fnTotals['margin'] / $fnTotals['gtv']) * 100 : 0.0;

$fnPayload = [
    'pnl' => $fnPnl,
];
$fnFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-fin { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-fin-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-fin-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-fin-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-fin-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-fin-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--fn-bg); color: var(--fn-fg);
}
.nv-adm-fin-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-fin-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-fin-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.fn-tone-blue    { --fn-bg: rgba(43, 91, 255, 0.12);  --fn-fg: #2b5bff; }
.fn-tone-emerald { --fn-bg: rgba(10, 143, 94, 0.12);  --fn-fg: #0a8f5e; }
.fn-tone-orange  { --fn-bg: rgba(255, 138, 0, 0.14);  --fn-fg: #c26500; }
.fn-tone-violet  { --fn-bg: rgba(123, 92, 250, 0.13); --fn-fg: #6d4aff; }
html[data-theme="dark"] .fn-tone-blue    { --fn-bg: rgba(96, 165, 250, 0.18); --fn-fg: #93c5fd; }
html[data-theme="dark"] .fn-tone-emerald { --fn-bg: rgba(52, 211, 153, 0.18); --fn-fg: #6ee7b7; }
html[data-theme="dark"] .fn-tone-orange  { --fn-bg: rgba(255, 168, 58, 0.2);  --fn-fg: #ffb04d; }
html[data-theme="dark"] .fn-tone-violet  { --fn-bg: rgba(167, 139, 250, 0.18);--fn-fg: #c4b5fd; }

.nv-adm-fin-mwrap { display: inline-flex; align-items: center; gap: 8px; }
.nv-adm-fin-mbar { width: 56px; height: 6px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; display: inline-block; }
.nv-adm-fin-mfill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }

.nv-adm-fin-ctrl { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
.nv-adm-fin-citem {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-fin-citem { background: var(--nv-card-2); }
.nv-adm-fin-citem__t { font-size: 13px; font-weight: 700; color: var(--nv-ink); }
.nv-adm-fin-citem__d { margin-top: 4px; font-size: 12px; color: var(--nv-muted); line-height: 1.4; }

.nv-adm-fin .nv-table th:first-child, .nv-adm-fin .nv-table td:first-child { padding-left: 20px; }
.nv-adm-fin .nv-table th:last-child, .nv-adm-fin .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-fin .nv-table tfoot td { font-weight: 700; background: var(--nv-surface); border-top: 2px solid var(--nv-line-2); }
html[data-theme="dark"] .nv-adm-fin .nv-table tfoot td { background: var(--nv-card-2); }
.nv-adm-fin-num { font-variant-numeric: tabular-nums; }

@media (max-width: 1180px) { .nv-adm-fin-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .nv-adm-fin-ctrl { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 560px)  { .nv-adm-fin-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-fin">
    <?php if (!$fnCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only finance view for <strong><?= $fnE($fnProfile['role_label'] ?? 'Read only') ?></strong>. Financial adjustments, treasury movements, and approvals require Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-fin-kgrid" aria-label="Finance KPIs">
        <?php foreach ($fnKpis as $k): ?>
            <article class="nv-adm-fin-kcard fn-tone-<?= $fnE($k['tone']) ?>">
                <div class="nv-adm-fin-kcard__top">
                    <span class="nv-adm-fin-kcard__lbl"><?= $fnE($k['label']) ?></span>
                    <span class="nv-adm-fin-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $k['icon'] ?></svg></span>
                </div>
                <b class="nv-adm-fin-kcard__val"><?= $fnE($k['value']) ?></b>
                <span class="nv-adm-fin-kcard__sub"><?= $fnE($k['sub']) ?></span>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Division P&amp;L breakdown</h2>
                <small>Gross transaction volume, fulfilment cost, and realised margin per product line</small>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="fn-export-pnl" style="height:34px;padding:0 15px;font-size:12.5px">Export P&amp;L CSV</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Division</th>
                        <th class="is-right">GTV USD</th>
                        <th class="is-right">Cost USD</th>
                        <th class="is-right">Margin USD</th>
                        <th class="is-right">Margin %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fnPnl as $r):
                        $mpct = (float) ($r['margin_pct'] ?? 0);
                        $barW = min(100, max(8, (int) round($mpct * 10)));
                    ?>
                        <tr>
                            <td><b><?= $fnE($r['division'] ?? '') ?></b></td>
                            <td class="is-right nv-adm-fin-num"><?= $fnE(nv_adm_fmt((float) ($r['gtv_usd'] ?? 0))) ?></td>
                            <td class="is-right nv-adm-fin-num"><?= $fnE(nv_adm_fmt((float) ($r['cost_usd'] ?? 0))) ?></td>
                            <td class="is-right nv-adm-fin-num" style="font-weight:700;color:var(--nv-good,#0a8f5e)"><?= $fnE(nv_adm_fmt((float) ($r['margin_usd'] ?? 0))) ?></td>
                            <td class="is-right nv-adm-fin-num">
                                <span class="nv-adm-fin-mwrap">
                                    <span class="nv-adm-fin-mbar" aria-hidden="true"><span class="nv-adm-fin-mfill" style="width:<?= $fnE($barW) ?>%"></span></span>
                                    <b class="nv-mono"><?= $fnE(number_format($mpct, 1)) ?>%</b>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total (all divisions)</td>
                        <td class="is-right nv-adm-fin-num"><?= $fnE(nv_adm_fmt($fnTotals['gtv'])) ?></td>
                        <td class="is-right nv-adm-fin-num"><?= $fnE(nv_adm_fmt($fnTotals['cost'])) ?></td>
                        <td class="is-right nv-adm-fin-num"><?= $fnE(nv_adm_fmt($fnTotals['margin'])) ?></td>
                        <td class="is-right nv-adm-fin-num nv-mono"><?= $fnE(number_format($fnTotalMarginPct, 1)) ?>%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="nv-card">
        <div class="nv-chead">
            <div>
                <h2>Automated financial control checks</h2>
                <small>Continuous integrity checks across ledger, safeguarding, holds, and maker-checker sign-off</small>
            </div>
        </div>
        <div class="nv-adm-fin-ctrl">
            <?php foreach ($fnControls as $ctrl):
                $st = (string) ($ctrl['status'] ?? 'Watch');
                $pill = strcasecmp($st, 'Pass') === 0 ? 'is-good' : (strcasecmp($st, 'Fail') === 0 ? 'is-bad' : 'is-warn');
            ?>
                <article class="nv-adm-fin-citem">
                    <div>
                        <div class="nv-adm-fin-citem__t"><?= $fnE($ctrl['name'] ?? '') ?></div>
                        <div class="nv-adm-fin-citem__d"><?= $fnE($ctrl['detail'] ?? '') ?></div>
                    </div>
                    <span class="nv-pill <?= $fnE($pill) ?>"><?= $fnE($st) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($fnPayload, $fnFlags) ?>;
    document.getElementById('fn-export-pnl')?.addEventListener('click', () => {
        const lines = ['"Division","GTV USD","Cost USD","Margin USD","Margin %"'];
        (data.pnl || []).forEach((r) => {
            lines.push([r.division, r.gtv_usd, r.cost_usd, r.margin_usd, r.margin_pct].map((v) => '"' + String(v ?? '').replace(/"/g, '""') + '"').join(','));
        });
        const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'nesvra-division-pnl.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        if (window.nvAdminUi) window.nvAdminUi.toast('Exported Division P&L CSV.');
    });
})();
</script>
