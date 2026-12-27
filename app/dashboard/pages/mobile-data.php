<?php

declare(strict_types=1);
/**
 * Buy Mobile Data (app/dashboard/pages/mobile-data.php)
 * Unified with airtime.php: shares partials/country-modal.php + partials/recharge-target.php +
 * partials/receipt-modal.php + Tostra .nv-tabs ("Buy mobile data" | "Data history") + NESVRA 3-color palette.
 */

if (!function_exists('slugify')) {
    function slugify(string $s): string
    {
        $s = strtolower(trim($s));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
        return trim($s, '-');
    }
}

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
$initPlans = (!empty($initOp['data_plans']) && is_array($initOp['data_plans']))
    ? array_values($initOp['data_plans'])
    : [];
$initMarketCur = strtoupper((string) ($initMarket['currency'] ?? 'USD'));
$initMarketSym = (string) ($initMarket['symbol'] ?? '$');
$initMarketDec = (int) ($initMarket['dec'] ?? 2);
$initShowNative = ($initMarketCur !== strtoupper((string) $nvActiveCur));
$initDefIdx = 0;
foreach ($initPlans as $i => $pl) {
    if (!empty($pl['popular']) && strcasecmp((string) ($pl['tier'] ?? ''), 'Monthly') === 0) {
        $initDefIdx = $i;
        break;
    }
}
if ($initDefIdx === 0 && !empty($initPlans)) {
    foreach ($initPlans as $i => $pl) {
        if (!empty($pl['popular'])) {
            $initDefIdx = $i;
            break;
        }
    }
}
$initDefPlan = $initPlans[$initDefIdx] ?? null;

$dataCodes = [];
foreach ($nvRtMarkets as $cc => $m) {
    if (in_array('data', $m['services'] ?? [], true)) {
        $dataCodes[] = $cc;
    }
}

