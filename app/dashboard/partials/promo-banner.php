<?php
/**
 * NESVRA promo banner: compact auto-scrolling coupon strip (app/dashboard/partials/promo-banner.php)
 * Self-contained: data, styles, markup, SVG art and controls in one file.
 *
 * Optional caller overrides:
 *   $promoBanners          array  Slides: tag, title, sub, off, code, cta, href, theme, art
 *   $promoBannerIntervalMs int    Auto-advance in ms (defaults to 5000; 0 disables auto-scroll)
 */
$nvPromoSlides = (isset($promoBanners) && is_array($promoBanners) && !empty($promoBanners))
    ? array_values($promoBanners)
    : [
        [
            'tag'   => 'Gift cards & gaming',
            'title' => '10% off gift cards & gaming',
            'sub'   => 'Orders of $25.00+ across Gift cards and Gaming.',
            'off'   => '10% OFF',
            'code'  => 'NESVRA10',
            'cta'   => 'Apply to cart',
            'href'  => 'index.php?page=cart',
            'theme' => 'cream',
            'art'   => 'gift',
        ],
        [
            'tag'   => 'Travel eSIM',
            'title' => 'Save $5 on any Travel eSIM',
            'sub'   => 'Instant $5.00 off regional or global eSIM plans.',
            'off'   => '$5 OFF',
            'code'  => 'ESIM5',
            'cta'   => 'Apply to cart',
            'href'  => 'index.php?page=cart',
            'theme' => 'blue',
            'art'   => 'sim',
        ],
        [
            'tag'   => 'Member credit',
            'title' => 'Member appreciation credit',
            'sub'   => 'Flat $5.00 off software licences or digital bundles.',
            'off'   => '$5 OFF',
            'code'  => 'WELCOME5',
            'cta'   => 'Apply to cart',
            'href'  => 'index.php?page=cart',
            'theme' => 'mint',
            'art'   => 'key',
        ],
        [
            'tag'   => 'Gaming',
            'title' => 'Weekend Gaming Wallet Boost',
            'sub'   => '15% off PlayStation, Steam, and Roblox top-ups over $40.',
            'off'   => '15% OFF',
            'code'  => 'GAMING15',
            'cta'   => 'Apply to cart',
            'href'  => 'index.php?page=cart',
            'theme' => 'purple',
            'art'   => 'pad',
        ],
    ];

$nvPromoInterval = isset($promoBannerIntervalMs) ? max(0, (int) $promoBannerIntervalMs) : 5000;
$nvPromoEsc = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

/* Same flat colour identity: [bg, ink, accent] */
$nvPromoThemes = [
    'cream'  => ['#F3E8D6', '#1D1B2E', '#E8553D'],
    'blue'   => ['#2F5BFF', '#FFFFFF', '#FFD23F'],
    'mint'   => ['#CDEFE0', '#0B2A22', '#0F9D75'],
    'purple' => ['#7A5CFA', '#FFFFFF', '#C8F03C'],
    'navy'   => ['#0B1F5C', '#FFFFFF', '#FF8A00'],
    'orange' => ['#FF8A00', '#1B1206', '#FFFFFF'],
    'pink'   => ['#FFD3DF', '#3A0F1C', '#E8336B'],
];

/* Subtle stroke line art */
$nvPromoArt = [
    'gift' => '<rect x="30" y="86" width="140" height="92" rx="10"/><rect x="22" y="58" width="156" height="30" rx="8"/><path d="M100 58v120M100 58c-8-26-44-30-44-10 0 14 24 10 44 10zM100 58c8-26 44-30 44-10 0 14-24 10-44 10z"/>',
    'sim'  => '<path d="M60 20h58l32 32v118a12 12 0 0 1-12 12H60a12 12 0 0 1-12-12V32a12 12 0 0 1 12-12z"/><rect x="72" y="84" width="54" height="50" rx="8"/><path d="M72 109h54M99 84v50"/>',
    'key'  => '<circle cx="64" cy="100" r="38"/><circle cx="64" cy="100" r="12"/><path d="M102 100h78M150 100v26M170 100v18"/>',
    'pad'  => '<path d="M52 66h96c22 0 34 22 40 58 4 26-6 40-22 40-14 0-20-12-30-26H64c-10 14-16 26-30 26-16 0-26-14-22-40 6-36 18-58 40-58z"/><path d="M62 96v28M48 110h28"/><circle cx="130" cy="100" r="6"/><circle cx="150" cy="118" r="6"/>',
];

