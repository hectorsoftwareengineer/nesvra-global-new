<?php

declare(strict_types=1);
/**
 * Admin Partners & White-Label Tenants 360-Degree Dossier (app/admin/pages/partners.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('partners', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$ptE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ptRows = nv_adm_get_partners();
$ptCls = static fn(string $s): string => $s === 'Approved' ? 'is-good' : ($s === 'Paused' ? 'is-bad' : 'is-warn');
?>
<style>
.nv-adm-pt .nv-table th:first-child, .nv-adm-pt .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pt .nv-table th:last-child, .nv-adm-pt .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
</style>

<div class="nv-adm-pt">
    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Partners &amp; white-label tenants</h2><small>Click <strong>Open 360</strong> for DNS/SSL status, enabled modules, approved markets, payouts, and KYB docs</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>Tenant ID / Partner</th><th>Track</th><th>Custom Domain</th><th class="is-right">GMV</th><th>White-label</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($ptRows as $r): ?>
                        <tr>
                            <td><b class="nv-mono"><?= $ptE($r['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $ptE($r['org']) ?></div></td>
                            <td><?= $ptE($r['track']) ?></td>
                            <td class="nv-mono"><?= $ptE($r['domain']) ?></td>
                            <td class="is-right nv-mono"><b><?= $ptE(nv_adm_fmt((float) $r['gmv_usd'])) ?></b></td>
                            <td><span class="nv-pill <?= $ptE($ptCls((string) $r['wl_status'])) ?>"><?= $ptE($r['wl_status']) ?></span></td>
                            <td class="is-right"><a href="./?page=partners&amp;id=<?= urlencode((string) $r['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
