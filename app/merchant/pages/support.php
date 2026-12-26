<?php

declare(strict_types=1);
/**
 * Merchant Support & Account Manager (app/merchant/pages/support.php)
 * 3 Tostra .nv-tabs: Support tickets | New ticket | Account manager
 */

$tabParam = $_GET['tab'] ?? 'tickets';
if ($requestedSlug === 'account-manager' && !isset($_GET['tab'])) {
    $tabParam = 'manager';
}
$activeTab = in_array($tabParam, ['tickets', 'new', 'manager'], true) ? $tabParam : 'tickets';
$am = $nvMerchantAccountManager;
?>
<div class="nv-ov" id="nv-msup-page">

    <nav class="nv-tabs" role="tablist" aria-label="Support sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'tickets' ? ' is-active' : '' ?>" data-msup-tab="tickets" role="tab" aria-selected="<?= $activeTab === 'tickets' ? 'true' : 'false' ?>">Support tickets <span class="nv-tabs__badge"><?= count($nvMerchantTickets) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'new' ? ' is-active' : '' ?>" data-msup-tab="new" role="tab" aria-selected="<?= $activeTab === 'new' ? 'true' : 'false' ?>">New ticket</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'manager' ? ' is-active' : '' ?>" data-msup-tab="manager" role="tab" aria-selected="<?= $activeTab === 'manager' ? 'true' : 'false' ?>">Account manager</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Support tickets -->
    <section class="nv-card nv-card--flush" data-msup-panel="tickets"<?= $activeTab === 'tickets' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Merchant support tickets</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Priority B2B queue with under 2-hour first response SLA.</p></div>
            <button type="button" id="nv-msup-gonew" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ New ticket</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead><tr><th>Ticket &amp; Subject</th><th>Topic</th><th>Priority</th><th>Updated</th><th>Status</th><th class="is-num">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantTickets as $tk):
                        $stCls = match ($tk['status']) { 'Resolved' => 'is-good', 'In progress' => 'is-info', default => 'is-warn' };
                        $prCls = match ($tk['priority']) { 'High' => 'is-bad', 'Medium' => 'is-warn', default => 'is-info' };
                    ?>
                        <tr>
                            <td data-label="Ticket"><strong><?= htmlspecialchars($tk['subject'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($tk['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                            <td data-label="Topic"><span class="nv-muted"><?= htmlspecialchars($tk['topic'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Priority"><span class="nv-pill <?= $prCls ?>"><?= htmlspecialchars($tk['priority'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Updated"><span class="nv-muted"><?= htmlspecialchars($tk['updated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill <?= $stCls ?>"><?= htmlspecialchars($tk['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost nv-msup-view" data-id="<?= htmlspecialchars($tk['id'], ENT_QUOTES, 'UTF-8') ?>" data-subject="<?= htmlspecialchars($tk['subject'], ENT_QUOTES, 'UTF-8') ?>" data-status="<?= htmlspecialchars($tk['status'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">View</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: New ticket -->
    <section class="nv-card" data-msup-panel="new"<?= $activeTab === 'new' ? '' : ' hidden' ?>>
        <h2 class="nv-card__title" style="margin:0 0 4px">Submit a priority support ticket</h2>
        <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Include order or batch references for faster resolution.</p>
        <form id="nv-msup-nform" style="display:flex;flex-direction:column;gap:14px;max-width:620px">
            <div class="nv-fgrid-2">
                <div><label class="nv-field__label">Topic</label><select class="nv-input"><option>API &amp; Fulfilment</option><option>Finance &amp; Payouts</option><option>Business Wallet &amp; FX</option><option>KYB &amp; Compliance</option></select></div>
                <div><label class="nv-field__label">Priority</label><select class="nv-input"><option>Medium</option><option>High</option><option>Low</option></select></div>
            </div>
            <div><label class="nv-field__label">Subject</label><input type="text" class="nv-input" placeholder="Short summary of your request" required></div>
            <div><label class="nv-field__label">Order / Batch / Reference (optional)</label><input type="text" class="nv-input" placeholder="e.g. MOR-9104 or PAY-7745"></div>
            <div><label class="nv-field__label">Message</label><textarea class="nv-textarea" rows="4" placeholder="Describe what happened and how we can help..." required></textarea></div>
            <div><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Submit ticket</button></div>
        </form>
    </section>

    <!-- Tab 3: Account manager -->
    <div data-msup-panel="manager"<?= $activeTab === 'manager' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">DEDICATED MANAGER</span>
                    <span class="nv-pill is-good">Online</span>
                </div>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px">
                    <span class="nv-rcg-navy__avatar">CO</span>
                    <div>
                        <strong style="display:block;font-size:18px;color:var(--nv-ink);letter-spacing:-0.02em"><?= htmlspecialchars($am['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small class="nv-muted" style="font-size:13px"><?= htmlspecialchars($am['title'], ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>SLA tier</span><b><?= htmlspecialchars($am['sla'], ENT_QUOTES, 'UTF-8') ?></b></div>
                    <div><span>Direct email</span><b><?= htmlspecialchars($am['email'], ENT_QUOTES, 'UTF-8') ?></b></div>
                    <div><span>Direct phone</span><b><?= htmlspecialchars($am['phone'], ENT_QUOTES, 'UTF-8') ?></b></div>
                    <div><span>Working hours</span><b><?= htmlspecialchars($am['hours'], ENT_QUOTES, 'UTF-8') ?></b></div>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a href="mailto:<?= htmlspecialchars($am['email'], ENT_QUOTES, 'UTF-8') ?>" class="nv-pbtn nv-pbtn--add" style="flex:1;justify-content:center;text-decoration:none">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        Email manager
                    </a>
                    <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $am['phone']), ENT_QUOTES, 'UTF-8') ?>" class="nv-btn-ghost" style="height:44px;padding:0 16px;border-radius:14px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Call
                    </a>
                </div>
            </section>

            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Message <?= htmlspecialchars($am['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="nv-muted" style="margin:0 0 14px;font-size:13px">Direct channel for limit increases, custom pricing, or onboarding.</p>
                <form id="nv-msup-mform" style="display:flex;flex-direction:column;gap:12px">
                    <div><label class="nv-field__label">Topic</label><input type="text" class="nv-input" value="Limit upgrade / custom wholesale pricing" required></div>
                    <div><label class="nv-field__label">Message</label><textarea class="nv-textarea" rows="4" placeholder="Write your message..." required></textarea></div>
                    <div><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Send message</button></div>
                </form>
            </section>
        </div>
    </div>
</div>

<div class="nv-modal" id="nv-msup-modal" hidden>
    <div class="nv-modal__backdrop" data-msup-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-msup-close>&times;</button>
        <span class="nv-modal__cat" id="nv-msup-mid">TCK</span>
        <h3 class="nv-modal__title" id="nv-msup-mtitle">Ticket</h3>
        <p class="nv-muted" style="margin:14px 0 0;font-size:13.5px;line-height:1.55">Our Merchant Operations team is actively reviewing this conversation. You will receive email updates on every reply.</p>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-msup-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-msup-panel]'));
    const line = document.querySelector('#nv-msup-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-msup-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    function switchTab(tg) {
        tabs.forEach((x) => { const on = x.dataset.msupTab === tg; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.msupPanel !== tg; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.msupTab)));
    document.getElementById('nv-msup-gonew').addEventListener('click', () => switchTab('new'));
    document.getElementById('nv-msup-nform').addEventListener('submit', (e) => { e.preventDefault(); e.target.reset(); window.nvToast?.('Priority support ticket submitted.'); switchTab('tickets'); });
    document.getElementById('nv-msup-mform').addEventListener('submit', (e) => { e.preventDefault(); e.target.reset(); window.nvToast?.('Message sent to your Account Manager.'); });
    const modal = document.getElementById('nv-msup-modal');
    document.querySelectorAll('.nv-msup-view').forEach((b) => b.addEventListener('click', () => {
        document.getElementById('nv-msup-mid').textContent = `${b.dataset.id} · ${b.dataset.status}`;
        document.getElementById('nv-msup-mtitle').textContent = b.dataset.subject;
        modal.hidden = false;
    }));
    document.querySelectorAll('[data-msup-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
})();
</script>
