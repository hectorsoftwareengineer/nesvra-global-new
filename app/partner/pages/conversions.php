<?php

declare(strict_types=1);
/**
 * Partner Attributed Conversions (app/partner/pages/conversions.php)
 * Strictly privacy-safe: masked order_ref only, zero customer PII.
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pcnv-*.
 */

$pcnvE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pcnvConversions = nv_part_get_conversions();
$pcnvRates       = function_exists('nv_part_get_commission_rates') ? nv_part_get_commission_rates() : [];
$pcnvCurrency    = strtoupper((string) ($nvPartCurrency ?? ($nvPartCurMeta['code'] ?? 'USD')));
$pcnvCurMeta     = is_array($nvPartCurMeta ?? null)
    ? $nvPartCurMeta
    : ['code' => $pcnvCurrency, 'symbol' => '', 'rate' => 1.0, 'decimals' => 2];

// Map division -> refund hold window days from single source of truth
$pcnvHoldMap = [];
foreach ($pcnvRates as $r) {
    $dKey = strtolower(trim((string) ($r['division'] ?? '')));
    if ($dKey !== '') {
        $pcnvHoldMap[$dKey] = (int) ($r['hold_days'] ?? 14);
    }
}
$pcnvGetHoldDays = static function (string $division) use ($pcnvHoldMap): int {
    $key = strtolower(trim($division));
    return $pcnvHoldMap[$key] ?? 14;
};

// Sort newest first by UTC timestamp
usort($pcnvConversions, static fn(array $a, array $b): int => strcmp((string) ($b['date_utc'] ?? ''), (string) ($a['date_utc'] ?? '')));

// Counts & reconciled summary totals
$pcnvCounts = [
    'all'      => count($pcnvConversions),
    'Approved' => 0,
    'Pending'  => 0,
    'Reversed' => 0,
];
$pcnvApprovedUsd = 0.0;
$pcnvPendingUsd  = 0.0;
$pcnvReversedUsd = 0.0;

foreach ($pcnvConversions as $c) {
    $st = ucfirst(strtolower(trim((string) ($c['status'] ?? 'Pending'))));
    if (isset($pcnvCounts[$st])) {
        $pcnvCounts[$st]++;
    }
    $comm = (float) ($c['commission_usd'] ?? 0.0);
    if ($st === 'Approved') {
        $pcnvApprovedUsd += $comm;
    } elseif ($st === 'Pending') {
        $pcnvPendingUsd += $comm;
    } elseif ($st === 'Reversed') {
        $pcnvReversedUsd += $comm;
    }
}

$pcnvStatusClass = static function (string $status): string {
    $s = strtolower(trim($status));
    if ($s === 'approved') {
        return 'is-good';
    }
    if ($s === 'reversed') {
        return 'is-bad';
    }
    return 'is-warn';
};

// Pre-render safe flag SVGs keyed by flag code for the Inspect modal
$pcnvFlagSvgs = [];
foreach ($pcnvConversions as $c) {
    $fk = strtolower(trim((string) ($c['flag'] ?? 'us')));
    if ($fk !== '' && !isset($pcnvFlagSvgs[$fk])) {
        $pcnvFlagSvgs[$fk] = nv_part_flag_svg($fk);
    }
}

// Whitelisted privacy-safe payload (strictly NO customer name, email, or phone)
$pcnvSafeRows = array_values(array_map(static function (array $c) use ($pcnvGetHoldDays): array {
    $div = (string) ($c['division'] ?? '');
    $st  = ucfirst(strtolower(trim((string) ($c['status'] ?? 'Pending'))));
    if (!in_array($st, ['Approved', 'Pending', 'Reversed'], true)) {
        $st = 'Pending';
    }
    return [
        'id'             => (string) ($c['id'] ?? ''),
        'order_ref'      => (string) ($c['order_ref'] ?? ''),
        'country'        => (string) ($c['country'] ?? ''),
        'flag'           => strtolower(trim((string) ($c['flag'] ?? 'us'))),
        'division'       => $div,
        'link_id'        => (string) ($c['link_id'] ?? ''),
        'campaign'       => (string) ($c['campaign'] ?? ''),
        'order_usd'      => (float) ($c['order_usd'] ?? 0.0),
        'rate_pct'       => (float) ($c['rate_pct'] ?? 0.0),
        'commission_usd' => (float) ($c['commission_usd'] ?? 0.0),
        'status'         => $st,
        'date_utc'       => (string) ($c['date_utc'] ?? ''),
        'hold_days'      => $pcnvGetHoldDays($div),
    ];
}, $pcnvConversions));

