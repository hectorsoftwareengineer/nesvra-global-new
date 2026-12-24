<?php
/**
 * Shared Recharge Target Module (app/dashboard/partials/recharge-target.php)
 * Single unified component used identically by BOTH airtime.php and mobile-data.php:
 * 1. Combined Phone Input: clickable [Flag SVG + Dial Code ▾] inside the same box + Phone number input
 * 2. "Save as beneficiary" toggle/checkbox right beneath the input
 * 3. Saved / Recent beneficiaries quick-fill strip (clicking fills country + phone + auto-detects network)
 * 4. Colorful, professional Network Operator cards with real carrier SVGs + monogram fallbacks
 *
 * Requires $nvGeoData / core/data/geo.php data & country-modal.php.
 */
$nvRtGeo = (static function (string $path): array {
    $countries = [];
    $operators = [];
    if (is_file($path)) {
        @include $path;
    }
    return ['countries' => $countries, 'operators' => $operators];
})(dirname(__DIR__, 3) . '/core/data/geo.php');

$nvRtResolveLogo = static function (string $name): string {
    $low = strtolower($name);
    $map = [
        'mtn'      => 'mtn.svg',
        'airtel'   => 'airtel.svg',
        'glo'      => 'glo.svg',
        '9mobile'  => '9mobile.svg',
        'vodafone' => 'vodafone.svg',
        'vodacom'  => 'vodafone.svg',
        'telecel'  => 'vodafone.svg',
        'orange'   => 'orange.svg',
        'o2'       => 'o2.svg',
        'verizon'  => 'verizon.svg',
        't-mobile' => 'tmobile.svg',
        'tmobile'  => 'tmobile.svg',
        'at&t'     => 'att.svg',
    ];
    foreach ($map as $k => $file) {
        if (str_contains($low, $k)) {
            $rel = '../assets/images/networks/' . $file;
            $abs = dirname(__DIR__, 2) . '/assets/images/networks/' . $file;
            if (is_file($abs)) {
                return $rel;
            }
        }
    }
    return '';
};

// Real carrier registry per country (names & prefixes match authentic local networks)
$nvRealCarriers = [
    'NG' => [['MTN Nigeria', ['803','806','813','816','903','906'], '#FFCC00'], ['Airtel Nigeria', ['802','808','812','902','907'], '#E40000'], ['Glo', ['805','807','815','905'], '#13C98B'], ['9mobile', ['809','817','818','909'], '#006E51']],
    'GH' => [['MTN Ghana', ['24','54','55','59'], '#FFCC00'], ['Telecel Ghana', ['20','50'], '#E60000'], ['AirtelTigo', ['26','56','27','57'], '#20BCEB']],
    'KE' => [['Safaricom', ['70','71','72','79'], '#13C98B'], ['Airtel Kenya', ['73','75','78'], '#E40000'], ['Telkom Kenya', ['77'], '#2B5BFF']],
    'ZA' => [['Vodacom', ['82','72','76'], '#E60000'], ['MTN South Africa', ['83','73','78'], '#FFCC00'], ['Cell C', ['81','74'], '#0072CE']],
    'US' => [['AT&T', ['212','310','415'], '#00A8E0'], ['T-Mobile', ['312','512','713'], '#E20074'], ['Verizon', ['646','917'], '#CD040B']],
    'GB' => [['Vodafone UK', ['74','75'], '#E60000'], ['O2', ['77','78','79'], '#0050FF'], ['EE', ['73'], '#007B85']],
    'CA' => [['Rogers', ['416','647'], '#DA291C'], ['Bell', ['604','514'], '#00549A'], ['Telus', ['778'], '#4B286D']],
    'MX' => [['Telcel', ['55','33','81'], '#002F87'], ['AT&T Mexico', ['56','34'], '#00A8E0']],
    'BR' => [['Vivo', ['21','11'], '#660099'], ['Claro', ['31','41'], '#DA291C']],
    'FR' => [['Orange France', ['6'], '#FF7900'], ['SFR', ['7'], '#E2001A']],
    'ES' => [['Movistar', ['6'], '#019DF4'], ['Orange España', ['7'], '#FF7900']],
    'TR' => [['Turkcell', ['53','54'], '#FFD100'], ['Vodafone TR', ['50','55'], '#E60000']],
    'SN' => [['Orange Senegal', ['77','78'], '#FF7900'], ['Free Senegal', ['76','70'], '#E2001A']],
    'CI' => [['Orange Côte d\'Ivoire', ['07','05'], '#FF7900'], ['MTN Côte d\'Ivoire', ['05','04'], '#FFCC00']],
    'EG' => [['Vodafone Egypt', ['10'], '#E60000'], ['Orange Egypt', ['12'], '#FF7900'], ['Etisalat Egypt', ['11'], '#6AB023']],
    'AE' => [['Etisalat (e&)', ['50','56'], '#E00800'], ['du', ['52','55','58'], '#00A9CE']],
    'SA' => [['STC', ['50','53','55'], '#4F008C'], ['Mobily', ['54','56'], '#009BDB']],
    'IN' => [['Jio', ['70','80','90'], '#0A2885'], ['Airtel India', ['98','99','97'], '#E40000']],
    'PH' => [['Globe', ['917','918'], '#0056A3'], ['Smart', ['919','920','921'], '#00843D']],
];

