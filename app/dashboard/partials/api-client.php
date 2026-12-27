<?php

declare(strict_types=1);
/**
 * Customer API Client & Shared Wallet State Helper (app/dashboard/partials/api-client.php)
 * Exposes:
 *   - window.nvCustomerApi      (dispatch, resolve, routes, config)
 *   - window.nvCustomerWallets  (list, get, nativeFromUsd, canAfford, debitUsd, creditNative, fmtNative, syncSelect)
 */
$nvCustomerApiCfg = [
    'endpoint_base' => (string) ($nvCustomerApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvCustomerApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvCustomerApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvCustomerApi['routes'] ?? null) ? $nvCustomerApi['routes'] : [],
];

$nvCustomerWalletSeed = [
    'default_code' => (string) ($nvCustomerDefaultWallet ?? 'NGN'),
    'wallets'      => array_values($nvCustomerWallets ?? nv_get_wallets(1.0)),
];
$nvCustomerUnreadSeed = count(array_filter($nvNotifications ?? [], static fn(array $n): bool => !empty($n['unread'])));
?>
<script>
(() => {
    const apiCfg = <?= json_encode($nvCustomerApiCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const walletSeed = <?= json_encode($nvCustomerWalletSeed, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
    const initialUnread = <?= (int) $nvCustomerUnreadSeed ?>;

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? String(meta.getAttribute('content') || '') : '';
    }

    function resolveRoute(routeKey) {
        const route = apiCfg.routes && apiCfg.routes[routeKey];
        if (!route) return null;
        const base = String(apiCfg.endpoint_base || '').replace(/\/+$/, '');
        const path = String(route.path || '');
        return {
            method: String(route.method || 'POST').toUpperCase(),
            path,
            url: base ? (base + '/' + path.replace(/^\/+/, '')) : path,
            live: base.length > 0 && path.length > 0,
        };
    }

    async function dispatch(routeKey, payload = {}, opts = {}) {
        const route = resolveRoute(routeKey);
        const method = String((opts && opts.method) || (route && route.method) || 'POST').toUpperCase();
        const url = route ? route.url : '';
        const detail = { routeKey, method, url, payload, mode: (route && route.live) ? 'live' : 'preview' };

        window.dispatchEvent(new CustomEvent('nv:customer:api', { detail }));

        if (!route || !route.live) {
            return { ok: true, mode: 'preview', routeKey, method, url, payload };
        }

        const headers = Object.assign({
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }, (opts && opts.headers) || {});

        const csrf = getCsrfToken();
        if (csrf && apiCfg.csrf_header) {
            headers[apiCfg.csrf_header] = csrf;
        }

        const controller = typeof AbortController === 'function' ? new AbortController() : null;
        const timer = controller ? setTimeout(() => controller.abort(), apiCfg.timeout_ms || 10000) : null;

        try {
            const fetchOpts = { method, headers, credentials: 'same-origin' };
            if (method !== 'GET' && method !== 'HEAD') {
                fetchOpts.body = JSON.stringify(payload);
            }
            if (controller) fetchOpts.signal = controller.signal;
            const res = await fetch(url, fetchOpts);
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                throw new Error((data && (data.message || data.error)) || `Request failed (${res.status})`);
            }
            return { ok: true, mode: 'live', status: res.status, routeKey, data };
        } finally {
            if (timer) clearTimeout(timer);
        }
    }

    // Shared reactive client-side wallet store
    const WALLETS_KEY = 'nv_cust_wallets_v1';
    const wallets = (walletSeed.wallets || []).map(w => Object.assign({}, w));
    try {
        const saved = JSON.parse(sessionStorage.getItem(WALLETS_KEY) || 'null');
        if (saved && typeof saved === 'object') {
            wallets.forEach(w => {
                if (typeof saved[w.code] === 'number' && Number.isFinite(saved[w.code])) {
                    w.amount = saved[w.code];
                }
            });
        }
    } catch (_) {}

    function persistWallets() {
        try {
            const map = {};
            wallets.forEach(w => { map[w.code] = w.amount; });
            sessionStorage.setItem(WALLETS_KEY, JSON.stringify(map));
        } catch (_) {}
        window.dispatchEvent(new CustomEvent('nv:customer:wallets', { detail: { wallets: wallets.map(w => Object.assign({}, w)) } }));
    }

    function getWallet(code) {
        const c = String(code || walletSeed.default_code || 'NGN').toUpperCase();
        return wallets.find(w => String(w.code).toUpperCase() === c) || wallets[0];
    }

    function nativeFromUsd(usd, code) {
        const w = getWallet(code);
        const rate = Number(w && w.rate) || 1;
        const dec = typeof (w && w.decimals) === 'number' ? w.decimals : 2;
        const val = Math.max(0, Number(usd) || 0) * rate;
        return Number(val.toFixed(dec));
    }

    function usdFromNative(amt, code) {
        const w = getWallet(code);
        const rate = Number(w && w.rate) || 1;
        return rate > 0 ? (Number(amt) || 0) / rate : (Number(amt) || 0);
    }

    function fmtNative(amt, code) {
        const w = getWallet(code);
        const sym = (w && w.symbol) || '$';
        const dec = typeof (w && w.decimals) === 'number' ? w.decimals : 2;
        return sym + (Number(amt) || 0).toLocaleString('en-US', {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function canAfford(usd, code) {
        const w = getWallet(code);
        if (!w) return false;
        return Number(w.amount || 0) >= nativeFromUsd(usd, w.code);
    }

    function debitUsd(usd, code) {
        const w = getWallet(code);
        if (!w) return false;
        const need = nativeFromUsd(usd, w.code);
        if (Number(w.amount || 0) < need) return false;
        const dec = typeof w.decimals === 'number' ? w.decimals : 2;
        w.amount = Math.max(0, Number((Number(w.amount) - need).toFixed(dec)));
        persistWallets();
        return true;
    }

    function debitNative(amt, code) {
        const w = getWallet(code);
        if (!w) return false;
        const need = Math.max(0, Number(amt) || 0);
        if (Number(w.amount || 0) < need) return false;
        const dec = typeof w.decimals === 'number' ? w.decimals : 2;
        w.amount = Math.max(0, Number((Number(w.amount) - need).toFixed(dec)));
        persistWallets();
        return true;
    }

    function creditNative(amt, code) {
        const w = getWallet(code);
        if (!w) return false;
        const add = Math.max(0, Number(amt) || 0);
        const dec = typeof w.decimals === 'number' ? w.decimals : 2;
        w.amount = Number((Number(w.amount) + add).toFixed(dec));
        persistWallets();
        return true;
    }

    function syncSelect(selectEl, preferredCode) {
        if (!selectEl) return;
        const cur = String(preferredCode || selectEl.value || walletSeed.default_code || 'NGN').toUpperCase();
        selectEl.innerHTML = wallets.map(w => {
            const label = w.code + ' Wallet (' + fmtNative(w.amount, w.code) + ')';
            const sel = String(w.code).toUpperCase() === cur ? ' selected' : '';
            return '<option value="' + w.code + '"' + sel + '>' + label + '</option>';
        }).join('');
    }

    function syncCartBadge() {
        let count = 0;
        try {
            const items = JSON.parse(localStorage.getItem('nv_cart_v1') || '[]');
            if (Array.isArray(items)) {
                count = items.reduce((s, it) => s + (Number(it && it.qty) || 1), 0);
            }
        } catch (_) {}
        document.querySelectorAll('[data-nv-cart-badge], .nv-cart-badge').forEach(el => {
            el.textContent = String(count);
            el.hidden = count <= 0;
        });
    }

    window.nvCustomerApi = {
        config: {
            endpoint_base: apiCfg.endpoint_base,
            csrf_header: apiCfg.csrf_header,
            timeout_ms: apiCfg.timeout_ms,
        },
        routes: apiCfg.routes,
        resolve: resolveRoute,
        dispatch,
    };

    window.nvCustomerWallets = {
        defaultCode: walletSeed.default_code || 'NGN',
        list: () => wallets.map(w => Object.assign({}, w)),
        get: getWallet,
        nativeFromUsd,
        usdFromNative,
        fmtNative,
        canAfford,
        debitUsd,
        debitNative,
        creditNative,
        syncSelect,
        syncCartBadge,
    };

    // Hydrate topbar unread & cart badges cleanly without altering shared layout-start.php
    const hydrateBadges = () => {
        syncCartBadge();
        try {
            const ntfState = JSON.parse(localStorage.getItem('nv_notif_read_v1') || 'null');
            const badgeEls = document.querySelectorAll('[data-nv-unread-badge], [data-notif-badge]');
            if (badgeEls.length && ntfState === null && initialUnread > 0) {
                badgeEls.forEach(el => {
                    if (!el.textContent.trim()) {
                        el.textContent = String(initialUnread);
                        el.hidden = false;
                    }
                });
            }
        } catch (_) {}
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', hydrateBadges);
    } else {
        hydrateBadges();
    }
})();
</script>
