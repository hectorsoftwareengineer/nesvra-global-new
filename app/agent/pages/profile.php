<?php

declare(strict_types=1);
/**
 * Agent Profile, Selling Settings, Terms & API Credentials (app/agent/pages/profile.php)
 * Consolidates 4 agent account views into tabs with Upload Document & Rotate Key modals.
 * Hydrated from agent-data.php ($nvAgentProfile, $nvAgentKybDocs) and wired to window.nvAgentApi.
 */
$defaultTab = 'profile';
if ($requestedSlug === 'settings') $defaultTab = 'settings';
elseif ($requestedSlug === 'terms') $defaultTab = 'terms';
elseif ($requestedSlug === 'api') $defaultTab = 'api';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['profile', 'settings', 'terms', 'api'], true) ? $rawTab : $defaultTab;

$a = $nvAgentProfile;
$kybDocs = is_array($nvAgentKybDocs ?? null) ? $nvAgentKybDocs : [];

$apiLiveKey = (string) ($a['api_live_key'] ?? '');
$apiTestKey = (string) ($a['api_test_key'] ?? '');
$apiWebhookUrl = (string) ($a['api_webhook_url'] ?? '');

$maskApiKey = static function (string $key): string {
    if (strlen($key) <= 8) {
        return '••••••••';
    }
    $idx = strrpos($key, '_');
    $prefix = ($idx !== false && $idx > 0) ? substr($key, 0, $idx + 1) : substr($key, 0, 6);
    return $prefix . '••••••••••••' . substr($key, -4);
};

