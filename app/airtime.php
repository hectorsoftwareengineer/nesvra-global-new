<?php

declare(strict_types=1);
$pageTitle = 'International Airtime Recharge | NESVRA Global';

// Real countries, dial codes, lengths, indicative FX rates, operators & prefixes mirroring core/data/geo.php
$rechargeCountries = [
    'NG' => [
        'name' => 'Nigeria', 'dial' => '+234', 'len' => 10, 'currency' => 'NGN', 'symbol' => '₦', 'rate' => 1520, 'dec' => 0,
        'example' => '803 123 4567',
        'operators' => [
            ['name' => 'MTN',     'logo' => 'assets/images/networks/mtn.svg',     'prefixes' => ['803','806','813','816','903','906']],
            ['name' => 'Airtel',  'logo' => 'assets/images/networks/airtel.svg',  'prefixes' => ['802','808','812','902','907']],
            ['name' => 'Glo',     'logo' => 'assets/images/networks/glo.svg',     'prefixes' => ['805','807','815','905']],
            ['name' => '9mobile', 'logo' => 'assets/images/networks/9mobile.svg', 'prefixes' => ['809','817','818','909']],
        ],
    ],
    'GH' => [
        'name' => 'Ghana', 'dial' => '+233', 'len' => 9, 'currency' => 'GHS', 'symbol' => 'GH₵', 'rate' => 15.4, 'dec' => 2,
        'example' => '24 123 4567',
        'operators' => [
            ['name' => 'MTN Ghana',  'logo' => 'assets/images/networks/mtn.svg',      'prefixes' => ['24','54','55','59']],
            ['name' => 'Vodafone',   'logo' => 'assets/images/networks/vodafone.svg', 'prefixes' => ['20','50']],
            ['name' => 'AirtelTigo', 'logo' => 'assets/images/networks/airtel.svg',   'prefixes' => ['26','56','27','57']],
        ],
    ],
    'KE' => [
        'name' => 'Kenya', 'dial' => '+254', 'len' => 9, 'currency' => 'KES', 'symbol' => 'KSh ', 'rate' => 129, 'dec' => 0,
        'example' => '712 345 678',
        'operators' => [
            ['name' => 'Safaricom', 'logo' => '',                                  'prefixes' => ['70','71','72','79']],
            ['name' => 'Airtel KE', 'logo' => 'assets/images/networks/airtel.svg', 'prefixes' => ['73','75','78']],
        ],
    ],
    'ZA' => [
        'name' => 'South Africa', 'dial' => '+27', 'len' => 9, 'currency' => 'ZAR', 'symbol' => 'R', 'rate' => 18.2, 'dec' => 2,
        'example' => '82 123 4567',
        'operators' => [
            ['name' => 'Vodacom', 'logo' => 'assets/images/networks/vodafone.svg', 'prefixes' => ['82','72','76']],
            ['name' => 'MTN SA',  'logo' => 'assets/images/networks/mtn.svg',      'prefixes' => ['83','73','78']],
        ],
    ],
    'GB' => [
        'name' => 'United Kingdom', 'dial' => '+44', 'len' => 10, 'currency' => 'GBP', 'symbol' => '£', 'rate' => 0.79, 'dec' => 2,
        'example' => '7400 123456',
        'operators' => [
            ['name' => 'Vodafone UK', 'logo' => 'assets/images/networks/vodafone.svg', 'prefixes' => ['74','75']],
            ['name' => 'O2 UK',       'logo' => 'assets/images/networks/o2.svg',       'prefixes' => ['77','78','79']],
        ],
    ],
    'US' => [
        'name' => 'United States', 'dial' => '+1', 'len' => 10, 'currency' => 'USD', 'symbol' => '$', 'rate' => 1, 'dec' => 2,
        'example' => '212 555 0198',
        'operators' => [
            ['name' => 'T-Mobile', 'logo' => 'assets/images/networks/tmobile.svg', 'prefixes' => ['212','310','415']],
            ['name' => 'AT&T',     'logo' => 'assets/images/networks/att.svg',     'prefixes' => ['312','512','713']],
            ['name' => 'Verizon',  'logo' => 'assets/images/networks/verizon.svg', 'prefixes' => ['201','617','305']],
        ],
    ],
    'FR' => [
        'name' => 'France', 'dial' => '+33', 'len' => 9, 'currency' => 'EUR', 'symbol' => '€', 'rate' => 0.92, 'dec' => 2,
        'example' => '6 12 34 56 78',
        'operators' => [
            ['name' => 'Orange FR', 'logo' => 'assets/images/networks/orange.svg', 'prefixes' => ['6','7']],
        ],
    ],
    'IN' => [
        'name' => 'India', 'dial' => '+91', 'len' => 10, 'currency' => 'INR', 'symbol' => '₹', 'rate' => 84.1, 'dec' => 0,
        'example' => '98765 43210',
        'operators' => [
            ['name' => 'Airtel IN',   'logo' => 'assets/images/networks/airtel.svg',   'prefixes' => ['98','99','97']],
            ['name' => 'Vodafone IN', 'logo' => 'assets/images/networks/vodafone.svg', 'prefixes' => ['70','80','90']],
        ],
    ],
];

