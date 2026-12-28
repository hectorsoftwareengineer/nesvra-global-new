<?php

declare(strict_types=1);
/**
 * Admin Payment Gateways (app/admin/pages/gateways.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$gwE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$gwProfile  = nv_adm_get_profile();
$gwCan      = !empty($gwProfile['permissions']['can_manage_providers']);
$gwData     = nv_adm_get_providers();
$gwGateways = is_array($gwData['gateways'] ?? null) ? array_values($gwData['gateways']) : [];

$gwActive  = 0;
$gwStandby = 0;
$gwPaused  = 0;
foreach ($gwGateways as $gw) {
    $st = strtolower(trim((string) ($gw['status'] ?? '')));
    if ($st === 'active') {
        $gwActive++;
    } elseif ($st === 'standby' || $st === 'candidate') {
        $gwStandby++;
    } elseif ($st === 'paused' || $st === 'degraded') {
        $gwPaused++;
    }
}

$gwPayload = [
    'canManage' => $gwCan,
    'gateways'  => $gwGateways,
];
$gwFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-gw { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-gw-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-gw-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-gw-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-gw-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-gw-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--gw-bg); color: var(--gw-fg);
}
.nv-adm-gw-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-gw-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-gw-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.gw-tone-violet  { --gw-bg: rgba(123, 92, 250, 0.13); --gw-fg: #6d4aff; }
.gw-tone-emerald { --gw-bg: rgba(10, 143, 94, 0.12);  --gw-fg: #0a8f5e; }
.gw-tone-blue    { --gw-bg: rgba(43, 91, 255, 0.12);  --gw-fg: #2b5bff; }
.gw-tone-rose    { --gw-bg: rgba(225, 29, 72, 0.12);  --gw-fg: #be123c; }
html[data-theme="dark"] .gw-tone-violet  { --gw-bg: rgba(167, 139, 250, 0.18); --gw-fg: #c4b5fd; }
html[data-theme="dark"] .gw-tone-emerald { --gw-bg: rgba(52, 211, 153, 0.18);  --gw-fg: #6ee7b7; }
html[data-theme="dark"] .gw-tone-blue    { --gw-bg: rgba(96, 165, 250, 0.18);  --gw-fg: #93c5fd; }
html[data-theme="dark"] .gw-tone-rose    { --gw-bg: rgba(251, 113, 133, 0.18); --gw-fg: #fda4af; }

.nv-adm-gw .nv-table th:first-child, .nv-adm-gw .nv-table td:first-child { padding-left: 20px; }
.nv-adm-gw .nv-table th:last-child, .nv-adm-gw .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-gw-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-gw-rowbtn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-adm-gw button[disabled] { opacity: 0.48; cursor: not-allowed; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-gw-sel, .nv-adm-gw-ta {
    width: 100%; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
.nv-adm-gw-sel { height: 38px; }
.nv-adm-gw-ta { min-height: 76px; padding: 9px 11px; resize: vertical; }
html[data-theme="dark"] .nv-adm-gw-sel,
html[data-theme="dark"] .nv-adm-gw-ta { background: var(--nv-card-2); }
.nv-adm-gw-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }

@media (max-width: 1180px) { .nv-adm-gw-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-gw-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-gw">
    <?php if (!$gwCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only payment gateways view for <strong><?= $gwE($gwProfile['role_label'] ?? 'Read only') ?></strong>. Changing gateway status requires Provider Operations or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-gw-kgrid" aria-label="Payment gateway KPIs">
        <article class="nv-adm-gw-kcard gw-tone-violet">
            <div class="nv-adm-gw-kcard__top">
                <span class="nv-adm-gw-kcard__lbl">Configured Gateways</span>
                <span class="nv-adm-gw-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></span>
            </div>
            <b class="nv-adm-gw-kcard__val" id="gw-kpi-total"><?= count($gwGateways) ?></b>
            <span class="nv-adm-gw-kcard__sub">Total acquiring integrations</span>
        </article>
        <article class="nv-adm-gw-kcard gw-tone-emerald">
            <div class="nv-adm-gw-kcard__top">
                <span class="nv-adm-gw-kcard__lbl">Active Gateways</span>
                <span class="nv-adm-gw-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-gw-kcard__val" id="gw-kpi-active"><?= $gwE((string) $gwActive) ?></b>
            <span class="nv-adm-gw-kcard__sub">Accepting live checkout traffic</span>
        </article>
        <article class="nv-adm-gw-kcard gw-tone-blue">
            <div class="nv-adm-gw-kcard__top">
                <span class="nv-adm-gw-kcard__lbl">Standby / Candidate</span>
                <span class="nv-adm-gw-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
            </div>
            <b class="nv-adm-gw-kcard__val" id="gw-kpi-standby"><?= $gwE((string) $gwStandby) ?></b>
            <span class="nv-adm-gw-kcard__sub">Ready for failover promotion</span>
        </article>
        <article class="nv-adm-gw-kcard gw-tone-rose">
            <div class="nv-adm-gw-kcard__top">
                <span class="nv-adm-gw-kcard__lbl">Degraded / Paused</span>
                <span class="nv-adm-gw-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-gw-kcard__val" id="gw-kpi-paused"><?= $gwE((string) $gwPaused) ?></b>
            <span class="nv-adm-gw-kcard__sub">Requires review or disabled</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Payment gateways</h2>
                <small>Acquiring coverage, supported checkout methods, and live traffic state</small>
            </div>
            <span class="nv-pill is-info"><?= count($gwGateways) ?> gateways</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Gateway</th>
                        <th>Regions</th>
                        <th>Methods</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="gw-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Gateway Configure Modal -->
<div class="nv-adm-dm" id="gw-modal" hidden role="dialog" aria-modal="true" aria-labelledby="gw-m-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="gw-m-title" style="margin:0;font-size:17px">Configure gateway</h3>
                <p id="gw-m-meta" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-gw-close="gw-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="gw-form" style="display:flex;flex-direction:column;gap:13px;margin-top:14px">
            <div>
                <label for="gw-m-status" class="nv-adm-gw-lbl">Gateway status</label>
                <select id="gw-m-status" name="status" class="nv-adm-gw-sel">
                    <option value="Active">Active</option>
                    <option value="Standby">Standby</option>
                    <option value="Candidate">Candidate</option>
                    <option value="Degraded">Degraded</option>
                    <option value="Paused">Paused</option>
                </select>
            </div>
            <div>
                <label for="gw-m-note" class="nv-adm-gw-lbl">Rollout note (optional)</label>
                <textarea id="gw-m-note" name="note" class="nv-adm-gw-ta" placeholder="e.g. Promoted to Active for NG card failover."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-gw-close="gw-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$gwCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const state = <?= json_encode($gwPayload, $gwFlags) ?>;
    const gwBody = document.getElementById('gw-body');
    const gwModal = document.getElementById('gw-modal');
    let activeGwIdx = -1;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function gwStatusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'healthy' || s === 'active') return 'is-good';
        if (s === 'degraded' || s === 'standby') return 'is-warn';
        if (s === 'drain' || s === 'candidate') return 'is-info';
        return 'is-bad';
    }
    function closeModal(el) { if (el) el.hidden = true; }

    function updateKpis() {
        const gws = state.gateways || [];
        const active = gws.filter((g) => String(g.status || '').toLowerCase() === 'active').length;
        const standby = gws.filter((g) => ['standby', 'candidate'].includes(String(g.status || '').toLowerCase())).length;
        const paused = gws.filter((g) => ['paused', 'degraded'].includes(String(g.status || '').toLowerCase())).length;

        const elTotal = document.getElementById('gw-kpi-total');
        const elActive = document.getElementById('gw-kpi-active');
        const elStandby = document.getElementById('gw-kpi-standby');
        const elPaused = document.getElementById('gw-kpi-paused');

        if (elTotal) elTotal.textContent = String(gws.length);
        if (elActive) elActive.textContent = String(active);
        if (elStandby) elStandby.textContent = String(standby);
        if (elPaused) elPaused.textContent = String(paused);
    }

    function renderGateways() {
        gwBody.innerHTML = '';
        state.gateways.forEach((g, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b>' + esc(g.name) + '</b>' + (g.last_note ? '<div class="nv-adm-gw-sub">' + esc(g.last_note) + '</div>' : '') + '</td>' +
                '<td>' + esc(g.regions) + '</td>' +
                '<td>' + esc(g.methods) + '</td>' +
                '<td><span class="nv-pill ' + gwStatusClass(g.status) + '">' + esc(g.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-gw-rowbtn"' + (!state.canManage ? ' disabled' : '') + '>Configure</button></td>';
            tr.querySelector('button').addEventListener('click', () => openGatewayModal(idx));
            gwBody.appendChild(tr);
        });
    }

    function openGatewayModal(idx) {
        const g = state.gateways[idx];
        if (!g) return;
        activeGwIdx = idx;
        document.getElementById('gw-m-title').textContent = 'Configure ' + g.name;
        document.getElementById('gw-m-meta').textContent = g.regions + ' \u00B7 ' + g.methods;
        document.getElementById('gw-m-status').value = g.status || 'Active';
        document.getElementById('gw-m-note').value = g.last_note || '';
        gwModal.hidden = false;
    }

    document.querySelectorAll('[data-gw-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(document.getElementById(btn.getAttribute('data-gw-close'))));
    });
    if (gwModal) {
        gwModal.addEventListener('click', (e) => { if (e.target === gwModal) closeModal(gwModal); });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (gwModal && !gwModal.hidden) closeModal(gwModal);
    });

    document.getElementById('gw-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const g = state.gateways[activeGwIdx];
        if (!g || !state.canManage) return;
        const status = document.getElementById('gw-m-status').value;
        const note = document.getElementById('gw-m-note').value.trim();
        closeModal(gwModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Set gateway ' + g.name + ' to ' + status,
            desc: 'Updates acquiring gateway state from ' + g.status + ' to ' + status + '.',
            confirmLabel: 'Apply & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('providers.toggle', {
                    kind: 'gateway',
                    name: g.name,
                    previous_status: g.status,
                    status,
                    note,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to update gateway.');
                    return false;
                }
                g.status = status;
                g.last_note = note;
                renderGateways();
                updateKpis();
                window.nvAdminUi.toast(g.name + ' updated to ' + status + '.');
                return true;
            },
        });
    });

    renderGateways();
    updateKpis();
})();
</script>
