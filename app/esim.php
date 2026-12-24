<?php

declare(strict_types=1);
$pageTitle = 'Travel eSIM Plans | NESVRA Global';
require __DIR__ . '/partials/head.php';

// Real catalogue eSIM plans mirroring core/data/catalogue.php (21 plans: 12 Local, 7 Regional, 2 Global)
$allEsimPlans = [
    ['slug' => 'usa-5gb-15-days',          'name' => 'United States 5 GB',         'destination' => 'United States',        'scope' => 'country',  'target' => 'US',            'data_gb' => 5,  'days' => 15, 'price' => 13, 'networks' => ['Liberty Wireless', 'Prairie Mobile'], 'five_g' => true,  'hotspot' => true, 'pop' => 100],
    ['slug' => 'usa-20gb-30-days',         'name' => 'United States 20 GB',        'destination' => 'United States',        'scope' => 'country',  'target' => 'US',            'data_gb' => 20, 'days' => 30, 'price' => 34, 'networks' => ['Liberty Wireless', 'Prairie Mobile'], 'five_g' => true,  'hotspot' => true, 'pop' => 97],
    ['slug' => 'uk-3gb-7-days',            'name' => 'United Kingdom 3 GB',        'destination' => 'United Kingdom',       'scope' => 'country',  'target' => 'GB',            'data_gb' => 3,  'days' => 7,  'price' => 7,  'networks' => ['Albion Mobile', 'Thames Telecom'],    'five_g' => true,  'hotspot' => true, 'pop' => 94],
    ['slug' => 'uk-10gb-30-days',          'name' => 'United Kingdom 10 GB',       'destination' => 'United Kingdom',       'scope' => 'country',  'target' => 'GB',            'data_gb' => 10, 'days' => 30, 'price' => 18, 'networks' => ['Albion Mobile', 'Thames Telecom'],    'five_g' => true,  'hotspot' => true, 'pop' => 91],
    ['slug' => 'france-5gb-15-days',       'name' => 'France 5 GB',                'destination' => 'France',               'scope' => 'country',  'target' => 'FR',            'data_gb' => 5,  'days' => 15, 'price' => 11, 'networks' => ['Seine Mobile'],                       'five_g' => true,  'hotspot' => true, 'pop' => 88],
    ['slug' => 'uae-3gb-7-days',           'name' => 'United Arab Emirates 3 GB',  'destination' => 'United Arab Emirates', 'scope' => 'country',  'target' => 'AE',            'data_gb' => 3,  'days' => 7,  'price' => 14, 'networks' => ['Falcon Mobile'],                      'five_g' => true,  'hotspot' => true, 'pop' => 85],
    ['slug' => 'nigeria-5gb-30-days',      'name' => 'Nigeria 5 GB',               'destination' => 'Nigeria',              'scope' => 'country',  'target' => 'NG',            'data_gb' => 5,  'days' => 30, 'price' => 16, 'networks' => ['NovaTel Nigeria', 'Kora Mobile'],     'five_g' => false, 'hotspot' => true, 'pop' => 82],
    ['slug' => 'kenya-3gb-15-days',        'name' => 'Kenya 3 GB',                 'destination' => 'Kenya',                'scope' => 'country',  'target' => 'KE',            'data_gb' => 3,  'days' => 15, 'price' => 12, 'networks' => ['Savanna Mobile'],                     'five_g' => false, 'hotspot' => true, 'pop' => 79],
    ['slug' => 'japan-10gb-15-days',       'name' => 'Japan 10 GB',                'destination' => 'Japan',                'scope' => 'country',  'target' => 'JP',            'data_gb' => 10, 'days' => 15, 'price' => 22, 'networks' => ['Partner network'],                    'five_g' => true,  'hotspot' => true, 'pop' => 76],
    ['slug' => 'turkiye-5gb-15-days',      'name' => 'Türkiye 5 GB',               'destination' => 'Türkiye',              'scope' => 'country',  'target' => 'TR',            'data_gb' => 5,  'days' => 15, 'price' => 12, 'networks' => ['Bosphorus Cell'],                     'five_g' => true,  'hotspot' => true, 'pop' => 73],
    ['slug' => 'south-africa-5gb-30-days', 'name' => 'South Africa 5 GB',          'destination' => 'South Africa',         'scope' => 'country',  'target' => 'ZA',            'data_gb' => 5,  'days' => 30, 'price' => 15, 'networks' => ['Protea Mobile', 'Cape Connect'],      'five_g' => true,  'hotspot' => true, 'pop' => 70],
    ['slug' => 'ghana-3gb-15-days',        'name' => 'Ghana 3 GB',                 'destination' => 'Ghana',                'scope' => 'country',  'target' => 'GH',            'data_gb' => 3,  'days' => 15, 'price' => 11, 'networks' => ['NovaTel Ghana'],                      'five_g' => false, 'hotspot' => true, 'pop' => 67],

    ['slug' => 'europe-10gb-30-days',      'name' => 'Europe 10 GB',               'destination' => 'Europe',               'scope' => 'regional', 'target' => 'europe',        'data_gb' => 10, 'days' => 30, 'price' => 24, 'networks' => ['35 European countries'],              'five_g' => true,  'hotspot' => true, 'pop' => 99],
    ['slug' => 'europe-unlimited-15-days', 'name' => 'Europe Unlimited (fair use)','destination' => 'Europe',               'scope' => 'regional', 'target' => 'europe',        'data_gb' => 0,  'days' => 15, 'price' => 49, 'networks' => ['35 European countries'],              'five_g' => true,  'hotspot' => true, 'pop' => 92],
    ['slug' => 'africa-5gb-30-days',       'name' => 'Africa 5 GB',                'destination' => 'Africa',               'scope' => 'regional', 'target' => 'africa',        'data_gb' => 5,  'days' => 30, 'price' => 39, 'networks' => ['18 African markets'],                 'five_g' => false, 'hotspot' => true, 'pop' => 84],
    ['slug' => 'asia-8gb-30-days',         'name' => 'Asia 8 GB',                  'destination' => 'Asia',                 'scope' => 'regional', 'target' => 'asia',          'data_gb' => 8,  'days' => 30, 'price' => 29, 'networks' => ['14 Asian destinations'],              'five_g' => true,  'hotspot' => true, 'pop' => 81],
    ['slug' => 'middle-east-5gb-15-days',  'name' => 'Middle East 5 GB',           'destination' => 'Middle East',          'scope' => 'regional', 'target' => 'middle-east',   'data_gb' => 5,  'days' => 15, 'price' => 27, 'networks' => ['9 Middle East markets'],              'five_g' => true,  'hotspot' => true, 'pop' => 78],
    ['slug' => 'latin-america-6gb-30-days','name' => 'Latin America 6 GB',         'destination' => 'Latin America',        'scope' => 'regional', 'target' => 'latin-america', 'data_gb' => 6,  'days' => 30, 'price' => 31, 'networks' => ['12 Latin American markets'],          'five_g' => false, 'hotspot' => true, 'pop' => 75],
    ['slug' => 'north-america-10gb-30-days','name' => 'North America 10 GB',       'destination' => 'North America',        'scope' => 'regional', 'target' => 'north-america', 'data_gb' => 10, 'days' => 30, 'price' => 32, 'networks' => ['US, Canada & Mexico'],                'five_g' => true,  'hotspot' => true, 'pop' => 72],

    ['slug' => 'global-3gb-15-days',       'name' => 'Global 3 GB',                'destination' => 'Global',               'scope' => 'global',   'target' => 'global',        'data_gb' => 3,  'days' => 15, 'price' => 25, 'networks' => ['120+ destinations'],                  'five_g' => false, 'hotspot' => true, 'pop' => 86],
    ['slug' => 'global-10gb-60-days',      'name' => 'Global 10 GB',               'destination' => 'Global',               'scope' => 'global',   'target' => 'global',        'data_gb' => 10, 'days' => 60, 'price' => 69, 'networks' => ['120+ destinations'],                  'five_g' => true,  'hotspot' => true, 'pop' => 95],
];

