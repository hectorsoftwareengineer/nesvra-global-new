<?php

declare(strict_types=1);
/**
 * Admin Orders Directory (app/admin/pages/orders.php)
 * Read-only global order inspection with 360-degree detail modal and direct Ops escalation.
 */

$orE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$orProfile = nv_adm_get_profile();
$orRows = array_values(nv_adm_get_orders());

$orTotal = count($orRows);
$orCompleted = 0;
$orPending = 0;
$orUnknown = 0;
foreach ($orRows as $row) {
    $st = strtolower(trim((string) ($row['status'] ?? '')));
    if ($st === 'completed') {
        $orCompleted++;
    } elseif ($st === 'pending') {
        $orPending++;
    } elseif ($st === 'unknown') {
        $orUnknown++;
    }
}
$orCompletedPct = $orTotal > 0 ? round(($orCompleted / $orTotal) * 100, 1) : 0.0;

$orCards = [
    [
        'label' => 'Total orders',
        'value' => number_format($orTotal),
        'sub'   => 'Across all 6 active channels',
        'tone'  => 'blue',
        'icon'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
    ],
    [
        'label' => 'Completed %',
        'value' => number_format($orCompletedPct, 1) . '%',
        'sub'   => $orCompleted . ' of ' . $orTotal . ' orders fulfilled',
        'tone'  => 'emerald',
        'icon'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
    ],
    [
        'label' => 'Pending / In-flight',
        'value' => number_format($orPending),
        'sub'   => 'Awaiting carrier or webhook ack',
        'tone'  => 'amber',
        'icon'  => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>',
    ],
    [
        'label' => 'Unknown outcomes locked',
        'value' => number_format($orUnknown),
        'sub'   => 'Blocked from retry until verified',
        'tone'  => 'rose',
        'icon'  => '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    ],
];

$orPayload = [
    'roleLabel' => (string) ($orProfile['role_label'] ?? 'Read only'),
    'orders'    => array_map(static fn(array $r): array => array_merge($r, [
        'amount_fmt' => nv_adm_fmt((float) ($r['amount_usd'] ?? 0)),
    ]), $orRows),
];
$orJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ord { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-ord-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ord-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-ord-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-ord-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ord-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--or-bg); color: var(--or-fg);
}
.nv-adm-ord-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-ord-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-ord-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.or-tone-blue    { --or-bg: rgba(43, 91, 255, 0.12);  --or-fg: #2b5bff; }
.or-tone-emerald { --or-bg: rgba(10, 143, 94, 0.12);  --or-fg: #0a8f5e; }
.or-tone-amber   { --or-bg: rgba(245, 158, 11, 0.14); --or-fg: #b45309; }
.or-tone-rose    { --or-bg: rgba(225, 29, 72, 0.12);  --or-fg: #be123c; }
html[data-theme="dark"] .or-tone-blue    { --or-bg: rgba(96, 165, 250, 0.18); --or-fg: #93c5fd; }
html[data-theme="dark"] .or-tone-emerald { --or-bg: rgba(52, 211, 153, 0.18); --or-fg: #6ee7b7; }
html[data-theme="dark"] .or-tone-amber   { --or-bg: rgba(245, 189, 92, 0.18); --or-fg: #f5bd5c; }
html[data-theme="dark"] .or-tone-rose    { --or-bg: rgba(251, 113, 133, 0.18);--or-fg: #fda4af; }

.nv-adm-ord-ro-note {
    font-size: 12px; font-weight: 600; color: var(--nv-muted);
    display: inline-flex; align-items: center; gap: 6px;
}

.nv-adm-ord-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 14px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-ord-search {
    flex: 1 1 240px; min-width: 190px; height: 36px; padding: 0 12px;
    border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-ord-search { background: var(--nv-card-2); }
.nv-adm-ord-sel {
    height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600;
}
.nv-adm-ord-count { font-size: 12px; font-weight: 600; color: var(--nv-muted); margin-left: auto; white-space: nowrap; }

.nv-adm-ord .nv-table th:first-child, .nv-adm-ord .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ord .nv-table th:last-child, .nv-adm-ord .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-ord-acct {
    color: var(--nv-ink); font-weight: 600; text-decoration: none;
    border-bottom: 1px dashed var(--nv-line-2);
}
.nv-adm-ord-acct:hover { color: var(--nv-brand-blue, #2b5bff); border-bottom-color: var(--nv-brand-blue, #2b5bff); }
.nv-adm-ord-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-ord-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-ord-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-ord-dm[hidden] { display: none; }
.nv-adm-ord-dm-box {
    width: 100%; max-width: 580px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-ord-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-ord-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-ord-lock {
    margin: 14px 0; padding: 11px 14px; border-radius: 12px;
    border: 1px solid rgba(225, 29, 72, 0.35); background: rgba(225, 29, 72, 0.08);
    color: #be123c; font-size: 12.5px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-ord-lock { background: rgba(251, 113, 133, 0.12); color: #fda4af; border-color: rgba(251, 113, 133, 0.34); }
.nv-adm-ord-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-ord-kvgrid { background: var(--nv-card-2); }
.nv-adm-ord-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-ord-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-ord-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-ord-refrow { display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-adm-ord-copy {
    height: 22px; padding: 0 8px; border-radius: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer;
}
.nv-adm-ord-copy:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }

.nv-adm-ord-tl { list-style: none; margin: 14px 0 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
.nv-adm-ord-tl li { display: flex; gap: 10px; align-items: flex-start; font-size: 12.5px; color: var(--nv-ink-2); }
.nv-adm-ord-dot {
    width: 10px; height: 10px; border-radius: 50%; margin-top: 4px; flex: none;
    background: var(--nv-line-2);
}
.nv-adm-ord-dot.is-done { background: #0a8f5e; }
.nv-adm-ord-dot.is-warn { background: #d97706; }
.nv-adm-ord-dot.is-bad  { background: #be123c; }
.nv-adm-ord-tl small { display: block; color: var(--nv-muted); font-size: 11.5px; margin-top: 1px; }

.nv-adm-ord-ops-link { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }

@media (max-width: 1080px) { .nv-adm-ord-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-ord-kgrid, .nv-adm-ord-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-ord">
    <section class="nv-adm-ord-kgrid" aria-label="Order KPIs">
        <?php foreach ($orCards as $c): ?>
            <article class="nv-adm-ord-kcard or-tone-<?= $orE($c['tone']) ?>">
                <div class="nv-adm-ord-kcard__top">
                    <span class="nv-adm-ord-kcard__lbl"><?= $orE($c['label']) ?></span>
                    <span class="nv-adm-ord-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $c['icon'] ?></svg></span>
                </div>
                <b class="nv-adm-ord-kcard__val"><?= $orE($c['value']) ?></b>
                <span class="nv-adm-ord-kcard__sub"><?= $orE($c['sub']) ?></span>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Global order directory</h2>
                <small>Cross-channel orders linked to 360-degree entity dossiers and fulfilment traces</small>
            </div>
            <span class="nv-adm-ord-ro-note">Read-only inspection &middot; Escalate fulfilment changes via <a href="../ops/index?page=fulfilment" style="color:var(--nv-brand-blue,#2b5bff);text-decoration:none;font-weight:700">Ops Console &rarr;</a></span>
        </div>
        <div class="nv-adm-ord-filters">
            <input type="search" id="or-search" class="nv-adm-ord-search" placeholder="Search Order ID, account, provider, or provider ref..." aria-label="Search orders">
            <select id="or-channel" class="nv-adm-ord-sel" aria-label="Filter by channel">
                <option value="All">All channels</option>
                <option value="API">API</option>
                <option value="Corporate">Corporate</option>
                <option value="Customer">Customer</option>
                <option value="Merchant">Merchant</option>
                <option value="Agent">Agent</option>
                <option value="Partner">Partner</option>
            </select>
            <select id="or-status" class="nv-adm-ord-sel" aria-label="Filter by status">
                <option value="All">All statuses</option>
                <option value="Completed">Completed</option>
                <option value="Pending">Pending</option>
                <option value="Failed">Failed</option>
                <option value="Unknown">Unknown</option>
            </select>
            <span class="nv-adm-ord-count" id="or-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Channel</th>
                        <th>Account</th>
                        <th>Service</th>
                        <th>Provider</th>
                        <th class="is-right">Amount</th>
                        <th>Status</th>
                        <th>Created (UTC)</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="or-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-ord-dm" id="or-modal" hidden role="dialog" aria-modal="true" aria-labelledby="or-m-title">
    <div class="nv-adm-ord-dm-box">
        <div class="nv-adm-ord-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="or-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Order detail</h3>
                        <span id="or-m-status" class="nv-pill"></span>
                    </div>
                    <p id="or-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="or-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <div class="nv-adm-ord-lock" id="or-m-lock" hidden>
                <strong>Safety lock active: Unknown provider outcome.</strong> Do not retry or issue a blind refund from Admin. Confirm final carrier state in Ops Fulfilment before releasing funds.
            </div>

            <div class="nv-adm-ord-kvgrid" id="or-m-kv"></div>

            <div style="margin-top:16px">
                <div style="font-size:12px;font-weight:700;color:var(--nv-ink);text-transform:uppercase;letter-spacing:0.04em">Fulfilment timeline</div>
                <ul class="nv-adm-ord-tl" id="or-m-tl"></ul>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <a id="or-m-acct-link" href="#" class="nv-link-pill">View entity dossier</a>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="or-m-done" style="height:34px;padding:0 14px;font-size:12.5px">Done</button>
                    <a href="../ops/index?page=fulfilment" class="nv-pbtn nv-pbtn--add nv-adm-ord-ops-link" style="height:34px;padding:0 15px;font-size:12.5px">Investigate in Ops &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($orPayload, $orJsonFlags) ?>;
    const rows = Array.isArray(data.orders) ? data.orders : [];
    const body = document.getElementById('or-body');
    const countEl = document.getElementById('or-count');
    const searchEl = document.getElementById('or-search');
    const chanEl = document.getElementById('or-channel');
    const statEl = document.getElementById('or-status');
    const modal = document.getElementById('or-modal');

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function statusCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'completed') return 'is-good';
        if (s === 'pending') return 'is-warn';
        return 'is-bad';
    }
    function fmtUtc(iso) {
        const s = String(iso || '');
        if (!s) return '-';
        return s.replace('T', ' ').replace('Z', ' UTC').slice(0, 20);
    }

    function openInspect(r) {
        document.getElementById('or-m-title').textContent = r.id;
        const stEl = document.getElementById('or-m-status');
        stEl.className = 'nv-pill ' + statusCls(r.status);
        stEl.textContent = r.status;
        document.getElementById('or-m-sub').textContent = r.service + ' · ' + r.amount_fmt + ' · ' + fmtUtc(r.date_utc);
        document.getElementById('or-m-lock').hidden = String(r.status || '').toLowerCase() !== 'unknown';

        const acctLink = document.getElementById('or-m-acct-link');
        if (r.account_href) {
            acctLink.href = r.account_href;
            acctLink.hidden = false;
        } else {
            acctLink.hidden = true;
        }

        const kv = document.getElementById('or-m-kv');
        kv.innerHTML =
            '<div class="nv-adm-ord-kv"><span>Channel</span><strong>' + esc(r.channel) + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Account</span><strong>' + esc(r.account) + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Service</span><strong>' + esc(r.service) + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Provider</span><strong>' + esc(r.provider) + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Provider ref</span><strong class="nv-adm-ord-refrow"><span class="nv-mono">' + esc(r.provider_ref || '-') + '</span><button type="button" class="nv-adm-ord-copy" id="or-copy-ref">Copy</button></strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Payment rail</span><strong>' + esc(r.rail || '-') + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Amount</span><strong class="nv-mono">' + esc(r.amount_fmt) + '</strong></div>' +
            '<div class="nv-adm-ord-kv"><span>Timestamp (UTC)</span><strong class="nv-mono">' + esc(fmtUtc(r.date_utc)) + '</strong></div>';

        const copyBtn = document.getElementById('or-copy-ref');
        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                if (window.nvAdminUi) window.nvAdminUi.copy(r.provider_ref || r.id, 'Provider ref copied.');
            });
        }

        const s = String(r.status || '').toLowerCase();
        const ts = fmtUtc(r.date_utc);
        const steps = [
            { dot: 'is-done', title: 'Order captured via ' + r.channel + ' channel', detail: ts + ' · Request validated with idempotency key' },
            { dot: 'is-done', title: 'Payment rail authorized (' + (r.rail || 'Wallet') + ')', detail: r.amount_fmt + ' reserved on ledger' },
            { dot: 'is-done', title: 'Dispatched to ' + r.provider, detail: 'Upstream reference: ' + (r.provider_ref || 'Pending ref') },
        ];
        if (s === 'completed') {
            steps.push({ dot: 'is-done', title: 'Fulfilment confirmed', detail: 'Delivered to recipient and ledger entry finalized' });
        } else if (s === 'pending') {
            steps.push({ dot: 'is-warn', title: 'Awaiting carrier / webhook acknowledgement', detail: 'Monitor SLA window or check fulfilment queue in Ops' });
        } else if (s === 'failed') {
            steps.push({ dot: 'is-bad', title: 'Provider rejected or failed fulfilment', detail: 'Eligible for audited refund review in Transactions' });
        } else {
            steps.push({ dot: 'is-bad', title: 'Outcome unknown (timeout / unverified)', detail: 'Manual status check required in Ops before retry or refund' });
        }

        const tl = document.getElementById('or-m-tl');
        tl.innerHTML = steps.map((st) =>
            '<li><span class="nv-adm-ord-dot ' + st.dot + '" aria-hidden="true"></span><div><b>' + esc(st.title) + '</b><small>' + esc(st.detail) + '</small></div></li>'
        ).join('');

        modal.hidden = false;
    }

    function render() {
        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const ch = chanEl ? chanEl.value : 'All';
        const st = statEl ? statEl.value : 'All';

        const filtered = rows.filter((r) => {
            if (ch !== 'All' && String(r.channel || '') !== ch) return false;
            if (st !== 'All' && String(r.status || '') !== st) return false;
            if (q) {
                const hay = [r.id, r.account, r.provider, r.provider_ref, r.service, r.rail].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (countEl) countEl.textContent = filtered.length + ' of ' + rows.length + ' orders';
        body.innerHTML = '';

        if (!filtered.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="9" class="nv-adm-ord-empty">No orders match the current search or filters.</td>';
            body.appendChild(tr);
            return;
        }

        filtered.forEach((r) => {
            const tr = document.createElement('tr');
            const acctHtml = r.account_href
                ? '<a class="nv-adm-ord-acct" href="' + esc(r.account_href) + '">' + esc(r.account) + '</a>'
                : '<b>' + esc(r.account) + '</b>';

            tr.innerHTML =
                '<td class="nv-mono" data-label="Order ID"><b>' + esc(r.id) + '</b></td>' +
                '<td data-label="Channel"><span class="nv-pill is-info">' + esc(r.channel) + '</span></td>' +
                '<td data-label="Account">' + acctHtml + '</td>' +
                '<td data-label="Service">' + esc(r.service) + '</td>' +
                '<td data-label="Provider">' + esc(r.provider) + '<div class="nv-adm-ord-sub nv-mono">' + esc(r.provider_ref || '-') + '</div></td>' +
                '<td class="is-right nv-mono" data-label="Amount"><b>' + esc(r.amount_fmt) + '</b></td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="nv-mono" data-label="Created" style="font-size:12px;color:var(--nv-muted);white-space:nowrap">' + esc(fmtUtc(r.date_utc)) + '</td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Inspect</button></td>';

            tr.querySelector('button').addEventListener('click', () => openInspect(r));
            body.appendChild(tr);
        });
    }

    searchEl?.addEventListener('input', render);
    chanEl?.addEventListener('change', render);
    statEl?.addEventListener('change', render);

    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('or-m-close')?.addEventListener('click', closeModal);
    document.getElementById('or-m-done')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });

    render();
})();
</script>
