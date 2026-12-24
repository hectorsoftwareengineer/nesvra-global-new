<?php

declare(strict_types=1);
$docs = [
    'terms' => [
        'title'   => 'Terms of Service',
        'summary' => 'The plain-language rules for browsing, buying and integrating NESVRA digital services.',
        'sections' => [
            'Using NESVRA' => 'You can browse our marketplace without an account. Creating an account lets you store delivered codes, eSIM QR codes, receipts and saved phone numbers securely.',
            'Orders & digital delivery' => 'Digital products are delivered by email and inside your account after payment confirmation. Because codes and mobile recharges are fulfilled immediately, double-check recipient numbers, regions and amounts before paying.',
            'Pricing & currencies' => 'Display currencies are indicative. The exact total in your payment currency, including any applicable fee, is always shown at checkout before payment.',
            'Cancellations & refunds' => 'Failed orders are automatically refunded. Delivered digital codes are generally final unless defective or unredeemable, in which case we investigate with the issuing supplier.',
        ],
    ],
    'privacy' => [
        'title'   => 'Privacy Policy',
        'summary' => 'How we collect, use and protect personal information across our website, accounts and support.',
        'sections' => [
            'Information we collect' => 'We collect only the details needed to deliver your orders, verify payments, prevent fraud and respond to support requests.',
            'Payment security' => 'Card numbers and bank credentials are handled directly by our licensed payment provider. NESVRA never stores your raw card number.',
            'Data retention & rights' => 'You can request access to, correction of or deletion of your account information by contacting support from your registered email address.',
        ],
    ],
    'cookies' => [
        'title'   => 'Cookie Policy',
        'summary' => 'Which cookies NESVRA uses and how to manage your preferences on this device.',
        'sections' => [
            'Necessary cookies' => 'Required for currency, language, cart items, favourites and account security. These are always enabled.',
            'Analytics cookies' => 'Optional cookies that help us understand which pages and guides are helpful so we can improve the marketplace.',
            'Marketing cookies' => 'Optional cookies used to measure campaign performance and display relevant offers.',
        ],
    ],
];

