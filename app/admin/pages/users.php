<?php

declare(strict_types=1);
/**
 * Admin Customer Directory & 360-Degree Dossier (app/admin/pages/users.php)
 */
$__dosId = trim((string) ($_GET['id'] ?? ''));
if ($__dosId !== '') {
    $dossier = nv_adm_get_entity_dossier('users', $__dosId);
    if ($dossier !== null) {
        require dirname(__DIR__) . '/partials/entity-dossier.php';
        return;
    }
}

$usE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$usRows = nv_adm_get_users();
$usCls = static fn(string $s): string => $s === 'Active' ? 'is-good' : ($s === 'Suspended' ? 'is-bad' : 'is-warn');
?>
<style>
.nv-adm-pg { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-bar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-adm-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-pillbtn { height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-adm-pillbtn.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-q { height: 34px; min-width: 220px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; }
html[data-theme="dark"] .nv-adm-q { background: var(--nv-card-2); }
.nv-adm-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-pg .nv-table th:first-child, .nv-adm-pg .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pg .nv-table th:last-child, .nv-adm-pg .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
</style>

<div class="nv-adm-pg">
    <?php if ($__dosId !== ''): ?>
        <div class="nv-card" style="padding:12px 16px;background:var(--nv-bad-soft);color:var(--nv-bad);font-size:13px;font-weight:600">Customer <span class="nv-mono"><?= $usE($__dosId) ?></span> not found.</div>
    <?php endif; ?>

    <section class="nv-figs" aria-label="Customer metrics">
        <article class="nv-fig"><div class="nv-fig__top"><span class="nv-fig__label">Total customers</span></div><b class="nv-fig__value"><?= count($usRows) ?></b></article>
        <article class="nv-fig"><div class="nv-fig__top"><span class="nv-fig__label">KYC verified</span></div><b class="nv-fig__value" style="color:var(--nv-good)"><?= count(array_filter($usRows, static fn($r) => str_starts_with($r['kyc'], 'Verified'))) ?></b></article>
        <article class="nv-fig"><div class="nv-fig__top"><span class="nv-fig__label">Flagged</span></div><b class="nv-fig__value" style="color:var(--nv-warn)"><?= count(array_filter($usRows, static fn($r) => $r['status'] === 'Flagged')) ?></b></article>
        <article class="nv-fig"><div class="nv-fig__top"><span class="nv-fig__label">Suspended</span></div><b class="nv-fig__value" style="color:var(--nv-bad)"><?= count(array_filter($usRows, static fn($r) => $r['status'] === 'Suspended')) ?></b></article>
    </section>

    <div class="nv-adm-bar">
        <div class="nv-adm-pills">
            <?php foreach (['All', 'Active', 'Flagged', 'Suspended'] as $st): ?>
                <button type="button" class="nv-adm-pillbtn<?= $st === 'All' ? ' is-active' : '' ?>" data-us-st="<?= $usE($st) ?>"><?= $usE($st) ?></button>
            <?php endforeach; ?>
        </div>
        <input type="search" id="us-q" class="nv-adm-q" placeholder="Search name, email, ID...">
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Customer directory</h2><small>Click <strong>Open 360</strong> for full KYC documents, wallets, orders, tickets, devices, and 4-eyes adjustments</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>ID / Customer</th><th>Market</th><th>KYC Tier</th><th class="is-right">Wallet</th><th class="is-right">Orders</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($usRows as $u): $blob = strtolower($u['id'] . ' ' . $u['name'] . ' ' . $u['email']); ?>
                        <tr data-us-row data-st="<?= $usE($u['status']) ?>" data-q="<?= $usE($blob) ?>">
                            <td><b class="nv-mono"><?= $usE($u['id']) ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $usE($u['name']) ?> &middot; <?= $usE($u['email']) ?></div></td>
                            <td><span style="display:inline-flex;align-items:center;gap:7px"><span class="nv-adm-flag"><?= nv_adm_flag_svg((string) $u['country']) ?></span><?= $usE($u['country']) ?></span></td>
                            <td><span class="nv-pill is-info"><?= $usE($u['kyc']) ?></span></td>
                            <td class="is-right nv-mono"><b><?= $usE(nv_adm_fmt((float) $u['wallet_usd'])) ?></b></td>
                            <td class="is-right nv-mono"><?= $usE($u['orders']) ?></td>
                            <td><span class="nv-pill <?= $usE($usCls((string) $u['status'])) ?>"><?= $usE($u['status']) ?></span></td>
                            <td class="is-right"><a href="./?page=users&amp;id=<?= urlencode((string) $u['id']) ?>" class="nv-pbtn nv-pbtn--add" style="height:31px;padding:0 13px;font-size:12px">Open 360 &rarr;</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    let st = 'All';
    const qEl = document.getElementById('us-q');
    const rows = Array.from(document.querySelectorAll('[data-us-row]'));
    function apply() {
        const q = (qEl?.value || '').trim().toLowerCase();
        rows.forEach((tr) => {
            tr.hidden = (st !== 'All' && tr.getAttribute('data-st') !== st) || Boolean(q && !(tr.getAttribute('data-q') || '').includes(q));
        });
    }
    document.querySelectorAll('[data-us-st]').forEach((b) => b.addEventListener('click', () => {
        st = b.getAttribute('data-us-st') || 'All';
        document.querySelectorAll('[data-us-st]').forEach((x) => x.classList.toggle('is-active', x === b));
        apply();
    }));
    qEl?.addEventListener('input', apply);
})();
</script>
