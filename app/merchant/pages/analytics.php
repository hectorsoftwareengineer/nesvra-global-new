<?php

declare(strict_types=1);
/**
 * Merchant Analytics & Reports (app/merchant/pages/analytics.php)
 * Modeled directly after Tostra's Analytics architecture (Revenue, Products, Channels, Exports):
 * - Revenue: 4 horizontal icon-left KPI stats, smooth cubic-Bezier area chart (Revenue & cost / Profit),
 *   month-by-month ledger with Forecast row and CSV export.
 * - Products: animated horizontal revenue bars with real brand SVGs + Vault stock & velocity table
 *   with cover bars, 11-month inline SVG sparklines, Best sellers / Lowest cover sorter, and Restock CTA.
 * - Channels: interactive SVG donut chart with percentage bubbles + dual-line channel trend chart +
 *   country flag market bars + sleek SLA fulfilment distribution bar and ledger.
 * - Export centre: generated CSV/PDF report downloads with search and format filter pills.
 */

$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '' && $requestedSlug === 'exports') {
    $rawTab = 'exports';
}
if ($rawTab === 'performance') {
    $rawTab = 'revenue';
}
$activeTab = in_array($rawTab, ['revenue', 'products', 'channels', 'exports'], true) ? $rawTab : 'revenue';

// YTD Jan-Nov aggregates (December is forecast)
$ytdRows   = array_values(array_filter($nvMerchantYear2026, static fn(array $m): bool => empty($m['forecast'])));
$ytdRev    = array_sum(array_column($ytdRows, 'revenue'));
$ytdCost   = array_sum(array_column($ytdRows, 'cost'));
$ytdOrders = array_sum(array_column($ytdRows, 'orders'));
$ytdAov    = $ytdOrders > 0 ? $ytdRev / $ytdOrders : 0.0;
$ytdMargin = $ytdRev > 0 ? (($ytdRev - $ytdCost) / $ytdRev) * 100 : 0.0;

$maxProdRev = max(1.0, ...array_column($nvMerchantProductAnalytics, 'rev_ytd'));
$maxOrders  = max(1, ...array_column($nvMerchantCountries, 'orders'));
$novTotal   = array_sum(array_column($nvMerchantChannelNov, 'v'));

// Smooth cubic-Bezier inline sparkline generator (matches Tostra charts trend SVG)
$sparkPath = static function (array $vals, int $w = 96, int $h = 26): string {
    $n = count($vals);
    if ($n === 0) {
        return '';
    }
    $min = min($vals);
    $max = max($vals);
    $span = max(1.0, (float) ($max - $min));
    $pts = [];
    for ($i = 0; $i < $n; $i++) {
        $x = $n < 2 ? $w / 2 : ($i / ($n - 1)) * $w;
        $y = $h - 3 - ((($vals[$i] - $min) / $span) * ($h - 6));
        $pts[] = [$x, $y];
    }
    $d = sprintf('M%.1f,%.1f', $pts[0][0], $pts[0][1]);
    for ($i = 0; $i < $n - 1; $i++) {
        $p0 = $pts[$i - 1] ?? $pts[$i];
        $p1 = $pts[$i];
        $p2 = $pts[$i + 1];
        $p3 = $pts[$i + 2] ?? $p2;
        $c1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
        $c1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
        $c2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
        $c2y = $p2[1] - ($p3[1] - $p1[1]) / 6;
        $d .= sprintf(' C%.1f,%.1f %.1f,%.1f %.1f,%.1f', $c1x, $c1y, $c2x, $c2y, $p2[0], $p2[1]);
    }
    return $d;
};

// Precompute donut segments (pathLength="100", stroke-width="34", r="80")
$donutSegs = [];
$donutCursor = 0.0;
$roundPad = (34 / 2) / (2 * M_PI * 80) * 100;
$gapPct = 0.7;
foreach ($nvMerchantChannelNov as $seg) {
    $pct = $novTotal > 0 ? ($seg['v'] / $novTotal) * 100 : 0.0;
    $round = $pct > ($roundPad + $gapPct + 1.0);
    $len = max(0.2, $pct - $gapPct - ($round ? $roundPad : 0.0));
    $start = $donutCursor + ($round ? ($roundPad / 2 + $gapPct / 2) : $gapPct / 2);
    $mid = $donutCursor + ($pct / 2);
    $donutSegs[] = array_merge($seg, [
        'pct'   => $pct,
        'start' => $start,
        'len'   => $len,
        'round' => $round,
        'mid'   => $mid,
    ]);
    $donutCursor += $pct;
}

// Fulfilment SLA breakdown hydrated from merchant-data.php single source of truth
$slaRows = $nvMerchantSlaRows;
?>

<style>
.nv-an-panel[hidden] { display: none !important; }

