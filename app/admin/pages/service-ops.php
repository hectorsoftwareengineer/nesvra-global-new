<?php

declare(strict_types=1);
/**
 * Admin Service Ops & SLA Breakdown (app/admin/pages/service-ops.php)
 * Dedicated single-function view for per-service SLA latency and fulfilment breakdown.
 */

$soE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$soRows = array_values(nv_adm_get_orders());

$soSlaMap = [
    'Airtime'     => ['p95_ms' => 1240, 'target_ms' => 1000, 'sla_pct' => 97.8, 'primary' => 'Reloadly'],
    'Gift card'   => ['p95_ms' => 540,  'target_ms' => 900,  'sla_pct' => 99.4, 'primary' => 'Tillo'],
    'eSIM'        => ['p95_ms' => 1890, 'target_ms' => 1500, 'sla_pct' => 96.4, 'primary' => 'eSIM Go'],
    'Gaming'      => ['p95_ms' => 610,  'target_ms' => 900,  'sla_pct' => 99.1, 'primary' => 'Tillo'],
    'Bills'       => ['p95_ms' => 1120, 'target_ms' => 1400, 'sla_pct' => 98.7, 'primary' => 'VTpass'],
    'Mobile data' => ['p95_ms' => 680,  'target_ms' => 1000, 'sla_pct' => 99.1, 'primary' => 'DT One'],
];

$soServices = [];
$soTotalVol = 0.0;
foreach ($soRows as $row) {
    $svc = trim((string) ($row['service'] ?? 'Other'));
    if ($svc === '') {
        $svc = 'Other';
    }
    if (!isset($soServices[$svc])) {
        $bench = $soSlaMap[$svc] ?? ['p95_ms' => 820, 'target_ms' => 1200, 'sla_pct' => 98.5, 'primary' => (string) ($row['provider'] ?? 'Multi')];
        $soServices[$svc] = [
            'service'    => $svc,
            'total'      => 0,
            'completed'  => 0,
            'pending'    => 0,
            'failed'     => 0,
            'unknown'    => 0,
            'volume_usd' => 0.0,
            'providers'  => [],
            'p95_ms'     => $bench['p95_ms'],
            'target_ms'  => $bench['target_ms'],
            'sla_pct'    => $bench['sla_pct'],
            'primary'    => $bench['primary'],
        ];
    }
    $amt = (float) ($row['amount_usd'] ?? 0);
    $soServices[$svc]['total']++;
    $soServices[$svc]['volume_usd'] += $amt;
    $soTotalVol += $amt;

    $prov = trim((string) ($row['provider'] ?? ''));
    if ($prov !== '' && !in_array($prov, $soServices[$svc]['providers'], true)) {
        $soServices[$svc]['providers'][] = $prov;
    }
    $st = strtolower(trim((string) ($row['status'] ?? '')));
    if ($st === 'completed') {
        $soServices[$svc]['completed']++;
    } elseif ($st === 'pending') {
        $soServices[$svc]['pending']++;
    } elseif ($st === 'failed') {
        $soServices[$svc]['failed']++;
    } elseif ($st === 'unknown') {
        $soServices[$svc]['unknown']++;
    }
}
$soList = array_values($soServices);
usort($soList, static fn(array $a, array $b): int => $b['volume_usd'] <=> $a['volume_usd']);

