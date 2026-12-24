<?php

declare(strict_types=1);
/**
 * Customer Orders Page (app/dashboard/pages/orders.php)
 * Modeled directly after Tostra's customers table layout:
 * - Compact 4-card KPI strip
 * - Flush white card with integrated .nv-tablehead (search, status pills, service filter)
 * - Rich item cell (service icon bubble + bold title + mono Order ID), hover row highlight,
 *   .nv-pill status dots, tabular right-aligned amounts, integrated .nv-tablefoot pager,
 *   and interactive Order Detail modal.
 */

$nvOrders = [
    ['id' => 'ORD-8421', 'item' => 'Amazon Gift Card $50',       'service' => 'Gift cards',       'tone' => 'orange',  'date' => 'Nov 24, 2:14 PM', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'PRV-991042', 'status' => 'Completed', 'usd' => 50.00],
    ['id' => 'ORD-8418', 'item' => 'MTN 5GB Data Bundle',        'service' => 'Mobile data',      'tone' => 'sky',     'date' => 'Nov 23, 6:40 PM', 'recipient' => '+234 803 551 0912',         'method' => 'USD Wallet',       'ref' => 'PRV-990817', 'status' => 'Completed', 'usd' => 8.50],
    ['id' => 'ORD-8412', 'item' => 'Europe Travel eSIM · 10 GB', 'service' => 'eSIM',             'tone' => 'violet',  'date' => 'Nov 22, 11:05 AM','recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'PRV-990411', 'status' => 'Pending',   'usd' => 24.00],
    ['id' => 'ORD-8407', 'item' => 'Steam PC Wallet Code $25',   'service' => 'Gaming',           'tone' => 'blue',    'date' => 'Nov 20, 9:32 PM', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'PRV-989744', 'status' => 'Completed', 'usd' => 25.00],
    ['id' => 'ORD-8401', 'item' => 'Metro Power Prepaid',        'service' => 'Bills',            'tone' => 'teal',    'date' => 'Nov 18, 4:19 PM', 'recipient' => 'Meter 0419-8820-11',        'method' => 'USD Wallet',       'ref' => 'PRV-989210', 'status' => 'Pending',   'usd' => 30.00],
    ['id' => 'ORD-8396', 'item' => 'NordVPN, 1 year licence',    'service' => 'Digital products', 'tone' => 'blue',    'date' => 'Nov 16, 1:08 PM', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'PRV-988632', 'status' => 'Completed', 'usd' => 31.20],
    ['id' => 'ORD-8392', 'item' => 'Netflix Gift Card $30',      'service' => 'Gift cards',       'tone' => 'orange',  'date' => 'Nov 14, 7:55 PM', 'recipient' => 'kofi.m@example.com',        'method' => 'USD Wallet',       'ref' => 'PRV-988190', 'status' => 'Completed', 'usd' => 30.00],
    ['id' => 'ORD-8389', 'item' => 'PlayStation Credit $15',     'service' => 'Gaming',           'tone' => 'blue',    'date' => 'Nov 12, 10:22 AM','recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'PRV-987740', 'status' => 'Cancelled', 'usd' => 15.00],
    ['id' => 'ORD-8384', 'item' => 'Airtel Airtime Top-up',      'service' => 'Airtime',          'tone' => 'emerald', 'date' => 'Nov 10, 3:47 PM', 'recipient' => '+234 802 908 4412',         'method' => 'USD Wallet',       'ref' => 'PRV-987205', 'status' => 'Completed', 'usd' => 10.00],
    ['id' => 'ORD-8379', 'item' => 'Figma Pro, 1 year licence',  'service' => 'Digital products', 'tone' => 'violet',  'date' => 'Nov 08, 5:14 PM', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'PRV-986599', 'status' => 'Completed', 'usd' => 107.10],
    ['id' => 'ORD-8374', 'item' => 'Apple Store Card $25',       'service' => 'Gift cards',       'tone' => 'slate',   'date' => 'Nov 05, 12:30 PM','recipient' => 'ada.okafor@nesvra.example', 'method' => 'Card ending 4417', 'ref' => 'PRV-986121', 'status' => 'Failed',    'usd' => 25.00],
    ['id' => 'ORD-8368', 'item' => 'Spotify Premium, 3 months',  'service' => 'Digital products', 'tone' => 'emerald', 'date' => 'Nov 02, 8:11 AM', 'recipient' => 'ada.okafor@nesvra.example', 'method' => 'USD Wallet',       'ref' => 'PRV-985418', 'status' => 'Completed', 'usd' => 33.00],
];

$totalOrders = count($nvOrders);
$cntCompleted = count(array_filter($nvOrders, static fn($o) => $o['status'] === 'Completed'));
$cntPending = count(array_filter($nvOrders, static fn($o) => $o['status'] === 'Pending'));
$cntFailed = count(array_filter($nvOrders, static fn($o) => $o['status'] === 'Failed'));
$cntCancelled = count(array_filter($nvOrders, static fn($o) => $o['status'] === 'Cancelled'));
$totalSpentUsd = array_sum(array_map(static fn($o) => $o['status'] === 'Completed' ? $o['usd'] : 0, $nvOrders));

$initStatus = strtolower(trim((string) ($_GET['status'] ?? 'all')));
if (!in_array($initStatus, ['all', 'completed', 'pending', 'cancelled', 'failed'], true)) {
    $initStatus = 'all';
}

$statusClass = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    'Failed'    => 'is-bad',
    default     => 'is-info',
};

$serviceSvg = static fn(string $svc): string => match ($svc) {
    'Gift cards'       => '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5" rx="1"/><line x1="12" y1="22" x2="12" y2="7"/>',
    'Gaming'           => '<line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><rect x="2" y="6" width="20" height="12" rx="4"/>',
    'eSIM'             => '<rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M9 9h6v6H9z"/>',
    'Mobile data'      => '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>',
    'Airtime'          => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
    'Bills'            => '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/>',
    default            => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
};

$servicesList = array_values(array_unique(array_column($nvOrders, 'service')));
sort($servicesList);
$isConverted = ($nvActiveCur !== 'USD');
?>

<div class="nv-ov" id="nv-orders-page">

    <!-- Tostra Customers-Style Flush Table Card -->
    <section class="nv-card nv-card--flush">

        <!-- Integrated Table Head Toolbar -->
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-ord-q" placeholder="Search order ID, item or recipient..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-ord-svc" class="nv-mkt-sort" style="height:38px" aria-label="Filter by service">
                    <option value="all">All services</option>
                    <?php foreach ($servicesList as $svc): ?>
                        <option value="<?= htmlspecialchars(strtolower($svc), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($svc, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <a href="index.php?page=marketplace" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>New order</a>
            </div>
        </div>

        <!-- Status Filter Pills Row -->
        <div class="nv-ord-pills" role="tablist" aria-label="Order status filter">
            <?php foreach ([
                ['all',       'All',       $totalOrders],
                ['completed', 'Completed', $cntCompleted],
                ['pending',   'Pending',   $cntPending],
                ['cancelled', 'Cancelled', $cntCancelled],
                ['failed',    'Failed',    $cntFailed],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $initStatus === $k ? ' is-active' : '' ?>"
                    data-ord-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $initStatus === $k ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Tostra Table (Auto-stacks to cards on mobile) -->
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-ord-table">
                <thead>
                    <tr>
                        <th>Order &amp; item</th>
                        <th>Service</th>
                        <th>Recipient</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th aria-label="Open"></th>
                    </tr>
                </thead>
                <tbody id="nv-ord-body">
                    <?php foreach ($nvOrders as $o):
                        $payload = htmlspecialchars(json_encode($o + ['local' => nv_fmt_local((float) $o['usd']), 'usdFmt' => nv_fmt_usd((float) $o['usd'])]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            class="is-click"
                            data-ord-row
                            data-status="<?= htmlspecialchars(strtolower($o['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-svc="<?= htmlspecialchars(strtolower($o['service']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($o['id'] . ' ' . $o['item'] . ' ' . $o['recipient'] . ' ' . $o['ref']), ENT_QUOTES, 'UTF-8') ?>"
                            data-ord-json="<?= $payload ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-<?= htmlspecialchars($o['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $serviceSvg($o['service']) ?></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($o['item'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($o['service'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><span class="nv-ord-recip"><?= htmlspecialchars($o['recipient'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-hide-phone><?= htmlspecialchars($o['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusClass($o['status']) ?>"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $o['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $o['usd']) ?></small><?php endif; ?>
                            </td>
                            <td data-hide-phone style="width:36px;color:var(--nv-muted)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div class="nv-empty" id="nv-ord-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No orders found</b>
            <p>Try clearing your search or switching back to all statuses.</p>
            <button type="button" class="nv-link-pill" id="nv-ord-reset" style="margin-top:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Reset filters</button>
        </div>

        <!-- Integrated Table Footer Pagination -->
        <div class="nv-tablefoot" id="nv-ord-foot">
            <span id="nv-ord-info"></span>
            <div class="nv-pager__btns" id="nv-ord-pager"></div>
        </div>
    </section>

    <!-- Subtle Total Spent Line -->
    <p class="nv-ord-spent-line">
        Total spent with NESVRA: <b><?= nv_fmt_local((float) $totalSpentUsd) ?></b><?= $isConverted ? ' (≈ ' . nv_fmt_usd((float) $totalSpentUsd) . ' USD)' : '' ?> across <?= $cntCompleted ?> completed orders.
    </p>

</div>

<!-- Order Detail Modal -->
<div class="nv-qmodal" id="nv-ord-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-om-title" style="max-width:480px">
        <button type="button" class="nv-qmodal__close" id="nv-om-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
                <span class="nv-pill" id="nv-om-status">Completed</span>
                <span class="nv-mono" id="nv-om-id">ORD-0000</span>
            </div>
            <h2 id="nv-om-title" style="margin:0 0 4px">Order item</h2>
            <p id="nv-om-date" style="margin:0 0 18px;font-size:12.5px;color:var(--nv-muted)"></p>

            <dl class="nv-om-dl">
                <div><dt>Service</dt><dd id="nv-om-svc"></dd></div>
                <div><dt>Recipient</dt><dd id="nv-om-recip"></dd></div>
                <div><dt>Paid with</dt><dd id="nv-om-method"></dd></div>
                <div><dt>Provider ref</dt><dd class="nv-mono" id="nv-om-ref"></dd></div>
                <div><dt>Amount</dt><dd><b id="nv-om-amt"></b></dd></div>
            </dl>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <a href="index.php?page=tickets" class="nv-pbtn nv-pbtn--ghost" style="padding:0 16px">Get help</a>
                <div style="display:flex;gap:8px">
                    <a href="index.php?page=codes" class="nv-pbtn nv-pbtn--ghost" id="nv-om-ctx" style="padding:0 16px">View code</a>
                    <a href="index.php?page=marketplace" class="nv-pbtn nv-pbtn--add" style="padding:0 18px">Reorder</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';
    const rows = Array.from(document.querySelectorAll('[data-ord-row]'));
    const qInput = document.getElementById('nv-ord-q');
    const svcSel = document.getElementById('nv-ord-svc');
    const stBtns = Array.from(document.querySelectorAll('button[data-ord-status]'));
    const tableEl = document.getElementById('nv-ord-table');
    const emptyEl = document.getElementById('nv-ord-empty');
    const footEl = document.getElementById('nv-ord-foot');
    const infoEl = document.getElementById('nv-ord-info');
    const pagerEl = document.getElementById('nv-ord-pager');
    const resetBtn = document.getElementById('nv-ord-reset');

    let curStatus = <?= json_encode($initStatus) ?>;
    let curPage = 1;
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const svc = svcSel.value;
        const matched = rows.filter((r) =>
            (curStatus === 'all' || r.dataset.status === curStatus) &&
            (svc === 'all' || r.dataset.svc === svc) &&
            (!q || r.dataset.q.includes(q))
        );

        const per = perPage();
        const pages = Math.max(1, Math.ceil(matched.length / per));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * per;
        const end = start + per;

        rows.forEach((r) => { r.style.display = 'none'; });
        matched.slice(start, end).forEach((r) => { r.style.display = ''; });

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        if (has) {
            infoEl.innerHTML = `Showing <b>${start + 1}–${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> orders`;
            pagerEl.innerHTML = '';
            {
                const mk = (lbl, page, disabled, active) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'nv-pg' + (active ? ' is-active' : '');
                    b.textContent = lbl;
                    b.disabled = disabled;
                    b.addEventListener('click', () => { curPage = page; render(false); });
                    return b;
                };
                pagerEl.appendChild(mk('Prev', curPage - 1, curPage <= 1, false));
                for (let i = 1; i <= pages; i++) pagerEl.appendChild(mk(String(i), i, false, i === curPage));
                pagerEl.appendChild(mk('Next', curPage + 1, curPage >= pages, false));
            }
        }
    }

    stBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curStatus = b.dataset.ordStatus;
            stBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    svcSel.addEventListener('change', () => render(true));
    window.addEventListener('resize', () => render(false));
    resetBtn.addEventListener('click', () => {
        qInput.value = '';
        svcSel.value = 'all';
        curStatus = 'all';
        stBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });
    render(true);

    /* Order Detail Modal */
    const modal = document.getElementById('nv-ord-modal');
    const stCls = { Completed: 'is-good', Pending: 'is-warn', Failed: 'is-bad', Cancelled: 'is-info' };
    const closeOm = () => { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); };
    document.getElementById('nv-om-close').addEventListener('click', closeOm);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeOm(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeOm(); });

    rows.forEach((r) => {
        r.addEventListener('click', () => {
            try {
                const d = JSON.parse(r.dataset.ordJson);
                const st = document.getElementById('nv-om-status');
                st.textContent = d.status;
                st.className = 'nv-pill ' + (stCls[d.status] || 'is-info');
                document.getElementById('nv-om-id').textContent = d.id;
                document.getElementById('nv-om-title').textContent = d.item;
                document.getElementById('nv-om-date').textContent = d.date;
                document.getElementById('nv-om-svc').textContent = d.service;
                document.getElementById('nv-om-recip').textContent = d.recipient;
                document.getElementById('nv-om-method').textContent = d.method;
                document.getElementById('nv-om-ref').textContent = d.ref;
                document.getElementById('nv-om-amt').textContent = d.local + (d.local !== d.usdFmt ? ` (${d.usdFmt} USD)` : '');

                const ctxBtn = document.getElementById('nv-om-ctx');
                const codeServices = ['Gift cards', 'Gaming', 'Digital products'];
                if (d.status !== 'Completed') {
                    ctxBtn.style.display = 'none';
                } else if (codeServices.includes(d.service)) {
                    ctxBtn.style.display = '';
                    ctxBtn.textContent = 'View code';
                    ctxBtn.href = 'index.php?page=codes';
                } else if (d.service === 'eSIM') {
                    ctxBtn.style.display = '';
                    ctxBtn.textContent = 'Install eSIM';
                    ctxBtn.href = 'index.php?page=esims';
                } else {
                    ctxBtn.style.display = '';
                    ctxBtn.textContent = 'Receipt';
                    ctxBtn.href = 'index.php?page=receipts';
                }

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            } catch (e) {}
        });
    });
})();
</script>
