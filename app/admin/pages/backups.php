<?php

declare(strict_types=1);
/**
 * Admin Encrypted Backups (app/admin/pages/backups.php)
 * Dedicated single-function view for verified database snapshots and manual backup triggers.
 */

$bkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$bkHealth = nv_adm_get_health();
$bkBackups = is_array($bkHealth['backups'] ?? null) ? array_values($bkHealth['backups']) : [];

$bkVerified = 0;
foreach ($bkBackups as $b) {
    if (strcasecmp((string) ($b['status'] ?? ''), 'Verified') === 0) {
        $bkVerified++;
    }
}
$bkLatest = $bkBackups[0] ?? null;
?>
<style>
.nv-adm-bk { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-bk-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-bk-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-bk-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-bk-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-bk-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--bk-bg); color: var(--bk-fg);
}
.nv-adm-bk-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-bk-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-bk-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.bk-tone-blue    { --bk-bg: rgba(43, 91, 255, 0.12);  --bk-fg: #2b5bff; }
.bk-tone-emerald { --bk-bg: rgba(10, 143, 94, 0.12);  --bk-fg: #0a8f5e; }
.bk-tone-violet  { --bk-bg: rgba(123, 92, 250, 0.13); --bk-fg: #6d4aff; }
html[data-theme="dark"] .bk-tone-blue    { --bk-bg: rgba(96, 165, 250, 0.18); --bk-fg: #93c5fd; }
html[data-theme="dark"] .bk-tone-emerald { --bk-bg: rgba(52, 211, 153, 0.18); --bk-fg: #6ee7b7; }
html[data-theme="dark"] .bk-tone-violet  { --bk-bg: rgba(167, 139, 250, 0.18);--bk-fg: #c4b5fd; }
.nv-adm-bk .nv-table th:first-child, .nv-adm-bk .nv-table td:first-child { padding-left: 20px; }
.nv-adm-bk .nv-table th:last-child, .nv-adm-bk .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
@media (max-width: 900px) { .nv-adm-bk-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-bk-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-bk">
    <section class="nv-adm-bk-kgrid" aria-label="Encrypted backups KPIs">
        <article class="nv-adm-bk-kcard bk-tone-blue">
            <div class="nv-adm-bk-kcard__top">
                <span class="nv-adm-bk-kcard__lbl">Stored snapshots</span>
                <span class="nv-adm-bk-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></span>
            </div>
            <b class="nv-adm-bk-kcard__val"><?= $bkE(number_format(count($bkBackups))) ?></b>
            <span class="nv-adm-bk-kcard__sub">AES-256 encrypted archives</span>
        </article>
        <article class="nv-adm-bk-kcard bk-tone-emerald">
            <div class="nv-adm-bk-kcard__top">
                <span class="nv-adm-bk-kcard__lbl">Verified checksums</span>
                <span class="nv-adm-bk-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></span>
            </div>
            <b class="nv-adm-bk-kcard__val"><?= $bkE(number_format($bkVerified)) ?></b>
            <span class="nv-adm-bk-kcard__sub">SHA-256 integrity validated</span>
        </article>
        <article class="nv-adm-bk-kcard bk-tone-violet">
            <div class="nv-adm-bk-kcard__top">
                <span class="nv-adm-bk-kcard__lbl">Latest snapshot size</span>
                <span class="nv-adm-bk-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><line x1="10" y1="13" x2="14" y2="13"/></svg></span>
            </div>
            <b class="nv-adm-bk-kcard__val"><?= $bkE($bkLatest['size'] ?? '-') ?></b>
            <span class="nv-adm-bk-kcard__sub"><?= $bkE($bkLatest ? ($bkLatest['id'] ?? '') . ' (' . ($bkLatest['retention'] ?? '') . ')' : 'No snapshots yet') ?></span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Encrypted backups</h2>
                <small>Automated snapshots verified with SHA-256 checksums</small>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-hl-backup-btn" style="height:34px;padding:0 15px;font-size:12.5px">Run manual backup</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Snapshot ID</th>
                        <th>Type</th>
                        <th class="is-right">Size</th>
                        <th>Retention</th>
                        <th>Created (UTC)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="nv-hl-bkp-body">
                    <?php if (empty($bkBackups)): ?>
                        <tr><td colspan="6" style="padding:32px 20px;text-align:center;color:var(--nv-muted);font-size:13px">No encrypted backup snapshots recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bkBackups as $b): ?>
                            <tr>
                                <td class="nv-mono" data-label="Snapshot"><b><?= $bkE($b['id'] ?? '') ?></b></td>
                                <td data-label="Type"><?= $bkE($b['type'] ?? '') ?></td>
                                <td class="is-right nv-mono" data-label="Size"><?= $bkE($b['size'] ?? '') ?></td>
                                <td data-label="Retention"><?= $bkE($b['retention'] ?? '') ?></td>
                                <td class="nv-mono" data-label="Created" style="font-size:12px;color:var(--nv-muted)"><?= $bkE($b['time_utc'] ?? '') ?></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= $bkE($b['status'] ?? '') ?></span></td>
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
    document.getElementById('nv-hl-backup-btn')?.addEventListener('click', () => {
        window.nvAdminUi.openAuditReasonModal({
            title: 'Trigger manual encrypted backup',
            desc: 'Starts an immediate point-in-time snapshot across primary ledger databases.',
            confirmLabel: 'Start backup',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('health.trigger_backup', { reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Backup failed.'); return false; }
                window.nvAdminUi.toast('Manual backup snapshot queued and audit-logged.');
                return true;
            },
        });
    });
})();
</script>
