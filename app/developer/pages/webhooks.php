<?php

declare(strict_types=1);
/**
 * Developer Webhooks & Delivery History (app/developer/pages/webhooks.php)
 * Tostra design system with light/dark CSS tokens. Scoped cleanly under .nv-dwh-*.
 * Hydrated from developer-data.php and wired exclusively to registered window.nvDevApi routes.
 */

$dwhEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dwhReqSlug = strtolower(trim((string) ($requestedSlug ?? ($_GET['page'] ?? 'webhooks'))));
$dwhDefaultTab = ($dwhReqSlug === 'webhooks/history') ? 'deliveries' : 'endpoints';
$dwhTabParam = strtolower(trim((string) ($_GET['tab'] ?? '')));
$dwhActiveTab = in_array($dwhTabParam, ['endpoints', 'deliveries'], true) ? $dwhTabParam : $dwhDefaultTab;

$dwhEndpoints = is_array($nvDevWebhooks ?? null) ? array_values($nvDevWebhooks) : [];
$dwhDeliveries = is_array($nvDevWebhookDeliveries ?? null) ? array_values($nvDevWebhookDeliveries) : [];

$dwhAllEvents = [
    'order.completed',
    'order.failed',
    'order.pending',
    'payout.paid',
    'settlement.created',
];

// Derive initial SSR KPIs directly from arrays
$dwhEpTotal = count($dwhEndpoints);
$dwhEpActive = 0;
$dwhRateSum = 0.0;
foreach ($dwhEndpoints as $__ep) {
    if (strcasecmp((string) ($__ep['status'] ?? ''), 'Active') === 0) {
        $dwhEpActive++;
    }
    $dwhRateSum += (float) ($__ep['success_rate'] ?? 0);
}
$dwhAvgRate = $dwhEpTotal > 0 ? round($dwhRateSum / $dwhEpTotal, 1) : 0.0;

$dwhDelTotal = count($dwhDeliveries);
$dwhDelDelivered = 0;
$dwhDelFailed = 0;
foreach ($dwhDeliveries as $__dl) {
    $st = strtolower((string) ($__dl['status'] ?? ''));
    if ($st === 'delivered') {
        $dwhDelDelivered++;
    } elseif ($st === 'failed') {
        $dwhDelFailed++;
    }
}

$dwhJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dwhEndpointsJson = json_encode($dwhEndpoints, $dwhJsonFlags) ?: '[]';
$dwhDeliveriesJson = json_encode($dwhDeliveries, $dwhJsonFlags) ?: '[]';
$dwhEventsJson = json_encode($dwhAllEvents, $dwhJsonFlags) ?: '[]';
$dwhInitTabJson = json_encode($dwhActiveTab, $dwhJsonFlags) ?: '"endpoints"';

$dwhRateTone = static function (float $rate): string {
    if ($rate >= 95.0) {
        return 'is-good';
    }
    if ($rate >= 85.0) {
        return 'is-warn';
    }
    return 'is-bad';
};
?>

