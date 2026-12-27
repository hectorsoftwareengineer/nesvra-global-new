<?php

declare(strict_types=1);
/**
 * My Bookings (app/dashboard/pages/bookings.php)
 * Synced with flights.php and hotels.php via nv_bookings_v1 in localStorage.
 * Flush Tostra table with search, Type filter, Status filter pills,
 * Boarding Pass / Hotel Voucher (.nv-qmodal + PNG canvas export), Receipt (data-rcp-open), and Cancel.
 */

require dirname(__DIR__) . '/partials/travel-data.php';
require dirname(__DIR__) . '/partials/receipt-modal.php';

$isConverted = ($nvActiveCur !== 'USD');

// Pre-format seeded bookings with nv_fmt_local() and nv_fmt_usd()
$seededBookings = array_map(static function (array $b): array {
    $usd = (float) ($b['usd'] ?? 0);
    return $b + [
        'localFmt' => nv_fmt_local($usd),
        'usdFmt'   => nv_fmt_usd($usd),
    ];
}, $nvBookingsSeed);

$curConfig = [
    'code'        => $nvActiveCur,
    'symbol'      => (string) ($nvCurMeta['symbol'] ?? '$'),
    'rate'        => (float) ($nvCurMeta['rate'] ?? 1),
    'decimals'    => (int) ($nvCurMeta['decimals'] ?? 2),
    'isConverted' => $isConverted,
];

$initStatus = strtolower(trim((string) ($_GET['status'] ?? 'all')));
if (!in_array($initStatus, ['all', 'confirmed', 'pending', 'cancelled'], true)) {
    $initStatus = 'all';
}

$initType = strtolower(trim((string) ($_GET['type'] ?? 'all')));
if (!in_array($initType, ['all', 'flight', 'hotel'], true)) {
    $initType = 'all';
}
?>
<style>
.nv-bk-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
}
.nv-bk-act-rcp {
    display: inline-flex;
    align-items: center;
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(43, 91, 255, 0.12);
    color: #2B5BFF;
    border: 0;
    cursor: pointer;
    transition: background-color .16s ease, color .16s ease;
}
.nv-bk-act-rcp:hover {
    background: #2B5BFF;
    color: #FFFFFF;
}
.nv-bk-act-cancel {
    display: inline-flex;
    align-items: center;
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    border: 0;
    cursor: pointer;
    transition: background-color .16s ease, color .16s ease;
}
.nv-bk-act-cancel:hover {
    background: var(--nv-bad);
    color: #FFFFFF;
}

