<?php

declare(strict_types=1);
$pageTitle = 'Help Centre | NESVRA Global';

$topics = [
    ['ri-bank-card-line',     'Payments',             'Accepted methods, currencies, declines and payment receipts.',       'faqs.php?cat=payments', '8 articles'],
    ['ri-wallet-3-line',      'Wallet & credits',     'Balances, reward credits, promo codes and checkout limits.',         'faqs.php?cat=payments', '5 articles'],
    ['ri-user-3-line',        'Account & security',   '2-step verification, passkeys, trusted devices and sign-in help.',   'faqs.php?cat=security', '6 articles'],
    ['ri-refund-2-line',      'Refunds & disputes',   'Failed orders, duplicate charges and supplier refund timelines.',      'faqs.php?cat=orders',   '5 articles'],
    ['ri-mail-send-line',     'Digital delivery',     'Where to find gift card codes, game PINs and software keys.',        'faqs.php?cat=orders',   '7 articles'],
    ['ri-sim-card-2-line',    'eSIM & travel',        'Installing eSIMs, roaming setup, flights and hotel policies.',       'esim-setup.php',        '9 articles'],
    ['ri-contacts-line',      'Recharge recipients',  'Saving phone numbers, fixing wrong digits and operator checks.',     'airtime.php',           '4 articles'],
    ['ri-loader-4-line',      'Order status',         'Track pending top-ups, utility tokens and airline confirmations.',   'track-order.php',       '4 articles'],
];