<style>
.nv-dwh-page {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

/* Header & Underline Tabs */
.nv-dwh-tabs {
    margin-bottom: 0;
}

.nv-dwh-panel[hidden] {
    display: none !important;
}

.nv-dwh-panel {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

/* KPI Strip */
.nv-dwh-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.nv-dwh-kpi {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 8px;
    padding: 18px 20px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: var(--nv-radius, 18px);
    min-width: 0;
}

.nv-dwh-kpi__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.nv-dwh-kpi__lbl {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dwh-kpi__ico {
    width: 30px;
    height: 30px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    flex: none;
}

.nv-dwh-kpi__ico.is-good {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dwh-kpi__ico.is-bad {
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
}

.nv-dwh-kpi__ico.is-accent {
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

.nv-dwh-kpi__val {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dwh-kpi__val.is-bad {
    color: var(--nv-bad);
}

.nv-dwh-kpi__sub {
    font-size: 12px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

/* Flush Card Header & Toolbars */
.nv-dwh-chead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dwh-chead__copy {
    min-width: 0;
}

.nv-dwh-chead__title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dwh-chead__sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dwh-chead__actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dwh-filters {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-dwh-filters__left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    flex: 1 1 320px;
    min-width: 0;
}

.nv-dwh-search {
    position: relative;
    flex: 1 1 220px;
    max-width: 320px;
    min-width: 180px;
}

.nv-dwh-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    pointer-events: none;
}

.nv-dwh-input,
.nv-dwh-select {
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

.nv-dwh-search .nv-dwh-input {
    width: 100%;
    padding-left: 36px;
}

.nv-dwh-input:focus,
.nv-dwh-select:focus {
    outline: none;
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dwh-select {
    padding-right: 30px;
    cursor: pointer;
}

.nv-dwh-status-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-dwh-filter-pill {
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
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
}

.nv-dwh-filter-pill:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-dwh-filter-pill[aria-pressed="true"] {
    background: var(--nv-ink);
    border-color: var(--nv-ink);
    color: var(--nv-card);
}

.nv-dwh-filter-pill span {
    font-family: var(--nv-mono);
    font-size: 11px;
    opacity: 0.78;
}

/* Tables */
.nv-dwh-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.nv-dwh-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 780px;
}

.nv-dwh-table th {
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

.nv-dwh-table th.is-right {
    text-align: right;
}

.nv-dwh-table td {
    padding: 15px 18px;
    border-bottom: 1px solid var(--nv-line);
    vertical-align: middle;
    font-size: 13px;
    color: var(--nv-ink);
}

.nv-dwh-table tbody tr:last-child td {
    border-bottom: 0;
}

.nv-dwh-row-click {
    cursor: pointer;
    transition: background-color 0.14s ease;
}

.nv-dwh-row-click:hover td {
    background: var(--nv-card-2);
}

.nv-dwh-ep-url {
    display: block;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
    max-width: 310px;
}

.nv-dwh-ep-id {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 4px;
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}

.nv-dwh-events {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    max-width: 260px;
}

.nv-dwh-evt {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 500;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-dwh-rate {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 102px;
}

.nv-dwh-rate__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}

.nv-dwh-rate__top.is-good { color: var(--nv-good); }
.nv-dwh-rate__top.is-warn { color: var(--nv-warn); }
.nv-dwh-rate__top.is-bad { color: var(--nv-bad); }

.nv-dwh-rate__bar {
    height: 6px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}

.nv-dwh-rate__fill {
    display: block;
    height: 100%;
    border-radius: 999px;
    transition: width 0.28s var(--nv-ease);
}

.nv-dwh-rate__fill.is-good { background: var(--nv-good); }
.nv-dwh-rate__fill.is-warn { background: var(--nv-warn); }
.nv-dwh-rate__fill.is-bad { background: var(--nv-bad); }

.nv-dwh-time {
    font-size: 12.5px;
    color: var(--nv-muted);
    white-space: nowrap;
}

.nv-dwh-mono {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dwh-lat.is-slow {
    color: var(--nv-warn);
    font-weight: 600;
}

.nv-dwh-lat.is-bad {
    color: var(--nv-bad);
    font-weight: 600;
}

.nv-dwh-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: nowrap;
}

.nv-dwh-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 32px;
    padding: 0 11px;
    border-radius: 9px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
}

.nv-dwh-btn:hover:not(:disabled) {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

.nv-dwh-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.nv-dwh-btn--primary {
    height: 38px;
    padding: 0 16px;
    border-radius: 10px;
    border-color: var(--nv-accent);
    background: var(--nv-accent);
    color: #ffffff;
    font-size: 13px;
}

.nv-dwh-btn--primary:hover:not(:disabled) {
    background: var(--nv-accent-hi, #e67c00);
    border-color: var(--nv-accent-hi, #e67c00);
    color: #ffffff;
}

.nv-dwh-btn--danger {
    color: var(--nv-bad);
    border-color: var(--nv-line);
}

.nv-dwh-btn--danger:hover:not(:disabled) {
    background: var(--nv-bad-soft);
    border-color: var(--nv-bad);
    color: var(--nv-bad);
}

.nv-dwh-btn--danger-solid {
    height: 38px;
    padding: 0 16px;
    border-radius: 10px;
    border-color: var(--nv-bad);
    background: var(--nv-bad);
    color: #ffffff;
    font-size: 13px;
}

.nv-dwh-btn--danger-solid:hover:not(:disabled) {
    filter: brightness(0.94);
    background: var(--nv-bad);
    border-color: var(--nv-bad);
    color: #ffffff;
}

.nv-dwh-btn--ghost {
    height: 38px;
    padding: 0 15px;
    border-radius: 10px;
    font-size: 13px;
}

.nv-dwh-del-id {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    display: block;
    margin-bottom: 4px;
}

.nv-dwh-http {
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

.nv-dwh-http.is-good {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dwh-http.is-bad {
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
}

.nv-dwh-http.is-warn {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}

.nv-dwh-empty {
    padding: 44px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    color: var(--nv-muted);
    font-size: 13.5px;
}

.nv-dwh-empty strong {
    color: var(--nv-ink);
    font-size: 15px;
}

.nv-dwh-empty[hidden] {
    display: none !important;
}

/* Info Banner */
.nv-dwh-tip {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 14px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.5;
}

.nv-dwh-tip svg {
    width: 17px;
    height: 17px;
    color: var(--nv-accent);
    flex: none;
    margin-top: 1px;
}

.nv-dwh-tip code {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    padding: 1px 6px;
    border-radius: 5px;
    background: var(--nv-card-2);
    color: var(--nv-ink);
}

/* Modals */
.nv-dwh-modal {
    position: fixed;
    inset: 0;
    z-index: 140;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(15, 15, 18, 0.56);
    backdrop-filter: blur(4px);
}

.nv-dwh-modal.is-open {
    display: flex;
}

.nv-dwh-modal__panel {
    width: min(640px, 100%);
    max-height: min(90vh, 840px);
    display: flex;
    flex-direction: column;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    border-radius: 20px;
    box-shadow: var(--nv-shadow-lg, 0 28px 60px -24px rgba(15, 23, 42, 0.35));
    overflow: hidden;
    animation: nvDwhModalIn 0.18s var(--nv-ease, ease);
}

.nv-dwh-modal__panel--sm {
    width: min(460px, 100%);
}

.nv-dwh-modal__panel--lg {
    width: min(720px, 100%);
}

@keyframes nvDwhModalIn {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.nv-dwh-modal__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dwh-modal__title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dwh-modal__sub {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    word-break: break-word;
}

.nv-dwh-modal__close {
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

.nv-dwh-modal__close:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-dwh-modal__body {
    padding: 20px 22px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dwh-modal__foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
    padding: 14px 22px;
    border-top: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-dwh-modal__foot--split {
    justify-content: space-between;
}

/* Form Elements inside Modal */
.nv-dwh-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.nv-dwh-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
}

.nv-dwh-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.nv-dwh-link-btn {
    background: none;
    border: 0;
    padding: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-accent-text);
    cursor: pointer;
}

.nv-dwh-link-btn:hover {
    text-decoration: underline;
}

.nv-dwh-help {
    font-size: 12px;
    color: var(--nv-muted);
    margin: 0;
}

.nv-dwh-error {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
    margin: 0;
}

.nv-dwh-error[hidden] {
    display: none !important;
}

.nv-dwh-ev-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.nv-dwh-check-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 11px;
    border: 1px solid var(--nv-line);
    background: var(--nv-surface);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}

.nv-dwh-check-card:hover {
    border-color: var(--nv-line-2);
    background: var(--nv-card-2);
}

.nv-dwh-check-card input {
    width: 16px;
    height: 16px;
    accent-color: var(--nv-accent);
    cursor: pointer;
    flex: none;
}

.nv-dwh-check-card span {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-ink);
}

/* Secret Reveal Box */
.nv-dwh-onetime {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 12px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.45;
}

.nv-dwh-onetime[hidden] {
    display: none !important;
}

.nv-dwh-secret-box {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line-2);
}

.nv-dwh-secret-val {
    flex: 1;
    min-width: 0;
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
}

/* Code Snippet Block */
.nv-dwh-code-wrap {
    border: 1px solid var(--nv-line);
    border-radius: 12px;
    overflow: hidden;
    background: var(--nv-surface);
}

.nv-dwh-code-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 12px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    flex-wrap: wrap;
}

.nv-dwh-code-title {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
}

.nv-dwh-code-tabs {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px;
    border-radius: 8px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}

.nv-dwh-code-tab {
    height: 26px;
    padding: 0 10px;
    border-radius: 6px;
    border: 0;
    background: transparent;
    color: var(--nv-muted);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
}

.nv-dwh-code-tab[aria-pressed="true"] {
    background: var(--nv-ink);
    color: var(--nv-card);
}

.nv-dwh-pre {
    margin: 0;
    padding: 14px;
    font-family: var(--nv-mono);
    font-size: 12px;
    line-height: 1.55;
    color: var(--nv-ink);
    background: var(--nv-surface);
    overflow-x: auto;
    max-height: 240px;
    white-space: pre;
}

/* Delivery Inspector Metadata Grid */
.nv-dwh-meta-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.nv-dwh-meta-item {
    padding: 10px 12px;
    border-radius: 11px;
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
    min-width: 0;
}

.nv-dwh-meta-item dt {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
}

.nv-dwh-meta-item dd {
    margin: 0;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-word;
    font-variant-numeric: tabular-nums;
}

/* Responsive */
@media (max-width: 1120px) {
    .nv-dwh-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .nv-dwh-table {
        min-width: 0;
    }

    .nv-dwh-table thead {
        display: none;
    }

    .nv-dwh-table,
    .nv-dwh-table tbody,
    .nv-dwh-table tr,
    .nv-dwh-table td {
        display: block;
        width: 100%;
    }

    .nv-dwh-table tbody tr {
        padding: 14px 16px;
        border-bottom: 1px solid var(--nv-line);
    }

    .nv-dwh-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        border-bottom: 0;
        text-align: right;
    }

    .nv-dwh-table td:first-child {
        display: block;
        text-align: left;
        padding-bottom: 10px;
        margin-bottom: 4px;
        border-bottom: 1px dashed var(--nv-line);
    }

    .nv-dwh-table td:not(:first-child)::before {
        content: attr(data-label);
        font-size: 11.5px;
        font-weight: 600;
        color: var(--nv-muted);
        text-align: left;
        flex: none;
    }

    .nv-dwh-events {
        justify-content: flex-end;
    }

    .nv-dwh-actions {
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .nv-dwh-ep-url {
        max-width: 100%;
    }

    .nv-dwh-meta-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .nv-dwh-ev-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 520px) {
    .nv-dwh-kpis {
        grid-template-columns: minmax(0, 1fr);
    }

    .nv-dwh-chead,
    .nv-dwh-filters {
        padding: 14px 16px;
    }

    .nv-dwh-meta-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>

<div class="nv-dwh-page" id="nv-dwh-page">

    <!-- Underline Tabs (exact 2 tabs, synced to ?tab=) -->
    <div class="nv-tabs nv-dwh-tabs" role="tablist" aria-label="Webhooks sections" id="nv-dwh-tabs">
        <button
            type="button"
            role="tab"
            id="nv-dwh-tab-endpoints"
            data-dwh-tab="endpoints"
            aria-controls="nv-dwh-panel-endpoints"
            aria-selected="<?= $dwhActiveTab === 'endpoints' ? 'true' : 'false' ?>"
        >
            Endpoints
            <span class="nv-tabs__badge" id="nv-dwh-badge-endpoints"><?= $dwhEpTotal ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dwh-tab-deliveries"
            data-dwh-tab="deliveries"
            aria-controls="nv-dwh-panel-deliveries"
            aria-selected="<?= $dwhActiveTab === 'deliveries' ? 'true' : 'false' ?>"
        >
            Delivery history
            <span class="nv-tabs__badge" id="nv-dwh-badge-deliveries"><?= $dwhDelTotal ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Summary KPI Strip (live derived from arrays) -->
    <section class="nv-dwh-kpis" aria-label="Webhook summary metrics">
        <article class="nv-dwh-kpi">
            <div class="nv-dwh-kpi__top">
                <span class="nv-dwh-kpi__lbl">Active endpoints</span>
                <span class="nv-dwh-kpi__ico is-good" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                </span>
            </div>
            <div class="nv-dwh-kpi__val" id="nv-dwh-kpi-active"><?= $dwhEpActive ?></div>
            <div class="nv-dwh-kpi__sub" id="nv-dwh-kpi-active-sub"><?= $dwhEpTotal ?> total configured</div>
        </article>

        <article class="nv-dwh-kpi">
            <div class="nv-dwh-kpi__top">
                <span class="nv-dwh-kpi__lbl">Avg success rate</span>
                <span class="nv-dwh-kpi__ico is-accent" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </span>
            </div>
            <div class="nv-dwh-kpi__val" id="nv-dwh-kpi-rate"><?= number_format($dwhAvgRate, 1) ?>%</div>
            <div class="nv-dwh-kpi__sub" id="nv-dwh-kpi-rate-sub">Across configured endpoints</div>
        </article>

        <article class="nv-dwh-kpi">
            <div class="nv-dwh-kpi__top">
                <span class="nv-dwh-kpi__lbl">Total deliveries</span>
                <span class="nv-dwh-kpi__ico" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </span>
            </div>
            <div class="nv-dwh-kpi__val" id="nv-dwh-kpi-total"><?= $dwhDelTotal ?></div>
            <div class="nv-dwh-kpi__sub" id="nv-dwh-kpi-total-sub"><?= $dwhDelDelivered ?> delivered successfully</div>
        </article>

        <article class="nv-dwh-kpi">
            <div class="nv-dwh-kpi__top">
                <span class="nv-dwh-kpi__lbl">Failed deliveries</span>
                <span class="nv-dwh-kpi__ico<?= $dwhDelFailed > 0 ? ' is-bad' : ' is-good' ?>" id="nv-dwh-kpi-failed-ico" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </span>
            </div>
            <div class="nv-dwh-kpi__val<?= $dwhDelFailed > 0 ? ' is-bad' : '' ?>" id="nv-dwh-kpi-failed"><?= $dwhDelFailed ?></div>
            <div class="nv-dwh-kpi__sub" id="nv-dwh-kpi-failed-sub"><?= $dwhDelFailed > 0 ? 'Ready for one-click retry' : 'All attempts healthy' ?></div>
        </article>
    </section>

    <!-- Tab Panel 1: Endpoints -->
    <section
        class="nv-dwh-panel"
        id="nv-dwh-panel-endpoints"
        role="tabpanel"
        aria-labelledby="nv-dwh-tab-endpoints"
        <?= $dwhActiveTab !== 'endpoints' ? 'hidden' : '' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-dwh-chead">
                <div class="nv-dwh-chead__copy">
                    <h2 class="nv-dwh-chead__title">Webhook endpoints</h2>
                    <p class="nv-dwh-chead__sub">Receive signed HTTPS event notifications when orders, payouts, or settlements change state.</p>
                </div>
                <div class="nv-dwh-chead__actions">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-dwh-open-new" style="height:38px;padding:0 16px;font-size:13px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add endpoint
                    </button>
                </div>
            </div>

            <div class="nv-dwh-table-wrap">
                <table class="nv-table nv-table--cards nv-dwh-table" id="nv-dwh-ep-table">
                    <thead>
                        <tr>
                            <th>Endpoint</th>
                            <th>Subscribed events</th>
                            <th>Success rate</th>
                            <th>Last delivery</th>
                            <th>Status</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dwh-ep-tbody">
                        <?php foreach ($dwhEndpoints as $ep):
                            $epId = (string) ($ep['id'] ?? '');
                            $epUrl = (string) ($ep['url'] ?? '');
                            $epEvents = is_array($ep['events'] ?? null) ? $ep['events'] : [];
                            $epRate = (float) ($ep['success_rate'] ?? 0);
                            $epLast = (string) ($ep['last_delivery'] ?? 'Never');
                            $epStatus = (string) ($ep['status'] ?? 'Paused');
                            $epIsActive = strcasecmp($epStatus, 'Active') === 0;
                            $epRateCls = $dwhRateTone($epRate);
                        ?>
                        <tr data-ep-id="<?= $dwhEsc($epId) ?>">
                            <td>
                                <span class="nv-dwh-ep-url"><?= $dwhEsc($epUrl) ?></span>
                                <span class="nv-dwh-ep-id"><?= $dwhEsc($epId) ?></span>
                            </td>
                            <td data-label="Subscribed events">
                                <div class="nv-dwh-events">
                                    <?php foreach ($epEvents as $evtName): ?>
                                        <span class="nv-dwh-evt"><?= $dwhEsc($evtName) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td data-label="Success rate">
                                <div class="nv-dwh-rate">
                                    <div class="nv-dwh-rate__top <?= $dwhEsc($epRateCls) ?>">
                                        <span><?= number_format($epRate, 1) ?>%</span>
                                    </div>
                                    <div class="nv-dwh-rate__bar">
                                        <span class="nv-dwh-rate__fill <?= $dwhEsc($epRateCls) ?>" style="width:<?= max(0, min(100, $epRate)) ?>%"></span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Last delivery">
                                <span class="nv-dwh-time"><?= $dwhEsc($epLast) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $epIsActive ? 'is-good' : 'is-warn' ?>"><?= $dwhEsc($epStatus) ?></span>
                            </td>
                            <td data-label="Actions" class="is-right">
                                <div class="nv-dwh-actions">
                                    <button type="button" class="nv-dwh-btn" data-ep-action="ping" data-ep-id="<?= $dwhEsc($epId) ?>">Send test ping</button>
                                    <button type="button" class="nv-dwh-btn" data-ep-action="secret" data-ep-id="<?= $dwhEsc($epId) ?>">Secret</button>
                                    <button type="button" class="nv-dwh-btn" data-ep-action="toggle" data-ep-id="<?= $dwhEsc($epId) ?>"><?= $epIsActive ? 'Pause' : 'Resume' ?></button>
                                    <button type="button" class="nv-dwh-btn nv-dwh-btn--danger" data-ep-action="delete" data-ep-id="<?= $dwhEsc($epId) ?>">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-dwh-empty" id="nv-dwh-ep-empty"<?= $dwhEpTotal > 0 ? ' hidden' : '' ?>>
                <strong>No webhook endpoints configured</strong>
                <span>Add an HTTPS endpoint to start receiving signed event notifications.</span>
                <button type="button" class="nv-dwh-btn nv-dwh-btn--primary" id="nv-dwh-open-new-empty">+ Add endpoint</button>
            </div>
        </div>

        <div class="nv-dwh-tip">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <div>
                Verify every incoming webhook with HMAC-SHA256 over <code>{timestamp}.{raw_body}</code> using your endpoint's <code>whsec_</code> secret and compare against <code>X-Nesvra-Signature</code> with constant-time equality before returning HTTP <code>200</code>.
            </div>
        </div>
    </section>

    <!-- Tab Panel 2: Delivery History -->
    <section
        class="nv-dwh-panel"
        id="nv-dwh-panel-deliveries"
        role="tabpanel"
        aria-labelledby="nv-dwh-tab-deliveries"
        <?= $dwhActiveTab !== 'deliveries' ? 'hidden' : '' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-dwh-chead">
                <div class="nv-dwh-chead__copy">
                    <h2 class="nv-dwh-chead__title">Delivery history</h2>
                    <p class="nv-dwh-chead__sub">Inspect signed webhook payloads, HTTP responses, and retry failed attempts in one click.</p>
                </div>
                <div class="nv-dwh-chead__actions">
                    <span class="nv-dwh-time" id="nv-dwh-del-summary">Showing <?= $dwhDelTotal ?> of <?= $dwhDelTotal ?> deliveries</span>
                </div>
            </div>

            <div class="nv-dwh-filters">
                <div class="nv-dwh-filters__left">
                    <div class="nv-dwh-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input
                            type="search"
                            class="nv-dwh-input"
                            id="nv-dwh-del-search"
                            placeholder="Search delivery ID, event, or endpoint..."
                            aria-label="Search webhook deliveries"
                        >
                    </div>
                    <select class="nv-dwh-select" id="nv-dwh-del-event" aria-label="Filter by event type">
                        <option value="all">All events</option>
                        <?php foreach ($dwhAllEvents as $evOpt): ?>
                            <option value="<?= $dwhEsc($evOpt) ?>"><?= $dwhEsc($evOpt) ?></option>
                        <?php endforeach; ?>
                        <option value="webhook.test">webhook.test</option>
                    </select>
                </div>

                <div class="nv-dwh-status-pills" role="group" aria-label="Filter deliveries by status">
                    <button type="button" class="nv-dwh-filter-pill" data-dwh-status="all" aria-pressed="true">
                        All <span id="nv-dwh-sc-all"><?= $dwhDelTotal ?></span>
                    </button>
                    <button type="button" class="nv-dwh-filter-pill" data-dwh-status="Delivered" aria-pressed="false">
                        Delivered <span id="nv-dwh-sc-delivered"><?= $dwhDelDelivered ?></span>
                    </button>
                    <button type="button" class="nv-dwh-filter-pill" data-dwh-status="Failed" aria-pressed="false">
                        Failed <span id="nv-dwh-sc-failed"><?= $dwhDelFailed ?></span>
                    </button>
                </div>
            </div>

            <div class="nv-dwh-table-wrap">
                <table class="nv-table nv-table--cards nv-dwh-table" id="nv-dwh-del-table">
                    <thead>
                        <tr>
                            <th>Delivery &amp; event</th>
                            <th>Endpoint</th>
                            <th>HTTP</th>
                            <th>Attempt</th>
                            <th>Latency</th>
                            <th>Sent</th>
                            <th>Status</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dwh-del-tbody">
                        <?php foreach ($dwhDeliveries as $dl):
                            $dlId = (string) ($dl['id'] ?? '');
                            $dlWhk = (string) ($dl['whk_id'] ?? '');
                            $dlDate = (string) ($dl['date'] ?? '');
                            $dlEvent = (string) ($dl['event'] ?? '');
                            $dlHttp = (int) ($dl['http'] ?? 0);
                            $dlAttempt = (int) ($dl['attempt'] ?? 1);
                            $dlDur = (int) ($dl['duration'] ?? 0);
                            $dlStatus = (string) ($dl['status'] ?? 'Failed');
                            $dlOk = strcasecmp($dlStatus, 'Delivered') === 0;
                            $httpCls = ($dlHttp >= 200 && $dlHttp < 300) ? 'is-good' : (($dlHttp >= 400 && $dlHttp < 500) ? 'is-warn' : 'is-bad');
                            $latCls = $dlDur >= 1000 ? 'is-bad' : ($dlDur >= 500 ? 'is-slow' : '');
                        ?>
                        <tr class="nv-dwh-row-click" data-del-id="<?= $dwhEsc($dlId) ?>" tabindex="0" role="button" aria-label="Inspect delivery <?= $dwhEsc($dlId) ?>">
                            <td>
                                <span class="nv-dwh-del-id"><?= $dwhEsc($dlId) ?></span>
                                <span class="nv-dwh-evt"><?= $dwhEsc($dlEvent) ?></span>
                            </td>
                            <td data-label="Endpoint">
                                <span class="nv-dwh-mono"><?= $dwhEsc($dlWhk) ?></span>
                            </td>
                            <td data-label="HTTP">
                                <span class="nv-dwh-http <?= $dwhEsc($httpCls) ?>"><?= $dlHttp ?></span>
                            </td>
                            <td data-label="Attempt">
                                <span class="nv-dwh-mono">#<?= $dlAttempt ?></span>
                            </td>
                            <td data-label="Latency">
                                <span class="nv-dwh-mono nv-dwh-lat <?= $dwhEsc($latCls) ?>"><?= $dlDur ?> ms</span>
                            </td>
                            <td data-label="Sent">
                                <span class="nv-dwh-time"><?= $dwhEsc($dlDate) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $dlOk ? 'is-good' : 'is-bad' ?>"><?= $dwhEsc($dlStatus) ?></span>
                            </td>
                            <td data-label="Action" class="is-right">
                                <button type="button" class="nv-dwh-btn" data-del-inspect="<?= $dwhEsc($dlId) ?>">Inspect</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-dwh-empty" id="nv-dwh-del-empty" hidden>
                <strong>No matching deliveries</strong>
                <span>Try clearing your search query or adjusting the event and status filters.</span>
                <button type="button" class="nv-dwh-btn nv-dwh-btn--ghost" id="nv-dwh-del-clear">Clear filters</button>
            </div>
        </div>
    </section>

</div>

<!-- Modal 1: Add Endpoint (#nv-dwh-new-modal) -->
<div class="nv-dwh-modal" id="nv-dwh-new-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dwh-new-title" aria-hidden="true">
    <div class="nv-dwh-modal__panel">
        <div class="nv-dwh-modal__head">
            <div>
                <h3 class="nv-dwh-modal__title" id="nv-dwh-new-title">Add webhook endpoint</h3>
                <p class="nv-dwh-modal__sub">Register an HTTPS URL to receive signed event payloads from NESVRA.</p>
            </div>
            <button type="button" class="nv-dwh-modal__close" data-dwh-close="nv-dwh-new-modal" aria-label="Close modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form id="nv-dwh-new-form" novalidate>
            <div class="nv-dwh-modal__body">
                <div class="nv-dwh-field">
                    <label class="nv-dwh-label" for="nv-dwh-new-url">Endpoint URL (HTTPS required)</label>
                    <input
                        type="url"
                        id="nv-dwh-new-url"
                        class="nv-dwh-input"
                        placeholder="https://hooks.yourdomain.com/nesvra"
                        autocomplete="off"
                        required
                    >
                    <p class="nv-dwh-help">Only TLS-secured URLs starting with <code>https://</code> are accepted.</p>
                    <p class="nv-dwh-error" id="nv-dwh-new-url-err" role="alert" hidden></p>
                </div>

                <div class="nv-dwh-field">
                    <div class="nv-dwh-label-row">
                        <span class="nv-dwh-label">Subscribe to events</span>
                        <button type="button" class="nv-dwh-link-btn" id="nv-dwh-new-select-all">Select all</button>
                    </div>
                    <div class="nv-dwh-ev-grid">
                        <?php foreach ($dwhAllEvents as $evOpt):
                            $evId = 'nv-dwh-ev-' . preg_replace('/[^a-z0-9]/', '-', strtolower($evOpt));
                        ?>
                        <label class="nv-dwh-check-card" for="<?= $dwhEsc($evId) ?>">
                            <input type="checkbox" id="<?= $dwhEsc($evId) ?>" name="events[]" value="<?= $dwhEsc($evOpt) ?>"<?= in_array($evOpt, ['order.completed', 'order.failed'], true) ? ' checked' : '' ?>>
                            <span><?= $dwhEsc($evOpt) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="nv-dwh-error" id="nv-dwh-new-ev-err" role="alert" hidden></p>
                </div>
            </div>

            <div class="nv-dwh-modal__foot">
                <button type="button" class="nv-dwh-btn nv-dwh-btn--ghost" data-dwh-close="nv-dwh-new-modal">Cancel</button>
                <button type="submit" class="nv-dwh-btn nv-dwh-btn--primary" id="nv-dwh-new-submit">Create endpoint</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Signing Secret & Verification (#nv-dwh-secret-modal) -->
<div class="nv-dwh-modal" id="nv-dwh-secret-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dwh-sec-title" aria-hidden="true">
    <div class="nv-dwh-modal__panel nv-dwh-modal__panel--lg">
        <div class="nv-dwh-modal__head">
            <div>
                <h3 class="nv-dwh-modal__title" id="nv-dwh-sec-title">Signing secret</h3>
                <p class="nv-dwh-modal__sub" id="nv-dwh-sec-sub">Endpoint secret for HMAC-SHA256 verification</p>
            </div>
            <button type="button" class="nv-dwh-modal__close" data-dwh-close="nv-dwh-secret-modal" aria-label="Close modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-dwh-modal__body">
            <div class="nv-dwh-onetime" id="nv-dwh-sec-onetime" hidden>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex:none;margin-top:1px" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <span id="nv-dwh-sec-onetime-msg">Copy and store this signing secret in your server environment now. Store secrets securely and never commit them to source control.</span>
            </div>

            <div class="nv-dwh-field">
                <span class="nv-dwh-label">Signing secret (whsec_)</span>
                <div class="nv-dwh-secret-box">
                    <span class="nv-dwh-secret-val" id="nv-dwh-sec-val">whsec_...</span>
                    <button type="button" class="nv-dwh-btn" id="nv-dwh-sec-toggle">Reveal</button>
                    <button type="button" class="nv-dwh-btn" id="nv-dwh-sec-copy">Copy</button>
                </div>
            </div>

            <div class="nv-dwh-code-wrap">
                <div class="nv-dwh-code-head">
                    <span class="nv-dwh-code-title">HMAC-SHA256 verification snippet</span>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <div class="nv-dwh-code-tabs" role="group" aria-label="Verification code language">
                            <button type="button" class="nv-dwh-code-tab" data-dwh-lang="node" aria-pressed="true">Node.js</button>
                            <button type="button" class="nv-dwh-code-tab" data-dwh-lang="php" aria-pressed="false">PHP</button>
                        </div>
                        <button type="button" class="nv-dwh-btn" id="nv-dwh-sec-copy-code">Copy snippet</button>
                    </div>
                </div>
                <pre class="nv-dwh-pre"><code id="nv-dwh-sec-code"></code></pre>
            </div>
        </div>

        <div class="nv-dwh-modal__foot nv-dwh-modal__foot--split">
            <button type="button" class="nv-dwh-btn nv-dwh-btn--danger" id="nv-dwh-sec-rotate">Rotate secret</button>
            <button type="button" class="nv-dwh-btn nv-dwh-btn--primary" data-dwh-close="nv-dwh-secret-modal">Done</button>
        </div>
    </div>
</div>

<!-- Modal 3: Delivery Inspector (#nv-dwh-insp-modal) -->
<div class="nv-dwh-modal" id="nv-dwh-insp-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dwh-insp-title" aria-hidden="true">
    <div class="nv-dwh-modal__panel nv-dwh-modal__panel--lg">
        <div class="nv-dwh-modal__head">
            <div>
                <h3 class="nv-dwh-modal__title" id="nv-dwh-insp-title">Delivery inspection</h3>
                <p class="nv-dwh-modal__sub" id="nv-dwh-insp-sub">Event delivery payload and response details</p>
            </div>
            <button type="button" class="nv-dwh-modal__close" data-dwh-close="nv-dwh-insp-modal" aria-label="Close modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-dwh-modal__body">
            <dl class="nv-dwh-meta-grid">
                <div class="nv-dwh-meta-item">
                    <dt>Delivery ID</dt>
                    <dd class="nv-dwh-mono" id="nv-dwh-i-id">-</dd>
                </div>
                <div class="nv-dwh-meta-item">
                    <dt>Event</dt>
                    <dd><span class="nv-dwh-evt" id="nv-dwh-i-event">-</span></dd>
                </div>
                <div class="nv-dwh-meta-item">
                    <dt>Status</dt>
                    <dd><span class="nv-pill is-good" id="nv-dwh-i-status">Delivered</span></dd>
                </div>
                <div class="nv-dwh-meta-item">
                    <dt>HTTP status</dt>
                    <dd><span class="nv-dwh-http is-good" id="nv-dwh-i-http">200</span></dd>
                </div>
                <div class="nv-dwh-meta-item">
                    <dt>Attempt count</dt>
                    <dd class="nv-dwh-mono" id="nv-dwh-i-attempt">1</dd>
                </div>
                <div class="nv-dwh-meta-item">
                    <dt>Latency</dt>
                    <dd class="nv-dwh-mono" id="nv-dwh-i-latency">0 ms</dd>
                </div>
            </dl>

            <div class="nv-dwh-meta-item">
                <dt>Endpoint URL</dt>
                <dd class="nv-dwh-mono" id="nv-dwh-i-url" style="white-space:normal;word-break:break-all">-</dd>
            </div>

            <div class="nv-dwh-code-wrap">
                <div class="nv-dwh-code-head">
                    <span class="nv-dwh-code-title">Request Payload JSON</span>
                    <button type="button" class="nv-dwh-btn" id="nv-dwh-i-copy-json">Copy JSON</button>
                </div>
                <pre class="nv-dwh-pre"><code id="nv-dwh-i-payload"></code></pre>
            </div>

            <div class="nv-dwh-code-wrap">
                <div class="nv-dwh-code-head">
                    <span class="nv-dwh-code-title">Response Body</span>
                    <span class="nv-dwh-time" id="nv-dwh-i-date">-</span>
                </div>
                <pre class="nv-dwh-pre"><code id="nv-dwh-i-response"></code></pre>
            </div>
        </div>

        <div class="nv-dwh-modal__foot nv-dwh-modal__foot--split">
            <div>
                <button type="button" class="nv-dwh-btn nv-dwh-btn--primary" id="nv-dwh-i-retry" hidden>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                    Retry delivery
                </button>
            </div>
            <button type="button" class="nv-dwh-btn nv-dwh-btn--ghost" data-dwh-close="nv-dwh-insp-modal">Close</button>
        </div>
    </div>
</div>

<!-- Modal 4: Delete Endpoint Confirmation (#nv-dwh-del-modal) -->
<div class="nv-dwh-modal" id="nv-dwh-del-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dwh-del-title" aria-hidden="true">
    <div class="nv-dwh-modal__panel nv-dwh-modal__panel--sm">
        <div class="nv-dwh-modal__head">
            <div>
                <h3 class="nv-dwh-modal__title" id="nv-dwh-del-title">Delete webhook endpoint</h3>
                <p class="nv-dwh-modal__sub">This stops all future event deliveries to this URL.</p>
            </div>
            <button type="button" class="nv-dwh-modal__close" data-dwh-close="nv-dwh-del-modal" aria-label="Close modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-dwh-modal__body">
            <p class="nv-dwh-help" style="font-size:13.5px;color:var(--nv-ink)">
                Are you sure you want to permanently remove endpoint <strong id="nv-dwh-del-id-lbl">WHK</strong>?
            </p>
            <div class="nv-dwh-meta-item">
                <dt>Target URL</dt>
                <dd class="nv-dwh-mono" id="nv-dwh-del-url-lbl" style="white-space:normal;word-break:break-all">-</dd>
            </div>
        </div>

        <div class="nv-dwh-modal__foot">
            <button type="button" class="nv-dwh-btn nv-dwh-btn--ghost" data-dwh-close="nv-dwh-del-modal">Cancel</button>
            <button type="button" class="nv-dwh-btn nv-dwh-btn--danger-solid" id="nv-dwh-del-confirm">Delete endpoint</button>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const state = {
        activeTab: <?= $dwhInitTabJson ?>,
        endpoints: <?= $dwhEndpointsJson ?>,
        deliveries: <?= $dwhDeliveriesJson ?>,
        allEvents: <?= $dwhEventsJson ?>,
        filters: {
            query: '',
            event: 'all',
            status: 'all',
        },
        secretModal: {
            epId: null,
            revealed: false,
            oneTime: false,
            lang: 'node',
        },
        inspModal: {
            delId: null,
        },
        delModal: {
            epId: null,
        },
    };

    const dom = {
        tabsBar: document.getElementById('nv-dwh-tabs'),
        tabBtns: Array.from(document.querySelectorAll('[data-dwh-tab]')),
        tabLine: document.querySelector('#nv-dwh-tabs .nv-tabs__line'),
        panelEp: document.getElementById('nv-dwh-panel-endpoints'),
        panelDel: document.getElementById('nv-dwh-panel-deliveries'),
        badgeEp: document.getElementById('nv-dwh-badge-endpoints'),
        badgeDel: document.getElementById('nv-dwh-badge-deliveries'),

        kpiActive: document.getElementById('nv-dwh-kpi-active'),
        kpiActiveSub: document.getElementById('nv-dwh-kpi-active-sub'),
        kpiRate: document.getElementById('nv-dwh-kpi-rate'),
        kpiTotal: document.getElementById('nv-dwh-kpi-total'),
        kpiTotalSub: document.getElementById('nv-dwh-kpi-total-sub'),
        kpiFailed: document.getElementById('nv-dwh-kpi-failed'),
        kpiFailedIco: document.getElementById('nv-dwh-kpi-failed-ico'),
        kpiFailedSub: document.getElementById('nv-dwh-kpi-failed-sub'),

        epTbody: document.getElementById('nv-dwh-ep-tbody'),
        epEmpty: document.getElementById('nv-dwh-ep-empty'),
        openNewBtn: document.getElementById('nv-dwh-open-new'),
        openNewEmptyBtn: document.getElementById('nv-dwh-open-new-empty'),

        delTbody: document.getElementById('nv-dwh-del-tbody'),
        delEmpty: document.getElementById('nv-dwh-del-empty'),
        delSummary: document.getElementById('nv-dwh-del-summary'),
        delSearch: document.getElementById('nv-dwh-del-search'),
        delEvent: document.getElementById('nv-dwh-del-event'),
        delClear: document.getElementById('nv-dwh-del-clear'),
        statusBtns: Array.from(document.querySelectorAll('[data-dwh-status]')),
        scAll: document.getElementById('nv-dwh-sc-all'),
        scDelivered: document.getElementById('nv-dwh-sc-delivered'),
        scFailed: document.getElementById('nv-dwh-sc-failed'),

        newModal: document.getElementById('nv-dwh-new-modal'),
        newForm: document.getElementById('nv-dwh-new-form'),
        newUrl: document.getElementById('nv-dwh-new-url'),
        newUrlErr: document.getElementById('nv-dwh-new-url-err'),
        newEvErr: document.getElementById('nv-dwh-new-ev-err'),
        newSelectAll: document.getElementById('nv-dwh-new-select-all'),
        newSubmit: document.getElementById('nv-dwh-new-submit'),

        secModal: document.getElementById('nv-dwh-secret-modal'),
        secTitle: document.getElementById('nv-dwh-sec-title'),
        secSub: document.getElementById('nv-dwh-sec-sub'),
        secOneTime: document.getElementById('nv-dwh-sec-onetime'),
        secOneTimeMsg: document.getElementById('nv-dwh-sec-onetime-msg'),
        secVal: document.getElementById('nv-dwh-sec-val'),
        secToggle: document.getElementById('nv-dwh-sec-toggle'),
        secCopy: document.getElementById('nv-dwh-sec-copy'),
        secCopyCode: document.getElementById('nv-dwh-sec-copy-code'),
        secCode: document.getElementById('nv-dwh-sec-code'),
        secRotate: document.getElementById('nv-dwh-sec-rotate'),
        langBtns: Array.from(document.querySelectorAll('[data-dwh-lang]')),

        inspModal: document.getElementById('nv-dwh-insp-modal'),
        inspSub: document.getElementById('nv-dwh-insp-sub'),
        inspId: document.getElementById('nv-dwh-i-id'),
        inspEvent: document.getElementById('nv-dwh-i-event'),
        inspStatus: document.getElementById('nv-dwh-i-status'),
        inspHttp: document.getElementById('nv-dwh-i-http'),
        inspAttempt: document.getElementById('nv-dwh-i-attempt'),
        inspLatency: document.getElementById('nv-dwh-i-latency'),
        inspUrl: document.getElementById('nv-dwh-i-url'),
        inspPayload: document.getElementById('nv-dwh-i-payload'),
        inspResponse: document.getElementById('nv-dwh-i-response'),
        inspDate: document.getElementById('nv-dwh-i-date'),
        inspCopyJson: document.getElementById('nv-dwh-i-copy-json'),
        inspRetry: document.getElementById('nv-dwh-i-retry'),

        delModal: document.getElementById('nv-dwh-del-modal'),
        delIdLbl: document.getElementById('nv-dwh-del-id-lbl'),
        delUrlLbl: document.getElementById('nv-dwh-del-url-lbl'),
        delConfirm: document.getElementById('nv-dwh-del-confirm'),
    };

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toast(msg, tone) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg, tone);
        }
    }

    function apiDispatch(routeKey, payload) {
        if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
            return window.nvDevApi.dispatch(routeKey, payload);
        }
        return Promise.resolve({ ok: true, mode: 'preview', routeKey, payload });
    }

    function copyText(text, okMsg) {
        const str = String(text ?? '');
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(str).then(() => {
                toast(okMsg || 'Copied to clipboard.');
            }).catch(() => fallbackCopy(str, okMsg));
        } else {
            fallbackCopy(str, okMsg);
        }
    }

    function fallbackCopy(str, okMsg) {
        const ta = document.createElement('textarea');
        ta.value = str;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            toast(okMsg || 'Copied to clipboard.');
        } catch (e) {
            toast('Unable to copy automatically. Select and copy manually.', 'warn');
        }
        ta.remove();
    }

    function randomHex(len) {
        const chars = '0123456789abcdef';
        let out = '';
        if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
            const bytes = new Uint8Array(len);
            window.crypto.getRandomValues(bytes);
            for (let i = 0; i < len; i++) {
                out += chars[bytes[i] % 16];
            }
        } else {
            for (let i = 0; i < len; i++) {
                out += chars[Math.floor(Math.random() * 16)];
            }
        }
        return out;
    }

    function generateSecret() {
        const full = 'whsec_' + randomHex(16);
        const mask = full.slice(0, 10) + '...' + full.slice(-4);
        return { full, mask };
    }

    function nextId(list, prefix, fallbackStart) {
        let maxNum = fallbackStart;
        list.forEach((item) => {
            const match = String(item.id || '').match(/(\d+)$/);
            if (match) {
                const n = parseInt(match[1], 10);
                if (n > maxNum) maxNum = n;
            }
        });
        return prefix + '-' + (maxNum + 1);
    }

    function formatNowLabel() {
        try {
            const d = new Date();
            const mon = d.toLocaleString('en-US', { month: 'short' });
            const day = d.getDate();
            const time = d.toLocaleString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
            return mon + ' ' + day + ', ' + time;
        } catch (e) {
            return 'Just now';
        }
    }

    function formatJson(val) {
        if (typeof val === 'string') {
            try {
                return JSON.stringify(JSON.parse(val), null, 2);
            } catch (e) {
                return val;
            }
        }
        try {
            return JSON.stringify(val ?? {}, null, 2);
        } catch (e) {
            return String(val ?? '');
        }
    }

    function findEndpoint(id) {
        return state.endpoints.find((ep) => ep.id === id) || null;
    }

    function findDelivery(id) {
        return state.deliveries.find((dl) => dl.id === id) || null;
    }

    function rateToneClass(rate) {
        if (rate >= 95) return 'is-good';
        if (rate >= 85) return 'is-warn';
        return 'is-bad';
    }

    function httpToneClass(code) {
        const n = Number(code) || 0;
        if (n >= 200 && n < 300) return 'is-good';
        if (n >= 400 && n < 500) return 'is-warn';
        return 'is-bad';
    }

    function placeTabLine() {
        if (!dom.tabsBar || !dom.tabLine) return;
        const on = dom.tabBtns.find((b) => b.dataset.dwhTab === state.activeTab) || dom.tabBtns[0];
        if (!on) return;
        const br = dom.tabsBar.getBoundingClientRect();
        const er = on.getBoundingClientRect();
        dom.tabLine.style.width = er.width + 'px';
        dom.tabLine.style.transform = 'translate3d(' + (er.left - br.left + dom.tabsBar.scrollLeft) + 'px, 0, 0)';
        dom.tabLine.style.opacity = '1';
    }

    function switchTab(tab, updateUrl) {
        const next = tab === 'deliveries' ? 'deliveries' : 'endpoints';
        state.activeTab = next;

        dom.tabBtns.forEach((btn) => {
            btn.setAttribute('aria-selected', btn.dataset.dwhTab === next ? 'true' : 'false');
        });
        if (dom.panelEp) dom.panelEp.hidden = next !== 'endpoints';
        if (dom.panelDel) dom.panelDel.hidden = next !== 'deliveries';

        if (updateUrl && window.history && typeof window.history.replaceState === 'function') {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', next);
                window.history.replaceState(null, '', url.toString());
            } catch (e) {}
        }

        requestAnimationFrame(placeTabLine);
    }

    function renderKpisAndBadges() {
        const epTotal = state.endpoints.length;
        const epActive = state.endpoints.filter((ep) => String(ep.status).toLowerCase() === 'active').length;
        const avgRate = epTotal > 0
            ? state.endpoints.reduce((sum, ep) => sum + (Number(ep.success_rate) || 0), 0) / epTotal
            : 0;

        const delTotal = state.deliveries.length;
        const delDelivered = state.deliveries.filter((dl) => String(dl.status).toLowerCase() === 'delivered').length;
        const delFailed = state.deliveries.filter((dl) => String(dl.status).toLowerCase() === 'failed').length;

        if (dom.badgeEp) dom.badgeEp.textContent = String(epTotal);
        if (dom.badgeDel) dom.badgeDel.textContent = String(delTotal);

        if (dom.kpiActive) dom.kpiActive.textContent = String(epActive);
        if (dom.kpiActiveSub) dom.kpiActiveSub.textContent = epTotal + ' total configured';
        if (dom.kpiRate) dom.kpiRate.textContent = avgRate.toFixed(1) + '%';
        if (dom.kpiTotal) dom.kpiTotal.textContent = String(delTotal);
        if (dom.kpiTotalSub) dom.kpiTotalSub.textContent = delDelivered + ' delivered successfully';

        if (dom.kpiFailed) {
            dom.kpiFailed.textContent = String(delFailed);
            dom.kpiFailed.classList.toggle('is-bad', delFailed > 0);
        }
        if (dom.kpiFailedIco) {
            dom.kpiFailedIco.classList.toggle('is-bad', delFailed > 0);
            dom.kpiFailedIco.classList.toggle('is-good', delFailed === 0);
        }
        if (dom.kpiFailedSub) {
            dom.kpiFailedSub.textContent = delFailed > 0 ? 'Ready for one-click retry' : 'All attempts healthy';
        }

        if (dom.scAll) dom.scAll.textContent = String(delTotal);
        if (dom.scDelivered) dom.scDelivered.textContent = String(delDelivered);
        if (dom.scFailed) dom.scFailed.textContent = String(delFailed);

        requestAnimationFrame(placeTabLine);
    }

    function renderEndpoints() {
        if (!dom.epTbody) return;
        const list = state.endpoints;
        if (dom.epEmpty) dom.epEmpty.hidden = list.length > 0;
        const tableWrap = dom.epTbody.closest('.nv-dwh-table-wrap');
        if (tableWrap) tableWrap.hidden = list.length === 0;

        dom.epTbody.innerHTML = list.map((ep) => {
            const id = String(ep.id || '');
            const url = String(ep.url || '');
            const events = Array.isArray(ep.events) ? ep.events : [];
            const rate = Math.max(0, Math.min(100, Number(ep.success_rate) || 0));
            const rateCls = rateToneClass(rate);
            const last = String(ep.last_delivery || 'Never');
            const status = String(ep.status || 'Paused');
            const isActive = status.toLowerCase() === 'active';

            return (
                '<tr data-ep-id="' + esc(id) + '">' +
                    '<td>' +
                        '<span class="nv-dwh-ep-url">' + esc(url) + '</span>' +
                        '<span class="nv-dwh-ep-id">' + esc(id) + '</span>' +
                    '</td>' +
                    '<td data-label="Subscribed events">' +
                        '<div class="nv-dwh-events">' +
                            events.map((ev) => '<span class="nv-dwh-evt">' + esc(ev) + '</span>').join('') +
                        '</div>' +
                    '</td>' +
                    '<td data-label="Success rate">' +
                        '<div class="nv-dwh-rate">' +
                            '<div class="nv-dwh-rate__top ' + rateCls + '"><span>' + rate.toFixed(1) + '%</span></div>' +
                            '<div class="nv-dwh-rate__bar"><span class="nv-dwh-rate__fill ' + rateCls + '" style="width:' + rate + '%"></span></div>' +
                        '</div>' +
                    '</td>' +
                    '<td data-label="Last delivery"><span class="nv-dwh-time">' + esc(last) + '</span></td>' +
                    '<td data-label="Status"><span class="nv-pill ' + (isActive ? 'is-good' : 'is-warn') + '">' + esc(status) + '</span></td>' +
                    '<td data-label="Actions" class="is-right">' +
                        '<div class="nv-dwh-actions">' +
                            '<button type="button" class="nv-dwh-btn" data-ep-action="ping" data-ep-id="' + esc(id) + '">Send test ping</button>' +
                            '<button type="button" class="nv-dwh-btn" data-ep-action="secret" data-ep-id="' + esc(id) + '">Secret</button>' +
                            '<button type="button" class="nv-dwh-btn" data-ep-action="toggle" data-ep-id="' + esc(id) + '">' + (isActive ? 'Pause' : 'Resume') + '</button>' +
                            '<button type="button" class="nv-dwh-btn nv-dwh-btn--danger" data-ep-action="delete" data-ep-id="' + esc(id) + '">Delete</button>' +
                        '</div>' +
                    '</td>' +
                '</tr>'
            );
        }).join('');
    }

    function syncEventFilterOptions() {
        if (!dom.delEvent) return;
        const current = dom.delEvent.value || 'all';
        const seen = new Set(state.allEvents);
        seen.add('webhook.test');
        state.deliveries.forEach((dl) => {
            if (dl.event) seen.add(String(dl.event));
        });
        const sorted = Array.from(seen);
        dom.delEvent.innerHTML = '<option value="all">All events</option>' +
            sorted.map((ev) => '<option value="' + esc(ev) + '">' + esc(ev) + '</option>').join('');
        dom.delEvent.value = seen.has(current) ? current : 'all';
    }

    function getFilteredDeliveries() {
        const q = state.filters.query.trim().toLowerCase();
        const ev = state.filters.event;
        const st = state.filters.status;

        return state.deliveries.filter((dl) => {
            if (ev !== 'all' && String(dl.event) !== ev) return false;
            if (st !== 'all' && String(dl.status).toLowerCase() !== st.toLowerCase()) return false;
            if (q) {
                const ep = findEndpoint(dl.whk_id);
                const hay = [
                    dl.id,
                    dl.whk_id,
                    dl.event,
                    dl.http,
                    dl.status,
                    dl.date,
                    ep ? ep.url : '',
                    typeof dl.response === 'string' ? dl.response : '',
                ].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function renderDeliveries() {
        if (!dom.delTbody) return;
        const filtered = getFilteredDeliveries();
        const total = state.deliveries.length;

        if (dom.delSummary) {
            dom.delSummary.textContent = 'Showing ' + filtered.length + ' of ' + total + ' deliveries';
        }
        if (dom.delEmpty) dom.delEmpty.hidden = filtered.length > 0;
        const tableWrap = dom.delTbody.closest('.nv-dwh-table-wrap');
        if (tableWrap) tableWrap.hidden = filtered.length === 0;

        dom.delTbody.innerHTML = filtered.map((dl) => {
            const id = String(dl.id || '');
            const whkId = String(dl.whk_id || '');
            const ev = String(dl.event || '');
            const http = Number(dl.http) || 0;
            const attempt = Number(dl.attempt) || 1;
            const dur = Number(dl.duration) || 0;
            const date = String(dl.date || '');
            const status = String(dl.status || 'Failed');
            const isOk = status.toLowerCase() === 'delivered';
            const httpCls = httpToneClass(http);
            const latCls = dur >= 1000 ? 'is-bad' : (dur >= 500 ? 'is-slow' : '');

            return (
                '<tr class="nv-dwh-row-click" data-del-id="' + esc(id) + '" tabindex="0" role="button" aria-label="Inspect delivery ' + esc(id) + '">' +
                    '<td>' +
                        '<span class="nv-dwh-del-id">' + esc(id) + '</span>' +
                        '<span class="nv-dwh-evt">' + esc(ev) + '</span>' +
                    '</td>' +
                    '<td data-label="Endpoint"><span class="nv-dwh-mono">' + esc(whkId) + '</span></td>' +
                    '<td data-label="HTTP"><span class="nv-dwh-http ' + httpCls + '">' + esc(http) + '</span></td>' +
                    '<td data-label="Attempt"><span class="nv-dwh-mono">#' + esc(attempt) + '</span></td>' +
                    '<td data-label="Latency"><span class="nv-dwh-mono nv-dwh-lat ' + latCls + '">' + esc(dur) + ' ms</span></td>' +
                    '<td data-label="Sent"><span class="nv-dwh-time">' + esc(date) + '</span></td>' +
                    '<td data-label="Status"><span class="nv-pill ' + (isOk ? 'is-good' : 'is-bad') + '">' + esc(status) + '</span></td>' +
                    '<td data-label="Action" class="is-right">' +
                        '<button type="button" class="nv-dwh-btn" data-del-inspect="' + esc(id) + '">Inspect</button>' +
                    '</td>' +
                '</tr>'
            );
        }).join('');
    }

    /* Modal Management */
    function openModal(el) {
        if (!el) return;
        el.classList.add('is-open');
        el.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const focusTarget = el.querySelector('input, button, select, textarea');
        if (focusTarget) {
            setTimeout(() => focusTarget.focus(), 20);
        }
    }

    function closeModal(el) {
        if (!el) return;
        el.classList.remove('is-open');
        el.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.nv-dwh-modal.is-open')) {
            document.body.style.overflow = '';
        }
    }

    function buildVerificationSnippet(lang, secretValue) {
        const displaySecret = secretValue || 'whsec_your_endpoint_secret';
        if (lang === 'php') {
            return (
                '<' + '?php\n' +
                '$secret = getenv(\'NESVRA_WEBHOOK_SECRET\') ?: \'' + displaySecret + '\';\n' +
                '$timestamp = $_SERVER[\'HTTP_X_NESVRA_TIMESTAMP\'] ?? \'\';\n' +
                '$signature = $_SERVER[\'HTTP_X_NESVRA_SIGNATURE\'] ?? \'\';\n' +
                '$rawBody = file_get_contents(\'php://input\');\n\n' +
                '$expected = hash_hmac(\'sha256\', $timestamp . \'.\' . $rawBody, $secret);\n' +
                'if (!hash_equals($expected, $signature)) {\n' +
                '    http_response_code(401);\n' +
                '    exit(\'Invalid signature\');\n' +
                '}\n\n' +
                'http_response_code(200);\n' +
                'echo json_encode([\'received\' => true]);'
            );
        }
        return (
            'import crypto from \'node:crypto\';\n\n' +
            'export function verifyNesvraWebhook(rawBody, timestamp, signatureHeader) {\n' +
            '  const secret = process.env.NESVRA_WEBHOOK_SECRET || \'' + displaySecret + '\';\n' +
            '  const payload = `${timestamp}.${rawBody}`;\n' +
            '  const expected = crypto\n' +
            '    .createHmac(\'sha256\', secret)\n' +
            '    .update(payload, \'utf8\')\n' +
            '    .digest(\'hex\');\n\n' +
            '  const a = Buffer.from(expected, \'utf8\');\n' +
            '  const b = Buffer.from(String(signatureHeader || \'\'), \'utf8\');\n' +
            '  return a.length === b.length && crypto.timingSafeEqual(a, b);\n' +
            '}'
        );
    }

    function syncSecretModal() {
        const ep = findEndpoint(state.secretModal.epId);
        if (!ep) return;
        const shownSecret = state.secretModal.revealed ? ep.secret_full : ep.secret_mask;

        if (dom.secTitle) dom.secTitle.textContent = state.secretModal.oneTime ? 'Endpoint signing secret' : 'Signing secret';
        if (dom.secSub) dom.secSub.textContent = ep.id + ' · ' + ep.url;
        if (dom.secOneTime) dom.secOneTime.hidden = !state.secretModal.oneTime;
        if (dom.secVal) dom.secVal.textContent = shownSecret;
        if (dom.secToggle) dom.secToggle.textContent = state.secretModal.revealed ? 'Hide' : 'Reveal';

        dom.langBtns.forEach((btn) => {
            btn.setAttribute('aria-pressed', btn.dataset.dwhLang === state.secretModal.lang ? 'true' : 'false');
        });
        if (dom.secCode) {
            const snippetSecret = state.secretModal.revealed ? ep.secret_full : ep.secret_mask;
            dom.secCode.textContent = buildVerificationSnippet(state.secretModal.lang, snippetSecret);
        }
    }

    function openSecretModal(epId, opts) {
        const ep = findEndpoint(epId);
        if (!ep) return;
        state.secretModal.epId = ep.id;
        state.secretModal.oneTime = Boolean(opts && opts.oneTime);
        state.secretModal.revealed = Boolean(opts && opts.oneTime);
        if (opts && opts.message && dom.secOneTimeMsg) {
            dom.secOneTimeMsg.textContent = opts.message;
        } else if (dom.secOneTimeMsg) {
            dom.secOneTimeMsg.textContent = 'Copy and store this signing secret in your server environment now. Never commit secrets to source control.';
        }
        syncSecretModal();
        openModal(dom.secModal);
    }

    function syncInspectModal() {
        const dl = findDelivery(state.inspModal.delId);
        if (!dl) return;
        const ep = findEndpoint(dl.whk_id);
        const isOk = String(dl.status).toLowerCase() === 'delivered';
        const httpCls = httpToneClass(dl.http);

        if (dom.inspSub) dom.inspSub.textContent = 'Sent ' + dl.date + ' to ' + dl.whk_id;
        if (dom.inspId) dom.inspId.textContent = dl.id;
        if (dom.inspEvent) dom.inspEvent.textContent = dl.event;
        if (dom.inspStatus) {
            dom.inspStatus.textContent = dl.status;
            dom.inspStatus.className = 'nv-pill ' + (isOk ? 'is-good' : 'is-bad');
        }
        if (dom.inspHttp) {
            dom.inspHttp.textContent = String(dl.http);
            dom.inspHttp.className = 'nv-dwh-http ' + httpCls;
        }
        if (dom.inspAttempt) dom.inspAttempt.textContent = '#' + dl.attempt;
        if (dom.inspLatency) dom.inspLatency.textContent = dl.duration + ' ms';
        if (dom.inspUrl) dom.inspUrl.textContent = ep ? ep.url : (dl.whk_id + ' (endpoint removed)');
        if (dom.inspPayload) dom.inspPayload.textContent = formatJson(dl.payload);
        if (dom.inspResponse) dom.inspResponse.textContent = formatJson(dl.response);
        if (dom.inspDate) dom.inspDate.textContent = dl.date;
        if (dom.inspRetry) {
            dom.inspRetry.hidden = isOk;
            dom.inspRetry.disabled = false;
            dom.inspRetry.textContent = 'Retry delivery';
        }
    }

    function openInspectModal(delId) {
        const dl = findDelivery(delId);
        if (!dl) return;
        state.inspModal.delId = dl.id;
        syncInspectModal();
        openModal(dom.inspModal);
    }

    function openNewEndpointModal() {
        if (dom.newForm) dom.newForm.reset();
        if (dom.newUrlErr) {
            dom.newUrlErr.hidden = true;
            dom.newUrlErr.textContent = '';
        }
        if (dom.newEvErr) {
            dom.newEvErr.hidden = true;
            dom.newEvErr.textContent = '';
        }
        if (dom.newSelectAll) dom.newSelectAll.textContent = 'Select all';
        if (dom.newSubmit) {
            dom.newSubmit.disabled = false;
            dom.newSubmit.textContent = 'Create endpoint';
        }
        openModal(dom.newModal);
    }

    function openDeleteModal(epId) {
        const ep = findEndpoint(epId);
        if (!ep) return;
        state.delModal.epId = ep.id;
        if (dom.delIdLbl) dom.delIdLbl.textContent = ep.id;
        if (dom.delUrlLbl) dom.delUrlLbl.textContent = ep.url;
        if (dom.delConfirm) dom.delConfirm.disabled = false;
        openModal(dom.delModal);
    }

    function validateHttpsUrl(raw) {
        const trimmed = String(raw || '').trim();
        if (!trimmed) {
            return { ok: false, error: 'Enter a webhook endpoint URL.' };
        }
        if (!/^https:\/\//i.test(trimmed)) {
            return { ok: false, error: 'Endpoint URL must start with https:// (TLS required).' };
        }
        try {
            const parsed = new URL(trimmed);
            if (parsed.protocol !== 'https:' || !parsed.hostname || parsed.hostname.indexOf('.') === -1) {
                return { ok: false, error: 'Enter a valid public HTTPS domain (e.g. https://hooks.example.com/nesvra).' };
            }
            return { ok: true, url: parsed.toString() };
        } catch (e) {
            return { ok: false, error: 'Enter a valid HTTPS URL.' };
        }
    }

    /* Actions */
    function handlePing(epId, btn) {
        const ep = findEndpoint(epId);
        if (!ep) return;
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Sending...';
        }
        const pingId = nextId(state.deliveries, 'EVT', 7808);
        const latency = 84 + Math.floor(Math.random() * 96);
        const nowLabel = formatNowLabel();
        const payload = {
            event: 'webhook.test',
            id: pingId,
            created_at: new Date().toISOString(),
            data: {
                endpoint_id: ep.id,
                message: 'NESVRA test ping event',
            },
        };

        apiDispatch('webhooks.ping', { id: ep.id, url: ep.url, event: 'webhook.test' })
            .then(() => {
                state.deliveries.unshift({
                    id: pingId,
                    whk_id: ep.id,
                    date: nowLabel,
                    event: 'webhook.test',
                    http: 200,
                    attempt: 1,
                    duration: latency,
                    status: 'Delivered',
                    payload,
                    response: '{"received":true,"ping":"ok"}',
                });
                ep.last_delivery = 'Just now';
                ep.success_rate = Math.min(100, Number((Number(ep.success_rate) + (Number(ep.success_rate) < 100 ? 0.1 : 0)).toFixed(1)));
                syncEventFilterOptions();
                renderEndpoints();
                renderDeliveries();
                renderKpisAndBadges();
                toast('Test ping delivered to ' + ep.id + ' (HTTP 200 OK).');
            })
            .catch((err) => {
                toast((err && err.message) || 'Failed to send test ping.', 'bad');
            })
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Send test ping';
                }
            });
    }

    function handleToggle(epId, btn) {
        const ep = findEndpoint(epId);
        if (!ep) return;
        const isActive = String(ep.status).toLowerCase() === 'active';
        const nextStatus = isActive ? 'Paused' : 'Active';
        if (btn) btn.disabled = true;

        apiDispatch('webhooks.toggle', { id: ep.id, status: nextStatus })
            .then(() => {
                ep.status = nextStatus;
                renderEndpoints();
                renderKpisAndBadges();
                toast('Endpoint ' + ep.id + ' is now ' + nextStatus.toLowerCase() + '.');
            })
            .catch((err) => {
                toast((err && err.message) || 'Unable to update endpoint status.', 'bad');
            })
            .finally(() => {
                if (btn) btn.disabled = false;
            });
    }

    function handleDeleteConfirm() {
        const epId = state.delModal.epId;
        const ep = findEndpoint(epId);
        if (!ep) return;
        if (dom.delConfirm) dom.delConfirm.disabled = true;

        apiDispatch('webhooks.delete', { id: ep.id })
            .then(() => {
                state.endpoints = state.endpoints.filter((item) => item.id !== ep.id);
                renderEndpoints();
                renderKpisAndBadges();
                closeModal(dom.delModal);
                toast('Endpoint ' + ep.id + ' deleted.');
            })
            .catch((err) => {
                toast((err && err.message) || 'Unable to delete endpoint.', 'bad');
            })
            .finally(() => {
                if (dom.delConfirm) dom.delConfirm.disabled = false;
            });
    }

    function handleRotateSecret() {
        const ep = findEndpoint(state.secretModal.epId);
        if (!ep) return;
        if (dom.secRotate) {
            dom.secRotate.disabled = true;
            dom.secRotate.textContent = 'Rotating...';
        }
        const next = generateSecret();

        apiDispatch('webhooks.rotate_secret', { id: ep.id })
            .then(() => {
                ep.secret_full = next.full;
                ep.secret_mask = next.mask;
                state.secretModal.revealed = true;
                state.secretModal.oneTime = true;
                if (dom.secOneTimeMsg) {
                    dom.secOneTimeMsg.textContent = 'Secret rotated. Update your server environment with the new signing secret shown below.';
                }
                syncSecretModal();
                toast('Signing secret rotated for ' + ep.id + '.');
            })
            .catch((err) => {
                toast((err && err.message) || 'Unable to rotate signing secret.', 'bad');
            })
            .finally(() => {
                if (dom.secRotate) {
                    dom.secRotate.disabled = false;
                    dom.secRotate.textContent = 'Rotate secret';
                }
            });
    }

    function handleRetryDelivery() {
        const dl = findDelivery(state.inspModal.delId);
        if (!dl || String(dl.status).toLowerCase() === 'delivered') return;
        if (dom.inspRetry) {
            dom.inspRetry.disabled = true;
            dom.inspRetry.textContent = 'Retrying...';
        }

        apiDispatch('webhooks.retry_delivery', { id: dl.id, whk_id: dl.whk_id, event: dl.event })
            .then(() => {
                dl.status = 'Delivered';
                dl.http = 200;
                dl.attempt = (Number(dl.attempt) || 1) + 1;
                dl.duration = 96 + Math.floor(Math.random() * 88);
                dl.date = formatNowLabel();
                dl.response = '{"received":true,"retried":true}';

                const ep = findEndpoint(dl.whk_id);
                if (ep) {
                    ep.last_delivery = 'Just now';
                    ep.success_rate = Math.min(100, Number((Number(ep.success_rate) + 0.6).toFixed(1)));
                }

                renderEndpoints();
                renderDeliveries();
                renderKpisAndBadges();
                syncInspectModal();
                toast('Delivery ' + dl.id + ' succeeded on retry (HTTP 200).');
            })
            .catch((err) => {
                toast((err && err.message) || 'Retry failed. Please try again.', 'bad');
                if (dom.inspRetry) {
                    dom.inspRetry.disabled = false;
                    dom.inspRetry.textContent = 'Retry delivery';
                }
            });
    }

    /* Event Listeners */
    dom.tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            switchTab(btn.dataset.dwhTab, true);
        });
    });

    window.addEventListener('resize', placeTabLine);

    if (dom.openNewBtn) dom.openNewBtn.addEventListener('click', openNewEndpointModal);
    if (dom.openNewEmptyBtn) dom.openNewEmptyBtn.addEventListener('click', openNewEndpointModal);

    if (dom.newSelectAll) {
        dom.newSelectAll.addEventListener('click', () => {
            if (!dom.newForm) return;
            const cbs = Array.from(dom.newForm.querySelectorAll('input[name="events[]"]'));
            const allChecked = cbs.every((cb) => cb.checked);
            cbs.forEach((cb) => { cb.checked = !allChecked; });
            dom.newSelectAll.textContent = allChecked ? 'Select all' : 'Clear all';
            if (dom.newEvErr) dom.newEvErr.hidden = true;
        });
    }

    if (dom.newForm) {
        dom.newForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const urlCheck = validateHttpsUrl(dom.newUrl ? dom.newUrl.value : '');
            const selectedEvents = Array.from(dom.newForm.querySelectorAll('input[name="events[]"]:checked'))
                .map((cb) => String(cb.value));

            let hasErr = false;
            if (!urlCheck.ok) {
                if (dom.newUrlErr) {
                    dom.newUrlErr.textContent = urlCheck.error;
                    dom.newUrlErr.hidden = false;
                }
                hasErr = true;
            } else if (dom.newUrlErr) {
                dom.newUrlErr.hidden = true;
            }

            if (selectedEvents.length === 0) {
                if (dom.newEvErr) {
                    dom.newEvErr.textContent = 'Select at least one event subscription.';
                    dom.newEvErr.hidden = false;
                }
                hasErr = true;
            } else if (dom.newEvErr) {
                dom.newEvErr.hidden = true;
            }

            if (hasErr) return;

            if (dom.newSubmit) {
                dom.newSubmit.disabled = true;
                dom.newSubmit.textContent = 'Creating...';
            }

            const newId = nextId(state.endpoints, 'WHK', 403);
            const secret = generateSecret();

            apiDispatch('webhooks.create', { url: urlCheck.url, events: selectedEvents })
                .then(() => {
                    state.endpoints.unshift({
                        id: newId,
                        url: urlCheck.url,
                        events: selectedEvents,
                        secret_mask: secret.mask,
                        secret_full: secret.full,
                        status: 'Active',
                        success_rate: 100.0,
                        last_delivery: 'No deliveries yet',
                    });
                    renderEndpoints();
                    renderKpisAndBadges();
                    closeModal(dom.newModal);
                    toast('Webhook endpoint ' + newId + ' created.');
                    openSecretModal(newId, {
                        oneTime: true,
                        message: 'Copy this signing secret now. Store it securely in your server environment to verify incoming webhook signatures.',
                    });
                })
                .catch((err) => {
                    if (dom.newUrlErr) {
                        dom.newUrlErr.textContent = (err && err.message) || 'Could not create endpoint.';
                        dom.newUrlErr.hidden = false;
                    }
                })
                .finally(() => {
                    if (dom.newSubmit) {
                        dom.newSubmit.disabled = false;
                        dom.newSubmit.textContent = 'Create endpoint';
                    }
                });
        });
    }

    if (dom.epTbody) {
        dom.epTbody.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-ep-action]');
            if (!btn) return;
            const action = btn.dataset.epAction;
            const epId = btn.dataset.epId;
            if (action === 'ping') handlePing(epId, btn);
            else if (action === 'secret') openSecretModal(epId, { oneTime: false });
            else if (action === 'toggle') handleToggle(epId, btn);
            else if (action === 'delete') openDeleteModal(epId);
        });
    }

    if (dom.delTbody) {
        dom.delTbody.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-del-inspect]');
            if (btn) {
                openInspectModal(btn.dataset.delInspect);
                return;
            }
            const row = e.target.closest('tr[data-del-id]');
            if (row) openInspectModal(row.dataset.delId);
        });
        dom.delTbody.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const row = e.target.closest('tr[data-del-id]');
            if (!row) return;
            e.preventDefault();
            openInspectModal(row.dataset.delId);
        });
    }

    if (dom.delSearch) {
        dom.delSearch.addEventListener('input', () => {
            state.filters.query = dom.delSearch.value || '';
            renderDeliveries();
        });
    }
    if (dom.delEvent) {
        dom.delEvent.addEventListener('change', () => {
            state.filters.event = dom.delEvent.value || 'all';
            renderDeliveries();
        });
    }
    dom.statusBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.filters.status = btn.dataset.dwhStatus || 'all';
            dom.statusBtns.forEach((b) => {
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            renderDeliveries();
        });
    });
    if (dom.delClear) {
        dom.delClear.addEventListener('click', () => {
            state.filters.query = '';
            state.filters.event = 'all';
            state.filters.status = 'all';
            if (dom.delSearch) dom.delSearch.value = '';
            if (dom.delEvent) dom.delEvent.value = 'all';
            dom.statusBtns.forEach((b) => {
                b.setAttribute('aria-pressed', b.dataset.dwhStatus === 'all' ? 'true' : 'false');
            });
            renderDeliveries();
        });
    }

    if (dom.secToggle) {
        dom.secToggle.addEventListener('click', () => {
            state.secretModal.revealed = !state.secretModal.revealed;
            syncSecretModal();
        });
    }
    if (dom.secCopy) {
        dom.secCopy.addEventListener('click', () => {
            const ep = findEndpoint(state.secretModal.epId);
            if (!ep) return;
            copyText(ep.secret_full, 'Signing secret copied.');
        });
    }
    if (dom.secCopyCode) {
        dom.secCopyCode.addEventListener('click', () => {
            if (!dom.secCode) return;
            copyText(dom.secCode.textContent || '', 'Verification snippet copied.');
        });
    }
    dom.langBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.secretModal.lang = btn.dataset.dwhLang === 'php' ? 'php' : 'node';
            syncSecretModal();
        });
    });
    if (dom.secRotate) dom.secRotate.addEventListener('click', handleRotateSecret);

    if (dom.inspCopyJson) {
        dom.inspCopyJson.addEventListener('click', () => {
            const dl = findDelivery(state.inspModal.delId);
            if (!dl) return;
            copyText(formatJson(dl.payload), 'Payload JSON copied.');
        });
    }
    if (dom.inspRetry) dom.inspRetry.addEventListener('click', handleRetryDelivery);
    if (dom.delConfirm) dom.delConfirm.addEventListener('click', handleDeleteConfirm);

    /* Close handlers for all modals (close btn, backdrop click, Escape) */
    document.querySelectorAll('[data-dwh-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.dwhClose;
            if (targetId) closeModal(document.getElementById(targetId));
        });
    });

    [dom.newModal, dom.secModal, dom.inspModal, dom.delModal].forEach((modal) => {
        if (!modal) return;
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const openModals = Array.from(document.querySelectorAll('.nv-dwh-modal.is-open'));
        if (openModals.length > 0) {
            closeModal(openModals[openModals.length - 1]);
        }
    });

    /* Initial sync */
    syncEventFilterOptions();
    renderKpisAndBadges();
    renderEndpoints();
    renderDeliveries();
    switchTab(state.activeTab, false);
})();
</script>
