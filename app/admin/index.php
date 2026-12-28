<?php

declare(strict_types=1);
/**
 * Administration Workspace Router (app/admin/index.php)
 * 360-degree platform control plane: strictly ONE dedicated page per function.
 */
require __DIR__ . '/partials/nav.php';
require __DIR__ . '/partials/admin-data.php';

$nvAdmRawPage = strtolower(trim((string) ($_GET['page'] ?? 'overview')));
$nvAdmRawTab  = strtolower(trim((string) ($_GET['tab'] ?? '')));

// Remaining true legacy aliases -> [canonicalPage, presetTab]
$nvAdmLegacy = [
    'performance'         => ['overview',    ''],
    'system'              => ['queues',      ''],
    'reversals'           => ['refunds',     ''],
    'transfers'           => ['transactions',''],
    'agent-pricing'       => ['agents',      'pricing'],
    'sub-agents'          => ['agents',      'subagents'],
    'merchant-api'        => ['merchants',   'api'],
    'corporate-approvals' => ['corporates',  'approvals'],
    'tenants'             => ['partners',    'tenants'],
    'provider-health'     => ['providers',   ''],
    'branding'            => ['settings',    ''],
    'app-links'           => ['pwa',         ''],
    'blog'                => ['editorial',   ''],
    'compliance'          => ['kyc',         'settings'],
    'fraud'               => ['risk',        ''],
    'risk-cases'          => ['risk',        ''],
];

$nvAdmAliases = [
    ''       => 'overview',
    'home'   => 'overview',
    'alerts' => 'notifications',
];
foreach ($nvAdmLegacy as $oldSlug => [$canon]) {
    $nvAdmAliases[$oldSlug] = $canon;
}

$nvAdmPresetTab = $nvAdmRawTab !== '' ? $nvAdmRawTab : ($nvAdmLegacy[$nvAdmRawPage][1] ?? '');
$nvAdmHeadProfile = nv_adm_get_profile();

