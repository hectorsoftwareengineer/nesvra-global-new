<?php

declare(strict_types=1);
/**
 * Shared Real-Brand Catalogue Module (app/dashboard/partials/catalogue-module.php)
 * Reusable Visual/Table catalogue powered by catalog-data.php with in-dashboard Detail/Order modal
 * and live approval threshold checking for Corporate procurement.
 */
require_once __DIR__ . '/catalog-data.php';

$nvCatCfg = is_array($nvCatCfg ?? null) ? $nvCatCfg : [];
$cmDepts  = is_array($nvCatCfg['departments'] ?? null) ? $nvCatCfg['departments'] : ['General'];
$cmWalls  = is_array($nvCatCfg['wallets'] ?? null) ? $nvCatCfg['wallets'] : [];
$cmWalletRows = [];
foreach ($cmWalls as $cw) {
    $wCode = strtoupper((string) ($cw['code'] ?? 'USD'));
    $wRate = (float) ($cw['rate'] ?? 0);
    if ($wRate <= 0 && function_exists('nv_wallet_to_usd')) {
        $oneUsd = nv_wallet_to_usd(1.0, $wCode);
        $wRate = $oneUsd > 0 ? (1.0 / $oneUsd) : 1.0;
    }
    if ($wRate <= 0) {
        $wRate = 1.0;
    }
    $cmWalletRows[] = [
        'code'     => $wCode,
        'name'     => (string) ($cw['name'] ?? $wCode),
        'symbol'   => (string) ($cw['symbol'] ?? '$'),
        'amount'   => (float) ($cw['amount'] ?? 0),
        'decimals' => (int) ($cw['decimals'] ?? 2),
        'rate'     => $wRate,
    ];
}
$cmDefaultWallet = strtoupper((string) ($nvCatCfg['default_wallet'] ?? ($nvCorpDefaultWallet ?? 'USD')));
if (!empty($cmWalletRows)) {
    $hasDef = false;
    foreach ($cmWalletRows as $cw) {
        if ($cw['code'] === $cmDefaultWallet) {
            $hasDef = true;
            break;
        }
    }
    if (!$hasDef) {
        $cmDefaultWallet = $cmWalletRows[0]['code'];
    }
}
$cmSingle = (float) ($nvCatCfg['single_approval_usd'] ?? 500.0);
$cmDual   = (float) ($nvCatCfg['dual_approval_usd'] ?? 5000.0);
$cmCta    = (string) ($nvCatCfg['cta_label'] ?? 'Submit order request');
$apiRoute = (string) ($nvCatCfg['api_route'] ?? '');

