<?php

declare(strict_types=1);
/**
 * Developer Usage & Limits Page (app/developer/pages/usage.php)
 * Single job: monthly quota, rate limit headroom, 429 events, and per-app 24h traffic share.
 * Scoped under .nv-dusg-*. One primary action button.
 */

$duE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$duProfile = nv_dev_get_profile();
$duMetrics = nv_dev_get_metrics();
$duApps    = nv_dev_get_apps();
$duLogs    = nv_dev_get_logs();

$duPlanName     = (string) ($duProfile['plan'] ?? 'Growth API');
$duMonthlyUsed  = max(0, (int) ($duMetrics['monthly_used'] ?? 0));
$duMonthlyQuota = max(1, (int) ($duProfile['monthly_quota'] ?? 250000));
$duQuotaPct     = min(100.0, round(($duMonthlyUsed / $duMonthlyQuota) * 100, 1));
$duRemaining    = max(0, $duMonthlyQuota - $duMonthlyUsed);
$duRpm          = (int) ($duProfile['rate_limit_rpm'] ?? 600);
$duErrRate14d   = (float) ($duMetrics['error_rate_14d'] ?? 0.0);
$duReq14d       = (int) ($duMetrics['requests_14d'] ?? 0);
$du429Logs      = array_values(array_filter($duLogs, static fn(array $r): bool => (int) ($r['status_code'] ?? 0) === 429));
$duAppsTotal    = max(1, array_sum(array_map(static fn(array $a): int => max(0, (int) ($a['req_24h'] ?? 0)), $duApps)));
?>
<style>
.nv-dusg { display: flex; flex-direction: column; gap: 18px; }
.nv-dusg-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dusg-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dusg-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); }
.nv-dusg-primary { display: inline-flex; align-items: center; height: 40px; padding: 0 18px; border-radius: 999px; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dusg-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; padding: 20px; }
.nv-dusg-kpis { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
@media (max-width: 860px) { .nv-dusg-kpis { grid-template-columns: 1fr; } }
.nv-dusg-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted, #626670); }
.nv-dusg-val { margin: 8px 0 4px; font-size: 27px; font-weight: 700; color: var(--nv-ink, #111318); font-variant-numeric: tabular-nums; }
.nv-dusg-meta { font-size: 12px; color: var(--nv-muted, #626670); }
.nv-dusg-bar { height: 10px; border-radius: 999px; background: var(--nv-surface, #f0f1f4); overflow: hidden; margin: 12px 0 8px; }
.nv-dusg-bar > span { display: block; height: 100%; border-radius: 999px; background: #FF8A00; }
.nv-dusg-h2 { margin: 0 0 12px; font-size: 15.5px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dusg-approw { margin-bottom: 12px; }
.nv-dusg-approw:last-child { margin-bottom: 0; }
.nv-dusg-apptop { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; color: var(--nv-ink, #111318); }
.nv-dusg-appbar { height: 7px; border-radius: 999px; background: var(--nv-surface, #f0f1f4); overflow: hidden; }
.nv-dusg-appbar > span { display: block; height: 100%; border-radius: 999px; background: #2B5BFF; }
.nv-dusg-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dusg-tbl th { text-align: left; padding: 10px 12px; font-size: 11.5px; text-transform: uppercase; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dusg-tbl td { padding: 12px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); }
.nv-dusg-tbl tr:last-child td { border-bottom: 0; }
.nv-dusg-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
</style>

<div class="nv-dusg">
    <header class="nv-dusg-head">
        <div>
            <h1 class="nv-dusg-title">Usage and limits</h1>
            <p class="nv-dusg-sub">Track monthly quota consumption, burst limits, and 429 throttle events on the <strong><?= $duE($duPlanName) ?></strong> plan.</p>
        </div>
        <a href="index.php?page=plan" class="nv-dusg-primary">Manage plan</a>
    </header>

    <section class="nv-dusg-kpis">
        <article class="nv-dusg-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dusg-lbl">Monthly quota used</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </span>
            </div>
            <div class="nv-dusg-val"><?= number_format($duQuotaPct, 1) ?>%</div>
            <div class="nv-dusg-meta"><?= number_format($duMonthlyUsed) ?> / <?= number_format($duMonthlyQuota) ?> requests</div>
        </article>
        <article class="nv-dusg-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dusg-lbl">Rate limit ceiling</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--violet" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </span>
            </div>
            <div class="nv-dusg-val"><?= number_format($duRpm) ?> rpm</div>
            <div class="nv-dusg-meta">Requests per minute across active apps</div>
        </article>
        <article class="nv-dusg-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dusg-lbl">14-day error rate</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </span>
            </div>
            <div class="nv-dusg-val"><?= number_format($duErrRate14d, 2) ?>%</div>
            <div class="nv-dusg-meta"><?= number_format($duReq14d) ?> total requests in window</div>
        </article>
    </section>

    <section class="nv-dusg-card">
        <h2 class="nv-dusg-h2">Quota headroom</h2>
        <div class="nv-dusg-bar"><span style="width:<?= $duQuotaPct ?>%"></span></div>
        <div class="nv-dusg-meta"><?= number_format($duRemaining) ?> included requests remaining in this billing cycle.</div>
    </section>

    <section class="nv-dusg-card">
        <h2 class="nv-dusg-h2">24-hour traffic by app</h2>
        <?php foreach ($duApps as $app): ?>
            <?php $r = max(0, (int) ($app['req_24h'] ?? 0)); $pct = round(($r / $duAppsTotal) * 100, 1); ?>
            <div class="nv-dusg-approw">
                <div class="nv-dusg-apptop">
                    <span><strong><?= $duE($app['name']) ?></strong> (<?= $duE($app['status']) ?>)</span>
                    <span><?= number_format($r) ?> req (<?= number_format($pct, 1) ?>%)</span>
                </div>
                <div class="nv-dusg-appbar"><span style="width:<?= $pct ?>%"></span></div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="nv-dusg-card">
        <h2 class="nv-dusg-h2">Recent 429 rate-limit events</h2>
        <div style="overflow-x:auto">
            <table class="nv-dusg-tbl">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Endpoint</th>
                        <th>App</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($du429Logs)): ?>
                        <tr><td colspan="4" style="color:var(--nv-muted,#626670);padding:20px 12px">No rate-limit events recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach ($du429Logs as $row): ?>
                            <tr>
                                <td class="nv-dusg-mono"><?= $duE($row['id']) ?></td>
                                <td class="nv-dusg-mono"><?= $duE($row['method']) ?> <?= $duE($row['path']) ?></td>
                                <td><?= $duE($row['app']) ?></td>
                                <td><?= $duE($row['date']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
