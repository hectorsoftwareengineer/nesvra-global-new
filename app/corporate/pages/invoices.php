<?php

declare(strict_types=1);
/**
 * Corporate Invoices & Refunds (app/corporate/pages/invoices.php)
 * 2 Tostra underline tabs with ?tab= URL sync:
 *   invoices | refunds
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = $requestedSlug === 'refunds' ? 'refunds' : 'invoices';
}
$activeTab = in_array($rawTab, ['invoices', 'refunds'], true) ? $rawTab : 'invoices';

$curRate  = (float) ($nvCurMeta['rate'] ?? 1);
$curSym   = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec   = (int) ($nvCurMeta['decimals'] ?? 2);
$curCode  = (string) ($nvActiveCur ?? ($nvCurMeta['code'] ?? 'USD'));
$corpName = (string) ($nvCorpProfile['trading'] ?? 'Northstar Trading');

$openDueUsd = 0.0;
$paidUsd    = 0.0;
$overdueCnt = 0;
foreach ($nvCorpInvoices as $inv) {
    $st = strtolower((string) $inv['status']);
    if ($st === 'paid') {
        $paidUsd += (float) $inv['usd'];
    } else {
        $openDueUsd += (float) $inv['usd'];
        if ($st === 'overdue') {
            $overdueCnt++;
        }
    }
}
$pendingRefCnt = count(array_filter($nvCorpRefunds, static fn($r) => strtolower((string) $r['status']) !== 'completed'));
?>
<style>
.nv-cinv-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: var(--nv-gap); margin-bottom: var(--nv-gap); }
@media (max-width: 1024px) { .nv-cinv-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-cinv-kpis { grid-template-columns: minmax(0, 1fr); } }
.nv-cinv-kpi { padding: 18px 20px; border-radius: var(--nv-radius); background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line); display: flex; flex-direction: column; gap: 6px; }
.nv-cinv-kpi__lbl { font-size: 12.5px; font-weight: 500; color: var(--nv-muted); }
.nv-cinv-kpi__val { font-size: 24px; font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink); font-variant-numeric: tabular-nums; line-height: 1.15; }
.nv-cinv-kpi__sub { font-size: 12px; color: var(--nv-muted); }
.nv-cinv-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cinv-filter { height: 38px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card-2); color: var(--nv-ink); font: 500 13px/1 var(--nv-font); outline: 0; }
.nv-cinv-filter:focus { border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }
.nv-cinv-mono { font-family: var(--nv-mono); font-size: 12px; font-weight: 700; color: var(--nv-ink); }
.nv-cinv-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-cinv-dgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 14px 0; }
@media (max-width: 520px) { .nv-cinv-dgrid { grid-template-columns: minmax(0, 1fr); } }
.nv-cinv-kv { padding: 10px 12px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); }
.nv-cinv-kv small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-cinv-kv strong { font-size: 13.5px; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-cinv-sum { padding: 12px 14px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin: 12px 0; font-size: 13px; display: flex; flex-direction: column; gap: 6px; }
.nv-cinv-sum div { display: flex; justify-content: space-between; gap: 10px; }
.nv-cinv-warn { padding: 10px 12px; border-radius: 10px; border: 1px solid rgba(220, 38, 38, 0.35); background: rgba(220, 38, 38, 0.08); color: #DC2626; font-size: 12.5px; font-weight: 600; margin-bottom: 12px; }
.nv-cinv-warn[hidden] { display: none !important; }
.nv-cinv-err { font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 2px; }
.nv-cinv-err[hidden] { display: none !important; }
.nv-cinv-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
</style>

<div class="nv-ov" id="nv-cinv-page">
    <nav class="nv-tabs" role="tablist" aria-label="Corporate invoices navigation">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'invoices' ? ' is-active' : '' ?>" data-cinv-tab="invoices" role="tab" aria-selected="<?= $activeTab === 'invoices' ? 'true' : 'false' ?>">
            Invoices <span class="nv-tabs__badge" id="nv-cinv-icnt"><?= count($nvCorpInvoices) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'refunds' ? ' is-active' : '' ?>" data-cinv-tab="refunds" role="tab" aria-selected="<?= $activeTab === 'refunds' ? 'true' : 'false' ?>">
            Refunds <span class="nv-tabs__badge" id="nv-cinv-rcnt"><?= count($nvCorpRefunds) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Invoices -->
    <div data-cinv-panel="invoices"<?= $activeTab === 'invoices' ? '' : ' hidden' ?>>
        <section class="nv-cinv-kpis" aria-label="Invoice summary">
            <div class="nv-cinv-kpi">
                <span class="nv-cinv-kpi__lbl">Open / due balance</span>
                <b class="nv-cinv-kpi__val" id="nv-cinv-kpi-due"><?= htmlspecialchars(nv_fmt_local($openDueUsd), ENT_QUOTES, 'UTF-8') ?></b>
                <span class="nv-cinv-kpi__sub" id="nv-cinv-kpi-duesub">Awaiting corporate payment</span>
            </div>
            <div class="nv-cinv-kpi">
                <span class="nv-cinv-kpi__lbl">Paid this period</span>
                <b class="nv-cinv-kpi__val" id="nv-cinv-kpi-paid"><?= htmlspecialchars(nv_fmt_local($paidUsd), ENT_QUOTES, 'UTF-8') ?></b>
                <span class="nv-cinv-kpi__sub">Settled invoices with receipts</span>
            </div>
            <div class="nv-cinv-kpi">
                <span class="nv-cinv-kpi__lbl">Overdue invoices</span>
                <b class="nv-cinv-kpi__val" id="nv-cinv-kpi-overdue"><?= $overdueCnt ?></b>
                <span class="nv-cinv-kpi__sub">Past due date</span>
            </div>
            <div class="nv-cinv-kpi">
                <span class="nv-cinv-kpi__lbl">Refunds pending</span>
                <b class="nv-cinv-kpi__val" id="nv-cinv-kpi-ref"><?= $pendingRefCnt ?></b>
                <span class="nv-cinv-kpi__sub">In review or processing</span>
            </div>
        </section>

        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Corporate invoices</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Settle open statements from your multi-currency wallet or download receipts for paid bills.</p>
                </div>
                <div class="nv-tablehead__right nv-cinv-toolbar">
                    <label class="nv-tablehead__search" aria-label="Search invoices">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-cinv-q" placeholder="Search ID, period, description...">
                    </label>
                    <select class="nv-cinv-filter" id="nv-cinv-status" aria-label="Filter invoices by status">
                        <option value="">All statuses</option>
                        <option value="Paid">Paid</option>
                        <option value="Unpaid">Unpaid</option>
                        <option value="Pending">Pending</option>
                        <option value="Overdue">Overdue</option>
                    </select>
                    <button type="button" class="nv-btn-ghost" id="nv-cinv-csv" style="height:38px;padding:0 14px;font-size:12.5px">Export CSV</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cinv-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Period</th>
                            <th>Description</th>
                            <th>Due date</th>
                            <th class="is-num">Amount</th>
                            <th>Status</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cinv-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cinv-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </span>
                <b>No matching invoices</b>
                <p>Try clearing your search term or switching the status filter.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cinv-reset" style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>

    <!-- Tab 2: Refunds -->
    <div data-cinv-panel="refunds"<?= $activeTab === 'refunds' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Refund requests</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Track credits for bounced reward deliveries, duplicate charges, and billing adjustments.</p>
                </div>
                <div class="nv-tablehead__right nv-cinv-toolbar">
                    <select class="nv-cinv-filter" id="nv-cinv-ref-filter" aria-label="Filter refunds by status">
                        <option value="">All statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Completed">Completed</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cinv-ref-open" style="height:38px;padding:0 16px;font-size:13px">+ Request refund</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cinv-ref-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Refund ID</th>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Reason</th>
                            <th class="is-num">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cinv-ref-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cinv-ref-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                </span>
                <b>No refund requests found</b>
                <p>No refund records match the selected status right now.</p>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cinv-ref-open-empty" style="margin-top:8px;height:36px;padding:0 14px;font-size:12.5px">+ Request refund</button>
            </div>
        </section>
    </div>
</div>

<!-- Pay Invoice Modal (#nv-cinv-pay-modal) -->
<div class="nv-modal" id="nv-cinv-pay-modal" hidden>
    <div class="nv-modal__backdrop" data-cinv-pay-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cinv-pm-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cinv-pay-close>&times;</button>
        <span class="nv-modal__cat" id="nv-cinv-pm-id">INV-000</span>
        <h3 class="nv-modal__title" id="nv-cinv-pm-title" style="margin:6px 0 2px">Pay corporate invoice</h3>
        <p class="nv-muted" id="nv-cinv-pm-desc" style="margin:0;font-size:13px">Corporate billing statement</p>

        <div class="nv-cinv-dgrid">
            <div class="nv-cinv-kv"><small>Period</small><strong id="nv-cinv-pm-period">-</strong></div>
            <div class="nv-cinv-kv"><small>Due date</small><strong id="nv-cinv-pm-due">-</strong></div>
            <div class="nv-cinv-kv"><small>Amount due (<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?>)</small><strong id="nv-cinv-pm-amtlocal">-</strong></div>
            <div class="nv-cinv-kv"><small>Amount due (USD base)</small><strong id="nv-cinv-pm-amtusd">-</strong></div>
        </div>

        <div class="nv-field" style="margin-bottom:8px">
            <label class="nv-label" for="nv-cinv-pm-wal">Pay from corporate wallet <span style="color:#DC2626">*</span></label>
            <select class="nv-select" id="nv-cinv-pm-wal"></select>
        </div>

        <div class="nv-cinv-sum">
            <div><span class="nv-muted">Selected wallet balance</span><strong id="nv-cinv-pm-wbal">-</strong></div>
            <div><span class="nv-muted">Wallet debit (native)</span><strong id="nv-cinv-pm-debit">-</strong></div>
            <div><span class="nv-muted">Remaining after payment</span><strong id="nv-cinv-pm-after">-</strong></div>
        </div>

        <div class="nv-cinv-warn" id="nv-cinv-pm-warn" hidden>Insufficient balance in the selected wallet. Choose another currency wallet or fund it first.</div>

        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:14px">
            <button type="button" class="nv-btn-ghost" data-cinv-pay-close style="height:38px;padding:0 14px">Cancel</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cinv-pm-confirm" style="height:38px;padding:0 18px">Confirm payment</button>
        </div>
    </div>
</div>

<!-- Request Refund Modal (#nv-cinv-ref-modal) -->
<div class="nv-modal" id="nv-cinv-ref-modal" hidden>
    <div class="nv-modal__backdrop" data-cinv-ref-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cinv-rm-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cinv-ref-close>&times;</button>
        <span class="nv-modal__cat">Billing dispute</span>
        <h3 class="nv-modal__title" id="nv-cinv-rm-title" style="margin:6px 0 4px">Request a refund</h3>
        <p class="nv-muted" style="margin:0 0 14px;font-size:13px">Submitted requests appear immediately as Pending for finance team review.</p>

        <form id="nv-cinv-ref-form" novalidate style="display:flex;flex-direction:column;gap:13px">
            <div class="nv-field">
                <label class="nv-label" for="nv-cinv-rf-sel">Invoice or reference <span style="color:#DC2626">*</span></label>
                <select class="nv-select" id="nv-cinv-rf-sel"></select>
            </div>

            <div class="nv-field" id="nv-cinv-rf-custom-wrap" hidden>
                <label class="nv-label" for="nv-cinv-rf-custom">Custom reference ID <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="text" id="nv-cinv-rf-custom" placeholder="e.g. DRC-803 or CMP-304" maxlength="40">
                <span class="nv-cinv-err" id="nv-cinv-err-rfref" hidden>Enter a valid reference ID.</span>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cinv-rf-amt">Refund amount (USD base) <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="number" id="nv-cinv-rf-amt" min="0.01" step="0.01" value="100" required>
                    <span class="nv-cinv-sub" id="nv-cinv-rf-preview">Display equiv.: <?= htmlspecialchars(nv_fmt_local(100.0), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="nv-cinv-err" id="nv-cinv-err-rfamt" hidden>Enter an amount greater than 0.</span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cinv-rf-cat">Reason category <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cinv-rf-cat" required>
                        <option value="Bounced / failed delivery">Bounced / failed delivery</option>
                        <option value="Duplicate charge">Duplicate charge</option>
                        <option value="Incorrect amount">Incorrect amount</option>
                        <option value="Cancelled campaign">Cancelled campaign</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="nv-field">
                <label class="nv-label" for="nv-cinv-rf-note">Additional notes <span class="nv-muted" style="font-weight:400">(optional)</span></label>
                <textarea class="nv-textarea" id="nv-cinv-rf-note" rows="3" placeholder="Provide supporting context for the finance team..."></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-cinv-ref-close style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Submit refund request</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate  = <?= json_encode($curRate) ?>;
    const curSym   = <?= json_encode($curSym) ?>;
    const curDec   = <?= json_encode($curDec) ?>;
    const curCode  = <?= json_encode($curCode) ?>;
    const corpName = <?= json_encode($corpName) ?>;

    let wallets  = <?= json_encode($nvCorpWallets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.map((w) => ({
        ...w,
        amount: Number(w.amount || 0),
        rate: Number(w.rate || 1),
        decimals: Number(w.decimals ?? 2),
    }));
    let invoices = <?= json_encode($nvCorpInvoices, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.map((i) => ({
        ...i,
        usd: Number(i.usd || 0),
        paid_method: i.status === 'Paid' ? 'USD Corporate Wallet' : '',
        paid_date: i.status === 'Paid' ? i.due : '',
    }));
    let refunds  = <?= json_encode($nvCorpRefunds, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.map((r) => ({
        ...r,
        usd: Number(r.usd || 0),
    }));

    let currentTab = <?= json_encode($activeTab) ?>;
    let activePayInvId = null;

    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtUsd = (usd) => '$' + Number(usd || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const getWal = (code) => wallets.find((w) => w.code === String(code || '').toUpperCase()) || wallets[0];
    const fmtNative = (amt, code) => {
        const w = getWal(code);
        return String(w.symbol || '$') + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: w.decimals, maximumFractionDigits: w.decimals });
    };
    const todayShort = () => {
        const d = new Date();
        return d.toLocaleString(undefined, { month: 'short' }) + ' ' + String(d.getDate()).padStart(2, '0') + ', ' + d.getFullYear();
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
    const tabs = Array.from(document.querySelectorAll('[data-cinv-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-cinv-panel]'));
    const line = document.querySelector('#nv-cinv-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(key, pushUrl = true) {
        if (!['invoices', 'refunds'].includes(key)) key = 'invoices';
        currentTab = key;
        tabs.forEach((t) => {
            const on = t.dataset.cinvTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.cinvPanel !== key; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'invoices');
            url.searchParams.set('tab', key);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.cinvTab)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-cinv-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    function invBadgeCls(st) {
        if (st === 'Paid') return 'is-good';
        if (st === 'Overdue') return 'is-bad';
        if (st === 'Pending') return 'is-info';
        return 'is-warn';
    }

    function refBadgeCls(st) {
        if (st === 'Completed') return 'is-good';
        if (st === 'Processing') return 'is-info';
        return 'is-warn';
    }

    function matchesStatusFilter(status, filter) {
        if (!filter) return true;
        if (filter === 'Unpaid') return status === 'Unpaid' || status === 'Open';
        return status === filter;
    }

    function syncKpis() {
        let openDue = 0;
        let paidSum = 0;
        let openCnt = 0;
        let overdueCnt = 0;
        invoices.forEach((i) => {
            if (i.status === 'Paid') {
                paidSum += i.usd;
            } else {
                openDue += i.usd;
                openCnt++;
                if (i.status === 'Overdue') overdueCnt++;
            }
        });
        const pendingRefs = refunds.filter((r) => r.status !== 'Completed').length;

        document.getElementById('nv-cinv-kpi-due').textContent = fmtLocal(openDue);
        document.getElementById('nv-cinv-kpi-duesub').textContent = openCnt === 0 ? 'All invoices settled' : `${openCnt} open ${openCnt === 1 ? 'invoice' : 'invoices'} due`;
        document.getElementById('nv-cinv-kpi-paid').textContent = fmtLocal(paidSum);
        document.getElementById('nv-cinv-kpi-overdue').textContent = String(overdueCnt);
        document.getElementById('nv-cinv-kpi-ref').textContent = String(pendingRefs);
        document.getElementById('nv-cinv-icnt').textContent = String(invoices.length);
        document.getElementById('nv-cinv-rcnt').textContent = String(refunds.length);
        const act = document.querySelector('#nv-cinv-page .nv-tabs__item.is-active');
        if (act) requestAnimationFrame(() => moveLine(act));
    }

    function getFilteredInvoices() {
        const q = document.getElementById('nv-cinv-q').value.trim().toLowerCase();
        const st = document.getElementById('nv-cinv-status').value;
        return invoices.filter((i) => {
            if (!matchesStatusFilter(i.status, st)) return false;
            if (q && !`${i.id} ${i.period} ${i.desc} ${i.ref} ${i.status}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }

    function renderInvoices() {
        const rows = getFilteredInvoices();
        const body = document.getElementById('nv-cinv-body');
        const wrap = document.getElementById('nv-cinv-wrap');
        const empty = document.getElementById('nv-cinv-empty');

        if (!rows.length) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            syncKpis();
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;

        body.innerHTML = rows.map((i) => {
            const amtDisp = fmtLocal(i.usd);
            const actionHtml = i.status === 'Paid'
                ? `<button type="button" class="nv-rcp-btn"
                    data-rcp-open="1"
                    data-rcp-inv="${esc(i.id)}"
                    data-rcp-order="${esc(i.ref)}"
                    data-rcp-ref="${esc(i.ref)}"
                    data-rcp-item="${esc(i.desc + ' (' + i.period + ')')}"
                    data-rcp-date="${esc(i.paid_date || i.due)}"
                    data-rcp-method="${esc(i.paid_method || 'Corporate Wallet')}"
                    data-rcp-sub="${esc(amtDisp)}"
                    data-rcp-fee="${esc(fmtLocal(0))}"
                    data-rcp-total="${esc(amtDisp)}"
                    data-rcp-billed="${esc(corpName)}">View receipt</button>`
                : `<button type="button" class="nv-pbtn nv-pbtn--add" data-cinv-pay="${esc(i.id)}" style="height:32px;padding:0 14px;font-size:12px">Pay now</button>`;

            return `<tr>
                <td data-label="Invoice"><span class="nv-cinv-mono">${esc(i.id)}</span><div class="nv-cinv-sub">Ref: ${esc(i.ref)}</div></td>
                <td data-label="Period"><strong>${esc(i.period)}</strong></td>
                <td data-label="Description">${esc(i.desc)}</td>
                <td data-label="Due date">${esc(i.due)}</td>
                <td data-label="Amount" class="is-num"><strong>${esc(amtDisp)}</strong></td>
                <td data-label="Status"><span class="nv-pill ${invBadgeCls(i.status)}">${esc(i.status)}</span></td>
                <td data-label="Action" class="is-num">${actionHtml}</td>
            </tr>`;
        }).join('');

        syncKpis();
        if (window.nvEnhanceReceiptButtons) window.nvEnhanceReceiptButtons(body);
    }

    function renderRefunds() {
        const filter = document.getElementById('nv-cinv-ref-filter').value;
        const rows = refunds.filter((r) => !filter || r.status === filter);
        const body = document.getElementById('nv-cinv-ref-body');
        const wrap = document.getElementById('nv-cinv-ref-wrap');
        const empty = document.getElementById('nv-cinv-ref-empty');

        if (!rows.length) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            syncKpis();
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;

        body.innerHTML = rows.map((r) => `
            <tr>
                <td data-label="Refund ID"><span class="nv-cinv-mono">${esc(r.id)}</span></td>
                <td data-label="Date">${esc(r.date)}</td>
                <td data-label="Reference"><code>${esc(r.ref)}</code></td>
                <td data-label="Reason">${esc(r.reason)}</td>
                <td data-label="Amount" class="is-num"><strong>${esc(fmtLocal(r.usd))}</strong></td>
                <td data-label="Status"><span class="nv-pill ${refBadgeCls(r.status)}">${esc(r.status)}</span></td>
            </tr>
        `).join('');
        syncKpis();
    }

    document.getElementById('nv-cinv-q').addEventListener('input', renderInvoices);
    document.getElementById('nv-cinv-status').addEventListener('change', renderInvoices);
    document.getElementById('nv-cinv-reset').addEventListener('click', () => {
        document.getElementById('nv-cinv-q').value = '';
        document.getElementById('nv-cinv-status').value = '';
        renderInvoices();
    });
    document.getElementById('nv-cinv-ref-filter').addEventListener('change', renderRefunds);

    document.getElementById('nv-cinv-csv').addEventListener('click', () => {
        const rows = getFilteredInvoices();
        if (!rows.length) { toast('No invoices to export for the current filters.', 'warn'); return; }
        const data = [['Invoice ID', 'Reference', 'Period', 'Description', 'Due Date', 'Amount (USD base)', 'Status']];
        rows.forEach((i) => data.push([i.id, i.ref, i.period, i.desc, i.due, i.usd.toFixed(2), i.status]));
        downloadCsv(`nesvra-corporate-invoices-${curCode.toLowerCase()}.csv`, data);
        toast(`Exported ${rows.length} invoice rows to CSV.`, 'good');
    });

    // Pay Invoice Modal (#nv-cinv-pay-modal)
    const payModal = document.getElementById('nv-cinv-pay-modal');
    const payWalSel = document.getElementById('nv-cinv-pm-wal');
    const payConfirm = document.getElementById('nv-cinv-pm-confirm');

    function populatePayWallets() {
        const prev = payWalSel.value || 'USD';
        payWalSel.innerHTML = wallets.map((w) => {
            const wUsd = w.amount / (w.rate || 1);
            return `<option value="${esc(w.code)}">${esc(w.code)} (${esc(fmtNative(w.amount, w.code))} · approx. ${esc(fmtLocal(wUsd))})</option>`;
        }).join('');
        if (wallets.some((w) => w.code === prev)) payWalSel.value = prev;
    }

    function syncPayModalSummary() {
        const inv = invoices.find((x) => x.id === activePayInvId);
        if (!inv) return;
        const w = getWal(payWalSel.value);
        const nativeCost = inv.usd * (w.rate || 1);
        const after = w.amount - nativeCost;
        const sufficient = after >= 0;

        document.getElementById('nv-cinv-pm-wbal').textContent = `${fmtNative(w.amount, w.code)} (${fmtLocal(w.amount / (w.rate || 1))})`;
        document.getElementById('nv-cinv-pm-debit').textContent = fmtNative(nativeCost, w.code);
        const afterEl = document.getElementById('nv-cinv-pm-after');
        const warnEl = document.getElementById('nv-cinv-pm-warn');

        if (sufficient) {
            afterEl.textContent = fmtNative(after, w.code);
            afterEl.style.color = '#0A8F5E';
            warnEl.hidden = true;
            payConfirm.disabled = false;
        } else {
            afterEl.textContent = `Short by ${fmtNative(Math.abs(after), w.code)}`;
            afterEl.style.color = '#DC2626';
            warnEl.hidden = false;
            payConfirm.disabled = true;
        }
    }

    function openPayModal(id) {
        const inv = invoices.find((x) => x.id === id);
        if (!inv || inv.status === 'Paid') return;
        activePayInvId = inv.id;
        document.getElementById('nv-cinv-pm-id').textContent = inv.id;
        document.getElementById('nv-cinv-pm-desc').textContent = inv.desc;
        document.getElementById('nv-cinv-pm-period').textContent = inv.period;
        document.getElementById('nv-cinv-pm-due').textContent = inv.due;
        document.getElementById('nv-cinv-pm-amtlocal').textContent = fmtLocal(inv.usd);
        document.getElementById('nv-cinv-pm-amtusd').textContent = fmtUsd(inv.usd);
        populatePayWallets();
        syncPayModalSummary();
        payModal.hidden = false;
    }

    function closePayModal() { payModal.hidden = true; activePayInvId = null; }
    payWalSel.addEventListener('change', syncPayModalSummary);
    document.querySelectorAll('[data-cinv-pay-close]').forEach((el) => el.addEventListener('click', closePayModal));

    payConfirm.addEventListener('click', () => {
        const inv = invoices.find((x) => x.id === activePayInvId);
        if (!inv || inv.status === 'Paid') return;
        const w = getWal(payWalSel.value);
        const nativeCost = inv.usd * (w.rate || 1);
        if (w.amount < nativeCost) {
            syncPayModalSummary();
            return;
        }
        w.amount = Number((w.amount - nativeCost).toFixed(w.decimals));
        inv.status = 'Paid';
        inv.paid_method = `${w.code} Corporate Wallet`;
        inv.paid_date = todayShort();
        window.nvCorpApi?.dispatch('invoices.pay', {
            invoice_id: inv.id,
            ref: inv.ref,
            wallet_currency: w.code,
            native_amount: nativeCost,
            usd_amount: inv.usd,
            paid_date: inv.paid_date,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        closePayModal();
        renderInvoices();
        toast(`Invoice ${inv.id} paid from ${w.code} wallet (${fmtNative(nativeCost, w.code)}).`, 'good');
    });

    // Request Refund Modal (#nv-cinv-ref-modal)
    const refModal = document.getElementById('nv-cinv-ref-modal');
    const rfSel = document.getElementById('nv-cinv-rf-sel');
    const rfCustomWrap = document.getElementById('nv-cinv-rf-custom-wrap');
    const rfCustom = document.getElementById('nv-cinv-rf-custom');
    const rfAmt = document.getElementById('nv-cinv-rf-amt');
    const rfCat = document.getElementById('nv-cinv-rf-cat');
    const rfNote = document.getElementById('nv-cinv-rf-note');

    function populateRefundRefs() {
        let html = invoices.map((i) => `<option value="${esc(i.id)}" data-usd="${i.usd}">${esc(i.id)} (${esc(i.period)} · ${esc(fmtLocal(i.usd))})</option>`).join('');
        html += '<option value="DRC-803" data-usd="30">DRC-803 (Failed Spotify delivery · ' + esc(fmtLocal(30)) + ')</option>';
        html += '<option value="__custom__" data-usd="">Other reference (enter manually)</option>';
        rfSel.innerHTML = html;
    }

    function syncRefundPreview() {
        const val = Number(rfAmt.value);
        const safe = Number.isFinite(val) && val > 0 ? val : 0;
        document.getElementById('nv-cinv-rf-preview').textContent = `Display equiv.: ${fmtLocal(safe)} (${curCode})`;
    }

    function openRefModal() {
        populateRefundRefs();
        rfCustomWrap.hidden = true;
        rfCustom.value = '';
        rfAmt.value = '100';
        rfCat.selectedIndex = 0;
        rfNote.value = '';
        ['nv-cinv-err-rfref', 'nv-cinv-err-rfamt'].forEach((id) => { document.getElementById(id).hidden = true; });
        rfCustom.classList.remove('nv-cinv-invalid');
        rfAmt.classList.remove('nv-cinv-invalid');
        syncRefundPreview();
        refModal.hidden = false;
    }

    function closeRefModal() { refModal.hidden = true; }
    rfSel.addEventListener('change', () => {
        const isCustom = rfSel.value === '__custom__';
        rfCustomWrap.hidden = !isCustom;
        rfCustom.classList.remove('nv-cinv-invalid');
        document.getElementById('nv-cinv-err-rfref').hidden = true;
        if (!isCustom) {
            const opt = rfSel.options[rfSel.selectedIndex];
            const usd = Number(opt?.dataset?.usd || 0);
            if (usd > 0) rfAmt.value = usd.toFixed(2);
            syncRefundPreview();
        }
    });
    rfAmt.addEventListener('input', () => {
        rfAmt.classList.remove('nv-cinv-invalid');
        document.getElementById('nv-cinv-err-rfamt').hidden = true;
        syncRefundPreview();
    });
    rfCustom.addEventListener('input', () => {
        rfCustom.classList.remove('nv-cinv-invalid');
        document.getElementById('nv-cinv-err-rfref').hidden = true;
    });

    document.getElementById('nv-cinv-ref-open').addEventListener('click', openRefModal);
    document.getElementById('nv-cinv-ref-open-empty').addEventListener('click', openRefModal);
    document.querySelectorAll('[data-cinv-ref-close]').forEach((el) => el.addEventListener('click', closeRefModal));

    document.getElementById('nv-cinv-ref-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const isCustom = rfSel.value === '__custom__';
        const refVal = isCustom ? rfCustom.value.trim() : rfSel.value;
        const amtVal = Number(rfAmt.value);
        let ok = true;

        if (!refVal) {
            rfCustom.classList.add('nv-cinv-invalid');
            document.getElementById('nv-cinv-err-rfref').hidden = false;
            ok = false;
        }
        if (!Number.isFinite(amtVal) || amtVal <= 0) {
            rfAmt.classList.add('nv-cinv-invalid');
            document.getElementById('nv-cinv-err-rfamt').hidden = false;
            ok = false;
        }
        if (!ok) return;

        const maxR = refunds.reduce((mx, r) => {
            const match = /^RFD-(\d+)$/.exec(r.id);
            return match ? Math.max(mx, parseInt(match[1], 10)) : mx;
        }, 502);
        const note = rfNote.value.trim();
        const newRef = {
            id: `RFD-${maxR + 1}`,
            date: todayShort(),
            ref: refVal,
            reason: note ? `${rfCat.value} (${note})` : rfCat.value,
            usd: Math.round(amtVal * 100) / 100,
            status: 'Pending',
        };
        refunds.unshift(newRef);
        window.nvCorpApi?.dispatch('invoices.request_refund', {
            ...newRef,
            category: rfCat.value,
            note,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        closeRefModal();
        renderRefunds();
        toast(`Refund request ${newRef.id} (${fmtLocal(newRef.usd)}) submitted as Pending.`, 'good');
    });

    // Event delegation
    document.getElementById('nv-cinv-page').addEventListener('click', (e) => {
        const payBtn = e.target.closest('[data-cinv-pay]');
        if (payBtn) openPayModal(payBtn.dataset.cinvPay);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!payModal.hidden) closePayModal();
            if (!refModal.hidden) closeRefModal();
        }
    });

    // Initial render
    renderInvoices();
    renderRefunds();
    const initAct = document.querySelector('#nv-cinv-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
