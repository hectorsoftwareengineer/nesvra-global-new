<?php

declare(strict_types=1);
/**
 * Admin Executive Overview (app/admin/pages/overview.php)
 * 360-degree platform control plane summary hydrated strictly via nv_adm_get_*() getters.
 */

$ovE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ovIsPreview = (trim((string) ($nvAdmApi['endpoint_base'] ?? '')) === '');
$ovProfile   = nv_adm_get_profile();
$ovExec      = nv_adm_get_executive();
$ovProviders = nv_adm_get_providers();
$ovIncidents = nv_adm_get_incidents();
$ovKyc       = nv_adm_get_kyc();
$ovSettle    = nv_adm_get_settlements();

$ovKpis    = is_array($ovExec['kpis'] ?? null) ? $ovExec['kpis'] : [];
$ovMonthly = is_array($ovExec['monthly'] ?? null) ? array_values($ovExec['monthly']) : [];
$ovDivs    = is_array($ovExec['divisions'] ?? null) ? array_values($ovExec['divisions']) : [];
$ovTopCtry = is_array($ovExec['top_countries'] ?? null) ? array_values($ovExec['top_countries']) : [];
$ovRoleKey = (string) ($ovProfile['role_key'] ?? 'super_admin');

$ovSuppliers = is_array($ovProviders['suppliers'] ?? null) ? $ovProviders['suppliers'] : [];
$ovPendingKyc = count(array_filter($ovKyc, static fn(array $k): bool => stripos((string) ($k['status'] ?? ''), 'Approved') === false));
$ovPendingSettle = count(array_filter($ovSettle, static fn(array $s): bool => stripos((string) ($s['status'] ?? ''), 'Approved') === false));

