<?php

declare(strict_types=1);
/**
 * Developer Workspace Overview (app/developer/pages/overview.php)
 * Tostra design system with light/dark CSS tokens. Scoped under .nv-dov-*.
 * Hydrated from developer-data.php and wired to window.nvDevApi.
 */

$nvDovE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$nvDovProfile   = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$nvDovMetrics   = is_array($nvDevMetrics ?? null) ? $nvDevMetrics : [];
$nvDovDaily     = is_array($nvDevDailyUsage ?? null) ? array_values($nvDevDailyUsage) : [];
$nvDovChecklist = is_array($nvDevChecklist ?? null) ? array_values($nvDevChecklist) : [];
$nvDovLogs      = is_array($nvDevLogs ?? null) ? array_values($nvDevLogs) : [];
$nvDovComps     = is_array($nvDevComponents ?? null) ? array_values($nvDevComponents) : [];
$nvDovInvoices  = is_array($nvDevInvoices ?? null) ? array_values($nvDevInvoices) : [];
$nvDovBillPrefs = is_array($nvDevBillingPrefs ?? null) ? $nvDevBillingPrefs : [];

// API Wallet balance & sufficiency calculation (zero hardcoded currency leaks)
$nvDovWalletUsd = (float) ($nvDevTotalUsd ?? 0.0);
$nvDovDueUsd    = 0.0;
foreach ($nvDovInvoices as $__inv) {
    if (strcasecmp((string) ($__inv['status'] ?? ''), 'Due') === 0) {
        $nvDovDueUsd += (float) ($__inv['usd'] ?? 0.0);
    }
}
$nvDovEst7dUsd    = (float) ($nvDovBillPrefs['est_7d_api_spend_usd'] ?? 280.0);
$nvDovRequiredUsd = $nvDovDueUsd + $nvDovEst7dUsd;
$nvDovAutoDeduct  = !empty($nvDovBillPrefs['auto_deduct']);
$nvDovPlanName    = (string) ($nvDovProfile['plan'] ?? 'Growth API');
if ($nvDovWalletUsd >= $nvDovRequiredUsd) {
    $nvDovSuffTone  = 'is-good';
    $nvDovSuffLabel = 'Sufficient for due + 7d est.';
} elseif ($nvDovWalletUsd >= $nvDovDueUsd) {
    $nvDovSuffTone  = 'is-warn';
    $nvDovSuffLabel = 'Low 7d buffer';
} else {
    $nvDovSuffTone  = 'is-bad';
    $nvDovSuffLabel = 'Top up required';
}

// Derived KPI aggregates from $nvDevDailyUsage
$nvDovDayCount = count($nvDovDaily);
$nvDovP95Sum   = 0;
foreach ($nvDovDaily as $__row) {
    $nvDovP95Sum += (int) ($__row['p95_ms'] ?? 0);
}
$nvDovP95Avg14 = $nvDovDayCount > 0 ? (int) round($nvDovP95Sum / $nvDovDayCount) : 0;

$nvDovReqSeries = array_map(static fn(array $r): float => (float) ($r['requests'] ?? 0), $nvDovDaily);
$nvDovErrSeries = array_map(static function (array $r): float {
    $req = (float) ($r['requests'] ?? 0);
    $err = (float) ($r['errors'] ?? 0);
    return $req > 0 ? round(($err / $req) * 100, 2) : 0.0;
}, $nvDovDaily);
$nvDovP95Series = array_map(static fn(array $r): float => (float) ($r['p95_ms'] ?? 0), $nvDovDaily);

$nvDovSparkPoints = static function (array $values, int $w = 72, int $h = 22, int $padX = 2, int $padY = 2): string {
    $vals = array_values($values);
    $n = count($vals);
    if ($n === 0) {
        return '2,12 72,12';
    }
    if ($n === 1) {
        return '2,12 72,12';
    }
    $min = min($vals);
    $max = max($vals);
    $span = ($max - $min) > 0.0001 ? ($max - $min) : 1.0;
    $innerW = $w - ($padX * 2);
    $innerH = $h - ($padY * 2);
    $pts = [];
    foreach ($vals as $i => $v) {
        $x = round($padX + ($i / ($n - 1)) * $innerW, 1);
        $y = round($padY + (1 - (($v - $min) / $span)) * $innerH, 1);
        $pts[] = $x . ',' . $y;
    }
    return implode(' ', $pts);
};

$nvDovReqToday   = (int) ($nvDovMetrics['requests_today'] ?? 0);
$nvDovReqDelta   = (float) ($nvDovMetrics['requests_delta_pct'] ?? 0.0);
$nvDovDeltaSign  = $nvDovReqDelta > 0 ? '+' : '';
$nvDovErrToday   = (int) ($nvDovMetrics['errors_today'] ?? 0);
$nvDovErrRate    = (float) ($nvDovMetrics['error_rate_today'] ?? 0.0);
$nvDovP95Today   = (int) ($nvDovMetrics['p95_ms_today'] ?? 0);
$nvDovReq14d     = (int) ($nvDovMetrics['requests_14d'] ?? 0);
$nvDovErrRate14d = (float) ($nvDovMetrics['error_rate_14d'] ?? 0.0);
$nvDovMonthlyUsed = (int) ($nvDovMetrics['monthly_used'] ?? 0);

$nvDovEnv        = (string) ($nvDovProfile['env'] ?? 'Sandbox');
$nvDovProdStatus = (string) ($nvDovProfile['prod_status'] ?? 'Not requested');
$nvDovRpm        = (int) ($nvDovProfile['rate_limit_rpm'] ?? 600);
$nvDovQuota      = max(1, (int) ($nvDovProfile['monthly_quota'] ?? 250000));
$nvDovQuotaPct   = min(100, round(($nvDovMonthlyUsed / $nvDovQuota) * 100, 1));

$nvDovChecklistDone  = (int) ($nvDevChecklistDone ?? count(array_filter($nvDovChecklist, static fn(array $c): bool => !empty($c['done']))));
$nvDovChecklistTotal = (int) ($nvDevChecklistTotal ?? count($nvDovChecklist));
$nvDovChecklistPct   = $nvDovChecklistTotal > 0 ? round(($nvDovChecklistDone / $nvDovChecklistTotal) * 100, 1) : 0.0;
$nvDovChecklistTop6  = array_slice($nvDovChecklist, 0, 6);

$nvDovRecentLogs = array_slice($nvDovLogs, 0, 7);

$nvDovCompTotal = count($nvDovComps);
$nvDovCompOp    = count(array_filter($nvDovComps, static fn(array $c): bool => strcasecmp((string) ($c['status'] ?? ''), 'Operational') === 0));
$nvDovCompAllOk = ($nvDovCompTotal > 0 && $nvDovCompOp === $nvDovCompTotal);

