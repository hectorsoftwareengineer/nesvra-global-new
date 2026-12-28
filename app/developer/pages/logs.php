<?php

declare(strict_types=1);
/**
 * Developer API Request Logs, Usage & Limits, and API Status (app/developer/pages/logs.php)
 * Scoped strictly under .nv-dlog-*. Uses existing Tostra design tokens for light/dark themes.
 * Hydrated from developer-data.php and merges live session console entries from sessionStorage.
 * Dispatches only registered window.nvDevApi route: logs.export.
 */

$dlogEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dlogReqSlug = strtolower(trim((string) ($requestedSlug ?? ($_GET['page'] ?? 'logs'))));
$dlogDefaultTab = match ($dlogReqSlug) {
    'usage'  => 'usage',
    'status' => 'status',
    default  => 'logs',
};
$dlogTabParam = strtolower(trim((string) ($_GET['tab'] ?? '')));
$dlogActiveTab = in_array($dlogTabParam, ['logs', 'usage', 'status'], true) ? $dlogTabParam : $dlogDefaultTab;

$dlogProfile    = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dlogMetrics    = is_array($nvDevMetrics ?? null) ? $nvDevMetrics : [];
$dlogDailyUsage = is_array($nvDevDailyUsage ?? null) ? array_values($nvDevDailyUsage) : [];
$dlogApps       = is_array($nvDevApps ?? null) ? array_values($nvDevApps) : [];
$dlogLogs       = is_array($nvDevLogs ?? null) ? array_values($nvDevLogs) : [];
$dlogComponents = is_array($nvDevComponents ?? null) ? array_values($nvDevComponents) : [];
$dlogNotifs     = is_array($nvDevNotifs ?? null) ? array_values($nvDevNotifs) : [];

// Derived Usage & Limits metrics (strictly from developer-data.php)
$dlogPlanName      = (string) ($dlogProfile['plan'] ?? 'Growth API');
$dlogMonthlyUsed   = max(0, (int) ($dlogMetrics['monthly_used'] ?? 0));
$dlogMonthlyQuota  = max(1, (int) ($dlogProfile['monthly_quota'] ?? 250000));
$dlogRemaining     = max(0, $dlogMonthlyQuota - $dlogMonthlyUsed);
$dlogQuotaPctRaw   = ($dlogMonthlyUsed / $dlogMonthlyQuota) * 100.0;
$dlogQuotaPct      = min(100.0, round($dlogQuotaPctRaw, 1));
$dlogRateLimitRpm  = max(0, (int) ($dlogProfile['rate_limit_rpm'] ?? 600));
$dlogOverageRate   = (float) ($dlogProfile['overage_per_1k'] ?? 0.45);
$dlogReqToday      = (int) ($dlogMetrics['requests_today'] ?? 0);
$dlogReq14d        = (int) ($dlogMetrics['requests_14d'] ?? 0);
$dlogErr14d        = (int) ($dlogMetrics['errors_14d'] ?? 0);
$dlogErrRate14d    = (float) ($dlogMetrics['error_rate_14d'] ?? 0.0);

// 429 monitor count derived directly from $nvDevLogs
$dlog429Logs = array_values(array_filter(
    $dlogLogs,
    static fn(array $row): bool => (int) ($row['status_code'] ?? 0) === 429
));
$dlog429Count = count($dlog429Logs);

// App 24h request breakdown
$dlogAppsTotal24h = 0;
$dlogAppsMax24h = 1;
foreach ($dlogApps as $__app) {
    $__r = max(0, (int) ($__app['req_24h'] ?? 0));
    $dlogAppsTotal24h += $__r;
    if ($__r > $dlogAppsMax24h) {
        $dlogAppsMax24h = $__r;
    }
}

// Daily usage aggregates
$dlogP95Sum = 0;
$dlogP95Count = count($dlogDailyUsage);
foreach ($dlogDailyUsage as $__day) {
    $dlogP95Sum += (int) ($__day['p95_ms'] ?? 0);
}
$dlogAvgP95 = $dlogP95Count > 0 ? (int) round($dlogP95Sum / $dlogP95Count) : 0;

// Component health summary derived dynamically from $nvDevComponents
$dlogCompTotal = count($dlogComponents);
$dlogCompOperational = 0;
$dlogCompDegraded = 0;
$dlogCompDown = 0;
$dlogCompP95Sum = 0;
foreach ($dlogComponents as $__comp) {
    $st = strtolower(trim((string) ($__comp['status'] ?? '')));
    if ($st === 'operational') {
        $dlogCompOperational++;
    } elseif ($st === 'degraded' || $st === 'partial outage') {
        $dlogCompDegraded++;
    } else {
        $dlogCompDown++;
    }
    $dlogCompP95Sum += (int) ($__comp['p95_ms'] ?? 0);
}
$dlogCompAvgP95 = $dlogCompTotal > 0 ? (int) round($dlogCompP95Sum / $dlogCompTotal) : 0;

$dlogHealthTone = 'good';
$dlogHealthHeadline = 'All systems operational';
$dlogHealthSub = $dlogCompTotal > 0
    ? $dlogCompOperational . '/' . $dlogCompTotal . ' components operational with normal response times.'
    : 'No platform components are currently reporting telemetry.';
if ($dlogCompDown > 0) {
    $dlogHealthTone = 'bad';
    $dlogHealthHeadline = $dlogCompOperational . '/' . $dlogCompTotal . ' components operational';
    $dlogHealthSub = $dlogCompDown . ' component experiencing disruption. Engineering is actively mitigating impact.';
} elseif ($dlogCompDegraded > 0) {
    $dlogHealthTone = 'warn';
    $dlogHealthHeadline = $dlogCompOperational . '/' . $dlogCompTotal . ' components operational';
    $dlogHealthSub = $dlogCompDegraded . ' component reporting elevated latency. Core API traffic continues normally.';
}

// Match INC-412 and REL-140 from $nvDevNotifs so incident history stays reconciled
$dlogInc412 = null;
$dlogRel140 = null;
foreach ($dlogNotifs as $__nt) {
    $ref = (string) ($__nt['ref'] ?? '');
    if ($ref === 'INC-412') {
        $dlogInc412 = $__nt;
    } elseif ($ref === 'REL-140') {
        $dlogRel140 = $__nt;
    }
}

$dlogIncidents = [
    [
        'id'      => (string) ($dlogInc412['ref'] ?? 'INC-412'),
        'title'   => (string) ($dlogInc412['title'] ?? 'Webhooks dispatcher p95 latency notice'),
        'message' => (string) ($dlogInc412['msg'] ?? 'Outbound webhook delivery is currently degraded (410 ms p95). No events have been dropped.'),
        'status'  => 'Monitoring',
        'tone'    => 'warn',
        'time'    => (string) ($dlogInc412['time'] ?? '3 hours ago'),
        'scope'   => 'Webhooks Dispatcher',
    ],
    [
        'id'      => 'MNT-209',
        'title'   => 'EU-West edge routing maintenance completed',
        'message' => 'Scheduled TLS certificate rotation and connection pool tuning completed with zero downtime.',
        'status'  => 'Completed',
        'tone'    => 'good',
        'time'    => '2 days ago',
        'scope'   => 'Authentication & OAuth',
    ],
    [
        'id'      => (string) ($dlogRel140['ref'] ?? 'REL-140'),
        'title'   => (string) ($dlogRel140['title'] ?? 'API v1.4 telecom & eSIM schemas published'),
        'message' => (string) ($dlogRel140['msg'] ?? 'Updated operator bundle and regional eSIM payloads are live in the Sandbox Console.'),
        'status'  => 'Resolved',
        'tone'    => 'info',
        'time'    => (string) ($dlogRel140['time'] ?? '4 days ago'),
        'scope'   => 'Sandbox Environment',
    ],
];

// Initial SSR log count summary
$dlogInit2xx = 0;
$dlogInit4xx = 0;
$dlogInit5xx = 0;
$dlogInitDurSum = 0;
foreach ($dlogLogs as $__lg) {
    $sc = (int) ($__lg['status_code'] ?? 0);
    if ($sc >= 200 && $sc < 300) {
        $dlogInit2xx++;
    } elseif ($sc >= 400 && $sc < 500) {
        $dlogInit4xx++;
    } elseif ($sc >= 500) {
        $dlogInit5xx++;
    }
    $dlogInitDurSum += (int) ($__lg['duration'] ?? 0);
}
$dlogInitAvgMs = count($dlogLogs) > 0 ? (int) round($dlogInitDurSum / count($dlogLogs)) : 0;

$dlogJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dlogLogsJson = json_encode($dlogLogs, $dlogJsonFlags) ?: '[]';
$dlogInitTabJson = json_encode($dlogActiveTab, $dlogJsonFlags) ?: '"logs"';
?>

<style>
.nv-dlog-page {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

.nv-dlog-tabs {
    margin-bottom: 0;
}

.nv-dlog-panel {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

.nv-dlog-panel[hidden] {
    display: none !important;
}

/* KPI Strip */
.nv-dlog-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.nv-dlog-kpi {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 18px 20px;
    border-radius: var(--nv-radius, 18px);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    min-width: 0;
}

.nv-dlog-kpi__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.nv-dlog-kpi__lbl {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dlog-kpi__ico {
    width: 30px;
    height: 30px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    flex: none;
}

.nv-dlog-kpi__ico.is-good { background: var(--nv-good-soft); color: var(--nv-good); }
.nv-dlog-kpi__ico.is-warn { background: var(--nv-warn-soft); color: var(--nv-warn); }
.nv-dlog-kpi__ico.is-bad  { background: var(--nv-bad-soft);  color: var(--nv-bad); }
.nv-dlog-kpi__ico.is-info { background: var(--nv-info-soft); color: var(--nv-info); }

.nv-dlog-kpi__val {
    font-size: 27px;
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dlog-kpi__val.is-warn { color: var(--nv-warn); }
.nv-dlog-kpi__val.is-bad  { color: var(--nv-bad); }

.nv-dlog-kpi__sub {
    font-size: 12px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

/* Flush Card Header & Toolbar */
.nv-dlog-chead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dlog-chead__copy {
    min-width: 0;
}

.nv-dlog-chead__title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dlog-chead__sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dlog-session-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 2px 9px;
    border-radius: 999px;
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 700;
}

.nv-dlog-session-chip[hidden] {
    display: none !important;
}

.nv-dlog-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-dlog-toolbar__left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    flex: 1 1 360px;
    min-width: 0;
}

.nv-dlog-search {
    position: relative;
    flex: 1 1 220px;
    max-width: 320px;
    min-width: 180px;
}

.nv-dlog-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    pointer-events: none;
}

.nv-dlog-input,
.nv-dlog-select {
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 13px;
    padding: 0 12px;
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
}

.nv-dlog-search .nv-dlog-input {
    width: 100%;
    padding-left: 36px;
}

.nv-dlog-input:focus,
.nv-dlog-select:focus {
    outline: none;
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dlog-select {
    padding-right: 28px;
    cursor: pointer;
}

.nv-dlog-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-dlog-filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-muted);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
}

.nv-dlog-filter-pill:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-dlog-filter-pill[aria-pressed="true"] {
    background: var(--nv-ink);
    border-color: var(--nv-ink);
    color: var(--nv-card);
}

.nv-dlog-filter-pill span {
    font-family: var(--nv-mono);
    font-size: 11px;
    opacity: 0.78;
}

.nv-dlog-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border-radius: 9px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    text-decoration: none;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
}

