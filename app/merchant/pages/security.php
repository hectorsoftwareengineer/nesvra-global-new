<?php

declare(strict_types=1);
/**
 * Merchant Security (app/merchant/pages/security.php)
 * Clean 1-per-row progressive settings cards matching Customer Security UX.
 * 3 Tostra .nv-tabs: Team policies & 2FA | Active sessions & devices | Login history
 */

$tabParam = $_GET['tab'] ?? 'policies';
$activeTab = in_array($tabParam, ['policies', 'sessions', 'history'], true) ? $tabParam : 'policies';
?>
<div class="nv-ov" id="nv-msec-page">

    <nav class="nv-tabs" role="tablist" aria-label="Security sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'policies' ? ' is-active' : '' ?>" data-msec-tab="policies" role="tab" aria-selected="<?= $activeTab === 'policies' ? 'true' : 'false' ?>">Team policies &amp; 2FA</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'sessions' ? ' is-active' : '' ?>" data-msec-tab="sessions" role="tab" aria-selected="<?= $activeTab === 'sessions' ? 'true' : 'false' ?>">Active sessions &amp; devices <span class="nv-tabs__badge"><?= count($nvMerchantSessions) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-msec-tab="history" role="tab" aria-selected="<?= $activeTab === 'history' ? 'true' : 'false' ?>">Login history</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: 1-per-row Security Policies -->
    <div data-msec-panel="policies"<?= $activeTab === 'policies' ? '' : ' hidden' ?> style="display:flex;flex-direction:column;gap:12px">
        <?php foreach ([
            ['Mandatory team 2FA',               'Require TOTP authenticator app on every staff login.',                'Enforced',  'is-good', true],
            ['Payout dual-control threshold',    'Require second-signer approval for payouts above $1,000 USD equiv.',  '$1,000',    'is-info', true],
            ['Session idle timeout',             'Automatically sign out inactive browser sessions after 30 minutes.',  '30 min',    'is-good', true],
            ['API key 90-day rotation policy',   'Alert workspace owners 21 days before secret key expiration.',        'Active',    'is-warn', true],
            ['Login alert emails',               'Notify Owners immediately on logins from unrecognized devices.',      'On',        'is-good', true],
        ] as [$title, $desc, $badge, $tone, $checked]): ?>
            <section class="nv-card" style="padding:18px 22px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
                <div style="min-width:220px;flex:1">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <strong style="font-size:15px;color:var(--nv-ink)"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="nv-pill <?= $tone ?>"><?= htmlspecialchars($badge, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <p class="nv-muted" style="margin:4px 0 0;font-size:13px"><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer">
                    <input type="checkbox" class="nv-msec-tog" data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" <?= $checked ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:#2B5BFF">
                    Enabled
                </label>
            </section>
        <?php endforeach; ?>
    </div>

    <!-- Tab 2: Active sessions -->
    <section class="nv-card nv-card--flush" data-msec-panel="sessions"<?= $activeTab === 'sessions' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Active sessions &amp; devices</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Signed-in browsers and mobile apps across your team.</p></div>
            <button type="button" id="nv-msec-signall" class="nv-btn-ghost" style="height:36px;padding:0 14px">Sign out all other sessions</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead><tr><th>Team member</th><th>Device</th><th>Location &amp; IP</th><th>Last seen</th><th class="is-num">Action</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantSessions as $se): ?>
                        <tr>
                            <td data-label="Member"><strong><?= htmlspecialchars($se['member'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Device"><?= htmlspecialchars($se['device'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Location"><span class="nv-muted"><?= htmlspecialchars($se['location'] . ' · ' . $se['ip'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Last seen"><span class="nv-pill <?= $se['current'] ? 'is-good' : 'is-info' ?>"><?= htmlspecialchars($se['last'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num">
                                <?php if ($se['current']): ?>
                                    <span class="nv-muted" style="font-size:12px">This device</span>
                                <?php else: ?>
                                    <button type="button" class="nv-btn-ghost nv-msec-rev" style="height:30px;padding:0 10px;font-size:12px">Revoke</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Login history -->
    <section class="nv-card nv-card--flush" data-msec-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Login history</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Recent authentication attempts for Brightpath Retail Ltd.</p></div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead><tr><th>Timestamp</th><th>Team member</th><th>Device</th><th>IP &amp; Location</th><th>Outcome</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantLogins as $lg): ?>
                        <tr>
                            <td data-label="Timestamp"><span class="nv-muted"><?= htmlspecialchars($lg['time'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Member"><strong><?= htmlspecialchars($lg['member'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Device"><?= htmlspecialchars($lg['device'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="IP"><span class="nv-muted"><?= htmlspecialchars($lg['ip'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Outcome"><span class="nv-pill <?= $lg['status'] === 'Success' ? 'is-good' : 'is-bad' ?>"><?= htmlspecialchars($lg['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-msec-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-msec-panel]'));
    const line = document.querySelector('#nv-msec-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-msec-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.msecTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.msecPanel !== tg; });
    }));
    document.querySelectorAll('.nv-msec-tog').forEach((cb) => cb.addEventListener('change', () => {
        window.nvToast?.(`${cb.dataset.title}: ${cb.checked ? 'enabled' : 'disabled'}.`);
    }));
    document.querySelectorAll('.nv-msec-rev').forEach((b) => b.addEventListener('click', () => { b.closest('tr').remove(); window.nvToast?.('Session revoked.'); }));
    document.getElementById('nv-msec-signall').addEventListener('click', () => {
        document.querySelectorAll('.nv-msec-rev').forEach((b) => b.closest('tr').remove());
        window.nvToast?.('All other sessions signed out.');
    });
})();
</script>
