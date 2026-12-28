<?php

declare(strict_types=1);
/**
 * Admin Fraud Alerts (app/admin/pages/risk.php)
 * Strictly single-function page for fraud alerts table, risk score bar, and Review decision modal.
 * RBAC: can_manage_risk
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_risk().
 */
$rkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rkProfile = nv_adm_get_profile();
$rkCan     = !empty($rkProfile['permissions']['can_manage_risk']);
$rkData    = nv_adm_get_risk();
$rkAlerts  = is_array($rkData['alerts'] ?? null) ? array_values($rkData['alerts']) : [];

$rkOpenAlerts = 0;
$rkHighScore  = 0;
$rkCleared    = 0;
foreach ($rkAlerts as $a) {
    $st = strtolower((string) ($a['status'] ?? ''));
    if ($st === 'cleared') {
        $rkCleared++;
    } else {
        $rkOpenAlerts++;
    }
    if ((int) ($a['score'] ?? 0) >= 75) {
        $rkHighScore++;
    }
}

$rkPayload = [
    'canManage' => $rkCan,
    'roleLabel' => (string) ($rkProfile['role_label'] ?? 'Read only'),
    'alerts'    => $rkAlerts,
];
$rkFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rk { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rk button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.1);
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }

.nv-adm-rk-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rk-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-rk-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-rk-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rk-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rk-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rk-bg); color: var(--rk-fg);
}
.nv-adm-rk-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-rk-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-rk-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.rk-tone-amber   { --rk-bg: rgba(245, 158, 11, 0.14); --rk-fg: #b45309; }
.rk-tone-rose    { --rk-bg: rgba(220, 38, 38, 0.12);  --rk-fg: #dc2626; }
.rk-tone-emerald { --rk-bg: rgba(10, 143, 94, 0.12);  --rk-fg: #0a8f5e; }
.rk-tone-blue    { --rk-bg: rgba(43, 91, 255, 0.12);  --rk-fg: #2b5bff; }
html[data-theme="dark"] .rk-tone-amber   { --rk-bg: rgba(251, 191, 36, 0.18); --rk-fg: #fcd34d; }
html[data-theme="dark"] .rk-tone-rose    { --rk-bg: rgba(248, 113, 113, 0.18); --rk-fg: #fca5a5; }
html[data-theme="dark"] .rk-tone-emerald { --rk-bg: rgba(52, 211, 153, 0.18); --rk-fg: #6ee7b7; }
html[data-theme="dark"] .rk-tone-blue    { --rk-bg: rgba(96, 165, 250, 0.18); --rk-fg: #93c5fd; }

.nv-adm-rk .nv-table th:first-child, .nv-adm-rk .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rk .nv-table th:last-child, .nv-adm-rk .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-rk-score { display: flex; align-items: center; gap: 10px; min-width: 145px; }
.nv-adm-rk-bar { flex: 1; height: 7px; border-radius: 999px; background: var(--nv-line); overflow: hidden; }
.nv-adm-rk-bar > span { display: block; height: 100%; border-radius: 999px; background: #2b5bff; }
.nv-adm-rk-bar.is-bad > span  { background: var(--nv-bad, #dc2626); }
.nv-adm-rk-bar.is-warn > span { background: var(--nv-warn, #d97706); }
.nv-adm-rk-bar.is-good > span { background: var(--nv-good, #0a8f5e); }

.nv-adm-rk-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-rk-modal[hidden] { display: none; }
.nv-adm-rk-mbox {
    width: 100%; max-width: 520px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-rk-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-rk-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rk-meta {
    margin: 12px 0 16px; padding: 12px 14px; border-radius: 12px;
    border: 1px solid var(--nv-line); background: var(--nv-surface);
    font-size: 13px; color: var(--nv-ink-2); line-height: 1.5;
}
html[data-theme="dark"] .nv-adm-rk-meta { background: var(--nv-card-2); }
.nv-adm-rk-macts { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

@media (max-width: 1020px) { .nv-adm-rk-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-rk-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-rk">
    <?php if (!$rkCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only Fraud Alerts console for <strong><?= $rkE($rkProfile['role_label'] ?? 'Read only') ?></strong>. Recording fraud decisions requires <code>can_manage_risk</code> (Compliance or Super Admin) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-rk-kgrid" aria-label="Fraud alerts summary metrics">
        <article class="nv-adm-rk-kcard">
            <div class="nv-adm-rk-kcard__top">
                <span class="nv-adm-rk-kcard__lbl">Open Fraud Alerts</span>
                <span class="nv-adm-rk-kcard__ico rk-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-rk-kcard__val" id="rk-kpi-open"><?= $rkOpenAlerts ?></strong>
            <span class="nv-adm-rk-kcard__sub">Active fraud &amp; velocity reviews</span>
        </article>
        <article class="nv-adm-rk-kcard">
            <div class="nv-adm-rk-kcard__top">
                <span class="nv-adm-rk-kcard__lbl">High-Score Alerts (&gt;=75)</span>
                <span class="nv-adm-rk-kcard__ico rk-tone-rose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <strong class="nv-adm-rk-kcard__val" id="rk-kpi-high"><?= $rkHighScore ?></strong>
            <span class="nv-adm-rk-kcard__sub">Priority compliance threshold</span>
        </article>
        <article class="nv-adm-rk-kcard">
            <div class="nv-adm-rk-kcard__top">
                <span class="nv-adm-rk-kcard__lbl">Cleared Alerts</span>
                <span class="nv-adm-rk-kcard__ico rk-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-rk-kcard__val" id="rk-kpi-cleared"><?= $rkCleared ?></strong>
            <span class="nv-adm-rk-kcard__sub">Reviewed and resolved</span>
        </article>
        <article class="nv-adm-rk-kcard">
            <div class="nv-adm-rk-kcard__top">
                <span class="nv-adm-rk-kcard__lbl">Total Alerts</span>
                <span class="nv-adm-rk-kcard__ico rk-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-rk-kcard__val" id="rk-kpi-total"><?= count($rkAlerts) ?></strong>
            <span class="nv-adm-rk-kcard__sub">All indexed risk cases</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Fraud alerts and risk cases">
        <div class="nv-chead">
            <div>
                <h2>Fraud alerts &amp; risk cases</h2>
                <small>Review velocity, geo-mismatch, and payment anomaly signals with audit-logged decisions</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Rule</th>
                        <th>Risk score</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="rk-alerts-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Risk Decision Modal -->
<div class="nv-adm-rk-modal" id="rk-alert-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rk-am-title">
    <div class="nv-adm-rk-mbox">
        <div class="nv-adm-rk-minner">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="rk-am-title" style="margin:0;font-size:17px">Review risk alert</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Select a compliance action. Every decision requires an audit reason.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rk-am-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-rk-meta" id="rk-am-meta"></div>
            <div class="nv-adm-rk-macts">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rk-alert-dec="Cleared" style="height:35px;padding:0 14px;font-size:12.5px"<?= !$rkCan ? ' disabled' : '' ?>>Clear alert</button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rk-alert-dec="Wallet Held" style="height:35px;padding:0 14px;font-size:12.5px;color:var(--nv-warn,#b45309)"<?= !$rkCan ? ' disabled' : '' ?>>Hold wallet</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-rk-alert-dec="Suspended" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$rkCan ? ' disabled' : '' ?>>Suspend account</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($rkPayload, $rkFlags) ?>;
    const canManage = Boolean(data.canManage);
    const alerts = Array.isArray(data.alerts) ? data.alerts : [];
    let activeAlert = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function updateKpis() {
        const cleared = alerts.filter((a) => String(a.status || '').toLowerCase() === 'cleared').length;
        const openAlerts = alerts.length - cleared;
        const highScore = alerts.filter((a) => Number(a.score || 0) >= 75).length;
        $('rk-kpi-open').textContent = String(openAlerts);
        $('rk-kpi-high').textContent = String(highScore);
        $('rk-kpi-cleared').textContent = String(cleared);
        $('rk-kpi-total').textContent = String(alerts.length);
    }

    function alertPillClass(status) {
        const s = String(status || '').toLowerCase();
        if (s === 'cleared') return 'is-good';
        if (s === 'suspended') return 'is-bad';
        return 'is-warn';
    }

    function renderAlerts() {
        const body = $('rk-alerts-body');
        if (!alerts.length) {
            body.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:24px;color:var(--nv-muted);font-size:13px">No fraud alerts currently queued.</td></tr>';
            return;
        }
        body.innerHTML = '';
        alerts.forEach((a) => {
            const score = Math.max(0, Math.min(100, Number(a.score || 0)));
            const scoreTone = score >= 75 ? 'is-bad' : (score >= 50 ? 'is-warn' : 'is-good');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(a.id) + '</b></td>' +
                '<td style="font-weight:600;color:var(--nv-ink)">' + esc(a.user) + '</td>' +
                '<td>' + esc(a.rule) + '</td>' +
                '<td><div class="nv-adm-rk-score"><div class="nv-adm-rk-bar ' + scoreTone + '"><span style="width:' + score + '%"></span></div><span class="nv-pill ' + scoreTone + ' nv-mono">' + score + '</span></div></td>' +
                '<td><span class="nv-pill ' + alertPillClass(a.status) + '">' + esc(a.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--add" style="height:30px;padding:0 13px;font-size:12px">Review</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                activeAlert = a;
                $('rk-am-title').textContent = 'Review ' + a.id + ': ' + a.user;
                $('rk-am-meta').innerHTML =
                    '<strong>Triggered rule:</strong> ' + esc(a.rule) + '<br>' +
                    '<strong>Risk score:</strong> <span class="nv-mono">' + score + ' / 100</span> &middot; ' +
                    '<strong>Current status:</strong> ' + esc(a.status);
                $('rk-alert-modal').hidden = false;
            });
            body.appendChild(tr);
        });
    }

    $('rk-am-close').addEventListener('click', () => { $('rk-alert-modal').hidden = true; });
    $('rk-alert-modal').addEventListener('click', (e) => { if (e.target === $('rk-alert-modal')) $('rk-alert-modal').hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !$('rk-alert-modal').hidden) $('rk-alert-modal').hidden = true;
    });

    document.querySelectorAll('[data-rk-alert-dec]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!canManage || !activeAlert) return;
            const nextStatus = btn.getAttribute('data-rk-alert-dec') || 'Cleared';
            const label = btn.textContent.trim();
            const target = activeAlert;
            $('rk-alert-modal').hidden = true;
            window.nvAdminUi.openAuditReasonModal({
                title: label + ' (' + target.id + ')',
                desc: 'Applies "' + nextStatus + '" to ' + target.user + ' for rule: ' + target.rule + '.',
                confirmLabel: 'Confirm & log',
                onConfirm: async (reason) => {
                    const res = await window.nvAdminApi.dispatch('risk.decide', {
                        section: 'alert',
                        id: target.id,
                        decision: label,
                        status: nextStatus,
                        reason,
                    });
                    if (!res || !res.ok) {
                        window.nvAdminUi.toast((res && res.error) || 'Failed to record risk decision.');
                        return false;
                    }
                    target.status = nextStatus;
                    renderAlerts();
                    updateKpis();
                    window.nvAdminUi.toast(target.id + ' updated to ' + nextStatus + ' and audit-logged.');
                    return true;
                },
            });
        });
    });

    renderAlerts();
    updateKpis();
})();
</script>
