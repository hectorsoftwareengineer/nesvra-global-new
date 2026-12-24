<?php

declare(strict_types=1);
$pageTitle = 'Pay Household Bills | NESVRA Global';

$billCategories = [
    'electricity' => ['name' => 'Electricity', 'icon' => 'ri-flashlight-line',  'id_label' => 'Meter number',     'mode' => 'amount'],
    'cable-tv'    => ['name' => 'Cable TV',    'icon' => 'ri-tv-2-line',        'id_label' => 'Smartcard number', 'mode' => 'package'],
    'internet'    => ['name' => 'Internet',    'icon' => 'ri-wifi-line',        'id_label' => 'Account ID',       'mode' => 'package'],
    'water'       => ['name' => 'Water',       'icon' => 'ri-drop-line',        'id_label' => 'Account number',   'mode' => 'amount'],
    'other'       => ['name' => 'Other bills', 'icon' => 'ri-bill-line',        'id_label' => 'Reference number', 'mode' => 'amount'],
];

$billCountries = [
    'NG' => 'Nigeria',
    'GH' => 'Ghana',
    'KE' => 'Kenya',
    'ZA' => 'South Africa',
];

$initialCat = isset($billCategories[$_GET['cat'] ?? '']) ? (string) $_GET['cat'] : 'electricity';

$billSteps = [
    ['num' => '01', 'icon' => 'ri-building-2-line',   'title' => 'Choose your biller',   'desc' => 'Pick electricity, cable TV, internet or water across supported countries.'],
    ['num' => '02', 'icon' => 'ri-user-search-line',  'title' => 'Confirm account name', 'desc' => 'We verify the meter, smartcard or account name with the biller before you pay.'],
    ['num' => '03', 'icon' => 'ri-shield-check-line', 'title' => 'Upfront total',        'desc' => 'See the bill amount and small flat service fee clearly before confirming.'],
    ['num' => '04', 'icon' => 'ri-receipt-line',      'title' => 'Get token or receipt', 'desc' => 'Receive your prepaid meter token or payment receipt instantly in your account.'],
];

