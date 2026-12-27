<?php

declare(strict_types=1);
/**
 * Merchant Invoices & NESVRA Billing (app/merchant/pages/invoices.php)
 * Fixes the core demo's duplicate dataset bug by separating:
 * - Tab 1: Customer invoices (invoices Brightpath Retail sends to customers)
 * - Tab 2: Create invoice (multi-currency line-item builder + live navy preview)
 * - Tab 3: NESVRA billing (platform fee bills from NESVRA to Brightpath Retail)
 */

$tabParam = $_GET['tab'] ?? 'customer';
if ($activeSlug === 'billing' && !isset($_GET['tab'])) {
    $tabParam = 'billing';
}
$activeTab = in_array($tabParam, ['customer', 'create', 'billing'], true) ? $tabParam : 'customer';

$cntAll     = count($nvMerchantInvoices);
$cntPaid    = count(array_filter($nvMerchantInvoices, static fn($i) => $i['status'] === 'Paid'));
$cntSent    = count(array_filter($nvMerchantInvoices, static fn($i) => $i['status'] === 'Sent'));
$cntOverdue = count(array_filter($nvMerchantInvoices, static fn($i) => $i['status'] === 'Overdue'));
$cntDraft   = count(array_filter($nvMerchantInvoices, static fn($i) => $i['status'] === 'Draft'));

