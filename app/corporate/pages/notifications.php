<?php

declare(strict_types=1);
/**
 * Corporate Notifications (app/corporate/pages/notifications.php)
 * Filterable org alerts (All | Approvals | Budgets | Delivery) with inline Approve/Reject and Detail Modal.
 */
$sevCls = static fn(string $s): string => match ($s) { 'good' => 'is-good', 'warn' => 'is-warn', 'bad' => 'is-bad', default => 'is-info' };
$unreadCnt = count(array_filter($nvCorpNotifs, static fn($n) => !empty($n['unread'])));
?>
<div class="nv-ov" id="nv-cnot-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Notifications</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px"><span id="nv-cnot-cnt"><?= $unreadCnt ?></span> unread organisation alerts.</p></div>
            <button type="button" class="nv-btn-ghost" id="nv-cnot-mark" style="height:36px;padding:0 14px">Mark all read</button>
        </div>
        <div class="nv-ord-pills">
            <button type="button" class="nv-mkt-tab is-active" data-cnot-cat="all">All <span><?= count($nvCorpNotifs) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-cnot-cat="approvals">Approvals</button>
            <button type="button" class="nv-mkt-tab" data-cnot-cat="budgets">Budgets</button>
            <button type="button" class="nv-mkt-tab" data-cnot-cat="delivery">Delivery</button>
        </div>
        <div id="nv-cnot-list">
            <?php foreach ($nvCorpNotifs as $n):
                $amtLbl = $n['usd'] > 0 ? nv_fmt_local((float) $n['usd']) : '';
                $p = htmlspecialchars(json_encode(array_merge($n, ['amt' => $amtLbl])), ENT_QUOTES, 'UTF-8');
            ?>
                <article data-cnot-row data-id="<?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?>" data-cat="<?= htmlspecialchars($n['cat'], ENT_QUOTES, 'UTF-8') ?>" class="<?= !empty($n['unread']) ? 'is-unread' : '' ?>" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:16px 20px;border-top:1px solid var(--nv-line);flex-wrap:wrap">
                    <div style="flex:1;min-width:240px">
                        <strong style="font-size:14.5px;display:block;color:var(--nv-ink)"><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <p class="nv-muted" style="margin:3px 0 6px;font-size:13px"><?= htmlspecialchars($n['msg'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div style="display:flex;align-items:center;gap:8px;font-size:11.5px;color:var(--nv-muted);flex-wrap:wrap">
                            <span class="nv-pill <?= $sevCls($n['severity']) ?>"><?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= htmlspecialchars($n['dept'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if ($amtLbl !== ''): ?><span>&middot; <strong><?= htmlspecialchars($amtLbl, ENT_QUOTES, 'UTF-8') ?></strong></span><?php endif; ?>
                            <span>&middot; <?= htmlspecialchars($n['time'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap" data-cnot-acts>
                        <?php if ($n['action'] === 'approve'): ?>
                            <button type="button" class="nv-pbtn nv-pbtn--add" data-cnot-dec="Approved" data-ref="<?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Approve</button>
                            <button type="button" class="nv-btn-ghost" data-cnot-dec="Rejected" data-ref="<?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Reject</button>
                        <?php endif; ?>
                        <button type="button" class="nv-btn-ghost" data-cnot-view="<?= $p ?>" style="height:32px;padding:0 12px;font-size:12px">Details</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<div class="nv-modal" id="nv-cnot-modal" hidden>
    <div class="nv-modal__backdrop" data-cnot-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cnot-close>&times;</button>
        <span class="nv-modal__cat" id="nv-cnot-mref">REF</span>
        <h3 class="nv-modal__title" id="nv-cnot-mtitle" style="margin:6px 0 8px">Alert</h3>
        <p class="nv-muted" id="nv-cnot-mmsg" style="margin:0 0 16px;font-size:13.5px"></p>
        <div style="display:flex;justify-content:flex-end;gap:8px">
            <button type="button" class="nv-btn-ghost" data-cnot-close style="height:38px;padding:0 14px">Close</button>
            <a id="nv-cnot-mcta" href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Open section</a>
        </div>
    </div>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-cnot-row]'));
    const sync = () => { document.getElementById('nv-cnot-cnt').textContent = String(rows.filter((r) => r.classList.contains('is-unread')).length); };
    document.querySelectorAll('[data-cnot-cat]').forEach((b) => b.addEventListener('click', () => {
        const c = b.dataset.cnotCat;
        document.querySelectorAll('[data-cnot-cat]').forEach((x) => x.classList.toggle('is-active', x === b));
        rows.forEach((r) => { r.style.display = (c === 'all' || r.dataset.cat === c) ? 'flex' : 'none'; });
    }));
    document.getElementById('nv-cnot-mark').addEventListener('click', () => {
        const ids = rows.filter((r) => r.classList.contains('is-unread')).map((r) => r.dataset.id).filter(Boolean);
        window.nvCorpApi?.dispatch('notifications.mark_all_read', { ids })?.catch((err) => { if (window.nvToast) window.nvToast(err?.message || 'Could not mark notifications read.', 'bad'); });
        rows.forEach((r) => r.classList.remove('is-unread'));
        sync();
        if (window.nvToast) window.nvToast('All notifications marked read.');
    });
    document.querySelectorAll('[data-cnot-dec]').forEach((b) => b.addEventListener('click', () => {
        const st = b.dataset.cnotDec, ref = b.dataset.ref, row = b.closest('[data-cnot-row]'), acts = b.closest('[data-cnot-acts]'), det = acts.querySelector('[data-cnot-view]');
        const id = row ? row.dataset.id : '';
        window.nvCorpApi?.dispatch('approvals.decide', { id: ref, status: st, source: 'notifications', notification_id: id })?.catch((err) => { if (window.nvToast) window.nvToast(err?.message || 'Approval decision failed.', 'bad'); });
        window.nvCorpApi?.dispatch('notifications.mark_read', { id, ref })?.catch(() => {});
        row.classList.remove('is-unread'); acts.innerHTML = `<span class="nv-pill ${st === 'Approved' ? 'is-good' : 'is-bad'}">${st}</span>`; if (det) acts.appendChild(det); sync();
        if (window.nvToast) window.nvToast(`${ref} ${st.toLowerCase()}.`);
    }));
    const m = document.getElementById('nv-cnot-modal');
    document.querySelectorAll('[data-cnot-view]').forEach((b) => b.addEventListener('click', () => {
        const d = JSON.parse(b.dataset.cnotView);
        const row = b.closest('[data-cnot-row]');
        if (row && row.classList.contains('is-unread')) {
            row.classList.remove('is-unread');
            sync();
            window.nvCorpApi?.dispatch('notifications.mark_read', { id: d.id || row.dataset.id || '', ref: d.ref || '' })?.catch(() => {});
        }
        document.getElementById('nv-cnot-mref').textContent = d.ref;
        document.getElementById('nv-cnot-mtitle').textContent = d.title;
        document.getElementById('nv-cnot-mmsg').textContent = d.msg;
        const c = document.getElementById('nv-cnot-mcta'); c.href = d.cta_url; c.textContent = d.cta_lbl;
        m.hidden = false;
    }));
    document.querySelectorAll('[data-cnot-close]').forEach((el) => el.addEventListener('click', () => { m.hidden = true; }));
})();
</script>
