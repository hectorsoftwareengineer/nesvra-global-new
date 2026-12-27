<?php

declare(strict_types=1);
/**
 * Agent Commission Payouts (app/agent/pages/payouts.php)
 * Consolidates 3 demo pages into tabs:
 * - Payout history (with global Receipt viewer)
 * - Request payout (beneficiary, amount, narration, 4-6 digit PIN, dual approval notice)
 * - Payout methods (+ Add payout method modal #nv-apay-add-modal)
 */
$defaultTab = 'history';
if ($requestedSlug === 'payouts/new') $defaultTab = 'new';
elseif ($requestedSlug === 'payouts/methods') $defaultTab = 'methods';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['history', 'new', 'methods'], true) ? $rawTab : $defaultTab;

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$stCls = static fn(string $s): string => match ($s) {
    'Paid'              => 'is-good',
    'Awaiting approval', 'Processing' => 'is-warn',
    default             => 'is-bad',
};
?>

<div class="nv-ov" id="nv-apay-page">
    <nav class="nv-tabs" role="tablist" aria-label="Payout sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-apay-tab="history" role="tab">Payout history <span class="nv-tabs__badge" id="nv-apay-hcnt"><?= count($nvAgentPayouts) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'new' ? ' is-active' : '' ?>" data-apay-tab="new" role="tab">Request payout</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'methods' ? ' is-active' : '' ?>" data-apay-tab="methods" role="tab">Payout methods <span class="nv-tabs__badge" id="nv-apay-mcnt"><?= count($nvAgentPayoutMethods) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: History -->
    <div data-apay-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Payout history</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Commission withdrawals to your verified bank and mobile money accounts.</p></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-apay-go="new" style="height:38px;padding:0 16px">+ Request payout</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Payout</th><th>Beneficiary</th><th>Approvals</th><th class="is-num">Amount</th><th>Status</th><th class="is-num">Receipt</th></tr></thead>
                    <tbody id="nv-apay-hbody">
                        <?php foreach ($nvAgentPayouts as $p):
                            $native = nv_fmt_money((float) $p['amount'], $p['cur']);
                            $eq = nv_fmt_local((float) $p['usd']);
                        ?>
                            <tr>
                                <td data-label="Payout"><strong><?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($p['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Beneficiary"><?= htmlspecialchars($p['method'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Approvals"><span class="nv-muted"><?= htmlspecialchars($p['approvals'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Amount" class="is-num"><strong><?= htmlspecialchars($native, ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11px"><?= htmlspecialchars($eq, ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Status"><span class="nv-pill <?= $stCls($p['status']) ?>"><?= htmlspecialchars($p['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Receipt" class="is-num">
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($p['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($p['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="Commission Payout"
                                        data-rcp-method="<?= htmlspecialchars($p['method'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($native, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvAgentProfile['name'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 2: Request Payout -->
    <div data-apay-panel="new"<?= $activeTab === 'new' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Request commission payout</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Available to withdraw: <strong><?= nv_fmt_local((float) $nvAgentProfile['comm_avail_usd']) ?></strong>. Payouts above <?= nv_fmt_local(1000.0) ?> require dual approval.</p>
                <form id="nv-apay-form" style="display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="nv-field__label">Verified beneficiary account</label>
                        <select id="nv-apay-ben" class="nv-input">
                            <?php foreach ($nvAgentPayoutMethods as $pm): ?>
                                <option value="<?= htmlspecialchars($pm['label'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($pm['label'] . ' (' . $pm['bank'] . ' · ' . $pm['cur'] . ')', ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="nv-fgrid-2">
                        <div><label class="nv-field__label">Amount (USD base)</label><input type="number" id="nv-apay-amt" class="nv-input" min="10" step="0.01" value="120" required></div>
                        <div><label class="nv-field__label">Transaction PIN (4-6 digits)</label><input type="password" id="nv-apay-pin" class="nv-input" pattern="[0-9]{4,6}" placeholder="••••" required></div>
                    </div>
                    <div><label class="nv-field__label">Narration (optional)</label><input type="text" id="nv-apay-note" class="nv-input" maxlength="60" placeholder="November commission withdrawal"></div>
                </form>
            </section>
            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top"><span class="nv-rcg-navy__tag">PAYOUT SUMMARY</span><span class="nv-pill is-good" id="nv-apay-aptag">Auto-approved</span></div>
                <div class="nv-rcg-navy__hero"><small>You receive</small><b id="nv-apay-out"><?= nv_fmt_local(118.50) ?></b></div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Requested</span><b id="nv-apay-req"><?= nv_fmt_local(120.00) ?></b></div>
                    <div><span>Processing fee</span><b id="nv-apay-fee"><?= nv_fmt_local(1.50) ?></b></div>
                    <div><span>Approval rule</span><b id="nv-apay-rule">Single PIN</b></div>
                </div>
                <button type="submit" form="nv-apay-form" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Submit payout request</button>
            </section>
        </div>
    </div>

    <!-- Tab 3: Payout Methods -->
    <div data-apay-panel="methods"<?= $activeTab === 'methods' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Verified payout methods</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Bank accounts and mobile money wallets approved for withdrawals.</p></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-apay-addopen" style="height:38px;padding:0 16px">+ Add method</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Account label</th><th>Bank / Provider</th><th>Currency</th><th>Status</th></tr></thead>
                    <tbody id="nv-apay-mbody">
                        <?php foreach ($nvAgentPayoutMethods as $pm): ?>
                            <tr>
                                <td data-label="Account label"><strong><?= htmlspecialchars($pm['label'], ENT_QUOTES, 'UTF-8') ?></strong><?= $pm['is_default'] ? ' <span class="nv-pill is-info" style="margin-left:6px">Default</span>' : '' ?></td>
                                <td data-label="Bank / Provider"><?= htmlspecialchars($pm['bank'] . ' ' . $pm['account'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Currency"><strong><?= htmlspecialchars($pm['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($pm['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Add Payout Method Modal -->
<div class="nv-modal" id="nv-apay-add-modal" hidden>
    <div class="nv-modal__backdrop" data-apay-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-apay-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Add payout method</h3>
        <form id="nv-apay-addform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Bank / Mobile money provider</label><input type="text" id="nv-apay-pbank" class="nv-input" required placeholder="e.g. Zenith Bank"></div>
            <div><label class="nv-field__label">Account / Wallet number</label><input type="text" id="nv-apay-pacct" class="nv-input" required placeholder="0012345678"></div>
            <div><label class="nv-field__label">Currency</label><select id="nv-apay-pcur" class="nv-input"><option>NGN</option><option>USD</option><option>GHS</option><option>KES</option></select></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Verify &amp; save</button>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    const tabs = Array.from(document.querySelectorAll('[data-apay-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-apay-panel]'));
    const line = document.querySelector('#nv-apay-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-apay-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    function go(k) {
        tabs.forEach((x) => { const on = x.dataset.apayTab === k; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.apayPanel !== k; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => go(t.dataset.apayTab)));
    document.querySelectorAll('[data-apay-go]').forEach((b) => b.addEventListener('click', () => go(b.dataset.apayGo)));

    const amtEl = document.getElementById('nv-apay-amt');
    function syncPay() {
        const amt = Math.max(0, parseFloat(amtEl.value) || 0), fee = amt > 1000 ? 2.5 : 1.5, dual = amt > 1000;
        document.getElementById('nv-apay-req').textContent = fmtLocal(amt);
        document.getElementById('nv-apay-fee').textContent = fmtLocal(fee);
        document.getElementById('nv-apay-out').textContent = fmtLocal(Math.max(0, amt - fee));
        document.getElementById('nv-apay-aptag').textContent = dual ? 'Dual approval' : 'Auto-approved';
        document.getElementById('nv-apay-rule').textContent = dual ? '2nd approver required' : 'Single PIN';
    }
    amtEl.addEventListener('input', syncPay); syncPay();

    document.getElementById('nv-apay-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const amt = Math.max(10, parseFloat(amtEl.value) || 0);
        const ben = document.getElementById('nv-apay-ben').value;
        const dual = amt > 1000;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Payout"><strong>PAY-NEW</strong><div class="nv-muted" style="font-size:11.5px">Just now</div></td><td data-label="Beneficiary">${ben}</td><td data-label="Approvals"><span class="nv-muted">${dual ? '1 of 2' : 'Not required'}</span></td><td data-label="Amount" class="is-num"><strong>${fmtLocal(amt)}</strong></td><td data-label="Status"><span class="nv-pill is-warn">${dual ? 'Awaiting approval' : 'Processing'}</span></td><td data-label="Receipt" class="is-num"><span class="nv-muted">Pending</span></td>`;
        document.getElementById('nv-apay-hbody').prepend(tr);
        document.getElementById('nv-apay-hcnt').textContent = String(document.querySelectorAll('#nv-apay-hbody tr').length);
        go('history');
        if (window.nvToast) window.nvToast(`Payout request of ${fmtLocal(amt)} submitted.`);
    });

    const am = document.getElementById('nv-apay-add-modal');
    document.getElementById('nv-apay-addopen').addEventListener('click', () => { am.hidden = false; });
    document.querySelectorAll('[data-apay-close]').forEach((el) => el.addEventListener('click', () => { am.hidden = true; }));
    document.getElementById('nv-apay-addform').addEventListener('submit', (e) => {
        e.preventDefault();
        const bank = document.getElementById('nv-apay-pbank').value.trim();
        const acct = document.getElementById('nv-apay-pacct').value.trim().slice(-4);
        const cur = document.getElementById('nv-apay-pcur').value;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Account label"><strong>${bank} ending ${acct}</strong></td><td data-label="Bank / Provider">${bank} •••• ${acct}</td><td data-label="Currency"><strong>${cur}</strong></td><td data-label="Status"><span class="nv-pill is-warn">Verifying</span></td>`;
        document.getElementById('nv-apay-mbody').prepend(tr);
        document.getElementById('nv-apay-mcnt').textContent = String(document.querySelectorAll('#nv-apay-mbody tr').length);
        am.hidden = true;
        if (window.nvToast) window.nvToast(`Added ${bank} ending ${acct} for verification.`);
    });
})();
</script>
