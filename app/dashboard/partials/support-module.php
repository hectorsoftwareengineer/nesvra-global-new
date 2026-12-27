<?php

declare(strict_types=1);
/**
 * Shared Support Module (app/dashboard/partials/support-module.php)
 * Reusable 2-tab Support Tickets & Accordion Help Guides across workspaces.
 *
 * Supported $nvSupCfg keys:
 * - desk_badge, desk_title, desk_sub, sender_name, org_label
 * - ticket_prefix (default 'TKT')
 * - categories (array of strings)
 * - priorities (default ['Normal', 'High', 'Urgent'])
 * - tickets (array of ticket objects with id, subject, category, updated, status, messages, optional priority)
 * - guides (array of ['q' => ..., 'a' => ...])
 * - api (['endpoint_base' => '', 'csrf_header' => 'X-CSRF-Token', 'routes' => ['create_ticket' => ..., 'reply_ticket' => ..., 'update_status' => ...]])
 * - default_tab ('tickets' | 'help')
 */
$nvSupCfg = is_array($nvSupCfg ?? null) ? $nvSupCfg : [];
$spBadge  = (string) ($nvSupCfg['desk_badge'] ?? 'Priority Support');
$spTitle  = (string) ($nvSupCfg['desk_title'] ?? 'Dedicated support desk');
$spSub    = (string) ($nvSupCfg['desk_sub'] ?? 'Fast assistance for orders, approvals, and billing.');
$spSender = (string) ($nvSupCfg['sender_name'] ?? 'Admin');
$spOrg    = (string) ($nvSupCfg['org_label'] ?? 'Organisation');
$spPrefix = trim((string) ($nvSupCfg['ticket_prefix'] ?? 'TKT'));
if ($spPrefix === '') {
    $spPrefix = 'TKT';
}
$spCats   = is_array($nvSupCfg['categories'] ?? null) && $nvSupCfg['categories'] !== []
    ? array_values(array_map('strval', $nvSupCfg['categories']))
    : ['General', 'Billing', 'Approvals'];
$spPrios  = is_array($nvSupCfg['priorities'] ?? null) && $nvSupCfg['priorities'] !== []
    ? array_values(array_map('strval', $nvSupCfg['priorities']))
    : ['Normal', 'High', 'Urgent'];
$spTicks  = is_array($nvSupCfg['tickets'] ?? null) ? array_values($nvSupCfg['tickets']) : [];
$spGuides = is_array($nvSupCfg['guides'] ?? null) ? array_values($nvSupCfg['guides']) : [];

