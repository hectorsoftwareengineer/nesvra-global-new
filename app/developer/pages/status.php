<?php

declare(strict_types=1);
/**
 * Developer API Status Page (app/developer/pages/status.php)
 * Single job: display platform component health, uptime, p95 latency, and recent notices.
 * Scoped under .nv-dsts-*. One primary action button.
 */

$dsE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dsComponents = nv_dev_get_components();
$dsDegraded = array_values(array_filter(
    $dsComponents,
    static fn(array $c): bool => strcasecmp((string) ($c['status'] ?? ''), 'Operational') !== 0
));
$dsAllGood = empty($dsDegraded);
?>
<style>
.nv-dsts { display: flex; flex-direction: column; gap: 18px; }
.nv-dsts-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dsts-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dsts-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); }
.nv-dsts-primary { display: inline-flex; align-items: center; height: 40px; padding: 0 18px; border-radius: 999px; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dsts-banner { display: flex; align-items: center; gap: 12px; padding: 16px 20px; border-radius: 16px; border: 1px solid <?= $dsAllGood ? 'rgba(16,185,129,.3)' : 'rgba(245,158,11,.35)' ?>; background: <?= $dsAllGood ? 'rgba(16,185,129,.08)' : 'rgba(245,158,11,.08)' ?>; }
.nv-dsts-dot { width: 11px; height: 11px; border-radius: 50%; flex-shrink: 0; background: <?= $dsAllGood ? '#10b981' : '#f59e0b' ?>; }
.nv-dsts-banner b { display: block; font-size: 15px; color: var(--nv-ink, #111318); }
.nv-dsts-banner small { font-size: 12.5px; color: var(--nv-muted, #626670); }
.nv-dsts-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; overflow: hidden; }
.nv-dsts-tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.nv-dsts-tbl th { text-align: left; padding: 12px 18px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dsts-tbl td { padding: 15px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); }
.nv-dsts-tbl tr:last-child td { border-bottom: 0; }
.nv-dsts-pill { display: inline-flex; align-items: center; height: 24px; padding: 0 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
.nv-dsts-pill--good { background: rgba(16,185,129,.14); color: #047857; }
.nv-dsts-pill--warn { background: rgba(245,158,11,.16); color: #b45309; }
html[data-theme="dark"] .nv-dsts-pill--good { color: #6ee7b7; }
html[data-theme="dark"] .nv-dsts-pill--warn { color: #fcd34d; }
.nv-dsts-inc { padding: 18px 20px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dsts-inc:last-child { border-bottom: 0; }
.nv-dsts-inc h3 { margin: 0 0 4px; font-size: 14px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dsts-inc p { margin: 0; font-size: 13px; color: var(--nv-muted, #626670); line-height: 1.45; }
.nv-dsts-inc small { display: inline-block; margin-top: 6px; font-size: 11.5px; color: var(--nv-muted, #626670); }
</style>

<div class="nv-dsts">
    <header class="nv-dsts-head">
        <div>
            <h1 class="nv-dsts-title">API status</h1>
            <p class="nv-dsts-sub">Live component availability, uptime metrics, and platform incident notices.</p>
        </div>
        <a href="index.php?page=console" class="nv-dsts-primary">Open Test console</a>
    </header>

    <section class="nv-dsts-banner" role="status">
        <span class="nv-dsts-dot" aria-hidden="true"></span>
        <div>
            <b><?= $dsAllGood ? 'All API systems operational' : count($dsDegraded) . ' component experiencing degraded performance' ?></b>
            <small><?= count($dsComponents) ?> monitored core services across Sandbox and Live environments.</small>
        </div>
    </section>

    <section class="nv-dsts-card">
        <table class="nv-dsts-tbl">
            <thead>
                <tr>
                    <th>Component</th>
                    <th>30-day uptime</th>
                    <th>p95 latency</th>
                    <th style="text-align:right">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dsComponents as $c): ?>
                    <?php $ok = strcasecmp((string) ($c['status'] ?? ''), 'Operational') === 0; ?>
                    <tr>
                        <td><strong><?= $dsE($c['name']) ?></strong></td>
                        <td><?= $dsE($c['uptime']) ?></td>
                        <td style="font-family:'Geist Mono',ui-monospace,monospace;font-size:12.5px"><?= (int) ($c['p95_ms'] ?? 0) ?> ms</td>
                        <td style="text-align:right">
                            <span class="nv-dsts-pill <?= $ok ? 'nv-dsts-pill--good' : 'nv-dsts-pill--warn' ?>"><?= $dsE($c['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="nv-dsts-card">
        <div class="nv-dsts-inc">
            <h3>Webhooks dispatcher elevated latency (INC-412)</h3>
            <p>Outbound webhook deliveries are experiencing elevated p95 latency (410 ms). Automatic retries remain active and no events have been dropped.</p>
            <small>Monitoring · Updated 3 hours ago</small>
        </div>
        <div class="nv-dsts-inc">
            <h3>Scheduled sandbox catalogue refresh</h3>
            <p>Completed with zero downtime across regional gift card, airtime, and eSIM endpoints.</p>
            <small>Resolved · Nov 24, 2026</small>
        </div>
    </section>
</div>