$helpFaqs = [
    ['My gift card or game code has not arrived yet', 'Most codes arrive by email and inside your account within minutes of payment confirmation. Check spam/junk first, then look up your reference on Track an order.'],
    ['Which countries can I buy for?', 'NESVRA serves 22 markets today and you can shop from anywhere. Every product page shows exactly where a code, plan or recharge can be used before you pay.'],
    ['What if I sent airtime to the wrong number?', 'Mobile recharges are sent straight to the carrier and usually cannot be reversed once delivered. Always double-check the country code and digits before confirming.'],
    ['How do I install a travel eSIM before my trip?', 'Open your order confirmation on Wi-Fi, scan the QR code in your phone settings (or tap manual install), and turn on Data Roaming only for the NESVRA line when you land.'],
    ['How do refunds work if an order fails?', 'If payment succeeds but the supplier cannot deliver your item, the order is automatically marked failed and refunded back to your original payment method.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- =========================================================
             1. CHATWOOT-STYLE CLEAN SEARCH HERO (Soft White + Subtle Blue Tint)
             ========================================================= -->
        <section class="relative w-full overflow-hidden bg-gradient-to-b from-[#F4F7FF] to-white pb-16 pt-32 font-body sm:pb-20 sm:pt-36">
            <div class="mx-auto max-w-[780px] px-6 text-center" data-aos="fade-up">
                <p class="text-[13px] font-semibold text-[#2F5BFF]">Help Centre</p>
                <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-5xl">
                    How can we help you?
                </h1>
                <p class="mx-auto mt-3 max-w-lg text-[15.5px] leading-relaxed text-[#4B5563]">
                    Search answers across orders, payments, eSIMs and delivery, or jump straight to a topic below.
                </p>

                <!-- Search Bar -->
                <div class="relative mx-auto mt-8 max-w-xl">
                    <i class="ri-search-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-[#6B7280]"></i>
                    <input
                        id="hc-search"
                        type="search"
                        placeholder="Search help topics (e.g. refund, eSIM, code not received)..."
                        aria-label="Search help topics"
                        class="w-full rounded-2xl border border-[#E5E7EB] bg-white py-4 pl-12 pr-4 text-[15px] font-medium text-[#111827] placeholder:font-normal placeholder:text-[#9CA3AF] focus:border-[#2F5BFF] focus:outline-none"
                    >
                </div>

                <!-- Quick Links Strip -->
                <div class="mt-6 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-semibold text-[#4B5563]">
                    <a href="track-order.php" class="inline-flex items-center gap-1.5 transition hover:text-[#2F5BFF]">
                        <i class="ri-truck-line text-sm text-[#2F5BFF]"></i>
                        <span>Track an order</span>
                    </a>
                    <a href="contact.php" class="inline-flex items-center gap-1.5 transition hover:text-[#2F5BFF]">
                        <i class="ri-customer-service-2-line text-sm text-[#2F5BFF]"></i>
                        <span>Contact support</span>
                    </a>
                    <a href="faqs.php" class="inline-flex items-center gap-1.5 transition hover:text-[#2F5BFF]">
                        <i class="ri-questionnaire-line text-sm text-[#2F5BFF]"></i>
                        <span>All FAQs</span>
                    </a>
                    <a href="guides.php" class="inline-flex items-center gap-1.5 transition hover:text-[#2F5BFF]">
                        <i class="ri-compass-3-line text-sm text-[#2F5BFF]"></i>
                        <span>Product guides</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. BROWSE BY TOPIC (Clean Hairline Collection List — Zero Card Soup)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-16">
            <div class="mx-auto max-w-[1040px] px-6 sm:px-10">
                <div class="flex flex-wrap items-end justify-between gap-4 pb-6" data-aos="fade-up">
                    <h2 class="font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827]">Browse by topic</h2>
                    <a href="guides.php" class="text-sm font-semibold text-[#2F5BFF] transition hover:text-brand-orange">
                        View Knowledge Centre &rarr;
                    </a>
                </div>

                <div class="divide-y divide-[#EAECEF] border-t border-[#EAECEF]" data-hc-list>
                    <?php foreach ($topics as $idx => $t): ?>
                        <a
                            href="<?= htmlspecialchars($t[3], ENT_QUOTES, 'UTF-8') ?>"
                            data-hc-item
                            class="group grid grid-cols-1 gap-2 py-5 transition sm:grid-cols-12 sm:items-center sm:gap-6"
                            data-aos="fade-up"
                            data-aos-delay="<?= ($idx % 4) * 40 ?>"
                        >
                            <div class="flex items-center gap-3.5 sm:col-span-4">
                                <i class="<?= htmlspecialchars($t[0], ENT_QUOTES, 'UTF-8') ?> text-xl text-[#2F5BFF]"></i>
                                <span class="font-heading text-[16px] font-semibold text-[#111827] transition group-hover:text-[#2F5BFF]">
                                    <?= htmlspecialchars($t[1], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <p class="text-sm text-[#4B5563] sm:col-span-6">
                                <?= htmlspecialchars($t[2], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <div class="flex items-center gap-2 text-xs font-semibold text-[#6B7280] sm:col-span-2 sm:justify-end">
                                <span><?= htmlspecialchars($t[4], ENT_QUOTES, 'UTF-8') ?></span>
                                <i class="ri-arrow-right-line text-sm transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#2F5BFF]"></i>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <p id="hc-empty" class="hidden py-10 text-center text-sm font-medium text-[#6B7280]">
                    No topics match your search. Try <a href="faqs.php" class="text-[#2F5BFF] underline">all FAQs</a> or <a href="contact.php" class="text-[#2F5BFF] underline">contact support</a>.
                </p>
            </div>
        </section>

        <!-- =========================================================
             3. POPULAR QUESTIONS (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId    = 'help-faqs';
        $faqTitle = 'Popular questions';
        $faqLead  = 'Quick answers to the most common support requests.';
        $faqCta   = ['label' => 'Contact Support', 'href' => 'contact.php'];
        $faqItems = $helpFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

        <script>
            (function() {
                var input = document.getElementById('hc-search');
                var items = Array.prototype.slice.call(document.querySelectorAll('[data-hc-item]'));
                var empty = document.getElementById('hc-empty');
                if (!input || !items.length) return;
                input.addEventListener('input', function() {
                    var q = input.value.trim().toLowerCase();
                    var visible = 0;
                    items.forEach(function(el) {
                        var match = !q || el.textContent.toLowerCase().indexOf(q) !== -1;
                        el.classList.toggle('hidden', !match);
                        if (match) visible++;
                    });
                    if (empty) empty.classList.toggle('hidden', visible > 0);
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
