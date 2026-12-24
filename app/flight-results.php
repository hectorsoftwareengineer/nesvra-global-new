<?php

declare(strict_types=1);

require __DIR__ . '/data/travel-catalogue.php';

$from = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($_GET['from'] ?? 'LHR')) ?: 'LHR');
$to = strtoupper(preg_replace('/[^A-Za-z]/', '', (string) ($_GET['to'] ?? 'JFK')) ?: 'JFK');
$cabin = trim((string) ($_GET['cabin'] ?? 'Economy')) ?: 'Economy';
$seats = max(1, min(9, (int) ($_GET['seats'] ?? 1)));
$depart = trim((string) ($_GET['depart'] ?? '2027-01-12')) ?: '2027-01-12';

$fromCity = $travelCityByCode[$from] ?? $from;
$toCity = $travelCityByCode[$to] ?? $to;
$routeKey = $from . '-' . $to;

// Strict match against the real shared travel catalogue (no fake fallback for unmatched routes)
$offers = ($from !== $to && ($_GET['empty'] ?? '') !== '1') ? ($travelFlightOffers[$routeKey] ?? []) : [];
$forceEmpty = empty($offers);

$baseFare = !empty($offers) ? (int) min(array_column($offers, 'price')) : 385;
$dateStrip = [
    ['dow' => 'Sun', 'day' => '10 Jan', 'price' => $baseFare + 13, 'active' => false],
    ['dow' => 'Mon', 'day' => '11 Jan', 'price' => $baseFare + 27, 'active' => false],
    ['dow' => 'Tue', 'day' => '12 Jan', 'price' => $baseFare,      'active' => true],
    ['dow' => 'Wed', 'day' => '13 Jan', 'price' => $baseFare + 17, 'active' => false],
    ['dow' => 'Thu', 'day' => '14 Jan', 'price' => $baseFare + 5,  'active' => false],
];

