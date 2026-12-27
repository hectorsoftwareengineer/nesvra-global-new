<?php

declare(strict_types=1);
/**
 * Offers & Coupons (app/dashboard/pages/offers.php)
 * Searchable, filterable coupon cards from $nvShopOffers with copy, Apply to cart, and Terms modal.
 * Syncs with localStorage: nv_cart_promo_v1.
 */
require dirname(__DIR__) . '/partials/shop-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$curCode     = $nvActiveCur;
$curSymbol   = (string) ($nvCurMeta['symbol'] ?? '$');
$curRate     = (float) ($nvCurMeta['rate'] ?? 1);
$curDecimals = (int) ($nvCurMeta['decimals'] ?? 2);

$offersList = [];
foreach ($nvShopOffers as $offer) {
    $minUsd = (float) ($offer['min'] ?? 0);
    $valUsd = (float) ($offer['val'] ?? 0);
    $isFixed = ($offer['type'] ?? '') === 'fixed';
    $badge = $isFixed ? (nv_fmt_local($valUsd) . ' OFF') : (string) ($offer['badge'] ?? '');
    $title = (string) ($offer['title'] ?? '');
    $desc  = (string) ($offer['desc'] ?? '');
    $terms = (string) ($offer['terms'] ?? '');
    $replaceUsd = static function (string $txt): string {
        return (string) preg_replace_callback('/\$([0-9]+(?:\.[0-9]+)?)/', static function (array $m): string {
            return nv_fmt_local((float) $m[1]);
        }, $txt);
    };
    $offersList[] = array_merge($offer, [
        'badge'     => $badge,
        'title'     => $replaceUsd($title),
        'desc'      => $replaceUsd($desc),
        'terms'     => $replaceUsd($terms),
        'min_local' => nv_fmt_local($minUsd),
        'min_usd_f' => nv_fmt_usd($minUsd),
    ]);
}

$cntAll      = count($offersList);
$cntActive   = count(array_filter($offersList, static fn(array $o): bool => $o['status'] === 'Active'));
$cntExpiring = count(array_filter($offersList, static fn(array $o): bool => $o['status'] === 'Expiring soon'));
?>
<style>
.nv-off-wrap {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.nv-off-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 18px 22px 12px;
}
.nv-off-cur-note {
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-off-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}
@media (max-width: 860px) {
    .nv-off-grid {
        grid-template-columns: 1fr;
    }
}
.nv-off-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 22px;
    border-radius: var(--nv-radius);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    box-shadow: var(--nv-shadow-sm, 0 1px 2px rgba(15, 23, 42, 0.04));
    transition: border-color .16s ease, transform .16s ease;
}
.nv-off-card:hover {
    border-color: var(--nv-line-2);
}
.nv-off-card__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-off-badge {
    display: inline-flex;
    align-items: center;
    height: 28px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.03em;
}
html[data-theme="dark"] .nv-off-badge {
    color: #FFB04D;
}
.nv-off-code {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9px;
    border: 1px dashed var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
}
.nv-off-title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.3;
}
.nv-off-desc {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
}
.nv-off-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-off-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.nv-off-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background-color .16s ease, border-color .16s ease, color .16s ease;
}
.nv-off-btn:hover {
    background: var(--nv-well);
}
.nv-off-btn--apply {
    border: 0;
    background: #FF8A00;
    color: #151515;
}
.nv-off-btn--apply:hover {
    background: #E67C00;
    color: #151515;
}
.nv-off-btn--ghost {
    border-color: transparent;
    background: transparent;
    color: var(--nv-muted);
    padding: 0 10px;
}
.nv-off-btn--ghost:hover {
    background: var(--nv-card-2);
    color: var(--nv-ink);
}
.nv-off-empty {
    padding: 40px 22px;
    text-align: center;
    color: var(--nv-muted);
    font-size: 13.5px;
}
.nv-off-filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 32px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color .16s ease, border-color .16s ease, color .16s ease;
}
.nv-off-filter-pill.is-active {
    background: #151515;
    border-color: #151515;
    color: #ffffff;
}
html[data-theme="dark"] .nv-off-filter-pill.is-active {
    background: #FF8A00;
    border-color: #FF8A00;
    color: #151515;
}
.nv-off-terms-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid var(--nv-line);
    font-size: 13px;
}
.nv-off-terms-row span {
    color: var(--nv-muted);
}
.nv-off-terms-row b {
    color: var(--nv-ink);
    text-align: right;
}
</style>