$rawApi = is_array($nvSupCfg['api'] ?? null) ? $nvSupCfg['api'] : [];
$rawRoutes = is_array($rawApi['routes'] ?? null) ? $rawApi['routes'] : [];
$spApi = [
    'endpoint_base' => (string) ($rawApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($rawApi['csrf_header'] ?? 'X-CSRF-Token'),
    'routes'        => [
        'create_ticket' => (string) ($rawRoutes['create_ticket'] ?? ''),
        'reply_ticket'  => (string) ($rawRoutes['reply_ticket'] ?? ''),
        'update_status' => (string) ($rawRoutes['update_status'] ?? ''),
    ],
];

$defTab    = (string) ($nvSupCfg['default_tab'] ?? 'tickets');
$defTab    = in_array($defTab, ['tickets', 'help'], true) ? $defTab : 'tickets';
$rawTab    = strtolower(trim((string) ($_GET['tab'] ?? $defTab)));
$activeTab = in_array($rawTab, ['tickets', 'help'], true) ? $rawTab : $defTab;

$spBoot = [
    'sender'        => $spSender,
    'org'           => $spOrg,
    'ticket_prefix' => $spPrefix,
    'categories'    => $spCats,
    'priorities'    => $spPrios,
    'tickets'       => $spTicks,
    'api'           => $spApi,
];
$spBootJson = json_encode(
    $spBoot,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
);
if ($spBootJson === false) {
    $spBootJson = '{"sender":"Admin","org":"Organisation","ticket_prefix":"TKT","categories":["General"],"priorities":["Normal","High","Urgent"],"tickets":[],"api":{"endpoint_base":"","csrf_header":"X-CSRF-Token","routes":{"create_ticket":"","reply_ticket":"","update_status":""}}}';
}
?>
<style>
.nv-supm-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-supm-filter {
    height: 38px; padding: 0 12px; border-radius: 999px;
    border: 1px solid var(--nv-line); background: var(--nv-card-2);
    color: var(--nv-ink); font: 500 13px/1 var(--nv-font); outline: 0; cursor: pointer;
}
.nv-supm-filter:focus { border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }
.nv-supm-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-supm-prio {
    display: inline-flex; align-items: center; padding: 2px 7px; border-radius: 999px;
    font-size: 10.5px; font-weight: 700; letter-spacing: 0.01em; line-height: 1.4;
    background: var(--nv-card-2); color: var(--nv-muted); border: 1px solid var(--nv-line);
}
.nv-supm-prio.is-high { background: rgba(245, 158, 11, 0.12); color: #B45309; border-color: rgba(245, 158, 11, 0.3); }
.nv-supm-prio.is-urgent { background: rgba(220, 38, 38, 0.10); color: #DC2626; border-color: rgba(220, 38, 38, 0.28); }
.nv-supm-acc { display: flex; flex-direction: column; gap: 10px; }
.nv-supm-acc__item { border-radius: 14px; background: var(--nv-card); border: 1px solid var(--nv-line); overflow: hidden; }
.nv-supm-acc__btn {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 16px 18px; border: 0; background: transparent; color: var(--nv-ink);
    font-size: 14.5px; font-weight: 700; text-align: left; cursor: pointer;
}
.nv-supm-acc__ico {
    position: relative; width: 14px; height: 14px; flex: 0 0 14px;
}
.nv-supm-acc__ico::before,
.nv-supm-acc__ico::after {
    content: ""; position: absolute; left: 0; top: 50%; width: 14px; height: 2px;
    border-radius: 2px; background: currentColor; transform: translateY(-50%);
    transition: transform 0.18s ease, opacity 0.18s ease;
}
.nv-supm-acc__ico::after { transform: translateY(-50%) rotate(90deg); }
.nv-supm-acc__btn[aria-expanded="true"] .nv-supm-acc__ico::after { opacity: 0; transform: translateY(-50%) rotate(0deg); }
.nv-supm-acc__body { padding: 0 18px 16px; font-size: 13.5px; color: var(--nv-muted); line-height: 1.55; }
.nv-supm-vmeta {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    flex-wrap: wrap; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--nv-line);
}
.nv-supm-vbadges { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-supm-msgs {
    display: flex; flex-direction: column; gap: 8px; max-height: 280px;
    overflow-y: auto; margin-bottom: 14px; padding-right: 2px;
}
.nv-supm-msg {
    padding: 10px 12px; border-radius: 10px; background: var(--nv-card-2);
    border: 1px solid var(--nv-line); font-size: 13px; line-height: 1.45;
}
.nv-supm-msg.is-support { background: rgba(43, 91, 255, 0.06); border-color: rgba(43, 91, 255, 0.18); }
.nv-supm-msg__head { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
.nv-supm-msg__body { margin-top: 4px; color: var(--nv-ink); white-space: pre-wrap; word-break: break-word; }
.nv-supm-grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
@media (max-width: 500px) { .nv-supm-grid2 { grid-template-columns: minmax(0, 1fr); } }
.nv-supm-err { font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 4px; }
.nv-supm-err[hidden] { display: none !important; }
.nv-supm-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
</style>

<div class="nv-ov" id="nv-supm-page">
    <nav class="nv-tabs" role="tablist" aria-label="Support views">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'tickets' ? ' is-active' : '' ?>" data-supm-tab="tickets" role="tab" aria-selected="<?= $activeTab === 'tickets' ? 'true' : 'false' ?>" aria-controls="nv-supm-panel-tickets">Support tickets <span class="nv-tabs__badge" id="nv-supm-cnt"><?= count($spTicks) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'help' ? ' is-active' : '' ?>" data-supm-tab="help" role="tab" aria-selected="<?= $activeTab === 'help' ? 'true' : 'false' ?>" aria-controls="nv-supm-panel-help">Help guides</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div id="nv-supm-panel-tickets" data-supm-panel="tickets" role="tabpanel"<?= $activeTab === 'tickets' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
                <div>
                    <span class="nv-pill is-good" style="margin-bottom:6px"><?= htmlspecialchars($spBadge, ENT_QUOTES, 'UTF-8') ?></span>
                    <h2 class="nv-card__title" style="margin:0"><?= htmlspecialchars($spTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px"><?= htmlspecialchars($spSub, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-supm-newopen" style="height:40px;padding:0 18px">+ New ticket</button>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Your tickets</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:12.5px" id="nv-supm-meta"><?= count($spTicks) ?> total</p>
                    </div>
                    <div class="nv-tablehead__right nv-supm-toolbar">
                        <label class="nv-tablehead__search" aria-label="Search tickets">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="search" id="nv-supm-search" placeholder="Search ID, subject, message...">
                        </label>
                        <select class="nv-supm-filter" id="nv-supm-status" aria-label="Filter tickets by status">
                            <option value="All">All statuses</option>
                            <option value="Open">Open</option>
                            <option value="In progress">In progress</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>
                </div>
                <div class="nv-table-wrap" id="nv-supm-twrap">
                    <table class="nv-table nv-table--cards">
                        <thead><tr><th>Subject</th><th>Category</th><th>Priority</th><th>Updated</th><th>Status</th><th class="is-num">Action</th></tr></thead>
                        <tbody id="nv-supm-tbody"></tbody>
                    </table>
                </div>
                <div class="nv-empty" id="nv-supm-empty" hidden>
                    <span class="nv-empty__icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </span>
                    <b id="nv-supm-empty-title">No matching tickets</b>
                    <p id="nv-supm-empty-msg">Try adjusting your search query or status filter.</p>
                    <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;justify-content:center">
                        <button type="button" class="nv-btn-ghost" id="nv-supm-reset" style="height:36px;padding:0 14px;font-size:12.5px">Reset filters</button>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div id="nv-supm-panel-help" data-supm-panel="help" role="tabpanel"<?= $activeTab === 'help' ? '' : ' hidden' ?>>
        <div class="nv-supm-acc">
            <?php if ($spGuides === []): ?>
                <section class="nv-card"><p class="nv-muted" style="margin:0;font-size:13.5px">No help guides are published yet.</p></section>
            <?php else: ?>
                <?php foreach ($spGuides as $i => $g): ?>
                    <div class="nv-supm-acc__item">
                        <button type="button" class="nv-supm-acc__btn" data-supm-acc aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                            <span><?= htmlspecialchars((string) ($g['q'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="nv-supm-acc__ico" data-supm-ico aria-hidden="true"></span>
                        </button>
                        <div class="nv-supm-acc__body" data-supm-body<?= $i === 0 ? '' : ' hidden' ?>><?= htmlspecialchars((string) ($g['a'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- View Thread Modal -->
<div class="nv-modal" id="nv-supm-view" hidden>
    <div class="nv-modal__backdrop" data-supm-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-supm-vsubj" style="max-width:560px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-supm-close>&times;</button>
        <span class="nv-modal__cat" id="nv-supm-vid">TKT</span>
        <h3 class="nv-modal__title" id="nv-supm-vsubj" style="margin:4px 0 10px">Ticket</h3>
        <div class="nv-supm-vmeta">
            <div class="nv-supm-vbadges" id="nv-supm-vbadges"></div>
            <button type="button" class="nv-btn-ghost" id="nv-supm-toggle-status" style="height:32px;padding:0 12px;font-size:12px">Mark resolved</button>
        </div>
        <div class="nv-supm-msgs" id="nv-supm-msgs"></div>
        <form id="nv-supm-rform" style="display:flex;flex-direction:column;gap:6px" novalidate>
            <div style="display:flex;gap:8px;align-items:stretch">
                <input type="text" id="nv-supm-rtxt" class="nv-input" placeholder="Write a reply..." aria-label="Reply message" style="flex:1 1 auto">
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:44px;padding:0 16px;flex:0 0 auto">Send</button>
            </div>
            <div class="nv-supm-err" id="nv-supm-rerr" hidden></div>
        </form>
    </div>
</div>

<!-- New Ticket Modal -->
<div class="nv-modal" id="nv-supm-new" hidden>
    <div class="nv-modal__backdrop" data-supm-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-supm-ntitle" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-supm-close>&times;</button>
        <h3 class="nv-modal__title" id="nv-supm-ntitle" style="margin:0 0 14px">Open support ticket</h3>
        <form id="nv-supm-nform" style="display:flex;flex-direction:column;gap:12px" novalidate>
            <div>
                <label class="nv-field__label" for="nv-supm-nsubj">Subject</label>
                <input type="text" id="nv-supm-nsubj" class="nv-input" placeholder="Brief summary of the issue">
                <div class="nv-supm-err" id="nv-supm-err-subj" hidden></div>
            </div>
            <div class="nv-supm-grid2">
                <div>
                    <label class="nv-field__label" for="nv-supm-ncat">Category</label>
                    <select id="nv-supm-ncat" class="nv-input">
                        <?php foreach ($spCats as $c): ?>
                            <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-supm-nprio">Priority</label>
                    <select id="nv-supm-nprio" class="nv-input">
                        <?php foreach ($spPrios as $pr): ?>
                            <option value="<?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($pr, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="nv-field__label" for="nv-supm-nmsg">Message</label>
                <textarea id="nv-supm-nmsg" class="nv-input" rows="4" style="height:auto;padding:10px 12px;resize:vertical" placeholder="Include reference IDs and context..."></textarea>
                <div class="nv-supm-err" id="nv-supm-err-msg" hidden></div>
            </div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Submit ticket</button>
        </form>
    </div>
</div>

<script>
(() => {
    const cfg = <?= $spBootJson ?>;
    const sender = String(cfg.sender || 'Admin');
    const orgLabel = String(cfg.org || 'Organisation');
    const ticketPrefix = String(cfg.ticket_prefix || 'TKT').trim() || 'TKT';
    const categories = Array.isArray(cfg.categories) && cfg.categories.length ? cfg.categories : ['General'];
    const priorities = Array.isArray(cfg.priorities) && cfg.priorities.length ? cfg.priorities : ['Normal', 'High', 'Urgent'];
    const defaultCategory = String(categories[0]);
    const defaultPriority = String(priorities[0]);

    function esc(val) {
        return String(val == null ? '' : val)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function joinEndpoint(base, route) {
        if (!route) return base || '';
        if (/^https?:\/\//i.test(route)) return route;
        if (!base) return route;
        return base.replace(/\/+$/, '') + '/' + route.replace(/^\/+/, '');
    }

    function nvSupDispatch(action, payload) {
        const apiCfg = cfg.api || {};
        const base = String(apiCfg.endpoint_base || '').trim();
        const routes = apiCfg.routes || {};
        const route = String(routes[action] || '').trim();
        const endpoint = route ? joinEndpoint(base, route) : '';

        window.dispatchEvent(new CustomEvent('nv:support:action', {
            detail: { action, payload, endpoint }
        }));

        if (base && route) {
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
            const csrfHeader = String(apiCfg.csrf_header || 'X-CSRF-Token').trim();
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? String(csrfMeta.getAttribute('content') || '').trim() : '';
            if (csrfHeader && csrfToken) {
                headers[csrfHeader] = csrfToken;
            }
            return fetch(endpoint, {
                method: 'POST',
                headers,
                body: JSON.stringify(payload)
            });
        }

        return Promise.resolve({ ok: true, mode: 'preview', action, payload });
    }
    window.nvSupDispatch = nvSupDispatch;

    const tickets = (Array.isArray(cfg.tickets) ? cfg.tickets : []).map((tk) => Object.assign({}, tk, {
        id: String(tk.id || ''),
        subject: String(tk.subject || ''),
        category: String(tk.category || defaultCategory),
        priority: String(tk.priority || defaultPriority),
        updated: String(tk.updated || 'Just now'),
        status: String(tk.status || 'Open'),
        messages: Array.isArray(tk.messages)
            ? tk.messages.map((m) => ({
                from: String(m.from || ''),
                time: String(m.time || ''),
                body: String(m.body || '')
            }))
            : []
    }));

    let activeTicketId = null;
    let lastOpener = null;

    // Elements
    const pageEl = document.getElementById('nv-supm-page');
    const tabs = Array.from(document.querySelectorAll('#nv-supm-page [data-supm-tab]'));
    const panels = Array.from(document.querySelectorAll('#nv-supm-page [data-supm-panel]'));
    const line = document.querySelector('#nv-supm-page .nv-tabs__line');
    const cntEl = document.getElementById('nv-supm-cnt');
    const metaEl = document.getElementById('nv-supm-meta');
    const searchEl = document.getElementById('nv-supm-search');
    const statusEl = document.getElementById('nv-supm-status');
    const tWrap = document.getElementById('nv-supm-twrap');
    const tbody = document.getElementById('nv-supm-tbody');
    const emptyEl = document.getElementById('nv-supm-empty');
    const emptyTitle = document.getElementById('nv-supm-empty-title');
    const emptyMsg = document.getElementById('nv-supm-empty-msg');
    const resetBtn = document.getElementById('nv-supm-reset');

    const vM = document.getElementById('nv-supm-view');
    const vId = document.getElementById('nv-supm-vid');
    const vSubj = document.getElementById('nv-supm-vsubj');
    const vBadges = document.getElementById('nv-supm-vbadges');
    const vToggleBtn = document.getElementById('nv-supm-toggle-status');
    const msgsEl = document.getElementById('nv-supm-msgs');
    const rForm = document.getElementById('nv-supm-rform');
    const rTxt = document.getElementById('nv-supm-rtxt');
    const rErr = document.getElementById('nv-supm-rerr');

    const nM = document.getElementById('nv-supm-new');
    const nOpen = document.getElementById('nv-supm-newopen');
    const nForm = document.getElementById('nv-supm-nform');
    const nSubj = document.getElementById('nv-supm-nsubj');
    const nCat = document.getElementById('nv-supm-ncat');
    const nPrio = document.getElementById('nv-supm-nprio');
    const nMsg = document.getElementById('nv-supm-nmsg');
    const errSubj = document.getElementById('nv-supm-err-subj');
    const errMsg = document.getElementById('nv-supm-err-msg');

    // Helpers
    function statusPillClass(status) {
        const s = String(status || '').toLowerCase();
        if (s === 'resolved') return 'is-good';
        if (s === 'open') return 'is-warn';
        return 'is-info';
    }

    function prioBadgeClass(priority) {
        const p = String(priority || '').toLowerCase();
        if (p === 'urgent') return 'is-urgent';
        if (p === 'high') return 'is-high';
        return '';
    }

    function nextTicketId() {
        const escPrefix = ticketPrefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const prefixRe = new RegExp('^' + escPrefix + '-(\\d+)$', 'i');
        const tailRe = /(\d+)$/;
        let maxNum = 0;
        let padLen = 3;

        tickets.forEach((tk) => {
            const id = String(tk.id || '').trim();
            const m = id.match(prefixRe) || id.match(tailRe);
            if (m) {
                const n = parseInt(m[1], 10);
                if (Number.isFinite(n) && n > maxNum) maxNum = n;
                if (m[1].length > padLen) padLen = m[1].length;
            }
        });

        const next = maxNum > 0 ? maxNum + 1 : 101;
        return ticketPrefix + '-' + String(next).padStart(padLen, '0');
    }

    function getFilteredTickets() {
        const q = String(searchEl.value || '').trim().toLowerCase();
        const st = String(statusEl.value || 'All');

        return tickets.filter((tk) => {
            if (st !== 'All' && tk.status !== st) return false;
            if (!q) return true;
            const hay = [
                tk.id,
                tk.subject,
                tk.category,
                (tk.messages || []).map((m) => m.body).join(' ')
            ].join(' ').toLowerCase();
            return hay.includes(q);
        });
    }

    function renderTable() {
        const filtered = getFilteredTickets();
        const hasFilters = String(searchEl.value || '').trim() !== '' || statusEl.value !== 'All';

        cntEl.textContent = String(tickets.length);
        metaEl.textContent = hasFilters
            ? `Showing ${filtered.length} of ${tickets.length} tickets`
            : `${tickets.length} total`;

        if (filtered.length === 0) {
            tbody.innerHTML = '';
            tWrap.hidden = true;
            emptyEl.hidden = false;
            if (tickets.length === 0) {
                emptyTitle.textContent = 'No support tickets yet';
                emptyMsg.textContent = 'Open a new ticket to contact our support desk.';
                resetBtn.hidden = true;
            } else {
                emptyTitle.textContent = 'No matching tickets';
                emptyMsg.textContent = 'No tickets match your current search or status filter.';
                resetBtn.hidden = false;
            }
            return;
        }

        tWrap.hidden = false;
        emptyEl.hidden = true;

        tbody.innerHTML = filtered.map((tk) => {
            const sCls = statusPillClass(tk.status);
            const pCls = prioBadgeClass(tk.priority);
            return `<tr>
                <td data-label="Subject">
                    <strong>${esc(tk.subject)}</strong>
                    <div class="nv-supm-sub"><span>${esc(tk.id)}</span></div>
                </td>
                <td data-label="Category"><span class="nv-muted">${esc(tk.category)}</span></td>
                <td data-label="Priority"><span class="nv-supm-prio${pCls ? ' ' + pCls : ''}">${esc(tk.priority)}</span></td>
                <td data-label="Updated"><span class="nv-muted">${esc(tk.updated)}</span></td>
                <td data-label="Status"><span class="nv-pill ${esc(sCls)}">${esc(tk.status)}</span></td>
                <td data-label="Action" class="is-num">
                    <button type="button" class="nv-btn-ghost" data-supm-view="${esc(tk.id)}" style="height:32px;padding:0 12px;font-size:12px">View thread</button>
                </td>
            </tr>`;
        }).join('');
    }

    function renderThreadModal(tk, scrollToBottom) {
        vId.textContent = `${tk.id} | ${tk.category} | ${orgLabel}`;
        vSubj.textContent = tk.subject;

        const pCls = prioBadgeClass(tk.priority);
        const sCls = statusPillClass(tk.status);
        vBadges.innerHTML =
            `<span class="nv-supm-prio${pCls ? ' ' + pCls : ''}">${esc(tk.priority)}</span>` +
            `<span class="nv-pill ${esc(sCls)}">${esc(tk.status)}</span>` +
            `<span class="nv-muted" style="font-size:12px">Updated ${esc(tk.updated)}</span>`;

        const isResolved = tk.status === 'Resolved';
        vToggleBtn.textContent = isResolved ? 'Reopen' : 'Mark resolved';

        const list = Array.isArray(tk.messages) ? tk.messages : [];
        if (list.length === 0) {
            msgsEl.innerHTML = '<div class="nv-muted" style="font-size:13px;padding:8px 0">No messages in this thread yet.</div>';
        } else {
            msgsEl.innerHTML = list.map((m) => {
                const isSupport = String(m.from || '').toLowerCase().includes('support');
                return `<div class="nv-supm-msg${isSupport ? ' is-support' : ''}">
                    <div class="nv-supm-msg__head">
                        <strong>${esc(m.from)}</strong>
                        <span class="nv-muted" style="font-size:11px">${esc(m.time)}</span>
                    </div>
                    <div class="nv-supm-msg__body">${esc(m.body)}</div>
                </div>`;
            }).join('');
        }

        if (scrollToBottom) {
            requestAnimationFrame(() => {
                msgsEl.scrollTop = msgsEl.scrollHeight;
            });
        }
    }

    function openModal(modal, focusEl) {
        lastOpener = document.activeElement;
        modal.hidden = false;
        if (focusEl) requestAnimationFrame(() => focusEl.focus());
    }

    function closeModals() {
        const wasOpen = !vM.hidden || !nM.hidden;
        vM.hidden = true;
        nM.hidden = true;
        activeTicketId = null;
        clearReplyError();
        if (wasOpen && lastOpener && typeof lastOpener.focus === 'function') {
            lastOpener.focus();
            lastOpener = null;
        }
    }

    function clearNewErrors() {
        errSubj.hidden = true;
        errSubj.textContent = '';
        nSubj.classList.remove('nv-supm-invalid');
        errMsg.hidden = true;
        errMsg.textContent = '';
        nMsg.classList.remove('nv-supm-invalid');
    }

    function clearReplyError() {
        rErr.hidden = true;
        rErr.textContent = '';
        rTxt.classList.remove('nv-supm-invalid');
    }

    // Tabs + sliding line + URL sync
    function moveLine(el) {
        if (line && el && el.offsetWidth > 0) {
            line.style.width = el.offsetWidth + 'px';
            line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
        }
    }

    function syncTabUrl(key) {
        if (!window.history || typeof window.history.replaceState !== 'function') return;
        try {
            const url = new URL(window.location.href);
            url.searchParams.set('tab', key);
            window.history.replaceState(null, '', url.toString());
        } catch (err) {
            // Ignore malformed URL environments
        }
    }

    function activateTab(key, updateUrl) {
        const target = tabs.find((t) => t.dataset.supmTab === key) || tabs[0];
        if (!target) return;
        const resolvedKey = target.dataset.supmTab;
        tabs.forEach((t) => {
            const on = t === target;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach((p) => {
            p.hidden = p.dataset.supmPanel !== resolvedKey;
        });
        requestAnimationFrame(() => moveLine(target));
        if (updateUrl) syncTabUrl(resolvedKey);
    }

    tabs.forEach((t) => {
        t.addEventListener('click', () => activateTab(t.dataset.supmTab, true));
    });

    window.addEventListener('resize', () => {
        const act = pageEl ? pageEl.querySelector('.nv-tabs__item.is-active') : null;
        if (act) moveLine(act);
    });

    // Accordion guides
    document.querySelectorAll('#nv-supm-page [data-supm-acc]').forEach((b) => {
        b.addEventListener('click', () => {
            const body = b.parentElement.querySelector('[data-supm-body]');
            const open = body.hidden;
            body.hidden = !open;
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    // Filters
    searchEl.addEventListener('input', renderTable);
    statusEl.addEventListener('change', renderTable);
    resetBtn.addEventListener('click', () => {
        searchEl.value = '';
        statusEl.value = 'All';
        renderTable();
        searchEl.focus();
    });

    // Modal close triggers & Escape key
    document.querySelectorAll('#nv-supm-view [data-supm-close], #nv-supm-new [data-supm-close]').forEach((el) => {
        el.addEventListener('click', closeModals);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && (!vM.hidden || !nM.hidden)) {
            e.preventDefault();
            closeModals();
        }
    });

    // Open New Ticket modal
    nOpen.addEventListener('click', () => {
        clearNewErrors();
        openModal(nM, nSubj);
    });

    // Delegate View Thread button clicks
    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-supm-view]');
        if (!btn) return;
        const id = btn.dataset.supmView;
        const tk = tickets.find((item) => item.id === id);
        if (!tk) return;
        activeTicketId = tk.id;
        clearReplyError();
        rTxt.value = '';
        renderThreadModal(tk, true);
        openModal(vM, rTxt);
    });

    // Reply form submit
    rForm.addEventListener('submit', (e) => {
        e.preventDefault();
        clearReplyError();
        const tk = tickets.find((item) => item.id === activeTicketId);
        if (!tk) return;
        const body = rTxt.value.trim();
        if (!body) {
            rErr.textContent = 'Please enter a reply before sending.';
            rErr.hidden = false;
            rTxt.classList.add('nv-supm-invalid');
            rTxt.focus();
            return;
        }
        const message = { from: sender, time: 'Just now', body };
        tk.messages.push(message);
        tk.updated = 'Just now';
        rTxt.value = '';
        renderThreadModal(tk, true);
        renderTable();
        nvSupDispatch('reply_ticket', { id: tk.id, message, ticket: tk });
        if (window.nvToast) window.nvToast(`Reply added to ${tk.id}.`);
    });

    // Mark resolved / Reopen toggle
    vToggleBtn.addEventListener('click', () => {
        const tk = tickets.find((item) => item.id === activeTicketId);
        if (!tk) return;
        const previousStatus = tk.status;
        tk.status = previousStatus === 'Resolved' ? 'Open' : 'Resolved';
        tk.updated = 'Just now';
        renderThreadModal(tk, false);
        renderTable();
        nvSupDispatch('update_status', {
            id: tk.id,
            status: tk.status,
            previous_status: previousStatus,
            ticket: tk
        });
        if (window.nvToast) {
            window.nvToast(tk.status === 'Resolved' ? `${tk.id} marked as resolved.` : `${tk.id} reopened.`);
        }
    });

    // New ticket submit
    nForm.addEventListener('submit', (e) => {
        e.preventDefault();
        clearNewErrors();
        const subject = nSubj.value.trim();
        const category = String(nCat.value || defaultCategory);
        const priority = String(nPrio.value || defaultPriority);
        const body = nMsg.value.trim();

        let invalidEl = null;
        if (!subject) {
            errSubj.textContent = 'Please enter a subject for your ticket.';
            errSubj.hidden = false;
            nSubj.classList.add('nv-supm-invalid');
            invalidEl = invalidEl || nSubj;
        }
        if (!body) {
            errMsg.textContent = 'Please describe your request or issue.';
            errMsg.hidden = false;
            nMsg.classList.add('nv-supm-invalid');
            invalidEl = invalidEl || nMsg;
        }
        if (invalidEl) {
            invalidEl.focus();
            return;
        }

        const ticket = {
            id: nextTicketId(),
            subject,
            category,
            priority,
            updated: 'Just now',
            status: 'Open',
            messages: [{ from: sender, time: 'Just now', body }]
        };

        tickets.unshift(ticket);
        nForm.reset();
        renderTable();
        closeModals();
        nvSupDispatch('create_ticket', ticket);
        if (window.nvToast) window.nvToast(`Ticket ${ticket.id} submitted.`);
    });

    // Clear inline validation errors on input
    nSubj.addEventListener('input', () => {
        if (nSubj.value.trim()) {
            errSubj.hidden = true;
            nSubj.classList.remove('nv-supm-invalid');
        }
    });
    nMsg.addEventListener('input', () => {
        if (nMsg.value.trim()) {
            errMsg.hidden = true;
            nMsg.classList.remove('nv-supm-invalid');
        }
    });
    rTxt.addEventListener('input', () => {
        if (rTxt.value.trim()) clearReplyError();
    });

    // Initial render
    const initialActive = pageEl ? pageEl.querySelector('.nv-tabs__item.is-active') : null;
    if (initialActive) requestAnimationFrame(() => moveLine(initialActive));
    renderTable();
})();
</script>
