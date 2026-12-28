<?php

declare(strict_types=1);
/**
 * Admin ISO Currencies (app/admin/pages/currencies.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$cuE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$cuProfile    = nv_adm_get_profile();
$cuCan        = !empty($cuProfile['permissions']['can_toggle_modules']);
$cuData       = nv_adm_get_markets();
$cuCurrencies = is_array($cuData['currencies'] ?? null) ? array_values($cuData['currencies']) : [];

$cuActive   = 0;
$cuReady    = 0;
$cuDisabled = 0;
foreach ($cuCurrencies as $c) {
    if (strcasecmp((string) ($c['status'] ?? ''), 'Active') === 0) {
        $cuActive++;
    } elseif (strcasecmp((string) ($c['status'] ?? ''), 'Disabled') === 0) {
        $cuDisabled++;
    }
    if (!empty($c['settlement_ready'])) {
        $cuReady++;
    }
}

$cuPayload = [
    'canManage'  => $cuCan,
    'currencies' => $cuCurrencies,
];
$cuFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-cu { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-cu button[disabled],
.nv-adm-cu select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-cu-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-cu-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-cu-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-cu-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-cu-kcard__val { font-size: 26px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-adm-cu-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-cu .nv-table th:first-child, .nv-adm-cu .nv-table td:first-child { padding-left: 20px; }
.nv-adm-cu .nv-table th:last-child, .nv-adm-cu .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-cu-act { height: 30px; padding: 0 13px; font-size: 12px; }
.nv-adm-cu-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-cu-modal[hidden] { display: none; }
.nv-adm-cu-mbox {
    width: 100%; max-width: 470px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-cu-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-cu-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-cu-kv {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;
    padding: 12px 13px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    font-size: 12px;
}
html[data-theme="dark"] .nv-adm-cu-kv { background: var(--nv-card-2); }
.nv-adm-cu-kv small { display: block; color: var(--nv-muted); margin-bottom: 2px; font-size: 11px; }
.nv-adm-cu-kv b { color: var(--nv-ink); font-size: 13.5px; }
.nv-adm-cu-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-cu-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-cu-sel { background: var(--nv-card-2); }
@media (max-width: 1020px) { .nv-adm-cu-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-cu-kgrid, .nv-adm-cu-kv { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-cu">
    <?php if (!$cuCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only ISO currencies view for <strong><?= $cuE($cuProfile['role_label'] ?? 'Current role') ?></strong>. Toggling currency status requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-cu-kgrid" aria-label="ISO currencies metrics">
        <article class="nv-adm-cu-kcard">
            <span class="nv-adm-cu-kcard__lbl">Configured Currencies</span>
            <span class="nv-adm-cu-kcard__val" id="cu-kpi-total"><?= count($cuCurrencies) ?></span>
            <span class="nv-adm-cu-kcard__sub">Total ISO 4217 entries</span>
        </article>
        <article class="nv-adm-cu-kcard">
            <span class="nv-adm-cu-kcard__lbl">Active ISO Currencies</span>
            <span class="nv-adm-cu-kcard__val" id="cu-kpi-active"><?= $cuActive ?></span>
            <span class="nv-adm-cu-kcard__sub">Live for pricing &amp; checkout</span>
        </article>
        <article class="nv-adm-cu-kcard">
            <span class="nv-adm-cu-kcard__lbl">Settlement Ready</span>
            <span class="nv-adm-cu-kcard__val" id="cu-kpi-ready"><?= $cuReady ?></span>
            <span class="nv-adm-cu-kcard__sub">Clearing rails verified</span>
        </article>
        <article class="nv-adm-cu-kcard">
            <span class="nv-adm-cu-kcard__lbl">Disabled</span>
            <span class="nv-adm-cu-kcard__val" id="cu-kpi-disabled"><?= $cuDisabled ?></span>
            <span class="nv-adm-cu-kcard__sub">Inactive on storefronts</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>ISO currencies</h2>
                <small>Supported pricing and settlement currencies across platform channels</small>
            </div>
            <span class="nv-pill is-info"><?= count($cuCurrencies) ?> currencies</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ISO Code</th>
                        <th>Name</th>
                        <th>Symbol</th>
                        <th class="is-right">Decimals</th>
                        <th>Settlement Ready</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="cu-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-cu-modal" id="cu-toggle-modal" hidden role="dialog" aria-modal="true" aria-labelledby="cu-tm-title">
    <div class="nv-adm-cu-mbox"><div class="nv-adm-cu-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="cu-tm-title" style="margin:0;font-size:17px">Toggle currency</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-cu-close="cu-toggle-modal" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <p id="cu-tm-sub" style="margin:6px 0 14px;font-size:12.5px;color:var(--nv-muted)"></p>
        <form id="cu-toggle-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-adm-cu-kv">
                <div><small>Symbol</small><b id="cu-tm-sym" class="nv-mono">$</b></div>
                <div><small>Decimals</small><b id="cu-tm-dec" class="nv-mono">2</b></div>
                <div><small>Settlement</small><b id="cu-tm-ready">Ready</b></div>
            </div>
            <div>
                <label class="nv-adm-cu-lbl" for="cu-tm-status">Target currency status</label>
                <select id="cu-tm-status" class="nv-adm-cu-sel">
                    <option value="Active">Active</option>
                    <option value="Disabled">Disabled</option>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-cu-close="cu-toggle-modal" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$cuCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($cuPayload, $cuFlags) ?>;
    const currencies = Array.isArray(data.currencies) ? data.currencies : [];
    const canManage = Boolean(data.canManage);
    let curItem = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function currencyStatusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'active') return 'is-good';
        if (s === 'review') return 'is-warn';
        if (s === 'disabled') return 'is-bad';
        return 'is-info';
    }

    function updateKpis() {
        const active = currencies.filter((c) => String(c.status || '').toLowerCase() === 'active').length;
        const ready = currencies.filter((c) => Boolean(c.settlement_ready)).length;
        const disabled = currencies.filter((c) => String(c.status || '').toLowerCase() === 'disabled').length;
        $('cu-kpi-total').textContent = String(currencies.length);
        $('cu-kpi-active').textContent = String(active);
        $('cu-kpi-ready').textContent = String(ready);
        $('cu-kpi-disabled').textContent = String(disabled);
    }

    function openToggleModal(cur) {
        curItem = cur;
        const isActive = String(cur.status || '').toLowerCase() === 'active';
        $('cu-tm-title').textContent = 'Toggle currency: ' + cur.code;
        $('cu-tm-sub').textContent = cur.name + ' (currently ' + cur.status + ')';
        $('cu-tm-sym').textContent = cur.symbol || '';
        $('cu-tm-dec').textContent = String(Number(cur.decimals ?? 2));
        $('cu-tm-ready').textContent = cur.settlement_ready ? 'Ready' : 'Pending';
        $('cu-tm-status').value = isActive ? 'Disabled' : 'Active';
        $('cu-toggle-modal').hidden = false;
    }

    function renderCurrencies() {
        const body = $('cu-body');
        body.innerHTML = '';
        currencies.forEach((cur) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="ISO Code"><strong>' + esc(cur.code) + '</strong></td>' +
                '<td data-label="Name">' + esc(cur.name) + '</td>' +
                '<td class="nv-mono" data-label="Symbol">' + esc(cur.symbol) + '</td>' +
                '<td class="is-right nv-mono" data-label="Decimals">' + Number(cur.decimals ?? 2) + '</td>' +
                '<td data-label="Settlement Ready"><span class="nv-pill ' + (cur.settlement_ready ? 'is-good' : 'is-warn') + '">' + (cur.settlement_ready ? 'Ready' : 'Pending') + '</span></td>' +
                '<td data-label="Status"><span class="nv-pill ' + currencyStatusClass(cur.status) + '">' + esc(cur.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-cu-act"' + (!canManage ? ' disabled' : '') + '>Toggle</button></td>';
            tr.querySelector('button').addEventListener('click', () => openToggleModal(cur));
            body.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-cu-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const m = $(btn.getAttribute('data-cu-close'));
            if (m) m.hidden = true;
        });
    });
    const modal = $('cu-toggle-modal');
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (modal && !modal.hidden) modal.hidden = true;
    });

    $('cu-toggle-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !curItem) return;
        const cur = curItem;
        const nextStatus = $('cu-tm-status').value;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: (nextStatus === 'Active' ? 'Activate' : 'Disable') + ' currency: ' + cur.code,
            desc: 'Update ' + cur.name + ' (' + cur.code + ') from ' + cur.status + ' to ' + nextStatus + '.',
            confirmLabel: 'Confirm & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('markets.toggle', {
                    entity: 'currency',
                    code: cur.code,
                    status: nextStatus,
                    settlement_ready: Boolean(cur.settlement_ready),
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Currency update failed.');
                    return false;
                }
                cur.status = nextStatus;
                updateKpis();
                renderCurrencies();
                window.nvAdminUi.toast(cur.code + ' status set to ' + nextStatus + '.');
                return true;
            },
        });
    });

    updateKpis();
    renderCurrencies();
})();
</script>
