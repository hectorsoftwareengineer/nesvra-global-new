<?php

declare(strict_types=1);
/**
 * Agent Referral Links & Rewards (app/agent/pages/referrals.php)
 * Dedicated page under Customers & network for shareable links, bonus tiers, and referred accounts.
 */
$refCode = (string) $nvAgentProfile['referral_code'];
$refLink = 'https://nesvra.global/join/' . $refCode;
$refBonusTotal = array_sum(array_column($nvAgentReferrals, 'bonus_usd'));
$refPaidTotal = array_sum(array_column(
    array_filter($nvAgentReferrals, static fn(array $r): bool => $r['status'] === 'Paid'),
    'bonus_usd'
));
$waText = rawurlencode("Join NESVRA with my agent code {$refCode} for fast airtime, data, gift cards, and bills: {$refLink}");
?>

<div class="nv-ov" id="nv-aref-page">
    <!-- Top KPI Strip -->
    <section class="nv-tstats nv-tstats--3" aria-label="Referral summary">
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-blue" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span class="nv-tstat__label">Total referrals</span>
            <span class="nv-tstat__v"><?= count($nvAgentReferrals) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-green" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </span>
            <span class="nv-tstat__label">Bonus earned</span>
            <span class="nv-tstat__v"><?= nv_fmt_local((float) $refBonusTotal) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            </span>
            <span class="nv-tstat__label">Paid out</span>
            <span class="nv-tstat__v"><?= nv_fmt_local((float) $refPaidTotal) ?></span>
        </article>
    </section>

    <!-- Shareable Link + Reward Tiers -->
    <div style="display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr);gap:var(--nv-gap);align-items:stretch" class="nv-aref-grid">
        <section class="nv-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px">
            <div>
                <h2 class="nv-card__title" style="margin:0 0 6px">Share your agent referral link</h2>
                <p class="nv-muted" style="margin:0;font-size:13px;line-height:1.45">Invite walk-in customers or new sub-agents. Bonuses credit straight to your commission balance once they complete their first 5 transactions.</p>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px">
                <div>
                    <label class="nv-field__label" for="nv-aref-url">Referral link</label>
                    <input type="text" id="nv-aref-url" class="nv-input" readonly value="<?= htmlspecialchars($refLink, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="nv-fgrid-2" style="align-items:end">
                    <div>
                        <label class="nv-field__label" for="nv-aref-campaign">Campaign tag (optional)</label>
                        <input type="text" id="nv-aref-campaign" class="nv-input" maxlength="32" placeholder="e.g. ikeja-flyer">
                    </div>
                    <button type="button" class="nv-btn-ghost" id="nv-aref-genlink" style="height:44px;justify-content:center">Generate tracked link</button>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-aref-copylink" style="height:40px;padding:0 16px">Copy referral link</button>
                    <button type="button" class="nv-btn-ghost" id="nv-aref-copycode" style="height:40px;padding:0 14px">Copy code: <?= htmlspecialchars($refCode, ENT_QUOTES, 'UTF-8') ?></button>
                    <a href="https://wa.me/?text=<?= $waText ?>" id="nv-aref-wa" target="_blank" rel="noopener noreferrer" class="nv-btn-ghost" style="height:40px;padding:0 14px">Share via WhatsApp</a>
                </div>
            </div>
        </section>

        <section class="nv-rcg-navy">
            <div class="nv-rcg-navy__top">
                <span class="nv-rcg-navy__tag">REWARD TIERS</span>
                <span class="nv-pill is-good">Gold rate</span>
            </div>
            <div class="nv-rcg-navy__hero">
                <small>Your referral code</small>
                <b style="font-size:24px;letter-spacing:0.04em"><?= htmlspecialchars($refCode, ENT_QUOTES, 'UTF-8') ?></b>
            </div>
            <div class="nv-rcg-navy__dl">
                <div><span>Customer signup bonus</span><b style="color:#0A8F5E">+<?= nv_fmt_local(5.0) ?></b></div>
                <div><span>Sub-agent signup bonus</span><b style="color:#0A8F5E">+<?= nv_fmt_local(25.0) ?></b></div>
                <div><span>Qualification rule</span><b>5 completed orders</b></div>
            </div>
        </section>
    </div>

    <!-- Filterable Referred Accounts Table -->
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Referred accounts</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Track every customer and sub-agent who joined using your link.</p>
            </div>
            <div class="nv-ord-pills" style="padding:0;margin:0;border:0">
                <button type="button" class="nv-mkt-tab is-active" data-aref-type="all">All <span><?= count($nvAgentReferrals) ?></span></button>
                <button type="button" class="nv-mkt-tab" data-aref-type="Sub-agent">Sub-agent</button>
                <button type="button" class="nv-mkt-tab" data-aref-type="Customer">Customer</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Joined</th>
                        <th class="is-num">Orders</th>
                        <th class="is-num">Bonus</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvAgentReferrals as $rf): ?>
                        <tr data-aref-row data-type="<?= htmlspecialchars($rf['type'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Name">
                                <strong><?= htmlspecialchars($rf['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($rf['id'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Type"><span class="nv-pill <?= $rf['type'] === 'Sub-agent' ? 'is-info' : 'is-warn' ?>"><?= htmlspecialchars($rf['type'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Joined"><span class="nv-muted"><?= htmlspecialchars($rf['date'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Orders" class="is-num"><?= (int) $rf['orders'] ?></td>
                            <td data-label="Bonus" class="is-num"><strong style="color:#0A8F5E">+<?= nv_fmt_local((float) $rf['bonus_usd']) ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $rf['status'] === 'Paid' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($rf['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
@media (max-width: 920px) { .nv-aref-grid { grid-template-columns: minmax(0, 1fr) !important; } }
</style>

<script>
(() => {
    const baseRefLink = <?= json_encode($refLink, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?>;
    const refCode = <?= json_encode($refCode, JSON_HEX_TAG) ?>;
    const urlInput = document.getElementById('nv-aref-url');
    const campInput = document.getElementById('nv-aref-campaign');
    const waAnchor = document.getElementById('nv-aref-wa');
    let currentRefLink = baseRefLink;

    function dispatchLinkEvent(action, campaign) {
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('referrals.create_link', {
                action,
                code: refCode,
                campaign: campaign || 'default',
                url: currentRefLink,
            }).catch(() => {});
        }
    }

    document.getElementById('nv-aref-genlink').addEventListener('click', () => {
        const raw = (campInput.value || '').trim().toLowerCase().replace(/[^a-z0-9-_]+/g, '-').replace(/^-+|-+$/g, '');
        currentRefLink = raw ? `${baseRefLink}?src=${encodeURIComponent(raw)}` : baseRefLink;
        urlInput.value = currentRefLink;
        if (waAnchor) {
            const msg = `Join NESVRA with my agent code ${refCode} for fast airtime, data, gift cards, and bills: ${currentRefLink}`;
            waAnchor.href = `https://wa.me/?text=${encodeURIComponent(msg)}`;
        }
        dispatchLinkEvent('generate', raw);
        if (window.nvToast) window.nvToast(raw ? `Tracked link ready for "${raw}".` : 'Reset to default referral link.');
    });

    document.getElementById('nv-aref-copylink').addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(currentRefLink).catch(() => {});
        dispatchLinkEvent('copy_link', (campInput.value || '').trim());
        if (window.nvToast) window.nvToast('Referral link copied to clipboard.');
    });
    document.getElementById('nv-aref-copycode').addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(refCode).catch(() => {});
        dispatchLinkEvent('copy_code', (campInput.value || '').trim());
        if (window.nvToast) window.nvToast(`Copied code ${refCode}.`);
    });

    document.querySelectorAll('[data-aref-type]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.dataset.arefType;
            document.querySelectorAll('[data-aref-type]').forEach((b) => b.classList.toggle('is-active', b === btn));
            document.querySelectorAll('[data-aref-row]').forEach((r) => {
                r.style.display = (t === 'all' || r.dataset.type === t) ? '' : 'none';
            });
        });
    });
})();
</script>
