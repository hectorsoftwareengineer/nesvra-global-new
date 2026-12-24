<?php

declare(strict_types=1);
/**
 * Cart & Saved for Later (app/dashboard/pages/cart.php)
 * Reads/writes localStorage: nv_cart_v1, nv_saved_later_v1, nv_cart_promo_v1, nv_rewards_v1.
 */

require dirname(__DIR__) . '/partials/shop-data.php';
require dirname(__DIR__) . '/partials/receipt-modal.php';

$isConverted = ($nvActiveCur !== 'USD');
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

$activeTab = (($_GET['tab'] ?? '') === 'saved') ? 'saved' : 'cart';

$initCartCount  = array_sum(array_map(static fn(array $x): int => (int) ($x['qty'] ?? 1), $nvShopCartSeed));
$initSavedCount = count($nvShopSavedLaterSeed);
$initPoints     = (int) ($nvRewardsSeed['points'] ?? 1240);
$initPtsUsd     = $initPoints / 100;
?>
<style>
.nv-rcg-grid {
	display: grid;
	grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
	gap: var(--nv-gap);
	align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-cart-list { display: flex; flex-direction: column; gap: 12px; }
.nv-cart-row {
	display: grid;
	grid-template-columns: 48px minmax(0, 1fr) auto auto;
	gap: 14px;
	align-items: center;
	padding: 14px 16px;
	border-radius: 16px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
}
@media (max-width: 720px) {
	.nv-cart-row { grid-template-columns: 44px minmax(0, 1fr); gap: 10px 12px; }
	.nv-cart-qty { grid-column: 1 / -1; justify-self: start; }
	.nv-cart-price { grid-column: 1 / -1; text-align: left !important; }
}

.nv-cart-logo {
	width: 48px;
	height: 48px;
	border-radius: 13px;
	display: grid;
	place-items: center;
	color: #FFFFFF;
	font-weight: 700;
	font-size: 14px;
	letter-spacing: 0.04em;
	flex: none;
	overflow: hidden;
}
.nv-cart-logo img { width: 26px; height: 26px; object-fit: contain; filter: brightness(0) invert(1); }

.nv-cart-info { min-width: 0; }
.nv-cart-info b { display: block; font-size: 14.5px; font-weight: 600; color: var(--nv-ink); line-height: 1.3; }
.nv-cart-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 3px; font-size: 12px; color: var(--nv-muted); }
.nv-cart-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 8px; }