// Build unique Local Country directory cards (Airalo-style flag pills)
$esimCountries = [];
foreach ($allEsimPlans as $pl) {
    if ($pl['scope'] !== 'country') continue;
    $cc = $pl['target'];
    if (!isset($esimCountries[$cc])) {
        $esimCountries[$cc] = [
            'code' => $cc,
            'name' => $pl['destination'],
            'min_price' => $pl['price'],
            'count' => 1,
            'flag' => '../assets/img/flags/' . strtolower($cc) . '.svg',
        ];
    } else {
        $esimCountries[$cc]['min_price'] = min($esimCountries[$cc]['min_price'], $pl['price']);
        $esimCountries[$cc]['count']++;
    }
}

// Regional directory cards (mirroring core/data/geo.php)
$esimRegions = [
    'europe'        => ['name' => 'Europe',        'countries' => 35, 'from' => 24, 'blurb' => 'France, Germany, Spain, Italy, UK & 30 more'],
    'asia'          => ['name' => 'Asia',          'countries' => 14, 'from' => 29, 'blurb' => 'Japan, Singapore, Thailand, South Korea & more'],
    'africa'        => ['name' => 'Africa',        'countries' => 18, 'from' => 39, 'blurb' => 'Nigeria, Ghana, Kenya, South Africa & more'],
    'middle-east'   => ['name' => 'Middle East',   'countries' => 9,  'from' => 27, 'blurb' => 'UAE, Saudi Arabia, Qatar, Oman & nearby'],
    'north-america' => ['name' => 'North America', 'countries' => 3,  'from' => 32, 'blurb' => 'United States, Canada and Mexico on one plan'],
    'latin-america' => ['name' => 'Latin America', 'countries' => 12, 'from' => 31, 'blurb' => 'Mexico, Brazil, Colombia, Chile, Peru & more'],
];

