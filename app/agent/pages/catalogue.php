<?php

declare(strict_types=1);
/**
 * Agent Catalogue & Margins (app/agent/pages/catalogue.php)
 * Consumes shared catalog-data.php with Visual / Table view toggle, live nv_fmt_local() pricing,
 * Agent buy price, Suggested retail, +Commission %, and in-dashboard Quick Sell Modal (#nv-acat-modal).
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/catalog-data.php';

$catalogProducts = nv_get_catalog_products();
$divLabels = [
    'gift-cards'       => 'Gift cards',
    'gaming'           => 'Gaming',
    'digital-products' => 'Digital products',
];
$walletOptions = array_values(array_filter($nvAgentWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$initView = (($_GET['view'] ?? '') === 'table') ? 'table' : 'grid';
?>

<style>
.nv-acat-toggle { display: inline-flex; padding: 3px; border-radius: 11px; background: var(--nv-card-2); border: 1px solid var(--nv-line); gap: 2px; }
.nv-acat-toggle button { display: inline-flex; align-items: center; gap: 6px; height: 30px; padding: 0 11px; border-radius: 8px; border: 0; background: transparent; color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-acat-toggle button.is-active { background: var(--nv-card); color: var(--nv-ink); box-shadow: 0 1px 3px rgba(15,23,42,0.12); }

.nv-acat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; padding: 18px 20px 22px; }
@media (max-width: 1180px) { .nv-acat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-acat-grid { grid-template-columns: minmax(0, 1fr); padding: 14px; } }

.nv-acat-card { display: flex; flex-direction: column; border-radius: 18px; overflow: hidden; background: var(--nv-card); border: 1px solid var(--nv-line); transition: transform .16s ease, box-shadow .16s ease; }
.nv-acat-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -18px rgba(15,23,42,0.24); }
.nv-acat-art { position: relative; height: 124px; display: grid; place-items: center; padding: 16px; }
.nv-acat-art img { max-width: 116px; max-height: 44px; object-fit: contain; filter: drop-shadow(0 6px 14px rgba(0,0,0,0.24)); }
.nv-acat-badge { position: absolute; top: 10px; left: 10px; padding: 3px 9px; border-radius: 999px; background: rgba(10,143,94,0.92); color: #fff; font-size: 11px; font-weight: 700; }
.nv-acat-body { flex: 1; display: flex; flex-direction: column; gap: 10px; padding: 14px 16px 16px; }
.nv-acat-prices { display: flex; justify-content: space-between; gap: 10px; padding-top: 8px; border-top: 1px dashed var(--nv-line); }
.nv-acat-prices small { display: block; font-size: 11px; color: var(--nv-muted); }
.nv-acat-prices strong { font-size: 16.5px; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-acat-prices span { font-size: 13px; color: var(--nv-muted); font-weight: 600; font-variant-numeric: tabular-nums; }
.nv-acat-denoms { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
.nv-acat-denom { height: 34px; padding: 0 13px; border-radius: 10px; border: 1.5px solid var(--nv-line); background: var(--nv-card); color: var(--nv-ink); font-size: 13px; font-weight: 600; cursor: pointer; }
.nv-acat-denom.is-active { border-color: var(--nv-accent); background: rgba(255,138,0,0.1); color: var(--nv-accent); }
#nv-acat-modal .nv-modal__close { background: rgba(255,255,255,0.92); color: #111827; z-index: 3; }
</style>

<div class="nv-ov" id="nv-acat-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-acat-q" placeholder="Search brand, SKU or product..." autocomplete="off">
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <div class="nv-acat-toggle" role="group" aria-label="View mode">
                    <button type="button" class="<?= $initView === 'grid' ? 'is-active' : '' ?>" data-acat-view="grid">Visual</button>
                    <button type="button" class="<?= $initView === 'table' ? 'is-active' : '' ?>" data-acat-view="table">Table</button>
                </div>
                <a href="index.php?page=sell" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Open POS</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Catalogue categories">
            <button type="button" class="nv-mkt-tab is-active" data-acat-cat="all">All <span><?= count($catalogProducts) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-acat-cat="gift cards">Gift cards</button>
            <button type="button" class="nv-mkt-tab" data-acat-cat="gaming">Gaming</button>
            <button type="button" class="nv-mkt-tab" data-acat-cat="digital products">Digital products</button>
        </div>

        <!-- Visual Grid -->
        <div id="nv-acat-gridwrap"<?= $initView === 'grid' ? '' : ' hidden' ?>>
            <div class="nv-acat-grid" id="nv-acat-grid">
                <?php foreach ($catalogProducts as $p):
                    $catLabel = $divLabels[$p['division']] ?? ucfirst($p['division']);
                    $retUsd = (float) $p['price_from'];
                    $commPct = (float) $p['margin_pct'];
                    $buyUsd = round($retUsd * (1 - $commPct / 100), 2);
                    $c1 = htmlspecialchars($p['colors'][0], ENT_QUOTES, 'UTF-8');
                    $c2 = htmlspecialchars($p['colors'][1], ENT_QUOTES, 'UTF-8');
                    $payload = htmlspecialchars(json_encode([
                        'sku' => $p['sku'], 'name' => $p['name'], 'brand' => $p['brand'],
                        'cat' => $catLabel, 'region' => $p['region'], 'colors' => $p['colors'],
                        'logo' => $p['logo'], 'comm_pct' => $commPct, 'denoms' => $p['denominations'],
                        'delivery' => $p['delivery'], 'estimate' => $p['delivery_estimate'], 'discount' => (int) $p['discount'],
                    ]), ENT_QUOTES, 'UTF-8');
                ?>
                    <article class="nv-acat-card" data-acat-item data-cat="<?= htmlspecialchars(strtolower($catLabel), ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($p['sku'] . ' ' . $p['name'] . ' ' . $p['brand'] . ' ' . $catLabel), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="nv-acat-art" style="background:linear-gradient(135deg, <?= $c1 ?>, <?= $c2 ?>)">
                            <span class="nv-acat-badge">+<?= number_format($commPct, 1) ?>% comm.</span>
                            <img src="<?= htmlspecialchars($p['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                        </div>
                        <div class="nv-acat-body">
                            <span class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($p['sub'] . ' · ' . $p['region'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3 style="margin:0;font-size:15.5px;font-weight:700;color:var(--nv-ink)"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <div class="nv-acat-prices">
                                <div><small>Agent buy</small><strong><?= nv_fmt_local($buyUsd) ?></strong></div>
                                <div style="text-align:right"><small>Suggested retail</small><span><?= nv_fmt_local($retUsd) ?></span></div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:8px;margin-top:auto">
                                <button type="button" class="nv-btn-ghost" data-acat-open="<?= $payload ?>" style="height:36px;justify-content:center">Details</button>
                                <button type="button" class="nv-pbtn nv-pbtn--add" data-acat-open="<?= $payload ?>" style="height:36px;justify-content:center">Quick sell</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table View -->
        <div id="nv-acat-tablewrap"<?= $initView === 'table' ? '' : ' hidden' ?>>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-acat-table">
                    <thead>
                        <tr>
                            <th>Product &amp; SKU</th>
                            <th>Category</th>
                            <th>Region</th>
                            <th class="is-num">Agent buy</th>
                            <th class="is-num">Retail</th>
                            <th class="is-num">Commission</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($catalogProducts as $p):
                            $catLabel = $divLabels[$p['division']] ?? ucfirst($p['division']);
                            $retUsd = (float) $p['price_from'];
                            $commPct = (float) $p['margin_pct'];
                            $buyUsd = round($retUsd * (1 - $commPct / 100), 2);
                            $payload = htmlspecialchars(json_encode([
                                'sku' => $p['sku'], 'name' => $p['name'], 'brand' => $p['brand'],
                                'cat' => $catLabel, 'region' => $p['region'], 'colors' => $p['colors'],
                                'logo' => $p['logo'], 'comm_pct' => $commPct, 'denoms' => $p['denominations'],
                                'delivery' => $p['delivery'], 'estimate' => $p['delivery_estimate'], 'discount' => (int) $p['discount'],
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-acat-row data-cat="<?= htmlspecialchars(strtolower($catLabel), ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($p['sku'] . ' ' . $p['name'] . ' ' . $p['brand'] . ' ' . $catLabel), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Product">
                                    <div class="nv-ord-item">
                                        <?= nv_brand_badge_html($p['brand'], 34) ?>
                                        <div class="nv-ord-item__meta">
                                            <strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            <small><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($catLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Region"><?= htmlspecialchars($p['region'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Agent buy" class="is-num"><strong><?= nv_fmt_local($buyUsd) ?></strong></td>
                                <td data-label="Retail" class="is-num"><span class="nv-muted"><?= nv_fmt_local($retUsd) ?></span></td>
                                <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+<?= number_format($commPct, 1) ?>%</strong></td>
                                <td data-label="Action" class="is-num">
                                    <button type="button" class="nv-pbtn nv-pbtn--add" data-acat-open="<?= $payload ?>" style="height:32px;padding:0 12px;font-size:12px">Quick sell</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- In-Dashboard Product Detail & Quick Sell Modal -->
<div class="nv-modal" id="nv-acat-modal" hidden>
    <div class="nv-modal__backdrop" data-acat-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-acat-mtitle" style="max-width:500px;padding:0;overflow:hidden">
        <button type="button" class="nv-modal__close" aria-label="Close quick sell modal" data-acat-close>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div id="nv-acat-mhero" style="height:120px;display:grid;place-items:center;background:linear-gradient(135deg,#2B5BFF,#061B52);position:relative">
            <span class="nv-acat-badge" id="nv-acat-mcomm">+5.0% comm.</span>
            <img id="nv-acat-mlogo" src="" alt="" style="max-width:128px;max-height:46px;object-fit:contain">
        </div>
        <div style="padding:18px 22px 22px">
            <span class="nv-modal__cat" id="nv-acat-msku">SKU</span>
            <h3 class="nv-modal__title" id="nv-acat-mtitle" style="margin:4px 0 6px">Product</h3>
            <p class="nv-muted" id="nv-acat-mdesc" style="margin:0;font-size:13px"></p>

            <div style="margin-top:14px">
                <label class="nv-field__label">Choose denomination</label>
                <div class="nv-acat-denoms" id="nv-acat-denoms"></div>
            </div>

            <form id="nv-acat-form" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
                <div class="nv-fgrid-2">
                    <div>
                        <label class="nv-field__label" for="nv-acat-qty">Quantity</label>
                        <input type="number" id="nv-acat-qty" class="nv-input" min="1" value="1" required>
                    </div>
                    <div>
                        <label class="nv-field__label" for="nv-acat-wallet">Float wallet</label>
                        <select id="nv-acat-wallet" class="nv-input">
                            <?php foreach ($walletOptions as $w): ?>
                                <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-acat-dest">Customer email or phone</label>
                    <input type="text" id="nv-acat-dest" class="nv-input" placeholder="customer@example.com" required>
                </div>
                <div class="nv-modal__foot" style="background:var(--nv-card-2);padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line)">
                    <div>
                        <small style="display:block;color:var(--nv-muted);font-size:11.5px">Float debit / Commission</small>
                        <strong id="nv-acat-total" style="font-size:17px;color:var(--nv-ink)">$0.00</strong>
                        <div id="nv-acat-earn" style="font-size:12px;color:#0A8F5E;font-weight:600">+$0.00 earned</div>
                    </div>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 16px">Complete counter sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    const gridWrap = document.getElementById('nv-acat-gridwrap');
    const tableWrap = document.getElementById('nv-acat-tablewrap');
    const items = Array.from(document.querySelectorAll('[data-acat-item]'));
    const rows = Array.from(document.querySelectorAll('[data-acat-row]'));
    const qInput = document.getElementById('nv-acat-q');
    let curCat = 'all';

    function filter() {
        const q = (qInput.value || '').trim().toLowerCase();
        [...items, ...rows].forEach((el) => {
            const ok = (curCat === 'all' || el.dataset.cat === curCat) && (!q || el.dataset.q.includes(q));
            el.hidden = !ok;
        });
    }
    document.querySelectorAll('[data-acat-view]').forEach((b) => b.addEventListener('click', () => {
        const v = b.dataset.acatView;
        gridWrap.hidden = v !== 'grid';
        tableWrap.hidden = v !== 'table';
        document.querySelectorAll('[data-acat-view]').forEach((x) => x.classList.toggle('is-active', x === b));
    }));
    document.querySelectorAll('[data-acat-cat]').forEach((b) => b.addEventListener('click', () => {
        curCat = b.dataset.acatCat;
        document.querySelectorAll('[data-acat-cat]').forEach((x) => x.classList.toggle('is-active', x === b));
        filter();
    }));
    qInput.addEventListener('input', filter);

    const modal = document.getElementById('nv-acat-modal');
    const qtyEl = document.getElementById('nv-acat-qty');
    const denomsEl = document.getElementById('nv-acat-denoms');
    let activeRet = 10, activeCommPct = 5;

    function recalc() {
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const totRet = qty * activeRet;
        const earn = totRet * (activeCommPct / 100);
        document.getElementById('nv-acat-total').textContent = fmtLocal(totRet - earn);
        document.getElementById('nv-acat-earn').textContent = `+${fmtLocal(earn)} commission earned`;
    }
    document.querySelectorAll('[data-acat-open]').forEach((btn) => btn.addEventListener('click', () => {
        try {
            const d = JSON.parse(btn.dataset.acatOpen);
            activeCommPct = Number(d.comm_pct || 5);
            document.getElementById('nv-acat-mhero').style.background = `linear-gradient(135deg, ${d.colors[0]}, ${d.colors[1]})`;
            document.getElementById('nv-acat-mlogo').src = d.logo;
            document.getElementById('nv-acat-mcomm').textContent = `+${activeCommPct.toFixed(1)}% comm.`;
            document.getElementById('nv-acat-msku').textContent = `${d.sku} · ${d.cat} · ${d.region}`;
            document.getElementById('nv-acat-mtitle').textContent = d.name;
            document.getElementById('nv-acat-mdesc').textContent = d.delivery;
            denomsEl.innerHTML = '';
            (d.denoms || [10]).forEach((face, i) => {
                const ret = Number(face) * (1 - Number(d.discount || 0) / 100);
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'nv-acat-denom' + (i === 0 ? ' is-active' : '');
                b.textContent = fmtLocal(ret);
                b.addEventListener('click', () => {
                    denomsEl.querySelectorAll('.nv-acat-denom').forEach((x) => x.classList.remove('is-active'));
                    b.classList.add('is-active');
                    activeRet = ret; recalc();
                });
                denomsEl.appendChild(b);
                if (i === 0) activeRet = ret;
            });
            qtyEl.value = '1';
            recalc();
            modal.hidden = false;
        } catch (e) {}
    }));
    qtyEl.addEventListener('input', recalc);
    document.querySelectorAll('[data-acat-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
    document.getElementById('nv-acat-form').addEventListener('submit', (e) => {
        e.preventDefault();
        modal.hidden = true;
        if (window.nvToast) window.nvToast(`Counter sale for ${document.getElementById('nv-acat-mtitle').textContent} completed.`);
    });
})();
</script>
