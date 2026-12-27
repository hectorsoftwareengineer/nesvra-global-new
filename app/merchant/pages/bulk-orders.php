<?php

declare(strict_types=1);
/**
 * Merchant Bulk Orders (app/merchant/pages/bulk-orders.php)
 * End-to-end bulk wholesale ordering across 3 Tostra .nv-tabs:
 * - Upload CSV: drag & drop + real FileReader CSV parsing + downloadable template + Aurora Batch Summary
 * - Manual builder: SKU/Qty/Recipient form + per-row remove + matching Aurora Batch Summary & FX preview
 * - Batch history: live prepending on submit, search, status filter pills, and global Receipt modal
 */

$tabParam = $_GET['tab'] ?? 'csv';
$activeTab = in_array($tabParam, ['csv', 'manual', 'history'], true) ? $tabParam : 'csv';
$walletOptions = array_values(array_filter($nvMerchantWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
$defaultWalletCode = strtoupper((string) ($nvMerchantDefaultWallet ?? 'USD'));
$curCode = strtoupper((string) ($nvCurMeta['code'] ?? 'USD'));
$curRate = (float) ($nvCurMeta['rate'] ?? 1.0);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

// Enrich catalogue with resolved real brand SVG paths for JS queue rendering
$bulkCatJson = [];
foreach ($nvMerchantCatalogue as $c) {
    $b = nv_brand_resolve($c['brand']);
    $bulkCatJson[] = [
        'sku'      => $c['sku'],
        'name'     => $c['name'],
        'brand'    => $b['name'],
        'category' => $c['category'],
        'src'      => $b['src'],
        'bg'       => $b['bg'],
        'short'    => $b['short'],
        'price'    => (float) $c['wholesale_usd'],
        'mode'     => $c['stock_mode'],
    ];
}

// Slimmed country-keyed telecom registry (all 19 countries) from platform-api.php
$defaultCountry = isset($nvMerchantTelecom[$nvMerchantDefaultCountry])
    ? $nvMerchantDefaultCountry
    : (isset($nvMerchantTelecom['NG']) ? 'NG' : (string) array_key_first($nvMerchantTelecom));

$telecomByCountry = [];
foreach ($nvMerchantTelecom as $cc => $meta) {
    $opsOut = [];
    foreach (($meta['operators'] ?? []) as $op) {
        $opId = (string) ($op['id'] ?? '');
        $opName = (string) ($op['name'] ?? '');
        $opLogo = (string) ($op['logo'] ?? '');
        $opBg = (string) ($op['bg'] ?? '#061B52');
        $opMono = (string) ($op['mono'] ?? strtoupper(substr($opName, 0, 2)));
        $airtimePresets = (array) ($op['airtime']['presets_usd'] ?? [5]);
        $airtimeDefaultUsd = (float) ($airtimePresets[2] ?? $airtimePresets[0] ?? 5.0);
        $airtimeSku = 'AT-' . strtoupper(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $opId), '-'));
        $plansOut = [];
        foreach (($op['data_plans'] ?? []) as $pl) {
            $plansOut[] = [
                'sku'      => (string) ($pl['sku'] ?? ''),
                'name'     => trim($opName . ' ' . (string) ($pl['label'] ?? '') . ' · ' . (string) ($pl['validity'] ?? '')),
                'label'    => (string) ($pl['label'] ?? ''),
                'validity' => (string) ($pl['validity'] ?? ''),
                'price'    => (float) ($pl['price_usd'] ?? 0),
            ];
        }
        $opsOut[] = [
            'id'          => $opId,
            'name'        => $opName,
            'logo'        => $opLogo,
            'bg'          => $opBg,
            'mono'        => $opMono,
            'airtime_sku' => $airtimeSku,
            'airtime_usd' => $airtimeDefaultUsd,
            'data_plans'  => $plansOut,
        ];
    }
    $telecomByCountry[$cc] = [
        'code'      => (string) ($meta['code'] ?? $cc),
        'name'      => (string) ($meta['name'] ?? $cc),
        'dial'      => (string) ($meta['dial'] ?? ''),
        'example'   => (string) ($meta['example'] ?? ''),
        'currency'  => (string) ($meta['currency'] ?? 'USD'),
        'operators' => $opsOut,
    ];
}
$globalManualCats = array_values(array_filter(
    $nvMerchantCatalogue,
    static fn(array $c): bool => !in_array((string) ($c['category'] ?? ''), ['Airtime', 'Mobile data'], true)
));
$defaultTelecom = $telecomByCountry[$defaultCountry] ?? ['name' => 'Nigeria', 'dial' => '+234', 'example' => '803 551 0912', 'operators' => []];

$cntAll       = count($nvMerchantBatches);
$cntCompleted = count(array_filter($nvMerchantBatches, static fn($b) => $b['status'] === 'Completed'));
$cntPartial   = count(array_filter($nvMerchantBatches, static fn($b) => $b['status'] === 'Partial'));
$cntFailed    = count(array_filter($nvMerchantBatches, static fn($b) => $b['status'] === 'Failed'));

