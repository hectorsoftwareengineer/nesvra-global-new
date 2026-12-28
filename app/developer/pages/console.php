<?php

declare(strict_types=1);
/**
 * Developer Interactive API Sandbox Console (app/developer/pages/console.php)
 * Tostra design system with light/dark CSS tokens. Scoped strictly under .nv-dcon-*.
 * Hydrated from live platform-api.php datasets and developer-data.php.
 */

$dconEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dconProfile        = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dconDefaultCountry = strtoupper(trim((string) ($nvDevDefaultCountry ?? 'NG')));
if ($dconDefaultCountry === '') {
    $dconDefaultCountry = 'NG';
}
$dconEnvName = (string) ($dconProfile['env'] ?? 'Sandbox');
$dconOrgName = (string) ($dconProfile['org'] ?? 'Developer Workspace');

// Live single-source datasets from platform-api.php
$dconGiftCardsRaw = nv_platform_gift_cards('../');
$dconTelecomRaw   = nv_platform_telecom(null, '../');
$dconBillsRaw     = nv_platform_bills(null, '../');
$dconEsimsRaw     = nv_platform_esims(null, '../');
$dconWebhooksRaw  = is_array($nvDevWebhooks ?? null) ? array_values($nvDevWebhooks) : [];
$dconApiKeysRaw   = is_array($nvDevApiKeys ?? null) ? array_values($nvDevApiKeys) : [];

// Sort API keys with active keys first
$dconApiKeysSorted = $dconApiKeysRaw;
usort($dconApiKeysSorted, static function (array $a, array $b): int {
    $aActive = strcasecmp((string) ($a['status'] ?? ''), 'Active') === 0 ? 0 : 1;
    $bActive = strcasecmp((string) ($b['status'] ?? ''), 'Active') === 0 ? 0 : 1;
    if ($aActive !== $bActive) {
        return $aActive <=> $bActive;
    }
    return strcmp((string) ($a['id'] ?? ''), (string) ($b['id'] ?? ''));
});

$dconApiKeysClient = [];
foreach ($dconApiKeysSorted as $k) {
    $dconApiKeysClient[] = [
        'id'     => (string) ($k['id'] ?? ''),
        'app'    => (string) ($k['app'] ?? 'Sandbox App'),
        'label'  => (string) ($k['label'] ?? 'API key'),
        'env'    => (string) ($k['env'] ?? 'Sandbox'),
        'prefix' => (string) ($k['prefix'] ?? 'nv_test_****'),
        'scopes' => (string) ($k['scopes'] ?? ''),
        'status' => (string) ($k['status'] ?? 'Active'),
    ];
}

// Compute live counts for header badges
$dconGiftCardCount = count($dconGiftCardsRaw);
$dconCountryCount  = count($dconTelecomRaw);
$dconCarrierCount  = 0;
foreach ($dconTelecomRaw as $__tcCountry) {
    $dconCarrierCount += count($__tcCountry['operators'] ?? []);
}
$dconBillerCount = count($dconBillsRaw);
$dconEsimCount   = count($dconEsimsRaw);

// Sanitize payloads serialized to client JS (never leak secret_full)
$dconGiftCardsClient = [];
foreach ($dconGiftCardsRaw as $gc) {
    $dconGiftCardsClient[] = [
        'sku'               => (string) ($gc['sku'] ?? ''),
        'slug'              => (string) ($gc['slug'] ?? ''),
        'name'              => (string) ($gc['name'] ?? ''),
        'brand'             => (string) ($gc['brand'] ?? ''),
        'division'          => (string) ($gc['division'] ?? 'gift-cards'),
        'sub'               => (string) ($gc['sub'] ?? ''),
        'region'            => (string) ($gc['region'] ?? 'Global'),
        'denominations'     => array_values((array) ($gc['denominations'] ?? [])),
        'price_from'        => (float) ($gc['price_from'] ?? 0),
        'currency'          => 'USD',
        'discount'          => (float) ($gc['discount'] ?? 0),
        'stock_mode'        => (string) ($gc['stock_mode'] ?? 'Instant API'),
        'delivery_estimate' => (string) ($gc['delivery_estimate'] ?? ''),
        'popularity'        => (int) ($gc['popularity'] ?? 0),
    ];
}

$dconTelecomClient = [];
foreach ($dconTelecomRaw as $cc => $country) {
    $ops = [];
    foreach (($country['operators'] ?? []) as $op) {
        $ops[] = [
            'id'               => (string) ($op['id'] ?? ''),
            'name'             => (string) ($op['name'] ?? ''),
            'prefixes'         => array_values(array_map('strval', (array) ($op['prefixes'] ?? []))),
            'airtime'          => [
                'min_local'     => $op['airtime']['min_local'] ?? 0,
                'max_local'     => $op['airtime']['max_local'] ?? 0,
                'presets_local' => array_values((array) ($op['airtime']['presets_local'] ?? [])),
                'presets_usd'   => array_values((array) ($op['airtime']['presets_usd'] ?? [])),
            ],
            'data_plans_count' => count($op['data_plans'] ?? []),
        ];
    }
    $dconTelecomClient[strtoupper((string) $cc)] = [
        'code'      => strtoupper((string) ($country['code'] ?? $cc)),
        'name'      => (string) ($country['name'] ?? $cc),
        'dial'      => (string) ($country['dial'] ?? ''),
        'len'       => (int) ($country['len'] ?? 10),
        'currency'  => (string) ($country['currency'] ?? 'USD'),
        'example'   => (string) ($country['example'] ?? ''),
        'operators' => $ops,
    ];
}

$dconBillsClient = [];
foreach ($dconBillsRaw as $b) {
    $dconBillsClient[] = [
        'slug'            => (string) ($b['slug'] ?? ''),
        'brand_id'        => (string) ($b['brand_id'] ?? ''),
        'name'            => (string) ($b['name'] ?? ''),
        'cat'             => (string) ($b['cat'] ?? ''),
        'cc'              => strtoupper((string) ($b['cc'] ?? '')),
        'id_label'        => (string) ($b['idLabel'] ?? 'Account number'),
        'fee_usd'         => (float) ($b['fee_usd'] ?? 0),
        'verify_required' => !empty($b['verify_required']),
        'packages'        => is_array($b['packages'] ?? null)
            ? array_map(static fn(array $p): array => [
                'name'      => (string) ($p[0] ?? ''),
                'price_usd' => (float) ($p[1] ?? 0),
            ], $b['packages'])
            : null,
    ];
}

$dconEsimsClient = [];
foreach ($dconEsimsRaw as $pl) {
    $dconEsimsClient[] = [
        'slug'        => (string) ($pl['slug'] ?? ''),
        'name'        => (string) ($pl['name'] ?? ''),
        'destination' => (string) ($pl['destination'] ?? ''),
        'scope'       => strtolower((string) ($pl['scope'] ?? 'country')),
        'target'      => strtoupper((string) ($pl['target'] ?? '')),
        'data_gb'     => $pl['data_gb'] ?? 0,
        'days'        => (int) ($pl['days'] ?? 0),
        'price_usd'   => (float) ($pl['price'] ?? 0),
        'networks'    => array_values(array_map('strval', (array) ($pl['networks'] ?? []))),
        'five_g'      => !empty($pl['five_g']),
        'hotspot'     => !empty($pl['hotspot']),
        'pop'         => (int) ($pl['pop'] ?? 0),
    ];
}

$dconWebhooksClient = [];
foreach ($dconWebhooksRaw as $wh) {
    $dconWebhooksClient[] = [
        'id'            => (string) ($wh['id'] ?? ''),
        'url'           => (string) ($wh['url'] ?? ''),
        'events'        => array_values(array_map('strval', (array) ($wh['events'] ?? []))),
        'secret_mask'   => (string) ($wh['secret_mask'] ?? ''),
        'status'        => (string) ($wh['status'] ?? 'Active'),
        'success_rate'  => (float) ($wh['success_rate'] ?? 0),
        'last_delivery' => (string) ($wh['last_delivery'] ?? ''),
    ];
}

$dconScenariosRaw = is_array($nvDevSandboxScenarios ?? null) ? array_values($nvDevSandboxScenarios) : [];
$dconScenariosClient = [];
foreach ($dconScenariosRaw as $sc) {
    $dconScenariosClient[] = [
        'id'       => (string) ($sc['id'] ?? ''),
        'label'    => (string) ($sc['label'] ?? ''),
        'http'     => (int) ($sc['http'] ?? 200),
        'tone'     => (string) ($sc['tone'] ?? 'info'),
        'endpoint' => (string) ($sc['endpoint'] ?? 'POST /v1/orders'),
        'trigger'  => (string) ($sc['trigger'] ?? ''),
        'summary'  => (string) ($sc['summary'] ?? ''),
        'payload'  => is_array($sc['payload'] ?? null) ? $sc['payload'] : [],
        'headers'  => is_array($sc['headers'] ?? null) ? $sc['headers'] : [],
        'webhook'  => is_array($sc['webhook'] ?? null) ? $sc['webhook'] : null,
    ];
}

$dconInitScenario = trim((string) ($_GET['scenario'] ?? ''));
$dconInitEndpoint = trim((string) ($_GET['endpoint'] ?? ''));

$dconAppsRaw      = is_array($nvDevApps ?? null) ? array_values($nvDevApps) : [];
$dconAppsClient   = [];
foreach ($dconAppsRaw as $ap) {
    $dconAppsClient[] = [
        'id'     => (string) ($ap['id'] ?? ''),
        'name'   => (string) ($ap['name'] ?? ''),
        'status' => (string) ($ap['status'] ?? 'Active'),
        'scopes' => array_values(array_map('strval', (array) ($ap['scopes'] ?? []))),
    ];
}
$dconContract = is_array($nvDevContract ?? null) ? $nvDevContract : nv_developer_contract();
$dconBootstrap = [
    'defaultCountry'  => $dconDefaultCountry,
    'org'             => $dconOrgName,
    'env'             => strtolower($dconEnvName),
    'apiBase'         => (string) ($dconContract['base_urls']['sandbox_host'] ?? 'https://sandbox.api.nesvra.com'),
    'prodApiBase'     => (string) ($dconContract['base_urls']['live_host'] ?? 'https://api.nesvra.com'),
    'initialScenario' => $dconInitScenario,
    'initialEndpoint' => $dconInitEndpoint,
    'apiKeys'         => $dconApiKeysClient,
    'apps'            => $dconAppsClient,
    'scenarios'       => $dconScenariosClient,
    'datasets'        => [
        'giftCards' => $dconGiftCardsClient,
        'telecom'   => $dconTelecomClient,
        'bills'     => $dconBillsClient,
        'esims'     => $dconEsimsClient,
        'webhooks'  => $dconWebhooksClient,
    ],
];

$dconJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dconBootstrapJson = json_encode($dconBootstrap, $dconJsonFlags) ?: '{}';
?>

<style>
.nv-dcon {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Top Header Banner */
.nv-dcon-banner {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 18px 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 18px;
}

.nv-dcon-banner__main {
    min-width: 240px;
    flex: 1 1 340px;
}

.nv-dcon-banner__top {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}

.nv-dcon-sbx-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.nv-dcon-sbx-pill::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.nv-dcon-base-host {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-muted);
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    border-radius: 8px;
    padding: 2px 8px;
}

