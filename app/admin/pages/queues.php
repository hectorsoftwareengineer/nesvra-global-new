<?php

declare(strict_types=1);
/**
 * Admin Queues & Workers (app/admin/pages/queues.php)
 * Dedicated single-function view for background queue depths, dead-letter counts, and worker restarts.
 */

$qE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$qHealth = nv_adm_get_health();
$qQueues = is_array($qHealth['queues'] ?? null) ? array_values($qHealth['queues']) : [];

$qDepth = 0;
$qFailed = 0;
$qWorkers = 0;
foreach ($qQueues as $q) {
    $qDepth += (int) ($q['depth'] ?? 0);
    $qFailed += (int) ($q['failed'] ?? 0);
    $qWorkers += (int) ($q['workers'] ?? 0);
}
?>
<style>
.nv-adm-qu { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-qu-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-qu-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-qu-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-qu-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-qu-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--qu-bg); color: var(--qu-fg);
}
.nv-adm-qu-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-qu-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-qu-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.qu-tone-blue    { --qu-bg: rgba(43, 91, 255, 0.12);  --qu-fg: #2b5bff; }
.qu-tone-amber   { --qu-bg: rgba(245, 158, 11, 0.14); --qu-fg: #b45309; }
.qu-tone-rose    { --qu-bg: rgba(225, 29, 72, 0.12);  --qu-fg: #be123c; }
.qu-tone-emerald { --qu-bg: rgba(10, 143, 94, 0.12);  --qu-fg: #0a8f5e; }
html[data-theme="dark"] .qu-tone-blue    { --qu-bg: rgba(96, 165, 250, 0.18); --qu-fg: #93c5fd; }
html[data-theme="dark"] .qu-tone-amber   { --qu-bg: rgba(245, 189, 92, 0.18); --qu-fg: #f5bd5c; }
html[data-theme="dark"] .qu-tone-rose    { --qu-bg: rgba(251, 113, 133, 0.18);--qu-fg: #fda4af; }
html[data-theme="dark"] .qu-tone-emerald { --qu-bg: rgba(52, 211, 153, 0.18); --qu-fg: #6ee7b7; }
.nv-adm-qu .nv-table th:first-child, .nv-adm-qu .nv-table td:first-child { padding-left: 20px; }
.nv-adm-qu .nv-table th:last-child, .nv-adm-qu .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
@media (max-width: 1080px) { .nv-adm-qu-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-qu-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-qu">
    <section class="nv-adm-qu-kgrid" aria-label="Queues and workers KPIs">
        <article class="nv-adm-qu-kcard qu-tone-blue">
            <div class="nv-adm-qu-kcard__top">
                <span class="nv-adm-qu-kcard__lbl">Active queues</span>
                <span class="nv-adm-qu-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></span>
            </div>
            <b class="nv-adm-qu-kcard__val"><?= $qE(number_format(count($qQueues))) ?></b>
            <span class="nv-adm-qu-kcard__sub">Managed worker pools</span>
        </article>
        <article class="nv-adm-qu-kcard qu-tone-amber">
            <div class="nv-adm-qu-kcard__top">
                <span class="nv-adm-qu-kcard__lbl">Pending depth</span>
                <span class="nv-adm-qu-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-qu-kcard__val"><?= $qE(number_format($qDepth)) ?></b>
            <span class="nv-adm-qu-kcard__sub">Jobs waiting for pickup</span>
        </article>
        <article class="nv-adm-qu-kcard qu-tone-rose">
            <div class="nv-adm-qu-kcard__top">
                <span class="nv-adm-qu-kcard__lbl">Dead-letter jobs</span>
                <span class="nv-adm-qu-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></span>
            </div>
            <b class="nv-adm-qu-kcard__val"><?= $qE(number_format($qFailed)) ?></b>
            <span class="nv-adm-qu-kcard__sub">Failed jobs needing inspection</span>
        </article>
        <article class="nv-adm-qu-kcard qu-tone-emerald">
            <div class="nv-adm-qu-kcard__top">
                <span class="nv-adm-qu-kcard__lbl">Running workers</span>
                <span class="nv-adm-qu-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-qu-kcard__val"><?= $qE(number_format($qWorkers)) ?></b>
            <span class="nv-adm-qu-kcard__sub">Total worker processes online</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Background queues &amp; workers</h2>
                <small>Monitor backlog depth, dead-letter failures, and gracefully recycle worker pools</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Queue</th>
                        <th class="is-right">Depth</th>
                        <th class="is-right">Failed</th>
                        <th class="is-right">Workers</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($qQueues)): ?>
                        <tr><td colspan="6" style="padding:32px 20px;text-align:center;color:var(--nv-muted);font-size:13px">No queue pools reported.</td></tr>
                    <?php else: ?>
                        <?php foreach ($qQueues as $q): ?>
                            <tr>
                                <td class="nv-mono" data-label="Queue"><b><?= $qE($q['name'] ?? '') ?></b></td>
                                <td class="is-right nv-mono" data-label="Depth"><?= $qE($q['depth'] ?? 0) ?></td>
                                <td class="is-right nv-mono" data-label="Failed"><?= $qE($q['failed'] ?? 0) ?></td>
                                <td class="is-right nv-mono" data-label="Workers"><?= $qE($q['workers'] ?? 0) ?></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= $qE($q['status'] ?? '') ?></span></td>
                                <td class="is-right" data-label="Action">
                                    <button type="button" class="nv-pbtn nv-pbtn--ghost" data-hl-restart="<?= $qE($q['id'] ?? '') ?>" style="height:29px;padding:0 12px;font-size:12px">Restart</button>
                                </td>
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
    document.querySelectorAll('[data-hl-restart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-hl-restart') || '';
            window.nvAdminUi.openAuditReasonModal({
                title: 'Restart worker pool ' + id,
                desc: 'Gracefully recycles queue workers without dropping in-flight jobs.',
                confirmLabel: 'Restart workers',
                onConfirm: async (reason) => {
                    const res = await window.nvAdminApi.dispatch('health.restart_worker', { id, reason });
                    if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Restart failed.'); return false; }
                    window.nvAdminUi.toast('Worker pool ' + id + ' restarted and audit-logged.');
                    return true;
                },
            });
        });
    });
})();
</script>