$pageTitle = $from . ' to ' . $to . ' Flights | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-[#F6F8FC] text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-flight-results data-base-fare="<?= $baseFare ?>">

        <!-- Vibrant Sky & Aircraft Header (uses same photo as flights.php, no milky whitewash) -->
        <section class="relative overflow-hidden pt-28 pb-12 sm:pt-32 sm:pb-14">
            <img
                src="https://images.unsplash.com/photo-1530545124313-ce5e8eae55af?q=80&w=871&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                alt="Aircraft flying through bright blue sky"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <!-- Subtle dark vignette for crisp white text + clean bottom fade into page bg -->
            <div
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(11,31,92,0.28) 0%, rgba(11,31,92,0.18) 48%, rgba(246,248,252,0.72) 84%, #F6F8FC 100%);"
                aria-hidden="true"
            ></div>

            <div class="relative z-10 mx-auto max-w-[960px] px-4 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="flights.php" class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-dark shadow-sm backdrop-blur-sm transition hover:bg-white">
                        <i class="ri-arrow-left-line text-sm"></i>
                        <span>Change search</span>
                    </a>
                    <span class="rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm backdrop-blur-sm">
                        <?= htmlspecialchars($depart, ENT_QUOTES, 'UTF-8') ?> &bull; <?= $seats ?> Passenger<?= $seats > 1 ? 's' : '' ?> &bull; <?= htmlspecialchars($cabin, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>

                <div class="mt-5 flex flex-wrap items-baseline gap-3">
                    <h1 class="font-heading text-3xl font-semibold tracking-[-0.03em] text-white [text-shadow:0_2px_16px_rgba(11,31,92,0.35)] sm:text-4xl">
                        <?= htmlspecialchars($from, ENT_QUOTES, 'UTF-8') ?>
                        <i class="ri-arrow-right-line mx-1 text-2xl text-brand-orange"></i>
                        <?= htmlspecialchars($to, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <p class="text-sm font-semibold text-white/90 [text-shadow:0_1px_10px_rgba(11,31,92,0.35)]">
                        <?= htmlspecialchars($fromCity, ENT_QUOTES, 'UTF-8') ?> to <?= htmlspecialchars($toCity, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <!-- 5-Day Fare Date Strip (hidden when no flights found) -->
                <?php if (!$forceEmpty): ?>
                    <div class="mt-6 grid grid-cols-5 gap-2 sm:gap-3" role="group" aria-label="Choose departure date">
                        <?php foreach ($dateStrip as $idx => $d): ?>
                            <button
                                type="button"
                                data-fr-date="<?= (int) $d['price'] ?>"
                                data-fr-date-label="<?= htmlspecialchars($d['dow'] . ', ' . $d['day'], ENT_QUOTES, 'UTF-8') ?>"
                                class="flex h-[100px] cursor-pointer flex-col items-center justify-center rounded-2xl border px-2 py-3 text-center transition <?= $d['active'] ? 'border-[#2F5BFF] bg-[#2F5BFF] text-white shadow-[0_12px_28px_-10px_rgba(47,91,255,0.55)]' : 'border-slate-200/80 bg-white/95 text-dark hover:border-[#2F5BFF]/50' ?>"
                            >
                                <span class="text-[11px] font-medium <?= $d['active'] ? 'text-white/80' : 'text-slate-400' ?>"><?= htmlspecialchars($d['dow'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="mt-0.5 text-xs font-bold sm:text-sm"><?= htmlspecialchars($d['day'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="mt-1 text-xs font-semibold <?= $d['active'] ? 'text-white' : 'text-dark' ?>">$<?= (int) $d['price'] ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Results List -->
        <section class="relative z-10 mx-auto max-w-[960px] px-4 pb-24 sm:px-8">
            <?php if (!$forceEmpty): ?>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-heading text-lg font-semibold text-dark">Best flights</h2>
                    <div class="flex items-center gap-2">
                        <button type="button" data-fr-filter="all" class="cursor-pointer rounded-full bg-dark px-3.5 py-1.5 text-xs font-medium text-white transition">All stops</button>
                        <button type="button" data-fr-filter="direct" class="cursor-pointer rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-600 transition hover:text-dark">Direct only</button>
                    </div>
                </div>
            <?php endif; ?>

            <div data-fr-list class="space-y-4<?= $forceEmpty ? ' hidden' : '' ?>">
                <?php foreach ($offers as $o): ?>
                    <?php
                    $bookUrl = 'flight-booking.php?' . http_build_query([
                        'from' => $from, 'to' => $to, 'airline' => $o['airline'], 'code' => $o['code'],
                        'dep' => $o['dep'], 'arr' => $o['arr'], 'dur' => $o['dur'], 'stops' => $o['stops'],
                        'price' => $o['price'], 'cabin' => $cabin, 'seats' => $seats, 'depart' => $depart,
                    ]);
                    ?>
                    <article
                        data-fr-offer
                        data-stops="<?= (int) $o['stops_n'] ?>"
                        data-base-price="<?= (int) $o['price'] ?>"
                        class="rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-[0_8px_28px_-16px_rgba(11,31,92,0.12)] transition hover:border-[#2F5BFF]/40 sm:p-6"
                    >
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex-1">
                                <!-- Airline Row -->
                                <div class="flex items-center justify-between gap-3 sm:justify-start">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold text-white"
                                            style="background: <?= htmlspecialchars($o['color'], ENT_QUOTES, 'UTF-8') ?>;"
                                        ><?= htmlspecialchars($o['initials'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <div>
                                            <p class="font-heading text-sm font-semibold text-dark"><?= htmlspecialchars($o['airline'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <p class="text-[11px] font-medium text-slate-400"><?= htmlspecialchars($o['code'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($o['baggage'], ENT_QUOTES, 'UTF-8') ?></p>
                                        </div>
                                    </div>

                                    <?php if ($o['badge'] !== ''): ?>
                                        <span class="rounded-full bg-[#EEF2FF] px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#2F5BFF]">
                                            <?= htmlspecialchars($o['badge'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Visual Timeline -->
                                <div class="mt-5 flex items-center gap-3 sm:gap-5">
                                    <div>
                                        <p class="font-heading text-xl font-semibold text-dark sm:text-2xl"><?= htmlspecialchars($o['dep'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="text-xs font-semibold text-slate-400"><?= htmlspecialchars($from, ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>

                                    <div class="flex flex-1 flex-col items-center">
                                        <span class="text-[11px] font-medium text-slate-400"><?= htmlspecialchars($o['dur'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <div class="relative my-1.5 flex w-full items-center">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                                            <span class="h-[1.5px] flex-1 border-t border-dashed border-slate-300"></span>
                                            <i class="ri-plane-fill text-xs text-[#2F5BFF]"></i>
                                        </div>
                                        <span class="text-[11px] font-semibold <?= $o['stops_n'] === 0 ? 'text-emerald-600' : 'text-amber-600' ?>"><?= htmlspecialchars($o['stops'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>

                                    <div class="text-right">
                                        <p class="font-heading text-xl font-semibold text-dark sm:text-2xl"><?= htmlspecialchars($o['arr'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="text-xs font-semibold text-slate-400"><?= htmlspecialchars($to, ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                </div>

                                <p class="mt-3 text-[11px] font-medium text-slate-500">
                                    <i class="ri-shield-check-line mr-1 text-emerald-600"></i>
                                    <?= htmlspecialchars($o['refund'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-4 sm:flex-col sm:items-end sm:border-t-0 sm:border-l sm:pt-0 sm:pl-6">
                                <div class="sm:text-right">
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400"><?= $seats > 1 ? $seats . ' adults' : 'Per adult' ?></span>
                                    <span data-fr-price class="font-heading text-2xl font-semibold text-dark">$<?= (int) ($o['price'] * $seats) ?></span>
                                </div>

                                <a
                                    href="<?= htmlspecialchars($bookUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    class="btn-primary whitespace-nowrap px-5 py-2.5 text-xs sm:text-sm"
                                >
                                    <span>Select flight</span>
                                    <i class="ri-arrow-right-line text-sm leading-none"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- No Results Found Empty State (open canvas on soft background, no boxed card) -->
            <div data-fr-empty class="<?= $forceEmpty ? '' : 'hidden ' ?>px-4 py-12 text-center sm:py-16">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-[#2F5BFF] shadow-sm">
                    <i class="ri-flight-takeoff-line text-2xl"></i>
                </span>
                <h3 class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark sm:text-3xl">
                    <?= $from === $to ? 'Choose two different airports' : 'No flights found for this route' ?>
                </h3>
                <p class="mx-auto mt-2.5 max-w-md text-sm leading-relaxed text-slate-500 sm:text-base">
                    <?= $from === $to
                        ? 'Your departure and destination airports are the same. Pick a different destination to see available fares.'
                        : 'Try another airport pair or explore one of our available popular routes below.' ?>
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" data-fr-reset class="btn-primary px-6 py-2.5 text-sm<?= $forceEmpty ? ' hidden' : '' ?>">
                        <span>Show all flights</span>
                    </button>
                    <a href="flights.php" class="btn-secondary bg-white px-6 py-2.5 text-sm">
                        <i class="ri-search-line text-sm"></i>
                        <span>Change search</span>
                    </a>
                </div>

                <?php if ($forceEmpty): ?>
                    <div class="mt-10">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Available popular routes</p>
                        <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2.5">
                            <?php foreach ($travelPopularFlights as $pf): ?>
                                <a
                                    href="flight-results.php?from=<?= urlencode($pf['from']) ?>&to=<?= urlencode($pf['to']) ?>&cabin=<?= urlencode($pf['cabin']) ?>&seats=<?= $seats ?>"
                                    class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-dark shadow-xs ring-1 ring-slate-200/80 transition hover:bg-brand-orange hover:text-white hover:ring-brand-orange"
                                >
                                    <?= htmlspecialchars($pf['from'] . ' → ' . $pf['to'] . ' · ' . $pf['city'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
