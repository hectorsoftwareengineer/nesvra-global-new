<?php

declare(strict_types=1);
/**
 * Gift Recipients (app/dashboard/pages/gift-recipients.php)
 * Email-first gift recipient directory (no phone numbers).
 * Persists in localStorage under nv_gift_recipients_v1 with seeded email recipients.
 * Tostra .nv-tabs:
 * - Tab 1: "Saved recipients" (search, flush table with initials, email, last gift sent, quick actions)
 * - Tab 2: "Add recipient" (?tab=add supported, 2-column form + Deep Navy live preview card)
 */

$nvGiftSeed = [
    [
        'name'      => 'Kofi Mensah',
        'email'     => 'kofi.m@example.com',
        'note'      => 'Birthday',
        'lastBrand' => 'Netflix',
        'lastLogo'  => '../assets/images/brands/netflix.svg',
        'lastBg'    => '#E50914',
    ],
    [
        'name'      => 'Amara Nwosu',
        'email'     => 'amara.nwosu@example.com',
        'note'      => 'Sister',
        'lastBrand' => 'Spotify',
        'lastLogo'  => '../assets/images/brands/spotify.svg',
        'lastBg'    => '#1DB954',
    ],
    [
        'name'      => 'Tunde Adeyemi',
        'email'     => 'tunde.a@example.com',
        'note'      => 'Colleague',
        'lastBrand' => 'Apple',
        'lastLogo'  => '../assets/images/brands/apple.svg',
        'lastBg'    => '#1D1D1F',
    ],
    [
        'name'      => 'Zainab Bello',
        'email'     => 'zainab.b@example.com',
        'note'      => 'Work Anniversary',
        'lastBrand' => 'Amazon',
        'lastLogo'  => '../assets/images/brands/amazon.svg',
        'lastBg'    => '#FF9900',
    ],
    [
        'name'      => 'Chidi Eze',
        'email'     => 'chidi.eze@example.com',
        'note'      => 'Thank You',
        'lastBrand' => 'Amazon',
        'lastLogo'  => '../assets/images/brands/amazon.svg',
        'lastBg'    => '#FF9900',
    ],
];

