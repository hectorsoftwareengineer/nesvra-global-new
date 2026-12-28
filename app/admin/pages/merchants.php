<?php

declare(strict_types=1);
/**
 * Admin Merchants Directory & 360-Degree Dossier (app/admin/pages/merchants.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('merchants', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$mcE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$mcRows = nv_adm_get_merchants();
$mcCls = static fn(string $s): string => $s === 'Active' ? 'is-good' : ($s === 'Suspended' ? 'is-bad' : 'is-warn');
?>
<style>
.nv-adm-mc .nv-table th:first-child, .nv-adm-mc .nv-table td:first-child { padding-left: 20px; }
.nv-adm-mc .nv-table th:last-child, .nv-adm-mc .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
</style>

<div class="nv-adm-mc">
    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Merchant businesses</h2><small>Click <strong>Open 360</strong> for UBO/KYB docs, API keys, webhooks, settlement holds, and ledger controls</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>ID / Merchant</th><th>Market</th><th class="is-right">30d Volume</th><th class="is-right">Balance</th><th>API Access</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($mcRows as $r): ?>
                        <tr>
                            <td><b class="nv-mono"><?= $mcE($r['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $mcE($r['name']) ?></div></td>
                            <td><span style="display:inline-flex;align-items:center;gap:7px"><span class="nv-adm-flag"><?= nv_adm_flag_svg((string) $r['country']) ?></span><?= $mcE($r['country']) ?></span></td>
                            <td class="is-right nv-mono"><?= $mcE(nv_adm_fmt((float) $r['volume_usd'])) ?></td>
                            <td class="is-right nv-mono"><b><?= $mcE(nv_adm_fmt((float) $r['balance_usd'])) ?></b></td>
                            <td><span class="nv-pill is-info"><?= $mcE($r['api_access']) ?></span></td>
                            <td><span class="nv-pill <?= $mcE($mcCls((string) $r['status'])) ?>"><?= $mcE($r['status']) ?></span></td>
                            <td class="is-right"><a href="./?page=merchants&amp;id=<?= urlencode((string) $r['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