// Initial scope / target from URL query (?scope=regional, ?country=US, ?region=europe)
$initialScope = in_array($_GET['scope'] ?? '', ['country', 'regional', 'global', 'all'], true)
    ? (string) $_GET['scope']
    : 'country';
$initialTarget = '';
if (!empty($_GET['country'])) {
    $initialScope = 'country';
    $initialTarget = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) $_GET['country']));
} elseif (!empty($_GET['region'])) {
    $initialScope = 'regional';
    $initialTarget = strtolower(preg_replace('/[^a-z-]/', '', (string) $_GET['region']));
}

// Device compatibility dataset (mirrors core/views/public/esim-guide.php)
$compatDevices = [
    'Apple' => [
        ['iPhone 16 / 15 series', 1],
        ['iPhone 13 & 14 series', 1],
        ['iPhone XS, XR, 11 & 12', 1],
        ['iPhone SE (2020 and later)', 1],
        ['iPhone X and earlier', 0],
    ],
    'Samsung' => [
        ['Galaxy S21, S22, S23, S24 & S25', 1],
        ['Galaxy Z Fold & Z Flip series', 1],
        ['Galaxy S20 series', 1],
        ['Galaxy A series (most models)', 0],
    ],
    'Google' => [
        ['Pixel 7, 8 & 9 series', 1],
        ['Pixel 4, 5 & 6 series', 1],
        ['Pixel 3a', 1],
        ['Pixel 3 and earlier', 0],
    ],
    'Other' => [
        ['Recent unlocked flagship Android phones', 1],
        ['Most budget or older models', 0],
        ['Carrier-locked phones', 0],
    ],
];