$ovCards = [
    ['label' => 'Gross transaction value', 'value' => nv_adm_fmt((float) ($ovKpis['gtv_usd'] ?? 0)),         'sub' => ($ovKpis['gtv_delta'] ?? '') . ' vs prior period', 'tone' => 'blue',    'icon' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
    ['label' => 'Platform revenue',        'value' => nv_adm_fmt((float) ($ovKpis['revenue_usd'] ?? 0)),     'sub' => ($ovKpis['revenue_delta'] ?? '') . ' gross margin',  'tone' => 'emerald', 'icon' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>'],
    ['label' => 'Realised profit',         'value' => nv_adm_fmt((float) ($ovKpis['profit_usd'] ?? 0)),      'sub' => ($ovKpis['profit_delta'] ?? '') . ' net of costs',   'tone' => 'orange',  'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10"/><path d="M9 10h6"/><path d="M9 14h6"/>'],
    ['label' => 'Wallet liabilities',      'value' => nv_adm_fmt((float) ($ovKpis['liabilities_usd'] ?? 0)), 'sub' => 'Safeguarded across currencies',                     'tone' => 'violet',  'icon' => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>'],
    ['label' => 'Successful fulfilment',   'value' => number_format((float) ($ovKpis['fulfilment_pct'] ?? 0), 1) . '%', 'sub' => 'Cross-channel SLA average',              'tone' => 'emerald', 'icon' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>'],
    ['label' => 'Pending orders',          'value' => number_format((int) ($ovKpis['pending_orders'] ?? 0)), 'sub' => 'Awaiting payment or carrier ack',                   'tone' => 'amber',   'icon' => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>'],
    ['label' => 'Unknown outcomes',        'value' => number_format((int) ($ovKpis['unknown_orders'] ?? 0)), 'sub' => 'Status checks locked before retry',                 'tone' => 'rose',    'icon' => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>'],
    ['label' => 'Refunds & reversals',     'value' => nv_adm_fmt((float) ($ovKpis['refunds_usd'] ?? 0)),     'sub' => ($ovKpis['refunds_delta'] ?? '') . ' vs prior period','tone' => 'blue',   'icon' => '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>'],
];

$ovPayload = ['monthly' => $ovMonthly];
$ovJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ov { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-rbar {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px 14px;
    padding: 11px 16px; border-radius: 14px; border: 1.5px dashed rgba(255, 138, 0, 0.54);
    background: rgba(255, 138, 0, 0.06);
}
html[data-theme="dark"] .nv-adm-rbar { background: rgba(255, 138, 0, 0.11); }
.nv-adm-rbar__lbl { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--nv-accent-text, #c26500); }
.nv-adm-rbar__badge {
    height: 22px; padding: 0 8px; border-radius: 999px; display: inline-flex; align-items: center;
    background: #ff8a00; color: #fff; font-size: 10.5px; font-weight: 700; text-transform: uppercase;
}
.nv-adm-rbar__btns { display: flex; flex-wrap: wrap; gap: 6px; }
.nv-adm-rbtn {
    height: 29px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11.5px; font-weight: 600; cursor: pointer;
}
.nv-adm-rbtn.is-active { background: #151518; border-color: #151518; color: #fff; }
html[data-theme="dark"] .nv-adm-rbtn.is-active { background: #ff8a00; border-color: #ff8a00; color: #fff; }

.nv-adm-toolbar { display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap; }
.nv-adm-sel {
    height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600;
}

.nv-adm-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--ad-bg); color: var(--ad-fg);
}
.nv-adm-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.ad-tone-blue    { --ad-bg: rgba(43, 91, 255, 0.12);  --ad-fg: #2b5bff; }
.ad-tone-emerald { --ad-bg: rgba(10, 143, 94, 0.12);  --ad-fg: #0a8f5e; }
.ad-tone-orange  { --ad-bg: rgba(255, 138, 0, 0.14);  --ad-fg: #c26500; }
.ad-tone-violet  { --ad-bg: rgba(123, 92, 250, 0.13); --ad-fg: #6d4aff; }
.ad-tone-amber   { --ad-bg: rgba(245, 158, 11, 0.14); --ad-fg: #b45309; }
.ad-tone-rose    { --ad-bg: rgba(225, 29, 72, 0.12);  --ad-fg: #be123c; }
html[data-theme="dark"] .ad-tone-blue    { --ad-bg: rgba(96, 165, 250, 0.18); --ad-fg: #93c5fd; }
html[data-theme="dark"] .ad-tone-emerald { --ad-bg: rgba(52, 211, 153, 0.18); --ad-fg: #6ee7b7; }
html[data-theme="dark"] .ad-tone-orange  { --ad-bg: rgba(255, 168, 58, 0.2);  --ad-fg: #ffb04d; }
html[data-theme="dark"] .ad-tone-violet  { --ad-bg: rgba(167, 139, 250, 0.18);--ad-fg: #c4b5fd; }
html[data-theme="dark"] .ad-tone-amber   { --ad-bg: rgba(245, 189, 92, 0.18); --ad-fg: #f5bd5c; }
html[data-theme="dark"] .ad-tone-rose    { --ad-bg: rgba(251, 113, 133, 0.18);--ad-fg: #fda4af; }

.nv-adm-mid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(290px, 1fr); gap: 18px; align-items: stretch; }
.nv-adm-chart { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px; align-items: end; height: 220px; padding: 24px 8px 0; }
.nv-adm-bcol { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; }
.nv-adm-bpairs { display: flex; align-items: flex-end; gap: 6px; height: 170px; }
.nv-adm-bar { width: 18px; border-radius: 6px 6px 2px 2px; transition: height .35s var(--nv-ease); }
.nv-adm-bar--gtv { background: linear-gradient(180deg, #5290f8 0%, #2b5bff 100%); }
.nv-adm-bar--rev { background: linear-gradient(180deg, #34d399 0%, #059669 100%); }
.nv-adm-blbl { margin-top: 8px; font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); }
.nv-adm-btip {
    position: absolute; top: 0; left: 50%; transform: translateX(-50%); white-space: nowrap;
    padding: 5px 8px; border-radius: 8px; background: #151518; color: #fff; font-size: 11px;
    opacity: 0; pointer-events: none; transition: opacity .15s ease; z-index: 6;
}
.nv-adm-bcol:hover .nv-adm-btip { opacity: 1; }

.nv-adm-divlist { display: flex; flex-direction: column; gap: 12px; }
.nv-adm-drow__top { display: flex; justify-content: space-between; font-size: 12.5px; font-weight: 600; color: var(--nv-ink); margin-bottom: 5px; }
.nv-adm-track { height: 8px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-adm-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2b5bff 0%, #60a5fa 100%); }
.nv-adm-fill.is-orange { background: linear-gradient(90deg, #ff8a00 0%, #ffb04d 100%); }
.nv-adm-fill.is-emerald { background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }

.nv-adm-bot { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
.nv-adm-listrow {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 10px 0; border-bottom: 1px solid var(--nv-line); font-size: 12.5px;
}
.nv-adm-listrow:last-child { border-bottom: 0; padding-bottom: 0; }
.nv-adm-flag { width: 20px; height: 20px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-qlinks { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 10px; }
.nv-adm-qlink {
    display: flex; align-items: center; justify-content: center; gap: 6px; height: 40px; padding: 0 10px;
    border-radius: 12px; background: var(--nv-card); border: 1px solid var(--nv-line);
    text-decoration: none; color: var(--nv-ink); font-size: 12.5px; font-weight: 600;
}
.nv-adm-qlink:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }

@media (max-width: 1180px) { .nv-adm-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .nv-adm-mid, .nv-adm-bot { grid-template-columns: minmax(0, 1fr); } .nv-adm-qlinks { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-kgrid, .nv-adm-qlinks { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-ov">
    <?php if ($ovIsPreview): ?>
        <div class="nv-adm-rbar" role="region" aria-label="Preview admin role switcher">
            <span class="nv-adm-rbar__lbl"><span class="nv-adm-rbar__badge">Preview</span><span>Simulate Admin RBAC role:</span></span>
            <div class="nv-adm-rbar__btns">
                <?php foreach ([
                    'super_admin' => 'Super Admin',
                    'finance'     => 'Finance',
                    'operations'  => 'Ops',
                    'compliance'  => 'Compliance',
                    'content'     => 'Content',
                    'read_only'   => 'Read only',
                ] as $rk => $rl): ?>
                    <button type="button" class="nv-adm-rbtn<?= $ovRoleKey === $rk ? ' is-active' : '' ?>" data-adm-role="<?= $ovE($rk) ?>"><?= $ovE($rl) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="nv-adm-toolbar">
        <select id="nv-adm-range" class="nv-adm-sel" aria-label="Date range">
            <option value="30d">Last 30 days</option>
            <option value="7d">Last 7 days</option>
            <option value="qtr">This quarter</option>
            <option value="ytd">Year to date</option>
        </select>
        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-adm-export" style="height:36px;padding:0 16px;font-size:12.5px">Export executive CSV</button>
    </div>

    <section class="nv-adm-kgrid" aria-label="Executive KPIs">
        <?php foreach ($ovCards as $c): ?>
            <article class="nv-adm-kcard ad-tone-<?= $ovE($c['tone']) ?>">
                <div class="nv-adm-kcard__top">
                    <span class="nv-adm-kcard__lbl"><?= $ovE($c['label']) ?></span>
                    <span class="nv-adm-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $c['icon'] ?></svg></span>
                </div>
                <b class="nv-adm-kcard__val"><?= $ovE($c['value']) ?></b>
                <span class="nv-adm-kcard__sub"><?= $ovE($c['sub']) ?></span>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="nv-adm-mid">
        <section class="nv-card" aria-label="GTV and revenue trend">
            <div class="nv-chead">
                <div>
                    <h2>GTV &amp; revenue trend</h2>
                    <small>Monthly gross transaction value (blue) and platform revenue (emerald)</small>
                </div>
                <span class="nv-pill is-info">Jun - Nov</span>
            </div>
            <div class="nv-adm-chart" id="nv-adm-chart"></div>
        </section>

        <section class="nv-card" aria-label="Revenue by division">
            <div class="nv-chead">
                <div>
                    <h2>Revenue by division</h2>
                    <small>Share of platform margin across active product lines</small>
                </div>
            </div>
            <div class="nv-adm-divlist">
                <?php foreach ($ovDivs as $d):
                    $cls = $d['tone'] === 'orange' ? 'is-orange' : ($d['tone'] === 'emerald' ? 'is-emerald' : '');
                ?>
                    <div>
                        <div class="nv-adm-drow__top"><span><?= $ovE($d['name']) ?></span><span class="nv-mono"><?= $ovE($d['share']) ?>%</span></div>
                        <div class="nv-adm-track"><div class="nv-adm-fill <?= $ovE($cls) ?>" style="width:<?= $ovE($d['share']) ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <div class="nv-adm-bot">
        <section class="nv-card">
            <div class="nv-chead"><h2>Provider health</h2><a href="./?page=providers" class="nv-link-pill">Manage</a></div>
            <?php foreach (array_slice($ovSuppliers, 0, 5) as $sp): ?>
                <div class="nv-adm-listrow">
                    <span><b><?= $ovE($sp['name']) ?></b> <small style="color:var(--nv-muted)">&middot; <?= $ovE($sp['p95']) ?>ms</small></span>
                    <span class="nv-pill <?= strcasecmp($sp['status'], 'Healthy') === 0 ? 'is-good' : 'is-warn' ?>"><?= $ovE($sp['status']) ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="nv-card">
            <div class="nv-chead"><h2>Top markets</h2><a href="./?page=markets" class="nv-link-pill">Markets</a></div>
            <?php foreach ($ovTopCtry as $tc): ?>
                <div class="nv-adm-listrow">
                    <span style="display:inline-flex;align-items:center;gap:8px">
                        <span class="nv-adm-flag"><?= nv_adm_flag_svg((string) $tc['code']) ?></span>
                        <b><?= $ovE($tc['name']) ?></b>
                    </span>
                    <span class="nv-mono" style="font-weight:700"><?= $ovE($tc['share']) ?>%</span>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="nv-card">
            <div class="nv-chead"><h2>Approvals &amp; incidents</h2><a href="./?page=kyc" class="nv-link-pill">Review</a></div>
            <div class="nv-adm-listrow"><span>Pending KYC / KYB reviews</span><a href="./?page=kyc" class="nv-pill is-warn" style="text-decoration:none"><?= $ovE($ovPendingKyc) ?> pending</a></div>
            <div class="nv-adm-listrow"><span>Settlements awaiting sign-off</span><a href="./?page=settlements" class="nv-pill is-info" style="text-decoration:none"><?= $ovE($ovPendingSettle) ?> due</a></div>
            <?php foreach (array_slice($ovIncidents, 0, 2) as $inc): ?>
                <div class="nv-adm-listrow">
                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= $ovE($inc['provider'] . ': ' . $inc['title']) ?></span>
                    <span class="nv-pill <?= strcasecmp($inc['severity'], 'Major') === 0 ? 'is-bad' : 'is-warn' ?>"><?= $ovE($inc['status']) ?></span>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <nav class="nv-adm-qlinks" aria-label="Quick admin shortcuts">
        <a class="nv-adm-qlink" href="./?page=modules">Module controls</a>
        <a class="nv-adm-qlink" href="./?page=kyc">KYC queue</a>
        <a class="nv-adm-qlink" href="./?page=settlements">Settlements</a>
        <a class="nv-adm-qlink" href="./?page=inventory">Code vault</a>
        <a class="nv-adm-qlink" href="./?page=rihana">Rihana AI</a>
        <a class="nv-adm-qlink" href="./?page=audit">Audit log</a>
    </nav>
</div>

<script>
(() => {
    const data = <?= json_encode($ovPayload, $ovJsonFlags) ?>;
    const chartEl = document.getElementById('nv-adm-chart');

    document.querySelectorAll('[data-adm-role]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const role = btn.getAttribute('data-adm-role') || 'super_admin';
            document.cookie = 'nv_admin_role=' + encodeURIComponent(role) + '; path=/; max-age=31536000; SameSite=Lax';
            window.location.reload();
        });
    });

    if (chartEl) {
        const rows = Array.isArray(data.monthly) ? data.monthly : [];
        const maxGtv = Math.max(1, ...rows.map((r) => Number(r.gtv || 0)));
        const maxRev = Math.max(1, ...rows.map((r) => Number(r.revenue || 0)));
        rows.forEach((r) => {
            const col = document.createElement('div');
            col.className = 'nv-adm-bcol';
            const tip = document.createElement('div');
            tip.className = 'nv-adm-btip';
            tip.textContent = r.month + ' | GTV $' + Number(r.gtv).toLocaleString() + ' | Rev $' + Number(r.revenue).toLocaleString();
            const pair = document.createElement('div');
            pair.className = 'nv-adm-bpairs';
            const b1 = document.createElement('div');
            b1.className = 'nv-adm-bar nv-adm-bar--gtv';
            b1.style.height = Math.max(10, Math.round((r.gtv / maxGtv) * 165)) + 'px';
            const b2 = document.createElement('div');
            b2.className = 'nv-adm-bar nv-adm-bar--rev';
            b2.style.height = Math.max(8, Math.round((r.revenue / maxRev) * 115)) + 'px';
            pair.appendChild(b1); pair.appendChild(b2);
            const lbl = document.createElement('span');
            lbl.className = 'nv-adm-blbl'; lbl.textContent = r.month;
            col.appendChild(tip); col.appendChild(pair); col.appendChild(lbl);
            chartEl.appendChild(col);
        });
    }

    const expBtn = document.getElementById('nv-adm-export');
    if (expBtn) {
        expBtn.addEventListener('click', () => {
            const lines = ['"Month","GTV USD","Revenue USD","Cost USD","Profit USD"'];
            (data.monthly || []).forEach((r) => {
                lines.push([r.month, r.gtv, r.revenue, r.cost, r.profit].map((v) => '"' + String(v) + '"').join(','));
            });
            const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'nesvra-executive-overview.csv';
            document.body.appendChild(a); a.click(); document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            if (window.nvAdminUi) window.nvAdminUi.toast('Exported executive overview CSV.');
        });
    }
})();
</script>
