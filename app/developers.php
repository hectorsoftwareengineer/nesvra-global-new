<?php

declare(strict_types=1);
$pageTitle = 'NESVRA API Documentation';

$docGroups = [
    'Getting Started' => [
        'overview'        => ['label' => 'Introduction',    'eyebrow' => 'Getting Started'],
        'getting-started' => ['label' => 'Quickstart',      'eyebrow' => 'Getting Started'],
        'authentication'  => ['label' => 'Authentication',  'eyebrow' => 'Getting Started'],
    ],
    'API Reference' => [
        'reference' => ['label' => 'Endpoints',            'eyebrow' => 'API Reference'],
        'webhooks'  => ['label' => 'Webhooks',             'eyebrow' => 'API Reference'],
        'errors'    => ['label' => 'Errors & rate limits', 'eyebrow' => 'API Reference'],
    ],
    'Tools & Guides' => [
        'sandbox' => ['label' => 'Live sandbox',  'eyebrow' => 'Tools & Guides'],
        'sdks'    => ['label' => 'Code examples', 'eyebrow' => 'Tools & Guides'],
        'status'  => ['label' => 'API status',    'eyebrow' => 'Tools & Guides'],
    ],
];

$flatDocs = [];
foreach ($docGroups as $items) {
    foreach ($items as $k => $v) {
        $flatDocs[$k] = $v['label'];
    }
}
$activeDoc = isset($flatDocs[$_GET['doc'] ?? '']) ? (string) $_GET['doc'] : 'overview';

$endpoints = [
    ['method' => 'GET',  'path' => '/v1/esim/plans',         'mod' => 'eSIM',      'purpose' => 'List country, regional and global eSIM plans',            'idem' => false, 'resp' => '{"data":[{"id":"ESM-FR5","name":"France 5 GB","data_gb":5,"days":15,"price":{"amount":"11.00","currency":"USD"}}]}'],
    ['method' => 'GET',  'path' => '/v1/products',           'mod' => 'Catalogue', 'purpose' => 'Browse gift cards, gaming codes and software licences',     'idem' => false, 'resp' => '{"data":[{"id":"PRD-AMZ","slug":"amazon-gift-card","name":"Amazon Gift Card","currency":"USD"}]}'],
    ['method' => 'POST', 'path' => '/v1/orders',             'mod' => 'Orders',    'purpose' => 'Create an idempotent order for digital goods or recharge',  'idem' => true,  'resp' => '{"reference":"ORD-7Q2K9A","status":"pending","total":{"amount":"25.00","currency":"USD"}}'],
    ['method' => 'GET',  'path' => '/v1/orders/{reference}', 'mod' => 'Orders',    'purpose' => 'Retrieve order status and masked delivery code',            'idem' => false, 'resp' => '{"reference":"ORD-7Q2K9A","status":"completed","delivered_at":"2026-12-21T15:00:00Z"}'],
    ['method' => 'POST', 'path' => '/v1/airtime/lookup',     'mod' => 'Airtime',   'purpose' => 'Detect carrier and denominations for a phone number',       'idem' => false, 'resp' => '{"country":"NG","operator":"MTN Nigeria","prefix_match":true}'],
    ['method' => 'POST', 'path' => '/v1/bills/verify',       'mod' => 'Bills',     'purpose' => 'Verify meter, smartcard or account name before paying',     'idem' => false, 'resp' => '{"verified":true,"account_name":"Demo Household","biller":"Ikeja Electric"}'],
    ['method' => 'POST', 'path' => '/v1/webhooks/endpoints', 'mod' => 'Webhooks',  'purpose' => 'Register a signed HTTPS URL for order status callbacks',    'idem' => true,  'resp' => '{"id":"WH-9012","url":"https://app.example.com/webhooks/nesvra","status":"active"}'],
];

$methodClasses = [
    'GET'    => 'bg-sky-50 text-sky-700',
    'POST'   => 'bg-emerald-50 text-emerald-700',
    'PATCH'  => 'bg-amber-50 text-amber-700',
    'DELETE' => 'bg-rose-50 text-rose-700',
];

