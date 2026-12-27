<?php

declare(strict_types=1);
/**
 * Corporate Approvals & Purchase Requests (app/corporate/pages/approvals.php)
 * 4 live tabs: Approval inbox | New purchase request | Budget exceptions | Approval history
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = match ($requestedSlug) {
        'request'          => 'request',
        'exceptions'       => 'exceptions',
        'approval-history' => 'history',
        default            => 'inbox',
    };
} elseif ($rawTab === 'approval-history') {
    $rawTab = 'history';
}
$activeTab = in_array($rawTab, ['inbox', 'request', 'exceptions', 'history'], true) ? $rawTab : 'inbox';

$curRate    = (float) ($nvCurMeta['rate'] ?? 1);
$curSym     = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec     = (int) ($nvCurMeta['decimals'] ?? 2);
$curCode    = (string) ($nvActiveCur ?? ($nvCurMeta['code'] ?? 'USD'));
$singleLim  = (float) ($nvCorpProfile['single_approval_usd'] ?? 500.0);
$dualLim    = (float) ($nvCorpProfile['dual_approval_usd'] ?? 5000.0);
$ownerName  = (string) ($nvCorpProfile['owner_name'] ?? 'Adaobi Nnaji');

$walletsHydrated = [];
foreach ($nvCorpWallets as $w) {
    $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
    $wAmt  = (float) ($w['amount'] ?? 0);
    $walletsHydrated[] = [
        'code'     => $wCode,
        'name'     => (string) ($w['name'] ?? $wCode),
        'symbol'   => (string) ($w['symbol'] ?? '$'),
        'amount'   => $wAmt,
        'decimals' => (int) ($w['decimals'] ?? 2),
        'rate'     => (float) ($w['rate'] ?? 1.0),
        'usd_val'  => round(nv_wallet_to_usd($wAmt, $wCode), 2),
    ];
}

$initInboxCnt  = count(array_filter($nvCorpApprovals, static fn($a) => $a['status'] === 'Awaiting approval'));
$initExcCnt    = count(array_filter($nvCorpApprovals, static fn($a) => $a['status'] === 'Awaiting approval' && $a['type'] === 'Budget exception'));
$initHistCnt   = count(array_filter($nvCorpApprovals, static fn($a) => $a['status'] !== 'Awaiting approval'));
?>
<style>
.nv-capr-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-capr-filter { height: 38px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card-2); color: var(--nv-ink); font: 500 13px/1 var(--nv-font); outline: 0; }
.nv-capr-filter:focus { border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }
.nv-capr-bulk { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 10px 22px; background: color-mix(in srgb, var(--nv-accent) 7%, var(--nv-card)); border-top: 1px solid var(--nv-line); border-bottom: 1px solid var(--nv-line); font-size: 13px; }
.nv-capr-bulk[hidden] { display: none !important; }
.nv-capr-bulk__acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-capr-chk { width: 16px; height: 16px; accent-color: var(--nv-accent); cursor: pointer; vertical-align: middle; }
.nv-capr-btn-reject { background: transparent; border: 1px solid rgba(220, 38, 38, 0.35); color: #DC2626; }
.nv-capr-btn-reject:hover { background: rgba(220, 38, 38, 0.08); border-color: #DC2626; }
.nv-capr-dept-meta { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-top: 6px; padding: 9px 12px; border-radius: 10px; background: var(--nv-card-2); border: 1px solid var(--nv-line); font-size: 12px; color: var(--nv-muted); }
.nv-capr-dept-meta strong { color: var(--nv-ink); }
.nv-capr-form-err { font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 2px; }
.nv-capr-form-err[hidden] { display: none !important; }
.nv-capr-is-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
.nv-capr-detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 14px 0; }
@media (max-width: 520px) { .nv-capr-detail-grid { grid-template-columns: minmax(0, 1fr); } }
.nv-capr-kv { padding: 10px 12px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); }
.nv-capr-kv small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-capr-kv strong { font-size: 13.5px; color: var(--nv-ink); word-break: break-word; }
.nv-capr-budget-box { padding: 12px 14px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin-bottom: 14px; font-size: 12.5px; }
.nv-capr-budget-box__row { display: flex; justify-content: space-between; gap: 10px; padding: 3px 0; }
.nv-capr-budget-box.is-over { border-color: rgba(220, 38, 38, 0.35); background: rgba(220, 38, 38, 0.05); }
.nv-capr-note-box { padding: 10px 12px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-card); font-size: 13px; color: var(--nv-ink); margin-bottom: 14px; line-height: 1.45; }
.nv-capr-note-box small { display: block; font-size: 11px; font-weight: 600; color: var(--nv-muted); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.04em; }
.nv-capr-req-id { font-family: var(--nv-mono); font-size: 12px; font-weight: 700; color: var(--nv-ink); }
.nv-capr-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-capr-chkcol { width: 38px; text-align: center; }
.nv-capr-flag { display: inline-flex; align-items: center; gap: 4px; margin-top: 4px; }
.nv-capr-wpill { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px; font-family: var(--nv-mono); font-size: 11px; font-weight: 700; letter-spacing: 0.03em; background: rgba(43, 91, 255, 0.1); color: #2B5BFF; }
.nv-capr-wpill.is-ngn { background: rgba(10, 143, 94, 0.12); color: #0A8F5E; }
.nv-capr-wpill.is-other { background: rgba(123, 92, 250, 0.12); color: #6D4DF2; }
html[data-theme="dark"] .nv-capr-wpill { background: rgba(96, 165, 250, 0.18); color: #93C5FD; }
html[data-theme="dark"] .nv-capr-wpill.is-ngn { background: rgba(52, 211, 153, 0.16); color: #6EE7B7; }
html[data-theme="dark"] .nv-capr-wpill.is-other { background: rgba(167, 139, 250, 0.18); color: #C4B5FD; }
.nv-capr-wwarn { margin-top: 6px; padding: 8px 11px; border-radius: 10px; font-size: 12px; font-weight: 600; border: 1px solid rgba(10, 143, 94, 0.28); background: rgba(10, 143, 94, 0.07); color: #0A8F5E; }
.nv-capr-wwarn.is-short { border-color: rgba(220, 38, 38, 0.35); background: rgba(220, 38, 38, 0.08); color: #DC2626; }
</style>

<div class="nv-ov" id="nv-capr-page">
    <nav class="nv-tabs" role="tablist" aria-label="Corporate approvals navigation">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'inbox' ? ' is-active' : '' ?>" data-capr-tab="inbox" role="tab" aria-selected="<?= $activeTab === 'inbox' ? 'true' : 'false' ?>">
            Approval inbox <span class="nv-tabs__badge" id="nv-capr-icnt"><?= $initInboxCnt ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'request' ? ' is-active' : '' ?>" data-capr-tab="request" role="tab" aria-selected="<?= $activeTab === 'request' ? 'true' : 'false' ?>">
            New purchase request
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'exceptions' ? ' is-active' : '' ?>" data-capr-tab="exceptions" role="tab" aria-selected="<?= $activeTab === 'exceptions' ? 'true' : 'false' ?>">
            Budget exceptions <span class="nv-tabs__badge" id="nv-capr-ecnt"><?= $initExcCnt ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-capr-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Approval history <span class="nv-tabs__badge" id="nv-capr-hcnt"><?= $initHistCnt ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Approval Inbox -->
    <div data-capr-panel="inbox"<?= $activeTab === 'inbox' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Approval inbox</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Review pending purchase requests, enforce thresholds, and approve or reject in bulk.</p>
                </div>
                <div class="nv-tablehead__right nv-capr-toolbar">
                    <label class="nv-tablehead__search" aria-label="Search pending requests">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-capr-inbox-q" placeholder="Search ID, requester, type...">
                    </label>
                    <select class="nv-capr-filter" id="nv-capr-inbox-dept" aria-label="Filter inbox by department">
                        <option value="">All departments</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-capr-go="request" style="height:38px;padding:0 14px;font-size:12.5px">+ New request</button>
                </div>
            </div>

            <div class="nv-capr-bulk" id="nv-capr-inbox-bulk" hidden>
                <span><strong id="nv-capr-inbox-selcnt">0</strong> selected</span>
                <div class="nv-capr-bulk__acts">
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-capr-bulk-act="Approved" data-scope="inbox" style="height:32px;padding:0 13px;font-size:12px">Approve selected</button>
                    <button type="button" class="nv-btn-ghost nv-capr-btn-reject" data-capr-bulk-act="Rejected" data-scope="inbox" style="height:32px;padding:0 13px;font-size:12px">Reject selected</button>
                    <button type="button" class="nv-btn-ghost" data-capr-bulk-clear="inbox" style="height:32px;padding:0 12px;font-size:12px">Clear</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-capr-inbox-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th class="nv-capr-chkcol"><input type="checkbox" class="nv-capr-chk" id="nv-capr-inbox-all" aria-label="Select all visible inbox requests"></th>
                            <th>Request</th>
                            <th>Requester</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Wallet</th>
                            <th class="is-num">Amount</th>
                            <th>Rule</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-capr-inbox-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-capr-inbox-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
                <b id="nv-capr-inbox-empty-title">All caught up</b>
                <p id="nv-capr-inbox-empty-msg">There are no pending approval requests matching your view right now.</p>
                <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;justify-content:center">
                    <button type="button" class="nv-btn-ghost" id="nv-capr-inbox-reset" hidden>Reset filters</button>
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-capr-go="request" style="height:36px;padding:0 14px;font-size:12.5px">Create purchase request</button>
                </div>
            </div>
        </section>
    </div>

    <!-- Tab 2: New Purchase Request -->
    <div data-capr-panel="request"<?= $activeTab === 'request' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">New purchase request</h2>
                        <small class="nv-muted">Submit a department spend request. Governance rules apply automatically in USD base value.</small>
                    </div>
                </div>
                <form id="nv-capr-form" novalidate style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div class="nv-field">
                            <label class="nv-label" for="nv-capr-f-dept">Department <span style="color:#DC2626">*</span></label>
                            <select class="nv-select" id="nv-capr-f-dept" required></select>
                            <span class="nv-capr-form-err" id="nv-capr-err-dept" hidden>Please select a department.</span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-capr-f-type">Product type <span style="color:#DC2626">*</span></label>
                            <select class="nv-select" id="nv-capr-f-type" required>
                                <option value="Bulk gift cards">Bulk gift cards</option>
                                <option value="Bulk airtime">Bulk airtime</option>
                                <option value="Bulk data">Bulk data</option>
                                <option value="Employee rewards">Employee rewards</option>
                                <option value="Software licences">Software licences</option>
                                <option value="Event vouchers">Event vouchers</option>
                            </select>
                            <span class="nv-capr-form-err" id="nv-capr-err-type" hidden>Please select a product type.</span>
                        </div>
                    </div>

                    <div class="nv-capr-dept-meta" id="nv-capr-dept-meta">
                        <span>Cost centre: <strong id="nv-capr-meta-cc">-</strong></span>
                        <span>Monthly budget: <strong id="nv-capr-meta-bud">-</strong></span>
                        <span>Remaining budget: <strong id="nv-capr-meta-rem">-</strong></span>
                    </div>

                    <div class="nv-fgrid-2">
                        <div class="nv-field">
                            <label class="nv-label" for="nv-capr-f-qty">Recipients count <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="number" id="nv-capr-f-qty" min="1" step="1" value="10" placeholder="e.g. 25" required>
                            <span class="nv-capr-form-err" id="nv-capr-err-qty" hidden>Enter at least 1 recipient.</span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-capr-f-unit">Value per recipient (USD base) <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="number" id="nv-capr-f-unit" min="0.01" step="0.01" value="50" placeholder="e.g. 50.00" required>
                            <span class="nv-capr-form-err" id="nv-capr-err-unit" hidden>Enter a value greater than 0.</span>
                        </div>
                    </div>

                    <div class="nv-field">
                        <label class="nv-label" for="nv-capr-wallet">Pay from / Billing wallet <span style="color:#DC2626">*</span></label>
                        <select class="nv-select" id="nv-capr-wallet" required></select>
                        <div class="nv-capr-wwarn" id="nv-capr-wallet-warn" role="status"></div>
                    </div>

                    <div class="nv-field">
                        <label class="nv-label" for="nv-capr-f-requester">Requester <span style="color:#DC2626">*</span></label>
                        <input class="nv-input" type="text" id="nv-capr-f-requester" value="<?= htmlspecialchars($ownerName, ENT_QUOTES, 'UTF-8') ?>" placeholder="Full name" required>
                        <span class="nv-capr-form-err" id="nv-capr-err-requester" hidden>Requester name is required.</span>
                    </div>

                    <div class="nv-field">
                        <label class="nv-label" for="nv-capr-f-reason">Business reason <span style="color:#DC2626">*</span></label>
                        <textarea class="nv-textarea" id="nv-capr-f-reason" rows="3" placeholder="Explain who is receiving this reward and why it is needed..." required></textarea>
                        <span class="nv-capr-form-err" id="nv-capr-err-reason" hidden>Please provide a business reason.</span>
                    </div>

                    <div class="nv-footnote" style="margin-top:2px">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span>Thresholds: below <strong><?= nv_fmt_local($singleLim) ?></strong> auto-approves; below <strong><?= nv_fmt_local($dualLim) ?></strong> needs 1 approver; <strong><?= nv_fmt_local($dualLim) ?>+</strong> needs 2 approvers. Over-budget requests are flagged as <strong>Budget exception</strong>.</span>
                    </div>
                </form>
            </section>

            <aside class="nv-rcg-navy" aria-label="Purchase request live summary">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">REQUEST SUMMARY</span>
                    <span class="nv-pill is-good" id="nv-capr-sum-badge">Auto-approved</span>
                </div>

                <div class="nv-rcg-navy__hero">
                    <small>Estimated total (<?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?> display)</small>
                    <b id="nv-capr-sum-total"><?= nv_fmt_local(500.0) ?></b>
                    <span id="nv-capr-sum-usd">USD base: $500.00</span>
                </div>

                <div id="nv-capr-sum-exc-wrap" hidden style="margin-bottom:14px">
                    <span class="nv-pill is-bad" style="width:100%;justify-content:center;padding:7px 12px">Budget exception: exceeds remaining dept budget</span>
                </div>

                <div class="nv-rcg-navy__dl">
                    <div><span>Department</span><b id="nv-capr-sum-dept">-</b></div>
                    <div><span>Cost centre</span><b id="nv-capr-sum-cc">-</b></div>
                    <div><span>Billing wallet</span><b id="nv-capr-sum-wallet">-</b></div>
                    <div><span>Native debit</span><b id="nv-capr-sum-debit">-</b></div>
                    <div><span>Product</span><b id="nv-capr-sum-type">Bulk gift cards</b></div>
                    <div><span>Breakdown</span><b id="nv-capr-sum-break">10 x $50.00</b></div>
                    <div><span>Dept remaining</span><b id="nv-capr-sum-rem">-</b></div>
                    <div><span>After request</span><b id="nv-capr-sum-after">-</b></div>
                    <div><span>Approval rule</span><b id="nv-capr-sum-rule">Needs 1 approver</b></div>
                </div>

                <button type="submit" form="nv-capr-form" class="nv-pbtn nv-pbtn--add" id="nv-capr-submit" style="width:100%">Submit purchase request</button>
                <button type="button" class="nv-btn-ghost" id="nv-capr-form-reset" style="width:100%;margin-top:8px;height:38px">Reset form</button>
            </aside>
        </div>
    </div>

    <!-- Tab 3: Budget Exceptions -->
    <div data-capr-panel="exceptions"<?= $activeTab === 'exceptions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Budget exceptions</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Requests flagged as over remaining department budget or submitted as budget exceptions.</p>
                </div>
                <div class="nv-tablehead__right nv-capr-toolbar">
                    <label class="nv-tablehead__search" aria-label="Search budget exceptions">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-capr-exc-q" placeholder="Search exception, requester...">
                    </label>
                    <select class="nv-capr-filter" id="nv-capr-exc-dept" aria-label="Filter exceptions by department">
                        <option value="">All departments</option>
                    </select>
                </div>
            </div>

            <div class="nv-capr-bulk" id="nv-capr-exc-bulk" hidden>
                <span><strong id="nv-capr-exc-selcnt">0</strong> selected</span>
                <div class="nv-capr-bulk__acts">
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-capr-bulk-act="Approved" data-scope="exceptions" style="height:32px;padding:0 13px;font-size:12px">Approve selected</button>
                    <button type="button" class="nv-btn-ghost nv-capr-btn-reject" data-capr-bulk-act="Rejected" data-scope="exceptions" style="height:32px;padding:0 13px;font-size:12px">Reject selected</button>
                    <button type="button" class="nv-btn-ghost" data-capr-bulk-clear="exceptions" style="height:32px;padding:0 12px;font-size:12px">Clear</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-capr-exc-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th class="nv-capr-chkcol"><input type="checkbox" class="nv-capr-chk" id="nv-capr-exc-all" aria-label="Select all visible exception requests"></th>
                            <th>Request</th>
                            <th>Requester</th>
                            <th>Department</th>
                            <th>Reason</th>
                            <th>Wallet</th>
                            <th class="is-num">Amount</th>
                            <th>Rule</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-capr-exc-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-capr-exc-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <b id="nv-capr-exc-empty-title">No pending budget exceptions</b>
                <p id="nv-capr-exc-empty-msg">All departments are operating within their approved budgets right now.</p>
                <button type="button" class="nv-btn-ghost" id="nv-capr-exc-reset" hidden style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>

    <!-- Tab 4: Approval History -->
    <div data-capr-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Approval history</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Completed approvals, auto-approvals, and rejected requests with decision notes.</p>
                </div>
                <div class="nv-tablehead__right nv-capr-toolbar">
                    <label class="nv-tablehead__search" aria-label="Search approval history">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-capr-hist-q" placeholder="Search ID, requester, note...">
                    </label>
                    <select class="nv-capr-filter" id="nv-capr-hist-dept" aria-label="Filter history by department">
                        <option value="">All departments</option>
                    </select>
                    <select class="nv-capr-filter" id="nv-capr-hist-status" aria-label="Filter history by status">
                        <option value="">All decisions</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-capr-hist-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>Requester</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Wallet</th>
                            <th class="is-num">Amount</th>
                            <th>Rule</th>
                            <th>Decision</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-capr-hist-body"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-capr-hist-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                </span>
                <b>No matching history records</b>
                <p>Try adjusting your search or filter selections.</p>
                <button type="button" class="nv-btn-ghost" id="nv-capr-hist-reset" style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>
</div>

<!-- Review / Detail Modal -->
<div class="nv-modal" id="nv-capr-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-capr-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-capr-md-title" style="max-width:540px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-capr-close>&times;</button>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
            <span class="nv-modal__cat" id="nv-capr-md-id">APR-0000</span>
            <span class="nv-pill" id="nv-capr-md-status">Awaiting approval</span>
            <span class="nv-pill is-info" id="nv-capr-md-rule">Single approver</span>
            <span class="nv-pill is-bad" id="nv-capr-md-exc" hidden>Budget exception</span>
        </div>
        <h3 class="nv-modal__title" id="nv-capr-md-title" style="margin:4px 0 2px">Request details</h3>
        <p class="nv-muted" id="nv-capr-md-sub" style="margin:0;font-size:12.5px">Submitted date</p>

        <div class="nv-capr-detail-grid">
            <div class="nv-capr-kv"><small>Requester</small><strong id="nv-capr-md-req">-</strong></div>
            <div class="nv-capr-kv"><small>Department</small><strong id="nv-capr-md-dept">-</strong></div>
            <div class="nv-capr-kv"><small>Request amount</small><strong id="nv-capr-md-amt">-</strong></div>
            <div class="nv-capr-kv"><small>Product type</small><strong id="nv-capr-md-type">-</strong></div>
        </div>

        <div class="nv-capr-budget-box" id="nv-capr-md-budbox">
            <div class="nv-capr-budget-box__row">
                <span class="nv-muted">Department monthly budget</span>
                <strong id="nv-capr-md-budtot">-</strong>
            </div>
            <div class="nv-capr-budget-box__row">
                <span class="nv-muted">Remaining before this request</span>
                <strong id="nv-capr-md-budrem">-</strong>
            </div>
            <div class="nv-capr-budget-box__row">
                <span class="nv-muted" id="nv-capr-md-budproj-lbl">Projected remaining after approval</span>
                <strong id="nv-capr-md-budproj">-</strong>
            </div>
        </div>

        <div class="nv-capr-note-box">
            <small>Business reason / request note</small>
            <span id="nv-capr-md-note">-</span>
        </div>

        <div id="nv-capr-md-decision-wrap">
            <div class="nv-field" style="margin-bottom:12px">
                <label class="nv-label" for="nv-capr-dtl-wallet">Pay from / Billing wallet</label>
                <select class="nv-select" id="nv-capr-dtl-wallet"></select>
                <div class="nv-capr-wwarn" id="nv-capr-dtl-wallet-warn" role="status"></div>
            </div>
            <div class="nv-field" style="margin-bottom:16px">
                <label class="nv-label" for="nv-capr-md-dnote">Decision note <span class="nv-muted" style="font-weight:400">(optional)</span></label>
                <textarea class="nv-textarea" id="nv-capr-md-dnote" rows="2" placeholder="Add context for the requester and audit log..."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap">
                <button type="button" class="nv-btn-ghost" data-capr-close style="height:38px;padding:0 14px">Cancel</button>
                <button type="button" class="nv-btn-ghost nv-capr-btn-reject" id="nv-capr-md-reject" style="height:38px;padding:0 16px">Reject</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-capr-md-approve" style="height:38px;padding:0 18px">Approve</button>
            </div>
        </div>

        <div id="nv-capr-md-decided-wrap" hidden>
            <div class="nv-capr-note-box" style="background:var(--nv-card-2)">
                <small id="nv-capr-md-decided-meta">Decision recorded</small>
                <span id="nv-capr-md-decided-note">-</span>
            </div>
            <div style="display:flex;justify-content:flex-end">
                <button type="button" class="nv-btn-ghost" data-capr-close style="height:38px;padding:0 16px">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate       = <?= json_encode($curRate) ?>;
    const curSym        = <?= json_encode($curSym) ?>;
    const curDec        = <?= json_encode($curDec) ?>;
    const singleLim     = <?= json_encode($singleLim) ?>;
    const dualLim       = <?= json_encode($dualLim) ?>;
    const ownerName     = <?= json_encode($ownerName) ?>;
    const defaultWallet = <?= json_encode($nvCorpDefaultWallet) ?>;
    const wallets       = <?= json_encode($walletsHydrated, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const deptsData     = <?= json_encode($nvCorpDepartments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const seedReqs      = <?= json_encode($nvCorpApprovals, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtUsd = (usd) => '$' + Number(usd || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const getWallet = (code) => wallets.find((w) => w.code === String(code || '').toUpperCase()) || wallets[0];
    const fmtNative = (amt, code) => {
        const w = getWallet(code);
        const dec = w ? Number(w.decimals || 0) : 2;
        const sym = w ? w.symbol : '$';
        return sym + Math.abs(Number(amt || 0)).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const nativeDebitFor = (usd, code) => {
        const w = getWallet(code);
        const rate = w ? Number(w.rate || 1) : 1;
        const dec  = w ? Number(w.decimals || 0) : 2;
        return Math.round(Number(usd || 0) * rate * Math.pow(10, dec)) / Math.pow(10, dec);
    };
    const walletPillCls = (code) => {
        const c = String(code || '').toUpperCase();
        if (c === 'NGN') return ' is-ngn';
        if (c === 'USD') return '';
        return ' is-other';
    };
    const walletOptionLabel = (w) => `${w.code} (${w.name}) - ${fmtNative(w.amount, w.code)} (${fmtUsd(w.usd_val)} equiv.)`;

    const nowStamp = () => {
        const d = new Date();
        const mo = d.toLocaleString(undefined, { month: 'short' });
        const day = d.getDate();
        const tm = d.toLocaleString(undefined, { hour: 'numeric', minute: '2-digit' });
        return `${mo} ${day}, ${tm}`;
    };

    const deptByName = (name) => deptsData.find((d) => d.name === name) || null;
    const deptRemaining = (d) => d ? (Number(d.budget_usd) - Number(d.spent_usd)) : 0;

    let requests = seedReqs.map((r) => ({
        id: r.id,
        date: r.date,
        requester: r.requester,
        dept: r.dept,
        type: r.type,
        usd: Number(r.usd || 0),
        wallet_cur: String(r.wallet_cur || defaultWallet).toUpperCase(),
        rule: r.rule,
        status: r.status,
        note: r.note || '',
        is_exception: r.type === 'Budget exception',
        decision_note: r.status === 'Rejected' ? (r.note || 'Rejected by approver') : (r.status === 'Approved' ? (r.rule === 'Auto-approved' ? 'Below single-approver threshold.' : 'Approved in line with corporate policy.') : ''),
        decided_at: r.status !== 'Awaiting approval' ? r.date : '',
        decided_by: r.status !== 'Awaiting approval' ? (r.rule === 'Auto-approved' ? 'Policy engine' : ownerName) : '',
        recipients: null,
        unit_usd: null,
    }));

    const selected = { inbox: new Set(), exceptions: new Set() };
    let currentTab = <?= json_encode($activeTab) ?>;
    let activeModalId = null;

    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };

    // Populate department selects
    ['nv-capr-inbox-dept', 'nv-capr-exc-dept', 'nv-capr-hist-dept'].forEach((id) => {
        const sel = document.getElementById(id);
        if (!sel) return;
        deptsData.forEach((d) => {
            const opt = document.createElement('option');
            opt.value = d.name;
            opt.textContent = d.name;
            sel.appendChild(opt);
        });
    });

    const formDept = document.getElementById('nv-capr-f-dept');
    deptsData.forEach((d) => {
        const opt = document.createElement('option');
        opt.value = d.name;
        opt.textContent = `${d.name} (${d.cc})`;
        formDept.appendChild(opt);
    });

    // Populate wallet selects
    const formWallet = document.getElementById('nv-capr-wallet');
    const dtlWallet  = document.getElementById('nv-capr-dtl-wallet');

    function populateWalletSelect(sel, preferredCode) {
        if (!sel) return;
        sel.innerHTML = wallets.map((w) => `<option value="${esc(w.code)}">${esc(walletOptionLabel(w))}</option>`).join('');
        const target = wallets.some((w) => w.code === preferredCode) ? preferredCode : defaultWallet;
        sel.value = target;
    }

    function refreshAllWalletSelects() {
        const curForm = formWallet.value || defaultWallet;
        populateWalletSelect(formWallet, curForm);
        if (dtlWallet && !modal.hidden) {
            const curDtl = dtlWallet.value || defaultWallet;
            populateWalletSelect(dtlWallet, curDtl);
        }
    }

    // Sliding tabs
    const tabs = Array.from(document.querySelectorAll('[data-capr-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-capr-panel]'));
    const line = document.querySelector('#nv-capr-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(tabKey, pushUrl = true) {
        if (!['inbox', 'request', 'exceptions', 'history'].includes(tabKey)) tabKey = 'inbox';
        currentTab = tabKey;
        tabs.forEach((t) => {
            const on = t.dataset.caprTab === tabKey;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.caprPanel !== tabKey; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'approvals');
            url.searchParams.set('tab', tabKey);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.caprTab)));
    document.querySelectorAll('[data-capr-go]').forEach((b) => b.addEventListener('click', () => setTab(b.dataset.caprGo)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-capr-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    function ruleBadgeCls(rule) {
        if (rule === 'Dual approval' || rule === 'Needs 2 approvers') return 'is-warn';
        if (rule === 'Auto-approved') return 'is-good';
        if (rule === 'Rejected') return 'is-bad';
        return 'is-info';
    }

    function statusBadgeCls(status) {
        if (status === 'Approved') return 'is-good';
        if (status === 'Rejected') return 'is-bad';
        return 'is-warn';
    }

    function getFiltered(scope) {
        if (scope === 'inbox') {
            const q = document.getElementById('nv-capr-inbox-q').value.trim().toLowerCase();
            const dp = document.getElementById('nv-capr-inbox-dept').value;
            return requests.filter((r) => {
                if (r.status !== 'Awaiting approval') return false;
                if (dp && r.dept !== dp) return false;
                if (q && !`${r.id} ${r.requester} ${r.dept} ${r.type} ${r.note} ${r.rule} ${r.wallet_cur}`.toLowerCase().includes(q)) return false;
                return true;
            });
        }
        if (scope === 'exceptions') {
            const q = document.getElementById('nv-capr-exc-q').value.trim().toLowerCase();
            const dp = document.getElementById('nv-capr-exc-dept').value;
            return requests.filter((r) => {
                if (r.status !== 'Awaiting approval' || !r.is_exception) return false;
                if (dp && r.dept !== dp) return false;
                if (q && !`${r.id} ${r.requester} ${r.dept} ${r.type} ${r.note} ${r.wallet_cur}`.toLowerCase().includes(q)) return false;
                return true;
            });
        }
        const q = document.getElementById('nv-capr-hist-q').value.trim().toLowerCase();
        const dp = document.getElementById('nv-capr-hist-dept').value;
        const st = document.getElementById('nv-capr-hist-status').value;
        return requests.filter((r) => {
            if (r.status === 'Awaiting approval') return false;
            if (dp && r.dept !== dp) return false;
            if (st && r.status !== st) return false;
            if (q && !`${r.id} ${r.requester} ${r.dept} ${r.type} ${r.note} ${r.decision_note} ${r.wallet_cur}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }

    function syncCounters() {
        const ic = requests.filter((r) => r.status === 'Awaiting approval').length;
        const ec = requests.filter((r) => r.status === 'Awaiting approval' && r.is_exception).length;
        const hc = requests.filter((r) => r.status !== 'Awaiting approval').length;
        document.getElementById('nv-capr-icnt').textContent = String(ic);
        document.getElementById('nv-capr-ecnt').textContent = String(ec);
        document.getElementById('nv-capr-hcnt').textContent = String(hc);
        const act = document.querySelector('#nv-capr-page .nv-tabs__item.is-active');
        if (act) requestAnimationFrame(() => moveLine(act));
    }

    function syncBulkBar(scope, rows) {
        const set = selected[scope];
        for (const id of Array.from(set)) {
            const req = requests.find((r) => r.id === id);
            if (!req || req.status !== 'Awaiting approval' || (scope === 'exceptions' && !req.is_exception)) {
                set.delete(id);
            }
        }
        const bar = document.getElementById(`nv-capr-${scope === 'inbox' ? 'inbox' : 'exc'}-bulk`);
        const cnt = document.getElementById(`nv-capr-${scope === 'inbox' ? 'inbox' : 'exc'}-selcnt`);
        const all = document.getElementById(`nv-capr-${scope === 'inbox' ? 'inbox' : 'exc'}-all`);
        bar.hidden = set.size === 0;
        cnt.textContent = String(set.size);
        if (all) {
            const visIds = rows.map((r) => r.id);
            const checkedVis = visIds.filter((id) => set.has(id)).length;
            all.checked = visIds.length > 0 && checkedVis === visIds.length;
            all.indeterminate = checkedVis > 0 && checkedVis < visIds.length;
            all.disabled = visIds.length === 0;
        }
    }

    function renderInbox() {
        const totalPending = requests.filter((r) => r.status === 'Awaiting approval').length;
        const rows = getFiltered('inbox');
        const body = document.getElementById('nv-capr-inbox-body');
        const wrap = document.getElementById('nv-capr-inbox-wrap');
        const empty = document.getElementById('nv-capr-inbox-empty');
        const resetBtn = document.getElementById('nv-capr-inbox-reset');
        const hasFilter = document.getElementById('nv-capr-inbox-q').value.trim() !== '' || document.getElementById('nv-capr-inbox-dept').value !== '';

        if (rows.length === 0) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            document.getElementById('nv-capr-inbox-empty-title').textContent = totalPending === 0 ? 'All caught up' : 'No matching requests';
            document.getElementById('nv-capr-inbox-empty-msg').textContent = totalPending === 0
                ? 'Every purchase request has been reviewed. Create a new request anytime.'
                : 'No pending requests match your current search or department filter.';
            resetBtn.hidden = !hasFilter;
        } else {
            wrap.hidden = false;
            empty.hidden = true;
            body.innerHTML = rows.map((r) => {
                const chk = selected.inbox.has(r.id) ? ' checked' : '';
                const d = deptByName(r.dept);
                const excTag = r.is_exception ? '<div class="nv-capr-flag"><span class="nv-pill is-bad" style="font-size:10.5px;padding:2px 7px">Budget exception</span></div>' : '';
                return `<tr>
                    <td class="nv-capr-chkcol" data-label="Select"><input type="checkbox" class="nv-capr-chk" data-capr-chk="inbox" data-id="${esc(r.id)}"${chk} aria-label="Select ${esc(r.id)}"></td>
                    <td data-label="Request"><span class="nv-capr-req-id">${esc(r.id)}</span><div class="nv-capr-sub">${esc(r.date)}</div></td>
                    <td data-label="Requester"><strong>${esc(r.requester)}</strong></td>
                    <td data-label="Department">${esc(r.dept)}${d ? `<div class="nv-capr-sub">${esc(d.cc)}</div>` : ''}</td>
                    <td data-label="Type"><strong>${esc(r.type)}</strong>${excTag}</td>
                    <td data-label="Wallet"><span class="nv-capr-wpill${walletPillCls(r.wallet_cur)}">${esc(r.wallet_cur)}</span></td>
                    <td data-label="Amount" class="is-num"><strong>${fmtLocal(r.usd)}</strong></td>
                    <td data-label="Rule"><span class="nv-pill ${ruleBadgeCls(r.rule)}">${esc(r.rule)}</span></td>
                    <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-capr-review="${esc(r.id)}" style="height:32px;padding:0 12px;font-size:12px">Review</button></td>
                </tr>`;
            }).join('');
        }
        syncBulkBar('inbox', rows);
    }

    function renderExceptions() {
        const totalExc = requests.filter((r) => r.status === 'Awaiting approval' && r.is_exception).length;
        const rows = getFiltered('exceptions');
        const body = document.getElementById('nv-capr-exc-body');
        const wrap = document.getElementById('nv-capr-exc-wrap');
        const empty = document.getElementById('nv-capr-exc-empty');
        const resetBtn = document.getElementById('nv-capr-exc-reset');
        const hasFilter = document.getElementById('nv-capr-exc-q').value.trim() !== '' || document.getElementById('nv-capr-exc-dept').value !== '';

        if (rows.length === 0) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            document.getElementById('nv-capr-exc-empty-title').textContent = totalExc === 0 ? 'No pending budget exceptions' : 'No matching exceptions';
            document.getElementById('nv-capr-exc-empty-msg').textContent = totalExc === 0
                ? 'All departments are operating within their approved budgets right now.'
                : 'No pending exception requests match your search or department filter.';
            resetBtn.hidden = !hasFilter;
        } else {
            wrap.hidden = false;
            empty.hidden = true;
            body.innerHTML = rows.map((r) => {
                const chk = selected.exceptions.has(r.id) ? ' checked' : '';
                const d = deptByName(r.dept);
                const rem = deptRemaining(d);
                return `<tr>
                    <td class="nv-capr-chkcol" data-label="Select"><input type="checkbox" class="nv-capr-chk" data-capr-chk="exceptions" data-id="${esc(r.id)}"${chk} aria-label="Select ${esc(r.id)}"></td>
                    <td data-label="Request"><span class="nv-capr-req-id">${esc(r.id)}</span><div class="nv-capr-sub">${esc(r.date)}</div></td>
                    <td data-label="Requester"><strong>${esc(r.requester)}</strong></td>
                    <td data-label="Department">${esc(r.dept)}<div class="nv-capr-sub">Rem: ${fmtLocal(rem)}</div></td>
                    <td data-label="Reason"><span class="nv-muted" style="font-size:12.5px">${esc(r.note || 'Budget exception flagged')}</span></td>
                    <td data-label="Wallet"><span class="nv-capr-wpill${walletPillCls(r.wallet_cur)}">${esc(r.wallet_cur)}</span></td>
                    <td data-label="Amount" class="is-num"><strong style="color:#DC2626">${fmtLocal(r.usd)}</strong></td>
                    <td data-label="Rule"><span class="nv-pill is-bad">Exception</span></td>
                    <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-capr-review="${esc(r.id)}" style="height:32px;padding:0 12px;font-size:12px">Review</button></td>
                </tr>`;
            }).join('');
        }
        syncBulkBar('exceptions', rows);
    }

    function renderHistory() {
        const rows = getFiltered('history');
        const body = document.getElementById('nv-capr-hist-body');
        const wrap = document.getElementById('nv-capr-hist-wrap');
        const empty = document.getElementById('nv-capr-hist-empty');
        if (rows.length === 0) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;
        body.innerHTML = rows.map((r) => {
            const noteShort = r.decision_note ? `<div class="nv-capr-sub" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${esc(r.decision_note)}">${esc(r.decision_note)}</div>` : '';
            return `<tr>
                <td data-label="Request"><span class="nv-capr-req-id">${esc(r.id)}</span><div class="nv-capr-sub">${esc(r.date)}</div></td>
                <td data-label="Requester"><strong>${esc(r.requester)}</strong></td>
                <td data-label="Department">${esc(r.dept)}</td>
                <td data-label="Type">${esc(r.type)}</td>
                <td data-label="Wallet"><span class="nv-capr-wpill${walletPillCls(r.wallet_cur)}">${esc(r.wallet_cur)}</span></td>
                <td data-label="Amount" class="is-num"><strong>${fmtLocal(r.usd)}</strong></td>
                <td data-label="Rule"><span class="nv-pill ${ruleBadgeCls(r.rule)}">${esc(r.rule)}</span></td>
                <td data-label="Decision"><span class="nv-pill ${statusBadgeCls(r.status)}">${esc(r.status)}</span><div class="nv-capr-sub">${esc(r.decided_at || r.date)}</div>${noteShort}</td>
                <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-capr-review="${esc(r.id)}" style="height:32px;padding:0 12px;font-size:12px">View</button></td>
            </tr>`;
        }).join('');
    }

    function renderAll() {
        syncCounters();
        renderInbox();
        renderExceptions();
        renderHistory();
    }

    // Event delegation for checkboxes and review buttons
    document.getElementById('nv-capr-page').addEventListener('change', (e) => {
        const chk = e.target.closest('[data-capr-chk]');
        if (!chk) return;
        const scope = chk.dataset.caprChk;
        const id = chk.dataset.id;
        if (chk.checked) selected[scope].add(id);
        else selected[scope].delete(id);
        syncBulkBar(scope, getFiltered(scope));
    });

    ['inbox', 'exceptions'].forEach((scope) => {
        const allEl = document.getElementById(`nv-capr-${scope === 'inbox' ? 'inbox' : 'exc'}-all`);
        if (allEl) {
            allEl.addEventListener('change', () => {
                const rows = getFiltered(scope);
                rows.forEach((r) => {
                    if (allEl.checked) selected[scope].add(r.id);
                    else selected[scope].delete(r.id);
                });
                if (scope === 'inbox') renderInbox();
                else renderExceptions();
            });
        }
    });

    document.querySelectorAll('[data-capr-bulk-clear]').forEach((b) => b.addEventListener('click', () => {
        const scope = b.dataset.caprBulkClear;
        selected[scope].clear();
        if (scope === 'inbox') renderInbox();
        else renderExceptions();
    }));

    document.querySelectorAll('[data-capr-bulk-act]').forEach((b) => b.addEventListener('click', () => {
        const act = b.dataset.caprBulkAct;
        const scope = b.dataset.scope;
        const ids = Array.from(selected[scope]);
        if (ids.length === 0) return;
        const ts = nowStamp();
        const decidedIds = [];
        const decidedItems = [];
        const bulkNote = act === 'Approved' ? 'Bulk approved from ' + (scope === 'exceptions' ? 'budget exceptions' : 'approval inbox') + '.' : 'Bulk rejected from ' + (scope === 'exceptions' ? 'budget exceptions' : 'approval inbox') + '.';
        let count = 0;
        let totalDebitNative = 0;

        ids.forEach((id) => {
            const req = requests.find((r) => r.id === id);
            if (!req || req.status !== 'Awaiting approval') return;
            const wCode = String(req.wallet_cur || defaultWallet).toUpperCase();
            const debitNative = nativeDebitFor(req.usd, wCode);
            if (act === 'Approved') {
                const w = getWallet(wCode);
                if (w && Number(w.amount || 0) + 0.0001 < debitNative) {
                    toast(`Skipped ${req.id}: insufficient ${wCode} balance (${fmtNative(debitNative, wCode)} required).`, 'bad');
                    return;
                }
                if (w) {
                    w.amount = Math.max(0, Number(w.amount || 0) - debitNative);
                    w.usd_val = w.rate > 0 ? Math.round((w.amount / w.rate) * 100) / 100 : w.amount;
                }
            }
            req.status = act;
            req.decided_at = ts;
            req.decided_by = ownerName;
            req.decision_note = bulkNote;
            if (act === 'Rejected') req.rule = 'Rejected';
            decidedIds.push(req.id);
            decidedItems.push({ id: req.id, wallet_code: wCode, debit_native: debitNative, usd: req.usd });
            totalDebitNative += debitNative;
            count++;
        });

        if (decidedIds.length > 0) {
            const uniqueCurs = Array.from(new Set(decidedItems.map((it) => it.wallet_code)));
            const walletCodeOut = uniqueCurs.length === 1 ? uniqueCurs[0] : defaultWallet;
            window.nvCorpApi?.dispatch('approvals.bulk_decide', {
                ids: decidedIds,
                items: decidedItems,
                wallet_code: walletCodeOut,
                debit_native: Math.round(totalDebitNative * 100) / 100,
                status: act,
                scope,
                decision_note: bulkNote,
                decided_by: ownerName,
                decided_at: ts,
            })?.catch((err) => toast(err?.message || 'Bulk decision request failed.', 'bad'));
        }
        selected.inbox.clear();
        selected.exceptions.clear();
        refreshAllWalletSelects();
        renderAll();
        updateSummary();
        if (count > 0) {
            toast(`${count} request${count === 1 ? '' : 's'} ${act.toLowerCase()}.`, act === 'Approved' ? 'good' : 'warn');
        }
    }));

    // Filters
    ['nv-capr-inbox-q', 'nv-capr-inbox-dept'].forEach((id) => {
        document.getElementById(id).addEventListener('input', renderInbox);
        document.getElementById(id).addEventListener('change', renderInbox);
    });
    ['nv-capr-exc-q', 'nv-capr-exc-dept'].forEach((id) => {
        document.getElementById(id).addEventListener('input', renderExceptions);
        document.getElementById(id).addEventListener('change', renderExceptions);
    });
    ['nv-capr-hist-q', 'nv-capr-hist-dept', 'nv-capr-hist-status'].forEach((id) => {
        document.getElementById(id).addEventListener('input', renderHistory);
        document.getElementById(id).addEventListener('change', renderHistory);
    });

    document.getElementById('nv-capr-inbox-reset').addEventListener('click', () => {
        document.getElementById('nv-capr-inbox-q').value = '';
        document.getElementById('nv-capr-inbox-dept').value = '';
        renderInbox();
    });
    document.getElementById('nv-capr-exc-reset').addEventListener('click', () => {
        document.getElementById('nv-capr-exc-q').value = '';
        document.getElementById('nv-capr-exc-dept').value = '';
        renderExceptions();
    });
    document.getElementById('nv-capr-hist-reset').addEventListener('click', () => {
        document.getElementById('nv-capr-hist-q').value = '';
        document.getElementById('nv-capr-hist-dept').value = '';
        document.getElementById('nv-capr-hist-status').value = '';
        renderHistory();
    });

    // Detail Modal
    const modal = document.getElementById('nv-capr-detail-modal');
    const dtlWarn = document.getElementById('nv-capr-dtl-wallet-warn');
    const dtlApproveBtn = document.getElementById('nv-capr-md-approve');

    function updateDetailWalletCheck() {
        const r = requests.find((x) => x.id === activeModalId);
        if (!r || r.status !== 'Awaiting approval') return;
        const w = getWallet(dtlWallet.value);
        if (!w) return;
        const debitNative = nativeDebitFor(r.usd, w.code);
        const rem = Number(w.amount || 0) - debitNative;
        const isShort = rem < -0.0001;
        dtlWarn.classList.toggle('is-short', isShort);
        if (isShort) {
            dtlWarn.textContent = `Insufficient ${w.code} balance: debit ${fmtNative(debitNative, w.code)} exceeds available ${fmtNative(w.amount, w.code)} (short by ${fmtNative(Math.abs(rem), w.code)}).`;
            dtlApproveBtn.disabled = true;
        } else {
            dtlWarn.textContent = `Debit ${fmtNative(debitNative, w.code)} from ${w.code} wallet. Remaining after approval: ${fmtNative(Math.max(0, rem), w.code)}.`;
            dtlApproveBtn.disabled = false;
        }
    }

    function openDetail(id) {
        const r = requests.find((x) => x.id === id);
        if (!r) return;
        activeModalId = id;
        const d = deptByName(r.dept);
        const rem = deptRemaining(d);
        const proj = rem - r.usd;
        const isPending = r.status === 'Awaiting approval';

        document.getElementById('nv-capr-md-id').textContent = r.id;
        const stEl = document.getElementById('nv-capr-md-status');
        stEl.textContent = r.status;
        stEl.className = 'nv-pill ' + statusBadgeCls(r.status);
        const rlEl = document.getElementById('nv-capr-md-rule');
        rlEl.textContent = r.rule;
        rlEl.className = 'nv-pill ' + ruleBadgeCls(r.rule);
        document.getElementById('nv-capr-md-exc').hidden = !r.is_exception;

        document.getElementById('nv-capr-md-title').textContent = r.type;
        document.getElementById('nv-capr-md-sub').textContent = `Submitted ${r.date} · Billing wallet: ${r.wallet_cur}`;
        document.getElementById('nv-capr-md-req').textContent = r.requester;
        document.getElementById('nv-capr-md-dept').textContent = d ? `${r.dept} (${d.cc})` : r.dept;
        document.getElementById('nv-capr-md-amt').textContent = `${fmtLocal(r.usd)} (${fmtUsd(r.usd)})`;
        document.getElementById('nv-capr-md-type').textContent = r.recipients ? `${r.type} (${r.recipients} x ${fmtLocal(r.unit_usd)})` : r.type;

        document.getElementById('nv-capr-md-budtot').textContent = d ? fmtLocal(d.budget_usd) : '-';
        document.getElementById('nv-capr-md-budrem').textContent = d ? fmtLocal(rem) : '-';
        const projEl = document.getElementById('nv-capr-md-budproj');
        const box = document.getElementById('nv-capr-md-budbox');
        document.getElementById('nv-capr-md-budproj-lbl').textContent = isPending ? 'Projected remaining after approval' : 'Variance against remaining budget';
        if (d) {
            projEl.textContent = proj >= 0 ? fmtLocal(proj) : `Over by ${fmtLocal(Math.abs(proj))}`;
            projEl.style.color = proj >= 0 ? '#0A8F5E' : '#DC2626';
            box.classList.toggle('is-over', proj < 0);
        } else {
            projEl.textContent = '-';
            projEl.style.color = '';
            box.classList.remove('is-over');
        }

        document.getElementById('nv-capr-md-note').textContent = r.note || 'No additional note provided.';
        document.getElementById('nv-capr-md-decision-wrap').hidden = !isPending;
        document.getElementById('nv-capr-md-decided-wrap').hidden = isPending;
        document.getElementById('nv-capr-md-dnote').value = '';

        if (isPending) {
            populateWalletSelect(dtlWallet, String(r.wallet_cur || defaultWallet).toUpperCase());
            updateDetailWalletCheck();
        } else {
            document.getElementById('nv-capr-md-decided-meta').textContent = `${r.status} by ${r.decided_by || ownerName} on ${r.decided_at || r.date} (${r.wallet_cur})`;
            document.getElementById('nv-capr-md-decided-note').textContent = r.decision_note || 'No decision note recorded.';
        }
        modal.hidden = false;
    }

    function closeModal() {
        modal.hidden = true;
        activeModalId = null;
    }

    dtlWallet.addEventListener('change', updateDetailWalletCheck);
    document.getElementById('nv-capr-page').addEventListener('click', (e) => {
        const rev = e.target.closest('[data-capr-review]');
        if (rev) openDetail(rev.dataset.caprReview);
    });
    document.querySelectorAll('[data-capr-close]').forEach((el) => el.addEventListener('click', closeModal));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

    function decideSingle(status) {
        const r = requests.find((x) => x.id === activeModalId);
        if (!r || r.status !== 'Awaiting approval') return;
        const wCode = String(dtlWallet.value || r.wallet_cur || defaultWallet).toUpperCase();
        const w = getWallet(wCode);
        const debitNative = nativeDebitFor(r.usd, wCode);
        if (status === 'Approved' && w && Number(w.amount || 0) + 0.0001 < debitNative) {
            toast(`Insufficient ${wCode} balance for ${r.id}. Choose another billing wallet.`, 'bad');
            return;
        }
        if (status === 'Approved' && w) {
            w.amount = Math.max(0, Number(w.amount || 0) - debitNative);
            w.usd_val = w.rate > 0 ? Math.round((w.amount / w.rate) * 100) / 100 : w.amount;
        }

        const dnote = document.getElementById('nv-capr-md-dnote').value.trim();
        r.wallet_cur = wCode;
        r.status = status;
        r.decided_at = nowStamp();
        r.decided_by = ownerName;
        r.decision_note = dnote || (status === 'Approved' ? `Approved and debited ${fmtNative(debitNative, wCode)} from ${wCode} wallet.` : 'Rejected during review.');
        if (status === 'Rejected') r.rule = 'Rejected';
        window.nvCorpApi?.dispatch('approvals.decide', {
            id: r.id,
            status,
            wallet_code: wCode,
            debit_native: debitNative,
            decision_note: r.decision_note,
            decided_by: r.decided_by,
            decided_at: r.decided_at,
            dept: r.dept,
            usd: r.usd,
        })?.catch((err) => toast(err?.message || 'Approval decision request failed.', 'bad'));
        selected.inbox.delete(r.id);
        selected.exceptions.delete(r.id);
        closeModal();
        refreshAllWalletSelects();
        renderAll();
        updateSummary();
        toast(`${r.id} ${status.toLowerCase()}${status === 'Approved' ? ` (${fmtNative(debitNative, wCode)} from ${wCode})` : ''} and moved to Approval history.`, status === 'Approved' ? 'good' : 'warn');
    }
    document.getElementById('nv-capr-md-approve').addEventListener('click', () => decideSingle('Approved'));
    document.getElementById('nv-capr-md-reject').addEventListener('click', () => decideSingle('Rejected'));

    // New Purchase Request live calculator
    const fType = document.getElementById('nv-capr-f-type');
    const fQty  = document.getElementById('nv-capr-f-qty');
    const fUnit = document.getElementById('nv-capr-f-unit');
    const fReq  = document.getElementById('nv-capr-f-requester');
    const fWhy  = document.getElementById('nv-capr-f-reason');
    const fWalletWarn = document.getElementById('nv-capr-wallet-warn');

    function evalGovernance(totalUsd, isOver) {
        if (totalUsd < singleLim) {
            return {
                badge: 'Auto-approved',
                badgeCls: 'is-good',
                rule: isOver ? 'Single approver' : 'Auto-approved',
                autoApprove: !isOver,
            };
        }
        if (totalUsd < dualLim) {
            return {
                badge: 'Needs 1 approver',
                badgeCls: 'is-info',
                rule: 'Single approver',
                autoApprove: false,
            };
        }
        return {
            badge: 'Needs 2 approvers',
            badgeCls: 'is-warn',
            rule: 'Dual approval',
            autoApprove: false,
        };
    }

    function updateSummary() {
        const d = deptByName(formDept.value);
        const rem = deptRemaining(d);
        const qty = Math.max(0, Math.floor(Number(fQty.value || 0)));
        const unit = Math.max(0, Number(fUnit.value || 0));
        const total = qty * unit;
        const isOver = d ? total > rem : false;
        const after = rem - total;
        const gov = evalGovernance(total, isOver);

        const w = getWallet(formWallet.value || defaultWallet);
        const wCode = w ? w.code : defaultWallet;
        const debitNative = nativeDebitFor(total, wCode);
        const wRem = w ? Number(w.amount || 0) - debitNative : 0;
        const isWalletShort = w ? wRem < -0.0001 : false;

        if (w) {
            fWalletWarn.classList.toggle('is-short', isWalletShort);
            if (isWalletShort) {
                fWalletWarn.textContent = `Insufficient ${w.code} balance: requested ${fmtNative(debitNative, w.code)} exceeds available ${fmtNative(w.amount, w.code)} (short by ${fmtNative(Math.abs(wRem), w.code)}).`;
            } else {
                fWalletWarn.textContent = `Sufficient ${w.code} balance: debit ${fmtNative(debitNative, w.code)}, remaining ${fmtNative(Math.max(0, wRem), w.code)}.`;
            }
        }

        document.getElementById('nv-capr-meta-cc').textContent = d ? d.cc : '-';
        document.getElementById('nv-capr-meta-bud').textContent = d ? fmtLocal(d.budget_usd) : '-';
        const metaRem = document.getElementById('nv-capr-meta-rem');
        metaRem.textContent = d ? fmtLocal(rem) : '-';
        metaRem.style.color = d && rem < (d.budget_usd * 0.15) ? '#DC2626' : '#0A8F5E';

        document.getElementById('nv-capr-sum-total').textContent = fmtLocal(total);
        document.getElementById('nv-capr-sum-usd').textContent = `USD base: ${fmtUsd(total)}`;
        document.getElementById('nv-capr-sum-dept').textContent = d ? d.name : '-';
        document.getElementById('nv-capr-sum-cc').textContent = d ? d.cc : '-';
        document.getElementById('nv-capr-sum-wallet').textContent = wCode;
        document.getElementById('nv-capr-sum-debit').textContent = fmtNative(debitNative, wCode);
        document.getElementById('nv-capr-sum-debit').style.color = isWalletShort ? '#FCA5A5' : '';
        document.getElementById('nv-capr-sum-type').textContent = fType.value;
        document.getElementById('nv-capr-sum-break').textContent = `${qty} x ${fmtLocal(unit)}`;
        document.getElementById('nv-capr-sum-rem').textContent = d ? fmtLocal(rem) : '-';

        const afterEl = document.getElementById('nv-capr-sum-after');
        afterEl.textContent = d ? (after >= 0 ? fmtLocal(after) : `Over by ${fmtLocal(Math.abs(after))}`) : '-';
        afterEl.style.color = d && after < 0 ? '#DC2626' : '#0A8F5E';

        const bEl = document.getElementById('nv-capr-sum-badge');
        bEl.textContent = gov.badge;
        bEl.className = 'nv-pill ' + gov.badgeCls;
        document.getElementById('nv-capr-sum-rule').textContent = isOver ? `${gov.rule} (Exception)` : gov.badge;
        document.getElementById('nv-capr-sum-exc-wrap').hidden = !isOver;
    }

    function clearFieldErr(inputEl, errId) {
        inputEl.classList.remove('nv-capr-is-invalid');
        document.getElementById(errId).hidden = true;
    }

    [formDept, fType, fQty, fUnit, formWallet, fReq, fWhy].forEach((el) => {
        el.addEventListener('input', updateSummary);
        el.addEventListener('change', updateSummary);
    });
    formDept.addEventListener('change', () => clearFieldErr(formDept, 'nv-capr-err-dept'));
    fType.addEventListener('change', () => clearFieldErr(fType, 'nv-capr-err-type'));
    fQty.addEventListener('input', () => clearFieldErr(fQty, 'nv-capr-err-qty'));
    fUnit.addEventListener('input', () => clearFieldErr(fUnit, 'nv-capr-err-unit'));
    fReq.addEventListener('input', () => clearFieldErr(fReq, 'nv-capr-err-requester'));
    fWhy.addEventListener('input', () => clearFieldErr(fWhy, 'nv-capr-err-reason'));

    function resetRequestForm() {
        formDept.selectedIndex = 0;
        fType.value = 'Bulk gift cards';
        fQty.value = '10';
        fUnit.value = '50';
        populateWalletSelect(formWallet, defaultWallet);
        fReq.value = ownerName;
        fWhy.value = '';
        clearFieldErr(formDept, 'nv-capr-err-dept');
        clearFieldErr(fType, 'nv-capr-err-type');
        clearFieldErr(fQty, 'nv-capr-err-qty');
        clearFieldErr(fUnit, 'nv-capr-err-unit');
        clearFieldErr(fReq, 'nv-capr-err-requester');
        clearFieldErr(fWhy, 'nv-capr-err-reason');
        updateSummary();
    }
    document.getElementById('nv-capr-form-reset').addEventListener('click', resetRequestForm);

    document.getElementById('nv-capr-form').addEventListener('submit', (e) => {
        e.preventDefault();
        let firstBad = null;
        const markBad = (el, errId) => {
            el.classList.add('nv-capr-is-invalid');
            document.getElementById(errId).hidden = false;
            if (!firstBad) firstBad = el;
        };

        const d = deptByName(formDept.value);
        const qty = Number(fQty.value);
        const unit = Number(fUnit.value);
        const reqName = fReq.value.trim();
        const reason = fWhy.value.trim();

        if (!d) markBad(formDept, 'nv-capr-err-dept');
        if (!fType.value) markBad(fType, 'nv-capr-err-type');
        if (!Number.isInteger(qty) || qty < 1) markBad(fQty, 'nv-capr-err-qty');
        if (!Number.isFinite(unit) || unit <= 0) markBad(fUnit, 'nv-capr-err-unit');
        if (!reqName) markBad(fReq, 'nv-capr-err-requester');
        if (!reason) markBad(fWhy, 'nv-capr-err-reason');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted fields before submitting.', 'bad');
            return;
        }

        const total = Math.round(qty * unit * 100) / 100;
        const wCode = String(formWallet.value || defaultWallet).toUpperCase();
        const debitNative = nativeDebitFor(total, wCode);
        const rem = deptRemaining(d);
        const isOver = total > rem;
        const gov = evalGovernance(total, isOver);

        const maxNum = requests.reduce((mx, r) => {
            const m = /^APR-(\d+)$/.exec(r.id);
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 4410);
        const newId = `APR-${maxNum + 1}`;
        const ts = nowStamp();

        const newReq = {
            id: newId,
            date: ts,
            requester: reqName,
            dept: d.name,
            type: isOver ? 'Budget exception' : fType.value,
            usd: total,
            wallet_cur: wCode,
            rule: gov.rule,
            status: gov.autoApprove ? 'Approved' : 'Awaiting approval',
            note: isOver ? `[${fType.value}] ${reason}` : reason,
            is_exception: isOver,
            decision_note: gov.autoApprove ? `Auto-approved below single-approver threshold (${wCode} wallet).` : '',
            decided_at: gov.autoApprove ? ts : '',
            decided_by: gov.autoApprove ? 'Policy engine' : '',
            recipients: qty,
            unit_usd: unit,
        };

        requests.unshift(newReq);
        window.nvCorpApi?.dispatch('approvals.create', {
            id: newReq.id,
            dept: newReq.dept,
            cost_centre: d.cc,
            type: newReq.type,
            requested_type: fType.value,
            recipients: newReq.recipients,
            unit_usd: newReq.unit_usd,
            usd: newReq.usd,
            wallet_code: wCode,
            debit_native: debitNative,
            requester: newReq.requester,
            note: newReq.note,
            rule: newReq.rule,
            status: newReq.status,
            is_exception: newReq.is_exception,
        })?.catch((err) => toast(err?.message || 'Purchase request sync failed.', 'bad'));
        renderAll();
        resetRequestForm();
        setTab('inbox');

        if (gov.autoApprove) {
            toast(`${newId} auto-approved (${fmtLocal(total)} via ${wCode}) and logged in Approval history.`);
        } else if (isOver) {
            toast(`${newId} submitted and flagged as Budget exception (${wCode} wallet).`, 'warn');
        } else {
            toast(`${newId} submitted to Approval inbox (${gov.badge}, ${wCode} wallet).`);
        }
    });

    // Initial render
    populateWalletSelect(formWallet, defaultWallet);
    renderAll();
    updateSummary();
    const initAct = document.querySelector('#nv-capr-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
