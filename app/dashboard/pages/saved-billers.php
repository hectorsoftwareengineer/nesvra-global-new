<?php

declare(strict_types=1);
/**
 * Saved Billers (app/dashboard/pages/saved-billers.php)
 * Synced with Pay a Bill via nv_saved_billers_v1 in localStorage.
 * Tostra .nv-tabs: "Saved billers" (with count badge) | "Add biller" (?tab=add supported).
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/bills-data.php';

$tabParam  = $_GET['tab'] ?? 'list';
$activeTab = $tabParam === 'add' ? 'add' : 'list';
$sampleAmt = nv_fmt_local(25.00);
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
.nv-sb-prov {
	display: inline-flex;
	align-items: center;
	gap: 9px;
	font-size: 13px;
	font-weight: 600;
	color: var(--nv-ink);
}
.nv-sb-prov img {
	width: 20px;
	height: 15px;
	border-radius: 3px;
	object-fit: cover;
	box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
	flex: none;
}
.nv-sb-mono {
	display: grid;
	place-items: center;
	width: 26px;
	height: 26px;
	border-radius: 8px;
	font-family: var(--nv-mono);
	font-size: 10.5px;
	font-weight: 700;
	color: #FFFFFF;
	flex: none;
}
.nv-sn-actions {
	display: inline-flex;
	align-items: center;
	justify-content: flex-end;
	flex-wrap: nowrap;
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
	white-space: nowrap;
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

<div class="nv-ov" id="nv-sb-page">

	<!-- Top Tostra Underline Tabs -->
	<div class="nv-tabs" role="tablist" aria-label="Saved billers sections">
		<button type="button" data-sb-tab="list" role="tab" aria-selected="<?= $activeTab === 'list' ? 'true' : 'false' ?>">
			Saved billers
			<span class="nv-tabs__badge" id="nv-sb-tcnt"><?= count($nvSavedBillersSeed) ?></span>
		</button>
		<button type="button" data-sb-tab="add" role="tab" aria-selected="<?= $activeTab === 'add' ? 'true' : 'false' ?>">
			Add biller
		</button>
		<span class="nv-tabs__line" aria-hidden="true"></span>
	</div>

	<!-- Tab 1: Saved Billers Table -->
	<div id="nv-sb-panel-list" role="tabpanel"<?= $activeTab === 'list' ? '' : ' hidden' ?>>
		<section class="nv-card nv-card--flush">
			<div class="nv-tablehead">
				<div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
					<input type="search" id="nv-sb-q" placeholder="Search nickname, customer, provider or meter..." autocomplete="off">
				</div>
				<div class="nv-tablehead__right">
					<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sb-add-btn" style="height:38px;padding:0 16px">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
						Add biller
					</button>
				</div>
			</div>

			<div class="nv-ord-pills" id="nv-sb-pills" role="tablist" aria-label="Category filter"></div>

			<div class="nv-table-wrap">
				<table class="nv-table nv-table--cards" id="nv-sb-table">
					<thead>
						<tr>
							<th>Label &amp; customer</th>
							<th>Provider</th>
							<th>Category</th>
							<th>Meter / Smartcard</th>
							<th class="is-right">Actions</th>
						</tr>
					</thead>
					<tbody id="nv-sb-tbody"></tbody>
				</table>
			</div>

			<div class="nv-empty" id="nv-sb-empty" hidden>
				<span class="nv-empty__icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				</span>
				<b>No saved billers match</b>
				<p>Try clearing your search or add a new biller.</p>
				<button type="button" class="nv-link-pill" id="nv-sb-reset" style="margin-top:8px">Show all</button>
			</div>

			<div class="nv-tablefoot" id="nv-sb-foot">
				<span id="nv-sb-info"></span>
			</div>
		</section>
	</div>

	<!-- Tab 2: Add Biller -->
	<div id="nv-sb-panel-add" role="tabpanel"<?= $activeTab === 'add' ? '' : ' hidden' ?>>
		<div class="nv-sn-addgrid">
			<section class="nv-card">
				<div class="nv-chead" style="margin-bottom:16px">
					<div>
						<h2>Add new biller</h2>
						<small>Save a meter, smartcard, or utility account for 1-click payments</small>
					</div>
				</div>

				<form class="nv-sn-form" id="nv-sb-form" novalidate>
					<div class="nv-sn-field">
						<label>Country</label>
						<button type="button" class="nv-cm-trigger" id="nv-sbf-ccbtn">
							<img src="../../assets/img/flags/ng.svg" alt="" class="nv-cm-flag" id="nv-sbf-flag">
							<span class="nv-cm-trigger__name" id="nv-sbf-cname">Nigeria</span>
							<span class="nv-cm-trigger__dial" id="nv-sbf-ccode">NG</span>
						</button>
					</div>

					<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
						<div class="nv-sn-field">
							<label for="nv-sbf-cat">Category</label>
							<select id="nv-sbf-cat" class="nv-sn-select">
								<?php foreach ($nvBillCategories as $k => $lbl): ?>
									<option value="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="nv-sn-field">
							<label for="nv-sbf-prov">Provider</label>
							<select id="nv-sbf-prov" class="nv-sn-select"></select>
						</div>
					</div>

					<div class="nv-sn-field">
						<label for="nv-sbf-acc" id="nv-sbf-acclbl">Meter number</label>
						<input type="text" id="nv-sbf-acc" class="nv-sn-input" style="font-family:var(--nv-mono);font-weight:600" placeholder="e.g. 45091827361" required>
					</div>

					<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
						<div class="nv-sn-field">
							<label for="nv-sbf-label">Biller nickname</label>
							<input type="text" id="nv-sbf-label" class="nv-sn-input" placeholder="e.g. Lekki Home Meter" required>
						</div>
						<div class="nv-sn-field">
							<label for="nv-sbf-cust">Customer name</label>
							<input type="text" id="nv-sbf-cust" class="nv-sn-input" placeholder="e.g. Ada Okafor" required>
						</div>
					</div>

					<p id="nv-sbf-err" style="margin:0;font-size:12.5px;font-weight:600;color:var(--nv-bad)" hidden></p>

					<div style="display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid var(--nv-line)">
						<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-sbf-cancel" style="height:42px;padding:0 18px">Cancel</button>
						<button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 22px">Save biller</button>
					</div>
				</form>
			</section>

			<aside>
				<div class="nv-sn-preview">
					<small>Biller preview</small>
					<b class="nv-sn-preview__name" id="nv-sbp-label">New biller</b>
					<div class="nv-sn-preview__dl">
						<div><span>Customer</span><b id="nv-sbp-cust">-</b></div>
						<div><span>Country</span><b id="nv-sbp-country">Nigeria</b></div>
						<div><span>Category</span><b id="nv-sbp-cat">Electricity</b></div>
						<div><span>Provider</span><b id="nv-sbp-prov">-</b></div>
						<div><span>Account</span><b id="nv-sbp-acc" style="font-family:var(--nv-mono)">-</b></div>
						<div><span>Typical top-up</span><b><?= htmlspecialchars($sampleAmt, ENT_QUOTES, 'UTF-8') ?></b></div>
					</div>
				</div>
			</aside>
		</div>
	</div>

</div>

<div class="nv-toast" id="nv-sb-toast" role="status" aria-live="polite"></div>

<script>
(function () {
	'use strict';
	const COUNTRIES  = <?= json_encode($nvBillCountries) ?>;
	const CATEGORIES = <?= json_encode($nvBillCategories) ?>;
	const PROVIDERS  = <?= json_encode($nvBillProviders) ?>;
	const SEED       = <?= json_encode($nvSavedBillersSeed) ?>;
	const STORE_KEY  = 'nv_saved_billers_v1';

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
	function saveList(arr) {
		try { localStorage.setItem(STORE_KEY, JSON.stringify(arr)); } catch (e) {}
	}

	let list = loadList();
	let curCatFilter = 'all';

	const pList   = document.getElementById('nv-sb-panel-list');
	const pAdd    = document.getElementById('nv-sb-panel-add');
	const tabBtns = Array.from(document.querySelectorAll('[data-sb-tab]'));
	const tCnt    = document.getElementById('nv-sb-tcnt');

	function switchTab(t) {
		const isAdd = t === 'add';
		pList.hidden = isAdd;
		pAdd.hidden = !isAdd;
		tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.sbTab === t ? 'true' : 'false'));
		window.dispatchEvent(new Event('resize'));
		try {
			const u = new URL(window.location.href);
			if (isAdd) u.searchParams.set('tab', 'add'); else u.searchParams.delete('tab');
			window.history.replaceState({}, '', u.toString());
		} catch (e) {}
	}
	tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.sbTab)));

	const pillsEl = document.getElementById('nv-sb-pills');
	const tbody   = document.getElementById('nv-sb-tbody');
	const tableEl = document.getElementById('nv-sb-table');
	const emptyEl = document.getElementById('nv-sb-empty');
	const footEl  = document.getElementById('nv-sb-foot');
	const infoEl  = document.getElementById('nv-sb-info');
	const qInput  = document.getElementById('nv-sb-q');
	const toastEl = document.getElementById('nv-sb-toast');

	let toastTimer;
	const showToast = (msg) => {
		toastEl.textContent = msg;
		toastEl.classList.add('is-show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2200);
	};

	const initials = (name) => {
		const parts = String(name || 'B').trim().split(/\s+/);
		return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
	};

	function renderPills() {
		const counts = { all: list.length };
		Object.keys(CATEGORIES).forEach((k) => { counts[k] = 0; });
		list.forEach((b) => { counts[b.cat] = (counts[b.cat] || 0) + 1; });
		tCnt.textContent = String(list.length);

		pillsEl.innerHTML = '';
		['all', ...Object.keys(CATEGORIES)].forEach((k) => {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'nv-mkt-tab' + (curCatFilter === k ? ' is-active' : '');
			btn.innerHTML = `${k === 'all' ? 'All' : CATEGORIES[k]} <span>${counts[k] || 0}</span>`;
			btn.addEventListener('click', () => {
				curCatFilter = k;
				renderPills();
				renderTable();
			});
			pillsEl.appendChild(btn);
		});
	}

	function renderTable() {
		const q = (qInput.value || '').trim().toLowerCase();
		const filtered = list.filter((b) => {
			const c = COUNTRIES[b.cc] || {};
			const hay = `${b.label} ${b.customer || ''} ${b.providerName || ''} ${b.account} ${c.name || ''}`.toLowerCase();
			return (curCatFilter === 'all' || b.cat === curCatFilter) && (!q || hay.includes(q));
		});

		tbody.innerHTML = '';
		filtered.forEach((b) => {
			const c = COUNTRIES[b.cc] || { flag: '', name: b.cc };
			const p = PROVIDERS.find((x) => x.slug === b.provider) || { color: '#2B5BFF', mono: 'BL', name: b.providerName };
			const payUrl = `index.php?page=pay-bill&cc=${encodeURIComponent(b.cc)}&cat=${encodeURIComponent(b.cat)}&biller=${encodeURIComponent(b.provider)}&account=${encodeURIComponent(b.account)}`;

			const tr = document.createElement('tr');
			tr.innerHTML = `
				<td>
					<div class="nv-ord-cell">
						<span class="nv-sn-av" aria-hidden="true">${initials(b.label)}</span>
						<div class="nv-ord-copy">
							<b>${b.label}</b>
							<span class="nv-ord-recip" style="font-size:12px">${b.customer || 'Verified customer'}</span>
						</div>
					</div>
				</td>
				<td>
					<span class="nv-sb-prov">
						${c.flag ? `<img src="${c.flag}" alt="${c.name}">` : ''}
						<span class="nv-sb-mono" style="background:${p.color}">${p.mono}</span>
						<span>${b.providerName || p.name}</span>
					</span>
				</td>
				<td><span class="nv-pill is-info">${CATEGORIES[b.cat] || b.cat}</span></td>
				<td><span class="nv-mono" style="font-size:13px;font-weight:600">${b.account}</span></td>
				<td class="is-right">
					<div class="nv-sn-actions">
						<a href="${payUrl}" class="nv-sn-act">Pay now</a>
						<button type="button" class="nv-sn-del" aria-label="Delete ${b.label}">
							<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
						</button>
					</div>
				</td>
			`;
			tr.querySelector('.nv-sn-del').addEventListener('click', () => {
				list = list.filter((x) => !(x.id === b.id && x.account === b.account));
				saveList(list);
				if (window.nvCustomerApi) {
					window.nvCustomerApi.dispatch('bills.delete_biller', { id: b.id, provider: b.provider, account: b.account }).catch(() => {});
				}
				renderPills();
				renderTable();
				showToast(`Removed ${b.label}`);
			});
			tbody.appendChild(tr);
		});

		const has = filtered.length > 0;
		tableEl.style.display = has ? '' : 'none';
		emptyEl.hidden = has;
		footEl.style.display = has ? '' : 'none';
		infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> saved billers`;
	}

	qInput.addEventListener('input', renderTable);
	document.getElementById('nv-sb-reset').addEventListener('click', () => {
		qInput.value = '';
		curCatFilter = 'all';
		renderPills();
		renderTable();
	});

	/* Add Biller Tab Logic */
	const fCcBtn   = document.getElementById('nv-sbf-ccbtn');
	const fFlag    = document.getElementById('nv-sbf-flag');
	const fCname   = document.getElementById('nv-sbf-cname');
	const fCcode   = document.getElementById('nv-sbf-ccode');
	const fCat     = document.getElementById('nv-sbf-cat');
	const fProv    = document.getElementById('nv-sbf-prov');
	const fAccLbl  = document.getElementById('nv-sbf-acclbl');
	const fAcc     = document.getElementById('nv-sbf-acc');
	const fLabel   = document.getElementById('nv-sbf-label');
	const fCust    = document.getElementById('nv-sbf-cust');
	const fErr     = document.getElementById('nv-sbf-err');

	let formCc = 'NG';

	function updatePreview() {
		const c = COUNTRIES[formCc] || COUNTRIES.NG;
		const p = PROVIDERS.find((x) => x.slug === fProv.value);
		document.getElementById('nv-sbp-label').textContent   = fLabel.value.trim() || 'New biller';
		document.getElementById('nv-sbp-cust').textContent    = fCust.value.trim() || '-';
		document.getElementById('nv-sbp-country').textContent = c.name;
		document.getElementById('nv-sbp-cat').textContent     = CATEGORIES[fCat.value] || fCat.value;
		document.getElementById('nv-sbp-prov').textContent    = p ? p.name : '-';
		document.getElementById('nv-sbp-acc').textContent     = fAcc.value.trim() || '-';
	}

	function syncProviders() {
		const avail = PROVIDERS.filter((p) => p.cc === formCc && p.cat === fCat.value);
		fProv.innerHTML = '';
		if (!avail.length) {
			const opt = document.createElement('option');
			opt.value = '';
			opt.textContent = 'No providers in this category';
			fProv.appendChild(opt);
			fAccLbl.textContent = 'Account / Meter number';
		} else {
			avail.forEach((p) => {
				const opt = document.createElement('option');
				opt.value = p.slug;
				opt.textContent = p.name;
				fProv.appendChild(opt);
			});
			fAccLbl.textContent = avail[0].idLabel || 'Account number';
		}
		updatePreview();
	}

	function setFormCountry(cc) {
		formCc = COUNTRIES[cc] ? cc : 'NG';
		const c = COUNTRIES[formCc];
		fFlag.src = c.flag;
		fCname.textContent = c.name;
		fCcode.textContent = formCc;

		const availCats = Array.from(new Set(PROVIDERS.filter((p) => p.cc === formCc).map((p) => p.cat)));
		if (availCats.length && !availCats.includes(fCat.value)) {
			fCat.value = availCats[0];
		}
		syncProviders();
	}

	fCcBtn.addEventListener('click', () => {
		window.nvOpenCountryModal(formCc, (picked) => setFormCountry(picked.code), Object.keys(COUNTRIES));
	});
	fCat.addEventListener('change', syncProviders);
	fProv.addEventListener('change', () => {
		const p = PROVIDERS.find((x) => x.slug === fProv.value);
		if (p) fAccLbl.textContent = p.idLabel || 'Account number';
		updatePreview();
	});
	[fAcc, fLabel, fCust].forEach((el) => el.addEventListener('input', updatePreview));

	document.getElementById('nv-sb-add-btn').addEventListener('click', () => switchTab('add'));
	document.getElementById('nv-sbf-cancel').addEventListener('click', () => switchTab('list'));

	document.getElementById('nv-sb-form').addEventListener('submit', (e) => {
		e.preventDefault();
		const prov = PROVIDERS.find((x) => x.slug === fProv.value);
		const acc  = fAcc.value.trim();
		const lbl  = fLabel.value.trim();
		const cust = fCust.value.trim() || 'Ada Okafor';

		if (!prov) { fErr.textContent = 'Select a valid country and provider.'; fErr.hidden = false; return; }
		if (acc.length < 5) { fErr.textContent = 'Enter a valid meter or account number.'; fErr.hidden = false; fAcc.focus(); return; }
		if (lbl.length < 2) { fErr.textContent = 'Enter a biller nickname.'; fErr.hidden = false; fLabel.focus(); return; }
		fErr.hidden = true;

		const entry = {
			id: 'BLR-' + Math.floor(200 + Math.random() * 799),
			label: lbl,
			cc: formCc,
			cat: fCat.value,
			provider: prov.slug,
			providerName: prov.name,
			account: acc,
			customer: cust
		};
		list = [entry, ...list.filter((x) => !(x.provider === prov.slug && x.account === acc))];
		saveList(list);
		if (window.nvCustomerApi) {
			window.nvCustomerApi.dispatch('bills.save_biller', entry).catch(() => {});
		}

		curCatFilter = 'all';
		qInput.value = '';
		fAcc.value = '';
		fLabel.value = '';
		fCust.value = '';
		renderPills();
		renderTable();
		updatePreview();
		switchTab('list');
		showToast(`Saved "${lbl}" to billers`);
	});

	setFormCountry('NG');
	renderPills();
	renderTable();
})();
</script>
