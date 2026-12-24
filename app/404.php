<?php

declare(strict_types=1);
http_response_code(404);
$pageTitle = '404 | Page Not Found | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" class="relative flex min-h-screen w-full flex-col items-center justify-center overflow-hidden bg-white px-6 pb-20 pt-28 font-body">

        <!-- Soft ambient hero cloud backdrop -->
        <div class="pointer-events-none absolute inset-x-0 top-0 h-[78vh] overflow-hidden" aria-hidden="true">
            <img
                src="assets/images/hero-clouds.png"
                alt=""
                class="h-full w-full scale-105 object-cover object-bottom opacity-35"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-transparent to-white"></div>
        </div>

        <!-- Centered 404 Cloud Composition -->
        <div class="relative z-10 flex w-full max-w-4xl flex-col items-center text-center">

            <!-- Oversized 404 emerging from layered hero clouds -->
            <div class="relative flex w-full items-center justify-center py-4 sm:py-6" data-aos="fade-up">
                <span
                    aria-hidden="true"
                    class="select-none bg-gradient-to-b from-[#0B1F5C]/70 via-[#4A749E]/45 to-[#E6F1F8]/10 bg-clip-text font-heading font-semibold leading-[0.86] tracking-[-0.04em] text-transparent"
                    style="font-size: clamp(8.5rem, 25vw, 20rem);"
                >404</span>

                <!-- Foreground cloud mist drifting across the bottom half of the digits -->
                <div class="pointer-events-none absolute inset-x-[-15%] bottom-[-14%] h-[58%] overflow-hidden" aria-hidden="true">
                    <img
                        src="assets/images/hero-clouds.png"
                        alt=""
                        class="h-full w-full object-cover object-top opacity-90 mix-blend-lighten"
                        style="mask-image: radial-gradient(ellipse 72% 85% at 50% 72%, #000 35%, transparent 78%); -webkit-mask-image: radial-gradient(ellipse 72% 85% at 50% 72%, #000 35%, transparent 78%);"
                    >
                    <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-white via-white/90 to-transparent"></div>
                </div>
            </div>

            <!-- Message & Primary Action -->
            <div class="relative z-20 -mt-2 max-w-lg sm:-mt-4" data-aos="fade-up" data-aos-delay="100">
                <h1 class="font-heading text-2xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                    Sorry, that page could not be found
                </h1>
                <p class="mt-3 text-[15px] leading-relaxed text-[#6B7280]">
                    The requested page either doesn't exist or you don't have access to it.
                </p>

                <div class="mt-8 flex items-center justify-center">
                    <a href="index.php" class="group btn-primary">
                        <span>Go back home</span>
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </div>
            </div>

        </div>
    </main>

</body>

</html>
