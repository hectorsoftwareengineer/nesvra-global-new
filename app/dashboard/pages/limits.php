<?php

declare(strict_types=1);
/**
 * Spending Limits (app/dashboard/pages/limits.php)
 * Combined multi-currency tier and limits overview (measured in USD equivalent)
 * for Level 1 Verified customer account, organized into Tostra underline tabs: My limits | Compare tiers.
 */

$isConverted  = ($nvActiveCur !== 'USD');
$activeLimTab = (($_GET['tab'] ?? '') === 'tiers') ? 'tiers' : 'limits';

$nvLimits = [
    ['label' => 'Daily spend',        'desc' => 'Purchases across gift cards, eSIMs and bills', 'used' => 120.00, 'cap' => 500.00,  'reset' => 'Resets daily at 00:00 UTC'],
    ['label' => 'Monthly spend',      'desc' => 'Combined purchases and wallet activity',       'used' => 500.00, 'cap' => 1000.00, 'reset' => 'Resets Dec 01, 2026'],
    ['label' => 'Single transfer',    'desc' => 'Maximum per peer or bank transfer',            'used' => 40.00,  'cap' => 250.00,  'reset' => 'Per transaction limit'],
    ['label' => 'Daily withdrawal',   'desc' => 'Bank and mobile money payouts',                'used' => 60.00,  'cap' => 300.00,  'reset' => 'Resets daily at 00:00 UTC'],
    ['label' => 'Virtual card spend', 'desc' => 'Online checkout via virtual USD card',         'used' => 180.00, 'cap' => 500.00,  'reset' => 'Resets Dec 01, 2026'],
];

$nvTierRows = [
    ['metric' => 'Daily spend',        'l0' => '$100',   'l1' => '$500',     'l2' => '$2,500'],
    ['metric' => 'Monthly spend',      'l0' => '$250',   'l1' => '$1,000',   'l2' => '$10,000'],
    ['metric' => 'Single transfer',    'l0' => '$50',    'l1' => '$250',     'l2' => '$2,000'],
    ['metric' => 'Daily withdrawal',   'l0' => 'Locked', 'l1' => '$300',     'l2' => '$2,000'],
    ['metric' => 'Virtual card spend', 'l0' => 'Locked', 'l1' => '$500',     'l2' => '$5,000'],
    ['metric' => 'Priority support',   'l0' => 'No',     'l1' => 'Standard', 'l2' => 'Yes'],
];
?>

