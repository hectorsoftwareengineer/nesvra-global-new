<?php

declare(strict_types=1);
/**
 * Partner White-label Storefront Analytics (app/partner/pages/usage.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pusg-*.
 */

$pusgE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pusgTenant = function_exists('nv_part_get_tenant')
    ? nv_part_get_tenant()
    : (is_array($nvPartTenant ?? null) ? $nvPartTenant : []);

$pusgBrand    = trim((string) ($pusgTenant['brand'] ?? 'Storefront'));
$pusgDomain   = trim((string) ($pusgTenant['domain'] ?? ''));
$pusgCurrency = strtoupper((string) ($nvPartCurrency ?? ($nvPartCurMeta['code'] ?? 'USD')));
$pusgCurMeta  = is_array($nvPartCurMeta ?? null)
    ? $nvPartCurMeta
    : ['code' => $pusgCurrency, 'symbol' => '', 'rate' => 1.0, 'decimals' => 2];

// Storefront analytics hydrated from GET /api/partner/usage via nv_part_get_usage()
$pusgUsage         = function_exists('nv_part_get_usage') ? nv_part_get_usage() : [];
$pusgDivisions     = is_array($pusgUsage['divisions'] ?? null) ? array_values($pusgUsage['divisions']) : [];
$pusgMarketMetrics = is_array($pusgUsage['market_metrics'] ?? null) ? $pusgUsage['market_metrics'] : [];
$pusgMarginUsd     = (float) ($pusgUsage['margin_usd'] ?? 0.0);

$pusgRawMarkets = is_array($pusgTenant['markets'] ?? null) ? $pusgTenant['markets'] : [];
$pusgMarkets = [];
foreach ($pusgRawMarkets as $m) {
    $code = strtoupper(trim((string) ($m['code'] ?? '')));
    if ($code === '') {
        continue;
    }
    $stats = $pusgMarketMetrics[$code] ?? ['visits' => 0, 'orders' => 0, 'gmv_usd' => 0.0];
    $visits = (int) $stats['visits'];
    $orders = (int) $stats['orders'];
    $gmvUsd = (float) $stats['gmv_usd'];
    $pusgMarkets[] = [
        'code'    => $code,
        'name'    => (string) ($m['name'] ?? $code),
        'flag'    => strtolower(trim((string) ($m['flag'] ?? $code))),
        'visits'  => $visits,
        'orders'  => $orders,
        'conv'    => $visits > 0 ? round(($orders / $visits) * 100, 2) : 0.0,
        'gmv_usd' => $gmvUsd,
    ];
}
usort($pusgMarkets, static fn(array $a, array $b): int => $b['orders'] <=> $a['orders']);

$pusgTotalVisits = (int) array_sum(array_column($pusgMarkets, 'visits'));
$pusgTotalOrders = (int) array_sum(array_column($pusgMarkets, 'orders'));
$pusgTotalGmvUsd = round((float) array_sum(array_column($pusgMarkets, 'gmv_usd')), 2);
$pusgDivOrderSum = (int) array_sum(array_column($pusgDivisions, 'orders'));
$pusgMarginPct   = $pusgTotalGmvUsd > 0 ? round(($pusgMarginUsd / $pusgTotalGmvUsd) * 100, 1) : 0.0;
$pusgOverallConv = $pusgTotalVisits > 0 ? round(($pusgTotalOrders / $pusgTotalVisits) * 100, 2) : 0.0;
$pusgAovUsd      = $pusgTotalOrders > 0 ? round($pusgTotalGmvUsd / $pusgTotalOrders, 2) : 0.0;

$pusgRate = (float) ($pusgCurMeta['rate'] ?? 1.0);
$pusgDec  = (int) ($pusgCurMeta['decimals'] ?? 2);

