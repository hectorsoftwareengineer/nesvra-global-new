<?php

declare(strict_types=1);
/**
 * Ops Alerts & Notifications (app/ops/pages/notifications.php)
 */

$nfE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$nfItems = nv_ops_get_notifications();
$nfUnread = count(array_filter($nfItems, static fn(array $n): bool => !empty($n['unread'])));
$nfCats = ['all' => 'All', 'fulfilment' => 'Fulfilment', 'finance' => 'Finance', 'support' => 'Support', 'providers' => 'Providers'];
?>
<style>
.nv-ops-nf { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-ops-nf-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-ops-nf-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-ops-nf-pill {
    height: 32px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-nf-pill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-nf-list { display: flex; flex-direction: column; }
.nv-ops-nf-row {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 14px;
    padding: 16px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-ops-nf-row:last-child { border-bottom: 0; }
.nv-ops-nf-row.is-unread { background: rgba(43, 91, 255, 0.045); }
html[data-theme="dark"] .nv-ops-nf-row.is-unread { background: rgba(96, 165, 250, 0.09); }
.nv-ops-nf-dot { width: 9px; height: 9px; border-radius: 50%; margin-top: 6px; flex: none; background: transparent; }
.nv-ops-nf-row.is-unread .nv-ops-nf-dot { background: var(--nv-brand-blue, #2b5bff); }
.nv-ops-nf-main { display: flex; gap: 12px; flex: 1; min-width: 0; }
.nv-ops-nf-title { font-size: 14px; font-weight: 700; color: var(--nv-ink); text-decoration: none; }
.nv-ops-nf-title:hover { color: var(--nv-brand-blue, #2b5bff); }
.nv-ops-nf-msg { margin: 4px 0 0; font-size: 13px; color: var(--nv-muted); line-height: 1.45; }
.nv-ops-nf-meta { margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 11.5px; color: var(--nv-muted); }
</style>

<div class="nv-ops-nf">
    <div class="nv-ops-nf-top">
        <div class="nv-ops-nf-pills" role="group" aria-label="Filter alerts">
            <?php foreach ($nfCats as $ck => $cl): ?>
                <button type="button" class="nv-ops-nf-pill<?= $ck === 'all' ? ' is-active' : '' ?>" data-nf-cat="<?= $nfE($ck) ?>"><?= $nfE($cl) ?></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-nf-all" style="height:36px;padding:0 15px"<?= $nfUnread === 0 ? ' disabled' : '' ?>>Mark all read</button>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Operations alert feed">
        <div class="nv-ops-nf-list" id="nv-ops-nf-list">
            <?php foreach ($nfItems as $item):
                $unread = !empty($item['unread']);
            ?>
                <article class="nv-ops-nf-row<?= $unread ? ' is-unread' : '' ?>" data-nf-row data-cat="<?= $nfE($item['cat']) ?>" data-id="<?= $nfE($item['id']) ?>">
                    <div class="nv-ops-nf-main">
                        <span class="nv-ops-nf-dot" aria-hidden="true"></span>
                        <div>
                            <a class="nv-ops-nf-title" href="<?= $nfE($item['href']) ?>"><?= $nfE($item['title']) ?></a>
                            <p class="nv-ops-nf-msg"><?= $nfE($item['msg']) ?></p>
                            <div class="nv-ops-nf-meta">
                                <span class="nv-pill is-info"><?= $nfE(ucfirst((string) $item['cat'])) ?></span>
                                <span class="nv-mono"><?= $nfE($item['ref']) ?></span>
                                <span>&middot;</span>
                                <span><?= $nfE($item['time']) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php if ($unread): ?>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" data-nf-read="<?= $nfE($item['id']) ?>" style="height:30px;padding:0 11px;font-size:12px;flex:none">Mark read</button>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-nf-row]'));
    const catBtns = Array.from(document.querySelectorAll('[data-nf-cat]'));
    const allBtn = document.getElementById('nv-ops-nf-all');

    catBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.getAttribute('data-nf-cat') || 'all';
            catBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            rows.forEach((r) => { r.hidden = (cat !== 'all' && r.getAttribute('data-cat') !== cat); });
        });
    });

    document.querySelectorAll('[data-nf-read]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-nf-read') || '';
            btn.disabled = true;
            const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('notifications.mark_read', { id }) : { ok: true };
            if (!res || !res.ok) {
                btn.disabled = false;
                if (window.nvOpsUi) window.nvOpsUi.toast((res && res.error) || 'Failed to mark alert read.');
                return;
            }
            const row = btn.closest('[data-nf-row]');
            if (row) row.classList.remove('is-unread');
            btn.remove();
            if (window.nvOpsUi) window.nvOpsUi.toast('Alert marked as read.');
        });
    });

    if (allBtn) {
        allBtn.addEventListener('click', async () => {
            allBtn.disabled = true;
            const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('notifications.mark_all', {}) : { ok: true };
            if (!res || !res.ok) {
                allBtn.disabled = false;
                if (window.nvOpsUi) window.nvOpsUi.toast((res && res.error) || 'Failed to mark all read.');
                return;
            }
            rows.forEach((r) => r.classList.remove('is-unread'));
            document.querySelectorAll('[data-nf-read]').forEach((b) => b.remove());
            if (window.nvOpsUi) window.nvOpsUi.toast('All alerts marked as read.');
        });
    }
})();
</script>