$soHealthy = 0;
$soWatch = 0;
foreach ($soList as $sv) {
    if ((int) $sv['p95_ms'] > (int) $sv['target_ms']) {
        $soWatch++;
    } else {
        $soHealthy++;
    }
}
?>
<style>
.nv-adm-so { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-so-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-so-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-so-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-so-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-so-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--so-bg); color: var(--so-fg);
}
.nv-adm-so-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-so-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-so-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.so-tone-blue    { --so-bg: rgba(43, 91, 255, 0.12);  --so-fg: #2b5bff; }
.so-tone-emerald { --so-bg: rgba(10, 143, 94, 0.12);  --so-fg: #0a8f5e; }
.so-tone-amber   { --so-bg: rgba(245, 158, 11, 0.14); --so-fg: #b45309; }
.so-tone-violet  { --so-bg: rgba(123, 92, 250, 0.13); --so-fg: #6d4aff; }
html[data-theme="dark"] .so-tone-blue    { --so-bg: rgba(96, 165, 250, 0.18); --so-fg: #93c5fd; }
html[data-theme="dark"] .so-tone-emerald { --so-bg: rgba(52, 211, 153, 0.18); --so-fg: #6ee7b7; }
html[data-theme="dark"] .so-tone-amber   { --so-bg: rgba(245, 189, 92, 0.18); --so-fg: #f5bd5c; }
html[data-theme="dark"] .so-tone-violet  { --so-bg: rgba(167, 139, 250, 0.18);--so-fg: #c4b5fd; }

.nv-adm-so .nv-table th:first-child, .nv-adm-so .nv-table td:first-child { padding-left: 20px; }
.nv-adm-so .nv-table th:last-child, .nv-adm-so .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-so-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-so-track { height: 7px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; min-width: 90px; margin-top: 5px; }
.nv-adm-so-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }
.nv-adm-so-fill.is-warn { background: linear-gradient(90deg, #d97706 0%, #fbbf24 100%); }
.nv-adm-so-fill.is-bad  { background: linear-gradient(90deg, #be123c 0%, #fb7185 100%); }
.nv-adm-so-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }
@media (max-width: 1080px) { .nv-adm-so-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-so-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-so">
    <section class="nv-adm-so-kgrid" aria-label="Service ops KPIs">
        <article class="nv-adm-so-kcard so-tone-blue">
            <div class="nv-adm-so-kcard__top">
                <span class="nv-adm-so-kcard__lbl">Active services</span>
                <span class="nv-adm-so-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
            </div>
            <b class="nv-adm-so-kcard__val"><?= $soE(number_format(count($soList))) ?></b>
            <span class="nv-adm-so-kcard__sub">Monitored fulfilment verticals</span>
        </article>
        <article class="nv-adm-so-kcard so-tone-emerald">
            <div class="nv-adm-so-kcard__top">
                <span class="nv-adm-so-kcard__lbl">Within SLA target</span>
                <span class="nv-adm-so-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-so-kcard__val"><?= $soE(number_format($soHealthy)) ?></b>
            <span class="nv-adm-so-kcard__sub">p95 latency within threshold</span>
        </article>
        <article class="nv-adm-so-kcard so-tone-amber">
            <div class="nv-adm-so-kcard__top">
                <span class="nv-adm-so-kcard__lbl">Watch / Breached</span>
                <span class="nv-adm-so-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-so-kcard__val"><?= $soE(number_format($soWatch)) ?></b>
            <span class="nv-adm-so-kcard__sub">p95 latency above target</span>
        </article>
        <article class="nv-adm-so-kcard so-tone-violet">
            <div class="nv-adm-so-kcard__top">
                <span class="nv-adm-so-kcard__lbl">Sampled order volume</span>
                <span class="nv-adm-so-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-so-kcard__val"><?= $soE(nv_adm_fmt($soTotalVol)) ?></b>
            <span class="nv-adm-so-kcard__sub"><?= $soE(number_format(count($soRows))) ?> orders aggregated</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Per-service fulfilment &amp; SLA breakdown</h2>
                <small>Aggregated dynamically from current order volume alongside provider p95 latency benchmarks</small>
            </div>
            <a href="../ops/index?page=fulfilment" class="nv-link-pill">Open Ops Fulfilment &rarr;</a>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Primary / Active Providers</th>
                        <th class="is-right">Orders</th>
                        <th class="is-right">Volume (USD)</th>
                        <th>Outcome mix</th>
                        <th class="is-right">SLA p95 latency</th>
                        <th>Success SLA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($soList)): ?>
                        <tr><td colspan="7" class="nv-adm-so-empty">No order data available for service breakdown.</td></tr>
                    <?php else: ?>
                        <?php foreach ($soList as $sv):
                            $slaPct = (float) $sv['sla_pct'];
                            $p95 = (int) $sv['p95_ms'];
                            $target = (int) $sv['target_ms'];
                            $latBreached = $p95 > $target;
                            $fillCls = $slaPct >= 98.5 ? '' : ($slaPct >= 97.0 ? 'is-warn' : 'is-bad');
                            $provStr = !empty($sv['providers']) ? implode(', ', $sv['providers']) : (string) $sv['primary'];
                        ?>
                            <tr>
                                <td data-label="Service"><b><?= $soE($sv['service']) ?></b></td>
                                <td data-label="Providers">
                                    <span style="font-size:12.5px;color:var(--nv-ink-2)"><?= $soE($provStr) ?></span>
                                    <div class="nv-adm-so-sub">Primary: <?= $soE($sv['primary']) ?></div>
                                </td>
                                <td class="is-right nv-mono" data-label="Orders"><b><?= $soE($sv['total']) ?></b></td>
                                <td class="is-right nv-mono" data-label="Volume"><?= $soE(nv_adm_fmt((float) $sv['volume_usd'])) ?></td>
                                <td data-label="Outcome mix">
                                    <span style="font-size:12px;color:var(--nv-muted)">
                                        <?= $soE($sv['completed']) ?> ok &middot; <?= $soE($sv['pending']) ?> pend &middot; <?= $soE($sv['failed']) ?> fail &middot; <?= $soE($sv['unknown']) ?> unk
                                    </span>
                                </td>
                                <td class="is-right" data-label="SLA p95 latency">
                                    <span class="nv-mono" style="font-weight:700;color:<?= $latBreached ? 'var(--nv-bad,#be123c)' : 'var(--nv-ink)' ?>"><?= $soE(number_format($p95)) ?>ms</span>
                                    <div class="nv-adm-so-sub">Target &le; <?= $soE(number_format($target)) ?>ms</div>
                                </td>
                                <td data-label="Success SLA" style="min-width:130px">
                                    <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700">
                                        <span><?= $soE(number_format($slaPct, 1)) ?>%</span>
                                        <span class="nv-pill <?= $latBreached ? 'is-warn' : 'is-good' ?>" style="height:20px;padding:0 7px;font-size:10.5px"><?= $latBreached ? 'Watch' : 'Healthy' ?></span>
                                    </div>
                                    <div class="nv-adm-so-track"><div class="nv-adm-so-fill <?= $soE($fillCls) ?>" style="width:<?= $soE(min(100, max(10, $slaPct))) ?>%"></div></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
