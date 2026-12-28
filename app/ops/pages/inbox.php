<?php

declare(strict_types=1);
/**
 * Ops Support Cases Queue & Dedicated Conversation ID Page (app/ops/pages/inbox.php)
 * View A (?page=inbox): Full-width Cases Queue with filters and search.
 * View B (?page=inbox&case=SUP-xxx): WhatsApp-style chat window + live Linked Order & Wallet Resolution sidebar.
 */

$inE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$inProfile  = nv_ops_get_profile();
$inPerms    = is_array($inProfile['permissions'] ?? null) ? $inProfile['permissions'] : [];
$inCanRetry = !empty($inPerms['can_retry']);
$inActor    = (string) ($inProfile['name'] ?? 'Omar Haddad');
$inTickets  = nv_ops_get_tickets();
$inTxns     = nv_ops_get_transactions();

$inCaseId = strtoupper(trim((string) ($_GET['case'] ?? '')));
$inActiveTicket = null;
if ($inCaseId !== '') {
    foreach ($inTickets as $tk) {
        if (strcasecmp((string) ($tk['id'] ?? ''), $inCaseId) === 0) {
            $inActiveTicket = $tk;
            break;
        }
    }
}

$inLinkedOrder = null;
if ($inActiveTicket !== null && !empty($inActiveTicket['order_id'])) {
    $oid = (string) $inActiveTicket['order_id'];
    foreach ($inTxns as $tx) {
        if (strcasecmp((string) ($tx['id'] ?? ''), $oid) === 0) {
            $inLinkedOrder = $tx;
            break;
        }
    }
}

$inValidTabs = ['all', 'unassigned', 'assigned', 'handover', 'escalated'];
$inPreset = strtolower(trim((string) ($nvOpsPresetTab ?? 'all')));
if ($inPreset === 'escalations') {
    $inPreset = 'escalated';
}
$inInitialTab = in_array($inPreset, $inValidTabs, true) ? $inPreset : 'all';

$inPrioClass = static function (string $p): string {
    $s = strtolower(trim($p));
    if ($s === 'urgent') return 'is-bad';
    if ($s === 'high') return 'is-warn';
    return 'is-info';
};
$inStClass = static function (string $s): string {
    $l = strtolower(trim($s));
    if ($l === 'resolved' || $l === 'delivered') return 'is-good';
    if ($l === 'escalated' || $l === 'unknown' || $l === 'timeout' || $l === 'failed') return 'is-bad';
    return 'is-warn';
};

$inJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-sup { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-ops-sup-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-ops-sup-tabs { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.nv-ops-stab {
    display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-stab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-scnt {
    display: inline-flex; align-items: center; justify-content: center; min-width: 19px; height: 18px;
    padding: 0 6px; border-radius: 999px; background: var(--nv-card-2); color: var(--nv-ink-2);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
}
.nv-ops-stab.is-active .nv-ops-scnt { background: rgba(255, 255, 255, 0.22); color: inherit; }
.nv-ops-sup-search {
    height: 34px; min-width: 240px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px;
}
html[data-theme="dark"] .nv-ops-sup-search { background: var(--nv-card-2); }
.nv-ops-sup .nv-table th:first-child, .nv-ops-sup .nv-table td:first-child { padding-left: 20px; }
.nv-ops-sup .nv-table th:last-child, .nv-ops-sup .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

/* View B: Dedicated Conversation ID Page (WhatsApp-style Chat + Live Order Sidebar) */
.nv-chat-top {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 12px 16px; border-radius: 16px; background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-chat-top__l { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-chat-top__r { display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; white-space: nowrap; }
.nv-chat-grid {
    display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(300px, 1fr); gap: 16px; align-items: start;
}

.nv-wa-card {
    display: flex; flex-direction: column; overflow: hidden; border-radius: 18px;
    border: 1px solid var(--nv-line); background: var(--nv-card);
    min-height: 600px; max-height: 76vh;
}
.nv-wa-head {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 13px 18px; border-bottom: 1px solid var(--nv-line); background: var(--nv-card);
}
.nv-wa-user { display: flex; align-items: center; gap: 11px; min-width: 0; }
.nv-wa-avatar {
    width: 38px; height: 38px; border-radius: 50%; display: grid; place-items: center; flex: none;
    background: linear-gradient(135deg, #2b5bff 0%, #5b8eff 100%); color: #fff; font-size: 15px; font-weight: 700;
}
.nv-wa-user b { display: block; font-size: 14px; color: var(--nv-ink); }
.nv-wa-user small { display: block; font-size: 11.5px; color: var(--nv-muted); }

/* Subtle WhatsApp-inspired message canvas */
.nv-wa-body {
    flex: 1; overflow-y: auto; padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;
    background-color: #f1f4f9;
    background-image: radial-gradient(rgba(15, 23, 42, 0.045) 1px, transparent 1px);
    background-size: 18px 18px;
}
html[data-theme="dark"] .nv-wa-body {
    background-color: #14151a;
    background-image: radial-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px);
}

.nv-wa-rihana {
    padding: 11px 14px; border-radius: 12px; margin-bottom: 4px;
    border: 1px solid rgba(123, 92, 250, 0.3); background: rgba(123, 92, 250, 0.09);
    font-size: 12.5px; line-height: 1.45; color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-wa-rihana { background: rgba(167, 139, 250, 0.14); }
.nv-wa-rihana b { color: #6d4aff; display: block; margin-bottom: 2px; font-size: 12px; }
html[data-theme="dark"] .nv-wa-rihana b { color: #c4b5fd; }

.nv-wa-msg {
    max-width: 78%; padding: 10px 13px 8px; border-radius: 14px; font-size: 13.5px; line-height: 1.45;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.07); position: relative; word-wrap: break-word;
}
.nv-wa-msg--customer {
    align-self: flex-start; border-top-left-radius: 4px;
    background: #ffffff; color: #111827; border: 1px solid rgba(15, 23, 42, 0.06);
}
html[data-theme="dark"] .nv-wa-msg--customer {
    background: #23252d; color: #f3f4f6; border-color: rgba(255, 255, 255, 0.08);
}
.nv-wa-msg--bot {
    align-self: flex-start; border-top-left-radius: 4px;
    background: #efeaff; color: #1e1b4b; border: 1px solid rgba(109, 74, 255, 0.18);
}
html[data-theme="dark"] .nv-wa-msg--bot {
    background: #2a2442; color: #ede9fe; border-color: rgba(167, 139, 250, 0.25);
}
.nv-wa-msg--agent {
    align-self: flex-end; border-top-right-radius: 4px;
    background: #2b5bff; color: #ffffff;
}
.nv-wa-msg--note {
    align-self: flex-end; border-top-right-radius: 4px;
    background: #fef3c7; color: #78350f; border: 1px dashed #f59e0b;
}
html[data-theme="dark"] .nv-wa-msg--note {
    background: #3f2e12; color: #fde68a; border-color: #d97706;
}
.nv-wa-sys {
    align-self: center; max-width: 90%; padding: 5px 12px; border-radius: 999px;
    background: rgba(15, 23, 42, 0.08); color: var(--nv-ink-2); font-size: 11.5px; font-weight: 600; text-align: center;
}
html[data-theme="dark"] .nv-wa-sys { background: rgba(255, 255, 255, 0.1); }
.nv-wa-sender { font-size: 11px; font-weight: 700; margin-bottom: 3px; opacity: 0.78; }
.nv-wa-meta { display: flex; align-items: center; justify-content: flex-end; gap: 5px; margin-top: 4px; font-size: 10.5px; opacity: 0.75; }

.nv-wa-macros {
    display: flex; align-items: center; gap: 6px; overflow-x: auto; padding: 9px 14px;
    border-top: 1px solid var(--nv-line); background: var(--nv-card); scrollbar-width: thin;
}
.nv-wa-macro {
    flex: none; height: 27px; padding: 0 10px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card-2); color: var(--nv-ink-2); font-size: 11.5px; font-weight: 600; cursor: pointer;
}
.nv-wa-macro:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }

.nv-wa-comp {
    padding: 12px 14px; border-top: 1px solid var(--nv-line); background: var(--nv-card);
    display: flex; flex-direction: column; gap: 8px;
}
.nv-wa-modes { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.nv-wa-modebtn {
    height: 26px; padding: 0 10px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-surface); color: var(--nv-muted); font-size: 11.5px; font-weight: 600; cursor: pointer;
}
.nv-wa-modebtn.is-active { background: var(--nv-brand-blue, #2b5bff); border-color: var(--nv-brand-blue, #2b5bff); color: #fff; }
.nv-wa-modebtn.is-note.is-active { background: #d97706; border-color: #d97706; color: #fff; }
.nv-wa-row { display: flex; align-items: flex-end; gap: 8px; }
.nv-wa-input {
    flex: 1; min-height: 42px; max-height: 110px; padding: 10px 13px; border-radius: 14px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13.5px; resize: vertical;
}
html[data-theme="dark"] .nv-wa-input { background: var(--nv-card-2); }
.nv-wa-attach {
    height: 42px; width: 42px; border-radius: 12px; display: grid; place-items: center; flex: none;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink-2); cursor: pointer;
}
html[data-theme="dark"] .nv-wa-attach { background: var(--nv-card-2); }
.nv-wa-attchip {
    display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 8px;
    background: var(--nv-card-2); font-size: 11.5px; font-weight: 600; color: var(--nv-ink-2);
}

/* Right Sidebar: Live Order & Wallet Resolution */
.nv-side-kv { display: flex; flex-direction: column; margin: 12px 0; }
.nv-side-row {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 9px 0; border-bottom: 1px solid var(--nv-line); font-size: 12.5px;
}
.nv-side-row:last-child { border-bottom: 0; }
.nv-side-row span { color: var(--nv-muted); }
.nv-side-row strong { color: var(--nv-ink); text-align: right; }
.nv-side-acts { display: flex; flex-direction: column; gap: 8px; margin-top: 12px; }
.nv-side-acts .nv-pbtn { width: 100%; justify-content: center; height: 36px; font-size: 12.5px; }
.nv-side-acts button[disabled] { opacity: 0.48; cursor: not-allowed; }

@media (max-width: 1020px) { .nv-chat-grid { grid-template-columns: minmax(0, 1fr); } .nv-wa-card { max-height: none; min-height: 500px; } }
</style>

<?php if ($inCaseId !== '' && $inActiveTicket !== null):
    $tId = (string) $inActiveTicket['id'];
    $tInitial = strtoupper(substr((string) ($inActiveTicket['customer'] ?? 'C'), 0, 1));
    $casePayload = [
        'actor'      => $inActor,
        'canRetry'   => $inCanRetry,
        'ticket'     => $inActiveTicket,
        'order'      => $inLinkedOrder ? array_merge($inLinkedOrder, [
            'amount_label' => nv_ops_fmt((float) ($inLinkedOrder['amount_usd'] ?? 0)),
        ]) : null,
    ];
?>
<!-- ============================================================
     VIEW B: DEDICATED CONVERSATION ID PAGE (?page=inbox&case=SUP-xxx)
     ============================================================ -->
<div class="nv-ops-sup" id="nv-ops-case-view">
    <div class="nv-chat-top">
        <div class="nv-chat-top__l">
            <a href="index.php?page=inbox" class="nv-pbtn nv-pbtn--ghost" style="height:32px;padding:0 12px;font-size:12px">&larr; All cases</a>
            <b class="nv-mono" style="font-size:14px;color:var(--nv-ink)"><?= $inE($tId) ?></b>
            <span class="nv-pill <?= $inE($inPrioClass((string) $inActiveTicket['priority'])) ?>"><?= $inE($inActiveTicket['priority']) ?></span>
            <span class="nv-pill <?= $inE($inStClass((string) $inActiveTicket['status'])) ?>" id="nv-case-status-pill"><?= $inE($inActiveTicket['status']) ?></span>
            <span style="font-size:12px;color:var(--nv-muted);font-weight:600">SLA: <?= $inE($inActiveTicket['sla_due']) ?></span>
        </div>
        <div class="nv-chat-top__r">
            <?php if (($inActiveTicket['assignee'] ?? '') === 'Unassigned'): ?>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-case-claim" style="height:32px;padding:0 13px;font-size:12px">Claim case</button>
            <?php endif; ?>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-case-esc" style="height:32px;padding:0 12px;font-size:12px">Escalate</button>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-case-resolve" style="height:32px;padding:0 12px;font-size:12px">Resolve</button>
        </div>
    </div>

    <div class="nv-chat-grid">
        <!-- Left: WhatsApp-style Chat Window -->
        <section class="nv-wa-card" aria-label="Customer conversation chat">
            <header class="nv-wa-head">
                <div class="nv-wa-user">
                    <span class="nv-wa-avatar" aria-hidden="true"><?= $inE($tInitial) ?></span>
                    <div style="min-width:0">
                        <b><?= $inE($inActiveTicket['customer']) ?></b>
                        <small><?= $inE($inActiveTicket['subject']) ?></small>
                    </div>
                </div>
                <span class="nv-pill is-info"><?= $inE($inActiveTicket['channel']) ?></span>
            </header>

            <div class="nv-wa-body" id="nv-wa-body"></div>

            <div class="nv-wa-macros" aria-label="Quick reply macros">
                <button type="button" class="nv-wa-macro" data-wa-macro="Thanks for reaching out. I am checking your order status directly with our provider right now.">Checking provider</button>
                <button type="button" class="nv-wa-macro" data-wa-macro="Good news! I just resent your eSIM QR code and activation link to your email and dashboard.">Resent eSIM QR</button>
                <button type="button" class="nv-wa-macro" data-wa-macro="Our provider confirmed the bundle failed to deliver, so I have queued a full refund back to your wallet. No duplicate charge occurred.">Wallet refund queued</button>
                <button type="button" class="nv-wa-macro" data-wa-macro="Could you share a screenshot of the debit alert or payment receipt so our finance desk can confirm it immediately?">Request debit proof</button>
            </div>

            <form class="nv-wa-comp" id="nv-wa-form" novalidate>
                <div class="nv-wa-modes">
                    <div style="display:flex;gap:6px">
                        <button type="button" class="nv-wa-modebtn is-active" data-wa-mode="reply">Public reply</button>
                        <button type="button" class="nv-wa-modebtn is-note" data-wa-mode="note">Internal note</button>
                    </div>
                    <span id="nv-wa-att-wrap" hidden></span>
                </div>
                <div class="nv-wa-row">
                    <label class="nv-wa-attach" title="Attach screenshot or receipt">
                        <input type="file" id="nv-wa-file" accept="image/*,.pdf" style="display:none">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                        </svg>
                    </label>
                    <textarea id="nv-wa-input" class="nv-wa-input" rows="1" placeholder="Type a message (Enter to send, Shift+Enter for new line)..."></textarea>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-wa-send" style="height:42px;padding:0 18px;flex:none">Send</button>
                </div>
            </form>
        </section>

        <!-- Right: Live Linked Order & Resolution Sidebar -->
        <aside class="nv-card" id="nv-case-sidebar" aria-label="Linked order and resolution controls"></aside>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($casePayload, $inJsonFlags) ?>;
    const ticket = data.ticket;
    const order = data.order;
    const msgs = Array.isArray(ticket.messages) ? ticket.messages.slice() : [];
    let mode = 'reply';
    let attachedName = '';

    const bodyEl = document.getElementById('nv-wa-body');
    const sidebarEl = document.getElementById('nv-case-sidebar');
    const formEl = document.getElementById('nv-wa-form');
    const inputEl = document.getElementById('nv-wa-input');
    const fileEl = document.getElementById('nv-wa-file');
    const attWrap = document.getElementById('nv-wa-att-wrap');
    const stPill = document.getElementById('nv-case-status-pill');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function esc(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    function nowTime() {
        const d = new Date();
        return String(d.getUTCHours()).padStart(2, '0') + ':' + String(d.getUTCMinutes()).padStart(2, '0') + ' UTC';
    }
    function inferRole(m) {
        if (m.role) return m.role;
        if (m.from === data.actor) return 'agent';
        if (String(m.from || '').toLowerCase().includes('rihana')) return 'bot';
        return 'customer';
    }
    function pushSystemEvent(text) {
        msgs.push({ from: 'System', role: 'system', time: nowTime(), body: text });
        renderChat();
    }

    function renderChat() {
        if (!bodyEl) return;
        let html = '';
        if (ticket.rihana_summary) {
            html += '<div class="nv-wa-rihana"><b>Rihana AI handover summary</b>' + esc(ticket.rihana_summary) + '</div>';
        }
        msgs.forEach((m) => {
            const role = inferRole(m);
            if (role === 'system') {
                html += '<div class="nv-wa-sys">' + esc(m.body) + ' &middot; ' + esc(m.time) + '</div>';
                return;
            }
            const cls = role === 'agent' ? 'nv-wa-msg--agent' : (role === 'note' ? 'nv-wa-msg--note' : (role === 'bot' ? 'nv-wa-msg--bot' : 'nv-wa-msg--customer'));
            const lbl = role === 'note' ? ('Internal note · ' + m.from) : m.from;
            const ticks = role === 'agent' ? ' <span>&#10003;&#10003;</span>' : '';
            html +=
                '<div class="nv-wa-msg ' + cls + '">' +
                    (role !== 'agent' ? '<div class="nv-wa-sender">' + esc(lbl) + '</div>' : '') +
                    '<div>' + esc(m.body) + '</div>' +
                    '<div class="nv-wa-meta"><span>' + esc(m.time) + '</span>' + ticks + '</div>' +
                '</div>';
        });
        bodyEl.innerHTML = html;
        bodyEl.scrollTop = bodyEl.scrollHeight;
    }

    function renderSidebar() {
        if (!sidebarEl) return;
        if (!order) {
            sidebarEl.innerHTML =
                '<h2 style="margin:0 0 6px;font-size:15.5px">Customer profile</h2>' +
                '<p style="margin:0 0 12px;font-size:12.5px;color:var(--nv-muted)">No order reference is linked to this inquiry.</p>' +
                '<div class="nv-side-kv">' +
                    '<div class="nv-side-row"><span>Customer</span><strong>' + esc(ticket.customer) + '</strong></div>' +
                    '<div class="nv-side-row"><span>Channel</span><strong>' + esc(ticket.channel) + '</strong></div>' +
                    '<div class="nv-side-row"><span>Assignee</span><strong>' + esc(ticket.assignee) + '</strong></div>' +
                    '<div class="nv-side-row"><span>SLA target</span><strong>' + esc(ticket.sla_due) + '</strong></div>' +
                '</div>';
            return;
        }
        const isEsimOrGift = /esim|gift/i.test(String(order.service || ''));
        const stLower = String(order.status || '').toLowerCase();
        const stCls = (stLower === 'delivered') ? 'is-good' : ((stLower === 'unknown' || stLower === 'timeout' || stLower === 'failed') ? 'is-bad' : 'is-warn');
        const locked = (order.status === 'Unknown' || order.status === 'Timeout') && !order.status_checked;

        sidebarEl.innerHTML =
            '<div style="display:flex;align-items:center;justify-content:space-between;gap:8px">' +
                '<h2 style="margin:0;font-size:15.5px">Linked order</h2>' +
                '<span class="nv-pill ' + stCls + '">' + esc(order.status) + '</span>' +
            '</div>' +
            '<div class="nv-side-kv">' +
                '<div class="nv-side-row"><span>Order ID</span><strong class="nv-mono">' + esc(order.id) + '</strong></div>' +
                '<div class="nv-side-row"><span>Product</span><strong>' + esc(order.product) + '</strong></div>' +
                '<div class="nv-side-row"><span>Recipient</span><strong class="nv-mono">' + esc(order.recipient) + '</strong></div>' +
                '<div class="nv-side-row"><span>Amount</span><strong class="nv-mono">' + esc(order.amount_label) + '</strong></div>' +
                '<div class="nv-side-row"><span>Wallet / Payment</span><strong>' + esc(order.ledger_state || 'Reserved') + '</strong></div>' +
                '<div class="nv-side-row"><span>Provider</span><strong>' + esc(order.provider) + '</strong></div>' +
                '<div class="nv-side-row"><span>Provider Ref</span><strong class="nv-mono">' + esc(order.provider_ref) + '</strong></div>' +
                '<div class="nv-side-row"><span>Stuck duration</span><strong>' + esc(order.stuck_age || '-') + '</strong></div>' +
            '</div>' +
            '<div class="nv-side-acts">' +
                '<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sb-check"' + (!data.canRetry ? ' disabled' : '') + '>Check provider status</button>' +
                (isEsimOrGift ? '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sb-resend">Resend eSIM QR / Receipt</button>' : '') +
                '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sb-retry"' + ((!data.canRetry || locked) ? ' disabled title="Run provider status check first"' : '') + '>Retry / Redeliver order</button>' +
                '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sb-refund"' + ((!data.canRetry || locked) ? ' disabled title="Run provider status check first"' : '') + '>Refund to customer wallet</button>' +
                '<a class="nv-pbtn nv-pbtn--ghost" href="index.php?page=investigate&amp;q=' + encodeURIComponent(order.id) + '">Open 360 Investigation</a>' +
            '</div>';

        document.getElementById('nv-sb-check')?.addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            btn.disabled = true; btn.textContent = 'Checking ' + order.provider + '...';
            const res = await window.nvOpsApi.dispatch('fulfilment.check_status', {
                order_id: order.id, provider: order.provider, provider_ref: order.provider_ref,
            });
            if (!res || !res.ok) { btn.disabled = false; btn.textContent = 'Check provider status'; toast((res && res.error) || 'Check failed.'); return; }
            order.status_checked = true;
            order.status = 'Failed';
            order.check_result = 'Confirmed failed by ' + order.provider;
            pushSystemEvent(data.actor + ' ran status check on ' + order.provider + ': Confirmed FAILED. Safe retry & wallet refund unlocked.');
            renderSidebar();
            toast('Status check completed. Safe actions unlocked.');
        });

        document.getElementById('nv-sb-resend')?.addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            btn.disabled = true;
            const res = await window.nvOpsApi.dispatch('tickets.resend_delivery', { ticket_id: ticket.id, order_id: order.id });
            btn.disabled = false;
            if (!res || !res.ok) { toast((res && res.error) || 'Resend failed.'); return; }
            pushSystemEvent(data.actor + ' resent eSIM QR / delivery email for ' + order.id + ' to ' + order.recipient + '.');
            toast('Delivery resent for ' + order.id + '.');
        });

        document.getElementById('nv-sb-retry')?.addEventListener('click', () => {
            window.nvOpsUi.openAuditReasonModal({
                title: 'Retry ' + order.id + ' from support case',
                desc: 'Re-dispatches ' + order.product + ' to ' + order.recipient + '.',
                confirmLabel: 'Retry order',
                onConfirm: async (reason) => {
                    const res = await window.nvOpsApi.dispatch('fulfilment.retry', { order_id: order.id, reason });
                    if (!res || !res.ok) { toast((res && res.error) || 'Retry failed.'); return false; }
                    order.status = 'Delivered'; order.ledger_state = 'Captured';
                    pushSystemEvent(data.actor + ' retried ' + order.id + ' (Delivered): ' + reason);
                    renderSidebar();
                    toast('Order ' + order.id + ' delivered.');
                    return true;
                },
            });
        });

        document.getElementById('nv-sb-refund')?.addEventListener('click', () => {
            window.nvOpsUi.openAuditReasonModal({
                title: 'Refund ' + order.amount_label + ' to wallet',
                desc: 'Queues wallet credit for ' + order.account + ' (' + order.id + ').',
                confirmLabel: 'Queue refund',
                onConfirm: async (reason) => {
                    const res = await window.nvOpsApi.dispatch('fulfilment.send_refund', { order_id: order.id, reason });
                    if (!res || !res.ok) { toast((res && res.error) || 'Refund failed.'); return false; }
                    order.status = 'Refund queued'; order.ledger_state = 'Refunded';
                    pushSystemEvent(data.actor + ' queued wallet refund of ' + order.amount_label + ' for ' + order.id + ': ' + reason);
                    renderSidebar();
                    toast('Wallet refund queued for ' + order.id + '.');
                    return true;
                },
            });
        });
    }

    document.querySelectorAll('[data-wa-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
            mode = btn.getAttribute('data-wa-mode') || 'reply';
            document.querySelectorAll('[data-wa-mode]').forEach((b) => b.classList.toggle('is-active', b === btn));
            if (inputEl) inputEl.placeholder = mode === 'note' ? 'Write a staff-only internal note...' : 'Type a message (Enter to send, Shift+Enter for new line)...';
        });
    });

    document.querySelectorAll('[data-wa-macro]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (inputEl) { inputEl.value = btn.getAttribute('data-wa-macro') || ''; inputEl.focus(); }
        });
    });

    if (fileEl && attWrap) {
        fileEl.addEventListener('change', () => {
            const f = fileEl.files && fileEl.files[0];
            attachedName = f ? f.name : '';
            if (attachedName) {
                attWrap.innerHTML = '<span class="nv-wa-attchip">Attached: ' + esc(attachedName) + '</span>';
                attWrap.hidden = false;
            } else {
                attWrap.hidden = true;
            }
        });
    }

    async function sendMessage() {
        const text = inputEl ? inputEl.value.trim() : '';
        if (!text && !attachedName) return;
        const body = attachedName ? (text ? (text + ' [Attachment: ' + attachedName + ']') : ('[Attachment: ' + attachedName + ']')) : text;
        const res = await window.nvOpsApi.dispatch('tickets.reply', { id: ticket.id, body, visibility: mode === 'note' ? 'internal' : 'public' });
        if (!res || !res.ok) { toast((res && res.error) || 'Failed to send message.'); return; }
        msgs.push({ from: data.actor, role: mode === 'note' ? 'note' : 'agent', time: nowTime(), body });
        if (inputEl) inputEl.value = '';
        attachedName = '';
        if (fileEl) fileEl.value = '';
        if (attWrap) attWrap.hidden = true;
        renderChat();
    }

    if (formEl) formEl.addEventListener('submit', (e) => { e.preventDefault(); sendMessage(); });
    if (inputEl) {
        inputEl.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
        });
    }

    document.getElementById('nv-case-claim')?.addEventListener('click', async (e) => {
        const btn = e.currentTarget;
        const res = await window.nvOpsApi.dispatch('tickets.claim', { id: ticket.id });
        if (!res || !res.ok) { toast((res && res.error) || 'Claim failed.'); return; }
        ticket.assignee = data.actor;
        btn.remove();
        pushSystemEvent(data.actor + ' claimed this conversation.');
        renderSidebar();
        toast('Case ' + ticket.id + ' assigned to you.');
    });

    document.getElementById('nv-case-esc')?.addEventListener('click', () => {
        window.nvOpsUi.openAuditReasonModal({
            title: 'Escalate case ' + ticket.id,
            desc: 'Hands this conversation to Tier-2 specialist operations.',
            confirmLabel: 'Escalate case',
            onConfirm: async (reason) => {
                const res = await window.nvOpsApi.dispatch('tickets.escalate', { id: ticket.id, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Escalation failed.'); return false; }
                ticket.status = 'Escalated';
                if (stPill) { stPill.className = 'nv-pill is-bad'; stPill.textContent = 'Escalated'; }
                pushSystemEvent(data.actor + ' escalated case to Tier-2: ' + reason);
                return true;
            },
        });
    });

    document.getElementById('nv-case-resolve')?.addEventListener('click', async () => {
        const res = await window.nvOpsApi.dispatch('tickets.resolve', { id: ticket.id });
        if (!res || !res.ok) { toast((res && res.error) || 'Resolve failed.'); return; }
        ticket.status = 'Resolved';
        if (stPill) { stPill.className = 'nv-pill is-good'; stPill.textContent = 'Resolved'; }
        pushSystemEvent(data.actor + ' marked this case Resolved.');
        toast('Case ' + ticket.id + ' resolved.');
    });

    renderChat();
    renderSidebar();
})();
</script>