$nvDovQuickActions = [
    [
        'href'  => 'index.php?page=console',
        'label' => 'API sandbox console',
        'sub'   => 'Test endpoints live',
        'tone'  => 'qa-orange',
        'svg'   => '<polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>',
    ],
    [
        'href'  => 'index.php?page=apps&tab=apps',
        'label' => 'Create application',
        'sub'   => 'Register scoped app',
        'tone'  => 'qa-sky',
        'svg'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M17.5 14v7M14 17.5h7"/>',
    ],
    [
        'href'  => 'index.php?page=apps&tab=keys',
        'label' => 'Manage API keys',
        'sub'   => 'Rotate & revoke keys',
        'tone'  => 'qa-violet',
        'svg'   => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
    ],
    [
        'href'  => 'index.php?page=webhooks',
        'label' => 'Configure webhooks',
        'sub'   => 'HTTPS event delivery',
        'tone'  => 'qa-emerald',
        'svg'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
    ],
    [
        'href'  => 'index.php?page=logs',
        'label' => 'Inspect API logs',
        'sub'   => 'Payloads & latency',
        'tone'  => 'qa-teal',
        'svg'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/>',
    ],
    [
        'href'  => 'index.php?page=apps&tab=production',
        'label' => 'Request production',
        'sub'   => 'Unlock live keys',
        'tone'  => 'qa-indigo',
        'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    ],
];

$nvDovStatusTone = static function (int $code): string {
    if ($code >= 200 && $code < 300) {
        return 'is-good';
    }
    if ($code >= 400 && $code < 500) {
        return 'is-warn';
    }
    if ($code >= 500) {
        return 'is-bad';
    }
    return 'is-info';
};

$nvDovMethodCls = static function (string $method): string {
    $m = strtoupper($method);
    return match ($m) {
        'GET'    => 'is-get',
        'POST'   => 'is-post',
        'PUT', 'PATCH' => 'is-put',
        'DELETE' => 'is-del',
        default  => 'is-other',
    };
};

$nvDovBuildHref = static function (string $page, string $tab = ''): string {
    $href = 'index.php?page=' . rawurlencode($page);
    if ($tab !== '') {
        $href .= '&tab=' . rawurlencode($tab);
    }
    return $href;
};

$nvDovJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>

<style>
.nv-dov {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap);
}

/* Row 1: KPI Cards */
.nv-dov .nv-figs {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: stretch;
}
@media (max-width: 1120px) {
    .nv-dov .nv-figs {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .nv-dov .nv-figs {
        grid-template-columns: minmax(0, 1fr);
    }
}
.nv-dov .nv-fig {
    height: 100%;
    justify-content: space-between;
}
.nv-dov-delta {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}
.nv-dov-delta.is-up { color: var(--nv-good); }
.nv-dov-delta.is-down { color: var(--nv-bad); }
.nv-dov-delta.is-flat { color: var(--nv-muted); }

.nv-dov-quota {
    width: 100%;
    margin-top: 10px;
}
.nv-dov-quota__bar {
    height: 5px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}
.nv-dov-quota__fill {
    height: 100%;
    border-radius: 999px;
    background: var(--nv-accent);
    transition: width 0.35s var(--nv-ease);
}
.nv-dov-quota__meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 6px;
    font-size: 11.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-dov-env-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-family: var(--nv-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.04em;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    text-transform: uppercase;
}
.nv-dov-env-pill::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

/* API Wallet & Quickstart Strip */
.nv-dov-wallet-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 14px 18px;
    border-radius: 16px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-dov-ws-main {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    min-width: 0;
}
.nv-dov-ws-bal {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.nv-dov-ws-bal small {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    color: var(--nv-muted);
}
.nv-dov-ws-bal strong {
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-dov-ws-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-dov-ws-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    white-space: nowrap;
}
.nv-dov-ws-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-dov-ws-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 13px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
}
.nv-dov-ws-btn:hover {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}
.nv-dov-ws-btn.is-primary {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
    color: #ffffff;
}
.nv-dov-ws-btn.is-primary:hover {
    background: var(--nv-accent-hi, #e67c00);
    border-color: var(--nv-accent-hi, #e67c00);
    color: #ffffff;
}

/* Row 2: 6 Quick Actions */
.nv-dov-qa .nv-qa-row {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}
@media (max-width: 1040px) {
    .nv-dov-qa .nv-qa-row {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 680px) {
    .nv-dov-qa .nv-qa-hint {
        display: inline-flex;
    }
    .nv-dov-qa .nv-qa-scroller {
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 2px;
    }
    .nv-dov-qa .nv-qa-scroller::-webkit-scrollbar {
        display: none;
    }
    .nv-dov-qa .nv-qa-row {
        display: flex;
        gap: 10px;
    }
    .nv-dov-qa .nv-qa {
        flex: 0 0 210px;
    }
}

/* Row 3: 2-Column Bento */
.nv-dev-bento {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
    gap: var(--nv-gap);
    align-items: stretch;
}
@media (max-width: 1040px) {
    .nv-dev-bento {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dov-chart-card,
.nv-dov-check-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-width: 0;
}

/* Segmented toggle */
.nv-dov-seg {
    display: inline-flex;
    align-items: center;
    padding: 3px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    gap: 2px;
}
.nv-dov-seg button {
    height: 28px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
    transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    white-space: nowrap;
}
.nv-dov-seg button:hover {
    color: var(--nv-ink);
}
.nv-dov-seg button[aria-pressed="true"] {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}
html[data-theme="dark"] .nv-dov-seg button[aria-pressed="true"] {
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
}

/* Chart KPI summary strip */
.nv-dov-chart-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.nv-dov-legend {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-muted);
}
.nv-dov-legend span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.nv-dov-legend i {
    display: inline-block;
    width: 10px;
    height: 3px;
    border-radius: 999px;
}
.nv-dov-legend i.is-req { background: var(--nv-accent); }
.nv-dov-legend i.is-err { background: var(--nv-bad); }
.nv-dov-summary-pills {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-dov-summary-pills strong {
    color: var(--nv-ink);
    font-weight: 600;
}

/* Interactive SVG Chart */
.nv-dov-plot {
    position: relative;
    flex: 1;
    min-height: 248px;
    width: 100%;
    user-select: none;
    touch-action: pan-y;
}
.nv-dov-svg {
    display: block;
    width: 100%;
    height: 248px;
    overflow: visible;
}
.nv-dov-gridline {
    stroke: var(--nv-line);
    stroke-width: 1;
}
.nv-dov-axis-lbl {
    font-family: var(--nv-mono);
    font-size: 10px;
    fill: var(--nv-muted);
}
.nv-dov-axis-lbl.is-err {
    fill: var(--nv-bad);
    opacity: 0.85;
}
.nv-dov-line-req {
    fill: none;
    stroke: var(--nv-accent);
    stroke-width: 2.4;
    stroke-linecap: round;
    stroke-linejoin: round;
}
.nv-dov-line-err {
    fill: none;
    stroke: var(--nv-bad);
    stroke-width: 2.1;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-dasharray: 5 3.5;
}
.nv-dov-line-err.is-solo {
    stroke-dasharray: none;
    stroke-width: 2.4;
}
.nv-dov-series {
    transition: opacity 0.22s ease;
}
.nv-dov-series.is-hidden {
    opacity: 0;
    pointer-events: none;
}
.nv-dov-crosshair {
    stroke: var(--nv-line-2);
    stroke-width: 1;
    stroke-dasharray: 3 3;
    opacity: 0;
    transition: opacity 0.14s ease;
    pointer-events: none;
}
.nv-dov-crosshair.is-on { opacity: 1; }
.nv-dov-dot {
    stroke: var(--nv-card);
    stroke-width: 2.2;
    opacity: 0;
    transition: opacity 0.14s ease;
    pointer-events: none;
}
.nv-dov-dot.is-req { fill: var(--nv-accent); }
.nv-dov-dot.is-err { fill: var(--nv-bad); }
.nv-dov-dot.is-on { opacity: 1; }

.nv-dov-hit {
    fill: transparent;
    cursor: crosshair;
}

.nv-dov-tooltip {
    position: absolute;
    top: 8px;
    left: 0;
    z-index: 10;
    min-width: 176px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    box-shadow: 0 12px 28px -12px rgba(0, 0, 0, 0.24);
    pointer-events: none;
    opacity: 0;
    transform: translateY(4px);
    transition: opacity 0.14s ease, transform 0.14s ease;
    font-size: 12px;
}
html[data-theme="dark"] .nv-dov-tooltip {
    box-shadow: 0 14px 32px -12px rgba(0, 0, 0, 0.65);
}
.nv-dov-tooltip.is-on {
    opacity: 1;
    transform: translateY(0);
}
.nv-dov-tooltip__date {
    font-weight: 700;
    color: var(--nv-ink);
    margin-bottom: 6px;
    font-size: 12px;
}
.nv-dov-tooltip__row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 2px 0;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-dov-tooltip__row span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.nv-dov-tooltip__row i {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex: none;
}
.nv-dov-tooltip__row b {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink);
}

/* Integration Checklist Card */
.nv-dov-ck-prog {
    margin-bottom: 14px;
}
.nv-dov-ck-prog__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 7px;
    font-size: 12.5px;
}
.nv-dov-ck-prog__top b {
    color: var(--nv-ink);
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}
.nv-dov-ck-prog__top span {
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-accent-text);
}
.nv-dov-ck-track {
    height: 7px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}
.nv-dov-ck-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--nv-accent) 0%, #ffb04d 100%);
    transition: width 0.35s var(--nv-ease);
}

