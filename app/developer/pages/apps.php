<?php

declare(strict_types=1);
/**
 * Developer Apps, API Keys, IP Allowlist & Production Access (app/developer/pages/apps.php)
 * Tostra design system with light/dark CSS tokens. Scoped under .nv-dapp-*.
 * Wired to window.nvDevApi.dispatch() using registered developer routes.
 */

$dappE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dappReqSlug = isset($requestedSlug) ? strtolower(trim((string) $requestedSlug)) : '';
$dappDefaultTab = match ($dappReqSlug) {
    'sandbox', 'keys' => 'keys',
    'production'      => 'production',
    default           => 'apps',
};

$dappAllowedTabs = ['apps', 'keys', 'production'];
$dappQueryTab = isset($_GET['tab']) ? strtolower(trim((string) $_GET['tab'])) : '';
$dappActiveTab = in_array($dappQueryTab, $dappAllowedTabs, true) ? $dappQueryTab : $dappDefaultTab;

$dappProfile   = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dappApps      = is_array($nvDevApps ?? null) ? array_values($nvDevApps) : [];
$dappKeys      = is_array($nvDevApiKeys ?? null) ? array_values($nvDevApiKeys) : [];
$dappAllowlist = is_array($nvDevIpAllowlist ?? null) ? array_values($nvDevIpAllowlist) : [];
$dappChecklist = is_array($nvDevChecklist ?? null) ? array_values($nvDevChecklist) : [];

$dappOrg        = (string) ($dappProfile['org'] ?? 'Developer org');
$dappPlan       = (string) ($dappProfile['plan'] ?? 'Growth API');
$dappProdStatus = (string) ($dappProfile['prod_status'] ?? 'Not requested');
$dappDefaultRpm = (int) ($dappProfile['rate_limit_rpm'] ?? 600);

$dappAllScopes = [
    'catalogue.read' => 'Browse products, pricing, and regional availability',
    'orders.write'   => 'Create and manage digital gift card and bill orders',
    'recharge.write' => 'Execute airtime and mobile data top-up requests',
    'esim.read'      => 'List eSIM bundles and inspect activation details',
    'webhooks.read'  => 'Read webhook subscriptions and delivery history',
    'payouts.read'   => 'Inspect settlement batches and payout records',
];

$dappActiveAppsCount = count($dappApps);
$dappActiveKeysCount = count(array_filter(
    $dappKeys,
    static fn(array $k): bool => strcasecmp((string) ($k['status'] ?? ''), 'Revoked') !== 0
));

$dappReqTotal = count(array_filter($dappChecklist, static fn(array $c): bool => !empty($c['required'])));
$dappReqDone  = count(array_filter($dappChecklist, static fn(array $c): bool => !empty($c['required']) && !empty($c['done'])));
$dappAllTotal = count($dappChecklist);
$dappAllDone  = count(array_filter($dappChecklist, static fn(array $c): bool => !empty($c['done'])));
$dappReqPct   = $dappReqTotal > 0 ? (int) round(($dappReqDone / $dappReqTotal) * 100) : 0;
$dappIsReady  = ($dappReqTotal > 0 && $dappReqDone >= $dappReqTotal);

$dappJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dappStateJson = json_encode([
    'activeTab'  => $dappActiveTab,
    'org'        => $dappOrg,
    'plan'       => $dappPlan,
    'prodStatus' => $dappProdStatus,
    'defaultRpm' => $dappDefaultRpm,
    'scopes'     => array_keys($dappAllScopes),
    'apps'       => $dappApps,
    'keys'       => $dappKeys,
    'allowlist'  => $dappAllowlist,
    'checklist'  => $dappChecklist,
], $dappJsonFlags) ?: '{}';
?>

<style>
.nv-dapp {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dapp .nv-tabs {
    margin-bottom: 2px;
}

.nv-dapp-panel[hidden] {
    display: none !important;
}

.nv-dapp-panel {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Header buttons and toolbars */
.nv-dapp-head-copy h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dapp-head-copy p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dapp-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 16px;
    border: 0;
    border-radius: 999px;
    background: var(--nv-accent);
    color: var(--nv-accent-ink);
    font: 600 13px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.16s ease, transform 0.12s ease;
}

.nv-dapp-btn-primary:hover {
    background: var(--nv-accent-hi);
}

.nv-dapp-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.nv-dapp-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 32px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 600 12px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.nv-dapp-btn-ghost:hover:not(:disabled) {
    background: var(--nv-card-2);
    border-color: var(--nv-muted);
}

.nv-dapp-btn-ghost:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.nv-dapp-btn-danger {
    border-color: rgba(220, 38, 38, 0.28);
    color: var(--nv-bad);
}

.nv-dapp-btn-danger:hover:not(:disabled) {
    background: var(--nv-bad-soft);
    border-color: var(--nv-bad);
    color: var(--nv-bad);
}

.nv-dapp-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 13px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font: 600 12.5px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.nv-dapp-filter-btn:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-dapp-filter-btn.is-active {
    background: var(--nv-ink);
    border-color: var(--nv-ink);
    color: var(--nv-card);
}

.nv-dapp-filter-count {
    font-family: var(--nv-mono);
    font-size: 11px;
    opacity: 0.78;
}

/* Table cell helpers */
.nv-dapp-cell-main {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}

.nv-dapp-cell-main strong {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.25;
}

.nv-dapp-cell-main small {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-muted);
    line-height: 1.25;
}

.nv-dapp-cell-main small.is-plain {
    font-family: var(--nv-font);
}

.nv-dapp-env-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 999px;
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
}

.nv-dapp-env-pill.is-sandbox {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}

.nv-dapp-env-pill.is-live {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dapp-scopes {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    max-width: 280px;
}

.nv-dapp-scope-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 7px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 500;
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-dapp-mono {
    font-family: var(--nv-mono);
    font-size: 12px;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dapp-prefix {
    display: inline-flex;
    align-items: center;
    padding: 4px 9px;
    border-radius: 8px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-ink);
    white-space: nowrap;
}

.nv-dapp-muted {
    font-size: 12.5px;
    color: var(--nv-muted);
    white-space: nowrap;
}

.nv-dapp-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.nv-dapp-empty-row td {
    padding: 34px 20px !important;
    text-align: center !important;
    color: var(--nv-muted);
    font-size: 13px;
    white-space: normal !important;
}

/* Security Info Notice */
.nv-dapp-notice {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px 18px;
    border-radius: 16px;
    background: var(--nv-info-soft);
    border: 1px solid rgba(11, 87, 208, 0.18);
    color: var(--nv-ink);
}

html[data-theme="dark"] .nv-dapp-notice {
    border-color: rgba(143, 188, 242, 0.24);
}

.nv-dapp-notice__ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex: none;
    background: var(--nv-card);
    color: var(--nv-info);
    border: 1px solid var(--nv-line);
}

.nv-dapp-notice__copy b {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
    margin-bottom: 2px;
}

.nv-dapp-notice__copy p {
    margin: 0;
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.45;
}

/* IP Allowlist Form */
.nv-dapp-ip-form {
    padding: 14px 22px 16px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card-2);
}

.nv-dapp-ip-grid {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) minmax(180px, 1.2fr) auto;
    gap: 10px;
    align-items: end;
}

.nv-dapp-error {
    margin: 8px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}

.nv-dapp-error[hidden] {
    display: none !important;
}

/* Form controls */
.nv-dapp-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nv-dapp-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    line-height: 1.3;
}

.nv-dapp-input,
.nv-dapp-select,
.nv-dapp-textarea {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 13.5px/1.3 var(--nv-font);
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.nv-dapp-input.is-mono {
    font-family: var(--nv-mono);
    font-size: 13px;
}

.nv-dapp-textarea {
    height: auto;
    min-height: 104px;
    padding: 10px 12px;
    resize: vertical;
}

.nv-dapp-input:focus,
.nv-dapp-select:focus,
.nv-dapp-textarea:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dapp-input[readonly] {
    background: var(--nv-card-2);
    color: var(--nv-muted);
    cursor: default;
}

.nv-dapp-form-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 16px;
}

.nv-dapp-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.nv-dapp-hint {
    margin: 0;
    font-size: 11.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

/* Scope Checkbox Grid */
.nv-dapp-scope-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.nv-dapp-scope-opt {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 10px 11px;
    border-radius: 11px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}

.nv-dapp-scope-opt:hover {
    border-color: var(--nv-line-2);
}

.nv-dapp-scope-opt input {
    margin: 2px 0 0;
    accent-color: var(--nv-accent);
    flex: none;
    cursor: pointer;
}

.nv-dapp-scope-opt b {
    display: block;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.3;
}

.nv-dapp-scope-opt small {
    display: block;
    margin-top: 2px;
    font-size: 11px;
    color: var(--nv-muted);
    line-height: 1.3;
}

/* One-time secret reveal box */
.nv-dapp-warn-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 13px;
    border-radius: 12px;
    background: var(--nv-warn-soft);
    border: 1px solid rgba(245, 158, 11, 0.3);
    font-size: 12.5px;
    color: var(--nv-ink);
    line-height: 1.45;
}

.nv-dapp-warn-box svg {
    flex: none;
    margin-top: 1px;
    color: var(--nv-warn);
}

.nv-dapp-grace-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-info-soft);
    border: 1px solid rgba(11, 87, 208, 0.2);
    font-size: 12.5px;
    color: var(--nv-ink);
    line-height: 1.45;
}

.nv-dapp-grace-box[hidden] {
    display: none !important;
}

.nv-dapp-secret-box {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 12px 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line-2);
}

