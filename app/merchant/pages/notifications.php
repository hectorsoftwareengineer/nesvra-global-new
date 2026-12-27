<?php

declare(strict_types=1);
/**
 * Merchant Notifications & Service Notices (app/merchant/pages/notifications.php)
 * Combines Business Alerts (synced with header bell) and Provider & Service Notices.
 */
$activeTab = (($_GET['tab'] ?? '') === 'notices') ? 'notices' : 'alerts';
$unreadCount = 0;
foreach ($nvMerchantNotifs as $nItem) {
    if (($nItem['unread'] ?? false) === true) {
        $unreadCount++;
    }
}
$sevCls = static fn(string $sev): string => match ($sev) {
    'High', 'Critical' => 'is-bad',
    'Medium'           => 'is-warn',
    default            => 'is-info',
};
$stCls = static fn(string $st): string => $st === 'Resolved' ? 'is-good' : 'is-warn';
?>

<style>
.nv-mn-panel[hidden] { display: none !important; }
.nv-mn-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--nv-line);
    transition: background-color .15s ease;
}
.nv-mn-row:last-child { border-bottom: 0; }
.nv-mn-row.is-unread { background: rgba(43, 91, 255, 0.04); }
.nv-mn-row__main { display: flex; align-items: flex-start; gap: 12px; min-width: 0; flex: 1; }
.nv-mn-row__copy { min-width: 0; flex: 1; }
.nv-mn-row__copy b { display: block; font-size: 14px; font-weight: 600; color: var(--nv-ink); }
.nv-mn-row__copy p { margin: 3px 0 6px; font-size: 13px; color: var(--nv-muted); line-height: 1.45; }
.nv-mn-row__meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 11.5px; color: var(--nv-muted); }
@media (max-width: 640px) {
    .nv-mn-row { flex-direction: column; }
}
</style>

<div class="nv-ov" id="nv-mn-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Notifications sections">
        <button type="button" data-mn-tab="alerts" role="tab" aria-selected="<?= $activeTab === 'alerts' ? 'true' : 'false' ?>">
            Business alerts
            <span class="nv-tabs__badge" data-nv-unread-badge><?= $unreadCount ?></span>
        </button>
        <button type="button" data-mn-tab="notices" role="tab" aria-selected="<?= $activeTab === 'notices' ? 'true' : 'false' ?>">
            Provider &amp; service notices
            <span class="nv-tabs__badge"><?= count($nvMerchantIncidents) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Business Alerts -->
    <div class="nv-mn-panel" id="nv-mn-panel-alerts" role="tabpanel"<?= $activeTab === 'alerts' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Business alerts</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Settlements, API key rotation reminders, and bulk order updates</small>
                </div>
                <button type="button" class="nv-link-pill" data-nv-mark-all style="height:34px;font-size:12px">Mark all read</button>
            </div>

            <div>
                <?php foreach ($nvMerchantNotifs as $n): ?>
                    <article class="nv-mn-row<?= !empty($n['unread']) ? ' is-unread' : '' ?>" data-ntf-id="<?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?>" data-ntf-cat="<?= htmlspecialchars($n['cat'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="nv-mn-row__main">
                            <span class="nv-ntf-ico tone-<?= htmlspecialchars($n['tone'], ENT_QUOTES, 'UTF-8') ?>" style="width:36px;height:36px;border-radius:11px" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= nv_notif_icon_svg($n['cat']) ?></svg>
                            </span>
                            <div class="nv-mn-row__copy">
                                <b><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                <p><?= htmlspecialchars($n['body'], ENT_QUOTES, 'UTF-8') ?></p>
                                <div class="nv-mn-row__meta">
                                    <span class="nv-pill is-info"><?= htmlspecialchars($n['cat'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span><?= htmlspecialchars($n['time'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </div>
                        </div>
                        <a href="<?= htmlspecialchars($n['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-sn-act is-data" style="flex:none">
                            <?= htmlspecialchars($n['cta'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Tab 2: Provider & Service Notices -->
    <div class="nv-mn-panel" id="nv-mn-panel-notices" role="tabpanel"<?= $activeTab === 'notices' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Provider &amp; service notices</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Operational notices that may affect API fulfilment or delivery times</small>
                </div>
                <span class="nv-pill is-good">All core APIs operational</span>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" data-nv-auto-pager>
                    <thead>
                        <tr>
                            <th>Incident</th>
                            <th>Service</th>
                            <th>Severity</th>
                            <th>Updated</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvMerchantIncidents as $inc): ?>
                            <tr>
                                <td>
                                    <b><?= htmlspecialchars($inc['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <small><?= htmlspecialchars($inc['impact'], ENT_QUOTES, 'UTF-8') ?></small>
                                </td>
                                <td><?= htmlspecialchars($inc['service'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill <?= $sevCls($inc['severity']) ?>"><?= htmlspecialchars($inc['severity'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($inc['updated'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="nv-pill <?= $stCls($inc['status']) ?>"><?= htmlspecialchars($inc['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>

<script>
(function () {
    'use strict';
    const tabBtns = Array.from(document.querySelectorAll('[data-mn-tab]'));
    const panels = {
        alerts: document.getElementById('nv-mn-panel-alerts'),
        notices: document.getElementById('nv-mn-panel-notices'),
    };
    function setTab(t) {
        const next = t === 'notices' ? 'notices' : 'alerts';
        Object.keys(panels).forEach((k) => { if (panels[k]) panels[k].hidden = (k !== next); });
        tabBtns.forEach((b) => b.setAttribute('aria-selected', b.dataset.mnTab === next ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (next === 'notices') u.searchParams.set('tab', 'notices');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }
    tabBtns.forEach((b) => b.addEventListener('click', () => setTab(b.dataset.mnTab)));

    document.querySelectorAll('[data-nv-mark-all]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const rows = Array.from(document.querySelectorAll('#nv-mn-panel-alerts .nv-mn-row.is-unread'));
            const ids = rows.map((r) => r.dataset.ntfId).filter(Boolean);
            rows.forEach((r) => r.classList.remove('is-unread'));
            const badge = document.querySelector('#nv-mn-page [data-nv-unread-badge]');
            if (badge) badge.textContent = '0';
            window.nvMerchantApi?.dispatch('notifications.mark_all_read', { ids });
            window.nvToast?.('All alerts marked as read.');
        });
    });
})();
</script>
