<?php

declare(strict_types=1);
/**
 * Merchant Orders & Fulfilment (app/merchant/pages/orders.php)
 * Unified table replacing separate Order History + Pending Fulfilment pages:
 * - Royal Blue status filter pills (All, Completed, Pending, Processing, Failed)
 * - Channel filter (Portal, API, Bulk upload) + search + pagination
 * - Order detail modal + branded Receipt button wired to receipt-modal.php
 */

$initStatus = strtolower(trim((string) ($_GET['status'] ?? 'all')));
if (($requestedSlug ?? '') === 'fulfilment' && !isset($_GET['status'])) {
    $initStatus = 'pending';
}
if (!in_array($initStatus, ['all', 'completed', 'pending', 'processing', 'failed'], true)) {
    $initStatus = 'all';
}

$cntAll        = count($nvMerchantOrders);
$cntCompleted  = count(array_filter($nvMerchantOrders, static fn($o) => $o['status'] === 'Completed'));
$cntPending    = count(array_filter($nvMerchantOrders, static fn($o) => $o['status'] === 'Pending'));
$cntProcessing = count(array_filter($nvMerchantOrders, static fn($o) => $o['status'] === 'Processing'));
$cntFailed     = count(array_filter($nvMerchantOrders, static fn($o) => $o['status'] === 'Failed'));

$statusCls = static fn(string $s): string => match ($s) {
    'Completed'  => 'is-good',
    'Pending'    => 'is-warn',
    'Processing' => 'is-info',
    default      => 'is-bad',
};