$pusgExportPayload = [
    'brand'    => $pusgBrand,
    'domain'   => $pusgDomain,
    'currency' => $pusgCurrency,
    'rate'     => $pusgRate,
    'decimals' => $pusgDec,
    'summary'  => [
        'visits'     => $pusgTotalVisits,
        'orders'     => $pusgTotalOrders,
        'conversion' => $pusgOverallConv,
        'gmv_usd'    => $pusgTotalGmvUsd,
        'margin_usd' => $pusgMarginUsd,
    ],
    'divisions' => array_map(static function (array $d) use ($pusgDivOrderSum): array {
        $ord = (int) $d['orders'];
        return [
            'name'    => (string) $d['name'],
            'orders'  => $ord,
            'share'   => $pusgDivOrderSum > 0 ? round(($ord / $pusgDivOrderSum) * 100, 1) : 0.0,
            'gmv_usd' => (float) $d['gmv_usd'],
        ];
    }, $pusgDivisions),
    'markets' => array_map(static fn(array $m): array => [
        'code'    => (string) $m['code'],
        'name'    => (string) $m['name'],
        'visits'  => (int) $m['visits'],
        'orders'  => (int) $m['orders'],
        'conv'    => (float) $m['conv'],
        'gmv_usd' => (float) $m['gmv_usd'],
    ], $pusgMarkets),
];
$pusgJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pusg {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pusg-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pusg-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-pusg-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pusg-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pusg-head__cta {
    height: 42px;
    padding: 0 20px;
    white-space: nowrap;
}

/* 4 KPI Cards with 40x40 Tinted Icon Tiles */
.nv-pusg-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(15, 23, 42, 0.055);
}
html[data-theme="dark"] .nv-pusg-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(255, 255, 255, 0.065);
}
.nv-pusg-kpis .nv-fig:hover {
    border-color: var(--nv-line-2);
}
.nv-pusg-kpis .nv-fig__ico,
.nv-pusg-kpis .nv-fig:first-child .nv-fig__ico,
.nv-pusg-kpis .nv-fig:hover .nv-fig__ico {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    box-shadow: none;
    background: var(--pusg-tile-bg);
    color: var(--pusg-tile-fg);
}
.nv-pusg-kpis .nv-fig:hover .nv-fig__ico {
    transform: translateY(-1px) scale(1.04);
}
.nv-pusg-kpis .nv-fig__ico svg {
    width: 19px;
    height: 19px;
    stroke-width: 1.9;
}
.nv-pusg-kpis .nv-fig__value {
    margin-top: 12px;
}
.nv-pusg-kpis .nv-fig__foot {
    margin-top: 8px;
    align-items: center;
}
.nv-pusg-kpis .nv-fig.is-blue {
    --pusg-tile-bg: rgba(43, 91, 255, 0.11);
    --pusg-tile-fg: #2b5bff;
}
.nv-pusg-kpis .nv-fig.is-emerald {
    --pusg-tile-bg: rgba(10, 143, 94, 0.11);
    --pusg-tile-fg: #0a8f5e;
}
.nv-pusg-kpis .nv-fig.is-orange {
    --pusg-tile-bg: rgba(255, 138, 0, 0.13);
    --pusg-tile-fg: #c26500;
}
.nv-pusg-kpis .nv-fig.is-violet {
    --pusg-tile-bg: rgba(123, 92, 250, 0.12);
    --pusg-tile-fg: #6d4aff;
}
html[data-theme="dark"] .nv-pusg-kpis .nv-fig.is-blue {
    --pusg-tile-bg: rgba(96, 165, 250, 0.16);
    --pusg-tile-fg: #93c5fd;
}
html[data-theme="dark"] .nv-pusg-kpis .nv-fig.is-emerald {
    --pusg-tile-bg: rgba(52, 211, 153, 0.16);
    --pusg-tile-fg: #6ee7b7;
}
html[data-theme="dark"] .nv-pusg-kpis .nv-fig.is-orange {
    --pusg-tile-bg: rgba(255, 138, 0, 0.2);
    --pusg-tile-fg: #ffb04d;
}
html[data-theme="dark"] .nv-pusg-kpis .nv-fig.is-violet {
    --pusg-tile-bg: rgba(167, 139, 250, 0.18);
    --pusg-tile-fg: #c4b5fd;
}

/* Main Content Grid */
.nv-pusg-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
}

