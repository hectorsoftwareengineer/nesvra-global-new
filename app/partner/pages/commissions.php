<?php

declare(strict_types=1);
/**
 * Partner Commissions Page (app/partner/pages/commissions.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pcom-*
 */

$pcomE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pcomProfile     = function_exists('nv_part_get_profile') ? nv_part_get_profile() : [];
$pcomMetrics     = function_exists('nv_part_get_metrics') ? nv_part_get_metrics() : [];
$pcomRates       = array_values(function_exists('nv_part_get_commission_rates') ? nv_part_get_commission_rates() : []);
$pcomCurrency    = strtoupper((string) ($nvPartCurrency ?? 'USD'));
$pcomCurMeta     = is_array($nvPartCurMeta ?? null) ? $nvPartCurMeta : ['code' => 'USD', 'symbol' => '', 'rate' => 1.0, 'decimals' => 2, 'flag' => 'us'];
$pcomConversions = nv_part_get_conversions();

// Sort conversions newest first
usort($pcomConversions, static fn(array $a, array $b): int => strcmp((string) ($b['date_utc'] ?? ''), (string) ($a['date_utc'] ?? '')));

// Collect unique divisions for dropdown filter
$pcomDivisions = [];
foreach ($pcomConversions as $row) {
    $div = trim((string) ($row['division'] ?? ''));
    if ($div !== '' && !in_array($div, $pcomDivisions, true)) {
        $pcomDivisions[] = $div;
    }
}
sort($pcomDivisions, SORT_NATURAL | SORT_FLAG_CASE);

// Status counts for filter pills
$pcomStatusCounts = [
    'All'      => count($pcomConversions),
    'Approved' => 0,
    'Pending'  => 0,
    'Reversed' => 0,
];
foreach ($pcomConversions as $row) {
    $st = ucfirst(strtolower(trim((string) ($row['status'] ?? ''))));
    if (array_key_exists($st, $pcomStatusCounts)) {
        $pcomStatusCounts[$st]++;
    }
}

$pcomStatusClass = static function (string $status): string {
    $s = strtolower(trim($status));
    if ($s === 'approved' || $s === 'paid' || $s === 'active') {
        return 'is-good';
    }
    if ($s === 'pending' || $s === 'in review' || $s === 'paused') {
        return 'is-warn';
    }
    if ($s === 'reversed' || $s === 'failed' || $s === 'rejected') {
        return 'is-bad';
    }
    return 'is-info';
};

$pcomFmtUtcFallback = static function (string $iso): string {
    $ts = $iso !== '' ? strtotime($iso) : false;
    return $ts ? gmdate('M d, Y H:i', $ts) . ' UTC' : $iso;
};

$pcomTotalEarned = (float) ($pcomMetrics['total_earned_usd'] ?? 0);
$pcomEligible    = (float) ($pcomMetrics['eligible_payout_usd'] ?? 0);
$pcomPendingHold = (float) ($pcomMetrics['pending_hold_usd'] ?? 0);
$pcomPaidOut     = (float) ($pcomMetrics['paid_out_usd'] ?? 0);

$pcomCsvMeta = [
    'currency' => $pcomCurrency,
    'symbol'   => (string) ($pcomCurMeta['symbol'] ?? ''),
    'rate'     => (float) ($pcomCurMeta['rate'] ?? 1.0),
    'decimals' => (int) ($pcomCurMeta['decimals'] ?? 2),
    'org'      => (string) ($pcomProfile['org'] ?? 'Partner'),
];
$pcomJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pcom {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pcom-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px 20px;
    flex-wrap: wrap;
}
.nv-pcom-head__copy {
    min-width: 0;
    flex: 1 1 300px;
}
.nv-pcom-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pcom-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pcom-head__cta {
    display: flex;
    align-items: center;
    flex: none;
}
.nv-pcom-head__cta .nv-pbtn--add {
    height: 42px;
    padding: 0 20px;
    font-size: 13.5px;
    white-space: nowrap;
}

