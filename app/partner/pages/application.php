<?php

declare(strict_types=1);
/**
 * Partner Programmes & Onboarding (app/partner/pages/application.php)
 * Covers 3 partner tracks (Affiliate, White-label storefront, Reseller partner),
 * preview-mode White-label review switcher, contextual compliance banners,
 * Reseller application modal, and 5-step KYB & DNS onboarding timeline.
 */

$papE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$papIsPreview = (trim((string) ($nvPartApi['endpoint_base'] ?? '')) === '');
$papWlStatus = (string) ($nvPartWlStatus ?? 'In review');
$papProfile = function_exists('nv_part_get_profile') ? nv_part_get_profile() : [];
$papOrg = (string) ($papProfile['org'] ?? 'Partner');
$papTenantId = (string) ($papProfile['tenant_id'] ?? '');
$papProgrammes = nv_part_get_programmes();
$papTimeline = function_exists('nv_part_get_timeline') ? nv_part_get_timeline() : [];
$papCurCode = (string) ($nvPartCurrency ?? ($nvPartCurMeta['code'] ?? 'USD'));

$papStatusMeta = static function (string $status): array {
    $norm = strtolower(trim($status));
    if (in_array($norm, ['approved', 'active', 'live', 'verified'], true)) {
        return ['class' => 'is-good', 'label' => $status];
    }
    if (in_array($norm, ['in review', 'applied', 'pending'], true)) {
        return ['class' => 'is-info', 'label' => $status];
    }
    if (in_array($norm, ['more info needed', 'action needed', 'paused'], true)) {
        return ['class' => 'is-warn', 'label' => $status];
    }
    if (in_array($norm, ['declined', 'rejected', 'suspended'], true)) {
        return ['class' => 'is-bad', 'label' => $status];
    }
    return ['class' => 'is-info', 'label' => $status];
};

$papTrackIcon = static function (string $id): string {
    return match ($id) {
        'affiliate' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'white_label' => '<rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>',
        default => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
    };
};

$papTrackTone = static function (string $id): string {
    return match ($id) {
        'affiliate' => 'emerald',
        'white_label' => 'blue',
        default => 'orange',
    };
};

$papDoneSteps = count(array_filter($papTimeline, static fn(array $s): bool => ($s['state'] ?? '') === 'done'));
$papTotalSteps = count($papTimeline);
$papProgressPct = $papTotalSteps > 0 ? (int) round(($papDoneSteps / $papTotalSteps) * 100) : 0;

$papVolumeOptions = [
    [
        'value' => '5k-15k',
        'label' => nv_part_fmt(5000) . ' to ' . nv_part_fmt(15000) . ' / month',
    ],
    [
        'value' => '15k-50k',
        'label' => nv_part_fmt(15000) . ' to ' . nv_part_fmt(50000) . ' / month',
    ],
    [
        'value' => '50k-150k',
        'label' => nv_part_fmt(50000) . ' to ' . nv_part_fmt(150000) . ' / month',
    ],
    [
        'value' => '150k-plus',
        'label' => nv_part_fmt(150000) . '+ / month',
    ],
];

$papWlMeta = $papStatusMeta($papWlStatus);
?>

