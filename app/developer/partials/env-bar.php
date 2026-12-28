<?php

declare(strict_types=1);
/**
 * Developer Global Environment & Settlement Currency Bar (app/developer/partials/env-bar.php)
 * Single Test / Live switch (unlocked immediately when prod_status === 'Approved')
 * + circular SVG flagged Country & Settlement Currency modal reused across all pages.
 */

$ebE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ebActiveEnv = (string) ($nvDevActiveEnv ?? 'test');
$ebIsLiveApproved = !empty($nvDevIsLiveApproved);
$ebCurrency = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$ebCurrencies = is_array($nvDevSupportedCurrencies ?? null) ? $nvDevSupportedCurrencies : [];
$ebCurrencyLocked = !empty($nvDevProfile['settlement_currency_locked']);
$ebIsPreview = (trim((string) ($nvDevApi['endpoint_base'] ?? '')) === '');
$ebActiveMeta = $ebCurrencies[$ebCurrency] ?? ['code' => $ebCurrency, 'symbol' => '$', 'name' => $ebCurrency, 'country' => 'Global', 'flag' => 'us'];
$ebProdStatus = (string) ($nvDevProfile['prod_status'] ?? 'Not requested');
?>
<style>
.nv-dev-envbar {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px 16px;
    padding: 9px 14px;
    margin-bottom: 18px;
    border-radius: 16px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-card, #ffffff);
}
.nv-dev-envbar__left,
.nv-dev-envbar__right {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.nv-dev-envswitch {
    display: inline-flex;
    align-items: center;
    padding: 3px;
    border-radius: 999px;
    background: var(--nv-surface, #f4f5f7);
    border: 1px solid var(--nv-line, #e8e9ec);
    gap: 2px;
}
.nv-dev-envswitch__btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 30px;
    padding: 0 13px;
    border-radius: 999px;
    border: 0;
    background: transparent;
    color: var(--nv-muted, #626670);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s ease, color .15s ease, box-shadow .15s ease;
    white-space: nowrap;
}
.nv-dev-envswitch__btn.is-active {
    background: var(--nv-card, #ffffff);
    color: var(--nv-ink, #111318);
    box-shadow: 0 1px 3px rgba(17, 19, 24, 0.1);
}
.nv-dev-envswitch__btn.is-active.is-live {
    background: #059669;
    color: #ffffff;
}
.nv-dev-envswitch__btn.is-locked { opacity: .78; }
.nv-dev-envdot { width: 7px; height: 7px; border-radius: 50%; background: #10b981; flex-shrink: 0; }
.nv-dev-envdot--test { background: #f59e0b; }
.nv-dev-envdot--live { background: #ffffff; }
.nv-dev-envmeta { font-size: 12px; color: var(--nv-muted, #626670); }
.nv-dev-envmeta strong { color: var(--nv-ink, #111318); font-weight: 600; }
.nv-dev-livebadge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 24px;
    padding: 0 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    color: #047857;
    background: rgba(16, 185, 129, 0.14);
}
html[data-theme="dark"] .nv-dev-livebadge { color: #6ee7b7; }
.nv-dev-previewpill {
    display: inline-flex;
    align-items: center;
    height: 26px;
    padding: 0 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    color: #9a3412;
    background: rgba(255, 138, 0, 0.12);
    border: 1px solid rgba(255, 138, 0, 0.28);
    white-space: nowrap;
}
html[data-theme="dark"] .nv-dev-previewpill { color: #fdba74; }
.nv-dev-flag {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    display: inline-block;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
}
.nv-dev-flag--lg { width: 28px; height: 28px; }
.nv-dev-curbtn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 12px 0 8px;
    border-radius: 999px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-surface, #f4f5f7);
    color: var(--nv-ink, #111318);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color .15s ease;
}
.nv-dev-curbtn:hover { border-color: var(--nv-ink, #111318); }
.nv-dev-curtag {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted, #626670);
    padding: 1px 7px;
    border-radius: 999px;
    background: var(--nv-card, #ffffff);
    border: 1px solid var(--nv-line, #e8e9ec);
}
.nv-dev-curtag--locked { color: #b45309; background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.28); }
.nv-dev-popwrap { position: relative; }
.nv-dev-popover {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    z-index: 60;
    width: 310px;
    max-width: calc(100vw - 32px);
    padding: 14px;
    border-radius: 14px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-card, #ffffff);
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.16);
}
.nv-dev-popover[hidden] { display: none; }
.nv-dev-popover h4 { margin: 0 0 6px; font-size: 13.5px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dev-popover p { margin: 0 0 10px; font-size: 12.5px; line-height: 1.5; color: var(--nv-muted, #626670); }
.nv-dev-poplink { display: inline-flex; align-items: center; height: 32px; padding: 0 12px; border-radius: 999px; background: var(--nv-ink, #111318); color: #fff; font-size: 12px; font-weight: 600; text-decoration: none; }

/* Shared Searchable Flagged Country & Currency Modal */
.nv-dev-curmodal {
    position: fixed;
    inset: 0;
    z-index: 110;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-dev-curmodal[hidden] { display: none; }
.nv-dev-curbox {
    width: 100%;
    max-width: 480px;
    border-radius: 22px;
    padding: 8px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-dev-curbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-dev-curinner {
    border-radius: 16px;
    padding: 20px;
    background: var(--nv-card, #ffffff);
    border: 1px solid var(--nv-line, #e8e9ec);
}
.nv-dev-cursearch {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2, #d4d7de);
    background: var(--nv-surface, #f8f9fb);
    color: var(--nv-ink, #111318);
    font-size: 13px;
    margin: 10px 0 12px;
}
.nv-dev-currows {
    display: flex;
    flex-direction: column;
    gap: 6px;
    max-height: 290px;
    overflow-y: auto;
}
.nv-dev-currow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--nv-line, #e8e9ec);
    background: var(--nv-surface, #f8f9fb);
    color: var(--nv-ink, #111318);
    cursor: pointer;
    text-align: left;
    transition: border-color .14s ease, background .14s ease;
}
.nv-dev-currow:hover:not(:disabled) { border-color: #2b5bff; background: rgba(43, 91, 255, 0.05); }
.nv-dev-currow.is-selected { border-color: #FF8A00; background: rgba(255, 138, 0, 0.09); }
.nv-dev-currow__left { display: flex; align-items: center; gap: 11px; }
.nv-dev-currow__left b { display: block; font-size: 13.5px; color: var(--nv-ink, #111318); }
.nv-dev-currow__left small { font-size: 12px; color: var(--nv-muted, #626670); }
.nv-dev-currow__code { font-family: var(--nv-mono, ui-monospace, monospace); font-size: 12.5px; font-weight: 700; color: var(--nv-ink, #111318); }
</style>

<div class="nv-dev-envbar" role="region" aria-label="Environment and settlement currency controls">
    <div class="nv-dev-envbar__left">
        <div class="nv-dev-popwrap">
            <div class="nv-dev-envswitch" role="group" aria-label="API environment">
                <button
                    type="button"
                    class="nv-dev-envswitch__btn<?= $ebActiveEnv === 'test' ? ' is-active' : '' ?>"
                    data-nv-env-switch="test"
                    aria-pressed="<?= $ebActiveEnv === 'test' ? 'true' : 'false' ?>">
                    <span class="nv-dev-envdot nv-dev-envdot--test" aria-hidden="true"></span>
                    Test mode
                </button>
                <button
                    type="button"
                    class="nv-dev-envswitch__btn<?= $ebActiveEnv === 'live' ? ' is-active is-live' : '' ?><?= !$ebIsLiveApproved ? ' is-locked' : '' ?>"
                    data-nv-env-switch="live"
                    aria-pressed="<?= $ebActiveEnv === 'live' ? 'true' : 'false' ?>"
                    aria-controls="nv-dev-live-lock-pop"
                    aria-expanded="false">
                    <?php if (!$ebIsLiveApproved): ?>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    <?php else: ?>
                        <span class="nv-dev-envdot<?= $ebActiveEnv === 'live' ? ' nv-dev-envdot--live' : '' ?>" aria-hidden="true"></span>
                    <?php endif; ?>
                    Live mode
                </button>
            </div>

            <?php if (!$ebIsLiveApproved): ?>
                <div class="nv-dev-popover" id="nv-dev-live-lock-pop" role="dialog" aria-label="Live mode locked" hidden>
                    <h4>Live mode is locked</h4>
                    <p>
                        Production status: <strong><?= $ebE($ebProdStatus) ?></strong>. Approve your request on Production access to unlock the Live switch and <code>nv_live_</code> keys.
                    </p>
                    <a href="index.php?page=production" class="nv-dev-poplink">Open Production access</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($ebActiveEnv === 'live'): ?>
            <span class="nv-dev-livebadge">Live traffic · Real <?= $ebE($ebCurrency) ?> wallet debits</span>
        <?php else: ?>
            <span class="nv-dev-envmeta">Safe sandbox data. No real funds are charged.</span>
        <?php endif; ?>
    </div>

    <div class="nv-dev-envbar__right">
        <?php if ($ebIsPreview): ?>
            <span class="nv-dev-previewpill" title="Preview mode active: backend URL not configured.">Preview mode</span>
        <?php endif; ?>

        <button type="button" class="nv-dev-curbtn" id="nv-dev-cur-trigger" aria-haspopup="dialog" aria-controls="nv-dev-cur-modal">
            <span class="nv-dev-flag"><?= nv_dev_flag_svg((string) ($ebActiveMeta['flag'] ?? 'us')) ?></span>
            <span><strong><?= $ebE($ebCurrency) ?></strong></span>
            <span class="nv-dev-curtag<?= $ebCurrencyLocked ? ' nv-dev-curtag--locked' : '' ?>">
                <?= $ebCurrencyLocked ? 'Locked' : 'Editable in Test' ?>
            </span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </button>
    </div>
</div>

<!-- Shared Searchable Country & Settlement Currency Modal -->
<div class="nv-dev-curmodal" id="nv-dev-cur-modal" role="dialog" aria-modal="true" aria-labelledby="nv-dev-cur-mtitle" hidden>
    <div class="nv-dev-curbox">
        <div class="nv-dev-curinner">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                <h3 id="nv-dev-cur-mtitle" style="margin:0;font-size:17px;font-weight:700;color:var(--nv-ink,#111318)">Settlement country &amp; currency</h3>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-dev-cur-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <p style="margin:6px 0 0;font-size:12.5px;line-height:1.45;color:var(--nv-muted,#626670)">
                Choose the single wallet currency that funds your live API orders. Change freely in Test mode; locks permanently after your first live settlement.
            </p>
            <input type="search" class="nv-dev-cursearch" id="nv-dev-cur-search" placeholder="Search country or currency code (e.g. United States, NGN)..." aria-label="Search country or currency">
            <div class="nv-dev-currows" id="nv-dev-cur-rows">
                <?php foreach ($ebCurrencies as $cCode => $cMeta): ?>
                    <?php $isSel = ($cCode === $ebCurrency); ?>
                    <button
                        type="button"
                        class="nv-dev-currow<?= $isSel ? ' is-selected' : '' ?>"
                        data-nv-set-currency="<?= $ebE($cCode) ?>"
                        data-nv-cur-hay="<?= $ebE(strtolower($cCode . ' ' . $cMeta['name'] . ' ' . $cMeta['country'])) ?>"
                        <?= $ebCurrencyLocked && !$isSel ? 'disabled' : '' ?>>
                        <span class="nv-dev-currow__left">
                            <span class="nv-dev-flag nv-dev-flag--lg"><?= nv_dev_flag_svg((string) ($cMeta['flag'] ?? 'us')) ?></span>
                            <span>
                                <b><?= $ebE($cMeta['country']) ?></b>
                                <small><?= $ebE($cMeta['name']) ?> (<?= $ebE($cMeta['symbol']) ?>)</small>
                            </span>
                        </span>
                        <span class="nv-dev-currow__code"><?= $ebE($cCode) ?><?= $isSel ? ' ✓' : '' ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const PROGRESS_KEY = 'nv_dev_progress_v1';
    const isLiveApproved = <?= $ebIsLiveApproved ? 'true' : 'false' ?>;
    const isCurrencyLocked = <?= $ebCurrencyLocked ? 'true' : 'false' ?>;

    const livePop = document.getElementById('nv-dev-live-lock-pop');
    const liveBtn = document.querySelector('[data-nv-env-switch="live"]');
    const curBtn = document.getElementById('nv-dev-cur-trigger');
    const curModal = document.getElementById('nv-dev-cur-modal');
    const curClose = document.getElementById('nv-dev-cur-close');
    const curSearch = document.getElementById('nv-dev-cur-search');

    function closeAll() {
        if (livePop) livePop.hidden = true;
        if (liveBtn) liveBtn.setAttribute('aria-expanded', 'false');
    }

    function openCurrencyModal() {
        closeAll();
        if (!curModal) return;
        curModal.hidden = false;
        if (curSearch) {
            curSearch.value = '';
            filterCurrencies('');
            setTimeout(() => curSearch.focus(), 30);
        }
    }

    function closeCurrencyModal() {
        if (curModal) curModal.hidden = true;
    }

    function filterCurrencies(q) {
        const needle = String(q || '').trim().toLowerCase();
        document.querySelectorAll('[data-nv-cur-hay]').forEach((row) => {
            const hay = row.getAttribute('data-nv-cur-hay') || '';
            row.hidden = (needle !== '' && !hay.includes(needle));
        });
    }

    function markProgress(stepId) {
        try {
            const raw = sessionStorage.getItem(PROGRESS_KEY);
            const map = raw ? JSON.parse(raw) : {};
            const next = (map && typeof map === 'object' && !Array.isArray(map)) ? map : {};
            next[stepId] = true;
            sessionStorage.setItem(PROGRESS_KEY, JSON.stringify(next));
            window.dispatchEvent(new CustomEvent('nv:dev:progress', { detail: { stepId, map: next } }));
        } catch (e) {}
    }

    document.querySelectorAll('[data-nv-env-switch]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const target = btn.getAttribute('data-nv-env-switch');
            if (target === 'live' && !isLiveApproved) {
                const open = livePop ? livePop.hidden : false;
                closeAll();
                if (livePop && open) {
                    livePop.hidden = false;
                    btn.setAttribute('aria-expanded', 'true');
                }
                return;
            }
            document.cookie = `nv_dev_env=${encodeURIComponent(target)}; path=/; max-age=2592000; SameSite=Lax`;
            const u = new URL(window.location.href);
            u.searchParams.set('env', target);
            window.location.href = u.toString();
        });
    });

    if (curBtn) curBtn.addEventListener('click', (e) => { e.stopPropagation(); openCurrencyModal(); });
    if (curClose) curClose.addEventListener('click', closeCurrencyModal);
    if (curModal) curModal.addEventListener('click', (e) => { if (e.target === curModal) closeCurrencyModal(); });
    if (curSearch) curSearch.addEventListener('input', (e) => filterCurrencies(e.target.value));
    if (livePop) livePop.addEventListener('click', (e) => e.stopPropagation());

    document.addEventListener('click', closeAll);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closeAll(); closeCurrencyModal(); }
    });

    async function applySettlementCurrency(code) {
        if (!code || isCurrencyLocked) return;
        document.cookie = `nv_dev_currency=${encodeURIComponent(code)}; path=/; max-age=31536000; SameSite=Lax`;
        markProgress('step-currency');
        if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
            try { await window.nvDevApi.dispatch('account.set_currency', { currency: code }); } catch (e) {}
        }
        window.location.reload();
    }

    document.querySelectorAll('[data-nv-set-currency]').forEach((btn) => {
        btn.addEventListener('click', () => applySettlementCurrency(btn.getAttribute('data-nv-set-currency')));
    });

    window.nvDevEnvBar = {
        setCurrency: applySettlementCurrency,
        openCurrencyModal,
        markProgress,
        progressKey: PROGRESS_KEY,
    };
})();
</script>
