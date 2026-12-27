<?php

declare(strict_types=1);
/**
 * Agent Alerts, Tasks & Notifications (app/agent/pages/notifications.php)
 * Filterable feed (All | Approvals | Float alerts | Sales & system) with inline Approve/Decline
 * actions, Mark all read, and a complete #nv-anot-modal Alert Detail Modal.
 */

$sevCls = static fn(string $s): string => match ($s) {
    'good' => 'is-good',
    'warn' => 'is-warn',
    'bad'  => 'is-bad',
    default => 'is-info',
};
$unreadCnt = count(array_filter($nvAgentNotifs, static fn(array $n): bool => !empty($n['unread'])));
?>

<style>
.nv-anot-list { display: flex; flex-direction: column; }
.nv-anot-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 16px 20px;
    border-top: 1px solid var(--nv-line);
    transition: background-color .15s ease;
}
.nv-anot-row:first-child { border-top: 0; }
.nv-anot-row.is-unread { background: rgba(43, 91, 255, 0.035); }
.nv-anot-main { display: flex; align-items: flex-start; gap: 12px; min-width: 0; flex: 1; }
.nv-anot-dot {
    width: 10px; height: 10px; border-radius: 50%; margin-top: 6px; flex: 0 0 auto;
    background: var(--nv-line-2);
}
.nv-anot-row.is-unread .nv-anot-dot { background: #2B5BFF; }
.nv-anot-copy { min-width: 0; }
.nv-anot-copy h3 { margin: 0 0 3px; font-size: 14.5px; font-weight: 700; color: var(--nv-ink); }
.nv-anot-copy p { margin: 0; font-size: 13px; color: var(--nv-muted); line-height: 1.45; }
.nv-anot-meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 7px; font-size: 11.5px; color: var(--nv-muted); }
.nv-anot-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; flex: 0 0 auto; }
@media (max-width: 720px) {
    .nv-anot-row { flex-direction: column; }
    .nv-anot-acts { width: 100%; }
}
</style>