<?php else: ?>
<!-- ============================================================
     VIEW A: ALL CASES QUEUE (?page=inbox)
     ============================================================ -->
<div class="nv-ops-sup">
    <?php if ($inCaseId !== '' && $inActiveTicket === null): ?>
        <div class="nv-card" style="padding:14px 18px;border-color:rgba(217,45,32,0.3);background:var(--nv-bad-soft);color:var(--nv-bad);font-size:13px;font-weight:600">
            Conversation ID <span class="nv-mono"><?= $inE($inCaseId) ?></span> was not found. Select a case below.
        </div>
    <?php endif; ?>

    <div class="nv-ops-sup-bar">
        <div class="nv-ops-sup-tabs" role="tablist" aria-label="Support case queues">
            <?php foreach ([
                'all'        => 'All cases',
                'unassigned' => 'Unassigned',
                'assigned'   => 'Assigned to me',
                'handover'   => 'Rihana handover',
                'escalated'  => 'Escalated',
            ] as $tk => $tl): ?>
                <button type="button" role="tab" class="nv-ops-stab<?= $inInitialTab === $tk ? ' is-active' : '' ?>" data-sq-tab="<?= $inE($tk) ?>">
                    <span><?= $inE($tl) ?></span>
                    <span class="nv-ops-scnt" data-sq-count="<?= $inE($tk) ?>">0</span>
                </button>
            <?php endforeach; ?>
        </div>
        <input type="search" id="nv-ops-sq-q" class="nv-ops-sup-search" placeholder="Search case ID, customer, order...">
    </div>

    <section class="nv-card nv-card--flush" aria-label="Support cases queue">
        <div class="nv-chead">
            <div>
                <h2>Support &amp; Rihana handover cases</h2>
                <small>Click <strong>Open case</strong> on any report to launch its dedicated conversation room</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Case / Customer</th>
                        <th>Subject &amp; Linked Order</th>
                        <th>Channel</th>
                        <th>Priority &amp; SLA</th>
                        <th>Assignee</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-sq-body">
                    <?php foreach ($inTickets as $tk):
                        $tId = (string) ($tk['id'] ?? '');
                        $tBlob = strtolower(implode(' ', [$tId, $tk['customer'] ?? '', $tk['subject'] ?? '', $tk['order_id'] ?? '', $tk['channel'] ?? '']));
                    ?>
                        <tr data-sq-row
                            data-assignee="<?= $inE($tk['assignee']) ?>"
                            data-channel="<?= $inE($tk['channel']) ?>"
                            data-status="<?= $inE($tk['status']) ?>"
                            data-search="<?= $inE($tBlob) ?>">
                            <td data-label="Case">
                                <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $inE($tId) ?></b>
                                <div style="font-size:12px;color:var(--nv-muted)"><?= $inE($tk['customer']) ?></div>
                            </td>
                            <td data-label="Subject">
                                <span style="font-weight:600;color:var(--nv-ink)"><?= $inE($tk['subject']) ?></span>
                                <?php if (!empty($tk['order_id'])): ?>
                                    <div class="nv-mono" style="font-size:11px;color:var(--nv-brand-blue,#2b5bff);margin-top:2px"><?= $inE($tk['order_id']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Channel"><span class="nv-pill is-info"><?= $inE($tk['channel']) ?></span></td>
                            <td data-label="Priority">
                                <span class="nv-pill <?= $inE($inPrioClass((string) $tk['priority'])) ?>"><?= $inE($tk['priority']) ?></span>
                                <div style="font-size:11px;color:var(--nv-muted);margin-top:3px"><?= $inE($tk['sla_due']) ?></div>
                            </td>
                            <td data-label="Assignee"><?= $inE($tk['assignee']) ?></td>
                            <td data-label="Status"><span class="nv-pill <?= $inE($inStClass((string) $tk['status'])) ?>"><?= $inE($tk['status']) ?></span></td>
                            <td class="is-right" data-label="Action">
                                <a href="index.php?page=inbox&amp;case=<?= urlencode($tId) ?>" class="nv-pbtn nv-pbtn--add" style="height:32px;padding:0 14px;font-size:12px;white-space:nowrap">Open case &rarr;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const actor = <?= json_encode($inActor, $inJsonFlags) ?>;
    const rows = Array.from(document.querySelectorAll('[data-sq-row]'));
    const qEl = document.getElementById('nv-ops-sq-q');
    let tab = <?= json_encode($inInitialTab, $inJsonFlags) ?>;

    function matches(tr, t) {
        if (t === 'all') return true;
        if (t === 'unassigned') return tr.getAttribute('data-assignee') === 'Unassigned';
        if (t === 'assigned') return tr.getAttribute('data-assignee') === actor;
        if (t === 'handover') return tr.getAttribute('data-channel') === 'Rihana handover';
        if (t === 'escalated') return tr.getAttribute('data-status') === 'Escalated';
        return true;
    }
    function apply() {
        ['all', 'unassigned', 'assigned', 'handover', 'escalated'].forEach((k) => {
            const el = document.querySelector('[data-sq-count="' + k + '"]');
            if (el) el.textContent = String(rows.filter((r) => matches(r, k)).length);
        });
        const q = qEl ? qEl.value.trim().toLowerCase() : '';
        rows.forEach((tr) => {
            const okT = matches(tr, tab);
            const okQ = !q || (tr.getAttribute('data-search') || '').includes(q);
            tr.hidden = !(okT && okQ);
        });
    }
    document.querySelectorAll('[data-sq-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            tab = btn.getAttribute('data-sq-tab') || 'all';
            document.querySelectorAll('[data-sq-tab]').forEach((b) => b.classList.toggle('is-active', b === btn));
            apply();
        });
    });
    if (qEl) qEl.addEventListener('input', apply);
    apply();
})();
</script>
<?php endif; ?>
