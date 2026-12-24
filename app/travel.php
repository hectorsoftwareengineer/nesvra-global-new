<?php

declare(strict_types=1);
$pageTitle = 'Flights & Hotels | NESVRA Global';

$initialTab = (($_GET['tab'] ?? 'flights') === 'hotels') ? 'hotels' : 'flights';

$airports = [
    'LHR' => 'London Heathrow (LHR)',
    'JFK' => 'New York JFK (JFK)',
    'CDG' => 'Paris Charles de Gaulle (CDG)',
    'LOS' => 'Lagos Murtala Muhammed (LOS)',
    'ACC' => 'Accra Kotoka (ACC)',
    'DXB' => 'Dubai International (DXB)',
    'NBO' => 'Nairobi Jomo Kenyatta (NBO)',
    'YYZ' => 'Toronto Pearson (YYZ)',
];

$cities = ['London', 'Paris', 'Dubai', 'New York', 'Lagos', 'Accra', 'Nairobi', 'Cape Town'];

$sampleFlights = [
    ['route' => 'London (LHR) to Dubai (DXB)',   'airline' => 'Direct & 1-stop options', 'baggage' => '23 kg checked included', 'price' => '$468', 'esim' => 'uae-3gb-7-days'],
    ['route' => 'Lagos (LOS) to London (LHR)',   'airline' => 'Direct & 1-stop options', 'baggage' => '2 × 23 kg checked',      'price' => '$690', 'esim' => 'uk-10gb-30-days'],
    ['route' => 'New York (JFK) to Paris (CDG)', 'airline' => 'Direct overnight flights', 'baggage' => 'Cabin + 23 kg option',  'price' => '$512', 'esim' => 'france-5gb-15-days'],
    ['route' => 'London (LHR) to Accra (ACC)',   'airline' => 'Flexible fare classes',   'baggage' => '23 kg checked included', 'price' => '$585', 'esim' => 'ghana-3gb-15-days'],
];

$sampleHotels = [
    ['name' => 'Central Boutique Stay', 'city' => 'Paris, France',     'perk' => 'Free cancellation up to 48h', 'price' => '$164 / night'],
    ['name' => 'Harbourfront Suites',   'city' => 'Dubai, UAE',        'perk' => 'Breakfast included option',   'price' => '$189 / night'],
    ['name' => 'Victoria Gardens Inn',  'city' => 'London, UK',        'perk' => 'Pay now, instant voucher',    'price' => '$172 / night'],
    ['name' => 'Atlantic Point Hotel',  'city' => 'Lagos, Nigeria',    'perk' => 'Free cancellation up to 24h', 'price' => '$128 / night'],
];

$travelSteps = [
    ['num' => '01', 'icon' => 'ri-search-line',       'title' => 'Search live options',   'desc' => 'Compare flights and hotels with baggage allowances and cancellation rules shown upfront.'],
    ['num' => '02', 'icon' => 'ri-shield-check-line', 'title' => 'Fare re-check',         'desc' => 'We re-verify the exact fare or room rate before you pay, so nothing changes after checkout.'],
    ['num' => '03', 'icon' => 'ri-ticket-2-line',     'title' => 'Confirm & get ticket',  'desc' => 'Your e-ticket or hotel voucher is issued once the airline or property confirms your booking.'],
    ['num' => '04', 'icon' => 'ri-sim-card-2-line',   'title' => 'Land connected',        'desc' => 'Add a travel eSIM for your destination so maps and messages work the moment you touch down.'],
];

