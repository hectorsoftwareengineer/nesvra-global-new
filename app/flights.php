<?php

declare(strict_types=1);
$pageTitle = 'Book Flights | NESVRA Global';

// Swap this single line with your preferred full-bleed flight hero image URL or local path.
$flightHeroImage = 'https://images.unsplash.com/photo-1530545124313-ce5e8eae55af?q=80&w=871&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D';

$airports = [
    'LHR' => 'LHR, London',
    'JFK' => 'JFK, New York',
    'CDG' => 'CDG, Paris',
    'LOS' => 'LOS, Lagos',
    'ACC' => 'ACC, Accra',
    'DXB' => 'DXB, Dubai',
    'NBO' => 'NBO, Nairobi',
    'YYZ' => 'YYZ, Toronto',
];

// Real local city photos (generated into app/assets/images/dest-*.jpg) — swap anytime.
$popularDestinations = [
    [
        'city'    => 'New York',
        'country' => 'United States',
        'from'    => 'LHR',
        'to'      => 'JFK',
        'cabin'   => 'Economy',
        'price'   => '$385',
        'image'   => 'assets/images/dest-newyork.jpg',
    ],
    [
        'city'    => 'Dubai',
        'country' => 'United Arab Emirates',
        'from'    => 'LHR',
        'to'      => 'DXB',
        'cabin'   => 'Economy',
        'price'   => '$468',
        'image'   => 'assets/images/dest-dubai.jpg',
    ],
    [
        'city'    => 'London',
        'country' => 'United Kingdom',
        'from'    => 'LOS',
        'to'      => 'LHR',
        'cabin'   => 'Economy',
        'price'   => '$690',
        'image'   => 'assets/images/dest-london.jpg',
    ],
    [
        'city'    => 'Paris',
        'country' => 'France',
        'from'    => 'JFK',
        'to'      => 'CDG',
        'cabin'   => 'Premium economy',
        'price'   => '$512',
        'image'   => 'assets/images/dest-paris.jpg',
    ],
];

$flightSteps = [
    ['num' => '01', 'icon' => 'ri-plane-line',        'title' => 'Compare live routes',  'desc' => 'Filter direct and 1-stop flights with cabin and checked bag allowances shown upfront.'],
    ['num' => '02', 'icon' => 'ri-shield-check-line', 'title' => 'Fare re-check',        'desc' => 'We re-verify seat availability and final price with the airline before you pay.'],
    ['num' => '03', 'icon' => 'ri-ticket-2-line',     'title' => 'Get your e-ticket',    'desc' => 'Receive your booking reference and e-ticket by email and inside your NESVRA account.'],
    ['num' => '04', 'icon' => 'ri-sim-card-2-line',   'title' => 'Add travel eSIM',      'desc' => 'Pair your destination eSIM before departure so you land with working mobile data.'],
];

