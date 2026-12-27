<?php

declare(strict_types=1);
/**
 * Agent Profile, Selling Settings, Terms & API Credentials (app/agent/pages/profile.php)
 * Consolidates 4 demo pages into tabs with Upload Document & Rotate Key modals.
 */
$defaultTab = 'profile';
if ($requestedSlug === 'settings') $defaultTab = 'settings';
elseif ($requestedSlug === 'terms') $defaultTab = 'terms';
elseif ($requestedSlug === 'api') $defaultTab = 'api';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['profile', 'settings', 'terms', 'api'], true) ? $rawTab : $defaultTab;

$a = $nvAgentProfile;
$kybDocs = [
    ['doc' => 'Government-issued ID (Passport / NIN)', 'ref' => 'DOC-ID-882',  'updated' => 'Jan 12, 2026', 'status' => 'Verified'],
    ['doc' => 'Business registration certificate',     'ref' => 'DOC-CAC-419', 'updated' => 'Jan 12, 2026', 'status' => 'Verified'],
    ['doc' => 'Proof of outlet address (Ikeja Main)',  'ref' => 'DOC-ADR-104', 'updated' => 'Feb 03, 2026', 'status' => 'Verified'],
    ['doc' => 'Signed Agent Programme Agreement',      'ref' => 'DOC-AGT-092', 'updated' => 'Feb 05, 2026', 'status' => 'Verified'],
];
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
        <button type="button" class="nv-tabs__item<?= $activeTab === 'profile' ? ' is-active' : '' ?>" data-apro-tab="profile" role="tab">Profile &amp; KYB</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'settings' ? ' is-active' : '' ?>" data-apro-tab="settings" role="tab">Selling &amp; receipt settings</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'terms' ? ' is-active' : '' ?>" data-apro-tab="terms" role="tab">Agent terms</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'api' ? ' is-active' : '' ?>" data-apro-tab="api" role="tab">API credentials</button>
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
                    <span class="nv-pill is-good">KYB Verified (4/4)</span>
                </div>
                <form id="nv-apro-pform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div><label class="nv-field__label">Agent full name</label><input type="text" class="nv-input" value="<?= htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div><label class="nv-field__label">Outlet / Business name</label><input type="text" class="nv-input" value="<?= htmlspecialchars($a['business'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div><label class="nv-field__label">Business email</label><input type="email" class="nv-input" value="<?= htmlspecialchars($a['email'], ENT_QUOTES, 'UTF-8') ?>"></div>
                        <div><label class="nv-field__label">Phone number</label><input type="tel" class="nv-input" value="<?= htmlspecialchars($a['phone'], ENT_QUOTES, 'UTF-8') ?>"></div>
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
                                    <td data-label="Document"><strong><?= htmlspecialchars($kd['doc'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td data-label="Reference"><code><?= htmlspecialchars($kd['ref'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                    <td data-label="Updated"><span class="nv-muted"><?= htmlspecialchars($kd['updated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($kd['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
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
                <div class="nv-apro-trow"><div><strong>Print receipt after every sale</strong><small>Automatically open the printable receipt dialog after counter checkout.</small></div><input type="checkbox" checked aria-label="Print receipt after every sale"></div>
                <div class="nv-apro-trow"><div><strong>Text receipt to customer</strong><small>Send an SMS confirmation with reference code after airtime or bill sales.</small></div><input type="checkbox" aria-label="Text receipt to customer"></div>
                <div class="nv-apro-trow"><div><strong>Ask staff to confirm phone number twice</strong><small>Prevents wrong-number recharges at busy counter branches.</small></div><input type="checkbox" checked aria-label="Confirm phone number twice"></div>
                <div class="nv-fgrid-2" style="margin:16px 0">
                    <div><label class="nv-field__label">Daily selling limit (USD base)</label><input type="number" class="nv-input" value="<?= (int) $a['daily_limit_usd'] ?>" min="100"></div>
                    <div><label class="nv-field__label">Low-float alert threshold (USD base)</label><input type="number" class="nv-input" value="<?= (int) $a['low_float_threshold'] ?>" min="50"></div>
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
                    <code id="nv-apro-keyval" style="font-size:13.5px;font-weight:700">nv_agt_live_••••••••••••••••8a4f</code>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" id="nv-apro-reveal" style="height:34px;padding:0 12px;font-size:12px">Reveal</button>
                    <button type="button" class="nv-btn-ghost" id="nv-apro-copykey" style="height:34px;padding:0 12px;font-size:12px">Copy</button>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-apro-rotopen" style="height:34px;padding:0 12px;font-size:12px">Rotate key</button>
                </div>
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
            <div><label class="nv-field__label">Document type</label><select id="nv-apro-dtype" class="nv-input"><option>Utility bill (Proof of address)</option><option>Renewed ID document</option><option>Branch lease agreement</option></select></div>
            <div><label class="nv-field__label">Select PDF / Image</label><input type="file" class="nv-input" required style="padding:8px"></div>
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
    const tabs = Array.from(document.querySelectorAll('[data-apro-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-apro-panel]'));
    const line = document.querySelector('#nv-apro-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-apro-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.aproTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.aproPanel !== k; });
    }));

    document.getElementById('nv-apro-pform').addEventListener('submit', (e) => { e.preventDefault(); if (window.nvToast) window.nvToast('Agent profile saved.'); });
    document.getElementById('nv-apro-sform').addEventListener('submit', (e) => { e.preventDefault(); if (window.nvToast) window.nvToast('Selling and receipt preferences saved.'); });

    const docM = document.getElementById('nv-apro-doc-modal'), rotM = document.getElementById('nv-apro-rot-modal');
    document.querySelectorAll('[data-apro-close]').forEach((el) => el.addEventListener('click', () => { docM.hidden = true; rotM.hidden = true; }));
    document.getElementById('nv-apro-docopen').addEventListener('click', () => { docM.hidden = false; });
    document.getElementById('nv-apro-docform').addEventListener('submit', (e) => {
        e.preventDefault();
        const type = document.getElementById('nv-apro-dtype').value;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Document"><strong>${type}</strong></td><td data-label="Reference"><code>DOC-NEW</code></td><td data-label="Updated"><span class="nv-muted">Just now</span></td><td data-label="Status"><span class="nv-pill is-warn">In review</span></td>`;
        document.getElementById('nv-apro-dbody').prepend(tr);
        docM.hidden = true; if (window.nvToast) window.nvToast('Document uploaded for KYB review.');
    });

    // Live / Sandbox API key toggle
    const keys = { live: 'nv_agt_live_9c4e71b2d80a8a4f', test: 'nv_agt_test_3f2a19d0c41e5b2c' };
    let env = 'live', revealed = false;
    function renderKey() {
        document.getElementById('nv-apro-keylbl').textContent = env === 'live' ? 'Live Secret Key' : 'Sandbox Secret Key';
        document.getElementById('nv-apro-keyval').textContent = revealed ? keys[env] : (`nv_agt_${env}_••••••••••••••••` + keys[env].slice(-4));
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
    document.getElementById('nv-apro-rotopen').addEventListener('click', () => { rotM.hidden = false; });
    document.getElementById('nv-apro-rotconfirm').addEventListener('click', () => {
        keys[env] = `nv_agt_${env}_` + Math.random().toString(16).slice(2, 18);
        revealed = true; renderKey(); rotM.hidden = true;
        if (window.nvToast) window.nvToast(`Rotated ${env} API key.`);
    });
})();
</script>