$travelFaqs = [
    ['Are baggage and cancellation rules shown before I pay?', 'Yes. Every flight option lists cabin and checked bag allowances upfront, and every hotel rate clearly states whether free cancellation is available.'],
    ['How do I receive my e-ticket or hotel voucher?', 'Once the airline or property confirms your booking, your e-ticket number or stay voucher is emailed to you and stored in your NESVRA account.'],
    ['Can I add a travel eSIM to my trip?', 'Yes. You can grab a country, regional or global eSIM from our eSIM store and install it before departure so you are online as soon as you land.'],
    ['What happens if a fare or room price changes?', 'We re-check every fare and room rate before taking payment. Nothing is charged or booked until you confirm the final price.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-travel-page data-initial-tab="<?= htmlspecialchars($initialTab, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. ROYAL NAVY HERO BLENDING INTO PURE WHITE (Matches Homepage Travel #0B1F5C)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #07153F 0%, #0B1F5C 46%, #3A549C 72%, #BAC7EA 88%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-[#3D6EFF]/25 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Signature Homepage Travel Plane Arc & Sun Geometric SVG Artwork -->
            <div class="pointer-events-none absolute -top-4 -right-10 sm:top-4 sm:right-2 lg:right-12" aria-hidden="true">
                <div class="absolute inset-8 rounded-full bg-[#FF8A00]/20 blur-3xl"></div>
                <svg viewBox="0 0 200 200" class="relative h-56 w-56 opacity-90 sm:h-72 sm:w-72 lg:h-80 lg:w-80">
                    <path d="M24 150Q100 20 176 150" fill="none" stroke="#FFFFFF" stroke-opacity="0.38" stroke-width="5" stroke-dasharray="2 10" stroke-linecap="round"/>
                    <path d="M24 172h152" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="100" cy="64" r="22" fill="#FFD23F"/>
                    <g transform="translate(148 92) rotate(32)">
                        <path d="M-12 -13L18 0L-12 13L-5 0Z" fill="#FF8A00"/>
                    </g>
                </svg>
            </div>

            <!-- Atmospheric Cloud Horizon Blending Royal Navy Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-60 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1140px] px-6 sm:px-10">
                <div class="text-center">
                    <nav aria-label="Breadcrumb" class="flex items-center justify-center gap-1.5 text-xs font-semibold text-white/75">
                        <a href="index.php" class="transition hover:text-white">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-[#FFD23F]">Travel</span>
                    </nav>

                    <h1 class="mx-auto mt-5 max-w-3xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white sm:text-5xl lg:text-[62px]">
                        Plan the whole trip in one place
                    </h1>

                    <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                        Search flights and hotels with baggage and cancellation rules up front, then add an eSIM so you are online the moment you land.
                    </p>
                </div>

                <!-- Unified Flights / Hotels Search Workspace -->
                <div class="mx-auto mt-10 max-w-4xl rounded-[28px] bg-white p-5 text-dark shadow-[0_28px_70px_-20px_rgba(8,31,92,0.32)] ring-1 ring-slate-200/70 sm:p-7">
                    <!-- Tabs -->
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="inline-flex rounded-full bg-[#F5F6F9] p-1">
                            <button
                                type="button"
                                data-tr-tab="flights"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-5 py-2 text-xs font-medium transition sm:text-sm <?= $initialTab === 'flights' ? 'bg-[#0B1F5C] text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                            >
                                <i class="ri-plane-line text-base leading-none"></i>
                                <span>Flights</span>
                            </button>
                            <button
                                type="button"
                                data-tr-tab="hotels"
                                class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-5 py-2 text-xs font-medium transition sm:text-sm <?= $initialTab === 'hotels' ? 'bg-[#0B1F5C] text-white shadow-xs' : 'text-soft hover:text-dark' ?>"
                            >
                                <i class="ri-hotel-line text-base leading-none"></i>
                                <span>Hotels</span>
                            </button>
                        </div>

                        <p class="text-xs font-medium text-soft">
                            <i class="ri-shield-check-line mr-1 text-emerald-600"></i>
                            Fares re-checked before you pay
                        </p>
                    </div>

                    <!-- Flights Form -->
                    <form data-tr-panel="flights" class="<?= $initialTab === 'flights' ? '' : 'hidden ' ?>mt-5 space-y-4">
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label for="tr-from" class="block text-[11px] font-bold uppercase tracking-wider text-soft">From</label>
                                <select id="tr-from" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                    <?php foreach ($airports as $code => $label): ?>
                                        <option value="<?= $code ?>" <?= $code === 'LHR' ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="tr-to" class="block text-[11px] font-bold uppercase tracking-wider text-soft">To</label>
                                <select id="tr-to" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                    <?php foreach ($airports as $code => $label): ?>
                                        <option value="<?= $code ?>" <?= $code === 'DXB' ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="tr-depart" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Departure</label>
                                <input id="tr-depart" type="date" value="2027-01-12" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="tr-return" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Return</label>
                                <input id="tr-return" type="date" value="2027-01-19" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                            </div>
                        </div>

                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div class="flex flex-wrap items-center gap-3">
                                <select aria-label="Passengers" class="rounded-full border border-slate-200 bg-[#F9F9FA] px-4 py-2 text-xs font-semibold text-dark focus:border-[#0B1F5C] focus:outline-none">
                                    <option>1 passenger</option>
                                    <option>2 passengers</option>
                                    <option>3 passengers</option>
                                    <option>4 passengers</option>
                                </select>
                                <select aria-label="Cabin class" class="rounded-full border border-slate-200 bg-[#F9F9FA] px-4 py-2 text-xs font-semibold text-dark focus:border-[#0B1F5C] focus:outline-none">
                                    <option>Economy</option>
                                    <option>Premium Economy</option>
                                    <option>Business</option>
                                </select>
                            </div>

                            <button type="submit" class="group btn-primary justify-center">
                                <span>Search flights</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Hotels Form -->
                    <form data-tr-panel="hotels" class="<?= $initialTab === 'hotels' ? '' : 'hidden ' ?>mt-5 space-y-4">
                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label for="tr-city" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Destination</label>
                                <select id="tr-city" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                    <?php foreach ($cities as $c): ?>
                                        <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>" <?= $c === 'Paris' ? 'selected' : '' ?>><?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="tr-checkin" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Check-in</label>
                                <input id="tr-checkin" type="date" value="2027-01-05" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="tr-checkout" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Check-out</label>
                                <input id="tr-checkout" type="date" value="2027-01-08" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label for="tr-rooms" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Rooms</label>
                                    <select id="tr-rooms" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                        <option>1</option><option>2</option><option>3</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="tr-guests" class="block text-[11px] font-bold uppercase tracking-wider text-soft">Guests</label>
                                    <select id="tr-guests" class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3 py-2.5 text-sm font-semibold text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                        <option>1</option><option selected>2</option><option>3</option><option>4</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="group btn-primary justify-center">
                                <span>Search hotels</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Inline Search Preview Feedback -->
                    <p data-tr-feedback class="mt-4 hidden rounded-2xl bg-[#EEF2FF] px-4 py-3 text-xs font-semibold text-[#0B1F5C]"></p>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. POPULAR ROUTES & STAYS
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pt-6 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

                    <!-- Popular Flights Column -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200/80 bg-white shadow-[0_6px_28px_-14px_rgba(8,31,92,0.12)]">
                        <div class="relative h-52 overflow-hidden">
                            <img src="assets/images/travel-flight.webp" alt="Aircraft flying above the clouds" class="h-full w-full object-cover" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F5C]/85 via-[#0B1F5C]/25 to-transparent"></div>
                            <div class="absolute bottom-5 left-6 right-6 flex items-end justify-between text-white">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#FFD23F]">Flights</p>
                                    <h2 class="mt-1 font-heading text-2xl font-semibold">Popular routes</h2>
                                </div>
                                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">Baggage upfront</span>
                            </div>
                        </div>

                        <div class="divide-y divide-slate-100 p-2 sm:p-4">
                            <?php foreach ($sampleFlights as $f): ?>
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl p-3.5 transition hover:bg-[#F9F9FA]">
                                    <div>
                                        <p class="font-heading text-sm font-semibold text-dark sm:text-base"><?= htmlspecialchars($f['route'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="mt-0.5 text-xs text-soft"><?= htmlspecialchars($f['airline'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($f['baggage'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-right">
                                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-soft">From</span>
                                            <span class="font-heading text-lg font-semibold text-[#0B1F5C]"><?= htmlspecialchars($f['price'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </div>
                                        <a href="esim-plan.php?plan=<?= urlencode($f['esim']) ?>" class="rounded-full bg-[#EEF2FF] px-3 py-1.5 text-[11px] font-semibold text-[#0B1F5C] transition hover:bg-[#0B1F5C] hover:text-white">
                                            + eSIM
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Popular Hotels Column -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200/80 bg-white shadow-[0_6px_28px_-14px_rgba(8,31,92,0.12)]">
                        <div class="relative h-52 overflow-hidden">
                            <img src="assets/images/travel-hotel.jpg" alt="Modern boutique hotel stay" class="h-full w-full object-cover" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1F5C]/85 via-[#0B1F5C]/25 to-transparent"></div>
                            <div class="absolute bottom-5 left-6 right-6 flex items-end justify-between text-white">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#FFD23F]">Hotels</p>
                                    <h2 class="mt-1 font-heading text-2xl font-semibold">Featured stays</h2>
                                </div>
                                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">Clear rules</span>
                            </div>
                        </div>

                        <div class="divide-y divide-slate-100 p-2 sm:p-4">
                            <?php foreach ($sampleHotels as $h): ?>
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl p-3.5 transition hover:bg-[#F9F9FA]">
                                    <div>
                                        <p class="font-heading text-sm font-semibold text-dark sm:text-base"><?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="mt-0.5 text-xs text-soft"><?= htmlspecialchars($h['city'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($h['perk'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-soft">From</span>
                                        <span class="font-heading text-lg font-semibold text-[#0B1F5C]"><?= htmlspecialchars($h['price'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                </div>

                <!-- Travel Extras Strip (Flat Editorial Links — Zero Boxed Cards) -->
                <div class="mt-14 grid grid-cols-1 gap-8 border-t border-slate-200/80 pt-10 md:grid-cols-3">
                    <a href="esim.php" class="group flex items-start gap-3.5 transition" data-aos="fade-up">
                        <i class="ri-sim-card-2-line mt-0.5 text-xl text-[#2F5BFF]"></i>
                        <div>
                            <h3 class="font-heading text-base font-semibold text-dark group-hover:text-[#2F5BFF]">Travel eSIM</h3>
                            <p class="mt-1 text-sm text-soft">Data for your destination before you land.</p>
                        </div>
                    </a>

                    <a href="gift-cards.php?cat=travel" class="group flex items-start gap-3.5 transition" data-aos="fade-up" data-aos-delay="60">
                        <i class="ri-gift-2-line mt-0.5 text-xl text-[#E8553D]"></i>
                        <div>
                            <h3 class="font-heading text-base font-semibold text-dark group-hover:text-[#E8553D]">Travel gift cards</h3>
                            <p class="mt-1 text-sm text-soft">Gift a trip, a hotel stay or a ride.</p>
                        </div>
                    </a>

                    <a href="travel-help.php" class="group flex items-start gap-3.5 transition" data-aos="fade-up" data-aos-delay="120">
                        <i class="ri-question-line mt-0.5 text-xl text-[#0B1F5C]"></i>
                        <div>
                            <h3 class="font-heading text-base font-semibold text-dark group-hover:text-[#0B1F5C]">Travel help & policies</h3>
                            <p class="mt-1 text-sm text-soft">How booking, changes and refunds work.</p>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-travel-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How travel booking works';
        $hwLead    = 'Search, verify rules upfront and land connected in four steps.';
        $hwSkin    = 'navy';
        $hwSteps   = $travelSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. TRAVEL FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'travel-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Travel FAQs';
        $faqLead    = 'Everything to know about baggage, cancellations, e-tickets and eSIM add-ons.';
        $faqItems   = $travelFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
