<?php

declare(strict_types=1);
/**
 * Add Money & Deposits (app/dashboard/pages/deposits.php)
 * Multi-currency wallet funding flow aligned with core/data/datasets.php (deposits)
 * and core/data/forms.php (deposit).
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$depWallets    = (isset($nvCustomerWallets) && is_array($nvCustomerWallets) && !empty($nvCustomerWallets))
    ? $nvCustomerWallets
    : nv_get_wallets();
$depDefaultCur = (string) ($nvCustomerDefaultWallet ?? 'NGN');
$depInitCur    = strtoupper(trim((string) ($_GET['cur'] ?? $depDefaultCur)));
$depInitWallet = nv_find_wallet($depWallets, $depInitCur);
$depInitCode   = (string) $depInitWallet['code'];
$usdAvail      = (float) $depInitWallet['amount'];
$depWalletMap  = [];
foreach ($depWallets as $dw) {
    $depWalletMap[$dw['code']] = [
        'code'     => $dw['code'],
        'name'     => $dw['name'],
        'symbol'   => $dw['symbol'],
        'decimals' => $dw['decimals'],
        'rate'     => $dw['rate'],
        'amount'   => $dw['amount'],
        'presets'  => match ($dw['code']) {
            'NGN'   => [10000, 25000, 50000, 100000, 250000],
            'KES'   => [1000, 2500, 5000, 10000, 25000],
            'GHS'   => [100, 250, 500, 1000, 2500],
            default => [25, 50, 100, 250, 500],
        },
    ];
}
$monthlyUsed   = 500.00;
$monthlyLimit  = 1000.00;
$monthlyPct    = (int) min(100, round(($monthlyUsed / $monthlyLimit) * 100));
$isConverted   = ($nvActiveCur !== 'USD');
$activeRate    = (float) $nvCurMeta['rate'];
$activeSymbol  = (string) $nvCurMeta['symbol'];
$activeDec     = (int) $nvCurMeta['decimals'];
$rateLabel     = $activeSymbol . number_format($activeRate, $activeDec) . '/$';

$nvMethods = [
    [
        'key'   => 'card',
        'label' => 'Card',
        'desc'  => 'Visa or Mastercard',
        'eta'   => 'Instant',
        'svg'   => '<rect x="2" y="5" width="20" height="14" rx="2.5"/><line x1="2" y1="10" x2="22" y2="10"/>',
    ],
    [
        'key'   => 'bank',
        'label' => 'Bank transfer',
        'desc'  => 'Local or wire account',
        'eta'   => '5 to 15 min',
        'svg'   => '<path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M6 10v8"/><path d="M10 10v8"/><path d="M14 10v8"/><path d="M18 10v8"/>',
    ],
    [
        'key'   => 'momo',
        'label' => 'Mobile money',
        'desc'  => 'MTN, Airtel, M-Pesa',
        'eta'   => 'Instant',
        'svg'   => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
    ],
    [
        'key'   => 'ussd',
        'label' => 'USSD',
        'desc'  => 'Dial bank short code',
        'eta'   => '1 to 3 min',
        'svg'   => '<rect x="4" y="4" width="4" height="4" rx="1"/><rect x="10" y="4" width="4" height="4" rx="1"/><rect x="16" y="4" width="4" height="4" rx="1"/><rect x="4" y="10" width="4" height="4" rx="1"/><rect x="10" y="10" width="4" height="4" rx="1"/><rect x="16" y="10" width="4" height="4" rx="1"/><rect x="10" y="16" width="4" height="4" rx="1"/>',
    ],
    [
        'key'   => 'voucher',
        'label' => 'Voucher',
        'desc'  => 'Redeem prepaid PIN',
        'eta'   => 'Instant',
        'svg'   => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
    ],
];

$nvDeposits = [
    ['id' => 'DEP-4402', 'ref' => 'TXN-990910', 'cur' => 'USD', 'date' => 'Nov 24, 1:02 PM',  'method' => 'Card',          'detail' => 'Visa ending 4417',          'tone' => 'emerald', 'amount' => 150.00,   'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'DEP-4381', 'ref' => 'TXN-987501', 'cur' => 'NGN', 'date' => 'Nov 12, 8:28 AM',  'method' => 'Bank transfer', 'detail' => 'Bank account ending 9012',  'tone' => 'blue',    'amount' => 45000.00, 'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'DEP-4369', 'ref' => 'TXN-986410', 'cur' => 'GHS', 'date' => 'Nov 09, 4:45 PM',  'method' => 'Mobile money',  'detail' => 'MTN MoMo ending 5531',      'tone' => 'orange',  'amount' => 260.00,   'fee' => 0.00, 'status' => 'Pending'],
    ['id' => 'DEP-4355', 'ref' => 'TXN-985012', 'cur' => 'NGN', 'date' => 'Nov 04, 11:18 AM', 'method' => 'USSD',          'detail' => 'Bank USSD transfer',        'tone' => 'violet',  'amount' => 50000.00, 'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'DEP-4340', 'ref' => 'TXN-983904', 'cur' => 'USD', 'date' => 'Oct 29, 7:12 PM',  'method' => 'Voucher',       'detail' => 'Prepaid voucher PIN',       'tone' => 'teal',    'amount' => 25.00,    'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'DEP-4328', 'ref' => 'TXN-982651', 'cur' => 'EUR', 'date' => 'Oct 22, 2:55 PM',  'method' => 'Card',          'detail' => 'Mastercard ending 2208',    'tone' => 'slate',   'amount' => 75.00,    'fee' => 0.00, 'status' => 'Failed'],
    ['id' => 'DEP-4312', 'ref' => 'TXN-981140', 'cur' => 'GBP', 'date' => 'Oct 15, 9:40 AM',  'method' => 'Bank transfer', 'detail' => 'Bank account ending 9012',  'tone' => 'blue',    'amount' => 120.00,   'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'DEP-4299', 'ref' => 'TXN-979820', 'cur' => 'KES', 'date' => 'Oct 08, 6:05 PM',  'method' => 'Mobile money',  'detail' => 'M-Pesa ending 5531',        'tone' => 'orange',  'amount' => 5000.00,  'fee' => 0.00, 'status' => 'Pending'],
];

$statusCls = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};

$methodSvgMap = [];
foreach ($nvMethods as $m) {
    $methodSvgMap[$m['label']] = $m['svg'];
}

$cntAll       = count($nvDeposits);
$cntCompleted = count(array_filter($nvDeposits, static fn($d) => $d['status'] === 'Completed'));
$cntPending   = count(array_filter($nvDeposits, static fn($d) => $d['status'] === 'Pending'));
$cntFailed    = count(array_filter($nvDeposits, static fn($d) => $d['status'] === 'Failed'));
$activeDepTab = (($_GET['tab'] ?? '') === 'history') ? 'history' : 'add';
?>

<style>
.nv-dep-top {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
    gap: var(--nv-gap);
    align-items: stretch;
}
.nv-dep-methods {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 18px;
}
.nv-dep-method {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    padding: 12px 11px;
    border-radius: 14px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-ink);
    cursor: pointer;
    text-align: left;
    font: inherit;
    transition: border-color .16s ease, background .16s ease, box-shadow .16s ease, transform .14s ease;
}
.nv-dep-method:hover {
    border-color: var(--nv-line-2);
    background: var(--nv-card-2);
}
.nv-dep-method.is-active {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    box-shadow: 0 0 0 1px var(--nv-accent);
}
.nv-dep-method__ico {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--nv-card-2);
    color: var(--nv-ink);
}
.nv-dep-method.is-active .nv-dep-method__ico {
    background: var(--nv-accent);
    color: #fff;
}
.nv-dep-method__ico svg { width: 16px; height: 16px; }
.nv-dep-method b { font-size: 12.5px; font-weight: 600; line-height: 1.2; display: block; }
.nv-dep-method small { font-size: 11px; color: var(--nv-muted); line-height: 1.2; display: block; }

.nv-dep-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 8px;
}
.nv-dep-label span { font-weight: 500; color: var(--nv-muted); font-size: 12px; }

.nv-dep-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
}
.nv-dep-chip {
    height: 34px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font: 600 13px/1 var(--nv-font);
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.nv-dep-chip:hover { border-color: var(--nv-line-2); }
.nv-dep-chip.is-active {
    background: var(--nv-ink);
    color: var(--nv-bg);
    border-color: var(--nv-ink);
}

.nv-dep-input-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 50px;
    padding: 0 14px;
    border-radius: 13px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    transition: border-color .15s ease, box-shadow .15s ease;
}
.nv-dep-input-wrap:focus-within {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-dep-input-wrap__prefix {
    font: 600 16px/1 var(--nv-font);
    color: var(--nv-muted);
    user-select: none;
}
.nv-dep-input-wrap input {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--nv-ink);
    font: 600 20px/1 var(--nv-font);
    font-variant-numeric: tabular-nums;
}
.nv-dep-input-wrap__cur {
    font: 600 12px/1 var(--nv-mono);
    padding: 5px 8px;
    border-radius: 7px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}

.nv-dep-voucher {
    margin-top: 12px;
}
.nv-dep-voucher input {
    width: 100%;
    height: 44px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 13.5px/1 var(--nv-mono);
    letter-spacing: 0.04em;
    outline: 0;
}
.nv-dep-voucher input:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dep-local-note {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 8px;
    font-size: 12.5px;
    color: var(--nv-muted);
    min-height: 18px;
}
.nv-dep-local-note b { color: var(--nv-ink); font-weight: 600; font-variant-numeric: tabular-nums; }

.nv-dep-summary {
    margin: 16px 0 18px;
    padding: 4px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-dep-err {
    margin: 8px 0 0;
    font-size: 12.5px;
    color: var(--nv-bad);
    font-weight: 500;
}

.nv-dep-balbox {
    padding: 16px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    margin-bottom: 18px;
}
.nv-dep-balbox small { display: block; font-size: 12px; color: var(--nv-muted); margin-bottom: 4px; }
.nv-dep-balbox b { display: block; font-size: 28px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-dep-balbox span { display: block; margin-top: 3px; font-size: 12.5px; color: var(--nv-muted); }

.nv-dep-side {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 16px;
}
.nv-dep-trust {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 11px 12px;
    border-radius: 12px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    font-size: 12px;
    line-height: 1.45;
}
.nv-dep-trust svg { flex: none; margin-top: 1px; }

@media (max-width: 1180px) {
    .nv-dep-methods { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 980px) {
    .nv-dep-top { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 560px) {
    .nv-dep-methods { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>

<div class="nv-ov" id="nv-deposits-page">

    <!-- Tostra Underline Tabs: Add money | Deposit history -->
    <div class="nv-tabs" role="tablist" aria-label="Deposit sections">
        <button type="button" data-dep-tab="add" role="tab" aria-selected="<?= $activeDepTab === 'add' ? 'true' : 'false' ?>">
            Add money
        </button>
        <button type="button" data-dep-tab="history" role="tab" aria-selected="<?= $activeDepTab === 'history' ? 'true' : 'false' ?>">
            Deposit history
            <span class="nv-tabs__badge" id="nv-dep-hcnt"><?= $cntAll ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Focused Add Money Form -->
    <div id="nv-dep-panel-add" role="tabpanel"<?= $activeDepTab === 'add' ? '' : ' hidden' ?>>
        <section class="nv-card" aria-label="Add money form" style="max-width:760px">
            <div class="nv-chead" style="margin-bottom:16px">
                <div>
                    <h2>Add money</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Fund any of your multi-currency wallets with zero processing fee</small>
                </div>
                <span class="nv-pill is-good" id="nv-dep-bal-pill">Balance: <?= nv_fmt_money((float) $depInitWallet['amount'], $depInitCode) ?></span>
            </div>

            <form id="nv-dep-form" novalidate>
                <div class="nv-field" style="margin-bottom:16px">
                    <label class="nv-label" for="nv-dep-currency">Target wallet currency</label>
                    <select id="nv-dep-currency" class="nv-select">
                        <?php foreach ($depWallets as $dw): ?>
                            <option value="<?= htmlspecialchars($dw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $dw['code'] === $depInitCode ? ' selected' : '' ?>>
                                <?= htmlspecialchars($dw['code'] . ' - ' . $dw['name'] . ' (' . nv_fmt_money((float) $dw['amount'], $dw['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-dep-label">
                    Payment method
                    <span id="nv-dep-method-eta">Instant credit</span>
                </div>

                <div class="nv-dep-methods" role="radiogroup" aria-label="Deposit method">
                    <?php foreach ($nvMethods as $idx => $m): ?>
                        <button
                            type="button"
                            class="nv-dep-method<?= $idx === 0 ? ' is-active' : '' ?>"
                            data-dep-method="<?= htmlspecialchars($m['key'], ENT_QUOTES, 'UTF-8') ?>"
                            data-dep-label="<?= htmlspecialchars($m['label'], ENT_QUOTES, 'UTF-8') ?>"
                            data-dep-desc="<?= htmlspecialchars($m['desc'], ENT_QUOTES, 'UTF-8') ?>"
                            data-dep-eta="<?= htmlspecialchars($m['eta'], ENT_QUOTES, 'UTF-8') ?>"
                            role="radio"
                            aria-checked="<?= $idx === 0 ? 'true' : 'false' ?>"
                        >
                            <span class="nv-dep-method__ico" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?= $m['svg'] ?></svg>
                            </span>
                            <span>
                                <b><?= htmlspecialchars($m['label'], ENT_QUOTES, 'UTF-8') ?></b>
                                <small><?= htmlspecialchars($m['eta'], ENT_QUOTES, 'UTF-8') ?></small>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="nv-dep-label">
                    <span id="nv-dep-amt-lbl">Amount (<?= htmlspecialchars($depInitCode, ENT_QUOTES, 'UTF-8') ?>)</span>
                    <span id="nv-dep-bal-note">Available: <?= nv_fmt_money((float) $depInitWallet['amount'], $depInitCode) ?></span>
                </div>

                <div class="nv-dep-chips" id="nv-dep-chips" role="group" aria-label="Quick deposit amounts">
                    <?php foreach ($depWalletMap[$depInitCode]['presets'] as $pIdx => $chip): ?>
                        <button
                            type="button"
                            class="nv-dep-chip<?= $pIdx === 2 ? ' is-active' : '' ?>"
                            data-dep-chip="<?= $chip ?>"
                        ><?= htmlspecialchars(nv_fmt_money((float) $chip, $depInitCode), ENT_QUOTES, 'UTF-8') ?></button>
                    <?php endforeach; ?>
                </div>

                <div class="nv-dep-input-wrap">
                    <span class="nv-dep-input-wrap__prefix" id="nv-dep-prefix" aria-hidden="true"><?= htmlspecialchars((string) $depInitWallet['symbol'], ENT_QUOTES, 'UTF-8') ?></span>
                    <input
                        type="number"
                        id="nv-dep-amount"
                        name="amount"
                        min="1"
                        max="10000000"
                        step="0.01"
                        value="<?= htmlspecialchars((string) $depWalletMap[$depInitCode]['presets'][2], ENT_QUOTES, 'UTF-8') ?>"
                        inputmode="decimal"
                        placeholder="0.00"
                        aria-label="Deposit amount"
                    >
                    <span class="nv-dep-input-wrap__cur" id="nv-dep-cur-tag"><?= htmlspecialchars($depInitCode, ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="nv-dep-local-note" id="nv-dep-local-note">
                    <span>Settled directly into your <b id="nv-dep-target-cur"><?= htmlspecialchars($depInitCode, ENT_QUOTES, 'UTF-8') ?></b> wallet balance</span>
                    <span id="nv-dep-usd-equiv"></span>
                </div>

                <div class="nv-dep-voucher" id="nv-dep-voucher-wrap" hidden>
                    <div class="nv-dep-label" style="margin-bottom:6px">
                        Voucher PIN code
                        <span>12 to 16 digits</span>
                    </div>
                    <input type="text" id="nv-dep-voucher" name="voucher" placeholder="Enter voucher code (e.g. NV-4920-8812)" autocomplete="off">
                </div>

                <p class="nv-dep-err" id="nv-dep-err" hidden></p>

                <div class="nv-dep-summary">
                    <dl class="nv-om-dl">
                        <div><dt>Method</dt><dd id="nv-sum-method">Card (Visa or Mastercard)</dd></div>
                        <div><dt>Deposit amount</dt><dd id="nv-sum-amt"><?= htmlspecialchars(nv_fmt_money((float) $depWalletMap[$depInitCode]['presets'][2], $depInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Processing fee</dt><dd id="nv-sum-fee" style="color:var(--nv-good);font-weight:600"><?= htmlspecialchars(nv_fmt_money(0, $depInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <?php if ($isConverted): ?>
                            <div><dt>Display equivalent</dt><dd id="nv-sum-local"><?= nv_fmt_local(nv_wallet_to_usd((float) $depWalletMap[$depInitCode]['presets'][2], $depInitCode)) ?></dd></div>
                        <?php endif; ?>
                        <div><dt style="color:var(--nv-ink);font-weight:600">You will receive</dt><dd><b id="nv-sum-total" style="font-size:15px"><?= htmlspecialchars(nv_fmt_money((float) $depWalletMap[$depInitCode]['presets'][2], $depInitCode), ENT_QUOTES, 'UTF-8') ?></b></dd></div>
                    </dl>
                </div>

                <button type="submit" class="nv-pbtn nv-pbtn--add" style="width:100%;height:44px;font-size:14px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    Continue to payment
                </button>
            </form>
        </section>
    </div>

    <!-- Tab 2: Deposit History Flush Table -->
    <div id="nv-dep-panel-history" role="tabpanel"<?= $activeDepTab === 'history' ? '' : ' hidden' ?>>
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Deposit history</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Track all wallet funding attempts and view receipts</small>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <div class="nv-mkt-search" style="max-width:300px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-dep-q" placeholder="Search deposit ID or method..." autocomplete="off">
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-dep-go-add" style="height:38px;padding:0 16px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add money
                </button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Deposit status filter">
            <?php foreach ([
                ['all',       'All',       $cntAll],
                ['completed', 'Completed', $cntCompleted],
                ['pending',   'Pending',   $cntPending],
                ['failed',    'Failed',    $cntFailed],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-dep-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span data-dep-cnt="<?= $k ?>"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-dep-table">
                <thead>
                    <tr>
                        <th>Deposit &amp; reference</th>
                        <th>Currency</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Receipt</th>
                    </tr>
                </thead>
                <tbody id="nv-dep-tbody">
                    <?php foreach ($nvDeposits as $d):
                        $isDone = ($d['status'] === 'Completed');
                        $rcpPayload = $isDone ? htmlspecialchars(json_encode([
                            'inv'        => $d['id'],
                            'order'      => $d['id'],
                            'ref'        => $d['ref'],
                            'item'       => 'Wallet deposit: ' . $d['method'],
                            'date'       => $d['date'],
                            'method'     => $d['detail'],
                            'localSub'   => nv_fmt_money((float) $d['amount'], $d['cur']),
                            'localFee'   => nv_fmt_money((float) $d['fee'], $d['cur']),
                            'localTotal' => nv_fmt_money((float) ($d['amount'] + $d['fee']), $d['cur']),
                        ]), ENT_QUOTES, 'UTF-8') : '';
                        $icoSvg = $methodSvgMap[$d['method']] ?? $nvMethods[0]['svg'];
                    ?>
                        <tr
                            data-dep-row
                            data-status="<?= htmlspecialchars(strtolower($d['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($d['id'] . ' ' . $d['ref'] . ' ' . $d['cur'] . ' ' . $d['method'] . ' ' . $d['detail']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-<?= htmlspecialchars($d['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $icoSvg ?></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($d['detail'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($d['id'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($d['ref'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="nv-mono" style="font-weight:700"><?= htmlspecialchars($d['cur'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-hide-phone><?= htmlspecialchars($d['method'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($d['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= nv_fmt_money((float) $d['fee'], $d['cur']) ?></td>
                            <td><span class="nv-pill <?= $statusCls($d['status']) ?>"><?= htmlspecialchars($d['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b style="color:<?= $isDone ? 'var(--nv-good)' : 'var(--nv-ink)' ?>"><?= ($isDone ? '+' : '') . nv_fmt_money((float) $d['amount'], $d['cur']) ?></b>
                            </td>
                            <td class="is-right">
                                <?php if ($isDone): ?>
                                    <button type="button" class="nv-rcp-btn" data-rcp-open="<?= $rcpPayload ?>">
                                        <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                                        <span>View receipt</span>
                                    </button>
                                <?php else: ?>
                                    <span style="font-size:12px;color:var(--nv-muted)">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-dep-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching deposits</b>
            <p>Try another search term or switch back to all statuses.</p>
            <button type="button" class="nv-link-pill" id="nv-dep-reset" style="margin-top:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-dep-foot">
            <span id="nv-dep-info"></span>
        </div>
    </section>

    <p class="nv-ord-spent-line" style="margin-top:14px">
        All wallet deposits credit your single-USD balance at indicative conversion rates with transparent receipts.
    </p>
    </div>

</div>

<!-- Deposit Confirmation Modal -->
<div class="nv-qmodal" id="nv-dep-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-dm-title" style="max-width:440px">
        <button type="button" class="nv-qmodal__close" id="nv-dm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <span class="nv-pill is-good" style="margin-bottom:10px">Step-up verification ready</span>
            <h2 id="nv-dm-title" style="margin:0 0 4px">Confirm deposit</h2>
            <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Review your funding details before continuing to payment.</p>

            <dl class="nv-om-dl">
                <div><dt>Method</dt><dd id="nv-dm-method"></dd></div>
                <div><dt>Deposit amount</dt><dd id="nv-dm-amt"></dd></div>
                <?php if ($isConverted): ?>
                    <div><dt>Estimated <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?></dt><dd id="nv-dm-local"></dd></div>
                <?php endif; ?>
                <div><dt>Processing fee</dt><dd id="nv-dm-fee" style="color:var(--nv-good);font-weight:600"><?= htmlspecialchars(nv_fmt_money(0, $depInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                <div><dt>New est. balance</dt><dd><b id="nv-dm-newbal"></b></dd></div>
            </dl>

            <div style="display:flex;gap:10px;margin-top:20px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-dm-cancel" style="flex:1;height:42px">Cancel</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-dm-confirm" style="flex:1.4;height:42px">Confirm &amp; add money</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="nv-toast" id="nv-dep-toast" role="status" aria-live="polite"></div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<script>
(function () {
    'use strict';

    const curCode = <?= json_encode($nvActiveCur) ?>;
    const curRate = <?= json_encode($activeRate) ?>;
    const curSym  = <?= json_encode($activeSymbol) ?>;
    const curDec  = <?= json_encode($activeDec) ?>;
    const isConv  = <?= json_encode($isConverted) ?>;
    let curBal    = <?= json_encode($usdAvail) ?>;

    /* Toast helper */
    const toastEl = document.getElementById('nv-dep-toast');
    let toastTimer = null;
    function showToast(msg) {
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
    }

    /* Form state */
    const methodBtns  = Array.from(document.querySelectorAll('[data-dep-method]'));
    const amtInput    = document.getElementById('nv-dep-amount');
    const voucherWrap = document.getElementById('nv-dep-voucher-wrap');
    const voucherIn   = document.getElementById('nv-dep-voucher');
    const errEl       = document.getElementById('nv-dep-err');
    const etaEl       = document.getElementById('nv-dep-method-eta');
    const sumMethod   = document.getElementById('nv-sum-method');
    const sumAmt      = document.getElementById('nv-sum-amt');
    const sumFee      = document.getElementById('nv-sum-fee');
    const sumLocal    = document.getElementById('nv-sum-local');
    const sumTotal    = document.getElementById('nv-sum-total');
    const dmFeeEl     = document.getElementById('nv-dm-fee');
    const localValEl  = document.getElementById('nv-dep-local-val');
    const balEl       = document.getElementById('nv-dep-cur-bal');

    let selMethod = { key: 'card', label: 'Card', desc: 'Visa or Mastercard', eta: 'Instant' };

    const depWallets = <?= json_encode($depWalletMap) ?>;
    const depCurSel  = document.getElementById('nv-dep-currency');
    let activeCode   = <?= json_encode($depInitCode) ?>;

    if (window.nvCustomerWallets) {
        window.nvCustomerWallets.list().forEach((sw) => {
            if (depWallets[sw.code]) depWallets[sw.code].amount = Number(sw.amount || 0);
        });
        if (depCurSel) {
            window.nvCustomerWallets.syncSelect(depCurSel, activeCode);
            activeCode = depCurSel.value || activeCode;
        }
    }

    const curW       = () => depWallets[activeCode] || depWallets.USD;
    curBal           = curW().amount;
    const fmtNative  = (n, c = activeCode) => {
        if (window.nvCustomerWallets) return window.nvCustomerWallets.fmtNative(n, c);
        const w = depWallets[c] || depWallets.USD;
        return w.symbol + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: w.decimals, maximumFractionDigits: w.decimals });
    };
    const fmtUsd = (n) => fmtNative(n, activeCode);
    const fmtLoc = (n) => fmtNative(n, activeCode);
    const fmtDisplayFromUsd = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString('en-US', { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    const chipsWrap = document.getElementById('nv-dep-chips');
    const balPill   = document.getElementById('nv-dep-bal-pill');
    const amtLbl    = document.getElementById('nv-dep-amt-lbl');
    const balNote   = document.getElementById('nv-dep-bal-note');
    const prefixEl  = document.getElementById('nv-dep-prefix');
    const curTagEl  = document.getElementById('nv-dep-cur-tag');
    const targetCur = document.getElementById('nv-dep-target-cur');
    const usdEquiv  = document.getElementById('nv-dep-usd-equiv');

    function rebuildChips() {
        const w = curW();
        if (!chipsWrap) return;
        chipsWrap.innerHTML = w.presets.map((p, idx) =>
            `<button type="button" class="nv-dep-chip${idx === 2 ? ' is-active' : ''}" data-dep-chip="${p}">${fmtNative(p)}</button>`
        ).join('');
        chipsWrap.querySelectorAll('[data-dep-chip]').forEach((c) => {
            c.addEventListener('click', () => {
                amtInput.value = w.decimals === 0 ? String(Number(c.dataset.depChip)) : Number(c.dataset.depChip).toFixed(2);
                errEl.hidden = true;
                updateSummary();
            });
        });
    }

    function updateSummary() {
        const w = curW();
        const val = parseFloat(amtInput.value);
        const safe = isFinite(val) && val > 0 ? val : 0;
        etaEl.textContent = selMethod.eta === 'Instant' ? 'Instant credit' : selMethod.eta;
        sumMethod.textContent = `${selMethod.label} (${selMethod.desc})`;
        sumAmt.textContent = fmtNative(safe);
        if (sumFee) sumFee.textContent = fmtNative(0);
        if (dmFeeEl) dmFeeEl.textContent = fmtNative(0);
        sumTotal.textContent = fmtNative(safe);
        if (localValEl) localValEl.textContent = fmtNative(safe);
        if (sumLocal) sumLocal.textContent = fmtDisplayFromUsd(safe / w.rate);
        if (balPill) balPill.textContent = 'Balance: ' + fmtNative(w.amount);
        if (amtLbl) amtLbl.textContent = 'Amount (' + activeCode + ')';
        if (balNote) balNote.textContent = 'Available: ' + fmtNative(w.amount);
        if (prefixEl) prefixEl.textContent = w.symbol;
        if (curTagEl) curTagEl.textContent = activeCode;
        if (targetCur) targetCur.textContent = activeCode;
        if (usdEquiv) usdEquiv.textContent = activeCode !== 'USD' && safe > 0 ? 'Approx. ' + fmtNative(safe / w.rate, 'USD') + ' USD' : '';
        document.querySelectorAll('[data-dep-chip]').forEach((c) => c.classList.toggle('is-active', Math.abs(parseFloat(c.dataset.depChip) - safe) < 0.001));
    }

    rebuildChips();

    depCurSel?.addEventListener('change', () => {
        activeCode = depCurSel.value;
        curBal = curW().amount;
        amtInput.value = String(curW().presets[2]);
        rebuildChips();
        updateSummary();
    });

    methodBtns.forEach((b) => {
        b.addEventListener('click', () => {
            selMethod = {
                key: b.dataset.depMethod,
                label: b.dataset.depLabel,
                desc: b.dataset.depDesc,
                eta: b.dataset.depEta,
            };
            methodBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-checked', x === b ? 'true' : 'false');
            });
            voucherWrap.hidden = selMethod.key !== 'voucher';
            errEl.hidden = true;
            updateSummary();
        });
    });

    amtInput.addEventListener('input', () => {
        errEl.hidden = true;
        updateSummary();
    });

    /* Confirmation Modal */
    const modal = document.getElementById('nv-dep-modal');
    const closeModal = () => { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); };
    document.getElementById('nv-dm-close').addEventListener('click', closeModal);
    document.getElementById('nv-dm-cancel').addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    let pendingAmount = 0;

    document.getElementById('nv-dep-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const val = parseFloat(amtInput.value);
        if (!isFinite(val) || val < 1) {
            errEl.textContent = 'Enter a deposit amount greater than 0.';
            errEl.hidden = false;
            amtInput.focus();
            return;
        }
        if (selMethod.key === 'voucher' && voucherIn.value.trim().length < 6) {
            errEl.textContent = 'Enter a valid voucher code to redeem.';
            errEl.hidden = false;
            voucherIn.focus();
            return;
        }
        errEl.hidden = true;
        pendingAmount = val;
        document.getElementById('nv-dm-method').textContent = selMethod.label;
        document.getElementById('nv-dm-amt').textContent = fmtUsd(val);
        const dmLocal = document.getElementById('nv-dm-local');
        if (dmLocal) dmLocal.textContent = fmtLoc(val);
        document.getElementById('nv-dm-newbal').textContent = fmtUsd(curBal + val);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    });

    /* Tostra Underline Tabs: Add money | Deposit history */
    const pAdd = document.getElementById('nv-dep-panel-add');
    const pHist = document.getElementById('nv-dep-panel-history');
    const depTabBtns = Array.from(document.querySelectorAll('[data-dep-tab]'));
    const hBadge = document.getElementById('nv-dep-hcnt');
    function switchDepTab(t) {
        const isH = t === 'history';
        pAdd.hidden = isH;
        pHist.hidden = !isH;
        depTabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.depTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isH) u.searchParams.set('tab', 'history'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    depTabBtns.forEach((b) => b.addEventListener('click', () => switchDepTab(b.dataset.depTab)));
    document.getElementById('nv-dep-go-add')?.addEventListener('click', () => switchDepTab('add'));

    /* Table Filtering & Event Delegation */
    const tbody   = document.getElementById('nv-dep-tbody');
    const qInput  = document.getElementById('nv-dep-q');
    const stBtns  = Array.from(document.querySelectorAll('button[data-dep-status]'));
    const tableEl = document.getElementById('nv-dep-table');
    const emptyEl = document.getElementById('nv-dep-empty');
    const footEl  = document.getElementById('nv-dep-foot');
    const infoEl  = document.getElementById('nv-dep-info');
    let curStatus = 'all';

    function updateCounts() {
        const all = Array.from(tbody.querySelectorAll('[data-dep-row]'));
        const counts = { all: all.length, completed: 0, pending: 0, failed: 0 };
        all.forEach((r) => { if (counts[r.dataset.status] !== undefined) counts[r.dataset.status]++; });
        Object.keys(counts).forEach((k) => {
            const el = document.querySelector(`[data-dep-cnt="${k}"]`);
            if (el) el.textContent = String(counts[k]);
        });
        if (hBadge) hBadge.textContent = String(counts.all);
    }

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        const all = Array.from(tbody.querySelectorAll('[data-dep-row]'));
        let n = 0;
        all.forEach((r) => {
            const ok = (curStatus === 'all' || r.dataset.status === curStatus) && (!q || r.dataset.q.includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        tableEl.style.display = n > 0 ? '' : 'none';
        emptyEl.hidden = n > 0;
        footEl.style.display = n > 0 ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${n}</b> deposits`;
    }

    stBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curStatus = b.dataset.depStatus;
            stBtns.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
            renderTable();
        });
    });
    qInput.addEventListener('input', renderTable);
    document.getElementById('nv-dep-reset').addEventListener('click', () => {
        qInput.value = '';
        curStatus = 'all';
        stBtns.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        renderTable();
    });

    /* Confirm deposit -> append live row + switch to history tab + toast */
    document.getElementById('nv-dm-confirm').addEventListener('click', () => {
        if (pendingAmount <= 0) return;
        const depId = 'DEP-' + (4403 + Math.floor(Math.random() * 500));
        const txnId = 'TXN-' + (991100 + Math.floor(Math.random() * 800));
        const nowStr = 'Just now';
        const rcp = {
            inv: depId,
            order: depId,
            ref: txnId,
            item: 'Wallet deposit: ' + selMethod.label,
            date: nowStr,
            method: selMethod.desc,
            localSub: fmtLoc(pendingAmount),
            localFee: fmtLoc(0),
            localTotal: fmtLoc(pendingAmount),
        };

        const tr = document.createElement('tr');
        tr.setAttribute('data-dep-row', '');
        tr.dataset.status = 'completed';
        tr.dataset.q = (depId + ' ' + txnId + ' ' + selMethod.label + ' ' + selMethod.desc).toLowerCase();
        tr.innerHTML = `
            <td>
                <div class="nv-ord-cell">
                    <span class="nv-ord-ico tone-emerald" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                    </span>
                    <div class="nv-ord-copy">
                        <b>${selMethod.desc}</b>
                        <span class="nv-mono">${depId} &middot; ${txnId}</span>
                    </div>
                </div>
            </td>
            <td data-hide-phone>${activeCode}</td>
            <td data-hide-phone>${selMethod.label}</td>
            <td data-hide-phone>${nowStr}</td>
            <td data-hide-phone>${fmtNative(0)}</td>
            <td><span class="nv-pill is-good">Completed</span></td>
            <td class="is-right">
                <b style="color:var(--nv-good)">+${fmtNative(pendingAmount)}</b>
            </td>
            <td class="is-right">
                <button type="button" class="nv-rcp-btn" data-rcp-open='${JSON.stringify(rcp).replace(/'/g, '&#39;')}'>
                    <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                    <span>View receipt</span>
                </button>
            </td>
        `;
        tbody.prepend(tr);

        if (window.nvCustomerWallets) {
            window.nvCustomerWallets.creditNative(pendingAmount, activeCode);
            const updatedW = window.nvCustomerWallets.get(activeCode);
            curBal = Number(updatedW ? updatedW.amount : (curBal + pendingAmount));
            curW().amount = curBal;
            if (depCurSel) window.nvCustomerWallets.syncSelect(depCurSel, activeCode);
        } else {
            curBal += pendingAmount;
            curW().amount = curBal;
        }
        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('wallet.deposit', {
                id: depId,
                ref: txnId,
                currency: activeCode,
                amount: pendingAmount,
                method: selMethod.key,
                voucher: selMethod.key === 'voucher' ? voucherIn.value.trim() : null,
            });
        }
        if (balEl) balEl.textContent = fmtNative(curBal);
        voucherIn.value = '';
        updateCounts();
        renderTable();
        updateSummary();
        closeModal();
        switchDepTab('history');
        showToast(`${fmtNative(pendingAmount)} added to your ${activeCode} wallet`);
    });

    updateSummary();
    renderTable();
})();
</script>