.nv-dov-ck-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}
.nv-dov-ck-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 10px;
    margin: 0 -10px;
    border-radius: 12px;
    transition: background-color 0.18s ease;
}
.nv-dov-ck-item:hover {
    background: var(--nv-card-2);
}
.nv-dov-ck-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    flex: none;
    border: 1.5px solid var(--nv-line-2);
    color: transparent;
    background: transparent;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}
.nv-dov-ck-item.is-done .nv-dov-ck-icon {
    background: var(--nv-good-soft);
    border-color: var(--nv-good);
    color: var(--nv-good);
}
.nv-dov-ck-copy {
    flex: 1;
    min-width: 0;
}
.nv-dov-ck-copy b {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-dov-ck-item.is-done .nv-dov-ck-copy b {
    color: var(--nv-muted);
    text-decoration: line-through;
    text-decoration-color: var(--nv-line-2);
}
.nv-dov-ck-copy small {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
    margin-top: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-dov-ck-chev {
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    opacity: 0.6;
    flex: none;
    transition: transform 0.18s var(--nv-ease), opacity 0.18s ease;
}
.nv-dov-ck-item:hover .nv-dov-ck-chev {
    opacity: 1;
    transform: translateX(2px);
}
.nv-dov-ck-foot {
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid var(--nv-line);
}
.nv-dov-ck-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    height: 40px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 600;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
}
.nv-dov-ck-cta:hover {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

/* Row 4: Recent API Requests Table */
.nv-dov-method {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 56px;
    padding: 3px 8px;
    border-radius: 7px;
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.nv-dov-method.is-get {
    background: var(--nv-info-soft);
    color: var(--nv-info);
}
.nv-dov-method.is-post {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}
.nv-dov-method.is-put {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}
.nv-dov-method.is-del {
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
}
.nv-dov-method.is-other {
    background: var(--nv-card-2);
    color: var(--nv-muted);
}

.nv-dov-path {
    display: inline-block;
    max-width: 290px;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
}
.nv-dov-key {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-muted);
    white-space: nowrap;
}
.nv-dov-dur {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.nv-dov-row {
    cursor: pointer;
    transition: background-color 0.14s ease;
}
.nv-dov-row:hover td {
    background: var(--nv-card-2);
}
.nv-dov-inspect-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    transition: border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease;
}
.nv-dov-inspect-btn:hover {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}
.nv-dov-refresh-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    font-weight: 600;
    transition: border-color 0.18s ease, color 0.18s ease;
}
.nv-dov-refresh-btn:hover {
    border-color: var(--nv-line-2);
    color: var(--nv-ink);
}
.nv-dov-refresh-btn.is-busy svg {
    animation: nvDovSpin 0.8s linear infinite;
}
@keyframes nvDovSpin {
    to { transform: rotate(360deg); }
}

/* API Component Health Strip */
.nv-dov-health {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 13px 16px;
    border-radius: 14px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-dov-health__lead {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--nv-ink);
    font-weight: 600;
}
.nv-dov-health__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex: none;
}
.nv-dov-health__dot.is-good { background: var(--nv-good); }
.nv-dov-health__dot.is-warn { background: var(--nv-warn); }
.nv-dov-health__items {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-dov-comp-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 11.5px;
    color: var(--nv-ink-2);
    white-space: nowrap;
}
.nv-dov-comp-chip i {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex: none;
}
.nv-dov-comp-chip.is-ok i { background: var(--nv-good); }
.nv-dov-comp-chip.is-deg i { background: var(--nv-warn); }
.nv-dov-health__link {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-accent-text);
    white-space: nowrap;
}
.nv-dov-health__link:hover { text-decoration: underline; }