<div class="nv-off-wrap" id="nv-off-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-off-toolbar">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-off-q" placeholder="Search promo code, title or perk..." autocomplete="off">
            </div>
            <div class="nv-off-cur-note">
                Thresholds shown in <strong><?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?></strong>
                <?php if ($isConverted): ?>
                    (<?= htmlspecialchars($curSymbol . number_format($curRate, $curDecimals), ENT_QUOTES, 'UTF-8') ?> per <?= htmlspecialchars(nv_fmt_usd(1.00), ENT_QUOTES, 'UTF-8') ?>)
                <?php endif; ?>
            </div>
        </div>

        <div class="nv-ord-pills" id="nv-off-pills" role="tablist" aria-label="Offer status filter">
            <button type="button" class="nv-off-filter-pill is-active" data-status="All" role="tab" aria-selected="true">All (<?= $cntAll ?>)</button>
            <button type="button" class="nv-off-filter-pill" data-status="Active" role="tab" aria-selected="false">Active (<?= $cntActive ?>)</button>
            <button type="button" class="nv-off-filter-pill" data-status="Expiring soon" role="tab" aria-selected="false">Expiring soon (<?= $cntExpiring ?>)</button>
        </div>
    </section>

    <div class="nv-off-grid" id="nv-off-grid"></div>
</div>

<!-- Offer Terms Modal -->
<div class="nv-qmodal" id="nv-off-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-off-m-title" style="max-width:460px">
        <button type="button" class="nv-qmodal__close" id="nv-off-m-close" aria-label="Close terms" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px">
                <span class="nv-off-badge" id="nv-off-m-badge">10% OFF</span>
                <span class="nv-off-code" id="nv-off-m-code">NESVRA10</span>
            </div>
            <h2 id="nv-off-m-title" style="margin:0 0 8px;font-size:18px;font-weight:700;color:var(--nv-ink)">Offer terms</h2>
            <p id="nv-off-m-terms" style="margin:0 0 16px;font-size:13.5px;line-height:1.55;color:var(--nv-muted)"></p>

            <div class="nv-off-terms-row">
                <span>Minimum order</span>
                <b id="nv-off-m-min"></b>
            </div>
            <div class="nv-off-terms-row">
                <span>Valid until</span>
                <b id="nv-off-m-ends"></b>
            </div>
            <div class="nv-off-terms-row" style="border-bottom:0">
                <span>Status</span>
                <b id="nv-off-m-status"></b>
            </div>

            <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:20px">
                <button type="button" class="nv-off-btn" id="nv-off-m-copy">Copy code</button>
                <a href="index.php?page=cart" class="nv-off-btn nv-off-btn--apply" id="nv-off-m-apply">Apply to cart</a>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-off-toast" role="status" aria-live="polite"></div>

