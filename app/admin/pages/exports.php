<?php

declare(strict_types=1);
/**
 * Admin Export History (app/admin/pages/exports.php)
 * Strictly single-function page displaying append-only export history and summary KPIs.
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_reports().
 */
$exE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$exProfile = nv_adm_get_profile();
$exPacks   = array_values(nv_adm_get_reports());

$exRows = [];
if (isset($exPacks[0])) {
    $exRows[] = [
        'export_id' => 'EXP-401',
        'report_id' => (string) ($exPacks[0]['id'] ?? 'RPT-301'),
        'name'      => (string) ($exPacks[0]['name'] ?? 'Executive GTV & Revenue Pack'),
        'event'     => 'Downloaded',
        'actor'     => (string) ($exProfile['name'] ?? 'Grace Mwangi'),
        'format'    => 'CSV',
        'rows'      => (int) ($exPacks[0]['rows'] ?? 0),
        'time_utc'  => '2026-12-28T09:15:00Z',
    ];
}
if (isset($exPacks[1])) {
    $exRows[] = [
        'export_id' => 'EXP-400',
        'report_id' => (string) ($exPacks[1]['id'] ?? 'RPT-302'),
        'name'      => (string) ($exPacks[1]['name'] ?? 'General Ledger Trial Balance'),
        'event'     => 'Generated',
        'actor'     => 'Lina Brooks',
        'format'    => 'CSV',
        'rows'      => (int) ($exPacks[1]['rows'] ?? 0),
        'time_utc'  => '2026-12-27T17:42:00Z',
    ];
}

$exTotal      = count($exRows);
$exDownloads  = count(array_filter($exRows, static fn(array $e): bool => $e['event'] === 'Downloaded'));
$exGenerated  = count(array_filter($exRows, static fn(array $e): bool => $e['event'] === 'Generated'));
$exTotalItems = array_sum(array_map(static fn(array $e): int => (int) $e['rows'], $exRows));
?>
<style>
.nv-adm-ex { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-ex-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ex-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-ex-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-ex-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-ex-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ex-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--ex-bg); color: var(--ex-fg);
}
.nv-adm-ex-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-ex-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-ex-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.ex-tone-blue    { --ex-bg: rgba(43, 91, 255, 0.12);  --ex-fg: #2b5bff; }
.ex-tone-emerald { --ex-bg: rgba(10, 143, 94, 0.12);  --ex-fg: #0a8f5e; }
.ex-tone-violet  { --ex-bg: rgba(123, 92, 250, 0.13); --ex-fg: #6d4aff; }
.ex-tone-amber   { --ex-bg: rgba(245, 158, 11, 0.14); --ex-fg: #b45309; }
html[data-theme="dark"] .ex-tone-blue    { --ex-bg: rgba(96, 165, 250, 0.18); --ex-fg: #93c5fd; }
html[data-theme="dark"] .ex-tone-emerald { --ex-bg: rgba(52, 211, 153, 0.18); --ex-fg: #6ee7b7; }
html[data-theme="dark"] .ex-tone-violet  { --ex-bg: rgba(167, 139, 250, 0.18);--ex-fg: #c4b5fd; }
html[data-theme="dark"] .ex-tone-amber   { --ex-bg: rgba(245, 189, 92, 0.18); --ex-fg: #f5bd5c; }

.nv-adm-ex .nv-table th:first-child, .nv-adm-ex .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ex .nv-table th:last-child, .nv-adm-ex .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-ex-num { font-variant-numeric: tabular-nums; }
.nv-adm-ex-empty { padding: 28px 20px !important; text-align: center; color: var(--nv-muted); font-size: 13px; }

@media (max-width: 1180px) { .nv-adm-ex-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-ex-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-ex">
    <section class="nv-adm-ex-kgrid" aria-label="Export history KPIs">
        <article class="nv-adm-ex-kcard ex-tone-blue">
            <div class="nv-adm-ex-kcard__top">
                <span class="nv-adm-ex-kcard__lbl">Export Events</span>
                <span class="nv-adm-ex-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
            </div>
            <b class="nv-adm-ex-kcard__val"><?= $exE(number_format($exTotal)) ?></b>
            <span class="nv-adm-ex-kcard__sub">Append-only audit entries</span>
        </article>
        <article class="nv-adm-ex-kcard ex-tone-emerald">
            <div class="nv-adm-ex-kcard__top">
                <span class="nv-adm-ex-kcard__lbl">Downloads</span>
                <span class="nv-adm-ex-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>
            </div>
            <b class="nv-adm-ex-kcard__val"><?= $exE(number_format($exDownloads)) ?></b>
            <span class="nv-adm-ex-kcard__sub">Completed CSV retrievals</span>
        </article>
        <article class="nv-adm-ex-kcard ex-tone-violet">
            <div class="nv-adm-ex-kcard__top">
                <span class="nv-adm-ex-kcard__lbl">Generated Runs</span>
                <span class="nv-adm-ex-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
            </div>
            <b class="nv-adm-ex-kcard__val"><?= $exE(number_format($exGenerated)) ?></b>
            <span class="nv-adm-ex-kcard__sub">Custom compiled packs</span>
        </article>
        <article class="nv-adm-ex-kcard ex-tone-amber">
            <div class="nv-adm-ex-kcard__top">
                <span class="nv-adm-ex-kcard__lbl">Rows Exported</span>
                <span class="nv-adm-ex-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></span>
            </div>
            <b class="nv-adm-ex-kcard__val"><?= $exE(number_format($exTotalItems)) ?></b>
            <span class="nv-adm-ex-kcard__sub">UTF-8 &middot; Formula-safe CSV</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Export and generation history">
        <div class="nv-chead">
            <div>
                <h2>Append-only export history</h2>
                <small>Record of report pack downloads and custom generation events</small>
            </div>
            <span class="nv-pill is-info"><?= $exE($exTotal . ($exTotal === 1 ? ' entry' : ' entries')) ?></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Export ID</th>
                        <th>Report ID</th>
                        <th>Report Name</th>
                        <th>Event</th>
                        <th>Actor</th>
                        <th>Format</th>
                        <th class="is-right">Rows</th>
                        <th class="is-right">Time (UTC)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$exRows): ?>
                        <tr>
                            <td colspan="8" class="nv-adm-ex-empty">No export events recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($exRows as $ex):
                            $evCls = $ex['event'] === 'Generated' ? 'is-info' : 'is-good';
                        ?>
                            <tr>
                                <td class="nv-mono" data-label="Export ID"><b><?= $exE($ex['export_id']) ?></b></td>
                                <td class="nv-mono" data-label="Report ID"><?= $exE($ex['report_id']) ?></td>
                                <td data-label="Report Name"><?= $exE($ex['name']) ?></td>
                                <td data-label="Event"><span class="nv-pill <?= $exE($evCls) ?>"><?= $exE($ex['event']) ?></span></td>
                                <td data-label="Actor"><?= $exE($ex['actor']) ?></td>
                                <td class="nv-mono" data-label="Format"><?= $exE($ex['format']) ?></td>
                                <td class="is-right nv-mono nv-adm-ex-num" data-label="Rows"><?= $exE(number_format((int) $ex['rows'])) ?></td>
                                <td class="is-right nv-mono" data-label="Time (UTC)" style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $exE($ex['time_utc']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
