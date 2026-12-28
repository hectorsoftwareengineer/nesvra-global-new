<?php

declare(strict_types=1);
/**
 * Admin Core Services Health (app/admin/pages/health.php)
 * Dedicated single-function view for core platform services status, uptime, and median latency.
 */

$hlE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$hlData = nv_adm_get_health();
$hlServices = is_array($hlData['services'] ?? null) ? array_values($hlData['services']) : [];

$hlTotal = count($hlServices);
$hlOperational = 0;
$hlDegraded = 0;
$hlLatSum = 0;
foreach ($hlServices as $s) {
    if (strcasecmp((string) ($s['status'] ?? ''), 'Operational') === 0) {
        $hlOperational++;
    } else {
        $hlDegraded++;
    }
    $hlLatSum += (int) ($s['latency_ms'] ?? 0);
}
$hlAvgLat = $hlTotal > 0 ? (int) round($hlLatSum / $hlTotal) : 0;
?>
<style>
.nv-adm-hl { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-hl-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-hl-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-hl-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-hl-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-hl-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--hl-bg); color: var(--hl-fg);
}
.nv-adm-hl-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-hl-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-hl-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.hl-tone-blue    { --hl-bg: rgba(43, 91, 255, 0.12);  --hl-fg: #2b5bff; }
.hl-tone-emerald { --hl-bg: rgba(10, 143, 94, 0.12);  --hl-fg: #0a8f5e; }
.hl-tone-amber   { --hl-bg: rgba(245, 158, 11, 0.14); --hl-fg: #b45309; }
.hl-tone-violet  { --hl-bg: rgba(123, 92, 250, 0.13); --hl-fg: #6d4aff; }
html[data-theme="dark"] .hl-tone-blue    { --hl-bg: rgba(96, 165, 250, 0.18); --hl-fg: #93c5fd; }
html[data-theme="dark"] .hl-tone-emerald { --hl-bg: rgba(52, 211, 153, 0.18); --hl-fg: #6ee7b7; }
html[data-theme="dark"] .hl-tone-amber   { --hl-bg: rgba(245, 189, 92, 0.18); --hl-fg: #f5bd5c; }
html[data-theme="dark"] .hl-tone-violet  { --hl-bg: rgba(167, 139, 250, 0.18);--hl-fg: #c4b5fd; }

.nv-adm-sgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-scard { padding: 18px; display: flex; flex-direction: column; gap: 10px; }
.nv-adm-scard__top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
.nv-adm-skv { display: flex; justify-content: space-between; font-size: 12.5px; color: var(--nv-muted); }
.nv-adm-skv strong { color: var(--nv-ink); font-family: var(--nv-mono); }
@media (max-width: 1080px) { .nv-adm-hl-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 1020px) { .nv-adm-sgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-sgrid, .nv-adm-hl-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-hl">
    <section class="nv-adm-hl-kgrid" aria-label="Core services KPIs">
        <article class="nv-adm-hl-kcard hl-tone-blue">
            <div class="nv-adm-hl-kcard__top">
                <span class="nv-adm-hl-kcard__lbl">Monitored services</span>
                <span class="nv-adm-hl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></span>
            </div>
            <b class="nv-adm-hl-kcard__val"><?= $hlE(number_format($hlTotal)) ?></b>
            <span class="nv-adm-hl-kcard__sub">Critical platform endpoints</span>
        </article>
        <article class="nv-adm-hl-kcard hl-tone-emerald">
            <div class="nv-adm-hl-kcard__top">
                <span class="nv-adm-hl-kcard__lbl">Operational</span>
                <span class="nv-adm-hl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-hl-kcard__val"><?= $hlE(number_format($hlOperational)) ?></b>
            <span class="nv-adm-hl-kcard__sub">Within target availability</span>
        </article>
        <article class="nv-adm-hl-kcard hl-tone-amber">
            <div class="nv-adm-hl-kcard__top">
                <span class="nv-adm-hl-kcard__lbl">Degraded / Watch</span>
                <span class="nv-adm-hl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-hl-kcard__val"><?= $hlE(number_format($hlDegraded)) ?></b>
            <span class="nv-adm-hl-kcard__sub">Elevated latency or incidents</span>
        </article>
        <article class="nv-adm-hl-kcard hl-tone-violet">
            <div class="nv-adm-hl-kcard__top">
                <span class="nv-adm-hl-kcard__lbl">Avg median latency</span>
                <span class="nv-adm-hl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-hl-kcard__val"><?= $hlE(number_format($hlAvgLat)) ?>ms</b>
            <span class="nv-adm-hl-kcard__sub">Mean across core services</span>
        </article>
    </section>

    <section class="nv-adm-sgrid" aria-label="Core services status grid">
        <?php if (empty($hlServices)): ?>
            <article class="nv-card nv-adm-scard" style="grid-column:1 / -1;text-align:center;color:var(--nv-muted);font-size:13px">No core service telemetry available.</article>
        <?php else: ?>
            <?php foreach ($hlServices as $s):
                $isOk = strcasecmp((string) ($s['status'] ?? ''), 'Operational') === 0;
            ?>
                <article class="nv-card nv-adm-scard">
                    <div class="nv-adm-scard__top">
                        <b style="font-size:14px;color:var(--nv-ink)"><?= $hlE($s['name'] ?? '') ?></b>
                        <span class="nv-pill <?= $isOk ? 'is-good' : 'is-warn' ?>"><?= $hlE($s['status'] ?? '') ?></span>
                    </div>
                    <div class="nv-adm-skv"><span>Uptime (30d)</span><strong><?= $hlE($s['uptime'] ?? '-') ?></strong></div>
                    <div class="nv-adm-skv"><span>Median latency</span><strong><?= $hlE($s['latency_ms'] ?? 0) ?>ms</strong></div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