$nvRtMarkets = [];
foreach ($nvRtGeo['countries'] as $cc => $meta) {
    $rawOps = $nvRealCarriers[$cc] ?? ($nvRtGeo['operators'][$cc] ?? []);
    if (empty($rawOps)) {
        continue;
    }
    $ops = [];
    foreach ($rawOps as $op) {
        $opName = (string) ($op[0] ?? '');
        $words = preg_split('/\s+/', trim($opName)) ?: [$opName];
        $mono = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0], 1, 1)));
        $ops[] = [
            'name'     => $opName,
            'prefixes' => $op[1] ?? [],
            'color'    => (string) ($op[2] ?? '#2B5BFF'),
            'logo'     => $nvRtResolveLogo($opName),
            'mono'     => $mono,
        ];
    }
    $low = strtolower((string) $cc);
    $nvRtMarkets[$cc] = [
        'code'     => (string) $cc,
        'name'     => (string) ($meta['name'] ?? $cc),
        'dial'     => (string) ($meta['dial'] ?? ''),
        'currency' => (string) ($meta['currency'] ?? 'USD'),
        'len'      => (int) ($meta['len'] ?? 10),
        'services' => $meta['services'] ?? [],
        'flag'     => '../../assets/img/flags/' . $low . '.svg',
        'ops'      => $ops,
    ];
}

