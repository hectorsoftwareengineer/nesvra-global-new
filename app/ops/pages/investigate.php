<?php

declare(strict_types=1);
/**
 * Ops 360-Degree Transaction Investigation Desk (app/ops/pages/investigate.php)
 * Unifies Order, Payment, Provider, Linked Codes, Support Tickets, and Audit Timeline.
 */

$ivE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ivProfile = nv_ops_get_profile();
$ivPerms   = is_array($ivProfile['permissions'] ?? null) ? $ivProfile['permissions'] : [];
$ivCanRetry = !empty($ivPerms['can_retry']);

$ivTxns    = nv_ops_get_transactions();
$ivCodes   = nv_ops_get_codes();
$ivTickets = nv_ops_get_tickets();
$ivAudit   = nv_ops_get_audit_log();
$ivQuery   = trim((string) ($_GET['q'] ?? ''));

$ivPayload = [
    'initialQuery' => $ivQuery,
    'canRetry'     => $ivCanRetry,
    'actor'        => (string) ($ivProfile['name'] ?? 'Omar Haddad'),
    'txns'         => array_map(static fn(array $t): array => array_merge($t, [
        'amount_label' => nv_ops_fmt((float) ($t['amount_usd'] ?? 0)),
    ]), $ivTxns),
    'codes'        => $ivCodes,
    'tickets'      => $ivTickets,
    'audit'        => $ivAudit,
];
$ivJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-inv { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-inv-row { display: flex; align-items: stretch; gap: 10px; flex-wrap: wrap; }
.nv-ops-inv-input {
    flex: 1 1 280px; height: 42px; padding: 0 14px; border-radius: 12px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: var(--nv-mono); font-size: 13.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-inv-input { background: var(--nv-card-2); }
.nv-ops-inv-chips { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; margin-top: 12px; font-size: 12px; color: var(--nv-muted); }
.nv-ops-inv-chip {
    height: 27px; padding: 0 10px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card-2); color: var(--nv-ink-2); font-family: var(--nv-mono); font-size: 11.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-inv-chip:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }

.nv-ops-inv-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(290px, 1fr); gap: 18px; align-items: start; }
.nv-ops-kv { display: grid; grid-template-columns: 150px minmax(0, 1fr); gap: 10px 14px; font-size: 13px; margin: 0; }
.nv-ops-kv dt { color: var(--nv-muted); font-weight: 500; }
.nv-ops-kv dd { margin: 0; color: var(--nv-ink); font-weight: 600; word-break: break-word; }
.nv-ops-tl { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 14px; }
.nv-ops-tl li { position: relative; padding-left: 18px; border-left: 2px solid var(--nv-line-2); }
.nv-ops-tl li::before {
    content: ""; position: absolute; left: -6px; top: 4px; width: 10px; height: 10px;
    border-radius: 50%; background: var(--nv-brand-blue, #2b5bff);
}
.nv-ops-tl-time { font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); }
.nv-ops-tl-actor { font-size: 12.5px; font-weight: 700; color: var(--nv-ink); margin-top: 2px; }
.nv-ops-tl-ev { font-size: 12.5px; color: var(--nv-ink-2); margin-top: 2px; line-height: 1.4; }
.nv-ops-inv-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--nv-line); }
.nv-ops-inv-acts button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-ops-inv-linkcard {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 11px 13px; border-radius: 11px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    font-size: 12.5px; margin-top: 10px;
}
html[data-theme="dark"] .nv-ops-inv-linkcard { background: var(--nv-card-2); }

