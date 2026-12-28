<?php

declare(strict_types=1);
/**
 * Partner Payouts Page (app/partner/pages/payouts.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-ppay-*
 */

require dirname(__DIR__, 2) . '/dashboard/partials/receipt-modal.php';

$ppayE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ppayProfile  = function_exists('nv_part_get_profile') ? nv_part_get_profile() : [];
$ppayMetrics  = function_exists('nv_part_get_metrics') ? nv_part_get_metrics() : [];
$ppayCurrency = strtoupper((string) ($nvPartCurrency ?? 'USD'));
$ppayCurMeta  = is_array($nvPartCurMeta ?? null) ? $nvPartCurMeta : ['code' => 'USD', 'symbol' => '', 'rate' => 1.0, 'decimals' => 2, 'flag' => 'us', 'min_payout' => 50.0];
$ppayPayouts  = nv_part_get_payouts();

// Sort payouts newest first
usort($ppayPayouts, static fn(array $a, array $b): int => strcmp((string) ($b['date_utc'] ?? ''), (string) ($a['date_utc'] ?? '')));

$ppayRate       = (float) ($ppayCurMeta['rate'] ?? 1.0);
$ppayDecimals   = (int) ($ppayCurMeta['decimals'] ?? 2);
$ppaySymbol     = (string) ($ppayCurMeta['symbol'] ?? '');
$ppayFlag       = (string) ($ppayCurMeta['flag'] ?? 'us');
$ppayMinLocal   = (float) ($ppayCurMeta['min_payout'] ?? 50.0);
$ppayBank       = (string) ($ppayProfile['payout_bank'] ?? 'Partner settlement account');
$ppayOrg        = (string) ($ppayProfile['org'] ?? 'Partner');
$ppayOwner      = (string) ($ppayProfile['owner'] ?? '');
$ppayBilledTo   = $ppayOwner !== '' ? ($ppayOrg . ' (' . $ppayOwner . ')') : $ppayOrg;

$ppayEligibleUsd = (float) ($ppayMetrics['eligible_payout_usd'] ?? 0.0);
$ppayPendingUsd  = (float) ($ppayMetrics['pending_hold_usd'] ?? 0.0);
$ppayPaidOutUsd  = (float) ($ppayMetrics['paid_out_usd'] ?? 0.0);

$ppayFmtLocal = static function (float $localVal) use ($ppaySymbol, $ppayDecimals): string {
    return $ppaySymbol . number_format($localVal, $ppayDecimals);
};

$ppayStatusClass = static function (string $status): string {
    $s = strtolower(trim($status));
    if ($s === 'paid') {
        return 'is-good';
    }
    if ($s === 'pending' || $s === 'processing') {
        return 'is-warn';
    }
    if ($s === 'failed' || $s === 'rejected' || $s === 'reversed') {
        return 'is-bad';
    }
    return 'is-info';
};

$ppayFmtUtcFallback = static function (string $iso): string {
    $ts = $iso !== '' ? strtotime($iso) : false;
    return $ts ? gmdate('M d, Y H:i', $ts) . ' UTC' : $iso;
};

$ppayShortBank = static function (string $bank): string {
    if (preg_match('/(\*{2,4}\d{4})/', $bank, $m)) {
        $parts = explode('·', $bank);
        return trim($parts[0]) . ' · ' . $m[1];
    }
    return $bank;
};

$ppayJsState = [
    'currency'     => $ppayCurrency,
    'symbol'       => $ppaySymbol,
    'rate'         => $ppayRate,
    'decimals'     => $ppayDecimals,
    'minPayout'    => $ppayMinLocal,
    'eligibleUsd'  => $ppayEligibleUsd,
    'pendingUsd'   => $ppayPendingUsd,
    'paidOutUsd'   => $ppayPaidOutUsd,
    'bank'         => $ppayBank,
    'methodShort'  => $ppayShortBank($ppayBank),
    'billedTo'     => $ppayBilledTo,
    'zeroFeeLabel' => $ppayFmtLocal(0.0),
    'nextSeq'      => 305,
];
$ppayJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ppay {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-ppay-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px 20px;
    flex-wrap: wrap;
}
.nv-ppay-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-ppay-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 72ch;
}
.nv-ppay-sub strong {
    color: var(--nv-ink-2);
    font-weight: 600;
}

