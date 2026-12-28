<?php

declare(strict_types=1);
/**
 * Admin Corporate Accounts & 360-Degree Dossier (app/admin/pages/corporates.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('corporates', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$cpE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$cpRows = nv_adm_get_corporates();
?>
<style>
.nv-adm-cp .nv-table th:first-child, .nv-adm-cp .nv-table td:first-child { padding-left: 20px; }
.nv-adm-cp .nv-table th:last-child, .nv-adm-cp .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
</style>

<div class="nv-adm-cp">
    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Corporate accounts</h2><small>Click <strong>Open 360</strong> for KYB signatories, departments, budgets, campaigns, and spend controls</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>ID / Organisation</th><th>Market</th><th class="is-right">Departments</th><th class="is-right">Approvers</th><th class="is-right">Total Spend</th><th class="is-right">Wallet</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($cpRows as $r): ?>
                        <tr>
                            <td><b class="nv-mono"><?= $cpE($r['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $cpE($r['name']) ?></div></td>
                            <td><span style="display:inline-flex;align-items:center;gap:7px"><span class="nv-adm-flag"><?= nv_adm_flag_svg((string) $r['country']) ?></span><?= $cpE($r['country']) ?></span></td>
                            <td class="is-right nv-mono"><?= $cpE($r['departments']) ?></td>
                            <td class="is-right nv-mono"><?= $cpE($r['approvers']) ?></td>
                            <td class="is-right nv-mono"><?= $cpE(nv_adm_fmt((float) $r['spend_usd'])) ?></td>
                            <td class="is-right nv-mono"><b><?= $cpE(nv_adm_fmt((float) $r['wallet_usd'])) ?></b></td>
                            <td><span class="nv-pill <?= $r['status'] === 'Active' ? 'is-good' : 'is-bad' ?>"><?= $cpE($r['status']) ?></span></td>
                            <td class="is-right"><a href="./?page=corporates&amp;id=<?= urlencode((string) $r['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