/* Request Inspector Modal */
.nv-dov-modal {
    position: fixed;
    inset: 0;
    z-index: 120;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(10, 10, 12, 0.56);
    backdrop-filter: blur(4px);
}
.nv-dov-modal.is-open {
    display: flex;
}
.nv-dov-modal__panel {
    width: min(760px, 100%);
    max-height: min(88vh, 820px);
    display: flex;
    flex-direction: column;
    border-radius: 20px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    box-shadow: 0 28px 64px -20px rgba(0, 0, 0, 0.45);
    overflow: hidden;
    animation: nvDovPop 0.2s var(--nv-ease);
}
@keyframes nvDovPop {
    from { opacity: 0; transform: translateY(10px) scale(0.985); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.nv-dov-modal__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-dov-modal__title-wrap {
    min-width: 0;
    flex: 1;
}
.nv-dov-modal__headline {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
}
.nv-dov-modal__path {
    font-family: var(--nv-mono);
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
}
.nv-dov-modal__sub {
    margin-top: 6px;
    font-size: 12px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-dov-modal__close {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    color: var(--nv-muted);
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    flex: none;
    transition: color 0.16s ease, border-color 0.16s ease;
}
.nv-dov-modal__close:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}
.nv-dov-modal__body {
    padding: 18px 22px 22px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.nv-dov-meta-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}
@media (max-width: 620px) {
    .nv-dov-meta-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
.nv-dov-meta-box {
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    min-width: 0;
}
.nv-dov-meta-box small {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--nv-muted);
    margin-bottom: 3px;
}
.nv-dov-meta-box b {
    display: block;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-dov-meta-box b.is-mono {
    font-family: var(--nv-mono);
    font-size: 11.5px;
}
.nv-dov-code-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
@media (max-width: 720px) {
    .nv-dov-code-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
.nv-dov-code-card {
    display: flex;
    flex-direction: column;
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    overflow: hidden;
}
.nv-dov-code-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 9px 12px;
    border-bottom: 1px solid var(--nv-line);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-dov-code-card pre {
    margin: 0;
    padding: 12px;
    overflow-x: auto;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    line-height: 1.55;
    color: var(--nv-ink);
    max-height: 240px;
}
.nv-dov-modal__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-top: 1px solid var(--nv-line);
    background: var(--nv-card);
}
.nv-dov-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border-radius: 999px;
    background: var(--nv-accent);
    color: #151515;
    font-size: 13px;
    font-weight: 600;
    transition: background-color 0.18s ease, transform 0.14s ease;
}
.nv-dov-btn-primary:hover {
    background: var(--nv-accent-hi);
}
.nv-dov-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 38px;
    padding: 0 15px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 600;
    transition: border-color 0.18s ease;
}
.nv-dov-btn-ghost:hover {
    border-color: var(--nv-line-2);
}

/* Mobile card labels for table */
@media (max-width: 760px) {
    .nv-dov-path {
        max-width: 210px;
    }
}
</style>

<div class="nv-dov">

    <!-- Row 1: 4 Equal-Height KPI Cards -->
    <section class="nv-figs" aria-label="Developer API key performance indicators">
        <a href="index.php?page=logs" class="nv-fig">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Requests today</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= number_format($nvDovReqToday) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">
                    <span class="nv-dov-delta <?= $nvDovReqDelta > 0 ? 'is-up' : ($nvDovReqDelta < 0 ? 'is-down' : 'is-flat') ?>">
                        <?= $nvDovE($nvDovDeltaSign . number_format($nvDovReqDelta, 1) . '%') ?>
                    </span>
                    vs yesterday
                </span>
                <svg class="nv-fig__spark" viewBox="0 0 74 24" fill="none" aria-hidden="true">
                    <polyline points="<?= $nvDovE($nvDovSparkPoints($nvDovReqSeries)) ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </a>

        <a href="index.php?page=logs" class="nv-fig">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Error rate</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $nvDovE(number_format($nvDovErrRate, 2)) ?>%</b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub"><?= number_format($nvDovErrToday) ?> errors today</span>
                <svg class="nv-fig__spark" viewBox="0 0 74 24" fill="none" aria-hidden="true" style="color:var(--nv-bad)">
                    <polyline points="<?= $nvDovE($nvDovSparkPoints($nvDovErrSeries)) ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </a>

        <a href="index.php?page=logs&amp;tab=usage" class="nv-fig">
            <div class="nv-fig__top">
                <span class="nv-fig__label">p95 latency</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= number_format($nvDovP95Today) ?> ms</b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">14d avg: <?= number_format($nvDovP95Avg14) ?> ms</span>
                <svg class="nv-fig__spark" viewBox="0 0 74 24" fill="none" aria-hidden="true" style="color:var(--nv-brand-blue)">
                    <polyline points="<?= $nvDovE($nvDovSparkPoints($nvDovP95Series)) ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </a>

        <a href="index.php?page=apps&amp;tab=production" class="nv-fig">
            <div class="nv-fig__top">
                <span class="nv-fig__label">
                    Environment
                    <span class="nv-dov-env-pill"><?= $nvDovE($nvDovEnv) ?></span>
                </span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $nvDovE($nvDovEnv) ?></b>
            <div class="nv-dov-quota">
                <div class="nv-dov-quota__bar" aria-hidden="true">
                    <div class="nv-dov-quota__fill" style="width:<?= $nvDovE((string) $nvDovQuotaPct) ?>%"></div>
                </div>
                <div class="nv-dov-quota__meta">
                    <span>Prod: <?= $nvDovE($nvDovProdStatus) ?></span>
                    <span><?= number_format($nvDovRpm) ?> req/min limit</span>
                </div>
            </div>
        </a>
    </section>

    <!-- API Wallet & Quickstart Strip -->
    <section class="nv-dov-wallet-strip" aria-label="API wallet balance and quickstart links">
        <div class="nv-dov-ws-main">
            <div class="nv-dov-ws-bal">
                <small>API Wallet balance</small>
                <strong><?= $nvDovE(nv_fmt_local($nvDovWalletUsd)) ?></strong>
            </div>
            <div class="nv-dov-ws-meta">
                <span class="nv-pill <?= $nvDovE($nvDovSuffTone) ?>"><?= $nvDovE($nvDovSuffLabel) ?></span>
                <span class="nv-dov-ws-chip">Plan: <?= $nvDovE($nvDovPlanName) ?></span>
                <span class="nv-dov-ws-chip">Auto-deduct: <?= $nvDovAutoDeduct ? 'On' : 'Off' ?></span>
            </div>
        </div>
        <div class="nv-dov-ws-actions">
            <a href="index.php?page=billing" class="nv-dov-ws-btn is-primary">Top up / Billing</a>
            <a href="index.php?page=docs" class="nv-dov-ws-btn">4-step Quickstart</a>
            <a href="index.php?page=console" class="nv-dov-ws-btn">Test Scenarios</a>
        </div>
    </section>

    <!-- Row 2: 6 Quick Developer Action Tiles -->
    <section class="nv-qa-sec nv-dov-qa" aria-label="Quick developer actions">
        <div class="nv-qa-head">
            <h2>Quick actions</h2>
            <span class="nv-qa-hint" aria-hidden="true">
                Swipe for more
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
        </div>
        <div class="nv-qa-scroller">
            <div class="nv-qa-row">
                <?php foreach ($nvDovQuickActions as $qa): ?>
                    <a href="<?= $nvDovE($qa['href']) ?>" class="nv-qa <?= $nvDovE($qa['tone']) ?>">
                        <span class="nv-qa__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $qa['svg'] ?></svg>
                        </span>
                        <span class="nv-qa__copy">
                            <b><?= $nvDovE($qa['label']) ?></b>
                            <small><?= $nvDovE($qa['sub']) ?></small>
                        </span>
                        <svg class="nv-qa__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Row 3: 2-Column Bento (14-Day Chart + Integration Checklist) -->
    <div class="nv-dev-bento">

        <!-- Left: 14-day Requests vs Errors Interactive Chart -->
        <section class="nv-card nv-dov-chart-card" aria-label="14-day requests and errors chart">
            <div class="nv-chead">
                <div>
                    <h2>14-day API traffic</h2>
                    <small>Requests vs errors across sandbox endpoints</small>
                </div>
                <div class="nv-dov-seg" role="group" aria-label="Chart series filter" id="nv-dov-chart-seg">
                    <button type="button" data-mode="both" aria-pressed="true">Both</button>
                    <button type="button" data-mode="requests" aria-pressed="false">Requests</button>
                    <button type="button" data-mode="errors" aria-pressed="false">Errors</button>
                </div>
            </div>

            <div class="nv-dov-chart-meta">
                <div class="nv-dov-legend">
                    <span data-legend="requests"><i class="is-req"></i>Requests</span>
                    <span data-legend="errors"><i class="is-err"></i>Errors</span>
                </div>
                <div class="nv-dov-summary-pills">
                    <span>14d total: <strong><?= number_format($nvDovReq14d) ?></strong></span>
                    <span>Error rate: <strong><?= $nvDovE(number_format($nvDovErrRate14d, 2)) ?>%</strong></span>
                    <span>Avg p95: <strong><?= number_format($nvDovP95Avg14) ?> ms</strong></span>
                </div>
            </div>

            <div class="nv-dov-plot" id="nv-dov-plot">
                <svg class="nv-dov-svg" id="nv-dov-svg" viewBox="0 0 680 248" role="img" aria-label="14-day smooth line chart of API requests and errors"></svg>
                <div class="nv-dov-tooltip" id="nv-dov-tooltip" role="status" aria-live="polite"></div>
            </div>
        </section>

        <!-- Right: Integration Checklist -->
        <section class="nv-card nv-dov-check-card" aria-label="Integration checklist">
            <div class="nv-chead">
                <div>
                    <h2>Integration checklist</h2>
                    <small>Complete required steps before go-live</small>
                </div>
                <span class="nv-pill <?= ($nvDovChecklistDone >= $nvDovChecklistTotal && $nvDovChecklistTotal > 0) ? 'is-good' : 'is-warn' ?>" id="nv-dov-ck-badge">
                    <?= $nvDovChecklistDone ?> / <?= $nvDovChecklistTotal ?> completed
                </span>
            </div>

            <div class="nv-dov-ck-prog">
                <div class="nv-dov-ck-prog__top">
                    <b id="nv-dov-ck-summary"><?= $nvDovChecklistDone ?> / <?= $nvDovChecklistTotal ?> completed</b>
                    <span id="nv-dov-ck-pct"><?= $nvDovE(number_format($nvDovChecklistPct, 0)) ?>%</span>
                </div>
                <div class="nv-dov-ck-track" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $nvDovChecklistTotal ?>" aria-valuenow="<?= $nvDovChecklistDone ?>" id="nv-dov-ck-bar">
                    <div class="nv-dov-ck-fill" id="nv-dov-ck-fill" style="width:<?= $nvDovE((string) $nvDovChecklistPct) ?>%"></div>
                </div>
            </div>

            <ul class="nv-dov-ck-list" id="nv-dov-ck-list">
                <?php foreach ($nvDovChecklistTop6 as $ck):
                    $ckId   = (string) ($ck['id'] ?? '');
                    $ckDone = !empty($ck['done']);
                    $ckHref = $nvDovBuildHref((string) ($ck['page'] ?? 'checklist'), (string) ($ck['tab'] ?? ''));
                ?>
                    <li>
                        <a href="<?= $nvDovE($ckHref) ?>" class="nv-dov-ck-item<?= $ckDone ? ' is-done' : '' ?>" data-ck-id="<?= $nvDovE($ckId) ?>">
                            <span class="nv-dov-ck-icon" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span class="nv-dov-ck-copy">
                                <b><?= $nvDovE($ck['title'] ?? '') ?></b>
                                <small><?= $nvDovE($ck['sub'] ?? '') ?></small>
                            </span>
                            <svg class="nv-dov-ck-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="nv-dov-ck-foot">
                <a href="index.php?page=checklist" class="nv-dov-ck-cta">
                    Open full checklist
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </section>

    </div>

    <!-- Row 4: Full-Width Recent API Requests Table -->
    <section class="nv-card nv-card--flush" aria-label="Recent API requests">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Recent API requests</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Click any row to inspect headers, JSON payloads, and copy cURL</small>
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-dov-refresh-btn" id="nv-dov-refresh">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                    Refresh
                </button>
                <a href="index.php?page=logs" class="nv-link-pill">
                    All logs
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Status</th>
                        <th class="is-right">Duration</th>
                        <th>API key</th>
                        <th>Timestamp</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvDovRecentLogs as $idx => $log):
                        $method = strtoupper((string) ($log['method'] ?? 'GET'));
                        $code   = (int) ($log['status_code'] ?? 200);
                        $dur    = (int) ($log['duration'] ?? 0);
                        $path   = (string) ($log['path'] ?? '/');
                    ?>
                        <tr class="nv-dov-row" data-dov-inspect="<?= (int) $idx ?>">
                            <td data-label="Method">
                                <span class="nv-dov-method <?= $nvDovE($nvDovMethodCls($method)) ?>"><?= $nvDovE($method) ?></span>
                            </td>
                            <td data-label="Endpoint">
                                <span class="nv-dov-path" title="<?= $nvDovE($path) ?>"><?= $nvDovE($path) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $nvDovE($nvDovStatusTone($code)) ?>"><?= $code ?></span>
                            </td>
                            <td data-label="Duration" class="is-right">
                                <span class="nv-dov-dur"><?= number_format($dur) ?> ms</span>
                            </td>
                            <td data-label="API key">
                                <span class="nv-dov-key"><?= $nvDovE($log['key'] ?? '') ?></span>
                            </td>
                            <td data-label="Timestamp">
                                <span style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $nvDovE($log['date'] ?? '') ?></span>
                            </td>
                            <td data-label="Action" class="is-right">
                                <button type="button" class="nv-dov-inspect-btn" data-dov-inspect="<?= (int) $idx ?>">
                                    Inspect
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Subtle API Component Health Strip -->
    <div class="nv-dov-health" role="status" aria-label="API component health">
        <span class="nv-dov-health__lead">
            <span class="nv-dov-health__dot <?= $nvDovCompAllOk ? 'is-good' : 'is-warn' ?>" aria-hidden="true"></span>
            <?= $nvDovCompOp ?>/<?= $nvDovCompTotal ?> components operational
        </span>
        <div class="nv-dov-health__items">
            <?php foreach ($nvDovComps as $comp):
                $cOk = strcasecmp((string) ($comp['status'] ?? ''), 'Operational') === 0;
            ?>
                <span class="nv-dov-comp-chip <?= $cOk ? 'is-ok' : 'is-deg' ?>" title="<?= $nvDovE(($comp['status'] ?? '') . ' · ' . ($comp['uptime'] ?? '') . ' uptime · ' . (int) ($comp['p95_ms'] ?? 0) . ' ms p95') ?>">
                    <i aria-hidden="true"></i>
                    <?= $nvDovE($comp['name'] ?? '') ?>
                </span>
            <?php endforeach; ?>
        </div>
        <a href="index.php?page=logs&amp;tab=status" class="nv-dov-health__link">View status &rarr;</a>
    </div>

