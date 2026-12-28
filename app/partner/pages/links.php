<?php

declare(strict_types=1);
/**
 * Partner Affiliate Links & Campaigns (app/partner/pages/links.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-plnk-*.
 */

$plnkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$plnkLinks    = nv_part_get_links();
$plnkCurrency = strtoupper((string) ($nvPartCurrency ?? ($nvPartCurMeta['code'] ?? 'USD')));
$plnkCurMeta  = is_array($nvPartCurMeta ?? null)
    ? $nvPartCurMeta
    : ['code' => $plnkCurrency, 'symbol' => '', 'rate' => 1.0, 'decimals' => 2];

$plnkReqSlug = strtolower(trim((string) ($requestedSlug ?? '')));
$plnkGetTab  = strtolower(trim((string) ($_GET['tab'] ?? '')));
$plnkInitialTab = ($plnkReqSlug === 'campaigns' || $plnkGetTab === 'campaigns') ? 'campaigns' : 'links';

$plnkDivisions = ['eSIM', 'Gift cards', 'Gaming', 'Airtime & Data', 'Digital products'];

// Aggregate campaigns server-side for instant SSR paint
$plnkCampaignMap = [];
foreach ($plnkLinks as $lnk) {
    $camp = trim((string) ($lnk['campaign'] ?? 'Unassigned campaign'));
    if ($camp === '') {
        $camp = 'Unassigned campaign';
    }
    if (!isset($plnkCampaignMap[$camp])) {
        $plnkCampaignMap[$camp] = [
            'name'        => $camp,
            'links'       => 0,
            'active'      => 0,
            'clicks'      => 0,
            'conversions' => 0,
            'earned_usd'  => 0.0,
        ];
    }
    $plnkCampaignMap[$camp]['links']++;
    if (strcasecmp((string) ($lnk['status'] ?? ''), 'Active') === 0) {
        $plnkCampaignMap[$camp]['active']++;
    }
    $plnkCampaignMap[$camp]['clicks']      += (int) ($lnk['clicks'] ?? 0);
    $plnkCampaignMap[$camp]['conversions'] += (int) ($lnk['conversions'] ?? 0);
    $plnkCampaignMap[$camp]['earned_usd']  += (float) ($lnk['earned_usd'] ?? 0.0);
}
$plnkCampaigns = array_values($plnkCampaignMap);
usort($plnkCampaigns, static fn(array $a, array $b): int => $b['earned_usd'] <=> $a['earned_usd']);

$plnkCountAll    = count($plnkLinks);
$plnkCountActive = count(array_filter($plnkLinks, static fn(array $l): bool => strcasecmp((string) ($l['status'] ?? ''), 'Active') === 0));
$plnkCountPaused = $plnkCountAll - $plnkCountActive;
$plnkCampCount   = count($plnkCampaigns);

$plnkStatusClass = static function (string $status): string {
    return strcasecmp(trim($status), 'Active') === 0 ? 'is-good' : 'is-warn';
};

// Whitelisted payload for live client-side filtering, toggling, creation & aggregation
$plnkPayload = [
    'initialTab' => $plnkInitialTab,
    'links'      => array_values(array_map(static fn(array $l): array => [
        'id'          => (string) ($l['id'] ?? ''),
        'code'        => (string) ($l['code'] ?? ''),
        'url'         => (string) ($l['url'] ?? ''),
        'campaign'    => (string) ($l['campaign'] ?? ''),
        'division'    => (string) ($l['division'] ?? 'eSIM'),
        'clicks'      => (int) ($l['clicks'] ?? 0),
        'conversions' => (int) ($l['conversions'] ?? 0),
        'earned_usd'  => (float) ($l['earned_usd'] ?? 0.0),
        'status'      => strcasecmp((string) ($l['status'] ?? 'Active'), 'Paused') === 0 ? 'Paused' : 'Active',
        'utm_source'  => (string) ($l['utm_source'] ?? ''),
        'utm_medium'  => (string) ($l['utm_medium'] ?? ''),
    ], $plnkLinks)),
    'currency'   => [
        'code'     => $plnkCurrency,
        'symbol'   => (string) ($plnkCurMeta['symbol'] ?? ''),
        'rate'     => (float) ($plnkCurMeta['rate'] ?? 1.0),
        'decimals' => (int) ($plnkCurMeta['decimals'] ?? 2),
    ],
];
$plnkJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-plnk {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-plnk-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-plnk-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-plnk-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-plnk-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 66ch;
}
.nv-plnk-head__cta {
    height: 42px;
    padding: 0 20px;
    white-space: nowrap;
}

/* Tabs */
.nv-plnk-tabs {
    margin-bottom: 0;
}

/* Panel visibility */
.nv-plnk-panel[hidden] {
    display: none;
}

