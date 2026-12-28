<?php

declare(strict_types=1);
/**
 * Partner Overview Page (app/partner/pages/overview.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 */

$povE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$povProfile    = function_exists('nv_part_get_profile') ? nv_part_get_profile() : [];
$povMetrics    = function_exists('nv_part_get_metrics') ? nv_part_get_metrics() : [];
$povDaily      = array_values(function_exists('nv_part_get_daily') ? nv_part_get_daily() : []);
$povCurrency   = strtoupper((string) ($nvPartCurrency ?? 'USD'));
$povCurMeta    = is_array($nvPartCurMeta ?? null) ? $nvPartCurMeta : ['code' => 'USD', 'symbol' => '', 'rate' => 1.0, 'decimals' => 2, 'flag' => 'us'];

$povProgrammes  = nv_part_get_programmes();
$povLinks       = nv_part_get_links();
$povConversions = nv_part_get_conversions();

// Sort top performing links by earned_usd descending (top 5)
$povTopLinks = $povLinks;
usort($povTopLinks, static fn(array $a, array $b): int => ((float) ($b['earned_usd'] ?? 0)) <=> ((float) ($a['earned_usd'] ?? 0)));
$povTopLinks = array_slice($povTopLinks, 0, 5);

// Sort recent attributed conversions by date_utc descending (top 6)
$povRecentConvs = $povConversions;
usort($povRecentConvs, static fn(array $a, array $b): int => strcmp((string) ($b['date_utc'] ?? ''), (string) ($a['date_utc'] ?? '')));
$povRecentConvs = array_slice($povRecentConvs, 0, 6);

// Totals for 14-day series header summary
$povSeriesClicks = (int) array_sum(array_map(static fn(array $d): int => (int) ($d['clicks'] ?? 0), $povDaily));
$povSeriesComm   = (float) array_sum(array_map(static fn(array $d): float => (float) ($d['commission_usd'] ?? 0), $povDaily));

$povStatusClass = static function (string $status): string {
    $s = strtolower(trim($status));
    if ($s === 'approved' || $s === 'active' || $s === 'paid' || $s === 'verified') {
        return 'is-good';
    }
    if ($s === 'in review' || $s === 'pending' || $s === 'paused') {
        return 'is-warn';
    }
    if ($s === 'more info needed' || $s === 'reversed' || $s === 'rejected' || $s === 'action needed') {
        return 'is-bad';
    }
    return 'is-info';
};

$povProgIcon = static function (string $id): string {
    if ($id === 'white_label') {
        return '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>';
    }
    if ($id === 'reseller') {
        return '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>';
    }
    return '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>';
};

$povProgTone = static function (string $id): string {
    if ($id === 'white_label') {
        return 'is-violet';
    }
    if ($id === 'reseller') {
        return 'is-orange';
    }
    return 'is-blue';
};

$povChartPayload = [
    'series' => array_map(static fn(array $d): array => [
        'date'           => (string) ($d['date'] ?? ''),
        'clicks'         => (int) ($d['clicks'] ?? 0),
        'conversions'    => (int) ($d['conversions'] ?? 0),
        'commission_usd' => (float) ($d['commission_usd'] ?? 0),
    ], $povDaily),
    'currency' => [
        'code'     => $povCurrency,
        'symbol'   => (string) ($povCurMeta['symbol'] ?? ''),
        'rate'     => (float) ($povCurMeta['rate'] ?? 1.0),
        'decimals' => (int) ($povCurMeta['decimals'] ?? 2),
    ],
    'totals' => [
        'clicks'         => $povSeriesClicks,
        'commission_usd' => $povSeriesComm,
    ],
];

