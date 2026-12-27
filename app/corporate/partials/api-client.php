<?php

declare(strict_types=1);
/**
 * Corporate API Client Bridge (app/corporate/partials/api-client.php)
 * Exposes window.nvCorpApi hydrated from $nvCorpApi in corporate-data.php.
 *
 * Behavior:
 * - Always emits window CustomEvent('nv:corporate:api', { detail: { routeKey, method, url, payload } }).
 * - When endpoint_base is configured in corporate-data.php, performs a real fetch() JSON request
 *   with timeout and optional CSRF header read from <meta name="csrf-token">.
 * - When endpoint_base is empty, resolves cleanly in preview mode with
 *   { ok: true, mode: 'preview', routeKey, method, url, payload }.
 */
$nvApiClientCfg = [
    'endpoint_base' => (string) ($nvCorpApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvCorpApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvCorpApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvCorpApi['routes'] ?? null) ? $nvCorpApi['routes'] : [],
];
?>
<script>
(() => {
    const cfg = <?= json_encode($nvApiClientCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? String(meta.getAttribute('content') || '') : '';
    }

    function resolveRoute(routeKey) {
        const route = cfg.routes && cfg.routes[routeKey];
        if (!route) return null;
        const base = String(cfg.endpoint_base || '').replace(/\/+$/, '');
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

        window.dispatchEvent(new CustomEvent('nv:corporate:api', { detail }));

        if (!route || !route.live) {
            return { ok: true, mode: 'preview', routeKey, method, url, payload };
        }

        const headers = Object.assign({
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }, (opts && opts.headers) || {});

        const csrf = getCsrfToken();
        if (csrf && cfg.csrf_header) {
            headers[cfg.csrf_header] = csrf;
        }

        const controller = typeof AbortController === 'function' ? new AbortController() : null;
        const timer = controller ? setTimeout(() => controller.abort(), cfg.timeout_ms || 10000) : null;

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

    window.nvCorpApi = {
        config: {
            endpoint_base: cfg.endpoint_base,
            csrf_header: cfg.csrf_header,
            timeout_ms: cfg.timeout_ms,
        },
        routes: cfg.routes,
        resolve: resolveRoute,
        dispatch,
    };
})();
</script>
