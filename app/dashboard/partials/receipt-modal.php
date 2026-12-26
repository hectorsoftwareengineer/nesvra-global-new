<?php
/**
 * NESVRA printed receipt (self-contained)
 * File: app/dashboard/partials/receipt-modal.php
 *
 * One file holds the markup, scoped CSS, print rules, the "printing out of a slot" animation
 * and the PNG exporter. The PNG is the receipt only (logo + favicon included, no extra margin).
 *
 * Usage on any dashboard page (unchanged):
 *   require __DIR__ . '/../partials/receipt-modal.php';
 *   window.nvOpenReceipt({ inv, order, ref, item, date, method, localSub, localFee, localTotal, billedTo? });
 *   or any element with data-rcp-open='{"inv":"..."}'
 *
 * Set these before the require if your paths differ:
 *   $nvRcpLogo    = '../../assets/img/brand/nesvra-logo.png';
 *   $nvRcpFavicon = '../../assets/img/brand/nesvra-favicon.png';
 */
if (defined('NV_RECEIPT_MODAL_RENDERED')) {
    return;
}
define('NV_RECEIPT_MODAL_RENDERED', true);

$nvRcpLogo         = $nvRcpLogo    ?? '../../assets/img/brand/nesvra-logo.png';
$nvRcpFavicon      = $nvRcpFavicon ?? '../../assets/img/brand/nesvra-favicon.png';
$nvRcpDefaultBilled = (string) ($nvUser['name'] ?? 'Ada Okafor');
$nvRcpE = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<style>
.rc-wrap { --rc-ink: #111111; --rc-mute: #6b6f76; --rc-line: #111111; --rc-mono: ui-monospace, "SFMono-Regular", "JetBrains Mono", Menlo, Consolas, monospace; }

/* ---------- printer slot ---------- */
.rc-slot {
	position: relative; z-index: 3; height: 24px; border-radius: 9px;
	background: linear-gradient(180deg, #f4f6f8 0%, #c5cad1 42%, #8a9099 58%, #dfe3e8 100%);
	box-shadow: 0 8px 18px -8px rgba(0, 0, 0, .55), inset 0 1px 0 rgba(255, 255, 255, .9);
}
.rc-slot::before {
	content: ""; position: absolute; left: 12px; right: 12px; top: 8px; height: 9px; border-radius: 3px;
	background: linear-gradient(180deg, #050607, #1b1e22); box-shadow: inset 0 2px 3px rgba(0, 0, 0, .9);
}
.rc-slot::after {
	content: ""; position: absolute; left: 7px; right: 7px; bottom: 3px; height: 1px; background: rgba(255, 255, 255, .55);
}

/* ---------- paper window: paper slides down out of the slot ---------- */
.rc-window { position: relative; z-index: 2; margin: -9px 14px 0; overflow: hidden; padding-bottom: 6px; }
.rc-window::before {
	content: ""; position: absolute; left: 0; right: 0; top: 0; height: 18px; z-index: 4; pointer-events: none;
	background: linear-gradient(180deg, rgba(0, 0, 0, .28), rgba(0, 0, 0, 0));
}
.rc-paper {
	position: relative; color: var(--rc-ink); font-family: var(--rc-mono); font-size: 12px; line-height: 1.4;
	padding: 30px 24px 40px;
	background: linear-gradient(#fff, #fff) 0 0 / 100% calc(100% - 11px) no-repeat;
	filter: drop-shadow(0 18px 20px rgba(0, 0, 0, .28));
	clip-path: inset(0 0 100% 0);
}
.rc-paper::after {
	content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 12px;
	background: linear-gradient(135deg, #fff 50%, transparent 50%) 0 0 / 12px 12px repeat-x,
	            linear-gradient(225deg, #fff 50%, transparent 50%) 0 0 / 12px 12px repeat-x;
}
.nv-rcp-open .rc-paper { animation: rc-feed 2.6s steps(72, end) .2s both; }
.nv-rcp-open .rc-actions { animation: rc-fade .5s ease 2.7s both; }
@keyframes rc-feed { from { clip-path: inset(0 0 100% 0); } to { clip-path: inset(0 0 -40px 0); } }
@keyframes rc-fade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

/* ---------- paper content ---------- */
.rc-strip { position: absolute; left: 24px; right: 24px; top: 8px; height: 10px; opacity: .85; }
.rc-strip svg, .rc-code svg { display: block; width: 100%; height: 100%; }
.rc-brand { display: flex; flex-direction: column; align-items: center; gap: 10px; padding-top: 6px; }
.rc-fav { width: 40px; height: 40px; border-radius: 10px; object-fit: contain; }
.rc-logo { height: 24px; width: auto; max-width: 70%; object-fit: contain; }
.rc-wordmark { font: 800 22px/1 inherit; font-family: inherit; letter-spacing: .14em; }
.rc-tag { margin-top: 14px; text-align: center; font-size: 10.5px; letter-spacing: .22em; text-transform: uppercase; color: var(--rc-mute); }
.rc-amt {
	display: block; margin-top: 8px; text-align: center; font: 800 46px/1 var(--font-heading, "Figtree", system-ui, sans-serif);
	letter-spacing: -.04em; font-variant-numeric: tabular-nums;
}
.rc-ok { display: flex; justify-content: center; margin-top: 12px; }
.rc-ok span { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; background: #e8f8ee; color: #15803d; font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
.rc-date { margin-top: 12px; text-align: center; color: var(--rc-mute); }
.rc-hr { margin: 18px 0; border: 0; border-top: 1px dashed var(--rc-line); }
.rc-rows { margin: 0; display: flex; flex-direction: column; gap: 9px; }
.rc-rows > div { display: flex; align-items: baseline; justify-content: space-between; gap: 14px; }
.rc-rows dt { color: var(--rc-mute); text-transform: uppercase; font-size: 10.5px; letter-spacing: .06em; white-space: nowrap; }
.rc-rows dd { margin: 0; min-width: 0; text-align: right; font-weight: 600; overflow-wrap: anywhere; }
.rc-total { display: flex; align-items: baseline; justify-content: space-between; font-weight: 800; font-size: 15px; }
.rc-total span:first-child { font-size: 11px; letter-spacing: .1em; text-transform: uppercase; }
.rc-thanks { text-align: center; letter-spacing: .08em; font-size: 11.5px; }
.rc-code { height: 46px; margin-top: 16px; }
.rc-foot { margin-top: 16px; text-align: center; }
.rc-foot b { display: block; font: 700 12px/1.3 inherit; font-family: inherit; letter-spacing: .08em; text-transform: uppercase; }
.rc-foot span { display: block; margin-top: 3px; color: var(--rc-mute); font-size: 10.5px; }

.rc-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px; padding: 0 14px; }

#nv-rcp-modal { overflow-y: auto; }
.rc-wrap { margin: auto; }
@media (max-height: 820px) {
	.rc-paper { padding: 24px 22px 34px; }
	.rc-fav { width: 32px; height: 32px; }
	.rc-brand { gap: 7px; }
	.rc-tag { margin-top: 10px; }
	.rc-amt { font-size: 38px; margin-top: 6px; }
	.rc-ok, .rc-date { margin-top: 9px; }
	.rc-hr { margin: 13px 0; }
	.rc-rows { gap: 6px; }
	.rc-code { height: 36px; margin-top: 12px; }
	.rc-foot { margin-top: 12px; }
	.rc-actions { margin-top: 12px; }
}
@media (prefers-reduced-motion: reduce) {
	.rc-paper { clip-path: none; }
	.nv-rcp-open .rc-paper, .nv-rcp-open .rc-actions { animation: none; }
}
@media print {
	body * { visibility: hidden !important; }
	#nv-opay-rcp, #nv-opay-rcp * { visibility: visible !important; }
	.rc-slot, .rc-window::before { display: none !important; }
	.rc-window { overflow: visible !important; margin: 0 !important; position: fixed !important; inset: 24px auto auto 50% !important; transform: translateX(-50%) !important; width: 400px !important; }
	.rc-paper { animation: none !important; clip-path: none !important; filter: none !important; }
}
</style>

<div class="nv-qmodal" id="nv-rcp-modal" aria-hidden="true">
    <div class="nv-qmodal__box rc-wrap" role="dialog" aria-modal="true" aria-labelledby="nv-rm-inv" style="max-width:440px;background:transparent;box-shadow:none;overflow:visible">
        <button type="button" class="nv-qmodal__close" id="nv-rm-close" aria-label="Close" style="background:#FFFFFF;color:#151515;top:-12px;right:-12px;box-shadow:0 6px 18px rgba(0,0,0,0.18);z-index:5">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="rc-slot" aria-hidden="true"></div>

        <div class="rc-window">
            <div class="rc-paper" id="nv-opay-rcp">
                <div class="rc-strip" id="nv-rm-strip" aria-hidden="true"></div>

                <div class="rc-brand">
                    <img class="rc-fav" id="nv-rm-fav" src="<?= $nvRcpE($nvRcpFavicon) ?>" alt="" onerror="this.style.display='none'">
                    <img class="rc-logo" id="nv-rm-logo" src="<?= $nvRcpE($nvRcpLogo) ?>" alt="NESVRA Global" onerror="this.style.display='none';document.getElementById('nv-rm-word').style.display='block'">
                    <span class="rc-wordmark" id="nv-rm-word" style="display:none">NESVRA</span>
                </div>

                <div class="rc-tag">Payment receipt</div>
                <b class="rc-amt" id="nv-rm-total">$0.00</b>
                <div class="rc-ok"><span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Successful
                </span></div>
                <div class="rc-date" id="nv-rm-date">Date issued</div>

                <hr class="rc-hr">

                <dl class="rc-rows">
                    <div><dt>Item</dt><dd id="nv-rm-item"></dd></div>
                    <div><dt>Billed to</dt><dd id="nv-rm-billed">Ada Okafor</dd></div>
                    <div><dt>Invoice</dt><dd id="nv-rm-inv"></dd></div>
                    <div><dt>Order ref</dt><dd id="nv-rm-order"></dd></div>
                    <div><dt>Transaction</dt><dd id="nv-rm-ref"></dd></div>
                    <div><dt>Method</dt><dd id="nv-rm-method"></dd></div>
                    <div><dt>Subtotal</dt><dd id="nv-rm-sub"></dd></div>
                    <div><dt>Fee</dt><dd id="nv-rm-fee"></dd></div>
                </dl>

                <hr class="rc-hr">
                <div class="rc-total"><span>Total paid</span><span id="nv-rm-total2"></span></div>
                <hr class="rc-hr">

                <div class="rc-thanks">######## THANK YOU ########</div>
                <div class="rc-code" id="nv-rm-code" aria-hidden="true"></div>

                <div class="rc-foot">
                    <b>NESVRA Global</b>
                    <span>Official digital receipt &middot; support@nesvra.example</span>
                </div>
            </div>
        </div>

        <div class="rc-actions">
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-rm-img" style="background:#FFFFFF;color:#151515;height:42px;box-shadow:0 6px 18px rgba(0,0,0,0.12)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Download Image
            </button>
            <button type="button" class="nv-pbtn nv-pbtn--add" onclick="window.print()" style="height:42px;box-shadow:0 6px 18px rgba(255,138,0,0.32)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download PDF
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';
    const modal = document.getElementById('nv-rcp-modal');
    if (!modal || modal.dataset.bound) return;
    modal.dataset.bound = '1';

    let activeRcp = null;
    const $ = (id) => document.getElementById(id);
    const close = () => { modal.classList.remove('is-open', 'nv-rcp-open'); modal.setAttribute('aria-hidden', 'true'); };

    $('nv-rm-close')?.addEventListener('click', close);
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });

    /* Deterministic barcode from a string (same bars on screen and in the PNG) */
    function bars(seed) {
        let h = 2166136261;
        for (const ch of String(seed || 'NESVRA')) { h ^= ch.charCodeAt(0); h = Math.imul(h, 16777619); }
        let s = h >>> 0;
        const rnd = () => { s = (Math.imul(s, 1664525) + 1013904223) >>> 0; return s / 4294967296; };
        const out = []; let total = 0;
        while (total < 130) { const w = 1 + Math.floor(rnd() * 3.99); out.push(w); total += w; }
        return { out, total };
    }
    function barsSvg(seed) {
        const b = bars(seed); let x = 0, d = '';
        b.out.forEach((w, i) => { if (i % 2 === 0) d += `<rect x="${x}" y="0" width="${w}" height="10" />`; x += w; });
        return `<svg viewBox="0 0 ${b.total} 10" preserveAspectRatio="none" fill="#111">${d}</svg>`;
    }

    window.nvOpenReceipt = function (d) {
        if (!d) return;
        activeRcp = d;
        const set = (id, v) => { const el = $(id); if (el) el.textContent = v; };
        set('nv-rm-inv', d.inv || '');
        set('nv-rm-date', d.date || '');
        set('nv-rm-ref', d.ref || '');
        set('nv-rm-item', d.item || '');
        set('nv-rm-billed', d.billedTo || DEFAULT_BILLED);
        set('nv-rm-sub', d.localSub || d.localTotal || '');
        set('nv-rm-order', d.order || '');
        set('nv-rm-method', d.method || '');
        set('nv-rm-fee', d.localFee || '$0.00');
        set('nv-rm-total', d.localTotal || '');
        set('nv-rm-total2', d.localTotal || '');
        $('nv-rm-strip').innerHTML = barsSvg('top' + (d.ref || d.inv));
        $('nv-rm-code').innerHTML = barsSvg(d.ref || d.inv || d.order);

        /* restart the print animation every time */
        modal.classList.remove('nv-rcp-open');
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        void modal.offsetWidth;
        modal.classList.add('nv-rcp-open');
        fit();
    };

    /* Shrink the whole receipt so it always fits the window height (nothing cut off) */
    function fit() {
        const box = modal.querySelector('.rc-wrap');
        if (!box || !modal.classList.contains('is-open')) return;
        box.style.zoom = '';
        const avail = window.innerHeight - 28, h = box.offsetHeight;
        if (h > avail) box.style.zoom = Math.max(.5, avail / h).toFixed(3);
    }
    window.addEventListener('resize', fit);

    const RCP_ICO = '<span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>';

    window.nvEnhanceReceiptButtons = function (root) {
        const scope = root || document;
        scope.querySelectorAll('button[data-rcp-open]').forEach((b) => {
            if (b.classList.contains('nv-rcp-btn') || b.classList.contains('nv-pbtn--add')) return;
            if (b.dataset.rcpRaw === '1') return;
            b.classList.remove('nv-link-pill', 'nv-bk-act-rcp', 'nv-pbtn', 'nv-pbtn--ghost');
            b.classList.add('nv-rcp-btn');
            b.style.removeProperty('height');
            b.style.removeProperty('padding');
            b.style.removeProperty('font-size');
            b.innerHTML = RCP_ICO + '<span>View receipt</span>';
        });
    };

    window.nvEnhanceReceiptButtons(document);

    if (window.MutationObserver) {
        let rcpQueued = false;
        const rcpObs = new MutationObserver(() => {
            if (rcpQueued) return;
            rcpQueued = true;
            requestAnimationFrame(() => {
                rcpQueued = false;
                window.nvEnhanceReceiptButtons(document);
            });
        });
        rcpObs.observe(document.body, { childList: true, subtree: true });
    }

    const DEFAULT_BILLED = <?= json_encode($nvRcpDefaultBilled, JSON_HEX_TAG) ?>;

    document.addEventListener('click', (e) => {
        const b = e.target.closest('[data-rcp-open]');
        if (!b) return;
        const raw = (b.dataset.rcpOpen || '').trim();
        if (raw && raw.startsWith('{')) {
            try { window.nvOpenReceipt(JSON.parse(raw)); } catch (err) {}
            return;
        }
        const total = b.dataset.rcpTotal || (b.dataset.rcpUsd ? '$' + Number(b.dataset.rcpUsd).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '');
        window.nvOpenReceipt({
            inv: b.dataset.rcpInv || b.dataset.rcpId || '',
            order: b.dataset.rcpOrder || b.dataset.rcpId || '',
            ref: b.dataset.rcpRef || '',
            item: b.dataset.rcpItem || '',
            date: b.dataset.rcpDate || '',
            method: b.dataset.rcpMethod || '',
            localSub: b.dataset.rcpSub || total,
            localFee: b.dataset.rcpFee || '$0.00',
            localTotal: total,
            billedTo: b.dataset.rcpBilled || b.dataset.rcpRecipient || DEFAULT_BILLED,
        });
    });

    /* ---------- PNG export: the receipt only, no extra space ---------- */
    $('nv-rm-img')?.addEventListener('click', () => {
        if (!activeRcp) return;
        const d = activeRcp;
        const render = (useImgs) => {
        const S = 2, W = 400, H = 730, TOOTH = 12, PAD = 28, INK = '#111111', MUTE = '#6b6f76';
        const MONO = 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';
        const HEAD = 'Figtree, system-ui, -apple-system, "Segoe UI", sans-serif';

        const cv = document.createElement('canvas');
        cv.width = W * S; cv.height = H * S;
        const ctx = cv.getContext('2d');
        ctx.scale(S, S);

        /* paper with zig-zag bottom edge (outside the paper stays transparent) */
        const n = 32, tw = W / n;
        ctx.fillStyle = '#FFFFFF';
        ctx.beginPath();
        ctx.moveTo(0, 0); ctx.lineTo(W, 0); ctx.lineTo(W, H);
        for (let k = 0; k < n; k++) { ctx.lineTo(W - k * tw - tw / 2, H - TOOTH); ctx.lineTo(W - (k + 1) * tw, H); }
        ctx.closePath(); ctx.fill();

        const spaced = (px) => { if ('letterSpacing' in ctx) ctx.letterSpacing = px + 'px'; };
        const text = (str, x, y, font, color, align, ls) => {
            ctx.font = font; ctx.fillStyle = color; ctx.textAlign = align || 'left'; spaced(ls || 0);
            ctx.fillText(str, x, y); spaced(0);
        };
        const fit = (str, font, maxW) => {
            ctx.font = font; str = String(str || '');
            if (ctx.measureText(str).width <= maxW) return str;
            while (str.length > 1 && ctx.measureText(str + '…').width > maxW) str = str.slice(0, -1);
            return str + '…';
        };
        const drawBars = (seed, x, y, w, h) => {
            const b = bars(seed); const k = w / b.total; let cx = x;
            ctx.fillStyle = INK;
            b.out.forEach((bw, i) => { if (i % 2 === 0) ctx.fillRect(cx, y, bw * k, h); cx += bw * k; });
        };
        const dash = (y) => {
            ctx.strokeStyle = INK; ctx.lineWidth = 1; ctx.setLineDash([4, 3]);
            ctx.beginPath(); ctx.moveTo(PAD, y + .5); ctx.lineTo(W - PAD, y + .5); ctx.stroke(); ctx.setLineDash([]);
        };
        const img = (el) => (useImgs && el && el.complete && el.naturalWidth && el.style.display !== 'none') ? el : null;

        drawBars('top' + (d.ref || d.inv), PAD, 8, W - PAD * 2, 10);

        /* brand: favicon + logo (falls back to a wordmark) */
        const fav = img($('nv-rm-fav')), logo = img($('nv-rm-logo'));
        if (fav) {
            ctx.save(); ctx.beginPath(); ctx.roundRect(W / 2 - 20, 36, 40, 40, 10); ctx.clip();
            ctx.drawImage(fav, W / 2 - 20, 36, 40, 40); ctx.restore();
        }
        if (logo) {
            const lh = 24, lw = Math.min(logo.naturalWidth / logo.naturalHeight * lh, W * 0.7);
            ctx.drawImage(logo, W / 2 - lw / 2, 88, lw, lh);
        } else {
            text('NESVRA', W / 2, 108, '800 22px ' + HEAD, INK, 'center', 3);
        }

        text('PAYMENT RECEIPT', W / 2, 144, '400 10.5px ' + MONO, MUTE, 'center', 2.3);
        text(d.localTotal || '', W / 2, 196, '800 46px ' + HEAD, INK, 'center', -1.8);

        ctx.fillStyle = '#E8F8EE'; ctx.beginPath(); ctx.roundRect(W / 2 - 52, 214, 104, 24, 12); ctx.fill();
        text('✓  SUCCESSFUL', W / 2, 230, '700 10.5px ' + MONO, '#15803D', 'center', 1);
        text(d.date || '', W / 2, 262, '400 12px ' + MONO, MUTE, 'center');

        dash(282);

        const rows = [
            ['ITEM', d.item], ['BILLED TO', d.billedTo || DEFAULT_BILLED], ['INVOICE', d.inv], ['ORDER REF', d.order],
            ['TRANSACTION', d.ref], ['METHOD', d.method], ['SUBTOTAL', d.localSub || d.localTotal], ['FEE', d.localFee || '$0.00'],
        ];
        let y = 312;
        rows.forEach(([k, v]) => {
            text(k, PAD, y, '400 10.5px ' + MONO, MUTE, 'left', .6);
            ctx.font = '400 10.5px ' + MONO;
            const lw = ctx.measureText(k).width + 40;
            const vf = '600 12px ' + MONO;
            text(fit(v, vf, W - PAD * 2 - lw), W - PAD, y, vf, INK, 'right');
            y += 27;
        });

        dash(y - 11);
        text('TOTAL PAID', PAD, y + 20, '800 11px ' + MONO, INK, 'left', 1.1);
        text(d.localTotal || '', W - PAD, y + 21, '800 15px ' + MONO, INK, 'right');
        dash(y + 42);

        text('######## THANK YOU ########', W / 2, y + 70, '400 11.5px ' + MONO, INK, 'center', 1);
        drawBars(d.ref || d.inv || d.order, PAD, y + 86, W - PAD * 2, 46);

        text('NESVRA GLOBAL', W / 2, y + 156, '700 12px ' + MONO, INK, 'center', 1);
        text('Official digital receipt · support@nesvra.example', W / 2, y + 173, '400 10.5px ' + MONO, MUTE, 'center');

        return cv.toDataURL('image/png');
        };
        let url;
        try { url = render(true); } catch (e) { url = render(false); } /* cross-origin logo would taint the canvas: fall back to the wordmark */
        const a = document.createElement('a');
        a.download = `NESVRA-${d.inv || 'receipt'}.png`;
        a.href = url;
        a.click();
    });
})();
</script>