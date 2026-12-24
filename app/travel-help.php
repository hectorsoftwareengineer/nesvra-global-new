<?php

declare(strict_types=1);
$pageTitle = 'Travel Help, Policies & Terms | NESVRA Global';

$policyItems = [
    ['01', 'Fare & rate re-checks', 'Prices shown in search results come from live airline and property feeds. Before you pay, we re-check availability and show the final confirmed total in your chosen currency.'],
    ['02', 'Changes & date updates', 'Whether a flight or room can be changed depends on the fare or rate rules attached to that ticket or stay. We check supplier rules and show any fee before anything changes.'],
    ['03', 'Cancellations & refunds', 'Refundable stays and tickets show their free-cancellation window before checkout. When you cancel, refunds go back to the original payment method once the supplier confirms.'],
    ['04', 'Name corrections & ID', 'Passenger names on flight tickets must match the passport or government ID used at check-in. Contact us promptly if you spot a spelling error before departure.'],
    ['05', 'Documents & check-in', 'Confirmed flight e-tickets and hotel stay vouchers are delivered by email and saved in your account immediately after supplier confirmation.'],
    ['06', 'Travel eSIM connectivity', 'eSIM data plans can be bought alongside any booking. Install before departure over Wi-Fi and data starts automatically when your phone connects at the destination.'],
];

$helpFaqs = [
    ['How do I find my booking reference?', 'Your NESVRA booking reference (for example NV-TR-4821) is in your confirmation email and in your account under Orders.'],
    ['When do I receive my e-ticket or hotel voucher?', 'Most airline and hotel confirmations are issued within minutes of payment. If a supplier holds a booking for manual review, your status shows Awaiting confirmation until issued.'],
    ['Will I be charged before a change is approved?', 'No. When you request a date change, route update or cancellation, we show any airline or property fee first and wait for your confirmation.'],
    ['What happens if a flight is cancelled by the airline?', 'If an airline cancels or significantly shifts your schedule, contact support from Manage Booking. We help process the airline waiver, rebooking or refund.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- =========================================================
             1. FULL-BLEED 60% HEIGHT HERO (bg-black/50, zero border/shadow)
             ========================================================= -->
        <section class="relative flex h-[60vh] min-h-[460px] max-h-[600px] w-full items-center overflow-hidden font-body text-white">
            <img
                src="https://images.unsplash.com/photo-1530545124313-ce5e8eae55af?q=80&w=1400&auto=format&fit=crop"
                alt=""
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-0 bg-black/55" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto w-full max-w-[1280px] px-6 pb-12 pt-28 sm:px-10 lg:px-16">
                <div class="max-w-3xl" data-aos="fade-up">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/80">
                        <a href="index.php" class="transition hover:text-white">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <a href="travel.php" class="transition hover:text-white">Travel</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-brand-orange">Help & policies</span>
                    </nav>

                    <h1 class="mt-4 text-balance font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-white sm:text-5xl lg:text-[52px]">
                        Travel help, policies and booking terms
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                        Clear rules on fare re-checks, changes, cancellations, refunds and travel documents before and after you book.
                    </p>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. MANAGE A BOOKING LOOKUP (Clean Flat Split on #FFFFFF)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-brand-orange">Manage a booking</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            Already booked a flight or stay?
                        </h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-[#4B5563]">
                            Enter your booking reference to download an e-ticket or voucher, request a change, or track a refund.
                        </p>
                    </div>

                    <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="60">
                        <form action="travel-manage.php" method="get" class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
                            <div class="sm:col-span-5">
                                <label for="tm-ref" class="block text-xs font-semibold text-[#374151]">Booking reference</label>
                                <input
                                    id="tm-ref"
                                    name="ref"
                                    type="text"
                                    required
                                    placeholder="e.g. NV-TR-4821"
                                    class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 font-mono text-sm font-medium uppercase text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none"
                                >
                            </div>
                            <div class="sm:col-span-4">
                                <label for="tm-type" class="block text-xs font-semibold text-[#374151]">Booking type</label>
                                <select
                                    id="tm-type"
                                    name="type"
                                    class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none"
                                >
                                    <option value="flight">Flight</option>
                                    <option value="hotel">Hotel</option>
                                </select>
                            </div>
                            <div class="sm:col-span-3">
                                <button type="submit" class="btn-primary w-full justify-center py-3 text-sm">
                                    <span>Look up</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. POLICIES & TERMS (Flat Editorial Rows on #F9F9FB)
             ========================================================= -->
        <section id="terms" class="relative z-10 w-full bg-[#F9F9FB] py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-4" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-[#0B1F5C]">Travel terms</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            The rules for every booking
                        </h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-[#4B5563]">
                            Airline fare conditions and hotel cancellation windows always apply alongside NESVRA checkout terms.
                        </p>
                    </div>

                    <div class="lg:col-span-8">
                        <?php foreach ($policyItems as $idx => $p): ?>
                            <div
                                data-aos="fade-up"
                                data-aos-delay="<?= $idx * 50 ?>"
                                class="grid grid-cols-1 gap-2 border-t border-slate-200/80 py-6 first:border-t-0 first:pt-0 sm:grid-cols-12 sm:items-baseline sm:gap-6"
                            >
                                <div class="flex items-center gap-3 sm:col-span-5">
                                    <span class="font-heading text-xs font-semibold tabular-nums text-brand-orange"><?= htmlspecialchars($p[0], ENT_QUOTES, 'UTF-8') ?></span>
                                    <h3 class="font-heading text-base font-semibold text-[#111827]"><?= htmlspecialchars($p[1], ENT_QUOTES, 'UTF-8') ?></h3>
                                </div>
                                <p class="text-[14.5px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                    <?= htmlspecialchars($p[2], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             4. TRAVEL HELP FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'travel-help-faqs';
        $faqTitle   = 'Travel help FAQs';
        $faqLead    = 'Quick answers on tickets, changes, cancellations and refunds.';
        $faqItems   = $helpFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