/* Compact Horizontal Glossy Payout Balance Card */
.nv-ppay-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px 28px;
    flex-wrap: wrap;
}
.nv-ppay-hero__main {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    min-width: 220px;
    flex: 1 1 240px;
}
button.nv-ppay-cur-btn {
    cursor: pointer;
    transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s var(--nv-ease);
}
button.nv-ppay-cur-btn:hover {
    background: rgba(255, 255, 255, 0.28);
    border-color: rgba(255, 255, 255, 0.56);
    transform: translateY(-1px);
}
button.nv-ppay-cur-btn:focus-visible {
    outline: 2px solid #ffffff;
    outline-offset: 2px;
}
.nv-ppay-hero__flag {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    overflow: hidden;
    flex: none;
    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.55);
}
.nv-ppay-hero__lbl {
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.8);
}
.nv-ppay-hero__amt {
    margin: 0;
    font-size: clamp(30px, 3vw, 38px);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.05;
    color: #fff;
    font-variant-numeric: tabular-nums;
}
.nv-ppay-hero__stats {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-ppay-hero__stats .nv-pt-glass-stat {
    min-width: 138px;
    padding: 10px 15px;
}
.nv-ppay-hero__cta {
    display: flex;
    align-items: center;
    flex: none;
}
.nv-ppay-hero__cta .nv-pbtn--add {
    height: 44px;
    padding: 0 22px;
    font-size: 13.5px;
    white-space: nowrap;
}

/* Payout History Table */
.nv-ppay-card .nv-table td,
.nv-ppay-card .nv-table th {
    padding-left: 14px;
    padding-right: 14px;
}
.nv-ppay-card .nv-table th:first-child,
.nv-ppay-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-ppay-card .nv-table th:last-child,
.nv-ppay-card .nv-table td:last-child {
    padding-right: 20px;
}
.nv-ppay-amt {
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-ppay-date {
    white-space: nowrap;
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-ppay-dash {
    color: var(--nv-muted);
    font-weight: 600;
    font-size: 13px;
}
.nv-ppay-rcp-btn {
    height: 30px;
    padding: 0 12px;
    font-size: 12px;
    gap: 6px;
}
.nv-ppay-rcp-btn svg {
    width: 13px;
    height: 13px;
}
.nv-ppay-row-new {
    background: rgba(255, 138, 0, 0.06);
}
html[data-theme="dark"] .nv-ppay-row-new {
    background: rgba(255, 138, 0, 0.11);
}

/* Request Payout Modal */
.nv-ppay-modal {
    position: fixed;
    inset: 0;
    z-index: 118;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-ppay-modal[hidden] {
    display: none;
}
.nv-ppay-mbox {
    width: 100%;
    max-width: 470px;
    border-radius: 22px;
    padding: 8px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-ppay-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
}
.nv-ppay-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-ppay-mhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-ppay-mhead h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-ppay-mhead p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.nv-ppay-meta {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin: 16px 0;
}
.nv-ppay-meta-box {
    padding: 11px 12px;
    border-radius: 12px;
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-ppay-meta-box {
    background: var(--nv-card-2);
}
.nv-ppay-meta-box.is-wide {
    grid-column: 1 / -1;
}
.nv-ppay-meta-box span {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
}
.nv-ppay-meta-box strong {
    display: block;
    margin-top: 3px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-ppay-field-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
}
.nv-ppay-field-head label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-ppay-max-btn {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-brand-blue);
}
html[data-theme="dark"] .nv-ppay-max-btn {
    color: #93c5fd;
}
.nv-ppay-input-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    height: 44px;
    padding: 0 12px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-surface);
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
}
html[data-theme="dark"] .nv-ppay-input-wrap {
    background: var(--nv-card-2);
}
.nv-ppay-input-wrap:focus-within {
    border-color: var(--nv-brand-blue);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-ppay-input-wrap.is-invalid {
    border-color: var(--nv-bad);
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
}
.nv-ppay-input-prefix {
    font-family: var(--nv-mono);
    font-size: 14px;
    font-weight: 700;
    color: var(--nv-muted);
    white-space: nowrap;
}
.nv-ppay-input {
    flex: 1;
    min-width: 0;
    border: 0;
    background: transparent;
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 15px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    outline: none;
}
.nv-ppay-error {
    margin: 8px 0 0;
    padding: 8px 11px;
    border-radius: 10px;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.4;
}
.nv-ppay-error[hidden] {
    display: none;
}
.nv-ppay-mfoot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 18px;
}

@media (max-width: 720px) {
    .nv-ppay-hero {
        flex-direction: column;
        align-items: stretch;
    }
    .nv-ppay-hero__stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-ppay-hero__stats .nv-pt-glass-stat {
        min-width: 0;
    }
    .nv-ppay-hero__cta .nv-pbtn--add {
        width: 100%;
    }
}
/* Balanced 2-Column Top Grid (Centered Glossy Balance Card + Settlement Schedule) */
.nv-ppay-topgrid {
    display: grid;
    grid-template-columns: minmax(300px, 380px) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}
.nv-ppay-balframe {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 8px 8px 10px;
}
.nv-ppay-balhead {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 26px 20px;
    gap: 10px;
    min-height: 184px;
}
.nv-ppay-balhead .nv-ppay-hero__amt {
    margin: 2px 0 0;
    font-size: clamp(32px, 3.2vw, 40px);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.06;
    color: #ffffff;
    font-variant-numeric: tabular-nums;
}
.nv-ppay-balmeta {
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.45;
}
.nv-ppay-balmeta strong {
    color: #ffffff;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.nv-ppay-baltray {
    padding: 10px 2px 2px;
}
.nv-ppay-baltray .nv-pbtn--add {
    width: 100%;
    height: 44px;
    justify-content: center;
    font-size: 13.5px;
}
.nv-ppay-sched {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
}
.nv-ppay-slist {
    display: flex;
    flex-direction: column;
}
.nv-ppay-srow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--nv-line);
    font-size: 13.5px;
}
.nv-ppay-srow:first-child { padding-top: 2px; }
.nv-ppay-srow:last-child { border-bottom: 0; padding-bottom: 2px; }
.nv-ppay-srow span { color: var(--nv-muted); font-weight: 500; }
.nv-ppay-srow strong { color: var(--nv-ink); font-weight: 600; text-align: right; }
@media (max-width: 900px) {
    .nv-ppay-topgrid { grid-template-columns: minmax(0, 1fr); }
}
</style>