$heroNetworks = [
    ['name' => 'MTN',      'logo' => 'assets/images/networks/mtn.svg'],
    ['name' => 'Airtel',   'logo' => 'assets/images/networks/airtel.svg'],
    ['name' => 'Glo',      'logo' => 'assets/images/networks/glo.svg'],
    ['name' => 'Vodafone', 'logo' => 'assets/images/networks/vodafone.svg'],
    ['name' => 'Orange',   'logo' => 'assets/images/networks/orange.svg'],
    ['name' => 'T-Mobile', 'logo' => 'assets/images/networks/tmobile.svg'],
    ['name' => 'AT&T',     'logo' => 'assets/images/networks/att.svg'],
    ['name' => 'Verizon',  'logo' => 'assets/images/networks/verizon.svg'],
    ['name' => 'O2',       'logo' => 'assets/images/networks/o2.svg'],
];

$initialCountry = isset($rechargeCountries[strtoupper((string) ($_GET['country'] ?? ''))])
    ? strtoupper((string) $_GET['country'])
    : 'NG';

$airtimeSteps = [
    ['num' => '01', 'icon' => 'ri-global-line',            'title' => 'Enter the number',   'desc' => 'Pick the country and type the local number. Leading zeros are stripped automatically.'],
    ['num' => '02', 'icon' => 'ri-signal-tower-line',      'title' => 'Confirm the carrier','desc' => 'We suggest the network from the prefix. Tap to change if the number was ported.'],
    ['num' => '03', 'icon' => 'ri-exchange-dollar-line',   'title' => 'Check exact amount', 'desc' => 'See what you pay in USD and roughly how much airtime lands in local currency.'],
    ['num' => '04', 'icon' => 'ri-flashlight-line',        'title' => 'Delivered instantly','desc' => 'Pay securely with 2-step protection. Airtime arrives in under a minute with a receipt.'],
];