$channels = array_values(array_unique(array_column($nvMerchantOrders, 'channel')));
?>
<div class="nv-ov" id="nv-mord-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mord-q" placeholder="Search order ID, product or recipient..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-mord-chan" class="nv-mkt-sort" style="height:38px" aria-label="Filter by channel">
                    <option value="all">All channels</option>
                    <?php foreach ($channels as $ch): ?>
                        <option value="<?= htmlspecialchars(strtolower($ch), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($ch, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <a href="index.php?page=catalogue" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ New wholesale order</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Order status filter">
            <?php foreach ([
                ['all',        'All',        $cntAll],
                ['completed',  'Completed',  $cntCompleted],
                ['pending',    'Pending',    $cntPending],
                ['processing', 'Processing', $cntProcessing],
                ['failed',     'Failed',     $cntFailed],
            ] as [$k, $lbl, $cnt]): ?>
                <button type="button"
                    class="nv-mkt-tab<?= $initStatus === $k ? ' is-active' : '' ?>"
                    data-mord-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $initStatus === $k ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mord-table">
                <thead>
                    <tr>
                        <th>Order &amp; Product</th>
                        <th>Channel</th>
                        <th>Customer / Target</th>
                        <th class="is-num">Qty</th>
                        <th class="is-num">Gross</th>
                        <th class="is-num">Net margin</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantOrders as $o):
                        $stLower = strtolower($o['status']);
                        $chLower = strtolower($o['channel']);
                        $searchStr = strtolower($o['id'] . ' ' . $o['product'] . ' ' . $o['customer'] . ' ' . $o['channel'] . ' ' . $o['cur']);
                        $grossStr = nv_fmt_money((float) $o['value'], $o['cur']);
                        $marginStr = nv_fmt_money((float) $o['margin'], $o['cur']);
                    ?>
                        <tr data-status="<?= htmlspecialchars($stLower, ENT_QUOTES, 'UTF-8') ?>"
                            data-chan="<?= htmlspecialchars($chLower, ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Order">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($o['product'], 36) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($o['product'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($o['id'] . ' · ' . $o['date'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Channel"><span class="nv-muted"><?= htmlspecialchars($o['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Customer"><span class="nv-muted"><?= htmlspecialchars($o['customer'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Qty" class="is-num"><?= (int) $o['qty'] ?></td>
                            <td data-label="Gross" class="is-num">
                                <strong><?= htmlspecialchars($grossStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($o['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $o['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Net margin" class="is-num" style="color:#0A8F5E"><strong>+<?= htmlspecialchars($marginStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($o['status']) ?>"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end">
                                    <button type="button"
                                        class="nv-btn-ghost"
                                        style="height:30px;padding:0 10px;font-size:12px"
                                        data-mord-detail
                                        data-id="<?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-product="<?= htmlspecialchars($o['product'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-date="<?= htmlspecialchars($o['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-chan="<?= htmlspecialchars($o['channel'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-customer="<?= htmlspecialchars($o['customer'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-qty="<?= (int) $o['qty'] ?>"
                                        data-gross="<?= htmlspecialchars($grossStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-margin="<?= htmlspecialchars($marginStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-ref="<?= htmlspecialchars($o['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-status="<?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?>">
                                        Details
                                    </button>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($o['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($o['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars($o['product'] . ' (x' . $o['qty'] . ')', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-svc="<?= htmlspecialchars('Wholesale ' . $o['channel'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-recipient="<?= htmlspecialchars($o['customer'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars($o['cur'] . ' Business Wallet', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-status="<?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($grossStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['trading'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-usd="<?= number_format((float) $o['usd'], 2, '.', '') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        Receipt
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-mord-empty" hidden>
            <strong>No orders match your filter</strong>
            <span>Try switching status pills or clearing the search box.</span>
        </div>

        <div class="nv-tablefoot" id="nv-mord-foot">
            <span class="nv-tablefoot__info" id="nv-mord-info">Showing 1-8 of <?= $cntAll ?> orders</span>
            <div class="nv-pager" id="nv-mord-pager"></div>
        </div>
    </section>
</div>

<!-- Order Detail Modal -->
<div class="nv-modal" id="nv-mord-modal" hidden>
    <div class="nv-modal__backdrop" data-mord-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mord-mtitle" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close order details" data-mord-close>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat" id="nv-mord-mid">MOR-9104</span>
        <h3 class="nv-modal__title" id="nv-mord-mtitle">Order details</h3>

        <div style="margin-top:14px;display:flex;flex-direction:column;gap:10px;font-size:13px">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Channel</span><strong id="nv-mord-dchan">API</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Timestamp</span><strong id="nv-mord-ddate">Nov 24</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Customer / Target</span><strong id="nv-mord-dcust">-</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Quantity</span><strong id="nv-mord-dqty">1</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Gross amount</span><strong id="nv-mord-dgross">$0.00</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Net margin</span><strong id="nv-mord-dmargin" style="color:#0A8F5E">$0.00</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0"><span class="nv-muted">Provider reference</span><strong id="nv-mord-dref">TXN</strong></div>
        </div>
    </div>
</div>

<script>
(() => {
    const qEl = document.getElementById('nv-mord-q');
    const chEl = document.getElementById('nv-mord-chan');
    const pills = Array.from(document.querySelectorAll('[data-mord-status]'));
    const rows = Array.from(document.querySelectorAll('#nv-mord-table tbody tr'));
    const emptyEl = document.getElementById('nv-mord-empty');
    const footEl = document.getElementById('nv-mord-foot');
    const infoEl = document.getElementById('nv-mord-info');
    const pagerEl = document.getElementById('nv-mord-pager');

    let curStatus = <?= json_encode($initStatus, JSON_HEX_TAG) ?>;
    let curPage = 1;
    const perPage = 8;

    function applyFilter() {
        const q = (qEl.value || '').trim().toLowerCase();
        const ch = chEl.value;
        const matched = rows.filter((tr) => {
            const sOk = curStatus === 'all' || tr.dataset.status === curStatus;
            const cOk = ch === 'all' || tr.dataset.chan === ch;
            const qOk = !q || (tr.dataset.search || '').includes(q);
            return sOk && cOk && qOk;
        });

        const total = matched.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach((tr) => { tr.hidden = true; });
        matched.slice(start, end).forEach((tr) => { tr.hidden = false; });

        emptyEl.hidden = total > 0;
        footEl.hidden = total === 0;
        if (total > 0) {
            infoEl.textContent = `Showing ${start + 1}-${Math.min(end, total)} of ${total} orders`;
            let html = '';
            for (let p = 1; p <= pages; p++) {
                html += `<button type="button" class="nv-pager__btn${p === curPage ? ' is-active' : ''}" data-p="${p}">${p}</button>`;
            }
            pagerEl.innerHTML = html;
            pagerEl.querySelectorAll('[data-p]').forEach((b) => {
                b.addEventListener('click', () => {
                    curPage = parseInt(b.dataset.p, 10) || 1;
                    applyFilter();
                });
            });
        }
    }

    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active');
            p.setAttribute('aria-selected', 'true');
            curStatus = p.dataset.mordStatus;
            curPage = 1;
            applyFilter();
        });
    });
    qEl.addEventListener('input', () => { curPage = 1; applyFilter(); });
    chEl.addEventListener('change', () => { curPage = 1; applyFilter(); });
    applyFilter();

    // Detail modal
    const modal = document.getElementById('nv-mord-modal');
    document.querySelectorAll('[data-mord-detail]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('nv-mord-mid').textContent = btn.dataset.id + ' · ' + btn.dataset.status;
            document.getElementById('nv-mord-mtitle').textContent = btn.dataset.product;
            document.getElementById('nv-mord-dchan').textContent = btn.dataset.chan;
            document.getElementById('nv-mord-ddate').textContent = btn.dataset.date;
            document.getElementById('nv-mord-dcust').textContent = btn.dataset.customer;
            document.getElementById('nv-mord-dqty').textContent = btn.dataset.qty + ' units';
            document.getElementById('nv-mord-dgross').textContent = btn.dataset.gross;
            document.getElementById('nv-mord-dmargin').textContent = '+' + btn.dataset.margin;
            document.getElementById('nv-mord-dref').textContent = btn.dataset.ref;
            modal.hidden = false;
        });
    });
    document.querySelectorAll('[data-mord-close]').forEach((el) => {
        el.addEventListener('click', () => { modal.hidden = true; });
    });
})();
</script>
