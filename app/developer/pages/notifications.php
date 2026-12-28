<?php

declare(strict_types=1);
/**
 * Developer Alerts & Events Inbox (app/developer/pages/notifications.php)
 * Searchable, filterable alerts inbox with detail modal, localStorage read state, and badge sync.
 */
$dnotItems = is_array($nvDevNotifs ?? null) ? $nvDevNotifs : [];
$dnotTotal = count($dnotItems);
$dnotUnreadInit = count(array_filter($dnotItems, static fn(array $n): bool => !empty($n['unread'])));

$dnotCatMeta = [
    'webhooks' => 'Webhooks',
    'keys'     => 'API Keys',
    'limits'   => 'Limits',
    'system'   => 'System',
];

$dnotCatCounts = ['webhooks' => 0, 'keys' => 0, 'limits' => 0, 'system' => 0];
$dnotSeedMap = [];
foreach ($dnotItems as $item) {
    $id = (string) ($item['id'] ?? '');
    $cat = strtolower((string) ($item['cat'] ?? 'system'));
    $dnotSeedMap[$id] = !empty($item['unread']);
    $dnotCatCounts[$cat] = ($dnotCatCounts[$cat] ?? 0) + 1;
}

$dnotEsc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');

$dnotSevPill = static fn(string $sev): string => match ($sev) {
    'bad'  => 'is-bad',
    'warn' => 'is-warn',
    'good' => 'is-good',
    default => 'is-info',
};

$dnotSevLabel = static fn(string $sev): string => match ($sev) {
    'bad'  => 'Critical',
    'warn' => 'Warning',
    'good' => 'Resolved',
    default => 'Notice',
};

$dnotIconSvg = static fn(string $cat): string => match (strtolower($cat)) {
    'webhooks' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    'keys'     => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
    'limits'   => '<path d="M12 2v4"/><path d="m16.2 7.8 2.9-2.9"/><path d="M18 12h4"/><path d="M4.93 19.07 7.76 16.24"/><path d="M2 12h4"/><path d="m4.93 4.93 2.83 2.83"/><circle cx="12" cy="12" r="3"/>',
    default    => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
};

$dnotSeedJson = json_encode(
    $dnotSeedMap,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?: '{}';
?>

<style>
.nv-dnot-page {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dnot-head-copy h2 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dnot-head-copy p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dnot-list {
    display: flex;
    flex-direction: column;
}

.nv-dnot-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--nv-line);
    cursor: pointer;
    transition: background-color 0.15s ease;
    position: relative;
}

.nv-dnot-row:last-child {
    border-bottom: 0;
}

.nv-dnot-row:hover {
    background: var(--nv-card-2);
}

.nv-dnot-row:focus-visible {
    outline: 2px solid var(--nv-brand-blue);
    outline-offset: -2px;
}

.nv-dnot-row.is-unread {
    background: rgba(43, 91, 255, 0.045);
}

.nv-dnot-row.is-unread:hover {
    background: rgba(43, 91, 255, 0.08);
}

html[data-theme="dark"] .nv-dnot-row.is-unread {
    background: rgba(96, 165, 250, 0.08);
}

html[data-theme="dark"] .nv-dnot-row.is-unread:hover {
    background: rgba(96, 165, 250, 0.13);
}

.nv-dnot-row[hidden] {
    display: none !important;
}

.nv-dnot-row__main {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    min-width: 0;
    flex: 1;
}

.nv-dnot-ico-wrap {
    position: relative;
    flex: 0 0 auto;
    margin-top: 1px;
}

.nv-dnot-ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}

.nv-dnot-ico.tone-orange {
    background: rgba(255, 138, 0, 0.14);
    color: #c26500;
}

.nv-dnot-ico.tone-amber {
    background: rgba(245, 158, 11, 0.16);
    color: #9a5b00;
}

.nv-dnot-ico.tone-blue {
    background: rgba(43, 91, 255, 0.13);
    color: #0b57d0;
}

.nv-dnot-ico.tone-emerald {
    background: rgba(10, 143, 94, 0.14);
    color: #0a8f5e;
}