.nv-dlog-btn:hover:not(:disabled) {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

.nv-dlog-btn--primary {
    height: 38px;
    padding: 0 15px;
    border-radius: 10px;
    border-color: var(--nv-accent);
    background: var(--nv-accent);
    color: #ffffff;
}

.nv-dlog-btn--primary:hover:not(:disabled) {
    background: var(--nv-accent-hi, #e67c00);
    border-color: var(--nv-accent-hi, #e67c00);
    color: #ffffff;
}

.nv-dlog-btn--sm {
    height: 30px;
    padding: 0 11px;
    font-size: 12px;
}

/* Request Logs Table */
.nv-dlog-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.nv-dlog-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 820px;
}

.nv-dlog-table th {
    padding: 12px 18px;
    text-align: left;
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.02em;
    color: var(--nv-muted);
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card);
    white-space: nowrap;
}

.nv-dlog-table th.is-right,
.nv-dlog-table td.is-right {
    text-align: right;
}

.nv-dlog-table td {
    padding: 14px 18px;
    border-bottom: 1px solid var(--nv-line);
    vertical-align: middle;
    font-size: 13px;
    color: var(--nv-ink);
}

.nv-dlog-table tbody tr:last-child td {
    border-bottom: 0;
}

.nv-dlog-table tfoot td {
    padding: 13px 18px;
    border-top: 1px solid var(--nv-line-2);
    background: var(--nv-surface);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dlog-row-click {
    cursor: pointer;
    transition: background-color 0.14s ease;
}

.nv-dlog-row-click:hover td {
    background: var(--nv-card-2);
}

.nv-dlog-method {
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
    white-space: nowrap;
}

.nv-dlog-method.is-get    { background: var(--nv-info-soft);   color: var(--nv-info); }
.nv-dlog-method.is-post   { background: var(--nv-good-soft);   color: var(--nv-good); }
.nv-dlog-method.is-delete { background: var(--nv-bad-soft);    color: var(--nv-bad); }
.nv-dlog-method.is-put,
.nv-dlog-method.is-patch  { background: var(--nv-warn-soft);   color: var(--nv-warn); }

.nv-dlog-path-cell {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.nv-dlog-path {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-word;
}

.nv-dlog-meta-line {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}

.nv-dlog-live-tag {
    display: inline-flex;
    align-items: center;
    padding: 1px 6px;
    border-radius: 5px;
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
}

.nv-dlog-http {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dlog-http.is-good { background: var(--nv-good-soft); color: var(--nv-good); }
.nv-dlog-http.is-warn { background: var(--nv-warn-soft); color: var(--nv-warn); }
.nv-dlog-http.is-bad  { background: var(--nv-bad-soft);  color: var(--nv-bad); }

.nv-dlog-mono {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dlog-lat.is-warn { color: var(--nv-warn); font-weight: 600; }
.nv-dlog-lat.is-bad  { color: var(--nv-bad);  font-weight: 600; }

.nv-dlog-app-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.nv-dlog-app-name {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
}

.nv-dlog-key-mask {
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}

.nv-dlog-time {
    font-size: 12.5px;
    color: var(--nv-muted);
    white-space: nowrap;
}

.nv-dlog-empty {
    padding: 44px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: var(--nv-muted);
    font-size: 13.5px;
}

.nv-dlog-empty strong {
    color: var(--nv-ink);
    font-size: 15px;
}

.nv-dlog-empty[hidden] {
    display: none !important;
}

/* Usage & Limits Grid */
.nv-dlog-usage-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.nv-dlog-stat-card {
    padding: 22px;
    border-radius: var(--nv-radius, 18px);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
}

.nv-dlog-stat-card__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.nv-dlog-stat-card__title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dlog-stat-card__sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dlog-big-figure {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
    font-variant-numeric: tabular-nums;
}

.nv-dlog-big-figure strong {
    font-size: 30px;
    font-weight: 700;
    letter-spacing: -0.03em;
    color: var(--nv-ink);
    line-height: 1.05;
}

.nv-dlog-big-figure span {
    font-size: 14px;
    font-weight: 500;
    color: var(--nv-muted);
}

.nv-dlog-meter {
    margin: 2px 0 0;
    height: 10px;
}

.nv-dlog-meter > i {
    width: 0%;
    transition: width 0.7s cubic-bezier(0.22, 1, 0.36, 1);
}

.nv-dlog-meter > i.is-good { background: var(--nv-good); }
.nv-dlog-meter > i.is-warn { background: var(--nv-warn); }
.nv-dlog-meter > i.is-bad  { background: var(--nv-bad); }

.nv-dlog-stat-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 10px;
    border-top: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

.nv-dlog-stat-foot strong {
    color: var(--nv-ink);
}

.nv-dlog-429-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dlog-429-box.is-warn {
    background: var(--nv-warn-soft);
    border-color: transparent;
}

.nv-dlog-429-box__copy {
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-size: 12.5px;
    color: var(--nv-ink-2);
}

.nv-dlog-429-box__copy strong {
    font-size: 13px;
    color: var(--nv-ink);
}

.nv-dlog-429-count {
    font-family: var(--nv-mono);
    font-size: 20px;
    font-weight: 700;
    color: var(--nv-warn);
    font-variant-numeric: tabular-nums;
}

/* Per-app horizontal bars */
.nv-dlog-apps-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 18px 22px 22px;
}

.nv-dlog-app-bar {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.nv-dlog-app-bar__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.nv-dlog-app-bar__left {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    min-width: 0;
}

.nv-dlog-app-bar__name {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dlog-app-bar__id {
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}

.nv-dlog-app-bar__right {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
    color: var(--nv-ink);
}

.nv-dlog-app-bar__right span {
    color: var(--nv-muted);
}

.nv-dlog-hbar {
    height: 9px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}

.nv-dlog-hbar > i {
    display: block;
    height: 100%;
    width: 0%;
    border-radius: inherit;
    background: var(--nv-accent);
    transition: width 0.7s cubic-bezier(0.22, 1, 0.36, 1);
}

.nv-dlog-hbar > i.is-muted {
    background: var(--nv-muted);
    opacity: 0.6;
}

/* API Status Banner & Components */
.nv-dlog-health {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 20px 24px;
    border-radius: var(--nv-radius, 18px);
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
}

.nv-dlog-health.is-good {
    background: linear-gradient(135deg, var(--nv-good-soft) 0%, var(--nv-card) 58%);
}

.nv-dlog-health.is-warn {
    background: linear-gradient(135deg, var(--nv-warn-soft) 0%, var(--nv-card) 58%);
}

.nv-dlog-health.is-bad {
    background: linear-gradient(135deg, var(--nv-bad-soft) 0%, var(--nv-card) 58%);
}

.nv-dlog-health__left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.nv-dlog-health__ico {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    flex: none;
}

.nv-dlog-health.is-good .nv-dlog-health__ico { background: var(--nv-good-soft); color: var(--nv-good); }
.nv-dlog-health.is-warn .nv-dlog-health__ico { background: var(--nv-warn-soft); color: var(--nv-warn); }
.nv-dlog-health.is-bad  .nv-dlog-health__ico { background: var(--nv-bad-soft);  color: var(--nv-bad); }

.nv-dlog-health__title {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dlog-health__sub {
    margin: 3px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
}

.nv-dlog-health__stats {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.nv-dlog-health__metric {
    padding: 8px 14px;
    border-radius: 12px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-variant-numeric: tabular-nums;
}

.nv-dlog-health__metric span {
    font-size: 11px;
    color: var(--nv-muted);
    font-weight: 600;
}

.nv-dlog-health__metric strong {
    font-family: var(--nv-mono);
    font-size: 14px;
    color: var(--nv-ink);
}

.nv-dlog-comp-list {
    display: flex;
    flex-direction: column;
}

.nv-dlog-comp-row {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) auto auto auto;
    align-items: center;
    gap: 16px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dlog-comp-row:last-child {
    border-bottom: 0;
}

.nv-dlog-comp-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--nv-ink);
}

.nv-dlog-comp-meta {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 1px;
    min-width: 78px;
    font-variant-numeric: tabular-nums;
}

.nv-dlog-comp-meta span {
    font-size: 11px;
    color: var(--nv-muted);
}

.nv-dlog-comp-meta strong {
    font-family: var(--nv-mono);
    font-size: 13px;
    color: var(--nv-ink);
}

.nv-dlog-inc-list {
    display: flex;
    flex-direction: column;
}

.nv-dlog-inc-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dlog-inc-item:last-child {
    border-bottom: 0;
}

.nv-dlog-inc-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dlog-inc-title {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 14px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dlog-inc-ref {
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
}

.nv-dlog-inc-msg {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-muted);
}

.nv-dlog-inc-foot {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--nv-muted);
}

/* Request Inspector Modal */
.nv-dlog-modal {
    position: fixed;
    inset: 0;
    z-index: 150;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15, 15, 18, 0.58);
    backdrop-filter: blur(4px);
}

.nv-dlog-modal.is-open {
    display: flex;
}

.nv-dlog-modal__panel {
    width: min(740px, 100%);
    max-height: min(90vh, 840px);
    display: flex;
    flex-direction: column;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    border-radius: 20px;
    box-shadow: var(--nv-shadow-lg, 0 28px 60px -24px rgba(15, 23, 42, 0.35));
    overflow: hidden;
    animation: nvDlogModalIn 0.18s var(--nv-ease, ease);
}

@keyframes nvDlogModalIn {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.nv-dlog-modal__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dlog-modal__title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dlog-modal__sub {
    margin: 5px 0 0;
    font-family: var(--nv-mono);
    font-size: 12px;
    color: var(--nv-muted);
    word-break: break-all;
}

.nv-dlog-modal__close {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-muted);
    display: grid;
    place-items: center;
    cursor: pointer;
    flex: none;
    transition: color 0.15s ease, border-color 0.15s ease;
}

.nv-dlog-modal__close:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-dlog-modal__body {
    padding: 20px 22px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dlog-meta-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.nv-dlog-meta-box {
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.nv-dlog-meta-box span {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dlog-meta-box strong {
    font-family: var(--nv-mono);
    font-size: 12px;
    color: var(--nv-ink);
    word-break: break-all;
}

.nv-dlog-code-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 6px;
}

.nv-dlog-code-head span {
    font-size: 12px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dlog-pre {
    margin: 0;
    padding: 14px 16px;
    border-radius: 12px;
    border: 1px solid var(--nv-line);
    background: #141416;
    color: #f3f4f6;
    font-family: var(--nv-mono);
    font-size: 12px;
    line-height: 1.55;
    overflow: auto;
    max-height: 240px;
    white-space: pre;
    tab-size: 2;
}

html[data-theme="dark"] .nv-dlog-pre {
    background: #101012;
    border-color: var(--nv-line-2);
}

.nv-dlog-modal__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-top: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-dlog-modal__foot-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Responsive */
@media (max-width: 1024px) {
    .nv-dlog-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-dlog-usage-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 720px) {
    .nv-dlog-comp-row {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 10px 14px;
    }
    .nv-dlog-comp-meta {
        align-items: flex-start;
    }
    .nv-dlog-meta-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-dlog-table {
        min-width: 0;
    }
}

@media (max-width: 520px) {
    .nv-dlog-kpis {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-dlog-meta-grid {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-dlog-modal {
        padding: 10px;
    }
}
</style>

<div class="nv-dlog-page" id="nv-dlog-root">

    <!-- Underline Tabs -->
    <nav class="nv-tabs nv-dlog-tabs" role="tablist" aria-label="Logs, usage, and status sections">
        <button type="button" role="tab" id="nv-dlog-tab-logs"
                aria-controls="nv-dlog-panel-logs"
                aria-selected="<?= $dlogActiveTab === 'logs' ? 'true' : 'false' ?>"
                data-dlog-tab="logs">
            Request logs
            <span class="nv-tabs__badge" id="nv-dlog-badge-logs"><?= count($dlogLogs) ?></span>
        </button>
        <button type="button" role="tab" id="nv-dlog-tab-usage"
                aria-controls="nv-dlog-panel-usage"
                aria-selected="<?= $dlogActiveTab === 'usage' ? 'true' : 'false' ?>"
                data-dlog-tab="usage">
            Usage &amp; limits
        </button>
        <button type="button" role="tab" id="nv-dlog-tab-status"
                aria-controls="nv-dlog-panel-status"
                aria-selected="<?= $dlogActiveTab === 'status' ? 'true' : 'false' ?>"
                data-dlog-tab="status">
            API status
            <span class="nv-tabs__badge"><?= $dlogCompOperational ?>/<?= $dlogCompTotal ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- TAB 1: REQUEST LOGS -->
    <section class="nv-dlog-panel" id="nv-dlog-panel-logs" role="tabpanel" aria-labelledby="nv-dlog-tab-logs" data-dlog-panel="logs" <?= $dlogActiveTab !== 'logs' ? 'hidden' : '' ?>>

        <div class="nv-dlog-kpis" aria-label="Request log summary">
            <article class="nv-dlog-kpi">
                <div class="nv-dlog-kpi__top">
                    <span class="nv-dlog-kpi__lbl">Logged requests</span>
                    <span class="nv-dlog-kpi__ico is-info" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </span>
                </div>
                <strong class="nv-dlog-kpi__val" id="nv-dlog-kpi-total"><?= count($dlogLogs) ?></strong>
                <span class="nv-dlog-kpi__sub" id="nv-dlog-kpi-total-sub">From sandbox &amp; live logs</span>
            </article>
            <article class="nv-dlog-kpi">
                <div class="nv-dlog-kpi__top">
                    <span class="nv-dlog-kpi__lbl">2xx responses</span>
                    <span class="nv-dlog-kpi__ico is-good" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </span>
                </div>
                <strong class="nv-dlog-kpi__val" id="nv-dlog-kpi-2xx"><?= $dlogInit2xx ?></strong>
                <span class="nv-dlog-kpi__sub">Completed cleanly</span>
            </article>
            <article class="nv-dlog-kpi">
                <div class="nv-dlog-kpi__top">
                    <span class="nv-dlog-kpi__lbl">4xx client errors</span>
                    <span class="nv-dlog-kpi__ico is-warn" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </span>
                </div>
                <strong class="nv-dlog-kpi__val <?= $dlogInit4xx > 0 ? 'is-warn' : '' ?>" id="nv-dlog-kpi-4xx"><?= $dlogInit4xx ?></strong>
                <span class="nv-dlog-kpi__sub">Validation &amp; rate limits</span>
            </article>
            <article class="nv-dlog-kpi">
                <div class="nv-dlog-kpi__top">
                    <span class="nv-dlog-kpi__lbl">5xx / Avg latency</span>
                    <span class="nv-dlog-kpi__ico is-bad" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </span>
                </div>
                <strong class="nv-dlog-kpi__val <?= $dlogInit5xx > 0 ? 'is-bad' : '' ?>" id="nv-dlog-kpi-5xx"><?= $dlogInit5xx ?></strong>
                <span class="nv-dlog-kpi__sub" id="nv-dlog-kpi-avgms">Avg <?= $dlogInitAvgMs ?> ms</span>
            </article>
        </div>

        <article class="nv-card nv-card--flush">
            <div class="nv-dlog-chead">
                <div class="nv-dlog-chead__copy">
                    <h2 class="nv-dlog-chead__title">
                        API request logs
                        <span class="nv-dlog-session-chip" id="nv-dlog-session-chip" hidden>0 live console</span>
                    </h2>
                    <p class="nv-dlog-chead__sub">Click any request row or Inspect to review headers, JSON payloads, and a ready-to-run cURL command.</p>
                </div>
                <button type="button" class="nv-dlog-btn nv-dlog-btn--primary" id="nv-dlog-export-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export CSV
                </button>
            </div>

            <div class="nv-dlog-toolbar">
                <div class="nv-dlog-toolbar__left">
                    <div class="nv-dlog-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" class="nv-dlog-input" id="nv-dlog-search" placeholder="Search path, request ID, app, or key..." aria-label="Search API request logs">
                    </div>

                    <select class="nv-dlog-select" id="nv-dlog-method" aria-label="Filter by HTTP method">
                        <option value="ALL">Method: All</option>
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                </div>

                <div class="nv-dlog-pills" role="group" aria-label="Filter by HTTP status class">
                    <button type="button" class="nv-dlog-filter-pill" data-dlog-status="ALL" aria-pressed="true">All <span id="nv-dlog-cnt-all"><?= count($dlogLogs) ?></span></button>
                    <button type="button" class="nv-dlog-filter-pill" data-dlog-status="2xx" aria-pressed="false">2xx <span id="nv-dlog-cnt-2xx"><?= $dlogInit2xx ?></span></button>
                    <button type="button" class="nv-dlog-filter-pill" data-dlog-status="4xx" aria-pressed="false">4xx <span id="nv-dlog-cnt-4xx"><?= $dlogInit4xx ?></span></button>
                    <button type="button" class="nv-dlog-filter-pill" data-dlog-status="5xx" aria-pressed="false">5xx <span id="nv-dlog-cnt-5xx"><?= $dlogInit5xx ?></span></button>
                </div>
            </div>

            <div class="nv-dlog-table-wrap" id="nv-dlog-table-wrap">
                <table class="nv-dlog-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Method &amp; Path</th>
                            <th>Status</th>
                            <th>Latency</th>
                            <th>App / Key</th>
                            <th>Timestamp</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dlog-tbody">
                        <?php foreach ($dlogLogs as $__idx => $__lg): ?>
                            <?php
                            $__method = strtoupper((string) ($__lg['method'] ?? 'GET'));
                            $__mCls = match ($__method) {
                                'POST'   => 'is-post',
                                'DELETE' => 'is-delete',
                                'PUT', 'PATCH' => 'is-put',
                                default  => 'is-get',
                            };
                            $__sc = (int) ($__lg['status_code'] ?? 200);
                            $__sCls = $__sc >= 500 ? 'is-bad' : ($__sc >= 400 ? 'is-warn' : 'is-good');
                            $__dur = (int) ($__lg['duration'] ?? 0);
                            $__dCls = $__dur >= 500 ? 'is-bad' : ($__dur >= 250 ? 'is-warn' : '');
                            ?>
                            <tr class="nv-dlog-row-click" data-dlog-idx="<?= (int) $__idx ?>">
                                <td>
                                    <div class="nv-dlog-path-cell">
                                        <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                            <span class="nv-dlog-method <?= $__mCls ?>"><?= $dlogEsc($__method) ?></span>
                                            <span class="nv-dlog-path"><?= $dlogEsc($__lg['path'] ?? '/') ?></span>
                                        </span>
                                        <span class="nv-dlog-meta-line"><?= $dlogEsc($__lg['id'] ?? '') ?></span>
                                    </div>
                                </td>
                                <td data-label="Status"><span class="nv-dlog-http <?= $__sCls ?>"><?= $__sc ?></span></td>
                                <td data-label="Latency"><span class="nv-dlog-mono nv-dlog-lat <?= $__dCls ?>"><?= $__dur ?> ms</span></td>
                                <td data-label="App / Key">
                                    <div class="nv-dlog-app-cell">
                                        <span class="nv-dlog-app-name"><?= $dlogEsc($__lg['app'] ?? 'Sandbox') ?></span>
                                        <span class="nv-dlog-key-mask"><?= $dlogEsc($__lg['key'] ?? '') ?></span>
                                    </div>
                                </td>
                                <td data-label="Timestamp"><span class="nv-dlog-time"><?= $dlogEsc($__lg['date'] ?? '') ?></span></td>
                                <td data-label="Action" class="is-right">
                                    <button type="button" class="nv-dlog-btn nv-dlog-btn--sm" data-dlog-inspect="<?= (int) $__idx ?>">Inspect</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-dlog-empty" id="nv-dlog-empty" hidden>
                <strong>No matching requests</strong>
                <span>Adjust your search text, HTTP method, or status filter to view logged calls.</span>
                <button type="button" class="nv-dlog-btn" id="nv-dlog-reset-filters">Reset filters</button>
            </div>
        </article>
    </section>

    <!-- TAB 2: USAGE & LIMITS -->
    <section class="nv-dlog-panel" id="nv-dlog-panel-usage" role="tabpanel" aria-labelledby="nv-dlog-tab-usage" data-dlog-panel="usage" <?= $dlogActiveTab !== 'usage' ? 'hidden' : '' ?>>

        <div class="nv-dlog-usage-grid">
            <!-- Monthly Quota Card -->
            <article class="nv-dlog-stat-card">
                <div class="nv-dlog-stat-card__head">
                    <div>
                        <h2 class="nv-dlog-stat-card__title">Monthly API quota</h2>
                        <p class="nv-dlog-stat-card__sub"><?= $dlogEsc($dlogPlanName) ?> plan billing cycle</p>
                    </div>
                    <span class="nv-pill <?= $dlogQuotaPct >= 90 ? 'is-bad' : ($dlogQuotaPct >= 75 ? 'is-warn' : 'is-good') ?>">
                        <?= number_format($dlogQuotaPct, 1) ?>% used
                    </span>
                </div>

                <div class="nv-dlog-big-figure">
                    <strong><?= number_format($dlogMonthlyUsed) ?></strong>
                    <span>/ <?= number_format($dlogMonthlyQuota) ?> requests</span>
                </div>

                <div class="nv-meter nv-dlog-meter" role="progressbar" aria-label="Monthly quota consumption"
                     aria-valuemin="0" aria-valuemax="<?= $dlogMonthlyQuota ?>" aria-valuenow="<?= $dlogMonthlyUsed ?>">
                    <i class="<?= $dlogQuotaPct >= 90 ? 'is-bad' : ($dlogQuotaPct >= 75 ? 'is-warn' : 'is-good') ?>"
                       data-dlog-fill="<?= number_format($dlogQuotaPct, 1, '.', '') ?>"></i>
                </div>

                <div class="nv-dlog-stat-foot">
                    <span>Remaining: <strong><?= number_format($dlogRemaining) ?> calls</strong></span>
                    <span>Overage rate: <strong>USD <?= number_format($dlogOverageRate, 2) ?> / 1k</strong></span>
                </div>
            </article>

            <!-- Rate Limit Card -->
            <article class="nv-dlog-stat-card">
                <div class="nv-dlog-stat-card__head">
                    <div>
                        <h2 class="nv-dlog-stat-card__title">Rate limit &amp; burst monitor</h2>
                        <p class="nv-dlog-stat-card__sub">Shared rolling window across active workspace keys</p>
                    </div>
                    <span class="nv-pill is-info">Rolling 60s</span>
                </div>

                <div class="nv-dlog-big-figure">
                    <strong><?= number_format($dlogRateLimitRpm) ?></strong>
                    <span>req / min limit</span>
                </div>

                <div class="nv-dlog-429-box <?= $dlog429Count > 0 ? 'is-warn' : '' ?>">
                    <div class="nv-dlog-429-box__copy">
                        <strong>HTTP 429 monitor (recent logs)</strong>
                        <span>
                            <?php if ($dlog429Count > 0): ?>
                                Throttled on <?= $dlogEsc($dlog429Logs[0]['app'] ?? 'Sandbox app') ?> (<?= $dlogEsc($dlog429Logs[0]['id'] ?? '') ?>). Respect <code>Retry-After</code> headers.
                            <?php else: ?>
                                No HTTP 429 responses recorded in the current log window.
                            <?php endif; ?>
                        </span>
                    </div>
                    <span class="nv-dlog-429-count"><?= $dlog429Count ?></span>
                </div>

                <div class="nv-dlog-stat-foot">
                    <span>Requests today: <strong><?= number_format($dlogReqToday) ?></strong></span>
                    <a href="index.php?page=docs&amp;section=errors" class="nv-dlog-btn nv-dlog-btn--sm">Backoff guide</a>
                </div>
            </article>
        </div>

        <!-- Per-app 24h Breakdown -->
        <article class="nv-card nv-card--flush">
            <div class="nv-dlog-chead">
                <div class="nv-dlog-chead__copy">
                    <h2 class="nv-dlog-chead__title">Per-app 24h request breakdown</h2>
                    <p class="nv-dlog-chead__sub">Total of <?= number_format($dlogAppsTotal24h) ?> requests distributed across <?= count($dlogApps) ?> registered applications.</p>
                </div>
                <a href="index.php?page=apps" class="nv-dlog-btn nv-dlog-btn--sm">Manage apps</a>
            </div>
            <div class="nv-dlog-apps-list">
                <?php foreach ($dlogApps as $__app): ?>
                    <?php
                    $__appReq = max(0, (int) ($__app['req_24h'] ?? 0));
                    $__sharePct = $dlogAppsTotal24h > 0 ? round(($__appReq / $dlogAppsTotal24h) * 100, 1) : 0.0;
                    $__barPct = round(($__appReq / $dlogAppsMax24h) * 100, 1);
                    $__appStatus = (string) ($__app['status'] ?? 'Active');
                    $__isPaused = strcasecmp($__appStatus, 'Active') !== 0;
                    ?>
                    <div class="nv-dlog-app-bar">
                        <div class="nv-dlog-app-bar__top">
                            <div class="nv-dlog-app-bar__left">
                                <span class="nv-dlog-app-bar__name"><?= $dlogEsc($__app['name'] ?? '') ?></span>
                                <span class="nv-dlog-app-bar__id"><?= $dlogEsc($__app['id'] ?? '') ?></span>
                                <span class="nv-pill <?= $__isPaused ? 'is-warn' : 'is-good' ?>"><?= $dlogEsc($__appStatus) ?></span>
                            </div>
                            <div class="nv-dlog-app-bar__right">
                                <strong><?= number_format($__appReq) ?> req</strong>
                                <span>(<?= number_format($__sharePct, 1) ?>% &middot; <?= (int) ($__app['rpm'] ?? 0) ?> rpm)</span>
                            </div>
                        </div>
                        <div class="nv-dlog-hbar" role="img" aria-label="<?= $dlogEsc($__app['name'] ?? 'App') ?>: <?= number_format($__appReq) ?> requests">
                            <i class="<?= $__isPaused ? 'is-muted' : '' ?>" data-dlog-fill="<?= number_format($__barPct, 1, '.', '') ?>"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <!-- 14-Day Daily Usage Table -->
        <article class="nv-card nv-card--flush">
            <div class="nv-dlog-chead">
                <div class="nv-dlog-chead__copy">
                    <h2 class="nv-dlog-chead__title">14-day daily usage</h2>
                    <p class="nv-dlog-chead__sub">Daily request volume, error ratio, and 95th percentile response latency.</p>
                </div>
                <span class="nv-dlog-mono" style="color:var(--nv-muted)"><?= number_format($dlogReq14d) ?> total &middot; <?= number_format($dlogErrRate14d, 2) ?>% errors</span>
            </div>
            <div class="nv-dlog-table-wrap">
                <table class="nv-dlog-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th class="is-right">Requests</th>
                            <th class="is-right">Errors</th>
                            <th class="is-right">Error %</th>
                            <th class="is-right">p95 latency</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dlogDailyUsage as $__day): ?>
                            <?php
                            $__dReq = (int) ($__day['requests'] ?? 0);
                            $__dErr = (int) ($__day['errors'] ?? 0);
                            $__dErrPct = $__dReq > 0 ? ($__dErr / $__dReq) * 100.0 : 0.0;
                            $__dP95 = (int) ($__day['p95_ms'] ?? 0);
                            $__eTone = $__dErrPct >= 1.2 ? 'is-warn' : 'is-good';
                            $__pTone = $__dP95 >= 210 ? 'is-warn' : '';
                            ?>
                            <tr>
                                <td><strong><?= $dlogEsc($__day['date'] ?? '') ?></strong></td>
                                <td data-label="Requests" class="is-right"><span class="nv-dlog-mono"><?= number_format($__dReq) ?></span></td>
                                <td data-label="Errors" class="is-right"><span class="nv-dlog-mono"><?= number_format($__dErr) ?></span></td>
                                <td data-label="Error %" class="is-right"><span class="nv-dlog-http <?= $__eTone ?>"><?= number_format($__dErrPct, 2) ?>%</span></td>
                                <td data-label="p95 ms" class="is-right"><span class="nv-dlog-mono nv-dlog-lat <?= $__pTone ?>"><?= $__dP95 ?> ms</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>14-day summary</td>
                            <td class="is-right"><span class="nv-dlog-mono"><?= number_format($dlogReq14d) ?></span></td>
                            <td class="is-right"><span class="nv-dlog-mono"><?= number_format($dlogErr14d) ?></span></td>
                            <td class="is-right"><span class="nv-dlog-mono"><?= number_format($dlogErrRate14d, 2) ?>%</span></td>
                            <td class="is-right"><span class="nv-dlog-mono"><?= $dlogAvgP95 ?> ms avg</span></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </article>
    </section>

    <!-- TAB 3: API STATUS -->
    <section class="nv-dlog-panel" id="nv-dlog-panel-status" role="tabpanel" aria-labelledby="nv-dlog-tab-status" data-dlog-panel="status" <?= $dlogActiveTab !== 'status' ? 'hidden' : '' ?>>

        <!-- Overall Health Banner -->
        <div class="nv-dlog-health is-<?= $dlogHealthTone ?>" role="status" aria-live="polite">
            <div class="nv-dlog-health__left">
                <div class="nv-dlog-health__ico" aria-hidden="true">
                    <?php if ($dlogHealthTone === 'good'): ?>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <?php else: ?>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <?php endif; ?>
                </div>
                <div>
                    <h2 class="nv-dlog-health__title"><?= $dlogEsc($dlogHealthHeadline) ?></h2>
                    <p class="nv-dlog-health__sub"><?= $dlogEsc($dlogHealthSub) ?></p>
                </div>
            </div>

            <div class="nv-dlog-health__stats">
                <div class="nv-dlog-health__metric">
                    <span>Operational</span>
                    <strong><?= $dlogCompOperational ?>/<?= $dlogCompTotal ?></strong>
                </div>
                <div class="nv-dlog-health__metric">
                    <span>Avg p95</span>
                    <strong><?= $dlogCompAvgP95 ?> ms</strong>
                </div>
            </div>
        </div>

        <!-- Component Status List -->
        <article class="nv-card nv-card--flush">
            <div class="nv-dlog-chead">
                <div class="nv-dlog-chead__copy">
                    <h2 class="nv-dlog-chead__title">Platform components</h2>
                    <p class="nv-dlog-chead__sub">Live health, rolling uptime, and 95th percentile latency per subsystem.</p>
                </div>
                <a href="index.php?page=notifications" class="nv-dlog-btn nv-dlog-btn--sm">View alerts</a>
            </div>
            <div class="nv-dlog-comp-list">
                <?php foreach ($dlogComponents as $__comp): ?>
                    <?php
                    $__cStatus = (string) ($__comp['status'] ?? 'Operational');
                    $__cLower = strtolower($__cStatus);
                    $__cTone = $__cLower === 'operational' ? 'is-good' : (str_contains($__cLower, 'degraded') ? 'is-warn' : 'is-bad');
                    $__cP95 = (int) ($__comp['p95_ms'] ?? 0);
                    ?>
                    <div class="nv-dlog-comp-row">
                        <span class="nv-dlog-comp-name"><?= $dlogEsc($__comp['name'] ?? '') ?></span>
                        <span class="nv-pill <?= $__cTone ?>"><?= $dlogEsc($__cStatus) ?></span>
                        <div class="nv-dlog-comp-meta">
                            <span>Uptime</span>
                            <strong><?= $dlogEsc($__comp['uptime'] ?? '100.0%') ?></strong>
                        </div>
                        <div class="nv-dlog-comp-meta">
                            <span>p95 latency</span>
                            <strong class="nv-dlog-lat <?= $__cP95 >= 350 ? 'is-warn' : '' ?>"><?= $__cP95 ?> ms</strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <!-- Recent Incident & Maintenance History -->
        <article class="nv-card nv-card--flush">
            <div class="nv-dlog-chead">
                <div class="nv-dlog-chead__copy">
                    <h2 class="nv-dlog-chead__title">Incident &amp; maintenance history</h2>
                    <p class="nv-dlog-chead__sub">Active notices and recently completed maintenance windows synchronized with workspace alerts.</p>
                </div>
            </div>
            <div class="nv-dlog-inc-list">
                <?php foreach ($dlogIncidents as $__inc): ?>
                    <article class="nv-dlog-inc-item">
                        <div class="nv-dlog-inc-top">
                            <div class="nv-dlog-inc-title">
                                <span class="nv-dlog-inc-ref"><?= $dlogEsc($__inc['id']) ?></span>
                                <span><?= $dlogEsc($__inc['title']) ?></span>
                            </div>
                            <span class="nv-pill is-<?= $dlogEsc($__inc['tone']) ?>"><?= $dlogEsc($__inc['status']) ?></span>
                        </div>
                        <p class="nv-dlog-inc-msg"><?= $dlogEsc($__inc['message']) ?></p>
                        <div class="nv-dlog-inc-foot">
                            <span>Component: <?= $dlogEsc($__inc['scope']) ?></span>
                            <span>&middot;</span>
                            <span><?= $dlogEsc($__inc['time']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </article>
    </section>

</div>

<!-- Request Inspector Modal -->
<div class="nv-dlog-modal" id="nv-dlog-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dlog-modal-title" hidden>
    <div class="nv-dlog-modal__panel">
        <div class="nv-dlog-modal__head">
            <div style="min-width:0">
                <h3 class="nv-dlog-modal__title" id="nv-dlog-modal-title">
                    <span id="nv-dlog-m-id">REQ-00000</span>
                    <span class="nv-dlog-method is-get" id="nv-dlog-m-method">GET</span>
                    <span class="nv-dlog-http is-good" id="nv-dlog-m-status">200</span>
                </h3>
                <p class="nv-dlog-modal__sub" id="nv-dlog-m-path">/v1/</p>
            </div>
            <button type="button" class="nv-dlog-modal__close" id="nv-dlog-modal-close" aria-label="Close request inspector">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-dlog-modal__body">
            <div class="nv-dlog-meta-grid">
                <div class="nv-dlog-meta-box">
                    <span>Application</span>
                    <strong id="nv-dlog-m-app">-</strong>
                </div>
                <div class="nv-dlog-meta-box">
                    <span>Client IP</span>
                    <strong id="nv-dlog-m-ip">-</strong>
                </div>
                <div class="nv-dlog-meta-box">
                    <span>Duration</span>
                    <strong id="nv-dlog-m-dur">0 ms</strong>
                </div>
                <div class="nv-dlog-meta-box">
                    <span>API Key</span>
                    <strong id="nv-dlog-m-key">-</strong>
                </div>
                <div class="nv-dlog-meta-box">
                    <span>Timestamp</span>
                    <strong id="nv-dlog-m-date">-</strong>
                </div>
                <div class="nv-dlog-meta-box">
                    <span>Source</span>
                    <strong id="nv-dlog-m-source">Workspace log</strong>
                </div>
            </div>

            <div>
                <div class="nv-dlog-code-head">
                    <span>Request payload (JSON)</span>
                    <button type="button" class="nv-dlog-btn nv-dlog-btn--sm" id="nv-dlog-copy-req">Copy</button>
                </div>
                <pre class="nv-dlog-pre" id="nv-dlog-m-req">{}</pre>
            </div>

            <div>
                <div class="nv-dlog-code-head">
                    <span>Response body (JSON)</span>
                    <button type="button" class="nv-dlog-btn nv-dlog-btn--sm" id="nv-dlog-copy-res">Copy</button>
                </div>
                <pre class="nv-dlog-pre" id="nv-dlog-m-res">{}</pre>
            </div>
        </div>

        <div class="nv-dlog-modal__foot">
            <button type="button" class="nv-dlog-btn nv-dlog-btn--primary" id="nv-dlog-copy-curl">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                Copy cURL
            </button>
            <div class="nv-dlog-modal__foot-right">
                <button type="button" class="nv-dlog-btn" id="nv-dlog-modal-done">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const SEED_LOGS = <?= $dlogLogsJson ?>;
    const INIT_TAB = <?= $dlogInitTabJson ?>;
    const CONSOLE_HIST_KEY = 'nv_dev_console_hist_v1';
    const API_BASE = 'https://sandbox.api.nesvra.com';

    const tabBtns = Array.from(document.querySelectorAll('[data-dlog-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-dlog-panel]'));
    const searchInput = document.getElementById('nv-dlog-search');
    const methodSelect = document.getElementById('nv-dlog-method');
    const statusPills = Array.from(document.querySelectorAll('[data-dlog-status]'));
    const exportBtn = document.getElementById('nv-dlog-export-btn');
    const resetBtn = document.getElementById('nv-dlog-reset-filters');
    const tbody = document.getElementById('nv-dlog-tbody');
    const tableWrap = document.getElementById('nv-dlog-table-wrap');
    const emptyEl = document.getElementById('nv-dlog-empty');
    const sessionChip = document.getElementById('nv-dlog-session-chip');
    const badgeLogs = document.getElementById('nv-dlog-badge-logs');

    const kpiTotal = document.getElementById('nv-dlog-kpi-total');
    const kpiTotalSub = document.getElementById('nv-dlog-kpi-total-sub');
    const kpi2xx = document.getElementById('nv-dlog-kpi-2xx');
    const kpi4xx = document.getElementById('nv-dlog-kpi-4xx');
    const kpi5xx = document.getElementById('nv-dlog-kpi-5xx');
    const kpiAvgMs = document.getElementById('nv-dlog-kpi-avgms');

    const cntAll = document.getElementById('nv-dlog-cnt-all');
    const cnt2xx = document.getElementById('nv-dlog-cnt-2xx');
    const cnt4xx = document.getElementById('nv-dlog-cnt-4xx');
    const cnt5xx = document.getElementById('nv-dlog-cnt-5xx');

    const modal = document.getElementById('nv-dlog-modal');
    const modalClose = document.getElementById('nv-dlog-modal-close');
    const modalDone = document.getElementById('nv-dlog-modal-done');
    const mId = document.getElementById('nv-dlog-m-id');
    const mMethod = document.getElementById('nv-dlog-m-method');
    const mStatus = document.getElementById('nv-dlog-m-status');
    const mPath = document.getElementById('nv-dlog-m-path');
    const mApp = document.getElementById('nv-dlog-m-app');
    const mIp = document.getElementById('nv-dlog-m-ip');
    const mDur = document.getElementById('nv-dlog-m-dur');
    const mKey = document.getElementById('nv-dlog-m-key');
    const mDate = document.getElementById('nv-dlog-m-date');
    const mSource = document.getElementById('nv-dlog-m-source');
    const mReq = document.getElementById('nv-dlog-m-req');
    const mRes = document.getElementById('nv-dlog-m-res');
    const copyReqBtn = document.getElementById('nv-dlog-copy-req');
    const copyResBtn = document.getElementById('nv-dlog-copy-res');
    const copyCurlBtn = document.getElementById('nv-dlog-copy-curl');

    let statusFilter = 'ALL';
    let currentTab = INIT_TAB;
    let inspectedLog = null;
    let lastFocus = null;
    let filteredLogs = [];

    function esc(v) {
        return String(v == null ? '' : v)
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

    function safeParseJson(value) {
        if (value == null || value === '') return {};
        if (typeof value === 'object') return value;
        try {
            return JSON.parse(String(value));
        } catch (e) {
            return { raw: String(value) };
        }
    }

    function formatJson(value) {
        try {
            if (typeof value === 'string') {
                const parsed = JSON.parse(value);
                return JSON.stringify(parsed, null, 2);
            }
            return JSON.stringify(value == null ? {} : value, null, 2);
        } catch (e) {
            return String(value == null ? '' : value);
        }
    }

    function methodClass(method) {
        const m = String(method || 'GET').toUpperCase();
        if (m === 'POST') return 'is-post';
        if (m === 'DELETE') return 'is-delete';
        if (m === 'PUT' || m === 'PATCH') return 'is-put';
        return 'is-get';
    }

    function statusClass(code) {
        const c = Number(code || 0);
        if (c >= 500) return 'is-bad';
        if (c >= 400) return 'is-warn';
        return 'is-good';
    }

    function latencyClass(ms) {
        const d = Number(ms || 0);
        if (d >= 500) return 'is-bad';
        if (d >= 250) return 'is-warn';
        return '';
    }

    function normalizeSessionEntry(entry, idx) {
        if (!entry || typeof entry !== 'object') return null;
        const reqObj = safeParseJson(entry.req !== undefined ? entry.req : entry.rawBody);
        const resObj = safeParseJson(entry.res !== undefined ? entry.res : entry.responseBody);
        const path = String(entry.concretePath || entry.path || (entry.endpointKey ? '/v1/' + entry.endpointKey : '/v1/sandbox'));
        const idNum = String(idx + 1).padStart(2, '0');
        return {
            id: String(entry.id || ('SBX-' + idNum)),
            date: String(entry.date || (entry.time ? 'Today, ' + entry.time : 'This session')),
            method: String(entry.method || 'GET').toUpperCase(),
            path: path,
            status_code: Number(entry.status_code != null ? entry.status_code : (entry.status != null ? entry.status : 200)),
            duration: Math.max(0, Number(entry.duration != null ? entry.duration : (entry.latencyMs != null ? entry.latencyMs : 0))),
            key: String(entry.key || entry.apiKey || 'nv_test_sandbox'),
            app: String(entry.app || 'Sandbox Console'),
            ip: String(entry.ip || '127.0.0.1 (session)'),
            idemKey: String(entry.idemKey || ''),
            req: reqObj,
            res: resObj,
            isSession: true,
        };
    }

    function loadMergedLogs() {
        const base = Array.isArray(SEED_LOGS)
            ? SEED_LOGS.map((r) => Object.assign({}, r, { isSession: false }))
            : [];
        let sessionRows = [];
        try {
            const raw = sessionStorage.getItem(CONSOLE_HIST_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) {
                    sessionRows = parsed
                        .map((entry, idx) => normalizeSessionEntry(entry, idx))
                        .filter(Boolean);
                }
            }
        } catch (e) {
            sessionRows = [];
        }
        return { all: sessionRows.concat(base), sessionCount: sessionRows.length };
    }

    const merged = loadMergedLogs();
    const ALL_LOGS = merged.all;
    const SESSION_COUNT = merged.sessionCount;

    function updateSummaryMetrics() {
        let c2 = 0, c4 = 0, c5 = 0, durSum = 0;
        ALL_LOGS.forEach((row) => {
            const sc = Number(row.status_code || 0);
            if (sc >= 200 && sc < 300) c2++;
            else if (sc >= 400 && sc < 500) c4++;
            else if (sc >= 500) c5++;
            durSum += Number(row.duration || 0);
        });
        const total = ALL_LOGS.length;
        const avgMs = total > 0 ? Math.round(durSum / total) : 0;

        if (badgeLogs) badgeLogs.textContent = String(total);
        if (kpiTotal) kpiTotal.textContent = String(total);
        if (kpiTotalSub) {
            kpiTotalSub.textContent = SESSION_COUNT > 0
                ? 'Includes ' + SESSION_COUNT + ' console ' + (SESSION_COUNT === 1 ? 'call' : 'calls')
                : 'From sandbox & live logs';
        }
        if (kpi2xx) kpi2xx.textContent = String(c2);
        if (kpi4xx) {
            kpi4xx.textContent = String(c4);
            kpi4xx.classList.toggle('is-warn', c4 > 0);
        }
        if (kpi5xx) {
            kpi5xx.textContent = String(c5);
            kpi5xx.classList.toggle('is-bad', c5 > 0);
        }
        if (kpiAvgMs) kpiAvgMs.textContent = 'Avg ' + avgMs + ' ms';

        if (cntAll) cntAll.textContent = String(total);
        if (cnt2xx) cnt2xx.textContent = String(c2);
        if (cnt4xx) cnt4xx.textContent = String(c4);
        if (cnt5xx) cnt5xx.textContent = String(c5);

        if (sessionChip) {
            if (SESSION_COUNT > 0) {
                sessionChip.hidden = false;
                sessionChip.textContent = SESSION_COUNT + ' live console';
            } else {
                sessionChip.hidden = true;
            }
        }
    }

    function applyFilters() {
        const q = String((searchInput && searchInput.value) || '').trim().toLowerCase();
        const method = String((methodSelect && methodSelect.value) || 'ALL').toUpperCase();

        filteredLogs = ALL_LOGS.filter((row) => {
            if (method !== 'ALL' && String(row.method || '').toUpperCase() !== method) {
                return false;
            }
            const sc = Number(row.status_code || 0);
            if (statusFilter === '2xx' && (sc < 200 || sc >= 300)) return false;
            if (statusFilter === '4xx' && (sc < 400 || sc >= 500)) return false;
            if (statusFilter === '5xx' && sc < 500) return false;
            if (q) {
                const hay = [row.id, row.method, row.path, row.app, row.key, row.ip, row.date, row.status_code]
                    .join(' ')
                    .toLowerCase();
                if (hay.indexOf(q) === -1) return false;
            }
            return true;
        });

        renderLogsTable();
    }

    function renderLogsTable() {
        if (!tbody || !tableWrap || !emptyEl) return;

        if (!filteredLogs.length) {
            tbody.innerHTML = '';
            tableWrap.hidden = true;
            emptyEl.hidden = false;
            return;
        }

        tableWrap.hidden = false;
        emptyEl.hidden = true;

        tbody.innerHTML = filteredLogs.map((row, idx) => {
            const method = String(row.method || 'GET').toUpperCase();
            const mCls = methodClass(method);
            const sc = Number(row.status_code || 200);
            const sCls = statusClass(sc);
            const dur = Number(row.duration || 0);
            const dCls = latencyClass(dur);
            const liveBadge = row.isSession ? ' <span class="nv-dlog-live-tag">Session</span>' : '';

            return (
                '<tr class="nv-dlog-row-click" data-dlog-idx="' + idx + '">' +
                    '<td>' +
                        '<div class="nv-dlog-path-cell">' +
                            '<span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">' +
                                '<span class="nv-dlog-method ' + mCls + '">' + esc(method) + '</span>' +
                                '<span class="nv-dlog-path">' + esc(row.path || '/') + '</span>' +
                            '</span>' +
                            '<span class="nv-dlog-meta-line">' + esc(row.id || '') + liveBadge + '</span>' +
                        '</div>' +
                    '</td>' +
                    '<td data-label="Status"><span class="nv-dlog-http ' + sCls + '">' + esc(sc) + '</span></td>' +
                    '<td data-label="Latency"><span class="nv-dlog-mono nv-dlog-lat ' + dCls + '">' + esc(dur) + ' ms</span></td>' +
                    '<td data-label="App / Key">' +
                        '<div class="nv-dlog-app-cell">' +
                            '<span class="nv-dlog-app-name">' + esc(row.app || 'Sandbox') + '</span>' +
                            '<span class="nv-dlog-key-mask">' + esc(row.key || '') + '</span>' +
                        '</div>' +
                    '</td>' +
                    '<td data-label="Timestamp"><span class="nv-dlog-time">' + esc(row.date || '') + '</span></td>' +
                    '<td data-label="Action" class="is-right">' +
                        '<button type="button" class="nv-dlog-btn nv-dlog-btn--sm" data-dlog-inspect="' + idx + '">Inspect</button>' +
                    '</td>' +
                '</tr>'
            );
        }).join('');
    }

    function openModal(idx) {
        const row = filteredLogs[idx];
        if (!row || !modal) return;
        inspectedLog = row;
        lastFocus = document.activeElement;

        const method = String(row.method || 'GET').toUpperCase();
        const sc = Number(row.status_code || 200);

        mId.textContent = String(row.id || 'REQ');
        mMethod.textContent = method;
        mMethod.className = 'nv-dlog-method ' + methodClass(method);
        mStatus.textContent = String(sc);
        mStatus.className = 'nv-dlog-http ' + statusClass(sc);
        mPath.textContent = String(row.path || '/');
        mApp.textContent = String(row.app || 'Sandbox');
        mIp.textContent = String(row.ip || 'Not captured');
        mDur.textContent = String(Number(row.duration || 0)) + ' ms';
        mKey.textContent = String(row.key || 'N/A');
        mDate.textContent = String(row.date || 'N/A');
        mSource.textContent = row.isSession ? 'Live Console session' : 'Workspace log';
        mReq.textContent = formatJson(row.req || {});
        mRes.textContent = formatJson(row.res || {});

        modal.hidden = false;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        if (modalClose) modalClose.focus();
    }

    function closeModal() {
        if (!modal || !modal.classList.contains('is-open')) return;
        modal.classList.remove('is-open');
        modal.hidden = true;
        document.body.style.overflow = '';
        inspectedLog = null;
        if (lastFocus && typeof lastFocus.focus === 'function') {
            lastFocus.focus();
        }
    }

    function buildCurlCommand(row) {
        if (!row) return '';
        const method = String(row.method || 'GET').toUpperCase();
        const path = String(row.path || '/');
        const url = path.indexOf('http') === 0 ? path : (API_BASE + (path.charAt(0) === '/' ? path : '/' + path));
        const key = String(row.key || 'nv_test_YOUR_API_KEY');
        const parts = [
            'curl -X ' + method + ' "' + url.replace(/"/g, '\\"') + '"',
            '  -H "Authorization: Bearer ' + key.replace(/"/g, '\\"') + '"',
            '  -H "Accept: application/json"',
        ];
        if (method === 'POST' || method === 'PUT' || method === 'PATCH') {
            const reqObj = row.req && typeof row.req === 'object' ? row.req : {};
            const idem = row.idemKey || reqObj.idempotency_key || '';
            parts.push('  -H "Content-Type: application/json"');
            if (idem) {
                parts.push('  -H "Idempotency-Key: ' + String(idem).replace(/"/g, '\\"') + '"');
            }
            const bodyStr = JSON.stringify(reqObj);
            if (bodyStr && bodyStr !== '{}') {
                parts.push("  -d '" + bodyStr.replace(/'/g, "'\\''") + "'");
            }
        }
        return parts.join(' \\\n');
    }

    function copyText(text, successMsg) {
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(text).then(() => {
                notify(successMsg, 'good');
            }).catch(() => {
                fallbackCopy(text, successMsg);
            });
        } else {
            fallbackCopy(text, successMsg);
        }
    }

    function fallbackCopy(text, successMsg) {
        try {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            notify(successMsg, 'good');
        } catch (e) {
            notify('Unable to copy automatically.', 'warn');
        }
    }

    function csvCell(val) {
        const s = String(val == null ? '' : val);
        if (/[",\r\n]/.test(s)) {
            return '"' + s.replace(/"/g, '""') + '"';
        }
        return s;
    }

    async function exportCsv() {
        const rows = filteredLogs.slice();
        if (!rows.length) {
            notify('No rows to export for the current filters.', 'warn');
            return;
        }
        const headers = ['Request ID', 'Timestamp', 'Method', 'Path', 'Status', 'Latency (ms)', 'App', 'Key', 'IP', 'Source'];
        const lines = [headers.map(csvCell).join(',')];
        rows.forEach((r) => {
            lines.push([
                r.id || '',
                r.date || '',
                r.method || '',
                r.path || '',
                r.status_code != null ? r.status_code : '',
                r.duration != null ? r.duration : '',
                r.app || '',
                r.key || '',
                r.ip || '',
                r.isSession ? 'session' : 'workspace',
            ].map(csvCell).join(','));
        });

        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        const dateStamp = new Date().toISOString().slice(0, 10);
        a.href = url;
        a.download = 'nesvra-api-logs-' + dateStamp + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);

        const method = String((methodSelect && methodSelect.value) || 'ALL').toUpperCase();
        try {
            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                await window.nvDevApi.dispatch('logs.export', {
                    count: rows.length,
                    method: method,
                    status: statusFilter,
                });
            }
        } catch (err) {
            // Local CSV already downloaded; surface error notice softly
            notify((err && err.message) ? err.message : 'Export logged locally.', 'warn');
            return;
        }

        notify('Exported ' + rows.length + ' request ' + (rows.length === 1 ? 'log' : 'logs') + ' to CSV.', 'good');
    }

    function animateBars(scopeEl) {
        const root = scopeEl || document;
        const fills = root.querySelectorAll('[data-dlog-fill]');
        fills.forEach((el) => {
            const target = Math.max(0, Math.min(100, Number(el.getAttribute('data-dlog-fill') || 0)));
            el.style.width = '0%';
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    el.style.width = target + '%';
                });
            });
        });
    }

    function updateUrlTab(tab) {
        try {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'logs');
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url.toString());
        } catch (e) {}
    }

    function positionTabLine() {
        const bar = document.querySelector('.nv-dlog-tabs');
        if (!bar) return;
        const line = bar.querySelector('.nv-tabs__line');
        const active = bar.querySelector('[aria-selected="true"]');
        if (!line || !active) return;
        const br = bar.getBoundingClientRect();
        const er = active.getBoundingClientRect();
        line.style.width = er.width + 'px';
        line.style.transform = 'translate3d(' + (er.left - br.left + bar.scrollLeft) + 'px, 0, 0)';
        line.style.opacity = '1';
    }

    function switchTab(tabName, syncUrl) {
        if (!['logs', 'usage', 'status'].includes(tabName)) tabName = 'logs';
        currentTab = tabName;

        tabBtns.forEach((btn) => {
            btn.setAttribute('aria-selected', btn.dataset.dlogTab === tabName ? 'true' : 'false');
        });
        tabPanels.forEach((panel) => {
            const isTarget = panel.dataset.dlogPanel === tabName;
            panel.hidden = !isTarget;
            if (isTarget && tabName === 'usage') {
                animateBars(panel);
            }
        });

        requestAnimationFrame(positionTabLine);
        if (syncUrl !== false) {
            updateUrlTab(tabName);
        }
    }

    // Bind tab controls
    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            switchTab(btn.dataset.dlogTab, true);
        });
    });

    // Bind filters
    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (methodSelect) methodSelect.addEventListener('change', applyFilters);

    statusPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            statusFilter = String(pill.dataset.dlogStatus || 'ALL');
            statusPills.forEach((p) => {
                p.setAttribute('aria-pressed', p === pill ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (methodSelect) methodSelect.value = 'ALL';
            statusFilter = 'ALL';
            statusPills.forEach((p) => {
                p.setAttribute('aria-pressed', p.dataset.dlogStatus === 'ALL' ? 'true' : 'false');
            });
            applyFilters();
        });
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', exportCsv);
    }

    // Table row & Inspect button clicks
    if (tbody) {
        tbody.addEventListener('click', (e) => {
            const inspectBtn = e.target.closest('[data-dlog-inspect]');
            if (inspectBtn) {
                e.stopPropagation();
                openModal(Number(inspectBtn.getAttribute('data-dlog-inspect')));
                return;
            }
            const row = e.target.closest('[data-dlog-idx]');
            if (row) {
                const sel = window.getSelection ? String(window.getSelection()) : '';
                if (sel && sel.trim().length > 0) return;
                openModal(Number(row.getAttribute('data-dlog-idx')));
            }
        });
    }

    // Modal controls
    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modalDone) modalDone.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    if (copyReqBtn) {
        copyReqBtn.addEventListener('click', () => copyText(mReq.textContent || '{}', 'Request JSON copied.'));
    }
    if (copyResBtn) {
        copyResBtn.addEventListener('click', () => copyText(mRes.textContent || '{}', 'Response JSON copied.'));
    }
    if (copyCurlBtn) {
        copyCurlBtn.addEventListener('click', () => {
            if (!inspectedLog) return;
            copyText(buildCurlCommand(inspectedLog), 'cURL command copied to clipboard.');
        });
    }

    // Boot
    updateSummaryMetrics();
    applyFilters();
    switchTab(currentTab, false);
    if (currentTab === 'usage') {
        const usagePanel = document.getElementById('nv-dlog-panel-usage');
        if (usagePanel) animateBars(usagePanel);
    }
    window.addEventListener('resize', positionTabLine);
})();
</script>
