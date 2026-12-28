<?php

declare(strict_types=1);
/**
 * Partner Profile & Permission Model (app/partner/pages/profile.php)
 * Scoped under .nv-ppro-*. Native Tostra light/dark design.
 * Two clean .nv-tabs: Company & payout | Permission model.
 */

$pproE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pproProfile  = nv_part_get_profile();
$pproCurrency = strtoupper((string) ($nvPartCurrency ?? 'USD'));
$pproCurMeta  = is_array($nvPartCurMeta ?? null) ? $nvPartCurMeta : ['flag' => 'us', 'name' => 'US Dollar', 'country' => 'United States'];
$pproReqSlug  = strtolower(trim((string) ($requestedSlug ?? '')));
$pproTabParam = strtolower(trim((string) ($_GET['tab'] ?? '')));
$pproTab      = ($pproReqSlug === 'permissions' || $pproTabParam === 'permissions') ? 'permissions' : 'profile';

$pproMatrix = [
    ['role' => 'Affiliate',           'active' => true,  'direct_sales' => false, 'pii' => false, 'storefront' => false, 'api' => false, 'budgets' => false, 'commission' => true],
    ['role' => 'White-label partner', 'active' => true,  'direct_sales' => true,  'pii' => false, 'storefront' => true,  'api' => false, 'budgets' => false, 'commission' => true],
    ['role' => 'Agent',               'active' => false, 'direct_sales' => true,  'pii' => false, 'storefront' => false, 'api' => false, 'budgets' => true,  'commission' => true],
    ['role' => 'Merchant',            'active' => false, 'direct_sales' => true,  'pii' => false, 'storefront' => false, 'api' => true,  'budgets' => false, 'commission' => false],
    ['role' => 'Corporate',           'active' => false, 'direct_sales' => false, 'pii' => false, 'storefront' => false, 'api' => true,  'budgets' => true,  'commission' => false],
];
$pproBoolPill = static fn(bool $yes): string => $yes
    ? '<span class="nv-pill is-good">Allowed</span>'
    : '<span class="nv-pill is-bad">Not permitted</span>';
?>
<style>
.nv-ppro { display: flex; flex-direction: column; gap: 18px; }
.nv-ppro-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-ppro-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink); }
.nv-ppro-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted); max-width: 660px; }
.nv-ppro-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
@media (max-width: 720px) { .nv-ppro-grid { grid-template-columns: 1fr; } }
.nv-ppro-field { display: flex; flex-direction: column; gap: 6px; }
.nv-ppro-field label { font-size: 12.5px; font-weight: 600; color: var(--nv-ink); }
.nv-ppro-input { height: 40px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13.5px; width: 100%; }
.nv-ppro-input:focus { outline: none; border-color: var(--nv-brand-blue); }
.nv-ppro-currow { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 16px; padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-card-2); }
</style>