$statusComponents = [
    ['name' => 'Catalogue API',      'uptime' => '99.98%'],
    ['name' => 'Orders & Delivery',  'uptime' => '99.96%'],
    ['name' => 'Airtime & Data',     'uptime' => '99.94%'],
    ['name' => 'eSIM Provisioning',  'uptime' => '99.97%'],
    ['name' => 'Webhook Dispatcher', 'uptime' => '99.99%'],
    ['name' => 'Sandbox Gateway',    'uptime' => '100.00%'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white font-body text-[#1F2328] antialiased">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <!-- Clean 3-Column Documentation Shell (Chatwoot / Mintlify Pattern) -->
    <div id="app" data-dev-portal data-initial-doc="<?= htmlspecialchars($activeDoc, ENT_QUOTES, 'UTF-8') ?>" class="flex min-h-screen w-full flex-col pt-[88px] lg:flex-row">

        <!-- =========================================================
             MOBILE DOCS SUB-BAR (Hidden on Desktop)
             ========================================================= -->
        <div class="sticky top-[80px] z-20 flex h-12 items-center justify-between border-b border-[#EAECEF] bg-white/95 px-4 backdrop-blur-sm lg:hidden">
            <span class="rounded bg-[#F3F4F6] px-2 py-0.5 text-[11px] font-semibold text-slate-700">API Docs</span>
            <button type="button" data-dev-mobile-toggle class="cursor-pointer rounded-md border border-[#E5E7EB] px-2.5 py-1 text-xs font-medium text-dark">Topics</button>
        </div>

        <!-- =========================================================
             COLUMN 1: LEFT STICKY SIDEBAR (264px, crisp hairline divider)
             ========================================================= -->
        <aside
            data-dev-sidebar
            class="hidden w-full shrink-0 border-b border-[#EAECEF] bg-white lg:sticky lg:top-[88px] lg:flex lg:h-[calc(100vh-88px)] lg:w-[264px] lg:flex-col lg:border-b-0 lg:border-r"
        >
            <!-- Docs Label -->
            <div class="hidden h-12 items-center justify-between px-5 lg:flex">
                <span class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500">API Docs</span>
                <span class="rounded bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">v1</span>
            </div>

            <!-- Search with ⌘K shortcut -->
            <div class="px-4 pt-3 pb-4 lg:pt-0">
                <label for="dev-doc-search" class="sr-only">Search documentation</label>
                <div class="flex items-center gap-2 rounded-lg border border-[#E5E7EB] bg-[#FAFBFB] px-3 py-1.5 text-sm focus-within:border-[#2F5BFF] focus-within:bg-white">
                    <i class="ri-search-line text-sm text-slate-400"></i>
                    <input
                        id="dev-doc-search"
                        data-dev-search
                        type="search"
                        placeholder="Search..."
                        class="w-full bg-transparent text-[13px] text-dark placeholder:text-slate-400 focus:outline-none"
                    >
                    <kbd class="hidden rounded border border-slate-200 bg-white px-1.5 py-0.5 font-sans text-[10px] font-medium text-slate-400 sm:inline">⌘K</kbd>
                </div>
            </div>

            <!-- Flat Grouped Navigation Tree (Left vertical blue line active indicator) -->
            <nav aria-label="Documentation topics" class="flex-1 overflow-y-auto px-4 pb-8">
                <?php foreach ($docGroups as $groupTitle => $items): ?>
                    <div class="mb-6" data-dev-nav-group>
                        <p class="mb-2 px-2.5 text-[12px] font-semibold text-[#111827]">
                            <?= htmlspecialchars($groupTitle, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <ul class="space-y-0.5 border-l border-[#EAECEF]">
                            <?php foreach ($items as $slug => $meta): ?>
                                <?php $on = $slug === $activeDoc; ?>
                                <li data-dev-nav-item data-hay="<?= htmlspecialchars(strtolower($meta['label'] . ' ' . $groupTitle), ENT_QUOTES, 'UTF-8') ?>">
                                    <button
                                        type="button"
                                        data-dev-tab="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                                        class="-ml-px flex w-full cursor-pointer items-center border-l-2 py-1.5 pl-3.5 pr-2 text-left text-[13.5px] transition <?= $on ? 'border-[#2F5BFF] font-medium text-[#2F5BFF]' : 'border-transparent text-[#4B5563] hover:border-slate-300 hover:text-[#111827]' ?>"
                                    >
                                        <span><?= htmlspecialchars($meta['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>

                <div class="mt-4 border-t border-[#EAECEF] pt-4 text-[12px]">
                    <a href="index.php" class="flex items-center gap-2 px-2.5 py-1.5 text-slate-500 transition hover:text-dark">
                        <i class="ri-home-5-line text-sm"></i>
                        <span>Back to NESVRA home</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- =========================================================
             COLUMN 2: CLEAN CENTER READING CANVAS (Zero Card Soup)
             ========================================================= -->
        <main class="min-w-0 flex-1 px-6 py-10 sm:px-10 lg:px-16 lg:py-14">
            <div class="mx-auto max-w-[740px]">

                <!-- OVERVIEW -->
                <article data-dev-panel="overview" class="<?= $activeDoc === 'overview' ? '' : 'hidden ' ?>space-y-7">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Getting Started</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">
                            Introduction to NESVRA APIs
                        </h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Learn how to integrate gift cards, airtime, mobile data, eSIM plans and bill payments using our REST API and signed webhooks.
                        </p>
                    </header>

                    <p class="text-[15px] leading-7 text-[#374151]">
                        Welcome to the NESVRA developer documentation. Whether you are adding digital products to a mobile app, automating corporate rewards, or connecting a retail point-of-sale, our APIs give you one consistent catalogue with idempotent ordering and predictable delivery callbacks.
                    </p>

                    <ul class="list-disc space-y-2.5 pl-5 text-[15px] leading-7 text-[#374151]">
                        <li><strong>Catalogue APIs</strong> — List gift cards, gaming codes, software licences and eSIM plans with region availability and currency pricing.</li>
                        <li><strong>Order APIs</strong> — Place idempotent orders using an <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px] text-[#111827]">Idempotency-Key</code> header so network retries never duplicate charges.</li>
                        <li><strong>Webhook Events</strong> — Receive HMAC-SHA256 signed notifications whenever an order completes, fails, or changes status.</li>
                    </ul>

                    <hr class="border-[#EAECEF]">

                    <section id="ov-principles" data-toc-label="Design principles" class="space-y-3">
                        <h2 class="font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827]">Design principles</h2>
                        <ul class="list-disc space-y-2 pl-5 text-[15px] leading-7 text-[#374151]">
                            <li>REST over HTTPS with UTF-8 JSON payloads.</li>
                            <li>Versioned URL paths starting at <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">/v1</code>.</li>
                            <li>Money is represented as string amounts paired with explicit ISO currency codes.</li>
                            <li>Sandbox keys start with <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">nv_test_</code>; live keys start with <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">nv_live_</code>.</li>
                        </ul>
                    </section>

                    <hr class="border-[#EAECEF]">

                    <section id="ov-example" data-toc-label="Example request" class="space-y-3">
                        <h2 class="font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827]">Example request</h2>
                        <p class="text-[15px] leading-7 text-[#374151]">List available travel eSIM plans for France using your sandbox key:</p>
                        <div class="overflow-hidden rounded-lg border border-[#EAECEF] bg-[#0F172A]">
                            <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-[12px] text-slate-400">
                                <span>cURL</span>
                                <button type="button" data-copy-target="ov-code" class="cursor-pointer font-medium text-slate-300 hover:text-white">Copy</button>
                            </div>
                            <pre id="ov-code" class="overflow-x-auto p-4 font-mono text-[13px] leading-relaxed text-slate-200">curl https://api.example.com/v1/esim/plans?country=FR \
  -H "Authorization: Bearer nv_test_****"

# 200 OK
{
  "data": [{
    "id": "ESM-FR5",
    "name": "France 5 GB",
    "data_gb": 5,
    "days": 15,
    "price": { "amount": "11.00", "currency": "USD" }
  }],
  "meta": { "page": 1, "per_page": 20 }
}</pre>
                        </div>
                    </section>
                </article>

                <!-- QUICKSTART -->
                <article data-dev-panel="getting-started" class="<?= $activeDoc === 'getting-started' ? '' : 'hidden ' ?>space-y-7">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Getting Started</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Quickstart</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Go from sandbox signup to your first verified digital order in six steps.
                        </p>
                    </header>

                    <ol class="list-decimal space-y-4 pl-5 text-[15px] leading-7 text-[#374151]">
                        <li><strong>Create a sandbox application</strong> inside your NESVRA developer workspace.</li>
                        <li><strong>Copy your test key</strong> (<code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">nv_test_</code>). Keys are shown only once, so store them in environment variables.</li>
                        <li><strong>Query the catalogue</strong> with <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">GET /v1/products</code> or <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">GET /v1/esim/plans</code>.</li>
                        <li><strong>Submit a test order</strong> using <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">POST /v1/orders</code> with a unique <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">Idempotency-Key</code>.</li>
                        <li><strong>Register a webhook URL</strong> and verify the HMAC-SHA256 signature header.</li>
                        <li><strong>Request production access</strong> once your sandbox integration checklist passes review.</li>
                    </ol>
                </article>

                <!-- AUTHENTICATION -->
                <article data-dev-panel="authentication" class="<?= $activeDoc === 'authentication' ? '' : 'hidden ' ?>space-y-7">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Getting Started</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Authentication</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Authenticate every request using a Bearer secret key in the <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-sm">Authorization</code> header.
                        </p>
                    </header>

                    <p class="text-[15px] leading-7 text-[#374151]">
                        Never commit secret API keys to public repositories or embed them in browser JavaScript or mobile app binaries. Always call NESVRA from your backend server.
                    </p>

                    <hr class="border-[#EAECEF]">

                    <section id="auth-scopes" data-toc-label="Permission scopes" class="space-y-3">
                        <h2 class="font-heading text-2xl font-semibold text-[#111827]">Permission scopes</h2>
                        <ul class="list-disc space-y-2 pl-5 text-[15px] leading-7 text-[#374151]">
                            <li><code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">catalogue.read</code> — Browse products, pricing and eSIM plans.</li>
                            <li><code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">orders.read</code> — Check status and retrieve order receipts.</li>
                            <li><code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">orders.write</code> — Create new idempotent orders.</li>
                            <li><code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">webhooks.manage</code> — Register and rotate webhook endpoints.</li>
                        </ul>
                    </section>
                </article>

                <!-- API REFERENCE -->
                <article data-dev-panel="reference" class="<?= $activeDoc === 'reference' ? '' : 'hidden ' ?>space-y-6">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">API Reference</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Endpoints</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Expand any endpoint below to inspect authentication, idempotency requirements and sample JSON output.
                        </p>
                    </header>

                    <div>
                        <input
                            data-dev-ep-filter
                            type="search"
                            placeholder="Filter endpoints by path or module..."
                            class="w-full max-w-sm rounded-lg border border-[#E5E7EB] bg-[#FAFBFB] px-3.5 py-2 text-sm text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div class="divide-y divide-[#EAECEF] border-y border-[#EAECEF]" data-dev-ep-list>
                        <?php foreach ($endpoints as $ep): ?>
                            <?php $mCls = $methodClasses[$ep['method']] ?? 'bg-slate-100 text-slate-700'; ?>
                            <details
                                data-dev-ep-item
                                data-hay="<?= htmlspecialchars(strtolower($ep['method'] . ' ' . $ep['path'] . ' ' . $ep['mod'] . ' ' . $ep['purpose']), ENT_QUOTES, 'UTF-8') ?>"
                                class="group py-4"
                            >
                                <summary class="flex cursor-pointer list-none flex-wrap items-center gap-3">
                                    <span class="rounded px-2 py-0.5 font-mono text-[11px] font-bold <?= $mCls ?>"><?= $ep['method'] ?></span>
                                    <code class="font-mono text-[14px] font-semibold text-[#111827]"><?= htmlspecialchars($ep['path'], ENT_QUOTES, 'UTF-8') ?></code>
                                    <span class="text-[13px] text-[#6B7280]"><?= htmlspecialchars($ep['purpose'], ENT_QUOTES, 'UTF-8') ?></span>
                                </summary>
                                <div class="mt-4 space-y-3 pl-1">
                                    <p class="text-xs text-[#6B7280]">
                                        <strong>Module:</strong> <?= htmlspecialchars($ep['mod'], ENT_QUOTES, 'UTF-8') ?> &middot;
                                        <strong>Idempotency-Key:</strong> <?= $ep['idem'] ? 'Required' : 'Optional' ?>
                                    </p>
                                    <pre class="overflow-x-auto rounded-lg bg-[#0F172A] p-4 font-mono text-[12px] leading-relaxed text-emerald-300"><?= htmlspecialchars($ep['resp'], ENT_QUOTES, 'UTF-8') ?></pre>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </article>

                <!-- WEBHOOKS -->
                <article data-dev-panel="webhooks" class="<?= $activeDoc === 'webhooks' ? '' : 'hidden ' ?>space-y-7">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">API Reference</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Webhooks</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Verify webhook authenticity before updating orders in your database.
                        </p>
                    </header>

                    <p class="text-[15px] leading-7 text-[#374151]">
                        Every delivery includes <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">X-Nesvra-Timestamp</code> and <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">X-Nesvra-Signature</code>. Compute HMAC-SHA256 over <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px]">timestamp + "." + rawBody</code> and reject deliveries older than 5 minutes.
                    </p>

                    <div class="overflow-hidden rounded-lg border border-[#EAECEF] bg-[#0F172A]">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-[12px] text-slate-400">
                            <span>PHP</span>
                            <button type="button" data-copy-target="wh-code" class="cursor-pointer font-medium text-slate-300 hover:text-white">Copy</button>
                        </div>
                        <pre id="wh-code" class="overflow-x-auto p-4 font-mono text-[13px] leading-relaxed text-slate-200">$payload = file_get_contents('php://input');
$ts = $_SERVER['HTTP_X_NESVRA_TIMESTAMP'] ?? '';
$sig = $_SERVER['HTTP_X_NESVRA_SIGNATURE'] ?? '';

$expected = hash_hmac('sha256', $ts . '.' . $payload, getenv('NESVRA_WEBHOOK_SECRET'));
if (!hash_equals($expected, $sig)) {
    http_response_code(400);
    exit('Invalid signature');
}
http_response_code(200);</pre>
                    </div>
                </article>

                <!-- ERRORS & RATE LIMITS -->
                <article data-dev-panel="errors" class="<?= $activeDoc === 'errors' ? '' : 'hidden ' ?>space-y-7">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">API Reference</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Errors &amp; rate limits</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Default sandbox limit is <strong>120 requests per minute</strong> per key. Throttled responses return <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-sm">Retry-After</code>.
                        </p>
                    </header>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-[14px]">
                            <thead>
                                <tr class="border-b border-[#EAECEF] text-[12px] font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-2.5 pr-4">Status</th>
                                    <th class="py-2.5 pr-4">Code</th>
                                    <th class="py-2.5">Meaning</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EAECEF] text-[#374151]">
                                <tr><td class="py-3 pr-4 font-mono font-semibold">400</td><td class="py-3 pr-4 font-mono text-[13px]">bad_request</td><td class="py-3">Malformed JSON or missing required parameter.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">401</td><td class="py-3 pr-4 font-mono text-[13px]">unauthenticated</td><td class="py-3">Missing or invalid Bearer API key.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">403</td><td class="py-3 pr-4 font-mono text-[13px]">forbidden</td><td class="py-3">Key lacks required scope or module access.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">409</td><td class="py-3 pr-4 font-mono text-[13px]">price_changed</td><td class="py-3">Catalogue price changed since quote. Re-verify.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">422</td><td class="py-3 pr-4 font-mono text-[13px]">validation_failed</td><td class="py-3">Phone number prefix or payload failed validation.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">429</td><td class="py-3 pr-4 font-mono text-[13px]">rate_limited</td><td class="py-3">Rate limit exceeded. Back off using Retry-After.</td></tr>
                                <tr><td class="py-3 pr-4 font-mono font-semibold">504</td><td class="py-3 pr-4 font-mono text-[13px]">upstream_timeout</td><td class="py-3">Outcome unknown. Check order status before retry.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                <!-- LIVE SANDBOX -->
                <article data-dev-panel="sandbox" class="<?= $activeDoc === 'sandbox' ? '' : 'hidden ' ?>space-y-6">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Tools &amp; Guides</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Live sandbox</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Test phone numbers ending in <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-sm">0001–0004</code> trigger deterministic API responses without moving funds.
                        </p>
                    </header>

                    <div class="overflow-hidden rounded-xl border border-[#EAECEF] bg-[#0F172A] text-white">
                        <div class="flex flex-wrap items-center gap-2 border-b border-white/10 px-4 py-3">
                            <button type="button" data-sb-preset="success" class="cursor-pointer rounded-full bg-brand-orange px-3 py-1 text-xs font-medium text-white">0001 Success</button>
                            <button type="button" data-sb-preset="failed"  class="cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-slate-300 hover:bg-white/20">0002 Failed</button>
                            <button type="button" data-sb-preset="pending" class="cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-slate-300 hover:bg-white/20">0003 Pending</button>
                            <button type="button" data-sb-preset="timeout" class="cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-slate-300 hover:bg-white/20">0004 Timeout</button>
                            <button type="button" data-sb-preset="esim"    class="cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-slate-300 hover:bg-white/20">GET eSIM</button>
                        </div>

                        <div class="flex flex-col gap-3 border-b border-white/10 px-4 py-3 sm:flex-row sm:items-center">
                            <div class="flex flex-1 items-center gap-2 font-mono text-xs text-slate-200">
                                <span data-sb-method class="rounded bg-emerald-500/20 px-2 py-0.5 font-bold text-emerald-300">POST</span>
                                <code data-sb-url class="truncate">https://api.example.com/v1/orders</code>
                            </div>
                            <button type="button" data-sb-send class="cursor-pointer rounded-lg bg-[#2F5BFF] px-4 py-1.5 text-xs font-medium text-white hover:bg-[#1E44D9]">Send request</button>
                        </div>

                        <div class="grid grid-cols-1 divide-y divide-white/10 md:grid-cols-2 md:divide-y-0 md:divide-x">
                            <div class="p-4">
                                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Request body</p>
                                <textarea data-sb-body rows="8" spellcheck="false" class="w-full rounded bg-black/30 p-3 font-mono text-xs leading-relaxed text-sky-200 focus:outline-none">{
  "product": "airtime-ng-mtn",
  "recipient_phone": "+2348031230001",
  "amount": "10.00",
  "currency": "USD"
}</textarea>
                            </div>
                            <div class="p-4">
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Response</span>
                                    <div class="flex items-center gap-2">
                                        <span data-sb-status class="rounded-full bg-white/10 px-2 py-0.5 font-mono text-[10px] font-bold text-slate-300">Ready</span>
                                        <span data-sb-latency class="font-mono text-[10px] text-slate-400"></span>
                                    </div>
                                </div>
                                <pre id="sb-resp-out" data-sb-response class="h-[168px] overflow-auto rounded bg-black/30 p-3 font-mono text-xs leading-relaxed text-emerald-300">// Click "Send request" to simulate.</pre>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- CODE EXAMPLES -->
                <article data-dev-panel="sdks" class="<?= $activeDoc === 'sdks' ? '' : 'hidden ' ?>space-y-6">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Tools &amp; Guides</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">Code examples</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            Copy-ready examples for creating an idempotent order across languages.
                        </p>
                    </header>

                    <div class="overflow-hidden rounded-lg border border-[#EAECEF] bg-[#0F172A] text-slate-200">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2.5 text-xs">
                            <div class="flex items-center gap-2">
                                <button type="button" data-sdk-tab="curl" class="cursor-pointer rounded bg-white/15 px-2.5 py-1 font-medium text-white">cURL</button>
                                <button type="button" data-sdk-tab="php"  class="cursor-pointer rounded px-2.5 py-1 font-medium text-slate-400 hover:text-white">PHP</button>
                                <button type="button" data-sdk-tab="node" class="cursor-pointer rounded px-2.5 py-1 font-medium text-slate-400 hover:text-white">Node.js</button>
                            </div>
                            <button type="button" data-sdk-copy class="cursor-pointer font-medium text-slate-300 hover:text-white">Copy</button>
                        </div>
                        <pre data-sdk-code="curl" class="overflow-x-auto p-4 font-mono text-[13px] leading-relaxed">curl -X POST https://api.example.com/v1/orders \
  -H "Authorization: Bearer nv_test_****" \
  -H "Idempotency-Key: 6f1c2a1e-9d3b-4b1e-8f7e" \
  -H "Content-Type: application/json" \
  -d '{"product":"europe-10gb-30-days","recipient":{"email":"ada@example.com"}}'</pre>
                        <pre data-sdk-code="php" class="hidden overflow-x-auto p-4 font-mono text-[13px] leading-relaxed">$ch = curl_init('https://api.example.com/v1/orders');
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => [
    'Authorization: Bearer ' . getenv('NESVRA_API_KEY'),
    'Idempotency-Key: ' . bin2hex(random_bytes(16)),
    'Content-Type: application/json',
  ],
  CURLOPT_POSTFIELDS => json_encode([
    'product' => 'europe-10gb-30-days',
    'recipient' => ['email' => 'ada@example.com'],
  ]),
]);
$response = curl_exec($ch);</pre>
                        <pre data-sdk-code="node" class="hidden overflow-x-auto p-4 font-mono text-[13px] leading-relaxed">const res = await fetch('https://api.example.com/v1/orders', {
  method: 'POST',
  headers: {
    Authorization: `Bearer ${process.env.NESVRA_API_KEY}`,
    'Idempotency-Key': crypto.randomUUID(),
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    product: 'europe-10gb-30-days',
    recipient: { email: 'ada@example.com' },
  }),
});
const order = await res.json();</pre>
                    </div>
                </article>

                <!-- API STATUS -->
                <article data-dev-panel="status" class="<?= $activeDoc === 'status' ? '' : 'hidden ' ?>space-y-6">
                    <header>
                        <p class="text-[13px] font-medium text-[#2F5BFF]">Tools &amp; Guides</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-[36px]">API status</h1>
                        <p class="mt-3 text-[16px] leading-relaxed text-[#4B5563]">
                            All sandbox and production components are currently operational.
                        </p>
                    </header>

                    <div class="divide-y divide-[#EAECEF] border-y border-[#EAECEF]">
                        <?php foreach ($statusComponents as $sc): ?>
                            <div class="flex items-center justify-between py-3.5 text-[14px]">
                                <span class="font-medium text-[#111827]"><?= htmlspecialchars($sc['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <div class="flex items-center gap-4 text-[13px]">
                                    <span class="text-slate-500"><?= htmlspecialchars($sc['uptime'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>Operational
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>

            </div>
        </main>

        <!-- =========================================================
             COLUMN 3: RIGHT STICKY "ON THIS PAGE" TOC (Chatwoot Reference)
             ========================================================= -->
        <aside class="hidden w-[220px] shrink-0 py-14 pr-8 xl:block">
            <div class="sticky top-[112px]">
                <p class="mb-3 flex items-center gap-1.5 text-[12px] font-semibold text-[#111827]">
                    <i class="ri-align-left text-sm text-slate-400"></i>
                    <span>On this page</span>
                </p>
                <ul data-dev-toc class="space-y-2 border-l border-[#EAECEF] text-[13px]"></ul>
            </div>
        </aside>

    </div>

    <script src="assets/js/main.js?v=<?= file_exists(__DIR__ . '/assets/js/main.js') ? filemtime(__DIR__ . '/assets/js/main.js') : '1' ?>"></script>
</body>

</html>
