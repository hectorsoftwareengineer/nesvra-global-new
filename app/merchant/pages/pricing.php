<?php

declare(strict_types=1);
/**
 * Merchant Pricing & Margins (app/merchant/pages/pricing.php)
 * Merges 3 scattered demo pages (Wholesale prices, Customer pricing rules, Plan & fees)
 * into a single Tostra .nv-tabs hub.
 */

$tabParam = $_GET['tab'] ?? 'wholesale';
if ($activeSlug === 'pricing-rules') {
    $tabParam = 'rules';
} elseif ($activeSlug === 'fees') {
    $tabParam = 'fees';
}
$activeTab = in_array($tabParam, ['wholesale', 'rules', 'fees'], true) ? $tabParam : 'wholesale';
?>
<div class="nv-ov" id="nv-mprice-page">

    <nav class="nv-tabs" role="tablist" aria-label="Pricing and margin sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'wholesale' ? ' is-active' : '' ?>" data-mpr-tab="wholesale" role="tab" aria-selected="<?= $activeTab === 'wholesale' ? 'true' : 'false' ?>">
            Wholesale price list <span class="nv-tabs__badge"><?= count($nvMerchantCatalogue) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'rules' ? ' is-active' : '' ?>" data-mpr-tab="rules" role="tab" aria-selected="<?= $activeTab === 'rules' ? 'true' : 'false' ?>">
            Customer markup rules <span class="nv-tabs__badge"><?= count($nvMerchantPricingRules) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'fees' ? ' is-active' : '' ?>" data-mpr-tab="fees" role="tab" aria-selected="<?= $activeTab === 'fees' ? 'true' : 'false' ?>">
            Plan &amp; fee schedule
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Wholesale price list -->
    <section class="nv-card nv-card--flush" data-mpr-panel="wholesale"<?= $activeTab === 'wholesale' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:320px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mpr-q" placeholder="Search wholesale SKU or brand..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <a href="index.php?page=catalogue" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Open catalogue</a>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mpr-wtable">
                <thead>
                    <tr>
                        <th>SKU &amp; Product</th>
                        <th>Category</th>
                        <th class="is-num">Wholesale buy</th>
                        <th class="is-num">Suggested retail</th>
                        <th class="is-num">Net spread / unit</th>
                        <th class="is-num">Margin %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantCatalogue as $item):
                        $spread = (float) $item['retail_usd'] - (float) $item['wholesale_usd'];
                    ?>
                        <tr data-search="<?= htmlspecialchars(strtolower($item['sku'] . ' ' . $item['name'] . ' ' . $item['category']), ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Product">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($item['brand'], 36) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Wholesale buy" class="is-num"><strong><?= nv_fmt_local((float) $item['wholesale_usd']) ?></strong></td>
                            <td data-label="Suggested retail" class="is-num"><?= nv_fmt_local((float) $item['retail_usd']) ?></td>
                            <td data-label="Net spread" class="is-num" style="color:#0A8F5E"><strong>+<?= nv_fmt_local($spread) ?></strong></td>
                            <td data-label="Margin %" class="is-num"><span class="nv-pill is-good"><?= number_format((float) $item['margin_pct'], 1) ?>%</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="nv-tablefoot" id="nv-mpr-wfoot">
            <span class="nv-tablefoot__info" id="nv-mpr-winfo">Showing all <?= count($nvMerchantCatalogue) ?> wholesale SKUs</span>
        </div>
    </section>

    <!-- Tab 2: Customer markup rules -->
    <section class="nv-card nv-card--flush" data-mpr-panel="rules"<?= $activeTab === 'rules' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Customer markup rules</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Automatic retail pricing applied across Payment Links, Invoices, and Portal checkouts.</p>
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-mpr-addrule" style="height:38px;padding:0 16px">+ New markup rule</button>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Rule name</th>
                        <th>Category</th>
                        <th>Channel</th>
                        <th>Type</th>
                        <th class="is-num">Markup</th>
                        <th class="is-num">Min order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantPricingRules as $r):
                        $rCls = $r['status'] === 'Active' ? 'is-good' : 'is-warn';
                    ?>
                        <tr>
                            <td data-label="Rule">
                                <strong><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($r['id'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Category"><?= htmlspecialchars($r['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Channel"><span class="nv-muted"><?= htmlspecialchars($r['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Type"><?= htmlspecialchars($r['type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Markup" class="is-num"><strong style="color:#0A8F5E"><?= htmlspecialchars($r['value'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Min order" class="is-num"><?= htmlspecialchars($r['min_order'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Status"><span class="nv-pill <?= $rCls ?>"><?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Plan & fee schedule -->
    <section class="nv-card nv-card--flush" data-mpr-panel="fees"<?= $activeTab === 'fees' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Growth Production plan &amp; fee schedule</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Active commercial terms for Brightpath Retail Ltd (Production verified).</p>
            </div>
            <div class="nv-tablehead__right">
                <span class="nv-pill is-good">Production active</span>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Fee or service line</th>
                        <th>Applied rate</th>
                        <th>Notes &amp; settlement treatment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantFeeSchedule as $f): ?>
                        <tr>
                            <td data-label="Service"><strong><?= htmlspecialchars($f['item'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Rate"><span style="color:#2B5BFF;font-weight:700"><?= htmlspecialchars($f['rate'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Notes"><span class="nv-muted"><?= htmlspecialchars($f['notes'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mpr-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mpr-panel]'));
    const line = document.querySelector('#nv-mprice-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mprice-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    window.addEventListener('resize', () => {
        const cur = document.querySelector('#nv-mprice-page .nv-tabs__item.is-active');
        if (cur) moveLine(cur);
    });

    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            const target = t.dataset.mprTab;
            tabs.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            t.classList.add('is-active');
            t.setAttribute('aria-selected', 'true');
            moveLine(t);
            panels.forEach((p) => { p.hidden = p.dataset.mprPanel !== target; });
        });
    });

    const q = document.getElementById('nv-mpr-q');
    const wRows = Array.from(document.querySelectorAll('#nv-mpr-wtable tbody tr'));
    const wInfo = document.getElementById('nv-mpr-winfo');
    if (q) {
        q.addEventListener('input', () => {
            const s = q.value.trim().toLowerCase();
            let shown = 0;
            wRows.forEach((r) => {
                const ok = !s || (r.dataset.search || '').includes(s);
                r.hidden = !ok;
                if (ok) shown++;
            });
            wInfo.textContent = `Showing ${shown} of ${wRows.length} wholesale SKUs`;
        });
    }

    const addRuleBtn = document.getElementById('nv-mpr-addrule');
    if (addRuleBtn) {
        addRuleBtn.addEventListener('click', () => {
            if (typeof window.nvToast === 'function') {
                window.nvToast('Markup rule draft opened. Save rules in Production Settings.');
            }
        });
    }
})();
</script>
