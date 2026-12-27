<?php

declare(strict_types=1);
/**
 * Agent Support Tickets & Help Guides (app/agent/pages/support.php)
 * - Tab 1: Support tickets (+ New ticket modal #nv-asup-new-modal + View thread modal #nv-asup-view-modal)
 * - Tab 2: Agent help guides (clean 1-card-per-row accordion widgets)
 */
$defaultTab = ($requestedSlug === 'help') ? 'help' : 'tickets';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['tickets', 'help'], true) ? $rawTab : $defaultTab;

$guides = [
    ['q' => 'How do I top up my selling float and switch currencies?', 'a' => 'Open Float wallet -> Top up float, choose the currency wallet (USD, NGN, EUR, GBP, GHS, or KES), select your payment rail, and complete payment. Bank transfer carries 0% fee and posts instantly after confirmation.'],
    ['q' => 'How does the counter double-check phone number feature work?', 'a' => 'On Quick sell (POS), keep Confirm number twice enabled so tellers re-type the recipient number before float is debited. You can toggle this default inside Profile & settings -> Selling & receipt settings.'],
    ['q' => 'How do I retry failed rows in a bulk recharge batch?', 'a' => 'Open Bulk & scheduled -> Batch history, click View items on any Partial batch, inspect each failure reason, download the failed CSV if needed, or click Retry all failed to re-submit instantly.'],
    ['q' => 'How do I allocate float to a branch or sub-agent?', 'a' => 'Open Float wallet -> Allocations and click + Allocate float, or go to Sub-agents and click Allocate beside any active sub-agent. Requests above your branch threshold appear under Branches & staff -> Float approvals.'],
    ['q' => 'When are earned commissions eligible for payout?', 'a' => 'Commissions credit automatically after each completed sale and move from Pending to Available once the transaction settles. Payouts above $1,000 USD equiv. require dual approval.'],
];
?>

<style>
.nv-asup-acc { display: flex; flex-direction: column; gap: 10px; }
.nv-asup-acc__item { border-radius: 14px; background: var(--nv-card); border: 1px solid var(--nv-line); overflow: hidden; }
.nv-asup-acc__btn {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 16px 18px; border: 0; background: transparent; color: var(--nv-ink);
    font-size: 14.5px; font-weight: 700; text-align: left; cursor: pointer;
}
.nv-asup-acc__body { padding: 0 18px 16px; font-size: 13.5px; color: var(--nv-muted); line-height: 1.55; }
.nv-asup-msg { padding: 10px 12px; border-radius: 10px; background: var(--nv-card-2); border: 1px solid var(--nv-line); font-size: 13px; }
.nv-asup-msg.is-support { background: rgba(43,91,255,0.06); border-color: rgba(43,91,255,0.18); }
</style>

