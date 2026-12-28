<?php

declare(strict_types=1);
/**
 * Admin Agents Directory & 360-Degree Dossier (app/admin/pages/agents.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('agents', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$agE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$agRows = nv_adm_get_agents();
$agPreset = strtolower(trim((string) ($nvAdmPresetTab ?? 'all')));
$agTab = in_array($agPreset, ['all', 'pending', 'active'], true) ? $agPreset : 'all';
$agCls = static fn(string $s): string => $s === 'Active' ? 'is-good' : ($s === 'Pending' ? 'is-warn' : 'is-bad');
?>
<style>
.nv-adm-ag { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-ag-tabs { display: flex; gap: 7px; flex-wrap: wrap; }
.nv-adm-ag-t { height: 33px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-adm-ag-t.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-ag .nv-table th:first-child, .nv-adm-ag .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ag .nv-table th:last-child, .nv-adm-ag .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
</style>

<div class="nv-adm-ag">
    <div class="nv-adm-ag-tabs">
        <?php foreach (['all' => 'All agents', 'pending' => 'Pending applications', 'active' => 'Active network'] as $tk => $tl): ?>
            <button type="button" class="nv-adm-ag-t<?= $agTab === $tk ? ' is-active' : '' ?>" data-ag-tab="<?= $agE($tk) ?>"><?= $agE($tl) ?></button>
        <?php endforeach; ?>
    </div>
    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Agents &amp; onboarding queue</h2><small>Click <strong>Open 360</strong> for KYB docs, selling float, branches, sub-agents, sales, and payout controls</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>ID / Agent</th><th>Market</th><th>Tier</th><th class="is-right">Float</th><th class="is-right">Sub-agents</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($agRows as $r): ?>
                        <tr data-ag-row data-st="<?= $agE(strtolower((string) $r['status'])) ?>">
                            <td><b class="nv-mono"><?= $agE($r['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $agE($r['name']) ?> &middot; <?= $agE($r['branch']) ?></div></td>
                            <td><span style="display:inline-flex;align-items:center;gap:7px"><span class="nv-adm-flag"><?= nv_adm_flag_svg((string) $r['country']) ?></span><?= $agE($r['country']) ?></span></td>
                            <td><span class="nv-pill is-info"><?= $agE($r['tier']) ?></span></td>
                            <td class="is-right nv-mono"><b><?= $agE(nv_adm_fmt((float) $r['float_usd'])) ?></b></td>
                            <td class="is-right nv-mono"><?= $agE($r['sub_agents']) ?></td>
                            <td><span class="nv-pill <?= $agE($agCls((string) $r['status'])) ?>"><?= $agE($r['status']) ?></span></td>
                            <td class="is-right"><a href="./?page=agents&amp;id=<?= urlencode((string) $r['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    let tab = <?= json_encode($agTab) ?>;
    const rows = Array.from(document.querySelectorAll('[data-ag-row]'));
    function apply() { rows.forEach((tr) => { tr.hidden = (tab !== 'all' && tr.getAttribute('data-st') !== tab); }); }
    document.querySelectorAll('[data-ag-tab]').forEach((b) => b.addEventListener('click', () => {
        tab = b.getAttribute('data-ag-tab') || 'all';
        document.querySelectorAll('[data-ag-tab]').forEach((x) => x.classList.toggle('is-active', x === b));
        apply();
    }));
    apply();
})();
</script>
