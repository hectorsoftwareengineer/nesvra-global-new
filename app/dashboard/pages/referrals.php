<?php

declare(strict_types=1);
/**
 * Customer Referrals Page (app/dashboard/pages/referrals.php)
 * Invite link sharing, 3-step explainer, and referral status table seeded from $nvReferralsSeed.
 */

require dirname(__DIR__) . '/partials/shop-data.php';

$referralCode = (string) ($nvCustomerProfile['referral_code'] ?? 'ADA-NSV-24');
$referralLink = 'https://nesvra.com/r/' . $referralCode;
$referrals    = $nvReferralsSeed ?? [];
$isConverted  = ($nvActiveCur !== 'USD');

$invitedCount    = count($referrals);
$firstOrderCount = 0;
$totalEarnedUsd  = 0.0;
$paidCount       = 0;
$pendingCount    = 0;
$expiredCount    = 0;

foreach ($referrals as $ref) {
    if (!empty($ref['ordered'])) {
        $firstOrderCount++;
    }
    $st = (string) ($ref['status'] ?? 'Pending');
    if ($st === 'Paid') {
        $paidCount++;
        $totalEarnedUsd += (float) ($ref['usd'] ?? 0);
    } elseif ($st === 'Pending') {
        $pendingCount++;
    } else {
        $expiredCount++;
    }
}

$initialsFor = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $ini = '';
    foreach (array_slice($parts, 0, 2) as $p) {
        if ($p !== '') {
            $ini .= strtoupper(substr($p, 0, 1));
        }
    }
    return $ini !== '' ? $ini : 'NV';
};

$initialTab = (strtolower((string) ($_GET['tab'] ?? '')) === 'invited') ? 'invited' : 'invite';
?>