<div class="nv-ppay">
    <!-- Balanced 2-Column Top Grid -->
    <div class="nv-ppay-topgrid">
        <section class="nv-pt-glossy-frame nv-ppay-balframe" aria-label="Payout balance summary">
            <div class="nv-pt-glossy-inner nv-ppay-balhead">
                <button type="button" class="nv-pt-glass-pill nv-ppay-cur-btn" id="nv-ppay-cur-trigger" aria-label="Change payout currency">
                    <span class="nv-ppay-hero__flag"><?= nv_part_flag_svg($ppayFlag) ?></span>
                    <span>Eligible &middot; <?= $ppayE($ppayCurrency) ?> &middot; Change</span>
                </button>
                <h2 class="nv-ppay-hero__amt" id="nv-ppay-eligible-val"><?= $ppayE(nv_part_fmt($ppayEligibleUsd)) ?></h2>
                <div class="nv-ppay-balmeta">
                    Pending hold <strong id="nv-ppay-pending-val"><?= $ppayE(nv_part_fmt($ppayPendingUsd)) ?></strong> &middot; Paid out <strong id="nv-ppay-paid-val"><?= $ppayE(nv_part_fmt($ppayPaidOutUsd)) ?></strong>
                </div>
            </div>
            <div class="nv-ppay-baltray">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ppay-open-modal">
                    Request payout
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>
            </div>
        </section>

        <section class="nv-card nv-ppay-sched" aria-label="Settlement and payout schedule">
            <div>
                <h2 style="margin:0 0 4px;font-size:16px;font-weight:700;color:var(--nv-ink)">Settlement &amp; payout schedule</h2>
                <p style="margin:0 0 12px;font-size:13px;color:var(--nv-muted)">Cleared commissions withdraw directly to your verified payout account with zero platform fee.</p>
                <div class="nv-ppay-slist">
                    <div class="nv-ppay-srow">
                        <span>Destination account</span>
                        <strong><?= $ppayE($ppayBank) ?></strong>
                    </div>
                    <div class="nv-ppay-srow">
                        <span>Minimum withdrawal</span>
                        <strong><?= $ppayE($ppayFmtLocal($ppayMinLocal)) ?></strong>
                    </div>
                    <div class="nv-ppay-srow">
                        <span>Settlement currency</span>
                        <strong style="display:inline-flex;align-items:center;gap:6px">
                            <span class="nv-pt-flag" style="width:16px;height:16px"><?= nv_part_flag_svg($ppayFlag) ?></span>
                            <?= $ppayE($ppayCurrency) ?>
                        </strong>
                    </div>
                    <div class="nv-ppay-srow">
                        <span>Processing time</span>
                        <strong>1 to 2 business days &middot; 0% fee</strong>
                    </div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <a href="index.php?page=profile" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 14px;font-size:12.5px">Update payout bank</a>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" onclick="window.nvPartnerBar && window.nvPartnerBar.openCurrencyModal && window.nvPartnerBar.openCurrencyModal()" style="height:34px;padding:0 14px;font-size:12.5px">Change currency</button>
            </div>
        </section>
    </div>

    <!-- Payout History Table -->
    <section class="nv-card nv-card--flush nv-ppay-card" aria-label="Payout history">
        <div class="nv-chead">
            <div>
                <h2>Payout history</h2>
                <small>Digital receipts are available exclusively for completed payouts with Paid status</small>
            </div>
            <span class="nv-pill is-info" id="nv-ppay-count-pill"><?= $ppayE(count($ppayPayouts)) ?> <?= count($ppayPayouts) === 1 ? 'record' : 'records' ?></span>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th class="is-right">Amount</th>
                        <th>Status</th>
                        <th class="is-right">Receipt</th>
                    </tr>
                </thead>
                <tbody id="nv-ppay-tbody">
                    <?php foreach ($ppayPayouts as $p): ?>
                        <?php
                        $pId     = (string) ($p['id'] ?? '');
                        $pMethod = (string) ($p['method'] ?? '');
                        $pUsd    = (float) ($p['amount_usd'] ?? 0.0);
                        $pDate   = (string) ($p['date_utc'] ?? '');
                        $pStatus = trim((string) ($p['status'] ?? 'Pending'));
                        $pLocal  = nv_part_fmt($pUsd);
                        $isPaid  = ($pStatus === 'Paid');

                        $rcpPayload = $isPaid ? [
                            'inv'        => 'INV-' . $pId,
                            'order'      => $pId,
                            'ref'        => 'TXN-' . $pId,
                            'item'       => 'Partner Commission Payout',
                            'date'       => $ppayFmtUtcFallback($pDate),
                            'method'     => $pMethod,
                            'localSub'   => $pLocal,
                            'localFee'   => $ppayFmtLocal(0.0),
                            'localTotal' => $pLocal,
                            'billedTo'   => $ppayBilledTo,
                        ] : null;
                        ?>
                        <tr data-ppay-row>
                            <td data-label="Reference">
                                <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $ppayE($pId) ?></b>
                            </td>
                            <td data-label="Destination">
                                <span><?= $ppayE($pMethod) ?></span>
                            </td>
                            <td data-label="Date">
                                <time class="nv-ppay-date" datetime="<?= $ppayE($pDate) ?>" data-ppay-utc="<?= $ppayE($pDate) ?>"><?= $ppayE($ppayFmtUtcFallback($pDate)) ?></time>
                            </td>
                            <td class="is-right" data-label="Amount">
                                <span class="nv-ppay-amt"><?= $ppayE($pLocal) ?></span>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $ppayE($ppayStatusClass($pStatus)) ?>"><?= $ppayE($pStatus) ?></span>
                            </td>
                            <td class="is-right" data-label="Receipt">
                                <?php if ($isPaid && $rcpPayload !== null): ?>
                                    <button
                                        type="button"
                                        class="nv-pbtn nv-pbtn--ghost nv-ppay-rcp-btn"
                                        data-ppay-rcp="<?= $ppayE(json_encode($rcpPayload, $ppayJsonFlags)) ?>">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/>
                                            <line x1="8" y1="8" x2="16" y2="8"/>
                                            <line x1="8" y1="12" x2="14" y2="12"/>
                                        </svg>
                                        Receipt
                                    </button>
                                <?php else: ?>
                                    <span class="nv-ppay-dash" aria-label="Receipt unavailable">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Request Payout Modal -->
