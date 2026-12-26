<?php

declare(strict_types=1);
/**
 * Merchant Settings & Terms (app/merchant/pages/settings.php)
 * 3 Tostra .nv-tabs: General & receipts | Notifications | Merchant terms
 */

$tabParam = $_GET['tab'] ?? 'general';
if ($requestedSlug === 'terms' && !isset($_GET['tab'])) {
    $tabParam = 'terms';
}
$activeTab = in_array($tabParam, ['general', 'notifications', 'terms'], true) ? $tabParam : 'general';
?>
<div class="nv-ov" id="nv-mset-page">

    <nav class="nv-tabs" role="tablist" aria-label="Settings and terms sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'general' ? ' is-active' : '' ?>" data-mset-tab="general" role="tab" aria-selected="<?= $activeTab === 'general' ? 'true' : 'false' ?>">General &amp; receipts</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'notifications' ? ' is-active' : '' ?>" data-mset-tab="notifications" role="tab" aria-selected="<?= $activeTab === 'notifications' ? 'true' : 'false' ?>">Notifications</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'terms' ? ' is-active' : '' ?>" data-mset-tab="terms" role="tab" aria-selected="<?= $activeTab === 'terms' ? 'true' : 'false' ?>">Merchant terms</button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: General & receipts -->
    <section class="nv-card" data-mset-panel="general"<?= $activeTab === 'general' ? '' : ' hidden' ?>>
        <h2 class="nv-card__title" style="margin:0 0 4px">General &amp; receipt settings</h2>
        <p class="nv-muted" style="margin:0 0 18px;font-size:13px">Control how your brand appears on printed receipts, invoices, and settlements.</p>
        <form id="nv-mset-gform" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px;max-width:720px">
            <div><label class="nv-field__label">Receipt trading name</label><input type="text" class="nv-input" value="<?= htmlspecialchars($nvMerchantProfile['trading'], ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div><label class="nv-field__label">Default display currency</label><select class="nv-input"><option>USD</option><option>NGN</option><option>EUR</option><option>GBP</option><option>GHS</option><option>KES</option></select></div>
            <div><label class="nv-field__label">Auto-settlement schedule</label><select class="nv-input"><option>Daily (T+1)</option><option>Weekly (Monday)</option><option>Manual hold</option></select></div>
            <div><label class="nv-field__label">Support contact email</label><input type="email" class="nv-input" value="support@brightpath.example" required></div>
            <div style="grid-column:1 / -1;margin-top:4px"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 18px">Save settings</button></div>
        </form>
    </section>

    <!-- Tab 2: Notifications -->
    <div data-mset-panel="notifications"<?= $activeTab === 'notifications' ? '' : ' hidden' ?> style="display:flex;flex-direction:column;gap:12px">
        <?php foreach ([
            ['Settlement batch emails',      'Send summary receipts when daily settlements clear into wallets.', true],
            ['Failed API order alerts',      'Immediate alert when a live /v1/orders call fails or times out.',  true],
            ['Low Code Vault inventory',     'Notify ops when encrypted stock drops below 10 units per SKU.',    true],
            ['Payout approval requests',     'Alert Owners & Finance on payouts above $1,000 USD equiv.',        true],
            ['Weekly analytics digest',      'Every Monday summary of sales, margin, and API uptime.',           false],
        ] as [$title, $desc, $on]): ?>
            <section class="nv-card" style="padding:18px 22px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
                <div><strong style="font-size:15px"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></strong><p class="nv-muted" style="margin:3px 0 0;font-size:13px"><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p></div>
                <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer">
                    <input type="checkbox" class="nv-mset-ntog" data-title="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>" <?= $on ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:#2B5BFF">
                    Email
                </label>
            </section>
        <?php endforeach; ?>
    </div>

    <!-- Tab 3: Merchant terms -->
    <section class="nv-card" data-mset-panel="terms"<?= $activeTab === 'terms' ? '' : ' hidden' ?>>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap">
            <div><h2 class="nv-card__title" style="margin:0">NESVRA Merchant Agreement</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Key operational terms for Production API &amp; multi-currency wallets.</p></div>
            <span class="nv-pill is-good">v2.4 · Accepted</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;font-size:13.5px;line-height:1.6">
            <div style="padding:14px 16px;border-radius:14px;background:var(--nv-card-2)"><strong>1. Settlements &amp; reserves</strong><div class="nv-muted">Collections settle T+1 into matching currency wallets. NESVRA may apply a rolling reserve on unusual chargeback spikes.</div></div>
            <div style="padding:14px 16px;border-radius:14px;background:var(--nv-card-2)"><strong>2. API SLA &amp; rate limits</strong><div class="nv-muted">Growth Production includes 600 req/min burst throughput and 99.9% monthly API availability target.</div></div>
            <div style="padding:14px 16px;border-radius:14px;background:var(--nv-card-2)"><strong>3. Permitted digital categories</strong><div class="nv-muted">Merchants may resell approved gift cards, airtime, mobile data, travel eSIMs, gaming credits, and licensed software only.</div></div>
            <div style="padding:14px 16px;border-radius:14px;background:var(--nv-card-2)"><strong>4. Security &amp; dual-control</strong><div class="nv-muted">Workspaces must keep 2FA enforced for all team members and rotate live API keys every 90 days.</div></div>
        </div>
    </section>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mset-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mset-panel]'));
    const line = document.querySelector('#nv-mset-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-mset-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.msetTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.msetPanel !== tg; });
    }));
    document.getElementById('nv-mset-gform').addEventListener('submit', (e) => { e.preventDefault(); window.nvToast?.('Merchant settings saved.'); });
    document.querySelectorAll('.nv-mset-ntog').forEach((cb) => cb.addEventListener('change', () => window.nvToast?.(`${cb.dataset.title}: ${cb.checked ? 'on' : 'off'}.`)));
})();
</script>