$billFaqs = [
    ['Do you verify my account name before I pay?', 'Yes. Always enter your meter, smartcard or account number and tap Verify so we confirm the registered name with the biller first.'],
    ['How fast do prepaid electricity tokens arrive?', 'Once the biller confirms your payment, your token appears on screen, in your account history and by email right away.'],
    ['Which countries are supported?', 'Household bill payments are currently available for Nigeria, Ghana, Kenya and South Africa across electricity, cable TV, internet and water.'],
    ['What if a biller is temporarily offline?', 'A bill is never marked as paid until the biller confirms it. If a biller cannot process the request, your payment is held or refunded.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-bills-tool data-initial-cat="<?= htmlspecialchars($initialCat, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. BLUSH PINK HERO BLENDING INTO PURE WHITE (Matches Homepage Bills #FFD3DF)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#3A0F1C] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #FFC0D1 0%, #FFD3DF 46%, #FFE9EF 74%, #FFF6F8 90%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/45 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Blush Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-65 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <!-- Left Copy & Category Pills -->
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#3A0F1C]/70">
                            <a href="index.php" class="transition hover:text-[#3A0F1C]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#E8336B]">Bills</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#3A0F1C] sm:text-5xl lg:text-[62px]">
                            Pay household bills without the queue
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#3A0F1C]/75 sm:text-lg">
                            Electricity, cable TV, internet and water across Nigeria, Ghana, Kenya and South Africa. We verify the account name before you pay.
                        </p>

                        <!-- Quick Category Pills -->
                        <div class="mt-8 flex flex-wrap items-center gap-2">
                            <?php foreach ($billCategories as $slug => $c): ?>
                                <?php $on = $slug === $initialCat; ?>
                                <button
                                    type="button"
                                    data-bl-cat-pill="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-4 py-2.5 text-xs font-semibold transition sm:text-sm <?= $on ? 'bg-[#3A0F1C] text-white shadow-sm' : 'bg-white/90 text-[#3A0F1C] ring-1 ring-[#3A0F1C]/10 hover:bg-white' ?>"
                                >
                                    <i class="<?= htmlspecialchars($c['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
                                    <span><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Right Geometric SVG Artwork (Own Column — Zero Text Overlap) -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#E8336B]/20 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 rotate-6 drop-shadow-[0_24px_40px_rgba(58,15,28,0.12)] xl:h-80 xl:w-80">
                                <rect x="30" y="44" width="140" height="24" rx="12" fill="#E8336B"/>
                                <rect x="30" y="82" width="110" height="24" rx="12" fill="#3A0F1C"/>
                                <rect x="30" y="120" width="128" height="24" rx="12" fill="#2F5BFF"/>
                                <rect x="30" y="158" width="84" height="24" rx="12" fill="#3A0F1C" opacity="0.4"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. FLAT, ANIMATED 8/4 BILL PAYMENT WORKSPACE (Zero Card Soup, Hairline Dividers)
             ========================================================= -->
        <section id="bills-tool" class="relative z-10 w-full bg-white pt-8 pb-24 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- LEFT (8 cols): Clean Numbered Bill Form on Pure White -->
                    <div class="min-w-0 space-y-10 lg:col-span-8">

                        <!-- Step 01: Bill Type & Country -->
                        <div data-aos="fade-up">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">01</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Bill type &amp; country</h2>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="bl-cat" class="block text-xs font-semibold text-[#374151]">Bill type</label>
                                    <select id="bl-cat" data-bl-cat class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                        <?php foreach ($billCategories as $slug => $c): ?>
                                            <option value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" <?= $slug === $initialCat ? 'selected' : '' ?>><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div>
                                    <label for="bl-country" class="block text-xs font-semibold text-[#374151]">Country</label>
                                    <select id="bl-country" data-bl-country class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                        <?php foreach ($billCountries as $code => $name): ?>
                                            <option value="<?= $code ?>"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 02: Provider -->
                        <div data-aos="fade-up" data-aos-delay="60">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">02</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Select provider</h2>
                            </div>

                            <div>
                                <label for="bl-provider" class="block text-xs font-semibold text-[#374151]">Provider</label>
                                <select id="bl-provider" data-bl-provider class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none"></select>
                            </div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 03: Account / Meter / Smartcard + Verify -->
                        <div data-aos="fade-up" data-aos-delay="100">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">03</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]" data-bl-ref-label>Meter number</h2>
                            </div>

                            <div class="flex flex-col gap-2.5 sm:flex-row">
                                <input
                                    id="bl-ref"
                                    data-bl-ref
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="16"
                                    placeholder="Enter meter or account number"
                                    class="flex-1 rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2F5BFF]/10"
                                >
                                <button
                                    type="button"
                                    data-bl-verify
                                    class="cursor-pointer rounded-xl bg-[#3A0F1C] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#E8336B]"
                                >
                                    Verify account
                                </button>
                            </div>
                            <div data-bl-verify-out class="mt-2.5 hidden rounded-xl px-4 py-2.5 text-xs font-semibold"></div>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 04: Package or Amount -->
                        <div data-aos="fade-up" data-aos-delay="140">
                            <div class="mb-5 flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">04</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Amount or package</h2>
                            </div>

                            <!-- Package Wrap (Shown for Cable TV & Internet) -->
                            <div data-bl-pkg-wrap class="hidden">
                                <label for="bl-pkg" class="block text-xs font-semibold text-[#374151]">Choose package</label>
                                <select id="bl-pkg" data-bl-pkg class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-semibold text-[#111827] transition focus:border-[#2F5BFF] focus:bg-white focus:outline-none"></select>
                            </div>

                            <!-- Amount Wrap (Shown for Electricity, Water, Other) -->
                            <div data-bl-amt-wrap class="space-y-4">
                                <div>
                                    <label for="bl-amt" class="sr-only">Amount (USD)</label>
                                    <div class="flex items-center rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 focus-within:border-[#2F5BFF] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#2F5BFF]/10">
                                        <span class="text-base font-bold text-slate-400">$</span>
                                        <input
                                            id="bl-amt"
                                            data-bl-amt
                                            type="number"
                                            min="1"
                                            max="500"
                                            step="0.5"
                                            value="25"
                                            class="w-full bg-transparent px-2.5 py-3 text-base font-bold text-[#111827] placeholder:font-normal placeholder:text-slate-400 focus:outline-none"
                                        >
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">USD</span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-2.5">
                                    <?php foreach ([10, 25, 50, 100] as $preset): ?>
                                        <button
                                            type="button"
                                            data-bl-preset="<?= $preset ?>"
                                            class="cursor-pointer rounded-full border border-[#E5E7EB] bg-[#FAFBFB] px-5 py-2 text-sm font-semibold text-[#111827] transition hover:border-[#3A0F1C] hover:bg-[#3A0F1C] hover:text-white"
                                        >
                                            $<?= $preset ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT (4 cols): Flat Sticky Summary Rail (Hairline Divider, Zero Card Soup) -->
                    <aside class="space-y-6 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="120">
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-base font-semibold text-[#111827]">Payment summary</h2>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Verified
                            </span>
                        </div>

                        <div class="space-y-2.5 border-y border-[#EAECEF] py-4 text-sm">
                            <div class="flex justify-between gap-3">
                                <span class="text-[#6B7280]">Provider</span>
                                <strong data-bl-sum-provider class="text-right text-[#111827]">-</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#6B7280]">Account</span>
                                <strong data-bl-sum-ref class="text-right text-[#111827]">Not verified</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#6B7280]">Bill amount</span>
                                <strong data-bl-sum-amt class="text-[#111827]">$25.00</strong>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#6B7280]">Service fee</span>
                                <strong data-bl-sum-fee class="text-[#111827]">$0.50</strong>
                            </div>
                            <div class="flex items-baseline justify-between pt-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-[#6B7280]">Total</span>
                                <span data-bl-sum-total class="font-heading text-2xl font-semibold text-[#3A0F1C]">$25.50</span>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <button type="button" data-bl-pay class="group btn-primary w-full justify-center py-3 text-sm">
                                <span>Pay bill</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <p class="text-[11px] leading-relaxed text-[#6B7280]">
                                A bill is never marked as paid until the biller confirms it. You receive a token or receipt every time.
                            </p>
                        </div>

                        <p data-bl-feedback class="hidden text-xs font-semibold text-emerald-700"></p>
                    </aside>

                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW BILL PAYMENTS WORK (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-bills-work';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How bill payments work';
        $hwLead    = 'Verify the account name, see the exact fee and receive a token or receipt.';
        $hwSkin    = 'blush';
        $hwSteps   = $billSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. BILLS FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'bills-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Bill payment FAQs';
        $faqLead    = 'Everything to know about account verification, tokens and receipts.';
        $faqItems   = $billFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
