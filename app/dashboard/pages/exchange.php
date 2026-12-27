<?php

declare(strict_types=1);
/**
 * Currency Exchange (app/dashboard/pages/exchange.php)
 * Restores core/views/workspace/views/exchange.php in a 2-tab Tostra layout:
 * - Convert currency: live From -> To quote, swap control, spread breakdown, navy summary,
 *   confirmation modal, and Indicative FX Rates table from core/data/geo.php.
 * - Conversion history: filterable table with receipt-modal.php support.
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$wallets = (isset($nvCustomerWallets) && is_array($nvCustomerWallets) && !empty($nvCustomerWallets))
    ? $nvCustomerWallets
    : nv_get_wallets();
$fxDefaultCode = (string) ($nvCustomerDefaultWallet ?? 'NGN');
$initFrom = strtoupper(trim((string) ($_GET['from'] ?? $_GET['cur'] ?? $fxDefaultCode)));
$initFrom = in_array($initFrom, array_column($wallets, 'code'), true) ? $initFrom : $fxDefaultCode;
$initTo = $initFrom === 'USD' ? 'NGN' : 'USD';
$activeTab = (($_GET['tab'] ?? '') === 'history') ? 'history' : 'convert';

$fxPairs = [
    ['pair' => 'USD / NGN', 'base' => 'USD', 'quote' => 'NGN', 'spread' => 0.6],
    ['pair' => 'USD / GHS', 'base' => 'USD', 'quote' => 'GHS', 'spread' => 0.6],
    ['pair' => 'USD / KES', 'base' => 'USD', 'quote' => 'KES', 'spread' => 0.6],
    ['pair' => 'USD / EUR', 'base' => 'USD', 'quote' => 'EUR', 'spread' => 0.4],
    ['pair' => 'USD / GBP', 'base' => 'USD', 'quote' => 'GBP', 'spread' => 0.4],
    ['pair' => 'EUR / NGN', 'base' => 'EUR', 'quote' => 'NGN', 'spread' => 0.7],
    ['pair' => 'GBP / NGN', 'base' => 'GBP', 'quote' => 'NGN', 'spread' => 0.7],
    ['pair' => 'EUR / GBP', 'base' => 'EUR', 'quote' => 'GBP', 'spread' => 0.4],
];

$fxHistory = [
    ['id' => 'FX-3012', 'date' => 'Nov 23, 8:11 PM',  'from' => 'USD', 'fromAmt' => 35.00,    'to' => 'EUR', 'toAmt' => 32.01,    'rate' => '1 USD = 0.9145 EUR', 'status' => 'Completed'],
    ['id' => 'FX-3004', 'date' => 'Nov 18, 2:04 PM',  'from' => 'USD', 'fromAmt' => 50.00,    'to' => 'NGN', 'toAmt' => 75544.00, 'rate' => '1 USD = 1,511 NGN',  'status' => 'Completed'],
    ['id' => 'FX-2991', 'date' => 'Nov 12, 11:29 AM', 'from' => 'NGN', 'fromAmt' => 30000.00, 'to' => 'GHS', 'toAmt' => 302.12,   'rate' => '1 NGN = 0.0101 GHS', 'status' => 'Completed'],
    ['id' => 'FX-2978', 'date' => 'Nov 04, 6:45 PM',  'from' => 'GBP', 'fromAmt' => 25.00,    'to' => 'USD', 'toAmt' => 31.46,    'rate' => '1 GBP = 1.2582 USD', 'status' => 'Pending'],
];

$walletJson = [];
foreach ($wallets as $w) {
    $walletJson[$w['code']] = [
        'code'     => $w['code'],
        'name'     => $w['name'],
        'symbol'   => $w['symbol'],
        'decimals' => $w['decimals'],
        'rate'     => $w['rate'],
        'amount'   => $w['amount'],
    ];
}
$statusCls = static fn(string $st): string => $st === 'Completed' ? 'is-good' : ($st === 'Pending' ? 'is-warn' : 'is-bad');
?>

<style>
.nv-fx-box {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 16px;
    border-radius: 16px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
}
.nv-fx-box:focus-within {
    border-color: var(--nv-brand-blue);
    background: var(--nv-card);
}
.nv-fx-box__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-fx-box__row {
    display: flex;
    align-items: center;
    gap: 12px;
}
.nv-fx-cur {
    width: 148px;
    flex: none;
    height: 44px;
    padding: 0 12px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 600 13.5px/1 var(--nv-mono);
}
.nv-fx-input {
    flex: 1;
    min-width: 0;
    height: 44px;
    border: 0;
    background: transparent;
    color: var(--nv-ink);
    font: 700 22px/1.1 var(--nv-mono);
    text-align: right;
    outline: 0;
    font-variant-numeric: tabular-nums;
}
.nv-fx-swap {
    align-self: center;
    margin: -6px 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-brand-blue);
    display: grid;
    place-items: center;
    z-index: 2;
    cursor: pointer;
    box-shadow: 0 6px 14px -8px rgba(15, 23, 42, .25);
    transition: transform .2s var(--nv-ease), background-color .15s ease, color .15s ease;
}
.nv-fx-swap:hover {
    background: var(--nv-brand-blue);
    border-color: var(--nv-brand-blue);
    color: #ffffff;
    transform: rotate(180deg);
}
.nv-fx-chips {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.nv-fx-chip {
    height: 28px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 11.5px/1 var(--nv-mono);
    cursor: pointer;
}
.nv-fx-chip:hover {
    border-color: var(--nv-brand-blue);
    color: var(--nv-brand-blue);
}
.nv-fx-panel[hidden] { display: none !important; }
@media (max-width: 560px) {
    .nv-fx-box__row { flex-direction: column; align-items: stretch; }
    .nv-fx-cur { width: 100%; }
    .nv-fx-input { text-align: left; }
}
</style>

<div class="nv-ov" id="nv-fx-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Currency exchange sections">
        <button type="button" data-fx-tab="convert" role="tab" aria-selected="<?= $activeTab === 'convert' ? 'true' : 'false' ?>">
            Convert currency
        </button>
        <button type="button" data-fx-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Conversion history
            <span class="nv-tabs__badge" id="nv-fx-cnt"><?= count($fxHistory) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Convert Currency -->
    <div class="nv-fx-panel" id="nv-fx-panel-convert" role="tabpanel"<?= $activeTab === 'convert' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Converter Card -->
            <section class="nv-card" style="display:flex;flex-direction:column;gap:14px">
                <div>
                    <h2 style="margin:0;font-size:18px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Convert between your wallets</h2>
                    <p style="margin:4px 0 0;font-size:13px;color:var(--nv-muted)">Move funds across USD, NGN, EUR, GBP, GHS, and KES at indicative reference rates.</p>
                </div>

                <!-- From Box -->
                <div class="nv-fx-box">
                    <div class="nv-fx-box__top">
                        <span>From wallet</span>
                        <span>Available: <b id="nv-fx-from-bal" style="color:var(--nv-ink)"></b></span>
                    </div>
                    <div class="nv-fx-box__row">
                        <select id="nv-fx-from" class="nv-fx-cur" aria-label="From currency">
                            <?php foreach ($wallets as $w): ?>
                                <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $w['code'] === $initFrom ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input id="nv-fx-amount" class="nv-fx-input" type="number" min="1" step="0.01" value="50" aria-label="Amount to convert">
                    </div>
                    <div class="nv-fx-chips">
                        <button type="button" class="nv-fx-chip" data-fx-pct="0.25">25%</button>
                        <button type="button" class="nv-fx-chip" data-fx-pct="0.5">50%</button>
                        <button type="button" class="nv-fx-chip" data-fx-pct="1">Max</button>
                    </div>
                </div>

                <!-- Swap Button -->
                <button type="button" class="nv-fx-swap" id="nv-fx-swap" aria-label="Swap currencies">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 20V4M4 8l4-4 4 4M16 4v16M12 16l4 4 4-4"/></svg>
                </button>

                <!-- To Box -->
                <div class="nv-fx-box">
                    <div class="nv-fx-box__top">
                        <span>To wallet</span>
                        <span>Current balance: <b id="nv-fx-to-bal" style="color:var(--nv-ink)"></b></span>
                    </div>
                    <div class="nv-fx-box__row">
                        <select id="nv-fx-to" class="nv-fx-cur" aria-label="To currency">
                            <?php foreach ($wallets as $w): ?>
                                <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $w['code'] === $initTo ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input id="nv-fx-output" class="nv-fx-input" type="text" readonly value="0" aria-label="Estimated amount received">
                    </div>
                </div>

                <div class="nv-footnote" style="margin-top:4px">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Indicative conversion quotes include a <strong>0.6% spread</strong> (0.4% on major pairs). Conversions are regulated services enabled per licensed market.</span>
                </div>
            </section>

            <!-- Right Navy Quote Spotlight -->
            <aside style="display:flex;flex-direction:column;gap:var(--nv-gap)">
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">FX quote summary</span>
                        <span class="nv-rcg-navy__tag">Indicative rate</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>You receive</small>
                        <b id="nv-fx-sum-out">0</b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Converting</span><b id="nv-fx-sum-in"><?= htmlspecialchars(nv_fmt_money(50.00, $initFrom), ENT_QUOTES, 'UTF-8') ?></b></div>
                        <div><span>Rate</span><b id="nv-fx-sum-rate">-</b></div>
                        <div><span>Spread</span><b id="nv-fx-sum-spread">0.6%</b></div>
                        <div><span>Transfer fee</span><b>None</b></div>
                    </div>
                    <p id="nv-fx-err" style="display:none;margin:0 0 12px;font-size:12.5px;color:#ffd0a6;font-weight:500"></p>
                    <button type="button" id="nv-fx-submit" class="nv-pbtn nv-pbtn--add" style="width:100%;height:44px">
                        Convert currency
                    </button>
                </section>
            </aside>
        </div>

        <!-- Indicative FX Rates Table -->
        <section class="nv-card nv-card--flush" style="margin-top:var(--nv-gap)">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Indicative FX rates</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Click any pair to load it into the converter above</small>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" data-nv-auto-pager>
                    <thead>
                        <tr>
                            <th>Currency pair</th>
                            <th>Indicative buy</th>
                            <th>Indicative sell</th>
                            <th>Spread</th>
                            <th>Source</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fxPairs as $fp):
                            $qBuy = nv_fx_quote($fp['base'], $fp['quote'], 1.0, (float) $fp['spread']);
                            $qSell = nv_fx_quote($fp['quote'], $fp['base'], 1.0, (float) $fp['spread']);
                        ?>
                            <tr>
                                <td><b class="nv-mono"><?= htmlspecialchars($fp['pair'], ENT_QUOTES, 'UTF-8') ?></b></td>
                                <td><?= number_format($qBuy['rate'], $qBuy['rate'] >= 20 ? 2 : 4) ?></td>
                                <td><?= number_format($qSell['rate'], $qSell['rate'] >= 20 ? 2 : 4) ?></td>
                                <td><span class="nv-pill is-info"><?= number_format((float) $fp['spread'], 1) ?>%</span></td>
                                <td>Admin reference</td>
                                <td class="is-right">
                                    <button type="button" class="nv-sn-act is-data" data-fx-pick-from="<?= htmlspecialchars($fp['base'], ENT_QUOTES, 'UTF-8') ?>" data-fx-pick-to="<?= htmlspecialchars($fp['quote'], ENT_QUOTES, 'UTF-8') ?>">
                                        Convert
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 2: Conversion History -->
    <div class="nv-fx-panel" id="nv-fx-panel-history" role="tabpanel"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Conversion history</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Past currency swaps between your multi-currency wallets</small>
                </div>
                <div class="nv-mkt-search" style="max-width:290px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-fx-q" placeholder="Search pair or reference..." autocomplete="off">
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-fx-hist-table" data-nv-auto-pager>
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Applied rate</th>
                            <th>Status</th>
                            <th class="is-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-fx-hist-body">
                        <?php foreach ($fxHistory as $h):
                            $fromStr = nv_fmt_money((float) $h['fromAmt'], $h['from']);
                            $toStr = nv_fmt_money((float) $h['toAmt'], $h['to']);
                            $rcp = htmlspecialchars(json_encode([
                                'inv'        => $h['id'],
                                'order'      => $h['id'],
                                'ref'        => $h['id'],
                                'item'       => 'FX Swap: ' . $fromStr . ' to ' . $toStr,
                                'date'       => $h['date'],
                                'method'     => $h['from'] . ' to ' . $h['to'] . ' Wallet',
                                'localSub'   => $fromStr,
                                'localFee'   => nv_fmt_money(0, $h['from']),
                                'localTotal' => $toStr,
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-fx-row data-q="<?= htmlspecialchars(strtolower($h['id'] . ' ' . $h['from'] . ' ' . $h['to'] . ' ' . $h['status']), ENT_QUOTES, 'UTF-8') ?>">
                                <td><span class="nv-mono" style="font-weight:600"><?= htmlspecialchars($h['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($h['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><b>-<?= htmlspecialchars($fromStr, ENT_QUOTES, 'UTF-8') ?></b></td>
                                <td><b style="color:var(--nv-good)">+<?= htmlspecialchars($toStr, ENT_QUOTES, 'UTF-8') ?></b></td>
                                <td class="nv-mono"><?= htmlspecialchars($h['rate'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill <?= $statusCls($h['status']) ?>"><?= htmlspecialchars($h['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right"><button type="button" data-rcp-open="<?= $rcp ?>">View receipt</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<script>
(function () {
    'use strict';
    const wallets = <?= json_encode($walletJson) ?>;
    if (window.nvCustomerWallets) {
        window.nvCustomerWallets.list().forEach((sw) => {
            if (wallets[sw.code]) wallets[sw.code].amount = Number(sw.amount || 0);
        });
    }
    const fromSel = document.getElementById('nv-fx-from');
    const toSel = document.getElementById('nv-fx-to');
    const amtIn = document.getElementById('nv-fx-amount');
    const outIn = document.getElementById('nv-fx-output');
    const fromBal = document.getElementById('nv-fx-from-bal');
    const toBal = document.getElementById('nv-fx-to-bal');
    const sumIn = document.getElementById('nv-fx-sum-in');
    const sumOut = document.getElementById('nv-fx-sum-out');
    const sumRate = document.getElementById('nv-fx-sum-rate');
    const sumSpread = document.getElementById('nv-fx-sum-spread');
    const errEl = document.getElementById('nv-fx-err');
    const submitBtn = document.getElementById('nv-fx-submit');
    const cntEl = document.getElementById('nv-fx-cnt');
    const histBody = document.getElementById('nv-fx-hist-body');

    const majors = new Set(['USD', 'EUR', 'GBP']);

    function fmt(amount, code) {
        if (window.nvCustomerWallets) return window.nvCustomerWallets.fmtNative(amount, code);
        const w = wallets[code] || wallets.USD;
        return w.symbol + Number(amount || 0).toLocaleString(undefined, { minimumFractionDigits: w.decimals, maximumFractionDigits: w.decimals });
    }

    function getSpread(a, b) {
        if (a === b) return 0;
        return (majors.has(a) && majors.has(b)) ? 0.4 : 0.6;
    }

    function recalc() {
        const f = fromSel.value;
        const t = toSel.value;
        const wf = wallets[f];
        const wt = wallets[t];
        const amt = Math.max(0, parseFloat(amtIn.value || '0'));
        const spread = getSpread(f, t);
        const mid = wt.rate / wf.rate;
        const rate = f === t ? 1 : mid * (1 - spread / 100);
        const out = amt * rate;

        fromBal.textContent = fmt(wf.amount, f);
        toBal.textContent = fmt(wt.amount, t);
        outIn.value = out.toLocaleString(undefined, { minimumFractionDigits: wt.decimals, maximumFractionDigits: wt.decimals });
        sumIn.textContent = fmt(amt, f);
        sumOut.textContent = fmt(out, t);
        sumRate.textContent = '1 ' + f + ' = ' + rate.toLocaleString(undefined, { maximumFractionDigits: rate >= 20 ? 2 : 4 }) + ' ' + t;
        sumSpread.textContent = spread.toFixed(1) + '%';

        let err = '';
        if (f === t) err = 'Choose two different currencies to convert.';
        else if (amt <= 0) err = 'Enter an amount greater than 0.';
        else if (amt > wf.amount) err = 'Insufficient ' + f + ' balance for this conversion.';
        errEl.textContent = err;
        errEl.style.display = err ? 'block' : 'none';
        submitBtn.disabled = Boolean(err);
        submitBtn.style.opacity = err ? '0.55' : '1';
        return { f, t, amt, out, rate };
    }

    // Tabs
    const tabBtns = Array.from(document.querySelectorAll('[data-fx-tab]'));
    function setTab(name) {
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.fxTab === name ? 'true' : 'false'));
        document.getElementById('nv-fx-panel-convert').hidden = name !== 'convert';
        document.getElementById('nv-fx-panel-history').hidden = name !== 'history';
        window.dispatchEvent(new Event('resize'));
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => setTab(b.dataset.fxTab)));

    document.getElementById('nv-fx-swap').addEventListener('click', () => {
        const tmp = fromSel.value;
        fromSel.value = toSel.value;
        toSel.value = tmp;
        recalc();
    });

    document.querySelectorAll('[data-fx-pct]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const wf = wallets[fromSel.value];
            const val = wf.amount * parseFloat(btn.dataset.fxPct);
            amtIn.value = wf.decimals === 0 ? Math.floor(val) : val.toFixed(2);
            recalc();
        });
    });

    document.querySelectorAll('[data-fx-pick-from]').forEach((btn) => {
        btn.addEventListener('click', () => {
            fromSel.value = btn.dataset.fxPickFrom;
            toSel.value = btn.dataset.fxPickTo;
            recalc();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    fromSel.addEventListener('change', recalc);
    toSel.addEventListener('change', recalc);
    amtIn.addEventListener('input', recalc);

    submitBtn.addEventListener('click', () => {
        const q = recalc();
        if (submitBtn.disabled) return;
        const spread = getSpread(q.f, q.t);
        if (window.nvCustomerWallets) {
            if (!window.nvCustomerWallets.debitNative(q.amt, q.f)) {
                errEl.textContent = 'Insufficient ' + q.f + ' balance for this conversion.';
                errEl.style.display = 'block';
                return;
            }
            window.nvCustomerWallets.creditNative(q.out, q.t);
            const wfNow = window.nvCustomerWallets.get(q.f);
            const wtNow = window.nvCustomerWallets.get(q.t);
            if (wfNow) wallets[q.f].amount = Number(wfNow.amount || 0);
            if (wtNow) wallets[q.t].amount = Number(wtNow.amount || 0);
        } else {
            wallets[q.f].amount = Math.max(0, wallets[q.f].amount - q.amt);
            wallets[q.t].amount = wallets[q.t].amount + q.out;
        }
        const id = 'FX-' + Math.floor(3100 + Math.random() * 800);
        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('wallet.exchange', {
                id,
                from: q.f,
                to: q.t,
                amount_from: q.amt,
                amount_to: q.out,
                rate: q.rate,
                spread,
            });
        }
        const now = 'Just now';
        const fromStr = fmt(q.amt, q.f);
        const toStr = fmt(q.out, q.t);
        const rateStr = '1 ' + q.f + ' = ' + q.rate.toLocaleString(undefined, { maximumFractionDigits: q.rate >= 20 ? 2 : 4 }) + ' ' + q.t;
        const tr = document.createElement('tr');
        tr.dataset.fxRow = '';
        tr.dataset.q = (id + ' ' + q.f + ' ' + q.t + ' completed').toLowerCase();
        const rcp = JSON.stringify({ inv: id, order: id, ref: id, item: 'FX Swap: ' + fromStr + ' to ' + toStr, date: now, method: q.f + ' to ' + q.t + ' Wallet', localSub: fromStr, localFee: fmt(0, q.f), localTotal: toStr }).replace(/"/g, '&quot;');
        tr.innerHTML = '<td><span class="nv-mono" style="font-weight:600">' + id + '</span></td>'
            + '<td>' + now + '</td>'
            + '<td><b>-' + fromStr + '</b></td>'
            + '<td><b style="color:var(--nv-good)">+' + toStr + '</b></td>'
            + '<td class="nv-mono">' + rateStr + '</td>'
            + '<td><span class="nv-pill is-good">Completed</span></td>'
            + '<td class="is-right"><button type="button" data-rcp-open="' + rcp + '">View receipt</button></td>';
        histBody.prepend(tr);
        cntEl.textContent = String(parseInt(cntEl.textContent || '0', 10) + 1);
        amtIn.value = '';
        recalc();
        setTab('history');
    });

    const qSearch = document.getElementById('nv-fx-q');
    if (qSearch) {
        qSearch.addEventListener('input', () => {
            const term = qSearch.value.trim().toLowerCase();
            histBody.querySelectorAll('[data-fx-row]').forEach((r) => {
                r.style.display = (!term || r.dataset.q.includes(term)) ? '' : 'none';
            });
        });
    }

    recalc();
})();
</script>
