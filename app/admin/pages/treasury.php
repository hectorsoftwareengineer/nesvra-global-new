<?php

declare(strict_types=1);
/**
 * Admin Treasury, Safeguarding & Multi-Currency Liquidity (app/admin/pages/treasury.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$trE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$trProfile    = nv_adm_get_profile();
$trCan        = !empty($trProfile['permissions']['can_manage_finance']);
$trData       = nv_adm_get_treasury();
$trFinance    = nv_adm_get_finance();
$trPositions  = is_array($trData['positions'] ?? null) ? array_values($trData['positions']) : [];
$trCurrencies = is_array($trData['currencies'] ?? null) ? array_values($trData['currencies']) : [];
$trFinSum     = is_array($trFinance['summary'] ?? null) ? $trFinance['summary'] : [];

$trOpBank   = (float) ($trPositions[0]['amount_usd'] ?? 0);
$trPrepay   = (float) ($trPositions[1]['amount_usd'] ?? 0);
$trSafeCash = (float) ($trPositions[2]['amount_usd'] ?? 0);
foreach ($trPositions as $pos) {
    $nm = strtolower((string) ($pos['name'] ?? ''));
    if (str_contains($nm, 'operating')) {
        $trOpBank = (float) ($pos['amount_usd'] ?? 0);
    } elseif (str_contains($nm, 'prepay')) {
        $trPrepay = (float) ($pos['amount_usd'] ?? 0);
    } elseif (str_contains($nm, 'safeguard')) {
        $trSafeCash = (float) ($pos['amount_usd'] ?? 0);
    }
}

$trNetFree = 0.0;
$trTotalAvail = 0.0;
$trTotalComm = 0.0;
foreach ($trCurrencies as $ccy) {
    $av = (float) ($ccy['available'] ?? 0);
    $cm = (float) ($ccy['committed'] ?? 0);
    $trTotalAvail += $av;
    $trTotalComm  += $cm;
    $trNetFree    += ($av - $cm);
}

$trLiab = (float) ($trFinSum['wallet_liabilities_usd'] ?? 0);
$trSafeRatio = $trLiab > 0 ? ($trSafeCash / $trLiab) * 100 : (float) ($trFinSum['safeguarding_ratio_pct'] ?? 0);
$trSafeBarPct = min(100, max(0, (int) round(($trSafeRatio / 120) * 100)));
$trSafeTargetPct = (int) round((100 / 120) * 100);

$trCcyRows = array_map(static function (array $c): array {
    $avail = (float) ($c['available'] ?? 0);
    $comm  = (float) ($c['committed'] ?? 0);
    $pool  = $avail + $comm;
    return [
        'code'      => (string) ($c['code'] ?? 'USD'),
        'flag'      => (string) ($c['flag'] ?? 'us'),
        'flag_svg'  => nv_adm_flag_svg((string) ($c['flag'] ?? 'us')),
        'available' => $avail,
        'committed' => $comm,
        'pool'      => $pool,
        'util_pct'  => $pool > 0 ? round(($comm / $pool) * 100, 1) : 0.0,
    ];
}, $trCurrencies);

$trPayload = [
    'canManage'  => $trCan,
    'currencies' => $trCcyRows,
];
$trFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-trs { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-trs-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-adm-trs-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-trs-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-trs-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-trs-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-trs-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--tr-bg); color: var(--tr-fg);
}
.nv-adm-trs-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-trs-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-trs-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.tr-tone-blue    { --tr-bg: rgba(43, 91, 255, 0.12);  --tr-fg: #2b5bff; }
.tr-tone-violet  { --tr-bg: rgba(123, 92, 250, 0.13); --tr-fg: #6d4aff; }
.tr-tone-emerald { --tr-bg: rgba(10, 143, 94, 0.12);  --tr-fg: #0a8f5e; }
.tr-tone-orange  { --tr-bg: rgba(255, 138, 0, 0.14);  --tr-fg: #c26500; }
html[data-theme="dark"] .tr-tone-blue    { --tr-bg: rgba(96, 165, 250, 0.18); --tr-fg: #93c5fd; }
html[data-theme="dark"] .tr-tone-violet  { --tr-bg: rgba(167, 139, 250, 0.18);--tr-fg: #c4b5fd; }
html[data-theme="dark"] .tr-tone-emerald { --tr-bg: rgba(52, 211, 153, 0.18); --tr-fg: #6ee7b7; }
html[data-theme="dark"] .tr-tone-orange  { --tr-bg: rgba(255, 168, 58, 0.2);  --tr-fg: #ffb04d; }

.nv-adm-trs-safe { display: flex; flex-direction: column; gap: 10px; }
.nv-adm-trs-safe__top { display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 8px; }
.nv-adm-trs-track { position: relative; height: 14px; border-radius: 999px; background: var(--nv-card-2); overflow: visible; }
.nv-adm-trs-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }
.nv-adm-trs-tick { position: absolute; top: -4px; bottom: -4px; width: 2px; background: var(--nv-ink); opacity: 0.65; border-radius: 2px; }
.nv-adm-trs-safe__meta { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.nv-adm-trs-flag { width: 22px; height: 22px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-trs-uwrap { display: inline-flex; align-items: center; gap: 8px; }
.nv-adm-trs-ubar { width: 72px; height: 7px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; display: inline-block; }
.nv-adm-trs-ufill { height: 100%; border-radius: 999px; }
.nv-adm-trs-ufill.is-low  { background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }
.nv-adm-trs-ufill.is-mid  { background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%); }
.nv-adm-trs-ufill.is-high { background: linear-gradient(90deg, #dc2626 0%, #f87171 100%); }

.nv-adm-trs .nv-table th:first-child, .nv-adm-trs .nv-table td:first-child { padding-left: 20px; }
.nv-adm-trs .nv-table th:last-child, .nv-adm-trs .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-trs-num { font-variant-numeric: tabular-nums; }
.nv-adm-trs button[disabled] { opacity: 0.48; cursor: not-allowed; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 490px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-trs-in, .nv-adm-trs-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px;
}
html[data-theme="dark"] .nv-adm-trs-in, html[data-theme="dark"] .nv-adm-trs-sel { background: var(--nv-card-2); }
.nv-adm-trs-notice {
    padding: 10px 12px; border-radius: 10px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-trs-notice { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }

@media (max-width: 1180px) { .nv-adm-trs-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-trs-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-trs">
    <?php if (!$trCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only treasury view for <strong><?= $trE($trProfile['role_label'] ?? 'Read only') ?></strong>. Treasury rebalance and provider top-up requests require Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-trs-top">
        <span style="font-size:12.5px;color:var(--nv-muted)">All treasury movements are queued under <strong>4-eyes dual approval</strong> before execution.</span>
        <button type="button" class="nv-pbtn nv-pbtn--add" id="tr-open-btn" style="height:36px;padding:0 16px;font-size:12.5px"<?= !$trCan ? ' disabled' : '' ?>>+ Request rebalance / top-up</button>
    </div>

    <section class="nv-adm-trs-kgrid" aria-label="Treasury KPIs">
        <article class="nv-adm-trs-kcard tr-tone-blue">
            <div class="nv-adm-trs-kcard__top">
                <span class="nv-adm-trs-kcard__lbl">Operating bank</span>
                <span class="nv-adm-trs-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><line x1="9" y1="11" x2="9" y2="17"/><line x1="15" y1="11" x2="15" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-trs-kcard__val"><?= $trE(nv_adm_fmt($trOpBank)) ?></b>
            <span class="nv-adm-trs-kcard__sub">Corporate &amp; settlement cash</span>
        </article>
        <article class="nv-adm-trs-kcard tr-tone-violet">
            <div class="nv-adm-trs-kcard__top">
                <span class="nv-adm-trs-kcard__lbl">Provider prepayments</span>
                <span class="nv-adm-trs-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg></span>
            </div>
            <b class="nv-adm-trs-kcard__val"><?= $trE(nv_adm_fmt($trPrepay)) ?></b>
            <span class="nv-adm-trs-kcard__sub">Float across active suppliers</span>
        </article>
        <article class="nv-adm-trs-kcard tr-tone-emerald">
            <div class="nv-adm-trs-kcard__top">
                <span class="nv-adm-trs-kcard__lbl">Customer safeguarding</span>
                <span class="nv-adm-trs-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></span>
            </div>
            <b class="nv-adm-trs-kcard__val"><?= $trE(nv_adm_fmt($trSafeCash)) ?></b>
            <span class="nv-adm-trs-kcard__sub">Ring-fenced client funds</span>
        </article>
        <article class="nv-adm-trs-kcard tr-tone-orange">
            <div class="nv-adm-trs-kcard__top">
                <span class="nv-adm-trs-kcard__lbl">Net free liquidity</span>
                <span class="nv-adm-trs-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-trs-kcard__val"><?= $trE(nv_adm_fmt($trNetFree)) ?></b>
            <span class="nv-adm-trs-kcard__sub">Available minus committed</span>
        </article>
    </section>

    <section class="nv-card nv-adm-trs-safe" aria-label="Safeguarding coverage ratio">
        <div class="nv-adm-trs-safe__top">
            <div>
                <h2 style="margin:0;font-size:16px">Customer funds safeguarding coverage</h2>
                <small style="color:var(--nv-muted)">Ring-fenced bank balance compared to total customer wallet liabilities (minimum policy floor: 100.0%)</small>
            </div>
            <span class="nv-pill <?= $trSafeRatio >= 100 ? 'is-good' : 'is-bad' ?>"><?= $trE(number_format($trSafeRatio, 1)) ?>% covered</span>
        </div>
        <div class="nv-adm-trs-track" role="progressbar" aria-valuenow="<?= $trE((string) round($trSafeRatio, 1)) ?>" aria-valuemin="0" aria-valuemax="120">
            <div class="nv-adm-trs-fill" style="width:<?= $trE($trSafeBarPct) ?>%"></div>
            <div class="nv-adm-trs-tick" style="left:<?= $trE($trSafeTargetPct) ?>%" title="100% policy floor"></div>
        </div>
        <div class="nv-adm-trs-safe__meta">
            <span>Safeguarded cash: <strong><?= $trE(nv_adm_fmt($trSafeCash)) ?></strong></span>
            <span>Policy floor (100%): <strong><?= $trE(nv_adm_fmt($trLiab)) ?></strong></span>
            <span>Buffer headroom: <strong style="color:var(--nv-good,#0a8f5e)"><?= $trE(nv_adm_fmt($trSafeCash - $trLiab)) ?></strong></span>
        </div>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Multi-currency liquidity matrix</h2>
                <small>Available vs committed pool balances (USD equivalent) and corridor utilization</small>
            </div>
            <span class="nv-pill is-info"><?= count($trCcyRows) ?> currencies</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Currency</th>
                        <th class="is-right">Available (USD eq.)</th>
                        <th class="is-right">Committed (USD eq.)</th>
                        <th class="is-right">Total pool</th>
                        <th>Utilization %</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="tr-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="tr-modal" hidden role="dialog" aria-modal="true" aria-labelledby="tr-m-title">
    <div class="nv-adm-dm-box">
        <div class="nv-adm-dm-in">
            <div style="display:flex;justify-content:space-between;gap:12px">
                <h3 id="tr-m-title" style="margin:0;font-size:17px">Request treasury rebalance</h3>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="tr-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="tr-form" style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
                <div class="nv-adm-trs-notice">
                    <strong>4-Eyes Queued Movement:</strong> Submitting this request queues a pending treasury transfer for independent maker-checker sign-off. No bank funds move automatically.
                </div>
                <div>
                    <label for="tr-action" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Movement type</label>
                    <select id="tr-action" name="action_type" class="nv-adm-trs-sel">
                        <option value="Provider prepayment top-up">Provider prepayment top-up</option>
                        <option value="Inter-currency rebalance">Inter-currency rebalance</option>
                        <option value="Safeguarding transfer">Safeguarding transfer</option>
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <div>
                        <label for="tr-ccy" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Currency pool</label>
                        <select id="tr-ccy" name="currency" class="nv-adm-trs-sel">
                            <?php foreach ($trCcyRows as $c): ?>
                                <option value="<?= $trE($c['code']) ?>"><?= $trE($c['code']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="tr-amt" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Amount (USD eq.)</label>
                        <input id="tr-amt" name="amount_usd" type="number" min="1" step="0.01" required class="nv-adm-trs-in" placeholder="5000.00">
                    </div>
                </div>
                <div>
                    <label for="tr-dest" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Destination account / supplier</label>
                    <select id="tr-dest" name="destination" class="nv-adm-trs-sel">
                        <option value="Reloadly">Reloadly (Prepayment)</option>
                        <option value="DT One">DT One (Prepayment)</option>
                        <option value="Tillo">Tillo (Prepayment)</option>
                        <option value="eSIM Go">eSIM Go (Prepayment)</option>
                        <option value="Operating Bank (USD)">Operating Bank (USD)</option>
                        <option value="Safeguarding Bank Account">Safeguarding Bank Account</option>
                    </select>
                </div>
                <div>
                    <label for="tr-ref" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Reference note (optional)</label>
                    <input id="tr-ref" name="reference" type="text" class="nv-adm-trs-in" placeholder="e.g. Week 52 float replenishment">
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="tr-m-cancel" style="height:36px;padding:0 14px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$trCan ? ' disabled' : '' ?>>Continue to audit sign-off</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($trPayload, $trFlags) ?>;
    const body = document.getElementById('tr-body');
    const modal = document.getElementById('tr-modal');
    const form = document.getElementById('tr-form');
    const ccySel = document.getElementById('tr-ccy');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        return '$' + Math.abs(Number(n || 0)).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function openModal(presetCcy) {
        if (!data.canManage) return;
        if (presetCcy && ccySel) ccySel.value = presetCcy;
        document.getElementById('tr-m-title').textContent = presetCcy
            ? ('Rebalance ' + presetCcy + ' liquidity pool')
            : 'Request treasury rebalance / top-up';
        modal.hidden = false;
    }
    function closeModal() { modal.hidden = true; }

    function render() {
        if (!body) return;
        body.innerHTML = '';
        (data.currencies || []).forEach((c) => {
            const pct = Number(c.util_pct || 0);
            const barCls = pct >= 40 ? 'is-high' : (pct >= 25 ? 'is-mid' : 'is-low');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><span style="display:inline-flex;align-items:center;gap:9px"><span class="nv-adm-trs-flag">' + c.flag_svg + '</span><b class="nv-mono">' + esc(c.code) + '</b></span></td>' +
                '<td class="is-right nv-adm-trs-num"><b>' + esc(fmtUsd(c.available)) + '</b></td>' +
                '<td class="is-right nv-adm-trs-num" style="color:var(--nv-muted)">' + esc(fmtUsd(c.committed)) + '</td>' +
                '<td class="is-right nv-adm-trs-num">' + esc(fmtUsd(c.pool)) + '</td>' +
                '<td><span class="nv-adm-trs-uwrap"><span class="nv-adm-trs-ubar" aria-hidden="true"><span class="nv-adm-trs-ufill ' + barCls + '" style="width:' + Math.min(100, Math.max(4, pct)) + '%"></span></span><span class="nv-mono" style="font-weight:600;font-size:12px">' + esc(pct.toFixed(1)) + '%</span></span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px"' + (!data.canManage ? ' disabled' : '') + '>Rebalance</button></td>';
            tr.querySelector('button').addEventListener('click', () => openModal(c.code));
            body.appendChild(tr);
        });
    }

    document.getElementById('tr-open-btn')?.addEventListener('click', () => openModal(''));
    document.getElementById('tr-m-close')?.addEventListener('click', closeModal);
    document.getElementById('tr-m-cancel')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!data.canManage) return;
        const fd = new FormData(form);
        const action_type = String(fd.get('action_type') || 'Inter-currency rebalance');
        const currency = String(fd.get('currency') || 'USD');
        const amount_usd = Number(fd.get('amount_usd') || 0);
        const destination = String(fd.get('destination') || '');
        const reference = String(fd.get('reference') || '').trim();
        if (!(Number.isFinite(amount_usd) && amount_usd > 0)) {
            window.nvAdminUi.toast('Enter a valid positive amount.');
            return;
        }
        closeModal();
        window.nvAdminUi.openAuditReasonModal({
            title: 'Queue ' + action_type + ' (' + currency + ')',
            desc: fmtUsd(amount_usd) + ' to ' + destination + '. Requires independent 4-eyes approval before execution.',
            confirmLabel: 'Queue rebalance',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('treasury.rebalance', {
                    action_type, currency, amount_usd, destination, reference, reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Request failed.');
                    return false;
                }
                form.reset();
                window.nvAdminUi.toast(action_type + ' (' + fmtUsd(amount_usd) + ' ' + currency + ') queued for 4-eyes approval.');
                return true;
            },
        });
    });

    render();
})();
</script>
