<?php

declare(strict_types=1);
/**
 * Corporate Bulk Orders & History (app/corporate/pages/bulk.php)
 * Consolidates bulk, bulk-order, bulk-airtime, and orders routes into 3 tabs:
 * - Tab 1: Upload CSV (drag & drop + real CSV parsing + validation + inline editing + Aurora summary)
 * - Tab 2: Manual batch (dynamic add/remove rows + Product type/Product + Aurora summary)
 * - Tab 3: Order & batch history (search + status filter + Breakdown modal with inline Edit & Retry)
 */

$defaultTab = 'csv';
if ($requestedSlug === 'orders') {
    $defaultTab = 'history';
}
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['csv', 'manual', 'history'], true) ? $rawTab : $defaultTab;

$curRate   = (float) ($nvCurMeta['rate'] ?? 1);
$curSym    = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec    = (int) ($nvCurMeta['decimals'] ?? 2);
$singleThr = (float) ($nvCorpProfile['single_approval_usd'] ?? 500.0);
$dualThr   = (float) ($nvCorpProfile['dual_approval_usd'] ?? 5000.0);
$deptNames = array_column($nvCorpDepartments, 'name');

$nvBulkWallets = [];
foreach (($nvCorpWallets ?? []) as $w) {
    $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
    $wRate = (float) ($w['rate'] ?? 0);
    if ($wRate <= 0 && function_exists('nv_wallet_to_usd')) {
        $oneUsd = nv_wallet_to_usd(1.0, $wCode);
        $wRate = $oneUsd > 0 ? (1.0 / $oneUsd) : 1.0;
    }
    if ($wRate <= 0) {
        $wRate = 1.0;
    }
    $nvBulkWallets[] = [
        'code'     => $wCode,
        'name'     => (string) ($w['name'] ?? $wCode),
        'symbol'   => (string) ($w['symbol'] ?? '$'),
        'amount'   => (float) ($w['amount'] ?? 0),
        'decimals' => (int) ($w['decimals'] ?? 2),
        'rate'     => $wRate,
    ];
}
$nvBulkDefaultWallet = strtoupper((string) ($nvCorpDefaultWallet ?? 'USD'));
if (!empty($nvBulkWallets)) {
    $hasDefaultWallet = false;
    foreach ($nvBulkWallets as $bw) {
        if ($bw['code'] === $nvBulkDefaultWallet) {
            $hasDefaultWallet = true;
            break;
        }
    }
    if (!$hasDefaultWallet) {
        $nvBulkDefaultWallet = $nvBulkWallets[0]['code'];
    }
}

