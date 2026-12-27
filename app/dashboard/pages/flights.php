<?php

declare(strict_types=1);
/**
 * Flight Search & Booking (app/dashboard/pages/flights.php)
 * 2-row travel search bar, complete ticket cards, multi-passenger Review & Book modal
 * synced with localStorage (nv_passengers_v1 & nv_bookings_v1).
 */
require dirname(__DIR__) . '/partials/travel-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$defaultFrom = 'LOS';
$defaultTo   = 'LHR';
$defaultDepart = '2027-01-18';
$defaultReturn = '2027-01-25';

$airportLookup = [];
foreach ($nvTravelAirports as $ap) {
    $airportLookup[$ap['code']] = $ap['airport'] . ', ' . $ap['city'];
}
$defaultFromName = $airportLookup[$defaultFrom] ?? $defaultFrom;
$defaultToName   = $airportLookup[$defaultTo] ?? $defaultTo;

$fmtShortDate = static function (string $iso, int $addDays = 0): string {
    $ts = strtotime($iso . ' 00:00:00');
    if ($ts === false) {
        return $iso;
    }
    if ($addDays !== 0) {
        $ts = strtotime(($addDays > 0 ? '+' : '') . $addDays . ' day', $ts);
    }
    return date('M j, Y', $ts);
};

// Initial server-rendered sample fares so nv_fmt_local() / nv_fmt_usd() work on first paint
$initialFlights = [
    ['id' => 'FLT-1', 'airline' => $nvTravelAirlines[0], 'flightNo' => 'BA 074',  'dep' => '22:45', 'arr' => '05:20', 'nextDay' => '+1', 'stops' => 'Direct',         'duration' => '6h 35m',  'terminal' => 'T2', 'gate' => 'B14', 'boarding' => '22:00', 'baggage' => '23kg checked + 7kg cabin',  'usd' => 940.00],
    ['id' => 'FLT-2', 'airline' => $nvTravelAirlines[4], 'flightNo' => 'P4 7578', 'dep' => '11:30', 'arr' => '18:15', 'nextDay' => '',   'stops' => 'Direct',         'duration' => '6h 45m',  'terminal' => 'T2', 'gate' => 'A08', 'boarding' => '10:45', 'baggage' => '2 x 23kg checked',          'usd' => 860.00],
    ['id' => 'FLT-3', 'airline' => $nvTravelAirlines[1], 'flightNo' => 'EK 784',  'dep' => '14:20', 'arr' => '06:40', 'nextDay' => '+1', 'stops' => '1 stop (DXB)',   'duration' => '11h 20m', 'terminal' => 'T3', 'gate' => 'C22', 'boarding' => '13:35', 'baggage' => '30kg checked + 7kg cabin',  'usd' => 1025.00],
    ['id' => 'FLT-4', 'airline' => $nvTravelAirlines[2], 'flightNo' => 'QR 1408', 'dep' => '19:10', 'arr' => '11:15', 'nextDay' => '+1', 'stops' => '1 stop (DOH)',   'duration' => '11h 05m', 'terminal' => 'T2', 'gate' => 'D04', 'boarding' => '18:25', 'baggage' => '30kg checked + 7kg cabin',  'usd' => 995.00],
    ['id' => 'FLT-5', 'airline' => $nvTravelAirlines[5], 'flightNo' => 'LH 569',  'dep' => '23:55', 'arr' => '10:30', 'nextDay' => '+1', 'stops' => '1 stop (FRA)',   'duration' => '9h 35m',  'terminal' => 'T1', 'gate' => 'E11', 'boarding' => '23:10', 'baggage' => '23kg checked + 8kg cabin',  'usd' => 915.00],
    ['id' => 'FLT-6', 'airline' => $nvTravelAirlines[3], 'flightNo' => 'KQ 533',  'dep' => '13:15', 'arr' => '05:50', 'nextDay' => '+1', 'stops' => '1 stop (NBO)',   'duration' => '12h 35m', 'terminal' => 'T2', 'gate' => 'A19', 'boarding' => '12:30', 'baggage' => '23kg checked + 7kg cabin',  'usd' => 835.00],
    ['id' => 'FLT-7', 'airline' => $nvTravelAirlines[6], 'flightNo' => 'DL 55',   'dep' => '21:40', 'arr' => '09:10', 'nextDay' => '+1', 'stops' => '1 stop (ATL)',   'duration' => '13h 30m', 'terminal' => 'T3', 'gate' => 'C07', 'boarding' => '20:55', 'baggage' => '2 x 23kg checked',          'usd' => 1090.00],
];
?>

