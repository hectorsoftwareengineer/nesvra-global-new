<?php

declare(strict_types=1);
/**
 * Customer Multi-Currency Wallet Overview (app/dashboard/pages/wallet.php)
 * Features the custom neumorphic wallet-balance.php component showing all 6 currency
 * wallets (USD, NGN, EUR, GBP, GHS, KES), live wallet details & quick actions synced
 * via wb:select, combined USD-equivalent monthly limit meter, and filterable multi-currency
 * Recent Activity table wired to receipt-modal.php.
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$wallets = (isset($nvCustomerWallets) && is_array($nvCustomerWallets) && !empty($nvCustomerWallets))
    ? $nvCustomerWallets
    : nv_get_wallets();
$totalPortfolioUsd = isset($nvCustomerTotalUsd)
    ? (float) $nvCustomerTotalUsd
    : nv_wallets_usd_total($wallets);
$defaultWalCode = (string) ($nvCustomerDefaultWallet ?? 'NGN');
$reqCur = strtoupper(trim((string) ($_GET['cur'] ?? $defaultWalCode)));
$activeWallet = nv_find_wallet($wallets, $reqCur);
$activeCode = (string) $activeWallet['code'];

$nvWalletTx = [];
if (isset($nvCustomerLedger) && is_array($nvCustomerLedger) && !empty($nvCustomerLedger)) {
    foreach ($nvCustomerLedger as $row) {
        $nvWalletTx[] = [
            'id'     => (string) ($row['id'] ?? ''),
            'order'  => (string) ($row['order'] ?? ''),
            'cur'    => (string) ($row['cur'] ?? 'USD'),
            'type'   => (string) ($row['type'] ?? ''),
            'dir'    => (string) ($row['dir'] ?? 'out'),
            'desc'   => (string) ($row['desc'] ?? ''),
            'date'   => (string) ($row['date'] ?? ''),
            'method' => (string) ($row['method'] ?? ''),
            'status' => (string) ($row['status'] ?? 'Completed'),
            'amt'    => (float) ($row['usd'] ?? 0.0),
        ];
    }
}

$wlMonthlyUsedUsd = (float) ($nvCustomerNovSpendUsd ?? 294.80);
$wlMonthlyCapUsd  = (float) ($nvCustomerProfile['monthly_limit_usd'] ?? 1000.00);
if (isset($nvCustomerLimits) && is_array($nvCustomerLimits)) {
    foreach ($nvCustomerLimits as $limRow) {
        if (($limRow['label'] ?? '') === 'Monthly spend') {
            $wlMonthlyUsedUsd = (float) ($limRow['used'] ?? $wlMonthlyUsedUsd);
            $wlMonthlyCapUsd  = (float) ($limRow['cap'] ?? $wlMonthlyCapUsd);
            break;
        }
    }
}
$wlMonthlyPct = (int) min(100, round(($wlMonthlyUsedUsd / max(1.0, $wlMonthlyCapUsd)) * 100));

$curFilters = ['All', 'USD', 'NGN', 'EUR', 'GBP', 'GHS', 'KES'];
$typeFilters = ['All', 'Deposit', 'Purchase', 'Exchange', 'Refund', 'Transfer', 'Withdrawal'];
$statusCls = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};
$activeWlTab = (($_GET['tab'] ?? '') === 'activity') ? 'activity' : 'overview';
?>

<style>
.nv-wl-panel[hidden] {
    display: none !important;
}
.nv-wl-bento {
    display: grid;
    grid-template-columns: minmax(0, 1.32fr) minmax(300px, 1fr);
    gap: var(--nv-gap);
    align-items: stretch;
}
.nv-wl-side {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.nv-wl-side > .nv-card {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.nv-wl-limit {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}
.nv-wl-limit__main {
    flex: 1 1 420px;
    min-width: 0;
}
.nv-wl-limit__acts {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: none;
}
@media (max-width: 760px) {
    .nv-wl-limit__acts {
        width: 100%;
    }
    .nv-wl-limit__acts > * {
        flex: 1;
        justify-content: center;
    }
}
.nv-wl-port-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.nv-wl-acts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}
.nv-wl-manage {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid var(--nv-line);
}
.nv-wl-delbtn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid rgba(220, 38, 38, 0.28);
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color .15s ease, color .15s ease, opacity .15s ease;
}
.nv-wl-delbtn:hover:not(:disabled) {
    background: var(--nv-bad);
    color: #ffffff;
}
.nv-wl-delbtn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}
.nv-wl-addlist {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin: 14px 0 4px;
}
.nv-wl-addopt {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    text-align: left;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-wl-addopt:hover { border-color: var(--nv-brand-blue); }
.nv-wl-addopt.is-picked {
    border-color: var(--nv-brand-blue);
    background: rgba(43, 91, 255, 0.09);
}
.nv-wl-addopt b { display: block; font-size: 13px; font-weight: 700; }
.nv-wl-addopt small { display: block; font-size: 11px; color: var(--nv-muted); }
.nv-wl-actbtn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 42px;
    padding: 0 12px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    transition: background-color .15s ease, border-color .15s ease, color .15s ease;
}
.nv-wl-actbtn:hover {
    border-color: var(--nv-brand-blue);
    color: var(--nv-brand-blue);
}
.nv-wl-actbtn--primary {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
    color: #ffffff;
}
.nv-wl-actbtn--primary:hover {
    background: var(--nv-accent-hi);
    border-color: var(--nv-accent-hi);
    color: #ffffff;
}
.nv-wl-curbar {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    padding: 0 20px 10px;
}
.nv-wl-curpill {
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-muted);
    cursor: pointer;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.nv-wl-curpill.is-active {
    background: #061B52;
    border-color: #061B52;
    color: #ffffff;
}
@media (max-width: 1080px) {
    .nv-wl-bento {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-wl-cardwrap {
        width: 100%;
    }
}
@media (max-width: 720px) {
    .nv-wl-cardwrap {
        max-width: none;
    }
    .nv-wl-sel-grid {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-wl-acts {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>

<div class="nv-ov" id="nv-wallet-page">

    <!-- Tostra Underline Tabs: Wallet overview | Recent activity -->
    <div class="nv-tabs" role="tablist" aria-label="Wallet sections">
        <button type="button" data-wl-tab="overview" role="tab" aria-selected="<?= $activeWlTab === 'overview' ? 'true' : 'false' ?>">
            Wallet overview
        </button>
        <button type="button" data-wl-tab="activity" role="tab" aria-selected="<?= $activeWlTab === 'activity' ? 'true' : 'false' ?>">
            Recent activity
            <span class="nv-tabs__badge"><?= count($nvWalletTx) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Wallet Overview (Row 1: Balance Card + Portfolio Overview | Row 2: Full-Width Combined Limit) -->
    <div class="nv-wl-panel" id="nv-wl-panel-overview" role="tabpanel"<?= $activeWlTab === 'overview' ? '' : ' hidden' ?>>
        <!-- Row 1: Balance Card + Portfolio Overview -->
        <div class="nv-wl-bento">
            <div class="nv-wl-cardwrap">
                <?php
                $wbWallets      = $wallets;
                $wbDefaultCur   = $activeCode;
                $wbMode         = 'hero';
                $wbFill         = true;
                $wbLinks        = [
                    'deposit'  => 'index.php?page=deposits&cur=' . urlencode($activeCode),
                    'fund'     => 'index.php?page=exchange&from=' . urlencode($activeCode),
                    'activity' => 'index.php?page=activity&cur=' . urlencode($activeCode),
                ];
                $wbLabels       = [
                    'deposit'        => 'Deposit',
                    'fund'           => 'Exchange',
                    'activity'       => 'Statements',
                    'activity_short' => 'History',
                ];
                require dirname(__DIR__) . '/partials/wallet-balance.php';
                ?>
            </div>

            <div class="nv-wl-side">
                <!-- Portfolio Summary & Quick Money Actions -->
                <section class="nv-card" aria-label="Portfolio actions and wallet management">
                    <div>
                        <div class="nv-wl-port-top">
                            <div>
                                <small style="display:block;font-size:12px;color:var(--nv-muted);margin-bottom:3px">Total portfolio value</small>
                                <b style="font-size:26px;font-weight:700;letter-spacing:-0.025em;color:var(--nv-ink)" id="nv-wl-total-usd"><?= nv_fmt_local($totalPortfolioUsd) ?></b>
                                <small style="display:block;font-size:12px;color:var(--nv-muted);margin-top:2px" id="nv-wl-active-line">
                                    Active: <b style="color:var(--nv-ink)"><?= htmlspecialchars($activeCode, ENT_QUOTES, 'UTF-8') ?></b> &middot; <?= nv_fmt_money((float) $activeWallet['amount'], $activeCode) ?>
                                </small>
                            </div>
                            <span class="nv-pill is-info" id="nv-wl-port-cnt"><?= count($wallets) ?> wallets</span>
                        </div>

                        <div class="nv-wl-acts">
                            <a id="nv-wl-go-dep" href="index.php?page=deposits&amp;cur=<?= urlencode($activeCode) ?>" class="nv-wl-actbtn nv-wl-actbtn--primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                Add money
                            </a>
                            <a id="nv-wl-go-fx" href="index.php?page=exchange&amp;from=<?= urlencode($activeCode) ?>" class="nv-wl-actbtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 20V4M4 8l4-4 4 4M16 4v16M12 16l4 4 4-4"/></svg>
                                Exchange
                            </a>
                            <a id="nv-wl-go-send" href="index.php?page=send&amp;cur=<?= urlencode($activeCode) ?>" class="nv-wl-actbtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                Send
                            </a>
                            <a id="nv-wl-go-wdr" href="index.php?page=withdraw&amp;cur=<?= urlencode($activeCode) ?>" class="nv-wl-actbtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                Withdraw
                            </a>
                        </div>
                    </div>

                    <div class="nv-wl-manage">
                        <a id="nv-wl-go-stmt" href="index.php?page=activity&amp;tab=statements" class="nv-link-pill" style="height:34px;font-size:12px">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Statements
                        </a>
                        <button type="button" class="nv-wl-delbtn" id="nv-wl-del-open"<?= $activeCode === 'USD' ? ' disabled title="Primary USD wallet cannot be deleted"' : '' ?>>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            <span id="nv-wl-del-lbl"><?= $activeCode === 'USD' ? 'Primary USD' : 'Delete ' . htmlspecialchars($activeCode, ENT_QUOTES, 'UTF-8') . ' wallet' ?></span>
                        </button>
                    </div>
                </section>
            </div>
        </div>

        <!-- Row 2: Full-Width Combined Monthly Limit Card -->
        <section class="nv-card nv-wl-limit" style="margin-top:var(--nv-gap)" aria-label="Combined monthly limit">
            <div class="nv-wl-limit__main">
                <div class="nv-chead" style="margin-bottom:8px">
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                        <h2>Combined monthly limit</h2>
                        <span class="nv-pill is-good">Level 1</span>
                    </div>
                    <b style="font-size:20px;font-weight:700;letter-spacing:-0.02em;color:var(--nv-ink)">
                        <?= nv_fmt_local($wlMonthlyUsedUsd) ?> <span style="font-size:13.5px;font-weight:500;color:var(--nv-muted)">/ <?= nv_fmt_local($wlMonthlyCapUsd) ?> equiv.</span>
                    </b>
                </div>
                <div class="nv-meter" role="progressbar" aria-valuenow="<?= $wlMonthlyPct ?>" aria-valuemin="0" aria-valuemax="100">
                    <i style="width:<?= $wlMonthlyPct ?>%"></i>
                </div>
                <p style="margin:6px 0 0;font-size:12.5px;color:var(--nv-muted);line-height:1.45">
                    <?= $wlMonthlyPct ?>% used across all currency wallets combined. Upgrade KYC to unlock higher global limits and FX quotas.
                </p>
            </div>
            <div class="nv-wl-limit__acts">
                <a href="index.php?page=limits" class="nv-link-pill" style="height:40px;padding:0 18px">View limits</a>
                <a href="index.php?page=verify" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Upgrade KYC</a>
            </div>
        </section>
    </div>

    <!-- Tab 2: Recent Multi-Currency Activity Table -->
    <div class="nv-wl-panel" id="nv-wl-panel-activity" role="tabpanel"<?= $activeWlTab === 'activity' ? '' : ' hidden' ?>>
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Recent activity</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Filter by currency or movement type. View receipts on any completed row.</small>
            </div>
            <div class="nv-mkt-search" style="max-width:290px;height:38px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-wl-q" placeholder="Search activity or ref..." autocomplete="off">
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Activity type filter">
            <?php foreach ($typeFilters as $i => $f):
                $cnt = $f === 'All' ? count($nvWalletTx) : count(array_filter($nvWalletTx, static fn($t) => $t['type'] === $f));
                $lbl = $f === 'All' ? 'All' : ($f === 'Exchange' ? 'Exchanges' : $f . 's');
            ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    data-wl-type="<?= htmlspecialchars(strtolower($f), ENT_QUOTES, 'UTF-8') ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                >
                    <?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-wl-curbar" role="group" aria-label="Currency filter">
            <?php foreach ($curFilters as $i => $cf): ?>
                <button type="button" class="nv-wl-curpill<?= $i === 0 ? ' is-active' : '' ?>" data-wl-cur="<?= htmlspecialchars($cf, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($cf === 'All' ? 'All currencies' : $cf, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-wl-table" data-nv-auto-pager>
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
                    <?php foreach ($nvWalletTx as $t):
                        $isIn = $t['dir'] === 'in';
                        $sign = $isIn ? '+' : '-';
                        $native = nv_fmt_money((float) $t['amt'], $t['cur']);
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $t['id'],
                            'order'      => $t['order'],
                            'ref'        => $t['id'],
                            'item'       => $t['type'] . ': ' . $t['desc'],
                            'date'       => $t['date'],
                            'method'     => $t['method'],
                            'localSub'   => $native,
                            'localFee'   => nv_fmt_money(0, $t['cur']),
                            'localTotal' => $native,
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-wl-row
                            data-type="<?= htmlspecialchars(strtolower($t['type']), ENT_QUOTES, 'UTF-8') ?>"
                            data-cur="<?= htmlspecialchars($t['cur'], ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($t['id'] . ' ' . $t['order'] . ' ' . $t['cur'] . ' ' . $t['type'] . ' ' . $t['desc']), ENT_QUOTES, 'UTF-8') ?>"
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
                            <td><?= htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t['method'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($t['status']) ?>"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b style="color:<?= $isIn ? 'var(--nv-good)' : 'var(--nv-ink)' ?>"><?= htmlspecialchars($sign . $native, ENT_QUOTES, 'UTF-8') ?></b>
                            </td>
                            <td class="is-right">
                                <button type="button" data-rcp-open="<?= $rcpPayload ?>">View receipt</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-wl-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching activity</b>
            <p>Try another keyword or clear your currency and type filters.</p>
            <button type="button" class="nv-link-pill" id="nv-wl-reset" style="margin-top:8px">Reset filters</button>
        </div>
    </section>
    </div>

    <div class="nv-footnote">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span>Every wallet balance is derived from an immutable double-entry ledger per currency, keeping available, pending, and reserved funds strictly separated.</span>
    </div>

</div>

<!-- Add Currency Wallet Modal -->
<div class="nv-qmodal" id="nv-wl-add-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-wl-add-title" style="max-width:460px">
        <button type="button" class="nv-qmodal__close" id="nv-wl-add-close" aria-label="Close">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:24px">
            <span class="nv-qmodal__eyebrow">Multi-currency wallet</span>
            <h2 id="nv-wl-add-title" style="margin-bottom:6px">Add a currency wallet</h2>
            <p class="nv-qmodal__desc" style="margin-bottom:4px">Choose a supported currency to open a new balance sub-account.</p>
            <div class="nv-wl-addlist" id="nv-wl-addlist">
                <?php
                $extraWallets = [
                    ['code' => 'CAD', 'name' => 'Canadian Dollar',    'symbol' => 'CA$', 'decimals' => 2, 'rate' => 1.37,  'flag' => 'ca'],
                    ['code' => 'ZAR', 'name' => 'South African Rand', 'symbol' => 'R',   'decimals' => 2, 'rate' => 18.2,  'flag' => 'za'],
                    ['code' => 'INR', 'name' => 'Indian Rupee',       'symbol' => '₹',   'decimals' => 0, 'rate' => 84.1,  'flag' => 'in'],
                    ['code' => 'AED', 'name' => 'UAE Dirham',         'symbol' => 'AED ','decimals' => 2, 'rate' => 3.67,  'flag' => 'ae'],
                    ['code' => 'JPY', 'name' => 'Japanese Yen',       'symbol' => '¥',   'decimals' => 0, 'rate' => 151.0, 'flag' => 'jp'],
                    ['code' => 'BRL', 'name' => 'Brazilian Real',     'symbol' => 'R$',  'decimals' => 2, 'rate' => 5.6,   'flag' => 'br'],
                ];
                foreach ($extraWallets as $idx => $ew): ?>
                    <button
                        type="button"
                        class="nv-wl-addopt<?= $idx === 0 ? ' is-picked' : '' ?>"
                        data-add-cur="<?= htmlspecialchars($ew['code'], ENT_QUOTES, 'UTF-8') ?>"
                        data-add-name="<?= htmlspecialchars($ew['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-add-sym="<?= htmlspecialchars($ew['symbol'], ENT_QUOTES, 'UTF-8') ?>"
                        data-add-dec="<?= (int) $ew['decimals'] ?>"
                        data-add-rate="<?= htmlspecialchars((string) $ew['rate'], ENT_QUOTES, 'UTF-8') ?>"
                        data-add-flag="<?= htmlspecialchars($ew['flag'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <div>
                            <b><?= htmlspecialchars($ew['code'], ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars($ew['name'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <span class="nv-mono" style="font-size:12px;font-weight:700;color:var(--nv-muted)"><?= htmlspecialchars(trim($ew['symbol']), ENT_QUOTES, 'UTF-8') ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div style="display:flex;gap:10px;margin-top:16px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-wl-add-cancel" style="flex:1;height:40px">Cancel</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-wl-add-confirm" style="flex:1.4;height:40px">Create wallet</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete / Close Wallet Modal -->
<div class="nv-qmodal" id="nv-wl-del-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-wl-del-title" style="max-width:440px">
        <button type="button" class="nv-qmodal__close" id="nv-wl-del-close" aria-label="Close">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:24px">
            <span class="nv-qmodal__eyebrow" style="color:var(--nv-bad)">Close wallet</span>
            <h2 id="nv-wl-del-title" style="margin-bottom:8px">Delete wallet?</h2>
            <p class="nv-qmodal__desc" id="nv-wl-del-msg" style="margin-bottom:16px"></p>
            <div id="nv-wl-del-actions" style="display:flex;gap:10px"></div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-wl-toast" role="status" aria-live="polite"></div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<script>
(function () {
    'use strict';
    const page = document.getElementById('nv-wallet-page');
    const wbEl = page.querySelector('[data-wb]');
    const rows = Array.from(document.querySelectorAll('[data-wl-row]'));
    const qInput = document.getElementById('nv-wl-q');
    const typeBtns = Array.from(document.querySelectorAll('button[data-wl-type]'));
    const curBtns = Array.from(document.querySelectorAll('button[data-wl-cur]'));
    const tableEl = document.getElementById('nv-wl-table');
    const emptyEl = document.getElementById('nv-wl-empty');
    const delBtn = document.getElementById('nv-wl-del-open');
    const delLbl = document.getElementById('nv-wl-del-lbl');
    const portCnt = document.getElementById('nv-wl-port-cnt');
    const activeLine = document.getElementById('nv-wl-active-line');
    const toast = document.getElementById('nv-wl-toast');

    /* Tostra Underline Tabs: Wallet overview | Recent activity */
    const wlPanels = {
        overview: document.getElementById('nv-wl-panel-overview'),
        activity: document.getElementById('nv-wl-panel-activity'),
    };
    const wlTabBtns = Array.from(document.querySelectorAll('[data-wl-tab]'));
    function switchWlTab(tab) {
        const next = tab === 'activity' ? 'activity' : 'overview';
        Object.keys(wlPanels).forEach((k) => {
            if (wlPanels[k]) wlPanels[k].hidden = (k !== next);
        });
        wlTabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.wlTab === next ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (next === 'activity') u.searchParams.set('tab', 'activity');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    wlTabBtns.forEach((b) => b.addEventListener('click', () => switchWlTab(b.dataset.wlTab)));

    let curType = 'all';
    let curCode = 'All';
    let activeWallet = {
        code: <?= json_encode($activeCode) ?>,
        name: <?= json_encode($activeWallet['name']) ?>,
        avail: <?= json_encode((float) $activeWallet['amount']) ?>,
        pending: <?= json_encode((float) $activeWallet['pending']) ?>,
        reserved: <?= json_encode((float) $activeWallet['reserved']) ?>,
        symbol: <?= json_encode($activeWallet['symbol']) ?>,
        decimals: <?= json_encode((int) $activeWallet['decimals']) ?>,
    };

    let toastT;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastT);
        toastT = setTimeout(() => toast.classList.remove('is-show'), 2600);
    }

    function fmtNative(amount, sym, dec) {
        const n = Number(amount || 0);
        return sym + n.toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    }

    function syncActiveUI(d) {
        activeWallet = d;
        if (activeLine) {
            activeLine.innerHTML = 'Active: <b style="color:var(--nv-ink)">' + d.code + '</b> &middot; ' + fmtNative(d.avail, d.symbol, d.decimals);
        }
        document.getElementById('nv-wl-go-dep').href = 'index.php?page=deposits&cur=' + encodeURIComponent(d.code);
        document.getElementById('nv-wl-go-fx').href = 'index.php?page=exchange&from=' + encodeURIComponent(d.code);
        document.getElementById('nv-wl-go-send').href = 'index.php?page=send&cur=' + encodeURIComponent(d.code);
        document.getElementById('nv-wl-go-wdr').href = 'index.php?page=withdraw&cur=' + encodeURIComponent(d.code);
        if (delBtn && delLbl) {
            const isPrimary = d.code === 'USD';
            delBtn.disabled = isPrimary;
            delBtn.title = isPrimary ? 'Primary USD wallet cannot be deleted' : ('Delete ' + d.code + ' wallet');
            delLbl.textContent = isPrimary ? 'Primary USD' : ('Delete ' + d.code + ' wallet');
        }
        if (portCnt && wbEl) {
            const n = wbEl.querySelectorAll('[data-wb-row]').length;
            portCnt.textContent = n + (n === 1 ? ' wallet' : ' wallets');
        }
    }

    page.addEventListener('wb:select', (ev) => {
        if (ev.detail && ev.detail.code) syncActiveUI(ev.detail);
    });

    /* Add Wallet Modal */
    const addModal = document.getElementById('nv-wl-add-modal');
    const addOpts = Array.from(document.querySelectorAll('[data-add-cur]'));
    let pickedAdd = addOpts[0] || null;
    const openAdd = () => { addModal.classList.add('is-open'); addModal.setAttribute('aria-hidden', 'false'); };
    const closeAdd = () => { addModal.classList.remove('is-open'); addModal.setAttribute('aria-hidden', 'true'); };

    wbEl?.querySelector('[data-wb-add-trigger]')?.addEventListener('click', openAdd);
    document.getElementById('nv-wl-add-close')?.addEventListener('click', closeAdd);
    document.getElementById('nv-wl-add-cancel')?.addEventListener('click', closeAdd);
    addModal?.addEventListener('click', (e) => { if (e.target === addModal) closeAdd(); });

    addOpts.forEach((btn) => {
        btn.addEventListener('click', () => {
            pickedAdd = btn;
            addOpts.forEach((x) => x.classList.toggle('is-picked', x === btn));
        });
    });

    document.getElementById('nv-wl-add-confirm')?.addEventListener('click', () => {
        if (!pickedAdd || !wbEl || !wbEl.wbAddWallet) return;
        const code = pickedAdd.dataset.addCur;
        const sym = pickedAdd.dataset.addSym;
        const flagSvg = '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true"><rect width="72" height="72" fill="#2b5bff"/><text x="36" y="44" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' + code.slice(0, 2) + '</text></svg>';
        wbEl.wbAddWallet({
            code,
            name: pickedAdd.dataset.addName,
            symbol: sym,
            decimals: parseInt(pickedAdd.dataset.addDec || '2', 10),
            rate: parseFloat(pickedAdd.dataset.addRate || '1'),
            amount: 0,
            flagSvg,
        });
        closeAdd();
        showToast(code + ' wallet added');
    });

    /* Delete Wallet Modal */
    const delModal = document.getElementById('nv-wl-del-modal');
    const delTitle = document.getElementById('nv-wl-del-title');
    const delMsg = document.getElementById('nv-wl-del-msg');
    const delActions = document.getElementById('nv-wl-del-actions');
    const closeDel = () => { delModal.classList.remove('is-open'); delModal.setAttribute('aria-hidden', 'true'); };

    document.getElementById('nv-wl-del-close')?.addEventListener('click', closeDel);
    delModal?.addEventListener('click', (e) => { if (e.target === delModal) closeDel(); });

    delBtn?.addEventListener('click', () => {
        const d = activeWallet;
        if (!d || d.code === 'USD') return;
        const hasFunds = (Number(d.avail) > 0 || Number(d.pending) > 0 || Number(d.reserved) > 0);
        if (hasFunds) {
            delTitle.textContent = d.code + ' wallet still has funds';
            delMsg.textContent = 'Your ' + d.code + ' wallet holds ' + fmtNative(d.avail, d.symbol, d.decimals) + ' (plus any pending/reserved funds). Convert or withdraw the balance to ' + fmtNative(0, d.symbol, d.decimals) + ' before closing this wallet.';
            delActions.innerHTML = '<a href="index.php?page=exchange&from=' + encodeURIComponent(d.code) + '" class="nv-pbtn nv-pbtn--add" style="flex:1;height:40px">Convert balance</a>'
                + '<a href="index.php?page=withdraw&cur=' + encodeURIComponent(d.code) + '" class="nv-pbtn nv-pbtn--ghost" style="flex:1;height:40px">Withdraw</a>';
        } else {
            delTitle.textContent = 'Delete ' + d.code + ' wallet?';
            delMsg.textContent = 'This will remove the empty ' + d.code + ' (' + d.name + ') sub-account from your wallet list. Past ledger statements remain archived.';
            delActions.innerHTML = '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-wl-del-cancel" style="flex:1;height:40px">Cancel</button>'
                + '<button type="button" class="nv-pbtn" id="nv-wl-del-go" style="flex:1.3;height:40px;background:var(--nv-bad);color:#fff">Delete wallet</button>';
            document.getElementById('nv-wl-del-cancel')?.addEventListener('click', closeDel);
            document.getElementById('nv-wl-del-go')?.addEventListener('click', () => {
                const removed = d.code;
                if (wbEl && wbEl.wbRemoveWallet) wbEl.wbRemoveWallet(removed);
                closeDel();
                showToast(removed + ' wallet deleted');
            });
        }
        delModal.classList.add('is-open');
        delModal.setAttribute('aria-hidden', 'false');
    });

    function render() {
        const q = (qInput.value || '').trim().toLowerCase();
        let n = 0;
        rows.forEach((r) => {
            const ok = (curType === 'all' || r.dataset.type === curType)
                && (curCode === 'All' || r.dataset.cur === curCode)
                && (!q || r.dataset.q.includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        tableEl.style.display = n > 0 ? '' : 'none';
        emptyEl.hidden = n > 0;
    }

    typeBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curType = b.dataset.wlType;
            typeBtns.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
            render();
        });
    });

    curBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curCode = b.dataset.wlCur;
            curBtns.forEach((x) => x.classList.toggle('is-active', x === b));
            render();
        });
    });

    qInput.addEventListener('input', render);
    document.getElementById('nv-wl-reset').addEventListener('click', () => {
        qInput.value = '';
        curType = 'all';
        curCode = 'All';
        typeBtns.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        curBtns.forEach((x, i) => x.classList.toggle('is-active', i === 0));
        render();
    });

    const displayRate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1.0)) ?>;
    const displaySym  = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const displayDec  = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const fmtLocal = (usd) => displaySym + (Number(usd || 0) * displayRate).toLocaleString('en-US', { minimumFractionDigits: displayDec, maximumFractionDigits: displayDec });

    function syncLiveWallets() {
        if (!window.nvCustomerWallets || !wbEl) return;
        const list = window.nvCustomerWallets.list();
        let totalUsd = 0;
        const rowsWb = Array.from(wbEl.querySelectorAll('[data-wb-row]'));
        list.forEach((w) => {
            const rate = Number(w.rate || 1);
            if (rate > 0) totalUsd += Number(w.amount || 0) / rate;
            const btn = rowsWb.find((x) => x.dataset.code === w.code);
            if (!btn) return;
            const formatted = window.nvCustomerWallets.fmtNative(w.amount, w.code);
            btn.dataset.amt = formatted;
            btn.dataset.rawAvail = String(w.amount);
            const valSpan = btn.querySelector('.wb-pill__copy span');
            if (valSpan) valSpan.textContent = formatted;
            if (btn.classList.contains('is-active')) {
                const heroAmt = wbEl.querySelector('[data-wb-amt]');
                if (heroAmt) heroAmt.textContent = formatted;
                syncActiveUI(Object.assign({}, activeWallet, {
                    code: w.code,
                    name: w.name,
                    avail: Number(w.amount || 0),
                    symbol: w.symbol,
                    decimals: Number(w.decimals != null ? w.decimals : 2),
                }));
            }
        });
        const totalEl = document.getElementById('nv-wl-total-usd');
        if (totalEl) totalEl.textContent = fmtLocal(totalUsd);
    }

    window.addEventListener('nv:customer:wallets', syncLiveWallets);
    syncLiveWallets();
    render();
})();
</script>
