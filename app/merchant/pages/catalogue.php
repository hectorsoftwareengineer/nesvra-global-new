<?php

declare(strict_types=1);
/**
 * Merchant Wholesale Catalogue (app/merchant/pages/catalogue.php)
 * - Consumes shared real-brand catalog (app/dashboard/partials/catalog-data.php)
 * - Visual Grid / Wholesale Table view toggle with live display currency via nv_fmt_local()
 * - In-dashboard Product Detail & Wholesale Order Modal with denominations, SLA, and FX debit preview
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/catalog-data.php';

$catalogProducts = nv_get_catalog_products();
$divLabels = [
    'gift-cards'       => 'Gift cards',
    'gaming'           => 'Gaming',
    'digital-products' => 'Digital products',
];

$cats = [];
foreach ($catalogProducts as $cp) {
    $lbl = $divLabels[$cp['division']] ?? ucfirst(str_replace('-', ' ', $cp['division']));
    if (!in_array($lbl, $cats, true)) {
        $cats[] = $lbl;
    }
}
foreach ($nvMerchantCatalogue as $mc) {
    if (!in_array($mc['category'], $cats, true)) {
        $cats[] = $mc['category'];
    }
}

$walletOptions = array_values(array_filter($nvMerchantWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$initView = (($_GET['view'] ?? '') === 'table') ? 'table' : 'grid';
?>
<div class="nv-ov" id="nv-mcat-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mcat-q" placeholder="Search SKU, brand, product or region..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <div class="nv-mcat-toggle" role="group" aria-label="Catalogue view mode">
                    <button type="button" class="nv-mcat-toggle__btn<?= $initView === 'grid' ? ' is-active' : '' ?>" data-mcat-view="grid" aria-pressed="<?= $initView === 'grid' ? 'true' : 'false' ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        Visual
                    </button>
                    <button type="button" class="nv-mcat-toggle__btn<?= $initView === 'table' ? ' is-active' : '' ?>" data-mcat-view="table" aria-pressed="<?= $initView === 'table' ? 'true' : 'false' ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        Table
                    </button>
                </div>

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
                All <span class="nv-mkt-tab__n" id="nv-mcat-allcnt"><?= count($catalogProducts) ?></span>
            </button>
            <?php foreach ($cats as $cat):
                $slug = strtolower($cat);
            ?>
                <button type="button" class="nv-mkt-tab" data-mcat-cat="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" role="tab" aria-selected="false">
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Visual Brand Card Grid (shared catalog-data.php) -->
        <div id="nv-mcat-gridwrap"<?= $initView === 'grid' ? '' : ' hidden' ?>>
            <div class="nv-mcat-grid" id="nv-mcat-grid">
                <?php foreach ($catalogProducts as $p):
                    $catLabel = $divLabels[$p['division']] ?? ucfirst(str_replace('-', ' ', $p['division']));
                    $minDenom = (float) min($p['denominations']);
                    $retailFrom = (float) $p['price_from'];
                    $marginPct = (float) $p['margin_pct'];
                    $wholesaleFrom = round($retailFrom * (1 - $marginPct / 100), 2);
                    $c1 = htmlspecialchars($p['colors'][0], ENT_QUOTES, 'UTF-8');
                    $c2 = htmlspecialchars($p['colors'][1], ENT_QUOTES, 'UTF-8');
                    $logo = htmlspecialchars($p['logo'], ENT_QUOTES, 'UTF-8');
                    $searchStr = strtolower($p['sku'] . ' ' . $p['name'] . ' ' . $p['brand'] . ' ' . $catLabel . ' ' . $p['sub'] . ' ' . $p['region']);
                    $modalPayload = htmlspecialchars(json_encode([
                        'sku'        => $p['sku'],
                        'name'       => $p['name'],
                        'brand'      => $p['brand'],
                        'category'   => $catLabel,
                        'sub'        => $p['sub'],
                        'region'     => $p['region'],
                        'stock_mode' => $p['stock_mode'],
                        'margin_pct' => $marginPct,
                        'min_qty'    => (int) $p['min_qty'],
                        'retail'     => $retailFrom,
                        'wholesale'  => $wholesaleFrom,
                        'denoms'     => $p['denominations'],
                        'colors'     => $p['colors'],
                        'logo'       => $p['logo'],
                        'delivery'   => $p['delivery'],
                        'estimate'   => $p['delivery_estimate'],
                        'discount'   => (int) $p['discount'],
                    ]), ENT_QUOTES, 'UTF-8');
                ?>
                    <article
                        class="nv-mcat-card"
                        data-cat="<?= htmlspecialchars(strtolower($catLabel), ENT_QUOTES, 'UTF-8') ?>"
                        data-mode="<?= htmlspecialchars(strtolower($p['stock_mode']), ENT_QUOTES, 'UTF-8') ?>"
                        data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <div class="nv-mcat-card__art" style="background:linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%)">
                            <span class="nv-mcat-card__margin">+<?= number_format($marginPct, 1) ?>% margin</span>
                            <span class="nv-mcat-card__mode"><?= htmlspecialchars($p['stock_mode'], ENT_QUOTES, 'UTF-8') ?></span>
                            <img src="<?= $logo ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" class="nv-mcat-card__logo" loading="lazy">
                        </div>

                        <div class="nv-mcat-card__body">
                            <div class="nv-mcat-card__top">
                                <span class="nv-mcat-card__meta"><?= htmlspecialchars($p['sub'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($p['region'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="nv-mcat-card__stock"><i></i>In stock</span>
                            </div>
                            <h3 class="nv-mcat-card__title">
                                <button type="button" data-mcat-open="<?= $modalPayload ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></button>
                            </h3>
                            <div class="nv-mcat-card__prices">
                                <div>
                                    <small>Wholesale from</small>
                                    <strong><?= nv_fmt_local($wholesaleFrom) ?></strong>
                                </div>
                                <div style="text-align:right">
                                    <small>Retail from</small>
                                    <span><?= nv_fmt_local($retailFrom) ?></span>
                                </div>
                            </div>
                            <div class="nv-mcat-card__acts">
                                <button type="button" class="nv-btn-ghost" data-mcat-open="<?= $modalPayload ?>">Details</button>
                                <button type="button" class="nv-pbtn nv-pbtn--add" data-mcat-open="<?= $modalPayload ?>">Quick order</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Wholesale SKU Table View -->
        <div id="nv-mcat-tablewrap"<?= $initView === 'table' ? '' : ' hidden' ?>>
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
                            $matchColors = ['#2B5BFF', '#061B52'];
                            $matchLogo = '';
                            $matchDenoms = [];
                            $matchDelivery = 'Instant wholesale digital delivery to your email or webhook endpoint.';
                            $matchEst = 'Usually within 2 minutes after confirmation';
                            foreach ($catalogProducts as $cp) {
                                if (strtolower($cp['brand']) === strtolower($item['brand'])) {
                                    $matchColors = $cp['colors'];
                                    $matchLogo = $cp['logo'];
                                    $matchDelivery = $cp['delivery'];
                                    $matchEst = $cp['delivery_estimate'];
                                    break;
                                }
                            }
                            $rowPayload = htmlspecialchars(json_encode([
                                'sku'        => $item['sku'],
                                'name'       => $item['name'],
                                'brand'      => $item['brand'],
                                'category'   => $item['category'],
                                'sub'        => $item['category'],
                                'region'     => $item['region'],
                                'stock_mode' => $item['stock_mode'],
                                'margin_pct' => (float) $item['margin_pct'],
                                'min_qty'    => (int) $item['min_qty'],
                                'retail'     => (float) $item['retail_usd'],
                                'wholesale'  => (float) $item['wholesale_usd'],
                                'denoms'     => $matchDenoms,
                                'colors'     => $matchColors,
                                'logo'       => $matchLogo,
                                'delivery'   => $matchDelivery,
                                'estimate'   => $matchEst,
                                'discount'   => 0,
                            ]), ENT_QUOTES, 'UTF-8');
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
                                <td data-label="Wholesale buy" class="is-num"><strong><?= nv_fmt_local((float) $item['wholesale_usd']) ?></strong></td>
                                <td data-label="Retail" class="is-num"><span class="nv-muted"><?= nv_fmt_local((float) $item['retail_usd']) ?></span></td>
                                <td data-label="Margin" class="is-num"><strong style="color:#0A8F5E">+<?= number_format((float) $item['margin_pct'], 1) ?>%</strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $stCls ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <button type="button"
                                        class="nv-pbtn nv-pbtn--add"
                                        style="height:32px;padding:0 12px;font-size:12px"
                                        data-mcat-open="<?= $rowPayload ?>">
                                        Quick order
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="nv-table-empty" id="nv-mcat-empty" hidden>
            <strong>No catalogue items match your filter</strong>
            <span>Try clearing your search or switching category pills.</span>
        </div>

        <div class="nv-tablefoot" id="nv-mcat-foot">
            <span class="nv-tablefoot__info" id="nv-mcat-info">Showing 1-10 of <?= count($catalogProducts) ?> items</span>
            <div class="nv-pager" id="nv-mcat-pager"></div>
        </div>
    </section>
</div>

<!-- In-Dashboard Product Detail & Wholesale Order Modal -->
<div class="nv-modal" id="nv-mcat-modal" hidden>
    <div class="nv-modal__backdrop" data-mcat-close></div>
    <div class="nv-modal__dialog nv-mcat-modal__dlg" role="dialog" aria-modal="true" aria-labelledby="nv-mcat-mtitle">
        <button type="button" class="nv-modal__close" aria-label="Close product details" data-mcat-close>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-mcat-modal__hero" id="nv-mcat-mhero">
            <div class="nv-mcat-modal__badges">
                <span class="nv-mcat-card__margin" id="nv-mcat-mmargin">+6.0% margin</span>
                <span class="nv-mcat-card__mode" id="nv-mcat-mmode">Instant API</span>
            </div>
            <img id="nv-mcat-mlogo" src="" alt="" class="nv-mcat-modal__logo">
        </div>

        <div class="nv-mcat-modal__body">
            <span class="nv-modal__cat" id="nv-mcat-msku">SKU &middot; Global</span>
            <h3 class="nv-modal__title" id="nv-mcat-mtitle" style="margin:4px 0 6px">Product name</h3>
            <p class="nv-muted" id="nv-mcat-mdesc" style="margin:0;font-size:13px;line-height:1.45"></p>
            <div class="nv-mcat-modal__sla" id="nv-mcat-msla">Usually within 2 minutes after payment</div>

            <div id="nv-mcat-denomwrap" hidden style="margin-top:14px">
                <label class="nv-field__label">Choose denomination</label>
                <div class="nv-mcat-denoms" id="nv-mcat-denoms"></div>
            </div>

            <div class="nv-mcat-compare">
                <div>
                    <small>Wholesale buy (unit)</small>
                    <strong id="nv-mcat-ubuy">$0.00</strong>
                </div>
                <div>
                    <small>Suggested retail</small>
                    <span id="nv-mcat-uretail">$0.00</span>
                </div>
                <div>
                    <small>Est. profit / unit</small>
                    <b id="nv-mcat-uprofit" style="color:#0A8F5E">+$0.00</b>
                </div>
            </div>

            <form id="nv-mcat-form" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
                <div class="nv-fgrid-2">
                    <div>
                        <label class="nv-field__label" for="nv-mcat-qty">Quantity</label>
                        <input type="number" id="nv-mcat-qty" class="nv-input" min="1" value="5" required>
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
                        <small style="display:block;color:var(--nv-muted);font-size:12px">Estimated total</small>
                        <strong id="nv-mcat-total" style="font-size:18px;color:var(--nv-ink)">$0.00</strong>
                        <div id="nv-mcat-fx" style="font-size:11.5px;color:var(--nv-muted);margin-top:2px"></div>
                    </div>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Place wholesale order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.nv-mcat-toggle {
    display: inline-flex;
    padding: 3px;
    border-radius: 11px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    gap: 2px;
}
.nv-mcat-toggle__btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 30px;
    padding: 0 11px;
    border-radius: 8px;
    border: 0;
    background: transparent;
    color: var(--nv-muted);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color .15s ease, color .15s ease, box-shadow .15s ease;
}
.nv-mcat-toggle__btn.is-active {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
}

.nv-mcat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    padding: 18px 20px 22px;
}
@media (max-width: 1180px) { .nv-mcat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-mcat-grid { grid-template-columns: minmax(0, 1fr); padding: 14px; } }

.nv-mcat-card {
    display: flex;
    flex-direction: column;
    border-radius: 18px;
    overflow: hidden;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
}
.nv-mcat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.25);
    border-color: var(--nv-line-2);
}
.nv-mcat-card__art {
    position: relative;
    height: 128px;
    display: grid;
    place-items: center;
    padding: 16px;
}
.nv-mcat-card__logo {
    max-width: 120px;
    max-height: 46px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.24));
}
.nv-mcat-card__margin,
.nv-mcat-card__mode {
    position: absolute;
    top: 10px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    backdrop-filter: blur(8px);
}
.nv-mcat-card__margin {
    left: 10px;
    background: rgba(10, 143, 94, 0.92);
    color: #fff;
}
.nv-mcat-card__mode {
    right: 10px;
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}
.nv-mcat-card__body {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 14px 16px 16px;
}
.nv-mcat-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
}
.nv-mcat-card__meta { color: var(--nv-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-mcat-card__stock {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #0A8F5E;
    font-weight: 600;
    flex: 0 0 auto;
}
.nv-mcat-card__stock i {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #0A8F5E;
}
.nv-mcat-card__title {
    margin: 0;
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.25;
}
.nv-mcat-card__title button {
    all: unset;
    cursor: pointer;
    color: var(--nv-ink);
}
.nv-mcat-card__title button:hover { color: var(--nv-accent); }
.nv-mcat-card__prices {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 10px;
    padding-top: 8px;
    border-top: 1px dashed var(--nv-line);
}
.nv-mcat-card__prices small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-bottom: 2px;
}
.nv-mcat-card__prices strong {
    font-size: 17px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-mcat-card__prices span {
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-mcat-card__acts {
    display: grid;
    grid-template-columns: 1fr 1.25fr;
    gap: 8px;
    margin-top: auto;
    padding-top: 2px;
}
.nv-mcat-card__acts .nv-btn-ghost,
.nv-mcat-card__acts .nv-pbtn {
    height: 36px;
    padding: 0 12px;
    font-size: 12.5px;
    justify-content: center;
}

/* Detail & Order Modal */
.nv-mcat-modal__dlg {
    max-width: 520px;
    padding: 0 !important;
    overflow: hidden;
}
.nv-mcat-modal__hero {
    position: relative;
    height: 124px;
    display: grid;
    place-items: center;
    padding: 18px;
    background: linear-gradient(135deg, #2B5BFF 0%, #061B52 100%);
}
.nv-mcat-modal__badges {
    position: absolute;
    left: 14px;
    top: 12px;
    display: flex;
    gap: 8px;
}
.nv-mcat-modal__badges .nv-mcat-card__margin,
.nv-mcat-modal__badges .nv-mcat-card__mode {
    position: static;
}
.nv-mcat-modal__logo {
    max-width: 132px;
    max-height: 48px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 6px 14px rgba(0, 0, 0, 0.25));
}
.nv-mcat-modal__body {
    padding: 18px 22px 22px;
}
.nv-mcat-modal__sla {
    margin-top: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #0A8F5E;
    background: rgba(10, 143, 94, 0.1);
    padding: 4px 10px;
    border-radius: 999px;
}
.nv-mcat-denoms {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 6px;
}
.nv-mcat-denom {
    height: 34px;
    padding: 0 13px;
    border-radius: 10px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
}
.nv-mcat-denom.is-active {
    border-color: var(--nv-accent);
    background: rgba(255, 138, 0, 0.1);
    color: var(--nv-accent);
}
.nv-mcat-compare {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-mcat-compare small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-bottom: 2px;
}
.nv-mcat-compare strong,
.nv-mcat-compare span,
.nv-mcat-compare b {
    font-size: 14.5px;
    font-variant-numeric: tabular-nums;
}
.nv-mcat-compare span { color: var(--nv-muted); font-weight: 600; }
#nv-mcat-modal .nv-modal__close {
    background: rgba(255, 255, 255, 0.92);
    color: #111827;
    z-index: 3;
}
</style>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    const qInput    = document.getElementById('nv-mcat-q');
    const modeSel   = document.getElementById('nv-mcat-mode');
    const catTabs   = Array.from(document.querySelectorAll('[data-mcat-cat]'));
    const viewBtns  = Array.from(document.querySelectorAll('[data-mcat-view]'));
    const gridWrap  = document.getElementById('nv-mcat-gridwrap');
    const tableWrap = document.getElementById('nv-mcat-tablewrap');
    const gridItems = Array.from(document.querySelectorAll('#nv-mcat-grid .nv-mcat-card'));
    const tableRows = Array.from(document.querySelectorAll('#nv-mcat-table tbody tr'));
    const allCntEl  = document.getElementById('nv-mcat-allcnt');
    const emptyEl   = document.getElementById('nv-mcat-empty');
    const infoEl    = document.getElementById('nv-mcat-info');
    const pagerEl   = document.getElementById('nv-mcat-pager');
    const footEl    = document.getElementById('nv-mcat-foot');

    let curView = <?= json_encode($initView) ?>;
    let curCat  = 'all';
    let curPage = 1;

    function applyFilter() {
        const q = (qInput.value || '').trim().toLowerCase();
        const mode = modeSel.value;
        const pool = curView === 'grid' ? gridItems : tableRows;
        const perPage = curView === 'grid' ? 9 : 8;

        if (allCntEl) allCntEl.textContent = String(pool.length);

        const matched = pool.filter((el) => {
            const cOk = curCat === 'all' || el.dataset.cat === curCat;
            const mOk = mode === 'all' || el.dataset.mode === mode;
            const qOk = !q || (el.dataset.search || '').includes(q);
            return cOk && mOk && qOk;
        });

        const total = matched.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * perPage;
        const end = start + perPage;

        pool.forEach((el) => { el.hidden = true; });
        matched.slice(start, end).forEach((el) => { el.hidden = false; });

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

    function setView(v) {
        curView = v === 'table' ? 'table' : 'grid';
        gridWrap.hidden = curView !== 'grid';
        tableWrap.hidden = curView !== 'table';
        viewBtns.forEach((b) => {
            const on = b.dataset.mcatView === curView;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        curPage = 1;
        applyFilter();
        try {
            const u = new URL(window.location.href);
            if (curView === 'table') u.searchParams.set('view', 'table');
            else u.searchParams.delete('view');
            window.history.replaceState({}, '', u.toString());
        } catch (err) {}
    }

    viewBtns.forEach((b) => b.addEventListener('click', () => setView(b.dataset.mcatView)));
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

    // Product Detail & Wholesale Order Modal
    const modal     = document.getElementById('nv-mcat-modal');
    const heroEl    = document.getElementById('nv-mcat-mhero');
    const logoEl    = document.getElementById('nv-mcat-mlogo');
    const marginEl  = document.getElementById('nv-mcat-mmargin');
    const modeEl    = document.getElementById('nv-mcat-mmode');
    const skuEl     = document.getElementById('nv-mcat-msku');
    const titleEl   = document.getElementById('nv-mcat-mtitle');
    const descEl    = document.getElementById('nv-mcat-mdesc');
    const slaEl     = document.getElementById('nv-mcat-msla');
    const denomWrap = document.getElementById('nv-mcat-denomwrap');
    const denomsEl  = document.getElementById('nv-mcat-denoms');
    const uBuyEl    = document.getElementById('nv-mcat-ubuy');
    const uRetEl    = document.getElementById('nv-mcat-uretail');
    const uProfEl   = document.getElementById('nv-mcat-uprofit');
    const qtyEl     = document.getElementById('nv-mcat-qty');
    const walEl     = document.getElementById('nv-mcat-wallet');
    const totEl     = document.getElementById('nv-mcat-total');
    const fxEl      = document.getElementById('nv-mcat-fx');

    let unitBuyUsd = 0;
    let unitRetUsd = 0;
    let activeMargin = 0;

    function recalc() {
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const totUsd = qty * unitBuyUsd;
        const opt = walEl.options[walEl.selectedIndex];
        const wCur = opt.value;
        const wRate = parseFloat(opt.dataset.rate || '1') || 1;
        const wSym = opt.dataset.symbol || '$';

        uBuyEl.textContent = fmtLocal(unitBuyUsd);
        uRetEl.textContent = fmtLocal(unitRetUsd);
        uProfEl.textContent = '+' + fmtLocal(Math.max(0, unitRetUsd - unitBuyUsd));
        totEl.textContent = fmtLocal(totUsd);

        if (wCur === 'USD') {
            fxEl.textContent = `Direct USD wallet debit: $${totUsd.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} (0% FX spread)`;
        } else {
            const localAmt = totUsd * wRate * 1.0045;
            fxEl.textContent = `FX debit preview: ${wSym}${localAmt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ${wCur} (incl. 0.45% FX spread)`;
        }
    }

    function openDetail(d) {
        activeMargin = Number(d.margin_pct || 0);
        unitRetUsd = Number(d.retail || 0);
        unitBuyUsd = Number(d.wholesale || 0);

        const c1 = (d.colors && d.colors[0]) || '#2B5BFF';
        const c2 = (d.colors && d.colors[1]) || '#061B52';
        heroEl.style.background = `linear-gradient(135deg, ${c1} 0%, ${c2} 100%)`;
        if (d.logo) {
            logoEl.src = d.logo;
            logoEl.alt = d.brand || d.name || '';
            logoEl.hidden = false;
        } else {
            logoEl.hidden = true;
        }
        marginEl.textContent = `+${activeMargin.toFixed(1)}% margin`;
        modeEl.textContent = d.stock_mode || 'Instant API';
        skuEl.textContent = `${d.sku} · ${d.category} · ${d.region}`;
        titleEl.textContent = d.name || '';
        descEl.textContent = d.delivery || '';
        slaEl.textContent = d.estimate || 'Usually within 2 minutes after payment';

        const denoms = Array.isArray(d.denoms) ? d.denoms : [];
        if (denoms.length > 0) {
            denomWrap.hidden = false;
            denomsEl.innerHTML = '';
            denoms.forEach((face, idx) => {
                const disc = Number(d.discount || 0);
                const retUsd = Number(face) * (1 - disc / 100);
                const buyUsd = retUsd * (1 - activeMargin / 100);
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'nv-mcat-denom' + (idx === 0 ? ' is-active' : '');
                b.textContent = fmtLocal(retUsd);
                b.addEventListener('click', () => {
                    denomsEl.querySelectorAll('.nv-mcat-denom').forEach((x) => x.classList.remove('is-active'));
                    b.classList.add('is-active');
                    unitRetUsd = retUsd;
                    unitBuyUsd = buyUsd;
                    recalc();
                });
                denomsEl.appendChild(b);
                if (idx === 0) {
                    unitRetUsd = retUsd;
                    unitBuyUsd = buyUsd;
                }
            });
        } else {
            denomWrap.hidden = true;
            denomsEl.innerHTML = '';
        }

        qtyEl.min = String(d.min_qty || 1);
        qtyEl.value = String(d.min_qty || 5);
        recalc();
        modal.hidden = false;
    }

    document.querySelectorAll('[data-mcat-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try { openDetail(JSON.parse(btn.dataset.mcatOpen)); } catch (e) {}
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
            window.nvToast(`Wholesale order for ${titleEl.textContent} queued for instant fulfilment.`);
        }
    });
})();
</script>
