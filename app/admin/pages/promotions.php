<?php

declare(strict_types=1);
/**
 * Admin Coupons, Discounts & Campaigns (app/admin/pages/promotions.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$pmE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pmProfile = nv_adm_get_profile();
$pmCan     = !empty($pmProfile['permissions']['can_manage_catalogue']);
$pmRows    = nv_adm_get_promotions();

$pmActive      = 0;
$pmRedemptions = 0;
$pmBudgetRem   = 0.0;
$pmExpiring    = 0;
$pmTodayTs     = strtotime('today') ?: time();

foreach ($pmRows as $r) {
    $st = (string) ($r['status'] ?? '');
    if (in_array($st, ['Active', 'Expiring soon'], true)) {
        $pmActive++;
    }
    $pmRedemptions += (int) ($r['used'] ?? 0);
    $rem = max(0.0, (float) ($r['budget_usd'] ?? 0) - (float) ($r['spent_usd'] ?? 0));
    if ($st !== 'Expired') {
        $pmBudgetRem += $rem;
        $expTs = strtotime((string) ($r['expires'] ?? ''));
        if ($expTs !== false && $expTs >= $pmTodayTs && ($expTs - $pmTodayTs) <= (35 * 86400)) {
            $pmExpiring++;
        }
    }
}

$pmPayload = [
    'canManage' => $pmCan,
    'roleLabel' => (string) ($pmProfile['role_label'] ?? 'Read only'),
    'rows'      => array_values($pmRows),
];
$pmFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pm { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pm button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-pm-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-pm-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-pm-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-pm-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-pm-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--pm-bg); color: var(--pm-fg);
}
.nv-adm-pm-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-pm-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-pm-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.pm-tone-emerald { --pm-bg: rgba(10, 143, 94, 0.12);  --pm-fg: #0a8f5e; }
.pm-tone-blue    { --pm-bg: rgba(43, 91, 255, 0.12);  --pm-fg: #2b5bff; }
.pm-tone-violet  { --pm-bg: rgba(123, 92, 250, 0.13); --pm-fg: #6d4aff; }
.pm-tone-amber   { --pm-bg: rgba(245, 158, 11, 0.14); --pm-fg: #b45309; }
html[data-theme="dark"] .pm-tone-emerald { --pm-bg: rgba(52, 211, 153, 0.18); --pm-fg: #6ee7b7; }
html[data-theme="dark"] .pm-tone-blue    { --pm-bg: rgba(96, 165, 250, 0.18); --pm-fg: #93c5fd; }
html[data-theme="dark"] .pm-tone-violet  { --pm-bg: rgba(167, 139, 250, 0.18); --pm-fg: #c4b5fd; }
html[data-theme="dark"] .pm-tone-amber   { --pm-bg: rgba(245, 189, 92, 0.18); --pm-fg: #f5bd5c; }

.nv-adm-pm-bar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-adm-pm-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-pm-pill {
    height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-adm-pm-pill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-pm-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-pm-in, .nv-adm-pm-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-pm-in, html[data-theme="dark"] .nv-adm-pm-sel { background: var(--nv-card-2); }

.nv-adm-pm .nv-table th:first-child, .nv-adm-pm .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pm .nv-table th:last-child, .nv-adm-pm .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-pm-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-pm-title { font-size: 12px; color: var(--nv-muted); margin-top: 3px; line-height: 1.3; }
.nv-adm-pm-badge {
    display: inline-flex; align-items: center; margin-left: 6px; padding: 2px 7px; border-radius: 999px;
    font-size: 10.5px; font-weight: 700; letter-spacing: 0.02em; white-space: nowrap;
    background: rgba(255, 138, 0, 0.14); color: #c26400;
}
html[data-theme="dark"] .nv-adm-pm-badge { background: rgba(251, 146, 60, 0.22); color: #fdba74; }
.nv-adm-pm-ta {
    width: 100%; min-height: 68px; padding: 8px 11px; resize: vertical; line-height: 1.4;
}
.nv-adm-pm-codebtn {
    display: inline-flex; align-items: center; gap: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2); color: var(--nv-ink); border-radius: 8px;
    padding: 4px 8px; font-family: var(--nv-mono); font-size: 12.5px; font-weight: 700; cursor: pointer;
}
.nv-adm-pm-codebtn:hover { border-color: var(--nv-ink); }
.nv-adm-pm-codebtn svg { width: 13px; height: 13px; color: var(--nv-muted); }

.nv-adm-pm-prog { min-width: 118px; }
.nv-adm-pm-prog__top { display: flex; justify-content: space-between; font-size: 11.5px; color: var(--nv-ink-2); font-family: var(--nv-mono); margin-bottom: 4px; }
.nv-adm-pm-track { height: 6px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-adm-pm-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2b5bff 0%, #60a5fa 100%); }
.nv-adm-pm-fill.is-warn { background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%); }
.nv-adm-pm-fill.is-full { background: linear-gradient(90deg, #e11d48 0%, #fb7185 100%); }
.nv-adm-pm-soon { font-size: 10.5px; font-weight: 700; color: #b45309; margin-top: 2px; }
html[data-theme="dark"] .nv-adm-pm-soon { color: #f5bd5c; }
.nv-adm-pm-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-pm-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-pm-modal[hidden] { display: none; }
.nv-adm-pm-mbox {
    width: 100%; max-width: 530px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-pm-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-pm-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-pm-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-pm-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-pm-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-pm-fgrid input, .nv-adm-pm-fgrid select { width: 100%; }
.nv-adm-pm-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-pm-merr[hidden] { display: none; }
.nv-adm-pm-mfoot { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line); }

@media (max-width: 1024px) {
    .nv-adm-pm-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .nv-adm-pm-kgrid { grid-template-columns: 1fr; }
    .nv-adm-pm-fgrid { grid-template-columns: 1fr; }
}
</style>

<div class="nv-adm-pm">
    <?php if (!$pmCan): ?>
        <div class="nv-adm-rbac">Read-only promotions view for <strong><?= $pmE($pmProfile['role_label'] ?? 'Read only') ?></strong>. Creating, editing, pausing, or activating campaigns requires Operations or Super Admin catalogue permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-pm-kgrid" aria-label="Promotions summary metrics">
        <article class="nv-adm-pm-kcard">
            <div class="nv-adm-pm-kcard__top">
                <span class="nv-adm-pm-kcard__lbl">Active campaigns</span>
                <span class="nv-adm-pm-kcard__ico pm-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
            </div>
            <strong class="nv-adm-pm-kcard__val" id="pm-kpi-active"><?= number_format($pmActive) ?></strong>
            <span class="nv-adm-pm-kcard__sub" id="pm-kpi-total"><?= count($pmRows) ?> total campaigns</span>
        </article>
        <article class="nv-adm-pm-kcard">
            <div class="nv-adm-pm-kcard__top">
                <span class="nv-adm-pm-kcard__lbl">Total redemptions</span>
                <span class="nv-adm-pm-kcard__ico pm-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg></span>
            </div>
            <strong class="nv-adm-pm-kcard__val" id="pm-kpi-used"><?= number_format($pmRedemptions) ?></strong>
            <span class="nv-adm-pm-kcard__sub">Across all promo codes</span>
        </article>
        <article class="nv-adm-pm-kcard">
            <div class="nv-adm-pm-kcard__top">
                <span class="nv-adm-pm-kcard__lbl">Budget remaining</span>
                <span class="nv-adm-pm-kcard__ico pm-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <strong class="nv-adm-pm-kcard__val" id="pm-kpi-rem"><?= $pmE(nv_adm_fmt($pmBudgetRem)) ?></strong>
            <span class="nv-adm-pm-kcard__sub">Open non-expired allocation</span>
        </article>
        <article class="nv-adm-pm-kcard">
            <div class="nv-adm-pm-kcard__top">
                <span class="nv-adm-pm-kcard__lbl">Expiring soon</span>
                <span class="nv-adm-pm-kcard__ico pm-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <strong class="nv-adm-pm-kcard__val" id="pm-kpi-exp"><?= number_format($pmExpiring) ?></strong>
            <span class="nv-adm-pm-kcard__sub">Ending within 35 days</span>
        </article>
    </section>

    <div class="nv-adm-pm-bar">
        <div class="nv-adm-pm-pills" role="group" aria-label="Filter promotion status">
            <?php foreach (['All', 'Active', 'Expiring soon', 'Paused', 'Expired'] as $st): ?>
                <button type="button" class="nv-adm-pm-pill<?= $st === 'All' ? ' is-active' : '' ?>" data-pm-st="<?= $pmE($st) ?>"><?= $pmE($st) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="nv-adm-pm-tools">
            <input type="search" id="pm-search" class="nv-adm-pm-in" style="height:34px;min-width:190px" placeholder="Search code, title, or scope">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="pm-add-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$pmCan ? ' disabled' : '' ?>>+ Create promo</button>
        </div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Promotions &amp; discount codes</h2>
                <small>Click any code to copy it. Budget caps, redemption limits, and lifecycle changes are audit-logged.</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type / Value</th>
                        <th>Division scope</th>
                        <th>Usage</th>
                        <th>Budget spent</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="pm-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create / Manage Promo Modal -->
<div class="nv-adm-pm-modal" id="pm-modal" hidden role="dialog" aria-modal="true" aria-labelledby="pm-m-title">
    <div class="nv-adm-pm-mbox">
        <div class="nv-adm-pm-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="pm-m-title" style="margin:0;font-size:17px">Create promo campaign</h3>
                    <p id="pm-m-sub" style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Configure discount rules, usage cap, budget ceiling, and expiry date.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pm-m-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="pm-form" novalidate>
                <div class="nv-adm-pm-fgrid">
                    <div>
                        <label for="pm-f-code">Promo code</label>
                        <input id="pm-f-code" name="code" class="nv-adm-pm-in nv-mono" required placeholder="e.g. WELCOME15">
                    </div>
                    <div>
                        <label for="pm-f-status">Campaign status</label>
                        <select id="pm-f-status" name="status" class="nv-adm-pm-sel">
                            <option value="Active">Active</option>
                            <option value="Expiring soon">Expiring soon</option>
                            <option value="Paused">Paused</option>
                            <option value="Expired">Expired</option>
                        </select>
                    </div>
                    <div class="is-full">
                        <label for="pm-f-title">Campaign title</label>
                        <input id="pm-f-title" name="title" class="nv-adm-pm-in" maxlength="120" placeholder="e.g. 10% off gift cards &amp; gaming">
                    </div>
                    <div>
                        <label for="pm-f-type">Discount type</label>
                        <select id="pm-f-type" name="type" class="nv-adm-pm-sel">
                            <option value="Percent off">Percent off</option>
                            <option value="Fixed USD">Fixed USD</option>
                        </select>
                    </div>
                    <div>
                        <label for="pm-f-val" id="pm-f-val-lbl">Discount value (%)</label>
                        <input id="pm-f-val" name="value" type="number" step="0.01" min="0.01" class="nv-adm-pm-in nv-mono" required placeholder="e.g. 10">
                    </div>
                    <div>
                        <label for="pm-f-badge">Customer badge</label>
                        <input id="pm-f-badge" name="badge" class="nv-adm-pm-in" maxlength="24" placeholder="e.g. 10% OFF">
                    </div>
                    <div>
                        <label for="pm-f-min">Min spend (USD)</label>
                        <input id="pm-f-min" name="min" type="number" step="0.01" min="0" class="nv-adm-pm-in nv-mono" placeholder="e.g. 25">
                    </div>
                    <div class="is-full">
                        <label for="pm-f-scope">Division scope</label>
                        <select id="pm-f-scope" name="scope" class="nv-adm-pm-sel">
                            <option value="All divisions">All divisions</option>
                            <option value="Gift cards & gaming">Gift cards &amp; gaming</option>
                            <option value="Gift cards">Gift cards</option>
                            <option value="Travel eSIM">Travel eSIM</option>
                            <option value="Airtime & data">Airtime &amp; data</option>
                            <option value="Digital & software">Digital &amp; software</option>
                            <option value="Gaming">Gaming</option>
                            <option value="Digital">Digital</option>
                            <option value="Bills">Bills</option>
                            <option value="Corporate bulk">Corporate bulk</option>
                        </select>
                    </div>
                    <div>
                        <label for="pm-f-limit">Usage limit</label>
                        <input id="pm-f-limit" name="limit" type="number" step="1" min="1" class="nv-adm-pm-in nv-mono" required placeholder="500">
                    </div>
                    <div>
                        <label for="pm-f-budget">Total budget (USD)</label>
                        <input id="pm-f-budget" name="budget_usd" type="number" step="0.01" min="1" class="nv-adm-pm-in nv-mono" required placeholder="2500">
                    </div>
                    <div class="is-full">
                        <label for="pm-f-exp">Expiry date</label>
                        <input id="pm-f-exp" name="expires" type="date" class="nv-adm-pm-in nv-mono" required>
                    </div>
                    <div class="is-full">
                        <label for="pm-f-terms">Customer-facing terms</label>
                        <textarea id="pm-f-terms" name="terms" class="nv-adm-pm-in nv-adm-pm-ta" maxlength="400" placeholder="Eligibility rules shown on customer offers page"></textarea>
                    </div>
                </div>
                <p id="pm-m-err" class="nv-adm-pm-merr" role="alert" hidden></p>
                <div class="nv-adm-pm-mfoot">
                    <div>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pm-m-toggle" style="height:35px;padding:0 14px;font-size:12.5px"<?= !$pmCan ? ' disabled' : '' ?>>Pause campaign</button>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pm-m-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="pm-m-save" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$pmCan ? ' disabled' : '' ?>>Save campaign</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($pmPayload, $pmFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const canManage = !!data.canManage;

    let filter = 'All';
    let editingCode = null;

    const body = document.getElementById('pm-body');
    const modal = document.getElementById('pm-modal');
    const form = document.getElementById('pm-form');
    const mErr = document.getElementById('pm-m-err');
    const mToggle = document.getElementById('pm-m-toggle');
    const fCode = document.getElementById('pm-f-code');
    const fStatus = document.getElementById('pm-f-status');
    const fTitle = document.getElementById('pm-f-title');
    const fType = document.getElementById('pm-f-type');
    const fVal = document.getElementById('pm-f-val');
    const fValLbl = document.getElementById('pm-f-val-lbl');
    const fBadge = document.getElementById('pm-f-badge');
    const fMin = document.getElementById('pm-f-min');
    const fScope = document.getElementById('pm-f-scope');
    const fLimit = document.getElementById('pm-f-limit');
    const fBudget = document.getElementById('pm-f-budget');
    const fExp = document.getElementById('pm-f-exp');
    const fTerms = document.getElementById('pm-f-terms');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(v) { return '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function statusPill(st) {
        if (st === 'Active') return 'is-good';
        if (st === 'Paused' || st === 'Expiring soon') return 'is-warn';
        return 'is-bad';
    }
    function daysUntil(dateStr) {
        const exp = Date.parse(String(dateStr || '') + 'T23:59:59Z');
        if (Number.isNaN(exp)) return null;
        return Math.ceil((exp - Date.now()) / 86400000);
    }
    function parseNumericValue(valStr) {
        const cleaned = String(valStr || '').replace(/[^0-9.]/g, '');
        return cleaned ? Number(cleaned) : 0;
    }
    function formatPromoValue(type, num) {
        if (type === 'Percent off') {
            const clean = Number.isInteger(num) ? String(num) : num.toFixed(1);
            return clean + '%';
        }
        return '$' + num.toFixed(2);
    }

    function updateKpis() {
        let active = 0, used = 0, rem = 0, expSoon = 0;
        rows.forEach((r) => {
            if (r.status === 'Active' || r.status === 'Expiring soon') active += 1;
            used += Number(r.used || 0);
            if (r.status !== 'Expired') {
                rem += Math.max(0, Number(r.budget_usd || 0) - Number(r.spent_usd || 0));
                const d = daysUntil(r.expires);
                if (d !== null && d >= 0 && d <= 35) expSoon += 1;
            }
        });
        document.getElementById('pm-kpi-active').textContent = active.toLocaleString('en-US');
        document.getElementById('pm-kpi-total').textContent = rows.length + ' total campaigns';
        document.getElementById('pm-kpi-used').textContent = used.toLocaleString('en-US');
        document.getElementById('pm-kpi-rem').textContent = fmtUsd(rem);
        document.getElementById('pm-kpi-exp').textContent = expSoon.toLocaleString('en-US');
    }

    function render() {
        const q = (document.getElementById('pm-search')?.value || '').trim().toLowerCase();
        const filtered = rows.filter((r) => {
            if (filter !== 'All' && r.status !== filter) return false;
            if (q) {
                const hay = [r.code, r.scope, r.type, r.value, r.title, r.badge, r.terms].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-pm-empty">No promo campaigns match the selected filter.</td></tr>';
            return;
        }

        body.innerHTML = '';
        filtered.forEach((r) => {
            const used = Number(r.used || 0);
            const limit = Math.max(1, Number(r.limit || 1));
            const pct = Math.min(100, Math.round((used / limit) * 100));
            const barCls = pct >= 100 ? 'is-full' : (pct >= 75 ? 'is-warn' : '');
            const dLeft = daysUntil(r.expires);
            const soonHtml = (r.status !== 'Expired' && dLeft !== null && dLeft >= 0 && dLeft <= 35)
                ? '<div class="nv-adm-pm-soon">' + (dLeft === 0 ? 'Ends today' : ('In ' + dLeft + 'd')) + '</div>'
                : '';
            const titleHtml = r.title ? '<div class="nv-adm-pm-sub nv-adm-pm-title">' + esc(r.title) + '</div>' : '';
            const badgeHtml = r.badge ? '<span class="nv-adm-pm-badge">' + esc(r.badge) + '</span>' : '';
            const minSpend = Number(r.min || 0);
            const minHtml = minSpend > 0 ? (' &middot; Min ' + esc(fmtUsd(minSpend))) : '';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><button type="button" class="nv-adm-pm-codebtn" title="Copy promo code"><span>' + esc(r.code) + '</span>' +
                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg></button>' + titleHtml + '</td>' +
                '<td><b>' + esc(r.value) + '</b>' + badgeHtml + '<div class="nv-adm-pm-sub">' + esc(r.type) + minHtml + '</div></td>' +
                '<td>' + esc(r.scope) + '</td>' +
                '<td><div class="nv-adm-pm-prog"><div class="nv-adm-pm-prog__top"><span>' + used.toLocaleString('en-US') + ' / ' + limit.toLocaleString('en-US') + '</span><span>' + pct + '%</span></div><div class="nv-adm-pm-track"><div class="nv-adm-pm-fill ' + barCls + '" style="width:' + pct + '%"></div></div></div></td>' +
                '<td class="nv-mono">' + esc(fmtUsd(r.spent_usd)) + '<div class="nv-adm-pm-sub">of ' + esc(fmtUsd(r.budget_usd)) + '</div></td>' +
                '<td class="nv-mono">' + esc(r.expires) + soonHtml + '</td>' +
                '<td><span class="nv-pill ' + statusPill(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" data-pm-manage style="height:30px;padding:0 13px;font-size:12px">Manage</button></td>';

            tr.querySelector('.nv-adm-pm-codebtn').addEventListener('click', () => {
                window.nvAdminUi.copy(r.code, 'Copied promo code ' + r.code + '.');
            });
            tr.querySelector('[data-pm-manage]').addEventListener('click', () => openModal(r));
            body.appendChild(tr);
        });
    }

    function syncValueLabel() {
        fValLbl.textContent = fType.value === 'Percent off' ? 'Discount value (%)' : 'Discount value (USD)';
    }

    function openModal(row) {
        editingCode = row ? row.code : null;
        mErr.hidden = true;
        document.getElementById('pm-m-title').textContent = row ? ('Manage ' + row.code) : 'Create promo campaign';
        document.getElementById('pm-m-sub').textContent = row
            ? 'Edit discount rules, caps, expiry, or pause/activate this campaign.'
            : 'Launch a new platform discount code with budget and usage limits.';
        document.getElementById('pm-m-save').textContent = row ? 'Save changes' : 'Create promo';

        fCode.value = row ? row.code : '';
        fCode.readOnly = !!row;
        fStatus.value = row ? row.status : 'Active';
        fTitle.value = row ? String(row.title || '') : '';
        fType.value = row ? row.type : 'Percent off';
        fVal.value = row ? String(parseNumericValue(row.value)) : '10';
        fBadge.value = row ? String(row.badge || '') : '';
        fMin.value = row ? String(row.min ?? 0) : '0';
        const scopeVal = row ? String(row.scope || 'Gift cards') : 'Gift cards';
        if (scopeVal && !Array.from(fScope.options).some((o) => o.value === scopeVal)) {
            const opt = document.createElement('option');
            opt.value = scopeVal;
            opt.textContent = scopeVal;
            fScope.appendChild(opt);
        }
        fScope.value = scopeVal;
        fLimit.value = row ? String(row.limit) : '500';
        fBudget.value = row ? String(row.budget_usd) : '2500';
        const dfltExp = new Date(Date.now() + 30 * 86400000).toISOString().slice(0, 10);
        fExp.value = row ? row.expires : dfltExp;
        fTerms.value = row ? String(row.terms || '') : '';

        syncValueLabel();
        if (row) {
            mToggle.hidden = false;
            const isActiveLike = row.status === 'Active' || row.status === 'Expiring soon';
            const nextStatus = isActiveLike ? 'Paused' : 'Active';
            mToggle.textContent = isActiveLike ? 'Pause campaign' : 'Activate campaign';
            mToggle.setAttribute('data-next-status', nextStatus);
        } else {
            mToggle.hidden = true;
        }
        modal.hidden = false;
        setTimeout(() => { (row ? fLimit : fCode).focus(); }, 30);
    }

    function closeModal() { modal.hidden = true; }

    document.querySelectorAll('[data-pm-st]').forEach((b) => {
        b.addEventListener('click', () => {
            filter = b.getAttribute('data-pm-st');
            document.querySelectorAll('[data-pm-st]').forEach((x) => x.classList.toggle('is-active', x === b));
            render();
        });
    });
    document.getElementById('pm-search')?.addEventListener('input', render);
    document.getElementById('pm-add-btn')?.addEventListener('click', () => openModal(null));
    document.getElementById('pm-m-close')?.addEventListener('click', closeModal);
    document.getElementById('pm-m-cancel')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    fType?.addEventListener('change', syncValueLabel);

    mToggle?.addEventListener('click', () => {
        if (!canManage || !editingCode) return;
        const target = rows.find((r) => r.code === editingCode);
        if (!target) return;
        const nextStatus = mToggle.getAttribute('data-next-status') || 'Paused';
        closeModal();
        window.nvAdminUi.openAuditReasonModal({
            title: (nextStatus === 'Active' ? 'Activate ' : 'Pause ') + target.code,
            desc: 'Changes promo redemption eligibility immediately and writes a permanent audit log entry.',
            confirmLabel: nextStatus === 'Active' ? 'Activate' : 'Pause',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('promotions.toggle', { code: target.code, status: nextStatus, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to update campaign status.'); return false; }
                target.status = nextStatus;
                updateKpis();
                render();
                window.nvAdminUi.toast(target.code + ' marked ' + nextStatus + '.');
                return true;
            },
        });
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const code = fCode.value.trim().toUpperCase();
        const type = fType.value;
        const numVal = Number(fVal.value);
        const minSpend = fMin.value.trim() === '' ? 0 : Number(fMin.value);
        const limit = Math.round(Number(fLimit.value));
        const budget = Number(fBudget.value);
        const expires = fExp.value.trim();

        if (!/^[A-Z0-9_-]{3,24}$/.test(code)) {
            mErr.textContent = 'Code must be 3-24 uppercase letters, digits, hyphens, or underscores.'; mErr.hidden = false; return;
        }
        if (!editingCode && rows.some((r) => r.code.toUpperCase() === code)) {
            mErr.textContent = 'Promo code ' + code + ' already exists.'; mErr.hidden = false; return;
        }
        if (!(numVal > 0) || (type === 'Percent off' && numVal > 90)) {
            mErr.textContent = type === 'Percent off' ? 'Enter a discount percentage between 0.01 and 90.' : 'Enter a positive fixed USD discount.'; mErr.hidden = false; return;
        }
        if (Number.isNaN(minSpend) || minSpend < 0) {
            mErr.textContent = 'Minimum spend must be 0 or greater.'; mErr.hidden = false; return;
        }
        if (!(limit >= 1) || !(budget > 0) || !/^\d{4}-\d{2}-\d{2}$/.test(expires)) {
            mErr.textContent = 'Enter valid usage limit, budget, and expiry date.'; mErr.hidden = false; return;
        }
        mErr.hidden = true;

        const existing = rows.find((r) => r.code === code);
        const formattedVal = formatPromoValue(type, numVal);
        const record = {
            code,
            type,
            value: formattedVal,
            badge: fBadge.value.trim() || (formattedVal + ' OFF'),
            min: minSpend,
            title: fTitle.value.trim(),
            desc: existing ? String(existing.desc || '') : '',
            terms: fTerms.value.trim(),
            scope: fScope.value,
            used: existing ? Number(existing.used || 0) : 0,
            limit,
            budget_usd: budget,
            spent_usd: existing ? Number(existing.spent_usd || 0) : 0,
            expires,
            status: fStatus.value,
        };
        const isEdit = !!editingCode;
        closeModal();
        window.nvAdminUi.openAuditReasonModal({
            title: (isEdit ? 'Save promo ' : 'Create promo ') + code,
            desc: record.value + ' (' + record.type + ') for ' + record.scope + ', cap ' + limit + ' uses / ' + fmtUsd(budget) + ' budget.',
            confirmLabel: isEdit ? 'Save & log' : 'Create & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('promotions.save', Object.assign({ reason }, record));
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save promo.'); return false; }
                const idx = rows.findIndex((r) => r.code === code);
                if (idx >= 0) rows[idx] = record; else rows.unshift(record);
                updateKpis();
                render();
                window.nvAdminUi.toast((isEdit ? 'Updated ' : 'Created ') + code + '.');
                return true;
            },
        });
    });

    updateKpis();
    render();
})();
</script>
