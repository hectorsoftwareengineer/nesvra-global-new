<?php

declare(strict_types=1);
$pageTitle = 'Book Hotels | NESVRA Global';

// Swap this single line with your preferred full-bleed hotel hero image URL or local path.
$hotelHeroImage = 'https://images.unsplash.com/photo-1649924305566-4b2c9b91d909?q=80&w=1031&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D';

$cities = ['Paris', 'London', 'Dubai', 'New York', 'Lagos', 'Accra', 'Nairobi', 'Cape Town'];

// Real local city photos (generated into app/assets/images/dest-*.jpg) — swap anytime.
$featuredHotels = [
    [
        'name'   => 'Central Boutique Stay',
        'city'   => 'Paris',
        'country'=> 'France',
        'perk'   => 'Free cancel 48h',
        'rating' => '4.8',
        'price'  => '$164',
        'image'  => 'assets/images/dest-paris.jpg',
    ],
    [
        'name'   => 'Harbourfront Suites',
        'city'   => 'Dubai',
        'country'=> 'United Arab Emirates',
        'perk'   => 'Breakfast option',
        'rating' => '4.9',
        'price'  => '$189',
        'image'  => 'assets/images/dest-dubai.jpg',
    ],
    [
        'name'   => 'Victoria Gardens Inn',
        'city'   => 'London',
        'country'=> 'United Kingdom',
        'perk'   => 'Instant voucher',
        'rating' => '4.7',
        'price'  => '$172',
        'image'  => 'assets/images/dest-london.jpg',
    ],
    [
        'name'   => 'Midtown Glass Tower',
        'city'   => 'New York',
        'country'=> 'United States',
        'perk'   => 'Free cancel 24h',
        'rating' => '4.8',
        'price'  => '$215',
        'image'  => 'assets/images/dest-newyork.jpg',
    ],
];

$hotelSteps = [
    ['num' => '01', 'icon' => 'ri-hotel-line',        'title' => 'Pick your city',        'desc' => 'Browse stays with room types, taxes and cancellation deadlines shown upfront.'],
    ['num' => '02', 'icon' => 'ri-shield-check-line', 'title' => 'Rate re-check',         'desc' => 'We confirm live availability and final total with the property before charging you.'],
    ['num' => '03', 'icon' => 'ri-file-list-3-line',  'title' => 'Instant stay voucher',  'desc' => 'Receive your hotel voucher by email and keep it ready inside your NESVRA account.'],
    ['num' => '04', 'icon' => 'ri-sim-card-2-line',   'title' => 'Stay connected',        'desc' => 'Add a travel eSIM for your destination so maps and check-in messages always load.'],
];