.nv-dcon-env-switch {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 2px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dcon-env-btn {
    height: 24px;
    padding: 0 10px;
    border: 0;
    border-radius: 999px;
    background: transparent;
    color: var(--nv-muted);
    font-family: var(--nv-font);
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.14s ease, color 0.14s ease;
}

.nv-dcon-env-btn[aria-pressed="true"] {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
}

.nv-dcon-env-note {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 8px;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dcon-env-note code {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    padding: 1px 6px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}

/* One-click Test Scenarios Strip */
.nv-dcon-scen-card {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 14px 18px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 16px;
}

.nv-dcon-scen-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dcon-scen-title {
    margin: 0;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: -0.01em;
}

.nv-dcon-scen-sub {
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dcon-scen-strip {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dcon-scen-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.14s ease, background-color 0.14s ease, color 0.14s ease;
}

.nv-dcon-scen-btn:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

.nv-dcon-scen-btn.is-active {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

.nv-dcon-scen-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex: none;
}

.nv-dcon-scen-dot.is-good { background: var(--nv-good); }
.nv-dcon-scen-dot.is-warn { background: var(--nv-warn); }
.nv-dcon-scen-dot.is-bad  { background: var(--nv-bad); }

.nv-dcon-scen-hint {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 9px 12px;
    border-radius: 10px;
    background: var(--nv-info-soft);
    color: var(--nv-ink);
    font-size: 12px;
    line-height: 1.45;
}

.nv-dcon-scen-hint[hidden] {
    display: none;
}

.nv-dcon-scen-hint code {
    font-family: var(--nv-mono);
    font-size: 11.2px;
    padding: 1px 5px;
    border-radius: 5px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}

/* Response Headers Strip */
.nv-dcon-res-headers {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-dcon-res-headers[hidden] {
    display: none;
}

.nv-dcon-hdr-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 7px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
}

/* Simulated Async Webhook Preview Card */
.nv-dcon-wh-preview {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line-2);
}

.nv-dcon-wh-preview[hidden] {
    display: none;
}

.nv-dcon-wh-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dcon-wh-title {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 12.2px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dcon-wh-sig {
    font-family: var(--nv-mono);
    font-size: 10.8px;
    color: var(--nv-muted);
    word-break: break-all;
}

.nv-dcon-wh-pre {
    margin: 0;
    padding: 10px 12px;
    border-radius: 9px;
    border: 1px solid var(--nv-line);
    background: #141416;
    color: #f3f4f6;
    font-family: var(--nv-mono);
    font-size: 11.4px;
    line-height: 1.5;
    overflow-x: auto;
    white-space: pre;
}

.nv-dcon-banner__desc {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-muted);
}

.nv-dcon-badges {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    align-self: center;
}

.nv-dcon-dset {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dcon-dset::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--nv-accent);
}

.nv-dcon-dset.is-tc::before { background: var(--nv-info); }
.nv-dcon-dset.is-bl::before { background: var(--nv-good); }
.nv-dcon-dset.is-es::before { background: var(--nv-warn); }

/* 2-Column Interactive Console Grid */
.nv-dcon-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr);
    gap: 18px;
    align-items: stretch;
}

@media (max-width: 1040px) {
    .nv-dcon-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dcon-card {
    display: flex;
    flex-direction: column;
    min-width: 0;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 18px;
    overflow: hidden;
}

.nv-dcon-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 15px 20px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dcon-card__title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}

.nv-dcon-card__sub {
    margin: 2px 0 0;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dcon-card__body {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 18px 20px 20px;
    flex: 1;
    min-width: 0;
}

/* Form controls */
.nv-dcon-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nv-dcon-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dcon-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-dcon-ep-row {
    display: flex;
    align-items: stretch;
    gap: 8px;
}

.nv-dcon-method {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 62px;
    padding: 0 10px;
    border-radius: 10px;
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    flex: none;
    border: 1px solid transparent;
}

.nv-dcon-method.is-get {
    background: var(--nv-info-soft);
    color: var(--nv-info);
}

.nv-dcon-method.is-post {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dcon-method--sm {
    min-width: 52px;
    padding: 2px 7px;
    border-radius: 7px;
    font-size: 10px;
}

.nv-dcon-select,
.nv-dcon-input {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 13px;
    outline: none;
    transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
}

.nv-dcon-select--mono,
.nv-dcon-input--mono {
    font-family: var(--nv-mono);
    font-size: 12px;
}

.nv-dcon-select:focus,
.nv-dcon-input:focus,
.nv-dcon-textarea:focus {
    border-color: var(--nv-accent);
    background: var(--nv-card);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dcon-ep-desc {
    margin: 0;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}

/* Quick Preset Chips */
.nv-dcon-presets {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-dcon-preset-chip {
    display: inline-flex;
    align-items: center;
    height: 28px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.14s ease, background-color 0.14s ease, color 0.14s ease;
}

.nv-dcon-preset-chip:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

.nv-dcon-preset-chip.is-active {
    background: var(--nv-accent-soft);
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

/* Idempotency row */
.nv-dcon-idem-row {
    display: flex;
    align-items: center;
    gap: 8px;
}

.nv-dcon-idem-row[hidden] {
    display: none;
}

/* Small utility buttons */
.nv-dcon-mini-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 30px;
    padding: 0 11px;
    border-radius: 8px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.14s ease, color 0.14s ease, background-color 0.14s ease;
}

.nv-dcon-mini-btn:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
    background: var(--nv-accent-soft);
}

.nv-dcon-mini-btn--tall {
    height: 40px;
    border-radius: 10px;
    padding: 0 13px;
}

.nv-dcon-actions-inline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* JSON editor textarea */
.nv-dcon-textarea {
    width: 100%;
    min-height: 210px;
    padding: 13px 14px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 12.2px;
    line-height: 1.55;
    resize: vertical;
    outline: none;
    tab-size: 2;
    transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
}

.nv-dcon-textarea.is-invalid {
    border-color: var(--nv-bad);
    box-shadow: 0 0 0 3px var(--nv-bad-soft);
}

.nv-dcon-json-err {
    margin: 0;
    padding: 7px 10px;
    border-radius: 9px;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    line-height: 1.4;
}

.nv-dcon-json-err[hidden] {
    display: none;
}

/* Primary Send button */
.nv-dcon-submit-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: auto;
    padding-top: 4px;
}

.nv-dcon-send-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 42px;
    padding: 0 20px;
    border: 0;
    border-radius: 12px;
    background: var(--nv-accent);
    color: #ffffff;
    font-family: var(--nv-font);
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.16s ease, transform 0.12s ease, opacity 0.16s ease;
}

.nv-dcon-send-btn:hover {
    background: var(--nv-accent-hi);
}

.nv-dcon-send-btn:active {
    transform: translateY(1px);
}

.nv-dcon-send-btn[disabled] {
    opacity: 0.65;
    cursor: wait;
}

.nv-dcon-kbd-hint {
    font-size: 11.5px;
    color: var(--nv-muted);
}

.nv-dcon-kbd-hint kbd {
    font-family: var(--nv-mono);
    font-size: 10.5px;
    padding: 2px 5px;
    border-radius: 5px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line-2);
    color: var(--nv-ink-2);
}

/* Right card: Tabs */
.nv-dcon-tabs {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 3px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    flex-wrap: wrap;
}

.nv-dcon-tab {
    height: 30px;
    padding: 0 12px;
    border: 0;
    border-radius: 999px;
    background: transparent;
    color: var(--nv-muted);
    font-family: var(--nv-font);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
}

.nv-dcon-tab:hover {
    color: var(--nv-ink);
}

.nv-dcon-tab[aria-selected="true"] {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

html[data-theme="dark"] .nv-dcon-tab[aria-selected="true"] {
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
}

.nv-dcon-panel {
    display: flex;
    flex-direction: column;
    gap: 12px;
    flex: 1;
    min-width: 0;
}

.nv-dcon-panel[hidden] {
    display: none;
}

/* Response meta strip */
.nv-dcon-res-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dcon-res-stats {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dcon-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.02em;
    white-space: nowrap;
}

.nv-dcon-status.is-good {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}

.nv-dcon-status.is-warn {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}

.nv-dcon-status.is-bad {
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
}

.nv-dcon-status.is-idle {
    background: var(--nv-card-2);
    color: var(--nv-muted);
}

.nv-dcon-stat-chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

/* Code / JSON viewer */
.nv-dcon-pre-wrap {
    position: relative;
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.nv-dcon-pre {
    flex: 1;
    margin: 0;
    padding: 15px 16px;
    border-radius: 12px;
    border: 1px solid var(--nv-line);
    background: #141416;
    color: #f3f4f6;
    font-family: var(--nv-mono);
    font-size: 12px;
    line-height: 1.58;
    overflow: auto;
    min-height: 330px;
    max-height: 490px;
    white-space: pre;
    tab-size: 2;
}

html[data-theme="dark"] .nv-dcon-pre {
    background: #101012;
    border-color: var(--nv-line-2);
}

.nv-dcon-snip-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dcon-snip-head strong {
    color: var(--nv-ink);
    font-weight: 600;
}

/* Session Request History Card */
.nv-dcon-hist-scroll {
    width: 100%;
    overflow-x: auto;
}

.nv-dcon-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
    min-width: 660px;
}

.nv-dcon-table thead th {
    padding: 11px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
    background: var(--nv-card-2);
    border-bottom: 1px solid var(--nv-line);
    white-space: nowrap;
}

.nv-dcon-table thead th:last-child,
.nv-dcon-table tbody td:last-child {
    text-align: right;
    padding-right: 20px;
}

.nv-dcon-table thead th:first-child,
.nv-dcon-table tbody td:first-child {
    padding-left: 20px;
}

.nv-dcon-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--nv-line);
    color: var(--nv-ink-2);
    vertical-align: middle;
}

.nv-dcon-table tbody tr:last-child td {
    border-bottom: 0;
}

.nv-dcon-table tbody tr:hover td {
    background: var(--nv-card-2);
}

.nv-dcon-mono {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-variant-numeric: tabular-nums;
}

.nv-dcon-path-cell {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
}

.nv-dcon-empty {
    padding: 32px 20px;
    text-align: center;
    font-size: 13px;
    color: var(--nv-muted);
}

@media (max-width: 640px) {
    .nv-dcon-banner {
        padding: 16px;
    }
    .nv-dcon-card__head,
    .nv-dcon-card__body {
        padding-left: 16px;
        padding-right: 16px;
    }
    .nv-dcon-submit-row {
        flex-direction: column;
        align-items: stretch;
    }
    .nv-dcon-send-btn {
        width: 100%;
    }
    .nv-dcon-kbd-hint {
        text-align: center;
    }
    .nv-dcon-pre {
        min-height: 260px;
    }
}
</style>

