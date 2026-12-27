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
$curRate = (float) ($nvCurMeta['rate'] ?? 1.0);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
?>
<div class="nv-ov" id="nv-minv-page">

    <nav class="nv-tabs" role="tablist" aria-label="Code vault sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'codes' ? ' is-active' : '' ?>" data-minv-tab="codes" role="tab" aria-selected="<?= $activeTab === 'codes' ? 'true' : 'false' ?>">
            Uploaded codes <span class="nv-tabs__badge" id="nv-minv-tab-badge"><?= $cntAll ?></span>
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
                    <?= $lbl ?> <span class="nv-mkt-tab__n" data-minv-cnt="<?= $k ?>"><?= $cnt ?></span>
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
                        <?php foreach ($nvMerchantCatalogue as $c):
                            $b = nv_brand_resolve((string) $c['brand']);
                        ?>
                            <option value="<?= htmlspecialchars((string) $c['sku'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-name="<?= htmlspecialchars((string) $c['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-brand="<?= htmlspecialchars((string) $b['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-logo="<?= htmlspecialchars((string) $b['src'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-bg="<?= htmlspecialchars((string) $b['bg'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-short="<?= htmlspecialchars((string) $b['short'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-cost="<?= number_format((float) $c['wholesale_usd'], 2, '.', '') ?>">
                                <?= htmlspecialchars($c['sku'] . ' · ' . $c['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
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

    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym, JSON_HEX_TAG) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }
    function maskCode(raw) {
        const clean = String(raw || '').trim();
        if (clean.length >= 8) {
            return clean.slice(0, 4).toUpperCase() + '-****-****-' + clean.slice(-4).toUpperCase();
        }
        return clean.slice(0, Math.max(1, Math.min(2, clean.length))).toUpperCase() + '****';
    }

    // Table filter + pagination
    const qEl = document.getElementById('nv-minv-q');
    const pills = Array.from(document.querySelectorAll('[data-minv-status]'));
    const tbody = document.querySelector('#nv-minv-table tbody');
    const tabBadge = document.getElementById('nv-minv-tab-badge');
    const emptyEl = document.getElementById('nv-minv-empty');
    const footEl = document.getElementById('nv-minv-foot');
    const infoEl = document.getElementById('nv-minv-info');
    const pagerEl = document.getElementById('nv-minv-pager');

    let curStatus = 'all';
    let curPage = 1;
    let seqInv = 5510;
    const perPage = 8;

    function syncCounts() {
        const allRows = Array.from(tbody.querySelectorAll('tr'));
        const counts = { all: allRows.length, available: 0, reserved: 0, delivered: 0, expired: 0 };
        allRows.forEach((tr) => {
            const st = tr.dataset.status || '';
            if (Object.prototype.hasOwnProperty.call(counts, st)) counts[st]++;
        });
        if (tabBadge) tabBadge.textContent = String(counts.all);
        Object.entries(counts).forEach(([k, val]) => {
            const el = document.querySelector(`[data-minv-cnt="${k}"]`);
            if (el) el.textContent = String(val);
        });
    }

    function applyFilter() {
        const rows = Array.from(tbody.querySelectorAll('tr'));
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
        syncCounts();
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

    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('.nv-minv-reveal');
        if (!btn) return;
        const codeEl = btn.closest('tr').querySelector('.nv-minv-code');
        const isShown = btn.dataset.shown === '1';
        codeEl.textContent = isShown ? codeEl.dataset.masked : codeEl.dataset.plain;
        btn.dataset.shown = isShown ? '0' : '1';
        btn.textContent = isShown ? 'Reveal' : 'Hide';
    });

    document.getElementById('nv-minv-iform').addEventListener('submit', (e) => {
        e.preventDefault();
        const skuSel = document.getElementById('nv-minv-isku');
        const opt = skuSel.options[skuSel.selectedIndex];
        const sku = opt ? opt.value : '';
        const name = (opt && opt.dataset.name) || sku;
        const brand = (opt && opt.dataset.brand) || sku;
        const logo = (opt && opt.dataset.logo) || '';
        const bg = (opt && opt.dataset.bg) || '#061B52';
        const short = (opt && opt.dataset.short) || 'NV';
        const costUsd = parseFloat((opt && opt.dataset.cost) || '0') || 0;
        const batch = (document.getElementById('nv-minv-ibatch').value || '').trim() || 'STK-NEW';
        const rawText = document.getElementById('nv-minv-icodes').value || '';
        const codes = rawText.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);

        if (!codes.length) {
            window.nvToast?.('Please paste at least one voucher code.', 'warn');
            return;
        }

        const badgeHtml = logo
            ? `<span class="nv-ord-item__ico nv-brand-ico" style="width:36px;height:36px;background:${esc(bg)};border:1px solid rgba(15,23,42,0.10);padding:5px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;overflow:hidden"><img src="${esc(logo)}" alt="${esc(brand)}" style="width:100%;height:100%;object-fit:contain;display:block"></span>`
            : `<span class="nv-ord-item__ico" style="width:36px;height:36px;border-radius:10px;background:${esc(bg)};color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;flex:0 0 auto">${esc(short)}</span>`;

        const importedPayload = [];
        codes.slice().reverse().forEach((plain) => {
            const id = 'INV-' + (seqInv++);
            const masked = maskCode(plain);
            importedPayload.unshift({ id, sku, masked, batch });

            const tr = document.createElement('tr');
            tr.dataset.status = 'available';
            tr.dataset.search = `${id} ${sku} ${name} ${brand} ${batch} ${masked}`.toLowerCase();
            tr.innerHTML = `
                <td data-label="Product">
                    <div class="nv-ord-item">
                        ${badgeHtml}
                        <div class="nv-ord-item__meta">
                            <strong>${esc(name)}</strong>
                            <small>${esc(id)} · ${esc(sku)}</small>
                        </div>
                    </div>
                </td>
                <td data-label="Code">
                    <code class="nv-minv-code" data-masked="${esc(masked)}" data-plain="${esc(plain)}" style="font-size:12px;font-weight:700;padding:3px 8px;border-radius:7px;background:var(--nv-card-2);border:1px solid var(--nv-line)">${esc(masked)}</code>
                </td>
                <td data-label="Batch"><span class="nv-muted">${esc(batch)}</span></td>
                <td data-label="Expiry"><span class="nv-muted">No expiry</span></td>
                <td data-label="Unit cost" class="is-num"><strong>${esc(fmtLocal(costUsd))}</strong></td>
                <td data-label="Status"><span class="nv-pill is-good">Available</span></td>
                <td data-label="Action" class="is-num">
                    <button type="button" class="nv-btn-ghost nv-minv-reveal" style="height:30px;padding:0 10px;font-size:12px">Reveal</button>
                </td>`;
            tbody.prepend(tr);
        });

        window.nvMerchantApi?.dispatch('inventory.import', {
            sku,
            product: name,
            brand,
            batch,
            cost_usd: Number(costUsd.toFixed(2)),
            count: codes.length,
            codes: importedPayload,
        });

        document.getElementById('nv-minv-icodes').value = '';
        curStatus = 'all';
        curPage = 1;
        pills.forEach((x) => {
            const on = x.dataset.minvStatus === 'all';
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        applyFilter();
        switchTab('codes');
        if (typeof window.nvToast === 'function') {
            window.nvToast(`${codes.length} voucher code${codes.length === 1 ? '' : 's'} encrypted and added to Code Vault.`, 'good');
        }
    });
})();
</script>
