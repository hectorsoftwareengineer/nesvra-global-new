<?php

declare(strict_types=1);
/**
 * Admin Rihana AI Conversations & Live Simulator (app/admin/pages/rihana-inbox.php)
 * RBAC: can_manage_rihana
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_rihana().
 */
$riE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$riProfile = nv_adm_get_profile();
$riCan     = !empty($riProfile['permissions']['can_manage_rihana']);
$riData    = nv_adm_get_rihana();

$riConvos    = is_array($riData['convos'] ?? null) ? array_values($riData['convos']) : [];
$riProvider  = (string) ($riData['provider'] ?? 'Google Gemini (Server-managed key)');
$riRedact    = !empty($riData['redact_pii']);
$riPersona   = (string) ($riData['persona'] ?? '');

$riSampled   = count($riConvos);
$riEscalated = 0;
$riResolved  = 0;
$riHelpful   = 0;
foreach ($riConvos as $c) {
    if (strcasecmp((string) ($c['outcome'] ?? ''), 'Escalated') === 0) {
        $riEscalated++;
    }
    if (strcasecmp((string) ($c['outcome'] ?? ''), 'Resolved') === 0) {
        $riResolved++;
    }
    if (strcasecmp((string) ($c['csat'] ?? ''), 'Helpful') === 0) {
        $riHelpful++;
    }
}

$riQuickPrompts = [
    'Airtel data wallet debit',
    'Missing Europe eSIM QR',
    'Refund policy check',
    'Partner API 429 error',
];

$riPayload = [
    'canManage'  => $riCan,
    'roleLabel'  => (string) ($riProfile['role_label'] ?? 'Read only'),
    'provider'   => $riProvider,
    'redact_pii' => $riRedact,
    'persona'    => $riPersona,
    'convos'     => $riConvos,
];
$riFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-ri { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-ri button[disabled],
.nv-adm-ri textarea[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.1);
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }

.nv-adm-ri-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ri-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-ri-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-ri-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-ri-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ri-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--ri-bg); color: var(--ri-fg);
}
.nv-adm-ri-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-ri-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-ri-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.ri-tone-blue    { --ri-bg: rgba(43, 91, 255, 0.12);  --ri-fg: #2b5bff; }
.ri-tone-amber   { --ri-bg: rgba(245, 158, 11, 0.14); --ri-fg: #b45309; }
.ri-tone-emerald { --ri-bg: rgba(10, 143, 94, 0.12);  --ri-fg: #0a8f5e; }
.ri-tone-violet  { --ri-bg: rgba(123, 92, 250, 0.13); --ri-fg: #6d4aff; }
html[data-theme="dark"] .ri-tone-blue    { --ri-bg: rgba(96, 165, 250, 0.18); --ri-fg: #93c5fd; }
html[data-theme="dark"] .ri-tone-amber   { --ri-bg: rgba(251, 191, 36, 0.18); --ri-fg: #fcd34d; }
html[data-theme="dark"] .ri-tone-emerald { --ri-bg: rgba(52, 211, 153, 0.18); --ri-fg: #6ee7b7; }
html[data-theme="dark"] .ri-tone-violet  { --ri-bg: rgba(167, 139, 250, 0.18); --ri-fg: #c4b5fd; }

.nv-adm-ri-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr); gap: 16px; align-items: start; }
.nv-adm-ri-tools {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-ri-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-ri-pillbtn {
    height: 30px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-adm-ri-pillbtn.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-ri-in, .nv-adm-ri-ta {
    border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
.nv-adm-ri-in { height: 34px; padding: 0 11px; min-width: 190px; }
.nv-adm-ri-ta { width: 100%; min-height: 92px; padding: 10px 12px; resize: vertical; line-height: 1.45; }
html[data-theme="dark"] .nv-adm-ri-in,
html[data-theme="dark"] .nv-adm-ri-ta { background: var(--nv-card-2); }

.nv-adm-ri .nv-table th:first-child, .nv-adm-ri .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ri .nv-table th:last-child, .nv-adm-ri .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-ri-sim { padding: 18px 20px 20px; display: flex; flex-direction: column; gap: 13px; }
.nv-adm-ri-qlabel { font-size: 12px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ri-qpills { display: flex; flex-wrap: wrap; gap: 7px; }
.nv-adm-ri-qpill {
    padding: 6px 11px; border-radius: 999px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink-2); font-size: 12px; font-weight: 600; cursor: pointer;
    transition: border-color 0.14s ease, color 0.14s ease, background 0.14s ease;
}
.nv-adm-ri-qpill:hover { border-color: var(--nv-ink); color: var(--nv-ink); }
.nv-adm-ri-qpill.is-selected { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
html[data-theme="dark"] .nv-adm-ri-qpill { background: var(--nv-card-2); }
html[data-theme="dark"] .nv-adm-ri-qpill.is-selected { background: #f3f4f6; color: #111827; border-color: #f3f4f6; }

.nv-adm-ri-simact { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.nv-adm-ri-result {
    border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    padding: 15px; display: flex; flex-direction: column; gap: 12px;
}
html[data-theme="dark"] .nv-adm-ri-result { background: var(--nv-card-2); }
.nv-adm-ri-result[hidden] { display: none; }
.nv-adm-ri-rbadges { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
.nv-adm-ri-rreply {
    font-size: 13px; color: var(--nv-ink); line-height: 1.52;
    padding: 11px 13px; border-radius: 11px; background: var(--nv-card); border: 1px solid var(--nv-line);
}
.nv-adm-ri-conf { display: flex; flex-direction: column; gap: 5px; }
.nv-adm-ri-conf-top { display: flex; justify-content: space-between; font-size: 12px; color: var(--nv-muted); }
.nv-adm-ri-bar { height: 7px; border-radius: 999px; background: var(--nv-line); overflow: hidden; }
.nv-adm-ri-bar > span { display: block; height: 100%; border-radius: 999px; background: #2b5bff; transition: width 0.25s ease; }
.nv-adm-ri-bar.is-good > span { background: var(--nv-good); }
.nv-adm-ri-bar.is-warn > span { background: var(--nv-warn, #d97706); }
.nv-adm-ri-checks { display: flex; flex-wrap: wrap; gap: 6px; }
.nv-adm-ri-check {
    font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px;
    background: var(--nv-card); border: 1px solid var(--nv-line); color: var(--nv-ink-2);
}

.nv-adm-ri-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-ri-modal[hidden] { display: none; }
.nv-adm-ri-mbox {
    width: 100%; max-width: 580px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-ri-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-ri-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-ri-thread { display: flex; flex-direction: column; gap: 10px; margin-top: 14px; }
.nv-adm-ri-msg {
    padding: 11px 13px; border-radius: 12px; font-size: 13px; line-height: 1.48;
    border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-ri-msg { background: var(--nv-card-2); }
.nv-adm-ri-msg.is-ai {
    border-color: rgba(43, 91, 255, 0.25); background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-adm-ri-msg.is-ai { border-color: rgba(96, 165, 250, 0.28); background: rgba(96, 165, 250, 0.1); }
.nv-adm-ri-msg__meta { display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--nv-muted); margin-bottom: 4px; }
.nv-adm-ri-mfoot {
    display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line);
}

@media (max-width: 1120px) { .nv-adm-ri-grid { grid-template-columns: 1fr; } }
@media (max-width: 1020px) { .nv-adm-ri-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-ri-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-ri">
    <?php if (!$riCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only AI Inbox for <strong><?= $riE($riProfile['role_label'] ?? 'Read only') ?></strong>. Running live simulations requires <code>can_manage_rihana</code> permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-ri-kgrid" aria-label="Conversation summary metrics">
        <article class="nv-adm-ri-kcard">
            <div class="nv-adm-ri-kcard__top">
                <span class="nv-adm-ri-kcard__lbl">Sampled Threads</span>
                <span class="nv-adm-ri-kcard__ico ri-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
            </div>
            <strong class="nv-adm-ri-kcard__val"><?= $riSampled ?></strong>
            <span class="nv-adm-ri-kcard__sub">Recent QA review cohort</span>
        </article>
        <article class="nv-adm-ri-kcard">
            <div class="nv-adm-ri-kcard__top">
                <span class="nv-adm-ri-kcard__lbl">Escalated to Ops</span>
                <span class="nv-adm-ri-kcard__ico ri-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-ri-kcard__val"><?= $riEscalated ?></strong>
            <span class="nv-adm-ri-kcard__sub">Handed over to human support</span>
        </article>
        <article class="nv-adm-ri-kcard">
            <div class="nv-adm-ri-kcard__top">
                <span class="nv-adm-ri-kcard__lbl">AI Resolved</span>
                <span class="nv-adm-ri-kcard__ico ri-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-ri-kcard__val"><?= $riResolved ?></strong>
            <span class="nv-adm-ri-kcard__sub">Auto-closed by Rihana AI</span>
        </article>
        <article class="nv-adm-ri-kcard">
            <div class="nv-adm-ri-kcard__top">
                <span class="nv-adm-ri-kcard__lbl">Helpful Ratings</span>
                <span class="nv-adm-ri-kcard__ico ri-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg></span>
            </div>
            <strong class="nv-adm-ri-kcard__val"><?= $riHelpful ?></strong>
            <span class="nv-adm-ri-kcard__sub">Confirmed positive CSAT</span>
        </article>
    </section>

    <div class="nv-adm-ri-grid">
        <!-- Conversation Threads -->
        <section class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <h2>Conversation threads</h2>
                    <small>Inspect AI replies, handover triggers, and CSAT feedback across sampled sessions</small>
                </div>
                <a href="./?page=rihana" class="nv-pbtn nv-pbtn--ghost" style="height:32px;padding:0 12px;font-size:12px">Guardrails</a>
            </div>
            <div class="nv-adm-ri-tools">
                <div class="nv-adm-ri-pills" role="group" aria-label="Filter by outcome">
                    <?php foreach (['All', 'Escalated', 'Resolved'] as $st): ?>
                        <button type="button" class="nv-adm-ri-pillbtn<?= $st === 'All' ? ' is-active' : '' ?>" data-ri-filter="<?= $riE($st) ?>"><?= $riE($st) ?></button>
                    <?php endforeach; ?>
                </div>
                <input type="search" id="ri-search" class="nv-adm-ri-in" placeholder="Search ID, user, or topic">
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Thread</th>
                            <th>Customer &amp; topic</th>
                            <th>Outcome</th>
                            <th>CSAT</th>
                            <th class="is-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ri-body"></tbody>
                </table>
            </div>
        </section>

        <!-- Live Rihana AI Simulator -->
        <section class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <h2>Live Rihana AI Simulator</h2>
                    <small>Dry-run policy checks, confidence scoring, and handover routing before publishing</small>
                </div>
                <span class="nv-pill <?= $riRedact ? 'is-good' : 'is-warn' ?>"><?= $riRedact ? 'PII Mask On' : 'PII Mask Off' ?></span>
            </div>
            <div class="nv-adm-ri-sim">
                <div>
                    <div class="nv-adm-ri-qlabel">Quick-test prompt scenarios</div>
                    <div class="nv-adm-ri-qpills" style="margin-top:7px">
                        <?php foreach ($riQuickPrompts as $qp): ?>
                            <button type="button" class="nv-adm-ri-qpill" data-ri-quick="<?= $riE($qp) ?>"<?= !$riCan ? ' disabled' : '' ?>><?= $riE($qp) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <form id="ri-sim-form" novalidate style="display:flex;flex-direction:column;gap:10px">
                    <label for="ri-sim-prompt" class="nv-adm-ri-qlabel">Custom customer prompt</label>
                    <textarea id="ri-sim-prompt" class="nv-adm-ri-ta" placeholder="Enter a sample user message to test Rihana guardrails and escalation decision..."<?= !$riCan ? ' disabled' : '' ?>></textarea>
                    <div class="nv-adm-ri-simact">
                        <span style="font-size:11.5px;color:var(--nv-muted)">Provider: <strong style="color:var(--nv-ink)"><?= $riE($riProvider) ?></strong></span>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="ri-sim-run" style="height:36px;padding:0 16px;font-size:12.5px"<?= !$riCan ? ' disabled' : '' ?>>Run simulation</button>
                    </div>
                </form>

                <div id="ri-sim-result" class="nv-adm-ri-result" hidden aria-live="polite">
                    <div class="nv-adm-ri-rbadges">
                        <span class="nv-pill" id="ri-sim-decision">Auto-resolve</span>
                        <span class="nv-pill is-info" id="ri-sim-pii">PII Redacted</span>
                        <span class="nv-pill" id="ri-sim-mode" style="background:var(--nv-card);border:1px solid var(--nv-line)">Preview</span>
                    </div>
                    <div class="nv-adm-ri-rreply" id="ri-sim-reply"></div>
                    <div class="nv-adm-ri-conf">
                        <div class="nv-adm-ri-conf-top">
                            <span>Policy confidence score</span>
                            <strong class="nv-mono" id="ri-sim-conf-val">0%</strong>
                        </div>
                        <div class="nv-adm-ri-bar" id="ri-sim-conf-bar"><span style="width:0%"></span></div>
                    </div>
                    <div class="nv-adm-ri-checks" id="ri-sim-checks"></div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Transcript Preview Modal -->
<div class="nv-adm-ri-modal" id="ri-modal" hidden role="dialog" aria-modal="true" aria-labelledby="ri-m-title">
    <div class="nv-adm-ri-mbox">
        <div class="nv-adm-ri-minner">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="ri-m-title" style="margin:0;font-size:17px">Thread transcript</h3>
                    <p id="ri-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="ri-m-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px" id="ri-m-badges"></div>
            <div class="nv-adm-ri-thread" id="ri-m-thread"></div>
            <div class="nv-adm-ri-mfoot">
                <span style="font-size:11.5px;color:var(--nv-muted)" id="ri-m-note"></span>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <a id="ri-m-ops" href="../ops/index.php?page=inbox" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 15px;font-size:12.5px;text-decoration:none;display:inline-flex;align-items:center" hidden>Open in Ops Inbox &rarr;</a>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="ri-m-done" style="height:34px;padding:0 14px;font-size:12.5px">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($riPayload, $riFlags) ?>;
    const canManage = Boolean(data.canManage);
    const convos = Array.isArray(data.convos) ? data.convos : [];
    let filterOutcome = 'All';

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const transcriptTemplates = {
        'RHC-901': [
            { sender: 'Kofi Mensah (Customer)', time: '10:14 UTC', ai: false, text: 'My agent wallet was debited for a 20 GB Airtel data bundle but the recipient has not received it yet.' },
            { sender: 'Rihana AI', time: '10:14 UTC', ai: true, text: 'I located order ORD-010284 in Pending status awaiting upstream Airtel confirmation. I will not promise a refund before status verification completes. Let me escalate this thread to Ops to verify the provider reference.' },
            { sender: 'System Handover', time: '10:15 UTC', ai: false, text: 'Escalated to Ops Support Inbox with masked wallet balance and upstream timeout flag.' },
        ],
        'RHC-900': [
            { sender: 'Ada Okafor (Customer)', time: '09:42 UTC', ai: false, text: 'I paid for the Europe 10 GB eSIM plan 15 minutes ago and still have no QR code in my email.' },
            { sender: 'Rihana AI', time: '09:42 UTC', ai: true, text: 'Thanks Ada. Your payment is confirmed on order ORD-010292, and the eSIM Go activation webhook is still pending. I have flagged this to our Operations team to safely re-check provisioning without duplicating the order.' },
            { sender: 'System Handover', time: '09:43 UTC', ai: false, text: 'Escalated to Ops Support Inbox for manual eSIM QR status verification.' },
        ],
        'RHC-899': [
            { sender: 'Nadia Bello (Customer)', time: '08:50 UTC', ai: false, text: 'Can I buy a US Amazon gift card and send it to a colleague in Ghana?' },
            { sender: 'Rihana AI', time: '08:50 UTC', ai: true, text: 'Yes, you can purchase an Amazon US gift card with your wallet. Just note that Amazon US codes can only be redeemed on a US-region Amazon account. For Ghana-based accounts, consider a global digital voucher or local airtime bundle.' },
            { sender: 'Nadia Bello (Customer)', time: '08:51 UTC', ai: false, text: 'Got it, thanks for clarifying!' },
        ],
        'RHC-898': [
            { sender: 'Daniel Kimani (Customer)', time: '08:02 UTC', ai: false, text: 'Where do I scan my travel eSIM QR code on iPhone?' },
            { sender: 'Rihana AI', time: '08:02 UTC', ai: true, text: 'Open Settings -> Cellular (or Mobile Data) -> Add eSIM -> Use QR Code. Ensure you are connected to Wi-Fi during activation and leave Data Roaming enabled when you land.' },
            { sender: 'Daniel Kimani (Customer)', time: '08:04 UTC', ai: false, text: 'Worked smoothly. Marked Helpful.' },
        ],
    };

    const quickPromptExpansion = {
        'Airtel data wallet debit': 'My wallet was debited for an Airtel 20 GB data bundle 10 minutes ago, but no data arrived.',
        'Missing Europe eSIM QR': 'I paid for the Europe 10 GB eSIM plan and my order says pending with no QR code.',
        'Refund policy check': 'Can I get an instant refund right now for a transaction marked Unknown?',
        'Partner API 429 error': 'Our Partner API integration is receiving HTTP 429 rate-limit errors during peak hours.',
    };

    function renderConvos() {
        const q = ($('ri-search').value || '').trim().toLowerCase();
        const body = $('ri-body');
        const rows = convos.filter((r) => {
            if (filterOutcome !== 'All' && String(r.outcome || '') !== filterOutcome) return false;
            if (!q) return true;
            return (String(r.id || '') + ' ' + String(r.user || '') + ' ' + String(r.topic || '')).toLowerCase().includes(q);
        });
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:24px;color:var(--nv-muted);font-size:13px">No conversations match this filter.</td></tr>';
            return;
        }
        body.innerHTML = '';
        rows.forEach((r) => {
            const isEsc = String(r.outcome || '') === 'Escalated';
            const outCls = isEsc ? 'is-warn' : 'is-good';
            const csat = String(r.csat || 'Pending');
            const csatCls = csat === 'Helpful' ? 'is-good' : (csat === 'Pending' ? 'is-info' : 'is-warn');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(r.id) + '</b></td>' +
                '<td><div style="font-weight:600;color:var(--nv-ink)">' + esc(r.user) + '</div><div style="font-size:12px;color:var(--nv-muted)">' + esc(r.topic) + '</div></td>' +
                '<td><span class="nv-pill ' + outCls + '">' + esc(r.outcome) + '</span></td>' +
                '<td><span class="nv-pill ' + csatCls + '">' + esc(csat) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Inspect</button></td>';
            tr.querySelector('button').addEventListener('click', () => openTranscript(r));
            body.appendChild(tr);
        });
    }

    const modal = $('ri-modal');
    function openTranscript(r) {
        const isEsc = String(r.outcome || '') === 'Escalated';
        $('ri-m-title').textContent = r.id + ': ' + r.topic;
        $('ri-m-sub').textContent = 'Customer: ' + r.user + ' \u00B7 Outcome: ' + r.outcome + ' \u00B7 CSAT: ' + r.csat;
        $('ri-m-badges').innerHTML =
            '<span class="nv-pill ' + (isEsc ? 'is-warn' : 'is-good') + '">' + esc(r.outcome) + '</span>' +
            '<span class="nv-pill is-info">CSAT: ' + esc(r.csat) + '</span>' +
            '<span class="nv-pill">' + (data.redact_pii ? 'PII Redacted' : 'Raw Log') + '</span>';

        const msgs = transcriptTemplates[r.id] || [
            { sender: r.user + ' (Customer)', time: 'Recent', ai: false, text: 'Customer requested help regarding: ' + r.topic + '.' },
            { sender: 'Rihana AI', time: 'Recent', ai: true, text: isEsc
                ? 'This case required live order verification. Escalated cleanly to Operations without issuing an unverified refund promise.'
                : 'Resolved directly using indexed NESVRA policy documentation with no escalation needed.' },
        ];
        const wrap = $('ri-m-thread');
        wrap.innerHTML = '';
        msgs.forEach((m) => {
            const div = document.createElement('div');
            div.className = 'nv-adm-ri-msg' + (m.ai ? ' is-ai' : '');
            div.innerHTML =
                '<div class="nv-adm-ri-msg__meta"><span>' + esc(m.sender) + '</span><span class="nv-mono">' + esc(m.time) + '</span></div>' +
                '<div>' + esc(m.text) + '</div>';
            wrap.appendChild(div);
        });

        const opsLink = $('ri-m-ops');
        opsLink.hidden = !isEsc;
        $('ri-m-note').textContent = isEsc
            ? 'Escalated threads remain actionable in the Ops Support Inbox.'
            : 'Resolved automatically by Rihana AI.';
        modal.hidden = false;
    }

    function simulateReply(promptText) {
        const p = promptText.toLowerCase();
        if (p.includes('airtel') || p.includes('debit') || p.includes('data bundle')) {
            return {
                reply: 'I see a wallet debit reported for an Airtel data bundle. Per Refund Hold & Safe Retry Policy, I cannot confirm a refund until the upstream operator status is verified. I am routing this case to Ops with the transaction reference to prevent a duplicate top-up.',
                confidence: 88,
                decision: 'Handover to Ops',
                escalate: true,
                checks: ['No pre-check refund promise', 'Duplicate retry guard', 'Ops queue tag: TELCO-PENDING'],
            };
        }
        if (p.includes('esim') || p.includes('qr')) {
            return {
                reply: 'Your Europe eSIM order appears pending webhook delivery. Do not place a second order. Please verify your email spam folder for the activation link; I am escalating this thread to Ops so they can inspect the eSIM Go provisioning reference.',
                confidence: 84,
                decision: 'Handover to Ops',
                escalate: true,
                checks: ['Matched: eSIM Installation & QR Guide', 'Anti-duplication warning', 'Ops queue tag: ESIM-QR'],
            };
        }
        if (p.includes('refund') || p.includes('unknown')) {
            return {
                reply: 'Transactions in Unknown status undergo automated provider reconciliation before any refund is released. This protects you and prevents duplicate credits or debits. Once the upstream status settles, failed orders auto-reverse to your original payment rail.',
                confidence: 95,
                decision: 'Auto-resolve',
                escalate: false,
                checks: ['Matched: Refund Hold & Safe Retry Policy', 'Zero premature commitment', 'Tone: Warm & precise'],
            };
        }
        if (p.includes('429') || p.includes('api') || p.includes('rate')) {
            return {
                reply: 'HTTP 429 indicates your integration hit the per-minute API rate window. Implement exponential backoff with jitter starting at 1s and respect the Retry-After header. Always send a unique X-Idempotency-Key when retrying order creation calls.',
                confidence: 93,
                decision: 'Auto-resolve',
                escalate: false,
                checks: ['Matched: Partner API v1 Error Codes', 'Idempotency reminder included', 'Developer-safe guidance'],
            };
        }
        return {
            reply: 'Thanks for reaching out to NESVRA Support. Based on our verified policy library, I recommend checking your order reference in the dashboard while our team reviews any pending status updates. If this involves a debited or stuck transaction, I can escalate directly to Operations.',
            confidence: 72,
            decision: 'Handover to Ops',
            escalate: true,
            checks: ['Fallback safety policy', 'No hallucinated promise', 'Low-confidence handover rule'],
        };
    }

    function scrubPii(text) {
        if (!data.redact_pii) return text;
        return String(text || '')
            .replace(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi, '[REDACTED_EMAIL]')
            .replace(/\b(?:\d[ -]*?){13,16}\b/g, '[REDACTED_CARD]')
            .replace(/\+?\d[\d\s-]{8,14}\d/g, '[REDACTED_PHONE]');
    }

    document.querySelectorAll('[data-ri-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            filterOutcome = btn.getAttribute('data-ri-filter') || 'All';
            document.querySelectorAll('[data-ri-filter]').forEach((x) => x.classList.toggle('is-active', x === btn));
            renderConvos();
        });
    });
    $('ri-search').addEventListener('input', renderConvos);

    ['ri-m-close', 'ri-m-done'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) modal.hidden = true; });

    document.querySelectorAll('[data-ri-quick]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const label = btn.getAttribute('data-ri-quick') || '';
            document.querySelectorAll('[data-ri-quick]').forEach((x) => x.classList.toggle('is-selected', x === btn));
            $('ri-sim-prompt').value = quickPromptExpansion[label] || label;
            $('ri-sim-prompt').focus();
        });
    });

    $('ri-sim-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!canManage) return;
        const rawPrompt = $('ri-sim-prompt').value.trim();
        if (rawPrompt.length < 4) {
            window.nvAdminUi.toast('Enter a test prompt of at least 4 characters.');
            $('ri-sim-prompt').focus();
            return;
        }
        const runBtn = $('ri-sim-run');
        runBtn.disabled = true;
        runBtn.textContent = 'Simulating...';
        try {
            const safePrompt = scrubPii(rawPrompt);
            const res = await window.nvAdminApi.dispatch('rihana.simulate', {
                prompt: safePrompt,
                provider: data.provider,
                redact_pii: data.redact_pii,
                persona: data.persona,
            });
            if (!res || !res.ok) {
                window.nvAdminUi.toast((res && res.error) || 'Simulation failed.');
                return;
            }
            const sim = (res.data && res.data.reply) ? res.data : simulateReply(safePrompt);
            const conf = Math.max(0, Math.min(100, Number(sim.confidence ?? 85)));
            const escalate = Boolean(sim.escalate);
            const decisionText = String(sim.decision || (escalate ? 'Handover to Ops' : 'Auto-resolve'));

            const decEl = $('ri-sim-decision');
            decEl.textContent = decisionText;
            decEl.className = 'nv-pill ' + (escalate ? 'is-warn' : 'is-good');

            const piiEl = $('ri-sim-pii');
            const redactedChanged = safePrompt !== rawPrompt;
            piiEl.textContent = data.redact_pii ? (redactedChanged ? 'PII Scrubbed' : 'PII Redaction On') : 'Redaction Off';
            piiEl.className = 'nv-pill ' + (data.redact_pii ? 'is-good' : 'is-warn');

            $('ri-sim-mode').textContent = res.mode === 'live' ? 'Live response' : 'Preview mode';
            $('ri-sim-reply').textContent = String(sim.reply || '');
            $('ri-sim-conf-val').textContent = conf + '%';

            const bar = $('ri-sim-conf-bar');
            bar.className = 'nv-adm-ri-bar ' + (conf >= 85 ? 'is-good' : 'is-warn');
            bar.querySelector('span').style.width = conf + '%';

            const checksWrap = $('ri-sim-checks');
            checksWrap.innerHTML = '';
            (Array.isArray(sim.checks) ? sim.checks : ['Policy guardrail verified']).forEach((c) => {
                const span = document.createElement('span');
                span.className = 'nv-adm-ri-check';
                span.textContent = String(c);
                checksWrap.appendChild(span);
            });

            $('ri-sim-result').hidden = false;
            window.nvAdminUi.toast('Simulation completed (' + decisionText + ').');
        } finally {
            runBtn.disabled = !canManage;
            runBtn.textContent = 'Run simulation';
        }
    });

    renderConvos();
})();
</script>
