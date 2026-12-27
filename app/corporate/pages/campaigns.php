<?php

declare(strict_types=1);
/**
 * Corporate Rewards & Campaigns (app/corporate/pages/campaigns.php)
 * 4-tab layout: Employee rewards | Campaigns | Recipients | Delivery tracking
 * Zero incomplete states: live CRUD, governance checks, CSV export, and resend flow.
 */
require_once dirname(__DIR__, 2) . '/dashboard/partials/catalog-data.php';

$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '' && in_array($requestedSlug ?? '', ['rewards', 'recipients', 'delivery'], true)) {
    $rawTab = $requestedSlug;
}
$activeTab = in_array($rawTab, ['rewards', 'campaigns', 'recipients', 'delivery'], true) ? $rawTab : 'campaigns';

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$curCode = (string) ($nvActiveCur ?? 'USD');

$singleThreshold = (float) ($nvCorpProfile['single_approval_usd'] ?? 500.00);
$dualThreshold   = (float) ($nvCorpProfile['dual_approval_usd'] ?? 5000.00);

// Extract real catalog brands from catalog-data.php (deduplicated)
$catalogProducts = nv_get_catalog_products();
$catalogBrandsMap = [];
foreach ($catalogProducts as $prod) {
    $bName = (string) $prod['brand'];
    if (!isset($catalogBrandsMap[$bName])) {
        $resolved = nv_brand_resolve($bName, '../assets/images/brands/');
        $catalogBrandsMap[$bName] = [
            'name'          => $bName,
            'key'           => $resolved['key'],
            'src'           => $resolved['src'],
            'bg'            => $resolved['bg'],
            'short'         => $resolved['short'],
            'sample_item'   => (string) $prod['name'],
            'denominations' => array_values(array_map('floatval', $prod['denominations'] ?? [25, 50, 100])),
            'default_usd'   => (float) (($prod['denominations'][1] ?? $prod['denominations'][0] ?? 50)),
        ];
    }
}
$catalogBrands = array_values($catalogBrandsMap);

// Build complete brand badge lookup map (catalog + existing corporate records)
$brandBadgeMap = [];
$registerBadge = static function (string $name) use (&$brandBadgeMap): void {
    $clean = trim($name);
    if ($clean !== '' && !isset($brandBadgeMap[$clean])) {
        $brandBadgeMap[$clean] = nv_brand_resolve($clean, '../assets/images/brands/');
    }
};
foreach ($catalogBrands as $cb) {
    $registerBadge($cb['name']);
}
foreach ($nvCorpCampaigns as $cp) {
    $registerBadge((string) $cp['brand']);
}
foreach ($nvCorpRecipients as $rc) {
    $registerBadge((string) $rc['brand']);
}

$activeAutoCount = count(array_filter($nvCorpAutomations, static fn($a) => $a['status'] === 'Active'));
$failedRecCount  = count(array_filter($nvCorpRecipients, static fn($r) => $r['status'] === 'Failed'));
$deliveredRecCount = count(array_filter($nvCorpRecipients, static fn($r) => $r['status'] === 'Delivered'));
$pendingRecCount   = count(array_filter($nvCorpRecipients, static fn($r) => $r['status'] === 'Pending'));
$deptNames = array_values(array_map(static fn($d) => (string) $d['name'], $nvCorpDepartments));
$defaultSendDate = date('Y-m-d', strtotime('+7 days'));
$todayIso = date('Y-m-d');

$nvCmpWallets = [];
foreach (($nvCorpWallets ?? []) as $w) {
    $wCode = strtoupper((string) ($w['code'] ?? 'USD'));
    $wRate = (float) ($w['rate'] ?? 0);
    if ($wRate <= 0 && function_exists('nv_wallet_to_usd')) {
        $oneUsd = nv_wallet_to_usd(1.0, $wCode);
        $wRate = $oneUsd > 0 ? (1.0 / $oneUsd) : 1.0;
    }
    if ($wRate <= 0) {
        $wRate = 1.0;
    }
    $nvCmpWallets[] = [
        'code'     => $wCode,
        'name'     => (string) ($w['name'] ?? $wCode),
        'symbol'   => (string) ($w['symbol'] ?? '$'),
        'amount'   => (float) ($w['amount'] ?? 0),
        'decimals' => (int) ($w['decimals'] ?? 2),
        'rate'     => $wRate,
    ];
}
$nvCmpDefaultWallet = strtoupper((string) ($nvCorpDefaultWallet ?? 'USD'));
if (!empty($nvCmpWallets)) {
    $hasCmpDefaultWallet = false;
    foreach ($nvCmpWallets as $cw) {
        if ($cw['code'] === $nvCmpDefaultWallet) {
            $hasCmpDefaultWallet = true;
            break;
        }
    }
    if (!$hasCmpDefaultWallet) {
        $nvCmpDefaultWallet = $nvCmpWallets[0]['code'];
    }
}
?>
<style>
.nv-ccmp-auto-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: var(--nv-gap);
    align-items: stretch;
}
@media (max-width: 1120px) { .nv-ccmp-auto-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 680px)  { .nv-ccmp-auto-grid { grid-template-columns: minmax(0, 1fr); } }

