<?php

declare(strict_types=1);
/**
 * Corporate Organisation, KYB, Locations, Policy & Terms (app/corporate/pages/organisation.php)
 * 4 live tabs: Profile & KYB | Locations & Billing | Policy & Approvals | Terms & Summary
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = match ($requestedSlug ?? '') {
        'locations', 'billing' => 'locations',
        'settings'             => 'policy',
        'terms'                => 'terms',
        default                => 'profile',
    };
}
if ($rawTab === 'billing') $rawTab = 'locations';
if ($rawTab === 'settings') $rawTab = 'policy';
if ($rawTab === 'verification') $rawTab = 'profile';
$activeTab = in_array($rawTab, ['profile', 'locations', 'policy', 'terms'], true) ? $rawTab : 'profile';

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

$seedProfile = [
    'legal'      => (string) ($nvCorpProfile['legal'] ?? ''),
    'trading'    => (string) ($nvCorpProfile['trading'] ?? ''),
    'reg_no'     => (string) ($nvCorpProfile['reg_no'] ?? ''),
    'country'    => (string) ($nvCorpProfile['country'] ?? ''),
    'owner_name' => (string) ($nvCorpProfile['owner_name'] ?? ''),
    'email'      => (string) ($nvCorpProfile['email'] ?? ''),
    'phone'      => (string) ($nvCorpProfile['phone'] ?? ''),
    'website'    => (string) ($nvCorpProfile['website'] ?? ''),
    'industry'   => (string) ($nvCorpProfile['industry'] ?? ''),
];

$seedDocs      = $nvCorpKybDocs;
$seedLocations = $nvCorpLocations;
$seedBilling   = $nvCorpBilling;
$seedPolicy    = $nvCorpPolicy;

$verifiedDocsCount = count(array_filter($seedDocs, static fn($d) => $d['status'] === 'Verified'));
$totalDocsCount    = count($seedDocs);
?>
<style>
.nv-corg-grid { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: var(--nv-gap); align-items: start; }
@media (max-width: 1020px) { .nv-corg-grid { grid-template-columns: minmax(0, 1fr); } }
.nv-corg-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
.nv-corg-head h2 { margin: 0; font-size: 16.5px; font-weight: 700; color: var(--nv-ink); }
.nv-corg-head p { margin: 3px 0 0; font-size: 13px; color: var(--nv-muted); }
.nv-corg-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line); }
.nv-corg-foot__btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-left: auto; }
.nv-corg-err { display: block; font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 4px; }
.nv-corg-err[hidden] { display: none !important; }
.nv-corg-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
.nv-corg-dirty { font-size: 12px; font-weight: 600; color: #B45309; background: rgba(245, 158, 11, 0.12); padding: 4px 10px; border-radius: 999px; border: 1px solid rgba(245, 158, 11, 0.3); }
.nv-corg-dirty[hidden] { display: none !important; }

/* KYB docs list */
.nv-corg-docs { display: flex; flex-direction: column; gap: 10px; }
.nv-corg-doc { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 13px 14px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-card-2); transition: border-color 0.15s ease; }
.nv-corg-doc:hover { border-color: var(--nv-line-2); }
.nv-corg-doc__main { display: flex; align-items: flex-start; gap: 11px; min-width: 0; flex: 1; }
.nv-corg-doc__ico { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: var(--nv-card); border: 1px solid var(--nv-line); color: var(--nv-accent); flex: 0 0 auto; }
.nv-corg-doc__title { font-size: 13.5px; font-weight: 700; color: var(--nv-ink); line-height: 1.3; }
.nv-corg-doc__meta { font-size: 11.5px; color: var(--nv-muted); margin-top: 3px; word-break: break-word; }
.nv-corg-doc__end { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; flex: 0 0 auto; }
@media (max-width: 560px) {
    .nv-corg-doc { flex-direction: column; }
    .nv-corg-doc__end { width: 100%; flex-direction: row; align-items: center; justify-content: space-between; }
}

/* Doc modal preview */
.nv-corg-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; padding: 14px; border-radius: 14px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin-bottom: 14px; }
@media (max-width: 520px) { .nv-corg-meta-grid { grid-template-columns: minmax(0, 1fr); } }
.nv-corg-meta-grid small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 2px; }
.nv-corg-meta-grid strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-corg-file-picked { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 12px; border: 1px solid rgba(10, 143, 94, 0.35); background: rgba(10, 143, 94, 0.08); font-size: 12.5px; margin-top: 10px; }
.nv-corg-file-picked[hidden] { display: none !important; }

/* Thresholds preview */
.nv-corg-equiv { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: var(--nv-muted); margin-top: 5px; }
.nv-corg-equiv strong { color: var(--nv-ink); font-weight: 700; }
.nv-corg-flow { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-top: 16px; }
@media (max-width: 720px) { .nv-corg-flow { grid-template-columns: minmax(0, 1fr); } }
.nv-corg-tier { padding: 12px 14px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-card-2); }
.nv-corg-tier__lbl { font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: var(--nv-muted); }
.nv-corg-tier__val { font-size: 14.5px; font-weight: 700; color: var(--nv-ink); margin: 4px 0 2px; }
.nv-corg-tier__sub { font-size: 12px; color: var(--nv-muted); }

/* Toggle row polish */
.nv-corg-rows .row-set { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 14px 0; border-bottom: 1px solid var(--nv-line); }
.nv-corg-rows .row-set:last-child { border-bottom: 0; padding-bottom: 0; }
.nv-corg-rows .row-set:first-child { padding-top: 4px; }

/* Actions cell */
.nv-corg-acts { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: wrap; }
.nv-corg-btn-danger { color: #DC2626 !important; border-color: rgba(220, 38, 38, 0.3) !important; }
.nv-corg-btn-danger:hover { background: rgba(220, 38, 38, 0.08) !important; border-color: #DC2626 !important; }

/* Terms document */
.nv-corg-terms-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding-bottom: 16px; margin-bottom: 18px; border-bottom: 1px solid var(--nv-line); }
.nv-corg-terms-meta { display: flex; flex-wrap: wrap; gap: 10px 18px; padding: 12px 14px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); font-size: 12.5px; margin-bottom: 20px; }
.nv-corg-terms-meta span { color: var(--nv-muted); }
.nv-corg-terms-meta strong { color: var(--nv-ink); }
.nv-corg-terms-sec { padding: 16px 0; border-bottom: 1px solid var(--nv-line); }
.nv-corg-terms-sec:last-child { border-bottom: 0; padding-bottom: 0; }
.nv-corg-terms-sec h3 { margin: 0 0 8px; font-size: 15px; font-weight: 700; color: var(--nv-ink); display: flex; align-items: center; gap: 8px; }
.nv-corg-terms-num { display: inline-grid; place-items: center; width: 22px; height: 22px; border-radius: 999px; background: var(--nv-accent-soft); color: var(--nv-accent); font-size: 11.5px; font-weight: 700; flex: 0 0 auto; }
.nv-corg-terms-sec p { margin: 0 0 8px; font-size: 13.5px; line-height: 1.6; color: var(--nv-ink-2); }
.nv-corg-terms-sec ul { margin: 0; padding-left: 20px; font-size: 13px; line-height: 1.6; color: var(--nv-ink-2); }

