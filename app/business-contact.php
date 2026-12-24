<?php

declare(strict_types=1);
$pageTitle = 'Business Enquiry | NESVRA Global';
$topic = trim((string) ($_GET['topic'] ?? 'general')) ?: 'general';

$topics = [
    'general'     => 'General business enquiry',
    'agents'      => 'Agents & resellers',
    'merchants'   => 'Merchant & API access',
    'corporate'   => 'Corporate rewards & bulk',
    'affiliate'   => 'Affiliate programme',
    'white-label' => 'White-label storefront',
    'partners'    => 'Supplier / technology partner',
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Full-Bleed 70% Height Hero (bg-black/50, zero shadow, zero border) -->
        <section class="relative flex h-[56vh] min-h-[440px] max-h-[540px] w-full items-center overflow-hidden font-body text-white">
            <img src="../assets/img/media/cta-wide.webp" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center">
            <div class="pointer-events-none absolute inset-0 bg-black/50" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto w-full max-w-[1200px] px-6 pb-10 pt-28 sm:px-10 lg:px-16">
                <div class="max-w-3xl" data-aos="fade-up">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/80">
                        <a href="index.php" class="transition hover:text-white">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <a href="business.php" class="transition hover:text-white">Business</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-brand-orange">Contact</span>
                    </nav>
                    <h1 class="mt-4 text-balance font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-white sm:text-5xl">
                        Talk to the business team
                    </h1>
                    <p class="mt-3 max-w-xl text-base leading-relaxed text-white/90">
                        Tell us what you want to build, sell or automate and we will reply with onboarding steps and pricing details.
                    </p>
                </div>
            </div>
        </section>

        <!-- Clean Flat Form Section (Zero Section Borders) -->
        <section class="relative z-10 w-full bg-white py-14 font-body sm:py-20">
            <div class="mx-auto max-w-[820px] px-6 sm:px-10">
                <form
                    onsubmit="event.preventDefault(); const msg = this.querySelector('[data-biz-msg]'); if (msg) msg.classList.remove('hidden');"
                    class="space-y-6"
                    data-aos="fade-up"
                >
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="bz-name" class="block text-xs font-semibold text-[#374151]">Full name</label>
                            <input id="bz-name" type="text" required placeholder="Ada Okafor" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="bz-email" class="block text-xs font-semibold text-[#374151]">Work email</label>
                            <input id="bz-email" type="email" required placeholder="you@company.com" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="bz-company" class="block text-xs font-semibold text-[#374151]">Company / business name</label>
                            <input id="bz-company" type="text" required placeholder="Your company" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="bz-topic" class="block text-xs font-semibold text-[#374151]">Programme</label>
                            <select id="bz-topic" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                                <?php foreach ($topics as $k => $lbl): ?>
                                    <option value="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>" <?= $k === $topic ? 'selected' : '' ?>><?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="bz-details" class="block text-xs font-semibold text-[#374151]">Tell us about your use case</label>
                        <textarea id="bz-details" rows="5" required placeholder="Markets, products you want to sell or buy, estimated monthly volume..." class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#2F5BFF] focus:bg-white focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="group btn-primary px-8 py-3.5 text-sm">
                        <span>Send enquiry</span>
                        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                    </button>

                    <p data-biz-msg class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                        Thanks! Your enquiry is ready to submit once live backend mail routing is connected.
                    </p>
                </form>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
