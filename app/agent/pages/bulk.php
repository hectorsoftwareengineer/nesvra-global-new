<?php

declare(strict_types=1);
/**
 * Agent Bulk & Scheduled Sales (app/agent/pages/bulk.php)
 * Consolidates bulk, batches, and scheduled routes into 4 tabs:
 * - Tab 1: Upload CSV (real CSV parsing + sample CSV download + Aurora summary)
 * - Tab 2: Manual batch (dynamic add/remove rows + Aurora summary + live History prepend)
 * - Tab 3: Batch history (Breakdown modal #nv-ablk-detail-modal with failed CSV export & live retry)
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

$telecomCountries = nv_platform_telecom(null, '../');
$defaultCountry = isset($telecomCountries['NG']) ? 'NG' : (string) array_key_first($telecomCountries);
$ablkTelecom = [];
foreach ($telecomCountries as $cc => $meta) {
    $opsOut = [];
    foreach (($meta['operators'] ?? []) as $op) {
        $airtimePresets = (array) ($op['airtime']['presets_usd'] ?? [10]);
        $airtimeDefaultUsd = (float) ($airtimePresets[2] ?? $airtimePresets[0] ?? 10.0);
        $plansOut = [];
        foreach (($op['data_plans'] ?? []) as $pl) {
            $plansOut[] = [
                'sku'       => (string) ($pl['sku'] ?? ''),
                'label'     => (string) ($pl['label'] ?? ''),
                'validity'  => (string) ($pl['validity'] ?? ''),
                'price_usd' => (float) ($pl['price_usd'] ?? 0),
            ];
        }
        $opsOut[] = [
            'id'          => (string) ($op['id'] ?? ''),
            'name'        => (string) ($op['name'] ?? ''),
            'logo'        => (string) ($op['logo'] ?? ''),
            'bg'          => (string) ($op['bg'] ?? '#061B52'),
            'mono'        => (string) ($op['mono'] ?? ''),
            'airtime_usd' => $airtimeDefaultUsd,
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
    $ablkGiftCards[] = [
        'sku'        => (string) ($gc['sku'] ?? ''),
        'name'       => (string) ($gc['name'] ?? ''),
        'brand'      => (string) ($gc['brand'] ?? ''),
        'division'   => (string) ($gc['division'] ?? ''),
        'price_from' => (float) ($gc['price_from'] ?? 10.0),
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
                            <thead><tr><th>Recipient</th><th>Product</th><th class="is-num">Amount</th></tr></thead>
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
                    <div><span>Est. commission (5%)</span><b id="nv-ablk-csv-comm" style="color:#0A8F5E">+<?= nv_fmt_local(0) ?></b></div>
                    <div><span>Float wallet</span><b>USD / Multi-cur</b></div>
                </div>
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
                                <option value="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"<?= $cc === $defaultCountry ? ' selected' : '' ?>>
                                    <?= htmlspecialchars(($meta['name'] ?? $cc) . ' (' . $cc . ')', ENT_QUOTES, 'UTF-8') ?>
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
                    <div><span>Est. commission (5%)</span><b id="nv-ablk-man-comm" style="color:#0A8F5E">+<?= nv_fmt_local(1.25) ?></b></div>
                    <div><span>Branch</span><b><?= htmlspecialchars($nvAgentProfile['branch_primary'], ENT_QUOTES, 'UTF-8') ?></b></div>
                </div>
                <div style="margin-bottom:12px">
                    <select class="nv-input" style="height:38px">
                        <?php foreach ($walletOptions as $w): ?>
                            <option><?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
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
                            <tr data-srow>
                                <td data-label="Customer">
                                    <strong><?= htmlspecialchars($sc['customer'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($sc['recipient'] . ' · ' . $sc['id'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td data-label="Product"><?= htmlspecialchars($sc['product'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Frequency"><span class="nv-muted"><?= htmlspecialchars($sc['frequency'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Next run"><?= htmlspecialchars($sc['next'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Value" class="is-num"><strong><?= nv_fmt_local((float) $sc['usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $stCls($sc['status']) ?>" data-spil><?= htmlspecialchars($sc['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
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
                <div><label class="nv-field__label" for="nv-ablk-samt">Amount (USD)</label><input type="number" id="nv-ablk-samt" class="nv-input" min="1" step="0.5" value="10" required></div>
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
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    let batches = <?= json_encode($nvAgentBatches, JSON_HEX_TAG) ?>;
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
                <td data-label="Batch"><strong>${b.name}</strong><div class="nv-muted" style="font-size:11.5px">${b.id} · ${b.date}</div></td>
                <td data-label="Type"><span class="nv-muted">${b.type}</span></td>
                <td data-label="Success / Failed"><strong style="color:#0A8F5E">${b.ok} ok</strong> · <strong style="color:${b.failed > 0 ? '#DC2626' : 'var(--nv-muted)'}">${b.failed} failed</strong></td>
                <td data-label="Value" class="is-num"><strong>${fmtLocal(b.usd)}</strong></td>
                <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+${fmtLocal(b.comm)}</strong></td>
                <td data-label="Status"><span class="nv-pill ${b.status === 'Completed' ? 'is-good' : 'is-warn'}">${b.status}</span></td>
                <td data-label="Breakdown" class="is-num"><button type="button" class="nv-btn-ghost" data-view-batch="${b.id}" style="height:32px;padding:0 12px;font-size:12px">View items</button></td>
            </tr>
        `).join('');
        hBody.querySelectorAll('[data-view-batch]').forEach((btn) => btn.addEventListener('click', () => openDetail(btn.dataset.viewBatch)));
    }
    stFilter.addEventListener('change', renderHistory);

    // Breakdown modal
    const dModal = document.getElementById('nv-ablk-detail-modal');
    const dBody = document.getElementById('nv-ablk-dbody');
    const dSearch = document.getElementById('nv-ablk-dsearch');
    function renderDetailRows() {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        const q = (dSearch.value || '').trim().toLowerCase();
        const rows = b.items.filter((it) => !q || `${it.recipient} ${it.product} ${it.reason}`.toLowerCase().includes(q));
        dBody.innerHTML = rows.map((it) => `
            <tr>
                <td data-label="Recipient"><strong>${it.recipient}</strong></td>
                <td data-label="Product">${it.product}</td>
                <td data-label="Value" class="is-num"><strong>${fmtLocal(it.usd)}</strong></td>
                <td data-label="Status & Reason" style="white-space:normal;overflow-wrap:anywhere;min-width:220px">
                    <span class="nv-pill ${it.status === 'Completed' ? 'is-good' : 'is-bad'}">${it.status}</span>
                    <div class="nv-muted" style="font-size:12px;margin-top:3px;white-space:normal;color:${it.status === 'Failed' ? '#DC2626' : 'var(--nv-muted)'}">${it.reason}</div>
                </td>
            </tr>
        `).join('');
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
        const csv = [['Recipient', 'Product', 'USD', 'Reason'], ...failed.map((f) => [f.recipient, f.product, f.usd, f.reason])].map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = `${b.id}-failed.csv`; a.click();
        if (window.nvToast) window.nvToast(`Downloaded ${failed.length} failed item(s).`);
    });
    document.getElementById('nv-ablk-retry').addEventListener('click', () => {
        const b = batches.find((x) => x.id === activeBatchId);
        if (!b) return;
        b.items.forEach((it) => { if (it.status === 'Failed') { it.status = 'Completed'; it.reason = 'Retried and delivered successfully'; } });
        b.ok = b.items.length; b.failed = 0; b.status = 'Completed';
        renderDetailRows(); renderHistory();
        if (window.nvToast) window.nvToast(`All failed items in ${b.id} retried successfully.`);
    });
    renderHistory();

    // CSV Parser
    let csvItems = [];
    document.getElementById('nv-ablk-sample').addEventListener('click', () => {
        const csv = "recipient,product,amount_usd\n+2348031184402,MTN Airtime,10\n+2348029041187,Airtel 15GB,12\ntunde@example.com,Amazon Gift Card,25\n";
        const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'agent-batch-sample.csv'; a.click();
    });
    function parseCsvFile(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            const lines = String(reader.result || '').split(/\r?\n/).filter(Boolean).slice(1);
            csvItems = lines.map((ln) => {
                const [r, p, a] = ln.split(',').map((s) => (s || '').trim());
                return { recipient: r || '+234...', product: p || 'MTN Airtime', usd: parseFloat(a) || 5, comm: (parseFloat(a) || 5) * 0.05, status: 'Completed', reason: 'Delivered via batch CSV' };
            });
            const tot = csvItems.reduce((s, x) => s + x.usd, 0);
            document.getElementById('nv-ablk-queue').hidden = csvItems.length === 0;
            document.querySelector('#nv-ablk-qtable tbody').innerHTML = csvItems.map((x) => `<tr><td>${x.recipient}</td><td>${x.product}</td><td class="is-num"><strong>${fmtLocal(x.usd)}</strong></td></tr>`).join('');
            document.getElementById('nv-ablk-csv-cnt').textContent = `${csvItems.length} rows`;
            document.getElementById('nv-ablk-csv-tot').textContent = fmtLocal(tot);
            document.getElementById('nv-ablk-csv-comm').textContent = '+' + fmtLocal(tot * 0.05);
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
    document.getElementById('nv-ablk-csv-submit').addEventListener('click', () => {
        if (!csvItems.length) { if (window.nvToast) window.nvToast('Upload a CSV file first.', 'warn'); return; }
        const tot = csvItems.reduce((s, x) => s + x.usd, 0);
        const id = 'BAT-' + Math.floor(6105 + Math.random() * 90);
        batches.unshift({ id, name: 'CSV Upload Batch', date: 'Just now', type: 'Bulk CSV', rows: csvItems.length, ok: csvItems.length, failed: 0, usd: tot, comm: tot * 0.05, branch: 'Ikeja Main', status: 'Completed', items: csvItems });
        csvItems = []; renderHistory(); switchTab('history');
        if (window.nvToast) window.nvToast(`Batch ${id} submitted and completed.`);
    });

    // Manual Batch builder
    const telecomByCountry = <?= json_encode($ablkTelecom, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const globalGiftCards = <?= json_encode($ablkGiftCards, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const defaultCc = <?= json_encode($defaultCountry, JSON_HEX_TAG) ?>;
    const countrySel = document.getElementById('nv-ablk-country');
    const rowsWrap = document.getElementById('nv-ablk-rows');

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }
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
                return `<option value="${esc(label)}" data-kind="airtime" data-price="${Number(op.airtime_usd || 10).toFixed(2)}">${esc(label)}</option>`;
            });
            groups.push(`<optgroup label="${esc(c.name)} · Airtime">${airOpts.join('')}</optgroup>`);

            const dataOpts = [];
            c.operators.forEach((op) => {
                (op.data_plans || []).forEach((pl) => {
                    const label = `${op.name} ${pl.label} · ${pl.validity}`;
                    const price = Number(pl.price_usd || 0).toFixed(2);
                    dataOpts.push(`<option value="${esc(label)}" data-kind="data" data-sku="${esc(pl.sku)}" data-price="${price}">${esc(label)} ($${price})</option>`);
                });
            });
            if (dataOpts.length) {
                groups.push(`<optgroup label="${esc(c.name)} · Mobile Data">${dataOpts.join('')}</optgroup>`);
            }
        }
        if (globalGiftCards.length) {
            const gOpts = globalGiftCards.map((g) => `<option value="${esc(g.name)}" data-kind="digital" data-sku="${esc(g.sku)}" data-price="${Number(g.price_from || 10).toFixed(2)}">${esc(g.name)}</option>`);
            groups.push(`<optgroup label="Global · Gift Cards & Digital">${gOpts.join('')}</optgroup>`);
        }
        return groups.join('');
    }
    function recalcMan() {
        const rs = Array.from(rowsWrap.querySelectorAll('.nv-ablk-row'));
        const tot = rs.reduce((s, r) => s + (parseFloat(r.querySelector('input[type="number"]').value) || 0), 0);
        document.getElementById('nv-ablk-man-cnt').textContent = `${rs.length} rows`;
        document.getElementById('nv-ablk-man-tot').textContent = fmtLocal(tot);
        document.getElementById('nv-ablk-man-comm').textContent = '+' + fmtLocal(tot * 0.05);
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
    document.getElementById('nv-ablk-addrow').addEventListener('click', () => addRow('', 10));
    document.getElementById('nv-ablk-man-submit').addEventListener('click', () => {
        const rs = Array.from(rowsWrap.querySelectorAll('.nv-ablk-row'));
        if (!rs.length) { if (window.nvToast) window.nvToast('Add at least one row.', 'warn'); return; }
        const fallbackRecip = phonePlaceholder(currentCc());
        const items = rs.map((r) => {
            const usd = parseFloat(r.querySelector('input[type="number"]').value) || 0;
            return { recipient: r.querySelector('input[type="text"]').value.trim() || fallbackRecip, product: r.querySelector('select').value, usd, comm: usd * 0.05, status: 'Completed', reason: 'Delivered instantly' };
        });
        const tot = items.reduce((s, x) => s + x.usd, 0);
        const id = 'BAT-' + Math.floor(6110 + Math.random() * 90);
        batches.unshift({ id, name: 'Manual Counter Batch', date: 'Just now', type: 'Manual batch', rows: items.length, ok: items.length, failed: 0, usd: tot, comm: tot * 0.05, branch: 'Ikeja Main', status: 'Completed', items });
        renderHistory(); switchTab('history');
        if (window.nvToast) window.nvToast(`Manual batch ${id} submitted.`);
    });

    // Scheduled toggle + modal
    function wireSchedRow(tr) {
        const btn = tr.querySelector('[data-stog]');
        const pill = tr.querySelector('[data-spil]');
        btn.addEventListener('click', () => {
            const active = pill.textContent.trim() === 'Active';
            pill.textContent = active ? 'Paused' : 'Active';
            pill.className = 'nv-pill ' + (active ? 'is-warn' : 'is-good');
            btn.textContent = active ? 'Resume' : 'Pause';
            if (window.nvToast) window.nvToast(`Schedule ${active ? 'paused' : 'resumed'}.`);
        });
    }
    document.querySelectorAll('[data-srow]').forEach(wireSchedRow);

    const sModal = document.getElementById('nv-ablk-sched-modal');
    document.getElementById('nv-ablk-snew').addEventListener('click', () => { sModal.hidden = false; });
    document.querySelectorAll('[data-ablk-sclose]').forEach((el) => el.addEventListener('click', () => { sModal.hidden = true; }));
    document.getElementById('nv-ablk-sform').addEventListener('submit', (e) => {
        e.preventDefault();
        const cust = document.getElementById('nv-ablk-scust').value.trim();
        const recip = document.getElementById('nv-ablk-srecip').value.trim();
        const prod = document.getElementById('nv-ablk-sprod').value.trim();
        const amt = parseFloat(document.getElementById('nv-ablk-samt').value) || 10;
        const freq = document.getElementById('nv-ablk-sfreq').value;
        const tr = document.createElement('tr');
        tr.dataset.srow = '';
        tr.innerHTML = `<td data-label="Customer"><strong>${cust}</strong><div class="nv-muted" style="font-size:11.5px">${recip} · SCH-NEW</div></td><td data-label="Product">${prod}</td><td data-label="Frequency"><span class="nv-muted">${freq}</span></td><td data-label="Next run">Next cycle</td><td data-label="Value" class="is-num"><strong>${fmtLocal(amt)}</strong></td><td data-label="Status"><span class="nv-pill is-good" data-spil>Active</span></td><td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-stog style="height:32px;padding:0 12px;font-size:12px">Pause</button></td>`;
        document.getElementById('nv-ablk-sbody').prepend(tr);
        wireSchedRow(tr);
        document.getElementById('nv-ablk-scnt').textContent = String(document.querySelectorAll('[data-srow]').length);
        sModal.hidden = true;
        if (window.nvToast) window.nvToast(`Scheduled sale created for ${cust}.`);
    });
})();
</script>
