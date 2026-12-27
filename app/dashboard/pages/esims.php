<?php

declare(strict_types=1);
/**
 * My eSIMs (app/dashboard/pages/esims.php)
 * Single-USD model aligned with core/data/datasets.php (esims).
 * - Top section: Active & Ready-to-install eSIM cards with data-usage meters
 * - Interactive Install / QR Modal with deterministic SVG QR matrix + SM-DP+ & activation code copy
 * - Bottom section: All eSIM plans flush table with status filter pills & search
 */

$isConverted = ($nvActiveCur !== 'USD');
$nvEsimCatalog = nv_platform_esims(null, '../');

$nvEsims = [
    [
        'id'         => 'ESM-4108',
        'plan'       => 'Europe 10 GB',
        'region'     => 'Europe · 35 countries',
        'code'       => 'EU',
        'tone'       => 'blue',
        'iccid'      => '8944 5012 8834 0019 4281',
        'iccid_mask' => '8944 •••• •••• 4281',
        'smdp'       => 'rsp.nesvra.global',
        'activation' => 'LPA:1$rsp.nesvra.global$NV-EU10-8F2K9P',
        'purchased'  => 'Nov 18, 2026',
        'expires'    => 'Dec 18, 2026',
        'used_gb'    => 6.4,
        'total_gb'   => 10.0,
        'usd'        => 22.00,
        'status'     => 'Installed',
        'filter'     => 'active',
        'days_left'  => 25,
    ],
    [
        'id'         => 'ESM-4094',
        'plan'       => 'United States 5 GB',
        'region'     => 'United States · 5G',
        'code'       => 'US',
        'tone'       => 'orange',
        'iccid'      => '8901 2609 4412 7703 9182',
        'iccid_mask' => '8901 •••• •••• 9182',
        'smdp'       => 'rsp.nesvra.global',
        'activation' => 'LPA:1$rsp.nesvra.global$NV-US05-3M7R4Q',
        'purchased'  => 'Nov 12, 2026',
        'expires'    => 'Dec 12, 2026',
        'used_gb'    => 3.2,
        'total_gb'   => 5.0,
        'usd'        => 14.50,
        'status'     => 'Installed',
        'filter'     => 'active',
        'days_left'  => 19,
    ],
    [
        'id'         => 'ESM-4115',
        'plan'       => 'United Kingdom 3 GB',
        'region'     => 'United Kingdom · 5G',
        'code'       => 'GB',
        'tone'       => 'violet',
        'iccid'      => '8944 3001 5520 1198 6044',
        'iccid_mask' => '8944 •••• •••• 6044',
        'smdp'       => 'rsp.nesvra.global',
        'activation' => 'LPA:1$rsp.nesvra.global$NV-GB03-9K5T2W',
        'purchased'  => 'Nov 22, 2026',
        'expires'    => 'Jan 21, 2027',
        'used_gb'    => 0.0,
        'total_gb'   => 3.0,
        'usd'        => 9.00,
        'status'     => 'Not installed',
        'filter'     => 'ready',
        'days_left'  => 59,
    ],
    [
        'id'         => 'ESM-3982',
        'plan'       => 'Africa 5 GB',
        'region'     => 'Africa · 18 countries',
        'code'       => 'AF',
        'tone'       => 'emerald',
        'iccid'      => '8923 4018 7761 3340 2190',
        'iccid_mask' => '8923 •••• •••• 2190',
        'smdp'       => 'rsp.nesvra.global',
        'activation' => 'LPA:1$rsp.nesvra.global$NV-AF05-4J8N6C',
        'purchased'  => 'Oct 04, 2026',
        'expires'    => 'Nov 03, 2026',
        'used_gb'    => 4.8,
        'total_gb'   => 5.0,
        'usd'        => 18.00,
        'status'     => 'Expired',
        'filter'     => 'expired',
        'days_left'  => 0,
    ],
    [
        'id'         => 'ESM-3940',
        'plan'       => 'Global 3 GB',
        'region'     => 'Global · 120+ markets',
        'code'       => 'GL',
        'tone'       => 'teal',
        'iccid'      => '8901 1190 6623 8821 5517',
        'iccid_mask' => '8901 •••• •••• 5517',
        'smdp'       => 'rsp.nesvra.global',
        'activation' => 'LPA:1$rsp.nesvra.global$NV-GL03-7B2V5X',
        'purchased'  => 'Sep 11, 2026',
        'expires'    => 'Oct 11, 2026',
        'used_gb'    => 3.0,
        'total_gb'   => 3.0,
        'usd'        => 24.00,
        'status'     => 'Expired',
        'filter'     => 'expired',
        'days_left'  => 0,
    ],
];