$dataHistory = [
    ['id' => 'ORD-8418', 'date' => 'Nov 23, 2026', 'phone' => '+234 803 551 0912', 'op' => 'MTN Nigeria',    'plan' => 'Monthly 10 GB',   'usd' => 7.00,  'status' => 'Completed', 'ref' => 'TXN-990817'],
    ['id' => 'ORD-8395', 'date' => 'Nov 15, 2026', 'phone' => '+233 24 881 0924',  'op' => 'MTN Ghana',      'plan' => 'Weekly 3 GB',     'usd' => 2.50,  'status' => 'Completed', 'ref' => 'TXN-988402'],
    ['id' => 'ORD-8371', 'date' => 'Nov 06, 2026', 'phone' => '+234 802 908 4412', 'op' => 'Airtel Nigeria', 'plan' => 'Monthly 25 GB',   'usd' => 14.00, 'status' => 'Completed', 'ref' => 'TXN-986110'],
    ['id' => 'ORD-8348', 'date' => 'Oct 27, 2026', 'phone' => '+254 712 340 981',  'op' => 'Safaricom',      'plan' => 'Social Pack 2 GB','usd' => 1.60,  'status' => 'Pending',   'ref' => 'TXN-984315'],
    ['id' => 'ORD-8322', 'date' => 'Oct 16, 2026', 'phone' => '+44 7700 900412',   'op' => 'O2',             'plan' => 'Mega 75 GB',      'usd' => 32.00, 'status' => 'Completed', 'ref' => 'TXN-982540'],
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

.nv-md-bundles {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: 10px;
}
@media (max-width: 640px) { .nv-md-bundles { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.nv-md-b {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	gap: 8px;
	padding: 13px 14px;
	border-radius: 15px;
	background: var(--nv-card-2);
	border: 1.5px solid transparent;
	text-align: left;
	cursor: pointer;
	transition: border-color .18s ease, background-color .18s ease, transform .18s var(--nv-ease);
}
.nv-md-b:hover { background: var(--nv-card); border-color: var(--nv-line-2); transform: translateY(-2px); }
.nv-md-b.is-active {
	background: var(--nv-card);
	border-color: #2B5BFF;
	box-shadow: 0 12px 24px -18px rgba(43, 91, 255, 0.55);
}
.nv-md-b__top {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 6px;
	flex-wrap: wrap;
}
.nv-md-b__days {
	display: inline-block;
	padding: 2px 8px;
	border-radius: 999px;
	background: rgba(43, 91, 255, 0.1);
	color: #2B5BFF;
	font-size: 10.5px;
	font-weight: 600;
}
.nv-md-b.is-active .nv-md-b__days { background: #2B5BFF; color: #FFFFFF; }
.nv-md-b__pop {
	display: inline-block;
	padding: 2px 7px;
	border-radius: 999px;
	background: rgba(255, 138, 0, 0.14);
	color: #C26500;
	font-size: 10px;
	font-weight: 700;
	letter-spacing: 0.01em;
}
html[data-theme="dark"] .nv-md-b__pop { color: #FDBA74; background: rgba(255, 138, 0, 0.2); }
.nv-md-b__copy { display: flex; flex-direction: column; gap: 2px; }
.nv-md-b b { display: block; font-size: 15px; font-weight: 700; color: var(--nv-ink); line-height: 1.2; }
.nv-md-b__tier { font-size: 11.5px; font-weight: 500; color: var(--nv-muted); }
.nv-md-b__price { display: flex; flex-direction: column; gap: 1px; margin-top: 2px; }
.nv-md-b strong { font-family: var(--nv-mono); font-size: 14px; font-weight: 600; color: #FF8A00; line-height: 1.2; }
.nv-md-b__local { font-family: var(--nv-mono); font-size: 11px; font-weight: 500; color: var(--nv-muted); line-height: 1.1; }
.nv-md-empty {
	grid-column: 1 / -1;
	padding: 18px 16px;
	border-radius: 14px;
	background: var(--nv-card-2);
	color: var(--nv-muted);
	font-size: 13px;
	text-align: center;
}
</style>

<div class="nv-ov" id="nv-md-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Mobile data sections">
        <button type="button" data-md-tab="buy" role="tab" aria-selected="<?= $activeTab === 'buy' ? 'true' : 'false' ?>">
            Buy mobile data
        </button>
        <button type="button" data-md-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Data history
            <span class="nv-tabs__badge" id="nv-md-cnt"><?= count($dataHistory) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Buy Mobile Data -->
    <div id="nv-md-panel-buy" role="tabpanel"<?= $activeTab === 'buy' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">

            <!-- Left Form Card (Identical Shared Target Module + Data Bundle Grid) -->
            <section class="nv-card" style="display:flex;flex-direction:column;gap:20px">
                <?php nv_render_recharge_target($nvRtMarkets, $nvRtSaved, $initCc, $initPhone); ?>

                <div>
                    <div class="nv-rt-lbl">
                        <span>Choose data bundle</span>
                        <?php nv_render_wallet_select('nv-md-wallet', $defaultWallet); ?>
                    </div>
                    <div class="nv-md-bundles" id="nv-md-bundles">
                        <?php if (empty($initPlans)): ?>
                            <div class="nv-md-empty">No data bundles available for this network yet.</div>
                        <?php else: ?>
                            <?php foreach ($initPlans as $idx => $p):
                                $pLabel = (string) ($p['label'] ?? '');
                                $pValidity = (string) ($p['validity'] ?? '');
                                $pTier = (string) ($p['tier'] ?? '');
                                $pUsd = (float) ($p['price_usd'] ?? 0);
                                $pLocal = $p['price_local'] ?? null;
                                $pPop = !empty($p['popular']);
                                $nativeTxt = ($pLocal !== null) ? ($initMarketSym . number_format((float) $pLocal, $initMarketDec)) : '';
                                $isAct = ($idx === $initDefIdx);
                            ?>
                                <button
                                    type="button"
                                    class="nv-md-b<?= $isAct ? ' is-active' : '' ?>"
                                    data-md-sku="<?= htmlspecialchars((string) ($p['sku'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    data-md-plan="<?= htmlspecialchars($pLabel, ENT_QUOTES, 'UTF-8') ?>"
                                    data-md-validity="<?= htmlspecialchars($pValidity, ENT_QUOTES, 'UTF-8') ?>"
                                    data-md-tier="<?= htmlspecialchars($pTier, ENT_QUOTES, 'UTF-8') ?>"
                                    data-md-usd="<?= htmlspecialchars(number_format($pUsd, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                    title="<?= htmlspecialchars($nativeTxt !== '' ? ($nativeTxt . ' (' . $initMarketCur . ')') : nv_fmt_local($pUsd), ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <span class="nv-md-b__top">
                                        <span class="nv-md-b__days"><?= htmlspecialchars($pValidity, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if ($pPop): ?>
                                            <span class="nv-md-b__pop">Popular</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="nv-md-b__copy">
                                        <b><?= htmlspecialchars($pLabel, ENT_QUOTES, 'UTF-8') ?></b>
                                        <?php if ($pTier !== ''): ?>
                                            <span class="nv-md-b__tier"><?= htmlspecialchars($pTier, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="nv-md-b__price">
                                        <strong><?= nv_fmt_local($pUsd) ?></strong>
                                        <?php if ($initShowNative && $nativeTxt !== ''): ?>
                                            <small class="nv-md-b__local"><?= htmlspecialchars($nativeTxt, ENT_QUOTES, 'UTF-8') ?></small>
                                        <?php endif; ?>
                                    </span>
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Right Navy Summary Spotlight -->
            <aside style="display:flex;flex-direction:column;gap:14px">
                <section class="nv-rcg-navy">
                    <div class="nv-rcg-navy__top">
                        <span style="font-size:13px;font-weight:600">Bundle summary</span>
                        <span class="nv-rcg-navy__tag">1 to 2 mins</span>
                    </div>
                    <div class="nv-rcg-navy__hero">
                        <small>You pay</small>
                        <b id="nv-md-sum-total"><?= $initDefPlan ? nv_fmt_local((float) ($initDefPlan['price_usd'] ?? 0)) : nv_fmt_local(0) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipient</span><b id="nv-md-sum-phone"><?= htmlspecialchars(trim(((string) ($initMarket['dial'] ?? '')) . ' ' . $initPhone), ENT_QUOTES, 'UTF-8') ?></b></div>
                        <div><span>Network</span><b id="nv-md-sum-op"><?= htmlspecialchars($initOpName, ENT_QUOTES, 'UTF-8') ?></b></div>
                        <div><span>Data plan</span><b id="nv-md-sum-plan"><?php
                            if ($initDefPlan) {
                                $pT = trim((string) ($initDefPlan['tier'] ?? ''));
                                $pL = trim((string) ($initDefPlan['label'] ?? ''));
                                $pV = trim((string) ($initDefPlan['validity'] ?? ''));
                                echo htmlspecialchars(($pT !== '' ? $pT . ' · ' : '') . $pL . ($pV !== '' ? ' (' . $pV . ')' : ''), ENT_QUOTES, 'UTF-8');
                            } else {
                                echo '-';
                            }
                        ?></b></div>
                        <div><span>Fee</span><b><?= nv_fmt_local(0) ?></b></div>
                        <div><span>Wallet debit</span><b id="nv-md-sum-debit">-</b></div>
                        <div><span>Available balance</span><b id="nv-md-sum-bal">-</b></div>
                    </div>
                    <div id="nv-md-warn" hidden style="margin-bottom:10px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.18);border:1px solid rgba(248,113,113,0.45);color:#FECACA;font-size:12px;line-height:1.35"></div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-md-pay" style="width:100%;height:44px;font-size:14px">
                        Buy data bundle
                    </button>
                </section>

                <div class="nv-footnote">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Data activates directly on the SIM line. Validity starts the moment the bundle is delivered.</span>
                </div>
            </aside>

        </div>
    </div>

    <!-- Tab 2: Data History -->
    <div id="nv-md-panel-history" role="tabpanel"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-md-hq" placeholder="Search phone, plan or network..." autocomplete="off">
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-md-go-buy" style="height:38px;padding:0 16px">Buy data</button>
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist">
                <?php foreach (['All', 'Completed', 'Pending'] as $i => $st):
                    $cnt = $st === 'All' ? count($dataHistory) : count(array_filter($dataHistory, static fn($r) => $r['status'] === $st));
                ?>
                    <button type="button" class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>" data-md-hst="<?= strtolower($st) ?>">
                        <?= $st ?> <span><?= $cnt ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-md-htable">
                    <thead>
                        <tr>
                            <th>Number &amp; plan</th>
                            <th>Network</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="is-right">Amount</th>
                            <th class="is-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataHistory as $h):
                            $rcp = htmlspecialchars(json_encode([
                                'inv' => $h['ref'], 'order' => $h['id'], 'ref' => $h['ref'],
                                'item' => $h['plan'] . ' · ' . $h['op'] . ' (' . $h['phone'] . ')',
                                'date' => $h['date'], 'method' => 'USD Wallet',
                                'localSub' => nv_fmt_local($h['usd']), 'localFee' => nv_fmt_local(0), 'localTotal' => nv_fmt_local($h['usd']),
                            ]), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-md-hrow data-status="<?= strtolower($h['status']) ?>" data-q="<?= htmlspecialchars(strtolower($h['id'] . ' ' . $h['phone'] . ' ' . $h['op'] . ' ' . $h['plan']), ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <div class="nv-ord-cell">
                                        <span class="nv-ord-ico tone-blue" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
                                        </span>
                                        <div class="nv-ord-copy">
                                            <b><?= htmlspecialchars($h['plan'], ENT_QUOTES, 'UTF-8') ?></b>
                                            <span class="nv-ord-recip" style="font-size:12px"><?= htmlspecialchars($h['phone'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-hide-phone><?= htmlspecialchars($h['op'], ENT_QUOTES, 'UTF-8') ?></td>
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
<div class="nv-toast" id="nv-md-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const activeCur = <?= json_encode(strtoupper((string) $nvActiveCur)) ?>;
    const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const sym = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const dec = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const MARKETS = <?= json_encode($nvRtMarkets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    const fmtNative = (amount, market) => {
        const mSym = market?.symbol ?? '$';
        const mDec = Number.isFinite(Number(market?.dec)) ? Number(market.dec) : 2;
        return mSym + Number(amount).toLocaleString(undefined, { minimumFractionDigits: mDec, maximumFractionDigits: mDec });
    };

    const panelBuy = document.getElementById('nv-md-panel-buy');
    const panelHist = document.getElementById('nv-md-panel-history');
    const tabBtns = Array.from(document.querySelectorAll('[data-md-tab]'));
    const bundlesWrap = document.getElementById('nv-md-bundles');
    const payBtn = document.getElementById('nv-md-pay');
    const toast = document.getElementById('nv-md-toast');
    let toastTimer;
    const showToast = (msg) => {
        toast.textContent = msg; toast.classList.add('is-show');
        clearTimeout(toastTimer); toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2300);
    };

    function switchTab(t) {
        const isH = t === 'history';
        panelBuy.hidden = isH;
        panelHist.hidden = !isH;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.mdTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isH) u.searchParams.set('tab', 'history'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.mdTab)));
    document.getElementById('nv-md-go-buy').addEventListener('click', () => switchTab('buy'));

    let curPlan = null;
    let targetState = {};
    let lastMarketKey = '';

    function findOperator(cc, opName) {
        const m = MARKETS[cc];
        if (!m || !Array.isArray(m.ops) || !m.ops.length) return null;
        return m.ops.find((o) => o.name === opName) || m.ops[0];
    }

    const walletSel = document.getElementById('nv-md-wallet');
    const warnEl = document.getElementById('nv-md-warn');
    const W = window.nvCustomerWallets;
    const API = window.nvCustomerApi;

    function syncWalletSelect(preferred) {
        if (walletSel && W) W.syncSelect(walletSel, preferred || walletSel.value || W.defaultCode);
    }
    syncWalletSelect(W ? W.defaultCode : 'NGN');

    function syncSummary() {
        document.getElementById('nv-md-sum-phone').textContent = targetState.fullPhone || '-';
        document.getElementById('nv-md-sum-op').textContent = targetState.operator || '-';
        const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
        const wObj = W ? W.get(walCode) : null;
        const availFmt = (W && wObj) ? W.fmtNative(wObj.amount, walCode) : fmtLocal(0);
        document.getElementById('nv-md-sum-bal').textContent = availFmt;
        if (!curPlan) {
            document.getElementById('nv-md-sum-total').textContent = fmtLocal(0);
            document.getElementById('nv-md-sum-debit').textContent = '-';
            document.getElementById('nv-md-sum-plan').textContent = '-';
            if (warnEl) warnEl.hidden = true;
            if (payBtn) { payBtn.disabled = true; payBtn.style.opacity = '0.55'; }
            return;
        }
        const debitNative = W ? W.nativeFromUsd(curPlan.usd, walCode) : curPlan.usd;
        const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(curPlan.usd);
        const affordable = W ? W.canAfford(curPlan.usd, walCode) : true;
        document.getElementById('nv-md-sum-total').textContent = debitFmt;
        document.getElementById('nv-md-sum-debit').textContent = debitFmt;
        const prefix = curPlan.tier ? `${curPlan.tier} · ` : '';
        const valTxt = curPlan.validity ? ` (${curPlan.validity})` : '';
        document.getElementById('nv-md-sum-plan').textContent = `${prefix}${curPlan.label}${valTxt}`;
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

    function renderBundles(cc, opName) {
        if (!bundlesWrap) return;
        const m = MARKETS[cc];
        const op = findOperator(cc, opName);
        const plans = Array.isArray(op?.data_plans) ? op.data_plans : [];
        bundlesWrap.innerHTML = '';

        if (!plans.length) {
            const empty = document.createElement('div');
            empty.className = 'nv-md-empty';
            empty.textContent = 'No data bundles available for this network yet.';
            bundlesWrap.appendChild(empty);
            curPlan = null;
            return;
        }

        const mCur = String(m?.currency || 'USD').toUpperCase();
        const showNativeSub = Boolean(m && mCur !== activeCur);

        let defIdx = plans.findIndex((p) => p.popular && String(p.tier || '').toLowerCase() === 'monthly');
        if (defIdx < 0) defIdx = plans.findIndex((p) => p.popular);
        if (defIdx < 0) defIdx = Math.min(2, plans.length - 1);

        const renderedBtns = [];
        plans.forEach((p, idx) => {
            const pLabel = String(p.label || '');
            const pValidity = String(p.validity || '');
            const pTier = String(p.tier || '');
            const pUsd = Number(p.price_usd) || 0;
            const hasLocal = p.price_local !== undefined && p.price_local !== null && m;
            const nativeTxt = hasLocal ? fmtNative(p.price_local, m) : '';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-md-b' + (idx === defIdx ? ' is-active' : '');
            btn.dataset.mdSku = String(p.sku || '');
            btn.dataset.mdPlan = pLabel;
            btn.dataset.mdValidity = pValidity;
            btn.dataset.mdTier = pTier;
            btn.dataset.mdUsd = pUsd.toFixed(2);
            btn.title = nativeTxt ? `${nativeTxt} (${mCur})` : fmtLocal(pUsd);

            const top = document.createElement('span');
            top.className = 'nv-md-b__top';
            const daysSpan = document.createElement('span');
            daysSpan.className = 'nv-md-b__days';
            daysSpan.textContent = pValidity;
            top.appendChild(daysSpan);
            if (p.popular) {
                const pop = document.createElement('span');
                pop.className = 'nv-md-b__pop';
                pop.textContent = 'Popular';
                top.appendChild(pop);
            }
            btn.appendChild(top);

            const copy = document.createElement('span');
            copy.className = 'nv-md-b__copy';
            const lbl = document.createElement('b');
            lbl.textContent = pLabel;
            copy.appendChild(lbl);
            if (pTier) {
                const tier = document.createElement('span');
                tier.className = 'nv-md-b__tier';
                tier.textContent = pTier;
                copy.appendChild(tier);
            }
            btn.appendChild(copy);

            const price = document.createElement('span');
            price.className = 'nv-md-b__price';
            const strong = document.createElement('strong');
            strong.textContent = fmtLocal(pUsd);
            price.appendChild(strong);
            if (showNativeSub && nativeTxt) {
                const sub = document.createElement('small');
                sub.className = 'nv-md-b__local';
                sub.textContent = nativeTxt;
                price.appendChild(sub);
            }
            btn.appendChild(price);

            btn.addEventListener('click', () => {
                renderedBtns.forEach((x) => x.classList.toggle('is-active', x === btn));
                curPlan = {
                    sku: btn.dataset.mdSku,
                    label: pLabel,
                    validity: pValidity,
                    tier: pTier,
                    usd: pUsd,
                };
                syncSummary();
            });
            renderedBtns.push(btn);
            bundlesWrap.appendChild(btn);
        });

        const def = plans[defIdx];
        curPlan = {
            sku: String(def.sku || ''),
            label: String(def.label || ''),
            validity: String(def.validity || ''),
            tier: String(def.tier || ''),
            usd: Number(def.price_usd) || 0,
        };
    }

    const rt = window.nvInitRechargeTarget({
        initCc: <?= json_encode($initCc) ?>,
        allowedCodes: <?= json_encode($dataCodes) ?>,
        onChange: (st) => {
            targetState = st;
            const key = `${st.cc || ''}|${st.operator || ''}`;
            if (key !== lastMarketKey) {
                lastMarketKey = key;
                renderBundles(st.cc, st.operator);
            }
            syncSummary();
        }
    });
    targetState = rt.getState();
    const initKey = `${targetState.cc || ''}|${targetState.operator || ''}`;
    if (initKey !== lastMarketKey) {
        lastMarketKey = initKey;
        renderBundles(targetState.cc, targetState.operator);
    }
    syncSummary();

    if (payBtn) {
        payBtn.addEventListener('click', async () => {
            if (!targetState.phone) { showToast('Enter a phone number first'); return; }
            if (!curPlan) { showToast('Choose a data bundle first'); return; }
            const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
            if (W && !W.canAfford(curPlan.usd, walCode)) {
                showToast(`Insufficient ${walCode} wallet balance`);
                syncSummary();
                return;
            }
            const debitNative = W ? W.nativeFromUsd(curPlan.usd, walCode) : curPlan.usd;
            const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(curPlan.usd);
            payBtn.disabled = true;
            try {
                if (API) {
                    await API.dispatch('recharge.data', {
                        country: targetState.cc,
                        phone: targetState.fullPhone,
                        operator: targetState.operator,
                        sku: curPlan.sku,
                        plan: curPlan.label,
                        validity: curPlan.validity,
                        amount_usd: curPlan.usd,
                        wallet: walCode,
                        amount_native: debitNative,
                    });
                }
                if (W && !W.debitUsd(curPlan.usd, walCode)) {
                    showToast(`Insufficient ${walCode} wallet balance`);
                    syncSummary();
                    return;
                }
                syncWalletSelect(walCode);
                syncSummary();
                const saved = rt.saveIfChecked();
                const savedMsg = saved ? ` & saved as "${saved.name}"` : '';
                showToast(`Activated ${curPlan.label} (${debitFmt} from ${walCode}) for ${targetState.fullPhone}${savedMsg}`);
            } catch (err) {
                showToast((err && err.message) || 'Data bundle purchase failed');
                syncSummary();
            }
        });
    }

    const hRows = Array.from(document.querySelectorAll('[data-md-hrow]'));
    const hQ = document.getElementById('nv-md-hq');
    const hBtns = Array.from(document.querySelectorAll('[data-md-hst]'));
    let curSt = 'all';
    function filterHist() {
        const q = (hQ.value || '').trim().toLowerCase();
        hRows.forEach((r) => {
            r.style.display = (curSt === 'all' || r.dataset.status === curSt) && (!q || r.dataset.q.includes(q)) ? '' : 'none';
        });
    }
    hBtns.forEach((b) => b.addEventListener('click', () => {
        curSt = b.dataset.mdHst;
        hBtns.forEach((x) => x.classList.toggle('is-active', x === b));
        filterHist();
    }));
    hQ.addEventListener('input', filterHist);
})();
</script>