$povEligible   = (float) ($povMetrics['eligible_payout_usd'] ?? 0);
$povPending    = (float) ($povMetrics['pending_hold_usd'] ?? 0);
$povPaidOut    = (float) ($povMetrics['paid_out_usd'] ?? 0);
$povTotalClk   = (int) ($povMetrics['total_clicks'] ?? 0);
$povTotalCnv   = (int) ($povMetrics['total_conversions'] ?? 0);
$povConvRate   = (float) ($povMetrics['conversion_rate'] ?? 0);
$povTotalEarn  = (float) ($povMetrics['total_earned_usd'] ?? 0);
$povActiveLnks = (int) ($povMetrics['active_links'] ?? 0);
$povJsonFlags  = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pov {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* 1. Compact Horizontal Glossy Hero Card */
.nv-pov-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px 28px;
    flex-wrap: wrap;
}
.nv-pov-hero__main {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    min-width: 220px;
    flex: 1 1 240px;
}
.nv-pov-hero__flag {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    overflow: hidden;
    flex: none;
    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.55);
}
.nv-pov-hero__amt {
    margin: 0;
    font-size: clamp(30px, 3vw, 38px);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.05;
    color: #fff;
    font-variant-numeric: tabular-nums;
}
.nv-pov-hero__sub {
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.84);
}
.nv-pov-hero__stats {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pov-hero__stats .nv-pt-glass-stat {
    min-width: 138px;
    padding: 10px 15px;
}
.nv-pov-hero__cta {
    display: flex;
    align-items: center;
    flex: none;
}
.nv-pov-hero__cta .nv-pbtn--add {
    height: 44px;
    padding: 0 22px;
    font-size: 13.5px;
    white-space: nowrap;
}

/* 2. 4 KPI Cards with 40x40 Tinted Rounded-Square Icon Tiles */
.nv-pov-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(15, 23, 42, 0.055);
}
html[data-theme="dark"] .nv-pov-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(255, 255, 255, 0.065);
}
.nv-pov-kpis .nv-fig:hover {
    border-color: var(--nv-line-2);
}
.nv-pov-kpis .nv-fig__ico,
.nv-pov-kpis .nv-fig:first-child .nv-fig__ico,
.nv-pov-kpis .nv-fig:hover .nv-fig__ico {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    box-shadow: none;
    background: var(--pov-tile-bg);
    color: var(--pov-tile-fg);
}
.nv-pov-kpis .nv-fig:hover .nv-fig__ico {
    transform: translateY(-1px) scale(1.04);
}
.nv-pov-kpis .nv-fig__ico svg {
    width: 19px;
    height: 19px;
    stroke-width: 1.9;
}
.nv-pov-kpis .nv-fig__value {
    margin-top: 12px;
}
.nv-pov-kpis .nv-fig__foot {
    margin-top: 8px;
    align-items: center;
}
.nv-pov-tile {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    flex: none;
    background: var(--pov-tile-bg);
    color: var(--pov-tile-fg);
}
.nv-pov-tile svg {
    width: 19px;
    height: 19px;
    stroke-width: 1.9;
}
.nv-pov-tile.is-blue,
.nv-pov-kpis .nv-fig.is-blue {
    --pov-tile-bg: rgba(43, 91, 255, 0.11);
    --pov-tile-fg: #2b5bff;
}
.nv-pov-tile.is-emerald,
.nv-pov-kpis .nv-fig.is-emerald {
    --pov-tile-bg: rgba(10, 143, 94, 0.11);
    --pov-tile-fg: #0a8f5e;
}
.nv-pov-tile.is-violet,
.nv-pov-kpis .nv-fig.is-violet {
    --pov-tile-bg: rgba(123, 92, 250, 0.12);
    --pov-tile-fg: #6d4aff;
}
.nv-pov-tile.is-orange,
.nv-pov-kpis .nv-fig.is-orange {
    --pov-tile-bg: rgba(255, 138, 0, 0.13);
    --pov-tile-fg: #c26500;
}
html[data-theme="dark"] .nv-pov-tile.is-blue,
html[data-theme="dark"] .nv-pov-kpis .nv-fig.is-blue {
    --pov-tile-bg: rgba(96, 165, 250, 0.16);
    --pov-tile-fg: #93c5fd;
}
html[data-theme="dark"] .nv-pov-tile.is-emerald,
html[data-theme="dark"] .nv-pov-kpis .nv-fig.is-emerald {
    --pov-tile-bg: rgba(52, 211, 153, 0.16);
    --pov-tile-fg: #6ee7b7;
}
html[data-theme="dark"] .nv-pov-tile.is-violet,
html[data-theme="dark"] .nv-pov-kpis .nv-fig.is-violet {
    --pov-tile-bg: rgba(167, 139, 250, 0.18);
    --pov-tile-fg: #c4b5fd;
}
html[data-theme="dark"] .nv-pov-tile.is-orange,
html[data-theme="dark"] .nv-pov-kpis .nv-fig.is-orange {
    --pov-tile-bg: rgba(255, 138, 0, 0.2);
    --pov-tile-fg: #ffb04d;
}