$nvRtSaved = [
    ['name' => 'Ada Okafor',   'cc' => 'NG', 'phone' => '8035510912', 'op' => 'MTN Nigeria'],
    ['name' => 'Chidi Eze',    'cc' => 'NG', 'phone' => '8029084412', 'op' => 'Airtel Nigeria'],
    ['name' => 'Kofi Mensah',  'cc' => 'GH', 'phone' => '248810924',  'op' => 'MTN Ghana'],
    ['name' => 'Amara Kamau',  'cc' => 'KE', 'phone' => '712340981',  'op' => 'Safaricom'],
    ['name' => 'Thabo Ndlovu', 'cc' => 'ZA', 'phone' => '824417820',  'op' => 'Vodacom'],
    ['name' => 'Sarah Patel',  'cc' => 'GB', 'phone' => '7700900412', 'op' => 'O2'],
];
?>
<style>
.nv-rt-block { display: flex; flex-direction: column; gap: 16px; }
.nv-rt-lbl {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 8px;
	font-size: 12.5px;
	font-weight: 600;
	color: var(--nv-ink-2);
	margin-bottom: 7px;
}
.nv-rt-country-hint {
	font-size: 11.5px;
	font-weight: 600;
	color: #2B5BFF;
}
html[data-theme="dark"] .nv-rt-country-hint { color: #93C5FD; }

/* Combined Single Phone + Country Selector Input */
.nv-rt-phonewrap {
	display: flex;
	align-items: center;
	height: 50px;
	border-radius: 14px;
	background: var(--nv-card-2);
	border: 1.5px solid var(--nv-line);
	overflow: hidden;
	transition: border-color .18s ease, background-color .18s ease, box-shadow .18s ease;
}
.nv-rt-phonewrap:focus-within {
	background: var(--nv-card);
	border-color: #2B5BFF;
	box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-rt-ccbtn {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 100%;
	padding: 0 13px;
	border-right: 1px solid var(--nv-line);
	background: transparent;
	color: var(--nv-ink);
	font-family: var(--nv-mono);
	font-size: 13px;
	font-weight: 600;
	cursor: pointer;
	flex: none;
	transition: background-color .16s ease;
}
.nv-rt-ccbtn:hover { background: var(--nv-well); }
.nv-rt-ccbtn img {
	width: 22px;
	height: 16px;
	border-radius: 3px;
	object-fit: cover;
	box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.14);
}
.nv-rt-phoneinput {
	flex: 1;
	min-width: 0;
	height: 100%;
	padding: 0 14px;
	border: 0;
	background: transparent;
	color: var(--nv-ink);
	font-family: var(--nv-mono);
	font-size: 15px;
	font-weight: 600;
	letter-spacing: 0.02em;
	outline: none;
}

/* Save as Beneficiary Checkbox + Inline Name Input */
.nv-rt-save-box {
	margin-top: 10px;
	display: flex;
	flex-direction: column;
	gap: 8px;
}
.nv-rt-save {
	display: inline-flex;
	align-items: center;
	gap: 9px;
	font-size: 12.5px;
	font-weight: 500;
	color: var(--nv-ink-2);
	cursor: pointer;
	user-select: none;
}
.nv-rt-save input {
	width: 16px;
	height: 16px;
	accent-color: #FF8A00;
	cursor: pointer;
}
.nv-rt-bname-wrap {
	display: none;
	align-items: center;
	gap: 10px;
	height: 44px;
	padding: 0 13px;
	border-radius: 12px;
	background: var(--nv-card);
	border: 1.5px solid rgba(255, 138, 0, 0.45);
}
.nv-rt-bname-wrap.is-open { display: flex; }
.nv-rt-bname-wrap input {
	flex: 1;
	border: 0;
	background: transparent;
	color: var(--nv-ink);
	font: inherit;
	font-size: 13px;
	font-weight: 500;
	outline: none;
}

/* View All Modal Item */
.nv-rt-all-item {
	display: flex;
	align-items: center;
	gap: 12px;
	width: 100%;
	padding: 11px 13px;
	border-radius: 13px;
	text-align: left;
	transition: background-color .15s ease;
}
.nv-rt-all-item:hover { background: var(--nv-card-2); }
.nv-rt-all-item__copy { flex: 1; min-width: 0; }
.nv-rt-all-item__copy b { display: block; font-size: 13.5px; font-weight: 600; color: var(--nv-ink); }
.nv-rt-all-item__copy small { display: block; font-size: 11.5px; color: var(--nv-muted); margin-top: 1px; }
.nv-rt-all-item__num { font-family: var(--nv-mono); font-size: 12px; font-weight: 600; color: var(--nv-ink-2); }

/* Saved / Recent Beneficiaries Strip */
.nv-rt-saved {
	display: flex;
	align-items: center;
	gap: 8px;
	flex-wrap: wrap;
}
.nv-rt-chip {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 36px;
	padding: 0 12px 0 9px;
	border-radius: 999px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
	color: var(--nv-ink);
	font-size: 12px;
	font-weight: 600;
	transition: border-color .16s ease, background-color .16s ease, transform .16s var(--nv-ease);
}
.nv-rt-chip:hover {
	border-color: rgba(43, 91, 255, 0.4);
	background: var(--nv-card);
	transform: translateY(-1px);
}
.nv-rt-chip.is-active {
	border-color: #FF8A00;
	background: rgba(255, 138, 0, 0.12);
}
.nv-rt-chip img { width: 18px; height: 13px; border-radius: 3px; object-fit: cover; }
.nv-rt-chip small { font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); font-weight: 500; }