$pcnvPayload = [
    'rows'     => $pcnvSafeRows,
    'flags'    => $pcnvFlagSvgs,
    'currency' => [
        'code'     => $pcnvCurrency,
        'symbol'   => (string) ($pcnvCurMeta['symbol'] ?? ''),
        'rate'     => (float) ($pcnvCurMeta['rate'] ?? 1.0),
        'decimals' => (int) ($pcnvCurMeta['decimals'] ?? 2),
    ],
];
$pcnvJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pcnv {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pcnv-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pcnv-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-pcnv-title-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.nv-pcnv-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pcnv-privacy {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 24px;
    padding: 0 10px;
    border-radius: 999px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}
.nv-pcnv-privacy svg {
    width: 12px;
    height: 12px;
}
.nv-pcnv-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pcnv-head__cta {
    height: 42px;
    padding: 0 20px;
    white-space: nowrap;
}

/* Compact Reconciled Summary Strip */
.nv-pcnv-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}
.nv-pcnv-stat {
    display: flex;
    flex-direction: column;
    gap: 5px;
    padding: 15px 18px;
    border-radius: 16px;
    background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    min-width: 0;
}
.nv-pcnv-stat span {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}
.nv-pcnv-stat b {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    line-height: 1.15;
}
.nv-pcnv-stat small {
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-pcnv-stat.is-good b { color: var(--nv-good); }
.nv-pcnv-stat.is-warn b { color: var(--nv-warn); }

/* Toolbar */
.nv-pcnv-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card);
}
.nv-pcnv-search {
    position: relative;
    flex: 1 1 260px;
    max-width: 360px;
    min-width: 200px;
}
.nv-pcnv-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    pointer-events: none;
}
.nv-pcnv-search input {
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
.nv-pcnv-search input:focus {
    outline: none;
    background: var(--nv-card);
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-pcnv-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}
.nv-pcnv-fpill {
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
.nv-pcnv-fpill:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
    color: var(--nv-ink);
}
.nv-pcnv-fpill.is-active {
    background: #151515;
    border-color: #151515;
    color: #fff;
}
html[data-theme="dark"] .nv-pcnv-fpill.is-active {
    background: #ff8a00;
    border-color: #ff8a00;
    color: #fff;
}
.nv-pcnv-fpill__cnt {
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
.nv-pcnv-fpill.is-active .nv-pcnv-fpill__cnt {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

/* Table */
.nv-pcnv-card .nv-table td,
.nv-pcnv-card .nv-table th {
    padding-left: 11px;
    padding-right: 11px;
}
.nv-pcnv-card .nv-table th:first-child,
.nv-pcnv-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-pcnv-card .nv-table th:last-child,
.nv-pcnv-card .nv-table td:last-child {
    padding-right: 20px;
}
.nv-pcnv-ref {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pcnv-submeta {
    display: block;
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-pcnv-market {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.nv-pcnv-divtag {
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
.nv-pcnv-num {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.nv-pcnv-date {
    font-size: 12.5px;
    color: var(--nv-ink-2);
    white-space: nowrap;
}
.nv-pcnv-date small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-top: 1px;
}
.nv-pcnv-inspectbtn {
    height: 31px;
    padding: 0 11px;
    font-size: 12px;
    white-space: nowrap;
}

/* Empty state */
.nv-pcnv-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 48px 24px;
    gap: 10px;
}
.nv-pcnv-empty[hidden] {
    display: none;
}
.nv-pcnv-empty__ico {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
}
.nv-pcnv-empty h3 {
    margin: 4px 0 0;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pcnv-empty p {
    margin: 0;
    font-size: 13px;
    color: var(--nv-muted);
    max-width: 38ch;
}

/* Inspect Attribution Modal */
.nv-pcnv-modal {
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
.nv-pcnv-modal[hidden] {
    display: none;
}
.nv-pcnv-mbox {
    width: 100%;
    max-width: 520px;
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-pcnv-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-pcnv-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.nv-pcnv-mhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-pcnv-mrefline {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pcnv-mtitle {
    margin: 0;
    font-family: var(--nv-mono);
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pcnv-msub {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-pcnv-mclose {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    flex: none;
    transition: color .15s ease;
}
.nv-pcnv-mclose:hover {
    color: var(--nv-ink);
}

.nv-pcnv-dl {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
.nv-pcnv-kv {
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    min-width: 0;
}
.nv-pcnv-kv span {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
    margin-bottom: 4px;
}
.nv-pcnv-kv strong {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-word;
}
.nv-pcnv-kv--full {
    grid-column: 1 / -1;
}
.nv-pcnv-calc {
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.22);
    background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-pcnv-calc {
    border-color: rgba(147, 197, 253, 0.24);
    background: rgba(43, 91, 255, 0.14);
}
.nv-pcnv-calc__lbl {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--nv-brand-blue, #2b5bff);
    margin-bottom: 6px;
}
html[data-theme="dark"] .nv-pcnv-calc__lbl {
    color: #93c5fd;
}
.nv-pcnv-calc__eq {
    font-family: var(--nv-mono);
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-pcnv-hold {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    font-size: 12.5px;
    line-height: 1.48;
    border: 1px solid transparent;
}
.nv-pcnv-hold svg {
    width: 17px;
    height: 17px;
    flex: none;
    margin-top: 1px;
}
.nv-pcnv-hold.is-good {
    background: var(--nv-good-soft);
    color: var(--nv-good);
    border-color: rgba(22, 163, 74, 0.24);
}
.nv-pcnv-hold.is-warn {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    border-color: rgba(245, 158, 11, 0.28);
}
.nv-pcnv-hold.is-bad {
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    border-color: rgba(220, 38, 38, 0.24);
}
.nv-pcnv-hold strong {
    display: block;
    font-weight: 700;
    margin-bottom: 2px;
}
.nv-pcnv-mfoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.nv-pcnv-piinote {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: var(--nv-muted);
}

@media (max-width: 1040px) {
    .nv-pcnv-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 720px) {
    .nv-pcnv-title {
        font-size: 21px;
    }
    .nv-pcnv-head__cta {
        width: 100%;
    }
    .nv-pcnv-search {
        max-width: none;
        flex: 1 1 100%;
    }
    .nv-pcnv-dl {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 480px) {
    .nv-pcnv-stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="nv-pcnv" id="nv-pcnv-page">
    <!-- Header -->
    <div class="nv-pcnv-head" style="align-items:center">
        <span class="nv-pcnv-privacy">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Privacy-safe (masked refs)
        </span>
        <button type="button" class="nv-pbtn nv-pbtn--add nv-pcnv-head__cta" id="nv-pcnv-export">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export CSV
        </button>
    </div>

    <!-- Reconciled Summary Strip -->
    <section class="nv-pcnv-stats" aria-label="Conversion status totals">
        <article class="nv-pcnv-stat">
            <span>Total attributed</span>
            <b><?= $pcnvE(number_format($pcnvCounts['all'])) ?></b>
            <small>Recent masked order records</small>
        </article>
        <article class="nv-pcnv-stat is-good">
            <span>Approved commission</span>
            <b><?= $pcnvE(nv_part_fmt($pcnvApprovedUsd)) ?></b>
            <small><?= $pcnvE($pcnvCounts['Approved']) ?> cleared orders</small>
        </article>
        <article class="nv-pcnv-stat is-warn">
            <span>Pending hold</span>
            <b><?= $pcnvE(nv_part_fmt($pcnvPendingUsd)) ?></b>
            <small><?= $pcnvE($pcnvCounts['Pending']) ?> awaiting hold window</small>
        </article>
        <article class="nv-pcnv-stat">
            <span>Reversed</span>
            <b><?= $pcnvE(nv_part_fmt($pcnvReversedUsd)) ?></b>
            <small><?= $pcnvE($pcnvCounts['Reversed']) ?> refunded orders</small>
        </article>
    </section>

    <!-- Conversions Table Card -->
    <section class="nv-card nv-card--flush nv-pcnv-card" aria-label="Attributed conversions ledger">
        <div class="nv-pcnv-toolbar">
            <div class="nv-pcnv-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input
                    type="search"
                    id="nv-pcnv-search"
                    placeholder="Search masked ref, country, division, or campaign..."
                    aria-label="Search conversions">
            </div>

            <div class="nv-pcnv-filters" role="group" aria-label="Filter conversions by status">
                <button type="button" class="nv-pcnv-fpill is-active" data-pcnv-status="all" aria-pressed="true">
                    All <span class="nv-pcnv-fpill__cnt"><?= $pcnvCounts['all'] ?></span>
                </button>
                <button type="button" class="nv-pcnv-fpill" data-pcnv-status="Approved" aria-pressed="false">
                    Approved <span class="nv-pcnv-fpill__cnt"><?= $pcnvCounts['Approved'] ?></span>
                </button>
                <button type="button" class="nv-pcnv-fpill" data-pcnv-status="Pending" aria-pressed="false">
                    Pending <span class="nv-pcnv-fpill__cnt"><?= $pcnvCounts['Pending'] ?></span>
                </button>
                <button type="button" class="nv-pcnv-fpill" data-pcnv-status="Reversed" aria-pressed="false">
                    Reversed <span class="nv-pcnv-fpill__cnt"><?= $pcnvCounts['Reversed'] ?></span>
                </button>
            </div>
        </div>

        <div class="nv-table-wrap" id="nv-pcnv-wrap">
            <table class="nv-table" id="nv-pcnv-table">
                <thead>
                    <tr>
                        <th>Masked Order Ref</th>
                        <th>Market</th>
                        <th>Division</th>
                        <th>Campaign</th>
                        <th class="is-right">Order value</th>
                        <th class="is-right">Rate %</th>
                        <th class="is-right">Commission</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-pcnv-tbody">
                    <?php foreach ($pcnvSafeRows as $row):
                        $rId     = $row['id'];
                        $rRef    = $row['order_ref'];
                        $rCtry   = $row['country'];
                        $rFlag   = $row['flag'];
                        $rDiv    = $row['division'];
                        $rCamp   = $row['campaign'];
                        $rLinkId = $row['link_id'];
                        $rOrder  = $row['order_usd'];
                        $rRate   = $row['rate_pct'];
                        $rComm   = $row['commission_usd'];
                        $rStatus = $row['status'];
                        $rUtc    = $row['date_utc'];
                        $rTs     = $rUtc !== '' ? strtotime($rUtc) : false;
                        $rDate   = $rTs ? gmdate('M d, Y', $rTs) : $rUtc;
                        $rTime   = $rTs ? gmdate('H:i', $rTs) . ' UTC' : '';
                    ?>
                        <tr
                            data-pcnv-row
                            data-pcnv-id="<?= $pcnvE($rId) ?>"
                            data-pcnv-status="<?= $pcnvE($rStatus) ?>"
                            data-pcnv-search="<?= $pcnvE(strtolower($rRef . ' ' . $rId . ' ' . $rCtry . ' ' . $rDiv . ' ' . $rCamp . ' ' . $rLinkId)) ?>">
                            <td data-label="Masked Order Ref">
                                <span class="nv-pcnv-ref"><?= $pcnvE($rRef) ?></span>
                                <span class="nv-pcnv-submeta"><?= $pcnvE($rId) ?></span>
                            </td>
                            <td data-label="Market">
                                <span class="nv-pcnv-market">
                                    <span class="nv-pt-flag"><?= nv_part_flag_svg($rFlag) ?></span>
                                    <span><?= $pcnvE($rCtry) ?></span>
                                </span>
                            </td>
                            <td data-label="Division">
                                <span class="nv-pcnv-divtag"><?= $pcnvE($rDiv) ?></span>
                            </td>
                            <td data-label="Campaign">
                                <span><?= $pcnvE($rCamp) ?></span>
                                <span class="nv-pcnv-submeta"><?= $pcnvE($rLinkId) ?></span>
                            </td>
                            <td class="is-right nv-pcnv-num" data-label="Order value"><?= $pcnvE(nv_part_fmt($rOrder)) ?></td>
                            <td class="is-right nv-pcnv-num" data-label="Rate %"><?= $pcnvE(number_format($rRate, 1)) ?>%</td>
                            <td class="is-right nv-pcnv-num" data-label="Commission"><b><?= $pcnvE(nv_part_fmt($rComm)) ?></b></td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $pcnvE($pcnvStatusClass($rStatus)) ?>"><?= $pcnvE($rStatus) ?></span>
                            </td>
                            <td data-label="Date">
                                <span class="nv-pcnv-date" data-pcnv-utc="<?= $pcnvE($rUtc) ?>">
                                    <?= $pcnvE($rDate) ?>
                                    <?php if ($rTime !== ''): ?>
                                        <small><?= $pcnvE($rTime) ?></small>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="is-right" data-label="Action">
                                <button
                                    type="button"
                                    class="nv-pbtn nv-pbtn--ghost nv-pcnv-inspectbtn"
                                    data-pcnv-inspect="<?= $pcnvE($rId) ?>">
                                    Inspect
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-pcnv-empty" id="nv-pcnv-empty" hidden>
            <span class="nv-pcnv-empty__ico" aria-hidden="true">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </span>
            <h3>No matching conversions</h3>
            <p>Try a different masked order reference, country, campaign, or status filter.</p>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pcnv-reset" style="height:34px;padding:0 14px;margin-top:4px">Reset filters</button>
        </div>
    </section>
</div>

<!-- Inspect Attribution Modal -->
<div class="nv-pcnv-modal" id="nv-pcnv-modal" role="dialog" aria-modal="true" aria-labelledby="nv-pcnv-mtitle" hidden>
    <div class="nv-pcnv-mbox">
        <div class="nv-pcnv-minner">
            <div class="nv-pcnv-mhead">
                <div>
                    <div class="nv-pcnv-mrefline">
                        <h2 class="nv-pcnv-mtitle" id="nv-pcnv-mtitle">ORD-****</h2>
                        <span class="nv-pill is-warn" id="nv-pcnv-mstatus">Pending</span>
                    </div>
                    <p class="nv-pcnv-msub">Conversion ID: <span class="nv-mono" id="nv-pcnv-mid">CNV-000</span></p>
                </div>
                <button type="button" class="nv-pcnv-mclose" id="nv-pcnv-modal-close" aria-label="Close modal">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <div class="nv-pcnv-dl">
                <div class="nv-pcnv-kv">
                    <span>Market</span>
                    <strong>
                        <span class="nv-pt-flag" id="nv-pcnv-mflag"></span>
                        <span id="nv-pcnv-mcountry"></span>
                    </strong>
                </div>
                <div class="nv-pcnv-kv">
                    <span>Product division</span>
                    <strong id="nv-pcnv-mdivision"></strong>
                </div>
                <div class="nv-pcnv-kv nv-pcnv-kv--full">
                    <span>Campaign &amp; link ID</span>
                    <strong id="nv-pcnv-mcampaign"></strong>
                </div>
                <div class="nv-pcnv-kv">
                    <span>Local browser time</span>
                    <strong id="nv-pcnv-mlocal"></strong>
                </div>
                <div class="nv-pcnv-kv">
                    <span>UTC timestamp</span>
                    <strong class="nv-mono" id="nv-pcnv-mutc" style="font-size:12px"></strong>
                </div>
            </div>

            <div class="nv-pcnv-calc">
                <span class="nv-pcnv-calc__lbl">Exact commission calculation (<?= $pcnvE($pcnvCurrency) ?>)</span>
                <div class="nv-pcnv-calc__eq" id="nv-pcnv-meq"></div>
            </div>

            <div class="nv-pcnv-hold is-warn" id="nv-pcnv-mhold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div>
                    <strong id="nv-pcnv-mhold-title">Refund hold window</strong>
                    <span id="nv-pcnv-mhold-desc"></span>
                </div>
            </div>

            <div class="nv-pcnv-mfoot">
                <span class="nv-pcnv-piinote">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Masked order only. Zero customer PII stored in partner view.
                </span>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pcnv-done" style="height:36px;padding:0 16px">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const boot = <?= json_encode($pcnvPayload, $pcnvJsonFlags) ?>;
    const rowsData = Array.isArray(boot.rows) ? boot.rows : [];
    const flagMap = boot.flags && typeof boot.flags === 'object' ? boot.flags : {};
    const cur = boot.currency || { code: 'USD', symbol: '', rate: 1, decimals: 2 };

    const trEls = Array.from(document.querySelectorAll('[data-pcnv-row]'));
    const statusBtns = Array.from(document.querySelectorAll('[data-pcnv-status]'));
    const searchInput = document.getElementById('nv-pcnv-search');
    const wrapEl = document.getElementById('nv-pcnv-wrap');
    const emptyEl = document.getElementById('nv-pcnv-empty');
    const resetBtn = document.getElementById('nv-pcnv-reset');
    const exportBtn = document.getElementById('nv-pcnv-export');

    const modal = document.getElementById('nv-pcnv-modal');
    const closeBtn = document.getElementById('nv-pcnv-modal-close');
    const doneBtn = document.getElementById('nv-pcnv-done');
    const mTitle = document.getElementById('nv-pcnv-mtitle');
    const mStatus = document.getElementById('nv-pcnv-mstatus');
    const mId = document.getElementById('nv-pcnv-mid');
    const mFlag = document.getElementById('nv-pcnv-mflag');
    const mCountry = document.getElementById('nv-pcnv-mcountry');
    const mDivision = document.getElementById('nv-pcnv-mdivision');
    const mCampaign = document.getElementById('nv-pcnv-mcampaign');
    const mLocal = document.getElementById('nv-pcnv-mlocal');
    const mUtc = document.getElementById('nv-pcnv-mutc');
    const mEq = document.getElementById('nv-pcnv-meq');
    const mHold = document.getElementById('nv-pcnv-mhold');
    const mHoldTitle = document.getElementById('nv-pcnv-mhold-title');
    const mHoldDesc = document.getElementById('nv-pcnv-mhold-desc');

    let activeStatus = 'all';
    let searchQuery = '';

    function toast(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function fmtMoney(usd) {
        const converted = Number(usd || 0) * Number(cur.rate || 1);
        const dec = Number.isInteger(cur.decimals) ? cur.decimals : 2;
        return String(cur.symbol || '') + converted.toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function formatLocalDate(iso) {
        if (!iso) return { date: '', time: '', full: '' };
        const d = new Date(iso);
        if (Number.isNaN(d.getTime())) return { date: iso, time: '', full: iso };
        const dateStr = d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        const timeStr = d.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit' });
        return { date: dateStr, time: timeStr, full: dateStr + ', ' + timeStr };
    }

    // Hydrate table dates from UTC into local browser timezone
    document.querySelectorAll('[data-pcnv-utc]').forEach((el) => {
        const iso = el.getAttribute('data-pcnv-utc') || '';
        const f = formatLocalDate(iso);
        if (!f.date) return;
        el.textContent = '';
        el.appendChild(document.createTextNode(f.date));
        if (f.time) {
            const sm = document.createElement('small');
            sm.textContent = f.time;
            el.appendChild(sm);
        }
        el.title = 'UTC: ' + iso;
    });

    function getFilteredRows() {
        const q = searchQuery.trim().toLowerCase();
        return rowsData.filter((r) => {
            if (activeStatus !== 'all' && r.status !== activeStatus) return false;
            if (q) {
                const hay = [r.order_ref, r.id, r.country, r.division, r.campaign, r.link_id].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function applyFilters() {
        const q = searchQuery.trim().toLowerCase();
        let visible = 0;
        trEls.forEach((tr) => {
            const st = tr.getAttribute('data-pcnv-status') || '';
            const hay = tr.getAttribute('data-pcnv-search') || '';
            const matchSt = activeStatus === 'all' || st === activeStatus;
            const matchQ = !q || hay.includes(q);
            const show = matchSt && matchQ;
            tr.hidden = !show;
            tr.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        if (wrapEl) wrapEl.hidden = (visible === 0);
        if (emptyEl) emptyEl.hidden = (visible > 0);
        window.dispatchEvent(new Event('resize'));
    }

    statusBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.getAttribute('data-pcnv-status') || 'all';
            statusBtns.forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchQuery = searchInput.value || '';
            applyFilters();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            searchQuery = '';
            activeStatus = 'all';
            if (searchInput) searchInput.value = '';
            statusBtns.forEach((b) => {
                const on = b.getAttribute('data-pcnv-status') === 'all';
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            applyFilters();
        });
    }

    function openInspect(row) {
        if (!modal || !row) return;
        const stClass = row.status === 'Approved' ? 'is-good' : (row.status === 'Reversed' ? 'is-bad' : 'is-warn');
        const localFmt = formatLocalDate(row.date_utc);
        const holdDays = Number(row.hold_days || 14);

        if (mTitle) mTitle.textContent = row.order_ref;
        if (mStatus) {
            mStatus.className = 'nv-pill ' + stClass;
            mStatus.textContent = row.status;
        }
        if (mId) mId.textContent = row.id;
        if (mFlag) mFlag.innerHTML = flagMap[row.flag] || '';
        if (mCountry) mCountry.textContent = row.country;
        if (mDivision) mDivision.textContent = row.division;
        if (mCampaign) mCampaign.textContent = row.campaign + ' (' + row.link_id + ')';
        if (mLocal) mLocal.textContent = localFmt.full || row.date_utc;
        if (mUtc) mUtc.textContent = row.date_utc;
        if (mEq) {
            mEq.textContent = fmtMoney(row.order_usd) + ' \u00d7 ' + Number(row.rate_pct || 0).toFixed(1) + '% = ' + fmtMoney(row.commission_usd);
        }

        if (mHold && mHoldTitle && mHoldDesc) {
            mHold.className = 'nv-pcnv-hold ' + stClass;
            if (row.status === 'Approved') {
                mHoldTitle.textContent = 'Cleared past refund hold';
                mHoldDesc.textContent = 'The ' + holdDays + '-day refund hold window for ' + row.division + ' orders has passed. This commission is approved toward your eligible payout balance.';
            } else if (row.status === 'Reversed') {
                mHoldTitle.textContent = 'Reversed within refund window';
                mHoldDesc.textContent = 'This order was refunded or voided within the ' + holdDays + '-day hold window for ' + row.division + '. No commission is paid on reversed orders.';
            } else {
                mHoldTitle.textContent = holdDays + '-day refund hold active';
                mHoldDesc.textContent = row.division + ' commissions stay pending for ' + holdDays + ' days after purchase to cover refunds or chargebacks before moving to eligible payout.';
            }
        }

        modal.hidden = false;
        if (closeBtn) setTimeout(() => closeBtn.focus(), 40);
    }

    function closeInspect() {
        if (modal) modal.hidden = true;
    }

    document.querySelectorAll('[data-pcnv-inspect]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-pcnv-inspect');
            const row = rowsData.find((r) => r.id === id);
            if (row) openInspect(row);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeInspect);
    if (doneBtn) doneBtn.addEventListener('click', closeInspect);
    if (modal) {
        modal.addEventListener('click', (ev) => {
            if (ev.target === modal) closeInspect();
        });
    }
    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape' && modal && !modal.hidden) closeInspect();
    });

    // Privacy-safe CSV export
    function csvCell(val) {
        const s = String(val ?? '');
        return '"' + s.replace(/"/g, '""') + '"';
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            const list = getFilteredRows();
            if (!list.length) {
                toast('No conversions match the current filters to export.');
                return;
            }
            const curCode = String(cur.code || 'USD');
            const rate = Number(cur.rate || 1);
            const dec = Number.isInteger(cur.decimals) ? cur.decimals : 2;
            const header = [
                'Conversion ID',
                'Masked Order Ref',
                'Market',
                'Division',
                'Campaign',
                'Link ID',
                'Order Value (' + curCode + ')',
                'Rate (%)',
                'Commission (' + curCode + ')',
                'Status',
                'Date (UTC)',
            ];
            const lines = [header.map(csvCell).join(',')];
            list.forEach((r) => {
                lines.push([
                    r.id,
                    r.order_ref,
                    r.country,
                    r.division,
                    r.campaign,
                    r.link_id,
                    (Number(r.order_usd || 0) * rate).toFixed(dec),
                    Number(r.rate_pct || 0).toFixed(1),
                    (Number(r.commission_usd || 0) * rate).toFixed(dec),
                    r.status,
                    r.date_utc,
                ].map(csvCell).join(','));
            });
            const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            const stamp = new Date().toISOString().slice(0, 10);
            a.href = url;
            a.download = 'nesvra-conversions-' + stamp + '.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            toast('Exported ' + list.length + ' privacy-safe conversion records to CSV.');
        });
    }
})();
</script>
