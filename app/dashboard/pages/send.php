<?php

declare(strict_types=1);
/**
 * Send Money & Beneficiaries (app/dashboard/pages/send.php)
 * Multi-currency transfer flow aligned with core/data/datasets.php (transfers, recipients).
 */
require_once dirname(__DIR__) . '/partials/wallets-data.php';

$sendWallets    = (isset($nvCustomerWallets) && is_array($nvCustomerWallets) && !empty($nvCustomerWallets))
    ? $nvCustomerWallets
    : nv_get_wallets();
$sendDefaultCur = (string) ($nvCustomerDefaultWallet ?? 'NGN');
$sendInitCur    = strtoupper(trim((string) ($_GET['cur'] ?? $sendDefaultCur)));
$sendInitWallet = nv_find_wallet($sendWallets, $sendInitCur);
$sendInitCode   = (string) $sendInitWallet['code'];
$usdAvail       = (float) $sendInitWallet['amount'];
$sendPresetsByCode = static fn(string $c): array => match ($c) {
    'NGN'   => [5000, 10000, 25000, 50000, 100000],
    'KES'   => [500, 1000, 2500, 5000, 10000],
    'GHS'   => [50, 100, 250, 500, 1000],
    default => [10, 25, 50, 100, 200],
};
$sendInitPresets = $sendPresetsByCode($sendInitCode);
$sendInitVal     = (float) $sendInitPresets[2];
$sendWalletMap   = [];
foreach ($sendWallets as $sw) {
    $sendWalletMap[$sw['code']] = [
        'code'     => $sw['code'],
        'symbol'   => $sw['symbol'],
        'decimals' => $sw['decimals'],
        'rate'     => $sw['rate'],
        'amount'   => $sw['amount'],
        'presets'  => $sendPresetsByCode($sw['code']),
    ];
}
$isConverted  = ($nvActiveCur !== 'USD');
$activeRate   = (float) $nvCurMeta['rate'];
$activeSymbol = (string) $nvCurMeta['symbol'];
$activeDec    = (int) $nvCurMeta['decimals'];

$nvCorridors = [
    'Ghana'          => ['cur' => 'GHS', 'sym' => 'GH₵',  'rate' => 15.4,  'dec' => 2],
    'Nigeria'        => ['cur' => 'NGN', 'sym' => '₦',    'rate' => 1520,  'dec' => 0],
    'Kenya'          => ['cur' => 'KES', 'sym' => 'KSh ', 'rate' => 129,   'dec' => 0],
    'Senegal'        => ['cur' => 'XOF', 'sym' => 'CFA ', 'rate' => 605,   'dec' => 0],
    'United Kingdom' => ['cur' => 'GBP', 'sym' => '£',    'rate' => 0.79,  'dec' => 2],
    'United States'  => ['cur' => 'USD', 'sym' => '$',    'rate' => 1.0,   'dec' => 2],
];

$nvBeneficiaries = [
    ['id' => 'RCP-201', 'name' => 'Kofi Mensah',    'initials' => 'KM', 'tone' => 'orange',  'type' => 'Mobile money',     'detail' => 'MoMo ending 208',        'country' => 'Ghana',   'last_used' => 'Nov 19, 2026'],
    ['id' => 'RCP-202', 'name' => 'Amina Diallo',   'initials' => 'AD', 'tone' => 'violet',  'type' => 'Bank account',     'detail' => 'Bank ending 9012',       'country' => 'Senegal', 'last_used' => 'Nov 14, 2026'],
    ['id' => 'RCP-203', 'name' => 'Chidi Okafor',   'initials' => 'CO', 'tone' => 'emerald', 'type' => 'Phone number',     'detail' => '+234 803 551 0912',      'country' => 'Nigeria', 'last_used' => 'Nov 09, 2026'],
    ['id' => 'RCP-204', 'name' => 'Wanjiku Kamau',  'initials' => 'WK', 'tone' => 'blue',    'type' => 'Mobile money',     'detail' => 'M-Pesa ending 774',      'country' => 'Kenya',   'last_used' => 'Oct 28, 2026'],
    ['id' => 'RCP-205', 'name' => 'Tunde Adeyemi',  'initials' => 'TA', 'tone' => 'teal',    'type' => 'Email gift',       'detail' => 'tunde.a@example.com',    'country' => 'Nigeria', 'last_used' => 'Oct 16, 2026'],
];

$nvTransfers = [
    ['id' => 'TRF-1184', 'ref' => 'TXN-989320', 'cur' => 'USD', 'date' => 'Nov 19, 3:20 PM',  'recipient' => 'Kofi Mensah',   'initials' => 'KM', 'tone' => 'orange',  'country' => 'Ghana',   'detail' => 'MoMo ending 208',     'amount' => 40.00,    'rate' => '1 USD = 15.4 GHS',  'status' => 'Completed'],
    ['id' => 'TRF-1172', 'ref' => 'TXN-987114', 'cur' => 'EUR', 'date' => 'Nov 14, 1:10 PM',  'recipient' => 'Amina Diallo',  'initials' => 'AD', 'tone' => 'violet',  'country' => 'Senegal', 'detail' => 'Bank ending 9012',    'amount' => 25.00,    'rate' => '1 EUR = 656 XOF',   'status' => 'Completed'],
    ['id' => 'TRF-1160', 'ref' => 'TXN-985980', 'cur' => 'NGN', 'date' => 'Nov 09, 5:42 PM',  'recipient' => 'Chidi Okafor',  'initials' => 'CO', 'tone' => 'emerald', 'country' => 'Nigeria', 'detail' => '+234 803 551 0912',   'amount' => 15000.00, 'rate' => '1 NGN = 1 NGN',     'status' => 'Pending'],
    ['id' => 'TRF-1149', 'ref' => 'TXN-983412', 'cur' => 'USD', 'date' => 'Oct 28, 10:15 AM', 'recipient' => 'Wanjiku Kamau', 'initials' => 'WK', 'tone' => 'blue',    'country' => 'Kenya',   'detail' => 'M-Pesa ending 774',   'amount' => 60.00,    'rate' => '1 USD = 129 KES',   'status' => 'Completed'],
    ['id' => 'TRF-1138', 'ref' => 'TXN-981905', 'cur' => 'NGN', 'date' => 'Oct 16, 4:02 PM',  'recipient' => 'Tunde Adeyemi', 'initials' => 'TA', 'tone' => 'teal',    'country' => 'Nigeria', 'detail' => 'tunde.a@example.com', 'amount' => 20000.00, 'rate' => '1 NGN = 1 NGN',     'status' => 'Completed'],
    ['id' => 'TRF-1127', 'ref' => 'TXN-980210', 'cur' => 'GHS', 'date' => 'Oct 06, 7:29 PM',  'recipient' => 'Kofi Mensah',   'initials' => 'KM', 'tone' => 'slate',   'country' => 'Ghana',   'detail' => 'MoMo ending 208',     'amount' => 120.00,   'rate' => '1 GHS = 1 GHS',     'status' => 'Failed'],
];