/* Clean print layout for Terms tab */
@media print {
    body * { visibility: hidden !important; }
    #nv-corg-terms-doc, #nv-corg-terms-doc * { visibility: visible !important; }
    #nv-corg-terms-doc {
        position: fixed !important;
        inset: 0 !important;
        width: 100% !important;
        background: #ffffff !important;
        color: #111827 !important;
        padding: 28px !important;
        margin: 0 !important;
        border: 0 !important;
        box-shadow: none !important;
        z-index: 99999 !important;
    }
    .nv-corg-no-print { display: none !important; }
    .nv-corg-terms-sec { break-inside: avoid; border-bottom-color: #E5E7EB !important; }
    .nv-corg-terms-meta { background: #F9FAFB !important; border-color: #E5E7EB !important; }
}
</style>

<div class="nv-ov" id="nv-corg-page">
    <section class="nv-tstats" aria-label="Organisation summary metrics">
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></span>
            <span class="nv-tstat__label">KYB verification</span>
            <span class="nv-tstat__v" id="nv-corg-kpi-kyb"><?= (int) $verifiedDocsCount ?>/<?= (int) $totalDocsCount ?> Verified</span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
            <span class="nv-tstat__label">Office locations</span>
            <span class="nv-tstat__v" id="nv-corg-kpi-locs"><?= count($seedLocations) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
            <span class="nv-tstat__label">Single approval limit</span>
            <span class="nv-tstat__v" id="nv-corg-kpi-single"><?= nv_fmt_local((float) $seedPolicy['single_approval_usd']) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-violet"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="nv-tstat__label">Dual approval limit</span>
            <span class="nv-tstat__v" id="nv-corg-kpi-dual"><?= nv_fmt_local((float) $seedPolicy['dual_approval_usd']) ?></span>
        </article>
    </section>

    <nav class="nv-tabs" role="tablist" aria-label="Organisation sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'profile' ? ' is-active' : '' ?>" data-corg-tab="profile" role="tab" aria-selected="<?= $activeTab === 'profile' ? 'true' : 'false' ?>">
            Profile &amp; KYB
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'locations' ? ' is-active' : '' ?>" data-corg-tab="locations" role="tab" aria-selected="<?= $activeTab === 'locations' ? 'true' : 'false' ?>">
            Locations &amp; billing <span class="nv-tabs__badge" id="nv-corg-loc-cnt"><?= count($seedLocations) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'policy' ? ' is-active' : '' ?>" data-corg-tab="policy" role="tab" aria-selected="<?= $activeTab === 'policy' ? 'true' : 'false' ?>">
            Policy &amp; controls
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'terms' ? ' is-active' : '' ?>" data-corg-tab="terms" role="tab" aria-selected="<?= $activeTab === 'terms' ? 'true' : 'false' ?>">
            Terms &amp; summary
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Profile & KYB -->
    <div data-corg-panel="profile"<?= $activeTab === 'profile' ? '' : ' hidden' ?>>
        <div class="nv-corg-grid">
            <section class="nv-card">
                <div class="nv-corg-head">
                    <div>
                        <h2>Organisation profile</h2>
                        <p>Legal identity, corporate contact details, and registration information used on invoices and reward receipts.</p>
                    </div>
                    <span class="nv-corg-dirty" id="nv-corg-prof-dirty" hidden>Unsaved changes</span>
                </div>

                <form id="nv-corg-prof-form" novalidate>
                    <div class="nv-form-grid">
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-legal">Legal entity name <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-legal" value="<?= htmlspecialchars($seedProfile['legal'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-legal" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-trading">Trading / display name <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-trading" value="<?= htmlspecialchars($seedProfile['trading'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-trading" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-regno">Registration number <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-regno" value="<?= htmlspecialchars($seedProfile['reg_no'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-regno" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-country">Country of incorporation <span style="color:#DC2626">*</span></label>
                            <select class="nv-select" id="nv-corg-country" required>
                                <?php foreach ($nvCorpCountries as $cn): ?>
                                <option value="<?= htmlspecialchars($cn, ENT_QUOTES, 'UTF-8') ?>"<?= $seedProfile['country'] === $cn ? ' selected' : '' ?>><?= htmlspecialchars($cn, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-owner">Primary contact / owner <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-owner" value="<?= htmlspecialchars($seedProfile['owner_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-owner" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-email">Corporate email <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="email" id="nv-corg-email" value="<?= htmlspecialchars($seedProfile['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-email" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-phone">Phone number <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="tel" id="nv-corg-phone" value="<?= htmlspecialchars($seedProfile['phone'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-pe-phone" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-website">Website</label>
                            <input class="nv-input" type="url" id="nv-corg-website" value="<?= htmlspecialchars($seedProfile['website'], ENT_QUOTES, 'UTF-8') ?>" placeholder="https://example.com">
                            <span class="nv-corg-err" id="nv-corg-pe-website" hidden></span>
                        </div>
                        <div class="nv-field nv-form-span2">
                            <label class="nv-label" for="nv-corg-industry">Industry sector</label>
                            <select class="nv-select" id="nv-corg-industry">
                                <?php foreach ($nvCorpIndustries as $ind): ?>
                                <option value="<?= htmlspecialchars($ind, ENT_QUOTES, 'UTF-8') ?>"<?= $seedProfile['industry'] === $ind ? ' selected' : '' ?>><?= htmlspecialchars($ind, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="nv-corg-foot">
                        <span class="nv-muted" id="nv-corg-prof-saved" style="font-size:12px">Last updated: Oct 15, 2026</span>
                        <div class="nv-corg-foot__btns">
                            <button type="button" class="nv-btn-ghost" id="nv-corg-prof-discard" disabled>Discard changes</button>
                            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save changes</button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="nv-card">
                <div class="nv-corg-head">
                    <div>
                        <h2>KYB verification</h2>
                        <p>Business identity and signatory documents required for multi-currency prefunding and bulk orders.</p>
                    </div>
                    <span class="nv-pill is-good" id="nv-corg-kyb-pill"><?= (int) $verifiedDocsCount ?>/<?= (int) $totalDocsCount ?> Verified</span>
                </div>

                <div class="nv-corg-docs" id="nv-corg-docs-list"></div>

                <div style="margin-top:14px;padding:12px 14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);font-size:12.5px;color:var(--nv-muted);line-height:1.5">
                    <strong style="color:var(--nv-ink)">Annual review notice:</strong> Verification records are valid through Oct 2027. Uploading a replacement document marks it as <strong style="color:var(--nv-ink)">Under review</strong> until compliance re-verifies it (typically within 1 business day).
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Locations & Billing -->
    <div data-corg-panel="locations"<?= $activeTab === 'locations' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Office locations</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Operating branches and regional hubs associated with your corporate account.</p>
                    </div>
                    <div class="nv-tablehead__right">
                        <label class="nv-tablehead__search" aria-label="Search office locations">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="search" id="nv-corg-loc-q" placeholder="Search office, city, country...">
                        </label>
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-corg-loc-add" style="height:38px;padding:0 16px;font-size:12.5px">+ Add location</button>
                    </div>
                </div>

                <div class="nv-table-wrap" id="nv-corg-loc-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Location</th>
                                <th>City / Country</th>
                                <th class="is-num">Staff</th>
                                <th>Status</th>
                                <th class="is-num">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="nv-corg-loc-tbody"></tbody>
                    </table>
                </div>

                <div class="nv-empty" id="nv-corg-loc-empty" hidden>
                    <span class="nv-empty__icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <b>No office locations found</b>
                    <p id="nv-corg-loc-empty-msg">No office location matches your current search.</p>
                    <button type="button" class="nv-btn-ghost" id="nv-corg-loc-reset" style="margin-top:8px">Clear search</button>
                </div>
            </section>

            <section class="nv-card">
                <div class="nv-corg-head">
                    <div>
                        <h2>Tax &amp; billing details</h2>
                        <p>Configure invoice recipients, statutory billing address, tax identification, and preferred invoice currency.</p>
                    </div>
                    <span class="nv-corg-dirty" id="nv-corg-bill-dirty" hidden>Unsaved changes</span>
                </div>

                <form id="nv-corg-bill-form" novalidate>
                    <div class="nv-form-grid">
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-b-email">Billing &amp; invoice email <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="email" id="nv-corg-b-email" value="<?= htmlspecialchars($seedBilling['billing_email'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-be-email" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-b-tax">Tax / VAT ID <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-b-tax" value="<?= htmlspecialchars($seedBilling['tax_id'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-be-tax" hidden></span>
                        </div>
                        <div class="nv-field nv-form-span2">
                            <label class="nv-label" for="nv-corg-b-addr">Legal billing address <span style="color:#DC2626">*</span></label>
                            <input class="nv-input" type="text" id="nv-corg-b-addr" value="<?= htmlspecialchars($seedBilling['legal_address'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <span class="nv-corg-err" id="nv-corg-be-addr" hidden></span>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-b-cur">Preferred invoice currency</label>
                            <select class="nv-select" id="nv-corg-b-cur">
                                <?php foreach (['USD', 'NGN', 'GBP', 'EUR', 'KES'] as $code): ?>
                                <option value="<?= $code ?>"<?= $seedBilling['currency'] === $code ? ' selected' : '' ?>><?= $code ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="nv-field">
                            <label class="nv-label" for="nv-corg-b-terms">Settlement terms</label>
                            <select class="nv-select" id="nv-corg-b-terms">
                                <?php foreach (['Prefunded wallet', 'Net 15', 'Net 30'] as $tm): ?>
                                <option value="<?= $tm ?>"<?= $seedBilling['terms'] === $tm ? ' selected' : '' ?>><?= $tm ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="nv-corg-rows" style="margin-top:16px;padding-top:12px;border-top:1px solid var(--nv-line)">
                        <div class="row-set">
                            <div class="row-set__info">
                                <span class="row-set__title">Require PO number on invoices &amp; bulk orders</span>
                                <span class="row-set__desc">When enabled, corporate buyers must attach a purchase order reference before dispatch.</span>
                            </div>
                            <label class="nv-switch" aria-label="Require PO number on invoices and bulk orders">
                                <input type="checkbox" id="nv-corg-b-po"<?= $seedBilling['po_required'] ? ' checked' : '' ?>>
                                <span class="nv-switch__track"></span>
                            </label>
                        </div>
                    </div>

                    <div class="nv-corg-foot">
                        <span class="nv-muted" id="nv-corg-bill-saved" style="font-size:12px">Synced with monthly statement templates</span>
                        <div class="nv-corg-foot__btns">
                            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save billing details</button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <!-- Tab 3: Policy & Controls -->
    <div data-corg-panel="policy"<?= $activeTab === 'policy' ? '' : ' hidden' ?>>
        <form id="nv-corg-pol-form" novalidate style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card">
                <div class="nv-corg-head">
                    <div>
                        <h2>Approval thresholds</h2>
                        <p>Define USD-anchored spend limits that trigger single or dual signatory review before reward fulfilment.</p>
                    </div>
                    <span class="nv-corg-dirty" id="nv-corg-pol-dirty" hidden>Unsaved changes</span>
                </div>

                <div class="nv-fgrid-2">
                    <div class="nv-field">
                        <label class="nv-label" for="nv-corg-p-single">Single approval threshold (USD) <span style="color:#DC2626">*</span></label>
                        <input class="nv-input" type="number" id="nv-corg-p-single" min="0" step="10" value="<?= number_format((float) $seedPolicy['single_approval_usd'], 2, '.', '') ?>" required>
                        <div class="nv-corg-equiv">Local equivalent: <strong id="nv-corg-p-single-eq"><?= nv_fmt_local((float) $seedPolicy['single_approval_usd']) ?></strong></div>
                        <span class="nv-corg-err" id="nv-corg-ple-single" hidden></span>
                    </div>
                    <div class="nv-field">
                        <label class="nv-label" for="nv-corg-p-dual">Dual approval threshold (USD) <span style="color:#DC2626">*</span></label>
                        <input class="nv-input" type="number" id="nv-corg-p-dual" min="1" step="10" value="<?= number_format((float) $seedPolicy['dual_approval_usd'], 2, '.', '') ?>" required>
                        <div class="nv-corg-equiv">Local equivalent: <strong id="nv-corg-p-dual-eq"><?= nv_fmt_local((float) $seedPolicy['dual_approval_usd']) ?></strong></div>
                        <span class="nv-corg-err" id="nv-corg-ple-dual" hidden></span>
                    </div>
                </div>

                <div class="nv-corg-flow" aria-live="polite">
                    <div class="nv-corg-tier">
                        <div class="nv-corg-tier__lbl">Tier 1</div>
                        <div class="nv-corg-tier__val" id="nv-corg-tier1-val">Under <?= nv_fmt_local((float) $seedPolicy['single_approval_usd']) ?></div>
                        <div class="nv-corg-tier__sub">Auto-approved within department budget</div>
                    </div>
                    <div class="nv-corg-tier">
                        <div class="nv-corg-tier__lbl">Tier 2</div>
                        <div class="nv-corg-tier__val" id="nv-corg-tier2-val"><?= nv_fmt_local((float) $seedPolicy['single_approval_usd']) ?> to <?= nv_fmt_local((float) $seedPolicy['dual_approval_usd']) ?></div>
                        <div class="nv-corg-tier__sub">Requires 1 authorised approver</div>
                    </div>
                    <div class="nv-corg-tier">
                        <div class="nv-corg-tier__lbl">Tier 3</div>
                        <div class="nv-corg-tier__val" id="nv-corg-tier3-val">Above <?= nv_fmt_local((float) $seedPolicy['dual_approval_usd']) ?></div>
                        <div class="nv-corg-tier__sub">Requires 1st and 2nd approvers</div>
                    </div>
                </div>
            </section>

            <section class="nv-card">
                <div class="nv-corg-head">
                    <div>
                        <h2>Governance &amp; spending controls</h2>
                        <p>Control how bulk orders, budget exceptions, recipient emails, and batch failure alerts behave across your workspace.</p>
                    </div>
                </div>

                <div class="nv-corg-rows">
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Require approval above single threshold</span>
                            <span class="row-set__desc">Pause orders exceeding the single approval threshold until an approver signs off.</span>
                        </div>
                        <label class="nv-switch" aria-label="Require approval above single threshold">
                            <input type="checkbox" id="nv-corg-t-single"<?= $seedPolicy['req_single'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Dual approval above high threshold</span>
                            <span class="row-set__desc">Require two distinct authorised signatories when an order exceeds the dual threshold.</span>
                        </div>
                        <label class="nv-switch" aria-label="Dual approval above high threshold">
                            <input type="checkbox" id="nv-corg-t-dual"<?= $seedPolicy['req_dual'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Require PO number on bulk orders</span>
                            <span class="row-set__desc">Enforce a valid purchase order reference for every CSV upload and multi-recipient batch.</span>
                        </div>
                        <label class="nv-switch" aria-label="Require PO number on bulk orders">
                            <input type="checkbox" id="nv-corg-t-po"<?= $seedPolicy['req_po_bulk'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Auto-block out-of-budget requests</span>
                            <span class="row-set__desc">Stop submissions automatically when a department has insufficient remaining monthly budget.</span>
                        </div>
                        <label class="nv-switch" aria-label="Auto-block out-of-budget requests">
                            <input type="checkbox" id="nv-corg-t-block"<?= $seedPolicy['block_over_budget'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Restrict rewards to verified staff emails</span>
                            <span class="row-set__desc">Allow digital reward dispatch only to addresses matching your corporate domain or staff directory.</span>
                        </div>
                        <label class="nv-switch" aria-label="Restrict rewards to verified staff emails">
                            <input type="checkbox" id="nv-corg-t-emails"<?= $seedPolicy['verified_emails'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                    <div class="row-set">
                        <div class="row-set__info">
                            <span class="row-set__title">Notify finance admin on failed batches</span>
                            <span class="row-set__desc">Send an immediate email alert to the primary finance admin if any reward delivery bounces or times out.</span>
                        </div>
                        <label class="nv-switch" aria-label="Notify finance admin on failed batches">
                            <input type="checkbox" id="nv-corg-t-notify"<?= $seedPolicy['notify_failed_batch'] ? ' checked' : '' ?>>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                </div>

                <div class="nv-corg-foot">
                    <span class="nv-muted" id="nv-corg-pol-saved" style="font-size:12px">Applies to all departments and cost centres</span>
                    <div class="nv-corg-foot__btns">
                        <button type="button" class="nv-btn-ghost" id="nv-corg-pol-reset">Reset to defaults</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save policy</button>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <!-- Tab 4: Terms & Summary -->
    <div data-corg-panel="terms"<?= $activeTab === 'terms' ? '' : ' hidden' ?>>
        <section class="nv-card" id="nv-corg-terms-doc">
            <div class="nv-corg-terms-bar">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px">
                        <h2 style="margin:0;font-size:18px;font-weight:700;color:var(--nv-ink)">Corporate Master Terms &amp; Service Summary</h2>
                        <span class="nv-pill is-info">Version v2.4</span>
                    </div>
                    <p class="nv-muted" style="margin:0;font-size:13px">Summary of contractual terms governing <?= htmlspecialchars($seedProfile['legal'], ENT_QUOTES, 'UTF-8') ?> on NESVRA Corporate.</p>
                </div>
                <div class="nv-corg-no-print" style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-btn-ghost" id="nv-corg-terms-copy">Copy summary link</button>
                    <button type="button" class="nv-btn-ghost" id="nv-corg-terms-dl">Download text</button>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-corg-terms-print" style="height:36px;padding:0 16px;font-size:12.5px">Print / Save PDF</button>
                </div>
            </div>

            <div class="nv-corg-terms-meta">
                <div><span>Entity:</span> <strong id="nv-corg-tm-entity"><?= htmlspecialchars($seedProfile['legal'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div><span>Effective date:</span> <strong>October 1, 2026</strong></div>
                <div><span>Accepted by:</span> <strong><?= htmlspecialchars($seedProfile['owner_name'], ENT_QUOTES, 'UTF-8') ?> (Oct 12, 2026)</strong></div>
                <div><span>Agreement ref:</span> <strong><code>MSA-NST-2026-04</code></strong></div>
            </div>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">1</span> Account &amp; KYB Eligibility</h3>
                <p>Access to NESVRA Corporate features is conditioned on maintaining verified Know Your Business (KYB) documentation for the registered legal entity listed above.</p>
                <ul>
                    <li>The organisation must notify NESVRA within 10 business days of material changes to beneficial ownership, legal name, or authorised signatories.</li>
                    <li>Verification records are reviewed annually; expired documents may temporarily pause outward disbursements above single-approval thresholds.</li>
                </ul>
            </article>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">2</span> Multi-Currency Wallet &amp; Prefunding</h3>
                <p>Corporate wallets hold balances across supported currencies to fund gift cards, airtime, data bundles, and digital rewards without per-order card processing delays.</p>
                <ul>
                    <li>All corporate orders settle against available wallet funds unless an approved Net 15 or Net 30 credit arrangement is recorded under Locations &amp; Billing.</li>
                    <li>Foreign exchange conversion rates are locked at checkout confirmation and displayed on every transaction receipt and monthly statement.</li>
                </ul>
            </article>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">3</span> Approval Governance &amp; Authorised Signatories</h3>
                <p>The organisation controls internal spending authority through configurable thresholds, department budgets, and role-based access permissions.</p>
                <ul>
                    <li>Orders approved by authorised signatories under your configured policy are binding corporate obligations once dispatched.</li>
                    <li>Dual-approval workflows require two distinct active user accounts and cannot be bypassed by a single Corporate admin.</li>
                </ul>
            </article>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">4</span> Bulk Reward Fulfilment &amp; Auto-Refunds</h3>
                <p>Digital reward codes, airtime, and data top-ups are dispatched asynchronously via verified supplier networks upon order approval.</p>
                <ul>
                    <li>Failed deliveries caused by bounced email addresses or supplier timeouts are flagged immediately for retry or cancellation.</li>
                    <li>Unfulfilled items automatically reverse back to the originating corporate wallet within 24 hours of final failure confirmation.</li>
                </ul>
            </article>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">5</span> Data Protection &amp; Retention</h3>
                <p>NESVRA processes recipient names, corporate email addresses, and phone numbers strictly as a data processor to fulfil authorised reward orders and maintain audit compliance.</p>
                <ul>
                    <li>Approval histories, invoices, and transaction audit trails are retained for 7 years to satisfy statutory financial record-keeping obligations.</li>
                    <li>Encrypted backups and role-scoped access logs safeguard corporate and recipient records against unauthorised access.</li>
                </ul>
            </article>

            <article class="nv-corg-terms-sec">
                <h3><span class="nv-corg-terms-num">6</span> Suspension &amp; Termination</h3>
                <p>Either party may close the corporate account with 30 days written notice following settlement of all open invoices and pending reward batches.</p>
                <ul>
                    <li>NESVRA may suspend outward reward dispatch immediately if fraud, sanctions exposure, or compromised administrator credentials are detected.</li>
                    <li>Remaining undisputed wallet balances are refunded to the verified corporate bank account within 10 business days of final reconciliation.</li>
                </ul>
            </article>
        </section>
    </div>
</div>

<!-- Document View / Upload Modal -->
<div class="nv-modal" id="nv-corg-doc-modal" hidden>
    <div class="nv-modal__backdrop" data-corg-close="doc"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-corg-doc-title" style="max-width:560px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-corg-close="doc">&times;</button>
        <span class="nv-modal__cat" id="nv-corg-dm-id">DOC-KYB-01</span>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:6px 0 12px">
            <h3 class="nv-modal__title" id="nv-corg-doc-title" style="margin:0">Document title</h3>
            <span class="nv-pill is-good" id="nv-corg-dm-status">Verified</span>
        </div>

        <div class="nv-corg-meta-grid">
            <div><small>Reference code</small><strong id="nv-corg-dm-ref">-</strong></div>
            <div><small>Issuing authority</small><strong id="nv-corg-dm-issuer">-</strong></div>
            <div><small>Current file</small><strong id="nv-corg-dm-file">-</strong></div>
            <div><small>File size &amp; date</small><strong id="nv-corg-dm-date">-</strong></div>
            <div style="grid-column:1 / -1"><small>Integrity fingerprint</small><strong style="font-family:var(--nv-mono);font-size:12px" id="nv-corg-dm-hash">-</strong></div>
            <div style="grid-column:1 / -1"><small>Compliance note</small><span id="nv-corg-dm-note" style="font-size:12.5px;color:var(--nv-ink-2);line-height:1.45">-</span></div>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-bottom:16px">
            <button type="button" class="nv-btn-ghost" id="nv-corg-dm-dl">Download document summary</button>
        </div>

        <form id="nv-corg-doc-form" novalidate style="border-top:1px solid var(--nv-line);padding-top:14px">
            <label class="nv-label" style="margin-bottom:8px">Upload replacement document</label>
            <label class="nv-dropzone" id="nv-corg-drop" for="nv-corg-file-inp">
                <input type="file" id="nv-corg-file-inp" accept=".pdf,.png,.jpg,.jpeg" hidden>
                <b>Click to choose a file or drag and drop</b>
                <small>Accepted formats: PDF, PNG, JPG (max 10 MB)</small>
            </label>
            <div class="nv-corg-file-picked" id="nv-corg-file-picked" hidden>
                <div style="min-width:0">
                    <strong id="nv-corg-picked-name" style="display:block;color:var(--nv-ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">-</strong>
                    <span id="nv-corg-picked-size" class="nv-muted" style="font-size:11.5px">-</span>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-corg-file-clear" style="height:30px;padding:0 10px;font-size:12px">Clear</button>
            </div>
            <span class="nv-corg-err" id="nv-corg-dm-err" hidden></span>

            <div class="nv-field" style="margin-top:12px">
                <label class="nv-label" for="nv-corg-dm-repnote">Replacement note (optional)</label>
                <input class="nv-input" type="text" id="nv-corg-dm-repnote" placeholder="e.g. Renewed 2027 certificate issued by registrar">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
                <button type="button" class="nv-btn-ghost" data-corg-close="doc" style="height:38px;padding:0 14px">Close</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-corg-dm-submit" style="height:38px;padding:0 18px" disabled>Upload replacement</button>
            </div>
        </form>
    </div>
</div>

<!-- Add / Edit Location Modal -->
<div class="nv-modal" id="nv-corg-loc-modal" hidden>
    <div class="nv-modal__backdrop" data-corg-close="loc"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-corg-loc-title" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-corg-close="loc">&times;</button>
        <span class="nv-modal__cat" id="nv-corg-lm-kicker">NEW LOCATION</span>
        <h3 class="nv-modal__title" id="nv-corg-loc-title" style="margin:6px 0 14px">Add office location</h3>

        <form id="nv-corg-loc-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-field">
                <label class="nv-label" for="nv-corg-l-name">Location name <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="text" id="nv-corg-l-name" placeholder="e.g. Accra Regional Office" required>
                <span class="nv-corg-err" id="nv-corg-le-name" hidden></span>
            </div>
            <div class="nv-field">
                <label class="nv-label" for="nv-corg-l-addr">Street address <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="text" id="nv-corg-l-addr" placeholder="Building, floor, street" required>
                <span class="nv-corg-err" id="nv-corg-le-addr" hidden></span>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-corg-l-city">City <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-corg-l-city" placeholder="e.g. Accra" required>
                    <span class="nv-corg-err" id="nv-corg-le-city" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-corg-l-country">Country <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-corg-l-country" placeholder="e.g. Ghana" required>
                    <span class="nv-corg-err" id="nv-corg-le-country" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-3">
                <div class="nv-field">
                    <label class="nv-label" for="nv-corg-l-postal">Postal code</label>
                    <input class="nv-input" type="text" id="nv-corg-l-postal" placeholder="Optional">
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-corg-l-staff">Staff count <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="number" id="nv-corg-l-staff" min="0" step="1" value="1" required>
                    <span class="nv-corg-err" id="nv-corg-le-staff" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-corg-l-status">Status</label>
                    <select class="nv-select" id="nv-corg-l-status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);cursor:pointer;font-size:13px;font-weight:600;color:var(--nv-ink)">
                <input type="checkbox" id="nv-corg-l-primary" style="width:16px;height:16px;accent-color:var(--nv-accent)">
                Set as primary headquarters location
            </label>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-corg-close="loc" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-corg-lm-submit" style="height:38px;padding:0 18px">Add location</button>
            </div>
        </form>
    </div>
</div>

<!-- Confirm Remove Location Modal -->
<div class="nv-modal" id="nv-corg-rm-modal" hidden>
    <div class="nv-modal__backdrop" data-corg-close="rm"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-corg-rm-title" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-corg-close="rm">&times;</button>
        <span class="nv-modal__cat">REMOVE LOCATION</span>
        <h3 class="nv-modal__title" id="nv-corg-rm-title" style="margin:6px 0 8px">Remove office location?</h3>
        <p id="nv-corg-rm-msg" class="nv-muted" style="margin:0 0 18px;font-size:13.5px;line-height:1.5">This office location will be removed from your organisation directory.</p>
        <div style="display:flex;justify-content:flex-end;gap:8px">
            <button type="button" class="nv-btn-ghost" data-corg-close="rm" style="height:38px;padding:0 14px">Cancel</button>
            <button type="button" class="nv-btn-ghost nv-corg-btn-danger" id="nv-corg-rm-confirm" style="height:38px;padding:0 18px">Remove location</button>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const defaultPolicy = <?= json_encode($seedPolicy, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    let profile   = <?= json_encode($seedProfile, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let docs      = <?= json_encode($seedDocs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let locations = <?= json_encode($seedLocations, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let billing   = <?= json_encode($seedBilling, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let policy    = { ...defaultPolicy };

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };
    const nowDate = () => new Date().toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
    const fmtSize = (bytes) => bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    const isValidEmail = (e) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);

    // ---- Tabs ----
    const tabs   = Array.from(document.querySelectorAll('[data-corg-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-corg-panel]'));
    const line   = document.querySelector('#nv-corg-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(key, pushUrl = true) {
        if (!['profile', 'locations', 'policy', 'terms'].includes(key)) key = 'profile';
        tabs.forEach((t) => {
            const on = t.dataset.corgTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.corgPanel !== key; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'organisation');
            url.searchParams.set('tab', key);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.corgTab)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-corg-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    function updateKpis() {
        const verCount = docs.filter((d) => d.status === 'Verified').length;
        const kybText = `${verCount}/${docs.length} Verified`;
        document.getElementById('nv-corg-kpi-kyb').textContent = kybText;
        const pill = document.getElementById('nv-corg-kyb-pill');
        pill.textContent = verCount === docs.length ? kybText : `${verCount}/${docs.length} Verified (${docs.length - verCount} review)`;
        pill.className = `nv-pill ${verCount === docs.length ? 'is-good' : 'is-warn'}`;

        document.getElementById('nv-corg-kpi-locs').textContent = String(locations.length);
        document.getElementById('nv-corg-loc-cnt').textContent = String(locations.length);
        document.getElementById('nv-corg-kpi-single').textContent = fmtLocal(policy.single_approval_usd);
        document.getElementById('nv-corg-kpi-dual').textContent = fmtLocal(policy.dual_approval_usd);
        document.getElementById('nv-corg-tm-entity').textContent = profile.legal;

        const act = document.querySelector('#nv-corg-page .nv-tabs__item.is-active');
        if (act) requestAnimationFrame(() => moveLine(act));
    }

    // ---- Profile Form ----
    const profFields = ['legal', 'trading', 'regno', 'country', 'owner', 'email', 'phone', 'website', 'industry'];
    const profRead = () => ({
        legal: document.getElementById('nv-corg-legal').value.trim(),
        trading: document.getElementById('nv-corg-trading').value.trim(),
        reg_no: document.getElementById('nv-corg-regno').value.trim(),
        country: document.getElementById('nv-corg-country').value,
        owner_name: document.getElementById('nv-corg-owner').value.trim(),
        email: document.getElementById('nv-corg-email').value.trim(),
        phone: document.getElementById('nv-corg-phone').value.trim(),
        website: document.getElementById('nv-corg-website').value.trim(),
        industry: document.getElementById('nv-corg-industry').value,
    });
    const profWrite = (p) => {
        document.getElementById('nv-corg-legal').value = p.legal;
        document.getElementById('nv-corg-trading').value = p.trading;
        document.getElementById('nv-corg-regno').value = p.reg_no;
        document.getElementById('nv-corg-country').value = p.country;
        document.getElementById('nv-corg-owner').value = p.owner_name;
        document.getElementById('nv-corg-email').value = p.email;
        document.getElementById('nv-corg-phone').value = p.phone;
        document.getElementById('nv-corg-website').value = p.website;
        document.getElementById('nv-corg-industry').value = p.industry;
    };
    function syncProfDirty() {
        const cur = profRead();
        const dirty = JSON.stringify(cur) !== JSON.stringify(profile);
        document.getElementById('nv-corg-prof-dirty').hidden = !dirty;
        document.getElementById('nv-corg-prof-discard').disabled = !dirty;
    }
    function clearProfErrs() {
        ['legal', 'trading', 'regno', 'owner', 'email', 'phone', 'website'].forEach((k) => {
            document.getElementById(`nv-corg-${k}`).classList.remove('nv-corg-invalid');
            const err = document.getElementById(`nv-corg-pe-${k}`);
            err.hidden = true;
            err.textContent = '';
        });
    }
    profFields.forEach((k) => {
        const el = document.getElementById(`nv-corg-${k}`);
        el.addEventListener('input', syncProfDirty);
        el.addEventListener('change', syncProfDirty);
    });
    document.getElementById('nv-corg-prof-discard').addEventListener('click', () => {
        profWrite(profile);
        clearProfErrs();
        syncProfDirty();
        toast('Profile changes discarded.', 'warn');
    });
    document.getElementById('nv-corg-prof-form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearProfErrs();
        const cur = profRead();
        let firstBad = null;
        const bad = (id, errId, msg) => {
            const inp = document.getElementById(id);
            const err = document.getElementById(errId);
            inp.classList.add('nv-corg-invalid');
            err.textContent = msg;
            err.hidden = false;
            if (!firstBad) firstBad = inp;
        };
        if (!cur.legal) bad('nv-corg-legal', 'nv-corg-pe-legal', 'Legal entity name is required.');
        if (!cur.trading) bad('nv-corg-trading', 'nv-corg-pe-trading', 'Trading name is required.');
        if (!cur.reg_no) bad('nv-corg-regno', 'nv-corg-pe-regno', 'Registration number is required.');
        if (!cur.owner_name) bad('nv-corg-owner', 'nv-corg-pe-owner', 'Primary contact name is required.');
        if (!cur.email || !isValidEmail(cur.email)) bad('nv-corg-email', 'nv-corg-pe-email', 'Enter a valid corporate email address.');
        if (!cur.phone || cur.phone.length < 7) bad('nv-corg-phone', 'nv-corg-pe-phone', 'Enter a valid phone number.');
        if (cur.website && !/^https?:\/\/.+\..+/.test(cur.website)) bad('nv-corg-website', 'nv-corg-pe-website', 'Start website URL with https:// or http://');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted organisation profile fields.', 'bad');
            return;
        }
        profile = cur;
        window.nvCorpApi?.dispatch('organisation.save_profile', { ...profile }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        syncProfDirty();
        updateKpis();
        document.getElementById('nv-corg-prof-saved').textContent = `Last saved: ${nowDate()}`;
        toast('Organisation profile saved.');
    });

    // ---- KYB Documents ----
    function renderDocs() {
        const list = document.getElementById('nv-corg-docs-list');
        list.innerHTML = docs.map((d) => {
            const tone = d.status === 'Verified' ? 'is-good' : 'is-warn';
            return `<article class="nv-corg-doc">
                <div class="nv-corg-doc__main">
                    <span class="nv-corg-doc__ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </span>
                    <div style="min-width:0">
                        <div class="nv-corg-doc__title">${esc(d.title)}</div>
                        <div class="nv-corg-doc__meta"><code>${esc(d.ref)}</code> &middot; ${esc(d.filename)} (${esc(d.size)})</div>
                        <div class="nv-corg-doc__meta">${d.status === 'Verified' ? 'Verified' : 'Uploaded'} ${esc(d.date)}</div>
                    </div>
                </div>
                <div class="nv-corg-doc__end">
                    <span class="nv-pill ${tone}">${esc(d.status)}</span>
                    <button type="button" class="nv-btn-ghost" data-corg-doc="${esc(d.id)}" style="height:32px;padding:0 12px;font-size:12px">View / Upload</button>
                </div>
            </article>`;
        }).join('');
        updateKpis();
    }

    // ---- Document Modal ----
    const docModal = document.getElementById('nv-corg-doc-modal');
    const fileInp  = document.getElementById('nv-corg-file-inp');
    const dropZone = document.getElementById('nv-corg-drop');
    const pickedBox = document.getElementById('nv-corg-file-picked');
    const submitDocBtn = document.getElementById('nv-corg-dm-submit');
    let activeDocId = null;
    let pickedFile = null;

    function resetPickedFile() {
        pickedFile = null;
        fileInp.value = '';
        pickedBox.hidden = true;
        submitDocBtn.disabled = true;
        const err = document.getElementById('nv-corg-dm-err');
        err.hidden = true;
        err.textContent = '';
    }

    function applyPickedFile(file) {
        const err = document.getElementById('nv-corg-dm-err');
        err.hidden = true;
        if (!file) return;
        const okExt = /\.(pdf|png|jpe?g)$/i.test(file.name);
        if (!okExt) {
            err.textContent = 'Unsupported file type. Choose a PDF, PNG, or JPG file.';
            err.hidden = false;
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            err.textContent = 'File exceeds 10 MB limit. Upload a smaller copy.';
            err.hidden = false;
            return;
        }
        pickedFile = file;
        document.getElementById('nv-corg-picked-name').textContent = file.name;
        document.getElementById('nv-corg-picked-size').textContent = fmtSize(file.size) + ' · Ready to upload';
        pickedBox.hidden = false;
        submitDocBtn.disabled = false;
    }

    function openDocModal(id) {
        const d = docs.find((x) => x.id === id);
        if (!d) return;
        activeDocId = d.id;
        resetPickedFile();
        document.getElementById('nv-corg-dm-id').textContent = d.id;
        document.getElementById('nv-corg-doc-title').textContent = d.title;
        const st = document.getElementById('nv-corg-dm-status');
        st.textContent = d.status;
        st.className = `nv-pill ${d.status === 'Verified' ? 'is-good' : 'is-warn'}`;
        document.getElementById('nv-corg-dm-ref').textContent = d.ref;
        document.getElementById('nv-corg-dm-issuer').textContent = d.issuer;
        document.getElementById('nv-corg-dm-file').textContent = d.filename;
        document.getElementById('nv-corg-dm-date').textContent = `${d.size} · ${d.date}`;
        document.getElementById('nv-corg-dm-hash').textContent = d.hash;
        document.getElementById('nv-corg-dm-note').textContent = d.note;
        document.getElementById('nv-corg-dm-repnote').value = '';
        docModal.hidden = false;
    }

    fileInp.addEventListener('change', () => applyPickedFile(fileInp.files[0]));
    document.getElementById('nv-corg-file-clear').addEventListener('click', resetPickedFile);
    ['dragenter', 'dragover'].forEach((ev) => dropZone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropZone.classList.add('is-drag');
    }));
    ['dragleave', 'drop'].forEach((ev) => dropZone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropZone.classList.remove('is-drag');
    }));
    dropZone.addEventListener('drop', (e) => {
        if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
            applyPickedFile(e.dataTransfer.files[0]);
        }
    });

    document.getElementById('nv-corg-dm-dl').addEventListener('click', () => {
        const d = docs.find((x) => x.id === activeDocId);
        if (!d) return;
        const txt = [
            `NESVRA Corporate KYB Document Summary`,
            `Entity: ${profile.legal} (${profile.reg_no})`,
            `Document: ${d.title}`,
            `Reference: ${d.ref}`,
            `Issuer: ${d.issuer}`,
            `File: ${d.filename} (${d.size})`,
            `Status: ${d.status} (${d.date})`,
            `Fingerprint: ${d.hash}`,
            `Note: ${d.note}`,
        ].join('\n');
        const blob = new Blob([txt], { type: 'text/plain;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${d.id.toLowerCase()}-summary.txt`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        toast(`Downloaded summary for ${d.title}.`);
    });

    document.getElementById('nv-corg-doc-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const d = docs.find((x) => x.id === activeDocId);
        if (!d || !pickedFile) {
            const err = document.getElementById('nv-corg-dm-err');
            err.textContent = 'Select a replacement file before uploading.';
            err.hidden = false;
            return;
        }
        const repNote = document.getElementById('nv-corg-dm-repnote').value.trim();
        d.filename = pickedFile.name;
        d.size = fmtSize(pickedFile.size);
        d.date = nowDate();
        d.status = 'Under review';
        d.hash = `sha256:${Math.random().toString(16).slice(2, 6)}...${Math.random().toString(16).slice(2, 6)}`;
        d.note = repNote || `Replacement uploaded on ${d.date}. Awaiting compliance team verification.`;
        window.nvCorpApi?.dispatch('organisation.upload_kyb', {
            id: d.id,
            title: d.title,
            filename: d.filename,
            size: d.size,
            date: d.date,
            status: d.status,
            hash: d.hash,
            note: d.note,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        renderDocs();
        docModal.hidden = true;
        toast(`${d.title} replaced and submitted for review.`);
    });

    // ---- Locations Table & Modal ----
    const locModal = document.getElementById('nv-corg-loc-modal');
    const rmModal  = document.getElementById('nv-corg-rm-modal');
    let editLocId = null;
    let rmLocId = null;

    function renderLocations() {
        const q = document.getElementById('nv-corg-loc-q').value.trim().toLowerCase();
        const rows = locations.filter((l) => !q || `${l.name} ${l.address} ${l.city} ${l.country} ${l.postal}`.toLowerCase().includes(q));
        const tbody = document.getElementById('nv-corg-loc-tbody');
        const wrap  = document.getElementById('nv-corg-loc-wrap');
        const empty = document.getElementById('nv-corg-loc-empty');

        if (rows.length === 0) {
            tbody.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            document.getElementById('nv-corg-loc-empty-msg').textContent = locations.length === 0
                ? 'No office locations have been added yet.'
                : 'No office location matches your current search.';
            document.getElementById('nv-corg-loc-reset').hidden = locations.length === 0;
            updateKpis();
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;
        tbody.innerHTML = rows.map((l) => {
            const stTone = l.status === 'Active' ? 'is-good' : 'is-warn';
            return `<tr>
                <td data-label="Location">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <strong>${esc(l.name)}</strong>
                        ${l.primary ? '<span class="nv-pill is-info">Primary</span>' : ''}
                    </div>
                    <div class="nv-muted" style="font-size:12px;margin-top:2px">${esc(l.address)}${l.postal ? ', ' + esc(l.postal) : ''}</div>
                </td>
                <td data-label="City / Country">${esc(l.city)}, ${esc(l.country)}</td>
                <td data-label="Staff" class="is-num">${l.staff}</td>
                <td data-label="Status"><span class="nv-pill ${stTone}">${esc(l.status)}</span></td>
                <td data-label="Actions" class="is-num">
                    <div class="nv-corg-acts">
                        ${!l.primary ? `<button type="button" class="nv-btn-ghost" data-corg-loc-primary="${esc(l.id)}" style="height:30px;padding:0 10px;font-size:12px">Set primary</button>` : ''}
                        <button type="button" class="nv-btn-ghost" data-corg-loc-edit="${esc(l.id)}" style="height:30px;padding:0 10px;font-size:12px">Edit</button>
                        <button type="button" class="nv-btn-ghost nv-corg-btn-danger" data-corg-loc-rm="${esc(l.id)}" style="height:30px;padding:0 10px;font-size:12px">Remove</button>
                    </div>
                </td>
            </tr>`;
        }).join('');
        updateKpis();
    }

    document.getElementById('nv-corg-loc-q').addEventListener('input', renderLocations);
    document.getElementById('nv-corg-loc-reset').addEventListener('click', () => {
        document.getElementById('nv-corg-loc-q').value = '';
        renderLocations();
    });

    function clearLocErrs() {
        ['name', 'addr', 'city', 'country', 'staff'].forEach((k) => {
            document.getElementById(`nv-corg-l-${k}`).classList.remove('nv-corg-invalid');
            const err = document.getElementById(`nv-corg-le-${k}`);
            err.hidden = true;
            err.textContent = '';
        });
    }

    function openLocModal(loc = null) {
        clearLocErrs();
        if (loc) {
            editLocId = loc.id;
            document.getElementById('nv-corg-lm-kicker').textContent = loc.id;
            document.getElementById('nv-corg-loc-title').textContent = 'Edit office location';
            document.getElementById('nv-corg-lm-submit').textContent = 'Save changes';
            document.getElementById('nv-corg-l-name').value = loc.name;
            document.getElementById('nv-corg-l-addr').value = loc.address;
            document.getElementById('nv-corg-l-city').value = loc.city;
            document.getElementById('nv-corg-l-country').value = loc.country;
            document.getElementById('nv-corg-l-postal').value = loc.postal || '';
            document.getElementById('nv-corg-l-staff').value = String(loc.staff);
            document.getElementById('nv-corg-l-status').value = loc.status;
            document.getElementById('nv-corg-l-primary').checked = !!loc.primary;
            document.getElementById('nv-corg-l-primary').disabled = !!loc.primary && locations.length === 1;
        } else {
            editLocId = null;
            document.getElementById('nv-corg-loc-form').reset();
            document.getElementById('nv-corg-lm-kicker').textContent = 'NEW LOCATION';
            document.getElementById('nv-corg-loc-title').textContent = 'Add office location';
            document.getElementById('nv-corg-lm-submit').textContent = 'Add location';
            document.getElementById('nv-corg-l-staff').value = '10';
            document.getElementById('nv-corg-l-primary').checked = locations.length === 0;
            document.getElementById('nv-corg-l-primary').disabled = false;
        }
        locModal.hidden = false;
        document.getElementById('nv-corg-l-name').focus();
    }

    document.getElementById('nv-corg-loc-add').addEventListener('click', () => openLocModal(null));

    document.getElementById('nv-corg-loc-form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearLocErrs();
        const name    = document.getElementById('nv-corg-l-name').value.trim();
        const address = document.getElementById('nv-corg-l-addr').value.trim();
        const city    = document.getElementById('nv-corg-l-city').value.trim();
        const country = document.getElementById('nv-corg-l-country').value.trim();
        const postal  = document.getElementById('nv-corg-l-postal').value.trim();
        const staff   = Number(document.getElementById('nv-corg-l-staff').value);
        const status  = document.getElementById('nv-corg-l-status').value;
        const primary = document.getElementById('nv-corg-l-primary').checked;

        let firstBad = null;
        const bad = (k, msg) => {
            const inp = document.getElementById(`nv-corg-l-${k}`);
            const err = document.getElementById(`nv-corg-le-${k}`);
            inp.classList.add('nv-corg-invalid');
            err.textContent = msg;
            err.hidden = false;
            if (!firstBad) firstBad = inp;
        };
        if (!name) bad('name', 'Location name is required.');
        if (!address) bad('addr', 'Street address is required.');
        if (!city) bad('city', 'City is required.');
        if (!country) bad('country', 'Country is required.');
        if (!Number.isInteger(staff) || staff < 0) bad('staff', 'Enter 0 or more.');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted location fields.', 'bad');
            return;
        }

        if (primary) locations.forEach((l) => { l.primary = false; });

        if (editLocId) {
            const target = locations.find((x) => x.id === editLocId);
            if (target) {
                Object.assign(target, { name, address, city, country, postal, staff, status, primary: primary || target.primary });
                if (!locations.some((x) => x.primary)) target.primary = true;
                window.nvCorpApi?.dispatch('organisation.save_location', { mode: 'update', ...target }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
                toast(`${name} updated.`);
            }
        } else {
            const maxN = locations.reduce((mx, l) => {
                const m = /^LOC-(\d+)$/.exec(l.id);
                return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
            }, 0);
            const newLoc = {
                id: `LOC-${String(maxN + 1).padStart(2, '0')}`,
                name, address, city, country, postal, staff, status,
                primary: primary || locations.length === 0,
            };
            locations.push(newLoc);
            window.nvCorpApi?.dispatch('organisation.save_location', { mode: 'create', ...newLoc }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            toast(`${name} added to office locations.`);
        }
        locModal.hidden = true;
        renderLocations();
    });

    document.getElementById('nv-corg-rm-confirm').addEventListener('click', () => {
        const idx = locations.findIndex((x) => x.id === rmLocId);
        if (idx === -1) { rmModal.hidden = true; return; }
        const [removed] = locations.splice(idx, 1);
        if (removed.primary && locations.length > 0) locations[0].primary = true;
        window.nvCorpApi?.dispatch('organisation.remove_location', {
            id: removed.id,
            name: removed.name,
            promoted_primary_id: (removed.primary && locations.length > 0) ? locations[0].id : null,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        rmModal.hidden = true;
        rmLocId = null;
        renderLocations();
        toast(`${removed.name} removed.`);
    });

    // Global click delegation for page buttons
    document.getElementById('nv-corg-page').addEventListener('click', (e) => {
        const docBtn = e.target.closest('[data-corg-doc]');
        if (docBtn) { openDocModal(docBtn.dataset.corgDoc); return; }

        const editBtn = e.target.closest('[data-corg-loc-edit]');
        if (editBtn) {
            const loc = locations.find((x) => x.id === editBtn.dataset.corgLocEdit);
            if (loc) openLocModal(loc);
            return;
        }

        const priBtn = e.target.closest('[data-corg-loc-primary]');
        if (priBtn) {
            const loc = locations.find((x) => x.id === priBtn.dataset.corgLocPrimary);
            if (!loc) return;
            locations.forEach((l) => { l.primary = (l.id === loc.id); });
            window.nvCorpApi?.dispatch('organisation.set_primary_location', { id: loc.id, name: loc.name }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            renderLocations();
            toast(`${loc.name} is now the primary headquarters.`);
            return;
        }

        const rmBtn = e.target.closest('[data-corg-loc-rm]');
        if (rmBtn) {
            const loc = locations.find((x) => x.id === rmBtn.dataset.corgLocRm);
            if (!loc) return;
            if (locations.length <= 1) {
                toast('At least one office location must remain on the account.', 'warn');
                return;
            }
            rmLocId = loc.id;
            document.getElementById('nv-corg-rm-msg').textContent = loc.primary
                ? `"${loc.name}" is your primary location. Removing it will automatically promote another active office as primary.`
                : `Are you sure you want to remove "${loc.name}" (${loc.city}, ${loc.country}) from your office directory?`;
            rmModal.hidden = false;
        }
    });

    // Modal closing
    document.querySelectorAll('[data-corg-close]').forEach((el) => el.addEventListener('click', () => {
        const w = el.dataset.corgClose;
        if (w === 'doc') docModal.hidden = true;
        if (w === 'loc') locModal.hidden = true;
        if (w === 'rm')  rmModal.hidden = true;
    }));
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (!rmModal.hidden) rmModal.hidden = true;
        else if (!locModal.hidden) locModal.hidden = true;
        else if (!docModal.hidden) docModal.hidden = true;
    });

    // ---- Billing Details Form ----
    const billRead = () => ({
        billing_email: document.getElementById('nv-corg-b-email').value.trim(),
        tax_id: document.getElementById('nv-corg-b-tax').value.trim(),
        legal_address: document.getElementById('nv-corg-b-addr').value.trim(),
        currency: document.getElementById('nv-corg-b-cur').value,
        terms: document.getElementById('nv-corg-b-terms').value,
        po_required: document.getElementById('nv-corg-b-po').checked,
    });
    function syncBillDirty() {
        document.getElementById('nv-corg-bill-dirty').hidden = JSON.stringify(billRead()) === JSON.stringify(billing);
    }
    ['email', 'tax', 'addr', 'cur', 'terms', 'po'].forEach((k) => {
        const el = document.getElementById(`nv-corg-b-${k}`);
        el.addEventListener('input', syncBillDirty);
        el.addEventListener('change', syncBillDirty);
    });
    document.getElementById('nv-corg-bill-form').addEventListener('submit', (e) => {
        e.preventDefault();
        ['email', 'tax', 'addr'].forEach((k) => {
            document.getElementById(`nv-corg-b-${k}`).classList.remove('nv-corg-invalid');
            document.getElementById(`nv-corg-be-${k}`).hidden = true;
        });
        const cur = billRead();
        let firstBad = null;
        const bad = (k, msg) => {
            const inp = document.getElementById(`nv-corg-b-${k}`);
            const err = document.getElementById(`nv-corg-be-${k}`);
            inp.classList.add('nv-corg-invalid');
            err.textContent = msg;
            err.hidden = false;
            if (!firstBad) firstBad = inp;
        };
        if (!cur.billing_email || !isValidEmail(cur.billing_email)) bad('email', 'Enter a valid billing email address.');
        if (!cur.tax_id) bad('tax', 'Tax or VAT ID is required.');
        if (!cur.legal_address) bad('addr', 'Legal billing address is required.');

        if (firstBad) {
            firstBad.focus();
            toast('Please review the highlighted billing fields.', 'bad');
            return;
        }
        billing = cur;
        window.nvCorpApi?.dispatch('organisation.save_billing', { ...billing }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        syncBillDirty();
        document.getElementById('nv-corg-bill-saved').textContent = `Saved on ${nowDate()} (${billing.currency} · ${billing.terms})`;
        toast('Tax and billing details saved.');
    });

    // ---- Policy & Approvals Form ----
    const polRead = () => ({
        single_approval_usd: Number(document.getElementById('nv-corg-p-single').value || 0),
        dual_approval_usd:   Number(document.getElementById('nv-corg-p-dual').value || 0),
        req_single:          document.getElementById('nv-corg-t-single').checked,
        req_dual:            document.getElementById('nv-corg-t-dual').checked,
        req_po_bulk:         document.getElementById('nv-corg-t-po').checked,
        block_over_budget:   document.getElementById('nv-corg-t-block').checked,
        verified_emails:     document.getElementById('nv-corg-t-emails').checked,
        notify_failed_batch: document.getElementById('nv-corg-t-notify').checked,
    });
    const polWrite = (p) => {
        document.getElementById('nv-corg-p-single').value = Number(p.single_approval_usd).toFixed(2);
        document.getElementById('nv-corg-p-dual').value   = Number(p.dual_approval_usd).toFixed(2);
        document.getElementById('nv-corg-t-single').checked = !!p.req_single;
        document.getElementById('nv-corg-t-dual').checked   = !!p.req_dual;
        document.getElementById('nv-corg-t-po').checked     = !!p.req_po_bulk;
        document.getElementById('nv-corg-t-block').checked  = !!p.block_over_budget;
        document.getElementById('nv-corg-t-emails').checked = !!p.verified_emails;
        document.getElementById('nv-corg-t-notify').checked = !!p.notify_failed_batch;
        updatePolicyPreview();
    };
    function updatePolicyPreview() {
        const cur = polRead();
        const s = Math.max(0, Number.isFinite(cur.single_approval_usd) ? cur.single_approval_usd : 0);
        const d = Math.max(0, Number.isFinite(cur.dual_approval_usd) ? cur.dual_approval_usd : 0);
        document.getElementById('nv-corg-p-single-eq').textContent = fmtLocal(s);
        document.getElementById('nv-corg-p-dual-eq').textContent   = fmtLocal(d);
        document.getElementById('nv-corg-tier1-val').textContent = `Under ${fmtLocal(s)}`;
        document.getElementById('nv-corg-tier2-val').textContent = `${fmtLocal(s)} to ${fmtLocal(d)}`;
        document.getElementById('nv-corg-tier3-val').textContent = `Above ${fmtLocal(d)}`;
        document.getElementById('nv-corg-pol-dirty').hidden = JSON.stringify(cur) === JSON.stringify(policy);
    }

    ['nv-corg-p-single', 'nv-corg-p-dual', 'nv-corg-t-single', 'nv-corg-t-dual', 'nv-corg-t-po', 'nv-corg-t-block', 'nv-corg-t-emails', 'nv-corg-t-notify'].forEach((id) => {
        const el = document.getElementById(id);
        el.addEventListener('input', updatePolicyPreview);
        el.addEventListener('change', updatePolicyPreview);
    });

    document.getElementById('nv-corg-pol-reset').addEventListener('click', () => {
        polWrite(defaultPolicy);
        policy = { ...defaultPolicy };
        ['single', 'dual'].forEach((k) => {
            document.getElementById(`nv-corg-p-${k}`).classList.remove('nv-corg-invalid');
            document.getElementById(`nv-corg-ple-${k}`).hidden = true;
        });
        updatePolicyPreview();
        updateKpis();
        toast('Policy settings reset to workspace defaults.');
    });

    document.getElementById('nv-corg-pol-form').addEventListener('submit', (e) => {
        e.preventDefault();
        ['single', 'dual'].forEach((k) => {
            document.getElementById(`nv-corg-p-${k}`).classList.remove('nv-corg-invalid');
            document.getElementById(`nv-corg-ple-${k}`).hidden = true;
        });
        const cur = polRead();
        let badEl = null;
        if (!Number.isFinite(cur.single_approval_usd) || cur.single_approval_usd < 0) {
            const inp = document.getElementById('nv-corg-p-single');
            const err = document.getElementById('nv-corg-ple-single');
            inp.classList.add('nv-corg-invalid');
            err.textContent = 'Enter a non-negative USD threshold.';
            err.hidden = false;
            badEl = inp;
        }
        if (!Number.isFinite(cur.dual_approval_usd) || cur.dual_approval_usd <= cur.single_approval_usd) {
            const inp = document.getElementById('nv-corg-p-dual');
            const err = document.getElementById('nv-corg-ple-dual');
            inp.classList.add('nv-corg-invalid');
            err.textContent = 'Dual approval threshold must be greater than the single threshold.';
            err.hidden = false;
            if (!badEl) badEl = inp;
        }
        if (badEl) {
            badEl.focus();
            toast('Please fix the approval threshold validation errors.', 'bad');
            return;
        }
        policy = cur;
        window.nvCorpApi?.dispatch('organisation.save_policy', { ...policy }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        updatePolicyPreview();
        updateKpis();
        document.getElementById('nv-corg-pol-saved').textContent = `Policy saved: ${nowDate()}`;
        toast('Approval policy and governance controls saved.');
    });

    // ---- Terms Actions ----
    document.getElementById('nv-corg-terms-print').addEventListener('click', () => window.print());

    document.getElementById('nv-corg-terms-copy').addEventListener('click', async () => {
        const url = new URL(window.location.href);
        url.searchParams.set('page', 'organisation');
        url.searchParams.set('tab', 'terms');
        const link = url.toString();
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(link);
            } else {
                const ta = document.createElement('textarea');
                ta.value = link;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            toast('Terms summary link copied to clipboard.');
        } catch {
            toast('Unable to copy link automatically. Copy it from the address bar.', 'warn');
        }
    });

    document.getElementById('nv-corg-terms-dl').addEventListener('click', () => {
        const sections = Array.from(document.querySelectorAll('#nv-corg-terms-doc .nv-corg-terms-sec')).map((sec) => {
            const heading = sec.querySelector('h3') ? sec.querySelector('h3').innerText.replace(/\s+/g, ' ').trim() : '';
            const para = sec.querySelector('p') ? sec.querySelector('p').innerText.trim() : '';
            const items = Array.from(sec.querySelectorAll('li')).map((li) => '- ' + li.innerText.trim()).join('\n');
            return `${heading}\n${para}\n${items}`;
        }).join('\n\n');

        const content = [
            `NESVRA Corporate Master Terms & Service Summary (Version v2.4)`,
            `Entity: ${profile.legal} (${profile.reg_no})`,
            `Effective Date: October 1, 2026`,
            `Accepted By: ${profile.owner_name} on Oct 12, 2026 (Ref: MSA-NST-2026-04)`,
            ``,
            sections,
        ].join('\n');

        const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'nesvra-corporate-terms-v2.4.txt';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        toast('Corporate terms summary downloaded.');
    });

    // ---- Initial Render ----
    renderDocs();
    renderLocations();
    updatePolicyPreview();
    const initAct = document.querySelector('#nv-corg-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
