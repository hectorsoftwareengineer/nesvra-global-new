<?php

declare(strict_types=1);
/**
 * Developer Get Started Guide (app/developer/pages/get-started.php)
 * Default landing page until Production access is Approved.
 * Clean Tostra glossy hero + full-width Quickstart code card + 6-step list
 * (Step 1 opens the shared flagged Country & Settlement Currency modal).
 * Scoped under .nv-dgs-*. One primary action button.
 */

$dgsE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dgsChecklist      = nv_dev_get_checklist();
$dgsKeys           = nv_dev_get_keys();
$dgsCurrencies     = is_array($nvDevSupportedCurrencies ?? null) ? $nvDevSupportedCurrencies : [];
$dgsCurrency       = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$dgsCurrencyMeta   = $dgsCurrencies[$dgsCurrency] ?? ['code' => $dgsCurrency, 'symbol' => '$', 'name' => $dgsCurrency, 'country' => 'United States', 'country_code' => 'US', 'flag' => 'us', 'sandbox_balance' => 1000];
$dgsCurrencyConf   = !empty($nvDevCurrencyConfirmed);
$dgsContract       = is_array($nvDevContract ?? null) ? $nvDevContract : nv_developer_contract();
$dgsBaseUrl        = (string) ($dgsContract['base_urls']['sandbox'] ?? 'https://sandbox.api.nesvra.com/v1');

$dgsTestKeyPrefix = 'nv_test_your_key';
foreach ($dgsKeys as $k) {
    if (strcasecmp((string) ($k['status'] ?? ''), 'Revoked') !== 0) {
        $dgsTestKeyPrefix = (string) ($k['prefix'] ?? $dgsTestKeyPrefix);
        break;
    }
}

$dgsCountryCode = (string) ($dgsCurrencyMeta['country_code'] ?? 'NG');
if ($dgsCountryCode === 'EU') $dgsCountryCode = 'DE';
$dgsSampleAmount = ($dgsCurrency === 'NGN') ? 5000 : (($dgsCurrency === 'KES') ? 1000 : 25);

$dgsDoneInitial  = count(array_filter($dgsChecklist, static fn(array $c): bool => !empty($c['done'])));
$dgsTotalInitial = count($dgsChecklist);
$dgsPctInitial   = $dgsTotalInitial > 0 ? (int) round(($dgsDoneInitial / $dgsTotalInitial) * 100) : 0;

$dgsJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dgsBootJson = json_encode([
    'checklist'   => $dgsChecklist,
    'baseUrl'     => $dgsBaseUrl,
    'keyPrefix'   => $dgsTestKeyPrefix,
    'currency'    => $dgsCurrency,
    'countryCode' => $dgsCountryCode,
    'amount'      => $dgsSampleAmount,
], $dgsJsonFlags) ?: '{}';
?>
<style>
.nv-dgs { display: flex; flex-direction: column; gap: 18px; }
.nv-dgs-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dgs-title { margin: 0; font-size: clamp(22px, 2.5vw, 28px); font-weight: 700; letter-spacing: -0.02em; color: #fff; }
.nv-dgs-sub { margin: 6px 0 0; font-size: 14px; line-height: 1.5; color: rgba(255,255,255,.88); max-width: 640px; }
.nv-dgs-bar { height: 8px; border-radius: 999px; background: rgba(255,255,255,.22); overflow: hidden; }
.nv-dgs-bar > span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #ffb347 0%, #ff8a00 100%); transition: width .25s ease; }
.nv-dgs-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 18px; padding: 20px; }
.nv-dgs-card__head { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
.nv-dgs-card__title { margin: 0; font-size: 16px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dgs-card__sub { margin: 4px 0 0; font-size: 13px; line-height: 1.5; color: var(--nv-muted, #626670); }
.nv-dgs-credgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
@media (max-width: 720px) { .nv-dgs-credgrid { grid-template-columns: 1fr; } }
.nv-dgs-credrow { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 11px 14px; border-radius: 12px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); }
.nv-dgs-credmeta { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-dgs-credmeta span { font-size: 11px; font-weight: 700; color: var(--nv-muted, #626670); text-transform: uppercase; letter-spacing: 0.04em; }
.nv-dgs-credmeta code { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12.5px; font-weight: 600; color: var(--nv-ink, #111318); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.nv-dgs-langs { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-dgs-langbtn { height: 28px; padding: 0 11px; border-radius: 999px; border: 1px solid rgba(255,255,255,.18); background: transparent; color: rgba(255,255,255,.72); font-size: 11.5px; font-weight: 600; cursor: pointer; }
.nv-dgs-langbtn.is-active { background: #FF8A00; border-color: #FF8A00; color: #fff; }
.nv-dgs-codecopy { height: 28px; padding: 0 11px; border-radius: 999px; border: 1px solid rgba(255,255,255,.22); background: rgba(255,255,255,.08); color: #fff; font-size: 11.5px; font-weight: 600; cursor: pointer; }
.nv-dgs-pre { margin: 0; padding: 16px; color: #f1f5f9; font-family: "Geist Mono", ui-monospace, monospace; font-size: 12.5px; line-height: 1.6; overflow-x: auto; white-space: pre; }
.nv-dgs-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 34px; padding: 0 14px; border-radius: 999px; border: 1px solid var(--nv-line-2, #d4d7de); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12.5px; font-weight: 600; text-decoration: none; cursor: pointer; white-space: nowrap; }
.nv-dgs-btn:hover { border-color: #2b5bff; color: #2b5bff; }
.nv-dgs-step { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 15px 0; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dgs-step:first-child { padding-top: 2px; }
.nv-dgs-step:last-child { border-bottom: 0; padding-bottom: 2px; }
.nv-dgs-step__left { display: flex; align-items: flex-start; gap: 12px; min-width: 0; }
.nv-dgs-num { width: 30px; height: 30px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; background: rgba(43,91,255,.1); color: #2b5bff; }
.nv-dgs-step.is-done .nv-dgs-num { background: rgba(16,185,129,.14); color: #047857; }
html[data-theme="dark"] .nv-dgs-step.is-done .nv-dgs-num { color: #6ee7b7; }
.nv-dgs-step__copy h3 { margin: 0; font-size: 14px; font-weight: 700; color: var(--nv-ink, #111318); display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-dgs-step__copy p { margin: 3px 0 3px; font-size: 13px; line-height: 1.45; color: var(--nv-muted, #626670); }
.nv-dgs-proof { font-size: 11.5px; font-weight: 600; color: var(--nv-muted, #626670); }
.nv-dgs-step__right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
.nv-dgs-pill { display: inline-flex; align-items: center; gap: 5px; height: 24px; padding: 0 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; background: var(--nv-surface, #f0f1f4); color: var(--nv-muted, #626670); }
.nv-dgs-pill--done { background: rgba(16,185,129,.14); color: #047857; }
html[data-theme="dark"] .nv-dgs-pill--done { color: #6ee7b7; }
.nv-dgs-toast { position: fixed; right: 20px; bottom: 20px; z-index: 100; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dgs-toast[hidden] { display: none; }
@media (max-width: 680px) { .nv-dgs-step { flex-direction: column; align-items: flex-start; } .nv-dgs-step__right { padding-left: 42px; } }
</style>

<div class="nv-dgs" data-dgs-root>
    <section class="nv-dev-glossy-frame" aria-label="Get started hero and setup progress">
        <div class="nv-dev-glossy-inner">
            <div class="nv-dgs-head">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px">
                        <span class="nv-dev-glass-pill">Start here · Sandbox integration</span>
                        <span class="nv-dev-glass-pill" id="nv-dgs-progress-text"><?= $dgsDoneInitial ?> of <?= $dgsTotalInitial ?> completed</span>
                    </div>
                    <h1 class="nv-dgs-title">Get started with the NESVRA API</h1>
                    <p class="nv-dgs-sub">
                        Follow this guided path from test key to live traffic. Every step completes automatically from real activity, never manual checkboxes.
                    </p>
                </div>
                <a href="index.php?page=console" class="nv-dgs-primary">
                    Open Test console
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
            <div style="margin-top:16px">
                <div class="nv-dgs-bar" role="progressbar" aria-valuemin="0" aria-valuemax="<?= $dgsTotalInitial ?>" aria-valuenow="<?= $dgsDoneInitial ?>" id="nv-dgs-progressbar">
                    <span id="nv-dgs-progress-fill" style="width:<?= $dgsPctInitial ?>%"></span>
                </div>
                <div style="margin-top:8px;font-size:12px;color:rgba(255,255,255,.82)">
                    Live mode unlocks automatically once Production access is approved.
                </div>
            </div>
        </div>
    </section>

    <!-- Six-Step Guided Integration List (Step 1 opens the shared flagged modal) -->
    <section class="nv-dgs-card" aria-labelledby="nv-dgs-steps-h">
        <div class="nv-dgs-card__head">
            <div>
                <h2 class="nv-dgs-card__title" id="nv-dgs-steps-h">Six steps to go live</h2>
                <p class="nv-dgs-card__sub">Each milestone ticks strictly from real activity in Test mode.</p>
            </div>
            <a href="index.php?page=docs" class="nv-dgs-btn">Read API docs</a>
        </div>

        <div>
            <?php foreach ($dgsChecklist as $item): ?>
                <?php
                $isDone = !empty($item['done']);
                $href = 'index.php?page=' . urlencode((string) ($item['page'] ?? 'get-started'));
                if (!empty($item['tab'])) $href .= '&tab=' . urlencode((string) $item['tab']);
                ?>
                <div class="nv-dgs-step<?= $isDone ? ' is-done' : '' ?>" data-dgs-step-id="<?= $dgsE($item['id']) ?>">
                    <div class="nv-dgs-step__left">
                        <span class="nv-dgs-num" data-dgs-num="<?= $dgsE($item['id']) ?>"><?= $isDone ? '&#10003;' : (int) ($item['step'] ?? 1) ?></span>
                        <div class="nv-dgs-step__copy">
                            <h3>
                                <?= $dgsE($item['title']) ?>
                                <?php if (($item['id'] ?? '') === 'step-currency'): ?>
                                    <span class="nv-dgs-pill">
                                        <span class="nv-dev-flag" style="width:14px;height:14px"><?= nv_dev_flag_svg((string) ($dgsCurrencyMeta['flag'] ?? 'us')) ?></span>
                                        <?= $dgsE($dgsCurrencyMeta['country']) ?> · <?= $dgsE($dgsCurrency) ?>
                                    </span>
                                <?php endif; ?>
                            </h3>
                            <p><?= $dgsE($item['sub']) ?></p>
                            <span class="nv-dgs-proof"><?= $dgsE($item['auto_trigger']) ?></span>
                        </div>
                    </div>
                    <div class="nv-dgs-step__right">
                        <span class="nv-dgs-pill<?= $isDone ? ' nv-dgs-pill--done' : '' ?>" data-dgs-pill="<?= $dgsE($item['id']) ?>"><?= $isDone ? 'Completed' : 'Pending' ?></span>
                        <?php if (($item['id'] ?? '') === 'step-currency'): ?>
                            <button type="button" class="nv-dgs-btn" id="nv-dgs-open-cur">Choose currency</button>
                        <?php elseif (($item['id'] ?? '') === 'step-key'): ?>
                            <button type="button" class="nv-dgs-btn" data-dgs-copy-key>Copy test key</button>
                        <?php else: ?>
                            <a href="<?= $dgsE($href) ?>" class="nv-dgs-btn"><?= $dgsE($item['cta']) ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Full-Width Sandbox Credentials & Copyable Quickstart -->
    <section class="nv-dgs-card" aria-labelledby="nv-dgs-code-h">
        <div class="nv-dgs-card__head">
            <div>
                <h2 class="nv-dgs-card__title" id="nv-dgs-code-h">Quickstart credentials &amp; first request</h2>
                <p class="nv-dgs-card__sub">Store secret keys on your backend server only. Examples target your active <strong><?= $dgsE($dgsCurrency) ?></strong> settlement currency.</p>
            </div>
        </div>

        <div class="nv-dgs-credgrid">
            <div class="nv-dgs-credrow">
                <div class="nv-dgs-credmeta">
                    <span>Sandbox base URL</span>
                    <code><?= $dgsE($dgsBaseUrl) ?></code>
                </div>
                <button type="button" class="nv-dgs-btn" data-dgs-copy-url>Copy URL</button>
            </div>
            <div class="nv-dgs-credrow">
                <div class="nv-dgs-credmeta">
                    <span>Sandbox secret key</span>
                    <code><?= $dgsE($dgsTestKeyPrefix) ?></code>
                </div>
                <button type="button" class="nv-dgs-btn" data-dgs-copy-key>Copy key</button>
            </div>
        </div>

        <div class="nv-dev-codewrap">
            <div class="nv-dev-codehead" style="flex-wrap:wrap;gap:8px">
                <div style="display:flex;align-items:center;gap:12px">
                    <span class="nv-dev-codedots" aria-hidden="true">
                        <i style="background:#ff5f57"></i><i style="background:#febc2e"></i><i style="background:#28c840"></i>
                    </span>
                    <div class="nv-dgs-langs" role="tablist" aria-label="Code language">
                        <button type="button" class="nv-dgs-langbtn is-active" data-dgs-lang="curl" role="tab" aria-selected="true">cURL</button>
                        <button type="button" class="nv-dgs-langbtn" data-dgs-lang="node" role="tab" aria-selected="false">Node.js</button>
                        <button type="button" class="nv-dgs-langbtn" data-dgs-lang="php" role="tab" aria-selected="false">PHP</button>
                        <button type="button" class="nv-dgs-langbtn" data-dgs-lang="python" role="tab" aria-selected="false">Python</button>
                    </div>
                </div>
                <button type="button" class="nv-dgs-codecopy" id="nv-dgs-copy-snippet">Copy code</button>
            </div>
            <pre class="nv-dgs-pre" id="nv-dgs-snippet"></pre>
        </div>
    </section>
</div>

<div class="nv-dgs-toast" id="nv-dgs-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $dgsBootJson ?>;
    const PROGRESS_KEY = 'nv_dev_progress_v1';
    let activeLang = 'curl';
    const toast = document.getElementById('nv-dgs-toast');
    let toastT = null;

    function showToast(msg) {
        toast.textContent = msg;
        toast.hidden = false;
        if (toastT) clearTimeout(toastT);
        toastT = setTimeout(() => { toast.hidden = true; }, 2600);
    }
    function readProgress() {
        const map = {};
        (BOOT.checklist || []).forEach((item) => { if (item && item.id) map[item.id] = Boolean(item.done); });
        try {
            const saved = JSON.parse(sessionStorage.getItem(PROGRESS_KEY) || '{}');
            if (saved && typeof saved === 'object') Object.keys(saved).forEach((k) => { if (saved[k]) map[k] = true; });
        } catch (e) {}
        return map;
    }
    function markStep(stepId) {
        if (window.nvDevEnvBar && typeof window.nvDevEnvBar.markProgress === 'function') window.nvDevEnvBar.markProgress(stepId);
        renderProgress();
    }
    function renderProgress() {
        const map = readProgress();
        const items = BOOT.checklist || [];
        let done = 0;
        items.forEach((item) => {
            const isDone = Boolean(map[item.id]);
            if (isDone) done++;
            const row = document.querySelector(`[data-dgs-step-id="${item.id}"]`);
            const num = document.querySelector(`[data-dgs-num="${item.id}"]`);
            const pill = document.querySelector(`[data-dgs-pill="${item.id}"]`);
            if (row) row.classList.toggle('is-done', isDone);
            if (num) num.innerHTML = isDone ? '&#10003;' : String(item.step || '');
            if (pill) { pill.textContent = isDone ? 'Completed' : 'Pending'; pill.classList.toggle('nv-dgs-pill--done', isDone); }
        });
        const total = items.length;
        const pct = total > 0 ? Math.round((done / total) * 100) : 0;
        document.getElementById('nv-dgs-progress-text').textContent = `${done} of ${total} completed`;
        document.getElementById('nv-dgs-progress-fill').style.width = `${pct}%`;
        document.getElementById('nv-dgs-progressbar').setAttribute('aria-valuenow', String(done));
    }
    function buildSnippet(lang) {
        const base = BOOT.baseUrl, key = BOOT.keyPrefix, country = BOOT.countryCode, cur = BOOT.currency, amt = BOOT.amount;
        if (lang === 'node') return `const res = await fetch("${base}/orders", {\n  method: "POST",\n  headers: {\n    Authorization: "Bearer ${key}",\n    "Content-Type": "application/json",\n    "Idempotency-Key": crypto.randomUUID()\n  },\n  body: JSON.stringify({ sku: "GC-AMZ-050", amount: ${amt}, currency: "${cur}", recipient: "buyer@example.com" })\n});\nconsole.log(await res.json());`;
        if (lang === 'php') return `<?php\n$ch = curl_init("${base}/orders");\ncurl_setopt_array($ch, [\n  CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true,\n  CURLOPT_HTTPHEADER => ["Authorization: Bearer ${key}", "Content-Type: application/json", "Idempotency-Key: " . uniqid("idem_", true)],\n  CURLOPT_POSTFIELDS => json_encode(["sku" => "GC-AMZ-050", "amount" => ${amt}, "currency" => "${cur}", "recipient" => "buyer@example.com"]),\n]);\necho curl_exec($ch);`;
        if (lang === 'python') return `import uuid, requests\n\nres = requests.post("${base}/orders",\n    headers={"Authorization": "Bearer ${key}", "Idempotency-Key": str(uuid.uuid4())},\n    json={"sku": "GC-AMZ-050", "amount": ${amt}, "currency": "${cur}", "recipient": "buyer@example.com"})\nprint(res.json())`;
        return `curl "${base}/catalogue/products?country=${country}" -H "Authorization: Bearer ${key}"\n\ncurl -X POST "${base}/orders" \\\n  -H "Authorization: Bearer ${key}" \\\n  -H "Content-Type: application/json" \\\n  -H "Idempotency-Key: idem_$(date +%s)" \\\n  -d '{"sku":"GC-AMZ-050","amount":${amt},"currency":"${cur}","recipient":"buyer@example.com"}'`;
    }
    function renderSnippet() { document.getElementById('nv-dgs-snippet').textContent = buildSnippet(activeLang); }
    async function copyText(text, msg) {
        try { await navigator.clipboard.writeText(text); } catch (e) {}
        showToast(msg);
    }

    document.querySelectorAll('[data-dgs-lang]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeLang = btn.getAttribute('data-dgs-lang') || 'curl';
            document.querySelectorAll('[data-dgs-lang]').forEach((b) => { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-selected', b === btn ? 'true' : 'false'); });
            renderSnippet();
        });
    });
    document.querySelectorAll('[data-dgs-copy-url]').forEach((b) => b.addEventListener('click', () => copyText(BOOT.baseUrl, 'Sandbox URL copied.')));
    document.querySelectorAll('[data-dgs-copy-key]').forEach((b) => b.addEventListener('click', async () => { await copyText(BOOT.keyPrefix, 'Sandbox key copied. Step 2 completed.'); markStep('step-key'); }));
    document.getElementById('nv-dgs-copy-snippet').addEventListener('click', () => copyText(buildSnippet(activeLang), 'Code snippet copied.'));
    const curOpenBtn = document.getElementById('nv-dgs-open-cur');
    if (curOpenBtn) curOpenBtn.addEventListener('click', () => { if (window.nvDevEnvBar && window.nvDevEnvBar.openCurrencyModal) window.nvDevEnvBar.openCurrencyModal(); });

    window.addEventListener('nv:dev:progress', renderProgress);
    renderSnippet();
    renderProgress();
})();
</script>