$profileBootJson = json_encode([
    'api_live_key'    => $apiLiveKey,
    'api_test_key'    => $apiTestKey,
    'api_webhook_url' => $apiWebhookUrl,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?: '{}';
?>

<style>
.nv-apro-trow { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--nv-line); }
.nv-apro-trow:last-child { border-bottom: 0; }
.nv-apro-trow strong { display: block; font-size: 14px; color: var(--nv-ink); }
.nv-apro-trow small { display: block; font-size: 12.5px; color: var(--nv-muted); }
.nv-apro-env { display: inline-flex; padding: 3px; border-radius: 999px; background: var(--nv-card-2); border: 1px solid var(--nv-line); gap: 2px; }
.nv-apro-env button { height: 30px; padding: 0 14px; border: 0; border-radius: 999px; background: transparent; color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer; }
.nv-apro-env button.is-active { background: var(--nv-card); color: var(--nv-ink); box-shadow: 0 1px 3px rgba(15,23,42,0.12); }
</style>

<div class="nv-ov" id="nv-apro-page">
    <nav class="nv-tabs" role="tablist" aria-label="Agent account sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'profile' ? ' is-active' : '' ?>" data-apro-tab="profile" role="tab" aria-selected="<?= $activeTab === 'profile' ? 'true' : 'false' ?>">Profile &amp; KYB</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'settings' ? ' is-active' : '' ?>" data-apro-tab="settings" role="tab" aria-selected="<?= $activeTab === 'settings' ? 'true' : 'false' ?>">Selling &amp; receipt settings</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'terms' ? ' is-active' : '' ?>" data-apro-tab="terms" role="tab" aria-selected="<?= $activeTab === 'terms' ? 'true' : 'false' ?>">Agent terms</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'api' ? ' is-active' : '' ?>" data-apro-tab="api" role="tab" aria-selected="<?= $activeTab === 'api' ? 'true' : 'false' ?>">API credentials</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Profile & KYB -->
    <div data-apro-panel="profile"<?= $activeTab === 'profile' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Agent &amp; outlet details</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px"><?= htmlspecialchars($a['agent_code'] . ' · ' . $a['tier'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <span class="nv-pill is-good">KYB Verified (<?= count($kybDocs) ?>/<?= count($kybDocs) ?>)</span>
                </div>
                <form id="nv-apro-pform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div><label class="nv-field__label" for="nv-apro-name">Agent full name</label><input type="text" id="nv-apro-name" name="name" class="nv-input" value="<?= htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                        <div><label class="nv-field__label" for="nv-apro-business">Outlet / Business name</label><input type="text" id="nv-apro-business" name="business" class="nv-input" value="<?= htmlspecialchars($a['business'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                        <div><label class="nv-field__label" for="nv-apro-email">Business email</label><input type="email" id="nv-apro-email" name="email" class="nv-input" value="<?= htmlspecialchars($a['email'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                        <div><label class="nv-field__label" for="nv-apro-phone">Phone number</label><input type="tel" id="nv-apro-phone" name="phone" class="nv-input" value="<?= htmlspecialchars($a['phone'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                    </div>
                    <div><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save profile details</button></div>
                </form>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div><h2 class="nv-card__title" style="margin:0">Verification documents</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">All required documents for Gold tier limits are verified.</p></div>
                    <button type="button" class="nv-btn-ghost" id="nv-apro-docopen" style="height:36px;padding:0 14px">+ Upload document</button>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead><tr><th>Document</th><th>Reference</th><th>Updated</th><th>Status</th></tr></thead>
                        <tbody id="nv-apro-dbody">
                            <?php foreach ($kybDocs as $kd): ?>
                                <tr>
                                    <td data-label="Document"><strong><?= htmlspecialchars((string) ($kd['doc'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td data-label="Reference"><code><?= htmlspecialchars((string) ($kd['ref'] ?? ''), ENT_QUOTES, 'UTF-8') ?></code></td>
                                    <td data-label="Updated"><span class="nv-muted"><?= htmlspecialchars((string) ($kd['updated'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars((string) ($kd['status'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Selling & Receipt Settings -->
    <div data-apro-panel="settings"<?= $activeTab === 'settings' ? '' : ' hidden' ?>>
        <section class="nv-card">
            <h2 class="nv-card__title" style="margin:0 0 4px">Selling &amp; receipt preferences</h2>
            <p class="nv-muted" style="margin:0 0 12px;font-size:13px">Configure receipt delivery, float alerts, and counter safety checks.</p>
            <form id="nv-apro-sform">
                <div class="nv-apro-trow"><div><strong>Print receipt after every sale</strong><small>Automatically open the printable receipt dialog after counter checkout.</small></div><input type="checkbox" id="nv-apro-print" name="print_receipt" checked aria-label="Print receipt after every sale"></div>
                <div class="nv-apro-trow"><div><strong>Text receipt to customer</strong><small>Send an SMS confirmation with reference code after airtime or bill sales.</small></div><input type="checkbox" id="nv-apro-sms" name="sms_receipt" aria-label="Text receipt to customer"></div>
                <div class="nv-apro-trow"><div><strong>Ask staff to confirm phone number twice</strong><small>Prevents wrong-number recharges at busy counter branches.</small></div><input type="checkbox" id="nv-apro-confirm2" name="confirm_phone_twice" checked aria-label="Confirm phone number twice"></div>
                <div class="nv-fgrid-2" style="margin:16px 0">
                    <div><label class="nv-field__label" for="nv-apro-limit">Daily selling limit (USD base)</label><input type="number" id="nv-apro-limit" name="daily_limit_usd" class="nv-input" value="<?= (int) $a['daily_limit_usd'] ?>" min="100"></div>
                    <div><label class="nv-field__label" for="nv-apro-threshold">Low-float alert threshold (USD base)</label><input type="number" id="nv-apro-threshold" name="low_float_threshold" class="nv-input" value="<?= (int) $a['low_float_threshold'] ?>" min="50"></div>
                </div>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save settings</button>
            </form>
        </section>
    </div>

    <!-- Tab 3: Agent Terms -->
    <div data-apro-panel="terms"<?= $activeTab === 'terms' ? '' : ' hidden' ?>>
        <section class="nv-card" style="display:flex;flex-direction:column;gap:14px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                <div><h2 class="nv-card__title" style="margin:0">NESVRA Agent Programme Terms</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Version 2.4 · Effective January 1, 2026</p></div>
                <button type="button" class="nv-btn-ghost" onclick="window.print()" style="height:36px;padding:0 14px">Print / Save PDF</button>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line)">
                <h3 style="margin:0 0 4px;font-size:14px">1. Float custody &amp; ledger accuracy</h3>
                <p class="nv-muted" style="margin:0;font-size:13px;line-height:1.5">Selling float is held per currency in a double-entry ledger. Reserved amounts are released automatically if a supplier times out.</p>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line)">
                <h3 style="margin:0 0 4px;font-size:14px">2. Commissions &amp; payout approvals</h3>
                <p class="nv-muted" style="margin:0;font-size:13px;line-height:1.5">Gold tier commission rates apply automatically at sale time. Payouts above <?= nv_fmt_local(1000.0) ?> require dual approval prior to release.</p>
            </div>
            <div style="padding:14px 16px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line)">
                <h3 style="margin:0 0 4px;font-size:14px">3. Counter compliance &amp; receipts</h3>
                <p class="nv-muted" style="margin:0;font-size:13px;line-height:1.5">Agents must verify recipient details before submitting and provide digital or printed receipts for every customer transaction.</p>
            </div>
        </section>
    </div>

    <!-- Tab 4: API Credentials -->
    <div data-apro-panel="api"<?= $activeTab === 'api' ? '' : ' hidden' ?>>
        <section class="nv-card" style="display:flex;flex-direction:column;gap:14px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                <div><h2 class="nv-card__title" style="margin:0">Agent API credentials</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Connect your POS software directly to NESVRA vending endpoints.</p></div>
                <div class="nv-apro-env" role="group" aria-label="API environment">
                    <button type="button" class="is-active" data-apro-env="live">Live</button>
                    <button type="button" data-apro-env="test">Sandbox</button>
                </div>
            </div>
            <div style="padding:14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <small class="nv-muted" style="display:block;font-size:11.5px" id="nv-apro-keylbl">Live Secret Key</small>
                    <code id="nv-apro-keyval" style="font-size:13.5px;font-weight:700"><?= htmlspecialchars($maskApiKey($apiLiveKey), ENT_QUOTES, 'UTF-8') ?></code>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" id="nv-apro-reveal" style="height:34px;padding:0 12px;font-size:12px">Reveal</button>
                    <button type="button" class="nv-btn-ghost" id="nv-apro-copykey" style="height:34px;padding:0 12px;font-size:12px">Copy</button>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-apro-rotopen" style="height:34px;padding:0 12px;font-size:12px">Rotate key</button>
                </div>
            </div>
            <div style="padding:14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div style="min-width:0">
                    <small class="nv-muted" style="display:block;font-size:11.5px">Webhook endpoint</small>
                    <code id="nv-apro-webhook" style="font-size:13px;font-weight:600;word-break:break-all"><?= htmlspecialchars($apiWebhookUrl, ENT_QUOTES, 'UTF-8') ?></code>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-apro-copywh" style="height:34px;padding:0 12px;font-size:12px">Copy URL</button>
            </div>
        </section>
    </div>
</div>

<!-- Upload Document Modal -->
<div class="nv-modal" id="nv-apro-doc-modal" hidden>
    <div class="nv-modal__backdrop" data-apro-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-apro-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Upload verification document</h3>
        <form id="nv-apro-docform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-apro-dtype">Document type</label><select id="nv-apro-dtype" class="nv-input"><option>Utility bill (Proof of address)</option><option>Renewed ID document</option><option>Branch lease agreement</option></select></div>
            <div><label class="nv-field__label" for="nv-apro-dfile">Select PDF / Image</label><input type="file" id="nv-apro-dfile" class="nv-input" required style="padding:8px"></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Submit for review</button>
        </form>
    </div>
</div>

<!-- Rotate Key Modal -->
<div class="nv-modal" id="nv-apro-rot-modal" hidden>
    <div class="nv-modal__backdrop" data-apro-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:420px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-apro-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 8px">Rotate API secret key?</h3>
        <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Your current key will stop working immediately after rotation. Make sure your POS terminals are ready for the new key.</p>
        <div style="display:flex;gap:8px;justify-content:flex-end">
            <button type="button" class="nv-btn-ghost" data-apro-close style="height:38px;padding:0 14px">Cancel</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-apro-rotconfirm" style="height:38px;padding:0 16px">Rotate now</button>
        </div>
    </div>
</div>

<script>
(() => {
    const boot = <?= $profileBootJson ?>;
    const esc = (v) => String(v == null ? '' : v)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const tabs = Array.from(document.querySelectorAll('[data-apro-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-apro-panel]'));
    const line = document.querySelector('#nv-apro-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-apro-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.aproTab;
        tabs.forEach((x) => {
            const on = x === t;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.aproPanel !== k; });
    }));

    document.getElementById('nv-apro-pform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            name: document.getElementById('nv-apro-name').value.trim(),
            business: document.getElementById('nv-apro-business').value.trim(),
            email: document.getElementById('nv-apro-email').value.trim(),
            phone: document.getElementById('nv-apro-phone').value.trim(),
        };
        try {
            if (window.nvAgentApi) await window.nvAgentApi.dispatch('profile.save', payload);
            if (window.nvToast) window.nvToast('Agent profile saved.');
        } catch (err) {
            if (window.nvToast) window.nvToast((err && err.message) || 'Could not save profile.', 'bad');
        }
    });

    document.getElementById('nv-apro-sform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            print_receipt: document.getElementById('nv-apro-print').checked,
            sms_receipt: document.getElementById('nv-apro-sms').checked,
            confirm_phone_twice: document.getElementById('nv-apro-confirm2').checked,
            daily_limit_usd: Number(document.getElementById('nv-apro-limit').value || 0),
            low_float_threshold: Number(document.getElementById('nv-apro-threshold').value || 0),
        };
        try {
            if (window.nvAgentApi) await window.nvAgentApi.dispatch('profile.save_settings', payload);
            if (window.nvToast) window.nvToast('Selling and receipt preferences saved.');
        } catch (err) {
            if (window.nvToast) window.nvToast((err && err.message) || 'Could not save settings.', 'bad');
        }
    });

    const docM = document.getElementById('nv-apro-doc-modal'), rotM = document.getElementById('nv-apro-rot-modal');
    document.querySelectorAll('[data-apro-close]').forEach((el) => el.addEventListener('click', () => { docM.hidden = true; rotM.hidden = true; }));
    document.getElementById('nv-apro-docopen').addEventListener('click', () => { docM.hidden = false; });
    document.getElementById('nv-apro-docform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const type = document.getElementById('nv-apro-dtype').value;
        const fileInput = document.getElementById('nv-apro-dfile');
        const filename = (fileInput && fileInput.files && fileInput.files[0]) ? fileInput.files[0].name : '';
        const ref = 'DOC-NEW';
        try {
            if (window.nvAgentApi) await window.nvAgentApi.dispatch('profile.upload_kyb', { doc_type: type, filename, ref });
            const tr = document.createElement('tr');
            tr.innerHTML = `<td data-label="Document"><strong>${esc(type)}</strong></td><td data-label="Reference"><code>${esc(ref)}</code></td><td data-label="Updated"><span class="nv-muted">Just now</span></td><td data-label="Status"><span class="nv-pill is-warn">In review</span></td>`;
            document.getElementById('nv-apro-dbody').prepend(tr);
            docM.hidden = true;
            e.target.reset();
            if (window.nvToast) window.nvToast('Document uploaded for KYB review.');
        } catch (err) {
            if (window.nvToast) window.nvToast((err && err.message) || 'Could not upload document.', 'bad');
        }
    });

    // Live / Sandbox API keys hydrated from PHP ($nvAgentProfile)
    const keys = {
        live: String(boot.api_live_key || ''),
        test: String(boot.api_test_key || ''),
    };
    const webhookUrl = String(boot.api_webhook_url || '');
    let env = 'live', revealed = false;

    function maskKey(val) {
        const s = String(val || '');
        if (s.length <= 8) return '••••••••';
        const idx = s.lastIndexOf('_');
        const prefix = idx > 0 ? s.slice(0, idx + 1) : s.slice(0, 6);
        return prefix + '••••••••••••' + s.slice(-4);
    }

    function renderKey() {
        document.getElementById('nv-apro-keylbl').textContent = env === 'live' ? 'Live Secret Key' : 'Sandbox Secret Key';
        document.getElementById('nv-apro-keyval').textContent = revealed ? keys[env] : maskKey(keys[env]);
        document.getElementById('nv-apro-reveal').textContent = revealed ? 'Hide' : 'Reveal';
    }

    document.querySelectorAll('[data-apro-env]').forEach((b) => b.addEventListener('click', () => {
        env = b.dataset.aproEnv; revealed = false;
        document.querySelectorAll('[data-apro-env]').forEach((x) => x.classList.toggle('is-active', x === b));
        renderKey();
    }));
    document.getElementById('nv-apro-reveal').addEventListener('click', () => { revealed = !revealed; renderKey(); });
    document.getElementById('nv-apro-copykey').addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(keys[env]).catch(() => {});
        if (window.nvToast) window.nvToast(`Copied ${env} API key.`);
    });
    document.getElementById('nv-apro-copywh').addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(webhookUrl).catch(() => {});
        if (window.nvToast) window.nvToast('Copied webhook URL.');
    });
    document.getElementById('nv-apro-rotopen').addEventListener('click', () => { rotM.hidden = false; });
    document.getElementById('nv-apro-rotconfirm').addEventListener('click', async () => {
        const prevKey = keys[env];
        const nextPrefix = env === 'live' ? 'nv_live_agt_' : 'nv_test_agt_';
        const fallbackKey = nextPrefix + Math.random().toString(16).slice(2, 16);
        try {
            const res = window.nvAgentApi
                ? await window.nvAgentApi.dispatch('profile.rotate_key', { env, previous_key: prevKey })
                : null;
            const returnedKey = res && res.data && (res.data.key || (res.data.data && res.data.data.key));
            keys[env] = returnedKey ? String(returnedKey) : fallbackKey;
            revealed = true;
            renderKey();
            rotM.hidden = true;
            if (window.nvToast) window.nvToast(`Rotated ${env} API key.`);
        } catch (err) {
            if (window.nvToast) window.nvToast((err && err.message) || 'Could not rotate API key.', 'bad');
        }
    });
})();
</script>
