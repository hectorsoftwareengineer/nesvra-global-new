<?php

declare(strict_types=1);
/**
 * Passenger Profiles (app/dashboard/pages/passengers.php)
 * Synced with flights.php and hotels.php via nv_passengers_v1 in localStorage.
 * Tostra .nv-tabs:
 * - Tab 1: "Saved travellers" (search, flush table with initials, passport, nationality flag, expiry pill)
 * - Tab 2: "Add traveller" (2-column grid + Deep Navy live preview card, no stacked modal conflict)
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/travel-data.php';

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
.nv-px-nat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-px-nat img {
    width: 20px;
    height: 15px;
    border-radius: 3px;
    object-fit: cover;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
}
.nv-px-exp {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-sn-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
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
.nv-px-row2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
@media (max-width: 600px) { .nv-px-row2 { grid-template-columns: minmax(0, 1fr); } }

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
.nv-sn-preview__dl b { color: #FFFFFF; font-weight: 600; text-align: right; }
</style>

<div class="nv-ov" id="nv-px-page">

    <!-- Top Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Passenger profile sections">
        <button type="button" data-px-tab="list" role="tab" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
            Saved travellers
            <span class="nv-tabs__badge" id="nv-px-tcnt"><?= count($nvPassengersSeed) ?></span>
        </button>
        <button type="button" data-px-tab="add" role="tab" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">
            Add traveller
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Saved Travellers -->
    <div id="nv-px-panel-list" role="tabpanel"<?= $activeTab === 'list' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-px-q" placeholder="Search name, email, passport or country..." autocomplete="off">
                </div>

                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-px-add-btn" style="height:38px;padding:0 16px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add traveller
                    </button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-px-table">
                    <thead>
                        <tr>
                            <th>Traveller</th>
                            <th>Passport number</th>
                            <th>Nationality</th>
                            <th>Passport expiry</th>
                            <th class="is-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-px-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-px-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No saved travellers match</b>
                <p>Try clearing your search or add a new traveller profile.</p>
                <button type="button" class="nv-link-pill" id="nv-px-reset" style="margin-top:8px">Show all</button>
            </div>

            <div class="nv-tablefoot" id="nv-px-foot">
                <span id="nv-px-info"></span>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Synced automatically across <b>Flights</b> and <b>Hotels</b>. Display currency: <b><?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?></b> (<?= htmlspecialchars(nv_fmt_local(1.00), ENT_QUOTES, 'UTF-8') ?> per <?= htmlspecialchars(nv_fmt_usd(1.00), ENT_QUOTES, 'UTF-8') ?>).
        </p>
    </div>

    <!-- Tab 2: Add Traveller -->
    <div id="nv-px-panel-add" role="tabpanel"<?= $activeTab === 'add' ? '' : ' hidden' ?>>
        <div class="nv-sn-addgrid">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:16px">
                    <div>
                        <h2>Add traveller profile</h2>
                        <small>Save passenger details once for faster flight and hotel checkouts</small>
                    </div>
                </div>

                <form class="nv-sn-form" id="nv-px-form" novalidate>
                    <div class="nv-px-row2">
                        <div class="nv-sn-field">
                            <label for="nv-pxf-first">First name</label>
                            <input type="text" id="nv-pxf-first" class="nv-sn-input" placeholder="e.g. Ada" required>
                        </div>
                        <div class="nv-sn-field">
                            <label for="nv-pxf-last">Last name</label>
                            <input type="text" id="nv-pxf-last" class="nv-sn-input" placeholder="e.g. Okafor" required>
                        </div>
                    </div>

                    <div class="nv-px-row2">
                        <div class="nv-sn-field">
                            <label for="nv-pxf-dob">Date of birth</label>
                            <input type="date" id="nv-pxf-dob" class="nv-sn-input" required>
                        </div>
                        <div class="nv-sn-field">
                            <label>Nationality</label>
                            <button type="button" class="nv-cm-trigger" id="nv-pxf-ccbtn" aria-label="Choose nationality">
                                <img src="../../assets/img/flags/ng.svg" alt="" class="nv-cm-flag" id="nv-pxf-flag">
                                <span class="nv-cm-trigger__name" id="nv-pxf-cname">Nigeria</span>
                                <span class="nv-cm-trigger__dial" id="nv-pxf-ccode">NG</span>
                            </button>
                        </div>
                    </div>

                    <div class="nv-px-row2">
                        <div class="nv-sn-field">
                            <label for="nv-pxf-passport">Passport number</label>
                            <input type="text" id="nv-pxf-passport" class="nv-sn-input" placeholder="e.g. A09482711" required>
                        </div>
                        <div class="nv-sn-field">
                            <label for="nv-pxf-expiry">Passport expiry</label>
                            <input type="date" id="nv-pxf-expiry" class="nv-sn-input" required>
                        </div>
                    </div>

                    <div class="nv-sn-field">
                        <label for="nv-pxf-email">Email address</label>
                        <input type="email" id="nv-pxf-email" class="nv-sn-input" placeholder="traveller@example.com" required>
                    </div>

                    <p id="nv-pxf-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

                    <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pxf-cancel" style="height:42px;padding:0 18px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 22px">Save traveller</button>
                    </div>
                </form>
            </section>

            <aside>
                <div class="nv-sn-preview">
                    <small>Traveller preview</small>
                    <b class="nv-sn-preview__name" id="nv-pxp-name">New traveller</b>
                    <div class="nv-sn-preview__dl">
                        <div><span>Nationality</span><b id="nv-pxp-country">Nigeria</b></div>
                        <div><span>Date of birth</span><b id="nv-pxp-dob">Not set</b></div>
                        <div><span>Passport</span><b id="nv-pxp-passport" style="font-family:var(--nv-mono)">Not set</b></div>
                        <div><span>Expiry</span><b id="nv-pxp-expiry">Not set</b></div>
                        <div><span>Email</span><b id="nv-pxp-email">Not set</b></div>
                        <div><span>Syncs to</span><b>Flights &amp; Hotels</b></div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

</div>

<div class="nv-toast" id="nv-px-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const STORE_KEY = 'nv_passengers_v1';
    const SEED = <?= json_encode($nvPassengersSeed) ?>;

    function loadList() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
        } catch (e) {}
        return SEED.slice();
    }

    function saveList(list) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    function esc(s) {
        return String(s ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function initials(first, last) {
        const a = String(first || '').trim()[0] || '';
        const b = String(last || '').trim()[0] || '';
        return (a + b).toUpperCase() || 'TR';
    }

    function flagPath(cc) {
        const low = String(cc || '').trim().toLowerCase();
        if (!low) return '';
        const map = window.nvCountriesMap || {};
        const entry = map[String(cc || '').toUpperCase()];
        if (entry && entry.flag) return entry.flag;
        return '../../assets/img/flags/' + low + '.svg';
    }

    function expiryMeta(iso) {
        if (!iso) return { text: 'TBD', pillClass: 'is-warn', pillText: 'Check date' };
        const exp = new Date(iso + 'T00:00:00');
        if (Number.isNaN(exp.getTime())) return { text: iso, pillClass: 'is-warn', pillText: 'Check date' };
        const now = new Date();
        now.setHours(0, 0, 0, 0);
        const days = Math.ceil((exp.getTime() - now.getTime()) / 86400000);
        const fmt = exp.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        if (days <= 180) {
            return {
                text: fmt,
                pillClass: 'is-warn',
                pillText: days < 0 ? 'Expired' : 'Expiring soon',
            };
        }
        return { text: fmt, pillClass: 'is-good', pillText: 'Valid' };
    }

    let list = loadList();

    const pList = document.getElementById('nv-px-panel-list');
    const pAdd = document.getElementById('nv-px-panel-add');
    const tabBtns = Array.from(document.querySelectorAll('[data-px-tab]'));
    const tCnt = document.getElementById('nv-px-tcnt');

    function switchTab(t) {
        const isAdd = t === 'add';
        pList.hidden = isAdd;
        pAdd.hidden = !isAdd;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.pxTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isAdd) u.searchParams.set('tab', 'add'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        if (isAdd) setTimeout(() => document.getElementById('nv-pxf-first').focus(), 40);
    }

    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.pxTab)));

    const qInput = document.getElementById('nv-px-q');
    const tbody = document.getElementById('nv-px-tbody');
    const tableEl = document.getElementById('nv-px-table');
    const emptyEl = document.getElementById('nv-px-empty');
    const footEl = document.getElementById('nv-px-foot');
    const infoEl = document.getElementById('nv-px-info');
    const toast = document.getElementById('nv-px-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    function renderTable() {
        tCnt.textContent = String(list.length);
        const q = (qInput.value || '').trim().toLowerCase();
        const filtered = list.filter((p) => {
            const hay = `${p.first} ${p.last} ${p.email} ${p.passport} ${p.nationality} ${p.cc}`.toLowerCase();
            return !q || hay.includes(q);
        });

        tbody.innerHTML = '';
        filtered.forEach((p) => {
            const fullName = `${p.first} ${p.last}`.trim();
            const fPath = flagPath(p.cc);
            const exp = expiryMeta(p.expiry);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-sn-av" aria-hidden="true">${esc(initials(p.first, p.last))}</span>
                        <div class="nv-ord-copy">
                            <b>${esc(fullName)}</b>
                            <small style="color:var(--nv-muted)">${esc(p.email)}</small>
                        </div>
                    </div>
                </td>
                <td><span class="nv-mono">${esc(p.passport)}</span></td>
                <td>
                    <span class="nv-px-nat">
                        ${fPath ? `<img src="${esc(fPath)}" alt="">` : ''}
                        <span>${esc(p.nationality || p.cc)}</span>
                    </span>
                </td>
                <td>
                    <div class="nv-px-exp">
                        <span>${esc(exp.text)}</span>
                        <span class="nv-pill ${exp.pillClass}">${esc(exp.pillText)}</span>
                    </div>
                </td>
                <td class="is-right">
                    <div class="nv-sn-actions">
                        <a href="index.php?page=flights" class="nv-sn-act">Book flight</a>
                        <button type="button" class="nv-sn-del" aria-label="Remove ${esc(fullName)}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                        </button>
                    </div>
                </td>
            `;
            tr.querySelector('.nv-sn-del').addEventListener('click', () => {
                list = list.filter((x) => x.id !== p.id);
                saveList(list);
                if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                    window.nvCustomerApi.dispatch('travel.delete_passenger', {
                        id: p.id,
                        name: fullName,
                        passport: p.passport || '',
                    });
                }
                renderTable();
                showToast(`Removed ${fullName}`);
            });
            tbody.appendChild(tr);
        });

        const has = filtered.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> saved travellers`;
    }

    qInput.addEventListener('input', renderTable);
    document.getElementById('nv-px-reset').addEventListener('click', () => {
        qInput.value = '';
        renderTable();
    });

    /* Add Traveller Form & Preview */
    const fFirst = document.getElementById('nv-pxf-first');
    const fLast = document.getElementById('nv-pxf-last');
    const fDob = document.getElementById('nv-pxf-dob');
    const fCcBtn = document.getElementById('nv-pxf-ccbtn');
    const fFlag = document.getElementById('nv-pxf-flag');
    const fCname = document.getElementById('nv-pxf-cname');
    const fCcode = document.getElementById('nv-pxf-ccode');
    const fPassport = document.getElementById('nv-pxf-passport');
    const fExpiry = document.getElementById('nv-pxf-expiry');
    const fEmail = document.getElementById('nv-pxf-email');
    const fErr = document.getElementById('nv-pxf-err');

    const pName = document.getElementById('nv-pxp-name');
    const pCountry = document.getElementById('nv-pxp-country');
    const pDob = document.getElementById('nv-pxp-dob');
    const pPassport = document.getElementById('nv-pxp-passport');
    const pExpiry = document.getElementById('nv-pxp-expiry');
    const pEmail = document.getElementById('nv-pxp-email');

    let formCc = 'NG';
    let formCountryName = 'Nigeria';

    function setNationality(countryObj) {
        if (!countryObj) return;
        formCc = countryObj.code || 'NG';
        formCountryName = countryObj.name || formCc;
        if (countryObj.flag) {
            fFlag.src = countryObj.flag;
            fFlag.style.display = '';
        } else {
            fFlag.style.display = 'none';
        }
        fCname.textContent = formCountryName;
        fCcode.textContent = formCc;
        updatePreview();
    }

    function updatePreview() {
        const full = `${fFirst.value.trim()} ${fLast.value.trim()}`.trim();
        pName.textContent = full || 'New traveller';
        pCountry.textContent = formCountryName;
        pDob.textContent = fDob.value || 'Not set';
        pPassport.textContent = fPassport.value.trim().toUpperCase() || 'Not set';
        pExpiry.textContent = fExpiry.value || 'Not set';
        pEmail.textContent = fEmail.value.trim() || 'Not set';
    }

    fCcBtn.addEventListener('click', () => {
        if (typeof window.nvOpenCountryModal === 'function') {
            window.nvOpenCountryModal(formCc, setNationality);
        }
    });

    [fFirst, fLast, fDob, fPassport, fExpiry, fEmail].forEach((el) => {
        el.addEventListener('input', updatePreview);
    });

    document.getElementById('nv-px-add-btn').addEventListener('click', () => switchTab('add'));
    document.getElementById('nv-pxf-cancel').addEventListener('click', () => switchTab('list'));

    document.getElementById('nv-px-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const first = fFirst.value.trim();
        const last = fLast.value.trim();
        const dob = fDob.value;
        const passport = fPassport.value.trim().toUpperCase();
        const expiry = fExpiry.value;
        const email = fEmail.value.trim();

        if (first.length < 2) { fErr.textContent = 'Enter a valid first name.'; fErr.hidden = false; fFirst.focus(); return; }
        if (last.length < 2) { fErr.textContent = 'Enter a valid last name.'; fErr.hidden = false; fLast.focus(); return; }
        if (!dob) { fErr.textContent = 'Select a date of birth.'; fErr.hidden = false; fDob.focus(); return; }
        if (passport.length < 5) { fErr.textContent = 'Enter a valid passport number.'; fErr.hidden = false; fPassport.focus(); return; }
        if (!expiry) { fErr.textContent = 'Select the passport expiry date.'; fErr.hidden = false; fExpiry.focus(); return; }
        if (!email || !email.includes('@')) { fErr.textContent = 'Enter a valid email address.'; fErr.hidden = false; fEmail.focus(); return; }

        fErr.hidden = true;
        const entry = {
            id: 'PAX-' + String(Date.now()).slice(-4),
            first,
            last,
            dob,
            cc: formCc,
            nationality: formCountryName,
            passport,
            expiry,
            email,
        };

        list = [entry, ...list.filter((x) => x.passport !== passport)];
        saveList(list);
        if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
            window.nvCustomerApi.dispatch('travel.save_passenger', entry);
        }
        qInput.value = '';
        e.target.reset();
        updatePreview();
        renderTable();
        switchTab('list');
        showToast(`Saved ${first} ${last} to travellers`);
    });

    if (window.nvCountriesMap && window.nvCountriesMap.NG) {
        setNationality(window.nvCountriesMap.NG);
    } else {
        updatePreview();
    }
    renderTable();
})();
</script>
