<?php

declare(strict_types=1);
/**
 * Ops Provider Health Board & Incidents (app/ops/pages/providers.php)
 * Consolidates providers and incidents.
 */

$pvE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pvProviders = nv_ops_get_providers();
$pvIncidents = nv_ops_get_incidents();
$pvPreset    = strtolower(trim((string) ($nvOpsPresetTab ?? 'health')));
$pvTab       = ($pvPreset === 'incidents') ? 'incidents' : 'health';

$pvOpenInc = count(array_filter($pvIncidents, static fn(array $i): bool => strcasecmp((string) ($i['status'] ?? ''), 'Resolved') !== 0));
$pvDegraded = count(array_filter($pvProviders, static fn(array $p): bool => strcasecmp((string) ($p['status'] ?? ''), 'Healthy') !== 0));

$pvPayload = [
    'initialTab' => $pvTab,
    'providers'  => array_map(static fn(array $p): array => array_merge($p, [
        'balance_label' => nv_ops_fmt((float) ($p['balance_usd'] ?? 0)),
    ]), $pvProviders),
    'incidents'  => $pvIncidents,
];
$pvJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-prv { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-prv-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-ops-prv-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-ptab {
    display: inline-flex; align-items: center; gap: 7px; height: 35px; padding: 0 14px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-ptab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-pcnt {
    display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px;
    padding: 0 6px; border-radius: 999px; background: var(--nv-card-2); color: var(--nv-ink-2);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
}
.nv-ops-ptab.is-active .nv-ops-pcnt { background: rgba(255, 255, 255, 0.2); color: inherit; }

.nv-ops-pgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
.nv-ops-pcard { display: flex; flex-direction: column; gap: 14px; padding: 18px 20px; }
.nv-ops-pcard__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.nv-ops-pcard__head h3 { margin: 0; font-size: 16px; font-weight: 700; color: var(--nv-ink); }
.nv-ops-pcard__head small { display: block; margin-top: 2px; font-size: 12px; color: var(--nv-muted); }
.nv-ops-pkv { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.nv-ops-pkv div {
    padding: 10px 12px; border-radius: 11px; background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-ops-pkv div { background: var(--nv-card-2); }
.nv-ops-pkv span { display: block; font-size: 11px; color: var(--nv-muted); font-weight: 600; }
.nv-ops-pkv strong { display: block; margin-top: 3px; font-family: var(--nv-mono); font-size: 14px; color: var(--nv-ink); }
.nv-ops-pkv strong.is-slow { color: var(--nv-bad); }
.nv-ops-pcard__foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; padding-top: 10px; border-top: 1px solid var(--nv-line); }

.nv-ops-prv .nv-table th:first-child, .nv-ops-prv .nv-table td:first-child { padding-left: 20px; }
.nv-ops-prv .nv-table th:last-child, .nv-ops-prv .nv-table td:last-child { padding-right: 20px; }

.nv-ops-inc-modal {
    position: fixed; inset: 0; z-index: 128; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-ops-inc-modal[hidden] { display: none; }
.nv-ops-inc-box {
    width: 100%; max-width: 490px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-ops-inc-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-ops-inc-inner { border-radius: 16px; padding: 20px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-ops-inc-f { display: flex; flex-direction: column; gap: 12px; margin-top: 14px; }
.nv-ops-inc-f label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-ops-inc-f input, .nv-ops-inc-f select, .nv-ops-inc-f textarea {
    width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-ops-inc-f input, html[data-theme="dark"] .nv-ops-inc-f select, html[data-theme="dark"] .nv-ops-inc-f textarea { background: var(--nv-card-2); }
.nv-ops-ferr { margin: 4px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad); }
.nv-ops-ferr[hidden] { display: none; }

@media (max-width: 1080px) { .nv-ops-pgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 680px)  { .nv-ops-pgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-ops-prv">
    <div class="nv-ops-prv-top">
        <div class="nv-ops-prv-tabs" role="tablist" aria-label="Provider health views">
            <button type="button" role="tab" class="nv-ops-ptab<?= $pvTab === 'health' ? ' is-active' : '' ?>" data-pv-tab="health">
                <span>Health board</span>
                <span class="nv-ops-pcnt"><?= $pvE($pvDegraded) ?></span>
            </button>
            <button type="button" role="tab" class="nv-ops-ptab<?= $pvTab === 'incidents' ? ' is-active' : '' ?>" data-pv-tab="incidents">
                <span>Incidents</span>
                <span class="nv-ops-pcnt" id="nv-ops-inc-cnt"><?= $pvE($pvOpenInc) ?></span>
            </button>
        </div>
        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ops-inc-open" style="height:36px;padding:0 16px;font-size:12.5px">Report incident</button>
    </div>

    <section class="nv-ops-pgrid" id="nv-ops-pv-health"<?= $pvTab === 'health' ? '' : ' hidden' ?> aria-label="Provider health cards">
        <?php foreach ($pvProviders as $p):
            $isHealthy = strcasecmp((string) $p['status'], 'Healthy') === 0;
            $p95 = (int) ($p['p95_ms'] ?? 0);
        ?>
            <article class="nv-card nv-ops-pcard">
                <div class="nv-ops-pcard__head">
                    <div>
                        <h3><?= $pvE($p['name']) ?></h3>
                        <small><?= $pvE($p['category']) ?></small>
                    </div>
                    <span class="nv-pill <?= $isHealthy ? 'is-good' : 'is-warn' ?>"><?= $pvE($p['status']) ?></span>
                </div>
                <div class="nv-ops-pkv">
                    <div><span>Success rate</span><strong><?= $pvE(number_format((float) $p['success_rate'], 1)) ?>%</strong></div>
                    <div><span>p95 latency</span><strong class="<?= $p95 >= 1200 ? 'is-slow' : '' ?>"><?= $pvE(number_format($p95)) ?>ms</strong></div>
                    <div><span>Prepaid balance</span><strong><?= $pvE(nv_ops_fmt((float) $p['balance_usd'])) ?></strong></div>
                    <div><span>Circuit</span><strong><?= $pvE($p['circuit']) ?></strong></div>
                </div>
                <div class="nv-ops-pcard__foot">
                    <a href="index.php?page=routing&amp;tab=logs" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 11px;font-size:12px">View logs</a>
                    <a href="index.php?page=routing&amp;tab=routing" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 11px;font-size:12px">Adjust routing</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="nv-card nv-card--flush" id="nv-ops-pv-incidents"<?= $pvTab === 'incidents' ? '' : ' hidden' ?> aria-label="Provider incidents">
        <div class="nv-chead">
            <div>
                <h2>Provider incidents</h2>
                <small>Track upstream outages, degradation impact, and resolution notes</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID / Title</th>
                        <th>Provider</th>
                        <th>Severity</th>
                        <th>Impact</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-inc-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create Incident Modal -->
<div class="nv-ops-inc-modal" id="nv-ops-inc-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ops-inc-mh" hidden>
    <div class="nv-ops-inc-box">
        <div class="nv-ops-inc-inner">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                <h3 id="nv-ops-inc-mh" style="margin:0;font-size:17px">Report provider incident</h3>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-inc-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form class="nv-ops-inc-f" id="nv-ops-inc-form" novalidate>
                <div>
                    <label for="inc-prov">Provider</label>
                    <select id="inc-prov" name="provider">
                        <?php foreach ($pvProviders as $p): ?>
                            <option value="<?= $pvE($p['name']) ?>"><?= $pvE($p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="inc-sev">Severity</label>
                    <select id="inc-sev" name="severity">
                        <option value="Minor">Minor</option>
                        <option value="Major">Major</option>
                    </select>
                </div>
                <div>
                    <label for="inc-title">Incident title</label>
                    <input type="text" id="inc-title" name="title" placeholder="e.g. Elevated HTTP 503 rate on UK gift cards">
                    <p class="nv-ops-ferr" data-field-err="title" hidden></p>
                </div>
                <div>
                    <label for="inc-impact">Customer / order impact</label>
                    <textarea id="inc-impact" name="impact" rows="2" placeholder="Describe affected routes and failover state"></textarea>
                    <p class="nv-ops-ferr" data-field-err="impact" hidden></p>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-inc-cancel" style="height:36px;padding:0 15px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 16px">Create incident</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($pvPayload, $pvJsonFlags) ?>;
    const incidents = Array.isArray(data.incidents) ? data.incidents.map((x) => Object.assign({}, x)) : [];
    const pHealth = document.getElementById('nv-ops-pv-health');
    const pInc = document.getElementById('nv-ops-pv-incidents');
    const incCnt = document.getElementById('nv-ops-inc-cnt');
    const tbody = document.getElementById('nv-ops-inc-tbody');
    const modal = document.getElementById('nv-ops-inc-modal');
    const form = document.getElementById('nv-ops-inc-form');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }
    function setTab(t) {
        document.querySelectorAll('[data-pv-tab]').forEach((b) => b.classList.toggle('is-active', b.getAttribute('data-pv-tab') === t));
        if (pHealth) pHealth.hidden = t !== 'health';
        if (pInc) pInc.hidden = t !== 'incidents';
    }
    function renderIncidents() {
        if (!tbody) return;
        tbody.innerHTML = '';
        const openCount = incidents.filter((i) => i.status !== 'Resolved').length;
        if (incCnt) incCnt.textContent = String(openCount);

        incidents.forEach((inc) => {
            const tr = document.createElement('tr');
            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Incident');
            tdId.appendChild(make('b', 'nv-mono', inc.id));
            const ti = make('div', '', inc.title); ti.style.fontWeight = '600'; ti.style.color = 'var(--nv-ink)';
            tdId.appendChild(ti);

            const tdPv = make('td', '', inc.provider); tdPv.setAttribute('data-label', 'Provider');
            const tdSv = document.createElement('td'); tdSv.setAttribute('data-label', 'Severity');
            tdSv.appendChild(make('span', 'nv-pill ' + (inc.severity === 'Major' ? 'is-bad' : 'is-warn'), inc.severity));
            const tdIm = make('td', '', inc.impact); tdIm.setAttribute('data-label', 'Impact');
            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status');
            const isRes = inc.status === 'Resolved';
            tdSt.appendChild(make('span', 'nv-pill ' + (isRes ? 'is-good' : 'is-info'), inc.status));

            const tdAc = make('td', 'is-right'); tdAc.setAttribute('data-label', 'Action');
            if (isRes) {
                tdAc.appendChild(make('span', '', 'Closed'));
            } else {
                const btn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Resolve');
                btn.type = 'button'; btn.style.height = '29px'; btn.style.padding = '0 12px'; btn.style.fontSize = '12px';
                btn.addEventListener('click', () => {
                    window.nvOpsUi.openAuditReasonModal({
                        title: 'Resolve incident ' + inc.id,
                        desc: 'Mark ' + inc.provider + ' incident resolved and record root cause summary.',
                        confirmLabel: 'Resolve incident',
                        onConfirm: async (reason) => {
                            const res = window.nvOpsApi
                                ? await window.nvOpsApi.dispatch('incidents.update', { id: inc.id, status: 'Resolved', reason })
                                : { ok: true };
                            if (!res || !res.ok) { toast((res && res.error) || 'Could not resolve incident.'); return false; }
                            inc.status = 'Resolved';
                            inc.impact = reason;
                            renderIncidents();
                            toast(inc.id + ' resolved.');
                            return true;
                        },
                    });
                });
                tdAc.appendChild(btn);
            }
            tr.appendChild(tdId); tr.appendChild(tdPv); tr.appendChild(tdSv);
            tr.appendChild(tdIm); tr.appendChild(tdSt); tr.appendChild(tdAc);
            tbody.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-pv-tab]').forEach((b) => {
        b.addEventListener('click', () => setTab(b.getAttribute('data-pv-tab') || 'health'));
    });

    const openBtn = document.getElementById('nv-ops-inc-open');
    const closeBtn = document.getElementById('nv-ops-inc-close');
    const cancelBtn = document.getElementById('nv-ops-inc-cancel');
    function closeModal() { if (modal) modal.hidden = true; }
    if (openBtn) openBtn.addEventListener('click', () => { if (modal) modal.hidden = false; });
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const provider = document.getElementById('inc-prov')?.value || '';
            const severity = document.getElementById('inc-sev')?.value || 'Minor';
            const title = (document.getElementById('inc-title')?.value || '').trim();
            const impact = (document.getElementById('inc-impact')?.value || '').trim();
            if (!title || !impact) {
                window.nvOpsUi.applyFieldErrors(form, {
                    title: title ? '' : 'Enter an incident title.',
                    impact: impact ? '' : 'Describe the affected routes or impact.',
                });
                return;
            }
            const res = window.nvOpsApi
                ? await window.nvOpsApi.dispatch('incidents.create', { provider, severity, title, impact })
                : { ok: true };
            if (!res || !res.ok) {
                const fe = window.nvOpsUi.applyFieldErrors(form, res && res.fieldErrors);
                toast(fe || (res && res.error) || 'Failed to create incident.');
                return;
            }
            const nextId = 'INC-' + (403 + incidents.length);
            incidents.unshift({ id: nextId, provider, severity, status: 'Investigating', title, started: new Date().toISOString(), impact });
            window.nvOpsUi.applyFieldErrors(form, {});
            form.reset();
            closeModal();
            setTab('incidents');
            renderIncidents();
            toast('Reported incident ' + nextId + '.');
        });
    }

    renderIncidents();
})();
</script>
