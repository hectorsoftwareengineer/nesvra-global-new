<?php

declare(strict_types=1);
/**
 * Developer Integration Checklist & Go-Live Readiness (app/developer/pages/checklist.php)
 * Tracks sandbox setup, testing, reliability, and go-live requirements with localStorage persistence.
 */
$dckProfile = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dckOrg = (string) ($dckProfile['org'] ?? 'Developer org');
$dckEnv = (string) ($dckProfile['env'] ?? 'Sandbox');
$dckProdStatus = (string) ($dckProfile['prod_status'] ?? 'Not requested');

$dckItems = is_array($nvDevChecklist ?? null) ? $nvDevChecklist : [];
$dckTotal = isset($nvDevChecklistTotal) ? (int) $nvDevChecklistTotal : count($dckItems);
$dckDone = isset($nvDevChecklistDone)
    ? (int) $nvDevChecklistDone
    : count(array_filter($dckItems, static fn(array $c): bool => !empty($c['done'])));

$dckRequiredTotal = count(array_filter($dckItems, static fn(array $c): bool => !empty($c['required'])));
$dckRequiredDone = count(array_filter($dckItems, static fn(array $c): bool => !empty($c['required']) && !empty($c['done'])));
$dckReady = ($dckRequiredTotal > 0 && $dckRequiredDone >= $dckRequiredTotal);
$dckPct = $dckTotal > 0 ? (int) round(($dckDone / $dckTotal) * 100) : 0;

$dckCategories = ['Setup', 'Testing', 'Reliability', 'Go-live'];
$dckCatCounts = [];
foreach ($dckCategories as $catName) {
    $dckCatCounts[$catName] = 0;
}
$dckDefaultsMap = [];
foreach ($dckItems as $item) {
    $itemId = (string) ($item['id'] ?? '');
    $itemCat = (string) ($item['category'] ?? 'Setup');
    $dckDefaultsMap[$itemId] = !empty($item['done']);
    $dckCatCounts[$itemCat] = ($dckCatCounts[$itemCat] ?? 0) + 1;
}