<div class="nv-ppro">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div class="nv-tabs" role="tablist" aria-label="Partner profile sections" style="margin:0;flex:1;min-width:240px">
            <button type="button" role="tab" id="nv-ppro-tab-profile" aria-controls="nv-ppro-panel-profile" aria-selected="<?= $pproTab === 'profile' ? 'true' : 'false' ?>" data-ppro-tab="profile">Company &amp; payout</button>
            <button type="button" role="tab" id="nv-ppro-tab-permissions" aria-controls="nv-ppro-panel-permissions" aria-selected="<?= $pproTab === 'permissions' ? 'true' : 'false' ?>" data-ppro-tab="permissions">Permission model</button>
            <span class="nv-tabs__line" aria-hidden="true"></span>
        </div>
        <button type="submit" form="nv-ppro-form" class="nv-pbtn nv-pbtn--add" id="nv-ppro-save-btn" style="height:40px;padding:0 20px" <?= $pproTab !== 'profile' ? 'hidden' : '' ?>>Save profile</button>
    </div>

    <!-- TAB 1: Company & payout -->
    <section id="nv-ppro-panel-profile" role="tabpanel" aria-labelledby="nv-ppro-tab-profile" <?= $pproTab !== 'profile' ? 'hidden' : '' ?>>
        <form id="nv-ppro-form" class="nv-card">
            <h2 style="margin:0 0 4px;font-size:16px;font-weight:700;color:var(--nv-ink)">Organisation &amp; settlement details</h2>
            <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Tenant ID: <strong style="font-family:var(--nv-mono)"><?= $pproE($pproProfile['tenant_id'] ?? 'TNT-010372') ?></strong> &middot; Tier: <strong><?= $pproE($pproProfile['tier'] ?? 'Gold Partner') ?></strong></p>

            <div class="nv-ppro-grid">
                <div class="nv-ppro-field">
                    <label for="nv-ppro-org">Organisation name</label>
                    <input id="nv-ppro-org" name="org" type="text" class="nv-ppro-input" value="<?= $pproE($pproProfile['org'] ?? '') ?>" required>
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-owner">Primary contact</label>
                    <input id="nv-ppro-owner" name="owner" type="text" class="nv-ppro-input" value="<?= $pproE($pproProfile['owner'] ?? '') ?>" required>
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-email">Contact email</label>
                    <input id="nv-ppro-email" name="email" type="email" class="nv-ppro-input" value="<?= $pproE($pproProfile['email'] ?? '') ?>" required>
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-phone">Phone number</label>
                    <input id="nv-ppro-phone" name="phone" type="tel" class="nv-ppro-input" value="<?= $pproE($pproProfile['phone'] ?? '') ?>">
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-country">Registered country</label>
                    <input id="nv-ppro-country" name="country" type="text" class="nv-ppro-input" value="<?= $pproE($pproProfile['country'] ?? '') ?>">
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-tax">Tax / Registration ID</label>
                    <input id="nv-ppro-tax" name="tax_id" type="text" class="nv-ppro-input" value="<?= $pproE($pproProfile['tax_id'] ?? '') ?>">
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-web">Company website</label>
                    <input id="nv-ppro-web" name="website" type="url" class="nv-ppro-input" value="<?= $pproE($pproProfile['website'] ?? '') ?>">
                </div>
                <div class="nv-ppro-field">
                    <label for="nv-ppro-bank">Payout bank account</label>
                    <input id="nv-ppro-bank" name="payout_bank" type="text" class="nv-ppro-input" value="<?= $pproE($pproProfile['payout_bank'] ?? '') ?>" required>
                </div>
            </div>

            <div class="nv-ppro-currow">
                <div style="display:flex;align-items:center;gap:11px">
                    <span class="nv-pt-flag nv-pt-flag--lg"><?= nv_part_flag_svg((string) ($pproCurMeta['flag'] ?? 'us')) ?></span>
                    <div>
                        <b style="display:block;font-size:13.5px;color:var(--nv-ink)">Settlement currency: <?= $pproE($pproCurrency) ?></b>
                        <small style="font-size:12px;color:var(--nv-muted)"><?= $pproE($pproCurMeta['country'] ?? 'United States') ?> &middot; <?= $pproE($pproCurMeta['name'] ?? 'US Dollar') ?></small>
                    </div>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ppro-cur-btn" style="height:34px;padding:0 14px">Change currency</button>
            </div>
        </form>
    </section>

    <!-- TAB 2: Permission model -->
    <section id="nv-ppro-panel-permissions" role="tabpanel" aria-labelledby="nv-ppro-tab-permissions" <?= $pproTab !== 'permissions' ? 'hidden' : '' ?>>
        <div class="nv-card nv-card--flush">
            <div style="padding:18px 20px;border-bottom:1px solid var(--nv-line)">
                <h2 style="margin:0 0 4px;font-size:16px;font-weight:700;color:var(--nv-ink)">Partner permission model</h2>
                <p style="margin:0;font-size:13px;color:var(--nv-muted)">How Affiliate, White-label, Agent, Merchant, and Corporate workspace permissions differ across NESVRA. Customer PII is strictly protected on every external role.</p>
            </div>
            <div style="overflow-x:auto">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Workspace role</th>
                            <th>Direct sales</th>
                            <th>Customer PII</th>
                            <th>Branded storefront</th>
                            <th>API &amp; webhooks</th>
                            <th>Float / budgets</th>
                            <th>Commissions / payouts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pproMatrix as $row): ?>
                            <tr>
                                <td>
                                    <strong><?= $pproE($row['role']) ?></strong>
                                    <?php if (!empty($row['active'])): ?>
                                        <span class="nv-pill is-info" style="margin-left:6px">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $pproBoolPill($row['direct_sales']) ?></td>
                                <td><?= $pproBoolPill($row['pii']) ?></td>
                                <td><?= $pproBoolPill($row['storefront']) ?></td>
                                <td><?= $pproBoolPill($row['api']) ?></td>
                                <td><?= $pproBoolPill($row['budgets']) ?></td>
                                <td><?= $pproBoolPill($row['commission']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    const saveBtn = document.getElementById('nv-ppro-save-btn');
    const tabBtns = Array.from(document.querySelectorAll('[data-ppro-tab]'));
    function setTab(name) {
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.getAttribute('data-ppro-tab') === name ? 'true' : 'false'));
        document.getElementById('nv-ppro-panel-profile').hidden = (name !== 'profile');
        document.getElementById('nv-ppro-panel-permissions').hidden = (name !== 'permissions');
        if (saveBtn) saveBtn.hidden = (name !== 'profile');
    }
    tabBtns.forEach((btn) => btn.addEventListener('click', () => setTab(btn.getAttribute('data-ppro-tab'))));

    const curBtn = document.getElementById('nv-ppro-cur-btn');
    if (curBtn) curBtn.addEventListener('click', () => {
        if (window.nvPartnerBar && typeof window.nvPartnerBar.openCurrencyModal === 'function') {
            window.nvPartnerBar.openCurrencyModal();
        }
    });

    const form = document.getElementById('nv-ppro-form');
    if (form) form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(form);
        const payload = Object.fromEntries(fd.entries());
        if (saveBtn) saveBtn.disabled = true;
        try {
            if (window.nvPartnerApi) await window.nvPartnerApi.dispatch('profile.update', payload);
            if (window.nvPartnerUi) window.nvPartnerUi.toast('Partner profile saved.');
        } finally {
            if (saveBtn) saveBtn.disabled = false;
        }
    });
})();
</script>