$statusCls = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};

$cntAll        = count($nvTransfers);
$cntCompleted  = count(array_filter($nvTransfers, static fn($t) => $t['status'] === 'Completed'));
$cntPending    = count(array_filter($nvTransfers, static fn($t) => $t['status'] === 'Pending'));
$cntFailed     = count(array_filter($nvTransfers, static fn($t) => $t['status'] === 'Failed'));
$cntBen        = count($nvBeneficiaries);
$rawTab        = (string) ($_GET['tab'] ?? 'send');
$activeSendTab = in_array($rawTab, ['send', 'beneficiaries', 'history'], true) ? $rawTab : 'send';
?>

<style>
.nv-send-field {
    margin-bottom: 14px;
}
.nv-send-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 7px;
}
.nv-send-label span { font-weight: 500; color: var(--nv-muted); font-size: 12px; }

.nv-send-select,
.nv-send-input {
    width: 100%;
    height: 44px;
    padding: 0 13px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 500 13.5px/1 var(--nv-font);
    outline: 0;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.nv-send-select:focus,
.nv-send-input:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-send-select.is-flash {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-send-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 10px;
}
.nv-send-chip {
    height: 32px;
    padding: 0 13px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font: 600 12.5px/1 var(--nv-font);
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.nv-send-chip:hover { border-color: var(--nv-line-2); }
.nv-send-chip.is-active {
    background: var(--nv-ink);
    color: var(--nv-bg);
    border-color: var(--nv-ink);
}

.nv-send-amt-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 48px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    transition: border-color .15s ease, box-shadow .15s ease;
}
.nv-send-amt-wrap:focus-within {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-send-amt-wrap input {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--nv-ink);
    font: 600 19px/1 var(--nv-font);
    font-variant-numeric: tabular-nums;
}
.nv-send-amt-wrap__cur {
    font: 600 12px/1 var(--nv-mono);
    padding: 5px 8px;
    border-radius: 7px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}

.nv-send-grid2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.nv-send-est {
    margin: 14px 0 16px;
    padding: 4px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-send-err {
    margin: 0 0 10px;
    font-size: 12.5px;
    color: var(--nv-bad);
    font-weight: 500;
}

.nv-ben-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.nv-ben-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 13px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
    transition: border-color .15s ease, background .15s ease;
}
.nv-ben-item:hover {
    border-color: var(--nv-line-2);
    background: var(--nv-card-2);
}
.nv-ben-item.is-selected {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
}
.nv-ben-ava {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font: 700 12.5px/1 var(--nv-font);
    flex: none;
    letter-spacing: 0.02em;
}
.nv-ben-copy { min-width: 0; flex: 1; }
.nv-ben-copy b {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-ben-copy small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-ben-fill {
    height: 32px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 600 12px/1 var(--nv-font);
    cursor: pointer;
    flex: none;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.nv-ben-fill:hover {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
    color: #fff;
}

.nv-pin-input {
    width: 100%;
    height: 48px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 700 20px/1 var(--nv-mono);
    letter-spacing: 0.35em;
    text-align: center;
    outline: 0;
}
.nv-pin-input:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

@media (max-width: 560px) {
    .nv-send-grid2 { grid-template-columns: minmax(0, 1fr); }
}
</style>

<div class="nv-ov" id="nv-send-page">

    <!-- Tostra Underline Tabs: Send money | Saved beneficiaries | Transfer history -->
    <div class="nv-tabs" role="tablist" aria-label="Send money sections">
        <button type="button" data-send-tab="send" role="tab" aria-selected="<?= $activeSendTab === 'send' ? 'true' : 'false' ?>">
            Send money
        </button>
        <button type="button" data-send-tab="beneficiaries" role="tab" aria-selected="<?= $activeSendTab === 'beneficiaries' ? 'true' : 'false' ?>">
            Saved beneficiaries
            <span class="nv-tabs__badge" id="nv-send-bcnt"><?= $cntBen ?></span>
        </button>
        <button type="button" data-send-tab="history" role="tab" aria-selected="<?= $activeSendTab === 'history' ? 'true' : 'false' ?>">
            Transfer history
            <span class="nv-tabs__badge" id="nv-send-hcnt"><?= $cntAll ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Focused Send Money Form -->
    <div id="nv-send-panel-send" role="tabpanel"<?= $activeSendTab === 'send' ? '' : ' hidden' ?>>
        <section class="nv-card" aria-label="Send money form" style="max-width:760px">
            <div class="nv-chead" style="margin-bottom:16px">
                <div>
                    <h2>Send money</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Transfer from any currency wallet with live corridor rates</small>
                </div>
                <span class="nv-pill is-info" id="nv-send-bal-pill">Balance: <?= nv_fmt_money((float) $sendInitWallet['amount'], $sendInitCode) ?></span>
            </div>

            <form id="nv-send-form" novalidate>
                <div class="nv-send-field">
                    <label class="nv-send-label" for="nv-send-wallet">From wallet</label>
                    <select id="nv-send-wallet" class="nv-send-select">
                        <?php foreach ($sendWallets as $sw): ?>
                            <option value="<?= htmlspecialchars($sw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $sw['code'] === $sendInitCode ? ' selected' : '' ?>>
                                <?= htmlspecialchars($sw['code'] . ' - ' . $sw['name'] . ' (' . nv_fmt_money((float) $sw['amount'], $sw['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-send-field">
                    <label class="nv-send-label" for="nv-send-ben">
                        Send to
                        <span id="nv-send-ben-meta">Select a saved beneficiary</span>
                    </label>
                    <select id="nv-send-ben" name="beneficiary" class="nv-send-select" required>
                        <option value="">Choose a beneficiary</option>
                        <?php foreach ($nvBeneficiaries as $b): ?>
                            <option
                                value="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>"
                                data-name="<?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>"
                                data-initials="<?= htmlspecialchars($b['initials'], ENT_QUOTES, 'UTF-8') ?>"
                                data-tone="<?= htmlspecialchars($b['tone'], ENT_QUOTES, 'UTF-8') ?>"
                                data-country="<?= htmlspecialchars($b['country'], ENT_QUOTES, 'UTF-8') ?>"
                                data-detail="<?= htmlspecialchars($b['detail'], ENT_QUOTES, 'UTF-8') ?>"
                                data-type="<?= htmlspecialchars($b['type'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <?= htmlspecialchars($b['name'] . ', ' . $b['country'] . ', ' . $b['detail'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="nv-send-field">
                    <label class="nv-send-label" for="nv-send-amount">
                        <span id="nv-send-amt-lbl">You send (<?= htmlspecialchars($sendInitCode, ENT_QUOTES, 'UTF-8') ?>)</span>
                        <span>Available <b id="nv-send-avail-txt"><?= nv_fmt_money((float) $sendInitWallet['amount'], $sendInitCode) ?></b></span>
                    </label>
                    <div class="nv-send-chips" id="nv-send-chips" role="group" aria-label="Quick send amounts">
                        <?php foreach ($sendInitPresets as $pIdx => $chip): ?>
                            <button
                                type="button"
                                class="nv-send-chip<?= $pIdx === 2 ? ' is-active' : '' ?>"
                                data-send-chip="<?= $chip ?>"
                            ><?= htmlspecialchars(nv_fmt_money((float) $chip, $sendInitCode), ENT_QUOTES, 'UTF-8') ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="nv-send-amt-wrap">
                        <span id="nv-send-sym" style="font:600 16px/1 var(--nv-font);color:var(--nv-muted)" aria-hidden="true"><?= htmlspecialchars((string) $sendInitWallet['symbol'], ENT_QUOTES, 'UTF-8') ?></span>
                        <input
                            type="number"
                            id="nv-send-amount"
                            name="amount"
                            min="1"
                            max="1000000"
                            step="0.01"
                            value="<?= htmlspecialchars((string) $sendInitVal, ENT_QUOTES, 'UTF-8') ?>"
                            inputmode="decimal"
                            placeholder="0.00"
                        >
                        <span class="nv-send-amt-wrap__cur" id="nv-send-cur-tag"><?= htmlspecialchars($sendInitCode, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <div class="nv-send-grid2">
                    <div class="nv-send-field" style="margin-bottom:0">
                        <label class="nv-send-label" for="nv-send-purpose">Purpose</label>
                        <select id="nv-send-purpose" name="purpose" class="nv-send-select" required>
                            <option value="Family support">Family support</option>
                            <option value="Gift">Gift</option>
                            <option value="Education">Education</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="nv-send-field" style="margin-bottom:0">
                        <label class="nv-send-label" for="nv-send-note">Note <span>Optional</span></label>
                        <input type="text" id="nv-send-note" name="note" class="nv-send-input" maxlength="60" placeholder="Add a short reference">
                    </div>
                </div>

                <div class="nv-send-est">
                    <dl class="nv-om-dl">
                        <div><dt>Indicative rate</dt><dd id="nv-est-rate">Choose beneficiary</dd></div>
                        <div><dt>Recipient receives (est.)</dt><dd><b id="nv-est-recv" style="color:var(--nv-ink)"><?= htmlspecialchars(nv_fmt_money($sendInitVal, $sendInitCode), ENT_QUOTES, 'UTF-8') ?></b></dd></div>
                        <div><dt>Transfer fee</dt><dd id="nv-est-fee" style="color:var(--nv-good);font-weight:600"><?= htmlspecialchars(nv_fmt_money(0, $sendInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt style="color:var(--nv-ink);font-weight:600">Total debit</dt><dd><b id="nv-est-total" style="font-size:15px"><?= htmlspecialchars(nv_fmt_money($sendInitVal, $sendInitCode), ENT_QUOTES, 'UTF-8') ?></b></dd></div>
                    </dl>
                </div>

                <p class="nv-send-err" id="nv-send-err" hidden></p>

                <button type="submit" id="nv-send-submit" class="nv-pbtn nv-pbtn--add" style="width:100%;height:44px;font-size:14px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Review transfer
                </button>

                <p style="margin:12px 0 0;font-size:12px;color:var(--nv-muted);line-height:1.45;text-align:center">
                    Every transfer requires your 4 to 6 digit Transaction PIN before debiting your selected currency wallet.
                </p>
            </form>
        </section>
    </div>

    <!-- Tab 2: Saved Beneficiaries -->
    <div id="nv-send-panel-beneficiaries" role="tabpanel"<?= $activeSendTab === 'beneficiaries' ? '' : ' hidden' ?>>
        <section class="nv-card" aria-label="Saved beneficiaries" style="max-width:760px">
            <div class="nv-chead" style="margin-bottom:16px">
                <div>
                    <h2>Saved beneficiaries</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)"><span id="nv-ben-count"><?= $cntBen ?></span> trusted recipients ready for quick transfers</small>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ben-add-btn" style="height:36px;padding:0 14px;font-size:12.5px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add beneficiary
                </button>
            </div>

            <div class="nv-ben-list" id="nv-ben-list">
                <?php foreach ($nvBeneficiaries as $b): ?>
                    <div class="nv-ben-item" data-ben-card="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="nv-ben-ava tone-<?= htmlspecialchars($b['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                            <?= htmlspecialchars($b['initials'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <div class="nv-ben-copy">
                            <b><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars($b['country'] . ' · ' . $b['detail'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <button type="button" class="nv-ben-fill" data-ben-fill="<?= htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8') ?>">Send</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="font-size:12px;color:var(--nv-muted);line-height:1.45;padding-top:12px;margin-top:14px;border-top:1px solid var(--nv-line)">
                Select Send next to any recipient to pre-fill the transfer form and review the indicative exchange rate.
            </div>
        </section>
    </div>

    <!-- Tab 3: Transfer History Flush Table -->
    <div id="nv-send-panel-history" role="tabpanel"<?= $activeSendTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Transfers history</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Use View receipt on any completed transfer to preview or download</small>
                </div>
                <div class="nv-mkt-search" style="max-width:300px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-trf-q" placeholder="Search transfer ID or recipient..." autocomplete="off">
                </div>
            </div>

            <div class="nv-ord-pills" role="tablist" aria-label="Transfer status filter">
                <?php foreach ([
                    ['all',       'All',       $cntAll],
                    ['completed', 'Completed', $cntCompleted],
                    ['pending',   'Pending',   $cntPending],
                    ['failed',    'Failed',    $cntFailed],
                ] as [$k, $lbl, $cnt]): ?>
                    <button
                        type="button"
                        class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                        data-trf-status="<?= $k ?>"
                        role="tab"
                        aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                    >
                        <?= $lbl ?> <span data-trf-cnt="<?= $k ?>"><?= $cnt ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-trf-table">
                    <thead>
                        <tr>
                            <th>Recipient &amp; transfer</th>
                            <th>Country</th>
                            <th>Date</th>
                            <th>Rate</th>
                            <th>Status</th>
                            <th class="is-right">Amount sent</th>
                            <th class="is-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody id="nv-trf-tbody">
                        <?php foreach ($nvTransfers as $t):
                            $isDone = ($t['status'] === 'Completed');
                            $rcpPayload = $isDone ? htmlspecialchars(json_encode([
                                'inv'        => $t['id'],
                                'order'      => $t['id'],
                                'ref'        => $t['ref'],
                                'item'       => 'Transfer to ' . $t['recipient'],
                                'date'       => $t['date'],
                                'method'     => $t['detail'] . ' (' . $t['country'] . ')',
                                'localSub'   => nv_fmt_money((float) $t['amount'], $t['cur']),
                                'localFee'   => nv_fmt_money(0, $t['cur']),
                                'localTotal' => nv_fmt_money((float) $t['amount'], $t['cur']),
                            ]), ENT_QUOTES, 'UTF-8') : '';
                        ?>
                            <tr
                                data-trf-row
                                data-status="<?= htmlspecialchars(strtolower($t['status']), ENT_QUOTES, 'UTF-8') ?>"
                                data-q="<?= htmlspecialchars(strtolower($t['id'] . ' ' . $t['ref'] . ' ' . $t['recipient'] . ' ' . $t['country'] . ' ' . $t['detail']), ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <td>
                                    <div class="nv-ord-cell">
                                        <span class="nv-ord-ico tone-<?= htmlspecialchars($t['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true" style="font:700 12px/1 var(--nv-font)">
                                            <?= htmlspecialchars($t['initials'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <div class="nv-ord-copy">
                                            <b><?= htmlspecialchars($t['recipient'], ENT_QUOTES, 'UTF-8') ?></b>
                                            <span class="nv-mono"><?= htmlspecialchars($t['id'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($t['detail'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td data-hide-phone><?= htmlspecialchars($t['country'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-hide-phone><?= htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-hide-phone><span class="nv-mono" style="font-size:12px"><?= htmlspecialchars($t['rate'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><span class="nv-pill <?= $statusCls($t['status']) ?>"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="is-right">
                                    <b>-<?= nv_fmt_money((float) $t['amount'], $t['cur']) ?></b>
                                    <small><?= htmlspecialchars($t['cur'], ENT_QUOTES, 'UTF-8') ?> wallet</small>
                                </td>
                                <td class="is-right">
                                    <?php if ($isDone): ?>
                                        <button type="button" class="nv-rcp-btn" data-rcp-open="<?= $rcpPayload ?>">
                                            <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                                            <span>View receipt</span>
                                        </button>
                                    <?php else: ?>
                                        <span style="font-size:12px;color:var(--nv-muted)"><?= $t['status'] === 'Pending' ? 'Pending' : 'Unavailable' ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-trf-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No matching transfers</b>
                <p>Try another search term or switch back to all statuses.</p>
                <button type="button" class="nv-link-pill" id="nv-trf-reset" style="margin-top:8px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                    Reset filters
                </button>
            </div>

            <div class="nv-tablefoot" id="nv-trf-foot">
                <span id="nv-trf-info"></span>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Exchange rates shown are indicative. Final recipient payout amounts are locked when you confirm with your PIN.
        </p>
    </div>

</div>

<!-- Confirmation PIN Modal -->
<div class="nv-qmodal" id="nv-pin-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-pm-title" style="max-width:440px">
        <button type="button" class="nv-qmodal__close" id="nv-pm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <span class="nv-pill is-warn" style="margin-bottom:10px">PIN verification required</span>
            <h2 id="nv-pm-title" style="margin:0 0 4px">Confirm transfer</h2>
            <p style="margin:0 0 16px;font-size:13px;color:var(--nv-muted)">Enter your 4 to 6 digit Transaction PIN to send funds.</p>

            <dl class="nv-om-dl" style="margin-bottom:16px">
                <div><dt>Recipient</dt><dd id="nv-pm-recip"></dd></div>
                <div><dt>Country</dt><dd id="nv-pm-country"></dd></div>
                <div><dt>You send</dt><dd id="nv-pm-amt"></dd></div>
                <div><dt>Est. received</dt><dd><b id="nv-pm-recv"></b></dd></div>
                <div><dt>Transfer fee</dt><dd id="nv-pm-fee" style="color:var(--nv-good);font-weight:600"><?= htmlspecialchars(nv_fmt_money(0, $sendInitCode), ENT_QUOTES, 'UTF-8') ?></dd></div>
                <div><dt>Purpose</dt><dd id="nv-pm-purpose"></dd></div>
            </dl>

            <form id="nv-pin-form" novalidate>
                <label class="nv-send-label" for="nv-pm-pin">Transaction PIN <span>4 to 6 digits</span></label>
                <input type="password" id="nv-pm-pin" class="nv-pin-input" inputmode="numeric" maxlength="6" autocomplete="off" placeholder="••••">
                <p class="nv-send-err" id="nv-pm-err" style="margin-top:8px" hidden></p>

                <div style="display:flex;gap:10px;margin-top:16px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pm-cancel" style="flex:1;height:42px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="flex:1.4;height:42px">Send money now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Beneficiary Modal -->
<div class="nv-qmodal" id="nv-ben-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-bm-title" style="max-width:440px">
        <button type="button" class="nv-qmodal__close" id="nv-bm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <h2 id="nv-bm-title" style="margin:0 0 4px">Add beneficiary</h2>
            <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Save a trusted recipient for one-click transfers.</p>

            <form id="nv-ben-form" novalidate>
                <div class="nv-send-field">
                    <label class="nv-send-label" for="nv-bm-name">Full name</label>
                    <input type="text" id="nv-bm-name" class="nv-send-input" placeholder="e.g. Samuel Boateng" required>
                </div>
                <div class="nv-send-grid2" style="margin-bottom:14px">
                    <div>
                        <label class="nv-send-label" for="nv-bm-type">Type</label>
                        <select id="nv-bm-type" class="nv-send-select">
                            <option value="Mobile money">Mobile money</option>
                            <option value="Bank account">Bank account</option>
                            <option value="Phone number">Phone number</option>
                            <option value="Email gift">Email gift</option>
                        </select>
                    </div>
                    <div>
                        <label class="nv-send-label" for="nv-bm-country">Country</label>
                        <select id="nv-bm-country" class="nv-send-select">
                            <?php foreach (array_keys($nvCorridors) as $cName): ?>
                                <option value="<?= htmlspecialchars($cName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cName, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="nv-send-field">
                    <label class="nv-send-label" for="nv-bm-detail">Account, phone or email</label>
                    <input type="text" id="nv-bm-detail" class="nv-send-input" placeholder="e.g. MoMo ending 412" required>
                </div>

                <p class="nv-send-err" id="nv-bm-err" hidden></p>

                <div style="display:flex;gap:10px;margin-top:16px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-bm-cancel" style="flex:1;height:42px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="flex:1.4;height:42px">Save beneficiary</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="nv-toast" id="nv-send-toast" role="status" aria-live="polite"></div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<script>
(function () {
    'use strict';

    const corridors = <?= json_encode($nvCorridors) ?>;
    const curRate   = <?= json_encode($activeRate) ?>;
    const curSym    = <?= json_encode($activeSymbol) ?>;
    const curDec    = <?= json_encode($activeDec) ?>;
    const isConv    = <?= json_encode($isConverted) ?>;
    let curBal      = <?= json_encode($usdAvail) ?>;

    const RCP_ICO = '<span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>';
    const sendWallets = <?= json_encode($sendWalletMap) ?>;
    const sendWalSel  = document.getElementById('nv-send-wallet');
    const sendSubmit  = document.getElementById('nv-send-submit');
    const chipsWrap   = document.getElementById('nv-send-chips');
    let srcCode       = <?= json_encode($sendInitCode) ?>;

    if (window.nvCustomerWallets) {
        window.nvCustomerWallets.list().forEach((sw) => {
            if (sendWallets[sw.code]) sendWallets[sw.code].amount = Number(sw.amount || 0);
        });
        if (sendWalSel) {
            window.nvCustomerWallets.syncSelect(sendWalSel, srcCode);
            srcCode = sendWalSel.value || srcCode;
        }
    }

    const srcW        = () => sendWallets[srcCode] || sendWallets.USD;
    curBal            = srcW().amount;
    const fmtUsd = (n) => {
        if (window.nvCustomerWallets) return window.nvCustomerWallets.fmtNative(n, srcCode);
        const w = srcW();
        return w.symbol + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: w.decimals, maximumFractionDigits: w.decimals });
    };
    const fmtLoc = fmtUsd;
    const escHtml = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function rebuildSendChips() {
        if (!chipsWrap) return;
        const w = srcW();
        const presets = w.presets || [10, 25, 50, 100, 200];
        chipsWrap.innerHTML = presets.map((p, idx) =>
            `<button type="button" class="nv-send-chip${idx === 2 ? ' is-active' : ''}" data-send-chip="${p}">${fmtUsd(p)}</button>`
        ).join('');
        chipsWrap.querySelectorAll('[data-send-chip]').forEach((c) => {
            c.addEventListener('click', () => {
                if (amtInput) amtInput.value = w.decimals === 0 ? String(Number(c.dataset.sendChip)) : Number(c.dataset.sendChip).toFixed(2);
                updateEstimate();
            });
        });
    }

    sendWalSel?.addEventListener('change', () => {
        srcCode = sendWalSel.value;
        curBal = srcW().amount;
        const presets = srcW().presets || [10, 25, 50, 100, 200];
        if (amtInput) amtInput.value = String(presets[2]);
        const lbl = document.getElementById('nv-send-amt-lbl');
        const sym = document.getElementById('nv-send-sym');
        const tag = document.getElementById('nv-send-cur-tag');
        const estFee = document.getElementById('nv-est-fee');
        const pmFee = document.getElementById('nv-pm-fee');
        if (lbl) lbl.textContent = 'You send (' + srcCode + ')';
        if (sym) sym.textContent = srcW().symbol;
        if (tag) tag.textContent = srcCode;
        if (estFee) estFee.textContent = fmtUsd(0);
        if (pmFee) pmFee.textContent = fmtUsd(0);
        if (balPill) balPill.textContent = 'Balance: ' + fmtUsd(curBal);
        if (availTxt) availTxt.textContent = fmtUsd(curBal);
        rebuildSendChips();
        updateEstimate();
    });

    /* Toast */
    const toastEl = document.getElementById('nv-send-toast');
    let toastTimer = null;
    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
    }

    /* Tostra Underline Tabs: Send money | Saved beneficiaries | Transfer history */
    const panels = {
        send: document.getElementById('nv-send-panel-send'),
        beneficiaries: document.getElementById('nv-send-panel-beneficiaries'),
        history: document.getElementById('nv-send-panel-history'),
    };
    const sendTabBtns = Array.from(document.querySelectorAll('[data-send-tab]'));
    const benBadge    = document.getElementById('nv-send-bcnt');
    const histBadge   = document.getElementById('nv-send-hcnt');

    function switchSendTab(tab) {
        const target = Object.prototype.hasOwnProperty.call(panels, tab) ? tab : 'send';
        Object.keys(panels).forEach((k) => {
            if (panels[k]) panels[k].hidden = (k !== target);
        });
        sendTabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.sendTab === target ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (target === 'send') u.searchParams.delete('tab');
            else u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    sendTabBtns.forEach((b) => b.addEventListener('click', () => switchSendTab(b.dataset.sendTab)));

    /* Form elements */
    const benSel    = document.getElementById('nv-send-ben');
    const benMeta   = document.getElementById('nv-send-ben-meta');
    const amtInput  = document.getElementById('nv-send-amount');
    const chipBtns  = Array.from(document.querySelectorAll('[data-send-chip]'));
    const purposeEl = document.getElementById('nv-send-purpose');
    const noteEl    = document.getElementById('nv-send-note');
    const errEl     = document.getElementById('nv-send-err');
    const estRate   = document.getElementById('nv-est-rate');
    const estRecv   = document.getElementById('nv-est-recv');
    const estTotal  = document.getElementById('nv-est-total');
    const balPill   = document.getElementById('nv-send-bal-pill');
    const availTxt  = document.getElementById('nv-send-avail-txt');
    const benList   = document.getElementById('nv-ben-list');
    const benCount  = document.getElementById('nv-ben-count');

    function getSelectedBen() {
        if (!benSel) return null;
        const opt = benSel.options[benSel.selectedIndex];
        if (!opt || !opt.value) return null;
        return {
            id: opt.value,
            name: opt.dataset.name || '',
            initials: opt.dataset.initials || '',
            tone: opt.dataset.tone || 'orange',
            country: opt.dataset.country || 'United States',
            detail: opt.dataset.detail || '',
            type: opt.dataset.type || '',
        };
    }

    function formatCorridor(amt, country) {
        const w = srcW();
        const c = corridors[country] || corridors['United States'];
        const crossRate = c.rate / w.rate;
        const val = amt * crossRate;
        return {
            rateText: `1 ${srcCode} = ${crossRate.toLocaleString('en-US', { maximumFractionDigits: crossRate >= 20 ? 1 : 4 })} ${c.cur}`,
            recvText: c.sym + val.toLocaleString('en-US', { minimumFractionDigits: c.dec, maximumFractionDigits: c.dec }),
        };
    }

    function updateEstimate() {
        if (!amtInput) return;
        const ben = getSelectedBen();
        const val = parseFloat(amtInput.value);
        const safe = isFinite(val) && val > 0 ? val : 0;

        document.querySelectorAll('[data-send-chip]').forEach((c) => c.classList.toggle('is-active', Math.abs(parseFloat(c.dataset.sendChip) - safe) < 0.001));
        if (estTotal) estTotal.textContent = fmtUsd(safe);

        const isInsufficient = safe > curBal;
        if (errEl) {
            if (isInsufficient) {
                errEl.textContent = `Insufficient ${srcCode} balance. Available: ${fmtUsd(curBal)}.`;
                errEl.hidden = false;
            } else {
                errEl.hidden = true;
            }
        }
        if (sendSubmit) {
            sendSubmit.disabled = isInsufficient;
            sendSubmit.style.opacity = isInsufficient ? '0.55' : '1';
        }

        if (benList) {
            Array.from(benList.querySelectorAll('.nv-ben-item')).forEach((el) => {
                el.classList.toggle('is-selected', Boolean(ben && el.dataset.benCard === ben.id));
            });
        }

        if (!ben) {
            if (benMeta) benMeta.textContent = 'Select a saved beneficiary';
            if (estRate) estRate.textContent = 'Choose beneficiary';
            if (estRecv) estRecv.textContent = fmtUsd(safe);
            return;
        }
        const f = formatCorridor(safe, ben.country);
        if (benMeta) benMeta.textContent = `${ben.country} · ${ben.type}`;
        if (estRate) estRate.textContent = f.rateText;
        if (estRecv) estRecv.textContent = f.recvText;
    }

    if (benSel) benSel.addEventListener('change', () => { if (errEl) errEl.hidden = true; updateEstimate(); });
    if (amtInput) amtInput.addEventListener('input', () => { updateEstimate(); });
    rebuildSendChips();

    /* Saved beneficiaries Send delegation -> select & switch to Send tab */
    if (benList) {
        benList.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-ben-fill]');
            if (!btn || !benSel) return;
            const id = btn.dataset.benFill;
            benSel.value = id;
            if (errEl) errEl.hidden = true;
            updateEstimate();
            switchSendTab('send');
            benSel.classList.add('is-flash');
            setTimeout(() => benSel.classList.remove('is-flash'), 450);
            const b = getSelectedBen();
            if (b) showToast(`${b.name} selected`);
        });
    }

    /* PIN Confirmation Modal */
    const pinModal = document.getElementById('nv-pin-modal');
    const pinInput = document.getElementById('nv-pm-pin');
    const pinErr   = document.getElementById('nv-pm-err');
    let pendingTrf = null;

    const closePin = () => {
        if (!pinModal) return;
        pinModal.classList.remove('is-open');
        pinModal.setAttribute('aria-hidden', 'true');
        if (pinInput) pinInput.value = '';
        if (pinErr) pinErr.hidden = true;
    };
    document.getElementById('nv-pm-close')?.addEventListener('click', closePin);
    document.getElementById('nv-pm-cancel')?.addEventListener('click', closePin);
    pinModal?.addEventListener('click', (e) => { if (e.target === pinModal) closePin(); });

    document.getElementById('nv-send-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const ben = getSelectedBen();
        if (!ben) {
            if (errEl) {
                errEl.textContent = 'Choose a beneficiary before reviewing your transfer.';
                errEl.hidden = false;
            }
            benSel?.focus();
            return;
        }
        const val = amtInput ? parseFloat(amtInput.value) : 0;
        if (!isFinite(val) || val < 1) {
            if (errEl) {
                errEl.textContent = `Enter a transfer amount of at least ${fmtUsd(1)}.`;
                errEl.hidden = false;
            }
            amtInput?.focus();
            return;
        }
        if (val > curBal) {
            if (errEl) {
                errEl.textContent = `Insufficient ${srcCode} balance. Available: ${fmtUsd(curBal)}.`;
                errEl.hidden = false;
            }
            amtInput?.focus();
            return;
        }
        if (errEl) errEl.hidden = true;
        const f = formatCorridor(val, ben.country);
        const purpose = purposeEl ? purposeEl.value : 'Family support';
        pendingTrf = { ben, amount: val, purpose, note: noteEl ? noteEl.value.trim() : '', rateText: f.rateText, recvText: f.recvText };

        const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
        setText('nv-pm-recip', ben.name);
        setText('nv-pm-country', ben.country);
        setText('nv-pm-amt', fmtUsd(val));
        setText('nv-pm-recv', f.recvText);
        setText('nv-pm-purpose', purpose);
        if (pinErr) pinErr.hidden = true;
        if (pinModal) {
            pinModal.classList.add('is-open');
            pinModal.setAttribute('aria-hidden', 'false');
        }
        setTimeout(() => pinInput?.focus(), 60);
    });

    /* Transfers Table Filter */
    const tbody   = document.getElementById('nv-trf-tbody');
    const qInput  = document.getElementById('nv-trf-q');
    const stBtns  = Array.from(document.querySelectorAll('button[data-trf-status]'));
    const tableEl = document.getElementById('nv-trf-table');
    const emptyEl = document.getElementById('nv-trf-empty');
    const footEl  = document.getElementById('nv-trf-foot');
    const infoEl  = document.getElementById('nv-trf-info');
    let curStatus = 'all';

    function updateCounts() {
        if (!tbody) return;
        const all = Array.from(tbody.querySelectorAll('[data-trf-row]'));
        const counts = { all: all.length, completed: 0, pending: 0, failed: 0 };
        all.forEach((r) => { if (counts[r.dataset.status] !== undefined) counts[r.dataset.status]++; });
        Object.keys(counts).forEach((k) => {
            const el = document.querySelector(`[data-trf-cnt="${k}"]`);
            if (el) el.textContent = String(counts[k]);
        });
        if (histBadge) histBadge.textContent = String(counts.all);
    }

    function renderTable() {
        if (!tbody) return;
        const q = ((qInput && qInput.value) || '').trim().toLowerCase();
        const all = Array.from(tbody.querySelectorAll('[data-trf-row]'));
        let n = 0;
        all.forEach((r) => {
            const ok = (curStatus === 'all' || r.dataset.status === curStatus) && (!q || (r.dataset.q || '').includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        if (tableEl) tableEl.style.display = n > 0 ? '' : 'none';
        if (emptyEl) emptyEl.hidden = n > 0;
        if (footEl) footEl.style.display = n > 0 ? '' : 'none';
        if (infoEl) infoEl.innerHTML = `Showing <b>${n}</b> transfer${n === 1 ? '' : 's'}`;
    }

    stBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curStatus = b.dataset.trfStatus;
            stBtns.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
            renderTable();
        });
    });
    qInput?.addEventListener('input', renderTable);
    document.getElementById('nv-trf-reset')?.addEventListener('click', () => {
        if (qInput) qInput.value = '';
        curStatus = 'all';
        stBtns.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        renderTable();
    });

    /* Confirm PIN -> prepend live row with .nv-rcp-btn + update badge + switch to history */
    document.getElementById('nv-pin-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!pendingTrf || !pinInput) return;
        const pin = pinInput.value.trim();
        if (!/^[0-9]{4,6}$/.test(pin)) {
            if (pinErr) {
                pinErr.textContent = 'Your PIN must have 4 to 6 digits.';
                pinErr.hidden = false;
            }
            pinInput.focus();
            return;
        }
        const { ben, amount, rateText } = pendingTrf;
        const trfId = 'TRF-' + (1185 + Math.floor(Math.random() * 600));
        const txnId = 'TXN-' + (991200 + Math.floor(Math.random() * 700));
        const nowStr = 'Just now';

        const rcp = {
            inv: trfId,
            order: trfId,
            ref: txnId,
            item: 'Transfer to ' + ben.name,
            date: nowStr,
            method: `${ben.detail} (${ben.country})`,
            localSub: fmtLoc(amount),
            localFee: fmtLoc(0),
            localTotal: fmtLoc(amount),
        };

        if (tbody) {
            const tr = document.createElement('tr');
            tr.setAttribute('data-trf-row', '');
            tr.dataset.status = 'completed';
            tr.dataset.q = (trfId + ' ' + txnId + ' ' + ben.name + ' ' + ben.country + ' ' + ben.detail).toLowerCase();
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-ord-ico tone-${escHtml(ben.tone)}" aria-hidden="true" style="font:700 12px/1 var(--nv-font)">${escHtml(ben.initials)}</span>
                        <div class="nv-ord-copy">
                            <b>${escHtml(ben.name)}</b>
                            <span class="nv-mono">${escHtml(trfId)} &middot; ${escHtml(ben.detail)}</span>
                        </div>
                    </div>
                </td>
                <td data-hide-phone>${escHtml(ben.country)}</td>
                <td data-hide-phone>${nowStr}</td>
                <td data-hide-phone><span class="nv-mono" style="font-size:12px">${escHtml(rateText)}</span></td>
                <td><span class="nv-pill is-good">Completed</span></td>
                <td class="is-right">
                    <b>-${fmtUsd(amount)}</b>
                    <small>${escHtml(srcCode)} wallet</small>
                </td>
                <td class="is-right">
                    <button type="button" class="nv-rcp-btn" data-rcp-open='${JSON.stringify(rcp).replace(/'/g, '&#39;')}'>
                        ${RCP_ICO}
                        <span>View receipt</span>
                    </button>
                </td>
            `;
            tbody.prepend(tr);
        }

        if (window.nvCustomerWallets) {
            if (!window.nvCustomerWallets.debitNative(amount, srcCode)) {
                if (pinErr) {
                    pinErr.textContent = `Insufficient ${srcCode} balance. Available: ${fmtUsd(curBal)}.`;
                    pinErr.hidden = false;
                }
                return;
            }
            const uw = window.nvCustomerWallets.get(srcCode);
            curBal = Number(uw ? uw.amount : Math.max(0, curBal - amount));
            srcW().amount = curBal;
            if (sendWalSel) window.nvCustomerWallets.syncSelect(sendWalSel, srcCode);
        } else {
            curBal = Math.max(0, curBal - amount);
            srcW().amount = curBal;
        }
        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('wallet.send', {
                id: trfId,
                ref: txnId,
                wallet: srcCode,
                amount,
                beneficiary_id: ben.id,
                beneficiary_name: ben.name,
                country: ben.country,
                purpose: pendingTrf.purpose,
                note: pendingTrf.note,
            });
        }
        if (balPill) balPill.textContent = 'Balance: ' + fmtUsd(curBal);
        if (availTxt) availTxt.textContent = fmtUsd(curBal);
        if (noteEl) noteEl.value = '';
        updateCounts();
        renderTable();
        updateEstimate();
        closePin();
        switchSendTab('history');
        showToast(`${fmtUsd(amount)} sent to ${ben.name}`);
    });

    /* Add Beneficiary Modal */
    const benModal = document.getElementById('nv-ben-modal');
    const bmErr    = document.getElementById('nv-bm-err');
    const closeBen = () => {
        if (!benModal) return;
        benModal.classList.remove('is-open');
        benModal.setAttribute('aria-hidden', 'true');
        if (bmErr) bmErr.hidden = true;
    };
    document.getElementById('nv-ben-add-btn')?.addEventListener('click', () => {
        if (!benModal) return;
        benModal.classList.add('is-open');
        benModal.setAttribute('aria-hidden', 'false');
        setTimeout(() => document.getElementById('nv-bm-name')?.focus(), 60);
    });
    document.getElementById('nv-bm-close')?.addEventListener('click', closeBen);
    document.getElementById('nv-bm-cancel')?.addEventListener('click', closeBen);
    benModal?.addEventListener('click', (e) => { if (e.target === benModal) closeBen(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closePin(); closeBen(); } });

    const tones = ['orange', 'violet', 'emerald', 'blue', 'teal'];
    let benSeq = 206;

    document.getElementById('nv-ben-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const nameEl    = document.getElementById('nv-bm-name');
        const typeEl    = document.getElementById('nv-bm-type');
        const countryEl = document.getElementById('nv-bm-country');
        const detailEl  = document.getElementById('nv-bm-detail');
        const name      = nameEl ? nameEl.value.trim() : '';
        const type      = typeEl ? typeEl.value : 'Mobile money';
        const country   = countryEl ? countryEl.value : 'Ghana';
        const detail    = detailEl ? detailEl.value.trim() : '';

        if (name.length < 2 || detail.length < 3) {
            if (bmErr) {
                bmErr.textContent = 'Enter a beneficiary name and account detail.';
                bmErr.hidden = false;
            }
            return;
        }
        const id = 'RCP-' + (benSeq++);
        const parts = name.split(/\s+/).filter(Boolean);
        const initials = ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
        const tone = tones[benSeq % tones.length];

        if (benSel) {
            const opt = document.createElement('option');
            opt.value = id;
            opt.dataset.name = name;
            opt.dataset.initials = initials;
            opt.dataset.tone = tone;
            opt.dataset.country = country;
            opt.dataset.detail = detail;
            opt.dataset.type = type;
            opt.textContent = `${name}, ${country}, ${detail}`;
            benSel.appendChild(opt);
            benSel.value = id;
        }

        if (benList) {
            const card = document.createElement('div');
            card.className = 'nv-ben-item';
            card.dataset.benCard = id;
            card.innerHTML = `
                <span class="nv-ben-ava tone-${tone}" aria-hidden="true">${escHtml(initials)}</span>
                <div class="nv-ben-copy">
                    <b></b>
                    <small></small>
                </div>
                <button type="button" class="nv-ben-fill" data-ben-fill="${id}">Send</button>
            `;
            card.querySelector('b').textContent = name;
            card.querySelector('small').textContent = `${country} · ${detail}`;
            benList.prepend(card);

            const totalBen = String(benList.querySelectorAll('.nv-ben-item').length);
            if (benCount) benCount.textContent = totalBen;
            if (benBadge) benBadge.textContent = totalBen;
        }

        if (window.nvCustomerApi) {
            window.nvCustomerApi.dispatch('wallet.add_beneficiary', {
                id,
                name,
                type,
                country,
                detail,
            });
        }
        document.getElementById('nv-ben-form')?.reset();
        updateEstimate();
        closeBen();
        showToast(`${name} added to beneficiaries`);
    });

    updateEstimate();
    renderTable();
})();
</script>
