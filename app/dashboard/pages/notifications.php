<?php

declare(strict_types=1);
/**
 * Customer Notifications Inbox (app/dashboard/pages/notifications.php)
 * In real-time sync with the header bell popup & sidebar unread badge via dashboard.js / localStorage.
 */
$groups = ['Today', 'Yesterday', 'Earlier'];
$cats = ['All', 'Unread', 'Order', 'Security', 'Wallet', 'Support', 'Promotion', 'Account'];
?>

<div class="nv-ntf-page" id="nv-ntf-page">

    <!-- Top Action Bar -->
    <div class="nv-ntf-bar">
        <div class="nv-mkt-tabs" role="tablist" aria-label="Filter notifications">
            <?php foreach ($cats as $i => $cat): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    data-ntf-cat="<?= htmlspecialchars(strtolower($cat), ENT_QUOTES, 'UTF-8') ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                >
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($cat === 'Unread'): ?>
                        <span data-nv-unread-badge>0</span>
                    <?php endif; ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-ntf-actions">
            <button type="button" class="nv-link-pill" data-nv-mark-all>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Mark all read
            </button>
            <a href="index.php?page=account&tab=notifications" class="nv-link-pill" style="background:transparent;color:var(--nv-muted)">
                Preferences
            </a>
        </div>
    </div>

    <!-- Grouped Inbox Card -->
    <div class="nv-card nv-card--flush" id="nv-ntf-card">
        <?php foreach ($groups as $grp):
            $grpItems = array_values(array_filter($nvNotifications, static fn($n) => $n['group'] === $grp));
            if (empty($grpItems)) continue;
        ?>
            <section class="nv-ntf-group" data-ntf-group="<?= htmlspecialchars($grp, ENT_QUOTES, 'UTF-8') ?>">
                <div class="nv-ntf-group__lbl"><?= htmlspecialchars($grp, ENT_QUOTES, 'UTF-8') ?></div>
                <ul class="nv-ntf-list">
                    <?php foreach ($grpItems as $n): ?>
                        <li
                            class="nv-ntf-row<?= $n['unread'] ? ' is-unread' : '' ?>"
                            data-ntf-id="<?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-ntf-cat="<?= htmlspecialchars(strtolower($n['cat']), ENT_QUOTES, 'UTF-8') ?>"
                            data-ntf-json="<?= htmlspecialchars(json_encode($n), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <span class="nv-ntf-ico tone-<?= htmlspecialchars($n['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= nv_notif_icon_svg($n['cat']) ?></svg>
                            </span>

                            <button type="button" class="nv-ntf-main" data-ntf-open>
                                <div class="nv-ntf-top">
                                    <b><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <span class="nv-ntf-time"><?= htmlspecialchars($n['time'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <p><?= htmlspecialchars($n['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                                <div class="nv-ntf-meta">
                                    <span class="nv-ntf-tag"><?= htmlspecialchars($n['cat'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="nv-mono"><?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </button>

                            <div class="nv-ntf-row-acts">
                                <span class="nv-ntf-dot" aria-label="Unread"></span>
                                <button type="button" class="nv-ntf-act" data-ntf-toggle-read title="Toggle read status" aria-label="Toggle read status">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </button>
                                <button type="button" class="nv-ntf-act is-del" data-ntf-delete title="Delete notification" aria-label="Delete notification">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>

    <!-- Clean Empty State -->
    <div class="nv-empty" id="nv-ntf-empty" hidden>
        <span class="nv-empty__icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </span>
        <b>You are all caught up</b>
        <p>No notifications match this filter right now.</p>
        <button type="button" class="nv-link-pill" id="nv-ntf-reset" style="margin-top:8px">Show all notifications</button>
    </div>

</div>

<!-- Read Notification Detail Modal -->
<div class="nv-qmodal" id="nv-ntf-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-nm-title" style="max-width:480px">
        <button type="button" class="nv-qmodal__close" id="nv-nm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="nv-qmodal__body" style="padding:26px">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
                <span class="nv-ntf-tag" id="nv-nm-cat">Order</span>
                <span class="nv-mono" id="nv-nm-id">NTF-0000</span>
            </div>
            <h2 id="nv-nm-title" style="margin-top:0">Notification title</h2>
            <p id="nv-nm-time" style="margin:4px 0 16px;font-size:12.5px;color:var(--nv-muted)"></p>
            <p id="nv-nm-body" style="margin:0 0 22px;font-size:14px;line-height:1.65;color:var(--nv-ink-2)"></p>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-nm-unread">Mark as unread</button>
                <a href="#" class="nv-pbtn nv-pbtn--add" id="nv-nm-cta" style="padding:0 18px">Open</a>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    const NTF_KEY = 'nv_notifs_state_v1';
    const ntfPage = document.getElementById('nv-ntf-page');
    if (!ntfPage) return;

    const pageRows = Array.from(ntfPage.querySelectorAll('[data-ntf-id]'));
    const popItems = Array.from(document.querySelectorAll('[data-ntf-pop-id]'));
    const seedMap = {};
    popItems.forEach((el) => { seedMap[el.dataset.ntfPopId] = el.classList.contains('is-unread'); });
    pageRows.forEach((el) => { seedMap[el.dataset.ntfId] = el.classList.contains('is-unread'); });

    let currentOpenId = null;

    function loadState() {
        try {
            const s = JSON.parse(localStorage.getItem(NTF_KEY) || '{}');
            return {
                read: Array.isArray(s.read) ? s.read : [],
                unread: Array.isArray(s.unread) ? s.unread : [],
                deleted: Array.isArray(s.deleted) ? s.deleted : [],
            };
        } catch (e) {
            return { read: [], unread: [], deleted: [] };
        }
    }

    function countUnread() {
        const state = loadState();
        let total = 0;
        Object.keys(seedMap).forEach((id) => {
            if (state.deleted.includes(id)) return;
            if (state.read.includes(id)) return;
            if (state.unread.includes(id) || seedMap[id]) total++;
        });
        return total;
    }

    function syncBadges() {
        const unread = countUnread();
        document.querySelectorAll('[data-nv-unread-badge], [data-notif-badge]').forEach((el) => {
            el.textContent = String(unread);
            if (el.classList.contains('nv-nav-count') || el.hasAttribute('data-notif-badge')) {
                el.style.display = unread > 0 ? '' : 'none';
                el.hidden = unread <= 0;
            }
        });
        document.querySelectorAll('[data-nv-unread-dot]').forEach((el) => {
            el.style.display = unread > 0 ? '' : 'none';
        });
    }

    function dispatchApi(routeKey, payload) {
        if (!window.nvCustomerApi || typeof window.nvCustomerApi.dispatch !== 'function') return;
        Promise.resolve(window.nvCustomerApi.dispatch(routeKey, payload)).catch((err) => {
            if (typeof window.nvToast === 'function') {
                window.nvToast((err && err.message) || 'Could not sync notification status.', 'bad');
            }
        });
    }

    function scheduleSync() {
        requestAnimationFrame(() => syncBadges());
        setTimeout(syncBadges, 0);
    }

    // Capture phase runs before dashboard.js mutates DOM classes & localStorage
    ntfPage.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-ntf-open]');
        if (openBtn) {
            const row = openBtn.closest('[data-ntf-id]');
            if (row) {
                const id = row.dataset.ntfId;
                currentOpenId = id;
                if (row.classList.contains('is-unread')) {
                    dispatchApi('notifications.mark_read', { id, read: true });
                }
                scheduleSync();
            }
            return;
        }

        const toggleBtn = e.target.closest('[data-ntf-toggle-read]');
        if (toggleBtn) {
            const row = toggleBtn.closest('[data-ntf-id]');
            if (row) {
                const id = row.dataset.ntfId;
                const willRead = row.classList.contains('is-unread');
                dispatchApi('notifications.mark_read', { id, read: willRead });
                scheduleSync();
            }
            return;
        }

        const delBtn = e.target.closest('[data-ntf-delete]');
        if (delBtn) {
            const row = delBtn.closest('[data-ntf-id]');
            if (row) {
                const id = row.dataset.ntfId;
                dispatchApi('notifications.mark_read', { id, read: true, deleted: true });
                scheduleSync();
            }
        }
    }, true);

    const nmUnread = document.getElementById('nv-nm-unread');
    nmUnread?.addEventListener('click', () => {
        if (!currentOpenId) return;
        dispatchApi('notifications.mark_read', { id: currentOpenId, read: false });
        scheduleSync();
    }, true);

    document.querySelectorAll('[data-nv-mark-all]').forEach((btn) => {
        btn.addEventListener('click', () => {
            dispatchApi('notifications.mark_all', { ids: Object.keys(seedMap), read: true });
            scheduleSync();
        }, true);
    });

    popItems.forEach((el) => {
        el.addEventListener('click', () => {
            const id = el.dataset.ntfPopId;
            if (id && el.classList.contains('is-unread')) {
                dispatchApi('notifications.mark_read', { id, read: true });
            }
            scheduleSync();
        }, true);
    });

    window.addEventListener('storage', (e) => {
        if (e.key === NTF_KEY) syncBadges();
    });

    // Keep badge synced after dashboard.js runs on defer
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scheduleSync);
    } else {
        scheduleSync();
    }
    window.addEventListener('load', syncBadges);
})();
</script>