@media (max-width: 960px) { .nv-ops-inv-grid { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 560px) { .nv-ops-kv { grid-template-columns: minmax(0, 1fr); gap: 3px; } }
</style>

<div class="nv-ops-inv">
    <section class="nv-card" aria-label="Investigate transaction reference">
        <form id="nv-ops-inv-form" novalidate>
            <label for="nv-ops-inv-q" style="display:block;font-size:12.5px;font-weight:600;color:var(--nv-ink-2);margin-bottom:7px">Order ID, transaction ID, provider reference, account, or recipient</label>
            <div class="nv-ops-inv-row">
                <input type="search" id="nv-ops-inv-q" class="nv-ops-inv-input" value="<?= $ivE($ivQuery) ?>" placeholder="e.g. ORD-010294, TXN-904821, or RLD-7741029">
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:42px;padding:0 20px">Investigate</button>
            </div>
        </form>
        <div class="nv-ops-inv-chips">
            <span>Quick lookup:</span>
            <?php foreach (['ORD-010294', 'ORD-010292', 'ORD-010291', 'ORD-010293'] as $sample): ?>
                <button type="button" class="nv-ops-inv-chip" data-inv-chip="<?= $ivE($sample) ?>"><?= $ivE($sample) ?></button>
            <?php endforeach; ?>
        </div>
    </section>

    <div id="nv-ops-inv-out"></div>
</div>

<script>
(() => {
    const data = <?= json_encode($ivPayload, $ivJsonFlags) ?>;
    const form = document.getElementById('nv-ops-inv-form');
    const qInput = document.getElementById('nv-ops-inv-q');
    const out = document.getElementById('nv-ops-inv-out');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function esc(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    function pillCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'delivered' || s === 'completed' || s === 'resolved') return 'is-good';
        if (s === 'unknown' || s === 'timeout' || s === 'failed' || s === 'flagged') return 'is-bad';
        if (s === 'manual' || s === 'reversed' || s === 'refund queued') return 'is-info';
        return 'is-warn';
    }

    function renderDossier(txn) {
        const linkedCodes = (data.codes || []).filter((c) => c.order_id === txn.id);
        const linkedTickets = (data.tickets || []).filter((k) => k.order_id === txn.id);
        const linkedAudit = (data.audit || []).filter((a) => a.target === txn.id);
        const locked = (txn.status === 'Unknown' || txn.status === 'Timeout') && !txn.status_checked;

        const timeline = [].concat(txn.timeline || []).concat(
            linkedAudit.map((a) => ({
                time: a.time_utc,
                actor: a.actor + ' (' + a.role + ')',
                event: a.action + ': ' + a.reason,
            }))
        );

        const wrap = document.createElement('div');
        wrap.className = 'nv-ops-inv-grid';

        // Left column
        const left = document.createElement('div');
        left.style.display = 'flex'; left.style.flexDirection = 'column'; left.style.gap = '16px';

        const card = document.createElement('section');
        card.className = 'nv-card';
        card.innerHTML =
            '<div class="nv-chead" style="padding:0 0 14px;margin-bottom:14px;border-bottom:1px solid var(--nv-line)">' +
                '<div><h2>Order ' + esc(txn.id) + '</h2><small>' + esc(txn.product) + ' &middot; ' + esc(txn.channel) + '</small></div>' +
                '<span class="nv-pill ' + pillCls(txn.status) + '">' + esc(txn.status) + '</span>' +
            '</div>' +
            '<dl class="nv-ops-kv">' +
                '<dt>Transaction ID</dt><dd class="nv-mono">' + esc(txn.txn_id) + '</dd>' +
                '<dt>Provider reference</dt><dd class="nv-mono">' + esc(txn.provider_ref) + '</dd>' +
                '<dt>Account</dt><dd>' + esc(txn.account) + '</dd>' +
                '<dt>Recipient</dt><dd class="nv-mono">' + esc(txn.recipient) + '</dd>' +
                '<dt>Market</dt><dd>' + esc(txn.country_name || txn.country.toUpperCase()) + '</dd>' +
                '<dt>Provider</dt><dd>' + esc(txn.provider) + (txn.latency_ms ? ' (' + esc(txn.latency_ms) + 'ms)' : '') + '</dd>' +
                '<dt>Amount</dt><dd class="nv-mono">' + esc(txn.amount_label) + '</dd>' +
                '<dt>Status check</dt><dd>' + esc(txn.status_checked ? (txn.check_result || 'Verified') : 'Required before retry') + '</dd>' +
                '<dt>Attempts</dt><dd class="nv-mono">' + esc(txn.attempts) + '</dd>' +
                '<dt>Timestamp (UTC)</dt><dd class="nv-mono">' + esc(txn.date_utc) + '</dd>' +
            '</dl>';

        const acts = document.createElement('div');
        acts.className = 'nv-ops-inv-acts';

        if (locked) {
            const chk = document.createElement('button');
            chk.type = 'button'; chk.className = 'nv-pbtn nv-pbtn--add'; chk.style.height = '34px'; chk.style.padding = '0 14px'; chk.style.fontSize = '12.5px';
            chk.textContent = 'Run status check';
            chk.disabled = !data.canRetry;
            chk.addEventListener('click', async () => {
                chk.disabled = true; chk.textContent = 'Checking...';
                const res = window.nvOpsApi
                    ? await window.nvOpsApi.dispatch('fulfilment.check_status', { order_id: txn.id, provider: txn.provider, provider_ref: txn.provider_ref })
                    : { ok: true, mode: 'preview' };
                if (!res || !res.ok) { toast((res && res.error) || 'Check failed.'); chk.disabled = false; chk.textContent = 'Run status check'; return; }
                txn.status_checked = true;
                txn.check_result = 'Confirmed not fulfilled by ' + txn.provider;
                txn.status = 'Failed';
                txn.timeline.push({ time: new Date().toISOString().replace('T', ' ').slice(0, 19) + ' UTC', actor: data.actor, event: 'Status check confirmed failure. Safe retry unlocked.' });
                toast('Status check complete for ' + txn.id + '.');
                renderDossier(txn);
            });
            acts.appendChild(chk);
        } else if (txn.status === 'Failed' || txn.status === 'Pending') {
            const ret = document.createElement('button');
            ret.type = 'button'; ret.className = 'nv-pbtn nv-pbtn--add'; ret.style.height = '34px'; ret.style.padding = '0 14px'; ret.style.fontSize = '12.5px';
            ret.textContent = 'Retry fulfilment';
            ret.disabled = !data.canRetry;
            ret.addEventListener('click', () => {
                window.nvOpsUi.openAuditReasonModal({
                    title: 'Retry ' + txn.id,
                    desc: 'Dispatch retry to ' + txn.provider + ' with audit trail.',
                    confirmLabel: 'Confirm retry',
                    onConfirm: async (reason) => {
                        const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('fulfilment.retry', { order_id: txn.id, reason }) : { ok: true };
                        if (!res || !res.ok) { toast((res && res.error) || 'Retry failed.'); return false; }
                        txn.status = 'Delivered';
                        txn.attempts = (txn.attempts || 0) + 1;
                        txn.timeline.push({ time: new Date().toISOString().replace('T', ' ').slice(0, 19) + ' UTC', actor: data.actor, event: 'Manual retry completed: ' + reason });
                        toast('Retry completed for ' + txn.id + '.');
                        renderDossier(txn);
                        return true;
                    },
                });
            });
            acts.appendChild(ret);
        }

        const cp = document.createElement('button');
        cp.type = 'button'; cp.className = 'nv-pbtn nv-pbtn--ghost'; cp.style.height = '34px'; cp.style.padding = '0 14px'; cp.style.fontSize = '12.5px';
        cp.textContent = 'Copy case summary';
        cp.addEventListener('click', () => {
            const summary = txn.id + ' | ' + txn.txn_id + ' | ' + txn.provider + ' (' + txn.provider_ref + ') | ' + txn.status + ' | ' + txn.amount_label;
            if (window.nvOpsUi) window.nvOpsUi.copy(summary, 'Copied case summary.');
        });
        acts.appendChild(cp);
        card.appendChild(acts);
        left.appendChild(card);

        if (linkedCodes.length || linkedTickets.length) {
            const linkCard = document.createElement('section');
            linkCard.className = 'nv-card';
            let html = '<h2 style="margin:0 0 6px;font-size:15px">Linked records</h2>';
            linkedCodes.forEach((c) => {
                html += '<div class="nv-ops-inv-linkcard"><div><b class="nv-mono">' + esc(c.id) + '</b> &middot; ' + esc(c.brand) + ' (' + esc(c.masked) + ')</div><a href="index.php?page=codes&tab=codes" class="nv-pbtn nv-pbtn--ghost" style="height:28px;padding:0 10px;font-size:11.5px">Open code</a></div>';
            });
            linkedTickets.forEach((k) => {
                html += '<div class="nv-ops-inv-linkcard"><div><b class="nv-mono">' + esc(k.id) + '</b> &middot; ' + esc(k.subject) + '</div><a href="index.php?page=inbox&tab=handover" class="nv-pbtn nv-pbtn--ghost" style="height:28px;padding:0 10px;font-size:11.5px">Open ticket</a></div>';
            });
            linkCard.innerHTML = html;
            left.appendChild(linkCard);
        }

        // Right column: Unified Timeline
        const right = document.createElement('section');
        right.className = 'nv-card';
        let tlHtml = '<div class="nv-chead" style="padding:0 0 12px;margin-bottom:14px;border-bottom:1px solid var(--nv-line)"><div><h2>Event &amp; audit timeline</h2><small>' + timeline.length + ' recorded events</small></div></div><ul class="nv-ops-tl">';
        timeline.forEach((ev) => {
            tlHtml += '<li><div class="nv-ops-tl-time">' + esc(ev.time) + '</div><div class="nv-ops-tl-actor">' + esc(ev.actor) + '</div><div class="nv-ops-tl-ev">' + esc(ev.event) + '</div></li>';
        });
        tlHtml += '</ul>';
        right.innerHTML = tlHtml;

        wrap.appendChild(left);
        wrap.appendChild(right);
        out.innerHTML = '';
        out.appendChild(wrap);
    }

    async function runLookup(raw) {
        const q = String(raw || '').trim();
        if (!out) return;
        if (!q) {
            window.nvOpsUi.renderEmpty(out, 'Search any transaction reference', 'Enter an Order ID, Transaction ID, Provider Reference, or click a quick-lookup chip above.');
            return;
        }
        const liveRoute = window.nvOpsApi && window.nvOpsApi.resolve('investigate.lookup');
        if (liveRoute && liveRoute.live) {
            window.nvOpsUi.renderLoading(out, 'Looking up ' + q + '...');
            const res = await window.nvOpsApi.dispatch('investigate.lookup', {}, { method: 'GET', url: undefined });
            if (!res || !res.ok) {
                window.nvOpsUi.renderError(out, (res && res.error) || 'Lookup failed.', () => runLookup(q));
                return;
            }
            if (res.data && res.data.id) { renderDossier(res.data); return; }
        }
        const needle = q.toLowerCase();
        const hit = (data.txns || []).find((t) =>
            [t.id, t.txn_id, t.provider_ref, t.account, t.recipient].some((f) => String(f || '').toLowerCase().includes(needle))
        );
        if (!hit) {
            window.nvOpsUi.renderEmpty(out, 'No matching order found for "' + q + '"', 'Double-check the Order ID, Transaction ID, or Provider Reference and try again.');
            return;
        }
        renderDossier(hit);
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            runLookup(qInput ? qInput.value : '');
        });
    }
    document.querySelectorAll('[data-inv-chip]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = btn.getAttribute('data-inv-chip') || '';
            if (qInput) qInput.value = val;
            runLookup(val);
        });
    });

    runLookup(data.initialQuery || 'ORD-010294');
})();
</script>
