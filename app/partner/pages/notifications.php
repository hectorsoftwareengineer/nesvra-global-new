<?php

declare(strict_types=1);
/**
 * Partner Alerts & Notifications (app/partner/pages/notifications.php)
 * Filterable alerts feed (All, Unread, Commissions, White-label, Payouts) with
 * colored category icon badges, per-row Mark read, Mark all read, live badge sync,
 * and empty state handling.
 */

$pntfE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$pntfItems = nv_part_get_notifications();
$pntfTotal = count($pntfItems);
$pntfUnreadCount = count(array_filter($pntfItems, static fn(array $n): bool => !empty($n['unread'])));

$pntfCatCounts = [
    'commissions' => 0,
    'white_label' => 0,
    'payouts'     => 0,
];
foreach ($pntfItems as $item) {
    $c = strtolower(trim((string) ($item['cat'] ?? '')));
    if (isset($pntfCatCounts[$c])) {
        $pntfCatCounts[$c]++;
    }
}

$pntfCatLabel = static function (string $cat): string {
    return match ($cat) {
        'commissions' => 'Commissions',
        'white_label' => 'White-label',
        'payouts'     => 'Payouts',
        default       => ucfirst(str_replace('_', ' ', $cat)),
    };
};

$pntfIconSvg = static function (string $cat): string {
    return match ($cat) {
        'commissions' => '<line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
        'white_label' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'payouts'     => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
        default       => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
    };
};

$pntfAllowedTones = ['emerald', 'amber', 'blue', 'orange', 'violet', 'slate'];
?>

<style>
.nv-pntf {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* Header */
.nv-pntf-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 18px;
}
.nv-pntf-title-row {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.nv-pntf-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pntf-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.48;
}
.nv-pntf-markall {
    height: 38px;
    padding: 0 15px;
    white-space: nowrap;
}
.nv-pntf-markall:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

/* Filter Pills Bar */
.nv-pntf-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 14px 20px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card);
}
.nv-pntf-fpill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 13px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    font-weight: 600;
    transition: border-color .16s ease, background-color .16s ease, color .16s ease;
}
.nv-pntf-fpill:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
    color: var(--nv-ink);
}
.nv-pntf-fpill.is-active {
    background: #151515;
    border-color: #151515;
    color: #ffffff;
}
html[data-theme="dark"] .nv-pntf-fpill.is-active {
    background: #ff8a00;
    border-color: #ff8a00;
    color: #ffffff;
}
.nv-pntf-fpill__cnt {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 19px;
    padding: 0 6px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-pntf-fpill.is-active .nv-pntf-fpill__cnt {
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
}

/* Alert Rows List */
.nv-pntf-list {
    display: flex;
    flex-direction: column;
}
.nv-pntf-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 20px;
    border-top: 1px solid var(--nv-line);
    transition: background-color .16s ease;
}
.nv-pntf-row:first-child {
    border-top: 0;
}
.nv-pntf-row:hover {
    background: var(--nv-card-3, rgba(21, 21, 21, 0.03));
}
.nv-pntf-row.is-unread {
    background: rgba(255, 138, 0, 0.045);
}
html[data-theme="dark"] .nv-pntf-row.is-unread {
    background: rgba(255, 138, 0, 0.085);
}
.nv-pntf-row.is-unread:hover {
    background: rgba(255, 138, 0, 0.075);
}
html[data-theme="dark"] .nv-pntf-row.is-unread:hover {
    background: rgba(255, 138, 0, 0.12);
}