$statusCls = static fn(string $s): string => match ($s) {
    'Completed' => 'is-good',
    'Partial'   => 'is-warn',
    default     => 'is-bad',
};
?>
<div class="nv-ov" id="nv-mbulk-page">

    <nav class="nv-tabs" role="tablist" aria-label="Bulk order workspace">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'csv' ? ' is-active' : '' ?>" data-mblk-tab="csv" role="tab" aria-selected="<?= $activeTab === 'csv' ? 'true' : 'false' ?>">
            Upload CSV
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'manual' ? ' is-active' : '' ?>" data-mblk-tab="manual" role="tab" aria-selected="<?= $activeTab === 'manual' ? 'true' : 'false' ?>">
            Manual builder
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-mblk-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Batch history <span class="nv-tabs__badge" id="nv-mblk-hbadge"><?= $cntAll ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Upload CSV -->
    <div data-mblk-panel="csv"<?= $activeTab === 'csv' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Drop CSV manifest</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Columns: <code>sku, quantity, recipient, reference</code> (up to 5,000 rows per batch).</p>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="nv-btn-ghost" id="nv-mblk-tpl" style="height:34px;padding:0 12px;font-size:12px">Download template</button>
                        <button type="button" class="nv-btn-ghost" id="nv-mblk-sample" style="height:34px;padding:0 12px;font-size:12px">Load sample (4 rows)</button>
                    </div>
                </div>

                <label for="nv-mblk-file" id="nv-mblk-drop" class="nv-dropzone">
                    <span style="display:grid;place-items:center;width:44px;height:44px;border-radius:14px;background:rgba(43,91,255,0.12);color:#2B5BFF">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </span>
                    <b>Drop your wholesale CSV file here or click to browse</b>
                    <small>Parsed and validated locally before debiting your selected wallet.</small>
                    <input type="file" id="nv-mblk-file" accept=".csv,text/csv" hidden>
                </label>

                <div id="nv-mblk-queue-wrap" hidden style="margin-top:20px">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;flex-wrap:wrap">
                        <h3 style="margin:0;font-size:14.5px;font-weight:700;color:var(--nv-ink)">Validated batch queue (<span id="nv-mblk-qcount">0</span> rows)</h3>
                        <button type="button" class="nv-btn-ghost" id="nv-mblk-clear" style="height:30px;padding:0 12px;font-size:12px">Clear queue</button>
                    </div>
                    <div class="nv-table-wrap">
                        <table class="nv-table nv-table--cards">
                            <thead>
                                <tr>
                                    <th>Product &amp; SKU</th>
                                    <th>Recipient</th>
                                    <th class="is-num">Qty</th>
                                    <th class="is-num">Est. total</th>
                                    <th>Status</th>
                                    <th class="is-num"></th>
                                </tr>
                            </thead>
                            <tbody id="nv-mblk-qbody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-mblk-cpill">0 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated wholesale debit</small>
                    <b id="nv-mblk-sum-usd"><?= nv_fmt_local(0) ?></b>
                    <span id="nv-mblk-sum-fx">Select a batch to preview wallet debit</span>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Valid rows</span><b id="nv-mblk-crows">0</b></div>
                    <div><span>Total units</span><b id="nv-mblk-cunits">0</b></div>
                    <div><span>Batch fee</span><b><?= nv_fmt_local(0) ?></b></div>
                </div>

                <label class="nv-rcg-navy__lbl" for="nv-mblk-csv-title">Batch name (optional)</label>
                <input type="text" id="nv-mblk-csv-title" class="nv-rcg-navy__inp" placeholder="e.g. Lagos reseller weekly run">

                <label class="nv-rcg-navy__lbl" for="nv-mblk-wal">Funding wallet</label>
                <select id="nv-mblk-wal" class="nv-rcg-navy__inp" style="margin-bottom:8px">
                    <?php foreach ($walletOptions as $w):
                        $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
                    ?>
                        <option value="<?= htmlspecialchars($wCode, ENT_QUOTES, 'UTF-8') ?>"
                                data-balance="<?= htmlspecialchars(number_format((float) ($w['amount'] ?? 0), (int) ($w['decimals'] ?? 2), '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                data-rate="<?= (float) ($w['rate'] ?? 1.0) ?>"
                                data-decimals="<?= (int) ($w['decimals'] ?? 2) ?>"
                                data-sym="<?= htmlspecialchars((string) $w['symbol'], ENT_QUOTES, 'UTF-8') ?>"<?= $wCode === $defaultWalletCode ? ' selected' : '' ?>>
                            <?= htmlspecialchars($wCode . ' · ' . nv_fmt_money((float) ($w['amount'] ?? 0), $wCode), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="nv-mblk-csv-warn" hidden style="font-size:12px;font-weight:600;color:#FCA5A5;margin-bottom:12px"></div>

                <button type="button" id="nv-mblk-submit" class="nv-pbtn nv-pbtn--add" style="width:100%;justify-content:center;margin-top:8px" disabled>
                    Execute bulk order
                </button>
            </section>
        </div>
    </div>

    <!-- Tab 2: Manual builder -->
    <div data-mblk-panel="manual"<?= $activeTab === 'manual' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0 0 4px">Add a manual order row</h2>
                        <p class="nv-muted" style="margin:0;font-size:13px">Build a targeted wholesale batch one recipient at a time, then submit from the summary panel.</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <label class="nv-muted" for="nv-mblk-country" style="font-size:12px;font-weight:600;white-space:nowrap">Country</label>
                        <select id="nv-mblk-country" class="nv-input" aria-label="Select telecom country" style="height:36px;width:auto;min-width:170px;padding:0 12px;font-size:13px">
                            <?php foreach ($nvMerchantTelecom as $cc => $meta): ?>
                                <option value="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"<?= $cc === $defaultCountry ? ' selected' : '' ?>>
                                    <?= htmlspecialchars(($meta['name'] ?? $cc) . ' (' . $cc . ')', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <form id="nv-mblk-mform" class="nv-fgrid-bulk">
                    <div>
                        <label class="nv-field__label" for="nv-mblk-sku">Wholesale SKU</label>
                        <select id="nv-mblk-sku" class="nv-input">
                            <?php if (!empty($defaultTelecom['operators'])): ?>
                                <optgroup label="<?= htmlspecialchars($defaultTelecom['name'] . ' · Airtime & Data', ENT_QUOTES, 'UTF-8') ?>">
                                    <?php foreach ($defaultTelecom['operators'] as $op): ?>
                                        <option value="<?= htmlspecialchars($op['airtime_sku'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($op['airtime_sku'] . ' · ' . $op['name'] . ' Airtime (' . nv_fmt_local((float) $op['airtime_usd']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                        <?php foreach ($op['data_plans'] as $pl): ?>
                                            <option value="<?= htmlspecialchars($pl['sku'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($pl['sku'] . ' · ' . $pl['name'] . ' (' . nv_fmt_local((float) $pl['price']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endif; ?>
                            <optgroup label="Global · Gift cards, Gaming &amp; eSIM">
                                <?php foreach ($globalManualCats as $c): ?>
                                    <option value="<?= htmlspecialchars($c['sku'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($c['sku'] . ' · ' . $c['name'] . ' (' . nv_fmt_local((float) $c['wholesale_usd']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="nv-field__label" for="nv-mblk-mqty">Qty</label>
                        <input type="number" id="nv-mblk-mqty" class="nv-input" min="1" value="5" required>
                    </div>
                    <div>
                        <label class="nv-field__label" for="nv-mblk-mrec">Recipient email / MSISDN</label>
                        <input type="text" id="nv-mblk-mrec" class="nv-input" placeholder="<?= htmlspecialchars(trim(($defaultTelecom['dial'] ?? '+234') . ' ' . ($defaultTelecom['example'] ?? '803 551 0912')) . ' or email', ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 18px;white-space:nowrap">+ Add row</button>
                </form>

                <div id="nv-mblk-mqueue" hidden style="margin-top:22px">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;flex-wrap:wrap">
                        <h3 style="margin:0;font-size:14.5px;font-weight:700;color:var(--nv-ink)">Manual batch queue (<span id="nv-mblk-mcount">0</span> rows)</h3>
                        <button type="button" class="nv-btn-ghost" id="nv-mblk-mclear" style="height:30px;padding:0 12px;font-size:12px">Clear all</button>
                    </div>
                    <div class="nv-table-wrap">
                        <table class="nv-table nv-table--cards">
                            <thead>
                                <tr>
                                    <th>Product &amp; SKU</th>
                                    <th>Recipient</th>
                                    <th class="is-num">Qty</th>
                                    <th class="is-num">Subtotal</th>
                                    <th class="is-num"></th>
                                </tr>
                            </thead>
                            <tbody id="nv-mblk-mbody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">MANUAL BATCH</span>
                    <span class="nv-pill is-info" id="nv-mblk-mpill">0 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated wholesale debit</small>
                    <b id="nv-mblk-msum-usd"><?= nv_fmt_local(0) ?></b>
                    <span id="nv-mblk-msum-fx">Add rows to preview wallet debit</span>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Rows queued</span><b id="nv-mblk-mrows">0</b></div>
                    <div><span>Total units</span><b id="nv-mblk-munits">0</b></div>
                    <div><span>Delivery mode</span><b>Instant API / Vault</b></div>
                </div>

                <label class="nv-rcg-navy__lbl" for="nv-mblk-man-title">Batch name (optional)</label>
                <input type="text" id="nv-mblk-man-title" class="nv-rcg-navy__inp" placeholder="e.g. Client gift card dispatch">

                <label class="nv-rcg-navy__lbl" for="nv-mblk-mwal">Funding wallet</label>
                <select id="nv-mblk-mwal" class="nv-rcg-navy__inp" style="margin-bottom:8px">
                    <?php foreach ($walletOptions as $w):
                        $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
                    ?>
                        <option value="<?= htmlspecialchars($wCode, ENT_QUOTES, 'UTF-8') ?>"
                                data-balance="<?= htmlspecialchars(number_format((float) ($w['amount'] ?? 0), (int) ($w['decimals'] ?? 2), '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                data-rate="<?= (float) ($w['rate'] ?? 1.0) ?>"
                                data-decimals="<?= (int) ($w['decimals'] ?? 2) ?>"
                                data-sym="<?= htmlspecialchars((string) $w['symbol'], ENT_QUOTES, 'UTF-8') ?>"<?= $wCode === $defaultWalletCode ? ' selected' : '' ?>>
                            <?= htmlspecialchars($wCode . ' · ' . nv_fmt_money((float) ($w['amount'] ?? 0), $wCode), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div id="nv-mblk-man-warn" hidden style="font-size:12px;font-weight:600;color:#FCA5A5;margin-bottom:12px"></div>

                <button type="button" id="nv-mblk-msubmit" class="nv-pbtn nv-pbtn--add" style="width:100%;justify-content:center;margin-top:8px" disabled>
                    Create bulk order
                </button>
            </section>
        </div>
    </div>

    <!-- Tab 3: Batch history -->
    <section class="nv-card nv-card--flush" data-mblk-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mblk-hq" placeholder="Search batch ID, title or channel..." autocomplete="off">
            </div>
            <button type="button" id="nv-mblk-newbtn" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ New bulk order</button>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Batch status filter">
            <button type="button" class="nv-mkt-tab is-active" data-mblk-hst="all" role="tab" aria-selected="true">All <span class="nv-mkt-tab__n" id="nv-mblk-cnt-all"><?= $cntAll ?></span></button>
            <button type="button" class="nv-mkt-tab" data-mblk-hst="completed" role="tab" aria-selected="false">Completed <span class="nv-mkt-tab__n" id="nv-mblk-cnt-completed"><?= $cntCompleted ?></span></button>
            <button type="button" class="nv-mkt-tab" data-mblk-hst="partial" role="tab" aria-selected="false">Partial <span class="nv-mkt-tab__n" id="nv-mblk-cnt-partial"><?= $cntPartial ?></span></button>
            <button type="button" class="nv-mkt-tab" data-mblk-hst="failed" role="tab" aria-selected="false">Failed <span class="nv-mkt-tab__n" id="nv-mblk-cnt-failed"><?= $cntFailed ?></span></button>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mblk-hist-table">
                <thead>
                    <tr>
                        <th>Batch &amp; Title</th>
                        <th>Channel</th>
                        <th class="is-num">Delivered / Rows</th>
                        <th class="is-num">Total</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-mblk-hist-body">
                    <?php foreach ($nvMerchantBatches as $b):
                        $totStr = nv_fmt_money((float) $b['total'], $b['cur']);
                        $searchStr = strtolower($b['id'] . ' ' . $b['title'] . ' ' . $b['channel'] . ' ' . $b['cur']);
                    ?>
                        <tr data-batch-id="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-title="<?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?>"
                            data-channel="<?= htmlspecialchars($b['channel'], ENT_QUOTES, 'UTF-8') ?>"
                            data-date="<?= htmlspecialchars($b['date'], ENT_QUOTES, 'UTF-8') ?>"
                            data-total="<?= htmlspecialchars($totStr, ENT_QUOTES, 'UTF-8') ?>"
                            data-status="<?= htmlspecialchars(strtolower($b['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Batch">
                                <strong><?= htmlspecialchars($b['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($b['id'] . ' · ' . $b['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Channel"><span class="nv-muted"><?= htmlspecialchars($b['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Delivered" class="is-num nv-mblk-hdeliv"><?= (int) $b['ok'] ?> / <?= (int) $b['rows'] ?></td>
                            <td data-label="Total" class="is-num">
                                <strong><?= htmlspecialchars($totStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($b['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $b['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status"><span class="nv-pill nv-mblk-hpill <?= $statusCls($b['status']) ?>"><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                                    <button type="button" class="nv-btn-ghost" data-mblk-view="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 11px;font-size:12px">View items</button>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($b['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($b['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars($b['title'] . ' (' . $b['rows'] . ' rows)', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars($b['cur'] . ' Business Wallet', ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($totStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['trading'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-usd="<?= number_format((float) $b['usd'], 2, '.', '') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Batch Items Breakdown Modal -->
<div class="nv-modal" id="nv-mblk-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-mblk-dclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mblk-dtitle" style="max-width:880px">
        <button type="button" class="nv-modal__close" aria-label="Close batch breakdown" data-mblk-dclose>&times;</button>
        <span class="nv-modal__cat" id="nv-mblk-dmeta">BTH-9036</span>
        <h3 class="nv-modal__title" id="nv-mblk-dtitle">Batch breakdown</h3>

        <div id="nv-mblk-dsummary" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px"></div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:16px 0 12px">
            <div style="display:flex;gap:6px;flex-wrap:wrap" role="tablist" aria-label="Filter batch items">
                <button type="button" class="nv-mkt-tab is-active" data-mblk-df="all" role="tab" aria-selected="true" style="height:32px;padding:0 12px;font-size:12px">All</button>
                <button type="button" class="nv-mkt-tab" data-mblk-df="delivered" role="tab" aria-selected="false" style="height:32px;padding:0 12px;font-size:12px">Delivered</button>
                <button type="button" class="nv-mkt-tab" data-mblk-df="failed" role="tab" aria-selected="false" style="height:32px;padding:0 12px;font-size:12px">Failed</button>
            </div>
            <div class="nv-mkt-search" style="max-width:260px;height:36px;box-shadow:none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mblk-dq" placeholder="Filter recipient or SKU..." autocomplete="off">
            </div>
        </div>

        <div class="nv-table-wrap" style="border:1px solid var(--nv-line);border-radius:14px;overflow-x:auto">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Product &amp; SKU</th>
                        <th>Recipient</th>
                        <th class="is-num">Qty</th>
                        <th class="is-num">Subtotal</th>
                        <th>Status &amp; Reason</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-mblk-dbody"></tbody>
            </table>
        </div>

        <div class="nv-modal__foot" id="nv-mblk-dfoot" style="margin-top:16px;justify-content:flex-end;gap:10px" hidden>
            <button type="button" class="nv-btn-ghost" id="nv-mblk-dlfail">Download failed CSV</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-mblk-retryall" style="height:38px;padding:0 16px">Retry all failed</button>
        </div>
    </div>
</div>

<script>
(() => {
    const catalogue = <?= json_encode($bulkCatJson, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const telecomByCountry = <?= json_encode($telecomByCountry, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const catBySku = Object.fromEntries(catalogue.map((c) => [c.sku.toUpperCase(), c]));
    Object.values(telecomByCountry).forEach((country) => {
        (country.operators || []).forEach((op) => {
            if (op.airtime_sku) {
                catBySku[op.airtime_sku.toUpperCase()] = {
                    sku: op.airtime_sku,
                    name: `${op.name} Airtime`,
                    brand: op.name,
                    src: op.logo || '',
                    bg: op.bg || '#061B52',
                    short: op.mono || op.name.slice(0, 2).toUpperCase(),
                    price: Number(op.airtime_usd || 5),
                    mode: 'Instant API',
                };
            }
            (op.data_plans || []).forEach((pl) => {
                if (!pl.sku) return;
                catBySku[pl.sku.toUpperCase()] = {
                    sku: pl.sku,
                    name: pl.name,
                    brand: op.name,
                    src: op.logo || '',
                    bg: op.bg || '#061B52',
                    short: op.mono || op.name.slice(0, 2).toUpperCase(),
                    price: Number(pl.price || 0),
                    mode: 'Instant API',
                };
            });
        });
    });
    const merchantTrading = <?= json_encode($nvMerchantProfile['trading'], JSON_HEX_TAG) ?>;
    const batchItemsStore = <?= json_encode($nvMerchantBatchItems, JSON_HEX_TAG) ?>;
    const curCode = <?= json_encode($curCode, JSON_HEX_TAG) ?>;
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym, JSON_HEX_TAG) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtNative = (amt, sym, dec) => sym + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

    const allWalletSelects = [
        document.getElementById('nv-mblk-wal'),
        document.getElementById('nv-mblk-mwal'),
    ].filter(Boolean);

    function getWalletInfo(selectEl, usd) {
        const opt = selectEl.options[selectEl.selectedIndex];
        const code = (opt && opt.value) || 'USD';
        const rate = parseFloat((opt && opt.dataset.rate) || '1') || 1;
        const sym = (opt && opt.dataset.sym) || curSym;
        const dec = Math.max(0, parseInt((opt && opt.dataset.decimals) || '2', 10));
        const bal = parseFloat((opt && opt.dataset.balance) || '0') || 0;
        const rawDebit = code === 'USD' ? usd : (usd * rate * 1.0045);
        const debitNative = Number(rawDebit.toFixed(dec));
        const remaining = Number((bal - debitNative).toFixed(dec));
        return { opt, code, rate, sym, dec, bal, debitNative, remaining, insufficient: usd > 0 && debitNative > bal };
    }

    function deductWalletBalance(code, debitNative) {
        allWalletSelects.forEach((sel) => {
            Array.from(sel.options).forEach((opt) => {
                if (opt.value !== code) return;
                const dec = Math.max(0, parseInt(opt.dataset.decimals || '2', 10));
                const sym = opt.dataset.sym || curSym;
                const curBal = parseFloat(opt.dataset.balance || '0') || 0;
                const nextBal = Math.max(0, Number((curBal - debitNative).toFixed(dec)));
                opt.dataset.balance = String(nextBal);
                opt.textContent = `${code} · ${fmtNative(nextBal, sym, dec)}`;
            });
        });
    }

    const tabs = Array.from(document.querySelectorAll('[data-mblk-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mblk-panel]'));
    const line = document.querySelector('#nv-mbulk-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mbulk-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.mblkTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.mblkPanel !== target; });
        const url = new URL(window.location.href);
        url.searchParams.set('tab', target);
        window.history.replaceState({}, '', url.toString());
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.mblkTab)));
    document.getElementById('nv-mblk-newbtn').addEventListener('click', () => switchTab('csv'));

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }
    function brandBadge(sku) {
        const c = catBySku[String(sku || '').toUpperCase()];
        if (c && c.src) {
            return `<span class="nv-ord-item__ico nv-brand-ico" style="width:32px;height:32px;background:${esc(c.bg)};border:1px solid rgba(15,23,42,0.10);padding:4px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;overflow:hidden"><img src="${esc(c.src)}" alt="${esc(c.brand)}" style="width:100%;height:100%;object-fit:contain;display:block"></span>`;
        }
        const sh = esc((c && c.short) || String(sku || 'NV').slice(0, 2).toUpperCase());
        const bg = esc((c && c.bg) || '#061B52');
        return `<span class="nv-ord-item__ico" style="width:32px;height:32px;border-radius:9px;background:${bg};color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex:0 0 auto">${sh}</span>`;
    }
    function fxLabel(usd, selectEl) {
        const wi = getWalletInfo(selectEl, usd);
        if (usd <= 0) {
            return `Available ${wi.code}: ${fmtNative(wi.bal, wi.sym, wi.dec)}`;
        }
        if (wi.code === 'USD') {
            return `Direct USD debit: ${fmtNative(wi.debitNative, wi.sym, wi.dec)} · Left: ${fmtNative(Math.max(0, wi.remaining), wi.sym, wi.dec)}`;
        }
        return `Debit: ${fmtNative(wi.debitNative, wi.sym, wi.dec)} ${wi.code} (0.45% FX) · Left: ${fmtNative(Math.max(0, wi.remaining), wi.sym, wi.dec)}`;
    }

    function renderQueue(rows, els, onRemove) {
        let totUsd = 0, units = 0;
        els.body.innerHTML = rows.map((r, i) => {
            totUsd += r.usd;
            units += r.qty;
            const statusCol = els.showStatus ? `<td data-label="Status"><span class="nv-pill ${r.valid ? 'is-good' : 'is-warn'}">${r.valid ? 'Valid' : 'Custom'}</span></td>` : '';
            return `<tr>
                <td data-label="Product">
                    <div class="nv-ord-item">
                        ${brandBadge(r.sku)}
                        <div class="nv-ord-item__meta">
                            <strong>${esc(r.name)}</strong>
                            <small>${esc(r.sku)}</small>
                        </div>
                    </div>
                </td>
                <td data-label="Recipient"><span class="nv-muted">${esc(r.recipient)}</span></td>
                <td data-label="Qty" class="is-num">${r.qty}</td>
                <td data-label="Est. total" class="is-num"><strong>${esc(fmtLocal(r.usd))}</strong></td>
                ${statusCol}
                <td data-label="" class="is-num">
                    <button type="button" class="nv-btn-ghost" data-rm="${i}" aria-label="Remove row" style="height:28px;width:28px;padding:0;border-radius:8px">&times;</button>
                </td>
            </tr>`;
        }).join('');
        els.body.querySelectorAll('[data-rm]').forEach((b) => {
            b.addEventListener('click', () => onRemove(parseInt(b.dataset.rm, 10)));
        });
        const wi = getWalletInfo(els.wallet, totUsd);
        els.wrap.hidden = rows.length === 0;
        els.submit.disabled = rows.length === 0 || wi.insufficient;
        if (els.warn) {
            if (wi.insufficient) {
                els.warn.textContent = `Insufficient ${wi.code} balance (short by ${fmtNative(wi.debitNative - wi.bal, wi.sym, wi.dec)}).`;
                els.warn.hidden = false;
            } else {
                els.warn.textContent = '';
                els.warn.hidden = true;
            }
        }
        els.count.textContent = String(rows.length);
        els.pill.textContent = rows.length + (rows.length === 1 ? ' row' : ' rows');
        els.rows.textContent = String(rows.length);
        els.units.textContent = String(units);
        els.sumUsd.textContent = fmtLocal(totUsd);
        els.sumFx.textContent = fxLabel(totUsd, els.wallet);
    }

    // Batch history filtering + live prepend on submit
    let seqBatch = 9042;
    let histStatus = 'all';
    const histBody = document.getElementById('nv-mblk-hist-body');
    const histQ = document.getElementById('nv-mblk-hq');

    function filterHistory() {
        const q = (histQ.value || '').trim().toLowerCase();
        const rows = Array.from(histBody.querySelectorAll('tr'));
        let all = 0, comp = 0, part = 0, fail = 0;
        rows.forEach((tr) => {
            all++;
            if (tr.dataset.status === 'completed') comp++;
            else if (tr.dataset.status === 'partial') part++;
            else if (tr.dataset.status === 'failed') fail++;
            tr.hidden = !((histStatus === 'all' || tr.dataset.status === histStatus) && (!q || (tr.dataset.search || '').includes(q)));
        });
        document.getElementById('nv-mblk-hbadge').textContent = String(all);
        document.getElementById('nv-mblk-cnt-all').textContent = String(all);
        document.getElementById('nv-mblk-cnt-completed').textContent = String(comp);
        document.getElementById('nv-mblk-cnt-partial').textContent = String(part);
        document.getElementById('nv-mblk-cnt-failed').textContent = String(fail);
    }
    histQ.addEventListener('input', filterHistory);
    document.querySelectorAll('[data-mblk-hst]').forEach((p) => {
        p.addEventListener('click', () => {
            document.querySelectorAll('[data-mblk-hst]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
            histStatus = p.dataset.mblkHst;
            filterHistory();
        });
    });

    function submitBatch(rows, channel, titleInput, walletSelect, apiRouteKey) {
        if (!rows.length) return false;
        const totUsd = rows.reduce((s, r) => s + r.usd, 0);
        const wi = getWalletInfo(walletSelect, totUsd);
        if (wi.insufficient) {
            window.nvToast?.(`Insufficient ${wi.code} balance (short by ${fmtNative(wi.debitNative - wi.bal, wi.sym, wi.dec)}).`, 'warn');
            return false;
        }
        const cur = wi.code;
        const totStr = fmtNative(wi.debitNative, wi.sym, wi.dec);
        deductWalletBalance(cur, wi.debitNative);
        const id = 'BTH-' + (seqBatch++);
        const ref = 'TXN-99' + Math.floor(1000 + Math.random() * 8999);
        const dateStr = 'Just now';
        const title = (titleInput.value || '').trim() || `${channel} batch (${rows.length} rows)`;

        const tr = document.createElement('tr');
        tr.dataset.batchId = id;
        tr.dataset.title = title;
        tr.dataset.channel = channel;
        tr.dataset.date = dateStr;
        tr.dataset.total = totStr;
        tr.dataset.status = 'completed';
        tr.dataset.search = `${id} ${title} ${channel} ${cur}`.toLowerCase();
        batchItemsStore[id] = rows.map((r) => ({
            sku: r.sku, name: r.name, recipient: r.recipient, qty: r.qty, usd: r.usd, status: 'Delivered', reason: '',
        }));
        tr.innerHTML = `
            <td data-label="Batch">
                <strong>${esc(title)}</strong>
                <div class="nv-muted" style="font-size:12px">${esc(id)} · ${dateStr}</div>
            </td>
            <td data-label="Channel"><span class="nv-muted">${esc(channel)}</span></td>
            <td data-label="Delivered" class="is-num nv-mblk-hdeliv">${rows.length} / ${rows.length}</td>
            <td data-label="Total" class="is-num">
                <strong>${esc(totStr)}</strong>
                ${cur !== curCode ? `<div class="nv-muted" style="font-size:11px">${esc(fmtLocal(totUsd))}</div>` : ''}
            </td>
            <td data-label="Status"><span class="nv-pill nv-mblk-hpill is-good">Completed</span></td>
            <td data-label="Actions" class="is-num">
                <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" data-mblk-view="${esc(id)}" style="height:30px;padding:0 11px;font-size:12px">View items</button>
                    <button type="button" class="nv-rcp-btn" data-rcp-open
                        data-rcp-id="${esc(id)}" data-rcp-ref="${esc(ref)}" data-rcp-date="${dateStr}"
                        data-rcp-item="${esc(title + ' (' + rows.length + ' rows)')}"
                        data-rcp-method="${esc(cur + ' Business Wallet')}"
                        data-rcp-total="${esc(totStr)}" data-rcp-billed="${esc(merchantTrading)}"
                        data-rcp-usd="${totUsd.toFixed(2)}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                        View receipt
                    </button>
                </div>
            </td>`;
        histBody.prepend(tr);
        if (apiRouteKey) {
            window.nvMerchantApi?.dispatch(apiRouteKey, {
                batch_id: id,
                title,
                channel,
                rows: rows.map((r) => ({ sku: r.sku, qty: r.qty, recipient: r.recipient, usd: Number(r.usd.toFixed(2)) })),
                total_usd: Number(totUsd.toFixed(2)),
                wallet_code: cur,
                debit_native: wi.debitNative,
            });
        }
        titleInput.value = '';
        histStatus = 'all';
        document.querySelectorAll('[data-mblk-hst]').forEach((x) => {
            const on = x.dataset.mblkHst === 'all';
            x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        filterHistory();
        switchTab('history');
        window.nvToast?.(`Bulk order ${id} created (${rows.length} rows, ${totStr}).`, 'good');
        return true;
    }

    // CSV state & real parser
    let csvRows = [];
    const csvEls = {
        wrap: document.getElementById('nv-mblk-queue-wrap'),
        body: document.getElementById('nv-mblk-qbody'),
        count: document.getElementById('nv-mblk-qcount'),
        pill: document.getElementById('nv-mblk-cpill'),
        rows: document.getElementById('nv-mblk-crows'),
        units: document.getElementById('nv-mblk-cunits'),
        sumUsd: document.getElementById('nv-mblk-sum-usd'),
        sumFx: document.getElementById('nv-mblk-sum-fx'),
        wallet: document.getElementById('nv-mblk-wal'),
        warn: document.getElementById('nv-mblk-csv-warn'),
        submit: document.getElementById('nv-mblk-submit'),
        showStatus: true,
    };
    const drawCsv = () => renderQueue(csvRows, csvEls, (idx) => { csvRows.splice(idx, 1); drawCsv(); });
    csvEls.wallet.addEventListener('change', drawCsv);

    function parseCsvText(text) {
        const lines = String(text || '').split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        const parsed = [];
        lines.forEach((line, idx) => {
            const cols = line.split(',').map((c) => c.trim().replace(/^"|"$/g, ''));
            if (idx === 0 && cols[0].toLowerCase() === 'sku') return;
            if (cols.length < 3) return;
            const sku = cols[0].toUpperCase();
            const qty = Math.max(1, parseInt(cols[1], 10) || 1);
            const recipient = cols[2];
            const found = catBySku[sku];
            const unitPrice = found ? found.price : 10.00;
            parsed.push({
                sku,
                name: found ? found.name : `Custom SKU (${sku})`,
                recipient,
                qty,
                usd: qty * unitPrice,
                valid: Boolean(found),
            });
        });
        if (!parsed.length) {
            window.nvToast?.('No valid CSV rows found. Expected: sku, quantity, recipient', 'warn');
            return;
        }
        csvRows = parsed;
        drawCsv();
        window.nvToast?.(`Loaded ${parsed.length} rows from CSV.`, 'good');
    }

    document.getElementById('nv-mblk-tpl').addEventListener('click', () => {
        const csv = 'sku,quantity,recipient,reference\nGC-AMZ-050,5,ops@retail-a.example,REF-101\nDT-MTN-5GB,20,+2348035510912,REF-102';
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        a.download = 'nesvra-bulk-order-template.csv';
        a.click();
        window.nvToast?.('Downloaded CSV template.', 'good');
    });
    document.getElementById('nv-mblk-sample').addEventListener('click', () => {
        csvRows = [
            { sku: 'GC-AMZ-050', name: 'Amazon US Gift Card $50',     recipient: 'ops@retail-a.example', qty: 10, usd: 475.00, valid: true },
            { sku: 'GM-STM-025', name: 'Steam PC Wallet $25',         recipient: 'games@arena.ng',       qty: 20, usd: 477.60, valid: true },
            { sku: 'ES-EUR-10G', name: 'Europe Travel eSIM · 10GB',   recipient: 'fly@atlas.example',    qty: 8,  usd: 168.96, valid: true },
            { sku: 'DT-MTN-5GB', name: 'MTN Nigeria 5GB Data Bundle', recipient: '+2348035510912',       qty: 25, usd: 206.00, valid: true },
        ];
        drawCsv();
        window.nvToast?.('Loaded 4 sample rows into Batch Queue.', 'good');
    });
    const fileInput = document.getElementById('nv-mblk-file');
    fileInput.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => parseCsvText(reader.result);
        reader.readAsText(file);
        fileInput.value = '';
    });
    const dropEl = document.getElementById('nv-mblk-drop');
    dropEl.addEventListener('dragover', (e) => { e.preventDefault(); dropEl.classList.add('is-drag'); });
    dropEl.addEventListener('dragleave', () => dropEl.classList.remove('is-drag'));
    dropEl.addEventListener('drop', (e) => {
        e.preventDefault();
        dropEl.classList.remove('is-drag');
        const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => parseCsvText(reader.result);
        reader.readAsText(file);
    });
    document.getElementById('nv-mblk-clear').addEventListener('click', () => { csvRows = []; drawCsv(); });
    csvEls.submit.addEventListener('click', () => {
        if (!submitBatch(csvRows, 'CSV upload', document.getElementById('nv-mblk-csv-title'), csvEls.wallet, 'bulk.submit_csv')) return;
        csvRows = [];
        drawCsv();
        drawMan();
    });

    // Manual builder state
    let manRows = [];
    const manEls = {
        wrap: document.getElementById('nv-mblk-mqueue'),
        body: document.getElementById('nv-mblk-mbody'),
        count: document.getElementById('nv-mblk-mcount'),
        pill: document.getElementById('nv-mblk-mpill'),
        rows: document.getElementById('nv-mblk-mrows'),
        units: document.getElementById('nv-mblk-munits'),
        sumUsd: document.getElementById('nv-mblk-msum-usd'),
        sumFx: document.getElementById('nv-mblk-msum-fx'),
        wallet: document.getElementById('nv-mblk-mwal'),
        warn: document.getElementById('nv-mblk-man-warn'),
        submit: document.getElementById('nv-mblk-msubmit'),
        showStatus: false,
    };
    const drawMan = () => renderQueue(manRows, manEls, (idx) => { manRows.splice(idx, 1); drawMan(); });
    manEls.wallet.addEventListener('change', drawMan);
    drawCsv();
    drawMan();

    const countrySel = document.getElementById('nv-mblk-country');
    const skuSel = document.getElementById('nv-mblk-sku');
    const recInput = document.getElementById('nv-mblk-mrec');
    const globalManualCatalogue = catalogue.filter((c) => c.category !== 'Airtime' && c.category !== 'Mobile data');

    function rebuildManualSkus(cc) {
        if (!skuSel) return;
        const country = telecomByCountry[cc];
        const parts = [];
        if (country && Array.isArray(country.operators) && country.operators.length) {
            const opts = [];
            country.operators.forEach((op) => {
                if (op.airtime_sku) {
                    const price = fmtLocal(Number(op.airtime_usd || 5));
                    opts.push(`<option value="${esc(op.airtime_sku)}">${esc(op.airtime_sku)} · ${esc(op.name)} Airtime (${esc(price)})</option>`);
                }
                (op.data_plans || []).forEach((pl) => {
                    const price = fmtLocal(Number(pl.price || 0));
                    opts.push(`<option value="${esc(pl.sku)}">${esc(pl.sku)} · ${esc(pl.name)} (${esc(price)})</option>`);
                });
            });
            parts.push(`<optgroup label="${esc(country.name)} · Airtime & Data">${opts.join('')}</optgroup>`);
        }
        const gOpts = globalManualCatalogue.map((c) => `<option value="${esc(c.sku)}">${esc(c.sku)} · ${esc(c.name)} (${esc(fmtLocal(Number(c.price || 0)))})</option>`);
        parts.push(`<optgroup label="Global · Gift cards, Gaming & eSIM">${gOpts.join('')}</optgroup>`);
        skuSel.innerHTML = parts.join('');
        if (recInput && country) {
            const ex = [country.dial, country.example].filter(Boolean).join(' ').trim();
            recInput.placeholder = ex ? `${ex} or email` : 'recipient@company.example';
        }
    }
    if (countrySel) {
        rebuildManualSkus(countrySel.value);
        countrySel.addEventListener('change', () => rebuildManualSkus(countrySel.value));
    }

    document.getElementById('nv-mblk-mform').addEventListener('submit', (e) => {
        e.preventDefault();
        const sku = document.getElementById('nv-mblk-sku').value;
        const found = catBySku[sku.toUpperCase()];
        const qty = Math.max(1, parseInt(document.getElementById('nv-mblk-mqty').value, 10) || 1);
        const rec = document.getElementById('nv-mblk-mrec').value.trim();
        if (!rec) return;
        manRows.push({
            sku,
            name: found ? found.name : sku,
            recipient: rec,
            qty,
            usd: qty * (found ? found.price : 0),
            valid: true,
        });
        document.getElementById('nv-mblk-mrec').value = '';
        drawMan();
        window.nvToast?.(`Added ${qty}x ${found ? found.brand : sku} to queue.`, 'good');
    });
    document.getElementById('nv-mblk-mclear').addEventListener('click', () => { manRows = []; drawMan(); });
    manEls.submit.addEventListener('click', () => {
        if (!submitBatch(manRows, 'Manual builder', document.getElementById('nv-mblk-man-title'), manEls.wallet, 'bulk.submit_manual')) return;
        manRows = [];
        drawMan();
        drawCsv();
    });

    // Batch Items Breakdown Modal (inspect delivered vs failed rows, download failed CSV, retry)
    const dModal = document.getElementById('nv-mblk-detail-modal');
    const dBody = document.getElementById('nv-mblk-dbody');
    const dSum = document.getElementById('nv-mblk-dsummary');
    const dFoot = document.getElementById('nv-mblk-dfoot');
    const dQ = document.getElementById('nv-mblk-dq');
    let curBatchId = '';
    let curDF = 'all';

    function syncParentBatchRow(id) {
        const items = batchItemsStore[id] || [];
        const tr = histBody.querySelector(`tr[data-batch-id="${CSS.escape(id)}"]`);
        if (!tr) return;
        const okCount = items.filter((i) => i.status === 'Delivered').reduce((s, i) => s + (i.qty || 1), 0);
        const totCount = items.reduce((s, i) => s + (i.qty || 1), 0);
        const delivCell = tr.querySelector('.nv-mblk-hdeliv');
        const pill = tr.querySelector('.nv-mblk-hpill');
        const anyFail = items.some((i) => i.status === 'Failed');
        const anyOk = items.some((i) => i.status === 'Delivered');
        const st = !anyFail ? 'Completed' : (anyOk ? 'Partial' : 'Failed');
        if (delivCell) delivCell.textContent = `${okCount} / ${totCount}`;
        if (pill) {
            pill.textContent = st;
            pill.className = 'nv-pill nv-mblk-hpill ' + (st === 'Completed' ? 'is-good' : (st === 'Partial' ? 'is-warn' : 'is-bad'));
        }
        tr.dataset.status = st.toLowerCase();
        filterHistory();
    }

    function renderBreakdown() {
        const items = batchItemsStore[curBatchId] || [];
        const q = (dQ.value || '').trim().toLowerCase();
        const delivCnt = items.filter((i) => i.status === 'Delivered').length;
        const failCnt = items.filter((i) => i.status === 'Failed').length;
        const tr = histBody.querySelector(`tr[data-batch-id="${CSS.escape(curBatchId)}"]`);
        const totLabel = (tr && tr.dataset.total) || '';

        dSum.innerHTML = `
            <span class="nv-pill is-good">${delivCnt} delivered row${delivCnt === 1 ? '' : 's'}</span>
            ${failCnt > 0 ? `<span class="nv-pill is-bad">${failCnt} failed row${failCnt === 1 ? '' : 's'}</span>` : ''}
            ${totLabel ? `<span class="nv-pill is-info">Total: ${esc(totLabel)}</span>` : ''}`;
        dFoot.hidden = failCnt === 0;

        const filtered = items.map((item, idx) => ({ item, idx })).filter(({ item }) => {
            const stOk = curDF === 'all' || item.status.toLowerCase() === curDF;
            const qOk = !q || `${item.sku} ${item.name} ${item.recipient} ${item.reason}`.toLowerCase().includes(q);
            return stOk && qOk;
        });

        if (!filtered.length) {
            dBody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--nv-muted)">No items match this filter.</td></tr>';
            return;
        }
        dBody.innerHTML = filtered.map(({ item, idx }) => {
            const isFail = item.status === 'Failed';
            return `<tr>
                <td data-label="Product">
                    <div class="nv-ord-item">
                        ${brandBadge(item.sku)}
                        <div class="nv-ord-item__meta">
                            <strong>${esc(item.name)}</strong>
                            <small>${esc(item.sku)}</small>
                        </div>
                    </div>
                </td>
                <td data-label="Recipient"><span class="nv-muted">${esc(item.recipient)}</span></td>
                <td data-label="Qty" class="is-num">${item.qty}</td>
                <td data-label="Subtotal" class="is-num"><strong>${esc(fmtLocal(Number(item.usd || 0)))}</strong></td>
                <td data-label="Status" style="white-space:normal;min-width:190px;max-width:250px">
                    <span class="nv-pill ${isFail ? 'is-bad' : 'is-good'}">${esc(item.status)}</span>
                    ${isFail && item.reason ? `<div class="nv-muted" style="font-size:11.5px;margin-top:4px;color:#B91C1C;white-space:normal;line-height:1.35;overflow-wrap:anywhere">${esc(item.reason)}</div>` : ''}
                </td>
                <td data-label="Action" class="is-num">
                    ${isFail ? `<button type="button" class="nv-pbtn nv-pbtn--add" data-mblk-retry="${idx}" style="height:28px;padding:0 11px;font-size:11.5px">Retry</button>` : '<span class="nv-muted" style="font-size:12px">Done</span>'}
                </td>
            </tr>`;
        }).join('');

        dBody.querySelectorAll('[data-mblk-retry]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const i = parseInt(btn.dataset.mblkRetry, 10);
                if (!batchItemsStore[curBatchId] || !batchItemsStore[curBatchId][i]) return;
                const rowItem = batchItemsStore[curBatchId][i];
                rowItem.status = 'Delivered';
                rowItem.reason = '';
                window.nvMerchantApi?.dispatch('bulk.retry_item', {
                    batch_id: curBatchId,
                    index: i,
                    sku: rowItem.sku,
                    recipient: rowItem.recipient,
                    qty: rowItem.qty,
                    usd: Number(rowItem.usd || 0),
                });
                syncParentBatchRow(curBatchId);
                renderBreakdown();
                window.nvToast?.('Row retried and delivered.', 'good');
            });
        });
    }

    histBody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-mblk-view]');
        if (!btn) return;
        curBatchId = btn.dataset.mblkView;
        const tr = btn.closest('tr');
        document.getElementById('nv-mblk-dmeta').textContent = `${curBatchId} · ${(tr && tr.dataset.channel) || ''} · ${(tr && tr.dataset.date) || ''}`;
        document.getElementById('nv-mblk-dtitle').textContent = (tr && tr.dataset.title) || 'Batch items';
        curDF = 'all';
        dQ.value = '';
        dModal.querySelectorAll('[data-mblk-df]').forEach((x) => {
            const on = x.dataset.mblkDf === 'all';
            x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        renderBreakdown();
        dModal.hidden = false;
    });

    dModal.querySelectorAll('[data-mblk-dclose]').forEach((el) => el.addEventListener('click', () => { dModal.hidden = true; }));
    dModal.querySelectorAll('[data-mblk-df]').forEach((p) => p.addEventListener('click', () => {
        dModal.querySelectorAll('[data-mblk-df]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
        p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
        curDF = p.dataset.mblkDf;
        renderBreakdown();
    }));
    dQ.addEventListener('input', renderBreakdown);

    document.getElementById('nv-mblk-dlfail').addEventListener('click', () => {
        const failed = (batchItemsStore[curBatchId] || []).filter((i) => i.status === 'Failed');
        if (!failed.length) return;
        const lines = ['sku,quantity,recipient,failure_reason'];
        failed.forEach((f) => lines.push(`${f.sku},${f.qty},"${f.recipient}","${f.reason}"`));
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' }));
        a.download = `${curBatchId.toLowerCase()}-failed-rows.csv`;
        a.click();
        window.nvToast?.(`Downloaded ${failed.length} failed row(s).`, 'good');
    });

    document.getElementById('nv-mblk-retryall').addEventListener('click', () => {
        const items = batchItemsStore[curBatchId] || [];
        const retriedItems = [];
        items.forEach((i) => {
            if (i.status === 'Failed') {
                i.status = 'Delivered';
                i.reason = '';
                retriedItems.push({ sku: i.sku, recipient: i.recipient, qty: i.qty, usd: Number(i.usd || 0) });
            }
        });
        if (!retriedItems.length) return;
        window.nvMerchantApi?.dispatch('bulk.retry_failed', {
            batch_id: curBatchId,
            retried_count: retriedItems.length,
            items: retriedItems,
        });
        syncParentBatchRow(curBatchId);
        renderBreakdown();
        window.nvToast?.(`Retried ${retriedItems.length} failed row(s). Batch updated.`, 'good');
    });
})();
</script>
