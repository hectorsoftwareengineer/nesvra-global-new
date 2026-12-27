<?php

declare(strict_types=1);
/**
 * Account & Profile Settings (app/dashboard/pages/account.php)
 * Tostra-inspired settings workspace (.setcard, .profhead, .row-set, .nv-tabs)
 * across 5 tabs: Profile, Preferences, Payment methods, Verification, Data & closure.
 */

$nvAccountTabs = [
    'profile'         => 'Profile',
    'preferences'     => 'Preferences',
    'payment-methods' => 'Payment methods',
    'verification'    => 'Verification',
    'closure'         => 'Data & closure',
];

$rawPage = strtolower(trim((string) ($_GET['page'] ?? ($requestedSlug ?? 'account'))));
$rawTabParam = strtolower(trim((string) ($_GET['tab'] ?? '')));
$focusNotificationsPref = ($rawPage === 'notifications-pref' || $rawTabParam === 'notifications' || $rawTabParam === 'notifications-pref');
if ($focusNotificationsPref) {
    $activeTab = 'preferences';
} elseif ($rawPage === 'payment-methods' || $rawTabParam === 'payment-methods') {
    $activeTab = 'payment-methods';
} else {
    $rawTab = $rawTabParam !== '' ? $rawTabParam : (string) ($nvAccountAlias[$rawPage] ?? 'profile');
    $activeTab = array_key_exists($rawTab, $nvAccountTabs) ? $rawTab : 'profile';
}

$requestedCurrencyParam = strtoupper(trim((string) ($_GET['currency'] ?? '')));
if ($requestedCurrencyParam !== '' && isset($nvCurrencies[$requestedCurrencyParam])) {
    $nvActiveCur = $requestedCurrencyParam;
    $nvCurMeta = $nvCurrencies[$nvActiveCur];
}

$defaultProfile = [
    'firstName' => 'Ada',
    'lastName'  => 'Okafor',
    'email'     => 'ada.okafor@nesvra.example',
    'phone'     => '+234 803 551 0912',
    'dob'       => '1990-04-12',
    'country'   => 'NG',
    'address'   => '12 Adeola Odeku Street, Victoria Island, Lagos',
];

$defaultPaymentMethods = [
    [
        'id'        => 'pm-visa-4417',
        'kind'      => 'Card',
        'title'     => 'Visa ending 4417',
        'meta'      => 'Expires 08/28 · Debit card',
        'isDefault' => true,
    ],
    [
        'id'        => 'pm-mc-2208',
        'kind'      => 'Card',
        'title'     => 'Mastercard ending 2208',
        'meta'      => 'Expires 11/27 · Virtual USD',
        'isDefault' => false,
    ],
    [
        'id'        => 'pm-gtb-9012',
        'kind'      => 'Bank',
        'title'     => 'GTBank ending 9012',
        'meta'      => 'NGN Payout · Checking',
        'isDefault' => false,
    ],
    [
        'id'        => 'pm-momo-5531',
        'kind'      => 'Mobile money',
        'title'     => 'MTN MoMo ending 5531',
        'meta'      => 'Instant mobile wallet',
        'isDefault' => false,
    ],
];
?>

<style>
.nv-acc-wrap {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.setcard {
    background: var(--nv-card);
    border-radius: var(--nv-radius);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    padding: 22px;
}
.setcard + .setcard {
    margin-top: 16px;
}
.setcard__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.setcard__head h2,
.setcard__head h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}
.setcard__head p {
    margin: 3px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.setcard--danger {
    box-shadow: inset 0 0 0 1px rgba(220, 38, 38, 0.28);
}
.profhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding-bottom: 18px;
    margin-bottom: 18px;
    border-bottom: 1px solid var(--nv-line);
}
.profhead__id {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.profhead__avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 0 0 2px var(--nv-card), 0 0 0 3px var(--nv-line-2);
    flex: none;
}
.profhead__name {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}
.profhead__meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 4px;
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-acc-grid2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 16px;
}
.nv-acc-span2 {
    grid-column: 1 / -1;
}
@media (max-width: 700px) {
    .nv-acc-grid2 {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-acc-span2 {
        grid-column: auto;
    }
}
.nv-acc-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.nv-acc-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-acc-input,
.nv-acc-select,
.nv-acc-textarea {
    width: 100%;
    height: 44px;
    padding: 0 13px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 13.5px/1.2 var(--nv-font);
    outline: 0;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.nv-acc-textarea {
    height: auto;
    min-height: 84px;
    padding: 10px 13px;
    line-height: 1.45;
    resize: vertical;
}
.nv-acc-input:focus,
.nv-acc-select:focus,
.nv-acc-textarea:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-acc-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--nv-line);
    flex-wrap: wrap;
}
.nv-acc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 40px;
    padding: 0 16px;
    border-radius: 11px;
    font: 600 13px/1 var(--nv-font);
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
}
.nv-acc-btn[hidden] {
    display: none;
}
.nv-table .nv-acc-btn,
.nv-table td.r {
    white-space: nowrap;
}
.nv-acc-btn--primary {
    background: var(--nv-accent);
    color: var(--nv-accent-ink);
}
.nv-acc-btn--primary:hover {
    background: var(--nv-accent-hi);
}
.nv-acc-btn--ghost {
    background: var(--nv-card-2);
    border-color: var(--nv-line);
    color: var(--nv-ink);
}
.nv-acc-btn--ghost:hover {
    border-color: var(--nv-line-2);
}
.nv-acc-btn--danger {
    background: var(--nv-bad);
    color: #ffffff;
}
.nv-acc-btn--danger:hover {
    opacity: 0.92;
}
.nv-acc-btn--danger:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}
.nv-acc-btn--sm {
    height: 32px;
    padding: 0 11px;
    border-radius: 9px;
    font-size: 12px;
}
.row-set {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 0;
    border-bottom: 1px solid var(--nv-line);
}
.row-set:first-of-type {
    padding-top: 4px;
}
.row-set:last-of-type {
    padding-bottom: 2px;
    border-bottom: 0;
}
.row-set__info {
    min-width: 0;
    flex: 1;
}
.row-set__title {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--nv-ink);
}
.row-set__desc {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}
.nv-switch {
    position: relative;
    display: inline-flex;
    align-items: center;
    width: 44px;
    height: 26px;
    flex: none;
    cursor: pointer;
}
.nv-switch input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.nv-switch__track {
    width: 100%;
    height: 100%;
    border-radius: 999px;
    background: var(--nv-line-2);
    transition: background-color 0.2s ease;
    position: relative;
}
.nv-switch__track::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    transition: transform 0.2s var(--nv-ease);
}
.nv-switch input:checked + .nv-switch__track {
    background: var(--nv-accent);
}
.nv-switch input:checked + .nv-switch__track::after {
    transform: translateX(18px);
}
.nv-switch input:focus-visible + .nv-switch__track {
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-cur-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-cur-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 36px;
    padding: 0 13px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.nv-cur-chip:hover {
    border-color: var(--nv-line-2);
}
.nv-cur-chip.is-active {
    background: var(--nv-ink);
    color: var(--nv-bg);
    border-color: var(--nv-ink);
}
.nv-cur-chip__sym {
    font-family: var(--nv-mono);
    opacity: 0.85;
}
.nv-fmt-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-top: 14px;
}
@media (max-width: 720px) {
    .nv-fmt-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}