<div class="nv-ov" id="nv-referrals-page">

    <!-- Tostra Underline Tabs: Invite & earn | Invited friends -->
    <div class="nv-tabs" role="tablist" aria-label="Referral sections">
        <button
            type="button"
            data-ref-tab="invite"
            role="tab"
            aria-controls="nv-ref-panel-invite"
            aria-selected="<?= $initialTab === 'invite' ? 'true' : 'false' ?>"
        >
            Invite &amp; earn
        </button>
        <button
            type="button"
            data-ref-tab="invited"
            role="tab"
            aria-controls="nv-ref-panel-invited"
            aria-selected="<?= $initialTab === 'invited' ? 'true' : 'false' ?>"
        >
            Invited friends
            <span class="nv-tabs__badge"><?= $invitedCount ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Invite & earn (Deep Navy Referral Invite Card + How It Works 3-Step Card) -->
    <div id="nv-ref-panel-invite" role="tabpanel"<?= $initialTab === 'invite' ? '' : ' hidden' ?>>
        <div class="nv-wallet-top">
        <section class="nv-wallet-hero" aria-label="Referral invite">
            <div class="nv-wallet-hero__head">
                <span class="nv-wallet-hero__lbl">
                    <i>REF</i> Invite friends &amp; earn
                </span>
                <span class="nv-wallet-hero__badge">Code: <?= htmlspecialchars($referralCode, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <div>
                <h2 style="margin:0 0 8px;font-size:22px;font-weight:600;letter-spacing:-0.02em;color:#ffffff">
                    Share Nesvra, earn <?= nv_fmt_local(5.00) ?> per friend
                </h2>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.18);border-radius:14px;padding:8px 10px 8px 14px">
                    <input
                        type="text"
                        id="nv-ref-link"
                        value="<?= htmlspecialchars($referralLink, ENT_QUOTES, 'UTF-8') ?>"
                        readonly
                        aria-label="Your referral link"
                        style="flex:1;min-width:180px;background:transparent;border:0;color:#ffffff;font-family:var(--nv-mono);font-size:13px;outline:none"
                    >
                    <button type="button" id="nv-ref-copy-btn" class="nv-wh-btn nv-wh-btn--primary" style="cursor:pointer;height:34px;padding:0 14px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        Copy link
                    </button>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;padding-top:4px">
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:14px;padding:10px 12px">
                    <span style="display:block;font-size:11.5px;color:rgba(255,255,255,0.72)">Invited</span>
                    <b style="font-size:19px;font-weight:600;color:#ffffff;font-variant-numeric:tabular-nums"><?= $invitedCount ?></b>
                </div>
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:14px;padding:10px 12px">
                    <span style="display:block;font-size:11.5px;color:rgba(255,255,255,0.72)">First order</span>
                    <b style="font-size:19px;font-weight:600;color:#ffffff;font-variant-numeric:tabular-nums"><?= $firstOrderCount ?></b>
                </div>
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:14px;padding:10px 12px">
                    <span style="display:block;font-size:11.5px;color:rgba(255,255,255,0.72)">Total earned</span>
                    <b style="font-size:19px;font-weight:600;color:#ffffff;font-variant-numeric:tabular-nums"><?= nv_fmt_local($totalEarnedUsd) ?></b>
                    <?php if ($isConverted): ?>
                        <small style="display:block;font-size:11px;color:rgba(255,255,255,0.62)"><?= nv_fmt_usd($totalEarnedUsd) ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- How it works 3-step card -->
        <section class="nv-card" style="display:flex;flex-direction:column;justify-content:space-between">
            <div>
                <div class="nv-chead" style="margin-bottom:14px">
                    <h2>How it works</h2>
                    <span class="nv-pill is-good">Instant credit</span>
                </div>
                <ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px">
                    <li style="display:flex;align-items:flex-start;gap:12px">
                        <span style="flex:none;width:26px;height:26px;border-radius:999px;background:var(--nv-card-2);border:1px solid var(--nv-line);display:grid;place-items:center;font-size:12px;font-weight:600;color:var(--nv-ink)">1</span>
                        <div>
                            <b style="display:block;font-size:13.5px;color:var(--nv-ink)">1. Share your link</b>
                            <span style="font-size:12.5px;color:var(--nv-muted)">Send your personal invite URL to friends or colleagues.</span>
                        </div>
                    </li>
                    <li style="display:flex;align-items:flex-start;gap:12px">
                        <span style="flex:none;width:26px;height:26px;border-radius:999px;background:var(--nv-card-2);border:1px solid var(--nv-line);display:grid;place-items:center;font-size:12px;font-weight:600;color:var(--nv-ink)">2</span>
                        <div>
                            <b style="display:block;font-size:13.5px;color:var(--nv-ink)">2. Friend places first <?= nv_fmt_local(10.00) ?>+ order</b>
                            <span style="font-size:12.5px;color:var(--nv-muted)">They sign up and spend at least <?= nv_fmt_local(10.00) ?><?= $isConverted ? ' (' . nv_fmt_usd(10.00) . ')' : '' ?> on any product.</span>
                        </div>
                    </li>
                    <li style="display:flex;align-items:flex-start;gap:12px">
                        <span style="flex:none;width:26px;height:26px;border-radius:999px;background:var(--nv-accent);display:grid;place-items:center;font-size:12px;font-weight:700;color:#ffffff">3</span>
                        <div>
                            <b style="display:block;font-size:13.5px;color:var(--nv-ink)">3. Both earn <?= nv_fmt_local(5.00) ?> credit</b>
                            <span style="font-size:12.5px;color:var(--nv-muted)">You both receive <?= nv_fmt_local(5.00) ?><?= $isConverted ? ' (' . nv_fmt_usd(5.00) . ')' : '' ?> in wallet credit.</span>
                        </div>
                    </li>
                </ol>
            </div>
        </section>
        </div>
    </div>

    <!-- Tab 2: Invited friends (Flush Tostra Table) -->
    <section class="nv-card nv-card--flush" id="nv-ref-panel-invited" role="tabpanel"<?= $initialTab === 'invited' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">People you invited</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Track sign-ups, first qualifying orders, and paid referral rewards</small>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Referral status filter">
            <button type="button" class="nv-mkt-tab is-active" data-ref-status="all" role="tab" aria-selected="true">
                All <span><?= $invitedCount ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-ref-status="paid" role="tab" aria-selected="false">
                Paid <span><?= $paidCount ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-ref-status="pending" role="tab" aria-selected="false">
                Pending <span><?= $pendingCount ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-ref-status="expired" role="tab" aria-selected="false">
                Expired <span><?= $expiredCount ?></span>
            </button>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-ref-table">
                <thead>
                    <tr>
                        <th>Friend</th>
                        <th>Joined</th>
                        <th>First order</th>
                        <th>Reward</th>
                        <th class="is-right">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($referrals as $ref):
                        $st = (string) ($ref['status'] ?? 'Pending');
                        $stLower = strtolower($st);
                        $stCls = $st === 'Paid' ? 'is-good' : ($st === 'Pending' ? 'is-warn' : 'is-bad');
                        $ordered = !empty($ref['ordered']);
                        $ini = $initialsFor((string) $ref['friend']);
                        $usd = (float) ($ref['usd'] ?? 5.00);
                    ?>
                        <tr data-ref-row="<?= htmlspecialchars($stLower, ENT_QUOTES, 'UTF-8') ?>">
                            <td>
                                <div style="display:flex;align-items:center;gap:11px">
                                    <span style="flex:none;width:36px;height:36px;border-radius:999px;background:#061B52;color:#ffffff;display:grid;place-items:center;font-size:12px;font-weight:600;letter-spacing:0.02em">
                                        <?= htmlspecialchars($ini, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <div>
                                        <b style="display:block;font-size:13.5px;font-weight:600;color:var(--nv-ink)"><?= htmlspecialchars((string) $ref['friend'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <small style="font-size:12px;color:var(--nv-muted)"><?= htmlspecialchars((string) $ref['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td style="color:var(--nv-muted)"><?= htmlspecialchars((string) $ref['joined'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($ordered): ?>
                                    <span style="color:#15803D;font-weight:600;font-size:13px">Completed</span>
                                <?php else: ?>
                                    <span style="color:var(--nv-muted);font-size:13px">Not yet placed</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-variant-numeric:tabular-nums;font-weight:600">
                                <?= nv_fmt_local($usd) ?>
                                <?php if ($isConverted): ?>
                                    <small style="display:block;font-weight:400;font-size:11.5px;color:var(--nv-muted)"><?= nv_fmt_usd($usd) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="is-right">
                                <span class="nv-pill <?= $stCls ?>"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="nv-toast" id="nv-ref-toast" role="status" aria-live="polite"></div>
</div>

<script>
(function () {
    const linkInput = document.getElementById('nv-ref-link');
    const copyBtn = document.getElementById('nv-ref-copy-btn');
    const toastEl = document.getElementById('nv-ref-toast');
    const panelInvite = document.getElementById('nv-ref-panel-invite');
    const panelInvited = document.getElementById('nv-ref-panel-invited');
    const viewTabs = Array.from(document.querySelectorAll('[data-ref-tab]'));
    const filterTabs = Array.from(document.querySelectorAll('[data-ref-status]'));
    const rows = Array.from(document.querySelectorAll('[data-ref-row]'));
    let toastTimer = null;

    function switchTab(target) {
        const next = target === 'invited' ? 'invited' : 'invite';
        if (panelInvite) panelInvite.hidden = next !== 'invite';
        if (panelInvited) panelInvited.hidden = next !== 'invited';
        viewTabs.forEach((b) => {
            b.setAttribute('aria-selected', b.dataset.refTab === next ? 'true' : 'false');
        });
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('tab', next);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        window.dispatchEvent(new Event('resize'));
    }

    viewTabs.forEach((tab) => {
        tab.addEventListener('click', () => switchTab(tab.dataset.refTab));
    });

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
    }

    if (copyBtn && linkInput) {
        const refCode = <?= json_encode($referralCode) ?>;
        copyBtn.addEventListener('click', async () => {
            const url = linkInput.value;
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                window.nvCustomerApi.dispatch('referrals.share', { code: refCode, url, channel: 'copy_link' });
            }
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(url);
                } else {
                    linkInput.select();
                    document.execCommand('copy');
                }
                showToast('Referral link copied to clipboard.');
            } catch (e) {
                linkInput.select();
                showToast('Select and copy your link: ' + url);
            }
        });
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-ref-status') || 'all';
            filterTabs.forEach(t => {
                const active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            rows.forEach(row => {
                const st = row.getAttribute('data-ref-row') || '';
                row.style.display = (target === 'all' || st === target) ? '' : 'none';
            });
        });
    });
})();
</script>
