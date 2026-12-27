<?php

declare(strict_types=1);
/**
 * Agent Bulk & Scheduled Sales (app/agent/pages/bulk.php)
 * Consolidates bulk, batches, and scheduled routes into 4 tabs:
 * - Tab 1: Upload CSV (real CSV parsing + sample CSV download + wallet guard + Aurora summary)
 * - Tab 2: Manual batch (dynamic add/remove rows + wallet guard + Aurora summary + live History prepend)
 * - Tab 3: Batch history (Breakdown modal #nv-ablk-detail-modal with failed CSV export & per-item/all retry)
 * - Tab 4: Scheduled sales (Pause/Resume toggle + New schedule modal #nv-ablk-sched-modal)
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$defaultTab = 'csv';
if ($requestedSlug === 'batches') $defaultTab = 'history';
elseif ($requestedSlug === 'scheduled') $defaultTab = 'scheduled';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['csv', 'manual', 'history', 'scheduled'], true) ? $rawTab : $defaultTab;

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

$walletOptions = array_values(array_filter($nvAgentWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
$defaultWalletCode = strtoupper((string) ($nvAgentDefaultWallet ?? 'NGN'));
$walletState = array_map(static fn(array $w): array => [
    'code'     => strtoupper((string) ($w['code'] ?? 'USD')),
    'name'     => (string) ($w['name'] ?? ($w['code'] ?? 'USD')),
    'symbol'   => (string) ($w['symbol'] ?? ''),
    'decimals' => (int) ($w['decimals'] ?? 2),
    'rate'     => (float) ($w['rate'] ?? 1.0),
    'amount'   => (float) ($w['amount'] ?? 0.0),
    'pending'  => (float) ($w['pending'] ?? 0.0),
    'reserved' => (float) ($w['reserved'] ?? 0.0),
], $walletOptions);
$hasDefaultWallet = false;
foreach ($walletState as $__ws) {
    if ($__ws['code'] === $defaultWalletCode) {
        $hasDefaultWallet = true;
        break;
    }
}
if (!$hasDefaultWallet && !empty($walletState)) {
    $defaultWalletCode = $walletState[0]['code'];
}

$commRules = isset($nvAgentCommissionRules) && is_array($nvAgentCommissionRules) ? $nvAgentCommissionRules : [];
$catLookup = [];
foreach (($nvAgentCatalogue ?? []) as $cItem) {
    $catLookup[] = [
        'sku'        => (string) ($cItem['sku'] ?? ''),
        'name'       => (string) ($cItem['name'] ?? ''),
        'brand'      => (string) ($cItem['brand'] ?? ''),
        'division'   => (string) ($cItem['division'] ?? ''),
        'category'   => (string) ($cItem['category'] ?? ''),
        'margin_pct' => (float) ($cItem['margin_pct'] ?? 5.0),
    ];
}
$billCatComm = isset($nvAgentBillCatComm) && is_array($nvAgentBillCatComm) ? $nvAgentBillCatComm : [
    'electricity' => 2.5,
    'cable-tv'    => 3.0,
    'internet'    => 3.5,
    'water'       => 2.5,
];

$telecomCountries = nv_platform_telecom(null, '../');
$defaultCountry = (isset($nvAgentDefaultCountry) && isset($telecomCountries[$nvAgentDefaultCountry]))
    ? $nvAgentDefaultCountry
    : (isset($telecomCountries['NG']) ? 'NG' : (string) array_key_first($telecomCountries));
$ablkTelecom = [];
foreach ($telecomCountries as $cc => $meta) {
    $opsOut = [];
    foreach (($meta['operators'] ?? []) as $op) {
        $airtimePresets = (array) ($op['airtime']['presets_usd'] ?? [10]);
        $airtimeDefaultUsd = (float) ($airtimePresets[2] ?? $airtimePresets[0] ?? 10.0);
        $opComm = (float) ($op['airtime']['commission_pct'] ?? 5.0);
        $plansOut = [];
        foreach (($op['data_plans'] ?? []) as $pl) {
            $plansOut[] = [
                'sku'       => (string) ($pl['sku'] ?? ''),
                'label'     => (string) ($pl['label'] ?? ''),
                'validity'  => (string) ($pl['validity'] ?? ''),
                'price_usd' => (float) ($pl['price_usd'] ?? 0),
                'comm_pct'  => max($opComm, 5.5),
            ];
        }
        $opsOut[] = [
            'id'          => (string) ($op['id'] ?? ''),
            'name'        => (string) ($op['name'] ?? ''),
            'logo'        => (string) ($op['logo'] ?? ''),
            'bg'          => (string) ($op['bg'] ?? '#061B52'),
            'mono'        => (string) ($op['mono'] ?? ''),
            'airtime_usd' => $airtimeDefaultUsd,
            'comm_pct'    => $opComm,
            'data_plans'  => $plansOut,
        ];
    }
    $ablkTelecom[$cc] = [
        'code'      => (string) ($meta['code'] ?? $cc),
        'name'      => (string) ($meta['name'] ?? $cc),
        'dial'      => (string) ($meta['dial'] ?? ''),
        'example'   => (string) ($meta['example'] ?? ''),
        'operators' => $opsOut,
    ];
}
$ablkGiftCards = [];
foreach (nv_platform_gift_cards('../') as $gc) {
    $div = (string) ($gc['division'] ?? 'gift-cards');
    $fallbackComm = $div === 'digital-products' ? 8.0 : ($div === 'gaming' ? 5.5 : 4.0);
    $ablkGiftCards[] = [
        'sku'        => (string) ($gc['sku'] ?? ''),
        'name'       => (string) ($gc['name'] ?? ''),
        'brand'      => (string) ($gc['brand'] ?? ''),
        'division'   => $div,
        'price_from' => (float) ($gc['price_from'] ?? 10.0),
        'comm_pct'   => (float) ($gc['margin_pct'] ?? $fallbackComm),
        'logo'       => (string) ($gc['logo'] ?? ''),
        'bg'         => (string) ($gc['bg'] ?? '#061B52'),
        'mono'       => (string) ($gc['mono'] ?? ''),
    ];
}
$stCls = static fn(string $s): string => match ($s) {
    'Completed', 'Active' => 'is-good',
    'Partial', 'Paused'   => 'is-warn',
    default               => 'is-bad',
};
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<style>
.nv-ablk-drop {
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
.nv-ablk-drop:hover,
.nv-ablk-drop.is-drag { border-color: var(--nv-accent); background: rgba(255,138,0,0.05); }
.nv-ablk-drop__ico {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    margin-bottom: 4px;
    background: rgba(255, 138, 0, 0.12);
    color: var(--nv-accent);
}
.nv-ablk-row { display: grid; grid-template-columns: minmax(190px, 1.15fr) minmax(0, 1fr) 105px auto; gap: 8px; align-items: center; }
@media (max-width: 640px) { .nv-ablk-row { grid-template-columns: minmax(0,1fr) 90px auto; } .nv-ablk-row select { grid-column: span 3; } }
.nv-ablk-balwarn {
    margin-bottom: 12px;
    padding: 9px 11px;
    border-radius: 10px;
    background: rgba(220,38,38,0.14);
    border: 1px solid rgba(220,38,38,0.4);
    color: #FCA5A5;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
}
.nv-ablk-balwarn[hidden] { display: none !important; }
</style>

<div class="nv-ov" id="nv-ablk-page">
    <nav class="nv-tabs" role="tablist" aria-label="Bulk and scheduled sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'csv' ? ' is-active' : '' ?>" data-ablk-tab="csv" role="tab" aria-selected="<?= $activeTab === 'csv' ? 'true' : 'false' ?>">Upload CSV</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'manual' ? ' is-active' : '' ?>" data-ablk-tab="manual" role="tab" aria-selected="<?= $activeTab === 'manual' ? 'true' : 'false' ?>">Manual batch</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-ablk-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">Batch history <span class="nv-tabs__badge" id="nv-ablk-hcnt"><?= count($nvAgentBatches) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'scheduled' ? ' is-active' : '' ?>" data-ablk-tab="scheduled" role="tab" aria-selected="<?= $activeTab === 'scheduled' ? 'true' : 'false' ?>">Scheduled sales <span class="nv-tabs__badge" id="nv-ablk-scnt"><?= count($nvAgentScheduled) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Upload CSV -->
    <div data-ablk-panel="csv"<?= $activeTab === 'csv' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Upload batch CSV</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Columns: <code>recipient, product, amount_usd</code></p>
                    </div>
                    <button type="button" class="nv-btn-ghost" id="nv-ablk-sample" style="height:36px;padding:0 14px">Download sample CSV</button>
                </div>

                <label class="nv-ablk-drop" id="nv-ablk-drop" for="nv-ablk-file">
                    <input type="file" id="nv-ablk-file" accept=".csv,text/csv" hidden>
                    <span class="nv-ablk-drop__ico" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </span>
                    <strong style="display:block;font-size:15px;color:var(--nv-ink)">Drop your CSV file here or click to browse</strong>
                    <small class="nv-muted" style="display:block;margin-top:2px">Up to 2,500 rows per batch. Validated instantly in your browser.</small>
                </label>

                <div id="nv-ablk-queue" hidden style="margin-top:16px">
                    <h3 style="margin:0 0 8px;font-size:13.5px;font-weight:700">Parsed preview queue</h3>
                    <div class="nv-table-wrap">
                        <table class="nv-table nv-table--cards" id="nv-ablk-qtable">
                            <thead><tr><th>Recipient</th><th>Product</th><th class="is-num">Rate</th><th class="is-num">Amount</th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-ablk-csv-cnt">0 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Estimated total</small>
                    <b id="nv-ablk-csv-tot"><?= nv_fmt_local(0) ?></b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span id="nv-ablk-csv-clbl">Est. commission (0.0%)</span><b id="nv-ablk-csv-comm" style="color:#0A8F5E">+<?= nv_fmt_local(0) ?></b></div>
                    <div><span>Net float debit</span><b id="nv-ablk-csv-debit"><?= nv_fmt_local(0) ?></b></div>
                    <div><span>Wallet debit</span><b id="nv-ablk-csv-natdebit"><?= nv_fmt_local(0) ?></b></div>
                    <div><span>Wallet balance</span><b id="nv-ablk-csv-natbal"></b></div>
                </div>
                <div style="margin-bottom:12px">
                    <label class="nv-field__label" for="nv-abulk-csv-wallet" style="font-size:11.5px">Pay-from float wallet</label>
                    <select id="nv-abulk-csv-wallet" class="nv-input" style="height:38px">
                        <?php foreach ($walletState as $w): ?>
                            <option value="<?= $esc($w['code']) ?>"<?= $w['code'] === $defaultWalletCode ? ' selected' : '' ?>>
                                <?= $esc($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="nv-abulk-csv-balwarn" class="nv-ablk-balwarn" hidden></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ablk-csv-submit" style="width:100%;height:42px;justify-content:center">Submit CSV batch</button>
            </section>
        </div>
    </div>

    <!-- Tab 2: Manual Batch -->
    <div data-ablk-panel="manual"<?= $activeTab === 'manual' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Build batch manually</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Add walk-in or corporate recipients one row at a time.</p>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <label class="nv-muted" for="nv-ablk-country" style="font-size:12px;font-weight:600;white-space:nowrap">Country</label>
                        <select id="nv-ablk-country" class="nv-input" aria-label="Select telecom country" style="height:36px;width:auto;min-width:168px;padding:0 12px;font-size:13px">
                            <?php foreach ($telecomCountries as $cc => $meta): ?>
                                <option value="<?= $esc((string) $cc) ?>"<?= $cc === $defaultCountry ? ' selected' : '' ?>>
                                    <?= $esc(($meta['name'] ?? $cc) . ' (' . $cc . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" class="nv-btn-ghost" id="nv-ablk-addrow" style="height:36px;padding:0 14px">+ Add row</button>
                    </div>
                </div>

                <div id="nv-ablk-rows" style="display:flex;flex-direction:column;gap:10px"></div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">BATCH SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-ablk-man-cnt">2 rows</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Total batch value</small>
                    <b id="nv-ablk-man-tot"><?= nv_fmt_local(25) ?></b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span id="nv-ablk-man-clbl">Est. commission (0.0%)</span><b id="nv-ablk-man-comm" style="color:#0A8F5E">+<?= nv_fmt_local(0) ?></b></div>
                    <div><span>Net float debit</span><b id="nv-ablk-man-debit"><?= nv_fmt_local(25) ?></b></div>
                    <div><span>Wallet debit</span><b id="nv-ablk-man-natdebit"><?= nv_fmt_local(25) ?></b></div>
                    <div><span>Wallet balance</span><b id="nv-ablk-man-natbal"></b></div>
                    <div><span>Branch</span><b><?= $esc((string) $nvAgentProfile['branch_primary']) ?></b></div>
                </div>
                <div style="margin-bottom:12px">
                    <label class="nv-field__label" for="nv-abulk-man-wallet" style="font-size:11.5px">Pay-from float wallet</label>
                    <select id="nv-abulk-man-wallet" class="nv-input" style="height:38px">
                        <?php foreach ($walletState as $w): ?>
                            <option value="<?= $esc($w['code']) ?>"<?= $w['code'] === $defaultWalletCode ? ' selected' : '' ?>>
                                <?= $esc($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="nv-abulk-man-balwarn" class="nv-ablk-balwarn" hidden></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ablk-man-submit" style="width:100%;height:42px;justify-content:center">Submit manual batch</button>
            </section>
        </div>
    </div>

    <!-- Tab 3: Batch History -->
    <div data-ablk-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Batch history</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Inspect per-recipient delivery outcomes, failure reasons, and retry failed items.</p>
                </div>
                <select id="nv-ablk-stf" class="nv-mkt-sort" style="height:38px">
                    <option value="all">All statuses</option>
                    <option value="Completed">Completed</option>
                    <option value="Partial">Partial</option>
                </select>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-ablk-htable">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Type</th>
                            <th>Success / Failed</th>
                            <th class="is-num">Value</th>
                            <th class="is-num">Commission</th>
                            <th>Status</th>
                            <th class="is-num">Breakdown</th>
                        </tr>
                    </thead>
                    <tbody id="nv-ablk-hbody"></tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 4: Scheduled Sales -->
    <div data-ablk-panel="scheduled"<?= $activeTab === 'scheduled' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Scheduled sales</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Automated recurring airtime, data, and bill payments for repeat customers.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ablk-snew" style="height:38px;padding:0 16px">+ New schedule</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-ablk-stable">
                    <thead>
                        <tr>
                            <th>Customer &amp; recipient</th>
                            <th>Product</th>
                            <th>Frequency</th>
                            <th>Next run</th>
                            <th class="is-num">Value</th>
                            <th>Status</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-ablk-sbody">
                        <?php foreach ($nvAgentScheduled as $sc): ?>
                            <tr data-srow data-sid="<?= $esc((string) $sc['id']) ?>">
                                <td data-label="Customer">
                                    <strong><?= $esc((string) $sc['customer']) ?></strong>
                                    <div class="nv-muted" style="font-size:11.5px"><?= $esc($sc['recipient'] . ' · ' . $sc['id']) ?></div>
                                </td>
                                <td data-label="Product"><?= $esc((string) $sc['product']) ?></td>
                                <td data-label="Frequency"><span class="nv-muted"><?= $esc((string) $sc['frequency']) ?></span></td>
                                <td data-label="Next run"><?= $esc((string) $sc['next']) ?></td>
                                <td data-label="Value" class="is-num"><strong><?= nv_fmt_local((float) $sc['usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $stCls((string) $sc['status']) ?>" data-spil><?= $esc((string) $sc['status']) ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <button type="button" class="nv-btn-ghost" data-stog style="height:32px;padding:0 12px;font-size:12px"><?= $sc['status'] === 'Active' ? 'Pause' : 'Resume' ?></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Batch Breakdown Modal (#nv-ablk-detail-modal) -->
<div class="nv-modal" id="nv-ablk-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-ablk-dclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ablk-dtitle" style="max-width:880px;width:96%">
        <button type="button" class="nv-modal__close" aria-label="Close breakdown modal" data-ablk-dclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat" id="nv-ablk-did">BAT-6104</span>
        <h3 class="nv-modal__title" id="nv-ablk-dtitle" style="margin:4px 0 8px">Batch breakdown</h3>
        <input type="search" id="nv-ablk-dsearch" class="nv-input" placeholder="Filter recipient or product..." style="max-width:280px;margin-bottom:12px">
        <div class="nv-table-wrap" style="overflow-x:auto">
            <table class="nv-table nv-table--cards" id="nv-ablk-dtable">
                <thead>
                    <tr>
                        <th>Recipient</th>
                        <th>Product</th>
                        <th class="is-num">Value</th>
                        <th>Status &amp; Reason</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ablk-dbody"></tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;flex-wrap:wrap">
            <button type="button" class="nv-btn-ghost" id="nv-ablk-dlfail" style="height:38px;padding:0 14px">Download failed CSV</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ablk-retry" style="height:38px;padding:0 16px">Retry all failed</button>
        </div>
    </div>
</div>

<!-- New Schedule Modal (#nv-ablk-sched-modal) -->
<div class="nv-modal" id="nv-ablk-sched-modal" hidden>
    <div class="nv-modal__backdrop" data-ablk-sclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ablk-smtitle" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close schedule modal" data-ablk-sclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <h3 class="nv-modal__title" id="nv-ablk-smtitle" style="margin:0 0 12px">New scheduled sale</h3>
        <form id="nv-ablk-sform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-ablk-scust">Customer name</label><input type="text" id="nv-ablk-scust" class="nv-input" required placeholder="e.g. Chinedu Okafor"></div>
            <div><label class="nv-field__label" for="nv-ablk-srecip">Recipient phone / meter</label><input type="text" id="nv-ablk-srecip" class="nv-input" required placeholder="+234 803 118 4402"></div>
            <div class="nv-fgrid-2">
                <div><label class="nv-field__label" for="nv-ablk-sprod">Product</label><input type="text" id="nv-ablk-sprod" class="nv-input" required value="MTN Airtime"></div>
                <div><label class="nv-field__label" for="nv-ablk-samt">Amount (USD base)</label><input type="number" id="nv-ablk-samt" class="nv-input" min="1" step="0.5" value="10" required></div>
            </div>
            <div>
                <label class="nv-field__label" for="nv-ablk-sfreq">Frequency</label>
                <select id="nv-ablk-sfreq" class="nv-input"><option>Weekly</option><option>Every 2 weeks</option><option>Monthly</option></select>
            </div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center;margin-top:4px">Create schedule</button>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate, $jsonFlags) ?>;
    const curSym  = <?= json_encode($curSym, $jsonFlags) ?>;
    const curDec  = <?= json_encode($curDec, $jsonFlags) ?>;
    const wallets = <?= json_encode($walletState, $jsonFlags) ?>;
    const defaultWalletCode = <?= json_encode($defaultWalletCode, $jsonFlags) ?>;
    const branchPrimary = <?= json_encode((string) ($nvAgentProfile['branch_primary'] ?? 'Ikeja Main'), $jsonFlags) ?>;
    const commRules = <?= json_encode($commRules, $jsonFlags) ?>;
    const catalogueLookup = <?= json_encode($catLookup, $jsonFlags) ?>;
    const billCatComm = <?= json_encode($billCatComm, $jsonFlags) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtWallet = (amt, w) => {
        if (!w) return fmtLocal(amt);
        const dec = Number.isInteger(w.decimals) ? w.decimals : 2;
        return String(w.symbol || '') + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));

    // Derive commission rate from $nvAgentCommissionRules and $nvAgentCatalogue
    function ruleRate(keyword, fallback) {
        const kw = keyword.toLowerCase();
        const found = commRules.find((r) => String(r.service || '').toLowerCase().includes(kw));
        return found ? Number(found.rate) : fallback;
    }
    function getCommissionPct(productName, kind = '', explicitPct = null) {
        if (explicitPct !== null && Number.isFinite(Number(explicitPct)) && Number(explicitPct) > 0) {
            return Number(explicitPct);
        }
        const raw = String(productName || '').trim().toLowerCase();
        if (raw) {
            const exact = catalogueLookup.find((c) => raw === String(c.name || '').toLowerCase() || raw === String(c.sku || '').toLowerCase());
            if (exact) return Number(exact.margin_pct);
            const partial = catalogueLookup.find((c) => {
                const n = String(c.name || '').toLowerCase();
                return n && (raw.includes(n) || n.includes(raw));
            });
            if (partial) return Number(partial.margin_pct);
        }
        if (kind === 'data' || /\b(data|gb|mb|bundle|sme)\b/.test(raw)) return ruleRate('data', 5.5);
        if (kind === 'airtime' || /\bairtime|recharge|top-?up\b/.test(raw)) return ruleRate('airtime', 5.0);
        if (kind === 'esim' || /\besim|airalo|roaming\b/.test(raw)) return ruleRate('esim', 6.0);
        if (kind === 'bills' || /\b(bill|ikedc|ekedc|dstv|gotv|startimes|power|meter|electric|cable|water|internet|fiber)\b/.test(raw)) {
            if (/\b(dstv|gotv|startimes|cable|tv)\b/.test(raw)) return Number(billCatComm['cable-tv'] || 3.0);
            if (/\b(internet|fiber|broadband|spectranet)\b/.test(raw)) return Number(billCatComm['internet'] || 3.5);
            if (/\bwater\b/.test(raw)) return Number(billCatComm['water'] || 2.5);
            return Number(billCatComm['electricity'] || ruleRate('bill', 2.5));
        }
        if (/\b(steam|playstation|psn|xbox|roblox|riot|valorant|gaming|pubg|free fire|razer)\b/.test(raw)) return ruleRate('gaming', 5.5);
        if (/\b(vpn|nord|software|licence|license|adobe|microsoft|office|antivirus|canva)\b/.test(raw)) return ruleRate('software', 8.0);
        if (kind === 'digital' || /\b(gift|amazon|apple|netflix|spotify|uber|google play|walmart|itunes)\b/.test(raw)) return ruleRate('gift', 4.0);
        return ruleRate('airtime', 5.0);
    }

    // Shared wallet state controls across Tab 1 (CSV) and Tab 2 (Manual)
    const csvWalletSel = document.getElementById('nv-abulk-csv-wallet');
    const manWalletSel = document.getElementById('nv-abulk-man-wallet');
    const csvWarnEl = document.getElementById('nv-abulk-csv-balwarn');
    const manWarnEl = document.getElementById('nv-abulk-man-balwarn');
    const csvSubmitBtn = document.getElementById('nv-ablk-csv-submit');
    const manSubmitBtn = document.getElementById('nv-ablk-man-submit');

    let csvTotals = { rows: 0, usd: 0, comm: 0, debit: 0 };
    let manTotals = { rows: 0, usd: 0, comm: 0, debit: 0 };

    function getWallet(selEl) {
        const code = (selEl && selEl.value) ? selEl.value : defaultWalletCode;
        return wallets.find((w) => w.code === code) || wallets[0] || null;
    }
    function syncAllWalletSelects() {
        [csvWalletSel, manWalletSel].forEach((sel) => {
            if (!sel) return;
            Array.from(sel.options).forEach((opt) => {
                const w = wallets.find((x) => x.code === opt.value);
                if (w) opt.textContent = `${w.code} (${fmtWallet(w.amount, w)})`;
            });
        });
    }
    function checkTabGuard(kind) {
        const isCsv = kind === 'csv';
        const sel = isCsv ? csvWalletSel : manWalletSel;
        const warnEl = isCsv ? csvWarnEl : manWarnEl;
        const btn = isCsv ? csvSubmitBtn : manSubmitBtn;
        const natDebEl = document.getElementById(isCsv ? 'nv-ablk-csv-natdebit' : 'nv-ablk-man-natdebit');
        const natBalEl = document.getElementById(isCsv ? 'nv-ablk-csv-natbal' : 'nv-ablk-man-natbal');
        const totals = isCsv ? csvTotals : manTotals;

        const w = getWallet(sel);
        const rate = (w && w.rate > 0) ? w.rate : 1;
        const nativeDebit = totals.debit * rate;
        const avail = w ? Number(w.amount || 0) : 0;

        if (natDebEl) natDebEl.textContent = fmtWallet(nativeDebit, w);
        if (natBalEl) natBalEl.textContent = fmtWallet(avail, w);

        const insufficient = !w || (nativeDebit > avail + 1e-6);
        if (warnEl) {
            if (insufficient) {
                const shortAmt = Math.max(0, nativeDebit - avail);
                warnEl.textContent = w
                    ? `Insufficient ${w.code} float balance. Need ${fmtWallet(nativeDebit, w)}, available ${fmtWallet(avail, w)} (short by ${fmtWallet(shortAmt, w)}).`
                    : 'No funded float wallet available.';
                warnEl.hidden = false;
            } else {
                warnEl.hidden = true;
                warnEl.textContent = '';
            }
        }
        if (btn) btn.disabled = insufficient;
        return !insufficient;
    }

    if (csvWalletSel) csvWalletSel.addEventListener('change', () => checkTabGuard('csv'));
    if (manWalletSel) manWalletSel.addEventListener('change', () => checkTabGuard('man'));

    let batches = <?= json_encode($nvAgentBatches, $jsonFlags) ?>;
    let activeBatchId = null;

    const tabs = Array.from(document.querySelectorAll('[data-ablk-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-ablk-panel]'));
    const line = document.querySelector('#nv-ablk-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initAct = document.querySelector('#nv-ablk-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.ablkTab === target;
            x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.ablkPanel !== target; });
        if (target === 'csv') checkTabGuard('csv');
        if (target === 'manual') checkTabGuard('man');
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.ablkTab)));

    // Render Batch History
    const hBody = document.getElementById('nv-ablk-hbody');
    const stFilter = document.getElementById('nv-ablk-stf');
    function renderHistory() {
        const f = stFilter.value;
        document.getElementById('nv-ablk-hcnt').textContent = String(batches.length);
        hBody.innerHTML = batches.filter((b) => f === 'all' || b.status === f).map((b) => `
            <tr>
                <td data-label="Batch"><strong>${esc(b.name)}</strong><div class="nv-muted" style="font-size:11.5px">${esc(b.id)} · ${esc(b.date)}</div></td>
                <td data-label="Type"><span class="nv-muted">${esc(b.type)}</span></td>
                <td data-label="Success / Failed"><strong style="color:#0A8F5E">${Number(b.ok)} ok</strong> · <strong style="color:${b.failed > 0 ? '#DC2626' : 'var(--nv-muted)'}">${Number(b.failed)} failed</strong></td>
                <td data-label="Value" class="is-num"><strong>${fmtLocal(b.usd)}</strong></td>
                <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+${fmtLocal(b.comm)}</strong></td>
                <td data-label="Status"><span class="nv-pill ${b.status === 'Completed' ? 'is-good' : 'is-warn'}">${esc(b.status)}</span></td>
                <td data-label="Breakdown" class="is-num"><button type="button" class="nv-btn-ghost" data-view-batch="${esc(b.id)}" style="height:32px;padding:0 12px;font-size:12px">View items</button></td>
            </tr>
        `).join('');
        hBody.querySelectorAll('[data-view-batch]').forEach((btn) => btn.addEventListener('click', () => openDetail(btn.dataset.viewBatch)));
    }
    stFilter.addEventListener('change', renderHistory);

    // Breakdown modal
    const dModal = document.getElementById('nv-ablk-detail-modal');
    const dBody = document.getElementById('nv-ablk-dbody');
    const dSearch = document.getElementById('nv-ablk-dsearch');
    function recountBatch(b) {
        b.ok = b.items.filter((it) => it.status === 'Completed').length;
        b.failed = b.items.filter((it) => it.status === 'Failed').length;
        b.status = b.failed === 0 ? 'Completed' : 'Partial';
    }
    function renderDetailRows() {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        const q = (dSearch.value || '').trim().toLowerCase();
        const rows = b.items.map((it, idx) => ({ it, idx })).filter(({ it }) => !q || `${it.recipient} ${it.product} ${it.reason}`.toLowerCase().includes(q));
        dBody.innerHTML = rows.map(({ it, idx }) => `
            <tr>
                <td data-label="Recipient"><strong>${esc(it.recipient)}</strong></td>
                <td data-label="Product">${esc(it.product)}</td>
                <td data-label="Value" class="is-num"><strong>${fmtLocal(it.usd)}</strong></td>
                <td data-label="Status & Reason" style="white-space:normal;overflow-wrap:anywhere;min-width:220px">
                    <span class="nv-pill ${it.status === 'Completed' ? 'is-good' : 'is-bad'}">${esc(it.status)}</span>
                    <div class="nv-muted" style="font-size:12px;margin-top:3px;white-space:normal;color:${it.status === 'Failed' ? '#DC2626' : 'var(--nv-muted)'}">${esc(it.reason)}</div>
                </td>
                <td data-label="Action" class="is-num">
                    ${it.status === 'Failed' ? `<button type="button" class="nv-btn-ghost" data-retry-idx="${idx}" style="height:30px;padding:0 10px;font-size:12px">Retry</button>` : '<span class="nv-muted" style="font-size:12px">Done</span>'}
                </td>
            </tr>
        `).join('');
        dBody.querySelectorAll('[data-retry-idx]').forEach((btn) => btn.addEventListener('click', async () => {
            const idx = parseInt(btn.dataset.retryIdx, 10);
            const it = b.items[idx];
            if (!it) return;
            try {
                if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                    await window.nvAgentApi.dispatch('bulk.retry_item', {
                        batch_id: b.id,
                        item_index: idx,
                        recipient: it.recipient,
                        product: it.product,
                        amount_usd: Number(it.usd || 0),
                    });
                }
                it.status = 'Completed';
                it.reason = 'Retried and delivered successfully';
                recountBatch(b);
                renderDetailRows();
                renderHistory();
                if (window.nvToast) window.nvToast(`Retried item for ${it.recipient} in ${b.id}.`);
            } catch (err) {
                if (window.nvToast) window.nvToast(err.message || 'Retry failed.', 'bad');
            }
        }));
        const hasFail = b.items.some((x) => x.status === 'Failed');
        document.getElementById('nv-ablk-retry').disabled = !hasFail;
        document.getElementById('nv-ablk-dlfail').disabled = !hasFail;
    }
    function openDetail(id) {
        activeBatchId = id;
        const b = batches.find((x) => x.id === id);
        if (!b) return;
        document.getElementById('nv-ablk-did').textContent = `${b.id} · ${b.branch}`;
        document.getElementById('nv-ablk-dtitle').textContent = b.name;
        dSearch.value = '';
        renderDetailRows();
        dModal.hidden = false;
    }
    dSearch.addEventListener('input', renderDetailRows);
    document.querySelectorAll('[data-ablk-dclose]').forEach((el) => el.addEventListener('click', () => { dModal.hidden = true; }));
    document.getElementById('nv-ablk-dlfail').addEventListener('click', () => {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        const failed = b.items.filter((x) => x.status === 'Failed');
        const csv = [['Recipient', 'Product', 'USD Base', 'Reason'], ...failed.map((f) => [f.recipient, f.product, f.usd, f.reason])].map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = `${b.id}-failed.csv`; a.click();
        if (window.nvToast) window.nvToast(`Downloaded ${failed.length} failed item(s).`);
    });
    document.getElementById('nv-ablk-retry').addEventListener('click', async () => {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        const failedItems = b.items.filter((it) => it.status === 'Failed');
        if (!failedItems.length) return;
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('bulk.retry_failed', {
                    batch_id: b.id,
                    failed_count: failedItems.length,
                    items: failedItems.map((f) => ({ recipient: f.recipient, product: f.product, amount_usd: Number(f.usd || 0) })),
                });
            }
            b.items.forEach((it) => { if (it.status === 'Failed') { it.status = 'Completed'; it.reason = 'Retried and delivered successfully'; } });
            recountBatch(b);
            renderDetailRows(); renderHistory();
            if (window.nvToast) window.nvToast(`All failed items in ${b.id} retried successfully.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to retry failed items.', 'bad');
        }
    });
    renderHistory();

    // CSV Parser
    let csvItems = [];
    function recalcCsv() {
        const tot = csvItems.reduce((s, x) => s + Number(x.usd || 0), 0);
        const comm = csvItems.reduce((s, x) => s + Number(x.comm || 0), 0);
        const effRate = tot > 0 ? (comm / tot * 100) : 0;
        const debit = Math.max(0, tot - comm);
        csvTotals = { rows: csvItems.length, usd: tot, comm, debit };
        document.getElementById('nv-ablk-csv-cnt').textContent = `${csvItems.length} rows`;
        document.getElementById('nv-ablk-csv-tot').textContent = fmtLocal(tot);
        document.getElementById('nv-ablk-csv-clbl').textContent = `Est. commission (${effRate.toFixed(1)}%)`;
        document.getElementById('nv-ablk-csv-comm').textContent = '+' + fmtLocal(comm);
        document.getElementById('nv-ablk-csv-debit').textContent = fmtLocal(debit);
        checkTabGuard('csv');
    }
    document.getElementById('nv-ablk-sample').addEventListener('click', () => {
        const csv = "recipient,product,amount_usd\n+2348031184402,MTN Airtime,10\n+2348029041187,Airtel 15GB Data,12\ntunde@example.com,Amazon Gift Card,25\n";
        const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'agent-batch-sample.csv'; a.click();
    });
    function parseCsvFile(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            const lines = String(reader.result || '').split(/\r?\n/).filter(Boolean).slice(1);
            csvItems = lines.map((ln) => {
                const [r, p, a] = ln.split(',').map((s) => (s || '').trim());
                const prod = p || 'MTN Airtime';
                const usd = parseFloat(a) || 5;
                const ratePct = getCommissionPct(prod);
                return {
                    recipient: r || '+234...',
                    product: prod,
                    usd,
                    comm_pct: ratePct,
                    comm: usd * (ratePct / 100),
                    status: 'Completed',
                    reason: 'Delivered via batch CSV',
                };
            });
            document.getElementById('nv-ablk-queue').hidden = csvItems.length === 0;
            document.querySelector('#nv-ablk-qtable tbody').innerHTML = csvItems.map((x) => `<tr><td>${esc(x.recipient)}</td><td>${esc(x.product)}</td><td class="is-num"><span style="color:#0A8F5E;font-weight:600">+${x.comm_pct.toFixed(1)}%</span></td><td class="is-num"><strong>${fmtLocal(x.usd)}</strong></td></tr>`).join('');
            recalcCsv();
            if (window.nvToast) window.nvToast(`Parsed ${csvItems.length} rows from ${file.name}.`);
        };
        reader.readAsText(file);
    }
    const dropZone = document.getElementById('nv-ablk-drop');
    const fileInput = document.getElementById('nv-ablk-file');
    fileInput.addEventListener('change', (e) => parseCsvFile(e.target.files[0]));
    if (dropZone) {
        ['dragenter', 'dragover'].forEach((ev) => dropZone.addEventListener(ev, (e) => {
            e.preventDefault();
            dropZone.classList.add('is-drag');
        }));
        ['dragleave', 'drop'].forEach((ev) => dropZone.addEventListener(ev, (e) => {
            e.preventDefault();
            dropZone.classList.remove('is-drag');
        }));
        dropZone.addEventListener('drop', (e) => {
            const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (file) parseCsvFile(file);
        });
    }
    csvSubmitBtn.addEventListener('click', async () => {
        if (!csvItems.length) { if (window.nvToast) window.nvToast('Upload a CSV file first.', 'warn'); return; }
        if (!checkTabGuard('csv')) { if (window.nvToast) window.nvToast('Insufficient float balance in the selected wallet.', 'bad'); return; }
        const w = getWallet(csvWalletSel);
        const tot = csvTotals.usd;
        const comm = csvTotals.comm;
        const debitUsd = csvTotals.debit;
        const nativeDebit = w ? (debitUsd * w.rate) : debitUsd;
        const id = 'BAT-' + Math.floor(6105 + Math.random() * 90);
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('bulk.submit_csv', {
                    id,
                    wallet: w ? w.code : defaultWalletCode,
                    branch: branchPrimary,
                    rows: csvItems.length,
                    total_usd: Number(tot.toFixed(2)),
                    commission_usd: Number(comm.toFixed(2)),
                    debit_usd: Number(debitUsd.toFixed(2)),
                    debit_native: Number(nativeDebit.toFixed(w ? w.decimals : 2)),
                    items: csvItems,
                });
            }
            if (w) {
                w.amount = Math.max(0, Number((w.amount - nativeDebit).toFixed(w.decimals)));
                syncAllWalletSelects();
            }
            batches.unshift({ id, name: 'CSV Upload Batch', date: 'Just now', type: 'Bulk CSV', rows: csvItems.length, ok: csvItems.length, failed: 0, usd: tot, comm, branch: branchPrimary, status: 'Completed', items: csvItems });
            csvItems = [];
            document.getElementById('nv-ablk-queue').hidden = true;
            document.querySelector('#nv-ablk-qtable tbody').innerHTML = '';
            recalcCsv();
            checkTabGuard('man');
            renderHistory();
            switchTab('history');
            if (window.nvToast) window.nvToast(`Batch ${id} submitted and completed.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to submit CSV batch.', 'bad');
        }
    });

    // Manual Batch builder
    const telecomByCountry = <?= json_encode($ablkTelecom, $jsonFlags) ?>;
    const globalGiftCards = <?= json_encode($ablkGiftCards, $jsonFlags) ?>;
    const defaultCc = <?= json_encode($defaultCountry, $jsonFlags) ?>;
    const countrySel = document.getElementById('nv-ablk-country');
    const rowsWrap = document.getElementById('nv-ablk-rows');

    function currentCc() {
        return (countrySel && countrySel.value && telecomByCountry[countrySel.value]) ? countrySel.value : defaultCc;
    }
    function phonePlaceholder(cc) {
        const c = telecomByCountry[cc];
        if (!c) return '+234 803 551 0912';
        return [c.dial, c.example].filter(Boolean).join(' ').trim() || c.dial || 'Recipient phone';
    }
    function buildProductOptions(cc) {
        const c = telecomByCountry[cc];
        const groups = [];
        if (c && Array.isArray(c.operators) && c.operators.length) {
            const airOpts = c.operators.map((op) => {
                const label = `${op.name} Airtime`;
                const comm = Number(op.comm_pct || getCommissionPct(label, 'airtime'));
                return `<option value="${esc(label)}" data-kind="airtime" data-comm="${comm.toFixed(2)}" data-price="${Number(op.airtime_usd || 10).toFixed(2)}">${esc(label)} (+${comm.toFixed(1)}%)</option>`;
            });
            groups.push(`<optgroup label="${esc(c.name)} · Airtime">${airOpts.join('')}</optgroup>`);

            const dataOpts = [];
            c.operators.forEach((op) => {
                (op.data_plans || []).forEach((pl) => {
                    const label = `${op.name} ${pl.label} · ${pl.validity}`;
                    const price = Number(pl.price_usd || 0);
                    const comm = Number(pl.comm_pct || getCommissionPct(label, 'data'));
                    dataOpts.push(`<option value="${esc(label)}" data-kind="data" data-sku="${esc(pl.sku)}" data-comm="${comm.toFixed(2)}" data-price="${price.toFixed(2)}">${esc(label)} (${esc(fmtLocal(price))})</option>`);
                });
            });
            if (dataOpts.length) {
                groups.push(`<optgroup label="${esc(c.name)} · Mobile Data">${dataOpts.join('')}</optgroup>`);
            }
        }
        if (globalGiftCards.length) {
            const gOpts = globalGiftCards.map((g) => {
                const comm = Number(g.comm_pct || getCommissionPct(g.name, 'digital'));
                return `<option value="${esc(g.name)}" data-kind="digital" data-sku="${esc(g.sku)}" data-comm="${comm.toFixed(2)}" data-price="${Number(g.price_from || 10).toFixed(2)}">${esc(g.name)} (+${comm.toFixed(1)}%)</option>`;
            });
            groups.push(`<optgroup label="Global · Gift Cards & Digital">${gOpts.join('')}</optgroup>`);
        }
        return groups.join('');
    }
    function recalcMan() {
        const rs = Array.from(rowsWrap.querySelectorAll('.nv-ablk-row'));
        let tot = 0, comm = 0;
        rs.forEach((r) => {
            const sel = r.querySelector('select');
            const opt = sel ? sel.options[sel.selectedIndex] : null;
            const amt = Math.max(0, parseFloat(r.querySelector('input[type="number"]').value) || 0);
            const pct = getCommissionPct(
                sel ? sel.value : '',
                opt ? (opt.dataset.kind || '') : '',
                (opt && opt.dataset.comm) ? Number(opt.dataset.comm) : null
            );
            tot += amt;
            comm += amt * (pct / 100);
        });
        const effRate = tot > 0 ? (comm / tot * 100) : 0;
        const debit = Math.max(0, tot - comm);
        manTotals = { rows: rs.length, usd: tot, comm, debit };
        document.getElementById('nv-ablk-man-cnt').textContent = `${rs.length} rows`;
        document.getElementById('nv-ablk-man-tot').textContent = fmtLocal(tot);
        document.getElementById('nv-ablk-man-clbl').textContent = `Est. commission (${effRate.toFixed(1)}%)`;
        document.getElementById('nv-ablk-man-comm').textContent = '+' + fmtLocal(comm);
        document.getElementById('nv-ablk-man-debit').textContent = fmtLocal(debit);
        checkTabGuard('man');
    }
    function addRow(recip = '', amt = 10) {
        const cc = currentCc();
        const d = document.createElement('div');
        d.className = 'nv-ablk-row';
        d.innerHTML = `<select class="nv-input" style="height:40px">${buildProductOptions(cc)}</select><input type="text" class="nv-input" style="height:40px" placeholder="${esc(phonePlaceholder(cc))}" value="${esc(recip)}"><input type="number" class="nv-input" style="height:40px" min="1" step="0.01" value="${esc(amt)}"><button type="button" class="nv-btn-ghost" style="height:40px;padding:0 12px" aria-label="Remove row">&times;</button>`;
        const sel = d.querySelector('select');
        const num = d.querySelector('input[type="number"]');
        sel.addEventListener('change', () => {
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.kind === 'data' && opt.dataset.price) {
                num.value = Number(opt.dataset.price).toFixed(2);
            }
            recalcMan();
        });
        num.addEventListener('input', recalcMan);
        d.querySelector('button').addEventListener('click', () => { d.remove(); recalcMan(); });
        rowsWrap.appendChild(d);
        recalcMan();
    }
    if (countrySel) {
        countrySel.addEventListener('change', () => {
            const cc = currentCc();
            const optsHtml = buildProductOptions(cc);
            const ph = phonePlaceholder(cc);
            rowsWrap.querySelectorAll('.nv-ablk-row').forEach((row) => {
                const sel = row.querySelector('select');
                const prevOpt = sel.options[sel.selectedIndex];
                const keepGlobalVal = (prevOpt && prevOpt.dataset.kind === 'digital') ? prevOpt.value : '';
                sel.innerHTML = optsHtml;
                if (keepGlobalVal) sel.value = keepGlobalVal;
                const inp = row.querySelector('input[type="text"]');
                if (inp) inp.placeholder = ph;
            });
            recalcMan();
        });
    }
    addRow('+234 803 118 4402', 15);
    addRow('+234 802 904 1187', 10);
    recalcCsv();
    document.getElementById('nv-ablk-addrow').addEventListener('click', () => addRow('', 10));
    manSubmitBtn.addEventListener('click', async () => {
        const rs = Array.from(rowsWrap.querySelectorAll('.nv-ablk-row'));
        if (!rs.length) { if (window.nvToast) window.nvToast('Add at least one row.', 'warn'); return; }
        if (!checkTabGuard('man')) { if (window.nvToast) window.nvToast('Insufficient float balance in the selected wallet.', 'bad'); return; }
        const w = getWallet(manWalletSel);
        const fallbackRecip = phonePlaceholder(currentCc());
        const items = rs.map((r) => {
            const sel = r.querySelector('select');
            const opt = sel ? sel.options[sel.selectedIndex] : null;
            const prod = sel ? sel.value : 'MTN Airtime';
            const usd = Math.max(0, parseFloat(r.querySelector('input[type="number"]').value) || 0);
            const pct = getCommissionPct(prod, opt ? (opt.dataset.kind || '') : '', (opt && opt.dataset.comm) ? Number(opt.dataset.comm) : null);
            return {
                recipient: r.querySelector('input[type="text"]').value.trim() || fallbackRecip,
                product: prod,
                usd,
                comm_pct: pct,
                comm: usd * (pct / 100),
                status: 'Completed',
                reason: 'Delivered instantly',
            };
        });
        const tot = items.reduce((s, x) => s + x.usd, 0);
        const comm = items.reduce((s, x) => s + x.comm, 0);
        const debitUsd = Math.max(0, tot - comm);
        const nativeDebit = w ? (debitUsd * w.rate) : debitUsd;
        const id = 'BAT-' + Math.floor(6110 + Math.random() * 90);
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('bulk.submit_manual', {
                    id,
                    country: currentCc(),
                    wallet: w ? w.code : defaultWalletCode,
                    branch: branchPrimary,
                    rows: items.length,
                    total_usd: Number(tot.toFixed(2)),
                    commission_usd: Number(comm.toFixed(2)),
                    debit_usd: Number(debitUsd.toFixed(2)),
                    debit_native: Number(nativeDebit.toFixed(w ? w.decimals : 2)),
                    items,
                });
            }
            if (w) {
                w.amount = Math.max(0, Number((w.amount - nativeDebit).toFixed(w.decimals)));
                syncAllWalletSelects();
            }
            batches.unshift({ id, name: 'Manual Counter Batch', date: 'Just now', type: 'Manual batch', rows: items.length, ok: items.length, failed: 0, usd: tot, comm, branch: branchPrimary, status: 'Completed', items });
            checkTabGuard('man');
            checkTabGuard('csv');
            renderHistory();
            switchTab('history');
            if (window.nvToast) window.nvToast(`Manual batch ${id} submitted.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to submit manual batch.', 'bad');
        }
    });

    // Scheduled toggle + modal
    function wireSchedRow(tr) {
        const btn = tr.querySelector('[data-stog]');
        const pill = tr.querySelector('[data-spil]');
        btn.addEventListener('click', async () => {
            const active = pill.textContent.trim() === 'Active';
            const nextStatus = active ? 'Paused' : 'Active';
            const sid = tr.dataset.sid || '';
            try {
                if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                    await window.nvAgentApi.dispatch('bulk.schedule_toggle', {
                        id: sid,
                        status: nextStatus,
                    });
                }
                pill.textContent = nextStatus;
                pill.className = 'nv-pill ' + (active ? 'is-warn' : 'is-good');
                btn.textContent = active ? 'Resume' : 'Pause';
                if (window.nvToast) window.nvToast(`Schedule ${active ? 'paused' : 'resumed'}.`);
            } catch (err) {
                if (window.nvToast) window.nvToast(err.message || 'Unable to update schedule.', 'bad');
            }
        });
    }
    document.querySelectorAll('[data-srow]').forEach(wireSchedRow);

    const sModal = document.getElementById('nv-ablk-sched-modal');
    document.getElementById('nv-ablk-snew').addEventListener('click', () => { sModal.hidden = false; });
    document.querySelectorAll('[data-ablk-sclose]').forEach((el) => el.addEventListener('click', () => { sModal.hidden = true; }));
    document.getElementById('nv-ablk-sform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const cust = document.getElementById('nv-ablk-scust').value.trim();
        const recip = document.getElementById('nv-ablk-srecip').value.trim();
        const prod = document.getElementById('nv-ablk-sprod').value.trim();
        const amt = parseFloat(document.getElementById('nv-ablk-samt').value) || 10;
        const freq = document.getElementById('nv-ablk-sfreq').value;
        const sid = 'SCH-' + Math.floor(310 + Math.random() * 680);
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('bulk.schedule_create', {
                    id: sid,
                    customer: cust,
                    recipient: recip,
                    product: prod,
                    amount_usd: Number(amt.toFixed(2)),
                    frequency: freq,
                    commission_pct: getCommissionPct(prod),
                });
            }
            const tr = document.createElement('tr');
            tr.dataset.srow = '';
            tr.dataset.sid = sid;
            tr.innerHTML = `<td data-label="Customer"><strong>${esc(cust)}</strong><div class="nv-muted" style="font-size:11.5px">${esc(recip)} · ${esc(sid)}</div></td><td data-label="Product">${esc(prod)}</td><td data-label="Frequency"><span class="nv-muted">${esc(freq)}</span></td><td data-label="Next run">Next cycle</td><td data-label="Value" class="is-num"><strong>${fmtLocal(amt)}</strong></td><td data-label="Status"><span class="nv-pill is-good" data-spil>Active</span></td><td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-stog style="height:32px;padding:0 12px;font-size:12px">Pause</button></td>`;
            document.getElementById('nv-ablk-sbody').prepend(tr);
            wireSchedRow(tr);
            document.getElementById('nv-ablk-scnt').textContent = String(document.querySelectorAll('[data-srow]').length);
            sModal.hidden = true;
            if (window.nvToast) window.nvToast(`Scheduled sale created for ${cust}.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to create schedule.', 'bad');
        }
    });
})();
</script>