/* Orders by Division Card */
.nv-pusg-divs {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.nv-pusg-div {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.nv-pusg-div__top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.nv-pusg-div__name {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-pusg-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex: none;
    background: var(--pusg-bar-solid);
}
.nv-pusg-div__stats {
    display: inline-flex;
    align-items: baseline;
    gap: 10px;
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-pusg-div__stats strong {
    color: var(--nv-ink);
    font-weight: 700;
}
.nv-pusg-div__pct {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    min-width: 44px;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pusg-track {
    width: 100%;
    height: 10px;
    border-radius: 999px;
    background: var(--nv-card-2);
    box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}
html[data-theme="dark"] .nv-pusg-track {
    background: rgba(255, 255, 255, 0.07);
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.35);
}
.nv-pusg-fill {
    height: 100%;
    border-radius: 999px;
    background: var(--pusg-bar-grad);
    transition: width 0.45s var(--nv-ease);
}
.nv-pusg-div.is-orange {
    --pusg-bar-solid: #ff8a00;
    --pusg-bar-grad: linear-gradient(90deg, #ff8a00 0%, #ffa940 100%);
}
.nv-pusg-div.is-blue {
    --pusg-bar-solid: #2b5bff;
    --pusg-bar-grad: linear-gradient(90deg, #2b5bff 0%, #5b8eff 100%);
}
.nv-pusg-div.is-violet {
    --pusg-bar-solid: #7b5cfa;
    --pusg-bar-grad: linear-gradient(90deg, #6d4aff 0%, #9b82ff 100%);
}
.nv-pusg-div.is-emerald {
    --pusg-bar-solid: #0a8f5e;
    --pusg-bar-grad: linear-gradient(90deg, #0a8f5e 0%, #24b981 100%);
}
.nv-pusg-div.is-sky {
    --pusg-bar-solid: #0284c7;
    --pusg-bar-grad: linear-gradient(90deg, #0284c7 0%, #38bdf8 100%);
}
.nv-pusg-divfoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px 16px;
    padding-top: 14px;
    margin-top: 4px;
    border-top: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-pusg-divfoot strong {
    color: var(--nv-ink);
    font-weight: 700;
}

/* Top Markets Table */
.nv-pusg-card .nv-table th,
.nv-pusg-card .nv-table td {
    padding-left: 14px;
    padding-right: 14px;
}
.nv-pusg-card .nv-table th:first-child,
.nv-pusg-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-pusg-card .nv-table th:last-child,
.nv-pusg-card .nv-table td:last-child {
    padding-right: 20px;
}
.nv-pusg-market {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    white-space: nowrap;
}
.nv-pusg-flag {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
    box-shadow: inset 0 0 0 1px var(--nv-line-2);
}
.nv-pusg-market__copy {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
}
.nv-pusg-market__copy b {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-pusg-market__copy small {
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}
.nv-pusg-num {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.nv-pusg-conv {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    min-width: 58px;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
}
.nv-pusg-conv.is-strong {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}
.nv-pusg-card .nv-table tfoot td {
    padding-top: 13px;
    padding-bottom: 13px;
    border-top: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    font-size: 13px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pusg-total-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 26px;
    padding: 0 10px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
    font-variant-numeric: tabular-nums;
}

@media (max-width: 720px) {
    .nv-pusg-title {
        font-size: 21px;
    }
    .nv-pusg-head__cta {
        width: 100%;
    }
    .nv-pusg-card .nv-table tfoot td {
        background: transparent;
    }
}
</style>

<div class="nv-pusg" id="nv-pusg-page">
    <!-- Header -->
    <div class="nv-pusg-head" style="justify-content:flex-end">
        <button type="button" class="nv-pbtn nv-pbtn--add nv-pusg-head__cta" id="nv-pusg-export-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export report CSV
        </button>
    </div>

    <!-- 4 Tostra KPI Cards -->
    <section class="nv-figs nv-pusg-kpis" aria-label="Storefront performance metrics">
        <article class="nv-fig is-blue">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Storefront visits</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pusgE(number_format($pusgTotalVisits)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= $pusgE(count($pusgMarkets)) ?> active storefront markets</span>
            </div>
        </article>

        <article class="nv-fig is-emerald">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Storefront orders</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pusgE(number_format($pusgTotalOrders)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= $pusgE(number_format($pusgOverallConv, 2)) ?>% overall conversion</span>
            </div>
        </article>

        <article class="nv-fig is-orange">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Gross volume</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pusgE(nv_part_fmt($pusgTotalGmvUsd)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= $pusgE(nv_part_fmt($pusgAovUsd)) ?> avg. order value</span>
            </div>
        </article>

        <article class="nv-fig is-violet">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Partner margin</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                        <polyline points="17 6 23 6 23 12"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pusgE(nv_part_fmt($pusgMarginUsd)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= $pusgE(number_format($pusgMarginPct, 1)) ?>% blended net margin</span>
            </div>
        </article>
    </section>

    <div class="nv-pusg-grid">
        <!-- Orders by Division Card -->
        <section class="nv-card" aria-label="Orders by division">
            <div class="nv-chead">
                <div>
                    <h2>Orders by division</h2>
                    <small>Order distribution across active product categories</small>
                </div>
                <span class="nv-pusg-total-pill"><?= $pusgE(number_format($pusgDivOrderSum)) ?> total orders</span>
            </div>

            <div class="nv-pusg-divs">
                <?php foreach ($pusgDivisions as $div):
                    $dName   = (string) ($div['name'] ?? '');
                    $dOrders = (int) ($div['orders'] ?? 0);
                    $dGmvUsd = (float) ($div['gmv_usd'] ?? 0.0);
                    $dTone   = (string) ($div['tone'] ?? 'blue');
                    $dShare  = $pusgDivOrderSum > 0 ? round(($dOrders / $pusgDivOrderSum) * 100, 1) : 0.0;
                    $dWidth  = $pusgDivOrderSum > 0 ? max(3, min(100, round(($dOrders / $pusgDivOrderSum) * 100, 2))) : 0;
                ?>
                    <div class="nv-pusg-div is-<?= $pusgE($dTone) ?>">
                        <div class="nv-pusg-div__top">
                            <span class="nv-pusg-div__name">
                                <span class="nv-pusg-dot" aria-hidden="true"></span>
                                <?= $pusgE($dName) ?>
                            </span>
                            <span class="nv-pusg-div__stats">
                                <span><strong><?= $pusgE(number_format($dOrders)) ?></strong> orders</span>
                                <span>&middot;</span>
                                <span><?= $pusgE(nv_part_fmt($dGmvUsd)) ?></span>
                                <span class="nv-pusg-div__pct"><?= $pusgE(number_format($dShare, 1)) ?>%</span>
                            </span>
                        </div>
                        <div class="nv-pusg-track" role="progressbar" aria-label="<?= $pusgE($dName) ?> share of orders" aria-valuenow="<?= $pusgE((string) $dShare) ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="nv-pusg-fill" style="width:<?= $pusgE((string) $dWidth) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="nv-pusg-divfoot">
                    <span>Total reconciled across 5 divisions: <strong><?= $pusgE(number_format($pusgDivOrderSum)) ?> orders</strong></span>
                    <span>Total GMV: <strong><?= $pusgE(nv_part_fmt($pusgTotalGmvUsd)) ?></strong> (<?= $pusgE($pusgCurrency) ?>)</span>
                </div>
            </div>
        </section>

        <!-- Top Markets Table -->
        <section class="nv-card nv-card--flush nv-pusg-card" aria-label="Top markets performance">
            <div class="nv-chead">
                <div>
                    <h2>Top markets</h2>
                    <small>Hydrated from approved markets for <?= $pusgE($pusgBrand) ?></small>
                </div>
                <span class="nv-pusg-total-pill"><?= $pusgE(count($pusgMarkets)) ?> markets &middot; <?= $pusgE($pusgCurrency) ?></span>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Market</th>
                            <th class="is-right">Visits</th>
                            <th class="is-right">Orders</th>
                            <th class="is-right">Conversion %</th>
                            <th class="is-right">GMV</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pusgMarkets as $mkt):
                            $mCode   = (string) $mkt['code'];
                            $mName   = (string) $mkt['name'];
                            $mFlag   = (string) $mkt['flag'];
                            $mVisits = (int) $mkt['visits'];
                            $mOrders = (int) $mkt['orders'];
                            $mConv   = (float) $mkt['conv'];
                            $mGmvUsd = (float) $mkt['gmv_usd'];
                        ?>
                            <tr>
                                <td data-label="Market">
                                    <span class="nv-pusg-market">
                                        <span class="nv-pusg-flag"><?= nv_part_flag_svg($mFlag) ?></span>
                                        <span class="nv-pusg-market__copy">
                                            <b><?= $pusgE($mName) ?></b>
                                            <small><?= $pusgE($mCode) ?></small>
                                        </span>
                                    </span>
                                </td>
                                <td class="is-right nv-pusg-num" data-label="Visits"><?= $pusgE(number_format($mVisits)) ?></td>
                                <td class="is-right nv-pusg-num" data-label="Orders"><b><?= $pusgE(number_format($mOrders)) ?></b></td>
                                <td class="is-right nv-pusg-num" data-label="Conversion %">
                                    <span class="nv-pusg-conv <?= $mConv >= 4.6 ? 'is-strong' : '' ?>"><?= $pusgE(number_format($mConv, 2)) ?>%</span>
                                </td>
                                <td class="is-right nv-pusg-num" data-label="GMV"><b><?= $pusgE(nv_part_fmt($mGmvUsd)) ?></b></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td data-label="Total">All approved markets</td>
                            <td class="is-right nv-pusg-num" data-label="Visits"><?= $pusgE(number_format($pusgTotalVisits)) ?></td>
                            <td class="is-right nv-pusg-num" data-label="Orders"><?= $pusgE(number_format($pusgTotalOrders)) ?></td>
                            <td class="is-right nv-pusg-num" data-label="Conversion %"><?= $pusgE(number_format($pusgOverallConv, 2)) ?>%</td>
                            <td class="is-right nv-pusg-num" data-label="GMV"><?= $pusgE(nv_part_fmt($pusgTotalGmvUsd)) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const report = <?= json_encode($pusgExportPayload, $pusgJsonFlags) ?>;
    const exportBtn = document.getElementById('nv-pusg-export-btn');

    function csvCell(val) {
        let s = String(val === null || val === undefined ? '' : val);
        if (/^[=+\-@\t\r]/.test(s)) {
            s = "'" + s;
        }
        if (/[",\r\n]/.test(s)) {
            s = '"' + s.replace(/"/g, '""') + '"';
        }
        return s;
    }

    function toCurAmount(usd) {
        const rate = Number(report.rate || 1);
        const dec = Number.isInteger(report.decimals) ? report.decimals : 2;
        return (Number(usd || 0) * rate).toFixed(dec);
    }

    function buildCsv() {
        const cur = String(report.currency || 'USD');
        const rows = [
            ['Section', 'Name', 'Code', 'Visits', 'Orders', 'Share %', 'Conversion %', 'GMV (' + cur + ')', 'Partner Margin (' + cur + ')'],
            [
                'Summary',
                report.brand || 'Storefront',
                report.domain || '',
                report.summary.visits,
                report.summary.orders,
                '100.0',
                Number(report.summary.conversion || 0).toFixed(2),
                toCurAmount(report.summary.gmv_usd),
                toCurAmount(report.summary.margin_usd),
            ],
        ];

        (Array.isArray(report.divisions) ? report.divisions : []).forEach((d) => {
            rows.push([
                'Division',
                d.name,
                '',
                '',
                d.orders,
                Number(d.share || 0).toFixed(1),
                '',
                toCurAmount(d.gmv_usd),
                '',
            ]);
        });

        (Array.isArray(report.markets) ? report.markets : []).forEach((m) => {
            rows.push([
                'Market',
                m.name,
                m.code,
                m.visits,
                m.orders,
                '',
                Number(m.conv || 0).toFixed(2),
                toCurAmount(m.gmv_usd),
                '',
            ]);
        });

        return rows.map((r) => r.map(csvCell).join(',')).join('\r\n') + '\r\n';
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            const csv = buildCsv();
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const slug = String(report.brand || 'storefront')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '') || 'storefront';
            const filename = slug + '-analytics-' + String(report.currency || 'USD').toLowerCase() + '.csv';

            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            a.style.display = 'none';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);

            if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
                window.nvPartnerUi.toast('Exported ' + filename + '.');
            }
        });
    }
})();
</script>