$cmProducts = nv_get_catalog_products();
$cmDivLbl = ['gift-cards' => 'Gift cards', 'gaming' => 'Gaming', 'digital-products' => 'Digital products'];
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$initView = (($_GET['view'] ?? '') === 'table') ? 'table' : 'grid';
?>
<style>
.nv-cmod-toggle { display: inline-flex; padding: 3px; border-radius: 11px; background: var(--nv-card-2); border: 1px solid var(--nv-line); gap: 2px; }
.nv-cmod-toggle button { height: 30px; padding: 0 11px; border-radius: 8px; border: 0; background: transparent; color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-cmod-toggle button.is-active { background: var(--nv-card); color: var(--nv-ink); box-shadow: 0 1px 3px rgba(15,23,42,0.12); }
.nv-cmod-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; padding: 18px 20px 22px; }
@media (max-width: 1180px) { .nv-cmod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-cmod-grid { grid-template-columns: minmax(0, 1fr); padding: 14px; } }
.nv-cmod-card { display: flex; flex-direction: column; border-radius: 18px; overflow: hidden; background: var(--nv-card); border: 1px solid var(--nv-line); transition: transform .16s ease, box-shadow .16s ease; }
.nv-cmod-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px -18px rgba(15,23,42,0.22); }
.nv-cmod-art { position: relative; height: 122px; display: grid; place-items: center; padding: 16px; }
.nv-cmod-art img { max-width: 116px; max-height: 44px; object-fit: contain; filter: drop-shadow(0 6px 14px rgba(0,0,0,0.24)); }
.nv-cmod-pill { position: absolute; top: 10px; left: 10px; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,0.22); color: #fff; font-size: 11px; font-weight: 700; backdrop-filter: blur(8px); }
.nv-cmod-body { flex: 1; display: flex; flex-direction: column; gap: 10px; padding: 14px 16px 16px; }
.nv-cmod-denoms { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
.nv-cmod-denom { height: 34px; padding: 0 13px; border-radius: 10px; border: 1.5px solid var(--nv-line); background: var(--nv-card); color: var(--nv-ink); font-size: 13px; font-weight: 600; cursor: pointer; }
.nv-cmod-denom.is-active { border-color: var(--nv-accent); background: rgba(255,138,0,0.1); color: var(--nv-accent); }
#nv-cmod-modal .nv-modal__close { background: rgba(255,255,255,0.92); color: #111827; z-index: 3; }
.nv-cmod-balwarn { padding: 9px 12px; border-radius: 10px; font-size: 12px; line-height: 1.4; font-variant-numeric: tabular-nums; border: 1px solid var(--nv-line); background: var(--nv-card-2); color: var(--nv-ink-2); }
.nv-cmod-balwarn.is-good { border-color: rgba(10, 143, 94, 0.25); background: rgba(10, 143, 94, 0.06); color: #0A8F5E; }
.nv-cmod-balwarn.is-bad { border-color: rgba(220, 38, 38, 0.30); background: rgba(220, 38, 38, 0.07); color: #DC2626; font-weight: 600; }
#nv-cmod-submit:disabled { opacity: 0.5; cursor: not-allowed; }
</style>

<div class="nv-ov" id="nv-cmod-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-cmod-q" placeholder="Search brand, SKU or product..." autocomplete="off">
            </div>
            <div class="nv-cmod-toggle" role="group" aria-label="View mode">
                <button type="button" class="<?= $initView === 'grid' ? 'is-active' : '' ?>" data-cmod-view="grid">Visual</button>
                <button type="button" class="<?= $initView === 'table' ? 'is-active' : '' ?>" data-cmod-view="table">Table</button>
            </div>
        </div>
        <div class="nv-ord-pills">
            <button type="button" class="nv-mkt-tab is-active" data-cmod-cat="all">All <span><?= count($cmProducts) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-cmod-cat="gift cards">Gift cards</button>
            <button type="button" class="nv-mkt-tab" data-cmod-cat="gaming">Gaming</button>
            <button type="button" class="nv-mkt-tab" data-cmod-cat="digital products">Digital products</button>
        </div>

        <div id="nv-cmod-gridwrap"<?= $initView === 'grid' ? '' : ' hidden' ?>>
            <div class="nv-cmod-grid">
                <?php foreach ($cmProducts as $p):
                    $cat = $cmDivLbl[$p['division']] ?? ucfirst($p['division']);
                    $payload = htmlspecialchars(json_encode([
                        'sku' => $p['sku'], 'name' => $p['name'], 'brand' => $p['brand'], 'cat' => $cat,
                        'region' => $p['region'], 'colors' => $p['colors'], 'logo' => $p['logo'],
                        'denoms' => $p['denominations'], 'discount' => (int) $p['discount'],
                        'delivery' => $p['delivery'], 'estimate' => $p['delivery_estimate'],
                    ]), ENT_QUOTES, 'UTF-8');
                ?>
                    <article class="nv-cmod-card" data-cmod-item data-cat="<?= htmlspecialchars(strtolower($cat), ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($p['sku'] . ' ' . $p['name'] . ' ' . $p['brand']), ENT_QUOTES, 'UTF-8') ?>">
                        <div class="nv-cmod-art" style="background:linear-gradient(135deg, <?= htmlspecialchars($p['colors'][0], ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($p['colors'][1], ENT_QUOTES, 'UTF-8') ?>)">
                            <span class="nv-cmod-pill"><?= htmlspecialchars($p['region'], ENT_QUOTES, 'UTF-8') ?></span>
                            <img src="<?= htmlspecialchars($p['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['brand'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                        </div>
                        <div class="nv-cmod-body">
                            <span class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($cat . ' · ' . $p['sub'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3 style="margin:0;font-size:15.5px;font-weight:700;color:var(--nv-ink)"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:auto;padding-top:8px;border-top:1px dashed var(--nv-line)">
                                <div><small class="nv-muted" style="display:block;font-size:11px">From</small><strong style="font-size:17px"><?= nv_fmt_local((float) $p['price_from']) ?></strong></div>
                                <button type="button" class="nv-pbtn nv-pbtn--add" data-cmod-open="<?= $payload ?>" style="height:36px;padding:0 14px;font-size:12.5px">Details &amp; order</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="nv-cmod-tablewrap"<?= $initView === 'table' ? '' : ' hidden' ?>>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Product</th><th>Category</th><th>Region</th><th class="is-num">From</th><th class="is-num">Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($cmProducts as $p):
                            $cat = $cmDivLbl[$p['division']] ?? ucfirst($p['division']);
                            $payload = htmlspecialchars(json_encode([
                                'sku' => $p['sku'], 'name' => $p['name'], 'brand' => $p['brand'], 'cat' => $cat,
                                'region' => $p['region'], 'colors' => $p['colors'], 'logo' => $p['logo'],
                                'denoms' => $p['denominations'], 'discount' => (int) $p['discount'],
                                'delivery' => $p['delivery'], 'estimate' => $p['delivery_estimate'],
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-cmod-item data-cat="<?= htmlspecialchars(strtolower($cat), ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($p['sku'] . ' ' . $p['name'] . ' ' . $p['brand']), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Product"><div class="nv-ord-item"><?= nv_brand_badge_html($p['brand'], 34) ?><div class="nv-ord-item__meta"><strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></small></div></div></td>
                                <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Region"><?= htmlspecialchars($p['region'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="From" class="is-num"><strong><?= nv_fmt_local((float) $p['price_from']) ?></strong></td>
                                <td data-label="Action" class="is-num"><button type="button" class="nv-pbtn nv-pbtn--add" data-cmod-open="<?= $payload ?>" style="height:32px;padding:0 12px;font-size:12px">Order</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="nv-modal" id="nv-cmod-modal" hidden>
    <div class="nv-modal__backdrop" data-cmod-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:500px;padding:0;overflow:hidden">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cmod-close>&times;</button>
        <div id="nv-cmod-mhero" style="height:120px;display:grid;place-items:center;background:linear-gradient(135deg,#2B5BFF,#061B52);position:relative">
            <img id="nv-cmod-mlogo" src="" alt="" style="max-width:128px;max-height:46px;object-fit:contain">
        </div>
        <div style="padding:18px 22px 22px">
            <span class="nv-modal__cat" id="nv-cmod-msku">SKU</span>
            <h3 class="nv-modal__title" id="nv-cmod-mtitle" style="margin:4px 0 6px">Product</h3>
            <p class="nv-muted" id="nv-cmod-mdesc" style="margin:0;font-size:13px"></p>
            <div style="margin-top:14px"><label class="nv-field__label">Denomination</label><div class="nv-cmod-denoms" id="nv-cmod-denoms"></div></div>
            <form id="nv-cmod-form" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
                <div class="nv-fgrid-2">
                    <div><label class="nv-field__label">Quantity</label><input type="number" id="nv-cmod-qty" class="nv-input" min="1" value="10" required></div>
                    <div><label class="nv-field__label">Department / Cost centre</label><select id="nv-cmod-dept" class="nv-input"><?php foreach ($cmDepts as $d): ?><option><?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
                </div>
                <?php if (!empty($cmWalletRows)): ?>
                    <div>
                        <label class="nv-field__label" for="nv-cmod-wallet">Pay from wallet</label>
                        <select id="nv-cmod-wallet" class="nv-input">
                            <?php foreach ($cmWalletRows as $cw):
                                $cwBal = $cw['symbol'] . number_format((float) $cw['amount'], (int) $cw['decimals']);
                            ?>
                                <option value="<?= htmlspecialchars($cw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $cw['code'] === $cmDefaultWallet ? ' selected' : '' ?>><?= htmlspecialchars($cw['code'] . ' - ' . $cw['name'] . ' (' . $cwBal . ')', ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="nv-cmod-balwarn" class="nv-cmod-balwarn" aria-live="polite"></div>
                <?php endif; ?>
                <div class="nv-modal__foot" style="background:var(--nv-card-2);padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line)">
                    <div>
                        <small style="display:block;color:var(--nv-muted);font-size:11.5px">Total &amp; governance rule</small>
                        <strong id="nv-cmod-tot" style="font-size:17px">$0.00</strong>
                        <div style="margin-top:3px"><span class="nv-pill is-good" id="nv-cmod-rule">Auto-approved</span></div>
                    </div>
                    <button type="submit" id="nv-cmod-submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 16px"><?= htmlspecialchars($cmCta, ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const singleThr = <?= json_encode($cmSingle) ?>, dualThr = <?= json_encode($cmDual) ?>;
    const apiRoute = <?= json_encode($apiRoute) ?>;
    const wallets = <?= json_encode($cmWalletRows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const defaultWallet = <?= json_encode($cmDefaultWallet, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));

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
        if (!wallet) return { debitNative: 0, shortfall: 0, remaining: 0, insufficient: false };
        const dec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
        const rate = Number(wallet.rate) > 0 ? Number(wallet.rate) : 1;
        const debitNative = Number((Number(totalUsd || 0) * rate).toFixed(dec));
        const bal = Number(wallet.amount || 0);
        const shortfall = Number(Math.max(0, debitNative - bal).toFixed(dec));
        const remaining = Number(Math.max(0, bal - debitNative).toFixed(dec));
        return {
            debitNative,
            shortfall,
            remaining,
            insufficient: debitNative > 0 && debitNative > bal + 1e-6,
        };
    }
    function refreshWalletSelect() {
        const sel = document.getElementById('nv-cmod-wallet');
        if (!sel || !wallets.length) return;
        const prev = sel.value || defaultWallet;
        sel.innerHTML = wallets.map((w) => {
            const label = `${w.code} - ${w.name} (${fmtWalletNative(w.amount, w)})`;
            return `<option value="${esc(w.code)}"${w.code === prev ? ' selected' : ''}>${esc(label)}</option>`;
        }).join('');
    }

    const gridW = document.getElementById('nv-cmod-gridwrap'), tabW = document.getElementById('nv-cmod-tablewrap');
    const items = Array.from(document.querySelectorAll('[data-cmod-item]')), qIn = document.getElementById('nv-cmod-q');
    let cat = 'all';
    function filter() {
        const q = (qIn.value || '').trim().toLowerCase();
        items.forEach((el) => { el.hidden = !((cat === 'all' || el.dataset.cat === cat) && (!q || el.dataset.q.includes(q))); });
    }
    document.querySelectorAll('[data-cmod-view]').forEach((b) => b.addEventListener('click', () => {
        const v = b.dataset.cmodView; gridW.hidden = v !== 'grid'; tabW.hidden = v !== 'table';
        document.querySelectorAll('[data-cmod-view]').forEach((x) => x.classList.toggle('is-active', x === b));
    }));
    document.querySelectorAll('[data-cmod-cat]').forEach((b) => b.addEventListener('click', () => {
        cat = b.dataset.cmodCat; document.querySelectorAll('[data-cmod-cat]').forEach((x) => x.classList.toggle('is-active', x === b)); filter();
    }));
    qIn.addEventListener('input', filter);

    const modal = document.getElementById('nv-cmod-modal'), qtyEl = document.getElementById('nv-cmod-qty'), dWrap = document.getElementById('nv-cmod-denoms'), ruleEl = document.getElementById('nv-cmod-rule');
    const walletEl = document.getElementById('nv-cmod-wallet'), balWarnEl = document.getElementById('nv-cmod-balwarn'), submitEl = document.getElementById('nv-cmod-submit');
    let unitUsd = 10, activeProd = null;
    function sync() {
        const tot = Math.max(1, parseInt(qtyEl.value, 10) || 1) * unitUsd;
        document.getElementById('nv-cmod-tot').textContent = fmtLocal(tot);
        if (tot >= dualThr) { ruleEl.textContent = 'Needs 2 approvers'; ruleEl.className = 'nv-pill is-bad'; }
        else if (tot >= singleThr) { ruleEl.textContent = 'Needs 1 approver'; ruleEl.className = 'nv-pill is-warn'; }
        else { ruleEl.textContent = 'Auto-approved'; ruleEl.className = 'nv-pill is-good'; }

        const wallet = getWallet(walletEl ? walletEl.value : defaultWallet);
        if (wallet && balWarnEl) {
            const calc = calcWalletDebit(tot, wallet);
            if (calc.insufficient) {
                balWarnEl.className = 'nv-cmod-balwarn is-bad';
                balWarnEl.textContent = `Insufficient ${wallet.code} balance: debit ${fmtWalletNative(calc.debitNative, wallet)}, available ${fmtWalletNative(wallet.amount, wallet)} (short by ${fmtWalletNative(calc.shortfall, wallet)}).`;
            } else {
                balWarnEl.className = 'nv-cmod-balwarn is-good';
                balWarnEl.textContent = `Wallet debit: ${fmtWalletNative(calc.debitNative, wallet)} | Available: ${fmtWalletNative(wallet.amount, wallet)} | Remaining: ${fmtWalletNative(calc.remaining, wallet)}`;
            }
            if (submitEl) submitEl.disabled = calc.insufficient;
            return { wallet, ...calc };
        }
        if (submitEl) submitEl.disabled = false;
        return { wallet: null, debitNative: 0, shortfall: 0, remaining: 0, insufficient: false };
    }
    document.querySelectorAll('[data-cmod-open]').forEach((btn) => btn.addEventListener('click', () => {
        const d = JSON.parse(btn.dataset.cmodOpen);
        activeProd = d;
        document.getElementById('nv-cmod-mhero').style.background = `linear-gradient(135deg, ${d.colors[0]}, ${d.colors[1]})`;
        document.getElementById('nv-cmod-mlogo').src = d.logo;
        document.getElementById('nv-cmod-msku').textContent = `${d.sku} · ${d.cat} · ${d.region}`;
        document.getElementById('nv-cmod-mtitle').textContent = d.name;
        document.getElementById('nv-cmod-mdesc').textContent = d.delivery;
        dWrap.innerHTML = '';
        (d.denoms || [10]).forEach((face, i) => {
            const p = Number(face) * (1 - Number(d.discount || 0) / 100);
            const b = document.createElement('button'); b.type = 'button'; b.className = 'nv-cmod-denom' + (i === 0 ? ' is-active' : ''); b.textContent = fmtLocal(p);
            b.addEventListener('click', () => { dWrap.querySelectorAll('.nv-cmod-denom').forEach((x) => x.classList.remove('is-active')); b.classList.add('is-active'); unitUsd = p; sync(); });
            dWrap.appendChild(b); if (i === 0) unitUsd = p;
        });
        qtyEl.value = '10'; sync(); modal.hidden = false;
    }));
    qtyEl.addEventListener('input', sync);
    if (walletEl) walletEl.addEventListener('change', sync);
    document.querySelectorAll('[data-cmod-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
    document.getElementById('nv-cmod-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const dept = document.getElementById('nv-cmod-dept').value;
        const walCheck = sync();
        if (walCheck.insufficient && walCheck.wallet) {
            if (window.nvToast) window.nvToast(`Insufficient ${walCheck.wallet.code} wallet balance. Short by ${fmtWalletNative(walCheck.shortfall, walCheck.wallet)}.`, 'warn');
            return;
        }
        const walletCode = walCheck.wallet ? walCheck.wallet.code : defaultWallet;
        const debitNative = walCheck.debitNative;
        const orderPayload = {
            sku: activeProd ? activeProd.sku : '',
            name: activeProd ? activeProd.name : '',
            brand: activeProd ? activeProd.brand : '',
            category: activeProd ? activeProd.cat : '',
            region: activeProd ? activeProd.region : '',
            unit_usd: unitUsd,
            quantity: qty,
            total_usd: qty * unitUsd,
            wallet_code: walletCode,
            debit_native: debitNative,
            department: dept,
            rule: ruleEl.textContent,
        };
        if (apiRoute && window.nvCorpApi && typeof window.nvCorpApi.dispatch === 'function') {
            window.nvCorpApi.dispatch(apiRoute, orderPayload);
        }
        let walNote = '';
        if (walCheck.wallet && ruleEl.textContent === 'Auto-approved') {
            const wDec = Number.isInteger(walCheck.wallet.decimals) ? walCheck.wallet.decimals : 2;
            walCheck.wallet.amount = Math.max(0, Number((walCheck.wallet.amount - debitNative).toFixed(wDec)));
            refreshWalletSelect();
            walNote = ` Debited ${fmtWalletNative(debitNative, walCheck.wallet)} from ${walletCode}.`;
        }
        modal.hidden = true;
        if (window.nvToast) window.nvToast(`Order request submitted for ${dept} (${ruleEl.textContent}).${walNote}`, 'good');
    });
})();
</script>