$tabParam  = $_GET['tab'] ?? 'list';
$activeTab = $tabParam === 'add' ? 'add' : 'list';
?>
<style>
.nv-sn-av {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 12.5px;
    font-weight: 700;
    flex: none;
    background: rgba(43, 91, 255, 0.12);
    color: #2B5BFF;
}
.nv-gr-email {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 500;
    color: var(--nv-ink);
}
.nv-gr-brand {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-sn-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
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
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-act:hover { background: #FF8A00; color: #FFFFFF; }
.nv-sn-act.is-data { background: rgba(43, 91, 255, 0.12); color: #2B5BFF; }
.nv-sn-act.is-data:hover { background: #2B5BFF; color: #FFFFFF; }
.nv-sn-del {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    color: var(--nv-muted);
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-del:hover { background: var(--nv-bad-soft); color: var(--nv-bad); }

.nv-sn-addgrid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(280px, 1fr);
    gap: var(--nv-gap);
    align-items: start;
}
@media (max-width: 900px) { .nv-sn-addgrid { grid-template-columns: minmax(0, 1fr); } }

.nv-sn-form { display: flex; flex-direction: column; gap: 16px; }
.nv-sn-field label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 6px; }
.nv-sn-input {
    width: 100%;
    height: 46px;
    padding: 0 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    outline: none;
}
.nv-sn-input:focus { border-color: #2B5BFF; background: var(--nv-card); }

.nv-sn-preview {
    border-radius: 22px;
    padding: 24px;
    background:
        radial-gradient(85% 85% at 95% 5%, rgba(255, 138, 0, 0.24) 0%, transparent 60%),
        linear-gradient(145deg, #061B52 0%, #0A2875 100%);
    color: #FFFFFF;
    box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-sn-preview small { display: block; font-size: 12px; color: rgba(255,255,255,0.72); }
.nv-sn-preview b.nv-sn-preview__name { display: block; font-size: 22px; font-weight: 600; margin-top: 4px; letter-spacing: -0.02em; }
.nv-sn-preview__dl {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,0.14);
    font-size: 13px;
}
.nv-sn-preview__dl > div { display: flex; justify-content: space-between; gap: 10px; }
.nv-sn-preview__dl span { color: rgba(255,255,255,0.72); }
.nv-sn-preview__dl b { color: #FFFFFF; font-weight: 600; text-align: right; overflow-wrap: anywhere; }
</style>

<div class="nv-ov" id="nv-gr-page">

    <!-- Top Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Gift recipients sections">
        <button type="button" data-gr-tab="list" role="tab" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
            Saved recipients
            <span class="nv-tabs__badge" id="nv-gr-tcnt"><?= count($nvGiftSeed) ?></span>
        </button>
        <button type="button" data-gr-tab="add" role="tab" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">
            Add recipient
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Saved Recipients -->
    <div id="nv-gr-panel-list" role="tabpanel"<?= $activeTab === 'list' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-gr-q" placeholder="Search name, email, occasion or brand..." autocomplete="off">
                </div>

                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-gr-add-btn" style="height:38px;padding:0 16px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add recipient
                    </button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-gr-table">
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Email address</th>
                            <th>Last gift sent</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-gr-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-gr-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No gift recipients match</b>
                <p>Try clearing your search or add a new email recipient.</p>
                <button type="button" class="nv-link-pill" id="nv-gr-reset" style="margin-top:8px">Show all</button>
            </div>

            <div class="nv-tablefoot" id="nv-gr-foot">
                <span id="nv-gr-info"></span>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Gift cards are delivered directly by email. Values are settled in USD (displayed in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?>; sample <?= nv_fmt_local(25.00) ?> card<?= $nvActiveCur !== 'USD' ? ' / ' . nv_fmt_usd(25.00) : '' ?>).
        </p>
    </div>

    <!-- Tab 2: Add Recipient -->
    <div id="nv-gr-panel-add" role="tabpanel"<?= $activeTab === 'add' ? '' : ' hidden' ?>>
        <div class="nv-sn-addgrid">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:16px">
                    <div>
                        <h2>Add gift recipient</h2>
                        <small>Save an email contact for fast gift card delivery</small>
                    </div>
                </div>

                <form class="nv-sn-form" id="nv-gr-form" novalidate>
                    <div class="nv-sn-field">
                        <label for="nv-grf-name">Recipient name</label>
                        <input type="text" id="nv-grf-name" class="nv-sn-input" placeholder="e.g. Kofi Mensah" required>
                    </div>

                    <div class="nv-sn-field">
                        <label for="nv-grf-email">Email address</label>
                        <input type="email" id="nv-grf-email" class="nv-sn-input" placeholder="e.g. kofi.m@example.com" required>
                    </div>

                    <div class="nv-sn-field">
                        <label for="nv-grf-note">Occasion / Note</label>
                        <input type="text" id="nv-grf-note" class="nv-sn-input" placeholder="e.g. Birthday, Colleague, Thank You">
                    </div>

                    <p id="nv-grf-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

                    <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-grf-cancel" style="height:42px;padding:0 18px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 22px">Save recipient</button>
                    </div>
                </form>
            </section>

            <aside>
                <div class="nv-sn-preview">
                    <small>Gift recipient preview</small>
                    <b class="nv-sn-preview__name" id="nv-grp-name">New recipient</b>
                    <div class="nv-sn-preview__dl">
                        <div><span>Delivery email</span><b id="nv-grp-email" style="font-family:var(--nv-mono)">name@example.com</b></div>
                        <div><span>Occasion / Note</span><b id="nv-grp-note">General gifting</b></div>
                        <div><span>Delivery channel</span><b>Instant email</b></div>
                        <div><span>Status</span><b>Ready for gift cards</b></div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

</div>

<div class="nv-toast" id="nv-gr-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const SEED = <?= json_encode($nvGiftSeed) ?>;
    const STORE_KEY = 'nv_gift_recipients_v1';

    function loadList() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) {}
        return SEED.slice();
    }
    function saveList(items) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(items)); } catch (e) {}
    }

    let list = loadList();

    const pList = document.getElementById('nv-gr-panel-list');
    const pAdd = document.getElementById('nv-gr-panel-add');
    const tabBtns = Array.from(document.querySelectorAll('[data-gr-tab]'));
    const tCnt = document.getElementById('nv-gr-tcnt');

    function switchTab(t) {
        const isAdd = t === 'add';
        pList.hidden = isAdd;
        pAdd.hidden = !isAdd;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.grTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isAdd) u.searchParams.set('tab', 'add'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        if (isAdd) setTimeout(() => document.getElementById('nv-grf-name').focus(), 40);
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.grTab)));

    const tbody = document.getElementById('nv-gr-tbody');
    const qInput = document.getElementById('nv-gr-q');
    const tableEl = document.getElementById('nv-gr-table');
    const emptyEl = document.getElementById('nv-gr-empty');
    const footEl = document.getElementById('nv-gr-foot');
    const infoEl = document.getElementById('nv-gr-info');
    const toast = document.getElementById('nv-gr-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }
    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function initials(name) {
        const parts = String(name || 'U').trim().split(/\s+/);
        return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
    }

    function renderTable() {
        tCnt.textContent = String(list.length);
        const q = (qInput.value || '').trim().toLowerCase();
        const filtered = list.filter((r) => {
            const hay = `${r.name} ${r.email} ${r.note || ''} ${r.lastBrand || ''}`.toLowerCase();
            return !q || hay.includes(q);
        });

        tbody.innerHTML = '';
        filtered.forEach((r) => {
            const brandHtml = r.lastBrand
                ? `<span class="nv-gr-brand">
                        <span class="nv-brand-sq" style="width:30px;height:30px;border-radius:9px;background:${esc(r.lastBg || '#151515')}" aria-hidden="true">
                            <img src="${esc(r.lastLogo)}" alt="${esc(r.lastBrand)}" style="width:16px;height:16px">
                        </span>
                        <span>${esc(r.lastBrand)}</span>
                   </span>`
                : `<span style="font-size:12.5px;color:var(--nv-muted)">No gifts yet</span>`;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-sn-av" aria-hidden="true">${esc(initials(r.name))}</span>
                        <div class="nv-ord-copy">
                            <b>${esc(r.name)}</b>
                            ${r.note ? `<span>${esc(r.note)}</span>` : ''}
                        </div>
                    </div>
                </td>
                <td data-hide-phone><span class="nv-gr-email">${esc(r.email)}</span></td>
                <td data-hide-phone>${brandHtml}</td>
                <td class="is-right">
                    <div class="nv-sn-actions">
                        <a href="index.php?page=marketplace&cat=gift-cards" class="nv-sn-act">Send gift</a>
                        <a href="index.php?page=giftcards" class="nv-sn-act is-data">History</a>
                        <button type="button" class="nv-sn-del" aria-label="Remove ${esc(r.name)}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                        </button>
                    </div>
                </td>
            `;
            tr.querySelector('.nv-sn-del').addEventListener('click', () => {
                list = list.filter((x) => x.email.toLowerCase() !== r.email.toLowerCase());
                saveList(list);
                if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                    window.nvCustomerApi.dispatch('gifts.delete_recipient', { email: r.email, name: r.name });
                }
                renderTable();
                showToast(`Removed ${r.name}`);
            });
            tbody.appendChild(tr);
        });

        const has = filtered.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> saved recipients`;
    }

    qInput.addEventListener('input', renderTable);
    document.getElementById('nv-gr-reset').addEventListener('click', () => {
        qInput.value = '';
        renderTable();
    });

    /* Add Recipient Form + Live Preview */
    const fName = document.getElementById('nv-grf-name');
    const fEmail = document.getElementById('nv-grf-email');
    const fNote = document.getElementById('nv-grf-note');
    const fErr = document.getElementById('nv-grf-err');

    const pName = document.getElementById('nv-grp-name');
    const pEmail = document.getElementById('nv-grp-email');
    const pNote = document.getElementById('nv-grp-note');

    function updatePreview() {
        pName.textContent = fName.value.trim() || 'New recipient';
        pEmail.textContent = fEmail.value.trim() || 'name@example.com';
        pNote.textContent = fNote.value.trim() || 'General gifting';
    }

    fName.addEventListener('input', updatePreview);
    fEmail.addEventListener('input', updatePreview);
    fNote.addEventListener('input', updatePreview);

    document.getElementById('nv-gr-add-btn').addEventListener('click', () => switchTab('add'));
    document.getElementById('nv-grf-cancel').addEventListener('click', () => switchTab('list'));

    const emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    document.getElementById('nv-gr-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = fName.value.trim();
        const email = fEmail.value.trim().toLowerCase();
        const note = fNote.value.trim();

        if (name.length < 2) {
            fErr.textContent = 'Enter a recipient name.';
            fErr.hidden = false;
            fName.focus();
            return;
        }
        if (!emailRx.test(email)) {
            fErr.textContent = 'Enter a valid email address.';
            fErr.hidden = false;
            fEmail.focus();
            return;
        }
        fErr.hidden = true;

        const existing = list.find((x) => x.email.toLowerCase() === email);
        const entry = {
            name,
            email,
            note,
            lastBrand: existing?.lastBrand || '',
            lastLogo: existing?.lastLogo || '',
            lastBg: existing?.lastBg || '',
        };
        list = [entry, ...list.filter((x) => x.email.toLowerCase() !== email)];
        saveList(list);
        if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
            window.nvCustomerApi.dispatch('gifts.add_recipient', { name, email, note });
        }
        qInput.value = '';
        fName.value = '';
        fEmail.value = '';
        fNote.value = '';
        renderTable();
        updatePreview();
        switchTab('list');
        showToast(`Saved ${name} to gift recipients`);
    });

    updatePreview();
    renderTable();
})();
</script>
