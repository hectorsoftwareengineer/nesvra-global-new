<?php

declare(strict_types=1);

// Real catalogue eSIM plans mirroring core/data/catalogue.php (21 plans: 12 Local, 7 Regional, 2 Global)
$allEsimPlans = [
    ['slug' => 'usa-5gb-15-days',           'name' => 'United States 5 GB',          'destination' => 'United States',        'scope' => 'country',  'target' => 'US',            'data_gb' => 5,  'days' => 15, 'price' => 13, 'networks' => ['Liberty Wireless', 'Prairie Mobile'], 'five_g' => true,  'hotspot' => true],
    ['slug' => 'usa-20gb-30-days',          'name' => 'United States 20 GB',         'destination' => 'United States',        'scope' => 'country',  'target' => 'US',            'data_gb' => 20, 'days' => 30, 'price' => 34, 'networks' => ['Liberty Wireless', 'Prairie Mobile'], 'five_g' => true,  'hotspot' => true],
    ['slug' => 'uk-3gb-7-days',             'name' => 'United Kingdom 3 GB',         'destination' => 'United Kingdom',       'scope' => 'country',  'target' => 'GB',            'data_gb' => 3,  'days' => 7,  'price' => 7,  'networks' => ['Albion Mobile', 'Thames Telecom'],    'five_g' => true,  'hotspot' => true],
    ['slug' => 'uk-10gb-30-days',           'name' => 'United Kingdom 10 GB',        'destination' => 'United Kingdom',       'scope' => 'country',  'target' => 'GB',            'data_gb' => 10, 'days' => 30, 'price' => 18, 'networks' => ['Albion Mobile', 'Thames Telecom'],    'five_g' => true,  'hotspot' => true],
    ['slug' => 'france-5gb-15-days',        'name' => 'France 5 GB',                 'destination' => 'France',               'scope' => 'country',  'target' => 'FR',            'data_gb' => 5,  'days' => 15, 'price' => 11, 'networks' => ['Seine Mobile'],                       'five_g' => true,  'hotspot' => true],
    ['slug' => 'uae-3gb-7-days',            'name' => 'United Arab Emirates 3 GB',   'destination' => 'United Arab Emirates', 'scope' => 'country',  'target' => 'AE',            'data_gb' => 3,  'days' => 7,  'price' => 14, 'networks' => ['Falcon Mobile'],                      'five_g' => true,  'hotspot' => true],
    ['slug' => 'nigeria-5gb-30-days',       'name' => 'Nigeria 5 GB',                'destination' => 'Nigeria',              'scope' => 'country',  'target' => 'NG',            'data_gb' => 5,  'days' => 30, 'price' => 16, 'networks' => ['NovaTel Nigeria', 'Kora Mobile'],     'five_g' => false, 'hotspot' => true],
    ['slug' => 'kenya-3gb-15-days',         'name' => 'Kenya 3 GB',                  'destination' => 'Kenya',                'scope' => 'country',  'target' => 'KE',            'data_gb' => 3,  'days' => 15, 'price' => 12, 'networks' => ['Savanna Mobile'],                     'five_g' => false, 'hotspot' => true],
    ['slug' => 'japan-10gb-15-days',        'name' => 'Japan 10 GB',                 'destination' => 'Japan',                'scope' => 'country',  'target' => 'JP',            'data_gb' => 10, 'days' => 15, 'price' => 22, 'networks' => ['Partner network'],                    'five_g' => true,  'hotspot' => true],
    ['slug' => 'turkiye-5gb-15-days',       'name' => 'Türkiye 5 GB',                'destination' => 'Türkiye',              'scope' => 'country',  'target' => 'TR',            'data_gb' => 5,  'days' => 15, 'price' => 12, 'networks' => ['Bosphorus Cell'],                     'five_g' => true,  'hotspot' => true],
    ['slug' => 'south-africa-5gb-30-days',  'name' => 'South Africa 5 GB',           'destination' => 'South Africa',         'scope' => 'country',  'target' => 'ZA',            'data_gb' => 5,  'days' => 30, 'price' => 15, 'networks' => ['Protea Mobile', 'Cape Connect'],      'five_g' => true,  'hotspot' => true],
    ['slug' => 'ghana-3gb-15-days',         'name' => 'Ghana 3 GB',                  'destination' => 'Ghana',                'scope' => 'country',  'target' => 'GH',            'data_gb' => 3,  'days' => 15, 'price' => 11, 'networks' => ['NovaTel Ghana'],                      'five_g' => false, 'hotspot' => true],

    ['slug' => 'europe-10gb-30-days',       'name' => 'Europe 10 GB',                'destination' => 'Europe',               'scope' => 'regional', 'target' => 'europe',        'data_gb' => 10, 'days' => 30, 'price' => 24, 'networks' => ['35 European countries'],              'five_g' => true,  'hotspot' => true],
    ['slug' => 'europe-unlimited-15-days',  'name' => 'Europe Unlimited (fair use)', 'destination' => 'Europe',               'scope' => 'regional', 'target' => 'europe',        'data_gb' => 0,  'days' => 15, 'price' => 49, 'networks' => ['35 European countries'],              'five_g' => true,  'hotspot' => true],
    ['slug' => 'africa-5gb-30-days',        'name' => 'Africa 5 GB',                 'destination' => 'Africa',               'scope' => 'regional', 'target' => 'africa',        'data_gb' => 5,  'days' => 30, 'price' => 39, 'networks' => ['18 African markets'],                 'five_g' => false, 'hotspot' => true],
    ['slug' => 'asia-8gb-30-days',          'name' => 'Asia 8 GB',                   'destination' => 'Asia',                 'scope' => 'regional', 'target' => 'asia',          'data_gb' => 8,  'days' => 30, 'price' => 29, 'networks' => ['14 Asian destinations'],              'five_g' => true,  'hotspot' => true],
    ['slug' => 'middle-east-5gb-15-days',   'name' => 'Middle East 5 GB',            'destination' => 'Middle East',          'scope' => 'regional', 'target' => 'middle-east',   'data_gb' => 5,  'days' => 15, 'price' => 27, 'networks' => ['9 Middle East markets'],              'five_g' => true,  'hotspot' => true],
    ['slug' => 'latin-america-6gb-30-days', 'name' => 'Latin America 6 GB',          'destination' => 'Latin America',        'scope' => 'regional', 'target' => 'latin-america', 'data_gb' => 6,  'days' => 30, 'price' => 31, 'networks' => ['12 Latin American markets'],          'five_g' => false, 'hotspot' => true],
    ['slug' => 'north-america-10gb-30-days','name' => 'North America 10 GB',         'destination' => 'North America',        'scope' => 'regional', 'target' => 'north-america', 'data_gb' => 10, 'days' => 30, 'price' => 32, 'networks' => ['US, Canada & Mexico'],                'five_g' => true,  'hotspot' => true],

    ['slug' => 'global-3gb-15-days',        'name' => 'Global 3 GB',                 'destination' => 'Global',               'scope' => 'global',   'target' => 'global',        'data_gb' => 3,  'days' => 15, 'price' => 25, 'networks' => ['120+ destinations'],                  'five_g' => false, 'hotspot' => true],
    ['slug' => 'global-10gb-60-days',       'name' => 'Global 10 GB',                'destination' => 'Global',               'scope' => 'global',   'target' => 'global',        'data_gb' => 10, 'days' => 60, 'price' => 69, 'networks' => ['120+ destinations'],                  'five_g' => true,  'hotspot' => true],
];

