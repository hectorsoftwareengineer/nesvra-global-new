<?php

declare(strict_types=1);
/**
 * Partner Shared Glossy Hero Styles & Flagged Payout Currency Modal
 * (app/partner/partials/top-bar.php)
 * Visible bar removed for clean Tostra shell parity; modal remains available via
 * window.nvPartnerBar.openCurrencyModal().
 */

$ptE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ptCurrency = strtoupper((string) ($nvPartCurrency ?? 'USD'));
$ptCurrencies = is_array($nvPartCurrencies ?? null) ? $nvPartCurrencies : [];
?>
<style>
.nv-pt-flag { width: 18px; height: 18px; border-radius: 50%; overflow: hidden; display: inline-block; flex-shrink: 0; box-shadow: 0 0 0 1px rgba(15,23,42,.12); }
.nv-pt-flag--lg { width: 28px; height: 28px; }

/* Reusable Partner Glossy Radiant-Blue Card Frame (Tostra wallet-balance.php craft) */
.nv-pt-glossy-frame {
    padding: 8px;
    border-radius: 24px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 0 0 1px var(--nv-line, rgba(15,23,42,.08)), 0 18px 36px -24px rgba(15,23,42,.24), inset 0 1.5px 0 #fff;
}
html[data-theme="dark"] .nv-pt-glossy-frame {
    background: linear-gradient(180deg, #23242a 0%, #191a1f 100%);
    box-shadow: 0 0 0 1px rgba(255,255,255,.08), 0 20px 40px -24px rgba(0,0,0,.7), inset 0 1px 0 rgba(255,255,255,.06);
}
.nv-pt-glossy-inner {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    padding: 20px 24px;
    color: #fff;
    background:
        radial-gradient(65% 110% at 24% -18%, rgba(255,255,255,.54), rgba(255,255,255,0) 68%),
        radial-gradient(45% 80% at 92% 110%, rgba(255,138,0,.28), rgba(255,138,0,0) 65%),
        linear-gradient(135deg, #5290f8 0%, #2b5bff 54%, #1a3fd6 100%);
    box-shadow: inset 0 -12px 28px -14px rgba(15,23,85,.42);
}
.nv-pt-glossy-inner::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background-image: radial-gradient(rgba(255,255,255,.14) 1px, transparent 1px);
    background-size: 20px 20px;
    mask-image: linear-gradient(135deg, rgba(0,0,0,.5) 0%, transparent 65%);
    -webkit-mask-image: linear-gradient(135deg, rgba(0,0,0,.5) 0%, transparent 65%);
}
.nv-pt-glossy-inner > * { position: relative; z-index: 1; }
.nv-pt-glass-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 26px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,.36);
    background: rgba(255,255,255,.18);
    color: #fff;
    font-size: 11.5px;
    font-weight: 600;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
.nv-pt-glass-stat {
    padding: 8px 14px;
    border-radius: 13px;
    border: 1px solid rgba(255,255,255,.24);
    background: rgba(255,255,255,.14);
    backdrop-filter: blur(8px);
    min-width: 112px;
}
.nv-pt-glass-stat span { display: block; font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: rgba(255,255,255,.78); }
.nv-pt-glass-stat strong { display: block; margin-top: 2px; font-size: 15px; font-weight: 700; color: #fff; font-variant-numeric: tabular-nums; }

/* Shared Flagged Payout Currency Modal */
.nv-pt-modal { position: fixed; inset: 0; z-index: 120; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-pt-modal[hidden] { display: none; }
.nv-pt-mbox { width: 100%; max-width: 470px; border-radius: 22px; padding: 8px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-pt-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-pt-minner { border-radius: 16px; padding: 20px; background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); }
.nv-pt-msearch { width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2, #d4d7de); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #151515); font-size: 13px; margin: 10px 0 12px; }
.nv-pt-mrows { display: flex; flex-direction: column; gap: 6px; max-height: 290px; overflow-y: auto; }
.nv-pt-mrow { display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; padding: 10px 12px; border-radius: 12px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #151515); cursor: pointer; text-align: left; }
.nv-pt-mrow:hover { border-color: #2b5bff; }
.nv-pt-mrow.is-selected { border-color: #FF8A00; background: rgba(255,138,0,.09); }
</style>

<div class="nv-pt-modal" id="nv-pt-cur-modal" role="dialog" aria-modal="true" aria-labelledby="nv-pt-cur-h" hidden>
    <div class="nv-pt-mbox">
        <div class="nv-pt-minner">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                <h3 id="nv-pt-cur-h" style="margin:0;font-size:17px;font-weight:700;color:var(--nv-ink)">Partner payout currency</h3>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pt-cur-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <p style="margin:6px 0 0;font-size:12.5px;color:var(--nv-muted)">Display commissions, payouts, and storefront reports in your preferred settlement currency.</p>
            <input type="search" class="nv-pt-msearch" id="nv-pt-cur-search" placeholder="Search country or currency code...">
            <div class="nv-pt-mrows">
                <?php foreach ($ptCurrencies as $cCode => $cMeta): ?>
                    <?php $isSel = ($cCode === $ptCurrency); ?>
                    <button type="button" class="nv-pt-mrow<?= $isSel ? ' is-selected' : '' ?>" data-nv-pt-cur="<?= $ptE($cCode) ?>" data-nv-pt-hay="<?= $ptE(strtolower($cCode . ' ' . $cMeta['name'] . ' ' . $cMeta['country'])) ?>">
                        <span style="display:flex;align-items:center;gap:11px">
                            <span class="nv-pt-flag nv-pt-flag--lg"><?= nv_part_flag_svg((string) ($cMeta['flag'] ?? 'us')) ?></span>
                            <span>
                                <b style="display:block;font-size:13.5px"><?= $ptE($cMeta['country']) ?></b>
                                <small style="font-size:12px;color:var(--nv-muted)"><?= $ptE($cMeta['name']) ?> (<?= $ptE($cMeta['symbol']) ?>)</small>
                            </span>
                        </span>
                        <span style="font-family:var(--nv-mono);font-size:12.5px;font-weight:700"><?= $ptE($cCode) ?><?= $isSel ? ' ✓' : '' ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('nv-pt-cur-modal');
    const closeBtn = document.getElementById('nv-pt-cur-close');
    const search = document.getElementById('nv-pt-cur-search');
    function openModal() {
        if (!modal) return;
        modal.hidden = false;
        if (search) {
            search.value = '';
            filter('');
            setTimeout(() => search.focus(), 30);
        }
    }
    function filter(q) {
        const needle = String(q || '').trim().toLowerCase();
        document.querySelectorAll('[data-nv-pt-hay]').forEach((el) => {
            el.hidden = (needle !== '' && !(el.getAttribute('data-nv-pt-hay') || '').includes(needle));
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', () => { modal.hidden = true; });
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    if (search) search.addEventListener('input', (e) => filter(e.target.value));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal) modal.hidden = true; });
    document.querySelectorAll('[data-nv-pt-cur]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const code = btn.getAttribute('data-nv-pt-cur');
            document.cookie = `nv_partner_currency=${encodeURIComponent(code)}; path=/; max-age=31536000; SameSite=Lax`;
            if (window.nvPartnerApi) await window.nvPartnerApi.dispatch('account.set_currency', { currency: code });
            window.location.reload();
        });
    });
    window.nvPartnerBar = { openCurrencyModal: openModal };
})();
</script>
