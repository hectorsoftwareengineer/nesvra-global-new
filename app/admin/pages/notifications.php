<?php

declare(strict_types=1);
/**
 * Admin Alerts & Notifications (app/admin/pages/notifications.php)
 */

$anE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$anItems = nv_adm_get_notifications();
$anUnread = count(array_filter($anItems, static fn(array $n): bool => !empty($n['unread'])));
?>
<style>
.nv-adm-nf { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-nf-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: center; }
.nv-adm-nf-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-nf-pill {
    height: 32px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-adm-nf-pill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-nf-row {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 14px;
    padding: 16px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-nf-row:last-child { border-bottom: 0; }
.nv-adm-nf-row.is-unread { background: rgba(43, 91, 255, 0.045); }
html[data-theme="dark"] .nv-adm-nf-row.is-unread { background: rgba(96, 165, 250, 0.09); }
</style>

<div class="nv-adm-nf">
    <div class="nv-adm-nf-top">
        <div class="nv-adm-nf-pills">
            <?php foreach (['all' => 'All', 'finance' => 'Finance', 'compliance' => 'Compliance', 'providers' => 'Providers', 'security' => 'Security'] as $ck => $cl): ?>
                <button type="button" class="nv-adm-nf-pill<?= $ck === 'all' ? ' is-active' : '' ?>" data-an-cat="<?= $anE($ck) ?>"><?= $anE($cl) ?></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-an-all" style="height:34px;padding:0 14px"<?= $anUnread === 0 ? ' disabled' : '' ?>>Mark all read</button>
    </div>

    <section class="nv-card nv-card--flush">
        <?php foreach ($anItems as $item): $unread = !empty($item['unread']); ?>
            <article class="nv-adm-nf-row<?= $unread ? ' is-unread' : '' ?>" data-an-row data-cat="<?= $anE($item['cat']) ?>">
                <div>
                    <a href="<?= $anE($item['href']) ?>" style="font-size:14px;font-weight:700;color:var(--nv-ink);text-decoration:none"><?= $anE($item['title']) ?></a>
                    <p style="margin:4px 0 0;font-size:13px;color:var(--nv-muted)"><?= $anE($item['msg']) ?></p>
                    <div style="margin-top:6px;display:flex;gap:8px;align-items:center;font-size:11.5px;color:var(--nv-muted)">
                        <span class="nv-pill is-info"><?= $anE(ucfirst((string) $item['cat'])) ?></span>
                        <span class="nv-mono"><?= $anE($item['ref']) ?></span>
                        <span>&middot; <?= $anE($item['time']) ?></span>
                    </div>
                </div>
                <?php if ($unread): ?>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" data-an-read="<?= $anE($item['id']) ?>" style="height:30px;padding:0 11px;font-size:12px;flex:none">Mark read</button>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-an-row]'));
    document.querySelectorAll('[data-an-cat]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.getAttribute('data-an-cat') || 'all';
            document.querySelectorAll('[data-an-cat]').forEach((b) => b.classList.toggle('is-active', b === btn));
            rows.forEach((r) => { r.hidden = (cat !== 'all' && r.getAttribute('data-cat') !== cat); });
        });
    });
    document.querySelectorAll('[data-an-read]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const res = await window.nvAdminApi.dispatch('notifications.mark_read', { id: btn.getAttribute('data-an-read') });
            if (!res || !res.ok) return;
            btn.closest('[data-an-row]')?.classList.remove('is-unread');
            btn.remove();
            window.nvAdminUi.toast('Alert marked read.');
        });
    });
    document.getElementById('nv-an-all')?.addEventListener('click', async (e) => {
        const res = await window.nvAdminApi.dispatch('notifications.mark_all', {});
        if (!res || !res.ok) return;
        rows.forEach((r) => r.classList.remove('is-unread'));
        document.querySelectorAll('[data-an-read]').forEach((b) => b.remove());
        e.currentTarget.disabled = true;
        window.nvAdminUi.toast('All alerts marked read.');
    });
})();
</script>