/* 3. Interactive 14-day Chart Card */
.nv-pov-chart-controls {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.nv-pov-chart-total {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    font-size: 12px;
    font-weight: 500;
}
.nv-pov-chart-total strong {
    color: var(--nv-ink);
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.nv-pov-seg {
    display: inline-flex;
    align-items: center;
    padding: 3px;
    border-radius: 999px;
    background: var(--nv-card-2);
    box-shadow: inset 0 0 0 1px var(--nv-line);
}
.nv-pov-seg button {
    height: 30px;
    padding: 0 14px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted);
    transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
}
.nv-pov-seg button:hover {
    color: var(--nv-ink);
}
.nv-pov-seg button.is-active {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 2px 6px -2px rgba(15, 23, 42, 0.16), inset 0 0 0 1px var(--nv-line);
}
html[data-theme="dark"] .nv-pov-seg button.is-active {
    background: #2b2b2f;
    box-shadow: 0 2px 8px -2px rgba(0, 0, 0, 0.55), inset 0 0 0 1px rgba(255, 255, 255, 0.08);
}
.nv-pov-chart-scroll {
    overflow-x: auto;
    padding-bottom: 4px;
    scrollbar-width: thin;
}
.nv-pov-chart-inner {
    display: grid;
    grid-template-columns: 58px minmax(520px, 1fr);
    gap: 10px;
    align-items: stretch;
    padding-top: 58px;
}
.nv-pov-yaxis {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 210px;
    padding-bottom: 2px;
    text-align: right;
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-pov-plot-wrap {
    position: relative;
    min-width: 0;
}
.nv-pov-gridlines {
    position: absolute;
    inset: 0 0 0 0;
    height: 210px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    pointer-events: none;
}
.nv-pov-gridlines span {
    display: block;
    width: 100%;
    border-top: 1px dashed var(--nv-line-2);
}
.nv-pov-gridlines span:last-child {
    border-top-style: solid;
    border-top-color: var(--nv-line);
}
.nv-pov-bars {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: repeat(14, minmax(0, 1fr));
    gap: 8px;
    align-items: end;
    height: 210px;
    padding: 0 4px;
}
.nv-pov-col {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    height: 100%;
    cursor: pointer;
    outline: none;
}
.nv-pov-bar {
    width: 100%;
    max-width: 28px;
    min-height: 4px;
    border-radius: 7px 7px 2px 2px;
    background: linear-gradient(180deg, #5290f8 0%, #2b5bff 100%);
    transition: height 0.42s var(--nv-ease), background 0.28s ease, transform 0.18s var(--nv-ease), opacity 0.18s ease;
}
.nv-pov-bars.is-comm .nv-pov-bar {
    background: linear-gradient(180deg, #ffa83a 0%, #ff7a00 100%);
}
.nv-pov-col:hover .nv-pov-bar,
.nv-pov-col:focus-visible .nv-pov-bar {
    transform: translateY(-2px);
    filter: brightness(1.06);
}
.nv-pov-bars:hover .nv-pov-col:not(:hover) .nv-pov-bar {
    opacity: 0.48;
}
.nv-pov-tip {
    position: absolute;
    bottom: calc(var(--bar-h, 50%) + 10px);
    left: 50%;
    transform: translateX(-50%) translateY(4px);
    z-index: 10;
    min-width: 122px;
    padding: 7px 10px;
    border-radius: 10px;
    background: #151518;
    color: #fff;
    font-size: 11.5px;
    line-height: 1.35;
    text-align: center;
    white-space: nowrap;
    box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.45);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease, transform 0.15s ease;
}
.nv-pov-col:first-child .nv-pov-tip {
    left: 0;
    transform: translateX(0) translateY(4px);
}
.nv-pov-col:last-child .nv-pov-tip {
    left: auto;
    right: 0;
    transform: translateX(0) translateY(4px);
}
.nv-pov-tip strong {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #fff;
    font-variant-numeric: tabular-nums;
}
.nv-pov-tip small {
    display: block;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.72);
}
.nv-pov-col:hover .nv-pov-tip,
.nv-pov-col:focus-visible .nv-pov-tip {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}
.nv-pov-col:first-child:hover .nv-pov-tip,
.nv-pov-col:first-child:focus-visible .nv-pov-tip,
.nv-pov-col:last-child:hover .nv-pov-tip,
.nv-pov-col:last-child:focus-visible .nv-pov-tip {
    transform: translateX(0) translateY(0);
}
html[data-theme="dark"] .nv-pov-tip {
    background: #2b2b30;
    border: 1px solid rgba(255, 255, 255, 0.12);
}
.nv-pov-xlabels {
    display: grid;
    grid-template-columns: repeat(14, minmax(0, 1fr));
    gap: 8px;
    padding: 10px 4px 0;
    text-align: center;
    font-size: 11px;
    font-weight: 500;
    color: var(--nv-muted);
    white-space: nowrap;
}

/* 4. Compact Programme Status Strip */
.nv-pov-progs {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}
.nv-pov-prog {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 16px 18px;
    border-radius: 18px;
    background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.18);
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s var(--nv-ease), box-shadow 0.2s ease;
    min-width: 0;
}
.nv-pov-prog:hover {
    transform: translateY(-2px);
    box-shadow: inset 0 0 0 1px var(--nv-line-2), 0 14px 28px -18px rgba(15, 23, 42, 0.24);
}
.nv-pov-prog__body {
    flex: 1;
    min-width: 0;
}
.nv-pov-prog__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-pov-prog__head b {
    font-size: 14px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.25;
}
.nv-pov-prog__desc {
    margin: 6px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.nv-pov-prog__foot {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 10px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-brand-blue);
}
html[data-theme="dark"] .nv-pov-prog__foot {
    color: #93c5fd;
}

/* 5. Bottom 2-Column Row */
.nv-pov-bottom {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
}
.nv-pov-bottom .nv-card {
    min-width: 0;
}
.nv-pov-div-tag {
    display: inline-flex;
    align-items: center;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
.nv-pov-copy-btn {
    height: 30px;
    padding: 0 11px;
    font-size: 12px;
    gap: 5px;
}
.nv-pov-copy-btn svg {
    width: 13px;
    height: 13px;
}
.nv-pov-country {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.nv-pov-privacy {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}
.nv-pov-bottom .nv-table td,
.nv-pov-bottom .nv-table th {
    padding-left: 12px;
    padding-right: 12px;
}
.nv-pov-bottom .nv-table th:first-child,
.nv-pov-bottom .nv-table td:first-child {
    padding-left: 20px;
}
.nv-pov-bottom .nv-table th:last-child,
.nv-pov-bottom .nv-table td:last-child {
    padding-right: 20px;
}

@media (max-width: 1220px) {
    .nv-pov-bottom {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 960px) {
    .nv-pov-progs {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 720px) {
    .nv-pov-hero {
        flex-direction: column;
        align-items: stretch;
    }
    .nv-pov-hero__stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-pov-hero__stats .nv-pt-glass-stat {
        min-width: 0;
    }
    .nv-pov-hero__cta .nv-pbtn--add {
        width: 100%;
    }
}
/* Balanced 2-Column Hero Grid (Centered Glossy Balance Card + 2x2 KPIs) */
.nv-pov-topgrid {
    display: grid;
    grid-template-columns: minmax(300px, 370px) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}
.nv-pov-balframe {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 8px 8px 10px;
}
.nv-pov-balhead {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 24px 20px;
    gap: 10px;
    min-height: 176px;
}
.nv-pov-balhead .nv-pt-glass-pill {
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.42);
    transition: background-color 0.16s ease;
}
.nv-pov-balhead .nv-pt-glass-pill:hover {
    background: rgba(255, 255, 255, 0.28);
}
.nv-pov-balhead .nv-pov-hero__amt {
    margin: 2px 0 0;
    font-size: clamp(32px, 3.2vw, 40px);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.06;
    color: #ffffff;
    font-variant-numeric: tabular-nums;
}
.nv-pov-balmeta {
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.4;
}
.nv-pov-balmeta strong {
    color: #ffffff;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.nv-pov-baltray {
    padding: 10px 2px 2px;
}
.nv-pov-baltray .nv-pbtn--add {
    width: 100%;
    height: 44px;
    justify-content: center;
    font-size: 13.5px;
}
.nv-pov-topgrid .nv-pov-kpis {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px;
    height: 100%;
}
@media (max-width: 1024px) {
    .nv-pov-topgrid {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 560px) {
    .nv-pov-topgrid .nv-pov-kpis {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}
</style>

<div class="nv-pov">
    <!-- Balanced Hero Grid: Centered Glossy Payout Card + 2x2 KPI Grid -->
    <div class="nv-pov-topgrid">
        <section class="nv-pt-glossy-frame nv-pov-balframe" aria-label="Partner payout summary">
            <div class="nv-pt-glossy-inner nv-pov-balhead">
                <button type="button" class="nv-pt-glass-pill" onclick="window.nvPartnerBar && window.nvPartnerBar.openCurrencyModal && window.nvPartnerBar.openCurrencyModal()" aria-label="Change payout currency">
                    <span class="nv-pov-hero__flag"><?= nv_part_flag_svg((string) ($povCurMeta['flag'] ?? 'us')) ?></span>
                    <span>Eligible for payout &middot; <?= $povE($povCurrency) ?></span>
                </button>
                <h2 class="nv-pov-hero__amt"><?= $povE(nv_part_fmt($povEligible)) ?></h2>
                <div class="nv-pov-balmeta">
                    Pending hold <strong><?= $povE(nv_part_fmt($povPending)) ?></strong> &middot; Paid out <strong><?= $povE(nv_part_fmt($povPaidOut)) ?></strong>
                </div>
            </div>
            <div class="nv-pov-baltray">
                <a href="index.php?page=payouts" class="nv-pbtn nv-pbtn--add">
                    Request payout
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>
            </div>
        </section>

        <!-- 2x2 Tostra KPI Cards -->
        <section class="nv-figs nv-pov-kpis" aria-label="Partner key metrics">
        <article class="nv-fig is-blue">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Total clicks</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 9l5 12 1.8-5.2L21 14 9 9z"/>
                        <path d="M7.2 2.2L8 5.1"/>
                        <path d="M5.1 8L2.2 7.2"/>
                        <path d="M14 4.1L12 6"/>
                        <path d="M6 12L4.1 14"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $povE(number_format($povTotalClk)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= $povE(number_format($povActiveLnks)) ?> active tracked <?= $povActiveLnks === 1 ? 'link' : 'links' ?></span>
            </div>
        </article>

        <article class="nv-fig is-emerald">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Attributed conversions</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $povE(number_format($povTotalCnv)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">Privacy-safe orders (no PII)</span>
            </div>
        </article>

        <article class="nv-fig is-violet">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Conversion rate</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="5" x2="5" y2="19"/>
                        <circle cx="6.5" cy="6.5" r="2.5"/>
                        <circle cx="17.5" cy="17.5" r="2.5"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $povE(number_format($povConvRate, 2) . '%') ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">30-day attribution window</span>
            </div>
        </article>

        <article class="nv-fig is-orange">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Total earned</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/>
                        <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/>
                        <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $povE(nv_part_fmt($povTotalEarn)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">Lifetime across active campaigns</span>
            </div>
        </article>
        </section>
    </div>

    <!-- 3. Interactive 14-day Clicks & Commissions Chart Card -->
    <section class="nv-card" aria-label="14-day clicks and commissions chart" id="nv-pov-chart-card">
        <div class="nv-chead">
            <div>
                <h2>14-day performance</h2>
                <small id="nv-pov-chart-sub">Daily tracked clicks across all affiliate links</small>
            </div>
            <div class="nv-pov-chart-controls">
                <span class="nv-pov-chart-total">
                    <span id="nv-pov-chart-total-lbl">14-day clicks:</span>
                    <strong id="nv-pov-chart-total-val"><?= $povE(number_format($povSeriesClicks)) ?></strong>
                </span>
                <div class="nv-pov-seg" role="group" aria-label="Chart metric toggle">
                    <button type="button" class="is-active" data-pov-metric="clicks" aria-pressed="true">Clicks</button>
                    <button type="button" data-pov-metric="commissions" aria-pressed="false">Commissions</button>
                </div>
            </div>
        </div>

        <div class="nv-pov-chart-scroll">
            <div class="nv-pov-chart-inner">
                <div class="nv-pov-yaxis" id="nv-pov-yaxis" aria-hidden="true">
                    <span>-</span>
                    <span>-</span>
                    <span>0</span>
                </div>
                <div class="nv-pov-plot-wrap">
                    <div class="nv-pov-gridlines" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="nv-pov-bars" id="nv-pov-bars"></div>
                    <div class="nv-pov-xlabels" id="nv-pov-xlabels"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Compact Programme Status Strip -->
    <section class="nv-pov-progs" aria-label="Partner programme statuses">
        <?php foreach ($povProgrammes as $prog): ?>
            <?php
            $pId     = (string) ($prog['id'] ?? 'affiliate');
            $pName   = (string) ($prog['name'] ?? '');
            $pStatus = (string) ($prog['status'] ?? 'Not started');
            $pSum    = (string) ($prog['summary'] ?? '');
            $pClass  = $povStatusClass($pStatus);
            $pTone   = $povProgTone($pId);
            ?>
            <a href="index.php?page=application" class="nv-pov-prog">
                <span class="nv-pov-tile <?= $povE($pTone) ?>" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $povProgIcon($pId) ?></svg>
                </span>
                <div class="nv-pov-prog__body">
                    <div class="nv-pov-prog__head">
                        <b><?= $povE($pName) ?></b>
                        <span class="nv-pill <?= $povE($pClass) ?>"><?= $povE($pStatus) ?></span>
                    </div>
                    <p class="nv-pov-prog__desc"><?= $povE($pSum) ?></p>
                    <span class="nv-pov-prog__foot">
                        View programme
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- 5. 2-Column Bottom Row -->
    <section class="nv-pov-bottom" aria-label="Links and recent conversions">
        <!-- Top Performing Links -->
        <article class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <h2>Top performing links</h2>
                    <small>Ranked by attributed commission earned</small>
                </div>
                <a href="index.php?page=links" class="nv-link-pill">
                    Manage links
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Link / Campaign</th>
                            <th>Division</th>
                            <th class="is-right">Clicks</th>
                            <th class="is-right">Earned</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($povTopLinks as $lnk): ?>
                            <?php
                            $lUrl      = (string) ($lnk['url'] ?? '');
                            $lCode     = (string) ($lnk['code'] ?? '');
                            $lCampaign = (string) ($lnk['campaign'] ?? '');
                            $lDiv      = (string) ($lnk['division'] ?? '');
                            $lClicks   = (int) ($lnk['clicks'] ?? 0);
                            $lEarned   = (float) ($lnk['earned_usd'] ?? 0);
                            ?>
                            <tr>
                                <td data-label="Link / Campaign">
                                    <b><?= $povE($lCampaign) ?></b>
                                    <small class="nv-mono"><?= $povE($lCode) ?></small>
                                </td>
                                <td data-label="Division">
                                    <span class="nv-pov-div-tag"><?= $povE($lDiv) ?></span>
                                </td>
                                <td class="is-right" data-label="Clicks"><?= $povE(number_format($lClicks)) ?></td>
                                <td class="is-right" data-label="Earned"><b><?= $povE(nv_part_fmt($lEarned)) ?></b></td>
                                <td class="is-right" data-label="Action">
                                    <button
                                        type="button"
                                        class="nv-pbtn nv-pbtn--ghost nv-pov-copy-btn"
                                        data-pov-copy-url="<?= $povE($lUrl) ?>"
                                        data-pov-copy-code="<?= $povE($lCode) ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="9" y="9" width="13" height="13" rx="2"/>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                        </svg>
                                        Copy URL
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </article>

        <!-- Recent Attributed Conversions (Privacy-Safe) -->
        <article class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h2>Recent attributed conversions</h2>
                        <span class="nv-pov-privacy">Privacy-safe</span>
                    </div>
                    <small>Masked order references with zero customer PII</small>
                </div>
                <a href="index.php?page=conversions" class="nv-link-pill">
                    View all
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Order ref</th>
                            <th>Country</th>
                            <th>Division</th>
                            <th class="is-right">Commission</th>
                            <th class="is-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($povRecentConvs as $cnv): ?>
                            <?php
                            $cRef    = (string) ($cnv['order_ref'] ?? '');
                            $cDate   = (string) ($cnv['date_utc'] ?? '');
                            $cTs     = $cDate !== '' ? strtotime($cDate) : false;
                            $cLabel  = $cTs ? gmdate('M d, Y', $cTs) : $cDate;
                            $cCtry   = (string) ($cnv['country'] ?? '');
                            $cFlag   = (string) ($cnv['flag'] ?? 'us');
                            $cDiv    = (string) ($cnv['division'] ?? '');
                            $cComm   = (float) ($cnv['commission_usd'] ?? 0);
                            $cStatus = (string) ($cnv['status'] ?? 'Pending');
                            ?>
                            <tr>
                                <td data-label="Order ref">
                                    <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $povE($cRef) ?></b>
                                    <small><?= $povE($cLabel) ?></small>
                                </td>
                                <td data-label="Country">
                                    <span class="nv-pov-country">
                                        <span class="nv-pt-flag"><?= nv_part_flag_svg($cFlag) ?></span>
                                        <span><?= $povE($cCtry) ?></span>
                                    </span>
                                </td>
                                <td data-label="Division">
                                    <span class="nv-pov-div-tag"><?= $povE($cDiv) ?></span>
                                </td>
                                <td class="is-right" data-label="Commission"><b><?= $povE(nv_part_fmt($cComm)) ?></b></td>
                                <td class="is-right" data-label="Status">
                                    <span class="nv-pill <?= $povE($povStatusClass($cStatus)) ?>"><?= $povE($cStatus) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($povChartPayload, $povJsonFlags) ?>;
    const barsEl = document.getElementById('nv-pov-bars');
    const xEl = document.getElementById('nv-pov-xlabels');
    const yEl = document.getElementById('nv-pov-yaxis');
    const subEl = document.getElementById('nv-pov-chart-sub');
    const totLblEl = document.getElementById('nv-pov-chart-total-lbl');
    const totValEl = document.getElementById('nv-pov-chart-total-val');
    const btns = Array.from(document.querySelectorAll('[data-pov-metric]'));

    const cur = data.currency || { code: 'USD', symbol: '', rate: 1, decimals: 2 };

    function fmtNum(val) {
        return Number(val || 0).toLocaleString(undefined, { maximumFractionDigits: 0 });
    }

    function fmtMoney(usd) {
        const converted = Number(usd || 0) * Number(cur.rate || 1);
        const dec = Number.isInteger(cur.decimals) ? cur.decimals : 2;
        return String(cur.symbol || '') + converted.toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function fmtAxisMoney(val) {
        const dec = Number(cur.decimals || 0);
        const abs = Math.abs(val);
        if (abs >= 1000000) return String(cur.symbol || '') + (val / 1000000).toFixed(1) + 'M';
        if (abs >= 1000) return String(cur.symbol || '') + (val / 1000).toFixed(1) + 'K';
        return String(cur.symbol || '') + Number(val || 0).toLocaleString(undefined, { maximumFractionDigits: dec });
    }

    function niceMax(v) {
        if (v <= 0) return 10;
        const pow = Math.pow(10, Math.floor(Math.log10(v)));
        const n = v / pow;
        if (n <= 1.2) return 1.2 * pow;
        if (n <= 1.5) return 1.5 * pow;
        if (n <= 2) return 2 * pow;
        if (n <= 2.5) return 2.5 * pow;
        if (n <= 5) return 5 * pow;
        return 10 * pow;
    }

    let currentMetric = 'clicks';
    const series = Array.isArray(data.series) ? data.series : [];

    // Build DOM columns once for smooth CSS height transitions on toggle
    function initChart() {
        if (!barsEl || !xEl) return;
        barsEl.innerHTML = '';
        xEl.innerHTML = '';
        series.forEach((pt, idx) => {
            const col = document.createElement('div');
            col.className = 'nv-pov-col';
            col.setAttribute('tabindex', '0');

            const tip = document.createElement('div');
            tip.className = 'nv-pov-tip';

            const bar = document.createElement('div');
            bar.className = 'nv-pov-bar';
            bar.style.height = '6%';

            col.appendChild(tip);
            col.appendChild(bar);
            barsEl.appendChild(col);

            const xl = document.createElement('span');
            xl.textContent = (idx % 2 === 0 || idx === series.length - 1) ? String(pt.date || '') : '';
            xl.title = String(pt.date || '');
            xEl.appendChild(xl);
        });
    }

    function render(metric) {
        currentMetric = metric === 'commissions' ? 'commissions' : 'clicks';
        const isComm = currentMetric === 'commissions';

        if (barsEl) barsEl.classList.toggle('is-comm', isComm);
        btns.forEach((b) => {
            const active = b.getAttribute('data-pov-metric') === currentMetric;
            b.classList.toggle('is-active', active);
            b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const rawVals = series.map((pt) => isComm ? Number(pt.commission_usd || 0) * Number(cur.rate || 1) : Number(pt.clicks || 0));
        const maxVal = niceMax(Math.max(1, ...rawVals));

        if (yEl) {
            const spans = yEl.querySelectorAll('span');
            if (spans.length === 3) {
                spans[0].textContent = isComm ? fmtAxisMoney(maxVal) : fmtNum(maxVal);
                spans[1].textContent = isComm ? fmtAxisMoney(maxVal / 2) : fmtNum(maxVal / 2);
                spans[2].textContent = isComm ? fmtAxisMoney(0) : '0';
            }
        }

        if (subEl) {
            subEl.textContent = isComm
                ? 'Daily attributed commissions in ' + String(cur.code || 'USD')
                : 'Daily tracked clicks across all affiliate links';
        }
        if (totLblEl) totLblEl.textContent = isComm ? '14-day earned:' : '14-day clicks:';
        if (totValEl) {
            totValEl.textContent = isComm
                ? fmtMoney(data.totals ? data.totals.commission_usd : 0)
                : fmtNum(data.totals ? data.totals.clicks : 0);
        }

        const cols = barsEl ? barsEl.querySelectorAll('.nv-pov-col') : [];
        series.forEach((pt, idx) => {
            const col = cols[idx];
            if (!col) return;
            const val = rawVals[idx];
            const pct = Math.max(4, Math.min(100, (val / maxVal) * 100));
            const bar = col.querySelector('.nv-pov-bar');
            const tip = col.querySelector('.nv-pov-tip');
            if (bar) bar.style.height = pct.toFixed(2) + '%';
            col.style.setProperty('--bar-h', pct.toFixed(2) + '%');

            const labelVal = isComm ? fmtMoney(pt.commission_usd) : (fmtNum(pt.clicks) + ' clicks');
            const subLine = String(pt.date || '') + ' · ' + fmtNum(pt.conversions) + ' conv.';
            col.setAttribute('aria-label', String(pt.date || '') + ': ' + labelVal);
            if (tip) {
                tip.textContent = '';
                const st = document.createElement('strong');
                st.textContent = labelVal;
                const sm = document.createElement('small');
                sm.textContent = subLine;
                tip.appendChild(st);
                tip.appendChild(sm);
            }
        });
    }

    initChart();
    render('clicks');

    btns.forEach((btn) => {
        btn.addEventListener('click', () => {
            render(btn.getAttribute('data-pov-metric') || 'clicks');
        });
    });

    document.querySelectorAll('[data-pov-copy-url]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.getAttribute('data-pov-copy-url') || '';
            const code = btn.getAttribute('data-pov-copy-code') || 'link';
            if (window.nvPartnerUi && typeof window.nvPartnerUi.copy === 'function') {
                window.nvPartnerUi.copy(url, 'Copied tracking URL for ' + code + '.');
            }
        });
    });
})();
</script>
