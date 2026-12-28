<?php

declare(strict_types=1);
/**
 * Shared 360-Degree Entity Dossier Renderer (app/admin/partials/entity-dossier.php)
 * Used by users, agents, merchants, corporates, developers, and partners when ?id=<ID> is set.
 * Enforces RBAC, mandatory audit reasons, X-Idempotency-Key, and 4-eyes Ledger Adjustment requests.
 * Expects $dossier (array from nv_adm_get_entity_dossier()) to be defined.
 */

$dsE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$dsProfile = nv_adm_get_profile();
$dsPerms = is_array($dsProfile['permissions'] ?? null) ? $dsProfile['permissions'] : [];
$dsActor = (string) ($dsProfile['name'] ?? 'Grace Mwangi');

$dsPayload = [
    'actor'   => $dsActor,
    'perms'   => $dsPerms,
    'dossier' => $dossier,
];
$dsFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;

$dsStClass = static function (string $s): string {
    $l = strtolower(trim($s));
    if (in_array($l, ['active', 'verified', 'approved', 'completed', 'paid', 'enabled', 'healthy'], true)) return 'is-good';
    if (in_array($l, ['suspended', 'rejected', 'revoked', 'frozen', 'failed', 'paused', 'wallet held', 'float frozen', 'settlement hold'], true)) return 'is-bad';
    if (in_array($l, ['pending', 'in review', 'more info needed', 'flagged', 'partial', 'escalated', 'unknown'], true)) return 'is-warn';
    return 'is-info';
};
?>
<style>
.nv-dos { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-dos-top {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 14px 20px; flex-wrap: wrap;
    padding: 18px 20px; border-radius: 18px; background: var(--nv-card); border: 1px solid var(--nv-line);
}
.nv-dos-idrow { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-dos-flag { width: 24px; height: 24px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-dos-name { margin: 6px 0 3px; font-size: 20px; font-weight: 700; color: var(--nv-ink); }
.nv-dos-sub { font-size: 12.5px; color: var(--nv-muted); }
.nv-dos-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-dos-acts button[disabled] { opacity: 0.45; cursor: not-allowed; }

.nv-dos-tabs { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.nv-dos-tab {
    display: inline-flex; align-items: center; gap: 6px; height: 35px; padding: 0 14px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-dos-tab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-dos-grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
.nv-dos-kvrow { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--nv-line); font-size: 13px; }
.nv-dos-kvrow:last-child { border-bottom: 0; }
.nv-dos-kvrow span { color: var(--nv-muted); }
.nv-dos-kvrow strong { color: var(--nv-ink); text-align: right; }
.nv-dos-deep {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 13px 16px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-dos-deep { background: var(--nv-card-2); }
.nv-dos .nv-table th:first-child, .nv-dos .nv-table td:first-child { padding-left: 20px; }
.nv-dos .nv-table th:last-child, .nv-dos .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-dos-note-ta {
    width: 100%; min-height: 76px; padding: 10px 12px; border-radius: 11px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px; resize: vertical;
}
html[data-theme="dark"] .nv-dos-note-ta { background: var(--nv-card-2); }
.nv-dos-adjm { position: fixed; inset: 0; z-index: 142; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.58); backdrop-filter: blur(4px); }
.nv-dos-adjm[hidden] { display: none; }
.nv-dos-adjbox { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.36); }
html[data-theme="dark"] .nv-dos-adjbox { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-dos-adjin { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-dos-in, .nv-dos-sel { width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; }
html[data-theme="dark"] .nv-dos-in, html[data-theme="dark"] .nv-dos-sel { background: var(--nv-card-2); }
@media (max-width: 960px) { .nv-dos-grid2 { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-dos" id="nv-dos-root">
    <!-- Top Identity & Action Bar -->
    <section class="nv-dos-top" aria-label="Entity header and controls">
        <div>
            <div class="nv-dos-idrow">
                <a href="./?page=<?= $dsE($dossier['page']) ?>" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px">&larr; <?= $dsE($dossier['dir_label']) ?></a>
                <span class="nv-dos-flag"><?= nv_adm_flag_svg((string) ($dossier['country'] ?? 'us')) ?></span>
                <b class="nv-mono" style="font-size:13.5px;color:var(--nv-ink)"><?= $dsE($dossier['id']) ?></b>
                <span class="nv-pill <?= $dsE($dsStClass((string) $dossier['status'])) ?>" id="nv-dos-status"><?= $dsE($dossier['status']) ?></span>
                <span class="nv-pill is-info"><?= $dsE($dossier['badge_secondary']) ?></span>
            </div>
            <h2 class="nv-dos-name"><?= $dsE($dossier['name']) ?></h2>
            <div class="nv-dos-sub"><?= $dsE($dossier['subtitle']) ?> &middot; Joined <?= $dsE($dossier['created_at']) ?> &middot; Risk: <strong><?= $dsE($dossier['risk_score']) ?></strong></div>
        </div>
        <div class="nv-dos-acts" id="nv-dos-acts">
            <?php foreach (($dossier['actions'] ?? []) as $act):
                $allowed = !empty($dsPerms[(string) ($act['perm'] ?? 'can_manage_users')]);
            ?>
                <button
                    type="button"
                    class="nv-pbtn <?= ($act['tone'] ?? 'ghost') === 'add' ? 'nv-pbtn--add' : 'nv-pbtn--ghost' ?>"
                    style="height:34px;padding:0 13px;font-size:12px"
                    data-dos-act="<?= $dsE(json_encode($act, $dsFlags)) ?>"
                    <?= !$allowed ? 'disabled title="Insufficient role permissions"' : '' ?>>
                    <?= $dsE($act['label']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4 Entity KPIs -->
    <section class="nv-figs" aria-label="Account summary metrics">
        <?php foreach (($dossier['kpis'] ?? []) as $kp): ?>
            <article class="nv-fig">
                <div class="nv-fig__top"><span class="nv-fig__label"><?= $dsE($kp['label']) ?></span></div>
                <b class="nv-fig__value" style="font-size:24px"><?= $dsE($kp['value']) ?></b>
                <div class="nv-fig__foot"><span class="nv-fig__sub"><?= $dsE($kp['sub']) ?></span></div>
            </article>
        <?php endforeach; ?>
    </section>

    <!-- 6-Tab 360 Navigation -->
    <div class="nv-dos-tabs" role="tablist" aria-label="360-degree profile sections">
        <button type="button" role="tab" class="nv-dos-tab is-active" data-dos-tab="overview">Overview &amp; balances</button>
        <button type="button" role="tab" class="nv-dos-tab" data-dos-tab="docs">KYC / KYB documents (<?= count($dossier['docs'] ?? []) ?>)</button>
        <button type="button" role="tab" class="nv-dos-tab" data-dos-tab="orders">Orders &amp; ledger (<?= count($dossier['orders'] ?? []) ?>)</button>
        <button type="button" role="tab" class="nv-dos-tab" data-dos-tab="deep"><?= $dsE($dossier['deep_tab_label'] ?? 'Controls') ?></button>
        <button type="button" role="tab" class="nv-dos-tab" data-dos-tab="tickets">Tickets &amp; disputes (<?= count($dossier['tickets'] ?? []) ?>)</button>
        <button type="button" role="tab" class="nv-dos-tab" data-dos-tab="notes">Notes &amp; audit</button>
    </div>

    <!-- Tab 1: Overview & Balances -->
    <section class="nv-dos-grid2" data-dos-panel="overview">
        <div class="nv-card">
            <h2 style="margin:0 0 10px;font-size:15.5px">Account profile</h2>
            <div class="nv-dos-kvrow"><span>Entity ID</span><strong class="nv-mono"><?= $dsE($dossier['id']) ?></strong></div>
            <div class="nv-dos-kvrow"><span>Status</span><strong><?= $dsE($dossier['status']) ?></strong></div>
            <div class="nv-dos-kvrow"><span>Country / Market</span><strong><?= $dsE($dossier['country']) ?></strong></div>
            <div class="nv-dos-kvrow"><span>Risk score</span><strong><?= $dsE($dossier['risk_score']) ?></strong></div>
            <div class="nv-dos-kvrow"><span>Last active</span><strong><?= $dsE($dossier['last_active']) ?></strong></div>
            <div class="nv-dos-kvrow"><span>Onboarded</span><strong><?= $dsE($dossier['created_at']) ?></strong></div>
        </div>
        <div class="nv-card nv-card--flush">
            <div class="nv-chead"><div><h2>Wallets &amp; balances</h2><small>Direct edits disabled; use 4-eyes Ledger Adjustment</small></div></div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead><tr><th>Currency</th><th class="is-right">Available</th><th class="is-right">Reserved</th><th>State</th></tr></thead>
                    <tbody>
                        <?php foreach (($dossier['wallets'] ?? []) as $w): ?>
                            <tr>
                                <td class="nv-mono"><b><?= $dsE($w['currency']) ?></b></td>
                                <td class="is-right nv-mono"><b><?= $dsE($w['available']) ?></b></td>
                                <td class="is-right nv-mono"><?= $dsE($w['reserved']) ?></td>
                                <td><span class="nv-pill is-good"><?= $dsE($w['state']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Tab 2: KYC / KYB Verification Documents -->
    <section class="nv-card nv-card--flush" data-dos-panel="docs" hidden>
        <div class="nv-chead"><div><h2>Submitted verification documents</h2><small>Inspect, approve, request re-upload, or reject individual documents with an audit reason</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>Doc ID / Name</th><th>Category</th><th>Submitted</th><th>Reviewer Note</th><th>Status</th><th class="is-right">Decision</th></tr></thead>
                <tbody id="nv-dos-docs-body"></tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Orders & Ledger -->
    <section class="nv-card nv-card--flush" data-dos-panel="orders" hidden>
        <div class="nv-chead"><div><h2>Order &amp; payout history</h2><small>Recent activity linked to this account across NESVRA rails</small></div></div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead><tr><th>Order / Ref</th><th>Item</th><th>Payment Rail</th><th class="is-right">Amount</th><th>Status</th><th>Date (UTC)</th></tr></thead>
                <tbody>
                    <?php foreach (($dossier['orders'] ?? []) as $o): ?>
                        <tr>
                            <td class="nv-mono"><b><?= $dsE($o['id']) ?></b></td>
                            <td><?= $dsE($o['item']) ?></td>
                            <td><?= $dsE($o['rail']) ?></td>
                            <td class="is-right nv-mono"><b><?= $dsE($o['amount']) ?></b></td>
                            <td><span class="nv-pill <?= $dsE($dsStClass((string) $o['status'])) ?>"><?= $dsE($o['status']) ?></span></td>
                            <td class="nv-mono" style="font-size:12px;color:var(--nv-muted)"><?= $dsE($o['date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 4: Entity-Specific Deep Controls -->
    <section class="nv-card" data-dos-panel="deep" hidden>
        <h2 style="margin:0 0 12px;font-size:16px"><?= $dsE($dossier['deep_tab_label'] ?? 'Account controls') ?></h2>
        <div style="display:flex;flex-direction:column;gap:10px">
            <?php foreach (($dossier['domain_rows'] ?? []) as $dr): ?>
                <div class="nv-dos-deep">
                    <div>
                        <b style="font-size:13.5px;color:var(--nv-ink)"><?= $dsE($dr['title']) ?></b>
                        <div style="font-size:12px;color:var(--nv-muted);margin-top:2px"><?= $dsE($dr['meta']) ?></div>
                    </div>
                    <span class="nv-pill <?= $dsE($dr['tone'] ?? 'is-info') ?>"><?= $dsE($dr['badge']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tab 5: Tickets & Disputes -->
    <section class="nv-card nv-card--flush" data-dos-panel="tickets" hidden>
        <div class="nv-chead"><div><h2>Support tickets &amp; Rihana handovers</h2><small>Click Open in Ops to jump straight into the WhatsApp-style support room</small></div></div>
        <?php if (empty($dossier['tickets'])): ?>
            <div style="padding:32px 20px;text-align:center;color:var(--nv-muted);font-size:13px">No open or historical support tickets for this account.</div>
        <?php else: ?>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead><tr><th>Case ID</th><th>Subject</th><th>Channel</th><th>Status</th><th class="is-right">Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($dossier['tickets'] as $tk): ?>
                            <tr>
                                <td class="nv-mono"><b><?= $dsE($tk['id']) ?></b></td>
                                <td><?= $dsE($tk['subject']) ?></td>
                                <td><span class="nv-pill is-info"><?= $dsE($tk['channel']) ?></span></td>
                                <td><span class="nv-pill <?= $dsE($dsStClass((string) $tk['status'])) ?>"><?= $dsE($tk['status']) ?></span></td>
                                <td class="is-right"><a class="nv-pbtn nv-pbtn--ghost" href="<?= $dsE($tk['ops_href']) ?>" style="height:30px;padding:0 12px;font-size:12px">Open in Ops &rarr;</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <!-- Tab 6: Compliance Notes & Audit Log -->
    <section class="nv-dos-grid2" data-dos-panel="notes" hidden>
        <div class="nv-card">
            <h2 style="margin:0 0 10px;font-size:15.5px">Internal compliance notes</h2>
            <div id="nv-dos-notes-list" style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px"></div>
            <form id="nv-dos-note-form" style="display:flex;flex-direction:column;gap:8px">
                <textarea id="nv-dos-note-in" class="nv-dos-note-ta" placeholder="Add an append-only staff note (visible only to Admin & Compliance)..."></textarea>
                <div style="display:flex;justify-content:flex-end"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 16px;font-size:12.5px">Add note</button></div>
            </form>
        </div>
        <div class="nv-card nv-card--flush">
            <div class="nv-chead"><div><h2>Entity audit trail</h2><small>Immutable record of admin actions on <?= $dsE($dossier['id']) ?></small></div></div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead><tr><th>Action</th><th>Actor</th><th>Reason</th><th>Time</th></tr></thead>
                    <tbody id="nv-dos-audit-body"></tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- 4-Eyes Ledger Adjustment Modal (NEVER instant silent balance edit) -->
<div class="nv-dos-adjm" id="nv-dos-adj-modal" hidden role="dialog" aria-modal="true">
    <div class="nv-dos-adjbox"><div class="nv-dos-adjin">
        <div style="display:flex;justify-content:space-between;gap:12px">
            <div>
                <h3 style="margin:0;font-size:17px">Request Ledger Adjustment (4-Eyes)</h3>
                <p style="margin:4px 0 0;font-size:12px;color:var(--nv-muted)">Creates a balanced double-entry journal queued for 2nd Finance Manager approval.</p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-adj-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="nv-dos-adj-form" style="display:flex;flex-direction:column;gap:11px;margin-top:14px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Direction</label><select class="nv-dos-sel" name="direction"><option value="credit">Credit (Add)</option><option value="debit">Debit (Deduct)</option></select></div>
                <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Currency</label><select class="nv-dos-sel" name="currency"><option>USD</option><option>NGN</option><option>GBP</option><option>EUR</option></select></div>
            </div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Amount</label><input class="nv-dos-in" name="amount" type="number" step="0.01" min="0.01" required placeholder="50.00"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Linked Order / Ticket Ref (required)</label><input class="nv-dos-in" name="ref" required placeholder="e.g. ORD-010292 or SUP-880"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Audit reason (min 8 chars)</label><textarea class="nv-dos-note-ta" name="reason" required placeholder="Explain why this adjustment is required."></textarea></div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px">Submit for 2nd approval</button></div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const cfg = <?= json_encode($dsPayload, $dsFlags) ?>;
    const dos = cfg.dossier;
    const docs = Array.isArray(dos.docs) ? dos.docs : [];
    const notes = Array.isArray(dos.notes) ? dos.notes : [];
    const audit = Array.isArray(dos.audit) ? dos.audit : [];
    const canKyc = Boolean(cfg.perms && cfg.perms.can_approve_kyc);

    function esc(v) { return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
    function stCls(s) {
        const l = String(s || '').toLowerCase();
        if (l === 'verified' || l === 'approved' || l === 'active') return 'is-good';
        if (l === 'rejected' || l === 'suspended' || l === 'frozen') return 'is-bad';
        return 'is-warn';
    }
    function pushAudit(action, reason) {
        audit.unshift({ id: 'AAD-' + (910 + audit.length), actor: cfg.actor, action, reason, time: new Date().toISOString().replace('T', ' ').slice(0, 19) + ' UTC' });
        renderAudit();
    }

    // Tab switching
    document.querySelectorAll('[data-dos-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.getAttribute('data-dos-tab');
            document.querySelectorAll('[data-dos-tab]').forEach((b) => b.classList.toggle('is-active', b === btn));
            document.querySelectorAll('[data-dos-panel]').forEach((p) => { p.hidden = p.getAttribute('data-dos-panel') !== t; });
        });
    });

    // Header actions
    const adjModal = document.getElementById('nv-dos-adj-modal');
    document.querySelectorAll('[data-dos-act]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.disabled) return;
            const act = JSON.parse(btn.getAttribute('data-dos-act') || '{}');
            if (act.is_adj) { if (adjModal) adjModal.hidden = false; return; }
            window.nvAdminUi.openAuditReasonModal({
                title: act.label + ' (' + dos.id + ')',
                desc: 'Applies action to ' + dos.name + ' and records to the immutable audit trail.',
                confirmLabel: act.label,
                onConfirm: async (reason) => {
                    const res = await window.nvAdminApi.dispatch(act.route, { id: dos.id, type: dos.type, status: act.next_status || undefined, reason });
                    if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Action failed.'); return false; }
                    if (act.next_status) {
                        const pill = document.getElementById('nv-dos-status');
                        if (pill) { pill.className = 'nv-pill ' + stCls(act.next_status); pill.textContent = act.next_status; }
                    }
                    pushAudit(String(act.key || 'ACTION').toUpperCase(), reason);
                    window.nvAdminUi.toast(act.label + ' recorded for ' + dos.id + '.');
                    return true;
                },
            });
        });
    });

    // 4-Eyes Ledger Adjustment Form
    document.getElementById('nv-adj-close')?.addEventListener('click', () => { if (adjModal) adjModal.hidden = true; });
    adjModal?.addEventListener('click', (e) => { if (e.target === adjModal) adjModal.hidden = true; });
    document.getElementById('nv-dos-adj-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.currentTarget);
        const reason = String(fd.get('reason') || '').trim();
        if (reason.length < 8) { window.nvAdminUi.toast('Enter at least 8 characters for the audit reason.'); return; }
        const payload = { entity_id: dos.id, entity_type: dos.type, direction: fd.get('direction'), currency: fd.get('currency'), amount: Number(fd.get('amount') || 0), ref: fd.get('ref'), reason };
        const res = await window.nvAdminApi.dispatch('ledger.request_adjustment', payload);
        if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Request failed.'); return; }
        pushAudit('ADJ_REQUESTED', payload.direction.toUpperCase() + ' ' + payload.currency + ' ' + payload.amount + ' (' + payload.ref + ') - pending 2nd approver');
        e.currentTarget.reset();
        if (adjModal) adjModal.hidden = true;
        window.nvAdminUi.toast('Adjustment queued for 2nd Finance Manager approval (4-eyes).');
    });

    // KYC/KYB Docs table with inline document review
    function renderDocs() {
        const body = document.getElementById('nv-dos-docs-body');
        if (!body) return;
        body.innerHTML = '';
        docs.forEach((d) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(d.id) + '</b><div style="font-size:12px;color:var(--nv-ink)">' + esc(d.name) + '</div></td>' +
                '<td>' + esc(d.category) + '</td>' +
                '<td class="nv-mono" style="font-size:12px;color:var(--nv-muted)">' + esc(d.submitted) + '</td>' +
                '<td style="font-size:12px;color:var(--nv-muted)">' + esc(d.note) + '</td>' +
                '<td><span class="nv-pill ' + stCls(d.status) + '">' + esc(d.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:29px;padding:0 11px;font-size:12px"' + (!canKyc ? ' disabled' : '') + '>' + (d.status === 'Verified' ? 'Re-review' : 'Verify doc') + '</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                window.nvAdminUi.openAuditReasonModal({
                    title: 'Verify document ' + d.id + ' (' + d.name + ')',
                    desc: 'Marks this document Verified for ' + dos.name + ' and logs the review.',
                    confirmLabel: 'Mark Verified',
                    onConfirm: async (reason) => {
                        const res = await window.nvAdminApi.dispatch('kyc.review_doc', { entity_id: dos.id, doc_id: d.id, status: 'Verified', reason });
                        if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                        d.status = 'Verified'; d.note = reason;
                        renderDocs(); pushAudit('DOC_VERIFIED', d.id + ': ' + reason);
                        window.nvAdminUi.toast(d.id + ' verified.'); return true;
                    },
                });
            });
            body.appendChild(tr);
        });
    }

    function renderNotes() {
        const list = document.getElementById('nv-dos-notes-list');
        if (!list) return;
        list.innerHTML = '';
        notes.forEach((n) => {
            const box = document.createElement('div');
            box.style.cssText = 'padding:10px 12px;border-radius:11px;background:var(--nv-surface);border:1px solid var(--nv-line);font-size:12.5px';
            box.innerHTML = '<div style="display:flex;justify-content:space-between;font-size:11px;color:var(--nv-muted);margin-bottom:3px"><b>' + esc(n.author) + '</b><span>' + esc(n.time) + '</span></div><div>' + esc(n.body) + '</div>';
            list.appendChild(box);
        });
    }

    function renderAudit() {
        const body = document.getElementById('nv-dos-audit-body');
        if (!body) return;
        body.innerHTML = '';
        audit.forEach((a) => {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td class="nv-mono" style="font-size:11.5px">' + esc(a.action) + '</td><td>' + esc(a.actor) + '</td><td style="font-size:12px">' + esc(a.reason) + '</td><td class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(a.time) + '</td>';
            body.appendChild(tr);
        });
    }

    document.getElementById('nv-dos-note-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const ta = document.getElementById('nv-dos-note-in');
        const txt = (ta?.value || '').trim();
        if (!txt) return;
        const res = await window.nvAdminApi.dispatch('users.add_note', { entity_id: dos.id, entity_type: dos.type, note: txt });
        if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save note.'); return; }
        notes.unshift({ author: cfg.actor, time: new Date().toISOString().replace('T', ' ').slice(0, 16) + ' UTC', body: txt });
        if (ta) ta.value = '';
        renderNotes(); pushAudit('NOTE_ADDED', txt); window.nvAdminUi.toast('Internal note added.');
    });

    renderDocs();
    renderNotes();
    renderAudit();
})();
</script>
