<?php

declare(strict_types=1);
/**
 * Developer Workspace Overview (app/developer/pages/overview.php)
 * Slimmed, calm overview: Next action card, 3 compact Tostra metrics, 14-day traffic chart,
 * and compact system status strip. Zero copied shortcut tiles, checklist, or log table.
 * Scoped under .nv-dov-*. One primary action button.
 */

$dovE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dovProfile   = nv_dev_get_profile();
$dovMetrics   = nv_dev_get_metrics();
$dovDaily     = is_array($nvDevDailyUsage ?? null) ? array_values($nvDevDailyUsage) : [];
$dovChecklist = nv_dev_get_checklist();
$dovApps      = nv_dev_get_apps();
$dovWebhooks  = nv_dev_get_webhooks();
$dovComps     = nv_dev_get_components();
$dovLogs      = array_slice(nv_dev_get_logs(), 0, 6);
$dovActiveEnv = (string) ($nvDevActiveEnv ?? 'test');
$dovCurrency  = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$dovWallet    = nv_dev_get_wallet();

$dovReqToday   = (int) ($dovMetrics['requests_today'] ?? 0);
$dovReqDelta   = (float) ($dovMetrics['requests_delta_pct'] ?? 0.0);
$dovErrRate    = (float) ($dovMetrics['error_rate_today'] ?? 0.0);
$dovErrCount   = (int) ($dovMetrics['errors_today'] ?? 0);
$dovP95        = (int) ($dovMetrics['p95_ms_today'] ?? 0);
$dovWalletBal  = ($dovActiveEnv === 'live')
    ? (float) ($dovWallet['amount'] ?? 0.0)
    : (float) ($dovProfile['sandbox_balance'] ?? ($dovWallet['amount'] ?? 0.0));
$dovWalletLabel = ($dovActiveEnv === 'live') ? 'Live order wallet' : 'Sandbox balance';

// Determine next incomplete step from the 6-step path
$dovNextStep = null;
$dovDoneCount = 0;
foreach ($dovChecklist as $ck) {
    if (!empty($ck['done'])) {
        $dovDoneCount++;
    } elseif ($dovNextStep === null) {
        $dovNextStep = $ck;
    }
}
$dovTotalCount = count($dovChecklist);
if ($dovNextStep === null) {
    $dovNextTitle = 'Integration ready for traffic';
    $dovNextSub   = 'Monitor live latency, quota headroom, and webhook reliability across your apps.';
    $dovNextCta   = 'View usage and limits';
    $dovNextHref  = 'index.php?page=usage';
} else {
    $dovNextTitle = 'Next step: ' . (string) ($dovNextStep['title'] ?? 'Continue setup');
    $dovNextSub   = (string) ($dovNextStep['sub'] ?? '');
    $dovNextCta   = (string) ($dovNextStep['cta'] ?? 'Continue');
    $dovNextHref  = 'index.php?page=' . urlencode((string) ($dovNextStep['page'] ?? 'get-started'));
    if (!empty($dovNextStep['tab'])) {
        $dovNextHref .= '&tab=' . urlencode((string) $dovNextStep['tab']);
    }
}

// Traffic chart scaling
$dovMaxReq = 1;
foreach ($dovDaily as $d) {
    $v = (int) ($d['requests'] ?? 0);
    if ($v > $dovMaxReq) {
        $dovMaxReq = $v;
    }
}

// Compact system strip aggregates
$dovActiveApps = count(array_filter($dovApps, static fn(array $a): bool => strcasecmp((string) ($a['status'] ?? ''), 'Active') === 0));
$dovWhkSum = 0.0;
$dovWhkCnt = 0;
foreach ($dovWebhooks as $w) {
    if (strcasecmp((string) ($w['status'] ?? ''), 'Active') === 0) {
        $dovWhkSum += (float) ($w['success_rate'] ?? 0.0);
        $dovWhkCnt++;
    }
}
$dovWhkRate = $dovWhkCnt > 0 ? round($dovWhkSum / $dovWhkCnt, 1) : 100.0;

$dovDegraded = count(array_filter($dovComps, static fn(array $c): bool => strcasecmp((string) ($c['status'] ?? ''), 'Operational') !== 0));
$dovSysTone  = $dovDegraded > 0 ? 'warn' : 'good';
$dovSysLabel = $dovDegraded > 0 ? $dovDegraded . ' component degraded' : 'All systems operational';

$dovJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dovChecklistJson = json_encode($dovChecklist, $dovJsonFlags) ?: '[]';
?>
<style>
.nv-dov {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dov-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

.nv-dov-title {
    margin: 0;
    font-size: clamp(22px, 2.4vw, 27px);
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink, #111318);
}

.nv-dov-sub {
    margin: 5px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted, #626670);
}

.nv-dov-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 40px;
    padding: 0 18px;
    border-radius: 999px;
    background: #FF8A00;
    color: #111318;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 2px 0 rgba(180, 83, 9, 0.35);
    white-space: nowrap;
}