/* 4 Tostra KPI Cards with 40x40 Tinted Rounded-Square Icon Tiles */
.nv-pcom-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(15, 23, 42, 0.055);
}
html[data-theme="dark"] .nv-pcom-kpis .nv-fig:first-child {
    background: var(--nv-card);
    border-color: rgba(255, 255, 255, 0.065);
}
.nv-pcom-kpis .nv-fig:hover {
    border-color: var(--nv-line-2);
}
.nv-pcom-kpis .nv-fig__ico,
.nv-pcom-kpis .nv-fig:first-child .nv-fig__ico,
.nv-pcom-kpis .nv-fig:hover .nv-fig__ico {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    box-shadow: none;
    background: var(--pcom-tile-bg);
    color: var(--pcom-tile-fg);
}
.nv-pcom-kpis .nv-fig:hover .nv-fig__ico {
    transform: translateY(-1px) scale(1.04);
}
.nv-pcom-kpis .nv-fig__ico svg {
    width: 19px;
    height: 19px;
    stroke-width: 1.9;
}
.nv-pcom-kpis .nv-fig__value {
    margin-top: 12px;
}
.nv-pcom-kpis .nv-fig__foot {
    margin-top: 8px;
    align-items: center;
}
.nv-pcom-kpis .nv-fig.is-orange {
    --pcom-tile-bg: rgba(255, 138, 0, 0.13);
    --pcom-tile-fg: #c26500;
}
.nv-pcom-kpis .nv-fig.is-emerald {
    --pcom-tile-bg: rgba(10, 143, 94, 0.11);
    --pcom-tile-fg: #0a8f5e;
}
.nv-pcom-kpis .nv-fig.is-amber {
    --pcom-tile-bg: rgba(245, 158, 11, 0.14);
    --pcom-tile-fg: #9a5b00;
}
.nv-pcom-kpis .nv-fig.is-violet {
    --pcom-tile-bg: rgba(123, 92, 250, 0.12);
    --pcom-tile-fg: #6d4aff;
}
html[data-theme="dark"] .nv-pcom-kpis .nv-fig.is-orange {
    --pcom-tile-bg: rgba(255, 138, 0, 0.2);
    --pcom-tile-fg: #ffb04d;
}
html[data-theme="dark"] .nv-pcom-kpis .nv-fig.is-emerald {
    --pcom-tile-bg: rgba(52, 211, 153, 0.16);
    --pcom-tile-fg: #6ee7b7;
}
html[data-theme="dark"] .nv-pcom-kpis .nv-fig.is-amber {
    --pcom-tile-bg: rgba(245, 189, 92, 0.18);
    --pcom-tile-fg: #f5bd5c;
}
html[data-theme="dark"] .nv-pcom-kpis .nv-fig.is-violet {
    --pcom-tile-bg: rgba(167, 139, 250, 0.18);
    --pcom-tile-fg: #c4b5fd;
}

