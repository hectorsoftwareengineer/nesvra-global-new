<?php

declare(strict_types=1);
/**
 * Merchant Business Wallet (app/merchant/pages/balances.php)
 * Multi-currency treasury hub reusing shared wallet-balance.php (hero mode):
 * - Tab 1: Balances (hero switcher with Pending & Reserved inside card + currency overview)
 * - Tab 2: Wallet history (searchable, currency-filtered multi-currency ledger with receipts)
 * - Tab 3: Fund balance (currency-matched rails + funding summary)
 * - Tab 4: Convert (FX) (live quote with 0.45% spread, 60s countdown, Swap + indicative rates table)
 */

$tabParam = $_GET['tab'] ?? 'balances';
if ($requestedSlug === 'top-up' && !isset($_GET['tab'])) {
    $tabParam = 'fund';
} elseif ($requestedSlug === 'fx' && !isset($_GET['tab'])) {
    $tabParam = 'fx';
}
$activeTab = in_array($tabParam, ['balances', 'history', 'fund', 'fx'], true) ? $tabParam : 'balances';

$firstW = nv_find_wallet($nvMerchantWallets, $nvMerchantDefaultWallet);
$fxDefaultFrom = $nvMerchantDefaultWallet;
$fxDefaultTo = $fxDefaultFrom === 'USD' ? 'NGN' : 'USD';
$curFilters = ['All', 'USD', 'NGN', 'EUR', 'GBP', 'GHS', 'KES'];
$statusCls = static fn(string $s): string => match ($s) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-info',
};
?>
<div class="nv-ov" id="nv-mbal-page">

    <nav class="nv-tabs" role="tablist" aria-label="Business wallet sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'balances' ? ' is-active' : '' ?>" data-mbal-tab="balances" role="tab" aria-selected="<?= $activeTab === 'balances' ? 'true' : 'false' ?>">
            Balances <span class="nv-tabs__badge"><?= count($nvMerchantWallets) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-mbal-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Wallet history <span class="nv-tabs__badge"><?= count($nvMerchantTransactions) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'fund' ? ' is-active' : '' ?>" data-mbal-tab="fund" role="tab" aria-selected="<?= $activeTab === 'fund' ? 'true' : 'false' ?>">
            Fund balance
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'fx' ? ' is-active' : '' ?>" data-mbal-tab="fx" role="tab" aria-selected="<?= $activeTab === 'fx' ? 'true' : 'false' ?>">
            Convert (FX)
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Balances -->
    <div data-mbal-panel="balances"<?= $activeTab === 'balances' ? '' : ' hidden' ?>>
        <div class="nv-mbal-top">
            <div>
                <?php
                $wbWallets    = $nvMerchantWallets;
                $wbMode       = 'hero';
                $wbFill       = true;
                $wbDefaultCur = 'USD';
                $wbLinks      = [
                    'deposit'  => 'index.php?page=balances&tab=fund',
                    'fund'     => 'index.php?page=balances&tab=fx',
                    'activity' => 'index.php?page=balances&tab=history',
                ];
                $wbLabels     = [
                    'deposit'        => 'Fund balance',
                    'fund'           => 'Convert (FX)',
                    'activity'       => 'Wallet history',
                    'activity_short' => 'History',
                ];
                require dirname(__DIR__, 2) . '/dashboard/partials/wallet-balance.php';
                ?>
            </div>

            <section class="nv-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:18px">
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                        <span id="nv-mbal-cur-tag" style="display:inline-flex;padding:4px 10px;border-radius:999px;background:rgba(43,91,255,0.10);color:#2B5BFF;font-size:11px;font-weight:700;letter-spacing:.05em"><?= htmlspecialchars($firstW['code'], ENT_QUOTES, 'UTF-8') ?> WALLET</span>
                        <span class="nv-pill is-good">Active</span>
                    </div>
                    <h2 id="nv-mbal-cur-name" style="margin:12px 0 4px;font-size:22px;font-weight:700;color:var(--nv-ink)"><?= htmlspecialchars($firstW['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="nv-muted" style="margin:0;font-size:13px">Consolidated across <?= count($nvMerchantWallets) ?> wallets: <strong><?= nv_fmt_local($nvMerchantTotalUsd) ?> <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> equiv.</strong></p>

                    <div class="nv-mbal-meta">
                        <div class="nv-mbal-meta__row">
                            <span class="nv-muted">Wallet status</span>
                            <strong>Active &amp; instant settlement</strong>
                        </div>
                        <div class="nv-mbal-meta__row">
                            <span class="nv-muted">FX conversion</span>
                            <strong>0.45% locked 60s</strong>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-mbal-go="fund" style="height:38px;padding:0 16px">+ Fund wallet</button>
                    <button type="button" class="nv-btn-ghost" data-mbal-go="fx" style="height:38px;padding:0 14px">Convert (FX)</button>
                    <a href="index.php?page=payouts&amp;tab=new" class="nv-btn-ghost" style="height:38px;padding:0 14px">New payout</a>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Wallet History -->
    <div data-mbal-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Wallet history</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">All multi-currency credits, debits, FX conversions, and settlements.</p>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                    <div class="nv-mkt-search" style="max-width:260px;height:38px;box-shadow:none">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-mbal-hq" placeholder="Search description or ref..." autocomplete="off">
                    </div>
                    <a href="index.php?page=transactions" class="nv-link-pill">View all transactions</a>
                </div>
            </div>

            <div class="nv-ord-pills" role="group" aria-label="Filter wallet history by currency">
                <?php foreach ($curFilters as $i => $cf):
                    $cnt = $cf === 'All'
                        ? count($nvMerchantTransactions)
                        : count(array_filter($nvMerchantTransactions, static fn(array $t): bool => strtoupper((string) $t['cur']) === $cf));
                ?>
                    <button
                        type="button"
                        class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                        data-mbal-hcur="<?= htmlspecialchars($cf, ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <?= htmlspecialchars($cf === 'All' ? 'All currencies' : $cf, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-mbal-htable" data-nv-auto-pager>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Currency</th>
                            <th class="is-num">Amount</th>
                            <th>Status</th>
                            <th class="is-num">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvMerchantTransactions as $tx):
                            $isNeg = (float) $tx['amount'] < 0;
                            $absStr = nv_fmt_money(abs((float) $tx['amount']), $tx['cur']);
                            $amtStr = ($isNeg ? '-' : '+') . $absStr;
                            $qText = strtolower($tx['id'] . ' ' . $tx['ref'] . ' ' . $tx['desc'] . ' ' . $tx['type'] . ' ' . $tx['cur']);
                        ?>
                            <tr
                                data-mbal-hrow
                                data-cur="<?= htmlspecialchars($tx['cur'], ENT_QUOTES, 'UTF-8') ?>"
                                data-q="<?= htmlspecialchars($qText, ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <td data-label="Description">
                                    <strong><?= htmlspecialchars($tx['desc'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($tx['id'] . ' · ' . $tx['date'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td data-label="Type"><span class="nv-muted"><?= htmlspecialchars($tx['type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Currency"><strong><?= htmlspecialchars($tx['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Amount" class="is-num">
                                    <strong style="color:<?= $isNeg ? 'var(--nv-ink)' : '#0A8F5E' ?>"><?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                </td>
                                <td data-label="Status"><span class="nv-pill <?= $statusCls($tx['status']) ?>"><?= htmlspecialchars($tx['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Receipt" class="is-num">
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($tx['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($tx['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($tx['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars($tx['desc'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars($tx['cur'] . ' Business Wallet', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($absStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="nv-empty" id="nv-mbal-hempty" hidden style="padding:28px 20px;text-align:center;color:var(--nv-muted)">
                No wallet transactions match the selected currency or search query.
            </div>
        </section>
    </div>

    <!-- Tab 3: Fund Balance -->
    <div data-mbal-panel="fund"<?= $activeTab === 'fund' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Fund business wallet</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Top up any active currency wallet directly with matched local or international payment rails.</p>

                <form id="nv-mbal-fform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-mbal-fcur">Destination wallet</label>
                            <select id="nv-mbal-fcur" class="nv-input">
                                <?php foreach ($nvMerchantWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($w['code'] . ' - ' . $w['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-mbal-frail">Funding rail</label>
                            <select id="nv-mbal-frail" class="nv-input">
                                <option value="Bank transfer / Wire">Bank transfer / Wire (0% fee)</option>
                                <option value="Corporate card">Corporate card (1.5% fee)</option>
                                <option value="Local instant rail">Local instant rail (NIBSS / MoMo)</option>
                            </select>
                        </div>
                    </div>
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-mbal-famt">Amount</label>
                            <input type="number" id="nv-mbal-famt" class="nv-input" min="10" step="0.01" value="1000.00" required>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-mbal-fref">Reference note (optional)</label>
                            <input type="text" id="nv-mbal-fref" class="nv-input" placeholder="Treasury top-up">
                        </div>
                    </div>
                </form>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">FUNDING SUMMARY</span>
                    <span class="nv-pill is-good">Instant credit</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Amount to credit</small>
                    <b id="nv-mbal-fp-amt"><?= nv_fmt_local(1000) ?></b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Wallet</span><b id="nv-mbal-fp-cur">USD</b></div>
                    <div><span>Payment rail</span><b id="nv-mbal-fp-rail">Bank transfer / Wire</b></div>
                    <div><span>Estimated fee</span><b id="nv-mbal-fp-fee"><?= nv_fmt_local(0) ?></b></div>
                </div>
                <button type="submit" form="nv-mbal-fform" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Continue to fund</button>
            </section>
        </div>
    </div>

    <!-- Tab 4: Convert (FX) -->
    <div data-mbal-panel="fx"<?= $activeTab === 'fx' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Convert between wallets</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Locked 60-second FX quotes via <code>wallet.fx.execute</code> (0.45% spread).</p>
                    </div>
                    <span id="nv-mbal-fx-timer" class="nv-pill is-info">Quote valid: 60s</span>
                </div>

                <form id="nv-mbal-fxform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-fx">
                        <div>
                            <label class="nv-field__label" for="nv-mbal-fx-from">From wallet</label>
                            <select id="nv-mbal-fx-from" class="nv-input">
                                <?php foreach ($nvMerchantWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-rate="<?= (float) $w['rate'] ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>" data-balance="<?= (float) $w['amount'] ?>"<?= $w['code'] === $fxDefaultFrom ? ' selected' : '' ?>>
                                        <?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="button" id="nv-mbal-fx-swap" class="nv-btn-ghost" aria-label="Swap currencies" style="height:44px;width:44px;padding:0;border-radius:12px">&#8644;</button>
                        <div>
                            <label class="nv-field__label" for="nv-mbal-fx-to">To wallet</label>
                            <select id="nv-mbal-fx-to" class="nv-input">
                                <?php foreach ($nvMerchantWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-rate="<?= (float) $w['rate'] ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>" data-balance="<?= (float) $w['amount'] ?>"<?= $w['code'] === $fxDefaultTo ? ' selected' : '' ?>>
                                        <?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="nv-field__label" for="nv-mbal-fx-amt">Amount to convert</label>
                        <input type="number" id="nv-mbal-fx-amt" class="nv-input" min="1" step="0.01" value="152000" required>
                        <div id="nv-mbal-fx-warn" hidden style="margin-top:8px;padding:10px 12px;border-radius:10px;background:rgba(220,38,38,0.08);border:1px solid rgba(220,38,38,0.28);font-size:12.5px;color:#B91C1C"></div>
                    </div>
                </form>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">LOCKED FX QUOTE</span>
                    <span class="nv-pill is-good">0.45% spread</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated receive</small>
                    <b id="nv-mbal-fx-out"><?= nv_fmt_local(99.55) ?></b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Indicative rate</span><b id="nv-mbal-fx-rate">1 USD = 1,520 NGN</b></div>
                    <div><span>Spread fee</span><b>0.45% included</b></div>
                </div>
                <button type="submit" form="nv-mbal-fxform" id="nv-mbal-fx-submit" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Execute conversion</button>
            </section>
        </div>

        <section class="nv-card nv-card--flush" style="margin-top:var(--nv-gap)">
            <div class="nv-tablehead">
                <h2 class="nv-card__title" style="margin:0">Indicative FX rates (base USD)</h2>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Currency</th>
                            <th class="is-num">Mid rate (per 1 USD)</th>
                            <th class="is-num">Spread</th>
                            <th class="is-num">Current balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvMerchantWallets as $w): ?>
                            <tr>
                                <td data-label="Currency"><strong><?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?></strong> <span class="nv-muted">· <?= htmlspecialchars($w['name'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Mid rate" class="is-num"><?= number_format((float) $w['rate'], (float) $w['rate'] >= 100 ? 2 : 4) ?></td>
                                <td data-label="Spread" class="is-num">0.45%</td>
                                <td data-label="Balance" class="is-num"><strong data-mbal-ratebal="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= nv_fmt_money((float) $w['amount'], $w['code']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<style>
.nv-mbal-top {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
    gap: var(--nv-gap);
    align-items: stretch;
}
.nv-mbal-meta {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--nv-line);
}
.nv-mbal-meta__row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    font-size: 13px;
}
.nv-mbal-meta__row strong {
    color: var(--nv-ink);
    font-weight: 600;
}
@media (max-width: 960px) { .nv-mbal-top { grid-template-columns: minmax(0, 1fr); } }
</style>

<script>
(() => {
    const wallets = <?= json_encode($nvMerchantWallets, JSON_HEX_TAG) ?>;
    const tabs = Array.from(document.querySelectorAll('[data-mbal-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mbal-panel]'));
    const line = document.querySelector('#nv-mbal-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mbal-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.mbalTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.mbalPanel !== target; });
        try {
            const u = new URL(window.location.href);
            if (target === 'balances') u.searchParams.delete('tab');
            else u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (err) {}
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.mbalTab)));
    document.querySelectorAll('[data-mbal-go]').forEach((b) => {
        b.addEventListener('click', () => switchTab(b.dataset.mbalGo));
    });

    // Wallet history filter (currency pills + search)
    const hRows = Array.from(document.querySelectorAll('[data-mbal-hrow]'));
    const hCurBtns = Array.from(document.querySelectorAll('[data-mbal-hcur]'));
    const hQuery = document.getElementById('nv-mbal-hq');
    const hEmpty = document.getElementById('nv-mbal-hempty');
    const hTable = document.getElementById('nv-mbal-htable');
    let hCur = 'All';
    function filterHistory() {
        const q = String((hQuery && hQuery.value) || '').trim().toLowerCase();
        let shown = 0;
        hRows.forEach((r) => {
            const okCur = hCur === 'All' || r.dataset.cur === hCur;
            const okQ = !q || (r.dataset.q || '').includes(q);
            const show = okCur && okQ;
            r.style.display = show ? '' : 'none';
            if (show) shown++;
        });
        if (hEmpty) hEmpty.hidden = shown > 0;
        if (hTable) hTable.style.display = shown > 0 ? '' : 'none';
    }
    hCurBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            hCur = btn.dataset.mbalHcur || 'All';
            hCurBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            filterHistory();
        });
    });
    if (hQuery) hQuery.addEventListener('input', filterHistory);

    function fmtMoney(val, w) {
        const dec = Number(w.decimals ?? 2);
        return (w.symbol || '') + Number(val || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    }

    document.addEventListener('wb:select', (e) => {
        const code = String((e.detail && e.detail.code) || '').toUpperCase();
        const w = wallets.find((x) => x.code === code);
        if (!w) return;
        const tagEl = document.getElementById('nv-mbal-cur-tag');
        const nameEl = document.getElementById('nv-mbal-cur-name');
        if (tagEl) tagEl.textContent = w.code + ' WALLET';
        if (nameEl) nameEl.textContent = w.name;
    });

    // Fund summary
    const fCur = document.getElementById('nv-mbal-fcur');
    const fRail = document.getElementById('nv-mbal-frail');
    const fAmt = document.getElementById('nv-mbal-famt');
    const fRef = document.getElementById('nv-mbal-fref');
    const fxFrom = document.getElementById('nv-mbal-fx-from');
    const fxTo = document.getElementById('nv-mbal-fx-to');
    const fxAmt = document.getElementById('nv-mbal-fx-amt');
    const fxWarn = document.getElementById('nv-mbal-fx-warn');
    const fxSubmit = document.getElementById('nv-mbal-fx-submit');

    function getWallet(code) {
        return wallets.find((x) => x.code === String(code || '').toUpperCase());
    }

    function refreshWalletUI() {
        [fxFrom, fxTo].forEach((sel) => {
            if (!sel) return;
            Array.from(sel.options).forEach((opt) => {
                const w = getWallet(opt.value);
                if (!w) return;
                opt.dataset.balance = String(w.amount);
                opt.textContent = `${w.code} (${fmtMoney(w.amount, w)})`;
            });
        });
        document.querySelectorAll('[data-mbal-ratebal]').forEach((el) => {
            const w = getWallet(el.dataset.mbalRatebal);
            if (w) el.textContent = fmtMoney(w.amount, w);
        });
    }

    function prependHistoryRow({ id, date, desc, type, cur, amount, ref }) {
        const tbody = hTable ? hTable.querySelector('tbody') : null;
        if (!tbody) return;
        const w = getWallet(cur) || { symbol: '', decimals: 2 };
        const isNeg = Number(amount) < 0;
        const absStr = fmtMoney(Math.abs(amount), w);
        const amtStr = (isNeg ? '-' : '+') + absStr;
        const tr = document.createElement('tr');
        tr.dataset.mbalHrow = '';
        tr.dataset.cur = cur;
        tr.dataset.q = `${id} ${ref} ${desc} ${type} ${cur}`.toLowerCase();
        tr.innerHTML = `
            <td data-label="Description">
                <strong></strong>
                <div class="nv-muted" style="font-size:12px"></div>
            </td>
            <td data-label="Type"><span class="nv-muted"></span></td>
            <td data-label="Currency"><strong></strong></td>
            <td data-label="Amount" class="is-num"><strong style="color:${isNeg ? 'var(--nv-ink)' : '#0A8F5E'}"></strong></td>
            <td data-label="Status"><span class="nv-pill is-good">Completed</span></td>
            <td data-label="Receipt" class="is-num">
                <button type="button" class="nv-rcp-btn" data-rcp-open
                    data-rcp-id="${id}" data-rcp-ref="${ref}" data-rcp-date="${date}"
                    data-rcp-item="${desc.replace(/"/g, '&quot;')}" data-rcp-method="${cur} Business Wallet"
                    data-rcp-total="${absStr}" data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>">
                    View receipt
                </button>
            </td>`;
        tr.querySelector('td:nth-child(1) strong').textContent = desc;
        tr.querySelector('td:nth-child(1) div').textContent = `${id} · ${date}`;
        tr.querySelector('td:nth-child(2) span').textContent = type;
        tr.querySelector('td:nth-child(3) strong').textContent = cur;
        tr.querySelector('td:nth-child(4) strong').textContent = amtStr;
        tbody.prepend(tr);
        hRows.unshift(tr);
        filterHistory();
    }

    function syncFund() {
        const opt = fCur.options[fCur.selectedIndex];
        const w = getWallet(opt.value) || { symbol: opt.dataset.sym || '$', decimals: 2 };
        const amt = Math.max(0, parseFloat(fAmt.value) || 0);
        const fee = fRail.value === 'Corporate card' ? amt * 0.015 : 0;
        document.getElementById('nv-mbal-fp-amt').textContent = fmtMoney(amt, w);
        document.getElementById('nv-mbal-fp-cur').textContent = opt.value;
        document.getElementById('nv-mbal-fp-rail').textContent = fRail.value;
        document.getElementById('nv-mbal-fp-fee').textContent = fmtMoney(fee, w);
    }
    [fCur, fRail, fAmt].forEach((el) => el.addEventListener('input', syncFund));
    syncFund();

    document.getElementById('nv-mbal-fform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const cur = fCur.value;
        const w = getWallet(cur);
        const amt = Math.max(0, parseFloat(fAmt.value) || 0);
        if (!w || amt <= 0) {
            if (typeof window.nvToast === 'function') window.nvToast('Enter a valid funding amount.');
            return;
        }
        const rail = fRail.value;
        const fee = rail === 'Corporate card' ? amt * 0.015 : 0;
        const refNote = (fRef && fRef.value.trim()) || 'Treasury top-up';
        try {
            if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                await window.nvMerchantApi.dispatch('balances.fund', {
                    currency: cur,
                    rail,
                    amount: amt,
                    fee,
                    reference: refNote,
                });
            }
            const dec = Number(w.decimals ?? 2);
            w.amount = Number((Number(w.amount || 0) + amt).toFixed(dec));
            refreshWalletUI();
            syncFx();
            const id = 'MTX-' + Math.floor(6200 + Math.random() * 3500);
            prependHistoryRow({
                id,
                date: 'Just now',
                desc: `Wallet funding (${rail})`,
                type: 'Credit',
                cur,
                amount: amt,
                ref: 'FND-' + id.slice(4),
            });
            if (typeof window.nvToast === 'function') {
                window.nvToast(`Credited ${fmtMoney(amt, w)} to your ${cur} wallet.`);
            }
        } catch (err) {
            if (typeof window.nvToast === 'function') window.nvToast(err.message || 'Funding request failed.');
        }
    });

    // FX converter + live sufficiency check + countdown
    let secs = 60;
    function syncFx() {
        const fOpt = fxFrom.options[fxFrom.selectedIndex];
        const tOpt = fxTo.options[fxTo.selectedIndex];
        const fW = getWallet(fOpt.value) || { code: fOpt.value, rate: 1, symbol: fOpt.dataset.sym || '', amount: 0, decimals: 2 };
        const tW = getWallet(tOpt.value) || { code: tOpt.value, rate: 1, symbol: tOpt.dataset.sym || '', amount: 0, decimals: 2 };
        const fRate = Number(fW.rate || 1) || 1;
        const tRate = Number(tW.rate || 1) || 1;
        const amt = Math.max(0, parseFloat(fxAmt.value) || 0);
        const sameCur = fW.code === tW.code;
        const out = sameCur ? amt : (amt / fRate) * tRate * 0.9955;
        const pairRate = tRate / fRate;
        const avail = Number(fW.amount || 0);

        document.getElementById('nv-mbal-fx-out').textContent = fmtMoney(out, tW);
        document.getElementById('nv-mbal-fx-rate').textContent = `1 ${fW.code} = ${pairRate.toFixed(pairRate >= 10 ? 2 : 4)} ${tW.code}`;

        let warnMsg = '';
        if (sameCur) {
            warnMsg = `Choose two different wallets to convert from ${fW.code}.`;
        } else if (avail <= 0) {
            warnMsg = `Insufficient balance: your ${fW.code} wallet balance is ${fmtMoney(0, fW)}. Fund this wallet first.`;
        } else if (amt > avail) {
            warnMsg = `Insufficient balance: available ${fmtMoney(avail, fW)} is less than ${fmtMoney(amt, fW)}.`;
        }
        if (fxWarn) {
            fxWarn.textContent = warnMsg;
            fxWarn.hidden = !warnMsg;
        }
        if (fxSubmit) fxSubmit.disabled = Boolean(warnMsg) || amt <= 0;
    }
    [fxFrom, fxTo, fxAmt].forEach((el) => el.addEventListener('input', syncFx));
    [fxFrom, fxTo].forEach((el) => el.addEventListener('change', syncFx));
    document.getElementById('nv-mbal-fx-swap').addEventListener('click', () => {
        const tmp = fxFrom.value; fxFrom.value = fxTo.value; fxTo.value = tmp; syncFx();
    });
    setInterval(() => {
        secs = secs <= 1 ? 60 : secs - 1;
        const el = document.getElementById('nv-mbal-fx-timer');
        if (el) el.textContent = `Quote valid: ${secs}s`;
    }, 1000);
    syncFx();

    document.getElementById('nv-mbal-fxform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fW = getWallet(fxFrom.value);
        const tW = getWallet(fxTo.value);
        const amt = Math.max(0, parseFloat(fxAmt.value) || 0);
        if (!fW || !tW || fW.code === tW.code || amt <= 0) {
            if (typeof window.nvToast === 'function') window.nvToast('Select two different wallets and enter a valid amount.');
            return;
        }
        if (amt > Number(fW.amount || 0)) {
            syncFx();
            if (typeof window.nvToast === 'function') window.nvToast(`Insufficient ${fW.code} balance for this conversion.`);
            return;
        }
        const fRate = Number(fW.rate || 1) || 1;
        const tRate = Number(tW.rate || 1) || 1;
        const tDec = Number(tW.decimals ?? 2);
        const fDec = Number(fW.decimals ?? 2);
        const out = Number(((amt / fRate) * tRate * 0.9955).toFixed(tDec));
        try {
            if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                await window.nvMerchantApi.dispatch('balances.convert', {
                    from_currency: fW.code,
                    to_currency: tW.code,
                    amount: amt,
                    received: out,
                    spread_pct: 0.45,
                });
            }
            fW.amount = Math.max(0, Number((Number(fW.amount || 0) - amt).toFixed(fDec)));
            tW.amount = Number((Number(tW.amount || 0) + out).toFixed(tDec));
            refreshWalletUI();
            syncFx();
            const id = 'MTX-' + Math.floor(6200 + Math.random() * 3500);
            prependHistoryRow({
                id,
                date: 'Just now',
                desc: `FX Convert ${fW.code} to ${tW.code} (locked)`,
                type: 'FX',
                cur: tW.code,
                amount: out,
                ref: 'FX-' + id.slice(4),
            });
            if (typeof window.nvToast === 'function') {
                window.nvToast(`Converted ${fmtMoney(amt, fW)} to ${fmtMoney(out, tW)}.`);
            }
        } catch (err) {
            if (typeof window.nvToast === 'function') window.nvToast(err.message || 'FX conversion failed.');
        }
    });
})();
</script>