// Attach consistent plan IDs mirroring core/data/catalogue.php
foreach ($allEsimPlans as &$pl) {
    $pl['id'] = 'ESM-' . strtoupper(substr(md5($pl['slug']), 0, 6));
    $pl['href'] = 'esim-plan.php?plan=' . urlencode($pl['slug']);
}
unset($pl);

// Lookup selected plan by ?plan=slug (default to Europe 10 GB so direct preview looks great)
$requestedSlug = (string) ($_GET['plan'] ?? 'europe-10gb-30-days');
$selectedPlan = $allEsimPlans[12];
foreach ($allEsimPlans as $pl) {
    if ($pl['slug'] === $requestedSlug) {
        $selectedPlan = $pl;
        break;
    }
}

// Collect all sibling data tiers for the same destination (Airalo-style in-page package switching)
$siblingPlans = array_values(array_filter(
    $allEsimPlans,
    static fn(array $p): bool => $p['target'] === $selectedPlan['target'] && $p['scope'] === $selectedPlan['scope']
));

// Cross-sell: Regional & Global plans that also cover this trip
$countryToRegion = [
    'US' => 'north-america',
    'GB' => 'europe',
    'FR' => 'europe',
    'TR' => 'europe',
    'AE' => 'middle-east',
    'NG' => 'africa',
    'KE' => 'africa',
    'ZA' => 'africa',
    'GH' => 'africa',
    'JP' => 'asia',
];
$relatedPlans = [];
if ($selectedPlan['scope'] === 'country') {
    $regSlug = $countryToRegion[$selectedPlan['target']] ?? '';
    foreach ($allEsimPlans as $pl) {
        if (($regSlug !== '' && $pl['target'] === $regSlug) || $pl['scope'] === 'global') {
            $relatedPlans[] = $pl;
        }
    }
} elseif ($selectedPlan['scope'] === 'regional') {
    foreach ($allEsimPlans as $pl) {
        if ($pl['scope'] === 'global') {
            $relatedPlans[] = $pl;
        }
    }
} else {
    foreach ($allEsimPlans as $pl) {
        if (in_array($pl['slug'], ['europe-10gb-30-days', 'usa-20gb-30-days', 'asia-8gb-30-days', 'africa-5gb-30-days'], true)) {
            $relatedPlans[] = $pl;
        }
    }
}
$relatedPlans = array_slice($relatedPlans, 0, 4);