</div>

<!-- Request Inspector Modal -->
<div class="nv-dov-modal" id="nv-dov-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dov-modal-title" aria-hidden="true">
    <div class="nv-dov-modal__panel">
        <div class="nv-dov-modal__head">
            <div class="nv-dov-modal__title-wrap">
                <div class="nv-dov-modal__headline" id="nv-dov-modal-title">
                    <span class="nv-dov-method is-get" id="nv-dov-m-method">GET</span>
                    <span class="nv-dov-modal__path" id="nv-dov-m-path">/v1/orders</span>
                    <span class="nv-pill is-good" id="nv-dov-m-status">200</span>
                </div>
                <div class="nv-dov-modal__sub" id="nv-dov-m-sub">Latency: 0 ms</div>
            </div>
            <button type="button" class="nv-dov-modal__close" id="nv-dov-m-close" aria-label="Close request inspector">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-dov-modal__body">
            <div class="nv-dov-meta-grid">
                <div class="nv-dov-meta-box">
                    <small>Request ID</small>
                    <b class="is-mono" id="nv-dov-m-id">-</b>
                </div>
                <div class="nv-dov-meta-box">
                    <small>Application</small>
                    <b id="nv-dov-m-app">-</b>
                </div>
                <div class="nv-dov-meta-box">
                    <small>Client IP</small>
                    <b class="is-mono" id="nv-dov-m-ip">-</b>
                </div>
                <div class="nv-dov-meta-box">
                    <small>Masked API key</small>
                    <b class="is-mono" id="nv-dov-m-key">-</b>
                </div>
                <div class="nv-dov-meta-box">
                    <small>Timestamp</small>
                    <b id="nv-dov-m-date">-</b>
                </div>
                <div class="nv-dov-meta-box">
                    <small>Duration</small>
                    <b class="is-mono" id="nv-dov-m-dur">-</b>
                </div>
            </div>

            <div class="nv-dov-code-grid">
                <div class="nv-dov-code-card">
                    <div class="nv-dov-code-card__head">
                        <span>Request body</span>
                        <span class="nv-mono" style="font-size:10.5px;color:var(--nv-muted)">JSON</span>
                    </div>
                    <pre><code id="nv-dov-m-req">{}</code></pre>
                </div>
                <div class="nv-dov-code-card">
                    <div class="nv-dov-code-card__head">
                        <span>Response body</span>
                        <span class="nv-mono" style="font-size:10.5px;color:var(--nv-muted)">JSON</span>
                    </div>
                    <pre><code id="nv-dov-m-res">{}</code></pre>
                </div>
            </div>
        </div>

        <div class="nv-dov-modal__foot">
            <button type="button" class="nv-dov-btn-ghost" id="nv-dov-m-dismiss">Close</button>
            <button type="button" class="nv-dov-btn-primary" id="nv-dov-m-curl">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                Copy cURL
            </button>
        </div>
    </div>