$featuredEsims = array_values(array_filter(
    $nvEsims,
    static fn(array $e): bool => $e['filter'] === 'active' || $e['filter'] === 'ready'
));

$cntAll     = count($nvEsims);
$cntActive  = count(array_filter($nvEsims, static fn(array $e): bool => $e['filter'] === 'active'));
$cntReady   = count(array_filter($nvEsims, static fn(array $e): bool => $e['filter'] === 'ready'));
$cntExpired = count(array_filter($nvEsims, static fn(array $e): bool => $e['filter'] === 'expired'));

$statusCls = static fn(string $st): string => match ($st) {
    'Installed'     => 'is-good',
    'Not installed' => 'is-warn',
    default         => 'is-bad',
};

$fmtGb = static fn(float $gb): string => fmod($gb, 1.0) === 0.0
    ? number_format($gb, 0) . ' GB'
    : number_format($gb, 1) . ' GB';

$activeEsimTab = (($_GET['tab'] ?? '') === 'all') ? 'all' : 'active';
?>

<style>
.nv-esim-sec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.nv-esim-sec-head h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}
.nv-esim-sec-head small {
    font-size: 12.5px;
    color: var(--nv-muted);
    font-weight: 500;
}
.nv-esim-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: var(--nv-gap);
}
@media (max-width: 1180px) {
    .nv-esim-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 720px) {
    .nv-esim-grid { grid-template-columns: minmax(0, 1fr); }
}

.nv-esim-card {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 20px;
    border-radius: 20px;
    background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    transition: box-shadow .2s ease, transform .22s var(--nv-ease);
}
.nv-esim-card:hover {
    box-shadow: inset 0 0 0 1px rgba(255, 138, 0, 0.38), 0 14px 30px -22px rgba(15, 23, 42, 0.22);
    transform: translateY(-2px);
}
.nv-esim-card__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}
.nv-esim-card__id {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.nv-esim-badge {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    flex: none;
}
.nv-esim-card__title b {
    display: block;
    font-size: 15.5px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.25;
}
.nv-esim-card__title small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}

