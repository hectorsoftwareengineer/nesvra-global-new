<?php

declare(strict_types=1);
/**
 * Agent Commissions (app/agent/pages/commissions.php)
 * Consolidates 4 demo pages into tabs: Overview | History | Rate rules | Statements
 */
$defaultTab = 'overview';
if ($requestedSlug === 'commissions/history') $defaultTab = 'history';
elseif ($requestedSlug === 'commissions/rules') $defaultTab = 'rules';
elseif ($requestedSlug === 'commissions/statements') $defaultTab = 'statements';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['overview', 'history', 'rules', 'statements'], true) ? $rawTab : $defaultTab;

$a = $nvAgentProfile;
$maxComm = max(1.0, ...array_column($nvAgentCommTrend, 'comm'));
?>

<div class="nv-ov" id="nv-acom-page">
    <nav class="nv-tabs" role="tablist" aria-label="Commission views">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'overview' ? ' is-active' : '' ?>" data-acom-tab="overview" role="tab">Overview</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'history' ? ' is-active' : '' ?>" data-acom-tab="history" role="tab">History <span class="nv-tabs__badge"><?= count($nvAgentCommissions) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'rules' ? ' is-active' : '' ?>" data-acom-tab="rules" role="tab">Rate rules</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'statements' ? ' is-active' : '' ?>" data-acom-tab="statements" role="tab">Statements</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Overview -->
    <div data-acom-panel="overview"<?= $activeTab === 'overview' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-tstats">
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-green" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
                    <span class="nv-tstat__label">Earned this month</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $a['comm_month_usd']) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-amber" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg></span>
                    <span class="nv-tstat__label">Pending settlement</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $a['comm_pending_usd']) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-blue" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 12V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-1"/></svg></span>
                    <span class="nv-tstat__label">Available to withdraw</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $a['comm_avail_usd']) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-violet" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
                    <span class="nv-tstat__label">Paid out (YTD)</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $a['comm_ytd_usd']) ?></span>
                </article>
            </section>

            <div class="nv-aan-grid2" style="display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,1fr);gap:var(--nv-gap)">
                <section class="nv-card">
                    <h2 class="nv-card__title" style="margin:0">Commission by month</h2>
                    <p class="nv-muted" style="margin:2px 0 18px;font-size:13px">Earned commission trend across the last 6 months.</p>
                    <div style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px;align-items:end;height:190px;padding-top:16px">
                        <?php foreach ($nvAgentCommTrend as $ct):
                            $hPct = round(((float) $ct['comm'] / $maxComm) * 100, 1);
                        ?>
                            <div style="display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end">
                                <small style="font-size:11px;font-weight:700;color:var(--nv-ink)"><?= nv_fmt_local((float) $ct['comm']) ?></small>
                                <div style="width:100%;max-width:44px;height:<?= max(12, $hPct) ?>%;border-radius:10px 10px 4px 4px;background:linear-gradient(180deg,#10B981,#0A8F5E)"></div>
                                <span class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($ct['m'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="nv-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0 0 10px">Your active rates (Gold)</h2>
                        <div style="display:flex;flex-direction:column;gap:10px">
                            <?php foreach (array_slice($nvAgentCommissionRules, 0, 5) as $r): ?>
                                <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:8px;border-bottom:1px solid var(--nv-line);font-size:13px">
                                    <span><strong><?= htmlspecialchars($r['service'], ENT_QUOTES, 'UTF-8') ?></strong> <span class="nv-muted">· <?= htmlspecialchars($r['market'], ENT_QUOTES, 'UTF-8') ?></span></span>
                                    <strong style="color:#0A8F5E"><?= number_format((float) $r['rate'], 1) ?>%</strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px">
                        <button type="button" class="nv-btn-ghost" data-acom-go="rules" style="flex:1;height:38px;justify-content:center">All rules</button>
                        <a href="index.php?page=payouts&amp;tab=new" class="nv-pbtn nv-pbtn--add" style="flex:1.2;height:38px;justify-content:center">Withdraw commission</a>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!-- Tab 2: History -->
    <div data-acom-panel="history"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <h2 class="nv-card__title" style="margin:0">Commission history</h2>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <select id="nv-acom-st" class="nv-mkt-sort" style="height:38px">
                        <option value="all">All statuses</option><option value="Settled">Settled</option><option value="Pending">Pending</option><option value="Reversed">Reversed</option>
                    </select>
                    <button type="button" class="nv-btn-ghost" id="nv-acom-hcsv" style="height:38px;padding:0 14px">Export CSV</button>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Commission ID</th><th>Service</th><th>Sale ref</th><th class="is-num">Rate</th><th class="is-num">Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentCommissions as $cm): ?>
                            <tr data-acom-row data-st="<?= htmlspecialchars($cm['status'], ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Commission ID"><strong><?= htmlspecialchars($cm['id'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($cm['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Service"><?= htmlspecialchars($cm['service'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Sale ref"><code><?= htmlspecialchars($cm['sale'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Rate" class="is-num"><?= number_format((float) $cm['rate'], 1) ?>%</td>
                                <td data-label="Amount" class="is-num"><strong style="color:#0A8F5E">+<?= nv_fmt_local((float) $cm['usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $cm['status'] === 'Settled' ? 'is-good' : ($cm['status'] === 'Pending' ? 'is-warn' : 'is-bad') ?>"><?= htmlspecialchars($cm['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 3: Rate rules -->
    <div data-acom-panel="rules"<?= $activeTab === 'rules' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Commission rate rules</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Rule</th><th>Service</th><th>Market</th><th>Tier</th><th>Effective from</th><th class="is-num">Rate</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentCommissionRules as $rl): ?>
                            <tr>
                                <td data-label="Rule"><code><?= htmlspecialchars($rl['id'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Service"><strong><?= htmlspecialchars($rl['service'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Market"><?= htmlspecialchars($rl['market'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Tier"><span class="nv-pill is-info"><?= htmlspecialchars($rl['tier'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Effective"><span class="nv-muted"><?= htmlspecialchars($rl['effective'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Rate" class="is-num"><strong style="color:#0A8F5E"><?= number_format((float) $rl['rate'], 1) ?>%</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 4: Statements -->
    <div data-acom-panel="statements"<?= $activeTab === 'statements' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Monthly commission statements</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Period</th><th class="is-num">Orders</th><th class="is-num">Sales volume</th><th class="is-num">Commission</th><th>Status</th><th class="is-num">Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentCommStatements as $cs): ?>
                            <tr>
                                <td data-label="Period"><strong><?= htmlspecialchars($cs['period'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($cs['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Orders" class="is-num"><?= (int) $cs['orders'] ?></td>
                                <td data-label="Sales volume" class="is-num"><?= nv_fmt_local((float) $cs['sales_usd']) ?></td>
                                <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E"><?= nv_fmt_local((float) $cs['comm_usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $cs['status'] === 'Ready' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($cs['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-acom-dl="<?= htmlspecialchars($cs['period'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Download CSV</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-acom-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-acom-panel]'));
    const line = document.querySelector('#nv-acom-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-acom-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    function go(k) {
        tabs.forEach((x) => { const on = x.dataset.acomTab === k; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.acomPanel !== k; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => go(t.dataset.acomTab)));
    document.querySelectorAll('[data-acom-go]').forEach((b) => b.addEventListener('click', () => go(b.dataset.acomGo)));

    const agentName = <?= json_encode((string) ($nvAgentProfile['name'] ?? 'Agent'), JSON_HEX_TAG) ?>;
    const commRows = <?= json_encode($nvAgentCommissions, JSON_HEX_TAG) ?>;
    const stmtRows = <?= json_encode($nvAgentCommStatements, JSON_HEX_TAG) ?>;

    function triggerCsvDownload(filename, rows) {
        const csv = rows.map((r) => r.map((v) => `"${String(v ?? '').replace(/"/g, '""')}"`).join(',')).join('\n');
        const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    document.getElementById('nv-acom-st').addEventListener('change', (e) => {
        const f = e.target.value;
        document.querySelectorAll('[data-acom-row]').forEach((r) => { r.style.display = (f === 'all' || r.dataset.st === f) ? '' : 'none'; });
    });

    const hCsvBtn = document.getElementById('nv-acom-hcsv');
    if (hCsvBtn) {
        hCsvBtn.addEventListener('click', () => {
            const stFilter = document.getElementById('nv-acom-st').value;
            const filtered = commRows.filter((cm) => stFilter === 'all' || cm.status === stFilter);
            const rows = [['Commission ID', 'Date', 'Service', 'Sale Ref', 'Rate (%)', 'Amount (USD)', 'Status']];
            filtered.forEach((cm) => rows.push([cm.id, cm.date, cm.service, cm.sale, cm.rate, cm.usd, cm.status]));
            triggerCsvDownload(`commission-history-${stFilter.toLowerCase()}.csv`, rows);
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                window.nvAgentApi.dispatch('commissions.export', { type: 'history', status: stFilter, rows: filtered.length }).catch(() => {});
            }
            if (window.nvToast) window.nvToast(`Exported ${filtered.length} commission history rows.`);
        });
    }

    document.querySelectorAll('[data-acom-dl]').forEach((b) => b.addEventListener('click', () => {
        const per = b.dataset.acomDl;
        const st = stmtRows.find((x) => x.period === per);
        const rows = [['Statement ID', 'Period', 'Agent', 'Orders', 'Sales (USD)', 'Commission (USD)', 'Status']];
        if (st) {
            rows.push([st.id, st.period, agentName, st.orders, st.sales_usd, st.comm_usd, st.status]);
        } else {
            rows.push(['', per, agentName, '', '', '', 'Ready']);
        }
        triggerCsvDownload(`commission-${per.toLowerCase().replace(/\s+/g, '-')}.csv`, rows);
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('commissions.export', { type: 'statement', period: per, statement_id: st ? st.id : null }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Downloaded ${per} commission statement.`);
    }));
})();
</script>
