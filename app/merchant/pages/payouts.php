<?php

declare(strict_types=1);
/**
 * Merchant Payouts & Approvals (app/merchant/pages/payouts.php)
 * - 4 Tostra .nv-tabs: Payout history | New payout | Approvals | Beneficiaries
 * - Dual-control notice above $1,000 USD equiv., interactive Approve/Reject queue, Add Beneficiary modal
 */

$tabParam = $_GET['tab'] ?? 'history';
$activeTab = in_array($tabParam, ['history', 'new', 'approvals', 'beneficiaries'], true) ? $tabParam : 'history';

$pendingApprovals = array_values(array_filter($nvMerchantPayouts, static fn($p) => $p['status'] === 'Pending approval'));
$statusCls = static fn(string $s): string => match ($s) {
    'Completed', 'Verified' => 'is-good',
    'Pending approval'      => 'is-warn',
    'Processing'            => 'is-info',
    default                 => 'is-bad',
};
?>
<div class="nv-ov" id="nv-mpay-page">

    <nav class="nv-tabs" role="tablist" aria-label="Payouts and approvals sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-mpay-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">
            Payout history <span class="nv-tabs__badge"><?= count($nvMerchantPayouts) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'new' ? ' is-active' : '' ?>" data-mpay-tab="new" role="tab" aria-selected="<?= $activeTab === 'new' ? 'true' : 'false' ?>">
            New payout
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'approvals' ? ' is-active' : '' ?>" data-mpay-tab="approvals" role="tab" aria-selected="<?= $activeTab === 'approvals' ? 'true' : 'false' ?>">
            Approvals <span class="nv-tabs__badge" id="nv-mpay-appbadge"><?= count($pendingApprovals) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'beneficiaries' ? ' is-active' : '' ?>" data-mpay-tab="beneficiaries" role="tab" aria-selected="<?= $activeTab === 'beneficiaries' ? 'true' : 'false' ?>">
            Beneficiaries <span class="nv-tabs__badge"><?= count($nvMerchantBeneficiaries) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Payout history -->
    <section class="nv-card nv-card--flush" data-mpay-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mpay-q" placeholder="Search payout ID, beneficiary or bank..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-pbtn nv-pbtn--add" data-mpay-go="new" style="height:38px;padding:0 16px">+ New payout</button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Payout status filter">
            <?php foreach (['all' => 'All', 'completed' => 'Completed', 'pending approval' => 'Pending approval', 'processing' => 'Processing', 'rejected' => 'Rejected'] as $k => $lbl):
                $cnt = $k === 'all' ? count($nvMerchantPayouts) : count(array_filter($nvMerchantPayouts, static fn($p) => strtolower($p['status']) === $k));
            ?>
                <button type="button" class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>" data-mpay-status="<?= $k ?>" role="tab" aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mpay-table">
                <thead>
                    <tr>
                        <th>Payout &amp; Beneficiary</th>
                        <th>Destination</th>
                        <th class="is-num">Amount</th>
                        <th>Approver</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantPayouts as $p):
                        $amtStr = nv_fmt_money((float) $p['amount'], $p['cur']);
                        $searchStr = strtolower($p['id'] . ' ' . $p['beneficiary'] . ' ' . $p['bank'] . ' ' . $p['cur']);
                    ?>
                        <tr data-status="<?= htmlspecialchars(strtolower($p['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Payout">
                                <strong><?= htmlspecialchars($p['beneficiary'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($p['id'] . ' · ' . $p['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Destination"><span class="nv-muted"><?= htmlspecialchars($p['bank'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Amount" class="is-num">
                                <strong><?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($p['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $p['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Approver"><span class="nv-muted"><?= htmlspecialchars($p['approver'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($p['status']) ?>"><?= htmlspecialchars($p['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <?php if ($p['status'] === 'Completed'): ?>
                                    <button type="button"
                                        class="nv-rcp-btn"
                                        data-rcp-open
                                        data-rcp-id="<?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-ref="<?= htmlspecialchars($p['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-date="<?= htmlspecialchars($p['date'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-item="<?= htmlspecialchars('Payout to ' . $p['beneficiary'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-method="<?= htmlspecialchars($p['bank'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-total="<?= htmlspecialchars($amtStr, ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-fee="<?= htmlspecialchars(nv_fmt_money((float) $p['fee'], $p['cur']), ENT_QUOTES, 'UTF-8') ?>"
                                        data-rcp-billed="<?= htmlspecialchars($nvMerchantProfile['legal'], ENT_QUOTES, 'UTF-8') ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                        View receipt
                                    </button>
                                <?php else: ?>
                                    <span class="nv-muted" style="font-size:12px"><?= htmlspecialchars($p['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: New payout -->
    <div data-mpay-panel="new"<?= $activeTab === 'new' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Initiate merchant payout</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Withdraw funds from any currency wallet directly to a verified bank or mobile money beneficiary.</p>

                <form id="nv-mpay-nform" style="display:flex;flex-direction:column;gap:14px">
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-mpay-src">Source wallet</label>
                            <select id="nv-mpay-src" class="nv-input">
                                <?php foreach ($nvMerchantWallets as $w): ?>
                                    <option value="<?= htmlspecialchars($w['code'], ENT_QUOTES, 'UTF-8') ?>" data-rate="<?= (float) $w['rate'] ?>" data-sym="<?= htmlspecialchars($w['symbol'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($w['code'] . ' (' . nv_fmt_money((float) $w['amount'], $w['code']) . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-mpay-ben">Destination beneficiary</label>
                            <select id="nv-mpay-ben" class="nv-input">
                                <?php foreach ($nvMerchantBeneficiaries as $b): ?>
                                    <option value="<?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($b['cur'] . ' · ' . $b['name'] . ' (' . $b['account'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-mpay-amt">Amount</label>
                            <input type="number" id="nv-mpay-amt" class="nv-input" min="10" step="0.01" value="1250.00" required>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-mpay-pin">Transaction PIN</label>
                            <input type="password" id="nv-mpay-pin" class="nv-input" inputmode="numeric" maxlength="6" placeholder="4-6 digit PIN" required>
                        </div>
                    </div>

                    <div id="nv-mpay-dual" style="padding:12px 14px;border-radius:12px;background:rgba(255,138,0,0.10);border:1px solid rgba(255,138,0,0.28);font-size:12.5px;color:#9A4C00">
                        <strong>Dual-control required:</strong> Payouts above $1,000 USD equivalent route to the Approvals tab for second-signer confirmation.
                    </div>
                </form>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">PAYOUT SUMMARY</span>
                    <span class="nv-pill is-info" id="nv-mpay-route">Dual-control</span>
                </div>
                <div class="nv-rcg-navy__hero">
                    <small>Net payout amount</small>
                    <b id="nv-mpay-p-net">$1,249.50</b>
                </div>
                <div class="nv-rcg-navy__dl">
                    <div><span>Gross debit</span><b id="nv-mpay-p-amt">$1,250.00</b></div>
                    <div><span>Rail fee</span><b id="nv-mpay-p-fee">$0.50</b></div>
                    <div><span>USD equivalent</span><b id="nv-mpay-p-usd">$1,250.00</b></div>
                </div>
                <button type="submit" form="nv-mpay-nform" class="nv-pbtn nv-pbtn--add" style="width:100%;height:42px;justify-content:center">Submit payout</button>
            </section>
        </div>
    </div>

    <!-- Tab 3: Maker-checker approvals -->
    <section class="nv-card nv-card--flush" data-mpay-panel="approvals"<?= $activeTab === 'approvals' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Maker-checker payout approvals</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">High-value payouts (&gt;$1,000 USD equiv.) awaiting Finance or Owner sign-off.</p>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mpay-apptable">
                <thead>
                    <tr>
                        <th>Payout &amp; Beneficiary</th>
                        <th>Destination</th>
                        <th class="is-num">Amount</th>
                        <th>Status</th>
                        <th class="is-num">Decision</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingApprovals as $ap): ?>
                        <tr>
                            <td data-label="Payout">
                                <strong><?= htmlspecialchars($ap['beneficiary'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($ap['id'] . ' · ' . $ap['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Destination"><span class="nv-muted"><?= htmlspecialchars($ap['bank'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Amount" class="is-num"><strong><?= nv_fmt_money((float) $ap['amount'], $ap['cur']) ?></strong></td>
                            <td data-label="Status"><span class="nv-pill is-warn nv-mpay-apill">Pending approval</span></td>
                            <td data-label="Decision" class="is-num">
                                <div style="display:inline-flex;gap:6px;justify-content:flex-end">
                                    <button type="button" class="nv-pbtn nv-pbtn--add nv-mpay-approve" data-id="<?= htmlspecialchars($ap['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">Approve</button>
                                    <button type="button" class="nv-btn-ghost nv-mpay-reject" data-id="<?= htmlspecialchars($ap['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 12px;font-size:12px">Reject</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 4: Beneficiaries -->
    <section class="nv-card nv-card--flush" data-mpay-panel="beneficiaries"<?= $activeTab === 'beneficiaries' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Verified payout beneficiaries</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Bank accounts and mobile money wallets cleared for Merchant settlements.</p>
            </div>
            <button type="button" id="nv-mpay-addben" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Add beneficiary</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Label &amp; Bank</th>
                        <th>Account</th>
                        <th>Currency</th>
                        <th>Payout rail</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantBeneficiaries as $b): ?>
                        <tr>
                            <td data-label="Beneficiary">
                                <strong><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($b['bank'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Account"><code><?= htmlspecialchars($b['account'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td data-label="Currency"><strong><?= htmlspecialchars($b['cur'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Rail"><span class="nv-muted"><?= htmlspecialchars($b['rail'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Add Beneficiary Modal -->
<div class="nv-modal" id="nv-mpay-bmodal" hidden>
    <div class="nv-modal__backdrop" data-mpay-bclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mpay-bmtitle" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close modal" data-mpay-bclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat">Payout destination</span>
        <h3 class="nv-modal__title" id="nv-mpay-bmtitle">Add beneficiary</h3>
        <form id="nv-mpay-bform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-mpay-bname">Account label</label>
                <input type="text" id="nv-mpay-bname" class="nv-input" placeholder="e.g. Zenith Corporate NGN" required>
            </div>
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-mpay-bbank">Bank / Provider</label>
                    <input type="text" id="nv-mpay-bbank" class="nv-input" placeholder="Zenith Bank" required>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-mpay-bcur">Currency</label>
                    <select id="nv-mpay-bcur" class="nv-input">
                        <option>NGN</option><option>USD</option><option>EUR</option><option>GBP</option><option>GHS</option><option>KES</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="nv-field__label" for="nv-mpay-bacc">Account number / IBAN / MoMo</label>
                <input type="text" id="nv-mpay-bacc" class="nv-input" placeholder="1012345678" required>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-mpay-bclose>Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Verify &amp; save</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mpay-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mpay-panel]'));
    const line = document.querySelector('#nv-mpay-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mpay-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.mpayTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.mpayPanel !== target; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.mpayTab)));
    document.querySelectorAll('[data-mpay-go]').forEach((b) => {
        b.addEventListener('click', () => switchTab(b.dataset.mpayGo));
    });

    // History filter
    const qEl = document.getElementById('nv-mpay-q');
    const pills = Array.from(document.querySelectorAll('[data-mpay-status]'));
    const rows = Array.from(document.querySelectorAll('#nv-mpay-table tbody tr'));
    let curSt = 'all';
    function applyFilter() {
        const q = (qEl.value || '').trim().toLowerCase();
        rows.forEach((tr) => {
            tr.hidden = !((curSt === 'all' || tr.dataset.status === curSt) && (!q || (tr.dataset.search || '').includes(q)));
        });
    }
    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active'); p.setAttribute('aria-selected', 'true');
            curSt = p.dataset.mpayStatus; applyFilter();
        });
    });
    qEl.addEventListener('input', applyFilter);

    // New payout live summary
    const srcEl = document.getElementById('nv-mpay-src');
    const amtEl = document.getElementById('nv-mpay-amt');
    function syncPayout() {
        const opt = srcEl.options[srcEl.selectedIndex];
        const sym = opt.dataset.sym || '$';
        const rate = parseFloat(opt.dataset.rate || '1') || 1;
        const amt = Math.max(0, parseFloat(amtEl.value) || 0);
        const fee = opt.value === 'NGN' ? 50 : 0.5;
        const net = Math.max(0, amt - fee);
        const usdEq = amt / rate;
        document.getElementById('nv-mpay-p-amt').textContent = sym + amt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('nv-mpay-p-fee').textContent = sym + fee.toFixed(2);
        document.getElementById('nv-mpay-p-net').textContent = sym + net.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('nv-mpay-p-usd').textContent = '$' + usdEq.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const dual = usdEq > 1000;
        document.getElementById('nv-mpay-dual').hidden = !dual;
        document.getElementById('nv-mpay-route').textContent = dual ? 'Dual-control' : 'Single-signer';
    }
    [srcEl, amtEl].forEach((el) => el.addEventListener('input', syncPayout));
    syncPayout();

    document.getElementById('nv-mpay-nform').addEventListener('submit', (e) => {
        e.preventDefault();
        if (typeof window.nvToast === 'function') window.nvToast('Payout submitted successfully.');
        e.target.reset();
        syncPayout();
        switchTab('history');
    });

    // Approvals queue
    const appBadge = document.getElementById('nv-mpay-appbadge');
    function handleDecision(btn, approved) {
        const tr = btn.closest('tr');
        const pill = tr.querySelector('.nv-mpay-apill');
        pill.textContent = approved ? 'Approved' : 'Rejected';
        pill.className = 'nv-pill ' + (approved ? 'is-good' : 'is-bad');
        btn.parentElement.innerHTML = `<span class="nv-muted" style="font-size:12px">${approved ? 'Signed off' : 'Declined'}</span>`;
        const cur = Math.max(0, (parseInt(appBadge.textContent, 10) || 0) - 1);
        appBadge.textContent = String(cur);
        if (typeof window.nvToast === 'function') window.nvToast(`Payout ${btn.dataset.id} ${approved ? 'approved' : 'rejected'}.`);
    }
    document.querySelectorAll('.nv-mpay-approve').forEach((b) => b.addEventListener('click', () => handleDecision(b, true)));
    document.querySelectorAll('.nv-mpay-reject').forEach((b) => b.addEventListener('click', () => handleDecision(b, false)));

    // Add beneficiary modal
    const bModal = document.getElementById('nv-mpay-bmodal');
    document.getElementById('nv-mpay-addben').addEventListener('click', () => { bModal.hidden = false; });
    document.querySelectorAll('[data-mpay-bclose]').forEach((el) => el.addEventListener('click', () => { bModal.hidden = true; }));
    document.getElementById('nv-mpay-bform').addEventListener('submit', (e) => {
        e.preventDefault();
        bModal.hidden = true;
        e.target.reset();
        if (typeof window.nvToast === 'function') window.nvToast('Beneficiary verified and saved.');
    });
})();
</script>
