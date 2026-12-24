<?php

declare(strict_types=1);

$from = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($_GET['from'] ?? 'JFK')) ?: 'JFK');
$to = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($_GET['to'] ?? 'LHR')) ?: 'LHR');
$airline = trim((string) ($_GET['airline'] ?? 'AirBlue Atlantic')) ?: 'AirBlue Atlantic';
$code = trim((string) ($_GET['code'] ?? 'AB 1234')) ?: 'AB 1234';
$dep = trim((string) ($_GET['dep'] ?? '08:30')) ?: '08:30';
$arr = trim((string) ($_GET['arr'] ?? '20:45')) ?: '20:45';
$dur = trim((string) ($_GET['dur'] ?? '7h 15m')) ?: '7h 15m';
$stops = trim((string) ($_GET['stops'] ?? 'Direct')) ?: 'Direct';
$cabin = trim((string) ($_GET['cabin'] ?? 'Economy')) ?: 'Economy';
$seats = max(1, min(9, (int) ($_GET['seats'] ?? 1)));
$fare = max(100, (float) ($_GET['price'] ?? 385));

$cityMap = [
    'LHR' => 'London', 'JFK' => 'New York', 'CDG' => 'Paris', 'LOS' => 'Lagos',
    'ACC' => 'Accra',  'DXB' => 'Dubai',    'NBO' => 'Nairobi', 'YYZ' => 'Toronto',
];
$destPhotos = [
    'JFK' => 'assets/images/dest-newyork.jpg',
    'DXB' => 'assets/images/dest-dubai.jpg',
    'LHR' => 'assets/images/dest-london.jpg',
    'CDG' => 'assets/images/dest-paris.jpg',
];

$fromCity = $cityMap[$from] ?? $from;
$toCity = $cityMap[$to] ?? $to;
$heroPhoto = $destPhotos[$to] ?? 'https://images.unsplash.com/photo-1530545124313-ce5e8eae55af?q=80&w=1200&auto=format&fit=crop';

$adultTotal = $fare * $seats;
$taxes = round($adultTotal * 0.177, 2);
$seatFee = 25.00 * $seats;
$grandTotal = $adultTotal + $taxes + $seatFee;

