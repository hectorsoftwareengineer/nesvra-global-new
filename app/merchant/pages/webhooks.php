<?php

declare(strict_types=1);
/**
 * Merchant Webhooks & Event Delivery Logs (app/merchant/pages/webhooks.php)
 * - Tab 1: Endpoints (signing secret reveal/copy, test ping, enable/disable, add endpoint modal)
 * - Tab 2: Event delivery logs (search, status pills, Inspect JSON modal, Retry failed)
 */

$tabParam = $_GET['tab'] ?? 'endpoints';
$activeTab = in_array($tabParam, ['endpoints', 'logs'], true) ? $tabParam : 'endpoints';
?>
<div class="nv-ov" id="nv-mwhk-page">

    <nav class="nv-tabs" role="tablist" aria-label="Webhooks sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'endpoints' ? ' is-active' : '' ?>" data-mwhk-tab="endpoints" role="tab" aria-selected="<?= $activeTab === 'endpoints' ? 'true' : 'false' ?>">
            Endpoints <span class="nv-tabs__badge" id="nv-mwhk-epcnt"><?= count($nvMerchantWebhooks) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'logs' ? ' is-active' : '' ?>" data-mwhk-tab="logs" role="tab" aria-selected="<?= $activeTab === 'logs' ? 'true' : 'false' ?>">
            Event delivery logs <span class="nv-tabs__badge"><?= count($nvMerchantWebhookLogs) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Endpoints -->
    <section class="nv-card nv-card--flush" data-mwhk-panel="endpoints"<?= $activeTab === 'endpoints' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Webhook endpoints</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Signed HTTPS POST notifications verified with HMAC-SHA256.</p>
            </div>
            <button type="button" id="nv-mwhk-addbtn" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Add endpoint</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mwhk-etable">
                <thead>
                    <tr>
                        <th>Endpoint URL &amp; Events</th>
                        <th>Signing secret</th>
                        <th class="is-num">Delivery rate</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantWebhooks as $w):
                        $isAct = $w['status'] === 'Active';
                        $masked = substr($w['secret'], 0, 14) . '••••••••';
                    ?>
                        <tr data-id="<?= htmlspecialchars($w['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Endpoint">
                                <strong style="font-size:13px;word-break:break-all"><?= htmlspecialchars($w['url'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($w['events'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Secret">
                                <div style="display:inline-flex;align-items:center;gap:6px">
                                    <code class="nv-mwhk-sec" data-masked="<?= htmlspecialchars($masked, ENT_QUOTES, 'UTF-8') ?>" data-plain="<?= htmlspecialchars($w['secret'], ENT_QUOTES, 'UTF-8') ?>" style="font-size:11.5px"><?= htmlspecialchars($masked, ENT_QUOTES, 'UTF-8') ?></code>
                                    <button type="button" class="nv-btn-ghost nv-mwhk-rev" style="height:26px;padding:0 8px;font-size:11px">Reveal</button>
                                </div>
                            </td>
                            <td data-label="Rate" class="is-num"><strong><?= htmlspecialchars($w['success_rate'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill nv-mwhk-pill <?= $isAct ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($w['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;gap:6px;justify-content:flex-end">
                                    <button type="button" class="nv-btn-ghost nv-mwhk-ping" data-id="<?= htmlspecialchars($w['id'], ENT_QUOTES, 'UTF-8') ?>" data-url="<?= htmlspecialchars($w['url'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Test ping</button>
                                    <button type="button" class="nv-btn-ghost nv-mwhk-tog" data-id="<?= htmlspecialchars($w['id'], ENT_QUOTES, 'UTF-8') ?>" data-url="<?= htmlspecialchars($w['url'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px"><?= $isAct ? 'Disable' : 'Enable' ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: Event delivery logs -->
    <section class="nv-card nv-card--flush" data-mwhk-panel="logs"<?= $activeTab === 'logs' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mwhk-q" placeholder="Search event type, ID or endpoint..." autocomplete="off">
            </div>
        </div>
        <div class="nv-ord-pills" role="tablist" aria-label="Delivery outcome filter">
            <button type="button" class="nv-mkt-tab is-active" data-mwhk-f="all" role="tab" aria-selected="true">All <span class="nv-mkt-tab__n"><?= count($nvMerchantWebhookLogs) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-mwhk-f="ok" role="tab" aria-selected="false">2xx Delivered</button>
            <button type="button" class="nv-mkt-tab" data-mwhk-f="fail" role="tab" aria-selected="false">Failed</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mwhk-ltable">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Endpoint</th>
                        <th>HTTP</th>
                        <th class="is-num">Latency</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantWebhookLogs as $lg):
                        $ok = $lg['http'] >= 200 && $lg['http'] < 300;
                        $searchStr = strtolower($lg['id'] . ' ' . $lg['event'] . ' ' . $lg['endpoint']);
                    ?>
                        <tr data-kind="<?= $ok ? 'ok' : 'fail' ?>" data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Event">
                                <code><strong><?= htmlspecialchars($lg['event'], ENT_QUOTES, 'UTF-8') ?></strong></code>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($lg['id'] . ' · ' . $lg['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Endpoint"><span class="nv-muted" style="font-size:12.5px"><?= htmlspecialchars($lg['endpoint'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="HTTP"><span class="nv-pill <?= $ok ? 'is-good' : 'is-bad' ?>"><?= (int) $lg['http'] ?></span></td>
                            <td data-label="Latency" class="is-num"><?= (int) $lg['latency_ms'] ?> ms</td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;gap:6px;justify-content:flex-end">
                                    <button type="button" class="nv-btn-ghost nv-mwhk-json" data-id="<?= htmlspecialchars($lg['id'], ENT_QUOTES, 'UTF-8') ?>" data-payload="<?= htmlspecialchars($lg['payload'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Inspect JSON</button>
                                    <?php if (!$ok): ?>
                                        <button type="button" class="nv-pbtn nv-pbtn--add nv-mwhk-retry" data-id="<?= htmlspecialchars($lg['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Retry</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- JSON Payload Modal -->
<div class="nv-modal" id="nv-mwhk-jmodal" hidden>
    <div class="nv-modal__backdrop" data-mwhk-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mwhk-close>&times;</button>
        <span class="nv-modal__cat">Webhook payload</span>
        <h3 class="nv-modal__title" id="nv-mwhk-jtitle">EVT</h3>
        <pre id="nv-mwhk-jpre" style="margin:14px 0 0;padding:14px;border-radius:12px;background:#061B52;color:#E2E8F0;font-size:12px;overflow-x:auto;font-family:ui-monospace,Menlo,Consolas,monospace"></pre>
    </div>
</div>

<!-- Add Endpoint Modal -->
<div class="nv-modal" id="nv-mwhk-amodal" hidden>
    <div class="nv-modal__backdrop" data-mwhk-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mwhk-close>&times;</button>
        <span class="nv-modal__cat">Outbound HTTPS</span>
        <h3 class="nv-modal__title">Add webhook endpoint</h3>
        <form id="nv-mwhk-aform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-mwhk-aurl">Endpoint URL</label><input type="url" id="nv-mwhk-aurl" class="nv-input" placeholder="https://api.example.com/webhooks" required></div>
            <div><label class="nv-field__label" for="nv-mwhk-aev">Subscribed events</label><input type="text" id="nv-mwhk-aev" class="nv-input" value="order.completed, payout.completed" required></div>
            <div style="display:flex;justify-content:flex-end;gap:10px"><button type="button" class="nv-btn-ghost" data-mwhk-close>Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Save endpoint</button></div>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mwhk-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mwhk-panel]'));
    const line = document.querySelector('#nv-mwhk-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-mwhk-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.mwhkTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.mwhkPanel !== tg; });
    }));

    const epBody = document.querySelector('#nv-mwhk-etable tbody');
    const epCnt = document.getElementById('nv-mwhk-epcnt');

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    epBody?.addEventListener('click', (e) => {
        const revBtn = e.target.closest('.nv-mwhk-rev');
        if (revBtn) {
            const code = revBtn.previousElementSibling;
            const shown = revBtn.dataset.shown === '1';
            code.textContent = shown ? code.dataset.masked : code.dataset.plain;
            revBtn.dataset.shown = shown ? '0' : '1';
            revBtn.textContent = shown ? 'Reveal' : 'Hide';
            return;
        }
        const pingBtn = e.target.closest('.nv-mwhk-ping');
        if (pingBtn) {
            window.nvMerchantApi?.dispatch('webhooks.ping', {
                id: pingBtn.dataset.id || '',
                url: pingBtn.dataset.url || '',
            });
            window.nvToast?.('Test ping sent (200 OK).');
            return;
        }
        const togBtn = e.target.closest('.nv-mwhk-tog');
        if (togBtn) {
            const tr = togBtn.closest('tr');
            const pill = tr.querySelector('.nv-mwhk-pill');
            const on = pill.textContent === 'Active';
            const nextStatus = on ? 'Disabled' : 'Active';
            pill.textContent = nextStatus;
            pill.className = 'nv-pill nv-mwhk-pill ' + (on ? 'is-warn' : 'is-good');
            togBtn.textContent = on ? 'Enable' : 'Disable';
            window.nvMerchantApi?.dispatch('webhooks.toggle', {
                id: togBtn.dataset.id || (tr && tr.dataset.id) || '',
                url: togBtn.dataset.url || '',
                status: nextStatus,
            });
            window.nvToast?.(`Endpoint ${nextStatus.toLowerCase()}.`);
        }
    });

    const qEl = document.getElementById('nv-mwhk-q');
    const lRows = Array.from(document.querySelectorAll('#nv-mwhk-ltable tbody tr'));
    let curF = 'all';
    function applyLogs() {
        const q = (qEl.value || '').trim().toLowerCase();
        lRows.forEach((tr) => { tr.hidden = !((curF === 'all' || tr.dataset.kind === curF) && (!q || (tr.dataset.search || '').includes(q))); });
    }
    document.querySelectorAll('[data-mwhk-f]').forEach((p) => p.addEventListener('click', () => {
        document.querySelectorAll('[data-mwhk-f]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
        p.classList.add('is-active'); p.setAttribute('aria-selected', 'true'); curF = p.dataset.mwhkF; applyLogs();
    }));
    qEl.addEventListener('input', applyLogs);

    document.querySelectorAll('.nv-mwhk-json').forEach((b) => b.addEventListener('click', () => {
        document.getElementById('nv-mwhk-jtitle').textContent = b.dataset.id;
        try { document.getElementById('nv-mwhk-jpre').textContent = JSON.stringify(JSON.parse(b.dataset.payload), null, 2); }
        catch { document.getElementById('nv-mwhk-jpre').textContent = b.dataset.payload; }
        document.getElementById('nv-mwhk-jmodal').hidden = false;
    }));
    document.querySelectorAll('.nv-mwhk-retry').forEach((b) => b.addEventListener('click', () => {
        window.nvMerchantApi?.dispatch('webhooks.retry_event', { id: b.dataset.id || '' });
        window.nvToast?.(`Event ${b.dataset.id} queued for retry.`);
    }));
    document.getElementById('nv-mwhk-addbtn').addEventListener('click', () => { document.getElementById('nv-mwhk-amodal').hidden = false; });
    document.querySelectorAll('[data-mwhk-close]').forEach((el) => el.addEventListener('click', () => {
        document.getElementById('nv-mwhk-jmodal').hidden = true;
        document.getElementById('nv-mwhk-amodal').hidden = true;
    }));
    document.getElementById('nv-mwhk-aform').addEventListener('submit', (e) => {
        e.preventDefault();
        const url = document.getElementById('nv-mwhk-aurl').value.trim();
        const events = document.getElementById('nv-mwhk-aev').value.trim();
        if (!url || !events) return;
        const id = 'WHK-' + (400 + (epBody ? epBody.querySelectorAll('tr').length : 0) + 1);
        const secret = 'whsec_live_' + Math.random().toString(16).slice(2, 10) + Math.random().toString(16).slice(2, 10);
        const masked = secret.slice(0, 14) + '\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022';

        if (epBody) {
            const tr = document.createElement('tr');
            tr.dataset.id = id;
            tr.innerHTML = `<td data-label="Endpoint"><strong style="font-size:13px;word-break:break-all">${esc(url)}</strong><div class="nv-muted" style="font-size:12px">${esc(events)}</div></td>`
                + `<td data-label="Secret"><div style="display:inline-flex;align-items:center;gap:6px"><code class="nv-mwhk-sec" data-masked="${esc(masked)}" data-plain="${esc(secret)}" style="font-size:11.5px">${esc(masked)}</code><button type="button" class="nv-btn-ghost nv-mwhk-rev" style="height:26px;padding:0 8px;font-size:11px">Reveal</button></div></td>`
                + `<td data-label="Rate" class="is-num"><strong>100.0%</strong></td>`
                + `<td data-label="Status"><span class="nv-pill nv-mwhk-pill is-good">Active</span></td>`
                + `<td data-label="Actions" class="is-num"><div style="display:inline-flex;gap:6px;justify-content:flex-end">`
                + `<button type="button" class="nv-btn-ghost nv-mwhk-ping" data-id="${esc(id)}" data-url="${esc(url)}" style="height:30px;padding:0 10px;font-size:12px">Test ping</button>`
                + `<button type="button" class="nv-btn-ghost nv-mwhk-tog" data-id="${esc(id)}" data-url="${esc(url)}" style="height:30px;padding:0 10px;font-size:12px">Disable</button>`
                + `</div></td>`;
            epBody.prepend(tr);
            if (epCnt) epCnt.textContent = String(epBody.querySelectorAll('tr').length);
        }

        e.target.reset();
        document.getElementById('nv-mwhk-aev').value = 'order.completed, payout.completed';
        document.getElementById('nv-mwhk-amodal').hidden = true;
        window.nvMerchantApi?.dispatch('webhooks.create', { id, url, events, status: 'Active' });
        window.nvToast?.('Webhook endpoint added.');
    });
})();
</script>
