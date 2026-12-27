<?php

declare(strict_types=1);
/**
 * Customer Rewards Wallet & Points Ledger (app/dashboard/pages/rewards.php)
 * Syncs with localStorage (nv_rewards_v1) seeded from $nvRewardsSeed.
 */

require dirname(__DIR__) . '/partials/shop-data.php';

$seedPoints   = (int) ($nvRewardsSeed['points'] ?? 1240);
$seedUsd      = round($seedPoints / 100, 2);
$tier         = (string) ($nvRewardsSeed['tier'] ?? 'Silver');
$nextTier     = (string) ($nvRewardsSeed['nextTier'] ?? 'Gold');
$nextAt       = (int) ($nvRewardsSeed['nextAt'] ?? 2500);
$expiringPts  = (int) ($nvRewardsSeed['expiring'] ?? 120);
$ledger       = $nvRewardsSeed['ledger'] ?? [];
$isConverted  = ($nvActiveCur !== 'USD');

// Compute earned this month (Nov 2026 entries with positive points)
$earnedMonthPts = 0;
$earnedCount    = 0;
$redeemedCount  = 0;
foreach ($ledger as $entry) {
    $pts = (int) $entry['pts'];
    if ($pts >= 0) {
        $earnedCount++;
        if (str_contains((string) $entry['date'], 'Nov 2026')) {
            $earnedMonthPts += $pts;
        }
    } else {
        $redeemedCount++;
    }
}

$tierPct = $nextAt > 0 ? min(100, (int) round(($seedPoints / $nextAt) * 100)) : 100;

$curSymbol   = (string) ($nvCurMeta['symbol'] ?? '$');
$curRate     = (float) ($nvCurMeta['rate'] ?? 1);
$curDecimals = (int) ($nvCurMeta['decimals'] ?? 2);
$initialTab  = (strtolower((string) ($_GET['tab'] ?? '')) === 'history') ? 'history' : 'overview';
?>