$nvWorkspace = [
    'id'               => 'admin',
    'name'             => 'Administration',
    'titleSuffix'      => 'NESVRA Admin',
    'navAriaLabel'     => 'Administration dashboard navigation',
    'assetBase'        => '../dashboard/assets/',
    'brandBase'        => '../assets/img/brand/',
    'homeHref'         => '../index.php',
    'signoutHref'      => '../login.php',
    'nav'              => $dashNav,
    'aliases'          => $nvAdmAliases,
    'extraTitles'      => [
        'notifications' => ['Alerts', 'Admin alerts'],
    ],
    'showCart'         => false,
    'notifHref'        => 'index.php?page=notifications',
    'notifications'    => nv_adm_get_notifications(),
    'user'             => [
        'name'   => (string) ($nvAdmHeadProfile['name'] ?? 'Grace Mwangi'),
        'role'   => (string) ($nvAdmHeadProfile['role_label'] ?? 'Super administrator'),
        'email'  => (string) ($nvAdmHeadProfile['email'] ?? ''),
        'avatar' => '../dashboard/assets/avatar-ada.jpg',
    ],
    'overviewGreeting' => 'Executive platform overview',
    'overviewSubtitle' => '360-degree visibility across revenue, wallets, accounts, fulfilment, providers, modules, and risk.',
    'pageSubtitles'    => [
        'health'             => 'Live health, uptime, and p95 latency across core NESVRA API and ledger services.',
        'queues'             => 'Background fulfilment, webhook, recharge, and settlement queues with worker restart controls.',
        'backups'            => 'Encrypted database backups, retention schedules, and on-demand snapshot triggers.',
        'environment'        => 'Platform release version, PHP runtime, deployment region, and commit identifier.',
        'users'              => 'Manage every individual customer account, verification tier, wallet balance, and status.',
        'agents'             => 'Review agent onboarding applications, float balances, pricing tiers, and sub-agent networks.',
        'merchants'          => 'Approve merchant businesses, production API permissions, and settlement accounts.',
        'corporates'         => 'Inspect corporate organisations, departments, spend budgets, and approval workflows.',
        'developers'         => 'Review external developer apps, sandbox usage, and live production API access requests.',
        'partners'           => 'Oversee affiliate programmes, white-label tenants, custom domains, and market permissions.',
        'kyc'                => 'Identity and business verification review queue with risk scoring and audit-logged decisions.',
        'staff'              => 'Manage internal administrator accounts, MFA enforcement, and invitation workflows.',
        'roles'              => 'Inspect and govern the 7-role RBAC permission matrix across every platform capability.',
        'access-review'      => 'Quarterly staff privilege attestation and least-access compliance sign-offs.',
        'products'           => 'Master global SKU directory across gift cards, gaming, digital, flag-based eSIM, airtime, and bills.',
        'brands'             => 'Canonical brand registry controlling names, gradient colors, SVG icons, and monogram fallbacks.',
        'categories'         => 'Manage the 6 platform divisions, sub-category structures, default margin floors, and active status.',
        'pricing'            => 'Monitor margin guardrail breaches and simulate bulk retail markup adjustments across divisions.',
        'inventory'          => 'Encrypted manual code vault with masked listings, stock alerts, and CSV uploads.',
        'promotions'         => 'Manage platform discount codes, usage caps, division scopes, and expiration dates.',
        'orders'             => 'Global order directory across every customer, agent, merchant, corporate, and API channel.',
        'service-ops'        => 'Per-service fulfilment success rates, p95 SLA latency, and outcome mix breakdown.',
        'transactions'       => 'Cross-channel payment transactions with safety locks on unknown upstream outcomes.',
        'refunds'            => 'Process audited refunds and monitor auto-reversed source card or wallet transactions.',
        'disputes'           => 'Manage chargeback disputes, evidence deadlines, representments, and acceptances.',
        'batches'            => 'Monitor cross-channel corporate, merchant, and agent bulk fulfilment batches.',
        'bookings'           => 'Inspect flight and hotel travel bookings, PNR references, and itinerary statuses.',
        'esim-ops'           => 'Monitor eSIM ICCID provisioning, QR delivery states, and Ops case escalations.',
        'finance'            => 'Division P&L, safeguarding coverage, revenue vs cost, and automated control checks.',
        'wallets'            => 'Read-only cross-entity wallet ledger balances linked directly to each 360-degree dossier.',
        'ledger'             => 'Canonical chart of accounts spanning assets, liabilities, revenue, and fulfilment expenses.',
        'journal'            => 'Balanced double-entry accounting journals with debit and credit leg inspection.',
        'adjustments'        => 'Submit balanced 4-eyes manual ledger adjustments requiring 2nd finance sign-off.',
        'treasury'           => 'Operating bank accounts, customer funds safeguarding, and multi-currency liquidity.',
        'settlements'        => 'Review and approve merchant settlements and provider top-ups under 4-eyes control.',
        'payouts'            => 'Review and approve agent cash-out payouts under maker-checker sign-off.',
        'deposits'           => 'Inspect incoming corporate and institutional treasury deposits.',
        'withdrawals'        => 'Approve partner and merchant wallet withdrawals to verified bank rails.',
        'commissions'        => 'Audit and release accrued affiliate and reseller partner commissions.',
        'reconciliation'     => 'Resolve payment gateway and supplier statement variances against platform records.',
        'fx'                 => 'Manage live currency corridor mid-rates, platform spreads, and effective buy/sell pricing.',
        'providers'          => 'Manage fulfilment suppliers, success metrics, prepayments, and drain controls.',
        'gateways'           => 'Configure active and standby payment gateways across supported regions.',
        'provider-incidents' => 'Track, log, and update supplier latency incidents and public status notes.',
        'routing'            => 'Configure primary, secondary, and standby automatic failover routes.',
        'delivery-rails'     => 'Manage country-level delivery rail assignments for airtime, gift cards, eSIM, and bills.',
        'modules'            => 'Global kill-switches and country/role controls for all 28 NESVRA platform modules.',
        'markets'            => 'Enable operating countries and govern local currency availability.',
        'currencies'         => 'Manage ISO currencies, decimals, and settlement readiness across corridors.',
        'languages'          => 'Track interface language packs, translation coverage, and live rollout states.',
        'licensing'          => 'Review jurisdiction wallet licensing and regulatory approval statuses.',
        'settings'           => 'Global site name, default currency, language, and canonical brand theme colors.',
        'security-policies'  => 'Enforce staff 2FA, session idle timeouts, and step-up approval controls.',
        'templates'          => 'Configure transactional email and SMS delivery providers and notification routing.',
        'pwa'                => 'Manage progressive web app install prompts and iOS/Android app store links.',
        'maintenance'        => 'High-visibility maintenance mode kill-switch and public notice banner.',
        'cms'                => 'Manage public landing pages, titles, and publication statuses.',
        'sections'           => 'Reorder and enable or pause homepage layout sections.',
        'banners'            => 'Create and preview storefront and developer portal announcement banners.',
        'site-popup'         => 'Configure the standalone 1:1 square greeting or advert image popup shown on the public landing page.',
        'editorial'          => 'Author, edit, and publish NESVRA blog articles.',
        'newsroom'           => 'Manage official NESVRA press releases and announcements.',
        'media-coverage'     => 'Track verified third-party press and independent media records.',
        'media-directory'    => 'Maintain journalist and PR outlet contacts across key markets.',
        'marketing'          => 'Configure SEO title suffixes, XML sitemaps, and llms.txt discovery.',
        'redirects'          => 'Manage permanent 301 and temporary 302 URL redirect rules.',
        'subscribers'        => 'Review newsletter subscriber counts, consent posture, and CSV summary exports.',
        'rihana'             => 'Configure Rihana AI persona, provider, retention, PII redaction, and knowledge base.',
        'rihana-inbox'       => 'Inspect AI conversations, escalation handovers, and run live prompt simulations.',
        'risk'               => 'Investigate velocity and geo-mismatch fraud alerts with audit-logged account actions.',
        'privacy'            => 'Fulfil GDPR and NDPR data export, verification, and deletion requests.',
        'consent'            => 'Govern platform consent policies, legal bases, and active version opt-in rates.',
        'audit'              => 'Immutable read-only staff audit log with JSON inspection and CSV export.',
        'access-logs'        => 'Review staff sign-in attempts, IP addresses, devices, and MFA verification results.',
        'reports'            => 'Generate and download Executive, Finance, and Compliance CSV report packs.',
        'exports'            => 'Track append-only report generation and CSV download history.',
        'security'           => 'Protect super-admin privileges with 2FA, step-up PIN, trusted devices, and sessions.',
        'notifications'      => 'High-priority alerts across finance approvals, KYC reviews, providers, and security.',
    ],
    'spotlight'        => null,
    'profileHref'      => 'index.php?page=security',
    'profileMenu'      => [
        ['label' => 'Module controls', 'href' => 'index.php?page=modules', 'svg' => '<rect x="1" y="5" width="22" height="14" rx="7"/><circle cx="16" cy="12" r="3"/>'],
        ['label' => 'Audit log',       'href' => 'index.php?page=audit',   'svg' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>'],
        ['label' => 'Security',        'href' => 'index.php?page=security','svg' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
    ],
];

require dirname(__DIR__) . '/dashboard/partials/layout-start.php';
require __DIR__ . '/partials/api-client.php';

$pageFile = __DIR__ . '/pages/' . $activeSlug . '.php';
if (preg_match('/^[a-z0-9-]+$/', $activeSlug) && is_file($pageFile)) {
    require $pageFile;
} else {
?>
<div class="nv-stage-blank">
    <span class="nv-stage-blank__badge">
        <?= htmlspecialchars($activeGroup . ' / ' . $activeLabel, ENT_QUOTES, 'UTF-8') ?>
    </span>
    <h2><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></h2>
    <p>
        This Administration module is queued in the next build phase. Use the sidebar or <strong>&#8984;K</strong> quick search to return to <strong>Executive overview</strong>.
    </p>
    <a href="index.php?page=overview" class="nv-pbtn nv-pbtn--add" style="margin-top:14px;height:40px;padding:0 18px">Back to Executive overview</a>
</div>
<?php
}

require dirname(__DIR__) . '/dashboard/partials/layout-end.php';