/* Tostra horizontal icon-left KPI strip */
.nv-tstats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: var(--nv-gap);
    margin-bottom: var(--nv-gap);
}
@media (max-width: 1024px) { .nv-tstats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 520px)  { .nv-tstats { grid-template-columns: minmax(0, 1fr); } }
.nv-tstat {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    grid-template-rows: auto auto;
    align-items: center;
    gap: 2px 14px;
    padding: 18px 20px;
    border-radius: var(--nv-radius);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.nv-tstat__ico {
    grid-row: span 2;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--nv-accent-soft);
    color: var(--nv-accent);
    display: grid;
    place-items: center;
    flex: 0 0 auto;
}
.nv-tstat__ico.is-blue { background: rgba(43, 91, 255, 0.11); color: #2B5BFF; }
.nv-tstat__ico.is-green { background: rgba(10, 143, 94, 0.11); color: #0A8F5E; }
.nv-tstat__ico.is-violet { background: rgba(123, 92, 250, 0.12); color: #7B5CFA; }
.nv-tstat__label { font-size: 12.5px; font-weight: 500; color: var(--nv-muted); }
.nv-tstat__v {
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
}

/* Stack spacing & 2-col grid */
.nv-an-stack { display: flex; flex-direction: column; gap: var(--nv-gap); }
.nv-an-grid2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: var(--nv-gap);
}
@media (max-width: 960px) { .nv-an-grid2 { grid-template-columns: minmax(0, 1fr); } }

/* Tostra Smooth Cubic-Bezier Area Chart */
.nv-area {
    position: relative;
    padding: 8px 0 30px 54px;
    user-select: none;
}
.nv-area__grid {
    position: absolute;
    inset: 8px 0 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    pointer-events: none;
}
.nv-area__grid div {
    position: relative;
    height: 0;
    border-top: 1px dashed var(--nv-line-2);
}
.nv-area__grid span {
    position: absolute;
    top: -8px;
    left: 0;
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
    font-family: var(--nv-mono);
}
.nv-area__plot {
    position: relative;
    height: 100%;
    cursor: crosshair;
}
.nv-area__plot svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: visible;
}
.nv-area__fill { fill-opacity: 0.09; transition: d 0.25s ease; }
.nv-area__line {
    fill: none;
    stroke-width: 2.6px;
    stroke-linecap: round;
    stroke-linejoin: round;
    vector-effect: non-scaling-stroke;
}
.nv-area__line.is-dash { stroke-width: 1.9px; stroke-dasharray: 5 5; }
.nv-area__x {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 1px;
    background: var(--nv-line-2);
    pointer-events: none;
}
.nv-area__dot {
    position: absolute;
    width: 12px;
    height: 12px;
    margin: -6px 0 0 -6px;
    border-radius: 50%;
    background: var(--nv-card);
    border: 3px solid #2B5BFF;
    pointer-events: none;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
}
.nv-area__tip {
    position: absolute;
    top: -4px;
    z-index: 4;
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 10px 13px;
    border-radius: 12px;
    background: #151515;
    color: #F4F4F2;
    font-size: 12px;
    white-space: nowrap;
    pointer-events: none;
    box-shadow: 0 14px 28px -10px rgba(0, 0, 0, 0.35);
    transform: translateX(12px);
}
.nv-area__tip.is-left { transform: translateX(calc(-100% - 12px)); }
.nv-area__tip small { color: rgba(244, 244, 242, 0.68); font-weight: 600; font-size: 11px; }
.nv-area__tip span { display: flex; align-items: center; gap: 8px; }
.nv-area__tip span i { width: 8px; height: 8px; border-radius: 50%; flex: 0 0 auto; }
.nv-area__tip span b { margin-left: auto; padding-left: 12px; font-family: var(--nv-mono); font-weight: 600; }
.nv-area__labels {
    position: absolute;
    left: 0;
    right: 0;
    bottom: -24px;
    height: 18px;
}
.nv-area__labels span {
    position: absolute;
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
    white-space: nowrap;
    transform: translateX(-50%);
}
.nv-area__labels span:first-child { transform: translateX(0); }
.nv-area__labels span:last-child { transform: translateX(-100%); }
.nv-area-legend {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 8px;
    font-size: 12px;
    color: var(--nv-ink-2);
    flex-wrap: wrap;
}
.nv-area-legend span { display: inline-flex; align-items: center; gap: 6px; font-weight: 500; }
.nv-area-legend i { width: 10px; height: 3px; border-radius: 99px; display: inline-block; }
.nv-area-legend i.is-dash { background: repeating-linear-gradient(90deg, #151515 0 4px, transparent 4px 7px) !important; }

/* Tostra horizontal comparison bars (.nv-hbars) */
.nv-hbars { display: flex; flex-direction: column; gap: 14px; }
.nv-hbars__row {
    display: grid;
    grid-template-columns: minmax(150px, 36%) minmax(0, 1fr) auto;
    align-items: center;
    gap: 14px;
}
@media (max-width: 600px) {
    .nv-hbars__row { grid-template-columns: minmax(0, 1fr) auto; }
    .nv-hbars__track { grid-column: 1 / -1; order: 3; }
}
.nv-hbars__label {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.nv-hbars__meta { min-width: 0; }
.nv-hbars__meta b {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-hbars__meta small {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-hbars__track {
    position: relative;
    height: 12px;
    border-radius: 12px;
    background: var(--nv-track);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    overflow: hidden;
}
.nv-hbars__fill {
    position: absolute;
    inset: 0 auto 0 0;
    border-radius: inherit;
}
.nv-hbars__v {
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

/* Tostra stock cover cells & sparklines */
.nv-stockcell {
    display: grid;
    grid-template-columns: minmax(76px, 120px) auto;
    align-items: center;
    gap: 10px;
}
.nv-stockcell small {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
    white-space: nowrap;
    font-family: var(--nv-mono);
}
.nv-level {
    position: relative;
    display: block;
    height: 7px;
    min-width: 68px;
    border-radius: 7px;
    background: var(--nv-track);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    overflow: hidden;
}
.nv-level i {
    position: absolute;
    inset: 0 auto 0 0;
    border-radius: inherit;
    background: #0A8F5E;
}
.nv-level.is-low i { background: #D97706; }
.nv-level.is-out i { background: #DC2626; }
.nv-trend { width: 96px; height: 26px; display: block; overflow: visible; }
.nv-trend path {
    fill: none;
    stroke-width: 2px;
    stroke-linecap: round;
    stroke-linejoin: round;
}
.nv-cover-warn { color: #B45309; }
.nv-cover-out  { color: #DC2626; }

/* Tostra interactive SVG donut chart */
.nv-donut {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 18px;
    padding-top: 6px;
}
.nv-donut__box {
    position: relative;
    width: 236px;
    height: 236px;
    max-width: 100%;
    aspect-ratio: 1;
}
.nv-donut__box svg { width: 100%; height: 100%; overflow: visible; }
.nv-donut__track { fill: none; stroke: var(--nv-track); }
.nv-donut__seg {
    fill: none;
    cursor: pointer;
    transform-origin: 120px 120px;
    transition: transform 0.28s var(--nv-ease), opacity 0.2s ease;
}
.nv-donut__seg.is-hot { transform: scale(1.045); }
.nv-donut__center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    pointer-events: none;
    padding: 0 38px;
}
.nv-donut__center small { font-size: 13px; font-weight: 500; color: var(--nv-muted); }
.nv-donut__center b {
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    line-height: 1.1;
    margin-top: 2px;
    font-variant-numeric: tabular-nums;
}
.nv-donut__bubbles { position: absolute; inset: 0; pointer-events: none; }
.nv-donut__bubble {
    position: absolute;
    display: grid;
    place-items: center;
    min-width: 40px;
    height: 40px;
    padding: 0 6px;
    border-radius: 50%;
    background: var(--nv-card);
    color: var(--nv-ink);
    font-size: 11px;
    font-weight: 700;
    font-family: var(--nv-mono);
    transform: translate(-50%, -50%);
    box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.26), inset 0 0 0 1px var(--nv-line);
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
}
.nv-donut__bubble.is-hot {
    background: #FF8A00;
    color: #FFFFFF;
    transform: translate(-50%, -50%) scale(1.08);
}
.nv-dlegend {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 6px 12px;
    list-style: none;
    margin: 0;
    padding: 0;
}
.nv-dlegend li {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--nv-ink-2);
    cursor: pointer;
    transition: background-color 0.16s ease, color 0.16s ease;
}
.nv-dlegend li.is-hot { background: var(--nv-card-2); color: var(--nv-ink); font-weight: 600; }
.nv-dlegend i { width: 10px; height: 10px; border-radius: 50%; flex: 0 0 auto; }

/* Sleek SLA stacked distribution bar + ledger rows */
.nv-sla-bar {
    display: flex;
    height: 14px;
    border-radius: 999px;
    overflow: hidden;
    gap: 3px;
    background: var(--nv-track);
    padding: 2px;
    margin: 6px 0 18px;
}
.nv-sla-bar span { height: 100%; border-radius: 999px; display: block; }
.nv-sla-list { display: flex; flex-direction: column; }
.nv-sla-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    border-top: 1px solid var(--nv-line);
    font-size: 13.5px;
}
.nv-sla-row__left { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-sla-row__dot { width: 9px; height: 9px; border-radius: 50%; flex: 0 0 auto; }
.nv-sla-row__left b { font-weight: 600; color: var(--nv-ink); display: block; line-height: 1.25; }
.nv-sla-row__left small { font-size: 12px; color: var(--nv-muted); }
.nv-sla-row__right { display: flex; align-items: center; gap: 10px; white-space: nowrap; }
.nv-sla-row__pct {
    font-family: var(--nv-mono);
    font-weight: 700;
    font-size: 13.5px;
    color: var(--nv-ink);
    min-width: 48px;
    text-align: right;
}

/* Circular country flag in market bars */
.nv-an-flag {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid var(--nv-line);
    flex: 0 0 auto;
}

/* Forecast table row */
.nv-table tr.is-forecast td { color: var(--nv-muted); }
.nv-table tr.is-forecast td b { color: var(--nv-ink-2); }
.nv-an-tag {
    display: inline-flex;
    align-items: center;
    margin-left: 8px;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
    background: rgba(43, 91, 255, 0.10);
    color: #2B5BFF;
    vertical-align: middle;
}
</style>

<div class="nv-ov" id="nv-man-page">

    <!-- Tostra Underline Tabs (Revenue | Products | Channels | Export centre) -->
    <div class="nv-tabs" role="tablist" aria-label="Analytics sections">
        <button type="button" data-an-tab="revenue" role="tab" aria-selected="<?= $activeTab === 'revenue' ? 'true' : 'false' ?>">
            Revenue
        </button>
        <button type="button" data-an-tab="products" role="tab" aria-selected="<?= $activeTab === 'products' ? 'true' : 'false' ?>">
            Products
        </button>
        <button type="button" data-an-tab="channels" role="tab" aria-selected="<?= $activeTab === 'channels' ? 'true' : 'false' ?>">
            Channels
        </button>
        <button type="button" data-an-tab="exports" role="tab" aria-selected="<?= $activeTab === 'exports' ? 'true' : 'false' ?>">
            Export centre
            <span class="nv-tabs__badge"><?= count($nvMerchantExports) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- =========================================================
         TAB 1: REVENUE (Tostra stats + Bezier area chart + monthly table)
         ========================================================= -->
    <div class="nv-an-panel" id="nv-an-panel-revenue" role="tabpanel"<?= $activeTab === 'revenue' ? '' : ' hidden' ?>>
        <div class="nv-an-stack">
            <section class="nv-tstats" aria-label="The year so far">
                <article class="nv-tstat">
                    <span class="nv-tstat__ico" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                    <span class="nv-tstat__label">Revenue so far</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local($ytdRev) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-blue" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </span>
                    <span class="nv-tstat__label">Orders (Jan-Nov)</span>
                    <span class="nv-tstat__v"><?= number_format((int) $ytdOrders) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-violet" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/></svg>
                    </span>
                    <span class="nv-tstat__label">Average order</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local($ytdAov) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-green" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                    </span>
                    <span class="nv-tstat__label">Net margin</span>
                    <span class="nv-tstat__v"><?= number_format($ytdMargin, 1) ?>%</span>
                </article>
            </section>

            <!-- Tostra Smooth Cubic-Bezier Area Chart -->
            <section class="nv-card">
                <div class="nv-chead">
                    <div class="nv-chead__text">
                        <h2 id="nv-an-rc-title">Revenue and cost, 2026</h2>
                        <p>December is the forecast. Hover any month to inspect exact figures.</p>
                    </div>
                    <div class="nv-seg" id="nv-an-rc-seg" role="group" aria-label="Show metric">
                        <span class="nv-seg__thumb" aria-hidden="true"></span>
                        <button type="button" data-rc-view="rc" aria-pressed="true">Revenue &amp; cost</button>
                        <button type="button" data-rc-view="profit" aria-pressed="false">Net profit</button>
                    </div>
                </div>
                <div class="nv-area" id="nv-an-area-rc" style="height:280px"></div>
                <div class="nv-area-legend" id="nv-an-rc-legend"></div>
            </section>

            <!-- Month by month ledger -->
            <section class="nv-card nv-card--flush">
                <div class="nv-chead">
                    <div class="nv-chead__text">
                        <h2>Month by month</h2>
                        <p>Wholesale gross revenue, supplier cost, and net margin (USD equiv.)</p>
                    </div>
                    <button type="button" class="nv-btn-ghost" id="nv-an-export-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Export CSV
                    </button>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="is-num">Revenue</th>
                                <th class="is-num">Cost</th>
                                <th class="is-num">Net profit</th>
                                <th class="is-num">Margin</th>
                                <th class="is-num">Orders</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nvMerchantYear2026 as $mo):
                                $mPct = $mo['revenue'] > 0 ? ($mo['profit'] / $mo['revenue']) * 100 : 0.0;
                            ?>
                                <tr class="<?= $mo['forecast'] ? 'is-forecast' : '' ?>">
                                    <td data-label="Month">
                                        <b><?= htmlspecialchars($mo['full'], ENT_QUOTES, 'UTF-8') ?> 2026</b>
                                        <?php if ($mo['forecast']): ?>
                                            <span class="nv-an-tag">Forecast</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Revenue" class="is-num"><?= nv_fmt_local((float) $mo['revenue']) ?></td>
                                    <td data-label="Cost" class="is-num"><?= nv_fmt_local((float) $mo['cost']) ?></td>
                                    <td data-label="Net profit" class="is-num"><b style="color:#0A8F5E"><?= nv_fmt_local((float) $mo['profit']) ?></b></td>
                                    <td data-label="Margin" class="is-num"><?= number_format($mPct, 1) ?>%</td>
                                    <td data-label="Orders" class="is-num"><?= number_format((int) $mo['orders']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- =========================================================
         TAB 2: PRODUCTS (Tostra hbars + Stock & velocity table)
         ========================================================= -->
    <div class="nv-an-panel" id="nv-an-panel-products" role="tabpanel"<?= $activeTab === 'products' ? '' : ' hidden' ?>>
        <div class="nv-an-stack">
            <section class="nv-card">
                <div class="nv-chead">
                    <div class="nv-chead__text">
                        <h2>Revenue by product</h2>
                        <p>January to November gross wholesale sales across top SKUs</p>
                    </div>
                    <a href="index.php?page=catalogue" class="nv-link-pill">Open catalogue</a>
                </div>
                <div class="nv-hbars">
                    <?php foreach ($nvMerchantProductAnalytics as $p):
                        $wPct = round(($p['rev_ytd'] / $maxProdRev) * 100, 1);
                    ?>
                        <div class="nv-hbars__row">
                            <span class="nv-hbars__label">
                                <?= nv_brand_badge_html($p['brand'], 30) ?>
                                <span class="nv-hbars__meta">
                                    <b><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <small><?= htmlspecialchars($p['sub'], ENT_QUOTES, 'UTF-8') ?></small>
                                </span>
                            </span>
                            <span class="nv-hbars__track">
                                <i class="nv-hbars__fill" style="width:<?= $wPct ?>%;background:<?= htmlspecialchars($p['hue'], ENT_QUOTES, 'UTF-8') ?>"></i>
                            </span>
                            <b class="nv-hbars__v"><?= nv_fmt_local((float) $p['rev_ytd']) ?></b>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-chead">
                    <div class="nv-chead__text">
                        <h2>Vault stock &amp; velocity</h2>
                        <p>Weeks of cover at November&rsquo;s sales pace</p>
                    </div>
                    <div class="nv-seg" id="nv-an-prod-seg" role="group" aria-label="Sort products">
                        <span class="nv-seg__thumb" aria-hidden="true"></span>
                        <button type="button" data-prod-sort="revenue" aria-pressed="true">Best sellers</button>
                        <button type="button" data-prod-sort="cover" aria-pressed="false">Lowest cover</button>
                    </div>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards" id="nv-an-prod-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Mode</th>
                                <th class="is-num">Buy price</th>
                                <th>Stock</th>
                                <th>Sales, 2026</th>
                                <th class="is-num">Cover</th>
                                <th class="is-num">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nvMerchantProductAnalytics as $p):
                                $lvlCls = $p['cover_wk'] < 2.0 ? 'is-out' : ($p['cover_wk'] < 4.0 ? 'is-low' : '');
                                $covCls = $p['cover_wk'] < 2.0 ? 'nv-cover-out' : ($p['cover_wk'] < 4.0 ? 'nv-cover-warn' : '');
                                $stockPct = min(100, round(($p['stock'] / max(1, $p['stock_max'])) * 100, 1));
                                $dPath = $sparkPath($p['sold'], 96, 26);
                            ?>
                                <tr data-rev="<?= (float) $p['rev_ytd'] ?>" data-cover="<?= (float) $p['cover_wk'] ?>">
                                    <td data-label="Product">
                                        <div class="nv-ord-item">
                                            <?= nv_brand_badge_html($p['brand'], 34) ?>
                                            <div class="nv-ord-item__meta">
                                                <strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                <small><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Mode">
                                        <span class="nv-pill <?= $p['mode'] === 'Code Vault' ? 'is-info' : 'is-good' ?>"><?= htmlspecialchars($p['mode'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td data-label="Buy price" class="is-num"><?= nv_fmt_local((float) $p['buy_usd']) ?></td>
                                    <td data-label="Stock">
                                        <span class="nv-stockcell">
                                            <span class="nv-level <?= $lvlCls ?>"><i style="width:<?= $stockPct ?>%"></i></span>
                                            <small><?= (int) $p['stock'] ?> units</small>
                                        </span>
                                    </td>
                                    <td data-label="Sales, 2026">
                                        <svg class="nv-trend" viewBox="0 0 96 26" aria-hidden="true">
                                            <path d="<?= $dPath ?>" style="stroke:<?= htmlspecialchars($p['hue'], ENT_QUOTES, 'UTF-8') ?>"/>
                                        </svg>
                                    </td>
                                    <td data-label="Cover" class="is-num">
                                        <b class="<?= $covCls ?>"><?= number_format((float) $p['cover_wk'], 1) ?> wk</b>
                                    </td>
                                    <td data-label="Action" class="is-num">
                                        <?php if ($p['cover_wk'] < 4.0): ?>
                                            <a href="index.php?page=inventory&amp;tab=import" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 12px;font-size:12px">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                Restock
                                            </a>
                                        <?php else: ?>
                                            <span class="nv-muted" style="font-size:12px">Healthy</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- =========================================================
         TAB 3: CHANNELS (Tostra Donut + Dual Line + Markets + SLA bar)
         ========================================================= -->
    <div class="nv-an-panel" id="nv-an-panel-channels" role="tabpanel"<?= $activeTab === 'channels' ? '' : ' hidden' ?>>
        <div class="nv-an-stack">
            <div class="nv-an-grid2">
                <!-- Interactive SVG Donut Chart -->
                <section class="nv-card">
                    <div class="nv-chead">
                        <div class="nv-chead__text">
                            <h2>Where November&rsquo;s revenue came from</h2>
                            <p><?= nv_fmt_local((float) $novTotal) ?> in sales across 5 channels</p>
                        </div>
                    </div>
                    <div class="nv-donut" id="nv-an-donut">
                        <div class="nv-donut__box">
                            <svg viewBox="0 0 240 240" aria-hidden="true">
                                <circle cx="120" cy="120" r="80" class="nv-donut__track" stroke-width="34"/>
                                <g transform="rotate(-90 120 120)">
                                    <?php foreach ($donutSegs as $seg): ?>
                                        <circle
                                            class="nv-donut__seg"
                                            data-dseg="<?= htmlspecialchars($seg['id'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-dlabel="<?= htmlspecialchars($seg['label'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-dval="<?= htmlspecialchars(nv_fmt_local((float) $seg['v']), ENT_QUOTES, 'UTF-8') ?>"
                                            cx="120" cy="120" r="80"
                                            pathLength="100"
                                            stroke-width="34"
                                            stroke="<?= htmlspecialchars($seg['color'], ENT_QUOTES, 'UTF-8') ?>"
                                            stroke-linecap="<?= $seg['round'] ? 'round' : 'butt' ?>"
                                            stroke-dasharray="<?= number_format($seg['len'], 3, '.', '') ?> 100"
                                            stroke-dashoffset="<?= number_format(-$seg['start'], 3, '.', '') ?>"/>
                                    <?php endforeach; ?>
                                </g>
                            </svg>
                            <div class="nv-donut__center" aria-live="polite">
                                <small id="nv-an-dlabel">November</small>
                                <b id="nv-an-dval"><?= nv_fmt_local((float) $novTotal) ?></b>
                            </div>
                            <div class="nv-donut__bubbles" aria-hidden="true">
                                <?php foreach ($donutSegs as $seg):
                                    if ($seg['pct'] < 6) continue;
                                    $ang = deg2rad(($seg['mid'] / 100) * 360 - 90);
                                    $left = (0.5 + cos($ang) * (82 / 240)) * 100;
                                    $top  = (0.5 + sin($ang) * (82 / 240)) * 100;
                                ?>
                                    <span class="nv-donut__bubble" data-dbub="<?= htmlspecialchars($seg['id'], ENT_QUOTES, 'UTF-8') ?>" style="left:<?= number_format($left, 2, '.', '') ?>%;top:<?= number_format($top, 2, '.', '') ?>%">
                                        <?= (int) round($seg['pct']) ?>%
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <ul class="nv-dlegend">
                            <?php foreach ($donutSegs as $seg): ?>
                                <li data-dleg="<?= htmlspecialchars($seg['id'], ENT_QUOTES, 'UTF-8') ?>">
                                    <i style="background:<?= htmlspecialchars($seg['color'], ENT_QUOTES, 'UTF-8') ?>"></i>
                                    <?= htmlspecialchars($seg['label'], ENT_QUOTES, 'UTF-8') ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </section>

                <!-- Dual-Line Channel Trend Area Chart -->
                <section class="nv-card">
                    <div class="nv-chead">
                        <div class="nv-chead__text">
                            <h2>API &amp; bulk vs Portal &amp; checkout</h2>
                            <p>Monthly sales by acquisition channel, 2026</p>
                        </div>
                    </div>
                    <div class="nv-area" id="nv-an-area-ch" style="height:260px"></div>
                    <div class="nv-area-legend">
                        <span><i style="background:#FF8A00"></i>API &amp; bulk batches</span>
                        <span><i style="background:#151515"></i>Portal, invoices &amp; links</span>
                    </div>
                </section>
            </div>

            <div class="nv-an-grid2">
                <!-- Top markets with circular flags -->
                <section class="nv-card">
                    <div class="nv-chead">
                        <div class="nv-chead__text">
                            <h2>Top markets by orders</h2>
                            <p>30-day fulfilment volume across active corridors</p>
                        </div>
                    </div>
                    <div class="nv-hbars">
                        <?php foreach ($nvMerchantCountries as $mc):
                            $wPct = round(($mc['orders'] / $maxOrders) * 100, 1);
                            $cc = strtolower($mc['code']);
                        ?>
                            <div class="nv-hbars__row">
                                <span class="nv-hbars__label">
                                    <img class="nv-an-flag" src="https://flagcdn.com/w40/<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>.png" alt="<?= htmlspecialchars($mc['name'], ENT_QUOTES, 'UTF-8') ?> flag" loading="lazy">
                                    <span class="nv-hbars__meta">
                                        <b><?= htmlspecialchars($mc['name'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <small><?= htmlspecialchars($mc['code'], ENT_QUOTES, 'UTF-8') ?> corridor</small>
                                    </span>
                                </span>
                                <span class="nv-hbars__track">
                                    <i class="nv-hbars__fill" style="width:<?= $wPct ?>%;background:#2B5BFF"></i>
                                </span>
                                <b class="nv-hbars__v"><?= number_format((int) $mc['orders']) ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Sleek Fulfilment SLA & Delivery Health (replaces 4 ugly boxes) -->
                <section class="nv-card">
                    <div class="nv-chead">
                        <div class="nv-chead__text">
                            <h2>Fulfilment SLA &amp; delivery health</h2>
                            <p><?= number_format((int) $nvMerchantProfile['orders_30d']) ?> orders in the last 30 days</p>
                        </div>
                        <span class="nv-pill is-good"><?= number_format((float) $nvMerchantProfile['fulfilment_pct'], 1) ?>% SLA</span>
                    </div>
                    <div class="nv-sla-bar" role="img" aria-label="Fulfilment outcome distribution bar">
                        <?php foreach ($slaRows as $sr): ?>
                            <span style="width:<?= (float) $sr['pct'] ?>%;background:<?= htmlspecialchars($sr['color'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($sr['label'] . ': ' . $sr['pct'] . '%', ENT_QUOTES, 'UTF-8') ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="nv-sla-list">
                        <?php foreach ($slaRows as $sr): ?>
                            <div class="nv-sla-row">
                                <div class="nv-sla-row__left">
                                    <span class="nv-sla-row__dot" style="background:<?= htmlspecialchars($sr['color'], ENT_QUOTES, 'UTF-8') ?>"></span>
                                    <div>
                                        <b><?= htmlspecialchars($sr['label'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <small><?= number_format((int) $sr['count']) ?> orders</small>
                                    </div>
                                </div>
                                <div class="nv-sla-row__right">
                                    <?php
                                    $srTone = (string) ($sr['tone'] ?? 'is-info');
                                    $srMeta = (string) ($sr['meta'] ?? match ($srTone) {
                                        'is-good' => 'Healthy',
                                        'is-warn' => 'Queued',
                                        'is-bad'  => 'Auto-refund',
                                        default   => 'Reviewed',
                                    });
                                    ?>
                                    <span class="nv-pill <?= htmlspecialchars($srTone, ENT_QUOTES, 'UTF-8') ?>" style="font-size:11px;padding:3px 9px"><?= htmlspecialchars($srMeta, ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="nv-sla-row__pct"><?= number_format((float) $sr['pct'], 1) ?>%</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!-- =========================================================
         TAB 4: EXPORT CENTRE
         ========================================================= -->
    <div class="nv-an-panel" id="nv-an-panel-exports" role="tabpanel"<?= $activeTab === 'exports' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-exp-q" placeholder="Search report name, period or ID..." autocomplete="off">
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-exp-newbtn" style="height:38px;padding:0 16px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Export 2026 summary
                    </button>
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist" aria-label="Filter exports by format">
                <button type="button" class="nv-mkt-tab is-active" data-exp-fmt="all" role="tab" aria-selected="true">All <span class="nv-mkt-tab__n"><?= count($nvMerchantExports) ?></span></button>
                <button type="button" class="nv-mkt-tab" data-exp-fmt="csv" role="tab" aria-selected="false">CSV</button>
                <button type="button" class="nv-mkt-tab" data-exp-fmt="pdf" role="tab" aria-selected="false">PDF</button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-exp-table" data-nv-auto-pager>
                    <thead>
                        <tr>
                            <th>Report</th>
                            <th>Period</th>
                            <th>Format</th>
                            <th class="is-num">Rows</th>
                            <th>Status</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvMerchantExports as $ex): ?>
                            <tr data-exp-row data-fmt="<?= htmlspecialchars(strtolower($ex['format']), ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($ex['id'] . ' ' . $ex['name'] . ' ' . $ex['period'] . ' ' . $ex['format']), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Report">
                                    <b><?= htmlspecialchars($ex['name'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <small class="nv-mono" style="display:block;color:var(--nv-muted)"><?= htmlspecialchars($ex['id'] . ' · ' . $ex['generated'], ENT_QUOTES, 'UTF-8') ?></small>
                                </td>
                                <td data-label="Period"><?= htmlspecialchars($ex['period'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Format"><span class="nv-pill is-info"><?= htmlspecialchars($ex['format'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Rows" class="is-num"><?= number_format((int) $ex['rows']) ?></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($ex['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <button type="button" class="nv-btn-ghost" data-exp-dl="<?= htmlspecialchars($ex['id'], ENT_QUOTES, 'UTF-8') ?>" data-exp-name="<?= htmlspecialchars($ex['name'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                        Download <?= htmlspecialchars($ex['format'], ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const yearData = <?= json_encode($nvMerchantYear2026, JSON_HEX_TAG) ?>;
    const activeCur = <?= json_encode([
        'code'     => $nvActiveCur,
        'symbol'   => (string) ($nvCurMeta['symbol'] ?? '$'),
        'rate'     => (float) ($nvCurMeta['rate'] ?? 1),
        'decimals' => (int) ($nvCurMeta['decimals'] ?? 2),
    ], JSON_HEX_TAG) ?>;
    const labels = yearData.map((r) => r.m);
    const fmtUsd = (v) => {
        const val = Number(v || 0) * activeCur.rate;
        return activeCur.symbol + val.toLocaleString(undefined, { minimumFractionDigits: activeCur.decimals, maximumFractionDigits: activeCur.decimals });
    };
    const fmtAxis = (v) => {
        const val = Number(v || 0) * activeCur.rate;
        if (val >= 1e6) return activeCur.symbol + (val / 1e6).toFixed(1) + 'M';
        if (val >= 1e3) return activeCur.symbol + (val / 1e3).toFixed(val % 1000 === 0 ? 0 : 1) + 'k';
        return activeCur.symbol + Math.round(val);
    };

    function niceScale(maxVal, ticks) {
        const raw = Math.max(1, maxVal) / ticks;
        const mag = Math.pow(10, Math.floor(Math.log10(raw)));
        const n = raw / mag;
        const step = ([1, 1.2, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10].find((s) => n <= s) || 10) * mag;
        return { max: step * ticks, step };
    }

    function catmullPath(vals, maxY) {
        const W = 600, H = 220;
        const pts = vals.map((v, i) => [vals.length < 2 ? W / 2 : (i / (vals.length - 1)) * W, H - (v / maxY) * H]);
        let d = `M${pts[0][0].toFixed(1)},${pts[0][1].toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i];
            const p1 = pts[i];
            const p2 = pts[i + 1];
            const p3 = pts[i + 2] || p2;
            const c1x = p1[0] + (p2[0] - p0[0]) / 6;
            const c1y = Math.min(H, p1[1] + (p2[1] - p0[1]) / 6);
            const c2x = p2[0] - (p3[0] - p1[0]) / 6;
            const c2y = Math.min(H, p2[1] - (p3[1] - p1[1]) / 6);
            d += ` C${c1x.toFixed(1)},${c1y.toFixed(1)} ${c2x.toFixed(1)},${c2y.toFixed(1)} ${p2[0].toFixed(1)},${p2[1].toFixed(1)}`;
        }
        return { d, area: `${d} L${W},${H} L0,${H} Z` };
    }

    function renderAreaChart(container, series) {
        if (!container) return;
        const allVals = series.flatMap((s) => s.values);
        const s4 = niceScale(Math.max(1, ...allVals) * 1.08, 4);
        const s5 = niceScale(Math.max(1, ...allVals) * 1.08, 5);
        const sc = s5.max < s4.max ? s5 : s4;
        const steps = [];
        for (let v = sc.max; v >= -0.001; v -= sc.step) steps.push(Math.max(0, v));

        const fills = series.map((s, idx) => {
            const p = catmullPath(s.values, sc.max);
            return `<path class="nv-area__fill" d="${p.area}" style="fill:${s.color};fill-opacity:${idx === 0 ? 0.10 : 0.04}"></path>`;
        }).join('');
        const lines = series.map((s) => {
            const p = catmullPath(s.values, sc.max);
            return `<path class="nv-area__line${s.dash ? ' is-dash' : ''}" d="${p.d}" style="stroke:${s.color}"></path>`;
        }).join('');
        const xLabels = labels.map((lb, i) => {
            const left = (i / Math.max(1, labels.length - 1)) * 100;
            return `<span style="left:${left.toFixed(2)}%">${lb}</span>`;
        }).join('');

        container.innerHTML = `
            <div class="nv-area__grid" aria-hidden="true">${steps.map((v) => `<div><span>${fmtAxis(v)}</span></div>`).join('')}</div>
            <div class="nv-area__plot">
                <svg viewBox="0 0 600 220" preserveAspectRatio="none" aria-hidden="true">${fills}${lines}</svg>
                <div class="nv-area__hover" hidden></div>
                <div class="nv-area__labels" aria-hidden="true">${xLabels}</div>
            </div>`;

        const plot = container.querySelector('.nv-area__plot');
        const hover = container.querySelector('.nv-area__hover');
        plot.addEventListener('pointermove', (e) => {
            const rect = plot.getBoundingClientRect();
            const idx = Math.max(0, Math.min(labels.length - 1, Math.round(((e.clientX - rect.left) / Math.max(1, rect.width)) * (labels.length - 1))));
            const xPct = (idx / Math.max(1, labels.length - 1)) * 100;
            const dots = series.map((s) => {
                const topPct = 100 - ((s.values[idx] || 0) / sc.max) * 100;
                return `<i class="nv-area__dot" style="left:${xPct}%;top:${topPct}%;border-color:${s.color}"></i>`;
            }).join('');
            const rows = series.map((s) => `<span><i style="background:${s.color}"></i>${s.name}<b>${fmtUsd(s.values[idx] || 0)}</b></span>`).join('');
            const isLeft = idx > labels.length * 0.64;
            hover.hidden = false;
            hover.innerHTML = `<span class="nv-area__x" style="left:${xPct}%"></span>${dots}<div class="nv-area__tip${isLeft ? ' is-left' : ''}" style="left:${xPct}%"><small>${yearData[idx].full} 2026${yearData[idx].forecast ? ' (Forecast)' : ''}</small>${rows}</div>`;
        });
        plot.addEventListener('pointerleave', () => { hover.hidden = true; });
    }

    // Tab 1: Revenue & cost / Profit switcher
    const rcTitle = document.getElementById('nv-an-rc-title');
    const rcArea = document.getElementById('nv-an-area-rc');
    const rcLegend = document.getElementById('nv-an-rc-legend');
    function drawRc(view) {
        if (view === 'profit') {
            rcTitle.textContent = 'Net profit, 2026';
            renderAreaChart(rcArea, [{ name: 'Net profit', values: yearData.map((m) => m.profit), color: '#0A8F5E' }]);
            rcLegend.innerHTML = '<span><i style="background:#0A8F5E"></i>Net profit (margin)</span>';
        } else {
            rcTitle.textContent = 'Revenue and cost, 2026';
            renderAreaChart(rcArea, [
                { name: 'Revenue', values: yearData.map((m) => m.revenue), color: '#FF8A00' },
                { name: 'Cost', values: yearData.map((m) => m.cost), color: '#151515', dash: true },
            ]);
            rcLegend.innerHTML = '<span><i style="background:#FF8A00"></i>Gross revenue</span><span><i class="is-dash"></i>Wholesale cost</span>';
        }
    }
    drawRc('rc');
    document.querySelectorAll('#nv-an-rc-seg [data-rc-view]').forEach((btn) => {
        btn.addEventListener('click', () => drawRc(btn.dataset.rcView));
    });

    // Tab 3: Dual-line Channel Trend
    renderAreaChart(document.getElementById('nv-an-area-ch'), [
        { name: 'API & bulk', values: yearData.map((m) => m.api_bulk), color: '#FF8A00' },
        { name: 'Portal & checkout', values: yearData.map((m) => m.portal_checkout), color: '#151515' },
    ]);

    // Tab 3: Interactive SVG Donut hover sync
    const dDefaultLabel = 'November';
    const dDefaultVal = <?= json_encode(nv_fmt_local((float) $novTotal), JSON_HEX_TAG) ?>;
    const dLabelEl = document.getElementById('nv-an-dlabel');
    const dValEl = document.getElementById('nv-an-dval');
    function setDonutActive(id) {
        let lbl = dDefaultLabel, val = dDefaultVal;
        document.querySelectorAll('[data-dseg]').forEach((el) => {
            const hot = id && el.dataset.dseg === id;
            el.classList.toggle('is-hot', !!hot);
            if (hot) { lbl = el.dataset.dlabel; val = el.dataset.dval; }
        });
        document.querySelectorAll('[data-dbub]').forEach((el) => el.classList.toggle('is-hot', !!id && el.dataset.dbub === id));
        document.querySelectorAll('[data-dleg]').forEach((el) => el.classList.toggle('is-hot', !!id && el.dataset.dleg === id));
        if (dLabelEl) dLabelEl.textContent = lbl;
        if (dValEl) dValEl.textContent = val;
    }
    document.querySelectorAll('[data-dseg]').forEach((el) => {
        el.addEventListener('pointerenter', () => setDonutActive(el.dataset.dseg));
        el.addEventListener('pointerleave', () => setDonutActive(null));
    });
    document.querySelectorAll('[data-dleg]').forEach((el) => {
        el.addEventListener('pointerenter', () => setDonutActive(el.dataset.dleg));
        el.addEventListener('pointerleave', () => setDonutActive(null));
    });

    // Tab 2: Product table sorter (Best sellers vs Lowest cover)
    const prodBody = document.querySelector('#nv-an-prod-table tbody');
    document.querySelectorAll('#nv-an-prod-seg [data-prod-sort]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!prodBody) return;
            const rows = Array.from(prodBody.querySelectorAll('tr'));
            const byCover = btn.dataset.prodSort === 'cover';
            rows.sort((a, b) => byCover
                ? parseFloat(a.dataset.cover) - parseFloat(b.dataset.cover)
                : parseFloat(b.dataset.rev) - parseFloat(a.dataset.rev));
            rows.forEach((r) => prodBody.appendChild(r));
        });
    });

    // Top underline tab switcher + re-align .nv-seg thumbs on hidden-to-visible reveal
    const page = document.getElementById('nv-man-page');
    const tabBtns = Array.from(page.querySelectorAll('[data-an-tab]'));
    const panels = {
        revenue:  document.getElementById('nv-an-panel-revenue'),
        products: document.getElementById('nv-an-panel-products'),
        channels: document.getElementById('nv-an-panel-channels'),
        exports:  document.getElementById('nv-an-panel-exports'),
    };
    function showTab(key) {
        if (!panels[key]) key = 'revenue';
        tabBtns.forEach((b) => {
            const on = b.dataset.anTab === key;
            b.setAttribute('aria-selected', on ? 'true' : 'false');
            b.classList.toggle('is-active', on);
        });
        Object.entries(panels).forEach(([k, el]) => { if (el) el.hidden = (k !== key); });
        requestAnimationFrame(() => window.dispatchEvent(new Event('resize')));
        const url = new URL(window.location.href);
        url.searchParams.set('tab', key);
        window.history.replaceState({}, '', url.toString());
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => showTab(b.dataset.anTab)));

    // CSV exports
    function downloadCsv(filename, csv) {
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.nvToast?.('Downloaded ' + filename);
    }
    function exportMonthlyCsv() {
        const lines = ['Month,Revenue (USD),Cost (USD),Net Profit (USD),Orders,Forecast'];
        yearData.forEach((m) => lines.push(`${m.full} 2026,${m.revenue},${m.cost},${m.profit},${m.orders},${m.forecast ? 'Yes' : 'No'}`));
        downloadCsv('nesvra-merchant-analytics-2026.csv', lines.join('\n'));
    }
    document.getElementById('nv-an-export-btn')?.addEventListener('click', exportMonthlyCsv);
    document.getElementById('nv-exp-newbtn')?.addEventListener('click', exportMonthlyCsv);

    // Export centre search & format pills
    const expQ = document.getElementById('nv-exp-q');
    const expRows = Array.from(document.querySelectorAll('[data-exp-row]'));
    let expFmt = 'all';
    function filterExports() {
        const q = (expQ?.value || '').trim().toLowerCase();
        expRows.forEach((tr) => {
            const ok = (expFmt === 'all' || tr.dataset.fmt === expFmt) && (!q || (tr.dataset.q || '').includes(q));
            tr.style.display = ok ? '' : 'none';
        });
    }
    expQ?.addEventListener('input', filterExports);
    document.querySelectorAll('[data-exp-fmt]').forEach((p) => p.addEventListener('click', () => {
        document.querySelectorAll('[data-exp-fmt]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
        p.classList.add('is-active');
        p.setAttribute('aria-selected', 'true');
        expFmt = p.dataset.expFmt;
        filterExports();
    }));
    document.querySelectorAll('[data-exp-dl]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.expDl;
            const name = btn.dataset.expName;
            downloadCsv(`${id.toLowerCase()}.csv`, `Report ID,Report Name,Merchant,Exported At\n${id},"${name}",Brightpath Retail Ltd,${new Date().toISOString()}`);
        });
    });
})();
</script>
