<?php

declare(strict_types=1);
/**
 * Admin Developers & 360-Degree API Dossier (app/admin/pages/developers.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('developers', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$dvE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$dvRows = nv_adm_get_developers();
$dvCls = static fn(string $s): string => $s === 'Approved' ? 'is-good' : ($s === 'Revoked' ? 'is-bad' : ($s === 'In review' ? 'is-warn' : 'is-info'));
?>
<style>
.nv-adm-dv .nv-table th:first-child, .nv-adm-dv .nv-table td:first-child { padding-left: 20px; }
.nv-adm-dv .nv-table th:last-child, .nv-adm-dv .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
</style>

<div class="nv-adm-dv">
    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Developers &amp; API partners</h2><small>Click <strong>Open 360</strong> for go-live proofs, masked keys, webhooks, settlement currency, and rate limits</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>ID / Organisation</th><th>Environment</th><th>Currency</th><th class="is-right">30d Requests</th><th class="is-right">Error %</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($dvRows as $r): ?>
                        <tr>
                            <td><b class="nv-mono"><?= $dvE($r['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $dvE($r['org']) ?></div></td>
                            <td><?= $dvE($r['env']) ?></td>
                            <td class="nv-mono"><?= $dvE($r['currency']) ?></td>
                            <td class="is-right nv-mono"><?= number_format((int) $r['requests_30d']) ?></td>
                            <td class="is-right nv-mono"><?= $dvE($r['error_pct']) ?>%</td>
                            <td><span class="nv-pill <?= $dvE($dvCls((string) $r['status'])) ?>"><?= $dvE($r['status']) ?></span></td>
                            <td class="is-right"><a href="./?page=developers&amp;id=<?= urlencode((string) $r['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
