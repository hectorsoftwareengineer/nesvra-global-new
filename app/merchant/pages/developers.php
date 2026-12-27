<?php

declare(strict_types=1);
/**
 * Merchant Developers & API (app/merchant/pages/developers.php)
 * - Global Live / Sandbox environment switcher filtering apps, keys (nv_live_* vs nv_test_*), and IP rules
 * - 4 Tostra .nv-tabs: Overview | Applications | API keys | IP allowlist
 */

$tabParam = $_GET['tab'] ?? 'overview';
$activeTab = in_array($tabParam, ['overview', 'apps', 'keys', 'allowlist'], true) ? $tabParam : 'overview';
$initEnv = (isset($_GET['env']) && strtolower((string) $_GET['env']) === 'sandbox') ? 'Sandbox' : 'Live';
?>
<div class="nv-ov" id="nv-mdev-page">

    <!-- Environment Switcher Bar -->
    <section class="nv-card" style="padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:10px">
            <span style="width:9px;height:9px;border-radius:999px;background:#0A8F5E" id="nv-mdev-envdot"></span>
            <strong style="font-size:14px" id="nv-mdev-envlabel"><?= $initEnv === 'Live' ? 'Live Production environment' : 'Sandbox testing environment' ?></strong>
            <span class="nv-muted" style="font-size:12.5px" id="nv-mdev-envsub">Key prefix: <code><?= $initEnv === 'Live' ? 'nv_live_*' : 'nv_test_*' ?></code></span>
        </div>
        <div style="display:inline-flex;padding:4px;border-radius:999px;background:var(--nv-card-2);border:1px solid var(--nv-line);gap:4px" role="group" aria-label="API environment">
            <button type="button" class="nv-mkt-tab<?= $initEnv === 'Live' ? ' is-active' : '' ?>" data-mdev-env="Live" style="height:30px;padding:0 14px;font-size:12.5px">Live Production</button>
            <button type="button" class="nv-mkt-tab<?= $initEnv === 'Sandbox' ? ' is-active' : '' ?>" data-mdev-env="Sandbox" style="height:30px;padding:0 14px;font-size:12.5px">Sandbox</button>
        </div>
    </section>

    <nav class="nv-tabs" role="tablist" aria-label="Developer API sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'overview' ? ' is-active' : '' ?>" data-mdev-tab="overview" role="tab" aria-selected="<?= $activeTab === 'overview' ? 'true' : 'false' ?>">
            Overview
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'apps' ? ' is-active' : '' ?>" data-mdev-tab="apps" role="tab" aria-selected="<?= $activeTab === 'apps' ? 'true' : 'false' ?>">
            Applications <span class="nv-tabs__badge" id="nv-mdev-appcnt"><?= count($nvMerchantApiApps) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'keys' ? ' is-active' : '' ?>" data-mdev-tab="keys" role="tab" aria-selected="<?= $activeTab === 'keys' ? 'true' : 'false' ?>">
            API keys <span class="nv-tabs__badge" id="nv-mdev-keycnt"><?= count($nvMerchantApiKeys) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'allowlist' ? ' is-active' : '' ?>" data-mdev-tab="allowlist" role="tab" aria-selected="<?= $activeTab === 'allowlist' ? 'true' : 'false' ?>">
            IP allowlist <span class="nv-tabs__badge" id="nv-mdev-ipcnt"><?= count($nvMerchantIpAllowlist) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Overview -->
    <div data-mdev-panel="overview"<?= $activeTab === 'overview' ? '' : ' hidden' ?>>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:var(--nv-gap);margin-bottom:var(--nv-gap)">
            <div class="nv-card">
                <small class="nv-muted">Requests today</small>
                <div style="font-size:26px;font-weight:700;margin-top:6px;color:var(--nv-ink)"><?= number_format((int) $nvMerchantProfile['api_req_today']) ?></div>
                <small style="color:#0A8F5E">99.8% 2xx success</small>
            </div>
            <div class="nv-card">
                <small class="nv-muted">Active API apps</small>
                <div style="font-size:26px;font-weight:700;margin-top:6px;color:var(--nv-ink)"><?= (int) $nvMerchantProfile['api_apps'] ?></div>
                <small class="nv-muted">Across Live &amp; Sandbox</small>
            </div>
            <div class="nv-card">
                <small class="nv-muted">Webhook delivery</small>
                <div style="font-size:26px;font-weight:700;margin-top:6px;color:var(--nv-ink)"><?= number_format((float) $nvMerchantProfile['webhook_rate'], 1) ?>%</div>
                <small style="color:#0A8F5E">Auto-retry enabled</small>
            </div>
            <div class="nv-card">
                <small class="nv-muted">Next key rotation</small>
                <div style="font-size:26px;font-weight:700;margin-top:6px;color:var(--nv-ink)"><?= (int) $nvMerchantProfile['key_rotate_days'] ?> days</div>
                <small style="color:#B85D00">90-day security policy</small>
            </div>
        </div>

        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 12px">Integration readiness checklist</h2>
                <div style="display:flex;flex-direction:column;gap:10px;font-size:13.5px">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:12px;background:var(--nv-card-2)">
                        <span>KYB business verification approved</span><span class="nv-pill is-good">Done</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:12px;background:var(--nv-card-2)">
                        <span>Production API key generated (<code>nv_live_*</code>)</span><span class="nv-pill is-good">Done</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:12px;background:var(--nv-card-2)">
                        <span>Webhook signing secret verified</span><span class="nv-pill is-good">Done</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-radius:12px;background:var(--nv-card-2)">
                        <span>Rotate key <code>nv_live_49a2...</code> before 90 days</span><span class="nv-pill is-warn">Due in 21d</span>
                    </div>
                </div>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">QUICK START</span>
                    <button type="button" id="nv-mdev-copycurl" class="nv-btn-ghost" style="height:30px;padding:0 12px;font-size:11.5px">Copy cURL</button>
                </div>
                <pre id="nv-mdev-curl" style="margin:0;padding:14px 16px;border-radius:14px;background:#0B1220;font-size:12px;line-height:1.55;overflow-x:auto;color:#E2E8F0;font-family:ui-monospace,Menlo,Consolas,monospace">curl -X POST https://api.nesvra.example/v1/orders \
  -H "Authorization: Bearer nv_live_49a2...c81e" \
  -H "Content-Type: application/json" \
  -d '{"sku":"GC-AMZ-050","qty":5,"wallet":"USD"}'</pre>
                <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap">
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-mdev-go="keys" style="height:40px;padding:0 16px;font-size:13px">Manage API keys</button>
                    <a href="index.php?page=api-logs" class="nv-btn-ghost" style="height:40px;padding:0 16px;font-size:13px;border-radius:14px">View API logs</a>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Applications -->
    <section class="nv-card nv-card--flush" data-mdev-panel="apps"<?= $activeTab === 'apps' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">API applications</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Scoped integrations calling NESVRA endpoints.</p>
            </div>
            <button type="button" id="nv-mdev-addapp" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Create application</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mdev-apptable">
                <thead>
                    <tr>
                        <th>Application</th>
                        <th>Environment</th>
                        <th>Scopes</th>
                        <th class="is-num">Requests (24h)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantApiApps as $a): ?>
                        <tr data-env="<?= htmlspecialchars($a['env'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Application">
                                <strong><?= htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($a['id'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Environment"><span class="nv-pill <?= $a['env'] === 'Live' ? 'is-good' : 'is-info' ?>"><?= htmlspecialchars($a['env'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Scopes"><code style="font-size:11.5px"><?= htmlspecialchars($a['scopes'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td data-label="Requests" class="is-num"><?= number_format((int) $a['requests_24h']) ?></td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($a['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: API Keys -->
    <section class="nv-card nv-card--flush" data-mdev-panel="keys"<?= $activeTab === 'keys' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">API secret keys</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Live keys use <code>nv_live_*</code>; Sandbox keys use <code>nv_test_*</code>. Rotate regularly with zero downtime.</p>
            </div>
            <button type="button" id="nv-mdev-addkey" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Generate API key</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mdev-keytable">
                <thead>
                    <tr>
                        <th>Key label &amp; Prefix</th>
                        <th>Environment</th>
                        <th>Application</th>
                        <th>Last used</th>
                        <th>Rotation</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantApiKeys as $k):
                        $isAct = $k['status'] === 'Active';
                    ?>
                        <tr data-env="<?= htmlspecialchars($k['env'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Key">
                                <strong><?= htmlspecialchars($k['label'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div><code style="font-size:11.5px"><?= htmlspecialchars($k['prefix'], ENT_QUOTES, 'UTF-8') ?></code></div>
                            </td>
                            <td data-label="Environment"><span class="nv-pill <?= $k['env'] === 'Live' ? 'is-good' : 'is-info' ?>"><?= htmlspecialchars($k['env'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Application"><span class="nv-muted"><?= htmlspecialchars($k['app'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Last used"><span class="nv-muted"><?= htmlspecialchars($k['last_used'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Rotation"><span class="nv-muted"><?= htmlspecialchars($k['rotates_in'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill <?= $isAct ? 'is-good' : 'is-bad' ?> nv-mdev-kpill"><?= htmlspecialchars($k['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Actions" class="is-num">
                                <?php if ($isAct): ?>
                                    <div style="display:inline-flex;gap:6px;justify-content:flex-end">
                                        <button type="button" class="nv-btn-ghost nv-mdev-rotate" data-id="<?= htmlspecialchars($k['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Rotate</button>
                                        <button type="button" class="nv-btn-ghost nv-mdev-revoke" data-id="<?= htmlspecialchars($k['id'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Revoke</button>
                                    </div>
                                <?php else: ?>
                                    <span class="nv-muted" style="font-size:12px">Revoked</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 4: IP Allowlist -->
    <section class="nv-card nv-card--flush" data-mdev-panel="allowlist"<?= $activeTab === 'allowlist' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">IP allowlist (CIDR)</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Restrict API authentication to trusted outbound server addresses.</p>
            </div>
            <button type="button" id="nv-mdev-addip" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Add IP / CIDR</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mdev-iptable">
                <thead>
                    <tr>
                        <th>CIDR block</th>
                        <th>Label</th>
                        <th>Environment</th>
                        <th>Added</th>
                        <th class="is-num">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantIpAllowlist as $ip): ?>
                        <tr data-env="<?= htmlspecialchars($ip['env'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars($ip['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="CIDR"><code><strong><?= htmlspecialchars($ip['cidr'], ENT_QUOTES, 'UTF-8') ?></strong></code></td>
                            <td data-label="Label"><?= htmlspecialchars($ip['label'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Environment"><span class="nv-pill <?= $ip['env'] === 'Live' ? 'is-good' : 'is-info' ?>"><?= htmlspecialchars($ip['env'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Added"><span class="nv-muted"><?= htmlspecialchars($ip['added'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost nv-mdev-rmip" data-id="<?= htmlspecialchars($ip['id'], ENT_QUOTES, 'UTF-8') ?>" data-cidr="<?= htmlspecialchars($ip['cidr'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Generate API Key Reveal-Once Modal -->
<div class="nv-modal" id="nv-mdev-kmodal" hidden>
    <div class="nv-modal__backdrop" data-mdev-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mdev-close>&times;</button>
        <span class="nv-modal__cat">Reveal-once secret</span>
        <h3 class="nv-modal__title">Generate new API key</h3>
        <form id="nv-mdev-kform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-mdev-klabel">Key label</label>
                <input type="text" id="nv-mdev-klabel" class="nv-input" placeholder="e.g. Checkout Worker v2" required>
            </div>
            <div id="nv-mdev-kresult" hidden style="padding:12px;border-radius:12px;background:rgba(43,91,255,0.08);border:1px solid rgba(43,91,255,0.22)">
                <small style="display:block;font-size:11.5px;color:#2B5BFF;font-weight:700">Copy this key now. It will not be shown again.</small>
                <div style="display:flex;align-items:center;gap:8px;margin-top:6px">
                    <code id="nv-mdev-kval" style="flex:1;font-size:12px;word-break:break-all"></code>
                    <button type="button" id="nv-mdev-kcopy" class="nv-btn-ghost" style="height:30px;padding:0 10px;font-size:11.5px">Copy</button>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" class="nv-btn-ghost" data-mdev-close>Close</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Generate key</button>
            </div>
        </form>
    </div>
</div>

<!-- Create App / Add IP Lightweight Modals -->
<div class="nv-modal" id="nv-mdev-amodal" hidden>
    <div class="nv-modal__backdrop" data-mdev-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mdev-close>&times;</button>
        <span class="nv-modal__cat">New integration</span>
        <h3 class="nv-modal__title">Create API application</h3>
        <form id="nv-mdev-aform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-mdev-aname">Application name</label><input type="text" id="nv-mdev-aname" class="nv-input" placeholder="e.g. Mobile Reseller App" required></div>
            <div><label class="nv-field__label" for="nv-mdev-ascopes">Scopes</label><input type="text" id="nv-mdev-ascopes" class="nv-input" value="orders:write, wallets:read" required></div>
            <div style="display:flex;justify-content:flex-end;gap:10px"><button type="button" class="nv-btn-ghost" data-mdev-close>Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Create app</button></div>
        </form>
    </div>
</div>

<div class="nv-modal" id="nv-mdev-ipmodal" hidden>
    <div class="nv-modal__backdrop" data-mdev-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mdev-close>&times;</button>
        <span class="nv-modal__cat">Access control</span>
        <h3 class="nv-modal__title">Add IP / CIDR rule</h3>
        <form id="nv-mdev-ipform" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-mdev-ipcidr">IP or CIDR block</label><input type="text" id="nv-mdev-ipcidr" class="nv-input" placeholder="203.0.113.10/32" required></div>
            <div><label class="nv-field__label" for="nv-mdev-iplabel">Description</label><input type="text" id="nv-mdev-iplabel" class="nv-input" placeholder="Production VPC NAT" required></div>
            <div style="display:flex;justify-content:flex-end;gap:10px"><button type="button" class="nv-btn-ghost" data-mdev-close>Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Add rule</button></div>
        </form>
    </div>
</div>

<script>
(() => {
    let curEnv = <?= json_encode($initEnv, JSON_HEX_TAG) ?>;
    const tabs = Array.from(document.querySelectorAll('[data-mdev-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mdev-panel]'));
    const line = document.querySelector('#nv-mdev-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mdev-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.mdevTab === target;
            x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.mdevPanel !== target; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.mdevTab)));
    document.querySelectorAll('[data-mdev-go]').forEach((b) => b.addEventListener('click', () => switchTab(b.dataset.mdevGo)));

    function applyEnv() {
        document.getElementById('nv-mdev-envdot').style.background = curEnv === 'Live' ? '#0A8F5E' : '#2B5BFF';
        document.getElementById('nv-mdev-envlabel').textContent = curEnv === 'Live' ? 'Live Production environment' : 'Sandbox testing environment';
        document.getElementById('nv-mdev-envsub').innerHTML = 'Key prefix: <code>' + (curEnv === 'Live' ? 'nv_live_*' : 'nv_test_*') + '</code>';
        document.querySelectorAll('#nv-mdev-apptable tbody tr, #nv-mdev-keytable tbody tr, #nv-mdev-iptable tbody tr').forEach((tr) => {
            tr.hidden = tr.dataset.env !== curEnv;
        });
        const curlEl = document.getElementById('nv-mdev-curl');
        if (curlEl) {
            curlEl.textContent = `curl -X POST https://api.nesvra.example/v1/orders \\\n  -H "Authorization: Bearer ${curEnv === 'Live' ? 'nv_live_49a2...c81e' : 'nv_test_17f9...22ab'}" \\\n  -H "Content-Type: application/json" \\\n  -d '{"sku":"GC-AMZ-050","qty":5,"wallet":"USD"}'`;
        }
    }
    document.querySelectorAll('[data-mdev-env]').forEach((b) => {
        b.addEventListener('click', () => {
            document.querySelectorAll('[data-mdev-env]').forEach((x) => x.classList.remove('is-active'));
            b.classList.add('is-active');
            curEnv = b.dataset.mdevEnv;
            applyEnv();
        });
    });
    applyEnv();

    const appBody = document.querySelector('#nv-mdev-apptable tbody');
    const keyBody = document.querySelector('#nv-mdev-keytable tbody');
    const ipBody = document.querySelector('#nv-mdev-iptable tbody');
    const appCnt = document.getElementById('nv-mdev-appcnt');
    const keyCnt = document.getElementById('nv-mdev-keycnt');
    const ipCnt = document.getElementById('nv-mdev-ipcnt');

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function syncCounts() {
        if (appCnt && appBody) appCnt.textContent = String(appBody.querySelectorAll('tr').length);
        if (keyCnt && keyBody) keyCnt.textContent = String(keyBody.querySelectorAll('tr').length);
        if (ipCnt && ipBody) ipCnt.textContent = String(ipBody.querySelectorAll('tr').length);
    }

    document.getElementById('nv-mdev-copycurl').addEventListener('click', () => {
        navigator.clipboard?.writeText(document.getElementById('nv-mdev-curl').textContent).catch(() => {});
        window.nvToast?.('cURL snippet copied.');
    });

    keyBody?.addEventListener('click', (e) => {
        const rotBtn = e.target.closest('.nv-mdev-rotate');
        if (rotBtn) {
            const id = rotBtn.dataset.id || '';
            window.nvMerchantApi?.dispatch('developers.rotate_key', { id, env: curEnv });
            window.nvToast?.(`Key ${id} queued for zero-downtime rotation.`);
            return;
        }
        const revBtn = e.target.closest('.nv-mdev-revoke');
        if (revBtn) {
            const id = revBtn.dataset.id || '';
            const tr = revBtn.closest('tr');
            const pill = tr.querySelector('.nv-mdev-kpill');
            pill.textContent = 'Revoked'; pill.className = 'nv-pill is-bad nv-mdev-kpill';
            revBtn.parentElement.innerHTML = '<span class="nv-muted" style="font-size:12px">Revoked</span>';
            window.nvMerchantApi?.dispatch('developers.revoke_key', { id, env: curEnv });
            window.nvToast?.(`Key ${id} revoked.`);
        }
    });

    ipBody?.addEventListener('click', (e) => {
        const rmBtn = e.target.closest('.nv-mdev-rmip');
        if (!rmBtn) return;
        const tr = rmBtn.closest('tr');
        const id = rmBtn.dataset.id || (tr && tr.dataset.id) || '';
        const cidr = rmBtn.dataset.cidr || '';
        tr?.remove();
        syncCounts();
        window.nvMerchantApi?.dispatch('developers.remove_ip', { id, cidr, env: curEnv });
        window.nvToast?.('IP rule removed.');
    });

    // Modals
    document.querySelectorAll('[data-mdev-close]').forEach((el) => el.addEventListener('click', () => {
        document.querySelectorAll('#nv-mdev-kmodal, #nv-mdev-amodal, #nv-mdev-ipmodal').forEach((m) => { m.hidden = true; });
    }));
    document.getElementById('nv-mdev-addkey').addEventListener('click', () => {
        document.getElementById('nv-mdev-klabel').value = '';
        document.getElementById('nv-mdev-kresult').hidden = true;
        document.getElementById('nv-mdev-kmodal').hidden = false;
    });
    document.getElementById('nv-mdev-kform').addEventListener('submit', (e) => {
        e.preventDefault();
        const label = document.getElementById('nv-mdev-klabel').value.trim();
        if (!label) return;
        const pref = curEnv === 'Live' ? 'nv_live_' : 'nv_test_';
        const secret = pref + Math.random().toString(16).slice(2, 10) + Math.random().toString(16).slice(2, 10);
        const masked = pref + secret.slice(pref.length, pref.length + 4) + '...' + secret.slice(-4);
        const id = 'KEY-' + (800 + (keyBody ? keyBody.querySelectorAll('tr').length : 0) + 1);
        const envApp = Array.from(appBody ? appBody.querySelectorAll('tr') : []).find((r) => r.dataset.env === curEnv);
        const appName = envApp ? (envApp.querySelector('strong')?.textContent || 'Workspace App') : 'Workspace App';
        const envCls = curEnv === 'Live' ? 'is-good' : 'is-info';

        if (keyBody) {
            const tr = document.createElement('tr');
            tr.dataset.env = curEnv;
            tr.innerHTML = `<td data-label="Key"><strong>${esc(label)}</strong><div><code style="font-size:11.5px">${esc(masked)}</code></div></td>`
                + `<td data-label="Environment"><span class="nv-pill ${envCls}">${esc(curEnv)}</span></td>`
                + `<td data-label="Application"><span class="nv-muted">${esc(appName)}</span></td>`
                + `<td data-label="Last used"><span class="nv-muted">Just now</span></td>`
                + `<td data-label="Rotation"><span class="nv-muted">${curEnv === 'Live' ? '90 days' : 'Never'}</span></td>`
                + `<td data-label="Status"><span class="nv-pill is-good nv-mdev-kpill">Active</span></td>`
                + `<td data-label="Actions" class="is-num"><div style="display:inline-flex;gap:6px;justify-content:flex-end">`
                + `<button type="button" class="nv-btn-ghost nv-mdev-rotate" data-id="${esc(id)}" style="height:30px;padding:0 10px;font-size:12px">Rotate</button>`
                + `<button type="button" class="nv-btn-ghost nv-mdev-revoke" data-id="${esc(id)}" style="height:30px;padding:0 10px;font-size:12px">Revoke</button>`
                + `</div></td>`;
            keyBody.prepend(tr);
            syncCounts();
            applyEnv();
        }

        document.getElementById('nv-mdev-kval').textContent = secret;
        document.getElementById('nv-mdev-kresult').hidden = false;
        window.nvMerchantApi?.dispatch('developers.generate_key', { id, label, env: curEnv, app: appName, prefix: masked });
        window.nvToast?.('API key generated. Copy it before closing.');
    });
    document.getElementById('nv-mdev-kcopy').addEventListener('click', () => {
        navigator.clipboard?.writeText(document.getElementById('nv-mdev-kval').textContent).catch(() => {});
        window.nvToast?.('Secret key copied.');
    });
    document.getElementById('nv-mdev-addapp').addEventListener('click', () => { document.getElementById('nv-mdev-amodal').hidden = false; });
    document.getElementById('nv-mdev-aform').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-mdev-aname').value.trim();
        const scopes = document.getElementById('nv-mdev-ascopes').value.trim();
        if (!name || !scopes) return;
        const id = 'APP-' + (300 + (appBody ? appBody.querySelectorAll('tr').length : 0) + 1);
        const envCls = curEnv === 'Live' ? 'is-good' : 'is-info';
        if (appBody) {
            const tr = document.createElement('tr');
            tr.dataset.env = curEnv;
            tr.innerHTML = `<td data-label="Application"><strong>${esc(name)}</strong><div class="nv-muted" style="font-size:12px">${esc(id)}</div></td>`
                + `<td data-label="Environment"><span class="nv-pill ${envCls}">${esc(curEnv)}</span></td>`
                + `<td data-label="Scopes"><code style="font-size:11.5px">${esc(scopes)}</code></td>`
                + `<td data-label="Requests" class="is-num">0</td>`
                + `<td data-label="Status"><span class="nv-pill is-good">Active</span></td>`;
            appBody.prepend(tr);
            syncCounts();
            applyEnv();
        }
        e.target.reset();
        document.getElementById('nv-mdev-ascopes').value = 'orders:write, wallets:read';
        document.getElementById('nv-mdev-amodal').hidden = true;
        window.nvMerchantApi?.dispatch('developers.create_app', { id, name, env: curEnv, scopes });
        window.nvToast?.('Application created.');
    });
    document.getElementById('nv-mdev-addip').addEventListener('click', () => { document.getElementById('nv-mdev-ipmodal').hidden = false; });
    document.getElementById('nv-mdev-ipform').addEventListener('submit', (e) => {
        e.preventDefault();
        const cidr = document.getElementById('nv-mdev-ipcidr').value.trim();
        const label = document.getElementById('nv-mdev-iplabel').value.trim();
        if (!cidr || !label) return;
        const id = 'IPR-' + (10 + (ipBody ? ipBody.querySelectorAll('tr').length : 0) + 1);
        const envCls = curEnv === 'Live' ? 'is-good' : 'is-info';
        if (ipBody) {
            const tr = document.createElement('tr');
            tr.dataset.env = curEnv;
            tr.dataset.id = id;
            tr.innerHTML = `<td data-label="CIDR"><code><strong>${esc(cidr)}</strong></code></td>`
                + `<td data-label="Label">${esc(label)}</td>`
                + `<td data-label="Environment"><span class="nv-pill ${envCls}">${esc(curEnv)}</span></td>`
                + `<td data-label="Added"><span class="nv-muted">Just now</span></td>`
                + `<td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost nv-mdev-rmip" data-id="${esc(id)}" data-cidr="${esc(cidr)}" style="height:30px;padding:0 10px;font-size:12px">Remove</button></td>`;
            ipBody.prepend(tr);
            syncCounts();
            applyEnv();
        }
        e.target.reset();
        document.getElementById('nv-mdev-ipmodal').hidden = true;
        window.nvMerchantApi?.dispatch('developers.add_ip', { id, cidr, label, env: curEnv });
        window.nvToast?.('IP allowlist rule added.');
    });
})();
</script>
