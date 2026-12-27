<?php

declare(strict_types=1);
/**
 * Merchant Customers (app/merchant/pages/customers.php)
 * Dedicated Merchant B2B/retail customer schema:
 * Name, Email & Phone, Acquisition Channel, Country, Orders, Total Spent (native + USD equiv.),
 * Last Active, Status, Customer Detail modal, and Add Customer modal.
 */

$cntAll      = count($nvMerchantCustomers);
$cntVip      = count(array_filter($nvMerchantCustomers, static fn($c) => $c['status'] === 'VIP'));
$cntActive   = count(array_filter($nvMerchantCustomers, static fn($c) => $c['status'] === 'Active'));
$cntInactive = count(array_filter($nvMerchantCustomers, static fn($c) => $c['status'] === 'Inactive'));

$channels = array_values(array_unique(array_column($nvMerchantCustomers, 'channel')));

$statusCls = static fn(string $s): string => match ($s) {
    'VIP'      => 'is-info',
    'Active'   => 'is-good',
    default    => 'is-warn',
};

$avatarPalette = ['#2B5BFF', '#FF8A00', '#061B52', '#0A8F5E', '#6D28D9', '#DC2A6C'];
?>
<div class="nv-ov" id="nv-mcus-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mcus-q" placeholder="Search name, email, phone or country..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <select id="nv-mcus-chan" class="nv-mkt-sort" style="height:38px" aria-label="Filter by acquisition channel">
                    <option value="all">All channels</option>
                    <?php foreach ($channels as $ch): ?>
                        <option value="<?= htmlspecialchars(strtolower($ch), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($ch, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="button" id="nv-mcus-addbtn" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Add customer</button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Customer status filter">
            <?php foreach ([
                ['all',      'All',      $cntAll],
                ['vip',      'VIP',      $cntVip],
                ['active',   'Active',   $cntActive],
                ['inactive', 'Inactive', $cntInactive],
            ] as [$k, $lbl, $cnt]): ?>
                <button type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-mcus-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mcus-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Channel</th>
                        <th>Country</th>
                        <th class="is-num">Orders</th>
                        <th class="is-num">Total spent</th>
                        <th>Last active</th>
                        <th>Status</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantCustomers as $idx => $c):
                        $initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $c['name']) ?: 'CU', 0, 2));
                        $bg = $avatarPalette[$idx % count($avatarPalette)];
                        $spentStr = nv_fmt_money((float) $c['spent'], $c['cur']);
                        $searchStr = strtolower($c['id'] . ' ' . $c['name'] . ' ' . $c['email'] . ' ' . $c['phone'] . ' ' . $c['country'] . ' ' . $c['channel']);
                    ?>
                        <tr data-status="<?= htmlspecialchars(strtolower($c['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-chan="<?= htmlspecialchars(strtolower($c['channel']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Customer">
                                <div class="nv-ord-item">
                                    <span class="nv-ord-item__ico" style="width:36px;height:36px;border-radius:10px;background:<?= $bg ?>;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">
                                        <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($c['email'] . ' · ' . $c['phone'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Channel"><span class="nv-muted"><?= htmlspecialchars($c['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Country"><?= htmlspecialchars($c['country'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Orders" class="is-num"><?= (int) $c['orders'] ?></td>
                            <td data-label="Total spent" class="is-num">
                                <strong><?= htmlspecialchars($spentStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($c['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $c['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Last active"><span class="nv-muted"><?= htmlspecialchars($c['last_active'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($c['status']) ?>"><?= htmlspecialchars($c['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num">
                                <button type="button"
                                    class="nv-btn-ghost"
                                    style="height:30px;padding:0 12px;font-size:12px"
                                    data-mcus-view
                                    data-id="<?= htmlspecialchars($c['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-name="<?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-email="<?= htmlspecialchars($c['email'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-phone="<?= htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-country="<?= htmlspecialchars($c['country'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-channel="<?= htmlspecialchars($c['channel'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-orders="<?= (int) $c['orders'] ?>"
                                    data-spent="<?= htmlspecialchars($spentStr, ENT_QUOTES, 'UTF-8') ?>"
                                    data-usd="<?= nv_fmt_local((float) $c['usd']) ?>"
                                    data-last="<?= htmlspecialchars($c['last_active'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-status="<?= htmlspecialchars($c['status'], ENT_QUOTES, 'UTF-8') ?>">
                                    View
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-mcus-empty" hidden>
            <strong>No customers match your filter</strong>
            <span>Try switching status pills or clearing the search box.</span>
        </div>

        <div class="nv-tablefoot" id="nv-mcus-foot">
            <span class="nv-tablefoot__info" id="nv-mcus-info">Showing 1-<?= $cntAll ?> of <?= $cntAll ?> customers</span>
            <div class="nv-pager" id="nv-mcus-pager"></div>
        </div>
    </section>
</div>

<!-- Customer Detail Modal -->
<div class="nv-modal" id="nv-mcus-detail-modal" hidden>
    <div class="nv-modal__backdrop" data-mcus-dclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mcus-dname" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close customer details" data-mcus-dclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat" id="nv-mcus-did">CUS-4108</span>
        <h3 class="nv-modal__title" id="nv-mcus-dname">Customer</h3>

        <div style="margin-top:14px;display:flex;flex-direction:column;gap:8px;font-size:13px">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Email</span><strong id="nv-mcus-demail">-</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Phone</span><strong id="nv-mcus-dphone">-</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Country</span><strong id="nv-mcus-dcountry">-</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Acquisition channel</span><strong id="nv-mcus-dchan">-</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Total orders</span><strong id="nv-mcus-dorders">0</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--nv-line)"><span class="nv-muted">Lifetime spend</span><strong id="nv-mcus-dspent">$0.00</strong></div>
            <div style="display:flex;justify-content:space-between;padding:8px 0"><span class="nv-muted">Last active</span><strong id="nv-mcus-dlast">-</strong></div>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:18px;flex-wrap:wrap">
            <a href="index.php?page=orders" class="nv-btn-ghost" style="height:38px;padding:0 14px;display:inline-flex;align-items:center">View orders</a>
            <a href="index.php?page=invoices&amp;tab=create" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Create invoice</a>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="nv-modal" id="nv-mcus-add-modal" hidden>
    <div class="nv-modal__backdrop" data-mcus-aclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mcus-atitle" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close add customer" data-mcus-aclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat">New customer record</span>
        <h3 class="nv-modal__title" id="nv-mcus-atitle">Add customer</h3>

        <form id="nv-mcus-aform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-mcus-aname">Full name or company</label>
                <input type="text" id="nv-mcus-aname" class="nv-input" placeholder="e.g. Kora Retail Ltd" required>
            </div>
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-mcus-aemail">Email address</label>
                    <input type="email" id="nv-mcus-aemail" class="nv-input" placeholder="billing@company.example" required>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mcus-aphone">Phone number</label>
                    <input type="text" id="nv-mcus-aphone" class="nv-input" placeholder="+234 803 000 0000" required>
                </div>
            </div>
            <div class="nv-fgrid-3">
                <div>
                    <label class="nv-field__label" for="nv-mcus-acountry">Country</label>
                    <select id="nv-mcus-acountry" class="nv-input">
                        <option>Nigeria</option>
                        <option>Ghana</option>
                        <option>Kenya</option>
                        <option>United Kingdom</option>
                        <option>United States</option>
                        <option>Europe</option>
                    </select>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mcus-achan">Channel</label>
                    <select id="nv-mcus-achan" class="nv-input">
                        <option>Invoice</option>
                        <option>Payment Link</option>
                        <option>API</option>
                        <option>Portal</option>
                    </select>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mcus-acur">Currency</label>
                    <select id="nv-mcus-acur" class="nv-input">
                        <option>USD</option>
                        <option>NGN</option>
                        <option>EUR</option>
                        <option>GBP</option>
                        <option>GHS</option>
                        <option>KES</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:6px">
                <button type="button" class="nv-btn-ghost" data-mcus-aclose style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save customer</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const palette = <?= json_encode($avatarPalette, JSON_HEX_TAG) ?>;
    const curSymbols = { USD: '$', NGN: '₦', EUR: '€', GBP: '£', GHS: 'GH₵', KES: 'KSh ' };
    const zeroLocal = <?= json_encode(nv_fmt_local(0), JSON_HEX_TAG) ?>;
    const qEl = document.getElementById('nv-mcus-q');
    const chEl = document.getElementById('nv-mcus-chan');
    const pills = Array.from(document.querySelectorAll('[data-mcus-status]'));
    const cusBody = document.querySelector('#nv-mcus-table tbody');
    const emptyEl = document.getElementById('nv-mcus-empty');
    const footEl = document.getElementById('nv-mcus-foot');
    const infoEl = document.getElementById('nv-mcus-info');
    const pagerEl = document.getElementById('nv-mcus-pager');

    let curStatus = 'all';
    let curPage = 1;
    const perPage = 8;

    function escHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function getRows() {
        return cusBody ? Array.from(cusBody.querySelectorAll('tr')) : [];
    }
    function syncCounts() {
        const rows = getRows();
        pills.forEach((p) => {
            const k = p.dataset.mcusStatus;
            const n = k === 'all' ? rows.length : rows.filter((r) => r.dataset.status === k).length;
            const span = p.querySelector('.nv-mkt-tab__n');
            if (span) span.textContent = String(n);
        });
    }

    function applyFilter() {
        const rows = getRows();
        const q = (qEl.value || '').trim().toLowerCase();
        const ch = chEl.value;
        const matched = rows.filter((tr) => {
            const sOk = curStatus === 'all' || tr.dataset.status === curStatus;
            const cOk = ch === 'all' || tr.dataset.chan === ch;
            const qOk = !q || (tr.dataset.search || '').includes(q);
            return sOk && cOk && qOk;
        });
        const total = matched.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach((tr) => { tr.hidden = true; });
        matched.slice(start, end).forEach((tr) => { tr.hidden = false; });

        emptyEl.hidden = total > 0;
        footEl.hidden = total === 0;
        if (total > 0) {
            infoEl.textContent = `Showing ${start + 1}-${Math.min(end, total)} of ${total} customers`;
            let html = '';
            for (let p = 1; p <= pages; p++) {
                html += `<button type="button" class="nv-pager__btn${p === curPage ? ' is-active' : ''}" data-p="${p}">${p}</button>`;
            }
            pagerEl.innerHTML = html;
            pagerEl.querySelectorAll('[data-p]').forEach((b) => {
                b.addEventListener('click', () => { curPage = parseInt(b.dataset.p, 10) || 1; applyFilter(); });
            });
        }
    }

    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active');
            p.setAttribute('aria-selected', 'true');
            curStatus = p.dataset.mcusStatus;
            curPage = 1;
            applyFilter();
        });
    });
    qEl.addEventListener('input', () => { curPage = 1; applyFilter(); });
    chEl.addEventListener('change', () => { curPage = 1; applyFilter(); });
    applyFilter();

    // Detail modal (event delegation for live-appended rows)
    const dModal = document.getElementById('nv-mcus-detail-modal');
    if (cusBody) {
        cusBody.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-mcus-view]');
            if (!btn) return;
            document.getElementById('nv-mcus-did').textContent = btn.dataset.id + ' · ' + btn.dataset.status;
            document.getElementById('nv-mcus-dname').textContent = btn.dataset.name;
            document.getElementById('nv-mcus-demail').textContent = btn.dataset.email;
            document.getElementById('nv-mcus-dphone').textContent = btn.dataset.phone;
            document.getElementById('nv-mcus-dcountry').textContent = btn.dataset.country;
            document.getElementById('nv-mcus-dchan').textContent = btn.dataset.channel;
            document.getElementById('nv-mcus-dorders').textContent = btn.dataset.orders + ' orders';
            document.getElementById('nv-mcus-dspent').textContent = btn.dataset.spent + ' (' + btn.dataset.usd + ')';
            document.getElementById('nv-mcus-dlast').textContent = btn.dataset.last;
            dModal.hidden = false;
        });
    }
    document.querySelectorAll('[data-mcus-dclose]').forEach((el) => {
        el.addEventListener('click', () => { dModal.hidden = true; });
    });

    // Add customer modal + live table append
    const aModal = document.getElementById('nv-mcus-add-modal');
    document.getElementById('nv-mcus-addbtn').addEventListener('click', () => { aModal.hidden = false; });
    document.querySelectorAll('[data-mcus-aclose]').forEach((el) => {
        el.addEventListener('click', () => { aModal.hidden = true; });
    });
    document.getElementById('nv-mcus-aform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const nm = document.getElementById('nv-mcus-aname').value.trim();
        const email = document.getElementById('nv-mcus-aemail').value.trim();
        const phone = document.getElementById('nv-mcus-aphone').value.trim();
        const country = document.getElementById('nv-mcus-acountry').value;
        const channel = document.getElementById('nv-mcus-achan').value;
        const cur = document.getElementById('nv-mcus-acur').value;
        const id = 'CUS-' + Math.floor(4109 + Math.random() * 4500);
        const initials = (nm.replace(/[^A-Za-z]/g, '') || 'CU').slice(0, 2).toUpperCase();
        const bg = palette[getRows().length % palette.length];
        const spentStr = (curSymbols[cur] || '$') + (cur === 'NGN' || cur === 'KES' ? '0' : '0.00');

        try {
            if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                await window.nvMerchantApi.dispatch('customers.create', { id, name: nm, email, phone, country, channel, currency: cur });
            }
            if (cusBody) {
                const tr = document.createElement('tr');
                tr.dataset.status = 'active';
                tr.dataset.chan = channel.toLowerCase();
                tr.dataset.search = `${id} ${nm} ${email} ${phone} ${country} ${channel}`.toLowerCase();
                const usdSub = cur !== 'USD' ? `<div class="nv-muted" style="font-size:11px">${escHtml(zeroLocal)}</div>` : '';
                tr.innerHTML = `
                    <td data-label="Customer">
                        <div class="nv-ord-item">
                            <span class="nv-ord-item__ico" style="width:36px;height:36px;border-radius:10px;background:${escHtml(bg)};color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">${escHtml(initials)}</span>
                            <div class="nv-ord-item__meta">
                                <strong>${escHtml(nm)}</strong>
                                <small>${escHtml(email)} · ${escHtml(phone)}</small>
                            </div>
                        </div>
                    </td>
                    <td data-label="Channel"><span class="nv-muted">${escHtml(channel)}</span></td>
                    <td data-label="Country">${escHtml(country)}</td>
                    <td data-label="Orders" class="is-num">0</td>
                    <td data-label="Total spent" class="is-num"><strong>${escHtml(spentStr)}</strong>${usdSub}</td>
                    <td data-label="Last active"><span class="nv-muted">Just now</span></td>
                    <td data-label="Status"><span class="nv-pill is-good">Active</span></td>
                    <td data-label="Action" class="is-num">
                        <button type="button" class="nv-btn-ghost" style="height:30px;padding:0 12px;font-size:12px"
                            data-mcus-view
                            data-id="${escHtml(id)}"
                            data-name="${escHtml(nm)}"
                            data-email="${escHtml(email)}"
                            data-phone="${escHtml(phone)}"
                            data-country="${escHtml(country)}"
                            data-channel="${escHtml(channel)}"
                            data-orders="0"
                            data-spent="${escHtml(spentStr)}"
                            data-usd="${escHtml(zeroLocal)}"
                            data-last="Just now"
                            data-status="Active">View</button>
                    </td>`;
                cusBody.prepend(tr);
            }
            curStatus = 'all';
            curPage = 1;
            pills.forEach((x) => {
                const on = x.dataset.mcusStatus === 'all';
                x.classList.toggle('is-active', on);
                x.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            syncCounts();
            applyFilter();
            aModal.hidden = true;
            e.target.reset();
            if (typeof window.nvToast === 'function') {
                window.nvToast(`Customer "${nm}" added to your Merchant directory.`);
            }
        } catch (err) {
            if (typeof window.nvToast === 'function') window.nvToast(err.message || 'Unable to add customer.');
        }
    });
})();
</script>