<style>
.nv-lim-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-lim-head__left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.nv-lim-shield {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    background: var(--nv-good-soft);
    color: var(--nv-good);
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.nv-lim-head h2 {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    display: flex;
    align-items: center;
    gap: 9px;
    flex-wrap: wrap;
}
.nv-lim-head p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}
.nv-lim-rows {
    display: flex;
    flex-direction: column;
}
.nv-lim-row {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(240px, 1fr);
    align-items: center;
    gap: 24px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-lim-row:last-child {
    border-bottom: 0;
}
.nv-lim-row__info {
    min-width: 0;
}
.nv-lim-row__info b {
    display: block;
    font-size: 14.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-lim-row__info small {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}
.nv-lim-row__reset {
    display: inline-block;
    margin-top: 4px;
    font-size: 11.5px;
    color: var(--nv-muted);
    font-weight: 500;
}
.nv-lim-row__meter {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.nv-lim-row__val {
    display: flex;
    align-items: baseline;
    justify-content: flex-end;
    gap: 4px;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.nv-lim-row__val b {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-lim-row__val span {
    font-size: 12.5px;
    color: var(--nv-muted);
    font-weight: 500;
}
.nv-lim-bar {
    height: 6px;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}
.nv-lim-bar i {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: var(--nv-accent);
}
.nv-lim-bar.is-ok i { background: var(--nv-good); }
.nv-lim-row__meta {
    text-align: right;
    font-size: 12px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-lim-row__meta b {
    color: var(--nv-ink-2);
    font-weight: 600;
}
.nv-tier-table th.is-current,
.nv-tier-table td.is-current {
    background: var(--nv-accent-soft);
}
.nv-tier-head {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.nv-tier-head b {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-tier-head small {
    font-size: 11.5px;
    font-weight: 500;
    color: var(--nv-muted);
    text-transform: none;
    letter-spacing: 0;
}
@media (max-width: 720px) {
    .nv-lim-row {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .nv-lim-row__val,
    .nv-lim-row__meta {
        justify-content: flex-start;
        text-align: left;
    }
}
</style>

<div class="nv-ov" id="nv-limits-page">

    <!-- Tostra Underline Tabs: My limits | Compare tiers -->
    <div class="nv-tabs" role="tablist" aria-label="Account limit sections">
        <button type="button" data-lim-tab="limits" role="tab" aria-selected="<?= $activeLimTab === 'limits' ? 'true' : 'false' ?>">
            My limits
        </button>
        <button type="button" data-lim-tab="tiers" role="tab" aria-selected="<?= $activeLimTab === 'tiers' ? 'true' : 'false' ?>">
            Compare tiers
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Unified Tier Status + Single-Row Limits Card -->
    <div id="nv-lim-panel-limits" role="tabpanel"<?= $activeLimTab === 'limits' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush" aria-label="Current tier and spending limits">
            <div class="nv-lim-head">
                <div class="nv-lim-head__left">
                    <span class="nv-lim-shield" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <h2>
                            Level 1 Verified
                            <span class="nv-pill is-good">Current tier</span>
                        </h2>
                        <p>Email and phone verified. All limits below apply to your single-USD wallet and reset automatically.</p>
                    </div>
                </div>
                <a href="index.php?page=verify" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px;white-space:nowrap">
                    Upgrade to Level 2
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <div class="nv-lim-rows">
                <?php foreach ($nvLimits as $lim):
                    $pct = (int) round(($lim['used'] / $lim['cap']) * 100);
                    $rem = max(0, $lim['cap'] - $lim['used']);
                ?>
                    <article class="nv-lim-row">
                        <div class="nv-lim-row__info">
                            <b><?= htmlspecialchars($lim['label'], ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars($lim['desc'], ENT_QUOTES, 'UTF-8') ?></small>
                            <span class="nv-lim-row__reset"><?= htmlspecialchars($lim['reset'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="nv-lim-row__meter">
                            <div class="nv-lim-row__val">
                                <b>$<?= number_format($lim['used'], 0) ?></b>
                                <span>/ $<?= number_format($lim['cap'], 0) ?></span>
                            </div>
                            <div class="nv-lim-bar<?= $pct <= 25 ? ' is-ok' : '' ?>" role="progressbar" aria-label="<?= htmlspecialchars($lim['label'], ENT_QUOTES, 'UTF-8') ?>" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                                <i style="width:<?= $pct ?>%"></i>
                            </div>
                            <div class="nv-lim-row__meta">
                                <b><?= $pct ?>%</b> used &middot; $<?= number_format($rem, 0) ?> left
                                <?php if ($isConverted): ?> (&approx; <?= nv_fmt_local($rem) ?>)<?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Combined limits apply across all currency wallets (measured in USD equivalent). Need custom limits? Contact support.
        </p>
    </div>

    <!-- Tab 2: Tier Comparison Table -->
    <div id="nv-lim-panel-tiers" role="tabpanel"<?= $activeLimTab === 'tiers' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush" aria-label="Tier comparison">
            <div class="nv-tablehead" style="flex-wrap:wrap;gap:12px">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Tier comparison</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Compare spending, transfer and withdrawal limits across verification levels (USD)</small>
                </div>
                <a href="index.php?page=verify" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 15px;font-size:12.5px;white-space:nowrap">
                    Upgrade to Level 2
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-tier-table">
                    <thead>
                        <tr>
                            <th>Limit or feature</th>
                            <th>
                                <div class="nv-tier-head">
                                    <b>Level 0 Unverified</b>
                                    <small>Email sign-up only</small>
                                </div>
                            </th>
                            <th class="is-current">
                                <div class="nv-tier-head">
                                    <b style="display:inline-flex;align-items:center;gap:6px;flex-wrap:wrap">
                                        Level 1 Verified
                                        <span class="nv-pill is-good" style="height:20px;font-size:10.5px;padding:0 8px">Current</span>
                                    </b>
                                    <small>Email and phone verified</small>
                                </div>
                            </th>
                            <th>
                                <div class="nv-tier-head">
                                    <b>Level 2 Enhanced</b>
                                    <small>Identity document and selfie</small>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvTierRows as $row): ?>
                            <tr>
                                <td><b style="font-weight:600;color:var(--nv-ink)"><?= htmlspecialchars($row['metric'], ENT_QUOTES, 'UTF-8') ?></b></td>
                                <td style="color:var(--nv-muted)"><?= htmlspecialchars($row['l0'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="is-current"><b style="font-weight:600;color:var(--nv-ink)"><?= htmlspecialchars($row['l1'], ENT_QUOTES, 'UTF-8') ?></b></td>
                                <td><b style="font-weight:600;color:var(--nv-good)"><?= htmlspecialchars($row['l2'], ENT_QUOTES, 'UTF-8') ?></b></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <p class="nv-ord-spent-line" style="margin-top:14px">
            Submit a government-issued ID and quick selfie check to unlock Level 2 limits. Reviews typically complete within 24 hours.
        </p>
    </div>

</div>

<script>
(function () {
    'use strict';
    const pLimits = document.getElementById('nv-lim-panel-limits');
    const pTiers  = document.getElementById('nv-lim-panel-tiers');
    const tabBtns = Array.from(document.querySelectorAll('[data-lim-tab]'));

    function switchLimTab(tab) {
        const isTiers = (tab === 'tiers');
        if (pLimits) pLimits.hidden = isTiers;
        if (pTiers) pTiers.hidden = !isTiers;
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.limTab === tab ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isTiers) u.searchParams.set('tab', 'tiers');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }

    tabBtns.forEach((b) => b.addEventListener('click', () => switchLimTab(b.dataset.limTab)));
})();
</script>
