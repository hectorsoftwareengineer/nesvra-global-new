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
$usdAvail = 248.50;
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

.nv-rcg-navy {
	position: relative;
	overflow: hidden;
	border-radius: 22px;
	padding: 24px;
	background:
		radial-gradient(85% 85% at 95% 5%, rgba(255, 138, 0, 0.24) 0%, transparent 60%),
		linear-gradient(145deg, #061B52 0%, #0A2875 100%);
	color: #FFFFFF;
	box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-rcg-navy__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
.nv-rcg-navy__tag { font-family: var(--nv-mono); font-size: 10.5px; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,0.14); color: rgba(255,255,255,0.9); }
.nv-rcg-navy__hero { margin-bottom: 18px; }
.nv-rcg-navy__hero small { display: block; font-size: 12px; color: rgba(255,255,255,0.72); }
.nv-rcg-navy__hero b { display: block; font-size: 34px; font-weight: 600; letter-spacing: -0.03em; line-height: 1.1; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-rcg-navy__dl { display: flex; flex-direction: column; gap: 10px; padding: 14px 0; border-top: 1px solid rgba(255,255,255,0.14); border-bottom: 1px solid rgba(255,255,255,0.14); margin-bottom: 18px; font-size: 13px; }
.nv-rcg-navy__dl > div { display: flex; justify-content: space-between; gap: 12px; }
.nv-rcg-navy__dl span { color: rgba(255,255,255,0.72); }
.nv-rcg-navy__dl b { color: #FFFFFF; font-weight: 600; text-align: right; }
.nv-rcg-navy__lbl { display: block; font-size: 11.5px; color: rgba(255,255,255,0.72); margin-bottom: 6px; }
.nv-rcg-navy__inp {
	width: 100%;
	height: 40px;
	padding: 0 12px;
	border-radius: 11px;
	background: rgba(255,255,255,0.10);
	border: 1px solid rgba(255,255,255,0.18);
	color: #FFFFFF;
	font: inherit;
	font-size: 13px;
	outline: none;
	margin-bottom: 14px;
}
.nv-rcg-navy__inp::placeholder { color: rgba(255,255,255,0.5); }
.nv-rcg-navy__inp:focus { border-color: #FF8A00; background: rgba(255,255,255,0.14); }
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
                                <option value="0.8|Daily 1 GB">Daily 1 GB ($0.80)</option>
                                <option value="2.5|Weekly 3 GB">Weekly 3 GB ($2.50)</option>
                                <option value="7|Monthly 10 GB" selected>Monthly 10 GB ($7.00)</option>
                                <option value="14|Monthly 25 GB">Monthly 25 GB ($14.00)</option>
                                <option value="32|Mega 75 GB">Mega 75 GB ($32.00)</option>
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

            <!-- Right Column: Navy Batch Summary Spotlight -->
            <aside style="display:flex;flex-direction:column;gap:14px">
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">Batch summary</span>
                        <span class="nv-rcg-navy__tag" id="nv-blk-valid-tag">0 valid</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>Total payable</small>
                        <b id="nv-blk-sum-total"><?= nv_fmt_local(0) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipients</span><b id="nv-blk-sum-cnt">0</b></div>
                        <div><span>Valid rows</span><b id="nv-blk-sum-ok">0</b></div>
                        <div><span>Pay from</span><span><?php nv_render_wallet_select('nv-blk-wallet', 'USD', ''); ?></span></div>
                        <div><span>Fee</span><b>$0.00</b></div>
                    </div>
                    <label class="nv-rcg-navy__lbl" for="nv-blk-title">Batch name (optional)</label>
                    <input type="text" id="nv-blk-title" class="nv-rcg-navy__inp" placeholder="e.g. Lagos field team monthly">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-blk-submit" style="width:100%;height:44px;font-size:14px">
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
                            <th class="is-right">Receipt</th>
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
                            <tr data-blk-hrow data-q="<?= htmlspecialchars(strtolower($b['id'] . ' ' . $b['title']), ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td data-hide-phone><?= (int) $b['ok'] ?> / <?= (int) $b['count'] ?> sent</td>
                                <td data-hide-phone><?= htmlspecialchars($b['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill <?= $statusCls($b['status']) ?>"><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right"><b><?= nv_fmt_local($b['usd']) ?></b></td>
                                <td class="is-right">
                                    <?php if ($b['status'] !== 'Failed'): ?>
                                        <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcp ?>" style="height:30px;padding:0 11px;font-size:12px">Receipt</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>
<div class="nv-toast" id="nv-blk-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const MARKETS = <?= json_encode($nvRtMarkets) ?>;
    const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const sym = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const dec = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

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
        document.getElementById('nv-blk-sum-cnt').textContent = String(queue.length);
        document.getElementById('nv-blk-sum-ok').textContent = String(okCnt);
        document.getElementById('nv-blk-valid-tag').textContent = `${okCnt} valid`;
        document.getElementById('nv-blk-sum-total').textContent = fmtLocal(totalUsd);
        submitBtn.disabled = okCnt === 0;
        submitBtn.style.opacity = okCnt === 0 ? '0.55' : '1';
    }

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
        queue.unshift({ phone: `${m.dial} ${raw}`, op: opSel.value || 'Mobile', type: lbl, usd, valid: usd >= 1, reason: usd < 1 ? 'Min $1.00' : '' });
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
                        reason: badPhone ? 'Bad number' : (badUsd ? 'Min $1.00' : ''),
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

    document.getElementById('nv-blk-submit').addEventListener('click', () => {
        const valid = queue.filter((r) => r.valid);
        if (!valid.length) { showToast('Drop a CSV or add at least 1 valid recipient'); return; }
        const sum = valid.reduce((a, b) => a + b.usd, 0);
        const label = (titleInp.value || '').trim() || (filePill.hidden ? 'Manual bulk batch' : fileNameEl.textContent.replace(/\.csv$/i, ''));
        const bId = 'BTH-' + Math.floor(3100 + Math.random() * 899);
        const ref = 'TXN-' + Math.floor(990500 + Math.random() * 9000);
        const dateStr = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

        const rcpPayload = JSON.stringify({
            inv: ref, order: bId, ref,
            item: `Bulk recharge: ${label} (${valid.length}/${queue.length})`,
            date: dateStr, method: 'USD Wallet',
            localSub: fmtLocal(sum), localFee: fmtLocal(0), localTotal: fmtLocal(sum),
        });

        const tr = document.createElement('tr');
        tr.setAttribute('data-blk-hrow', '');
        tr.dataset.q = `${bId} ${label}`.toLowerCase();
        tr.innerHTML = `
            <td><div class="nv-ord-copy"><b></b><span class="nv-mono">${bId}</span></div></td>
            <td data-hide-phone>${valid.length} / ${queue.length} sent</td>
            <td data-hide-phone>${dateStr}</td>
            <td><span class="nv-pill is-good">Completed</span></td>
            <td class="is-right"><b>${fmtLocal(sum)}</b></td>
            <td class="is-right"><button type="button" class="nv-link-pill" style="height:30px;padding:0 11px;font-size:12px">Receipt</button></td>
        `;
        tr.querySelector('b').textContent = label;
        tr.querySelector('[data-rcp-open], button').setAttribute('data-rcp-open', rcpPayload);
        hBody.prepend(tr);
        hRows.unshift(tr);
        hBadge.textContent = String(hRows.length);

        titleInp.value = '';
        clearQueue();
        switchTab('history');
        showToast(`Submitted ${bId} (${valid.length} recipients · ${fmtLocal(sum)})`);
    });

    const hRows = Array.from(document.querySelectorAll('[data-blk-hrow]'));
    document.getElementById('nv-blk-hq').addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        hRows.forEach((r) => { r.style.display = !q || r.dataset.q.includes(q) ? '' : 'none'; });
    });

    renderQueue();
})();
</script>
