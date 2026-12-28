<?php

declare(strict_types=1);
/**
 * Admin Travel Bookings (app/admin/pages/bookings.php)
 * Dedicated single-function view for flight, hotel, and corporate PNR bookings with itinerary modal.
 */

$bkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$bkData = nv_adm_get_batches();
$bkTravel = is_array($bkData['travel'] ?? null) ? array_values($bkData['travel']) : [];

$bkConfirmed = 0;
$bkPending = 0;
$bkCancelled = 0;
foreach ($bkTravel as $t) {
    $st = strtolower(trim((string) ($t['status'] ?? '')));
    if ($st === 'confirmed') {
        $bkConfirmed++;
    } elseif ($st === 'pending') {
        $bkPending++;
    } elseif ($st === 'cancelled') {
        $bkCancelled++;
    }
}

$bkPayload = [
    'travel' => array_map(static fn(array $r): array => array_merge($r, [
        'amount_fmt' => nv_adm_fmt((float) ($r['amount_usd'] ?? 0)),
    ]), $bkTravel),
];
$bkJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-trv { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-trv-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-trv-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-trv-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-trv-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-trv-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--tv-bg); color: var(--tv-fg);
}
.nv-adm-trv-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-trv-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-trv-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.tv-tone-violet  { --tv-bg: rgba(123, 92, 250, 0.13); --tv-fg: #6d4aff; }
.tv-tone-emerald { --tv-bg: rgba(10, 143, 94, 0.12);  --tv-fg: #0a8f5e; }
.tv-tone-amber   { --tv-bg: rgba(245, 158, 11, 0.14); --tv-fg: #b45309; }
.tv-tone-rose    { --tv-bg: rgba(225, 29, 72, 0.12);  --tv-fg: #be123c; }
html[data-theme="dark"] .tv-tone-violet  { --tv-bg: rgba(167, 139, 250, 0.18);--tv-fg: #c4b5fd; }
html[data-theme="dark"] .tv-tone-emerald { --tv-bg: rgba(52, 211, 153, 0.18); --tv-fg: #6ee7b7; }
html[data-theme="dark"] .tv-tone-amber   { --tv-bg: rgba(245, 189, 92, 0.18); --tv-fg: #f5bd5c; }
html[data-theme="dark"] .tv-tone-rose    { --tv-bg: rgba(251, 113, 133, 0.18);--tv-fg: #fda4af; }

.nv-adm-trv-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-trv-search {
    flex: 1 1 240px; max-width: 360px; height: 34px; padding: 0 12px;
    border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 12.5px;
}
html[data-theme="dark"] .nv-adm-trv-search { background: var(--nv-card-2); }
.nv-adm-trv .nv-table th:first-child, .nv-adm-trv .nv-table td:first-child { padding-left: 20px; }
.nv-adm-trv .nv-table th:last-child, .nv-adm-trv .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-trv-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-trv-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-trv-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-trv-dm[hidden] { display: none; }
.nv-adm-trv-dm-box {
    width: 100%; max-width: 560px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-trv-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-trv-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-trv-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-trv-kvgrid { background: var(--nv-card-2); }
.nv-adm-trv-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-trv-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-trv-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-trv-copy {
    height: 22px; padding: 0 8px; border-radius: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer; margin-left: 6px;
}
.nv-adm-trv-copy:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }
.nv-adm-trv-ops-link { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }

@media (max-width: 1080px) { .nv-adm-trv-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-trv-kgrid, .nv-adm-trv-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-trv">
    <section class="nv-adm-trv-kgrid" aria-label="Travel bookings KPIs">
        <article class="nv-adm-trv-kcard tv-tone-violet">
            <div class="nv-adm-trv-kcard__top">
                <span class="nv-adm-trv-kcard__lbl">Travel Bookings</span>
                <span class="nv-adm-trv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg></span>
            </div>
            <b class="nv-adm-trv-kcard__val"><?= $bkE(number_format(count($bkTravel))) ?></b>
            <span class="nv-adm-trv-kcard__sub">Flights, hotels &amp; corporate PNRs</span>
        </article>
        <article class="nv-adm-trv-kcard tv-tone-emerald">
            <div class="nv-adm-trv-kcard__top">
                <span class="nv-adm-trv-kcard__lbl">Confirmed</span>
                <span class="nv-adm-trv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-trv-kcard__val"><?= $bkE(number_format($bkConfirmed)) ?></b>
            <span class="nv-adm-trv-kcard__sub">Tickets &amp; vouchers issued</span>
        </article>
        <article class="nv-adm-trv-kcard tv-tone-amber">
            <div class="nv-adm-trv-kcard__top">
                <span class="nv-adm-trv-kcard__lbl">Pending GDS</span>
                <span class="nv-adm-trv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-trv-kcard__val"><?= $bkE(number_format($bkPending)) ?></b>
            <span class="nv-adm-trv-kcard__sub">Awaiting carrier confirmation</span>
        </article>
        <article class="nv-adm-trv-kcard tv-tone-rose">
            <div class="nv-adm-trv-kcard__top">
                <span class="nv-adm-trv-kcard__lbl">Cancelled</span>
                <span class="nv-adm-trv-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></span>
            </div>
            <b class="nv-adm-trv-kcard__val"><?= $bkE(number_format($bkCancelled)) ?></b>
            <span class="nv-adm-trv-kcard__sub">Check refund eligibility in Ops</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Travel bookings &amp; PNRs</h2>
                <small>Flights, hotel bundles, and corporate itinerary records across channels</small>
            </div>
            <a href="../ops/index.php?page=inbox" class="nv-link-pill">Open Travel desk in Ops &rarr;</a>
        </div>
        <div class="nv-adm-trv-filters">
            <input type="search" id="bt-search-travel" class="nv-adm-trv-search" placeholder="Search PNR, booking ID, account, or traveller..." aria-label="Search travel bookings">
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Booking / PNR</th>
                        <th>Account</th>
                        <th>Itinerary</th>
                        <th>Traveller</th>
                        <th class="is-right">Amount</th>
                        <th>Travel date</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="bt-body-travel"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-trv-dm" id="trv-modal" hidden role="dialog" aria-modal="true" aria-labelledby="trv-m-title">
    <div class="nv-adm-trv-dm-box">
        <div class="nv-adm-trv-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="trv-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Itinerary</h3>
                        <span id="trv-m-status" class="nv-pill"></span>
                    </div>
                    <p id="trv-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="trv-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-trv-kvgrid" id="trv-m-kv"></div>
            <div id="trv-m-extra"></div>
            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="trv-m-done" style="height:34px;padding:0 14px;font-size:12.5px">Done</button>
                <a href="../ops/index.php?page=inbox" class="nv-pbtn nv-pbtn--add nv-adm-trv-ops-link" style="height:34px;padding:0 15px;font-size:12.5px">Open Travel desk in Ops &rarr;</a>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($bkPayload, $bkJsonFlags) ?>;
    const travel = Array.isArray(data.travel) ? data.travel : [];
    const modal = document.getElementById('trv-modal');

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function statusCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'confirmed') return 'is-good';
        if (s === 'pending') return 'is-warn';
        return 'is-bad';
    }
    function openTravelModal(t) {
        document.getElementById('trv-m-title').textContent = 'PNR ' + t.pnr;
        const stEl = document.getElementById('trv-m-status');
        stEl.className = 'nv-pill ' + statusCls(t.status);
        stEl.textContent = t.status;
        document.getElementById('trv-m-sub').textContent = t.id + ' · ' + t.itinerary;

        document.getElementById('trv-m-kv').innerHTML =
            '<div class="nv-adm-trv-kv"><span>PNR</span><strong><span class="nv-mono">' + esc(t.pnr) + '</span><button type="button" class="nv-adm-trv-copy" id="bt-copy-pnr">Copy</button></strong></div>' +
            '<div class="nv-adm-trv-kv"><span>Booking ID</span><strong class="nv-mono">' + esc(t.id) + '</strong></div>' +
            '<div class="nv-adm-trv-kv"><span>Account</span><strong>' + esc(t.account) + '</strong></div>' +
            '<div class="nv-adm-trv-kv"><span>Traveller</span><strong>' + esc(t.traveller) + '</strong></div>' +
            '<div class="nv-adm-trv-kv"><span>Itinerary</span><strong>' + esc(t.itinerary) + '</strong></div>' +
            '<div class="nv-adm-trv-kv"><span>Travel date</span><strong class="nv-mono">' + esc(t.date) + '</strong></div>' +
            '<div class="nv-adm-trv-kv" style="grid-column:1 / -1"><span>Total amount</span><strong class="nv-mono">' + esc(t.amount_fmt) + '</strong></div>';

        document.getElementById('bt-copy-pnr')?.addEventListener('click', () => {
            if (window.nvAdminUi) window.nvAdminUi.copy(t.pnr, 'PNR ' + t.pnr + ' copied.');
        });

        const s = String(t.status || '').toLowerCase();
        const note = s === 'confirmed'
            ? 'Ticket issued and itinerary dispatched to the traveller email.'
            : (s === 'pending'
                ? 'Awaiting GDS carrier confirmation before issuing final boarding voucher.'
                : 'Booking cancelled. Any eligible refund must be processed via Transactions or Ops.');
        document.getElementById('trv-m-extra').innerHTML =
            '<div style="padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line);background:var(--nv-surface);font-size:12.5px;color:var(--nv-ink-2)">' + esc(note) + '</div>';
        modal.hidden = false;
    }

    function renderTravel() {
        const q = (document.getElementById('bt-search-travel')?.value || '').trim().toLowerCase();
        const body = document.getElementById('bt-body-travel');
        const list = travel.filter((t) => !q || [t.id, t.pnr, t.account, t.itinerary, t.traveller, t.status].join(' ').toLowerCase().includes(q));
        body.innerHTML = '';
        if (!list.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-trv-empty">No travel bookings match your search.</td></tr>';
            return;
        }
        list.forEach((t) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Booking / PNR"><b class="nv-mono">' + esc(t.pnr) + '</b><div class="nv-adm-trv-sub nv-mono">' + esc(t.id) + '</div></td>' +
                '<td data-label="Account">' + esc(t.account) + '</td>' +
                '<td data-label="Itinerary"><b>' + esc(t.itinerary) + '</b></td>' +
                '<td data-label="Traveller">' + esc(t.traveller) + '</td>' +
                '<td class="is-right nv-mono" data-label="Amount"><b>' + esc(t.amount_fmt) + '</b></td>' +
                '<td class="nv-mono" data-label="Date" style="font-size:12px;color:var(--nv-muted);white-space:nowrap">' + esc(t.date) + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(t.status) + '">' + esc(t.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Inspect</button></td>';
            tr.querySelector('button').addEventListener('click', () => openTravelModal(t));
            body.appendChild(tr);
        });
    }

    document.getElementById('bt-search-travel')?.addEventListener('input', renderTravel);
    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('trv-m-close')?.addEventListener('click', closeModal);
    document.getElementById('trv-m-done')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    renderTravel();
})();
</script>
