<?php

declare(strict_types=1);
/**
 * Customer Withdraw & Requests Page (app/dashboard/pages/withdraw.php)
 * Multi-currency wallet withdrawal flow organized into Tostra underline tabs.
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$wdrWallets    = (isset($nvCustomerWallets) && is_array($nvCustomerWallets) && !empty($nvCustomerWallets))
    ? $nvCustomerWallets
    : nv_get_wallets();
$wdrDefaultCur = (string) ($nvCustomerDefaultWallet ?? 'NGN');
$wdrInitCur    = strtoupper(trim((string) ($_GET['cur'] ?? $wdrDefaultCur)));
$wdrInitWallet = nv_find_wallet($wdrWallets, $wdrInitCur);
$wdrInitCode   = (string) $wdrInitWallet['code'];
$usdAvail      = (float) $wdrInitWallet['amount'];
$wdrPresetsByCode = static fn(string $c): array => match ($c) {
    'NGN'   => [10000, 25000, 50000],
    'KES'   => [1000, 2500, 5000],
    'GHS'   => [50, 100, 250],
    default => [25, 50, 100],
};
$wdrInitPresets = $wdrPresetsByCode($wdrInitCode);
$wdrInitVal     = (float) min($usdAvail > 0 ? $usdAvail : $wdrInitPresets[1], $wdrInitPresets[1]);
$wdrMinByCode   = static fn(string $c): float => match ($c) {
    'NGN'   => 1000.0,
    'KES'   => 200.0,
    'GHS'   => 20.0,
    default => 10.0,
};
$wdrInitMin     = $wdrMinByCode($wdrInitCode);
$wdrInitFee     = max(1.00 * (float) $wdrInitWallet['rate'], $wdrInitVal * 0.01);
$wdrInitNet     = max(0.0, $wdrInitVal - $wdrInitFee);
$wdrWalletMap   = [];
foreach ($wdrWallets as $ww) {
    $wdrWalletMap[$ww['code']] = [
        'code'     => $ww['code'],
        'symbol'   => $ww['symbol'],
        'decimals' => $ww['decimals'],
        'rate'     => $ww['rate'],
        'amount'   => $ww['amount'],
        'presets'  => $wdrPresetsByCode($ww['code']),
        'min'      => $wdrMinByCode($ww['code']),
    ];
}
$usdUsedMo   = 500.00;
$usdLimitMo  = 1000.00;
$isConverted = ($nvActiveCur !== 'USD');
$fxRate      = (float) $nvCurMeta['rate'];
$fxSymbol    = (string) $nvCurMeta['symbol'];
$fxDecimals  = (int) $nvCurMeta['decimals'];
$rateLabel   = $fxSymbol . number_format($fxRate, $fxDecimals) . '/$';

$nvDestinations = [
    [
        'id'      => 'bank_4417',
        'label'   => 'Bank account ending 4417',
        'short'   => 'Bank ending 4417',
        'sub'     => 'First Heritage Bank · Checking',
        'type'    => 'bank',
        'eta'     => '1 to 2 business days',
        'fee_pct' => 0.01,
        'fee_min' => 1.00,
    ],
    [
        'id'      => 'momo_208',
        'label'   => 'Mobile money ending 208',
        'short'   => 'Mobile money ending 208',
        'sub'     => 'MTN MoMo · Verified wallet',
        'type'    => 'momo',
        'eta'     => '5 to 30 minutes',
        'fee_pct' => 0.0075,
        'fee_min' => 0.50,
    ],
    [
        'id'      => 'bank_9012',
        'label'   => 'Bank account ending 9012',
        'short'   => 'Bank ending 9012',
        'sub'     => 'Access Global Bank · Savings',
        'type'    => 'bank',
        'eta'     => '1 to 2 business days',
        'fee_pct' => 0.01,
        'fee_min' => 1.00,
    ],
];

$nvWithdrawals = [
    ['id' => 'WDR-4821', 'ref' => 'PAY-994012', 'cur' => 'USD', 'date' => 'Nov 24, 10:15 AM', 'destination' => 'Bank account ending 4417', 'type' => 'bank', 'usd' => 120.00,   'fee' => 1.20,  'status' => 'Completed'],
    ['id' => 'WDR-4816', 'ref' => 'PAY-993488', 'cur' => 'NGN', 'date' => 'Nov 22, 4:42 PM',  'destination' => 'Bank account ending 9012', 'type' => 'bank', 'usd' => 25000.00, 'fee' => 250.0, 'status' => 'Under review'],
    ['id' => 'WDR-4809', 'ref' => 'PAY-992710', 'cur' => 'EUR', 'date' => 'Nov 19, 9:08 AM',  'destination' => 'Bank account ending 9012', 'type' => 'bank', 'usd' => 40.00,    'fee' => 0.40,  'status' => 'Approved'],
    ['id' => 'WDR-4798', 'ref' => 'PAY-991504', 'cur' => 'GHS', 'date' => 'Nov 15, 2:30 PM',  'destination' => 'Mobile money ending 208',  'type' => 'momo', 'usd' => 100.00,   'fee' => 0.75,  'status' => 'Completed'],
    ['id' => 'WDR-4784', 'ref' => 'PAY-990211', 'cur' => 'USD', 'date' => 'Nov 11, 6:19 PM',  'destination' => 'Bank account ending 4417', 'type' => 'bank', 'usd' => 180.00,   'fee' => 1.80,  'status' => 'Completed'],
    ['id' => 'WDR-4771', 'ref' => 'PAY-988990', 'cur' => 'NGN', 'date' => 'Nov 07, 11:54 AM', 'destination' => 'Bank account ending 9012', 'type' => 'bank', 'usd' => 50000.00, 'fee' => 500.0, 'status' => 'Rejected'],
    ['id' => 'WDR-4760', 'ref' => 'PAY-987612', 'cur' => 'GHS', 'date' => 'Nov 03, 3:05 PM',  'destination' => 'Mobile money ending 208',  'type' => 'momo', 'usd' => 85.00,    'fee' => 0.64,  'status' => 'Under review'],
    ['id' => 'WDR-4749', 'ref' => 'PAY-986104', 'cur' => 'USD', 'date' => 'Oct 29, 8:22 AM',  'destination' => 'Bank account ending 4417', 'type' => 'bank', 'usd' => 150.00,   'fee' => 1.50,  'status' => 'Completed'],
];

$statusList = ['All', 'Completed', 'Under review', 'Approved', 'Rejected'];
$statusCls  = static fn(string $st): string => match ($st) {
    'Completed'    => 'is-good',
    'Under review' => 'is-warn',
    'Approved'     => 'is-info',
    default        => 'is-bad',
};
$destSvg = static fn(string $type): string => $type === 'momo'
    ? '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>'
    : '<path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M4 10v11"/><path d="M20 10v11"/><path d="M8 14v3"/><path d="M12 14v3"/><path d="M16 14v3"/>';

$cntAll       = count($nvWithdrawals);
$activeWdrTab = (($_GET['tab'] ?? '') === 'history') ? 'history' : 'withdraw';
?>

<style>
.nv-wdr-balbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    margin-bottom: 18px;
}
.nv-wdr-balbar small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-bottom: 2px;
}
.nv-wdr-balbar b {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-wdr-balbar__local {
    text-align: right;
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-wdr-balbar__local span {
    display: block;
    font-weight: 600;
    color: var(--nv-ink-2);
    font-size: 13.5px;
}
.nv-wdr-field {
    margin-bottom: 16px;
}
.nv-wdr-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 7px;
}
.nv-wdr-select,
.nv-wdr-input {
    width: 100%;
    height: 44px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 14px var(--nv-font);
    outline: none;
    transition: border-color .18s var(--nv-ease), box-shadow .18s var(--nv-ease);
}
.nv-wdr-select:focus,
.nv-wdr-input:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-wdr-amtwrap {
    position: relative;
    display: flex;
    align-items: center;
}
.nv-wdr-amtwrap__cur {
    position: absolute;
    left: 14px;
    font: 600 13px var(--nv-mono);
    color: var(--nv-muted);
    pointer-events: none;
}
.nv-wdr-input--amt {
    padding-left: 52px;
    padding-right: 112px;
    font: 700 18px var(--nv-font);
    font-variant-numeric: tabular-nums;
    height: 50px;
}
.nv-wdr-amtwrap__local {
    position: absolute;
    right: 14px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
    pointer-events: none;
}
.nv-wdr-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 9px;
}
.nv-wdr-chip {
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 12px var(--nv-font);
    cursor: pointer;
    transition: all .15s var(--nv-ease);
}
.nv-wdr-chip:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
    background: var(--nv-accent-soft);
}
.nv-wdr-summary {
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    background: var(--nv-surface);
    padding: 14px 16px;
    margin: 4px 0 18px;
}
.nv-wdr-summary .nv-om-dl {
    margin: 0;
}
.nv-wdr-summary .nv-om-dl > div {
    padding: 6px 0;
}
.nv-wdr-err {
    display: none;
    margin: -6px 0 14px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--nv-bad);
}
.nv-wdr-err.is-show {
    display: block;
}
.nv-wdr-note {
    margin: 12px 0 0;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.45;
    text-align: center;
}
.nv-pin-boxes {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin: 18px 0 10px;
}
.nv-pin-boxes input {
    height: 54px;
    text-align: center;
    font: 700 22px var(--nv-mono);
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    outline: none;
    transition: border-color .15s var(--nv-ease), box-shadow .15s var(--nv-ease);
}
.nv-pin-boxes input:focus {
    border-color: var(--nv-accent);
    background: var(--nv-card);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
</style>

<div class="nv-ov" id="nv-withdraw-page">

    <!-- Tostra Underline Tabs: Withdraw | Withdrawal history -->
    <div class="nv-tabs" role="tablist" aria-label="Withdrawal sections">
        <button type="button" data-wdr-tab="withdraw" role="tab" aria-selected="<?= $activeWdrTab === 'withdraw' ? 'true' : 'false' ?>">
            Withdraw
        </button>
        <button type="button" data-wdr-tab="history" role="tab" aria-selected="<?= $activeWdrTab === 'history' ? 'true' : 'false' ?>">
            Withdrawal history
            <span class="nv-tabs__badge" id="nv-wdr-hcnt"><?= $cntAll ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Focused Withdraw Form -->
    <div id="nv-wdr-panel-withdraw" role="tabpanel"<?= $activeWdrTab === 'withdraw' ? '' : ' hidden' ?>>
        <section class="nv-card" aria-label="Withdraw funds form" style="max-width:760px">
            <div class="nv-chead" style="margin-bottom:14px">
                <div>
                    <h2>Request withdrawal</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Move funds from any currency wallet to a verified payout method</small>
                </div>
                <span class="nv-pill is-good">Instant review</span>
            </div>

            <div class="nv-wdr-balbar">
                <div>
                    <small id="nv-wdr-bal-lbl">Available <?= htmlspecialchars($wdrInitCode, ENT_QUOTES, 'UTF-8') ?> balance</small>
                    <b id="nv-wdr-avail-usd"><?= nv_fmt_money((float) $wdrInitWallet['amount'], $wdrInitCode) ?></b>
                </div>
                <div style="min-width:190px">
                    <select id="nv-wdr-currency" class="nv-wdr-select" aria-label="Source wallet currency" style="height:38px;font-family:var(--nv-mono);font-size:12.5px">
                        <?php foreach ($wdrWallets as $ww): ?>
                            <option value="<?= htmlspecialchars($ww['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $ww['code'] === $wdrInitCode ? ' selected' : '' ?>>
                                <?= htmlspecialchars($ww['code'] . ' (' . nv_fmt_money((float) $ww['amount'], $ww['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <form id="nv-wdr-form" novalidate>
                <div class="nv-wdr-field">
                    <label class="nv-wdr-label" for="nv-wdr-dest">
                        <span>Destination account</span>
                        <a href="index.php?page=payment-methods" style="font-weight:600;color:var(--nv-accent-text);font-size:12px">Manage</a>
                    </label>
                    <select class="nv-wdr-select" id="nv-wdr-dest" name="destination">
                        <?php foreach ($nvDestinations as $d): ?>
                            <option
                                value="<?= htmlspecialchars($d['id'], ENT_QUOTES, 'UTF-8') ?>"
                                data-label="<?= htmlspecialchars($d['label'], ENT_QUOTES, 'UTF-8') ?>"
                                data-type="<?= htmlspecialchars($d['type'], ENT_QUOTES, 'UTF-8') ?>"
                                data-eta="<?= htmlspecialchars($d['eta'], ENT_QUOTES, 'UTF-8') ?>"
                                data-pct="<?= htmlspecialchars((string) $d['fee_pct'], ENT_QUOTES, 'UTF-8') ?>"
                                data-min="<?= htmlspecialchars((string) $d['fee_min'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <?= htmlspecialchars($d['label'] . ' (' . $d['sub'] . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="nv-wdr-field">
                    <label class="nv-wdr-label" for="nv-wdr-amt">
                        <span id="nv-wdr-amt-lbl">Amount to withdraw (<?= htmlspecialchars($wdrInitCode, ENT_QUOTES, 'UTF-8') ?>)</span>
                        <span id="nv-wdr-min-lbl" style="font-weight:500;color:var(--nv-muted);font-size:12px">Min <?= htmlspecialchars(nv_fmt_money($wdrInitMin, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?></span>
                    </label>
                    <div class="nv-wdr-amtwrap">
                        <span class="nv-wdr-amtwrap__cur" id="nv-wdr-cur-tag"><?= htmlspecialchars($wdrInitCode, ENT_QUOTES, 'UTF-8') ?></span>
                        <input
                            class="nv-wdr-input nv-wdr-input--amt"
                            id="nv-wdr-amt"
                            name="amount"
                            type="number"
                            min="<?= htmlspecialchars((string) $wdrInitMin, ENT_QUOTES, 'UTF-8') ?>"
                            step="0.01"
                            value="<?= htmlspecialchars((string) $wdrInitVal, ENT_QUOTES, 'UTF-8') ?>"
                            inputmode="decimal"
                            placeholder="0.00"
                        >
                        <span class="nv-wdr-amtwrap__local" id="nv-wdr-amt-local"></span>
                    </div>
                    <div class="nv-wdr-presets" id="nv-wdr-presets">
                        <?php foreach ($wdrInitPresets as $wp): ?>
                            <button type="button" class="nv-wdr-chip" data-wdr-preset="<?= $wp ?>"><?= htmlspecialchars(nv_fmt_money((float) $wp, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?></button>
                        <?php endforeach; ?>
                        <button type="button" class="nv-wdr-chip" data-wdr-preset="max">Max (<?= htmlspecialchars(nv_fmt_money($usdAvail, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?>)</button>
                    </div>
                </div>

                <p class="nv-wdr-err" id="nv-wdr-err" role="alert"></p>

                <div class="nv-wdr-summary" aria-live="polite">
                    <dl class="nv-om-dl">
                        <div><dt>Withdrawal amount</dt><dd id="nv-wdr-sum-amt"><?= htmlspecialchars(nv_fmt_money($wdrInitVal, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Processing fee</dt><dd id="nv-wdr-sum-fee"><?= htmlspecialchars(nv_fmt_money($wdrInitFee, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Estimated arrival</dt><dd id="nv-wdr-sum-eta">1 to 2 business days</dd></div>
                        <div style="border-top:1px dashed var(--nv-line-2);margin-top:4px;padding-top:9px">
                            <dt style="font-weight:700;color:var(--nv-ink)">Net payout</dt>
                            <dd id="nv-wdr-sum-net" style="font-size:15px;font-weight:700;color:var(--nv-good)"><?= htmlspecialchars(nv_fmt_money($wdrInitNet, $wdrInitCode), ENT_QUOTES, 'UTF-8') ?></dd>
                        </div>
                        <?php if ($isConverted): ?>
                            <div><dt>Display payout preview</dt><dd id="nv-wdr-sum-local" style="color:var(--nv-accent-text);font-weight:600"></dd></div>
                        <?php endif; ?>
                    </dl>
                </div>

                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-wdr-submit" style="width:100%;height:44px;font-size:14px">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Review &amp; withdraw
                </button>

                <p class="nv-wdr-note">
                    Payouts settle only to verified accounts in your legal name and require your 4-digit security PIN.
                </p>
            </form>
        </section>
    </div>

    <!-- Tab 2: Withdrawal History Flush Table -->
    <div id="nv-wdr-panel-history" role="tabpanel"<?= $activeWdrTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush" aria-label="Withdrawal requests history">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Withdrawal requests</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Use View receipt on any completed payout to preview or download</small>
                </div>
                <div class="nv-mkt-search" style="max-width:290px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-wdr-q" placeholder="Search ID or destination..." autocomplete="off">
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist" aria-label="Withdrawal status filter" id="nv-wdr-pills">
                <?php foreach ($statusList as $i => $st):
                    $cnt = $st === 'All'
                        ? $cntAll
                        : count(array_filter($nvWithdrawals, static fn($w) => $w['status'] === $st));
                ?>
                    <button
                        type="button"
                        class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                        data-wdr-filter="<?= htmlspecialchars(strtolower($st), ENT_QUOTES, 'UTF-8') ?>"
                        role="tab"
                        aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                    >
                        <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-wdr-table">
                    <thead>
                        <tr>
                            <th>Withdrawal &amp; destination</th>
                            <th>Requested</th>
                            <th>Currency</th>
                            <th>Status</th>
                            <th class="is-right">Amount</th>
                            <th class="is-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-wdr-tbody">
                        <?php foreach ($nvWithdrawals as $w):
                            $isDone = $w['status'] === 'Completed';
                            $netUsd = max(0, (float) $w['usd'] - (float) $w['fee']);
                            $rcpPayload = $isDone ? htmlspecialchars(json_encode([
                                'inv'        => $w['id'],
                                'order'      => $w['ref'],
                                'ref'        => $w['id'],
                                'item'       => 'Withdrawal to ' . $w['destination'],
                                'date'       => $w['date'],
                                'method'     => $w['destination'],
                                'localSub'   => nv_fmt_money((float) $w['usd'], $w['cur']),
                                'localFee'   => nv_fmt_money((float) $w['fee'], $w['cur']),
                                'localTotal' => nv_fmt_money($netUsd, $w['cur']),
                            ]), ENT_QUOTES, 'UTF-8') : '';
                        ?>
                            <tr
                                data-wdr-row
                                data-status="<?= htmlspecialchars(strtolower($w['status']), ENT_QUOTES, 'UTF-8') ?>"
                                data-q="<?= htmlspecialchars(strtolower($w['id'] . ' ' . $w['ref'] . ' ' . $w['destination'] . ' ' . $w['status']), ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <td>
                                    <div class="nv-ord-cell">
                                        <span class="nv-ord-ico <?= $w['type'] === 'momo' ? 'tone-emerald' : 'tone-blue' ?>" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $destSvg($w['type']) ?></svg>
                                        </span>
                                        <div class="nv-ord-copy">
                                            <b><?= htmlspecialchars($w['destination'], ENT_QUOTES, 'UTF-8') ?></b>
                                            <span class="nv-mono"><?= htmlspecialchars($w['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-hide-phone><?= htmlspecialchars($w['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-hide-phone><span class="nv-mono" style="font-weight:700"><?= htmlspecialchars($w['cur'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><span class="nv-pill <?= $statusCls($w['status']) ?>"><?= htmlspecialchars($w['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right">
                                    <b><?= nv_fmt_money((float) $w['usd'], $w['cur']) ?></b>
                                </td>
                                <td class="is-right">
                                    <?php if ($isDone): ?>
                                        <button type="button" class="nv-rcp-btn" data-rcp-open="<?= $rcpPayload ?>">
                                            <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                                            <span>View receipt</span>
                                        </button>
                                    <?php else: ?>
                                        <span style="font-size:12px;color:var(--nv-muted)"><?= $w['status'] === 'Rejected' ? 'Unavailable' : 'Pending' ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-wdr-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No matching withdrawal requests</b>
                <p>Try another search term or switch back to all statuses.</p>
                <button type="button" class="nv-link-pill" id="nv-wdr-reset" style="margin-top:8px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                    Reset filters
                </button>
            </div>

            <div class="nv-tablefoot" id="nv-wdr-foot">
                <span id="nv-wdr-info"></span>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            All withdrawal balances are debited from your immutable USD ledger when submitted. Rejected requests are automatically refunded to your available balance.
        </p>
    </div>

</div>

<!-- PIN Confirmation Modal -->
<div class="nv-qmodal" id="nv-wdr-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-wm-title" style="max-width:420px">
        <button type="button" class="nv-qmodal__close" id="nv-wm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <h2 id="nv-wm-title" style="margin:0 0 4px">Confirm withdrawal</h2>
            <p style="margin:0 0 16px;font-size:13px;color:var(--nv-muted)">Enter your 4-digit security PIN to authorise this payout request.</p>

            <div class="nv-wdr-summary" style="margin:0 0 16px">
                <dl class="nv-om-dl">
                    <div><dt>Destination</dt><dd id="nv-wm-dest"></dd></div>
                    <div><dt>Amount</dt><dd id="nv-wm-amt"></dd></div>
                    <div><dt>Fee</dt><dd id="nv-wm-fee"></dd></div>
                    <div><dt>Net payout</dt><dd id="nv-wm-net" style="font-weight:700;color:var(--nv-good)"></dd></div>
                </dl>
            </div>

            <div class="nv-pin-boxes" id="nv-wm-pins" aria-label="4-digit security PIN">
                <input type="password" inputmode="numeric" maxlength="1" aria-label="PIN digit 1">
                <input type="password" inputmode="numeric" maxlength="1" aria-label="PIN digit 2">
                <input type="password" inputmode="numeric" maxlength="1" aria-label="PIN digit 3">
                <input type="password" inputmode="numeric" maxlength="1" aria-label="PIN digit 4">
            </div>
            <p class="nv-wdr-err" id="nv-wm-err" role="alert" style="margin:6px 0 14px"></p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-wm-cancel" style="height:42px">Cancel</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-wm-confirm" style="height:42px">Confirm payout</button>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-wdr-toast" role="status" aria-live="polite"></div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<script>
(function () {
    'use strict';
    const FX_RATE = <?= json_encode($fxRate) ?>;
    const FX_SYM  = <?= json_encode($fxSymbol) ?>;
    const FX_DEC  = <?= json_encode($fxDecimals) ?>;
    const FX_CODE = <?= json_encode($nvActiveCur) ?>;
    const IS_CONV = <?= json_encode($isConverted) ?>;
    let availUsd  = <?= json_encode($usdAvail) ?>;

    const RCP_ICO = '<span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>';
    const wdrWallets  = <?= json_encode($wdrWalletMap) ?>;
    const wdrCurSel   = document.getElementById('nv-wdr-currency');
    const wdrSubmit   = document.getElementById('nv-wdr-submit');
    const presetsWrap = document.getElementById('nv-wdr-presets');
    let wdrCode       = <?= json_encode($wdrInitCode) ?>;

    if (window.nvCustomerWallets) {
        window.nvCustomerWallets.list().forEach((sw) => {
            if (wdrWallets[sw.code]) wdrWallets[sw.code].amount = Number(sw.amount || 0);
        });
        if (wdrCurSel) {
            window.nvCustomerWallets.syncSelect(wdrCurSel, wdrCode);
            wdrCode = wdrCurSel.value || wdrCode;
        }
    }

    const wdrW        = () => wdrWallets[wdrCode] || wdrWallets.USD;
    availUsd          = wdrW().amount;
    const fmtUsd = (n) => {
        if (window.nvCustomerWallets) return window.nvCustomerWallets.fmtNative(n, wdrCode);
        const w = wdrW();
        return w.symbol + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: w.decimals, maximumFractionDigits: w.decimals });
    };
    const fmtLoc = fmtUsd;
    const fmtDisplayFromUsd = (usd) => FX_SYM + (Number(usd || 0) * FX_RATE).toLocaleString('en-US', { minimumFractionDigits: FX_DEC, maximumFractionDigits: FX_DEC });
    const escHtml = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function rebuildWdrPresets() {
        if (!presetsWrap) return;
        const w = wdrW();
        const presets = w.presets || [25, 50, 100];
        presetsWrap.innerHTML = presets.map((p) =>
            `<button type="button" class="nv-wdr-chip" data-wdr-preset="${p}">${fmtUsd(p)}</button>`
        ).join('') + `<button type="button" class="nv-wdr-chip" data-wdr-preset="max">Max (${fmtUsd(availUsd)})</button>`;
        presetsWrap.querySelectorAll('[data-wdr-preset]').forEach((b) => {
            b.addEventListener('click', () => {
                if (!amtEl) return;
                const p = b.dataset.wdrPreset;
                amtEl.value = p === 'max'
                    ? (w.decimals === 0 ? String(Math.floor(availUsd)) : availUsd.toFixed(2))
                    : (w.decimals === 0 ? String(Number(p)) : parseFloat(p).toFixed(2));
                calc();
            });
        });
    }

    wdrCurSel?.addEventListener('change', () => {
        wdrCode = wdrCurSel.value;
        const w = wdrW();
        availUsd = w.amount;
        const bl = document.getElementById('nv-wdr-bal-lbl');
        const al = document.getElementById('nv-wdr-amt-lbl');
        const ml = document.getElementById('nv-wdr-min-lbl');
        const ct = document.getElementById('nv-wdr-cur-tag');
        if (bl) bl.textContent = 'Available ' + wdrCode + ' balance';
        if (al) al.textContent = 'Amount to withdraw (' + wdrCode + ')';
        if (ml) ml.textContent = 'Min ' + fmtUsd(w.min || 10);
        if (ct) ct.textContent = wdrCode;
        if (availEl) availEl.textContent = fmtUsd(availUsd);
        if (amtEl) {
            amtEl.min = String(w.min || 10);
            const defPreset = (w.presets && w.presets[1]) || 50;
            amtEl.value = String(availUsd > 0 ? Math.min(availUsd, defPreset) : defPreset);
        }
        rebuildWdrPresets();
        calc();
    });

    const toast = document.getElementById('nv-wdr-toast');
    let toastTimer;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2600);
    }

    /* Tostra Underline Tabs: Withdraw | Withdrawal history */
    const pWithdraw = document.getElementById('nv-wdr-panel-withdraw');
    const pHistory  = document.getElementById('nv-wdr-panel-history');
    const wdrTabs   = Array.from(document.querySelectorAll('[data-wdr-tab]'));
    const hBadge    = document.getElementById('nv-wdr-hcnt');

    function switchWdrTab(tab) {
        const isHist = (tab === 'history');
        if (pWithdraw) pWithdraw.hidden = isHist;
        if (pHistory) pHistory.hidden = !isHist;
        wdrTabs.forEach((b) => b.setAttribute('aria-selected', b.dataset.wdrTab === tab ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isHist) u.searchParams.set('tab', 'history');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    wdrTabs.forEach((b) => b.addEventListener('click', () => switchWdrTab(b.dataset.wdrTab)));

    /* Form live calculations */
    const form     = document.getElementById('nv-wdr-form');
    const destEl   = document.getElementById('nv-wdr-dest');
    const amtEl    = document.getElementById('nv-wdr-amt');
    const amtLocal = document.getElementById('nv-wdr-amt-local');
    const errEl    = document.getElementById('nv-wdr-err');
    const sumAmt   = document.getElementById('nv-wdr-sum-amt');
    const sumFee   = document.getElementById('nv-wdr-sum-fee');
    const sumEta   = document.getElementById('nv-wdr-sum-eta');
    const sumNet   = document.getElementById('nv-wdr-sum-net');
    const sumLocal = document.getElementById('nv-wdr-sum-local');
    const availEl  = document.getElementById('nv-wdr-avail-usd');

    function calc() {
        if (!destEl || !amtEl) return null;
        const w = wdrW();
        const opt = destEl.options[destEl.selectedIndex];
        const pct = parseFloat(opt.dataset.pct || '0.01');
        const minFeeUsd = parseFloat(opt.dataset.min || '1');
        const minFee = minFeeUsd * Number(w.rate || 1);
        const eta = opt.dataset.eta || '1 to 2 business days';
        const val = parseFloat(amtEl.value);
        const amt = Number.isFinite(val) && val > 0 ? val : 0;
        const fee = amt > 0 ? Math.max(minFee, amt * pct) : 0;
        const net = Math.max(0, amt - fee);

        if (sumAmt) sumAmt.textContent = fmtUsd(amt);
        if (sumFee) sumFee.textContent = fmtUsd(fee);
        if (sumEta) sumEta.textContent = eta;
        if (sumNet) sumNet.textContent = fmtUsd(net);
        const netDisp = fmtDisplayFromUsd(net / Number(w.rate || 1));
        if (amtLocal) amtLocal.textContent = IS_CONV && amt > 0 ? '≈ ' + fmtDisplayFromUsd(amt / Number(w.rate || 1)) : '';
        if (sumLocal) sumLocal.textContent = netDisp;

        const minReq = Number(w.min || 10);
        const overBal = amt > availUsd;
        const underMin = amt > 0 && amt < minReq;
        if (errEl) {
            if (overBal) {
                errEl.textContent = 'Amount exceeds your available ' + wdrCode + ' balance of ' + fmtUsd(availUsd) + '.';
                errEl.classList.add('is-show');
            } else if (underMin) {
                errEl.textContent = 'Minimum withdrawal amount is ' + fmtUsd(minReq) + '.';
                errEl.classList.add('is-show');
            } else {
                errEl.classList.remove('is-show');
            }
        }
        if (wdrSubmit) {
            const blocked = overBal || availUsd < minReq;
            wdrSubmit.disabled = blocked;
            wdrSubmit.style.opacity = blocked ? '0.55' : '1';
        }

        return { opt, amt, fee, net, eta, minReq };
    }

    destEl?.addEventListener('change', () => { calc(); });
    amtEl?.addEventListener('input', () => { calc(); });
    rebuildWdrPresets();
    calc();

    /* PIN confirm modal */
    const modal = document.getElementById('nv-wdr-modal');
    const pins  = Array.from(document.querySelectorAll('#nv-wm-pins input'));
    const wmErr = document.getElementById('nv-wm-err');
    let pending = null;

    function openModal(data) {
        if (!modal) return;
        pending = data;
        const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
        setText('nv-wm-dest', data.opt.dataset.label || '');
        setText('nv-wm-amt', fmtUsd(data.amt));
        setText('nv-wm-fee', fmtUsd(data.fee));
        setText('nv-wm-net', fmtUsd(data.net) + (IS_CONV ? ' (≈ ' + fmtLoc(data.net) + ')' : ''));
        wmErr?.classList.remove('is-show');
        pins.forEach((p) => { p.value = ''; });
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(() => pins[0]?.focus(), 80);
    }
    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        pending = null;
    }

    pins.forEach((p, idx) => {
        p.addEventListener('input', () => {
            p.value = p.value.replace(/\D/g, '').slice(0, 1);
            wmErr?.classList.remove('is-show');
            if (p.value && idx < pins.length - 1) pins[idx + 1].focus();
        });
        p.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !p.value && idx > 0) pins[idx - 1].focus();
        });
    });

    document.getElementById('nv-wm-close')?.addEventListener('click', closeModal);
    document.getElementById('nv-wm-cancel')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal?.classList.contains('is-open')) closeModal(); });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const data = calc();
        if (!data) return;
        if (data.amt < data.minReq) {
            if (errEl) {
                errEl.textContent = 'Minimum withdrawal amount is ' + fmtUsd(data.minReq) + '.';
                errEl.classList.add('is-show');
            }
            amtEl?.focus();
            return;
        }
        if (data.amt > availUsd) {
            if (errEl) {
                errEl.textContent = 'Amount exceeds your available ' + wdrCode + ' balance of ' + fmtUsd(availUsd) + '.';
                errEl.classList.add('is-show');
            }
            amtEl?.focus();
            return;
        }
        errEl?.classList.remove('is-show');
        openModal(data);
    });

    /* Requests table filtering */
    const tbody    = document.getElementById('nv-wdr-tbody');
    const qInput   = document.getElementById('nv-wdr-q');
    const pillBtns = Array.from(document.querySelectorAll('button[data-wdr-filter]'));
    const tableEl  = document.getElementById('nv-wdr-table');
    const emptyEl  = document.getElementById('nv-wdr-empty');
    const footEl   = document.getElementById('nv-wdr-foot');
    const infoEl   = document.getElementById('nv-wdr-info');
    let curFilter  = 'all';

    function updateCounts() {
        if (!tbody) return;
        const rows = Array.from(tbody.querySelectorAll('[data-wdr-row]'));
        pillBtns.forEach((b) => {
            const f = b.dataset.wdrFilter;
            const c = f === 'all' ? rows.length : rows.filter((r) => r.dataset.status === f).length;
            const span = b.querySelector('span');
            if (span) span.textContent = String(c);
        });
        if (hBadge) hBadge.textContent = String(rows.length);
    }

    function renderTable() {
        if (!tbody) return;
        const rows = Array.from(tbody.querySelectorAll('[data-wdr-row]'));
        const q = ((qInput && qInput.value) || '').trim().toLowerCase();
        let shown = 0;
        rows.forEach((r) => {
            const ok = (curFilter === 'all' || r.dataset.status === curFilter) && (!q || (r.dataset.q || '').includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        if (tableEl) tableEl.style.display = shown > 0 ? '' : 'none';
        if (emptyEl) emptyEl.hidden = shown > 0;
        if (footEl) footEl.style.display = shown > 0 ? '' : 'none';
        if (infoEl) infoEl.innerHTML = `Showing <b>${shown}</b> withdrawal request${shown === 1 ? '' : 's'}`;
    }

    pillBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curFilter = b.dataset.wdrFilter;
            pillBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            renderTable();
        });
    });
    qInput?.addEventListener('input', renderTable);
    document.getElementById('nv-wdr-reset')?.addEventListener('click', () => {
        if (qInput) qInput.value = '';
        curFilter = 'all';
        pillBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        renderTable();
    });

    document.getElementById('nv-wm-confirm')?.addEventListener('click', () => {
        const code = pins.map((p) => p.value).join('');
        if (code.length < 4) {
            if (wmErr) {
                wmErr.textContent = 'Please enter all 4 digits of your security PIN.';
                wmErr.classList.add('is-show');
            }
            return;
        }
        if (!pending) return;

        const id = 'WDR-' + Math.floor(4822 + Math.random() * 900);
        const ref = 'PAY-' + Math.floor(995000 + Math.random() * 4000);
        const label = pending.opt.dataset.label || '';
        const type = pending.opt.dataset.type || 'bank';
        const icoTone = type === 'momo' ? 'tone-emerald' : 'tone-blue';
        const icoPath = type === 'momo'
            ? '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>'
            : '<path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M4 10v11"/><path d="M20 10v11"/><path d="M8 14v3"/><path d="M12 14v3"/><path d="M16 14v3"/>';

        const rcp = {
            inv: id,
            order: ref,
            ref: id,
            item: 'Withdrawal to ' + label,
            date: 'Just now',
            method: label,
            localSub: fmtLoc(pending.amt),
            localFee: fmtLoc(pending.fee),
            localTotal: fmtLoc(pending.net),
        };

        if (window.nvCustomerWallets) {
            if (!window.nvCustomerWallets.debitNative(pending.amt, wdrCode)) {
                if (wmErr) {
                    wmErr.textContent = 'Insufficient ' + wdrCode + ' balance.';
                    wmErr.classList.add('is-show');
                }
                return;
            }
            const uw = window.nvCustomerWallets.get(wdrCode);
            availUsd = Number(uw ? uw.amount : Math.max(0, availUsd - pending.amt));
            wdrW().amount = availUsd;
            if (wdrCurSel) window.nvCustomerWallets.syncSelect(wdrCurSel, wdrCode);
        } else {
            availUsd = Math.max(0, availUsd - pending.amt);
            wdrW().amount = availUsd;
        }
        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('wallet.withdraw', {
                id,
                ref,
                wallet: wdrCode,
                destination: pending.opt.value,
                destination_label: label,
                amount: pending.amt,
                fee: pending.fee,
                net: pending.net,
            });
        }
        if (availEl) availEl.textContent = fmtUsd(availUsd);
        rebuildWdrPresets();

        if (tbody) {
            const tr = document.createElement('tr');
            tr.setAttribute('data-wdr-row', '');
            tr.dataset.status = 'completed';
            tr.dataset.q = (id + ' ' + ref + ' ' + label + ' ' + wdrCode + ' completed').toLowerCase();
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-ord-ico ${icoTone}" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">${icoPath}</svg>
                        </span>
                        <div class="nv-ord-copy">
                            <b>${escHtml(label)}</b>
                            <span class="nv-mono">${escHtml(id)}</span>
                        </div>
                    </div>
                </td>
                <td data-hide-phone>Just now</td>
                <td data-hide-phone><span class="nv-mono" style="font-weight:700">${escHtml(wdrCode)}</span></td>
                <td><span class="nv-pill is-good">Completed</span></td>
                <td class="is-right">
                    <b>${fmtUsd(pending.amt)}</b>
                </td>
                <td class="is-right">
                    <button type="button" class="nv-rcp-btn" data-rcp-open='${JSON.stringify(rcp).replace(/'/g, '&#39;')}'>
                        ${RCP_ICO}
                        <span>View receipt</span>
                    </button>
                </td>
            `;
            tbody.prepend(tr);
        }

        closeModal();
        if (amtEl) amtEl.value = '';
        calc();
        updateCounts();
        renderTable();
        switchWdrTab('history');
        showToast(`Withdrawal ${id} completed.`);
    });

    renderTable();
})();
</script>
