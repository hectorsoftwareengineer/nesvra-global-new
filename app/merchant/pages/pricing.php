<?php

declare(strict_types=1);
/**
 * Merchant Pricing & Margins (app/merchant/pages/pricing.php)
 * Merges 3 scattered demo pages (Wholesale prices, Customer pricing rules, Plan & fees)
 * into a single Tostra .nv-tabs hub.
 */

$tabParam = $_GET['tab'] ?? 'wholesale';
$reqSlug = $requestedSlug ?? '';
if ($reqSlug === 'pricing-rules') {
    $tabParam = 'rules';
} elseif ($reqSlug === 'fees') {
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
            Customer markup rules <span class="nv-tabs__badge" id="nv-mpr-rules-badge"><?= count($nvMerchantPricingRules) ?></span>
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
            <table class="nv-table nv-table--cards" id="nv-mpr-rtable">
                <thead>
                    <tr>
                        <th>Rule name</th>
                        <th>Category</th>
                        <th>Channel</th>
                        <th>Type</th>
                        <th class="is-num">Markup</th>
                        <th class="is-num">Min order</th>
                        <th>Status</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-mpr-rules-body">
                    <?php foreach ($nvMerchantPricingRules as $r):
                        $isActive = $r['status'] === 'Active';
                        $rCls = $isActive ? 'is-good' : 'is-warn';
                    ?>
                        <tr data-rule-id="<?= htmlspecialchars($r['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-rule-name="<?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>"
                            data-rule-status="<?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Rule">
                                <strong><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($r['id'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Category"><?= htmlspecialchars($r['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Channel"><span class="nv-muted"><?= htmlspecialchars($r['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Type"><?= htmlspecialchars($r['type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Markup" class="is-num"><strong style="color:#0A8F5E"><?= htmlspecialchars($r['value'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Min order" class="is-num"><?= htmlspecialchars($r['min_order'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Status"><span class="nv-pill nv-mpr-spill <?= $rCls ?>"><?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num">
                                <button type="button" class="nv-btn-ghost nv-mpr-toggle" style="height:30px;padding:0 12px;font-size:12px"><?= $isActive ? 'Pause' : 'Activate' ?></button>
                            </td>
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

<!-- New Markup Rule Modal -->
<div class="nv-modal" id="nv-mpr-rule-modal" hidden>
    <div class="nv-modal__backdrop" data-mpr-rclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mpr-rtitle" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close markup rule modal" data-mpr-rclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat">Pricing rules</span>
        <h3 class="nv-modal__title" id="nv-mpr-rtitle">New customer markup rule</h3>

        <form id="nv-mpr-rule-form" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-mpr-rname">Rule name</label>
                <input type="text" id="nv-mpr-rname" class="nv-input" placeholder="e.g. Reseller Weekend Gift Card Tier" required>
            </div>
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-mpr-rcat">Category</label>
                    <select id="nv-mpr-rcat" class="nv-input">
                        <option value="Gift cards">Gift cards</option>
                        <option value="Airtime &amp; Data">Airtime &amp; Data</option>
                        <option value="Travel eSIMs">Travel eSIMs</option>
                        <option value="Gaming">Gaming</option>
                        <option value="Software &amp; cloud">Software &amp; cloud</option>
                    </select>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mpr-rchan">Channel</label>
                    <select id="nv-mpr-rchan" class="nv-input">
                        <option value="All channels">All channels</option>
                        <option value="API">API</option>
                        <option value="Portal">Portal</option>
                        <option value="Payment Link">Payment Link</option>
                    </select>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-mpr-rpct">Markup (%)</label>
                    <input type="number" id="nv-mpr-rpct" class="nv-input" min="0" max="100" step="0.1" value="5.0" required>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mpr-rmin">Min order (USD)</label>
                    <input type="number" id="nv-mpr-rmin" class="nv-input" min="0" step="0.01" value="25.00" required>
                </div>
            </div>
            <div>
                <label class="nv-field__label" for="nv-mpr-rstatus">Initial status</label>
                <select id="nv-mpr-rstatus" class="nv-input">
                    <option value="Active">Active</option>
                    <option value="Paused">Paused</option>
                </select>
            </div>
            <div id="nv-mpr-rerr" hidden style="font-size:12px;font-weight:600;color:#DC2626"></div>
            <div class="nv-modal__foot" style="justify-content:flex-end;gap:8px;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-mpr-rclose>Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save rule</button>
            </div>
        </form>
    </div>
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
    const ruleModal  = document.getElementById('nv-mpr-rule-modal');
    const ruleForm   = document.getElementById('nv-mpr-rule-form');
    const ruleErr    = document.getElementById('nv-mpr-rerr');
    const rulesBody  = document.getElementById('nv-mpr-rules-body');
    const rulesBadge = document.getElementById('nv-mpr-rules-badge');

    let seqRule = 100 + (rulesBody ? rulesBody.querySelectorAll('tr').length : 0) + 1;

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function openRuleModal() {
        if (!ruleModal) return;
        ruleErr.hidden = true;
        ruleErr.textContent = '';
        ruleModal.hidden = false;
        setTimeout(() => document.getElementById('nv-mpr-rname')?.focus(), 40);
    }
    function closeRuleModal() {
        if (ruleModal) ruleModal.hidden = true;
    }

    if (addRuleBtn) {
        addRuleBtn.addEventListener('click', openRuleModal);
    }
    document.querySelectorAll('[data-mpr-rclose]').forEach((el) => {
        el.addEventListener('click', closeRuleModal);
    });

    if (ruleForm && rulesBody) {
        ruleForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = (document.getElementById('nv-mpr-rname').value || '').trim();
            const category = document.getElementById('nv-mpr-rcat').value;
            const channel = document.getElementById('nv-mpr-rchan').value;
            const pct = parseFloat(document.getElementById('nv-mpr-rpct').value);
            const minUsd = parseFloat(document.getElementById('nv-mpr-rmin').value);
            const status = document.getElementById('nv-mpr-rstatus').value === 'Paused' ? 'Paused' : 'Active';

            if (!name) {
                ruleErr.textContent = 'Please enter a descriptive rule name.';
                ruleErr.hidden = false;
                return;
            }
            if (Number.isNaN(pct) || pct < 0 || pct > 100) {
                ruleErr.textContent = 'Markup percentage must be between 0 and 100.';
                ruleErr.hidden = false;
                return;
            }
            if (Number.isNaN(minUsd) || minUsd < 0) {
                ruleErr.textContent = 'Minimum order USD must be 0 or greater.';
                ruleErr.hidden = false;
                return;
            }

            const id = 'RUL-' + (seqRule++);
            const valueStr = '+' + pct.toFixed(1) + '%';
            const minOrderStr = '$' + minUsd.toFixed(2);
            const isActive = status === 'Active';

            const tr = document.createElement('tr');
            tr.dataset.ruleId = id;
            tr.dataset.ruleName = name;
            tr.dataset.ruleStatus = status;
            tr.innerHTML = `
                <td data-label="Rule">
                    <strong>${esc(name)}</strong>
                    <div class="nv-muted" style="font-size:12px">${esc(id)}</div>
                </td>
                <td data-label="Category">${esc(category)}</td>
                <td data-label="Channel"><span class="nv-muted">${esc(channel)}</span></td>
                <td data-label="Type">Percentage markup</td>
                <td data-label="Markup" class="is-num"><strong style="color:#0A8F5E">${esc(valueStr)}</strong></td>
                <td data-label="Min order" class="is-num">${esc(minOrderStr)}</td>
                <td data-label="Status"><span class="nv-pill nv-mpr-spill ${isActive ? 'is-good' : 'is-warn'}">${esc(status)}</span></td>
                <td data-label="Action" class="is-num">
                    <button type="button" class="nv-btn-ghost nv-mpr-toggle" style="height:30px;padding:0 12px;font-size:12px">${isActive ? 'Pause' : 'Activate'}</button>
                </td>`;
            rulesBody.prepend(tr);
            if (rulesBadge) {
                rulesBadge.textContent = String(rulesBody.querySelectorAll('tr').length);
            }

            window.nvMerchantApi?.dispatch('pricing.save_rule', {
                id,
                name,
                category,
                channel,
                type: 'Percentage markup',
                markup_pct: Number(pct.toFixed(1)),
                min_order_usd: Number(minUsd.toFixed(2)),
                status,
            });

            ruleForm.reset();
            document.getElementById('nv-mpr-rpct').value = '5.0';
            document.getElementById('nv-mpr-rmin').value = '25.00';
            closeRuleModal();
            window.nvToast?.(`Markup rule ${id} (${name}) saved.`, 'good');
        });
    }

    if (rulesBody) {
        rulesBody.addEventListener('click', (e) => {
            const btn = e.target.closest('.nv-mpr-toggle');
            if (!btn) return;
            const tr = btn.closest('tr');
            if (!tr) return;
            const id = tr.dataset.ruleId || '';
            const name = tr.dataset.ruleName || id;
            const curStatus = tr.dataset.ruleStatus || 'Active';
            const nextStatus = curStatus === 'Active' ? 'Paused' : 'Active';
            const isActive = nextStatus === 'Active';

            tr.dataset.ruleStatus = nextStatus;
            const pill = tr.querySelector('.nv-mpr-spill');
            if (pill) {
                pill.textContent = nextStatus;
                pill.className = 'nv-pill nv-mpr-spill ' + (isActive ? 'is-good' : 'is-warn');
            }
            btn.textContent = isActive ? 'Pause' : 'Activate';

            window.nvMerchantApi?.dispatch('pricing.toggle_rule', {
                id,
                name,
                status: nextStatus,
            });
            window.nvToast?.(`Rule ${id} is now ${nextStatus}.`, isActive ? 'good' : 'warn');
        });
    }
})();
</script>
