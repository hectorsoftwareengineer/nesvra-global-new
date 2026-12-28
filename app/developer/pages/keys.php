<?php

declare(strict_types=1);
/**
 * Developer API Keys & IP Allowlist (app/developer/pages/keys.php)
 * Single job: manage API keys (create, rotate with 24h overlap, revoke, copy-once secret) and IP allowlist.
 * Live (nv_live_) key creation is strictly locked until Production access is Approved.
 * Scoped under .nv-dkeys-*. One primary action button.
 */

$dkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dkApps         = nv_dev_get_apps();
$dkKeys         = nv_dev_get_keys();
$dkCanManage    = nv_dev_can('manage_keys');
$dkAllowlist    = is_array($nvDevIpAllowlist ?? null) ? array_values($nvDevIpAllowlist) : [];
$dkIsApproved   = !empty($nvDevIsLiveApproved);
$dkActiveEnv    = (string) ($nvDevActiveEnv ?? 'test');
$dkProdStatus   = (string) ($nvDevProfile['prod_status'] ?? 'Not requested');
$dkAllowedTabs  = ['keys', 'allowlist'];
$dkQueryTab     = strtolower(trim((string) ($_GET['tab'] ?? '')));
$dkActiveTab    = in_array($dkQueryTab, $dkAllowedTabs, true) ? $dkQueryTab : 'keys';

$dkJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dkBootJson = json_encode([
    'apps'       => $dkApps,
    'keys'       => $dkKeys,
    'allowlist'  => $dkAllowlist,
    'isApproved' => $dkIsApproved,
    'activeEnv'  => $dkActiveEnv,
    'prodStatus' => $dkProdStatus,
], $dkJsonFlags) ?: '{}';
?>
<style>
.nv-dkeys { display: flex; flex-direction: column; gap: 18px; }
.nv-dkeys-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dkeys-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dkeys-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); max-width: 640px; }
.nv-dkeys-primary { display: inline-flex; align-items: center; gap: 7px; height: 40px; padding: 0 18px; border-radius: 999px; border: 0; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dkeys-primary:hover { background: #e67c00; }
.nv-dkeys-tabs { display: flex; gap: 6px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dkeys-tab { position: relative; padding: 10px 14px; border: 0; background: transparent; color: var(--nv-muted, #626670); font-size: 13.5px; font-weight: 600; cursor: pointer; }
.nv-dkeys-tab.is-active { color: var(--nv-ink, #111318); }
.nv-dkeys-tab.is-active::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px; background: #FF8A00; }
.nv-dkeys-banner { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 16px; border-radius: 14px; border: 1px solid rgba(245,158,11,.32); background: rgba(245,158,11,.08); font-size: 13px; color: var(--nv-ink, #111318); }
.nv-dkeys-banner a { color: #b45309; font-weight: 700; text-decoration: none; }
html[data-theme="dark"] .nv-dkeys-banner a { color: #fcd34d; }
.nv-dkeys-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; overflow: hidden; }
.nv-dkeys-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 14px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dkeys-filters { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-dkeys-fbtn { height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: transparent; color: var(--nv-muted, #626670); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-dkeys-fbtn.is-active { background: var(--nv-ink, #111318); border-color: var(--nv-ink, #111318); color: #fff; }
.nv-dkeys-wrap { overflow-x: auto; }
.nv-dkeys-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dkeys-tbl th { text-align: left; padding: 11px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); white-space: nowrap; }
.nv-dkeys-tbl td { padding: 14px 16px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dkeys-tbl tr:last-child td { border-bottom: 0; }
.nv-dkeys-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
.nv-dkeys-pill { display: inline-flex; align-items: center; height: 24px; padding: 0 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
.nv-dkeys-pill--active { background: rgba(16,185,129,.14); color: #047857; }
.nv-dkeys-pill--revoked { background: rgba(239,68,68,.12); color: #b91c1c; }
html[data-theme="dark"] .nv-dkeys-pill--active { color: #6ee7b7; }
html[data-theme="dark"] .nv-dkeys-pill--revoked { color: #fca5a5; }
.nv-dkeys-actions { display: inline-flex; gap: 6px; }
.nv-dkeys-btn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.nv-dkeys-btn:hover { border-color: var(--nv-ink, #111318); }
.nv-dkeys-btn--danger { color: #b91c1c; border-color: rgba(239,68,68,.3); }
.nv-dkeys-ipform { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr) auto; gap: 10px; padding: 16px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
@media (max-width: 720px) { .nv-dkeys-ipform { grid-template-columns: 1fr; } }
.nv-dkeys-input, .nv-dkeys-select { height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line, #d7dae0); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 13px; width: 100%; }
.nv-dkeys-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.52); }
.nv-dkeys-modal[hidden] { display: none; }
.nv-dkeys-dialog { width: 100%; max-width: 460px; border-radius: 18px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); padding: 22px; box-shadow: 0 24px 50px rgba(0,0,0,.22); }
.nv-dkeys-dialog h2 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dkeys-dialog p { margin: 0 0 14px; font-size: 13px; color: var(--nv-muted, #626670); line-height: 1.45; }
.nv-dkeys-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
.nv-dkeys-field label { font-size: 12.5px; font-weight: 600; color: var(--nv-ink, #111318); }
.nv-dkeys-secretbox { padding: 12px; border-radius: 10px; background: #101218; color: #f8fafc; font-family: "Geist Mono", ui-monospace, monospace; font-size: 12.5px; word-break: break-all; margin-bottom: 14px; }
.nv-dkeys-locknote { padding: 9px 11px; border-radius: 10px; background: rgba(245,158,11,.1); border: 1px solid rgba(245,158,11,.3); font-size: 12px; color: var(--nv-ink, #111318); margin-bottom: 12px; }
.nv-dkeys-mfoot { display: flex; justify-content: flex-end; gap: 8px; margin-top: 14px; }
.nv-dkeys-toast { position: fixed; right: 20px; bottom: 20px; z-index: 100; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dkeys-toast[hidden] { display: none; }
</style>

<div class="nv-dkeys">
    <header class="nv-dkeys-head">
        <div>
            <h1 class="nv-dkeys-title">API keys</h1>
            <p class="nv-dkeys-sub">
                Create, rotate, and revoke secret keys. Full secrets are displayed once. Revoked keys immediately stop working.
            </p>
        </div>
        <button type="button" class="nv-dkeys-primary" id="nv-dkeys-open-create">+ Create API key</button>
    </header>

    <?php if (!$dkCanManage): ?>
        <section class="nv-dkeys-card">
            <div class="nv-dev-state" role="alert">
                <div class="nv-dev-state__ico nv-dev-state__ico--warn" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Restricted access</h3>
                <p>Your current team role (<?= $dkE(nv_dev_current_role()) ?>) cannot create, rotate, or revoke API keys. Required role: Owner or Developer.</p>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$dkIsApproved): ?>
        <div class="nv-dkeys-banner" role="note">
            <span><strong>Live keys are locked:</strong> Production access is currently <em><?= $dkE($dkProdStatus) ?></em>. Only <code>nv_test_</code> sandbox keys can be created until approved.</span>
            <a href="index.php?page=production">Request production access &rarr;</a>
        </div>
    <?php endif; ?>

    <div class="nv-dkeys-tabs" role="tablist" aria-label="API key sections">
        <button type="button" class="nv-dkeys-tab<?= $dkActiveTab === 'keys' ? ' is-active' : '' ?>" data-dkeys-tab="keys" role="tab" aria-selected="<?= $dkActiveTab === 'keys' ? 'true' : 'false' ?>">API keys</button>
        <button type="button" class="nv-dkeys-tab<?= $dkActiveTab === 'allowlist' ? ' is-active' : '' ?>" data-dkeys-tab="allowlist" role="tab" aria-selected="<?= $dkActiveTab === 'allowlist' ? 'true' : 'false' ?>">IP allowlist</button>
    </div>

    <section class="nv-dkeys-card" id="nv-dkeys-panel-keys" <?= $dkActiveTab !== 'keys' ? 'hidden' : '' ?>>
        <div class="nv-dkeys-toolbar">
            <div class="nv-dkeys-filters" role="group" aria-label="Filter API keys">
                <button type="button" class="nv-dkeys-fbtn is-active" data-dkeys-filter="all">All</button>
                <button type="button" class="nv-dkeys-fbtn" data-dkeys-filter="Active">Active</button>
                <button type="button" class="nv-dkeys-fbtn" data-dkeys-filter="Revoked">Revoked</button>
            </div>
            <span style="font-size:12px;color:var(--nv-muted,#626670)">Rotation keeps old keys valid for 24 hours.</span>
        </div>
        <div class="nv-dkeys-wrap">
            <table class="nv-dkeys-tbl">
                <thead>
                    <tr>
                        <th>Label &amp; App</th>
                        <th>Key prefix</th>
                        <th>Environment</th>
                        <th>Last used</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-dkeys-tbody"></tbody>
            </table>
        </div>
    </section>

    <section class="nv-dkeys-card" id="nv-dkeys-panel-allowlist" <?= $dkActiveTab !== 'allowlist' ? 'hidden' : '' ?>>
        <form class="nv-dkeys-ipform" id="nv-dkeys-ip-form">
            <input type="text" class="nv-dkeys-input nv-dkeys-mono" id="nv-dkeys-ip-cidr" placeholder="IPv4 or CIDR (e.g. 102.89.32.14/32)" required>
            <input type="text" class="nv-dkeys-input" id="nv-dkeys-ip-label" placeholder="Server label (e.g. Production NAT)" required>
            <button type="submit" class="nv-dkeys-btn" style="height:38px;padding:0 16px">Add IP</button>
        </form>
        <div class="nv-dkeys-wrap">
            <table class="nv-dkeys-tbl">
                <thead>
                    <tr>
                        <th>CIDR block</th>
                        <th>Label</th>
                        <th>Added</th>
                        <th style="text-align:right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-dkeys-ip-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create Key Modal (enforces Live key lock when unapproved) -->
<div class="nv-dkeys-modal" id="nv-dkeys-create-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dkeys-dialog">
        <h2>Create API key</h2>
        <p>Select an application and environment. Full secret keys are displayed once on creation.</p>
        <form id="nv-dkeys-create-form">
            <div class="nv-dkeys-field">
                <label for="nv-dkeys-label">Key label</label>
                <input type="text" class="nv-dkeys-input" id="nv-dkeys-label" placeholder="e.g. Production Checkout Worker" required>
            </div>
            <div class="nv-dkeys-field">
                <label for="nv-dkeys-app">Application</label>
                <select class="nv-dkeys-select" id="nv-dkeys-app">
                    <?php foreach ($dkApps as $a): ?>
                        <option value="<?= $dkE($a['name']) ?>"><?= $dkE($a['name']) ?> (<?= $dkE($a['status']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="nv-dkeys-field">
                <label for="nv-dkeys-env">Environment</label>
                <select class="nv-dkeys-select" id="nv-dkeys-env">
                    <option value="Sandbox" <?= $dkActiveEnv !== 'live' ? 'selected' : '' ?>>Sandbox (nv_test_)</option>
                    <option value="Live" <?= !$dkIsApproved ? 'disabled' : ($dkActiveEnv === 'live' ? 'selected' : '') ?>>
                        Live (nv_live_)<?= !$dkIsApproved ? ' - Locked until approved' : '' ?>
                    </option>
                </select>
            </div>
            <?php if (!$dkCanManage): ?>
        <section class="nv-dkeys-card">
            <div class="nv-dev-state" role="alert">
                <div class="nv-dev-state__ico nv-dev-state__ico--warn" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Restricted access</h3>
                <p>Your current team role (<?= $dkE(nv_dev_current_role()) ?>) cannot create, rotate, or revoke API keys. Required role: Owner or Developer.</p>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$dkIsApproved): ?>
                <div class="nv-dkeys-locknote">
                    Live (<code>nv_live_</code>) key creation is disabled until Compliance approves your <a href="index.php?page=production" style="font-weight:700;color:#b45309">Production access</a> request.
                </div>
            <?php endif; ?>
            <div class="nv-dkeys-mfoot">
                <button type="button" class="nv-dkeys-btn" id="nv-dkeys-create-cancel">Cancel</button>
                <button type="submit" class="nv-dkeys-primary" style="height:36px;padding:0 16px">Generate key</button>
            </div>
        </form>
    </div>
</div>

<!-- Show-Once Secret Reveal Modal -->
<div class="nv-dkeys-modal" id="nv-dkeys-secret-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dkeys-dialog">
        <h2>Copy your secret key</h2>
        <p>This full key is shown <strong>only once</strong>. Store it securely in your server environment variables.</p>
        <div class="nv-dkeys-secretbox" id="nv-dkeys-secret-val"></div>
        <div class="nv-dkeys-mfoot">
            <button type="button" class="nv-dkeys-btn" id="nv-dkeys-secret-copy">Copy secret</button>
            <button type="button" class="nv-dkeys-primary" id="nv-dkeys-secret-done" style="height:36px;padding:0 16px">Done</button>
        </div>
    </div>
</div>

<div class="nv-dkeys-toast" id="nv-dkeys-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $dkBootJson ?>;
    let keys = Array.isArray(BOOT.keys) ? BOOT.keys.slice() : [];
    let allowlist = Array.isArray(BOOT.allowlist) ? BOOT.allowlist.slice() : [];
    let keyFilter = 'all';
    const toast = document.getElementById('nv-dkeys-toast');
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
    function randHex(len) {
        const chars = 'abcdef0123456789';
        let out = '';
        for (let i = 0; i < len; i++) out += chars[Math.floor(Math.random() * chars.length)];
        return out;
    }

    function renderKeys() {
        const tbody = document.getElementById('nv-dkeys-tbody');
        const rows = keys.filter((k) => keyFilter === 'all' || k.status === keyFilter);
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="padding:28px;text-align:center;color:var(--nv-muted,#626670)">No API keys match this filter.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((k) => {
            const isRevoked = String(k.status).toLowerCase() === 'revoked';
            return `<tr>
                <td><b>${esc(k.label)}</b><br><small style="color:var(--nv-muted,#626670)">${esc(k.app)}</small></td>
                <td class="nv-dkeys-mono">${esc(k.prefix)}</td>
                <td>${esc(k.env)}</td>
                <td>${esc(k.last_used)}</td>
                <td><span class="nv-dkeys-pill ${isRevoked ? 'nv-dkeys-pill--revoked' : 'nv-dkeys-pill--active'}">${esc(k.status)}</span></td>
                <td style="text-align:right">
                    <div class="nv-dkeys-actions">
                        ${isRevoked ? '<span style="font-size:12px;color:var(--nv-muted,#626670)">Disabled</span>' : `
                        <button type="button" class="nv-dkeys-btn" data-dk-rotate="${esc(k.id)}">Rotate</button>
                        <button type="button" class="nv-dkeys-btn nv-dkeys-btn--danger" data-dk-revoke="${esc(k.id)}">Revoke</button>`}
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    function renderIps() {
        const tbody = document.getElementById('nv-dkeys-ip-tbody');
        if (!allowlist.length) {
            tbody.innerHTML = '<tr><td colspan="4" style="padding:28px;text-align:center;color:var(--nv-muted,#626670)">No IP allowlist rules added yet.</td></tr>';
            return;
        }
        tbody.innerHTML = allowlist.map((ip) => `<tr>
            <td class="nv-dkeys-mono">${esc(ip.cidr)}</td>
            <td>${esc(ip.label)}</td>
            <td>${esc(ip.added)}</td>
            <td style="text-align:right"><button type="button" class="nv-dkeys-btn nv-dkeys-btn--danger" data-dk-rm-ip="${esc(ip.id)}">Remove</button></td>
        </tr>`).join('');
    }

    document.querySelectorAll('[data-dkeys-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const tab = btn.getAttribute('data-dkeys-tab');
            document.querySelectorAll('[data-dkeys-tab]').forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            document.getElementById('nv-dkeys-panel-keys').hidden = (tab !== 'keys');
            document.getElementById('nv-dkeys-panel-allowlist').hidden = (tab !== 'allowlist');
        });
    });

    document.querySelectorAll('[data-dkeys-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            keyFilter = btn.getAttribute('data-dkeys-filter');
            document.querySelectorAll('[data-dkeys-filter]').forEach((b) => b.classList.toggle('is-active', b === btn));
            renderKeys();
        });
    });

    const createModal = document.getElementById('nv-dkeys-create-modal');
    const secretModal = document.getElementById('nv-dkeys-secret-modal');
    function showSecret(fullKey) {
        document.getElementById('nv-dkeys-secret-val').textContent = fullKey;
        secretModal.hidden = false;
        if (window.nvDevEnvBar && typeof window.nvDevEnvBar.markProgress === 'function') {
            window.nvDevEnvBar.markProgress('step-key');
        }
    }

    document.getElementById('nv-dkeys-open-create').addEventListener('click', () => { createModal.hidden = false; });
    document.getElementById('nv-dkeys-create-cancel').addEventListener('click', () => { createModal.hidden = true; });
    document.getElementById('nv-dkeys-secret-done').addEventListener('click', () => { secretModal.hidden = true; });
    document.getElementById('nv-dkeys-secret-copy').addEventListener('click', async () => {
        const val = document.getElementById('nv-dkeys-secret-val').textContent;
        try { await navigator.clipboard.writeText(val); } catch (e) {}
        notify('Secret key copied.');
    });

    document.getElementById('nv-dkeys-create-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const label = document.getElementById('nv-dkeys-label').value.trim();
        const app = document.getElementById('nv-dkeys-app').value;
        const env = document.getElementById('nv-dkeys-env').value;
        if (env === 'Live' && !BOOT.isApproved) {
            notify('Live keys are locked until Production access is approved.');
            return;
        }
        let stepCode = '';
        if (env === 'Live' && window.nvDevUi && typeof window.nvDevUi.confirmStepUp === 'function') {
            stepCode = await window.nvDevUi.confirmStepUp({ title: 'Create Live API key?', message: 'Live keys can spend real funds from your settlement wallet. Enter your PIN or 2FA code.', actionLabel: 'Generate live key' });
            if (!stepCode) return;
        }
        const prefixTag = env === 'Live' ? 'nv_live_' : 'nv_test_';
        const fullKey = `${prefixTag}${randHex(4)}${randHex(12)}${randHex(4)}`;
        const masked = `${prefixTag}${fullKey.slice(prefixTag.length, prefixTag.length + 4)}...${fullKey.slice(-4)}`;
        const entry = {
            id: `KEY-${Math.floor(910 + Math.random() * 89)}`,
            app, label, env, env_key: env === 'Live' ? 'live' : 'test',
            prefix: masked, scopes: 'app scopes', created: 'Today', last_used: 'Never', status: 'Active',
        };
        keys.unshift(entry);
        if (window.nvDevApi) await window.nvDevApi.dispatch('keys.create', { label, app, env }, stepCode ? { stepUpCode: stepCode } : {});
        createModal.hidden = true;
        document.getElementById('nv-dkeys-create-form').reset();
        renderKeys();
        showSecret(fullKey);
    });

    document.getElementById('nv-dkeys-tbody').addEventListener('click', async (e) => {
        const rot = e.target.closest('[data-dk-rotate]');
        if (rot) {
            const k = keys.find((x) => x.id === rot.getAttribute('data-dk-rotate'));
            if (!k) return;
            const stepCode = (window.nvDevUi && typeof window.nvDevUi.confirmStepUp === 'function')
                ? await window.nvDevUi.confirmStepUp({ title: 'Rotate API key?', message: `Confirm rotating ${k.prefix}. The old key stays valid for 24 hours.`, actionLabel: 'Rotate key' })
                : '0000';
            if (!stepCode) return;
            const prefixTag = k.env === 'Live' ? 'nv_live_' : 'nv_test_';
            const fullKey = `${prefixTag}${randHex(20)}`;
            k.prefix = `${prefixTag}${fullKey.slice(prefixTag.length, prefixTag.length + 4)}...${fullKey.slice(-4)}`;
            k.last_used = 'Rotated just now';
            if (window.nvDevApi) await window.nvDevApi.dispatch('keys.rotate', { id: k.id }, { stepUpCode: stepCode });
            renderKeys();
            showSecret(fullKey);
            return;
        }
        const rev = e.target.closest('[data-dk-revoke]');
        if (rev) {
            const k = keys.find((x) => x.id === rev.getAttribute('data-dk-revoke'));
            if (!k) return;
            const stepCode = (window.nvDevUi && typeof window.nvDevUi.confirmStepUp === 'function')
                ? await window.nvDevUi.confirmStepUp({ title: 'Revoke API key permanently?', message: `Requests using ${k.prefix} will immediately fail with 401 invalid_api_key.`, actionLabel: 'Revoke key' })
                : '0000';
            if (!stepCode) return;
            k.status = 'Revoked';
            if (window.nvDevApi) await window.nvDevApi.dispatch('keys.revoke', { id: k.id }, { stepUpCode: stepCode });
            renderKeys();
            notify(`Key ${k.prefix} revoked immediately.`);
        }
    });

    document.getElementById('nv-dkeys-ip-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const cidr = document.getElementById('nv-dkeys-ip-cidr').value.trim();
        const label = document.getElementById('nv-dkeys-ip-label').value.trim();
        if (!cidr || !label) return;
        const item = { id: `IP-${Math.floor(20 + Math.random() * 80)}`, cidr, label, added: 'Today', status: 'Active' };
        allowlist.unshift(item);
        if (window.nvDevApi) await window.nvDevApi.dispatch('ip_allowlist.add', item);
        e.target.reset();
        renderIps();
        notify('IP allowlist entry added.');
    });

    document.getElementById('nv-dkeys-ip-tbody').addEventListener('click', async (e) => {
        const rm = e.target.closest('[data-dk-rm-ip]');
        if (!rm) return;
        const id = rm.getAttribute('data-dk-rm-ip');
        allowlist = allowlist.filter((i) => i.id !== id);
        if (window.nvDevApi) await window.nvDevApi.dispatch('ip_allowlist.remove', { id });
        renderIps();
        notify('IP rule removed.');
    });

    renderKeys();
    renderIps();
})();
</script>