.nv-fmt-box {
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-fmt-box small {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-fmt-box b {
    display: block;
    margin-top: 3px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-file-drop {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1.5px dashed var(--nv-line-2);
    background: var(--nv-card-2);
}
.nv-file-drop__meta {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.nv-file-drop__thumb {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid var(--nv-line);
    display: none;
    flex: none;
}
.nv-file-drop__thumb.is-visible {
    display: block;
}
.nv-file-drop__name {
    font-size: 13px;
    font-weight: 500;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-file-drop__hint {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-acc-err {
    margin: 8px 0 0;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--nv-bad);
}
.nv-acc-panel[hidden] {
    display: none;
}
.setcard--focus {
    box-shadow: inset 0 0 0 1.5px var(--nv-accent), 0 0 0 4px var(--nv-accent-soft);
    transition: box-shadow 0.28s ease;
}
</style>

<div class="nv-acc-wrap">
    <div class="nv-tabs" role="tablist" aria-label="Account settings sections">
        <?php foreach ($nvAccountTabs as $tabKey => $tabLabel): ?>
            <button
                type="button"
                role="tab"
                id="nv-acc-tab-<?= htmlspecialchars($tabKey, ENT_QUOTES, 'UTF-8') ?>"
                aria-controls="nv-acc-panel-<?= htmlspecialchars($tabKey, ENT_QUOTES, 'UTF-8') ?>"
                aria-selected="<?= $activeTab === $tabKey ? 'true' : 'false' ?>"
                data-acc-tab="<?= htmlspecialchars($tabKey, ENT_QUOTES, 'UTF-8') ?>"
            ><?= htmlspecialchars($tabLabel, ENT_QUOTES, 'UTF-8') ?></button>
        <?php endforeach; ?>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- 1. Profile -->
    <section
        class="nv-acc-panel"
        id="nv-acc-panel-profile"
        role="tabpanel"
        aria-labelledby="nv-acc-tab-profile"
        data-acc-panel="profile"
        <?= $activeTab === 'profile' ? '' : 'hidden' ?>
    >
        <div class="setcard">
            <div class="profhead">
                <div class="profhead__id">
                    <img src="assets/avatar-ada.jpg" alt="Ada Okafor" class="profhead__avatar">
                    <div>
                        <h2 class="profhead__name" id="nv-prof-fullname">Ada Okafor</h2>
                        <div class="profhead__meta">
                            <span id="nv-prof-email-sub">ada.okafor@nesvra.example</span>
                            <span class="nv-pill nv-pill--good">Level 1 Verified</span>
                        </div>
                    </div>
                </div>
                <a href="index.php?page=limits" class="nv-acc-btn nv-acc-btn--ghost nv-acc-btn--sm">View tier limits</a>
            </div>

            <form id="nv-profile-form" novalidate>
                <div class="nv-acc-grid2">
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-first">First name</label>
                        <input type="text" id="nv-pf-first" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['firstName'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-last">Last name</label>
                        <input type="text" id="nv-pf-last" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['lastName'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-email">Email</label>
                        <input type="email" id="nv-pf-email" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-phone">Phone</label>
                        <input type="tel" id="nv-pf-phone" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['phone'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-dob">Date of birth</label>
                        <input type="date" id="nv-pf-dob" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['dob'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pf-country-btn">Country</label>
                        <button type="button" id="nv-pf-country-btn" class="nv-cm-trigger">
                            <img src="../../assets/img/flags/ng.svg" alt="" class="nv-cm-flag" id="nv-pf-country-flag">
                            <span class="nv-cm-trigger__name" id="nv-pf-country-name">Nigeria</span>
                            <span class="nv-cm-trigger__dial" id="nv-pf-country-dial">+234</span>
                        </button>
                        <input type="hidden" id="nv-pf-country" value="NG">
                    </div>
                    <div class="nv-acc-field nv-acc-span2">
                        <label class="nv-acc-label" for="nv-pf-address">Residential address</label>
                        <input type="text" id="nv-pf-address" class="nv-acc-input" value="<?= htmlspecialchars($defaultProfile['address'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <p class="nv-acc-err" id="nv-pf-err" hidden></p>
                <div class="nv-acc-actions">
                    <button type="submit" class="nv-acc-btn nv-acc-btn--primary">Save profile</button>
                </div>
            </form>
        </div>
    </section>

    <!-- 2. Preferences -->
    <section
        class="nv-acc-panel"
        id="nv-acc-panel-preferences"
        role="tabpanel"
        aria-labelledby="nv-acc-tab-preferences"
        data-acc-panel="preferences"
        <?= $activeTab === 'preferences' ? '' : 'hidden' ?>
    >
        <div class="setcard">
            <div class="setcard__head">
                <div>
                    <h2>Region &amp; display</h2>
                    <p>Choose your interface language, local display currency, and formatting defaults.</p>
                </div>
                <span class="nv-pill nv-pill--accent">Active: <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Language</span>
                    <span class="row-set__desc">Interface language for menus, receipts, and notifications.</span>
                </div>
                <select id="nv-pref-lang" class="nv-acc-select" style="width:auto;min-width:170px">
                    <option value="English">English</option>
                    <option value="French">French</option>
                    <option value="Spanish">Spanish</option>
                    <option value="Portuguese">Portuguese</option>
                </select>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Display currency</span>
                    <span class="row-set__desc">Local currency used to display balances and catalogue prices.</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:flex-end">
                    <span class="nv-pill nv-pill--plain" id="nv-pref-rate-pill" style="font-family:var(--nv-mono)">
                        1 USD = <?= htmlspecialchars($nvCurMeta['symbol'] . number_format((float) $nvCurMeta['rate'], (int) $nvCurMeta['decimals']) . ' ' . $nvActiveCur, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <select id="nv-pref-currency" class="nv-acc-select" style="width:auto;min-width:220px" aria-label="Display currency">
                        <?php foreach ($nvCurrencies as $code => $meta): ?>
                            <option
                                value="<?= htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $nvActiveCur === $code ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars((string) $code . ' (' . trim((string) $meta['symbol']) . ') - ' . (string) $meta['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Formatting defaults</span>
                    <span class="row-set__desc">Timezone · Date format · Number format</span>
                </div>
                <span style="font-size:12.5px;font-weight:600;color:var(--nv-ink-2);text-align:right">Africa/Lagos (WAT, UTC+01:00) · 24 Dec 2026 · 1,234.56</span>
            </div>
        </div>

        <div class="setcard" id="nv-acc-notifications-card" tabindex="-1">
            <div class="setcard__head">
                <div>
                    <h3>Notifications &amp; privacy</h3>
                    <p>Control how NESVRA contacts you and how personalisation data is used.</p>
                </div>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Order confirmations by email</span>
                    <span class="row-set__desc">Receive receipts, PINs, and voucher codes in your inbox after checkout.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="orderEmails" checked>
                    <span class="nv-switch__track"></span>
                </label>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Delivery push alerts</span>
                    <span class="row-set__desc">Instant browser alerts when eSIMs, airtime, or bill payments settle.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="deliveryPush" checked>
                    <span class="nv-switch__track"></span>
                </label>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Wallet &amp; security alerts</span>
                    <span class="row-set__desc">Immediate notices for deposits, transfers, and new device sign-ins.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="walletSecurity" checked>
                    <span class="nv-switch__track"></span>
                </label>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Marketing emails</span>
                    <span class="row-set__desc">Seasonal offers, cashback campaigns, and new corridor announcements.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="marketingEmails">
                    <span class="nv-switch__track"></span>
                </label>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Personalised recommendations</span>
                    <span class="row-set__desc">Tailor marketplace gift cards and data bundles based on your activity.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="personalisedRecs" checked>
                    <span class="nv-switch__track"></span>
                </label>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Analytics cookies</span>
                    <span class="row-set__desc">Help improve dashboard speed and reliability with anonymised diagnostics.</span>
                </div>
                <label class="nv-switch">
                    <input type="checkbox" data-pref-toggle="analyticsCookies">
                    <span class="nv-switch__track"></span>
                </label>
            </div>
        </div>
    </section>

    <!-- 3. Payment methods -->
    <section
        class="nv-acc-panel"
        id="nv-acc-panel-payment-methods"
        role="tabpanel"
        aria-labelledby="nv-acc-tab-payment-methods"
        data-acc-panel="payment-methods"
        <?= $activeTab === 'payment-methods' ? '' : 'hidden' ?>
    >
        <div class="nv-card nv-card--flush">
            <div class="nv-chead" style="padding-bottom:16px">
                <div class="nv-chead__text">
                    <h2>Saved cards &amp; payout accounts</h2>
                    <p>Manage funding cards, bank accounts, and mobile money wallets used for checkout and withdrawals.</p>
                </div>
                <button type="button" class="nv-acc-btn nv-acc-btn--primary" id="nv-pm-open-modal">+ Add payment method</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table" aria-label="Saved payment methods">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="r">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-pm-tbody"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 4. Verification -->
    <section
        class="nv-acc-panel"
        id="nv-acc-panel-verification"
        role="tabpanel"
        aria-labelledby="nv-acc-tab-verification"
        data-acc-panel="verification"
        <?= $activeTab === 'verification' ? '' : 'hidden' ?>
    >
        <div class="setcard">
            <div class="setcard__head">
                <div>
                    <h2>Verification checklist</h2>
                    <p>Complete identity verification to unlock Level 2 limits and higher withdrawal caps.</p>
                </div>
                <span class="nv-pill nv-pill--warn" id="nv-kyc-overall-pill">Level 1 Verified</span>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Email verified</span>
                    <span class="row-set__desc">ada.okafor@nesvra.example confirmed via verification link.</span>
                </div>
                <span class="nv-pill nv-pill--good">Verified</span>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Phone verified</span>
                    <span class="row-set__desc">+234 803 551 0912 confirmed via SMS one-time code.</span>
                </div>
                <span class="nv-pill nv-pill--good">Verified</span>
            </div>
            <div class="row-set">
                <div class="row-set__info">
                    <span class="row-set__title">Identity document</span>
                    <span class="row-set__desc" id="nv-kyc-doc-desc">Government-issued ID and liveness selfie for Level 2 upgrade.</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:flex-end">
                    <span class="nv-pill nv-pill--plain" id="nv-kyc-doc-pill">Not submitted</span>
                    <a href="index.php?page=verify" class="nv-acc-btn nv-acc-btn--primary nv-acc-btn--sm" id="nv-kyc-start-btn">Verify identity</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Data & closure -->
    <section
        class="nv-acc-panel"
        id="nv-acc-panel-closure"
        role="tabpanel"
        aria-labelledby="nv-acc-tab-closure"
        data-acc-panel="closure"
        <?= $activeTab === 'closure' ? '' : 'hidden' ?>
    >
        <div class="setcard">
            <div class="setcard__head">
                <div>
                    <h2>Export account data</h2>
                    <p>Download a JSON summary of your profile details, notification preferences, and verification state.</p>
                </div>
                <button type="button" class="nv-acc-btn nv-acc-btn--ghost" id="nv-export-btn">Export JSON</button>
            </div>
        </div>

        <div class="setcard setcard--danger">
            <div class="setcard__head">
                <div>
                    <h3 style="color:var(--nv-bad)">Close account</h3>
                    <p>Closing your NESVRA account permanently disables wallet transfers, virtual cards, and saved payment methods. Make sure your balance is withdrawn first.</p>
                </div>
            </div>

            <div class="row-set" id="nv-close-intro">
                <div class="row-set__info">
                    <span class="row-set__title">Permanent account closure</span>
                    <span class="row-set__desc">Request permanent deletion of your profile, cards, and saved payment methods.</span>
                </div>
                <button type="button" class="nv-acc-btn nv-acc-btn--danger" id="nv-close-start-btn">Close account</button>
            </div>

            <form id="nv-close-form" hidden novalidate>
                <div class="nv-acc-grid2">
                    <div class="nv-acc-field nv-acc-span2">
                        <label class="nv-acc-label" for="nv-close-reason">Why are you closing your account?</label>
                        <select id="nv-close-reason" class="nv-acc-select">
                            <option value="">Select a reason</option>
                            <option value="Fees or rates">Fees or rates</option>
                            <option value="I have another account">I have another account</option>
                            <option value="Missing a feature or country">Missing a feature or country</option>
                            <option value="Privacy concerns">Privacy concerns</option>
                            <option value="Taking a break">Taking a break</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="nv-acc-field nv-acc-span2">
                        <label class="nv-acc-label" for="nv-close-feedback">Additional feedback (optional)</label>
                        <textarea id="nv-close-feedback" class="nv-acc-textarea" rows="3" placeholder="Tell us what we could have done better..."></textarea>
                    </div>
                    <div class="nv-acc-field" style="max-width:340px">
                        <label class="nv-acc-label" for="nv-close-confirm">Type <strong>CLOSE</strong> in capitals to confirm</label>
                        <input type="text" id="nv-close-confirm" class="nv-acc-input" placeholder="CLOSE" autocomplete="off">
                    </div>
                </div>
                <p class="nv-acc-err" id="nv-close-err" hidden></p>
                <div class="nv-acc-actions" style="justify-content:flex-start">
                    <button type="submit" class="nv-acc-btn nv-acc-btn--danger" id="nv-close-submit" disabled>Confirm closure</button>
                    <button type="button" class="nv-acc-btn nv-acc-btn--ghost" id="nv-close-cancel-btn">Cancel</button>
                </div>
            </form>

            <div id="nv-close-thanks" hidden style="padding:14px 16px;border-radius:12px;border:1px solid var(--nv-line);background:var(--nv-card-2)">
                <h4 style="margin:0 0 4px;font-size:15px;font-weight:700;color:var(--nv-ink)">Thank you for your feedback</h4>
                <p style="margin:0;font-size:13px;color:var(--nv-muted);line-height:1.5">Your account closure request has been logged. Our team will process your request and send a final confirmation to your registered email address.</p>
            </div>
        </div>
    </section>
</div>

<!-- Add Payment Method Modal -->
<div class="nv-qmodal" id="nv-pm-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-pmm-title" style="max-width:440px">
        <button type="button" class="nv-qmodal__close" id="nv-pmm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <h2 id="nv-pmm-title" style="margin:0 0 4px">Add payment method</h2>
            <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Save a card, bank account, or mobile money wallet.</p>

            <form id="nv-pm-add-form" novalidate>
                <div class="nv-acc-field" style="margin-bottom:12px">
                    <label class="nv-acc-label" for="nv-pmm-kind">Method type</label>
                    <select id="nv-pmm-kind" class="nv-acc-select">
                        <option value="Card">Card</option>
                        <option value="Bank">Bank account</option>
                        <option value="Mobile money">Mobile money</option>
                    </select>
                </div>
                <div class="nv-acc-field" style="margin-bottom:12px">
                    <label class="nv-acc-label" for="nv-pmm-provider">Provider or bank name</label>
                    <input type="text" id="nv-pmm-provider" class="nv-acc-input" placeholder="e.g. Visa, Access Bank, Airtel Money" required>
                </div>
                <div class="nv-acc-grid2" style="margin-bottom:12px">
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pmm-last4">Last 4 digits</label>
                        <input type="text" id="nv-pmm-last4" class="nv-acc-input" maxlength="4" inputmode="numeric" placeholder="4821" required>
                    </div>
                    <div class="nv-acc-field">
                        <label class="nv-acc-label" for="nv-pmm-note">Details</label>
                        <input type="text" id="nv-pmm-note" class="nv-acc-input" placeholder="e.g. Expires 09/29">
                    </div>
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--nv-ink-2);cursor:pointer;margin-bottom:8px">
                    <input type="checkbox" id="nv-pmm-default">
                    <span>Set as default payment method</span>
                </label>
                <p class="nv-acc-err" id="nv-pmm-err" hidden></p>
                <div style="display:flex;gap:10px;margin-top:16px">
                    <button type="button" class="nv-acc-btn nv-acc-btn--ghost" id="nv-pmm-cancel" style="flex:1">Cancel</button>
                    <button type="submit" class="nv-acc-btn nv-acc-btn--primary" style="flex:1.4">Save method</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="nv-toast" id="nv-acc-toast" role="status" aria-live="polite"></div>

<?php require dirname(__DIR__) . '/partials/country-modal.php'; ?>

<script>
(function () {
    'use strict';

    const PROFILE_KEY = 'nv_account_profile_v1';
    const PREFS_KEY   = 'nv_account_prefs_v1';
    const PM_KEY      = 'nv_payment_methods_v1';
    const KYC_KEY     = 'nv_kyc_status_v1';

    const defaultProfile = <?= json_encode($defaultProfile) ?>;
    const defaultMethods = <?= json_encode($defaultPaymentMethods) ?>;
    const activeCurrency = <?= json_encode($nvActiveCur) ?>;
    const focusNotificationsPref = <?= $focusNotificationsPref ? 'true' : 'false' ?>;

    async function dispatchAccountApi(routeKey, payload) {
        if (!window.nvCustomerApi || typeof window.nvCustomerApi.dispatch !== 'function') {
            return { ok: true, mode: 'preview' };
        }
        return await window.nvCustomerApi.dispatch(routeKey, payload);
    }

    /* Sync currency cookie when ?currency=CODE is visited */
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('currency')) {
        document.cookie = 'nv_currency=' + encodeURIComponent(activeCurrency) + '; path=/; max-age=' + (60 * 60 * 24 * 90) + '; SameSite=Lax';
    }

    /* Toast */
    const toastEl = document.getElementById('nv-acc-toast');
    let toastTimer = null;
    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
    }

    /* Storage helpers */
    function readJson(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            if (!raw) return fallback;
            const parsed = JSON.parse(raw);
            return parsed && typeof parsed === 'object' ? parsed : fallback;
        } catch (e) {
            return fallback;
        }
    }
    function writeJson(key, val) {
        try { localStorage.setItem(key, JSON.stringify(val)); } catch (e) {}
    }

    /* Tab switching */
    const tabBtns = Array.from(document.querySelectorAll('[data-acc-tab]'));
    const panels  = Array.from(document.querySelectorAll('[data-acc-panel]'));
    function activateTab(tabKey) {
        tabBtns.forEach((b) => {
            const on = b.dataset.accTab === tabKey;
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach((p) => {
            p.hidden = p.dataset.accPanel !== tabKey;
        });
        const url = new URL(window.location.href);
        url.searchParams.set('page', 'account');
        url.searchParams.set('tab', tabKey);
        history.replaceState(null, '', url.toString());
    }
    tabBtns.forEach((b) => {
        b.addEventListener('click', () => activateTab(b.dataset.accTab));
    });

    if (focusNotificationsPref) {
        const notifCard = document.getElementById('nv-acc-notifications-card');
        if (notifCard) {
            setTimeout(() => {
                notifCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                notifCard.classList.add('setcard--focus');
                notifCard.focus({ preventScroll: true });
                setTimeout(() => notifCard.classList.remove('setcard--focus'), 2200);
            }, 120);
        }
    }

    /* 1. Profile */
    const pfFirst   = document.getElementById('nv-pf-first');
    const pfLast    = document.getElementById('nv-pf-last');
    const pfEmail   = document.getElementById('nv-pf-email');
    const pfPhone   = document.getElementById('nv-pf-phone');
    const pfDob     = document.getElementById('nv-pf-dob');
    const pfCountry = document.getElementById('nv-pf-country');
    const pfAddress = document.getElementById('nv-pf-address');
    const pfErr     = document.getElementById('nv-pf-err');
    const profName  = document.getElementById('nv-prof-fullname');
    const profEmail = document.getElementById('nv-prof-email-sub');

    const cBtn  = document.getElementById('nv-pf-country-btn');
    const cFlag = document.getElementById('nv-pf-country-flag');
    const cName = document.getElementById('nv-pf-country-name');
    const cDial = document.getElementById('nv-pf-country-dial');

    function applyCountryDisplay(code) {
        const map = window.nvCountriesMap || {};
        const meta = map[code];
        if (!meta) return;
        pfCountry.value = meta.code;
        cName.textContent = meta.name;
        cDial.textContent = meta.dial || '';
        if (meta.flag) {
            cFlag.src = meta.flag;
            cFlag.style.display = 'block';
        } else {
            cFlag.style.display = 'none';
        }
    }

    function loadProfile() {
        const saved = Object.assign({}, defaultProfile, readJson(PROFILE_KEY, {}));
        pfFirst.value   = saved.firstName || '';
        pfLast.value    = saved.lastName || '';
        pfEmail.value   = saved.email || '';
        pfPhone.value   = saved.phone || '';
        pfDob.value     = saved.dob || '';
        pfAddress.value = saved.address || '';
        profName.textContent  = `${saved.firstName} ${saved.lastName}`.trim() || 'Ada Okafor';
        profEmail.textContent = saved.email || defaultProfile.email;
        applyCountryDisplay(saved.country || 'NG');
    }
    loadProfile();

    cBtn?.addEventListener('click', () => {
        if (typeof window.nvOpenCountryModal === 'function') {
            window.nvOpenCountryModal(pfCountry.value || 'NG', (picked) => {
                applyCountryDisplay(picked.code);
            });
        }
    });

    document.getElementById('nv-profile-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        pfErr.hidden = true;
        const payload = {
            firstName: pfFirst.value.trim(),
            lastName:  pfLast.value.trim(),
            email:     pfEmail.value.trim(),
            phone:     pfPhone.value.trim(),
            dob:       pfDob.value.trim(),
            country:   pfCountry.value.trim() || 'NG',
            address:   pfAddress.value.trim(),
        };
        if (!payload.firstName || !payload.lastName || !payload.email || !payload.phone || !payload.address) {
            pfErr.textContent = 'Please complete all required profile fields.';
            pfErr.hidden = false;
            return;
        }
        const submitBtn = e.target.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        try {
            await dispatchAccountApi('account.save_profile', payload);
            writeJson(PROFILE_KEY, payload);
            profName.textContent  = `${payload.firstName} ${payload.lastName}`;
            profEmail.textContent = payload.email;
            showToast('Profile saved');
        } catch (err) {
            pfErr.textContent = (err && err.message) || 'Could not save profile. Please try again.';
            pfErr.hidden = false;
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    /* 2. Preferences */
    const defaultPrefs = {
        language: 'English',
        orderEmails: true,
        deliveryPush: true,
        walletSecurity: true,
        marketingEmails: false,
        personalisedRecs: true,
        analyticsCookies: false,
    };
    const langSel = document.getElementById('nv-pref-lang');
    const curSel  = document.getElementById('nv-pref-currency');
    const prefToggles = Array.from(document.querySelectorAll('[data-pref-toggle]'));

    function loadPrefs() {
        const prefs = Object.assign({}, defaultPrefs, readJson(PREFS_KEY, {}));
        if (langSel) langSel.value = prefs.language || 'English';
        prefToggles.forEach((cb) => {
            const k = cb.dataset.prefToggle;
            cb.checked = Boolean(prefs[k]);
        });
        return prefs;
    }
    let currentPrefs = loadPrefs();

    langSel?.addEventListener('change', async () => {
        const prev = currentPrefs.language;
        currentPrefs.language = langSel.value;
        try {
            await dispatchAccountApi('account.save_prefs', Object.assign({ currency: activeCurrency }, currentPrefs));
            writeJson(PREFS_KEY, currentPrefs);
            showToast(`Language set to ${langSel.value}`);
        } catch (err) {
            currentPrefs.language = prev;
            langSel.value = prev;
            showToast((err && err.message) || 'Could not update language preference.');
        }
    });

    curSel?.addEventListener('change', async () => {
        const code = curSel.value;
        if (!code) return;
        try {
            await dispatchAccountApi('account.save_prefs', Object.assign({}, currentPrefs, { currency: code }));
        } catch (_) {}
        window.location.href = '?page=account&tab=preferences&currency=' + encodeURIComponent(code);
    });

    prefToggles.forEach((cb) => {
        cb.addEventListener('change', async () => {
            const k = cb.dataset.prefToggle;
            const prev = Boolean(currentPrefs[k]);
            currentPrefs[k] = cb.checked;
            try {
                await dispatchAccountApi('account.save_prefs', Object.assign({ currency: activeCurrency }, currentPrefs));
                writeJson(PREFS_KEY, currentPrefs);
                showToast('Preferences updated');
            } catch (err) {
                currentPrefs[k] = prev;
                cb.checked = prev;
                showToast((err && err.message) || 'Could not update preferences.');
            }
        });
    });

    /* 3. Payment methods */
    const pmTbody = document.getElementById('nv-pm-tbody');
    const pmModal = document.getElementById('nv-pm-modal');
    const pmErr   = document.getElementById('nv-pmm-err');

    function loadMethods() {
        try {
            const raw = localStorage.getItem(PM_KEY);
            if (!raw) return defaultMethods.slice();
            const arr = JSON.parse(raw);
            return Array.isArray(arr) ? arr : defaultMethods.slice();
        } catch (e) {
            return defaultMethods.slice();
        }
    }
    let methods = loadMethods();

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[ch]));
    }

    function renderMethods() {
        if (!pmTbody) return;
        if (!methods.length) {
            pmTbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:var(--nv-muted);padding:26px">No saved payment methods. Add one to get started.</td></tr>';
            return;
        }
        pmTbody.innerHTML = methods.map((m) => `
            <tr data-pm-id="${escapeHtml(m.id)}">
                <td>
                    <b>${escapeHtml(m.title)}</b>
                    <small>${escapeHtml(m.meta || '')}</small>
                </td>
                <td>${escapeHtml(m.kind)}</td>
                <td>
                    ${m.isDefault
                        ? '<span class="nv-pill nv-pill--good">Default</span>'
                        : '<span class="nv-pill nv-pill--plain">Saved</span>'}
                </td>
                <td class="r">
                    <div style="display:inline-flex;gap:8px;justify-content:flex-end">
                        ${m.isDefault ? '' : `<button type="button" class="nv-acc-btn nv-acc-btn--ghost nv-acc-btn--sm" data-pm-default="${escapeHtml(m.id)}">Set default</button>`}
                        <button type="button" class="nv-acc-btn nv-acc-btn--ghost nv-acc-btn--sm" data-pm-remove="${escapeHtml(m.id)}">Remove</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }
    renderMethods();

    pmTbody?.addEventListener('click', async (e) => {
        const defBtn = e.target.closest('[data-pm-default]');
        if (defBtn) {
            const id = defBtn.dataset.pmDefault;
            defBtn.disabled = true;
            try {
                await dispatchAccountApi('account.save_payment', { action: 'set_default', id });
                methods = methods.map((m) => Object.assign({}, m, { isDefault: m.id === id }));
                writeJson(PM_KEY, methods);
                renderMethods();
                showToast('Default payment method updated');
            } catch (err) {
                defBtn.disabled = false;
                showToast((err && err.message) || 'Could not update default payment method.');
            }
            return;
        }
        const remBtn = e.target.closest('[data-pm-remove]');
        if (remBtn) {
            const id = remBtn.dataset.pmRemove;
            const removed = methods.find((m) => m.id === id);
            remBtn.disabled = true;
            try {
                await dispatchAccountApi('account.save_payment', { action: 'remove', id });
                methods = methods.filter((m) => m.id !== id);
                if (removed && removed.isDefault && methods.length) {
                    methods[0] = Object.assign({}, methods[0], { isDefault: true });
                }
                writeJson(PM_KEY, methods);
                renderMethods();
                showToast(removed ? `Removed ${removed.title}` : 'Payment method removed');
            } catch (err) {
                remBtn.disabled = false;
                showToast((err && err.message) || 'Could not remove payment method.');
            }
        }
    });

    function setPmModal(open) {
        if (!pmModal) return;
        pmModal.classList.toggle('is-open', open);
        pmModal.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (open) {
            pmErr.hidden = true;
            setTimeout(() => document.getElementById('nv-pmm-provider')?.focus(), 40);
        }
    }
    document.getElementById('nv-pm-open-modal')?.addEventListener('click', () => setPmModal(true));
    document.getElementById('nv-pmm-close')?.addEventListener('click', () => setPmModal(false));
    document.getElementById('nv-pmm-cancel')?.addEventListener('click', () => setPmModal(false));
    pmModal?.addEventListener('click', (e) => { if (e.target === pmModal) setPmModal(false); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && pmModal?.classList.contains('is-open')) setPmModal(false);
    });

    document.getElementById('nv-pm-add-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        pmErr.hidden = true;
        const kind     = document.getElementById('nv-pmm-kind').value;
        const provider = document.getElementById('nv-pmm-provider').value.trim();
        const last4    = document.getElementById('nv-pmm-last4').value.replace(/\D/g, '');
        const note     = document.getElementById('nv-pmm-note').value.trim();
        const makeDef  = document.getElementById('nv-pmm-default').checked || methods.length === 0;

        if (!provider || last4.length !== 4) {
            pmErr.textContent = 'Enter a provider name and 4 trailing digits.';
            pmErr.hidden = false;
            return;
        }
        const newItem = {
            id: 'pm-' + Date.now(),
            kind,
            title: `${provider} ending ${last4}`,
            meta: note || `${kind} account`,
            isDefault: makeDef,
        };
        const submitBtn = e.target.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        try {
            const res = await dispatchAccountApi('account.save_payment', {
                action: 'add',
                method: newItem,
                provider,
                last4,
            });
            const serverId = res && res.data && ((res.data.method && res.data.method.id) || res.data.id);
            if (serverId) newItem.id = String(serverId);
            if (makeDef) {
                methods = methods.map((m) => Object.assign({}, m, { isDefault: false }));
            }
            methods.unshift(newItem);
            writeJson(PM_KEY, methods);
            renderMethods();
            document.getElementById('nv-pm-add-form').reset();
            setPmModal(false);
            showToast(`Added ${newItem.title}`);
        } catch (err) {
            pmErr.textContent = (err && err.message) || 'Could not save payment method.';
            pmErr.hidden = false;
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    /* 4. Verification (KYC) */
    const kycDocPill     = document.getElementById('nv-kyc-doc-pill');
    const kycDocDesc     = document.getElementById('nv-kyc-doc-desc');
    const kycOverallPill = document.getElementById('nv-kyc-overall-pill');
    const kycStartBtn    = document.getElementById('nv-kyc-start-btn');

    function syncKycState() {
        const kyc = readJson(KYC_KEY, null);
        if (kyc && kyc.status === 'Under review') {
            if (kycDocPill) {
                kycDocPill.textContent = 'Under review';
                kycDocPill.className = 'nv-pill nv-pill--warn';
            }
            if (kycOverallPill) {
                kycOverallPill.textContent = 'Level 2 under review';
                kycOverallPill.className = 'nv-pill nv-pill--warn';
            }
            if (kycDocDesc) {
                kycDocDesc.textContent = `${kyc.docType || 'Identity document'} submitted (${kyc.frontFile || kyc.frontName || 'ID'}) and queued for compliance check.`;
            }
            if (kycStartBtn) {
                kycStartBtn.hidden = true;
            }
        } else {
            if (kycStartBtn) {
                kycStartBtn.hidden = false;
            }
        }
    }
    syncKycState();

    /* 5. Data & closure */
    document.getElementById('nv-export-btn')?.addEventListener('click', () => {
        const exportObj = {
            exportedAt: new Date().toISOString(),
            profile: Object.assign({}, defaultProfile, readJson(PROFILE_KEY, {})),
            preferences: Object.assign({}, defaultPrefs, readJson(PREFS_KEY, {})),
            displayCurrency: activeCurrency,
            paymentMethodsCount: methods.length,
            verification: readJson(KYC_KEY, { status: 'Not submitted' }),
        };
        const blob = new Blob([JSON.stringify(exportObj, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'nesvra-account-data.json';
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
        showToast('Account data exported');
    });

    const closeIntro     = document.getElementById('nv-close-intro');
    const closeStartBtn  = document.getElementById('nv-close-start-btn');
    const closeCancelBtn = document.getElementById('nv-close-cancel-btn');
    const closeForm      = document.getElementById('nv-close-form');
    const closeThanks    = document.getElementById('nv-close-thanks');
    const closeReason    = document.getElementById('nv-close-reason');
    const closeFeedback  = document.getElementById('nv-close-feedback');
    const closeInput     = document.getElementById('nv-close-confirm');
    const closeSubmit    = document.getElementById('nv-close-submit');
    const closeErr       = document.getElementById('nv-close-err');

    closeStartBtn?.addEventListener('click', () => {
        if (closeIntro) closeIntro.hidden = true;
        if (closeForm) closeForm.hidden = false;
        closeReason?.focus();
    });

    closeCancelBtn?.addEventListener('click', () => {
        if (closeForm) closeForm.hidden = true;
        if (closeIntro) closeIntro.hidden = false;
        if (closeErr) closeErr.hidden = true;
    });

    closeInput?.addEventListener('input', () => {
        if (closeSubmit) closeSubmit.disabled = closeInput.value.trim() !== 'CLOSE';
        if (closeErr) closeErr.hidden = true;
    });

    closeReason?.addEventListener('change', () => {
        if (closeErr) closeErr.hidden = true;
    });

    closeForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (closeReason && !closeReason.value) {
            closeErr.textContent = 'Please select a reason for closing your account.';
            closeErr.hidden = false;
            return;
        }
        if (!closeInput || closeInput.value.trim() !== 'CLOSE') {
            closeErr.textContent = 'Type CLOSE in all capitals to confirm account closure.';
            closeErr.hidden = false;
            return;
        }
        closeErr.hidden = true;
        if (closeSubmit) closeSubmit.disabled = true;
        try {
            await dispatchAccountApi('account.close', {
                reason: closeReason ? closeReason.value : '',
                feedback: closeFeedback ? closeFeedback.value.trim() : '',
                confirmation: 'CLOSE',
            });
            if (closeForm) closeForm.hidden = true;
            if (closeThanks) closeThanks.hidden = false;
            if (closeFeedback) closeFeedback.value = '';
            closeInput.value = '';
            showToast('Account closure request logged');
        } catch (err) {
            closeErr.textContent = (err && err.message) || 'Could not submit account closure request.';
            closeErr.hidden = false;
            if (closeSubmit) closeSubmit.disabled = false;
        }
    });
})();
</script>