/* Toolbar inside card header */
.nv-plnk-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card);
}
.nv-plnk-toolbar__left {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    flex: 1 1 360px;
    min-width: 0;
}
.nv-plnk-search {
    position: relative;
    flex: 1 1 240px;
    max-width: 340px;
    min-width: 190px;
}
.nv-plnk-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    pointer-events: none;
}
.nv-plnk-search input {
    width: 100%;
    height: 38px;
    padding: 0 13px 0 36px;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13px;
    transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease;
}
.nv-plnk-search input:focus {
    outline: none;
    background: var(--nv-card);
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-plnk-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}
.nv-plnk-fpill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 33px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    font-weight: 600;
    transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-plnk-fpill:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
    color: var(--nv-ink);
}
.nv-plnk-fpill.is-active {
    background: #151515;
    border-color: #151515;
    color: #fff;
}
html[data-theme="dark"] .nv-plnk-fpill.is-active {
    background: #ff8a00;
    border-color: #ff8a00;
    color: #fff;
}
.nv-plnk-fpill__cnt {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    font-size: 11px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.nv-plnk-fpill.is-active .nv-plnk-fpill__cnt {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

/* Campaign Filter Chip */
.nv-plnk-chipbar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-plnk-chipbar[hidden] {
    display: none;
}
.nv-plnk-campchip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 30px;
    padding: 0 6px 0 11px;
    border-radius: 999px;
    background: rgba(43, 91, 255, 0.1);
    border: 1px solid rgba(43, 91, 255, 0.26);
    color: var(--nv-brand-blue, #2b5bff);
    font-size: 12px;
    font-weight: 600;
}
html[data-theme="dark"] .nv-plnk-campchip {
    background: rgba(96, 165, 250, 0.16);
    border-color: rgba(147, 197, 253, 0.3);
    color: #93c5fd;
}
.nv-plnk-campchip button {
    display: grid;
    place-items: center;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    color: inherit;
    background: rgba(43, 91, 255, 0.12);
    transition: background-color .15s ease;
}
html[data-theme="dark"] .nv-plnk-campchip button {
    background: rgba(255, 255, 255, 0.12);
}
.nv-plnk-campchip button:hover {
    background: rgba(43, 91, 255, 0.24);
}
html[data-theme="dark"] .nv-plnk-campchip button:hover {
    background: rgba(255, 255, 255, 0.22);
}

/* Table cell helpers */
.nv-plnk-card .nv-table td,
.nv-plnk-card .nv-table th {
    padding-left: 12px;
    padding-right: 12px;
}
.nv-plnk-card .nv-table th:first-child,
.nv-plnk-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-plnk-card .nv-table th:last-child,
.nv-plnk-card .nv-table td:last-child {
    padding-right: 20px;
}
.nv-plnk-linkcell {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 180px;
}
.nv-plnk-linkcell__top {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}
.nv-plnk-code {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-plnk-campname {
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-muted);
}
.nv-plnk-url {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-brand-blue, #2b5bff);
    max-width: 280px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
html[data-theme="dark"] .nv-plnk-url {
    color: #93c5fd;
}
.nv-plnk-divtag {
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
.nv-plnk-activebadge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
.nv-plnk-activebadge.is-none {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}
.nv-plnk-num {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.nv-plnk-acts {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
.nv-plnk-actbtn {
    height: 31px;
    padding: 0 11px;
    font-size: 12px;
    white-space: nowrap;
}
.nv-plnk-actbtn svg {
    width: 13px;
    height: 13px;
}

/* Empty state */
.nv-plnk-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 48px 24px;
    gap: 10px;
}
.nv-plnk-empty[hidden] {
    display: none;
}
.nv-plnk-empty__ico {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
}
.nv-plnk-empty h3 {
    margin: 4px 0 0;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-plnk-empty p {
    margin: 0;
    font-size: 13px;
    color: var(--nv-muted);
    max-width: 38ch;
}

/* Campaigns toolbar note */
.nv-plnk-camphead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-plnk-camphead h2 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-plnk-camphead small {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    color: var(--nv-muted);
}

/* Create Link Modal */
.nv-plnk-modal {
    position: fixed;
    inset: 0;
    z-index: 125;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-plnk-modal[hidden] {
    display: none;
}
.nv-plnk-mbox {
    width: 100%;
    max-width: 520px;
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-plnk-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-plnk-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-plnk-mhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-plnk-mtitle {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-plnk-msub {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.nv-plnk-mclose {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    flex: none;
    transition: background-color .15s ease, color .15s ease;
}
.nv-plnk-mclose:hover {
    color: var(--nv-ink);
}
.nv-plnk-form {
    display: flex;
    flex-direction: column;
    gap: 13px;
    margin-top: 16px;
}
.nv-plnk-grid2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.nv-plnk-field label {
    display: block;
    margin-bottom: 5px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-plnk-field label span.nv-plnk-opt {
    font-weight: 500;
    color: var(--nv-muted);
    font-size: 11.5px;
}
.nv-plnk-input,
.nv-plnk-select {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13.5px;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-plnk-input:focus,
.nv-plnk-select:focus {
    outline: none;
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-plnk-slugwrap {
    display: flex;
    align-items: stretch;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    overflow: hidden;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-plnk-slugwrap:focus-within {
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-plnk-slugpref {
    display: inline-flex;
    align-items: center;
    padding: 0 10px 0 12px;
    background: var(--nv-card-2);
    border-right: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 12px;
    color: var(--nv-muted);
    white-space: nowrap;
}
.nv-plnk-slugwrap input {
    flex: 1;
    min-width: 0;
    height: 38px;
    padding: 0 11px;
    border: 0;
    background: transparent;
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 13px;
    outline: none;
}
.nv-plnk-preview {
    padding: 11px 13px;
    border-radius: 12px;
    border: 1px solid rgba(43, 91, 255, 0.22);
    background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-plnk-preview {
    border-color: rgba(147, 197, 253, 0.24);
    background: rgba(43, 91, 255, 0.14);
}
.nv-plnk-preview__lbl {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--nv-brand-blue, #2b5bff);
    margin-bottom: 4px;
}
html[data-theme="dark"] .nv-plnk-preview__lbl {
    color: #93c5fd;
}
.nv-plnk-preview__url {
    display: block;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
}
.nv-plnk-err {
    margin: 4px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}
.nv-plnk-mfoot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 6px;
}

@media (max-width: 720px) {
    .nv-plnk-title {
        font-size: 21px;
    }
    .nv-plnk-head__cta {
        width: 100%;
    }
    .nv-plnk-search {
        max-width: none;
        flex: 1 1 100%;
    }
    .nv-plnk-grid2 {
        grid-template-columns: 1fr;
    }
    .nv-plnk-acts {
        justify-content: flex-start;
        flex-wrap: wrap;
    }
}
</style>

<div class="nv-plnk" id="nv-plnk-page">
    <!-- Header -->
    <div class="nv-plnk-head" style="justify-content:flex-end">
        <button type="button" class="nv-pbtn nv-pbtn--add nv-plnk-head__cta" id="nv-plnk-open-create">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Create link
        </button>
    </div>

    <!-- Underline Tabs -->
    <div class="nv-tabs nv-plnk-tabs" role="tablist" aria-label="Links and campaigns views">
        <button
            type="button"
            id="nv-plnk-tab-links"
            role="tab"
            aria-controls="nv-plnk-panel-links"
            aria-selected="<?= $plnkInitialTab === 'links' ? 'true' : 'false' ?>"
            data-plnk-tab="links">
            Tracked links
            <span class="nv-tabs__badge" id="nv-plnk-badge-links"><?= $plnkCountAll ?></span>
        </button>
        <button
            type="button"
            id="nv-plnk-tab-campaigns"
            role="tab"
            aria-controls="nv-plnk-panel-campaigns"
            aria-selected="<?= $plnkInitialTab === 'campaigns' ? 'true' : 'false' ?>"
            data-plnk-tab="campaigns">
            Campaigns
            <span class="nv-tabs__badge" id="nv-plnk-badge-campaigns"><?= $plnkCampCount ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Panel 1: Tracked Links -->
    <section
        class="nv-card nv-card--flush nv-plnk-card nv-plnk-panel"
        id="nv-plnk-panel-links"
        role="tabpanel"
        aria-labelledby="nv-plnk-tab-links"
        <?= $plnkInitialTab === 'links' ? '' : 'hidden' ?>>

        <div class="nv-plnk-toolbar">
            <div class="nv-plnk-toolbar__left">
                <div class="nv-plnk-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input
                        type="search"
                        id="nv-plnk-search"
                        placeholder="Search code, URL, campaign, or division..."
                        aria-label="Search tracked links">
                </div>

                <div class="nv-plnk-filters" role="group" aria-label="Filter links by status">
                    <button type="button" class="nv-plnk-fpill is-active" data-plnk-status="all" aria-pressed="true">
                        All <span class="nv-plnk-fpill__cnt" data-plnk-cnt="all"><?= $plnkCountAll ?></span>
                    </button>
                    <button type="button" class="nv-plnk-fpill" data-plnk-status="Active" aria-pressed="false">
                        Active <span class="nv-plnk-fpill__cnt" data-plnk-cnt="Active"><?= $plnkCountActive ?></span>
                    </button>
                    <button type="button" class="nv-plnk-fpill" data-plnk-status="Paused" aria-pressed="false">
                        Paused <span class="nv-plnk-fpill__cnt" data-plnk-cnt="Paused"><?= $plnkCountPaused ?></span>
                    </button>
                </div>
            </div>

            <div class="nv-plnk-chipbar" id="nv-plnk-chipbar" hidden>
                <span class="nv-plnk-campchip">
                    <span>Campaign: <strong id="nv-plnk-chip-label"></strong></span>
                    <button type="button" id="nv-plnk-chip-clear" aria-label="Clear campaign filter">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </span>
            </div>
        </div>

        <div class="nv-table-wrap" id="nv-plnk-links-wrap">
            <table class="nv-table" id="nv-plnk-links-table">
                <thead>
                    <tr>
                        <th>Link / Campaign</th>
                        <th>Division</th>
                        <th class="is-right">Clicks</th>
                        <th class="is-right">Conversions</th>
                        <th class="is-right">Conv. %</th>
                        <th class="is-right">Earned</th>
                        <th>Status</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-plnk-links-tbody">
                    <?php foreach ($plnkLinks as $lnk):
                        $lId     = (string) ($lnk['id'] ?? '');
                        $lCode   = (string) ($lnk['code'] ?? '');
                        $lUrl    = (string) ($lnk['url'] ?? '');
                        $lCamp   = (string) ($lnk['campaign'] ?? '');
                        $lDiv    = (string) ($lnk['division'] ?? '');
                        $lClicks = (int) ($lnk['clicks'] ?? 0);
                        $lConv   = (int) ($lnk['conversions'] ?? 0);
                        $lRate   = $lClicks > 0 ? round(($lConv / $lClicks) * 100, 2) : 0.0;
                        $lEarn   = (float) ($lnk['earned_usd'] ?? 0.0);
                        $lStatus = strcasecmp((string) ($lnk['status'] ?? 'Active'), 'Paused') === 0 ? 'Paused' : 'Active';
                        $isAct   = ($lStatus === 'Active');
                    ?>
                        <tr data-plnk-id="<?= $plnkE($lId) ?>">
                            <td data-label="Link / Campaign">
                                <div class="nv-plnk-linkcell">
                                    <div class="nv-plnk-linkcell__top">
                                        <span class="nv-plnk-code"><?= $plnkE($lCode) ?></span>
                                        <span class="nv-plnk-campname"><?= $plnkE($lCamp) ?></span>
                                    </div>
                                    <span class="nv-plnk-url" title="<?= $plnkE($lUrl) ?>"><?= $plnkE($lUrl) ?></span>
                                </div>
                            </td>
                            <td data-label="Division">
                                <span class="nv-plnk-divtag"><?= $plnkE($lDiv) ?></span>
                            </td>
                            <td class="is-right nv-plnk-num" data-label="Clicks"><?= $plnkE(number_format($lClicks)) ?></td>
                            <td class="is-right nv-plnk-num" data-label="Conversions"><?= $plnkE(number_format($lConv)) ?></td>
                            <td class="is-right nv-plnk-num" data-label="Conv. %"><?= $plnkE(number_format($lRate, 2)) ?>%</td>
                            <td class="is-right nv-plnk-num" data-label="Earned"><b><?= $plnkE(nv_part_fmt($lEarn)) ?></b></td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $plnkE($plnkStatusClass($lStatus)) ?>"><?= $plnkE($lStatus) ?></span>
                            </td>
                            <td class="is-right" data-label="Actions">
                                <div class="nv-plnk-acts">
                                    <button
                                        type="button"
                                        class="nv-pbtn nv-pbtn--ghost nv-plnk-actbtn"
                                        data-plnk-copy="<?= $plnkE($lId) ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="9" y="9" width="13" height="13" rx="2"/>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                        </svg>
                                        Copy
                                    </button>
                                    <button
                                        type="button"
                                        class="nv-pbtn nv-pbtn--ghost nv-plnk-actbtn"
                                        data-plnk-toggle="<?= $plnkE($lId) ?>">
                                        <?= $isAct ? 'Pause' : 'Resume' ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-plnk-empty" id="nv-plnk-links-empty" hidden>
            <span class="nv-plnk-empty__ico" aria-hidden="true">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                </svg>
            </span>
            <h3>No matching tracked links</h3>
            <p>Adjust your search query, status filter, or campaign filter to view other affiliate links.</p>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-plnk-reset-filters" style="height:34px;padding:0 14px;margin-top:4px">Reset filters</button>
        </div>
    </section>

    <!-- Panel 2: Campaigns Rollup -->
    <section
        class="nv-card nv-card--flush nv-plnk-card nv-plnk-panel"
        id="nv-plnk-panel-campaigns"
        role="tabpanel"
        aria-labelledby="nv-plnk-tab-campaigns"
        <?= $plnkInitialTab === 'campaigns' ? '' : 'hidden' ?>>

        <div class="nv-plnk-camphead">
            <div>
                <h2>Campaign rollup</h2>
                <small>Aggregated live from all tracked links sharing a campaign name.</small>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table" id="nv-plnk-camps-table">
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th class="is-right">Links</th>
                        <th class="is-right">Clicks</th>
                        <th class="is-right">Conversions</th>
                        <th class="is-right">Conv. %</th>
                        <th class="is-right">Earned</th>
                        <th>Active links</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-plnk-camps-tbody">
                    <?php foreach ($plnkCampaigns as $camp):
                        $cName   = (string) $camp['name'];
                        $cLinks  = (int) $camp['links'];
                        $cActive = (int) $camp['active'];
                        $cClicks = (int) $camp['clicks'];
                        $cConv   = (int) $camp['conversions'];
                        $cRate   = $cClicks > 0 ? round(($cConv / $cClicks) * 100, 2) : 0.0;
                        $cEarn   = (float) $camp['earned_usd'];
                    ?>
                        <tr>
                            <td data-label="Campaign"><b><?= $plnkE($cName) ?></b></td>
                            <td class="is-right nv-plnk-num" data-label="Links"><?= $plnkE(number_format($cLinks)) ?></td>
                            <td class="is-right nv-plnk-num" data-label="Clicks"><?= $plnkE(number_format($cClicks)) ?></td>
                            <td class="is-right nv-plnk-num" data-label="Conversions"><?= $plnkE(number_format($cConv)) ?></td>
                            <td class="is-right nv-plnk-num" data-label="Conv. %"><?= $plnkE(number_format($cRate, 2)) ?>%</td>
                            <td class="is-right nv-plnk-num" data-label="Earned"><b><?= $plnkE(nv_part_fmt($cEarn)) ?></b></td>
                            <td data-label="Active links">
                                <span class="nv-plnk-activebadge<?= $cActive === 0 ? ' is-none' : '' ?>"><?= $plnkE($cActive . ' of ' . $cLinks . ' active') ?></span>
                            </td>
                            <td class="is-right" data-label="Action">
                                <button
                                    type="button"
                                    class="nv-pbtn nv-pbtn--ghost nv-plnk-actbtn"
                                    data-plnk-view-camp="<?= $plnkE($cName) ?>">
                                    View links
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create Tracked Link Modal -->
<div class="nv-plnk-modal" id="nv-plnk-modal" role="dialog" aria-modal="true" aria-labelledby="nv-plnk-mtitle" hidden>
    <div class="nv-plnk-mbox">
        <div class="nv-plnk-minner">
            <div class="nv-plnk-mhead">
                <div>
                    <h2 class="nv-plnk-mtitle" id="nv-plnk-mtitle">Create tracked link</h2>
                    <p class="nv-plnk-msub">Build a short NESVRA referral URL attributed to your partner account.</p>
                </div>
                <button type="button" class="nv-plnk-mclose" id="nv-plnk-modal-close" aria-label="Close modal">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form class="nv-plnk-form" id="nv-plnk-create-form" novalidate>
                <div class="nv-plnk-field">
                    <label for="nv-plnk-in-campaign">Campaign name</label>
                    <input
                        type="text"
                        id="nv-plnk-in-campaign"
                        class="nv-plnk-input"
                        list="nv-plnk-campaign-list"
                        placeholder="e.g. Travel blog eSIM"
                        required>
                    <datalist id="nv-plnk-campaign-list">
                        <?php foreach ($plnkCampaigns as $camp): ?>
                            <option value="<?= $plnkE($camp['name']) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <p class="nv-plnk-err" id="nv-plnk-err-campaign" hidden></p>
                </div>

                <div class="nv-plnk-grid2">
                    <div class="nv-plnk-field">
                        <label for="nv-plnk-in-division">Product division</label>
                        <select id="nv-plnk-in-division" class="nv-plnk-select">
                            <?php foreach ($plnkDivisions as $div): ?>
                                <option value="<?= $plnkE($div) ?>"><?= $plnkE($div) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="nv-plnk-field">
                        <label for="nv-plnk-in-slug">Custom slug</label>
                        <div class="nv-plnk-slugwrap">
                            <span class="nv-plnk-slugpref">/r/</span>
                            <input
                                type="text"
                                id="nv-plnk-in-slug"
                                placeholder="coral-promo"
                                autocomplete="off"
                                required>
                        </div>
                        <p class="nv-plnk-err" id="nv-plnk-err-slug" hidden></p>
                    </div>
                </div>

                <div class="nv-plnk-grid2">
                    <div class="nv-plnk-field">
                        <label for="nv-plnk-in-utm-source">UTM source <span class="nv-plnk-opt">(optional)</span></label>
                        <input
                            type="text"
                            id="nv-plnk-in-utm-source"
                            class="nv-plnk-input"
                            placeholder="e.g. newsletter">
                    </div>

                    <div class="nv-plnk-field">
                        <label for="nv-plnk-in-utm-medium">UTM medium <span class="nv-plnk-opt">(optional)</span></label>
                        <input
                            type="text"
                            id="nv-plnk-in-utm-medium"
                            class="nv-plnk-input"
                            placeholder="e.g. social">
                    </div>
                </div>

                <div class="nv-plnk-preview" aria-live="polite">
                    <span class="nv-plnk-preview__lbl">Live preview URL</span>
                    <span class="nv-plnk-preview__url" id="nv-plnk-preview-url">https://nesvra.co/r/your-slug</span>
                </div>

                <div class="nv-plnk-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-plnk-cancel" style="height:39px;padding:0 16px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-plnk-submit" style="height:39px;padding:0 18px">Create &amp; copy URL</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const boot = <?= json_encode($plnkPayload, $plnkJsonFlags) ?>;
    const links = Array.isArray(boot.links) ? boot.links.slice() : [];
    const cur = boot.currency || { code: 'USD', symbol: '', rate: 1, decimals: 2 };

    const tabLinksBtn = document.getElementById('nv-plnk-tab-links');
    const tabCampsBtn = document.getElementById('nv-plnk-tab-campaigns');
    const panelLinks = document.getElementById('nv-plnk-panel-links');
    const panelCamps = document.getElementById('nv-plnk-panel-campaigns');
    const badgeLinks = document.getElementById('nv-plnk-badge-links');
    const badgeCamps = document.getElementById('nv-plnk-badge-campaigns');

    const linksTbody = document.getElementById('nv-plnk-links-tbody');
    const linksWrap = document.getElementById('nv-plnk-links-wrap');
    const linksEmpty = document.getElementById('nv-plnk-links-empty');
    const campsTbody = document.getElementById('nv-plnk-camps-tbody');

    const searchInput = document.getElementById('nv-plnk-search');
    const statusBtns = Array.from(document.querySelectorAll('[data-plnk-status]'));
    const resetBtn = document.getElementById('nv-plnk-reset-filters');
    const chipBar = document.getElementById('nv-plnk-chipbar');
    const chipLabel = document.getElementById('nv-plnk-chip-label');
    const chipClear = document.getElementById('nv-plnk-chip-clear');

    const modal = document.getElementById('nv-plnk-modal');
    const openCreateBtn = document.getElementById('nv-plnk-open-create');
    const closeCreateBtn = document.getElementById('nv-plnk-modal-close');
    const cancelCreateBtn = document.getElementById('nv-plnk-cancel');
    const createForm = document.getElementById('nv-plnk-create-form');
    const inCampaign = document.getElementById('nv-plnk-in-campaign');
    const inDivision = document.getElementById('nv-plnk-in-division');
    const inSlug = document.getElementById('nv-plnk-in-slug');
    const inUtmSource = document.getElementById('nv-plnk-in-utm-source');
    const inUtmMedium = document.getElementById('nv-plnk-in-utm-medium');
    const previewUrlEl = document.getElementById('nv-plnk-preview-url');
    const errCampaign = document.getElementById('nv-plnk-err-campaign');
    const errSlug = document.getElementById('nv-plnk-err-slug');
    const submitBtn = document.getElementById('nv-plnk-submit');
    const campaignDatalist = document.getElementById('nv-plnk-campaign-list');

    let activeTab = boot.initialTab === 'campaigns' ? 'campaigns' : 'links';
    let statusFilter = 'all';
    let campaignFilter = '';
    let searchQuery = '';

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

    function fmtPct(conv, clicks) {
        const c = Number(clicks || 0);
        if (c <= 0) return '0.00%';
        return ((Number(conv || 0) / c) * 100).toFixed(2) + '%';
    }

    function toast(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function copyText(text, msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.copy === 'function') {
            window.nvPartnerUi.copy(text, msg);
        } else {
            toast(msg);
        }
    }

    function sanitizeSlug(raw) {
        return String(raw || '')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function buildPreviewUrl() {
        const slug = sanitizeSlug(inSlug ? inSlug.value : '') || 'your-slug';
        const base = 'https://nesvra.co/r/' + slug;
        const params = new URLSearchParams();
        const src = inUtmSource ? inUtmSource.value.trim() : '';
        const med = inUtmMedium ? inUtmMedium.value.trim() : '';
        if (src) params.set('utm_source', src);
        if (med) params.set('utm_medium', med);
        const qs = params.toString();
        return qs ? (base + '?' + qs) : base;
    }

    function updatePreview() {
        if (previewUrlEl) previewUrlEl.textContent = buildPreviewUrl();
    }

    function repositionTabLine() {
        const bar = tabLinksBtn ? tabLinksBtn.closest('.nv-tabs') : null;
        if (!bar) return;
        const line = bar.querySelector('.nv-tabs__line');
        const on = activeTab === 'campaigns' ? tabCampsBtn : tabLinksBtn;
        if (!line || !on) return;
        const br = bar.getBoundingClientRect();
        const er = on.getBoundingClientRect();
        if (er.width > 0) {
            line.style.width = er.width + 'px';
            line.style.transform = 'translate3d(' + (er.left - br.left + bar.scrollLeft) + 'px, 0, 0)';
            line.style.opacity = '1';
        }
    }

    function setTab(tabName) {
        activeTab = tabName === 'campaigns' ? 'campaigns' : 'links';
        if (tabLinksBtn) tabLinksBtn.setAttribute('aria-selected', activeTab === 'links' ? 'true' : 'false');
        if (tabCampsBtn) tabCampsBtn.setAttribute('aria-selected', activeTab === 'campaigns' ? 'true' : 'false');
        if (panelLinks) panelLinks.hidden = activeTab !== 'links';
        if (panelCamps) panelCamps.hidden = activeTab !== 'campaigns';
        requestAnimationFrame(repositionTabLine);
        window.dispatchEvent(new Event('resize'));
    }

    function aggregateCampaigns() {
        const map = new Map();
        links.forEach((lnk) => {
            const name = String(lnk.campaign || 'Unassigned campaign').trim() || 'Unassigned campaign';
            if (!map.has(name)) {
                map.set(name, { name, links: 0, active: 0, clicks: 0, conversions: 0, earned_usd: 0 });
            }
            const g = map.get(name);
            g.links += 1;
            if (String(lnk.status || '').toLowerCase() === 'active') g.active += 1;
            g.clicks += Number(lnk.clicks || 0);
            g.conversions += Number(lnk.conversions || 0);
            g.earned_usd += Number(lnk.earned_usd || 0);
        });
        return Array.from(map.values()).sort((a, b) => b.earned_usd - a.earned_usd);
    }

    function updateCountersAndDatalist(camps) {
        const total = links.length;
        const active = links.filter((l) => String(l.status || '').toLowerCase() === 'active').length;
        const paused = total - active;

        const cAll = document.querySelector('[data-plnk-cnt="all"]');
        const cAct = document.querySelector('[data-plnk-cnt="Active"]');
        const cPau = document.querySelector('[data-plnk-cnt="Paused"]');
        if (cAll) cAll.textContent = String(total);
        if (cAct) cAct.textContent = String(active);
        if (cPau) cPau.textContent = String(paused);
        if (badgeLinks) badgeLinks.textContent = String(total);
        if (badgeCamps) badgeCamps.textContent = String(camps.length);

        if (campaignDatalist) {
            campaignDatalist.textContent = '';
            camps.forEach((c) => {
                const opt = document.createElement('option');
                opt.value = c.name;
                campaignDatalist.appendChild(opt);
            });
        }
    }

    function renderLinksTable() {
        if (!linksTbody) return;
        const q = searchQuery.trim().toLowerCase();
        const filtered = links.filter((l) => {
            if (statusFilter !== 'all' && l.status !== statusFilter) return false;
            if (campaignFilter && l.campaign !== campaignFilter) return false;
            if (q) {
                const hay = [l.code, l.url, l.campaign, l.division, l.id].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        linksTbody.textContent = '';
        filtered.forEach((l) => {
            const tr = document.createElement('tr');
            tr.setAttribute('data-plnk-id', l.id);

            // Col 1: Link / Campaign
            const tdLink = document.createElement('td');
            tdLink.setAttribute('data-label', 'Link / Campaign');
            const wrap = document.createElement('div');
            wrap.className = 'nv-plnk-linkcell';
            const top = document.createElement('div');
            top.className = 'nv-plnk-linkcell__top';
            const codeEl = document.createElement('span');
            codeEl.className = 'nv-plnk-code';
            codeEl.textContent = l.code;
            const campEl = document.createElement('span');
            campEl.className = 'nv-plnk-campname';
            campEl.textContent = l.campaign;
            top.appendChild(codeEl);
            top.appendChild(campEl);
            const urlEl = document.createElement('span');
            urlEl.className = 'nv-plnk-url';
            urlEl.title = l.url;
            urlEl.textContent = l.url;
            wrap.appendChild(top);
            wrap.appendChild(urlEl);
            tdLink.appendChild(wrap);

            // Col 2: Division
            const tdDiv = document.createElement('td');
            tdDiv.setAttribute('data-label', 'Division');
            const divTag = document.createElement('span');
            divTag.className = 'nv-plnk-divtag';
            divTag.textContent = l.division;
            tdDiv.appendChild(divTag);

            // Col 3: Clicks
            const tdClk = document.createElement('td');
            tdClk.className = 'is-right nv-plnk-num';
            tdClk.setAttribute('data-label', 'Clicks');
            tdClk.textContent = fmtNum(l.clicks);

            // Col 4: Conversions
            const tdCnv = document.createElement('td');
            tdCnv.className = 'is-right nv-plnk-num';
            tdCnv.setAttribute('data-label', 'Conversions');
            tdCnv.textContent = fmtNum(l.conversions);

            // Col 5: Conv %
            const tdRate = document.createElement('td');
            tdRate.className = 'is-right nv-plnk-num';
            tdRate.setAttribute('data-label', 'Conv. %');
            tdRate.textContent = fmtPct(l.conversions, l.clicks);

            // Col 6: Earned
            const tdEarn = document.createElement('td');
            tdEarn.className = 'is-right nv-plnk-num';
            tdEarn.setAttribute('data-label', 'Earned');
            const earnB = document.createElement('b');
            earnB.textContent = fmtMoney(l.earned_usd);
            tdEarn.appendChild(earnB);

            // Col 7: Status
            const tdStatus = document.createElement('td');
            tdStatus.setAttribute('data-label', 'Status');
            const pill = document.createElement('span');
            const isAct = l.status === 'Active';
            pill.className = 'nv-pill ' + (isAct ? 'is-good' : 'is-warn');
            pill.textContent = l.status;
            tdStatus.appendChild(pill);

            // Col 8: Actions
            const tdAct = document.createElement('td');
            tdAct.className = 'is-right';
            tdAct.setAttribute('data-label', 'Actions');
            const acts = document.createElement('div');
            acts.className = 'nv-plnk-acts';

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'nv-pbtn nv-pbtn--ghost nv-plnk-actbtn';
            copyBtn.setAttribute('data-plnk-copy', l.id);
            copyBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>Copy';

            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'nv-pbtn nv-pbtn--ghost nv-plnk-actbtn';
            toggleBtn.setAttribute('data-plnk-toggle', l.id);
            toggleBtn.textContent = isAct ? 'Pause' : 'Resume';

            acts.appendChild(copyBtn);
            acts.appendChild(toggleBtn);
            tdAct.appendChild(acts);

            tr.appendChild(tdLink);
            tr.appendChild(tdDiv);
            tr.appendChild(tdClk);
            tr.appendChild(tdCnv);
            tr.appendChild(tdRate);
            tr.appendChild(tdEarn);
            tr.appendChild(tdStatus);
            tr.appendChild(tdAct);
            linksTbody.appendChild(tr);
        });

        const hasRows = filtered.length > 0;
        if (linksWrap) linksWrap.hidden = !hasRows;
        if (linksEmpty) linksEmpty.hidden = hasRows;

        if (chipBar && chipLabel) {
            chipBar.hidden = !campaignFilter;
            chipLabel.textContent = campaignFilter;
        }

        // Notify universal pagination engine in dashboard.js to recount
        window.dispatchEvent(new Event('resize'));
    }

    function renderCampaignsTable(camps) {
        if (!campsTbody) return;
        campsTbody.textContent = '';
        camps.forEach((c) => {
            const tr = document.createElement('tr');

            const tdName = document.createElement('td');
            tdName.setAttribute('data-label', 'Campaign');
            const b = document.createElement('b');
            b.textContent = c.name;
            tdName.appendChild(b);

            const tdCount = document.createElement('td');
            tdCount.className = 'is-right nv-plnk-num';
            tdCount.setAttribute('data-label', 'Links');
            tdCount.textContent = fmtNum(c.links);

            const tdClk = document.createElement('td');
            tdClk.className = 'is-right nv-plnk-num';
            tdClk.setAttribute('data-label', 'Clicks');
            tdClk.textContent = fmtNum(c.clicks);

            const tdCnv = document.createElement('td');
            tdCnv.className = 'is-right nv-plnk-num';
            tdCnv.setAttribute('data-label', 'Conversions');
            tdCnv.textContent = fmtNum(c.conversions);

            const tdRate = document.createElement('td');
            tdRate.className = 'is-right nv-plnk-num';
            tdRate.setAttribute('data-label', 'Conv. %');
            tdRate.textContent = fmtPct(c.conversions, c.clicks);

            const tdEarn = document.createElement('td');
            tdEarn.className = 'is-right nv-plnk-num';
            tdEarn.setAttribute('data-label', 'Earned');
            const eb = document.createElement('b');
            eb.textContent = fmtMoney(c.earned_usd);
            tdEarn.appendChild(eb);

            const tdActBadge = document.createElement('td');
            tdActBadge.setAttribute('data-label', 'Active links');
            const badge = document.createElement('span');
            badge.className = 'nv-plnk-activebadge' + (c.active === 0 ? ' is-none' : '');
            badge.textContent = c.active + ' of ' + c.links + ' active';
            tdActBadge.appendChild(badge);

            const tdBtn = document.createElement('td');
            tdBtn.className = 'is-right';
            tdBtn.setAttribute('data-label', 'Action');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-pbtn nv-pbtn--ghost nv-plnk-actbtn';
            btn.setAttribute('data-plnk-view-camp', c.name);
            btn.textContent = 'View links';
            tdBtn.appendChild(btn);

            tr.appendChild(tdName);
            tr.appendChild(tdCount);
            tr.appendChild(tdClk);
            tr.appendChild(tdCnv);
            tr.appendChild(tdRate);
            tr.appendChild(tdEarn);
            tr.appendChild(tdActBadge);
            tr.appendChild(tdBtn);
            campsTbody.appendChild(tr);
        });
    }

    function refreshAll() {
        const camps = aggregateCampaigns();
        updateCountersAndDatalist(camps);
        renderLinksTable();
        renderCampaignsTable(camps);
    }

    function openModal() {
        if (!modal) return;
        if (errCampaign) { errCampaign.hidden = true; errCampaign.textContent = ''; }
        if (errSlug) { errSlug.hidden = true; errSlug.textContent = ''; }
        modal.hidden = false;
        updatePreview();
        if (inCampaign) setTimeout(() => inCampaign.focus(), 40);
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
    }

    // Event bindings: Tabs
    if (tabLinksBtn) tabLinksBtn.addEventListener('click', () => setTab('links'));
    if (tabCampsBtn) tabCampsBtn.addEventListener('click', () => setTab('campaigns'));

    // Event bindings: Status pills
    statusBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            statusFilter = btn.getAttribute('data-plnk-status') || 'all';
            statusBtns.forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            renderLinksTable();
        });
    });

    // Event bindings: Search & chip clear
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchQuery = searchInput.value || '';
            renderLinksTable();
        });
    }
    if (chipClear) {
        chipClear.addEventListener('click', () => {
            campaignFilter = '';
            renderLinksTable();
        });
    }
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            searchQuery = '';
            statusFilter = 'all';
            campaignFilter = '';
            if (searchInput) searchInput.value = '';
            statusBtns.forEach((b) => {
                const on = b.getAttribute('data-plnk-status') === 'all';
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            renderLinksTable();
        });
    }

    // Event delegation: Tracked links actions (Copy / Pause / Resume)
    if (linksTbody) {
        linksTbody.addEventListener('click', async (ev) => {
            const copyBtn = ev.target.closest('[data-plnk-copy]');
            if (copyBtn) {
                const id = copyBtn.getAttribute('data-plnk-copy');
                const item = links.find((l) => l.id === id);
                if (item) copyText(item.url, 'Copied tracking URL for ' + item.code + '.');
                return;
            }
            const toggleBtn = ev.target.closest('[data-plnk-toggle]');
            if (toggleBtn) {
                const id = toggleBtn.getAttribute('data-plnk-toggle');
                const item = links.find((l) => l.id === id);
                if (!item) return;
                const nextStatus = item.status === 'Active' ? 'Paused' : 'Active';
                toggleBtn.disabled = true;
                try {
                    const res = window.nvPartnerApi
                        ? await window.nvPartnerApi.dispatch('links.toggle', { id: item.id, code: item.code, status: nextStatus })
                        : { ok: true };
                    if (res && res.ok === false) {
                        toggleBtn.disabled = false;
                        toast(res.error || 'Could not update link status.');
                        return;
                    }
                    item.status = nextStatus;
                    refreshAll();
                    toast('Link ' + item.code + ' is now ' + nextStatus + '.');
                } catch (err) {
                    toggleBtn.disabled = false;
                    toast('Network error. Please try again.');
                }
            }
        });
    }

    // Event delegation: Campaigns "View links"
    if (campsTbody) {
        campsTbody.addEventListener('click', (ev) => {
            const viewBtn = ev.target.closest('[data-plnk-view-camp]');
            if (!viewBtn) return;
            campaignFilter = viewBtn.getAttribute('data-plnk-view-camp') || '';
            statusFilter = 'all';
            searchQuery = '';
            if (searchInput) searchInput.value = '';
            statusBtns.forEach((b) => {
                const on = b.getAttribute('data-plnk-status') === 'all';
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            setTab('links');
            renderLinksTable();
        });
    }

    // Modal controls
    if (openCreateBtn) openCreateBtn.addEventListener('click', openModal);
    if (closeCreateBtn) closeCreateBtn.addEventListener('click', closeModal);
    if (cancelCreateBtn) cancelCreateBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (ev) => {
            if (ev.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    if (inSlug) inSlug.addEventListener('input', updatePreview);
    if (inUtmSource) inUtmSource.addEventListener('input', updatePreview);
    if (inUtmMedium) inUtmMedium.addEventListener('input', updatePreview);

    // Create link submission
    if (createForm) {
        createForm.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            if (errCampaign) { errCampaign.hidden = true; errCampaign.textContent = ''; }
            if (errSlug) { errSlug.hidden = true; errSlug.textContent = ''; }

            const campaign = inCampaign ? inCampaign.value.trim() : '';
            const division = inDivision ? inDivision.value : 'eSIM';
            const rawSlug = inSlug ? inSlug.value : '';
            const slug = sanitizeSlug(rawSlug);
            const utmSource = inUtmSource ? inUtmSource.value.trim() : '';
            const utmMedium = inUtmMedium ? inUtmMedium.value.trim() : '';

            let valid = true;
            if (!campaign) {
                if (errCampaign) { errCampaign.textContent = 'Enter a campaign name.'; errCampaign.hidden = false; }
                valid = false;
            }
            if (!slug || slug.length < 3) {
                if (errSlug) { errSlug.textContent = 'Use at least 3 letters or numbers for the slug.'; errSlug.hidden = false; }
                valid = false;
            } else if (links.some((l) => l.code.toLowerCase() === slug || l.url.toLowerCase().includes('/r/' + slug))) {
                if (errSlug) { errSlug.textContent = 'That slug is already in use. Choose another.'; errSlug.hidden = false; }
                valid = false;
            }
            if (!valid) return;

            const finalUrl = buildPreviewUrl();
            const payload = {
                campaign,
                division,
                slug,
                code: slug,
                url: finalUrl,
                utm_source: utmSource,
                utm_medium: utmMedium,
            };

            if (submitBtn) submitBtn.disabled = true;
            try {
                const res = window.nvPartnerApi
                    ? await window.nvPartnerApi.dispatch('links.create', payload)
                    : { ok: true };
                if (res && res.ok === false) {
                    if (res.fieldErrors && res.fieldErrors.campaign && errCampaign) {
                        errCampaign.textContent = res.fieldErrors.campaign;
                        errCampaign.hidden = false;
                    }
                    if (res.fieldErrors && res.fieldErrors.slug && errSlug) {
                        errSlug.textContent = res.fieldErrors.slug;
                        errSlug.hidden = false;
                    }
                    toast(res.error || 'Could not create tracking link.');
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }

                const serverItem = res && res.data && typeof res.data === 'object' ? (res.data.link || res.data) : null;
                const newId = (serverItem && serverItem.id)
                    ? String(serverItem.id)
                    : ('AFL-' + (100 + links.length + 1 + Math.floor(Math.random() * 8)));

                links.unshift({
                    id: newId,
                    code: (serverItem && serverItem.code) ? String(serverItem.code) : slug,
                    url: (serverItem && serverItem.url) ? String(serverItem.url) : finalUrl,
                    campaign,
                    division,
                    clicks: 0,
                    conversions: 0,
                    earned_usd: 0,
                    status: 'Active',
                    utm_source: utmSource,
                    utm_medium: utmMedium,
                });

                createForm.reset();
                updatePreview();
                closeModal();
                campaignFilter = '';
                statusFilter = 'all';
                searchQuery = '';
                if (searchInput) searchInput.value = '';
                statusBtns.forEach((b) => {
                    const on = b.getAttribute('data-plnk-status') === 'all';
                    b.classList.toggle('is-active', on);
                    b.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
                setTab('links');
                refreshAll();
                copyText(finalUrl, 'Created link and copied URL to clipboard.');
            } catch (err) {
                toast('Network error. Please try again.');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // Initial render sync (respects initial tab from PHP)
    setTab(activeTab);
    requestAnimationFrame(repositionTabLine);
    window.addEventListener('resize', repositionTabLine);
    refreshAll();
})();
</script>