.nv-dov-primary:hover {
    background: #e67c00;
}

.nv-dov-card {
    background: var(--nv-card, #ffffff);
    border: 1px solid var(--nv-line, #e8e9ec);
    border-radius: 16px;
    padding: 20px;
}

.nv-dov-next {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    border-left: 4px solid #FF8A00;
}

.nv-dov-next__eyebrow {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #FF8A00;
    margin-bottom: 4px;
}

.nv-dov-next h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink, #111318);
}

.nv-dov-next p {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted, #626670);
    max-width: 620px;
}

.nv-dov-linkbtn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-surface, #f8f9fb);
    color: var(--nv-ink, #111318);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
}

.nv-dov-linkbtn:hover {
    border-color: var(--nv-ink, #111318);
}

.nv-dov-kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

@media (max-width: 900px) {
    .nv-dov-kpis {
        grid-template-columns: 1fr;
    }
}

.nv-dov-kpi__lbl {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted, #626670);
}

.nv-dov-kpi__val {
    margin: 8px 0 6px;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink, #111318);
    font-variant-numeric: tabular-nums;
}

.nv-dov-kpi__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
    color: var(--nv-muted, #626670);
}

.nv-dov-kpi__foot a {
    color: #2B5BFF;
    font-weight: 600;
    text-decoration: none;
}

.nv-dov-delta {
    font-weight: 600;
    color: #047857;
}

html[data-theme="dark"] .nv-dov-delta {
    color: #6ee7b7;
}

.nv-dov-chart-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 16px;
}

.nv-dov-chart-head h2 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink, #111318);
}

.nv-dov-chart-head p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted, #626670);
}

.nv-dov-bars {
    display: grid;
    grid-template-columns: repeat(14, minmax(0, 1fr));
    gap: 8px;
    align-items: end;
    height: 170px;
    padding-top: 12px;
}

@media (max-width: 640px) {
    .nv-dov-bars {
        gap: 4px;
        height: 140px;
    }
}

.nv-dov-barcol {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    height: 100%;
    justify-content: flex-end;
}