$isGlobal = $selectedPlan['scope'] === 'global';
$scopeLabel = [
    'country'  => 'Local eSIMs',
    'regional' => 'Regional eSIMs',
    'global'   => 'Global eSIMs',
][$selectedPlan['scope']] ?? 'eSIMs';
$flagPath = $selectedPlan['scope'] === 'country'
    ? '../assets/img/flags/' . strtolower($selectedPlan['target']) . '.svg'
    : '';
$selGb = (int) $selectedPlan['data_gb'];
$selDataLabel = $selGb > 0 ? $selGb . ' GB' : 'Unlimited*';
$selPerGb = $selGb > 0 ? '$' . number_format($selectedPlan['price'] / $selGb, 2) . ' / GB' : 'Fair use';
$selSpeed = $selectedPlan['five_g'] ? '5G where available' : '4G LTE';

$planFaqs = [
    ['When does the plan validity start?', 'On most plans validity starts when the eSIM first connects to a supported network in your destination. Installing it on Wi-Fi before you travel does not start the clock.'],
    ['Can I top up or buy more data?', 'Top-ups depend on the partner network. When supported, a one-tap top-up option appears directly inside My eSIMs in your NESVRA account.'],
    ['Will I receive a local phone number?', 'No. This is a data-only travel eSIM. Keep your physical SIM active for calls, SMS and WhatsApp on your usual number.'],
    ['Does hotspot / tethering work?', 'Yes. Personal hotspot and tethering are supported on all NESVRA travel eSIM plans at no extra charge.'],
];