</div>

<script>
(() => {
    const DAILY_DATA = <?= json_encode($nvDovDaily, $nvDovJsonFlags) ?>;
    const LOGS_DATA  = <?= json_encode($nvDovRecentLogs, $nvDovJsonFlags) ?>;
    const CHECKLIST_ALL = <?= json_encode(array_map(static fn(array $c): array => [
        'id'   => (string) ($c['id'] ?? ''),
        'done' => !empty($c['done']),
    ], $nvDovChecklist), $nvDovJsonFlags) ?>;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function notify(msg, tone) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg, tone || 'good');
        }
    }

    /* ------------------------------------------------------------------
     * 1. Interactive 14-day Requests vs Errors smooth cubic-Bezier chart
     * ------------------------------------------------------------------ */
    const svg = document.getElementById('nv-dov-svg');
    const plot = document.getElementById('nv-dov-plot');
    const tooltip = document.getElementById('nv-dov-tooltip');
    const seg = document.getElementById('nv-dov-chart-seg');
    let chartMode = 'both';
    let activeIdx = -1;

    function smoothPath(pts) {
        if (!pts.length) return '';
        if (pts.length === 1) return 'M ' + pts[0].x.toFixed(1) + ' ' + pts[0].y.toFixed(1);
        let d = 'M ' + pts[0].x.toFixed(1) + ' ' + pts[0].y.toFixed(1);
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i];
            const p1 = pts[i];
            const p2 = pts[i + 1];
            const p3 = pts[i + 2] || p2;
            const c1x = p1.x + (p2.x - p0.x) / 6;
            const c1y = p1.y + (p2.y - p0.y) / 6;
            const c2x = p2.x - (p3.x - p1.x) / 6;
            const c2y = p2.y - (p3.y - p1.y) / 6;
            d += ' C ' + c1x.toFixed(1) + ' ' + c1y.toFixed(1)
                + ', ' + c2x.toFixed(1) + ' ' + c2y.toFixed(1)
                + ', ' + p2.x.toFixed(1) + ' ' + p2.y.toFixed(1);
        }
        return d;
    }

    function areaPath(lineD, pts, baseY) {
        if (!pts.length) return '';
        return lineD
            + ' L ' + pts[pts.length - 1].x.toFixed(1) + ' ' + baseY.toFixed(1)
            + ' L ' + pts[0].x.toFixed(1) + ' ' + baseY.toFixed(1) + ' Z';
    }

    function niceMax(val) {
        if (val <= 0) return 10;
        const mag = Math.pow(10, Math.floor(Math.log10(val)));
        const norm = val / mag;
        let step = 10;
        if (norm <= 1) step = 1;
        else if (norm <= 2) step = 2;
        else if (norm <= 2.5) step = 2.5;
        else if (norm <= 5) step = 5;
        return step * mag;
    }

    function fmtCompact(n) {
        if (n >= 1000) return (n / 1000).toFixed(n % 1000 === 0 ? 0 : 1) + 'k';
        return String(Math.round(n));
    }

    let chartGeom = null;

    function renderChart() {
        if (!svg || !DAILY_DATA.length) return;
        const measuredW = plot ? Math.round(plot.clientWidth || 0) : 0;
        const W = Math.max(320, measuredW || 680);
        const H = 248;
        svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
        const showReq = chartMode === 'both' || chartMode === 'requests';
        const showErr = chartMode === 'both' || chartMode === 'errors';
        const padL = 46;
        const padR = (chartMode === 'both') ? 38 : 18;
        const padT = 18;
        const padB = 34;
        const plotW = W - padL - padR;
        const plotH = H - padT - padB;
        const baseY = padT + plotH;

        const maxReqRaw = Math.max(...DAILY_DATA.map(d => Number(d.requests || 0)), 1);
        const maxErrRaw = Math.max(...DAILY_DATA.map(d => Number(d.errors || 0)), 1);
        const maxReq = niceMax(maxReqRaw * 1.12);
        const maxErr = niceMax(maxErrRaw * 1.2);

        const reqPts = DAILY_DATA.map((d, i) => ({
            x: padL + (DAILY_DATA.length > 1 ? (i / (DAILY_DATA.length - 1)) * plotW : plotW / 2),
            y: baseY - (Number(d.requests || 0) / maxReq) * plotH,
        }));
        const errPts = DAILY_DATA.map((d, i) => ({
            x: padL + (DAILY_DATA.length > 1 ? (i / (DAILY_DATA.length - 1)) * plotW : plotW / 2),
            y: baseY - (Number(d.errors || 0) / maxErr) * plotH,
        }));

        chartGeom = { W, H, padL, padR, padT, padB, baseY, reqPts, errPts, showReq, showErr };

        const reqLine = smoothPath(reqPts);
        const reqArea = areaPath(reqLine, reqPts, baseY);
        const errLine = smoothPath(errPts);
        const errArea = areaPath(errLine, errPts, baseY);

        const ticks = 4;
        let gridHtml = '';
        for (let t = 0; t <= ticks; t++) {
            const frac = t / ticks;
            const y = baseY - frac * plotH;
            gridHtml += '<line class="nv-dov-gridline" x1="' + padL + '" y1="' + y.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + y.toFixed(1) + '"/>';
            if (showReq) {
                gridHtml += '<text class="nv-dov-axis-lbl" x="' + (padL - 8) + '" y="' + (y + 3.5).toFixed(1) + '" text-anchor="end">' + esc(fmtCompact(maxReq * frac)) + '</text>';
            } else {
                gridHtml += '<text class="nv-dov-axis-lbl is-err" x="' + (padL - 8) + '" y="' + (y + 3.5).toFixed(1) + '" text-anchor="end">' + esc(fmtCompact(maxErr * frac)) + '</text>';
            }
            if (chartMode === 'both') {
                gridHtml += '<text class="nv-dov-axis-lbl is-err" x="' + (W - padR + 8) + '" y="' + (y + 3.5).toFixed(1) + '" text-anchor="start">' + esc(fmtCompact(maxErr * frac)) + '</text>';
            }
        }

        let xLabelsHtml = '';
        const xStep = W < 460 ? 3 : 2;
        DAILY_DATA.forEach((d, i) => {
            if (i === 0 || i === DAILY_DATA.length - 1 || i % xStep === 0) {
                const pt = reqPts[i];
                const anchor = i === 0 ? 'start' : (i === DAILY_DATA.length - 1 ? 'end' : 'middle');
                xLabelsHtml += '<text class="nv-dov-axis-lbl" x="' + pt.x.toFixed(1) + '" y="' + (H - 10) + '" text-anchor="' + anchor + '">' + esc(d.date) + '</text>';
            }
        });

        let hitsHtml = '';
        const colW = plotW / Math.max(DAILY_DATA.length - 1, 1);
        DAILY_DATA.forEach((d, i) => {
            const cx = reqPts[i].x;
            const hx = Math.max(padL - colW / 2, cx - colW / 2);
            hitsHtml += '<rect class="nv-dov-hit" data-idx="' + i + '" x="' + hx.toFixed(1) + '" y="' + padT + '" width="' + colW.toFixed(1) + '" height="' + plotH + '"/>';
        });

        svg.innerHTML = ''
            + '<defs>'
            + '  <linearGradient id="nvDovGradReq" x1="0" y1="0" x2="0" y2="1">'
            + '    <stop offset="0%" stop-color="var(--nv-accent)" stop-opacity="0.28"/>'
            + '    <stop offset="100%" stop-color="var(--nv-accent)" stop-opacity="0.01"/>'
            + '  </linearGradient>'
            + '  <linearGradient id="nvDovGradErr" x1="0" y1="0" x2="0" y2="1">'
            + '    <stop offset="0%" stop-color="var(--nv-bad)" stop-opacity="' + (chartMode === 'errors' ? '0.26' : '0.14') + '"/>'
            + '    <stop offset="100%" stop-color="var(--nv-bad)" stop-opacity="0.01"/>'
            + '  </linearGradient>'
            + '</defs>'
            + gridHtml
            + '<g class="nv-dov-series' + (showReq ? '' : ' is-hidden') + '">'
            + '  <path d="' + reqArea + '" fill="url(#nvDovGradReq)"/>'
            + '  <path class="nv-dov-line-req" d="' + reqLine + '"/>'
            + '</g>'
            + '<g class="nv-dov-series' + (showErr ? '' : ' is-hidden') + '">'
            + '  <path d="' + errArea + '" fill="url(#nvDovGradErr)"/>'
            + '  <path class="nv-dov-line-err' + (chartMode === 'errors' ? ' is-solo' : '') + '" d="' + errLine + '"/>'
            + '</g>'
            + xLabelsHtml
            + '<line class="nv-dov-crosshair" id="nv-dov-crosshair" x1="0" y1="' + padT + '" x2="0" y2="' + baseY + '"/>'
            + '<circle class="nv-dov-dot is-req" id="nv-dov-dot-req" cx="0" cy="0" r="4.5"/>'
            + '<circle class="nv-dov-dot is-err" id="nv-dov-dot-err" cx="0" cy="0" r="4.2"/>'
            + hitsHtml;

        if (activeIdx >= 0) {
            showTip(activeIdx);
        }
    }

    function showTip(idx) {
        if (!chartGeom || !tooltip || idx < 0 || idx >= DAILY_DATA.length) return;
        activeIdx = idx;
        const d = DAILY_DATA[idx];
        const reqVal = Number(d.requests || 0);
        const errVal = Number(d.errors || 0);
        const errPct = reqVal > 0 ? ((errVal / reqVal) * 100).toFixed(2) : '0.00';
        const p95 = Number(d.p95_ms || 0);

        const ch = document.getElementById('nv-dov-crosshair');
        const dotReq = document.getElementById('nv-dov-dot-req');
        const dotErr = document.getElementById('nv-dov-dot-err');
        const px = chartGeom.reqPts[idx].x;

        if (ch) {
            ch.setAttribute('x1', px.toFixed(1));
            ch.setAttribute('x2', px.toFixed(1));
            ch.classList.add('is-on');
        }
        if (dotReq) {
            dotReq.setAttribute('cx', px.toFixed(1));
            dotReq.setAttribute('cy', chartGeom.reqPts[idx].y.toFixed(1));
            dotReq.classList.toggle('is-on', chartGeom.showReq);
        }
        if (dotErr) {
            dotErr.setAttribute('cx', px.toFixed(1));
            dotErr.setAttribute('cy', chartGeom.errPts[idx].y.toFixed(1));
            dotErr.classList.toggle('is-on', chartGeom.showErr);
        }

        tooltip.innerHTML = ''
            + '<div class="nv-dov-tooltip__date">' + esc(d.date) + '</div>'
            + '<div class="nv-dov-tooltip__row"><span><i style="background:var(--nv-accent)"></i>Requests</span><b>' + esc(reqVal.toLocaleString()) + '</b></div>'
            + '<div class="nv-dov-tooltip__row"><span><i style="background:var(--nv-bad)"></i>Errors</span><b>' + esc(errVal.toLocaleString()) + ' (' + esc(errPct) + '%)</b></div>'
            + '<div class="nv-dov-tooltip__row"><span><i style="background:var(--nv-brand-blue)"></i>p95 latency</span><b>' + esc(p95) + ' ms</b></div>';

        const plotRect = plot.getBoundingClientRect();
        const tipW = 190;
        const xRatio = px / chartGeom.W;
        let leftPx = xRatio * plotRect.width + 14;
        if (leftPx + tipW > plotRect.width - 8) {
            leftPx = Math.max(8, xRatio * plotRect.width - tipW - 14);
        }
        tooltip.style.left = leftPx.toFixed(0) + 'px';
        tooltip.classList.add('is-on');
    }

    function hideTip() {
        activeIdx = -1;
        if (tooltip) tooltip.classList.remove('is-on');
        const ch = document.getElementById('nv-dov-crosshair');
        const dotReq = document.getElementById('nv-dov-dot-req');
        const dotErr = document.getElementById('nv-dov-dot-err');
        if (ch) ch.classList.remove('is-on');
        if (dotReq) dotReq.classList.remove('is-on');
        if (dotErr) dotErr.classList.remove('is-on');
    }

    if (svg) {
        svg.addEventListener('pointermove', (e) => {
            const hit = e.target.closest('.nv-dov-hit');
            if (hit) {
                showTip(Number(hit.getAttribute('data-idx')));
            } else if (chartGeom && DAILY_DATA.length) {
                const rect = svg.getBoundingClientRect();
                const sx = ((e.clientX - rect.left) / Math.max(rect.width, 1)) * chartGeom.W;
                let nearest = 0;
                let best = Infinity;
                chartGeom.reqPts.forEach((p, i) => {
                    const dist = Math.abs(p.x - sx);
                    if (dist < best) {
                        best = dist;
                        nearest = i;
                    }
                });
                showTip(nearest);
            }
        });
        svg.addEventListener('pointerleave', hideTip);
    }

    if (seg) {
        seg.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-mode]');
            if (!btn) return;
            chartMode = btn.getAttribute('data-mode') || 'both';
            seg.querySelectorAll('button[data-mode]').forEach((b) => {
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            document.querySelectorAll('[data-legend]').forEach((el) => {
                const k = el.getAttribute('data-legend');
                const on = chartMode === 'both' || chartMode === k;
                el.style.opacity = on ? '1' : '0.35';
            });
            renderChart();
        });
    }

    renderChart();

    if (typeof ResizeObserver === 'function' && plot) {
        let lastW = Math.round(plot.clientWidth || 0);
        const ro = new ResizeObserver((entries) => {
            const nextW = Math.round((entries[0] && entries[0].contentRect && entries[0].contentRect.width) || 0);
            if (nextW > 0 && Math.abs(nextW - lastW) >= 4) {
                lastW = nextW;
                renderChart();
            }
        });
        ro.observe(plot);
    }

    /* ------------------------------------------------------------------
     * 2. Integration checklist localStorage sync (nv_dev_checklist_v1)
     * ------------------------------------------------------------------ */
    function readChecklistOverrides() {
        try {
            const raw = window.localStorage.getItem('nv_dev_checklist_v1');
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) {
                const set = new Set(parsed.map(String));
                const map = {};
                CHECKLIST_ALL.forEach((item) => { map[item.id] = set.has(item.id); });
                return map;
            }
            if (parsed && typeof parsed === 'object') {
                return parsed;
            }
        } catch (_err) {
            return null;
        }
        return null;
    }

    function syncChecklistUI() {
        const overrides = readChecklistOverrides();
        if (!overrides) return;
        let done = 0;
        const total = CHECKLIST_ALL.length;
        const stateById = {};
        CHECKLIST_ALL.forEach((item) => {
            const val = Object.prototype.hasOwnProperty.call(overrides, item.id)
                ? Boolean(overrides[item.id])
                : Boolean(item.done);
            stateById[item.id] = val;
            if (val) done++;
        });
        const pct = total > 0 ? Math.round((done / total) * 100) : 0;

        const badge = document.getElementById('nv-dov-ck-badge');
        const summary = document.getElementById('nv-dov-ck-summary');
        const pctEl = document.getElementById('nv-dov-ck-pct');
        const fill = document.getElementById('nv-dov-ck-fill');
        const bar = document.getElementById('nv-dov-ck-bar');

        if (badge) {
            badge.textContent = done + ' / ' + total + ' completed';
            badge.classList.toggle('is-good', total > 0 && done >= total);
            badge.classList.toggle('is-warn', !(total > 0 && done >= total));
        }
        if (summary) summary.textContent = done + ' / ' + total + ' completed';
        if (pctEl) pctEl.textContent = pct + '%';
        if (fill) fill.style.width = pct + '%';
        if (bar) bar.setAttribute('aria-valuenow', String(done));

        document.querySelectorAll('#nv-dov-ck-list [data-ck-id]').forEach((el) => {
            const id = el.getAttribute('data-ck-id');
            if (id && Object.prototype.hasOwnProperty.call(stateById, id)) {
                el.classList.toggle('is-done', Boolean(stateById[id]));
            }
        });
    }

    syncChecklistUI();
    window.addEventListener('storage', (e) => {
        if (e.key === 'nv_dev_checklist_v1') syncChecklistUI();
    });

    /* ------------------------------------------------------------------
     * 3. Refresh button wired to window.nvDevApi.dispatch
     * ------------------------------------------------------------------ */
    const refreshBtn = document.getElementById('nv-dov-refresh');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', async () => {
            if (refreshBtn.classList.contains('is-busy')) return;
            refreshBtn.classList.add('is-busy');
            try {
                if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                    const res = await window.nvDevApi.dispatch('overview.snapshot', { limit: 7 });
                    notify(res && res.mode === 'live' ? 'API traffic refreshed.' : 'Preview data is up to date.', 'good');
                } else {
                    notify('Preview data is up to date.', 'good');
                }
            } catch (err) {
                notify((err && err.message) || 'Could not refresh snapshot.', 'bad');
            } finally {
                setTimeout(() => refreshBtn.classList.remove('is-busy'), 320);
            }
        });
    }

    /* ------------------------------------------------------------------
     * 4. Request Inspector Modal (#nv-dov-modal) & Copy cURL
     * ------------------------------------------------------------------ */
    const modal = document.getElementById('nv-dov-modal');
    const mClose = document.getElementById('nv-dov-m-close');
    const mDismiss = document.getElementById('nv-dov-m-dismiss');
    const mCurl = document.getElementById('nv-dov-m-curl');
    let currentLog = null;
    let lastTrigger = null;

    function methodClass(method) {
        const m = String(method || '').toUpperCase();
        if (m === 'GET') return 'is-get';
        if (m === 'POST') return 'is-post';
        if (m === 'PUT' || m === 'PATCH') return 'is-put';
        if (m === 'DELETE') return 'is-del';
        return 'is-other';
    }

    function statusClass(code) {
        const c = Number(code || 0);
        if (c >= 200 && c < 300) return 'is-good';
        if (c >= 400 && c < 500) return 'is-warn';
        if (c >= 500) return 'is-bad';
        return 'is-info';
    }

    function formatJson(obj) {
        try {
            return JSON.stringify(obj ?? {}, null, 2);
        } catch (_err) {
            return String(obj ?? '');
        }
    }

    function buildCurl(log) {
        const method = String(log.method || 'GET').toUpperCase();
        const path = String(log.path || '/');
        const url = 'https://sandbox.api.nesvra.example' + (path.startsWith('/') ? path : '/' + path);
        const keyHint = String(log.key || 'nv_test_your_key');
        const lines = [
            'curl -X ' + method + ' "' + url + '" \\',
            '  -H "Authorization: Bearer ' + keyHint + '" \\',
            '  -H "Accept: application/json"',
        ];
        if (method !== 'GET' && method !== 'DELETE' && log.req && Object.keys(log.req).length > 0) {
            lines[lines.length - 1] += ' \\';
            lines.push('  -H "Content-Type: application/json" \\');
            if (path.indexOf('/v1/orders') === 0 && log.req.idempotency_key) {
                lines.push('  -H "Idempotency-Key: ' + String(log.req.idempotency_key) + '" \\');
            }
            const body = JSON.stringify(log.req).replace(/'/g, "'\\''");
            lines.push("  -d '" + body + "'");
        }
        return lines.join('\n');
    }

    function openModal(idx, trigger) {
        const log = LOGS_DATA[idx];
        if (!modal || !log) return;
        currentLog = log;
        lastTrigger = trigger || document.activeElement;

        const mMethod = document.getElementById('nv-dov-m-method');
        const mPath = document.getElementById('nv-dov-m-path');
        const mStatus = document.getElementById('nv-dov-m-status');
        const mSub = document.getElementById('nv-dov-m-sub');

        if (mMethod) {
            mMethod.textContent = String(log.method || 'GET').toUpperCase();
            mMethod.className = 'nv-dov-method ' + methodClass(log.method);
        }
        if (mPath) mPath.textContent = String(log.path || '/');
        if (mStatus) {
            mStatus.textContent = String(log.status_code || 0);
            mStatus.className = 'nv-pill ' + statusClass(log.status_code);
        }
        if (mSub) {
            mSub.textContent = String(log.id || '') + ' · ' + Number(log.duration || 0) + ' ms · ' + String(log.date || '');
        }

        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = String(val ?? '-');
        };
        setText('nv-dov-m-id', log.id);
        setText('nv-dov-m-app', log.app);
        setText('nv-dov-m-ip', log.ip);
        setText('nv-dov-m-key', log.key);
        setText('nv-dov-m-date', log.date);
        setText('nv-dov-m-dur', Number(log.duration || 0) + ' ms');
        setText('nv-dov-m-req', formatJson(log.req));
        setText('nv-dov-m-res', formatJson(log.res));

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        if (mClose) mClose.focus();
    }

    function closeModal() {
        if (!modal || !modal.classList.contains('is-open')) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
        currentLog = null;
        lastTrigger = null;
    }

    document.querySelectorAll('[data-dov-inspect]').forEach((el) => {
        if (el.tagName === 'TR') {
            el.addEventListener('click', (e) => {
                if (e.target.closest('button')) return;
                openModal(Number(el.getAttribute('data-dov-inspect')), el.querySelector('button[data-dov-inspect]') || el);
            });
        } else {
            el.addEventListener('click', (e) => {
                e.stopPropagation();
                openModal(Number(el.getAttribute('data-dov-inspect')), el);
            });
        }
    });

    if (mClose) mClose.addEventListener('click', closeModal);
    if (mDismiss) mDismiss.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    async function copyText(text) {
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            await navigator.clipboard.writeText(text);
            return;
        }
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
    }

    if (mCurl) {
        mCurl.addEventListener('click', async () => {
            if (!currentLog) return;
            const cmd = buildCurl(currentLog);
            try {
                await copyText(cmd);
                notify('cURL command copied to clipboard.', 'good');
            } catch (_err) {
                notify('Could not access clipboard.', 'bad');
            }
        });
    }
})();
</script>
