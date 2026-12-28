<?php

declare(strict_types=1);
/**
 * Admin GDPR/NDPR Privacy Requests (app/admin/pages/privacy.php)
 * Strictly single-function page for privacy requests table and Process modal.
 * RBAC: can_manage_risk
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_risk().
 */
$prE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$prProfile = nv_adm_get_profile();
$prCan     = !empty($prProfile['permissions']['can_manage_risk']);
$prData    = nv_adm_get_risk();
$prPrivacy = is_array($prData['privacy'] ?? null) ? array_values($prData['privacy']) : [];

$prOpen = 0;
$prFulfilled = 0;
$prDeletion = 0;
foreach ($prPrivacy as $p) {
    $st = strtolower((string) ($p['status'] ?? ''));
    if ($st === 'fulfilled') {
        $prFulfilled++;
    }
    if ($st === 'deletion queued') {
        $prDeletion++;
    }
    if (!in_array($st, ['fulfilled', 'deleted', 'closed'], true)) {
        $prOpen++;
    }
}

$prPayload = [
    'canManage' => $prCan,
    'roleLabel' => (string) ($prProfile['role_label'] ?? 'Read only'),
    'privacy'   => $prPrivacy,
];
$prFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pr { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pr button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.1);
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }

.nv-adm-pr-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-pr-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-pr-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-pr-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-pr-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-pr-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--pr-bg); color: var(--pr-fg);
}
.nv-adm-pr-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-pr-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-pr-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.pr-tone-blue    { --pr-bg: rgba(43, 91, 255, 0.12);  --pr-fg: #2b5bff; }
.pr-tone-emerald { --pr-bg: rgba(10, 143, 94, 0.12);  --pr-fg: #0a8f5e; }
.pr-tone-amber   { --pr-bg: rgba(245, 158, 11, 0.14); --pr-fg: #b45309; }
.pr-tone-violet  { --pr-bg: rgba(123, 92, 250, 0.13); --pr-fg: #6d4aff; }
html[data-theme="dark"] .pr-tone-blue    { --pr-bg: rgba(96, 165, 250, 0.18); --pr-fg: #93c5fd; }
html[data-theme="dark"] .pr-tone-emerald { --pr-bg: rgba(52, 211, 153, 0.18); --pr-fg: #6ee7b7; }
html[data-theme="dark"] .pr-tone-amber   { --pr-bg: rgba(251, 191, 36, 0.18); --pr-fg: #fcd34d; }
html[data-theme="dark"] .pr-tone-violet  { --pr-bg: rgba(167, 139, 250, 0.18); --pr-fg: #c4b5fd; }

.nv-adm-pr .nv-table th:first-child, .nv-adm-pr .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pr .nv-table th:last-child, .nv-adm-pr .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-pr-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-pr-modal[hidden] { display: none; }
.nv-adm-pr-mbox {
    width: 100%; max-width: 520px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-pr-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-pr-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-pr-meta {
    margin: 12px 0 16px; padding: 12px 14px; border-radius: 12px;
    border: 1px solid var(--nv-line); background: var(--nv-surface);
    font-size: 13px; color: var(--nv-ink-2); line-height: 1.5;
}
html[data-theme="dark"] .nv-adm-pr-meta { background: var(--nv-card-2); }
.nv-adm-pr-macts { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

@media (max-width: 1020px) { .nv-adm-pr-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-pr-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-pr">
    <?php if (!$prCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only Privacy Requests console for <strong><?= $prE($prProfile['role_label'] ?? 'Read only') ?></strong>. Processing GDPR / NDPR requests requires <code>can_manage_risk</code> (Compliance or Super Admin) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-pr-kgrid" aria-label="Privacy requests summary metrics">
        <article class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top">
                <span class="nv-adm-pr-kcard__lbl">Open Privacy Requests</span>
                <span class="nv-adm-pr-kcard__ico pr-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            </div>
            <strong class="nv-adm-pr-kcard__val" id="rk-kpi-priv"><?= $prOpen ?></strong>
            <span class="nv-adm-pr-kcard__sub">GDPR / NDPR SLA queue</span>
        </article>
        <article class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top">
                <span class="nv-adm-pr-kcard__lbl">Fulfilled Exports</span>
                <span class="nv-adm-pr-kcard__ico pr-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-pr-kcard__val" id="pr-kpi-fulfilled"><?= $prFulfilled ?></strong>
            <span class="nv-adm-pr-kcard__sub">Completed statutory requests</span>
        </article>
        <article class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top">
                <span class="nv-adm-pr-kcard__lbl">Deletion Queued</span>
                <span class="nv-adm-pr-kcard__ico pr-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg></span>
            </div>
            <strong class="nv-adm-pr-kcard__val" id="pr-kpi-deletion"><?= $prDeletion ?></strong>
            <span class="nv-adm-pr-kcard__sub">Scheduled erasure runs</span>
        </article>
        <article class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top">
                <span class="nv-adm-pr-kcard__lbl">Total Requests</span>
                <span class="nv-adm-pr-kcard__ico pr-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-pr-kcard__val" id="pr-kpi-total"><?= count($prPrivacy) ?></strong>
            <span class="nv-adm-pr-kcard__sub">All data subject tickets</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Privacy and data subject requests">
        <div class="nv-chead">
            <div>
                <h2>Privacy &amp; data subject requests</h2>
                <small>GDPR / NDPR exports, erasure queues, and identity verification deadlines</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Masked user</th>
                        <th>Request type</th>
                        <th>Due date</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="rk-privacy-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Privacy Action Modal -->
<div class="nv-adm-pr-modal" id="rk-priv-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rk-pm-title">
    <div class="nv-adm-pr-mbox">
        <div class="nv-adm-pr-minner">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="rk-pm-title" style="margin:0;font-size:17px">Process privacy request</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Track statutory fulfilment under GDPR / NDPR. All actions are audit-logged.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rk-pm-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-pr-meta" id="rk-pm-meta"></div>
            <div class="nv-adm-pr-macts">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rk-priv-dec="Verification Requested" style="height:35px;padding:0 14px;font-size:12.5px"<?= !$prCan ? ' disabled' : '' ?>>Request verification</button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rk-priv-dec="Deletion Queued" style="height:35px;padding:0 14px;font-size:12.5px;color:var(--nv-warn,#b45309)"<?= !$prCan ? ' disabled' : '' ?>>Queue deletion</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-rk-priv-dec="Fulfilled" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$prCan ? ' disabled' : '' ?>>Fulfil export</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($prPayload, $prFlags) ?>;
    const canManage = Boolean(data.canManage);
    const privacy = Array.isArray(data.privacy) ? data.privacy : [];
    let activePriv = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function updateKpis() {
        const openPriv = privacy.filter((p) => !['fulfilled', 'deleted', 'closed'].includes(String(p.status || '').toLowerCase())).length;
        const fulfilled = privacy.filter((p) => String(p.status || '').toLowerCase() === 'fulfilled').length;
        const deletion = privacy.filter((p) => String(p.status || '').toLowerCase() === 'deletion queued').length;
        $('rk-kpi-priv').textContent = String(openPriv);
        $('pr-kpi-fulfilled').textContent = String(fulfilled);
        $('pr-kpi-deletion').textContent = String(deletion);
        $('pr-kpi-total').textContent = String(privacy.length);
    }

    function privPillClass(status) {
        const s = String(status || '').toLowerCase();
        if (s === 'fulfilled') return 'is-good';
        if (s === 'deletion queued') return 'is-info';
        return 'is-warn';
    }

    function renderPrivacy() {
        const body = $('rk-privacy-body');
        if (!privacy.length) {
            body.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--nv-muted);font-size:13px">No privacy requests currently open.</td></tr>';
            return;
        }
        body.innerHTML = '';
        privacy.forEach((p) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(p.id) + '</b></td>' +
                '<td class="nv-mono">' + esc(p.user) + '</td>' +
                '<td><span class="nv-pill is-info">' + esc(p.type) + '</span></td>' +
                '<td class="nv-mono">' + esc(p.due) + '</td>' +
                '<td><span class="nv-pill ' + privPillClass(p.status) + '">' + esc(p.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 13px;font-size:12px">Process</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                activePriv = p;
                $('rk-pm-title').textContent = 'Process ' + p.id + ': ' + p.type;
                $('rk-pm-meta').innerHTML =
                    '<strong>Masked requester:</strong> <span class="nv-mono">' + esc(p.user) + '</span><br>' +
                    '<strong>Due date:</strong> <span class="nv-mono">' + esc(p.due) + '</span> &middot; ' +
                    '<strong>Current status:</strong> ' + esc(p.status);
                $('rk-priv-modal').hidden = false;
            });
            body.appendChild(tr);
        });
    }

    $('rk-pm-close').addEventListener('click', () => { $('rk-priv-modal').hidden = true; });
    $('rk-priv-modal').addEventListener('click', (e) => { if (e.target === $('rk-priv-modal')) $('rk-priv-modal').hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !$('rk-priv-modal').hidden) $('rk-priv-modal').hidden = true;
    });

    document.querySelectorAll('[data-rk-priv-dec]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!canManage || !activePriv) return;
            const nextStatus = btn.getAttribute('data-rk-priv-dec') || 'Fulfilled';
            const label = btn.textContent.trim();
            const target = activePriv;
            $('rk-priv-modal').hidden = true;
            window.nvAdminUi.openAuditReasonModal({
                title: label + ' (' + target.id + ')',
                desc: 'Updates ' + target.type + ' for ' + target.user + ' to "' + nextStatus + '".',
                confirmLabel: 'Confirm & log',
                onConfirm: async (reason) => {
                    const res = await window.nvAdminApi.dispatch('risk.decide', {
                        section: 'privacy',
                        id: target.id,
                        action: label,
                        status: nextStatus,
                        reason,
                    });
                    if (!res || !res.ok) {
                        window.nvAdminUi.toast((res && res.error) || 'Failed to update privacy request.');
                        return false;
                    }
                    target.status = nextStatus;
                    renderPrivacy();
                    updateKpis();
                    window.nvAdminUi.toast(target.id + ' updated to ' + nextStatus + ' and audit-logged.');
                    return true;
                },
            });
        });
    });

    renderPrivacy();
    updateKpis();
})();
</script>