$docKey = strtolower(trim((string) ($_GET['doc'] ?? 'terms')));
if (!array_key_exists($docKey, $docs)) {
    $docKey = 'terms';
}
$active = $docs[$docKey];
$pageTitle = $active['title'] . ' | Legal Center | NESVRA Global';

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <section class="relative w-full bg-white pb-24 pt-32 font-body sm:pb-32 sm:pt-36">
            <div class="mx-auto max-w-[1160px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- Left Sticky Legal Navigation -->
                    <aside class="lg:col-span-3" aria-label="Legal documents">
                        <div class="lg:sticky lg:top-28">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">Legal center</p>
                            <nav class="mt-4 flex flex-col gap-1 border-l border-[#EAECEF]">
                                <?php foreach ($docs as $key => $d): ?>
                                    <?php $on = $key === $docKey; ?>
                                    <a
                                        href="legal.php?doc=<?= $key ?>"
                                        class="-ml-px border-l-2 py-2 pl-4 text-sm font-medium transition <?= $on ? 'border-[#2F5BFF] font-semibold text-[#2F5BFF]' : 'border-transparent text-[#4B5563] hover:border-slate-300 hover:text-[#111827]' ?>"
                                    >
                                        <?= htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                <?php endforeach; ?>
                            </nav>
                        </div>
                    </aside>

                    <!-- Main Legal Document Column -->
                    <article class="lg:col-span-9" data-aos="fade-up">
                        <p class="text-xs font-semibold text-[#2F5BFF]">Legal center</p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-4xl">
                            <?= htmlspecialchars($active['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                        <p class="mt-3 max-w-2xl text-[15.5px] leading-relaxed text-[#4B5563]">
                            <?= htmlspecialchars($active['summary'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="mt-6 rounded-xl bg-amber-50 px-4 py-3 text-xs font-medium leading-relaxed text-amber-900">
                            <strong>Draft for legal review.</strong> This document summarizes intended practice in plain language and will be finalized with qualified counsel for each launch market.
                        </p>

                        <div class="mt-8 divide-y divide-[#EAECEF]">
                            <?php foreach ($active['sections'] as $heading => $body): ?>
                                <section class="py-7">
                                    <h2 class="font-heading text-xl font-semibold text-[#111827]"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
                                    <p class="mt-2.5 text-[15px] leading-relaxed text-[#4B5563]"><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></p>
                                </section>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($docKey === 'cookies'): ?>
                            <!-- Interactive Cookie Preferences (mirrors core/views/public/cookie-settings.php) -->
                            <div class="mt-10 border-t border-[#EAECEF] pt-10" data-cookie-prefs>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Cookie preferences</h2>
                                <p class="mt-1.5 text-sm text-[#4B5563]">Your choices are saved only on this device.</p>

                                <div class="mt-6 divide-y divide-[#EAECEF]">
                                    <label class="flex items-center justify-between gap-4 py-4">
                                        <div>
                                            <p class="font-heading text-sm font-semibold text-[#111827]">Necessary</p>
                                            <p class="text-xs text-[#6B7280]">Currency, cart, favourites and security. Always on.</p>
                                        </div>
                                        <input type="checkbox" checked disabled class="h-4 w-4 accent-[#0B1F5C]">
                                    </label>
                                    <label class="flex cursor-pointer items-center justify-between gap-4 py-4">
                                        <div>
                                            <p class="font-heading text-sm font-semibold text-[#111827]">Analytics</p>
                                            <p class="text-xs text-[#6B7280]">Helps us understand how the site is used so we can improve it.</p>
                                        </div>
                                        <input id="cc-analytics" type="checkbox" class="h-4 w-4 cursor-pointer accent-[#0B1F5C]">
                                    </label>
                                    <label class="flex cursor-pointer items-center justify-between gap-4 py-4">
                                        <div>
                                            <p class="font-heading text-sm font-semibold text-[#111827]">Marketing</p>
                                            <p class="text-xs text-[#6B7280]">Measures campaigns and shows relevant offers.</p>
                                        </div>
                                        <input id="cc-marketing" type="checkbox" class="h-4 w-4 cursor-pointer accent-[#0B1F5C]">
                                    </label>
                                </div>

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <button type="button" data-cc-save="custom" class="btn-primary px-6 py-2.5 text-xs">Save my choices</button>
                                    <button type="button" data-cc-save="all" class="cursor-pointer rounded-full border border-[#D1D5DB] bg-white px-5 py-2.5 text-xs font-medium text-[#111827] transition hover:border-[#111827]">Accept all</button>
                                    <button type="button" data-cc-save="necessary" class="cursor-pointer rounded-full border border-[#D1D5DB] bg-white px-5 py-2.5 text-xs font-medium text-[#111827] transition hover:border-[#111827]">Necessary only</button>
                                </div>
                                <p id="cc-msg" class="mt-3 hidden text-xs font-semibold text-emerald-700">Cookie preferences saved on this device.</p>
                            </div>
                        <?php endif; ?>
                    </article>

                </div>
            </div>
        </section>

        <?php if ($docKey === 'cookies'): ?>
            <script>
                (function() {
                    var a = document.getElementById('cc-analytics');
                    var m = document.getElementById('cc-marketing');
                    var msg = document.getElementById('cc-msg');
                    try {
                        var saved = JSON.parse(localStorage.getItem('nv_cookie_consent') || '{}');
                        if (a) a.checked = !!saved.analytics;
                        if (m) m.checked = !!saved.marketing;
                    } catch (e) {}

                    document.querySelectorAll('[data-cc-save]').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            var mode = btn.getAttribute('data-cc-save');
                            var prefs = {
                                necessary: true,
                                analytics: mode === 'all' ? true : (mode === 'necessary' ? false : !!(a && a.checked)),
                                marketing: mode === 'all' ? true : (mode === 'necessary' ? false : !!(m && m.checked))
                            };
                            if (a) a.checked = prefs.analytics;
                            if (m) m.checked = prefs.marketing;
                            try { localStorage.setItem('nv_cookie_consent', JSON.stringify(prefs)); } catch (e) {}
                            if (msg) msg.classList.remove('hidden');
                        });
                    });
                })();
            </script>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
