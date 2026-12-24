<?php

declare(strict_types=1);
$pageTitle = 'eSIM Setup, Compatibility & Guides | NESVRA Global';

$setupTabs = [
    'compatibility' => ['label' => 'Compatibility', 'icon' => 'ri-smartphone-line'],
    'how-it-works'  => ['label' => 'How it works',  'icon' => 'ri-lightbulb-flash-line'],
    'installation'  => ['label' => 'Installation',  'icon' => 'ri-qr-code-line'],
    'activation'    => ['label' => 'Activation',    'icon' => 'ri-signal-tower-line'],
    'top-up'        => ['label' => 'Top-ups',       'icon' => 'ri-add-circle-line'],
    'coverage'      => ['label' => 'Coverage',      'icon' => 'ri-global-line'],
];

$activeTab = isset($setupTabs[$_GET['tab'] ?? '']) ? (string) $_GET['tab'] : 'compatibility';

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

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-setup-hub data-initial-tab="<?= htmlspecialchars($activeTab, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. ELECTRIC BLUE SKY HERO BLENDING SEAMLESSLY INTO WHITE
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #1E44E3 0%, #2F5BFF 46%, #5B86FF 72%, #DCE8FF 90%, #FFFFFF 100%);"
        >
            <!-- Soft Radial Ambient Depth Behind Headline -->
            <div
                class="pointer-events-none absolute -top-24 left-1/4 h-[420px] w-[620px] -translate-x-1/2 rounded-full bg-[#68A0FF]/35 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Matching Homepage eSIM Geometric SVG Artwork (Luminous Layered Depth) -->
            <div class="pointer-events-none absolute -top-6 -right-12 sm:top-2 sm:right-0 lg:right-10" aria-hidden="true">
                <div class="absolute inset-8 rounded-full bg-[#FFD23F]/22 blur-3xl"></div>
                <svg viewBox="0 0 200 200" class="relative h-60 w-60 rotate-12 opacity-90 drop-shadow-[0_24px_48px_rgba(8,31,92,0.28)] sm:h-72 sm:w-72 lg:h-80 lg:w-80">
                    <path d="M52 26h66l34 34v114a8 8 0 0 1-8 8H52a8 8 0 0 1-8-8V34a8 8 0 0 1 8-8z" fill="#FFD23F"/>
                    <rect x="72" y="86" width="56" height="46" rx="9" fill="#FFFFFF"/>
                    <path d="M72 109h56M100 86v46" stroke="#FFD23F" stroke-width="3.5"/>
                    <circle cx="100" cy="154" r="6" fill="#0B1F5C"/>
                </svg>
            </div>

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
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-white/80">
                    <a href="index.php" class="transition hover:text-white">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="esim.php" class="transition hover:text-white">Travel eSIM</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-[#FFD23F]">Setup &amp; compatibility</span>
                </nav>

                <div class="mt-4 max-w-2xl" data-aos="fade-up">
                    <h1 class="font-heading text-3xl font-semibold leading-tight tracking-[-0.03em] text-white sm:text-4xl lg:text-[52px]">
                        eSIM setup &amp; help guide
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-white/90 sm:text-lg">
                        Everything you need in one place: check your phone, install before you fly, activate on arrival, and manage top-ups.
                    </p>
                </div>

                <!-- Luminous Pill Tab Bar Resting Directly On The Cloud Horizon -->
                <div class="mt-10 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-aos="fade-up" data-aos-delay="100">
                    <div role="tablist" aria-label="eSIM help topics" class="inline-flex min-w-max items-center gap-1.5 rounded-full border border-white/90 bg-white/95 p-1.5 shadow-[0_18px_46px_-12px_rgba(8,31,92,0.18)] backdrop-blur-xl">
                        <?php foreach ($setupTabs as $slug => $tab): ?>
                            <?php $on = $slug === $activeTab; ?>
                            <button
                                type="button"
                                role="tab"
                                data-setup-tab="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                                aria-selected="<?= $on ? 'true' : 'false' ?>"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold transition sm:text-sm <?= $on ? 'bg-royal text-white shadow-xs' : 'text-soft hover:bg-[#F5F6F9] hover:text-dark' ?>"
                            >
                                <i class="<?= htmlspecialchars($tab['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
                                <span><?= htmlspecialchars($tab['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. CLEAN EDITORIAL CONTENT AREA (Flat, Zero Card Soup, Hairline Dividers)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pt-8 pb-24 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- MAIN READING COLUMN (8 cols, flat open canvas) -->
                    <div class="min-w-0 max-w-[740px] lg:col-span-8" data-aos="fade-up">

                        <!-- TAB 1: COMPATIBILITY -->
                        <article data-setup-panel="compatibility" class="<?= $activeTab === 'compatibility' ? '' : 'hidden ' ?>space-y-7" data-esim-compat>
                            <script type="application/json" data-compat-json><?= json_encode($compatDevices, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

                            <header>
                                <p class="text-[13px] font-medium text-[#2F5BFF]">Device check</p>
                                <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                    Check if your phone supports eSIM
                                </h2>
                                <p class="mt-2.5 text-[15px] leading-7 text-[#4B5563]">
                                    Select your brand and model below. Your phone must also be <strong>carrier unlocked</strong> so it can accept a travel data profile.
                                </p>
                            </header>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="setup-brand" class="block text-xs font-semibold text-[#374151]">Phone brand</label>
                                    <select id="setup-brand" data-compat-brand class="mt-1.5 w-full rounded-lg border border-[#E5E7EB] bg-[#FAFBFB] px-3.5 py-2.5 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                        <option value="">Select brand</option>
                                        <?php foreach (array_keys($compatDevices) as $bName): ?>
                                            <option value="<?= htmlspecialchars($bName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($bName, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="setup-model" class="block text-xs font-semibold text-[#374151]">Model</label>
                                    <select id="setup-model" data-compat-model disabled class="mt-1.5 w-full rounded-lg border border-[#E5E7EB] bg-[#FAFBFB] px-3.5 py-2.5 text-sm font-medium text-[#111827] disabled:opacity-60 focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                        <option value="">Choose brand first</option>
                                    </select>
                                </div>
                            </div>

                            <div data-compat-result class="hidden rounded-lg p-4 text-sm font-medium leading-relaxed" aria-live="polite"></div>

                            <hr class="border-[#EAECEF]">

                            <div class="space-y-2">
                                <h3 class="font-heading text-lg font-semibold text-[#111827]">Fastest 3-second check</h3>
                                <p class="text-[15px] leading-7 text-[#374151]">
                                    Dial <code class="rounded bg-[#F3F4F6] px-1.5 py-0.5 font-mono text-[13px] font-semibold text-[#111827]">*#06#</code> on your keypad. If an <strong>EID number</strong> appears alongside your IMEI, your device has a built-in eSIM chip.
                                </p>
                            </div>
                        </article>

                        <!-- TAB 2: HOW IT WORKS -->
                        <article data-setup-panel="how-it-works" class="<?= $activeTab === 'how-it-works' ? '' : 'hidden ' ?>space-y-7">
                            <header>
                                <p class="text-[13px] font-medium text-[#2F5BFF]">Overview</p>
                                <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                    How a travel eSIM works
                                </h2>
                                <p class="mt-2.5 text-[15px] leading-7 text-[#4B5563]">
                                    An eSIM is a digital SIM chip built directly into your smartphone. Instead of swapping tiny plastic cards at the airport, you download a prepaid mobile data profile over Wi-Fi in under a minute.
                                </p>
                            </header>

                            <hr class="border-[#EAECEF]">

                            <ol class="divide-y divide-[#EAECEF]">
                                <?php
                                $howItems = [
                                    ['Dual-SIM convenience', 'Keep your regular SIM active for calls, SMS and WhatsApp while your NESVRA eSIM handles fast travel data.'],
                                    ['Zero roaming surprises', 'Pay once upfront for a fixed GB allowance or fair-use unlimited plan. No surprise carrier bills when you return.'],
                                    ['Ready before takeoff', 'Buy and install on Wi-Fi the night before your flight. Validity usually starts only when you connect at your destination.'],
                                    ['Hotspot included', 'Share your data connection with a laptop, tablet or travel companion at no extra charge.'],
                                ];
                                foreach ($howItems as $idx => $hi):
                                ?>
                                    <li class="flex items-start gap-4 py-4 first:pt-0">
                                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">
                                            0<?= $idx + 1 ?>
                                        </span>
                                        <div>
                                            <h3 class="font-heading text-base font-semibold text-[#111827]"><?= htmlspecialchars($hi[0], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <p class="mt-1 text-[15px] leading-7 text-[#4B5563]"><?= htmlspecialchars($hi[1], ENT_QUOTES, 'UTF-8') ?></p>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </article>

                        <!-- TAB 3: INSTALLATION -->
                        <article data-setup-panel="installation" class="<?= $activeTab === 'installation' ? '' : 'hidden ' ?>space-y-7" data-install-tabs>
                            <header class="flex flex-wrap items-end justify-between gap-4">
                                <div>
                                    <p class="text-[13px] font-medium text-[#2F5BFF]">Setup guide</p>
                                    <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                        Step-by-step installation
                                    </h2>
                                    <p class="mt-2 text-[15px] text-[#4B5563]">Stay connected to stable Wi-Fi while installing your eSIM profile.</p>
                                </div>
                                <div class="inline-flex rounded-lg border border-[#E5E7EB] bg-[#FAFBFB] p-1 text-xs">
                                    <button type="button" data-inst-tab="ios" class="cursor-pointer rounded-md bg-[#2F5BFF] px-3.5 py-1.5 font-medium text-white transition">iPhone</button>
                                    <button type="button" data-inst-tab="android" class="cursor-pointer rounded-md px-3.5 py-1.5 font-medium text-[#4B5563] transition hover:text-[#111827]">Android</button>
                                </div>
                            </header>

                            <hr class="border-[#EAECEF]">

                            <ol data-inst-panel="ios" class="list-decimal space-y-4 pl-5 text-[15px] leading-7 text-[#374151]">
                                <li><strong>Open Settings &rarr; Mobile Service</strong> (or Cellular) and tap <strong>Add eSIM</strong>.</li>
                                <li><strong>Scan your QR code</strong> from your NESVRA email or account. You can also enter the SM-DP+ address manually.</li>
                                <li><strong>Label your new line</strong> as <strong>Travel</strong> so you can easily tell it apart from your primary SIM.</li>
                                <li><strong>Set default lines</strong>: keep your <strong>Primary</strong> line for calls and SMS, and select <strong>Travel</strong> for mobile data once you land.</li>
                            </ol>

                            <ol data-inst-panel="android" class="hidden list-decimal space-y-4 pl-5 text-[15px] leading-7 text-[#374151]">
                                <li><strong>Open Network / SIM settings</strong>: go to <strong>Settings &rarr; Connections &rarr; SIM Manager</strong> (or Network &amp; internet &rarr; SIMs).</li>
                                <li><strong>Tap Add eSIM</strong> (or <strong>Download a SIM instead</strong>) and scan the QR code from your NESVRA order.</li>
                                <li><strong>Confirm download</strong> and wait a few seconds for the profile to finish downloading over Wi-Fi.</li>
                                <li><strong>Do not delete the eSIM</strong> until your trip finishes, as most eSIM QR codes can only be installed once.</li>
                            </ol>

                            <div class="border-l-2 border-amber-500 bg-amber-50/60 py-3 pl-4 pr-3 text-[14px] leading-relaxed text-amber-900">
                                <strong>Important:</strong> Do not delete an installed eSIM while troubleshooting. Most travel eSIMs can only be downloaded once per QR code.
                            </div>
                        </article>

                        <!-- TAB 4: ACTIVATION -->
                        <article data-setup-panel="activation" class="<?= $activeTab === 'activation' ? '' : 'hidden ' ?>space-y-7">
                            <header>
                                <p class="text-[13px] font-medium text-[#2F5BFF]">On arrival</p>
                                <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                    Activating when you land
                                </h2>
                                <p class="mt-2.5 text-[15px] leading-7 text-[#4B5563]">
                                    Once your plane touches down and you switch off Airplane Mode, follow these quick toggles to get online immediately.
                                </p>
                            </header>

                            <hr class="border-[#EAECEF]">

                            <ol class="list-decimal space-y-4 pl-5 text-[15px] leading-7 text-[#374151]">
                                <li><strong>Turn ON your Travel eSIM line</strong> inside Mobile Service / SIM Manager.</li>
                                <li><strong>Enable Data Roaming for the eSIM only</strong> so it joins local partner towers. Leave Data Roaming OFF on your home SIM.</li>
                                <li><strong>Toggle Airplane Mode once if needed</strong> and give your phone 30 to 60 seconds to connect.</li>
                                <li><strong>Check APN settings</strong> if no data flows. Most phones set it automatically; otherwise copy the APN from your order receipt.</li>
                            </ol>
                        </article>

                        <!-- TAB 5: TOP-UPS -->
                        <article data-setup-panel="top-up" class="<?= $activeTab === 'top-up' ? '' : 'hidden ' ?>space-y-7">
                            <header>
                                <p class="text-[13px] font-medium text-[#2F5BFF]">Manage data</p>
                                <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                    Adding more data mid-trip
                                </h2>
                                <p class="mt-2.5 text-[15px] leading-7 text-[#4B5563]">
                                    Running low before your trip ends? You never need to hunt for a SIM shop.
                                </p>
                            </header>

                            <hr class="border-[#EAECEF]">

                            <ol class="divide-y divide-[#EAECEF]">
                                <li class="flex items-start gap-4 py-4 first:pt-0">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">01</span>
                                    <div>
                                        <h3 class="font-heading text-lg font-semibold text-[#111827]">One-tap top-up (where supported)</h3>
                                        <p class="mt-1.5 text-[15px] leading-7 text-[#4B5563]">
                                            Open <strong>My eSIMs</strong> in your NESVRA account and choose a top-up pack for the same eSIM without scanning a new QR code.
                                        </p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-4 py-4">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">02</span>
                                    <div>
                                        <h3 class="font-heading text-lg font-semibold text-[#111827]">Fresh plan in 60 seconds</h3>
                                        <p class="mt-1.5 text-[15px] leading-7 text-[#4B5563]">
                                            If a network partner does not support top-ups on your plan, buy a fresh plan on NESVRA and receive a new QR code immediately.
                                        </p>
                                    </div>
                                </li>
                            </ol>
                        </article>

                        <!-- TAB 6: COVERAGE -->
                        <article data-setup-panel="coverage" class="<?= $activeTab === 'coverage' ? '' : 'hidden ' ?>space-y-7">
                            <header>
                                <p class="text-[13px] font-medium text-[#2F5BFF]">Networks</p>
                                <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-3xl">
                                    Coverage, speeds &amp; partner networks
                                </h2>
                                <p class="mt-2.5 text-[15px] leading-7 text-[#4B5563]">
                                    Every NESVRA eSIM plan lists its exact destination countries, partner carriers, and whether 5G is supported before you pay.
                                </p>
                            </header>

                            <hr class="border-[#EAECEF]">

                            <ol class="divide-y divide-[#EAECEF]">
                                <li class="flex items-start gap-4 py-4 first:pt-0">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">01</span>
                                    <div>
                                        <h3 class="font-heading text-lg font-semibold text-[#111827]">Local, Regional &amp; Global</h3>
                                        <p class="mt-1.5 text-[15px] leading-7 text-[#4B5563]">
                                            Choose a Local plan for single-country value, Regional for border-hopping (Europe 35, Africa 18, Asia 14), or Global for 120+ destinations on one profile.
                                        </p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-4 py-4">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">02</span>
                                    <div>
                                        <h3 class="font-heading text-lg font-semibold text-[#111827]">5G &amp; 4G LTE speeds</h3>
                                        <p class="mt-1.5 text-[15px] leading-7 text-[#4B5563]">
                                            Plans marked 5G connect at 5G speeds wherever supported by your phone and the local partner tower, automatically falling back to 4G LTE in rural areas.
                                        </p>
                                    </div>
                                </li>
                            </ol>
                        </article>

                    </div>

                    <!-- FLAT RIGHT RAIL (4 cols, subtle hairline border, zero card soup) -->
                    <aside class="space-y-7 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="120">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#111827]">Ready for your trip?</h2>
                            <p class="mt-1.5 text-[14px] leading-relaxed text-[#4B5563]">
                                Pick a Local, Regional or Global eSIM and install it on Wi-Fi in under a minute.
                            </p>
                            <div class="mt-4 flex flex-col gap-2.5">
                                <a href="esim.php" class="group btn-primary justify-center text-sm">
                                    <span>Browse eSIM plans</span>
                                    <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                                </a>
                                <a href="esim.php?scope=regional" class="btn-secondary justify-center text-sm">
                                    <span>Regional multi-country</span>
                                </a>
                            </div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <div>
                            <p class="text-[13px] font-semibold text-[#111827]">Need help with setup?</p>
                            <p class="mt-1 text-[13px] leading-relaxed text-[#4B5563]">
                                Rihana answers 24/7 or hands over directly to a person.
                            </p>
                            <a href="index.php#benefits" class="mt-3 inline-flex items-center gap-1 text-[13px] font-semibold text-[#2F5BFF] hover:underline">
                                <span>Get support</span>
                                <i class="ri-arrow-right-line text-xs"></i>
                            </a>
                        </div>
                    </aside>

                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