<div class="nv-ov" id="nv-rewards-page">

    <!-- Tostra Underline Tabs: Overview | Points history -->
    <div class="nv-tabs" role="tablist" aria-label="Rewards sections">
        <button
            type="button"
            data-rwd-tab="overview"
            role="tab"
            aria-controls="nv-rwd-panel-overview"
            aria-selected="<?= $initialTab === 'overview' ? 'true' : 'false' ?>"
        >
            Overview
        </button>
        <button
            type="button"
            data-rwd-tab="history"
            role="tab"
            aria-controls="nv-rwd-panel-history"
            aria-selected="<?= $initialTab === 'history' ? 'true' : 'false' ?>"
        >
            Points history
            <span class="nv-tabs__badge" id="nv-rwd-hcnt"><?= count($ledger) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Overview (Deep Navy Rewards Wallet Card + 2 Compact KPI Cards) -->
    <div id="nv-rwd-panel-overview" role="tabpanel"<?= $initialTab === 'overview' ? '' : ' hidden' ?>>
        <div class="nv-wallet-top">
        <section class="nv-wallet-hero" aria-label="Rewards wallet">
            <div class="nv-wallet-hero__head">
                <span class="nv-wallet-hero__lbl">
                    <i>PTS</i> Rewards wallet balance
                </span>
                <span class="nv-wallet-hero__badge" id="nv-rwd-tier-badge">
                    <?= htmlspecialchars($tier . ' Tier', ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <div class="nv-wallet-hero__bal">
                <b id="nv-rwd-pts"><?= number_format($seedPoints) ?> pts</b>
                <span id="nv-rwd-val">
                    <?= nv_fmt_local($seedUsd) ?>
                    <?php if ($isConverted): ?>
                        <small>(<?= nv_fmt_usd($seedUsd) ?>)</small>
                    <?php endif; ?>
                </span>
            </div>

            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:12.5px;color:rgba(255,255,255,0.82);margin-bottom:6px">
                    <span><?= htmlspecialchars($tier . ' -> ' . $nextTier, ENT_QUOTES, 'UTF-8') ?> progress</span>
                    <span id="nv-rwd-progress-txt" style="font-variant-numeric:tabular-nums">
                        <?= number_format($seedPoints) ?> / <?= number_format($nextAt) ?> pts
                    </span>
                </div>
                <div class="nv-meter" role="progressbar" id="nv-rwd-meter" aria-valuenow="<?= $tierPct ?>" aria-valuemin="0" aria-valuemax="100" style="background:rgba(255,255,255,0.16);height:8px;margin:0">
                    <i id="nv-rwd-meter-bar" style="width:<?= $tierPct ?>%;background:var(--nv-accent)"></i>
                </div>
            </div>

            <div class="nv-wallet-hero__acts">
                <button type="button" id="nv-rwd-redeem-btn" class="nv-wh-btn nv-wh-btn--primary" style="cursor:pointer">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    Redeem to USD Wallet
                </button>
                <a href="index.php?page=cart" class="nv-wh-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                    Use at Cart
                </a>
            </div>
        </section>

        <!-- 2 Compact KPI Cards -->
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <div class="nv-fig" style="flex:1;display:flex;flex-direction:column;justify-content:space-between">
                <div class="nv-fig__top">
                    <div>
                        <span class="nv-fig__label">Earned this month</span>
                        <b class="nv-fig__value" id="nv-rwd-earned-month">+<?= number_format($earnedMonthPts) ?> pts</b>
                    </div>
                    <span class="nv-fig__ico" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    </span>
                </div>
                <small style="margin-top:8px;font-size:12.5px;color:var(--nv-muted)" id="nv-rwd-earned-sub">
                    <?= nv_fmt_local(round($earnedMonthPts / 100, 2)) ?> value from Nov activity
                </small>
            </div>

            <div class="nv-fig" style="flex:1;display:flex;flex-direction:column;justify-content:space-between">
                <div class="nv-fig__top">
                    <div>
                        <span class="nv-fig__label">Expiring in 30 days</span>
                        <b class="nv-fig__value" id="nv-rwd-expiring"><?= number_format($expiringPts) ?> pts</b>
                    </div>
                    <span class="nv-fig__ico" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </span>
                </div>
                <small style="margin-top:8px;font-size:12.5px;color:var(--nv-muted)">
                    Worth <?= nv_fmt_local(round($expiringPts / 100, 2)) ?> if redeemed before expiry
                </small>
            </div>
        </div>
        </div>
    </div>

    <!-- Tab 2: Points history (Flush Tostra Table) -->
    <section class="nv-card nv-card--flush" id="nv-rwd-panel-history" role="tabpanel"<?= $initialTab === 'history' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Points activity ledger</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">100 pts = <?= nv_fmt_usd(1.00) ?><?= $isConverted ? ' (' . nv_fmt_local(1.00) . ')' : '' ?></small>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Points filter">
            <button type="button" class="nv-mkt-tab is-active" data-rwd-filter="all" role="tab" aria-selected="true">
                All <span id="nv-rwd-cnt-all"><?= count($ledger) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-rwd-filter="earned" role="tab" aria-selected="false">
                Earned <span id="nv-rwd-cnt-earned"><?= $earnedCount ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-rwd-filter="redeemed" role="tab" aria-selected="false">
                Redeemed <span id="nv-rwd-cnt-redeemed"><?= $redeemedCount ?></span>
            </button>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-rwd-table">
                <thead>
                    <tr>
                        <th>Entry ID</th>
                        <th>Source</th>
                        <th>Date</th>
                        <th>Points</th>
                        <th class="is-right">Status</th>
                    </tr>
                </thead>
                <tbody id="nv-rwd-tbody">
                    <?php foreach ($ledger as $row):
                        $pts = (int) $row['pts'];
                        $isEarned = $pts >= 0;
                        $ptsText = ($isEarned ? '+' : '') . number_format($pts) . ' pts';
                        $ptsColor = $isEarned ? 'color:#15803D;font-weight:600' : 'color:var(--nv-muted);font-weight:600';
                        $st = (string) ($row['status'] ?? 'Completed');
                        $stCls = $st === 'Completed' ? 'is-good' : ($st === 'Pending' ? 'is-warn' : 'is-bad');
                    ?>
                        <tr data-rwd-kind="<?= $isEarned ? 'earned' : 'redeemed' ?>">
                            <td><span style="font-family:var(--nv-mono);font-size:12.5px;font-weight:600"><?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars((string) $row['source'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="color:var(--nv-muted)"><?= htmlspecialchars((string) $row['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="font-variant-numeric:tabular-nums;<?= $ptsColor ?>"><?= htmlspecialchars($ptsText, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="is-right"><span class="nv-pill <?= $stCls ?>"><?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="nv-toast" id="nv-rwd-toast" role="status" aria-live="polite"></div>
</div>

<script>
(function () {
    const STORAGE_KEY = 'nv_rewards_v1';
    const seed = <?= json_encode($nvRewardsSeed, JSON_UNESCAPED_SLASHES) ?>;
    const curMeta = {
        active: <?= json_encode($nvActiveCur) ?>,
        symbol: <?= json_encode($curSymbol) ?>,
        rate: <?= json_encode($curRate) ?>,
        decimals: <?= json_encode($curDecimals) ?>
    };

    const ptsEl = document.getElementById('nv-rwd-pts');
    const valEl = document.getElementById('nv-rwd-val');
    const progressTxtEl = document.getElementById('nv-rwd-progress-txt');
    const meterEl = document.getElementById('nv-rwd-meter');
    const meterBarEl = document.getElementById('nv-rwd-meter-bar');
    const expiringEl = document.getElementById('nv-rwd-expiring');
    const tbodyEl = document.getElementById('nv-rwd-tbody');
    const redeemBtn = document.getElementById('nv-rwd-redeem-btn');
    const toastEl = document.getElementById('nv-rwd-toast');
    const cntAllEl = document.getElementById('nv-rwd-cnt-all');
    const cntEarnedEl = document.getElementById('nv-rwd-cnt-earned');
    const cntRedeemedEl = document.getElementById('nv-rwd-cnt-redeemed');
    const hcntEl = document.getElementById('nv-rwd-hcnt');
    const panelOverview = document.getElementById('nv-rwd-panel-overview');
    const panelHistory = document.getElementById('nv-rwd-panel-history');
    const viewTabs = Array.from(document.querySelectorAll('[data-rwd-tab]'));
    const filterTabs = Array.from(document.querySelectorAll('[data-rwd-filter]'));

    let activeFilter = 'all';
    let toastTimer = null;

    function switchTab(target) {
        const next = target === 'history' ? 'history' : 'overview';
        if (panelOverview) panelOverview.hidden = next !== 'overview';
        if (panelHistory) panelHistory.hidden = next !== 'history';
        viewTabs.forEach((b) => {
            b.setAttribute('aria-selected', b.dataset.rwdTab === next ? 'true' : 'false');
        });
        try {
            const u = new URL(window.location.href);
            u.searchParams.set('tab', next);
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
        window.dispatchEvent(new Event('resize'));
    }

    viewTabs.forEach((tab) => {
        tab.addEventListener('click', () => switchTab(tab.dataset.rwdTab));
    });

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2800);
    }

    function fmtUsd(usd) {
        return '$' + Number(usd).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function fmtLocal(usd) {
        const val = Number(usd) * curMeta.rate;
        return curMeta.symbol + val.toLocaleString('en-US', {
            minimumFractionDigits: curMeta.decimals,
            maximumFractionDigits: curMeta.decimals
        });
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && typeof parsed.points === 'number' && Array.isArray(parsed.ledger)) {
                    return parsed;
                }
            }
        } catch (e) {}
        const copy = JSON.parse(JSON.stringify(seed));
        saveState(copy);
        return copy;
    }

    function saveState(state) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    function render() {
        const state = loadState();
        const pts = Math.max(0, Number(state.points) || 0);
        const usd = pts / 100;
        const nextAt = Number(state.nextAt) || 2500;
        const pct = Math.min(100, Math.round((pts / nextAt) * 100));

        if (ptsEl) ptsEl.textContent = pts.toLocaleString('en-US') + ' pts';
        if (valEl) {
            if (curMeta.active !== 'USD') {
                valEl.innerHTML = escHtml(fmtLocal(usd)) + ' <small>(' + escHtml(fmtUsd(usd)) + ')</small>';
            } else {
                valEl.textContent = fmtUsd(usd);
            }
        }

        if (progressTxtEl) progressTxtEl.textContent = pts.toLocaleString('en-US') + ' / ' + nextAt.toLocaleString('en-US') + ' pts';
        if (meterEl) meterEl.setAttribute('aria-valuenow', String(pct));
        if (meterBarEl) meterBarEl.style.width = pct + '%';

        if (expiringEl) {
            const expPts = pts === 0 ? 0 : Math.min(pts, Number(state.expiring) || 0);
            expiringEl.textContent = expPts.toLocaleString('en-US') + ' pts';
        }

        if (redeemBtn) {
            redeemBtn.disabled = pts <= 0;
            redeemBtn.style.opacity = pts <= 0 ? '0.55' : '1';
            redeemBtn.style.cursor = pts <= 0 ? 'not-allowed' : 'pointer';
        }

        const ledger = Array.isArray(state.ledger) ? state.ledger : [];
        let earnedCnt = 0;
        let redeemedCnt = 0;
        ledger.forEach(item => {
            if (Number(item.pts) >= 0) earnedCnt++;
            else redeemedCnt++;
        });

        if (hcntEl) hcntEl.textContent = String(ledger.length);
        if (cntAllEl) cntAllEl.textContent = String(ledger.length);
        if (cntEarnedEl) cntEarnedEl.textContent = String(earnedCnt);
        if (cntRedeemedEl) cntRedeemedEl.textContent = String(redeemedCnt);

        if (!tbodyEl) return;

        const filtered = ledger.filter(item => {
            const p = Number(item.pts);
            if (activeFilter === 'earned') return p >= 0;
            if (activeFilter === 'redeemed') return p < 0;
            return true;
        });

        if (filtered.length === 0) {
            tbodyEl.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--nv-muted);padding:24px">No points activity in this category yet.</td></tr>';
            return;
        }

        tbodyEl.innerHTML = filtered.map(item => {
            const p = Number(item.pts);
            const isEarned = p >= 0;
            const ptsStr = (isEarned ? '+' : '') + p.toLocaleString('en-US') + ' pts';
            const ptsStyle = isEarned ? 'color:#15803D;font-weight:600' : 'color:var(--nv-muted);font-weight:600';
            const st = item.status || 'Completed';
            const stCls = st === 'Completed' ? 'is-good' : (st === 'Pending' ? 'is-warn' : 'is-bad');
            return '<tr>' +
                '<td><span style="font-family:var(--nv-mono);font-size:12.5px;font-weight:600">' + escHtml(item.id) + '</span></td>' +
                '<td>' + escHtml(item.source) + '</td>' +
                '<td style="color:var(--nv-muted)">' + escHtml(item.date) + '</td>' +
                '<td style="font-variant-numeric:tabular-nums;' + ptsStyle + '">' + escHtml(ptsStr) + '</td>' +
                '<td class="is-right"><span class="nv-pill ' + stCls + '">' + escHtml(st) + '</span></td>' +
                '</tr>';
        }).join('');
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activeFilter = tab.getAttribute('data-rwd-filter') || 'all';
            filterTabs.forEach(t => {
                const active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            render();
        });
    });

    if (redeemBtn) {
        redeemBtn.addEventListener('click', () => {
            const state = loadState();
            const pts = Math.max(0, Number(state.points) || 0);
            if (pts <= 0) {
                showToast('No reward points available to redeem.');
                return;
            }
            const usdCredit = pts / 100;
            const today = new Date().toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
            const entryId = 'RWD-' + Math.floor(910 + Math.random() * 89);

            if (window.nvCustomerWallets && typeof window.nvCustomerWallets.creditNative === 'function') {
                window.nvCustomerWallets.creditNative(usdCredit, 'USD');
            }
            if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
                window.nvCustomerApi.dispatch('rewards.redeem', {
                    entry_id: entryId,
                    points: pts,
                    usd: usdCredit,
                    wallet_code: 'USD',
                });
            }

            state.points = 0;
            state.expiring = 0;
            state.ledger.unshift({
                id: entryId,
                date: today,
                source: 'Redeemed to USD Wallet (' + fmtLocal(usdCredit) + ')',
                pts: -pts,
                status: 'Completed'
            });
            saveState(state);
            render();
            showToast('Redeemed ' + pts.toLocaleString('en-US') + ' pts (' + fmtLocal(usdCredit) + ') to your USD Wallet.');
        });
    }

    render();
})();
</script>
