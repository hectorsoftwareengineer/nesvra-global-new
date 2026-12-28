<?php

declare(strict_types=1);
/**
 * Partner API Client Bridge (app/partner/partials/api-client.php)
 * Exposes window.nvPartnerApi and window.nvPartnerUi for all Partner views.
 */
$nvPartApiCfg = [
    'endpoint_base' => (string) ($nvPartApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvPartApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvPartApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvPartApi['routes'] ?? null) ? $nvPartApi['routes'] : [],
];
?>
<div id="nv-part-toast" role="status" aria-live="polite" hidden style="position:fixed;right:20px;bottom:20px;z-index:130;padding:10px 16px;border-radius:12px;background:#151515;color:#fff;font-size:13px;font-weight:600;box-shadow:0 16px 36px rgba(0,0,0,.28)"></div>
<script>
(() => {
    const cfg = <?= json_encode($nvPartApiCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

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
        window.dispatchEvent(new CustomEvent('nv:partner:api', { detail: { routeKey, method, url, payload, mode: (route && route.live) ? 'live' : 'preview' } }));

        if (!route || !route.live) {
            return { ok: true, mode: 'preview', simulated: true, routeKey, method, url, payload, fieldErrors: {} };
        }

        const headers = Object.assign({ 'Accept': 'application/json', 'Content-Type': 'application/json' }, (opts && opts.headers) || {});
        const csrf = getCsrfToken();
        if (csrf && cfg.csrf_header) headers[cfg.csrf_header] = csrf;

        const controller = typeof AbortController === 'function' ? new AbortController() : null;
        const timer = controller ? setTimeout(() => controller.abort(), cfg.timeout_ms || 10000) : null;

        try {
            const fetchOpts = { method, headers, credentials: 'same-origin' };
            if (method !== 'GET' && method !== 'HEAD') fetchOpts.body = JSON.stringify(payload);
            if (controller) fetchOpts.signal = controller.signal;
            const res = await fetch(url, fetchOpts);
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                const fieldErrors = (data && (data.errors || data.fields)) || {};
                const message = (data && (data.message || data.error)) || `Request failed (${res.status})`;
                return { ok: false, mode: 'live', status: res.status, routeKey, error: message, fieldErrors, data };
            }
            return { ok: true, mode: 'live', status: res.status, routeKey, data, fieldErrors: {} };
        } catch (err) {
            return { ok: false, mode: 'live', status: 0, routeKey, error: 'Network error. Please try again.', fieldErrors: {} };
        } finally {
            if (timer) clearTimeout(timer);
        }
    }

    let toastTimer = null;
    function toast(msg) {
        const el = document.getElementById('nv-part-toast');
        if (!el) return;
        el.textContent = msg;
        el.hidden = false;
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { el.hidden = true; }, 2600);
    }

    async function copy(text, msg = 'Copied to clipboard.') {
        try {
            await navigator.clipboard.writeText(String(text || ''));
        } catch (e) {
            const ta = document.createElement('textarea');
            ta.value = String(text || '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        toast(msg);
    }

    function escapeHtml(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function firstFieldMessage(val) {
        if (Array.isArray(val)) return String(val[0] || '');
        if (val && typeof val === 'object') return String(Object.values(val)[0] || '');
        return String(val || '');
    }

    function applyFieldErrors(formEl, fieldErrors) {
        if (!formEl) return '';
        formEl.querySelectorAll('[data-field-err]').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        formEl.querySelectorAll('.is-invalid').forEach((el) => {
            el.classList.remove('is-invalid');
        });
        formEl.querySelectorAll('[aria-invalid="true"]').forEach((el) => {
            el.setAttribute('aria-invalid', 'false');
        });
        if (!fieldErrors || typeof fieldErrors !== 'object') return '';
        let firstMsg = '';
        Object.keys(fieldErrors).forEach((field) => {
            const msg = firstFieldMessage(fieldErrors[field]).trim();
            if (!msg) return;
            if (!firstMsg) firstMsg = msg;
            const input = formEl.querySelector('[name="' + CSS.escape(field) + '"]');
            if (input) {
                input.classList.add('is-invalid');
                input.setAttribute('aria-invalid', 'true');
            }
            const errNode = formEl.querySelector('[data-field-err="' + CSS.escape(field) + '"]');
            if (errNode) {
                errNode.textContent = msg;
                errNode.hidden = false;
            }
        });
        return firstMsg;
    }

    function renderLoading(containerEl, label = 'Loading...') {
        if (!containerEl) return;
        containerEl.innerHTML =
            '<div class="nv-part-state" role="status" aria-live="polite" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:32px 20px;color:var(--nv-muted);font-size:13.5px;font-weight:600">' +
                '<span aria-hidden="true" style="width:16px;height:16px;border-radius:50%;border:2px solid var(--nv-line-2);border-top-color:var(--nv-brand-blue,#2b5bff);display:inline-block;animation:nvPartSpin .7s linear infinite"></span>' +
                '<span>' + escapeHtml(label) + '</span>' +
            '</div>';
    }

    function renderError(containerEl, message, onRetry) {
        if (!containerEl) return;
        const msg = String(message || 'Something went wrong. Please try again.');
        containerEl.innerHTML =
            '<div class="nv-part-state" role="alert" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:32px 20px;text-align:center">' +
                '<b style="font-size:14.5px;color:var(--nv-bad,#d92d20)">Unable to load data</b>' +
                '<p style="margin:0;max-width:44ch;font-size:13px;color:var(--nv-muted);line-height:1.45">' + escapeHtml(msg) + '</p>' +
                (typeof onRetry === 'function'
                    ? '<button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-part-retry style="height:34px;padding:0 16px;font-size:12.5px">Retry</button>'
                    : '') +
            '</div>';
        const btn = containerEl.querySelector('[data-nv-part-retry]');
        if (btn && typeof onRetry === 'function') {
            btn.addEventListener('click', onRetry);
        }
    }

    function renderEmpty(containerEl, title, desc, actionLabel, onAction) {
        if (!containerEl) return;
        containerEl.innerHTML =
            '<div class="nv-part-state" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:36px 20px;text-align:center">' +
                '<b style="font-size:14.5px;color:var(--nv-ink)">' + escapeHtml(title || 'No items found') + '</b>' +
                (desc ? '<p style="margin:0;max-width:44ch;font-size:13px;color:var(--nv-muted);line-height:1.45">' + escapeHtml(desc) + '</p>' : '') +
                (actionLabel && typeof onAction === 'function'
                    ? '<button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-part-empty-act style="margin-top:6px;height:34px;padding:0 16px;font-size:12.5px">' + escapeHtml(actionLabel) + '</button>'
                    : '') +
            '</div>';
        const btn = containerEl.querySelector('[data-nv-part-empty-act]');
        if (btn && typeof onAction === 'function') {
            btn.addEventListener('click', onAction);
        }
    }

    if (!document.getElementById('nv-part-spin-style')) {
        const st = document.createElement('style');
        st.id = 'nv-part-spin-style';
        st.textContent = '@keyframes nvPartSpin{to{transform:rotate(360deg)}}';
        document.head.appendChild(st);
    }

    window.nvPartnerApi = {
        config: { endpoint_base: cfg.endpoint_base, csrf_header: cfg.csrf_header, timeout_ms: cfg.timeout_ms },
        routes: cfg.routes,
        resolve: resolveRoute,
        dispatch,
    };

    window.nvPartnerUi = { toast, copy, applyFieldErrors, renderLoading, renderError, renderEmpty };
})();
</script>
