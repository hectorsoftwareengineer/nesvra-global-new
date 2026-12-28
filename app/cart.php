<?php

declare(strict_types=1);
$pageTitle = 'Your Cart | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-cart-page>
        <!-- Left-aligned Soft Royal Hero -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-12 font-body text-dark sm:pt-32 lg:pt-36"
            style="background: linear-gradient(180deg, #E8EEFF 0%, #F4F7FF 55%, #FFFFFF 100%);"
        >
            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-dark/60">
                    <a href="./" class="transition hover:text-dark">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-royal">Cart</span>
                </nav>
                <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.03em] text-dark sm:text-4xl lg:text-5xl">
                    Your cart
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-soft sm:text-base">
                    Items stay in your cart on this device. Travel bookings use their own secure checkout and are not added here.
                </p>
            </div>
        </section>

        <!-- 8/4 Cart Items & Order Summary -->
        <section class="relative z-10 w-full bg-white pt-4 pb-24 font-body">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div data-cart-layout class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                    <!-- LEFT (8 cols): Items List -->
                    <div class="lg:col-span-8">
                        <div data-cart-items class="space-y-4"></div>
                    </div>

                    <!-- RIGHT (4 cols, sticky): Order Summary -->
                    <aside class="lg:sticky lg:top-28 lg:col-span-4">
                        <div class="rounded-[28px] border border-slate-200/80 bg-[#F9F9FA] p-6 shadow-[0_18px_48px_-20px_rgba(8,31,92,0.12)]">
                            <h2 class="font-heading text-lg font-semibold text-dark">Order summary</h2>

                            <!-- Promo Code -->
                            <form data-cart-promo-form class="mt-4 flex gap-2">
                                <label for="cart-promo" class="sr-only">Promo code</label>
                                <input
                                    id="cart-promo"
                                    data-cart-promo-input
                                    type="text"
                                    placeholder="Promo code (try NESVRA10)"
                                    autocomplete="off"
                                    class="flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-dark placeholder:font-normal focus:border-royal focus:outline-none sm:text-sm"
                                >
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-xl bg-dark px-4 py-2.5 text-xs font-medium text-white transition hover:bg-royal sm:text-sm"
                                >
                                    Apply
                                </button>
                            </form>
                            <p data-cart-promo-msg class="mt-2 hidden text-xs font-semibold"></p>

                            <!-- Reward Credit -->
                            <label class="mt-4 flex cursor-pointer items-center gap-2.5 rounded-xl bg-white px-3.5 py-2.5 text-xs font-medium text-dark ring-1 ring-slate-200/70">
                                <input type="checkbox" data-cart-reward class="h-4 w-4 accent-brand-orange">
                                <span>Use reward credit (up to <strong>$2.00</strong>)</span>
                            </label>

                            <!-- Totals -->
                            <div class="mt-5 space-y-2.5 border-t border-slate-200/80 pt-4 text-sm">
                                <div class="flex justify-between text-soft">
                                    <span>Subtotal</span>
                                    <strong data-cart-subtotal class="text-dark">$0.00</strong>
                                </div>
                                <div data-cart-discount-row class="hidden justify-between text-emerald-700">
                                    <span>Promo discount</span>
                                    <strong data-cart-discount>-$0.00</strong>
                                </div>
                                <div data-cart-reward-row class="hidden justify-between text-emerald-700">
                                    <span>Reward credit</span>
                                    <strong data-cart-reward-amt>-$2.00</strong>
                                </div>
                                <div class="flex items-baseline justify-between border-t border-slate-200/80 pt-3">
                                    <span class="font-heading text-base font-semibold text-dark">Total</span>
                                    <span data-cart-total class="font-heading text-2xl font-semibold text-royal">$0.00</span>
                                </div>
                            </div>

                            <button type="button" data-cart-checkout class="group btn-primary mt-6 w-full justify-center py-3.5 text-sm">
                                <span>Proceed to checkout</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <div class="mt-4 flex items-center justify-center gap-2 text-xs text-soft">
                                <i class="ri-lock-2-line text-sm text-emerald-600"></i>
                                <span>Secure checkout &middot; Codes masked until reveal</span>
                            </div>

                            <p data-cart-feedback class="mt-3 hidden rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-800"></p>
                        </div>
                    </aside>
                </div>

                <!-- Open Empty State -->
                <div data-cart-empty class="hidden px-4 py-16 text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#EEF2FF] text-royal">
                        <i class="ri-shopping-cart-2-line text-2xl"></i>
                    </span>
                    <h2 class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark">
                        Your cart is empty
                    </h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-soft">
                        Add gift cards, gaming credits, software licences or travel eSIMs to check out together.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                        <a href="gift-cards" class="btn-primary px-6 py-2.5 text-sm">
                            <span>Shop gift cards</span>
                        </a>
                        <a href="gaming" class="btn-secondary px-6 py-2.5 text-sm">
                            <span>Browse gaming</span>
                        </a>
                        <a href="software" class="btn-secondary px-6 py-2.5 text-sm">
                            <span>Browse software</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/catalog-lookup.php'; ?>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