<div class="nv-ov" id="nv-anot-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Alerts &amp; tasks</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px"><span id="nv-anot-unread"><?= $unreadCnt ?></span> unread alerts requiring attention across your branches.</p>
            </div>
            <button type="button" class="nv-btn-ghost" id="nv-anot-markall" style="height:36px;padding:0 14px">Mark all read</button>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Filter alerts">
            <button type="button" class="nv-mkt-tab is-active" data-anot-cat="all" role="tab" aria-selected="true">All <span><?= count($nvAgentNotifs) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-anot-cat="approvals" role="tab" aria-selected="false">Approvals</button>
            <button type="button" class="nv-mkt-tab" data-anot-cat="float" role="tab" aria-selected="false">Float alerts</button>
            <button type="button" class="nv-mkt-tab" data-anot-cat="system" role="tab" aria-selected="false">Sales &amp; system</button>
        </div>

        <div class="nv-anot-list" id="nv-anot-list">
            <?php foreach ($nvAgentNotifs as $n):
                $usdAmt = (float) ($n['usd'] ?? 0);
                $amtLabel = $usdAmt > 0 ? nv_fmt_local($usdAmt) : '';
                $payload = htmlspecialchars(json_encode([
                    'id'       => $n['id'],
                    'title'    => $n['title'],
                    'msg'      => $n['msg'],
                    'ref'      => $n['ref'],
                    'branch'   => $n['branch'],
                    'amount'   => $amtLabel,
                    'time'     => $n['time'],
                    'severity' => $n['severity'],
                    'cta_url'  => $n['cta_url'],
                    'cta_lbl'  => $n['cta_lbl'],
                ]), ENT_QUOTES, 'UTF-8');
            ?>
                <article class="nv-anot-row<?= !empty($n['unread']) ? ' is-unread' : '' ?>" data-anot-row data-cat="<?= htmlspecialchars($n['cat'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="nv-anot-main">
                        <span class="nv-anot-dot" aria-hidden="true"></span>
                        <div class="nv-anot-copy">
                            <h3><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($n['msg'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="nv-anot-meta">
                                <span class="nv-pill <?= $sevCls($n['severity']) ?>"><?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span><?= htmlspecialchars($n['branch'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if ($amtLabel !== ''): ?><span>&middot; <strong><?= htmlspecialchars($amtLabel, ENT_QUOTES, 'UTF-8') ?></strong></span><?php endif; ?>
                                <span>&middot; <?= htmlspecialchars($n['time'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="nv-anot-acts">
                        <?php if ($n['action'] === 'approve'): ?>
                            <button type="button" class="nv-pbtn nv-pbtn--add" data-anot-decide="Approved" data-ref="<?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?>" style="height:34px;padding:0 13px;font-size:12px">Approve</button>
                            <button type="button" class="nv-btn-ghost" data-anot-decide="Declined" data-ref="<?= htmlspecialchars($n['ref'], ENT_QUOTES, 'UTF-8') ?>" style="height:34px;padding:0 12px;font-size:12px">Decline</button>
                        <?php endif; ?>
                        <button type="button" class="nv-btn-ghost" data-anot-view="<?= $payload ?>" style="height:34px;padding:0 12px;font-size:12px">Details</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<!-- Alert Detail Modal -->
<div class="nv-modal" id="nv-anot-modal" hidden>
    <div class="nv-modal__backdrop" data-anot-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-anot-mtitle" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close alert details" data-anot-close>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <span class="nv-modal__cat" id="nv-anot-mref">REF</span>
        <h3 class="nv-modal__title" id="nv-anot-mtitle" style="margin:6px 0 8px">Alert title</h3>
        <p class="nv-muted" id="nv-anot-mmsg" style="margin:0;font-size:13.5px;line-height:1.5"></p>

        <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px;padding:12px 14px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line);font-size:13px">
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Branch / source</span><strong id="nv-anot-mbranch">Ikeja Main</strong></div>
            <div style="display:flex;justify-content:space-between" id="nv-anot-mamtrow"><span class="nv-muted">Amount</span><strong id="nv-anot-mamt">$0.00</strong></div>
            <div style="display:flex;justify-content:space-between"><span class="nv-muted">Time</span><strong id="nv-anot-mtime">Just now</strong></div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px">
            <button type="button" class="nv-btn-ghost" data-anot-close style="height:38px;padding:0 14px">Close</button>
            <a id="nv-anot-mcta" href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Open section</a>
        </div>
    </div>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-anot-row]'));
    const unreadEl = document.getElementById('nv-anot-unread');

    function syncUnread() {
        const n = rows.filter((r) => r.classList.contains('is-unread')).length;
        if (unreadEl) unreadEl.textContent = String(n);
    }

    document.querySelectorAll('[data-anot-cat]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.anotCat;
            document.querySelectorAll('[data-anot-cat]').forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            rows.forEach((r) => { r.style.display = (cat === 'all' || r.dataset.cat === cat) ? '' : 'none'; });
        });
    });

    document.getElementById('nv-anot-markall').addEventListener('click', () => {
        rows.forEach((r) => r.classList.remove('is-unread'));
        syncUnread();
        if (typeof window.nvToast === 'function') window.nvToast('All alerts marked as read.');
    });

    document.querySelectorAll('[data-anot-decide]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-anot-row]');
            const status = btn.dataset.anotDecide;
            const ref = btn.dataset.ref;
            if (!row) return;
            row.classList.remove('is-unread');
            const acts = row.querySelector('.nv-anot-acts');
            const detailsBtn = acts.querySelector('[data-anot-view]');
            const pill = document.createElement('span');
            pill.className = 'nv-pill ' + (status === 'Approved' ? 'is-good' : 'is-bad');
            pill.textContent = status;
            acts.innerHTML = '';
            acts.appendChild(pill);
            if (detailsBtn) acts.appendChild(detailsBtn);
            syncUnread();
            if (typeof window.nvToast === 'function') window.nvToast(`${ref} ${status.toLowerCase()}.`);
        });
    });

    // Alert Detail Modal
    const modal = document.getElementById('nv-anot-modal');
    const amtRow = document.getElementById('nv-anot-mamtrow');
    document.querySelectorAll('[data-anot-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-anot-row]');
            if (row) { row.classList.remove('is-unread'); syncUnread(); }
            try {
                const d = JSON.parse(btn.dataset.anotView);
                document.getElementById('nv-anot-mref').textContent = d.ref;
                document.getElementById('nv-anot-mtitle').textContent = d.title;
                document.getElementById('nv-anot-mmsg').textContent = d.msg;
                document.getElementById('nv-anot-mbranch').textContent = d.branch;
                document.getElementById('nv-anot-mtime').textContent = d.time;
                if (d.amount) {
                    amtRow.hidden = false;
                    document.getElementById('nv-anot-mamt').textContent = d.amount;
                } else {
                    amtRow.hidden = true;
                }
                const cta = document.getElementById('nv-anot-mcta');
                cta.href = d.cta_url || 'index.php?page=overview';
                cta.textContent = d.cta_lbl || 'Open section';
                modal.hidden = false;
            } catch (e) {}
        });
    });
    document.querySelectorAll('[data-anot-close]').forEach((el) => {
        el.addEventListener('click', () => { modal.hidden = true; });
    });
})();
</script>