.nv-dapp-secret-box code {
    flex: 1;
    min-width: 0;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
    user-select: all;
}

.nv-dapp-meta-kv {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    padding: 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dapp-meta-kv div span {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-bottom: 2px;
}

.nv-dapp-meta-kv div strong {
    display: block;
    font-size: 12.5px;
    color: var(--nv-ink);
    word-break: break-word;
}

/* Production Access Panel */
.nv-dapp-ready-banner {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 20px 22px;
    border-radius: var(--nv-radius);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}

.nv-dapp-ready-banner__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}

.nv-dapp-ready-banner__copy h3 {
    margin: 6px 0 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dapp-ready-banner__copy p {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dapp-meter {
    height: 8px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}

.nv-dapp-meter i {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: var(--nv-accent);
    transition: width 0.3s var(--nv-ease), background-color 0.25s ease;
}

.nv-dapp-meter.is-ready i {
    background: var(--nv-good);
}

.nv-dapp-prod-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.3fr);
    gap: 18px;
    align-items: start;
}

.nv-dapp-prod-card {
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dapp-prod-status-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dapp-prod-status-head h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dapp-timeline {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.nv-dapp-timeline li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dapp-timeline li i {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card-2);
    flex: none;
    margin-top: 1px;
    display: grid;
    place-items: center;
    font-style: normal;
}

.nv-dapp-timeline li.is-active i {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
}

.nv-dapp-timeline li.is-done i {
    border-color: var(--nv-good);
    background: var(--nv-good-soft);
}

.nv-dapp-timeline li b {
    display: block;
    color: var(--nv-ink);
    font-weight: 600;
    font-size: 13px;
}

.nv-dapp-compliance {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px;
    border-radius: 11px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    cursor: pointer;
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.45;
}

.nv-dapp-compliance input {
    margin-top: 3px;
    accent-color: var(--nv-accent);
    flex: none;
    cursor: pointer;
}

.nv-dapp-submitted-summary {
    padding: 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 12.5px;
}

.nv-dapp-submitted-summary[hidden] {
    display: none !important;
}

.nv-dapp-submitted-summary div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
}

.nv-dapp-submitted-summary span {
    color: var(--nv-muted);
}

.nv-dapp-submitted-summary strong {
    color: var(--nv-ink);
    text-align: right;
    word-break: break-word;
}

.nv-dapp-modal-dialog {
    max-width: 560px;
}

