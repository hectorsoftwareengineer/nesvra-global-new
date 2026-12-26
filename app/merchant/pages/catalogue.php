<?php

declare(strict_types=1);
/**
 * Merchant Wholesale Catalogue (app/merchant/pages/catalogue.php)
 * - Anchored in USD with live local display & multi-currency wallet FX debit preview
 * - Real global brands with brand badges, category pills, search, pagination, and Quick Order modal
 */

$cats = array_values(array_unique(array_column($nvMerchantCatalogue, 'category')));
$walletOptions = array_values(array_filter($nvMerchantWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
?>
<div class="nv-ov" id="nv-mcat-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mcat-q" placeholder="Search SKU, brand, product or region..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-mcat-mode" class="nv-mkt-sort" style="height:38px" aria-label="Filter by fulfilment mode">
                    <option value="all">All delivery modes</option>
                    <option value="instant api">Instant API</option>
                    <option value="code vault">Code Vault</option>
                </select>
                <a href="index.php?page=bulk-orders" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Bulk order
                </a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Catalogue category filter">
            <button type="button" class="nv-mkt-tab is-active" data-mcat-cat="all" role="tab" aria-selected="true">
                All <span class="nv-mkt-tab__n"><?= count($nvMerchantCatalogue) ?></span>
            </button>
            <?php foreach ($cats as $cat):
                $cnt = count(array_filter($nvMerchantCatalogue, static fn($i) => $i['category'] === $cat));
                $slug = strtolower($cat);
            ?>
                <button type="button" class="nv-mkt-tab" data-mcat-cat="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" role="tab" aria-selected="false">
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mcat-table">
                <thead>
                    <tr>
                        <th>Product &amp; SKU</th>
                        <th>Category</th>
                        <th>Region</th>
                        <th>Fulfilment</th>
                        <th class="is-num">Wholesale buy</th>
                        <th class="is-num">Retail</th>
                        <th class="is-num">Margin</th>
                        <th>Status</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantCatalogue as $item):
                        $stCls = $item['status'] === 'Active' ? 'is-good' : 'is-warn';
                        $searchStr = strtolower($item['sku'] . ' ' . $item['name'] . ' ' . $item['brand'] . ' ' . $item['category'] . ' ' . $item['region']);
                    ?>
                        <tr data-cat="<?= htmlspecialchars(strtolower($item['category']), ENT_QUOTES, 'UTF-8') ?>"
                            data-mode="<?= htmlspecialchars(strtolower($item['stock_mode']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Product">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($item['brand'], 36) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?> · Min <?= (int) $item['min_qty'] ?> units</small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Region"><?= htmlspecialchars($item['region'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Fulfilment"><span class="nv-muted"><?= htmlspecialchars($item['stock_mode'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Wholesale buy" class="is-num"><strong><?= nv_fmt_usd((float) $item['wholesale_usd']) ?></strong></td>
                            <td data-label="Retail" class="is-num"><span class="nv-muted"><?= nv_fmt_usd((float) $item['retail_usd']) ?></span></td>
                            <td data-label="Margin" class="is-num"><strong style="color:#0A8F5E">+<?= number_format((float) $item['margin_pct'], 1) ?>%</strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $stCls ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num">
                                <button type="button"
                                    class="nv-pbtn nv-pbtn--add"
                                    style="height:32px;padding:0 12px;font-size:12px"
                                    data-mcat-order
                                    data-sku="<?= htmlspecialchars($item['sku'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-name="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-price="<?= number_format((float) $item['wholesale_usd'], 2, '.', '') ?>"
                                    data-retail="<?= number_format((float) $item['retail_usd'], 2, '.', '') ?>"
                                    data-min="<?= (int) $item['min_qty'] ?>">
                                    Quick order
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-mcat-empty" hidden>
            <strong>No catalogue items match your filter</strong>
            <span>Try clearing your search or switching category pills.</span>
        </div>

        <div class="nv-tablefoot" id="nv-mcat-foot">
            <span class="nv-tablefoot__info" id="nv-mcat-info">Showing 1-10 of <?= count($nvMerchantCatalogue) ?> items</span>
            <div class="nv-pager" id="nv-mcat-pager"></div>
        </div>
    </section>
</div>

<!-- Quick Wholesale Order Modal -->
<div class="nv-modal" id="nv-mcat-modal" hidden>
    <div class="nv-modal__backdrop" data-mcat-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mcat-mtitle" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close quick order" data-mcat-close>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat" id="nv-mcat-msku">SKU</span>
        <h3 class="nv-modal__title" id="nv-mcat-mtitle">Wholesale quick order</h3>

        <form id="nv-mcat-form" style="margin-top:14px;display:flex;flex-direction:column;gap:14px">
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-mcat-qty">Quantity</label>
                    <input type="number" id="nv-mcat-qty" class="nv-input" min="1" value="10" required>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mcat-wallet">Pay from wallet</label>
                    <select id="nv-mcat-wallet" class="nv-input">
                        <?php foreach ($walletOptions as $w): ?>
                            <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rate="<?= (float) ($w['rate'] ?? 1.0) ?>"
                                    data-symbol="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) ($w['amount'] ?? 0), $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="nv-field__label" for="nv-mcat-dest">Delivery email or API webhook target</label>
                <input type="text" id="nv-mcat-dest" class="nv-input" value="fulfil@brightpath.example" required>
            </div>

            <div class="nv-modal__foot" style="background:var(--nv-card-2);padding:14px;border-radius:14px;border:1px solid var(--nv-line)">
                <div>
                    <small style="display:block;color:var(--nv-muted);font-size:12px">Estimated debit</small>
                    <strong id="nv-mcat-total" style="font-size:18px;color:var(--nv-ink)">$0.00</strong>
                    <div id="nv-mcat-fx" style="font-size:12px;color:var(--nv-muted);margin-top:2px"></div>
                </div>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Place wholesale order</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const qInput = document.getElementById('nv-mcat-q');
    const modeSel = document.getElementById('nv-mcat-mode');
    const catTabs = Array.from(document.querySelectorAll('[data-mcat-cat]'));
    const rows = Array.from(document.querySelectorAll('#nv-mcat-table tbody tr'));
    const emptyEl = document.getElementById('nv-mcat-empty');
    const infoEl = document.getElementById('nv-mcat-info');
    const pagerEl = document.getElementById('nv-mcat-pager');
    const footEl = document.getElementById('nv-mcat-foot');

    let curCat = 'all';
    let curPage = 1;
    const perPage = 8;

    function applyFilter() {
        const q = (qInput.value || '').trim().toLowerCase();
        const mode = modeSel.value;
        const matched = rows.filter((tr) => {
            const cOk = curCat === 'all' || tr.dataset.cat === curCat;
            const mOk = mode === 'all' || tr.dataset.mode === mode;
            const qOk = !q || (tr.dataset.search || '').includes(q);
            return cOk && mOk && qOk;
        });

        const total = matched.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach((tr) => { tr.hidden = true; });
        matched.slice(start, end).forEach((tr) => { tr.hidden = false; });

        emptyEl.hidden = total > 0;
        footEl.hidden = total === 0;
        if (total > 0) {
            infoEl.textContent = `Showing ${start + 1}-${Math.min(end, total)} of ${total} items`;
            let html = '';
            for (let p = 1; p <= pages; p++) {
                html += `<button type="button" class="nv-pager__btn${p === curPage ? ' is-active' : ''}" data-p="${p}">${p}</button>`;
            }
            pagerEl.innerHTML = html;
            pagerEl.querySelectorAll('[data-p]').forEach((b) => {
                b.addEventListener('click', () => {
                    curPage = parseInt(b.dataset.p, 10) || 1;
                    applyFilter();
                });
            });
        }
    }

    catTabs.forEach((t) => {
        t.addEventListener('click', () => {
            catTabs.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            t.classList.add('is-active');
            t.setAttribute('aria-selected', 'true');
            curCat = t.dataset.mcatCat;
            curPage = 1;
            applyFilter();
        });
    });
    qInput.addEventListener('input', () => { curPage = 1; applyFilter(); });
    modeSel.addEventListener('change', () => { curPage = 1; applyFilter(); });
    applyFilter();

    // Quick order modal
    const modal = document.getElementById('nv-mcat-modal');
    const qtyEl = document.getElementById('nv-mcat-qty');
    const walEl = document.getElementById('nv-mcat-wallet');
    const totEl = document.getElementById('nv-mcat-total');
    const fxEl  = document.getElementById('nv-mcat-fx');
    let unitUsd = 0;

    function recalc() {
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const usdTot = qty * unitUsd;
        const opt = walEl.options[walEl.selectedIndex];
        const cur = opt.value;
        const rate = parseFloat(opt.dataset.rate || '1') || 1;
        const sym = opt.dataset.symbol || '$';
        totEl.textContent = '$' + usdTot.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (cur === 'USD') {
            fxEl.textContent = 'Direct USD wallet debit (0% FX spread)';
        } else {
            const localAmt = usdTot * rate * 1.0045;
            fxEl.textContent = `FX debit preview: ${sym}${localAmt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ${cur} (incl. 0.45% FX spread)`;
        }
    }

    document.querySelectorAll('[data-mcat-order]').forEach((btn) => {
        btn.addEventListener('click', () => {
            unitUsd = parseFloat(btn.dataset.price || '0') || 0;
            document.getElementById('nv-mcat-msku').textContent = btn.dataset.sku;
            document.getElementById('nv-mcat-mtitle').textContent = btn.dataset.name;
            qtyEl.min = btn.dataset.min || '1';
            qtyEl.value = btn.dataset.min || '5';
            recalc();
            modal.hidden = false;
        });
    });

    document.querySelectorAll('[data-mcat-close]').forEach((el) => {
        el.addEventListener('click', () => { modal.hidden = true; });
    });
    qtyEl.addEventListener('input', recalc);
    walEl.addEventListener('change', recalc);

    document.getElementById('nv-mcat-form').addEventListener('submit', (e) => {
        e.preventDefault();
        modal.hidden = true;
        if (typeof window.nvToast === 'function') {
            window.nvToast('Wholesale order queued for instant fulfilment.');
        }
    });
})();
</script>