/* Rate Schedule Card */
.nv-pcom-rates {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
    margin-top: 14px;
}
.nv-pcom-rate-item {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 15px 16px;
    border-radius: 14px;
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
    transition: border-color 0.18s ease, transform 0.18s var(--nv-ease);
}
html[data-theme="dark"] .nv-pcom-rate-item {
    background: var(--nv-card-2);
}
.nv-pcom-rate-item:hover {
    border-color: var(--nv-line-2);
    transform: translateY(-1px);
}
.nv-pcom-rate-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.nv-pcom-rate-div {
    font-size: 14px;
    font-weight: 650;
    color: var(--nv-ink);
}
.nv-pcom-rate-badge {
    display: inline-flex;
    align-items: center;
    height: 25px;
    padding: 0 10px;
    border-radius: 999px;
    background: rgba(255, 138, 0, 0.13);
    color: var(--nv-accent-text);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
html[data-theme="dark"] .nv-pcom-rate-badge {
    background: rgba(255, 138, 0, 0.2);
}
.nv-pcom-rate-hold {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pcom-rate-hold svg {
    width: 14px;
    height: 14px;
    color: var(--nv-muted);
}
.nv-pcom-rate-notes {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.45;
    color: var(--nv-muted);
}

/* Ledger Filter Bar */
.nv-pcom-filters {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px 16px;
    flex-wrap: wrap;
    padding: 0 20px 14px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-pcom-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}
.nv-pcom-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-surface);
    color: var(--nv-muted);
    font-size: 12.5px;
    font-weight: 600;
    transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
}
html[data-theme="dark"] .nv-pcom-pill {
    background: var(--nv-card-2);
}
.nv-pcom-pill:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}
.nv-pcom-pill.is-active {
    background: var(--nv-ink);
    border-color: var(--nv-ink);
    color: var(--nv-card);
}
.nv-pcom-pill-count {
    font-family: var(--nv-mono);
    font-size: 11px;
    opacity: 0.72;
}
.nv-pcom-filter-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pcom-select {
    height: 34px;
    padding: 0 30px 0 12px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-surface);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
}
html[data-theme="dark"] .nv-pcom-select {
    background: var(--nv-card-2);
}
.nv-pcom-select:focus {
    outline: 2px solid var(--nv-brand-blue);
    outline-offset: 1px;
}
.nv-pcom-summary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 11px;
    border-radius: 999px;
    background: var(--nv-card-2);
    font-size: 12px;
    color: var(--nv-muted);
    white-space: nowrap;
}
.nv-pcom-summary strong {
    color: var(--nv-ink);
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

/* Table Refinements */
.nv-pcom-div-tag {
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
.nv-pcom-rate-cell {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    font-variant-numeric: tabular-nums;
}
.nv-pcom-comm-cell {
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-pcom-comm-cell.is-reversed {
    color: var(--nv-muted);
    text-decoration: line-through;
}
.nv-pcom-country {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 3px;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-pcom-country .nv-pt-flag {
    width: 14px;
    height: 14px;
}
.nv-pcom-date {
    white-space: nowrap;
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-pcom-empty {
    padding: 36px 20px;
    text-align: center;
}
.nv-pcom-empty b {
    display: block;
    font-size: 14px;
    color: var(--nv-ink);
}
.nv-pcom-empty p {
    margin: 6px 0 14px;
    font-size: 13px;
    color: var(--nv-muted);
}
.nv-pcom-card .nv-table td,
.nv-pcom-card .nv-table th {
    padding-left: 12px;
    padding-right: 12px;
}
.nv-pcom-card .nv-table th:first-child,
.nv-pcom-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-pcom-card .nv-table th:last-child,
.nv-pcom-card .nv-table td:last-child {
    padding-right: 20px;
}

@media (max-width: 720px) {
    .nv-pcom-head__cta .nv-pbtn--add {
        width: 100%;
    }
    .nv-pcom-filters {
        padding-left: 16px;
        padding-right: 16px;
    }
}
</style>

<div class="nv-pcom">
    <!-- Header -->
    <div class="nv-pcom-head" style="justify-content:flex-end">
        <div class="nv-pcom-head__cta">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-pcom-csv-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Download statement CSV
            </button>
        </div>
    </div>

    <!-- 4 Tostra KPI Cards -->
    <section class="nv-figs nv-pcom-kpis" aria-label="Commission summary figures">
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
            <b class="nv-fig__value"><?= $pcomE(nv_part_fmt($pcomTotalEarned)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">Cumulative across all campaigns</span>
            </div>
        </article>

        <article class="nv-fig is-emerald">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Eligible now</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pcomE(nv_part_fmt($pcomEligible)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">Cleared and ready to withdraw</span>
            </div>
        </article>

        <article class="nv-fig is-amber">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Pending hold</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15.5 14"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pcomE(nv_part_fmt($pcomPendingHold)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">In refund hold or payout queue</span>
            </div>
        </article>

        <article class="nv-fig is-violet">
            <div class="nv-fig__top">
                <span class="nv-fig__label">Lifetime paid out</span>
                <span class="nv-fig__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </span>
            </div>
            <b class="nv-fig__value"><?= $pcomE(nv_part_fmt($pcomPaidOut)) ?></b>
            <div class="nv-fig__foot">
                <span class="nv-fig__sub">Settled to your payout account</span>
            </div>
        </article>
    </section>

    <!-- Commission Rate Schedule -->
    <section class="nv-card" aria-label="Commission rate schedule">
        <div class="nv-chead">
            <div>
                <h2>Commission rate schedule</h2>
                <small>Standard division rates and refund protection windows before earnings become eligible</small>
            </div>
            <a href="index.php?page=payouts" class="nv-link-pill">
                Open payouts
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>

        <div class="nv-pcom-rates">
            <?php foreach ($pcomRates as $rateRow): ?>
                <?php
                $rDiv   = (string) ($rateRow['division'] ?? '');
                $rPct   = (string) ($rateRow['rate'] ?? '0%');
                $rHold  = (int) ($rateRow['hold_days'] ?? 14);
                $rNotes = (string) ($rateRow['notes'] ?? '');
                ?>
                <article class="nv-pcom-rate-item">
                    <div class="nv-pcom-rate-top">
                        <span class="nv-pcom-rate-div"><?= $pcomE($rDiv) ?></span>
                        <span class="nv-pcom-rate-badge"><?= $pcomE($rPct) ?></span>
                    </div>
                    <span class="nv-pcom-rate-hold">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15 14"/>
                        </svg>
                        <?= $pcomE($rHold) ?>-day refund hold window
                    </span>
                    <p class="nv-pcom-rate-notes"><?= $pcomE($rNotes) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Commission Accrual Ledger -->
    <section class="nv-card nv-card--flush nv-pcom-card" aria-label="Commission accrual ledger">
        <div class="nv-chead">
            <div>
                <h2>Commission accrual ledger</h2>
                <small>Privacy-safe order attribution with masked references and local timestamps</small>
            </div>
        </div>

        <div class="nv-pcom-filters">
            <div class="nv-pcom-pills" role="group" aria-label="Filter by commission status">
                <?php foreach (['All', 'Approved', 'Pending', 'Reversed'] as $st): ?>
                    <button
                        type="button"
                        class="nv-pcom-pill<?= $st === 'All' ? ' is-active' : '' ?>"
                        data-pcom-status="<?= $pcomE($st) ?>"
                        aria-pressed="<?= $st === 'All' ? 'true' : 'false' ?>">
                        <span><?= $pcomE($st) ?></span>
                        <span class="nv-pcom-pill-count"><?= $pcomE((int) ($pcomStatusCounts[$st] ?? 0)) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-pcom-filter-right">
                <label for="nv-pcom-div-filter" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Filter by division</label>
                <select id="nv-pcom-div-filter" class="nv-pcom-select" aria-label="Filter by division">
                    <option value="All">All divisions</option>
                    <?php foreach ($pcomDivisions as $divName): ?>
                        <option value="<?= $pcomE($divName) ?>"><?= $pcomE($divName) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="nv-pcom-summary" id="nv-pcom-summary">
                    Showing <strong id="nv-pcom-vis-count"><?= $pcomE(count($pcomConversions)) ?></strong> of <?= $pcomE(count($pcomConversions)) ?>
                </span>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table" id="nv-pcom-table">
                <thead>
                    <tr>
                        <th>Order ref</th>
                        <th>Division</th>
                        <th>Campaign</th>
                        <th class="is-right">Order value</th>
                        <th class="is-right">Rate %</th>
                        <th class="is-right">Commission</th>
                        <th>Status</th>
                        <th class="is-right">Date</th>
                    </tr>
                </thead>
                <tbody id="nv-pcom-tbody">
                    <?php foreach ($pcomConversions as $cnv): ?>
                        <?php
                        $cId     = (string) ($cnv['id'] ?? '');
                        $cRef    = (string) ($cnv['order_ref'] ?? '');
                        $cDiv    = (string) ($cnv['division'] ?? '');
                        $cCamp   = (string) ($cnv['campaign'] ?? '');
                        $cCtry   = (string) ($cnv['country'] ?? '');
                        $cFlag   = (string) ($cnv['flag'] ?? 'us');
                        $cOrdUsd = (float) ($cnv['order_usd'] ?? 0);
                        $cRate   = (float) ($cnv['rate_pct'] ?? 0);
                        $cComUsd = (float) ($cnv['commission_usd'] ?? 0);
                        $cStatus = (string) ($cnv['status'] ?? 'Pending');
                        $cDate   = (string) ($cnv['date_utc'] ?? '');
                        $isRev   = (strcasecmp($cStatus, 'Reversed') === 0);
                        ?>
                        <tr
                            data-pcom-row
                            data-id="<?= $pcomE($cId) ?>"
                            data-ref="<?= $pcomE($cRef) ?>"
                            data-division="<?= $pcomE($cDiv) ?>"
                            data-campaign="<?= $pcomE($cCamp) ?>"
                            data-country="<?= $pcomE($cCtry) ?>"
                            data-order-usd="<?= $pcomE(number_format($cOrdUsd, 4, '.', '')) ?>"
                            data-rate-pct="<?= $pcomE(number_format($cRate, 1, '.', '')) ?>"
                            data-comm-usd="<?= $pcomE(number_format($cComUsd, 4, '.', '')) ?>"
                            data-status="<?= $pcomE(ucfirst(strtolower(trim($cStatus)))) ?>"
                            data-date-utc="<?= $pcomE($cDate) ?>">
                            <td data-label="Order ref">
                                <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $pcomE($cRef) ?></b>
                                <span class="nv-pcom-country">
                                    <span class="nv-pt-flag"><?= nv_part_flag_svg($cFlag) ?></span>
                                    <span><?= $pcomE($cCtry) ?></span>
                                </span>
                            </td>
                            <td data-label="Division">
                                <span class="nv-pcom-div-tag"><?= $pcomE($cDiv) ?></span>
                            </td>
                            <td data-label="Campaign">
                                <span><?= $pcomE($cCamp) ?></span>
                            </td>
                            <td class="is-right" data-label="Order value">
                                <span><?= $pcomE(nv_part_fmt($cOrdUsd)) ?></span>
                            </td>
                            <td class="is-right" data-label="Rate %">
                                <span class="nv-pcom-rate-cell"><?= $pcomE(number_format($cRate, 1)) ?>%</span>
                            </td>
                            <td class="is-right" data-label="Commission">
                                <span class="nv-pcom-comm-cell<?= $isRev ? ' is-reversed' : '' ?>"><?= $pcomE(nv_part_fmt($cComUsd)) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $pcomE($pcomStatusClass($cStatus)) ?>"><?= $pcomE($cStatus) ?></span>
                            </td>
                            <td class="is-right" data-label="Date">
                                <time class="nv-pcom-date" datetime="<?= $pcomE($cDate) ?>" data-pcom-utc="<?= $pcomE($cDate) ?>"><?= $pcomE($pcomFmtUtcFallback($cDate)) ?></time>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="nv-pcom-empty" id="nv-pcom-empty" hidden>
                <b>No matching commission accruals</b>
                <p>Try switching the status pill or choosing a different division filter.</p>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pcom-reset-btn" style="height:34px;padding:0 14px;font-size:12.5px">Reset filters</button>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    const csvMeta = <?= json_encode($pcomCsvMeta, $pcomJsonFlags) ?>;
    const rows = Array.from(document.querySelectorAll('[data-pcom-row]'));
    const statusBtns = Array.from(document.querySelectorAll('[data-pcom-status]'));
    const divSelect = document.getElementById('nv-pcom-div-filter');
    const visCountEl = document.getElementById('nv-pcom-vis-count');
    const emptyEl = document.getElementById('nv-pcom-empty');
    const tableEl = document.getElementById('nv-pcom-table');
    const resetBtn = document.getElementById('nv-pcom-reset-btn');
    const csvBtn = document.getElementById('nv-pcom-csv-btn');

    // Convert UTC ISO timestamps to the viewer's local timezone
    const localFmt = (() => {
        try {
            return new Intl.DateTimeFormat(undefined, {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
            });
        } catch (e) {
            return null;
        }
    })();

    document.querySelectorAll('[data-pcom-utc]').forEach((el) => {
        const raw = el.getAttribute('data-pcom-utc') || '';
        const dt = new Date(raw);
        if (!Number.isNaN(dt.getTime()) && localFmt) {
            el.textContent = localFmt.format(dt);
            el.title = 'UTC: ' + raw;
        }
    });

    let activeStatus = 'All';
    let activeDivision = 'All';

    function applyFilters() {
        let visible = 0;
        rows.forEach((tr) => {
            const st = tr.getAttribute('data-status') || '';
            const dv = tr.getAttribute('data-division') || '';
            const matchSt = (activeStatus === 'All' || st === activeStatus);
            const matchDv = (activeDivision === 'All' || dv === activeDivision);
            const show = matchSt && matchDv;
            tr.hidden = !show;
            if (show) visible++;
        });
        if (visCountEl) visCountEl.textContent = String(visible);
        if (emptyEl) emptyEl.hidden = visible > 0;
        if (tableEl) tableEl.hidden = visible === 0;
    }

    statusBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.getAttribute('data-pcom-status') || 'All';
            statusBtns.forEach((b) => {
                const isOn = b === btn;
                b.classList.toggle('is-active', isOn);
                b.setAttribute('aria-pressed', isOn ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    if (divSelect) {
        divSelect.addEventListener('change', () => {
            activeDivision = divSelect.value || 'All';
            applyFilters();
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            activeStatus = 'All';
            activeDivision = 'All';
            if (divSelect) divSelect.value = 'All';
            statusBtns.forEach((b) => {
                const isOn = b.getAttribute('data-pcom-status') === 'All';
                b.classList.toggle('is-active', isOn);
                b.setAttribute('aria-pressed', isOn ? 'true' : 'false');
            });
            applyFilters();
        });
    }

    function csvCell(val) {
        let s = String(val ?? '');
        if (/^[=+\-@\t\r]/.test(s)) {
            s = "'" + s;
        }
        return '"' + s.replace(/"/g, '""') + '"';
    }

    if (csvBtn) {
        csvBtn.addEventListener('click', () => {
            const visibleRows = rows.filter((tr) => !tr.hidden);
            const targetRows = visibleRows.length > 0 ? visibleRows : rows;
            const rate = Number(csvMeta.rate || 1);
            const dec = Number.isInteger(csvMeta.decimals) ? csvMeta.decimals : 2;
            const curCode = String(csvMeta.currency || 'USD');

            const headers = [
                'Accrual ID',
                'Masked Order Ref',
                'Division',
                'Campaign',
                'Country',
                'Order Value (' + curCode + ')',
                'Rate (%)',
                'Commission (' + curCode + ')',
                'Status',
                'Date (UTC)',
            ];
            const lines = [headers.map(csvCell).join(',')];

            targetRows.forEach((tr) => {
                const orderVal = (Number(tr.getAttribute('data-order-usd') || 0) * rate).toFixed(dec);
                const commVal = (Number(tr.getAttribute('data-comm-usd') || 0) * rate).toFixed(dec);
                lines.push([
                    tr.getAttribute('data-id') || '',
                    tr.getAttribute('data-ref') || '',
                    tr.getAttribute('data-division') || '',
                    tr.getAttribute('data-campaign') || '',
                    tr.getAttribute('data-country') || '',
                    orderVal,
                    tr.getAttribute('data-rate-pct') || '0.0',
                    commVal,
                    tr.getAttribute('data-status') || '',
                    tr.getAttribute('data-date-utc') || '',
                ].map(csvCell).join(','));
            });

            const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            const stamp = new Date().toISOString().slice(0, 10);
            const slug = String(csvMeta.org || 'partner').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'partner';
            a.href = url;
            a.download = slug + '-commissions-' + stamp + '.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);

            if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
                window.nvPartnerUi.toast('Downloaded ' + targetRows.length + ' commission rows as CSV.');
            }
        });
    }
})();
</script>