$nvIcCopy  = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="3"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>';
$nvIcArrow = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$nvIcCart  = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.4 11h10.2L20 8H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/></svg>';
?>
<style>
.nv-adban { --gap: 12px; position: relative; width: 100%; }
.nv-adban * { box-sizing: border-box; }
.nv-adban__track {
    display: flex; gap: var(--gap); overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none;
    overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch; border-radius: 20px;
}
.nv-adban__track::-webkit-scrollbar { display: none; }

.nv-adban__slide {
    position: relative; flex: 0 0 100%; min-width: 0; scroll-snap-align: start; overflow: hidden; isolation: isolate;
    display: flex; align-items: center; justify-content: space-between; gap: 20px;
    padding: 18px 26px 38px; border-radius: 20px;
    background: var(--bg); color: var(--ink);
}
.nv-adban__art {
    position: absolute; z-index: -1; right: 140px; top: -28px; width: 190px; height: 190px;
    fill: none; stroke: var(--ink); stroke-width: 3.4; stroke-linecap: round; stroke-linejoin: round;
    opacity: .09; transform: rotate(-12deg); pointer-events: none;
}

.nv-adban__body { min-width: 0; flex: 1; }
.nv-adban__top { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 6px; }
.nv-adban__tag {
    display: inline-flex; align-items: center; height: 22px; padding: 0 9px; border-radius: 999px;
    font-size: 11px; font-weight: 600;
    background: rgba(0, 0, 0, .08); background: color-mix(in srgb, var(--ink) 11%, transparent);
}
.nv-adban__off {
    display: inline-flex; align-items: center; height: 22px; padding: 0 9px; border-radius: 999px;
    font-size: 11px; font-weight: 800; letter-spacing: .04em;
    background: var(--ink2); color: #151515;
}
.nv-adban__title { margin: 0; font-size: 20px; line-height: 1.15; font-weight: 700; letter-spacing: -.02em; color: inherit; }
.nv-adban__sub { margin: 3px 0 0; font-size: 13px; line-height: 1.38; opacity: .84; }