<div class="nv-dcon" id="nv-dcon-root">
    <?php if (($nvDevActiveEnv ?? 'test') === 'live'): ?>
        <div style="margin-bottom:14px;padding:12px 16px;border-radius:14px;border:1px solid rgba(16,185,129,.35);background:rgba(16,185,129,.08);font-size:13px;color:var(--nv-ink)">
            <strong>Safety guard active:</strong> You are viewing the dashboard in Live mode. Test console executions remain safely in <strong>Sandbox</strong> so no real funds are spent from your settlement wallet.
        </div>
    <?php endif; ?>

    <!-- 1. Top Header Banner -->
    <section class="nv-dcon-banner" aria-label="Sandbox API console status">
        <div class="nv-dcon-banner__main">
            <div class="nv-dcon-banner__top">
                <span class="nv-dcon-sbx-pill" id="nv-dcon-env-pill">Sandbox environment</span>
                <div class="nv-dcon-env-switch" role="group" aria-label="Snippet base URL environment">
                    <button type="button" class="nv-dcon-env-btn" data-dcon-env="sandbox" aria-pressed="true">Sandbox</button>
                    <button type="button" class="nv-dcon-env-btn" data-dcon-env="production" aria-pressed="false">Production</button>
                </div>
                <span class="nv-dcon-base-host" id="nv-dcon-base-host">https://sandbox.api.nesvra.com/v1</span>
            </div>
            <p class="nv-dcon-banner__desc">
                Execute contract requests against live hydrated catalogue data. All console calls run safely in sandbox mode and no real funds move.
            </p>
            <div class="nv-dcon-env-note" id="nv-dcon-env-note">
                <span>Key prefix: <code>nv_test_</code> (sandbox) vs <code>nv_live_</code> (production). Base URL toggle updates generated snippets only.</span>
            </div>
        </div>

        <div class="nv-dcon-badges" aria-label="Hydrated platform dataset counts">
            <span class="nv-dcon-dset"><?= $dconGiftCardCount ?> gift cards</span>
            <span class="nv-dcon-dset is-tc"><?= $dconCountryCount ?> countries / <?= $dconCarrierCount ?> carriers</span>
            <span class="nv-dcon-dset is-bl"><?= $dconBillerCount ?> billers</span>
            <span class="nv-dcon-dset is-es"><?= $dconEsimCount ?> eSIM plans</span>
        </div>
    </section>

    <!-- 1b. One-click Test Scenarios Preset Strip -->
    <?php if (!empty($dconScenariosClient)): ?>
    <section class="nv-dcon-scen-card" aria-label="Sandbox test scenarios">
        <div class="nv-dcon-scen-head">
            <h2 class="nv-dcon-scen-title">Test Scenarios</h2>
            <span class="nv-dcon-scen-sub">Click a scenario to load the endpoint, payload JSON, and expected response.</span>
        </div>
        <div class="nv-dcon-scen-strip" id="nv-dcon-scen-strip" role="group" aria-label="Preset test scenarios">
            <?php foreach ($dconScenariosClient as $sc):
                $scTone = in_array($sc['tone'], ['good', 'warn', 'bad'], true) ? $sc['tone'] : 'good';
            ?>
                <button type="button" class="nv-dcon-scen-btn" data-dcon-scenario="<?= $dconEsc($sc['id']) ?>" aria-pressed="false">
                    <span class="nv-dcon-scen-dot is-<?= $dconEsc($scTone) ?>" aria-hidden="true"></span>
                    <span><?= $dconEsc($sc['label']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="nv-dcon-scen-hint" id="nv-dcon-scen-hint" hidden></div>
    </section>
    <?php endif; ?>

    <!-- 2. Two-Column Interactive Console -->
    <div class="nv-dcon-grid">

        <!-- Left: Request Builder Card -->
        <section class="nv-dcon-card" aria-label="API request builder">
            <div class="nv-dcon-card__head">
                <div>
                    <h2 class="nv-dcon-card__title">Request builder</h2>
                    <p class="nv-dcon-card__sub">Choose an endpoint, edit headers or JSON params, and send.</p>
                </div>
                <span class="nv-dcon-stat-chip" id="nv-dcon-route-chip">POST /api/developer/console/execute</span>
            </div>

            <div class="nv-dcon-card__body">

                <!-- Endpoint selector -->
                <div class="nv-dcon-field">
                    <label class="nv-dcon-label" for="nv-dcon-endpoint">Endpoint</label>
                    <div class="nv-dcon-ep-row">
                        <span class="nv-dcon-method is-get" id="nv-dcon-method-badge">GET</span>
                        <select class="nv-dcon-select nv-dcon-select--mono" id="nv-dcon-endpoint" aria-label="Select API endpoint">
                            <option value="catalogue.products">GET /v1/catalogue/products</option>
                            <option value="orders.create">POST /v1/orders</option>
                            <option value="orders.get">GET /v1/orders/{reference}</option>
                            <option value="recharge.lookup">POST /v1/recharge/lookup</option>
                            <option value="esim.plans">GET /v1/esim/plans</option>
                            <option value="bills.validate">POST /v1/bills/validate</option>
                            <option value="webhooks.list">GET /v1/webhooks</option>
                        </select>
                    </div>
                    <p class="nv-dcon-ep-desc" id="nv-dcon-ep-desc"></p>
                </div>

                <!-- API Key selector -->
                <div class="nv-dcon-field">
                    <label class="nv-dcon-label" for="nv-dcon-apikey">Authorization (Bearer key)</label>
                    <select class="nv-dcon-select nv-dcon-select--mono" id="nv-dcon-apikey" aria-label="Select sandbox API key">
                        <?php if (empty($dconApiKeysClient)): ?>
                            <option value="nv_test_sandbox_demo">nv_test_sandbox_demo (Active)</option>
                        <?php else: ?>
                            <?php foreach ($dconApiKeysClient as $k): ?>
                                <option value="<?= $dconEsc($k['prefix']) ?>">
                                    <?= $dconEsc($k['prefix']) ?> | <?= $dconEsc($k['label']) ?> (<?= $dconEsc($k['status']) ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Country / Scope quick-preset chips -->
                <div class="nv-dcon-field" id="nv-dcon-presets-wrap">
                    <span class="nv-dcon-label" id="nv-dcon-presets-label">Quick country presets</span>
                    <div class="nv-dcon-presets" id="nv-dcon-presets" role="group" aria-label="Quick parameter presets"></div>
                </div>

                <!-- Idempotency-Key row (POST endpoints only) -->
                <div class="nv-dcon-field" id="nv-dcon-idem-wrap" hidden>
                    <div class="nv-dcon-label-row">
                        <label class="nv-dcon-label" for="nv-dcon-idem">Idempotency-Key header</label>
                        <span class="nv-dcon-card__sub">Required for safe POST retries</span>
                    </div>
                    <div class="nv-dcon-idem-row">
                        <input
                            type="text"
                            class="nv-dcon-input nv-dcon-input--mono"
                            id="nv-dcon-idem"
                            autocomplete="off"
                            spellcheck="false"
                            placeholder="idem_..."
                        >
                        <button type="button" class="nv-dcon-mini-btn nv-dcon-mini-btn--tall" id="nv-dcon-idem-regen">
                            Regenerate
                        </button>
                    </div>
                </div>

                <!-- JSON body / query params editor -->
                <div class="nv-dcon-field">
                    <div class="nv-dcon-label-row">
                        <label class="nv-dcon-label" for="nv-dcon-body" id="nv-dcon-body-label">Query parameters (JSON)</label>
                        <div class="nv-dcon-actions-inline">
                            <button type="button" class="nv-dcon-mini-btn" id="nv-dcon-format">Format JSON</button>
                            <button type="button" class="nv-dcon-mini-btn" id="nv-dcon-reset">Reset sample</button>
                        </div>
                    </div>
                    <textarea
                        class="nv-dcon-textarea"
                        id="nv-dcon-body"
                        spellcheck="false"
                        autocomplete="off"
                        aria-describedby="nv-dcon-json-err"
                    ></textarea>
                    <p class="nv-dcon-json-err" id="nv-dcon-json-err" role="alert" hidden></p>
                </div>

                <!-- Primary Submit -->
                <div class="nv-dcon-submit-row">
                    <button type="button" class="nv-dcon-send-btn" id="nv-dcon-send">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="5 3 19 12 5 21 5 3"></polygon>
                        </svg>
                        <span>Send sandbox request</span>
                    </button>
                    <span class="nv-dcon-kbd-hint">Press <kbd>Ctrl</kbd>+<kbd>Enter</kbd> to send</span>
                </div>

            </div>
        </section>

        <!-- Right: Response & Code Snippets Card -->
        <section class="nv-dcon-card" aria-label="API response and code snippets">
            <div class="nv-dcon-card__head">
                <div>
                    <h2 class="nv-dcon-card__title">Response &amp; snippets</h2>
                    <p class="nv-dcon-card__sub">Live sandbox payload and copy-ready SDK code.</p>
                </div>
                <div class="nv-dcon-tabs" role="tablist" aria-label="Response view tabs">
                    <button type="button" class="nv-dcon-tab" role="tab" id="nv-dcon-tab-btn-response" aria-selected="true" aria-controls="nv-dcon-panel-response" data-dcon-tab="response">Response JSON</button>
                    <button type="button" class="nv-dcon-tab" role="tab" id="nv-dcon-tab-btn-curl" aria-selected="false" aria-controls="nv-dcon-panel-curl" data-dcon-tab="curl">cURL</button>
                    <button type="button" class="nv-dcon-tab" role="tab" id="nv-dcon-tab-btn-js" aria-selected="false" aria-controls="nv-dcon-panel-js" data-dcon-tab="js">JavaScript</button>
                    <button type="button" class="nv-dcon-tab" role="tab" id="nv-dcon-tab-btn-php" aria-selected="false" aria-controls="nv-dcon-panel-php" data-dcon-tab="php">PHP</button>
                </div>
            </div>

            <div class="nv-dcon-card__body">

                <!-- Tab 1: Response JSON -->
                <div class="nv-dcon-panel" role="tabpanel" id="nv-dcon-panel-response" aria-labelledby="nv-dcon-tab-btn-response" data-dcon-panel="response">
                    <div class="nv-dcon-res-meta">
                        <div class="nv-dcon-res-stats">
                            <span class="nv-dcon-status is-idle" id="nv-dcon-status-pill">Ready</span>
                            <span class="nv-dcon-stat-chip" id="nv-dcon-latency">0 ms</span>
                            <span class="nv-dcon-stat-chip" id="nv-dcon-bytes">0 B</span>
                        </div>
                        <button type="button" class="nv-dcon-mini-btn" id="nv-dcon-copy-response">Copy JSON</button>
                    </div>
                    <div class="nv-dcon-res-headers" id="nv-dcon-res-headers" hidden></div>
                    <div class="nv-dcon-pre-wrap">
                        <pre class="nv-dcon-pre" id="nv-dcon-response-pre"></pre>
                    </div>
                    <div class="nv-dcon-wh-preview" id="nv-dcon-wh-preview" hidden>
                        <div class="nv-dcon-wh-head">
                            <span class="nv-dcon-wh-title">
                                <span class="nv-dcon-status is-good" id="nv-dcon-wh-event">order.completed</span>
                                <span>Simulated async webhook</span>
                            </span>
                            <button type="button" class="nv-dcon-mini-btn" id="nv-dcon-wh-copy">Copy webhook</button>
                        </div>
                        <div class="nv-dcon-wh-sig" id="nv-dcon-wh-sig"></div>
                        <pre class="nv-dcon-wh-pre" id="nv-dcon-wh-pre"></pre>
                    </div>
                </div>

                <!-- Tab 2: cURL -->
                <div class="nv-dcon-panel" role="tabpanel" id="nv-dcon-panel-curl" aria-labelledby="nv-dcon-tab-btn-curl" data-dcon-panel="curl" hidden>
                    <div class="nv-dcon-snip-head">
                        <span><strong>cURL</strong> command (updates live)</span>
                        <button type="button" class="nv-dcon-mini-btn" data-dcon-copy-snip="curl">Copy</button>
                    </div>
                    <div class="nv-dcon-pre-wrap">
                        <pre class="nv-dcon-pre" id="nv-dcon-snip-curl"></pre>
                    </div>
                </div>

                <!-- Tab 3: JavaScript -->
                <div class="nv-dcon-panel" role="tabpanel" id="nv-dcon-panel-js" aria-labelledby="nv-dcon-tab-btn-js" data-dcon-panel="js" hidden>
                    <div class="nv-dcon-snip-head">
                        <span><strong>JavaScript</strong> fetch (updates live)</span>
                        <button type="button" class="nv-dcon-mini-btn" data-dcon-copy-snip="js">Copy</button>
                    </div>
                    <div class="nv-dcon-pre-wrap">
                        <pre class="nv-dcon-pre" id="nv-dcon-snip-js"></pre>
                    </div>
                </div>

                <!-- Tab 4: PHP -->
                <div class="nv-dcon-panel" role="tabpanel" id="nv-dcon-panel-php" aria-labelledby="nv-dcon-tab-btn-php" data-dcon-panel="php" hidden>
                    <div class="nv-dcon-snip-head">
                        <span><strong>PHP</strong> cURL (updates live)</span>
                        <button type="button" class="nv-dcon-mini-btn" data-dcon-copy-snip="php">Copy</button>
                    </div>
                    <div class="nv-dcon-pre-wrap">
                        <pre class="nv-dcon-pre" id="nv-dcon-snip-php"></pre>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <!-- 3. Session Request History Card -->
    <section class="nv-dcon-card" aria-label="Session request history">
        <div class="nv-dcon-card__head">
            <div>
                <h2 class="nv-dcon-card__title">Session request history</h2>
                <p class="nv-dcon-card__sub" id="nv-dcon-hist-sub">Stored in this browser tab session. Click Load to restore any request.</p>
            </div>
            <button type="button" class="nv-dcon-mini-btn" id="nv-dcon-hist-clear">Clear</button>
        </div>

        <div class="nv-dcon-hist-scroll" id="nv-dcon-hist-table-wrap" hidden>
            <table class="nv-dcon-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Status</th>
                        <th>Latency</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="nv-dcon-hist-tbody"></tbody>
            </table>
        </div>

        <div class="nv-dcon-empty" id="nv-dcon-hist-empty">
            No sandbox requests executed in this session yet. Send a request above to log it here.
        </div>
    </section>

</div>

<script>
(() => {
    'use strict';

    const BOOTSTRAP = <?= $dconBootstrapJson ?>;
    const HIST_KEY = 'nv_dev_console_hist_v1';
    const HIST_MAX = 40;
    const SANDBOX_API_BASE = String(BOOTSTRAP.apiBase || 'https://sandbox.api.nesvra.com');
    const PROD_API_BASE = String(BOOTSTRAP.prodApiBase || 'https://api.nesvra.com');
    const SCENARIOS = Array.isArray(BOOTSTRAP.scenarios) ? BOOTSTRAP.scenarios : [];
    const SCENARIO_MAP = {};
    SCENARIOS.forEach((sc) => { if (sc && sc.id) SCENARIO_MAP[sc.id] = sc; });
    const DEFAULT_CC = String(BOOTSTRAP.defaultCountry || 'NG').toUpperCase();
    const DATASETS = BOOTSTRAP.datasets || {};
    const GIFT_CARDS = Array.isArray(DATASETS.giftCards) ? DATASETS.giftCards : [];
    const TELECOM = (DATASETS.telecom && typeof DATASETS.telecom === 'object') ? DATASETS.telecom : {};
    const BILLS = Array.isArray(DATASETS.bills) ? DATASETS.bills : [];
    const ESIMS = Array.isArray(DATASETS.esims) ? DATASETS.esims : [];
    const WEBHOOKS = Array.isArray(DATASETS.webhooks) ? DATASETS.webhooks : [];
    let snippetEnv = 'sandbox';
    let activeScenarioId = '';
    let lastWebhookText = '';

    function currentSnippetBase() {
        return snippetEnv === 'production' ? PROD_API_BASE : SANDBOX_API_BASE;
    }

    // Safe HTML escaper
    function esc(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function genIdemKey() {
        const ts = Date.now().toString(36);
        const rand = Math.random().toString(36).slice(2, 10);
        return 'idem_' + ts + '_' + rand;
    }

    function firstSku() {
        return (GIFT_CARDS[0] && GIFT_CARDS[0].sku) ? GIFT_CARDS[0].sku : 'GC-AMZ-US';
    }

    function samplePhoneForCountry(cc) {
        const entry = TELECOM[String(cc || '').toUpperCase()];
        if (!entry) return '+2348035510912';
        const digits = String(entry.example || '').replace(/\D+/g, '');
        return String(entry.dial || '') + digits;
    }

    function sampleBillerForCountry(cc) {
        const code = String(cc || '').toUpperCase();
        const found = BILLS.find((b) => String(b.cc || '').toUpperCase() === code) || BILLS[0];
        return found ? String(found.slug) : 'ikedc';
    }

    const ENDPOINTS = {
        'catalogue.products': {
            key: 'catalogue.products',
            method: 'GET',
            path: '/v1/catalogue/products',
            desc: 'List gift cards, gaming vouchers, and digital products hydrated from the live platform catalogue.',
            presetType: 'country',
            sample: () => ({
                country: DEFAULT_CC,
                division: 'gift-cards',
                limit: 10,
            }),
        },
        'orders.create': {
            key: 'orders.create',
            method: 'POST',
            path: '/v1/orders',
            desc: 'Create a simulated sandbox order. Validates SKU and Idempotency-Key and returns a masked delivery code.',
            presetType: 'none',
            sample: () => ({
                sku: firstSku(),
                amount_usd: 50.00,
                recipient: 'buyer@nimbuslabs.example',
                reference: 'SBX-' + Math.random().toString(36).slice(2, 7).toUpperCase(),
            }),
        },
        'orders.get': {
            key: 'orders.get',
            method: 'GET',
            path: '/v1/orders/{reference}',
            desc: 'Retrieve status for an existing seed order (ORD-88241, ORD-88239, ORD-88235) or one created in this session.',
            presetType: 'none',
            sample: () => ({
                id: lastCreatedOrderId || 'ORD-88241',
            }),
        },
        'recharge.lookup': {
            key: 'recharge.lookup',
            method: 'POST',
            path: '/v1/recharge/lookup',
            desc: 'Auto-detect mobile carrier and available airtime/data ranges across 19 live telecom markets.',
            presetType: 'country',
            sample: () => ({
                country: DEFAULT_CC,
                phone: samplePhoneForCountry(DEFAULT_CC),
            }),
        },
        'esim.plans': {
            key: 'esim.plans',
            method: 'GET',
            path: '/v1/esim/plans',
            desc: 'Browse local country, regional, and global travel eSIM data plans from the live catalogue.',
            presetType: 'scope',
            sample: () => ({
                scope: 'regional',
                limit: 10,
            }),
        },
        'bills.validate': {
            key: 'bills.validate',
            method: 'POST',
            path: '/v1/bills/validate',
            desc: 'Validate a meter, smartcard, or customer reference against the live biller registry.',
            presetType: 'country',
            sample: () => ({
                biller_id: sampleBillerForCountry(DEFAULT_CC),
                country: DEFAULT_CC,
                reference: '04182736451',
            }),
        },
        'webhooks.list': {
            key: 'webhooks.list',
            method: 'GET',
            path: '/v1/webhooks',
            desc: 'Return configured webhook endpoints and masked signing secrets for this developer workspace.',
            presetType: 'none',
            sample: () => ({}),
        },
    };

    const COUNTRY_PRESETS = ['NG', 'GH', 'KE', 'GB', 'US'];
    const SCOPE_PRESETS = ['all', 'country', 'regional', 'global'];

    const SEED_ORDERS = {
        'ORD-88241': {
            id: 'ORD-88241',
            status: 'completed',
            environment: 'sandbox',
            sku: firstSku(),
            amount_usd: 50.00,
            charged_usd: 47.00,
            currency: 'USD',
            recipient: 'buyer@nimbuslabs.example',
            code_masked: 'AMZN-****-8F2K',
            delivered_at: '2026-11-25T14:18:02Z',
        },
        'ORD-88239': {
            id: 'ORD-88239',
            status: 'failed',
            environment: 'sandbox',
            sku: 'GC-PSN-GL',
            amount_usd: 50.00,
            charged_usd: 0.00,
            currency: 'USD',
            failure_code: 'provider_timeout',
            updated_at: '2026-11-25T13:58:19Z',
        },
        'ORD-88235': {
            id: 'ORD-88235',
            status: 'pending',
            environment: 'sandbox',
            sku: 'GC-NFX-GL',
            amount_usd: 30.00,
            charged_usd: 28.35,
            currency: 'USD',
            poll_after_seconds: 5,
            updated_at: '2026-11-25T12:49:10Z',
        },
    };

    const sessionOrders = {};
    const idempotencyCache = {};
    let lastCreatedOrderId = '';
    let activeTab = 'response';
    let lastResponseText = '';

    // DOM references
    const epSelect = document.getElementById('nv-dcon-endpoint');
    const methodBadge = document.getElementById('nv-dcon-method-badge');
    const epDescEl = document.getElementById('nv-dcon-ep-desc');
    const apiKeySelect = document.getElementById('nv-dcon-apikey');
    const presetsWrap = document.getElementById('nv-dcon-presets-wrap');
    const presetsLabel = document.getElementById('nv-dcon-presets-label');
    const presetsEl = document.getElementById('nv-dcon-presets');
    const idemWrap = document.getElementById('nv-dcon-idem-wrap');
    const idemInput = document.getElementById('nv-dcon-idem');
    const idemRegenBtn = document.getElementById('nv-dcon-idem-regen');
    const bodyLabel = document.getElementById('nv-dcon-body-label');
    const bodyArea = document.getElementById('nv-dcon-body');
    const jsonErrEl = document.getElementById('nv-dcon-json-err');
    const formatBtn = document.getElementById('nv-dcon-format');
    const resetBtn = document.getElementById('nv-dcon-reset');
    const sendBtn = document.getElementById('nv-dcon-send');

    const tabBtns = Array.from(document.querySelectorAll('[data-dcon-tab]'));
    const tabPanels = Array.from(document.querySelectorAll('[data-dcon-panel]'));
    const statusPill = document.getElementById('nv-dcon-status-pill');
    const latencyEl = document.getElementById('nv-dcon-latency');
    const bytesEl = document.getElementById('nv-dcon-bytes');
    const resHeadersEl = document.getElementById('nv-dcon-res-headers');
    const responsePre = document.getElementById('nv-dcon-response-pre');
    const copyRespBtn = document.getElementById('nv-dcon-copy-response');
    const whPreview = document.getElementById('nv-dcon-wh-preview');
    const whEventEl = document.getElementById('nv-dcon-wh-event');
    const whSigEl = document.getElementById('nv-dcon-wh-sig');
    const whPreEl = document.getElementById('nv-dcon-wh-pre');
    const whCopyBtn = document.getElementById('nv-dcon-wh-copy');
    const scenStrip = document.getElementById('nv-dcon-scen-strip');
    const scenHint = document.getElementById('nv-dcon-scen-hint');
    const envBtns = Array.from(document.querySelectorAll('[data-dcon-env]'));
    const baseHostEl = document.getElementById('nv-dcon-base-host');
    const envNoteEl = document.getElementById('nv-dcon-env-note');
    const envPillEl = document.getElementById('nv-dcon-env-pill');

    const snipCurlEl = document.getElementById('nv-dcon-snip-curl');
    const snipJsEl = document.getElementById('nv-dcon-snip-js');
    const snipPhpEl = document.getElementById('nv-dcon-snip-php');

    const histWrap = document.getElementById('nv-dcon-hist-table-wrap');
    const histBody = document.getElementById('nv-dcon-hist-tbody');
    const histEmpty = document.getElementById('nv-dcon-hist-empty');
    const histClearBtn = document.getElementById('nv-dcon-hist-clear');
    const histSub = document.getElementById('nv-dcon-hist-sub');

    function getEndpoint() {
        return ENDPOINTS[epSelect.value] || ENDPOINTS['catalogue.products'];
    }

    function notify(msg) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg);
        }
    }

    async function copyText(text, btn, doneLabel) {
        const orig = btn ? btn.textContent : '';
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(text);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            if (btn) {
                btn.textContent = doneLabel || 'Copied';
                setTimeout(() => { btn.textContent = orig; }, 1400);
            }
            notify('Copied to clipboard.');
        } catch (e) {
            notify('Copy failed. Please copy manually.');
        }
    }

    function byteLength(str) {
        try {
            if (typeof TextEncoder === 'function') {
                return new TextEncoder().encode(str).length;
            }
        } catch (e) {}
        return String(str || '').length;
    }

    function formatBytes(n) {
        if (n < 1024) return n + ' B';
        return (n / 1024).toFixed(1) + ' KB';
    }

    function parseJsonSafe(raw) {
        const trimmed = String(raw || '').trim();
        if (!trimmed) {
            return { ok: true, value: {}, error: '' };
        }
        try {
            const parsed = JSON.parse(trimmed);
            if (parsed === null || typeof parsed !== 'object' || Array.isArray(parsed)) {
                return { ok: false, value: null, error: 'JSON payload must be an object ({ ... }).' };
            }
            return { ok: true, value: parsed, error: '' };
        } catch (err) {
            return { ok: false, value: null, error: 'Invalid JSON: ' + (err && err.message ? err.message : 'syntax error') };
        }
    }

    function validateJsonInline() {
        const res = parseJsonSafe(bodyArea.value);
        if (res.ok) {
            bodyArea.classList.remove('is-invalid');
            jsonErrEl.hidden = true;
            jsonErrEl.textContent = '';
        } else {
            bodyArea.classList.add('is-invalid');
            jsonErrEl.hidden = false;
            jsonErrEl.textContent = res.error;
        }
        return res;
    }

    function resolveConcretePath(ep, params) {
        if (ep.key === 'orders.get') {
            const id = String((params && params.id) || 'ORD-88241').trim() || 'ORD-88241';
            return '/v1/orders/' + encodeURIComponent(id);
        }
        if (ep.method === 'GET' && params && typeof params === 'object') {
            const qs = [];
            Object.keys(params).forEach((k) => {
                const v = params[k];
                if (v === '' || v == null) return;
                if (ep.key === 'esim.plans' && k === 'scope' && String(v).toLowerCase() === 'all') return;
                qs.push(encodeURIComponent(k) + '=' + encodeURIComponent(String(v)));
            });
            return qs.length ? (ep.path + '?' + qs.join('&')) : ep.path;
        }
        return ep.path;
    }

    function renderPresets() {
        const ep = getEndpoint();
        if (ep.presetType === 'none') {
            presetsWrap.hidden = true;
            presetsEl.innerHTML = '';
            return;
        }

        const parsed = parseJsonSafe(bodyArea.value);
        const obj = parsed.ok ? parsed.value : {};
        presetsWrap.hidden = false;

        if (ep.presetType === 'country') {
            presetsLabel.textContent = 'Quick country presets';
            const currentCc = String(obj.country || '').toUpperCase();
            presetsEl.innerHTML = COUNTRY_PRESETS.map((cc) => {
                const active = currentCc === cc ? ' is-active' : '';
                return '<button type="button" class="nv-dcon-preset-chip' + active + '" data-preset-country="' + esc(cc) + '">' + esc(cc) + '</button>';
            }).join('');
        } else if (ep.presetType === 'scope') {
            presetsLabel.textContent = 'Quick eSIM scope presets';
            const currentScope = String(obj.scope || 'all').toLowerCase();
            presetsEl.innerHTML = SCOPE_PRESETS.map((sc) => {
                const active = currentScope === sc ? ' is-active' : '';
                return '<button type="button" class="nv-dcon-preset-chip' + active + '" data-preset-scope="' + esc(sc) + '">' + esc(sc) + '</button>';
            }).join('');
        }
    }

    function updateMethodBadge(method) {
        const m = String(method || 'GET').toUpperCase();
        methodBadge.textContent = m;
        methodBadge.className = 'nv-dcon-method ' + (m === 'POST' ? 'is-post' : 'is-get');
    }

    function applyEndpointUI(resetSample) {
        const ep = getEndpoint();
        updateMethodBadge(ep.method);
        epDescEl.textContent = ep.desc;

        const isPost = ep.method === 'POST';
        idemWrap.hidden = !isPost;
        if (isPost && !idemInput.value.trim()) {
            idemInput.value = genIdemKey();
        }
        bodyLabel.textContent = isPost ? 'Request body (JSON)' : 'Query / path parameters (JSON)';

        if (resetSample) {
            bodyArea.value = JSON.stringify(ep.sample(), null, 2);
        }

        validateJsonInline();
        renderPresets();
        updateSnippets();
    }

    function statusReason(code) {
        if (code === 200) return '200 OK';
        if (code === 201) return '201 Created';
        if (code === 202) return '202 Accepted';
        if (code === 402) return '402 Payment Required';
        if (code === 404) return '404 Not Found';
        if (code === 422) return '422 Unprocessable';
        if (code === 429) return '429 Too Many Requests';
        if (code >= 500) return code + ' Internal Server Error';
        return String(code);
    }

    function renderResponseHeaders(headersObj) {
        if (!resHeadersEl) return;
        const entries = headersObj && typeof headersObj === 'object'
            ? Object.entries(headersObj).filter(([, v]) => v !== '' && v != null)
            : [];
        if (!entries.length) {
            resHeadersEl.hidden = true;
            resHeadersEl.innerHTML = '';
            return;
        }
        resHeadersEl.hidden = false;
        resHeadersEl.innerHTML = entries.map(([k, v]) => (
            '<span class="nv-dcon-hdr-chip">' + esc(k) + ': ' + esc(v) + '</span>'
        )).join('');
    }

    function renderWebhookPreview(webhookObj) {
        if (!whPreview) return;
        if (!webhookObj || typeof webhookObj !== 'object') {
            whPreview.hidden = true;
            lastWebhookText = '';
            return;
        }
        const ts = Math.floor(Date.now() / 1000);
        const rawPayload = Object.assign({
            id: 'EVT-SBX-' + Math.floor(1000 + Math.random() * 8999),
            created_at: new Date().toISOString(),
        }, webhookObj);
        const text = JSON.stringify(rawPayload, null, 2);
        lastWebhookText = text;
        whPreview.hidden = false;
        if (whEventEl) {
            const evName = String(rawPayload.event || 'order.completed');
            whEventEl.textContent = evName;
            whEventEl.className = 'nv-dcon-status ' + (evName.indexOf('failed') !== -1 ? 'is-bad' : 'is-good');
        }
        if (whSigEl) {
            whSigEl.textContent = 'X-Nesvra-Timestamp: ' + ts + ' | X-Nesvra-Signature: hmac-sha256("' + ts + '.{raw_body}", whsec_...)';
        }
        if (whPreEl) {
            whPreEl.textContent = text;
        }
    }

    function setResponseView(statusCode, payloadObj, latencyMs, headersObj, webhookObj) {
        const text = JSON.stringify(payloadObj, null, 2);
        lastResponseText = text;
        responsePre.textContent = text;

        let cls = 'is-idle';
        if (statusCode >= 200 && statusCode < 300) cls = 'is-good';
        else if (statusCode >= 400 && statusCode < 500) cls = 'is-warn';
        else if (statusCode >= 500) cls = 'is-bad';

        statusPill.className = 'nv-dcon-status ' + cls;
        statusPill.textContent = statusReason(statusCode);
        latencyEl.textContent = String(Math.round(latencyMs)) + ' ms';
        bytesEl.textContent = formatBytes(byteLength(text));
        renderResponseHeaders(headersObj || null);
        renderWebhookPreview(webhookObj || null);
    }

    function setIdleResponse() {
        const preview = {
            info: 'Sandbox ready. Click "Send sandbox request" to execute against live hydrated platform data.',
            environment: 'sandbox',
            datasets_loaded: {
                gift_cards: GIFT_CARDS.length,
                telecom_countries: Object.keys(TELECOM).length,
                billers: BILLS.length,
                esim_plans: ESIMS.length,
                webhooks: WEBHOOKS.length,
            },
        };
        const text = JSON.stringify(preview, null, 2);
        lastResponseText = text;
        responsePre.textContent = text;
        statusPill.className = 'nv-dcon-status is-idle';
        statusPill.textContent = 'Ready';
        latencyEl.textContent = '0 ms';
        bytesEl.textContent = formatBytes(byteLength(text));
    }

    function escapeSingleShell(str) {
        return String(str).replace(/'/g, "'\\''");
    }

    function escapeSinglePhp(str) {
        return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
    }

    function updateSnippets() {
        const ep = getEndpoint();
        let apiKey = String(apiKeySelect.value || 'nv_test_sandbox_key');
        if (snippetEnv === 'production' && apiKey.indexOf('nv_test_') === 0) {
            apiKey = 'nv_live_your_live_key';
        }
        const idemKey = String(idemInput.value || '').trim();
        const parsed = parseJsonSafe(bodyArea.value);
        const params = parsed.ok ? parsed.value : {};
        const concretePath = resolveConcretePath(ep, params);
        const fullUrl = currentSnippetBase() + concretePath;
        const isPost = ep.method === 'POST';
        const bodyCompact = JSON.stringify(params);
        const bodyPretty = JSON.stringify(params, null, 2);

        // cURL
        const curlLines = [
            "curl -X " + ep.method + " '" + fullUrl + "' \\",
            "  -H 'Authorization: Bearer " + escapeSingleShell(apiKey) + "' \\",
            "  -H 'Accept: application/json'" + (isPost ? " \\" : ""),
        ];
        if (isPost) {
            curlLines.push("  -H 'Content-Type: application/json' \\");
            if (idemKey) {
                curlLines.push("  -H 'Idempotency-Key: " + escapeSingleShell(idemKey) + "' \\");
            }
            curlLines.push("  -d '" + escapeSingleShell(bodyCompact) + "'");
        }
        snipCurlEl.textContent = curlLines.join('\n');

        // JavaScript (fetch)
        const jsHeaders = [
            "    'Authorization': 'Bearer " + apiKey.replace(/'/g, "\\'") + "',",
            "    'Accept': 'application/json',",
        ];
        if (isPost) {
            jsHeaders.push("    'Content-Type': 'application/json',");
            if (idemKey) {
                jsHeaders.push("    'Idempotency-Key': '" + idemKey.replace(/'/g, "\\'") + "',");
            }
        }
        const jsLines = [
            "const response = await fetch('" + fullUrl + "', {",
            "  method: '" + ep.method + "',",
            "  headers: {",
            jsHeaders.join('\n'),
            "  },",
        ];
        if (isPost) {
            const indentedBody = bodyPretty.split('\n').map((l, i) => i === 0 ? l : '  ' + l).join('\n');
            jsLines.push("  body: JSON.stringify(" + indentedBody + "),");
        }
        jsLines.push("});");
        jsLines.push("");
        jsLines.push("const data = await response.json();");
        jsLines.push("console.log(response.status, data);");
        snipJsEl.textContent = jsLines.join('\n');

        // PHP (cURL)
        const phpHeaders = [
            "    'Authorization: Bearer " + escapeSinglePhp(apiKey) + "',",
            "    'Accept: application/json',",
        ];
        if (isPost) {
            phpHeaders.push("    'Content-Type: application/json',");
            if (idemKey) {
                phpHeaders.push("    'Idempotency-Key: " + escapeSinglePhp(idemKey) + "',");
            }
        }
        const phpLines = [
            "<?php",
            "$ch = curl_init('" + escapeSinglePhp(fullUrl) + "');",
            "curl_setopt_array($ch, [",
            "    CURLOPT_RETURNTRANSFER => true,",
            "    CURLOPT_CUSTOMREQUEST  => '" + ep.method + "',",
            "    CURLOPT_HTTPHEADER     => [",
            phpHeaders.join('\n').replace(/^    /gm, '        '),
            "    ],",
        ];
        if (isPost) {
            phpLines.push("    CURLOPT_POSTFIELDS     => '" + escapeSinglePhp(bodyCompact) + "',");
        }
        phpLines.push("]);");
        phpLines.push("$response = curl_exec($ch);");
        phpLines.push("$status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);");
        phpLines.push("curl_close($ch);");
        phpLines.push("");
        phpLines.push("$data = json_decode((string) $response, true);");
        snipPhpEl.textContent = phpLines.join('\n');
    }

    // Simulated contract engine hydrated with live PHP datasets
    function evaluateSandboxRequest(ep, rawBody, idemKey) {
        const parsed = parseJsonSafe(rawBody);
        if (!parsed.ok) {
            return {
                status: 422,
                body: {
                    error: {
                        code: 'invalid_json',
                        message: parsed.error,
                    },
                },
            };
        }

        const params = parsed.value;
        const reqId = 'REQ-SBX-' + Math.random().toString(36).slice(2, 8).toUpperCase();
        const nowIso = new Date().toISOString();

        // 1. GET /v1/catalogue/products
        if (ep.key === 'catalogue.products') {
            const countryFilter = String(params.country || '').trim().toUpperCase();
            const divisionFilter = String(params.division || '').trim().toLowerCase();
            const search = String(params.q || '').trim().toLowerCase();
            const limitRaw = parseInt(params.limit, 10);
            const limit = (!Number.isNaN(limitRaw) && limitRaw > 0) ? Math.min(limitRaw, 50) : 15;

            let items = GIFT_CARDS.slice();
            if (divisionFilter && divisionFilter !== 'all') {
                items = items.filter((it) => String(it.division || '').toLowerCase() === divisionFilter);
            }
            if (countryFilter) {
                items = items.filter((it) => {
                    const reg = String(it.region || '').toUpperCase();
                    return reg === 'GLOBAL' || reg === countryFilter || reg.indexOf(countryFilter) !== -1;
                });
            }
            if (search) {
                items = items.filter((it) => (
                    String(it.name || '').toLowerCase().indexOf(search) !== -1 ||
                    String(it.sku || '').toLowerCase().indexOf(search) !== -1 ||
                    String(it.brand || '').toLowerCase().indexOf(search) !== -1
                ));
            }

            return {
                status: 200,
                body: {
                    request_id: reqId,
                    environment: 'sandbox',
                    currency: 'USD',
                    filters: {
                        country: countryFilter || null,
                        division: divisionFilter || null,
                        q: search || null,
                        limit,
                    },
                    total_available: GIFT_CARDS.length,
                    count: Math.min(items.length, limit),
                    items: items.slice(0, limit),
                },
            };
        }

        // 2. POST /v1/orders
        if (ep.key === 'orders.create') {
            const scenarioTrigger = String(params.scenario || '').trim().toLowerCase();
            const trimmedIdem = String(idemKey || '').trim();
            if (!trimmedIdem) {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'missing_idempotency_key',
                            message: 'Header Idempotency-Key is required on POST /v1/orders.',
                        },
                    },
                };
            }

            // Deterministic scenario triggers for testing async, balance, rate limit, and timeout flows
            if (scenarioTrigger === 'pending') {
                const pendingId = 'ORD-SBX-202';
                const pendingOrder = {
                    request_id: reqId,
                    id: pendingId,
                    status: 'pending',
                    environment: 'sandbox',
                    sku: String(params.sku || 'GM-PSN-050').toUpperCase(),
                    amount_usd: Number(params.amount_usd || 50),
                    currency: 'USD',
                    recipient: String(params.recipient || 'sandbox-async@nimbuslabs.example'),
                    idempotency_key: trimmedIdem,
                    poll_url: '/v1/orders/' + pendingId,
                    poll_after_seconds: 5,
                    message: 'Accepted for asynchronous carrier fulfillment. Poll GET /v1/orders/' + pendingId + ' or wait for the order.completed webhook.',
                };
                sessionOrders[pendingId] = pendingOrder;
                lastCreatedOrderId = pendingId;
                return {
                    status: 202,
                    headers: { 'Retry-After': '5' },
                    webhook: (SCENARIO_MAP.pending_202 && SCENARIO_MAP.pending_202.webhook) || {
                        event: 'order.completed',
                        data: { order_id: pendingId, sku: pendingOrder.sku, status: 'completed' },
                    },
                    body: pendingOrder,
                };
            }

            if (scenarioTrigger === 'insufficient_balance') {
                return {
                    status: 402,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'insufficient_balance',
                            message: 'API wallet balance is insufficient to cover this order. Top up under Billing & Wallet and retry with a new Idempotency-Key.',
                            action_url: 'index.php?page=billing',
                        },
                    },
                };
            }

            if (scenarioTrigger === 'rate_limited') {
                return {
                    status: 429,
                    headers: { 'Retry-After': '4' },
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'rate_limited',
                            message: 'Rate limit exceeded for your workspace burst quota. Wait for Retry-After seconds and retry with exponential backoff.',
                            retry_after: 4,
                        },
                    },
                };
            }

            if (scenarioTrigger === 'provider_timeout') {
                const timeoutOrderId = 'ORD-SBX-500';
                return {
                    status: 500,
                    headers: {},
                    webhook: (SCENARIO_MAP.timeout_500 && SCENARIO_MAP.timeout_500.webhook) || {
                        event: 'order.failed',
                        data: { order_id: timeoutOrderId, reason: 'provider_timeout', refunded: true },
                    },
                    body: {
                        request_id: reqId,
                        order_id: timeoutOrderId,
                        error: {
                            code: 'provider_timeout',
                            message: 'Upstream supplier did not respond in time. Poll GET /v1/orders/' + timeoutOrderId + ' first before retrying with the same Idempotency-Key.',
                            poll_url: '/v1/orders/' + timeoutOrderId,
                            idempotency_key: trimmedIdem,
                        },
                    },
                };
            }

            const sku = String(params.sku || '').trim().toUpperCase();
            if (!sku) {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'missing_sku',
                            message: 'Field "sku" is required.',
                            sample_skus: GIFT_CARDS.slice(0, 4).map((g) => g.sku),
                        },
                    },
                };
            }

            const product = GIFT_CARDS.find((g) => String(g.sku || '').toUpperCase() === sku);
            if (!product && scenarioTrigger !== 'success') {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'unknown_sku',
                            message: 'SKU "' + sku + '" was not found in the active catalogue.',
                            sample_skus: GIFT_CARDS.slice(0, 5).map((g) => g.sku),
                        },
                    },
                };
            }

            const amountRaw = Number(params.amount_usd != null ? params.amount_usd : (product ? (product.price_from || 10) : 50));
            if (!Number.isFinite(amountRaw) || amountRaw <= 0) {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'invalid_amount',
                            message: 'Field "amount_usd" must be a positive number.',
                        },
                    },
                };
            }

            if (idempotencyCache[trimmedIdem]) {
                return {
                    status: 200,
                    headers: { 'Idempotent-Replay': 'true' },
                    webhook: null,
                    body: Object.assign({}, idempotencyCache[trimmedIdem], {
                        request_id: reqId,
                        idempotent_replay: true,
                    }),
                };
            }

            const orderId = scenarioTrigger === 'success'
                ? 'ORD-SBX-201'
                : ('ORD-SBX-' + Math.floor(10000 + Math.random() * 89999));
            const discountPct = product ? Number(product.discount || 0) : 4;
            const chargedUsd = Math.round(amountRaw * (1 - (discountPct / 100)) * 100) / 100;
            const prefix = product
                ? (String(product.brand || 'NSVR').replace(/[^A-Za-z0-9]/g, '').slice(0, 4).toUpperCase() || 'NSVR')
                : 'AMZN';
            const tail = Math.random().toString(36).slice(2, 6).toUpperCase();
            const orderObj = {
                request_id: reqId,
                id: orderId,
                status: 'completed',
                environment: 'sandbox',
                sku: product ? product.sku : sku,
                product_name: product ? product.name : 'Amazon Gift Card (Sandbox)',
                amount_usd: Math.round(amountRaw * 100) / 100,
                charged_usd: chargedUsd,
                currency: 'USD',
                recipient: String(params.recipient || 'sandbox@nimbuslabs.example'),
                reference: params.reference ? String(params.reference) : null,
                idempotency_key: trimmedIdem,
                code_masked: prefix + '-****-' + tail,
                delivery_estimate: (product && product.delivery_estimate) ? product.delivery_estimate : 'Instant sandbox delivery',
                delivered_at: nowIso,
            };

            idempotencyCache[trimmedIdem] = orderObj;
            sessionOrders[orderId] = orderObj;
            lastCreatedOrderId = orderId;

            return {
                status: 201,
                headers: {},
                webhook: (SCENARIO_MAP.happy_201 && SCENARIO_MAP.happy_201.webhook) || {
                    event: 'order.completed',
                    data: { order_id: orderId, sku: orderObj.sku, status: 'completed', amount_usd: orderObj.amount_usd },
                },
                body: orderObj,
            };
        }

        // 3. GET /v1/orders/{id}
        if (ep.key === 'orders.get') {
            const id = String(params.id || '').trim();
            if (!id) {
                return {
                    status: 422,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'missing_order_id',
                            message: 'Provide an order "id" (e.g. ORD-88241).',
                        },
                    },
                };
            }
            const found = sessionOrders[id] || SEED_ORDERS[id];
            if (!found) {
                return {
                    status: 404,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'order_not_found',
                            message: 'Order "' + id + '" was not found in this sandbox session.',
                            known_ids: Object.keys(SEED_ORDERS).concat(Object.keys(sessionOrders)).slice(0, 8),
                        },
                    },
                };
            }
            return {
                status: 200,
                body: Object.assign({ request_id: reqId }, found),
            };
        }

        // 4. POST /v1/recharge/lookup
        if (ep.key === 'recharge.lookup') {
            const cc = String(params.country || '').trim().toUpperCase();
            const market = TELECOM[cc];
            if (!market) {
                return {
                    status: 422,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'unsupported_country',
                            message: 'Country code "' + (cc || 'empty') + '" is not in the live telecom registry.',
                            supported_countries: Object.keys(TELECOM),
                        },
                    },
                };
            }

            const rawPhone = String(params.phone || '').trim();
            let digits = rawPhone.replace(/\D+/g, '');
            const dialDigits = String(market.dial || '').replace(/\D+/g, '');
            if (dialDigits && digits.indexOf(dialDigits) === 0) {
                digits = digits.slice(dialDigits.length);
            }
            digits = digits.replace(/^0+/, '');

            if (digits.length < 7) {
                return {
                    status: 422,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'invalid_phone',
                            message: 'Provide a valid phone number for ' + market.name + ' (example: ' + market.dial + ' ' + market.example + ').',
                        },
                    },
                };
            }

            let bestOp = null;
            let bestPrefix = '';
            (market.operators || []).forEach((op) => {
                (op.prefixes || []).forEach((pfx) => {
                    const cleanPfx = String(pfx).replace(/\D+/g, '');
                    if (cleanPfx && digits.indexOf(cleanPfx) === 0 && cleanPfx.length > bestPrefix.length) {
                        bestPrefix = cleanPfx;
                        bestOp = op;
                    }
                });
            });

            if (!bestOp) {
                return {
                    status: 200,
                    body: {
                        request_id: reqId,
                        environment: 'sandbox',
                        valid: false,
                        country: market.code,
                        dial_code: market.dial,
                        msisdn_normalized: market.dial + digits,
                        reason: 'Prefix did not match a known operator in ' + market.name + '.',
                        available_operators: (market.operators || []).map((o) => ({
                            id: o.id,
                            name: o.name,
                            prefixes: o.prefixes,
                        })),
                    },
                };
            }

            return {
                status: 200,
                body: {
                    request_id: reqId,
                    environment: 'sandbox',
                    valid: true,
                    country: market.code,
                    country_name: market.name,
                    currency: market.currency,
                    msisdn_normalized: market.dial + digits,
                    operator: {
                        id: bestOp.id,
                        name: bestOp.name,
                        matched_prefix: bestPrefix,
                        confidence: 0.99,
                        airtime: bestOp.airtime,
                        data_plans_count: bestOp.data_plans_count,
                    },
                },
            };
        }

        // 5. GET /v1/esim/plans
        if (ep.key === 'esim.plans') {
            const scope = String(params.scope || '').trim().toLowerCase();
            const target = String(params.target || '').trim().toUpperCase();
            const search = String(params.q || '').trim().toLowerCase();
            const limitRaw = parseInt(params.limit, 10);
            const limit = (!Number.isNaN(limitRaw) && limitRaw > 0) ? Math.min(limitRaw, 50) : 21;

            let plans = ESIMS.slice();
            if (scope && scope !== 'all') {
                plans = plans.filter((p) => String(p.scope || '').toLowerCase() === scope);
            }
            if (target) {
                plans = plans.filter((p) => String(p.target || '').toUpperCase() === target);
            }
            if (search) {
                plans = plans.filter((p) => (
                    String(p.name || '').toLowerCase().indexOf(search) !== -1 ||
                    String(p.destination || '').toLowerCase().indexOf(search) !== -1 ||
                    String(p.slug || '').toLowerCase().indexOf(search) !== -1
                ));
            }

            return {
                status: 200,
                body: {
                    request_id: reqId,
                    environment: 'sandbox',
                    currency: 'USD',
                    filters: {
                        scope: scope || 'all',
                        target: target || null,
                        q: search || null,
                        limit,
                    },
                    total_available: ESIMS.length,
                    count: Math.min(plans.length, limit),
                    items: plans.slice(0, limit),
                },
            };
        }

        // 6. POST /v1/bills/validate
        if (ep.key === 'bills.validate') {
            const billerId = String(params.biller_id || '').trim().toLowerCase();
            const reference = String(params.reference || '').trim();
            const biller = BILLS.find((b) => (
                String(b.slug || '').toLowerCase() === billerId ||
                String(b.brand_id || '').toLowerCase() === billerId
            ));

            if (!biller && billerId !== 'ikedc-ng') {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'unknown_biller',
                            message: 'Biller "' + (billerId || 'empty') + '" was not found in the live biller registry.',
                            sample_billers: BILLS.slice(0, 6).map((b) => ({ id: b.slug, country: b.cc, name: b.name })),
                        },
                    },
                };
            }

            if (reference.length < 8) {
                return {
                    status: 422,
                    headers: {},
                    webhook: null,
                    body: {
                        request_id: reqId,
                        error: {
                            code: 'validation_failed',
                            message: ((biller && biller.id_label) || 'Meter reference') + ' must be at least 11 digits for ' + ((biller && biller.name) || 'Ikeja Electric') + '.',
                            details: {
                                reference: 'Received "' + reference + '" (' + reference.length + ' chars). Expected 11 digits.',
                            },
                        },
                    },
                };
            }

            return {
                status: 200,
                body: {
                    request_id: reqId,
                    environment: 'sandbox',
                    valid: true,
                    biller: {
                        id: biller.slug,
                        name: biller.name,
                        category: biller.cat,
                        country: biller.cc,
                        id_label: biller.id_label,
                        fee_usd: biller.fee_usd,
                        verify_required: biller.verify_required,
                    },
                    reference,
                    customer_name: 'Sandbox Test Customer',
                    account_status: 'active',
                    currency: 'USD',
                    packages: biller.packages,
                },
            };
        }

        // 7. GET /v1/webhooks
        if (ep.key === 'webhooks.list') {
            const statusFilter = String(params.status || '').trim().toLowerCase();
            let list = WEBHOOKS.slice();
            if (statusFilter) {
                list = list.filter((w) => String(w.status || '').toLowerCase() === statusFilter);
            }
            const activeCount = list.filter((w) => String(w.status || '').toLowerCase() === 'active').length;
            return {
                status: 200,
                body: {
                    request_id: reqId,
                    environment: 'sandbox',
                    count: list.length,
                    active: activeCount,
                    items: list,
                },
            };
        }

        return {
            status: 404,
            body: {
                request_id: reqId,
                error: { code: 'endpoint_not_found', message: 'Endpoint is not registered.' },
            },
        };
    }

    // Session history persistence (sessionStorage)
    function loadHistory() {
        try {
            const raw = sessionStorage.getItem(HIST_KEY);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveHistory(items) {
        try {
            sessionStorage.setItem(HIST_KEY, JSON.stringify(items.slice(0, HIST_MAX)));
        } catch (e) {}
    }

    function formatTimeNow() {
        const d = new Date();
        const hh = String(d.getHours()).padStart(2, '0');
        const mm = String(d.getMinutes()).padStart(2, '0');
        const ss = String(d.getSeconds()).padStart(2, '0');
        return hh + ':' + mm + ':' + ss;
    }

    function renderHistory() {
        const items = loadHistory();
        if (!items.length) {
            histWrap.hidden = true;
            histEmpty.hidden = false;
            histBody.innerHTML = '';
            histSub.textContent = 'Stored in this browser tab session. Click Load to restore any request.';
            return;
        }

        histWrap.hidden = false;
        histEmpty.hidden = true;
        histSub.textContent = items.length + (items.length === 1 ? ' request' : ' requests') + ' recorded in this session.';

        histBody.innerHTML = items.map((entry, idx) => {
            const method = String(entry.method || 'GET').toUpperCase();
            const mCls = method === 'POST' ? 'is-post' : 'is-get';
            const status = Number(entry.status || 200);
            let sCls = 'is-idle';
            if (status >= 200 && status < 300) sCls = 'is-good';
            else if (status >= 400 && status < 500) sCls = 'is-warn';
            else if (status >= 500) sCls = 'is-bad';

            return (
                '<tr>' +
                    '<td class="nv-dcon-mono">' + esc(entry.time || '') + '</td>' +
                    '<td><span class="nv-dcon-method nv-dcon-method--sm ' + mCls + '">' + esc(method) + '</span></td>' +
                    '<td class="nv-dcon-path-cell">' + esc(entry.concretePath || entry.endpointKey || '') + '</td>' +
                    '<td><span class="nv-dcon-status ' + sCls + '">' + esc(statusReason(status)) + '</span></td>' +
                    '<td class="nv-dcon-mono">' + esc(String(entry.latencyMs || 0)) + ' ms</td>' +
                    '<td><button type="button" class="nv-dcon-mini-btn" data-hist-load="' + idx + '">Load</button></td>' +
                '</tr>'
            );
        }).join('');
    }

    function recordHistory(entry) {
        const items = loadHistory();
        items.unshift(entry);
        saveHistory(items);
        renderHistory();
    }

    function switchTab(tabName) {
        activeTab = tabName;
        tabBtns.forEach((btn) => {
            const selected = btn.dataset.dconTab === tabName;
            btn.setAttribute('aria-selected', selected ? 'true' : 'false');
        });
        tabPanels.forEach((panel) => {
            panel.hidden = panel.dataset.dconPanel !== tabName;
        });
    }

    async function executeRequest() {
        const ep = getEndpoint();
        const rawBody = bodyArea.value;
        const apiKey = String(apiKeySelect.value || '');
        const idemKey = String(idemInput.value || '').trim();
        const parsed = validateJsonInline();
        const concretePath = resolveConcretePath(ep, parsed.ok ? parsed.value : {});

        sendBtn.disabled = true;
        const t0 = (typeof performance === 'object' && performance.now) ? performance.now() : Date.now();

        // Strict API-key, app-status, and scope enforcement before executing any request
        const ENDPOINT_SCOPES = {
            'catalogue.products': 'catalogue.read',
            'orders.create':      'orders.write',
            'orders.get':         'orders.read',
            'recharge.lookup':    'recharge.write',
            'esim.plans':         'esim.read',
            'bills.validate':     'orders.write',
            'webhooks.list':      'webhooks.read',
        };
        const selectedKeyObj = (Array.isArray(BOOTSTRAP.apiKeys) ? BOOTSTRAP.apiKeys : []).find((k) => String(k.prefix || '') === apiKey) || null;
        const owningAppObj = selectedKeyObj
            ? (Array.isArray(BOOTSTRAP.apps) ? BOOTSTRAP.apps : []).find((a) => String(a.name || '').toLowerCase() === String(selectedKeyObj.app || '').toLowerCase()) || null
            : null;
        let authFailure = null;
        if (selectedKeyObj && String(selectedKeyObj.status || '').toLowerCase() === 'revoked') {
            authFailure = {
                status: 401,
                body: {
                    error: {
                        code: 'invalid_api_key',
                        message: 'This API key has been revoked and can no longer authenticate requests.',
                    },
                },
            };
        } else if (owningAppObj && String(owningAppObj.status || '').toLowerCase() === 'paused') {
            authFailure = {
                status: 403,
                body: {
                    error: {
                        code: 'app_paused',
                        message: `Application "${owningAppObj.name}" is paused. Resume it under Build > Apps.`,
                    },
                },
            };
        } else if (selectedKeyObj && ENDPOINT_SCOPES[ep.key]) {
            const reqScope = ENDPOINT_SCOPES[ep.key];
            const keyScopes = String(selectedKeyObj.scopes || '').split(',').map((s) => s.trim()).filter(Boolean);
            const appScopes = owningAppObj && Array.isArray(owningAppObj.scopes) ? owningAppObj.scopes : [];
            const merged = new Set(keyScopes.concat(appScopes));
            const okScope = merged.has(reqScope) || (reqScope === 'orders.read' && merged.has('orders.write'));
            if (!okScope) {
                authFailure = {
                    status: 403,
                    body: {
                        error: {
                            code: 'insufficient_scope',
                            message: `API key lacks required scope "${reqScope}" for ${ep.method} ${ep.path}.`,
                        },
                    },
                };
            }
        }

        let sim = authFailure || evaluateSandboxRequest(ep, rawBody, idemKey);
        const dispatchPayload = {
            endpoint_key: ep.key,
            method: ep.method,
            path: concretePath,
            api_key_prefix: apiKey,
            idempotency_key: ep.method === 'POST' ? idemKey : null,
            params: parsed.ok ? parsed.value : null,
            raw_body: rawBody,
        };

        try {
            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                const liveRes = await window.nvDevApi.dispatch('console.execute', dispatchPayload);
                if (liveRes && liveRes.mode === 'live' && liveRes.data && typeof liveRes.data === 'object') {
                    sim = {
                        status: Number(liveRes.status || liveRes.data.status || 200),
                        body: liveRes.data,
                    };
                }
            }
        } catch (err) {
            sim = {
                status: 500,
                body: {
                    error: {
                        code: 'sandbox_dispatch_error',
                        message: (err && err.message) ? err.message : 'Unable to execute sandbox request.',
                    },
                },
            };
        }

        const elapsed = ((typeof performance === 'object' && performance.now) ? performance.now() : Date.now()) - t0;
        const latencyMs = Math.max(42, Math.min(260, Math.round(elapsed + 48 + Math.random() * 92)));

        // Brief tactile delay so user perceives live execution
        await new Promise((resolve) => setTimeout(resolve, 110));

        setResponseView(sim.status, sim.body, latencyMs, sim.headers || null, sim.webhook || null);
        switchTab('response');

        // Auto-tick Get started milestones strictly from real successful responses
        if (window.nvDevEnvBar && typeof window.nvDevEnvBar.markProgress === 'function') {
            if (ep.key === 'catalogue.products' && Number(sim.status) === 200) {
                window.nvDevEnvBar.markProgress('step-catalogue');
            } else if (ep.key === 'orders.create' && (Number(sim.status) === 201 || Number(sim.status) === 202)) {
                window.nvDevEnvBar.markProgress('step-order');
            }
        }

        recordHistory({
            time: formatTimeNow(),
            endpointKey: ep.key,
            method: ep.method,
            concretePath,
            apiKey,
            idemKey: ep.method === 'POST' ? idemKey : '',
            rawBody,
            status: sim.status,
            latencyMs,
            headers: sim.headers || null,
            webhook: sim.webhook || null,
            responseBody: sim.body,
        });

        sendBtn.disabled = false;
    }

    // Event bindings
    epSelect.addEventListener('change', () => applyEndpointUI(true));
    apiKeySelect.addEventListener('change', updateSnippets);
    idemInput.addEventListener('input', updateSnippets);

    if (idemRegenBtn) {
        idemRegenBtn.addEventListener('click', () => {
            idemInput.value = genIdemKey();
            updateSnippets();
            notify('Generated a new Idempotency-Key.');
        });
    }

    bodyArea.addEventListener('input', () => {
        validateJsonInline();
        renderPresets();
        updateSnippets();
    });

    bodyArea.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            executeRequest();
        }
    });

    formatBtn.addEventListener('click', () => {
        const res = validateJsonInline();
        if (!res.ok) {
            notify('Fix JSON syntax errors before formatting.');
            return;
        }
        bodyArea.value = JSON.stringify(res.value, null, 2);
        updateSnippets();
    });

    resetBtn.addEventListener('click', () => {
        applyEndpointUI(true);
        notify('Sample payload restored.');
    });

    presetsEl.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;
        const ep = getEndpoint();
        const parsed = parseJsonSafe(bodyArea.value);
        const obj = parsed.ok ? Object.assign({}, parsed.value) : ep.sample();

        if (btn.dataset.presetCountry) {
            const cc = btn.dataset.presetCountry;
            obj.country = cc;
            if (ep.key === 'recharge.lookup') {
                obj.phone = samplePhoneForCountry(cc);
            } else if (ep.key === 'bills.validate') {
                obj.biller_id = sampleBillerForCountry(cc);
            }
        } else if (btn.dataset.presetScope) {
            obj.scope = btn.dataset.presetScope;
        }

        bodyArea.value = JSON.stringify(obj, null, 2);
        validateJsonInline();
        renderPresets();
        updateSnippets();
    });

    sendBtn.addEventListener('click', executeRequest);

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.dconTab || 'response'));
    });

    copyRespBtn.addEventListener('click', () => {
        copyText(lastResponseText || responsePre.textContent || '', copyRespBtn, 'Copied');
    });

    document.querySelectorAll('[data-dcon-copy-snip]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const kind = btn.dataset.dconCopySnip;
            const target = kind === 'curl' ? snipCurlEl : (kind === 'js' ? snipJsEl : snipPhpEl);
            copyText(target ? target.textContent : '', btn, 'Copied');
        });
    });

    histBody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-hist-load]');
        if (!btn) return;
        const idx = parseInt(btn.dataset.histLoad, 10);
        const items = loadHistory();
        const entry = items[idx];
        if (!entry || !ENDPOINTS[entry.endpointKey]) return;

        epSelect.value = entry.endpointKey;
        if (entry.apiKey) {
            const hasOpt = Array.from(apiKeySelect.options).some((o) => o.value === entry.apiKey);
            if (hasOpt) apiKeySelect.value = entry.apiKey;
        }
        applyEndpointUI(false);
        if (entry.idemKey) {
            idemInput.value = entry.idemKey;
        }
        bodyArea.value = String(entry.rawBody || '{}');
        validateJsonInline();
        renderPresets();
        updateSnippets();

        if (entry.responseBody) {
            setResponseView(Number(entry.status || 200), entry.responseBody, Number(entry.latencyMs || 0), entry.headers || null, entry.webhook || null);
            switchTab('response');
        }
        notify('Restored request from session history.');
        epSelect.focus();
    });

    if (whCopyBtn) {
        whCopyBtn.addEventListener('click', () => {
            copyText(lastWebhookText || (whPreEl ? whPreEl.textContent : ''), whCopyBtn, 'Copied');
        });
    }

    function applyScenario(scenarioId, autoSend) {
        const sc = SCENARIO_MAP[String(scenarioId || '')];
        if (!sc) return false;
        activeScenarioId = sc.id;

        const targetEpKey = String(sc.endpoint || '').toLowerCase().indexOf('bills/validate') !== -1
            ? 'bills.validate'
            : 'orders.create';
        if (ENDPOINTS[targetEpKey]) {
            epSelect.value = targetEpKey;
        }
        applyEndpointUI(false);
        if (targetEpKey === 'orders.create') {
            idemInput.value = genIdemKey();
        }
        bodyArea.value = JSON.stringify(sc.payload || {}, null, 2);
        validateJsonInline();
        renderPresets();
        updateSnippets();

        if (scenStrip) {
            scenStrip.querySelectorAll('[data-dcon-scenario]').forEach((b) => {
                const on = b.getAttribute('data-dcon-scenario') === sc.id;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }
        if (scenHint) {
            scenHint.hidden = false;
            scenHint.innerHTML = '<strong>' + esc(sc.label) + '</strong> ' +
                '<span>Expected HTTP <code>' + esc(sc.http) + '</code> via <code>' + esc(sc.trigger) + '</code>. ' +
                esc(sc.summary) + '</span>';
        }
        if (autoSend) {
            executeRequest();
        }
        return true;
    }

    if (scenStrip) {
        scenStrip.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dcon-scenario]');
            if (!btn) return;
            applyScenario(btn.getAttribute('data-dcon-scenario'), true);
        });
    }

    envBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextEnv = btn.getAttribute('data-dcon-env') === 'production' ? 'production' : 'sandbox';
            snippetEnv = nextEnv;
            envBtns.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
            if (baseHostEl) {
                baseHostEl.textContent = currentSnippetBase() + '/v1';
            }
            if (envPillEl) {
                envPillEl.textContent = nextEnv === 'production' ? 'Production snippets (sandbox exec)' : 'Sandbox environment';
            }
            if (envNoteEl) {
                envNoteEl.innerHTML = nextEnv === 'production'
                    ? '<span>Snippets target <code>https://api.nesvra.com/v1</code> with <code>nv_live_</code> keys. Console execution stays safely in sandbox mode.</span>'
                    : '<span>Key prefix: <code>nv_test_</code> (sandbox) vs <code>nv_live_</code> (production). Base URL toggle updates generated snippets only.</span>';
            }
            updateSnippets();
        });
    });

    histClearBtn.addEventListener('click', () => {
        try {
            sessionStorage.removeItem(HIST_KEY);
        } catch (e) {}
        renderHistory();
        notify('Session request history cleared.');
    });

    // Initialize
    idemInput.value = genIdemKey();
    const initEp = String(BOOTSTRAP.initialEndpoint || '');
    if (initEp && ENDPOINTS[initEp]) {
        epSelect.value = initEp;
    }
    applyEndpointUI(true);
    setIdleResponse();
    renderHistory();

    const initScenario = String(BOOTSTRAP.initialScenario || '');
    if (initScenario && SCENARIO_MAP[initScenario]) {
        applyScenario(initScenario, true);
    }
})();
</script>
