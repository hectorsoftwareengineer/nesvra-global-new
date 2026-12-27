<?php

declare(strict_types=1);
/**
 * Agent Customers & Saved Recipients (app/agent/pages/customers.php)
 * - Tab 1: My customers (View modal #nv-acus-view-modal + Add customer modal #nv-acus-add-modal)
 * - Tab 2: Saved recipients (Add recipient modal #nv-acus-rec-modal + Quick sell links)
 */
$defaultTab = ($requestedSlug === 'recipients') ? 'recipients' : 'customers';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['customers', 'recipients'], true) ? $rawTab : $defaultTab;
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
?>

<div class="nv-ov" id="nv-acus-page">
    <nav class="nv-tabs" role="tablist" aria-label="Customers and recipients">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'customers' ? ' is-active' : '' ?>" data-acus-tab="customers" role="tab" aria-selected="<?= $activeTab === 'customers' ? 'true' : 'false' ?>">My customers <span class="nv-tabs__badge" id="nv-acus-cnt"><?= count($nvAgentCustomers) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'recipients' ? ' is-active' : '' ?>" data-acus-tab="recipients" role="tab" aria-selected="<?= $activeTab === 'recipients' ? 'true' : 'false' ?>">Saved recipients <span class="nv-tabs__badge" id="nv-acus-rcnt"><?= count($nvAgentRecipients) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: My Customers -->
    <div data-acus-panel="customers"<?= $activeTab === 'customers' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div class="nv-mkt-search" style="max-width:300px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-acus-q" placeholder="Search name, phone or ID..." autocomplete="off">
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <select id="nv-acus-seg" class="nv-mkt-sort" style="height:38px">
                        <option value="all">All segments</option>
                        <option value="Regular">Regular</option>
                        <option value="Business">Business</option>
                        <option value="New">New</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-acus-addopen" style="height:38px;padding:0 16px">+ Add customer</button>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-acus-table">
                    <thead>
                        <tr><th>Customer</th><th>Phone</th><th>Segment</th><th class="is-num">Orders</th><th class="is-num">Total spent</th><th class="is-num">Action</th></tr>
                    </thead>
                    <tbody id="nv-acus-body">
                        <?php foreach ($nvAgentCustomers as $c):
                            $spentStr = nv_fmt_local((float) $c['spent_usd']);
                            $p = htmlspecialchars(json_encode(array_merge($c, ['spent_str' => $spentStr])), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr data-acus-row data-seg="<?= htmlspecialchars($c['segment'], ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($c['id'] . ' ' . $c['name'] . ' ' . $c['phone']), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Customer"><strong><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($c['id'] . ' · Since ' . $c['since'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Phone"><?= htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Segment"><span class="nv-pill <?= $c['segment'] === 'Business' ? 'is-info' : ($c['segment'] === 'New' ? 'is-warn' : 'is-good') ?>"><?= htmlspecialchars($c['segment'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Orders" class="is-num"><?= (int) $c['orders'] ?></td>
                                <td data-label="Total spent" class="is-num"><strong><?= htmlspecialchars($spentStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-acus-view="<?= $p ?>" style="height:32px;padding:0 12px;font-size:12px">View</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 2: Saved Recipients -->
    <div data-acus-panel="recipients"<?= $activeTab === 'recipients' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Saved recipients</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Numbers, meters, and emails saved for one-click repeat counter sales.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-acus-recopen" style="height:38px;padding:0 16px">+ Add recipient</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Name</th><th>Number / Account</th><th>Service</th><th>Last used</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-acus-rbody">
                        <?php foreach ($nvAgentRecipients as $rc): ?>
                            <tr>
                                <td data-label="Name">
                                    <div class="nv-ord-item">
                                        <?= nv_brand_badge_html($rc['brand'], 32) ?>
                                        <div class="nv-ord-item__meta"><strong><?= htmlspecialchars($rc['name'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($rc['brand'], ENT_QUOTES, 'UTF-8') ?></small></div>
                                    </div>
                                </td>
                                <td data-label="Number / Account"><strong><?= htmlspecialchars($rc['recipient'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Service"><span class="nv-muted"><?= htmlspecialchars($rc['service'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Last used"><span class="nv-muted"><?= htmlspecialchars($rc['last_used'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <div style="display:inline-flex;gap:6px;align-items:center">
                                        <a href="index.php?page=sell&amp;phone=<?= rawurlencode((string) $rc['recipient']) ?>" class="nv-pbtn nv-pbtn--add" style="height:32px;padding:0 12px;font-size:12px">Quick sell</a>
                                        <button type="button" class="nv-btn-ghost" data-acus-rdel="<?= htmlspecialchars($rc['id'], ENT_QUOTES, 'UTF-8') ?>" data-rname="<?= htmlspecialchars($rc['name'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 10px;font-size:12px">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Customer Detail Modal -->
<div class="nv-modal" id="nv-acus-view-modal" hidden>
    <div class="nv-modal__backdrop" data-acus-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-acus-close>&times;</button>
        <span class="nv-modal__cat" id="nv-acus-vid">CUS-701</span>
        <h3 class="nv-modal__title" id="nv-acus-vname" style="margin:6px 0 12px">Customer</h3>
        <div style="display:flex;flex-direction:column;gap:8px;padding:12px 14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);font-size:13px">
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Phone</span><strong id="nv-acus-vphone"></strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Segment</span><strong id="nv-acus-vseg"></strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Orders</span><strong id="nv-acus-vord"></strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Total spent</span><strong id="nv-acus-vspent"></strong></div>
        </div>
        <div style="display:flex;gap:8px;margin-top:16px">
            <a href="index.php?page=sell" id="nv-acus-vsell" class="nv-pbtn nv-pbtn--add" style="flex:1;height:38px;justify-content:center">Sell to customer</a>
            <button type="button" class="nv-btn-ghost" data-acus-close style="height:38px;padding:0 16px">Close</button>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="nv-modal" id="nv-acus-add-modal" hidden>
    <div class="nv-modal__backdrop" data-acus-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-acus-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Add new customer</h3>
        <form id="nv-acus-addform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Full name</label><input type="text" id="nv-acus-aname" class="nv-input" required placeholder="e.g. Samuel Ade"></div>
            <div><label class="nv-field__label">Phone number</label><input type="tel" id="nv-acus-aphone" class="nv-input" required placeholder="+234 803 000 0000"></div>
            <div><label class="nv-field__label">Segment</label><select id="nv-acus-aseg" class="nv-input"><option>Regular</option><option>Business</option><option>New</option></select></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Save customer</button>
        </form>
    </div>
</div>

<!-- Add Recipient Modal -->
<div class="nv-modal" id="nv-acus-rec-modal" hidden>
    <div class="nv-modal__backdrop" data-acus-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-acus-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Save new recipient</h3>
        <form id="nv-acus-recform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Label / Name</label><input type="text" id="nv-acus-rname" class="nv-input" required placeholder="e.g. Bode MTN Line"></div>
            <div><label class="nv-field__label">Phone, meter ID, or email</label><input type="text" id="nv-acus-rval" class="nv-input" required placeholder="+234 803..."></div>
            <div><label class="nv-field__label">Service</label><select id="nv-acus-rsvc" class="nv-input"><option>Airtime &amp; Data</option><option>Gift cards</option><option>Bill payment</option><option>eSIM</option></select></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Save recipient</button>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const escHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));

    const tabs = Array.from(document.querySelectorAll('[data-acus-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-acus-panel]'));
    const line = document.querySelector('#nv-acus-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-acus-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.acusTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.acusPanel !== k; });
    }));

    const qIn = document.getElementById('nv-acus-q'), segSel = document.getElementById('nv-acus-seg');
    function filterC() {
        const q = (qIn.value || '').trim().toLowerCase(), s = segSel.value;
        document.querySelectorAll('[data-acus-row]').forEach((r) => {
            r.style.display = ((s === 'all' || r.dataset.seg === s) && (!q || r.dataset.q.includes(q))) ? '' : 'none';
        });
    }
    qIn.addEventListener('input', filterC); segSel.addEventListener('change', filterC);

    const modals = [document.getElementById('nv-acus-view-modal'), document.getElementById('nv-acus-add-modal'), document.getElementById('nv-acus-rec-modal')];
    document.querySelectorAll('[data-acus-close]').forEach((el) => el.addEventListener('click', () => modals.forEach((m) => { m.hidden = true; })));
    document.getElementById('nv-acus-addopen').addEventListener('click', () => { modals[1].hidden = false; });
    document.getElementById('nv-acus-recopen').addEventListener('click', () => { modals[2].hidden = false; });

    document.querySelectorAll('[data-acus-view]').forEach((btn) => btn.addEventListener('click', () => {
        const d = JSON.parse(btn.dataset.acusView);
        document.getElementById('nv-acus-vid').textContent = d.id;
        document.getElementById('nv-acus-vname').textContent = d.name;
        document.getElementById('nv-acus-vphone').textContent = d.phone;
        document.getElementById('nv-acus-vseg').textContent = d.segment;
        document.getElementById('nv-acus-vord').textContent = String(d.orders);
        document.getElementById('nv-acus-vspent').textContent = d.spent_str;
        const sellLink = document.getElementById('nv-acus-vsell');
        if (sellLink) sellLink.href = `index.php?page=sell&phone=${encodeURIComponent(d.phone || '')}`;
        modals[0].hidden = false;
    }));

    document.getElementById('nv-acus-addform').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-acus-aname').value.trim();
        const phone = document.getElementById('nv-acus-aphone').value.trim();
        const seg = document.getElementById('nv-acus-aseg').value;
        const tr = document.createElement('tr');
        tr.dataset.acusRow = ''; tr.dataset.seg = seg; tr.dataset.q = `${name} ${phone}`.toLowerCase();
        tr.innerHTML = `<td data-label="Customer"><strong>${escHtml(name)}</strong><div class="nv-muted" style="font-size:11.5px">CUS-NEW · Today</div></td><td data-label="Phone">${escHtml(phone)}</td><td data-label="Segment"><span class="nv-pill is-info">${escHtml(seg)}</span></td><td data-label="Orders" class="is-num">0</td><td data-label="Total spent" class="is-num"><strong>${escHtml(fmtLocal(0))}</strong></td><td data-label="Action" class="is-num"><span class="nv-muted">Saved</span></td>`;
        document.getElementById('nv-acus-body').prepend(tr);
        document.getElementById('nv-acus-cnt').textContent = String(document.querySelectorAll('[data-acus-row]').length);
        e.target.reset();
        modals[1].hidden = true;
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('customers.create', { name, phone, segment: seg }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Added customer ${name}.`);
    });

    document.getElementById('nv-acus-recform').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-acus-rname').value.trim();
        const val = document.getElementById('nv-acus-rval').value.trim();
        const svc = document.getElementById('nv-acus-rsvc').value;
        const recId = 'REC-' + String(Math.floor(200 + Math.random() * 799));
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Name"><strong>${escHtml(name)}</strong></td><td data-label="Number / Account"><strong>${escHtml(val)}</strong></td><td data-label="Service"><span class="nv-muted">${escHtml(svc)}</span></td><td data-label="Last used"><span class="nv-muted">Just now</span></td><td data-label="Action" class="is-num"><div style="display:inline-flex;gap:6px;align-items:center"><a href="index.php?page=sell&amp;phone=${encodeURIComponent(val)}" class="nv-pbtn nv-pbtn--add" style="height:32px;padding:0 12px;font-size:12px">Quick sell</a><button type="button" class="nv-btn-ghost" data-acus-rdel="${escHtml(recId)}" data-rname="${escHtml(name)}" style="height:32px;padding:0 10px;font-size:12px">Delete</button></div></td>`;
        document.getElementById('nv-acus-rbody').prepend(tr);
        document.getElementById('nv-acus-rcnt').textContent = String(document.querySelectorAll('#nv-acus-rbody tr').length);
        e.target.reset();
        modals[2].hidden = true;
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('customers.create_recipient', { id: recId, name, recipient: val, service: svc }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Saved recipient ${name}.`);
    });

    document.getElementById('nv-acus-rbody').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-acus-rdel]');
        if (!btn) return;
        const id = btn.dataset.acusRdel;
        const name = btn.dataset.rname || id;
        const tr = btn.closest('tr');
        if (tr) tr.remove();
        document.getElementById('nv-acus-rcnt').textContent = String(document.querySelectorAll('#nv-acus-rbody tr').length);
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('customers.delete_recipient', { id, name }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Removed recipient ${name}.`);
    });
})();
</script>
