<?php

declare(strict_types=1);
$pageTitle = 'Country Guides | NESVRA Global';

$markets = [
    ['Nigeria',        'NGN', true,  true,  true,  true,  true,  true],
    ['Ghana',          'GHS', true,  true,  true,  true,  true,  true],
    ['Kenya',          'KES', true,  true,  true,  true,  true,  true],
    ['South Africa',   'ZAR', true,  true,  true,  true,  true,  true],
    ['United Kingdom', 'GBP', true,  true,  true,  true,  false, true],
    ['United States',  'USD', true,  true,  true,  true,  false, true],
    ['Canada',         'CAD', true,  true,  true,  true,  false, true],
    ['UAE',            'AED', true,  true,  true,  true,  false, true],
    ['France',         'EUR', true,  false, true,  true,  false, true],
    ['Germany',        'EUR', true,  false, true,  true,  false, true],
    ['India',          'INR', true,  true,  true,  true,  false, true],
    ['Japan',          'JPY', true,  false, true,  true,  false, true],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-12 pt-32 font-body sm:pb-16 sm:pt-36">
            <div class="mx-auto max-w-[1160px] px-6 sm:px-10 lg:px-16" data-aos="fade-up">
                <p class="text-[13px] font-semibold text-[#2F5BFF]">Resources</p>
                <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-5xl">
                    Country guides & availability
                </h1>
                <p class="mt-3 max-w-xl text-[15.5px] leading-relaxed text-[#4B5563]">
                    See which NESVRA services are available in each market before you buy or integrate.
                </p>

                <div class="relative mt-7 max-w-md">
                    <i class="ri-search-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-base text-[#6B7280]"></i>
                    <input
                        id="cg-search"
                        type="search"
                        placeholder="Filter countries..."
                        aria-label="Filter countries"
                        class="w-full rounded-xl border border-[#E5E7EB] bg-white py-3 pl-11 pr-4 text-sm font-medium text-[#111827] placeholder:font-normal placeholder:text-[#9CA3AF] focus:border-[#2F5BFF] focus:outline-none"
                    >
                </div>
            </div>
        </section>

        <section class="relative z-10 w-full bg-white pb-20 pt-4 font-body sm:pb-28">
            <div class="mx-auto max-w-[1160px] px-6 sm:px-10 lg:px-16">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-[#EAECEF] text-xs font-semibold uppercase tracking-wide text-[#6B7280]">
                                <th class="py-3.5 pr-4">Country</th>
                                <th class="px-3 py-3.5">Currency</th>
                                <th class="px-3 py-3.5 text-center">eSIM</th>
                                <th class="px-3 py-3.5 text-center">Airtime</th>
                                <th class="px-3 py-3.5 text-center">Gift cards</th>
                                <th class="px-3 py-3.5 text-center">Gaming</th>
                                <th class="px-3 py-3.5 text-center">Bills</th>
                                <th class="py-3.5 pl-3 text-center">Travel</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECEF]">
                            <?php foreach ($markets as $m): ?>
                                <tr data-cg-row class="transition hover:bg-[#FAFBFB]">
                                    <td class="py-4 pr-4 font-heading font-semibold text-[#111827]"><?= htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-3 py-4 font-mono text-xs font-semibold text-[#4B5563]"><?= htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') ?></td>
                                    <?php for ($i = 2; $i <= 7; $i++): ?>
                                        <td class="px-3 py-4 text-center">
                                            <?php if ($m[$i]): ?>
                                                <i class="ri-check-line text-lg text-emerald-600" aria-label="Available"></i>
                                            <?php else: ?>
                                                <span class="text-slate-300" aria-label="Not available">&ndash;</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <script>
            (function() {
                var input = document.getElementById('cg-search');
                var rows = Array.prototype.slice.call(document.querySelectorAll('[data-cg-row]'));
                if (!input || !rows.length) return;
                input.addEventListener('input', function() {
                    var q = input.value.trim().toLowerCase();
                    rows.forEach(function(r) {
                        r.classList.toggle('hidden', !!q && r.textContent.toLowerCase().indexOf(q) === -1);
                    });
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