<div class="nv-ov" id="nv-asup-page">
    <nav class="nv-tabs" role="tablist" aria-label="Agent support views">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'tickets' ? ' is-active' : '' ?>" data-asup-tab="tickets" role="tab">Support tickets <span class="nv-tabs__badge" id="nv-asup-cnt"><?= count($nvAgentTickets) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'help' ? ' is-active' : '' ?>" data-asup-tab="help" role="tab">Agent help guides</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Support Tickets -->
    <div data-asup-panel="tickets"<?= $activeTab === 'tickets' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
                <div>
                    <span class="nv-pill is-good" style="margin-bottom:6px">Priority Agent Desk</span>
                    <h2 class="nv-card__title" style="margin:0">Dedicated agent support</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Average response time under 15 minutes for float and counter POS issues.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asup-newopen" style="height:40px;padding:0 18px">+ New ticket</button>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Your tickets</h2></div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead><tr><th>Subject</th><th>Category</th><th>Branch</th><th>Updated</th><th>Status</th><th class="is-num">Action</th></tr></thead>
                        <tbody id="nv-asup-tbody">
                            <?php foreach ($nvAgentTickets as $tk):
                                $p = htmlspecialchars(json_encode($tk), ENT_QUOTES, 'UTF-8');
                                $cls = $tk['status'] === 'Resolved' ? 'is-good' : ($tk['status'] === 'Open' ? 'is-warn' : 'is-info');
                            ?>
                                <tr>
                                    <td data-label="Subject"><strong><?= htmlspecialchars($tk['subject'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($tk['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                    <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($tk['category'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Branch"><?= htmlspecialchars($tk['branch'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td data-label="Updated"><span class="nv-muted"><?= htmlspecialchars($tk['updated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Status"><span class="nv-pill <?= $cls ?>"><?= htmlspecialchars($tk['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-asup-view="<?= $p ?>" style="height:32px;padding:0 12px;font-size:12px">View thread</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Accordion Help Guides -->
    <div data-asup-panel="help"<?= $activeTab === 'help' ? '' : ' hidden' ?>>
        <div class="nv-asup-acc">
            <?php foreach ($guides as $i => $g): ?>
                <div class="nv-asup-acc__item">
                    <button type="button" class="nv-asup-acc__btn" data-acc-btn aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                        <span><?= htmlspecialchars($g['q'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span aria-hidden="true" data-acc-ico><?= $i === 0 ? '−' : '+' ?></span>
                    </button>
                    <div class="nv-asup-acc__body" data-acc-body<?= $i === 0 ? '' : ' hidden' ?>><?= htmlspecialchars($g['a'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- View Thread Modal -->
<div class="nv-modal" id="nv-asup-view-modal" hidden>
    <div class="nv-modal__backdrop" data-asup-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asup-close>&times;</button>
        <span class="nv-modal__cat" id="nv-asup-vid">TKT-904</span>
        <h3 class="nv-modal__title" id="nv-asup-vsubj" style="margin:4px 0 12px">Ticket</h3>
        <div id="nv-asup-msgs" style="display:flex;flex-direction:column;gap:8px;max-height:240px;overflow-y:auto;margin-bottom:12px"></div>
        <form id="nv-asup-replyform" style="display:flex;gap:8px">
            <input type="text" id="nv-asup-reply" class="nv-input" placeholder="Write a reply..." required>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 16px;flex:0 0 auto">Send</button>
        </form>
    </div>
</div>

<!-- New Ticket Modal -->
<div class="nv-modal" id="nv-asup-new-modal" hidden>
    <div class="nv-modal__backdrop" data-asup-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asup-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Open support ticket</h3>
        <form id="nv-asup-newform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Subject</label><input type="text" id="nv-asup-nsubj" class="nv-input" required placeholder="Brief summary of the issue"></div>
            <div><label class="nv-field__label">Category</label><select id="nv-asup-ncat" class="nv-input"><option>Float &amp; Money</option><option>Bulk &amp; Fulfilment</option><option>Commissions</option><option>Limits &amp; KYB</option></select></div>
            <div><label class="nv-field__label">Message</label><textarea id="nv-asup-nmsg" class="nv-input" rows="3" style="height:auto;padding:10px" required placeholder="Include sale reference, branch, and details..."></textarea></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Submit ticket</button>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-asup-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-asup-panel]'));
    const line = document.querySelector('#nv-asup-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-asup-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.asupTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.asupPanel !== k; });
    }));

    // Accordion
    document.querySelectorAll('[data-acc-btn]').forEach((btn) => btn.addEventListener('click', () => {
        const body = btn.parentElement.querySelector('[data-acc-body]');
        const ico = btn.querySelector('[data-acc-ico]');
        const open = body.hidden;
        body.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (ico) ico.textContent = open ? '−' : '+';
    }));

    // Modals
    const vM = document.getElementById('nv-asup-view-modal'), nM = document.getElementById('nv-asup-new-modal');
    const msgsEl = document.getElementById('nv-asup-msgs');
    document.querySelectorAll('[data-asup-close]').forEach((el) => el.addEventListener('click', () => { vM.hidden = true; nM.hidden = true; }));
    document.getElementById('nv-asup-newopen').addEventListener('click', () => { nM.hidden = false; });

    document.querySelectorAll('[data-asup-view]').forEach((btn) => btn.addEventListener('click', () => {
        const d = JSON.parse(btn.dataset.asupView);
        document.getElementById('nv-asup-vid').textContent = `${d.id} · ${d.category} · ${d.branch}`;
        document.getElementById('nv-asup-vsubj').textContent = d.subject;
        msgsEl.innerHTML = (d.messages || []).map((m) => `<div class="nv-asup-msg${m.from === 'Agent Support' ? ' is-support' : ''}"><strong>${m.from}</strong> <span class="nv-muted" style="font-size:11px">${m.time}</span><div style="margin-top:3px">${m.body}</div></div>`).join('');
        vM.hidden = false;
    }));
    document.getElementById('nv-asup-replyform').addEventListener('submit', (e) => {
        e.preventDefault();
        const txt = document.getElementById('nv-asup-reply').value.trim(); if (!txt) return;
        const d = document.createElement('div'); d.className = 'nv-asup-msg';
        d.innerHTML = `<strong>Kofi Mensah</strong> <span class="nv-muted" style="font-size:11px">Just now</span><div style="margin-top:3px">${txt}</div>`;
        msgsEl.appendChild(d); document.getElementById('nv-asup-reply').value = '';
        if (window.nvToast) window.nvToast('Reply sent to Agent Support.');
    });

    document.getElementById('nv-asup-newform').addEventListener('submit', (e) => {
        e.preventDefault();
        const subj = document.getElementById('nv-asup-nsubj').value.trim();
        const cat = document.getElementById('nv-asup-ncat').value;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Subject"><strong>${subj}</strong><div class="nv-muted" style="font-size:11.5px">TKT-NEW</div></td><td data-label="Category"><span class="nv-muted">${cat}</span></td><td data-label="Branch">Ikeja Main</td><td data-label="Updated"><span class="nv-muted">Just now</span></td><td data-label="Status"><span class="nv-pill is-warn">Open</span></td><td data-label="Action" class="is-num"><span class="nv-muted">Queued</span></td>`;
        document.getElementById('nv-asup-tbody').prepend(tr);
        document.getElementById('nv-asup-cnt').textContent = String(document.querySelectorAll('#nv-asup-tbody tr').length);
        nM.hidden = true; if (window.nvToast) window.nvToast('Support ticket submitted.');
    });
})();
</script>