$pageTitle = $selectedPlan['name'] . ' eSIM | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-esim-detail class="pb-24 lg:pb-0">

        <!-- =========================================================
             1. ELECTRIC BLUE SKY HERO BLENDING SEAMLESSLY INTO WHITE
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #1E44E3 0%, #2F5BFF 46%, #5B86FF 72%, #DCE8FF 90%, #FFFFFF 100%);"
        >
            <!-- Soft Radial Ambient Depth Behind Headline -->
            <div
                class="pointer-events-none absolute -top-24 left-1/4 h-[380px] w-[580px] -translate-x-1/2 rounded-full bg-[#68A0FF]/35 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Matching Homepage eSIM Geometric SVG Artwork (Luminous Layered Depth) -->
            <div class="pointer-events-none absolute -top-6 -right-10 sm:top-2 sm:right-2 lg:right-12" aria-hidden="true">
                <div class="absolute inset-8 rounded-full bg-[#FFD23F]/22 blur-3xl"></div>
                <svg viewBox="0 0 200 200" class="relative h-56 w-56 rotate-12 opacity-90 drop-shadow-[0_24px_48px_rgba(8,31,92,0.28)] sm:h-68 sm:w-68 lg:h-76 lg:w-76">
                    <path d="M52 26h66l34 34v114a8 8 0 0 1-8 8H52a8 8 0 0 1-8-8V34a8 8 0 0 1 8-8z" fill="#FFD23F"/>
                    <rect x="72" y="86" width="56" height="46" rx="9" fill="#FFFFFF"/>
                    <path d="M72 109h56M100 86v46" stroke="#FFD23F" stroke-width="3.5"/>
                    <circle cx="100" cy="154" r="6" fill="#0B1F5C"/>
                </svg>
            </div>

            <!-- Atmospheric Cloud Horizon Blending Blue Sky Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-75 mix-blend-screen saturate-50"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.48) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                <!-- Breadcrumbs -->
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-white/75">
                    <a href="index.php" class="transition hover:text-white">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="esim.php" class="transition hover:text-white">Travel eSIM</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="esim.php?scope=<?= urlencode($selectedPlan['scope']) ?>" class="transition hover:text-white"><?= htmlspecialchars($scopeLabel, ENT_QUOTES, 'UTF-8') ?></a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-[#FFD23F]"><?= htmlspecialchars($selectedPlan['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                </nav>

                <!-- Destination Title Row -->
                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <?php if ($flagPath !== ''): ?>
                            <img
                                src="<?= htmlspecialchars($flagPath, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($selectedPlan['destination'], ENT_QUOTES, 'UTF-8') ?> flag"
                                class="h-12 w-12 shrink-0 rounded-full object-cover shadow-[0_6px_18px_rgba(8,31,92,0.18)] ring-2 ring-white sm:h-14 sm:w-14"
                            >
                        <?php elseif ($isGlobal): ?>
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-orange text-white shadow-[0_6px_18px_rgba(255,138,0,0.3)] ring-2 ring-white sm:h-14 sm:w-14">
                                <i class="ri-global-line text-2xl"></i>
                            </span>
                        <?php else: ?>
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-royal text-white shadow-[0_6px_18px_rgba(8,31,92,0.22)] ring-2 ring-white sm:h-14 sm:w-14">
                                <i class="ri-earth-line text-2xl"></i>
                            </span>
                        <?php endif; ?>

                        <div>
                            <h1 class="font-heading text-3xl font-semibold leading-tight tracking-[-0.03em] text-white sm:text-4xl">
                                <?= htmlspecialchars($selectedPlan['destination'], ENT_QUOTES, 'UTF-8') ?> eSIM
                            </h1>
                            <p class="mt-1 text-sm font-medium text-white/80">
                                <?= htmlspecialchars(implode(' · ', $selectedPlan['networks']), ENT_QUOTES, 'UTF-8') ?>
                                &bull; Data-only prepaid plan
                            </p>
                        </div>
                    </div>

                    <a href="esim.php" class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition hover:bg-white hover:text-[#2F5BFF]">
                        <i class="ri-arrow-left-line text-sm"></i>
                        <span>All destinations</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. MAIN SPLIT: HARDWARE SIM & SPECS (LEFT) | TIER PICKER & CHECKOUT (RIGHT)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pt-10 pb-20 font-body">
            <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    <!-- LEFT COLUMN (7 cols): Live Hardware SIM Visual + Tabbed Specs & Install Guide (order-2 on mobile so checkout comes first) -->
                    <div class="order-2 space-y-6 lg:order-1 lg:col-span-7 lg:space-y-8">

                        <!-- Live Hardware eSIM Card Visual (Matches esim-card.php aesthetic) -->
                        <div class="sim-wrap">
                            <div class="sim <?= $isGlobal ? 'sim--global text-white' : 'sim--country text-dark' ?> relative overflow-hidden rounded-[28px] p-6 sm:p-9">
                                <div class="sim-print" aria-hidden="true"></div>
                                <div class="sim-edge" aria-hidden="true"></div>

                                <div class="sim-content flex flex-col justify-between gap-6 sm:flex-row sm:items-end sm:gap-8">
                                    <div>
                                        <!-- Gold Metallic Contact Chip -->
                                        <div class="sim-chip mb-5 sm:mb-6" aria-hidden="true"></div>

                                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[0.12em] <?= $isGlobal ? 'bg-white/12 text-white' : 'bg-royal/[0.06] text-royal' ?>">
                                            <i class="ri-sim-card-2-fill text-xs text-brand-orange"></i>
                                            <span>NESVRA Travel eSIM</span>
                                        </span>

                                        <p data-detail-plan-name class="mt-3 font-heading text-2xl font-semibold tracking-[-0.02em] sm:text-3xl">
                                            <?= htmlspecialchars($selectedPlan['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>

                                        <p class="mt-1 text-sm font-medium <?= $isGlobal ? 'text-slate-300' : 'text-soft' ?>">
                                            <?= htmlspecialchars(implode(' · ', $selectedPlan['networks']), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    </div>

                                    <!-- Live Allowance Readout -->
                                    <div class="rounded-2xl border px-5 py-4 text-left sm:text-right <?= $isGlobal
                                        ? 'border-white/10 bg-black/25'
                                        : 'border-[#E6E1D8] bg-[#F7F4EF]' ?>">
                                        <p data-detail-data class="font-heading text-3xl font-semibold leading-none tracking-tight sm:text-4xl">
                                            <?= htmlspecialchars($selDataLabel, ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <p class="mt-1.5 text-xs font-semibold <?= $isGlobal ? 'text-slate-300' : 'text-soft' ?>">
                                            <span data-detail-days><?= (int) $selectedPlan['days'] ?> days</span>
                                            &bull;
                                            <span data-detail-speed-badge><?= $selectedPlan['five_g'] ? '5G' : '4G LTE' ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Unified Details Panel: Specs | How to install (compact on mobile, zero endless scroll) -->
                        <div class="rounded-[28px] border border-slate-200/80 bg-[#F9F9FA] p-5 sm:p-7" data-detail-info-tabs>
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/70 pb-4">
                                <div role="tablist" class="inline-flex rounded-full bg-white p-1 text-xs shadow-2xs ring-1 ring-slate-200/60">
                                    <button type="button" role="tab" data-info-tab="specs" aria-selected="true" class="cursor-pointer rounded-full bg-royal px-4 py-1.5 font-medium text-white transition">Specs &amp; networks</button>
                                    <button type="button" role="tab" data-info-tab="install" aria-selected="false" class="cursor-pointer rounded-full px-4 py-1.5 font-medium text-soft transition hover:text-dark">How to install</button>
                                </div>
                                <span class="text-xs font-medium text-soft">Instant QR delivery</span>
                            </div>

                            <!-- Tab 1: Plan Specifications -->
                            <div data-info-panel="specs" class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <?php
                                $specs = [
                                    ['icon' => 'ri-earth-line',         'label' => 'Coverage',          'val' => $selectedPlan['destination'], 'attr' => ''],
                                    ['icon' => 'ri-signal-tower-line',  'label' => 'Partner networks',  'val' => implode(', ', $selectedPlan['networks']), 'attr' => 'data-detail-networks'],
                                    ['icon' => 'ri-speed-up-line',      'label' => 'Network speed',     'val' => $selSpeed, 'attr' => 'data-detail-speed'],
                                    ['icon' => 'ri-wifi-line',          'label' => 'Hotspot / sharing', 'val' => 'Allowed (no extra fee)', 'attr' => ''],
                                    ['icon' => 'ri-smartphone-line',    'label' => 'Plan type',         'val' => 'Data only (no phone number)', 'attr' => ''],
                                    ['icon' => 'ri-timer-line',         'label' => 'Validity starts',   'val' => 'First network connection', 'attr' => ''],
                                    ['icon' => 'ri-qr-code-line',       'label' => 'Delivery',          'val' => 'Instant QR code + manual key', 'attr' => ''],
                                    ['icon' => 'ri-barcode-line',       'label' => 'Plan ID',           'val' => $selectedPlan['id'], 'attr' => 'data-detail-id'],
                                ];
                                foreach ($specs as $sp):
                                ?>
                                    <div class="flex items-start gap-3 rounded-2xl bg-white p-3.5 shadow-[0_2px_8px_rgba(0,0,0,0.03)]">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#F5F6F9] text-royal">
                                            <i class="<?= htmlspecialchars($sp['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-soft"><?= htmlspecialchars($sp['label'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <p <?= $sp['attr'] ?> class="mt-0.5 text-sm font-semibold text-dark"><?= htmlspecialchars($sp['val'], ENT_QUOTES, 'UTF-8') ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Tab 2: iPhone / Android Setup Instructions -->
                            <div data-info-panel="install" class="mt-5 hidden rounded-2xl bg-white p-5 shadow-[0_2px_8px_rgba(0,0,0,0.03)]" data-install-tabs>
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <h3 class="font-heading text-sm font-semibold text-dark">Choose your device</h3>
                                    <div class="inline-flex rounded-full bg-[#F5F6F9] p-1 text-xs">
                                        <button type="button" data-inst-tab="ios" class="cursor-pointer rounded-full bg-white px-3.5 py-1.5 font-medium text-royal shadow-2xs transition">iPhone</button>
                                        <button type="button" data-inst-tab="android" class="cursor-pointer rounded-full px-3.5 py-1.5 font-medium text-soft transition hover:text-dark">Android</button>
                                    </div>
                                </div>

                                <ol data-inst-panel="ios" class="mt-4 space-y-3 text-sm text-dark">
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">1</span><span>Connect to Wi-Fi and open <strong>Settings &rarr; Mobile Service &rarr; Add eSIM</strong>.</span></li>
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">2</span><span>Choose <strong>Use QR Code</strong> and scan the code emailed to you (or copy the manual SM-DP+ address).</span></li>
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">3</span><span>Label the line <strong>Travel</strong>, keep your home line for calls, and switch on <strong>Data Roaming</strong> when you land.</span></li>
                                </ol>

                                <ol data-inst-panel="android" class="mt-4 hidden space-y-3 text-sm text-dark">
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">1</span><span>Connect to Wi-Fi and open <strong>Settings &rarr; Connections / Network &rarr; SIM Manager</strong>.</span></li>
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">2</span><span>Tap <strong>Add eSIM</strong> and scan the QR code from your NESVRA account or email receipt.</span></li>
                                    <li class="flex items-start gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-royal text-xs font-bold text-white">3</span><span>Set the new eSIM as your mobile data line when you arrive and enable roaming for it only.</span></li>
                                </ol>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN (5 cols): Sticky Scalable Package Picker & Checkout Card (order-1 on mobile!) -->
                    <?php
                    $hasStandard = count(array_filter($siblingPlans, static fn(array $p): bool => (int) $p['data_gb'] > 0)) > 0;
                    $hasUnlimited = count(array_filter($siblingPlans, static fn(array $p): bool => (int) $p['data_gb'] === 0)) > 0;
                    $uniqueDays = array_values(array_unique(array_map(static fn(array $p): int => (int) $p['days'], $siblingPlans)));
                    sort($uniqueDays);
                    ?>
                    <aside class="order-1 lg:sticky lg:top-28 lg:order-2 lg:col-span-5" id="plan-checkout-card">
                        <div class="rounded-[28px] border border-slate-200/80 bg-white p-5 shadow-[0_20px_50px_-18px_rgba(8,31,92,0.16)] sm:p-7">

                            <!-- Package Tier Picker Header -->
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-heading text-base font-semibold text-dark">Choose your data plan</h2>
                                <span class="text-xs font-semibold text-soft"><span data-tier-visible-count><?= count($siblingPlans) ?></span> <?= count($siblingPlans) === 1 ? 'option' : 'options' ?></span>
                            </div>

                            <!-- Scalable Filters (Type & Validity — automatically shown when a destination has multiple options) -->
                            <?php if (($hasStandard && $hasUnlimited) || count($uniqueDays) > 1): ?>
                                <div class="mt-3.5 flex flex-wrap items-center gap-2">
                                    <?php if ($hasStandard && $hasUnlimited): ?>
                                        <div class="inline-flex rounded-full bg-[#F5F6F9] p-1 text-[11px]" role="group" aria-label="Plan type">
                                            <button type="button" data-tier-type-filter="all" class="cursor-pointer rounded-full bg-white px-2.5 py-1 font-medium text-royal shadow-2xs transition">All</button>
                                            <button type="button" data-tier-type-filter="standard" class="cursor-pointer rounded-full px-2.5 py-1 font-medium text-soft transition hover:text-dark">Standard</button>
                                            <button type="button" data-tier-type-filter="unlimited" class="cursor-pointer rounded-full px-2.5 py-1 font-medium text-soft transition hover:text-dark">Unlimited</button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (count($uniqueDays) > 1): ?>
                                        <div class="flex flex-wrap items-center gap-1" role="group" aria-label="Validity filter">
                                            <button type="button" data-tier-days-filter="all" class="cursor-pointer rounded-full border border-royal bg-royal px-2.5 py-1 text-[11px] font-medium text-white transition">All days</button>
                                            <?php foreach ($uniqueDays as $dVal): ?>
                                                <button type="button" data-tier-days-filter="<?= (int) $dVal ?>" class="cursor-pointer rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-soft transition hover:border-royal/40 hover:text-dark"><?= (int) $dVal ?>d</button>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Compact 2-Column Scalable Tier Grid (handles 2 to 15+ plans cleanly) -->
                            <div class="mt-4 grid max-h-[340px] grid-cols-2 gap-2.5 overflow-y-auto pr-0.5">
                                <?php foreach ($siblingPlans as $ti => $tier): ?>
                                    <?php
                                    $isSel = $tier['slug'] === $selectedPlan['slug'];
                                    $tGb = (int) $tier['data_gb'];
                                    $tType = $tGb > 0 ? 'standard' : 'unlimited';
                                    $tData = $tGb > 0 ? $tGb . ' GB' : 'Unlimited*';
                                    $tPerGb = $tGb > 0 ? '$' . number_format($tier['price'] / $tGb, 2) . '/GB' : 'Fair use';
                                    $tSpeed = $tier['five_g'] ? '5G where available' : '4G LTE';
                                    ?>
                                    <button
                                        type="button"
                                        data-tier-btn
                                        data-type="<?= $tType ?>"
                                        data-days-num="<?= (int) $tier['days'] ?>"
                                        data-slug="<?= htmlspecialchars($tier['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-id="<?= htmlspecialchars($tier['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-name="<?= htmlspecialchars($tier['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-data="<?= htmlspecialchars($tData, ENT_QUOTES, 'UTF-8') ?>"
                                        data-days="<?= (int) $tier['days'] ?> days"
                                        data-price="<?= number_format((float) $tier['price'], 2) ?>"
                                        data-per-gb="<?= htmlspecialchars($tPerGb, ENT_QUOTES, 'UTF-8') ?>"
                                        data-speed="<?= htmlspecialchars($tSpeed, ENT_QUOTES, 'UTF-8') ?>"
                                        data-speed-badge="<?= $tier['five_g'] ? '5G' : '4G LTE' ?>"
                                        data-networks="<?= htmlspecialchars(implode(', ', $tier['networks']), ENT_QUOTES, 'UTF-8') ?>"
                                        class="flex cursor-pointer flex-col justify-between rounded-2xl border p-3.5 text-left transition-all duration-200 <?= $isSel ? 'border-royal bg-royal/[0.04] ring-1 ring-royal' : 'border-slate-200/80 bg-[#F9F9FA] hover:border-royal/35 hover:bg-white' ?>"
                                    >
                                        <div>
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="font-heading text-base font-semibold text-dark sm:text-lg"><?= htmlspecialchars($tData, ENT_QUOTES, 'UTF-8') ?></span>
                                                <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-soft ring-1 ring-slate-200/80"><?= (int) $tier['days'] ?>d</span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] font-medium text-soft"><?= htmlspecialchars($tPerGb, ENT_QUOTES, 'UTF-8') ?> &bull; <?= $tier['five_g'] ? '5G' : '4G' ?></p>
                                        </div>

                                        <span class="mt-3 block font-heading text-lg font-semibold text-royal">$<?= number_format((float) $tier['price'], 2) ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <!-- Upfront Checkout Breakdown -->
                            <div class="mt-5 space-y-2 rounded-2xl bg-[#F9F9FA] p-4 text-sm">
                                <div class="flex items-center justify-between text-soft">
                                    <span>Plan price</span>
                                    <span data-detail-sub class="font-semibold text-dark">$<?= number_format((float) $selectedPlan['price'], 2) ?></span>
                                </div>
                                <div class="flex items-center justify-between text-soft">
                                    <span>Service &amp; hidden fees</span>
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Zero markup</span>
                                        <span>$0.00</span>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between border-t border-dashed border-slate-200 pt-2.5">
                                    <span class="font-bold text-dark">Total</span>
                                    <span data-detail-total class="font-heading text-2xl font-semibold text-royal">$<?= number_format((float) $selectedPlan['price'], 2) ?></span>
                                </div>
                            </div>

                            <!-- Required Unlock / Compatibility Confirmation -->
                            <label class="mt-4 flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed text-soft">
                                <input type="checkbox" data-compat-confirm class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 accent-royal">
                                <span>
                                    My phone supports eSIM and is carrier unlocked.
                                    <a href="esim.php#device-compatibility" class="font-semibold text-electric underline underline-offset-2">Check compatibility</a>
                                </span>
                            </label>

                            <p data-compat-warn class="mt-2.5 hidden rounded-xl bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">
                                Please confirm your phone supports eSIM and is unlocked before continuing.
                            </p>

                            <!-- Primary Checkout Actions -->
                            <div class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                                <button
                                    type="button"
                                    data-detail-buy
                                    class="group btn-primary flex-1 justify-center"
                                >
                                    <span>Buy now</span>
                                    <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                                </button>

                                <button
                                    type="button"
                                    data-detail-cart
                                    class="btn-secondary flex-1 justify-center"
                                >
                                    <i class="ri-shopping-cart-2-line text-base leading-none"></i>
                                    <span>Add to cart</span>
                                </button>
                            </div>

                            <p data-detail-feedback class="mt-3 hidden rounded-xl bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800"></p>

                            <!-- Trust Strip -->
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3.5 text-[11px] font-medium text-soft">
                                <span class="inline-flex items-center gap-1"><i class="ri-qr-code-line text-emerald-600"></i> Instant QR delivery</span>
                                <span class="inline-flex items-center gap-1"><i class="ri-shield-check-line text-emerald-600"></i> 2-step protected</span>
                            </div>
                        </div>
                    </aside>

                </div>
            </div>
        </section>

        <!-- =========================================================
             3. CROSS-SELL: REGIONAL & GLOBAL PLANS COVERING THIS TRIP
             ========================================================= -->
        <?php if (!empty($relatedPlans)): ?>
            <section class="relative z-10 w-full bg-[#F9F9FA] py-16 font-body sm:py-24">
                <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <span class="eyebrow">
                                <i class="ri-earth-line text-sm text-brand-orange"></i>
                                <span>Multi-country trips</span>
                            </span>
                            <h2 class="section-title">
                                <?= $selectedPlan['scope'] === 'country'
                                    ? 'Plans that also cover ' . htmlspecialchars($selectedPlan['destination'], ENT_QUOTES, 'UTF-8')
                                    : 'More travel eSIM plans' ?>
                            </h2>
                        </div>
                        <a href="esim.php" class="btn-secondary w-fit">View all plans</a>
                    </div>

                    <div class="mobile-card-row mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <?php foreach ($relatedPlans as $index => $plan): ?>
                            <?php require __DIR__ . '/partials/esim-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- =========================================================
             4. PLAN FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'plan-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Good to know';
        $faqLead    = '';
        $faqItems   = $planFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <!-- Sticky Mobile Bottom Checkout Bar (Thumb-first, lg:hidden) -->
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 px-4 py-3 shadow-[0_-10px_30px_-10px_rgba(8,31,92,0.14)] backdrop-blur-md lg:hidden">
        <div class="mx-auto flex max-w-lg items-center justify-between gap-3">
            <div class="min-w-0">
                <p data-mobile-bar-name class="truncate text-xs font-semibold text-soft"><?= htmlspecialchars($selectedPlan['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <p data-mobile-bar-price class="font-heading text-lg font-semibold leading-tight text-royal">$<?= number_format((float) $selectedPlan['price'], 2) ?></p>
            </div>
            <button
                type="button"
                data-mobile-bar-buy
                class="shrink-0 cursor-pointer rounded-full bg-brand-orange px-6 py-2.5 text-xs font-medium text-white shadow-sm transition active:scale-[0.98]"
            >
                Buy now
            </button>
        </div>
    </div>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
