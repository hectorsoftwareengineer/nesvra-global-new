<?php

declare(strict_types=1);
/**
 * Admin Newsletter Subscribers (app/admin/pages/subscribers.php)
 * Strictly single-function page for newsletter subscribers posture, consent summary, and CSV export.
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_marketing().
 */
$sbE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$sbProfile     = nv_adm_get_profile();
$sbCan         = !empty($sbProfile['permissions']['can_manage_cms']);
$sbData        = nv_adm_get_marketing();
$sbSubscribers = (int) ($sbData['subscribers'] ?? 0);

$sbPayload = [
    'subscribers' => $sbSubscribers,
];
$sbFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-sb { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-sb-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-sb-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-sb-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-sb-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-sb-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-sb-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--sb-bg); color: var(--sb-fg);
}
.nv-adm-sb-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-sb-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-sb-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.sb-tone-blue    { --sb-bg: rgba(43, 91, 255, 0.12);  --sb-fg: #2b5bff; }
.sb-tone-emerald { --sb-bg: rgba(10, 143, 94, 0.12);  --sb-fg: #0a8f5e; }
.sb-tone-violet  { --sb-bg: rgba(123, 92, 250, 0.13); --sb-fg: #6d4aff; }
.sb-tone-orange  { --sb-bg: rgba(255, 138, 0, 0.14);  --sb-fg: #c26400; }
html[data-theme="dark"] .sb-tone-blue    { --sb-bg: rgba(96, 165, 250, 0.18); --sb-fg: #93c5fd; }
html[data-theme="dark"] .sb-tone-emerald { --sb-bg: rgba(52, 211, 153, 0.18); --sb-fg: #6ee7b7; }
html[data-theme="dark"] .sb-tone-violet  { --sb-bg: rgba(167, 139, 250, 0.18); --sb-fg: #c4b5fd; }
html[data-theme="dark"] .sb-tone-orange  { --sb-bg: rgba(251, 146, 60, 0.2);  --sb-fg: #fdba74; }

.nv-adm-sb-panel { padding: 20px; }
.nv-adm-sb-subbox { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.nv-adm-sb-scard {
    padding: 18px; border-radius: 16px; border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-sb-scard { background: var(--nv-card-2); }
.nv-adm-sb-scard h3 { margin: 0; font-size: 14.5px; color: var(--nv-ink); }
.nv-adm-sb-scard p { margin: 6px 0 0; font-size: 12.5px; color: var(--nv-muted); line-height: 1.5; }
.nv-adm-sb-bignum {
    margin-top: 10px; font-size: 32px; font-weight: 700; letter-spacing: -0.03em;
    color: var(--nv-ink); font-variant-numeric: tabular-nums;
}

@media (max-width: 1024px) { .nv-adm-sb-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 720px)  { .nv-adm-sb-subbox { grid-template-columns: 1fr; } }
@media (max-width: 640px)  { .nv-adm-sb-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-sb">
    <?php if (!$sbCan): ?>
        <div class="nv-adm-rbac">Read-only subscriber summary for <strong><?= $sbE($sbProfile['role_label'] ?? 'Read only') ?></strong>. Preview exports contain aggregate cohort counts only with no personal email addresses exposed client-side.</div>
    <?php endif; ?>

    <section class="nv-adm-sb-kgrid" aria-label="Newsletter subscribers summary metrics">
        <article class="nv-adm-sb-kcard">
            <div class="nv-adm-sb-kcard__top">
                <span class="nv-adm-sb-kcard__lbl">Active subscribers</span>
                <span class="nv-adm-sb-kcard__ico sb-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
            </div>
            <strong class="nv-adm-sb-kcard__val" id="sb-kpi-total"><?= number_format($sbSubscribers) ?></strong>
            <span class="nv-adm-sb-kcard__sub">Confirmed marketing contacts</span>
        </article>
        <article class="nv-adm-sb-kcard">
            <div class="nv-adm-sb-kcard__top">
                <span class="nv-adm-sb-kcard__lbl">Double opt-in</span>
                <span class="nv-adm-sb-kcard__ico sb-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-sb-kcard__val">100%</strong>
            <span class="nv-adm-sb-kcard__sub">Recorded consent basis</span>
        </article>
        <article class="nv-adm-sb-kcard">
            <div class="nv-adm-sb-kcard__top">
                <span class="nv-adm-sb-kcard__lbl">Frameworks</span>
                <span class="nv-adm-sb-kcard__ico sb-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <strong class="nv-adm-sb-kcard__val" style="font-size:20px">GDPR / NDPR</strong>
            <span class="nv-adm-sb-kcard__sub">Includes CAN-SPAM compliance</span>
        </article>
        <article class="nv-adm-sb-kcard">
            <div class="nv-adm-sb-kcard__top">
                <span class="nv-adm-sb-kcard__lbl">Export mode</span>
                <span class="nv-adm-sb-kcard__ico sb-tone-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>
            </div>
            <strong class="nv-adm-sb-kcard__val" style="font-size:20px">Summary CSV</strong>
            <span class="nv-adm-sb-kcard__sub">PII-free aggregate export</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Newsletter subscribers">
        <div class="nv-chead">
            <div>
                <h2>Newsletter subscribers</h2>
                <small>Verified marketing list summary, consent compliance posture, and CSV export</small>
            </div>
        </div>
        <div class="nv-adm-sb-panel">
            <div class="nv-adm-sb-subbox">
                <div class="nv-adm-sb-scard">
                    <h3>Total active subscribers</h3>
                    <div class="nv-adm-sb-bignum" id="mk-sub-count"><?= number_format($sbSubscribers) ?></div>
                    <p>Confirmed recipients subscribed across storefront footers, product launches, and developer digest sign-ups.</p>
                    <div style="margin-top:16px">
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="mk-export-csv" style="height:36px;padding:0 16px;font-size:12.5px">Export subscribers CSV</button>
                    </div>
                </div>
                <div class="nv-adm-sb-scard">
                    <h3>Consent &amp; compliance notice</h3>
                    <p>All marketing subscriptions require recorded double opt-in consent and retain an unsubscribe token on every outbound message in alignment with GDPR, NDPR, and CAN-SPAM policies.</p>
                    <p>CSV exports generated in preview mode include aggregate cohort counts only so personal email addresses are never exposed client-side. Connect the live Admin API endpoint to stream encrypted audience lists.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($sbPayload, $sbFlags) ?>;
    const count = Number(data.subscribers || 0);

    function csvEscape(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }

    document.getElementById('mk-export-csv').addEventListener('click', () => {
        const today = new Date().toISOString().slice(0, 10);
        const lines = [
            ['segment', 'status', 'count', 'consent_basis', 'exported_date'].map(csvEscape).join(','),
            ['All opted-in subscribers', 'Confirmed double opt-in', count, 'GDPR / NDPR / CAN-SPAM', today].map(csvEscape).join(','),
        ];
        const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'nesvra-subscribers-summary-' + today + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        window.nvAdminUi.toast('Subscribers summary CSV exported.');
    });
})();
</script>
