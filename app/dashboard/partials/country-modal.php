<?php
/**
 * Self-Contained Reusable Country Picker Modal
 * File: app/dashboard/partials/country-modal.php
 *
 * Loads supported countries from core/data/geo.php with real SVG flags (../../assets/img/flags/{cc}.svg),
 * country names, dial codes (+234), and display currencies.
 *
 * Usage:
 *   require dirname(__DIR__) . '/partials/country-modal.php';
 *   window.nvOpenCountryModal(currentCode, function (countryObj) { ... }, optionalAllowedCodesArray);
 */
$nvCmCountries = (static function (string $path): array {
    $countries = [];
    if (is_file($path)) {
        @include $path;
    }
    return is_array($countries) ? $countries : [];
})(dirname(__DIR__, 3) . '/core/data/geo.php');

$nvCmList = [];
foreach ($nvCmCountries as $cc => $meta) {
    $low = strtolower((string) $cc);
    $flagRel = '../../assets/img/flags/' . $low . '.svg';
    $flagAbs = dirname(__DIR__, 3) . '/assets/img/flags/' . $low . '.svg';
    $nvCmList[$cc] = [
        'code'     => (string) $cc,
        'name'     => (string) ($meta['name'] ?? $cc),
        'region'   => (string) ($meta['region'] ?? ''),
        'dial'     => (string) ($meta['dial'] ?? ''),
        'currency' => (string) ($meta['currency'] ?? 'USD'),
        'flag'     => is_file($flagAbs) ? $flagRel : '',
    ];
}
?>
<style>
.nv-cm-trigger {
	display: inline-flex;
	align-items: center;
	gap: 10px;
	width: 100%;
	height: 46px;
	padding: 0 14px;
	border-radius: 13px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
	color: var(--nv-ink);
	font-size: 13.5px;
	font-weight: 600;
	text-align: left;
	cursor: pointer;
	transition: border-color .18s ease, background-color .18s ease;
}
.nv-cm-trigger:hover {
	border-color: rgba(43, 91, 255, 0.45);
	background: var(--nv-card);
}
.nv-cm-flag {
	width: 24px;
	height: 18px;
	border-radius: 4px;
	object-fit: cover;
	box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
	flex: none;
}
.nv-cm-trigger__name { flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-cm-trigger__dial {
	font-family: var(--nv-mono);
	font-size: 12px;
	font-weight: 600;
	padding: 2px 8px;
	border-radius: 999px;
	background: rgba(43, 91, 255, 0.1);
	color: #2B5BFF;
	flex: none;
}
html[data-theme="dark"] .nv-cm-trigger__dial { color: #93C5FD; background: rgba(59, 130, 246, 0.18); }
#nv-cm-modal { z-index: 120; }

.nv-cm-box {
	width: 100%;
	max-width: 470px;
	max-height: 82dvh;
	display: flex;
	flex-direction: column;
	background: var(--nv-card);
	border: 1px solid var(--nv-line-2);
	border-radius: 24px;
	box-shadow: var(--nv-shadow-lg);
	overflow: hidden;
}
.nv-cm-head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	padding: 18px 20px 14px;
	border-bottom: 1px solid var(--nv-line);
}
.nv-cm-head h3 { margin: 0; font-size: 17px; font-weight: 600; color: var(--nv-ink); }
.nv-cm-close {
	display: grid;
	place-items: center;
	width: 32px;
	height: 32px;
	border-radius: 50%;
	background: var(--nv-card-2);
	color: var(--nv-ink);
}
.nv-cm-search {
	display: flex;
	align-items: center;
	gap: 10px;
	margin: 14px 18px 10px;
	height: 44px;
	padding: 0 14px;
	border-radius: 12px;
	background: var(--nv-card-2);
	border: 1px solid var(--nv-line);
	color: var(--nv-muted);
}
.nv-cm-search input {
	flex: 1;
	border: 0;
	background: transparent;
	color: var(--nv-ink);
	font: inherit;
	font-size: 13.5px;
	outline: none;
}
.nv-cm-list {
	flex: 1;
	overflow-y: auto;
	padding: 4px 10px 14px;
}
.nv-cm-item {
	display: flex;
	align-items: center;
	gap: 12px;
	width: 100%;
	padding: 10px 12px;
	border-radius: 13px;
	text-align: left;
	transition: background-color .15s ease;
}
.nv-cm-item:hover { background: var(--nv-card-2); }
.nv-cm-item.is-selected { background: rgba(255, 138, 0, 0.12); }
.nv-cm-item__copy { flex: 1; min-width: 0; }
.nv-cm-item__copy b { display: block; font-size: 13.5px; font-weight: 600; color: var(--nv-ink); }
.nv-cm-item__copy small { display: block; font-size: 11.5px; color: var(--nv-muted); }
.nv-cm-item__dial { font-family: var(--nv-mono); font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-cm-item.is-selected .nv-cm-item__dial { color: #E67C00; }
.nv-cm-empty { padding: 32px 16px; text-align: center; font-size: 13px; color: var(--nv-muted); display: none; }
</style>

<div class="nv-qmodal" id="nv-country-modal" aria-hidden="true">
    <div class="nv-cm-box" role="dialog" aria-modal="true" aria-labelledby="nv-cm-title">
        <div class="nv-cm-head">
            <h3 id="nv-cm-title">Select country</h3>
            <button type="button" class="nv-cm-close" id="nv-cm-close" aria-label="Close country picker">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="nv-cm-search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="nv-cm-input" placeholder="Search country name, code (+234) or ISO..." autocomplete="off">
        </div>

        <div class="nv-cm-list" id="nv-cm-list">
            <?php foreach ($nvCmList as $cc => $c): ?>
                <button
                    type="button"
                    class="nv-cm-item"
                    data-cm-code="<?= htmlspecialchars($c['code'], ENT_QUOTES, 'UTF-8') ?>"
                    data-cm-q="<?= htmlspecialchars(strtolower($c['name'] . ' ' . $c['code'] . ' ' . $c['dial'] . ' ' . $c['currency']), ENT_QUOTES, 'UTF-8') ?>"
                >
                    <?php if ($c['flag'] !== ''): ?>
                        <img src="<?= htmlspecialchars($c['flag'], ENT_QUOTES, 'UTF-8') ?>" alt="" class="nv-cm-flag" loading="lazy">
                    <?php endif; ?>
                    <span class="nv-cm-item__copy">
                        <b><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></b>
                        <small><?= htmlspecialchars($c['code'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($c['currency'], ENT_QUOTES, 'UTF-8') ?></small>
                    </span>
                    <span class="nv-cm-item__dial"><?= htmlspecialchars($c['dial'], ENT_QUOTES, 'UTF-8') ?></span>
                </button>
            <?php endforeach; ?>
            <div class="nv-cm-empty" id="nv-cm-empty">No matching supported country found.</div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';
    const dataMap = <?= json_encode($nvCmList) ?>;
    const modal = document.getElementById('nv-country-modal');
    if (!modal || modal.dataset.bound) return;
    modal.dataset.bound = '1';

    const input = document.getElementById('nv-cm-input');
    const items = Array.from(document.querySelectorAll('#nv-cm-list [data-cm-code]'));
    const empty = document.getElementById('nv-cm-empty');
    let onPick = null;
    let allowedSet = null;

    const close = () => { modal.classList.remove('is-open'); modal.setAttribute('aria-hidden', 'true'); };
    document.getElementById('nv-cm-close').addEventListener('click', close);
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('is-open')) close(); });

    function filterList() {
        const q = (input.value || '').trim().toLowerCase();
        let shown = 0;
        items.forEach((el) => {
            const code = el.dataset.cmCode;
            const okAllow = !allowedSet || allowedSet.has(code);
            const okQ = !q || el.dataset.cmQ.includes(q);
            const show = okAllow && okQ;
            el.style.display = show ? 'flex' : 'none';
            if (show) shown++;
        });
        empty.style.display = shown === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', filterList);
    items.forEach((el) => {
        el.addEventListener('click', () => {
            const c = dataMap[el.dataset.cmCode];
            if (c && typeof onPick === 'function') onPick(c);
            close();
        });
    });

    window.nvCountriesMap = dataMap;
    window.nvOpenCountryModal = function (currentCode, callback, allowedCodes) {
        onPick = callback;
        allowedSet = Array.isArray(allowedCodes) && allowedCodes.length ? new Set(allowedCodes) : null;
        items.forEach((el) => el.classList.toggle('is-selected', el.dataset.cmCode === currentCode));
        input.value = '';
        filterList();
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(() => input.focus(), 40);
    };
})();
</script>