$esimFaqs = [
    ['When does my eSIM validity start?', 'On most plans, validity begins only when your eSIM first connects to a supported network in your destination. You can safely install it on Wi-Fi the night before you fly.'],
    ['Do I keep my WhatsApp and home phone number?', 'Yes. Your travel eSIM handles mobile data while your physical SIM stays active for calls, SMS and WhatsApp on your usual number.'],
    ['Can I use hotspot or tethering?', 'Yes. All NESVRA travel eSIM plans support personal hotspot and tethering so you can share data with a laptop or tablet.'],
    ['How do I know if my phone supports eSIM?', 'Dial *#06# on your phone keypad. If you see an EID number listed alongside your IMEI, your phone has an eSIM chip. Your phone must also be carrier unlocked.'],
    ['What if I run out of data mid-trip?', 'You can buy a new plan or add a top-up directly from your NESVRA account in under a minute, delivered to the same account and email.'],
];

$scopeLabels = [
    'country'  => 'Local eSIM',
    'regional' => 'Regional eSIM',
    'global'   => 'Global eSIM',
];
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main
        id="app"
        data-esim-store
        data-initial-scope="<?= htmlspecialchars($initialScope, ENT_QUOTES, 'UTF-8') ?>"
        data-initial-target="<?= htmlspecialchars($initialTarget, ENT_QUOTES, 'UTF-8') ?>"
    >

        <!-- =========================================================
             1. ELECTRIC BLUE SKY HERO BLENDING SEAMLESSLY INTO WHITE
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #1E44E3 0%, #2F5BFF 46%, #5B86FF 72%, #DCE8FF 90%, #FFFFFF 100%);"
        >
            <!-- Soft Radial Ambient Depth Behind Headline -->
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[420px] w-[620px] -translate-x-1/2 rounded-full bg-[#68A0FF]/35 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Blue Sky Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-56 sm:h-64"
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

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7">
                        <!-- Breadcrumb -->
                        <div class="flex items-center gap-2 text-xs font-semibold text-white/75">
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#FFD23F]">Travel eSIM</span>
                        </div>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white sm:text-5xl lg:text-[62px]">
                            Land connected, skip the roaming bill
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Prepaid travel data for 120+ destinations. Install on Wi-Fi before you fly and keep your usual number.
                        </p>

                        <!-- Dominant Wise-Clean Live Search Bar -->
                        <div class="relative mt-8 max-w-xl">
                            <div class="flex items-center rounded-full bg-white p-1.5 pl-5 shadow-[0_24px_60px_-14px_rgba(8,31,92,0.4)] transition focus-within:ring-4 focus-within:ring-[#FFD23F]/40">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="esim-dest-search" class="sr-only">Search destination or region</label>
                                <input
                                    id="esim-dest-search"
                                    data-esim-search
                                    type="search"
                                    autocomplete="off"
                                    placeholder="Where are you travelling? Try Europe, USA, Japan..."
                                    class="w-full bg-transparent px-3 py-2.5 text-sm font-medium text-dark placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <button
                                    type="button"
                                    data-esim-clear
                                    class="mr-1 hidden h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-dark"
                                    aria-label="Clear search"
                                >
                                    <i class="ri-close-line text-base"></i>
                                </button>
                                <a
                                    href="#plans-catalog"
                                    class="shrink-0 rounded-full bg-[#111111] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-royal sm:px-6 sm:text-sm"
                                >
                                    Find plans
                                </a>
                            </div>

                            <!-- Quick Popular Destinations + Inline Device Check Trigger -->
                            <div class="mt-5 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-[#17254C]/70">Popular:</span>
                                <?php
                                $quickDests = [
                                    ['label' => 'Europe',         'scope' => 'regional', 'target' => 'europe'],
                                    ['label' => 'United States',  'scope' => 'country',  'target' => 'US'],
                                    ['label' => 'United Kingdom', 'scope' => 'country',  'target' => 'GB'],
                                    ['label' => 'UAE',            'scope' => 'country',  'target' => 'AE'],
                                    ['label' => 'Japan',          'scope' => 'country',  'target' => 'JP'],
                                    ['label' => 'Nigeria',        'scope' => 'country',  'target' => 'NG'],
                                ];
                                foreach ($quickDests as $qd): ?>
                                    <button
                                        type="button"
                                        data-esim-quick-scope="<?= htmlspecialchars($qd['scope'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-esim-quick-target="<?= htmlspecialchars($qd['target'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="cursor-pointer rounded-full border border-[#17254C]/12 bg-white/85 px-3.5 py-1.5 text-xs font-semibold text-[#17254C] shadow-2xs backdrop-blur-sm transition hover:border-royal hover:bg-white hover:text-royal"
                                    >
                                        <?= htmlspecialchars($qd['label'], ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                <?php endforeach; ?>

                                <a
                                    href="esim-setup.php?tab=compatibility"
                                    class="inline-flex items-center gap-1 rounded-full bg-[#FFD23F] px-3.5 py-1.5 text-xs font-bold text-[#0B1B3F] transition hover:brightness-105"
                                >
                                    <i class="ri-smartphone-line text-xs"></i>
                                    <span>Check my phone</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Homepage eSIM Geometric SVG Artwork (Own Column — Zero Overlap) -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#FFD23F]/26 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-76 w-76 rotate-12 drop-shadow-[0_24px_48px_rgba(8,31,92,0.28)] xl:h-[340px] xl:w-[340px]">
                                <path d="M52 26h66l34 34v114a8 8 0 0 1-8 8H52a8 8 0 0 1-8-8V34a8 8 0 0 1 8-8z" fill="#FFD23F"/>
                                <rect x="72" y="86" width="56" height="46" rx="9" fill="#FFFFFF"/>
                                <path d="M72 109h56M100 86v46" stroke="#FFD23F" stroke-width="3.5"/>
                                <circle cx="100" cy="154" r="6" fill="#0B1F5C"/>
                            </svg>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. UNIFIED DESTINATION & PLANS CATALOGUE (Local | Regional | Global)
             ========================================================= -->
        <section id="plans-catalog" class="relative z-10 w-full bg-white pt-10 pb-20 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Airalo-Style Segmented Scope Tabs + Sort / Data Controls -->
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 lg:flex-row lg:items-center">
                    <!-- Scope Tabs -->
                    <div role="tablist" aria-label="eSIM plan scope" class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-[#F5F6F9] p-1.5 ring-1 ring-slate-200/70">
                        <button
                            type="button"
                            role="tab"
                            data-esim-tab="country"
                            aria-selected="<?= $initialScope === 'country' ? 'true' : 'false' ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition sm:px-5 sm:text-sm <?= $initialScope === 'country' ? 'bg-royal text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                        >
                            Local eSIMs <span class="ml-1 opacity-75">(12)</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            data-esim-tab="regional"
                            aria-selected="<?= $initialScope === 'regional' ? 'true' : 'false' ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition sm:px-5 sm:text-sm <?= $initialScope === 'regional' ? 'bg-royal text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                        >
                            Regional eSIMs <span class="ml-1 opacity-75">(7)</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            data-esim-tab="global"
                            aria-selected="<?= $initialScope === 'global' ? 'true' : 'false' ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition sm:px-5 sm:text-sm <?= $initialScope === 'global' ? 'bg-royal text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                        >
                            Global eSIMs <span class="ml-1 opacity-75">(2)</span>
                        </button>
                        <button
                            type="button"
                            role="tab"
                            data-esim-tab="all"
                            aria-selected="<?= $initialScope === 'all' ? 'true' : 'false' ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition sm:px-5 sm:text-sm <?= $initialScope === 'all' ? 'bg-royal text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                        >
                            All plans <span class="ml-1 opacity-75">(21)</span>
                        </button>
                    </div>

                    <!-- Data Filter Pills + Sort -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="inline-flex items-center gap-1 rounded-full bg-[#F5F6F9] p-1 text-xs">
                            <button type="button" data-esim-data-filter="all" class="cursor-pointer rounded-full bg-white px-3 py-1.5 font-medium text-royal shadow-2xs transition">Any data</button>
                            <button type="button" data-esim-data-filter="light" class="cursor-pointer rounded-full px-3 py-1.5 font-medium text-soft transition hover:text-dark">3–5 GB</button>
                            <button type="button" data-esim-data-filter="medium" class="cursor-pointer rounded-full px-3 py-1.5 font-medium text-soft transition hover:text-dark">6–10 GB</button>
                            <button type="button" data-esim-data-filter="heavy" class="cursor-pointer rounded-full px-3 py-1.5 font-medium text-soft transition hover:text-dark">20 GB+ / Unlim.</button>
                        </div>

                        <label for="esim-sort" class="sr-only">Sort plans</label>
                        <select
                            id="esim-sort"
                            data-esim-sort
                            class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-dark focus:border-royal focus:outline-none"
                        >
                            <option value="popular">Sort: Most popular</option>
                            <option value="price-asc">Price: Low to high</option>
                            <option value="price-desc">Price: High to low</option>
                            <option value="data-desc">Most data</option>
                            <option value="days-desc">Longest validity</option>
                        </select>
                    </div>
                </div>

                <!-- LOCAL COUNTRIES DIRECTORY STRIP (Visible on Local tab — Airalo Flag Grid) -->
                <div data-esim-dir="country" class="mt-7 <?= $initialScope === 'country' ? '' : 'hidden' ?>">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-heading text-sm font-semibold uppercase tracking-[0.12em] text-soft">Select a country</h2>
                        <button
                            type="button"
                            data-esim-reset-target
                            class="<?= $initialTarget !== '' ? '' : 'hidden ' ?>cursor-pointer text-xs font-semibold text-electric hover:underline"
                        >
                            Show all countries
                        </button>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 md:grid-cols-5">
                        <?php foreach ($esimCountries as $cc => $cInfo): ?>
                            <?php $isSelectedTarget = ($initialScope === 'country' && $initialTarget === $cc); ?>
                            <button
                                type="button"
                                data-esim-target-btn="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"
                                data-scope="country"
                                class="group flex cursor-pointer items-center justify-between gap-2.5 rounded-2xl border px-3.5 py-3 text-left transition-all duration-200 <?= $isSelectedTarget ? 'border-royal bg-royal/[0.05] shadow-xs' : 'border-slate-200/80 bg-[#F9F9FA] hover:border-royal/30 hover:bg-white hover:shadow-xs' ?>"
                            >
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <img
                                        src="<?= htmlspecialchars($cInfo['flag'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt=""
                                        class="h-6 w-6 shrink-0 rounded-full object-cover ring-1 ring-slate-200"
                                        loading="lazy"
                                    >
                                    <div class="min-w-0">
                                        <span class="block truncate text-xs font-bold text-dark sm:text-[13px]"><?= htmlspecialchars($cInfo['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="block text-[11px] font-medium text-soft">From $<?= (int) $cInfo['min_price'] ?></span>
                                    </div>
                                </div>
                                <i class="ri-arrow-right-s-line shrink-0 text-sm text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-royal"></i>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- REGIONAL DIRECTORY STRIP (Visible on Regional tab) -->
                <div data-esim-dir="regional" class="mt-7 <?= $initialScope === 'regional' ? '' : 'hidden' ?>">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-heading text-sm font-semibold uppercase tracking-[0.12em] text-soft">Select a region</h2>
                        <button
                            type="button"
                            data-esim-reset-target
                            class="<?= $initialTarget !== '' ? '' : 'hidden ' ?>cursor-pointer text-xs font-semibold text-electric hover:underline"
                        >
                            Show all regions
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($esimRegions as $rSlug => $rInfo): ?>
                            <?php $isSelReg = ($initialScope === 'regional' && $initialTarget === $rSlug); ?>
                            <button
                                type="button"
                                data-esim-target-btn="<?= htmlspecialchars($rSlug, ENT_QUOTES, 'UTF-8') ?>"
                                data-scope="regional"
                                class="group flex cursor-pointer items-center justify-between gap-3 rounded-2xl border p-4 text-left transition-all duration-200 <?= $isSelReg ? 'border-royal bg-royal/[0.05] shadow-xs' : 'border-slate-200/80 bg-[#F9F9FA] hover:border-royal/30 hover:bg-white hover:shadow-xs' ?>"
                            >
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-heading text-sm font-semibold text-dark sm:text-base"><?= htmlspecialchars($rInfo['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-royal ring-1 ring-slate-200/80"><?= (int) $rInfo['countries'] ?> countries</span>
                                    </div>
                                    <p class="mt-1 truncate text-xs text-soft"><?= htmlspecialchars($rInfo['blurb'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <span class="shrink-0 text-right">
                                    <span class="block text-[10px] text-soft">From</span>
                                    <span class="font-heading text-sm font-semibold text-royal">$<?= (int) $rInfo['from'] ?></span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Live Count + Active Filter Pill Row -->
                <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm font-medium text-soft">
                        Showing <strong data-esim-count class="font-bold text-dark">12</strong> eSIM plans
                        <span data-esim-active-filter class="ml-1 hidden rounded-full bg-royal/10 px-2.5 py-0.5 text-xs font-semibold text-royal"></span>
                    </p>
                    <p class="text-xs text-soft">
                        Tick <strong class="font-semibold text-dark">Compare</strong> on up to 3 cards to compare side by side.
                    </p>
                </div>

                <!-- PLANS GRID (Reuses app/partials/esim-card.php) -->
                <div
                    data-esim-grid
                    class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <?php foreach ($allEsimPlans as $index => $plan): ?>
                        <?php
                        $plan['href'] = 'esim-plan.php?plan=' . urlencode($plan['slug']);
                        $searchText = strtolower($plan['name'] . ' ' . $plan['destination'] . ' ' . $plan['scope'] . ' ' . $plan['target'] . ' ' . implode(' ', $plan['networks']));
                        $isVisibleInitially = ($initialScope === 'all' || $plan['scope'] === $initialScope)
                            && ($initialTarget === '' || strtoupper($plan['target']) === strtoupper($initialTarget));
                        ?>
                        <div
                            data-esim-item
                            data-scope="<?= htmlspecialchars($plan['scope'], ENT_QUOTES, 'UTF-8') ?>"
                            data-target="<?= htmlspecialchars($plan['target'], ENT_QUOTES, 'UTF-8') ?>"
                            data-gb="<?= (int) $plan['data_gb'] ?>"
                            data-days="<?= (int) $plan['days'] ?>"
                            data-price="<?= (float) $plan['price'] ?>"
                            data-pop="<?= (int) $plan['pop'] ?>"
                            data-search-text="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>"
                            class="<?= $isVisibleInitially ? 'flex w-full' : 'hidden w-full' ?>"
                        >
                            <?php require __DIR__ . '/partials/esim-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination: View More (10 per page) -->
                <div data-esim-more-wrap class="mt-10 hidden flex-col items-center gap-3 text-center">
                    <p data-esim-more-label class="text-xs font-medium text-soft"></p>
                    <button
                        type="button"
                        data-esim-more
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-7 py-3 text-sm font-medium text-dark shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition hover:border-royal hover:bg-royal hover:text-white"
                    >
                        <span>View more</span>
                        <i class="ri-arrow-down-line text-base leading-none"></i>
                    </button>
                </div>

                <!-- Empty State (Shown when search/filter yields 0 plans) -->
                <div data-esim-empty class="mt-10 hidden rounded-[28px] border border-slate-200/80 bg-[#F9F9FA] p-10 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white text-royal shadow-2xs">
                        <i class="ri-sim-card-2-line text-xl"></i>
                    </span>
                    <h3 class="mt-4 font-heading text-lg font-semibold text-dark">No matching plans found</h3>
                    <p class="mx-auto mt-1.5 max-w-md text-sm text-soft">
                        Try clearing your search or view our Regional and Global plans that cover 120+ destinations.
                    </p>
                    <button
                        type="button"
                        data-esim-reset-all
                        class="mt-5 cursor-pointer rounded-full bg-royal px-5 py-2.5 text-xs font-medium text-white transition hover:bg-royal/90"
                    >
                        Show all 21 plans
                    </button>
                </div>

                <!-- Reusable Floating Compare Bar & Side-by-Side Modal -->
                <?php require __DIR__ . '/partials/esim-compare.php'; ?>
            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-esim-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How NESVRA eSIM works';
        $hwLead    = 'From destination search to live 5G data in four steps.';
        $hwSkin    = 'royal';
        $hwSteps   = [
            ['num' => '01', 'title' => 'Check your phone', 'desc' => 'Confirm your phone supports eSIM and is carrier unlocked in seconds.'],
            ['num' => '02', 'title' => 'Choose a plan',    'desc' => 'Pick Local, Regional or Global data matched to your trip length.'],
            ['num' => '03', 'title' => 'Install on Wi-Fi', 'desc' => 'Scan your QR code before takeoff. Validity waits until you connect.'],
            ['num' => '04', 'title' => 'Switch on & go',   'desc' => 'Turn on data roaming for the eSIM line after touchdown and stay online.'],
        ];
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. INLINE DEVICE COMPATIBILITY CHECKER (No Leaving the Store!)
             ========================================================= -->
        <section id="device-compatibility" class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 rounded-[32px] border border-slate-200/80 bg-[#F9F9FA] p-7 sm:p-11 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <span class="eyebrow">
                            <i class="ri-smartphone-line text-sm text-brand-orange"></i>
                            <span>Before you buy</span>
                        </span>
                        <h2 class="section-title text-2xl sm:text-3xl">Is my phone compatible?</h2>
                        <p class="mt-3 text-sm leading-relaxed text-soft">
                            Most modern unlocked smartphones support eSIM. Check your model right here or dial <code class="rounded bg-white px-1.5 py-0.5 font-mono text-xs font-bold text-royal">*#06#</code> to confirm you have an EID number.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 shadow-[0_12px_32px_-12px_rgba(8,31,92,0.10)] ring-1 ring-slate-200/60 lg:col-span-7" data-esim-compat>
                        <script type="application/json" data-compat-json><?= json_encode($compatDevices, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="compat-brand" class="block text-xs font-bold uppercase tracking-wider text-soft">Phone brand</label>
                                <select id="compat-brand" data-compat-brand class="mt-2 w-full rounded-xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-royal focus:bg-white focus:outline-none">
                                    <option value="">Select brand</option>
                                    <?php foreach (array_keys($compatDevices) as $brandName): ?>
                                        <option value="<?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="compat-model" class="block text-xs font-bold uppercase tracking-wider text-soft">Model</label>
                                <select id="compat-model" data-compat-model disabled class="mt-2 w-full rounded-xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark disabled:opacity-60 focus:border-royal focus:bg-white focus:outline-none">
                                    <option value="">Choose brand first</option>
                                </select>
                            </div>
                        </div>

                        <div data-compat-result class="mt-4 hidden rounded-xl p-3.5 text-xs font-medium leading-relaxed sm:text-sm" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             5. TOP eSIM FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'esim-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'eSIM FAQs';
        $faqTitle   = 'Common questions';
        $faqLead    = 'Everything you need to know about installing, activating and using a NESVRA travel eSIM.';
        $faqItems   = $esimFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