.nv-dov-bar {
    width: 100%;
    max-width: 30px;
    border-radius: 8px 8px 4px 4px;
    background: linear-gradient(180deg, #FF8A00 0%, #ffb357 100%);
    min-height: 8px;
    transition: opacity .15s ease;
}

.nv-dov-bar:hover {
    opacity: .82;
}

.nv-dov-barlbl {
    font-size: 10.5px;
    color: var(--nv-muted, #626670);
    white-space: nowrap;
}

@media (max-width: 720px) {
    .nv-dov-barlbl {
        display: none;
    }
}

.nv-dov-strip {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

@media (max-width: 820px) {
    .nv-dov-strip {
        grid-template-columns: 1fr;
    }
}

.nv-dov-stripitem {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-card, #ffffff);
    text-decoration: none;
    color: inherit;
    transition: border-color .15s ease;
}

.nv-dov-stripitem:hover {
    border-color: var(--nv-ink, #111318);
}

.nv-dov-stripitem b {
    display: block;
    font-size: 13.5px;
    color: var(--nv-ink, #111318);
}

.nv-dov-stripitem small {
    font-size: 12px;
    color: var(--nv-muted, #626670);
}

.nv-dov-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
}

.nv-dov-dot--good { background: #10b981; }
.nv-dov-dot--warn { background: #f59e0b; }
.nv-dov-tblwrap { overflow-x: auto; }
.nv-dov-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dov-tbl th { text-align: left; padding: 11px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); white-space: nowrap; }
.nv-dov-tbl td { padding: 12px 16px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dov-tbl tr:last-child td { border-bottom: 0; }
.nv-dov-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
.nv-dov-badge { display: inline-flex; align-items: center; height: 22px; padding: 0 8px; border-radius: 999px; font-family: "Geist Mono", ui-monospace, monospace; font-size: 11.5px; font-weight: 700; }
.nv-dov-badge--2xx { background: rgba(16,185,129,.14); color: #047857; }
.nv-dov-badge--4xx { background: rgba(245,158,11,.16); color: #b45309; }
.nv-dov-badge--5xx { background: rgba(239,68,68,.14); color: #b91c1c; }
html[data-theme="dark"] .nv-dov-badge--2xx { color: #6ee7b7; }
html[data-theme="dark"] .nv-dov-badge--4xx { color: #fcd34d; }
html[data-theme="dark"] .nv-dov-badge--5xx { color: #fca5a5; }
</style>

<div class="nv-dov">
    <header class="nv-dov-head">
        <div>
            <h1 class="nv-dov-title">Overview</h1>
            <p class="nv-dov-sub">
                <?= $dovE($dovProfile['org'] ?? 'Developer workspace') ?> · <?= $dovActiveEnv === 'live' ? 'Live environment' : 'Test mode (Sandbox)' ?> · Settlement currency: <strong><?= $dovE($dovCurrency) ?></strong>
            </p>
        </div>
        <a href="<?= $dovE($dovNextHref) ?>" class="nv-dov-primary" id="nv-dov-primary-cta">
            <?= $dovE($dovNextCta) ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
        </a>
    </header>

    <!-- Focused Next Action Card -->
    <section class="nv-dov-card nv-dov-next" aria-label="Next recommended action">
        <div>
            <div class="nv-dov-next__eyebrow" id="nv-dov-next-eyebrow">Setup progress · <?= $dovDoneCount ?> of <?= $dovTotalCount ?></div>
            <h2 id="nv-dov-next-title"><?= $dovE($dovNextTitle) ?></h2>
            <p id="nv-dov-next-sub"><?= $dovE($dovNextSub) ?></p>
        </div>
        <a href="index.php?page=get-started" class="nv-dov-linkbtn">View all 6 steps</a>
    </section>

    <!-- 3 Compact Tostra Metrics with Tinted Icon Tiles -->
    <section class="nv-dov-kpis" aria-label="Key metrics">
        <article class="nv-dov-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dov-kpi__lbl">Requests today</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </span>
            </div>
            <div class="nv-dov-kpi__val"><?= number_format($dovReqToday) ?></div>
            <div class="nv-dov-kpi__foot">
                <span class="nv-dov-delta"><?= $dovReqDelta >= 0 ? '+' : '' ?><?= number_format($dovReqDelta, 1) ?>% vs yesterday</span>
                <a href="index.php?page=logs">Logs</a>
            </div>
        </article>

        <article class="nv-dov-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dov-kpi__lbl">Error rate &amp; latency</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </span>
            </div>
            <div class="nv-dov-kpi__val"><?= number_format($dovErrRate, 2) ?>%</div>
            <div class="nv-dov-kpi__foot">
                <span><?= number_format($dovErrCount) ?> errors · <?= $dovP95 ?> ms p95</span>
                <a href="index.php?page=usage">Usage</a>
            </div>
        </article>

        <article class="nv-dov-card">
            <div class="nv-dev-kpi-top">
                <div class="nv-dov-kpi__lbl"><?= $dovE($dovWalletLabel) ?> (<?= $dovE($dovCurrency) ?>)</div>
                <span class="nv-dev-kpi-ico nv-dev-kpi-ico--emerald" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                </span>
            </div>
            <div class="nv-dov-kpi__val"><?= $dovE(nv_dev_fmt_currency($dovWalletBal, $dovCurrency)) ?></div>
            <div class="nv-dov-kpi__foot">
                <span><?= $dovActiveEnv === 'live' ? 'Debits per live API order' : 'Simulated test funds' ?></span>
                <a href="index.php?page=wallet">Wallet</a>
            </div>
        </article>
    </section>

    <!-- 14-Day Traffic Chart -->
    <section class="nv-dov-card" aria-label="14-day API request volume">
        <div class="nv-dov-chart-head">
            <div>
                <h2>API traffic (last 14 days)</h2>
                <p><?= number_format((int) ($dovMetrics['requests_14d'] ?? 0)) ?> total requests · <?= number_format((float) ($dovMetrics['error_rate_14d'] ?? 0), 2) ?>% error rate</p>
            </div>
            <a href="index.php?page=usage" class="nv-dov-linkbtn">Quota & limits</a>
        </div>
        <div class="nv-dov-bars" role="img" aria-label="Bar chart of daily API requests over the last 14 days">
            <?php foreach ($dovDaily as $day): ?>
                <?php
                $req = (int) ($day['requests'] ?? 0);
                $pct = max(6, (int) round(($req / $dovMaxReq) * 100));
                $shortDate = substr((string) ($day['date'] ?? ''), 4);
                ?>
                <div class="nv-dov-barcol" title="<?= $dovE($day['date']) ?>: <?= number_format($req) ?> requests, <?= (int) ($day['errors'] ?? 0) ?> errors">
                    <div class="nv-dov-bar" style="height:<?= $pct ?>%"></div>
                    <span class="nv-dov-barlbl"><?= $dovE($shortDate) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Compact System Strip -->
    <section class="nv-dov-strip" aria-label="System summary">
        <a href="index.php?page=apps" class="nv-dov-stripitem">
            <div>
                <b><?= $dovActiveApps ?> active apps</b>
                <small><?= count($dovApps) ?> total applications</small>
            </div>
            <span class="nv-dov-dot nv-dov-dot--good" aria-hidden="true"></span>
        </a>

        <a href="index.php?page=webhooks" class="nv-dov-stripitem">
            <div>
                <b><?= number_format($dovWhkRate, 1) ?>% webhook delivery</b>
                <small><?= count($dovWebhooks) ?> configured endpoints</small>
            </div>
            <span class="nv-dov-dot nv-dov-dot--<?= $dovWhkRate >= 98 ? 'good' : 'warn' ?>" aria-hidden="true"></span>
        </a>

        <a href="index.php?page=status" class="nv-dov-stripitem">
            <div>
                <b><?= $dovE($dovSysLabel) ?></b>
                <small><?= count($dovComps) ?> monitored API components</small>
            </div>
            <span class="nv-dov-dot nv-dov-dot--<?= $dovE($dovSysTone) ?>" aria-hidden="true"></span>
        </a>
    </section>

    <!-- Recent Requests Table (scoped to active Test / Live environment) -->
    <section class="nv-dov-card" style="padding:0;overflow:hidden" aria-labelledby="nv-dov-recent-h">
        <div class="nv-dov-chart-head" style="padding:16px 20px;margin:0;border-bottom:1px solid var(--nv-line,#e8e9ec)">
            <div>
                <h2 id="nv-dov-recent-h">Recent requests</h2>
                <p>Latest <?= $dovActiveEnv === 'live' ? 'Live' : 'Sandbox' ?> API calls across your active applications.</p>
            </div>
            <a href="index.php?page=logs" class="nv-dov-linkbtn">View all logs</a>
        </div>
        <div class="nv-dov-tblwrap">
            <table class="nv-dov-tbl">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Method &amp; Path</th>
                        <th>App</th>
                        <th>Latency</th>
                        <th style="text-align:right">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dovLogs)): ?>
                        <tr>
                            <td colspan="5" style="padding:28px 16px;text-align:center;color:var(--nv-muted,#626670)">
                                No requests recorded in <?= $dovActiveEnv === 'live' ? 'Live' : 'Test' ?> mode yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dovLogs as $row): ?>
                            <?php
                            $code = (int) ($row['status_code'] ?? 200);
                            $cls  = $code >= 500 ? '5xx' : ($code >= 400 ? '4xx' : '2xx');
                            ?>
                            <tr>
                                <td><span class="nv-dov-badge nv-dov-badge--<?= $cls ?>"><?= $code ?></span></td>
                                <td class="nv-dov-mono"><strong><?= $dovE($row['method'] ?? 'GET') ?></strong> <?= $dovE($row['path'] ?? '/') ?></td>
                                <td><?= $dovE($row['app'] ?? 'API') ?></td>
                                <td class="nv-dov-mono"><?= (int) ($row['duration'] ?? 0) ?> ms</td>
                                <td style="text-align:right;color:var(--nv-muted,#626670)"><?= $dovE($row['date'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const checklist = <?= $dovChecklistJson ?>;
    const PROGRESS_KEY = 'nv_dev_progress_v1';
    try {
        const raw = sessionStorage.getItem(PROGRESS_KEY);
        if (!raw) return;
        const saved = JSON.parse(raw);
        if (!saved || typeof saved !== 'object') return;
        let done = 0;
        let next = null;
        checklist.forEach((item) => {
            const isDone = Boolean(item.done) || Boolean(saved[item.id]);
            if (isDone) done++;
            else if (!next) next = item;
        });
        const eyebrow = document.getElementById('nv-dov-next-eyebrow');
        const title = document.getElementById('nv-dov-next-title');
        const sub = document.getElementById('nv-dov-next-sub');
        const cta = document.getElementById('nv-dov-primary-cta');
        if (eyebrow) eyebrow.textContent = `Setup progress · ${done} of ${checklist.length}`;
        if (next) {
            if (title) title.textContent = `Next step: ${next.title}`;
            if (sub) sub.textContent = next.sub || '';
            if (cta) {
                let href = `index.php?page=${encodeURIComponent(next.page || 'get-started')}`;
                if (next.tab) href += `&tab=${encodeURIComponent(next.tab)}`;
                cta.setAttribute('href', href);
                cta.childNodes[0].nodeValue = `${next.cta || 'Continue'} `;
            }
        } else {
            if (title) title.textContent = 'Integration ready for traffic';
            if (sub) sub.textContent = 'Monitor live latency, quota headroom, and webhook reliability across your apps.';
            if (cta) {
                cta.setAttribute('href', 'index.php?page=usage');
                cta.childNodes[0].nodeValue = 'View usage and limits ';
            }
        }
    } catch (e) {}
})();
</script>