.nv-pntf-main {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    min-width: 0;
    flex: 1 1 auto;
}
.nv-pntf-ico {
    position: relative;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    flex: none;
}
.nv-pntf-ico svg {
    width: 18px;
    height: 18px;
}
.nv-pntf-ico.tone-emerald { background: rgba(10, 143, 94, 0.13); color: #0a8f5e; }
.nv-pntf-ico.tone-amber   { background: rgba(245, 158, 11, 0.16); color: #b45309; }
.nv-pntf-ico.tone-blue    { background: rgba(43, 91, 255, 0.12); color: #2b5bff; }
.nv-pntf-ico.tone-orange  { background: rgba(255, 138, 0, 0.14); color: #d97000; }
.nv-pntf-ico.tone-violet  { background: rgba(123, 92, 250, 0.13); color: #6d4aff; }
.nv-pntf-ico.tone-slate   { background: var(--nv-card-2); color: var(--nv-muted); }

html[data-theme="dark"] .nv-pntf-ico.tone-emerald { background: rgba(116, 214, 138, 0.16); color: #74d68a; }
html[data-theme="dark"] .nv-pntf-ico.tone-amber   { background: rgba(245, 189, 92, 0.17); color: #f5bd5c; }
html[data-theme="dark"] .nv-pntf-ico.tone-blue    { background: rgba(143, 188, 242, 0.16); color: #8fbcf2; }
html[data-theme="dark"] .nv-pntf-ico.tone-orange  { background: rgba(255, 176, 77, 0.17); color: #ffb04d; }

.nv-pntf-copy {
    min-width: 0;
    flex: 1 1 auto;
}
.nv-pntf-titleline {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pntf-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ff8a00;
    flex: none;
    box-shadow: 0 0 0 3px rgba(255, 138, 0, 0.18);
}
.nv-pntf-row:not(.is-unread) .nv-pntf-dot {
    display: none;
}
.nv-pntf-item-title {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.35;
}
.nv-pntf-row:not(.is-unread) .nv-pntf-item-title {
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pntf-msg {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.48;
}
.nv-pntf-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-pntf-ref {
    display: inline-flex;
    align-items: center;
    height: 22px;
    padding: 0 8px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pntf-cat {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-pntf-acts {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    flex: none;
    padding-top: 2px;
}
.nv-pntf-actbtn {
    height: 33px;
    padding: 0 13px;
    font-size: 12px;
    white-space: nowrap;
}

/* Empty State */
.nv-pntf-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 52px 24px;
    gap: 10px;
}
.nv-pntf-empty[hidden] {
    display: none;
}
.nv-pntf-empty__ico {
    width: 48px;
    height: 48px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
}
.nv-pntf-empty h3 {
    margin: 4px 0 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pntf-empty p {
    margin: 0;
    font-size: 13px;
    color: var(--nv-muted);
    max-width: 38ch;
}

@media (max-width: 760px) {
    .nv-pntf-row {
        flex-direction: column;
        gap: 12px;
    }
    .nv-pntf-acts {
        width: 100%;
        padding-left: 53px;
    }
    .nv-pntf-title {
        font-size: 21px;
    }
}
@media (max-width: 480px) {
    .nv-pntf-acts {
        padding-left: 0;
    }
    .nv-pntf-actbtn {
        flex: 1 1 auto;
    }
}
</style>

<div class="nv-pntf" id="nv-pntf-page">
    <!-- Header -->
    <div class="nv-pntf-head" style="align-items:center">
        <span class="nv-pill <?= $pntfUnreadCount > 0 ? 'is-warn' : 'is-good' ?>" id="nv-pntf-unread-pill">
            <span id="nv-pntf-unread-num"><?= $pntfUnreadCount ?></span>&nbsp;unread
        </span>

        <button
            type="button"
            class="nv-pbtn nv-pbtn--ghost nv-pntf-markall"
            id="nv-pntf-markall"
            <?= $pntfUnreadCount === 0 ? 'disabled' : '' ?>>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6L7 17l-5-5"/>
                <path d="M22 10l-7.5 7.5L13 16"/>
            </svg>
            Mark all read
        </button>
    </div>

    <!-- Alerts Card -->
    <section class="nv-card nv-card--flush" aria-label="Partner alerts feed">
        <div class="nv-pntf-filters" role="tablist" aria-label="Filter alerts by category">
            <button type="button" class="nv-pntf-fpill is-active" data-pntf-filter="all" role="tab" aria-selected="true">
                All <span class="nv-pntf-fpill__cnt" data-pntf-cnt="all"><?= $pntfTotal ?></span>
            </button>
            <button type="button" class="nv-pntf-fpill" data-pntf-filter="unread" role="tab" aria-selected="false">
                Unread <span class="nv-pntf-fpill__cnt" data-pntf-cnt="unread"><?= $pntfUnreadCount ?></span>
            </button>
            <button type="button" class="nv-pntf-fpill" data-pntf-filter="commissions" role="tab" aria-selected="false">
                Commissions <span class="nv-pntf-fpill__cnt" data-pntf-cnt="commissions"><?= $pntfCatCounts['commissions'] ?></span>
            </button>
            <button type="button" class="nv-pntf-fpill" data-pntf-filter="white_label" role="tab" aria-selected="false">
                White-label <span class="nv-pntf-fpill__cnt" data-pntf-cnt="white_label"><?= $pntfCatCounts['white_label'] ?></span>
            </button>
            <button type="button" class="nv-pntf-fpill" data-pntf-filter="payouts" role="tab" aria-selected="false">
                Payouts <span class="nv-pntf-fpill__cnt" data-pntf-cnt="payouts"><?= $pntfCatCounts['payouts'] ?></span>
            </button>
        </div>

        <div class="nv-pntf-list" id="nv-pntf-list">
            <?php foreach ($pntfItems as $n):
                $id = (string) ($n['id'] ?? '');
                $cat = strtolower(trim((string) ($n['cat'] ?? 'system')));
                $tone = strtolower(trim((string) ($n['tone'] ?? 'blue')));
                if (!in_array($tone, $pntfAllowedTones, true)) {
                    $tone = 'blue';
                }
                $href = (string) ($n['href'] ?? 'index.php?page=overview');
                $title = (string) ($n['title'] ?? '');
                $msg = (string) ($n['msg'] ?? '');
                $ref = (string) ($n['ref'] ?? '');
                $time = (string) ($n['time'] ?? '');
                $isUnread = !empty($n['unread']);
            ?>
                <article
                    class="nv-pntf-row<?= $isUnread ? ' is-unread' : '' ?>"
                    data-pntf-row
                    data-pntf-id="<?= $pntfE($id) ?>"
                    data-pntf-cat="<?= $pntfE($cat) ?>"
                    data-pntf-ref="<?= $pntfE($ref) ?>">
                    <div class="nv-pntf-main">
                        <span class="nv-pntf-ico tone-<?= $pntfE($tone) ?>" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <?= $pntfIconSvg($cat) ?>
                            </svg>
                        </span>

                        <div class="nv-pntf-copy">
                            <div class="nv-pntf-titleline">
                                <span class="nv-pntf-dot" aria-label="Unread"></span>
                                <h2 class="nv-pntf-item-title"><?= $pntfE($title) ?></h2>
                            </div>
                            <p class="nv-pntf-msg"><?= $pntfE($msg) ?></p>
                            <div class="nv-pntf-meta">
                                <?php if ($ref !== ''): ?>
                                    <span class="nv-pntf-ref"><?= $pntfE($ref) ?></span>
                                <?php endif; ?>
                                <span class="nv-pntf-cat"><?= $pntfE($pntfCatLabel($cat)) ?></span>
                                <span aria-hidden="true">&middot;</span>
                                <span><?= $pntfE($time) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="nv-pntf-acts">
                        <?php if ($isUnread): ?>
                            <button
                                type="button"
                                class="nv-pbtn nv-pbtn--ghost nv-pntf-actbtn"
                                data-pntf-read="<?= $pntfE($id) ?>">
                                Mark read
                            </button>
                        <?php endif; ?>
                        <a href="<?= $pntfE($href) ?>" class="nv-pbtn nv-pbtn--add nv-pntf-actbtn">
                            View
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="nv-pntf-empty" id="nv-pntf-empty"<?= $pntfTotal > 0 ? ' hidden' : '' ?>>
            <span class="nv-pntf-empty__ico" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </span>
            <h3 id="nv-pntf-empty-title">No alerts in this view</h3>
            <p id="nv-pntf-empty-desc">Everything is caught up. Switch back to All to inspect recent partner activity.</p>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pntf-reset-filter" style="height:34px;padding:0 14px;margin-top:4px">Show all alerts</button>
        </div>
    </section>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-pntf-row]'));
    const filterBtns = Array.from(document.querySelectorAll('[data-pntf-filter]'));
    const unreadPill = document.getElementById('nv-pntf-unread-pill');
    const unreadNumEl = document.getElementById('nv-pntf-unread-num');
    const unreadTabCnt = document.querySelector('[data-pntf-cnt="unread"]');
    const markAllBtn = document.getElementById('nv-pntf-markall');
    const emptyBox = document.getElementById('nv-pntf-empty');
    const emptyTitle = document.getElementById('nv-pntf-empty-title');
    const emptyDesc = document.getElementById('nv-pntf-empty-desc');
    const resetBtn = document.getElementById('nv-pntf-reset-filter');

    let activeFilter = 'all';

    function notify(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function syncShellBadge(id) {
        if (!id) return;
        document.querySelectorAll(`[data-ntf-pop-id="${id}"]`).forEach((el) => {
            el.classList.remove('is-unread');
        });
    }

    function syncCounts() {
        const unread = rows.filter((r) => r.classList.contains('is-unread')).length;
        if (unreadNumEl) unreadNumEl.textContent = String(unread);
        if (unreadTabCnt) unreadTabCnt.textContent = String(unread);
        if (unreadPill) {
            unreadPill.className = 'nv-pill ' + (unread > 0 ? 'is-warn' : 'is-good');
        }
        if (markAllBtn) {
            markAllBtn.disabled = (unread === 0);
        }
        // Sync topbar notification bell counters & dot
        document.querySelectorAll('[data-nv-unread-badge], [data-notif-badge]').forEach((el) => {
            el.textContent = String(unread);
        });
        document.querySelectorAll('[data-nv-unread-dot]').forEach((el) => {
            el.style.display = unread > 0 ? '' : 'none';
        });
    }

    function applyFilter(filterKey) {
        activeFilter = filterKey || 'all';
        filterBtns.forEach((btn) => {
            const on = btn.getAttribute('data-pntf-filter') === activeFilter;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });

        let visible = 0;
        rows.forEach((row) => {
            const cat = row.getAttribute('data-pntf-cat') || '';
            const isUnread = row.classList.contains('is-unread');
            let show = true;
            if (activeFilter === 'unread') {
                show = isUnread;
            } else if (activeFilter !== 'all') {
                show = (cat === activeFilter);
            }
            row.hidden = !show;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (emptyBox) {
            const hasEmpty = (visible === 0);
            emptyBox.hidden = !hasEmpty;
            if (hasEmpty && emptyTitle && emptyDesc) {
                if (activeFilter === 'unread') {
                    emptyTitle.textContent = 'All caught up';
                    emptyDesc.textContent = 'You have no unread alerts right now.';
                } else {
                    emptyTitle.textContent = 'No alerts in this category';
                    emptyDesc.textContent = 'Try another filter or return to All to view recent partner activity.';
                }
            }
        }
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            applyFilter(btn.getAttribute('data-pntf-filter') || 'all');
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => applyFilter('all'));
    }

    // Per-row Mark read
    document.querySelectorAll('[data-pntf-read]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const row = btn.closest('[data-pntf-row]');
            if (!row || !row.classList.contains('is-unread')) return;
            const id = btn.getAttribute('data-pntf-read') || row.getAttribute('data-pntf-id') || '';
            const ref = row.getAttribute('data-pntf-ref') || '';

            btn.disabled = true;
            try {
                const res = window.nvPartnerApi
                    ? await window.nvPartnerApi.dispatch('notifications.mark_read', { id, ref })
                    : { ok: true };

                if (res && res.ok === false) {
                    btn.disabled = false;
                    notify(res.error || 'Could not mark alert as read.');
                    return;
                }

                row.classList.remove('is-unread');
                btn.remove();
                syncShellBadge(id);
                syncCounts();
                applyFilter(activeFilter);
                notify('Alert marked as read.');
            } catch (err) {
                btn.disabled = false;
                notify('Network error. Please try again.');
            }
        });
    });

    // Mark all read
    if (markAllBtn) {
        markAllBtn.addEventListener('click', async () => {
            const unreadRows = rows.filter((r) => r.classList.contains('is-unread'));
            if (unreadRows.length === 0) return;
            const ids = unreadRows.map((r) => r.getAttribute('data-pntf-id')).filter(Boolean);

            markAllBtn.disabled = true;
            try {
                const res = window.nvPartnerApi
                    ? await window.nvPartnerApi.dispatch('notifications.mark_all', { ids })
                    : { ok: true };

                if (res && res.ok === false) {
                    markAllBtn.disabled = false;
                    notify(res.error || 'Could not update alerts.');
                    return;
                }

                unreadRows.forEach((row) => {
                    row.classList.remove('is-unread');
                    const rb = row.querySelector('[data-pntf-read]');
                    if (rb) rb.remove();
                    syncShellBadge(row.getAttribute('data-pntf-id'));
                });
                syncCounts();
                applyFilter(activeFilter);
                notify('All alerts marked as read.');
            } catch (err) {
                markAllBtn.disabled = false;
                notify('Network error. Please try again.');
            }
        });
    }

    syncCounts();
    applyFilter('all');
})();
</script>
