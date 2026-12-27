<?php

declare(strict_types=1);
/**
 * Agent Quick Sell POS Terminal (app/agent/pages/sell.php)
 * Consolidates all 8 demo Sell routes into one fast counter terminal:
 * - Modes: Airtime | Mobile data | Pay bill | Gift cards & Gaming | eSIM
 * - Live data synced from app/data/platform-api.php (single source of truth)
 * - Unified country-flag + phone input with searchable Country Picker Modal (#nv-asell-cmodal)
 * - Confirm number twice toggle (from agent_settings)
 * - Pay bill meter/smartcard verification (customer name hidden until Verify clicked)
 * - Live Aurora Summary Card + Instant Customer Receipt Modal (#nv-asell-rcp)
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$slugModeMap = [
    'sell/airtime'    => 'airtime',
    'sell/data'       => 'data',
    'sell/bills'      => 'bills',
    'sell/gift-cards' => 'digital',
    'sell/gaming'     => 'digital',
    'sell/digital'    => 'digital',
    'sell/esim'       => 'esim',
];
$rawMode = strtolower(trim((string) ($_GET['mode'] ?? ($slugModeMap[$requestedSlug] ?? 'airtime'))));
$activeMode = in_array($rawMode, ['airtime', 'data', 'bills', 'digital', 'esim'], true) ? $rawMode : 'airtime';

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

// Live platform registries via single facade (app/data/platform-api.php)
$telecomCountries = nv_platform_telecom(null, '../');
$defaultCc = (isset($nvAgentDefaultCountry) && isset($telecomCountries[$nvAgentDefaultCountry]))
    ? $nvAgentDefaultCountry
    : (isset($telecomCountries['NG']) ? 'NG' : (string) array_key_first($telecomCountries));

// Optional pre-fill from ?phone= query param (e.g. Quick sell from customers.php)
$prefillPhoneRaw = trim((string) ($_GET['phone'] ?? ''));
$prefillPhoneLocal = '';
if ($prefillPhoneRaw !== '') {
    $prefillPhoneLocal = $prefillPhoneRaw;
    if (str_starts_with($prefillPhoneRaw, '+')) {
        $bestCc = '';
        $bestDialLen = 0;
        $compactRaw = preg_replace('/\s+/', '', $prefillPhoneRaw);
        foreach ($telecomCountries as $ccKey => $ctMeta) {
            $dial = preg_replace('/\s+/', '', (string) ($ctMeta['dial'] ?? ''));
            if ($dial !== '' && str_starts_with($compactRaw, $dial) && strlen($dial) > $bestDialLen) {
                $bestDialLen = strlen($dial);
                $bestCc = (string) $ccKey;
            }
        }
        if ($bestCc !== '') {
            $defaultCc = $bestCc;
            $dialRaw = (string) ($telecomCountries[$bestCc]['dial'] ?? '');
            $prefillPhoneLocal = trim((string) preg_replace('/^' . preg_quote($dialRaw, '/') . '\s*/', '', $prefillPhoneRaw));
            if ($prefillPhoneLocal === $prefillPhoneRaw) {
                $prefillPhoneLocal = trim(substr($compactRaw, $bestDialLen));
            }
        }
    }
}

$defaultCountry = $telecomCountries[$defaultCc] ?? [];
$defaultOperators = $defaultCountry['operators'] ?? [];
$defaultOp = $defaultOperators[0] ?? [];
$defaultOpComm = (float) ($defaultOp['airtime']['commission_pct'] ?? 2.5);
$defaultOpPresets = $defaultOp['airtime']['presets_usd'] ?? [2, 5, 10, 20, 50];
$defaultAmtIdx = isset($defaultOpPresets[2]) ? 2 : 0;
$defaultAirtimeUsd = (float) ($defaultOpPresets[$defaultAmtIdx] ?? 10.0);
$defaultBundles = $defaultOp['data_plans'] ?? [];
$defaultBundleIdx = isset($defaultBundles[1]) ? 1 : 0;
$defaultBundle = $defaultBundles[$defaultBundleIdx] ?? null;

$billCatComm = isset($nvAgentBillCatComm) && is_array($nvAgentBillCatComm)
    ? $nvAgentBillCatComm
    : [
        'electricity' => 2.5,
        'cable-tv'    => 3.0,
        'internet'    => 3.5,
        'water'       => 2.5,
    ];
$billProviders = [];
foreach (nv_platform_bills(null, '../') as $bp) {
    $cat = (string) ($bp['cat'] ?? '');
    $bp['comm'] = $billCatComm[$cat] ?? 2.5;
    $billProviders[] = $bp;
}
$initialBillers = array_values(array_filter(
    $billProviders,
    static fn(array $p): bool => strtoupper((string) ($p['cc'] ?? '')) === $defaultCc
));
$initialBillFallback = false;
if (!$initialBillers) {
    $initialBillers = $billProviders;
    $initialBillFallback = true;
}
$firstBiller = $initialBillers[0] ?? null;

$digitalProducts = nv_platform_gift_cards('../');

$esimCommPct = 6.0;
$esimPlans = [];
$esimScopeCounts = ['all' => 0, 'country' => 0, 'regional' => 0, 'global' => 0];
foreach (nv_platform_esims(null, '../') as $ep) {
    $scope = strtolower((string) ($ep['scope'] ?? 'country'));
    if (isset($esimScopeCounts[$scope])) {
        $esimScopeCounts[$scope]++;
    }
    $esimScopeCounts['all']++;
    $dataLabel = ((float) ($ep['data_gb'] ?? 0) > 0)
        ? (rtrim(rtrim(number_format((float) $ep['data_gb'], 1, '.', ''), '0'), '.') . ' GB')
        : 'Unlimited';
    $ep['data_label'] = $dataLabel;
    $ep['validity_label'] = ((int) ($ep['days'] ?? 0)) . ' days';
    $ep['comm'] = $esimCommPct;
    $ep['network_text'] = implode(', ', (array) ($ep['networks'] ?? []));
    $esimPlans[] = $ep;
}
$defaultEsimIdx = 0;
foreach ($esimPlans as $ei => $ep) {
    if (($ep['slug'] ?? '') === 'europe-10gb-30-days') {
        $defaultEsimIdx = $ei;
        break;
    }
}
$defaultEsim = $esimPlans[$defaultEsimIdx] ?? null;

$walletOptions = array_values(array_filter($nvAgentWallets, static fn($w) => (float) ($w['amount'] ?? 0) > 0));
$defaultWalletCode = strtoupper((string) ($nvAgentDefaultWallet ?? 'NGN'));
$walletState = array_map(static fn(array $w): array => [
    'code'     => strtoupper((string) ($w['code'] ?? 'USD')),
    'name'     => (string) ($w['name'] ?? ($w['code'] ?? 'USD')),
    'symbol'   => (string) ($w['symbol'] ?? ''),
    'decimals' => (int) ($w['decimals'] ?? 2),
    'rate'     => (float) ($w['rate'] ?? 1.0),
    'amount'   => (float) ($w['amount'] ?? 0.0),
    'pending'  => (float) ($w['pending'] ?? 0.0),
    'reserved' => (float) ($w['reserved'] ?? 0.0),
], $walletOptions);
$hasDefaultInOpts = false;
foreach ($walletState as $__ws) {
    if ($__ws['code'] === $defaultWalletCode) {
        $hasDefaultInOpts = true;
        break;
    }
}
if (!$hasDefaultInOpts && !empty($walletState)) {
    $defaultWalletCode = $walletState[0]['code'];
}

$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<style>
.nv-asell-phone {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    border: 1.5px solid var(--nv-line);
    border-radius: 12px;
    background: var(--nv-card);
    overflow: hidden;
    transition: border-color .15s ease;
}
.nv-asell-phone:focus-within { border-color: var(--nv-brand-blue); }
.nv-asell-cbtn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 0 12px;
    border: 0;
    border-right: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    height: 44px;
}
.nv-asell-cbtn--pill {
    border: 1.5px solid var(--nv-line);
    border-radius: 10px;
    height: 36px;
    padding: 0 10px;
    font-size: 12.5px;
}
.nv-asell-cbtn--pill:hover { border-color: var(--nv-brand-blue); }
.nv-asell-phone input {
    border: 0 !important;
    background: transparent !important;
    height: 44px;
    padding: 0 12px;
    width: 100%;
    font-size: 14px;
    color: var(--nv-ink);
    outline: none;
}

