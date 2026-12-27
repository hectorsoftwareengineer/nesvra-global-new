<?php

declare(strict_types=1);
/**
 * Bill Payment History (app/dashboard/pages/bill-history.php)
 * Synced with nv_bill_history_v1 in localStorage (seeded from $nvBillHistorySeed).
 */

require dirname(__DIR__) . '/partials/bills-data.php';
require dirname(__DIR__) . '/partials/receipt-modal.php';

// Align canonical ORD-8401 / IKEDC bill record with customer-data.php
$canonicalBillOrd = [
    'id'           => 'ORD-8401',
    'ref'          => 'TXN-989210',
    'date'         => 'Nov 18, 2026',
    'cc'           => 'NG',
    'cat'          => 'electricity',
    'providerName' => 'IKEDC Prepaid (Ikeja Electric)',
    'account'      => '0419-8820-11',
    'detail'       => 'Prepaid Power Top-up',
    'token'        => '',
    'usd'          => 30.00,
    'fee'          => 0.00,
    'method'       => 'NGN Wallet',
    'status'       => 'Pending',
];
$nvBillHistoryAligned = $nvBillHistorySeed;
$hasOrd8401 = false;
foreach ($nvBillHistoryAligned as $bhRow) {
    if (($bhRow['id'] ?? '') === 'ORD-8401') {
        $hasOrd8401 = true;
        break;
    }
}
if (!$hasOrd8401) {
    array_splice($nvBillHistoryAligned, 1, 0, [$canonicalBillOrd]);
}
$sampleSeedTotal = array_sum(array_map(static fn($r) => (float) $r['usd'] + (float) $r['fee'], $nvBillHistoryAligned));
?>
<style>
.nv-bh-prov {
	display: flex;
	align-items: center;
	gap: 10px;
}
.nv-bh-prov img {
	width: 22px;
	height: 16px;
	border-radius: 3px;
	object-fit: cover;
	box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
	flex: none;
}
.nv-bh-prov b { display: block; font-size: 13.5px; font-weight: 600; color: var(--nv-ink); }
.nv-bh-prov small { display: block; font-size: 12px; color: var(--nv-muted); }

.nv-bh-tok {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	margin-top: 4px;
	padding: 2px 8px;
	border-radius: 7px;
	background: rgba(255, 138, 0, 0.12);
	color: #B85D00;
	font-family: var(--nv-mono);
	font-size: 11.5px;
	font-weight: 600;
}
.nv-bh-copy {
	border: 0;
	background: transparent;
	color: #2B5BFF;
	font-size: 11px;
	font-weight: 700;
	cursor: pointer;
	padding: 0 2px;
}
.nv-bh-copy:hover { text-decoration: underline; }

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
</style>

<div class="nv-ov" id="nv-bh-page">
	<section class="nv-card nv-card--flush">
		<div class="nv-tablehead">
			<div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				<input type="search" id="nv-bh-q" placeholder="Search provider, account, token or ref..." autocomplete="off">
			</div>
			<div class="nv-tablehead__right">
				<a href="index.php?page=pay-bill" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Pay a bill</a>
			</div>
		</div>

		<div class="nv-ord-pills" id="nv-bh-pills" role="tablist" aria-label="Bill category filter"></div>

		<div class="nv-table-wrap">
			<table class="nv-table nv-table--cards" id="nv-bh-table">
				<thead>
					<tr>
						<th>Provider</th>
						<th>Account / Token</th>
						<th>Category</th>
						<th>Date</th>
						<th>Status</th>
						<th class="is-right">Amount</th>
						<th class="is-right">Actions</th>
					</tr>
				</thead>
				<tbody id="nv-bh-tbody"></tbody>
			</table>
		</div>

		<div class="nv-empty" id="nv-bh-empty" hidden>
			<span class="nv-empty__icon" aria-hidden="true">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
			</span>
			<b>No bill payments match</b>
			<p>Try clearing your search or pay a new utility bill.</p>
			<button type="button" class="nv-link-pill" id="nv-bh-reset" style="margin-top:8px">Show all</button>
		</div>

		<div class="nv-tablefoot" id="nv-bh-foot">
			<span id="nv-bh-info">Total: <?= nv_fmt_local($sampleSeedTotal) ?></span>
		</div>
	</section>
</div>

<div class="nv-toast" id="nv-bh-toast" role="status" aria-live="polite"></div>