$statusCls = static fn(string $s): string => match ($s) {
    'Paid'    => 'is-good',
    'Sent'    => 'is-info',
    'Overdue' => 'is-bad',
    'Due'     => 'is-warn',
    default   => 'is-warn',
};
?>
<div class="nv-ov" id="nv-minv-page-sales">

    <nav class="nv-tabs" role="tablist" aria-label="Invoices and billing sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'customer' ? ' is-active' : '' ?>" data-msinv-tab="customer" role="tab" aria-selected="<?= $activeTab === 'customer' ? 'true' : 'false' ?>">
            Customer invoices <span class="nv-tabs__badge"><?= $cntAll ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'create' ? ' is-active' : '' ?>" data-msinv-tab="create" role="tab" aria-selected="<?= $activeTab === 'create' ? 'true' : 'false' ?>">
            Create invoice
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'billing' ? ' is-active' : '' ?>" data-msinv-tab="billing" role="tab" aria-selected="<?= $activeTab === 'billing' ? 'true' : 'false' ?>">
            NESVRA billing <span class="nv-tabs__badge"><?= count($nvMerchantPlatformBills) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Customer Invoices -->
    <section class="nv-card nv-card--flush" data-msinv-panel="customer"<?= $activeTab === 'customer' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-msinv-q" placeholder="Search invoice ID, customer or email..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" id="nv-msinv-gocreate" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Create invoice</button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Invoice status filter">
            <?php foreach ([
                ['all',     'All',     $cntAll],
                ['paid',    'Paid',    $cntPaid],
                ['sent',    'Sent',    $cntSent],
                ['overdue', 'Overdue', $cntOverdue],
                ['draft',   'Draft',   $cntDraft],
            ] as [$k, $lbl, $cnt]): ?>
                <button type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-msinv-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-msinv-table">
                <thead>
                    <tr>
                        <th>Invoice &amp; Customer</th>
                        <th>Issued / Due</th>
                        <th class="is-num">Items</th>
                        <th class="is-num">Amount</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantInvoices as $inv):
                        $amtStr = nv_fmt_money((float) $inv['amount'], $inv['cur']);
                        $searchStr = strtolower($inv['id'] . ' ' . $inv['customer'] . ' ' . $inv['email'] . ' ' . $inv['cur']);
                    ?>
                        <tr data-status="<?= htmlspecialchars(strtolower($inv['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Invoice">
                                <strong><?= htmlspecialchars($inv['id'] . ' · ' . $inv['customer'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($inv['email'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Dates">
                                <span><?= htmlspecialchars($inv['date'], ENT_QUOTES, 'UTF-8') ?></span>
                                <div class="nv-muted" style="font-size:12px">Due <?= htmlspecialchars($inv['due'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Items" class="is-num"><?= (int) $inv['items_count'] ?></td>
                            <td data-label="Amount" class="is-num">
                                <strong><?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($inv['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $inv['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($inv['status']) ?>"><?= htmlspecialchars($inv['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <?php if ($inv['status'] === 'Paid'): ?>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($inv['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($inv['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars('Invoice ' . $inv['id'] . ' (' . $inv['items_count'] . ' items)', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars('Customer payment (' . $inv['cur'] . ')', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($inv['customer'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                <?php elseif ($inv['status'] === 'Sent' || $inv['status'] === 'Overdue'): ?>
                                    <button type="button" class="nv-btn-ghost nv-msinv-remind" data-inv="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8') ?>" data-email="<?= htmlspecialchars($inv['email'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">
                                        Send reminder
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="nv-btn-ghost nv-msinv-senddraft" data-inv="<?= htmlspecialchars($inv['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">
                                        Send invoice
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-msinv-empty" hidden>
            <strong>No invoices match your filter</strong>
            <span>Try switching status pills or clearing the search box.</span>
        </div>

        <div class="nv-tablefoot" id="nv-msinv-foot">
            <span class="nv-tablefoot__info" id="nv-msinv-info">Showing 1-<?= $cntAll ?> of <?= $cntAll ?> invoices</span>
            <div class="nv-pager" id="nv-msinv-pager"></div>
        </div>
    </section>

    <!-- Tab 2: Create Invoice -->
    <div data-msinv-panel="create"<?= $activeTab === 'create' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">New customer invoice</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Issue a multi-currency invoice billed directly to your client. Funds settle into the matching currency wallet.</p>

                <form id="nv-msinv-cform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-inv">
                        <div>
                            <label class="nv-field__label" for="nv-msinv-cust">Customer</label>
                            <select id="nv-msinv-cust" class="nv-input">
                                <?php foreach ($nvMerchantCustomers as $c): ?>
                                    <option value="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>" data-email="<?= htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($c['name'] . ' (' . $c['email'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-msinv-cur">Currency</label>
                            <select id="nv-msinv-cur" class="nv-input">
                                <option value="USD" data-sym="$">USD</option>
                                <option value="NGN" data-sym="₦">NGN</option>
                                <option value="EUR" data-sym="€">EUR</option>
                                <option value="GBP" data-sym="£">GBP</option>
                                <option value="GHS" data-sym="GH₵">GHS</option>
                                <option value="KES" data-sym="KSh ">KES</option>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-msinv-due">Due date</label>
                            <input type="date" id="nv-msinv-due" class="nv-input" value="2027-01-08" required>
                        </div>
                    </div>

                    <div>
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
                            <label class="nv-field__label" style="margin:0">Line items</label>
                            <button type="button" class="nv-btn-ghost" id="nv-msinv-addline" style="height:30px;padding:0 10px;font-size:12px">+ Add line item</button>
                        </div>
                        <div id="nv-msinv-lines" style="display:flex;flex-direction:column;gap:8px">
                            <div class="nv-msinv-line nv-fgrid-line">
                                <input type="text" class="nv-input nv-li-desc" value="Amazon US Gift Card $50 (Wholesale batch)" placeholder="Item description" required>
                                <input type="number" class="nv-input nv-li-qty" min="1" value="10" required>
                                <input type="number" class="nv-input nv-li-price" min="0" step="0.01" value="50.00" required>
                                <button type="button" class="nv-btn-ghost nv-li-rm" aria-label="Remove line" style="height:38px;padding:0;justify-content:center">&times;</button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="nv-field__label" for="nv-msinv-note">Payment note (optional)</label>
                        <input type="text" id="nv-msinv-note" class="nv-input" placeholder="Thank you for your business. Pay via link or bank transfer.">
                    </div>
                </form>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">LIVE INVOICE PREVIEW</span>
                    <span class="nv-pill is-info">Draft</span>
                </div>
                <div class="nv-muted" style="font-size:12.5px">Billed to</div>
                <strong id="nv-msinv-p-cust" style="display:block;font-size:17px;color:var(--nv-ink);margin-top:2px"><?= htmlspecialchars($nvMerchantCustomers[0]['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <div id="nv-msinv-p-email" class="nv-muted" style="font-size:12.5px"><?= htmlspecialchars($nvMerchantCustomers[0]['email'], ENT_QUOTES, 'UTF-8') ?></div>

                <div class="nv-rcg-navy__dl" style="margin-top:16px">
                    <div><span>Line items</span><b id="nv-msinv-p-cnt">1</b></div>
                    <div><span>Due date</span><b id="nv-msinv-p-due">2027-01-08</b></div>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Total due</small>
                    <b id="nv-msinv-p-total">$500.00</b>
                </div>

                <button type="submit" form="nv-msinv-cform" class="nv-pbtn nv-pbtn--add" style="width:100%;justify-content:center">
                    Send invoice
                </button>
            </section>
        </div>
    </div>

    <!-- Tab 3: NESVRA Platform Billing -->
    <section class="nv-card nv-card--flush" data-msinv-panel="billing"<?= $activeTab === 'billing' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">NESVRA platform billing</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Platform fees, payout rails, and plan statements billed by NESVRA to Brightpath Retail Ltd.</p>
            </div>
            <div class="nv-tablehead__right">
                <a href="index.php?page=pricing&amp;tab=fees" class="nv-btn-ghost" style="height:36px;padding:0 14px;display:inline-flex;align-items:center;font-size:13px">View fee schedule</a>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Statement ID &amp; Period</th>
                        <th>Description</th>
                        <th>Issued</th>
                        <th class="is-num">Amount</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantPlatformBills as $pb):
                        $pbStr = nv_fmt_local((float) $pb['amount']);
                    ?>
                        <tr>
                            <td data-label="Statement">
                                <strong><?= htmlspecialchars($pb['id'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($pb['period'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Description"><?= htmlspecialchars($pb['desc'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Issued"><span class="nv-muted"><?= htmlspecialchars($pb['date'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Amount" class="is-num"><strong><?= htmlspecialchars($pbStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($pb['status']) ?>"><?= htmlspecialchars($pb['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <?php if ($pb['status'] === 'Paid'): ?>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($pb['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($pb['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($pb['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars($pb['desc'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="USD Business Wallet (Auto-debit)"
                                        data-rcp-total="<?= htmlspecialchars($pbStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="nv-pbtn nv-pbtn--add nv-msinv-paybill" data-id="<?= htmlspecialchars($pb['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">Pay now</button>
                                <?php endif; ?>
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
    const tabs = Array.from(document.querySelectorAll('[data-msinv-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-msinv-panel]'));
    const line = document.querySelector('#nv-minv-page-sales .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-minv-page-sales .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.msinvTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.msinvPanel !== target; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.msinvTab)));
    document.getElementById('nv-msinv-gocreate').addEventListener('click', () => switchTab('create'));

    // Customer invoices table filter & pagination
    const qEl = document.getElementById('nv-msinv-q');
    const pills = Array.from(document.querySelectorAll('[data-msinv-status]'));
    const rows = Array.from(document.querySelectorAll('#nv-msinv-table tbody tr'));
    const emptyEl = document.getElementById('nv-msinv-empty');
    const footEl = document.getElementById('nv-msinv-foot');
    const infoEl = document.getElementById('nv-msinv-info');
    const pagerEl = document.getElementById('nv-msinv-pager');

    let curStatus = 'all';
    let curPage = 1;
    const perPage = 8;

    function applyFilter() {
        const q = (qEl.value || '').trim().toLowerCase();
        const matched = rows.filter((tr) => {
            const sOk = curStatus === 'all' || tr.dataset.status === curStatus;
            const qOk = !q || (tr.dataset.search || '').includes(q);
            return sOk && qOk;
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
            infoEl.textContent = `Showing ${start + 1}-${Math.min(end, total)} of ${total} invoices`;
            let html = '';
            for (let p = 1; p <= pages; p++) {
                html += `<button type="button" class="nv-pager__btn${p === curPage ? ' is-active' : ''}" data-p="${p}">${p}</button>`;
            }
            pagerEl.innerHTML = html;
            pagerEl.querySelectorAll('[data-p]').forEach((b) => {
                b.addEventListener('click', () => { curPage = parseInt(b.dataset.p, 10) || 1; applyFilter(); });
            });
        }
    }
    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active');
            p.setAttribute('aria-selected', 'true');
            curStatus = p.dataset.msinvStatus;
            curPage = 1;
            applyFilter();
        });
    });
    qEl.addEventListener('input', () => { curPage = 1; applyFilter(); });
    applyFilter();

    document.querySelectorAll('.nv-msinv-remind').forEach((b) => {
        b.addEventListener('click', () => {
            if (typeof window.nvToast === 'function') window.nvToast(`Reminder sent for ${b.dataset.inv} to ${b.dataset.email}.`);
        });
    });
    document.querySelectorAll('.nv-msinv-senddraft').forEach((b) => {
        b.addEventListener('click', () => {
            if (typeof window.nvToast === 'function') window.nvToast(`Draft invoice ${b.dataset.inv} sent.`);
        });
    });
    document.querySelectorAll('.nv-msinv-paybill').forEach((b) => {
        b.addEventListener('click', () => {
            if (typeof window.nvToast === 'function') window.nvToast(`Platform bill ${b.dataset.id} queued for USD wallet payment.`);
        });
    });

    // Invoice builder
    const custSel = document.getElementById('nv-msinv-cust');
    const curSel  = document.getElementById('nv-msinv-cur');
    const dueEl   = document.getElementById('nv-msinv-due');
    const linesEl = document.getElementById('nv-msinv-lines');

    function recalcBuilder() {
        const custOpt = custSel.options[custSel.selectedIndex];
        const curOpt = curSel.options[curSel.selectedIndex];
        const sym = curOpt.dataset.sym || '$';
        const lineNodes = Array.from(linesEl.querySelectorAll('.nv-msinv-line'));
        let total = 0;
        lineNodes.forEach((row) => {
            const q = Math.max(0, parseFloat(row.querySelector('.nv-li-qty').value) || 0);
            const pr = Math.max(0, parseFloat(row.querySelector('.nv-li-price').value) || 0);
            total += q * pr;
        });
        document.getElementById('nv-msinv-p-cust').textContent = custOpt.value;
        document.getElementById('nv-msinv-p-email').textContent = custOpt.dataset.email || '';
        document.getElementById('nv-msinv-p-cnt').textContent = String(lineNodes.length);
        document.getElementById('nv-msinv-p-due').textContent = dueEl.value || '-';
        document.getElementById('nv-msinv-p-total').textContent = sym + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    linesEl.addEventListener('input', recalcBuilder);
    linesEl.addEventListener('click', (e) => {
        const rm = e.target.closest('.nv-li-rm');
        if (!rm) return;
        const all = linesEl.querySelectorAll('.nv-msinv-line');
        if (all.length > 1) { rm.closest('.nv-msinv-line').remove(); recalcBuilder(); }
    });
    document.getElementById('nv-msinv-addline').addEventListener('click', () => {
        const div = document.createElement('div');
        div.className = 'nv-msinv-line nv-fgrid-line';
        div.innerHTML = '<input type="text" class="nv-input nv-li-desc" placeholder="Item description" required>'
            + '<input type="number" class="nv-input nv-li-qty" min="1" value="1" required>'
            + '<input type="number" class="nv-input nv-li-price" min="0" step="0.01" value="25.00" required>'
            + '<button type="button" class="nv-btn-ghost nv-li-rm" aria-label="Remove line" style="height:38px;padding:0;justify-content:center">&times;</button>';
        linesEl.appendChild(div);
        recalcBuilder();
    });
    custSel.addEventListener('change', recalcBuilder);
    curSel.addEventListener('change', recalcBuilder);
    dueEl.addEventListener('change', recalcBuilder);
    recalcBuilder();

    document.getElementById('nv-msinv-cform').addEventListener('submit', (e) => {
        e.preventDefault();
        const tot = document.getElementById('nv-msinv-p-total').textContent;
        const cust = custSel.value;
        if (typeof window.nvToast === 'function') {
            window.nvToast(`Invoice for ${tot} sent to ${cust}.`);
        }
        switchTab('customer');
    });
})();
</script>