.nv-adban__actions { display: flex; align-items: center; gap: 8px; flex: none; flex-wrap: wrap; }
.nv-adban__cta {
    display: inline-flex; align-items: center; gap: 7px; height: 38px; padding: 0 16px; border-radius: 999px;
    text-decoration: none; background: var(--ink); color: var(--bg); font-size: 13px; font-weight: 700;
    white-space: nowrap; transition: transform .18s ease, box-shadow .18s ease;
}
.nv-adban__cta:hover { transform: translateY(-1px); box-shadow: 0 10px 18px -10px rgba(0, 0, 0, .45); }
.nv-adban__copy {
    display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 15px; border-radius: 999px;
    border: 1.5px solid color-mix(in srgb, var(--ink) 28%, transparent);
    background: rgba(255, 255, 255, .24); color: inherit;
    font: 700 12.5px/1 inherit; font-family: inherit; cursor: pointer; white-space: nowrap;
    transition: background-color .16s ease, transform .15s ease;
}
.nv-adban__copy:hover { background: rgba(255, 255, 255, .4); }
.nv-adban__copy:active { transform: scale(.97); }
.nv-adban__copy.is-done { background: #16a34a; border-color: #16a34a; color: #fff; }

/* ---- controls ---- */
.nv-adban__ctrl {
    position: absolute; left: 26px; right: 26px; bottom: 10px; z-index: 5;
    display: flex; align-items: center; justify-content: space-between; pointer-events: none; color: var(--cink, #fff);
}
.nv-adban__segs { display: flex; align-items: center; gap: 6px; pointer-events: auto; }
.nv-adban__seg {
    height: 3.5px; width: 22px; padding: 0; border: 0; border-radius: 99px;
    background: currentColor; opacity: .3; cursor: pointer; transition: width .3s ease, opacity .3s ease;
}
.nv-adban__seg.is-active { width: 38px; opacity: 1; }
.nv-adban__count { margin-left: 6px; font-size: 11px; font-weight: 700; font-variant-numeric: tabular-nums; opacity: .8; }
.nv-adban__arrows { display: flex; gap: 6px; pointer-events: auto; }
.nv-adban__nav {
    display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%;
    border: 1.5px solid currentColor; background: transparent; color: inherit; cursor: pointer;
    opacity: .85; transition: opacity .15s ease, background .15s ease;
}
.nv-adban__nav:hover { opacity: 1; background: rgba(255, 255, 255, .14); }
.nv-adban a:focus-visible, .nv-adban button:focus-visible { outline: 2px solid currentColor; outline-offset: 2px; }

@media (max-width: 820px) {
    .nv-adban__track { border-radius: 16px; }
    .nv-adban__slide {
        flex-basis: 92%; flex-direction: column; align-items: flex-start; gap: 10px;
        padding: 14px 16px 34px; border-radius: 16px;
    }
    .nv-adban__top { margin-bottom: 4px; }
    .nv-adban__title { font-size: 17px; }
    .nv-adban__sub { font-size: 12px; }
    .nv-adban__actions { width: 100%; }
    .nv-adban__cta, .nv-adban__copy { height: 34px; padding: 0 13px; font-size: 12px; }
    .nv-adban__art { right: -24px; top: -24px; width: 130px; height: 130px; }
    .nv-adban__ctrl { left: 16px; right: 16px; bottom: 9px; }
    .nv-adban__arrows { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    .nv-adban__seg, .nv-adban__cta, .nv-adban__copy { transition: none; }
    .nv-adban__track { scroll-behavior: auto; }
}
</style>

<section class="nv-adban" id="nv-ov-banner" aria-roledescription="carousel" aria-label="Promotions and coupons" data-interval="<?= $nvPromoInterval ?>">
    <div class="nv-adban__track" data-ad-track tabindex="0">
        <?php foreach ($nvPromoSlides as $i => $bn):
            $th = $nvPromoThemes[$bn['theme'] ?? 'cream'] ?? $nvPromoThemes['cream'];
            $art = $nvPromoArt[$bn['art'] ?? 'gift'] ?? $nvPromoArt['gift'];
        ?>
            <article class="nv-adban__slide" data-ad-slide data-ink="<?= $nvPromoEsc($th[1]) ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($nvPromoSlides) ?>"
                     style="--bg: <?= $nvPromoEsc($th[0]) ?>; --ink: <?= $nvPromoEsc($th[1]) ?>; --ink2: <?= $nvPromoEsc($th[2]) ?>;">
                <svg class="nv-adban__art" viewBox="0 0 200 200" aria-hidden="true"><?= $art ?></svg>

                <div class="nv-adban__body">
                    <div class="nv-adban__top">
                        <?php if (!empty($bn['tag'])): ?><span class="nv-adban__tag"><?= $nvPromoEsc($bn['tag']) ?></span><?php endif; ?>
                        <?php if (!empty($bn['off'])): ?><span class="nv-adban__off"><?= $nvPromoEsc($bn['off']) ?></span><?php endif; ?>
                    </div>
                    <h2 class="nv-adban__title"><?= $nvPromoEsc($bn['title'] ?? '') ?></h2>
                    <p class="nv-adban__sub"><?= $nvPromoEsc($bn['sub'] ?? '') ?></p>
                </div>

                <div class="nv-adban__actions">
                    <?php if (!empty($bn['code'])): ?>
                        <button type="button" class="nv-adban__copy" data-ad-copy="<?= $nvPromoEsc($bn['code']) ?>" aria-label="Copy promo code <?= $nvPromoEsc($bn['code']) ?>">
                            <?= $nvIcCopy ?><span>Copy code</span>
                        </button>
                    <?php endif; ?>
                    <a class="nv-adban__cta" href="<?= $nvPromoEsc($bn['href'] ?? '#') ?>"><?= $nvIcCart ?><?= $nvPromoEsc($bn['cta'] ?? 'Apply to cart') ?><?= $nvIcArrow ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="nv-adban__ctrl" data-ad-ctrl>
        <div class="nv-adban__segs" role="tablist" aria-label="Choose a promotion">
            <?php foreach ($nvPromoSlides as $i => $bn): ?>
                <button type="button" class="nv-adban__seg<?= $i === 0 ? ' is-active' : '' ?>" data-ad-dot="<?= $i ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="Show promotion <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
            <span class="nv-adban__count" data-ad-count>01 / <?= str_pad((string) count($nvPromoSlides), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div class="nv-adban__arrows">
            <button type="button" class="nv-adban__nav" data-ad-prev aria-label="Previous promotion"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" class="nv-adban__nav" data-ad-next aria-label="Next promotion"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>

    <script>
    (function () {
        'use strict';
        var root = document.currentScript.parentNode;
        var track = root.querySelector('[data-ad-track]');
        var slides = Array.from(root.querySelectorAll('[data-ad-slide]'));
        var dots = Array.from(root.querySelectorAll('[data-ad-dot]'));
        var count = root.querySelector('[data-ad-count]');
        var ctrl = root.querySelector('[data-ad-ctrl]');
        var delay = parseInt(root.dataset.interval || '5000', 10);
        var idx = 0, timer = null, total = slides.length;
        if (!total) return;
        var pad = function (n) { return (n < 10 ? '0' : '') + n; };

        function paint(i) {
            idx = i;
            dots.forEach(function (d, k) { d.classList.toggle('is-active', k === i); d.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
            if (count) count.textContent = pad(i + 1) + ' / ' + pad(total);
            ctrl.style.setProperty('--cink', slides[i].dataset.ink || '#fff');
        }
        function go(i) {
            i = (i + total) % total;
            track.scrollTo({ left: slides[i].offsetLeft - track.offsetLeft, behavior: 'smooth' });
            paint(i);
        }
        var raf;
        track.addEventListener('scroll', function () {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(function () {
                var best = 0, bd = 1e9;
                slides.forEach(function (s, k) { var d = Math.abs((s.offsetLeft - track.offsetLeft) - track.scrollLeft); if (d < bd) { bd = d; best = k; } });
                if (best !== idx) paint(best);
            });
        }, { passive: true });

        root.querySelector('[data-ad-prev]').addEventListener('click', function () { go(idx - 1); start(); });
        root.querySelector('[data-ad-next]').addEventListener('click', function () { go(idx + 1); start(); });
        dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.adDot); start(); }); });
        track.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') { go(idx + 1); e.preventDefault(); }
            if (e.key === 'ArrowLeft') { go(idx - 1); e.preventDefault(); }
        });

        /* copy code */
        root.querySelectorAll('[data-ad-copy]').forEach(function (b) {
            b.addEventListener('click', function () {
                var code = b.dataset.adCopy, label = b.querySelector('span');
                var done = function () { b.classList.add('is-done'); label.textContent = 'Copied!'; setTimeout(function () { b.classList.remove('is-done'); label.textContent = 'Copy code'; }, 1600); };
                if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(code).then(done, fallback); } else { fallback(); }
                function fallback() { var t = document.createElement('textarea'); t.value = code; t.style.position = 'fixed'; t.style.opacity = '0'; document.body.appendChild(t); t.select(); try { document.execCommand('copy'); } catch (e) {} document.body.removeChild(t); done(); }
            });
        });

        /* auto-scroll (5s default; pauses on hover/touch/focus; respects reduced motion) */
        function stop() { if (timer) { clearInterval(timer); timer = null; } }
        function start() {
            stop();
            if (delay <= 0 || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
            timer = setInterval(function () { go(idx + 1); }, delay);
        }
        ['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) { root.addEventListener(ev, stop, { passive: true }); });
        ['mouseleave', 'focusout'].forEach(function (ev) { root.addEventListener(ev, start); });
        paint(0); start();
    })();
    </script>
</section>
