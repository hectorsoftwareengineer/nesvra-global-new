<?php

declare(strict_types=1);
/**
 * Developer Order Wallet Page (app/developer/pages/wallet.php)
 * Complete Test-mode simulator + Live-mode 3-rail funding flow:
 *   1. Dedicated Virtual Bank Account (0% fee, copy details + confirm transfer)
 *   2. Instant Card / Bank Checkout (1.5% fee, live breakdown + receipt)
 *   3. Wire / High-Volume Transfer Proof (SWIFT/BIC + submit reference -> Pending verification)
 * Compact horizontal glossy radiant-blue Tostra card with circular SVG country flag.
 */
require dirname(__DIR__, 2) . '/dashboard/partials/receipt-modal.php';

$dwE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dwProfile    = nv_dev_get_profile();
$dwPrefs      = is_array($nvDevBillingPrefs ?? null) ? $nvDevBillingPrefs : [];
$dwLedger     = is_array($nvDevWalletLedger ?? null) ? array_values($nvDevWalletLedger) : [];
$dwActiveEnv  = (string) ($nvDevActiveEnv ?? 'test');
$dwCurrency   = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$dwCurrencies = is_array($nvDevSupportedCurrencies ?? null) ? $nvDevSupportedCurrencies : [];
$dwMeta       = $dwCurrencies[$dwCurrency] ?? ['code' => $dwCurrency, 'symbol' => '$', 'name' => $dwCurrency, 'flag' => 'us', 'rate' => 1.0, 'decimals' => 2, 'sandbox_balance' => 1000.0, 'min_topup' => 20];
$dwRate       = max(0.01, (float) ($dwMeta['rate'] ?? 1.0));
$dwDec        = (int) ($dwMeta['decimals'] ?? 2);
$dwLocked     = !empty($dwProfile['settlement_currency_locked']);
$dwHomeW      = nv_dev_get_wallet();
$dwVaccs      = is_array($nvDevVirtualAccounts ?? null) ? $nvDevVirtualAccounts : [];
$dwVacc       = $dwVaccs[$dwCurrency] ?? $dwVaccs['USD'];

$dwSandboxDefault = (float) ($dwProfile['sandbox_balance'] ?? $dwMeta['sandbox_balance'] ?? 1000.0);
$dwBalance = ($dwActiveEnv === 'live') ? (float) ($dwHomeW['amount'] ?? 0.0) : $dwSandboxDefault;
$dwPending  = ($dwActiveEnv === 'live') ? (float) ($dwHomeW['pending'] ?? 0.0) : 0.0;
$dwReserved = ($dwActiveEnv === 'live') ? (float) ($dwHomeW['reserved'] ?? 0.0) : 0.0;

$dwDailyAvgUsd = (float) ($dwPrefs['daily_avg_spend_usd'] ?? 40.0);
$dwDailyLocal  = round($dwDailyAvgUsd * $dwRate, $dwDec);
$dw7dLocal     = round($dwDailyLocal * 7, $dwDec);
$dwSufficient  = ($dwBalance >= $dw7dLocal);

$dwAutoOn     = !empty($dwPrefs['auto_topup_enabled']);
$dwAutoThresh = round(((float) ($dwPrefs['auto_topup_threshold'] ?? 150.0)) * $dwRate, $dwDec);
$dwAutoAmount = round(((float) ($dwPrefs['auto_topup_amount'] ?? 500.0)) * $dwRate, $dwDec);
$dwMinTopup   = (float) ($dwMeta['min_topup'] ?? 20);
$dwPresets    = [$dwMinTopup * 2, $dwMinTopup * 5, $dwMinTopup * 10, $dwMinTopup * 25];

$dwJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dwBootJson = json_encode([
    'currency'       => $dwCurrency,
    'symbol'         => (string) ($dwMeta['symbol'] ?? '$'),
    'decimals'       => $dwDec,
    'org'            => (string) ($dwProfile['org'] ?? 'Nimbus Labs'),
    'balance'        => $dwBalance,
    'sandboxDefault' => $dwSandboxDefault,
    'est7d'          => $dw7dLocal,
    'dailyAvg'       => $dwDailyLocal,
    'minTopup'       => $dwMinTopup,
    'activeEnv'      => $dwActiveEnv,
    'vacc'           => $dwVacc,
    'ledger'         => array_map(static function (array $r) use ($dwRate, $dwDec): array {
        return [
            'id'       => (string) ($r['id'] ?? ''),
            'type'     => (string) ($r['type'] ?? 'debit'),
            'rail'     => ($r['type'] ?? '') === 'credit' ? 'Bank transfer' : 'API order',
            'label'    => (string) ($r['label'] ?? ''),
            'ref'      => (string) ($r['ref'] ?? ''),
            'amount'   => round(((float) ($r['amount_usd'] ?? 0.0)) * $dwRate, $dwDec),
            'date_utc' => (string) ($r['date_utc'] ?? ''),
            'status'   => (string) ($r['status'] ?? 'Completed'),
        ];
    }, $dwLedger),
], $dwJsonFlags) ?: '{}';
?>
<style>
.nv-dwal { display: flex; flex-direction: column; gap: 18px; }
.nv-dwal-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dwal-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); max-width: 680px; }
.nv-dwal-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 18px; padding: 18px 20px; }
.nv-dwal-hero__bal { margin-top: 8px; font-size: clamp(26px, 3vw, 32px); font-weight: 700; letter-spacing: -0.02em; color: #fff; font-variant-numeric: tabular-nums; line-height: 1.15; }
.nv-dwal-grid { display: grid; grid-template-columns: minmax(0,1.15fr) minmax(0,0.85fr); gap: 18px; }
@media (max-width: 920px) { .nv-dwal-grid { grid-template-columns: 1fr; } }
.nv-dwal-h2 { margin: 0 0 6px; font-size: 15.5px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dwal-p { margin: 0; font-size: 13px; line-height: 1.5; color: var(--nv-muted, #626670); }
.nv-dwal-formula { margin-top: 12px; padding: 11px 14px; border-radius: 12px; background: var(--nv-surface, #f6f7f9); border: 1px solid var(--nv-line, #e8e9ec); font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; color: var(--nv-ink, #111318); }
.nv-dwal-pill { display: inline-flex; align-items: center; height: 24px; padding: 0 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
.nv-dwal-pill--good { background: rgba(16,185,129,.14); color: #047857; }
.nv-dwal-pill--warn { background: rgba(245,158,11,.16); color: #b45309; }
.nv-dwal-pill--pending { background: rgba(43,91,255,.12); color: #1d4ed8; }
html[data-theme="dark"] .nv-dwal-pill--good { color: #6ee7b7; }
html[data-theme="dark"] .nv-dwal-pill--warn { color: #fcd34d; }
html[data-theme="dark"] .nv-dwal-pill--pending { color: #93c5fd; }
.nv-dwal-formgrid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 10px; margin-top: 12px; }
.nv-dwal-field { display: flex; flex-direction: column; gap: 5px; }
.nv-dwal-field label { font-size: 12px; font-weight: 600; color: var(--nv-ink, #111318); }
.nv-dwal-input { height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2, #d7dae0); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 13px; width: 100%; }
.nv-dwal-btn { height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line-2, #d7dae0); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.nv-dwal-btn:hover { border-color: #2b5bff; color: #2b5bff; }
.nv-dwal-tblwrap { overflow-x: auto; }
.nv-dwal-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dwal-tbl th { text-align: left; padding: 10px 14px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dwal-tbl td { padding: 12px 14px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dwal-tbl tr:last-child td { border-bottom: 0; }
.nv-dwal-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
.nv-dwal-credit { color: #047857; font-weight: 700; }
html[data-theme="dark"] .nv-dwal-credit { color: #6ee7b7; }
.nv-dwal-modal { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-dwal-modal[hidden] { display: none; }
.nv-dwal-dialog { width: 100%; max-width: 520px; border-radius: 22px; padding: 8px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-dwal-dialog { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-dwal-diner { border-radius: 16px; padding: 22px; background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); }
.nv-dwal-rails { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 6px; padding: 4px; border-radius: 12px; background: var(--nv-surface, #f2f3f6); margin: 12px 0 16px; }
.nv-dwal-railbtn { height: 34px; border-radius: 9px; border: 0; background: transparent; color: var(--nv-muted, #626670); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-dwal-railbtn.is-active { background: var(--nv-card, #fff); color: var(--nv-ink, #111318); box-shadow: 0 1px 3px rgba(0,0,0,.1); }
.nv-dwal-vrow { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); margin-bottom: 8px; }
.nv-dwal-vrow span { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--nv-muted, #626670); display: block; }
.nv-dwal-vrow strong { font-family: "Geist Mono", ui-monospace, monospace; font-size: 13px; color: var(--nv-ink, #111318); }
.nv-dwal-presets { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 6px; margin: 10px 0 12px; }
.nv-dwal-breakdown { margin: 12px 0; padding: 11px 14px; border-radius: 12px; background: var(--nv-surface, #f8f9fb); border: 1px solid var(--nv-line, #e8e9ec); font-size: 12.5px; display: flex; flex-direction: column; gap: 4px; }
.nv-dwal-breakdown div { display: flex; justify-content: space-between; }
.nv-dwal-toast { position: fixed; right: 20px; bottom: 20px; z-index: 120; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dwal-toast[hidden] { display: none; }
</style>

<div class="nv-dwal">
    <header>
        <h1 class="nv-dwal-title">Wallet</h1>
        <p class="nv-dwal-sub">
            Order funds only. Pays for gift cards, airtime, eSIMs, and bills sent via <code>POST /v1/orders</code>. Monthly plan fees are billed separately on <a href="index.php?page=invoices" style="color:#2B5BFF;font-weight:600;text-decoration:none">Invoices</a>.
        </p>
    </header>

    <!-- Compact Horizontal Glossy Radiant-Blue Tostra Balance Card with Flag -->
    <section class="nv-dev-glossy-frame" aria-label="Order wallet balance">
        <div class="nv-dev-glossy-inner nv-dev-glossy-inner--compact" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px 24px">
            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span class="nv-dev-glass-pill"><?= $dwActiveEnv === 'live' ? 'Live order wallet' : 'Sandbox order balance' ?></span>
                    <button type="button" class="nv-dev-glass-pill" id="nv-dwal-change-cur" style="cursor:pointer;border:1px solid rgba(255,255,255,.4)">
                        <span class="nv-dev-flag" style="width:15px;height:15px"><?= nv_dev_flag_svg((string) ($dwMeta['flag'] ?? 'us')) ?></span>
                        <?= $dwE($dwCurrency) ?> · <?= $dwLocked ? 'Locked' : 'Editable in Test' ?>
                    </button>
                </div>
                <div class="nv-dwal-hero__bal" id="nv-dwal-bal"><?= $dwE(nv_dev_fmt_currency($dwBalance, $dwCurrency)) ?></div>
            </div>
            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:10px">
                <div class="nv-dev-glass-stat"><span>Pending</span><strong><?= $dwE(nv_dev_fmt_currency($dwPending, $dwCurrency)) ?></strong></div>
                <div class="nv-dev-glass-stat"><span>Reserved</span><strong><?= $dwE(nv_dev_fmt_currency($dwReserved, $dwCurrency)) ?></strong></div>
                <div class="nv-dev-glass-stat"><span>7-day spend</span><strong><?= $dwE(nv_dev_fmt_currency($dw7dLocal, $dwCurrency)) ?></strong></div>
            </div>
            <button type="button" class="nv-dwal-primary" id="nv-dwal-open-topup"><?= $dwActiveEnv === 'live' ? '+ Fund wallet' : '+ Test funds' ?></button>
        </div>
    </section>

    <div class="nv-dwal-grid">
        <section class="nv-dwal-card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:6px">
                <h2 class="nv-dwal-h2" style="margin:0">Balance health check</h2>
                <span class="nv-dwal-pill <?= $dwSufficient ? 'nv-dwal-pill--good' : 'nv-dwal-pill--warn' ?>" id="nv-dwal-health-pill"><?= $dwSufficient ? 'Sufficient for 7+ days' : 'Low balance warning' ?></span>
            </div>
            <p class="nv-dwal-p">If your live order wallet runs out, new <code>POST /v1/orders</code> calls immediately return <code>402 insufficient_balance</code> without charging customers.</p>
            <div class="nv-dwal-formula" id="nv-dwal-formula">Recent 7-day spend = <?= $dwE(nv_dev_fmt_currency($dwDailyLocal, $dwCurrency)) ?>/day x 7 = <?= $dwE(nv_dev_fmt_currency($dw7dLocal, $dwCurrency)) ?> | Available = <?= $dwE(nv_dev_fmt_currency($dwBalance, $dwCurrency)) ?></div>
        </section>

        <section class="nv-dwal-card">
            <form id="nv-dwal-autotopup-form">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                    <h2 class="nv-dwal-h2" style="margin:0">Auto top-up</h2>
                    <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;cursor:pointer;color:var(--nv-ink,#111318)"><input type="checkbox" id="nv-dwal-auto-on" <?= $dwAutoOn ? 'checked' : '' ?>> Enabled</label>
                </div>
                <p class="nv-dwal-p">Automatically refill your <?= $dwE($dwCurrency) ?> wallet when it drops below your threshold.</p>
                <div class="nv-dwal-formgrid">
                    <div class="nv-dwal-field"><label for="nv-dwal-auto-thresh">Threshold (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-auto-thresh" value="<?= $dwE((string) $dwAutoThresh) ?>" min="1" step="any"></div>
                    <div class="nv-dwal-field"><label for="nv-dwal-auto-amt">Refill amount (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-auto-amt" value="<?= $dwE((string) $dwAutoAmount) ?>" min="1" step="any"></div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:12px"><button type="submit" class="nv-dwal-btn">Save auto top-up</button></div>
            </form>
        </section>
    </div>

    <section class="nv-dwal-card" style="padding:0;overflow:hidden">
        <div style="padding:16px 20px;border-bottom:1px solid var(--nv-line,#e8e9ec)">
            <h2 class="nv-dwal-h2" style="margin:0">Order wallet ledger</h2>
            <p class="nv-dwal-p">Completed top-ups include downloadable receipts. Timestamps are stored in UTC and displayed local.</p>
        </div>
        <div class="nv-dwal-tblwrap">
            <table class="nv-dwal-tbl">
                <thead><tr><th>Reference</th><th>Description</th><th>Date (local)</th><th>Status</th><th style="text-align:right">Amount (<?= $dwE($dwCurrency) ?>)</th><th style="text-align:right">Receipt</th></tr></thead>
                <tbody id="nv-dwal-ledger-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Funding Modal (Test simulator OR Live 3-rail funding) -->
<div class="nv-dwal-modal" id="nv-dwal-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dwal-dialog">
        <div class="nv-dwal-diner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px">
                <h2 class="nv-dwal-h2" style="margin:0;font-size:17px"><?= $dwActiveEnv === 'live' ? 'Fund live ' . $dwE($dwCurrency) . ' wallet' : 'Sandbox funding simulator' ?></h2>
                <button type="button" class="nv-dwal-btn" id="nv-dwal-cancel">Close</button>
            </div>

            <?php if ($dwActiveEnv === 'live'): ?>
                <div class="nv-dwal-rails" role="tablist">
                    <button type="button" class="nv-dwal-railbtn is-active" data-dw-rail="bank" role="tab">Bank transfer</button>
                    <button type="button" class="nv-dwal-railbtn" data-dw-rail="card" role="tab">Card checkout</button>
                    <button type="button" class="nv-dwal-railbtn" data-dw-rail="wire" role="tab">Wire proof</button>
                </div>

                <!-- Rail 1: Dedicated Virtual Account -->
                <div data-dw-rail-panel="bank">
                    <p class="nv-dwal-p" style="margin-bottom:10px">Transfer directly to your dedicated <?= $dwE($dwCurrency) ?> account (<strong><?= $dwE($dwVacc['fee']) ?></strong> · <?= $dwE($dwVacc['speed']) ?>).</p>
                    <div class="nv-dwal-vrow"><div><span>Bank name</span><strong><?= $dwE($dwVacc['bank_name']) ?></strong></div><button type="button" class="nv-dwal-btn" data-dw-copy="<?= $dwE($dwVacc['bank_name']) ?>">Copy</button></div>
                    <div class="nv-dwal-vrow"><div><span>Account number / IBAN</span><strong><?= $dwE($dwVacc['account_number']) ?></strong></div><button type="button" class="nv-dwal-btn" data-dw-copy="<?= $dwE($dwVacc['account_number']) ?>">Copy</button></div>
                    <div class="nv-dwal-vrow"><div><span><?= $dwE($dwVacc['routing_label']) ?></span><strong><?= $dwE($dwVacc['routing_value']) ?></strong></div><button type="button" class="nv-dwal-btn" data-dw-copy="<?= $dwE($dwVacc['routing_value']) ?>">Copy</button></div>
                    <div class="nv-dwal-vrow"><div><span>Beneficiary</span><strong><?= $dwE($dwVacc['account_name']) ?></strong></div></div>
                    <form id="nv-dwal-bank-confirm" style="margin-top:12px">
                        <div class="nv-dwal-field"><label for="nv-dwal-bank-amt">Amount sent (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-bank-amt" min="<?= $dwE((string) $dwMinTopup) ?>" step="any" value="<?= $dwE((string) ($dwPresets[1] ?? $dwMinTopup)) ?>" required></div>
                        <button type="submit" class="nv-dwal-primary" style="width:100%;margin-top:12px">I have sent this transfer</button>
                    </form>
                </div>

                <!-- Rail 2: Card Checkout (1.5% fee breakdown) -->
                <div data-dw-rail-panel="card" hidden>
                    <p class="nv-dwal-p">Instant funding by debit/corporate card. Fee breakdown shown before charging.</p>
                    <div class="nv-dwal-presets">
                        <?php foreach ($dwPresets as $pr): ?>
                            <button type="button" class="nv-dwal-btn" data-dw-preset="<?= $dwE((string) $pr) ?>"><?= $dwE(nv_dev_fmt_currency((float) $pr, $dwCurrency)) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <form id="nv-dwal-topup-form">
                        <div class="nv-dwal-field"><label for="nv-dwal-topup-amt">Deposit amount (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-topup-amt" min="<?= $dwE((string) $dwMinTopup) ?>" step="any" value="<?= $dwE((string) ($dwPresets[1] ?? $dwMinTopup)) ?>" required></div>
                        <div class="nv-dwal-breakdown">
                            <div><span>Deposit amount</span><strong id="nv-dwal-bd-amt">-</strong></div>
                            <div><span>Processing fee (1.5%)</span><strong id="nv-dwal-bd-fee">-</strong></div>
                            <div style="border-top:1px solid var(--nv-line);padding-top:4px"><span>Net credited to wallet</span><strong id="nv-dwal-bd-net">-</strong></div>
                        </div>
                        <button type="submit" class="nv-dwal-primary" style="width:100%">Pay &amp; credit wallet</button>
                    </form>
                </div>

                <!-- Rail 3: Wire Transfer Proof -->
                <div data-dw-rail-panel="wire" hidden>
                    <p class="nv-dwal-p" style="margin-bottom:10px">For high-volume transfers via SWIFT (<strong><?= $dwE($dwVacc['swift']) ?></strong>). Funds credit as Pending verification until reconciled.</p>
                    <form id="nv-dwal-wire-form">
                        <div class="nv-dwal-field" style="margin-bottom:10px"><label for="nv-dwal-wire-amt">Transfer amount (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-wire-amt" min="<?= $dwE((string) $dwMinTopup) ?>" step="any" required></div>
                        <div class="nv-dwal-field" style="margin-bottom:10px"><label for="nv-dwal-wire-ref">Bank wire reference</label><input type="text" class="nv-dwal-input nv-dwal-mono" id="nv-dwal-wire-ref" placeholder="e.g. WIRE-2026-88412" required></div>
                        <button type="submit" class="nv-dwal-primary" style="width:100%">Submit transfer proof</button>
                    </form>
                </div>
            <?php else: ?>
                <p class="nv-dwal-p" style="margin-top:6px">No real money moves in Test mode. Add simulated funds, trigger a low-balance warning, or reset.</p>
                <div class="nv-dwal-presets">
                    <?php foreach ($dwPresets as $pr): ?>
                        <button type="button" class="nv-dwal-btn" data-dw-preset="<?= $dwE((string) $pr) ?>"><?= $dwE(nv_dev_fmt_currency((float) $pr, $dwCurrency)) ?></button>
                    <?php endforeach; ?>
                </div>
                <form id="nv-dwal-topup-form">
                    <div class="nv-dwal-field"><label for="nv-dwal-topup-amt">Simulated amount (<?= $dwE($dwCurrency) ?>)</label><input type="number" class="nv-dwal-input" id="nv-dwal-topup-amt" min="<?= $dwE((string) $dwMinTopup) ?>" step="any" value="<?= $dwE((string) ($dwPresets[1] ?? $dwMinTopup)) ?>" required></div>
                    <button type="submit" class="nv-dwal-primary" style="width:100%;margin-top:12px">Add simulated funds</button>
                </form>
                <div style="display:flex;gap:8px;margin-top:12px;padding-top:12px;border-top:1px solid var(--nv-line)">
                    <button type="button" class="nv-dwal-btn" id="nv-dwal-sim-low" style="flex:1">Simulate low balance</button>
                    <button type="button" class="nv-dwal-btn" id="nv-dwal-sim-reset" style="flex:1">Reset balance</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="nv-dwal-toast" id="nv-dwal-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $dwBootJson ?>;
    let balance = Number(BOOT.balance || 0);
    let ledger = Array.isArray(BOOT.ledger) ? BOOT.ledger.slice() : [];
    const toast = document.getElementById('nv-dwal-toast');
    let toastT = null;

    function fmt(n) { return `${BOOT.symbol}${Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: BOOT.decimals, maximumFractionDigits: BOOT.decimals })}`; }
    function esc(s) { return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }
    function fmtTime(iso) { const d = new Date(iso || ''); return isNaN(d.getTime()) ? 'Just now' : d.toLocaleString(undefined, { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }); }
    function notify(msg) { toast.textContent = msg; toast.hidden = false; if (toastT) clearTimeout(toastT); toastT = setTimeout(() => { toast.hidden = true; }, 2600); }

    function updateBreakdown() {
        const amtEl = document.getElementById('nv-dwal-topup-amt');
        const bdAmt = document.getElementById('nv-dwal-bd-amt');
        if (!amtEl || !bdAmt) return;
        const gross = Number(amtEl.value || 0);
        const fee = BOOT.activeEnv === 'live' ? Math.round(gross * 0.015 * 100) / 100 : 0;
        bdAmt.textContent = fmt(gross);
        document.getElementById('nv-dwal-bd-fee').textContent = fmt(fee);
        document.getElementById('nv-dwal-bd-net').textContent = fmt(Math.max(0, gross - fee));
    }

    function render() {
        document.getElementById('nv-dwal-bal').textContent = fmt(balance);
        const ok = balance >= Number(BOOT.est7d || 0);
        const pill = document.getElementById('nv-dwal-health-pill');
        pill.textContent = ok ? 'Sufficient for 7+ days' : 'Low balance warning';
        pill.className = `nv-dwal-pill ${ok ? 'nv-dwal-pill--good' : 'nv-dwal-pill--warn'}`;
        document.getElementById('nv-dwal-formula').textContent = `Recent 7-day spend = ${fmt(BOOT.dailyAvg)}/day x 7 = ${fmt(BOOT.est7d)} | Available = ${fmt(balance)}`;
        document.getElementById('nv-dwal-ledger-tbody').innerHTML = ledger.map((r, i) => {
            const st = String(r.status || 'Completed');
            const pCls = st === 'Completed' ? 'nv-dwal-pill--good' : (st.toLowerCase().includes('pending') ? 'nv-dwal-pill--pending' : 'nv-dwal-pill--warn');
            const showRec = (r.type === 'credit' && st === 'Completed');
            return `<tr>
                <td class="nv-dwal-mono">${esc(r.ref)}</td>
                <td>${esc(r.label)}</td>
                <td>${esc(fmtTime(r.date_utc))}</td>
                <td><span class="nv-dwal-pill ${pCls}">${esc(st)}</span></td>
                <td style="text-align:right" class="${r.type === 'credit' ? 'nv-dwal-credit' : ''}">${r.type === 'credit' ? '+' : '-'}${esc(fmt(r.amount))}</td>
                <td style="text-align:right">${showRec ? `<button type="button" class="nv-dwal-btn" data-dw-rec="${i}">Receipt</button>` : '<span style="color:var(--nv-muted);font-size:12px">-</span>'}</td>
            </tr>`;
        }).join('');
    }

    const modal = document.getElementById('nv-dwal-modal');
    document.getElementById('nv-dwal-open-topup').addEventListener('click', () => { updateBreakdown(); modal.hidden = false; });
    document.getElementById('nv-dwal-cancel').addEventListener('click', () => { modal.hidden = true; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.getElementById('nv-dwal-change-cur').addEventListener('click', () => { if (window.nvDevEnvBar && window.nvDevEnvBar.openCurrencyModal) window.nvDevEnvBar.openCurrencyModal(); });

    document.querySelectorAll('[data-dw-rail]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const r = btn.getAttribute('data-dw-rail');
            document.querySelectorAll('[data-dw-rail]').forEach((b) => b.classList.toggle('is-active', b === btn));
            document.querySelectorAll('[data-dw-rail-panel]').forEach((p) => { p.hidden = p.getAttribute('data-dw-rail-panel') !== r; });
        });
    });
    document.querySelectorAll('[data-dw-copy]').forEach((b) => b.addEventListener('click', async () => { try { await navigator.clipboard.writeText(b.getAttribute('data-dw-copy')); } catch (e) {} notify('Copied to clipboard.'); }));
    document.querySelectorAll('[data-dw-preset]').forEach((b) => b.addEventListener('click', () => { const el = document.getElementById('nv-dwal-topup-amt'); if (el) { el.value = b.getAttribute('data-dw-preset'); updateBreakdown(); } }));
    const amtInput = document.getElementById('nv-dwal-topup-amt');
    if (amtInput) amtInput.addEventListener('input', updateBreakdown);

    const topupForm = document.getElementById('nv-dwal-topup-form');
    if (topupForm) topupForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const gross = Number(document.getElementById('nv-dwal-topup-amt').value || 0);
        if (gross <= 0) return;
        const net = BOOT.activeEnv === 'live' ? Math.max(0, gross - Math.round(gross * 0.015 * 100) / 100) : gross;
        balance += net;
        ledger.unshift({ id: `WLD-${Date.now()}`, type: 'credit', rail: BOOT.activeEnv === 'live' ? 'Card checkout' : 'Sandbox top-up', label: BOOT.activeEnv === 'live' ? 'Instant card wallet funding' : 'Simulated sandbox top-up', ref: `TOP-${Math.floor(10000 + Math.random() * 89999)}`, amount: net, date_utc: new Date().toISOString(), status: 'Completed' });
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.topup', { currency: BOOT.currency, amount: gross, net });
        modal.hidden = true; render(); notify(`Credited ${fmt(net)} to your ${BOOT.currency} wallet.`);
    });

    const bankForm = document.getElementById('nv-dwal-bank-confirm');
    if (bankForm) bankForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const amt = Number(document.getElementById('nv-dwal-bank-amt').value || 0);
        if (amt <= 0) return;
        balance += amt;
        ledger.unshift({ id: `WLD-${Date.now()}`, type: 'credit', rail: 'Virtual bank account', label: `Bank transfer via ${BOOT.vacc.bank_name}`, ref: `VBT-${Math.floor(10000 + Math.random() * 89999)}`, amount: amt, date_utc: new Date().toISOString(), status: 'Completed' });
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.topup', { currency: BOOT.currency, amount: amt, rail: 'virtual_account' });
        modal.hidden = true; render(); notify(`Transfer logged: +${fmt(amt)} credited.`);
    });

    const wireForm = document.getElementById('nv-dwal-wire-form');
    if (wireForm) wireForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const amt = Number(document.getElementById('nv-dwal-wire-amt').value || 0);
        const ref = document.getElementById('nv-dwal-wire-ref').value.trim();
        if (amt <= 0 || !ref) return;
        ledger.unshift({ id: `WLD-${Date.now()}`, type: 'credit', rail: 'Wire transfer', label: 'Wire proof submitted for review', ref, amount: amt, date_utc: new Date().toISOString(), status: 'Pending verification' });
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.submit_wire', { currency: BOOT.currency, amount: amt, reference: ref });
        modal.hidden = true; wireForm.reset(); render(); notify('Wire transfer proof submitted (Pending verification).');
    });

    const lowBtn = document.getElementById('nv-dwal-sim-low');
    if (lowBtn) lowBtn.addEventListener('click', () => { balance = Math.max(0, Math.round(Number(BOOT.est7d || 0) * 0.35)); modal.hidden = true; render(); notify('Simulated low wallet balance (triggers 402 warnings).'); });
    const resetBtn = document.getElementById('nv-dwal-sim-reset');
    if (resetBtn) resetBtn.addEventListener('click', () => { balance = Number(BOOT.sandboxDefault || 0); modal.hidden = true; render(); notify('Sandbox balance reset.'); });

    document.getElementById('nv-dwal-ledger-tbody').addEventListener('click', (e) => {
        const b = e.target.closest('[data-dw-rec]');
        if (!b) return;
        const r = ledger[Number(b.getAttribute('data-dw-rec'))];
        if (!r || r.status !== 'Completed' || typeof window.nvOpenReceipt !== 'function') return;
        window.nvOpenReceipt({ inv: r.ref, order: r.ref, ref: r.ref, item: r.label, date: fmtTime(r.date_utc), method: r.rail || `${BOOT.currency} wallet`, localSub: fmt(r.amount), localFee: fmt(0), localTotal: fmt(r.amount), billedTo: BOOT.org });
    });

    document.getElementById('nv-dwal-autotopup-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.save_autotopup', { currency: BOOT.currency, enabled: document.getElementById('nv-dwal-auto-on').checked, threshold: Number(document.getElementById('nv-dwal-auto-thresh').value || 0), amount: Number(document.getElementById('nv-dwal-auto-amt').value || 0) });
        notify('Auto top-up preferences saved.');
    });

    render();
})();
</script>
