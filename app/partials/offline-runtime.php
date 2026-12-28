<?php
/**
 * NESVRA Offline Runtime Partial (app/partials/offline-runtime.php)
 *
 * Self-contained styles, accessible toast stack, persistent offline pill,
 * online/offline listeners, offline cart notice, idle blog warmer, and
 * PWA install prompt binder. Zero dependency on runtime Tailwind compilation.
 */
?>
<style id="nv-offline-runtime-css">
    .nv-net-toasts {
        position: fixed;
        top: 84px;
        right: 18px;
        z-index: 2147481500;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: min(360px, calc(100vw - 24px));
        pointer-events: none;
        font-family: "Figtree", "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .nv-net-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid #E2E8F0;
        box-shadow: 0 18px 40px -18px rgba(8, 31, 92, 0.28), 0 4px 12px rgba(15, 23, 42, 0.06);
        color: #121111;
        font-size: 13.5px;
        line-height: 1.45;
        font-weight: 500;
        opacity: 0;
        transform: translateY(-8px) scale(0.98);
        transition: opacity 220ms ease, transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .nv-net-toast.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .nv-net-toast--warning {
        border-color: #FCD34D;
        background: rgba(255, 251, 235, 0.97);
    }

    .nv-net-toast--success {
        border-color: #A7F3D0;
        background: rgba(236, 253, 245, 0.97);
    }

    .nv-net-toast--info {
        border-color: #BFDBFE;
        background: rgba(239, 246, 255, 0.97);
    }

    .nv-net-toast__icon {
        flex: 0 0 auto;
        width: 22px;
        height: 22px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
    }

    .nv-net-toast--warning .nv-net-toast__icon {
        background: #FEF3C7;
        color: #B45309;
    }

    .nv-net-toast--success .nv-net-toast__icon {
        background: #D1FAE5;
        color: #047857;
    }

    .nv-net-toast--info .nv-net-toast__icon {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .nv-net-toast__msg {
        flex: 1 1 auto;
        min-width: 0;
    }

    .nv-net-toast__close {
        flex: 0 0 auto;
        border: 0;
        background: transparent;
        color: #64748B;
        font-size: 18px;
        line-height: 1;
        width: 24px;
        height: 24px;
        border-radius: 999px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: background 150ms ease, color 150ms ease;
    }

    .nv-net-toast__close:hover,
    .nv-net-toast__close:focus-visible {
        background: rgba(15, 23, 42, 0.08);
        color: #0F172A;
        outline: none;
    }

    .nv-offline-pill {
        position: fixed;
        left: 50%;
        bottom: max(16px, env(safe-area-inset-bottom, 0px));
        transform: translateX(-50%);
        z-index: 2147481500;
        display: inline-flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 10px;
        max-width: calc(100vw - 24px);
        padding: 8px 10px 8px 14px;
        border-radius: 999px;
        background: #081F5C;
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 14px 34px -12px rgba(8, 31, 92, 0.55);
        font-family: "Figtree", "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        font-size: 12.5px;
        line-height: 1.25;
        font-weight: 500;
    }

    .nv-offline-pill[hidden] {
        display: none !important;
    }

    .nv-offline-pill__dot {
        flex: 0 0 auto;
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #FF8A00;
        box-shadow: 0 0 0 3px rgba(255, 138, 0, 0.25);
    }

    .nv-offline-pill__text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .nv-offline-pill__links {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .nv-offline-pill__link {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: background 150ms ease;
    }

    .nv-offline-pill__link:hover,
    .nv-offline-pill__link:focus-visible {
        background: #2563FF;
        outline: none;
    }

    .nv-offline-cart-banner {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 16px;
        margin-bottom: 12px;
        padding: 11px 13px;
        border-radius: 14px;
        background: #FFFBEB;
        border: 1px solid #FCD34D;
        color: #92400E;
        font-family: "Figtree", "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        font-size: 12.5px;
        line-height: 1.45;
        font-weight: 500;
    }

    .nv-offline-cart-banner[hidden] {
        display: none !important;
    }

    .nv-offline-cart-banner svg {
        flex: 0 0 auto;
        margin-top: 1px;
        color: #B45309;
    }

    @media (max-width: 640px) {
        .nv-net-toasts {
            top: 76px;
            left: 12px;
            right: 12px;
            width: auto;
            margin: 0 auto;
            max-width: 420px;
        }

        .nv-offline-pill {
            gap: 8px;
            padding: 7px 9px 7px 12px;
            font-size: 12px;
        }

        .nv-offline-pill__text {
            max-width: 190px;
        }
    }
</style>

<div id="nv-net-toasts" class="nv-net-toasts" role="status" aria-live="polite" aria-atomic="false"></div>

<div id="nv-offline-pill" class="nv-offline-pill" role="status" aria-live="polite" hidden>
    <span class="nv-offline-pill__dot" aria-hidden="true"></span>
    <span class="nv-offline-pill__text">Offline mode &middot; Saved pages, blog &amp; cart available</span>
    <span class="nv-offline-pill__links">
        <a href="blog" class="nv-offline-pill__link">Blog</a>
        <a href="cart" class="nv-offline-pill__link">Cart</a>
    </span>
</div>

<script id="nv-offline-runtime-js">
(function () {
    'use strict';

    var toastContainer = document.getElementById('nv-net-toasts');
    var offlinePill = document.getElementById('nv-offline-pill');
    var cartBanner = null;
    var deferredInstallPrompt = null;
    var isStandalone = (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) ||
        window.navigator.standalone === true;

    var ICON_PATHS = {
        warning: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        success: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
        info: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    function nvNetToast(message, tone, durationMs) {
        if (!toastContainer) return null;
        var kind = (tone === 'warning' || tone === 'success' || tone === 'info') ? tone : 'info';
        var ttl = (typeof durationMs === 'number' && durationMs >= 0) ? durationMs : 4200;

        var toast = document.createElement('div');
        toast.className = 'nv-net-toast nv-net-toast--' + kind;

        var iconWrap = document.createElement('span');
        iconWrap.className = 'nv-net-toast__icon';
        iconWrap.innerHTML = ICON_PATHS[kind];

        var msgEl = document.createElement('div');
        msgEl.className = 'nv-net-toast__msg';
        msgEl.textContent = String(message || '');

        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'nv-net-toast__close';
        closeBtn.setAttribute('aria-label', 'Dismiss notification');
        closeBtn.innerHTML = '&times;';

        toast.appendChild(iconWrap);
        toast.appendChild(msgEl);
        toast.appendChild(closeBtn);
        toastContainer.appendChild(toast);

        var removed = false;
        var timerId = 0;

        function dismiss() {
            if (removed) return;
            removed = true;
            if (timerId) window.clearTimeout(timerId);
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 240);
        }

        closeBtn.addEventListener('click', dismiss);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        if (ttl > 0) {
            timerId = window.setTimeout(dismiss, ttl);
        }

        return dismiss;
    }

    window.nvNetToast = nvNetToast;

    function ensureCartBanner() {
        if (cartBanner) return cartBanner;
        var cartRoot = document.querySelector('[data-cart-page]');
        if (!cartRoot) return null;

        var banner = document.createElement('div');
        banner.id = 'nv-offline-cart-banner';
        banner.className = 'nv-offline-cart-banner';
        banner.setAttribute('role', 'status');
        banner.hidden = true;
        banner.innerHTML = ICON_PATHS.warning +
            '<span>Saved offline on this device. You can keep adding, editing, or removing items and complete payment once you reconnect.</span>';

        var checkoutBtn = cartRoot.querySelector('[data-cart-checkout]');
        if (checkoutBtn && checkoutBtn.parentNode) {
            checkoutBtn.parentNode.insertBefore(banner, checkoutBtn);
        } else {
            var summaryCard = cartRoot.querySelector('aside > div');
            if (summaryCard) {
                summaryCard.appendChild(banner);
            } else {
                cartRoot.insertBefore(banner, cartRoot.firstChild);
            }
        }

        cartBanner = banner;
        return cartBanner;
    }

    function syncOfflineUI() {
        var offline = navigator.onLine === false;
        if (offlinePill) {
            offlinePill.hidden = !offline;
        }
        var banner = ensureCartBanner();
        if (banner) {
            banner.hidden = !offline;
        }
    }

    if (navigator.onLine === false) {
        syncOfflineUI();
        nvNetToast(
            'You are offline. Cached pages, blog articles, and your cart are still available on this device.',
            'warning',
            6000
        );
    } else {
        syncOfflineUI();
    }

    window.addEventListener('offline', function () {
        syncOfflineUI();
        nvNetToast(
            'You are offline. Cached pages, blog articles, and your cart are still available on this device.',
            'warning',
            6000
        );
    });

    window.addEventListener('online', function () {
        syncOfflineUI();
        nvNetToast('You are back online.', 'success', 3200);
    });

    // Idle Background Blog Warmer (once per session)
    function warmTopBlogPosts() {
        if (navigator.onLine === false) return;
        if (!('serviceWorker' in navigator) || !navigator.serviceWorker.controller) return;
        try {
            if (window.sessionStorage.getItem('nv_sw_warmed_v4') === '1') return;
        } catch (_err) {
            return;
        }

        fetch('blog-api.php', { credentials: 'same-origin' })
            .then(function (res) {
                if (!res || !res.ok) return null;
                return res.json();
            })
            .then(function (data) {
                if (!data || !data.ok || !Array.isArray(data.posts)) return;
                var urls = [];
                var topPosts = data.posts.slice(0, 8);
                for (var i = 0; i < topPosts.length; i += 1) {
                    var slug = topPosts[i] && topPosts[i].slug ? String(topPosts[i].slug).trim() : '';
                    if (!slug) continue;
                    var q = encodeURIComponent(slug);
                    urls.push('blog-post?slug=' + q);
                    urls.push('blog-post.php?slug=' + q);
                }
                if (urls.length && navigator.serviceWorker.controller) {
                    navigator.serviceWorker.controller.postMessage({
                        type: 'WARM_URLS',
                        urls: urls
                    });
                    try {
                        window.sessionStorage.setItem('nv_sw_warmed_v4', '1');
                    } catch (_err2) {}
                }
            })
            .catch(function () {});
    }

    function scheduleBlogWarm() {
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(warmTopBlogPosts, { timeout: 3500 });
        } else {
            window.setTimeout(warmTopBlogPosts, 1800);
        }
    }

    if (document.readyState === 'complete') {
        scheduleBlogWarm();
    } else {
        window.addEventListener('load', scheduleBlogWarm, { once: true });
    }

    // PWA Install Prompt Binder
    function setInstallButtonsVisible(visible) {
        var btns = document.querySelectorAll('[data-nv-pwa-install]');
        for (var i = 0; i < btns.length; i += 1) {
            var btn = btns[i];
            if (visible && !isStandalone) {
                btn.hidden = false;
                btn.classList.remove('hidden');
                btn.setAttribute('aria-hidden', 'false');
            } else {
                btn.hidden = true;
                btn.classList.add('hidden');
                btn.setAttribute('aria-hidden', 'true');
            }
        }
    }

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredInstallPrompt = e;
        setInstallButtonsVisible(true);
    });

    document.addEventListener('click', function (e) {
        var target = e.target && e.target.closest ? e.target.closest('[data-nv-pwa-install]') : null;
        if (!target || !deferredInstallPrompt) return;
        e.preventDefault();
        var promptEvent = deferredInstallPrompt;
        deferredInstallPrompt = null;
        try {
            promptEvent.prompt();
            if (promptEvent.userChoice && typeof promptEvent.userChoice.then === 'function') {
                promptEvent.userChoice.then(function (choice) {
                    if (choice && choice.outcome === 'accepted') {
                        setInstallButtonsVisible(false);
                    }
                }).catch(function () {});
            }
        } catch (_err) {}
    });

    window.addEventListener('appinstalled', function () {
        deferredInstallPrompt = null;
        isStandalone = true;
        setInstallButtonsVisible(false);
        nvNetToast('NESVRA has been installed on your device.', 'success', 4200);
    });
})();
</script>
