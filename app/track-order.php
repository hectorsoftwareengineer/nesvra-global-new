<?php

declare(strict_types=1);
$ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper(trim((string) ($_GET['ref'] ?? ''))));
$pageTitle = 'Track an Order | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-12 pt-32 font-body sm:pb-16 sm:pt-36">
            <div class="mx-auto max-w-[760px] px-6 text-center" data-aos="fade-up">
                <p class="text-[13px] font-semibold text-[#2F5BFF]">Order status</p>
                <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-5xl">
                    Track an order
                </h1>
                <p class="mx-auto mt-3 max-w-lg text-[15.5px] leading-relaxed text-[#4B5563]">
                    Enter the reference number from your confirmation email to check payment and delivery progress.
                </p>

                <form action="track-order.php" method="get" class="mx-auto mt-8 flex max-w-xl flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="ref"
                        required
                        value="<?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g. NV-2026-4821"
                        aria-label="Order reference"
                        class="min-w-0 flex-1 rounded-2xl border border-[#E5E7EB] bg-white px-5 py-3.5 font-mono text-sm font-semibold uppercase text-[#111827] placeholder:font-sans placeholder:font-normal placeholder:text-[#9CA3AF] focus:border-[#2F5BFF] focus:outline-none"
                    >
                    <button type="submit" class="btn-primary shrink-0 justify-center px-7 py-3.5 text-sm">
                        <span>Check status</span>
                    </button>
                </form>
            </div>
        </section>

        <section class="relative z-10 w-full bg-white pb-20 pt-8 font-body sm:pb-28">
            <div class="mx-auto max-w-[760px] px-6" data-aos="fade-up">
                <?php if ($ref !== ''): ?>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAECEF] pb-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Reference</p>
                            <p class="mt-1 font-mono text-xl font-bold text-[#111827]"><?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-[#2F5BFF]">
                            Preview status
                        </span>
                    </div>

                    <ol class="mt-8 space-y-6">
                        <li class="flex items-start gap-4">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                                <i class="ri-check-line text-sm"></i>
                            </span>
                            <div>
                                <h2 class="font-heading text-base font-semibold text-[#111827]">Order placed</h2>
                                <p class="mt-1 text-sm text-[#4B5563]">Your order request was created with reference <?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?>.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#2F5BFF] text-white">
                                <i class="ri-loader-4-line text-sm"></i>
                            </span>
                            <div>
                                <h2 class="font-heading text-base font-semibold text-[#111827]">Payment & supplier confirmation</h2>
                                <p class="mt-1 text-sm text-[#4B5563]">Live payment verification and code delivery status appear here once backend tracking is connected.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F1F5F9] text-slate-400">
                                <i class="ri-mail-send-line text-sm"></i>
                            </span>
                            <div>
                                <h2 class="font-heading text-base font-semibold text-[#9CA3AF]">Delivered</h2>
                                <p class="mt-1 text-sm text-[#9CA3AF]">Digital codes, recharges and eSIM QR codes arrive by email and inside your account.</p>
                            </div>
                        </li>
                    </ol>
                <?php else: ?>
                    <div class="border-t border-[#EAECEF] pt-10 text-center">
                        <p class="text-sm text-[#4B5563]">
                            Can't find your reference number? Check your inbox for <span class="font-semibold text-[#111827]">NESVRA</span> or
                            <a href="contact.php" class="font-semibold text-[#2F5BFF] transition hover:text-brand-orange">contact support</a>.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
