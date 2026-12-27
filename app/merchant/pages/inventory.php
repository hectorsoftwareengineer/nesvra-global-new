<?php

declare(strict_types=1);
/**
 * Merchant Code Vault / Inventory (app/merchant/pages/inventory.php)
 * - 2 Tostra .nv-tabs: Uploaded codes | Import CSV
 * - Real global brands (Amazon, Apple, Netflix, Steam, PlayStation, Spotify, Microsoft, NordVPN)
 * - Status filter pills (All, Available, Reserved, Delivered, Expired), search, reveal toggle, pagination
 */

$tabParam = $_GET['tab'] ?? 'codes';
$activeTab = in_array($tabParam, ['codes', 'import'], true) ? $tabParam : 'codes';

$cntAll       = count($nvMerchantInventory);
$cntAvail     = count(array_filter($nvMerchantInventory, static fn($i) => $i['status'] === 'Available'));
$cntReserved  = count(array_filter($nvMerchantInventory, static fn($i) => $i['status'] === 'Reserved'));
$cntDelivered = count(array_filter($nvMerchantInventory, static fn($i) => $i['status'] === 'Delivered'));
$cntExpired   = count(array_filter($nvMerchantInventory, static fn($i) => $i['status'] === 'Expired'));

$statusCls = static fn(string $s): string => match ($s) {
    'Available' => 'is-good',
    'Reserved'  => 'is-warn',
    'Delivered' => 'is-info',
    default     => 'is-bad',
};
?>
<div class="nv-ov" id="nv-minv-page">

    <nav class="nv-tabs" role="tablist" aria-label="Code vault sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'codes' ? ' is-active' : '' ?>" data-minv-tab="codes" role="tab" aria-selected="<?= $activeTab === 'codes' ? 'true' : 'false' ?>">
            Uploaded codes <span class="nv-tabs__badge"><?= $cntAll ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'import' ? ' is-active' : '' ?>" data-minv-tab="import" role="tab" aria-selected="<?= $activeTab === 'import' ? 'true' : 'false' ?>">
            Import CSV
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Uploaded codes -->
    <section class="nv-card nv-card--flush" data-minv-panel="codes"<?= $activeTab === 'codes' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-minv-q" placeholder="Search brand, SKU, batch or code..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-minv-goimport" style="height:38px;padding:0 16px">+ Import voucher stock</button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Vault stock status filter">
            <?php foreach ([
                ['all',       'All',       $cntAll],
                ['available', 'Available', $cntAvail],
                ['reserved',  'Reserved',  $cntReserved],
                ['delivered', 'Delivered', $cntDelivered],
                ['expired',   'Expired',   $cntExpired],
            ] as [$k, $lbl, $cnt]): ?>
                <button type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-minv-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-minv-table">
                <thead>
                    <tr>
                        <th>Brand &amp; Product</th>
                        <th>Masked Code / PIN</th>
                        <th>Batch</th>
                        <th>Expiry</th>
                        <th class="is-num">Unit cost</th>
                        <th>Status</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantInventory as $v):
                        $searchStr = strtolower($v['id'] . ' ' . $v['sku'] . ' ' . $v['product'] . ' ' . $v['brand'] . ' ' . $v['batch'] . ' ' . $v['code']);
                        $revealedCode = str_replace('****', '8F4A', $v['code']);
                    ?>
                        <tr data-status="<?= htmlspecialchars(strtolower($v['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Product">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($v['brand'], 36) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($v['product'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($v['id'] . ' · ' . $v['sku'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Code">
                                <code class="nv-minv-code" data-masked="<?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?>" data-plain="<?= htmlspecialchars($revealedCode, ENT_QUOTES, 'UTF-8') ?>" style="font-size:12px;font-weight:700;padding:3px 8px;border-radius:7px;background:var(--nv-card-2);border:1px solid var(--nv-line)">
                                    <?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?>
                                </code>
                            </td>
                            <td data-label="Batch"><span class="nv-muted"><?= htmlspecialchars($v['batch'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Expiry"><span class="nv-muted"><?= htmlspecialchars($v['expiry'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Unit cost" class="is-num"><strong><?= nv_fmt_local((float) $v['cost_usd']) ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($v['status']) ?>"><?= htmlspecialchars($v['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num">
                                <button type="button" class="nv-btn-ghost nv-minv-reveal" style="height:30px;padding:0 10px;font-size:12px">Reveal</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-minv-empty" hidden>
            <strong>No codes match your filter</strong>
            <span>Try clearing your search or selecting another status pill.</span>
        </div>

        <div class="nv-tablefoot" id="nv-minv-foot">
            <span class="nv-tablefoot__info" id="nv-minv-info">Showing 1-8 of <?= $cntAll ?> codes</span>
            <div class="nv-pager" id="nv-minv-pager"></div>
        </div>
    </section>

    <!-- Tab 2: Import CSV -->
    <section class="nv-card" data-minv-panel="import"<?= $activeTab === 'import' ? '' : ' hidden' ?>>
        <h2 class="nv-card__title" style="margin:0 0 4px">Import encrypted voucher codes</h2>
        <p class="nv-muted" style="margin:0 0 18px;font-size:13px">Codes are encrypted at rest with AES-256 and automatically assigned to matching API and Portal orders.</p>

        <form id="nv-minv-iform" style="display:flex;flex-direction:column;gap:14px;max-width:620px">
            <div class="nv-fgrid-2">
                <div>
                    <label class="nv-field__label" for="nv-minv-isku">Target wholesale SKU</label>
                    <select id="nv-minv-isku" class="nv-input">
                        <?php foreach ($nvMerchantCatalogue as $c): ?>
                            <option value="<?= htmlspecialchars($c['sku'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($c['sku'] . ' · ' . $c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="nv-field__label" for="nv-minv-ibatch">Batch reference</label>
                    <input type="text" id="nv-minv-ibatch" class="nv-input" value="STK-2611G" required>
                </div>
            </div>

            <div>
                <label class="nv-field__label" for="nv-minv-icodes">Paste voucher codes (one per line) or upload CSV</label>
                <textarea id="nv-minv-icodes" class="nv-input" rows="5" placeholder="AMZN-92KD-77LP-4012&#10;AMZN-18MX-33QR-9081" required></textarea>
            </div>

            <div>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Encrypt &amp; import to vault</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-minv-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-minv-panel]'));
    const line = document.querySelector('#nv-minv-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-minv-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.minvTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.minvPanel !== target; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.minvTab)));
    document.getElementById('nv-minv-goimport').addEventListener('click', () => switchTab('import'));

    // Table filter + pagination
    const qEl = document.getElementById('nv-minv-q');
    const pills = Array.from(document.querySelectorAll('[data-minv-status]'));
    const rows = Array.from(document.querySelectorAll('#nv-minv-table tbody tr'));
    const emptyEl = document.getElementById('nv-minv-empty');
    const footEl = document.getElementById('nv-minv-foot');
    const infoEl = document.getElementById('nv-minv-info');
    const pagerEl = document.getElementById('nv-minv-pager');

    let curStatus = 'all';
    let curPage = 1;
    const perPage = 8;

    function applyFilter() {
        const q = (qEl.value || '').trim().toLowerCase();
        const matched = rows.filter((tr) => {
            const sOk = curStatus === 'all' || tr.dataset.status === curStatus;
            const qOk = !q || (tr.dataset.search || '').includes(q);
            return sOk && qOk;
        });
        const total = matched.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach((tr) => { tr.hidden = true; });
        matched.slice(start, end).forEach((tr) => { tr.hidden = false; });

        emptyEl.hidden = total > 0;
        footEl.hidden = total === 0;
        if (total > 0) {
            infoEl.textContent = `Showing ${start + 1}-${Math.min(end, total)} of ${total} codes`;
            let html = '';
            for (let p = 1; p <= pages; p++) {
                html += `<button type="button" class="nv-pager__btn${p === curPage ? ' is-active' : ''}" data-p="${p}">${p}</button>`;
            }
            pagerEl.innerHTML = html;
            pagerEl.querySelectorAll('[data-p]').forEach((b) => {
                b.addEventListener('click', () => { curPage = parseInt(b.dataset.p, 10) || 1; applyFilter(); });
            });
        }
    }

    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active');
            p.setAttribute('aria-selected', 'true');
            curStatus = p.dataset.minvStatus;
            curPage = 1;
            applyFilter();
        });
    });
    qEl.addEventListener('input', () => { curPage = 1; applyFilter(); });
    applyFilter();

    document.querySelectorAll('.nv-minv-reveal').forEach((btn) => {
        btn.addEventListener('click', () => {
            const codeEl = btn.closest('tr').querySelector('.nv-minv-code');
            const isShown = btn.dataset.shown === '1';
            codeEl.textContent = isShown ? codeEl.dataset.masked : codeEl.dataset.plain;
            btn.dataset.shown = isShown ? '0' : '1';
            btn.textContent = isShown ? 'Reveal' : 'Hide';
        });
    });

    document.getElementById('nv-minv-iform').addEventListener('submit', (e) => {
        e.preventDefault();
        if (typeof window.nvToast === 'function') {
            window.nvToast('Voucher codes encrypted and added to Code Vault.');
        }
        document.getElementById('nv-minv-icodes').value = '';
        switchTab('codes');
    });
})();
</script>