.nv-sn-act {
	display: inline-flex;
	align-items: center;
	gap: 5px;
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
.nv-sn-act--mute {
	background: var(--nv-card);
	color: var(--nv-muted);
	box-shadow: inset 0 0 0 1px var(--nv-line-2);
}
.nv-sn-act--mute:hover { background: var(--nv-bad-bg, rgba(239, 68, 68, 0.12)); color: #DC2626; box-shadow: none; }

.nv-cart-qty {
	display: inline-flex;
	align-items: center;
	gap: 2px;
	padding: 3px;
	border-radius: 999px;
	background: var(--nv-card);
	box-shadow: inset 0 0 0 1px var(--nv-line-2);
}
.nv-cart-qty button {
	width: 28px;
	height: 28px;
	border-radius: 999px;
	display: grid;
	place-items: center;
	font-size: 15px;
	font-weight: 600;
	color: var(--nv-ink);
	transition: background-color .15s ease;
}
.nv-cart-qty button:hover:not(:disabled) { background: var(--nv-card-2); }
.nv-cart-qty button:disabled { opacity: 0.35; cursor: not-allowed; }
.nv-cart-qty span {
	min-width: 26px;
	text-align: center;
	font-family: var(--nv-mono);
	font-size: 13px;
	font-weight: 600;
	font-variant-numeric: tabular-nums;
}

.nv-cart-price { text-align: right; white-space: nowrap; }
.nv-cart-price b { display: block; font-size: 15px; font-weight: 700; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-cart-price small { display: block; font-family: var(--nv-mono); font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }

.nv-rcg-navy {
	position: relative;
	overflow: hidden;
	border-radius: 22px;
	padding: 24px;
	background:
		radial-gradient(85% 85% at 95% 5%, rgba(255, 138, 0, 0.25) 0%, transparent 60%),
		linear-gradient(145deg, #061B52 0%, #0A2875 100%);
	color: #FFFFFF;
	box-shadow: 0 20px 44px -24px rgba(6, 27, 82, 0.55);
}
.nv-rcg-navy__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
.nv-rcg-navy__tag { font-family: var(--nv-mono); font-size: 10.5px; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,0.14); color: rgba(255,255,255,0.9); }
.nv-rcg-navy__hero { margin-bottom: 16px; }
.nv-rcg-navy__hero small { display: block; font-size: 12px; color: rgba(255,255,255,0.72); }
.nv-rcg-navy__hero b { display: block; font-size: 32px; font-weight: 600; letter-spacing: -0.03em; line-height: 1.1; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-rcg-navy__subusd { display: block; margin-top: 4px; font-family: var(--nv-mono); font-size: 12px; color: rgba(255,255,255,0.75); }

.nv-cart-promo { display: flex; gap: 8px; margin-bottom: 12px; }
.nv-cart-promo input {
	flex: 1;
	min-width: 0;
	height: 40px;
	padding: 0 12px;
	border-radius: 11px;
	border: 1px solid rgba(255,255,255,0.22);
	background: rgba(255,255,255,0.1);
	color: #FFFFFF;
	font-family: var(--nv-mono);
	font-size: 12.5px;
	font-weight: 600;
	text-transform: uppercase;
	outline: none;
}
.nv-cart-promo input::placeholder { color: rgba(255,255,255,0.55); text-transform: none; font-weight: 400; }
.nv-cart-promo input:focus { border-color: #FF8A00; background: rgba(255,255,255,0.15); }
.nv-cart-promo button {
	height: 40px;
	padding: 0 16px;
	border-radius: 11px;
	background: rgba(255,255,255,0.18);
	color: #FFFFFF;
	font-size: 12.5px;
	font-weight: 600;
	white-space: nowrap;
	transition: background-color .16s ease;
}
.nv-cart-promo button:hover { background: rgba(255,255,255,0.28); }
.nv-cart-promo-msg { font-size: 12px; margin: -4px 0 12px; color: #FDBA74; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.nv-cart-promo-msg.is-ok { color: #86EFAC; }
.nv-cart-promo-msg button { color: rgba(255,255,255,0.8); font-size: 11.5px; text-decoration: underline; }

.nv-cart-pts {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	padding: 11px 12px;
	border-radius: 12px;
	background: rgba(255,255,255,0.09);
	border: 1px solid rgba(255,255,255,0.14);
	margin-bottom: 16px;
	cursor: pointer;
	font-size: 12.5px;
	line-height: 1.35;
}
.nv-cart-pts input { width: 16px; height: 16px; margin-top: 2px; accent-color: #FF8A00; cursor: pointer; flex: none; }

.nv-rcg-navy__dl { display: flex; flex-direction: column; gap: 10px; padding: 14px 0; border-top: 1px solid rgba(255,255,255,0.14); border-bottom: 1px solid rgba(255,255,255,0.14); margin-bottom: 18px; font-size: 13px; }
.nv-rcg-navy__dl > div { display: flex; justify-content: space-between; gap: 12px; }
.nv-rcg-navy__dl span { color: rgba(255,255,255,0.72); }
.nv-rcg-navy__dl b { color: #FFFFFF; font-weight: 600; text-align: right; font-variant-numeric: tabular-nums; }

.nv-cart-empty {
	text-align: center;
	padding: 42px 20px;
	border-radius: 16px;
	background: var(--nv-card-2);
	border: 1px dashed var(--nv-line-2);
}
.nv-cart-empty b { display: block; font-size: 15px; color: var(--nv-ink); }
.nv-cart-empty p { margin: 6px 0 16px; font-size: 13px; color: var(--nv-muted); }

.nv-saved-row {
	display: grid;
	grid-template-columns: 48px minmax(0, 1fr) auto auto;
	gap: 14px;
	align-items: center;
	padding: 14px 16px;
	border-radius: 16px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
}
@media (max-width: 700px) {
	.nv-saved-row { grid-template-columns: 44px minmax(0, 1fr); gap: 10px 12px; }
	.nv-saved-row .nv-cart-price { grid-column: 1 / -1; text-align: left !important; }
	.nv-saved-row .nv-saved-acts { grid-column: 1 / -1; }
}
.nv-saved-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
</style>

<div class="nv-ov" id="nv-cart-page">

	<!-- Tostra Underline Tabs -->
	<div class="nv-tabs" role="tablist" aria-label="Cart sections">
		<button type="button" data-cart-tab="cart" role="tab" aria-selected="<?= $activeTab === 'cart' ? 'true' : 'false' ?>">
			Cart
			<span class="nv-tabs__badge" id="nv-cart-tab-cnt"><?= $initCartCount ?></span>
		</button>
		<button type="button" data-cart-tab="saved" role="tab" aria-selected="<?= $activeTab === 'saved' ? 'true' : 'false' ?>">
			Saved for later
			<span class="nv-tabs__badge" id="nv-saved-tab-cnt"><?= $initSavedCount ?></span>
		</button>
		<span class="nv-tabs__line" aria-hidden="true"></span>
	</div>

	<!-- Tab 1: Cart -->
	<div id="nv-cart-panel-cart" role="tabpanel"<?= $activeTab === 'cart' ? '' : ' hidden' ?>>
		<div class="nv-rcg-grid">

			<!-- Left: Cart Items -->
			<section class="nv-card">
				<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px">
					<div>
						<h2 style="margin:0;font-size:16px;font-weight:600">Shopping cart</h2>
						<p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Instant digital delivery to your account and email.</p>
					</div>
					<a href="index.php?page=marketplace" class="nv-sn-act">Add more items</a>
				</div>
				<div class="nv-cart-list" id="nv-cart-list"></div>
			</section>

			<!-- Right: Deep Navy Order Summary -->
			<aside style="display:flex;flex-direction:column;gap:14px">
				<section class="nv-rcg-navy">
					<div class="nv-rcg-navy__top">
						<span style="font-size:13.5px;font-weight:600">Order summary</span>
						<span class="nv-rcg-navy__tag">USD Wallet</span>
					</div>

					<div class="nv-rcg-navy__hero">
						<small>Total payable</small>
						<b id="nv-sum-total-local"><?= nv_fmt_local(0) ?></b>
						<span class="nv-rcg-navy__subusd" id="nv-sum-total-usd"><?= nv_fmt_usd(0) ?> USD</span>
					</div>

					<form class="nv-cart-promo" id="nv-promo-form" autocomplete="off">
						<input type="text" id="nv-promo-input" placeholder="Promo code (e.g. NESVRA10)">
						<button type="submit">Apply</button>
					</form>
					<div class="nv-cart-promo-msg" id="nv-promo-msg" hidden></div>

					<label class="nv-cart-pts" id="nv-pts-wrap">
						<input type="checkbox" id="nv-pts-toggle">
						<span id="nv-pts-label">Apply reward points (<b><?= number_format($initPoints) ?> pts</b> = <b><?= nv_fmt_usd($initPtsUsd) ?></b>)</span>
					</label>

					<div class="nv-rcg-navy__dl">
						<div><span>Subtotal</span><b id="nv-sum-sub"><?= nv_fmt_local(0) ?> (<?= nv_fmt_usd(0) ?>)</b></div>
						<div><span>Discount</span><b id="nv-sum-disc">-<?= nv_fmt_usd(0) ?></b></div>
						<div><span>Delivery fee</span><b>$0.00</b></div>
					</div>

					<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-checkout-btn" style="width:100%;height:44px;font-size:14px">
						Checkout with USD Wallet
					</button>
				</section>

				<div class="nv-footnote">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
					<span>Promo codes can be viewed on the <a href="index.php?page=offers" style="color:var(--nv-accent);font-weight:600">Offers &amp; Promos</a> page.</span>
				</div>
			</aside>

		</div>
	</div>

	<!-- Tab 2: Saved for Later -->
	<div id="nv-cart-panel-saved" role="tabpanel"<?= $activeTab === 'saved' ? '' : ' hidden' ?>>
		<section class="nv-card">
			<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px">
				<div>
					<h2 style="margin:0;font-size:16px;font-weight:600">Saved for later</h2>
					<p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Move items back to your cart whenever you are ready to check out.</p>
				</div>
				<a href="index.php?page=wishlist" class="nv-sn-act">View wishlist</a>
			</div>
			<div class="nv-cart-list" id="nv-saved-list"></div>
		</section>
	</div>

</div>

<!-- Order Confirmation Modal -->
<div class="nv-qmodal" id="nv-checkout-modal" aria-hidden="true">
	<div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-chk-title" style="max-width:440px;padding:28px;text-align:center">
		<button type="button" class="nv-qmodal__close" id="nv-chk-close" aria-label="Close">
			<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
		<div style="width:54px;height:54px;border-radius:16px;background:rgba(22,163,74,0.12);color:#16A34A;display:grid;place-items:center;margin:0 auto 14px">
			<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
		</div>
		<h2 id="nv-chk-title" style="margin:0;font-size:20px;font-weight:700;color:var(--nv-ink)">Order confirmed</h2>
		<p style="margin:8px 0 18px;font-size:13.5px;color:var(--nv-muted)" id="nv-chk-desc">Your digital order has been paid with USD Wallet.</p>
		<div style="padding:14px 16px;border-radius:14px;background:var(--nv-card-2);border:1px solid var(--nv-line);margin-bottom:20px;font-size:13px;display:flex;flex-direction:column;gap:8px">
			<div style="display:flex;justify-content:space-between;gap:12px"><span style="color:var(--nv-muted)">Order ID</span><b id="nv-chk-ord" style="font-family:var(--nv-mono)">ORD-0000</b></div>
			<div style="display:flex;justify-content:space-between;gap:12px"><span style="color:var(--nv-muted)">Total paid</span><b id="nv-chk-paid">$0.00</b></div>
		</div>
		<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
			<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-chk-done" style="height:42px">Continue</button>
			<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-chk-rcp" data-rcp-open="" style="height:42px">Receipt</button>
		</div>
	</div>
</div>

<div class="nv-toast" id="nv-cart-toast" role="status" aria-live="polite"></div>

<script>
(function () {
	'use strict';

	const CART_KEY  = 'nv_cart_v1';
	const SAVED_KEY = 'nv_saved_later_v1';
	const PROMO_KEY = 'nv_cart_promo_v1';
	const RWD_KEY   = 'nv_rewards_v1';

	const CART_SEED  = <?= json_encode($nvShopCartSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	const SAVED_SEED = <?= json_encode($nvShopSavedLaterSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	const OFFERS     = <?= json_encode($nvShopOffers, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
	const RWD_SEED   = <?= json_encode($nvRewardsSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;

	const CUR_CODE = <?= json_encode($nvActiveCur) ?>;
	const CUR_SYM  = <?= json_encode($curSym) ?>;
	const CUR_RATE = <?= json_encode($curRate) ?>;
	const CUR_DEC  = <?= json_encode($curDec) ?>;
	const IS_CONV  = <?= $isConverted ? 'true' : 'false' ?>;

	const fmtUsd = (u) => '$' + Number(u || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
	const fmtLocal = (u) => CUR_SYM + Number((u || 0) * CUR_RATE).toLocaleString('en-US', { minimumFractionDigits: CUR_DEC, maximumFractionDigits: CUR_DEC });
	const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

	const readJson = (key, fallback) => {
		try {
			const raw = localStorage.getItem(key);
			if (raw === null) {
				localStorage.setItem(key, JSON.stringify(fallback));
				return structuredClone(fallback);
			}
			const parsed = JSON.parse(raw);
			return parsed ?? structuredClone(fallback);
		} catch (e) {
			return structuredClone(fallback);
		}
	};
	const writeJson = (key, val) => {
		try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
	};

	const toastEl = document.getElementById('nv-cart-toast');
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
			return `<div class="nv-cart-logo" style="background:${bg}"><img src="${esc(it.logo)}" alt="" onerror="this.remove();this.parentNode.textContent='${fb}'"></div>`;
		}
		const mono = esc((it.mono || it.name || 'NV').slice(0, 2).toUpperCase());
		return `<div class="nv-cart-logo" style="background:${bg}">${mono}</div>`;
	};

	/* Tabs */
	const tabBtns = document.querySelectorAll('[data-cart-tab]');
	const panels = {
		cart: document.getElementById('nv-cart-panel-cart'),
		saved: document.getElementById('nv-cart-panel-saved'),
	};
	const switchTab = (name) => {
		tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.cartTab === name ? 'true' : 'false'));
		Object.entries(panels).forEach(([k, p]) => { if (p) p.hidden = (k !== name); });
		window.dispatchEvent(new Event('resize'));
	};
	tabBtns.forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.cartTab)));

	/* State */
	const cartListEl  = document.getElementById('nv-cart-list');
	const savedListEl = document.getElementById('nv-saved-list');
	const cartCntEl   = document.getElementById('nv-cart-tab-cnt');
	const savedCntEl  = document.getElementById('nv-saved-tab-cnt');
	const promoForm   = document.getElementById('nv-promo-form');
	const promoInput  = document.getElementById('nv-promo-input');
	const promoMsgEl  = document.getElementById('nv-promo-msg');
	const ptsToggle   = document.getElementById('nv-pts-toggle');
	const ptsLabel    = document.getElementById('nv-pts-label');
	const checkoutBtn = document.getElementById('nv-checkout-btn');

	const getPromoCode = () => {
		try { return (localStorage.getItem(PROMO_KEY) || '').trim().toUpperCase(); } catch (e) { return ''; }
	};
	const setPromoCode = (code) => {
		try {
			if (code) localStorage.setItem(PROMO_KEY, code);
			else localStorage.removeItem(PROMO_KEY);
		} catch (e) {}
	};

	function calcPromoDiscount(subtotal, code) {
		if (!code) return { discount: 0, offer: null, error: '' };
		const offer = OFFERS.find((o) => String(o.code).toUpperCase() === code);
		if (!offer) return { discount: 0, offer: null, error: 'Promo code not recognized.' };
		if (subtotal <= 0) return { discount: 0, offer, error: 'Add items to your cart to apply this code.' };
		if (subtotal < Number(offer.min || 0)) {
			return { discount: 0, offer, error: `Minimum subtotal of ${fmtUsd(offer.min)} required for ${offer.code}.` };
		}
		let disc = offer.type === 'pct'
			? subtotal * (Number(offer.val || 0) / 100)
			: Number(offer.val || 0);
		if (offer.code === 'GAMING15' && disc > 15) disc = 15;
		disc = Math.min(subtotal, Math.round(disc * 100) / 100);
		return { discount: disc, offer, error: '' };
	}

	function render() {
		const cart  = readJson(CART_KEY, CART_SEED);
		const saved = readJson(SAVED_KEY, SAVED_SEED);
		const rwd   = readJson(RWD_KEY, RWD_SEED);
		const availPts = Math.max(0, Number(rwd.points || 0));
		const ptsUsdMax = Math.round((availPts / 100) * 100) / 100;

		const totalQty = cart.reduce((s, it) => s + Math.max(1, Number(it.qty || 1)), 0);
		if (cartCntEl) cartCntEl.textContent = String(totalQty);
		if (savedCntEl) savedCntEl.textContent = String(saved.length);

		/* Render Cart */
		if (!cart.length) {
			cartListEl.innerHTML = `
				<div class="nv-cart-empty">
					<b>Your cart is empty</b>
					<p>Explore gift cards, gaming wallets, software keys, and travel eSIMs in the marketplace.</p>
					<a href="index.php?page=marketplace" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Browse marketplace</a>
				</div>`;
		} else {
			cartListEl.innerHTML = cart.map((it, idx) => {
				const qty = Math.max(1, Number(it.qty || 1));
				const lineUsd = Number(it.usd || 0) * qty;
				return `
				<div class="nv-cart-row" data-idx="${idx}">
					${badgeHtml(it)}
					<div class="nv-cart-info">
						<b>${esc(it.name)}</b>
						<div class="nv-cart-meta">
							<span>${esc(it.cat || 'Digital')}</span>
							<span>/</span>
							<span>${esc(it.region || 'Global')}</span>
						</div>
						<div class="nv-cart-actions">
							<button type="button" class="nv-sn-act" data-save-later="${idx}">Save for later</button>
							<button type="button" class="nv-sn-act nv-sn-act--mute" data-remove-cart="${idx}">Remove</button>
						</div>
					</div>
					<div class="nv-cart-qty" aria-label="Quantity">
						<button type="button" data-qty-dec="${idx}" ${qty <= 1 ? 'disabled' : ''} aria-label="Decrease quantity">-</button>
						<span>${qty}</span>
						<button type="button" data-qty-inc="${idx}" ${qty >= 20 ? 'disabled' : ''} aria-label="Increase quantity">+</button>
					</div>
					<div class="nv-cart-price">
						<b>${fmtLocal(lineUsd)}</b>
						<small>${fmtUsd(lineUsd)} USD</small>
					</div>
				</div>`;
			}).join('');
		}

		/* Render Saved for Later */
		if (!saved.length) {
			savedListEl.innerHTML = `
				<div class="nv-cart-empty">
					<b>No items saved for later</b>
					<p>Items you move out of your cart will wait here until you are ready.</p>
				</div>`;
		} else {
			savedListEl.innerHTML = saved.map((it, idx) => {
				const unitUsd = Number(it.usd || 0);
				return `
				<div class="nv-saved-row">
					${badgeHtml(it)}
					<div class="nv-cart-info">
						<b>${esc(it.name)}</b>
						<div class="nv-cart-meta">
							<span>${esc(it.cat || 'Digital')}</span>
							<span>/</span>
							<span>${esc(it.region || 'Global')}</span>
						</div>
					</div>
					<div class="nv-cart-price">
						<b>${fmtLocal(unitUsd)}</b>
						<small>${fmtUsd(unitUsd)} USD</small>
					</div>
					<div class="nv-saved-acts">
						<button type="button" class="nv-sn-act" data-move-cart="${idx}">Move to cart</button>
						<button type="button" class="nv-sn-act nv-sn-act--mute" data-remove-saved="${idx}">Remove</button>
					</div>
				</div>`;
			}).join('');
		}

		/* Summary Calculations */
		const subtotal = Math.round(cart.reduce((s, it) => s + Number(it.usd || 0) * Math.max(1, Number(it.qty || 1)), 0) * 100) / 100;
		const savedCode = getPromoCode();
		if (promoInput && savedCode && document.activeElement !== promoInput) {
			promoInput.value = savedCode;
		}
		const promoRes = calcPromoDiscount(subtotal, savedCode);

		if (promoMsgEl) {
			if (!savedCode) {
				promoMsgEl.hidden = true;
			} else if (promoRes.error) {
				promoMsgEl.hidden = false;
				promoMsgEl.className = 'nv-cart-promo-msg';
				promoMsgEl.innerHTML = `<span>${esc(promoRes.error)}</span><button type="button" id="nv-promo-clear">Clear</button>`;
			} else {
				promoMsgEl.hidden = false;
				promoMsgEl.className = 'nv-cart-promo-msg is-ok';
				promoMsgEl.innerHTML = `<span>${esc(promoRes.offer.code)} applied (-${fmtUsd(promoRes.discount)})</span><button type="button" id="nv-promo-clear">Remove</button>`;
			}
			document.getElementById('nv-promo-clear')?.addEventListener('click', () => {
				setPromoCode('');
				if (promoInput) promoInput.value = '';
				render();
			});
		}

		if (ptsLabel) {
			ptsLabel.innerHTML = `Apply reward points (<b>${availPts.toLocaleString('en-US')} pts</b> = <b>${fmtUsd(ptsUsdMax)}</b>)`;
		}
		if (ptsToggle) {
			ptsToggle.disabled = availPts <= 0 || subtotal <= 0;
			if (availPts <= 0) ptsToggle.checked = false;
		}

		const afterPromo = Math.max(0, Math.round((subtotal - promoRes.discount) * 100) / 100);
		const usePts = Boolean(ptsToggle && ptsToggle.checked && availPts > 0 && afterPromo > 0);
		const ptsAppliedUsd = usePts ? Math.min(afterPromo, ptsUsdMax) : 0;
		const ptsUsed = usePts ? Math.min(availPts, Math.round(ptsAppliedUsd * 100)) : 0;

		const totalDiscount = Math.round((promoRes.discount + ptsAppliedUsd) * 100) / 100;
		const totalPayable  = Math.max(0, Math.round((subtotal - totalDiscount) * 100) / 100);

		document.getElementById('nv-sum-total-local').textContent = fmtLocal(totalPayable);
		document.getElementById('nv-sum-total-usd').textContent   = `${fmtUsd(totalPayable)} USD${IS_CONV ? ' (' + CUR_CODE + ' equiv.)' : ''}`;
		document.getElementById('nv-sum-sub').textContent         = `${fmtLocal(subtotal)} (${fmtUsd(subtotal)})`;
		document.getElementById('nv-sum-disc').textContent        = totalDiscount > 0 ? `-${fmtLocal(totalDiscount)} (-${fmtUsd(totalDiscount)})` : `-${fmtUsd(0)}`;

		if (checkoutBtn) {
			checkoutBtn.disabled = cart.length === 0;
			checkoutBtn.style.opacity = cart.length === 0 ? '0.55' : '1';
		}

		return { cart, subtotal, promoRes, usePts, ptsUsed, totalDiscount, totalPayable };
	}

	/* Event delegation for Cart & Saved lists */
	cartListEl.addEventListener('click', (e) => {
		const dec = e.target.closest('[data-qty-dec]');
		const inc = e.target.closest('[data-qty-inc]');
		const rem = e.target.closest('[data-remove-cart]');
		const sav = e.target.closest('[data-save-later]');
		const cart = readJson(CART_KEY, CART_SEED);

		if (dec) {
			const i = Number(dec.dataset.qtyDec);
			if (cart[i] && cart[i].qty > 1) { cart[i].qty -= 1; writeJson(CART_KEY, cart); render(); }
		} else if (inc) {
			const i = Number(inc.dataset.qtyInc);
			if (cart[i] && (cart[i].qty || 1) < 20) { cart[i].qty = (cart[i].qty || 1) + 1; writeJson(CART_KEY, cart); render(); }
		} else if (rem) {
			const i = Number(rem.dataset.removeCart);
			const removed = cart.splice(i, 1)[0];
			writeJson(CART_KEY, cart);
			render();
			if (removed) showToast(`Removed ${removed.name}`);
		} else if (sav) {
			const i = Number(sav.dataset.saveLater);
			const item = cart.splice(i, 1)[0];
			if (item) {
				const saved = readJson(SAVED_KEY, SAVED_SEED);
				if (!saved.some((s) => s.id === item.id)) saved.unshift({ ...item, qty: 1 });
				writeJson(CART_KEY, cart);
				writeJson(SAVED_KEY, saved);
				render();
				showToast(`Saved ${item.name} for later`);
			}
		}
	});

	savedListEl.addEventListener('click', (e) => {
		const mov = e.target.closest('[data-move-cart]');
		const rem = e.target.closest('[data-remove-saved]');
		const saved = readJson(SAVED_KEY, SAVED_SEED);

		if (mov) {
			const i = Number(mov.dataset.moveCart);
			const item = saved.splice(i, 1)[0];
			if (item) {
				const cart = readJson(CART_KEY, CART_SEED);
				const existing = cart.find((c) => c.id === item.id);
				if (existing) existing.qty = Math.min(20, (existing.qty || 1) + 1);
				else cart.push({ ...item, qty: 1 });
				writeJson(SAVED_KEY, saved);
				writeJson(CART_KEY, cart);
				render();
				showToast(`Moved ${item.name} to cart`);
			}
		} else if (rem) {
			const i = Number(rem.dataset.removeSaved);
			const removed = saved.splice(i, 1)[0];
			writeJson(SAVED_KEY, saved);
			render();
			if (removed) showToast(`Removed ${removed.name}`);
		}
	});

	promoForm?.addEventListener('submit', (e) => {
		e.preventDefault();
		const code = (promoInput?.value || '').trim().toUpperCase();
		if (!code) {
			setPromoCode('');
			render();
			return;
		}
		setPromoCode(code);
		const state = render();
		if (state.promoRes.error) {
			showToast(state.promoRes.error);
		} else {
			showToast(`Promo ${code} applied`);
		}
	});

	ptsToggle?.addEventListener('change', () => render());

	/* Checkout Modal */
	const chkModal = document.getElementById('nv-checkout-modal');
	const chkClose = document.getElementById('nv-chk-close');
	const chkDone  = document.getElementById('nv-chk-done');
	const chkRcp   = document.getElementById('nv-chk-rcp');

	const closeChkModal = () => {
		chkModal?.classList.remove('is-open');
		chkModal?.setAttribute('aria-hidden', 'true');
	};
	chkClose?.addEventListener('click', closeChkModal);
	chkDone?.addEventListener('click', closeChkModal);
	chkModal?.addEventListener('click', (e) => { if (e.target === chkModal) closeChkModal(); });

	chkRcp?.addEventListener('click', () => {
		const raw = chkRcp.dataset.rcpOpen;
		if (!raw) return;
		closeChkModal();
		try {
			if (typeof window.nvOpenReceipt === 'function') {
				window.nvOpenReceipt(JSON.parse(raw));
			}
		} catch (e) {}
	});

	checkoutBtn?.addEventListener('click', () => {
		const state = render();
		if (!state.cart.length) return;

		/* Deduct reward points if redeemed */
		if (state.usePts && state.ptsUsed > 0) {
			const rwd = readJson(RWD_KEY, RWD_SEED);
			rwd.points = Math.max(0, Number(rwd.points || 0) - state.ptsUsed);
			if (!Array.isArray(rwd.ledger)) rwd.ledger = [];
			rwd.ledger.unshift({
				id: 'RWD-' + Math.floor(100 + Math.random() * 900),
				date: new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }),
				source: 'Points redeemed at Cart checkout',
				pts: -state.ptsUsed,
				status: 'Completed',
			});
			writeJson(RWD_KEY, rwd);
		}

		const orderId = 'ORD-' + Math.floor(8500 + Math.random() * 1499);
		const invId   = 'INV-' + Math.floor(42000 + Math.random() * 57999);
		const refId   = 'TXN-' + Math.floor(991000 + Math.random() * 8999);
		const itemDesc = state.cart.length === 1
			? `${state.cart[0].name} x${state.cart[0].qty || 1}`
			: `${state.cart[0].name} + ${state.cart.length - 1} more`;

		const rcpPayload = {
			inv: invId,
			order: orderId,
			ref: refId,
			item: itemDesc,
			date: new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }),
			method: 'USD Wallet',
			localSub: fmtLocal(state.subtotal),
			localFee: fmtLocal(0),
			localTotal: fmtLocal(state.totalPayable),
		};

		/* Clear cart & promo */
		writeJson(CART_KEY, []);
		setPromoCode('');
		if (promoInput) promoInput.value = '';
		if (ptsToggle) ptsToggle.checked = false;
		render();

		document.getElementById('nv-chk-ord').textContent  = orderId;
		document.getElementById('nv-chk-paid').textContent = `${fmtLocal(state.totalPayable)} (${fmtUsd(state.totalPayable)})`;
		document.getElementById('nv-chk-desc').textContent = `${itemDesc} paid from your USD Wallet.`;
		if (chkRcp) chkRcp.dataset.rcpOpen = JSON.stringify(rcpPayload);

		chkModal?.classList.add('is-open');
		chkModal?.setAttribute('aria-hidden', 'false');
	});

	render();
})();
</script>