.nv-ccmp-auto-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 16px;
    height: 100%;
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
}
.nv-ccmp-auto-card:hover {
    border-color: var(--nv-line-2);
    box-shadow: 0 10px 28px -18px rgba(6, 27, 82, 0.28);
}
.nv-ccmp-auto-card.is-paused { opacity: 0.92; }
.nv-ccmp-auto-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-ccmp-auto-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.nv-ccmp-auto-brand h3 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.25;
}
.nv-ccmp-auto-brand small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-ccmp-auto-val {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-ccmp-auto-val strong {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-ccmp-auto-val span {
    font-size: 12px;
    color: var(--nv-muted);
    font-weight: 500;
}
.nv-ccmp-auto-trig {
    margin: 0;
    font-size: 13px;
    line-height: 1.48;
    color: var(--nv-ink-2);
}
.nv-ccmp-auto-tpl {
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--nv-card-2);
    border-left: 3px solid #2B5BFF;
    font-size: 12px;
    line-height: 1.45;
    color: var(--nv-muted);
}
.nv-ccmp-auto-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px solid var(--nv-line);
}
.nv-ccmp-auto-meta {
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-ccmp-filter-sel {
    height: 38px;
    padding: 0 30px 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font: 600 12.5px/1 var(--nv-font);
    cursor: pointer;
    outline: none;
}
.nv-ccmp-filter-sel:focus { border-color: var(--nv-accent); }

.nv-ccmp-num {
    text-align: right;
    font-variant-numeric: tabular-nums;
}
.nv-ccmp-prog-wrap {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 112px;
}
.nv-ccmp-prog {
    height: 7px;
    border-radius: 999px;
    background: var(--nv-card-2);
    overflow: hidden;
    display: flex;
}
.nv-ccmp-prog__ok {
    height: 100%;
    background: #0A8F5E;
    transition: width 0.25s ease;
}
.nv-ccmp-prog__fail {
    height: 100%;
    background: #DC2626;
    transition: width 0.25s ease;
}
.nv-ccmp-prog-txt {
    font-size: 11.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

.nv-ccmp-reason {
    min-width: 220px;
    max-width: 360px;
    white-space: normal !important;
    overflow-wrap: anywhere;
    line-height: 1.45;
    font-size: 12.5px;
}

.nv-ccmp-gov {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 13px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-ccmp-gov__tot small {
    display: block;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-ccmp-gov__tot strong {
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-ccmp-alert-box {
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12.5px;
    line-height: 1.45;
    border: 1px solid rgba(220, 38, 38, 0.22);
}

.nv-ccmp-empty {
    padding: 44px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}
.nv-ccmp-empty__ico {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-muted);
    display: grid;
    place-items: center;
    margin-bottom: 4px;
}
.nv-ccmp-empty h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-ccmp-empty p {
    margin: 0;
    font-size: 13px;
    color: var(--nv-muted);
    max-width: 340px;
}

.nv-ccmp-dstats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin: 16px 0;
}
@media (max-width: 520px) { .nv-ccmp-dstats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
.nv-ccmp-dstat {
    padding: 11px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-ccmp-dstat small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.nv-ccmp-dstat b {
    display: block;
    margin-top: 4px;
    font-size: 16px;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-ccmp-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: wrap;
}
.nv-ccmp-toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-ccmp-seg {
    display: inline-flex;
    padding: 3px;
    border-radius: 999px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    gap: 2px;
}
.nv-ccmp-seg button {
    height: 28px;
    padding: 0 12px;
    border-radius: 999px;
    border: 0;
    background: transparent;
    color: var(--nv-muted);
    font: 600 12px/1 var(--nv-font);
    cursor: pointer;
}
.nv-ccmp-seg button.is-on-active {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}
.nv-ccmp-seg button.is-on-paused {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}
.nv-ccmp-badge-bad {
    background: var(--nv-bad-soft) !important;
    color: var(--nv-bad) !important;
}
.nv-ccmp-hint {
    font-size: 11.5px;
    color: var(--nv-muted);
    margin: 0;
    line-height: 1.4;
}
.nv-ccmp-hint.is-bad {
    color: var(--nv-bad);
    font-weight: 600;
}
.nv-ccmp-hint.is-good {
    color: var(--nv-good);
    font-weight: 500;
}
.nv-ccmp-field-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 16px;
}
.nv-ccmp-btn-danger {
    color: var(--nv-bad);
    border-color: rgba(220, 38, 38, 0.25);
}
.nv-ccmp-btn-danger:hover {
    background: var(--nv-bad-soft);
    border-color: rgba(220, 38, 38, 0.45);
}
@media (max-width: 760px) {
    .nv-ccmp-num { text-align: left; }
    .nv-ccmp-reason { min-width: 0; max-width: none; }
    .nv-ccmp-actions { justify-content: flex-start; }
}
</style>

<div class="nv-ov" id="nv-ccmp-page">
    <nav class="nv-tabs" role="tablist" aria-label="Rewards and campaigns sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'rewards' ? ' is-active' : '' ?>" data-ccmp-tab="rewards" role="tab" aria-selected="<?= $activeTab === 'rewards' ? 'true' : 'false' ?>">
            Employee rewards <span class="nv-tabs__badge" id="nv-ccmp-badge-auto"><?= $activeAutoCount ?>/<?= count($nvCorpAutomations) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'campaigns' ? ' is-active' : '' ?>" data-ccmp-tab="campaigns" role="tab" aria-selected="<?= $activeTab === 'campaigns' ? 'true' : 'false' ?>">
            Campaigns <span class="nv-tabs__badge" id="nv-ccmp-badge-cmp"><?= count($nvCorpCampaigns) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'recipients' ? ' is-active' : '' ?>" data-ccmp-tab="recipients" role="tab" aria-selected="<?= $activeTab === 'recipients' ? 'true' : 'false' ?>">
            Recipients <span class="nv-tabs__badge" id="nv-ccmp-badge-rec"><?= count($nvCorpRecipients) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'delivery' ? ' is-active' : '' ?>" data-ccmp-tab="delivery" role="tab" aria-selected="<?= $activeTab === 'delivery' ? 'true' : 'false' ?>">
            Delivery tracking <span class="nv-tabs__badge<?= $failedRecCount > 0 ? ' nv-ccmp-badge-bad' : '' ?>" id="nv-ccmp-badge-fail"><?= $failedRecCount ?> failed</span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Employee rewards -->
    <div data-ccmp-panel="rewards" role="tabpanel"<?= $activeTab === 'rewards' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Automated employee reward programmes</h2>
                    <p class="nv-muted" style="margin:4px 0 0;font-size:13px">Always-on rewards funded from your corporate wallet. Configure brands, amounts, status, and message templates.</p>
                </div>
                <span class="nv-pill is-good" id="nv-ccmp-auto-summary"><?= $activeAutoCount ?> of <?= count($nvCorpAutomations) ?> active</span>
            </section>

            <section class="nv-ccmp-auto-grid" id="nv-ccmp-auto-grid" aria-label="Automated reward programmes">
                <?php foreach ($nvCorpAutomations as $auto):
                    $isActive = $auto['status'] === 'Active';
                ?>
                    <article class="nv-card nv-ccmp-auto-card<?= $isActive ? '' : ' is-paused' ?>" data-auto-id="<?= htmlspecialchars($auto['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <div style="display:flex;flex-direction:column;gap:14px">
                            <div class="nv-ccmp-auto-head">
                                <div class="nv-ccmp-auto-brand">
                                    <?= nv_brand_badge_html($auto['brand'], 42) ?>
                                    <div>
                                        <h3><?= htmlspecialchars($auto['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <small><?= htmlspecialchars($auto['brand'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($auto['id'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                                <span class="nv-pill <?= $isActive ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($auto['status'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <div class="nv-ccmp-auto-val">
                                <strong><?= nv_fmt_local((float) $auto['usd']) ?></strong>
                                <span>Default reward / employee</span>
                            </div>

                            <p class="nv-ccmp-auto-trig"><?= htmlspecialchars($auto['trigger'], ENT_QUOTES, 'UTF-8') ?></p>

                            <div class="nv-ccmp-auto-tpl"><?= htmlspecialchars($auto['template'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>

                        <div class="nv-ccmp-auto-foot">
                            <span class="nv-ccmp-auto-meta"><?= (int) $auto['enrolled'] ?> eligible &middot; <?= (int) $auto['sent_month'] ?> sent in Nov</span>
                            <button type="button" class="nv-btn-ghost" data-auto-cfg="<?= htmlspecialchars($auto['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:34px;padding:0 14px">Configure</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </div>
    </div>

    <!-- Tab 2: Campaigns -->
    <div data-ccmp-panel="campaigns" role="tabpanel"<?= $activeTab === 'campaigns' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Reward campaigns</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Plan, approve, and monitor bulk digital reward distributions across departments.</p>
                </div>
                <div class="nv-tablehead__right">
                    <div class="nv-tablehead__search">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="color:var(--nv-muted);flex:0 0 auto"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-ccmp-cmp-search" placeholder="Search campaigns..." aria-label="Search campaigns">
                    </div>
                    <select id="nv-ccmp-cmp-status" class="nv-ccmp-filter-sel" aria-label="Filter campaigns by status">
                        <option value="All">Status: All</option>
                        <option value="Scheduled">Scheduled</option>
                        <option value="Partial">Partial</option>
                        <option value="Completed">Completed</option>
                        <option value="Paused">Paused</option>
                        <option value="Awaiting approval">Awaiting approval</option>
                    </select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ccmp-new-open" style="height:38px;padding:0 16px">+ New campaign</button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Department</th>
                            <th>Send date</th>
                            <th>Progress</th>
                            <th class="nv-ccmp-num">Total spend</th>
                            <th>Status</th>
                            <th class="nv-ccmp-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-ccmp-cmp-body"></tbody>
                </table>
            </div>
            <div id="nv-ccmp-cmp-empty" class="nv-ccmp-empty" hidden>
                <div class="nv-ccmp-empty__ico">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h3>No matching campaigns</h3>
                <p>Try a different search term or reset the status filter to view all campaigns.</p>
                <button type="button" class="nv-btn-ghost" id="nv-ccmp-cmp-reset">Clear filters</button>
            </div>
        </section>
    </div>

    <!-- Tab 3: Recipients -->
    <div data-ccmp-panel="recipients" role="tabpanel"<?= $activeTab === 'recipients' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Recipients directory</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Add, edit, or remove individual reward recipients. Changes sync live with Delivery tracking.</p>
                </div>
                <div class="nv-tablehead__right">
                    <div class="nv-tablehead__search">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="color:var(--nv-muted);flex:0 0 auto"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-ccmp-rec-search" placeholder="Search name, email, phone..." aria-label="Search recipients">
                    </div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ccmp-rec-open" style="height:38px;padding:0 16px">+ Add recipient</button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Email / Phone</th>
                            <th>Reward</th>
                            <th>Campaign</th>
                            <th class="nv-ccmp-num">Value</th>
                            <th>Status</th>
                            <th class="nv-ccmp-num">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-ccmp-rec-body"></tbody>
                </table>
            </div>
            <div id="nv-ccmp-rec-empty" class="nv-ccmp-empty" hidden>
                <div class="nv-ccmp-empty__ico">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <h3>No recipients found</h3>
                <p>No recipient matched your search query. Clear the search or add a new recipient.</p>
                <button type="button" class="nv-btn-ghost" id="nv-ccmp-rec-reset">Clear search</button>
            </div>
        </section>
    </div>

    <!-- Tab 4: Delivery tracking -->
    <div data-ccmp-panel="delivery" role="tabpanel"<?= $activeTab === 'delivery' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-tstats" aria-label="Delivery summary counters">
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="16" rx="2"/><polyline points="3 8 12 13 21 8"/></svg></span>
                    <span class="nv-tstat__label">Total tracked</span>
                    <span class="nv-tstat__v" id="nv-ccmp-cnt-all"><?= count($nvCorpRecipients) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="20 6 9 17 4 12"/></svg></span>
                    <span class="nv-tstat__label">Delivered</span>
                    <span class="nv-tstat__v" id="nv-ccmp-cnt-ok"><?= $deliveredRecCount ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-violet"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg></span>
                    <span class="nv-tstat__label">Pending</span>
                    <span class="nv-tstat__v" id="nv-ccmp-cnt-pend"><?= $pendingRecCount ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
                    <span class="nv-tstat__label">Failed</span>
                    <span class="nv-tstat__v" id="nv-ccmp-cnt-fail" style="color:<?= $failedRecCount > 0 ? '#DC2626' : 'var(--nv-ink)' ?>"><?= $failedRecCount ?></span>
                </article>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Delivery tracking</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Fix bounced contacts, resend failed rewards, or export failures for review.</p>
                    </div>
                    <div class="nv-tablehead__right">
                        <div class="nv-tablehead__search">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="color:var(--nv-muted);flex:0 0 auto"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="search" id="nv-ccmp-del-search" placeholder="Search recipient or reason..." aria-label="Search delivery tracking">
                        </div>
                        <button type="button" class="nv-btn-ghost" id="nv-ccmp-export-failed" style="height:38px;padding:0 14px">Export failed CSV</button>
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ccmp-resend-all" style="height:38px;padding:0 16px">Resend all failed</button>
                    </div>
                </div>

                <div class="nv-ord-pills" role="tablist" aria-label="Filter deliveries by status">
                    <button type="button" class="nv-mkt-tab is-active" data-del-filter="All">All <span id="nv-ccmp-pill-all"><?= count($nvCorpRecipients) ?></span></button>
                    <button type="button" class="nv-mkt-tab" data-del-filter="Delivered">Delivered <span id="nv-ccmp-pill-ok"><?= $deliveredRecCount ?></span></button>
                    <button type="button" class="nv-mkt-tab" data-del-filter="Pending">Pending <span id="nv-ccmp-pill-pend"><?= $pendingRecCount ?></span></button>
                    <button type="button" class="nv-mkt-tab" data-del-filter="Failed">Failed <span id="nv-ccmp-pill-fail"><?= $failedRecCount ?></span></button>
                </div>

                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Recipient</th>
                                <th>Reward</th>
                                <th class="nv-ccmp-num">Value</th>
                                <th>Status</th>
                                <th>Failure reason / dispatch note</th>
                                <th class="nv-ccmp-num">Action</th>
                            </tr>
                        </thead>
                        <tbody id="nv-ccmp-del-body"></tbody>
                    </table>
                </div>
                <div id="nv-ccmp-del-empty" class="nv-ccmp-empty" hidden>
                    <div class="nv-ccmp-empty__ico">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <h3 id="nv-ccmp-del-empty-title">No deliveries match this filter</h3>
                    <p id="nv-ccmp-del-empty-msg">Try clearing your search or switching back to All deliveries.</p>
                    <button type="button" class="nv-btn-ghost" id="nv-ccmp-del-reset">View all deliveries</button>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- Modal 1: Configure Automated Employee Reward Programme -->
<div class="nv-modal" id="nv-ccmp-auto-modal" hidden>
    <div class="nv-modal__backdrop" data-ccmp-close="nv-ccmp-auto-modal"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ccmp-auto-mtitle" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-ccmp-close="nv-ccmp-auto-modal">&times;</button>
        <span class="nv-modal__cat" id="nv-ccmp-auto-mid">AUTO</span>
        <h3 class="nv-modal__title" id="nv-ccmp-auto-mtitle">Configure programme</h3>

        <form id="nv-ccmp-auto-form" class="nv-ccmp-field-stack">
            <input type="hidden" id="nv-ccmp-auto-id">

            <div class="nv-ccmp-toggle-row">
                <div>
                    <strong style="font-size:13.5px;display:block">Programme status</strong>
                    <small class="nv-muted">Paused programmes stop issuing new rewards immediately.</small>
                </div>
                <div class="nv-ccmp-seg" role="group" aria-label="Programme status">
                    <button type="button" id="nv-ccmp-auto-st-active" data-auto-status-btn="Active">Active</button>
                    <button type="button" id="nv-ccmp-auto-st-paused" data-auto-status-btn="Paused">Paused</button>
                </div>
                <input type="hidden" id="nv-ccmp-auto-status" value="Active">
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-auto-brand">Reward brand</label>
                    <select class="nv-select" id="nv-ccmp-auto-brand" required>
                        <?php foreach ($catalogBrands as $cb): ?>
                            <option value="<?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-auto-usd">Default value (USD)</label>
                    <input class="nv-input" type="number" id="nv-ccmp-auto-usd" min="5" max="1000" step="0.01" required>
                    <p class="nv-ccmp-hint" id="nv-ccmp-auto-local-hint">Display value: $0.00</p>
                </div>
            </div>

            <div class="nv-field">
                <label class="nv-label" for="nv-ccmp-auto-tpl">Congratulatory message template</label>
                <textarea class="nv-textarea" id="nv-ccmp-auto-tpl" rows="4" required></textarea>
                <p class="nv-ccmp-hint">Available tokens: <code>{{first_name}}</code>, <code>{{brand}}</code>, <code>{{amount}}</code></p>
            </div>

            <div class="nv-modal__foot" style="margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-ccmp-close="nv-ccmp-auto-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Create New Campaign -->
<div class="nv-modal" id="nv-ccmp-new-modal" hidden>
    <div class="nv-modal__backdrop" data-ccmp-close="nv-ccmp-new-modal"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ccmp-new-mtitle" style="max-width:540px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-ccmp-close="nv-ccmp-new-modal">&times;</button>
        <span class="nv-modal__cat">New campaign</span>
        <h3 class="nv-modal__title" id="nv-ccmp-new-mtitle">Launch a reward campaign</h3>

        <form id="nv-ccmp-new-form" class="nv-ccmp-field-stack">
            <div class="nv-field">
                <label class="nv-label" for="nv-ccmp-new-name">Campaign name</label>
                <input class="nv-input" type="text" id="nv-ccmp-new-name" placeholder="e.g. Q1 customer champions" required>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-new-brand">Brand</label>
                    <select class="nv-select" id="nv-ccmp-new-brand" required>
                        <?php foreach ($catalogBrands as $cb): ?>
                            <option value="<?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-new-dept">Department</label>
                    <select class="nv-select" id="nv-ccmp-new-dept" required>
                        <?php foreach ($deptNames as $dn): ?>
                            <option value="<?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="nv-ccmp-hint" id="nv-ccmp-new-dept-hint" aria-live="polite"></p>
                </div>
            </div>

            <div class="nv-fgrid-3">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-new-date">Send date</label>
                    <input class="nv-input" type="date" id="nv-ccmp-new-date" value="<?= htmlspecialchars($defaultSendDate, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-new-qty">Recipients</label>
                    <input class="nv-input" type="number" id="nv-ccmp-new-qty" min="1" max="10000" value="25" required>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-new-unit">Unit value (USD)</label>
                    <input class="nv-input" type="number" id="nv-ccmp-new-unit" min="1" max="5000" step="0.01" value="50" required>
                </div>
            </div>

            <div class="nv-field">
                <label class="nv-label" for="nv-ccmp-new-wallet">Pay from wallet</label>
                <select class="nv-select" id="nv-ccmp-new-wallet" required>
                    <?php foreach ($nvCmpWallets as $cw):
                        $cwBal = $cw['symbol'] . number_format((float) $cw['amount'], (int) $cw['decimals']);
                    ?>
                        <option value="<?= htmlspecialchars($cw['code'], ENT_QUOTES, 'UTF-8') ?>"<?= $cw['code'] === $nvCmpDefaultWallet ? ' selected' : '' ?>><?= htmlspecialchars($cw['code'] . ' - ' . $cw['name'] . ' (' . $cwBal . ')', ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="nv-ccmp-hint" id="nv-ccmp-new-walhint" aria-live="polite"></p>
            </div>

            <div class="nv-ccmp-gov" aria-live="polite">
                <div class="nv-ccmp-gov__tot">
                    <small>Estimated total campaign spend</small>
                    <strong id="nv-ccmp-new-total">$0.00</strong>
                    <small id="nv-ccmp-new-usd-ref" style="margin-top:2px">USD base: $0.00</small>
                </div>
                <span class="nv-pill is-warn" id="nv-ccmp-new-gov-pill">Single approver</span>
            </div>
            <p class="nv-ccmp-hint" id="nv-ccmp-new-gov-note">
                Orders under <?= nv_fmt_local($singleThreshold) ?> auto-approve. Above <?= nv_fmt_local($singleThreshold) ?> requires 1 approver; at or above <?= nv_fmt_local($dualThreshold) ?> requires dual approval.
            </p>

            <div class="nv-modal__foot" style="margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-ccmp-close="nv-ccmp-new-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-ccmp-new-submit" style="height:38px;padding:0 18px">Create campaign</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Campaign Details -->
<div class="nv-modal" id="nv-ccmp-view-modal" hidden>
    <div class="nv-modal__backdrop" data-ccmp-close="nv-ccmp-view-modal"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ccmp-view-title" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-ccmp-close="nv-ccmp-view-modal">&times;</button>
        <div id="nv-ccmp-view-body"></div>
    </div>
</div>

<!-- Modal 4: Add / Edit Recipient -->
<div class="nv-modal" id="nv-ccmp-rec-modal" hidden>
    <div class="nv-modal__backdrop" data-ccmp-close="nv-ccmp-rec-modal"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ccmp-rec-mtitle" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-ccmp-close="nv-ccmp-rec-modal">&times;</button>
        <span class="nv-modal__cat" id="nv-ccmp-rec-mcat">Recipients</span>
        <h3 class="nv-modal__title" id="nv-ccmp-rec-mtitle">Add recipient</h3>

        <form id="nv-ccmp-rec-form" class="nv-ccmp-field-stack">
            <input type="hidden" id="nv-ccmp-rec-id">

            <div class="nv-field" id="nv-ccmp-rec-emp-wrap">
                <label class="nv-label" for="nv-ccmp-rec-emp">Pick from employee roster (optional)</label>
                <select class="nv-select" id="nv-ccmp-rec-emp">
                    <option value="">Select an employee to auto-fill...</option>
                </select>
                <p class="nv-ccmp-hint" id="nv-ccmp-rec-emp-hint" aria-live="polite"></p>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-rec-name">Full name</label>
                    <input class="nv-input" type="text" id="nv-ccmp-rec-name" placeholder="e.g. Tolu Adeyemi" required>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-rec-contact">Email or phone</label>
                    <input class="nv-input" type="text" id="nv-ccmp-rec-contact" placeholder="name@northstar.example" required>
                </div>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-rec-brand">Brand</label>
                    <select class="nv-select" id="nv-ccmp-rec-brand" required>
                        <?php foreach ($catalogBrands as $cb): ?>
                            <option value="<?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cb['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-rec-usd">Value (USD)</label>
                    <input class="nv-input" type="number" id="nv-ccmp-rec-usd" min="1" max="5000" step="0.01" value="50" required>
                    <p class="nv-ccmp-hint" id="nv-ccmp-rec-local-hint">Display value: $0.00</p>
                </div>
            </div>

            <div class="nv-field">
                <label class="nv-label" for="nv-ccmp-rec-item">Reward item</label>
                <input class="nv-input" type="text" id="nv-ccmp-rec-item" placeholder="e.g. Amazon Gift Card $50" required>
            </div>

            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-ccmp-rec-cmp">Campaign</label>
                    <select class="nv-select" id="nv-ccmp-rec-cmp" required></select>
                </div>
                <div class="nv-field" id="nv-ccmp-rec-status-wrap" hidden>
                    <label class="nv-label" for="nv-ccmp-rec-status">Delivery status</label>
                    <select class="nv-select" id="nv-ccmp-rec-status">
                        <option value="Pending">Pending</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Failed">Failed</option>
                    </select>
                </div>
            </div>

            <div class="nv-modal__foot" style="margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-ccmp-close="nv-ccmp-rec-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-ccmp-rec-submit" style="height:38px;padding:0 18px">Add recipient</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 5: Resend Failed Delivery -->
<div class="nv-modal" id="nv-ccmp-resend-modal" hidden>
    <div class="nv-modal__backdrop" data-ccmp-close="nv-ccmp-resend-modal"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-ccmp-resend-title" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-ccmp-close="nv-ccmp-resend-modal">&times;</button>
        <span class="nv-modal__cat" id="nv-ccmp-resend-id">DRC</span>
        <h3 class="nv-modal__title" id="nv-ccmp-resend-title">Resend failed reward</h3>

        <form id="nv-ccmp-resend-form" class="nv-ccmp-field-stack">
            <input type="hidden" id="nv-ccmp-resend-rec-id">

            <div id="nv-ccmp-resend-head" style="display:flex;align-items:center;gap:12px"></div>
            <div class="nv-ccmp-alert-box" id="nv-ccmp-resend-reason"></div>

            <div class="nv-field">
                <label class="nv-label" for="nv-ccmp-resend-contact">Verify or update email / phone</label>
                <input class="nv-input" type="text" id="nv-ccmp-resend-contact" required placeholder="Corrected email or phone number">
                <p class="nv-ccmp-hint">Update bounced addresses here before re-dispatching the digital reward.</p>
            </div>

            <div class="nv-modal__foot" style="margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-ccmp-close="nv-ccmp-resend-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Resend reward</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const curCode = <?= json_encode($curCode) ?>;
    const singleThreshold = <?= json_encode($singleThreshold) ?>;
    const dualThreshold   = <?= json_encode($dualThreshold) ?>;
    const todayIso        = <?= json_encode($todayIso) ?>;
    const wallets         = <?= json_encode($nvCmpWallets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const defaultWallet   = <?= json_encode($nvCmpDefaultWallet, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    function getWallet(code) {
        if (!wallets.length) return null;
        const target = String(code || defaultWallet || 'USD').toUpperCase();
        return wallets.find((w) => String(w.code).toUpperCase() === target) || wallets[0];
    }
    function fmtWalletNative(amount, wallet) {
        if (!wallet) return '$' + Number(amount || 0).toFixed(2);
        const dec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
        return String(wallet.symbol || '$') + Number(amount || 0).toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }
    function calcWalletDebit(totalUsd, wallet) {
        if (!wallet) return { debitNative: 0, shortfall: 0, remaining: 0, insufficient: false };
        const dec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
        const rate = Number(wallet.rate) > 0 ? Number(wallet.rate) : 1;
        const debitNative = Number((Number(totalUsd || 0) * rate).toFixed(dec));
        const bal = Number(wallet.amount || 0);
        const shortfall = Number(Math.max(0, debitNative - bal).toFixed(dec));
        const remaining = Number(Math.max(0, bal - debitNative).toFixed(dec));
        return {
            debitNative,
            shortfall,
            remaining,
            insufficient: debitNative > 0 && debitNative > bal + 1e-6,
        };
    }
    function refreshNewWalletSelect() {
        const sel = document.getElementById('nv-ccmp-new-wallet');
        if (!sel || !wallets.length) return;
        const prev = sel.value || defaultWallet;
        sel.innerHTML = wallets.map((w) => {
            const label = `${w.code} - ${w.name} (${fmtWalletNative(w.amount, w)})`;
            return `<option value="${esc(w.code)}"${w.code === prev ? ' selected' : ''}>${esc(label)}</option>`;
        }).join('');
    }

    const catalogBrands = <?= json_encode($catalogBrands, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const brandMap      = <?= json_encode($brandBadgeMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    let automations     = <?= json_encode($nvCorpAutomations, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    let campaigns       = <?= json_encode($nvCorpCampaigns, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    let recipients      = <?= json_encode($nvCorpRecipients, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const corpEmployees = <?= json_encode($nvCorpEmployees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const brandIndex = new Map(catalogBrands.map((b) => [b.name, b]));
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtUsd   = (usd) => '$' + Number(usd || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };

    function renderBrandBadge(name, size = 34) {
        const b = brandMap[name] || { key: 'generic', name: String(name || 'NV'), src: '', bg: '#061B52', short: String(name || 'NV').replace(/[^A-Za-z0-9]/g, '').slice(0, 2).toUpperCase() || 'NV' };
        const sz = Math.max(20, size);
        const pad = (b.key === 'mtn' || b.key === 'airalo') ? 2 : 5;
        const radius = sz <= 28 ? 7 : 10;
        if (b.src) {
            return `<span class="nv-ord-item__ico nv-brand-ico" style="width:${sz}px;height:${sz}px;background:${esc(b.bg)};border:1px solid rgba(15,23,42,0.10);padding:${pad}px;border-radius:${radius}px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;overflow:hidden"><img src="${esc(b.src)}" alt="${esc(b.name)}" loading="lazy" style="width:100%;height:100%;object-fit:contain;display:block"></span>`;
        }
        return `<span class="nv-ord-item__ico nv-brand-ico" style="width:${sz}px;height:${sz}px;background:${esc(b.bg)};color:#FFFFFF;border:1px solid rgba(15,23,42,0.10);border-radius:${radius}px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;font-weight:800;font-size:11px;letter-spacing:.02em">${esc(b.short)}</span>`;
    }

    function statusPillClass(status) {
        if (status === 'Completed' || status === 'Delivered' || status === 'Active') return 'is-good';
        if (status === 'Failed') return 'is-bad';
        if (status === 'Scheduled' || status === 'Pending') return 'is-info';
        return 'is-warn';
    }

    function formatIsoDate(iso) {
        if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso || 'TBD';
        const d = new Date(iso + 'T12:00:00');
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function governanceFor(totalUsd) {
        if (totalUsd >= dualThreshold) {
            return { label: 'Dual approval', cls: 'is-bad', status: 'Awaiting approval' };
        }
        if (totalUsd >= singleThreshold) {
            return { label: 'Single approver', cls: 'is-warn', status: 'Awaiting approval' };
        }
        return { label: 'Auto-approved', cls: 'is-good', status: 'Scheduled' };
    }

    function nextId(prefix, list) {
        let max = 0;
        list.forEach((row) => {
            const m = String(row.id || '').match(/(\d+)$/);
            if (m) max = Math.max(max, parseInt(m[1], 10));
        });
        return `${prefix}-${max + 1}`;
    }

    // ---- Modal helpers ----
    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.hidden = false;
        const firstInput = el.querySelector('input:not([type="hidden"]), select, textarea');
        if (firstInput) setTimeout(() => firstInput.focus(), 20);
    }
    function closeModal(id) {
        const el = document.getElementById(id);
        if (el) el.hidden = true;
        if (id === 'nv-ccmp-rec-modal') {
            const empSel = document.getElementById('nv-ccmp-rec-emp');
            if (empSel) empSel.value = '';
        }
    }
    document.querySelectorAll('[data-ccmp-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.dataset.ccmpClose));
    });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('#nv-ccmp-auto-modal, #nv-ccmp-new-modal, #nv-ccmp-view-modal, #nv-ccmp-rec-modal, #nv-ccmp-resend-modal').forEach((m) => {
            if (!m.hidden) closeModal(m.id);
        });
    });

    // ---- Tabs + sliding line + URL sync ----
    const tabs = Array.from(document.querySelectorAll('[data-ccmp-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-ccmp-panel]'));
    const line = document.querySelector('#nv-ccmp-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function switchTab(key, syncUrl = true) {
        tabs.forEach((t) => {
            const on = t.dataset.ccmpTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(t);
        });
        panels.forEach((p) => { p.hidden = p.dataset.ccmpPanel !== key; });
        if (syncUrl) {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', key);
                history.replaceState(null, '', url.pathname + url.search + url.hash);
            } catch (err) {}
        }
    }

    const initialTabEl = tabs.find((t) => t.classList.contains('is-active'));
    if (initialTabEl) {
        requestAnimationFrame(() => moveLine(initialTabEl));
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                const cur = tabs.find((t) => t.classList.contains('is-active'));
                if (cur) moveLine(cur);
            });
        }
    }
    window.addEventListener('resize', () => {
        const cur = tabs.find((t) => t.classList.contains('is-active'));
        if (cur) moveLine(cur);
    });
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.ccmpTab)));

    // ---- Sync all badges & counters ----
    function syncBadges() {
        const activeAuto = automations.filter((a) => a.status === 'Active').length;
        const okCnt = recipients.filter((r) => r.status === 'Delivered').length;
        const pendCnt = recipients.filter((r) => r.status === 'Pending').length;
        const failCnt = recipients.filter((r) => r.status === 'Failed').length;

        document.getElementById('nv-ccmp-badge-auto').textContent = `${activeAuto}/${automations.length}`;
        document.getElementById('nv-ccmp-auto-summary').textContent = `${activeAuto} of ${automations.length} active`;
        document.getElementById('nv-ccmp-auto-summary').className = `nv-pill ${activeAuto > 0 ? 'is-good' : 'is-warn'}`;

        document.getElementById('nv-ccmp-badge-cmp').textContent = String(campaigns.length);
        document.getElementById('nv-ccmp-badge-rec').textContent = String(recipients.length);

        const failBadge = document.getElementById('nv-ccmp-badge-fail');
        failBadge.textContent = `${failCnt} failed`;
        failBadge.classList.toggle('nv-ccmp-badge-bad', failCnt > 0);

        document.getElementById('nv-ccmp-cnt-all').textContent = String(recipients.length);
        document.getElementById('nv-ccmp-cnt-ok').textContent = String(okCnt);
        document.getElementById('nv-ccmp-cnt-pend').textContent = String(pendCnt);
        const cntFailEl = document.getElementById('nv-ccmp-cnt-fail');
        cntFailEl.textContent = String(failCnt);
        cntFailEl.style.color = failCnt > 0 ? '#DC2626' : 'var(--nv-ink)';

        document.getElementById('nv-ccmp-pill-all').textContent = String(recipients.length);
        document.getElementById('nv-ccmp-pill-ok').textContent = String(okCnt);
        document.getElementById('nv-ccmp-pill-pend').textContent = String(pendCnt);
        document.getElementById('nv-ccmp-pill-fail').textContent = String(failCnt);

        const resendAllBtn = document.getElementById('nv-ccmp-resend-all');
        resendAllBtn.disabled = failCnt === 0;
        resendAllBtn.style.opacity = failCnt === 0 ? '0.55' : '1';
        resendAllBtn.textContent = failCnt > 0 ? `Resend all failed (${failCnt})` : 'No failed rewards';

        const activeTabEl = tabs.find((t) => t.classList.contains('is-active'));
        if (activeTabEl) moveLine(activeTabEl);
    }

    // ---- Tab 1: Automated Employee Rewards ----
    const autoGrid = document.getElementById('nv-ccmp-auto-grid');
    function renderAutomations() {
        autoGrid.innerHTML = automations.map((auto) => {
            const active = auto.status === 'Active';
            return `
                <article class="nv-card nv-ccmp-auto-card${active ? '' : ' is-paused'}" data-auto-id="${esc(auto.id)}">
                    <div style="display:flex;flex-direction:column;gap:14px">
                        <div class="nv-ccmp-auto-head">
                            <div class="nv-ccmp-auto-brand">
                                ${renderBrandBadge(auto.brand, 42)}
                                <div>
                                    <h3>${esc(auto.title)}</h3>
                                    <small>${esc(auto.brand)} &middot; ${esc(auto.id)}</small>
                                </div>
                            </div>
                            <span class="nv-pill ${statusPillClass(auto.status)}">${esc(auto.status)}</span>
                        </div>
                        <div class="nv-ccmp-auto-val">
                            <strong>${esc(fmtLocal(auto.usd))}</strong>
                            <span>Default reward / employee</span>
                        </div>
                        <p class="nv-ccmp-auto-trig">${esc(auto.trigger)}</p>
                        <div class="nv-ccmp-auto-tpl">${esc(auto.template)}</div>
                    </div>
                    <div class="nv-ccmp-auto-foot">
                        <span class="nv-ccmp-auto-meta">${Number(auto.enrolled)} eligible &middot; ${Number(auto.sent_month)} sent in Nov</span>
                        <button type="button" class="nv-btn-ghost" data-auto-cfg="${esc(auto.id)}" style="height:34px;padding:0 14px">Configure</button>
                    </div>
                </article>
            `;
        }).join('');
        syncBadges();
    }

    const autoStatusInput = document.getElementById('nv-ccmp-auto-status');
    const autoUsdInput = document.getElementById('nv-ccmp-auto-usd');
    const autoHintEl = document.getElementById('nv-ccmp-auto-local-hint');
    function setAutoStatusUI(st) {
        autoStatusInput.value = st;
        document.getElementById('nv-ccmp-auto-st-active').classList.toggle('is-on-active', st === 'Active');
        document.getElementById('nv-ccmp-auto-st-paused').classList.toggle('is-on-paused', st === 'Paused');
    }
    function updateAutoHint() {
        const val = parseFloat(autoUsdInput.value || '0') || 0;
        autoHintEl.textContent = curCode === 'USD'
            ? `Display value: ${fmtUsd(val)}`
            : `Display value: ${fmtLocal(val)} (${fmtUsd(val)})`;
    }
    document.querySelectorAll('[data-auto-status-btn]').forEach((btn) => {
        btn.addEventListener('click', () => setAutoStatusUI(btn.dataset.autoStatusBtn));
    });
    autoUsdInput.addEventListener('input', updateAutoHint);

    autoGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-auto-cfg]');
        if (!btn) return;
        const item = automations.find((a) => a.id === btn.dataset.autoCfg);
        if (!item) return;
        document.getElementById('nv-ccmp-auto-id').value = item.id;
        document.getElementById('nv-ccmp-auto-mid').textContent = item.id;
        document.getElementById('nv-ccmp-auto-mtitle').textContent = `Configure ${item.title}`;
        document.getElementById('nv-ccmp-auto-brand').value = item.brand;
        autoUsdInput.value = Number(item.usd).toFixed(2);
        document.getElementById('nv-ccmp-auto-tpl').value = item.template;
        setAutoStatusUI(item.status);
        updateAutoHint();
        openModal('nv-ccmp-auto-modal');
    });

    document.getElementById('nv-ccmp-auto-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const id = document.getElementById('nv-ccmp-auto-id').value;
        const item = automations.find((a) => a.id === id);
        if (!item) return;
        const usd = Math.max(1, parseFloat(autoUsdInput.value || '0') || 0);
        item.status = autoStatusInput.value === 'Paused' ? 'Paused' : 'Active';
        item.brand = document.getElementById('nv-ccmp-auto-brand').value;
        item.usd = usd;
        item.template = document.getElementById('nv-ccmp-auto-tpl').value.trim();
        window.nvCorpApi?.dispatch('campaigns.save_automation', {
            id: item.id,
            title: item.title,
            status: item.status,
            brand: item.brand,
            usd: item.usd,
            template: item.template,
        });
        renderAutomations();
        closeModal('nv-ccmp-auto-modal');
        toast(`Saved ${item.title} (${item.status}, ${item.brand} ${fmtLocal(item.usd)}).`, 'good');
    });

    // ---- Tab 2: Campaigns ----
    const cmpBody = document.getElementById('nv-ccmp-cmp-body');
    const cmpEmpty = document.getElementById('nv-ccmp-cmp-empty');
    const cmpSearch = document.getElementById('nv-ccmp-cmp-search');
    const cmpStatus = document.getElementById('nv-ccmp-cmp-status');

    function renderCampaigns() {
        const q = cmpSearch.value.trim().toLowerCase();
        const st = cmpStatus.value;
        const rows = campaigns.filter((c) => {
            if (st !== 'All' && c.status !== st) return false;
            if (q && !`${c.id} ${c.name} ${c.brand} ${c.dept} ${c.date} ${c.status}`.toLowerCase().includes(q)) return false;
            return true;
        });

        cmpEmpty.hidden = rows.length > 0;
        cmpBody.innerHTML = rows.map((c) => {
            const total = Math.max(1, Number(c.recipients || 0));
            const okPct = Math.min(100, Math.round((Number(c.delivered || 0) / total) * 100));
            const failPct = Math.min(100 - okPct, Math.round((Number(c.failed || 0) / total) * 100));
            const failNote = c.failed > 0 ? ` <span style="color:#DC2626;font-weight:600">(${c.failed} failed)</span>` : '';
            return `
                <tr>
                    <td data-label="Campaign">
                        <div class="nv-ord-item">
                            ${renderBrandBadge(c.brand, 34)}
                            <div class="nv-ord-item__meta">
                                <strong>${esc(c.name)}</strong>
                                <small>${esc(c.id)} &middot; ${esc(c.brand)}</small>
                            </div>
                        </div>
                    </td>
                    <td data-label="Department">${esc(c.dept)}</td>
                    <td data-label="Send date"><span class="nv-muted">${esc(c.date)}</span></td>
                    <td data-label="Progress">
                        <div class="nv-ccmp-prog-wrap">
                            <div class="nv-ccmp-prog"><div class="nv-ccmp-prog__ok" style="width:${okPct}%"></div><div class="nv-ccmp-prog__fail" style="width:${failPct}%"></div></div>
                            <span class="nv-ccmp-prog-txt">${Number(c.delivered)}/${Number(c.recipients)} sent${failNote}</span>
                        </div>
                    </td>
                    <td data-label="Total spend" class="nv-ccmp-num"><strong>${esc(fmtLocal(c.usd))}</strong></td>
                    <td data-label="Status"><span class="nv-pill ${statusPillClass(c.status)}">${esc(c.status)}</span></td>
                    <td data-label="Action" class="nv-ccmp-num">
                        <button type="button" class="nv-btn-ghost" data-cmp-view="${esc(c.id)}" style="height:32px;padding:0 12px;font-size:12px">Details</button>
                    </td>
                </tr>
            `;
        }).join('');
        syncBadges();
        syncCampaignOptions();
    }

    cmpSearch.addEventListener('input', renderCampaigns);
    cmpStatus.addEventListener('change', renderCampaigns);
    document.getElementById('nv-ccmp-cmp-reset').addEventListener('click', () => {
        cmpSearch.value = '';
        cmpStatus.value = 'All';
        renderCampaigns();
    });

    // New Campaign modal & live governance check
    const newQtyInput = document.getElementById('nv-ccmp-new-qty');
    const newUnitInput = document.getElementById('nv-ccmp-new-unit');
    const newDateInput = document.getElementById('nv-ccmp-new-date');
    const newWalletSel = document.getElementById('nv-ccmp-new-wallet');
    const newWalHintEl = document.getElementById('nv-ccmp-new-walhint');
    const newDeptSel = document.getElementById('nv-ccmp-new-dept');
    const newDeptHintEl = document.getElementById('nv-ccmp-new-dept-hint');
    function updateNewDeptHint() {
        if (!newDeptSel || !newDeptHintEl) return;
        const dept = newDeptSel.value;
        const key = String(dept || '').trim().toLowerCase();
        let active = 0;
        let paused = 0;
        let offboarded = 0;
        corpEmployees.forEach((emp) => {
            if (String(emp.dept || '').trim().toLowerCase() !== key) return;
            const st = String(emp.status || '');
            if (st === 'Active') active += 1;
            else if (st === 'Paused') paused += 1;
            else if (st === 'Offboarded') offboarded += 1;
        });
        const excl = [];
        if (paused > 0) excl.push(`${paused} paused`);
        if (offboarded > 0) excl.push(`${offboarded} offboarded`);
        const base = `${active} active ${active === 1 ? 'employee' : 'employees'} eligible in ${dept}`;
        newDeptHintEl.textContent = excl.length > 0 ? `${base} (${excl.join(' & ')} excluded)` : base;
    }
    if (newDeptSel) newDeptSel.addEventListener('change', updateNewDeptHint);
    function updateNewCampaignPreview() {
        const qty = Math.max(0, parseInt(newQtyInput.value || '0', 10) || 0);
        const unit = Math.max(0, parseFloat(newUnitInput.value || '0') || 0);
        const totalUsd = qty * unit;
        const rawDate = newDateInput ? newDateInput.value : '';
        const gov = governanceFor(totalUsd);
        const isImmediate = gov.status === 'Scheduled' && (!rawDate || rawDate <= todayIso);
        document.getElementById('nv-ccmp-new-total').textContent = fmtLocal(totalUsd);
        document.getElementById('nv-ccmp-new-usd-ref').textContent = curCode === 'USD'
            ? `${qty} recipients at ${fmtUsd(unit)} each`
            : `USD base: ${fmtUsd(totalUsd)} (${qty} x ${fmtUsd(unit)})`;
        const pill = document.getElementById('nv-ccmp-new-gov-pill');
        pill.className = `nv-pill ${gov.cls}`;
        pill.textContent = gov.label;

        const wallet = getWallet(newWalletSel ? newWalletSel.value : defaultWallet);
        const walCalc = calcWalletDebit(totalUsd, wallet);
        if (newWalHintEl && wallet) {
            if (walCalc.insufficient) {
                newWalHintEl.className = 'nv-ccmp-hint is-bad';
                newWalHintEl.textContent = `Insufficient ${wallet.code} balance: estimated debit ${fmtWalletNative(walCalc.debitNative, wallet)}, available ${fmtWalletNative(wallet.amount, wallet)} (short by ${fmtWalletNative(walCalc.shortfall, wallet)}).`;
            } else {
                const timing = isImmediate
                    ? 'Debits immediately on launch'
                    : (gov.status === 'Awaiting approval' ? 'Checked now; debits after approval' : 'Checked now; debits on launch');
                newWalHintEl.className = 'nv-ccmp-hint is-good';
                newWalHintEl.textContent = `Estimated debit: ${fmtWalletNative(walCalc.debitNative, wallet)} | Available: ${fmtWalletNative(wallet.amount, wallet)} | Remaining: ${fmtWalletNative(walCalc.remaining, wallet)} (${timing})`;
            }
        }

        const submitBtn = document.getElementById('nv-ccmp-new-submit');
        submitBtn.textContent = isImmediate
            ? 'Launch campaign'
            : (gov.status === 'Awaiting approval' ? 'Submit for approval' : 'Create campaign');
    }
    newQtyInput.addEventListener('input', updateNewCampaignPreview);
    newUnitInput.addEventListener('input', updateNewCampaignPreview);
    if (newDateInput) newDateInput.addEventListener('change', updateNewCampaignPreview);
    if (newWalletSel) newWalletSel.addEventListener('change', updateNewCampaignPreview);

    document.getElementById('nv-ccmp-new-open').addEventListener('click', () => {
        updateNewCampaignPreview();
        updateNewDeptHint();
        openModal('nv-ccmp-new-modal');
    });

    document.getElementById('nv-ccmp-new-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-ccmp-new-name').value.trim();
        const brand = document.getElementById('nv-ccmp-new-brand').value;
        const dept = document.getElementById('nv-ccmp-new-dept').value;
        const rawDate = document.getElementById('nv-ccmp-new-date').value;
        const qty = Math.max(1, parseInt(newQtyInput.value || '1', 10) || 1);
        const unit = Math.max(1, parseFloat(newUnitInput.value || '1') || 1);
        const totalUsd = qty * unit;
        const gov = governanceFor(totalUsd);
        const wallet = getWallet(newWalletSel ? newWalletSel.value : defaultWallet);
        const walCalc = calcWalletDebit(totalUsd, wallet);
        if (walCalc.insufficient && wallet) {
            updateNewCampaignPreview();
            toast(`Insufficient ${wallet.code} wallet balance. Short by ${fmtWalletNative(walCalc.shortfall, wallet)}.`, 'warn');
            return;
        }
        const walletCode = wallet ? wallet.code : defaultWallet;
        const debitNative = walCalc.debitNative;
        const isLaunchedNow = gov.status === 'Scheduled' && (!rawDate || rawDate <= todayIso);
        const finalStatus = isLaunchedNow ? 'Completed' : gov.status;

        const newRow = {
            id: nextId('CMP', campaigns),
            name,
            brand,
            dept,
            recipients: qty,
            delivered: isLaunchedNow ? qty : 0,
            failed: 0,
            date: formatIsoDate(rawDate),
            usd: totalUsd,
            wallet_cur: walletCode,
            debit_native: debitNative,
            walletDebited: isLaunchedNow,
            status: finalStatus,
            prevStatus: finalStatus,
        };
        window.nvCorpApi?.dispatch('campaigns.create', {
            id: newRow.id,
            name: newRow.name,
            brand: newRow.brand,
            dept: newRow.dept,
            recipients: newRow.recipients,
            send_date: rawDate,
            date: newRow.date,
            usd: newRow.usd,
            wallet_code: walletCode,
            debit_native: debitNative,
            status: newRow.status,
            rule: gov.label,
        });
        if (isLaunchedNow && wallet) {
            const wDec = Number.isInteger(wallet.decimals) ? wallet.decimals : 2;
            wallet.amount = Math.max(0, Number((wallet.amount - debitNative).toFixed(wDec)));
            refreshNewWalletSelect();
        }
        campaigns.unshift(newRow);
        document.getElementById('nv-ccmp-new-form').reset();
        document.getElementById('nv-ccmp-new-date').value = <?= json_encode($defaultSendDate) ?>;
        newQtyInput.value = '25';
        newUnitInput.value = '50';
        if (newWalletSel) newWalletSel.value = defaultWallet;
        updateNewDeptHint();
        updateNewCampaignPreview();
        cmpSearch.value = '';
        cmpStatus.value = 'All';
        renderCampaigns();
        closeModal('nv-ccmp-new-modal');
        const walNote = (isLaunchedNow && wallet)
            ? ` Debited ${fmtWalletNative(debitNative, wallet)} from ${walletCode}.`
            : '';
        toast(
            isLaunchedNow
                ? `Launched ${newRow.id}! All ${qty} rewards delivered.${walNote}`
                : `Created ${newRow.id} (${newRow.status}).`,
            finalStatus === 'Awaiting approval' ? 'info' : 'good'
        );
    });

    // Campaign Details modal
    const viewBody = document.getElementById('nv-ccmp-view-body');
    function openCampaignDetails(id) {
        const c = campaigns.find((x) => x.id === id);
        if (!c) return;
        const total = Math.max(1, Number(c.recipients || 0));
        const okPct = Math.min(100, Math.round((Number(c.delivered || 0) / total) * 100));
        const failPct = Math.min(100 - okPct, Math.round((Number(c.failed || 0) / total) * 100));
        const gov = governanceFor(c.usd);

        let actionBtns = '';
        if (c.status === 'Scheduled') {
            actionBtns = `
                <button type="button" class="nv-btn-ghost" data-cmp-act="pause" data-id="${esc(c.id)}" style="height:38px;padding:0 14px">Pause</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-cmp-act="launch" data-id="${esc(c.id)}" style="height:38px;padding:0 16px">Launch now</button>
            `;
        } else if (c.status === 'Paused') {
            actionBtns = `
                <button type="button" class="nv-pbtn nv-pbtn--add" data-cmp-act="resume" data-id="${esc(c.id)}" style="height:38px;padding:0 16px">Resume</button>
            `;
        } else if (c.status === 'Partial' || c.status === 'Awaiting approval') {
            actionBtns = `
                <button type="button" class="nv-btn-ghost" data-cmp-act="pause" data-id="${esc(c.id)}" style="height:38px;padding:0 14px">Pause</button>
                ${c.failed > 0 ? `<button type="button" class="nv-pbtn nv-pbtn--add" data-cmp-act="goto-failed" data-id="${esc(c.id)}" style="height:38px;padding:0 16px">Review failed</button>` : ''}
            `;
        }

        viewBody.innerHTML = `
            <div style="display:flex;align-items:center;gap:12px;padding-right:34px">
                ${renderBrandBadge(c.brand, 44)}
                <div>
                    <span class="nv-modal__cat">${esc(c.id)} &middot; ${esc(c.brand)}</span>
                    <h3 class="nv-modal__title" id="nv-ccmp-view-title" style="padding-right:0;margin-top:2px">${esc(c.name)}</h3>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:14px">
                <span class="nv-muted" style="font-size:13px">${esc(c.dept)} &middot; Send date: <strong>${esc(c.date)}</strong></span>
                <span class="nv-pill ${statusPillClass(c.status)}">${esc(c.status)}</span>
            </div>

            <div style="margin-top:16px">
                <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:6px">
                    <span style="font-weight:600;color:var(--nv-ink)">Delivery progress</span>
                    <span class="nv-muted">${Number(c.delivered)} of ${Number(c.recipients)} delivered (${okPct}%)</span>
                </div>
                <div class="nv-ccmp-prog" style="height:10px">
                    <div class="nv-ccmp-prog__ok" style="width:${okPct}%"></div>
                    <div class="nv-ccmp-prog__fail" style="width:${failPct}%"></div>
                </div>
            </div>

            <div class="nv-ccmp-dstats">
                <div class="nv-ccmp-dstat"><small>Recipients</small><b>${Number(c.recipients)}</b></div>
                <div class="nv-ccmp-dstat"><small>Delivered</small><b style="color:#0A8F5E">${Number(c.delivered)}</b></div>
                <div class="nv-ccmp-dstat"><small>Failed</small><b style="color:${c.failed > 0 ? '#DC2626' : 'var(--nv-ink)'}">${Number(c.failed)}</b></div>
                <div class="nv-ccmp-dstat"><small>Total spend</small><b>${esc(fmtLocal(c.usd))}</b></div>
            </div>

            <div class="nv-ccmp-gov" style="margin-bottom:18px">
                <span class="nv-muted" style="font-size:12.5px">Governance rule for ${esc(fmtLocal(c.usd))}</span>
                <span class="nv-pill ${gov.cls}">${esc(gov.label)}</span>
            </div>

            <div class="nv-modal__foot">
                <button type="button" class="nv-btn-ghost" data-ccmp-close="nv-ccmp-view-modal" style="height:38px;padding:0 16px">Close</button>
                <div style="display:flex;gap:8px;flex-wrap:wrap">${actionBtns}</div>
            </div>
        `;
        viewBody.querySelectorAll('[data-ccmp-close]').forEach((b) => b.addEventListener('click', () => closeModal(b.dataset.ccmpClose)));
        openModal('nv-ccmp-view-modal');
    }

    cmpBody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-cmp-view]');
        if (btn) openCampaignDetails(btn.dataset.cmpView);
    });

    viewBody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-cmp-act]');
        if (!btn) return;
        const c = campaigns.find((x) => x.id === btn.dataset.id);
        if (!c) return;
        const act = btn.dataset.cmpAct;
        if (act === 'pause') {
            c.prevStatus = c.status;
            c.status = 'Paused';
            window.nvCorpApi?.dispatch('campaigns.toggle_status', {
                id: c.id,
                action: 'pause',
                status: c.status,
                prev_status: c.prevStatus,
            });
            renderCampaigns();
            openCampaignDetails(c.id);
            toast(`${c.id} paused.`, 'info');
        } else if (act === 'resume') {
            c.status = c.prevStatus && c.prevStatus !== 'Paused' ? c.prevStatus : (c.failed > 0 ? 'Partial' : 'Scheduled');
            window.nvCorpApi?.dispatch('campaigns.toggle_status', {
                id: c.id,
                action: 'resume',
                status: c.status,
                prev_status: 'Paused',
            });
            renderCampaigns();
            openCampaignDetails(c.id);
            toast(`${c.id} resumed (${c.status}).`, 'good');
        } else if (act === 'launch') {
            const cWallet = getWallet(c.wallet_cur || defaultWallet);
            let walNote = '';
            if (!c.walletDebited && cWallet) {
                const launchCalc = calcWalletDebit(c.usd, cWallet);
                if (launchCalc.insufficient) {
                    toast(`Insufficient ${cWallet.code} wallet balance to launch ${c.id}. Short by ${fmtWalletNative(launchCalc.shortfall, cWallet)}.`, 'warn');
                    return;
                }
                const wDec = Number.isInteger(cWallet.decimals) ? cWallet.decimals : 2;
                cWallet.amount = Math.max(0, Number((cWallet.amount - launchCalc.debitNative).toFixed(wDec)));
                c.walletDebited = true;
                c.wallet_cur = cWallet.code;
                c.debit_native = launchCalc.debitNative;
                refreshNewWalletSelect();
                walNote = ` Debited ${fmtWalletNative(launchCalc.debitNative, cWallet)} from ${cWallet.code}.`;
            }
            c.delivered = c.recipients;
            c.failed = 0;
            c.status = 'Completed';
            renderCampaigns();
            openCampaignDetails(c.id);
            toast(`Launched ${c.id}! All ${c.recipients} rewards delivered.${walNote}`, 'good');
        } else if (act === 'goto-failed') {
            closeModal('nv-ccmp-view-modal');
            delFilter = 'Failed';
            syncDeliveryFilterPills();
            renderDeliveries();
            switchTab('delivery');
        }
    });

    // ---- Shared Campaign Select for Recipient modal ----
    const recCmpSelect = document.getElementById('nv-ccmp-rec-cmp');
    function syncCampaignOptions(selectedName = '') {
        const names = new Set(campaigns.map((c) => c.name));
        recipients.forEach((r) => { if (r.campaign) names.add(r.campaign); });
        if (selectedName) names.add(selectedName);
        const cur = selectedName || recCmpSelect.value;
        recCmpSelect.innerHTML = Array.from(names).map((n) => `<option value="${esc(n)}">${esc(n)}</option>`).join('');
        if (cur && names.has(cur)) recCmpSelect.value = cur;
    }

    // ---- Tab 3: Recipients ----
    const recBody = document.getElementById('nv-ccmp-rec-body');
    const recEmpty = document.getElementById('nv-ccmp-rec-empty');
    const recSearch = document.getElementById('nv-ccmp-rec-search');

    function renderRecipients() {
        const q = recSearch.value.trim().toLowerCase();
        const rows = recipients.filter((r) => {
            if (!q) return true;
            return `${r.id} ${r.name} ${r.contact} ${r.brand} ${r.item} ${r.campaign} ${r.status}`.toLowerCase().includes(q);
        });

        recEmpty.hidden = rows.length > 0;
        recBody.innerHTML = rows.map((r) => `
            <tr>
                <td data-label="Recipient"><strong>${esc(r.name)}</strong><div class="nv-muted" style="font-size:11.5px">${esc(r.id)}</div></td>
                <td data-label="Email / Phone"><span style="word-break:break-word">${esc(r.contact)}</span></td>
                <td data-label="Reward">
                    <div class="nv-ord-item">
                        ${renderBrandBadge(r.brand, 30)}
                        <div class="nv-ord-item__meta">
                            <strong>${esc(r.item)}</strong>
                            <small>${esc(r.brand)}</small>
                        </div>
                    </div>
                </td>
                <td data-label="Campaign"><span class="nv-muted">${esc(r.campaign)}</span></td>
                <td data-label="Value" class="nv-ccmp-num"><strong>${esc(fmtLocal(r.usd))}</strong></td>
                <td data-label="Status"><span class="nv-pill ${statusPillClass(r.status)}">${esc(r.status)}</span></td>
                <td data-label="Actions" class="nv-ccmp-num">
                    <div class="nv-ccmp-actions">
                        <button type="button" class="nv-btn-ghost" data-rec-edit="${esc(r.id)}" style="height:30px;padding:0 11px;font-size:12px">Edit</button>
                        <button type="button" class="nv-btn-ghost nv-ccmp-btn-danger" data-rec-del="${esc(r.id)}" style="height:30px;padding:0 11px;font-size:12px">Remove</button>
                    </div>
                </td>
            </tr>
        `).join('');
        syncBadges();
    }

    recSearch.addEventListener('input', renderRecipients);
    document.getElementById('nv-ccmp-rec-reset').addEventListener('click', () => {
        recSearch.value = '';
        renderRecipients();
    });

    const recBrandSel = document.getElementById('nv-ccmp-rec-brand');
    const recItemInput = document.getElementById('nv-ccmp-rec-item');
    const recUsdInput = document.getElementById('nv-ccmp-rec-usd');
    const recLocalHint = document.getElementById('nv-ccmp-rec-local-hint');
    const recEmpSel = document.getElementById('nv-ccmp-rec-emp');
    const recEmpWrap = document.getElementById('nv-ccmp-rec-emp-wrap');
    const recEmpHint = document.getElementById('nv-ccmp-rec-emp-hint');

    function populateEmpPicker() {
        if (!recEmpSel) return;
        const grouped = new Map();
        let activeCount = 0;
        let pausedCount = 0;
        let offboardedCount = 0;
        corpEmployees.forEach((emp) => {
            const st = String(emp.status || '');
            if (st === 'Active') {
                activeCount += 1;
                const dept = String(emp.dept || 'Other');
                if (!grouped.has(dept)) grouped.set(dept, []);
                grouped.get(dept).push(emp);
            } else if (st === 'Paused') {
                pausedCount += 1;
            } else if (st === 'Offboarded') {
                offboardedCount += 1;
            }
        });
        let html = '<option value="">Select an employee to auto-fill...</option>';
        grouped.forEach((list, dept) => {
            html += `<optgroup label="${esc(dept)}">`;
            list.forEach((emp) => {
                const label = emp.title ? `${emp.name} - ${emp.title}` : emp.name;
                html += `<option value="${esc(emp.id)}">${esc(label)}</option>`;
            });
            html += '</optgroup>';
        });
        recEmpSel.innerHTML = html;
        if (recEmpHint) {
            const excl = [];
            if (pausedCount > 0) excl.push(`${pausedCount} paused`);
            if (offboardedCount > 0) excl.push(`${offboardedCount} offboarded`);
            const activePart = `${activeCount} active ${activeCount === 1 ? 'employee' : 'employees'} eligible`;
            recEmpHint.textContent = excl.length > 0 ? `${activePart} \u00b7 ${excl.join(' & ')} excluded` : activePart;
        }
    }

    if (recEmpSel) {
        recEmpSel.addEventListener('change', () => {
            const empId = recEmpSel.value;
            if (!empId) return;
            const emp = corpEmployees.find((e) => e.id === empId);
            if (!emp) return;
            const nameEl = document.getElementById('nv-ccmp-rec-name');
            const contactEl = document.getElementById('nv-ccmp-rec-contact');
            const deptSel = document.getElementById('nv-ccmp-rec-dept');
            if (nameEl) nameEl.value = emp.name || '';
            if (contactEl) contactEl.value = emp.email || emp.phone || '';
            if (deptSel && emp.dept) {
                const match = Array.from(deptSel.options).some((opt) => opt.value === emp.dept);
                if (match) deptSel.value = emp.dept;
            }
        });
    }

    function ensureBrandOption(brandName) {
        const exists = Array.from(recBrandSel.options).some((opt) => opt.value === brandName);
        if (!exists && brandName) {
            const opt = document.createElement('option');
            opt.value = brandName;
            opt.textContent = brandName;
            recBrandSel.appendChild(opt);
        }
    }
    function updateRecHint() {
        const val = parseFloat(recUsdInput.value || '0') || 0;
        recLocalHint.textContent = curCode === 'USD'
            ? `Display value: ${fmtUsd(val)}`
            : `Display value: ${fmtLocal(val)} (${fmtUsd(val)})`;
    }
    recUsdInput.addEventListener('input', updateRecHint);
    recBrandSel.addEventListener('change', () => {
        if (document.getElementById('nv-ccmp-rec-id').value) return;
        const meta = brandIndex.get(recBrandSel.value);
        if (meta) {
            recItemInput.value = `${meta.sample_item} $${recUsdInput.value || meta.default_usd}`;
        }
    });

    document.getElementById('nv-ccmp-rec-open').addEventListener('click', () => {
        document.getElementById('nv-ccmp-rec-form').reset();
        document.getElementById('nv-ccmp-rec-id').value = '';
        if (recEmpWrap) recEmpWrap.hidden = false;
        if (recEmpSel) recEmpSel.value = '';
        document.getElementById('nv-ccmp-rec-mcat').textContent = 'New recipient';
        document.getElementById('nv-ccmp-rec-mtitle').textContent = 'Add recipient';
        document.getElementById('nv-ccmp-rec-submit').textContent = 'Add recipient';
        document.getElementById('nv-ccmp-rec-status-wrap').hidden = true;
        recUsdInput.value = '50';
        const firstBrand = catalogBrands[0];
        if (firstBrand) {
            recBrandSel.value = firstBrand.name;
            recItemInput.value = `${firstBrand.sample_item} $50`;
        }
        syncCampaignOptions();
        updateRecHint();
        openModal('nv-ccmp-rec-modal');
    });

    recBody.addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-rec-edit]');
        if (editBtn) {
            const r = recipients.find((x) => x.id === editBtn.dataset.recEdit);
            if (!r) return;
            document.getElementById('nv-ccmp-rec-id').value = r.id;
            if (recEmpWrap) recEmpWrap.hidden = true;
            if (recEmpSel) recEmpSel.value = '';
            document.getElementById('nv-ccmp-rec-mcat').textContent = r.id;
            document.getElementById('nv-ccmp-rec-mtitle').textContent = 'Edit recipient';
            document.getElementById('nv-ccmp-rec-submit').textContent = 'Save recipient';
            document.getElementById('nv-ccmp-rec-name').value = r.name;
            document.getElementById('nv-ccmp-rec-contact').value = r.contact;
            ensureBrandOption(r.brand);
            recBrandSel.value = r.brand;
            recItemInput.value = r.item;
            recUsdInput.value = Number(r.usd).toFixed(2);
            syncCampaignOptions(r.campaign);
            document.getElementById('nv-ccmp-rec-status-wrap').hidden = false;
            document.getElementById('nv-ccmp-rec-status').value = r.status;
            updateRecHint();
            openModal('nv-ccmp-rec-modal');
            return;
        }
        const delBtn = e.target.closest('[data-rec-del]');
        if (delBtn) {
            const idx = recipients.findIndex((x) => x.id === delBtn.dataset.recDel);
            if (idx === -1) return;
            const removed = recipients.splice(idx, 1)[0];
            renderRecipients();
            renderDeliveries();
            toast(`Removed ${removed.name} (${removed.id}).`, 'info');
        }
    });

    document.getElementById('nv-ccmp-rec-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const editId = document.getElementById('nv-ccmp-rec-id').value;
        const name = document.getElementById('nv-ccmp-rec-name').value.trim();
        const contact = document.getElementById('nv-ccmp-rec-contact').value.trim();
        const brand = recBrandSel.value;
        const item = recItemInput.value.trim();
        const campaign = recCmpSelect.value;
        const usd = Math.max(1, parseFloat(recUsdInput.value || '0') || 0);

        if (editId) {
            const r = recipients.find((x) => x.id === editId);
            if (!r) return;
            const prevStatus = r.status;
            r.name = name;
            r.contact = contact;
            r.brand = brand;
            r.item = item;
            r.campaign = campaign;
            r.usd = usd;
            r.status = document.getElementById('nv-ccmp-rec-status').value;
            if (prevStatus !== r.status) {
                r.reason = r.status === 'Delivered'
                    ? 'Marked delivered after update'
                    : (r.status === 'Pending' ? 'Queued for dispatch' : 'Marked failed during review; resend available');
            }
            toast(`Updated ${r.name} (${r.id}).`, 'good');
        } else {
            const newRec = {
                id: nextId('DRC', recipients),
                name,
                contact,
                brand,
                item,
                campaign,
                usd,
                status: 'Pending',
                reason: 'Queued for dispatch; synced from Recipients directory',
            };
            window.nvCorpApi?.dispatch('campaigns.add_recipient', {
                id: newRec.id,
                name: newRec.name,
                contact: newRec.contact,
                brand: newRec.brand,
                item: newRec.item,
                campaign: newRec.campaign,
                usd: newRec.usd,
                status: newRec.status,
            });
            recipients.unshift(newRec);
            toast(`Added ${newRec.name} to Recipients and Delivery tracking.`, 'good');
        }

        renderRecipients();
        renderDeliveries();
        closeModal('nv-ccmp-rec-modal');
    });

    // ---- Tab 4: Delivery tracking ----
    const delBody = document.getElementById('nv-ccmp-del-body');
    const delEmpty = document.getElementById('nv-ccmp-del-empty');
    const delSearch = document.getElementById('nv-ccmp-del-search');
    let delFilter = 'All';

    function syncDeliveryFilterPills() {
        document.querySelectorAll('[data-del-filter]').forEach((b) => {
            b.classList.toggle('is-active', b.dataset.delFilter === delFilter);
        });
    }

    document.querySelectorAll('[data-del-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            delFilter = btn.dataset.delFilter;
            syncDeliveryFilterPills();
            renderDeliveries();
        });
    });

    function renderDeliveries() {
        const q = delSearch.value.trim().toLowerCase();
        const rows = recipients.filter((r) => {
            if (delFilter !== 'All' && r.status !== delFilter) return false;
            if (q && !`${r.id} ${r.name} ${r.contact} ${r.brand} ${r.item} ${r.campaign} ${r.status} ${r.reason}`.toLowerCase().includes(q)) return false;
            return true;
        });

        if (rows.length === 0) {
            delEmpty.hidden = false;
            const titleEl = document.getElementById('nv-ccmp-del-empty-title');
            const msgEl = document.getElementById('nv-ccmp-del-empty-msg');
            if (delFilter === 'Failed' && !q) {
                titleEl.textContent = 'All caught up! No failed deliveries';
                msgEl.textContent = 'Every reward dispatch has been resolved or delivered.';
            } else {
                titleEl.textContent = 'No deliveries match this filter';
                msgEl.textContent = 'Try clearing your search or switching back to All deliveries.';
            }
        } else {
            delEmpty.hidden = true;
        }

        delBody.innerHTML = rows.map((r) => {
            let actHtml = '<span class="nv-muted" style="font-size:12px">Completed</span>';
            if (r.status === 'Failed') {
                actHtml = `<button type="button" class="nv-pbtn nv-pbtn--add" data-del-resend="${esc(r.id)}" style="height:30px;padding:0 12px;font-size:12px">Resend</button>`;
            } else if (r.status === 'Pending') {
                actHtml = `<button type="button" class="nv-btn-ghost" data-del-dispatch="${esc(r.id)}" style="height:30px;padding:0 12px;font-size:12px">Mark delivered</button>`;
            }
            return `
                <tr>
                    <td data-label="Recipient">
                        <strong>${esc(r.name)}</strong>
                        <div class="nv-muted" style="font-size:12px;word-break:break-word">${esc(r.contact)}</div>
                        <div class="nv-muted" style="font-size:11px">${esc(r.id)}</div>
                    </td>
                    <td data-label="Reward">
                        <div class="nv-ord-item">
                            ${renderBrandBadge(r.brand, 32)}
                            <div class="nv-ord-item__meta">
                                <strong>${esc(r.item)}</strong>
                                <small>${esc(r.campaign)}</small>
                            </div>
                        </div>
                    </td>
                    <td data-label="Value" class="nv-ccmp-num"><strong>${esc(fmtLocal(r.usd))}</strong></td>
                    <td data-label="Status"><span class="nv-pill ${statusPillClass(r.status)}">${esc(r.status)}</span></td>
                    <td data-label="Failure reason / note" class="nv-ccmp-reason" style="color:${r.status === 'Failed' ? 'var(--nv-bad)' : 'var(--nv-muted)'}">${esc(r.reason)}</td>
                    <td data-label="Action" class="nv-ccmp-num">${actHtml}</td>
                </tr>
            `;
        }).join('');
        syncBadges();
    }

    delSearch.addEventListener('input', renderDeliveries);
    document.getElementById('nv-ccmp-del-reset').addEventListener('click', () => {
        delSearch.value = '';
        delFilter = 'All';
        syncDeliveryFilterPills();
        renderDeliveries();
    });

    function decrementCampaignFailure(campaignName) {
        const cmp = campaigns.find((c) => c.name === campaignName);
        if (!cmp || cmp.failed <= 0) return;
        cmp.failed -= 1;
        cmp.delivered = Math.min(cmp.recipients, Number(cmp.delivered) + 1);
        if (cmp.failed === 0 && cmp.delivered >= cmp.recipients) {
            cmp.status = 'Completed';
        }
        renderCampaigns();
    }

    delBody.addEventListener('click', (e) => {
        const resendBtn = e.target.closest('[data-del-resend]');
        if (resendBtn) {
            const r = recipients.find((x) => x.id === resendBtn.dataset.delResend);
            if (!r) return;
            document.getElementById('nv-ccmp-resend-rec-id').value = r.id;
            document.getElementById('nv-ccmp-resend-id').textContent = `${r.id} / ${r.campaign}`;
            document.getElementById('nv-ccmp-resend-head').innerHTML = `
                ${renderBrandBadge(r.brand, 40)}
                <div>
                    <strong style="font-size:14.5px;display:block;color:var(--nv-ink)">${esc(r.name)}</strong>
                    <small class="nv-muted">${esc(r.item)} &middot; ${esc(fmtLocal(r.usd))}</small>
                </div>
            `;
            document.getElementById('nv-ccmp-resend-reason').textContent = r.reason;
            document.getElementById('nv-ccmp-resend-contact').value = r.contact;
            openModal('nv-ccmp-resend-modal');
            return;
        }
        const dispatchBtn = e.target.closest('[data-del-dispatch]');
        if (dispatchBtn) {
            const r = recipients.find((x) => x.id === dispatchBtn.dataset.delDispatch);
            if (!r) return;
            r.status = 'Delivered';
            r.reason = `Delivered to ${r.contact}`;
            renderRecipients();
            renderDeliveries();
            toast(`Marked ${r.name}'s reward as delivered.`, 'good');
        }
    });

    document.getElementById('nv-ccmp-resend-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const id = document.getElementById('nv-ccmp-resend-rec-id').value;
        const contact = document.getElementById('nv-ccmp-resend-contact').value.trim();
        if (!contact) return;
        const r = recipients.find((x) => x.id === id);
        if (!r) return;
        const prevContact = r.contact;
        r.contact = contact;
        r.status = 'Delivered';
        r.reason = `Resent to ${contact} and delivered`;
        window.nvCorpApi?.dispatch('campaigns.resend_delivery', {
            id: r.id,
            previous_contact: prevContact,
            contact: r.contact,
            item: r.item,
            campaign: r.campaign,
            usd: r.usd,
            status: r.status,
        });
        decrementCampaignFailure(r.campaign);
        renderRecipients();
        renderDeliveries();
        closeModal('nv-ccmp-resend-modal');
        toast(`Resent ${r.item} to ${contact}. Status updated to Delivered.`, 'good');
    });

    document.getElementById('nv-ccmp-resend-all').addEventListener('click', () => {
        const failedRows = recipients.filter((r) => r.status === 'Failed');
        if (failedRows.length === 0) {
            toast('No failed deliveries left to resend.', 'info');
            return;
        }
        const failedIds = failedRows.map((r) => r.id);
        const failedTotalUsd = failedRows.reduce((s, r) => s + Number(r.usd || 0), 0);
        failedRows.forEach((r) => {
            r.status = 'Delivered';
            r.reason = `Batch resent to ${r.contact} and delivered`;
            decrementCampaignFailure(r.campaign);
        });
        window.nvCorpApi?.dispatch('campaigns.resend_all_failed', {
            count: failedRows.length,
            ids: failedIds,
            total_usd: failedTotalUsd,
        });
        renderRecipients();
        renderDeliveries();
        toast(`Resent ${failedRows.length} failed reward${failedRows.length === 1 ? '' : 's'}. All updated to Delivered.`, 'good');
    });

    document.getElementById('nv-ccmp-export-failed').addEventListener('click', () => {
        const failedRows = recipients.filter((r) => r.status === 'Failed');
        if (failedRows.length === 0) {
            toast('No failed deliveries to export.', 'info');
            return;
        }
        const csvCell = (val) => `"${String(val ?? '').replace(/"/g, '""')}"`;
        const lines = [
            ['ID', 'Name', 'Contact', 'Brand', 'Item', 'Campaign', 'USD Value', `Display Value (${curCode})`, 'Status', 'Failure Reason'],
            ...failedRows.map((r) => [
                r.id, r.name, r.contact, r.brand, r.item, r.campaign,
                Number(r.usd || 0).toFixed(2), fmtLocal(r.usd), r.status, r.reason,
            ]),
        ].map((row) => row.map(csvCell).join(',')).join('\r\n');

        const blob = new Blob([lines], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'corporate-failed-deliveries.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        toast(`Exported ${failedRows.length} failed delivery row${failedRows.length === 1 ? '' : 's'} to CSV.`, 'good');
    });

    // Initial render
    populateEmpPicker();
    updateNewDeptHint();
    renderAutomations();
    renderCampaigns();
    renderRecipients();
    renderDeliveries();
})();
</script>