$hotelFaqs = [
    ['Are cancellation rules shown before I book?', 'Yes. Every room option clearly states whether free cancellation is available and the exact cut-off time.'],
    ['Can I book multiple rooms at once?', 'Yes. Choose up to 3 rooms and adjust guests directly inside the search bar above.'],
    ['When do I receive my hotel voucher?', 'Your voucher is emailed and saved in your NESVRA account as soon as the property confirms your booking.'],
    ['Are local taxes included in the price?', 'We show the full room total and any property-collected fees before you confirm payment.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-travel-page>

        <!-- =========================================================
             1. FULL-BLEED HOTEL HERO (Edge-to-Edge Image + Floating Search Bar)
             ========================================================= -->
        <section class="relative w-full bg-white font-body">
            <div class="relative flex min-h-[490px] w-full flex-col justify-between overflow-hidden pt-28 pb-32 sm:min-h-[530px] sm:pt-32 sm:pb-32 lg:min-h-[560px] lg:pt-36 lg:pb-36">
                <img
                    src="<?= htmlspecialchars($hotelHeroImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Modern boutique hotel room and balcony view"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
                >

                <!-- Subtle dark left scrim so white copy pops cleanly without washing out the hotel photo -->
                <div
                    class="pointer-events-none absolute inset-0"
                    style="background: linear-gradient(90deg, rgba(11,31,92,0.68) 0%, rgba(11,31,92,0.38) 44%, rgba(11,31,92,0.08) 78%, rgba(11,31,92,0) 100%);"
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
                            <span class="text-brand-orange">Hotels</span>
                        </nav>

                        <h1 class="mt-4 font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white [text-shadow:0_2px_20px_rgba(11,31,92,0.35)] sm:text-5xl lg:text-[64px]">
                            Stay anywhere
                        </h1>

                        <p class="mt-3.5 max-w-md text-base font-medium leading-relaxed text-white/90 [text-shadow:0_1px_12px_rgba(11,31,92,0.35)] sm:text-lg">
                            Compare rooms with clear cancellation rules and no hidden surprises, then keep your stay voucher in one account.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-6">
                            <a href="#featured-stays" class="group btn-primary">
                                <span>Explore stays</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="flights.php" class="btn-secondary-light">
                                <span>Browse flights</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating Single-Row Hotel Search Bar -->
            <div class="relative z-20 mx-auto -mt-12 max-w-[1260px] px-4 sm:-mt-20 sm:px-8 lg:-mt-24 lg:px-12">
                <div class="rounded-[24px] bg-white p-5 shadow-[0_28px_70px_-20px_rgba(11,31,92,0.18)] ring-1 ring-slate-200/80 sm:p-6">
                    <form data-tr-panel="hotels">
                        <!-- Top Row: Stay Type Label + Segmented Pill Filter -->
                        <div class="flex flex-col gap-3.5 border-b border-slate-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-2 text-xs font-semibold text-royal sm:text-sm">
                                <i class="ri-hotel-line text-base"></i>
                                <span>Search stays</span>
                            </div>

                            <div class="inline-flex items-center rounded-full bg-[#F5F6F9] p-1" role="group" aria-label="Property type">
                                <input type="hidden" id="tr-cabin" value="All stays">
                                <button
                                    type="button"
                                    data-tr-cabin="All stays"
                                    class="cursor-pointer rounded-full bg-white px-3.5 py-1.5 text-xs font-medium text-dark shadow-2xs transition"
                                >
                                    All stays
                                </button>
                                <button
                                    type="button"
                                    data-tr-cabin="Hotels"
                                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:text-dark"
                                >
                                    Hotels
                                </button>
                                <button
                                    type="button"
                                    data-tr-cabin="Apartments"
                                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-slate-500 transition hover:text-dark"
                                >
                                    Apartments
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Row: Destination / Dates / Rooms / Guests / Search -->
                        <div class="mt-4 grid grid-cols-1 items-end gap-3 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_0.65fr_0.65fr_auto]">
                            <div>
                                <label for="tr-city" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Where are you going?</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-map-pin-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-city" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <?php foreach ($cities as $c): ?>
                                            <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>" <?= $c === 'Paris' ? 'selected' : '' ?>><?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="tr-checkin" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Check-in</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-calendar-line shrink-0 text-base text-slate-400"></i>
                                    <input id="tr-checkin" type="date" value="2027-01-05" class="w-full bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="tr-checkout" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Check-out</label>
                                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-calendar-check-line shrink-0 text-base text-slate-400"></i>
                                    <input id="tr-checkout" type="date" value="2027-01-08" class="w-full bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="tr-rooms" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Rooms</label>
                                <div class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-door-open-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-rooms" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <option>1</option><option>2</option><option>3</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="tr-guests" class="mb-1.5 block text-[11px] font-semibold text-slate-500">Guests</label>
                                <div class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2.5 focus-within:border-[#2F5BFF] focus-within:ring-2 focus-within:ring-[#2F5BFF]/15">
                                    <i class="ri-user-line shrink-0 text-base text-slate-400"></i>
                                    <select id="tr-guests" class="w-full cursor-pointer bg-transparent text-sm font-semibold text-dark focus:outline-none">
                                        <option>1</option><option selected>2</option><option>3</option><option>4</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn-primary h-[46px] justify-center px-6">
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
             2. FEATURED STAYS (Visual Photo Cards Grid)
             ========================================================= -->
        <section id="featured-stays" class="relative z-10 w-full bg-white pt-16 pb-20 font-body sm:pt-20 sm:pb-28">
            <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-aos="fade-up">
                    <div>
                        <span class="eyebrow">
                            <i class="ri-hotel-line text-sm text-brand-orange"></i>
                            <span>Featured stays</span>
                        </span>
                        <h2 class="section-title">Popular hotels this season</h2>
                    </div>
                    <p class="max-w-sm text-sm text-soft">
                        Every stay lists cancellation deadlines upfront and pairs with a destination eSIM.
                    </p>
                </div>

                <div data-carousel-track="hotels-dest" class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:grid lg:grid-cols-4 lg:gap-6 lg:overflow-visible lg:pb-0">
                    <?php foreach ($featuredHotels as $h): ?>
                        <?php
                        $hSlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $h['city']));
                        $hotelResultsUrl = 'hotel-results.php?' . http_build_query([
                            'city' => $h['city'],
                            'rooms' => 1,
                            'guests' => 2,
                        ]);
                        ?>
                        <article class="group flex w-[80vw] max-w-[320px] shrink-0 snap-center flex-col rounded-[32px] bg-white p-2 shadow-[0_14px_40px_-16px_rgba(11,31,92,0.18)] ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_26px_54px_-18px_rgba(11,31,92,0.28)] sm:w-[300px] lg:w-auto lg:max-w-none">
                            <!-- Full-bleed portrait photo inside rounded white frame -->
                            <div class="relative aspect-[2/3] min-h-[410px] w-full overflow-hidden rounded-[26px]">
                                <img
                                    src="<?= htmlspecialchars($h['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="h-full w-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105"
                                    loading="lazy"
                                >

                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-[58%]"
                                    style="background: linear-gradient(180deg, rgba(10,16,30,0) 0%, rgba(10,16,30,0.48) 46%, rgba(10,16,30,0.88) 100%);"
                                    aria-hidden="true"
                                ></div>

                                <button
                                    type="button"
                                    data-wish="hotel-<?= htmlspecialchars($hSlug, ENT_QUOTES, 'UTF-8') ?>"
                                    aria-pressed="false"
                                    aria-label="Save <?= htmlspecialchars($h['city'], ENT_QUOTES, 'UTF-8') ?> stay"
                                    class="absolute top-3.5 right-3.5 z-10 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/25 text-white backdrop-blur-md transition hover:scale-105 hover:bg-white hover:text-rose-500"
                                >
                                    <i class="ri-heart-3-line text-base leading-none"></i>
                                </button>

                                <div class="absolute inset-x-0 bottom-0 z-10 p-5 text-white">
                                    <h3 class="font-heading text-2xl font-semibold leading-tight tracking-[-0.02em]">
                                        <?= htmlspecialchars($h['city'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="mt-0.5 text-sm font-medium text-white/80"><?= htmlspecialchars($h['perk'], ENT_QUOTES, 'UTF-8') ?></p>

                                    <div class="mt-3 flex items-center gap-4 text-xs font-medium text-white/95">
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="ri-price-tag-3-line text-sm text-white/80"></i>
                                            <span>from <strong><?= htmlspecialchars($h['price'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="ri-star-fill text-sm text-brand-orange"></i>
                                            <span><?= htmlspecialchars($h['rating'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                    </div>

                                    <a
                                        href="<?= htmlspecialchars($hotelResultsUrl, ENT_QUOTES, 'UTF-8') ?>"
                                        class="mt-4 flex w-full items-center justify-center rounded-full bg-white py-3 text-sm font-semibold text-dark shadow-md transition hover:bg-brand-orange hover:text-white"
                                    >
                                        Search stay
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Mobile & Tablet Carousel Dots Indicator -->
                <div data-carousel-dots="hotels-dest" class="mt-5 flex items-center justify-center gap-2 lg:hidden" aria-label="Featured stays pagination">
                    <?php foreach ($featuredHotels as $di => $_): ?>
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
             3. HOW HOTEL BOOKING WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-hotels-work';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How hotel booking works';
        $hwLead    = 'Choose a stay, verify cancellation terms and check in smoothly.';
        $hwSkin    = 'navy';
        $hwSteps   = $hotelSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. HOTEL FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'hotel-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Hotel FAQs';
        $faqLead    = 'Good to know about cancellations, multi-room stays and vouchers.';
        $faqItems   = $hotelFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <!-- No Stays Found Instant Modal -->
    <div
        data-tr-modal="hotels"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tr-modal-title-hotels"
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
                <i class="ri-hotel-line text-2xl"></i>
            </span>

            <h2 id="tr-modal-title-hotels" data-tr-modal-title class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark">
                No stays found
            </h2>
            <p data-tr-modal-body class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-slate-500">
                We don&apos;t have properties in that city yet. Explore one of our available destinations below.
            </p>

            <div class="mt-6 grid grid-cols-2 gap-2.5 text-left">
                <a href="hotel-results.php?city=Paris&rooms=1&guests=2" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">Paris</span>
                    <span class="text-[11px] font-medium text-slate-500">From $164 / night</span>
                </a>
                <a href="hotel-results.php?city=Dubai&rooms=1&guests=2" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">Dubai</span>
                    <span class="text-[11px] font-medium text-slate-500">From $189 / night</span>
                </a>
                <a href="hotel-results.php?city=London&rooms=1&guests=2" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">London</span>
                    <span class="text-[11px] font-medium text-slate-500">From $172 / night</span>
                </a>
                <a href="hotel-results.php?city=New+York&rooms=1&guests=2" class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] px-3.5 py-2.5 transition hover:border-brand-orange hover:bg-[#FFF9F2]">
                    <span class="block text-xs font-bold text-dark">New York</span>
                    <span class="text-[11px] font-medium text-slate-500">From $215 / night</span>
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
