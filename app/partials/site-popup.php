<?php

declare(strict_types=1);
/**
 * Reusable Multi-Slide Square Greeting / Advert Popup Modal (app/partials/site-popup.php)
 * Completely separate from promo codes/offers (app/data/promotions.php).
 *
 * Behavior:
 *  - 1 active popup: static 1:1 square artwork, floating top-right X, optional bottom CTA pill.
 *  - 2+ active popups: single 1:1 square modal that auto-advances every 4.5s with subtle
 *    story-style progress bars at the top, pause on hover/touch/focus, arrows, and mobile swipe.
 *
 * Preview anytime via: ?preview_popup=1 (or ?preview_popup=1&popup_id=<ID>)
 * Optional asset prefix: set $sitePopupAssetPrefix = 'app/'; before require from root site.
 */
require_once dirname(__DIR__) . '/data/popup-banner.php';

$nvSpopPrefix    = isset($sitePopupAssetPrefix) ? (string) $sitePopupAssetPrefix : '';
$nvSpopPreview   = (isset($_GET['preview_popup']) && (string) $_GET['preview_popup'] === '1');
$nvSpopPreviewId = strtoupper(trim((string) ($_GET['popup_id'] ?? '')));

if ($nvSpopPreview && $nvSpopPreviewId !== '') {
    $nvSpopSlides = [];
    foreach (nv_data_site_popups() as $row) {
        if (strtoupper((string) ($row['id'] ?? '')) === $nvSpopPreviewId) {
            $nvSpopSlides[] = $row;
            break;
        }
    }
} elseif ($nvSpopPreview) {
    $nvSpopSlides = nv_data_site_popups_active();
    if (empty($nvSpopSlides)) {
        $nvSpopSlides = nv_data_site_popups();
    }
} else {
    $nvSpopSlides = nv_data_site_popups_active();
}

if (empty($nvSpopSlides)) {
    return;
}

$nvSpopEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$nvSpopCount = count($nvSpopSlides);
$nvSpopMulti = $nvSpopCount > 1;
$nvSpopFirst = $nvSpopSlides[0];

// Versioned dismissal hash: changing or activating a campaign automatically shows the update
$nvSpopHashParts = [];
foreach ($nvSpopSlides as $row) {
    $nvSpopHashParts[] = (string) ($row['id'] ?? '') . ':' . (string) ($row['updated_at'] ?? '');
}
$nvSpopVersionHash = substr(md5(implode('|', $nvSpopHashParts)), 0, 12);

$nvSpopDelay = $nvSpopPreview ? 120 : max(0, (int) ($nvSpopFirst['delay_ms'] ?? 900));
$nvSpopFreq  = $nvSpopPreview ? 'always' : (string) ($nvSpopFirst['frequency'] ?? 'once_per_session');

