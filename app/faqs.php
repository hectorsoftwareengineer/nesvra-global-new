<?php

declare(strict_types=1);
$pageTitle = 'Frequently Asked Questions | NESVRA Global';
$activeCat = strtolower(trim((string) ($_GET['cat'] ?? 'all')));

$categories = [
    'all'      => 'All',
    'orders'   => 'Orders & delivery',
    'payments' => 'Payments',
    'esim'     => 'eSIM & travel',
    'digital'  => 'Gift cards & gaming',
    'security' => 'Accounts & security',
];
if (!array_key_exists($activeCat, $categories)) {
    $activeCat = 'all';
}

$allFaqs = [
    ['orders',   'How quickly do I receive what I buy?', 'Digital products are delivered by email and in your account once payment is confirmed. Most gift card codes, recharges and eSIMs arrive within minutes.'],
    ['orders',   'What if an order fails after payment?', 'If a supplier cannot complete your order after payment succeeds, it is automatically marked failed and refunded back to your original payment method.'],
    ['orders',   'How do I track a pending order?', 'Open Track an order and enter your NESVRA reference number from your confirmation email to check live status and delivery steps.'],
    ['payments', 'Which currencies can I pay in?', 'You can browse prices in several currencies. Converted prices are indicative; the exact amount in your payment currency is shown before you pay.'],
    ['payments', 'Do you store my card number?', 'Never. Card details are entered directly on the payment provider\'s secure checkout page.'],
    ['payments', 'Can I use a promo code or wallet credit?', 'Yes. On the cart page you can enter an active promo code (for example NESVRA10) and apply any available reward credit before checkout.'],
    ['esim',     'When should I install my travel eSIM?', 'Install it over Wi-Fi before you travel. Turn on Data Roaming for the NESVRA eSIM line once you land so your validity starts at the destination.'],
    ['esim',     'Does a travel eSIM work alongside my regular SIM?', 'Yes. Most modern iPhones and Android phones support dual SIM so you keep your main number for calls and WhatsApp while using NESVRA for mobile data.'],
    ['esim',     'Can I change or cancel a flight or hotel?', 'Changes and cancellations depend on the fare or property rules shown before checkout. Visit Manage booking with your reference to request an update.'],
    ['digital',  'Why do gift card and game codes have regions?', 'Many issuers lock digital codes to the country or currency of the recipient account. Always check the region label on the product card before purchasing.'],
    ['digital',  'Can I return a redeemed gift card code?', 'Digital codes are final once delivered and revealed, so please confirm the brand, amount and region before checkout. If a code fails to redeem, contact support and we investigate with the supplier.'],
    ['security', 'How do I protect my NESVRA account?', 'Enable 2-step verification or passkeys in your account settings. Trusted devices and verification codes are always required before money moves.'],
    ['security', 'Do I need an account to browse or buy?', 'You can browse the full marketplace without an account. Creating one keeps your codes, eSIM QR codes, receipts and saved phone numbers in one place.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Clean White Editorial Header -->
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-10 pt-32 font-body sm:pb-12 sm:pt-36">
            <div class="mx-auto max-w-[820px] px-6 text-center" data-aos="fade-up">
                <p class="text-[13px] font-semibold text-[#2F5BFF]">Resources</p>
                <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-5xl">
                    Frequently asked questions
                </h1>
                <p class="mx-auto mt-3 max-w-lg text-[15.5px] leading-relaxed text-[#4B5563]">
                    Straight answers on delivery speed, payments, travel eSIMs, digital regions and account security.
                </p>

                <!-- Category Filter Pills -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-2" data-faq-cat-bar>
                    <?php foreach ($categories as $key => $label): ?>
                        <?php $on = $activeCat === $key; ?>
                        <button
                            type="button"
                            data-faq-cat="<?= $key ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition <?= $on ? 'bg-[#111827] text-white' : 'border border-[#E5E7EB] bg-white text-[#4B5563] hover:border-[#111827] hover:text-[#111827]' ?>"
                        >
                            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Unified Smooth Accordion (Exact Same akfaq Pattern) -->
        <section class="akfaq-section relative z-10 w-full bg-white pb-20 pt-6 font-body sm:pb-28" data-faq-section>
            <div class="mx-auto w-full max-w-[820px] px-6">
                <!-- Live Search -->
                <div class="relative" data-aos="fade-up">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true">
                        <circle cx="6.5" cy="6.5" r="5" stroke="#64748B" stroke-width="1.5"></circle>
                        <line x1="10.5" y1="10.5" x2="14" y2="14" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"></line>
                    </svg>
                    <input
                        type="text"
                        data-faq-search
                        placeholder="Search questions..."
                        aria-label="Search frequently asked questions"
                        class="akfaq-search w-full rounded-xl bg-[#F9F9FB] py-3 pl-10 pr-4 text-[14.5px] font-medium leading-none text-dark placeholder:font-normal placeholder:text-slate-400 focus:bg-white focus:outline-none"
                    >
                </div>

                <div class="mt-4 flex flex-col gap-2" data-faq-list data-aos="fade-up" data-aos-delay="60">
                    <?php foreach ($allFaqs as $fi => $fq): ?>
                        <?php
                        $matchesCat = ($activeCat === 'all' || $fq[0] === $activeCat);
                        $isOpen = $fi === 0 && $matchesCat;
                        ?>
                        <div
                            data-faq-item
                            data-item-cat="<?= htmlspecialchars($fq[0], ENT_QUOTES, 'UTF-8') ?>"
                            data-open="<?= $isOpen ? 'true' : 'false' ?>"
                            class="akfaq-item rounded-xl bg-white <?= $matchesCat ? '' : 'hidden' ?>"
                        >
                            <button
                                type="button"
                                data-faq-btn
                                aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                                class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left"
                            >
                                <span class="flex flex-1 items-start gap-3">
                                    <span class="min-w-[24px] pt-[2px] font-heading text-xs font-semibold tabular-nums text-slate-400">
                                        <?= str_pad((string) ($fi + 1), 2, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <span class="flex-1 font-heading text-[15.5px] font-semibold leading-[1.4] text-dark">
                                        <?= htmlspecialchars($fq[1], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </span>
                                <span class="akfaq-toggle flex h-6 w-6 shrink-0 items-center justify-center rounded-full" data-faq-icon aria-hidden="true">
                                    <svg width="11" height="11" viewBox="0 0 10 10" fill="none">
                                        <line x1="5" y1="1" x2="5" y2="9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></line>
                                        <line x1="1" y1="5" x2="9" y2="5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></line>
                                    </svg>
                                </span>
                            </button>
                            <div data-faq-body class="akfaq-panel"<?= $isOpen ? ' style="max-height: 400px; opacity: 1;"' : '' ?>>
                                <div class="px-5 pb-5 pl-[56px] text-[14.5px] leading-relaxed text-[#4B5563]">
                                    <?= htmlspecialchars($fq[2], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p data-faq-empty class="mt-4 hidden rounded-xl bg-[#F9F9FB] px-5 py-7 text-center text-[14.5px] font-medium text-soft">
                    No questions match your filter.
                </p>

                <!-- Footer Help Strip -->
                <div class="akfaq-footer mt-6 flex flex-wrap items-center justify-between gap-4 rounded-xl px-5 py-4">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-heading text-[14.5px] font-semibold leading-[1.35] text-dark">Still have questions?</span>
                        <span class="text-[13.5px] leading-[1.5] text-[#4B5563]">We're here to help.</span>
                    </div>
                    <a
                        href="contact.php"
                        class="akfaq-cta inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl bg-white px-4 py-2.5 text-[13px] font-semibold leading-none text-dark transition hover:bg-dark hover:text-white"
                    >
                        <span>Contact Support</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <script>
            (function() {
                var btns = Array.prototype.slice.call(document.querySelectorAll('[data-faq-cat]'));
                var items = Array.prototype.slice.call(document.querySelectorAll('[data-item-cat]'));
                if (!btns.length || !items.length) return;
                btns.forEach(function(b) {
                    b.addEventListener('click', function() {
                        var cat = b.getAttribute('data-faq-cat');
                        btns.forEach(function(x) {
                            var on = x === b;
                            x.classList.toggle('bg-[#111827]', on);
                            x.classList.toggle('text-white', on);
                            x.classList.toggle('border', !on);
                            x.classList.toggle('border-[#E5E7EB]', !on);
                            x.classList.toggle('bg-white', !on);
                            x.classList.toggle('text-[#4B5563]', !on);
                        });
                        items.forEach(function(it) {
                            var match = cat === 'all' || it.getAttribute('data-item-cat') === cat;
                            it.classList.toggle('hidden', !match);
                        });
                    });
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
