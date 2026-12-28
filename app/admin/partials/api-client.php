<?php

declare(strict_types=1);
/**
 * Administration API Client & Shared UI Helpers (app/admin/partials/api-client.php)
 * Auto-attaches X-Idempotency-Key on every write and exposes mandatory Audit Reason modal.
 */
$nvAdmApiCfg = [
    'endpoint_base' => (string) ($nvAdmApi['endpoint_base'] ?? ''),
    'csrf_header'   => (string) ($nvAdmApi['csrf_header'] ?? 'X-CSRF-Token'),
    'timeout_ms'    => (int) ($nvAdmApi['timeout_ms'] ?? 10000),
    'routes'        => is_array($nvAdmApi['routes'] ?? null) ? $nvAdmApi['routes'] : [],
];
?>
<style>
@keyframes nvAdmSpin { to { transform: rotate(360deg); } }
.nv-adm-toast {
    position: fixed; right: 20px; bottom: 20px; z-index: 145; max-width: 390px;
    padding: 11px 16px; border-radius: 12px; background: #151518; color: #fff;
    font-size: 13px; font-weight: 600; box-shadow: 0 18px 40px rgba(0, 0, 0, 0.34);
}
.nv-adm-toast[hidden] { display: none; }
.nv-adm-modal {
    position: fixed; inset: 0; z-index: 140; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(4px);
}
.nv-adm-modal[hidden] { display: none; }
.nv-adm-mbox {
    width: 100%; max-width: 480px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.35);
}
html[data-theme="dark"] .nv-adm-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-minner h3 { margin: 0; font-size: 17.5px; color: var(--nv-ink); }
.nv-adm-minner p { margin: 6px 0 0; font-size: 13px; color: var(--nv-muted); line-height: 1.45; }
.nv-adm-ta {
    width: 100%; min-height: 86px; margin-top: 8px; padding: 10px 12px; border-radius: 12px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px; resize: vertical;
}
html[data-theme="dark"] .nv-adm-ta { background: var(--nv-card-2); }
.nv-adm-ta.is-invalid { border-color: var(--nv-bad, #d92d20); }
.nv-adm-err { margin: 5px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-err[hidden] { display: none; }
</style>

<div id="nv-adm-toast" class="nv-adm-toast" role="status" aria-live="polite" hidden></div>

<div id="nv-adm-reason-modal" class="nv-adm-modal" role="dialog" aria-modal="true" aria-labelledby="nv-adm-rm-title" hidden>
    <div class="nv-adm-mbox">
        <div class="nv-adm-minner">
            <h3 id="nv-adm-rm-title">Confirm admin action</h3>
            <p id="nv-adm-rm-desc">Every administrative change requires an audit reason and is permanently recorded.</p>
            <form id="nv-adm-rm-form" novalidate style="margin-top:14px">
                <label for="nv-adm-rm-input" style="font-size:12.5px;font-weight:600;color:var(--nv-ink-2)">Audit reason (required, min 8 chars)</label>
                <textarea id="nv-adm-rm-input" class="nv-adm-ta" placeholder="Provide a clear compliance or operational reason."></textarea>
                <p id="nv-adm-rm-err" class="nv-adm-err" role="alert" hidden></p>
                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-adm-rm-cancel" style="height:36px;padding:0 15px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-adm-rm-submit" style="height:36px;padding:0 18px">Confirm &amp; log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const cfg = <?= json_encode($nvAdmApiCfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? String(meta.getAttribute('content') || '') : '';
    }
    function makeIdempotencyKey(routeKey) {
        const rand = (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function')
            ? crypto.randomUUID()
            : (Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10));
        return 'nvadm-' + String(routeKey || 'write').replace(/[^a-z0-9._-]+/gi, '-') + '-' + rand;
    }
    function resolveRoute(routeKey) {
        const route = cfg.routes && cfg.routes[routeKey];
        if (!route) return null;
        const base = String(cfg.endpoint_base || '').replace(/\/+$/, '');
        const path = String(route.path || '');
        return { method: String(route.method || 'POST').toUpperCase(), path, url: base ? (base + '/' + path.replace(/^\/+/, '')) : path, live: base.length > 0 && path.length > 0 };
    }

    async function dispatch(routeKey, payload = {}, opts = {}) {
        const route = resolveRoute(routeKey);
        const method = String((opts && opts.method) || (route && route.method) || 'POST').toUpperCase();
        const url = route ? route.url : '';
        const isWrite = (method !== 'GET' && method !== 'HEAD');
        const idempotencyKey = isWrite ? String((opts && opts.idempotencyKey) || makeIdempotencyKey(routeKey)) : '';

        window.dispatchEvent(new CustomEvent('nv:admin:api', { detail: { routeKey, method, url, payload, idempotencyKey, mode: (route && route.live) ? 'live' : 'preview' } }));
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
                return { ok: false, mode: 'live', status: res.status, routeKey, idempotencyKey, error: (data && (data.message || data.error)) || ('Request failed (' + res.status + ')'), fieldErrors: (data && (data.errors || data.fields)) || {}, data };
            }
            return { ok: true, mode: 'live', status: res.status, routeKey, idempotencyKey, data, fieldErrors: {} };
        } catch (err) {
            return { ok: false, mode: 'live', status: 0, routeKey, idempotencyKey, error: 'Network error. Please try again.', fieldErrors: {} };
        } finally {
            if (timer) clearTimeout(timer);
        }
    }

    let toastTimer = null;
    function toast(msg) {
        const el = document.getElementById('nv-adm-toast');
        if (!el) return;
        el.textContent = String(msg || '');
        el.hidden = false;
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { el.hidden = true; }, 2800);
    }
    async function copy(text, msg = 'Copied to clipboard.') {
        try { await navigator.clipboard.writeText(String(text || '')); }
        catch (e) {
            const ta = document.createElement('textarea');
            ta.value = String(text || ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
            document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
        }
        toast(msg);
    }
    function applyFieldErrors(formEl, fieldErrors) {
        if (!formEl) return '';
        formEl.querySelectorAll('[data-field-err]').forEach((el) => { el.textContent = ''; el.hidden = true; });
        formEl.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        if (!fieldErrors || typeof fieldErrors !== 'object') return '';
        let first = '';
        Object.keys(fieldErrors).forEach((k) => {
            const raw = fieldErrors[k];
            const msg = String(Array.isArray(raw) ? raw[0] : raw || '').trim();
            if (!msg) return;
            if (!first) first = msg;
            const inp = formEl.querySelector('[name="' + CSS.escape(k) + '"]');
            if (inp) inp.classList.add('is-invalid');
            const err = formEl.querySelector('[data-field-err="' + CSS.escape(k) + '"]');
            if (err) { err.textContent = msg; err.hidden = false; }
        });
        return first;
    }

    let activeCb = null;
    const modal = document.getElementById('nv-adm-reason-modal');
    const rmTitle = document.getElementById('nv-adm-rm-title');
    const rmDesc = document.getElementById('nv-adm-rm-desc');
    const rmForm = document.getElementById('nv-adm-rm-form');
    const rmInput = document.getElementById('nv-adm-rm-input');
    const rmErr = document.getElementById('nv-adm-rm-err');
    const rmCancel = document.getElementById('nv-adm-rm-cancel');
    const rmSubmit = document.getElementById('nv-adm-rm-submit');

    function closeModal() { if (modal) modal.hidden = true; activeCb = null; }
    function openAuditReasonModal(opts = {}) {
        if (!modal) return;
        if (rmTitle) rmTitle.textContent = String(opts.title || 'Confirm admin action');
        if (rmDesc) rmDesc.textContent = String(opts.desc || 'Every administrative change requires an audit reason.');
        if (rmSubmit) rmSubmit.textContent = String(opts.confirmLabel || 'Confirm & log');
        if (rmInput) { rmInput.value = ''; rmInput.classList.remove('is-invalid'); }
        if (rmErr) { rmErr.textContent = ''; rmErr.hidden = true; }
        activeCb = typeof opts.onConfirm === 'function' ? opts.onConfirm : null;
        modal.hidden = false;
        setTimeout(() => { if (rmInput) rmInput.focus(); }, 30);
    }
    if (rmCancel) rmCancel.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    if (rmForm) {
        rmForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const reason = rmInput ? rmInput.value.trim() : '';
            if (reason.length < 8) {
                if (rmErr) { rmErr.textContent = 'Enter an audit reason of at least 8 characters.'; rmErr.hidden = false; }
                if (rmInput) { rmInput.classList.add('is-invalid'); rmInput.focus(); }
                return;
            }
            if (!activeCb) { closeModal(); return; }
            if (rmSubmit) rmSubmit.disabled = true;
            try {
                const ok = await activeCb(reason);
                if (ok !== false) closeModal();
            } finally {
                if (rmSubmit) rmSubmit.disabled = false;
            }
        });
    }

    window.nvAdminApi = { config: { endpoint_base: cfg.endpoint_base, csrf_header: cfg.csrf_header, timeout_ms: cfg.timeout_ms }, routes: cfg.routes, resolve: resolveRoute, dispatch };
    window.nvAdminUi = { toast, copy, applyFieldErrors, openAuditReasonModal };
})();
</script>
