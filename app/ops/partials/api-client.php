<?php

declare(strict_types=1);
/**
 * Operations & Support API Client & Shared UI Helpers (app/ops/partials/api-client.php)
 * Exposes window.nvOpsApi and window.nvOpsUi across all Ops pages, including the
 * mandatory Audit Reason modal for sensitive actions (retries, approvals, code reveals, routing).
 */
$nvOpsApiCfg = [
    'endpoint_base' => (string) ($nvOpsApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvOpsApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvOpsApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvOpsApi['routes'] ?? null) ? $nvOpsApi['routes'] : [],
];
?>
<style>
@keyframes nvOpsSpin { to { transform: rotate(360deg); } }
.nv-ops-toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 140;
    max-width: 380px;
    padding: 11px 16px;
    border-radius: 12px;
    background: #151518;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.32);
}
.nv-ops-toast[hidden] { display: none; }
.nv-ops-modal {
    position: fixed;
    inset: 0;
    z-index: 135;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-ops-modal[hidden] { display: none; }
.nv-ops-mbox {
    width: 100%;
    max-width: 470px;
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-ops-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-ops-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-ops-minner h3 { margin: 0; font-size: 17.5px; font-weight: 700; color: var(--nv-ink); }
.nv-ops-minner p { margin: 6px 0 0; font-size: 13px; line-height: 1.45; color: var(--nv-muted); }
.nv-ops-reason-ta {
    width: 100%;
    min-height: 88px;
    margin-top: 8px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-surface);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13.5px;
    resize: vertical;
}
html[data-theme="dark"] .nv-ops-reason-ta { background: var(--nv-card-2); }
.nv-ops-reason-ta:focus {
    outline: none;
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-ops-reason-ta.is-invalid {
    border-color: var(--nv-bad, #d92d20);
    box-shadow: 0 0 0 3px rgba(217, 45, 32, 0.12);
}
.nv-ops-merr {
    margin: 6px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad, #d92d20);
}
.nv-ops-merr[hidden] { display: none; }
.nv-ops-mfoot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 16px;
}
</style>

<div id="nv-ops-toast" class="nv-ops-toast" role="status" aria-live="polite" hidden></div>

<div id="nv-ops-reason-modal" class="nv-ops-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ops-rm-title" hidden>
    <div class="nv-ops-mbox">
        <div class="nv-ops-minner">
            <h3 id="nv-ops-rm-title">Confirm operations action</h3>
            <p id="nv-ops-rm-desc">Every manual action requires a reason and is recorded in the immutable audit log.</p>
            <form id="nv-ops-rm-form" novalidate style="margin-top:14px">
                <label for="nv-ops-rm-input" style="font-size:12.5px;font-weight:600;color:var(--nv-ink-2)">Audit reason (required)</label>
                <textarea id="nv-ops-rm-input" name="reason" class="nv-ops-reason-ta" placeholder="Explain why you are taking this action (e.g. Status check confirmed HTTP 503 failure)."></textarea>
                <p id="nv-ops-rm-err" class="nv-ops-merr" role="alert" hidden></p>
                <div class="nv-ops-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-rm-cancel" style="height:38px;padding:0 16px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-ops-rm-submit" style="height:38px;padding:0 18px">Confirm action</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const cfg = <?= json_encode($nvOpsApiCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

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

    function makeIdempotencyKey(routeKey) {
        const rand = (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function')
            ? crypto.randomUUID()
            : (Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10));
        return 'nvops-' + String(routeKey || 'write').replace(/[^a-z0-9._-]+/gi, '-') + '-' + rand;
    }

    async function dispatch(routeKey, payload = {}, opts = {}) {
        const route = resolveRoute(routeKey);
        const method = String((opts && opts.method) || (route && route.method) || 'POST').toUpperCase();
        const url = route ? route.url : '';
        const isWrite = (method !== 'GET' && method !== 'HEAD');
        const idempotencyKey = isWrite
            ? String((opts && opts.idempotencyKey) || makeIdempotencyKey(routeKey))
            : '';

        window.dispatchEvent(new CustomEvent('nv:ops:api', {
            detail: { routeKey, method, url, payload, idempotencyKey, mode: (route && route.live) ? 'live' : 'preview' },
        }));

        if (!route || !route.live) {
            return { ok: true, mode: 'preview', simulated: true, routeKey, method, url, payload, idempotencyKey, fieldErrors: {} };
        }

        const headers = Object.assign({ 'Accept': 'application/json', 'Content-Type': 'application/json' }, (opts && opts.headers) || {});
        const csrf = getCsrfToken();
        if (csrf && cfg.csrf_header) headers[cfg.csrf_header] = csrf;
        if (isWrite && idempotencyKey) headers['X-Idempotency-Key'] = idempotencyKey;

        const controller = typeof AbortController === 'function' ? new AbortController() : null;
        const timer = controller ? setTimeout(() => controller.abort(), cfg.timeout_ms || 10000) : null;

        try {
            const fetchOpts = { method, headers, credentials: 'same-origin' };
            if (isWrite) fetchOpts.body = JSON.stringify(payload);
            if (controller) fetchOpts.signal = controller.signal;
            const res = await fetch(url, fetchOpts);
            const data = await res.json().catch(() => null);
            if (!res.ok) {
                const fieldErrors = (data && (data.errors || data.fields)) || {};
                const message = (data && (data.message || data.error)) || ('Request failed (' + res.status + ')');
                return { ok: false, mode: 'live', status: res.status, routeKey, idempotencyKey, error: message, fieldErrors, data };
            }
            return { ok: true, mode: 'live', status: res.status, routeKey, idempotencyKey, data, fieldErrors: {} };
        } catch (err) {
            return { ok: false, mode: 'live', status: 0, routeKey, idempotencyKey, error: 'Network error. Please try again.', fieldErrors: {} };
        } finally {
            if (timer) clearTimeout(timer);
        }
    }

    function escapeHtml(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    let toastTimer = null;
    function toast(msg) {
        const el = document.getElementById('nv-ops-toast');
        if (!el) return;
        el.textContent = String(msg || '');
        el.hidden = false;
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { el.hidden = true; }, 2800);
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

    function applyFieldErrors(formEl, fieldErrors) {
        if (!formEl) return '';
        formEl.querySelectorAll('[data-field-err]').forEach((el) => { el.textContent = ''; el.hidden = true; });
        formEl.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        formEl.querySelectorAll('[aria-invalid="true"]').forEach((el) => el.setAttribute('aria-invalid', 'false'));
        if (!fieldErrors || typeof fieldErrors !== 'object') return '';
        let firstMsg = '';
        Object.keys(fieldErrors).forEach((field) => {
            const raw = fieldErrors[field];
            const msg = String(Array.isArray(raw) ? raw[0] : (raw && typeof raw === 'object' ? Object.values(raw)[0] : raw) || '').trim();
            if (!msg) return;
            if (!firstMsg) firstMsg = msg;
            const input = formEl.querySelector('[name="' + CSS.escape(field) + '"]');
            if (input) { input.classList.add('is-invalid'); input.setAttribute('aria-invalid', 'true'); }
            const errNode = formEl.querySelector('[data-field-err="' + CSS.escape(field) + '"]');
            if (errNode) { errNode.textContent = msg; errNode.hidden = false; }
        });
        return firstMsg;
    }

    function renderLoading(containerEl, label = 'Loading...') {
        if (!containerEl) return;
        containerEl.innerHTML =
            '<div role="status" aria-live="polite" style="display:flex;align-items:center;justify-content:center;gap:10px;padding:32px 20px;color:var(--nv-muted);font-size:13.5px;font-weight:600">' +
                '<span aria-hidden="true" style="width:16px;height:16px;border-radius:50%;border:2px solid var(--nv-line-2);border-top-color:var(--nv-brand-blue,#2b5bff);display:inline-block;animation:nvOpsSpin .7s linear infinite"></span>' +
                '<span>' + escapeHtml(label) + '</span>' +
            '</div>';
    }

    function renderError(containerEl, message, onRetry) {
        if (!containerEl) return;
        containerEl.innerHTML =
            '<div role="alert" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:32px 20px;text-align:center">' +
                '<b style="font-size:14.5px;color:var(--nv-bad,#d92d20)">Unable to load data</b>' +
                '<p style="margin:0;max-width:44ch;font-size:13px;color:var(--nv-muted);line-height:1.45">' + escapeHtml(message || 'Something went wrong.') + '</p>' +
                (typeof onRetry === 'function' ? '<button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-ops-retry style="height:34px;padding:0 16px;font-size:12.5px">Retry</button>' : '') +
            '</div>';
        const btn = containerEl.querySelector('[data-nv-ops-retry]');
        if (btn && typeof onRetry === 'function') btn.addEventListener('click', onRetry);
    }

    function renderEmpty(containerEl, title, desc, actionLabel, onAction) {
        if (!containerEl) return;
        containerEl.innerHTML =
            '<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:36px 20px;text-align:center">' +
                '<b style="font-size:14.5px;color:var(--nv-ink)">' + escapeHtml(title || 'No records found') + '</b>' +
                (desc ? '<p style="margin:0;max-width:44ch;font-size:13px;color:var(--nv-muted);line-height:1.45">' + escapeHtml(desc) + '</p>' : '') +
                (actionLabel && typeof onAction === 'function' ? '<button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-ops-empty style="margin-top:6px;height:34px;padding:0 16px;font-size:12.5px">' + escapeHtml(actionLabel) + '</button>' : '') +
            '</div>';
        const btn = containerEl.querySelector('[data-nv-ops-empty]');
        if (btn && typeof onAction === 'function') btn.addEventListener('click', onAction);
    }

    // Reusable mandatory Audit Reason confirmation modal
    let activeConfirmCb = null;
    const rmModal = document.getElementById('nv-ops-reason-modal');
    const rmTitle = document.getElementById('nv-ops-rm-title');
    const rmDesc = document.getElementById('nv-ops-rm-desc');
    const rmForm = document.getElementById('nv-ops-rm-form');
    const rmInput = document.getElementById('nv-ops-rm-input');
    const rmErr = document.getElementById('nv-ops-rm-err');
    const rmCancel = document.getElementById('nv-ops-rm-cancel');
    const rmSubmit = document.getElementById('nv-ops-rm-submit');

    function closeReasonModal() {
        if (rmModal) rmModal.hidden = true;
        activeConfirmCb = null;
    }

    function openAuditReasonModal(opts = {}) {
        if (!rmModal) return;
        if (rmTitle) rmTitle.textContent = String(opts.title || 'Confirm operations action');
        if (rmDesc) rmDesc.textContent = String(opts.desc || 'Every manual action requires a reason and is logged to the audit trail.');
        if (rmSubmit) rmSubmit.textContent = String(opts.confirmLabel || 'Confirm action');
        if (rmInput) {
            rmInput.value = '';
            rmInput.placeholder = String(opts.placeholder || 'Enter a clear audit reason (minimum 8 characters).');
            rmInput.classList.remove('is-invalid');
        }
        if (rmErr) { rmErr.textContent = ''; rmErr.hidden = true; }
        activeConfirmCb = typeof opts.onConfirm === 'function' ? opts.onConfirm : null;
        rmModal.hidden = false;
        setTimeout(() => { if (rmInput) rmInput.focus(); }, 30);
    }

    if (rmCancel) rmCancel.addEventListener('click', closeReasonModal);
    if (rmModal) rmModal.addEventListener('click', (e) => { if (e.target === rmModal) closeReasonModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && rmModal && !rmModal.hidden) closeReasonModal(); });
    if (rmInput) rmInput.addEventListener('input', () => {
        rmInput.classList.remove('is-invalid');
        if (rmErr) { rmErr.textContent = ''; rmErr.hidden = true; }
    });
    if (rmForm) {
        rmForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const reason = rmInput ? rmInput.value.trim() : '';
            if (reason.length < 8) {
                if (rmErr) { rmErr.textContent = 'Please provide an audit reason of at least 8 characters.'; rmErr.hidden = false; }
                if (rmInput) { rmInput.classList.add('is-invalid'); rmInput.focus(); }
                return;
            }
            const cb = activeConfirmCb;
            if (!cb) { closeReasonModal(); return; }
            if (rmSubmit) rmSubmit.disabled = true;
            try {
                const ok = await cb(reason);
                if (ok !== false) closeReasonModal();
            } finally {
                if (rmSubmit) rmSubmit.disabled = false;
            }
        });
    }

    window.nvOpsApi = {
        config: { endpoint_base: cfg.endpoint_base, csrf_header: cfg.csrf_header, timeout_ms: cfg.timeout_ms },
        routes: cfg.routes,
        resolve: resolveRoute,
        dispatch,
    };

    window.nvOpsUi = { toast, copy, applyFieldErrors, renderLoading, renderError, renderEmpty, openAuditReasonModal };
})();
</script>
