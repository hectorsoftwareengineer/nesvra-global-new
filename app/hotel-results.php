<?php

declare(strict_types=1);

require __DIR__ . '/data/travel-catalogue.php';

$city = trim((string) ($_GET['city'] ?? 'Paris')) ?: 'Paris';
$checkin = trim((string) ($_GET['checkin'] ?? '2027-01-05')) ?: '2027-01-05';
$checkout = trim((string) ($_GET['checkout'] ?? '2027-01-08')) ?: '2027-01-08';
$rooms = max(1, min(5, (int) ($_GET['rooms'] ?? 1)));
$guests = max(1, min(10, (int) ($_GET['guests'] ?? 2)));
$nights = max(1, (int) round((strtotime($checkout) - strtotime($checkin)) / 86400));

// Strict match against the shared travel catalogue (no fake fallback for unmatched cities)
$cityKey = strtolower($city);
$hotels = (($_GET['empty'] ?? '') !== '1') ? ($travelHotelInventory[$cityKey] ?? []) : [];
$forceEmpty = empty($hotels);

$pageTitle = 'Hotels in ' . $city . ' | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-[#F6F8FC] text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-hotel-results>
        <!-- Vibrant Hotel Header (uses same photo as hotels.php, no milky whitewash) -->
        <section class="relative overflow-hidden pt-28 pb-10 sm:pt-32">
            <img src="https://images.unsplash.com/photo-1649924305566-4b2c9b91d909?q=80&w=1031&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Luxury hotel stay" class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center">
            <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(180deg, rgba(11,31,92,0.38) 0%, rgba(11,31,92,0.28) 52%, rgba(246,248,252,0.78) 86%, #F6F8FC 100%);" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-[1000px] px-4 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="hotels.php" class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-dark shadow-sm transition hover:bg-white">
                        <i class="ri-arrow-left-line text-sm"></i>
                        <span>Change search</span>
                    </a>
                    <span class="rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                        <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?> &bull; <?= $rooms ?> room<?= $rooms > 1 ? 's' : '' ?> &bull; <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>
                    </span>
                </div>

                <h1 class="mt-5 font-heading text-3xl font-semibold tracking-[-0.03em] text-white [text-shadow:0_2px_16px_rgba(11,31,92,0.4)] sm:text-4xl">
                    Stays in <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                </h1>
                <p class="mt-1 text-sm font-medium text-white/90 [text-shadow:0_1px_10px_rgba(11,31,92,0.35)]">
                    <?= htmlspecialchars($checkin, ENT_QUOTES, 'UTF-8') ?> to <?= htmlspecialchars($checkout, ENT_QUOTES, 'UTF-8') ?> &middot; Taxes and cancellation terms shown upfront
                </p>

                <!-- Filter Chips (hidden when no stays found) -->
                <?php if (!$forceEmpty): ?>
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <button type="button" data-hr-filter="all" class="cursor-pointer rounded-full bg-dark px-4 py-1.5 text-xs font-medium text-white transition">All stays</button>
                        <button type="button" data-hr-filter="free_cancel" class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-600 transition hover:text-dark">Free cancellation</button>
                        <button type="button" data-hr-filter="breakfast" class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-600 transition hover:text-dark">Breakfast included</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- No Stays Found Empty State (open canvas on soft background, no boxed card) -->
            <div data-hr-empty class="<?= $forceEmpty ? '' : 'hidden ' ?>px-4 py-12 text-center sm:py-16">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-[#2F5BFF] shadow-sm">
                    <i class="ri-hotel-line text-2xl"></i>
                </span>
                <h3 class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark sm:text-3xl">
                    No stays found in <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                </h3>
                <p class="mx-auto mt-2.5 max-w-md text-sm leading-relaxed text-slate-500 sm:text-base">
                    Try adjusting your dates or explore one of our available destinations below.
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" data-hr-reset class="btn-primary px-6 py-2.5 text-sm<?= $forceEmpty ? ' hidden' : '' ?>">
                        <span>Show all stays</span>
                    </button>
                    <a href="hotels.php" class="btn-secondary bg-white px-6 py-2.5 text-sm">
                        <i class="ri-search-line text-sm"></i>
                        <span>Change search</span>
                    </a>
                </div>

                <?php if ($forceEmpty): ?>
                    <div class="mt-10">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Available destinations</p>
                        <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2.5">
                            <?php foreach ($travelPopularHotels as $ph): ?>
                                <a
                                    href="hotel-results.php?city=<?= urlencode($ph['city']) ?>&checkin=<?= urlencode($checkin) ?>&checkout=<?= urlencode($checkout) ?>&rooms=<?= $rooms ?>&guests=<?= $guests ?>"
                                    class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-dark shadow-xs ring-1 ring-slate-200/80 transition hover:bg-brand-orange hover:text-white hover:ring-brand-orange"
                                >
                                    <?= htmlspecialchars($ph['city'] . ' · from ' . $ph['price'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Compact Hotel Result Cards -->
        <section class="mx-auto max-w-[1000px] px-4 pb-24 sm:px-8">
            <div data-hr-list class="space-y-4<?= $forceEmpty ? ' hidden' : '' ?>">
                <?php foreach ($hotels as $h): ?>
                    <?php
                    $totalStay = $h['price'] * $nights * $rooms;
                    $bookUrl = 'hotel-booking.php?' . http_build_query([
                        'name' => $h['name'], 'city' => $city, 'room' => $h['room'],
                        'price' => $h['price'], 'nights' => $nights, 'rooms' => $rooms, 'guests' => $guests,
                        'checkin' => $checkin, 'checkout' => $checkout,
                        'cancel' => $h['free_cancel'] ? 'Free cancellation up to 48h before check-in' : 'Non-refundable discounted rate',
                        'image' => $h['image'],
                    ]);
                    ?>
                    <article
                        data-hr-card
                        data-free-cancel="<?= $h['free_cancel'] ? '1' : '0' ?>"
                        data-breakfast="<?= $h['breakfast'] ? '1' : '0' ?>"
                        class="flex flex-col overflow-hidden rounded-[22px] border border-slate-200/80 bg-white shadow-[0_6px_22px_-14px_rgba(11,31,92,0.12)] transition hover:border-[#2F5BFF]/40 md:flex-row md:items-stretch"
                    >
                        <div class="relative h-44 w-full shrink-0 overflow-hidden md:h-auto md:w-56">
                            <img src="<?= htmlspecialchars($h['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?>" class="h-full w-full object-cover" loading="lazy">
                            <span class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-0.5 text-[11px] font-bold text-dark shadow-xs">
                                <i class="ri-star-fill text-xs text-brand-orange"></i>
                                <?= htmlspecialchars($h['rating'], ENT_QUOTES, 'UTF-8') ?>
                                <span class="font-normal text-slate-400">(<?= htmlspecialchars($h['reviews'], ENT_QUOTES, 'UTF-8') ?>)</span>
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between gap-3 p-4 sm:p-5">
                            <div>
                                <h2 class="font-heading text-lg font-semibold text-dark"><?= htmlspecialchars($h['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    <i class="ri-map-pin-line mr-1"></i><?= htmlspecialchars($h['area'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p class="mt-1.5 text-xs font-semibold text-dark"><?= htmlspecialchars($h['room'], ENT_QUOTES, 'UTF-8') ?></p>

                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <?php if ($h['free_cancel']): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                            <i class="ri-check-line text-xs"></i>Free cancellation
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600">Non-refundable</span>
                                    <?php endif; ?>

                                    <?php if ($h['breakfast']): ?>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">
                                            <i class="ri-cup-line text-xs"></i>Breakfast included
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-end justify-between gap-3 border-t border-slate-100 pt-3">
                                <div>
                                    <span class="block text-[11px] font-medium text-slate-400">
                                        $<?= (int) $h['price'] ?>/night &middot; <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?>
                                    </span>
                                    <span class="font-heading text-xl font-semibold text-dark">$<?= (int) $totalStay ?></span>
                                    <span class="ml-1 text-xs text-slate-400">total</span>
                                </div>

                                <a href="<?= htmlspecialchars($bookUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn-primary px-5 py-2 text-xs sm:text-sm">
                                    <span>Reserve room</span>
                                    <i class="ri-arrow-right-line text-sm leading-none"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- No Stays Found Empty State (open canvas on soft background, no boxed card) -->
            <div data-hr-empty class="<?= $forceEmpty ? '' : 'hidden ' ?>px-4 py-12 text-center sm:py-16">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-[#2F5BFF] shadow-sm">
                    <i class="ri-hotel-line text-2xl"></i>
                </span>
                <h3 class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark sm:text-3xl">
                    No stays found in <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                </h3>
                <p class="mx-auto mt-2.5 max-w-md text-sm leading-relaxed text-slate-500 sm:text-base">
                    Try adjusting your dates or explore one of our available destinations below.
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" data-hr-reset class="btn-primary px-6 py-2.5 text-sm<?= $forceEmpty ? ' hidden' : '' ?>">
                        <span>Show all stays</span>
                    </button>
                    <a href="hotels.php" class="btn-secondary bg-white px-6 py-2.5 text-sm">
                        <i class="ri-search-line text-sm"></i>
                        <span>Change search</span>
                    </a>
                </div>

                <?php if ($forceEmpty): ?>
                    <div class="mt-10">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Available destinations</p>
                        <div class="mt-3.5 flex flex-wrap items-center justify-center gap-2.5">
                            <?php foreach ($travelPopularHotels as $ph): ?>
                                <a
                                    href="hotel-results.php?city=<?= urlencode($ph['city']) ?>&checkin=<?= urlencode($checkin) ?>&checkout=<?= urlencode($checkout) ?>&rooms=<?= $rooms ?>&guests=<?= $guests ?>"
                                    class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-dark shadow-xs ring-1 ring-slate-200/80 transition hover:bg-brand-orange hover:text-white hover:ring-brand-orange"
                                >
                                    <?= htmlspecialchars($ph['city'] . ' · from ' . $ph['price'], ENT_QUOTES, 'UTF-8') ?>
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