.nv-dapp-modal-sub {
    margin: 6px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dapp-modal-foot {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--nv-line);
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

@media (max-width: 960px) {
    .nv-dapp-prod-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 760px) {
    .nv-dapp-ip-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .nv-dapp-form-row,
    .nv-dapp-scope-grid,
    .nv-dapp-meta-kv {
        grid-template-columns: minmax(0, 1fr);
    }

    .nv-dapp-ip-form {
        padding: 14px 16px;
    }

    .nv-dapp-ready-banner {
        padding: 16px;
    }

    .nv-dapp-prod-card {
        padding: 18px;
    }
}
</style>

<div class="nv-dapp" id="nv-dapp-root">
    <!-- Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Apps and credentials sections" id="nv-dapp-tabs">
        <button
            type="button"
            role="tab"
            id="nv-dapp-tab-apps"
            aria-controls="nv-dapp-panel-apps"
            aria-selected="<?= $dappActiveTab === 'apps' ? 'true' : 'false' ?>"
            data-dapp-tab="apps"
        >
            Applications
            <span class="nv-tabs__badge" id="nv-dapp-badge-apps"><?= $dappActiveAppsCount ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dapp-tab-keys"
            aria-controls="nv-dapp-panel-keys"
            aria-selected="<?= $dappActiveTab === 'keys' ? 'true' : 'false' ?>"
            data-dapp-tab="keys"
        >
            API keys &amp; IP allowlist
            <span class="nv-tabs__badge" id="nv-dapp-badge-keys"><?= $dappActiveKeysCount ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dapp-tab-production"
            aria-controls="nv-dapp-panel-production"
            aria-selected="<?= $dappActiveTab === 'production' ? 'true' : 'false' ?>"
            data-dapp-tab="production"
        >
            Production access
            <span class="nv-tabs__badge" id="nv-dapp-badge-prod"><?= $dappReqDone ?>/<?= $dappReqTotal ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- TAB 1: APPLICATIONS -->
    <section
        class="nv-dapp-panel"
        role="tabpanel"
        id="nv-dapp-panel-apps"
        aria-labelledby="nv-dapp-tab-apps"
        <?= $dappActiveTab !== 'apps' ? 'hidden' : '' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dapp-head-copy">
                    <h3>Applications</h3>
                    <p>Manage registered OAuth and API applications, scopes, and per-minute rate limits.</p>
                </div>
                <div class="nv-tablehead__right">
                    <label class="nv-tablehead__search" aria-label="Search applications">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input type="search" id="nv-dapp-search" placeholder="Search app name, ID, or scope" autocomplete="off">
                    </label>
                    <button type="button" class="nv-dapp-btn-primary" id="nv-dapp-open-new">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        Create application
                    </button>
                </div>
            </div>

            <div class="nv-ord-pills" role="group" aria-label="Filter applications by status">
                <button type="button" class="nv-dapp-filter-btn is-active" data-app-filter="all" aria-pressed="true">
                    All <span class="nv-dapp-filter-count" data-app-count="all">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-app-filter="Active" aria-pressed="false">
                    Active <span class="nv-dapp-filter-count" data-app-count="Active">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-app-filter="Paused" aria-pressed="false">
                    Paused <span class="nv-dapp-filter-count" data-app-count="Paused">0</span>
                </button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table" id="nv-dapp-table">
                    <thead>
                        <tr>
                            <th>Application</th>
                            <th>Environment</th>
                            <th>Scopes</th>
                            <th class="is-right">RPM cap</th>
                            <th class="is-right">24h requests</th>
                            <th>Status</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dapp-tbody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- TAB 2: API KEYS & IP ALLOWLIST -->
    <section
        class="nv-dapp-panel"
        role="tabpanel"
        id="nv-dapp-panel-keys"
        aria-labelledby="nv-dapp-tab-keys"
        <?= $dappActiveTab !== 'keys' ? 'hidden' : '' ?>
    >
        <div class="nv-dapp-notice" role="note">
            <div class="nv-dapp-notice__ico" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="M12 8v4" />
                    <circle cx="12" cy="16" r="0.5" fill="currentColor" />
                </svg>
            </div>
            <div class="nv-dapp-notice__copy">
                <b>API key secrets are displayed once only</b>
                <p>NESVRA stores only a cryptographic hash of each secret key. Copy new or rotated secrets immediately and store them in server-side environment variables or a secrets manager. Never embed secret keys in browser or mobile client code.</p>
            </div>
        </div>

        <!-- API Keys Card -->
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dapp-head-copy">
                    <h3>API keys</h3>
                    <p>Create, rotate with a 24-hour grace period, or revoke scoped server credentials.</p>
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-dapp-btn-primary" id="nv-dkey-open-new">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        Create key
                    </button>
                </div>
            </div>

            <div class="nv-ord-pills" role="group" aria-label="Filter API keys">
                <button type="button" class="nv-dapp-filter-btn is-active" data-key-filter="all" aria-pressed="true">
                    All <span class="nv-dapp-filter-count" data-key-count="all">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-key-filter="Sandbox" aria-pressed="false">
                    Sandbox <span class="nv-dapp-filter-count" data-key-count="Sandbox">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-key-filter="Live" aria-pressed="false">
                    Live <span class="nv-dapp-filter-count" data-key-count="Live">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-key-filter="Active" aria-pressed="false">
                    Active <span class="nv-dapp-filter-count" data-key-count="Active">0</span>
                </button>
                <button type="button" class="nv-dapp-filter-btn" data-key-filter="Revoked" aria-pressed="false">
                    Revoked <span class="nv-dapp-filter-count" data-key-count="Revoked">0</span>
                </button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table" id="nv-dkey-table">
                    <thead>
                        <tr>
                            <th>Label &amp; app</th>
                            <th>Key prefix</th>
                            <th>Scopes</th>
                            <th>Created</th>
                            <th>Last used</th>
                            <th>Status</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dkey-tbody"></tbody>
                </table>
            </div>
        </div>

        <!-- IP Allowlist Card -->
        <div class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-dapp-head-copy">
                    <h3>IP allowlist</h3>
                    <p>Restrict API requests to approved static IPv4, IPv6, or CIDR ranges for your organization.</p>
                </div>
            </div>

            <form class="nv-dapp-ip-form" id="nv-dip-form" novalidate>
                <div class="nv-dapp-ip-grid">
                    <div class="nv-dapp-field">
                        <label class="nv-dapp-label" for="nv-dip-cidr">IP address or CIDR range</label>
                        <input
                            type="text"
                            id="nv-dip-cidr"
                            class="nv-dapp-input is-mono"
                            placeholder="e.g. 102.89.32.14/32 or 52.214.18.0/24"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <div class="nv-dapp-field">
                        <label class="nv-dapp-label" for="nv-dip-label">Label</label>
                        <input
                            type="text"
                            id="nv-dip-label"
                            class="nv-dapp-input"
                            placeholder="e.g. Production NAT gateway"
                            maxlength="64"
                            autocomplete="off"
                            required
                        >
                    </div>
                    <button type="submit" class="nv-dapp-btn-primary" id="nv-dip-submit" style="height:40px">
                        Add CIDR
                    </button>
                </div>
                <p class="nv-dapp-error" id="nv-dip-error" role="alert" hidden></p>
            </form>

            <div class="nv-table-wrap">
                <table class="nv-table" id="nv-dip-table">
                    <thead>
                        <tr>
                            <th>CIDR / IP</th>
                            <th>Label</th>
                            <th>Added</th>
                            <th>Status</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dip-tbody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- TAB 3: PRODUCTION ACCESS -->
    <section
        class="nv-dapp-panel"
        role="tabpanel"
        id="nv-dapp-panel-production"
        aria-labelledby="nv-dapp-tab-production"
        <?= $dappActiveTab !== 'production' ? 'hidden' : '' ?>
    >
        <!-- Live Checklist Readiness Banner -->
        <div class="nv-dapp-ready-banner" id="nv-dapp-ready-banner">
            <div class="nv-dapp-ready-banner__top">
                <div class="nv-dapp-ready-banner__copy">
                    <span class="nv-pill <?= $dappIsReady ? 'is-good' : 'is-warn' ?>" id="nv-dapp-ready-pill">
                        <?= $dappIsReady ? 'Ready for review' : 'Checklist incomplete' ?>
                    </span>
                    <h3 id="nv-dapp-ready-title"><?= $dappReqDone ?>/<?= $dappReqTotal ?> required steps completed</h3>
                    <p id="nv-dapp-ready-sub">
                        <?= $dappIsReady
                            ? 'All required Go-Live checklist items are complete. You are ready to submit your production access request.'
                            : 'Complete the remaining required integration steps in sandbox to speed up compliance review.' ?>
                    </p>
                </div>
                <a href="index.php?page=checklist" class="nv-dapp-btn-ghost" style="height:38px;padding:0 16px;font-size:13px">
                    Open checklist
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="7" y1="17" x2="17" y2="7" />
                        <polyline points="7 7 17 7 17 17" />
                    </svg>
                </a>
            </div>
            <div class="nv-dapp-meter<?= $dappIsReady ? ' is-ready' : '' ?>" id="nv-dapp-ready-meter" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $dappReqTotal ?>" aria-valuenow="<?= $dappReqDone ?>">
                <i id="nv-dapp-ready-fill" style="width:<?= $dappReqPct ?>%"></i>
            </div>
        </div>

        <div class="nv-dapp-prod-grid">
            <!-- Current Status Card -->
            <div class="nv-card nv-dapp-prod-card" id="nv-dapp-prod-status-card">
                <div class="nv-dapp-prod-status-head">
                    <h3>Production status</h3>
                    <span class="nv-pill is-warn" id="nv-dapp-prod-pill"><?= $dappE($dappProdStatus) ?></span>
                </div>
                <p class="nv-dapp-hint" id="nv-dapp-prod-desc">
                    <?= $dappE($dappOrg) ?> is currently running on the <strong><?= $dappE($dappPlan) ?></strong> plan in Sandbox mode (<?= $dappDefaultRpm ?> RPM cap). Submit the form to unlock live API credentials.
                </p>

                <ul class="nv-dapp-timeline" aria-label="Production onboarding stages">
                    <li class="is-done" id="nv-dapp-tl-sandbox">
                        <i aria-hidden="true"></i>
                        <div>
                            <b>Sandbox integration</b>
                            <span>Build and test endpoints with nv_test_ keys.</span>
                        </div>
                    </li>
                    <li id="nv-dapp-tl-review">
                        <i aria-hidden="true"></i>
                        <div>
                            <b>Compliance &amp; engineering review</b>
                            <span id="nv-dapp-tl-review-sub">Awaiting production access submission.</span>
                        </div>
                    </li>
                    <li id="nv-dapp-tl-live">
                        <i aria-hidden="true"></i>
                        <div>
                            <b>Live credentials issued</b>
                            <span>Provision nv_live_ keys and monitor traffic.</span>
                        </div>
                    </li>
                </ul>

                <div class="nv-dapp-submitted-summary" id="nv-dapp-prod-summary" hidden>
                    <div><span>Reference</span><strong class="nv-dapp-mono" id="nv-dapp-sum-ref">-</strong></div>
                    <div><span>Submitted</span><strong id="nv-dapp-sum-time">-</strong></div>
                    <div><span>Application</span><strong id="nv-dapp-sum-app">-</strong></div>
                    <div><span>Monthly orders</span><strong class="nv-dapp-mono" id="nv-dapp-sum-vol">-</strong></div>
                </div>
            </div>

            <!-- Production Access Request Form -->
            <form class="nv-card nv-dapp-prod-card" id="nv-dapp-prod-form" novalidate>
                <div class="nv-dapp-head-copy">
                    <h3>Request production access</h3>
                    <p>Share your launch application, projected monthly volume, and integration details for review.</p>
                </div>

                <div class="nv-dapp-form-row">
                    <div class="nv-dapp-field">
                        <label class="nv-dapp-label" for="nv-dapp-prod-app">Application</label>
                        <select id="nv-dapp-prod-app" class="nv-dapp-select" required></select>
                    </div>
                    <div class="nv-dapp-field">
                        <label class="nv-dapp-label" for="nv-dapp-prod-vol">Expected monthly orders</label>
                        <input
                            type="number"
                            id="nv-dapp-prod-vol"
                            class="nv-dapp-input is-mono"
                            min="1"
                            max="10000000"
                            step="1"
                            placeholder="e.g. 12000"
                            required
                        >
                    </div>
                </div>

                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-prod-usecase">Use case description</label>
                    <textarea
                        id="nv-dapp-prod-usecase"
                        class="nv-dapp-textarea"
                        placeholder="Describe how your customers purchase or redeem products through the NESVRA API, your refund flow, and webhook handling."
                        minlength="20"
                        required
                    ></textarea>
                    <p class="nv-dapp-hint">Include target countries, product types (gift cards, recharge, eSIM), and expected peak traffic.</p>
                </div>

                <label class="nv-dapp-compliance" for="nv-dapp-prod-compliance">
                    <input type="checkbox" id="nv-dapp-prod-compliance" required>
                    <span>I confirm that secret keys will be stored server-side only, webhook signatures will be verified with HMAC-SHA256, and our integration complies with NESVRA acceptable use and KYC policies.</span>
                </label>

                <p class="nv-dapp-error" id="nv-dapp-prod-error" role="alert" hidden></p>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;flex-wrap:wrap">
                    <button type="submit" class="nv-dapp-btn-primary" id="nv-dapp-prod-submit" style="height:42px;padding:0 20px">
                        Submit production request
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- MODAL 1: Create Application -->
<div class="nv-modal" id="nv-dapp-new-modal" hidden>
    <div class="nv-modal__backdrop" data-modal-close></div>
    <div class="nv-modal__dialog nv-dapp-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dapp-new-title">
        <button type="button" class="nv-modal__close" data-modal-close aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat">Applications</span>
        <h3 class="nv-modal__title" id="nv-dapp-new-title">Create application</h3>
        <p class="nv-dapp-modal-sub">Register a new application container with scoped permissions and an RPM rate limit cap.</p>

        <form id="nv-dapp-new-form" class="nv-dapp-form-stack" novalidate>
            <div class="nv-dapp-field">
                <label class="nv-dapp-label" for="nv-dapp-new-name">Application name</label>
                <input type="text" id="nv-dapp-new-name" class="nv-dapp-input" placeholder="e.g. Loyalty Checkout" maxlength="60" required>
            </div>
            <div class="nv-dapp-form-row">
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-new-env">Environment</label>
                    <select id="nv-dapp-new-env" class="nv-dapp-select">
                        <option value="Sandbox">Sandbox</option>
                        <option value="Production">Production</option>
                    </select>
                </div>
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-new-rpm">RPM cap</label>
                    <input type="number" id="nv-dapp-new-rpm" class="nv-dapp-input is-mono" min="10" max="10000" step="10" value="200" required>
                </div>
            </div>
            <div class="nv-dapp-field">
                <span class="nv-dapp-label">API scopes</span>
                <div class="nv-dapp-scope-grid">
                    <?php foreach ($dappAllScopes as $scopeKey => $scopeDesc): ?>
                        <label class="nv-dapp-scope-opt">
                            <input type="checkbox" name="new_scopes[]" value="<?= $dappE($scopeKey) ?>" <?= $scopeKey === 'catalogue.read' ? 'checked' : '' ?>>
                            <span>
                                <b><?= $dappE($scopeKey) ?></b>
                                <small><?= $dappE($scopeDesc) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <p class="nv-dapp-error" id="nv-dapp-new-error" role="alert" hidden></p>
            <div class="nv-dapp-modal-foot">
                <button type="button" class="nv-dapp-btn-ghost" data-modal-close style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-dapp-btn-primary">Create application</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 2: Edit Application -->
<div class="nv-modal" id="nv-dapp-edit-modal" hidden>
    <div class="nv-modal__backdrop" data-modal-close></div>
    <div class="nv-modal__dialog nv-dapp-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dapp-edit-title">
        <button type="button" class="nv-modal__close" data-modal-close aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat">Applications</span>
        <h3 class="nv-modal__title" id="nv-dapp-edit-title">Edit application</h3>
        <p class="nv-dapp-modal-sub">Update environment metadata, allowed scopes, or RPM cap. Changes apply immediately.</p>

        <form id="nv-dapp-edit-form" class="nv-dapp-form-stack" novalidate>
            <input type="hidden" id="nv-dapp-edit-id">
            <div class="nv-dapp-form-row">
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-edit-id-view">Application ID</label>
                    <input type="text" id="nv-dapp-edit-id-view" class="nv-dapp-input is-mono" readonly>
                </div>
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-edit-env">Environment</label>
                    <select id="nv-dapp-edit-env" class="nv-dapp-select">
                        <option value="Sandbox">Sandbox</option>
                        <option value="Production">Production</option>
                    </select>
                </div>
            </div>
            <div class="nv-dapp-form-row">
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-edit-name">Application name</label>
                    <input type="text" id="nv-dapp-edit-name" class="nv-dapp-input" maxlength="60" required>
                </div>
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dapp-edit-rpm">RPM cap</label>
                    <input type="number" id="nv-dapp-edit-rpm" class="nv-dapp-input is-mono" min="10" max="10000" step="10" required>
                </div>
            </div>
            <div class="nv-dapp-field">
                <span class="nv-dapp-label">API scopes</span>
                <div class="nv-dapp-scope-grid">
                    <?php foreach ($dappAllScopes as $scopeKey => $scopeDesc): ?>
                        <label class="nv-dapp-scope-opt">
                            <input type="checkbox" name="edit_scopes[]" value="<?= $dappE($scopeKey) ?>">
                            <span>
                                <b><?= $dappE($scopeKey) ?></b>
                                <small><?= $dappE($scopeDesc) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <p class="nv-dapp-error" id="nv-dapp-edit-error" role="alert" hidden></p>
            <div class="nv-dapp-modal-foot">
                <button type="button" class="nv-dapp-btn-ghost" data-modal-close style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-dapp-btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 3: Create API Key -->
<div class="nv-modal" id="nv-dkey-new-modal" hidden>
    <div class="nv-modal__backdrop" data-modal-close></div>
    <div class="nv-modal__dialog nv-dapp-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dkey-new-title">
        <button type="button" class="nv-modal__close" data-modal-close aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat">API credentials</span>
        <h3 class="nv-modal__title" id="nv-dkey-new-title">Create API key</h3>
        <p class="nv-dapp-modal-sub">The full secret key will be revealed once immediately after creation.</p>

        <form id="nv-dkey-new-form" class="nv-dapp-form-stack" novalidate>
            <div class="nv-dapp-form-row">
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dkey-new-app">Application</label>
                    <select id="nv-dkey-new-app" class="nv-dapp-select" required></select>
                </div>
                <div class="nv-dapp-field">
                    <label class="nv-dapp-label" for="nv-dkey-new-env">Environment</label>
                    <select id="nv-dkey-new-env" class="nv-dapp-select">
                        <option value="Sandbox">Sandbox (nv_test_)</option>
                        <option value="Live">Live (nv_live_)</option>
                    </select>
                </div>
            </div>
            <div class="nv-dapp-field">
                <label class="nv-dapp-label" for="nv-dkey-new-label">Key label</label>
                <input type="text" id="nv-dkey-new-label" class="nv-dapp-input" placeholder="e.g. Backend webhook worker" maxlength="60" required>
            </div>
            <div class="nv-dapp-field">
                <span class="nv-dapp-label">Key scopes</span>
                <div class="nv-dapp-scope-grid">
                    <?php foreach ($dappAllScopes as $scopeKey => $scopeDesc): ?>
                        <label class="nv-dapp-scope-opt">
                            <input type="checkbox" name="key_scopes[]" value="<?= $dappE($scopeKey) ?>" <?= $scopeKey === 'catalogue.read' ? 'checked' : '' ?>>
                            <span>
                                <b><?= $dappE($scopeKey) ?></b>
                                <small><?= $dappE($scopeDesc) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <p class="nv-dapp-error" id="nv-dkey-new-error" role="alert" hidden></p>
            <div class="nv-dapp-modal-foot">
                <button type="button" class="nv-dapp-btn-ghost" data-modal-close style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-dapp-btn-primary">Generate key</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 4: Rotate API Key Confirmation -->
<div class="nv-modal" id="nv-dkey-rotate-modal" hidden>
    <div class="nv-modal__backdrop" data-modal-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dkey-rotate-title">
        <button type="button" class="nv-modal__close" data-modal-close aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat">Zero-downtime rotation</span>
        <h3 class="nv-modal__title" id="nv-dkey-rotate-title">Rotate API key?</h3>
        <p class="nv-dapp-modal-sub">Generating a replacement secret lets you deploy without downtime. The previous secret remains valid for a <strong>24-hour grace period</strong> before it expires automatically.</p>

        <div class="nv-dapp-form-stack">
            <div class="nv-dapp-meta-kv">
                <div><span>Key label</span><strong id="nv-dkey-rot-label">-</strong></div>
                <div><span>Application</span><strong id="nv-dkey-rot-app">-</strong></div>
                <div><span>Current prefix</span><strong class="nv-dapp-mono" id="nv-dkey-rot-prefix">-</strong></div>
                <div><span>Environment</span><strong id="nv-dkey-rot-env">-</strong></div>
            </div>
            <div class="nv-dapp-modal-foot">
                <button type="button" class="nv-dapp-btn-ghost" data-modal-close style="height:38px;padding:0 16px">Cancel</button>
                <button type="button" class="nv-dapp-btn-primary" id="nv-dkey-rotate-confirm">Rotate key</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 5: One-Time Secret Reveal Modal -->
<div class="nv-modal" id="nv-dkey-secret-modal" hidden>
    <div class="nv-modal__backdrop" data-modal-close></div>
    <div class="nv-modal__dialog nv-dapp-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dkey-secret-title">
        <button type="button" class="nv-modal__close" data-modal-close aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat" id="nv-dkey-secret-cat">One-time secret</span>
        <h3 class="nv-modal__title" id="nv-dkey-secret-title">Save your API secret key</h3>

        <div class="nv-dapp-form-stack">
            <div class="nv-dapp-warn-box" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                    <line x1="12" y1="9" x2="12" y2="13" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
                <span>For your security, this full secret key is shown <strong>only once</strong>. Once you close this dialog, NESVRA can only display the masked prefix.</span>
            </div>

            <div class="nv-dapp-grace-box" id="nv-dkey-secret-grace" hidden>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none;margin-top:1px;color:var(--nv-info)">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
                <span><strong>24-hour grace period active:</strong> Your previous key (<span class="nv-dapp-mono" id="nv-dkey-secret-old-prefix">-</span>) will keep working for 24 hours so you can update deployments safely.</span>
            </div>

            <div class="nv-dapp-field">
                <span class="nv-dapp-label">Full secret key</span>
                <div class="nv-dapp-secret-box">
                    <code id="nv-dkey-secret-value">-</code>
                    <button type="button" class="nv-dapp-btn-ghost" id="nv-dkey-secret-copy" style="height:32px;padding:0 12px">Copy</button>
                </div>
            </div>

            <div class="nv-dapp-meta-kv">
                <div><span>Label</span><strong id="nv-dkey-secret-label">-</strong></div>
                <div><span>Application</span><strong id="nv-dkey-secret-app">-</strong></div>
                <div><span>Environment</span><strong id="nv-dkey-secret-env">-</strong></div>
                <div><span>Scopes</span><strong id="nv-dkey-secret-scopes">-</strong></div>
            </div>

            <div class="nv-dapp-modal-foot">
                <button type="button" class="nv-dapp-btn-primary" data-modal-close>I have saved this key</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const INITIAL = <?= $dappStateJson ?>;
    const CHECKLIST_STORAGE_KEY = 'nv_dev_checklist_v1';
    const PROD_REQ_STORAGE_KEY = 'nv_dev_prod_req_v1';
    const ALLOWED_TABS = new Set(['apps', 'keys', 'production']);

    const state = {
        activeTab: ALLOWED_TABS.has(INITIAL.activeTab) ? INITIAL.activeTab : 'apps',
        apps: Array.isArray(INITIAL.apps) ? INITIAL.apps.map((a) => Object.assign({}, a, { scopes: Array.isArray(a.scopes) ? a.scopes.slice() : [] })) : [],
        keys: Array.isArray(INITIAL.keys) ? INITIAL.keys.map((k) => Object.assign({}, k)) : [],
        allowlist: Array.isArray(INITIAL.allowlist) ? INITIAL.allowlist.map((i) => Object.assign({}, i)) : [],
        checklist: Array.isArray(INITIAL.checklist) ? INITIAL.checklist.map((c) => Object.assign({}, c)) : [],
        appFilter: 'all',
        appQuery: '',
        keyFilter: 'all',
        pendingRotateKeyId: '',
        openModalEl: null,
        lastFocusedEl: null,
    };

    function esc(value) {
        return String(value == null ? '' : value)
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
            return window.nvDevApi.dispatch(routeKey, payload).catch((err) => {
                toast((err && err.message) ? err.message : 'Request failed. Please try again.', 'bad');
                return { ok: false, error: err };
            });
        }
        return Promise.resolve({ ok: true, mode: 'preview', routeKey, payload });
    }

    function formatDateToday() {
        try {
            return new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        } catch (e) {
            return 'Nov 25, 2026';
        }
    }

    function formatTimestamp() {
        try {
            return new Date().toLocaleString('en-US', {
                month: 'short', day: '2-digit', year: 'numeric',
                hour: 'numeric', minute: '2-digit',
            });
        } catch (e) {
            return formatDateToday();
        }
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
            return out;
        }
        for (let i = 0; i < len; i++) {
            out += chars[Math.floor(Math.random() * 16)];
        }
        return out;
    }

    function generateKeySecret(env) {
        const isLive = String(env || '').toLowerCase() === 'live' || String(env || '').toLowerCase() === 'production';
        const head = isLive ? 'nv_live_' : 'nv_test_';
        const body = randomHex(28);
        const secret = head + body;
        const prefix = head + body.slice(0, 4) + '...' + body.slice(-4);
        return { secret, prefix };
    }

    function normalizeKeyEnv(env) {
        const raw = String(env || 'Sandbox').trim().toLowerCase();
        return (raw === 'live' || raw === 'production') ? 'Live' : 'Sandbox';
    }

    function normalizeAppEnv(env) {
        const raw = String(env || 'Sandbox').trim().toLowerCase();
        return (raw === 'production' || raw === 'live') ? 'Production' : 'Sandbox';
    }

    function formatNumber(n) {
        const num = Number(n) || 0;
        return num.toLocaleString('en-US');
    }

    function nextId(prefix, list, startNum) {
        let max = startNum;
        list.forEach((item) => {
            const m = String(item.id || '').match(/(\d+)$/);
            if (m) {
                const val = parseInt(m[1], 10);
                if (val >= max) max = val + 1;
            }
        });
        return prefix + '-' + max;
    }

    function setInlineError(el, msg) {
        if (!el) return;
        if (!msg) {
            el.textContent = '';
            el.hidden = true;
        } else {
            el.textContent = msg;
            el.hidden = false;
        }
    }

    /* ---------------- Modal System ---------------- */
    function openModal(modalEl) {
        if (!modalEl) return;
        if (state.openModalEl && state.openModalEl !== modalEl) {
            closeModal(state.openModalEl);
        }
        state.lastFocusedEl = document.activeElement;
        modalEl.hidden = false;
        state.openModalEl = modalEl;
        document.body.style.overflow = 'hidden';
        const focusTarget = modalEl.querySelector('input:not([type="hidden"]):not([readonly]), select, textarea, button.nv-dapp-btn-primary, .nv-modal__close');
        if (focusTarget) {
            requestAnimationFrame(() => focusTarget.focus());
        }
    }

    function closeModal(modalEl) {
        const target = modalEl || state.openModalEl;
        if (!target) return;
        target.hidden = true;
        if (state.openModalEl === target) {
            state.openModalEl = null;
            document.body.style.overflow = '';
            if (state.lastFocusedEl && typeof state.lastFocusedEl.focus === 'function') {
                state.lastFocusedEl.focus();
            }
            state.lastFocusedEl = null;
        }
    }

    document.querySelectorAll('.nv-modal').forEach((modal) => {
        modal.querySelectorAll('[data-modal-close]').forEach((closer) => {
            closer.addEventListener('click', () => closeModal(modal));
        });
    });

    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape' && state.openModalEl) {
            ev.preventDefault();
            closeModal(state.openModalEl);
        }
    });

    /* ---------------- Tabs & URL Sync ---------------- */
    const tabBar = document.getElementById('nv-dapp-tabs');
    const tabButtons = tabBar ? Array.from(tabBar.querySelectorAll('[data-dapp-tab]')) : [];
    const tabLine = tabBar ? tabBar.querySelector('.nv-tabs__line') : null;
    const panels = {
        apps: document.getElementById('nv-dapp-panel-apps'),
        keys: document.getElementById('nv-dapp-panel-keys'),
        production: document.getElementById('nv-dapp-panel-production'),
    };

    function placeTabLine() {
        if (!tabBar || !tabLine) return;
        const activeBtn = tabButtons.find((b) => b.dataset.dappTab === state.activeTab) || tabButtons[0];
        if (!activeBtn) return;
        const br = tabBar.getBoundingClientRect();
        const er = activeBtn.getBoundingClientRect();
        tabLine.style.width = er.width + 'px';
        tabLine.style.transform = 'translate3d(' + (er.left - br.left + tabBar.scrollLeft) + 'px, 0, 0)';
        tabLine.style.opacity = '1';
    }

    function activateTab(tabName, syncUrl) {
        if (!ALLOWED_TABS.has(tabName)) tabName = 'apps';
        state.activeTab = tabName;

        tabButtons.forEach((btn) => {
            const on = btn.dataset.dappTab === tabName;
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
            btn.setAttribute('tabindex', on ? '0' : '-1');
        });

        Object.keys(panels).forEach((key) => {
            if (panels[key]) panels[key].hidden = (key !== tabName);
        });

        if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url.pathname + url.search + url.hash);
            } catch (e) {}
        }

        requestAnimationFrame(placeTabLine);
    }

    tabButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => activateTab(btn.dataset.dappTab, true));
        btn.addEventListener('keydown', (ev) => {
            if (ev.key !== 'ArrowRight' && ev.key !== 'ArrowLeft') return;
            ev.preventDefault();
            const dir = ev.key === 'ArrowRight' ? 1 : -1;
            const next = tabButtons[(idx + dir + tabButtons.length) % tabButtons.length];
            if (next) {
                next.focus();
                activateTab(next.dataset.dappTab, true);
            }
        });
    });

    window.addEventListener('resize', placeTabLine);

    /* ---------------- Tab 1: Applications ---------------- */
    const appsTbody = document.getElementById('nv-dapp-tbody');
    const appsSearch = document.getElementById('nv-dapp-search');
    const appsBadge = document.getElementById('nv-dapp-badge-apps');
    const appFilterBtns = Array.from(document.querySelectorAll('[data-app-filter]'));

    function syncAppSelectOptions() {
        const selects = [
            document.getElementById('nv-dkey-new-app'),
            document.getElementById('nv-dapp-prod-app'),
        ];
        selects.forEach((sel) => {
            if (!sel) return;
            const prev = sel.value;
            if (!state.apps.length) {
                sel.innerHTML = '<option value="">No applications available</option>';
                return;
            }
            sel.innerHTML = state.apps.map((app) => {
                return '<option value="' + esc(app.id) + '">' + esc(app.name) + ' (' + esc(app.id) + ')</option>';
            }).join('');
            if (prev && state.apps.some((a) => a.id === prev)) {
                sel.value = prev;
            }
        });
    }

    function renderApps() {
        const counts = { all: state.apps.length, Active: 0, Paused: 0 };
        state.apps.forEach((a) => {
            if (a.status === 'Active') counts.Active++;
            else if (a.status === 'Paused') counts.Paused++;
        });

        document.querySelectorAll('[data-app-count]').forEach((el) => {
            const k = el.dataset.appCount;
            el.textContent = String(counts[k] || 0);
        });
        if (appsBadge) appsBadge.textContent = String(counts.all);

        appFilterBtns.forEach((btn) => {
            const active = btn.dataset.appFilter === state.appFilter;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const q = state.appQuery.trim().toLowerCase();
        const filtered = state.apps.filter((app) => {
            if (state.appFilter !== 'all' && app.status !== state.appFilter) return false;
            if (q) {
                const hay = [app.id, app.name, app.env, (app.scopes || []).join(' ')].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (!appsTbody) return;
        if (!filtered.length) {
            appsTbody.innerHTML = '<tr class="nv-dapp-empty-row"><td colspan="7">No applications match your current search or filter.</td></tr>';
            syncAppSelectOptions();
            requestAnimationFrame(placeTabLine);
            return;
        }

        appsTbody.innerHTML = filtered.map((app) => {
            const isProd = normalizeAppEnv(app.env) === 'Production';
            const isActive = app.status === 'Active';
            const scopesHtml = (app.scopes && app.scopes.length)
                ? app.scopes.map((s) => '<span class="nv-dapp-scope-tag">' + esc(s) + '</span>').join('')
                : '<span class="nv-dapp-muted">None</span>';

            return ''
                + '<tr>'
                + '  <td data-label="Application">'
                + '    <div class="nv-dapp-cell-main">'
                + '      <strong>' + esc(app.name) + '</strong>'
                + '      <small>' + esc(app.id) + ' &middot; ' + esc(app.created || '') + '</small>'
                + '    </div>'
                + '  </td>'
                + '  <td data-label="Environment">'
                + '    <span class="nv-dapp-env-pill ' + (isProd ? 'is-live' : 'is-sandbox') + '">' + esc(isProd ? 'Production' : 'Sandbox') + '</span>'
                + '  </td>'
                + '  <td data-label="Scopes"><div class="nv-dapp-scopes">' + scopesHtml + '</div></td>'
                + '  <td class="is-right" data-label="RPM cap"><span class="nv-dapp-mono">' + esc(formatNumber(app.rpm)) + '</span></td>'
                + '  <td class="is-right" data-label="24h requests"><span class="nv-dapp-mono">' + esc(formatNumber(app.req_24h || 0)) + '</span></td>'
                + '  <td data-label="Status"><span class="nv-pill ' + (isActive ? 'is-good' : 'is-warn') + '">' + esc(app.status) + '</span></td>'
                + '  <td class="is-right" data-label="Actions">'
                + '    <div class="nv-dapp-actions">'
                + '      <button type="button" class="nv-dapp-btn-ghost" data-app-edit="' + esc(app.id) + '">Edit</button>'
                + '      <button type="button" class="nv-dapp-btn-ghost" data-app-toggle="' + esc(app.id) + '">' + (isActive ? 'Pause' : 'Resume') + '</button>'
                + '    </div>'
                + '  </td>'
                + '</tr>';
        }).join('');

        syncAppSelectOptions();
        requestAnimationFrame(placeTabLine);
    }

    if (appsSearch) {
        appsSearch.addEventListener('input', () => {
            state.appQuery = appsSearch.value;
            renderApps();
        });
    }

    appFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.appFilter = btn.dataset.appFilter || 'all';
            renderApps();
        });
    });

    if (appsTbody) {
        appsTbody.addEventListener('click', (ev) => {
            const editBtn = ev.target.closest('[data-app-edit]');
            if (editBtn) {
                const app = state.apps.find((a) => a.id === editBtn.dataset.appEdit);
                if (!app) return;
                document.getElementById('nv-dapp-edit-id').value = app.id;
                document.getElementById('nv-dapp-edit-id-view').value = app.id;
                document.getElementById('nv-dapp-edit-name').value = app.name;
                document.getElementById('nv-dapp-edit-env').value = normalizeAppEnv(app.env);
                document.getElementById('nv-dapp-edit-rpm').value = String(app.rpm || 200);
                document.querySelectorAll('#nv-dapp-edit-form input[name="edit_scopes[]"]').forEach((cb) => {
                    cb.checked = Array.isArray(app.scopes) && app.scopes.includes(cb.value);
                });
                setInlineError(document.getElementById('nv-dapp-edit-error'), '');
                openModal(document.getElementById('nv-dapp-edit-modal'));
                return;
            }

            const toggleBtn = ev.target.closest('[data-app-toggle]');
            if (toggleBtn) {
                const app = state.apps.find((a) => a.id === toggleBtn.dataset.appToggle);
                if (!app) return;
                const nextStatus = app.status === 'Active' ? 'Paused' : 'Active';
                app.status = nextStatus;
                renderApps();
                apiDispatch('apps.toggle_status', { id: app.id, status: nextStatus });
                toast(app.name + ' is now ' + nextStatus + '.', nextStatus === 'Active' ? 'good' : 'warn');
            }
        });
    }

    // Create Application modal
    const newAppBtn = document.getElementById('nv-dapp-open-new');
    const newAppForm = document.getElementById('nv-dapp-new-form');
    if (newAppBtn) {
        newAppBtn.addEventListener('click', () => {
            if (newAppForm) newAppForm.reset();
            const catCb = document.querySelector('#nv-dapp-new-form input[name="new_scopes[]"][value="catalogue.read"]');
            if (catCb) catCb.checked = true;
            setInlineError(document.getElementById('nv-dapp-new-error'), '');
            openModal(document.getElementById('nv-dapp-new-modal'));
        });
    }

    if (newAppForm) {
        newAppForm.addEventListener('submit', (ev) => {
            ev.preventDefault();
            const errEl = document.getElementById('nv-dapp-new-error');
            const name = document.getElementById('nv-dapp-new-name').value.trim();
            const env = normalizeAppEnv(document.getElementById('nv-dapp-new-env').value);
            const rpm = parseInt(document.getElementById('nv-dapp-new-rpm').value, 10);
            const scopes = Array.from(newAppForm.querySelectorAll('input[name="new_scopes[]"]:checked')).map((cb) => cb.value);

            if (name.length < 2) {
                setInlineError(errEl, 'Enter an application name of at least 2 characters.');
                return;
            }
            if (!Number.isFinite(rpm) || rpm < 10 || rpm > 10000) {
                setInlineError(errEl, 'RPM cap must be between 10 and 10,000 requests per minute.');
                return;
            }
            if (!scopes.length) {
                setInlineError(errEl, 'Select at least one API scope for this application.');
                return;
            }

            setInlineError(errEl, '');
            const newApp = {
                id: nextId('APP', state.apps, 204),
                name,
                env,
                scopes,
                rpm,
                req_24h: 0,
                status: 'Active',
                created: formatDateToday(),
            };
            state.apps.unshift(newApp);
            closeModal(document.getElementById('nv-dapp-new-modal'));
            renderApps();
            apiDispatch('apps.create', newApp);
            toast('Application "' + name + '" created.', 'good');
        });
    }

    // Edit Application modal
    const editAppForm = document.getElementById('nv-dapp-edit-form');
    if (editAppForm) {
        editAppForm.addEventListener('submit', (ev) => {
            ev.preventDefault();
            const errEl = document.getElementById('nv-dapp-edit-error');
            const id = document.getElementById('nv-dapp-edit-id').value;
            const name = document.getElementById('nv-dapp-edit-name').value.trim();
            const env = normalizeAppEnv(document.getElementById('nv-dapp-edit-env').value);
            const rpm = parseInt(document.getElementById('nv-dapp-edit-rpm').value, 10);
            const scopes = Array.from(editAppForm.querySelectorAll('input[name="edit_scopes[]"]:checked')).map((cb) => cb.value);

            if (name.length < 2) {
                setInlineError(errEl, 'Enter an application name of at least 2 characters.');
                return;
            }
            if (!Number.isFinite(rpm) || rpm < 10 || rpm > 10000) {
                setInlineError(errEl, 'RPM cap must be between 10 and 10,000 requests per minute.');
                return;
            }
            if (!scopes.length) {
                setInlineError(errEl, 'Select at least one API scope.');
                return;
            }

            const app = state.apps.find((a) => a.id === id);
            if (!app) return;
            const oldName = app.name;
            app.name = name;
            app.env = env;
            app.rpm = rpm;
            app.scopes = scopes;

            if (oldName !== name) {
                state.keys.forEach((k) => {
                    if (k.app === oldName) k.app = name;
                });
            }

            setInlineError(errEl, '');
            closeModal(document.getElementById('nv-dapp-edit-modal'));
            renderApps();
            renderKeys();
            apiDispatch('apps.update', { id, name, env, rpm, scopes });
            toast('Updated "' + name + '".', 'good');
        });
    }

    /* ---------------- Tab 2: API Keys ---------------- */
    const keysTbody = document.getElementById('nv-dkey-tbody');
    const keysBadge = document.getElementById('nv-dapp-badge-keys');
    const keyFilterBtns = Array.from(document.querySelectorAll('[data-key-filter]'));

    function renderKeys() {
        const counts = { all: state.keys.length, Sandbox: 0, Live: 0, Active: 0, Revoked: 0 };
        state.keys.forEach((k) => {
            const envNorm = normalizeKeyEnv(k.env);
            if (envNorm === 'Sandbox') counts.Sandbox++;
            else counts.Live++;
            if (k.status === 'Revoked') counts.Revoked++;
            else counts.Active++;
        });

        document.querySelectorAll('[data-key-count]').forEach((el) => {
            const key = el.dataset.keyCount;
            el.textContent = String(counts[key] || 0);
        });
        if (keysBadge) keysBadge.textContent = String(counts.Active);

        keyFilterBtns.forEach((btn) => {
            const active = btn.dataset.keyFilter === state.keyFilter;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const filtered = state.keys.filter((k) => {
            const f = state.keyFilter;
            if (f === 'all') return true;
            if (f === 'Sandbox' || f === 'Live') return normalizeKeyEnv(k.env) === f;
            if (f === 'Active') return k.status !== 'Revoked';
            if (f === 'Revoked') return k.status === 'Revoked';
            return true;
        });

        if (!keysTbody) return;
        if (!filtered.length) {
            keysTbody.innerHTML = '<tr class="nv-dapp-empty-row"><td colspan="7">No API keys match this filter.</td></tr>';
            requestAnimationFrame(placeTabLine);
            return;
        }

        keysTbody.innerHTML = filtered.map((k) => {
            const isRevoked = k.status === 'Revoked';
            const isLive = normalizeKeyEnv(k.env) === 'Live';
            const scopeList = Array.isArray(k.scopes)
                ? k.scopes
                : String(k.scopes || '').split(',').map((s) => s.trim()).filter(Boolean);
            const scopeHtml = scopeList.length
                ? scopeList.map((s) => '<span class="nv-dapp-scope-tag">' + esc(s) + '</span>').join('')
                : '<span class="nv-dapp-muted">None</span>';

            return ''
                + '<tr>'
                + '  <td data-label="Label & app">'
                + '    <div class="nv-dapp-cell-main">'
                + '      <strong>' + esc(k.label) + '</strong>'
                + '      <small class="is-plain">' + esc(k.app) + ' &middot; <span class="nv-dapp-env-pill ' + (isLive ? 'is-live' : 'is-sandbox') + '" style="padding:1px 6px;font-size:9.5px">' + esc(isLive ? 'Live' : 'Sandbox') + '</span></small>'
                + '    </div>'
                + '  </td>'
                + '  <td data-label="Key prefix"><span class="nv-dapp-prefix">' + esc(k.prefix) + '</span></td>'
                + '  <td data-label="Scopes"><div class="nv-dapp-scopes">' + scopeHtml + '</div></td>'
                + '  <td data-label="Created"><span class="nv-dapp-muted">' + esc(k.created || '-') + '</span></td>'
                + '  <td data-label="Last used"><span class="nv-dapp-muted">' + esc(k.last_used || 'Never') + '</span></td>'
                + '  <td data-label="Status"><span class="nv-pill ' + (isRevoked ? 'is-bad' : 'is-good') + '">' + esc(isRevoked ? 'Revoked' : 'Active') + '</span></td>'
                + '  <td class="is-right" data-label="Actions">'
                + '    <div class="nv-dapp-actions">'
                + '      <button type="button" class="nv-dapp-btn-ghost" data-key-rotate="' + esc(k.id) + '"' + (isRevoked ? ' disabled' : '') + '>Rotate</button>'
                + '      <button type="button" class="nv-dapp-btn-ghost nv-dapp-btn-danger" data-key-revoke="' + esc(k.id) + '"' + (isRevoked ? ' disabled' : '') + '>Revoke</button>'
                + '    </div>'
                + '  </td>'
                + '</tr>';
        }).join('');

        requestAnimationFrame(placeTabLine);
    }

    keyFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.keyFilter = btn.dataset.keyFilter || 'all';
            renderKeys();
        });
    });

    function showSecretModal(opts) {
        document.getElementById('nv-dkey-secret-cat').textContent = opts.isRotation ? 'Key rotated' : 'One-time secret';
        document.getElementById('nv-dkey-secret-title').textContent = opts.isRotation ? 'Save your new rotated key' : 'Save your API secret key';
        document.getElementById('nv-dkey-secret-value').textContent = opts.secret;
        document.getElementById('nv-dkey-secret-label').textContent = opts.label;
        document.getElementById('nv-dkey-secret-app').textContent = opts.app;
        document.getElementById('nv-dkey-secret-env').textContent = opts.env;
        document.getElementById('nv-dkey-secret-scopes').textContent = opts.scopes;

        const graceEl = document.getElementById('nv-dkey-secret-grace');
        if (graceEl) {
            graceEl.hidden = !opts.isRotation;
            if (opts.isRotation) {
                document.getElementById('nv-dkey-secret-old-prefix').textContent = opts.oldPrefix || '-';
            }
        }
        const copyBtn = document.getElementById('nv-dkey-secret-copy');
        if (copyBtn) copyBtn.textContent = 'Copy';

        openModal(document.getElementById('nv-dkey-secret-modal'));
    }

    const secretCopyBtn = document.getElementById('nv-dkey-secret-copy');
    if (secretCopyBtn) {
        secretCopyBtn.addEventListener('click', () => {
            const secretText = document.getElementById('nv-dkey-secret-value').textContent || '';
            if (!secretText) return;
            const done = () => {
                secretCopyBtn.textContent = 'Copied';
                toast('Secret key copied to clipboard.', 'good');
                setTimeout(() => { secretCopyBtn.textContent = 'Copy'; }, 2200);
            };
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(secretText).then(done).catch(() => fallbackCopy(secretText, done));
            } else {
                fallbackCopy(secretText, done);
            }
        });
    }

    function fallbackCopy(text, onDone) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        if (typeof onDone === 'function') onDone();
    }

    // Create Key modal
    const newKeyBtn = document.getElementById('nv-dkey-open-new');
    const newKeyForm = document.getElementById('nv-dkey-new-form');
    if (newKeyBtn) {
        newKeyBtn.addEventListener('click', () => {
            if (newKeyForm) newKeyForm.reset();
            syncAppSelectOptions();
            const catCb = document.querySelector('#nv-dkey-new-form input[name="key_scopes[]"][value="catalogue.read"]');
            if (catCb) catCb.checked = true;
            setInlineError(document.getElementById('nv-dkey-new-error'), '');
            openModal(document.getElementById('nv-dkey-new-modal'));
        });
    }

    if (newKeyForm) {
        newKeyForm.addEventListener('submit', (ev) => {
            ev.preventDefault();
            const errEl = document.getElementById('nv-dkey-new-error');
            const appId = document.getElementById('nv-dkey-new-app').value;
            const appObj = state.apps.find((a) => a.id === appId);
            const env = normalizeKeyEnv(document.getElementById('nv-dkey-new-env').value);
            const label = document.getElementById('nv-dkey-new-label').value.trim();
            const scopes = Array.from(newKeyForm.querySelectorAll('input[name="key_scopes[]"]:checked')).map((cb) => cb.value);

            if (!appObj) {
                setInlineError(errEl, 'Select an application for this API key.');
                return;
            }
            if (label.length < 2) {
                setInlineError(errEl, 'Provide a clear label of at least 2 characters.');
                return;
            }
            if (!scopes.length) {
                setInlineError(errEl, 'Select at least one scope for this key.');
                return;
            }

            setInlineError(errEl, '');
            const pair = generateKeySecret(env);
            const scopeStr = scopes.join(', ');
            const newKey = {
                id: nextId('KEY', state.keys, 905),
                app: appObj.name,
                label,
                env,
                prefix: pair.prefix,
                scopes: scopeStr,
                created: formatDateToday(),
                last_used: 'Never',
                status: 'Active',
            };
            state.keys.unshift(newKey);
            renderKeys();
            apiDispatch('keys.create', {
                id: newKey.id,
                app_id: appObj.id,
                app: appObj.name,
                label,
                env,
                scopes,
                prefix: pair.prefix,
            });
            closeModal(document.getElementById('nv-dkey-new-modal'));
            showSecretModal({
                isRotation: false,
                secret: pair.secret,
                label,
                app: appObj.name,
                env,
                scopes: scopeStr,
            });
        });
    }

    // Rotate & Revoke handlers
    if (keysTbody) {
        keysTbody.addEventListener('click', (ev) => {
            const rotBtn = ev.target.closest('[data-key-rotate]');
            if (rotBtn && !rotBtn.disabled) {
                const k = state.keys.find((x) => x.id === rotBtn.dataset.keyRotate);
                if (!k || k.status === 'Revoked') return;
                state.pendingRotateKeyId = k.id;
                document.getElementById('nv-dkey-rot-label').textContent = k.label;
                document.getElementById('nv-dkey-rot-app').textContent = k.app;
                document.getElementById('nv-dkey-rot-prefix').textContent = k.prefix;
                document.getElementById('nv-dkey-rot-env').textContent = normalizeKeyEnv(k.env);
                openModal(document.getElementById('nv-dkey-rotate-modal'));
                return;
            }

            const revBtn = ev.target.closest('[data-key-revoke]');
            if (revBtn && !revBtn.disabled) {
                const k = state.keys.find((x) => x.id === revBtn.dataset.keyRevoke);
                if (!k || k.status === 'Revoked') return;
                k.status = 'Revoked';
                renderKeys();
                apiDispatch('keys.revoke', { id: k.id, prefix: k.prefix });
                toast('Key "' + k.label + '" revoked.', 'warn');
            }
        });
    }

    const rotConfirmBtn = document.getElementById('nv-dkey-rotate-confirm');
    if (rotConfirmBtn) {
        rotConfirmBtn.addEventListener('click', () => {
            const k = state.keys.find((x) => x.id === state.pendingRotateKeyId);
            state.pendingRotateKeyId = '';
            if (!k || k.status === 'Revoked') {
                closeModal(document.getElementById('nv-dkey-rotate-modal'));
                return;
            }
            const oldPrefix = k.prefix;
            const env = normalizeKeyEnv(k.env);
            const pair = generateKeySecret(env);
            k.prefix = pair.prefix;
            k.created = formatDateToday();
            k.last_used = 'Just rotated';
            renderKeys();
            apiDispatch('keys.rotate', { id: k.id, old_prefix: oldPrefix, new_prefix: pair.prefix, grace_hours: 24 });
            closeModal(document.getElementById('nv-dkey-rotate-modal'));
            showSecretModal({
                isRotation: true,
                secret: pair.secret,
                oldPrefix,
                label: k.label,
                app: k.app,
                env,
                scopes: Array.isArray(k.scopes) ? k.scopes.join(', ') : String(k.scopes || ''),
            });
        });
    }

    /* ---------------- Tab 2: IP Allowlist ---------------- */
    const ipForm = document.getElementById('nv-dip-form');
    const ipTbody = document.getElementById('nv-dip-tbody');

    function isValidIpOrCidr(value) {
        const s = String(value || '').trim();
        if (!s) return false;
        const parts = s.split('/');
        if (parts.length > 2) return false;
        const addr = parts[0];
        const mask = parts.length === 2 ? parts[1] : null;

        // IPv4 check
        const v4 = addr.match(/^(\d{1,3})\.(\d{1,3})\.(\d{1,3})\.(\d{1,3})$/);
        if (v4) {
            for (let i = 1; i <= 4; i++) {
                const octet = Number(v4[i]);
                if (octet < 0 || octet > 255) return false;
            }
            if (mask === null) return true;
            if (!/^\d{1,2}$/.test(mask)) return false;
            const bits = Number(mask);
            return bits >= 0 && bits <= 32;
        }

        // Basic IPv6 check
        if (addr.includes(':') && /^[0-9a-fA-F:]+$/.test(addr) && !/:::/.test(addr)) {
            const segments = addr.split(':');
            if (segments.length < 3 || segments.length > 8) return false;
            if (mask === null) return true;
            if (!/^\d{1,3}$/.test(mask)) return false;
            const bits = Number(mask);
            return bits >= 0 && bits <= 128;
        }

        return false;
    }

    function renderAllowlist() {
        if (!ipTbody) return;
        if (!state.allowlist.length) {
            ipTbody.innerHTML = '<tr class="nv-dapp-empty-row"><td colspan="5">No IP allowlist rules configured. All valid server origins are permitted until you add an entry.</td></tr>';
            return;
        }
        ipTbody.innerHTML = state.allowlist.map((row) => {
            return ''
                + '<tr>'
                + '  <td data-label="CIDR / IP"><span class="nv-dapp-prefix">' + esc(row.cidr) + '</span></td>'
                + '  <td data-label="Label"><strong>' + esc(row.label) + '</strong></td>'
                + '  <td data-label="Added"><span class="nv-dapp-muted">' + esc(row.added || '-') + '</span></td>'
                + '  <td data-label="Status"><span class="nv-pill is-good">' + esc(row.status || 'Active') + '</span></td>'
                + '  <td class="is-right" data-label="Actions">'
                + '    <button type="button" class="nv-dapp-btn-ghost nv-dapp-btn-danger" data-ip-remove="' + esc(row.id) + '">Remove</button>'
                + '  </td>'
                + '</tr>';
        }).join('');
    }

    if (ipForm) {
        ipForm.addEventListener('submit', (ev) => {
            ev.preventDefault();
            const errEl = document.getElementById('nv-dip-error');
            const cidrInput = document.getElementById('nv-dip-cidr');
            const labelInput = document.getElementById('nv-dip-label');
            const cidr = cidrInput.value.trim();
            const label = labelInput.value.trim();

            if (!isValidIpOrCidr(cidr)) {
                setInlineError(errEl, 'Enter a valid IPv4/IPv6 address or CIDR block (for example 102.89.32.14/32 or 52.214.18.0/24).');
                cidrInput.focus();
                return;
            }
            if (state.allowlist.some((x) => x.cidr.toLowerCase() === cidr.toLowerCase())) {
                setInlineError(errEl, 'That IP or CIDR entry is already in your allowlist.');
                return;
            }
            if (label.length < 2) {
                setInlineError(errEl, 'Add a short label describing this IP or network.');
                labelInput.focus();
                return;
            }

            setInlineError(errEl, '');
            const entry = {
                id: nextId('IP', state.allowlist, 14),
                cidr,
                label,
                added: formatDateToday(),
                status: 'Active',
            };
            state.allowlist.unshift(entry);
            cidrInput.value = '';
            labelInput.value = '';
            renderAllowlist();
            apiDispatch('ip_allowlist.add', entry);
            toast('Added ' + cidr + ' to IP allowlist.', 'good');
        });
    }

    if (ipTbody) {
        ipTbody.addEventListener('click', (ev) => {
            const btn = ev.target.closest('[data-ip-remove]');
            if (!btn) return;
            const id = btn.dataset.ipRemove;
            const entry = state.allowlist.find((x) => x.id === id);
            if (!entry) return;
            state.allowlist = state.allowlist.filter((x) => x.id !== id);
            renderAllowlist();
            apiDispatch('ip_allowlist.remove', { id: entry.id, cidr: entry.cidr });
            toast('Removed ' + entry.cidr + ' from IP allowlist.', 'warn');
        });
    }

    /* ---------------- Tab 3: Production Access & Checklist Sync ---------------- */
    function readChecklistOverrides() {
        try {
            const raw = localStorage.getItem(CHECKLIST_STORAGE_KEY);
            if (!raw) return {};
            const parsed = JSON.parse(raw);
            if (!parsed) return {};
            if (Array.isArray(parsed)) {
                const map = {};
                parsed.forEach((item) => {
                    if (item && typeof item === 'object' && item.id) {
                        map[String(item.id)] = Boolean(item.done);
                    }
                });
                return map;
            }
            if (typeof parsed === 'object') {
                const map = {};
                Object.keys(parsed).forEach((k) => {
                    map[k] = Boolean(parsed[k]);
                });
                return map;
            }
        } catch (e) {}
        return {};
    }

    function syncChecklistBanner() {
        const overrides = readChecklistOverrides();
        let reqTotal = 0;
        let reqDone = 0;
        state.checklist.forEach((item) => {
            if (!item || !item.required) return;
            reqTotal++;
            const id = String(item.id || '');
            const done = Object.prototype.hasOwnProperty.call(overrides, id)
                ? Boolean(overrides[id])
                : Boolean(item.done);
            if (done) reqDone++;
        });

        const pct = reqTotal > 0 ? Math.round((reqDone / reqTotal) * 100) : 0;
        const ready = reqTotal > 0 && reqDone >= reqTotal;

        const pill = document.getElementById('nv-dapp-ready-pill');
        const title = document.getElementById('nv-dapp-ready-title');
        const sub = document.getElementById('nv-dapp-ready-sub');
        const meter = document.getElementById('nv-dapp-ready-meter');
        const fill = document.getElementById('nv-dapp-ready-fill');
        const badge = document.getElementById('nv-dapp-badge-prod');

        if (pill) {
            pill.textContent = ready ? 'Ready for review' : 'Checklist incomplete';
            pill.classList.toggle('is-good', ready);
            pill.classList.toggle('is-warn', !ready);
        }
        if (title) title.textContent = reqDone + '/' + reqTotal + ' required steps completed';
        if (sub) {
            sub.textContent = ready
                ? 'All required Go-Live checklist items are complete. You are ready to submit your production access request.'
                : 'Complete the remaining required integration steps in sandbox to speed up compliance review.';
        }
        if (meter) {
            meter.classList.toggle('is-ready', ready);
            meter.setAttribute('aria-valuemax', String(reqTotal));
            meter.setAttribute('aria-valuenow', String(reqDone));
        }
        if (fill) fill.style.width = pct + '%';
        if (badge) badge.textContent = reqDone + '/' + reqTotal;
        requestAnimationFrame(placeTabLine);
    }

    function readSavedProdRequest() {
        try {
            const raw = localStorage.getItem(PROD_REQ_STORAGE_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            return (parsed && typeof parsed === 'object') ? parsed : null;
        } catch (e) {
            return null;
        }
    }

    function renderProdStatus(saved) {
        const pill = document.getElementById('nv-dapp-prod-pill');
        const tlReview = document.getElementById('nv-dapp-tl-review');
        const tlReviewSub = document.getElementById('nv-dapp-tl-review-sub');
        const summary = document.getElementById('nv-dapp-prod-summary');
        const submitBtn = document.getElementById('nv-dapp-prod-submit');
        const desc = document.getElementById('nv-dapp-prod-desc');

        if (saved && saved.status === 'Under review') {
            if (pill) {
                pill.textContent = 'Under review';
                pill.classList.remove('is-warn', 'is-bad');
                pill.classList.add('is-info');
            }
            if (tlReview) tlReview.classList.add('is-active');
            if (tlReviewSub) tlReviewSub.textContent = 'Submitted ' + (saved.submittedAt || '') + '. Compliance review typically takes 1 business day.';
            if (desc) desc.textContent = 'Your production access request is under review by NESVRA engineering and compliance. We will email updates as soon as live credentials are approved.';
            if (summary) {
                summary.hidden = false;
                document.getElementById('nv-dapp-sum-ref').textContent = saved.ref || '-';
                document.getElementById('nv-dapp-sum-time').textContent = saved.submittedAt || '-';
                document.getElementById('nv-dapp-sum-app').textContent = saved.appName || '-';
                document.getElementById('nv-dapp-sum-vol').textContent = formatNumber(saved.monthlyOrders || 0) + ' / mo';
            }
            if (submitBtn) submitBtn.textContent = 'Update production request';
            if (saved.appId) {
                const sel = document.getElementById('nv-dapp-prod-app');
                if (sel && state.apps.some((a) => a.id === saved.appId)) sel.value = saved.appId;
            }
            if (saved.monthlyOrders) {
                document.getElementById('nv-dapp-prod-vol').value = String(saved.monthlyOrders);
            }
            if (saved.useCase) {
                document.getElementById('nv-dapp-prod-usecase').value = saved.useCase;
            }
        } else {
            if (pill) {
                pill.textContent = INITIAL.prodStatus || 'Not requested';
                pill.classList.remove('is-info', 'is-good');
                pill.classList.add('is-warn');
            }
            if (tlReview) tlReview.classList.remove('is-active');
            if (summary) summary.hidden = true;
            if (submitBtn) submitBtn.textContent = 'Submit production request';
        }
    }

    const prodForm = document.getElementById('nv-dapp-prod-form');
    if (prodForm) {
        prodForm.addEventListener('submit', (ev) => {
            ev.preventDefault();
            const errEl = document.getElementById('nv-dapp-prod-error');
            const appSel = document.getElementById('nv-dapp-prod-app');
            const appId = appSel.value;
            const appObj = state.apps.find((a) => a.id === appId);
            const monthlyOrders = parseInt(document.getElementById('nv-dapp-prod-vol').value, 10);
            const useCase = document.getElementById('nv-dapp-prod-usecase').value.trim();
            const compliance = document.getElementById('nv-dapp-prod-compliance').checked;

            if (!appObj) {
                setInlineError(errEl, 'Select the application you want approved for production.');
                return;
            }
            if (!Number.isFinite(monthlyOrders) || monthlyOrders < 1) {
                setInlineError(errEl, 'Enter your expected monthly order volume (minimum 1).');
                return;
            }
            if (useCase.length < 20) {
                setInlineError(errEl, 'Provide a use case description of at least 20 characters.');
                return;
            }
            if (!compliance) {
                setInlineError(errEl, 'Please confirm the security and compliance declaration before submitting.');
                return;
            }

            setInlineError(errEl, '');
            const existing = readSavedProdRequest();
            const record = {
                ref: (existing && existing.ref) ? existing.ref : ('PRD-' + randomHex(6).toUpperCase()),
                submittedAt: formatTimestamp(),
                appId: appObj.id,
                appName: appObj.name,
                monthlyOrders,
                useCase,
                compliance: true,
                status: 'Under review',
            };
            try {
                localStorage.setItem(PROD_REQ_STORAGE_KEY, JSON.stringify(record));
            } catch (e) {}

            renderProdStatus(record);
            apiDispatch('production.request', record);
            toast('Production access request ' + record.ref + ' submitted for review.', 'good');
        });
    }

    window.addEventListener('storage', (ev) => {
        if (ev.key === CHECKLIST_STORAGE_KEY) syncChecklistBanner();
        if (ev.key === PROD_REQ_STORAGE_KEY) renderProdStatus(readSavedProdRequest());
    });

    /* ---------------- Initial Hydration ---------------- */
    renderApps();
    renderKeys();
    renderAllowlist();
    syncChecklistBanner();
    renderProdStatus(readSavedProdRequest());
    activateTab(state.activeTab, false);
})();
</script>