.nv-asell-flagbox {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 16px;
    border-radius: 3px;
    overflow: hidden;
    flex: 0 0 22px;
    background: var(--nv-line);
}
.nv-asell-flagbox img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.nv-asell-flagfb {
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: .02em;
    color: var(--nv-ink);
    line-height: 1;
}

.nv-asell-oplogo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    overflow: hidden;
    flex: 0 0 32px;
    background: #fff;
    border: 1px solid rgba(15, 23, 42, 0.08);
}
.nv-asell-oplogo img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    display: block;
}
.nv-asell-oplogo--mono {
    color: #fff;
    border-color: transparent;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .02em;
}

.nv-asell-nets {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}
@media (max-width: 560px) { .nv-asell-nets { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.nv-asell-net {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-ink);
    text-align: left;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
    min-width: 0;
}
.nv-asell-net.is-active {
    border-color: var(--nv-accent);
    background: rgba(255, 138, 0, 0.08);
}
.nv-asell-net span:last-child { min-width: 0; }
.nv-asell-net b { display: block; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-asell-net small { display: block; font-size: 11px; color: #0A8F5E; font-weight: 600; }

.nv-asell-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.nv-asell-chip {
    height: 36px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
}
.nv-asell-chip.is-active {
    border-color: var(--nv-accent);
    background: rgba(255, 138, 0, 0.1);
    color: var(--nv-accent);
}

.nv-asell-grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
@media (max-width: 560px) { .nv-asell-grid2 { grid-template-columns: minmax(0, 1fr); } }
.nv-asell-plan {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    text-align: left;
    cursor: pointer;
    position: relative;
}
.nv-asell-plan[hidden] { display: none !important; }
.nv-asell-plan.is-active {
    border-color: var(--nv-accent);
    background: rgba(255, 138, 0, 0.08);
}
.nv-asell-plan__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.nv-asell-plan strong { font-size: 13.5px; color: var(--nv-ink); }
.nv-asell-plan span { font-size: 12px; color: var(--nv-muted); }
.nv-asell-plan b { font-size: 14px; color: var(--nv-ink); margin-top: 2px; font-variant-numeric: tabular-nums; }
.nv-asell-plan__badge {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    padding: 2px 6px;
    border-radius: 999px;
    background: rgba(43, 91, 255, 0.1);
    color: var(--nv-brand-blue);
    flex: 0 0 auto;
}

.nv-asell-note {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 10px;
    background: rgba(43, 91, 255, 0.07);
    border: 1px solid rgba(43, 91, 255, 0.18);
    color: var(--nv-ink);
    font-size: 12.5px;
}
.nv-asell-note[hidden] { display: none !important; }

.nv-asell-billhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}

.nv-asell-esimwrap {
    max-height: 410px;
    overflow-y: auto;
    padding-right: 2px;
}

.nv-asell-verified {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 13px;
    border-radius: 11px;
    background: rgba(10, 143, 94, 0.1);
    border: 1px solid rgba(10, 143, 94, 0.25);
    color: #0A8F5E;
    font-size: 13px;
    font-weight: 600;
}
.nv-asell-verified[hidden] { display: none !important; }

.nv-asell-checklist {
    margin: 14px 0 0;
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-asell-checklist h3 { margin: 0 0 8px; font-size: 13.5px; font-weight: 700; color: var(--nv-ink); }
.nv-asell-checklist ol { margin: 0; padding-left: 18px; font-size: 12.5px; color: var(--nv-muted); line-height: 1.7; }

.nv-asell-clist { display: flex; flex-direction: column; gap: 6px; margin-top: 12px; max-height: 340px; overflow-y: auto; }
.nv-asell-copt {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 12px; border-radius: 10px;
    border: 1px solid var(--nv-line); background: var(--nv-card); color: var(--nv-ink);
    cursor: pointer; font-size: 13.5px;
    width: 100%;
    text-align: left;
}
.nv-asell-copt:hover { border-color: var(--nv-brand-blue); }
.nv-asell-copt.is-active { border-color: var(--nv-accent); background: rgba(255, 138, 0, 0.08); }
.nv-asell-copt__left { display: inline-flex; align-items: center; gap: 10px; min-width: 0; }
</style>

<div class="nv-ov" id="nv-asell-page">
    <nav class="nv-tabs" role="tablist" aria-label="Quick sell mode">
        <button type="button" class="nv-tabs__item<?= $activeMode === 'airtime' ? ' is-active' : '' ?>" data-asell-mode="airtime" role="tab" aria-selected="<?= $activeMode === 'airtime' ? 'true' : 'false' ?>">Airtime</button>
        <button type="button" class="nv-tabs__item<?= $activeMode === 'data' ? ' is-active' : '' ?>" data-asell-mode="data" role="tab" aria-selected="<?= $activeMode === 'data' ? 'true' : 'false' ?>">Mobile data</button>
        <button type="button" class="nv-tabs__item<?= $activeMode === 'bills' ? ' is-active' : '' ?>" data-asell-mode="bills" role="tab" aria-selected="<?= $activeMode === 'bills' ? 'true' : 'false' ?>">Pay bill</button>
        <button type="button" class="nv-tabs__item<?= $activeMode === 'digital' ? ' is-active' : '' ?>" data-asell-mode="digital" role="tab" aria-selected="<?= $activeMode === 'digital' ? 'true' : 'false' ?>">Gift cards &amp; Gaming</button>
        <button type="button" class="nv-tabs__item<?= $activeMode === 'esim' ? ' is-active' : '' ?>" data-asell-mode="esim" role="tab" aria-selected="<?= $activeMode === 'esim' ? 'true' : 'false' ?>">eSIM</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div class="nv-rcg-grid">
        <!-- Left: POS Entry Card -->
        <section class="nv-card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px">
                <div>
                    <h2 class="nv-card__title" style="margin:0" id="nv-asell-heading">Counter POS terminal</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Float available: <strong id="nv-asell-floatavail"><?= nv_fmt_local((float) $nvAgentProfile['float_avail_usd']) ?></strong> &middot; Branch: <?= $esc((string) $nvAgentProfile['branch_primary']) ?></p>
                </div>
                <select id="nv-asell-custfill" class="nv-mkt-sort" style="height:36px;max-width:210px" aria-label="Autofill saved customer">
                    <option value="">Autofill customer...</option>
                    <?php foreach ($nvAgentCustomers as $c): ?>
                        <option value="<?= $esc((string) $c['phone']) ?>" data-name="<?= $esc((string) $c['name']) ?>">
                            <?= $esc($c['name'] . ' (' . $c['orders'] . ' orders)') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <form id="nv-asell-form" style="display:flex;flex-direction:column;gap:16px">
                <!-- Shared Phone Input (Airtime & Data) -->
                <div id="nv-asell-phone-sec"<?= in_array($activeMode, ['airtime', 'data'], true) ? '' : ' hidden' ?>>
                    <label class="nv-field__label" for="nv-asell-num">Customer phone number</label>
                    <div class="nv-asell-phone">
                        <button type="button" class="nv-asell-cbtn" id="nv-asell-ctrig" data-asell-open-cmodal aria-label="Select country code">
                            <span class="nv-asell-flagbox" id="nv-asell-cflag">
                                <?php if (!empty($defaultCountry['flag'])): ?>
                                    <img src="<?= $esc((string) $defaultCountry['flag']) ?>" alt="<?= $esc($defaultCc) ?>" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                    <span class="nv-asell-flagfb" hidden><?= $esc($defaultCc) ?></span>
                                <?php else: ?>
                                    <span class="nv-asell-flagfb"><?= $esc($defaultCc) ?></span>
                                <?php endif; ?>
                            </span>
                            <span id="nv-asell-cdial"><?= $esc((string) ($defaultCountry['dial'] ?? '+234')) ?></span>
                            <span aria-hidden="true">&#9662;</span>
                        </button>
                        <input type="tel" id="nv-asell-num" placeholder="<?= $esc((string) ($defaultCountry['example'] ?? '803 551 0912')) ?>" value="<?= $esc($prefillPhoneLocal) ?>" autocomplete="off">
                    </div>

                    <label style="display:inline-flex;align-items:center;gap:8px;margin-top:10px;font-size:12.5px;color:var(--nv-muted);cursor:pointer">
                        <input type="checkbox" id="nv-asell-dblchk" checked>
                        Confirm number twice before charging float
                    </label>
                    <div id="nv-asell-confirmwrap" style="margin-top:8px">
                        <input type="tel" id="nv-asell-num2" class="nv-input" placeholder="Re-enter phone number to confirm" value="<?= $esc($prefillPhoneLocal) ?>">
                    </div>

                    <div style="margin-top:14px">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px">
                            <label class="nv-field__label" style="margin:0">Select network provider</label>
                            <small class="nv-muted" id="nv-asell-netmeta"><?= $esc((string) ($defaultCountry['name'] ?? 'Nigeria')) ?> &middot; <?= count($defaultOperators) ?> operators</small>
                        </div>
                        <div class="nv-asell-nets" id="nv-asell-nets">
                            <?php foreach ($defaultOperators as $i => $op):
                                $opComm = (float) ($op['airtime']['commission_pct'] ?? 2.5);
                                $opLogo = (string) ($op['logo'] ?? '');
                                $opBg   = (string) ($op['bg'] ?? ($op['color'] ?? '#2B5BFF'));
                                $opMono = (string) ($op['mono'] ?? strtoupper(substr((string) ($op['name'] ?? 'OP'), 0, 2)));
                            ?>
                                <button type="button" class="nv-asell-net<?= $i === 0 ? ' is-active' : '' ?>" data-asell-net="<?= $esc((string) $op['id']) ?>" data-netname="<?= $esc((string) $op['name']) ?>" data-comm="<?= $opComm ?>">
                                    <?php if ($opLogo !== ''): ?>
                                        <span class="nv-asell-oplogo" data-bg="<?= $esc($opBg) ?>" data-mono="<?= $esc($opMono) ?>">
                                            <img src="<?= $esc($opLogo) ?>" alt="<?= $esc((string) $op['name']) ?>" onerror="const p=this.parentElement;p.classList.add('nv-asell-oplogo--mono');p.style.background=p.dataset.bg;p.textContent=p.dataset.mono;">
                                        </span>
                                    <?php else: ?>
                                        <span class="nv-asell-oplogo nv-asell-oplogo--mono" style="background:<?= $esc($opBg) ?>"><?= $esc($opMono) ?></span>
                                    <?php endif; ?>
                                    <span><b><?= $esc((string) $op['name']) ?></b><small>+<?= number_format($opComm, 1) ?>% comm.</small></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Airtime Amount Panel -->
                <div data-asell-panel="airtime"<?= $activeMode === 'airtime' ? '' : ' hidden' ?>>
                    <label class="nv-field__label">Quick amount</label>
                    <div class="nv-asell-chips" id="nv-asell-amtchips">
                        <?php foreach ($defaultOpPresets as $idx => $amt): ?>
                            <button type="button" class="nv-asell-chip<?= $idx === $defaultAmtIdx ? ' is-active' : '' ?>" data-asell-amt="<?= (float) $amt ?>"><?= nv_fmt_local((float) $amt) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:12px">
                        <label class="nv-field__label" for="nv-asell-custom">Custom amount (USD base)</label>
                        <input type="number" id="nv-asell-custom" class="nv-input" min="0.1" step="0.01" value="<?= number_format($defaultAirtimeUsd, 2, '.', '') ?>">
                    </div>
                </div>

                <!-- Mobile Data Panel -->
                <div data-asell-panel="data"<?= $activeMode === 'data' ? '' : ' hidden' ?>>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px">
                        <label class="nv-field__label" style="margin:0">Choose data bundle</label>
                        <small class="nv-muted" id="nv-asell-bundlemeta"><?= $esc((string) ($defaultOp['name'] ?? '')) ?> &middot; <?= count($defaultBundles) ?> plans</small>
                    </div>
                    <div class="nv-asell-grid2" id="nv-asell-bundles">
                        <?php foreach ($defaultBundles as $i => $b):
                            $bLabel = (string) ($b['label'] ?? '') . ' · ' . (string) ($b['validity'] ?? '');
                            $bUsd = (float) ($b['price_usd'] ?? 0);
                            $bPopular = !empty($b['popular']);
                        ?>
                            <button type="button" class="nv-asell-plan<?= $i === $defaultBundleIdx ? ' is-active' : '' ?>" data-asell-bundle="<?= $esc($bLabel) ?>" data-usd="<?= $bUsd ?>" data-comm="<?= $defaultOpComm ?>">
                                <div class="nv-asell-plan__top">
                                    <strong><?= $esc((string) ($b['label'] ?? '')) ?></strong>
                                    <?php if ($bPopular): ?><span class="nv-asell-plan__badge">Popular</span><?php endif; ?>
                                </div>
                                <span><?= $esc((string) ($b['validity'] ?? '') . ' · ' . (string) ($b['tier'] ?? 'Data')) ?> &middot; +<?= number_format($defaultOpComm, 1) ?>% comm.</span>
                                <b><?= nv_fmt_local($bUsd) ?></b>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Pay Bill Panel -->
                <div data-asell-panel="bills"<?= $activeMode === 'bills' ? '' : ' hidden' ?>>
                    <div class="nv-asell-billhead">
                        <span class="nv-muted" style="font-size:12.5px">Showing billers for selected country</span>
                        <button type="button" class="nv-asell-cbtn nv-asell-cbtn--pill" id="nv-asell-bill-ctrig" data-asell-open-cmodal aria-label="Change bill country">
                            <span class="nv-asell-flagbox" id="nv-asell-bill-cflag">
                                <?php if (!empty($defaultCountry['flag'])): ?>
                                    <img src="<?= $esc((string) $defaultCountry['flag']) ?>" alt="<?= $esc($defaultCc) ?>" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                    <span class="nv-asell-flagfb" hidden><?= $esc($defaultCc) ?></span>
                                <?php else: ?>
                                    <span class="nv-asell-flagfb"><?= $esc($defaultCc) ?></span>
                                <?php endif; ?>
                            </span>
                            <span id="nv-asell-bill-cname"><?= $esc((string) ($defaultCountry['name'] ?? 'Nigeria')) ?></span>
                            <span aria-hidden="true">&#9662;</span>
                        </button>
                    </div>
                    <div class="nv-asell-note" id="nv-asell-billnote"<?= $initialBillFallback ? '' : ' hidden' ?> style="margin-bottom:12px">
                        <span>No country-specific billers configured for this market yet. Showing all <?= count($billProviders) ?> billers.</span>
                    </div>
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-asell-biller">Utility / TV biller</label>
                            <select id="nv-asell-biller" class="nv-input">
                                <?php foreach ($initialBillers as $bl): ?>
                                    <option value="<?= $esc((string) $bl['slug']) ?>" data-label="<?= $esc((string) $bl['idLabel']) ?>" data-comm="<?= (float) $bl['comm'] ?>" data-fee="<?= (float) ($bl['fee_usd'] ?? 0) ?>" data-bname="<?= $esc((string) $bl['name']) ?>" data-cc="<?= $esc((string) $bl['cc']) ?>" data-cat="<?= $esc((string) $bl['cat']) ?>">
                                        <?= $esc($bl['name'] . ' (+' . number_format((float) $bl['comm'], 1) . '%)') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-asell-meter" id="nv-asell-meter-lbl"><?= $esc((string) ($firstBiller['idLabel'] ?? 'Meter number')) ?></label>
                            <div style="display:flex;gap:8px">
                                <input type="text" id="nv-asell-meter" class="nv-input" placeholder="04182290118">
                                <button type="button" class="nv-btn-ghost" id="nv-asell-verify" style="flex:0 0 auto;height:44px;padding:0 14px">Verify</button>
                            </div>
                        </div>
                    </div>
                    <div class="nv-asell-verified" id="nv-asell-verified" hidden style="margin-top:10px">
                        <span id="nv-asell-vname">Verified customer</span>
                        <span>Active account</span>
                    </div>
                    <div id="nv-asell-billpkgwrap" hidden style="margin-top:12px">
                        <label class="nv-field__label">Select package</label>
                        <div class="nv-asell-chips" id="nv-asell-billpkgs"></div>
                    </div>
                    <div style="margin-top:12px">
                        <label class="nv-field__label" for="nv-asell-billamt">Payment amount (USD base)</label>
                        <input type="number" id="nv-asell-billamt" class="nv-input" min="0.5" step="0.01" value="35">
                        <small class="nv-muted" id="nv-asell-billfee-note" style="display:block;margin-top:4px;font-size:12px"></small>
                    </div>
                </div>

                <!-- Gift Cards & Gaming Panel -->
                <div data-asell-panel="digital"<?= $activeMode === 'digital' ? '' : ' hidden' ?>>
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-asell-digprod">Select brand / product</label>
                            <select id="nv-asell-digprod" class="nv-input">
                                <?php foreach ($digitalProducts as $dp): ?>
                                    <option value="<?= $esc((string) $dp['sku']) ?>" data-name="<?= $esc((string) $dp['name']) ?>" data-comm="<?= (float) $dp['margin_pct'] ?>" data-denoms="<?= $esc((string) json_encode($dp['denominations'])) ?>">
                                        <?= $esc($dp['name'] . ' (+' . number_format((float) $dp['margin_pct'], 1) . '%)') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-asell-digemail">Customer email (for code delivery)</label>
                            <input type="email" id="nv-asell-digemail" class="nv-input" placeholder="customer@example.com">
                        </div>
                    </div>
                    <div style="margin-top:12px">
                        <label class="nv-field__label">Choose denomination</label>
                        <div class="nv-asell-chips" id="nv-asell-digdenoms"></div>
                    </div>
                </div>

                <!-- eSIM Panel -->
                <div data-asell-panel="esim"<?= $activeMode === 'esim' ? '' : ' hidden' ?>>
                    <div style="margin-bottom:12px">
                        <label class="nv-field__label" for="nv-asell-esimemail">Traveler email (for QR delivery)</label>
                        <input type="email" id="nv-asell-esimemail" class="nv-input" placeholder="traveler@example.com">
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-bottom:10px">
                        <label class="nv-field__label" style="margin:0">Select travel eSIM plan</label>
                        <div class="nv-asell-chips" id="nv-asell-esimscopes">
                            <button type="button" class="nv-asell-chip is-active" data-esim-scope="all" style="height:30px;padding:0 10px;font-size:12px">All (<?= $esimScopeCounts['all'] ?>)</button>
                            <button type="button" class="nv-asell-chip" data-esim-scope="country" style="height:30px;padding:0 10px;font-size:12px">Local (<?= $esimScopeCounts['country'] ?>)</button>
                            <button type="button" class="nv-asell-chip" data-esim-scope="regional" style="height:30px;padding:0 10px;font-size:12px">Regional (<?= $esimScopeCounts['regional'] ?>)</button>
                            <button type="button" class="nv-asell-chip" data-esim-scope="global" style="height:30px;padding:0 10px;font-size:12px">Global (<?= $esimScopeCounts['global'] ?>)</button>
                        </div>
                    </div>
                    <div class="nv-asell-esimwrap">
                        <div class="nv-asell-grid2" id="nv-asell-esimgrid">
                            <?php foreach ($esimPlans as $i => $ep):
                                $epSummary = $ep['name'] . ' · ' . $ep['validity_label'];
                                $epSub = $ep['data_label'] . ' · ' . $ep['validity_label'] . ($ep['network_text'] !== '' ? ' · ' . $ep['network_text'] : '');
                            ?>
                                <button type="button" class="nv-asell-plan<?= $i === $defaultEsimIdx ? ' is-active' : '' ?>" data-asell-esim="<?= $esc($epSummary) ?>" data-scope="<?= $esc((string) $ep['scope']) ?>" data-usd="<?= (float) $ep['price'] ?>" data-comm="<?= $esimCommPct ?>">
                                    <div class="nv-asell-plan__top">
                                        <strong><?= $esc((string) $ep['destination']) ?></strong>
                                        <span class="nv-asell-plan__badge"><?= $esc(ucfirst((string) $ep['scope'])) ?></span>
                                    </div>
                                    <span><?= $esc($epSub) ?> &middot; +<?= number_format($esimCommPct, 1) ?>% comm.</span>
                                    <b><?= nv_fmt_local((float) $ep['price']) ?></b>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <!-- Right: NESVRA Aurora Live Summary + Sale Checklist -->
        <div>
            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">LIVE SALE SUMMARY</span>
                    <span class="nv-pill is-good" id="nv-asell-cpill">+<?= number_format($defaultOpComm, 1) ?>% comm.</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Collect from customer</small>
                    <b id="nv-asell-tot"><?= nv_fmt_local($defaultAirtimeUsd) ?></b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Service</span><b id="nv-asell-sumsvc"><?= $esc((string) ($defaultOp['name'] ?? 'MTN Nigeria') . ' Airtime') ?></b></div>
                    <div id="nv-asell-feerow" hidden><span>Provider fee</span><b id="nv-asell-fee"><?= nv_fmt_local(0) ?></b></div>
                    <div><span>Float debit</span><b id="nv-asell-debit"><?= nv_fmt_local($defaultAirtimeUsd - ($defaultAirtimeUsd * $defaultOpComm / 100)) ?></b></div>
                    <div><span>Instant commission</span><b id="nv-asell-comm" style="color:#0A8F5E">+<?= nv_fmt_local($defaultAirtimeUsd * $defaultOpComm / 100) ?></b></div>
                    <div><span>Wallet debit</span><b id="nv-asell-natdebit"><?= nv_fmt_local($defaultAirtimeUsd - ($defaultAirtimeUsd * $defaultOpComm / 100)) ?></b></div>
                    <div><span>Wallet balance</span><b id="nv-asell-natbal"></b></div>
                </div>
                <div style="margin-bottom:12px">
                    <label class="nv-field__label" for="nv-asell-wallet" style="font-size:11.5px">Charge float wallet</label>
                    <select id="nv-asell-wallet" class="nv-input" style="height:38px">
                        <?php foreach ($walletState as $w): ?>
                            <option value="<?= $esc((string) $w['code']) ?>"<?= $w['code'] === $defaultWalletCode ? ' selected' : '' ?>>
                                <?= $esc($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="nv-asell-balwarn" hidden style="margin-bottom:12px;padding:9px 11px;border-radius:10px;background:rgba(220,38,38,0.14);border:1px solid rgba(220,38,38,0.4);color:#FCA5A5;font-size:12px;font-weight:600;line-height:1.4"></div>
                <button type="submit" form="nv-asell-form" id="nv-asell-submit" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Complete sale</button>
            </section>

            <div class="nv-asell-checklist">
                <h3>Counter sale checklist</h3>
                <ol>
                    <li>Read the phone number, meter ID, or email back to the customer.</li>
                    <li>Confirm the selected network provider or brand region.</li>
                    <li>Collect payment from the customer before submitting.</li>
                    <li>Print or SMS the instant receipt after completion.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Searchable Country Picker Modal -->
<div class="nv-modal" id="nv-asell-cmodal" hidden>
    <div class="nv-modal__backdrop" data-asell-cclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-asell-cmtitle" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close country modal" data-asell-cclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <h3 class="nv-modal__title" id="nv-asell-cmtitle" style="margin:0 0 10px">Select country (<?= count($telecomCountries) ?> markets)</h3>
        <input type="search" id="nv-asell-csearch" class="nv-input" placeholder="Search country, ISO code, or dial code...">
        <div class="nv-asell-clist" id="nv-asell-clist">
            <?php foreach ($telecomCountries as $cc => $ct):
                $ctFlag = (string) ($ct['flag'] ?? '');
                $ctName = (string) ($ct['name'] ?? $cc);
                $ctDial = (string) ($ct['dial'] ?? '');
                $ctOpsCount = count($ct['operators'] ?? []);
                $ctQuery = strtolower($ctName . ' ' . $ctDial . ' ' . $cc . ' ' . (string) ($ct['currency'] ?? ''));
            ?>
                <button type="button" class="nv-asell-copt<?= $cc === $defaultCc ? ' is-active' : '' ?>" data-cc="<?= $esc((string) $cc) ?>" data-q="<?= $esc($ctQuery) ?>">
                    <span class="nv-asell-copt__left">
                        <span class="nv-asell-flagbox">
                            <?php if ($ctFlag !== ''): ?>
                                <img src="<?= $esc($ctFlag) ?>" alt="<?= $esc((string) $cc) ?>" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                <span class="nv-asell-flagfb" hidden><?= $esc((string) $cc) ?></span>
                            <?php else: ?>
                                <span class="nv-asell-flagfb"><?= $esc((string) $cc) ?></span>
                            <?php endif; ?>
                        </span>
                        <span><strong><?= $esc($ctName) ?></strong> <small class="nv-muted">(<?= $ctOpsCount ?>)</small></span>
                    </span>
                    <span class="nv-muted"><?= $esc($ctDial) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Instant Customer Receipt Modal -->
<div class="nv-modal" id="nv-asell-rcp" hidden>
    <div class="nv-modal__backdrop" data-asell-rclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-asell-rtitle" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close receipt" data-asell-rclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-pill is-good">Sale completed</span>
        <h3 class="nv-modal__title" id="nv-asell-rtitle" style="margin:8px 0 4px">Customer receipt</h3>
        <p class="nv-muted" id="nv-asell-rref" style="margin:0;font-size:12.5px">SAL-88413 · Just now</p>

        <div style="margin-top:14px;padding:14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);display:flex;flex-direction:column;gap:8px;font-size:13px">
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Service</span><strong id="nv-asell-rsvc"><?= $esc((string) ($defaultOp['name'] ?? 'MTN Nigeria') . ' Airtime') ?></strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Recipient</span><strong id="nv-asell-rrecip">+234 803 118 4402</strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Customer paid</span><strong id="nv-asell-rpaid"><?= nv_fmt_local($defaultAirtimeUsd) ?></strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Commission earned</span><strong id="nv-asell-rcomm" style="color:#0A8F5E">+<?= nv_fmt_local($defaultAirtimeUsd * $defaultOpComm / 100) ?></strong></div>
        </div>

        <div style="display:flex;gap:8px;margin-top:16px;flex-wrap:wrap">
            <button type="button" class="nv-btn-ghost" id="nv-asell-copy" style="flex:1;height:38px;justify-content:center">Copy SMS receipt</button>
            <button type="button" class="nv-btn-ghost" onclick="window.print()" style="flex:1;height:38px;justify-content:center">Print</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" data-asell-rclose style="width:100%;height:40px;justify-content:center">Start new sale</button>
        </div>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate, $jsonFlags) ?>;
    const curSym  = <?= json_encode($curSym, $jsonFlags) ?>;
    const curDec  = <?= json_encode($curDec, $jsonFlags) ?>;
    const telecomData = <?= json_encode($telecomCountries, $jsonFlags) ?>;
    const billData = <?= json_encode($billProviders, $jsonFlags) ?>;
    const esimCommPct = <?= json_encode($esimCommPct, $jsonFlags) ?>;
    const wallets = <?= json_encode($walletState, $jsonFlags) ?>;
    const defaultWalletCode = <?= json_encode($defaultWalletCode, $jsonFlags) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtWallet = (amt, w) => {
        if (!w) return fmtLocal(amt);
        const dec = Number.isInteger(w.decimals) ? w.decimals : 2;
        return String(w.symbol || '') + Number(amt || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };
    const walletSel = document.getElementById('nv-asell-wallet');
    const balWarnEl = document.getElementById('nv-asell-balwarn');
    const submitBtn = document.getElementById('nv-asell-submit');
    const floatAvailEl = document.getElementById('nv-asell-floatavail');
    const natDebitEl = document.getElementById('nv-asell-natdebit');
    const natBalEl = document.getElementById('nv-asell-natbal');
    let lastDebitUsd = 0;
    let lastCommUsd = 0;
    let lastCollectUsd = 0;
    let lastCommPct = 0;

    function getSelectedWallet() {
        const code = (walletSel && walletSel.value) ? walletSel.value : defaultWalletCode;
        return wallets.find((w) => w.code === code) || wallets[0] || null;
    }
    function syncWalletOptions() {
        if (walletSel) {
            Array.from(walletSel.options).forEach((opt) => {
                const w = wallets.find((x) => x.code === opt.value);
                if (w) opt.textContent = `${w.code} (${fmtWallet(w.amount, w)})`;
            });
        }
        if (floatAvailEl) {
            const totalUsd = wallets.reduce((s, w) => s + ((w.rate > 0) ? (w.amount / w.rate) : 0), 0);
            floatAvailEl.textContent = fmtLocal(totalUsd);
        }
    }
    function checkBalanceGuard() {
        const w = getSelectedWallet();
        const rate = (w && w.rate > 0) ? w.rate : 1;
        const nativeDebit = lastDebitUsd * rate;
        const avail = w ? Number(w.amount || 0) : 0;
        if (natDebitEl) natDebitEl.textContent = fmtWallet(nativeDebit, w);
        if (natBalEl) natBalEl.textContent = fmtWallet(avail, w);
        const insufficient = !w || (nativeDebit > avail + 1e-6);
        if (balWarnEl) {
            if (insufficient) {
                const shortAmt = Math.max(0, nativeDebit - avail);
                balWarnEl.textContent = w
                    ? `Insufficient ${w.code} float balance. Need ${fmtWallet(nativeDebit, w)}, available ${fmtWallet(avail, w)} (short by ${fmtWallet(shortAmt, w)}). Top up or pick another wallet.`
                    : 'No funded float wallet available.';
                balWarnEl.hidden = false;
            } else {
                balWarnEl.hidden = true;
                balWarnEl.textContent = '';
            }
        }
        if (submitBtn) submitBtn.disabled = insufficient;
        return !insufficient;
    }

    // Verified holder lookup invoked strictly when Verify is clicked
    const demoHoldersByCc = {
        NG: ['Ngozi Eze (Ikeja GRA)', 'Tunde Balogun (Lekki Phase 1)', 'Chinedu Okafor', 'Amaka Bello', 'Kemi Adeyemi'],
        GH: ['Kwame Mensah (Osu)', 'Abena Osei (East Legon)', 'Kojo Boateng'],
        KE: ['Amina Njoroge (Westlands)', 'Brian Kamau (Kilimani)', 'Grace Wanjiku'],
        ZA: ['Thabo Mokoena (Sandton)', 'Naledi Dube (Rosebank)', 'Sipho Nkosi'],
        GB: ['Oliver Grant (Camden)', 'Hannah Patel (Croydon)'],
        US: ['Jordan Reyes (Brooklyn)', 'Taylor Brooks (Queens)'],
    };

    let mode = <?= json_encode($activeMode, $jsonFlags) ?>;
    let activeCc = <?= json_encode($defaultCc, $jsonFlags) ?>;
    let activeOpId = <?= json_encode((string) ($defaultOp['id'] ?? ''), $jsonFlags) ?>;
    let netName = <?= json_encode((string) ($defaultOp['name'] ?? 'MTN Nigeria'), $jsonFlags) ?>;
    let netComm = <?= json_encode($defaultOpComm, $jsonFlags) ?>;
    let bundleLabel = <?= json_encode($defaultBundle ? ((string) ($defaultBundle['label'] ?? '') . ' · ' . (string) ($defaultBundle['validity'] ?? '')) : '', $jsonFlags) ?>;
    let bundleUsd = <?= json_encode((float) ($defaultBundle['price_usd'] ?? 0), $jsonFlags) ?>;
    let bundleComm = <?= json_encode($defaultOpComm, $jsonFlags) ?>;
    let digDenomUsd = 10.00;
    let esimLabel = <?= json_encode($defaultEsim ? ($defaultEsim['name'] . ' · ' . $defaultEsim['validity_label']) : '', $jsonFlags) ?>;
    let esimUsd = <?= json_encode((float) ($defaultEsim['price'] ?? 0), $jsonFlags) ?>;
    let esimComm = esimCommPct;
    let verifiedBill = false;

    const tabs = Array.from(document.querySelectorAll('[data-asell-mode]'));
    const panels = Array.from(document.querySelectorAll('[data-asell-panel]'));
    const phoneSec = document.getElementById('nv-asell-phone-sec');
    const line = document.querySelector('#nv-asell-page .nv-tabs__line');
    const netsWrap = document.getElementById('nv-asell-nets');
    const netMeta = document.getElementById('nv-asell-netmeta');
    const amtChips = document.getElementById('nv-asell-amtchips');
    const customAmt = document.getElementById('nv-asell-custom');
    const bundlesWrap = document.getElementById('nv-asell-bundles');
    const bundleMeta = document.getElementById('nv-asell-bundlemeta');
    const billerSel = document.getElementById('nv-asell-biller');
    const billNote = document.getElementById('nv-asell-billnote');
    const billAmt = document.getElementById('nv-asell-billamt');
    const billFeeNote = document.getElementById('nv-asell-billfee-note');
    const billPkgWrap = document.getElementById('nv-asell-billpkgwrap');
    const billPkgs = document.getElementById('nv-asell-billpkgs');
    const meterLbl = document.getElementById('nv-asell-meter-lbl');
    const meterInp = document.getElementById('nv-asell-meter');
    const verBox = document.getElementById('nv-asell-verified');
    const verName = document.getElementById('nv-asell-vname');
    const feeRow = document.getElementById('nv-asell-feerow');
    const feeEl = document.getElementById('nv-asell-fee');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initAct = document.querySelector('#nv-asell-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));

    function setFlagBox(box, flagUrl, cc) {
        if (!box) return;
        box.innerHTML = '';
        if (flagUrl) {
            const img = document.createElement('img');
            img.src = flagUrl;
            img.alt = cc;
            const fb = document.createElement('span');
            fb.className = 'nv-asell-flagfb';
            fb.textContent = cc;
            fb.hidden = true;
            img.addEventListener('error', () => {
                img.hidden = true;
                fb.hidden = false;
            });
            box.appendChild(img);
            box.appendChild(fb);
        } else {
            const fb = document.createElement('span');
            fb.className = 'nv-asell-flagfb';
            fb.textContent = cc;
            box.appendChild(fb);
        }
    }

    function buildOpLogo(op) {
        const span = document.createElement('span');
        span.className = 'nv-asell-oplogo';
        const bg = op.bg || op.color || '#2B5BFF';
        const mono = op.mono || String(op.name || 'OP').slice(0, 2).toUpperCase();
        if (op.logo) {
            const img = document.createElement('img');
            img.src = op.logo;
            img.alt = op.name || '';
            img.addEventListener('error', () => {
                span.classList.add('nv-asell-oplogo--mono');
                span.style.background = bg;
                span.textContent = mono;
            });
            span.appendChild(img);
        } else {
            span.classList.add('nv-asell-oplogo--mono');
            span.style.background = bg;
            span.textContent = mono;
        }
        return span;
    }

    function getCurrentOperator() {
        const ct = telecomData[activeCc];
        if (!ct || !Array.isArray(ct.operators) || !ct.operators.length) return null;
        return ct.operators.find((o) => o.id === activeOpId) || ct.operators[0];
    }

    function getSelectedBillerObj() {
        const slug = billerSel.value;
        return billData.find((p) => p.slug === slug) || null;
    }

    function updateSummary() {
        let baseUsd = 0, feeUsd = 0, commPct = 2.5, svc = '';
        if (mode === 'airtime') {
            baseUsd = Math.max(0, parseFloat(customAmt.value) || 0);
            commPct = netComm;
            svc = `${netName} Airtime`;
        } else if (mode === 'data') {
            baseUsd = bundleUsd;
            commPct = bundleComm;
            svc = bundleLabel ? `${netName} ${bundleLabel}` : `${netName} Data`;
        } else if (mode === 'bills') {
            const bl = getSelectedBillerObj();
            baseUsd = Math.max(0, parseFloat(billAmt.value) || 0);
            feeUsd = bl ? Number(bl.fee_usd || 0) : 0;
            commPct = bl ? Number(bl.comm || 2.5) : 2.5;
            svc = bl ? bl.name : 'Bill payment';
        } else if (mode === 'digital') {
            const dSel = document.getElementById('nv-asell-digprod');
            const opt = dSel.options[dSel.selectedIndex];
            baseUsd = digDenomUsd;
            commPct = parseFloat((opt && opt.dataset.comm) || '5.0');
            svc = opt ? opt.dataset.name : 'Digital card';
        } else {
            baseUsd = esimUsd;
            commPct = esimComm;
            svc = esimLabel || 'Travel eSIM';
        }

        const totalCollect = baseUsd + feeUsd;
        const commUsd = baseUsd * (commPct / 100);
        const debitUsd = Math.max(0, totalCollect - commUsd);
        lastCollectUsd = totalCollect;
        lastCommUsd = commUsd;
        lastDebitUsd = debitUsd;
        lastCommPct = commPct;
        document.getElementById('nv-asell-cpill').textContent = `+${commPct.toFixed(1)}% comm.`;
        document.getElementById('nv-asell-tot').textContent = fmtLocal(totalCollect);
        document.getElementById('nv-asell-sumsvc').textContent = svc;
        if (feeRow && feeEl) {
            feeRow.hidden = !(feeUsd > 0);
            feeEl.textContent = fmtLocal(feeUsd);
        }
        document.getElementById('nv-asell-debit').textContent = fmtLocal(debitUsd);
        document.getElementById('nv-asell-comm').textContent = '+' + fmtLocal(commUsd);
        checkBalanceGuard();
    }

    function renderAirtimePresets(op) {
        const presets = (op && op.airtime && Array.isArray(op.airtime.presets_usd) && op.airtime.presets_usd.length)
            ? op.airtime.presets_usd
            : [2, 5, 10, 20, 50];
        const activeIdx = presets.length > 2 ? 2 : 0;
        amtChips.innerHTML = '';
        presets.forEach((amt, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-asell-chip' + (idx === activeIdx ? ' is-active' : '');
            btn.dataset.asellAmt = String(amt);
            btn.textContent = fmtLocal(amt);
            btn.addEventListener('click', () => {
                amtChips.querySelectorAll('.nv-asell-chip').forEach((x) => x.classList.toggle('is-active', x === btn));
                customAmt.value = Number(amt).toFixed(2);
                updateSummary();
            });
            amtChips.appendChild(btn);
        });
        customAmt.value = Number(presets[activeIdx]).toFixed(2);
    }

    function renderDataBundles(op) {
        const plans = (op && Array.isArray(op.data_plans)) ? op.data_plans : [];
        const commPct = (op && op.airtime) ? Number(op.airtime.commission_pct || 2.5) : 2.5;
        bundleMeta.textContent = `${op ? op.name : ''} · ${plans.length} plan${plans.length === 1 ? '' : 's'}`;
        bundlesWrap.innerHTML = '';

        if (!plans.length) {
            bundleLabel = '';
            bundleUsd = 0;
            bundleComm = commPct;
            const empty = document.createElement('div');
            empty.className = 'nv-asell-note';
            empty.textContent = 'No data bundles listed for this operator yet.';
            bundlesWrap.appendChild(empty);
            updateSummary();
            return;
        }

        const activeIdx = plans.length > 1 ? 1 : 0;
        plans.forEach((plan, idx) => {
            const label = `${plan.label} · ${plan.validity}`;
            const usd = Number(plan.price_usd || 0);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-asell-plan' + (idx === activeIdx ? ' is-active' : '');
            btn.dataset.asellBundle = label;
            btn.dataset.usd = String(usd);
            btn.dataset.comm = String(commPct);

            const top = document.createElement('div');
            top.className = 'nv-asell-plan__top';
            const title = document.createElement('strong');
            title.textContent = plan.label;
            top.appendChild(title);
            if (plan.popular) {
                const badge = document.createElement('span');
                badge.className = 'nv-asell-plan__badge';
                badge.textContent = 'Popular';
                top.appendChild(badge);
            }
            const sub = document.createElement('span');
            sub.textContent = `${plan.validity} · ${plan.tier || 'Data'} · +${commPct.toFixed(1)}% comm.`;
            const price = document.createElement('b');
            price.textContent = fmtLocal(usd);

            btn.appendChild(top);
            btn.appendChild(sub);
            btn.appendChild(price);
            btn.addEventListener('click', () => {
                bundlesWrap.querySelectorAll('.nv-asell-plan').forEach((x) => x.classList.toggle('is-active', x === btn));
                bundleLabel = label;
                bundleUsd = usd;
                bundleComm = commPct;
                updateSummary();
            });
            bundlesWrap.appendChild(btn);

            if (idx === activeIdx) {
                bundleLabel = label;
                bundleUsd = usd;
                bundleComm = commPct;
            }
        });
        updateSummary();
    }

    function selectOperator(op, resetPresets) {
        if (!op) return;
        activeOpId = op.id;
        netName = op.name;
        netComm = Number((op.airtime && op.airtime.commission_pct) || 2.5);
        netsWrap.querySelectorAll('[data-asell-net]').forEach((x) => {
            x.classList.toggle('is-active', x.dataset.asellNet === op.id);
        });
        if (resetPresets) {
            renderAirtimePresets(op);
        }
        renderDataBundles(op);
        updateSummary();
    }

    function renderOperatorsForCountry(cc) {
        const ct = telecomData[cc];
        if (!ct) return;
        const ops = Array.isArray(ct.operators) ? ct.operators : [];
        netMeta.textContent = `${ct.name} · ${ops.length} operator${ops.length === 1 ? '' : 's'}`;
        netsWrap.innerHTML = '';

        ops.forEach((op, idx) => {
            const commPct = Number((op.airtime && op.airtime.commission_pct) || 2.5);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-asell-net' + (idx === 0 ? ' is-active' : '');
            btn.dataset.asellNet = op.id;
            btn.dataset.netname = op.name;
            btn.dataset.comm = String(commPct);

            btn.appendChild(buildOpLogo(op));
            const txt = document.createElement('span');
            const nameEl = document.createElement('b');
            nameEl.textContent = op.name;
            const commEl = document.createElement('small');
            commEl.textContent = `+${commPct.toFixed(1)}% comm.`;
            txt.appendChild(nameEl);
            txt.appendChild(commEl);
            btn.appendChild(txt);

            btn.addEventListener('click', () => selectOperator(op, true));
            netsWrap.appendChild(btn);
        });

        if (ops.length) {
            selectOperator(ops[0], true);
        } else {
            activeOpId = '';
            netName = ct.name;
            netComm = 0;
            renderDataBundles(null);
        }
    }

    function renderBillerPackages(bl) {
        billPkgs.innerHTML = '';
        if (!bl || !Array.isArray(bl.packages) || !bl.packages.length) {
            billPkgWrap.hidden = true;
            return;
        }
        billPkgWrap.hidden = false;
        bl.packages.forEach((pkg, idx) => {
            const pName = String(pkg[0] || 'Package');
            const pUsd = Number(pkg[1] || 0);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-asell-chip' + (idx === 0 ? ' is-active' : '');
            btn.textContent = `${pName} (${fmtLocal(pUsd)})`;
            btn.addEventListener('click', () => {
                billPkgs.querySelectorAll('.nv-asell-chip').forEach((x) => x.classList.toggle('is-active', x === btn));
                billAmt.value = pUsd.toFixed(2);
                updateSummary();
            });
            billPkgs.appendChild(btn);
            if (idx === 0) {
                billAmt.value = pUsd.toFixed(2);
            }
        });
    }

    function syncSelectedBillerUI() {
        const bl = getSelectedBillerObj();
        meterLbl.textContent = (bl && bl.idLabel) ? bl.idLabel : 'Meter number';
        verBox.hidden = true;
        verifiedBill = false;
        if (bl && Number(bl.fee_usd || 0) > 0) {
            billFeeNote.textContent = `Provider convenience fee: ${fmtLocal(bl.fee_usd)} added at counter.`;
        } else {
            billFeeNote.textContent = 'Zero provider fee on this biller.';
        }
        renderBillerPackages(bl);
        updateSummary();
    }

    function renderBillersForCountry(cc) {
        const ct = telecomData[cc];
        const filtered = billData.filter((p) => String(p.cc || '').toUpperCase() === cc.toUpperCase());
        const list = filtered.length ? filtered : billData;

        if (!filtered.length) {
            billNote.hidden = false;
            billNote.textContent = `No local billers listed for ${ct ? ct.name : cc} yet. Showing all ${billData.length} available billers.`;
        } else {
            billNote.hidden = true;
        }

        billerSel.innerHTML = '';
        list.forEach((bl) => {
            const opt = document.createElement('option');
            opt.value = bl.slug;
            opt.dataset.label = bl.idLabel || 'Account number';
            opt.dataset.comm = String(bl.comm || 2.5);
            opt.dataset.fee = String(bl.fee_usd || 0);
            opt.dataset.bname = bl.name;
            opt.dataset.cc = bl.cc || '';
            opt.dataset.cat = bl.cat || '';
            opt.textContent = `${bl.name} (+${Number(bl.comm || 2.5).toFixed(1)}%)`;
            billerSel.appendChild(opt);
        });
        syncSelectedBillerUI();
    }

    function applyCountry(cc) {
        const ct = telecomData[cc];
        if (!ct) return;
        activeCc = cc;

        setFlagBox(document.getElementById('nv-asell-cflag'), ct.flag, cc);
        document.getElementById('nv-asell-cdial').textContent = ct.dial;
        document.getElementById('nv-asell-num').placeholder = ct.example || 'Phone number';
        setFlagBox(document.getElementById('nv-asell-bill-cflag'), ct.flag, cc);
        document.getElementById('nv-asell-bill-cname').textContent = ct.name;

        document.querySelectorAll('#nv-asell-clist .nv-asell-copt').forEach((o) => {
            o.classList.toggle('is-active', o.dataset.cc === cc);
        });

        renderOperatorsForCountry(cc);
        renderBillersForCountry(cc);
    }

    // Bind initial SSR controls so clicks before any country switch also work seamlessly
    netsWrap.querySelectorAll('[data-asell-net]').forEach((b) => {
        b.addEventListener('click', () => {
            const ct = telecomData[activeCc];
            const op = ct && Array.isArray(ct.operators)
                ? ct.operators.find((o) => o.id === b.dataset.asellNet)
                : null;
            if (op) selectOperator(op, true);
        });
    });
    amtChips.querySelectorAll('[data-asell-amt]').forEach((b) => {
        b.addEventListener('click', () => {
            amtChips.querySelectorAll('.nv-asell-chip').forEach((x) => x.classList.toggle('is-active', x === b));
            customAmt.value = Number(b.dataset.asellAmt).toFixed(2);
            updateSummary();
        });
    });
    bundlesWrap.querySelectorAll('[data-asell-bundle]').forEach((b) => {
        b.addEventListener('click', () => {
            bundlesWrap.querySelectorAll('.nv-asell-plan').forEach((x) => x.classList.toggle('is-active', x === b));
            bundleLabel = b.dataset.asellBundle;
            bundleUsd = parseFloat(b.dataset.usd || '0');
            bundleComm = parseFloat(b.dataset.comm || '2.5');
            updateSummary();
        });
    });

    // Mode tabs
    tabs.forEach((t) => t.addEventListener('click', () => {
        mode = t.dataset.asellMode;
        tabs.forEach((x) => {
            const on = x === t;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.asellPanel !== mode; });
        phoneSec.hidden = !(mode === 'airtime' || mode === 'data');
        updateSummary();
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('mode', mode);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }));

    // Country Modal (accessible from both Phone input and Pay bill header)
    const cModal = document.getElementById('nv-asell-cmodal');
    const cSearch = document.getElementById('nv-asell-csearch');
    const cOpts = Array.from(document.querySelectorAll('.nv-asell-copt'));
    document.querySelectorAll('[data-asell-open-cmodal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            cModal.hidden = false;
            cSearch.value = '';
            cOpts.forEach((o) => { o.style.display = ''; });
            setTimeout(() => cSearch.focus(), 40);
        });
    });
    document.querySelectorAll('[data-asell-cclose]').forEach((el) => el.addEventListener('click', () => { cModal.hidden = true; }));
    cSearch.addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        cOpts.forEach((o) => { o.style.display = (!q || o.dataset.q.includes(q)) ? '' : 'none'; });
    });
    cOpts.forEach((o) => o.addEventListener('click', () => {
        applyCountry(o.dataset.cc);
        cModal.hidden = true;
    }));

    // Autofill customer
    document.getElementById('nv-asell-custfill').addEventListener('change', (e) => {
        if (!e.target.value) return;
        const clean = e.target.value.replace(/^\+\d+\s*/, '');
        document.getElementById('nv-asell-num').value = clean;
        document.getElementById('nv-asell-num2').value = clean;
    });

    document.getElementById('nv-asell-dblchk').addEventListener('change', (e) => {
        document.getElementById('nv-asell-confirmwrap').hidden = !e.target.checked;
    });

    customAmt.addEventListener('input', updateSummary);

    // Bills verification (customer name strictly hidden until Verify is clicked)
    billerSel.addEventListener('change', syncSelectedBillerUI);
    meterInp.addEventListener('input', () => {
        if (verifiedBill) {
            verBox.hidden = true;
            verifiedBill = false;
        }
    });
    document.getElementById('nv-asell-verify').addEventListener('click', async () => {
        const meter = meterInp.value.trim();
        if (!meter) { if (window.nvToast) window.nvToast('Enter a meter or smartcard number first.', 'warn'); return; }
        const bl = getSelectedBillerObj();
        const ccKey = (bl && bl.cc) ? bl.cc : activeCc;
        const pool = demoHoldersByCc[ccKey] || demoHoldersByCc.NG;
        let hash = 0;
        for (let i = 0; i < meter.length; i++) hash = (hash * 31 + meter.charCodeAt(i)) >>> 0;
        const holder = pool[hash % pool.length];
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('sell.verify_meter', {
                    biller: bl ? bl.slug : billerSel.value,
                    biller_name: bl ? bl.name : '',
                    meter,
                    country: ccKey,
                });
            }
            verName.textContent = 'Verified: ' + holder;
            verBox.hidden = false;
            verifiedBill = true;
            if (window.nvToast) window.nvToast('Account verified successfully.');
        } catch (err) {
            verifiedBill = false;
            verBox.hidden = true;
            if (window.nvToast) window.nvToast(err.message || 'Meter verification failed.', 'bad');
        }
    });
    if (walletSel) walletSel.addEventListener('change', checkBalanceGuard);
    billAmt.addEventListener('input', updateSummary);
    syncSelectedBillerUI();

    // Digital denominations
    const digSel = document.getElementById('nv-asell-digprod');
    const digDenoms = document.getElementById('nv-asell-digdenoms');
    function renderDigDenoms() {
        const opt = digSel.options[digSel.selectedIndex];
        let arr = [10, 25, 50];
        try { arr = JSON.parse((opt && opt.dataset.denoms) || '[10,25,50]'); } catch (e) {}
        digDenoms.innerHTML = '';
        arr.forEach((v, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-asell-chip' + (i === 0 ? ' is-active' : '');
            btn.textContent = fmtLocal(v);
            btn.addEventListener('click', () => {
                digDenoms.querySelectorAll('.nv-asell-chip').forEach((x) => x.classList.remove('is-active'));
                btn.classList.add('is-active');
                digDenomUsd = Number(v);
                updateSummary();
            });
            digDenoms.appendChild(btn);
            if (i === 0) digDenomUsd = Number(v);
        });
        updateSummary();
    }
    digSel.addEventListener('change', renderDigDenoms);
    renderDigDenoms();

    // eSIM scope filter + selection
    const esimCards = Array.from(document.querySelectorAll('#nv-asell-esimgrid [data-asell-esim]'));
    document.querySelectorAll('[data-esim-scope]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const scope = btn.dataset.esimScope;
            document.querySelectorAll('[data-esim-scope]').forEach((x) => x.classList.toggle('is-active', x === btn));
            let firstVisible = null;
            let activeVisible = false;
            esimCards.forEach((c) => {
                const show = (scope === 'all' || c.dataset.scope === scope);
                c.hidden = !show;
                if (show && !firstVisible) firstVisible = c;
                if (show && c.classList.contains('is-active')) activeVisible = true;
            });
            if (!activeVisible && firstVisible) {
                esimCards.forEach((x) => x.classList.toggle('is-active', x === firstVisible));
                esimLabel = firstVisible.dataset.asellEsim;
                esimUsd = parseFloat(firstVisible.dataset.usd || '0');
                esimComm = parseFloat(firstVisible.dataset.comm || String(esimCommPct));
                updateSummary();
            }
        });
    });
    esimCards.forEach((b) => b.addEventListener('click', () => {
        esimCards.forEach((x) => x.classList.toggle('is-active', x === b));
        esimLabel = b.dataset.asellEsim;
        esimUsd = parseFloat(b.dataset.usd || '0');
        esimComm = parseFloat(b.dataset.comm || String(esimCommPct));
        updateSummary();
    }));

    // Submit sale -> Instant receipt modal
    const rcpModal = document.getElementById('nv-asell-rcp');
    document.getElementById('nv-asell-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!checkBalanceGuard()) {
            if (window.nvToast) window.nvToast('Insufficient float balance in the selected wallet.', 'bad');
            return;
        }
        let recip = '';
        if (mode === 'airtime' || mode === 'data') {
            const n1 = document.getElementById('nv-asell-num').value.trim();
            const n2 = document.getElementById('nv-asell-num2').value.trim();
            if (!n1) { if (window.nvToast) window.nvToast('Enter the customer phone number.', 'warn'); return; }
            if (document.getElementById('nv-asell-dblchk').checked && n1 !== n2) {
                if (window.nvToast) window.nvToast('Phone numbers do not match. Please double-check.', 'bad');
                return;
            }
            recip = document.getElementById('nv-asell-cdial').textContent + ' ' + n1;
        } else if (mode === 'bills') {
            if (!verifiedBill) { if (window.nvToast) window.nvToast('Please verify the meter or smartcard number first.', 'warn'); return; }
            recip = meterInp.value.trim();
        } else if (mode === 'digital') {
            recip = document.getElementById('nv-asell-digemail').value.trim() || 'customer@example.com';
        } else {
            recip = document.getElementById('nv-asell-esimemail').value.trim() || 'traveler@example.com';
        }
        const w = getSelectedWallet();
        const nativeDebit = w ? (lastDebitUsd * w.rate) : lastDebitUsd;
        const svcName = document.getElementById('nv-asell-sumsvc').textContent;
        const ref = 'SAL-' + Math.floor(88420 + Math.random() * 500);
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('sell.charge', {
                    ref,
                    mode,
                    country: activeCc,
                    service: svcName,
                    recipient: recip,
                    wallet: w ? w.code : defaultWalletCode,
                    amount_usd: Number(lastCollectUsd.toFixed(2)),
                    debit_usd: Number(lastDebitUsd.toFixed(2)),
                    debit_native: Number(nativeDebit.toFixed(w ? w.decimals : 2)),
                    commission_usd: Number(lastCommUsd.toFixed(2)),
                    commission_pct: Number(lastCommPct.toFixed(2)),
                });
            }
            if (w) {
                w.amount = Math.max(0, Number((w.amount - nativeDebit).toFixed(w.decimals)));
                syncWalletOptions();
                checkBalanceGuard();
            }
            document.getElementById('nv-asell-rref').textContent = `${ref} · Completed just now`;
            document.getElementById('nv-asell-rsvc').textContent = svcName;
            document.getElementById('nv-asell-rrecip').textContent = recip;
            document.getElementById('nv-asell-rpaid').textContent = document.getElementById('nv-asell-tot').textContent;
            document.getElementById('nv-asell-rcomm').textContent = document.getElementById('nv-asell-comm').textContent;
            rcpModal.hidden = false;
            if (window.nvToast) window.nvToast(`Sale ${ref} completed successfully.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to complete sale.', 'bad');
        }
    });
    document.querySelectorAll('[data-asell-rclose]').forEach((el) => el.addEventListener('click', () => { rcpModal.hidden = true; }));
    document.getElementById('nv-asell-copy').addEventListener('click', () => {
        const txt = `NESVRA Receipt ${document.getElementById('nv-asell-rref').textContent} | ${document.getElementById('nv-asell-rsvc').textContent} to ${document.getElementById('nv-asell-rrecip').textContent} | Paid: ${document.getElementById('nv-asell-rpaid').textContent}`;
        if (navigator.clipboard) navigator.clipboard.writeText(txt).catch(() => {});
        if (window.nvToast) window.nvToast('SMS receipt copied to clipboard.');
    });

    updateSummary();
})();
</script>