<style>
.nv-trv-search {
    padding: 20px 22px 22px;
    margin-bottom: 18px;
}
.nv-trv-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-bottom: 14px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-trv-tabs {
    display: inline-flex;
    align-items: center;
    gap: 20px;
}
.nv-trv-tab {
    position: relative;
    padding: 6px 2px 10px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-muted);
    background: transparent;
    border: 0;
    cursor: pointer;
    transition: color 0.16s ease;
}
.nv-trv-tab:hover {
    color: var(--nv-ink);
}
.nv-trv-tab.is-active {
    color: var(--nv-ink);
}
.nv-trv-tab.is-active::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: -1px;
    height: 2.5px;
    border-radius: 999px;
    background: var(--nv-accent);
}
.nv-cabin-seg {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    flex-wrap: wrap;
}
.nv-cabin-btn {
    height: 30px;
    padding: 0 13px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
    background: transparent;
    border: 0;
    cursor: pointer;
    transition: background-color 0.16s ease, color 0.16s ease;
}
.nv-cabin-btn:hover {
    color: var(--nv-ink);
}
.nv-cabin-btn.is-active {
    background: var(--nv-ink);
    color: var(--nv-surface);
}
.nv-flt-grid {
    display: grid;
    grid-template-columns: 1.45fr auto 1.45fr 1fr 1fr 0.85fr auto;
    gap: 10px;
    align-items: end;
}
.nv-flt-grid.is-oneway {
    grid-template-columns: 1.45fr auto 1.45fr 1.15fr 0.9fr auto;
}
.nv-flt-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}
.nv-flt-field label {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
    letter-spacing: 0.01em;
}
.nv-flt-input,
.nv-flt-select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 500;
    font-family: inherit;
    outline: none;
    transition: border-color 0.16s ease, background-color 0.16s ease;
}
.nv-flt-input:focus,
.nv-flt-select:focus {
    border-color: var(--nv-accent);
    background: var(--nv-card);
}
.nv-flt-swap {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    margin-bottom: 1px;
    border-radius: 50%;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    cursor: pointer;
    transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.2s var(--nv-ease);
}
.nv-flt-swap:hover {
    background: var(--nv-accent-soft);
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
    transform: rotate(180deg);
}
.nv-flt-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.nv-flt-head h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}
.nv-flt-head small {
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-flt-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.nv-flt-card {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 18px 20px;
    transition: border-color 0.18s ease, transform 0.18s var(--nv-ease);
}
.nv-flt-card:hover {
    border-color: var(--nv-line-2);
    transform: translateY(-1px);
}
.nv-flt-card-main {
    display: grid;
    grid-template-columns: 1.25fr 1.85fr 1fr auto;
    gap: 18px;
    align-items: center;
}
.nv-air-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.nv-air-badge {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    color: #ffffff;
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
}
.nv-air-meta strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-air-meta span {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-flt-leg {
    display: flex;
    align-items: center;
    gap: 14px;
}
.nv-flt-time strong {
    display: block;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-flt-time strong sup {
    font-size: 10.5px;
    font-weight: 600;
    color: var(--nv-accent-text);
    margin-left: 2px;
}
.nv-flt-time span {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
    font-family: var(--nv-mono);
}
.nv-flt-time small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-top: 1px;
}
.nv-flt-path {
    flex: 1;
    min-width: 100px;
    text-align: center;
}
.nv-flt-path small {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-flt-line {
    position: relative;
    height: 2px;
    margin: 6px 0;
    background: var(--nv-line-2);
    border-radius: 2px;
}
.nv-flt-line::before,
.nv-flt-line::after {
    content: "";
    position: absolute;
    top: 50%;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--nv-accent);
    transform: translateY(-50%);
}
.nv-flt-line::before { left: 0; }
.nv-flt-line::after { right: 0; }
.nv-flt-stop-pill {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    border: 1px solid var(--nv-line);
}
.nv-flt-stop-pill.is-direct {
    background: var(--nv-good-soft);
    color: var(--nv-good);
    border-color: transparent;
}
.nv-flt-bag {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-flt-bag strong {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-flt-price {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
}
.nv-flt-price .nv-price-main {
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-flt-price .nv-price-sub {
    font-size: 11.5px;
    color: var(--nv-muted);
    font-family: var(--nv-mono);
}
.nv-flt-meta-strip {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 16px;
    padding-top: 10px;
    border-top: 1px dashed var(--nv-line);
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-flt-meta-strip span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.nv-flt-meta-strip b {
    color: var(--nv-ink-2);
    font-weight: 600;
}
.nv-sn-act {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 34px;
    padding: 0 16px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    background: rgba(255, 138, 0, 0.16);
    color: #B85D00;
    text-decoration: none;
    cursor: pointer;
    border: 0;
    transition: background-color 0.16s ease, color 0.16s ease;
}
.nv-sn-act:hover {
    background: #FF8A00;
    color: #151515;
}
.nv-flt-confirm {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 18px;
    margin-bottom: 16px;
    border-radius: 16px;
    background: var(--nv-good-soft);
    border: 1px solid rgba(22, 163, 74, 0.25);
    color: var(--nv-good);
    font-size: 13px;
    font-weight: 500;
}
.nv-flt-confirm.is-show {
    display: flex;
}
.nv-flt-confirm a {
    display: inline-flex;
    align-items: center;
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--nv-good);
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}
.nv-qm-ticket-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 12px;
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    margin-bottom: 14px;
    font-size: 12px;
}
.nv-qm-ticket-item small {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
}
.nv-qm-ticket-item b {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-qm-pax-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 12px;
}
.nv-qm-pax-row {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 10px;
    align-items: end;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-qm-pax-row label {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 5px;
}
.nv-qm-pax-row .nv-flt-select {
    height: 38px;
    background: var(--nv-card);
}
.nv-qm-seat-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    min-width: 68px;
    padding: 0 12px;
    border-radius: 10px;
    background: rgba(43, 91, 255, 0.12);
    color: #2B5BFF;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 700;
}
.nv-qm-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 12px;
}
.nv-qm-field label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-toast.is-show {
    pointer-events: auto;
}
.nv-toast a {
    color: var(--nv-accent);
    margin-left: 8px;
    text-decoration: underline;
}
@media (max-width: 1180px) {
    .nv-flt-grid,
    .nv-flt-grid.is-oneway {
        grid-template-columns: 1fr auto 1fr 1fr;
    }
}
@media (max-width: 920px) {
    .nv-flt-card-main {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .nv-flt-price {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
    }
}
@media (max-width: 640px) {
    .nv-flt-grid,
    .nv-flt-grid.is-oneway {
        grid-template-columns: 1fr;
    }
    .nv-flt-swap {
        width: 100%;
        border-radius: 12px;
    }
    .nv-qm-ticket-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- In-page 2-Row Flight Search Card -->
<section class="nv-card nv-trv-search" aria-label="Search flights">
    <div class="nv-trv-top">
        <div class="nv-trv-tabs" role="tablist" aria-label="Trip type">
            <button type="button" class="nv-trv-tab is-active" data-trip="Round trip" role="tab" aria-selected="true">Round trip</button>
            <button type="button" class="nv-trv-tab" data-trip="One way" role="tab" aria-selected="false">One way</button>
        </div>

        <div class="nv-cabin-seg" role="radiogroup" aria-label="Cabin class">
            <button type="button" class="nv-cabin-btn is-active" data-cabin="Economy" aria-pressed="true">Economy</button>
            <button type="button" class="nv-cabin-btn" data-cabin="Premium" aria-pressed="false">Premium</button>
            <button type="button" class="nv-cabin-btn" data-cabin="Business" aria-pressed="false">Business</button>
            <button type="button" class="nv-cabin-btn" data-cabin="First" aria-pressed="false">First</button>
        </div>
    </div>

    <form id="nv-flt-form" class="nv-flt-grid">
        <div class="nv-flt-field">
            <label for="nv-flt-from">Where from?</label>
            <select id="nv-flt-from" class="nv-flt-select">
                <?php foreach ($nvTravelAirports as $ap): ?>
                    <option value="<?= htmlspecialchars($ap['code'], ENT_QUOTES, 'UTF-8') ?>" <?= $ap['code'] === $defaultFrom ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ap['code'] . ' - ' . $ap['city'] . ', ' . $ap['country'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="button" id="nv-flt-swap" class="nv-flt-swap" aria-label="Swap origin and destination" title="Swap airports">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="17 1 21 5 17 9" />
                <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                <polyline points="7 23 3 19 7 15" />
                <path d="M21 13v2a4 4 0 0 1-4 4H3" />
            </svg>
        </button>

        <div class="nv-flt-field">
            <label for="nv-flt-to">Where to?</label>
            <select id="nv-flt-to" class="nv-flt-select">
                <?php foreach ($nvTravelAirports as $ap): ?>
                    <option value="<?= htmlspecialchars($ap['code'], ENT_QUOTES, 'UTF-8') ?>" <?= $ap['code'] === $defaultTo ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ap['code'] . ' - ' . $ap['city'] . ', ' . $ap['country'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-flt-field">
            <label for="nv-flt-depart">Departure</label>
            <input type="date" id="nv-flt-depart" class="nv-flt-input" value="<?= $defaultDepart ?>" required>
        </div>

        <div class="nv-flt-field" id="nv-flt-return-wrap">
            <label for="nv-flt-return">Return</label>
            <input type="date" id="nv-flt-return" class="nv-flt-input" value="<?= $defaultReturn ?>">
        </div>

        <div class="nv-flt-field">
            <label for="nv-flt-pax">Seats</label>
            <select id="nv-flt-pax" class="nv-flt-select">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'seat' : 'seats' ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 22px;">
            Search
        </button>
    </form>
</section>

<!-- Inline Booking Confirmation Banner -->
<div id="nv-flt-confirm" class="nv-flt-confirm" role="status" aria-live="polite">
    <span id="nv-flt-confirm-msg"></span>
    <a href="index.php?page=bookings">View in My bookings</a>
</div>

<!-- Results Header -->
<div class="nv-flt-head">
    <div>
        <h2 id="nv-flt-route-title">LOS -> LHR (Round trip)</h2>
        <small id="nv-flt-route-sub">Showing 7 available fares &middot; 1 seat &middot; Economy</small>
    </div>
    <small>Displayed in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?>)</small>
</div>

<!-- Live Flight Results -->
<div id="nv-flt-results" class="nv-flt-list">
    <?php foreach ($initialFlights as $f): ?>
        <?php
        $depFmt = $fmtShortDate($defaultDepart, 0);
        $arrFmt = $fmtShortDate($defaultDepart, $f['nextDay'] === '+1' ? 1 : 0);
        $isDirect = ($f['stops'] === 'Direct');
        ?>
        <article class="nv-card nv-flt-card">
            <div class="nv-flt-card-main">
                <div class="nv-air-brand">
                    <div class="nv-air-badge" style="background:<?= htmlspecialchars($f['airline']['color'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($f['airline']['code'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div class="nv-air-meta">
                        <strong><?= htmlspecialchars($f['airline']['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars($f['flightNo'], ENT_QUOTES, 'UTF-8') ?> &middot; Economy</span>
                    </div>
                </div>

                <div class="nv-flt-leg">
                    <div class="nv-flt-time">
                        <strong><?= htmlspecialchars($f['dep'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars($defaultFrom, ENT_QUOTES, 'UTF-8') ?></span>
                        <small><?= htmlspecialchars($depFmt, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="nv-flt-path">
                        <small><?= htmlspecialchars($f['duration'], ENT_QUOTES, 'UTF-8') ?></small>
                        <div class="nv-flt-line"></div>
                        <span class="nv-flt-stop-pill<?= $isDirect ? ' is-direct' : '' ?>"><?= htmlspecialchars($f['stops'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="nv-flt-time">
                        <strong><?= htmlspecialchars($f['arr'], ENT_QUOTES, 'UTF-8') ?><?php if ($f['nextDay'] !== ''): ?><sup><?= htmlspecialchars($f['nextDay'], ENT_QUOTES, 'UTF-8') ?></sup><?php endif; ?></strong>
                        <span><?= htmlspecialchars($defaultTo, ENT_QUOTES, 'UTF-8') ?></span>
                        <small><?= htmlspecialchars($arrFmt, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                </div>

                <div class="nv-flt-bag">
                    <strong><?= htmlspecialchars($f['baggage'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>1 seat &middot; Economy</span>
                </div>

                <div class="nv-flt-price">
                    <div style="text-align:right">
                        <div class="nv-price-main"><?= htmlspecialchars(nv_fmt_local($f['usd']), ENT_QUOTES, 'UTF-8') ?></div>
                        <?php if ($isConverted): ?>
                            <div class="nv-price-sub"><?= htmlspecialchars(nv_fmt_usd($f['usd']), ENT_QUOTES, 'UTF-8') ?> USD</div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="nv-sn-act" data-flt-idx="<?= htmlspecialchars($f['id'], ENT_QUOTES, 'UTF-8') ?>">Select flight</button>
                </div>
            </div>

            <div class="nv-flt-meta-strip">
                <span>Route: <b><?= htmlspecialchars($defaultFrom . ' -> ' . $defaultTo, ENT_QUOTES, 'UTF-8') ?></b> (<?= htmlspecialchars($defaultFromName . ' to ' . $defaultToName, ENT_QUOTES, 'UTF-8') ?>)</span>
                <span>Terminal: <b><?= htmlspecialchars($f['terminal'], ENT_QUOTES, 'UTF-8') ?></b></span>
                <span>Gate: <b><?= htmlspecialchars($f['gate'], ENT_QUOTES, 'UTF-8') ?></b></span>
                <span>Boarding: <b><?= htmlspecialchars($f['boarding'], ENT_QUOTES, 'UTF-8') ?></b></span>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<!-- Review & Book Modal -->
<div id="nv-flt-modal" class="nv-qmodal" role="dialog" aria-modal="true" aria-labelledby="nv-flt-modal-title">
    <div class="nv-qmodal__box" style="max-width:520px;max-height:calc(100vh - 36px);overflow-y:auto;">
        <button type="button" class="nv-qmodal__close" id="nv-flt-modal-close" aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>

        <div class="nv-qmodal__art" id="nv-flt-modal-art" style="background:#075AAA;height:118px;justify-content:flex-start;align-items:flex-end;">
            <span class="nv-qm-badge" id="nv-flt-modal-badge">Round trip &middot; Economy</span>
            <div style="position:relative;z-index:2;">
                <div id="nv-flt-modal-airline" style="font-size:12.5px;opacity:0.9;font-weight:600;">British Airways &middot; BA 074</div>
                <div id="nv-flt-modal-route" style="font-size:22px;font-weight:700;letter-spacing:-0.02em;margin-top:2px;">LOS -> LHR</div>
            </div>
        </div>

        <form id="nv-flt-book-form" class="nv-qmodal__body">
            <div class="nv-qmodal__eyebrow">Review &amp; Book</div>
            <h2 id="nv-flt-modal-title">Confirm ticket &amp; passengers</h2>

            <div class="nv-qm-ticket-grid" id="nv-flt-modal-summary"></div>

            <div id="nv-flt-pax-rows" class="nv-qm-pax-list"></div>

            <div class="nv-qm-field">
                <label for="nv-flt-email">Contact email for e-ticket</label>
                <input type="email" id="nv-flt-email" class="nv-flt-input" placeholder="name@example.com" required>
            </div>

            <div class="nv-qm-field">
                <label for="nv-flt-wallet">Pay from wallet</label>
                <select id="nv-flt-wallet" class="nv-flt-select" required></select>
                <div style="display:flex;justify-content:space-between;gap:8px;font-size:11.5px;color:var(--nv-muted);margin-top:2px;font-variant-numeric:tabular-nums">
                    <span id="nv-flt-wallet-bal">Available: ...</span>
                    <span id="nv-flt-wallet-debit">Debit: ...</span>
                </div>
                <div id="nv-flt-bal-warn" style="margin-top:4px;padding:8px 11px;border-radius:10px;background:var(--nv-bad-soft);color:var(--nv-bad);font-size:12px;font-weight:600" hidden></div>
            </div>

            <div class="nv-qmodal__foot">
                <div>
                    <small id="nv-flt-modal-usd"><?= htmlspecialchars(nv_fmt_local(940), ENT_QUOTES, 'UTF-8') ?></small>
                    <b id="nv-flt-modal-local"><?= htmlspecialchars(nv_fmt_local(940), ENT_QUOTES, 'UTF-8') ?></b>
                </div>
                <button type="submit" id="nv-flt-submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px;">
                    Confirm &amp; book
                </button>
            </div>
        </form>
    </div>
</div>

<div class="nv-toast" id="nv-flt-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    const AIRPORTS = <?= json_encode($nvTravelAirports, JSON_UNESCAPED_UNICODE) ?>;
    const AIRLINES = <?= json_encode($nvTravelAirlines, JSON_UNESCAPED_UNICODE) ?>;
    const PAX_SEED = <?= json_encode($nvPassengersSeed, JSON_UNESCAPED_UNICODE) ?>;
    const BKG_SEED = <?= json_encode($nvBookingsSeed, JSON_UNESCAPED_UNICODE) ?>;
    const CUR_CODE = <?= json_encode($nvActiveCur) ?>;
    const CUR_META = <?= json_encode($nvCurMeta, JSON_UNESCAPED_UNICODE) ?>;
    const DEFAULT_WALLET = <?= json_encode((string) ($nvCustomerDefaultWallet ?? 'NGN')) ?>;
    const WALLETS = window.nvCustomerWallets;
    const API = window.nvCustomerApi;

    const PAX_KEY = 'nv_passengers_v1';
    const BKG_KEY = 'nv_bookings_v1';

    const readStore = (key, seed) => {
        try {
            const raw = localStorage.getItem(key);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
            localStorage.setItem(key, JSON.stringify(seed));
        } catch (e) {}
        return seed.slice();
    };

    const saveStore = (key, data) => {
        try { localStorage.setItem(key, JSON.stringify(data)); } catch (e) {}
    };

    const fmtUsd = (usd) => '$' + Number(usd).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtLocal = (usd) => {
        const dec = Number(CUR_META.decimals || 0);
        const val = Number(usd) * Number(CUR_META.rate || 1);
        return (CUR_META.symbol || '$') + val.toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec });
    };

    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const fmtDate = (iso, addDays = 0) => {
        if (!iso) return 'TBD';
        const d = new Date(iso + 'T00:00:00');
        if (Number.isNaN(d.getTime())) return iso;
        if (addDays) d.setDate(d.getDate() + addDays);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    };

    const getAirportName = (code) => {
        const ap = AIRPORTS.find((a) => a.code === code);
        return ap ? `${ap.airport}, ${ap.city}` : code;
    };

    const toastEl = document.getElementById('nv-flt-toast');
    let toastTimer;
    const showToast = (htmlMsg) => {
        if (!toastEl) return;
        toastEl.innerHTML = htmlMsg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 4500);
    };

    const form = document.getElementById('nv-flt-form');
    const fromEl = document.getElementById('nv-flt-from');
    const toEl = document.getElementById('nv-flt-to');
    const swapBtn = document.getElementById('nv-flt-swap');
    const departEl = document.getElementById('nv-flt-depart');
    const returnWrap = document.getElementById('nv-flt-return-wrap');
    const returnEl = document.getElementById('nv-flt-return');
    const paxEl = document.getElementById('nv-flt-pax');
    const resultsEl = document.getElementById('nv-flt-results');
    const titleEl = document.getElementById('nv-flt-route-title');
    const subEl = document.getElementById('nv-flt-route-sub');
    const confirmBox = document.getElementById('nv-flt-confirm');
    const confirmMsg = document.getElementById('nv-flt-confirm-msg');

    let tripType = 'Round trip';
    let cabinClass = 'Economy';
    let currentFlights = [];
    let selectedFlight = null;

    const cabinMultipliers = {
        'Economy': 1,
        'Premium': 1.45,
        'Premium Economy': 1.45,
        'Business': 2.35,
        'First': 3.4
    };

    const cabinBaggage = {
        'Economy': '23kg checked + 7kg cabin',
        'Premium': '2 x 23kg checked + 8kg cabin',
        'Premium Economy': '2 x 23kg checked + 8kg cabin',
        'Business': '40kg checked + 2 x 8kg cabin',
        'First': '50kg checked + lounge & chauffeur'
    };

    const cabinSeatRow = {
        'Economy': 14,
        'Premium': 8,
        'Premium Economy': 8,
        'Business': 2,
        'First': 1
    };

    const seatLetters = ['A', 'B', 'C', 'D', 'E', 'F'];

    const assignSeats = (cabin, count) => {
        const row = cabinSeatRow[cabin] || 14;
        const out = [];
        for (let i = 0; i < count; i++) {
            out.push(`${row}${seatLetters[i % seatLetters.length]}`);
        }
        return out;
    };

    const baseSchedules = [
        { code: 'BA', num: '074',  dep: '22:45', arr: '05:20', next: '+1', stops: 'Direct',       dur: '6h 35m',  terminal: 'T2', gate: 'B14', boarding: '22:00', baseUsd: 940 },
        { code: 'P4', num: '7578', dep: '11:30', arr: '18:15', next: '',   stops: 'Direct',       dur: '6h 45m',  terminal: 'T2', gate: 'A08', boarding: '10:45', baseUsd: 860 },
        { code: 'EK', num: '784',  dep: '14:20', arr: '06:40', next: '+1', stops: '1 stop (DXB)', dur: '11h 20m', terminal: 'T3', gate: 'C22', boarding: '13:35', baseUsd: 1025 },
        { code: 'QR', num: '1408', dep: '19:10', arr: '11:15', next: '+1', stops: '1 stop (DOH)', dur: '11h 05m', terminal: 'T2', gate: 'D04', boarding: '18:25', baseUsd: 995 },
        { code: 'LH', num: '569',  dep: '23:55', arr: '10:30', next: '+1', stops: '1 stop (FRA)', dur: '9h 35m',  terminal: 'T1', gate: 'E11', boarding: '23:10', baseUsd: 915 },
        { code: 'KQ', num: '533',  dep: '13:15', arr: '05:50', next: '+1', stops: '1 stop (NBO)', dur: '12h 35m', terminal: 'T2', gate: 'A19', boarding: '12:30', baseUsd: 835 },
        { code: 'DL', num: '55',   dep: '21:40', arr: '09:10', next: '+1', stops: '1 stop (ATL)', dur: '13h 30m', terminal: 'T3', gate: 'C07', boarding: '20:55', baseUsd: 1090 }
    ];

    document.querySelectorAll('[data-trip]').forEach((btn) => {
        btn.addEventListener('click', () => {
            tripType = btn.getAttribute('data-trip') || 'Round trip';
            document.querySelectorAll('[data-trip]').forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            const isOneWay = tripType === 'One way';
            returnWrap.style.display = isOneWay ? 'none' : '';
            returnEl.disabled = isOneWay;
            form.classList.toggle('is-oneway', isOneWay);
            renderFlights();
        });
    });

    document.querySelectorAll('[data-cabin]').forEach((btn) => {
        btn.addEventListener('click', () => {
            cabinClass = btn.getAttribute('data-cabin') || 'Economy';
            document.querySelectorAll('[data-cabin]').forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            renderFlights();
        });
    });

    swapBtn.addEventListener('click', () => {
        const tmp = fromEl.value;
        fromEl.value = toEl.value;
        toEl.value = tmp;
        renderFlights();
    });

    const buildFlights = () => {
        const from = fromEl.value;
        const to = toEl.value;
        const fromName = getAirportName(from);
        const toName = getAirportName(to);
        const seatsCount = Math.max(1, Math.min(6, parseInt(paxEl.value || '1', 10)));
        const cabin = cabinClass || 'Economy';
        const depart = departEl.value || '2027-01-18';
        const ret = tripType === 'One way' ? '' : (returnEl.value || '2027-01-25');
        const tripFactor = tripType === 'One way' ? 0.58 : 1;
        const cabFactor = cabinMultipliers[cabin] || 1;
        const routeSeed = (from.charCodeAt(0) + to.charCodeAt(1)) % 45;

        return baseSchedules.map((s, idx) => {
            const airline = AIRLINES.find((a) => a.code === s.code) || AIRLINES[idx % AIRLINES.length];
            const unitUsd = Math.round((s.baseUsd + routeSeed) * tripFactor * cabFactor);
            const totalUsd = unitUsd * seatsCount;
            const seatList = assignSeats(cabin, seatsCount);
            return {
                id: 'FLT-' + (idx + 1),
                airline,
                flightNo: s.code + ' ' + s.num,
                from,
                to,
                fromName,
                toName,
                dep: s.dep,
                arr: s.arr,
                nextDay: s.next,
                depDateFmt: fmtDate(depart, 0),
                arrDateFmt: fmtDate(depart, s.next === '+1' ? 1 : 0),
                stops: s.stops,
                duration: s.dur,
                terminal: s.terminal,
                gate: s.gate,
                boarding: s.boarding,
                baggage: cabinBaggage[cabin] || cabinBaggage.Economy,
                tripType,
                cabin,
                seatsCount,
                seatList,
                seatsStr: seatList.join(', '),
                depart,
                ret,
                unitUsd,
                totalUsd
            };
        });
    };

    const renderFlights = () => {
        const from = fromEl.value;
        const to = toEl.value;
        if (from === to) {
            showToast('Origin and destination cannot be the same airport');
            return;
        }
        currentFlights = buildFlights();
        const seatsCount = currentFlights[0].seatsCount;
        const cabin = currentFlights[0].cabin;

        titleEl.textContent = `${from} -> ${to} (${tripType})`;
        subEl.textContent = `Showing ${currentFlights.length} available fares · ${seatsCount} ${seatsCount === 1 ? 'seat' : 'seats'} · ${cabin}`;

        resultsEl.innerHTML = currentFlights.map((f) => `
            <article class="nv-card nv-flt-card">
                <div class="nv-flt-card-main">
                    <div class="nv-air-brand">
                        <div class="nv-air-badge" style="background:${esc(f.airline.color)}">${esc(f.airline.code)}</div>
                        <div class="nv-air-meta">
                            <strong>${esc(f.airline.name)}</strong>
                            <span>${esc(f.flightNo)} &middot; ${esc(f.cabin)}</span>
                        </div>
                    </div>
                    <div class="nv-flt-leg">
                        <div class="nv-flt-time">
                            <strong>${esc(f.dep)}</strong>
                            <span>${esc(f.from)}</span>
                            <small>${esc(f.depDateFmt)}</small>
                        </div>
                        <div class="nv-flt-path">
                            <small>${esc(f.duration)}</small>
                            <div class="nv-flt-line"></div>
                            <span class="nv-flt-stop-pill${f.stops === 'Direct' ? ' is-direct' : ''}">${esc(f.stops)}</span>
                        </div>
                        <div class="nv-flt-time">
                            <strong>${esc(f.arr)}${f.nextDay ? `<sup>${esc(f.nextDay)}</sup>` : ''}</strong>
                            <span>${esc(f.to)}</span>
                            <small>${esc(f.arrDateFmt)}</small>
                        </div>
                    </div>
                    <div class="nv-flt-bag">
                        <strong>${esc(f.baggage)}</strong>
                        <span>${f.seatsCount} ${f.seatsCount === 1 ? 'seat' : 'seats'} &middot; ${esc(f.cabin)}</span>
                    </div>
                    <div class="nv-flt-price">
                        <div style="text-align:right">
                            <div class="nv-price-main">${esc(fmtLocal(f.totalUsd))}</div>
                            ${f.seatsCount > 1 ? `<div class="nv-price-sub">${esc(fmtLocal(f.unitUsd))} x ${f.seatsCount} seats</div>` : ''}
                            ${CUR_CODE !== 'USD' ? `<div class="nv-price-sub">${esc(fmtUsd(f.totalUsd))} USD</div>` : ''}
                        </div>
                        <button type="button" class="nv-sn-act" data-flt-idx="${esc(f.id)}">Select flight</button>
                    </div>
                </div>
                <div class="nv-flt-meta-strip">
                    <span>Route: <b>${esc(f.from)} -> ${esc(f.to)}</b> (${esc(f.fromName)} to ${esc(f.toName)})</span>
                    <span>Terminal: <b>${esc(f.terminal)}</b></span>
                    <span>Gate: <b>${esc(f.gate)}</b></span>
                    <span>Boarding: <b>${esc(f.boarding)}</b></span>
                </div>
            </article>
        `).join('');
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        renderFlights();
    });

    // Modal Elements
    const modal = document.getElementById('nv-flt-modal');
    const modalClose = document.getElementById('nv-flt-modal-close');
    const modalArt = document.getElementById('nv-flt-modal-art');
    const modalBadge = document.getElementById('nv-flt-modal-badge');
    const modalAirline = document.getElementById('nv-flt-modal-airline');
    const modalRoute = document.getElementById('nv-flt-modal-route');
    const modalSummary = document.getElementById('nv-flt-modal-summary');
    const paxRowsEl = document.getElementById('nv-flt-pax-rows');
    const emailInput = document.getElementById('nv-flt-email');
    const modalUsd = document.getElementById('nv-flt-modal-usd');
    const modalLocal = document.getElementById('nv-flt-modal-local');
    const walletSel = document.getElementById('nv-flt-wallet');
    const walletBalEl = document.getElementById('nv-flt-wallet-bal');
    const walletDebEl = document.getElementById('nv-flt-wallet-debit');
    const balWarnEl = document.getElementById('nv-flt-bal-warn');
    const submitBtn = document.getElementById('nv-flt-submit');
    const bookForm = document.getElementById('nv-flt-book-form');

    const getWalletCode = () => (walletSel && walletSel.value) ? walletSel.value.toUpperCase() : DEFAULT_WALLET;
    const fmtNative = (amt, code) => WALLETS ? WALLETS.fmtNative(amt, code) : fmtLocal(amt);

    function syncFlightWalletUi() {
        if (!selectedFlight) return;
        const code = getWalletCode();
        const w = WALLETS ? WALLETS.get(code) : null;
        const need = WALLETS ? WALLETS.nativeFromUsd(selectedFlight.totalUsd, code) : selectedFlight.totalUsd * Number(CUR_META.rate || 1);
        const bal = w ? Number(w.amount || 0) : 0;
        const ok = !WALLETS || WALLETS.canAfford(selectedFlight.totalUsd, code);

        if (walletBalEl) walletBalEl.textContent = `Available: ${fmtNative(bal, code)}`;
        if (walletDebEl) walletDebEl.textContent = `Debit: ${fmtNative(need, code)}`;
        if (modalLocal) modalLocal.textContent = fmtNative(need, code);
        if (modalUsd) {
            const unitBreak = selectedFlight.seatsCount > 1
                ? `${fmtLocal(selectedFlight.unitUsd)} x ${selectedFlight.seatsCount} seats · `
                : '';
            modalUsd.textContent = `${unitBreak}${code} wallet debit`;
        }
        if (balWarnEl) {
            if (!ok) {
                balWarnEl.hidden = false;
                balWarnEl.textContent = `Insufficient ${code} balance. Need ${fmtNative(need, code)}, available ${fmtNative(bal, code)}. Switch wallet or fund your balance.`;
            } else {
                balWarnEl.hidden = true;
                balWarnEl.textContent = '';
            }
        }
        if (submitBtn) {
            submitBtn.disabled = !ok;
            submitBtn.style.opacity = ok ? '1' : '0.55';
        }
    }

    if (WALLETS && walletSel) {
        WALLETS.syncSelect(walletSel, DEFAULT_WALLET);
    }
    walletSel?.addEventListener('change', syncFlightWalletUi);
    window.addEventListener('nv:customer:wallets', () => {
        if (WALLETS && walletSel) WALLETS.syncSelect(walletSel, getWalletCode());
        syncFlightWalletUi();
    });

    const renderPassengerRows = (flight) => {
        const paxList = readStore(PAX_KEY, PAX_SEED);
        const optionsHtml = (selectedIdx) => paxList.map((p, idx) =>
            `<option value="${esc(p.id)}" data-email="${esc(p.email || '')}" ${idx === selectedIdx ? 'selected' : ''}>${esc(p.first + ' ' + p.last)} (${esc(p.passport || p.nationality)})</option>`
        ).join('');

        paxRowsEl.innerHTML = flight.seatList.map((seat, idx) => `
            <div class="nv-qm-pax-row">
                <div>
                    <label for="nv-flt-pax-row-${idx}">Passenger ${idx + 1}</label>
                    <select id="nv-flt-pax-row-${idx}" class="nv-flt-select" data-pax-slot="${idx}" required>
                        ${optionsHtml(idx % paxList.length)}
                    </select>
                </div>
                <span class="nv-qm-seat-badge" title="Assigned seat">Seat ${esc(seat)}</span>
            </div>
        `).join('');

        const firstPax = paxList[0];
        if (firstPax && firstPax.email) {
            emailInput.value = firstPax.email;
        }
    };

    paxRowsEl.addEventListener('change', (e) => {
        const sel = e.target.closest('[data-pax-slot="0"]');
        if (!sel) return;
        const opt = sel.options[sel.selectedIndex];
        if (opt && opt.dataset.email) {
            emailInput.value = opt.dataset.email;
        }
    });

    const openModal = (flight) => {
        selectedFlight = flight;
        renderPassengerRows(flight);
        modalArt.style.background = flight.airline.color;
        modalBadge.textContent = `${flight.tripType} · ${flight.cabin}`;
        modalAirline.textContent = `${flight.airline.name} · ${flight.flightNo}`;
        modalRoute.textContent = `${flight.from} -> ${flight.to}`;

        const dateLine = flight.tripType === 'Round trip' && flight.ret
            ? `${flight.depDateFmt} - ${fmtDate(flight.ret)}`
            : flight.depDateFmt;

        modalSummary.innerHTML = `
            <div class="nv-qm-ticket-item">
                <small>Route</small>
                <b>${esc(flight.from)} -> ${esc(flight.to)} (${esc(flight.stops)})</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Flight &amp; Cabin</small>
                <b>${esc(flight.flightNo)} &middot; ${esc(flight.cabin)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Departure</small>
                <b>${esc(flight.dep)} &middot; ${esc(flight.depDateFmt)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Arrival</small>
                <b>${esc(flight.arr)}${esc(flight.nextDay)} &middot; ${esc(flight.arrDateFmt)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Duration &amp; Dates</small>
                <b>${esc(flight.duration)} &middot; ${esc(dateLine)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Terminal / Gate / Boarding</small>
                <b>${esc(flight.terminal)} &middot; Gate ${esc(flight.gate)} &middot; ${esc(flight.boarding)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Baggage</small>
                <b>${esc(flight.baggage)}</b>
            </div>
            <div class="nv-qm-ticket-item">
                <small>Seats (${flight.seatsCount})</small>
                <b>${esc(flight.seatsStr)}</b>
            </div>
        `;

        if (WALLETS && walletSel) {
            WALLETS.syncSelect(walletSel, getWalletCode());
        }
        syncFlightWalletUi();
        modal.classList.add('is-open');
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
    };

    resultsEl.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-flt-idx]');
        if (!btn) return;
        const id = btn.getAttribute('data-flt-idx');
        const flight = currentFlights.find((f) => f.id === id);
        if (flight) openModal(flight);
    });

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    const makePnr = (prefix) => {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let out = prefix;
        for (let i = 0; i < 4; i++) out += chars[Math.floor(Math.random() * chars.length)];
        return out;
    };

    bookForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!selectedFlight) return;
        const walletCode = getWalletCode();
        const nativeAmount = WALLETS ? WALLETS.nativeFromUsd(selectedFlight.totalUsd, walletCode) : selectedFlight.totalUsd * Number(CUR_META.rate || 1);
        if (WALLETS && !WALLETS.canAfford(selectedFlight.totalUsd, walletCode)) {
            syncFlightWalletUi();
            showToast(`Insufficient ${walletCode} wallet balance.`);
            return;
        }
        if (WALLETS && !WALLETS.debitUsd(selectedFlight.totalUsd, walletCode)) {
            syncFlightWalletUi();
            showToast(`Insufficient ${walletCode} wallet balance.`);
            return;
        }

        const paxList = readStore(PAX_KEY, PAX_SEED);
        const selects = Array.from(paxRowsEl.querySelectorAll('select[data-pax-slot]'));
        const passengers = selects.map((sel) => {
            const p = paxList.find((x) => x.id === sel.value) || paxList[0];
            return p ? `${p.first} ${p.last}` : 'Ada Okafor';
        });

        const travellerSummary = passengers.length > 1
            ? `${passengers[0]} +${passengers.length - 1} more`
            : (passengers[0] || 'Ada Okafor');

        const pnr = makePnr(selectedFlight.airline.code);
        const nowStr = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const bkgId = 'BKG-' + Math.floor(5000 + Math.random() * 4900);
        const txnRef = 'TXN-' + Math.floor(992000 + Math.random() * 7999);

        const newBooking = {
            id: bkgId,
            pnr: pnr,
            type: 'Flight',
            title: `${selectedFlight.from} -> ${selectedFlight.to} (${selectedFlight.tripType})`,
            sub: `${selectedFlight.airline.name} ${selectedFlight.flightNo} · ${selectedFlight.cabin} · ${selectedFlight.seatsCount} ${selectedFlight.seatsCount === 1 ? 'seat' : 'seats'}`,
            from: selectedFlight.from,
            to: selectedFlight.to,
            fromName: selectedFlight.fromName,
            toName: selectedFlight.toName,
            depTime: selectedFlight.dep,
            arrTime: selectedFlight.arr,
            nextDay: selectedFlight.nextDay,
            duration: selectedFlight.duration,
            stops: selectedFlight.stops,
            flightNo: selectedFlight.flightNo,
            airline: selectedFlight.airline.name,
            boarding: selectedFlight.boarding,
            terminal: selectedFlight.terminal,
            gate: selectedFlight.gate,
            cabin: selectedFlight.cabin,
            baggage: selectedFlight.baggage,
            seats: selectedFlight.seatsStr,
            passengers: passengers,
            traveller: travellerSummary,
            travel_date: selectedFlight.depart,
            return_date: selectedFlight.ret,
            created: nowStr,
            usd: selectedFlight.totalUsd,
            wallet_code: walletCode,
            native_amount: nativeAmount,
            status: 'Confirmed',
            ref: txnRef,
            email: emailInput.value.trim()
        };

        const bookings = readStore(BKG_KEY, BKG_SEED);
        bookings.unshift(newBooking);
        saveStore(BKG_KEY, bookings);

        API?.dispatch('travel.book_flight', {
            booking_id: bkgId,
            pnr,
            ref: txnRef,
            from: selectedFlight.from,
            to: selectedFlight.to,
            trip_type: selectedFlight.tripType,
            cabin: selectedFlight.cabin,
            flight_no: selectedFlight.flightNo,
            airline: selectedFlight.airline.name,
            depart: selectedFlight.depart,
            return_date: selectedFlight.ret,
            seats: selectedFlight.seatsStr,
            passengers,
            usd: selectedFlight.totalUsd,
            wallet_code: walletCode,
            native_amount: nativeAmount,
            email: emailInput.value.trim(),
        });

        const paidLbl = fmtNative(nativeAmount, walletCode);
        closeModal();
        confirmMsg.textContent = `Flight booked for ${passengers.join(', ')} (${selectedFlight.seatsStr}). PNR ${pnr} confirmed (${paidLbl} from ${walletCode} Wallet).`;
        confirmBox.classList.add('is-show');
        showToast(`Booking confirmed (PNR ${pnr}) <a href="index.php?page=bookings">My bookings</a>`);
    });

    // Hydrate initial state
    currentFlights = buildFlights();
})();
</script>
