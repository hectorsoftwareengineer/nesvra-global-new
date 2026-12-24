<?php

declare(strict_types=1);
/**
 * Activity & Statements (app/dashboard/pages/activity.php)
 * Multi-currency two-tab Tostra workspace: Ledger activity (with CSV export, type & currency filters,
 * pagination & receipt modal) and Monthly statements per currency.
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$rateLabel = $nvCurMeta['symbol'] . number_format((float) $nvCurMeta['rate'], (int) $nvCurMeta['decimals']) . '/$';

$nvLedger = [
    ['id' => 'TXN-991042', 'order' => 'ORD-8421', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Amazon Gift Card $50',          'date' => 'Nov 24, 2026 · 2:14 PM',  'iso' => '2026-11-24', 'method' => 'USD Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 50.00],
    ['id' => 'TXN-990910', 'order' => 'DEP-4402', 'cur' => 'NGN', 'type' => 'Deposit',       'dir' => 'in',  'desc' => 'Bank transfer funding',         'date' => 'Nov 24, 2026 · 1:02 PM',  'iso' => '2026-11-24', 'method' => 'NGN Bank transfer','balance' => 'Available', 'status' => 'Completed', 'usd' => 45000.00],
    ['id' => 'TXN-990884', 'order' => 'FX-3012',  'cur' => 'EUR', 'type' => 'Exchange',      'dir' => 'in',  'desc' => 'Converted $35.00 USD to EUR',   'date' => 'Nov 23, 2026 · 8:11 PM',  'iso' => '2026-11-23', 'method' => 'FX conversion',    'balance' => 'Available', 'status' => 'Completed', 'usd' => 32.10],
    ['id' => 'TXN-990817', 'order' => 'ORD-8418', 'cur' => 'NGN', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'MTN 5GB Data Bundle',           'date' => 'Nov 23, 2026 · 6:40 PM',  'iso' => '2026-11-23', 'method' => 'NGN Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 12920.00],
    ['id' => 'TXN-989904', 'order' => 'ORD-8389', 'cur' => 'USD', 'type' => 'Refund',        'dir' => 'in',  'desc' => 'Cancelled PlayStation credit',  'date' => 'Nov 21, 2026 · 9:15 AM',  'iso' => '2026-11-21', 'method' => 'USD Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 15.00],
    ['id' => 'TXN-989744', 'order' => 'ORD-8407', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Steam PC Wallet Code $25',      'date' => 'Nov 20, 2026 · 9:32 PM',  'iso' => '2026-11-20', 'method' => 'USD Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 25.00],
    ['id' => 'TXN-989320', 'order' => 'TRF-1184', 'cur' => 'GHS', 'type' => 'Transfer',      'dir' => 'out', 'desc' => 'Sent to Kofi Mensah',           'date' => 'Nov 19, 2026 · 3:20 PM',  'iso' => '2026-11-19', 'method' => 'GHS MoMo rail',    'balance' => 'Available', 'status' => 'Completed', 'usd' => 120.00],
    ['id' => 'TXN-989112', 'order' => 'RWD-0092', 'cur' => 'USD', 'type' => 'Reward credit', 'dir' => 'in',  'desc' => 'Referral bonus credited',       'date' => 'Nov 18, 2026 · 5:45 PM',  'iso' => '2026-11-18', 'method' => 'Rewards',          'balance' => 'Available', 'status' => 'Completed', 'usd' => 5.00],
    ['id' => 'TXN-988740', 'order' => 'WDR-2104', 'cur' => 'NGN', 'type' => 'Withdrawal',    'dir' => 'out', 'desc' => 'Bank payout ending 4417',       'date' => 'Nov 15, 2026 · 11:10 AM', 'iso' => '2026-11-15', 'method' => 'Bank ending 4417', 'balance' => 'Pending',   'status' => 'Pending',   'usd' => 5000.00],
    ['id' => 'TXN-988632', 'order' => 'ORD-8396', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'NordVPN, 1 year licence',       'date' => 'Nov 16, 2026 · 4:05 PM',  'iso' => '2026-11-16', 'method' => 'Card ending 4417', 'balance' => 'Available', 'status' => 'Completed', 'usd' => 31.20],
    ['id' => 'TXN-988190', 'order' => 'ORD-8392', 'cur' => 'USD', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Netflix Gift Card $30',         'date' => 'Nov 14, 2026 · 7:55 PM',  'iso' => '2026-11-14', 'method' => 'USD Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 30.00],
    ['id' => 'TXN-987501', 'order' => 'DEP-4381', 'cur' => 'USD', 'type' => 'Deposit',       'dir' => 'in',  'desc' => 'Card funding · Visa 4417',      'date' => 'Nov 12, 2026 · 8:28 AM',  'iso' => '2026-11-12', 'method' => 'Card ending 4417', 'balance' => 'Available', 'status' => 'Completed', 'usd' => 200.00],
    ['id' => 'TXN-987205', 'order' => 'ORD-8384', 'cur' => 'GHS', 'type' => 'Deposit',       'dir' => 'in',  'desc' => 'MTN MoMo wallet top-up',        'date' => 'Nov 10, 2026 · 12:18 PM', 'iso' => '2026-11-10', 'method' => 'MTN MoMo',         'balance' => 'Available', 'status' => 'Completed', 'usd' => 260.00],
    ['id' => 'TXN-986599', 'order' => 'ORD-8379', 'cur' => 'EUR', 'type' => 'Purchase',      'dir' => 'out', 'desc' => 'Figma Pro, 1 year licence',     'date' => 'Nov 08, 2026 · 10:42 AM', 'iso' => '2026-11-08', 'method' => 'EUR Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 98.50],
    ['id' => 'TXN-986120', 'order' => 'TRF-1169', 'cur' => 'USD', 'type' => 'Transfer',      'dir' => 'out', 'desc' => 'Sent to Amina Diallo',          'date' => 'Nov 05, 2026 · 2:51 PM',  'iso' => '2026-11-05', 'method' => 'USD Wallet',       'balance' => 'Available', 'status' => 'Completed', 'usd' => 25.00],
    ['id' => 'TXN-984901', 'order' => 'RWD-0084', 'cur' => 'USD', 'type' => 'Reward credit', 'dir' => 'in',  'desc' => 'Cashback on gift card order',   'date' => 'Oct 29, 2026 · 1:17 PM',  'iso' => '2026-10-29', 'method' => 'Rewards',          'balance' => 'Available', 'status' => 'Completed', 'usd' => 2.50],
];

$nvStatements = [
    ['id' => 'STM-2026-11-USD', 'cur' => 'USD', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 136.30,   'inflows' => 372.50,   'outflows' => 260.30,   'closing' => 248.50,   'txns' => 9,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-NGN', 'cur' => 'NGN', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 58320.00, 'inflows' => 45000.00, 'outflows' => 17920.00, 'closing' => 85400.00, 'txns' => 4,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-EUR', 'cur' => 'EUR', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 98.50,    'inflows' => 32.10,    'outflows' => 98.50,    'closing' => 32.10,    'txns' => 2,  'status' => 'Ready'],
    ['id' => 'STM-2026-11-GHS', 'cur' => 'GHS', 'period' => 'November 2026',  'range' => 'Nov 01 to Nov 24, 2026', 'opening' => 0.00,     'inflows' => 260.00,   'outflows' => 120.00,   'closing' => 140.00,   'txns' => 2,  'status' => 'Ready'],
    ['id' => 'STM-2026-10-USD', 'cur' => 'USD', 'period' => 'October 2026',   'range' => 'Oct 01 to Oct 31, 2026', 'opening' => 192.80,   'inflows' => 252.50,   'outflows' => 309.00,   'closing' => 136.30,   'txns' => 14, 'status' => 'Ready'],
    ['id' => 'STM-2026-09-USD', 'cur' => 'USD', 'period' => 'September 2026', 'range' => 'Sep 01 to Sep 30, 2026', 'opening' => 245.10,   'inflows' => 180.00,   'outflows' => 232.30,   'closing' => 192.80,   'txns' => 11, 'status' => 'Ready'],
];

$totalIn = 0.0;
$totalOut = 0.0;
foreach ($nvLedger as $tx) {
    $usdEq = nv_wallet_to_usd((float) $tx['usd'], $tx['cur']);
    if ($tx['dir'] === 'in') {
        $totalIn += $usdEq;
    } else {
        $totalOut += $usdEq;
    }
}

$typeFilters = ['All', 'Deposit', 'Purchase', 'Exchange', 'Transfer', 'Withdrawal', 'Refund', 'Reward credit'];
$statusCls = static fn(string $st): string => match ($st) {
    'Completed', 'Ready' => 'is-good',
    'Pending'            => 'is-warn',
    default              => 'is-bad',
};

$initialTab = (strtolower((string) ($_GET['tab'] ?? '')) === 'statements') ? 'statements' : 'ledger';
?>

<style>
.nv-act-bar {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 12px 20px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--nv-line);
}
.nv-act-bar .nv-tabs {
    margin-bottom: -1px;
    border-bottom: 0;
}
.nv-act-summary {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    font-size: 12.5px;
    color: var(--nv-muted);
    flex-wrap: wrap;
    padding-bottom: 11px;
}
.nv-act-summary b {
    font-weight: 600;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-act-summary .is-in b { color: var(--nv-good); }
.nv-act-panel[hidden] { display: none; }
@media (max-width: 720px) {
    .nv-act-bar {
        border-bottom: 0;
        gap: 10px;
    }
    .nv-act-bar .nv-tabs {
        width: 100%;
        margin-bottom: 0;
        border-bottom: 1px solid var(--nv-line);
    }
    .nv-act-summary {
        padding-bottom: 0;
    }
}
</style>

<div class="nv-ov" id="nv-act-page">

    <!-- Top Switcher: Ledger activity / Monthly statements -->
    <div class="nv-act-bar">
        <div class="nv-tabs" role="tablist" aria-label="Activity view">
            <button
                type="button"
                data-act-view="ledger"
                role="tab"
                aria-controls="nv-act-panel-ledger"
                aria-selected="<?= $initialTab === 'ledger' ? 'true' : 'false' ?>"
            >
                Ledger activity
                <span class="nv-tabs__badge"><?= count($nvLedger) ?></span>
            </button>
            <button
                type="button"
                data-act-view="statements"
                role="tab"
                aria-controls="nv-act-panel-statements"
                aria-selected="<?= $initialTab === 'statements' ? 'true' : 'false' ?>"
            >
                Monthly statements
                <span class="nv-tabs__badge"><?= count($nvStatements) ?></span>
            </button>
            <span class="nv-tabs__line" aria-hidden="true"></span>
        </div>

        <div class="nv-act-summary">
            <span class="is-in">Inflows: <b>+<?= nv_fmt_usd($totalIn) ?></b></span>
            <span aria-hidden="true">&middot;</span>
            <span>Outflows: <b>-<?= nv_fmt_usd($totalOut) ?></b></span>
            <?php if ($isConverted): ?>
                <span aria-hidden="true">&middot;</span>
                <span>Display rate: <b><?= htmlspecialchars($rateLabel, ENT_QUOTES, 'UTF-8') ?></b></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Panel 1: Ledger activity -->
    <section class="nv-card nv-card--flush nv-act-panel" id="nv-act-panel-ledger" role="tabpanel"<?= $initialTab === 'ledger' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-act-q" placeholder="Search reference, item or method..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-link-pill" id="nv-act-csv">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export CSV
                </button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Transaction type filter">
            <?php foreach ($typeFilters as $i => $f):
                $cnt = $f === 'All' ? count($nvLedger) : count(array_filter($nvLedger, static fn($t) => $t['type'] === $f));
            ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    data-act-type="<?= htmlspecialchars(strtolower($f), ENT_QUOTES, 'UTF-8') ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                >
                    <?= htmlspecialchars($f, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-act-table">
                <thead>
                    <tr>
                        <th>Activity &amp; reference</th>
                        <th>Currency</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvLedger as $t):
                        $isIn = $t['dir'] === 'in';
                        $sign = $isIn ? '+' : '-';
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $t['id'],
                            'order'      => $t['order'],
                            'ref'        => $t['id'],
                            'item'       => $t['type'] . ': ' . $t['desc'],
                            'date'       => $t['date'],
                            'method'     => $t['method'],
                            'localSub'   => nv_fmt_money((float) $t['usd'], $t['cur']),
                            'localFee'   => nv_fmt_money(0, $t['cur']),
                            'localTotal' => nv_fmt_money((float) $t['usd'], $t['cur']),
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-act-row
                            data-type="<?= htmlspecialchars(strtolower($t['type']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($t['id'] . ' ' . $t['order'] . ' ' . $t['cur'] . ' ' . $t['type'] . ' ' . $t['desc'] . ' ' . $t['method']), ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-id="<?= htmlspecialchars($t['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-order="<?= htmlspecialchars($t['order'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-date="<?= htmlspecialchars($t['iso'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-type="<?= htmlspecialchars($t['type'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-desc="<?= htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-method="<?= htmlspecialchars($t['method'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-balance="<?= htmlspecialchars($t['balance'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-status="<?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-cur="<?= htmlspecialchars($t['cur'], ENT_QUOTES, 'UTF-8') ?>"
                            data-csv-usd="<?= htmlspecialchars($sign . number_format((float) $t['usd'], 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico <?= $isIn ? 'tone-emerald' : 'tone-orange' ?>" aria-hidden="true">
                                        <?php if ($isIn): ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                                        <?php else: ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                                        <?php endif; ?>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($t['type'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($t['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="nv-mono" style="font-weight:700"><?= htmlspecialchars($t['cur'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-hide-phone><?= htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($t['method'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($t['status']) ?>"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b style="color:<?= $isIn ? 'var(--nv-good)' : 'var(--nv-ink)' ?>"><?= htmlspecialchars($sign . nv_fmt_money((float) $t['usd'], $t['cur']), ENT_QUOTES, 'UTF-8') ?></b>
                            </td>
                            <td class="is-right">
                                <button type="button" class="nv-rcp-btn" data-rcp-open="<?= $rcpPayload ?>">
                                    <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                                    <span>View receipt</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-act-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching ledger entries</b>
            <p>Try another reference, keyword or switch back to all transaction types.</p>
            <button type="button" class="nv-link-pill" id="nv-act-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-act-foot">
            <span id="nv-act-info"></span>
            <div class="nv-pager__btns" id="nv-act-pager"></div>
        </div>
    </section>

    <!-- Panel 2: Monthly statements -->
    <section class="nv-card nv-card--flush nv-act-panel" id="nv-act-panel-statements" role="tabpanel"<?= $initialTab === 'statements' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Monthly wallet statements</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Reconciled opening and closing balances per currency wallet</small>
            </div>
            <div class="nv-tablehead__right">
                <span class="nv-pill is-info">Multi-currency</span>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Statement period</th>
                        <th>Currency</th>
                        <th class="is-right">Opening</th>
                        <th class="is-right">Inflows</th>
                        <th class="is-right">Outflows</th>
                        <th class="is-right">Closing</th>
                        <th>Status</th>
                        <th class="is-right">Download</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvStatements as $s):
                        $stmtJson = htmlspecialchars(json_encode($s), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr>
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-blue" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($s['period'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= $s['txns'] ?> entries</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="nv-mono" style="font-weight:700"><?= htmlspecialchars($s['cur'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right" data-hide-phone>
                                <b><?= nv_fmt_money((float) $s['opening'], $s['cur']) ?></b>
                            </td>
                            <td class="is-right" data-hide-phone>
                                <b style="color:var(--nv-good)">+<?= nv_fmt_money((float) $s['inflows'], $s['cur']) ?></b>
                            </td>
                            <td class="is-right" data-hide-phone>
                                <b>-<?= nv_fmt_money((float) $s['outflows'], $s['cur']) ?></b>
                            </td>
                            <td class="is-right">
                                <b><?= nv_fmt_money((float) $s['closing'], $s['cur']) ?></b>
                            </td>
                            <td><span class="nv-pill <?= $statusCls($s['status']) ?>"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <button type="button" class="nv-link-pill" data-stmt-dl="<?= $stmtJson ?>" style="height:32px;padding:0 12px;font-size:12px">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Download
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-tablefoot">
            <span>Showing <b><?= count($nvStatements) ?></b> monthly statements (June 2026 to November 2026)</span>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Every movement is posted per currency on an immutable double-entry ledger. Select View receipt on any ledger entry to view or download its receipt.
    </p>

</div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<div class="nv-toast" id="nv-act-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';

    const toast = document.getElementById('nv-act-toast');
    let toastTimer;
    const showToast = (msg) => {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2400);
    };

    /* View tabs: Ledger activity / Monthly statements */
    const viewBtns = Array.from(document.querySelectorAll('[data-act-view]'));
    const panels = {
        ledger: document.getElementById('nv-act-panel-ledger'),
        statements: document.getElementById('nv-act-panel-statements'),
    };
    function switchActTab(target) {
        const next = target === 'statements' ? 'statements' : 'ledger';
        viewBtns.forEach((b) => {
            b.setAttribute('aria-selected', b.dataset.actView === next ? 'true' : 'false');
        });
        Object.entries(panels).forEach(([k, el]) => {
            if (el) el.hidden = k !== next;
        });
        if (next === 'ledger') render(false);
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('tab', next);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        window.dispatchEvent(new Event('resize'));
    }
    viewBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchActTab(btn.dataset.actView));
    });

    /* Ledger search, filter pills, pagination */
    const rows = Array.from(document.querySelectorAll('[data-act-row]'));
    const qInput = document.getElementById('nv-act-q');
    const typeBtns = Array.from(document.querySelectorAll('button[data-act-type]'));
    const tableEl = document.getElementById('nv-act-table');
    const emptyEl = document.getElementById('nv-act-empty');
    const footEl = document.getElementById('nv-act-foot');
    const infoEl = document.getElementById('nv-act-info');
    const pagerEl = document.getElementById('nv-act-pager');
    const resetBtn = document.getElementById('nv-act-reset');
    const csvBtn = document.getElementById('nv-act-csv');

    let curType = 'all';
    let curPage = 1;
    let lastMatched = rows.slice();
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput ? qInput.value : '').trim().toLowerCase();
        lastMatched = rows.filter((r) => (curType === 'all' || r.dataset.type === curType) && (!q || (r.dataset.q || '').includes(q)));

        const per = perPage();
        const pages = Math.max(1, Math.ceil(lastMatched.length / per));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * per;
        const end = start + per;

        rows.forEach((r) => { r.style.display = 'none'; });
        lastMatched.slice(start, end).forEach((r) => { r.style.display = ''; });

        const has = lastMatched.length > 0;
        if (tableEl) tableEl.style.display = has ? '' : 'none';
        if (emptyEl) emptyEl.hidden = has;
        if (footEl) footEl.style.display = has ? '' : 'none';

        if (has && infoEl && pagerEl) {
            infoEl.innerHTML = `Showing <b>${start + 1}–${Math.min(end, lastMatched.length)}</b> of <b>${lastMatched.length}</b> ledger entries`;
            pagerEl.innerHTML = '';
            const mk = (lbl, p, dis, act) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'nv-pg' + (act ? ' is-active' : '');
                b.textContent = lbl;
                b.disabled = dis;
                b.addEventListener('click', () => { curPage = p; render(false); });
                return b;
            };
            pagerEl.appendChild(mk('Prev', curPage - 1, curPage <= 1, false));
            for (let i = 1; i <= pages; i++) pagerEl.appendChild(mk(String(i), i, false, i === curPage));
            pagerEl.appendChild(mk('Next', curPage + 1, curPage >= pages, false));
        }
    }

    typeBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curType = b.dataset.actType || 'all';
            typeBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });

    qInput?.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));

    resetBtn?.addEventListener('click', () => {
        if (qInput) qInput.value = '';
        curType = 'all';
        typeBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });

    /* Real client-side CSV export of currently filtered ledger rows */
    const csvEsc = (v) => `"${String(v ?? '').replace(/"/g, '""')}"`;
    const downloadFile = (name, content, mime) => {
        const blob = new Blob([content], { type: mime });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = name;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    };

    csvBtn?.addEventListener('click', () => {
        if (!lastMatched.length) {
            showToast('No rows to export');
            return;
        }
        const header = ['Reference', 'Order', 'Date', 'Type', 'Description', 'Method', 'Balance', 'Currency', 'Amount USD', 'Status'];
        const lines = [header.map(csvEsc).join(',')];
        lastMatched.forEach((r) => {
            lines.push([
                r.dataset.csvId,
                r.dataset.csvOrder,
                r.dataset.csvDate,
                r.dataset.csvType,
                r.dataset.csvDesc,
                r.dataset.csvMethod,
                r.dataset.csvBalance,
                r.dataset.csvCur || 'USD',
                r.dataset.csvUsd,
                r.dataset.csvStatus,
            ].map(csvEsc).join(','));
        });
        downloadFile('nesvra-ledger-activity.csv', lines.join('\r\n'), 'text/csv;charset=utf-8;');
        showToast(`Exported ${lastMatched.length} ledger rows to CSV`);
    });

    /* Monthly statement download */
    document.querySelectorAll('[data-stmt-dl]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                const s = JSON.parse(btn.dataset.stmtDl);
                const lines = [
                    ['Statement ID', 'Period', 'Date Range', 'Currency', 'Opening Balance', 'Total Inflows', 'Total Outflows', 'Closing Balance', 'Entries', 'Status'].map(csvEsc).join(','),
                    [s.id, s.period, s.range, s.cur || 'USD', Number(s.opening).toFixed(2), Number(s.inflows).toFixed(2), Number(s.outflows).toFixed(2), Number(s.closing).toFixed(2), s.txns, s.status].map(csvEsc).join(','),
                ];
                downloadFile(`NESVRA-${s.id}.csv`, lines.join('\r\n'), 'text/csv;charset=utf-8;');
                showToast(`Downloaded ${s.period} statement`);
            } catch (e) {
                showToast('Unable to download statement');
            }
        });
    });

    render(true);
})();
</script>
