<?php

declare(strict_types=1);

$name = trim((string) ($_GET['name'] ?? 'Central Boutique Stay')) ?: 'Central Boutique Stay';
$city = trim((string) ($_GET['city'] ?? 'Paris')) ?: 'Paris';
$room = trim((string) ($_GET['room'] ?? 'Deluxe Queen Room')) ?: 'Deluxe Queen Room';
$price = max(40, (float) ($_GET['price'] ?? 164));
$nights = max(1, (int) ($_GET['nights'] ?? 3));
$rooms = max(1, (int) ($_GET['rooms'] ?? 1));
$guests = max(1, (int) ($_GET['guests'] ?? 2));
$checkin = trim((string) ($_GET['checkin'] ?? '2027-01-05')) ?: '2027-01-05';
$checkout = trim((string) ($_GET['checkout'] ?? '2027-01-08')) ?: '2027-01-08';
$cancel = trim((string) ($_GET['cancel'] ?? 'Free cancellation up to 48h before check-in')) ?: 'Free cancellation up to 48h before check-in';

$cityPhotos = [
    'paris'    => 'assets/images/dest-paris.jpg',
    'dubai'    => 'assets/images/dest-dubai.jpg',
    'london'   => 'assets/images/dest-london.jpg',
    'new york' => 'assets/images/dest-newyork.jpg',
];
$image = trim((string) ($_GET['image'] ?? '')) ?: ($cityPhotos[strtolower($city)] ?? 'https://images.unsplash.com/photo-1649924305566-4b2c9b91d909?q=80&w=1200&auto=format&fit=crop');

$roomSubtotal = $price * $nights * $rooms;
$taxes = round($roomSubtotal * 0.12, 2);
$grandTotal = $roomSubtotal + $taxes;

$pageTitle = 'Confirm Stay in ' . $city . ' | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-[#F6F8FC] text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-hotel-booking>
        <!-- Destination Photo Hero Blending Into Page Cloud Mist -->
        <section class="relative overflow-hidden pt-28 pb-24 sm:pt-32 sm:pb-28">
            <img
                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($name . ', ' . $city, ENT_QUOTES, 'UTF-8') ?>"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <div
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(11,31,92,0.50) 0%, rgba(11,31,92,0.36) 52%, rgba(246,248,252,0.82) 86%, #F6F8FC 100%);"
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
                        href="hotel-results.php?city=<?= urlencode($city) ?>&checkin=<?= urlencode($checkin) ?>&checkout=<?= urlencode($checkout) ?>&rooms=<?= $rooms ?>&guests=<?= $guests ?>"
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-4 py-2 text-xs font-semibold text-dark shadow-sm backdrop-blur-sm transition hover:bg-white"
                    >
                        <i class="ri-arrow-left-line text-sm"></i>
                        <span>Back to stays</span>
                    </a>
                    <span class="rounded-full bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-dark shadow-sm backdrop-blur-sm">
                        Step 2 of 2 &middot; Review &amp; pay
                    </span>
                </div>

                <div class="mt-6 max-w-2xl text-white" data-aos="fade-up">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#FFD23F]">
                        <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?> &middot; <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?>
                    </p>
                    <h1 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.03em] [text-shadow:0_2px_18px_rgba(11,31,92,0.45)] sm:text-5xl">
                        <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <p class="mt-2 text-sm font-medium text-white/90 sm:text-base">
                        <?= htmlspecialchars($room, ENT_QUOTES, 'UTF-8') ?> &middot; <?= $rooms ?> room<?= $rooms > 1 ? 's' : '' ?>, <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>
                    </p>
                </div>
            </div>
        </section>

        <!-- Main 2-Column Checkout Layout -->
        <section class="relative z-20 mx-auto -mt-14 max-w-[1140px] px-4 pb-24 sm:px-8">
            <form data-hb-form class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">

                <!-- LEFT (7 cols): Stay Details + Lead Guest Form -->
                <div class="space-y-5 lg:col-span-7" data-aos="fade-up">
                    <div class="rounded-[28px] border border-slate-200/80 bg-white p-6 shadow-[0_18px_48px_-20px_rgba(11,31,92,0.16)]">
                        <h2 class="font-heading text-lg font-semibold text-dark">Your stay details</h2>

                        <div class="mt-4 grid grid-cols-2 gap-3 rounded-2xl bg-[#F8FAFC] p-4 sm:grid-cols-4">
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Check-in</span>
                                <span class="mt-0.5 block text-sm font-bold text-dark"><?= htmlspecialchars($checkin, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Check-out</span>
                                <span class="mt-0.5 block text-sm font-bold text-dark"><?= htmlspecialchars($checkout, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Rooms</span>
                                <span class="mt-0.5 block text-sm font-bold text-dark"><?= $rooms ?> room<?= $rooms > 1 ? 's' : '' ?></span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Guests</span>
                                <span class="mt-0.5 block text-sm font-bold text-dark"><?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?></span>
                            </div>
                        </div>

                        <p class="mt-4 flex items-center gap-2 rounded-2xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                            <i class="ri-shield-check-line text-base"></i>
                            <?= htmlspecialchars($cancel, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>

                    <div class="rounded-[28px] border border-slate-200/80 bg-white p-6 shadow-[0_10px_32px_-18px_rgba(11,31,92,0.1)]">
                        <h2 class="font-heading text-lg font-semibold text-dark">Lead guest details</h2>
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="hb-name" class="block text-xs font-semibold text-slate-500">Full name</label>
                                <input id="hb-name" type="text" required placeholder="e.g. Jordan Lee" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-3.5 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label for="hb-email" class="block text-xs font-semibold text-slate-500">Email for stay voucher</label>
                                <input id="hb-email" type="email" required placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F8FAFC] px-3.5 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT (5 cols, sticky): Flat Price Summary Rail (Hairline Divider) -->
                <aside class="space-y-6 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-5 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <h2 class="font-heading text-lg font-semibold text-dark">Price summary</h2>

                        <div class="mt-4 space-y-2.5 border-y border-[#EAECEF] py-4 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>$<?= number_format($price, 0) ?> &times; <?= $nights ?> night<?= $nights > 1 ? 's' : '' ?> &times; <?= $rooms ?> room<?= $rooms > 1 ? 's' : '' ?></span>
                                <span class="font-semibold text-dark">$<?= number_format($roomSubtotal, 2) ?></span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Taxes &amp; property fees</span>
                                <span class="font-semibold text-dark">$<?= number_format($taxes, 2) ?></span>
                            </div>
                            <div class="flex items-baseline justify-between border-t border-[#EAECEF] pt-4">
                                <span class="font-heading text-base font-semibold text-dark">Total amount</span>
                                <span class="font-heading text-3xl font-semibold text-[#0B1F5C]">$<?= number_format($grandTotal, 2) ?></span>
                            </div>
                        </div>

                        <button type="submit" class="group btn-primary mt-6 w-full justify-center py-3.5 text-sm">
                            <span>Continue to payment</span>
                            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                        </button>

                        <div class="mt-4 space-y-2 border-t border-[#EAECEF] pt-4 text-xs text-slate-500">
                            <p class="flex items-center gap-2"><i class="ri-shield-check-line text-sm text-emerald-600"></i>Rate re-confirmed before payment</p>
                            <p class="flex items-center gap-2"><i class="ri-file-list-3-line text-sm text-[#2F5BFF]"></i>Stay voucher sent instantly to your email</p>
                        </div>

                        <p data-hb-feedback class="mt-3 hidden rounded-xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800"></p>
                    </div>
                </aside>

            </form>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
