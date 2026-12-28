<?php

declare(strict_types=1);
/**
 * Admin KYC & KYB Verification Queue (app/admin/pages/kyc.php)
 */
$kyE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$kyProfile = nv_adm_get_profile();
$kyCan = !empty($kyProfile['permissions']['can_approve_kyc']);
$kyRows = nv_adm_get_kyc();
$kyPayload = [
    'canApprove' => $kyCan,
    'roleLabel'  => (string) ($kyProfile['role_label'] ?? 'Read only'),
    'rows'       => array_map(static fn(array $r): array => array_merge($r, [
        'flag_svg' => nv_adm_flag_svg((string) ($r['country'] ?? 'us')),
    ]), $kyRows),
];
$kyFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ky { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-pillbtn { height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-adm-pillbtn.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-ky .nv-table th:first-child, .nv-adm-ky .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ky .nv-table th:last-child, .nv-adm-ky .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rbac { padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245,158,11,.35); background: rgba(245,158,11,.09); color: var(--nv-warn,#b45309); font-size: 12.5px; font-weight: 600; }
.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 510px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
</style>

<div class="nv-adm-ky">
    <?php if (!$kyCan): ?>
        <div class="nv-adm-rbac">Read-only queue for <strong><?= $kyE($kyProfile['role_label']) ?></strong>. KYC/KYB decisions require Compliance or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-pills">
        <?php foreach (['All', 'Pending', 'More info needed', 'Approved', 'Rejected'] as $st): ?>
            <button type="button" class="nv-adm-pillbtn<?= $st === 'All' ? ' is-active' : '' ?>" data-ky-st="<?= $kyE($st) ?>"><?= $kyE($st) ?></button>
        <?php endforeach; ?>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>KYC &amp; KYB verification queue</h2><small>Unified identity and business compliance desk across Customer, Merchant, Developer, and Partner tracks</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>Queue ID / Entity</th><th>Track</th><th>Market</th><th>Documents</th><th>Risk</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                <tbody id="ky-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="ky-modal" hidden role="dialog" aria-modal="true">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;gap:12px"><h3 id="ky-m-title" style="margin:0;font-size:17px">Review verification</h3><button type="button" class="nv-pbtn nv-pbtn--ghost" id="ky-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button></div>
        <p id="ky-m-meta" style="margin:10px 0 16px;font-size:13px;color:var(--nv-muted);line-height:1.45"></p>
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap">
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-ky-dec="Rejected" style="height:34px;padding:0 14px"<?= !$kyCan ? ' disabled' : '' ?>>Reject</button>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-ky-dec="More info needed" style="height:34px;padding:0 14px"<?= !$kyCan ? ' disabled' : '' ?>>Request docs</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" data-ky-dec="Approved" style="height:34px;padding:0 16px"<?= !$kyCan ? ' disabled' : '' ?>>Approve</button>
        </div>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($kyPayload, $kyFlags) ?>;
    let filter = 'All', cur = null;
    const body = document.getElementById('ky-body');
    const modal = document.getElementById('ky-modal');
    function esc(v) { return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    function cls(s) { return s === 'Approved' ? 'is-good' : (s === 'Rejected' ? 'is-bad' : 'is-warn'); }
    function render() {
        body.innerHTML = '';
        (data.rows || []).forEach((r) => {
            if (filter !== 'All' && r.status !== filter) return;
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(r.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(r.entity) + '</div></td>' +
                '<td><span class="nv-pill is-info">' + esc(r.type) + '</span></td>' +
                '<td><span style="display:inline-flex;align-items:center;gap:7px"><span class="nv-adm-flag">' + r.flag_svg + '</span>' + esc(r.country) + '</span></td>' +
                '<td>' + esc(r.docs) + '</td>' +
                '<td><span class="nv-pill ' + (r.risk === 'Low' ? 'is-good' : 'is-warn') + '">' + esc(r.risk) + '</span></td>' +
                '<td><span class="nv-pill ' + cls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 13px;font-size:12px">Review</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                cur = r;
                document.getElementById('ky-m-title').textContent = r.id + ': ' + r.entity;
                document.getElementById('ky-m-meta').textContent = 'Track: ' + r.type + ' · Risk: ' + r.risk + ' · Documents: ' + r.docs + ' · Submitted: ' + r.submitted;
                modal.hidden = false;
            });
            body.appendChild(tr);
        });
    }
    document.querySelectorAll('[data-ky-st]').forEach((b) => b.addEventListener('click', () => {
        filter = b.getAttribute('data-ky-st');
        document.querySelectorAll('[data-ky-st]').forEach((x) => x.classList.toggle('is-active', x === b));
        render();
    }));
    document.querySelectorAll('[data-ky-dec]').forEach((b) => b.addEventListener('click', () => {
        if (!cur) return;
        const st = b.getAttribute('data-ky-dec');
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: st + ' ' + cur.id + ' (' + cur.entity + ')',
            desc: 'Records compliance decision in the permanent audit log.',
            confirmLabel: 'Confirm',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('kyc.decide', { id: cur.id, status: st, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                cur.status = st; render(); window.nvAdminUi.toast(cur.id + ' marked ' + st + '.'); return true;
            },
        });
    }));
    document.getElementById('ky-m-close')?.addEventListener('click', () => { modal.hidden = true; });
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    render();
})();
</script>
