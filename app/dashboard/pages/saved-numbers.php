<?php

declare(strict_types=1);
/**
 * Saved Phone Numbers (app/dashboard/pages/saved-numbers.php)
 * 100% synced with Airtime & Mobile Data via nv_saved_beneficiaries_v1 in localStorage.
 * Tostra .nv-tabs:
 * - Tab 1: "Saved recipients" (search, country filter pills, flush table with flag & real carrier logo)
 * - Tab 2: "Add recipient" (dedicated page form so Country Picker modal opens cleanly on top)
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/recharge-target.php';

$snCountries = [];
foreach ($nvRtMarkets as $cc => $meta) {
    $snCountries[$cc] = [
        'name' => $meta['name'],
        'dial' => $meta['dial'],
        'flag' => $meta['flag'],
        'ops'  => $meta['ops'],
    ];
}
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
.nv-sn-phone {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-sn-phone img {
    width: 20px;
    height: 15px;
    border-radius: 3px;
    object-fit: cover;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
}
.nv-sn-net {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-sn-net__ico {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    flex: none;
    font-size: 10.5px;
    font-weight: 700;
    color: #151515;
}
.nv-sn-net__ico img { width: 20px; height: 20px; object-fit: contain; }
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
.nv-sn-input, .nv-sn-select {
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
.nv-sn-input:focus, .nv-sn-select:focus { border-color: #2B5BFF; background: var(--nv-card); }

.nv-sn-ops {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-sn-op {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 40px;
    padding: 0 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-sn-op:hover { border-color: rgba(43, 91, 255, 0.45); }
.nv-sn-op.is-active { border-color: #2B5BFF; background: rgba(43, 91, 255, 0.08); color: #2B5BFF; }
.nv-sn-op img { width: 18px; height: 18px; object-fit: contain; }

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

<div class="nv-ov" id="nv-sn-page">

    <!-- Top Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Saved numbers sections">
        <button type="button" data-sn-tab="list" role="tab" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
            Saved recipients
            <span class="nv-tabs__badge" id="nv-sn-tcnt"><?= count($nvRtSaved) ?></span>
        </button>
        <button type="button" data-sn-tab="add" role="tab" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">
            Add recipient
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Saved Recipients Table -->
    <div id="nv-sn-panel-list" role="tabpanel"<?= $activeTab === 'list' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-sn-q" placeholder="Search beneficiary, phone or network..." autocomplete="off">
                </div>

                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sn-add-btn" style="height:38px;padding:0 16px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add recipient
                    </button>
                </div>
            </div>

            <div class="nv-ord-pills" id="nv-sn-pills" role="tablist" aria-label="Country filter"></div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-sn-table">
                    <thead>
                        <tr>
                            <th>Beneficiary</th>
                            <th>Phone number</th>
                            <th>Network</th>
                            <th class="is-right">Quick top-up</th>
                        </tr>
                    </thead>
                    <tbody id="nv-sn-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-sn-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No saved numbers match</b>
                <p>Try clearing your search or add a new recipient.</p>
                <button type="button" class="nv-link-pill" id="nv-sn-reset" style="margin-top:8px">Show all</button>
            </div>

            <div class="nv-tablefoot" id="nv-sn-foot">
                <span id="nv-sn-info"></span>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Synced automatically across <b>Airtime</b>, <b>Mobile Data</b>, and <b>Scheduled Recharge</b>.
        </p>
    </div>

    <!-- Tab 2: Add Recipient Page (No stacked modal conflict with Country Picker) -->
    <div id="nv-sn-panel-add" role="tabpanel"<?= $activeTab === 'add' ? '' : ' hidden' ?>>
        <div class="nv-sn-addgrid">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:16px">
                    <div>
                        <h2>Add new recipient</h2>
                        <small>Save once and use across Airtime, Mobile Data, and Scheduled Recharge</small>
                    </div>
                </div>

                <form class="nv-sn-form" id="nv-sn-form" novalidate>
                    <div class="nv-sn-field">
                        <label for="nv-snf-name">Beneficiary name</label>
                        <input type="text" id="nv-snf-name" class="nv-sn-input" placeholder="e.g. Mom, Office Line, Kofi" required>
                    </div>

                    <div class="nv-sn-field">
                        <div class="nv-rt-lbl"><span>Phone number</span><span class="nv-rt-country-hint" id="nv-snf-cname">Nigeria</span></div>
                        <div class="nv-rt-phonewrap" style="height:46px">
                            <button type="button" class="nv-rt-ccbtn" id="nv-snf-ccbtn" aria-label="Choose country">
                                <img src="../../assets/img/flags/ng.svg" alt="" id="nv-snf-flag">
                                <span id="nv-snf-dial">+234</span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>
                            <input type="tel" id="nv-snf-phone" class="nv-rt-phoneinput" placeholder="803 551 0912" required>
                        </div>
                    </div>

                    <div class="nv-sn-field">
                        <label>Network provider</label>
                        <div class="nv-sn-ops" id="nv-snf-ops"></div>
                    </div>

                    <p id="nv-snf-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

                    <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-snf-cancel" style="height:42px;padding:0 18px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 22px">Save recipient</button>
                    </div>
                </form>
            </section>

            <aside>
                <div class="nv-sn-preview">
                    <small>Recipient preview</small>
                    <b class="nv-sn-preview__name" id="nv-snp-name">New recipient</b>
                    <div class="nv-sn-preview__dl">
                        <div><span>Country</span><b id="nv-snp-country">Nigeria</b></div>
                        <div><span>Phone</span><b id="nv-snp-phone" style="font-family:var(--nv-mono)">+234 ...</b></div>
                        <div><span>Network</span><b id="nv-snp-op">MTN Nigeria</b></div>
                        <div><span>Syncs to</span><b>Airtime, Data &amp; Schedules</b></div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

</div>

<div class="nv-toast" id="nv-sn-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const MARKETS = <?= json_encode($snCountries) ?>;
    const SEED = <?= json_encode($nvRtSaved) ?>;
    const STORE_KEY = 'nv_saved_beneficiaries_v1';

    function loadList() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const p = JSON.parse(raw);
                if (Array.isArray(p) && p.length) return p;
            }
        } catch (e) {}
        return SEED.slice();
    }
    function saveList(list) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    let list = loadList();
    let curCcFilter = 'all';

    const pList = document.getElementById('nv-sn-panel-list');
    const pAdd = document.getElementById('nv-sn-panel-add');
    const tabBtns = Array.from(document.querySelectorAll('[data-sn-tab]'));
    const tCnt = document.getElementById('nv-sn-tcnt');

    function switchTab(t) {
        const isAdd = t === 'add';
        pList.hidden = isAdd;
        pAdd.hidden = !isAdd;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.snTab === t ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isAdd) u.searchParams.set('tab', 'add'); else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        if (isAdd) setTimeout(() => document.getElementById('nv-snf-name').focus(), 40);
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.snTab)));

    const tbody = document.getElementById('nv-sn-tbody');
    const qInput = document.getElementById('nv-sn-q');
    const pillsEl = document.getElementById('nv-sn-pills');
    const tableEl = document.getElementById('nv-sn-table');
    const emptyEl = document.getElementById('nv-sn-empty');
    const footEl = document.getElementById('nv-sn-foot');
    const infoEl = document.getElementById('nv-sn-info');
    const toast = document.getElementById('nv-sn-toast');
    let toastTimer;

    const showToast = (m) => {
        toast.textContent = m;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    };
    const initials = (name) => {
        const parts = String(name || 'U').trim().split(/\s+/);
        return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
    };

    function renderPills() {
        const counts = { all: list.length };
        list.forEach((s) => { counts[s.cc] = (counts[s.cc] || 0) + 1; });
        tCnt.textContent = String(list.length);
        pillsEl.innerHTML = '';
        const keys = ['all', ...Object.keys(counts).filter((k) => k !== 'all')];
        keys.forEach((k) => {
            const lbl = k === 'all' ? 'All' : (MARKETS[k]?.name || k);
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-mkt-tab' + (curCcFilter === k ? ' is-active' : '');
            b.innerHTML = `${lbl} <span>${counts[k]}</span>`;
            b.addEventListener('click', () => {
                curCcFilter = k;
                renderPills();
                renderTable();
            });
            pillsEl.appendChild(b);
        });
    }

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        const filtered = list.filter((s) => {
            const m = MARKETS[s.cc] || {};
            const hay = `${s.name} ${m.dial || ''} ${s.phone} ${s.op} ${m.name || ''}`.toLowerCase();
            return (curCcFilter === 'all' || s.cc === curCcFilter) && (!q || hay.includes(q));
        });

        tbody.innerHTML = '';
        filtered.forEach((s) => {
            const m = MARKETS[s.cc] || { name: s.cc, dial: '', flag: '', ops: [] };
            const opObj = (m.ops || []).find((o) => o.name === s.op) || m.ops?.[0] || { color: '#2B5BFF', logo: '', mono: 'NT' };
            const ico = opObj.logo ? `<img src="${opObj.logo}" alt="">` : `<span>${opObj.mono || 'NT'}</span>`;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-sn-av" aria-hidden="true">${initials(s.name)}</span>
                        <div class="nv-ord-copy"><b>${s.name}</b></div>
                    </div>
                </td>
                <td>
                    <span class="nv-sn-phone">
                        ${m.flag ? `<img src="${m.flag}" alt="">` : ''}
                        <span>${m.dial} ${s.phone}</span>
                    </span>
                </td>
                <td>
                    <span class="nv-sn-net">
                        <span class="nv-sn-net__ico" style="background:${opObj.color}22;border:1px solid ${opObj.color}44">${ico}</span>
                        <span>${s.op || 'Mobile'}</span>
                    </span>
                </td>
                <td class="is-right">
                    <div class="nv-sn-actions">
                        <a href="index.php?page=airtime&country=${encodeURIComponent(s.cc)}&phone=${encodeURIComponent(s.phone)}" class="nv-sn-act">Airtime</a>
                        <a href="index.php?page=mobile-data&country=${encodeURIComponent(s.cc)}&phone=${encodeURIComponent(s.phone)}" class="nv-sn-act is-data">Data</a>
                        <button type="button" class="nv-sn-del" aria-label="Remove ${s.name}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                        </button>
                    </div>
                </td>
            `;
            tr.querySelector('.nv-sn-del').addEventListener('click', () => {
                list = list.filter((x) => !(x.cc === s.cc && x.phone === s.phone));
                saveList(list);
                if (window.nvCustomerApi) {
                    window.nvCustomerApi.dispatch('recharge.delete_number', { cc: s.cc, phone: s.phone, name: s.name }).catch(() => {});
                }
                renderPills();
                renderTable();
                showToast(`Removed ${s.name}`);
            });
            tbody.appendChild(tr);
        });

        const has = filtered.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> saved numbers`;
    }

    qInput.addEventListener('input', renderTable);
    document.getElementById('nv-sn-reset').addEventListener('click', () => {
        qInput.value = '';
        curCcFilter = 'all';
        renderPills();
        renderTable();
    });

    /* Add Recipient Tab Logic */
    const fName = document.getElementById('nv-snf-name');
    const fCcBtn = document.getElementById('nv-snf-ccbtn');
    const fFlag = document.getElementById('nv-snf-flag');
    const fDial = document.getElementById('nv-snf-dial');
    const fCname = document.getElementById('nv-snf-cname');
    const fPhone = document.getElementById('nv-snf-phone');
    const fOps = document.getElementById('nv-snf-ops');
    const fErr = document.getElementById('nv-snf-err');

    const pName = document.getElementById('nv-snp-name');
    const pCountry = document.getElementById('nv-snp-country');
    const pPhone = document.getElementById('nv-snp-phone');
    const pOp = document.getElementById('nv-snp-op');

    let formCc = 'NG';
    let formOp = '';

    function updatePreview() {
        const m = MARKETS[formCc] || MARKETS.NG;
        const digits = fPhone.value.trim();
        pName.textContent = fName.value.trim() || 'New recipient';
        pCountry.textContent = m.name;
        pPhone.textContent = `${m.dial} ${digits || '...'}`;
        pOp.textContent = formOp || 'Mobile';
    }

    function setFormCountry(cc) {
        formCc = MARKETS[cc] ? cc : 'NG';
        const m = MARKETS[formCc];
        fFlag.src = m.flag;
        fDial.textContent = m.dial;
        fCname.textContent = m.name;
        fOps.innerHTML = '';
        const ops = m.ops || [];
        formOp = ops[0]?.name || 'Mobile';
        ops.forEach((o, idx) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-sn-op' + (idx === 0 ? ' is-active' : '');
            const ico = o.logo ? `<img src="${o.logo}" alt="">` : `<span style="font-size:11px;font-weight:700">${o.mono || 'NT'}</span>`;
            b.innerHTML = `${ico}<span>${o.name}</span>`;
            b.addEventListener('click', () => {
                formOp = o.name;
                fOps.querySelectorAll('.nv-sn-op').forEach((x) => x.classList.toggle('is-active', x === b));
                updatePreview();
            });
            fOps.appendChild(b);
        });
        updatePreview();
    }

    fCcBtn.addEventListener('click', () => {
        window.nvOpenCountryModal(formCc, (picked) => setFormCountry(picked.code), Object.keys(MARKETS));
    });
    fName.addEventListener('input', updatePreview);
    fPhone.addEventListener('input', updatePreview);

    document.getElementById('nv-sn-add-btn').addEventListener('click', () => switchTab('add'));
    document.getElementById('nv-snf-cancel').addEventListener('click', () => switchTab('list'));

    document.getElementById('nv-sn-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = fName.value.trim();
        const digits = fPhone.value.replace(/\D+/g, '');
        if (name.length < 2) { fErr.textContent = 'Enter a beneficiary name.'; fErr.hidden = false; fName.focus(); return; }
        if (digits.length < 7) { fErr.textContent = 'Enter a valid phone number.'; fErr.hidden = false; fPhone.focus(); return; }
        fErr.hidden = true;
        const entry = { name, cc: formCc, phone: digits, op: formOp || 'Mobile' };
        list = [entry, ...list.filter((x) => !(x.cc === formCc && x.phone === digits))];
        saveList(list);
        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('recharge.save_number', entry).catch(() => {});
        }
        curCcFilter = 'all';
        qInput.value = '';
        fName.value = '';
        fPhone.value = '';
        renderPills();
        renderTable();
        updatePreview();
        switchTab('list');
        showToast(`Saved ${name} to recipients`);
    });

    setFormCountry('NG');
    renderPills();
    renderTable();
})();
</script>
