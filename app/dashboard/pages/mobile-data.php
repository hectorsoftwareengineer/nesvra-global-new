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

$nvCatBundles = (static function (string $path): array {
    $dataBundles = [];
    if (is_file($path)) {
        @include $path;
    }
    return is_array($dataBundles) && !empty($dataBundles) ? $dataBundles : [
        ['Daily 1 GB', 1, 1, 0.8],
        ['Weekly 3 GB', 3, 7, 2.5],
        ['Monthly 10 GB', 10, 30, 7],
        ['Monthly 25 GB', 25, 30, 14],
        ['Social Pack 2 GB', 2, 7, 1.6],
        ['Mega 75 GB', 75, 30, 32],
    ];
})(dirname(__DIR__, 3) . '/core/data/catalogue.php');

require_once dirname(__DIR__) . '/partials/wallets-data.php';
$usdAvail = 248.50;
$activeTab = (($_GET['tab'] ?? '') === 'history') ? 'history' : 'buy';
$initCc = strtoupper(trim((string) ($_GET['country'] ?? 'NG')));
$initPhone = preg_replace('/[^\d\s+-]/', '', (string) ($_GET['phone'] ?? '')) ?: '8035510912';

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
.nv-md-b__days {
	display: inline-block;
	align-self: flex-start;
	padding: 2px 8px;
	border-radius: 999px;
	background: rgba(43, 91, 255, 0.1);
	color: #2B5BFF;
	font-size: 10.5px;
	font-weight: 600;
}
.nv-md-b.is-active .nv-md-b__days { background: #2B5BFF; color: #FFFFFF; }
.nv-md-b b { display: block; font-size: 14px; font-weight: 600; color: var(--nv-ink); margin-top: 2px; }
.nv-md-b strong { font-family: var(--nv-mono); font-size: 14px; font-weight: 600; color: #FF8A00; }

.nv-rcg-navy {
	position: relative;
	overflow: hidden;
	border-radius: 22px;
	padding: 24px;
	background:
		radial-gradient(85% 85% at 95% 5%, rgba(43, 91, 255, 0.28) 0%, transparent 60%),
		linear-gradient(145deg, #061B52 0%, #0A2875 100%);
	color: #FFFFFF;
	box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-rcg-navy__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
.nv-rcg-navy__tag { font-family: var(--nv-mono); font-size: 10.5px; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,0.14); color: rgba(255,255,255,0.9); }
.nv-rcg-navy__hero { margin-bottom: 18px; }
.nv-rcg-navy__hero small { display: block; font-size: 12px; color: rgba(255,255,255,0.72); }
.nv-rcg-navy__hero b { display: block; font-size: 34px; font-weight: 600; letter-spacing: -0.03em; line-height: 1.1; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-rcg-navy__dl { display: flex; flex-direction: column; gap: 10px; padding: 14px 0; border-top: 1px solid rgba(255,255,255,0.14); border-bottom: 1px solid rgba(255,255,255,0.14); margin-bottom: 18px; font-size: 13px; }
.nv-rcg-navy__dl > div { display: flex; justify-content: space-between; gap: 12px; }
.nv-rcg-navy__dl span { color: rgba(255,255,255,0.72); }
.nv-rcg-navy__dl b { color: #FFFFFF; font-weight: 600; text-align: right; }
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
                        <?php nv_render_wallet_select('nv-md-wallet', 'USD'); ?>
                    </div>
                    <div class="nv-md-bundles" id="nv-md-bundles">
                        <?php foreach ($nvCatBundles as $idx => $b):
                            [$bName, $bGb, $bDays, $bUsd] = $b;
                            $isAct = ($idx === 2);
                        ?>
                            <button
                                type="button"
                                class="nv-md-b<?= $isAct ? ' is-active' : '' ?>"
                                data-md-plan="<?= htmlspecialchars($bName, ENT_QUOTES, 'UTF-8') ?>"
                                data-md-days="<?= (int) $bDays ?>"
                                data-md-usd="<?= (float) $bUsd ?>"
                            >
                                <span class="nv-md-b__days"><?= (int) $bDays ?> <?= (int) $bDays === 1 ? 'day' : 'days' ?></span>
                                <b><?= htmlspecialchars($bName, ENT_QUOTES, 'UTF-8') ?></b>
                                <strong><?= nv_fmt_local((float) $bUsd) ?></strong>
                            </button>
                        <?php endforeach; ?>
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
                        <b id="nv-md-sum-total"><?= nv_fmt_local(7.0) ?></b>
                    </div>
                    <div class="nv-rcg-navy__dl">
                        <div><span>Recipient</span><b id="nv-md-sum-phone">+234 8035510912</b></div>
                        <div><span>Network</span><b id="nv-md-sum-op">MTN Nigeria</b></div>
                        <div><span>Data plan</span><b id="nv-md-sum-plan">Monthly 10 GB (30 days)</b></div>
                        <div><span>Fee</span><b>$0.00</b></div>
                    </div>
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
    const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
    const sym = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
    const dec = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
    const fmtLocal = (usd) => sym + (usd * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

    const panelBuy = document.getElementById('nv-md-panel-buy');
    const panelHist = document.getElementById('nv-md-panel-history');
    const tabBtns = Array.from(document.querySelectorAll('[data-md-tab]'));
    const bundleBtns = Array.from(document.querySelectorAll('[data-md-plan]'));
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

    let curPlan = { name: 'Monthly 10 GB', days: 30, usd: 7.0 };
    let targetState = {};

    function syncSummary() {
        document.getElementById('nv-md-sum-total').textContent = fmtLocal(curPlan.usd);
        document.getElementById('nv-md-sum-phone').textContent = targetState.fullPhone || '-';
        document.getElementById('nv-md-sum-op').textContent = targetState.operator || '-';
        document.getElementById('nv-md-sum-plan').textContent = `${curPlan.name} (${curPlan.days} ${curPlan.days === 1 ? 'day' : 'days'})`;
    }

    const rt = window.nvInitRechargeTarget({
        initCc: <?= json_encode($initCc) ?>,
        allowedCodes: <?= json_encode($dataCodes) ?>,
        onChange: (st) => { targetState = st; syncSummary(); }
    });
    targetState = rt.getState();

    bundleBtns.forEach((b) => {
        b.addEventListener('click', () => {
            bundleBtns.forEach((x) => x.classList.toggle('is-active', x === b));
            curPlan = {
                name: b.dataset.mdPlan,
                days: parseInt(b.dataset.mdDays, 10),
                usd: parseFloat(b.dataset.mdUsd),
            };
            syncSummary();
        });
    });
    syncSummary();

    let bal = <?= json_encode($usdAvail) ?>;
    document.getElementById('nv-md-pay').addEventListener('click', () => {
        if (!targetState.phone) { showToast('Enter a phone number first'); return; }
        if (curPlan.usd > bal) { showToast('Insufficient USD wallet balance'); return; }
        bal -= curPlan.usd;
        document.getElementById('nv-md-bal').textContent = '$' + bal.toFixed(2);
        const saved = rt.saveIfChecked();
        const savedMsg = saved ? ` & saved as "${saved.name}"` : '';
        showToast(`Activated ${curPlan.name} for ${targetState.fullPhone}${savedMsg}`);
    });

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
