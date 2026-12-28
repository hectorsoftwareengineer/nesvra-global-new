<?php

declare(strict_types=1);
/**
 * Admin Environment & Release Summary (app/admin/pages/environment.php)
 * Dedicated single-function view for release version, runtime, region, and deploy SHA.
 */

$enE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$enHealth = nv_adm_get_health();
$enEnv = is_array($enHealth['environment'] ?? null) ? $enHealth['environment'] : [];
?>
<style>
.nv-adm-en { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-en-card { max-width: 720px; }
.nv-adm-en-row {
    display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;
    padding: 12px 0; border-bottom: 1px solid var(--nv-line); font-size: 13px;
}
.nv-adm-en-row:last-child { border-bottom: 0; padding-bottom: 0; }
.nv-adm-en-row span { color: var(--nv-muted); text-transform: capitalize; font-weight: 500; }
.nv-adm-en-row strong { color: var(--nv-ink); font-family: var(--nv-mono); font-size: 12.5px; }
.nv-adm-en-copy {
    height: 24px; padding: 0 9px; border-radius: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer; margin-left: 8px;
}
.nv-adm-en-copy:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }
</style>

<div class="nv-adm-en">
    <section class="nv-card nv-adm-en-card">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px">
            <div>
                <h2 style="margin:0;font-size:16px">Environment &amp; release summary</h2>
                <small style="color:var(--nv-muted);font-size:12.5px">Active control plane runtime metadata and deployment build reference</small>
            </div>
            <span class="nv-pill is-good">Production</span>
        </div>

        <?php if (empty($enEnv)): ?>
            <p style="margin:12px 0 0;font-size:13px;color:var(--nv-muted)">No environment metadata available.</p>
        <?php else: ?>
            <?php foreach ($enEnv as $k => $v):
                $isSha = strtolower((string) $k) === 'deploy_sha';
            ?>
                <div class="nv-adm-en-row">
                    <span><?= $enE(str_replace('_', ' ', (string) $k)) ?></span>
                    <div style="display:inline-flex;align-items:center">
                        <strong><?= $enE($v) ?></strong>
                        <?php if ($isSha): ?>
                            <button type="button" class="nv-adm-en-copy" id="nv-en-copy-sha" data-sha="<?= $enE($v) ?>">Copy</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<script>
(() => {
    const btn = document.getElementById('nv-en-copy-sha');
    btn?.addEventListener('click', () => {
        const sha = btn.getAttribute('data-sha') || '';
        if (window.nvAdminUi && sha) window.nvAdminUi.copy(sha, 'Deploy SHA ' + sha + ' copied.');
    });
})();
</script>