/* Boarding Pass & Hotel Voucher Modal */
#nv-bk-pass-modal {
    overflow-y: auto;
}
.nv-bp-box {
    max-width: 470px !important;
    background: transparent !important;
    box-shadow: none !important;
    overflow: visible !important;
    margin: auto;
}
.nv-bp-close {
    background: #FFFFFF !important;
    color: #151515 !important;
    top: -12px !important;
    right: -12px !important;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
    z-index: 6 !important;
}
.nv-bp-ticket {
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 24px 48px rgba(6, 27, 82, 0.32);
}
.nv-bp-top {
    background: var(--nv-card);
    padding: 22px 24px 18px;
}
.nv-bp-head-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
}
.nv-bp-brand {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--nv-muted);
}
.nv-bp-brand-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2B5BFF;
}
.nv-bp-route-track {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
}
.nv-bp-dir-lbl {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--nv-muted);
}
.nv-bp-flight-line {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #2B5BFF;
}
.nv-bp-flight-line .nv-bp-o {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    border: 2px solid #2B5BFF;
    flex-shrink: 0;
}
.nv-bp-flight-line .nv-bp-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2B5BFF;
    flex-shrink: 0;
}
.nv-bp-flight-line .nv-bp-dots {
    flex: 1;
    height: 0;
    border-top: 2px dotted rgba(43, 91, 255, 0.45);
}
.nv-bp-iata-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-bp-iata-col {
    min-width: 0;
    flex: 1;
}
.nv-bp-iata-col.is-right {
    text-align: right;
}
.nv-bp-iata {
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.05;
    color: var(--nv-ink);
}
.nv-bp-airport {
    font-size: 11.5px;
    color: var(--nv-muted);
    margin-top: 3px;
    line-height: 1.3;
}
.nv-bp-mid-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding-top: 4px;
    flex-shrink: 0;
}
.nv-bp-mid-pill span {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.nv-bp-mid-pill small {
    margin-top: 4px;
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
}
.nv-bp-times-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid var(--nv-line);
}
.nv-bp-time-blk b {
    display: block;
    font-size: 17px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-bp-time-blk b sup {
    font-size: 10px;
    color: var(--nv-accent-text);
    margin-left: 2px;
}
.nv-bp-time-blk span {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-bp-time-blk.is-right {
    text-align: right;
}

/* Soft-blue middle info bar */
.nv-bp-bluebar {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin-top: 16px;
    padding: 12px 14px;
    border-radius: 14px;
    background: rgba(43, 91, 255, 0.14);
}
.nv-bp-bluebar-item small {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #2B5BFF;
}
.nv-bp-bluebar-item b {
    display: block;
    margin-top: 3px;
    font-size: 13px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

/* Passenger / Seat / Class details row */
.nv-bp-details {
    display: grid;
    grid-template-columns: 1.5fr 1fr 0.9fr;
    gap: 12px;
    margin-top: 16px;
}
.nv-bp-det-item small {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
}
.nv-bp-det-item b {
    display: block;
    margin-top: 3px;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    overflow-wrap: anywhere;
}

/* Hotel voucher top block */
.nv-bp-hotel-title {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}
.nv-bp-hotel-sub {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

/* Perforated dashed divider with true left & right semicircular notch cutouts */
.nv-bp-perf {
    position: relative;
    height: 28px;
    background:
        radial-gradient(circle 14px at 0 50%, transparent 13.5px, var(--nv-card) 14px) left center / 51% 100% no-repeat,
        radial-gradient(circle 14px at 100% 50%, transparent 13.5px, var(--nv-card) 14px) right center / 51% 100% no-repeat;
}
.nv-bp-perf::after {
    content: "";
    position: absolute;
    left: 22px;
    right: 22px;
    top: 50%;
    border-top: 2px dashed var(--nv-line-2);
    transform: translateY(-50%);
}

/* Bottom barcode stub */
.nv-bp-bot {
    background: var(--nv-card);
    padding: 8px 24px 20px;
    text-align: center;
}
.nv-bp-barcode {
    height: 52px;
    width: 100%;
    padding: 6px 10px;
    border-radius: 10px;
    background: #FFFFFF;
}
.nv-bp-barcode svg {
    display: block;
    width: 100%;
    height: 100%;
}
.nv-bp-pnr-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 10px;
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-bp-pnr-row b {
    font-family: var(--nv-mono);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.1em;
    color: var(--nv-ink);
}
.nv-bp-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 14px;
}
@media (max-width: 480px) {
    .nv-bp-bluebar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-bp-details {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="nv-ov" id="nv-bk-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-bk-q" placeholder="Search booking ID, PNR, route or traveller..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-bk-type" class="nv-mkt-sort" style="height:38px" aria-label="Filter by booking type">
                    <option value="all"<?= $initType === 'all' ? ' selected' : '' ?>>All types</option>
                    <option value="flight"<?= $initType === 'flight' ? ' selected' : '' ?>>Flight</option>
                    <option value="hotel"<?= $initType === 'hotel' ? ' selected' : '' ?>>Hotel</option>
                </select>
                <a href="index.php?page=flights" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Book flight</a>
            </div>
        </div>

        <div class="nv-ord-pills" id="nv-bk-pills" role="tablist" aria-label="Booking status filter"></div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-bk-table">
                <thead>
                    <tr>
                        <th>Booking &amp; PNR</th>
                        <th>Type</th>
                        <th>Itinerary / Property</th>
                        <th>Travel date</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-bk-tbody"></tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-bk-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No bookings match</b>
            <p>Try clearing your search or switching filters.</p>
            <button type="button" class="nv-link-pill" id="nv-bk-reset" style="margin-top:8px">Show all</button>
        </div>

        <div class="nv-tablefoot" id="nv-bk-foot">
            <span id="nv-bk-info"></span>
        </div>
    </section>

    <p class="nv-ord-spent-line" style="margin-top:14px">
        Synced automatically with <b>Flights</b> and <b>Hotels</b>. Display currency: <b><?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?></b>.
    </p>

</div>

<!-- Boarding Pass / Hotel Voucher Modal -->
<div class="nv-qmodal" id="nv-bk-pass-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-bp-box" role="dialog" aria-modal="true" aria-labelledby="nv-bkp-pnr">
        <button type="button" class="nv-qmodal__close nv-bp-close" id="nv-bkp-close" aria-label="Close pass">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-bp-ticket" id="nv-bp-ticket">
            <div class="nv-bp-top" id="nv-bp-top"></div>
            <div class="nv-bp-perf" aria-hidden="true"></div>
            <div class="nv-bp-bot">
                <div class="nv-bp-barcode" id="nv-bkp-barcode" aria-hidden="true"></div>
                <div class="nv-bp-pnr-row">
                    <span>PNR: <b id="nv-bkp-pnr">PNR</b></span>
                    <span id="nv-bkp-amount-inline" style="font-weight:700;color:var(--nv-ink)"></span>
                </div>
            </div>
        </div>

        <div class="nv-bp-actions">
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-bkp-download" style="background:#FFFFFF;color:#151515;height:42px;box-shadow:0 6px 18px rgba(0,0,0,0.16)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download pass
            </button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-bkp-rcp" style="height:42px;box-shadow:0 6px 18px rgba(255,138,0,0.32)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Receipt
            </button>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-bk-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const STORE_KEY = 'nv_bookings_v1';
    const SEED = <?= json_encode($seededBookings, JSON_UNESCAPED_UNICODE) ?>;
    const AIRPORTS = <?= json_encode($nvTravelAirports, JSON_UNESCAPED_UNICODE) ?>;
    const CUR = <?= json_encode($curConfig, JSON_UNESCAPED_UNICODE) ?>;

    function loadBookings() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
        } catch (e) {}
        return SEED.slice();
    }

    function saveBookings(list) {
        try { localStorage.setItem(STORE_KEY, JSON.stringify(list)); } catch (e) {}
    }

    function fmtNumber(val, decimals) {
        return Number(val || 0).toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    }

    function fmtLocal(usd) {
        return CUR.symbol + fmtNumber(Number(usd || 0) * CUR.rate, CUR.decimals);
    }

    function fmtUsd(usd) {
        return '$' + fmtNumber(Number(usd || 0), 2);
    }

    function esc(s) {
        return String(s ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fmtTravelDate(iso, addDays) {
        if (!iso) return 'TBD';
        const d = new Date(iso + 'T00:00:00');
        if (Number.isNaN(d.getTime())) return iso;
        if (addDays) d.setDate(d.getDate() + addDays);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function getAirportName(code) {
        const ap = AIRPORTS.find((a) => a.code === code);
        return ap ? `${ap.airport}, ${ap.city}` : code;
    }

    function statusClass(st) {
        if (st === 'Confirmed') return 'is-good';
        if (st === 'Pending') return 'is-warn';
        return 'is-bad';
    }

    function typeSvg(type) {
        if (type === 'Hotel') {
            return '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><line x1="9" y1="9" x2="9" y2="9.01"/><line x1="9" y1="13" x2="9" y2="13.01"/><line x1="9" y1="17" x2="9" y2="17.01"/>';
        }
        return '<path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>';
    }

    /* Deterministic barcode bars (shared between SVG and PNG Canvas) */
    function genBars(seed) {
        let h = 2166136261;
        for (const ch of String(seed || 'NESVRA')) {
            h ^= ch.charCodeAt(0);
            h = Math.imul(h, 16777619);
        }
        let s = h >>> 0;
        const rnd = () => {
            s = (Math.imul(s, 1664525) + 1013904223) >>> 0;
            return s / 4294967296;
        };
        const out = [];
        let total = 0;
        while (total < 140) {
            const w = 1 + Math.floor(rnd() * 3.99);
            out.push(w);
            total += w;
        }
        return { out, total };
    }

    function barsSvg(seed) {
        const b = genBars(seed);
        let x = 0;
        let d = '';
        b.out.forEach((w, i) => {
            if (i % 2 === 0) d += `<rect x="${x}" y="0" width="${w}" height="10" />`;
            x += w;
        });
        return `<svg viewBox="0 0 ${b.total} 10" preserveAspectRatio="none" fill="#111111">${d}</svg>`;
    }

    /* Normalize flight ticket metadata so seeded bookings also display a complete Boarding Pass */
    function resolveFlightMeta(b) {
        const routeMatch = String(b.title || '').match(/\b([A-Z]{3})\s*(?:to|->)\s*([A-Z]{3})\b/);
        const from = b.from || (routeMatch ? routeMatch[1] : 'LOS');
        const to = b.to || (routeMatch ? routeMatch[2] : 'LHR');
        const fromName = b.fromName || getAirportName(from);
        const toName = b.toName || getAirportName(to);
        const fnMatch = String(b.sub || '').match(/\b([A-Z0-9]{2}\s+\d{2,4})\b/);
        const flightNo = b.flightNo || (fnMatch ? fnMatch[1] : 'BA 074');
        const cabinMatch = String(b.sub || '').match(/\b(Economy|Premium Economy|Premium|Business|First)\b/i);
        const cabin = b.cabin || (cabinMatch ? cabinMatch[1] : 'Economy');
        const passengers = Array.isArray(b.passengers) && b.passengers.length
            ? b.passengers.join(', ')
            : (b.traveller || 'Ada Okafor');
        const depTime = b.depTime || '22:45';
        const arrTime = b.arrTime || '05:20';
        const nextDay = b.nextDay !== undefined ? b.nextDay : '+1';
        const depDate = fmtTravelDate(b.travel_date, 0);
        const arrDate = fmtTravelDate(b.travel_date, nextDay === '+1' ? 1 : 0);

        return {
            from,
            to,
            fromName,
            toName,
            depTime,
            arrTime,
            nextDay,
            depDate,
            arrDate,
            duration: b.duration || '6h 35m',
            stops: b.stops || 'Direct',
            boarding: b.boarding || '22:00',
            terminal: b.terminal || 'T2',
            gate: b.gate || 'B14',
            flightNo,
            cabin,
            seats: b.seats || '14A',
            passengers,
        };
    }

    let list = loadBookings();
    let curStatus = <?= json_encode($initStatus) ?>;
    let curType = <?= json_encode($initType) ?>;

    const qInput = document.getElementById('nv-bk-q');
    const typeSel = document.getElementById('nv-bk-type');
    const pillsEl = document.getElementById('nv-bk-pills');
    const tableEl = document.getElementById('nv-bk-table');
    const tbody = document.getElementById('nv-bk-tbody');
    const emptyEl = document.getElementById('nv-bk-empty');
    const footEl = document.getElementById('nv-bk-foot');
    const infoEl = document.getElementById('nv-bk-info');
    const toast = document.getElementById('nv-bk-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    function buildRcpPayload(b) {
        const localTotal = fmtLocal(b.usd);
        const billed = Array.isArray(b.passengers) && b.passengers.length
            ? b.passengers.join(', ')
            : (b.traveller || 'Ada Okafor');
        return {
            inv: 'INV-' + String(b.id || '').replace(/[^0-9A-Za-z]/g, ''),
            order: b.id || '',
            ref: b.ref || b.pnr || '',
            item: b.title + ' (' + b.type + ')',
            date: b.created || fmtTravelDate(b.travel_date),
            method: b.wallet_code ? (b.wallet_code + ' Wallet') : (((window.nvCustomerWallets && window.nvCustomerWallets.defaultCode) || 'USD') + ' Wallet'),
            localSub: localTotal,
            localFee: fmtLocal(0),
            localTotal: localTotal,
            billedTo: billed,
        };
    }

    /* Boarding Pass / Hotel Voucher Modal */
    const passModal = document.getElementById('nv-bk-pass-modal');
    const bpTop = document.getElementById('nv-bp-top');
    let activePassBooking = null;

    function closePass() {
        passModal.classList.remove('is-open');
        passModal.setAttribute('aria-hidden', 'true');
    }

    function openPass(b) {
        activePassBooking = b;
        const pnr = b.pnr || b.id || 'PNR';
        document.getElementById('nv-bkp-pnr').textContent = pnr;
        document.getElementById('nv-bkp-barcode').innerHTML = barsSvg(pnr + '-' + (b.ref || b.id));
        document.getElementById('nv-bkp-amount-inline').textContent =
            fmtLocal(b.usd) + (CUR.isConverted ? ' (' + fmtUsd(b.usd) + ')' : '');

        if (b.type === 'Hotel') {
            bpTop.innerHTML = `
                <div class="nv-bp-head-row">
                    <div class="nv-bp-brand"><span class="nv-bp-brand-dot"></span> NESVRA Hotel Voucher</div>
                    <span class="nv-pill ${statusClass(b.status)}">${esc(b.status || 'Confirmed')}</span>
                </div>
                <h2 class="nv-bp-hotel-title">${esc(b.title || 'Hotel Stay')}</h2>
                <p class="nv-bp-hotel-sub">${esc(b.sub || '')}</p>
                <div class="nv-bp-bluebar">
                    <div class="nv-bp-bluebar-item"><small>Check-in</small><b>${esc(fmtTravelDate(b.travel_date))}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Booking ID</small><b>${esc(b.id || '')}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Status</small><b>${esc(b.status || 'Confirmed')}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Reference</small><b>${esc(b.ref || pnr)}</b></div>
                </div>
                <div class="nv-bp-details">
                    <div class="nv-bp-det-item"><small>Guest</small><b>${esc(b.traveller || 'Ada Okafor')}</b></div>
                    <div class="nv-bp-det-item"><small>Booked on</small><b>${esc(b.created || '')}</b></div>
                    <div class="nv-bp-det-item"><small>Total</small><b>${esc(fmtLocal(b.usd))}</b></div>
                </div>
            `;
        } else {
            const m = resolveFlightMeta(b);
            bpTop.innerHTML = `
                <div class="nv-bp-head-row">
                    <div class="nv-bp-brand"><span class="nv-bp-brand-dot"></span> NESVRA Boarding Pass</div>
                    <span class="nv-pill ${statusClass(b.status)}">${esc(b.status || 'Confirmed')}</span>
                </div>
                <div class="nv-bp-route-track">
                    <span class="nv-bp-dir-lbl">FROM</span>
                    <div class="nv-bp-flight-line">
                        <span class="nv-bp-o"></span>
                        <span class="nv-bp-dots"></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                        <span class="nv-bp-dots"></span>
                        <span class="nv-bp-dot"></span>
                    </div>
                    <span class="nv-bp-dir-lbl">TO</span>
                </div>
                <div class="nv-bp-iata-row">
                    <div class="nv-bp-iata-col">
                        <div class="nv-bp-iata">${esc(m.from)}</div>
                        <div class="nv-bp-airport">${esc(m.fromName)}</div>
                    </div>
                    <div class="nv-bp-mid-pill">
                        <span>${esc(m.stops)}</span>
                        <small>${esc(m.duration)}</small>
                    </div>
                    <div class="nv-bp-iata-col is-right">
                        <div class="nv-bp-iata">${esc(m.to)}</div>
                        <div class="nv-bp-airport">${esc(m.toName)}</div>
                    </div>
                </div>
                <div class="nv-bp-times-row">
                    <div class="nv-bp-time-blk">
                        <b>${esc(m.depTime)}</b>
                        <span>${esc(m.depDate)}</span>
                    </div>
                    <div class="nv-bp-time-blk is-right">
                        <b>${esc(m.arrTime)}${m.nextDay ? `<sup>${esc(m.nextDay)}</sup>` : ''}</b>
                        <span>${esc(m.arrDate)}</span>
                    </div>
                </div>
                <div class="nv-bp-bluebar">
                    <div class="nv-bp-bluebar-item"><small>Boarding time</small><b>${esc(m.boarding)}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Terminal</small><b>${esc(m.terminal)}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Gate</small><b>${esc(m.gate)}</b></div>
                    <div class="nv-bp-bluebar-item"><small>Flight</small><b>${esc(m.flightNo)}</b></div>
                </div>
                <div class="nv-bp-details">
                    <div class="nv-bp-det-item"><small>Passenger</small><b>${esc(m.passengers)}</b></div>
                    <div class="nv-bp-det-item"><small>Seat</small><b>${esc(m.seats)}</b></div>
                    <div class="nv-bp-det-item"><small>Class</small><b>${esc(m.cabin)}</b></div>
                </div>
            `;
        }

        passModal.classList.add('is-open');
        passModal.setAttribute('aria-hidden', 'false');
    }

    /* HTML5 Canvas PNG exporter for Boarding Pass / Hotel Voucher */
    function downloadPassPng(b) {
        if (!b) return;
        const pnr = String(b.pnr || b.id || 'PASS').replace(/[^A-Za-z0-9_-]/g, '');
        const S = 2;
        const W = 460;
        const H = 610;
        const PAD = 26;
        const NOTCH_Y = 448;
        const NOTCH_R = 14;
        const R = 22;

        const cv = document.createElement('canvas');
        cv.width = W * S;
        cv.height = H * S;
        const ctx = cv.getContext('2d');
        ctx.scale(S, S);

        const INK = '#111827';
        const MUTE = '#6B7280';
        const BLUE = '#2B5BFF';
        const SANS = 'Figtree, system-ui, -apple-system, "Segoe UI", sans-serif';
        const MONO = 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';

        const drawTicketShape = () => {
            ctx.beginPath();
            ctx.moveTo(R, 0);
            ctx.lineTo(W - R, 0);
            ctx.quadraticCurveTo(W, 0, W, R);
            ctx.lineTo(W, NOTCH_Y - NOTCH_R);
            ctx.arc(W, NOTCH_Y, NOTCH_R, -Math.PI / 2, Math.PI / 2, true);
            ctx.lineTo(W, H - R);
            ctx.quadraticCurveTo(W, H, W - R, H);
            ctx.lineTo(R, H);
            ctx.quadraticCurveTo(0, H, 0, H - R);
            ctx.lineTo(0, NOTCH_Y + NOTCH_R);
            ctx.arc(0, NOTCH_Y, NOTCH_R, Math.PI / 2, -Math.PI / 2, true);
            ctx.lineTo(0, R);
            ctx.quadraticCurveTo(0, 0, R, 0);
            ctx.closePath();
        };

        drawTicketShape();
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();

        const roundRect = (x, y, w, h, rad, fill) => {
            ctx.beginPath();
            ctx.moveTo(x + rad, y);
            ctx.lineTo(x + w - rad, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + rad);
            ctx.lineTo(x + w, y + h - rad);
            ctx.quadraticCurveTo(x + w, y + h, x + w - rad, y + h);
            ctx.lineTo(x + rad, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - rad);
            ctx.lineTo(x, y + rad);
            ctx.quadraticCurveTo(x, y, x + rad, y);
            ctx.closePath();
            ctx.fillStyle = fill;
            ctx.fill();
        };

        const fitText = (str, font, maxW) => {
            ctx.font = font;
            let s = String(str || '');
            if (ctx.measureText(s).width <= maxW) return s;
            while (s.length > 1 && ctx.measureText(s + '...').width > maxW) s = s.slice(0, -1);
            return s + '...';
        };

        const txt = (str, x, y, font, color, align) => {
            ctx.font = font;
            ctx.fillStyle = color;
            ctx.textAlign = align || 'left';
            ctx.fillText(str, x, y);
        };

        if (b.type === 'Hotel') {
            txt('NESVRA HOTEL VOUCHER', PAD, 34, `700 11px ${SANS}`, BLUE, 'left');
            txt((b.status || 'Confirmed').toUpperCase(), W - PAD, 34, `700 11px ${SANS}`, '#15803D', 'right');
            txt(fitText(b.title || 'Hotel Stay', `700 22px ${SANS}`, W - PAD * 2), PAD, 84, `700 22px ${SANS}`, INK, 'left');
            txt(fitText(b.sub || '', `500 13px ${SANS}`, W - PAD * 2), PAD, 110, `500 13px ${SANS}`, MUTE, 'left');

            roundRect(PAD, 152, W - PAD * 2, 72, 14, 'rgba(43, 91, 255, 0.14)');
            const cols = [
                ['CHECK-IN', fmtTravelDate(b.travel_date)],
                ['BOOKING ID', b.id || ''],
                ['STATUS', b.status || 'Confirmed'],
                ['REFERENCE', b.ref || pnr],
            ];
            const cw = (W - PAD * 2 - 24) / 4;
            cols.forEach(([lbl, val], idx) => {
                const cx = PAD + 12 + idx * cw;
                txt(lbl, cx, 174, `700 9.5px ${SANS}`, BLUE, 'left');
                txt(fitText(val, `700 12.5px ${SANS}`, cw - 6), cx, 198, `700 12.5px ${SANS}`, INK, 'left');
            });

            txt('GUEST', PAD, 268, `600 10.5px ${SANS}`, MUTE, 'left');
            txt(fitText(b.traveller || 'Ada Okafor', `600 14px ${SANS}`, W - PAD * 2), PAD, 288, `600 14px ${SANS}`, INK, 'left');
            txt('BOOKED ON', PAD, 332, `600 10.5px ${SANS}`, MUTE, 'left');
            txt(b.created || '', PAD, 352, `600 14px ${SANS}`, INK, 'left');
            txt('TOTAL', W - PAD, 332, `600 10.5px ${SANS}`, MUTE, 'right');
            txt(fmtLocal(b.usd), W - PAD, 352, `700 15px ${SANS}`, INK, 'right');
        } else {
            const m = resolveFlightMeta(b);
            txt('NESVRA BOARDING PASS', PAD, 34, `700 11px ${SANS}`, BLUE, 'left');
            txt((b.status || 'Confirmed').toUpperCase(), W - PAD, 34, `700 11px ${SANS}`, '#15803D', 'right');

            /* FROM o......plane......o TO */
            txt('FROM', PAD, 68, `700 10.5px ${SANS}`, MUTE, 'left');
            txt('TO', W - PAD, 68, `700 10.5px ${SANS}`, MUTE, 'right');
            ctx.strokeStyle = 'rgba(43, 91, 255, 0.5)';
            ctx.lineWidth = 2;
            ctx.setLineDash([3, 4]);
            ctx.beginPath();
            ctx.moveTo(PAD + 44, 64);
            ctx.lineTo(W - PAD - 32, 64);
            ctx.stroke();
            ctx.setLineDash([]);
            ctx.beginPath();
            ctx.arc(PAD + 44, 64, 3.5, 0, Math.PI * 2);
            ctx.fillStyle = '#FFFFFF';
            ctx.fill();
            ctx.strokeStyle = BLUE;
            ctx.stroke();
            ctx.beginPath();
            ctx.arc(W - PAD - 32, 64, 3.5, 0, Math.PI * 2);
            ctx.fillStyle = BLUE;
            ctx.fill();

            /* Big IATA codes & airport names */
            txt(m.from, PAD, 114, `800 34px ${SANS}`, INK, 'left');
            txt(m.to, W - PAD, 114, `800 34px ${SANS}`, INK, 'right');
            txt(fitText(m.fromName, `500 11.5px ${SANS}`, 155), PAD, 134, `500 11.5px ${SANS}`, MUTE, 'left');
            txt(fitText(m.toName, `500 11.5px ${SANS}`, 155), W - PAD, 134, `500 11.5px ${SANS}`, MUTE, 'right');

            /* Center duration & stops pill */
            roundRect(W / 2 - 46, 90, 92, 24, 12, '#E8F8EE');
            txt(fitText(m.stops, `700 11px ${SANS}`, 84), W / 2, 106, `700 11px ${SANS}`, '#15803D', 'center');
            txt(m.duration, W / 2, 128, `600 11px ${SANS}`, MUTE, 'center');

            /* Departure & Arrival times + dates */
            ctx.strokeStyle = '#E5E7EB';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(PAD, 152);
            ctx.lineTo(W - PAD, 152);
            ctx.stroke();

            txt(m.depTime, PAD, 180, `700 18px ${SANS}`, INK, 'left');
            txt(m.depDate, PAD, 198, `500 11.5px ${SANS}`, MUTE, 'left');
            txt(m.arrTime + (m.nextDay ? ' ' + m.nextDay : ''), W - PAD, 180, `700 18px ${SANS}`, INK, 'right');
            txt(m.arrDate, W - PAD, 198, `500 11.5px ${SANS}`, MUTE, 'right');

            /* Soft-blue info bar */
            roundRect(PAD, 218, W - PAD * 2, 72, 14, 'rgba(43, 91, 255, 0.14)');
            const barCols = [
                ['BOARDING', m.boarding],
                ['TERMINAL', m.terminal],
                ['GATE', m.gate],
                ['FLIGHT', m.flightNo],
            ];
            const bw = (W - PAD * 2 - 24) / 4;
            barCols.forEach(([lbl, val], idx) => {
                const bx = PAD + 12 + idx * bw;
                txt(lbl, bx, 240, `700 9.5px ${SANS}`, BLUE, 'left');
                txt(fitText(val, `700 13px ${SANS}`, bw - 6), bx, 264, `700 13px ${SANS}`, INK, 'left');
            });

            /* Passenger / Seat / Class */
            txt('PASSENGER', PAD, 326, `600 10.5px ${SANS}`, MUTE, 'left');
            txt(fitText(m.passengers, `600 13.5px ${SANS}`, W - PAD * 2), PAD, 346, `600 13.5px ${SANS}`, INK, 'left');

            txt('SEAT', PAD, 386, `600 10.5px ${SANS}`, MUTE, 'left');
            txt(fitText(m.seats, `700 14px ${MONO}`, 210), PAD, 406, `700 14px ${MONO}`, INK, 'left');

            txt('CLASS', W - PAD, 386, `600 10.5px ${SANS}`, MUTE, 'right');
            txt(m.cabin, W - PAD, 406, `600 14px ${SANS}`, INK, 'right');
        }

        /* Perforated dashed line */
        ctx.strokeStyle = '#CBD5E1';
        ctx.lineWidth = 2;
        ctx.setLineDash([6, 5]);
        ctx.beginPath();
        ctx.moveTo(PAD, NOTCH_Y);
        ctx.lineTo(W - PAD, NOTCH_Y);
        ctx.stroke();
        ctx.setLineDash([]);

        /* Barcode */
        const barData = genBars(pnr + '-' + (b.ref || b.id));
        const barW = W - PAD * 2;
        const barH = 54;
        const barY = NOTCH_Y + 34;
        const scaleX = barW / barData.total;
        let bx = PAD;
        ctx.fillStyle = '#111111';
        barData.out.forEach((w, idx) => {
            if (idx % 2 === 0) ctx.fillRect(bx, barY, w * scaleX, barH);
            bx += w * scaleX;
        });

        /* PNR & Amount footer */
        txt('PNR: ' + pnr, PAD, barY + barH + 30, `800 14px ${MONO}`, INK, 'left');
        txt(fmtLocal(b.usd), W - PAD, barY + barH + 30, `700 14px ${SANS}`, INK, 'right');

        const link = document.createElement('a');
        link.download = `NESVRA-Pass-${pnr}.png`;
        link.href = cv.toDataURL('image/png');
        link.click();
    }

    document.getElementById('nv-bkp-close').addEventListener('click', closePass);
    passModal.addEventListener('click', (e) => { if (e.target === passModal) closePass(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && passModal.classList.contains('is-open')) closePass();
    });
    document.getElementById('nv-bkp-download').addEventListener('click', () => {
        if (activePassBooking) downloadPassPng(activePassBooking);
    });
    document.getElementById('nv-bkp-rcp').addEventListener('click', () => {
        if (!activePassBooking) return;
        const b = activePassBooking;
        closePass();
        if (typeof window.nvOpenReceipt === 'function') {
            window.nvOpenReceipt(buildRcpPayload(b));
        }
    });

    function renderPills() {
        const counts = { all: list.length, confirmed: 0, pending: 0, cancelled: 0 };
        list.forEach((b) => {
            const k = String(b.status || '').toLowerCase();
            if (Object.prototype.hasOwnProperty.call(counts, k)) counts[k]++;
        });
        const defs = [
            ['all', 'All'],
            ['confirmed', 'Confirmed'],
            ['pending', 'Pending'],
            ['cancelled', 'Cancelled'],
        ];
        pillsEl.innerHTML = '';
        defs.forEach(([k, lbl]) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'nv-mkt-tab' + (curStatus === k ? ' is-active' : '');
            btn.setAttribute('role', 'tab');
            btn.setAttribute('aria-selected', curStatus === k ? 'true' : 'false');
            btn.innerHTML = `${lbl} <span>${counts[k]}</span>`;
            btn.addEventListener('click', () => {
                curStatus = k;
                renderPills();
                renderTable();
            });
            pillsEl.appendChild(btn);
        });
    }

    function renderTable() {
        const q = (qInput.value || '').trim().toLowerCase();
        const filtered = list.filter((b) => {
            const st = String(b.status || '').toLowerCase();
            const tp = String(b.type || '').toLowerCase();
            const paxStr = Array.isArray(b.passengers) ? b.passengers.join(' ') : '';
            const hay = `${b.id} ${b.pnr} ${b.title} ${b.sub} ${b.traveller} ${paxStr} ${b.ref}`.toLowerCase();
            return (curStatus === 'all' || st === curStatus)
                && (curType === 'all' || tp === curType)
                && (!q || hay.includes(q));
        });

        tbody.innerHTML = '';
        filtered.forEach((b) => {
            const tone = b.type === 'Hotel' ? 'teal' : 'blue';
            const isActive = b.status !== 'Cancelled';
            const rcpJson = esc(JSON.stringify(buildRcpPayload(b)));
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="nv-ord-cell">
                        <span class="nv-ord-ico tone-${tone}" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">${typeSvg(b.type)}</svg>
                        </span>
                        <div class="nv-ord-copy">
                            <b>${esc(b.pnr)}</b>
                            <span class="nv-mono">${esc(b.id)}</span>
                        </div>
                    </div>
                </td>
                <td data-hide-phone>${esc(b.type)}</td>
                <td>
                    <div class="nv-ord-copy">
                        <b>${esc(b.title)}</b>
                        <small style="color:var(--nv-muted)">${esc(b.sub)} &middot; ${esc(b.traveller)}</small>
                    </div>
                </td>
                <td data-hide-phone>${esc(fmtTravelDate(b.travel_date))}</td>
                <td><span class="nv-pill ${statusClass(b.status)}">${esc(b.status)}</span></td>
                <td class="is-right">
                    <b>${esc(fmtLocal(b.usd))}</b>
                    ${CUR.isConverted ? `<small>${esc(fmtUsd(b.usd))}</small>` : ''}
                </td>
                <td class="is-right">
                    <div class="nv-sn-actions nv-bk-actions">
                        <button type="button" class="nv-sn-act" data-bk-pass>View pass</button>
                        <button type="button" class="nv-bk-act-rcp" data-rcp-open="${rcpJson}">Receipt</button>
                        ${isActive ? '<button type="button" class="nv-bk-act-cancel" data-bk-cancel>Cancel</button>' : ''}
                    </div>
                </td>
            `;

            tr.querySelector('[data-bk-pass]').addEventListener('click', () => openPass(b));
            tr.querySelector('[data-rcp-open]').addEventListener('click', (e) => {
                try {
                    const data = JSON.parse(e.currentTarget.dataset.rcpOpen);
                    if (typeof window.nvOpenReceipt === 'function') window.nvOpenReceipt(data);
                } catch (err) {}
            });
            const cancelBtn = tr.querySelector('[data-bk-cancel]');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', () => {
                    b.status = 'Cancelled';
                    saveBookings(list);
                    if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                        window.nvCustomerApi.dispatch('travel.cancel_booking', {
                            id: b.id,
                            pnr: b.pnr || '',
                            type: b.type || '',
                            usd: Number(b.usd || 0),
                        });
                    }
                    renderPills();
                    renderTable();
                    showToast(`Booking ${b.id} cancelled`);
                });
            }

            tbody.appendChild(tr);
        });

        const has = filtered.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${filtered.length}</b> of <b>${list.length}</b> bookings`;
    }

    qInput.addEventListener('input', renderTable);
    typeSel.addEventListener('change', () => {
        curType = typeSel.value;
        renderTable();
    });
    document.getElementById('nv-bk-reset').addEventListener('click', () => {
        qInput.value = '';
        curStatus = 'all';
        curType = 'all';
        typeSel.value = 'all';
        renderPills();
        renderTable();
    });

    renderPills();
    renderTable();
})();
</script>