$flightFaqs = [
    ['Are baggage allowances shown before I pay?', 'Yes. Every fare card clearly lists cabin bag and checked baggage rules before you move to checkout.'],
    ['Can I book one-way or return flights?', 'Yes. Switch between round trip and one way inside the search bar above.'],
    ['When is my e-ticket issued?', 'Your e-ticket is issued once the airline confirms your reservation after payment.'],
    ['What if the fare changes before I confirm?', 'Nothing is charged until we re-check the live fare and you confirm the final total.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-travel-page>

        <!-- =========================================================
             1. FULL-BLEED FLIGHT HERO (Edge-to-Edge Image + Floating Search Bar)
             ========================================================= -->
        <section class="relative w-full bg-white font-body">
            <!-- Full-bleed sky & aircraft photograph -->
            <div class="relative flex min-h-[490px] w-full flex-col justify-between overflow-hidden pt-28 pb-32 sm:min-h-[530px] sm:pt-32 sm:pb-32 lg:min-h-[560px] lg:pt-36 lg:pb-36">
                <img
                    src="<?= htmlspecialchars($flightHeroImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Commercial aircraft climbing through clear sky"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
                >

                <!-- Subtle dark left scrim so white copy pops cleanly without washing out the sky -->
                <div
                    class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(90deg, rgba(11,31,92,0.62) 0%, rgba(11,31,92,0.34) 44%, rgba(11,31,92,0.06) 78%, rgba(11,31,92,0) 100%);"
                    aria-hidden="true"
                ></div>

                <!-- Gentle bottom fade into pure white right behind the floating search card -->
                <div
                    class="pointer-events-none absolute inset-x-0 bottom-0 h-36"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.68) 72%, #FFFFFF 100%);"
                    aria-hidden="true"
                ></div>

                <!-- Left-aligned Editorial Copy -->
                <div class="relative z-10 mx-auto w-full max-w-[1320px] px-6 sm:px-10 lg:px-16">
                    <div class="max-w-xl" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/80">
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="travel.php" class="transition hover:text-white">Travel</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-brand-orange">Flights</span>
                        </nav>

                        <h1 class="mt-4 font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white [text-shadow:0_2px_20px_rgba(11,31,92,0.35)] sm:text-5xl lg:text-[60px]">
                            Fly anywhere
                        </h1>

                        <p class="mt-3.5 max-w-lg text-base font-medium leading-relaxed text-white/90 [text-shadow:0_1px_12px_rgba(11,31,92,0.35)] sm:text-lg">
                            Compare one-way and return fares with baggage rules shown upfront, then land connected with an eSIM.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-6">
                            <a href="#popular-destinations" class="group btn-primary">
                                <span>Explore routes</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="hotels.php" class="btn-secondary-light">
                                <span>Browse hotels</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating Single-Row Search Bar Bleeding Over the Bottom Edge -->
            <div class="relative z-20 mx-auto -mt-12 max-w-[1260px] px-4 sm:-mt-20 sm:px-8 lg:-mt-24 lg:px-12">
                <div class="rounded-[24px] bg-white p-5 shadow-[0_28px_70px_-20px_rgba(11,31,92,0.18)] ring-1 ring-slate-200/80 sm:p-6">
                    <form data-tr-panel="flights">
                        <!-- Top Row: Trip Type Tabs + Cabin Selector -->
                        <div class="flex flex-col gap-3.5 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-5">
                                <button
                                    type="button"
                                    data-tr-trip="round"
                                    class="inline-flex cursor-pointer items-center gap-1.5 border-b-2 border-[#2F5BFF] pb-1.5 text-xs font-medium text-[#2F5BFF] transition sm:text-sm"
                                >
                                    <i class="ri-arrow-left-right-line text-sm"></i>
                                    <span>Round trip</span>
                                    <span data-tr-trip-line class="sr-only"></span>
                                </button>
                                <button
                                    type="button"
                                    data-tr-trip="oneway"
                                    class="inline-flex cursor-pointer items-center gap-1.5 border-b-2 border-transparent pb-1.5 text-xs font-medium text-slate-500 transition hover:text-dark sm:text-sm"
                                >
                                    <i class="ri-arrow-right-line text-sm"></i>
                                    <span>One way</span>
                                    <span data-tr-trip-line class="sr-only"></span>
                                </button>
                            </div>

                            <div class="inline-flex items-center rounded-full bg-[#F5F6F9] p-1" role="group" aria-label="Cabin class">
                                <input type="hidden" id="tr-cabin" value="Economy">
                                <button
                                    type="button"
                                    data-tr-cabin="Economy"
                                    class="cursor-pointer rounded-full bg-white px-3.5 py-1.5 text-xs font-medium text-dark shadow-2xs transition"
                                >
                                    Economy
                                </button>
                                <button
                                    type="button"
                                    data-tr-cabin="Premium Economy"
                                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:text-dark"
                                >
                                    Premium
                                </button>
                                <button
                                    type="button"
                                    data-tr-cabin="Business"
                                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:text-dark"
                                >
                                    Business
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Row: Compact Airport / Date / Seats / Search Fields -->
                        <div class="mt-4 grid grid-cols-1 items-end gap-3 md:grid-cols-2 lg:grid-cols-[1.25fr_auto_1.25fr_1fr_1fr_0.65fr_auto]">
                            <!-- From -->
                            <div>
                                <label for="tr-from" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Where from?</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-flight-takeoff-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-from" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <?php foreach ($airports as $code => $label): ?>
                                            <option value="<?= $code ?>" <?= $code === 'LHR' ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Swap Button -->
                            <div class="hidden items-center justify-center pb-1.5 lg:flex">
                                <button
                                    type="button"
                                    data-tr-swap
                                    aria-label="Swap departure and destination"
                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-slate-200 bg-[#F8FAFC] text-slate-500 transition hover:border-[#2F5BFF] hover:bg-[#EEF2FF] hover:text-[#2F5BFF]"
                                >
                                    <i class="ri-arrow-left-right-line text-sm"></i>
                                </button>
                            </div>

                            <!-- To -->
                            <div>
                                <label for="tr-to" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Where to?</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-flight-land-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-to" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <?php foreach ($airports as $code => $label): ?>
                                            <option value="<?= $code ?>" <?= $code === 'DXB' ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Departure -->
                            <div>
                                <label for="tr-depart" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Departure</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-calendar-line shrink-0 text-base text-slate-400"></i>
                                    <input id="tr-depart" type="date" value="2027-01-12" class="w-full bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                </div>
                            </div>

                            <!-- Return -->
                            <div data-tr-return-wrap>
                                <label for="tr-return" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Return</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-calendar-check-line shrink-0 text-base text-slate-400"></i>
                                    <input id="tr-return" type="date" value="2027-01-19" class="w-full bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                </div>
                            </div>

                            <!-- Seats -->
                            <div>
                                <label for="tr-seats" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Seats</label>
                                <div class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-user-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-seats" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Search Button -->
                            <button
                                type="submit"
                                class="btn-primary h-[46px] justify-center px-6"
                            >
                                <i class="ri-search-line text-base leading-none"></i>
                                <span>Search</span>
                            </button>
                        </div>
                    </form>

                    <p data-tr-feedback class="mt-4 hidden rounded-xl bg-[#EEF2FF] px-4 py-3 text-xs font-semibold text-[#0B1F5C]"></p>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. POPULAR DESTINATIONS (Visual Photo Cards Grid)
             ========================================================= -->
        <section id="popular-destinations" class="relative z-10 w-full bg-white pt-16 pb-20 font-body sm:pt-20 sm:pb-28">
            <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-aos="fade-up">
                    <div>
                        <span class="eyebrow">
                            <i class="ri-compass-3-line text-sm text-[#2F5BFF]"></i>
                            <span>Popular destinations</span>
                        </span>
                        <h2 class="section-title">Routes travellers book most</h2>
                    </div>
                    <p class="max-w-sm text-sm text-soft">
                        Every route shows baggage rules upfront and pairs with a destination eSIM.
                    </p>
                </div>

                <div data-carousel-track="flights-dest" class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:grid lg:grid-cols-4 lg:gap-6 lg:overflow-visible lg:pb-0">
                    <?php foreach ($popularDestinations as $dest): ?>
                        <?php
                        $slug = strtolower($dest['to']);
                        $resultsUrl = 'flight-results.php?' . http_build_query([
                            'from' => $dest['from'],
                            'to' => $dest['to'],
                            'cabin' => $dest['cabin'],
                            'seats' => 1,
                        ]);
                        ?>
                        <article class="group flex w-[80vw] max-w-[320px] shrink-0 snap-center flex-col rounded-[32px] bg-white p-2 shadow-[0_14px_40px_-16px_rgba(11,31,92,0.18)] ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_26px_54px_-18px_rgba(11,31,92,0.28)] sm:w-[300px] lg:w-auto lg:max-w-none">
                            <!-- Full-bleed portrait photo inside rounded white frame -->
                            <div class="relative aspect-[2/3] min-h-[410px] w-full overflow-hidden rounded-[26px]">
                                <img
                                    src="<?= htmlspecialchars($dest['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($dest['city'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="h-full w-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105"
                                    loading="lazy"
                                >

                                <!-- Progressive dark blur gradient at bottom for crisp white text -->
                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[58%]"
                                    style="background: linear-gradient(180deg, rgba(10,16,30,0) 0%, rgba(10,16,30,0.48) 46%, rgba(10,16,30,0.88) 100%);"
                                    aria-hidden="true"
                                ></div>

                                <!-- Frosted Heart Button -->
                                <button
                                    type="button"
                                    data-wish="flight-<?= $slug ?>"
                                    aria-pressed="false"
                                    aria-label="Save <?= htmlspecialchars($dest['city'], ENT_QUOTES, 'UTF-8') ?> route"
                                    class="absolute top-3.5 right-3.5 z-10 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/25 text-white backdrop-blur-md transition hover:scale-105 hover:bg-white hover:text-rose-500"
                                >
                                    <i class="ri-heart-3-line text-base leading-none"></i>
                                </button>

                                <!-- Overlay Content -->
                                <div class="absolute inset-x-0 bottom-0 z-10 p-5 text-white">
                                    <h3 class="font-heading text-2xl font-semibold leading-tight tracking-[-0.02em]">
                                        <?= htmlspecialchars($dest['city'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="mt-0.5 text-sm font-medium text-white/80"><?= htmlspecialchars($dest['cabin'], ENT_QUOTES, 'UTF-8') ?></p>

                                    <div class="mt-3 flex items-center gap-4 text-xs font-medium text-white/95">
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="ri-price-tag-3-line text-sm text-white/80"></i>
                                            <span>from <strong><?= htmlspecialchars($dest['price'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="ri-flight-takeoff-line text-sm text-white/80"></i>
                                            <span><?= htmlspecialchars($dest['to'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                    </div>

                                    <a
                                        href="<?= htmlspecialchars($resultsUrl, ENT_QUOTES, 'UTF-8') ?>"
                                        class="mt-4 flex w-full items-center justify-center rounded-full bg-white py-3 text-sm font-semibold text-dark shadow-md transition hover:bg-brand-orange hover:text-white"
                                    >
                                        Search flight
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Mobile & Tablet Carousel Dots Indicator -->
                <div data-carousel-dots="flights-dest" class="mt-5 flex items-center justify-center gap-2 lg:hidden" aria-label="Popular destinations pagination">
                    <?php foreach ($popularDestinations as $di => $_): ?>
                        <button
                            type="button"
                            data-dot-idx="<?= $di ?>"
                            aria-label="Slide <?= $di + 1 ?>"
                            class="h-2 cursor-pointer rounded-full transition-all duration-300 <?= $di === 0 ? 'w-6 bg-brand-orange' : 'w-2 bg-slate-300' ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW FLIGHT BOOKING WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-flights-work';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How flight booking works';
        $hwLead    = 'Search, verify fares upfront and land connected in four steps.';
        $hwSkin    = 'navy';
        $hwSteps   = $flightSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. FLIGHT FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'flight-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Flight FAQs';
        $faqLead    = 'Everything to know about baggage rules, fare re-checks and e-tickets.';
        $faqItems   = $flightFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <!-- No Flights Found Instant Modal -->
    <div
        data-tr-modal="flights"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tr-modal-title-flights"
        class="fixed inset-0 z-[120] hidden items-center justify-center p-4"
    >
        <div data-tr-modal-close class="fixed inset-0 bg-[#0B1F5C]/45 backdrop-blur-sm transition-opacity"></div>

        <div class="relative z-10 w-full max-w-md overflow-hidden rounded-[30px] bg-white p-6 text-center shadow-[0_32px_80px_-20px_rgba(11,31,92,0.4)] ring-1 ring-slate-200/80 sm:p-8">
            <button
                type="button"
                data-tr-modal-close
                aria-label="Close modal"
                class="absolute top-4 right-4 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#F5F6F9] text-slate-500 transition hover:bg-slate-200 hover:text-dark"
            >
                <i class="ri-close-line text-lg leading-none"></i>
            </button>

            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FFF4E5] text-brand-orange ring-8 ring-[#FFF4E5]/50">
                <i class="ri-flight-takeoff-line text-2xl"></i>
            </span>

            <h2 id="tr-modal-title-flights" data-tr-modal-title class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark">
                No flights found
            </h2>
            <p data-tr-modal-body class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-slate-500">
                We don&apos;t have live seats for that route yet. Pick one of our available popular routes below.
            </p>

            <div class="mt-6 grid grid-cols-2 gap-2.5 text-left">
                <a href="flight-results.php?from=LHR&to=JFK&cabin=Economy&seats=1" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">LHR &rarr; JFK</span>
                    <span class="text-[11px] font-medium text-slate-500">New York &middot; $385</span>
                </a>
                <a href="flight-results.php?from=LHR&to=DXB&cabin=Economy&seats=1" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">LHR &rarr; DXB</span>
                    <span class="text-[11px] font-medium text-slate-500">Dubai &middot; $468</span>
                </a>
                <a href="flight-results.php?from=LOS&to=LHR&cabin=Economy&seats=1" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">LOS &rarr; LHR</span>
                    <span class="text-[11px] font-medium text-slate-500">London &middot; $690</span>
                </a>
                <a href="flight-results.php?from=JFK&to=CDG&cabin=Premium+economy&seats=1" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">JFK &rarr; CDG</span>
                    <span class="text-[11px] font-medium text-slate-500">Paris &middot; $512</span>
                </a>
            </div>

            <button type="button" data-tr-modal-close class="btn-primary mt-6 w-full justify-center py-3 text-sm">
                <span>Edit search</span>
            </button>
        </div>
    </div>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
