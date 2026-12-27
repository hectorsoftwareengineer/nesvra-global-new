<?php

declare(strict_types=1);
/**
 * Hotel Search & Booking (app/dashboard/pages/hotels.php)
 * Destination filter, stay dates, Pinterest-style full-bleed photo hotel cards
 * with pagination, and booking modal synced with localStorage (nv_passengers_v1 & nv_bookings_v1).
 */
require dirname(__DIR__) . '/partials/travel-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$hotelCities = array_values(array_unique(array_column($nvTravelHotels, 'city')));
sort($hotelCities);

$defaultCheckin  = '2027-01-19';
$defaultCheckout = '2027-01-22';
$defaultNights   = 3;
$defaultGuests   = 2;
$initialHotels   = array_slice($nvTravelHotels, 0, 6);
?>

<style>
.nv-htl-search {
    padding: 20px;
    margin-bottom: 18px;
}
.nv-htl-form-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr 0.8fr 0.8fr auto;
    gap: 10px;
    align-items: end;
}
.nv-htl-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}
.nv-htl-field label {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
}
.nv-htl-input,
.nv-htl-select {
    width: 100%;
    height: 40px;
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
.nv-htl-input:focus,
.nv-htl-select:focus {
    border-color: var(--nv-accent);
    background: var(--nv-card);
}
.nv-htl-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.nv-htl-head h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}
.nv-htl-head small {
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-htl-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}
.nv-htl-card {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    min-height: 370px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 14px;
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.08);
    transition: transform 0.2s var(--nv-ease), border-color 0.2s ease;
}
.nv-htl-card:hover {
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.22);
}
.nv-htl-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    z-index: 0;
    transition: transform 0.35s var(--nv-ease);
}
.nv-htl-card:hover .nv-htl-bg {
    transform: scale(1.03);
}
.nv-htl-scrim {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(
        180deg,
        rgba(15, 23, 42, 0.74) 0%,
        rgba(15, 23, 42, 0.16) 44%,
        rgba(15, 23, 42, 0.78) 100%
    );
}
.nv-htl-top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
}
.nv-htl-top-left {
    min-width: 0;
    flex: 1;
}
.nv-htl-title {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.25;
    letter-spacing: -0.015em;
    color: #FFFFFF;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.45);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.nv-htl-meta-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px 10px;
    margin-top: 6px;
}
.nv-htl-rate {
    font-size: 15px;
    font-weight: 700;
    color: #FFFFFF;
    letter-spacing: -0.015em;
    font-variant-numeric: tabular-nums;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
}
.nv-htl-rate small {
    font-size: 11px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.84);
}
.nv-htl-star {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 2px 7px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.56);
    border: 1px solid rgba(255, 255, 255, 0.16);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    color: #FFB020;
    font-size: 11px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.nv-htl-wish {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
}
.nv-htl-wish:hover {
    background: rgba(15, 23, 42, 0.72);
    transform: scale(1.05);
}
.nv-htl-wish.is-liked {
    background: rgba(239, 68, 68, 0.92);
    border-color: rgba(239, 68, 68, 1);
    color: #FFFFFF;
}
.nv-htl-glass {
    position: relative;
    z-index: 2;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    background: rgba(15, 23, 42, 0.52);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 16px;
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.nv-htl-specs {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 6px 8px;
}
.nv-htl-spec {
    display: flex;
    align-items: center;
    gap: 5px;
    min-width: 0;
    color: rgba(255, 255, 255, 0.92);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.25;
}
.nv-htl-spec svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
    color: rgba(255, 255, 255, 0.85);
}
.nv-htl-spec span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.nv-htl-reserve {
    width: 100%;
    height: 36px;
    border: 0;
    border-radius: 12px;
    background: #FFFFFF;
    color: #151515;
    font-size: 12.5px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.16s ease, transform 0.16s ease;
}
.nv-htl-reserve:hover {
    background: #F3F4F6;
}
.nv-htl-reserve:active {
    transform: scale(0.99);
}
.nv-htl-empty {
    grid-column: 1 / -1;
    padding: 36px 20px;
    text-align: center;
    color: var(--nv-muted);
    font-size: 13.5px;
}
.nv-htl-confirm {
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
.nv-htl-confirm.is-show {
    display: flex;
}
.nv-htl-confirm a {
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
.nv-qm-summary {
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    margin-bottom: 14px;
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.5;
}
.nv-qm-summary strong {
    color: var(--nv-ink);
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
@media (max-width: 1080px) {
    .nv-htl-form-grid {
        grid-template-columns: 1fr 1fr 1fr;
    }
}
@media (max-width: 1023px) {
    .nv-htl-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .nv-htl-card {
        min-height: 290px;
        padding: 10px;
    }
    .nv-htl-title {
        font-size: 13.5px;
    }
    .nv-htl-rate {
        font-size: 13.5px;
    }
    .nv-htl-wish {
        width: 30px;
        height: 30px;
    }
    .nv-htl-glass {
        padding: 9px;
        gap: 8px;
        border-radius: 14px;
    }
    .nv-htl-specs {
        gap: 5px 6px;
    }
    .nv-htl-spec {
        font-size: 10.5px;
        gap: 4px;
    }
    .nv-htl-spec svg {
        width: 11px;
        height: 11px;
    }
    .nv-htl-reserve {
        height: 33px;
        font-size: 12px;
        border-radius: 10px;
    }
}
@media (max-width: 640px) {
    .nv-htl-form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- In-page Hotel Search Card -->
<section class="nv-card nv-htl-search" aria-label="Search hotels">
    <form id="nv-htl-form" class="nv-htl-form-grid">
        <div class="nv-htl-field">
            <label for="nv-htl-city">Destination city</label>
            <select id="nv-htl-city" class="nv-htl-select">
                <option value="ALL">All cities</option>
                <?php foreach ($hotelCities as $city): ?>
                    <option value="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-htl-field">
            <label for="nv-htl-checkin">Check-in</label>
            <input type="date" id="nv-htl-checkin" class="nv-htl-input" value="<?= $defaultCheckin ?>" required>
        </div>

        <div class="nv-htl-field">
            <label for="nv-htl-checkout">Check-out</label>
            <input type="date" id="nv-htl-checkout" class="nv-htl-input" value="<?= $defaultCheckout ?>" required>
        </div>

        <div class="nv-htl-field">
            <label for="nv-htl-rooms">Rooms</label>
            <select id="nv-htl-rooms" class="nv-htl-select">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'room' : 'rooms' ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="nv-htl-field">
            <label for="nv-htl-guests">Guests</label>
            <select id="nv-htl-guests" class="nv-htl-select">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>" <?= $i === $defaultGuests ? 'selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'guest' : 'guests' ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px;">
            Search hotels
        </button>
    </form>
</section>

<!-- Inline Booking Confirmation Banner -->
<div id="nv-htl-confirm" class="nv-htl-confirm" role="status" aria-live="polite">
    <span id="nv-htl-confirm-msg"></span>
    <a href="index.php?page=bookings">View in My bookings</a>
</div>

<!-- Results Header -->
<div class="nv-htl-head" id="nv-htl-results-head">
    <div>
        <h2 id="nv-htl-title">All cities</h2>
        <small id="nv-htl-sub"><?= count($nvTravelHotels) ?> stays available · <?= $defaultNights ?> nights · 1 room · <?= $defaultGuests ?> guests</small>
    </div>
    <small>Displayed in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?>)</small>
</div>

<!-- Hotel Cards Grid -->
<div id="nv-htl-results" class="nv-htl-grid">
    <?php foreach ($initialHotels as $h): ?>
        <?php $starLabel = number_format((float) $h['stars'], 1); ?>
        <article class="nv-htl-card">
            <img class="nv-htl-bg" src="<?= htmlspecialchars($h['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
            <div class="nv-htl-scrim" aria-hidden="true"></div>

            <div class="nv-htl-top">
                <div class="nv-htl-top-left">
                    <h3 class="nv-htl-title"><?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <div class="nv-htl-meta-row">
                        <span class="nv-htl-rate"><?= htmlspecialchars(nv_fmt_local((float) $h['rate']), ENT_QUOTES, 'UTF-8') ?><small>/night</small></span>
                        <span class="nv-htl-star">&#9733; <?= htmlspecialchars($starLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
                <button type="button" class="nv-htl-wish" data-wish-id="<?= htmlspecialchars($h['id'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Save <?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?> to wishlist" aria-pressed="false">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </button>
            </div>

            <div class="nv-htl-glass">
                <div class="nv-htl-specs">
                    <div class="nv-htl-spec">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span><?= $defaultGuests ?> guests</span>
                    </div>
                    <div class="nv-htl-spec">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                        </svg>
                        <span>King bed</span>
                    </div>
                    <div class="nv-htl-spec">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                        </svg>
                        <span><?= htmlspecialchars($h['board'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="nv-htl-spec">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>
                        </svg>
                        <span><?= htmlspecialchars($h['cancel'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
                <button type="button" class="nv-htl-reserve" data-htl-id="<?= htmlspecialchars($h['id'], ENT_QUOTES, 'UTF-8') ?>">Reserve Room</button>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<!-- Pagination Controls -->
<nav class="nv-pager" id="nv-htl-pager" aria-label="Hotels pagination" hidden>
    <span class="nv-pager__info" id="nv-htl-pager-info"></span>
    <div class="nv-pager__btns" id="nv-htl-pager-btns"></div>
</nav>

<!-- Review & Book Hotel Modal -->
<div id="nv-htl-modal" class="nv-qmodal" role="dialog" aria-modal="true" aria-labelledby="nv-htl-modal-title">
    <div class="nv-qmodal__box">
        <button type="button" class="nv-qmodal__close" id="nv-htl-modal-close" aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>

        <div class="nv-qmodal__art" id="nv-htl-modal-art" style="height:150px;padding:0;background:#151515;">
            <img id="nv-htl-modal-img" src="../assets/images/dest-london.jpg" alt="" style="width:100%;height:100%;object-fit:cover;opacity:0.72;">
            <span class="nv-qm-badge" id="nv-htl-modal-badge">4 stars · Breakfast included</span>
        </div>

        <form id="nv-htl-book-form" class="nv-qmodal__body">
            <div class="nv-qmodal__eyebrow" id="nv-htl-modal-city">London</div>
            <h2 id="nv-htl-modal-title">The Hoxton, Shoreditch</h2>

            <div class="nv-qm-summary" id="nv-htl-modal-summary"></div>

            <div class="nv-qm-field">
                <label for="nv-htl-guest-select">Lead guest (from saved travellers)</label>
                <select id="nv-htl-guest-select" class="nv-htl-select" required></select>
            </div>

            <div class="nv-qm-field">
                <label for="nv-htl-email">Confirmation email</label>
                <input type="email" id="nv-htl-email" class="nv-htl-input" placeholder="name@example.com" required>
            </div>

            <div class="nv-qm-field">
                <label for="nv-htl-wallet">Pay from wallet</label>
                <select id="nv-htl-wallet" class="nv-htl-select" required></select>
                <div style="display:flex;justify-content:space-between;gap:8px;font-size:11.5px;color:var(--nv-muted);margin-top:2px;font-variant-numeric:tabular-nums">
                    <span id="nv-htl-wallet-bal">Available: ...</span>
                    <span id="nv-htl-wallet-debit">Debit: ...</span>
                </div>
                <div id="nv-htl-bal-warn" style="margin-top:4px;padding:8px 11px;border-radius:10px;background:var(--nv-bad-soft);color:var(--nv-bad);font-size:12px;font-weight:600" hidden></div>
            </div>

            <div class="nv-qmodal__foot">
                <div>
                    <small id="nv-htl-modal-usd"><?= htmlspecialchars(nv_fmt_local(654), ENT_QUOTES, 'UTF-8') ?></small>
                    <b id="nv-htl-modal-local"><?= htmlspecialchars(nv_fmt_local(654), ENT_QUOTES, 'UTF-8') ?></b>
                </div>
                <button type="submit" id="nv-htl-submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px;">
                    Confirm &amp; book
                </button>
            </div>
        </form>
    </div>
</div>

<div class="nv-toast" id="nv-htl-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    const HOTELS = <?= json_encode($nvTravelHotels, JSON_UNESCAPED_UNICODE) ?>;
    const PAX_SEED = <?= json_encode($nvPassengersSeed, JSON_UNESCAPED_UNICODE) ?>;
    const BKG_SEED = <?= json_encode($nvBookingsSeed, JSON_UNESCAPED_UNICODE) ?>;
    const CUR_CODE = <?= json_encode($nvActiveCur) ?>;
    const CUR_META = <?= json_encode($nvCurMeta, JSON_UNESCAPED_UNICODE) ?>;
    const DEFAULT_WALLET = <?= json_encode((string) ($nvCustomerDefaultWallet ?? 'NGN')) ?>;
    const WALLETS = window.nvCustomerWallets;
    const API = window.nvCustomerApi;

    const PAX_KEY = 'nv_passengers_v1';
    const BKG_KEY = 'nv_bookings_v1';
    const WISH_KEY = 'nv_hotel_wishlist_v1';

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

    const readWish = () => {
        try {
            const raw = localStorage.getItem(WISH_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) return new Set(parsed);
            }
        } catch (e) {}
        return new Set();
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

    const esc = (str) => String(str).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const toastEl = document.getElementById('nv-htl-toast');
    let toastTimer;
    const showToast = (htmlMsg) => {
        if (!toastEl) return;
        toastEl.innerHTML = htmlMsg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 4500);
    };

    const form = document.getElementById('nv-htl-form');
    const cityEl = document.getElementById('nv-htl-city');
    const checkinEl = document.getElementById('nv-htl-checkin');
    const checkoutEl = document.getElementById('nv-htl-checkout');
    const roomsEl = document.getElementById('nv-htl-rooms');
    const guestsEl = document.getElementById('nv-htl-guests');
    const resultsEl = document.getElementById('nv-htl-results');
    const resultsHead = document.getElementById('nv-htl-results-head');
    const titleEl = document.getElementById('nv-htl-title');
    const subEl = document.getElementById('nv-htl-sub');
    const pagerEl = document.getElementById('nv-htl-pager');
    const pagerInfo = document.getElementById('nv-htl-pager-info');
    const pagerBtns = document.getElementById('nv-htl-pager-btns');
    const confirmBox = document.getElementById('nv-htl-confirm');
    const confirmMsg = document.getElementById('nv-htl-confirm-msg');

    const wishlist = readWish();
    let curPage = 1;
    let lastPerPage = window.innerWidth >= 1024 ? 6 : 4;

    const getPerPage = () => (window.innerWidth >= 1024 ? 6 : 4);

    const getNights = () => {
        const d1 = new Date(checkinEl.value);
        const d2 = new Date(checkoutEl.value);
        if (isNaN(d1.getTime()) || isNaN(d2.getTime())) return 3;
        const diff = Math.round((d2 - d1) / 86400000);
        return diff > 0 ? diff : 1;
    };

    const renderPager = (total, pages, per) => {
        if (total === 0 || pages <= 1) {
            pagerEl.hidden = true;
            pagerBtns.innerHTML = '';
            pagerInfo.textContent = '';
            return;
        }
        const start = (curPage - 1) * per + 1;
        const end = Math.min(total, curPage * per);
        pagerInfo.innerHTML = `Showing <b>${start} to ${end}</b> of <b>${total}</b> stays`;
        pagerBtns.innerHTML = '';

        const prev = document.createElement('button');
        prev.type = 'button';
        prev.className = 'nv-pg';
        prev.textContent = 'Prev';
        prev.disabled = curPage <= 1;
        prev.addEventListener('click', () => goPage(curPage - 1));
        pagerBtns.appendChild(prev);

        for (let i = 1; i <= pages; i++) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nv-pg' + (i === curPage ? ' is-active' : '');
            b.textContent = String(i);
            b.addEventListener('click', () => goPage(i));
            pagerBtns.appendChild(b);
        }

        const next = document.createElement('button');
        next.type = 'button';
        next.className = 'nv-pg';
        next.textContent = 'Next';
        next.disabled = curPage >= pages;
        next.addEventListener('click', () => goPage(curPage + 1));
        pagerBtns.appendChild(next);

        pagerEl.hidden = false;
    };

    const goPage = (p) => {
        curPage = p;
        renderHotels(false);
        if (resultsHead) {
            resultsHead.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    const renderHotels = (resetPage = false) => {
        if (resetPage) curPage = 1;
        const city = cityEl.value;
        const nights = getNights();
        const rooms = Math.max(1, parseInt(roomsEl.value || '1', 10));
        const guests = Math.max(1, parseInt(guestsEl.value || '1', 10));
        const perPage = getPerPage();
        lastPerPage = perPage;

        const list = city === 'ALL' ? HOTELS : HOTELS.filter((h) => h.city === city);
        const total = list.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;

        const startIdx = (curPage - 1) * perPage;
        const pageItems = list.slice(startIdx, startIdx + perPage);

        titleEl.textContent = city === 'ALL' ? 'All cities' : `${city} hotels`;
        subEl.textContent = `${total} ${total === 1 ? 'stay' : 'stays'} available · ${nights} ${nights === 1 ? 'night' : 'nights'} · ${rooms} ${rooms === 1 ? 'room' : 'rooms'} · ${guests} ${guests === 1 ? 'guest' : 'guests'}`;

        if (!pageItems.length) {
            resultsEl.innerHTML = '<div class="nv-card nv-htl-empty">No stays found for this city. Try selecting All cities.</div>';
            renderPager(0, 0, perPage);
            return;
        }

        const guestLabel = `${guests} ${guests === 1 ? 'guest' : 'guests'}`;

        resultsEl.innerHTML = pageItems.map((h) => {
            const starLabel = Number(h.stars).toFixed(1);
            const liked = wishlist.has(h.id);
            return `
                <article class="nv-htl-card">
                    <img class="nv-htl-bg" src="${esc(h.img)}" alt="${esc(h.name)}" loading="lazy">
                    <div class="nv-htl-scrim" aria-hidden="true"></div>

                    <div class="nv-htl-top">
                        <div class="nv-htl-top-left">
                            <h3 class="nv-htl-title">${esc(h.name)}</h3>
                            <div class="nv-htl-meta-row">
                                <span class="nv-htl-rate">${esc(fmtLocal(h.rate))}<small>/night</small></span>
                                <span class="nv-htl-star">&#9733; ${esc(starLabel)}</span>
                            </div>
                        </div>
                        <button type="button" class="nv-htl-wish${liked ? ' is-liked' : ''}" data-wish-id="${esc(h.id)}" aria-label="Save ${esc(h.name)} to wishlist" aria-pressed="${liked ? 'true' : 'false'}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="${liked ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="nv-htl-glass">
                        <div class="nv-htl-specs">
                            <div class="nv-htl-spec">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                <span>${esc(guestLabel)}</span>
                            </div>
                            <div class="nv-htl-spec">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                                </svg>
                                <span>King bed</span>
                            </div>
                            <div class="nv-htl-spec">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
                                </svg>
                                <span>${esc(h.board)}</span>
                            </div>
                            <div class="nv-htl-spec">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>
                                </svg>
                                <span>${esc(h.cancel)}</span>
                            </div>
                        </div>
                        <button type="button" class="nv-htl-reserve" data-htl-id="${esc(h.id)}">Reserve Room</button>
                    </div>
                </article>
            `;
        }).join('');

        renderPager(total, pages, perPage);
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const d1 = new Date(checkinEl.value);
        const d2 = new Date(checkoutEl.value);
        if (d2 <= d1) {
            showToast('Check-out date must be after check-in date');
            return;
        }
        renderHotels(true);
    });

    window.addEventListener('resize', () => {
        const nextPer = getPerPage();
        if (nextPer !== lastPerPage) {
            renderHotels(true);
        }
    });

    // Modal
    const modal = document.getElementById('nv-htl-modal');
    const modalClose = document.getElementById('nv-htl-modal-close');
    const modalImg = document.getElementById('nv-htl-modal-img');
    const modalBadge = document.getElementById('nv-htl-modal-badge');
    const modalCity = document.getElementById('nv-htl-modal-city');
    const modalTitle = document.getElementById('nv-htl-modal-title');
    const modalSummary = document.getElementById('nv-htl-modal-summary');
    const guestSelect = document.getElementById('nv-htl-guest-select');
    const emailInput = document.getElementById('nv-htl-email');
    const modalUsd = document.getElementById('nv-htl-modal-usd');
    const modalLocal = document.getElementById('nv-htl-modal-local');
    const walletSel = document.getElementById('nv-htl-wallet');
    const walletBalEl = document.getElementById('nv-htl-wallet-bal');
    const walletDebEl = document.getElementById('nv-htl-wallet-debit');
    const balWarnEl = document.getElementById('nv-htl-bal-warn');
    const submitBtn = document.getElementById('nv-htl-submit');
    const bookForm = document.getElementById('nv-htl-book-form');

    let selectedHotel = null;
    let selectedStayUsd = 0;
    let selectedNights = 3;
    let selectedRooms = 1;

    const getWalletCode = () => (walletSel && walletSel.value) ? walletSel.value.toUpperCase() : DEFAULT_WALLET;
    const fmtNative = (amt, code) => WALLETS ? WALLETS.fmtNative(amt, code) : fmtLocal(amt);

    function syncHotelWalletUi() {
        if (!selectedHotel) return;
        const code = getWalletCode();
        const w = WALLETS ? WALLETS.get(code) : null;
        const need = WALLETS ? WALLETS.nativeFromUsd(selectedStayUsd, code) : selectedStayUsd * Number(CUR_META.rate || 1);
        const bal = w ? Number(w.amount || 0) : 0;
        const ok = !WALLETS || WALLETS.canAfford(selectedStayUsd, code);

        if (walletBalEl) walletBalEl.textContent = `Available: ${fmtNative(bal, code)}`;
        if (walletDebEl) walletDebEl.textContent = `Debit: ${fmtNative(need, code)}`;
        if (modalLocal) modalLocal.textContent = fmtNative(need, code);
        if (modalUsd) modalUsd.textContent = `${code} wallet debit · ${selectedNights} ${selectedNights === 1 ? 'night' : 'nights'}`;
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
    walletSel?.addEventListener('change', syncHotelWalletUi);
    window.addEventListener('nv:customer:wallets', () => {
        if (WALLETS && walletSel) WALLETS.syncSelect(walletSel, getWalletCode());
        syncHotelWalletUi();
    });

    const populateGuests = () => {
        const paxList = readStore(PAX_KEY, PAX_SEED);
        guestSelect.innerHTML = paxList.map((p) =>
            `<option value="${esc(p.id)}" data-email="${esc(p.email || '')}">${esc(p.first + ' ' + p.last)} (${esc(p.nationality || p.cc)})</option>`
        ).join('');
        const firstOpt = guestSelect.options[0];
        if (firstOpt && firstOpt.dataset.email) {
            emailInput.value = firstOpt.dataset.email;
        }
    };

    guestSelect.addEventListener('change', () => {
        const opt = guestSelect.options[guestSelect.selectedIndex];
        if (opt && opt.dataset.email) {
            emailInput.value = opt.dataset.email;
        }
    });

    const openModal = (hotel) => {
        selectedHotel = hotel;
        selectedNights = getNights();
        selectedRooms = Math.max(1, parseInt(roomsEl.value || '1', 10));
        const guests = Math.max(1, parseInt(guestsEl.value || '1', 10));
        selectedStayUsd = Number(hotel.rate) * selectedNights * selectedRooms;

        populateGuests();
        modalImg.src = hotel.img;
        modalImg.alt = hotel.name;
        modalBadge.textContent = `${hotel.stars} stars · ${hotel.board}`;
        modalCity.textContent = `${hotel.area}, ${hotel.city}`;
        modalTitle.textContent = hotel.name;
        modalSummary.innerHTML = `
            <div><strong>Stay:</strong> ${esc(checkinEl.value)} to ${esc(checkoutEl.value)} (${selectedNights} ${selectedNights === 1 ? 'night' : 'nights'})</div>
            <div><strong>Occupancy:</strong> ${selectedRooms} ${selectedRooms === 1 ? 'room' : 'rooms'} · ${guests} ${guests === 1 ? 'guest' : 'guests'}</div>
            <div><strong>Rate:</strong> ${esc(fmtLocal(hotel.rate))} / night · ${esc(hotel.cancel)}</div>
        `;
        if (WALLETS && walletSel) WALLETS.syncSelect(walletSel, getWalletCode());
        syncHotelWalletUi();
        modal.classList.add('is-open');
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
    };

    resultsEl.addEventListener('click', (e) => {
        const wishBtn = e.target.closest('[data-wish-id]');
        if (wishBtn) {
            const wid = wishBtn.getAttribute('data-wish-id');
            if (wishlist.has(wid)) {
                wishlist.delete(wid);
            } else {
                wishlist.add(wid);
            }
            saveStore(WISH_KEY, Array.from(wishlist));
            const isLiked = wishlist.has(wid);
            wishBtn.classList.toggle('is-liked', isLiked);
            wishBtn.setAttribute('aria-pressed', isLiked ? 'true' : 'false');
            const svg = wishBtn.querySelector('svg');
            if (svg) svg.setAttribute('fill', isLiked ? 'currentColor' : 'none');
            return;
        }

        const btn = e.target.closest('[data-htl-id]');
        if (!btn) return;
        const id = btn.getAttribute('data-htl-id');
        const hotel = HOTELS.find((h) => h.id === id);
        if (hotel) openModal(hotel);
    });

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    const makeRef = () => {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let out = 'HX';
        for (let i = 0; i < 4; i++) out += chars[Math.floor(Math.random() * chars.length)];
        return out;
    };

    bookForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!selectedHotel) return;
        const walletCode = getWalletCode();
        const nativeAmount = WALLETS ? WALLETS.nativeFromUsd(selectedStayUsd, walletCode) : selectedStayUsd * Number(CUR_META.rate || 1);
        if (WALLETS && !WALLETS.canAfford(selectedStayUsd, walletCode)) {
            syncHotelWalletUi();
            showToast(`Insufficient ${walletCode} wallet balance.`);
            return;
        }
        if (WALLETS && !WALLETS.debitUsd(selectedStayUsd, walletCode)) {
            syncHotelWalletUi();
            showToast(`Insufficient ${walletCode} wallet balance.`);
            return;
        }

        const paxList = readStore(PAX_KEY, PAX_SEED);
        const chosenGuest = paxList.find((p) => p.id === guestSelect.value) || paxList[0];
        const guestName = chosenGuest ? `${chosenGuest.first} ${chosenGuest.last}` : 'Ada Okafor';
        const pnr = makeRef();
        const nowStr = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const bkgId = 'BKG-' + Math.floor(5000 + Math.random() * 4900);
        const txnRef = 'TXN-' + Math.floor(992000 + Math.random() * 7999);

        const newBooking = {
            id: bkgId,
            pnr: pnr,
            type: 'Hotel',
            title: `${selectedHotel.name} (${selectedNights} ${selectedNights === 1 ? 'night' : 'nights'})`,
            sub: `${selectedHotel.area} · ${selectedRooms} ${selectedRooms === 1 ? 'room' : 'rooms'} · ${selectedHotel.board}`,
            traveller: guestName,
            travel_date: checkinEl.value,
            created: nowStr,
            usd: selectedStayUsd,
            wallet_code: walletCode,
            native_amount: nativeAmount,
            status: 'Confirmed',
            ref: txnRef,
            email: emailInput.value.trim()
        };

        const bookings = readStore(BKG_KEY, BKG_SEED);
        bookings.unshift(newBooking);
        saveStore(BKG_KEY, bookings);

        API?.dispatch('travel.book_hotel', {
            booking_id: bkgId,
            pnr,
            ref: txnRef,
            hotel_id: selectedHotel.id,
            hotel_name: selectedHotel.name,
            city: selectedHotel.city,
            checkin: checkinEl.value,
            checkout: checkoutEl.value,
            nights: selectedNights,
            rooms: selectedRooms,
            guests: Math.max(1, parseInt(guestsEl.value || '1', 10)),
            traveller: guestName,
            usd: selectedStayUsd,
            wallet_code: walletCode,
            native_amount: nativeAmount,
            email: emailInput.value.trim(),
        });

        const paidLbl = fmtNative(nativeAmount, walletCode);
        closeModal();
        confirmMsg.textContent = `Hotel booked for ${guestName} at ${selectedHotel.name}. Ref ${pnr} confirmed (${paidLbl} from ${walletCode} Wallet).`;
        confirmBox.classList.add('is-show');
        showToast(`Stay confirmed (Ref ${pnr}) <a href="index.php?page=bookings">My bookings</a>`);
    });

    // Initial render for responsive pagination and wishlist state
    renderHotels(true);
})();
</script>
