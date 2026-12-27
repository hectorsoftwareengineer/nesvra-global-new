<?php

declare(strict_types=1);
/**
 * Agent Catalogue & Margins (app/agent/pages/catalogue.php)
 * Hydrated from unified $nvAgentCatalogue (gift cards, gaming, digital products,
 * home-country airtime & data, travel eSIMs, and bill payments).
 */
$catalogProducts = isset($nvAgentCatalogue) && is_array($nvAgentCatalogue) ? $nvAgentCatalogue : [];
$catOrder = [
    'Gift cards',
    'Gaming',
    'Digital products',
    'Airtime & data',
    'Travel eSIM',
    'Bill payments',
];
$catCounts = [];
foreach ($catalogProducts as $p) {
    $cat = (string) ($p['category'] ?? 'Gift cards');
    $catCounts[$cat] = ($catCounts[$cat] ?? 0) + 1;
}
$allCats = $catOrder;
foreach (array_keys($catCounts) as $cName) {
    if (!in_array($cName, $allCats, true)) {
        $allCats[] = $cName;
    }
}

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

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$initView = (($_GET['view'] ?? '') === 'table') ? 'table' : 'grid';
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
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
.nv-acat-mono { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; background: rgba(255,255,255,0.2); color: #fff; font-size: 18px; font-weight: 800; letter-spacing: .04em; border: 1px solid rgba(255,255,255,0.3); }
.nv-acat-badge { position: absolute; top: 10px; left: 10px; padding: 3px 9px; border-radius: 999px; background: rgba(10,143,94,0.92); color: #fff; font-size: 11px; font-weight: 700; }
.nv-acat-body { flex: 1; display: flex; flex-direction: column; gap: 10px; padding: 14px 16px 16px; }
.nv-acat-prices { display: flex; justify-content: space-between; gap: 10px; padding-top: 8px; border-top: 1px dashed var(--nv-line); }
.nv-acat-prices small { display: block; font-size: 11px; color: var(--nv-muted); }
.nv-acat-prices strong { font-size: 16.5px; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-acat-prices span { font-size: 13px; color: var(--nv-muted); font-weight: 600; font-variant-numeric: tabular-nums; }
.nv-acat-denoms { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 6px; }
.nv-acat-denom { height: 34px; padding: 0 13px; border-radius: 10px; border: 1.5px solid var(--nv-line); background: var(--nv-card); color: var(--nv-ink); font-size: 13px; font-weight: 600; cursor: pointer; }
.nv-acat-denom.is-active { border-color: var(--nv-accent); background: rgba(255,138,0,0.1); color: var(--nv-accent); }
.nv-acat-balwarn { padding: 9px 11px; border-radius: 10px; background: rgba(220,38,38,0.08); border: 1px solid rgba(220,38,38,0.3); color: #DC2626; font-size: 12px; font-weight: 600; line-height: 1.4; }
.nv-acat-balwarn[hidden] { display: none !important; }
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
            <?php foreach ($allCats as $cName):
                $cnt = (int) ($catCounts[$cName] ?? 0);
                if ($cnt === 0) continue;
            ?>
                <button type="button" class="nv-mkt-tab" data-acat-cat="<?= $esc(strtolower($cName)) ?>"><?= $esc($cName) ?> <span><?= $cnt ?></span></button>
            <?php endforeach; ?>
        </div>

        <!-- Visual Grid -->
        <div id="nv-acat-gridwrap"<?= $initView === 'grid' ? '' : ' hidden' ?>>
            <div class="nv-acat-grid" id="nv-acat-grid">
                <?php foreach ($catalogProducts as $p):
                    $catLabel = (string) ($p['category'] ?? 'Gift cards');
                    $retUsd = (float) ($p['price_from'] ?? 0);
                    $commPct = (float) ($p['margin_pct'] ?? 4.0);
                    $buyUsd = round($retUsd * (1 - $commPct / 100), 2);
                    $colors = is_array($p['colors'] ?? null) && count($p['colors']) >= 2 ? $p['colors'] : ['#061B52', '#2B5BFF'];
                    $c1 = $esc((string) $colors[0]);
                    $c2 = $esc((string) $colors[1]);
                    $logo = (string) ($p['logo'] ?? '');
                    $mono = (string) ($p['mono'] ?? strtoupper(substr((string) ($p['brand'] ?? 'NV'), 0, 2)));
                    $stockMode = (string) ($p['stock_mode'] ?? 'Instant API');
                    $payload = $esc((string) json_encode([
                        'sku'        => (string) ($p['sku'] ?? ''),
                        'slug'       => (string) ($p['slug'] ?? ''),
                        'name'       => (string) ($p['name'] ?? ''),
                        'brand'      => (string) ($p['brand'] ?? ''),
                        'division'   => (string) ($p['division'] ?? ''),
                        'cat'        => $catLabel,
                        'region'     => (string) ($p['region'] ?? 'Global'),
                        'colors'     => [$colors[0], $colors[1]],
                        'logo'       => $logo,
                        'mono'       => $mono,
                        'comm_pct'   => $commPct,
                        'denoms'     => array_values((array) ($p['denominations'] ?? [$retUsd])),
                        'stock_mode' => $stockMode,
                    ], $jsonFlags));
                ?>
                    <article class="nv-acat-card" data-acat-item data-cat="<?= $esc(strtolower($catLabel)) ?>" data-q="<?= $esc(strtolower(($p['sku'] ?? '') . ' ' . ($p['name'] ?? '') . ' ' . ($p['brand'] ?? '') . ' ' . $catLabel . ' ' . ($p['region'] ?? ''))) ?>">
                        <div class="nv-acat-art" style="background:linear-gradient(135deg, <?= $c1 ?>, <?= $c2 ?>)">
                            <span class="nv-acat-badge">+<?= number_format($commPct, 1) ?>% comm.</span>
                            <?php if ($logo !== ''): ?>
                                <img src="<?= $esc($logo) ?>" alt="<?= $esc((string) ($p['brand'] ?? '')) ?>" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                <span class="nv-acat-mono" hidden><?= $esc($mono) ?></span>
                            <?php else: ?>
                                <span class="nv-acat-mono"><?= $esc($mono) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="nv-acat-body">
                            <span class="nv-muted" style="font-size:11.5px"><?= $esc($catLabel . ' · ' . ($p['region'] ?? 'Global') . ' · ' . $stockMode) ?></span>
                            <h3 style="margin:0;font-size:15.5px;font-weight:700;color:var(--nv-ink)"><?= $esc((string) ($p['name'] ?? '')) ?></h3>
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
                            $catLabel = (string) ($p['category'] ?? 'Gift cards');
                            $retUsd = (float) ($p['price_from'] ?? 0);
                            $commPct = (float) ($p['margin_pct'] ?? 4.0);
                            $buyUsd = round($retUsd * (1 - $commPct / 100), 2);
                            $colors = is_array($p['colors'] ?? null) && count($p['colors']) >= 2 ? $p['colors'] : ['#061B52', '#2B5BFF'];
                            $logo = (string) ($p['logo'] ?? '');
                            $mono = (string) ($p['mono'] ?? strtoupper(substr((string) ($p['brand'] ?? 'NV'), 0, 2)));
                            $stockMode = (string) ($p['stock_mode'] ?? 'Instant API');
                            $payload = $esc((string) json_encode([
                                'sku'        => (string) ($p['sku'] ?? ''),
                                'slug'       => (string) ($p['slug'] ?? ''),
                                'name'       => (string) ($p['name'] ?? ''),
                                'brand'      => (string) ($p['brand'] ?? ''),
                                'division'   => (string) ($p['division'] ?? ''),
                                'cat'        => $catLabel,
                                'region'     => (string) ($p['region'] ?? 'Global'),
                                'colors'     => [$colors[0], $colors[1]],
                                'logo'       => $logo,
                                'mono'       => $mono,
                                'comm_pct'   => $commPct,
                                'denoms'     => array_values((array) ($p['denominations'] ?? [$retUsd])),
                                'stock_mode' => $stockMode,
                            ], $jsonFlags));
                        ?>
                            <tr data-acat-row data-cat="<?= $esc(strtolower($catLabel)) ?>" data-q="<?= $esc(strtolower(($p['sku'] ?? '') . ' ' . ($p['name'] ?? '') . ' ' . ($p['brand'] ?? '') . ' ' . $catLabel . ' ' . ($p['region'] ?? ''))) ?>">
                                <td data-label="Product">
                                    <div class="nv-ord-item">
                                        <?= nv_brand_badge_html((string) ($p['brand'] ?? 'NESVRA'), 34) ?>
                                        <div class="nv-ord-item__meta">
                                            <strong><?= $esc((string) ($p['name'] ?? '')) ?></strong>
                                            <small><?= $esc((string) ($p['sku'] ?? '')) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Category"><span class="nv-muted"><?= $esc($catLabel) ?></span></td>
                                <td data-label="Region"><?= $esc((string) ($p['region'] ?? 'Global')) ?></td>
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
            <span id="nv-acat-mmono" class="nv-acat-mono" hidden>NV</span>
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
                            <?php foreach ($walletState as $w): ?>
                                <option value="<?= $esc($w['code']) ?>"<?= $w['code'] === $defaultWalletCode ? ' selected' : '' ?>>
                                    <?= $esc($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-acat-dest">Customer email, phone, or meter ID</label>
                    <input type="text" id="nv-acat-dest" class="nv-input" placeholder="customer@example.com" required>
                </div>
                <div id="nv-acat-balwarn" class="nv-acat-balwarn" hidden></div>
                <div class="nv-modal__foot" style="background:var(--nv-card-2);padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line)">
                    <div>
                        <small style="display:block;color:var(--nv-muted);font-size:11.5px">Float debit / Commission</small>
                        <strong id="nv-acat-total" style="font-size:17px;color:var(--nv-ink)"><?= nv_fmt_local(0) ?></strong>
                        <div id="nv-acat-natline" style="font-size:11.5px;color:var(--nv-muted);font-weight:600"></div>
                        <div id="nv-acat-earn" style="font-size:12px;color:#0A8F5E;font-weight:600">+<?= nv_fmt_local(0) ?> earned</div>
                    </div>
                    <button type="submit" id="nv-acat-submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 16px">Complete counter sale</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate, $jsonFlags) ?>;
    const curSym  = <?= json_encode($curSym, $jsonFlags) ?>;
    const curDec  = <?= json_encode($curDec, $jsonFlags) ?>;
    const wallets = <?= json_encode($walletState, $jsonFlags) ?>;
    const defaultWalletCode = <?= json_encode($defaultWalletCode, $jsonFlags) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtWallet = (amt, w) => {
        if (!w) return fmtLocal(amt);
        const dec = Number.isInteger(w.decimals) ? w.decimals : 2;
        return String(w.symbol || '') + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };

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
    const walletSel = document.getElementById('nv-acat-wallet');
    const balWarnEl = document.getElementById('nv-acat-balwarn');
    const natLineEl = document.getElementById('nv-acat-natline');
    const submitBtn = document.getElementById('nv-acat-submit');
    const mLogo = document.getElementById('nv-acat-mlogo');
    const mMono = document.getElementById('nv-acat-mmono');

    let activeRet = 10, activeCommPct = 5, activeProduct = null;
    let lastDebitUsd = 0, lastEarnUsd = 0, lastTotalRetUsd = 0;

    function getSelectedWallet() {
        const code = (walletSel && walletSel.value) ? walletSel.value : defaultWalletCode;
        return wallets.find((w) => w.code === code) || wallets[0] || null;
    }
    function syncWalletOptions() {
        if (!walletSel) return;
        Array.from(walletSel.options).forEach((opt) => {
            const w = wallets.find((x) => x.code === opt.value);
            if (w) opt.textContent = `${w.code} (${fmtWallet(w.amount, w)})`;
        });
    }
    function checkBalance() {
        const w = getSelectedWallet();
        const rate = (w && w.rate > 0) ? w.rate : 1;
        const nativeDebit = lastDebitUsd * rate;
        const avail = w ? Number(w.amount || 0) : 0;
        if (natLineEl) {
            natLineEl.textContent = w ? `Wallet debit: ${fmtWallet(nativeDebit, w)} (avail. ${fmtWallet(avail, w)})` : '';
        }
        const insufficient = !w || (nativeDebit > avail + 1e-6);
        if (balWarnEl) {
            if (insufficient) {
                const shortAmt = Math.max(0, nativeDebit - avail);
                balWarnEl.textContent = w
                    ? `Insufficient ${w.code} float balance. Need ${fmtWallet(nativeDebit, w)}, available ${fmtWallet(avail, w)} (short by ${fmtWallet(shortAmt, w)}).`
                    : 'No funded float wallet available.';
                balWarnEl.hidden = false;
            } else {
                balWarnEl.hidden = true;
                balWarnEl.textContent = '';
            }
        }
        if (submitBtn) submitBtn.disabled = insufficient;
        return !insufficient;
    }

    function recalc() {
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const totRet = qty * activeRet;
        const earn = totRet * (activeCommPct / 100);
        const debitUsd = Math.max(0, totRet - earn);
        lastTotalRetUsd = totRet;
        lastEarnUsd = earn;
        lastDebitUsd = debitUsd;
        document.getElementById('nv-acat-total').textContent = fmtLocal(debitUsd);
        document.getElementById('nv-acat-earn').textContent = `+${fmtLocal(earn)} commission earned`;
        checkBalance();
    }

    mLogo.addEventListener('error', () => {
        mLogo.hidden = true;
        mMono.hidden = false;
    });

    document.querySelectorAll('[data-acat-open]').forEach((btn) => btn.addEventListener('click', () => {
        try {
            const d = JSON.parse(btn.dataset.acatOpen);
            activeProduct = d;
            activeCommPct = Number(d.comm_pct || 5);
            const c1 = (d.colors && d.colors[0]) || '#2B5BFF';
            const c2 = (d.colors && d.colors[1]) || '#061B52';
            document.getElementById('nv-acat-mhero').style.background = `linear-gradient(135deg, ${c1}, ${c2})`;
            mMono.textContent = d.mono || 'NV';
            if (d.logo) {
                mLogo.src = d.logo;
                mLogo.alt = d.brand || '';
                mLogo.hidden = false;
                mMono.hidden = true;
            } else {
                mLogo.hidden = true;
                mMono.hidden = false;
            }
            document.getElementById('nv-acat-mcomm').textContent = `+${activeCommPct.toFixed(1)}% comm.`;
            document.getElementById('nv-acat-msku').textContent = `${d.sku} · ${d.cat} · ${d.region}`;
            document.getElementById('nv-acat-mtitle').textContent = d.name;
            document.getElementById('nv-acat-mdesc').textContent = `${d.stock_mode || 'Instant API'} fulfilment for ${d.brand || d.name} (${d.region || 'Global'}).`;
            const destInput = document.getElementById('nv-acat-dest');
            if (destInput) {
                if (d.division === 'telecom') destInput.placeholder = '+234 803 118 4402';
                else if (d.division === 'bills') destInput.placeholder = '04182290118 (meter or account ID)';
                else destInput.placeholder = 'customer@example.com';
            }
            denomsEl.innerHTML = '';
            const denoms = Array.isArray(d.denoms) && d.denoms.length ? d.denoms : [10];
            denoms.forEach((face, i) => {
                const ret = Number(face);
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'nv-acat-denom' + (i === 0 ? ' is-active' : '');
                b.textContent = fmtLocal(ret);
                b.addEventListener('click', () => {
                    denomsEl.querySelectorAll('.nv-acat-denom').forEach((x) => x.classList.remove('is-active'));
                    b.classList.add('is-active');
                    activeRet = ret;
                    recalc();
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
    if (walletSel) walletSel.addEventListener('change', checkBalance);
    document.querySelectorAll('[data-acat-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
    document.getElementById('nv-acat-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!checkBalance()) {
            if (window.nvToast) window.nvToast('Insufficient float balance in the selected wallet.', 'bad');
            return;
        }
        const w = getSelectedWallet();
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        const dest = document.getElementById('nv-acat-dest').value.trim();
        const nativeDebit = w ? (lastDebitUsd * w.rate) : lastDebitUsd;
        const prodTitle = document.getElementById('nv-acat-mtitle').textContent;
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('catalogue.sell', {
                    sku: activeProduct ? activeProduct.sku : '',
                    name: prodTitle,
                    category: activeProduct ? activeProduct.cat : '',
                    unit_usd: Number(activeRet.toFixed(2)),
                    qty,
                    recipient: dest,
                    wallet: w ? w.code : defaultWalletCode,
                    total_usd: Number(lastTotalRetUsd.toFixed(2)),
                    debit_usd: Number(lastDebitUsd.toFixed(2)),
                    debit_native: Number(nativeDebit.toFixed(w ? w.decimals : 2)),
                    commission_usd: Number(lastEarnUsd.toFixed(2)),
                    commission_pct: Number(activeCommPct.toFixed(2)),
                });
            }
            if (w) {
                w.amount = Math.max(0, Number((w.amount - nativeDebit).toFixed(w.decimals)));
                syncWalletOptions();
                checkBalance();
            }
            modal.hidden = true;
            if (window.nvToast) window.nvToast(`Counter sale for ${prodTitle} completed.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to complete counter sale.', 'bad');
        }
    });
})();
</script>
