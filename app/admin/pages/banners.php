<?php

declare(strict_types=1);
/**
 * Admin Promo & Announcement Banners (app/admin/pages/banners.php)
 * Hydrated directly from app/data/promotions.php (shared with Customer dashboard promo-banner.php).
 * Note: The standalone landing-page 1:1 square greeting/advert popup is managed at ?page=site-popup.
 */
$bnrE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$bnrProfile = nv_adm_get_profile();
$bnrCan     = !empty($bnrProfile['permissions']['can_manage_cms']);
$bnrData    = nv_adm_get_cms();
$bnrPromos  = nv_adm_get_promotions();
$bnrList    = is_array($bnrData['banners'] ?? null) ? array_values($bnrData['banners']) : [];

$bnrTotal  = count($bnrList);
$bnrActive = count(array_filter($bnrList, static fn(array $b): bool => !empty($b['active'])));
$bnrPaused = $bnrTotal - $bnrActive;
$bnrCodes  = array_values(array_filter(array_map(static fn(array $p): string => (string) ($p['code'] ?? ''), $bnrPromos)));

$bnrPayload = ['canManage' => $bnrCan, 'banners' => $bnrList, 'promoCodes' => $bnrCodes];
$bnrFlags   = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-bnr { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-bnr button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac { padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245,158,11,.35); background: rgba(245,158,11,.09); color: var(--nv-warn,#b45309); font-size: 12.5px; font-weight: 600; }
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245,158,11,.14); }
.nv-adm-bnr-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-bnr-kcard { padding: 16px 18px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15,23,42,.16); }
.nv-adm-bnr-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-bnr-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); }
.nv-adm-bnr-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-bnr-note { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 16px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-card-2); font-size: 12.5px; color: var(--nv-ink-2); }
.nv-adm-bnr-list { display: flex; flex-direction: column; gap: 12px; padding: 16px 20px 20px; }
.nv-adm-bnr-card { border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-surface); overflow: hidden; }
.nv-adm-bnr-strip { padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
.nv-adm-bnr-meta { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 10px 16px; font-size: 12px; color: var(--nv-muted); border-top: 1px solid var(--nv-line); }
.nv-adm-bnr-modal { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-adm-bnr-modal[hidden] { display: none; }
.nv-adm-bnr-mbox { width: 100%; max-width: 560px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-adm-bnr-mbox { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-adm-bnr-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-bnr-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-bnr-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-bnr-fgrid label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: var(--nv-ink-2); }
.nv-adm-bnr-in, .nv-adm-bnr-sel { width: 100%; height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; }
@media (max-width: 1020px) { .nv-adm-bnr-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 600px) { .nv-adm-bnr-kgrid, .nv-adm-bnr-fgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-bnr">
    <?php if (!$bnrCan): ?>
        <div class="nv-adm-rbac">Read-only banners view for <strong><?= $bnrE($bnrProfile['role_label']) ?></strong>. Creating or editing banners requires Content or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-bnr-note">
        <span>Looking for the standalone <strong>1:1 square landing-page greeting / advert popup</strong> (image + floating X + bottom button)? It lives on its own page separate from promo codes.</span>
        <a href="index.php?page=site-popup" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px;text-decoration:none">Open Site popup &rarr;</a>
    </div>

    <div class="nv-adm-bnr-kgrid">
        <div class="nv-adm-bnr-kcard"><span class="nv-adm-bnr-kcard__lbl">Total banners</span><span class="nv-adm-bnr-kcard__val" id="bnr-k-total"><?= $bnrTotal ?></span><span class="nv-adm-bnr-kcard__sub">From app/data/promotions.php</span></div>
        <div class="nv-adm-bnr-kcard"><span class="nv-adm-bnr-kcard__lbl">Active live</span><span class="nv-adm-bnr-kcard__val" id="bnr-k-act"><?= $bnrActive ?></span><span class="nv-adm-bnr-kcard__sub">Shown in Customer carousel</span></div>
        <div class="nv-adm-bnr-kcard"><span class="nv-adm-bnr-kcard__lbl">Paused</span><span class="nv-adm-bnr-kcard__val" id="bnr-k-psd"><?= $bnrPaused ?></span><span class="nv-adm-bnr-kcard__sub">Hidden from users</span></div>
        <div class="nv-adm-bnr-kcard"><span class="nv-adm-bnr-kcard__lbl">Linked promo codes</span><span class="nv-adm-bnr-kcard__val"><?= count($bnrCodes) ?></span><span class="nv-adm-bnr-kcard__sub">Synced with checkout offers</span></div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div><h2>Promo &amp; announcement banners</h2><small>Live slides powering app/dashboard/partials/promo-banner.php and storefront announcement strips</small></div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="bnr-add-btn" style="height:36px;padding:0 16px"<?= !$bnrCan ? ' disabled' : '' ?>>+ Add banner</button>
        </div>
        <div class="nv-adm-bnr-list" id="bnr-list"></div>
    </section>
</div>

<div class="nv-adm-bnr-modal" id="bnr-modal" hidden role="dialog" aria-modal="true">
    <div class="nv-adm-bnr-mbox"><div class="nv-adm-bnr-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="bnr-m-title" style="margin:0;font-size:17px">Edit banner</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="bnr-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <div id="bnr-m-prev" class="nv-adm-bnr-strip" style="border-radius:12px;margin-top:12px"></div>
        <form id="bnr-form" novalidate>
            <div class="nv-adm-bnr-fgrid">
                <div class="is-full"><label for="bnr-f-title">Headline</label><input type="text" id="bnr-f-title" class="nv-adm-bnr-in" placeholder="e.g. 10% off gift cards &amp; gaming"></div>
                <div class="is-full"><label for="bnr-f-sub">Subtitle</label><input type="text" id="bnr-f-sub" class="nv-adm-bnr-in" placeholder="Orders of $25.00+ across Gift cards and Gaming."></div>
                <div><label for="bnr-f-place">Placement</label><select id="bnr-f-place" class="nv-adm-bnr-sel"><option value="Customer dashboard">Customer dashboard</option><option value="All surfaces">All surfaces</option><option value="Developer portal">Developer portal</option></select></div>
                <div><label for="bnr-f-code">Linked promo code</label><select id="bnr-f-code" class="nv-adm-bnr-sel"><option value="">None (informational)</option><?php foreach ($bnrCodes as $pc): ?><option value="<?= $bnrE($pc) ?>"><?= $bnrE($pc) ?></option><?php endforeach; ?></select></div>
                <div><label for="bnr-f-theme">Theme palette</label><select id="bnr-f-theme" class="nv-adm-bnr-sel"><option value="cream">Cream</option><option value="blue">Blue</option><option value="mint">Mint</option><option value="purple">Purple</option><option value="navy">Navy</option><option value="orange">Orange</option><option value="pink">Pink</option></select></div>
                <div><label for="bnr-f-art">SVG art motif</label><select id="bnr-f-art" class="nv-adm-bnr-sel"><option value="gift">Gift box</option><option value="sim">eSIM card</option><option value="key">License key</option><option value="pad">Game pad</option></select></div>
                <div><label for="bnr-f-off">Offer badge</label><input type="text" id="bnr-f-off" class="nv-adm-bnr-in" placeholder="10% OFF"></div>
                <div><label for="bnr-f-cta">CTA label</label><input type="text" id="bnr-f-cta" class="nv-adm-bnr-in" placeholder="Apply to cart"></div>
                <div class="is-full"><label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer"><input type="checkbox" id="bnr-f-act" style="accent-color:#0a8f5e"> Banner active &amp; visible</label></div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="bnr-m-cancel" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$bnrCan ? ' disabled' : '' ?>>Save banner</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($bnrPayload, $bnrFlags) ?>;
    const list = Array.isArray(data.banners) ? data.banners.slice() : [];
    const canManage = Boolean(data.canManage);
    const themes = {
        cream: ['#F3E8D6', '#1D1B2E', '#E8553D'],
        blue: ['#2F5BFF', '#FFFFFF', '#FFD23F'],
        mint: ['#CDEFE0', '#0B2A22', '#0F9D75'],
        purple: ['#7A5CFA', '#FFFFFF', '#C8F03C'],
        navy: ['#0B1F5C', '#FFFFFF', '#FF8A00'],
        orange: ['#FF8A00', '#1B1206', '#FFFFFF'],
        pink: ['#FFD3DF', '#3A0F1C', '#E8336B'],
    };
    let cur = null;
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const modal = $('bnr-modal');

    function stripInner(b) {
        const th = themes[b.theme] || themes.blue;
        return '<div style="min-width:0"><div style="font-weight:700;font-size:15px">' + esc(b.title || b.text) + '</div><div style="font-size:12.5px;opacity:.85;margin-top:2px">' + esc(b.sub || '') + '</div></div>' +
            '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">' +
            (b.off ? '<span style="padding:3px 9px;border-radius:999px;background:' + th[2] + ';color:#151515;font-size:11px;font-weight:800">' + esc(b.off) + '</span>' : '') +
            (b.code ? '<span class="nv-mono" style="padding:4px 9px;border-radius:8px;border:1px dashed currentColor;font-size:11.5px;font-weight:700">' + esc(b.code) + '</span>' : '') + '</div>';
    }
    function render() {
        $('bnr-k-total').textContent = String(list.length);
        $('bnr-k-act').textContent = String(list.filter((b) => b.active).length);
        $('bnr-k-psd').textContent = String(list.filter((b) => !b.active).length);
        const box = $('bnr-list'); box.innerHTML = '';
        list.forEach((b) => {
            const th = themes[b.theme] || themes.blue;
            const card = document.createElement('div'); card.className = 'nv-adm-bnr-card';
            card.innerHTML = '<div class="nv-adm-bnr-strip" style="background:' + th[0] + ';color:' + th[1] + '">' + stripInner(b) + '</div>' +
                '<div class="nv-adm-bnr-meta"><div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap"><span class="nv-mono">' + esc(b.id) + '</span><span>&middot;</span><span>' + esc(b.placement || b.scope) + '</span><span>&middot;</span><span class="nv-pill ' + (b.active ? 'is-good' : 'is-warn') + '">' + (b.active ? 'Active' : 'Paused') + '</span></div>' +
                '<button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:29px;padding:0 12px;font-size:12px">Edit</button></div>';
            card.querySelector('button').addEventListener('click', () => openModal(b));
            box.appendChild(card);
        });
    }
    function updatePrev() {
        const theme = $('bnr-f-theme').value;
        const th = themes[theme] || themes.blue;
        const p = $('bnr-m-prev'); p.style.background = th[0]; p.style.color = th[1];
        p.innerHTML = stripInner({ title: $('bnr-f-title').value || 'Banner headline', sub: $('bnr-f-sub').value || '', off: $('bnr-f-off').value, code: $('bnr-f-code').value, theme });
    }
    function openModal(b) {
        cur = b;
        $('bnr-m-title').textContent = b ? ('Edit banner ' + b.id) : 'Add promo banner';
        $('bnr-f-title').value = b ? (b.title || b.text || '') : '';
        $('bnr-f-sub').value = b ? (b.sub || '') : '';
        $('bnr-f-place').value = b ? (b.placement || b.scope || 'Customer dashboard') : 'Customer dashboard';
        $('bnr-f-code').value = b ? (b.code || '') : '';
        $('bnr-f-theme').value = b ? (b.theme || 'blue') : 'blue';
        $('bnr-f-art').value = b ? (b.art || 'gift') : 'gift';
        $('bnr-f-off').value = b ? (b.off || '') : '';
        $('bnr-f-cta').value = b ? (b.cta || 'Apply to cart') : 'Apply to cart';
        $('bnr-f-act').checked = b ? Boolean(b.active) : true;
        updatePrev(); modal.hidden = false;
    }
    ['bnr-f-title', 'bnr-f-sub', 'bnr-f-off', 'bnr-f-code', 'bnr-f-theme'].forEach((id) => $(id).addEventListener(id === 'bnr-f-code' || id === 'bnr-f-theme' ? 'change' : 'input', updatePrev));
    $('bnr-add-btn').addEventListener('click', () => { if (canManage) openModal(null); });
    ['bnr-m-close', 'bnr-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    $('bnr-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const payload = {
            id: cur ? cur.id : ('BNR-' + (101 + list.length)),
            title: $('bnr-f-title').value.trim(), text: $('bnr-f-title').value.trim(),
            sub: $('bnr-f-sub').value.trim(), placement: $('bnr-f-place').value, scope: $('bnr-f-place').value,
            code: $('bnr-f-code').value, theme: $('bnr-f-theme').value, art: $('bnr-f-art').value,
            off: $('bnr-f-off').value.trim(), cta: $('bnr-f-cta').value.trim(), active: $('bnr-f-act').checked,
        };
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: (cur ? 'Update ' : 'Create ') + payload.id,
            desc: 'Updates banner synced with app/dashboard/partials/promo-banner.php.',
            confirmLabel: 'Save banner',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('cms.save', Object.assign({ section: 'banner' }, payload, { reason }));
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                if (cur) Object.assign(cur, payload); else list.unshift(payload);
                render(); window.nvAdminUi.toast(payload.id + ' saved.'); return true;
            },
        });
    });
    render();
})();
</script>
