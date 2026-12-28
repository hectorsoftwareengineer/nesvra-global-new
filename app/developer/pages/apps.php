<?php

declare(strict_types=1);
/**
 * Developer Applications Page (app/developer/pages/apps.php)
 * Single job: create, edit scopes, pause/resume, and filter applications.
 * Scoped under .nv-dapp-*. One primary action button.
 */

$dappE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dappProfile    = nv_dev_get_profile();
$dappApps       = nv_dev_get_apps();
$dappActiveEnv  = (string) ($nvDevActiveEnv ?? 'test');
$dappIsApproved = !empty($nvDevIsLiveApproved);
$dappDefaultRpm = (int) ($dappProfile['rate_limit_rpm'] ?? 600);

$dappContract  = is_array($nvDevContract ?? null) ? $nvDevContract : nv_developer_contract();
$dappAllScopes = is_array($dappContract['scopes'] ?? null) ? $dappContract['scopes'] : [
    'catalogue.read' => 'Browse products, pricing, and regional availability',
    'orders.write'   => 'Create and manage digital gift card and bill orders',
];

$dappJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dappBootJson = json_encode([
    'apps'       => $dappApps,
    'scopes'     => $dappAllScopes,
    'activeEnv'  => $dappActiveEnv,
    'isApproved' => $dappIsApproved,
    'defaultRpm' => $dappDefaultRpm,
], $dappJsonFlags) ?: '{}';
?>
<style>
.nv-dapp { display: flex; flex-direction: column; gap: 18px; }
.nv-dapp-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dapp-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dapp-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); max-width: 620px; }
.nv-dapp-primary { display: inline-flex; align-items: center; gap: 7px; height: 40px; padding: 0 18px; border-radius: 999px; border: 0; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dapp-primary:hover { background: #e67c00; }
.nv-dapp-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; overflow: hidden; }
.nv-dapp-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding: 14px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dapp-filters { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-dapp-fbtn { height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: transparent; color: var(--nv-muted, #626670); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-dapp-fbtn.is-active { background: var(--nv-ink, #111318); border-color: var(--nv-ink, #111318); color: #fff; }
.nv-dapp-search { height: 34px; padding: 0 12px; width: 240px; max-width: 100%; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 13px; }
.nv-dapp-wrap { overflow-x: auto; }
.nv-dapp-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dapp-tbl th { text-align: left; padding: 11px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); white-space: nowrap; }
.nv-dapp-tbl td { padding: 14px 16px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dapp-tbl tr:last-child td { border-bottom: 0; }
.nv-dapp-name b { display: block; font-size: 13.5px; }
.nv-dapp-name small { font-family: "Geist Mono", ui-monospace, monospace; font-size: 11.5px; color: var(--nv-muted, #626670); }
.nv-dapp-scopes { display: flex; flex-wrap: wrap; gap: 5px; }
.nv-dapp-scope { font-family: "Geist Mono", ui-monospace, monospace; font-size: 11px; padding: 2px 7px; border-radius: 6px; background: var(--nv-surface, #f1f3f6); color: var(--nv-ink, #111318); }
.nv-dapp-pill { display: inline-flex; align-items: center; height: 24px; padding: 0 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
.nv-dapp-pill--active { background: rgba(16,185,129,.14); color: #047857; }
.nv-dapp-pill--paused { background: rgba(245,158,11,.16); color: #b45309; }
html[data-theme="dark"] .nv-dapp-pill--active { color: #6ee7b7; }
html[data-theme="dark"] .nv-dapp-pill--paused { color: #fcd34d; }
.nv-dapp-actions { display: inline-flex; align-items: center; gap: 6px; }
.nv-dapp-btn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.nv-dapp-btn:hover { border-color: var(--nv-ink, #111318); }
.nv-dapp-empty { padding: 36px 20px; text-align: center; color: var(--nv-muted, #626670); font-size: 13.5px; }
.nv-dapp-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.52); }
.nv-dapp-modal[hidden] { display: none; }
.nv-dapp-dialog { width: 100%; max-width: 480px; border-radius: 18px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); padding: 22px; box-shadow: 0 24px 50px rgba(0,0,0,.22); }
.nv-dapp-dialog h2 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dapp-dialog p { margin: 0 0 16px; font-size: 13px; color: var(--nv-muted, #626670); }
.nv-dapp-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
.nv-dapp-field label { font-size: 12.5px; font-weight: 600; color: var(--nv-ink, #111318); }
.nv-dapp-input { height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line, #d7dae0); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 13.5px; }
.nv-dapp-scopelist { display: flex; flex-direction: column; gap: 7px; max-height: 200px; overflow-y: auto; padding: 10px; border-radius: 12px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); }
.nv-dapp-scopeopt { display: flex; align-items: flex-start; gap: 8px; font-size: 12.5px; color: var(--nv-ink, #111318); cursor: pointer; }
.nv-dapp-scopeopt small { display: block; color: var(--nv-muted, #626670); font-size: 11.5px; }
.nv-dapp-mfoot { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
.nv-dapp-err { margin-bottom: 10px; padding: 8px 10px; border-radius: 10px; background: rgba(239,68,68,.1); color: #b91c1c; font-size: 12.5px; }
.nv-dapp-err[hidden] { display: none; }
.nv-dapp-toast { position: fixed; right: 20px; bottom: 20px; z-index: 100; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dapp-toast[hidden] { display: none; }
</style>

<div class="nv-dapp">
    <header class="nv-dapp-head">
        <div>
            <h1 class="nv-dapp-title">Apps</h1>
            <p class="nv-dapp-sub">
                Register each backend service as an app to isolate API scopes and rate limits. Paused apps immediately stop accepting requests.
            </p>
        </div>
        <button type="button" class="nv-dapp-primary" id="nv-dapp-new-btn">
            + New application
        </button>
    </header>

    <section class="nv-dapp-card" aria-label="Registered applications">
        <div class="nv-dapp-toolbar">
            <div class="nv-dapp-filters" role="group" aria-label="Filter applications by status">
                <button type="button" class="nv-dapp-fbtn is-active" data-dapp-filter="all">All</button>
                <button type="button" class="nv-dapp-fbtn" data-dapp-filter="Active">Active</button>
                <button type="button" class="nv-dapp-fbtn" data-dapp-filter="Paused">Paused</button>
            </div>
            <input type="search" class="nv-dapp-search" id="nv-dapp-search" placeholder="Search name, ID, or scope..." aria-label="Search applications">
        </div>
        <div class="nv-dapp-wrap">
            <table class="nv-dapp-tbl">
                <thead>
                    <tr>
                        <th>Application</th>
                        <th>Environment</th>
                        <th>Scopes</th>
                        <th>RPM cap</th>
                        <th>24h traffic</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-dapp-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-dapp-modal" id="nv-dapp-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dapp-mtitle" hidden>
    <div class="nv-dapp-dialog">
        <h2 id="nv-dapp-mtitle">New application</h2>
        <p id="nv-dapp-msub">Select the minimum scopes this service requires.</p>
        <div class="nv-dapp-err" id="nv-dapp-err" hidden></div>
        <form id="nv-dapp-form">
            <input type="hidden" id="nv-dapp-id" value="">
            <div class="nv-dapp-field">
                <label for="nv-dapp-name">Application name</label>
                <input type="text" class="nv-dapp-input" id="nv-dapp-name" placeholder="e.g. Checkout API Service" required>
            </div>
            <div class="nv-dapp-field">
                <label for="nv-dapp-rpm">Rate limit cap (req/min)</label>
                <input type="number" class="nv-dapp-input" id="nv-dapp-rpm" min="30" max="<?= max(60, $dappDefaultRpm) ?>" value="200" required>
            </div>
            <div class="nv-dapp-field">
                <label>API scopes</label>
                <div class="nv-dapp-scopelist">
                    <?php foreach ($dappAllScopes as $scKey => $scDesc): ?>
                        <label class="nv-dapp-scopeopt">
                            <input type="checkbox" name="scopes" value="<?= $dappE($scKey) ?>" <?= $scKey === 'catalogue.read' ? 'checked' : '' ?>>
                            <span><strong><?= $dappE($scKey) ?></strong><small><?= $dappE($scDesc) ?></small></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="nv-dapp-mfoot">
                <button type="button" class="nv-dapp-btn" id="nv-dapp-cancel">Cancel</button>
                <button type="submit" class="nv-dapp-primary" id="nv-dapp-save" style="height:36px;padding:0 16px">Save application</button>
            </div>
        </form>
    </div>
</div>

<div class="nv-dapp-toast" id="nv-dapp-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $dappBootJson ?>;
    let apps = Array.isArray(BOOT.apps) ? BOOT.apps.slice() : [];
    let statusFilter = 'all';
    let query = '';
    const tbody = document.getElementById('nv-dapp-tbody');
    const modal = document.getElementById('nv-dapp-modal');
    const errBox = document.getElementById('nv-dapp-err');
    const toast = document.getElementById('nv-dapp-toast');
    let toastT = null;

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function notify(msg) {
        toast.textContent = msg;
        toast.hidden = false;
        if (toastT) clearTimeout(toastT);
        toastT = setTimeout(() => { toast.hidden = true; }, 2600);
    }

    function render() {
        const q = query.trim().toLowerCase();
        const rows = apps.filter((a) => {
            if (statusFilter !== 'all' && a.status !== statusFilter) return false;
            if (!q) return true;
            return `${a.id} ${a.name} ${(a.scopes || []).join(' ')}`.toLowerCase().includes(q);
        });
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="nv-dapp-empty">No applications match your filter.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((a) => {
            const isPaused = String(a.status).toLowerCase() === 'paused';
            const scopes = (a.scopes || []).map((s) => `<span class="nv-dapp-scope">${esc(s)}</span>`).join('');
            return `<tr>
                <td class="nv-dapp-name"><b>${esc(a.name)}</b><small>${esc(a.id)} · Created ${esc(a.created)}</small></td>
                <td>${esc(a.env || 'Sandbox')}</td>
                <td><div class="nv-dapp-scopes">${scopes}</div></td>
                <td>${Number(a.rpm || 0).toLocaleString()} / min</td>
                <td>${Number(a.req_24h || 0).toLocaleString()}</td>
                <td><span class="nv-dapp-pill ${isPaused ? 'nv-dapp-pill--paused' : 'nv-dapp-pill--active'}">${esc(a.status)}</span></td>
                <td style="text-align:right">
                    <div class="nv-dapp-actions">
                        <button type="button" class="nv-dapp-btn" data-dapp-edit="${esc(a.id)}">Edit</button>
                        <button type="button" class="nv-dapp-btn" data-dapp-toggle="${esc(a.id)}">${isPaused ? 'Resume' : 'Pause'}</button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    function openModal(app) {
        errBox.hidden = true;
        document.getElementById('nv-dapp-id').value = app ? app.id : '';
        document.getElementById('nv-dapp-mtitle').textContent = app ? `Edit ${app.name}` : 'New application';
        document.getElementById('nv-dapp-name').value = app ? app.name : '';
        document.getElementById('nv-dapp-rpm').value = app ? String(app.rpm || 200) : '200';
        const selected = new Set(app ? (app.scopes || []) : ['catalogue.read']);
        document.querySelectorAll('#nv-dapp-form input[name="scopes"]').forEach((cb) => {
            cb.checked = selected.has(cb.value);
        });
        modal.hidden = false;
    }

    document.getElementById('nv-dapp-new-btn').addEventListener('click', () => openModal(null));
    document.getElementById('nv-dapp-cancel').addEventListener('click', () => { modal.hidden = true; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });

    document.querySelectorAll('[data-dapp-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            statusFilter = btn.getAttribute('data-dapp-filter');
            document.querySelectorAll('[data-dapp-filter]').forEach((b) => b.classList.toggle('is-active', b === btn));
            render();
        });
    });
    document.getElementById('nv-dapp-search').addEventListener('input', (e) => {
        query = e.target.value;
        render();
    });

    tbody.addEventListener('click', async (e) => {
        const editBtn = e.target.closest('[data-dapp-edit]');
        if (editBtn) {
            const app = apps.find((a) => a.id === editBtn.getAttribute('data-dapp-edit'));
            if (app) openModal(app);
            return;
        }
        const togBtn = e.target.closest('[data-dapp-toggle]');
        if (togBtn) {
            const app = apps.find((a) => a.id === togBtn.getAttribute('data-dapp-toggle'));
            if (!app) return;
            const nextStatus = app.status === 'Paused' ? 'Active' : 'Paused';
            app.status = nextStatus;
            if (window.nvDevApi) await window.nvDevApi.dispatch('apps.toggle_status', { id: app.id, status: nextStatus });
            render();
            notify(`${app.name} is now ${nextStatus}.`);
        }
    });

    document.getElementById('nv-dapp-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('nv-dapp-id').value.trim();
        const name = document.getElementById('nv-dapp-name').value.trim();
        const rpm = Number(document.getElementById('nv-dapp-rpm').value || 0);
        const scopes = Array.from(document.querySelectorAll('#nv-dapp-form input[name="scopes"]:checked')).map((c) => c.value);
        if (!name || !scopes.length) {
            errBox.textContent = 'Enter an application name and select at least one scope.';
            errBox.hidden = false;
            return;
        }
        const saveBtn = document.getElementById('nv-dapp-save');
        saveBtn.disabled = true;
        try {
            if (id) {
                const app = apps.find((a) => a.id === id);
                if (app) {
                    app.name = name;
                    app.rpm = rpm;
                    app.scopes = scopes;
                    if (window.nvDevApi) await window.nvDevApi.dispatch('apps.update', { id, name, rpm, scopes });
                }
                notify(`Updated ${name}.`);
            } else {
                const newApp = {
                    id: `APP-${Math.floor(300 + Math.random() * 600)}`,
                    name,
                    env: BOOT.activeEnv === 'live' ? 'Live' : 'Sandbox',
                    env_key: BOOT.activeEnv,
                    scopes,
                    rpm,
                    req_24h: 0,
                    status: 'Active',
                    created: 'Today',
                };
                apps.unshift(newApp);
                if (window.nvDevApi) await window.nvDevApi.dispatch('apps.create', newApp);
                notify(`Created ${name}.`);
            }
            modal.hidden = true;
            render();
        } finally {
            saveBtn.disabled = false;
        }
    });

    render();
})();
</script>
