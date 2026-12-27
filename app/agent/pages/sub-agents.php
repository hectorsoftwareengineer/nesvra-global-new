<?php

declare(strict_types=1);
/**
 * Agent Sub-agents Network (app/agent/pages/sub-agents.php)
 * - Tab 1: Active network (+ Invite modal #nv-asub-inv-modal, per-row Allocate modal #nv-asub-alc-modal)
 * - Tab 2: Applications (live Approve / Decline promoting sub-agents into Active network)
 */
$defaultTab = ($requestedSlug === 'sub-agents/applications') ? 'applications' : 'network';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['network', 'applications'], true) ? $rawTab : $defaultTab;

$activeSubs = array_values(array_filter($nvAgentSubAgents, static fn($s) => $s['status'] === 'Active'));
$pendingSubs = array_values(array_filter($nvAgentSubAgents, static fn($s) => $s['status'] === 'Pending'));
?>

<div class="nv-ov" id="nv-asub-page">
    <nav class="nv-tabs" role="tablist" aria-label="Sub-agent views">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'network' ? ' is-active' : '' ?>" data-asub-tab="network" role="tab" aria-selected="<?= $activeTab === 'network' ? 'true' : 'false' ?>">Active network <span class="nv-tabs__badge" id="nv-asub-acnt"><?= count($activeSubs) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'applications' ? ' is-active' : '' ?>" data-asub-tab="applications" role="tab" aria-selected="<?= $activeTab === 'applications' ? 'true' : 'false' ?>">Applications <span class="nv-tabs__badge" id="nv-asub-pcnt"><?= count($pendingSubs) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div data-asub-panel="network"<?= $activeTab === 'network' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:290px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-asub-q" placeholder="Search sub-agent or city...">
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <select id="nv-asub-tier" class="nv-mkt-sort" style="height:38px">
                        <option value="all">All tiers</option><option value="Gold">Gold</option><option value="Silver">Silver</option><option value="Bronze">Bronze</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asub-invopen" style="height:38px;padding:0 16px">+ Invite sub-agent</button>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Sub-agent</th><th>Location</th><th>Tier</th><th class="is-num">Sales (30d)</th><th class="is-num">Float</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-asub-abody">
                        <?php foreach ($activeSubs as $sa): ?>
                            <tr data-asub-row data-tier="<?= htmlspecialchars($sa['tier'], ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($sa['name'] . ' ' . $sa['location'] . ' ' . $sa['id']), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Sub-agent"><strong><?= htmlspecialchars($sa['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($sa['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Location"><span class="nv-muted"><?= htmlspecialchars($sa['location'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Tier"><span class="nv-pill <?= $sa['tier'] === 'Gold' ? 'is-warn' : 'is-info' ?>"><?= htmlspecialchars($sa['tier'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Sales (30d)" class="is-num"><strong><?= nv_fmt_local((float) $sa['sales_30d']) ?></strong></td>
                                <td data-label="Float" class="is-num"><?= nv_fmt_local((float) $sa['float_usd']) ?></td>
                                <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-asub-alc="<?= htmlspecialchars($sa['name'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Allocate</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-asub-panel="applications"<?= $activeTab === 'applications' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Pending sub-agent applications</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Approve applicants to add them to your active selling network.</p></div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Applicant</th><th>Location</th><th>Applied</th><th>Status</th><th class="is-num">Decision</th></tr></thead>
                    <tbody id="nv-asub-pbody">
                        <?php foreach ($pendingSubs as $pa): ?>
                            <tr data-asub-prow data-name="<?= htmlspecialchars($pa['name'], ENT_QUOTES, 'UTF-8') ?>" data-loc="<?= htmlspecialchars($pa['location'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars($pa['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Applicant"><strong><?= htmlspecialchars($pa['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($pa['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Location"><?= htmlspecialchars($pa['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Applied"><span class="nv-muted"><?= htmlspecialchars($pa['applied'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Status"><span class="nv-pill is-warn">Pending</span></td>
                                <td data-label="Decision" class="is-num">
                                    <button type="button" class="nv-pbtn nv-pbtn--add" data-asub-dec="approve" style="height:32px;padding:0 12px;font-size:12px">Approve</button>
                                    <button type="button" class="nv-btn-ghost" data-asub-dec="decline" style="height:32px;padding:0 12px;font-size:12px;margin-left:6px">Decline</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Invite Sub-agent Modal (#nv-asub-inv-modal) -->
<div class="nv-modal" id="nv-asub-inv-modal" hidden>
    <div class="nv-modal__backdrop" data-asub-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asub-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Invite sub-agent</h3>
        <form id="nv-asub-invform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Full name / Outlet</label><input type="text" id="nv-asub-iname" class="nv-input" required placeholder="e.g. Bode Telecoms"></div>
            <div><label class="nv-field__label">Email or phone</label><input type="text" class="nv-input" required placeholder="bode@example.com"></div>
            <div><label class="nv-field__label">Starting tier</label><select class="nv-input"><option>Bronze</option><option>Silver</option><option>Gold</option></select></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Send invitation</button>
        </form>
    </div>
</div>

<!-- Allocate Float Modal (#nv-asub-alc-modal) -->
<div class="nv-modal" id="nv-asub-alc-modal" hidden>
    <div class="nv-modal__backdrop" data-asub-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:420px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asub-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 6px">Allocate float</h3>
        <p class="nv-muted" id="nv-asub-alcto" style="margin:0 0 14px;font-size:13px"></p>
        <form id="nv-asub-alcform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Amount (USD base)</label><input type="number" id="nv-asub-alcamt" class="nv-input" min="10" value="250" required></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Confirm allocation</button>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-asub-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-asub-panel]'));
    const line = document.querySelector('#nv-asub-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-asub-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.asubTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.asubPanel !== k; });
    }));

    const qIn = document.getElementById('nv-asub-q'), tSel = document.getElementById('nv-asub-tier');
    function filter() {
        const q = (qIn.value || '').trim().toLowerCase(), t = tSel.value;
        document.querySelectorAll('[data-asub-row]').forEach((r) => { r.style.display = ((t === 'all' || r.dataset.tier === t) && (!q || r.dataset.q.includes(q))) ? '' : 'none'; });
    }
    qIn.addEventListener('input', filter); tSel.addEventListener('change', filter);

    const invM = document.getElementById('nv-asub-inv-modal'), alcM = document.getElementById('nv-asub-alc-modal');
    document.querySelectorAll('[data-asub-close]').forEach((el) => el.addEventListener('click', () => { invM.hidden = true; alcM.hidden = true; }));
    document.getElementById('nv-asub-invopen').addEventListener('click', () => { invM.hidden = false; });
    document.getElementById('nv-asub-invform').addEventListener('submit', (e) => {
        e.preventDefault(); invM.hidden = true;
        if (window.nvToast) window.nvToast(`Invitation sent to ${document.getElementById('nv-asub-iname').value.trim()}.`);
    });

    document.querySelectorAll('[data-asub-alc]').forEach((b) => b.addEventListener('click', () => {
        document.getElementById('nv-asub-alcto').textContent = `Recipient: ${b.dataset.asubAlc}`;
        alcM.hidden = false;
    }));
    document.getElementById('nv-asub-alcform').addEventListener('submit', (e) => {
        e.preventDefault(); alcM.hidden = true;
        if (window.nvToast) window.nvToast(`Allocated $${document.getElementById('nv-asub-alcamt').value} float.`);
    });

    document.querySelectorAll('[data-asub-dec]').forEach((btn) => btn.addEventListener('click', () => {
        const tr = btn.closest('[data-asub-prow]');
        const dec = btn.dataset.asubDec;
        const name = tr.dataset.name;
        if (dec === 'approve') {
            const newTr = document.createElement('tr');
            newTr.dataset.asubRow = ''; newTr.dataset.tier = 'Bronze'; newTr.dataset.q = `${name} ${tr.dataset.loc}`.toLowerCase();
            newTr.innerHTML = `<td data-label="Sub-agent"><strong>${name}</strong><div class="nv-muted" style="font-size:11.5px">${tr.dataset.id}</div></td><td data-label="Location"><span class="nv-muted">${tr.dataset.loc}</span></td><td data-label="Tier"><span class="nv-pill is-info">Bronze</span></td><td data-label="Sales (30d)" class="is-num"><strong>$0.00</strong></td><td data-label="Float" class="is-num">$0.00</td><td data-label="Action" class="is-num"><span class="nv-pill is-good">Active</span></td>`;
            document.getElementById('nv-asub-abody').prepend(newTr);
        }
        tr.remove();
        document.getElementById('nv-asub-acnt').textContent = String(document.querySelectorAll('[data-asub-row]').length);
        document.getElementById('nv-asub-pcnt').textContent = String(document.querySelectorAll('[data-asub-prow]').length);
        if (window.nvToast) window.nvToast(`${name} ${dec === 'approve' ? 'approved and added to Active network' : 'declined'}.`);
    }));
})();
</script>