$nvSpopResolveUrl = static function (string $path) use ($nvSpopPrefix): string {
    $clean = trim($path);
    if ($clean === '' || preg_match('#^(https?:)?//#i', $clean)) {
        return $clean;
    }
    return $nvSpopPrefix . ltrim($clean, '/');
};
?>
<style>
.nv-spop {
    position: fixed; inset: 0; z-index: 9990;
    display: flex; align-items: center; justify-content: center;
    padding: 20px; background: rgba(6, 27, 82, 0.62);
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
    opacity: 0; visibility: hidden; pointer-events: none;
    transition: opacity .26s ease, visibility .26s ease;
}
.nv-spop.is-open { opacity: 1; visibility: visible; pointer-events: auto; }
.nv-spop__card {
    position: relative; width: min(92vw, 440px); aspect-ratio: 1 / 1;
    border-radius: 26px; overflow: hidden; background: #061B52;
    box-shadow: 0 32px 72px rgba(6, 27, 82, 0.48), 0 0 0 1px rgba(255, 255, 255, 0.14);
    transform: translateY(14px) scale(0.96);
    transition: transform .28s cubic-bezier(0.22, 1, 0.36, 1);
}
.nv-spop.is-open .nv-spop__card { transform: translateY(0) scale(1); }
.nv-spop__slides { position: relative; width: 100%; height: 100%; }
.nv-spop__slide {
    position: absolute; inset: 0; opacity: 0; pointer-events: none;
    transform: scale(1.02); transition: opacity .38s ease, transform .38s ease;
}
.nv-spop__slide.is-active { opacity: 1; pointer-events: auto; transform: scale(1); z-index: 1; }
.nv-spop__img {
    width: 100%; height: 100%; object-fit: cover; object-position: center;
    display: block; user-select: none; -webkit-user-drag: none;
}
.nv-spop__scrim {
    position: absolute; left: 0; right: 0; bottom: 0; height: 34%;
    background: linear-gradient(180deg, rgba(6, 27, 82, 0) 0%, rgba(6, 27, 82, 0.56) 100%);
    pointer-events: none;
}
.nv-spop__topscrim {
    position: absolute; left: 0; right: 0; top: 0; height: 64px; z-index: 2;
    background: linear-gradient(180deg, rgba(6, 27, 82, 0.52) 0%, rgba(6, 27, 82, 0) 100%);
    pointer-events: none;
}
.nv-spop__bars {
    position: absolute; top: 14px; left: 16px; right: 62px; z-index: 3;
    display: flex; align-items: center; gap: 6px;
}
.nv-spop__bar {
    flex: 1; height: 3.5px; border-radius: 999px; border: 0; padding: 0;
    background: rgba(255, 255, 255, 0.34); overflow: hidden; cursor: pointer; position: relative;
}
.nv-spop__bar > i {
    display: block; height: 100%; width: 0%; border-radius: 999px; background: #FFFFFF;
}
.nv-spop__bar.is-done > i { width: 100%; }
.nv-spop__bar.is-active > i { animation: nvSpopProgress 4.5s linear forwards; }
.nv-spop.is-paused .nv-spop__bar.is-active > i { animation-play-state: paused; }
@keyframes nvSpopProgress { from { width: 0%; } to { width: 100%; } }
.nv-spop__close {
    position: absolute; top: 12px; right: 12px; z-index: 4;
    width: 38px; height: 38px; border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: rgba(15, 23, 42, 0.62); color: #FFFFFF;
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    display: grid; place-items: center; cursor: pointer;
    transition: background .16s ease, transform .16s ease;
}
.nv-spop__close:hover { background: rgba(15, 23, 42, 0.88); transform: scale(1.06); }
.nv-spop__close:focus-visible, .nv-spop__cta:focus-visible, .nv-spop__nav:focus-visible { outline: 2px solid #FFFFFF; outline-offset: 2px; }
.nv-spop__nav {
    position: absolute; top: 50%; transform: translateY(-50%); z-index: 3;
    width: 34px; height: 34px; border-radius: 999px; border: 1px solid rgba(255, 255, 255, 0.24);
    background: rgba(15, 23, 42, 0.48); color: #FFFFFF; display: grid; place-items: center;
    cursor: pointer; opacity: 0; transition: opacity .18s ease, background .16s ease;
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
}
.nv-spop__card:hover .nv-spop__nav, .nv-spop__card:focus-within .nv-spop__nav { opacity: 1; }
.nv-spop__nav:hover { background: rgba(15, 23, 42, 0.82); }
.nv-spop__nav--prev { left: 10px; }
.nv-spop__nav--next { right: 10px; }
.nv-spop__foot {
    position: absolute; left: 20px; right: 20px; bottom: 22px; z-index: 2;
    display: flex; align-items: center; justify-content: center;
}
.nv-spop__cta {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 46px; padding: 0 26px; border-radius: 999px;
    font-family: "Figtree", system-ui, sans-serif; font-size: 14.5px; font-weight: 700;
    letter-spacing: -0.01em; text-decoration: none;
    box-shadow: 0 12px 28px rgba(6, 27, 82, 0.34);
    transition: transform .16s ease, filter .16s ease;
}
.nv-spop__cta:hover { transform: translateY(-1px); filter: brightness(1.05); }
@media (max-width: 480px) {
    .nv-spop__card { width: min(94vw, 360px); border-radius: 22px; }
    .nv-spop__close { top: 10px; right: 10px; width: 34px; height: 34px; }
    .nv-spop__bars { top: 13px; left: 14px; right: 54px; }
    .nv-spop__foot { left: 16px; right: 16px; bottom: 16px; }
    .nv-spop__cta { min-height: 42px; padding: 0 22px; font-size: 13.5px; }
}
</style>

<div
    id="nv-site-popup"
    class="nv-spop"
    role="dialog"
    aria-modal="true"
    aria-label="<?= $nvSpopEsc($nvSpopFirst['label'] ?? 'Announcement') ?>"
    data-spop-hash="<?= $nvSpopEsc($nvSpopVersionHash) ?>"
    data-spop-delay="<?= $nvSpopDelay ?>"
    data-spop-freq="<?= $nvSpopEsc($nvSpopFreq) ?>"
    data-spop-count="<?= $nvSpopCount ?>"
    hidden>
    <div class="nv-spop__card">
        <?php if ($nvSpopMulti): ?>
            <div class="nv-spop__topscrim" aria-hidden="true"></div>
            <div class="nv-spop__bars" role="group" aria-label="Popup slides">
                <?php foreach ($nvSpopSlides as $si => $slide): ?>
                    <button type="button" class="nv-spop__bar<?= $si === 0 ? ' is-active' : '' ?>" data-spop-dot="<?= $si ?>" aria-label="View slide <?= $si + 1 ?>"><i></i></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button type="button" class="nv-spop__close" data-spop-close aria-label="Close popup">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <?php if ($nvSpopMulti): ?>
            <button type="button" class="nv-spop__nav nv-spop__nav--prev" data-spop-prev aria-label="Previous slide">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button type="button" class="nv-spop__nav nv-spop__nav--next" data-spop-next aria-label="Next slide">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        <?php endif; ?>

        <div class="nv-spop__slides">
            <?php foreach ($nvSpopSlides as $si => $slide):
                $sImg = $nvSpopResolveUrl((string) ($slide['image_url'] ?? ''));
                $sAlt = (string) ($slide['image_alt'] ?? ($slide['label'] ?? 'Announcement'));
                $sCta = trim((string) ($slide['cta_label'] ?? ''));
                $sHref = $nvSpopResolveUrl((string) ($slide['cta_href'] ?? '#'));
                $sBg = (string) ($slide['cta_bg'] ?? '#FF8A00');
                $sCol = (string) ($slide['cta_color'] ?? '#FFFFFF');
            ?>
                <div class="nv-spop__slide<?= $si === 0 ? ' is-active' : '' ?>" data-spop-slide="<?= $si ?>" aria-hidden="<?= $si === 0 ? 'false' : 'true' ?>">
                    <img src="<?= $nvSpopEsc($sImg) ?>" alt="<?= $nvSpopEsc($sAlt) ?>" class="nv-spop__img" loading="<?= $si === 0 ? 'eager' : 'lazy' ?>">
                    <?php if ($sCta !== ''): ?>
                        <div class="nv-spop__scrim" aria-hidden="true"></div>
                        <div class="nv-spop__foot">
                            <a href="<?= $nvSpopEsc($sHref) ?>" class="nv-spop__cta" data-spop-cta style="background:<?= $nvSpopEsc($sBg) ?>;color:<?= $nvSpopEsc($sCol) ?>">
                                <span><?= $nvSpopEsc($sCta) ?></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
(() => {
    const root = document.getElementById('nv-site-popup');
    if (!root) return;
    const card = root.querySelector('.nv-spop__card');
    const slides = Array.from(root.querySelectorAll('[data-spop-slide]'));
    const bars = Array.from(root.querySelectorAll('[data-spop-dot]'));
    const hash = String(root.getAttribute('data-spop-hash') || 'default');
    const delay = Math.max(0, parseInt(root.getAttribute('data-spop-delay') || '900', 10));
    const freq = String(root.getAttribute('data-spop-freq') || 'once_per_session');
    const key = 'nv_spop_dismissed_' + hash;
    const SLIDE_MS = 4500;

    let idx = 0;
    let timer = null;
    let paused = false;
    let prevOverflow = '';
    let touchStartX = null;

    function alreadyDismissed() {
        if (freq === 'always') return false;
        try {
            if (freq === 'once_per_day') {
                const raw = localStorage.getItem(key);
                if (!raw) return false;
                return (Date.now() - parseInt(raw, 10)) < 86400000;
            }
            return sessionStorage.getItem(key) === '1';
        } catch (e) { return false; }
    }
    function markDismissed() {
        if (freq === 'always') return;
        try {
            if (freq === 'once_per_day') localStorage.setItem(key, String(Date.now()));
            else sessionStorage.setItem(key, '1');
        } catch (e) {}
    }

    function stopTimer() {
        if (timer) { clearTimeout(timer); timer = null; }
    }
    function scheduleNext() {
        stopTimer();
        if (slides.length <= 1 || paused || !root.classList.contains('is-open')) return;
        timer = setTimeout(() => showSlide((idx + 1) % slides.length), SLIDE_MS);
    }

    function showSlide(nextIdx) {
        idx = (nextIdx + slides.length) % slides.length;
        slides.forEach((s, i) => {
            const on = i === idx;
            s.classList.toggle('is-active', on);
            s.setAttribute('aria-hidden', on ? 'false' : 'true');
        });
        bars.forEach((b, i) => {
            b.classList.remove('is-active', 'is-done');
            const fill = b.querySelector('i');
            if (fill) { fill.style.animation = 'none'; void fill.offsetWidth; fill.style.animation = ''; }
            if (i < idx) b.classList.add('is-done');
            else if (i === idx) b.classList.add('is-active');
        });
        scheduleNext();
    }

    function setPaused(val) {
        paused = val;
        root.classList.toggle('is-paused', val);
        if (val) stopTimer();
        else scheduleNext();
    }

    function openPopup() {
        prevOverflow = document.body.style.overflow;
        root.hidden = false;
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            root.classList.add('is-open');
            if (slides.length > 1) showSlide(0);
        });
    }
    function closePopup() {
        stopTimer();
        root.classList.remove('is-open');
        document.body.style.overflow = prevOverflow;
        markDismissed();
        setTimeout(() => { root.hidden = true; }, 260);
    }

    if (alreadyDismissed()) return;
    setTimeout(openPopup, delay);

    root.querySelector('[data-spop-close]')?.addEventListener('click', closePopup);
    root.querySelectorAll('[data-spop-cta]').forEach((el) => el.addEventListener('click', markDismissed));
    root.querySelector('[data-spop-prev]')?.addEventListener('click', () => showSlide(idx - 1));
    root.querySelector('[data-spop-next]')?.addEventListener('click', () => showSlide(idx + 1));
    bars.forEach((b) => b.addEventListener('click', () => showSlide(parseInt(b.getAttribute('data-spop-dot') || '0', 10))));
    root.addEventListener('click', (e) => { if (e.target === root) closePopup(); });
    document.addEventListener('keydown', (e) => {
        if (!root.classList.contains('is-open')) return;
        if (e.key === 'Escape') closePopup();
        else if (slides.length > 1 && e.key === 'ArrowRight') showSlide(idx + 1);
        else if (slides.length > 1 && e.key === 'ArrowLeft') showSlide(idx - 1);
    });

    if (slides.length > 1 && card) {
        card.addEventListener('mouseenter', () => setPaused(true));
        card.addEventListener('mouseleave', () => setPaused(false));
        card.addEventListener('focusin', () => setPaused(true));
        card.addEventListener('focusout', () => setPaused(false));
        card.addEventListener('touchstart', (e) => {
            setPaused(true);
            touchStartX = e.changedTouches && e.changedTouches[0] ? e.changedTouches[0].clientX : null;
        }, { passive: true });
        card.addEventListener('touchend', (e) => {
            const endX = e.changedTouches && e.changedTouches[0] ? e.changedTouches[0].clientX : null;
            if (touchStartX !== null && endX !== null) {
                const dx = endX - touchStartX;
                if (Math.abs(dx) > 40) showSlide(dx < 0 ? idx + 1 : idx - 1);
            }
            touchStartX = null;
            setPaused(false);
        }, { passive: true });
    }
})();
</script>