$airtimeFaqs = [
    ['How fast does international airtime arrive?', 'Most top-ups are delivered directly to the recipient\'s phone in under a minute after payment confirmation, with an instant receipt in your account.'],
    ['What if the phone number moved to another network?', 'Because numbers can be ported between networks, our prefix detector only makes a suggestion. Always confirm the network logo or tap to switch it before paying.'],
    ['Should I include the leading zero in the phone number?', 'No. Select the country first and enter the local number without its leading zero. If you accidentally paste a leading zero, we strip it automatically for you.'],
    ['Need mobile data bundles instead of airtime?', 'Head over to our dedicated Mobile Data page to pick fixed GB bundles with 1-day, 7-day or 30-day validity.'],
    ['Can I schedule monthly recharges for family?', 'Yes. Save any recipient number in your NESVRA account to schedule weekly or monthly top-ups with confirmation if prices change.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main
        id="app"
        data-airtime-page
        data-initial-mode="airtime"
        data-initial-country="<?= htmlspecialchars($initialCountry, ENT_QUOTES, 'UTF-8') ?>"
    >
        <script type="application/json" data-recharge-config><?= json_encode(['countries' => $rechargeCountries, 'bundles' => []], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

        <!-- =========================================================
             1. WARM ORANGE HERO BLENDING INTO PURE WHITE (Matches Homepage Airtime Card #FF8A00)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#1B1206] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #FF8A00 0%, #FF9E2C 44%, #FFC77D 72%, #FFF0D9 90%, #FFFFFF 100%);"
        >
            <!-- Soft Radial Ambient Depth Behind Headline -->
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[380px] w-[580px] -translate-x-1/2 rounded-full bg-white/25 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Orange Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-56 sm:h-64"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-70 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.5) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#1B1206]/70">
                            <a href="index.php" class="transition hover:text-[#1B1206]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#1B1206]">Send airtime</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1B1206] sm:text-5xl lg:text-[62px]">
                            Send airtime home in under a minute
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1B1206]/80 sm:text-lg">
                            Instant international mobile top-ups. Network suggested from the number, exact local value shown upfront, zero hidden fees.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <a href="#recharge-tool" class="group btn-primary">
                                <span>Start airtime top-up</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="mobile-data.php" class="btn-secondary">
                                <span>Buy mobile data instead</span>
                            </a>
                        </div>
                    </div>

                    <!-- Signature Homepage Airtime Signal-Ring Geometric SVG Artwork -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-white/35 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 drop-shadow-[0_24px_40px_rgba(27,18,6,0.12)] xl:h-80 xl:w-80">
                                <circle cx="100" cy="100" r="74" fill="none" stroke="#1B1206" stroke-width="8" opacity=".18"/>
                                <circle cx="100" cy="100" r="50" fill="none" stroke="#1B1206" stroke-width="8" opacity=".32"/>
                                <circle cx="100" cy="100" r="26" fill="#FFFFFF"/>
                                <circle cx="100" cy="26" r="10" fill="#1B1206"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Calm Supported Carrier Logo Strip -->
                <div class="mt-12 max-w-3xl">
                    <div class="flex flex-wrap items-center gap-x-7 gap-y-4">
                        <?php foreach ($heroNetworks as $net): ?>
                            <img
                                src="<?= htmlspecialchars($net['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($net['name'], ENT_QUOTES, 'UTF-8') ?>"
                                title="<?= htmlspecialchars($net['name'], ENT_QUOTES, 'UTF-8') ?>"
                                class="h-6 w-auto object-contain opacity-80 grayscale transition hover:opacity-100 hover:grayscale-0 sm:h-7"
                                loading="lazy"
                            >
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. FLAT, ANIMATED 8/4 AIRTIME WORKSPACE (Zero Card Soup, Hairline Dividers)
             ========================================================= -->
        <section id="recharge-tool" class="relative z-10 w-full bg-white pt-8 pb-24 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- LEFT (8 cols): Clean Numbered 3-Step Flow on Pure White -->
                    <div class="min-w-0 space-y-10 lg:col-span-8">

                        <!-- Step 01: Country & Phone Number -->
                        <div data-aos="fade-up">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">01</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Recipient country &amp; phone number</h2>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                                <div class="sm:col-span-5">
                                    <label for="rc-country" class="block text-xs font-semibold text-[#374151]">Country</label>
                                    <div class="relative mt-1.5">
                                        <img data-rc-flag src="../assets/img/flags/<?= strtolower($initialCountry) ?>.svg" alt="" class="pointer-events-none absolute top-1/2 left-3.5 h-5 w-5 -translate-y-1/2 rounded-full object-cover ring-1 ring-slate-200">
                                        <select
                                            id="rc-country"
                                            data-rc-country
                                            class="w-full cursor-pointer appearance-none rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] py-3 pr-9 pl-11 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none"
                                        >
                                            <?php foreach ($rechargeCountries as $cc => $cd): ?>
                                                <option value="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"<?= $cc === $initialCountry ? ' selected' : '' ?>>
                                                    <?= htmlspecialchars($cd['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($cd['dial'], ENT_QUOTES, 'UTF-8') ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <i class="ri-arrow-down-s-line pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-base text-slate-400"></i>
                                    </div>
                                </div>

                                <div class="sm:col-span-7">
                                    <label for="rc-phone" class="block text-xs font-semibold text-[#374151]">Phone number</label>
                                    <div class="mt-1.5 flex items-center overflow-hidden rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] transition focus-within:border-[#2F5BFF] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#2F5BFF]/10">
                                        <span data-rc-dial class="border-r border-[#E5E7EB] bg-white px-4 py-3 text-sm font-bold text-[#111827]">+234</span>
                                        <input
                                            id="rc-phone"
                                            data-rc-phone
                                            type="tel"
                                            inputmode="numeric"
                                            autocomplete="off"
                                            placeholder="803 123 4567"
                                            class="w-full bg-transparent px-4 py-3 text-base font-semibold text-[#111827] placeholder:font-normal placeholder:text-slate-400 focus:outline-none"
                                        >
                                    </div>
                                    <p data-rc-phone-hint class="mt-1.5 text-xs font-medium text-[#6B7280]">Enter local number without leading zero.</p>
                                </div>
                            </div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 02: Confirm Network -->
                        <div data-aos="fade-up" data-aos-delay="60">
                            <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">02</span>
                                    <h2 class="font-heading text-xl font-semibold text-[#111827]">Confirm mobile network</h2>
                                </div>
                                <span data-rc-detect-badge class="text-xs font-semibold text-emerald-600"></span>
                            </div>

                            <div data-rc-operators class="grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                            <p class="mt-3 text-xs text-[#6B7280]">
                                Because numbers can move between networks, always confirm the carrier logo before paying.
                            </p>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 03: Pure Airtime Amount Picker -->
                        <div data-aos="fade-up" data-aos-delay="100">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">03</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]" data-rc-step3-title>Choose top-up amount (USD)</h2>
                            </div>

                            <div data-rc-airtime-panel class="space-y-4">
                                <div>
                                    <label for="rc-custom-amt" class="sr-only">Enter amount (USD)</label>
                                    <div class="flex items-center rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 focus-within:border-[#2F5BFF] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#2F5BFF]/10">
                                        <span class="text-base font-bold text-slate-400">$</span>
                                        <input
                                            id="rc-custom-amt"
                                            type="number"
                                            min="1"
                                            max="200"
                                            step="0.5"
                                            value="10"
                                            data-rc-custom
                                            placeholder="Enter amount (1 to 200)"
                                            aria-label="Enter USD amount"
                                            class="w-full bg-transparent px-2.5 py-3 text-base font-bold text-[#111827] placeholder:font-normal placeholder:text-slate-400 focus:outline-none"
                                        >
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">USD</span>
                                    </div>
                                    <p class="mt-1.5 text-xs text-[#6B7280]">Enter any amount from $1 to $200 USD, or pick a suggestion below.</p>
                                </div>

                                <div class="flex flex-wrap gap-2.5">
                                    <?php foreach ([2, 5, 10, 20, 50] as $amt): ?>
                                        <button
                                            type="button"
                                            data-rc-amt="<?= $amt ?>"
                                            class="cursor-pointer rounded-full border px-5 py-2 text-sm font-semibold transition <?= $amt === 10 ? 'border-royal bg-royal text-white shadow-xs' : 'border-[#E5E7EB] bg-[#FAFBFB] text-[#111827] hover:border-royal/40 hover:bg-white' ?>"
                                        >
                                            $<?= $amt ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT (4 cols): Flat Sticky Summary Rail (Hairline Divider, Zero Card Soup) -->
                    <aside class="space-y-6 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="120">
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-base font-semibold text-[#111827]">Live summary</h2>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Instant
                            </span>
                        </div>

                        <div class="space-y-2.5 border-y border-[#EAECEF] py-4 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#6B7280]">Recipient</span>
                                <span data-rc-summary-recipient class="font-mono text-xs font-semibold text-[#111827]">Nigeria (+234)</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#6B7280]">Network</span>
                                <span data-rc-summary-network class="font-semibold text-[#111827]">MTN</span>
                            </div>
                            <div class="flex items-baseline justify-between pt-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">You pay</span>
                                <span data-rc-pay-total class="font-heading text-2xl font-semibold text-royal">$10.00</span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <span data-rc-receive-label class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Receives ~</span>
                                <span data-rc-receive-val class="font-heading text-xl font-semibold text-emerald-700">₦15,200</span>
                            </div>
                            <p data-rc-rate-note class="pt-1 text-[11px] text-[#6B7280]">
                                Indicative rate &middot; Fee: <strong class="text-emerald-600">$0.00</strong>
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            <button type="button" data-rc-buy class="group btn-primary w-full justify-center py-3 text-sm">
                                <span>Send airtime now</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" data-rc-cart class="btn-secondary justify-center px-3 py-2 text-xs">
                                    <i class="ri-shopping-cart-2-line text-sm"></i>
                                    <span>Add to cart</span>
                                </button>
                                <button type="button" data-rc-save class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full border border-[#E5E7EB] bg-white px-3 py-2 text-xs font-medium text-[#111827] transition hover:border-royal/40">
                                    <i class="ri-bookmark-line text-sm text-brand-orange"></i>
                                    <span>Save number</span>
                                </button>
                            </div>
                        </div>

                        <p data-rc-feedback class="hidden text-xs font-semibold text-emerald-700"></p>

                        <div data-rc-recents-wrap class="hidden border-t border-[#EAECEF] pt-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">Saved numbers</p>
                            <div data-rc-recents class="mt-2 flex flex-wrap gap-1.5"></div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <div class="space-y-2 text-[13px] text-[#4B5563]">
                            <p class="font-semibold text-[#111827]">Need more?</p>
                            <a href="bulk-airtime.php" class="flex items-center gap-1.5 text-[#2F5BFF] hover:underline">
                                <i class="ri-stack-line text-xs"></i><span>Bulk CSV recharge</span>
                            </a>
                            <a href="mobile-data.php" class="flex items-center gap-1.5 text-[#2F5BFF] hover:underline">
                                <i class="ri-wifi-line text-xs"></i><span>Buy mobile data bundles</span>
                            </a>
                        </div>
                    </aside>

                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-airtime-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How airtime recharge works';
        $hwLead    = 'From entering a number to instant top-up in four clear steps.';
        $hwSkin    = 'orange';
        $hwSteps   = $airtimeSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. POPULAR COUNTRIES DIRECTORY (Click to load in tool)
             ========================================================= -->
        <section id="countries" class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span class="eyebrow">
                            <i class="ri-global-line text-sm text-brand-orange"></i>
                            <span>Supported markets</span>
                        </span>
                        <h2 class="section-title">Recharge by country</h2>
                    </div>
                    <p class="text-sm text-soft">Tap any market to preload its dial code and mobile networks.</p>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    <?php foreach ($rechargeCountries as $cc => $cd): ?>
                        <button
                            type="button"
                            data-quick-country="<?= htmlspecialchars($cc, ENT_QUOTES, 'UTF-8') ?>"
                            class="group flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-[#F9F9FA] p-4 text-left transition hover:-translate-y-0.5 hover:border-royal/30 hover:bg-white hover:shadow-xs"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <img src="../assets/img/flags/<?= strtolower($cc) ?>.svg" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover ring-1 ring-slate-200" loading="lazy">
                                <div class="min-w-0">
                                    <span class="block truncate font-heading text-sm font-semibold text-dark"><?= htmlspecialchars($cd['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="block text-xs text-soft"><?= htmlspecialchars($cd['dial'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= count($cd['operators']) ?> <?= count($cd['operators']) === 1 ? 'network' : 'networks' ?></span>
                                </div>
                            </div>
                            <i class="ri-arrow-up-right-line shrink-0 text-base text-slate-400 transition group-hover:text-brand-orange"></i>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- =========================================================
             5. AIRTIME FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'airtime-faqs';
        $faqBgClass = 'bg-[#F9F9FA]';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Airtime FAQs';
        $faqLead    = 'Straight answers on sending international airtime abroad.';
        $faqItems   = $airtimeFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
