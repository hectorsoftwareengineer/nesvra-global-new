<?php

declare(strict_types=1);
/**
 * Developer API Client Bridge & Reusable UI State Helpers (app/developer/partials/api-client.php)
 * Exposes:
 *   - window.nvDevApi  (typed route resolver + fetch dispatcher with fieldErrors & abort timeout)
 *   - window.nvDevUi   (loading skeleton, empty, error+retry, no-permission, PIN/2FA step-up modal)
 */
$nvDevApiCfg = [
    'endpoint_base' => (string) ($nvDevApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvDevApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvDevApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvDevApi['routes'] ?? null) ? $nvDevApi['routes'] : [],
];
?>
<div class="nv-dev-stepup" id="nv-dev-stepup-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dev-stepup-title" hidden>
    <div class="nv-dev-stepup__box">
        <div class="nv-dev-stepup__inner">
            <h3 id="nv-dev-stepup-title">Confirm sensitive action</h3>
            <p id="nv-dev-stepup-msg">Enter your 4 to 6 digit developer PIN or 2FA code to continue.</p>
            <form id="nv-dev-stepup-form" novalidate>
                <input type="password" inputmode="numeric" maxlength="6" autocomplete="one-time-code" class="nv-dev-stepup__input" id="nv-dev-stepup-code" placeholder="••••••" aria-label="Security PIN or 2FA code">
                <div class="nv-dev-stepup__err" id="nv-dev-stepup-err" hidden></div>
                <div class="nv-dev-stepup__foot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-dev-stepup-cancel" style="height:36px;padding:0 16px">Cancel</button>
                    <button type="submit" class="nv-dev-btn-3d" id="nv-dev-stepup-confirm" style="height:36px;padding:0 18px">Verify &amp; continue</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const cfg = <?= json_encode($nvDevApiCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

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

        window.dispatchEvent(new CustomEvent('nv:dev:api', { detail }));

        if (!route || !route.live) {
            return { ok: true, mode: 'preview', simulated: true, routeKey, method, url, payload, fieldErrors: {} };
        }

        const headers = Object.assign({
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }, (opts && opts.headers) || {});

        const csrf = getCsrfToken();
        if (csrf && cfg.csrf_header) {
            headers[cfg.csrf_header] = csrf;
        }
        if (opts && opts.stepUpCode) {
            headers['X-Step-Up-Code'] = String(opts.stepUpCode);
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
                const fieldErrors = (data && (data.errors || data.fields || (data.error && data.error.fields))) || {};
                const message = (data && (data.message || (data.error && data.error.message) || data.error)) || `Request failed (${res.status})`;
                return { ok: false, mode: 'live', status: res.status, routeKey, error: message, fieldErrors, data };
            }
            return { ok: true, mode: 'live', status: res.status, routeKey, data, fieldErrors: {} };
        } catch (err) {
            return {
                ok: false,
                mode: 'live',
                status: 0,
                routeKey,
                error: (err && err.name === 'AbortError') ? 'Request timed out. Please retry.' : 'Network error. Check your connection and retry.',
                fieldErrors: {},
            };
        } finally {
            if (timer) clearTimeout(timer);
        }
    }

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }

    function renderLoading(el, rows = 3) {
        if (!el) return;
        const bars = Array.from({ length: Math.max(1, rows) }, () => '<div class="nv-dev-skeleton__row"></div>').join('');
        el.innerHTML = `<div class="nv-dev-skeleton" aria-busy="true" aria-label="Loading">${bars}</div>`;
    }

    function renderEmpty(el, title, body, ctaHtml = '') {
        if (!el) return;
        el.innerHTML = `<div class="nv-dev-state">
            <div class="nv-dev-state__ico" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <h3>${esc(title || 'Nothing here yet')}</h3>
            <p>${esc(body || 'Records will appear once activity begins.')}</p>
            ${ctaHtml || ''}
        </div>`;
    }

    function renderError(el, message, onRetry) {
        if (!el) return;
        el.innerHTML = `<div class="nv-dev-state" role="alert">
            <div class="nv-dev-state__ico nv-dev-state__ico--bad" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <h3>Unable to load data</h3>
            <p>${esc(message || 'The server did not respond. Please try again.')}</p>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-retry style="height:36px;padding:0 16px;margin-top:4px">Retry</button>
        </div>`;
        const btn = el.querySelector('[data-nv-retry]');
        if (btn && typeof onRetry === 'function') btn.addEventListener('click', onRetry);
    }

    function renderNoPermission(el, requiredRole = 'Owner or Developer') {
        if (!el) return;
        el.innerHTML = `<div class="nv-dev-state" role="alert">
            <div class="nv-dev-state__ico nv-dev-state__ico--warn" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h3>Restricted access</h3>
            <p>Your current team role does not have permission for this action. Required role: ${esc(requiredRole)}.</p>
        </div>`;
    }

    function confirmStepUp({ title = 'Confirm sensitive action', message = 'Enter your 4 to 6 digit developer PIN or 2FA code to continue.', actionLabel = 'Verify & continue' } = {}) {
        const modal = document.getElementById('nv-dev-stepup-modal');
        const titleEl = document.getElementById('nv-dev-stepup-title');
        const msgEl = document.getElementById('nv-dev-stepup-msg');
        const inputEl = document.getElementById('nv-dev-stepup-code');
        const errEl = document.getElementById('nv-dev-stepup-err');
        const form = document.getElementById('nv-dev-stepup-form');
        const cancelBtn = document.getElementById('nv-dev-stepup-cancel');
        const confirmBtn = document.getElementById('nv-dev-stepup-confirm');

        if (!modal || !form || !inputEl) return Promise.resolve('0000');

        titleEl.textContent = title;
        msgEl.textContent = message;
        confirmBtn.textContent = actionLabel;
        inputEl.value = '';
        errEl.hidden = true;
        modal.hidden = false;
        setTimeout(() => inputEl.focus(), 30);

        return new Promise((resolve) => {
            function cleanup(val) {
                modal.hidden = true;
                form.removeEventListener('submit', onSubmit);
                cancelBtn.removeEventListener('click', onCancel);
                modal.removeEventListener('click', onBackdrop);
                resolve(val);
            }
            function onCancel() { cleanup(null); }
            function onBackdrop(e) { if (e.target === modal) cleanup(null); }
            function onSubmit(e) {
                e.preventDefault();
                const code = String(inputEl.value || '').trim();
                if (!/^\d{4,6}$/.test(code)) {
                    errEl.textContent = 'Enter a valid 4 to 6 digit numeric PIN or 2FA code.';
                    errEl.hidden = false;
                    return;
                }
                cleanup(code);
            }
            form.addEventListener('submit', onSubmit);
            cancelBtn.addEventListener('click', onCancel);
            modal.addEventListener('click', onBackdrop);
        });
    }

    window.nvDevApi = {
        config: {
            endpoint_base: cfg.endpoint_base,
            csrf_header: cfg.csrf_header,
            timeout_ms: cfg.timeout_ms,
        },
        routes: cfg.routes,
        resolve: resolveRoute,
        dispatch,
    };

    window.nvDevUi = {
        renderLoading,
        renderEmpty,
        renderError,
        renderNoPermission,
        confirmStepUp,
    };
})();
</script>