<script>
(() => {
    const OFFERS = <?= json_encode($offersList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const IS_CONVERTED = <?= $isConverted ? 'true' : 'false' ?>;
    const PROMO_KEY = 'nv_cart_promo_v1';

    let activeStatus = 'All';
    let searchQuery = '';
    let activeModalOffer = null;

    const gridEl = document.getElementById('nv-off-grid');
    const searchEl = document.getElementById('nv-off-q');
    const pillsEl = document.getElementById('nv-off-pills');
    const toastEl = document.getElementById('nv-off-toast');

    const modalEl = document.getElementById('nv-off-modal');
    const modalClose = document.getElementById('nv-off-m-close');
    const mBadge = document.getElementById('nv-off-m-badge');
    const mCode = document.getElementById('nv-off-m-code');
    const mTitle = document.getElementById('nv-off-m-title');
    const mTerms = document.getElementById('nv-off-m-terms');
    const mMin = document.getElementById('nv-off-m-min');
    const mEnds = document.getElementById('nv-off-m-ends');
    const mStatus = document.getElementById('nv-off-m-status');
    const mCopy = document.getElementById('nv-off-m-copy');
    const mApply = document.getElementById('nv-off-m-apply');

    let toastTimer = null;

    function esc(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2400);
    }

    function copyCode(code) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).then(
                () => showToast('Copied promo code ' + code),
                () => fallbackCopy(code)
            );
        } else {
            fallbackCopy(code);
        }
    }

    function fallbackCopy(code) {
        const ta = document.createElement('textarea');
        ta.value = code;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            showToast('Copied promo code ' + code);
        } catch (e) {
            showToast('Promo code: ' + code);
        }
        document.body.removeChild(ta);
    }

    function applyPromoToCart(code) {
        try {
            localStorage.setItem(PROMO_KEY, code);
        } catch (e) {
            // Ignore storage errors
        }
        if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
            window.nvCustomerApi.dispatch('offers.apply', { code, source: 'offers' });
        }
    }

    function statusClass(status) {
        return status === 'Expiring soon' ? 'nv-pill--warn is-warn' : 'nv-pill--good is-good';
    }

    function renderGrid() {
        const q = searchQuery.trim().toLowerCase();
        const filtered = OFFERS.filter((o) => {
            const matchStatus = activeStatus === 'All' || o.status === activeStatus;
            if (!matchStatus) return false;
            if (!q) return true;
            return (
                o.code.toLowerCase().includes(q) ||
                o.title.toLowerCase().includes(q) ||
                o.desc.toLowerCase().includes(q) ||
                o.badge.toLowerCase().includes(q)
            );
        });

        if (filtered.length === 0) {
            gridEl.innerHTML = `
                <div class="nv-card nv-off-empty" style="grid-column:1/-1">
                    No offers match your filter.
                    <div style="margin-top:12px">
                        <button type="button" class="nv-off-btn" id="nv-off-clear">Reset filters</button>
                    </div>
                </div>
            `;
            const clearBtn = document.getElementById('nv-off-clear');
            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    activeStatus = 'All';
                    searchQuery = '';
                    searchEl.value = '';
                    syncPills();
                    renderGrid();
                });
            }
            return;
        }

        gridEl.innerHTML = filtered.map((o) => `
            <article class="nv-off-card">
                <div>
                    <div class="nv-off-card__head">
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            <span class="nv-off-badge">${esc(o.badge)}</span>
                            <span class="nv-off-code">${esc(o.code)}</span>
                        </div>
                        <span class="nv-pill ${statusClass(o.status)}">${esc(o.status)}</span>
                    </div>
                    <h3 class="nv-off-title" style="margin-top:14px">${esc(o.title)}</h3>
                    <p class="nv-off-desc">${esc(o.desc)}</p>
                </div>

                <div>
                    <div class="nv-off-meta">
                        <span>Expires ${esc(o.ends)}</span>
                        <span>Min. order: <strong>${esc(o.min_local)}</strong>${IS_CONVERTED ? ` (${esc(o.min_usd_f)})` : ''}</span>
                    </div>
                    <div class="nv-off-actions" style="margin-top:14px">
                        <button type="button" class="nv-off-btn" data-copy-code="${esc(o.code)}">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            Copy code
                        </button>
                        <a href="index.php?page=cart" class="nv-off-btn nv-off-btn--apply" data-apply-code="${esc(o.code)}">
                            Apply to cart
                        </a>
                        <button type="button" class="nv-off-btn nv-off-btn--ghost" data-terms-code="${esc(o.code)}">
                            Terms
                        </button>
                    </div>
                </div>
            </article>
        `).join('');
    }

    function syncPills() {
        pillsEl.querySelectorAll('[data-status]').forEach((btn) => {
            const isActive = btn.getAttribute('data-status') === activeStatus;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
    }

    function openTermsModal(code) {
        const offer = OFFERS.find((o) => o.code === code);
        if (!offer) return;
        activeModalOffer = offer;

        mBadge.textContent = offer.badge;
        mCode.textContent = offer.code;
        mTitle.textContent = offer.title;
        mTerms.textContent = offer.terms;
        mMin.textContent = IS_CONVERTED ? `${offer.min_local} (${offer.min_usd_f})` : offer.min_local;
        mEnds.textContent = offer.ends;
        mStatus.textContent = offer.status;

        modalEl.classList.add('is-open');
        modalEl.setAttribute('aria-hidden', 'false');
    }

    function closeTermsModal() {
        modalEl.classList.remove('is-open');
        modalEl.setAttribute('aria-hidden', 'true');
        activeModalOffer = null;
    }

    searchEl.addEventListener('input', () => {
        searchQuery = searchEl.value;
        renderGrid();
    });

    pillsEl.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-status]');
        if (!btn) return;
        activeStatus = btn.getAttribute('data-status') || 'All';
        syncPills();
        renderGrid();
    });

    gridEl.addEventListener('click', (e) => {
        const copyBtn = e.target.closest('[data-copy-code]');
        if (copyBtn) {
            copyCode(copyBtn.getAttribute('data-copy-code'));
            return;
        }
        const applyLink = e.target.closest('[data-apply-code]');
        if (applyLink) {
            applyPromoToCart(applyLink.getAttribute('data-apply-code'));
            return;
        }
        const termsBtn = e.target.closest('[data-terms-code]');
        if (termsBtn) {
            openTermsModal(termsBtn.getAttribute('data-terms-code'));
        }
    });

    modalClose.addEventListener('click', closeTermsModal);
    modalEl.addEventListener('click', (e) => {
        if (e.target === modalEl) closeTermsModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalEl.classList.contains('is-open')) {
            closeTermsModal();
        }
    });

    mCopy.addEventListener('click', () => {
        if (activeModalOffer) copyCode(activeModalOffer.code);
    });
    mApply.addEventListener('click', () => {
        if (activeModalOffer) applyPromoToCart(activeModalOffer.code);
    });

    renderGrid();
})();
</script>
