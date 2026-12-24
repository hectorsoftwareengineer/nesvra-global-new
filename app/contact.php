<?php

declare(strict_types=1);
$pageTitle = 'Contact Support | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Clean White Split Support Page -->
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-12 pt-32 font-body sm:pb-16 sm:pt-36">
            <div class="mx-auto max-w-[1160px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-2xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#2F5BFF]">Contact support</p>
                    <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-5xl">
                        We're here when you need a hand
                    </h1>
                    <p class="mt-3 text-[15.5px] leading-relaxed text-[#4B5563]">
                        Send a request with your order reference and our support team will follow up directly by email.
                    </p>
                </div>
            </div>
        </section>

        <section class="relative z-10 w-full bg-white pb-20 pt-4 font-body sm:pb-28">
            <div class="mx-auto max-w-[1160px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- Left: Direct Support Channels (Flat Hairline Rows) -->
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <div class="divide-y divide-[#EAECEF]">
                            <div class="py-6 first:pt-0">
                                <div class="flex items-center gap-2.5 text-[#2F5BFF]">
                                    <i class="ri-sparkling-2-line text-lg"></i>
                                    <h2 class="font-heading text-base font-semibold text-[#111827]">Ask Rihana (24/7)</h2>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">
                                    Get instant answers on orders, delivery estimates and eSIM setup, or escalate straight to a person.
                                </p>
                            </div>

                            <div class="py-6">
                                <div class="flex items-center gap-2.5 text-[#2F5BFF]">
                                    <i class="ri-truck-line text-lg"></i>
                                    <h2 class="font-heading text-base font-semibold text-[#111827]">Track an order</h2>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">
                                    Already have a reference number? Check delivery status before opening a ticket.
                                </p>
                                <a href="track-order.php" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#2F5BFF] transition hover:text-brand-orange">
                                    <span>Track order</span>
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>

                            <div class="py-6">
                                <div class="flex items-center gap-2.5 text-[#2F5BFF]">
                                    <i class="ri-briefcase-4-line text-lg"></i>
                                    <h2 class="font-heading text-base font-semibold text-[#111827]">Business & partnerships</h2>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">
                                    Enquiries for resellers, API merchants, corporate bulk orders and white-label stores.
                                </p>
                                <a href="business-contact.php" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#2F5BFF] transition hover:text-brand-orange">
                                    <span>Talk to sales</span>
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Flat Support Request Form -->
                    <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="80">
                        <form
                            onsubmit="event.preventDefault(); document.getElementById('sup-ok')?.classList.remove('hidden');"
                            class="space-y-5"
                        >
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="sup-name" class="block text-xs font-semibold text-[#374151]">Full name</label>
                                    <input id="sup-name" type="text" required placeholder="Your name" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="sup-email" class="block text-xs font-semibold text-[#374151]">Email address</label>
                                    <input id="sup-email" type="email" required placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="sup-topic" class="block text-xs font-semibold text-[#374151]">Topic</label>
                                    <select id="sup-topic" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                        <option value="order">Order or code issue</option>
                                        <option value="payment">Payment or refund</option>
                                        <option value="esim">Travel eSIM help</option>
                                        <option value="travel">Flight or hotel booking</option>
                                        <option value="account">Account & security</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="sup-ref" class="block text-xs font-semibold text-[#374151]">Order reference (optional)</label>
                                    <input id="sup-ref" type="text" placeholder="e.g. NV-2026-4821" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 font-mono text-sm font-medium uppercase text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="sup-msg" class="block text-xs font-semibold text-[#374151]">How can we help?</label>
                                <textarea id="sup-msg" rows="5" required placeholder="Describe what happened and we'll look into it right away..." class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none"></textarea>
                            </div>

                            <button type="submit" class="group btn-primary px-8 py-3.5 text-sm">
                                <span>Submit request</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <p id="sup-ok" class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                                Support request prepared. Ticket routing activates once live backend mail is connected.
                            </p>
                        </form>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
