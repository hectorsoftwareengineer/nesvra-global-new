<?php

declare(strict_types=1);
/**
 * Wishlist & Saved (app/dashboard/pages/wishlist.php)
 * Reads/writes localStorage: nv_wishlist_v1, nv_cart_v1.
 */

require dirname(__DIR__) . '/partials/shop-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

$categories = ['All', 'Gift cards', 'Gaming', 'Software', 'eSIM'];
?>
<style>
.nv-wl-bar {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	margin-bottom: var(--nv-gap);
}
.nv-wl-grid {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: var(--nv-gap);
}
@media (max-width: 1080px) { .nv-wl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-wl-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-wl-card {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	gap: 16px;
	padding: 18px;
	border-radius: 20px;
	background: var(--nv-card);
	border: 1px solid var(--nv-line);
	transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
}
.nv-wl-card:hover {
	transform: translateY(-2px);
	border-color: var(--nv-line-2);
	box-shadow: 0 14px 30px -22px rgba(6, 27, 82, 0.32);
}
.nv-wl-head {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	gap: 12px;
}
.nv-wl-logo {
	width: 48px;
	height: 48px;
	border-radius: 14px;
	display: grid;
	place-items: center;
	color: #FFFFFF;
	font-weight: 700;
	font-size: 14px;
	letter-spacing: 0.04em;
	flex: none;
	overflow: hidden;
}
.nv-wl-logo img { width: 26px; height: 26px; object-fit: contain; filter: brightness(0) invert(1); }

.nv-wl-region {
	display: inline-flex;
	align-items: center;
	height: 24px;
	padding: 0 10px;
	border-radius: 999px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
	font-size: 11px;
	font-weight: 600;
	color: var(--nv-muted);
	white-space: nowrap;
}
.nv-wl-cat {
	font-size: 11.5px;
	font-weight: 600;
	color: var(--nv-muted);
	margin-bottom: 4px;
}
.nv-wl-title {
	margin: 0;
	font-size: 15.5px;
	font-weight: 600;
	color: var(--nv-ink);
	line-height: 1.3;
}
.nv-wl-price {
	margin-top: 10px;
	display: flex;
	align-items: baseline;
	gap: 8px;
	flex-wrap: wrap;
}
.nv-wl-price b { font-size: 18px; font-weight: 700; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-wl-price small { font-family: var(--nv-mono); font-size: 12px; color: var(--nv-muted); }

.nv-wl-foot {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 8px;
	padding-top: 14px;
	border-top: 1px solid var(--nv-line);
}
.nv-sn-act {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	height: 32px;
	padding: 0 14px;
	border-radius: 999px;
	font-size: 12.5px;
	font-weight: 600;
	white-space: nowrap;
	background: #FF8A00;
	color: #151515;
	transition: background-color .16s ease, transform .16s ease;
}
.nv-sn-act:hover { background: #E67C00; }
.nv-wl-rem {
	display: inline-flex;
	align-items: center;
	height: 32px;
	padding: 0 12px;
	border-radius: 999px;
	font-size: 12px;
	font-weight: 600;
	color: var(--nv-muted);
	background: var(--nv-card-2);
	transition: background-color .16s ease, color .16s ease;
}
.nv-wl-rem:hover { background: rgba(239, 68, 68, 0.12); color: #DC2626; }

.nv-wl-empty {
	grid-column: 1 / -1;
	text-align: center;
	padding: 46px 20px;
	border-radius: 20px;
	background: var(--nv-card);
	border: 1px dashed var(--nv-line-2);
}
.nv-wl-empty b { display: block; font-size: 15.5px; color: var(--nv-ink); }
.nv-wl-empty p { margin: 6px 0 16px; font-size: 13px; color: var(--nv-muted); }
</style>

<div class="nv-ov" id="nv-wl-page">

	<!-- Search + Category Filter Pills -->
	<div class="nv-wl-bar">
		<div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
			<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
			<input type="search" id="nv-wl-q" placeholder="Search saved products..." autocomplete="off">
		</div>

		<div class="nv-chips" id="nv-wl-pills" role="tablist" aria-label="Wishlist category filter">
			<?php foreach ($categories as $idx => $cat): ?>
				<button type="button" class="nv-chip" data-wl-cat="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>">
					<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Responsive Product Grid -->
	<div class="nv-wl-grid" id="nv-wl-grid"></div>

</div>

<div class="nv-toast" id="nv-wl-toast" role="status" aria-live="polite"></div>

<script>
(function () {
	'use strict';

	const WL_KEY   = 'nv_wishlist_v1';
	const CART_KEY = 'nv_cart_v1';

	const WL_SEED   = <?= json_encode($nvShopWishlistSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	const CART_SEED = <?= json_encode($nvShopCartSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;

	const CUR_SYM  = <?= json_encode($curSym) ?>;
	const CUR_RATE = <?= json_encode($curRate) ?>;
	const CUR_DEC  = <?= json_encode($curDec) ?>;

	const fmtUsd   = (u) => '$' + Number(u || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	const fmtLocal = (u) => CUR_SYM + Number((u || 0) * CUR_RATE).toLocaleString('en-US', { minimumFractionDigits: CUR_DEC, maximumFractionDigits: CUR_DEC });
	const esc      = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

	const readJson = (key, fallback) => {
		try {
			const raw = localStorage.getItem(key);
			if (raw === null) {
				localStorage.setItem(key, JSON.stringify(fallback));
				return structuredClone(fallback);
			}
			const parsed = JSON.parse(raw);
			return Array.isArray(parsed) ? parsed : structuredClone(fallback);
		} catch (e) {
			return structuredClone(fallback);
		}
	};
	const writeJson = (key, val) => {
		try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
	};

	const toastEl = document.getElementById('nv-wl-toast');
	let toastTimer = null;
	const showToast = (msg) => {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('is-show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
	};

	const badgeHtml = (it) => {
		const bg = esc(it.bg || '#061B52');
		if (it.logo) {
			const fb = esc((it.mono || it.name || 'NV').slice(0, 2).toUpperCase());
			return `<div class="nv-wl-logo" style="background:${bg}"><img src="${esc(it.logo)}" alt="" onerror="this.remove();this.parentNode.textContent='${fb}'"></div>`;
		}
		const mono = esc((it.mono || it.name || 'NV').slice(0, 2).toUpperCase());
		return `<div class="nv-wl-logo" style="background:${bg}">${mono}</div>`;
	};

	const gridEl = document.getElementById('nv-wl-grid');
	const qEl    = document.getElementById('nv-wl-q');
	const pills  = document.querySelectorAll('[data-wl-cat]');
	let activeCat = 'All';

	function render() {
		const list = readJson(WL_KEY, WL_SEED);
		const q = (qEl?.value || '').trim().toLowerCase();

		const filtered = list.filter((it) => {
			const catOk = activeCat === 'All' || String(it.cat || '').toLowerCase() === activeCat.toLowerCase();
			const qOk = !q || String(it.name || '').toLowerCase().includes(q)
				|| String(it.cat || '').toLowerCase().includes(q)
				|| String(it.region || '').toLowerCase().includes(q);
			return catOk && qOk;
		});

		if (!filtered.length) {
			gridEl.innerHTML = `
				<div class="nv-wl-empty">
					<b>${list.length ? 'No matching saved items' : 'Your wishlist is empty'}</b>
					<p>${list.length ? 'Try a different search term or category filter.' : 'Save gift cards, gaming codes, software keys, or eSIMs while browsing.'}</p>
					<a href="index.php?page=marketplace" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Explore marketplace</a>
				</div>`;
			return;
		}

		gridEl.innerHTML = filtered.map((it) => {
			const usd = Number(it.usd || 0);
			return `
			<article class="nv-wl-card" data-wl-id="${esc(it.id)}">
				<div>
					<div class="nv-wl-head">
						${badgeHtml(it)}
						<span class="nv-wl-region">${esc(it.region || 'Global')}</span>
					</div>
					<div style="margin-top:14px">
						<div class="nv-wl-cat">${esc(it.cat || 'Digital')}</div>
						<h3 class="nv-wl-title">${esc(it.name)}</h3>
						<div class="nv-wl-price">
							<b>${fmtLocal(usd)}</b>
							<small>${fmtUsd(usd)} USD</small>
						</div>
					</div>
				</div>
				<div class="nv-wl-foot">
					<button type="button" class="nv-sn-act" data-add-cart="${esc(it.id)}">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
						Add to cart
					</button>
					<button type="button" class="nv-wl-rem" data-rem-wl="${esc(it.id)}">Remove</button>
				</div>
			</article>`;
		}).join('');
	}

	pills.forEach((btn) => {
		btn.addEventListener('click', () => {
			activeCat = btn.dataset.wlCat || 'All';
			pills.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
			render();
		});
	});
	qEl?.addEventListener('input', render);

	gridEl.addEventListener('click', (e) => {
		const addBtn = e.target.closest('[data-add-cart]');
		const remBtn = e.target.closest('[data-rem-wl]');

		if (addBtn) {
			const id = addBtn.dataset.addCart;
			const wl = readJson(WL_KEY, WL_SEED);
			const item = wl.find((x) => x.id === id);
			if (!item) return;

			const cart = readJson(CART_KEY, CART_SEED);
			const existing = cart.find((c) => c.id === item.id);
			if (existing) {
				existing.qty = Math.min(20, Number(existing.qty || 1) + 1);
			} else {
				cart.push({ ...item, qty: 1 });
			}
			writeJson(CART_KEY, cart);
			if (window.nvCustomerWallets && typeof window.nvCustomerWallets.syncCartBadge === 'function') {
				window.nvCustomerWallets.syncCartBadge();
			}
			if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
				window.nvCustomerApi.dispatch('catalog.add_cart', {
					id: item.id,
					name: item.name,
					cat: item.cat || 'Digital',
					region: item.region || 'Global',
					usd: Number(item.usd || 0),
					qty: 1,
					source: 'wishlist',
				});
			}
			showToast(`Added ${item.name} to cart`);
		} else if (remBtn) {
			const id = remBtn.dataset.remWl;
			const wl = readJson(WL_KEY, WL_SEED);
			const idx = wl.findIndex((x) => x.id === id);
			if (idx !== -1) {
				const removed = wl.splice(idx, 1)[0];
				writeJson(WL_KEY, wl);
				if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
					window.nvCustomerApi.dispatch('catalog.toggle_wishlist', {
						id: removed.id,
						saved: false,
						source: 'wishlist',
					});
				}
				render();
				showToast(`Removed ${removed.name} from wishlist`);
			}
		}
	});

	render();
})();
</script>
