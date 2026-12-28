<?php

declare(strict_types=1);
/**
 * Admin Rihana AI Centre (app/admin/pages/rihana.php)
 * RBAC: can_manage_rihana
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_rihana().
 */
$rhE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rhProfile = nv_adm_get_profile();
$rhCan     = !empty($rhProfile['permissions']['can_manage_rihana']);
$rhData    = nv_adm_get_rihana();

$rhKpis      = is_array($rhData['kpis'] ?? null) ? $rhData['kpis'] : [];
$rhConvos7d  = (int) ($rhKpis['convos_7d'] ?? 0);
$rhResolved  = (int) ($rhKpis['resolved_pct'] ?? 0);
$rhHandover  = (int) ($rhKpis['handover_pct'] ?? 0);
$rhHelpful   = (int) ($rhKpis['helpful_pct'] ?? 0);

$rhPersona   = (string) ($rhData['persona'] ?? '');
$rhProvider  = (string) ($rhData['provider'] ?? 'Google Gemini (Server-managed key)');
$rhRetention = (int) ($rhData['retention_days'] ?? 180);
$rhRedact    = !empty($rhData['redact_pii']);
$rhKnowledge = is_array($rhData['knowledge'] ?? null) ? array_values($rhData['knowledge']) : [];

$rhProviders = [
    'Google Gemini (Server-managed key)',
    'OpenAI GPT-4o (Enterprise ZDR)',
    'Anthropic Claude 3.5 Sonnet (Bedrock)',
    'Self-hosted Llama 3.3 (EU VPC)',
];
if ($rhProvider !== '' && !in_array($rhProvider, $rhProviders, true)) {
    array_unshift($rhProviders, $rhProvider);
}

$rhTotalChunks = 0;
foreach ($rhKnowledge as $kRow) {
    $rhTotalChunks += (int) ($kRow['chunks'] ?? 0);
}

$rhPayload = [
    'canManage'      => $rhCan,
    'roleLabel'      => (string) ($rhProfile['role_label'] ?? 'Read only'),
    'persona'        => $rhPersona,
    'provider'       => $rhProvider,
    'retention_days' => $rhRetention,
    'redact_pii'     => $rhRedact,
    'knowledge'      => $rhKnowledge,
];
$rhFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rh { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rh button[disabled],
.nv-adm-rh input[disabled],
.nv-adm-rh select[disabled],
.nv-adm-rh textarea[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.1);
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }

.nv-adm-rh-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rh-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-rh-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-rh-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rh-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rh-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rh-bg); color: var(--rh-fg);
}
.nv-adm-rh-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-rh-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-rh-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.rh-tone-blue    { --rh-bg: rgba(43, 91, 255, 0.12);  --rh-fg: #2b5bff; }
.rh-tone-emerald { --rh-bg: rgba(10, 143, 94, 0.12);  --rh-fg: #0a8f5e; }
.rh-tone-amber   { --rh-bg: rgba(245, 158, 11, 0.14); --rh-fg: #b45309; }
.rh-tone-violet  { --rh-bg: rgba(123, 92, 250, 0.13); --rh-fg: #6d4aff; }
html[data-theme="dark"] .rh-tone-blue    { --rh-bg: rgba(96, 165, 250, 0.18); --rh-fg: #93c5fd; }
html[data-theme="dark"] .rh-tone-emerald { --rh-bg: rgba(52, 211, 153, 0.18); --rh-fg: #6ee7b7; }
html[data-theme="dark"] .rh-tone-amber   { --rh-bg: rgba(251, 191, 36, 0.18); --rh-fg: #fcd34d; }
html[data-theme="dark"] .rh-tone-violet  { --rh-bg: rgba(167, 139, 250, 0.18); --rh-fg: #c4b5fd; }

.nv-adm-rh-layout { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 16px; align-items: start; }
.nv-adm-rh-form { display: flex; flex-direction: column; gap: 14px; padding: 18px 20px 20px; }
.nv-adm-rh-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-rh-row2 { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.65fr); gap: 12px; }
.nv-adm-rh-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-rh-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-rh-in, .nv-adm-rh-sel, .nv-adm-rh-ta {
    width: 100%; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
.nv-adm-rh-in, .nv-adm-rh-sel { height: 39px; padding: 0 12px; }
.nv-adm-rh-ta { min-height: 98px; padding: 10px 12px; resize: vertical; line-height: 1.45; }
html[data-theme="dark"] .nv-adm-rh-in,
html[data-theme="dark"] .nv-adm-rh-sel,
html[data-theme="dark"] .nv-adm-rh-ta { background: var(--nv-card-2); }

.nv-adm-rh-trow {
    display: flex; align-items: center; justify-content: space-between; gap: 14px;
    padding: 13px 15px; border-radius: 14px; border: 1px solid var(--nv-line);
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-rh-trow { background: var(--nv-card-2); }
.nv-adm-rh-switch { position: relative; display: inline-flex; width: 46px; height: 26px; flex: 0 0 46px; cursor: pointer; }
.nv-adm-rh-switch input { opacity: 0; width: 0; height: 0; }
.nv-adm-rh-slider {
    position: absolute; inset: 0; border-radius: 999px; background: var(--nv-line-2);
    transition: background 0.18s ease;
}
.nv-adm-rh-slider::before {
    content: ""; position: absolute; left: 3px; top: 3px; width: 20px; height: 20px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25); transition: transform 0.18s ease;
}
.nv-adm-rh-switch input:checked + .nv-adm-rh-slider { background: var(--nv-good); }
.nv-adm-rh-switch input:checked + .nv-adm-rh-slider::before { transform: translateX(20px); }
.nv-adm-rh-switch input:disabled + .nv-adm-rh-slider { opacity: 0.45; cursor: not-allowed; }

.nv-adm-rh-foot {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
.nv-adm-rh-posture { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

.nv-adm-rh .nv-table th:first-child, .nv-adm-rh .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rh .nv-table th:last-child, .nv-adm-rh .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rh-kbfoot {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-top: 1px solid var(--nv-line); font-size: 12px; color: var(--nv-muted);
}

.nv-adm-rh-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-rh-modal[hidden] { display: none; }
.nv-adm-rh-mbox {
    width: 100%; max-width: 500px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-rh-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-rh-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rh-mgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-rh-mgrid .is-full { grid-column: 1 / -1; }
.nv-adm-rh-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-rh-merr[hidden] { display: none; }
.nv-adm-rh-mfoot {
    display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px; padding-top: 14px;
    border-top: 1px solid var(--nv-line);
}

@media (max-width: 1080px) { .nv-adm-rh-layout { grid-template-columns: 1fr; } }
@media (max-width: 1020px) { .nv-adm-rh-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) {
    .nv-adm-rh-kgrid { grid-template-columns: 1fr; }
    .nv-adm-rh-row2, .nv-adm-rh-mgrid { grid-template-columns: 1fr; }
}
</style>

<div class="nv-adm-rh">
    <?php if (!$rhCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only Rihana AI Centre for <strong><?= $rhE($rhProfile['role_label'] ?? 'Read only') ?></strong>. Updating persona guardrails, provider routing, or indexing knowledge documents requires <code>can_manage_rihana</code> permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-rh-kgrid" aria-label="Rihana AI performance metrics">
        <article class="nv-adm-rh-kcard">
            <div class="nv-adm-rh-kcard__top">
                <span class="nv-adm-rh-kcard__lbl">7d Conversations</span>
                <span class="nv-adm-rh-kcard__ico rh-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
            </div>
            <strong class="nv-adm-rh-kcard__val"><?= number_format($rhConvos7d) ?></strong>
            <span class="nv-adm-rh-kcard__sub">Across web, mobile &amp; API support</span>
        </article>
        <article class="nv-adm-rh-kcard">
            <div class="nv-adm-rh-kcard__top">
                <span class="nv-adm-rh-kcard__lbl">AI Resolved %</span>
                <span class="nv-adm-rh-kcard__ico rh-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-rh-kcard__val"><?= $rhResolved ?>%</strong>
            <span class="nv-adm-rh-kcard__sub">Closed without agent intervention</span>
        </article>
        <article class="nv-adm-rh-kcard">
            <div class="nv-adm-rh-kcard__top">
                <span class="nv-adm-rh-kcard__lbl">Handover Rate %</span>
                <span class="nv-adm-rh-kcard__ico rh-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg></span>
            </div>
            <strong class="nv-adm-rh-kcard__val"><?= $rhHandover ?>%</strong>
            <span class="nv-adm-rh-kcard__sub">Escalated to Ops Support Inbox</span>
        </article>
        <article class="nv-adm-rh-kcard">
            <div class="nv-adm-rh-kcard__top">
                <span class="nv-adm-rh-kcard__lbl">Helpful CSAT %</span>
                <span class="nv-adm-rh-kcard__ico rh-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg></span>
            </div>
            <strong class="nv-adm-rh-kcard__val"><?= $rhHelpful ?>%</strong>
            <span class="nv-adm-rh-kcard__sub">Positive ratings on resolved threads</span>
        </article>
    </section>

    <div class="nv-adm-rh-layout">
        <!-- Persona & Guardrails -->
        <section class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <h2>Persona &amp; Guardrails</h2>
                    <small>System prompt tone, model provider, transcript retention, and PII scrubbing</small>
                </div>
                <span class="nv-pill <?= $rhRedact ? 'is-good' : 'is-warn' ?>" id="rh-pii-badge"><?= $rhRedact ? 'PII Redaction On' : 'PII Redaction Off' ?></span>
            </div>
            <form id="rh-config-form" class="nv-adm-rh-form" novalidate>
                <div class="nv-adm-rh-field">
                    <label class="nv-adm-rh-lbl" for="rh-persona">System persona &amp; safety policy</label>
                    <textarea id="rh-persona" name="persona" class="nv-adm-rh-ta" maxlength="1000" placeholder="Define Rihana tone, escalation guardrails, and refusal rules."<?= !$rhCan ? ' disabled' : '' ?>><?= $rhE($rhPersona) ?></textarea>
                    <span class="nv-adm-rh-help">Injected on every turn before retrieval-augmented policy context. Keep refund commitments strictly gated on verified order status.</span>
                </div>

                <div class="nv-adm-rh-row2">
                    <div class="nv-adm-rh-field">
                        <label class="nv-adm-rh-lbl" for="rh-provider">AI model provider</label>
                        <select id="rh-provider" name="provider" class="nv-adm-rh-sel"<?= !$rhCan ? ' disabled' : '' ?>>
                            <?php foreach ($rhProviders as $prov): ?>
                                <option value="<?= $rhE($prov) ?>"<?= $rhProvider === $prov ? ' selected' : '' ?>><?= $rhE($prov) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="nv-adm-rh-field">
                        <label class="nv-adm-rh-lbl" for="rh-retention">Retention (days)</label>
                        <input id="rh-retention" name="retention_days" type="number" min="7" max="730" class="nv-adm-rh-in nv-mono" value="<?= $rhRetention ?>"<?= !$rhCan ? ' disabled' : '' ?>>
                    </div>
                </div>

                <div class="nv-adm-rh-trow">
                    <div>
                        <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)">Redact PII before inference</div>
                        <div class="nv-adm-rh-help">Masks emails, card PANs, phone numbers, and government IDs prior to LLM dispatch.</div>
                    </div>
                    <label class="nv-adm-rh-switch" aria-label="Toggle PII redaction">
                        <input type="checkbox" id="rh-redact-pii" name="redact_pii"<?= $rhRedact ? ' checked' : '' ?><?= !$rhCan ? ' disabled' : '' ?>>
                        <span class="nv-adm-rh-slider"></span>
                    </label>
                </div>

                <div class="nv-adm-rh-foot">
                    <div class="nv-adm-rh-posture">
                        <span class="nv-adm-rh-help" id="rh-retention-hint">Logs purge automatically after <strong class="nv-mono"><?= $rhRetention ?></strong> days.</span>
                    </div>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="rh-save-btn" style="height:36px;padding:0 18px"<?= !$rhCan ? ' disabled' : '' ?>>Save guardrails</button>
                </div>
            </form>
        </section>

        <!-- Knowledge Base -->
        <section class="nv-card nv-card--flush">
            <div class="nv-chead">
                <div>
                    <h2>Knowledge Base</h2>
                    <small>Retrieval-augmented policy documents indexed for Rihana answers</small>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="rh-index-open" style="height:34px;padding:0 14px;font-size:12.5px"<?= !$rhCan ? ' disabled' : '' ?>>+ Index document</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th class="is-right">Chunks</th>
                            <th class="is-right">Updated</th>
                        </tr>
                    </thead>
                    <tbody id="rh-kb-body"></tbody>
                </table>
            </div>
            <div class="nv-adm-rh-kbfoot">
                <span id="rh-kb-summary"><?= count($rhKnowledge) ?> indexed docs &middot; <?= number_format($rhTotalChunks) ?> semantic chunks</span>
                <a href="./?page=rihana-inbox" style="color:var(--nv-brand,#2b5bff);font-weight:600;text-decoration:none">Open Inbox &amp; Simulator &rarr;</a>
            </div>
        </section>
    </div>
</div>

<!-- Index Document Modal -->
<div class="nv-adm-rh-modal" id="rh-kb-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rh-kbm-title">
    <div class="nv-adm-rh-mbox">
        <div class="nv-adm-rh-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="rh-kbm-title" style="margin:0;font-size:17px">Index knowledge document</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Add a policy, FAQ, or API specification to Rihana retrieval memory.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rh-kbm-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="rh-kb-form" novalidate>
                <div class="nv-adm-rh-mgrid">
                    <div class="is-full">
                        <label class="nv-adm-rh-lbl" for="rh-kb-doc">Document title</label>
                        <input id="rh-kb-doc" class="nv-adm-rh-in" maxlength="120" required placeholder="e.g. Chargeback Evidence Checklist v2">
                    </div>
                    <div>
                        <label class="nv-adm-rh-lbl" for="rh-kb-chunks">Chunk count</label>
                        <input id="rh-kb-chunks" type="number" min="1" max="500" class="nv-adm-rh-in nv-mono" value="24" required>
                    </div>
                    <div>
                        <label class="nv-adm-rh-lbl" for="rh-kb-source">Document type</label>
                        <select id="rh-kb-source" class="nv-adm-rh-sel">
                            <option value="Policy Guide">Policy Guide</option>
                            <option value="API Spec">API Spec</option>
                            <option value="Help Article">Help Article</option>
                            <option value="FAQ">FAQ</option>
                        </select>
                    </div>
                    <div class="is-full">
                        <label class="nv-adm-rh-lbl" for="rh-kb-excerpt">Summary / key guardrail notes (optional)</label>
                        <textarea id="rh-kb-excerpt" class="nv-adm-rh-ta" style="min-height:74px" placeholder="Paste key clauses or operational guidance to embed."></textarea>
                    </div>
                </div>
                <p id="rh-kbm-err" class="nv-adm-rh-merr" role="alert" hidden></p>
                <div class="nv-adm-rh-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rh-kbm-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$rhCan ? ' disabled' : '' ?>>Index &amp; log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($rhPayload, $rhFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = {
        persona: String(data.persona || ''),
        provider: String(data.provider || ''),
        retention_days: Number(data.retention_days || 180),
        redact_pii: Boolean(data.redact_pii),
        knowledge: Array.isArray(data.knowledge) ? data.knowledge.slice() : [],
    };

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const todayIso = () => new Date().toISOString().slice(0, 10);

    function syncPosture() {
        const on = Boolean($('rh-redact-pii').checked);
        const badge = $('rh-pii-badge');
        badge.textContent = on ? 'PII Redaction On' : 'PII Redaction Off';
        badge.classList.toggle('is-good', on);
        badge.classList.toggle('is-warn', !on);
        const days = parseInt($('rh-retention').value || '180', 10) || 180;
        $('rh-retention-hint').innerHTML = 'Logs purge automatically after <strong class="nv-mono">' + days + '</strong> days.';
    }

    function renderKnowledge() {
        const body = $('rh-kb-body');
        if (!state.knowledge.length) {
            body.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:24px;color:var(--nv-muted);font-size:13px">No policy documents indexed yet.</td></tr>';
            $('rh-kb-summary').textContent = '0 indexed docs \u00B7 0 semantic chunks';
            return;
        }
        let totalChunks = 0;
        body.innerHTML = '';
        state.knowledge.forEach((row) => {
            const chunks = Number(row.chunks || 0);
            totalChunks += chunks;
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b style="color:var(--nv-ink)">' + esc(row.doc) + '</b></td>' +
                '<td class="is-right nv-mono"><span class="nv-pill is-info">' + chunks + ' chunks</span></td>' +
                '<td class="is-right nv-mono" style="color:var(--nv-muted)">' + esc(row.updated || '-') + '</td>';
            body.appendChild(tr);
        });
        $('rh-kb-summary').textContent = state.knowledge.length + ' indexed docs \u00B7 ' + totalChunks.toLocaleString('en-US') + ' semantic chunks';
    }

    $('rh-redact-pii').addEventListener('change', syncPosture);
    $('rh-retention').addEventListener('input', syncPosture);

    $('rh-config-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const persona = $('rh-persona').value.trim();
        const provider = $('rh-provider').value;
        const retentionDays = parseInt($('rh-retention').value || '180', 10);
        const redactPii = $('rh-redact-pii').checked;
        if (persona.length < 10) {
            window.nvAdminUi.toast('Enter a persona policy of at least 10 characters.');
            $('rh-persona').focus();
            return;
        }
        if (Number.isNaN(retentionDays) || retentionDays < 7 || retentionDays > 730) {
            window.nvAdminUi.toast('Retention must be between 7 and 730 days.');
            $('rh-retention').focus();
            return;
        }
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save Rihana AI persona & guardrails',
            desc: 'Provider: ' + provider + ' | Retention: ' + retentionDays + 'd | PII redaction: ' + (redactPii ? 'On' : 'Off') + '.',
            confirmLabel: 'Save & log',
            onConfirm: async (reason) => {
                const payload = {
                    section: 'persona_guardrails',
                    persona,
                    provider,
                    retention_days: retentionDays,
                    redact_pii: redactPii,
                    reason,
                };
                const res = await window.nvAdminApi.dispatch('rihana.save', payload);
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save Rihana settings.');
                    return false;
                }
                state.persona = persona;
                state.provider = provider;
                state.retention_days = retentionDays;
                state.redact_pii = redactPii;
                syncPosture();
                window.nvAdminUi.toast('Rihana persona & guardrails saved and audit-logged.');
                return true;
            },
        });
    });

    const modal = $('rh-kb-modal');
    function closeKbModal() { modal.hidden = true; }
    $('rh-index-open').addEventListener('click', () => {
        if (!canManage) return;
        $('rh-kb-doc').value = '';
        $('rh-kb-chunks').value = '24';
        $('rh-kb-excerpt').value = '';
        $('rh-kbm-err').hidden = true;
        modal.hidden = false;
        setTimeout(() => $('rh-kb-doc').focus(), 25);
    });
    ['rh-kbm-close', 'rh-kbm-cancel'].forEach((id) => $(id).addEventListener('click', closeKbModal));
    modal.addEventListener('click', (e) => { if (e.target === modal) closeKbModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeKbModal(); });

    $('rh-kb-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const doc = $('rh-kb-doc').value.trim();
        const chunks = parseInt($('rh-kb-chunks').value || '0', 10);
        const sourceType = $('rh-kb-source').value;
        const excerpt = $('rh-kb-excerpt').value.trim();
        const err = $('rh-kbm-err');
        if (doc.length < 4) {
            err.textContent = 'Enter a document title of at least 4 characters.';
            err.hidden = false;
            return;
        }
        if (Number.isNaN(chunks) || chunks < 1 || chunks > 500) {
            err.textContent = 'Chunk count must be between 1 and 500.';
            err.hidden = false;
            return;
        }
        err.hidden = true;
        closeKbModal();
        const updated = todayIso();
        window.nvAdminUi.openAuditReasonModal({
            title: 'Index document: ' + doc,
            desc: 'Adds ' + chunks + ' chunks (' + sourceType + ') to Rihana retrieval memory.',
            confirmLabel: 'Index & log',
            onConfirm: async (reason) => {
                const payload = {
                    section: 'knowledge_index',
                    doc,
                    chunks,
                    updated,
                    source_type: sourceType,
                    excerpt,
                    reason,
                };
                const res = await window.nvAdminApi.dispatch('rihana.save', payload);
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to index document.');
                    return false;
                }
                state.knowledge.push({ doc, chunks, updated });
                renderKnowledge();
                window.nvAdminUi.toast('Indexed "' + doc + '" (' + chunks + ' chunks) and audit-logged.');
                return true;
            },
        });
    });

    syncPosture();
    renderKnowledge();
})();
</script>