<style>
.nv-pap {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Header */
.nv-pap-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pap-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-pap-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pap-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pap-head__meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pap-tenant {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 28px;
    padding: 0 11px;
    border-radius: 999px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line-2);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

/* Preview Review Switcher (only rendered when endpoint_base === '') */
.nv-pap-preview {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px 16px;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1.5px dashed rgba(255, 138, 0, 0.58);
    background: rgba(255, 138, 0, 0.07);
}
html[data-theme="dark"] .nv-pap-preview {
    border-color: rgba(255, 157, 38, 0.5);
    background: rgba(255, 138, 0, 0.11);
}
.nv-pap-preview__label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-accent-text, #c26500);
}
.nv-pap-preview__badge {
    display: inline-flex;
    align-items: center;
    height: 22px;
    padding: 0 8px;
    border-radius: 999px;
    background: #ff8a00;
    color: #fff;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
}
.nv-pap-preview__btns {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}
.nv-pap-swbtn {
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12px;
    font-weight: 600;
    transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-pap-swbtn:hover {
    border-color: #ff8a00;
    color: var(--nv-accent-text, #c26500);
}
.nv-pap-swbtn.is-active {
    background: #151515;
    border-color: #151515;
    color: #ffffff;
}
html[data-theme="dark"] .nv-pap-swbtn.is-active {
    background: #ff8a00;
    border-color: #ff8a00;
    color: #ffffff;
}

/* Contextual Compliance Banners */
.nv-pap-banner {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 18px 20px;
    border-radius: var(--nv-radius, 18px);
    border: 1px solid transparent;
}
.nv-pap-banner--warn {
    background: rgba(245, 158, 11, 0.09);
    border-color: rgba(245, 158, 11, 0.34);
}
html[data-theme="dark"] .nv-pap-banner--warn {
    background: rgba(245, 158, 11, 0.12);
    border-color: rgba(245, 189, 92, 0.32);
}
.nv-pap-banner--good {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    background: rgba(22, 163, 74, 0.09);
    border-color: rgba(22, 163, 74, 0.28);
}
html[data-theme="dark"] .nv-pap-banner--good {
    background: rgba(22, 163, 74, 0.14);
    border-color: rgba(116, 214, 138, 0.3);
}
.nv-pap-banner__top {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    min-width: 0;
    flex: 1 1 300px;
}
.nv-pap-banner__ico {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    flex: none;
}
.nv-pap-banner--warn .nv-pap-banner__ico {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}
.nv-pap-banner--good .nv-pap-banner__ico {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}
.nv-pap-banner__title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pap-banner__desc {
    margin: 4px 0 0;
    font-size: 13px;
    line-height: 1.48;
    color: var(--nv-ink-2);
}
.nv-pap-banner__acts {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pap-reply {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pap-input,
.nv-pap-select,
.nv-pap-textarea {
    width: 100%;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13.5px;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-pap-input,
.nv-pap-select {
    height: 40px;
    padding: 0 13px;
}
.nv-pap-textarea {
    min-height: 92px;
    padding: 11px 13px;
    resize: vertical;
    line-height: 1.45;
}
.nv-pap-input:focus,
.nv-pap-select:focus,
.nv-pap-textarea:focus {
    outline: none;
    border-color: #2b5bff;
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-pap-reply .nv-pap-input {
    flex: 1 1 280px;
    width: auto;
    height: 40px;
}

/* 3-Track Programmes Grid */
.nv-pap-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}
.nv-pap-track {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 20px;
    transition: transform .2s var(--nv-ease), box-shadow .2s ease;
}
.nv-pap-track:hover {
    transform: translateY(-2px);
    box-shadow: inset 0 0 0 1px var(--nv-line-2), 0 18px 34px -24px rgba(15, 23, 42, 0.28);
}
html[data-theme="dark"] .nv-pap-track:hover {
    box-shadow: inset 0 0 0 1px var(--nv-line-2), 0 18px 34px -22px rgba(0, 0, 0, 0.72);
}
.nv-pap-track__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.nv-pap-ticon {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    flex: none;
}
.nv-pap-ticon--emerald { background: rgba(10, 143, 94, 0.12); color: #0a8f5e; }
.nv-pap-ticon--blue    { background: rgba(43, 91, 255, 0.12); color: #2b5bff; }
.nv-pap-ticon--orange  { background: rgba(255, 138, 0, 0.13); color: #d97000; }
html[data-theme="dark"] .nv-pap-ticon--emerald { background: rgba(116, 214, 138, 0.16); color: #74d68a; }
html[data-theme="dark"] .nv-pap-ticon--blue    { background: rgba(143, 188, 242, 0.16); color: #8fbcf2; }
html[data-theme="dark"] .nv-pap-ticon--orange  { background: rgba(255, 176, 77, 0.16); color: #ffb04d; }

.nv-pap-track__name {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: -0.015em;
}
.nv-pap-track__desc {
    margin: 5px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.5;
}
.nv-pap-perks {
    list-style: none;
    margin: 0;
    padding: 12px 0 0;
    border-top: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
}
.nv-pap-perks li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.4;
}
.nv-pap-perks svg {
    width: 15px;
    height: 15px;
    margin-top: 1px;
    color: var(--nv-good);
    flex: none;
}
.nv-pap-track__note {
    padding: 9px 11px;
    border-radius: 10px;
    background: var(--nv-info-soft);
    color: var(--nv-info);
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
}
.nv-pap-track__foot {
    padding-top: 4px;
    margin-top: auto;
}
.nv-pap-track__btn {
    width: 100%;
    height: 40px;
    justify-content: center;
}

/* 5-Step KYB & DNS Onboarding Timeline */
.nv-pap-tlcard__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px 16px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-pap-tlcard__title {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pap-tlcard__sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-pap-prog {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 180px;
}
.nv-pap-prog__bar {
    flex: 1;
    height: 7px;
    border-radius: 999px;
    background: var(--nv-track);
    overflow: hidden;
}
.nv-pap-prog__fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #0a8f5e 0%, #22c55e 100%);
    transition: width .35s var(--nv-ease);
}
.nv-pap-prog__txt {
    font-size: 12px;
    font-weight: 700;
    color: var(--nv-ink-2);
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.nv-pap-tl {
    list-style: none;
    margin: 0;
    padding: 20px 22px 22px;
    display: flex;
    flex-direction: column;
}
.nv-pap-step {
    position: relative;
    display: grid;
    grid-template-columns: 36px minmax(0, 1fr);
    gap: 14px;
    padding-bottom: 22px;
}
.nv-pap-step:last-child {
    padding-bottom: 0;
}
.nv-pap-step::before {
    content: "";
    position: absolute;
    left: 17px;
    top: 34px;
    bottom: 2px;
    width: 2px;
    background: var(--nv-line-2);
}
.nv-pap-step:last-child::before {
    display: none;
}
.nv-pap-step.is-done::before {
    background: rgba(22, 163, 74, 0.45);
}
html[data-theme="dark"] .nv-pap-step.is-done::before {
    background: rgba(116, 214, 138, 0.38);
}

.nv-pap-node {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    position: relative;
    z-index: 1;
    flex: none;
    margin-left: 1px;
}
.nv-pap-step.is-done .nv-pap-node {
    background: var(--nv-good-soft);
    color: var(--nv-good);
    border: 1.5px solid rgba(22, 163, 74, 0.35);
}
html[data-theme="dark"] .nv-pap-step.is-done .nv-pap-node {
    border-color: rgba(116, 214, 138, 0.4);
}
.nv-pap-step.is-current .nv-pap-node {
    background: #ff8a00;
    color: #fff;
    box-shadow: 0 0 0 5px rgba(255, 138, 0, 0.2), 0 0 0 9px rgba(255, 138, 0, 0.08);
}
.nv-pap-step.is-current .nv-pap-node::after {
    content: "";
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #fff;
}
.nv-pap-step.is-pending .nv-pap-node {
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line-2);
    color: var(--nv-muted);
    font-size: 12px;
    font-weight: 700;
}

.nv-pap-step__body {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px 16px;
    padding: 4px 0 0;
}
.nv-pap-step__copy {
    min-width: 0;
    flex: 1 1 260px;
}
.nv-pap-step__top {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pap-step__title {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pap-step.is-pending .nv-pap-step__title {
    color: var(--nv-muted);
}
.nv-pap-step__meta {
    display: inline-flex;
    align-items: center;
    height: 22px;
    padding: 0 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: var(--nv-card-2);
    color: var(--nv-muted);
}
.nv-pap-step.is-done .nv-pap-step__meta {
    background: var(--nv-good-soft);
    color: var(--nv-good);
}
.nv-pap-step.is-current .nv-pap-step__meta {
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text, #c26500);
}
.nv-pap-step__desc {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.48;
}
.nv-pap-step__cta {
    flex: none;
    height: 36px;
    padding: 0 14px;
    font-size: 12.5px;
}

/* Reseller Application Modal */
.nv-pap-modal {
    position: fixed;
    inset: 0;
    z-index: 125;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-pap-modal[hidden] {
    display: none;
}
.nv-pap-mbox {
    width: 100%;
    max-width: 500px;
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-pap-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-pap-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-pap-mhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-pap-mtitle {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pap-msub {
    margin: 5px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.nv-pap-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 16px;
}
.nv-pap-field label {
    display: block;
    margin-bottom: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pap-field__err {
    margin: 5px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}
.nv-pap-mfoot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 6px;
}

@media (max-width: 1040px) {
    .nv-pap-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 720px) {
    .nv-pap-grid {
        grid-template-columns: 1fr;
    }
    .nv-pap-title {
        font-size: 21px;
    }
    .nv-pap-reply .nv-pap-input,
    .nv-pap-reply .nv-pbtn {
        width: 100%;
    }
    .nv-pap-banner--good .nv-pap-banner__acts {
        width: 100%;
    }
    .nv-pap-banner--good .nv-pap-banner__acts .nv-pbtn {
        flex: 1 1 auto;
    }
}
</style>

<div class="nv-pap" id="nv-pap-page">
    <!-- Header -->
    <div class="nv-pap-head" style="justify-content:flex-end">
        <div class="nv-pap-head__meta">
            <?php if ($papTenantId !== ''): ?>
                <span class="nv-pap-tenant">Tenant <?= $papE($papTenantId) ?></span>
            <?php endif; ?>
            <span class="nv-pill <?= $papE($papWlMeta['class']) ?>">White-label: <?= $papE($papWlMeta['label']) ?></span>
        </div>
    </div>

    <!-- Preview Review Switcher (strictly shown only when endpoint_base === '') -->
    <?php if ($papIsPreview): ?>
        <div class="nv-pap-preview" role="region" aria-label="Preview white-label review status switcher">
            <div class="nv-pap-preview__label">
                <span class="nv-pap-preview__badge">Preview</span>
                <span>Simulate white-label review state:</span>
            </div>
            <div class="nv-pap-preview__btns">
                <?php foreach (['In review', 'More info needed', 'Approved'] as $stOption): ?>
                    <?php $isCurrentSt = (strcasecmp($papWlStatus, $stOption) === 0); ?>
                    <button
                        type="button"
                        class="nv-pap-swbtn<?= $isCurrentSt ? ' is-active' : '' ?>"
                        data-pap-wl-switch="<?= $papE($stOption) ?>"
                        aria-pressed="<?= $isCurrentSt ? 'true' : 'false' ?>">
                        <?= $papE($stOption) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Contextual Compliance Action Banner -->
    <?php if ($papWlStatus === 'More info needed'): ?>
        <section class="nv-pap-banner nv-pap-banner--warn" aria-label="Compliance action required">
            <div class="nv-pap-banner__top">
                <span class="nv-pap-banner__ico" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                </span>
                <div>
                    <h2 class="nv-pap-banner__title">Compliance requested additional verification</h2>
                    <p class="nv-pap-banner__desc">
                        Share a link to your updated business registration document, storefront preview, or DNS confirmation note so Risk &amp; Compliance can resume reviewing <?= $papE($papOrg) ?>.
                    </p>
                </div>
            </div>
            <form class="nv-pap-reply" id="nv-pap-compliance-form" novalidate>
                <label for="nv-pap-reply-input" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">Compliance reply or document link</label>
                <input
                    type="text"
                    id="nv-pap-reply-input"
                    class="nv-pap-input"
                    placeholder="Paste document link or add a compliance note (e.g. https://... or DNS record added)"
                    required>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-pap-reply-btn" style="height:40px;padding:0 18px">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    Send reply
                </button>
            </form>
            <p class="nv-pap-field__err" id="nv-pap-reply-err" hidden></p>
        </section>
    <?php elseif ($papWlStatus === 'Approved'): ?>
        <section class="nv-pap-banner nv-pap-banner--good" aria-label="White-label storefront approved">
            <div class="nv-pap-banner__top">
                <span class="nv-pap-banner__ico" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </span>
                <div>
                    <h2 class="nv-pap-banner__title">White-label storefront approved and ready</h2>
                    <p class="nv-pap-banner__desc">
                        All KYB checks and domain validations for <?= $papE($papOrg) ?> are complete. Configure your enabled divisions or customize your live storefront theme.
                    </p>
                </div>
            </div>
            <div class="nv-pap-banner__acts">
                <a href="index.php?page=tenant" class="nv-pbtn nv-pbtn--ghost" style="height:38px;padding:0 15px">Open storefront</a>
                <a href="index.php?page=branding" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Customize branding</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- 3-Track Partner Programmes Grid -->
    <section class="nv-pap-grid" aria-label="Partner programmes">
        <?php foreach ($papProgrammes as $prog):
            $pId = (string) ($prog['id'] ?? 'reseller');
            $pName = (string) ($prog['name'] ?? '');
            $pStatus = (string) ($prog['status'] ?? 'Not started');
            $pSummary = (string) ($prog['summary'] ?? '');
            $pPerks = is_array($prog['perks'] ?? null) ? $prog['perks'] : [];
            $pCta = (string) ($prog['cta'] ?? 'Open');
            $pHref = (string) ($prog['href'] ?? '#');
            $pMeta = $papStatusMeta($pStatus);
            $isReseller = ($pId === 'reseller' || $pHref === '#apply-reseller');
            $btnClass = ($pId === 'affiliate')
                ? 'nv-pbtn nv-pbtn--ghost nv-pap-track__btn'
                : 'nv-pbtn nv-pbtn--add nv-pap-track__btn';
        ?>
            <article class="nv-card nv-pap-track" data-pap-card="<?= $papE($pId) ?>">
                <div class="nv-pap-track__head">
                    <span class="nv-pap-ticon nv-pap-ticon--<?= $papE($papTrackTone($pId)) ?>" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <?= $papTrackIcon($pId) ?>
                        </svg>
                    </span>
                    <span class="nv-pill <?= $papE($pMeta['class']) ?>" data-pap-status="<?= $papE($pId) ?>"><?= $papE($pMeta['label']) ?></span>
                </div>

                <div>
                    <h2 class="nv-pap-track__name"><?= $papE($pName) ?></h2>
                    <p class="nv-pap-track__desc"><?= $papE($pSummary) ?></p>
                </div>

                <?php if (!empty($pPerks)): ?>
                    <ul class="nv-pap-perks">
                        <?php foreach ($pPerks as $perk): ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span><?= $papE($perk) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="nv-pap-track__note" data-pap-note="<?= $papE($pId) ?>" hidden></div>

                <div class="nv-pap-track__foot">
                    <?php if ($isReseller): ?>
                        <button
                            type="button"
                            class="<?= $papE($btnClass) ?>"
                            data-pap-open-reseller
                            id="nv-pap-reseller-btn">
                            <?= $papE($pCta) ?>
                        </button>
                    <?php else: ?>
                        <a href="<?= $papE($pHref) ?>" class="<?= $papE($btnClass) ?>">
                            <?= $papE($pCta) ?>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <!-- 5-Step KYB & DNS Onboarding Timeline -->
    <section class="nv-card nv-card--flush" aria-labelledby="nv-pap-tl-heading">
        <div class="nv-pap-tlcard__head">
            <div>
                <h2 class="nv-pap-tlcard__title" id="nv-pap-tl-heading">KYB &amp; DNS onboarding timeline</h2>
                <p class="nv-pap-tlcard__sub">Track every verification checkpoint from initial application to white-label storefront launch.</p>
            </div>
            <div class="nv-pap-prog" aria-label="Onboarding progress">
                <div class="nv-pap-prog__bar" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $papTotalSteps ?>" aria-valuenow="<?= $papDoneSteps ?>">
                    <div class="nv-pap-prog__fill" style="width:<?= $papProgressPct ?>%"></div>
                </div>
                <span class="nv-pap-prog__txt"><?= $papDoneSteps ?> of <?= $papTotalSteps ?> done</span>
            </div>
        </div>

        <ol class="nv-pap-tl">
            <?php foreach ($papTimeline as $step):
                $sNum = (int) ($step['step'] ?? 0);
                $sTitle = (string) ($step['title'] ?? '');
                $sMeta = (string) ($step['meta'] ?? '');
                $sState = (string) ($step['state'] ?? 'pending');
                if (!in_array($sState, ['done', 'current', 'pending'], true)) {
                    $sState = 'pending';
                }
                $sDesc = (string) ($step['desc'] ?? '');
                $sHref = (string) ($step['href'] ?? '');
            ?>
                <li class="nv-pap-step is-<?= $papE($sState) ?>"<?= $sState === 'current' ? ' aria-current="step"' : '' ?>>
                    <span class="nv-pap-node" aria-hidden="true">
                        <?php if ($sState === 'done'): ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        <?php elseif ($sState === 'pending'): ?>
                            <?= $sNum ?>
                        <?php endif; ?>
                    </span>

                    <div class="nv-pap-step__body">
                        <div class="nv-pap-step__copy">
                            <div class="nv-pap-step__top">
                                <h3 class="nv-pap-step__title"><?= $papE($sTitle) ?></h3>
                                <?php if ($sMeta !== ''): ?>
                                    <span class="nv-pap-step__meta"><?= $papE($sMeta) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($sDesc !== ''): ?>
                                <p class="nv-pap-step__desc"><?= $papE($sDesc) ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($sState === 'current' && $sHref !== ''): ?>
                            <a href="<?= $papE($sHref) ?>" class="nv-pbtn nv-pbtn--add nv-pap-step__cta">
                                Verify DNS domain
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
</div>

<!-- Apply for Reseller Modal -->
<div class="nv-pap-modal" id="nv-pap-reseller-modal" role="dialog" aria-modal="true" aria-labelledby="nv-pap-reseller-title" hidden>
    <div class="nv-pap-mbox">
        <div class="nv-pap-minner">
            <div class="nv-pap-mhead">
                <div>
                    <h3 class="nv-pap-mtitle" id="nv-pap-reseller-title">Apply for Reseller partner</h3>
                    <p class="nv-pap-msub">Share your distribution profile to unlock wholesale API pricing and priority settlement rails.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-pap-close style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <form class="nv-pap-form" id="nv-pap-reseller-form" novalidate>
                <div class="nv-pap-field">
                    <label for="nv-pap-volume">Expected monthly volume (<?= $papE($papCurCode) ?>)</label>
                    <select id="nv-pap-volume" name="monthly_volume" class="nv-pap-select" required>
                        <option value="">Select expected volume</option>
                        <?php foreach ($papVolumeOptions as $opt): ?>
                            <option value="<?= $papE($opt['value']) ?>"><?= $papE($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="nv-pap-field">
                    <label for="nv-pap-countries">Target countries</label>
                    <input
                        type="text"
                        id="nv-pap-countries"
                        name="target_countries"
                        class="nv-pap-input"
                        placeholder="e.g. Ghana, Nigeria, Kenya, United Kingdom"
                        required>
                </div>

                <div class="nv-pap-field">
                    <label for="nv-pap-notes">Business note</label>
                    <textarea
                        id="nv-pap-notes"
                        name="notes"
                        class="nv-pap-textarea"
                        placeholder="Briefly describe your sales channels, storefront setup, or API integration timeline."
                        required></textarea>
                </div>

                <p class="nv-pap-field__err" id="nv-pap-reseller-err" hidden></p>

                <div class="nv-pap-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" data-pap-close style="height:38px;padding:0 16px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-pap-reseller-submit" style="height:38px;padding:0 18px">Submit application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const isPreview = <?= $papIsPreview ? 'true' : 'false' ?>;
    const tenantId = <?= json_encode($papTenantId, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    function notify(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    // 1. Preview Review Status Switcher
    document.querySelectorAll('[data-pap-wl-switch]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextStatus = btn.getAttribute('data-pap-wl-switch') || 'In review';
            document.cookie = `nv_partner_wl_status=${encodeURIComponent(nextStatus)}; path=/; max-age=31536000; SameSite=Lax`;
            window.location.reload();
        });
    });

    // 2. Inline Compliance Reply Form ("More info needed")
    const compForm = document.getElementById('nv-pap-compliance-form');
    const compInput = document.getElementById('nv-pap-reply-input');
    const compBtn = document.getElementById('nv-pap-reply-btn');
    const compErr = document.getElementById('nv-pap-reply-err');

    if (compForm && compInput && compBtn) {
        compForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const replyText = compInput.value.trim();
            if (!replyText) {
                if (compErr) {
                    compErr.textContent = 'Please enter a document link or response message before sending.';
                    compErr.hidden = false;
                }
                compInput.focus();
                return;
            }
            if (compErr) compErr.hidden = true;
            compBtn.disabled = true;
            const origHtml = compBtn.innerHTML;
            compBtn.textContent = 'Sending...';

            try {
                const res = window.nvPartnerApi
                    ? await window.nvPartnerApi.dispatch('application.submit_info', {
                        tenant_id: tenantId,
                        programme: 'white_label',
                        message: replyText,
                    })
                    : { ok: true };

                if (!res || res.ok === false) {
                    const fe = (window.nvPartnerUi && typeof window.nvPartnerUi.applyFieldErrors === 'function')
                        ? window.nvPartnerUi.applyFieldErrors(compForm, res && res.fieldErrors)
                        : '';
                    if (compErr) {
                        compErr.textContent = fe || (res && res.error) || 'Could not submit your compliance reply. Please try again.';
                        compErr.hidden = false;
                    }
                    compBtn.disabled = false;
                    compBtn.innerHTML = origHtml;
                    return;
                }

                if (isPreview) {
                    document.cookie = `nv_partner_wl_status=${encodeURIComponent('In review')}; path=/; max-age=31536000; SameSite=Lax`;
                }
                notify('Compliance reply sent. Status updated to In review.');
                setTimeout(() => window.location.reload(), 450);
            } catch (err) {
                if (compErr) {
                    compErr.textContent = 'Network error while sending reply. Please try again.';
                    compErr.hidden = false;
                }
                compBtn.disabled = false;
                compBtn.innerHTML = origHtml;
            }
        });
    }

    // 3. Apply for Reseller Modal
    const modal = document.getElementById('nv-pap-reseller-modal');
    const openBtn = document.getElementById('nv-pap-reseller-btn');
    const form = document.getElementById('nv-pap-reseller-form');
    const volEl = document.getElementById('nv-pap-volume');
    const countriesEl = document.getElementById('nv-pap-countries');
    const notesEl = document.getElementById('nv-pap-notes');
    const errEl = document.getElementById('nv-pap-reseller-err');
    const submitBtn = document.getElementById('nv-pap-reseller-submit');

    function openModal() {
        if (!modal) return;
        modal.hidden = false;
        if (errEl) errEl.hidden = true;
        setTimeout(() => { if (volEl) volEl.focus(); }, 30);
    }

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
    }

    if (openBtn) {
        openBtn.addEventListener('click', () => {
            if (openBtn.disabled) return;
            openModal();
        });
    }
    document.querySelectorAll('[data-pap-close]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    if (form && submitBtn) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const monthlyVolume = volEl ? volEl.value.trim() : '';
            const monthlyLabel = (volEl && volEl.selectedIndex > 0) ? volEl.options[volEl.selectedIndex].text : monthlyVolume;
            const targetCountries = countriesEl ? countriesEl.value.trim() : '';
            const notes = notesEl ? notesEl.value.trim() : '';

            if (!monthlyVolume || !targetCountries || !notes) {
                if (errEl) {
                    errEl.textContent = 'Please complete expected monthly volume, target countries, and your business note.';
                    errEl.hidden = false;
                }
                return;
            }
            if (errEl) errEl.hidden = true;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';

            try {
                const res = window.nvPartnerApi
                    ? await window.nvPartnerApi.dispatch('application.apply_programme', {
                        tenant_id: tenantId,
                        programme: 'reseller',
                        monthly_volume: monthlyVolume,
                        target_countries: targetCountries,
                        notes,
                    })
                    : { ok: true };

                if (!res || res.ok === false) {
                    const fe = (window.nvPartnerUi && typeof window.nvPartnerUi.applyFieldErrors === 'function')
                        ? window.nvPartnerUi.applyFieldErrors(form, res && res.fieldErrors)
                        : '';
                    if (errEl) {
                        errEl.textContent = fe || (res && res.error) || 'Could not submit application. Please try again.';
                        errEl.hidden = false;
                    }
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Submit application';
                    return;
                }

                // Update Reseller card live
                const statusPill = document.querySelector('[data-pap-status="reseller"]');
                if (statusPill) {
                    statusPill.className = 'nv-pill is-info';
                    statusPill.textContent = 'In review';
                }
                const noteBox = document.querySelector('[data-pap-note="reseller"]');
                if (noteBox) {
                    noteBox.textContent = `Applied for ${targetCountries} (${monthlyLabel}). Partnerships review in progress.`;
                    noteBox.hidden = false;
                }
                if (openBtn) {
                    openBtn.className = 'nv-pbtn nv-pbtn--ghost nv-pap-track__btn';
                    openBtn.textContent = 'Applied';
                    openBtn.disabled = true;
                }

                form.reset();
                closeModal();
                notify('Reseller partner application submitted and is now in review.');
            } catch (err) {
                if (errEl) {
                    errEl.textContent = 'Network error while submitting application. Please try again.';
                    errEl.hidden = false;
                }
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit application';
            }
        });
    }
})();
</script>
