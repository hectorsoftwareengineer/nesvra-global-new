<?php

declare(strict_types=1);
$pageTitle = 'Mobile Data Bundles | NESVRA Global';

// Real countries supporting mobile data bundles mirroring core/data/geo.php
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
    'IN' => [
        'name' => 'India', 'dial' => '+91', 'len' => 10, 'currency' => 'INR', 'symbol' => '₹', 'rate' => 84.1, 'dec' => 0,
        'example' => '98765 43210',
        'operators' => [
            ['name' => 'Airtel IN',   'logo' => 'assets/images/networks/airtel.svg',   'prefixes' => ['98','99','97']],
            ['name' => 'Vodafone IN', 'logo' => 'assets/images/networks/vodafone.svg', 'prefixes' => ['70','80','90']],
        ],
    ],
];

// Real data bundles template mirroring core/data/catalogue.php
$dataBundles = [
    ['name' => 'Daily 1 GB',    'gb' => 1,  'days' => 1,  'price' => 0.80, 'tag' => 'Quick top-up'],
    ['name' => 'Social 2 GB',   'gb' => 2,  'days' => 7,  'price' => 1.60, 'tag' => 'Social apps'],
    ['name' => 'Weekly 3 GB',   'gb' => 3,  'days' => 7,  'price' => 2.50, 'tag' => 'Popular'],
    ['name' => 'Monthly 10 GB', 'gb' => 10, 'days' => 30, 'price' => 7.00, 'tag' => 'Best value'],
    ['name' => 'Monthly 25 GB', 'gb' => 25, 'days' => 30, 'price' => 14.00, 'tag' => 'Heavy use'],
    ['name' => 'Mega 75 GB',    'gb' => 75, 'days' => 30, 'price' => 32.00, 'tag' => 'Home & work'],
];

$initialCountry = isset($rechargeCountries[strtoupper((string) ($_GET['country'] ?? ''))])
    ? strtoupper((string) $_GET['country'])
    : 'NG';

$dataSteps = [
    ['num' => '01', 'icon' => 'ri-global-line',       'title' => 'Enter the number',   'desc' => 'Pick the country and type the recipient number without the leading zero.'],
    ['num' => '02', 'icon' => 'ri-signal-tower-line', 'title' => 'Confirm the carrier','desc' => 'We suggest the mobile network from the prefix. Tap to adjust if ported.'],
    ['num' => '03', 'icon' => 'ri-wifi-line',         'title' => 'Pick a data bundle', 'desc' => 'Choose daily, weekly or monthly GB allowances with exact price upfront.'],
    ['num' => '04', 'icon' => 'ri-flashlight-line',   'title' => 'Active in seconds',  'desc' => 'The bundle applies directly to the recipient\'s SIM right after confirmation.'],
];

$dataFaqs = [
    ['How does buying a mobile data bundle differ from eSIM?', 'A mobile data bundle tops up an existing physical SIM card (great for family or friends at home). A travel eSIM is a digital SIM you install yourself before flying abroad.'],
    ['How fast is the data bundle activated?', 'Most bundles are applied to the recipient\'s mobile line within a minute of payment confirmation.'],
    ['Can I send a bundle to someone in another country?', 'Yes. Choose their country, enter their number, confirm their carrier, and pick any available bundle from the grid.'],
    ['Need calling credit instead of data?', 'Switch over to our dedicated Send Airtime page to send calling credit in custom or fixed USD amounts.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main
        id="app"
        data-airtime-page
        data-initial-mode="data"
        data-initial-country="<?= htmlspecialchars($initialCountry, ENT_QUOTES, 'UTF-8') ?>"
    >
        <script type="application/json" data-recharge-config><?= json_encode(['countries' => $rechargeCountries, 'bundles' => $dataBundles], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

        <!-- =========================================================
             1. WARM ORANGE HERO BLENDING INTO PURE WHITE (Matches Homepage Airtime & Data Card #FF8A00)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#1B1206] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #FF8A00 0%, #FF9E2C 44%, #FFC77D 72%, #FFF0D9 90%, #FFFFFF 100%);"
        >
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
                            <span class="text-[#1B1206]">Mobile data</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1B1206] sm:text-5xl lg:text-[62px]">
                            Mobile data bundles, delivered in seconds
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1B1206]/80 sm:text-lg">
                            Pick a daily, weekly or monthly data plan for any supported phone number. Exact allowance, validity and price shown before you pay.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <a href="#recharge-tool" class="group btn-primary">
                                <span>Choose a data bundle</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="airtime.php" class="btn-secondary">
                                <span>Send airtime instead</span>
                            </a>
                        </div>
                    </div>

                    <!-- Signature Homepage Airtime & Data Signal-Ring SVG Artwork -->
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
            </div>
        </section>

        <!-- =========================================================
             2. FLAT, ANIMATED 8/4 MOBILE DATA WORKSPACE (Zero Card Soup, Hairline Dividers)
             ========================================================= -->
        <section id="recharge-tool" class="relative z-10 w-full bg-white pt-8 pb-24 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- LEFT (8 cols): Clean Numbered 3-Step Data Bundle Flow on Pure White -->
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
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 03: Data Bundle Grid -->
                        <div data-aos="fade-up" data-aos-delay="100">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">03</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]" data-rc-step3-title>Choose a data bundle</h2>
                            </div>

                            <div data-rc-data-panel>
                                <div data-rc-bundles class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    <?php foreach ($dataBundles as $bi => $bd): ?>
                                        <button
                                            type="button"
                                            data-rc-bundle="<?= $bi ?>"
                                            data-price="<?= number_format((float) $bd['price'], 2) ?>"
                                            data-name="<?= htmlspecialchars($bd['name'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-days="<?= (int) $bd['days'] ?> days"
                                            class="flex cursor-pointer flex-col justify-between rounded-xl border p-4 text-left transition <?= $bi === 3 ? 'border-royal bg-royal/[0.04] ring-1 ring-royal' : 'border-[#E5E7EB] bg-[#FAFBFB] hover:border-royal/35 hover:bg-white' ?>"
                                        >
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="font-heading text-lg font-semibold text-[#111827]"><?= (int) $bd['gb'] ?> GB</span>
                                                <span class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-[#6B7280] ring-1 ring-[#E5E7EB]"><?= (int) $bd['days'] ?>d</span>
                                            </div>
                                            <p class="mt-0.5 text-xs font-medium text-[#6B7280]"><?= htmlspecialchars($bd['tag'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <span class="mt-3 block font-heading text-xl font-semibold text-royal">$<?= number_format((float) $bd['price'], 2) ?></span>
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
                                <span data-rc-pay-total class="font-heading text-2xl font-semibold text-royal">$7.00</span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <span data-rc-receive-label class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Data bundle</span>
                                <span data-rc-receive-val class="font-heading text-xl font-semibold text-emerald-700">10 GB · 30d</span>
                            </div>
                            <p data-rc-rate-note class="pt-1 text-[11px] text-[#6B7280]">
                                Monthly 10 GB · Fee: <strong class="text-emerald-600">$0.00</strong>
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            <button type="button" data-rc-buy class="group btn-primary w-full justify-center py-3 text-sm">
                                <span>Send data bundle</span>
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
                    </aside>

                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-data-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How mobile data works';
        $hwLead    = 'From choosing a bundle to active mobile data in four steps.';
        $hwSkin    = 'orange';
        $hwSteps   = $dataSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. MOBILE DATA FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'data-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Mobile data FAQs';
        $faqLead    = 'Everything to know about sending prepaid data bundles.';
        $faqItems   = $dataFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
