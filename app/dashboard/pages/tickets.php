<?php

declare(strict_types=1);
/**
 * My Support Tickets (app/dashboard/pages/tickets.php)
 * Syncs with localStorage (nv_support_tickets_v1), seeded from $nvSupportTicketsSeed.
 */

require_once dirname(__DIR__) . '/partials/support-data.php';

$topics = ['Orders', 'Payments', 'eSIM', 'Recharge', 'Account'];
?>
<style>
.nv-sn-act {
    display: inline-flex;
    align-items: center;
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255, 138, 0, 0.14);
    color: #B85D00;
    border: 0;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-act:hover { background: #FF8A00; color: #FFFFFF; }

.nv-tkt-subj { display: flex; flex-direction: column; gap: 3px; min-width: 0; }
.nv-tkt-subj b { font-size: 13.5px; font-weight: 600; color: var(--nv-ink); line-height: 1.35; }
.nv-tkt-meta { display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; color: var(--nv-muted); }

.nv-tkt-prio {
    display: inline-flex;
    align-items: center;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}
.nv-tkt-prio.is-urgent { background: var(--nv-bad-soft); color: var(--nv-bad); }
.nv-tkt-prio.is-high { background: rgba(255, 138, 0, 0.14); color: #B85D00; }
.nv-tkt-prio.is-normal { background: rgba(43, 91, 255, 0.1); color: #2B5BFF; }
.nv-tkt-prio.is-low { background: var(--nv-card-2); color: var(--nv-muted); }

/* Conversation Modal */
.nv-tkt-modal__box {
    max-width: 620px;
    display: flex;
    flex-direction: column;
    max-height: min(88vh, 720px);
}
.nv-tkt-modal__head {
    padding: 22px 24px 16px;
    border-bottom: 1px solid var(--nv-line);
    padding-right: 58px;
}
.nv-tkt-modal__badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}
.nv-tkt-modal__head h2 {
    margin: 0 0 4px;
    font-size: 18px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.3;
}
.nv-tkt-modal__sub {
    margin: 0;
    font-size: 12px;
    color: var(--nv-muted);
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.nv-tkt-thread {
    flex: 1;
    overflow-y: auto;
    padding: 18px 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: var(--nv-bg);
}
.nv-tkt-msg {
    display: flex;
    flex-direction: column;
    max-width: 86%;
    gap: 4px;
}
.nv-tkt-msg.is-user { align-self: flex-end; align-items: flex-end; }
.nv-tkt-msg.is-agent { align-self: flex-start; align-items: flex-start; }
.nv-tkt-msg__who {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
    padding: 0 4px;
}
.nv-tkt-msg__bubble {
    padding: 11px 14px;
    border-radius: 16px;
    font-size: 13px;
    line-height: 1.5;
    word-break: break-word;
}
.nv-tkt-msg.is-user .nv-tkt-msg__bubble {
    background: #061B52;
    color: #FFFFFF;
    border-bottom-right-radius: 4px;
}
.nv-tkt-msg.is-agent .nv-tkt-msg__bubble {
    background: var(--nv-card);
    color: var(--nv-ink);
    border: 1px solid var(--nv-line);
    border-bottom-left-radius: 4px;
}
.nv-tkt-modal__foot {
    padding: 16px 24px 20px;
    border-top: 1px solid var(--nv-line);
    background: var(--nv-card);
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.nv-tkt-reply-row {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}
.nv-tkt-reply-input {
    flex: 1;
    min-height: 44px;
    max-height: 120px;
    padding: 10px 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13px;
    resize: vertical;
    outline: none;
}
.nv-tkt-reply-input:focus { border-color: #2B5BFF; background: var(--nv-card); }
.nv-tkt-modal__actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
</style>

<div class="nv-ov" id="nv-tkt-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-tkt-q" placeholder="Search ticket ID, subject or ref..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-tkt-topic" class="nv-mkt-sort" style="height:38px" aria-label="Filter by topic">
                    <option value="all">All topics</option>
                    <?php foreach ($topics as $tp): ?>
                        <option value="<?= htmlspecialchars(strtolower($tp), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($tp, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <a href="index.php?page=new-ticket" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ New ticket</a>
            </div>
        </div>

        <div class="nv-ord-pills" id="nv-tkt-pills" role="tablist" aria-label="Ticket status filter"></div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-tkt-table">
                <thead>
                    <tr>
                        <th>Ticket &amp; Subject</th>
                        <th>Topic</th>
                        <th>Order Ref</th>
                        <th>Updated</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-tkt-tbody"></tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-tkt-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <b>No support tickets found</b>
            <p>Try clearing your filters or open a new support ticket.</p>
            <div style="display:flex;gap:8px;justify-content:center;margin-top:8px">
                <button type="button" class="nv-link-pill" id="nv-tkt-reset">Reset filters</button>
                <a href="index.php?page=new-ticket" class="nv-link-pill">+ New ticket</a>
            </div>
        </div>

        <div class="nv-tablefoot" id="nv-tkt-foot">
            <span id="nv-tkt-info"></span>
        </div>
    </section>

</div>

<!-- Conversation Modal -->
<div class="nv-qmodal" id="nv-tkt-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-tkt-modal__box" role="dialog" aria-modal="true" aria-labelledby="nv-tm-subject">
        <button type="button" class="nv-qmodal__close" id="nv-tm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-tkt-modal__head">
            <div class="nv-tkt-modal__badges">
                <span class="nv-mono" id="nv-tm-id" style="font-size:12px;font-weight:700;color:var(--nv-ink-2)">TKT-0000</span>
                <span class="nv-pill" id="nv-tm-status">Open</span>
                <span class="nv-tkt-prio" id="nv-tm-prio">Normal</span>
            </div>
            <h2 id="nv-tm-subject">Ticket subject</h2>
            <p class="nv-tkt-modal__sub" id="nv-tm-meta"></p>
        </div>

        <div class="nv-tkt-thread" id="nv-tm-thread"></div>

        <form class="nv-tkt-modal__foot" id="nv-tm-form">
            <div class="nv-tkt-reply-row">
                <textarea id="nv-tm-reply" class="nv-tkt-reply-input" rows="2" placeholder="Write a reply to NESVRA Support..."></textarea>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 18px;flex:none">Send reply</button>
            </div>
            <div class="nv-tkt-modal__actions">
                <span style="font-size:11.5px;color:var(--nv-muted)" id="nv-tm-updated"></span>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-tm-toggle" style="height:34px;padding:0 14px;font-size:12.5px">Mark resolved</button>
            </div>
        </form>
    </div>
</div>

<div class="nv-toast" id="nv-tkt-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const STORAGE_KEY = 'nv_support_tickets_v1';
    const SEED = <?= json_encode($nvSupportTicketsSeed, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const CUSTOMER_NAME = <?= json_encode((string) ($nvCustomerProfile['name'] ?? 'Ada Okafor'), JSON_UNESCAPED_UNICODE) ?>;

    function loadTickets() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length > 0) return parsed;
            }
        } catch (e) {}
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(SEED)); } catch (e) {}
        return JSON.parse(JSON.stringify(SEED));
    }

    function saveTickets(list) {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    let tickets = loadTickets();
    let curStatus = 'all';
    let curTopic = 'all';
    let activeId = null;

    const qInput = document.getElementById('nv-tkt-q');
    const topicSel = document.getElementById('nv-tkt-topic');
    const pillsEl = document.getElementById('nv-tkt-pills');
    const tbody = document.getElementById('nv-tkt-tbody');
    const tableEl = document.getElementById('nv-tkt-table');
    const emptyEl = document.getElementById('nv-tkt-empty');
    const footEl = document.getElementById('nv-tkt-foot');
    const infoEl = document.getElementById('nv-tkt-info');
    const resetBtn = document.getElementById('nv-tkt-reset');

    const modal = document.getElementById('nv-tkt-modal');
    const tmClose = document.getElementById('nv-tm-close');
    const tmId = document.getElementById('nv-tm-id');
    const tmStatus = document.getElementById('nv-tm-status');
    const tmPrio = document.getElementById('nv-tm-prio');
    const tmSubject = document.getElementById('nv-tm-subject');
    const tmMeta = document.getElementById('nv-tm-meta');
    const tmThread = document.getElementById('nv-tm-thread');
    const tmForm = document.getElementById('nv-tm-form');
    const tmReply = document.getElementById('nv-tm-reply');
    const tmUpdated = document.getElementById('nv-tm-updated');
    const tmToggle = document.getElementById('nv-tm-toggle');

    const toastEl = document.getElementById('nv-tkt-toast');
    let toastTimer;
    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
    }

    function esc(str) {
        const d = document.createElement('div');
        d.textContent = String(str ?? '');
        return d.innerHTML;
    }

    function statusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'resolved') return 'is-good';
        if (s === 'in review') return 'is-info';
        return 'is-warn';
    }

    function prioClass(pr) {
        const p = String(pr || '').toLowerCase();
        if (p === 'urgent') return 'is-urgent';
        if (p === 'high') return 'is-high';
        if (p === 'low') return 'is-low';
        return 'is-normal';
    }

    function renderPills() {
        const counts = { all: tickets.length, open: 0, 'in review': 0, resolved: 0 };
        tickets.forEach((t) => {
            const k = String(t.status || 'Open').toLowerCase();
            if (Object.prototype.hasOwnProperty.call(counts, k)) counts[k]++;
        });
        const defs = [
            ['all', 'All', counts.all],
            ['open', 'Open', counts.open],
            ['in review', 'In review', counts['in review']],
            ['resolved', 'Resolved', counts.resolved],
        ];
        pillsEl.innerHTML = defs.map(([k, lbl, cnt]) => `
            <button
                type="button"
                class="nv-mkt-tab${curStatus === k ? ' is-active' : ''}"
                data-tkt-status="${k}"
                role="tab"
                aria-selected="${curStatus === k ? 'true' : 'false'}"
            >${esc(lbl)} <span>${cnt}</span></button>
        `).join('');

        pillsEl.querySelectorAll('button[data-tkt-status]').forEach((btn) => {
            btn.addEventListener('click', () => {
                curStatus = btn.dataset.tktStatus;
                renderPills();
                renderTable();
            });
        });
    }

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        const matched = tickets.filter((t) => {
            const st = String(t.status || '').toLowerCase();
            const tp = String(t.topic || '').toLowerCase();
            const hay = `${t.id} ${t.subject} ${t.topic} ${t.ref || ''} ${t.priority}`.toLowerCase();
            return (curStatus === 'all' || st === curStatus) &&
                   (curTopic === 'all' || tp === curTopic) &&
                   (!q || hay.includes(q));
        });

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        if (!has) {
            tbody.innerHTML = '';
            return;
        }

        tbody.innerHTML = matched.map((t) => {
            const msgCount = Array.isArray(t.messages) ? t.messages.length : 0;
            const refLabel = t.ref ? `<span class="nv-mono">${esc(t.ref)}</span>` : '<span style="color:var(--nv-muted)">None</span>';
            return `
                <tr class="is-click" data-tkt-id="${esc(t.id)}">
                    <td>
                        <div class="nv-tkt-subj">
                            <b>${esc(t.subject)}</b>
                            <span class="nv-tkt-meta">
                                <span class="nv-mono">${esc(t.id)}</span>
                                <span>&middot;</span>
                                <span>${msgCount} ${msgCount === 1 ? 'message' : 'messages'}</span>
                            </span>
                        </div>
                    </td>
                    <td data-hide-phone>${esc(t.topic)}</td>
                    <td data-hide-phone>${refLabel}</td>
                    <td data-hide-phone>${esc(t.updated || 'Just now')}</td>
                    <td><span class="nv-tkt-prio ${prioClass(t.priority)}">${esc(t.priority || 'Normal')}</span></td>
                    <td><span class="nv-pill ${statusClass(t.status)}">${esc(t.status || 'Open')}</span></td>
                    <td class="is-right">
                        <button type="button" class="nv-sn-act" data-open-thread="${esc(t.id)}">View thread</button>
                    </td>
                </tr>
            `;
        }).join('');

        infoEl.innerHTML = `Showing <b>${matched.length}</b> of <b>${tickets.length}</b> ${tickets.length === 1 ? 'ticket' : 'tickets'}`;

        tbody.querySelectorAll('tr[data-tkt-id]').forEach((row) => {
            row.addEventListener('click', (e) => {
                if (e.target.closest('button')) return;
                openModal(row.dataset.tktId);
            });
        });
        tbody.querySelectorAll('button[data-open-thread]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                openModal(btn.dataset.openThread);
            });
        });
    }

    function renderModal(t) {
        tmId.textContent = t.id;
        tmStatus.textContent = t.status;
        tmStatus.className = 'nv-pill ' + statusClass(t.status);
        tmPrio.textContent = t.priority || 'Normal';
        tmPrio.className = 'nv-tkt-prio ' + prioClass(t.priority);
        tmSubject.textContent = t.subject;

        const parts = [`Topic: ${t.topic}`];
        if (t.ref) parts.push(`Ref: ${t.ref}`);
        if (t.attachment && t.attachment.name) parts.push(`Attachment: ${t.attachment.name} (${t.attachment.size})`);
        tmMeta.textContent = parts.join('  |  ');
        tmUpdated.textContent = `Last updated: ${t.updated || 'Just now'}`;

        const isResolved = String(t.status || '').toLowerCase() === 'resolved';
        tmToggle.textContent = isResolved ? 'Reopen ticket' : 'Mark resolved';

        const msgs = Array.isArray(t.messages) ? t.messages : [];
        tmThread.innerHTML = msgs.map((m) => {
            const isUser = m.role === 'user';
            return `
                <div class="nv-tkt-msg ${isUser ? 'is-user' : 'is-agent'}">
                    <span class="nv-tkt-msg__who">${esc(m.from)} &middot; ${esc(m.time)}</span>
                    <div class="nv-tkt-msg__bubble">${esc(m.text)}</div>
                </div>
            `;
        }).join('');
        tmThread.scrollTop = tmThread.scrollHeight;
    }

    function openModal(id) {
        const t = tickets.find((x) => x.id === id);
        if (!t) return;
        activeId = id;
        renderModal(t);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        tmReply.value = '';
        setTimeout(() => tmReply.focus(), 50);
    }

    function closeModal() {
        activeId = null;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    tmClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal(); });

    tmForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!activeId) return;
        const text = tmReply.value.trim();
        if (!text) {
            showToast('Please enter a reply message.');
            tmReply.focus();
            return;
        }
        const t = tickets.find((x) => x.id === activeId);
        if (!t) return;
        const submitBtn = tmForm.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        try {
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                await window.nvCustomerApi.dispatch('support.reply_ticket', {
                    ticket_id: t.id,
                    message: text,
                    author: CUSTOMER_NAME,
                });
            }
            if (!Array.isArray(t.messages)) t.messages = [];
            t.messages.push({
                from: CUSTOMER_NAME,
                role: 'user',
                time: 'Just now',
                text: text,
            });
            t.updated = 'Just now';
            saveTickets(tickets);
            renderPills();
            renderTable();
            renderModal(t);
            tmReply.value = '';
            showToast('Reply sent to NESVRA Support.');
        } catch (err) {
            showToast((err && err.message) || 'Could not send reply. Please try again.');
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    tmToggle.addEventListener('click', async () => {
        if (!activeId) return;
        const t = tickets.find((x) => x.id === activeId);
        if (!t) return;
        const isResolved = String(t.status || '').toLowerCase() === 'resolved';
        const nextStatus = isResolved ? 'Open' : 'Resolved';
        tmToggle.disabled = true;
        try {
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                await window.nvCustomerApi.dispatch('support.update_status', {
                    ticket_id: t.id,
                    status: nextStatus,
                });
            }
            t.status = nextStatus;
            t.updated = 'Just now';
            saveTickets(tickets);
            renderPills();
            renderTable();
            renderModal(t);
            showToast(isResolved ? `Ticket ${t.id} reopened.` : `Ticket ${t.id} marked as resolved.`);
        } catch (err) {
            showToast((err && err.message) || 'Could not update ticket status.');
        } finally {
            tmToggle.disabled = false;
        }
    });

    qInput.addEventListener('input', renderTable);
    topicSel.addEventListener('change', () => {
        curTopic = topicSel.value;
        renderTable();
    });
    resetBtn.addEventListener('click', () => {
        qInput.value = '';
        topicSel.value = 'all';
        curTopic = 'all';
        curStatus = 'all';
        renderPills();
        renderTable();
    });

    renderPills();
    renderTable();
})();
</script>
