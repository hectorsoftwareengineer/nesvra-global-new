<?php

declare(strict_types=1);
/**
 * Admin Jurisdiction Licensing & Compliance (app/admin/pages/licensing.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$lcE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$lcProfile   = nv_adm_get_profile();
$lcCan       = !empty($lcProfile['permissions']['can_toggle_modules']);
$lcData      = nv_adm_get_markets();
$lcCountries = is_array($lcData['countries'] ?? null) ? array_values($lcData['countries']) : [];

$lcFlagSvgs = [];
$lcPending   = 0;
$lcCleared   = 0;
$lcSuspended = 0;
foreach ($lcCountries as $c) {
    $cc = strtolower(trim((string) ($c['code'] ?? '')));
    if ($cc !== '') {
        $lcFlagSvgs[$cc] = nv_adm_flag_svg($cc);
    }
    $lic = strtolower((string) ($c['wallet_licence'] ?? ''));
    if (str_contains($lic, 'suspend')) {
        $lcSuspended++;
    } elseif (str_contains($lic, 'review')) {
        $lcPending++;
    } else {
        $lcCleared++;
    }
}

$lcPayload = [
    'canManage' => $lcCan,
    'countries' => $lcCountries,
    'flags'     => $lcFlagSvgs,
];
$lcFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-lc { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-lc button[disabled],
.nv-adm-lc input[disabled],
.nv-adm-lc select[disabled],
.nv-adm-lc textarea[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-lc-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-lc-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-lc-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-lc-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-lc-kcard__val { font-size: 26px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-adm-lc-kcard__val.is-warn { color: var(--nv-warn); }
.nv-adm-lc-kcard__val.is-bad { color: var(--nv-bad); }
.nv-adm-lc-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-lc .nv-table th:first-child, .nv-adm-lc .nv-table td:first-child { padding-left: 20px; }
.nv-adm-lc .nv-table th:last-child, .nv-adm-lc .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-lc-country { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; color: var(--nv-ink); }
.nv-adm-lc-flag {
    width: 28px; height: 28px; border-radius: 50%; overflow: hidden; flex: 0 0 28px;
    display: inline-flex; align-items: center; justify-content: center;
    box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.12); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-lc-flag { box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.14); }
.nv-adm-lc-flag svg { width: 100%; height: 100%; display: block; }
.nv-adm-lc-bar {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 13px 20px; border-top: 1px solid var(--nv-line);
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-lc-bar { background: var(--nv-card-2); }
.nv-adm-lc-filter {
    display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2);
}
.nv-adm-lc-filter select {
    height: 34px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-family: inherit; font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-lc-filter select { background: var(--nv-card); }
.nv-adm-lc-act { height: 30px; padding: 0 13px; font-size: 12px; }
.nv-adm-lc-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-lc-modal[hidden] { display: none; }
.nv-adm-lc-mbox {
    width: 100%; max-width: 470px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-lc-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-lc-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-lc-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-lc-sel, .nv-adm-lc-ta {
    width: 100%; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
.nv-adm-lc-sel { height: 38px; padding: 0 11px; }
.nv-adm-lc-ta { min-height: 76px; padding: 9px 11px; resize: vertical; }
html[data-theme="dark"] .nv-adm-lc-sel,
html[data-theme="dark"] .nv-adm-lc-ta { background: var(--nv-card-2); }
.nv-adm-lc-chk {
    display: flex; align-items: center; gap: 9px; padding: 10px 12px; border-radius: 10px;
    border: 1px solid var(--nv-line); background: var(--nv-surface); font-size: 13px; font-weight: 600; color: var(--nv-ink);
    cursor: pointer;
}
html[data-theme="dark"] .nv-adm-lc-chk { background: var(--nv-card-2); }
.nv-adm-lc-chk input { width: 16px; height: 16px; accent-color: var(--nv-accent, #ff8a00); }
@media (max-width: 1020px) { .nv-adm-lc-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-lc-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-lc">
    <?php if (!$lcCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only jurisdiction licensing view for <strong><?= $lcE($lcProfile['role_label'] ?? 'Current role') ?></strong>. Updating licence posture requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-lc-kgrid" aria-label="Licensing metrics">
        <article class="nv-adm-lc-kcard">
            <span class="nv-adm-lc-kcard__lbl">Total Jurisdictions</span>
            <span class="nv-adm-lc-kcard__val" id="lc-kpi-total"><?= count($lcCountries) ?></span>
            <span class="nv-adm-lc-kcard__sub">Tracked compliance markets</span>
        </article>
        <article class="nv-adm-lc-kcard">
            <span class="nv-adm-lc-kcard__lbl">Cleared / Partner Rail</span>
            <span class="nv-adm-lc-kcard__val" id="lc-kpi-cleared"><?= $lcCleared ?></span>
            <span class="nv-adm-lc-kcard__sub">Approved or exempt markets</span>
        </article>
        <article class="nv-adm-lc-kcard">
            <span class="nv-adm-lc-kcard__lbl">Pending Licence Reviews</span>
            <span class="nv-adm-lc-kcard__val is-warn" id="lc-kpi-pending"><?= $lcPending ?></span>
            <span class="nv-adm-lc-kcard__sub">Jurisdictions requiring sign-off</span>
        </article>
        <article class="nv-adm-lc-kcard">
            <span class="nv-adm-lc-kcard__lbl">Suspended</span>
            <span class="nv-adm-lc-kcard__val<?= $lcSuspended > 0 ? ' is-bad' : '' ?>" id="lc-kpi-suspended"><?= $lcSuspended ?></span>
            <span class="nv-adm-lc-kcard__sub">Halted pending remediation</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Country compliance &amp; licensing</h2>
                <small>Track wallet licensing obligations, partner rails, and jurisdiction review decisions</small>
            </div>
        </div>
        <div class="nv-adm-lc-bar">
            <label class="nv-adm-lc-filter" for="lc-filter-select">
                Status filter
                <select id="lc-filter-select">
                    <option value="all">All jurisdictions</option>
                    <option value="review">Pending review</option>
                    <option value="cleared">Cleared / Partner rail</option>
                    <option value="suspended">Suspended</option>
                </select>
            </label>
            <span style="font-size:12px;font-weight:600;color:var(--nv-muted)" id="lc-summary"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Jurisdiction</th>
                        <th>ISO</th>
                        <th>Currency</th>
                        <th>Licence Status</th>
                        <th>Compliance Posture</th>
                        <th>Market</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="lc-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-lc-modal" id="lc-update-modal" hidden role="dialog" aria-modal="true" aria-labelledby="lc-um-title">
    <div class="nv-adm-lc-mbox"><div class="nv-adm-lc-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="lc-um-title" style="margin:0;font-size:17px">Update licensing</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-lc-close="lc-update-modal" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <p id="lc-um-sub" style="margin:6px 0 14px;font-size:12.5px;color:var(--nv-muted)"></p>
        <form id="lc-update-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <label class="nv-adm-lc-chk"><input type="checkbox" id="lc-um-enabled"> Enable country for storefront operations</label>
            <div>
                <label class="nv-adm-lc-lbl" for="lc-um-licence">Wallet licence status</label>
                <select id="lc-um-licence" class="nv-adm-lc-sel">
                    <option value="Partner rail">Partner rail</option>
                    <option value="Approved">Approved</option>
                    <option value="Not required">Not required</option>
                    <option value="Pending review">Pending review</option>
                    <option value="State review">State review</option>
                    <option value="Suspended">Suspended</option>
                </select>
            </div>
            <div>
                <label class="nv-adm-lc-lbl" for="lc-um-note">Compliance review note</label>
                <textarea id="lc-um-note" class="nv-adm-lc-ta" placeholder="Optional regulator reference, filing date, or partner licence note."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-lc-close="lc-update-modal" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$lcCan ? ' disabled' : '' ?>>Save update</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($lcPayload, $lcFlags) ?>;
    const countries = Array.isArray(data.countries) ? data.countries : [];
    const flags = data.flags || {};
    const canManage = Boolean(data.canManage);
    const compNotes = {};
    let curCountry = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function flagHtml(code) {
        const key = String(code || '').toLowerCase();
        const svg = flags[key] || '';
        return '<span class="nv-adm-lc-flag" aria-hidden="true">' + (svg || esc(String(code || '').toUpperCase().slice(0, 2))) + '</span>';
    }

    function licencePillClass(lic) {
        const s = String(lic || '').toLowerCase();
        if (s.includes('suspend')) return 'is-bad';
        if (s.includes('review')) return 'is-warn';
        return 'is-good';
    }

    function licencePosture(lic) {
        const s = String(lic || '').toLowerCase();
        if (s.includes('partner')) return 'Operating under licensed partner rail';
        if (s.includes('not required')) return 'No stored-value wallet licence required';
        if (s.includes('approved')) return 'Direct regulatory approval active';
        if (s.includes('state review')) return 'State-level money transmission review';
        if (s.includes('review')) return 'Wallet module gated until compliance sign-off';
        if (s.includes('suspend')) return 'Financial modules halted pending remediation';
        return 'Standard compliance monitoring';
    }

    function updateKpis() {
        const pending = countries.filter((c) => String(c.wallet_licence || '').toLowerCase().includes('review')).length;
        const suspended = countries.filter((c) => String(c.wallet_licence || '').toLowerCase().includes('suspend')).length;
        const cleared = countries.length - pending - suspended;
        $('lc-kpi-total').textContent = String(countries.length);
        $('lc-kpi-cleared').textContent = String(cleared);
        $('lc-kpi-pending').textContent = String(pending);
        const susEl = $('lc-kpi-suspended');
        susEl.textContent = String(suspended);
        susEl.classList.toggle('is-bad', suspended > 0);
    }

    function openUpdateModal(c) {
        curCountry = c;
        $('lc-um-title').textContent = 'Update licensing: ' + c.name;
        $('lc-um-sub').textContent = c.code + ' \u00B7 Settlement currency ' + c.currency;
        $('lc-um-enabled').checked = Boolean(c.enabled);
        $('lc-um-licence').value = c.wallet_licence || 'Pending review';
        $('lc-um-note').value = compNotes[c.code] || '';
        $('lc-update-modal').hidden = false;
    }

    function renderLicensing() {
        const body = $('lc-body');
        const filter = $('lc-filter-select').value || 'all';
        body.innerHTML = '';
        const pendingTotal = countries.filter((c) => String(c.wallet_licence || '').toLowerCase().includes('review')).length;
        const filtered = countries.filter((c) => {
            const lic = String(c.wallet_licence || '').toLowerCase();
            if (filter === 'review') return lic.includes('review');
            if (filter === 'suspended') return lic.includes('suspend');
            if (filter === 'cleared') return !lic.includes('review') && !lic.includes('suspend');
            return true;
        });
        $('lc-summary').textContent = 'Showing ' + filtered.length + ' of ' + countries.length + ' jurisdictions (' + pendingTotal + ' pending review)';
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--nv-muted);padding:24px">No jurisdictions match the selected filter.</td></tr>';
            return;
        }
        filtered.forEach((c) => {
            const note = compNotes[c.code] ? (' \u00B7 ' + compNotes[c.code]) : '';
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Jurisdiction"><div class="nv-adm-lc-country">' + flagHtml(c.code) + '<span>' + esc(c.name) + '</span></div></td>' +
                '<td class="nv-mono" data-label="ISO">' + esc(c.code) + '</td>' +
                '<td class="nv-mono" data-label="Currency">' + esc(c.currency) + '</td>' +
                '<td data-label="Licence Status"><span class="nv-pill ' + licencePillClass(c.wallet_licence) + '">' + esc(c.wallet_licence) + '</span></td>' +
                '<td data-label="Compliance Posture" style="font-size:12.5px;color:var(--nv-muted)">' + esc(licencePosture(c.wallet_licence) + note) + '</td>' +
                '<td data-label="Market"><span class="nv-pill ' + (c.enabled ? 'is-good' : 'is-bad') + '">' + (c.enabled ? 'Enabled' : 'Disabled') + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-lc-act"' + (!canManage ? ' disabled' : '') + '>Update</button></td>';
            tr.querySelector('button').addEventListener('click', () => openUpdateModal(c));
            body.appendChild(tr);
        });
    }

    $('lc-filter-select').addEventListener('change', renderLicensing);

    document.querySelectorAll('[data-lc-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const m = $(btn.getAttribute('data-lc-close'));
            if (m) m.hidden = true;
        });
    });
    const modal = $('lc-update-modal');
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (modal && !modal.hidden) modal.hidden = true;
    });

    $('lc-update-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !curCountry) return;
        const target = curCountry;
        const nextEnabled = $('lc-um-enabled').checked;
        const nextLic = $('lc-um-licence').value;
        const note = ($('lc-um-note').value || '').trim();
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update licence: ' + target.name + ' (' + target.code + ')',
            desc: 'Set market enabled=' + String(nextEnabled) + ' and wallet licence status to "' + nextLic + '".',
            confirmLabel: 'Confirm & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('markets.toggle', {
                    entity: 'licensing',
                    code: target.code,
                    enabled: nextEnabled,
                    wallet_licence: nextLic,
                    compliance_note: note,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Update failed.');
                    return false;
                }
                target.enabled = nextEnabled;
                target.wallet_licence = nextLic;
                if (note) compNotes[target.code] = note;
                updateKpis();
                renderLicensing();
                window.nvAdminUi.toast(target.name + ' licensing updated.');
                return true;
            },
        });
    });

    updateKpis();
    renderLicensing();
})();
</script>
