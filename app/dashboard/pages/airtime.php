<?php

declare(strict_types=1);
/**
 * Buy Airtime (app/dashboard/pages/airtime.php)
 * Uses shared partials/country-modal.php + partials/recharge-target.php + partials/receipt-modal.php.
 * Split cleanly into Tostra .nv-tabs ("Buy airtime" | "Airtime history").
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/recharge-target.php';

require_once dirname(__DIR__) . '/partials/wallets-data.php';
$defaultWallet = strtoupper((string) ($nvCustomerDefaultWallet ?? 'NGN'));
$activeTab = (($_GET['tab'] ?? '') === 'history') ? 'history' : 'buy';
$initCc = strtoupper(trim((string) ($_GET['country'] ?? 'NG')));
$initPhone = preg_replace('/[^\d\s+-]/', '', (string) ($_GET['phone'] ?? '')) ?: '8035510912';

$initMarket = $nvRtMarkets[$initCc] ?? reset($nvRtMarkets);
$initCc = (string) ($initMarket['code'] ?? 'NG');
$initOp = $initMarket['ops'][0] ?? [];
$initOpName = (string) ($initOp['name'] ?? '-');
$initPresetsUsd = (!empty($initOp['airtime']['presets_usd']) && is_array($initOp['airtime']['presets_usd']))
    ? array_values($initOp['airtime']['presets_usd'])
    : [5, 10, 20, 50, 100];
$initPresetsLocal = (!empty($initOp['airtime']['presets_usd']) && !empty($initOp['airtime']['presets_local']) && is_array($initOp['airtime']['presets_local']))
    ? array_values($initOp['airtime']['presets_local'])
    : [];
$initDefIdx = min(2, max(0, count($initPresetsUsd) - 1));
$initDefUsd = (float) ($initPresetsUsd[$initDefIdx] ?? 10);
$initMarketCur = strtoupper((string) ($initMarket['currency'] ?? 'USD'));
$initMarketSym = (string) ($initMarket['symbol'] ?? '$');
$initMarketDec = (int) ($initMarket['dec'] ?? 2);
$initShowNative = ($initMarketCur !== strtoupper((string) $nvActiveCur));

$airtimeCodes = [];
foreach ($nvRtMarkets as $cc => $m) {
    if (in_array('airtime', $m['services'] ?? [], true)) {
        $airtimeCodes[] = $cc;
    }
}

$airtimeHistory = [
    ['id' => 'ORD-8420', 'date' => 'Nov 24, 2026', 'phone' => '+234 803 551 0912', 'cc' => 'NG', 'op' => 'MTN Nigeria',    'usd' => 10.00, 'status' => 'Completed', 'ref' => 'TXN-991010'],
    ['id' => 'ORD-8384', 'date' => 'Nov 10, 2026', 'phone' => '+234 802 908 4412', 'cc' => 'NG', 'op' => 'Airtel Nigeria', 'usd' => 10.00, 'status' => 'Completed', 'ref' => 'TXN-987205'],
    ['id' => 'ORD-8359', 'date' => 'Nov 03, 2026', 'phone' => '+233 24 881 0924',  'cc' => 'GH', 'op' => 'MTN Ghana',      'usd' => 5.00,  'status' => 'Completed', 'ref' => 'TXN-985019'],
    ['id' => 'ORD-8340', 'date' => 'Oct 24, 2026', 'phone' => '+254 712 340 981',  'cc' => 'KE', 'op' => 'Safaricom',      'usd' => 15.00, 'status' => 'Pending',   'ref' => 'TXN-983904'],
    ['id' => 'ORD-8318', 'date' => 'Oct 12, 2026', 'phone' => '+44 7700 900412',   'cc' => 'GB', 'op' => 'O2',             'usd' => 20.00, 'status' => 'Completed', 'ref' => 'TXN-982112'],
    ['id' => 'ORD-8291', 'date' => 'Oct 02, 2026', 'phone' => '+234 805 110 7743', 'cc' => 'NG', 'op' => 'Glo',            'usd' => 5.00,  'status' => 'Failed',    'ref' => 'TXN-980448'],
];

$statusCls = static fn(string $s): string => match ($s) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};
?>
<style>
.nv-rcg-grid {
	display: grid;
	grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
	gap: var(--nv-gap);
	align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-rcg-amts { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; }
@media (max-width: 560px) { .nv-rcg-amts { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
.nv-rcg-amt {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 2px;
	min-height: 48px;
	padding: 5px 6px;
	border-radius: 12px;
	background: var(--nv-card-2);
	border: 1.5px solid transparent;
	color: var(--nv-ink);
	font-family: var(--nv-mono);
	font-size: 13.5px;
	font-weight: 600;
	line-height: 1.15;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-rcg-amt__sub {
	font-size: 10.5px;
	font-weight: 500;
	color: var(--nv-muted);
	line-height: 1.1;
}
.nv-rcg-amt:hover { border-color: var(--nv-line-2); background: var(--nv-card); }
.nv-rcg-amt.is-active { background: #061B52; color: #FFFFFF; border-color: #061B52; }
.nv-rcg-amt.is-active .nv-rcg-amt__sub { color: rgba(255, 255, 255, 0.72); }

.nv-rcg-custom-wrap { margin-top: 18px; }
.nv-rcg-custom-lbl { display: block; font-size: 11.5px; font-weight: 500; color: var(--nv-muted); margin-bottom: 6px; }
.nv-rcg-custom {
	display: flex;
	align-items: center;
	gap: 10px;
	height: 48px;
	padding: 0 14px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
}
.nv-rcg-custom:focus-within { background: var(--nv-card); border-color: #2B5BFF; }
.nv-rcg-custom input { flex: 1; border: 0; background: transparent; color: var(--nv-ink); font-family: var(--nv-mono); font-size: 15px; font-weight: 600; outline: none; }
.nv-rcg-custom small { font-size: 12px; font-weight: 600; color: #2B5BFF; }

</style>

<div class="nv-ov" id="nv-air-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Airtime sections">
        <button type="button" data-air-tab="buy" role="tab" aria-selected="<?= $activeTab === 'buy' ? 'true' : 'false' ?>">
            Buy airtime
        </button>
        <button type="button" data-air-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Airtime history
            <span class="nv-tabs__badge" id="nv-air-cnt"><?= count($airtimeHistory) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Buy Airtime -->
    <div id="nv-air-panel-buy" role="tabpanel"<?= $activeTab === 'buy' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Form Card -->
            <section class="nv-card" style="display:flex;flex-direction:column;gap:20px">
                <?php nv_render_recharge_target($nvRtMarkets, $nvRtSaved, $initCc, $initPhone); ?>

                <div>
                    <div class="nv-rt-lbl">
                        <span>Top-up amount</span>
                        <?php nv_render_wallet_select('nv-air-wallet', $defaultWallet); ?>
                    </div>
                    <div class="nv-rcg-amts" id="nv-air-presets">
                        <?php foreach ($initPresetsUsd as $idx => $p):
                            $pUsd = (float) $p;
                            $hasLocal = isset($initPresetsLocal[$idx]);
                            $nativeTxt = $hasLocal ? ($initMarketSym . number_format((float) $initPresetsLocal[$idx], $initMarketDec)) : '';
                            $titleTxt = $hasLocal ? ($nativeTxt . ' (' . $initMarketCur . ')') : nv_fmt_local($pUsd);
                        ?>
                            <button
                                type="button"
                                class="nv-rcg-amt<?= $idx === $initDefIdx ? ' is-active' : '' ?>"
                                data-air-amt="<?= htmlspecialchars(number_format($pUsd, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                <?php if ($hasLocal): ?>data-air-local="<?= htmlspecialchars((string) $initPresetsLocal[$idx], ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>
                                title="<?= htmlspecialchars($titleTxt, ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <span><?= nv_fmt_local($pUsd) ?></span>
                                <?php if ($initShowNative && $nativeTxt !== ''): ?>
                                    <small class="nv-rcg-amt__sub"><?= htmlspecialchars($nativeTxt, ENT_QUOTES, 'UTF-8') ?></small>
                                <?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="nv-rcg-custom-wrap">
                        <span class="nv-rcg-custom-lbl">Or enter custom amount (USD value)</span>
                        <div class="nv-rcg-custom">
                            <span style="font-family:var(--nv-mono);font-weight:700;color:var(--nv-muted);font-size:12px">USD</span>
                            <input type="number" id="nv-air-usd" min="0.1" max="500" step="0.01" value="<?= htmlspecialchars(number_format($initDefUsd, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>">
                            <small id="nv-air-local-hint"></small>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Right Navy Summary Spotlight -->
            <aside style="display:flex;flex-direction:column;gap:14px">
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">Airtime summary</span>
                        <span class="nv-rcg-navy__tag">Instant &lt; 10s</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>You pay</small>
                        <b id="nv-air-sum-total"><?= nv_fmt_local($initDefUsd) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipient</span><b id="nv-air-sum-phone"><?= htmlspecialchars(trim(((string) ($initMarket['dial'] ?? '')) . ' ' . $initPhone), ENT_QUOTES, 'UTF-8') ?></b></div>
                        <div><span>Network</span><b id="nv-air-sum-op"><?= htmlspecialchars($initOpName, ENT_QUOTES, 'UTF-8') ?></b></div>
                        <div><span>Airtime value</span><b id="nv-air-sum-val"><?= nv_fmt_local($initDefUsd) ?></b></div>
                        <div><span>Fee</span><b><?= nv_fmt_local(0) ?></b></div>
                        <div><span>Wallet debit</span><b id="nv-air-sum-debit">-</b></div>
                        <div><span>Available balance</span><b id="nv-air-sum-bal">-</b></div>
                    </div>
                    <div id="nv-air-warn" hidden style="margin-bottom:10px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.18);border:1px solid rgba(248,113,113,0.45);color:#FECACA;font-size:12px;line-height:1.35"></div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-air-pay" style="width:100%;height:44px;font-size:14px">
                        Recharge airtime now
                    </button>
                </section>

                <div class="nv-footnote">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Number ported to another carrier? Select the active network card above before paying.</span>
                </div>
            </aside>

        </div>
    </div>

    <!-- Tab 2: Airtime History -->
    <div id="nv-air-panel-history" role="tabpanel"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-air-hq" placeholder="Search phone, order or network..." autocomplete="off">
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-air-go-buy" style="height:38px;padding:0 16px">New recharge</button>
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist">
                <?php foreach (['All', 'Completed', 'Pending', 'Failed'] as $i => $st):
                    $cnt = $st === 'All' ? count($airtimeHistory) : count(array_filter($airtimeHistory, static fn($r) => $r['status'] === $st));
                ?>
                    <button type="button" class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>" data-air-hst="<?= strtolower($st) ?>">
                        <?= $st ?> <span><?= $cnt ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-air-htable">
                    <thead>
                        <tr>
                            <th>Number &amp; network</th>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="is-right">Amount</th>
                            <th class="is-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-air-hbody">
                        <?php foreach ($airtimeHistory as $h):
                            $rcp = htmlspecialchars(json_encode([
                                'inv' => $h['ref'], 'order' => $h['id'], 'ref' => $h['ref'],
                                'item' => 'Airtime · ' . $h['op'] . ' (' . $h['phone'] . ')',
                                'date' => $h['date'], 'method' => 'USD Wallet',
                                'localSub' => nv_fmt_local($h['usd']), 'localFee' => nv_fmt_local(0), 'localTotal' => nv_fmt_local($h['usd']),
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-air-hrow data-status="<?= strtolower($h['status']) ?>" data-q="<?= htmlspecialchars(strtolower($h['id'] . ' ' . $h['phone'] . ' ' . $h['op']), ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <div class="nv-ord-cell">
                                        <span class="nv-ord-ico tone-orange" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                        </span>
                                        <div class="nv-ord-copy">
                                            <b><?= htmlspecialchars($h['phone'], ENT_QUOTES, 'UTF-8') ?></b>
                                            <span class="nv-ord-recip" style="font-size:12px"><?= htmlspecialchars($h['op'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-hide-phone><span class="nv-mono"><?= htmlspecialchars($h['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-hide-phone><?= htmlspecialchars($h['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill <?= $statusCls($h['status']) ?>"><?= htmlspecialchars($h['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right"><b><?= nv_fmt_local($h['usd']) ?></b></td>
                                <td class="is-right">
                                    <?php if ($h['status'] === 'Completed'): ?>
                                        <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcp ?>" style="height:30px;padding:0 11px;font-size:12px">Receipt</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>
<div class="nv-toast" id="nv-air-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const activeCur = <?= json_encode(strtoupper((string) $nvActiveCur)) ?>;
    const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const sym = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const dec = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const MARKETS = <?= json_encode($nvRtMarkets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const FALLBACK_PRESETS = [5, 10, 20, 50, 100];
    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    const fmtNative = (amount, market) => {
        const mSym = market?.symbol ?? '$';
        const mDec = Number.isFinite(Number(market?.dec)) ? Number(market.dec) : 2;
        return mSym + Number(amount).toLocaleString(undefined, { minimumFractionDigits: mDec, maximumFractionDigits: mDec });
    };

    const panelBuy = document.getElementById('nv-air-panel-buy');
    const panelHist = document.getElementById('nv-air-panel-history');
    const tabBtns = Array.from(document.querySelectorAll('[data-air-tab]'));
    const usdInput = document.getElementById('nv-air-usd');
    const presetsWrap = document.getElementById('nv-air-presets');
    let presetBtns = Array.from(presetsWrap ? presetsWrap.querySelectorAll('[data-air-amt]') : []);
    const toast = document.getElementById('nv-air-toast');
    let toastTimer;
    const showToast = (msg) => {
        toast.textContent = msg; toast.classList.add('is-show');
        clearTimeout(toastTimer); toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2300);
    };

    function switchTab(t) {
        const isH = t === 'history';
        panelBuy.hidden = isH;
        panelHist.hidden = !isH;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.airTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isH) u.searchParams.set('tab', 'history'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.airTab)));
    document.getElementById('nv-air-go-buy').addEventListener('click', () => switchTab('buy'));

    let targetState = {};
    let lastMarketKey = '';

    function findOperator(cc, opName) {
        const m = MARKETS[cc];
        if (!m || !Array.isArray(m.ops) || !m.ops.length) return null;
        return m.ops.find((o) => o.name === opName) || m.ops[0];
    }

    function syncPresetActive() {
        const val = parseFloat(usdInput.value);
        presetBtns.forEach((x) => {
            const pVal = parseFloat(x.dataset.airAmt);
            x.classList.toggle('is-active', Number.isFinite(val) && Math.abs(pVal - val) < 0.005);
        });
    }

    const walletSel = document.getElementById('nv-air-wallet');
    const warnEl = document.getElementById('nv-air-warn');
    const payBtn = document.getElementById('nv-air-pay');
    const W = window.nvCustomerWallets;
    const API = window.nvCustomerApi;

    function syncWalletSelect(preferred) {
        if (walletSel && W) W.syncSelect(walletSel, preferred || walletSel.value || W.defaultCode);
    }
    syncWalletSelect(W ? W.defaultCode : 'NGN');

    function syncSummary() {
        const usd = Math.max(0.01, parseFloat(usdInput.value) || 0);
        const m = MARKETS[targetState.cc];
        const mCur = String(m?.currency || 'USD').toUpperCase();
        const activeBtn = presetBtns.find((x) => x.classList.contains('is-active'));
        let hint = fmtLocal(usd);
        if (m && mCur !== activeCur) {
            const localAmt = activeBtn && activeBtn.dataset.airLocal !== undefined
                ? parseFloat(activeBtn.dataset.airLocal)
                : usd * (Number(m.rate) || 1);
            if (Number.isFinite(localAmt) && localAmt > 0) {
                hint = `${fmtLocal(usd)} (${fmtNative(localAmt, m)})`;
            }
        }
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
        const wObj = W ? W.get(walCode) : null;
        const debitNative = W ? W.nativeFromUsd(usd, walCode) : usd;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(usd);
        const availFmt = (W && wObj) ? W.fmtNative(wObj.amount, walCode) : fmtLocal(0);
        const affordable = W ? W.canAfford(usd, walCode) : true;

        document.getElementById('nv-air-local-hint').textContent = hint;
        document.getElementById('nv-air-sum-total').textContent = debitFmt;
        document.getElementById('nv-air-sum-val').textContent = fmtLocal(usd);
        document.getElementById('nv-air-sum-phone').textContent = targetState.fullPhone || '-';
        document.getElementById('nv-air-sum-op').textContent = targetState.operator || '-';
        document.getElementById('nv-air-sum-debit').textContent = debitFmt;
        document.getElementById('nv-air-sum-bal').textContent = availFmt;

        if (warnEl) {
            if (!affordable) {
                warnEl.textContent = `Insufficient ${walCode} wallet balance. Need ${debitFmt}, available ${availFmt}.`;
                warnEl.hidden = false;
            } else {
                warnEl.hidden = true;
            }
        }
        if (payBtn) {
            payBtn.disabled = !affordable;
            payBtn.style.opacity = affordable ? '1' : '0.55';
        }
    }

    if (walletSel) walletSel.addEventListener('change', syncSummary);
    window.addEventListener('nv:customer:wallets', () => {
        syncWalletSelect();
        syncSummary();
    });

    function renderPresets(cc, opName) {
        if (!presetsWrap) return;
        const m = MARKETS[cc];
        const op = findOperator(cc, opName);
        const rawUsd = op?.airtime?.presets_usd;
        const hasOpPresets = Array.isArray(rawUsd) && rawUsd.length > 0;
        const presetsUsd = hasOpPresets ? rawUsd : FALLBACK_PRESETS;
        const presetsLocal = (hasOpPresets && Array.isArray(op?.airtime?.presets_local))
            ? op.airtime.presets_local
            : [];
        const mCur = String(m?.currency || 'USD').toUpperCase();
        const showNativeSub = Boolean(m && mCur !== activeCur && presetsLocal.length > 0);
        const defIdx = Math.min(2, Math.max(0, presetsUsd.length - 1));

        presetsWrap.innerHTML = '';
        presetsUsd.forEach((p, idx) => {
            const pUsd = Number(p);
            const usdStr = pUsd.toFixed(2);
            const hasLocal = presetsLocal[idx] !== undefined && m;
            const nativeTxt = hasLocal ? fmtNative(presetsLocal[idx], m) : '';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-rcg-amt' + (idx === defIdx ? ' is-active' : '');
            btn.dataset.airAmt = usdStr;
            if (hasLocal) btn.dataset.airLocal = String(presetsLocal[idx]);
            btn.title = hasLocal ? `${nativeTxt} (${mCur})` : fmtLocal(pUsd);

            const mainSpan = document.createElement('span');
            mainSpan.textContent = fmtLocal(pUsd);
            btn.appendChild(mainSpan);

            if (showNativeSub && nativeTxt) {
                const sub = document.createElement('small');
                sub.className = 'nv-rcg-amt__sub';
                sub.textContent = nativeTxt;
                btn.appendChild(sub);
            }

            btn.addEventListener('click', () => {
                usdInput.value = usdStr;
                presetBtns.forEach((x) => x.classList.toggle('is-active', x === btn));
                syncSummary();
            });
            presetsWrap.appendChild(btn);
        });

        presetBtns = Array.from(presetsWrap.querySelectorAll('[data-air-amt]'));
        if (presetsUsd[defIdx] !== undefined) {
            usdInput.value = Number(presetsUsd[defIdx]).toFixed(2);
        }
    }

    const rt = window.nvInitRechargeTarget({
        initCc: <?= json_encode($initCc) ?>,
        allowedCodes: <?= json_encode($airtimeCodes) ?>,
        onChange: (st) => {
            targetState = st;
            const key = `${st.cc || ''}|${st.operator || ''}`;
            if (key !== lastMarketKey) {
                lastMarketKey = key;
                renderPresets(st.cc, st.operator);
            }
            syncSummary();
        }
    });
    targetState = rt.getState();
    const initKey = `${targetState.cc || ''}|${targetState.operator || ''}`;
    if (initKey !== lastMarketKey) {
        lastMarketKey = initKey;
        renderPresets(targetState.cc, targetState.operator);
    }

    usdInput.addEventListener('input', () => {
        syncPresetActive();
        syncSummary();
    });
    syncSummary();

    if (payBtn) {
        payBtn.addEventListener('click', async () => {
            const usd = Math.max(0.01, parseFloat(usdInput.value) || 0);
            const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
            if (!targetState.phone) { showToast('Enter a phone number first'); return; }
            if (W && !W.canAfford(usd, walCode)) {
                showToast(`Insufficient ${walCode} wallet balance`);
                syncSummary();
                return;
            }
            const debitNative = W ? W.nativeFromUsd(usd, walCode) : usd;
            const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(usd);
            payBtn.disabled = true;
            try {
                if (API) {
                    await API.dispatch('recharge.airtime', {
                        country: targetState.cc,
                        phone: targetState.fullPhone,
                        operator: targetState.operator,
                        amount_usd: usd,
                        wallet: walCode,
                        amount_native: debitNative,
                    });
                }
                if (W && !W.debitUsd(usd, walCode)) {
                    showToast(`Insufficient ${walCode} wallet balance`);
                    syncSummary();
                    return;
                }
                syncWalletSelect(walCode);
                syncSummary();
                const saved = rt.saveIfChecked();
                const savedMsg = saved ? ` & saved as "${saved.name}"` : '';
                showToast(`Recharged ${debitFmt} from ${walCode} to ${targetState.fullPhone}${savedMsg}`);
            } catch (err) {
                showToast((err && err.message) || 'Airtime recharge failed');
                syncSummary();
            }
        });
    }

    /* History filter */
    const hRows = Array.from(document.querySelectorAll('[data-air-hrow]'));
    const hQ = document.getElementById('nv-air-hq');
    const hBtns = Array.from(document.querySelectorAll('[data-air-hst]'));
    let curSt = 'all';
    function filterHist() {
        const q = (hQ.value || '').trim().toLowerCase();
        hRows.forEach((r) => {
            r.style.display = (curSt === 'all' || r.dataset.status === curSt) && (!q || r.dataset.q.includes(q)) ? '' : 'none';
        });
    }
    hBtns.forEach((b) => b.addEventListener('click', () => {
        curSt = b.dataset.airHst;
        hBtns.forEach((x) => x.classList.toggle('is-active', x === b));
        filterHist();
    }));
    hQ.addEventListener('input', filterHist);
})();
</script>
