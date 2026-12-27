<?php

declare(strict_types=1);
/**
 * Bulk Recharge (app/dashboard/pages/bulk-recharge.php)
 * Unified with Airtime & Mobile Data:
 * - Top Tostra .nv-tabs ("New batch" | "Batch history")
 * - Shared Country Picker Modal (partials/country-modal.php) + real carriers from recharge-target.php
 * - Drop CSV zone + "Add a row" manual form (with Airtime / Data mode + real network & flag)
 * - NESVRA Deep Navy summary spotlight + Batch preview queue + History table wired to receipt-modal.php
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/recharge-target.php';

require_once dirname(__DIR__) . '/partials/wallets-data.php';
$defaultWallet = strtoupper((string) ($nvCustomerDefaultWallet ?? 'NGN'));
$tabParam = $_GET['tab'] ?? 'csv';
$activeTab = in_array($tabParam, ['csv', 'manual', 'history'], true) ? $tabParam : 'csv';

$pastBatches = [
    ['id' => 'BTH-3092', 'date' => 'Nov 22, 2026', 'title' => 'Lagos field team monthly', 'count' => 18, 'ok' => 18, 'usd' => 180.00, 'status' => 'Completed', 'ref' => 'TXN-990401'],
    ['id' => 'BTH-3081', 'date' => 'Nov 14, 2026', 'title' => 'Staff data allowance',     'count' => 12, 'ok' => 11, 'usd' => 77.00,  'status' => 'Partial',   'ref' => 'TXN-988102'],
    ['id' => 'BTH-3064', 'date' => 'Oct 30, 2026', 'title' => 'Accra promo airtime',      'count' => 25, 'ok' => 25, 'usd' => 125.00, 'status' => 'Completed', 'ref' => 'TXN-984820'],
    ['id' => 'BTH-3048', 'date' => 'Oct 15, 2026', 'title' => 'October partner stipends', 'count' => 8,  'ok' => 0,  'usd' => 40.00,  'status' => 'Failed',    'ref' => 'TXN-982301'],
];

$statusCls = static fn(string $s): string => match ($s) {
    'Completed' => 'is-good',
    'Partial'   => 'is-warn',
    default     => 'is-bad',
};

$pastBatchItems = [
    'BTH-3092' => [
        ['phone' => '+234 803 551 0912', 'network' => 'MTN Nigeria', 'plan' => 'Airtime · ' . nv_fmt_local(10.00), 'usd' => 10.00, 'status' => 'Delivered', 'reason' => ''],
        ['phone' => '+234 806 218 4401', 'network' => 'MTN Nigeria', 'plan' => 'Airtime · ' . nv_fmt_local(10.00), 'usd' => 10.00, 'status' => 'Delivered', 'reason' => ''],
        ['phone' => '+234 802 908 4412', 'network' => 'Airtel NG',   'plan' => 'Airtime · ' . nv_fmt_local(10.00), 'usd' => 10.00, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-3081' => [
        ['phone' => '+234 803 442 1188', 'network' => 'MTN Nigeria', 'plan' => 'Data 5GB',       'usd' => 7.00, 'status' => 'Delivered', 'reason' => ''],
        ['phone' => '+234 805 710 9932', 'network' => 'Glo Nigeria', 'plan' => 'Data 5GB',       'usd' => 7.00, 'status' => 'Delivered', 'reason' => ''],
        ['phone' => '+234 803 999 0014', 'network' => 'MTN Nigeria', 'plan' => 'Data 5GB',       'usd' => 7.00, 'status' => 'Failed',    'reason' => 'MTN NG carrier timeout (auto-refunded)'],
        ['phone' => '+234 802 114 7802', 'network' => 'Airtel NG',   'plan' => 'Data 5GB',       'usd' => 7.00, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-3064' => [
        ['phone' => '+233 24 890 1122',  'network' => 'MTN Ghana',   'plan' => 'Airtime · ' . nv_fmt_local(5.00),  'usd' => 5.00, 'status' => 'Delivered', 'reason' => ''],
        ['phone' => '+233 55 412 8830',  'network' => 'Telecel GH',  'plan' => 'Airtime · ' . nv_fmt_local(5.00),  'usd' => 5.00, 'status' => 'Delivered', 'reason' => ''],
    ],
    'BTH-3048' => [
        ['phone' => '+234 819 000 1122', 'network' => 'MTN Nigeria', 'plan' => 'Airtime · ' . nv_fmt_local(5.00),  'usd' => 5.00, 'status' => 'Failed',    'reason' => 'Carrier rejected inactive prefix (auto-refunded)'],
        ['phone' => '+234 819 000 3344', 'network' => 'Airtel NG',   'plan' => 'Airtime · ' . nv_fmt_local(5.00),  'usd' => 5.00, 'status' => 'Failed',    'reason' => 'Carrier rejected inactive prefix (auto-refunded)'],
    ],
];
$custWallets = array_values($nvCustomerWallets ?? nv_get_wallets());
?>
<style>
.nv-rcg-grid {
	display: grid;
	grid-template-columns: minmax(0, 1.48fr) minmax(300px, 1fr);
	gap: var(--nv-gap);
	align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-blk-drop {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 8px;
	padding: 26px 20px;
	border-radius: 16px;
	background: var(--nv-card-2);
	border: 1.5px dashed rgba(43, 91, 255, 0.35);
	text-align: center;
	cursor: pointer;
	transition: border-color .18s ease, background-color .18s ease;
}
.nv-blk-drop:hover,
.nv-blk-drop.is-drag {
	border-color: #FF8A00;
	background: rgba(255, 138, 0, 0.06);
}
.nv-blk-drop__ico {
	display: grid;
	place-items: center;
	width: 44px;
	height: 44px;
	border-radius: 14px;
	background: rgba(43, 91, 255, 0.12);
	color: #2B5BFF;
}
.nv-blk-drop b { font-size: 14px; font-weight: 600; color: var(--nv-ink); }
.nv-blk-drop small { font-size: 12px; color: var(--nv-muted); }
.nv-blk-drop-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 6px; }

.nv-blk-filepill {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	margin-top: 12px;
	padding: 11px 14px;
	border-radius: 12px;
	background: rgba(43, 91, 255, 0.07);
	border: 1px solid rgba(43, 91, 255, 0.22);
	font-size: 13px;
}
.nv-blk-filepill[hidden] { display: none !important; }
.nv-blk-filepill__meta { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-blk-filepill__ico {
	display: grid;
	place-items: center;
	width: 32px;
	height: 32px;
	border-radius: 9px;
	background: #2B5BFF;
	color: #FFFFFF;
	flex: 0 0 auto;
}
.nv-blk-filepill__name { font-weight: 600; color: var(--nv-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-blk-filepill__sub { font-size: 12px; color: var(--nv-muted); }

.nv-blk-rowform {
	display: grid;
	grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
	gap: 12px;
}
@media (max-width: 640px) { .nv-blk-filepill {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	margin-top: 12px;
	padding: 11px 14px;
	border-radius: 12px;
	background: rgba(43, 91, 255, 0.07);
	border: 1px solid rgba(43, 91, 255, 0.22);
	font-size: 13px;
}
.nv-blk-filepill[hidden] { display: none !important; }
.nv-blk-filepill__meta { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-blk-filepill__ico {
	display: grid;
	place-items: center;
	width: 32px;
	height: 32px;
	border-radius: 9px;
	background: #2B5BFF;
	color: #FFFFFF;
	flex: 0 0 auto;
}
.nv-blk-filepill__name { font-weight: 600; color: var(--nv-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-blk-filepill__sub { font-size: 12px; color: var(--nv-muted); }

.nv-blk-rowform { grid-template-columns: minmax(0, 1fr); } }

.nv-blk-inp {
	width: 100%;
	height: 46px;
	padding: 0 13px;
	border-radius: 12px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	color: var(--nv-ink);
	font: inherit;
	font-size: 13.5px;
	outline: none;
}
.nv-blk-inp:focus { border-color: #2B5BFF; background: var(--nv-card); }
.nv-rcg-navy__inp { margin-bottom: 14px; }
</style>

<div class="nv-ov" id="nv-blk-page">

    <!-- Top Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Bulk recharge sections">
        <button type="button" data-blk-tab="csv" role="tab" aria-selected="<?= $activeTab === 'csv' ? 'true' : 'false' ?>">
            Upload CSV
        </button>
        <button type="button" data-blk-tab="manual" role="tab" aria-selected="<?= $activeTab === 'manual' ? 'true' : 'false' ?>">
            Add manually
        </button>
        <button type="button" data-blk-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Batch history
            <span class="nv-tabs__badge" id="nv-blk-hcnt"><?= count($pastBatches) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Builder Workspace (shared by Upload CSV & Add manually tabs) -->
    <div id="nv-blk-panel-builder" role="tabpanel"<?= $activeTab === 'history' ? ' hidden' : '' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Column: Active Mode Card + Processed Batch Queue -->
            <div style="display:flex;flex-direction:column;gap:var(--nv-gap);min-width:0">

                <!-- Mode 1: Drop CSV Upload Card -->
                <section class="nv-card" id="nv-blk-mode-csv"<?= $activeTab === 'csv' ? '' : ' hidden' ?>>
                    <div class="nv-chead" style="margin-bottom:14px">
                        <div>
                            <h2>Upload recipients CSV</h2>
                            <small>Columns: phone, network, type (airtime or data), amount_usd</small>
                        </div>
                        <button type="button" class="nv-link-pill" id="nv-blk-dl-tpl" style="font-size:12px">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            CSV template
                        </button>
                    </div>

                    <div class="nv-blk-drop" id="nv-blk-drop">
                        <input type="file" id="nv-blk-file" accept=".csv,text/csv" hidden>
                        <span class="nv-blk-drop__ico" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        </span>
                        <b>Drop your CSV file here, or click to browse</b>
                        <small>Up to 250 phone numbers per batch</small>
                        <div class="nv-blk-drop-acts">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-blk-browse" style="height:34px;padding:0 14px;font-size:12px">Choose CSV</button>
                            <button type="button" class="nv-link-pill" id="nv-blk-sample" style="height:34px;font-size:12px">Load sample rows</button>
                        </div>
                    </div>

                    <div class="nv-blk-filepill" id="nv-blk-filepill" hidden>
                        <div class="nv-blk-filepill__meta">
                            <span class="nv-blk-filepill__ico" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </span>
                            <div style="min-width:0">
                                <div class="nv-blk-filepill__name" id="nv-blk-filename">batch.csv</div>
                                <div class="nv-blk-filepill__sub" id="nv-blk-filesub">Processed</div>
                            </div>
                        </div>
                        <button type="button" class="nv-link-pill" id="nv-blk-clear-file" style="height:30px;padding:0 10px;font-size:12px">Remove</button>
                    </div>
                </section>

                <!-- Mode 2: Manual "Add a row" Card (Synced with Shared Country Modal & Real Networks) -->
                <section class="nv-card" id="nv-blk-mode-manual"<?= $activeTab === 'manual' ? '' : ' hidden' ?>>
                    <div class="nv-chead" style="margin-bottom:14px">
                        <div>
                            <h2>Add a row</h2>
                            <small>Add individual airtime or mobile data recipients to this batch</small>
                        </div>
                    </div>

                    <div class="nv-blk-rowform">
                        <div>
                            <div class="nv-rt-lbl"><span>Phone number</span><span class="nv-rt-country-hint" id="nv-blk-cname">Nigeria</span></div>
                            <div class="nv-rt-phonewrap" style="height:46px">
                                <button type="button" class="nv-rt-ccbtn" id="nv-blk-ccbtn" aria-label="Choose country">
                                    <img src="../../assets/img/flags/ng.svg" alt="" id="nv-blk-flag">
                                    <span id="nv-blk-dial">+234</span>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                                </button>
                                <input type="tel" id="nv-blk-phone" class="nv-rt-phoneinput" placeholder="803 551 0912">
                            </div>
                        </div>

                        <div>
                            <div class="nv-rt-lbl"><span>Network</span></div>
                            <select id="nv-blk-op" class="nv-blk-inp"></select>
                        </div>

                        <div>
                            <div class="nv-rt-lbl"><span>Service type</span></div>
                            <select id="nv-blk-type" class="nv-blk-inp">
                                <option value="Airtime">Airtime top-up</option>
                                <option value="Mobile data">Mobile data bundle</option>
                            </select>
                        </div>

                        <div id="nv-blk-amt-wrap">
                            <div class="nv-rt-lbl"><span>Amount (USD)</span></div>
                            <input type="number" id="nv-blk-usd" class="nv-blk-inp" min="1" max="500" step="0.5" value="10">
                        </div>

                        <div id="nv-blk-plan-wrap" hidden>
                            <div class="nv-rt-lbl"><span>Data bundle</span></div>
                            <select id="nv-blk-plan" class="nv-blk-inp">
                                <option value="0.8|Daily 1 GB">Daily 1 GB (<?= nv_fmt_local(0.8) ?>)</option>
                                <option value="2.5|Weekly 3 GB">Weekly 3 GB (<?= nv_fmt_local(2.5) ?>)</option>
                                <option value="7|Monthly 10 GB" selected>Monthly 10 GB (<?= nv_fmt_local(7.0) ?>)</option>
                                <option value="14|Monthly 25 GB">Monthly 25 GB (<?= nv_fmt_local(14.0) ?>)</option>
                                <option value="32|Mega 75 GB">Mega 75 GB (<?= nv_fmt_local(32.0) ?>)</option>
                            </select>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end;margin-top:14px">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-blk-addrow" style="height:38px;padding:0 18px">
                            + Add row to batch
                        </button>
                    </div>
                </section>

                <!-- Live Batch Queue Preview Table (appears only after CSV is processed or a row is added) -->
                <section class="nv-card nv-card--flush" id="nv-blk-queue-card" hidden>
                    <div class="nv-tablehead">
                        <div>
                            <h2 style="margin:0;font-size:16px;font-weight:600">Batch queue</h2>
                            <small style="font-size:12px;color:var(--nv-muted)" id="nv-blk-qsub">Review processed recipients before submitting</small>
                        </div>
                        <button type="button" class="nv-link-pill" id="nv-blk-clear" style="font-size:12px">Clear all</button>
                    </div>

                    <div class="nv-table-wrap">
                        <table class="nv-table nv-table--cards" id="nv-blk-qtable">
                            <thead>
                                <tr>
                                    <th>Number &amp; network</th>
                                    <th>Type / Plan</th>
                                    <th>Status</th>
                                    <th class="is-right">Amount</th>
                                    <th class="is-right">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="nv-blk-qbody"></tbody>
                        </table>
                    </div>
                </section>

            </div>

            <!-- Right Column: Aurora Batch Summary Card (synced with Merchant Bulk Orders) -->
            <aside style="display:flex;flex-direction:column;gap:14px">
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                        <span class="nv-pill is-info" id="nv-blk-valid-tag">0 valid</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>Total payable</small>
                        <b id="nv-blk-sum-total"><?= nv_fmt_local(0) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipients</span><b id="nv-blk-sum-cnt">0</b></div>
                        <div><span>Valid rows</span><b id="nv-blk-sum-ok">0</b></div>
                        <div><span>Fee</span><b><?= nv_fmt_local(0) ?></b></div>
                        <div><span>Wallet debit</span><b id="nv-blk-sum-debit">-</b></div>
                        <div><span>Available balance</span><b id="nv-blk-sum-bal">-</b></div>
                    </div>
                    <label class="nv-rcg-navy__lbl" for="nv-blk-title">Batch name (optional)</label>
                    <input type="text" id="nv-blk-title" class="nv-rcg-navy__inp" placeholder="e.g. Lagos field team monthly">
                    <label class="nv-rcg-navy__lbl" for="nv-blk-wallet">Pay from wallet</label>
                    <select id="nv-blk-wallet" class="nv-rcg-navy__inp" aria-label="Choose wallet currency" style="margin-bottom:14px">
                        <?php foreach ($custWallets as $cw): ?>
                            <option value="<?= htmlspecialchars($cw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= strtoupper((string) $cw['code']) === $defaultWallet ? ' selected' : '' ?>>
                                <?= htmlspecialchars($cw['code'] . ' Wallet (' . nv_fmt_money((float) $cw['amount'], $cw['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="nv-blk-warn" hidden style="margin-bottom:10px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.18);border:1px solid rgba(248,113,113,0.45);color:#FECACA;font-size:12px;line-height:1.35"></div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-blk-submit" style="width:100%;justify-content:center">
                        Submit bulk recharge
                    </button>
                </section>
            </aside>

        </div>
    </div>

    <!-- Tab 2: Batch History -->
    <div id="nv-blk-panel-history" role="tabpanel"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-blk-hq" placeholder="Search batch ID or name..." autocomplete="off">
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-blk-go-new" style="height:38px;padding:0 16px">New batch</button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Batch &amp; label</th>
                            <th>Recipients</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="is-right">Total</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-blk-hbody">
                        <?php foreach ($pastBatches as $b):
                            $rcp = htmlspecialchars(json_encode([
                                'inv' => $b['ref'], 'order' => $b['id'], 'ref' => $b['ref'],
                                'item' => 'Bulk recharge: ' . $b['title'] . ' (' . $b['ok'] . '/' . $b['count'] . ')',
                                'date' => $b['date'], 'method' => 'USD Wallet',
                                'localSub' => nv_fmt_local($b['usd']), 'localFee' => nv_fmt_local(0), 'localTotal' => nv_fmt_local($b['usd']),
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-blk-hrow
                                data-batch-id="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>"
                                data-title="<?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?>"
                                data-date="<?= htmlspecialchars($b['date'], ENT_QUOTES, 'UTF-8') ?>"
                                data-total="<?= htmlspecialchars(nv_fmt_local($b['usd']), ENT_QUOTES, 'UTF-8') ?>"
                                data-q="<?= htmlspecialchars(strtolower($b['id'] . ' ' . $b['title']), ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td data-hide-phone class="nv-blk-hdeliv"><?= (int) $b['ok'] ?> / <?= (int) $b['count'] ?> sent</td>
                                <td data-hide-phone><?= htmlspecialchars($b['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill nv-blk-hpill <?= $statusCls($b['status']) ?>"><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right"><b><?= nv_fmt_local($b['usd']) ?></b></td>
                                <td class="is-right">
                                    <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                                        <button type="button" class="nv-btn-ghost" data-blk-view="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 11px;font-size:12px">View items</button>
                                        <?php if ($b['status'] !== 'Failed'): ?>
                                            <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcp ?>" style="height:30px;padding:0 11px;font-size:12px">Receipt</button>
                                        <?php endif; ?>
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

<!-- Batch Items Breakdown Modal (synced with Merchant Bulk Orders) -->
<div class="nv-modal" id="nv-blk-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-blk-dclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-blk-dtitle" style="max-width:880px">
        <button type="button" class="nv-modal__close" aria-label="Close batch breakdown" data-blk-dclose>&times;</button>
        <span class="nv-modal__cat" id="nv-blk-dmeta">BTH</span>
        <h3 class="nv-modal__title" id="nv-blk-dtitle">Batch breakdown</h3>

        <div id="nv-blk-dsummary" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px"></div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:16px 0 12px">
            <div style="display:flex;gap:6px;flex-wrap:wrap" role="tablist" aria-label="Filter batch items">
                <button type="button" class="nv-mkt-tab is-active" data-blk-df="all" role="tab" aria-selected="true" style="height:32px;padding:0 12px;font-size:12px">All</button>
                <button type="button" class="nv-mkt-tab" data-blk-df="delivered" role="tab" aria-selected="false" style="height:32px;padding:0 12px;font-size:12px">Delivered</button>
                <button type="button" class="nv-mkt-tab" data-blk-df="failed" role="tab" aria-selected="false" style="height:32px;padding:0 12px;font-size:12px">Failed</button>
            </div>
            <div class="nv-mkt-search" style="max-width:260px;height:36px;box-shadow:none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-blk-dq" placeholder="Filter phone or network..." autocomplete="off">
            </div>
        </div>

        <div class="nv-table-wrap" style="border:1px solid var(--nv-line);border-radius:14px;overflow-x:auto">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Recipient</th>
                        <th>Network</th>
                        <th>Type / Plan</th>
                        <th class="is-num">Amount</th>
                        <th>Status &amp; Reason</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-blk-dbody"></tbody>
            </table>
        </div>

        <div class="nv-modal__foot" id="nv-blk-dfoot" style="margin-top:16px;justify-content:flex-end;gap:10px" hidden>
            <button type="button" class="nv-btn-ghost" id="nv-blk-dlfail">Download failed CSV</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-blk-retryall" style="height:38px;padding:0 16px">Retry all failed</button>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-blk-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const MARKETS = <?= json_encode($nvRtMarkets) ?>;
    const batchItemsStore = <?= json_encode($pastBatchItems, JSON_HEX_TAG) ?>;
    const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const sym = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const dec = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    const W = window.nvCustomerWallets;
    const API = window.nvCustomerApi;
    const walletSel = document.getElementById('nv-blk-wallet');
    const warnEl = document.getElementById('nv-blk-warn');

    function syncWalletSelect(preferred) {
        if (walletSel && W) {
            W.syncSelect(walletSel, preferred || walletSel.value || W.defaultCode);
            walletSel.querySelectorAll('option').forEach((o) => {
                o.style.background = '#061B52';
                o.style.color = '#FFFFFF';
            });
        }
    }
    syncWalletSelect(W ? W.defaultCode : 'NGN');

    const toast = document.getElementById('nv-blk-toast');
    let toastTimer;
    const showToast = (m) => {
        toast.textContent = m; toast.classList.add('is-show');
        clearTimeout(toastTimer); toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2300);
    };

    /* Tostra Underline Tabs: Upload CSV | Add manually | Batch history */
    const pBuilder = document.getElementById('nv-blk-panel-builder');
    const pCsv = document.getElementById('nv-blk-mode-csv');
    const pManual = document.getElementById('nv-blk-mode-manual');
    const pHist = document.getElementById('nv-blk-panel-history');
    const tabBtns = Array.from(document.querySelectorAll('[data-blk-tab]'));
    function switchTab(t) {
        const isH = t === 'history';
        pBuilder.hidden = isH;
        pHist.hidden = !isH;
        if (!isH) {
            pCsv.hidden = t !== 'csv';
            pManual.hidden = t !== 'manual';
        }
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.blkTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (t === 'csv') u.searchParams.delete('tab'); else u.searchParams.set('tab', t);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.blkTab)));
    document.getElementById('nv-blk-go-new').addEventListener('click', () => switchTab('csv'));

    /* Country & Operator for Add a Row */
    let rowCc = 'NG';
    const ccBtn = document.getElementById('nv-blk-ccbtn');
    const flagEl = document.getElementById('nv-blk-flag');
    const dialEl = document.getElementById('nv-blk-dial');
    const cnameEl = document.getElementById('nv-blk-cname');
    const opSel = document.getElementById('nv-blk-op');
    const typeSel = document.getElementById('nv-blk-type');
    const amtWrap = document.getElementById('nv-blk-amt-wrap');
    const planWrap = document.getElementById('nv-blk-plan-wrap');

    function setRowCountry(cc) {
        rowCc = MARKETS[cc] ? cc : 'NG';
        const m = MARKETS[rowCc];
        flagEl.src = m.flag;
        dialEl.textContent = m.dial;
        cnameEl.textContent = m.name;
        opSel.innerHTML = '';
        (m.ops || []).forEach((o) => {
            const opt = document.createElement('option');
            opt.value = o.name;
            opt.textContent = o.name;
            opSel.appendChild(opt);
        });
    }
    ccBtn.addEventListener('click', () => window.nvOpenCountryModal(rowCc, (p) => setRowCountry(p.code), Object.keys(MARKETS)));
    typeSel.addEventListener('change', () => {
        const isData = typeSel.value === 'Mobile data';
        amtWrap.hidden = isData;
        planWrap.hidden = !isData;
    });
    setRowCountry('NG');

    /* Batch Queue State: starts empty and reveals once a CSV is processed or a row is added */
    let queue = [];

    const qCard = document.getElementById('nv-blk-queue-card');
    const qBody = document.getElementById('nv-blk-qbody');
    const qSub = document.getElementById('nv-blk-qsub');
    const filePill = document.getElementById('nv-blk-filepill');
    const fileNameEl = document.getElementById('nv-blk-filename');
    const fileSubEl = document.getElementById('nv-blk-filesub');
    const submitBtn = document.getElementById('nv-blk-submit');

    function renderQueue() {
        qBody.innerHTML = '';
        let okCnt = 0, badCnt = 0, totalUsd = 0;
        queue.forEach((r, idx) => {
            if (r.valid) { okCnt++; totalUsd += r.usd; } else { badCnt++; }
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><div class="nv-ord-copy"><b>${r.phone}</b><span class="nv-ord-recip" style="font-size:12px">${r.op}</span></div></td>
                <td>${r.type}</td>
                <td><span class="nv-pill ${r.valid ? 'is-good' : 'is-bad'}">${r.valid ? 'Valid' : (r.reason || 'Invalid')}</span></td>
                <td class="is-right"><b>${fmtLocal(r.usd)}</b></td>
                <td class="is-right"><button type="button" class="nv-sn-del" style="display:inline-grid;place-items:center;width:28px;height:28px;border-radius:8px;color:var(--nv-muted)" aria-label="Remove"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button></td>
            `;
            tr.querySelector('button').addEventListener('click', () => {
                queue.splice(idx, 1);
                renderQueue();
            });
            qBody.appendChild(tr);
        });
        const has = queue.length > 0;
        qCard.hidden = !has;
        if (!has) filePill.hidden = true;
        qSub.textContent = badCnt
            ? `${okCnt} valid, ${badCnt} invalid (invalid rows will be skipped)`
            : `${okCnt} ${okCnt === 1 ? 'recipient' : 'recipients'} ready to process`;
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
        const wObj = W ? W.get(walCode) : null;
        const debitNative = W ? W.nativeFromUsd(totalUsd, walCode) : totalUsd;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(totalUsd);
        const availFmt = (W && wObj) ? W.fmtNative(wObj.amount, walCode) : fmtLocal(0);
        const affordable = okCnt === 0 ? true : (W ? W.canAfford(totalUsd, walCode) : true);

        document.getElementById('nv-blk-sum-cnt').textContent = String(queue.length);
        document.getElementById('nv-blk-sum-ok').textContent = String(okCnt);
        document.getElementById('nv-blk-valid-tag').textContent = `${okCnt} valid`;
        document.getElementById('nv-blk-sum-total').textContent = debitFmt;
        document.getElementById('nv-blk-sum-debit').textContent = okCnt > 0 ? debitFmt : '-';
        document.getElementById('nv-blk-sum-bal').textContent = availFmt;
        if (warnEl) {
            if (okCnt > 0 && !affordable) {
                warnEl.textContent = `Insufficient ${walCode} wallet balance. Need ${debitFmt}, available ${availFmt}.`;
                warnEl.hidden = false;
            } else {
                warnEl.hidden = true;
            }
        }
        submitBtn.disabled = okCnt === 0 || !affordable;
        submitBtn.style.opacity = (okCnt === 0 || !affordable) ? '0.55' : '1';
    }

    if (walletSel) walletSel.addEventListener('change', renderQueue);
    window.addEventListener('nv:customer:wallets', () => {
        syncWalletSelect();
        renderQueue();
    });

    document.getElementById('nv-blk-addrow').addEventListener('click', () => {
        const raw = document.getElementById('nv-blk-phone').value.replace(/\D+/g, '');
        if (raw.length < 7) { showToast('Enter a valid phone number'); return; }
        const m = MARKETS[rowCc];
        const isData = typeSel.value === 'Mobile data';
        let usd = parseFloat(document.getElementById('nv-blk-usd').value) || 0;
        let lbl = 'Airtime';
        if (isData) {
            const [pUsd, pName] = document.getElementById('nv-blk-plan').value.split('|');
            usd = parseFloat(pUsd) || 7;
            lbl = `${pName} Data`;
        }
        queue.unshift({ phone: `${m.dial} ${raw}`, op: opSel.value || 'Mobile', type: lbl, usd, valid: usd >= 1, reason: usd < 1 ? ('Min ' + fmtLocal(1)) : '' });
        document.getElementById('nv-blk-phone').value = '';
        renderQueue();
        showToast('Row added to batch queue');
    });

    function clearQueue() {
        queue = [];
        filePill.hidden = true;
        fileInput.value = '';
        renderQueue();
    }
    document.getElementById('nv-blk-clear').addEventListener('click', clearQueue);
    document.getElementById('nv-blk-clear-file').addEventListener('click', clearQueue);

    /* CSV Template Download & Drag/Drop Parse */
    document.getElementById('nv-blk-dl-tpl').addEventListener('click', () => {
        const csv = 'phone,network,type,amount_usd\n+2348035510912,MTN Nigeria,Airtime,10\n+233248810924,MTN Ghana,Monthly 10 GB Data,7\n';
        const a = document.createElement('a');
        a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
        a.download = 'nesvra-bulk-recharge-template.csv';
        a.click();
    });
    document.getElementById('nv-blk-sample').addEventListener('click', () => {
        queue = [
            { phone: '+234 803 551 0912', op: 'MTN Nigeria',    type: 'Airtime',            usd: 10.00, valid: true },
            { phone: '+234 802 908 4412', op: 'Airtel Nigeria', type: 'Monthly 10 GB Data', usd: 7.00,  valid: true },
            { phone: '+254 712 340 981',  op: 'Safaricom',      type: 'Airtime',            usd: 15.00, valid: true },
        ];
        fileNameEl.textContent = 'sample-batch.csv';
        fileSubEl.textContent = '3 rows processed · 3 valid';
        filePill.hidden = false;
        renderQueue();
        qCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        showToast('Processed 3 sample recipients');
    });

    const drop = document.getElementById('nv-blk-drop');
    const fileInput = document.getElementById('nv-blk-file');
    document.getElementById('nv-blk-browse').addEventListener('click', (e) => { e.stopPropagation(); fileInput.click(); });
    drop.addEventListener('click', () => fileInput.click());
    drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('is-drag'); });
    drop.addEventListener('dragleave', () => drop.classList.remove('is-drag'));
    drop.addEventListener('drop', (e) => {
        e.preventDefault(); drop.classList.remove('is-drag');
        if (e.dataTransfer?.files?.[0]) parseCsv(e.dataTransfer.files[0]);
    });
    fileInput.addEventListener('change', () => { if (fileInput.files?.[0]) parseCsv(fileInput.files[0]); });

    function parseCsv(file) {
        const reader = new FileReader();
        reader.onload = () => {
            const lines = String(reader.result || '').split(/\r?\n/).filter((l) => l.trim());
            const added = [];
            lines.forEach((l, i) => {
                const cols = l.split(',').map((s) => s.trim());
                if (i === 0 && /phone/i.test(cols[0])) return;
                const phone = cols[0] || '';
                const digits = phone.replace(/\D+/g, '');
                const usd = parseFloat(cols[3] || '0');
                const badPhone = digits.length < 7;
                const badUsd = isNaN(usd) || usd < 1;
                if (phone) {
                    added.push({
                        phone,
                        op: cols[1] || 'Mobile',
                        type: cols[2] || 'Airtime',
                        usd: isNaN(usd) ? 0 : usd,
                        valid: !badPhone && !badUsd,
                        reason: badPhone ? 'Bad number' : (badUsd ? ('Min ' + fmtLocal(1)) : ''),
                    });
                }
            });
            fileInput.value = '';
            if (!added.length) {
                showToast('No recipient rows found in CSV');
                return;
            }
            const ok = added.filter((r) => r.valid).length;
            queue = [...added, ...queue];
            fileNameEl.textContent = file.name;
            fileSubEl.textContent = `${added.length} rows processed · ${ok} valid`;
            filePill.hidden = false;
            renderQueue();
            qCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            showToast(`Processed ${added.length} rows from ${file.name}`);
        };
        reader.readAsText(file);
    }

    const hBody = document.getElementById('nv-blk-hbody');
    const hBadge = document.getElementById('nv-blk-hcnt');
    const titleInp = document.getElementById('nv-blk-title');

    document.getElementById('nv-blk-submit').addEventListener('click', async () => {
        const valid = queue.filter((r) => r.valid);
        if (!valid.length) { showToast('Drop a CSV or add at least 1 valid recipient'); return; }
        const sum = valid.reduce((a, b) => a + b.usd, 0);
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
        if (W && !W.canAfford(sum, walCode)) {
            showToast(`Insufficient ${walCode} wallet balance`);
            renderQueue();
            return;
        }
        const debitNative = W ? W.nativeFromUsd(sum, walCode) : sum;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(sum);
        const label = (titleInp.value || '').trim() || (filePill.hidden ? 'Manual bulk batch' : fileNameEl.textContent.replace(/\.csv$/i, ''));
        const bId = 'BTH-' + Math.floor(3100 + Math.random() * 899);
        const ref = 'TXN-' + Math.floor(990500 + Math.random() * 9000);
        const dateStr = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

        submitBtn.disabled = true;
        try {
            if (API) {
                await API.dispatch('recharge.bulk', {
                    batch_id: bId,
                    title: label,
                    wallet: walCode,
                    total_usd: sum,
                    total_native: debitNative,
                    count: queue.length,
                    valid_count: valid.length,
                    items: valid,
                });
            }
            if (W && !W.debitUsd(sum, walCode)) {
                showToast(`Insufficient ${walCode} wallet balance`);
                renderQueue();
                return;
            }
            syncWalletSelect(walCode);
        } catch (err) {
            showToast((err && err.message) || 'Bulk recharge failed');
            renderQueue();
            return;
        }

        const rcpPayload = JSON.stringify({
            inv: ref, order: bId, ref,
            item: `Bulk recharge: ${label} (${valid.length}/${queue.length})`,
            date: dateStr, method: `${walCode} Wallet`,
            localSub: debitFmt, localFee: W ? W.fmtNative(0, walCode) : fmtLocal(0), localTotal: debitFmt,
        });

        const tr = document.createElement('tr');
        tr.setAttribute('data-blk-hrow', '');
        tr.dataset.batchId = bId;
        tr.dataset.title = label;
        tr.dataset.date = dateStr;
        tr.dataset.total = debitFmt;
        tr.dataset.q = `${bId} ${label}`.toLowerCase();
        batchItemsStore[bId] = queue.map((r) => ({
            phone: r.phone || r.raw || '-',
            network: r.net || r.op || r.network || 'Network',
            plan: r.plan || (r.type || (r.mode === 'data' ? 'Mobile Data' : ('Airtime · ' + fmtLocal(Number(r.usd || 0))))),
            usd: Number(r.usd || 0),
            status: r.valid ? 'Delivered' : 'Failed',
            reason: r.valid ? '' : (r.reason || r.err || 'Invalid recipient row'),
        }));
        tr.innerHTML = `
            <td><div class="nv-ord-copy"><b></b><span class="nv-mono">${bId}</span></div></td>
            <td data-hide-phone class="nv-blk-hdeliv">${valid.length} / ${queue.length} sent</td>
            <td data-hide-phone>${dateStr}</td>
            <td><span class="nv-pill nv-blk-hpill is-good">Completed</span></td>
            <td class="is-right"><b>${debitFmt}</b></td>
            <td class="is-right">
                <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" data-blk-view="${bId}" style="height:30px;padding:0 11px;font-size:12px">View items</button>
                    <button type="button" class="nv-link-pill" data-rcp-btn style="height:30px;padding:0 11px;font-size:12px">Receipt</button>
                </div>
            </td>
        `;
        tr.querySelector('b').textContent = label;
        tr.querySelector('[data-rcp-btn]').setAttribute('data-rcp-open', rcpPayload);
        hBody.prepend(tr);
        hRows.unshift(tr);
        hBadge.textContent = String(hRows.length);

        titleInp.value = '';
        clearQueue();
        switchTab('history');
        showToast(`Submitted ${bId} (${valid.length} recipients · ${debitFmt} from ${walCode})`);
    });

    const hRows = Array.from(document.querySelectorAll('[data-blk-hrow]'));
    document.getElementById('nv-blk-hq').addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        hRows.forEach((r) => { r.style.display = !q || r.dataset.q.includes(q) ? '' : 'none'; });
    });

    /* Batch Items Breakdown Modal (synced with Merchant Bulk Orders) */
    const dModal = document.getElementById('nv-blk-detail-modal');
    const dBody = document.getElementById('nv-blk-dbody');
    const dSum = document.getElementById('nv-blk-dsummary');
    const dFoot = document.getElementById('nv-blk-dfoot');
    const dQ = document.getElementById('nv-blk-dq');
    let curBatchId = '';
    let curDF = 'all';

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function syncParentRow(id) {
        const items = batchItemsStore[id] || [];
        const tr = hBody.querySelector(`tr[data-batch-id="${CSS.escape(id)}"]`);
        if (!tr) return;
        const okCnt = items.filter((i) => i.status === 'Delivered').length;
        const totCnt = items.length;
        const anyFail = items.some((i) => i.status === 'Failed');
        const anyOk = okCnt > 0;
        const st = !anyFail ? 'Completed' : (anyOk ? 'Partial' : 'Failed');
        const dc = tr.querySelector('.nv-blk-hdeliv');
        const pill = tr.querySelector('.nv-blk-hpill');
        if (dc) dc.textContent = `${okCnt} / ${totCnt} sent`;
        if (pill) {
            pill.textContent = st;
            pill.className = 'nv-pill nv-blk-hpill ' + (st === 'Completed' ? 'is-good' : (st === 'Partial' ? 'is-warn' : 'is-bad'));
        }
    }

    function renderBreakdown() {
        const items = batchItemsStore[curBatchId] || [];
        const q = (dQ.value || '').trim().toLowerCase();
        const delivCnt = items.filter((i) => i.status === 'Delivered').length;
        const failCnt = items.filter((i) => i.status === 'Failed').length;
        const tr = hBody.querySelector(`tr[data-batch-id="${CSS.escape(curBatchId)}"]`);
        const totLbl = (tr && tr.dataset.total) || '';

        dSum.innerHTML = `
            <span class="nv-pill is-good">${delivCnt} delivered</span>
            ${failCnt > 0 ? `<span class="nv-pill is-bad">${failCnt} failed</span>` : ''}
            ${totLbl ? `<span class="nv-pill is-info">Total: ${esc(totLbl)}</span>` : ''}`;
        dFoot.hidden = failCnt === 0;

        const filtered = items.map((item, idx) => ({ item, idx })).filter(({ item }) => {
            const stOk = curDF === 'all' || item.status.toLowerCase() === curDF;
            const qOk = !q || `${item.phone} ${item.network} ${item.plan} ${item.reason}`.toLowerCase().includes(q);
            return stOk && qOk;
        });

        if (!filtered.length) {
            dBody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--nv-muted)">No items match this filter.</td></tr>';
            return;
        }
        dBody.innerHTML = filtered.map(({ item, idx }) => {
            const isFail = item.status === 'Failed';
            return `<tr>
                <td data-label="Recipient"><b class="nv-mono">${esc(item.phone)}</b></td>
                <td data-label="Network">${esc(item.network)}</td>
                <td data-label="Plan"><span class="nv-muted">${esc(item.plan)}</span></td>
                <td data-label="Amount" class="is-num"><b>${fmtLocal(Number(item.usd || 0))}</b></td>
                <td data-label="Status" style="white-space:normal;min-width:190px;max-width:250px">
                    <span class="nv-pill ${isFail ? 'is-bad' : 'is-good'}">${esc(item.status)}</span>
                    ${isFail && item.reason ? `<div style="font-size:11.5px;margin-top:4px;color:#B91C1C;white-space:normal;line-height:1.35;overflow-wrap:anywhere">${esc(item.reason)}</div>` : ''}
                </td>
                <td data-label="Action" class="is-num">
                    ${isFail ? `<button type="button" class="nv-pbtn nv-pbtn--add" data-blk-retry="${idx}" style="height:28px;padding:0 11px;font-size:11.5px">Retry</button>` : '<span class="nv-muted" style="font-size:12px">Done</span>'}
                </td>
            </tr>`;
        }).join('');

        dBody.querySelectorAll('[data-blk-retry]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.blkRetry, 10);
                if (!batchItemsStore[curBatchId] || !batchItemsStore[curBatchId][i]) return;
                batchItemsStore[curBatchId][i].status = 'Delivered';
                batchItemsStore[curBatchId][i].reason = '';
                syncParentRow(curBatchId);
                renderBreakdown();
                showToast('Recipient retried and delivered');
            });
        });
    }

    hBody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-blk-view]');
        if (!btn) return;
        curBatchId = btn.dataset.blkView;
        const tr = btn.closest('tr');
        document.getElementById('nv-blk-dmeta').textContent = `${curBatchId} · ${(tr && tr.dataset.date) || ''}`;
        document.getElementById('nv-blk-dtitle').textContent = (tr && tr.dataset.title) || 'Batch breakdown';
        curDF = 'all';
        dQ.value = '';
        dModal.querySelectorAll('[data-blk-df]').forEach((x) => {
            const on = x.dataset.blkDf === 'all';
            x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        renderBreakdown();
        dModal.hidden = false;
    });

    dModal.querySelectorAll('[data-blk-dclose]').forEach((el) => el.addEventListener('click', () => { dModal.hidden = true; }));
    dModal.querySelectorAll('[data-blk-df]').forEach((p) => p.addEventListener('click', () => {
        dModal.querySelectorAll('[data-blk-df]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
        p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
        curDF = p.dataset.blkDf;
        renderBreakdown();
    }));
    dQ.addEventListener('input', renderBreakdown);

    document.getElementById('nv-blk-dlfail').addEventListener('click', () => {
        const failed = (batchItemsStore[curBatchId] || []).filter((i) => i.status === 'Failed');
        if (!failed.length) return;
        const lines = ['phone,network,plan,failure_reason'];
        failed.forEach((f) => lines.push(`"${f.phone}","${f.network}","${f.plan}","${f.reason}"`));
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' }));
        a.download = `${curBatchId.toLowerCase()}-failed-rows.csv`;
        a.click();
        showToast(`Downloaded ${failed.length} failed row(s)`);
    });

    document.getElementById('nv-blk-retryall').addEventListener('click', () => {
        const items = batchItemsStore[curBatchId] || [];
        let n = 0;
        items.forEach((i) => {
            if (i.status === 'Failed') { i.status = 'Delivered'; i.reason = ''; n++; }
        });
        syncParentRow(curBatchId);
        renderBreakdown();
        showToast(`Retried ${n} failed row(s)`);
    });

    renderQueue();
})();
</script>
