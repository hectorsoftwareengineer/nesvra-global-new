<?php

declare(strict_types=1);
/**
 * Ops Failover Routing, Coverage Matrix & Provider Logs (app/ops/pages/routing.php)
 * Consolidates routing, coverage, and provider-logs.
 */

$rtE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rtProfile    = nv_ops_get_profile();
$rtPerms      = is_array($rtProfile['permissions'] ?? null) ? $rtProfile['permissions'] : [];
$rtCanEdit    = !empty($rtPerms['can_edit_routing']);
$rtRoleLabel  = (string) ($rtProfile['role_label'] ?? 'Operator');
$rtRoutes     = nv_ops_get_routing();
$rtLogs       = nv_ops_get_provider_logs();

$rtPreset = strtolower(trim((string) ($nvOpsPresetTab ?? 'routing')));
$rtTab    = in_array($rtPreset, ['routing', 'coverage', 'logs'], true) ? $rtPreset : 'routing';

$rtCoverage = [
    ['code' => 'NG', 'name' => 'Nigeria',        'services' => ['airtime', 'data', 'giftcards', 'gaming', 'esim', 'bills']],
    ['code' => 'GH', 'name' => 'Ghana',          'services' => ['airtime', 'data', 'giftcards', 'gaming', 'esim']],
    ['code' => 'KE', 'name' => 'Kenya',          'services' => ['airtime', 'data', 'giftcards', 'esim']],
    ['code' => 'ZA', 'name' => 'South Africa',   'services' => ['airtime', 'data', 'giftcards', 'gaming', 'esim']],
    ['code' => 'GB', 'name' => 'United Kingdom', 'services' => ['giftcards', 'gaming', 'esim']],
    ['code' => 'US', 'name' => 'United States',  'services' => ['giftcards', 'gaming', 'esim']],
    ['code' => 'CA', 'name' => 'Canada',         'services' => ['giftcards', 'gaming', 'esim']],
    ['code' => 'EU', 'name' => 'European Union', 'services' => ['giftcards', 'gaming', 'esim']],
];
$rtSvcCols = ['airtime' => 'Airtime', 'data' => 'Data', 'giftcards' => 'Gift cards', 'gaming' => 'Gaming', 'esim' => 'eSIM', 'bills' => 'Bills'];
?>
<style>
.nv-ops-rt { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-rt-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-rtab {
    height: 35px; padding: 0 15px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-rtab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-rt-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-rt-rbac { background: rgba(245, 158, 11, 0.14); color: #fcd34d; }
.nv-ops-rt-sel {
    height: 34px; padding: 0 10px; border-radius: 9px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-rt-sel { background: var(--nv-card-2); }
.nv-ops-rt-sel[disabled], .nv-ops-rt button[disabled] { opacity: 0.5; cursor: not-allowed; }
.nv-ops-rt .nv-table th:first-child, .nv-ops-rt .nv-table td:first-child { padding-left: 20px; }
.nv-ops-rt .nv-table th:last-child, .nv-ops-rt .nv-table td:last-child { padding-right: 20px; }
.nv-ops-flag { width: 20px; height: 20px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-ops-mkt { display: inline-flex; align-items: center; gap: 9px; font-weight: 600; color: var(--nv-ink); }
.nv-ops-cov-search {
    height: 34px; min-width: 220px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px;
}
html[data-theme="dark"] .nv-ops-cov-search { background: var(--nv-card-2); }
</style>

<div class="nv-ops-rt">
    <?php if (!$rtCanEdit): ?>
        <div class="nv-ops-rt-rbac" role="note">
            Read-only routing mode for role <strong><?= $rtE($rtRoleLabel) ?></strong>. Saving failover changes requires <em>Supervisor</em> permissions.
        </div>
    <?php endif; ?>

    <div class="nv-ops-rt-tabs" role="tablist" aria-label="Routing, coverage, and provider logs">
        <button type="button" role="tab" class="nv-ops-rtab<?= $rtTab === 'routing' ? ' is-active' : '' ?>" data-rt-tab="routing">Failover routing</button>
        <button type="button" role="tab" class="nv-ops-rtab<?= $rtTab === 'coverage' ? ' is-active' : '' ?>" data-rt-tab="coverage">Market coverage</button>
        <button type="button" role="tab" class="nv-ops-rtab<?= $rtTab === 'logs' ? ' is-active' : '' ?>" data-rt-tab="logs">Provider logs</button>
    </div>

    <!-- Tab 1: Failover Routing Controls -->
    <section class="nv-card nv-card--flush" id="nv-ops-rt-panel-routing"<?= $rtTab === 'routing' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Failover routing controls</h2>
                <small>In-flight orders stay on their assigned supplier. New orders use the updated priority order with version audit history.</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Service &amp; Market</th>
                        <th>Primary</th>
                        <th>Secondary</th>
                        <th>Standby</th>
                        <th>Version</th>
                        <th class="is-right">Save</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rtRoutes as $rt): ?>
                        <tr data-rt-row="<?= $rtE($rt['id']) ?>" data-rt-service="<?= $rtE($rt['service']) ?>">
                            <td data-label="Service">
                                <b style="color:var(--nv-ink)"><?= $rtE($rt['service']) ?></b>
                                <div style="font-size:11.5px;color:var(--nv-muted)"><?= $rtE($rt['rule']) ?></div>
                            </td>
                            <?php foreach (['primary', 'secondary', 'standby'] as $slot): ?>
                                <td data-label="<?= $rtE(ucfirst($slot)) ?>">
                                    <select class="nv-ops-rt-sel" data-rt-slot="<?= $rtE($slot) ?>"<?= !$rtCanEdit ? ' disabled' : '' ?>>
                                        <?php foreach ($rt['options'] as $opt): ?>
                                            <option value="<?= $rtE($opt) ?>"<?= $opt === $rt[$slot] ? ' selected' : '' ?>><?= $rtE($opt) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            <?php endforeach; ?>
                            <td data-label="Version"><span class="nv-pill is-info nv-mono" data-rt-ver><?= $rtE($rt['version']) ?></span></td>
                            <td class="is-right" data-label="Save">
                                <button type="button" class="nv-pbtn nv-pbtn--add" data-rt-save="<?= $rtE($rt['id']) ?>" style="height:30px;padding:0 13px;font-size:12px"<?= !$rtCanEdit ? ' disabled' : '' ?>>Save</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: Market Coverage Matrix -->
    <section class="nv-card nv-card--flush" id="nv-ops-rt-panel-coverage"<?= $rtTab === 'coverage' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Country &amp; service coverage</h2>
                <small>Active catalogue rails per operating market</small>
            </div>
            <input type="search" id="nv-ops-cov-q" class="nv-ops-cov-search" placeholder="Filter country...">
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Market</th>
                        <?php foreach ($rtSvcCols as $lbl): ?>
                            <th style="text-align:center"><?= $rtE($lbl) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody id="nv-ops-cov-body">
                    <?php foreach ($rtCoverage as $c): ?>
                        <tr data-cov-row data-cov-q="<?= $rtE(strtolower($c['code'] . ' ' . $c['name'])) ?>">
                            <td data-label="Market">
                                <span class="nv-ops-mkt">
                                    <span class="nv-ops-flag"><?= nv_ops_flag_svg((string) $c['code']) ?></span>
                                    <span><?= $rtE($c['name']) ?></span>
                                </span>
                            </td>
                            <?php foreach ($rtSvcCols as $sk => $lbl):
                                $on = in_array($sk, $c['services'], true);
                            ?>
                                <td style="text-align:center" data-label="<?= $rtE($lbl) ?>">
                                    <span class="nv-pill <?= $on ? 'is-good' : 'is-info' ?>"><?= $on ? 'Active' : 'Off' ?></span>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Provider Request & Error Logs -->
    <section class="nv-card nv-card--flush" id="nv-ops-rt-panel-logs"<?= $rtTab === 'logs' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Provider response &amp; error logs</h2>
                <small>Recent upstream supplier requests correlated with platform order references</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Log ID</th>
                        <th>Provider</th>
                        <th>Endpoint</th>
                        <th>HTTP</th>
                        <th class="is-right">Latency</th>
                        <th>Order ref</th>
                        <th class="is-right">Time (UTC)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rtLogs as $lg):
                        $code = (int) ($lg['http'] ?? 200);
                        $cls = $code >= 500 ? 'is-bad' : ($code >= 400 ? 'is-warn' : 'is-good');
                    ?>
                        <tr>
                            <td class="nv-mono" data-label="Log ID"><b><?= $rtE($lg['id']) ?></b></td>
                            <td data-label="Provider"><?= $rtE($lg['provider']) ?></td>
                            <td class="nv-mono" data-label="Endpoint" style="font-size:12px"><?= $rtE($lg['endpoint']) ?></td>
                            <td data-label="HTTP"><span class="nv-pill <?= $rtE($cls) ?> nv-mono"><?= $rtE($code) ?></span></td>
                            <td class="is-right nv-mono" data-label="Latency"><?= $rtE(number_format((int) $lg['latency_ms'])) ?>ms</td>
                            <td data-label="Order ref">
                                <a class="nv-mono" href="index.php?page=investigate&amp;q=<?= urlencode((string) $lg['ref']) ?>" style="color:var(--nv-brand-blue,#2b5bff);font-weight:600"><?= $rtE($lg['ref']) ?></a>
                            </td>
                            <td class="is-right nv-mono" data-label="Time" style="font-size:12px;color:var(--nv-muted)"><?= $rtE($lg['time_utc']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const panels = {
        routing: document.getElementById('nv-ops-rt-panel-routing'),
        coverage: document.getElementById('nv-ops-rt-panel-coverage'),
        logs: document.getElementById('nv-ops-rt-panel-logs'),
    };
    document.querySelectorAll('[data-rt-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.getAttribute('data-rt-tab') || 'routing';
            document.querySelectorAll('[data-rt-tab]').forEach((b) => b.classList.toggle('is-active', b === btn));
            Object.keys(panels).forEach((k) => { if (panels[k]) panels[k].hidden = (k !== t); });
        });
    });

    const covQ = document.getElementById('nv-ops-cov-q');
    if (covQ) {
        covQ.addEventListener('input', () => {
            const q = covQ.value.trim().toLowerCase();
            document.querySelectorAll('[data-cov-row]').forEach((tr) => {
                tr.hidden = Boolean(q && !(tr.getAttribute('data-cov-q') || '').includes(q));
            });
        });
    }

    document.querySelectorAll('[data-rt-save]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.disabled) return;
            const id = btn.getAttribute('data-rt-save') || '';
            const row = btn.closest('[data-rt-row]');
            if (!row) return;
            const service = row.getAttribute('data-rt-service') || id;
            const primary = row.querySelector('[data-rt-slot="primary"]')?.value || '';
            const secondary = row.querySelector('[data-rt-slot="secondary"]')?.value || '';
            const standby = row.querySelector('[data-rt-slot="standby"]')?.value || '';

            window.nvOpsUi.openAuditReasonModal({
                title: 'Save failover routing for ' + service,
                desc: 'Primary: ' + primary + ' | Secondary: ' + secondary + ' | Standby: ' + standby,
                confirmLabel: 'Save & version',
                onConfirm: async (reason) => {
                    const res = window.nvOpsApi
                        ? await window.nvOpsApi.dispatch('routing.save', { id, primary, secondary, standby, reason })
                        : { ok: true };
                    if (!res || !res.ok) {
                        window.nvOpsUi.toast((res && res.error) || 'Failed to save routing.');
                        return false;
                    }
                    const verEl = row.querySelector('[data-rt-ver]');
                    if (verEl) {
                        const num = parseInt(String(verEl.textContent || 'v1').replace(/\D+/g, ''), 10) || 1;
                        verEl.textContent = 'v' + (num + 1);
                    }
                    window.nvOpsUi.toast('Saved routing for ' + service + ' and recorded in audit log.');
                    return true;
                },
            });
        });
    });
})();
</script>