/* Colorful Network Operator Cards */
.nv-rt-ops {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 10px;
}
@media (max-width: 520px) {
	.nv-rt-ops { grid-template-columns: minmax(0, 1fr); }
}
.nv-rt-op {
	position: relative;
	display: flex;
	align-items: center;
	gap: 11px;
	padding: 11px 13px;
	border-radius: 15px;
	background: var(--nv-card-2);
	border: 1.5px solid transparent;
	text-align: left;
	cursor: pointer;
	transition: border-color .18s ease, background-color .18s ease, transform .18s var(--nv-ease), box-shadow .18s ease;
}
.nv-rt-op:hover {
	background: var(--nv-card);
	border-color: var(--nv-line-2);
	transform: translateY(-1px);
}
.nv-rt-op.is-active {
	background: var(--nv-card);
	border-color: #2B5BFF;
	box-shadow: 0 10px 22px -16px rgba(43, 91, 255, 0.45);
}
.nv-rt-op__ico {
	display: grid;
	place-items: center;
	width: 38px;
	height: 38px;
	border-radius: 11px;
	flex: none;
	overflow: hidden;
	color: #151515;
	font-size: 12px;
	font-weight: 700;
}
.nv-rt-op__ico img {
	width: 24px;
	height: 24px;
	object-fit: contain;
}
.nv-rt-op__copy { flex: 1; min-width: 0; }
.nv-rt-op__copy b { display: block; font-size: 13px; font-weight: 600; color: var(--nv-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-rt-op__auto {
	display: inline-block;
	margin-top: 2px;
	font-size: 10.5px;
	font-weight: 600;
	color: #2B5BFF;
}
.nv-rt-op__check {
	display: grid;
	place-items: center;
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background: #2B5BFF;
	color: #FFFFFF;
	opacity: 0;
	transform: scale(0.75);
	transition: opacity .16s ease, transform .18s var(--nv-ease);
	flex: none;
}
.nv-rt-op.is-active .nv-rt-op__check { opacity: 1; transform: scale(1); }
</style>

<?php
/**
 * Render helper so both Airtime and Mobile Data output the exact same markup.
 */
if (!function_exists('nv_render_recharge_target')) {
    function nv_render_recharge_target(array $markets, array $saved, string $initCc = 'NG', string $initPhone = ''): void
    {
        $m = $markets[$initCc] ?? reset($markets);
        $cc = htmlspecialchars($m['code'], ENT_QUOTES, 'UTF-8');
        $flag = htmlspecialchars($m['flag'], ENT_QUOTES, 'UTF-8');
        $dial = htmlspecialchars($m['dial'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8');
        ?>
        <div class="nv-rt-block" id="nv-rt-root">
            <div>
                <div class="nv-rt-lbl">
                    <span>Phone number</span>
                    <span class="nv-rt-country-hint" id="nv-rt-cname"><?= $name ?></span>
                </div>
                <div class="nv-rt-phonewrap">
                    <button type="button" class="nv-rt-ccbtn" id="nv-rt-ccbtn" aria-label="Choose country">
                        <img src="<?= $flag ?>" alt="" id="nv-rt-flag">
                        <span id="nv-rt-dial"><?= $dial ?></span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <input
                        type="tel"
                        id="nv-rt-phone"
                        class="nv-rt-phoneinput"
                        value="<?= htmlspecialchars($initPhone, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="803 551 0912"
                        autocomplete="tel-national"
                    >
                </div>
                <div class="nv-rt-save-box">
                    <label class="nv-rt-save">
                        <input type="checkbox" id="nv-rt-save">
                        <span>Save as beneficiary</span>
                    </label>
                    <div class="nv-rt-bname-wrap" id="nv-rt-bname-wrap">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF8A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                        <input type="text" id="nv-rt-bname" placeholder="Beneficiary name (e.g. Mom, Office SIM)" maxlength="40">
                    </div>
                </div>
            </div>

            <div>
                <div class="nv-rt-lbl">
                    <span>Recent recipients</span>
                    <a href="index.php?page=saved-numbers" id="nv-rt-viewall" style="font-size:12px;font-weight:600;color:#2B5BFF;text-decoration:none">
                        View all (<span id="nv-rt-saved-cnt"><?= count($saved) ?></span>)
                    </a>
                </div>
                <div class="nv-rt-saved" id="nv-rt-saved"></div>
            </div>

            <div>
                <div class="nv-rt-lbl">
                    <span>Network provider</span>
                    <span style="font-size:11.5px;color:var(--nv-muted)" id="nv-rt-op-hint">Auto-detects from prefix</span>
                </div>
                <div class="nv-rt-ops" id="nv-rt-ops"></div>
            </div>
        </div>
        <!-- All Saved Recipients Modal -->
        <div class="nv-qmodal" id="nv-rt-allmodal" aria-hidden="true">
            <div class="nv-cm-box" role="dialog" aria-modal="true" aria-labelledby="nv-rt-all-title">
                <div class="nv-cm-head">
                    <h3 id="nv-rt-all-title">Saved recipients</h3>
                    <button type="button" class="nv-cm-close" id="nv-rt-all-close" aria-label="Close">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="nv-cm-search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-rt-all-q" placeholder="Search name, number or network..." autocomplete="off">
                </div>
                <div class="nv-cm-list" id="nv-rt-all-list"></div>
                <div style="padding:12px 18px;border-top:1px solid var(--nv-line);display:flex;justify-content:flex-end">
                    <a href="index.php?page=saved-numbers" class="nv-link-pill" style="font-size:12px">Manage saved numbers</a>
                </div>
            </div>
        </div>
        <?php
    }
}
?>

<script>
window.nvInitRechargeTarget = function (opts) {
    'use strict';
    const MARKETS = <?= json_encode($nvRtMarkets) ?>;
    const SEED_SAVED = <?= json_encode($nvRtSaved) ?>;
    const STORE_KEY = 'nv_saved_beneficiaries_v1';

    function loadSaved() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
        } catch (e) {}
        return SEED_SAVED.slice();
    }
    function writeSaved(list) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    const allowed = Array.isArray(opts?.allowedCodes) && opts.allowedCodes.length
        ? opts.allowedCodes
        : Object.keys(MARKETS);

    let savedList = loadSaved();
    let curCc = MARKETS[opts?.initCc] ? opts.initCc : allowed[0];
    let curOp = MARKETS[curCc]?.ops[0]?.name || '';
    let autoDetected = false;

    const ccBtn = document.getElementById('nv-rt-ccbtn');
    const flagEl = document.getElementById('nv-rt-flag');
    const dialEl = document.getElementById('nv-rt-dial');
    const cnameEl = document.getElementById('nv-rt-cname');
    const phoneEl = document.getElementById('nv-rt-phone');
    const saveEl = document.getElementById('nv-rt-save');
    const bnameWrap = document.getElementById('nv-rt-bname-wrap');
    const bnameEl = document.getElementById('nv-rt-bname');
    const opsEl = document.getElementById('nv-rt-ops');
    const savedWrap = document.getElementById('nv-rt-saved');
    const savedCnt = document.getElementById('nv-rt-saved-cnt');
    const viewAllBtn = document.getElementById('nv-rt-viewall');
    const allModal = document.getElementById('nv-rt-allmodal');
    const allClose = document.getElementById('nv-rt-all-close');
    const allQ = document.getElementById('nv-rt-all-q');
    const allList = document.getElementById('nv-rt-all-list');

    function notify() {
        if (typeof opts?.onChange === 'function') {
            const m = MARKETS[curCc];
            const opObj = m?.ops.find((o) => o.name === curOp) || m?.ops[0];
            opts.onChange({
                cc: curCc,
                country: m?.name || curCc,
                dial: m?.dial || '',
                flag: m?.flag || '',
                currency: m?.currency || 'USD',
                phone: (phoneEl.value || '').trim(),
                fullPhone: `${m?.dial || ''} ${(phoneEl.value || '').trim()}`.trim(),
                operator: opObj?.name || '',
                operatorColor: opObj?.color || '#2B5BFF',
                saveBeneficiary: !!saveEl?.checked,
            });
        }
    }

    function renderOps() {
        const m = MARKETS[curCc];
        if (!m || !opsEl) return;
        if (!m.ops.some((o) => o.name === curOp)) curOp = m.ops[0]?.name || '';

        opsEl.innerHTML = '';
        m.ops.forEach((op) => {
            const isAct = op.name === curOp;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-rt-op' + (isAct ? ' is-active' : '');
            const icoHtml = op.logo
                ? `<img src="${op.logo}" alt="">`
                : `<span>${op.mono}</span>`;
            const autoHtml = (isAct && autoDetected) ? `<span class="nv-rt-op__auto">Auto-detected</span>` : '';
            btn.innerHTML = `
                <span class="nv-rt-op__ico" style="background:${op.color}22;border:1px solid ${op.color}44">${icoHtml}</span>
                <span class="nv-rt-op__copy">
                    <b>${op.name}</b>
                    ${autoHtml}
                </span>
                <span class="nv-rt-op__check" aria-hidden="true">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </span>
            `;
            btn.addEventListener('click', () => {
                curOp = op.name;
                autoDetected = false;
                renderOps();
                notify();
            });
            opsEl.appendChild(btn);
        });
    }

    function detectFromDigits() {
        const digits = (phoneEl.value || '').replace(/\D+/g, '').replace(/^0+/, '');
        const m = MARKETS[curCc];
        if (!m || digits.length < 2) {
            autoDetected = false;
            return;
        }
        const hit = m.ops.find((op) => (op.prefixes || []).some((pf) => digits.startsWith(String(pf))));
        if (hit) {
            curOp = hit.name;
            autoDetected = true;
        } else {
            autoDetected = false;
        }
    }

    function setCountry(cc) {
        if (!MARKETS[cc]) return;
        curCc = cc;
        const m = MARKETS[cc];
        flagEl.src = m.flag;
        dialEl.textContent = m.dial;
        cnameEl.textContent = m.name;
        detectFromDigits();
        renderOps();
        notify();
    }

    ccBtn?.addEventListener('click', () => {
        if (typeof window.nvOpenCountryModal === 'function') {
            window.nvOpenCountryModal(curCc, (picked) => setCountry(picked.code), allowed);
        }
    });

    function renderSavedChips() {
        if (!savedWrap) return;
        savedWrap.innerHTML = '';
        if (savedCnt) savedCnt.textContent = String(savedList.length);
        // Show strictly the 2 most recent recipients inline; View All opens full directory
        savedList.slice(0, 2).forEach((s) => {
            const m = MARKETS[s.cc];
            if (!m) return;
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-rt-chip';
            b.innerHTML = `<img src="${m.flag}" alt=""><span>${s.name}</span><small>&bull;&bull;${String(s.phone).slice(-4)}</small>`;
            b.addEventListener('click', () => pickSaved(s));
            savedWrap.appendChild(b);
        });
    }

    function pickSaved(s) {
        curCc = MARKETS[s.cc] ? s.cc : curCc;
        phoneEl.value = s.phone || '';
        curOp = s.op || '';
        autoDetected = false;
        const m = MARKETS[curCc];
        if (m) {
            flagEl.src = m.flag;
            dialEl.textContent = m.dial;
            cnameEl.textContent = m.name;
        }
        renderOps();
        notify();
    }

    function renderAllModal() {
        if (!allList) return;
        const q = (allQ?.value || '').trim().toLowerCase();
        allList.innerHTML = '';
        const hits = savedList.filter((s) => !q || `${s.name} ${s.phone} ${s.op}`.toLowerCase().includes(q));
        if (!hits.length) {
            allList.innerHTML = '<div class="nv-cm-empty" style="display:block">No matching recipients found.</div>';
            return;
        }
        hits.forEach((s) => {
            const m = MARKETS[s.cc];
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-rt-all-item';
            b.innerHTML = `
                ${m?.flag ? `<img src="${m.flag}" alt="" class="nv-cm-flag">` : ''}
                <span class="nv-rt-all-item__copy">
                    <b>${s.name}</b>
                    <small>${s.op || 'Mobile'} &middot; ${m?.name || s.cc}</small>
                </span>
                <span class="nv-rt-all-item__num">${m?.dial || ''} ${s.phone}</span>
            `;
            b.addEventListener('click', () => {
                pickSaved(s);
                allModal.classList.remove('is-open');
                allModal.setAttribute('aria-hidden', 'true');
            });
            allList.appendChild(b);
        });
    }

    viewAllBtn?.addEventListener('click', () => {
        if (allQ) allQ.value = '';
        renderAllModal();
        allModal?.classList.add('is-open');
        allModal?.setAttribute('aria-hidden', 'false');
        setTimeout(() => allQ?.focus(), 40);
    });
    allClose?.addEventListener('click', () => {
        allModal?.classList.remove('is-open');
        allModal?.setAttribute('aria-hidden', 'true');
    });
    allModal?.addEventListener('click', (e) => {
        if (e.target === allModal) {
            allModal.classList.remove('is-open');
            allModal.setAttribute('aria-hidden', 'true');
        }
    });
    allQ?.addEventListener('input', renderAllModal);

    phoneEl?.addEventListener('input', () => {
        detectFromDigits();
        renderOps();
        notify();
    });

    saveEl?.addEventListener('change', () => {
        bnameWrap?.classList.toggle('is-open', !!saveEl.checked);
        if (saveEl.checked) setTimeout(() => bnameEl?.focus(), 30);
        notify();
    });

    renderSavedChips();
    setCountry(curCc);
    return {
        fill: (cc, phone, opName) => {
            curCc = MARKETS[cc] ? cc : curCc;
            phoneEl.value = phone || '';
            if (opName) curOp = opName;
            setCountry(curCc);
        },
        saveIfChecked: () => {
            if (!saveEl?.checked) return null;
            const rawPhone = (phoneEl.value || '').trim();
            if (!rawPhone) return null;
            const label = (bnameEl?.value || '').trim() || `Saved (${rawPhone.slice(-4)})`;
            const entry = { name: label, cc: curCc, phone: rawPhone, op: curOp };
            savedList = [entry, ...savedList.filter((x) => !(x.cc === curCc && x.phone === rawPhone))];
            writeSaved(savedList);
            renderSavedChips();
            saveEl.checked = false;
            if (bnameEl) bnameEl.value = '';
            bnameWrap?.classList.remove('is-open');
            return entry;
        },
        getState: () => {
            const m = MARKETS[curCc];
            return {
                cc: curCc,
                country: m?.name || curCc,
                dial: m?.dial || '',
                phone: (phoneEl.value || '').trim(),
                fullPhone: `${m?.dial || ''} ${(phoneEl.value || '').trim()}`.trim(),
                operator: curOp,
                saveBeneficiary: !!saveEl?.checked,
                beneficiaryName: (bnameEl?.value || '').trim(),
            };
        }
    };
};
</script>
