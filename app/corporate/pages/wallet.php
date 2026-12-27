<?php

declare(strict_types=1);
/**
 * Corporate Multi-Currency Wallet & Treasury (app/corporate/pages/wallet.php)
 * 5 Tostra underline tabs with ?tab= URL sync:
 *   balances | fund | methods | transactions | statements
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = match ($requestedSlug) {
        'payment-methods' => 'methods',
        'transactions'    => 'transactions',
        'statements'      => 'statements',
        default           => 'balances',
    };
} elseif ($rawTab === 'payment-methods') {
    $rawTab = 'methods';
}
$activeTab = in_array($rawTab, ['balances', 'fund', 'methods', 'transactions', 'statements'], true) ? $rawTab : 'balances';

$curRate  = (float) ($nvCurMeta['rate'] ?? 1);
$curSym   = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec   = (int) ($nvCurMeta['decimals'] ?? 2);
$curCode  = (string) ($nvActiveCur ?? ($nvCurMeta['code'] ?? 'USD'));
$corpName = (string) ($nvCorpProfile['trading'] ?? 'Northstar Trading');
$firstW   = $nvCorpWallets[0];

$firstUsdVal = nv_wallet_to_usd((float) $firstW['amount'], (string) $firstW['code']);
$firstShare  = $nvCorpTotalUsd > 0 ? round(($firstUsdVal / $nvCorpTotalUsd) * 100, 1) : 0.0;

$methodsSeed = [];
foreach ($nvCorpPaymentMethods as $pm) {
    $lblLow = strtolower((string) ($pm['label'] ?? '') . ' ' . (string) ($pm['provider'] ?? ''));
    $mType  = 'Bank transfer';
    if (str_contains($lblLow, 'visa') || str_contains($lblLow, 'card') || str_contains($lblLow, 'mastercard')) {
        $mType = 'Corporate card';
    } elseif (str_contains($lblLow, 'momo') || str_contains($lblLow, 'mobile') || str_contains($lblLow, 'mpesa')) {
        $mType = 'Mobile money';
    }
    $methodsSeed[] = [
        'id'       => (string) $pm['id'],
        'label'    => (string) $pm['label'],
        'provider' => (string) $pm['provider'],
        'cur'      => strtoupper((string) $pm['cur']),
        'type'     => $mType,
        'default'  => !empty($pm['default']),
        'status'   => (string) ($pm['status'] ?? 'Active'),
    ];
}
?>
<style>
.nv-cwlt-top { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: var(--nv-gap); align-items: stretch; }
@media (max-width: 980px) { .nv-cwlt-top { grid-template-columns: minmax(0, 1fr); } }
.nv-cwlt-detail { display: flex; flex-direction: column; justify-content: space-between; gap: 18px; }
.nv-cwlt-headrow { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.nv-cwlt-curtag { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; background: rgba(43, 91, 255, 0.1); color: #2B5BFF; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; }
html[data-theme="dark"] .nv-cwlt-curtag { background: rgba(96, 165, 250, 0.18); color: #93C5FD; }
.nv-cwlt-balhero { margin-top: 12px; }
.nv-cwlt-balhero small { display: block; font-size: 12px; color: var(--nv-muted); margin-bottom: 4px; }
.nv-cwlt-balhero b { display: block; font-size: 30px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; line-height: 1.1; }
.nv-cwlt-balhero span { display: block; margin-top: 4px; font-size: 12.5px; color: var(--nv-muted); }
.nv-cwlt-kvgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: 14px; }
@media (max-width: 520px) { .nv-cwlt-kvgrid { grid-template-columns: minmax(0, 1fr); } }
.nv-cwlt-kv { padding: 10px 12px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); }
.nv-cwlt-kv small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-cwlt-kv strong { font-size: 13.5px; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-cwlt-meta { display: flex; flex-direction: column; gap: 8px; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--nv-line); font-size: 13px; }
.nv-cwlt-meta div { display: flex; justify-content: space-between; gap: 12px; }
.nv-cwlt-share { display: inline-flex; align-items: center; gap: 8px; min-width: 110px; justify-content: flex-end; }
.nv-cwlt-bar { width: 64px; height: 6px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-cwlt-bar > i { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2B5BFF, #00B5E2); }
.nv-cwlt-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cwlt-filter { height: 38px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card-2); color: var(--nv-ink); font: 500 13px/1 var(--nv-font); outline: 0; }
.nv-cwlt-filter:focus { border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }
.nv-cwlt-presets { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
.nv-cwlt-chip { height: 30px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card-2); color: var(--nv-ink); font: 600 12px/1 var(--nv-font); cursor: pointer; transition: border-color 0.15s ease, background-color 0.15s ease; }
.nv-cwlt-chip:hover { border-color: var(--nv-accent); background: var(--nv-accent-soft); }
.nv-cwlt-err { font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 2px; }
.nv-cwlt-err[hidden] { display: none !important; }
.nv-cwlt-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
.nv-cwlt-banner { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 16px; border-radius: 14px; border: 1px solid rgba(10, 143, 94, 0.35); background: rgba(10, 143, 94, 0.08); margin-bottom: 14px; font-size: 13px; color: var(--nv-ink); }
.nv-cwlt-banner[hidden] { display: none !important; }
.nv-cwlt-methods { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 14px; padding: 18px 22px 22px; }
@media (max-width: 640px) { .nv-cwlt-methods { grid-template-columns: minmax(0, 1fr); padding: 14px 16px 18px; } }
.nv-cwlt-mcard { display: flex; flex-direction: column; justify-content: space-between; gap: 14px; padding: 18px; border-radius: 16px; background: var(--nv-card-2); border: 1px solid var(--nv-line); transition: border-color 0.16s ease, box-shadow 0.16s ease; }
.nv-cwlt-mcard.is-default { border-color: rgba(43, 91, 255, 0.4); background: color-mix(in srgb, #2B5BFF 5%, var(--nv-card)); box-shadow: 0 8px 20px -16px rgba(43, 91, 255, 0.45); }
.nv-cwlt-mcard__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.nv-cwlt-mcard__ico { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 11px; background: var(--nv-card); border: 1px solid var(--nv-line); color: var(--nv-ink); flex: none; }
.nv-cwlt-mcard.is-default .nv-cwlt-mcard__ico { background: rgba(43, 91, 255, 0.12); border-color: rgba(43, 91, 255, 0.25); color: #2B5BFF; }
.nv-cwlt-mcard__acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid var(--nv-line); }
.nv-cwlt-danger { background: transparent; border: 1px solid rgba(220, 38, 38, 0.32); color: #DC2626; }
.nv-cwlt-danger:hover { background: rgba(220, 38, 38, 0.08); border-color: #DC2626; }
.nv-cwlt-mono { font-family: var(--nv-mono); font-size: 12px; font-weight: 700; color: var(--nv-ink); }
.nv-cwlt-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-cwlt-pos { color: #0A8F5E; font-weight: 700; }
.nv-cwlt-neg { color: var(--nv-ink); font-weight: 700; }
.nv-cwlt-row-acts { display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; justify-content: flex-end; }
.nv-cwlt-stmt-sum { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin: 14px 0; }
@media (max-width: 520px) { .nv-cwlt-stmt-sum { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-ov" id="nv-cwlt-page">
    <nav class="nv-tabs" role="tablist" aria-label="Corporate wallet navigation">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'balances' ? ' is-active' : '' ?>" data-cwlt-tab="balances" role="tab" aria-selected="<?= $activeTab === 'balances' ? 'true' : 'false' ?>">
            Balances <span class="nv-tabs__badge" id="nv-cwlt-wcnt"><?= count($nvCorpWallets) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'fund' ? ' is-active' : '' ?>" data-cwlt-tab="fund" role="tab" aria-selected="<?= $activeTab === 'fund' ? 'true' : 'false' ?>">
            Fund wallet
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'methods' ? ' is-active' : '' ?>" data-cwlt-tab="methods" role="tab" aria-selected="<?= $activeTab === 'methods' ? 'true' : 'false' ?>">
            Payment methods <span class="nv-tabs__badge" id="nv-cwlt-mcnt"><?= count($methodsSeed) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'transactions' ? ' is-active' : '' ?>" data-cwlt-tab="transactions" role="tab" aria-selected="<?= $activeTab === 'transactions' ? 'true' : 'false' ?>">
            Transactions <span class="nv-tabs__badge" id="nv-cwlt-tcnt"><?= count($nvCorpTransactions) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'statements' ? ' is-active' : '' ?>" data-cwlt-tab="statements" role="tab" aria-selected="<?= $activeTab === 'statements' ? 'true' : 'false' ?>">
            Statements <span class="nv-tabs__badge"><?= count($nvCorpStatements) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Balances -->
    <div data-cwlt-panel="balances"<?= $activeTab === 'balances' ? '' : ' hidden' ?>>
        <div class="nv-cwlt-top">
            <div>
                <?php
                $wbWallets    = $nvCorpWallets;
                $wbMode       = 'hero';
                $wbFill       = true;
                $wbDefaultCur = 'USD';
                $wbLinks      = [
                    'deposit'  => 'index.php?page=wallet&tab=fund',
                    'fund'     => 'index.php?page=wallet&tab=methods',
                    'activity' => 'index.php?page=wallet&tab=transactions',
                ];
                $wbLabels     = [
                    'deposit'        => 'Fund wallet',
                    'fund'           => 'Payment methods',
                    'activity'       => 'Transactions',
                    'activity_short' => 'Ledger',
                ];
                require dirname(__DIR__, 2) . '/dashboard/partials/wallet-balance.php';
                ?>
            </div>

            <section class="nv-card nv-cwlt-detail" aria-live="polite">
                <div>
                    <div class="nv-cwlt-headrow">
                        <span class="nv-cwlt-curtag" id="nv-cwlt-act-tag"><?= htmlspecialchars($firstW['code'], ENT_QUOTES, 'UTF-8') ?> CORPORATE WALLET</span>
                        <span class="nv-pill is-good" id="nv-cwlt-act-status">Active</span>
                    </div>
                    <h2 id="nv-cwlt-act-name" style="margin:12px 0 2px;font-size:21px;font-weight:700;color:var(--nv-ink)"><?= htmlspecialchars($firstW['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="nv-muted" style="margin:0;font-size:13px">Treasury account for <?= htmlspecialchars($corpName, ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="nv-cwlt-balhero">
                        <small>Available balance</small>
                        <b id="nv-cwlt-act-avail"><?= htmlspecialchars(nv_fmt_money((float) $firstW['amount'], (string) $firstW['code']), ENT_QUOTES, 'UTF-8') ?></b>
                        <span id="nv-cwlt-act-equiv">Approx. <?= htmlspecialchars(nv_fmt_local($firstUsdVal), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equivalent)</span>
                    </div>

                    <div class="nv-cwlt-kvgrid">
                        <div class="nv-cwlt-kv">
                            <small>Pending</small>
                            <strong id="nv-cwlt-act-pend"><?= htmlspecialchars(nv_fmt_money((float) $firstW['pending'], (string) $firstW['code']), ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div class="nv-cwlt-kv">
                            <small>Reserved</small>
                            <strong id="nv-cwlt-act-resv"><?= htmlspecialchars(nv_fmt_money((float) $firstW['reserved'], (string) $firstW['code']), ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div class="nv-cwlt-kv">
                            <small>Portfolio share</small>
                            <strong id="nv-cwlt-act-share"><?= number_format($firstShare, 1) ?>%</strong>
                        </div>
                    </div>

                    <div class="nv-cwlt-meta">
                        <div><span class="nv-muted">Consolidated treasury</span><strong id="nv-cwlt-total-local"><?= htmlspecialchars(nv_fmt_local($nvCorpTotalUsd), ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div><span class="nv-muted">Indicative FX rate</span><strong id="nv-cwlt-act-rate">1 USD = <?= number_format((float) $firstW['rate'], (float) $firstW['rate'] >= 100 ? 0 : 2) ?> <?= htmlspecialchars($firstW['code'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    </div>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cwlt-btn-fund-active" style="height:40px;padding:0 18px">+ Fund wallet</button>
                    <button type="button" class="nv-btn-ghost" id="nv-cwlt-btn-ledger-active" style="height:40px;padding:0 16px">View ledger</button>
                </div>
            </section>
        </div>

        <section class="nv-card nv-card--flush" style="margin-top:var(--nv-gap)">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Multi-currency portfolio breakdown</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Native balances shown per currency alongside <?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equivalent values.</p>
                </div>
                <div class="nv-tablehead__right">
                    <span class="nv-pill is-info" id="nv-cwlt-port-pill">Total: <?= htmlspecialchars(nv_fmt_local($nvCorpTotalUsd), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Currency</th>
                            <th class="is-num">Available</th>
                            <th class="is-num">Pending</th>
                            <th class="is-num">Reserved</th>
                            <th class="is-num"><?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equiv.</th>
                            <th class="is-num">Share</th>
                            <th class="is-num">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cwlt-port-body">
                        <?php foreach ($nvCorpWallets as $w):
                            $wUsd = nv_wallet_to_usd((float) $w['amount'], (string) $w['code']);
                            $wPct = $nvCorpTotalUsd > 0 ? round(($wUsd / $nvCorpTotalUsd) * 100, 1) : 0.0;
                        ?>
                            <tr>
                                <td data-label="Currency">
                                    <strong><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div class="nv-cwlt-sub"><?= htmlspecialchars($w['name'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td data-label="Available" class="is-num"><strong><?= htmlspecialchars(nv_fmt_money((float) $w['amount'], (string) $w['code']), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Pending" class="is-num"><?= htmlspecialchars(nv_fmt_money((float) $w['pending'], (string) $w['code']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Reserved" class="is-num"><?= htmlspecialchars(nv_fmt_money((float) $w['reserved'], (string) $w['code']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equiv." class="is-num"><?= htmlspecialchars(nv_fmt_local($wUsd), ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Share" class="is-num">
                                    <span class="nv-cwlt-share">
                                        <span class="nv-cwlt-bar"><i style="width:<?= min(100, $wPct) ?>%"></i></span>
                                        <span><?= number_format($wPct, 1) ?>%</span>
                                    </span>
                                </td>
                                <td data-label="Actions" class="is-num">
                                    <div class="nv-cwlt-row-acts">
                                        <button type="button" class="nv-btn-ghost" data-cwlt-fund-cur="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 11px;font-size:12px">Fund</button>
                                        <button type="button" class="nv-btn-ghost" data-cwlt-ledger-cur="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 11px;font-size:12px">Ledger</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 2: Fund Wallet -->
    <div data-cwlt-panel="fund"<?= $activeTab === 'fund' ? '' : ' hidden' ?>>
        <div class="nv-cwlt-banner" id="nv-cwlt-fund-banner" hidden>
            <span id="nv-cwlt-fund-banner-msg">Wallet funding posted successfully.</span>
            <button type="button" class="nv-btn-ghost" id="nv-cwlt-fund-viewtx" style="height:32px;padding:0 12px;font-size:12px">View in transactions</button>
        </div>

        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Fund corporate wallet</h2>
                        <small class="nv-muted">Add liquidity to any multi-currency wallet using your verified corporate payment methods.</small>
                    </div>
                </div>

                <form id="nv-cwlt-fund-form" novalidate style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div class="nv-field">
                            <label class="nv-label" for="nv-cwlt-f-cur">Destination wallet <span style="color:#DC2626">*</span></label>
                            <select class="nv-select" id="nv-cwlt-f-cur" required>
                                <?php foreach ($nvCorpWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($w['code'] . ' - ' . $w['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="nv-cwlt-sub" id="nv-cwlt-f-curbal">Current balance: <?= htmlspecialchars(nv_fmt_money((float) $firstW['amount'], (string) $firstW['code']), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-cwlt-f-amt">Funding amount <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="number" id="nv-cwlt-f-amt" min="1" step="0.01" value="2500" placeholder="Enter amount" required>
                            <span class="nv-cwlt-err" id="nv-cwlt-err-amt" hidden>Enter an amount greater than 0.</span>
                            <div class="nv-cwlt-presets" id="nv-cwlt-presets"></div>
                        </div>
                    </div>

                    <div class="nv-field">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap">
                            <label class="nv-label" for="nv-cwlt-f-method" style="margin:0">Funding method <span style="color:#DC2626">*</span></label>
                            <button type="button" class="nv-btn-ghost" data-cwlt-go="methods" style="height:26px;padding:0 10px;font-size:11.5px">Manage methods</button>
                        </div>
                        <select class="nv-select" id="nv-cwlt-f-method" required></select>
                        <span class="nv-cwlt-err" id="nv-cwlt-err-method" hidden>Select a payment method.</span>
                    </div>

                    <div class="nv-field">
                        <label class="nv-label" for="nv-cwlt-f-ref">Reference / PO note <span class="nv-muted" style="font-weight:400">(optional)</span></label>
                        <input class="nv-input" type="text" id="nv-cwlt-f-ref" maxlength="80" placeholder="e.g. PO-2026-118 Q4 treasury top-up">
                    </div>

                    <div class="nv-footnote" style="margin-top:2px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span>Fees apply by method type: Bank transfer <strong><?= (float) ($nvCorpWalletFees['rates_pct']['Bank transfer'] ?? 0) ?>%</strong>, Mobile money <strong><?= (float) ($nvCorpWalletFees['rates_pct']['Mobile money'] ?? 0) ?>%</strong>, Corporate card <strong><?= (float) ($nvCorpWalletFees['rates_pct']['Corporate card'] ?? 0) ?>%</strong>. Cross-currency sources convert at indicative mid-market rates.</span>
                    </div>
                </form>
            </section>

            <aside class="nv-rcg-navy" aria-label="Funding summary">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">FUNDING SUMMARY</span>
                    <span class="nv-pill is-good" id="nv-cwlt-sum-speed">Instant credit</span>
                </div>

                <div class="nv-rcg-navy__hero">
                    <small>Net credit to <span id="nv-cwlt-sum-curtag">USD</span> wallet</small>
                    <b id="nv-cwlt-sum-net">$2,500.00</b>
                    <span id="nv-cwlt-sum-local">Display equiv.: <?= htmlspecialchars(nv_fmt_local(2500.0), ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="nv-rcg-navy__dl">
                    <div><span>Requested amount</span><b id="nv-cwlt-sum-amt">$2,500.00</b></div>
                    <div><span>Processing fee</span><b id="nv-cwlt-sum-fee">$0.00 (0%)</b></div>
                    <div><span>Total debit</span><b id="nv-cwlt-sum-debit">$2,500.00</b></div>
                    <div><span>FX rate preview</span><b id="nv-cwlt-sum-fx">1 USD = 1.00 USD</b></div>
                    <div><span>Source method</span><b id="nv-cwlt-sum-method" style="text-align:right;max-width:190px">-</b></div>
                    <div><span>Selected wallet</span><b id="nv-cwlt-sum-wal">USD</b></div>
                    <div><span>Reference / PO</span><b id="nv-cwlt-sum-ref">-</b></div>
                </div>

                <button type="submit" form="nv-cwlt-fund-form" class="nv-pbtn nv-pbtn--add" id="nv-cwlt-fund-submit" style="width:100%;height:42px;justify-content:center">Confirm funding request</button>
                <button type="button" class="nv-btn-ghost" id="nv-cwlt-fund-reset" style="width:100%;margin-top:8px;height:36px">Reset amount</button>
            </aside>
        </div>
    </div>

    <!-- Tab 3: Payment Methods -->
    <div data-cwlt-panel="methods"<?= $activeTab === 'methods' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Corporate payment methods</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Manage bank accounts, commercial cards, and mobile money sources synced with your Fund tab.</p>
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cwlt-add-open" style="height:38px;padding:0 16px;font-size:13px">+ Add payment method</button>
                </div>
            </div>

            <div class="nv-cwlt-methods" id="nv-cwlt-methods-list"></div>

            <div class="nv-empty" id="nv-cwlt-methods-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </span>
                <b>No payment methods saved</b>
                <p>Add a corporate bank account, card, or mobile money wallet to fund balances.</p>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cwlt-add-open-empty" style="margin-top:8px;height:38px;padding:0 16px">+ Add payment method</button>
            </div>
        </section>
    </div>

    <!-- Tab 4: Transactions -->
    <div data-cwlt-panel="transactions"<?= $activeTab === 'transactions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Wallet transactions</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Live corporate credits, debits, and refunds with receipts and CSV export.</p>
                </div>
                <div class="nv-tablehead__right nv-cwlt-toolbar">
                    <label class="nv-tablehead__search" aria-label="Search transactions">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-cwlt-tx-q" placeholder="Search ID, description, ref...">
                    </label>
                    <select class="nv-cwlt-filter" id="nv-cwlt-tx-cur" aria-label="Filter by currency">
                        <option value="">All currencies</option>
                        <?php foreach ($nvCorpWallets as $w): ?>
                            <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="nv-cwlt-filter" id="nv-cwlt-tx-type" aria-label="Filter by type">
                        <option value="">All types</option>
                        <option value="Credit">Credit</option>
                        <option value="Debit">Debit</option>
                        <option value="Refund">Refund</option>
                    </select>
                    <select class="nv-cwlt-filter" id="nv-cwlt-tx-status" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="Completed">Completed</option>
                        <option value="Pending">Pending</option>
                        <option value="Failed">Failed</option>
                    </select>
                    <button type="button" class="nv-btn-ghost" id="nv-cwlt-tx-csv" style="height:38px;padding:0 14px;font-size:12.5px">Export CSV</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cwlt-tx-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Transaction</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Currency</th>
                            <th class="is-num">Native amount</th>
                            <th class="is-num"><?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> equiv.</th>
                            <th>Status</th>
                            <th class="is-num">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cwlt-tx-body"></tbody>
                </table>
            </div>

            <div class="nv-pager" id="nv-cwlt-tx-pager" style="padding:14px 22px 18px;margin-top:0">
                <span class="nv-pager__info" id="nv-cwlt-tx-info">Showing 0 of 0</span>
                <div class="nv-pager__btns" id="nv-cwlt-tx-btns"></div>
            </div>

            <div class="nv-empty" id="nv-cwlt-tx-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No matching transactions</b>
                <p>No ledger entries match your search or filter combination.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cwlt-tx-reset" style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>

    <!-- Tab 5: Statements -->
    <div data-cwlt-panel="statements"<?= $activeTab === 'statements' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Monthly wallet statements</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Download reconciled CSV statements or preview period summaries for finance close.</p>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Statement</th>
                            <th>Period</th>
                            <th class="is-num">Transactions</th>
                            <th class="is-num">Total spend</th>
                            <th>Status</th>
                            <th class="is-num">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cwlt-stmt-body">
                        <?php foreach ($nvCorpStatements as $st):
                            $isReady = strtolower((string) $st['status']) === 'ready';
                        ?>
                            <tr>
                                <td data-label="Statement"><span class="nv-cwlt-mono"><?= htmlspecialchars($st['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Period"><strong><?= htmlspecialchars($st['period'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Transactions" class="is-num"><?= (int) $st['txns'] ?></td>
                                <td data-label="Total spend" class="is-num"><strong><?= htmlspecialchars(nv_fmt_local((float) $st['spend_usd']), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $isReady ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($st['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Actions" class="is-num">
                                    <div class="nv-cwlt-row-acts">
                                        <button type="button" class="nv-btn-ghost" data-cwlt-stmt-preview="<?= htmlspecialchars($st['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Preview</button>
                                        <button type="button" class="nv-pbtn nv-pbtn--add" data-cwlt-stmt-dl="<?= htmlspecialchars($st['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 13px;font-size:12px">Download CSV</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Add Payment Method Modal (#nv-cwlt-add-modal) -->
<div class="nv-modal" id="nv-cwlt-add-modal" hidden>
    <div class="nv-modal__backdrop" data-cwlt-add-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cwlt-add-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cwlt-add-close>&times;</button>
        <span class="nv-modal__cat">Corporate treasury</span>
        <h3 class="nv-modal__title" id="nv-cwlt-add-title" style="margin:6px 0 4px">Add payment method</h3>
        <p class="nv-muted" style="margin:0 0 16px;font-size:13px">New methods are immediately available in the Fund wallet tab.</p>

        <form id="nv-cwlt-add-form" novalidate style="display:flex;flex-direction:column;gap:13px">
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cwlt-m-type">Method type <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cwlt-m-type" required>
                        <option value="Bank transfer">Bank transfer</option>
                        <option value="Corporate card">Corporate card</option>
                        <option value="Mobile money">Mobile money</option>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cwlt-m-cur">Currency <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cwlt-m-cur" required>
                        <?php foreach ($nvCorpWallets as $w): ?>
                            <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($w['code'] . ' - ' . $w['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="nv-field">
                <label class="nv-label" for="nv-cwlt-m-label">Account / card label <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="text" id="nv-cwlt-m-label" placeholder="e.g. Ops Treasury Account" maxlength="60" required>
                <span class="nv-cwlt-err" id="nv-cwlt-err-mlabel" hidden>Enter a clear label for this payment method.</span>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cwlt-m-prov">Provider / Bank <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cwlt-m-prov" placeholder="e.g. GTBank / Mastercard" maxlength="50" required>
                    <span class="nv-cwlt-err" id="nv-cwlt-err-mprov" hidden>Provider or bank name is required.</span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cwlt-m-last4">Last 4 / account no. <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cwlt-m-last4" placeholder="e.g. 4821" maxlength="20" required>
                    <span class="nv-cwlt-err" id="nv-cwlt-err-mlast4" hidden>Enter last 4 digits or account number.</span>
                </div>
            </div>

            <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--nv-ink);cursor:pointer;margin-top:2px">
                <input type="checkbox" id="nv-cwlt-m-def" style="width:16px;height:16px;accent-color:var(--nv-accent)">
                <span>Set as default corporate funding method</span>
            </label>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;flex-wrap:wrap">
                <button type="button" class="nv-btn-ghost" data-cwlt-add-close style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save method</button>
            </div>
        </form>
    </div>
</div>

<!-- Statement Preview Modal (#nv-cwlt-stmt-modal) -->
<div class="nv-modal" id="nv-cwlt-stmt-modal" hidden>
    <div class="nv-modal__backdrop" data-cwlt-stmt-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cwlt-sp-title" style="max-width:560px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cwlt-stmt-close>&times;</button>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
            <span class="nv-modal__cat" id="nv-cwlt-sp-id">CST-0000</span>
            <span class="nv-pill" id="nv-cwlt-sp-status">Ready</span>
        </div>
        <h3 class="nv-modal__title" id="nv-cwlt-sp-title" style="margin:4px 0 2px">Statement preview</h3>
        <p class="nv-muted" style="margin:0;font-size:12.5px"><?= htmlspecialchars($corpName, ENT_QUOTES, 'UTF-8') ?> multi-currency corporate ledger</p>

        <div class="nv-cwlt-stmt-sum">
            <div class="nv-cwlt-kv"><small>Period</small><strong id="nv-cwlt-sp-period">-</strong></div>
            <div class="nv-cwlt-kv"><small>Transactions</small><strong id="nv-cwlt-sp-txns">0</strong></div>
            <div class="nv-cwlt-kv"><small>Total spend</small><strong id="nv-cwlt-sp-spend">$0.00</strong></div>
        </div>

        <div style="max-height:240px;overflow:auto;border:1px solid var(--nv-line);border-radius:12px;margin-bottom:16px">
            <table class="nv-table" style="font-size:12.5px">
                <thead><tr><th>Ref</th><th>Description</th><th class="is-num">Amount</th></tr></thead>
                <tbody id="nv-cwlt-sp-rows"></tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap">
            <button type="button" class="nv-btn-ghost" data-cwlt-stmt-close style="height:38px;padding:0 14px">Close</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cwlt-sp-dl" style="height:38px;padding:0 18px">Download CSV</button>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate  = <?= json_encode($curRate) ?>;
    const curSym   = <?= json_encode($curSym) ?>;
    const curDec   = <?= json_encode($curDec) ?>;
    const curCode  = <?= json_encode($curCode) ?>;
    const corpName = <?= json_encode($corpName) ?>;

    let wallets      = <?= json_encode($nvCorpWallets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.map((w) => ({
        ...w,
        amount: Number(w.amount || 0),
        pending: Number(w.pending || 0),
        reserved: Number(w.reserved || 0),
        rate: Number(w.rate || 1),
        decimals: Number(w.decimals ?? 2),
    }));
    let methods      = <?= json_encode($methodsSeed, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let transactions = <?= json_encode($nvCorpTransactions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.map((t) => ({
        ...t,
        amount: Number(t.amount || 0),
        usd: Number(t.usd || 0),
        category: t.type === 'Funding' ? 'Credit' : (t.type === 'Refund' ? 'Refund' : 'Debit'),
    }));
    const statements = <?= json_encode($nvCorpStatements, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const walletFees = <?= json_encode($nvCorpWalletFees, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    let currentTab   = <?= json_encode($activeTab) ?>;
    let activeWalCur = wallets[0]?.code || 'USD';
    let lastFundedCur = 'USD';
    let txPage       = 1;
    const TX_PAGE_SIZE = 4;
    let activeStmtId = null;

    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const getWal = (code) => wallets.find((w) => w.code === String(code || '').toUpperCase()) || wallets[0];
    const fmtNative = (amount, code, spaceAfter = false) => {
        const w = getWal(code);
        const sym = String(w?.symbol || '$');
        const dec = Number(w?.decimals ?? 2);
        const abs = Math.abs(Number(amount || 0));
        const sep = spaceAfter && !sym.endsWith(' ') ? ' ' : '';
        return sym + sep + abs.toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const toUsd = (amount, code) => {
        const w = getWal(code);
        const r = Number(w?.rate || 1) || 1;
        return Number(amount || 0) / r;
    };
    const totalUsd = () => wallets.reduce((acc, w) => acc + (w.amount / (w.rate || 1)), 0);
    const nowStamp = () => {
        const d = new Date();
        return d.toLocaleString(undefined, { month: 'short' }) + ' ' + d.getDate() + ', ' + d.toLocaleString(undefined, { hour: 'numeric', minute: '2-digit' });
    };
    const csvCell = (v) => {
        const s = String(v ?? '');
        return /[",\n\r]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
    };
    const downloadCsv = (filename, rows) => {
        const csv = rows.map((r) => r.map(csvCell).join(',')).join('\r\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    };

    // Sliding Tabs + URL sync
    const tabs = Array.from(document.querySelectorAll('[data-cwlt-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-cwlt-panel]'));
    const line = document.querySelector('#nv-cwlt-page .nv-tabs__line');
    const validTabs = ['balances', 'fund', 'methods', 'transactions', 'statements'];

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(key, pushUrl = true) {
        if (!validTabs.includes(key)) key = 'balances';
        currentTab = key;
        tabs.forEach((t) => {
            const on = t.dataset.cwltTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.cwltPanel !== key; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'wallet');
            url.searchParams.set('tab', key);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.cwltTab)));
    document.querySelectorAll('[data-cwlt-go]').forEach((b) => b.addEventListener('click', () => setTab(b.dataset.cwltGo)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-cwlt-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    // Hero wallet-balance sync
    function syncActiveWalletCard(code) {
        const w = getWal(code);
        activeWalCur = w.code;
        const tot = totalUsd();
        const wUsd = toUsd(w.amount, w.code);
        const share = tot > 0 ? (wUsd / tot) * 100 : 0;

        document.getElementById('nv-cwlt-act-tag').textContent = `${w.code} CORPORATE WALLET`;
        document.getElementById('nv-cwlt-act-name').textContent = w.name;
        document.getElementById('nv-cwlt-act-avail').textContent = fmtNative(w.amount, w.code);
        document.getElementById('nv-cwlt-act-equiv').textContent = `Approx. ${fmtLocal(wUsd)} (${curCode} equivalent)`;
        document.getElementById('nv-cwlt-act-pend').textContent = fmtNative(w.pending, w.code);
        document.getElementById('nv-cwlt-act-resv').textContent = fmtNative(w.reserved, w.code);
        document.getElementById('nv-cwlt-act-share').textContent = `${share.toFixed(1)}%`;
        document.getElementById('nv-cwlt-total-local').textContent = fmtLocal(tot);
        document.getElementById('nv-cwlt-act-rate').textContent = `1 USD = ${w.rate.toLocaleString(undefined, { minimumFractionDigits: w.rate >= 100 ? 0 : 2, maximumFractionDigits: w.rate >= 100 ? 0 : 2 })} ${w.code}`;
    }

    function syncHeroWidgetDom() {
        const wbRoot = document.querySelector('#nv-cwlt-page [data-wb]');
        if (!wbRoot) return;
        wallets.forEach((w) => {
            const btn = wbRoot.querySelector(`[data-wb-row][data-code="${w.code}"]`);
            if (!btn) return;
            const headerFmt = fmtNative(w.amount, w.code, true);
            const shortFmt = fmtNative(w.amount, w.code, false);
            const subFmt = `Pending ${fmtNative(w.pending, w.code)} · Reserved ${fmtNative(w.reserved, w.code)}`;
            btn.dataset.rawAvail = String(w.amount);
            btn.dataset.amt = headerFmt;
            btn.dataset.sub = subFmt;
            const span = btn.querySelector('.wb-pill__copy span');
            if (span) span.textContent = shortFmt;
            if (btn.classList.contains('is-active')) {
                const hAmt = wbRoot.querySelector('[data-wb-amt]');
                const hSub = wbRoot.querySelector('[data-wb-sub]');
                if (hAmt) hAmt.textContent = headerFmt;
                if (hSub) hSub.textContent = subFmt;
            }
        });
    }

    function renderPortfolioTable() {
        const tot = totalUsd();
        document.getElementById('nv-cwlt-port-pill').textContent = `Total: ${fmtLocal(tot)}`;
        document.getElementById('nv-cwlt-port-body').innerHTML = wallets.map((w) => {
            const wUsd = toUsd(w.amount, w.code);
            const pct = tot > 0 ? (wUsd / tot) * 100 : 0;
            return `<tr>
                <td data-label="Currency"><strong>${esc(w.code)}</strong><div class="nv-cwlt-sub">${esc(w.name)}</div></td>
                <td data-label="Available" class="is-num"><strong>${esc(fmtNative(w.amount, w.code))}</strong></td>
                <td data-label="Pending" class="is-num">${esc(fmtNative(w.pending, w.code))}</td>
                <td data-label="Reserved" class="is-num">${esc(fmtNative(w.reserved, w.code))}</td>
                <td data-label="${esc(curCode)} equiv." class="is-num">${esc(fmtLocal(wUsd))}</td>
                <td data-label="Share" class="is-num"><span class="nv-cwlt-share"><span class="nv-cwlt-bar"><i style="width:${Math.min(100, pct).toFixed(1)}%"></i></span><span>${pct.toFixed(1)}%</span></span></td>
                <td data-label="Actions" class="is-num">
                    <div class="nv-cwlt-row-acts">
                        <button type="button" class="nv-btn-ghost" data-cwlt-fund-cur="${esc(w.code)}" style="height:30px;padding:0 11px;font-size:12px">Fund</button>
                        <button type="button" class="nv-btn-ghost" data-cwlt-ledger-cur="${esc(w.code)}" style="height:30px;padding:0 11px;font-size:12px">Ledger</button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    document.addEventListener('wb:select', (e) => {
        const code = String((e.detail && e.detail.code) || '').toUpperCase();
        if (code) syncActiveWalletCard(code);
    });

    const addWalTrigger = document.querySelector('#nv-cwlt-page [data-wb-add-trigger]');
    if (addWalTrigger) {
        addWalTrigger.addEventListener('click', () => {
            setTab('fund');
            toast('All 6 supported corporate currencies are active. Select a wallet to fund.', 'info');
        });
    }

    function jumpToFund(code) {
        const sel = document.getElementById('nv-cwlt-f-cur');
        if (sel && code) sel.value = code;
        renderPresetChips();
        syncFundSummary();
        setTab('fund');
    }

    function jumpToLedger(code) {
        document.getElementById('nv-cwlt-tx-cur').value = code || '';
        document.getElementById('nv-cwlt-tx-q').value = '';
        document.getElementById('nv-cwlt-tx-type').value = '';
        document.getElementById('nv-cwlt-tx-status').value = '';
        txPage = 1;
        renderTransactions();
        setTab('transactions');
    }

    document.getElementById('nv-cwlt-btn-fund-active').addEventListener('click', () => jumpToFund(activeWalCur));
    document.getElementById('nv-cwlt-btn-ledger-active').addEventListener('click', () => jumpToLedger(activeWalCur));

    // Fund Tab Logic
    const fCur    = document.getElementById('nv-cwlt-f-cur');
    const fAmt    = document.getElementById('nv-cwlt-f-amt');
    const fMethod = document.getElementById('nv-cwlt-f-method');
    const fRef    = document.getElementById('nv-cwlt-f-ref');

    function feePctForMethod(m) {
        if (!m) return 0;
        const rates = (walletFees && walletFees.rates_pct) || {};
        return Number(rates[m.type] ?? 0);
    }

    function syncFundMethodDropdown(preferId) {
        const prev = preferId || fMethod.value;
        fMethod.innerHTML = '';
        if (!methods.length) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No payment methods available';
            fMethod.appendChild(opt);
            return;
        }
        methods.forEach((m) => {
            const fee = feePctForMethod(m);
            const opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = `${m.label} (${m.cur} · ${m.type} · ${fee}% fee)${m.default ? ' [Default]' : ''}`;
            fMethod.appendChild(opt);
        });
        if (prev && methods.some((m) => m.id === prev)) {
            fMethod.value = prev;
        } else {
            const def = methods.find((m) => m.default) || methods[0];
            if (def) fMethod.value = def.id;
        }
        syncFundSummary();
    }

    function renderPresetChips() {
        const w = getWal(fCur.value);
        const presets = (walletFees && walletFees.presets) || {};
        const threshold = Number(presets.high_rate_threshold ?? 100);
        const vals = w.rate >= threshold
            ? (Array.isArray(presets.high_rate) ? presets.high_rate : [])
            : (Array.isArray(presets.low_rate) ? presets.low_rate : []);
        document.getElementById('nv-cwlt-presets').innerHTML = vals.map((v) =>
            `<button type="button" class="nv-cwlt-chip" data-cwlt-preset="${v}">${esc(fmtNative(v, w.code))}</button>`
        ).join('');
    }

    function syncFundSummary() {
        const w = getWal(fCur.value);
        const m = methods.find((x) => x.id === fMethod.value) || null;
        const rawAmt = Number(fAmt.value);
        const amt = Number.isFinite(rawAmt) && rawAmt > 0 ? rawAmt : 0;
        const feePct = feePctForMethod(m);
        const feeAmt = amt * (feePct / 100);
        const totalDebit = amt + feeAmt;
        const netCredit = amt;
        const amtUsd = toUsd(netCredit, w.code);

        document.getElementById('nv-cwlt-f-curbal').textContent = `Current balance: ${fmtNative(w.amount, w.code)} (${fmtLocal(toUsd(w.amount, w.code))})`;
        document.getElementById('nv-cwlt-sum-curtag').textContent = w.code;
        document.getElementById('nv-cwlt-sum-net').textContent = fmtNative(netCredit, w.code);
        document.getElementById('nv-cwlt-sum-local').textContent = `Display equiv.: ${fmtLocal(amtUsd)}`;
        document.getElementById('nv-cwlt-sum-amt').textContent = fmtNative(amt, w.code);
        document.getElementById('nv-cwlt-sum-fee').textContent = `${fmtNative(feeAmt, w.code)} (${feePct}%)`;
        document.getElementById('nv-cwlt-sum-debit').textContent = fmtNative(totalDebit, w.code);

        if (m && m.cur !== w.code) {
            const mw = getWal(m.cur);
            const pair = mw.rate / (w.rate || 1);
            document.getElementById('nv-cwlt-sum-fx').textContent = `1 ${w.code} = ${pair.toFixed(pair >= 10 ? 2 : 4)} ${m.cur}`;
        } else {
            document.getElementById('nv-cwlt-sum-fx').textContent = `1 ${w.code} = 1.00 ${w.code}`;
        }

        document.getElementById('nv-cwlt-sum-method').textContent = m ? m.label : 'None selected';
        document.getElementById('nv-cwlt-sum-wal').textContent = `${w.code} (${w.name})`;
        document.getElementById('nv-cwlt-sum-ref').textContent = fRef.value.trim() || '-';
        const speedEl = document.getElementById('nv-cwlt-sum-speed');
        if (m && m.type === 'Bank transfer') {
            speedEl.textContent = '0% fee';
            speedEl.className = 'nv-pill is-good';
        } else {
            speedEl.textContent = 'Instant credit';
            speedEl.className = 'nv-pill is-info';
        }
    }

    [fCur, fAmt, fMethod, fRef].forEach((el) => {
        el.addEventListener('input', syncFundSummary);
        el.addEventListener('change', syncFundSummary);
    });
    fCur.addEventListener('change', () => { renderPresetChips(); syncFundSummary(); });
    fAmt.addEventListener('input', () => {
        fAmt.classList.remove('nv-cwlt-invalid');
        document.getElementById('nv-cwlt-err-amt').hidden = true;
    });
    fMethod.addEventListener('change', () => {
        fMethod.classList.remove('nv-cwlt-invalid');
        document.getElementById('nv-cwlt-err-method').hidden = true;
    });

    document.getElementById('nv-cwlt-fund-reset').addEventListener('click', () => {
        const w = getWal(fCur.value);
        const presets = (walletFees && walletFees.presets) || {};
        const threshold = Number(presets.high_rate_threshold ?? 100);
        const list = w.rate >= threshold ? (presets.high_rate || []) : (presets.low_rate || []);
        const fallback = w.rate >= threshold ? 500000 : 2500;
        const pick = w.rate >= threshold ? list[1] : list[2];
        fAmt.value = String(pick ?? fallback);
        fRef.value = '';
        fAmt.classList.remove('nv-cwlt-invalid');
        document.getElementById('nv-cwlt-err-amt').hidden = true;
        syncFundSummary();
    });

    document.getElementById('nv-cwlt-fund-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const w = getWal(fCur.value);
        const m = methods.find((x) => x.id === fMethod.value) || null;
        const amt = Number(fAmt.value);
        let ok = true;

        if (!Number.isFinite(amt) || amt <= 0) {
            fAmt.classList.add('nv-cwlt-invalid');
            document.getElementById('nv-cwlt-err-amt').hidden = false;
            ok = false;
        }
        if (!m) {
            fMethod.classList.add('nv-cwlt-invalid');
            document.getElementById('nv-cwlt-err-method').hidden = false;
            ok = false;
        }
        if (!ok) {
            toast('Please fix the highlighted fields before continuing.', 'bad');
            return;
        }

        const feePct = feePctForMethod(m);
        const feeAmt = amt * (feePct / 100);
        const usdEq = Math.round(toUsd(amt, w.code) * 100) / 100;
        const dec = Number(w.decimals ?? 2);
        w.amount = Number((w.amount + amt).toFixed(dec));

        const maxNum = transactions.reduce((mx, t) => {
            const match = /^CTX-(\d+)$/.exec(t.id);
            return match ? Math.max(mx, parseInt(match[1], 10)) : mx;
        }, 908);
        const newId = `CTX-${maxNum + 1}`;
        const poNote = fRef.value.trim();
        const desc = poNote ? `Wallet funding via ${m.provider} (${poNote})` : `Wallet funding via ${m.label}`;

        transactions.unshift({
            id: newId,
            date: nowStamp(),
            desc: desc,
            type: 'Funding',
            category: 'Credit',
            cur: w.code,
            amount: amt,
            usd: usdEq,
            status: 'Completed',
            ref: `TXN-C${maxNum + 1}`,
            method: m.label,
            fee_usd: Math.round(toUsd(feeAmt, w.code) * 100) / 100,
        });

        window.nvCorpApi?.dispatch('wallet.fund', {
            id: newId,
            ref: `TXN-C${maxNum + 1}`,
            currency: w.code,
            amount: amt,
            usd_equiv: usdEq,
            fee_pct: feePct,
            fee_amount: feeAmt,
            method_id: m.id,
            method_type: m.type,
            po_reference: poNote,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });

        lastFundedCur = w.code;
        syncHeroWidgetDom();
        syncActiveWalletCard(activeWalCur);
        renderPortfolioTable();
        syncFundSummary();
        txPage = 1;
        renderTransactions();
        document.getElementById('nv-cwlt-tcnt').textContent = String(transactions.length);

        const banner = document.getElementById('nv-cwlt-fund-banner');
        document.getElementById('nv-cwlt-fund-banner-msg').textContent = `${fmtNative(amt, w.code)} credited to your ${w.code} wallet (${newId}). Fee: ${fmtNative(feeAmt, w.code)}.`;
        banner.hidden = false;
        fRef.value = '';
        toast(`${fmtNative(amt, w.code)} added to ${w.code} wallet (${newId}).`, 'good');
    });

    document.getElementById('nv-cwlt-fund-viewtx').addEventListener('click', () => jumpToLedger(lastFundedCur));

    // Methods Tab Logic
    function methodIconSvg(type) {
        if (type === 'Corporate card') {
            return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>';
        }
        if (type === 'Mobile money') {
            return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>';
        }
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M4 10v11"/><path d="M20 10v11"/><path d="M8 14v3"/><path d="M12 14v3"/><path d="M16 14v3"/></svg>';
    }

    function renderMethods() {
        document.getElementById('nv-cwlt-mcnt').textContent = String(methods.length);
        const list = document.getElementById('nv-cwlt-methods-list');
        const empty = document.getElementById('nv-cwlt-methods-empty');
        if (!methods.length) {
            list.innerHTML = '';
            list.hidden = true;
            empty.hidden = false;
            syncFundMethodDropdown();
            return;
        }
        list.hidden = false;
        empty.hidden = true;
        list.innerHTML = methods.map((m) => `
            <article class="nv-cwlt-mcard${m.default ? ' is-default' : ''}">
                <div>
                    <div class="nv-cwlt-mcard__top">
                        <div style="display:flex;align-items:flex-start;gap:12px;min-width:0">
                            <span class="nv-cwlt-mcard__ico" aria-hidden="true">${methodIconSvg(m.type)}</span>
                            <div style="min-width:0">
                                <strong style="display:block;font-size:14px;color:var(--nv-ink);word-break:break-word">${esc(m.label)}</strong>
                                <div class="nv-cwlt-sub">${esc(m.provider)} · ${esc(m.cur)} · ${esc(m.type)}</div>
                            </div>
                        </div>
                        <span class="nv-pill ${m.default ? 'is-info' : 'is-good'}">${m.default ? 'Default' : esc(m.status)}</span>
                    </div>
                </div>
                <div class="nv-cwlt-mcard__acts">
                    ${m.default
                        ? '<span class="nv-cwlt-sub" style="margin:0;font-weight:600;color:#2B5BFF">Primary funding source</span>'
                        : `<button type="button" class="nv-btn-ghost" data-cwlt-mdef="${esc(m.id)}" style="height:31px;padding:0 12px;font-size:12px">Set default</button>`}
                    <button type="button" class="nv-btn-ghost nv-cwlt-danger" data-cwlt-mrem="${esc(m.id)}" style="height:31px;padding:0 12px;font-size:12px;margin-left:auto">Remove</button>
                </div>
            </article>
        `).join('');
        syncFundMethodDropdown();
    }

    const addModal = document.getElementById('nv-cwlt-add-modal');
    function openAddModal() {
        document.getElementById('nv-cwlt-add-form').reset();
        ['nv-cwlt-err-mlabel', 'nv-cwlt-err-mprov', 'nv-cwlt-err-mlast4'].forEach((id) => { document.getElementById(id).hidden = true; });
        ['nv-cwlt-m-label', 'nv-cwlt-m-prov', 'nv-cwlt-m-last4'].forEach((id) => { document.getElementById(id).classList.remove('nv-cwlt-invalid'); });
        addModal.hidden = false;
        setTimeout(() => document.getElementById('nv-cwlt-m-label').focus(), 40);
    }
    function closeAddModal() { addModal.hidden = true; }

    document.getElementById('nv-cwlt-add-open').addEventListener('click', openAddModal);
    document.getElementById('nv-cwlt-add-open-empty').addEventListener('click', openAddModal);
    document.querySelectorAll('[data-cwlt-add-close]').forEach((el) => el.addEventListener('click', closeAddModal));

    document.getElementById('nv-cwlt-add-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const typeEl = document.getElementById('nv-cwlt-m-type');
        const curEl  = document.getElementById('nv-cwlt-m-cur');
        const lblEl  = document.getElementById('nv-cwlt-m-label');
        const provEl = document.getElementById('nv-cwlt-m-prov');
        const l4El   = document.getElementById('nv-cwlt-m-last4');
        const defEl  = document.getElementById('nv-cwlt-m-def');

        const lbl  = lblEl.value.trim();
        const prov = provEl.value.trim();
        const raw4 = l4El.value.replace(/\s+/g, '');
        let ok = true;

        if (!lbl) { lblEl.classList.add('nv-cwlt-invalid'); document.getElementById('nv-cwlt-err-mlabel').hidden = false; ok = false; }
        if (!prov) { provEl.classList.add('nv-cwlt-invalid'); document.getElementById('nv-cwlt-err-mprov').hidden = false; ok = false; }
        if (raw4.length < 3) { l4El.classList.add('nv-cwlt-invalid'); document.getElementById('nv-cwlt-err-mlast4').hidden = false; ok = false; }
        if (!ok) return;

        const tail = raw4.slice(-4);
        const makeDef = defEl.checked || methods.length === 0;
        if (makeDef) methods.forEach((m) => { m.default = false; });

        const maxM = methods.reduce((mx, m) => {
            const match = /^CPM-(\d+)$/.exec(m.id);
            return match ? Math.max(mx, parseInt(match[1], 10)) : mx;
        }, 3);
        const newMethod = {
            id: `CPM-${String(maxM + 1).padStart(2, '0')}`,
            label: lbl.includes(tail) ? lbl : `${lbl} ··${tail}`,
            provider: prov,
            cur: curEl.value,
            type: typeEl.value,
            default: makeDef,
            status: 'Active',
        };
        methods.unshift(newMethod);
        window.nvCorpApi?.dispatch('wallet.add_method', { ...newMethod, last4: tail }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        renderMethods();
        syncFundMethodDropdown(newMethod.id);
        closeAddModal();
        toast(`${newMethod.label} saved and synced with Fund wallet.`, 'good');
    });

    ['nv-cwlt-m-label', 'nv-cwlt-m-prov', 'nv-cwlt-m-last4'].forEach((id) => {
        const el = document.getElementById(id);
        const errId = id.replace('nv-cwlt-m-', 'nv-cwlt-err-m');
        el.addEventListener('input', () => {
            el.classList.remove('nv-cwlt-invalid');
            const err = document.getElementById(errId);
            if (err) err.hidden = true;
        });
    });

    // Transactions Tab Logic
    function getFilteredTx() {
        const q = document.getElementById('nv-cwlt-tx-q').value.trim().toLowerCase();
        const cur = document.getElementById('nv-cwlt-tx-cur').value;
        const typ = document.getElementById('nv-cwlt-tx-type').value;
        const st  = document.getElementById('nv-cwlt-tx-status').value;
        return transactions.filter((t) => {
            if (cur && t.cur !== cur) return false;
            if (typ && t.category !== typ) return false;
            if (st && t.status !== st) return false;
            if (q && !`${t.id} ${t.desc} ${t.ref} ${t.cur} ${t.type} ${t.category}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }

    function typeBadgeCls(cat) {
        if (cat === 'Credit') return 'is-good';
        if (cat === 'Refund') return 'is-info';
        return 'is-warn';
    }

    function statusBadgeCls(st) {
        if (st === 'Completed') return 'is-good';
        if (st === 'Failed') return 'is-bad';
        return 'is-warn';
    }

    function renderTransactions() {
        const rows = getFilteredTx();
        const body = document.getElementById('nv-cwlt-tx-body');
        const wrap = document.getElementById('nv-cwlt-tx-wrap');
        const pager = document.getElementById('nv-cwlt-tx-pager');
        const empty = document.getElementById('nv-cwlt-tx-empty');
        document.getElementById('nv-cwlt-tcnt').textContent = String(transactions.length);

        if (!rows.length) {
            body.innerHTML = '';
            wrap.hidden = true;
            pager.hidden = true;
            empty.hidden = false;
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;

        const pages = Math.max(1, Math.ceil(rows.length / TX_PAGE_SIZE));
        if (txPage > pages) txPage = pages;
        const start = (txPage - 1) * TX_PAGE_SIZE;
        const slice = rows.slice(start, start + TX_PAGE_SIZE);

        body.innerHTML = slice.map((t) => {
            const sign = t.amount >= 0 ? '+' : '-';
            const cls = t.amount >= 0 ? 'nv-cwlt-pos' : 'nv-cwlt-neg';
            const totalDisp = fmtLocal(t.usd);
            const feeDisp = fmtLocal(t.fee_usd || 0);
            const methodLbl = t.method || `${t.cur} Corporate Wallet`;
            return `<tr>
                <td data-label="Transaction"><span class="nv-cwlt-mono">${esc(t.id)}</span><div class="nv-cwlt-sub">${esc(t.date)}</div></td>
                <td data-label="Description"><strong>${esc(t.desc)}</strong><div class="nv-cwlt-sub">Ref: ${esc(t.ref)}</div></td>
                <td data-label="Type"><span class="nv-pill ${typeBadgeCls(t.category)}">${esc(t.category)}</span></td>
                <td data-label="Currency"><strong>${esc(t.cur)}</strong></td>
                <td data-label="Native amount" class="is-num"><span class="${cls}">${sign}${esc(fmtNative(t.amount, t.cur))}</span></td>
                <td data-label="${esc(curCode)} equiv." class="is-num"><strong>${esc(totalDisp)}</strong></td>
                <td data-label="Status"><span class="nv-pill ${statusBadgeCls(t.status)}">${esc(t.status)}</span></td>
                <td data-label="Receipt" class="is-num">
                    <button type="button" class="nv-rcp-btn"
                        data-rcp-open="1"
                        data-rcp-inv="${esc(t.id)}"
                        data-rcp-order="${esc(t.ref)}"
                        data-rcp-ref="${esc(t.ref)}"
                        data-rcp-item="${esc(t.desc)}"
                        data-rcp-date="${esc(t.date)}"
                        data-rcp-method="${esc(methodLbl)}"
                        data-rcp-sub="${esc(totalDisp)}"
                        data-rcp-fee="${esc(feeDisp)}"
                        data-rcp-total="${esc(totalDisp)}"
                        data-rcp-billed="${esc(corpName)}">View receipt</button>
                </td>
            </tr>`;
        }).join('');

        pager.hidden = false;
        const end = Math.min(rows.length, start + slice.length);
        document.getElementById('nv-cwlt-tx-info').innerHTML = `Showing <b>${start + 1}-${end}</b> of <b>${rows.length}</b> transactions`;

        const btns = document.getElementById('nv-cwlt-tx-btns');
        let html = `<button type="button" class="nv-pg" data-cwlt-pg="${txPage - 1}"${txPage <= 1 ? ' disabled' : ''}>Prev</button>`;
        for (let i = 1; i <= pages; i++) {
            html += `<button type="button" class="nv-pg${i === txPage ? ' is-active' : ''}" data-cwlt-pg="${i}">${i}</button>`;
        }
        html += `<button type="button" class="nv-pg" data-cwlt-pg="${txPage + 1}"${txPage >= pages ? ' disabled' : ''}>Next</button>`;
        btns.innerHTML = html;
        if (window.nvEnhanceReceiptButtons) window.nvEnhanceReceiptButtons(body);
    }

    ['nv-cwlt-tx-q', 'nv-cwlt-tx-cur', 'nv-cwlt-tx-type', 'nv-cwlt-tx-status'].forEach((id) => {
        const el = document.getElementById(id);
        el.addEventListener('input', () => { txPage = 1; renderTransactions(); });
        el.addEventListener('change', () => { txPage = 1; renderTransactions(); });
    });

    document.getElementById('nv-cwlt-tx-reset').addEventListener('click', () => {
        document.getElementById('nv-cwlt-tx-q').value = '';
        document.getElementById('nv-cwlt-tx-cur').value = '';
        document.getElementById('nv-cwlt-tx-type').value = '';
        document.getElementById('nv-cwlt-tx-status').value = '';
        txPage = 1;
        renderTransactions();
    });

    document.getElementById('nv-cwlt-tx-csv').addEventListener('click', () => {
        const rows = getFilteredTx();
        if (!rows.length) { toast('No transactions to export for the current filters.', 'warn'); return; }
        const data = [['ID', 'Date', 'Description', 'Reference', 'Type', 'Currency', 'Native Amount', 'USD Equivalent', 'Status']];
        rows.forEach((t) => data.push([t.id, t.date, t.desc, t.ref, t.category, t.cur, t.amount.toFixed(getWal(t.cur).decimals), t.usd.toFixed(2), t.status]));
        downloadCsv(`nesvra-corporate-wallet-ledger-${curCode.toLowerCase()}.csv`, data);
        toast(`Exported ${rows.length} transaction rows to CSV.`, 'good');
    });

    // Statements Logic
    const stmtModal = document.getElementById('nv-cwlt-stmt-modal');
    function getStatementRows(st) {
        const mPrefix = st.period.slice(0, 3).toLowerCase();
        const matched = transactions.filter((t) => String(t.date || '').toLowerCase().includes(mPrefix));
        if (matched.length) return matched;
        return [
            { ref: `${st.id}-01`, desc: `${st.period} corporate rewards settlement`, cur: 'USD', usd: Math.round(st.spend_usd * 0.65 * 100) / 100, status: 'Completed' },
            { ref: `${st.id}-02`, desc: `${st.period} bulk airtime & data dispatch`, cur: 'USD', usd: Math.round(st.spend_usd * 0.35 * 100) / 100, status: 'Completed' },
        ];
    }

    function openStatementPreview(id) {
        const st = statements.find((s) => s.id === id);
        if (!st) return;
        activeStmtId = st.id;
        document.getElementById('nv-cwlt-sp-id').textContent = st.id;
        const stPill = document.getElementById('nv-cwlt-sp-status');
        stPill.textContent = st.status;
        stPill.className = 'nv-pill ' + (st.status === 'Ready' ? 'is-good' : 'is-warn');
        document.getElementById('nv-cwlt-sp-title').textContent = `${st.period} statement`;
        document.getElementById('nv-cwlt-sp-period').textContent = st.period;
        document.getElementById('nv-cwlt-sp-txns').textContent = String(st.txns);
        document.getElementById('nv-cwlt-sp-spend').textContent = fmtLocal(st.spend_usd);

        const items = getStatementRows(st);
        document.getElementById('nv-cwlt-sp-rows').innerHTML = items.map((r) => `
            <tr>
                <td><span class="nv-cwlt-mono">${esc(r.ref || r.id)}</span></td>
                <td>${esc(r.desc)}</td>
                <td class="is-num"><strong>${esc(fmtLocal(r.usd))}</strong></td>
            </tr>
        `).join('');
        stmtModal.hidden = false;
    }

    function closeStatementModal() { stmtModal.hidden = true; activeStmtId = null; }
    document.querySelectorAll('[data-cwlt-stmt-close]').forEach((el) => el.addEventListener('click', closeStatementModal));

    function exportStatementCsv(id) {
        const st = statements.find((s) => s.id === id);
        if (!st) return;
        const items = getStatementRows(st);
        const rows = [
            ['Statement ID', st.id],
            ['Organisation', corpName],
            ['Period', st.period],
            ['Status', st.status],
            ['Transaction Count', st.txns],
            ['Total Spend (USD base)', Number(st.spend_usd).toFixed(2)],
            [],
            ['Reference', 'Description', 'Currency', 'USD Equivalent', 'Status'],
        ];
        items.forEach((r) => rows.push([r.ref || r.id, r.desc, r.cur || 'USD', Number(r.usd || 0).toFixed(2), r.status || 'Completed']));
        const slug = st.period.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        downloadCsv(`nesvra-statement-${slug}.csv`, rows);
        window.nvCorpApi?.dispatch('wallet.download_statement', {
            id: st.id,
            period: st.period,
            format: 'csv',
            txns: st.txns,
            spend_usd: Number(st.spend_usd || 0),
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        toast(`Downloaded ${st.period} statement CSV.`, 'good');
    }

    document.getElementById('nv-cwlt-sp-dl').addEventListener('click', () => {
        if (activeStmtId) exportStatementCsv(activeStmtId);
    });

    // Event delegation across page
    document.getElementById('nv-cwlt-page').addEventListener('click', (e) => {
        const fBtn = e.target.closest('[data-cwlt-fund-cur]');
        if (fBtn) { jumpToFund(fBtn.dataset.cwltFundCur); return; }

        const lBtn = e.target.closest('[data-cwlt-ledger-cur]');
        if (lBtn) { jumpToLedger(lBtn.dataset.cwltLedgerCur); return; }

        const pBtn = e.target.closest('[data-cwlt-preset]');
        if (pBtn) {
            fAmt.value = pBtn.dataset.cwltPreset;
            fAmt.classList.remove('nv-cwlt-invalid');
            document.getElementById('nv-cwlt-err-amt').hidden = true;
            syncFundSummary();
            return;
        }

        const defBtn = e.target.closest('[data-cwlt-mdef]');
        if (defBtn) {
            const target = methods.find((m) => m.id === defBtn.dataset.cwltMdef);
            if (!target) return;
            methods.forEach((m) => { m.default = (m.id === target.id); });
            window.nvCorpApi?.dispatch('wallet.set_default_method', { id: target.id, label: target.label }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            renderMethods();
            toast(`${target.label} set as default funding method.`, 'good');
            return;
        }

        const remBtn = e.target.closest('[data-cwlt-mrem]');
        if (remBtn) {
            const id = remBtn.dataset.cwltMrem;
            if (methods.length <= 1) {
                toast('Keep at least one active payment method for corporate funding.', 'warn');
                return;
            }
            const idx = methods.findIndex((m) => m.id === id);
            if (idx < 0) return;
            const removed = methods[idx];
            methods.splice(idx, 1);
            const promotedId = (removed.default && methods.length) ? methods[0].id : null;
            window.nvCorpApi?.dispatch('wallet.remove_method', { id: removed.id, promoted_default_id: promotedId }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            if (removed.default && methods.length) {
                methods[0].default = true;
                renderMethods();
                toast(`Removed ${removed.label}. Promoted ${methods[0].label} to default.`, 'warn');
            } else {
                renderMethods();
                toast(`Removed ${removed.label}.`, 'info');
            }
            return;
        }

        const pgBtn = e.target.closest('[data-cwlt-pg]');
        if (pgBtn && !pgBtn.disabled) {
            txPage = Number(pgBtn.dataset.cwltPg || 1);
            renderTransactions();
            return;
        }

        const prevBtn = e.target.closest('[data-cwlt-stmt-preview]');
        if (prevBtn) { openStatementPreview(prevBtn.dataset.cwltStmtPreview); return; }

        const dlBtn = e.target.closest('[data-cwlt-stmt-dl]');
        if (dlBtn) { exportStatementCsv(dlBtn.dataset.cwltStmtDl); return; }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!addModal.hidden) closeAddModal();
            if (!stmtModal.hidden) closeStatementModal();
        }
    });

    // Initial render
    renderPresetChips();
    renderMethods();
    renderTransactions();
    syncFundSummary();
    const initAct = document.querySelector('#nv-cwlt-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