<div class="nv-ppay-modal" id="nv-ppay-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ppay-modal-h" hidden>
    <div class="nv-ppay-mbox">
        <div class="nv-ppay-minner">
            <div class="nv-ppay-mhead">
                <div>
                    <h3 id="nv-ppay-modal-h">Request payout</h3>
                    <p>Withdraw cleared commissions in <?= $ppayE($ppayCurrency) ?> directly to your verified destination account.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ppay-close-modal" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <div class="nv-ppay-meta">
                <div class="nv-ppay-meta-box is-wide">
                    <span>Destination bank</span>
                    <strong><?= $ppayE($ppayBank) ?></strong>
                </div>
                <div class="nv-ppay-meta-box">
                    <span>Minimum payout</span>
                    <strong id="nv-ppay-modal-min"><?= $ppayE($ppayFmtLocal($ppayMinLocal)) ?></strong>
                </div>
                <div class="nv-ppay-meta-box">
                    <span>Eligible balance</span>
                    <strong id="nv-ppay-modal-elig"><?= $ppayE(nv_part_fmt($ppayEligibleUsd)) ?></strong>
                </div>
            </div>

            <form id="nv-ppay-form" novalidate>
                <div class="nv-ppay-field-head">
                    <label for="nv-ppay-amount">Payout amount (<?= $ppayE($ppayCurrency) ?>)</label>
                    <button type="button" class="nv-ppay-max-btn" id="nv-ppay-fill-max">Use max eligible</button>
                </div>
                <div class="nv-ppay-input-wrap" id="nv-ppay-input-wrap">
                    <span class="nv-ppay-input-prefix"><?= $ppayE($ppaySymbol !== '' ? trim($ppaySymbol) : $ppayCurrency) ?></span>
                    <input
                        type="number"
                        id="nv-ppay-amount"
                        class="nv-ppay-input"
                        name="amount"
                        inputmode="decimal"
                        step="<?= $ppayDecimals > 0 ? '0.01' : '1' ?>"
                        min="0"
                        placeholder="<?= $ppayE(number_format($ppayMinLocal, $ppayDecimals, '.', '')) ?>"
                        autocomplete="off"
                        aria-describedby="nv-ppay-error">
                </div>
                <p class="nv-ppay-error" id="nv-ppay-error" role="alert" hidden></p>

                <div class="nv-ppay-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ppay-cancel-btn" style="height:40px;padding:0 16px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-ppay-submit-btn" style="height:40px;padding:0 20px">Submit request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const state = <?= json_encode($ppayJsState, $ppayJsonFlags) ?>;

    const curTrigger = document.getElementById('nv-ppay-cur-trigger');
    const openBtn = document.getElementById('nv-ppay-open-modal');
    const closeBtn = document.getElementById('nv-ppay-close-modal');
    const cancelBtn = document.getElementById('nv-ppay-cancel-btn');
    const modal = document.getElementById('nv-ppay-modal');
    const form = document.getElementById('nv-ppay-form');
    const amtInput = document.getElementById('nv-ppay-amount');
    const inputWrap = document.getElementById('nv-ppay-input-wrap');
    const errEl = document.getElementById('nv-ppay-error');
    const submitBtn = document.getElementById('nv-ppay-submit-btn');
    const fillMaxBtn = document.getElementById('nv-ppay-fill-max');

    const eligValEl = document.getElementById('nv-ppay-eligible-val');
    const pendValEl = document.getElementById('nv-ppay-pending-val');
    const paidValEl = document.getElementById('nv-ppay-paid-val');
    const modalEligEl = document.getElementById('nv-ppay-modal-elig');
    const countPillEl = document.getElementById('nv-ppay-count-pill');
    const tbody = document.getElementById('nv-ppay-tbody');

    const localDateFmt = (() => {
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

    function fmtLocal(localAmount) {
        const dec = Number.isInteger(state.decimals) ? state.decimals : 2;
        return String(state.symbol || '') + Number(localAmount || 0).toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function fmtFromUsd(usdAmount) {
        return fmtLocal(Number(usdAmount || 0) * Number(state.rate || 1));
    }

    function toLocalNumber(usdAmount) {
        const dec = Number.isInteger(state.decimals) ? state.decimals : 2;
        const factor = Math.pow(10, dec);
        return Math.floor((Number(usdAmount || 0) * Number(state.rate || 1) + 1e-9) * factor) / factor;
    }

    function formatUtcEl(el) {
        const raw = el.getAttribute('data-ppay-utc') || '';
        const dt = new Date(raw);
        if (!Number.isNaN(dt.getTime()) && localDateFmt) {
            el.textContent = localDateFmt.format(dt);
            el.title = 'UTC: ' + raw;
        }
    }

    // Format all initial UTC timestamps to viewer local time
    document.querySelectorAll('[data-ppay-utc]').forEach(formatUtcEl);

    function syncBalances() {
        const eligText = fmtFromUsd(state.eligibleUsd);
        if (eligValEl) eligValEl.textContent = eligText;
        if (pendValEl) pendValEl.textContent = fmtFromUsd(state.pendingUsd);
        if (paidValEl) paidValEl.textContent = fmtFromUsd(state.paidOutUsd);
        if (modalEligEl) modalEligEl.textContent = eligText;
    }

    function updateRowCount() {
        if (!countPillEl || !tbody) return;
        const n = tbody.querySelectorAll('[data-ppay-row]').length;
        countPillEl.textContent = n + ' ' + (n === 1 ? 'record' : 'records');
    }

    function clearError() {
        if (errEl) {
            errEl.textContent = '';
            errEl.hidden = true;
        }
        if (inputWrap) inputWrap.classList.remove('is-invalid');
        if (amtInput) amtInput.setAttribute('aria-invalid', 'false');
    }

    function showError(msg) {
        if (errEl) {
            errEl.textContent = msg;
            errEl.hidden = false;
        }
        if (inputWrap) inputWrap.classList.add('is-invalid');
        if (amtInput) {
            amtInput.setAttribute('aria-invalid', 'true');
            amtInput.focus();
        }
    }

    function openModal() {
        if (!modal) return;
        clearError();
        syncBalances();
        if (amtInput) amtInput.value = '';
        modal.hidden = false;
        setTimeout(() => { if (amtInput) amtInput.focus(); }, 30);
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
        clearError();
    }

    if (curTrigger) {
        curTrigger.addEventListener('click', () => {
            if (window.nvPartnerBar && typeof window.nvPartnerBar.openCurrencyModal === 'function') {
                window.nvPartnerBar.openCurrencyModal();
            }
        });
    }

    if (openBtn) openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    if (fillMaxBtn) {
        fillMaxBtn.addEventListener('click', () => {
            if (!amtInput) return;
            const dec = Number.isInteger(state.decimals) ? state.decimals : 2;
            const maxLocal = Math.max(0, toLocalNumber(state.eligibleUsd));
            amtInput.value = maxLocal.toFixed(dec);
            clearError();
            amtInput.focus();
        });
    }

    if (amtInput) {
        amtInput.addEventListener('input', () => {
            if (errEl && !errEl.hidden) clearError();
        });
    }

    // Strict receipt button handler (only rendered on Paid rows)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-ppay-rcp]');
        if (!btn) return;
        const raw = btn.getAttribute('data-ppay-rcp') || '';
        if (!raw) return;
        try {
            const payload = JSON.parse(raw);
            const dt = btn.closest('tr')?.querySelector('[data-ppay-utc]');
            if (dt && dt.textContent) payload.date = dt.textContent;
            if (typeof window.nvOpenReceipt === 'function') {
                window.nvOpenReceipt(payload);
            }
        } catch (err) {}
    });

    function prependPendingRow(refId, methodText, isoDate, localAmount) {
        if (!tbody) return;
        const tr = document.createElement('tr');
        tr.className = 'nv-ppay-row-new';
        tr.setAttribute('data-ppay-row', '');

        const tdRef = document.createElement('td');
        tdRef.setAttribute('data-label', 'Reference');
        const bRef = document.createElement('b');
        bRef.className = 'nv-mono';
        bRef.style.fontSize = '12.5px';
        bRef.style.color = 'var(--nv-ink)';
        bRef.textContent = refId;
        tdRef.appendChild(bRef);

        const tdDest = document.createElement('td');
        tdDest.setAttribute('data-label', 'Destination');
        tdDest.textContent = methodText;

        const tdDate = document.createElement('td');
        tdDate.setAttribute('data-label', 'Date');
        const tEl = document.createElement('time');
        tEl.className = 'nv-ppay-date';
        tEl.setAttribute('datetime', isoDate);
        tEl.setAttribute('data-ppay-utc', isoDate);
        tEl.textContent = isoDate;
        formatUtcEl(tEl);
        tdDate.appendChild(tEl);

        const tdAmt = document.createElement('td');
        tdAmt.className = 'is-right';
        tdAmt.setAttribute('data-label', 'Amount');
        const sAmt = document.createElement('span');
        sAmt.className = 'nv-ppay-amt';
        sAmt.textContent = fmtLocal(localAmount);
        tdAmt.appendChild(sAmt);

        const tdStatus = document.createElement('td');
        tdStatus.setAttribute('data-label', 'Status');
        const pill = document.createElement('span');
        pill.className = 'nv-pill is-warn';
        pill.textContent = 'Pending';
        tdStatus.appendChild(pill);

        // STRICT RULE: Pending rows render NO Receipt button
        const tdRcp = document.createElement('td');
        tdRcp.className = 'is-right';
        tdRcp.setAttribute('data-label', 'Receipt');
        const dash = document.createElement('span');
        dash.className = 'nv-ppay-dash';
        dash.setAttribute('aria-label', 'Receipt unavailable');
        dash.textContent = '-';
        tdRcp.appendChild(dash);

        tr.appendChild(tdRef);
        tr.appendChild(tdDest);
        tr.appendChild(tdDate);
        tr.appendChild(tdAmt);
        tr.appendChild(tdStatus);
        tr.appendChild(tdRcp);

        tbody.insertBefore(tr, tbody.firstChild);
        updateRowCount();
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearError();

            const rawVal = amtInput ? amtInput.value.trim() : '';
            const amountLocal = Number(rawVal);
            const eligibleLocal = toLocalNumber(state.eligibleUsd);
            const minLocal = Number(state.minPayout || 0);

            if (rawVal === '' || !Number.isFinite(amountLocal) || amountLocal <= 0) {
                showError('Enter a valid payout amount greater than zero.');
                return;
            }
            if (amountLocal + 1e-9 < minLocal) {
                showError('Amount is below the minimum payout threshold of ' + fmtLocal(minLocal) + '.');
                return;
            }
            if (amountLocal > eligibleLocal + 1e-9) {
                showError('Amount exceeds your eligible balance of ' + fmtLocal(eligibleLocal) + '.');
                return;
            }

            const amountUsd = Math.min(state.eligibleUsd, amountLocal / Number(state.rate || 1));
            const payload = {
                amount_local: amountLocal,
                amount_usd: Number(amountUsd.toFixed(2)),
                currency: state.currency,
                destination: state.bank,
            };

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            }

            let res = { ok: true, mode: 'preview' };
            try {
                if (window.nvPartnerApi && typeof window.nvPartnerApi.dispatch === 'function') {
                    res = await window.nvPartnerApi.dispatch('payouts.request', payload);
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit request';
                }
            }

            if (!res || !res.ok) {
                const fe = (window.nvPartnerUi && typeof window.nvPartnerUi.applyFieldErrors === 'function')
                    ? window.nvPartnerUi.applyFieldErrors(form, res && res.fieldErrors)
                    : '';
                showError(fe || (res && res.error) ? (fe || res.error) : 'Unable to submit payout request. Please try again.');
                return;
            }

            const serverRef = (res.data && (res.data.id || res.data.reference)) ? String(res.data.id || res.data.reference) : ('PAY-P' + state.nextSeq++);
            const nowIso = new Date().toISOString();

            state.eligibleUsd = Math.max(0, Number((state.eligibleUsd - amountUsd).toFixed(4)));
            state.pendingUsd = Number((state.pendingUsd + amountUsd).toFixed(4));
            syncBalances();
            prependPendingRow(serverRef, state.methodShort, nowIso, amountLocal);
            closeModal();

            if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
                window.nvPartnerUi.toast('Payout request ' + serverRef + ' for ' + fmtLocal(amountLocal) + ' submitted.');
            }
        });
    }
})();
</script>
