<?php

declare(strict_types=1);
/**
 * Customer Dashboard Marketplace (app/dashboard/pages/marketplace.php)
 * Real recognizable brand products matching app/gift-cards.php, app/gaming.php & app/software.php,
 * rendered with the exact 3 signature card designs (.gc, .gm-card, .sw-ticket), real brand colors & logos,
 * and cart icon on every Add button.
 */

require_once dirname(__DIR__) . '/partials/catalog-data.php';
$nvProducts = nv_get_catalog_products();

$catCounts = [
    'all'              => count($nvProducts),
    'gift-cards'       => 0,
    'gaming'           => 0,
    'digital-products' => 0,
];
foreach ($nvProducts as $p) {
    if (isset($catCounts[$p['division']])) {
        $catCounts[$p['division']]++;
    }
}

$cartIcon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec = (int) ($nvCurMeta['decimals'] ?? 2);
?>

<div class="nv-mkt" id="nv-mkt">

    <!-- Filter & Search Toolbar -->
    <div class="nv-mkt-bar">
        <div class="nv-mkt-search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="search" id="nv-mkt-q" placeholder="Search Amazon, Netflix, Steam, NordVPN, Figma..." autocomplete="off">
        </div>

        <div class="nv-mkt-right">
            <span class="nv-mkt-count"><b id="nv-mkt-count"><?= count($nvProducts) ?></b> products</span>
            <label class="nv-mkt-sort-wrap">
                <select id="nv-mkt-sort" class="nv-mkt-sort" aria-label="Sort products">
                    <option value="popular">Popular</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="discount">Biggest discount</option>
                    <option value="newest">Newest</option>
                </select>
            </label>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="nv-mkt-tabs" role="tablist" aria-label="Product categories">
        <button type="button" class="nv-mkt-tab is-active" data-cat="all" role="tab" aria-selected="true">
            All <span><?= $catCounts['all'] ?></span>
        </button>
        <button type="button" class="nv-mkt-tab" data-cat="gift-cards" role="tab" aria-selected="false">
            Gift cards <span><?= $catCounts['gift-cards'] ?></span>
        </button>
        <button type="button" class="nv-mkt-tab" data-cat="gaming" role="tab" aria-selected="false">
            Gaming <span><?= $catCounts['gaming'] ?></span>
        </button>
        <button type="button" class="nv-mkt-tab" data-cat="digital-products" role="tab" aria-selected="false">
            Digital products <span><?= $catCounts['digital-products'] ?></span>
        </button>
    </div>

    <!-- Exact App Product Card Grid -->
    <div class="nv-pgrid" id="nv-pgrid">
        <?php foreach ($nvProducts as $p):
            $div = $p['division'];
            $subLabel = $p['sub'];
            $region = $p['region'];
            $minDenom = (float) min($p['denominations']);
            $priceFrom = (float) $p['price_from'];
            $discount = (int) $p['discount'];
            $c1 = htmlspecialchars($p['colors'][0], ENT_QUOTES, 'UTF-8');
            $c2 = htmlspecialchars($p['colors'][1], ENT_QUOTES, 'UTF-8');
            $logo = htmlspecialchars($p['logo'], ENT_QUOTES, 'UTF-8');
            $payload = htmlspecialchars(json_encode([
                'slug'      => $p['slug'],
                'name'      => $p['name'],
                'brand'     => $p['brand'],
                'division'  => $div,
                'subLabel'  => $subLabel,
                'countries' => $region,
                'colors'    => $p['colors'],
                'logo'      => $p['logo'],
                'denoms'    => $p['denominations'],
                'discount'  => $discount,
                'priceFrom' => $priceFrom,
                'delivery'  => $p['delivery'],
                'estimate'  => $p['delivery_estimate'],
            ]), ENT_QUOTES, 'UTF-8');
            $dataAttrs = sprintf(
                'data-pcard data-slug="%s" data-name="%s" data-cat="%s" data-price="%s" data-pop="%d" data-disc="%d" data-created="%s"',
                htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars(strtolower($p['name'] . ' ' . $p['brand'] . ' ' . $subLabel), ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($div, ENT_QUOTES, 'UTF-8'),
                $priceFrom,
                (int) $p['popularity'],
                $discount,
                htmlspecialchars($p['created'], ENT_QUOTES, 'UTF-8')
            );
        ?>

            <?php if ($div === 'gaming'): ?>
                <!-- GAMING TICKET (.gm-card from app/partials/gaming-card.php) -->
                <div class="gm-wrap" <?= $dataAttrs ?>>
                    <article class="gm-card" style="--accent: <?= $c1 ?>;">
                        <div class="gm-inner">
                            <div class="gm-tile" style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);">
                                <span class="gm-dot-a"></span>
                                <span class="gm-dot-b"></span>
                                <span class="gm-dot-c"></span>

                                <?php if ($discount > 0): ?>
                                    <span class="gm-disc">-<?= $discount ?>%</span>
                                <?php endif; ?>

                                <button type="button" class="nv-wish-btn gm-wish" data-wish="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false" aria-label="Save <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>

                                <img src="<?= $logo ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" class="gm-logo gm-logo-img" loading="lazy">

                                <svg class="gm-buddy" viewBox="0 0 56 40" fill="none" aria-hidden="true">
                                    <g class="gm-bob">
                                        <path d="M10 15C10 8.5 14 5 20.5 5H35.5C42 5 46 8.5 46 15C46 22 48 30 43 34C39.6 36.4 36 33.8 34 30H22C20 33.8 16.4 36.4 13 34C8 30 10 22 10 15Z" fill="#fff7e6"/>
                                        <path d="M15 8.6v3.6M13.2 10.4h3.6" stroke="<?= $c2 ?>" stroke-width="1.4" stroke-linecap="round"/>
                                        <circle cx="41" cy="9.6" r="1.3" fill="<?= $c1 ?>"/>
                                        <circle cx="43.6" cy="13" r="1.3" fill="<?= $c2 ?>" opacity=".7"/>
                                        <ellipse class="gm-eye" cx="22" cy="15" rx="1.7" ry="2.2" fill="#2b2218"/>
                                        <ellipse class="gm-eye" cx="34" cy="15" rx="1.7" ry="2.2" fill="#2b2218"/>
                                        <ellipse cx="17.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75"/>
                                        <ellipse cx="38.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75"/>
                                        <path d="M25.5 19.4c1.2 1.6 3.8 1.6 5 0" stroke="#2b2218" stroke-width="1.4" stroke-linecap="round"/>
                                    </g>
                                    <path class="gm-twinkle" d="M51 3l1 2.5 2.5 1-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1z" fill="#fff"/>
                                </svg>
                            </div>

                            <div class="gm-info">
                                <h3><button type="button" data-quickview="<?= $payload ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></button></h3>
                                <p class="gm-meta"><?= htmlspecialchars($subLabel, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></p>
                                <span class="gm-stock"><i></i>In stock</span>
                            </div>
                        </div>

                        <div class="gm-stub">
                            <div class="gm-price-row">
                                <span>From</span>
                                <div>
                                    <?php if ($discount > 0): ?><s><?= nv_fmt_local($minDenom) ?></s><?php endif; ?>
                                    <b><?= nv_fmt_local($priceFrom) ?></b>
                                </div>
                            </div>
                            <div class="gm-actions">
                                <button type="button" class="gm-btn-ghost" data-quickview="<?= $payload ?>">Details</button>
                                <button type="button" class="gm-btn-add" data-add-item="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" data-add-usd="<?= $priceFrom ?>" data-add-id="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" data-add-cat="Gaming" data-add-region="<?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?>" data-add-logo="<?= $logo ?>" data-add-bg="<?= $c1 ?>">
                                    <?= $cartIcon ?> Add
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

            <?php elseif ($div === 'digital-products'):
                $seed = crc32((string) $p['slug']);
                $rnd = static function () use (&$seed): float {
                    $seed = ($seed * 1664525 + 1013904223) % 4294967296;
                    return $seed / 4294967296;
                };
                $p1 = $rnd() * 6.2832; $p2 = $rnd() * 6.2832; $p3 = $rnd() * 6.2832;
                $rings = [];
                for ($k = 0; $k < 10; $k++) {
                    $base = 10 + $k * 12;
                    $d = '';
                    for ($j = 0; $j < 48; $j++) {
                        $th = $j / 48 * 6.2832;
                        $wob = 0.11 * sin(2 * $th + $p1) + 0.07 * sin(3 * $th + $p2) + 0.045 * sin(5 * $th + $p3);
                        $r = $base * (1 + $wob * (1 + $k * 0.06));
                        $x = 232 + $r * cos($th) * 1.15;
                        $y = 118 + $r * sin($th) * 0.9;
                        $d .= ($j === 0 ? 'M' : 'L') . number_format($x, 1, '.', '') . ' ' . number_format($y, 1, '.', '');
                    }
                    $rings[] = $d . 'Z';
                }
                $bars = ''; $bx = 0; $on = true;
                while ($bx < 100) {
                    $wd = [1, 1, 2, 3][(int) ($rnd() * 4)];
                    if ($bx + $wd > 100) $wd = 100 - $bx;
                    if ($on) $bars .= 'M' . $bx . ' 0h' . $wd . 'v30h-' . $wd . 'z';
                    $bx += $wd; $on = !$on;
                }
            ?>
                <!-- SOFTWARE LICENSE TICKET (.sw-ticket from app/partials/software-card.php) -->
                <div class="sw-wrap" <?= $dataAttrs ?>>
                    <article class="sw-ticket" style="--c1: <?= $c1 ?>; --c2: <?= $c2 ?>;">
                        <div class="sw-top">
                            <div class="sw-block" style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);">
                                <svg class="sw-contour" viewBox="0 0 300 150" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
                                    <?php foreach ($rings as $k => $ringPath): ?>
                                        <path class="<?= $k % 2 === 0 ? 'sw-ring-a' : 'sw-ring-b' ?>" d="<?= $ringPath ?>"/>
                                    <?php endforeach; ?>
                                </svg>
                                <div class="sw-block-head">
                                    <img src="<?= $logo ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" class="sw-logo-img" loading="lazy">
                                    <div class="sw-head-actions">
                                        <?php if ($discount > 0): ?><span class="sw-disc">-<?= $discount ?>%</span><?php endif; ?>
                                        <button type="button" class="nv-wish-btn sw-wish" data-wish="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false" aria-label="Save <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="sw-info">
                                <h3><button type="button" data-quickview="<?= $payload ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></button></h3>
                                <p class="sw-meta"><?= htmlspecialchars($subLabel, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>

                        <div class="sw-stub">
                            <div class="sw-stub-row">
                                <div class="sw-barcode">
                                    <svg viewBox="0 0 100 30" width="96" height="26" fill="currentColor" aria-hidden="true"><path d="<?= $bars ?>"/></svg>
                                    <span class="sw-scan" aria-hidden="true"></span>
                                </div>
                                <div class="sw-price">
                                    <?php if ($discount > 0): ?><s><?= nv_fmt_local($minDenom) ?></s><?php endif; ?>
                                    <b><?= nv_fmt_local($priceFrom) ?></b>
                                </div>
                            </div>
                            <div class="sw-actions">
                                <button type="button" class="sw-btn-ghost" data-quickview="<?= $payload ?>">Details</button>
                                <button type="button" class="sw-btn-add" data-add-item="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" data-add-usd="<?= $priceFrom ?>" data-add-id="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" data-add-cat="Software" data-add-region="<?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?>" data-add-logo="<?= $logo ?>" data-add-bg="<?= $c1 ?>">
                                    <?= $cartIcon ?> Add
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

            <?php else: ?>
                <!-- FULL-BLEED 3D GIFT CARD (.gc from app/partials/gift-card.php) -->
                <div class="gc-wrap" <?= $dataAttrs ?>>
                    <article class="gc" style="--c1: <?= $c1 ?>; --c2: <?= $c2 ?>;">
                        <div class="gc-ring gc-ring--lg" aria-hidden="true"></div>
                        <div class="gc-ring gc-ring--sm" aria-hidden="true"></div>

                        <div class="gc-content gc-top">
                            <div class="gc-art">
                                <?php if ($discount > 0): ?>
                                    <span class="gc-disc">-<?= $discount ?>%</span>
                                <?php endif; ?>

                                <button type="button" class="nv-wish-btn gc-wish" data-wish="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false" aria-label="Save <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>

                                <img src="<?= $logo ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" class="gc-logo-img" loading="lazy">
                            </div>

                            <div class="gc-meta-block">
                                <p class="gc-eyebrow">Gift Card</p>
                                <h3><button type="button" data-quickview="<?= $payload ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></button></h3>
                                <p class="gc-meta"><?= htmlspecialchars($subLabel, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>

                        <div class="gc-content gc-foot">
                            <div class="gc-price-row">
                                <span>From</span>
                                <div>
                                    <?php if ($discount > 0): ?><s><?= nv_fmt_local($minDenom) ?></s><?php endif; ?>
                                    <b><?= nv_fmt_local($priceFrom) ?></b>
                                </div>
                            </div>
                            <div class="gc-actions">
                                <button type="button" class="gc-btn-ghost" data-quickview="<?= $payload ?>">Details</button>
                                <button type="button" class="gc-btn-add" data-add-item="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" data-add-usd="<?= $priceFrom ?>" data-add-id="<?= htmlspecialchars($p['slug'], ENT_QUOTES, 'UTF-8') ?>" data-add-cat="Gift cards" data-add-region="<?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?>" data-add-logo="<?= $logo ?>" data-add-bg="<?= $c1 ?>">
                                    <?= $cartIcon ?> Add
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endif; ?>

        <?php endforeach; ?>
    </div>

    <!-- Empty Filter State -->
    <div class="nv-empty" id="nv-mkt-empty" hidden>
        <span class="nv-empty__icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
        <b>No matching products</b>
        <p>Try another brand name or switch back to all categories.</p>
        <button type="button" class="nv-link-pill" id="nv-mkt-clear" style="margin-top:8px">Clear filters</button>
    </div>

    <!-- Pagination Bar (8/page desktop, 6/page tablet & mobile) -->
    <nav class="nv-pager" id="nv-pager" aria-label="Marketplace pagination" hidden>
        <span class="nv-pager__info" id="nv-pager-info"></span>
        <div class="nv-pager__btns" id="nv-pager-btns"></div>
    </nav>

</div>

<!-- Quick View / Denomination Modal (Matches each origin card style + real brand logo) -->
<div class="nv-qmodal" id="nv-qmodal" aria-hidden="true">
    <div class="nv-qmodal__box" id="nv-qm-box" role="dialog" aria-modal="true" aria-labelledby="nv-qm-title">
        <button type="button" class="nv-qmodal__close" id="nv-qm-close" aria-label="Close">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-qmodal__art" id="nv-qm-art">
            <div class="nv-qm-deco nv-qm-deco--rings" aria-hidden="true"><span></span><span></span></div>
            <div class="nv-qm-deco nv-qm-deco--dots" aria-hidden="true"><i></i><i></i><i></i></div>
            <svg class="nv-qm-contour" id="nv-qm-contour" viewBox="0 0 460 162" preserveAspectRatio="xMaxYMid slice" aria-hidden="true"></svg>
            <img id="nv-qm-logo" src="" alt="" class="nv-qm-logo">
            <span class="nv-qm-badge" id="nv-qm-badge">Gift Card</span>
        </div>

        <div class="nv-qmodal__body">
            <span class="nv-qmodal__eyebrow" id="nv-qm-meta">Category &middot; Global</span>
            <h2 id="nv-qm-title">Product name</h2>
            <p class="nv-qmodal__desc" id="nv-qm-delivery"></p>

            <div class="nv-qmodal__label">Choose value</div>
            <div class="nv-qmodal__denoms" id="nv-qm-denoms"></div>

            <div class="nv-qmodal__foot">
                <div>
                    <small>Total</small>
                    <b id="nv-qm-total"><?= htmlspecialchars(nv_fmt_local(0), ENT_QUOTES, 'UTF-8') ?></b>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-qm-add" style="height:44px;padding:0 22px">
                    <?= $cartIcon ?> Add to cart
                </button>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rate = <?= json_encode($curRate) ?>;
    const sym = <?= json_encode($curSym) ?>;
    const dec = <?= json_encode($curDec) ?>;
    const activeCur = <?= json_encode($nvActiveCur) ?>;

    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

    const grid = document.getElementById('nv-pgrid');
    const cards = Array.from(grid.querySelectorAll('[data-pcard]'));
    const qInput = document.getElementById('nv-mkt-q');
    const sortSel = document.getElementById('nv-mkt-sort');
    const countEl = document.getElementById('nv-mkt-count');
    const emptyEl = document.getElementById('nv-mkt-empty');
    const pagerEl = document.getElementById('nv-pager');
    const pagerInfo = document.getElementById('nv-pager-info');
    const pagerBtns = document.getElementById('nv-pager-btns');
    const tabs = Array.from(document.querySelectorAll('.nv-mkt-tab'));
    const clearBtn = document.getElementById('nv-mkt-clear');
    let curCat = 'all';
    let curPage = 1;

    const getPerPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function renderPager(total, pages) {
        if (total === 0 || pages <= 1) {
            pagerEl.hidden = true;
            return;
        }
        const per = getPerPage();
        const start = (curPage - 1) * per + 1;
        const end = Math.min(total, curPage * per);
        pagerInfo.innerHTML = `Showing <b>${start}–${end}</b> of <b>${total}</b> products`;
        pagerBtns.innerHTML = '';

        const prev = document.createElement('button');
        prev.type = 'button';
        prev.className = 'nv-pg';
        prev.textContent = 'Prev';
        prev.disabled = curPage <= 1;
        prev.addEventListener('click', () => goPage(curPage - 1));
        pagerBtns.appendChild(prev);

        for (let i = 1; i <= pages; i++) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-pg' + (i === curPage ? ' is-active' : '');
            b.textContent = String(i);
            b.addEventListener('click', () => goPage(i));
            pagerBtns.appendChild(b);
        }

        const next = document.createElement('button');
        next.type = 'button';
        next.className = 'nv-pg';
        next.textContent = 'Next';
        next.disabled = curPage >= pages;
        next.addEventListener('click', () => goPage(curPage + 1));
        pagerBtns.appendChild(next);

        pagerEl.hidden = false;
    }

    function goPage(p) {
        curPage = p;
        applyFilter(false);
        document.getElementById('nv-mkt').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function applyFilter(resetPage = true) {
        if (resetPage) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const sort = sortSel.value;
        const matched = cards.filter((c) => (curCat === 'all' || c.dataset.cat === curCat) && (!q || c.dataset.name.includes(q)));

        matched.sort((a, b) => {
            if (sort === 'price-asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (sort === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (sort === 'discount') return parseInt(b.dataset.disc, 10) - parseInt(a.dataset.disc, 10);
            if (sort === 'newest') return (b.dataset.created || '').localeCompare(a.dataset.created || '');
            return parseInt(b.dataset.pop, 10) - parseInt(a.dataset.pop, 10);
        });

        const per = getPerPage();
        const pages = Math.max(1, Math.ceil(matched.length / per));
        if (curPage > pages) curPage = pages;
        const startIdx = (curPage - 1) * per;
        const endIdx = startIdx + per;

        cards.forEach((c) => { c.style.display = 'none'; });
        matched.forEach((el, idx) => {
            grid.appendChild(el);
            if (idx >= startIdx && idx < endIdx) {
                el.style.display = '';
            }
        });

        countEl.textContent = String(matched.length);
        emptyEl.hidden = matched.length > 0;
        grid.style.display = matched.length > 0 ? '' : 'none';
        renderPager(matched.length, pages);
    }

    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            curCat = t.dataset.cat || 'all';
            tabs.forEach((x) => {
                x.classList.toggle('is-active', x === t);
                x.setAttribute('aria-selected', x === t ? 'true' : 'false');
            });
            applyFilter(true);
        });
    });
    qInput.addEventListener('input', () => applyFilter(true));
    sortSel.addEventListener('change', () => applyFilter(true));
    window.addEventListener('resize', () => applyFilter(false));
    clearBtn.addEventListener('click', () => {
        qInput.value = '';
        curCat = 'all';
        tabs.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        applyFilter(true);
    });
    applyFilter(true);

    const toast = document.getElementById('nv-toast');
    let toastTimer;
    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    const WISH_KEY = 'nv_wishlist_v1';
    const CART_KEY = 'nv_cart_v1';
    const DIV_CAT = { 'gift-cards': 'Gift cards', 'gaming': 'Gaming', 'digital-products': 'Software' };

    function readList(key) {
        try {
            const parsed = JSON.parse(localStorage.getItem(key) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }
    function writeList(key, val) {
        try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
    }

    function cardMetaFromBtn(btn) {
        const wrap = btn.closest('[data-pcard]');
        const qvBtn = wrap ? wrap.querySelector('[data-quickview]') : null;
        if (qvBtn) {
            try {
                const d = JSON.parse(qvBtn.dataset.quickview);
                return {
                    id: String(d.slug || ''),
                    name: String(d.name || ''),
                    cat: DIV_CAT[d.division] || 'Gift cards',
                    region: String(d.countries || 'Global'),
                    logo: String(d.logo || ''),
                    bg: (Array.isArray(d.colors) && d.colors[0]) ? String(d.colors[0]) : '#061B52',
                    usd: Number(d.priceFrom || 0),
                };
            } catch (e) {}
        }
        return {
            id: String(btn.dataset.addId || btn.dataset.wish || ''),
            name: String(btn.dataset.addItem || ''),
            cat: String(btn.dataset.addCat || 'Gift cards'),
            region: String(btn.dataset.addRegion || 'Global'),
            logo: String(btn.dataset.addLogo || ''),
            bg: String(btn.dataset.addBg || '#061B52'),
            usd: parseFloat(btn.dataset.addUsd || '0') || 0,
        };
    }

    function addToCart(item) {
        if (!item || !item.id) return;
        const cart = readList(CART_KEY);
        const existing = cart.find((x) => x && String(x.id) === String(item.id));
        if (existing) {
            existing.qty = Math.min(20, (Number(existing.qty) || 1) + 1);
            if (item.usd > 0) existing.usd = Number(item.usd);
        } else {
            cart.push({
                id: item.id,
                name: item.name,
                cat: item.cat || 'Gift cards',
                region: item.region || 'Global',
                logo: item.logo || '',
                bg: item.bg || '#061B52',
                usd: Number(item.usd || 0),
                qty: 1,
            });
        }
        writeList(CART_KEY, cart);
        if (window.nvCustomerWallets && typeof window.nvCustomerWallets.syncCartBadge === 'function') {
            window.nvCustomerWallets.syncCartBadge();
        }
        if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
            window.nvCustomerApi.dispatch('catalog.add_cart', {
                id: item.id,
                name: item.name,
                cat: item.cat,
                region: item.region,
                usd: Number(item.usd || 0),
                qty: 1,
            });
        }
    }

    let wishes = readList(WISH_KEY);
    const wishMatch = (entry, id) => {
        if (typeof entry === 'string') return entry === id;
        return entry && String(entry.id || '') === String(id);
    };

    document.querySelectorAll('[data-wish]').forEach((btn) => {
        const slug = btn.dataset.wish;
        const on = wishes.some((x) => wishMatch(x, slug));
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        btn.classList.toggle('is-saved', on);
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const has = wishes.some((x) => wishMatch(x, slug));
            const meta = cardMetaFromBtn(btn);
            if (has) {
                wishes = wishes.filter((x) => !wishMatch(x, slug));
            } else {
                wishes.push({
                    id: slug,
                    name: meta.name,
                    cat: meta.cat,
                    region: meta.region,
                    logo: meta.logo,
                    bg: meta.bg,
                    usd: meta.usd,
                });
            }
            writeList(WISH_KEY, wishes);
            btn.setAttribute('aria-pressed', has ? 'false' : 'true');
            btn.classList.toggle('is-saved', !has);
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                window.nvCustomerApi.dispatch('catalog.toggle_wishlist', {
                    id: slug,
                    saved: !has,
                    item: has ? null : meta,
                });
            }
            showToast(has ? 'Removed from wishlist' : 'Saved to wishlist');
        });
    });

    document.querySelectorAll('[data-add-item]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const usd = parseFloat(btn.dataset.addUsd || '0') || 0;
            const meta = cardMetaFromBtn(btn);
            addToCart({
                id: btn.dataset.addId || meta.id,
                name: btn.dataset.addItem || meta.name,
                cat: btn.dataset.addCat || meta.cat,
                region: btn.dataset.addRegion || meta.region,
                logo: btn.dataset.addLogo || meta.logo,
                bg: btn.dataset.addBg || meta.bg,
                usd,
            });
            showToast(`Added ${btn.dataset.addItem} (${fmtLocal(usd)}) to cart`);
        });
    });

    const modal = document.getElementById('nv-qmodal');
    const qmBox = document.getElementById('nv-qm-box');
    const qmArt = document.getElementById('nv-qm-art');
    const qmContour = document.getElementById('nv-qm-contour');
    const qmLogo = document.getElementById('nv-qm-logo');
    const qmBadge = document.getElementById('nv-qm-badge');
    const qmMeta = document.getElementById('nv-qm-meta');
    const qmTitle = document.getElementById('nv-qm-title');
    const qmDelivery = document.getElementById('nv-qm-delivery');
    const qmDenoms = document.getElementById('nv-qm-denoms');
    const qmTotal = document.getElementById('nv-qm-total');
    const qmAdd = document.getElementById('nv-qm-add');
    const qmClose = document.getElementById('nv-qm-close');
    let qmCurrent = null, qmPrice = 0;

    function openModal(data) {
        qmCurrent = data;
        qmBox.classList.remove('is-gc', 'is-gm', 'is-sw');
        if (data.division === 'gaming') {
            qmBox.classList.add('is-gm');
            qmBadge.textContent = 'Gaming Ticket';
        } else if (data.division === 'digital-products') {
            qmBox.classList.add('is-sw');
            qmBadge.textContent = 'Software Licence';
        } else {
            qmBox.classList.add('is-gc');
            qmBadge.textContent = 'Gift Card';
        }

        qmArt.style.background = `linear-gradient(135deg, ${data.colors[0]}, ${data.colors[1]})`;
        qmBox.style.setProperty('--qm-c1', data.colors[0]);
        qmBox.style.setProperty('--qm-c2', data.colors[1]);

        /* Seeded topographic contour rings for Software Licence modal (.is-sw) */
        if (qmContour) {
            if (data.division === 'digital-products') {
                let s = 2166136261;
                const str = String(data.slug || 'sw');
                for (let i = 0; i < str.length; i++) s = Math.imul(s ^ str.charCodeAt(i), 16777619) >>> 0;
                const rnd = () => { s = (Math.imul(s, 1664525) + 1013904223) >>> 0; return s / 4294967296; };
                const p1 = rnd() * 6.2832, p2 = rnd() * 6.2832, p3 = rnd() * 6.2832;
                let svgHtml = '';
                for (let k = 0; k < 11; k++) {
                    const base = 14 + k * 15;
                    let d = '';
                    for (let j = 0; j < 52; j++) {
                        const th = (j / 52) * 6.2832;
                        const wob = 0.11 * Math.sin(2 * th + p1) + 0.07 * Math.sin(3 * th + p2) + 0.045 * Math.sin(5 * th + p3);
                        const r = base * (1 + wob * (1 + k * 0.05));
                        const x = (355 + r * Math.cos(th) * 1.25).toFixed(1);
                        const y = (128 + r * Math.sin(th) * 0.92).toFixed(1);
                        d += (j === 0 ? 'M' : 'L') + x + ' ' + y;
                    }
                    const cls = k % 2 === 0 ? 'sw-ring-a' : 'sw-ring-b';
                    svgHtml += `<path class="${cls}" d="${d}Z"/>`;
                }
                qmContour.innerHTML = svgHtml;
            } else {
                qmContour.innerHTML = '';
            }
        }

        qmLogo.src = data.logo || '';
        qmLogo.alt = data.brand;
        qmMeta.textContent = `${data.subLabel} · ${data.countries}`;
        qmTitle.textContent = data.name;
        qmDelivery.textContent = `${data.delivery}. ${data.estimate}.`;
        qmDenoms.innerHTML = '';
        const mult = 1 - (data.discount || 0) / 100;
        data.denoms.forEach((d, idx) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-denom' + (idx === 0 ? ' is-active' : '');
            b.textContent = fmtLocal(d);
            b.addEventListener('click', () => {
                qmDenoms.querySelectorAll('.nv-denom').forEach((x) => x.classList.remove('is-active'));
                b.classList.add('is-active');
                qmPrice = d * mult;
                qmTotal.textContent = fmtLocal(qmPrice);
            });
            qmDenoms.appendChild(b);
        });
        qmPrice = data.denoms[0] * mult;
        qmTotal.textContent = fmtLocal(qmPrice);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }
    const closeModal = () => { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); };

    document.querySelectorAll('[data-quickview]').forEach((el) => {
        el.addEventListener('click', () => { try { openModal(JSON.parse(el.dataset.quickview)); } catch (e) {} });
    });
    qmAdd.addEventListener('click', () => {
        if (!qmCurrent) return;
        addToCart({
            id: String(qmCurrent.slug || ''),
            name: String(qmCurrent.name || ''),
            cat: DIV_CAT[qmCurrent.division] || 'Gift cards',
            region: String(qmCurrent.countries || 'Global'),
            logo: String(qmCurrent.logo || ''),
            bg: (Array.isArray(qmCurrent.colors) && qmCurrent.colors[0]) ? String(qmCurrent.colors[0]) : '#061B52',
            usd: Number(qmPrice || 0),
        });
        showToast(`Added ${qmCurrent.name} (${fmtLocal(qmPrice)}) to cart`);
        closeModal();
    });
    qmClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
})();
</script>