$dckEsc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$dckDefaultsJson = json_encode(
    $dckDefaultsMap,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?: '{}';
?>

<style>
.nv-dck-page {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dck-hero {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dck-hero__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.nv-dck-hero__heading {
    min-width: 240px;
    flex: 1;
}

.nv-dck-hero__eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.nv-dck-env {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dck-hero__title {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    line-height: 1.25;
}

.nv-dck-hero__sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dck-hero__actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dck-hero__progress {
    padding-top: 2px;
}

.nv-dck-hero__progress .nv-meter {
    height: 10px;
    margin: 0 0 10px;
}

.nv-dck-hero__progress .nv-meter i {
    transition: width 0.35s var(--nv-ease), background-color 0.25s ease;
}

.nv-dck-hero__progress.is-ready .nv-meter i {
    background: var(--nv-brand-emerald);
}

.nv-dck-meter-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dck-meter-meta strong {
    color: var(--nv-ink);
    font-weight: 600;
}

.nv-dck-pct {
    font-family: var(--nv-mono);
    font-weight: 600;
    color: var(--nv-ink);
}

.nv-dck-stats {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dck-filter-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.nv-dck-pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dck-filter-meta {
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dck-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.nv-dck-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 20px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 16px;
    transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
}

.nv-dck-row:hover {
    border-color: var(--nv-line-2);
}

.nv-dck-row.is-done {
    background: var(--nv-surface);
}

.nv-dck-row[hidden] {
    display: none !important;
}

.nv-dck-row__left {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    min-width: 0;
    flex: 1;
}

.nv-dck-check {
    position: relative;
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    margin-top: 2px;
    cursor: pointer;
}

.nv-dck-check input {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    opacity: 0;
    cursor: pointer;
}

.nv-dck-check__box {
    width: 22px;
    height: 22px;
    border-radius: 7px;
    border: 1.8px solid var(--nv-line-2);
    background: var(--nv-card);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.12s ease;
    pointer-events: none;
}

.nv-dck-check__box svg {
    width: 13px;
    height: 13px;
    opacity: 0;
    transform: scale(0.75);
    transition: opacity 0.14s ease, transform 0.14s ease;
}

.nv-dck-check:hover .nv-dck-check__box {
    border-color: var(--nv-accent);
}

.nv-dck-check input:checked + .nv-dck-check__box {
    background: var(--nv-brand-emerald);
    border-color: var(--nv-brand-emerald);
}

.nv-dck-check input:checked + .nv-dck-check__box svg {
    opacity: 1;
    transform: scale(1);
}

.nv-dck-check input:focus-visible + .nv-dck-check__box {
    outline: 2px solid var(--nv-brand-blue);
    outline-offset: 2px;
}

.nv-dck-row__body {
    min-width: 0;
    flex: 1;
}

.nv-dck-row__head {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dck-row__title {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.35;
    cursor: pointer;
    transition: color 0.15s ease;
}

.nv-dck-row.is-done .nv-dck-row__title {
    color: var(--nv-muted);
    text-decoration: line-through;
    text-decoration-color: var(--nv-line-2);
}

.nv-dck-row__sub {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dck-cat {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    border: 1px solid var(--nv-line);
}

.nv-dck-row__right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.nv-dck-open {
    height: 34px;
    padding: 0 14px;
    font-size: 12.5px;
    white-space: nowrap;
}

.nv-dck-empty {
    padding: 36px 20px;
    text-align: center;
    background: var(--nv-card);
    border: 1px dashed var(--nv-line-2);
    border-radius: 16px;
    color: var(--nv-muted);
    font-size: 13.5px;
}

@media (max-width: 680px) {
    .nv-dck-hero {
        padding: 18px;
    }

    .nv-dck-row {
        flex-direction: column;
        align-items: stretch;
        padding: 15px 16px;
    }

    .nv-dck-row__right {
        justify-content: flex-end;
        padding-left: 38px;
    }
}
</style>

<div class="nv-ov nv-dck-page" id="nv-dck-page">

    <!-- Hero Progress Card -->
    <section class="nv-card nv-dck-hero" aria-label="Go-live readiness progress">
        <div class="nv-dck-hero__top">
            <div class="nv-dck-hero__heading">
                <div class="nv-dck-hero__eyebrow">
                    <span
                        class="nv-pill <?= $dckReady ? 'is-good' : 'is-warn' ?>"
                        id="nv-dck-status-pill"
                        role="status"
                        aria-live="polite"
                    ><?= $dckReady ? 'Ready for production review' : 'In progress' ?></span>
                    <span class="nv-dck-env"><?= $dckEsc($dckOrg) ?> &middot; <?= $dckEsc($dckEnv) ?></span>
                    <span class="nv-dck-env">Production: <?= $dckEsc($dckProdStatus) ?></span>
                </div>
                <h2 class="nv-dck-hero__title">
                    <span id="nv-dck-count-text"><?= $dckDone ?> of <?= $dckTotal ?> steps completed</span>
                </h2>
                <p class="nv-dck-hero__sub" id="nv-dck-hero-sub">
                    <?= $dckReady
                        ? 'All required integration checks are complete. Submit your application for production review.'
                        : 'Complete every required step in sandbox before requesting production API access.' ?>
                </p>
            </div>

            <div class="nv-dck-hero__actions">
                <button
                    type="button"
                    class="nv-btn-ghost"
                    id="nv-dck-reset"
                    style="height:40px;padding:0 16px;font-size:13px"
                >Reset to defaults</button>
                <a
                    href="index.php?page=apps&amp;tab=production"
                    class="nv-pbtn nv-pbtn--add"
                    style="height:40px;padding:0 18px;font-size:13px"
                >Request production access</a>
            </div>
        </div>

        <div class="nv-dck-hero__progress<?= $dckReady ? ' is-ready' : '' ?>" id="nv-dck-progress-wrap">
            <div
                class="nv-meter"
                role="progressbar"
                id="nv-dck-progressbar"
                aria-label="Integration checklist completion"
                aria-valuemin="0"
                aria-valuemax="<?= $dckTotal ?>"
                aria-valuenow="<?= $dckDone ?>"
            >
                <i id="nv-dck-meter-fill" style="width:<?= $dckPct ?>%"></i>
            </div>
            <div class="nv-dck-meter-meta">
                <div class="nv-dck-stats">
                    <span>Required: <strong id="nv-dck-req-text"><?= $dckRequiredDone ?>/<?= $dckRequiredTotal ?></strong></span>
                    <span id="nv-dck-remaining-text">
                        <?= ($dckRequiredTotal - $dckRequiredDone) === 0
                            ? 'No required steps remaining'
                            : ($dckRequiredTotal - $dckRequiredDone) . ' required remaining' ?>
                    </span>
                </div>
                <span class="nv-dck-pct" id="nv-dck-pct"><?= $dckPct ?>%</span>
            </div>
        </div>
    </section>

    <!-- Category Filter Pills -->
    <div class="nv-dck-filter-bar">
        <div class="nv-dck-pills" role="group" aria-label="Filter checklist by category">
            <button type="button" class="nv-mkt-tab is-active" data-dck-cat="all" aria-pressed="true">
                All <span data-dck-cat-count="all"><?= $dckTotal ?></span>
            </button>
            <?php foreach ($dckCategories as $catName): ?>
                <button
                    type="button"
                    class="nv-mkt-tab"
                    data-dck-cat="<?= $dckEsc($catName) ?>"
                    aria-pressed="false"
                >
                    <?= $dckEsc($catName) ?>
                    <span data-dck-cat-count="<?= $dckEsc($catName) ?>"><?= (int) ($dckCatCounts[$catName] ?? 0) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
        <div class="nv-dck-filter-meta" id="nv-dck-filter-meta">
            Showing <?= $dckTotal ?> of <?= $dckTotal ?> steps
        </div>
    </div>

    <!-- Interactive Checklist Rows -->
    <div class="nv-dck-list" id="nv-dck-list">
        <?php foreach ($dckItems as $item):
            $id = (string) ($item['id'] ?? '');
            $title = (string) ($item['title'] ?? '');
            $sub = (string) ($item['sub'] ?? '');
            $page = (string) ($item['page'] ?? 'overview');
            $tab = trim((string) ($item['tab'] ?? ''));
            $done = !empty($item['done']);
            $cat = (string) ($item['category'] ?? 'Setup');
            $required = !empty($item['required']);
            $inputId = 'nv-dck-cb-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
            $href = 'index.php?page=' . rawurlencode($page) . ($tab !== '' ? '&tab=' . rawurlencode($tab) : '');
        ?>
            <article
                class="nv-dck-row<?= $done ? ' is-done' : '' ?>"
                data-dck-row
                data-id="<?= $dckEsc($id) ?>"
                data-cat="<?= $dckEsc($cat) ?>"
                data-required="<?= $required ? '1' : '0' ?>"
            >
                <div class="nv-dck-row__left">
                    <label class="nv-dck-check" for="<?= $dckEsc($inputId) ?>">
                        <input
                            type="checkbox"
                            id="<?= $dckEsc($inputId) ?>"
                            data-dck-toggle
                            data-id="<?= $dckEsc($id) ?>"
                            <?= $done ? 'checked' : '' ?>
                            aria-label="Mark &quot;<?= $dckEsc($title) ?>&quot; as completed"
                        >
                        <span class="nv-dck-check__box" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                    </label>

                    <div class="nv-dck-row__body">
                        <div class="nv-dck-row__head">
                            <label class="nv-dck-row__title" for="<?= $dckEsc($inputId) ?>"><?= $dckEsc($title) ?></label>
                            <span class="nv-pill <?= $required ? 'is-info' : 'is-warn' ?>"><?= $required ? 'Required' : 'Optional' ?></span>
                            <span class="nv-dck-cat"><?= $dckEsc($cat) ?></span>
                        </div>
                        <p class="nv-dck-row__sub"><?= $dckEsc($sub) ?></p>
                    </div>
                </div>

                <div class="nv-dck-row__right">
                    <a href="<?= $dckEsc($href) ?>" class="nv-btn-ghost nv-dck-open">
                        Open
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" style="margin-left:6px" aria-hidden="true">
                            <line x1="7" y1="17" x2="17" y2="7" />
                            <polyline points="7 7 17 7 17 17" />
                        </svg>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="nv-dck-empty" id="nv-dck-empty" hidden>
        No checklist items match this category.
    </div>

</div>

<script>
(() => {
    'use strict';

    const STORAGE_KEY = 'nv_dev_checklist_v1';
    const defaults = <?= $dckDefaultsJson ?>;
    const rows = Array.from(document.querySelectorAll('#nv-dck-list [data-dck-row]'));
    const filterBtns = Array.from(document.querySelectorAll('[data-dck-cat]'));
    const countTextEl = document.getElementById('nv-dck-count-text');
    const heroSubEl = document.getElementById('nv-dck-hero-sub');
    const statusPillEl = document.getElementById('nv-dck-status-pill');
    const progressWrapEl = document.getElementById('nv-dck-progress-wrap');
    const progressBarEl = document.getElementById('nv-dck-progressbar');
    const meterFillEl = document.getElementById('nv-dck-meter-fill');
    const pctEl = document.getElementById('nv-dck-pct');
    const reqTextEl = document.getElementById('nv-dck-req-text');
    const remainingTextEl = document.getElementById('nv-dck-remaining-text');
    const filterMetaEl = document.getElementById('nv-dck-filter-meta');
    const emptyEl = document.getElementById('nv-dck-empty');
    const resetBtn = document.getElementById('nv-dck-reset');

    let activeCat = 'all';

    function loadSaved() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return {};
            const parsed = JSON.parse(raw);
            return (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) ? parsed : {};
        } catch (e) {
            return {};
        }
    }

    function saveState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    function currentState() {
        const state = {};
        rows.forEach((row) => {
            const id = row.dataset.id || '';
            const cb = row.querySelector('[data-dck-toggle]');
            if (id && cb) {
                state[id] = Boolean(cb.checked);
            }
        });
        return state;
    }

    function hydrateFromStorage() {
        const saved = loadSaved();
        rows.forEach((row) => {
            const id = row.dataset.id || '';
            const cb = row.querySelector('[data-dck-toggle]');
            if (!id || !cb) return;
            const isDone = Object.prototype.hasOwnProperty.call(saved, id)
                ? Boolean(saved[id])
                : Boolean(defaults[id]);
            cb.checked = isDone;
            row.classList.toggle('is-done', isDone);
        });
    }

    function syncSpotlight(doneCount, totalCount, isReady) {
        document.querySelectorAll('.nv-side__spot-copy b').forEach((el) => {
            const txt = el.textContent || '';
            if (/go-live checklist/i.test(txt)) {
                el.textContent = 'Go-live checklist: ' + doneCount + '/' + totalCount;
            }
        });
        document.querySelectorAll('.nv-side__spot-copy small').forEach((el) => {
            const txt = el.textContent || '';
            if (isReady && (/complete steps|production/i.test(txt))) {
                el.textContent = 'Ready for production review';
            } else if (!isReady && /ready for production review/i.test(txt)) {
                el.textContent = 'Complete steps for production';
            }
        });
    }

    function syncUI() {
        const total = rows.length;
        let done = 0;
        let reqTotal = 0;
        let reqDone = 0;
        const catTotals = {};

        rows.forEach((row) => {
            const cb = row.querySelector('[data-dck-toggle]');
            const isDone = Boolean(cb && cb.checked);
            const isReq = row.dataset.required === '1';
            const cat = row.dataset.cat || '';

            row.classList.toggle('is-done', isDone);
            if (isDone) done++;
            if (isReq) {
                reqTotal++;
                if (isDone) reqDone++;
            }
            if (cat) {
                catTotals[cat] = (catTotals[cat] || 0) + 1;
            }
        });

        const pct = total > 0 ? Math.round((done / total) * 100) : 0;
        const isReady = reqTotal > 0 && reqDone >= reqTotal;
        const reqRemaining = Math.max(0, reqTotal - reqDone);

        if (countTextEl) countTextEl.textContent = done + ' of ' + total + ' steps completed';
        if (pctEl) pctEl.textContent = pct + '%';
        if (meterFillEl) meterFillEl.style.width = pct + '%';
        if (progressBarEl) {
            progressBarEl.setAttribute('aria-valuemax', String(total));
            progressBarEl.setAttribute('aria-valuenow', String(done));
        }
        if (progressWrapEl) progressWrapEl.classList.toggle('is-ready', isReady);

        if (statusPillEl) {
            statusPillEl.textContent = isReady ? 'Ready for production review' : 'In progress';
            statusPillEl.classList.toggle('is-good', isReady);
            statusPillEl.classList.toggle('is-warn', !isReady);
        }

        if (heroSubEl) {
            heroSubEl.textContent = isReady
                ? 'All required integration checks are complete. Submit your application for production review.'
                : 'Complete every required step in sandbox before requesting production API access.';
        }

        if (reqTextEl) reqTextEl.textContent = reqDone + '/' + reqTotal;
        if (remainingTextEl) {
            remainingTextEl.textContent = reqRemaining === 0
                ? 'No required steps remaining'
                : reqRemaining + ' required remaining';
        }

        document.querySelectorAll('[data-dck-cat-count]').forEach((badge) => {
            const key = badge.dataset.dckCatCount || '';
            badge.textContent = key === 'all' ? String(total) : String(catTotals[key] || 0);
        });

        syncSpotlight(done, total, isReady);
        applyFilter();
    }

    function applyFilter() {
        let shown = 0;
        rows.forEach((row) => {
            const cat = row.dataset.cat || '';
            const visible = activeCat === 'all' || cat === activeCat;
            row.hidden = !visible;
            if (visible) shown++;
        });

        filterBtns.forEach((btn) => {
            const isActive = (btn.dataset.dckCat || 'all') === activeCat;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        if (filterMetaEl) {
            filterMetaEl.textContent = 'Showing ' + shown + ' of ' + rows.length + ' steps';
        }
        if (emptyEl) {
            emptyEl.hidden = shown > 0;
        }
    }

    rows.forEach((row) => {
        const cb = row.querySelector('[data-dck-toggle]');
        if (!cb) return;
        cb.addEventListener('change', () => {
            const id = cb.dataset.id || '';
            const done = Boolean(cb.checked);
            saveState(currentState());
            syncUI();
            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                window.nvDevApi.dispatch('checklist.toggle', { id, done }).catch(() => {});
            }
        });
    });

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCat = btn.dataset.dckCat || 'all';
            applyFilter();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch (e) {}
            rows.forEach((row) => {
                const id = row.dataset.id || '';
                const cb = row.querySelector('[data-dck-toggle]');
                if (!id || !cb) return;
                const def = Boolean(defaults[id]);
                cb.checked = def;
                row.classList.toggle('is-done', def);
            });
            syncUI();
            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                window.nvDevApi.dispatch('checklist.reset', { ids: Object.keys(defaults) }).catch(() => {});
            }
            if (typeof window.nvToast === 'function') {
                window.nvToast('Checklist reset to default status.');
            }
        });
    }

    hydrateFromStorage();
    syncUI();
})();
</script>
