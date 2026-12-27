<?php

declare(strict_types=1);
/**
 * Agent Multi-Currency Float Wallet (app/agent/pages/float.php)
 * Consolidates 6 demo pages into tabs:
 * - Balances (shared wallet-balance.php hero mode with Pending & Reserved inside card)
 * - Float ledger (filterable double-entry journal)
 * - Top up float (currency-matched rails + Aurora summary)
 * - Allocations (+ Allocate float modal #nv-aflt-alc-modal)
 * - Reconciliation (daily checks + live Run check button)
 * - Convert (FX) (60s quote countdown + Swap + indicative rates table)
 */
$defaultTab = 'balances';
if ($requestedSlug === 'float/ledger') $defaultTab = 'ledger';
elseif ($requestedSlug === 'float/top-up') $defaultTab = 'topup';
elseif ($requestedSlug === 'float/allocations') $defaultTab = 'allocations';
elseif ($requestedSlug === 'float/reconciliation') $defaultTab = 'reconciliation';
elseif ($requestedSlug === 'fx') $defaultTab = 'fx';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['balances', 'ledger', 'topup', 'allocations', 'reconciliation', 'fx'], true) ? $rawTab : $defaultTab;

$firstW = $nvAgentWallets[0];
foreach ($nvAgentWallets as $__w) {
    if (strtoupper((string) $__w['code']) === strtoupper((string) $nvAgentDefaultWallet)) {
        $firstW = $__w;
        break;
    }
}
$branchFloatTotal = array_sum(array_column($nvAgentBranches, 'float_usd'));
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$fxToDefault = strtoupper((string) $nvAgentDefaultWallet) === 'USD' ? 'EUR' : 'USD';
?>

<style>
.nv-aflt-top { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: var(--nv-gap); align-items: stretch; }
@media (max-width: 960px) { .nv-aflt-top { grid-template-columns: minmax(0, 1fr); } }
.nv-aflt-meta { display: flex; flex-direction: column; gap: 10px; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--nv-line); font-size: 13px; }
.nv-aflt-meta div { display: flex; justify-content: space-between; gap: 12px; }
</style>

