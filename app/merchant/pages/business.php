<?php

declare(strict_types=1);
/**
 * Merchant Business & KYB (app/merchant/pages/business.php)
 * Consistent Verified / Production active state (5/5 KYB docs approved).
 * 5 Tostra .nv-tabs: Business profile | KYB verification | Owners (UBOs) | Locations | Tax & billing
 */

$tabParam = $_GET['tab'] ?? 'profile';
if (!isset($_GET['tab'])) {
    $tabParam = match ($requestedSlug) {
        'verification' => 'kyb',
        'owners'       => 'owners',
        'locations'    => 'locations',
        'tax'          => 'tax',
        default        => 'profile',
    };
}
$activeTab = in_array($tabParam, ['profile', 'kyb', 'owners', 'locations', 'tax'], true) ? $tabParam : 'profile';
?>
<div class="nv-ov" id="nv-mbiz-page">

    <nav class="nv-tabs" role="tablist" aria-label="Business profile and KYB sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'profile' ? ' is-active' : '' ?>" data-mbiz-tab="profile" role="tab" aria-selected="<?= $activeTab === 'profile' ? 'true' : 'false' ?>">Business profile</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'kyb' ? ' is-active' : '' ?>" data-mbiz-tab="kyb" role="tab" aria-selected="<?= $activeTab === 'kyb' ? 'true' : 'false' ?>">KYB verification <span class="nv-tabs__badge">5/5</span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'owners' ? ' is-active' : '' ?>" data-mbiz-tab="owners" role="tab" aria-selected="<?= $activeTab === 'owners' ? 'true' : 'false' ?>">Owners (UBOs)</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'locations' ? ' is-active' : '' ?>" data-mbiz-tab="locations" role="tab" aria-selected="<?= $activeTab === 'locations' ? 'true' : 'false' ?>">Locations</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'tax' ? ' is-active' : '' ?>" data-mbiz-tab="tax" role="tab" aria-selected="<?= $activeTab === 'tax' ? 'true' : 'false' ?>">Tax &amp; billing</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Business profile -->
    <section class="nv-card" data-mbiz-panel="profile"<?= $activeTab === 'profile' ? '' : ' hidden' ?>>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px;flex-wrap:wrap">
            <div>
                <h2 class="nv-card__title" style="margin:0">Legal business profile</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Details verified with corporate registry and displayed on settlements.</p>
            </div>
            <span class="nv-pill is-good">Verified · Production active</span>
        </div>
        <form id="nv-mbiz-pform" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;max-width:780px">
            <div><label class="nv-field__label" for="nv-mbiz-legal">Legal entity name</label><input type="text" id="nv-mbiz-legal" name="legal" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-trading">Trading name</label><input type="text" id="nv-mbiz-trading" name="trading" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['trading'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-regno">Registration number</label><input type="text" id="nv-mbiz-regno" name="reg_no" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['reg_no'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-country">Country of incorporation</label><input type="text" id="nv-mbiz-country" name="country" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['country'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-email">Settlement email</label><input type="email" id="nv-mbiz-email" name="email" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['email'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-support">Customer support URL</label><input type="url" id="nv-mbiz-support" name="support_url" class="nv-input" value="https://brightpath.example/support"></div>
            <div style="grid-column:1 / -1;margin-top:4px"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save business profile</button></div>
        </form>
    </section>

    <!-- Tab 2: KYB verification -->
    <div data-mbiz-panel="kyb"<?= $activeTab === 'kyb' ? '' : ' hidden' ?>>
        <section class="nv-card" style="margin-bottom:var(--nv-gap);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;background:rgba(10,143,94,0.08);border-color:rgba(10,143,94,0.28)">
            <div>
                <strong style="font-size:15px;color:#0A8F5E">KYB Verified · Production active (5 of 5 documents approved)</strong>
                <div class="nv-muted" style="font-size:13px;margin-top:2px">Live API keys, multi-currency wallets, and bank payouts are fully enabled.</div>
            </div>
            <button type="button" id="nv-mbiz-upbtn" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 14px;font-size:12.5px">Upload updated document</button>
        </section>

        <section class="nv-card nv-card--flush">
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Document</th><th>Reference</th><th>Last verified</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvMerchantKybDocs as $d): ?>
                            <tr>
                                <td data-label="Document"><strong><?= htmlspecialchars($d['doc'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($d['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Reference"><code><?= htmlspecialchars($d['ref'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Verified"><span class="nv-muted"><?= htmlspecialchars($d['updated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($d['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 3: Owners (UBOs) -->
    <section class="nv-card nv-card--flush" data-mbiz-panel="owners"<?= $activeTab === 'owners' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Ultimate Beneficial Owners (UBOs)</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Individuals holding 25% or more equity in Brightpath Retail Ltd.</p></div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead><tr><th>Full name</th><th>Role</th><th>Nationality</th><th class="is-num">Ownership</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantOwners as $o): ?>
                        <tr>
                            <td data-label="Name"><strong><?= htmlspecialchars($o['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                            <td data-label="Role"><?= htmlspecialchars($o['role'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Nationality"><span class="nv-muted"><?= htmlspecialchars($o['nationality'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Ownership" class="is-num"><strong><?= htmlspecialchars($o['pct'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 4: Locations -->
    <section class="nv-card nv-card--flush" data-mbiz-panel="locations"<?= $activeTab === 'locations' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Business locations</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Registered offices and operating branches.</p></div>
            <button type="button" id="nv-mbiz-locbtn" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 14px;font-size:12.5px">+ Add location</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mbiz-loctable">
                <thead><tr><th>Location</th><th>Address</th><th>Country</th><th>Type</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantLocations as $l): ?>
                        <tr>
                            <td data-label="Location"><strong><?= htmlspecialchars($l['label'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Address"><span class="nv-muted"><?= htmlspecialchars($l['address'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Country"><?= htmlspecialchars($l['country'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Type"><span class="nv-muted"><?= htmlspecialchars($l['type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($l['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 5: Tax & billing -->
    <section class="nv-card" data-mbiz-panel="tax"<?= $activeTab === 'tax' ? '' : ' hidden' ?>>
        <h2 class="nv-card__title" style="margin:0 0 4px">Tax &amp; billing details</h2>
        <p class="nv-muted" style="margin:0 0 18px;font-size:13px">Used on monthly NESVRA fee invoices and annual tax statements.</p>
        <form id="nv-mbiz-tform" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;max-width:680px">
            <div><label class="nv-field__label" for="nv-mbiz-tin">Tax Identification Number (TIN)</label><input type="text" id="nv-mbiz-tin" name="tin" class="nv-input" value="TIN-20881492" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-vat">VAT registration (optional)</label><input type="text" id="nv-mbiz-vat" name="vat" class="nv-input" value="VAT-NG-91044"></div>
            <div><label class="nv-field__label" for="nv-mbiz-taxcountry">Tax residency country</label><input type="text" id="nv-mbiz-taxcountry" name="tax_country" class="nv-input" value="Nigeria" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-bstatus">Billing status</label><input type="text" id="nv-mbiz-bstatus" class="nv-input" value="Verified (W-8BEN-E on file)" readonly></div>
            <div style="grid-column:1 / -1;margin-top:4px"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save tax details</button></div>
        </form>
    </section>
</div>

<div class="nv-modal" id="nv-mbiz-modal" hidden>
    <div class="nv-modal__backdrop" data-mbiz-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mbiz-close>&times;</button>
        <span class="nv-modal__cat">Compliance</span>
        <h3 class="nv-modal__title" id="nv-mbiz-mtitle">Upload document</h3>
        <form id="nv-mbiz-mform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-mbiz-mlabel">Label / Type</label><input type="text" id="nv-mbiz-mlabel" class="nv-input" placeholder="e.g. Renewed utility bill" required></div>
            <div><label class="nv-field__label" for="nv-mbiz-mdetail">File or address</label><input type="text" id="nv-mbiz-mdetail" class="nv-input" placeholder="Attach PDF or enter branch details" required></div>
            <div style="display:flex;justify-content:flex-end;gap:10px"><button type="button" class="nv-btn-ghost" data-mbiz-close>Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Submit</button></div>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mbiz-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mbiz-panel]'));
    const line = document.querySelector('#nv-mbiz-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-mbiz-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.mbizTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.mbizPanel !== tg; });
    }));
    const defaultCountry = <?= json_encode((string) ($nvMerchantProfile['country'] ?? 'Nigeria'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const locBody = document.querySelector('#nv-mbiz-loctable tbody');
    let modalMode = 'kyb';

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    document.getElementById('nv-mbiz-pform').addEventListener('submit', (e) => {
        e.preventDefault();
        const payload = {
            legal: document.getElementById('nv-mbiz-legal').value.trim(),
            trading: document.getElementById('nv-mbiz-trading').value.trim(),
            reg_no: document.getElementById('nv-mbiz-regno').value.trim(),
            country: document.getElementById('nv-mbiz-country').value.trim(),
            email: document.getElementById('nv-mbiz-email').value.trim(),
            support_url: document.getElementById('nv-mbiz-support').value.trim(),
        };
        window.nvMerchantApi?.dispatch('business.save_profile', payload);
        window.nvToast?.('Business profile updated.');
    });
    document.getElementById('nv-mbiz-tform').addEventListener('submit', (e) => {
        e.preventDefault();
        const payload = {
            tin: document.getElementById('nv-mbiz-tin').value.trim(),
            vat: document.getElementById('nv-mbiz-vat').value.trim(),
            tax_country: document.getElementById('nv-mbiz-taxcountry').value.trim(),
        };
        window.nvMerchantApi?.dispatch('business.save_tax', payload);
        window.nvToast?.('Tax details saved.');
    });
    const modal = document.getElementById('nv-mbiz-modal');
    const mForm = document.getElementById('nv-mbiz-mform');
    document.getElementById('nv-mbiz-upbtn').addEventListener('click', () => {
        modalMode = 'kyb';
        mForm.reset();
        document.getElementById('nv-mbiz-mtitle').textContent = 'Upload KYB document';
        document.getElementById('nv-mbiz-mlabel').placeholder = 'e.g. Renewed utility bill';
        document.getElementById('nv-mbiz-mdetail').placeholder = 'Reference number or filename (PDF)';
        modal.hidden = false;
    });
    document.getElementById('nv-mbiz-locbtn').addEventListener('click', () => {
        modalMode = 'location';
        mForm.reset();
        document.getElementById('nv-mbiz-mtitle').textContent = 'Add business location';
        document.getElementById('nv-mbiz-mlabel').placeholder = 'e.g. Port Harcourt Branch';
        document.getElementById('nv-mbiz-mdetail').placeholder = 'Full street address';
        modal.hidden = false;
    });
    document.querySelectorAll('[data-mbiz-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
    mForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const label = document.getElementById('nv-mbiz-mlabel').value.trim();
        const detail = document.getElementById('nv-mbiz-mdetail').value.trim();
        if (!label || !detail) return;
        modal.hidden = true;
        if (modalMode === 'location') {
            if (locBody) {
                const tr = document.createElement('tr');
                tr.innerHTML = `<td data-label="Location"><strong>${esc(label)}</strong></td>`
                    + `<td data-label="Address"><span class="nv-muted">${esc(detail)}</span></td>`
                    + `<td data-label="Country">${esc(defaultCountry)}</td>`
                    + `<td data-label="Type"><span class="nv-muted">Branch</span></td>`
                    + `<td data-label="Status"><span class="nv-pill is-good">Active</span></td>`;
                locBody.appendChild(tr);
            }
            window.nvMerchantApi?.dispatch('business.add_location', { label, address: detail, country: defaultCountry, type: 'Branch' });
            window.nvToast?.('Business location added.');
        } else {
            window.nvMerchantApi?.dispatch('business.upload_kyb', { doc: label, ref: detail });
            window.nvToast?.('KYB document submitted for review.');
        }
        mForm.reset();
    });
})();
</script>
