<?php

declare(strict_types=1);
$pageTitle = 'Security & Trust | NESVRA Global';

$controls = [
    ['01', '2-step verification & passkeys', 'Add a second verification step at sign-in or use device passkeys with Face ID, Touch ID or hardware security keys.'],
    ['02', 'Codes before money moves', 'Sensitive changes, withdrawals, payouts, API key rotation and transfers always require a fresh verification code.'],
    ['03', 'Payment-provider isolation', 'Card numbers and banking credentials are entered directly on our payment provider\'s secure checkout page and are never stored by NESVRA.'],
    ['04', 'Trusted device alerts', 'Sign-ins from unfamiliar devices or regions trigger immediate account notifications so you can revoke access right away.'],
    ['05', 'Signed API webhooks', 'Developer integrations verify every webhook event with cryptographic signatures and replay protection timestamps.'],
    ['06', 'Refund & dispute safeguards', 'If a supplier fails to deliver after payment succeeds, orders are automatically flagged for refund and investigated directly with the issuer.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Trustworthy Deep-Navy Editorial Hero -->
        <section class="relative w-full overflow-hidden bg-[#0B1F5C] pb-24 pt-32 font-body text-white sm:pb-28 sm:pt-40">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(47,91,255,0.45),transparent_45%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/80 to-transparent" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-8" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-[#FFD23F]">Security & Trust</p>
                        <h1 class="mt-4 text-balance font-heading text-4xl font-semibold leading-[1.06] tracking-[-0.03em] text-white sm:text-5xl lg:text-[56px]">
                            Built to protect every account, code and transaction
                        </h1>
                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Practical safeguards across sign-in, checkout, digital delivery and API integrations so both customers and business partners can operate with confidence.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Flat Hairline Protection Controls -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-20">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-4" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-[#2F5BFF]">Protection controls</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            Defense in depth at every step
                        </h2>
                        <p class="mt-3 text-[15px] leading-relaxed text-[#4B5563]">
                            Security isn't a toggle you turn on later. These controls are woven into every NESVRA account and API workspace.
                        </p>
                    </div>

                    <div class="lg:col-span-8">
                        <?php foreach ($controls as $idx => $c): ?>
                            <div
                                data-aos="fade-up"
                                data-aos-delay="<?= $idx * 50 ?>"
                                class="grid grid-cols-1 gap-2 border-t border-[#EAECEF] py-7 first:border-t-0 first:pt-0 sm:grid-cols-12 sm:items-baseline sm:gap-6"
                            >
                                <div class="flex items-center gap-3 sm:col-span-5">
                                    <span class="font-heading text-xs font-semibold tabular-nums text-[#2F5BFF]"><?= htmlspecialchars($c[0], ENT_QUOTES, 'UTF-8') ?></span>
                                    <h3 class="font-heading text-base font-semibold text-[#111827]"><?= htmlspecialchars($c[1], ENT_QUOTES, 'UTF-8') ?></h3>
                                </div>
                                <p class="text-[14.5px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                    <?= htmlspecialchars($c[2], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Responsible Disclosure & Policy Strip -->
        <section class="relative z-10 w-full bg-white pb-24 pt-6 font-body sm:pb-32">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-col justify-between gap-6 border-t border-[#EAECEF] pt-10 sm:flex-row sm:items-center">
                    <div class="max-w-xl">
                        <h2 class="font-heading text-xl font-semibold text-[#111827]">Report a security concern</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#4B5563]">
                            Spotted a vulnerability or suspicious activity? Reach our team directly so we can investigate promptly.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="contact.php" class="btn-primary px-6 py-3 text-sm">
                            <span>Contact security team</span>
                        </a>
                        <a href="legal.php?doc=privacy" class="text-sm font-semibold text-[#0B1F5C] transition hover:text-brand-orange">
                            Read Privacy Policy &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