.nv-esim-usage {
    padding: 13px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-esim-usage__row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    font-size: 12.5px;
    margin-bottom: 8px;
}
.nv-esim-usage__row b {
    color: var(--nv-ink);
    font-weight: 600;
    font-variant-numeric: tabular-nums;
}
.nv-esim-usage__row span {
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-esim-usage .nv-meter {
    margin: 0;
    height: 8px;
    background: var(--nv-well);
}
.nv-esim-usage .nv-meter i.is-high {
    background: #DC2626;
}
.nv-esim-usage .nv-meter i.is-ready {
    background: var(--nv-muted);
}

.nv-esim-meta {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    padding-top: 2px;
}
.nv-esim-meta div {
    min-width: 0;
}
.nv-esim-meta small {
    display: block;
    font-size: 11px;
    color: var(--nv-muted);
    margin-bottom: 2px;
}
.nv-esim-meta span,
.nv-esim-meta code {
    display: block;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-esim-meta code {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 500;
}

.nv-esim-card__foot {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 8px;
    margin-top: auto;
    padding-top: 4px;
}

.nv-esim-mini-bar {
    width: 72px;
    height: 6px;
    border-radius: 99px;
    background: var(--nv-track);
    overflow: hidden;
    margin-top: 5px;
}
.nv-esim-mini-bar i {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: var(--nv-accent);
}
.nv-esim-mini-bar i.is-done { background: var(--nv-bad); }
.nv-esim-mini-bar i.is-ready { background: var(--nv-muted); }

/* Install / QR Modal */
.nv-qr-box {
    max-width: 480px;
    background: var(--nv-card);
    color: var(--nv-ink);
    padding: 0;
}
.nv-qr-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 22px 24px 16px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-qr-head h2 {
    margin: 4px 0 0;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}
.nv-qr-head p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-qr-body {
    padding: 20px 24px 22px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.nv-qr-stage {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 20px;
    border-radius: 18px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-qr-frame {
    width: 176px;
    height: 176px;
    padding: 12px;
    border-radius: 16px;
    background: #FFFFFF;
    box-shadow: 0 10px 26px -14px rgba(15, 23, 42, 0.25);
    display: grid;
    place-items: center;
}
.nv-qr-frame svg {
    width: 100%;
    height: 100%;
    display: block;
}
.nv-qr-stage small {
    font-size: 12px;
    color: var(--nv-muted);
    text-align: center;
}

.nv-qr-manual {
    display: flex;
    flex-direction: column;
    gap: 9px;
}
.nv-qr-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-qr-row__copy {
    min-width: 0;
    flex: 1;
}
.nv-qr-row__copy small {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--nv-muted);
    margin-bottom: 2px;
}
.nv-qr-row__copy code {
    display: block;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nv-qr-copy {
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    color: var(--nv-ink);
    font-size: 12px;
    font-weight: 600;
    flex: none;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.nv-qr-copy:hover {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
    color: var(--nv-accent-ink);
}

.nv-qr-steps {
    margin: 0;
    padding: 0 0 0 18px;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.55;
}
.nv-qr-steps b {
    color: var(--nv-ink);
    font-weight: 600;
}
.nv-qr-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 24px 18px;
    border-top: 1px solid var(--nv-line);
}
</style>

<div class="nv-ov" id="nv-esims-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="eSIM sections">
        <button type="button" data-esim-tab="active" role="tab" aria-selected="<?= $activeEsimTab === 'active' ? 'true' : 'false' ?>">
            Active &amp; ready
            <span class="nv-tabs__badge"><?= $cntActive + $cntReady ?></span>
        </button>
        <button type="button" data-esim-tab="all" role="tab" aria-selected="<?= $activeEsimTab === 'all' ? 'true' : 'false' ?>">
            All eSIMs
            <span class="nv-tabs__badge"><?= $cntAll ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Active & Ready eSIM Cards -->
    <div id="nv-esim-panel-active" role="tabpanel"<?= $activeEsimTab === 'active' ? '' : ' hidden' ?>>
    <section aria-label="Active and ready eSIM cards">
        <div class="nv-esim-sec-head">
            <div>
                <h2>Active &amp; ready eSIMs</h2>
                <small><?= $cntActive ?> installed, <?= $cntReady ?> ready to install</small>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-esim-buyopen" style="height:36px;padding:0 16px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Buy new eSIM
            </button>
        </div>

        <div class="nv-esim-grid">
            <?php foreach ($featuredEsims as $e):
                $pct = $e['total_gb'] > 0 ? min(100, (int) round(($e['used_gb'] / $e['total_gb']) * 100)) : 0;
                $isReady = ($e['filter'] === 'ready');
                $barClass = $isReady ? 'is-ready' : ($pct >= 85 ? 'is-high' : '');
                $payload = htmlspecialchars(json_encode($e + [
                    'used_fmt'  => $fmtGb($e['used_gb']),
                    'total_fmt' => $fmtGb($e['total_gb']),
                    'local_fmt' => nv_fmt_local((float) $e['usd']),
                    'usd_fmt'   => nv_fmt_usd((float) $e['usd']),
                ]), ENT_QUOTES, 'UTF-8');
            ?>
                <article class="nv-esim-card">
                    <div class="nv-esim-card__top">
                        <div class="nv-esim-card__id">
                            <span class="nv-esim-badge tone-<?= htmlspecialchars($e['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                <?= htmlspecialchars($e['code'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <div class="nv-esim-card__title">
                                <b><?= htmlspecialchars($e['plan'], ENT_QUOTES, 'UTF-8') ?></b>
                                <small><?= htmlspecialchars($e['region'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                        </div>
                        <span class="nv-pill <?= $statusCls($e['status']) ?>"><?= htmlspecialchars($e['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="nv-esim-usage">
                        <div class="nv-esim-usage__row">
                            <b><?= $fmtGb($e['used_gb']) ?> / <?= $fmtGb($e['total_gb']) ?> used</b>
                            <span><?= $isReady ? 'Not activated' : ($pct . '%') ?></span>
                        </div>
                        <div class="nv-meter" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= htmlspecialchars($e['plan'], ENT_QUOTES, 'UTF-8') ?> data usage">
                            <i class="<?= $barClass ?>" style="width:<?= $isReady ? 0 : $pct ?>%"></i>
                        </div>
                    </div>

                    <div class="nv-esim-meta">
                        <div>
                            <small>ICCID</small>
                            <code><?= htmlspecialchars($e['iccid_mask'], ENT_QUOTES, 'UTF-8') ?></code>
                        </div>
                        <div>
                            <small><?= $isReady ? 'Install before' : 'Expires' ?></small>
                            <span><?= htmlspecialchars($e['expires'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>

                    <div class="nv-esim-card__foot">
                        <button
                            type="button"
                            class="nv-pbtn <?= $isReady ? 'nv-pbtn--add' : 'nv-pbtn--ghost' ?>"
                            data-esim-open="<?= $payload ?>"
                        >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <?= $isReady ? 'Install / QR code' : 'View QR & details' ?>
                        </button>
                        <button
                            type="button"
                            class="nv-pbtn nv-pbtn--ghost"
                            data-esim-copy="<?= htmlspecialchars($e['iccid'], ENT_QUOTES, 'UTF-8') ?>"
                            data-esim-copy-label="ICCID copied"
                            title="Copy full ICCID"
                            aria-label="Copy full ICCID"
                            style="padding:0 12px"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    </div>

    <!-- Tab 2: All eSIM Plans Flush Table -->
    <div id="nv-esim-panel-all" role="tabpanel"<?= $activeEsimTab === 'all' ? '' : ' hidden' ?>>
    <section class="nv-card nv-card--flush" aria-label="All eSIM plans">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-esim-q" placeholder="Search plan, eSIM ID or ICCID..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <span class="nv-mkt-count">All eSIM plans: <b><?= $cntAll ?></b></span>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="eSIM status filter">
            <?php foreach ([
                ['all',     'All',              $cntAll],
                ['active',  'Active',           $cntActive],
                ['ready',   'Ready to install', $cntReady],
                ['expired', 'Expired',          $cntExpired],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-esim-filter="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-esim-table">
                <thead>
                    <tr>
                        <th>Plan &amp; eSIM ID</th>
                        <th>ICCID</th>
                        <th>Data used</th>
                        <th>Purchased</th>
                        <th>Expires</th>
                        <th class="is-right">Price</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvEsims as $e):
                        $pct = $e['total_gb'] > 0 ? min(100, (int) round(($e['used_gb'] / $e['total_gb']) * 100)) : 0;
                        $miniCls = $e['filter'] === 'ready' ? 'is-ready' : ($e['filter'] === 'expired' || $pct >= 90 ? 'is-done' : '');
                        $payload = htmlspecialchars(json_encode($e + [
                            'used_fmt'  => $fmtGb($e['used_gb']),
                            'total_fmt' => $fmtGb($e['total_gb']),
                            'local_fmt' => nv_fmt_local((float) $e['usd']),
                            'usd_fmt'   => nv_fmt_usd((float) $e['usd']),
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-esim-row
                            data-filter="<?= htmlspecialchars($e['filter'], ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($e['id'] . ' ' . $e['plan'] . ' ' . $e['region'] . ' ' . $e['iccid'] . ' ' . $e['status']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-<?= htmlspecialchars($e['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($e['plan'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($e['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="mono" data-hide-phone><?= htmlspecialchars($e['iccid_mask'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span style="font-size:12.5px;font-weight:600;color:var(--nv-ink)"><?= $fmtGb($e['used_gb']) ?> / <?= $fmtGb($e['total_gb']) ?></span>
                                <div class="nv-esim-mini-bar" aria-hidden="true">
                                    <i class="<?= $miniCls ?>" style="width:<?= $e['filter'] === 'ready' ? 0 : $pct ?>%"></i>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($e['purchased'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($e['expires'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $e['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $e['usd']) ?></small><?php endif; ?>
                            </td>
                            <td><span class="nv-pill <?= $statusCls($e['status']) ?>"><?= htmlspecialchars($e['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <button type="button" class="nv-link-pill" data-esim-open="<?= $payload ?>" style="height:32px;padding:0 12px;font-size:12px">
                                    <?= $e['filter'] === 'ready' ? 'Install / QR' : 'Details' ?>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-esim-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching eSIM plans</b>
            <p>Try a different search term or switch back to all eSIM statuses.</p>
            <button type="button" class="nv-link-pill" id="nv-esim-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-esim-foot">
            <span id="nv-esim-info"></span>
            <span class="nv-mono" style="font-size:11.5px">All prices billed in USD</span>
        </div>
    </section>
    </div>

    <p class="nv-ord-spent-line">
        Install eSIMs over a stable Wi-Fi connection before departure. Once activated, keep data roaming enabled for your travel line only.
    </p>

</div>

<!-- Interactive Install / QR Modal -->
<div class="nv-qmodal" id="nv-esim-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-qr-box" role="dialog" aria-modal="true" aria-labelledby="nv-qm-plan">
        <div class="nv-qr-head">
            <div>
                <span class="nv-pill is-warn" id="nv-em-status">Not installed</span>
                <h2 id="nv-qm-plan">eSIM Plan</h2>
                <p id="nv-em-sub">Plan details</p>
            </div>
            <button type="button" class="nv-qmodal__close" id="nv-em-close" aria-label="Close modal" style="position:static;background:var(--nv-card-2);color:var(--nv-ink)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-qr-body">
            <div class="nv-qr-stage">
                <div class="nv-qr-frame" id="nv-em-qr" aria-label="eSIM installation QR code"></div>
                <small id="nv-em-hint">Scan with your phone camera or inside Settings, then Cellular, then Add eSIM.</small>
            </div>

            <div class="nv-qr-manual">
                <div class="nv-qr-row">
                    <div class="nv-qr-row__copy">
                        <small>SM-DP+ Address</small>
                        <code id="nv-em-smdp">rsp.nesvra.global</code>
                    </div>
                    <button type="button" class="nv-qr-copy" id="nv-em-copy-smdp">Copy</button>
                </div>

                <div class="nv-qr-row">
                    <div class="nv-qr-row__copy">
                        <small>Activation Code</small>
                        <code id="nv-em-act">LPA:1$...</code>
                    </div>
                    <button type="button" class="nv-qr-copy" id="nv-em-copy-act">Copy</button>
                </div>

                <div class="nv-qr-row">
                    <div class="nv-qr-row__copy">
                        <small>ICCID</small>
                        <code id="nv-em-iccid">8944 ...</code>
                    </div>
                    <button type="button" class="nv-qr-copy" id="nv-em-copy-iccid">Copy</button>
                </div>
            </div>

            <ol class="nv-qr-steps">
                <li>Connect to <b>Wi-Fi</b> before starting setup.</li>
                <li>Open <b>Settings &gt; Mobile / Cellular &gt; Add eSIM</b> and scan the QR code or paste the manual details.</li>
                <li>Label the line as <b>NESVRA Travel</b> and turn on data roaming when you land.</li>
            </ol>
        </div>

        <div class="nv-qr-foot" style="flex-wrap:wrap;gap:10px">
            <span class="nv-mono" id="nv-em-id" style="font-size:12px">ESM-0000</span>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <select id="nv-em-wallet" class="nv-mkt-sort" style="height:36px;font-size:12px" aria-label="Pay from wallet"></select>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-em-topup" style="height:36px;padding:0 14px;font-size:12.5px">Top up +1 GB</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-em-done" style="height:36px;padding:0 18px">Done</button>
            </div>
        </div>
    </div>
</div>

<!-- Buy New Travel eSIM Modal (hydrated from app/data/esim.php) -->
<div class="nv-qmodal" id="nv-esim-buy-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-qr-box" role="dialog" aria-modal="true" aria-labelledby="nv-eb-title" style="max-width:480px">
        <div class="nv-qr-head">
            <div>
                <span class="nv-pill is-info">Travel eSIM</span>
                <h2 id="nv-eb-title">Buy travel eSIM plan</h2>
                <p>Instant QR delivery billed from your wallet</p>
            </div>
            <button type="button" class="nv-qmodal__close" id="nv-eb-close" aria-label="Close" style="position:static;background:var(--nv-card-2);color:var(--nv-ink)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="nv-qr-body">
            <div>
                <label class="nv-field__label" for="nv-eb-plan">Destination plan</label>
                <select id="nv-eb-plan" class="nv-input" style="width:100%">
                    <?php foreach (array_slice($nvEsimCatalog, 0, 12) as $ep):
                        $epUsd = (float) ($ep['price'] ?? 15.0);
                        $epLbl = (string) ($ep['name'] ?? 'Travel eSIM') . ' (' . (int) ($ep['days'] ?? 30) . 'd) - ' . nv_fmt_local($epUsd);
                    ?>
                        <option value="<?= htmlspecialchars((string) ($ep['slug'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-usd="<?= htmlspecialchars(number_format($epUsd, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>" data-name="<?= htmlspecialchars((string) ($ep['name'] ?? 'Travel eSIM'), ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($epLbl, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="nv-field__label" for="nv-eb-wallet">Pay from wallet</label>
                <select id="nv-eb-wallet" class="nv-input" style="width:100%"></select>
                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--nv-muted);margin-top:6px">
                    <span id="nv-eb-bal">Available: ...</span>
                    <span id="nv-eb-debit">Debit: ...</span>
                </div>
                <div id="nv-eb-warn" style="color:#B91C1C;font-size:12px;margin-top:6px;font-weight:600" hidden></div>
            </div>
        </div>
        <div class="nv-qr-foot">
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-eb-cancel" style="height:38px;padding:0 16px">Cancel</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-eb-confirm" style="height:38px;padding:0 18px">Buy eSIM now</button>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-esim-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';

    const rows = Array.from(document.querySelectorAll('[data-esim-row]'));
    const qInput = document.getElementById('nv-esim-q');
    const filterBtns = Array.from(document.querySelectorAll('button[data-esim-filter]'));
    const tableEl = document.getElementById('nv-esim-table');
    const emptyEl = document.getElementById('nv-esim-empty');
    const footEl = document.getElementById('nv-esim-foot');
    const infoEl = document.getElementById('nv-esim-info');
    const toast = document.getElementById('nv-esim-toast');
    let toastTimer;

    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    // Tostra underline tab switching
    const panelActive = document.getElementById('nv-esim-panel-active');
    const panelAll = document.getElementById('nv-esim-panel-all');
    const esimTabBtns = Array.from(document.querySelectorAll('[data-esim-tab]'));

    function switchEsimTab(t) {
        const isAll = t === 'all';
        if (panelActive) panelActive.hidden = isAll;
        if (panelAll) panelAll.hidden = !isAll;
        esimTabBtns.forEach((b) => {
            b.setAttribute('aria-selected', b.dataset.esimTab === t ? 'true' : 'false');
        });
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isAll) u.searchParams.set('tab', 'all');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }

    esimTabBtns.forEach((b) => {
        b.addEventListener('click', () => switchEsimTab(b.dataset.esimTab));
    });

    async function copyText(text, msg) {
        try {
            await navigator.clipboard.writeText(text);
        } catch (err) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); } catch (e) {}
            ta.remove();
        }
        showToast(msg);
    }

    // Table Filtering
    let curFilter = 'all';

    function renderTable() {
        const q = (qInput && qInput.value ? qInput.value : '').trim().toLowerCase();
        let shown = 0;

        rows.forEach((r) => {
            const ok = (curFilter === 'all' || r.dataset.filter === curFilter) && (!q || (r.dataset.q || '').includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });

        const has = shown > 0;
        if (tableEl) tableEl.style.display = has ? '' : 'none';
        if (emptyEl) emptyEl.hidden = has;
        if (footEl) footEl.style.display = has ? '' : 'none';
        if (has && infoEl) {
            infoEl.innerHTML = `Showing <b>${shown}</b> of <b>${rows.length}</b> eSIM plans`;
        }
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            curFilter = btn.dataset.esimFilter;
            filterBtns.forEach((x) => {
                const act = x === btn;
                x.classList.toggle('is-active', act);
                x.setAttribute('aria-selected', act ? 'true' : 'false');
            });
            renderTable();
        });
    });

    if (qInput) qInput.addEventListener('input', renderTable);
    const resetBtn = document.getElementById('nv-esim-reset');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (qInput) qInput.value = '';
            curFilter = 'all';
            filterBtns.forEach((x, i) => {
                x.classList.toggle('is-active', i === 0);
                x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
            });
            renderTable();
        });
    }
    renderTable();

    // Direct card copy buttons
    document.querySelectorAll('[data-esim-copy]').forEach((btn) => {
        btn.addEventListener('click', () => {
            copyText(btn.dataset.esimCopy || '', btn.dataset.esimCopyLabel || 'Copied');
        });
    });

    // Crisp deterministic SVG QR-style matrix generator (21x21 with real finder & timing patterns)
    function buildQrSvg(seedStr) {
        const size = 21;
        const grid = Array.from({ length: size }, () => Array(size).fill(0));
        const reserved = Array.from({ length: size }, () => Array(size).fill(false));

        function placeFinder(r0, c0) {
            for (let dr = -1; dr <= 7; dr++) {
                for (let dc = -1; dc <= 7; dc++) {
                    const r = r0 + dr;
                    const c = c0 + dc;
                    if (r < 0 || r >= size || c < 0 || c >= size) continue;
                    reserved[r][c] = true;
                    const inOuter = dr >= 0 && dr <= 6 && dc >= 0 && dc <= 6;
                    const onBorder = dr === 0 || dr === 6 || dc === 0 || dc === 6;
                    const inCenter = dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4;
                    grid[r][c] = (inOuter && (onBorder || inCenter)) ? 1 : 0;
                }
            }
        }

        placeFinder(0, 0);
        placeFinder(0, size - 7);
        placeFinder(size - 7, 0);

        // Timing patterns
        for (let i = 8; i < size - 8; i++) {
            reserved[6][i] = true;
            grid[6][i] = i % 2 === 0 ? 1 : 0;
            reserved[i][6] = true;
            grid[i][6] = i % 2 === 0 ? 1 : 0;
        }

        // Deterministic PRNG seeded from activation code
        let h = 2166136261;
        for (let i = 0; i < seedStr.length; i++) {
            h ^= seedStr.charCodeAt(i);
            h = Math.imul(h, 16777619);
        }
        const nextBit = () => {
            h ^= h << 13;
            h ^= h >>> 17;
            h ^= h << 5;
            return (h >>> 0) & 1;
        };

        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                if (!reserved[r][c]) {
                    grid[r][c] = nextBit();
                }
            }
        }

        let rects = '';
        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                if (grid[r][c]) {
                    rects += `<rect x="${c}" y="${r}" width="1" height="1" rx="0.16" fill="#151515"/>`;
                }
            }
        }
        return `<svg viewBox="0 0 ${size} ${size}" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">${rects}</svg>`;
    }

    // Install / QR Modal
    const modal = document.getElementById('nv-esim-modal');
    const emStatus = document.getElementById('nv-em-status');
    const emPlan = document.getElementById('nv-qm-plan');
    const emSub = document.getElementById('nv-em-sub');
    const emQr = document.getElementById('nv-em-qr');
    const emHint = document.getElementById('nv-em-hint');
    const emSmdp = document.getElementById('nv-em-smdp');
    const emAct = document.getElementById('nv-em-act');
    const emIccid = document.getElementById('nv-em-iccid');
    const emId = document.getElementById('nv-em-id');

    let currentEsim = null;

    function openModal(data) {
        if (!modal) return;
        currentEsim = data;
        if (emPlan) emPlan.textContent = data.plan || 'eSIM Plan';
        if (emSub) emSub.textContent = `${data.region || ''} · ${data.used_fmt || '0 GB'} / ${data.total_fmt || '0 GB'} used · Expires ${data.expires || ''}`;
        if (emStatus) {
            emStatus.textContent = data.status || 'Active';
            emStatus.className = 'nv-pill ' + (data.status === 'Installed' ? 'is-good' : (data.status === 'Not installed' ? 'is-warn' : 'is-bad'));
        }
        if (emSmdp) emSmdp.textContent = data.smdp || 'rsp.nesvra.global';
        if (emAct) emAct.textContent = data.activation || '';
        if (emIccid) emIccid.textContent = data.iccid || '';
        if (emId) emId.textContent = data.id || '';
        if (emQr) emQr.innerHTML = buildQrSvg(data.activation || data.id || 'NESVRA');
        if (emHint) {
            emHint.textContent = data.status === 'Expired'
                ? 'This plan has expired. Keep these details for your records or buy a new travel plan.'
                : 'Scan with your phone camera or inside Settings > Cellular > Add eSIM.';
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-esim-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                openModal(JSON.parse(btn.dataset.esimOpen || '{}'));
            } catch (e) {}
        });
    });

    const emClose = document.getElementById('nv-em-close');
    const emDone = document.getElementById('nv-em-done');
    const emCopySmdp = document.getElementById('nv-em-copy-smdp');
    const emCopyAct = document.getElementById('nv-em-copy-act');
    const emCopyIccid = document.getElementById('nv-em-copy-iccid');

    if (emClose) emClose.addEventListener('click', closeModal);
    if (emDone) emDone.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) closeModal(); });

    if (emCopySmdp) {
        emCopySmdp.addEventListener('click', () => {
            if (currentEsim) copyText(currentEsim.smdp, 'SM-DP+ address copied');
        });
    }
    if (emCopyAct) {
        emCopyAct.addEventListener('click', () => {
            if (currentEsim) copyText(currentEsim.activation, 'Activation code copied');
        });
    }
    if (emCopyIccid) {
        emCopyIccid.addEventListener('click', () => {
            if (currentEsim) copyText(currentEsim.iccid, 'ICCID copied');
        });
    }

    // eSIM Top-up & Buy New eSIM wallet wiring
    const ws = window.nvCustomerWallets;
    const emWalSel = document.getElementById('nv-em-wallet');
    const emTopupBtn = document.getElementById('nv-em-topup');
    const buyModal = document.getElementById('nv-esim-buy-modal');
    const buyOpenBtn = document.getElementById('nv-esim-buyopen');
    const buyCloseBtn = document.getElementById('nv-eb-close');
    const buyCancelBtn = document.getElementById('nv-eb-cancel');
    const buyPlanSel = document.getElementById('nv-eb-plan');
    const buyWalSel = document.getElementById('nv-eb-wallet');
    const buyBalEl = document.getElementById('nv-eb-bal');
    const buyDebEl = document.getElementById('nv-eb-debit');
    const buyWarnEl = document.getElementById('nv-eb-warn');
    const buyConfirmBtn = document.getElementById('nv-eb-confirm');

    if (ws) {
        if (emWalSel) ws.syncSelect(emWalSel, ws.defaultCode);
        if (buyWalSel) ws.syncSelect(buyWalSel, ws.defaultCode);
    }

    if (emTopupBtn) {
        emTopupBtn.addEventListener('click', async () => {
            if (!currentEsim) return;
            const walCode = emWalSel ? emWalSel.value : (ws ? ws.defaultCode : 'NGN');
            const usd = 5.0;
            if (ws && !ws.canAfford(usd, walCode)) {
                showToast(`Insufficient balance in ${walCode} wallet`);
                return;
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, walCode) : usd;
            emTopupBtn.disabled = true;
            try {
                await window.nvCustomerApi?.dispatch('esim.topup', {
                    esim_id: currentEsim.id,
                    add_gb: 1,
                    amount_usd: usd,
                    wallet: walCode,
                    amount_native: nativeAmt,
                });
                if (ws) {
                    ws.debitUsd(usd, walCode);
                    if (emWalSel) ws.syncSelect(emWalSel, walCode);
                    if (buyWalSel) ws.syncSelect(buyWalSel, walCode);
                }
                showToast(`Added +1 GB to ${currentEsim.plan} (${walCode} wallet)`);
            } catch (err) {
                showToast((err && err.message) || 'Top-up failed');
            } finally {
                emTopupBtn.disabled = false;
            }
        });
    }

    function syncBuyUi() {
        if (!buyPlanSel || !buyWalSel || !ws) return;
        const opt = buyPlanSel.options[buyPlanSel.selectedIndex];
        const usd = Number((opt && opt.dataset.usd) || 15);
        const code = buyWalSel.value || ws.defaultCode;
        const w = ws.get(code);
        const debit = ws.nativeFromUsd(usd, code);
        const ok = ws.canAfford(usd, code);
        if (buyBalEl) buyBalEl.textContent = 'Available: ' + ws.fmtNative(w ? w.amount : 0, code);
        if (buyDebEl) buyDebEl.textContent = 'Debit: ' + ws.fmtNative(debit, code);
        if (buyWarnEl) {
            buyWarnEl.hidden = ok;
            buyWarnEl.textContent = ok ? '' : `Insufficient ${code} wallet balance. Choose another wallet or add funds.`;
        }
        if (buyConfirmBtn) buyConfirmBtn.disabled = !ok;
    }

    const closeBuy = () => {
        if (!buyModal) return;
        buyModal.classList.remove('is-open');
        buyModal.setAttribute('aria-hidden', 'true');
    };
    if (buyOpenBtn && buyModal) {
        buyOpenBtn.addEventListener('click', () => {
            if (ws && buyWalSel) ws.syncSelect(buyWalSel, buyWalSel.value || ws.defaultCode);
            syncBuyUi();
            buyModal.classList.add('is-open');
            buyModal.setAttribute('aria-hidden', 'false');
        });
    }
    if (buyCloseBtn) buyCloseBtn.addEventListener('click', closeBuy);
    if (buyCancelBtn) buyCancelBtn.addEventListener('click', closeBuy);
    if (buyModal) buyModal.addEventListener('click', (e) => { if (e.target === buyModal) closeBuy(); });
    if (buyPlanSel) buyPlanSel.addEventListener('change', syncBuyUi);
    if (buyWalSel) buyWalSel.addEventListener('change', syncBuyUi);
    if (buyConfirmBtn) {
        buyConfirmBtn.addEventListener('click', async () => {
            const opt = buyPlanSel && buyPlanSel.options[buyPlanSel.selectedIndex];
            if (!opt) return;
            const usd = Number(opt.dataset.usd || 15);
            const planName = opt.dataset.name || 'Travel eSIM';
            const slug = opt.value || '';
            const walCode = buyWalSel ? buyWalSel.value : (ws ? ws.defaultCode : 'NGN');
            if (ws && !ws.canAfford(usd, walCode)) {
                syncBuyUi();
                return;
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, walCode) : usd;
            buyConfirmBtn.disabled = true;
            try {
                await window.nvCustomerApi?.dispatch('esim.buy', {
                    slug,
                    plan: planName,
                    amount_usd: usd,
                    wallet: walCode,
                    amount_native: nativeAmt,
                });
                if (ws) {
                    ws.debitUsd(usd, walCode);
                    if (emWalSel) ws.syncSelect(emWalSel, walCode);
                    if (buyWalSel) ws.syncSelect(buyWalSel, walCode);
                }
                showToast(`Purchased ${planName} from ${walCode} wallet`);
                closeBuy();
            } catch (err) {
                showToast((err && err.message) || 'eSIM purchase failed');
                syncBuyUi();
            }
        });
    }
})();
</script>