$nvCorpDefaultCountry = (string) ($nvCorpDefaultCountry ?? 'NG');
$nvCorpTelecomRaw = is_array($nvCorpTelecomByCountry ?? null) ? $nvCorpTelecomByCountry : [];
$nvCorpSlimTelecom = [];
foreach ($nvCorpTelecomRaw as $cc => $meta) {
    $slimOps = [];
    foreach (($meta['operators'] ?? []) as $op) {
        $slimPlans = [];
        foreach (($op['data_plans'] ?? []) as $dp) {
            $slimPlans[] = [
                'sku'       => (string) ($dp['sku'] ?? ''),
                'label'     => (string) ($dp['label'] ?? ''),
                'validity'  => (string) ($dp['validity'] ?? ''),
                'price_usd' => (float) ($dp['price_usd'] ?? 0),
            ];
        }
        $slimOps[] = [
            'name'       => (string) ($op['name'] ?? ''),
            'data_plans' => $slimPlans,
        ];
    }
    $nvCorpSlimTelecom[$cc] = [
        'code'      => (string) ($meta['code'] ?? $cc),
        'name'      => (string) ($meta['name'] ?? $cc),
        'dial'      => (string) ($meta['dial'] ?? ''),
        'example'   => (string) ($meta['example'] ?? ''),
        'operators' => $slimOps,
    ];
}
?>
<style>
.nv-cblk-drop {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    box-sizing: border-box;
    border: 2px dashed var(--nv-line-2);
    border-radius: 16px;
    padding: 34px 20px;
    text-align: center;
    background: var(--nv-card-2);
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-cblk-drop:hover,
.nv-cblk-drop.is-drag {
    border-color: var(--nv-accent);
    background: rgba(255, 138, 0, 0.05);
}
.nv-cblk-drop__ico {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    margin-bottom: 4px;
    background: rgba(255, 138, 0, 0.12);
    color: var(--nv-accent);
}
.nv-cblk-qinp {
    width: 100%;
    min-width: 130px;
    height: 34px;
    padding: 0 10px;
    border-radius: 9px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 12.5px/1.2 var(--nv-font);
    outline: 0;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.nv-cblk-qinp:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-cblk-qinp.is-invalid {
    border-color: #DC2626;
    background: rgba(220, 38, 38, 0.04);
}
.nv-cblk-qinp--amt {
    min-width: 84px;
    max-width: 108px;
    text-align: right;
    font-variant-numeric: tabular-nums;
}
.nv-cblk-row {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
}
.nv-cblk-row.is-invalid {
    border-color: rgba(220, 38, 38, 0.45);
    background: rgba(220, 38, 38, 0.03);
}
.nv-cblk-row__top {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
    gap: 10px;
}
.nv-cblk-row__bot {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 124px 40px;
    gap: 10px;
    align-items: end;
}
.nv-cblk-row__top > *,
.nv-cblk-row__bot > * {
    min-width: 0;
}
.nv-cblk-row .nv-input {
    width: 100%;
    box-sizing: border-box;
}
.nv-cblk-row__lbl {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--nv-muted);
    margin-bottom: 5px;
}
@media (max-width: 560px) {
    .nv-cblk-row__top {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-cblk-row__bot {
        grid-template-columns: minmax(0, 1fr) 40px;
    }
    .nv-cblk-row__recip {
        grid-column: 1 / -1;
    }
}
.nv-cblk-retry-edit {
    display: flex;
    gap: 6px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 8px;
}
.nv-cblk-retry-edit .nv-cblk-qinp {
    flex: 1 1 180px;
    min-width: 160px;
}
.nv-cblk-meta-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 10px 0 14px;
}
.nv-cblk-debit {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
    margin: -6px 0 12px;
    padding: 8px 11px;
    border-radius: 10px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
    color: var(--nv-ink-2);
    font-variant-numeric: tabular-nums;
}
.nv-cblk-debit strong {
    color: var(--nv-ink);
    font-weight: 700;
}
.nv-cblk-balwarn {
    margin: -6px 0 12px;
    padding: 9px 11px;
    border-radius: 10px;
    border: 1px solid rgba(220, 38, 38, 0.32);
    background: rgba(220, 38, 38, 0.08);
    color: #DC2626;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
}
.nv-pbtn--add.is-blocked {
    opacity: 0.65;
}
</style>

<div class="nv-ov" id="nv-cblk-page">
    <nav class="nv-tabs" role="tablist" aria-label="Corporate bulk order sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'csv' ? ' is-active' : '' ?>" data-cblk-tab="csv" role="tab" aria-selected="<?= $activeTab === 'csv' ? 'true' : 'false' ?>">Upload CSV</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'manual' ? ' is-active' : '' ?>" data-cblk-tab="manual" role="tab" aria-selected="<?= $activeTab === 'manual' ? 'true' : 'false' ?>">Manual batch</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-cblk-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">Order &amp; batch history <span class="nv-tabs__badge" id="nv-cblk-hcnt"><?= count($nvCorpBatches) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Upload CSV -->
    <div data-cblk-panel="csv"<?= $activeTab === 'csv' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Upload batch CSV</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Columns: <code>recipient, product, amount_usd</code></p>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="nv-btn-ghost" id="nv-cblk-sample" style="height:36px;padding:0 14px">Download sample CSV</button>
                    </div>
                </div>

                <label class="nv-cblk-drop" id="nv-cblk-drop" for="nv-cblk-file" tabindex="0" role="button" aria-label="Upload CSV file">
                    <input type="file" id="nv-cblk-file" accept=".csv,text/csv" hidden>
                    <span class="nv-cblk-drop__ico" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </span>
                    <strong style="display:block;font-size:15px;color:var(--nv-ink)">Drop your CSV file here or click to browse</strong>
                    <small class="nv-muted" style="display:block;margin-top:2px">Every row is validated immediately in your browser. Fix or remove invalid rows before submitting.</small>
                </label>

                <div id="nv-cblk-queue-wrap" hidden style="margin-top:18px">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
                        <div>
                            <h3 style="margin:0;font-size:14.5px;font-weight:700;color:var(--nv-ink)">Preview queue (<span id="nv-cblk-qfile">CSV</span>)</h3>
                            <small class="nv-muted" id="nv-cblk-qmeta" style="display:block;margin-top:2px">0 rows loaded</small>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap">
                            <button type="button" class="nv-btn-ghost" id="nv-cblk-qadd" style="height:32px;padding:0 12px;font-size:12px">+ Add row</button>
                            <button type="button" class="nv-btn-ghost" id="nv-cblk-qclear" style="height:32px;padding:0 12px;font-size:12px">Clear queue</button>
                        </div>
                    </div>

                    <div id="nv-cblk-qwarn" hidden style="margin-bottom:10px;padding:10px 12px;border-radius:10px;border:1px solid rgba(220,38,38,0.28);background:rgba(220,38,38,0.06);color:#B91C1C;font-size:12.5px;font-weight:500"></div>

                    <div class="nv-table-wrap" style="overflow-x:auto">
                        <table class="nv-table nv-table--cards" id="nv-cblk-qtable">
                            <thead>
                                <tr>
                                    <th>Recipient</th>
                                    <th>Product</th>
                                    <th class="is-num">Amount (USD)</th>
                                    <th>Validation</th>
                                    <th class="is-num">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="nv-cblk-qbody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-cblk-csv-pill">0 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated total (valid rows)</small>
                    <b id="nv-cblk-csv-tot"><?= nv_fmt_local(0) ?></b>
                    <span id="nv-cblk-csv-sub">0 valid · 0 invalid</span>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Valid rows</span><b id="nv-cblk-csv-valid">0</b></div>
                    <div><span>Invalid rows</span><b id="nv-cblk-csv-invalid">0</b></div>
                    <div style="align-items:center"><span>Governance rule</span><span class="nv-pill is-good" id="nv-cblk-csv-rule">Auto-approved</span></div>
                </div>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-csv-wallet">Pay from wallet</label>
                <select id="nv-cblk-csv-wallet" class="nv-rcg-navy__inp" style="margin-bottom:12px">
                    <?php foreach ($nvBulkWallets as $bw):
                        $bwBal = $bw['symbol'] . number_format((float) $bw['amount'], (int) $bw['decimals']);
                    ?>
                        <option value="<?= htmlspecialchars($bw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $bw['code'] === $nvBulkDefaultWallet ? ' selected' : '' ?>><?= htmlspecialchars($bw['code'] . ' (' . $bwBal . ')', ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="nv-cblk-debit" id="nv-cblk-csv-debit" aria-live="polite"></div>
                <div class="nv-cblk-balwarn" id="nv-cblk-csv-balwarn" role="alert" hidden></div>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-csv-dept">Department / Cost centre</label>
                <select id="nv-cblk-csv-dept" class="nv-rcg-navy__inp" style="margin-bottom:12px">
                    <?php foreach ($deptNames as $d): ?>
                        <option value="<?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-csv-name">Batch name</label>
                <input type="text" id="nv-cblk-csv-name" class="nv-rcg-navy__inp" placeholder="e.g. Q4 Sales Gift Cards" style="margin-bottom:16px">

                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cblk-csv-submit" style="width:100%;height:42px;justify-content:center">Submit CSV batch</button>
            </section>
        </div>
    </div>

    <!-- Tab 2: Manual Batch -->
    <div data-cblk-panel="manual"<?= $activeTab === 'manual' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Manual batch builder</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Add recipients across gift cards, airtime &amp; data, or digital products.</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <label for="nv-cblk-mcountry" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">Country for airtime &amp; data</label>
                        <select id="nv-cblk-mcountry" class="nv-mkt-sort" style="height:36px;min-width:190px;max-width:250px" aria-label="Country for airtime and data">
                            <?php foreach ($nvCorpSlimTelecom as $cc => $meta): ?>
                                <option value="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"<?= $cc === $nvCorpDefaultCountry ? ' selected' : '' ?>><?= htmlspecialchars($meta['code'] . ' · ' . $meta['name'] . ($meta['dial'] !== '' ? ' (' . $meta['dial'] . ')' : ''), ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" class="nv-btn-ghost" id="nv-cblk-madd" style="height:36px;padding:0 14px">+ Add row</button>
                    </div>
                </div>

                <div id="nv-cblk-mrows" style="display:flex;flex-direction:column;gap:12px"></div>

                <div class="nv-empty" id="nv-cblk-mempty" hidden style="padding:40px 20px">
                    <span class="nv-empty__icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </span>
                    <b>No manual rows added</b>
                    <p>Add recipient rows to build a corporate reward or allowance batch.</p>
                    <button type="button" class="nv-btn-ghost" id="nv-cblk-mempty-add" style="margin-top:6px;height:36px;padding:0 16px">+ Add first row</button>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-cblk-man-pill">0 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated total (valid rows)</small>
                    <b id="nv-cblk-man-tot"><?= nv_fmt_local(0) ?></b>
                    <span id="nv-cblk-man-sub">0 valid · 0 invalid</span>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Valid rows</span><b id="nv-cblk-man-valid">0</b></div>
                    <div><span>Invalid rows</span><b id="nv-cblk-man-invalid">0</b></div>
                    <div style="align-items:center"><span>Governance rule</span><span class="nv-pill is-good" id="nv-cblk-man-rule">Auto-approved</span></div>
                </div>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-man-wallet">Pay from wallet</label>
                <select id="nv-cblk-man-wallet" class="nv-rcg-navy__inp" style="margin-bottom:12px">
                    <?php foreach ($nvBulkWallets as $bw):
                        $bwBal = $bw['symbol'] . number_format((float) $bw['amount'], (int) $bw['decimals']);
                    ?>
                        <option value="<?= htmlspecialchars($bw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $bw['code'] === $nvBulkDefaultWallet ? ' selected' : '' ?>><?= htmlspecialchars($bw['code'] . ' (' . $bwBal . ')', ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="nv-cblk-debit" id="nv-cblk-man-debit" aria-live="polite"></div>
                <div class="nv-cblk-balwarn" id="nv-cblk-man-balwarn" role="alert" hidden></div>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-man-dept">Department / Cost centre</label>
                <select id="nv-cblk-man-dept" class="nv-rcg-navy__inp" style="margin-bottom:12px">
                    <?php foreach ($deptNames as $d): ?>
                        <option value="<?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="nv-rcg-navy__lbl" for="nv-cblk-man-name">Batch name</label>
                <input type="text" id="nv-cblk-man-name" class="nv-rcg-navy__inp" placeholder="e.g. Operations Monthly Data" style="margin-bottom:16px">

                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cblk-man-submit" style="width:100%;height:42px;justify-content:center">Submit manual batch</button>
            </section>
        </div>
    </div>

    <!-- Tab 3: Order & batch history -->
    <div data-cblk-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-cblk-hq" placeholder="Search batch ID, name or department..." autocomplete="off">
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                    <select id="nv-cblk-stf" class="nv-mkt-sort" style="height:38px" aria-label="Filter batches by status">
                        <option value="all">All statuses</option>
                        <option value="Completed">Completed</option>
                        <option value="Partial">Partial</option>
                        <option value="Awaiting approval">Awaiting approval</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cblk-newbtn" style="height:38px;padding:0 16px">+ New batch</button>
                </div>
            </div>

            <div class="nv-table-wrap" style="overflow-x:auto">
                <table class="nv-table nv-table--cards" id="nv-cblk-htable">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Outcome</th>
                            <th class="is-num">Value</th>
                            <th>Status</th>
                            <th class="is-num">Items</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cblk-hbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cblk-hempty" hidden style="padding:48px 20px">
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No batches match your filter</b>
                <p>Try clearing your search query or switching the status filter back to All.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cblk-hreset" style="margin-top:6px;height:36px;padding:0 16px">Clear filters</button>
            </div>
        </section>
    </div>
</div>

<!-- Breakdown Modal (#nv-cblk-detail-modal) -->
<div class="nv-modal" id="nv-cblk-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-cblk-dclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cblk-dtitle" style="max-width:880px;width:96%">
        <button type="button" class="nv-modal__close" aria-label="Close breakdown modal" data-cblk-dclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat" id="nv-cblk-did">CBAT-204</span>
        <h3 class="nv-modal__title" id="nv-cblk-dtitle" style="margin:4px 0 2px">Batch breakdown</h3>
        <div class="nv-cblk-meta-pills" id="nv-cblk-dpills"></div>

        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px">
            <div class="nv-mkt-search" style="max-width:300px;height:38px;box-shadow:none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-cblk-dsearch" placeholder="Search recipient, product or reason..." autocomplete="off">
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap" role="tablist" aria-label="Filter items">
                <button type="button" class="nv-mkt-tab is-active" data-cblk-df="all" style="height:32px;padding:0 12px;font-size:12px">All</button>
                <button type="button" class="nv-mkt-tab" data-cblk-df="completed" style="height:32px;padding:0 12px;font-size:12px">Completed</button>
                <button type="button" class="nv-mkt-tab" data-cblk-df="failed" style="height:32px;padding:0 12px;font-size:12px">Failed</button>
            </div>
        </div>

        <div class="nv-table-wrap" style="overflow-x:auto;border:1px solid var(--nv-line);border-radius:14px">
            <table class="nv-table nv-table--cards" id="nv-cblk-dtable">
                <thead>
                    <tr>
                        <th>Recipient</th>
                        <th>Product</th>
                        <th class="is-num">Value</th>
                        <th>Status &amp; Reason</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-cblk-dbody"></tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-cblk-dempty" hidden style="padding:36px 20px">
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No items match this filter</b>
            <p>Clear your search query or choose another item status tab.</p>
            <button type="button" class="nv-btn-ghost" id="nv-cblk-dreset" style="margin-top:6px;height:34px;padding:0 14px;font-size:12px">Show all items</button>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;flex-wrap:wrap">
            <button type="button" class="nv-btn-ghost" id="nv-cblk-dlfail" style="height:38px;padding:0 14px">Download failed CSV</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cblk-retryall" style="height:38px;padding:0 16px">Retry all failed</button>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate   = <?= json_encode($curRate) ?>;
    const curSym    = <?= json_encode($curSym) ?>;
    const curDec    = <?= json_encode($curDec) ?>;
    const singleThr = <?= json_encode($singleThr) ?>;
    const dualThr   = <?= json_encode($dualThr) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, {
        minimumFractionDigits: curDec,
        maximumFractionDigits: curDec,
    });
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[m]));
    const toast = (msg, tone) => {
        if (window.nvToast) window.nvToast(msg, tone);
    };

    const productCatalog = <?= json_encode($nvCorpBulkProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const defaultCountry = <?= json_encode($nvCorpDefaultCountry, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const telecomByCountry = <?= json_encode($nvCorpSlimTelecom, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const wallets = <?= json_encode($nvBulkWallets, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const defaultWallet = <?= json_encode($nvBulkDefaultWallet, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    function getWallet(code) {
        if (!wallets.length) return null;
        const target = String(code || defaultWallet || 'USD').toUpperCase();
        return wallets.find((w) => String(w.code).toUpperCase() === target) || wallets[0];
    }
    function fmtWalletNative(amount, wallet) {
        if (!wallet) return '$' + Number(amount || 0).toFixed(2);
        const dec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
        return String(wallet.symbol || '$') + Number(amount || 0).toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }
    function calcWalletDebit(totalUsd, wallet) {
        if (!wallet) return { debitNative: 0, shortfall: 0, insufficient: false };
        const dec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
        const rate = Number(wallet.rate) > 0 ? Number(wallet.rate) : 1;
        const debitNative = Number((Number(totalUsd || 0) * rate).toFixed(dec));
        const bal = Number(wallet.amount || 0);
        const shortfall = Number(Math.max(0, debitNative - bal).toFixed(dec));
        return {
            debitNative,
            shortfall,
            insufficient: debitNative > 0 && debitNative > bal + 1e-6,
        };
    }
    function refreshWalletSelects() {
        ['nv-cblk-csv-wallet', 'nv-cblk-man-wallet'].forEach((id) => {
            const sel = document.getElementById(id);
            if (!sel || !wallets.length) return;
            const prev = sel.value || defaultWallet;
            sel.innerHTML = wallets.map((w) => {
                const label = `${w.code} (${fmtWalletNative(w.amount, w)})`;
                return `<option value="${esc(w.code)}"${w.code === prev ? ' selected' : ''}>${esc(label)}</option>`;
            }).join('');
        });
    }
    function updateWalletUI(selEl, debitEl, warnEl, submitEl, totalUsd) {
        const wallet = getWallet(selEl ? selEl.value : defaultWallet);
        if (!wallet) return { wallet: null, debitNative: 0, insufficient: false };
        const calc = calcWalletDebit(totalUsd, wallet);
        if (debitEl) {
            debitEl.innerHTML = `<span>Debit: <strong>${esc(fmtWalletNative(calc.debitNative, wallet))}</strong></span><span>Bal: ${esc(fmtWalletNative(wallet.amount, wallet))}</span>`;
        }
        if (warnEl) {
            if (calc.insufficient) {
                warnEl.hidden = false;
                warnEl.textContent = `Insufficient ${wallet.code} balance. Need ${fmtWalletNative(calc.shortfall, wallet)} more or switch wallet.`;
            } else {
                warnEl.hidden = true;
                warnEl.textContent = '';
            }
        }
        if (submitEl) {
            submitEl.classList.toggle('is-blocked', calc.insufficient);
            submitEl.setAttribute('aria-disabled', calc.insufficient ? 'true' : 'false');
        }
        return { wallet, debitNative: calc.debitNative, shortfall: calc.shortfall, insufficient: calc.insufficient };
    }

    let batches = <?= json_encode($nvCorpBatches, JSON_HEX_TAG) ?>;
    let batchSeq = 205;
    let activeBatchId = null;
    let activeItemFilter = 'all';
    let editingItemIdx = null;

    function govMeta(totalUsd) {
        if (totalUsd >= dualThr)   return { label: 'Needs 2 approvers', cls: 'is-bad',  batchStatus: 'Awaiting approval' };
        if (totalUsd >= singleThr) return { label: 'Needs 1 approver',  cls: 'is-warn', batchStatus: 'Awaiting approval' };
        return                            { label: 'Auto-approved',     cls: 'is-good', batchStatus: 'Completed' };
    }

    function statusPillClass(status) {
        if (status === 'Completed') return 'is-good';
        if (status === 'Partial') return 'is-warn';
        if (status === 'Awaiting approval' || status === 'Pending approval') return 'is-info';
        return 'is-bad';
    }

    function validateRow(row) {
        const errors = [];
        const recip = String(row.recipient || '').trim();
        const prod = String(row.product || '').trim();
        const amt = Number(row.usd);

        if (!recip) {
            errors.push('Empty recipient');
        } else if (recip.includes('@') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(recip)) {
            errors.push('Invalid email');
        }
        if (!prod) {
            errors.push('Empty product');
        }
        if (!Number.isFinite(amt) || amt <= 0) {
            errors.push('Amount must be > 0');
        }
        return errors;
    }

    function parseCsvLine(line) {
        const out = [];
        let cur = '';
        let inQuotes = false;
        for (let i = 0; i < line.length; i++) {
            const ch = line[i];
            if (inQuotes) {
                if (ch === '"' && line[i + 1] === '"') {
                    cur += '"';
                    i++;
                } else if (ch === '"') {
                    inQuotes = false;
                } else {
                    cur += ch;
                }
            } else if (ch === '"') {
                inQuotes = true;
            } else if (ch === ',') {
                out.push(cur.trim());
                cur = '';
            } else {
                cur += ch;
            }
        }
        out.push(cur.trim());
        return out;
    }

    function formatNow() {
        const d = new Date();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        let h = d.getHours();
        const m = String(d.getMinutes()).padStart(2, '0');
        const ap = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return `${months[d.getMonth()]} ${d.getDate()}, ${h}:${m} ${ap}`;
    }

    // Tabs + sliding indicator + ?tab= sync
    const tabs = Array.from(document.querySelectorAll('[data-cblk-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-cblk-panel]'));
    const line = document.querySelector('#nv-cblk-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    const initTab = document.querySelector('#nv-cblk-page .nv-tabs__item.is-active');
    if (initTab) requestAnimationFrame(() => moveLine(initTab));
    window.addEventListener('resize', () => {
        const cur = document.querySelector('#nv-cblk-page .nv-tabs__item.is-active');
        if (cur) moveLine(cur);
    });

    function switchTab(target) {
        tabs.forEach((t) => {
            const on = t.dataset.cblkTab === target;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(t);
        });
        panels.forEach((p) => { p.hidden = p.dataset.cblkPanel !== target; });
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }

    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.cblkTab)));
    document.getElementById('nv-cblk-newbtn').addEventListener('click', () => switchTab('csv'));

    // =========================================================================
    // TAB 1: UPLOAD CSV
    // =========================================================================
    let csvItems = [];
    let csvFileName = 'CSV';

    const dropEl      = document.getElementById('nv-cblk-drop');
    const fileInput   = document.getElementById('nv-cblk-file');
    const qWrap       = document.getElementById('nv-cblk-queue-wrap');
    const qBody       = document.getElementById('nv-cblk-qbody');
    const qFileEl     = document.getElementById('nv-cblk-qfile');
    const qMetaEl     = document.getElementById('nv-cblk-qmeta');
    const qWarnEl     = document.getElementById('nv-cblk-qwarn');
    const csvPillEl   = document.getElementById('nv-cblk-csv-pill');
    const csvTotEl    = document.getElementById('nv-cblk-csv-tot');
    const csvSubEl    = document.getElementById('nv-cblk-csv-sub');
    const csvValidEl  = document.getElementById('nv-cblk-csv-valid');
    const csvInvEl    = document.getElementById('nv-cblk-csv-invalid');
    const csvRuleEl   = document.getElementById('nv-cblk-csv-rule');
    const csvWalletEl = document.getElementById('nv-cblk-csv-wallet');
    const csvDebitEl  = document.getElementById('nv-cblk-csv-debit');
    const csvWarnEl   = document.getElementById('nv-cblk-csv-balwarn');
    const csvDeptEl   = document.getElementById('nv-cblk-csv-dept');
    const csvNameEl   = document.getElementById('nv-cblk-csv-name');
    const csvSubmitEl = document.getElementById('nv-cblk-csv-submit');

    function updateCsvSummary() {
        let validCount = 0;
        let invalidCount = 0;
        let validTotal = 0;

        csvItems.forEach((row) => {
            const errs = validateRow(row);
            if (errs.length === 0) {
                validCount++;
                validTotal += Number(row.usd);
            } else {
                invalidCount++;
            }
        });

        const totalRows = csvItems.length;
        const gov = govMeta(validTotal);

        csvPillEl.textContent = `${totalRows} ${totalRows === 1 ? 'row' : 'rows'}`;
        csvTotEl.textContent = fmtLocal(validTotal);
        csvSubEl.textContent = `${validCount} valid · ${invalidCount} invalid`;
        csvValidEl.textContent = String(validCount);
        csvInvEl.textContent = String(invalidCount);
        csvInvEl.style.color = invalidCount > 0 ? '#DC2626' : 'var(--nv-ink)';
        csvRuleEl.textContent = gov.label;
        csvRuleEl.className = `nv-pill ${gov.cls}`;
        updateWalletUI(csvWalletEl, csvDebitEl, csvWarnEl, csvSubmitEl, validTotal);
        qMetaEl.textContent = `${totalRows} ${totalRows === 1 ? 'row' : 'rows'} loaded (${validCount} valid, ${invalidCount} invalid)`;

        if (invalidCount > 0) {
            qWarnEl.hidden = false;
            qWarnEl.textContent = `${invalidCount} row${invalidCount === 1 ? '' : 's'} flagged with validation errors. Edit the highlighted field(s) or remove the row(s) before submitting.`;
        } else {
            qWarnEl.hidden = true;
            qWarnEl.textContent = '';
        }
    }

    function renderCsvQueue() {
        const hasRows = csvItems.length > 0;
        qWrap.hidden = !hasRows;
        qFileEl.textContent = csvFileName;

        if (!hasRows) {
            qBody.innerHTML = '';
            updateCsvSummary();
            return;
        }

        qBody.innerHTML = csvItems.map((row, idx) => {
            const errs = validateRow(row);
            const recipBad = !String(row.recipient || '').trim() || (String(row.recipient).includes('@') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(row.recipient).trim()));
            const prodBad = !String(row.product || '').trim();
            const amtBad = !Number.isFinite(Number(row.usd)) || Number(row.usd) <= 0;
            const badgeHtml = errs.length === 0
                ? '<span class="nv-pill is-good">Valid</span>'
                : `<span class="nv-pill is-bad" style="white-space:normal">${esc(errs.join(' · '))}</span>`;

            return `<tr data-qidx="${idx}">
                <td data-label="Recipient">
                    <input type="text" class="nv-cblk-qinp${recipBad ? ' is-invalid' : ''}" data-qfield="recipient" value="${esc(row.recipient)}" placeholder="email or phone">
                </td>
                <td data-label="Product">
                    <input type="text" class="nv-cblk-qinp${prodBad ? ' is-invalid' : ''}" data-qfield="product" value="${esc(row.product)}" placeholder="Product name">
                </td>
                <td data-label="Amount (USD)" class="is-num">
                    <input type="number" class="nv-cblk-qinp nv-cblk-qinp--amt${amtBad ? ' is-invalid' : ''}" data-qfield="usd" step="0.5" min="0" value="${esc(row.usdRaw !== undefined ? row.usdRaw : row.usd)}">
                </td>
                <td data-label="Validation" class="nv-cblk-qval">${badgeHtml}</td>
                <td data-label="Remove" class="is-num">
                    <button type="button" class="nv-btn-ghost" data-qrm="${idx}" aria-label="Remove row" style="height:32px;width:32px;padding:0;border-radius:9px">&times;</button>
                </td>
            </tr>`;
        }).join('');

        qBody.querySelectorAll('tr[data-qidx]').forEach((tr) => {
            const idx = parseInt(tr.dataset.qidx, 10);
            const valCell = tr.querySelector('.nv-cblk-qval');
            tr.querySelectorAll('[data-qfield]').forEach((inp) => {
                inp.addEventListener('input', () => {
                    const field = inp.dataset.qfield;
                    if (field === 'usd') {
                        csvItems[idx].usdRaw = inp.value;
                        csvItems[idx].usd = parseFloat(inp.value);
                    } else {
                        csvItems[idx][field] = inp.value;
                    }
                    const row = csvItems[idx];
                    const errs = validateRow(row);
                    const rIn = tr.querySelector('[data-qfield="recipient"]');
                    const pIn = tr.querySelector('[data-qfield="product"]');
                    const aIn = tr.querySelector('[data-qfield="usd"]');
                    const rTrim = String(row.recipient || '').trim();
                    rIn.classList.toggle('is-invalid', !rTrim || (rTrim.includes('@') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(rTrim)));
                    pIn.classList.toggle('is-invalid', !String(row.product || '').trim());
                    aIn.classList.toggle('is-invalid', !Number.isFinite(Number(row.usd)) || Number(row.usd) <= 0);
                    valCell.innerHTML = errs.length === 0
                        ? '<span class="nv-pill is-good">Valid</span>'
                        : `<span class="nv-pill is-bad" style="white-space:normal">${esc(errs.join(' · '))}</span>`;
                    updateCsvSummary();
                });
            });
            tr.querySelector('[data-qrm]').addEventListener('click', () => {
                csvItems.splice(idx, 1);
                renderCsvQueue();
            });
        });

        updateCsvSummary();
    }

    function parseCsvFile(file) {
        if (!file) return;
        csvFileName = file.name || 'CSV';
        const reader = new FileReader();
        reader.onload = () => {
            const rawLines = String(reader.result || '').split(/\r?\n/).filter((l) => l.trim() !== '');
            if (!rawLines.length) {
                csvItems = [];
                renderCsvQueue();
                toast('The selected CSV file is empty.', 'warn');
                return;
            }

            let startIdx = 0;
            const firstCols = parseCsvLine(rawLines[0]).map((c) => c.toLowerCase());
            if (firstCols.includes('recipient') || firstCols.includes('product') || firstCols.includes('amount_usd')) {
                startIdx = 1;
            }

            const parsed = [];
            for (let i = startIdx; i < rawLines.length; i++) {
                const cols = parseCsvLine(rawLines[i]);
                if (cols.every((c) => c === '')) continue;
                const recipient = cols[0] ?? '';
                const product = cols[1] ?? '';
                const usdRaw = cols[2] ?? '';
                const usd = parseFloat(usdRaw);
                parsed.push({ recipient, product, usd, usdRaw });
            }

            csvItems = parsed;
            renderCsvQueue();
            if (!parsed.length) {
                toast('No data rows found below the CSV header.', 'warn');
            } else {
                const bad = parsed.filter((r) => validateRow(r).length > 0).length;
                toast(bad > 0
                    ? `Parsed ${parsed.length} row(s) from ${csvFileName}; ${bad} flagged for review.`
                    : `Parsed ${parsed.length} valid row(s) from ${csvFileName}.`, bad > 0 ? 'warn' : 'good');
            }
        };
        reader.onerror = () => toast('Could not read the selected file.', 'bad');
        reader.readAsText(file);
    }

    document.getElementById('nv-cblk-sample').addEventListener('click', () => {
        const csv = [
            'recipient,product,amount_usd',
            'kemi@northstar.example,Amazon Gift Card $100,100',
            'bola@northstar.example,Apple Gift Card $50,50',
            '+2348031184402,MTN 20GB SME,18',
            'sadiq@northstar.example,Spotify Gift Card $30,30',
        ].join('\n');
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        a.download = 'corporate-bulk-sample.csv';
        a.click();
        toast('Downloaded corporate-bulk-sample.csv', 'good');
    });

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (file) parseCsvFile(file);
        fileInput.value = '';
    });

    dropEl.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fileInput.click();
        }
    });
    ['dragenter', 'dragover'].forEach((ev) => {
        dropEl.addEventListener(ev, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropEl.classList.add('is-drag');
        });
    });
    ['dragleave', 'drop'].forEach((ev) => {
        dropEl.addEventListener(ev, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropEl.classList.remove('is-drag');
        });
    });
    dropEl.addEventListener('drop', (e) => {
        const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (file) parseCsvFile(file);
    });

    document.getElementById('nv-cblk-qadd').addEventListener('click', () => {
        csvItems.push({ recipient: '', product: 'Amazon Gift Card $50', usd: 50, usdRaw: '50' });
        renderCsvQueue();
    });
    document.getElementById('nv-cblk-qclear').addEventListener('click', () => {
        csvItems = [];
        csvFileName = 'CSV';
        renderCsvQueue();
    });

    if (csvWalletEl) {
        csvWalletEl.addEventListener('change', () => updateCsvSummary());
    }

    csvSubmitEl.addEventListener('click', () => {
        if (!csvItems.length) {
            toast('Upload a CSV file or add rows first.', 'warn');
            return;
        }
        const invalidRows = csvItems.filter((r) => validateRow(r).length > 0);
        if (invalidRows.length > 0) {
            toast(`Fix or remove ${invalidRows.length} invalid row(s) before submitting.`, 'warn');
            return;
        }
        const totalUsd = csvItems.reduce((s, r) => s + Number(r.usd), 0);
        const walCheck = updateWalletUI(csvWalletEl, csvDebitEl, csvWarnEl, csvSubmitEl, totalUsd);
        if (walCheck.insufficient && walCheck.wallet) {
            toast(`Insufficient ${walCheck.wallet.code} wallet balance. Short by ${fmtWalletNative(walCheck.shortfall, walCheck.wallet)}.`, 'warn');
            return;
        }
        const walletCode = walCheck.wallet ? walCheck.wallet.code : defaultWallet;
        const debitNative = walCheck.debitNative;
        const gov = govMeta(totalUsd);
        const dept = csvDeptEl.value;
        const batchId = 'CBAT-' + (batchSeq++);
        const name = (csvNameEl.value || '').trim() || `${dept} CSV Batch`;
        const isPending = gov.batchStatus === 'Awaiting approval';

        const newBatch = {
            id: batchId,
            name,
            date: formatNow(),
            dept,
            type: 'Bulk CSV',
            rows: csvItems.length,
            ok: isPending ? 0 : csvItems.length,
            failed: 0,
            usd: totalUsd,
            wallet_cur: walletCode,
            debit_native: debitNative,
            status: gov.batchStatus,
            items: csvItems.map((r) => ({
                recipient: String(r.recipient).trim(),
                product: String(r.product).trim(),
                usd: Number(r.usd),
                status: isPending ? 'Pending approval' : 'Completed',
                reason: isPending ? `Routed for approval (${gov.label})` : 'Delivered via batch CSV',
            })),
        };
        window.nvCorpApi?.dispatch('bulk.submit_csv', {
            batch_id: newBatch.id,
            name: newBatch.name,
            dept: newBatch.dept,
            type: newBatch.type,
            file_name: csvFileName,
            rows: newBatch.rows,
            total_usd: newBatch.usd,
            wallet_code: walletCode,
            debit_native: debitNative,
            rule: gov.label,
            status: newBatch.status,
            items: newBatch.items,
        });
        if (!isPending && walCheck.wallet) {
            const wDec = Number.isInteger(walCheck.wallet.decimals) ? walCheck.wallet.decimals : 2;
            walCheck.wallet.amount = Math.max(0, Number((walCheck.wallet.amount - debitNative).toFixed(wDec)));
            refreshWalletSelects();
        }
        batches.unshift(newBatch);

        csvItems = [];
        csvFileName = 'CSV';
        csvNameEl.value = '';
        renderCsvQueue();
        syncManualSummary();
        renderHistory();
        switchTab('history');
        const walMsg = (!isPending && walCheck.wallet)
            ? ` Debited ${fmtWalletNative(debitNative, walCheck.wallet)} from ${walletCode}.`
            : '';
        toast(`Batch ${batchId} submitted (${gov.batchStatus}).${walMsg}`, 'good');
    });

    renderCsvQueue();

    // =========================================================================
    // TAB 2: MANUAL BATCH
    // =========================================================================
    const mRowsWrap   = document.getElementById('nv-cblk-mrows');
    const mEmptyEl    = document.getElementById('nv-cblk-mempty');
    const mCountryEl  = document.getElementById('nv-cblk-mcountry');
    const manPillEl   = document.getElementById('nv-cblk-man-pill');
    const manTotEl    = document.getElementById('nv-cblk-man-tot');
    const manSubEl    = document.getElementById('nv-cblk-man-sub');
    const manValidEl  = document.getElementById('nv-cblk-man-valid');
    const manInvEl    = document.getElementById('nv-cblk-man-invalid');
    const manRuleEl   = document.getElementById('nv-cblk-man-rule');
    const manWalletEl = document.getElementById('nv-cblk-man-wallet');
    const manDebitEl  = document.getElementById('nv-cblk-man-debit');
    const manWarnEl   = document.getElementById('nv-cblk-man-balwarn');
    const manDeptEl   = document.getElementById('nv-cblk-man-dept');
    const manNameEl   = document.getElementById('nv-cblk-man-name');
    const manSubmitEl = document.getElementById('nv-cblk-man-submit');

    function syncManualSummary() {
        const rows = Array.from(mRowsWrap.querySelectorAll('.nv-cblk-row'));
        const hasRows = rows.length > 0;
        mEmptyEl.hidden = hasRows;

        let validCount = 0;
        let invalidCount = 0;
        let validTotal = 0;

        rows.forEach((r) => {
            const recipEl = r.querySelector('[data-mfield="recipient"]');
            const prodEl  = r.querySelector('[data-mfield="product"]');
            const amtEl   = r.querySelector('[data-mfield="usd"]');
            const errs = validateRow({
                recipient: recipEl.value,
                product: prodEl.value,
                usd: parseFloat(amtEl.value),
            });
            r.classList.toggle('is-invalid', errs.length > 0 && (recipEl.dataset.touched === '1' || amtEl.dataset.touched === '1'));
            if (errs.length === 0) {
                validCount++;
                validTotal += parseFloat(amtEl.value);
            } else {
                invalidCount++;
            }
        });

        const gov = govMeta(validTotal);
        manPillEl.textContent = `${rows.length} ${rows.length === 1 ? 'row' : 'rows'}`;
        manTotEl.textContent = fmtLocal(validTotal);
        manSubEl.textContent = `${validCount} valid · ${invalidCount} invalid`;
        manValidEl.textContent = String(validCount);
        manInvEl.textContent = String(invalidCount);
        manInvEl.style.color = invalidCount > 0 ? '#DC2626' : 'var(--nv-ink)';
        manRuleEl.textContent = gov.label;
        manRuleEl.className = `nv-pill ${gov.cls}`;
        updateWalletUI(manWalletEl, manDebitEl, manWarnEl, manSubmitEl, validTotal);
    }

    function getSelectedCountry() {
        const cc = (mCountryEl && mCountryEl.value) ? mCountryEl.value : defaultCountry;
        return telecomByCountry[cc] || telecomByCountry[defaultCountry] || null;
    }

    function getTelecomPlaceholder(country) {
        const c = country || getSelectedCountry();
        if (!c) return '+234 803 123 4567';
        const dial = String(c.dial || '').trim();
        const ex = String(c.example || '').trim();
        if (dial && ex) return `${dial} ${ex}`;
        return dial || ex || '+234 803 123 4567';
    }

    function getTelecomProducts(country) {
        const c = country || getSelectedCountry();
        if (!c || !Array.isArray(c.operators)) return [];
        const out = [];
        c.operators.forEach((op) => {
            const opName = String(op.name || '').trim();
            if (!opName) return;
            out.push({ label: `${opName} Airtime`, priceUsd: null, sku: '', kind: 'airtime' });
            (op.data_plans || []).forEach((dp) => {
                const dpLabel = String(dp.label || '').trim();
                if (!dpLabel) return;
                const dpValid = String(dp.validity || '').trim();
                const label = dpValid ? `${opName} ${dpLabel} (${dpValid})` : `${opName} ${dpLabel}`;
                const price = Number(dp.price_usd);
                out.push({
                    label,
                    priceUsd: Number.isFinite(price) && price > 0 ? price : null,
                    sku: String(dp.sku || ''),
                    kind: 'data',
                });
            });
        });
        return out;
    }

    function buildProductOptions(type, selectedLabel) {
        if (type === 'Airtime & data') {
            const items = getTelecomProducts();
            const hasMatch = selectedLabel && items.some((it) => it.label === selectedLabel);
            const chosen = hasMatch ? selectedLabel : (items[0] ? items[0].label : '');
            const html = items.map((it) => {
                const priceAttr = it.priceUsd !== null ? ` data-price-usd="${esc(it.priceUsd.toFixed(2))}"` : '';
                const skuAttr = it.sku ? ` data-sku="${esc(it.sku)}"` : '';
                const selAttr = it.label === chosen ? ' selected' : '';
                return `<option value="${esc(it.label)}"${priceAttr}${skuAttr}${selAttr}>${esc(it.label)}</option>`;
            }).join('');
            const chosenItem = items.find((it) => it.label === chosen) || null;
            return { html, chosen, selectedPriceUsd: chosenItem ? chosenItem.priceUsd : null };
        }
        const prods = productCatalog[type] || productCatalog['Gift cards'] || [];
        const chosen = selectedLabel && prods.includes(selectedLabel) ? selectedLabel : (prods[0] || '');
        const html = prods.map((p) => `<option value="${esc(p)}"${p === chosen ? ' selected' : ''}>${esc(p)}</option>`).join('');
        return { html, chosen, selectedPriceUsd: null };
    }

    function addManualRow(type = 'Gift cards', product = '', recip = '', amt = 50) {
        const built = buildProductOptions(type, product);
        const row = document.createElement('div');
        row.className = 'nv-cblk-row';
        row.innerHTML = `
            <div class="nv-cblk-row__top">
                <div>
                    <span class="nv-cblk-row__lbl">Product type</span>
                    <select class="nv-input" data-mfield="type" style="height:40px;font-size:13px">
                        ${Object.keys(productCatalog).map((t) => `<option value="${esc(t)}"${t === type ? ' selected' : ''}>${esc(t)}</option>`).join('')}
                    </select>
                </div>
                <div>
                    <span class="nv-cblk-row__lbl">Product</span>
                    <select class="nv-input" data-mfield="product" style="height:40px;font-size:13px">
                        ${built.html}
                    </select>
                </div>
            </div>
            <div class="nv-cblk-row__bot">
                <div class="nv-cblk-row__recip">
                    <span class="nv-cblk-row__lbl">Recipient</span>
                    <input type="text" class="nv-input" data-mfield="recipient" style="height:40px;font-size:13px" placeholder="${type === 'Airtime & data' ? esc(getTelecomPlaceholder()) : 'recipient@northstar.example'}" value="${esc(recip)}">
                </div>
                <div>
                    <span class="nv-cblk-row__lbl">Amount (USD)</span>
                    <input type="number" class="nv-input" data-mfield="usd" style="height:40px;font-size:13px;text-align:right;font-variant-numeric:tabular-nums" min="0.01" step="0.01" value="${esc(amt)}">
                </div>
                <div class="nv-cblk-row__rm">
                    <button type="button" class="nv-btn-ghost" data-mrm style="height:40px;width:40px;padding:0;border-radius:10px" aria-label="Remove row">&times;</button>
                </div>
            </div>
        `;

        const typeSel = row.querySelector('[data-mfield="type"]');
        const prodSel = row.querySelector('[data-mfield="product"]');
        const recipIn = row.querySelector('[data-mfield="recipient"]');
        const amtIn   = row.querySelector('[data-mfield="usd"]');

        const applySelectedPlanPrice = () => {
            if (typeSel.value !== 'Airtime & data') return;
            const opt = prodSel.options[prodSel.selectedIndex];
            const priceUsd = opt && opt.dataset ? parseFloat(opt.dataset.priceUsd || '') : NaN;
            if (Number.isFinite(priceUsd) && priceUsd > 0) {
                amtIn.value = priceUsd.toFixed(2);
            }
        };

        typeSel.addEventListener('change', () => {
            const next = buildProductOptions(typeSel.value, '');
            prodSel.innerHTML = next.html;
            recipIn.placeholder = typeSel.value === 'Airtime & data' ? getTelecomPlaceholder() : 'recipient@northstar.example';
            applySelectedPlanPrice();
            syncManualSummary();
        });
        prodSel.addEventListener('change', () => {
            applySelectedPlanPrice();
            syncManualSummary();
        });
        [recipIn, amtIn].forEach((el) => {
            el.addEventListener('input', () => { el.dataset.touched = '1'; syncManualSummary(); });
            el.addEventListener('blur', () => { el.dataset.touched = '1'; syncManualSummary(); });
        });
        row.querySelector('[data-mrm]').addEventListener('click', () => {
            row.remove();
            syncManualSummary();
        });

        mRowsWrap.appendChild(row);
        syncManualSummary();
    }

    if (mCountryEl) {
        mCountryEl.addEventListener('change', () => {
            const placeholder = getTelecomPlaceholder();
            const rows = Array.from(mRowsWrap.querySelectorAll('.nv-cblk-row'));
            rows.forEach((row) => {
                const typeSel = row.querySelector('[data-mfield="type"]');
                if (!typeSel || typeSel.value !== 'Airtime & data') return;
                const prodSel = row.querySelector('[data-mfield="product"]');
                const recipIn = row.querySelector('[data-mfield="recipient"]');
                const amtIn   = row.querySelector('[data-mfield="usd"]');
                const next = buildProductOptions('Airtime & data', '');
                prodSel.innerHTML = next.html;
                recipIn.placeholder = placeholder;
                if (next.selectedPriceUsd !== null && next.selectedPriceUsd > 0) {
                    amtIn.value = next.selectedPriceUsd.toFixed(2);
                }
            });
            syncManualSummary();
        });
    }

    let prefillLoaded = false;
    try {
        const rawPrefill = window.sessionStorage.getItem('nv_corp_bulk_prefill');
        if (rawPrefill) {
            const pf = JSON.parse(rawPrefill);
            if (pf && Array.isArray(pf.employees) && pf.employees.length > 0) {
                window.sessionStorage.removeItem('nv_corp_bulk_prefill');
                const firstGift = (productCatalog['Gift cards'] && productCatalog['Gift cards'][0]) || '';
                pf.employees.forEach((emp) => {
                    const contact = (emp && (emp.email || emp.phone)) ? String(emp.email || emp.phone) : '';
                    addManualRow('Gift cards', firstGift, contact, 50);
                });
                if (pf.dept && Array.from(manDeptEl.options).some((o) => o.value === pf.dept)) {
                    manDeptEl.value = pf.dept;
                }
                manNameEl.value = `${pf.dept ? pf.dept + ' ' : ''}Employee Reward Batch`;
                prefillLoaded = true;
                const skipNote = pf.skipped > 0 ? ` (${pf.skipped} paused/offboarded skipped)` : '';
                toast(`Loaded ${pf.employees.length} employee${pf.employees.length === 1 ? '' : 's'} from Employees directory${skipNote}.`, 'good');
            }
        }
    } catch (err) {
        prefillLoaded = false;
    }

    if (!prefillLoaded) {
        const firstGift = (productCatalog['Gift cards'] && productCatalog['Gift cards'][0]) || '';
        addManualRow('Gift cards', firstGift, 'kemi@northstar.example', 100);
        const defTelecom = getTelecomProducts();
        const preferredData = defTelecom.find((p) => p.kind === 'data' && /20\s*GB/i.test(p.label))
            || defTelecom.find((p) => p.kind === 'data')
            || defTelecom[0];
        const defAmt = (preferredData && preferredData.priceUsd !== null) ? Number(preferredData.priceUsd.toFixed(2)) : 18;
        addManualRow('Airtime & data', preferredData ? preferredData.label : '', getTelecomPlaceholder(), defAmt);
    }

    document.getElementById('nv-cblk-madd').addEventListener('click', () => addManualRow('Gift cards', '', '', 50));
    document.getElementById('nv-cblk-mempty-add').addEventListener('click', () => addManualRow('Gift cards', '', '', 50));

    if (manWalletEl) {
        manWalletEl.addEventListener('change', () => syncManualSummary());
    }

    manSubmitEl.addEventListener('click', () => {
        const rows = Array.from(mRowsWrap.querySelectorAll('.nv-cblk-row'));
        if (!rows.length) {
            toast('Add at least one row to submit a manual batch.', 'warn');
            return;
        }
        const items = [];
        const typesUsed = new Set();
        let invalidCount = 0;

        rows.forEach((r) => {
            const typeVal = r.querySelector('[data-mfield="type"]').value;
            const prodVal = r.querySelector('[data-mfield="product"]').value;
            const recipEl = r.querySelector('[data-mfield="recipient"]');
            const amtEl   = r.querySelector('[data-mfield="usd"]');
            const usdVal  = parseFloat(amtEl.value);
            const errs = validateRow({ recipient: recipEl.value, product: prodVal, usd: usdVal });
            if (errs.length > 0) {
                invalidCount++;
                recipEl.dataset.touched = '1';
                amtEl.dataset.touched = '1';
            }
            typesUsed.add(typeVal);
            items.push({
                recipient: recipEl.value.trim(),
                product: prodVal,
                usd: usdVal,
                type: typeVal,
            });
        });

        syncManualSummary();
        if (invalidCount > 0) {
            toast(`Fix ${invalidCount} invalid row(s) before submitting.`, 'warn');
            return;
        }

        const totalUsd = items.reduce((s, it) => s + it.usd, 0);
        const walCheck = updateWalletUI(manWalletEl, manDebitEl, manWarnEl, manSubmitEl, totalUsd);
        if (walCheck.insufficient && walCheck.wallet) {
            toast(`Insufficient ${walCheck.wallet.code} wallet balance. Short by ${fmtWalletNative(walCheck.shortfall, walCheck.wallet)}.`, 'warn');
            return;
        }
        const walletCode = walCheck.wallet ? walCheck.wallet.code : defaultWallet;
        const debitNative = walCheck.debitNative;
        const gov = govMeta(totalUsd);
        const dept = manDeptEl.value;
        const batchId = 'CBAT-' + (batchSeq++);
        const batchName = (manNameEl.value || '').trim() || `${dept} Manual Batch`;
        const batchType = typesUsed.size === 1 ? Array.from(typesUsed)[0] : 'Mixed batch';
        const isPending = gov.batchStatus === 'Awaiting approval';

        const newBatch = {
            id: batchId,
            name: batchName,
            date: formatNow(),
            dept,
            type: batchType,
            rows: items.length,
            ok: isPending ? 0 : items.length,
            failed: 0,
            usd: totalUsd,
            wallet_cur: walletCode,
            debit_native: debitNative,
            status: gov.batchStatus,
            items: items.map((it) => ({
                recipient: it.recipient,
                product: it.product,
                usd: it.usd,
                status: isPending ? 'Pending approval' : 'Completed',
                reason: isPending ? `Routed for approval (${gov.label})` : 'Delivered via manual batch',
            })),
        };
        window.nvCorpApi?.dispatch('bulk.submit_manual', {
            batch_id: newBatch.id,
            name: newBatch.name,
            dept: newBatch.dept,
            type: newBatch.type,
            rows: newBatch.rows,
            total_usd: newBatch.usd,
            wallet_code: walletCode,
            debit_native: debitNative,
            rule: gov.label,
            status: newBatch.status,
            items: newBatch.items,
        });
        if (!isPending && walCheck.wallet) {
            const wDec = Number.isInteger(walCheck.wallet.decimals) ? walCheck.wallet.decimals : 2;
            walCheck.wallet.amount = Math.max(0, Number((walCheck.wallet.amount - debitNative).toFixed(wDec)));
            refreshWalletSelects();
        }
        batches.unshift(newBatch);

        mRowsWrap.innerHTML = '';
        manNameEl.value = '';
        syncManualSummary();
        updateCsvSummary();
        renderHistory();
        switchTab('history');
        const walMsg = (!isPending && walCheck.wallet)
            ? ` Debited ${fmtWalletNative(debitNative, walCheck.wallet)} from ${walletCode}.`
            : '';
        toast(`Manual batch ${batchId} submitted (${gov.batchStatus}).${walMsg}`, 'good');
    });

    // =========================================================================
    // TAB 3: ORDER & BATCH HISTORY
    // =========================================================================
    const hBody   = document.getElementById('nv-cblk-hbody');
    const hEmpty  = document.getElementById('nv-cblk-hempty');
    const hCnt    = document.getElementById('nv-cblk-hcnt');
    const hQuery  = document.getElementById('nv-cblk-hq');
    const hStatus = document.getElementById('nv-cblk-stf');

    function renderHistory() {
        hCnt.textContent = String(batches.length);
        const q = (hQuery.value || '').trim().toLowerCase();
        const st = hStatus.value;

        const filtered = batches.filter((b) => {
            const stOk = st === 'all' || b.status === st;
            const qOk = !q || `${b.id} ${b.name} ${b.dept} ${b.type}`.toLowerCase().includes(q);
            return stOk && qOk;
        });

        hEmpty.hidden = filtered.length > 0;
        if (!filtered.length) {
            hBody.innerHTML = '';
            return;
        }

        hBody.innerHTML = filtered.map((b) => {
            const pendingCount = (b.items || []).filter((it) => it.status === 'Pending approval').length;
            const outcomeHtml = b.status === 'Awaiting approval'
                ? `<span class="nv-muted">${pendingCount || b.rows} pending approval</span>`
                : `<strong style="color:#0A8F5E">${b.ok} ok</strong> · <strong style="color:${b.failed > 0 ? '#DC2626' : 'var(--nv-muted)'}">${b.failed} failed</strong>`;

            return `<tr>
                <td data-label="Batch">
                    <strong>${esc(b.name)}</strong>
                    <div class="nv-muted" style="font-size:11.5px">${esc(b.id)} · ${esc(b.date)}</div>
                </td>
                <td data-label="Department">${esc(b.dept)}</td>
                <td data-label="Type"><span class="nv-muted">${esc(b.type)}</span></td>
                <td data-label="Outcome">${outcomeHtml}</td>
                <td data-label="Value" class="is-num"><strong>${fmtLocal(b.usd)}</strong></td>
                <td data-label="Status"><span class="nv-pill ${statusPillClass(b.status)}">${esc(b.status)}</span></td>
                <td data-label="Items" class="is-num">
                    <button type="button" class="nv-btn-ghost" data-cblk-open="${esc(b.id)}" style="height:32px;padding:0 12px;font-size:12px">View items</button>
                </td>
            </tr>`;
        }).join('');

        hBody.querySelectorAll('[data-cblk-open]').forEach((btn) => {
            btn.addEventListener('click', () => openDetail(btn.dataset.cblkOpen));
        });
    }

    hQuery.addEventListener('input', renderHistory);
    hStatus.addEventListener('change', renderHistory);
    document.getElementById('nv-cblk-hreset').addEventListener('click', () => {
        hQuery.value = '';
        hStatus.value = 'all';
        renderHistory();
    });
    renderHistory();

    // =========================================================================
    // BREAKDOWN MODAL (#nv-cblk-detail-modal)
    // =========================================================================
    const dModal    = document.getElementById('nv-cblk-detail-modal');
    const dIdEl     = document.getElementById('nv-cblk-did');
    const dTitleEl  = document.getElementById('nv-cblk-dtitle');
    const dPillsEl  = document.getElementById('nv-cblk-dpills');
    const dSearchEl = document.getElementById('nv-cblk-dsearch');
    const dBodyEl   = document.getElementById('nv-cblk-dbody');
    const dEmptyEl  = document.getElementById('nv-cblk-dempty');
    const dlFailBtn = document.getElementById('nv-cblk-dlfail');
    const retryAll  = document.getElementById('nv-cblk-retryall');

    function recomputeBatch(b) {
        const okCnt = b.items.filter((x) => x.status === 'Completed').length;
        const failCnt = b.items.filter((x) => x.status === 'Failed').length;
        const pendCnt = b.items.filter((x) => x.status === 'Pending approval').length;
        b.rows = b.items.length;
        b.ok = okCnt;
        b.failed = failCnt;
        if (pendCnt > 0) b.status = 'Awaiting approval';
        else if (failCnt > 0) b.status = okCnt > 0 ? 'Partial' : 'Failed';
        else b.status = 'Completed';
    }

    function renderDetail() {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;

        const okCnt = b.items.filter((x) => x.status === 'Completed').length;
        const failCnt = b.items.filter((x) => x.status === 'Failed').length;
        const pendCnt = b.items.filter((x) => x.status === 'Pending approval').length;

        dIdEl.textContent = `${b.id} · ${b.dept} · ${b.date}`;
        dTitleEl.textContent = b.name;
        dPillsEl.innerHTML = [
            `<span class="nv-pill ${statusPillClass(b.status)}">${esc(b.status)}</span>`,
            `<span class="nv-pill is-info">${b.rows} total</span>`,
            `<span class="nv-pill is-good">${okCnt} completed</span>`,
            failCnt > 0 ? `<span class="nv-pill is-bad">${failCnt} failed</span>` : '',
            pendCnt > 0 ? `<span class="nv-pill is-warn">${pendCnt} awaiting approval</span>` : '',
            `<span class="nv-pill is-info">${fmtLocal(b.usd)}</span>`,
            b.wallet_cur ? `<span class="nv-pill is-info">${esc(b.wallet_cur)} wallet</span>` : '',
        ].filter(Boolean).join('');

        const q = (dSearchEl.value || '').trim().toLowerCase();
        const indexed = b.items.map((it, idx) => ({ it, idx }));
        const matched = indexed.filter(({ it }) => {
            const fOk = activeItemFilter === 'all' || it.status.toLowerCase() === activeItemFilter;
            const qOk = !q || `${it.recipient} ${it.product} ${it.reason} ${it.status}`.toLowerCase().includes(q);
            return fOk && qOk;
        });

        dEmptyEl.hidden = matched.length > 0;
        if (!matched.length) {
            dBodyEl.innerHTML = '';
        } else {
            dBodyEl.innerHTML = matched.map(({ it, idx }) => {
                const isFailed = it.status === 'Failed';
                const isEditing = isFailed && editingItemIdx === idx;
                const reasonColor = isFailed ? '#DC2626' : 'var(--nv-muted)';
                const editForm = isEditing ? `
                    <div class="nv-cblk-retry-edit">
                        <input type="text" class="nv-cblk-qinp" data-redit-inp value="${esc(it.recipient)}" placeholder="Updated email or phone" aria-label="Updated recipient">
                        <button type="button" class="nv-pbtn nv-pbtn--add" data-redit-save="${idx}" style="height:32px;padding:0 12px;font-size:12px">Retry now</button>
                        <button type="button" class="nv-btn-ghost" data-redit-cancel style="height:32px;padding:0 10px;font-size:12px">Cancel</button>
                    </div>
                ` : '';
                const actionHtml = isFailed
                    ? (isEditing
                        ? '<span class="nv-muted" style="font-size:12px">Editing</span>'
                        : `<button type="button" class="nv-btn-ghost" data-cblk-edit="${idx}" style="height:30px;padding:0 11px;font-size:12px">Edit &amp; Retry</button>`)
                    : '<span class="nv-muted" style="font-size:12px">No action</span>';

                return `<tr>
                    <td data-label="Recipient" style="overflow-wrap:anywhere"><strong>${esc(it.recipient)}</strong></td>
                    <td data-label="Product">${esc(it.product)}</td>
                    <td data-label="Value" class="is-num"><strong>${fmtLocal(it.usd)}</strong></td>
                    <td data-label="Status & Reason" style="white-space:normal;overflow-wrap:anywhere;min-width:220px">
                        <span class="nv-pill ${statusPillClass(it.status)}">${esc(it.status)}</span>
                        <div style="font-size:12px;margin-top:4px;white-space:normal;overflow-wrap:anywhere;line-height:1.45;color:${reasonColor}">${esc(it.reason)}</div>
                        ${editForm}
                    </td>
                    <td data-label="Action" class="is-num">${actionHtml}</td>
                </tr>`;
            }).join('');

            dBodyEl.querySelectorAll('[data-cblk-edit]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    editingItemIdx = parseInt(btn.dataset.cblkEdit, 10);
                    renderDetail();
                    const inp = dBodyEl.querySelector('[data-redit-inp]');
                    if (inp) { inp.focus(); inp.select(); }
                });
            });
            dBodyEl.querySelectorAll('[data-redit-cancel]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    editingItemIdx = null;
                    renderDetail();
                });
            });
            dBodyEl.querySelectorAll('[data-redit-save]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.dataset.reditSave, 10);
                    const inp = dBodyEl.querySelector('[data-redit-inp]');
                    const nextRecip = (inp ? inp.value : '').trim();
                    if (!nextRecip) {
                        if (inp) inp.classList.add('is-invalid');
                        toast('Enter a valid email address or phone number.', 'warn');
                        return;
                    }
                    if (nextRecip.includes('@') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nextRecip)) {
                        if (inp) inp.classList.add('is-invalid');
                        toast('Please enter a valid email address.', 'warn');
                        return;
                    }
                    const prevRecip = b.items[idx].recipient;
                    b.items[idx].recipient = nextRecip;
                    b.items[idx].status = 'Completed';
                    b.items[idx].reason = 'Updated recipient and retried successfully';
                    editingItemIdx = null;
                    recomputeBatch(b);
                    window.nvCorpApi?.dispatch('bulk.retry_item', {
                        batch_id: b.id,
                        item_index: idx,
                        previous_recipient: prevRecip,
                        recipient: nextRecip,
                        product: b.items[idx].product,
                        amount_usd: b.items[idx].usd,
                        status: b.status,
                    });
                    renderDetail();
                    renderHistory();
                    toast(`Retried item for ${nextRecip}. Batch ${b.id} is now ${b.status}.`, 'good');
                });
            });
            const editInp = dBodyEl.querySelector('[data-redit-inp]');
            if (editInp) {
                editInp.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const saveBtn = dBodyEl.querySelector('[data-redit-save]');
                        if (saveBtn) saveBtn.click();
                    } else if (e.key === 'Escape') {
                        editingItemIdx = null;
                        renderDetail();
                    }
                });
            }
        }

        const hasFailed = failCnt > 0;
        dlFailBtn.disabled = !hasFailed;
        retryAll.disabled = !hasFailed;
    }

    function openDetail(id) {
        activeBatchId = id;
        activeItemFilter = 'all';
        editingItemIdx = null;
        dSearchEl.value = '';
        document.querySelectorAll('[data-cblk-df]').forEach((b) => {
            b.classList.toggle('is-active', b.dataset.cblkDf === 'all');
        });
        renderDetail();
        dModal.hidden = false;
    }

    dSearchEl.addEventListener('input', renderDetail);
    document.querySelectorAll('[data-cblk-df]').forEach((b) => {
        b.addEventListener('click', () => {
            activeItemFilter = b.dataset.cblkDf;
            editingItemIdx = null;
            document.querySelectorAll('[data-cblk-df]').forEach((x) => x.classList.toggle('is-active', x === b));
            renderDetail();
        });
    });
    document.getElementById('nv-cblk-dreset').addEventListener('click', () => {
        dSearchEl.value = '';
        activeItemFilter = 'all';
        document.querySelectorAll('[data-cblk-df]').forEach((x) => x.classList.toggle('is-active', x.dataset.cblkDf === 'all'));
        renderDetail();
    });
    document.querySelectorAll('[data-cblk-dclose]').forEach((el) => {
        el.addEventListener('click', () => {
            dModal.hidden = true;
            editingItemIdx = null;
        });
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !dModal.hidden && editingItemIdx === null) {
            dModal.hidden = true;
        }
    });

    dlFailBtn.addEventListener('click', () => {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        const failed = b.items.filter((x) => x.status === 'Failed');
        if (!failed.length) return;
        const csv = [
            ['recipient', 'product', 'amount_usd', 'reason'],
            ...failed.map((f) => [f.recipient, f.product, f.usd, f.reason]),
        ].map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        a.download = `${b.id}-failed.csv`;
        a.click();
        toast(`Downloaded ${failed.length} failed item(s) from ${b.id}.`, 'good');
    });

    retryAll.addEventListener('click', () => {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        let retried = 0;
        const retriedItems = [];
        b.items.forEach((it, idx) => {
            if (it.status === 'Failed') {
                it.status = 'Completed';
                it.reason = 'Retried and delivered successfully';
                retriedItems.push({ index: idx, recipient: it.recipient, product: it.product, amount_usd: it.usd });
                retried++;
            }
        });
        if (!retried) return;
        editingItemIdx = null;
        recomputeBatch(b);
        window.nvCorpApi?.dispatch('bulk.retry_failed', {
            batch_id: b.id,
            retried_count: retried,
            status: b.status,
            items: retriedItems,
        });
        renderDetail();
        renderHistory();
        toast(`Retried ${retried} failed item(s). ${b.id} is now ${b.status}.`, 'good');
    });
})();
</script>
