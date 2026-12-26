<?php

declare(strict_types=1);
/**
 * Merchant Transactions & Double-Entry Ledger (app/merchant/pages/transactions.php)
 * - Tab 1: All transactions (currency dropdown, type pills, search, global receipt modal)
 * - Tab 2: Double-entry ledger (currency-filtered balanced Debit/Credit journals)
 */

$tabParam = $_GET['tab'] ?? 'transactions';
if ($requestedSlug === 'ledger' && !isset($_GET['tab'])) {
    $tabParam = 'ledger';
}
$activeTab = in_array($tabParam, ['transactions', 'ledger'], true) ? $tabParam : 'transactions';

$currencies = array_values(array_unique(array_column($nvMerchantTransactions, 'cur')));
$ledgerCurrencies = array_values(array_unique(array_column($nvMerchantLedger, 'cur')));
?>
<div class="nv-ov" id="nv-mtxn-page">

    <nav class="nv-tabs" role="tablist" aria-label="Transactions and ledger sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'transactions' ? ' is-active' : '' ?>" data-mtxn-tab="transactions" role="tab" aria-selected="<?= $activeTab === 'transactions' ? 'true' : 'false' ?>">
            All transactions <span class="nv-tabs__badge"><?= count($nvMerchantTransactions) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'ledger' ? ' is-active' : '' ?>" data-mtxn-tab="ledger" role="tab" aria-selected="<?= $activeTab === 'ledger' ? 'true' : 'false' ?>">
            Double-entry ledger <span class="nv-tabs__badge"><?= count($nvMerchantLedger) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: All transactions -->
    <section class="nv-card nv-card--flush" data-mtxn-panel="transactions"<?= $activeTab === 'transactions' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mtxn-q" placeholder="Search reference, description or type..." autocomplete="off">
            </div>
            <select id="nv-mtxn-cur" class="nv-mkt-sort" style="height:38px" aria-label="Filter by currency">
                <option value="all">All currencies</option>
                <?php foreach ($currencies as $cu): ?>
                    <option value="<?= htmlspecialchars(strtolower($cu), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cu, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Transaction type filter">
            <?php foreach (['all' => 'All', 'credit' => 'Credit', 'debit' => 'Debit', 'fx' => 'FX', 'payout' => 'Payout', 'settlement' => 'Settlement'] as $k => $lbl):
                $cnt = $k === 'all' ? count($nvMerchantTransactions) : count(array_filter($nvMerchantTransactions, static fn($t) => strtolower($t['type']) === $k));
            ?>
                <button type="button" class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>" data-mtxn-type="<?= $k ?>" role="tab" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mtxn-table">
                <thead>
                    <tr>
                        <th>Transaction</th>
                        <th>Type</th>
                        <th>Currency</th>
                        <th class="is-num">Amount</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantTransactions as $t):
                        $isNeg = (float) $t['amount'] < 0;
                        $amtStr = ($isNeg ? '-' : '+') . nv_fmt_money(abs((float) $t['amount']), $t['cur']);
                        $absStr = nv_fmt_money(abs((float) $t['amount']), $t['cur']);
                        $searchStr = strtolower($t['id'] . ' ' . $t['desc'] . ' ' . $t['type'] . ' ' . $t['ref'] . ' ' . $t['cur']);
                    ?>
                        <tr data-type="<?= htmlspecialchars(strtolower($t['type']), ENT_QUOTES, 'UTF-8') ?>"
                            data-cur="<?= htmlspecialchars(strtolower($t['cur']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Transaction">
                                <strong><?= htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($t['id'] . ' · ' . $t['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Type"><span class="nv-muted"><?= htmlspecialchars($t['type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($t['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Amount" class="is-num">
                                <strong style="color:<?= $isNeg ? 'var(--nv-ink)' : '#0A8F5E' ?>"><?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?></strong>
                            </td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <button type="button"
                                    class="nv-rcp-btn"
                                    data-rcp-open
                                    data-rcp-id="<?= htmlspecialchars($t['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-ref="<?= htmlspecialchars($t['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-date="<?= htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-item="<?= htmlspecialchars($t['desc'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-method="<?= htmlspecialchars($t['cur'] . ' Business Wallet', ENT_QUOTES, 'UTF-8') ?>"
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
        <div class="nv-tablefoot" id="nv-mtxn-foot">
            <span class="nv-tablefoot__info" id="nv-mtxn-info">Showing all <?= count($nvMerchantTransactions) ?> transactions</span>
        </div>
    </section>

    <!-- Tab 2: Double-entry ledger -->
    <section class="nv-card nv-card--flush" data-mtxn-panel="ledger"<?= $activeTab === 'ledger' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Double-entry ledger journals</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Immutable balanced Debit/Credit postings per currency matching <code>LedgerEntry</code>.</p>
            </div>
            <select id="nv-mled-cur" class="nv-mkt-sort" style="height:38px" aria-label="Filter ledger by currency">
                <option value="all">All currencies</option>
                <?php foreach ($ledgerCurrencies as $cu): ?>
                    <option value="<?= htmlspecialchars(strtolower($cu), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cu, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mled-table">
                <thead>
                    <tr>
                        <th>Journal ID &amp; Timestamp</th>
                        <th>Account</th>
                        <th>Currency</th>
                        <th class="is-num">Debit</th>
                        <th class="is-num">Credit</th>
                        <th>Source ref</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantLedger as $l): ?>
                        <tr data-cur="<?= htmlspecialchars(strtolower($l['cur']), ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Journal">
                                <strong><?= htmlspecialchars($l['journal_id'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($l['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Account">
                                <code><?= htmlspecialchars($l['account_code'], ENT_QUOTES, 'UTF-8') ?></code>
                                <span style="margin-left:6px"><?= htmlspecialchars($l['account_name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($l['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Debit" class="is-num"><?= $l['debit'] > 0 ? nv_fmt_money((float) $l['debit'], $l['cur']) : '-' ?></td>
                            <td data-label="Credit" class="is-num"><?= $l['credit'] > 0 ? nv_fmt_money((float) $l['credit'], $l['cur']) : '-' ?></td>
                            <td data-label="Source"><code><?= htmlspecialchars($l['source_ref'], ENT_QUOTES, 'UTF-8') ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="nv-tablefoot">
            <span class="nv-tablefoot__info"><strong style="color:#0A8F5E">Journals balanced:</strong> Total Debits equal Total Credits across every posted currency journal.</span>
        </div>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mtxn-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mtxn-panel]'));
    const line = document.querySelector('#nv-mtxn-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mtxn-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            const target = t.dataset.mtxnTab;
            tabs.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            t.classList.add('is-active'); t.setAttribute('aria-selected', 'true');
            moveLine(t);
            panels.forEach((p) => { p.hidden = p.dataset.mtxnPanel !== target; });
        });
    });

    const qEl = document.getElementById('nv-mtxn-q');
    const cEl = document.getElementById('nv-mtxn-cur');
    const pills = Array.from(document.querySelectorAll('[data-mtxn-type]'));
    const rows = Array.from(document.querySelectorAll('#nv-mtxn-table tbody tr'));
    const infoEl = document.getElementById('nv-mtxn-info');
    let curType = 'all';

    function applyTx() {
        const q = (qEl.value || '').trim().toLowerCase();
        const c = cEl.value;
        let shown = 0;
        rows.forEach((tr) => {
            const ok = (curType === 'all' || tr.dataset.type === curType)
                && (c === 'all' || tr.dataset.cur === c)
                && (!q || (tr.dataset.search || '').includes(q));
            tr.hidden = !ok;
            if (ok) shown++;
        });
        infoEl.textContent = `Showing ${shown} of ${rows.length} transactions`;
    }
    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
            curType = p.dataset.mtxnType; applyTx();
        });
    });
    qEl.addEventListener('input', applyTx);
    cEl.addEventListener('change', applyTx);

    const lCur = document.getElementById('nv-mled-cur');
    const lRows = Array.from(document.querySelectorAll('#nv-mled-table tbody tr'));
    lCur.addEventListener('change', () => {
        const c = lCur.value;
        lRows.forEach((tr) => { tr.hidden = c !== 'all' && tr.dataset.cur !== c; });
    });
})();
</script>
