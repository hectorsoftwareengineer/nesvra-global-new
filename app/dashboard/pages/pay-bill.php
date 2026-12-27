<?php

declare(strict_types=1);
/**
 * Pay a Bill (app/dashboard/pages/pay-bill.php)
 * Supports URL query prefill (?biller=...&account=...&cc=...&cat=...)
 * Syncs with nv_saved_billers_v1 and nv_bill_history_v1 in localStorage.
 */

require dirname(__DIR__) . '/partials/country-modal.php';
require dirname(__DIR__) . '/partials/bills-data.php';
require dirname(__DIR__) . '/partials/receipt-modal.php';

require_once dirname(__DIR__) . '/partials/wallets-data.php';
$defaultWallet = strtoupper((string) ($nvCustomerDefaultWallet ?? 'NGN'));

// URL query prefill
$qCc      = strtoupper(trim((string) ($_GET['cc'] ?? '')));
$qCat     = strtolower(trim((string) ($_GET['cat'] ?? '')));
$qBiller  = strtolower(trim((string) ($_GET['biller'] ?? '')));
$qAccount = preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($_GET['account'] ?? ''));

$matchedProvider = null;
if ($qBiller !== '') {
    foreach ($nvBillProviders as $p) {
        if ($p['slug'] === $qBiller) {
            $matchedProvider = $p;
            break;
        }
    }
}

