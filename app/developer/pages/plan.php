<?php

declare(strict_types=1);
/**
 * Developer API Plan Page (app/developer/pages/plan.php)
 * Single job: API access subscription (quota, RPM, support). Separate from order funds wallet.
 * Sandbox Free until Production access is Approved. Downgrade warns what stops working.
 * Scoped under .nv-dpln-*. One primary action button.
 */

$dpE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dpPlans      = nv_dev_get_plans();
$dpIsApproved = !empty($nvDevIsLiveApproved);
$dpCurrency   = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$dpCurrencies = is_array($nvDevSupportedCurrencies ?? null) ? $nvDevSupportedCurrencies : [];
$dpMeta       = $dpCurrencies[$dpCurrency] ?? ['code' => $dpCurrency, 'symbol' => '$', 'rate' => 1.0, 'decimals' => 2];
$dpRate       = max(0.01, (float) ($dpMeta['rate'] ?? 1.0));
$dpDec        = (int) ($dpMeta['decimals'] ?? 2);

$dpCurrent = null;
foreach ($dpPlans as $p) {
    if (!empty($p['current'])) {
        $dpCurrent = $p;
        break;
    }
}
if (!$dpCurrent && !empty($dpPlans)) {
    $dpCurrent = $dpPlans[0];
}

$dpJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dpBootJson = json_encode([
    'plans'      => $dpPlans,
    'currentId'  => (string) ($dpCurrent['id'] ?? 'sandbox'),
    'isApproved' => $dpIsApproved,
    'currency'   => $dpCurrency,
    'symbol'     => (string) ($dpMeta['symbol'] ?? '$'),
    'rate'       => $dpRate,
    'decimals'   => $dpDec,
], $dpJsonFlags) ?: '{}';
?>
<style>
.nv-dpln { display: flex; flex-direction: column; gap: 18px; }
.nv-dpln-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dpln-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dpln-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); max-width: 640px; }
.nv-dpln-primary { display: inline-flex; align-items: center; height: 40px; padding: 0 18px; border-radius: 999px; border: 0; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; text-decoration: none; cursor: pointer; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dpln-banner { padding: 13px 16px; border-radius: 14px; border: 1px solid rgba(43,91,255,.25); background: rgba(43,91,255,.06); font-size: 13px; color: var(--nv-ink, #111318); line-height: 1.45; }
.nv-dpln-summary { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px 24px; padding: 16px 20px; border-radius: 16px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); }
.nv-dpln-sumstats { display: flex; flex-wrap: wrap; gap: 20px; }
.nv-dpln-sumstats div span { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--nv-muted, #626670); letter-spacing: 0.04em; }
.nv-dpln-sumstats div strong { display: block; margin-top: 2px; font-size: 15px; color: var(--nv-ink, #111318); }
.nv-dpln-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
@media (max-width: 1120px) { .nv-dpln-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 620px) { .nv-dpln-grid { grid-template-columns: 1fr; } }
.nv-dpln-card { display: flex; flex-direction: column; padding: 18px; border-radius: 16px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); }
.nv-dpln-card.is-current { border-color: #FF8A00; box-shadow: 0 0 0 1px rgba(255,138,0,.28); }
.nv-dpln-cardtop { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px; }
.nv-dpln-card h3 { margin: 0; font-size: 15.5px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dpln-badge { display: inline-flex; align-items: center; height: 22px; padding: 0 8px; border-radius: 999px; font-size: 10.5px; font-weight: 700; background: rgba(255,138,0,.14); color: #b45309; }
.nv-dpln-badge--cur { background: rgba(16,185,129,.14); color: #047857; }
html[data-theme="dark"] .nv-dpln-badge { color: #fdba74; }
html[data-theme="dark"] .nv-dpln-badge--cur { color: #6ee7b7; }
.nv-dpln-price { margin: 8px 0 2px; font-size: 26px; font-weight: 700; color: var(--nv-ink, #111318); font-variant-numeric: tabular-nums; }
.nv-dpln-price small { font-size: 12.5px; font-weight: 500; color: var(--nv-muted, #626670); }
.nv-dpln-ref { font-size: 11.5px; color: var(--nv-muted, #626670); min-height: 16px; }
.nv-dpln-tag { margin: 8px 0 12px; font-size: 12.5px; line-height: 1.45; color: var(--nv-muted, #626670); }
.nv-dpln-specs { font-size: 12px; color: var(--nv-ink, #111318); padding: 10px 0; border-top: 1px solid var(--nv-line, #e8e9ec); border-bottom: 1px solid var(--nv-line, #e8e9ec); margin-bottom: 12px; display: flex; flex-direction: column; gap: 4px; }
.nv-dpln-feats { list-style: none; margin: 0 0 16px; padding: 0; display: flex; flex-direction: column; gap: 6px; font-size: 12.5px; color: var(--nv-muted, #626670); flex: 1; }
.nv-dpln-btn { height: 36px; width: 100%; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 12.5px; font-weight: 700; cursor: pointer; }
.nv-dpln-btn:hover:not(:disabled) { border-color: var(--nv-ink, #111318); }
.nv-dpln-btn:disabled { opacity: .65; cursor: default; }
.nv-dpln-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.52); }
.nv-dpln-modal[hidden] { display: none; }
.nv-dpln-dialog { width: 100%; max-width: 460px; border-radius: 18px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); padding: 22px; }
.nv-dpln-dialog h2 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dpln-impacts { margin: 12px 0 14px; padding: 12px 14px; border-radius: 12px; background: rgba(239,68,68,.08); border: 1px solid rgba(239,68,68,.24); font-size: 12.5px; color: var(--nv-ink, #111318); }
.nv-dpln-impacts ul { margin: 6px 0 0; padding-left: 18px; }
.nv-dpln-toast { position: fixed; right: 20px; bottom: 20px; z-index: 100; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dpln-toast[hidden] { display: none; }
</style>

<div class="nv-dpln">
    <header class="nv-dpln-head">
        <div>
            <h1 class="nv-dpln-title">Plan</h1>
            <p class="nv-dpln-sub">
                API access subscription: request quota, rate limits, log retention, and SLA. Separate from your order funds on <a href="index.php?page=wallet" style="color:#2B5BFF;font-weight:600;text-decoration:none">Wallet</a>.
            </p>
        </div>
        <?php if (!$dpIsApproved): ?>
            <a href="index.php?page=production" class="nv-dpln-primary">Request production access</a>
        <?php else: ?>
            <a href="#nv-dpln-grid" class="nv-dpln-primary">Compare plans</a>
        <?php endif; ?>
    </header>

    <?php if (!$dpIsApproved): ?>
        <div class="nv-dpln-banner" role="note">
            <strong>Sandbox testing is free.</strong> Paid plans activate only once Production access is approved. Prices shown below are data-driven testing placeholders in <strong><?= $dpE($dpCurrency) ?></strong> and will sync automatically from the live billing server.
        </div>
    <?php endif; ?>

    <section class="nv-dpln-summary" aria-label="Active plan summary">
        <div>
            <span style="font-size:11.5px;font-weight:700;text-transform:uppercase;color:#FF8A00;letter-spacing:0.04em">Current plan</span>
            <h2 style="margin:2px 0 0;font-size:18px;font-weight:700;color:var(--nv-ink,#111318)" id="nv-dpln-cur-name"><?= $dpE($dpCurrent['name'] ?? 'Sandbox Free') ?></h2>
        </div>
        <div class="nv-dpln-sumstats">
            <div><span>Rate limit</span><strong id="nv-dpln-cur-rpm"><?= number_format((int) ($dpCurrent['rpm'] ?? 60)) ?> req/min</strong></div>
            <div><span>Monthly quota</span><strong id="nv-dpln-cur-quota"><?= number_format((int) ($dpCurrent['monthly_quota'] ?? 10000)) ?></strong></div>
            <div><span>Log retention</span><strong id="nv-dpln-cur-logs"><?= (int) ($dpCurrent['log_days'] ?? 7) ?> days</strong></div>
            <div><span>SLA</span><strong id="nv-dpln-cur-sla"><?= $dpE($dpCurrent['sla'] ?? 'Community docs') ?></strong></div>
        </div>
    </section>

    <section class="nv-dpln-grid" id="nv-dpln-grid" aria-label="API plan comparison">
        <?php foreach ($dpPlans as $p): ?>
            <?php
            $localPrice = round(((float) ($p['price_usd'] ?? 0.0)) * $dpRate, $dpDec);
            $isCur = !empty($p['current']);
            ?>
            <article class="nv-dpln-card<?= $isCur ? ' is-current' : '' ?>" data-dpln-card="<?= $dpE($p['id']) ?>">
                <div class="nv-dpln-cardtop">
                    <h3><?= $dpE($p['name']) ?></h3>
                    <?php if ($isCur): ?>
                        <span class="nv-dpln-badge nv-dpln-badge--cur">Current</span>
                    <?php elseif (!empty($p['recommended'])): ?>
                        <span class="nv-dpln-badge">Popular</span>
                    <?php endif; ?>
                </div>
                <div class="nv-dpln-price">
                    <?= (float) $p['price_usd'] <= 0 ? 'Free' : $dpE(nv_dev_fmt_currency($localPrice, $dpCurrency)) ?>
                    <?php if ((float) $p['price_usd'] > 0): ?><small>/mo</small><?php endif; ?>
                </div>
                <div class="nv-dpln-ref">
                    <?= ((float) $p['price_usd'] > 0 && $dpCurrency !== 'USD') ? 'Ref: USD ' . number_format((float) $p['price_usd'], 2) . '/mo (placeholder)' : '&nbsp;' ?>
                </div>
                <p class="nv-dpln-tag"><?= $dpE($p['tagline']) ?></p>
                <div class="nv-dpln-specs">
                    <span><strong><?= number_format((int) $p['rpm']) ?></strong> req/min</span>
                    <span><strong><?= number_format((int) $p['monthly_quota']) ?></strong> req/month</span>
                    <span><strong><?= (int) ($p['team_seats'] >= 999 ? 0 : $p['team_seats']) ?: 'Unlimited' ?></strong> team seats</span>
                    <span><strong><?= (int) $p['log_days'] ?>-day</strong> logs</span>
                </div>
                <ul class="nv-dpln-feats">
                    <?php foreach (($p['features'] ?? []) as $ft): ?>
                        <li>&#10003; <?= $dpE($ft) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button
                    type="button"
                    class="nv-dpln-btn"
                    data-dpln-select="<?= $dpE($p['id']) ?>"
                    <?= $isCur ? 'disabled' : '' ?>>
                    <?= $isCur ? 'Active plan' : 'Select ' . $dpE($p['name']) ?>
                </button>
            </article>
        <?php endforeach; ?>
    </section>
</div>

<div class="nv-dpln-modal" id="nv-dpln-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dpln-dialog">
        <h2 id="nv-dpln-mtitle">Change plan</h2>
        <p id="nv-dpln-msub" style="margin:0 0 12px;font-size:13px;color:var(--nv-muted,#626670);line-height:1.45"></p>
        <div class="nv-dpln-impacts" id="nv-dpln-impacts" hidden>
            <strong>What stops working or shrinks:</strong>
            <ul id="nv-dpln-impact-list"></ul>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
            <button type="button" class="nv-dpln-btn" style="width:auto;padding:0 16px" id="nv-dpln-cancel">Cancel</button>
            <button type="button" class="nv-dpln-primary" style="height:36px;padding:0 16px" id="nv-dpln-confirm">Confirm change</button>
        </div>
    </div>
</div>

<div class="nv-dpln-toast" id="nv-dpln-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $dpBootJson ?>;
    let currentId = BOOT.currentId || 'sandbox';
    let pendingTarget = null;
    const modal = document.getElementById('nv-dpln-modal');
    const toast = document.getElementById('nv-dpln-toast');
    let toastT = null;

    function notify(msg) {
        toast.textContent = msg;
        toast.hidden = false;
        if (toastT) clearTimeout(toastT);
        toastT = setTimeout(() => { toast.hidden = true; }, 2600);
    }

    function getPlan(id) {
        return (BOOT.plans || []).find((p) => p.id === id) || null;
    }

    function renderActive() {
        const cur = getPlan(currentId);
        if (cur) {
            document.getElementById('nv-dpln-cur-name').textContent = cur.name;
            document.getElementById('nv-dpln-cur-rpm').textContent = `${Number(cur.rpm).toLocaleString()} req/min`;
            document.getElementById('nv-dpln-cur-quota').textContent = Number(cur.monthly_quota).toLocaleString();
            document.getElementById('nv-dpln-cur-logs').textContent = `${cur.log_days} days`;
            document.getElementById('nv-dpln-cur-sla').textContent = cur.sla;
        }
        document.querySelectorAll('[data-dpln-card]').forEach((card) => {
            const id = card.getAttribute('data-dpln-card');
            const isCur = id === currentId;
            card.classList.toggle('is-current', isCur);
            const btn = card.querySelector('[data-dpln-select]');
            if (btn) {
                const p = getPlan(id);
                btn.disabled = isCur;
                btn.textContent = isCur ? 'Active plan' : `Select ${p ? p.name : id}`;
            }
        });
    }

    document.querySelectorAll('[data-dpln-select]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = getPlan(btn.getAttribute('data-dpln-select'));
            const cur = getPlan(currentId);
            if (!target || !cur || target.id === cur.id) return;
            pendingTarget = target;

            const isDown = Number(target.tier || 0) < Number(cur.tier || 0);
            const impacts = [];
            if (isDown) {
                if (target.rpm < cur.rpm) impacts.push(`Rate limit drops from ${cur.rpm} to ${target.rpm} req/min`);
                if (target.monthly_quota < cur.monthly_quota) impacts.push(`Monthly quota drops from ${Number(cur.monthly_quota).toLocaleString()} to ${Number(target.monthly_quota).toLocaleString()}`);
                if (target.log_days < cur.log_days) impacts.push(`Log retention shrinks from ${cur.log_days} days to ${target.log_days} days`);
                if (target.team_seats < cur.team_seats) impacts.push(`Team seats reduce to ${target.team_seats}`);
                if (target.id === 'sandbox') impacts.push('Live nv_live_ keys and production traffic will be suspended');
            }

            document.getElementById('nv-dpln-mtitle').textContent = isDown ? `Downgrade to ${target.name}?` : `Switch to ${target.name}?`;
            document.getElementById('nv-dpln-msub').textContent = isDown
                ? 'Review the features that will stop working or shrink before confirming this downgrade.'
                : (!BOOT.isApproved && target.price_usd > 0
                    ? `You can queue ${target.name} now. Billing starts only after Production access is approved.`
                    : `Your workspace will update immediately with ${Number(target.rpm).toLocaleString()} req/min and ${Number(target.monthly_quota).toLocaleString()} monthly requests.`);

            const box = document.getElementById('nv-dpln-impacts');
            const list = document.getElementById('nv-dpln-impact-list');
            if (impacts.length) {
                list.innerHTML = impacts.map((i) => `<li>${i}</li>`).join('');
                box.hidden = false;
            } else {
                box.hidden = true;
            }
            document.getElementById('nv-dpln-confirm').textContent = isDown ? 'Confirm downgrade' : 'Confirm change';
            modal.hidden = false;
        });
    });

    document.getElementById('nv-dpln-cancel').addEventListener('click', () => { modal.hidden = true; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.getElementById('nv-dpln-confirm').addEventListener('click', async () => {
        if (!pendingTarget) return;
        currentId = pendingTarget.id;
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.change_plan', { plan_id: currentId });
        modal.hidden = true;
        renderActive();
        notify(`Switched plan to ${pendingTarget.name}.`);
    });
})();
</script>