html[data-theme="dark"] .nv-dnot-ico.tone-orange { color: #ffb04d; }
html[data-theme="dark"] .nv-dnot-ico.tone-amber { color: #fcd34d; }
html[data-theme="dark"] .nv-dnot-ico.tone-blue { color: #93c5fd; }
html[data-theme="dark"] .nv-dnot-ico.tone-emerald { color: #6ee7b7; }

.nv-dnot-sevdot {
    position: absolute;
    top: -2px;
    right: -2px;
    width: 10px;
    height: 10px;
    border-radius: 999px;
    border: 2px solid var(--nv-card);
    background: var(--nv-info);
}

.nv-dnot-sevdot.is-bad { background: var(--nv-dot-bad); }
.nv-dnot-sevdot.is-warn { background: #f59e0b; }
.nv-dnot-sevdot.is-good { background: var(--nv-brand-emerald); }
.nv-dnot-sevdot.is-info { background: var(--nv-brand-blue); }

.nv-dnot-row__copy {
    min-width: 0;
    flex: 1;
}

.nv-dnot-title-line {
    display: flex;
    align-items: center;
    gap: 8px;
}

.nv-dnot-unread-pip {
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: var(--nv-brand-blue);
    flex: 0 0 auto;
    display: none;
}

.nv-dnot-row.is-unread .nv-dnot-unread-pip {
    display: inline-block;
}

.nv-dnot-row__title {
    font-size: 14px;
    font-weight: 500;
    color: var(--nv-ink);
    line-height: 1.35;
}

.nv-dnot-row.is-unread .nv-dnot-row__title {
    font-weight: 700;
}

.nv-dnot-row__msg {
    margin: 4px 0 8px;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dnot-row__meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 11.5px;
    color: var(--nv-muted);
}

.nv-dnot-cat-lbl {
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-dnot-row__actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
    align-self: center;
}

.nv-dnot-act {
    height: 34px;
    padding: 0 13px;
    font-size: 12px;
    white-space: nowrap;
}

.nv-dnot-empty {
    padding: 40px 22px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.nv-dnot-empty[hidden] {
    display: none !important;
}

.nv-dnot-empty p {
    margin: 0;
    font-size: 13.5px;
    color: var(--nv-muted);
}

.nv-dnot-modal-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 10px;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dnot-modal-body {
    margin: 0 0 18px;
    padding: 14px 16px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--nv-ink-2);
}

.nv-dnot-modal-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dnot-modal-foot__right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

@media (max-width: 680px) {
    .nv-dnot-row {
        flex-direction: column;
        padding: 15px 16px;
    }

    .nv-dnot-row__actions {
        align-self: flex-start;
        padding-left: 49px;
    }

    .nv-dnot-modal-foot {
        flex-direction: column;
        align-items: stretch;
    }

    .nv-dnot-modal-foot__right {
        justify-content: flex-end;
    }
}
</style>

<div class="nv-ov nv-dnot-page" id="nv-dnot-page">

    <section class="nv-card nv-card--flush">
        <!-- Toolbar -->
        <div class="nv-tablehead">
            <div class="nv-dnot-head-copy">
                <h2>Alerts &amp; events</h2>
                <p><span id="nv-dnot-unread-count"><?= $dnotUnreadInit ?></span> unread developer alerts across webhooks, keys, limits, and platform updates.</p>
            </div>

            <div class="nv-tablehead__right">
                <label class="nv-tablehead__search" aria-label="Search developer alerts">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--nv-muted);flex:none" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="search" id="nv-dnot-search" placeholder="Search title, ref, or message...">
                </label>

                <button
                    type="button"
                    class="nv-btn-ghost"
                    id="nv-dnot-mark-all"
                    style="height:38px;padding:0 15px;font-size:12.5px;white-space:nowrap"
                >Mark all read</button>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="nv-ord-pills" role="group" aria-label="Filter alerts by category">
            <button type="button" class="nv-mkt-tab is-active" data-dnot-cat="all" aria-pressed="true">
                All <span data-dnot-cat-count="all"><?= $dnotTotal ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-dnot-cat="unread" aria-pressed="false">
                Unread <span data-dnot-cat-count="unread"><?= $dnotUnreadInit ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-dnot-cat="webhooks" aria-pressed="false">
                Webhooks <span data-dnot-cat-count="webhooks"><?= (int) ($dnotCatCounts['webhooks'] ?? 0) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-dnot-cat="keys" aria-pressed="false">
                API Keys <span data-dnot-cat-count="keys"><?= (int) ($dnotCatCounts['keys'] ?? 0) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-dnot-cat="limits" aria-pressed="false">
                Limits <span data-dnot-cat-count="limits"><?= (int) ($dnotCatCounts['limits'] ?? 0) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-dnot-cat="system" aria-pressed="false">
                System <span data-dnot-cat-count="system"><?= (int) ($dnotCatCounts['system'] ?? 0) ?></span>
            </button>
        </div>

        <!-- Alerts List -->
        <div class="nv-dnot-list" id="nv-dnot-list">
            <?php foreach ($dnotItems as $n):
                $id = (string) ($n['id'] ?? '');
                $cat = strtolower((string) ($n['cat'] ?? 'system'));
                $catLbl = $dnotCatMeta[$cat] ?? ucfirst($cat);
                $tone = (string) ($n['tone'] ?? 'blue');
                $title = (string) ($n['title'] ?? '');
                $msg = (string) ($n['msg'] ?? '');
                $ref = (string) ($n['ref'] ?? '');
                $time = (string) ($n['time'] ?? '');
                $unread = !empty($n['unread']);
                $severity = strtolower((string) ($n['severity'] ?? 'info'));
                $ctaUrl = (string) ($n['cta_url'] ?? ($n['href'] ?? 'index.php?page=overview'));
                $ctaLbl = trim((string) ($n['cta_lbl'] ?? 'Inspect'));
                if ($ctaLbl === '') {
                    $ctaLbl = 'Inspect';
                }
                $pillCls = $dnotSevPill($severity);
                $sevText = $dnotSevLabel($severity);

                $payloadJson = json_encode([
                    'id'       => $id,
                    'cat'      => $cat,
                    'cat_lbl'  => $catLbl,
                    'title'    => $title,
                    'msg'      => $msg,
                    'ref'      => $ref,
                    'time'     => $time,
                    'severity' => $severity,
                    'sev_lbl'  => $sevText,
                    'sev_cls'  => $pillCls,
                    'cta_url'  => $ctaUrl,
                    'cta_lbl'  => $ctaLbl,
                ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?: '{}';
                $searchHay = strtolower($title . ' ' . $msg . ' ' . $ref . ' ' . $catLbl . ' ' . $time);
            ?>
                <article
                    class="nv-dnot-row<?= $unread ? ' is-unread' : '' ?>"
                    role="button"
                    tabindex="0"
                    data-dnot-row
                    data-dnot-id="<?= $dnotEsc($id) ?>"
                    data-dnot-row-cat="<?= $dnotEsc($cat) ?>"
                    data-dnot-search="<?= $dnotEsc($searchHay) ?>"
                    data-dnot-payload="<?= $dnotEsc($payloadJson) ?>"
                >
                    <div class="nv-dnot-row__main">
                        <span class="nv-dnot-ico-wrap" aria-hidden="true">
                            <span class="nv-dnot-ico tone-<?= $dnotEsc($tone) ?>">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $dnotIconSvg($cat) ?></svg>
                            </span>
                            <span class="nv-dnot-sevdot <?= $dnotEsc($pillCls) ?>" title="<?= $dnotEsc($sevText) ?>"></span>
                        </span>

                        <div class="nv-dnot-row__copy">
                            <div class="nv-dnot-title-line">
                                <span class="nv-dnot-unread-pip" aria-hidden="true"></span>
                                <span class="nv-dnot-row__title"><?= $dnotEsc($title) ?></span>
                            </div>
                            <p class="nv-dnot-row__msg"><?= $dnotEsc($msg) ?></p>
                            <div class="nv-dnot-row__meta">
                                <span class="nv-pill <?= $dnotEsc($pillCls) ?>"><?= $dnotEsc($ref) ?></span>
                                <span class="nv-dnot-cat-lbl"><?= $dnotEsc($catLbl) ?></span>
                                <span>&middot;</span>
                                <span><?= $dnotEsc($time) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="nv-dnot-row__actions">
                        <button
                            type="button"
                            class="nv-btn-ghost nv-dnot-act"
                            data-dnot-inspect
                        ><?= $dnotEsc($ctaLbl) ?></button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="nv-dnot-empty" id="nv-dnot-empty" hidden>
            <p>No developer alerts match the current filter or search query.</p>
            <button type="button" class="nv-btn-ghost" id="nv-dnot-clear" style="height:34px;padding:0 14px;font-size:12.5px">Clear filters</button>
        </div>
    </section>

</div>

<!-- Alert Detail Modal -->
<div class="nv-modal" id="nv-dnot-modal" hidden>
    <div class="nv-modal__backdrop" data-dnot-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-dnot-mtitle" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close alert details" data-dnot-close>&times;</button>

        <div class="nv-dnot-modal-meta">
            <span class="nv-pill is-info" id="nv-dnot-mref">REF</span>
            <span class="nv-pill is-info" id="nv-dnot-msev">Notice</span>
            <span id="nv-dnot-mcat" style="font-weight:600;color:var(--nv-ink-2)">System</span>
            <span>&middot;</span>
            <span id="nv-dnot-mtime">Just now</span>
        </div>

        <h3 class="nv-modal__title" id="nv-dnot-mtitle" style="margin:0 0 14px">Alert details</h3>

        <div class="nv-dnot-modal-body" id="nv-dnot-mmsg"></div>

        <div class="nv-dnot-modal-foot">
            <button
                type="button"
                class="nv-btn-ghost"
                id="nv-dnot-mtoggle"
                style="height:38px;padding:0 14px;font-size:12.5px"
            >Mark unread</button>

            <div class="nv-dnot-modal-foot__right">
                <button
                    type="button"
                    class="nv-btn-ghost"
                    data-dnot-close
                    style="height:38px;padding:0 14px;font-size:12.5px"
                >Close</button>
                <a
                    href="index.php?page=overview"
                    id="nv-dnot-mcta"
                    class="nv-pbtn nv-pbtn--add"
                    style="height:38px;padding:0 16px;font-size:12.5px"
                >Inspect</a>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const STORAGE_KEY = 'nv_dev_notifs_read_v1';
    const seedUnread = <?= $dnotSeedJson ?>;
    const rows = Array.from(document.querySelectorAll('#nv-dnot-list [data-dnot-row]'));
    const filterBtns = Array.from(document.querySelectorAll('[data-dnot-cat]'));
    const searchInput = document.getElementById('nv-dnot-search');
    const markAllBtn = document.getElementById('nv-dnot-mark-all');
    const unreadCountEl = document.getElementById('nv-dnot-unread-count');
    const emptyEl = document.getElementById('nv-dnot-empty');
    const clearBtn = document.getElementById('nv-dnot-clear');

    const modal = document.getElementById('nv-dnot-modal');
    const mRef = document.getElementById('nv-dnot-mref');
    const mSev = document.getElementById('nv-dnot-msev');
    const mCat = document.getElementById('nv-dnot-mcat');
    const mTime = document.getElementById('nv-dnot-mtime');
    const mTitle = document.getElementById('nv-dnot-mtitle');
    const mMsg = document.getElementById('nv-dnot-mmsg');
    const mToggle = document.getElementById('nv-dnot-mtoggle');
    const mCta = document.getElementById('nv-dnot-mcta');

    let activeCat = 'all';
    let activeModalId = '';
    let lastFocused = null;

    function loadReadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return { read: [], unread: [] };
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) {
                return { read: parsed.filter((x) => typeof x === 'string'), unread: [] };
            }
            if (parsed && typeof parsed === 'object') {
                return {
                    read: Array.isArray(parsed.read) ? parsed.read.filter((x) => typeof x === 'string') : [],
                    unread: Array.isArray(parsed.unread) ? parsed.unread.filter((x) => typeof x === 'string') : [],
                };
            }
        } catch (e) {}
        return { read: [], unread: [] };
    }

    function saveReadState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
                read: Array.from(new Set(state.read)),
                unread: Array.from(new Set(state.unread)),
            }));
        } catch (e) {}
    }

    function isRowUnread(id, state) {
        if (state.read.includes(id)) return false;
        if (state.unread.includes(id)) return true;
        return Boolean(seedUnread[id]);
    }

    function setItemRead(id, markRead) {
        const state = loadReadState();
        state.read = state.read.filter((x) => x !== id);
        state.unread = state.unread.filter((x) => x !== id);
        if (markRead) {
            state.read.push(id);
        } else {
            state.unread.push(id);
        }
        saveReadState(state);
    }

    function syncBadges(unreadCount, state) {
        if (unreadCountEl) unreadCountEl.textContent = String(unreadCount);

        document.querySelectorAll('[data-nv-unread-badge]').forEach((el) => {
            el.textContent = String(unreadCount);
            if (el.classList.contains('nv-nav-count')) {
                el.style.display = unreadCount > 0 ? '' : 'none';
            }
        });

        document.querySelectorAll('[data-notif-badge]').forEach((el) => {
            el.textContent = String(unreadCount);
            el.style.display = unreadCount > 0 ? '' : 'none';
        });

        document.querySelectorAll('[data-nv-nav-badge]').forEach((el) => {
            el.textContent = String(unreadCount);
            el.style.display = unreadCount > 0 ? '' : 'none';
        });

        document.querySelectorAll('[data-nv-unread-dot]').forEach((el) => {
            el.style.display = unreadCount > 0 ? '' : 'none';
        });

        document.querySelectorAll('[data-ntf-pop-id]').forEach((el) => {
            const popId = el.dataset.ntfPopId || '';
            if (popId && Object.prototype.hasOwnProperty.call(seedUnread, popId)) {
                el.classList.toggle('is-unread', isRowUnread(popId, state));
            }
        });
    }

    function syncAll() {
        const state = loadReadState();
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let unreadCount = 0;
        let shown = 0;
        const catCounts = { all: rows.length, unread: 0, webhooks: 0, keys: 0, limits: 0, system: 0 };

        rows.forEach((row) => {
            const id = row.dataset.dnotId || '';
            const cat = row.dataset.dnotRowCat || 'system';
            const hay = row.dataset.dnotSearch || '';
            const unr = isRowUnread(id, state);

            row.classList.toggle('is-unread', unr);
            if (unr) unreadCount++;
            if (Object.prototype.hasOwnProperty.call(catCounts, cat)) {
                catCounts[cat]++;
            }

            const catMatch = activeCat === 'all' || (activeCat === 'unread' ? unr : cat === activeCat);
            const qMatch = query === '' || hay.includes(query);
            const visible = catMatch && qMatch;
            row.hidden = !visible;
            if (visible) shown++;
        });

        catCounts.unread = unreadCount;

        document.querySelectorAll('[data-dnot-cat-count]').forEach((el) => {
            const key = el.dataset.dnotCatCount || 'all';
            el.textContent = String(catCounts[key] ?? 0);
        });

        filterBtns.forEach((btn) => {
            const isActive = (btn.dataset.dnotCat || 'all') === activeCat;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        if (markAllBtn) {
            markAllBtn.disabled = unreadCount === 0;
            markAllBtn.style.opacity = unreadCount === 0 ? '0.55' : '';
        }

        if (emptyEl) {
            emptyEl.hidden = shown > 0;
        }

        if (activeModalId && mToggle) {
            const stillUnread = isRowUnread(activeModalId, state);
            mToggle.textContent = stillUnread ? 'Mark read' : 'Mark unread';
        }

        syncBadges(unreadCount, state);
    }

    function openModal(row) {
        if (!modal || !row) return;
        let data = {};
        try {
            data = JSON.parse(row.dataset.dnotPayload || '{}');
        } catch (e) {
            return;
        }

        const id = data.id || row.dataset.dnotId || '';
        const stateBefore = loadReadState();
        const wasUnread = id ? isRowUnread(id, stateBefore) : false;

        if (id && wasUnread) {
            setItemRead(id, true);
            syncAll();
            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                window.nvDevApi.dispatch('notifications.mark_read', { id }).catch(() => {});
            }
        }

        activeModalId = id;
        lastFocused = document.activeElement;

        if (mRef) {
            mRef.textContent = data.ref || 'ALERT';
            mRef.className = 'nv-pill ' + (data.sev_cls || 'is-info');
        }
        if (mSev) {
            mSev.textContent = data.sev_lbl || 'Notice';
            mSev.className = 'nv-pill ' + (data.sev_cls || 'is-info');
        }
        if (mCat) mCat.textContent = data.cat_lbl || 'System';
        if (mTime) mTime.textContent = data.time || '';
        if (mTitle) mTitle.textContent = data.title || 'Alert details';
        if (mMsg) mMsg.textContent = data.msg || '';
        if (mCta) {
            mCta.href = data.cta_url || 'index.php?page=overview';
            mCta.textContent = data.cta_lbl || 'Inspect';
        }
        if (mToggle) {
            const nowUnread = id ? isRowUnread(id, loadReadState()) : false;
            mToggle.textContent = nowUnread ? 'Mark read' : 'Mark unread';
        }

        modal.hidden = false;
        const closeBtn = modal.querySelector('.nv-modal__close');
        if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
        if (!modal || modal.hidden) return;
        modal.hidden = true;
        activeModalId = '';
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
        lastFocused = null;
    }

    function markAllAsRead() {
        const state = loadReadState();
        const unreadIds = rows
            .map((r) => r.dataset.dnotId || '')
            .filter((id) => id && isRowUnread(id, state));
        const allIds = Object.keys(seedUnread);
        saveReadState({ read: allIds, unread: [] });
        syncAll();

        if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
            window.nvDevApi.dispatch('notifications.mark_all', { ids: unreadIds.length ? unreadIds : allIds }).catch(() => {});
        }
        if (typeof window.nvToast === 'function') {
            window.nvToast('All developer alerts marked read.');
        }
    }

    rows.forEach((row) => {
        row.addEventListener('click', (e) => {
            if (e.target.closest('a')) return;
            openModal(row);
        });
        row.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openModal(row);
            }
        });
    });

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCat = btn.dataset.dnotCat || 'all';
            syncAll();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', syncAll);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            activeCat = 'all';
            if (searchInput) searchInput.value = '';
            syncAll();
        });
    }

    if (markAllBtn) {
        markAllBtn.addEventListener('click', markAllAsRead);
    }

    if (mToggle) {
        mToggle.addEventListener('click', () => {
            if (!activeModalId) return;
            const state = loadReadState();
            const currentlyUnread = isRowUnread(activeModalId, state);
            const nextMarkRead = currentlyUnread;
            setItemRead(activeModalId, nextMarkRead);
            syncAll();

            if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                window.nvDevApi.dispatch('notifications.mark_read', {
                    id: activeModalId,
                    read: nextMarkRead,
                }).catch(() => {});
            }
            if (typeof window.nvToast === 'function') {
                window.nvToast(nextMarkRead ? 'Alert marked read.' : 'Alert marked unread.');
            }
        });
    }

    document.querySelectorAll('[data-dnot-close]').forEach((el) => {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.hidden) {
            closeModal();
        }
    });

    // Keep header bell popup's "Mark all read" button in sync on this page
    document.querySelectorAll('#nv-ntf-pop [data-nv-mark-all]').forEach((btn) => {
        btn.addEventListener('click', markAllAsRead);
    });

    syncAll();
    document.addEventListener('DOMContentLoaded', () => {
        syncAll();
    });
})();
</script>