<div class="nv-ov" id="nv-aflt-page">
    <nav class="nv-tabs" role="tablist" aria-label="Float wallet sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'balances' ? ' is-active' : '' ?>" data-aflt-tab="balances" role="tab">Balances <span class="nv-tabs__badge"><?= count($nvAgentWallets) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'ledger' ? ' is-active' : '' ?>" data-aflt-tab="ledger" role="tab">Ledger</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'topup' ? ' is-active' : '' ?>" data-aflt-tab="topup" role="tab">Top up float</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'allocations' ? ' is-active' : '' ?>" data-aflt-tab="allocations" role="tab">Allocations</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'reconciliation' ? ' is-active' : '' ?>" data-aflt-tab="reconciliation" role="tab">Reconciliation</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'fx' ? ' is-active' : '' ?>" data-aflt-tab="fx" role="tab">Convert (FX)</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Balances -->
    <div data-aflt-panel="balances"<?= $activeTab === 'balances' ? '' : ' hidden' ?>>
        <div class="nv-aflt-top">
            <div>
                <?php
                $wbWallets = $nvAgentWallets;
                $wbMode = 'hero';
                $wbFill = true;
                $wbDefaultCur = $nvAgentDefaultWallet;
                $wbLinks = [
                    'deposit'  => 'index.php?page=float&tab=topup',
                    'fund'     => 'index.php?page=float&tab=fx',
                    'activity' => 'index.php?page=float&tab=ledger',
                ];
                $wbLabels = [
                    'deposit'        => 'Top up float',
                    'fund'           => 'Convert (FX)',
                    'activity'       => 'Float ledger',
                    'activity_short' => 'Ledger',
                ];
                require dirname(__DIR__, 2) . '/dashboard/partials/wallet-balance.php';
                ?>
            </div>

            <section class="nv-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:18px">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                        <span id="nv-aflt-curtag" style="display:inline-flex;padding:4px 10px;border-radius:999px;background:rgba(43,91,255,0.1);color:#2B5BFF;font-size:11px;font-weight:700;letter-spacing:.05em"><?= htmlspecialchars($firstW['code'], ENT_QUOTES, 'UTF-8') ?> FLOAT</span>
                        <span class="nv-pill is-good">Active</span>
                    </div>
                    <h2 id="nv-aflt-curname" style="margin:12px 0 4px;font-size:22px;font-weight:700;color:var(--nv-ink)"><?= htmlspecialchars($firstW['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="nv-muted" style="margin:0;font-size:13px">Consolidated float: <strong><?= nv_fmt_local($nvAgentTotalUsd) ?> <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> equiv.</strong></p>

                    <div class="nv-aflt-meta">
                        <div><span class="nv-muted">Allocated to branches</span><strong><?= nv_fmt_local((float) $branchFloatTotal) ?></strong></div>
                        <div><span class="nv-muted">Low-float alert threshold</span><strong><?= nv_fmt_local((float) $nvAgentProfile['low_float_threshold']) ?></strong></div>
                        <div><span class="nv-muted">Daily selling limit</span><strong><?= nv_fmt_local((float) $nvAgentProfile['daily_limit_usd']) ?></strong></div>
                    </div>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-aflt-go="topup" style="height:38px;padding:0 16px">+ Top up float</button>
                    <button type="button" class="nv-btn-ghost" data-aflt-go="allocations" style="height:38px;padding:0 14px">Allocate</button>
                    <button type="button" class="nv-btn-ghost" data-aflt-go="fx" style="height:38px;padding:0 14px">Convert (FX)</button>
                </div>
            </section>
        </div>

        <div class="nv-footnote" style="margin-top:var(--nv-gap)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Low-float alerts trigger automatically when any branch or selling wallet drops below <strong><?= nv_fmt_local((float) $nvAgentProfile['low_float_threshold']) ?></strong>. Adjust thresholds under <a href="index.php?page=profile&amp;tab=settings">Profile &amp; settings</a>.</span>
        </div>
    </div>

    <!-- Tab 2: Ledger -->
    <div data-aflt-panel="ledger"<?= $activeTab === 'ledger' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <h2 class="nv-card__title" style="margin:0">Double-entry float ledger</h2>
                <select id="nv-aflt-lf" class="nv-mkt-sort" style="height:38px">
                    <option value="all">All entry types</option>
                    <option value="Top-up">Top-up</option>
                    <option value="Sale debit">Sale debit</option>
                    <option value="Allocation out">Allocation out</option>
                    <option value="Commission credit">Commission credit</option>
                    <option value="Reversal">Reversal</option>
                </select>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Entry</th><th>Reference</th><th>Currency</th><th class="is-num">Debit</th><th class="is-num">Credit</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentFloatLedger as $le): ?>
                            <tr data-aflt-lrow data-entry="<?= htmlspecialchars($le['entry'], ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Entry"><strong><?= htmlspecialchars($le['entry'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($le['id'] . ' · ' . $le['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Reference"><code><?= htmlspecialchars($le['ref'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Currency"><strong><?= htmlspecialchars($le['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Debit" class="is-num"><?= $le['debit'] > 0 ? nv_fmt_money((float) $le['debit'], $le['cur']) : '-' ?></td>
                                <td data-label="Credit" class="is-num" style="color:#0A8F5E"><strong><?= $le['credit'] > 0 ? '+' . nv_fmt_money((float) $le['credit'], $le['cur']) : '-' ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $le['status'] === 'Posted' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($le['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 3: Top up float -->
    <div data-aflt-panel="topup"<?= $activeTab === 'topup' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Top up selling float</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Fund any currency float wallet using instant bank transfer, card, or mobile money rails.</p>
                <form id="nv-aflt-tform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label">Destination wallet</label>
                            <select id="nv-aflt-tcur" class="nv-input">
                                <?php foreach ($nvAgentWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>"<?= strtoupper((string) $w['code']) === strtoupper((string) $nvAgentDefaultWallet) ? ' selected' : '' ?>><?= htmlspecialchars($w['code'] . ' - ' . $w['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label">Payment method</label>
                            <select id="nv-aflt-trail" class="nv-input">
                                <option value="Bank transfer">Bank transfer (0% fee)</option>
                                <option value="Debit / Corporate card">Debit / Corporate card (1.5% fee)</option>
                                <option value="Mobile money">Mobile money (0.5% fee)</option>
                            </select>
                        </div>
                    </div>
                    <div class="nv-fgrid-2">
                        <div><label class="nv-field__label">Amount</label><input type="number" id="nv-aflt-tamt" class="nv-input" min="10" value="500" required></div>
                        <div><label class="nv-field__label">Your reference (optional)</label><input type="text" id="nv-aflt-tref" class="nv-input" placeholder="Ikeja Main refill"></div>
                    </div>
                </form>
            </section>
            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top"><span class="nv-rcg-navy__tag">TOP-UP SUMMARY</span><span class="nv-pill is-good">Instant credit</span></div>
                <div class="nv-rcg-navy__hero"><small>Amount to credit</small><b id="nv-aflt-tpamt"><?= nv_fmt_money(500.0, (string) $firstW['code']) ?></b></div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Wallet</span><b id="nv-aflt-tpcur"><?= htmlspecialchars((string) $firstW['code'], ENT_QUOTES, 'UTF-8') ?></b></div>
                    <div><span>Rail</span><b id="nv-aflt-tprail">Bank transfer</b></div>
                    <div><span>Estimated fee</span><b id="nv-aflt-tpfee"><?= nv_fmt_money(0.0, (string) $firstW['code']) ?></b></div>
                </div>
                <button type="submit" form="nv-aflt-tform" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Continue to payment</button>
            </section>
        </div>
    </div>

    <!-- Tab 4: Allocations -->
    <div data-aflt-panel="allocations"<?= $activeTab === 'allocations' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Float allocations</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Track float moved to branches and sub-agents.</p></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-aflt-alcopen" style="height:38px;padding:0 16px">+ Allocate float</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Allocation</th><th>Recipient</th><th>Note</th><th class="is-num">Amount</th><th>Status</th></tr></thead>
                    <tbody id="nv-aflt-abody">
                        <?php foreach ($nvAgentAllocations as $al): ?>
                            <tr>
                                <td data-label="Allocation"><strong><?= htmlspecialchars($al['id'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($al['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Recipient"><strong><?= htmlspecialchars($al['to'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Note"><span class="nv-muted"><?= htmlspecialchars($al['note'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Amount" class="is-num"><strong><?= nv_fmt_local((float) $al['usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $al['status'] === 'Completed' ? 'is-good' : ($al['status'] === 'Awaiting approval' ? 'is-warn' : 'is-bad') ?>"><?= htmlspecialchars($al['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 5: Reconciliation -->
    <div data-aflt-panel="reconciliation"<?= $activeTab === 'reconciliation' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Daily float reconciliation</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Compare opening float, top-ups, sales debits, and closing balance.</p></div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" id="nv-aflt-recexport" style="height:38px;padding:0 14px">Export CSV</button>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-aflt-runrec" style="height:38px;padding:0 16px">Run check</button>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Date</th><th class="is-num">Opening</th><th class="is-num">Top-ups</th><th class="is-num">Sales</th><th class="is-num">Closing</th><th class="is-num">Variance</th><th>Status</th></tr></thead>
                    <tbody id="nv-aflt-rbody">
                        <?php foreach ($nvAgentReconciliation as $rc): ?>
                            <tr>
                                <td data-label="Date"><strong><?= htmlspecialchars($rc['date'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($rc['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Opening" class="is-num"><?= nv_fmt_local((float) $rc['opening_usd']) ?></td>
                                <td data-label="Top-ups" class="is-num"><?= nv_fmt_local((float) $rc['topups_usd']) ?></td>
                                <td data-label="Sales" class="is-num"><?= nv_fmt_local((float) $rc['sales_usd']) ?></td>
                                <td data-label="Closing" class="is-num"><strong><?= nv_fmt_local((float) $rc['closing_usd']) ?></strong></td>
                                <td data-label="Variance" class="is-num" style="color:<?= $rc['variance_usd'] == 0 ? '#0A8F5E' : '#DC2626' ?>"><strong><?= nv_fmt_local((float) $rc['variance_usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $rc['status'] === 'Matched' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($rc['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 6: FX Converter -->
    <div data-aflt-panel="fx"<?= $activeTab === 'fx' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px">
                    <div><h2 class="nv-card__title" style="margin:0">Convert float currencies</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">60-second locked quote (0.45% spread).</p></div>
                    <span id="nv-aflt-fxtimer" class="nv-pill is-info">Quote valid: 60s</span>
                </div>
                <form id="nv-aflt-fxform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-fx">
                        <div>
                            <label class="nv-field__label">From wallet</label>
                            <select id="nv-aflt-fxfrom" class="nv-input">
                                <?php foreach ($nvAgentWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-rate="<?= (float) $w['rate'] ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>"<?= strtoupper((string) $w['code']) === strtoupper((string) $nvAgentDefaultWallet) ? ' selected' : '' ?>><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="button" id="nv-aflt-fxswap" class="nv-btn-ghost" aria-label="Swap" style="height:44px;width:44px;padding:0;border-radius:12px">&#8644;</button>
                        <div>
                            <label class="nv-field__label">To wallet</label>
                            <select id="nv-aflt-fxto" class="nv-input">
                                <?php foreach ($nvAgentWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-rate="<?= (float) $w['rate'] ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>"<?= strtoupper((string) $w['code']) === $fxToDefault ? ' selected' : '' ?>><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="nv-field__label">Amount</label>
                        <input type="number" id="nv-aflt-fxamt" class="nv-input" min="1" step="0.01" value="152000">
                        <small id="nv-aflt-fxbal" class="nv-muted" style="display:block;margin-top:5px;font-size:12px"></small>
                        <small id="nv-aflt-fxwarn" hidden style="display:block;margin-top:4px;color:#DC2626;font-size:12px;font-weight:600"></small>
                    </div>
                </form>
            </section>
            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top"><span class="nv-rcg-navy__tag">LOCKED FX QUOTE</span><span class="nv-pill is-good">0.45% spread</span></div>
                <div class="nv-rcg-navy__hero"><small>Estimated receive</small><b id="nv-aflt-fxout"><?= nv_fmt_local(0.0) ?></b></div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Indicative rate</span><b id="nv-aflt-fxrate">1 USD = 1,520 NGN</b></div>
                    <div><span>Spread</span><b>0.45% included</b></div>
                </div>
                <button type="submit" form="nv-aflt-fxform" id="nv-aflt-fxbtn" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Convert float</button>
            </section>
        </div>

        <section class="nv-card nv-card--flush" style="margin-top:var(--nv-gap)">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Indicative FX rates (per 1 USD)</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Currency</th><th class="is-num">Mid rate</th><th class="is-num">Spread</th><th class="is-num">Current float</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentWallets as $w): ?>
                            <tr>
                                <td data-label="Currency"><strong><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></strong> <span class="nv-muted">· <?= htmlspecialchars($w['name'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Mid rate" class="is-num"><?= number_format((float) $w['rate'], (float) $w['rate'] >= 100 ? 2 : 4) ?></td>
                                <td data-label="Spread" class="is-num">0.45%</td>
                                <td data-label="Current float" class="is-num"><strong data-fx-wbal="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= nv_fmt_money((float) $w['amount'], $w['code']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Allocate Float Modal (#nv-aflt-alc-modal) -->
<div class="nv-modal" id="nv-aflt-alc-modal" hidden>
    <div class="nv-modal__backdrop" data-aflt-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-aflt-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Allocate float</h3>
        <form id="nv-aflt-alcform" style="display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-aflt-alcsrc">Pay from wallet</label>
                <select id="nv-aflt-alcsrc" class="nv-input">
                    <?php foreach ($nvAgentWallets as $w):
                        $wAvail = max(0.0, (float) $w['amount'] - (float) ($w['reserved'] ?? 0));
                    ?>
                        <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"<?= strtoupper((string) $w['code']) === strtoupper((string) $nvAgentDefaultWallet) ? ' selected' : '' ?>><?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money($wAvail, $w['code']) . ' avail)', ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <small id="nv-aflt-alcbal" class="nv-muted" style="display:block;margin-top:5px;font-size:12px"></small>
            </div>
            <div>
                <label class="nv-field__label">Destination branch / sub-agent</label>
                <select id="nv-aflt-alcto" class="nv-input">
                    <?php foreach ($nvAgentBranches as $b): ?><option><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                    <?php foreach ($nvAgentSubAgents as $sa): if ($sa['status'] === 'Active'): ?><option>Sub-agent <?= htmlspecialchars($sa['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endif; endforeach; ?>
                </select>
            </div>
            <div>
                <label class="nv-field__label">Amount (USD base)</label>
                <input type="number" id="nv-aflt-alcamt" class="nv-input" min="10" step="0.01" value="300" required>
                <small id="nv-aflt-alcwarn" hidden style="display:block;margin-top:5px;color:#DC2626;font-size:12px;font-weight:600"></small>
            </div>
            <div><label class="nv-field__label">Note</label><input type="text" id="nv-aflt-alcnote" class="nv-input" placeholder="Weekend sales float refill"></div>
            <button type="submit" id="nv-aflt-alcbtn" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Confirm allocation</button>
        </form>
    </div>
</div>

<script>
(() => {
    const wallets = <?= json_encode($nvAgentWallets, JSON_HEX_TAG) ?>;
    const reconRows = <?= json_encode($nvAgentReconciliation, JSON_HEX_TAG) ?>;
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const escHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    const fmtWallet = (amt, w) => {
        const dec = Number(w.rate || 1) >= 100 ? 0 : 2;
        return (w.symbol || curSym) + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const walletAvail = (w) => Math.max(0, Number(w.amount || 0) - Number(w.reserved || 0));

    function refreshAllWalletReadouts() {
        const alcSrc = document.getElementById('nv-aflt-alcsrc');
        if (alcSrc) {
            Array.from(alcSrc.options).forEach((opt) => {
                const w = wallets.find((x) => x.code === opt.value);
                if (w) opt.textContent = `${w.code} (${fmtWallet(walletAvail(w), w)} avail)`;
            });
        }
        document.querySelectorAll('[data-fx-wbal]').forEach((el) => {
            const w = wallets.find((x) => x.code === el.dataset.fxWbal);
            if (w) el.textContent = fmtWallet(w.amount, w);
        });
    }

    const tabs = Array.from(document.querySelectorAll('[data-aflt-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-aflt-panel]'));
    const line = document.querySelector('#nv-aflt-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-aflt-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    function switchTab(k) {
        tabs.forEach((x) => { const on = x.dataset.afltTab === k; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.afltPanel !== k; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.afltTab)));
    document.querySelectorAll('[data-aflt-go]').forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.afltGo)));

    document.addEventListener('wb:select', (e) => {
        const w = wallets.find((x) => x.code === String((e.detail && e.detail.code) || '').toUpperCase());
        if (!w) return;
        document.getElementById('nv-aflt-curtag').textContent = w.code + ' FLOAT';
        document.getElementById('nv-aflt-curname').textContent = w.name;
    });

    document.getElementById('nv-aflt-lf').addEventListener('change', (e) => {
        const f = e.target.value;
        document.querySelectorAll('[data-aflt-lrow]').forEach((r) => { r.style.display = (f === 'all' || r.dataset.entry === f) ? '' : 'none'; });
    });

    const tCur = document.getElementById('nv-aflt-tcur'), tRail = document.getElementById('nv-aflt-trail'), tAmt = document.getElementById('nv-aflt-tamt'), tRef = document.getElementById('nv-aflt-tref');
    function syncTopup() {
        const o = tCur.options[tCur.selectedIndex], sym = o.dataset.sym || curSym, amt = Math.max(0, parseFloat(tAmt.value) || 0);
        const fee = tRail.value.includes('card') ? amt * 0.015 : (tRail.value.includes('Mobile') ? amt * 0.005 : 0);
        document.getElementById('nv-aflt-tpamt').textContent = sym + amt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('nv-aflt-tpcur').textContent = o.value;
        document.getElementById('nv-aflt-tprail').textContent = tRail.value;
        document.getElementById('nv-aflt-tpfee').textContent = sym + fee.toFixed(2);
    }
    [tCur, tRail, tAmt].forEach((el) => el.addEventListener('input', syncTopup)); syncTopup();
    document.getElementById('nv-aflt-tform').addEventListener('submit', (e) => {
        e.preventDefault();
        const amt = Math.max(0, parseFloat(tAmt.value) || 0);
        const curCode = tCur.value;
        const rail = tRail.value;
        const ref = tRef ? tRef.value.trim() : '';
        const fee = rail.includes('card') ? amt * 0.015 : (rail.includes('Mobile') ? amt * 0.005 : 0);
        const w = wallets.find((x) => x.code === curCode);
        if (w) w.amount = Number(w.amount || 0) + amt;
        refreshAllWalletReadouts();
        syncAlc();
        syncFx();
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('float.topup', { wallet: curCode, rail, amount: amt, fee, reference: ref }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Top-up request for ${document.getElementById('nv-aflt-tpamt').textContent} initiated.`);
    });

    const aModal = document.getElementById('nv-aflt-alc-modal');
    const alcSrc = document.getElementById('nv-aflt-alcsrc');
    const alcAmt = document.getElementById('nv-aflt-alcamt');
    const alcBal = document.getElementById('nv-aflt-alcbal');
    const alcWarn = document.getElementById('nv-aflt-alcwarn');
    const alcBtn = document.getElementById('nv-aflt-alcbtn');

    function syncAlc() {
        const w = wallets.find((x) => x.code === alcSrc.value) || wallets[0];
        if (!w) return;
        const rate = parseFloat(w.rate || 1) || 1;
        const availNative = walletAvail(w);
        const amtUsd = Math.max(0, parseFloat(alcAmt.value) || 0);
        const neededNative = amtUsd * rate;
        alcBal.textContent = `Available in ${w.code}: ${fmtWallet(availNative, w)} (debit: ${fmtWallet(neededNative, w)})`;
        if (amtUsd < 10) {
            alcWarn.hidden = false;
            alcWarn.textContent = `Minimum allocation is ${fmtLocal(10)}.`;
            alcBtn.disabled = true;
        } else if (neededNative > availNative + 1e-4) {
            alcWarn.hidden = false;
            alcWarn.textContent = `Insufficient ${w.code} balance for ${fmtLocal(amtUsd)}.`;
            alcBtn.disabled = true;
        } else {
            alcWarn.hidden = true;
            alcWarn.textContent = '';
            alcBtn.disabled = false;
        }
    }
    [alcSrc, alcAmt].forEach((el) => el.addEventListener('input', syncAlc));
    refreshAllWalletReadouts();
    syncAlc();

    document.getElementById('nv-aflt-alcopen').addEventListener('click', () => { syncAlc(); aModal.hidden = false; });
    document.querySelectorAll('[data-aflt-close]').forEach((el) => el.addEventListener('click', () => { aModal.hidden = true; }));
    document.getElementById('nv-aflt-alcform').addEventListener('submit', (e) => {
        e.preventDefault();
        const w = wallets.find((x) => x.code === alcSrc.value);
        const to = document.getElementById('nv-aflt-alcto').value;
        const amtUsd = parseFloat(alcAmt.value) || 0;
        const note = document.getElementById('nv-aflt-alcnote').value.trim() || 'Float allocation';
        if (!w || amtUsd < 10) return;
        const rate = parseFloat(w.rate || 1) || 1;
        const neededNative = amtUsd * rate;
        if (neededNative > walletAvail(w) + 1e-4) {
            if (window.nvToast) window.nvToast(`Insufficient ${w.code} wallet balance.`, 'bad');
            return;
        }
        w.amount = Math.max(0, Number(w.amount || 0) - neededNative);
        refreshAllWalletReadouts();
        syncAlc();
        syncFx();

        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Allocation"><strong>ALC-NEW</strong><div class="nv-muted" style="font-size:11.5px">Just now · ${escHtml(w.code)}</div></td><td data-label="Recipient"><strong>${escHtml(to)}</strong></td><td data-label="Note"><span class="nv-muted">${escHtml(note)}</span></td><td data-label="Amount" class="is-num"><strong>${escHtml(fmtLocal(amtUsd))}</strong></td><td data-label="Status"><span class="nv-pill is-good">Completed</span></td>`;
        document.getElementById('nv-aflt-abody').prepend(tr);
        document.getElementById('nv-aflt-alcnote').value = '';
        aModal.hidden = true;
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('float.allocate', {
                source_wallet: w.code,
                to,
                amount_usd: amtUsd,
                debit_native: neededNative,
                note,
            }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Allocated ${fmtLocal(amtUsd)} from ${w.code} to ${to}.`);
    });

    document.getElementById('nv-aflt-runrec').addEventListener('click', () => { if (window.nvToast) window.nvToast('Daily reconciliation complete: all float balances matched.'); });
    document.getElementById('nv-aflt-recexport').addEventListener('click', () => {
        const rows = [['ID', 'Date', 'Opening (USD)', 'Top-ups (USD)', 'Sales (USD)', 'Closing (USD)', 'Variance (USD)', 'Status']];
        reconRows.forEach((r) => rows.push([r.id, r.date, r.opening_usd, r.topups_usd, r.sales_usd, r.closing_usd, r.variance_usd, r.status]));
        const csv = rows.map((r) => r.map((v) => `"${String(v ?? '').replace(/"/g, '""')}"`).join(',')).join('\n');
        const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        const a = document.createElement('a');
        a.href = url;
        a.download = 'float-reconciliation.csv';
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('float.reconcile_export', { format: 'CSV', rows: reconRows.length }).catch(() => {});
        }
        if (window.nvToast) window.nvToast('Exported float-reconciliation.csv.');
    });

    const fxF = document.getElementById('nv-aflt-fxfrom'), fxT = document.getElementById('nv-aflt-fxto'), fxA = document.getElementById('nv-aflt-fxamt');
    const fxBal = document.getElementById('nv-aflt-fxbal'), fxWarn = document.getElementById('nv-aflt-fxwarn'), fxBtn = document.getElementById('nv-aflt-fxbtn');
    let secs = 60;
    function syncFx() {
        const fo = fxF.options[fxF.selectedIndex], to = fxT.options[fxT.selectedIndex];
        const fr = parseFloat(fo.dataset.rate || '1') || 1, tr = parseFloat(to.dataset.rate || '1') || 1, amt = Math.max(0, parseFloat(fxA.value) || 0);
        const out = (amt / fr) * tr * 0.9955, pair = tr / fr;
        document.getElementById('nv-aflt-fxout').textContent = (to.dataset.sym || '') + out.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('nv-aflt-fxrate').textContent = `1 ${fo.value} = ${pair.toFixed(pair >= 10 ? 2 : 4)} ${to.value}`;
        const fw = wallets.find((x) => x.code === fo.value);
        const avail = fw ? walletAvail(fw) : 0;
        if (fxBal && fw) fxBal.textContent = `Available in ${fw.code}: ${fmtWallet(avail, fw)}`;
        if (fo.value === to.value) {
            fxWarn.hidden = false;
            fxWarn.textContent = 'Select two different currencies to convert.';
            fxBtn.disabled = true;
        } else if (amt <= 0) {
            fxWarn.hidden = false;
            fxWarn.textContent = 'Enter a conversion amount greater than zero.';
            fxBtn.disabled = true;
        } else if (amt > avail + 1e-4) {
            fxWarn.hidden = false;
            fxWarn.textContent = `Insufficient ${fo.value} balance (available: ${fw ? fmtWallet(avail, fw) : avail.toFixed(2)}).`;
            fxBtn.disabled = true;
        } else {
            fxWarn.hidden = true;
            fxWarn.textContent = '';
            fxBtn.disabled = false;
        }
    }
    [fxF, fxT, fxA].forEach((el) => el.addEventListener('input', syncFx)); syncFx();
    document.getElementById('nv-aflt-fxswap').addEventListener('click', () => { const t = fxF.value; fxF.value = fxT.value; fxT.value = t; syncFx(); });
    setInterval(() => { secs = secs <= 1 ? 60 : secs - 1; const el = document.getElementById('nv-aflt-fxtimer'); if (el) el.textContent = `Quote valid: ${secs}s`; }, 1000);
    document.getElementById('nv-aflt-fxform').addEventListener('submit', (e) => {
        e.preventDefault();
        const fw = wallets.find((x) => x.code === fxF.value);
        const tw = wallets.find((x) => x.code === fxT.value);
        const amt = parseFloat(fxA.value) || 0;
        if (!fw || !tw || fw.code === tw.code || amt <= 0) return;
        const avail = walletAvail(fw);
        if (amt > avail + 1e-4) {
            if (window.nvToast) window.nvToast(`Insufficient ${fw.code} wallet balance.`, 'bad');
            return;
        }
        const fr = parseFloat(fw.rate || 1) || 1, tr = parseFloat(tw.rate || 1) || 1;
        const out = (amt / fr) * tr * 0.9955;
        fw.amount = Math.max(0, Number(fw.amount || 0) - amt);
        tw.amount = Number(tw.amount || 0) + out;
        refreshAllWalletReadouts();
        syncAlc();
        syncFx();
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('float.fx_convert', {
                from_wallet: fw.code,
                to_wallet: tw.code,
                amount_from: amt,
                amount_to: out,
                rate: tr / fr,
                spread_pct: 0.45,
            }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Converted ${fmtWallet(amt, fw)} ${fw.code} to ${fmtWallet(out, tw)} ${tw.code}.`);
    });
})();
</script>