$initCc = isset($nvBillCountries[$qCc]) ? $qCc : ($matchedProvider['cc'] ?? 'NG');
$initCat = isset($nvBillCategories[$qCat]) ? $qCat : ($matchedProvider['cat'] ?? 'electricity');
$initBiller = $matchedProvider['slug'] ?? '';
$initAccount = $qAccount;
$initUsd = 25.00;
$initFee = ($initCat === 'electricity') ? 0.50 : 0.00;
?>
<style>
.nv-rcg-grid {
	display: grid;
	grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr);
	gap: var(--nv-gap);
	align-items: start;
}
@media (max-width: 960px) { .nv-rcg-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-pb-lbl {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 8px;
	font-size: 12px;
	font-weight: 600;
	color: var(--nv-ink-2);
	margin-bottom: 8px;
}
.nv-pb-chips {
	display: flex;
	flex-wrap: wrap;
	gap: 8px;
}
.nv-pb-chip {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 36px;
	padding: 0 12px;
	border-radius: 999px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	color: var(--nv-ink);
	font-size: 12.5px;
	font-weight: 600;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease;
}
.nv-pb-chip:hover { border-color: rgba(43, 91, 255, 0.45); background: var(--nv-card); }
.nv-pb-chip.is-active { border-color: #FF8A00; background: rgba(255, 138, 0, 0.12); color: #B85D00; }
.nv-pb-chip img { width: 16px; height: 12px; border-radius: 2px; object-fit: cover; }
.nv-pb-chip small { font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); font-weight: 500; }

.nv-pb-cats {
	display: grid;
	grid-template-columns: repeat(4, minmax(0, 1fr));
	gap: 8px;
}
@media (max-width: 560px) { .nv-pb-cats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.nv-pb-cat {
	height: 40px;
	padding: 0 12px;
	border-radius: 12px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	color: var(--nv-ink-2);
	font-size: 13px;
	font-weight: 600;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-pb-cat:hover { border-color: var(--nv-line-2); color: var(--nv-ink); }
.nv-pb-cat.is-active { background: #061B52; color: #FFFFFF; border-color: #061B52; }
.nv-pb-cat.is-empty { opacity: 0.45; }

.nv-pb-providers {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 10px;
}
@media (max-width: 560px) { .nv-pb-providers { grid-template-columns: minmax(0, 1fr); } }
.nv-pb-prov {
	display: flex;
	align-items: center;
	gap: 11px;
	padding: 11px 13px;
	border-radius: 14px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	text-align: left;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease;
}
.nv-pb-prov:hover { border-color: rgba(43, 91, 255, 0.45); background: var(--nv-card); }
.nv-pb-prov.is-active { border-color: #2B5BFF; background: rgba(43, 91, 255, 0.07); }
.nv-pb-prov__badge {
	display: grid;
	place-items: center;
	width: 36px;
	height: 36px;
	border-radius: 10px;
	flex: none;
	font-family: var(--nv-mono);
	font-size: 12px;
	font-weight: 700;
	color: #FFFFFF;
}
.nv-pb-prov__name { font-size: 13px; font-weight: 600; color: var(--nv-ink); line-height: 1.3; }
.nv-pb-prov__sub { display: block; font-size: 11px; color: var(--nv-muted); margin-top: 2px; }

.nv-pb-idrow {
	display: flex;
	gap: 8px;
}
.nv-pb-idinput {
	flex: 1;
	height: 46px;
	padding: 0 14px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	color: var(--nv-ink);
	font-family: var(--nv-mono);
	font-size: 14px;
	font-weight: 600;
	outline: none;
}
.nv-pb-idinput:focus { border-color: #2B5BFF; background: var(--nv-card); }
.nv-pb-verify-btn {
	height: 46px;
	padding: 0 18px;
	border-radius: 13px;
	background: #061B52;
	color: #FFFFFF;
	font-size: 13px;
	font-weight: 600;
	cursor: pointer;
	flex: none;
	transition: opacity .16s ease;
}
.nv-pb-verify-btn:hover { opacity: 0.9; }

.nv-pb-verified[hidden],
#nv-pb-savelbl[hidden],
#nv-pb-done-tokenwrap[hidden] { display: none !important; }
.nv-pb-verified {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	margin-top: 10px;
	padding: 11px 14px;
	border-radius: 13px;
	background: rgba(22, 163, 74, 0.08);
	border: 1px solid rgba(22, 163, 74, 0.25);
}
.nv-pb-verified b { display: block; font-size: 13.5px; color: var(--nv-ink); }
.nv-pb-verified small { display: block; font-size: 11.5px; color: var(--nv-muted); }

.nv-pb-pkgs {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 10px;
}
@media (max-width: 560px) { .nv-pb-pkgs { grid-template-columns: minmax(0, 1fr); } }
.nv-pb-pkg {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 10px;
	padding: 13px 14px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	text-align: left;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease;
}
.nv-pb-pkg:hover { border-color: var(--nv-line-2); background: var(--nv-card); }
.nv-pb-pkg.is-active { border-color: #061B52; background: #061B52; color: #FFFFFF; }
.nv-pb-pkg span { font-size: 13px; font-weight: 600; }
.nv-pb-pkg b { font-family: var(--nv-mono); font-size: 13.5px; }

.nv-rcg-amts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
@media (max-width: 480px) { .nv-rcg-amts { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.nv-rcg-amt {
	height: 44px;
	border-radius: 12px;
	background: var(--nv-card-2);
	border: 1.5px solid transparent;
	color: var(--nv-ink);
	font-family: var(--nv-mono);
	font-size: 13.5px;
	font-weight: 600;
	cursor: pointer;
	transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-rcg-amt:hover { border-color: var(--nv-line-2); background: var(--nv-card); }
.nv-rcg-amt.is-active { background: #061B52; color: #FFFFFF; border-color: #061B52; }

.nv-rcg-custom {
	display: flex;
	align-items: center;
	gap: 10px;
	height: 48px;
	padding: 0 14px;
	margin-top: 12px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
}
.nv-rcg-custom:focus-within { background: var(--nv-card); border-color: #2B5BFF; }
.nv-rcg-custom input { flex: 1; border: 0; background: transparent; color: var(--nv-ink); font-family: var(--nv-mono); font-size: 15px; font-weight: 600; outline: none; }
.nv-rcg-custom small { font-size: 12px; font-weight: 600; color: #2B5BFF; }

.nv-pb-savebox {
	display: flex;
	flex-direction: column;
	gap: 10px;
	padding: 13px 14px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
}
.nv-pb-savechk {
	display: inline-flex;
	align-items: center;
	gap: 9px;
	font-size: 13px;
	font-weight: 600;
	color: var(--nv-ink);
	cursor: pointer;
}
.nv-pb-savechk input { width: 16px; height: 16px; accent-color: #FF8A00; }

.nv-pb-tokenbox {
	padding: 14px;
	border-radius: 14px;
	background: var(--nv-card-2);
	border: 1.5px dashed var(--nv-line-2);
	text-align: center;
	margin: 14px 0;
}
.nv-pb-tokenbox small { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: var(--nv-muted); margin-bottom: 6px; }
.nv-pb-tokenbox b { display: block; font-family: var(--nv-mono); font-size: 17px; font-weight: 700; color: var(--nv-ink); letter-spacing: .04em; word-break: break-all; }
</style>

<div class="nv-ov" id="nv-pb-page">
	<div class="nv-rcg-grid">

		<!-- Left Form Card -->
		<section class="nv-card" style="display:flex;flex-direction:column;gap:20px">

			<!-- Quick-fill from saved billers -->
			<div>
				<div class="nv-pb-lbl">
					<span>Quick-fill from saved billers</span>
					<a href="index.php?page=saved-billers" style="font-size:12px;color:#2B5BFF;font-weight:600">Manage billers</a>
				</div>
				<div class="nv-pb-chips" id="nv-pb-chips"></div>
			</div>

			<!-- Country & Category -->
			<div style="display:flex;flex-direction:column;gap:14px">
				<div>
					<div class="nv-pb-lbl"><span>Country</span></div>
					<button type="button" class="nv-cm-trigger" id="nv-pb-ccbtn">
						<img src="<?= htmlspecialchars($nvBillCountries[$initCc]['flag'], ENT_QUOTES, 'UTF-8') ?>" alt="" class="nv-cm-flag" id="nv-pb-flag">
						<span class="nv-cm-trigger__name" id="nv-pb-cname"><?= htmlspecialchars($nvBillCountries[$initCc]['name'], ENT_QUOTES, 'UTF-8') ?></span>
						<span class="nv-cm-trigger__dial" id="nv-pb-ccode"><?= htmlspecialchars($initCc, ENT_QUOTES, 'UTF-8') ?></span>
					</button>
				</div>

				<div>
					<div class="nv-pb-lbl"><span>Bill category</span></div>
					<div class="nv-pb-cats" id="nv-pb-cats">
						<?php foreach ($nvBillCategories as $catKey => $catLabel): ?>
							<button type="button" class="nv-pb-cat<?= $catKey === $initCat ? ' is-active' : '' ?>" data-pb-cat="<?= htmlspecialchars($catKey, ENT_QUOTES, 'UTF-8') ?>">
								<?= htmlspecialchars($catLabel, ENT_QUOTES, 'UTF-8') ?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<!-- Real Provider Selector -->
			<div>
				<div class="nv-pb-lbl"><span>Service provider</span></div>
				<div class="nv-pb-providers" id="nv-pb-providers"></div>
			</div>

			<!-- Dynamic ID Field + Verify -->
			<div>
				<div class="nv-pb-lbl">
					<span id="nv-pb-idlbl">Meter number</span>
					<span style="font-size:11.5px;color:var(--nv-muted)" id="nv-pb-prov-hint"></span>
				</div>
				<div class="nv-pb-idrow">
					<input type="text" id="nv-pb-account" class="nv-pb-idinput" placeholder="Enter meter or account number" value="<?= htmlspecialchars($initAccount, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
					<button type="button" class="nv-pb-verify-btn" id="nv-pb-verify">Verify</button>
				</div>
				<div class="nv-pb-verified" id="nv-pb-verified" hidden>
					<div>
						<b id="nv-pb-cust-name">-</b>
						<small id="nv-pb-cust-sub">Account verified</small>
					</div>
					<span class="nv-pill is-good">Verified</span>
				</div>
			</div>

			<!-- Packages OR Custom USD Amount -->
			<div id="nv-pb-pkg-wrap" hidden>
				<div class="nv-pb-lbl"><span>Select plan / bouquet</span></div>
				<div class="nv-pb-pkgs" id="nv-pb-pkgs"></div>
			</div>

			<div id="nv-pb-amt-wrap">
				<div class="nv-pb-lbl">
					<span>Amount (USD value)</span>
				</div>
				<div class="nv-rcg-amts" id="nv-pb-presets">
					<?php foreach ([10, 25, 50, 100] as $p): ?>
						<button type="button" class="nv-rcg-amt<?= $p === 25 ? ' is-active' : '' ?>" data-pb-amt="<?= $p ?>"><?= nv_fmt_local((float) $p) ?></button>
					<?php endforeach; ?>
				</div>
				<div class="nv-rcg-custom">
					<span style="font-family:var(--nv-mono);font-weight:700;color:var(--nv-muted);font-size:12px">USD</span>
					<input type="number" id="nv-pb-usd" min="1" max="2000" step="0.5" value="25">
					<small id="nv-pb-local-hint"><?= nv_fmt_local($initUsd) ?></small>
				</div>
			</div>

			<!-- Optional Save as Recurring Biller -->
			<div class="nv-pb-savebox">
				<label class="nv-pb-savechk">
					<input type="checkbox" id="nv-pb-savechk">
					<span>Save as recurring biller</span>
				</label>
				<input type="text" id="nv-pb-savelbl" class="nv-pb-idinput" style="height:40px;font-family:inherit;font-size:13px" placeholder="Biller nickname (e.g. Home Meter, Office DStv)" hidden>
			</div>

		</section>

		<!-- Right Column: Deep Navy Live Bill Summary -->
		<aside style="display:flex;flex-direction:column;gap:14px">
			<section class="nv-rcg-navy">
				<div class="nv-rcg-navy__top">
					<span style="font-size:13px;font-weight:600">Live bill summary</span>
					<span class="nv-rcg-navy__tag">Instant settle</span>
				</div>
				<div class="nv-rcg-navy__hero">
					<small>Total to pay</small>
					<b id="nv-pb-sum-total"><?= nv_fmt_local($initUsd + $initFee) ?></b>
					<span id="nv-pb-sum-usd"><?= htmlspecialchars($defaultWallet, ENT_QUOTES, 'UTF-8') ?> wallet debit</span>
				</div>
				<div style="margin-bottom:14px">
					<label for="nv-pb-wallet" style="display:block;font-size:11.5px;color:rgba(255,255,255,0.72);margin-bottom:5px">Pay from wallet</label>
					<select id="nv-pb-wallet" aria-label="Choose wallet currency" style="width:100%;height:38px;padding:0 10px;border-radius:10px;border:1px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);color:#FFFFFF;font:600 12.5px/1 var(--nv-mono);outline:0;cursor:pointer"></select>
				</div>
				<div class="nv-rcg-navy__dl">
					<div><span>Provider</span><b id="nv-pb-sum-prov">-</b></div>
					<div><span>Account</span><b id="nv-pb-sum-acc">-</b></div>
					<div><span>Customer</span><b id="nv-pb-sum-cust">Not verified</b></div>
					<div><span>Amount</span><b id="nv-pb-sum-amt"><?= nv_fmt_local($initUsd) ?></b></div>
					<div><span>Fee</span><b id="nv-pb-sum-fee"><?= nv_fmt_local($initFee) ?></b></div>
					<div><span>Wallet debit</span><b id="nv-pb-sum-debit">-</b></div>
					<div><span>Available balance</span><b id="nv-pb-sum-bal">-</b></div>
				</div>
				<div id="nv-pb-warn" hidden style="margin-bottom:10px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.18);border:1px solid rgba(248,113,113,0.45);color:#FECACA;font-size:12px;line-height:1.35"></div>
				<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-pb-pay" style="width:100%;height:46px;font-size:14px">
					Pay bill now
				</button>
			</section>

			<div class="nv-footnote">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
				<span>Electricity top-ups carry a <?= nv_fmt_local(0.50) ?> processing fee and generate an instant prepaid meter token.</span>
			</div>
		</aside>

	</div>
</div>

<!-- Instant Confirmation Modal -->
<div class="nv-qmodal" id="nv-pb-done-modal" aria-hidden="true">
	<div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-pb-done-title" style="max-width:440px;padding:26px">
		<button type="button" class="nv-qmodal__close" id="nv-pb-done-close" aria-label="Close">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
		<div style="text-align:center">
			<span class="nv-pill is-good" style="margin-bottom:10px">Payment successful</span>
			<h3 id="nv-pb-done-title" style="margin:0;font-size:20px;font-weight:700;color:var(--nv-ink)">Bill paid</h3>
			<p id="nv-pb-done-sub" style="margin:6px 0 0;font-size:13px;color:var(--nv-muted)"></p>
		</div>

		<div class="nv-pb-tokenbox" id="nv-pb-done-tokenwrap" hidden>
			<small>Prepaid electricity token</small>
			<b id="nv-pb-done-token"></b>
			<button type="button" class="nv-link-pill" id="nv-pb-copy-token" style="margin-top:10px;height:30px;padding:0 14px;font-size:12px">Copy token</button>
		</div>

		<div style="display:flex;flex-direction:column;gap:8px;padding:14px 0;margin:14px 0;border-top:1px solid var(--nv-line);border-bottom:1px solid var(--nv-line);font-size:13px">
			<div style="display:flex;justify-content:space-between"><span style="color:var(--nv-muted)">Account</span><b id="nv-pb-done-acc" style="font-family:var(--nv-mono)"></b></div>
			<div style="display:flex;justify-content:space-between"><span style="color:var(--nv-muted)">Total paid</span><b id="nv-pb-done-amt"></b></div>
			<div style="display:flex;justify-content:space-between"><span style="color:var(--nv-muted)">Reference</span><b id="nv-pb-done-ref" style="font-family:var(--nv-mono)"></b></div>
		</div>

		<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
			<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pb-done-rcp" data-rcp-open="" style="height:42px">Receipt</button>
			<a href="index.php?page=bill-history" class="nv-pbtn nv-pbtn--add" style="height:42px;text-align:center">View history</a>
		</div>
	</div>
</div>

<div class="nv-toast" id="nv-pb-toast" role="status" aria-live="polite"></div>

<script>
(function () {
	'use strict';
	const COUNTRIES  = <?= json_encode($nvBillCountries) ?>;
	const CATEGORIES = <?= json_encode($nvBillCategories) ?>;
	const PROVIDERS  = <?= json_encode($nvBillProviders) ?>;
	const BILLERS_SEED = <?= json_encode($nvSavedBillersSeed) ?>;
	const HISTORY_SEED = <?= json_encode($nvBillHistorySeed) ?>;

	const BILLERS_KEY = 'nv_saved_billers_v1';
	const HISTORY_KEY = 'nv_bill_history_v1';

	const rate = <?= json_encode((float) ($nvCurMeta['rate'] ?? 1)) ?>;
	const sym  = <?= json_encode((string) ($nvCurMeta['symbol'] ?? '$')) ?>;
	const dec  = <?= json_encode((int) ($nvCurMeta['decimals'] ?? 2)) ?>;
	const W    = window.nvCustomerWallets;
	const API  = window.nvCustomerApi;

	const fmtLocal = (usd) => sym + (Number(usd || 0) * rate).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });

	function loadStore(key, seed) {
		try {
			const raw = localStorage.getItem(key);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (Array.isArray(parsed) && parsed.length) return parsed;
			}
		} catch (e) {}
		return seed.slice();
	}
	function saveStore(key, arr) {
		try { localStorage.setItem(key, JSON.stringify(arr)); } catch (e) {}
	}

	let savedBillers = loadStore(BILLERS_KEY, BILLERS_SEED);
	let billHistory  = loadStore(HISTORY_KEY, HISTORY_SEED);

	const state = {
		cc: <?= json_encode($initCc) ?>,
		cat: <?= json_encode($initCat) ?>,
		providerSlug: <?= json_encode($initBiller) ?>,
		account: <?= json_encode($initAccount) ?>,
		verifiedName: '',
		pkgIdx: 0,
		usd: 25.00
	};

	const chipsEl     = document.getElementById('nv-pb-chips');
	const ccBtn       = document.getElementById('nv-pb-ccbtn');
	const flagEl      = document.getElementById('nv-pb-flag');
	const cnameEl     = document.getElementById('nv-pb-cname');
	const ccodeEl     = document.getElementById('nv-pb-ccode');
	const catBtns     = Array.from(document.querySelectorAll('[data-pb-cat]'));
	const provWrap    = document.getElementById('nv-pb-providers');
	const idLbl       = document.getElementById('nv-pb-idlbl');
	const provHint    = document.getElementById('nv-pb-prov-hint');
	const accInput    = document.getElementById('nv-pb-account');
	const verifyBtn   = document.getElementById('nv-pb-verify');
	const verifiedBox = document.getElementById('nv-pb-verified');
	const custNameEl  = document.getElementById('nv-pb-cust-name');
	const custSubEl   = document.getElementById('nv-pb-cust-sub');
	const pkgWrap     = document.getElementById('nv-pb-pkg-wrap');
	const pkgsEl      = document.getElementById('nv-pb-pkgs');
	const amtWrap     = document.getElementById('nv-pb-amt-wrap');
	const usdInput    = document.getElementById('nv-pb-usd');
	const presetBtns  = Array.from(document.querySelectorAll('[data-pb-amt]'));
	const localHint   = document.getElementById('nv-pb-local-hint');
	const saveChk     = document.getElementById('nv-pb-savechk');
	const saveLbl     = document.getElementById('nv-pb-savelbl');
	const walletSel   = document.getElementById('nv-pb-wallet');
	const warnEl      = document.getElementById('nv-pb-warn');
	const payBtn      = document.getElementById('nv-pb-pay');
	const toastEl     = document.getElementById('nv-pb-toast');

	function syncWalletSelect(preferred) {
		if (walletSel && W) {
			W.syncSelect(walletSel, preferred || walletSel.value || W.defaultCode);
			walletSel.querySelectorAll('option').forEach((o) => {
				o.style.background = '#061B52';
				o.style.color = '#FFFFFF';
			});
		}
	}
	syncWalletSelect(W ? W.defaultCode : 'NGN');

	let toastTimer;
	const showToast = (msg) => {
		toastEl.textContent = msg;
		toastEl.classList.add('is-show');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2400);
	};

	const getProv = () => PROVIDERS.find((p) => p.slug === state.providerSlug) || null;

	function renderChips() {
		chipsEl.innerHTML = '';
		if (!savedBillers.length) {
			chipsEl.innerHTML = '<span style="font-size:12.5px;color:var(--nv-muted)">No saved billers yet.</span>';
			return;
		}
		savedBillers.forEach((b) => {
			const c = COUNTRIES[b.cc] || {};
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'nv-pb-chip' + (state.providerSlug === b.provider && state.account === b.account ? ' is-active' : '');
			btn.innerHTML = `${c.flag ? `<img src="${c.flag}" alt="">` : ''}<span>${b.label}</span><small>${b.account}</small>`;
			btn.addEventListener('click', () => {
				state.cc = COUNTRIES[b.cc] ? b.cc : 'NG';
				state.cat = CATEGORIES[b.cat] ? b.cat : 'electricity';
				state.providerSlug = b.provider;
				state.account = b.account;
				accInput.value = b.account;
				state.verifiedName = b.customer || 'Ada Okafor';
				renderAll();
				showVerified(state.verifiedName, b.providerName || '');
			});
			chipsEl.appendChild(btn);
		});
	}

	function showVerified(name, sub) {
		state.verifiedName = name;
		custNameEl.textContent = name;
		custSubEl.textContent = sub ? `${sub} · Active account` : 'Active account';
		verifiedBox.hidden = false;
		syncSummary();
	}

	function clearVerified() {
		state.verifiedName = '';
		verifiedBox.hidden = true;
		syncSummary();
	}

	function renderCountry() {
		const c = COUNTRIES[state.cc] || COUNTRIES.NG;
		flagEl.src = c.flag || '';
		cnameEl.textContent = c.name || state.cc;
		ccodeEl.textContent = state.cc;
	}

	function renderCategories() {
		const availCats = new Set(PROVIDERS.filter((p) => p.cc === state.cc).map((p) => p.cat));
		if (!availCats.has(state.cat)) {
			state.cat = availCats.values().next().value || 'electricity';
		}
		catBtns.forEach((b) => {
			const k = b.dataset.pbCat;
			b.classList.toggle('is-active', k === state.cat);
			b.classList.toggle('is-empty', !availCats.has(k));
		});
	}

	function renderProviders() {
		const list = PROVIDERS.filter((p) => p.cc === state.cc && p.cat === state.cat);
		provWrap.innerHTML = '';
		if (!list.length) {
			state.providerSlug = '';
			provWrap.innerHTML = '<div style="grid-column:1/-1;padding:14px;border-radius:12px;background:var(--nv-card-2);font-size:13px;color:var(--nv-muted)">No providers for this category in ' + (COUNTRIES[state.cc]?.name || state.cc) + '. Choose another category above.</div>';
			idLbl.textContent = 'Account number';
			provHint.textContent = '';
			renderAmountOrPackages();
			return;
		}
		if (!list.some((p) => p.slug === state.providerSlug)) {
			state.providerSlug = list[0].slug;
		}
		list.forEach((p) => {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'nv-pb-prov' + (p.slug === state.providerSlug ? ' is-active' : '');
			btn.innerHTML = `
				<span class="nv-pb-prov__badge" style="background:${p.color}">${p.mono}</span>
				<span>
					<span class="nv-pb-prov__name">${p.name}</span>
					<span class="nv-pb-prov__sub">${p.packages ? p.packages.length + ' plans available' : 'Custom amount'}</span>
				</span>
			`;
			btn.addEventListener('click', () => {
				state.providerSlug = p.slug;
				state.pkgIdx = 0;
				clearVerified();
				renderProviders();
				renderChips();
			});
			provWrap.appendChild(btn);
		});

		const active = getProv();
		if (active) {
			idLbl.textContent = active.idLabel || 'Account number';
			provHint.textContent = active.name;
		}
		renderAmountOrPackages();
	}

	function renderAmountOrPackages() {
		const p = getProv();
		if (p && Array.isArray(p.packages) && p.packages.length) {
			pkgWrap.hidden = false;
			amtWrap.hidden = true;
			if (state.pkgIdx >= p.packages.length) state.pkgIdx = 0;
			pkgsEl.innerHTML = '';
			p.packages.forEach(([label, price], idx) => {
				const btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'nv-pb-pkg' + (idx === state.pkgIdx ? ' is-active' : '');
				btn.innerHTML = `<span>${label}</span><b>${fmtLocal(price)}</b>`;
				btn.addEventListener('click', () => {
					state.pkgIdx = idx;
					state.usd = Number(price);
					renderAmountOrPackages();
					syncSummary();
				});
				pkgsEl.appendChild(btn);
			});
			state.usd = Number(p.packages[state.pkgIdx][1]);
		} else {
			pkgWrap.hidden = true;
			amtWrap.hidden = false;
			const val = Math.max(1, parseFloat(usdInput.value) || 0);
			state.usd = val;
			localHint.textContent = fmtLocal(val);
		}
		syncSummary();
	}

	function syncSummary() {
		const p = getProv();
		const fee = (state.cat === 'electricity') ? 0.50 : 0.00;
		const amt = Math.max(0, Number(state.usd) || 0);
		const total = amt + fee;
		const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
		const wObj = W ? W.get(walCode) : null;
		const debitNative = W ? W.nativeFromUsd(total, walCode) : total;
		const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(total);
		const availFmt = (W && wObj) ? W.fmtNative(wObj.amount, walCode) : fmtLocal(0);
		const affordable = W ? W.canAfford(total, walCode) : true;

		document.getElementById('nv-pb-sum-total').textContent = debitFmt;
		document.getElementById('nv-pb-sum-usd').textContent   = `${walCode} wallet debit`;
		document.getElementById('nv-pb-sum-prov').textContent  = p ? p.name : '-';
		document.getElementById('nv-pb-sum-acc').textContent   = state.account || '-';
		document.getElementById('nv-pb-sum-cust').textContent  = state.verifiedName || 'Not verified';
		document.getElementById('nv-pb-sum-amt').textContent   = fmtLocal(amt);
		document.getElementById('nv-pb-sum-fee').textContent   = fmtLocal(fee);
		document.getElementById('nv-pb-sum-debit').textContent = debitFmt;
		document.getElementById('nv-pb-sum-bal').textContent   = availFmt;

		if (warnEl) {
			if (!affordable) {
				warnEl.textContent = `Insufficient ${walCode} wallet balance. Need ${debitFmt}, available ${availFmt}.`;
				warnEl.hidden = false;
			} else {
				warnEl.hidden = true;
			}
		}
		if (payBtn) {
			payBtn.disabled = !affordable;
			payBtn.style.opacity = affordable ? '1' : '0.55';
		}
	}

	if (walletSel) walletSel.addEventListener('change', syncSummary);
	window.addEventListener('nv:customer:wallets', () => {
		syncWalletSelect();
		syncSummary();
	});

	function renderAll() {
		renderChips();
		renderCountry();
		renderCategories();
		renderProviders();
		syncSummary();
	}

	ccBtn.addEventListener('click', () => {
		window.nvOpenCountryModal(state.cc, (picked) => {
			state.cc = picked.code;
			state.providerSlug = '';
			clearVerified();
			renderAll();
		}, Object.keys(COUNTRIES));
	});

	catBtns.forEach((b) => {
		b.addEventListener('click', () => {
			state.cat = b.dataset.pbCat;
			state.providerSlug = '';
			clearVerified();
			renderAll();
		});
	});

	accInput.addEventListener('input', () => {
		state.account = accInput.value.trim();
		clearVerified();
		renderChips();
	});

	const sampleNames = ['Ada Okafor', 'Chinedu Eze', 'Kofi Mensah', 'Amina Njoroge', 'Thabo Mokoena', 'David Smith'];
	function resolveCustomerName(acc) {
		const match = savedBillers.find((b) => b.account === acc && b.provider === state.providerSlug);
		if (match && match.customer) return match.customer;
		let sum = 0;
		for (let i = 0; i < acc.length; i++) sum += acc.charCodeAt(i);
		return sampleNames[sum % sampleNames.length];
	}

	verifyBtn.addEventListener('click', async () => {
		const acc = accInput.value.trim();
		if (acc.length < 5) {
			showToast('Enter a valid account or meter number');
			accInput.focus();
			return;
		}
		state.account = acc;
		const p = getProv();
		try {
			if (API) {
				await API.dispatch('bills.verify', {
					country: state.cc,
					category: state.cat,
					provider: p ? p.slug : state.providerSlug,
					account: acc,
				});
			}
			showVerified(resolveCustomerName(acc), p ? p.name : '');
		} catch (err) {
			showToast((err && err.message) || 'Could not verify account');
		}
	});

	presetBtns.forEach((b) => {
		b.addEventListener('click', () => {
			usdInput.value = b.dataset.pbAmt;
			presetBtns.forEach((x) => x.classList.toggle('is-active', x === b));
			state.usd = parseFloat(b.dataset.pbAmt);
			localHint.textContent = fmtLocal(state.usd);
			syncSummary();
		});
	});

	usdInput.addEventListener('input', () => {
		const v = String(usdInput.value);
		presetBtns.forEach((x) => x.classList.toggle('is-active', x.dataset.pbAmt === v));
		state.usd = Math.max(0, parseFloat(usdInput.value) || 0);
		localHint.textContent = fmtLocal(state.usd);
		syncSummary();
	});

	saveChk.addEventListener('change', () => {
		saveLbl.hidden = !saveChk.checked;
		if (saveChk.checked) saveLbl.focus();
	});

	function generateToken() {
		const g = () => String(Math.floor(1000 + Math.random() * 9000));
		return `${g()}-${g()}-${g()}-${g()}-${g()}`;
	}

	const doneModal = document.getElementById('nv-pb-done-modal');
	const closeDone = () => {
		doneModal.classList.remove('is-open');
		doneModal.setAttribute('aria-hidden', 'true');
	};
	document.getElementById('nv-pb-done-close').addEventListener('click', closeDone);
	doneModal.addEventListener('click', (e) => { if (e.target === doneModal) closeDone(); });

	document.getElementById('nv-pb-copy-token').addEventListener('click', () => {
		const tok = document.getElementById('nv-pb-done-token').textContent;
		if (!tok) return;
		navigator.clipboard?.writeText(tok).then(() => showToast('Token copied to clipboard')).catch(() => showToast('Token ready: ' + tok));
	});

	const doneRcpBtn = document.getElementById('nv-pb-done-rcp');
	doneRcpBtn.addEventListener('click', () => {
		closeDone();
		try { window.nvOpenReceipt(JSON.parse(doneRcpBtn.dataset.rcpOpen)); } catch (e) {}
	});

	payBtn.addEventListener('click', async () => {
		const p = getProv();
		if (!p) { showToast('Select a service provider'); return; }
		const acc = accInput.value.trim();
		if (acc.length < 5) { showToast('Enter a valid meter or account number'); accInput.focus(); return; }
		state.account = acc;

		if (!state.verifiedName) {
			showVerified(resolveCustomerName(acc), p.name);
		}

		const amt = Math.max(0, Number(state.usd) || 0);
		if (amt < 1) { showToast('Enter an amount of at least ' + fmtLocal(1)); return; }
		const fee = (state.cat === 'electricity') ? 0.50 : 0.00;
		const total = amt + fee;
		const walCode = walletSel ? walletSel.value : (W ? W.defaultCode : 'NGN');
		if (W && !W.canAfford(total, walCode)) {
			showToast(`Insufficient ${walCode} wallet balance`);
			syncSummary();
			return;
		}

		const debitNative = W ? W.nativeFromUsd(total, walCode) : total;
		const debitFmt = W ? W.fmtNative(debitNative, walCode) : fmtLocal(total);
		const isElec = state.cat === 'electricity';
		const token = isElec ? generateToken() : '';
		const detail = (p.packages && p.packages[state.pkgIdx]) ? p.packages[state.pkgIdx][0] : (isElec ? 'Prepaid Power Top-up' : 'Bill Payment');
		const id = 'BIL-' + Math.floor(7100 + Math.random() * 2800);
		const ref = 'TXN-' + Math.floor(991000 + Math.random() * 89000);
		const today = new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });

		payBtn.disabled = true;
		try {
			if (API) {
				await API.dispatch('bills.pay', {
					country: state.cc,
					category: state.cat,
					provider: p.slug,
					provider_name: p.name,
					account: acc,
					customer: state.verifiedName,
					detail,
					amount_usd: amt,
					fee_usd: fee,
					total_usd: total,
					wallet: walCode,
					amount_native: debitNative,
				});
			}
			if (W && !W.debitUsd(total, walCode)) {
				showToast(`Insufficient ${walCode} wallet balance`);
				syncSummary();
				return;
			}
			syncWalletSelect(walCode);
			syncSummary();
		} catch (err) {
			showToast((err && err.message) || 'Bill payment failed');
			syncSummary();
			return;
		}

		const entry = {
			id,
			ref,
			date: today,
			cc: state.cc,
			cat: state.cat,
			providerName: p.name,
			account: acc,
			detail,
			token,
			usd: amt,
			fee,
			wallet: walCode,
			status: 'Completed'
		};
		billHistory.unshift(entry);
		saveStore(HISTORY_KEY, billHistory);

		if (saveChk.checked) {
			const lbl = saveLbl.value.trim() || `${p.mono} ${acc.slice(-4)}`;
			const blr = {
				id: 'BLR-' + Math.floor(200 + Math.random() * 799),
				label: lbl,
				cc: state.cc,
				cat: state.cat,
				provider: p.slug,
				providerName: p.name,
				account: acc,
				customer: state.verifiedName
			};
			savedBillers = [blr, ...savedBillers.filter((x) => !(x.provider === p.slug && x.account === acc))];
			saveStore(BILLERS_KEY, savedBillers);
			if (API) {
				API.dispatch('bills.save_biller', blr).catch(() => {});
			}
			renderChips();
		}

		const rcpPayload = {
			inv: ref,
			order: id,
			ref,
			item: `${p.name} · ${detail} (${acc})`,
			date: today,
			method: `${walCode} Wallet`,
			billedTo: state.verifiedName,
			localSub: W ? W.fmtNative(W.nativeFromUsd(amt, walCode), walCode) : fmtLocal(amt),
			localFee: W ? W.fmtNative(W.nativeFromUsd(fee, walCode), walCode) : fmtLocal(fee),
			localTotal: debitFmt
		};

		document.getElementById('nv-pb-done-sub').textContent = `${p.name} · ${detail}`;
		document.getElementById('nv-pb-done-acc').textContent = acc;
		document.getElementById('nv-pb-done-amt').textContent = `${debitFmt} (${walCode})`;
		document.getElementById('nv-pb-done-ref').textContent = ref;

		const tokWrap = document.getElementById('nv-pb-done-tokenwrap');
		if (token) {
			document.getElementById('nv-pb-done-token').textContent = token;
			tokWrap.hidden = false;
		} else {
			tokWrap.hidden = true;
		}

		doneRcpBtn.dataset.rcpOpen = JSON.stringify(rcpPayload);
		doneModal.classList.add('is-open');
		doneModal.setAttribute('aria-hidden', 'false');
	});

	renderAll();
	if (state.account.length >= 5 && getProv()) {
		showVerified(resolveCustomerName(state.account), getProv().name);
	}
})();
</script>
