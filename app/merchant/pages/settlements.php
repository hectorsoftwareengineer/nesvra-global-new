<?php

declare(strict_types=1);
/**
 * Merchant Settlements & Statements (app/merchant/pages/settlements.php)
 * - 3 Tostra .nv-tabs: Settlement batches | Reconciliation | Monthly statements
 * - Real client-side CSV export on reconciliation & monthly statements
 */

$tabParam = $_GET['tab'] ?? 'batches';
if ($requestedSlug === 'reconciliation' && !isset($_GET['tab'])) {
    $tabParam = 'reconciliation';
} elseif ($requestedSlug === 'statements' && !isset($_GET['tab'])) {
    $tabParam = 'statements';
}
$activeTab = in_array($tabParam, ['batches', 'reconciliation', 'statements'], true) ? $tabParam : 'batches';

$statusCls = static fn(string $s): string => match ($s) {
    'Settled', 'Matched'            => 'is-good',
    'Scheduled', 'Reconciling'      => 'is-info',
    default                         => 'is-warn',
};
$currencies = array_values(array_unique(array_column($nvMerchantSettlements, 'cur')));
?>
<div class="nv-ov" id="nv-mstl-page">

    <nav class="nv-tabs" role="tablist" aria-label="Settlements and statements sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'batches' ? ' is-active' : '' ?>" data-mstl-tab="batches" role="tab" aria-selected="<?= $activeTab === 'batches' ? 'true' : 'false' ?>">
            Settlement batches <span class="nv-tabs__badge"><?= count($nvMerchantSettlements) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'reconciliation' ? ' is-active' : '' ?>" data-mstl-tab="reconciliation" role="tab" aria-selected="<?= $activeTab === 'reconciliation' ? 'true' : 'false' ?>">
            Reconciliation
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'statements' ? ' is-active' : '' ?>" data-mstl-tab="statements" role="tab" aria-selected="<?= $activeTab === 'statements' ? 'true' : 'false' ?>">
            Monthly statements <span class="nv-tabs__badge"><?= count($nvMerchantStatementPeriods) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Settlement batches -->
    <section class="nv-card nv-card--flush" data-mstl-panel="batches"<?= $activeTab === 'batches' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Per-currency settlement batches</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Gross collections minus platform fees settle straight into the matching currency wallet.</p>
            </div>
            <select id="nv-mstl-cur" class="nv-mkt-sort" style="height:38px" aria-label="Filter by currency">
                <option value="all">All currencies</option>
                <?php foreach ($currencies as $cu): ?>
                    <option value="<?= htmlspecialchars(strtolower($cu), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cu, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Settlement status filter">
            <?php foreach (['all' => 'All', 'scheduled' => 'Scheduled', 'settled' => 'Settled', 'reconciling' => 'Reconciling'] as $k => $lbl):
                $cnt = $k === 'all' ? count($nvMerchantSettlements) : count(array_filter($nvMerchantSettlements, static fn($b) => strtolower($b['status']) === $k));
            ?>
                <button type="button" class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>" data-mstl-status="<?= $k ?>" role="tab" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mstl-table">
                <thead>
                    <tr>
                        <th>Batch ID &amp; Date</th>
                        <th>Currency</th>
                        <th class="is-num">Orders</th>
                        <th class="is-num">Gross</th>
                        <th class="is-num">Fees</th>
                        <th class="is-num">Net settled</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantSettlements as $s):
                        $netStr = nv_fmt_money((float) $s['net'], $s['cur']);
                    ?>
                        <tr data-cur="<?= htmlspecialchars(strtolower($s['cur']), ENT_QUOTES, 'UTF-8') ?>"
                            data-status="<?= htmlspecialchars(strtolower($s['status']), ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Batch">
                                <strong><?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($s['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($s['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Orders" class="is-num"><?= (int) $s['orders'] ?></td>
                            <td data-label="Gross" class="is-num"><?= nv_fmt_money((float) $s['gross'], $s['cur']) ?></td>
                            <td data-label="Fees" class="is-num"><span class="nv-muted">-<?= nv_fmt_money((float) $s['fees'], $s['cur']) ?></span></td>
                            <td data-label="Net settled" class="is-num">
                                <strong style="color:#0A8F5E"><?= htmlspecialchars($netStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($s['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $s['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($s['status']) ?>"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <?php if ($s['status'] === 'Settled'): ?>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($s['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($s['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars('Settlement batch ' . $s['id'] . ' (' . $s['orders'] . ' orders)', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars($s['cur'] . ' Business Wallet', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($netStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-fee="<?= htmlspecialchars(nv_fmt_money((float) $s['fees'], $s['cur']), ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                <?php else: ?>
                                    <span class="nv-muted" style="font-size:12px"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: Reconciliation -->
    <section class="nv-card nv-card--flush" data-mstl-panel="reconciliation"<?= $activeTab === 'reconciliation' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Reconciliation runs</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Automated order-to-settlement matching per currency.</p>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Run &amp; Period</th>
                        <th>Currency</th>
                        <th class="is-num">Matched</th>
                        <th class="is-num">Exceptions</th>
                        <th class="is-num">Variance</th>
                        <th>Status</th>
                        <th class="is-num">Export</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantReconciliation as $rc): ?>
                        <tr>
                            <td data-label="Run">
                                <strong><?= htmlspecialchars($rc['id'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($rc['period'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($rc['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Matched" class="is-num"><?= (int) $rc['matched'] ?></td>
                            <td data-label="Exceptions" class="is-num"><?= (int) $rc['exceptions'] ?></td>
                            <td data-label="Variance" class="is-num"><?= htmlspecialchars($rc['variance'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($rc['status']) ?>"><?= htmlspecialchars($rc['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Export" class="is-num">
                                <button type="button" class="nv-btn-ghost nv-mstl-csv" data-export-type="reconciliation" data-name="<?= htmlspecialchars($rc['id'] . '-' . $rc['cur'] . '.csv', ENT_QUOTES, 'UTF-8') ?>" data-row="<?= htmlspecialchars($rc['id'] . ',' . $rc['period'] . ',' . $rc['cur'] . ',' . $rc['matched'] . ',' . $rc['exceptions'] . ',' . $rc['status'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">Download CSV</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Monthly statements -->
    <section class="nv-card nv-card--flush" data-mstl-panel="statements"<?= $activeTab === 'statements' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Monthly wallet statements</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Official per-currency statements ready for accounting and audit.</p>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Statement</th>
                        <th>Currency</th>
                        <th>Period</th>
                        <th class="is-num">Batches</th>
                        <th class="is-num">Gross volume</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantStatementPeriods as $sp):
                        $stSlug = strtolower(str_replace(' ', '-', (string) $sp['period']));
                        $stTone = $sp['status'] === 'Ready' ? 'is-good' : 'is-info';
                        $stRow = 'Brightpath,' . $sp['period'] . ',' . $sp['cur'] . ',' . (int) $sp['batches'] . ',' . number_format((float) $sp['gross_usd'], 2, '.', '') . ',' . $sp['status'];
                    ?>
                        <tr>
                            <td data-label="Statement"><strong><?= htmlspecialchars($nvMerchantProfile['trading'] . ' Monthly Statement', ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($sp['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Period"><span class="nv-muted"><?= htmlspecialchars($sp['period'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Batches" class="is-num"><?= (int) $sp['batches'] ?></td>
                            <td data-label="Gross volume" class="is-num"><strong><?= nv_fmt_local((float) $sp['gross_usd']) ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $stTone ?>"><?= htmlspecialchars($sp['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;gap:6px;justify-content:flex-end">
                                    <button type="button" class="nv-btn-ghost nv-mstl-csv" data-export-type="statement" data-name="statement-<?= htmlspecialchars($stSlug, ENT_QUOTES, 'UTF-8') ?>.csv" data-row="<?= htmlspecialchars($stRow, ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">CSV</button>
                                    <button type="button" class="nv-btn-ghost" onclick="window.print()" style="height:30px;padding:0 12px;font-size:12px">Print / PDF</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mstl-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mstl-panel]'));
    const line = document.querySelector('#nv-mstl-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mstl-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            const target = t.dataset.mstlTab;
            tabs.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            t.classList.add('is-active'); t.setAttribute('aria-selected', 'true');
            moveLine(t);
            panels.forEach((p) => { p.hidden = p.dataset.mstlPanel !== target; });
        });
    });

    const curSel = document.getElementById('nv-mstl-cur');
    const pills = Array.from(document.querySelectorAll('[data-mstl-status]'));
    const rows = Array.from(document.querySelectorAll('#nv-mstl-table tbody tr'));
    let curSt = 'all';
    function applyFilter() {
        const c = curSel.value;
        rows.forEach((tr) => {
            tr.hidden = !((curSt === 'all' || tr.dataset.status === curSt) && (c === 'all' || tr.dataset.cur === c));
        });
    }
    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
            curSt = p.dataset.mstlStatus; applyFilter();
        });
    });
    curSel.addEventListener('change', applyFilter);

    document.querySelectorAll('.nv-mstl-csv').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const filename = btn.dataset.name || 'export.csv';
            const exportType = btn.dataset.exportType || 'reconciliation';
            const row = btn.dataset.row || '';
            try {
                if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                    await window.nvMerchantApi.dispatch('settlements.export', { filename, type: exportType, row });
                }
                const header = exportType === 'statement'
                    ? 'merchant,period,currency,batches,gross_usd,status\n'
                    : 'id,period,currency,matched,exceptions,status\n';
                const csv = header + row;
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = filename;
                a.click();
                if (typeof window.nvToast === 'function') window.nvToast(`Downloaded ${a.download}`);
            } catch (err) {
                if (typeof window.nvToast === 'function') window.nvToast(err.message || 'CSV export failed.');
            }
        });
    });
})();
</script>
