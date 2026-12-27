<?php

declare(strict_types=1);
/**
 * Merchant API Logs & Usage (app/merchant/pages/api-logs.php)
 * - Tab 1: Request logs (search, method filter, status pills, Inspect modal)
 * - Tab 2: Usage & rate limits (4 KPIs, 600 req/min quota bar, endpoint breakdown)
 */

$tabParam = $_GET['tab'] ?? 'requests';
$activeTab = in_array($tabParam, ['requests', 'usage'], true) ? $tabParam : 'requests';
$apiStats = is_array($nvMerchantApiLogStats ?? null) ? $nvMerchantApiLogStats : [];
$reqToday = (int) ($apiStats['requests_today'] ?? 0);
$successRate = (float) ($apiStats['success_rate'] ?? 0.0);
$p95Latency = (int) ($apiStats['p95_latency_ms'] ?? 0);
$errors24h = (int) ($apiStats['errors_24h'] ?? 0);
$rateLimitStr = (string) ($apiStats['rate_limit'] ?? '0 / 600 req/min');
$ratePct = 0.0;
if (preg_match('/(\d+(?:\.\d+)?)\s*\/\s*(\d+(?:\.\d+)?)/', $rateLimitStr, $rlMatch) && (float) $rlMatch[2] > 0) {
    $ratePct = min(100.0, round(((float) $rlMatch[1] / (float) $rlMatch[2]) * 100, 1));
}
$statEndpoints = is_array($apiStats['endpoints'] ?? null) ? $apiStats['endpoints'] : [];
?>
<div class="nv-ov" id="nv-mlog-page">

    <nav class="nv-tabs" role="tablist" aria-label="API logs and usage sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'requests' ? ' is-active' : '' ?>" data-mlog-tab="requests" role="tab" aria-selected="<?= $activeTab === 'requests' ? 'true' : 'false' ?>">
            Request logs <span class="nv-tabs__badge"><?= count($nvMerchantApiLogs) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'usage' ? ' is-active' : '' ?>" data-mlog-tab="usage" role="tab" aria-selected="<?= $activeTab === 'usage' ? 'true' : 'false' ?>">
            Usage &amp; rate limits
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Request logs -->
    <section class="nv-card nv-card--flush" data-mlog-panel="requests"<?= $activeTab === 'requests' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mlog-q" placeholder="Search path, request ID or key..." autocomplete="off">
            </div>
            <select id="nv-mlog-meth" class="nv-mkt-sort" style="height:38px" aria-label="Filter by HTTP method">
                <option value="all">All methods</option>
                <option value="POST">POST</option>
                <option value="GET">GET</option>
            </select>
        </div>
        <div class="nv-ord-pills" role="tablist" aria-label="HTTP status filter">
            <button type="button" class="nv-mkt-tab is-active" data-mlog-f="all" role="tab" aria-selected="true">All <span class="nv-mkt-tab__n"><?= count($nvMerchantApiLogs) ?></span></button>
            <button type="button" class="nv-mkt-tab" data-mlog-f="2xx" role="tab" aria-selected="false">2xx OK</button>
            <button type="button" class="nv-mkt-tab" data-mlog-f="4xx" role="tab" aria-selected="false">4xx Client / Rate</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mlog-table">
                <thead>
                    <tr>
                        <th>Method &amp; Path</th>
                        <th>Environment</th>
                        <th>API key</th>
                        <th>Status</th>
                        <th class="is-num">Latency</th>
                        <th class="is-num">Inspect</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantApiLogs as $rq):
                        $is2xx = $rq['status'] >= 200 && $rq['status'] < 300;
                        $searchStr = strtolower($rq['id'] . ' ' . $rq['method'] . ' ' . $rq['path'] . ' ' . $rq['key_prefix']);
                    ?>
                        <tr data-meth="<?= htmlspecialchars($rq['method'], ENT_QUOTES, 'UTF-8') ?>"
                            data-kind="<?= $is2xx ? '2xx' : '4xx' ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Endpoint">
                                <span style="display:inline-flex;align-items:center;gap:8px">
                                    <span class="nv-pill <?= $rq['method'] === 'POST' ? 'is-info' : 'is-good' ?>" style="font-size:10.5px;padding:2px 8px"><?= htmlspecialchars($rq['method'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <code><strong><?= htmlspecialchars($rq['path'], ENT_QUOTES, 'UTF-8') ?></strong></code>
                                </span>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($rq['id'] . ' · ' . $rq['date'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Environment"><span class="nv-muted"><?= htmlspecialchars($rq['env'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Key"><code style="font-size:11.5px"><?= htmlspecialchars($rq['key_prefix'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td data-label="Status"><span class="nv-pill <?= $is2xx ? 'is-good' : 'is-bad' ?>"><?= (int) $rq['status'] ?></span></td>
                            <td data-label="Latency" class="is-num"><?= (int) $rq['latency_ms'] ?> ms</td>
                            <td data-label="Inspect" class="is-num">
                                <button type="button" class="nv-btn-ghost nv-mlog-ins"
                                    data-id="<?= htmlspecialchars($rq['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-method="<?= htmlspecialchars($rq['method'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-path="<?= htmlspecialchars($rq['path'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-status="<?= (int) $rq['status'] ?>"
                                    data-lat="<?= (int) $rq['latency_ms'] ?>"
                                    style="height:30px;padding:0 10px;font-size:12px">Inspect</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: Usage & rate limits -->
    <div data-mlog-panel="usage"<?= $activeTab === 'usage' ? '' : ' hidden' ?>>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:var(--nv-gap);margin-bottom:var(--nv-gap)">
            <div class="nv-card"><small class="nv-muted">24h volume</small><div style="font-size:26px;font-weight:700;margin-top:6px"><?= number_format($reqToday) ?></div><small style="color:#0A8F5E">Live &amp; Sandbox today</small></div>
            <div class="nv-card"><small class="nv-muted">Success rate</small><div style="font-size:26px;font-weight:700;margin-top:6px"><?= number_format($successRate, 1) ?>%</div><small class="nv-muted">2xx responses</small></div>
            <div class="nv-card"><small class="nv-muted">p95 latency</small><div style="font-size:26px;font-weight:700;margin-top:6px"><?= $p95Latency ?> ms</div><small style="color:#0A8F5E">Under 250ms SLA</small></div>
            <div class="nv-card"><small class="nv-muted">Errors (24h)</small><div style="font-size:26px;font-weight:700;margin-top:6px"><?= number_format($errors24h) ?></div><small class="nv-muted">Last 24 hours</small></div>
        </div>

        <section class="nv-card" style="margin-bottom:var(--nv-gap)">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px;flex-wrap:wrap">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Rate limit quota</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Peak throughput across all Live keys vs Growth Production limit.</p>
                </div>
                <strong><?= htmlspecialchars($rateLimitStr, ENT_QUOTES, 'UTF-8') ?> (<?= number_format($ratePct, 1) ?>%)</strong>
            </div>
            <div style="height:12px;border-radius:999px;background:var(--nv-card-2);overflow:hidden;border:1px solid var(--nv-line)">
                <div style="width:<?= number_format($ratePct, 1, '.', '') ?>%;height:100%;border-radius:999px;background:linear-gradient(90deg,#2B5BFF,#FF8A00)"></div>
            </div>
        </section>

        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Endpoint breakdown (24h)</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Endpoint</th><th class="is-num">Calls</th><th class="is-num">Error rate</th><th class="is-num">p95 latency</th></tr></thead>
                    <tbody>
                        <?php foreach ($statEndpoints as $ep): ?>
                            <tr>
                                <td data-label="Endpoint"><code><?= htmlspecialchars(((string) ($ep['method'] ?? 'GET')) . ' ' . ((string) ($ep['path'] ?? '')), ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Calls" class="is-num"><?= number_format((int) ($ep['calls'] ?? 0)) ?></td>
                                <td data-label="Error rate" class="is-num"><?= htmlspecialchars((string) ($ep['err'] ?? '0.0%'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="p95 latency" class="is-num"><?= htmlspecialchars((string) ($ep['p95'] ?? '0 ms'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Inspect Request Modal -->
<div class="nv-modal" id="nv-mlog-modal" hidden>
    <div class="nv-modal__backdrop" data-mlog-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mlog-close>&times;</button>
        <span class="nv-modal__cat">API request trace</span>
        <h3 class="nv-modal__title" id="nv-mlog-mtitle">REQ</h3>
        <pre id="nv-mlog-mpre" style="margin:14px 0 0;padding:14px;border-radius:12px;background:#061B52;color:#E2E8F0;font-size:12px;overflow-x:auto;font-family:ui-monospace,Menlo,Consolas,monospace"></pre>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mlog-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mlog-panel]'));
    const line = document.querySelector('#nv-mlog-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-mlog-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.mlogTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.mlogPanel !== tg; });
    }));

    const qEl = document.getElementById('nv-mlog-q');
    const mEl = document.getElementById('nv-mlog-meth');
    const rows = Array.from(document.querySelectorAll('#nv-mlog-table tbody tr'));
    let curF = 'all';
    function applyFilter() {
        const q = (qEl.value || '').trim().toLowerCase();
        const m = mEl.value;
        rows.forEach((tr) => {
            tr.hidden = !((curF === 'all' || tr.dataset.kind === curF) && (m === 'all' || tr.dataset.meth === m) && (!q || (tr.dataset.search || '').includes(q)));
        });
    }
    document.querySelectorAll('[data-mlog-f]').forEach((p) => p.addEventListener('click', () => {
        document.querySelectorAll('[data-mlog-f]').forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
        p.classList.add('is-active'); p.setAttribute('aria-selected', 'true'); curF = p.dataset.mlogF; applyFilter();
    }));
    qEl.addEventListener('input', applyFilter);
    mEl.addEventListener('change', applyFilter);

    document.querySelectorAll('.nv-mlog-ins').forEach((b) => b.addEventListener('click', () => {
        document.getElementById('nv-mlog-mtitle').textContent = `${b.dataset.method} ${b.dataset.path} (${b.dataset.status})`;
        document.getElementById('nv-mlog-mpre').textContent = JSON.stringify({
            request_id: b.dataset.id,
            method: b.dataset.method,
            path: b.dataset.path,
            http_status: Number(b.dataset.status),
            latency_ms: Number(b.dataset.lat),
            region: 'eu-west-1',
        }, null, 2);
        document.getElementById('nv-mlog-modal').hidden = false;
    }));
    document.querySelectorAll('[data-mlog-close]').forEach((el) => el.addEventListener('click', () => {
        document.getElementById('nv-mlog-modal').hidden = true;
    }));
})();
</script>
