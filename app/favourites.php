<?php

declare(strict_types=1);
$pageTitle = 'Favourites | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-favourites-page>
        <!-- Left-aligned Warm Soft Hero -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-12 font-body text-dark sm:pt-32 lg:pt-36"
            style="background: linear-gradient(180deg, #FFE4EC 0%, #FFF1F5 55%, #FFFFFF 100%);"
        >
            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-dark/60">
                            <a href="index.php" class="transition hover:text-dark">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-rose-500">Favourites</span>
                        </nav>
                        <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.03em] text-dark sm:text-4xl lg:text-5xl">
                            Saved favourites
                        </h1>
                        <p class="mt-2 max-w-lg text-sm leading-relaxed text-soft sm:text-base">
                            Items you tap the heart icon on are saved on this device so you can come back or move them to your cart anytime.
                        </p>
                    </div>

                    <button
                        type="button"
                        data-fav-clear
                        class="hidden cursor-pointer items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                    >
                        <i class="ri-delete-bin-line text-sm"></i>
                        <span>Clear all</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Saved Items Container -->
        <section class="relative z-10 w-full bg-white pt-4 pb-24 font-body">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div data-fav-grid class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4"></div>

                <!-- Open Empty State -->
                <div data-fav-empty class="hidden px-4 py-16 text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-50 text-rose-500">
                        <i class="ri-heart-3-line text-2xl"></i>
                    </span>
                    <h2 class="mt-5 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark">
                        No favourites yet
                    </h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-soft">
                        Tap the heart icon on any gift card, gaming code, software licence or travel destination to save it here.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                        <a href="gift-cards.php" class="btn-primary px-6 py-2.5 text-sm">
                            <span>Browse gift cards</span>
                        </a>
                        <a href="esim.php" class="btn-secondary px-6 py-2.5 text-sm">
                            <span>Explore eSIMs</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