$pageTitle = 'Confirm Flight to ' . $toCity . ' | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-[#F6F8FC] text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main
        id="app"
        data-flight-booking
        data-adult-total="<?= number_format($adultTotal, 2, '.', '') ?>"
        data-taxes="<?= number_format($taxes, 2, '.', '') ?>"
        data-seat-fee="<?= number_format($seatFee, 2, '.', '') ?>"
    >
        <!-- Destination Photo Hero Blending Into Page Cloud Mist -->
        <section class="relative overflow-hidden pt-28 pb-24 sm:pt-32 sm:pb-28">
            <img
                src="<?= htmlspecialchars($heroPhoto, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($toCity, ENT_QUOTES, 'UTF-8') ?>"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <div
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(11,31,92,0.46) 0%, rgba(11,31,92,0.34) 52%, rgba(246,248,252,0.82) 86%, #F6F8FC 100%);"
                aria-hidden="true"
            ></div>
            <!-- Atmospheric cloud mist edge -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-32 opacity-70"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, #000 70%); mask-image: linear-gradient(180deg, transparent 0%, #000 70%);"
                aria-hidden="true"
            >
                <img src="assets/images/hero-clouds.png" alt="" class="h-full w-full object-cover object-bottom mix-blend-screen saturate-0">
            </div>

            <div class="relative z-10 mx-auto max-w-[1140px] px-4 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a
                        href="flight-results.php?from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>&cabin=<?= urlencode($cabin) ?>&seats=<?= $seats ?>"
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-dark shadow-sm backdrop-blur-sm transition hover:bg-white"
                    >
                        <i class="ri-arrow-left-line text-sm"></i>
                        <span>Back to flights</span>
                    </a>
                    <span class="rounded-full bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-dark shadow-sm backdrop-blur-sm">
                        Step 2 of 2 &middot; Review &amp; pay
                    </span>
                </div>

                <div class="mt-6 max-w-2xl text-white" data-aos="fade-up">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFD23F]">
                        <?= htmlspecialchars($from, ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($to, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($cabin, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.03em] [text-shadow:0_2px_18px_rgba(11,31,92,0.45)] sm:text-5xl">
                        Your trip to <?= htmlspecialchars($toCity, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <p class="mt-2 text-sm font-medium text-white/90 sm:text-base">
                        Review your boarding pass details and add passenger information before checkout.
                    </p>
                </div>
            </div>
        </section>

        <!-- Main 2-Column Checkout Layout -->
        <section class="relative z-20 mx-auto -mt-14 max-w-[1140px] px-4 pb-24 sm:px-8">
            <form data-fb-form class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">

                <!-- LEFT (7 cols): Boarding Pass + Passenger Form + Extras -->
                <div class="space-y-5 lg:col-span-7" data-aos="fade-up">
                    <!-- Boarding Pass Card with Real Tear Divider -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200/80 bg-white shadow-[0_18px_48px_-20px_rgba(11,31,92,0.16)]">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#2F5BFF] text-xs font-bold text-white shadow-xs">
                                        <?= htmlspecialchars(strtoupper(substr($airline, 0, 2)), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <div>
                                        <p class="font-heading text-base font-semibold text-dark"><?= htmlspecialchars($airline, ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="text-xs font-medium text-slate-400"><?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($stops, ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700">
                                    Fare held
                                </span>
                            </div>

                            <div class="mt-7 flex items-center gap-4">
                                <div>
                                    <p class="font-heading text-3xl font-semibold tracking-tight text-dark"><?= htmlspecialchars($dep, ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="mt-0.5 text-sm font-bold text-dark"><?= htmlspecialchars($from, ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="text-xs text-slate-400"><?= htmlspecialchars($fromCity, ENT_QUOTES, 'UTF-8') ?></p>
                                </div>

                                <div class="flex flex-1 flex-col items-center">
                                    <span class="text-xs font-medium text-slate-400"><?= htmlspecialchars($dur, ENT_QUOTES, 'UTF-8') ?></span>
                                    <div class="my-2 flex w-full items-center">
                                        <span class="h-2 w-2 rounded-full bg-[#2F5BFF]"></span>
                                        <span class="h-[1.5px] flex-1 border-t-[1.5px] border-dashed border-slate-300"></span>
                                        <i class="ri-plane-fill text-sm text-[#2F5BFF]"></i>
                                    </div>
                                    <span class="text-[11px] font-semibold text-emerald-600"><?= htmlspecialchars($stops, ENT_QUOTES, 'UTF-8') ?></span>
                                </div>

                                <div class="text-right">
                                    <p class="font-heading text-3xl font-semibold tracking-tight text-dark"><?= htmlspecialchars($arr, ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="mt-0.5 text-sm font-bold text-dark"><?= htmlspecialchars($to, ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="text-xs text-slate-400"><?= htmlspecialchars($toCity, ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Perforated stub -->
                        <div class="relative border-t-[1.5px] border-dashed border-slate-200 bg-[#FAFBFD] px-6 py-4">
                            <span class="absolute -left-2.5 -top-2.5 h-5 w-5 rounded-full bg-[#F6F8FC] ring-1 ring-slate-200/70" aria-hidden="true"></span>
                            <span class="absolute -right-2.5 -top-2.5 h-5 w-5 rounded-full bg-[#F6F8FC] ring-1 ring-slate-200/70" aria-hidden="true"></span>
                            <div class="grid grid-cols-4 gap-3 text-center">
                                <div><p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Terminal</p><p class="mt-0.5 text-sm font-bold text-dark">4</p></div>
                                <div><p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Gate</p><p class="mt-0.5 text-sm font-bold text-dark">B12</p></div>
                                <div><p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Seat</p><p data-fb-seat-label class="mt-0.5 text-sm font-bold text-dark">18A</p></div>
                                <div><p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Class</p><p class="mt-0.5 text-sm font-bold text-dark"><?= htmlspecialchars($cabin, ENT_QUOTES, 'UTF-8') ?></p></div>
                            </div>
                        </div>
                    </div>

                    <!-- Passenger Details Card -->
                    <div class="rounded-[28px] border border-slate-200/80 bg-white p-6 shadow-[0_10px_32px_-18px_rgba(11,31,92,0.1)]">
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-lg font-semibold text-dark">Passenger details</h2>
                            <span class="text-xs font-medium text-slate-400">Match your passport</span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="fb-name" class="block text-xs font-semibold text-slate-500">Full name</label>
                                <input id="fb-name" type="text" required placeholder="e.g. Samantha William" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-3.5 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="fb-email" class="block text-xs font-semibold text-slate-500">Email for e-ticket</label>
                                <input id="fb-email" type="email" required placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-3.5 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                            </div>
                        </div>

                        <!-- Optional Seat Add-on -->
                        <label class="mt-5 flex cursor-pointer items-center justify-between rounded-2xl border border-slate-200 bg-[#F8FAFC] px-4 py-3.5 transition hover:border-[#2F5BFF]/40">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" data-fb-seat-toggle checked class="h-4 w-4 accent-brand-orange">
                                <div>
                                    <p class="text-sm font-semibold text-dark">Reserve window seat (18A)</p>
                                    <p class="text-xs text-slate-500">Choose your spot before check-in opens</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-dark">+$<?= number_format($seatFee, 2) ?></span>
                        </label>
                    </div>
                </div>

                <!-- RIGHT (5 cols, sticky): Flat Price Summary Rail (Hairline Divider) -->
                <aside class="space-y-6 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-5 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h2 class="font-heading text-lg font-semibold text-dark">Price summary</h2>

                        <div class="mt-4 space-y-2.5 border-y border-[#EAECEF] py-4 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span><?= $seats ?> &times; Adult fare (<?= htmlspecialchars($cabin, ENT_QUOTES, 'UTF-8') ?>)</span>
                                <span class="font-semibold text-dark">$<?= number_format($adultTotal, 2) ?></span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Taxes &amp; airport fees</span>
                                <span class="font-semibold text-dark">$<?= number_format($taxes, 2) ?></span>
                            </div>
                            <div data-fb-seat-row class="flex justify-between text-slate-600">
                                <span>Seat selection (18A)</span>
                                <span class="font-semibold text-dark">$<?= number_format($seatFee, 2) ?></span>
                            </div>
                            <div class="flex items-baseline justify-between border-t border-[#EAECEF] pt-4">
                                <span class="font-heading text-base font-semibold text-dark">Total amount</span>
                                <span data-fb-grand-total class="font-heading text-3xl font-semibold text-[#0B1F5C]">$<?= number_format($grandTotal, 2) ?></span>
                            </div>
                        </div>

                        <button type="submit" class="group btn-primary mt-6 w-full justify-center py-3.5 text-sm">
                            <span>Continue to payment</span>
                            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                        </button>

                        <div class="mt-4 space-y-2 border-t border-[#EAECEF] pt-4 text-xs text-slate-500">
                            <p class="flex items-center gap-2"><i class="ri-shield-check-line text-sm text-emerald-600"></i>Fare re-checked before your card is charged</p>
                            <p class="flex items-center gap-2"><i class="ri-mail-check-line text-sm text-[#2F5BFF]"></i>E-ticket delivered to your email &amp; account</p>
                        </div>

                        <p data-fb-feedback class="mt-3 hidden rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800"></p>
                    </div>
                </aside>

            </form>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