<script>
(function () {
	'use strict';
	const COUNTRIES  = <?= json_encode($nvBillCountries) ?>;
	const CATEGORIES = <?= json_encode($nvBillCategories) ?>;
	const PROVIDERS  = <?= json_encode($nvBillProviders) ?>;
	const SEED       = <?= json_encode($nvBillHistoryAligned) ?>;
	const STORE_KEY  = 'nv_bill_history_v1';

	const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
	const sym  = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
	const dec  = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;

	const fmtLocal = (usd) => sym + (Number(usd || 0) * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

	function loadHistory() {
		try {
			const raw = localStorage.getItem(STORE_KEY);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (Array.isArray(parsed) && parsed.length) {
					const hasCanonical = parsed.some((r) => r && r.id === 'ORD-8401');
					if (!hasCanonical) {
						const seedCanonical = SEED.find((r) => r.id === 'ORD-8401');
						if (seedCanonical) return [seedCanonical, ...parsed];
					}
					return parsed;
				}
			}
		} catch (e) {}
		return SEED.slice();
	}

	const list = loadHistory();
	let curCat = 'all';

	const pillsEl = document.getElementById('nv-bh-pills');
	const tbody   = document.getElementById('nv-bh-tbody');
	const tableEl = document.getElementById('nv-bh-table');
	const emptyEl = document.getElementById('nv-bh-empty');
	const footEl  = document.getElementById('nv-bh-foot');
	const infoEl  = document.getElementById('nv-bh-info');
	const qInput  = document.getElementById('nv-bh-q');
	const toastEl = document.getElementById('nv-bh-toast');

	let toastTimer;
	const showToast = (msg) => {
		toastEl.textContent = msg;
		toastEl.classList.add('is-show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2200);
	};

	const statusCls = (st) => st === 'Completed' ? 'is-good' : (st === 'Pending' ? 'is-warn' : 'is-bad');

	function findProviderSlug(row) {
		const match = PROVIDERS.find((p) => p.name === row.providerName && p.cc === row.cc)
			|| PROVIDERS.find((p) => p.name === row.providerName);
		return match ? match.slug : '';
	}

	function renderPills() {
		const counts = { all: list.length };
		Object.keys(CATEGORIES).forEach((k) => { counts[k] = 0; });
		list.forEach((r) => { counts[r.cat] = (counts[r.cat] || 0) + 1; });

		pillsEl.innerHTML = '';
		['all', ...Object.keys(CATEGORIES)].forEach((k) => {
			const b = document.createElement('button');
			b.type = 'button';
			b.className = 'nv-mkt-tab' + (curCat === k ? ' is-active' : '');
			b.innerHTML = `${k === 'all' ? 'All' : CATEGORIES[k]} <span>${counts[k] || 0}</span>`;
			b.addEventListener('click', () => {
				curCat = k;
				renderPills();
				renderTable();
			});
			pillsEl.appendChild(b);
		});
	}

	function renderTable() {
		const q = (qInput.value || '').trim().toLowerCase();
		const filtered = list.filter((r) => {
			const hay = `${r.id} ${r.ref} ${r.providerName} ${r.account} ${r.token || ''} ${r.detail || ''} ${r.cat}`.toLowerCase();
			return (curCat === 'all' || r.cat === curCat) && (!q || hay.includes(q));
		});

		tbody.innerHTML = '';
		filtered.forEach((r) => {
			const c = COUNTRIES[r.cc] || { flag: '', name: r.cc };
			const amt = Number(r.usd) || 0;
			const fee = Number(r.fee) || 0;
			const total = amt + fee;
			const slug = findProviderSlug(r);
			const payAgainUrl = `index.php?page=pay-bill&cc=${encodeURIComponent(r.cc)}&cat=${encodeURIComponent(r.cat)}&biller=${encodeURIComponent(slug)}&account=${encodeURIComponent(r.account)}`;

			const rcpPayload = JSON.stringify({
				inv: r.ref,
				order: r.id,
				ref: r.ref,
				item: `${r.providerName} · ${r.detail || 'Bill Payment'} (${r.account})`,
				date: r.date,
				method: r.method || (r.wallet ? `${r.wallet} Wallet` : 'NGN Wallet'),
				localSub: fmtLocal(amt),
				localFee: fmtLocal(fee),
				localTotal: fmtLocal(total)
			});

			const tr = document.createElement('tr');
			tr.innerHTML = `
				<td>
					<div class="nv-bh-prov">
						${c.flag ? `<img src="${c.flag}" alt="${c.name}">` : ''}
						<div>
							<b>${r.providerName}</b>
							<small>${r.detail || 'Bill Payment'}</small>
						</div>
					</div>
				</td>
				<td>
					<div class="nv-mono" style="font-size:13px;font-weight:600">${r.account}</div>
					${r.token ? `<div class="nv-bh-tok"><span>${r.token}</span><button type="button" class="nv-bh-copy" data-copy-tok="${r.token}">Copy</button></div>` : ''}
				</td>
				<td><span class="nv-pill is-info">${CATEGORIES[r.cat] || r.cat}</span></td>
				<td data-hide-phone>${r.date}</td>
				<td><span class="nv-pill ${statusCls(r.status)}">${r.status}</span></td>
				<td class="is-right">
					<b>${fmtLocal(total)}</b>
				</td>
				<td class="is-right">
					<div class="nv-sn-actions">
						<a href="${payAgainUrl}" class="nv-sn-act">Pay again</a>
						<button type="button" class="nv-link-pill" data-rcp-open='${rcpPayload.replace(/'/g, '&#39;')}' style="height:30px;padding:0 11px;font-size:12px;white-space:nowrap">Receipt</button>
					</div>
				</td>
			`;

			const copyBtn = tr.querySelector('[data-copy-tok]');
			if (copyBtn) {
				copyBtn.addEventListener('click', () => {
					const tok = copyBtn.dataset.copyTok;
					navigator.clipboard?.writeText(tok).then(() => showToast('Token copied to clipboard')).catch(() => showToast('Token: ' + tok));
				});
			}

			const rcpBtn = tr.querySelector('[data-rcp-open]');
			if (rcpBtn) {
				rcpBtn.addEventListener('click', () => {
					try { window.nvOpenReceipt(JSON.parse(rcpBtn.dataset.rcpOpen)); } catch (e) {}
				});
			}

			tbody.appendChild(tr);
		});

		const has = filtered.length > 0;
		tableEl.style.display = has ? '' : 'none';
		emptyEl.hidden = has;
		footEl.style.display = has ? '' : 'none';
		const shownTotal = filtered.reduce((sum, r) => sum + (Number(r.usd) || 0) + (Number(r.fee) || 0), 0);
		infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> bill payments &middot; Total <b>${fmtLocal(shownTotal)}</b>`;
	}

	qInput.addEventListener('input', renderTable);
	document.getElementById('nv-bh-reset').addEventListener('click', () => {
		qInput.value = '';
		curCat = 'all';
		renderPills();
		renderTable();
	});

	renderPills();
	renderTable();
})();
</script>
