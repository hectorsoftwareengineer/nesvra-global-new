<?php

declare(strict_types=1);
$pageTitle = 'Bulk Airtime Recharge | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-bulk-airtime>

        <!-- =========================================================
             1. WARM ORANGE LEFT-ALIGNED SPLIT HERO (Matches Airtime #FF8A00)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#1B1206] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #FF8A00 0%, #FF9E2C 44%, #FFC77D 72%, #FFF0D9 90%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[380px] w-[580px] -translate-x-1/2 rounded-full bg-white/25 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Orange Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-56 sm:h-64"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-70 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.5) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#1B1206]/70">
                            <a href="index.php" class="transition hover:text-[#1B1206]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="airtime.php" class="transition hover:text-[#1B1206]">Airtime</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#1B1206]">Bulk recharge</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1B1206] sm:text-5xl lg:text-[60px]">
                            Recharge many numbers from one CSV
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1B1206]/80 sm:text-lg">
                            Upload or paste up to 1,000 rows (<code class="rounded bg-white/60 px-1.5 py-0.5 font-mono text-sm">country,phone,amount</code>). Every row is checked in your browser before you confirm.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <a href="#bulk-tool" class="group btn-primary">
                                <span>Upload CSV</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="airtime.php" class="btn-secondary">
                                <span>Single top-up</span>
                            </a>
                        </div>
                    </div>

                    <!-- Signature Signal-Ring SVG Artwork -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-white/35 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 drop-shadow-[0_24px_40px_rgba(27,18,6,0.12)] xl:h-80 xl:w-80">
                                <circle cx="100" cy="100" r="74" fill="none" stroke="#1B1206" stroke-width="8" opacity=".18"/>
                                <circle cx="100" cy="100" r="50" fill="none" stroke="#1B1206" stroke-width="8" opacity=".32"/>
                                <circle cx="100" cy="100" r="26" fill="#FFFFFF"/>
                                <circle cx="100" cy="26" r="10" fill="#1B1206"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. FLAT 8/4 BULK CSV WORKSPACE (Zero Card Soup, Hairline Dividers)
             ========================================================= -->
        <section id="bulk-tool" class="relative z-10 w-full bg-white pt-8 pb-24 font-body sm:pt-12 sm:pb-28">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-16">

                    <!-- MAIN WORKSPACE (8 cols, pure white open canvas) -->
                    <div class="min-w-0 space-y-10 lg:col-span-8" data-aos="fade-up">

                        <!-- Step 01: Upload CSV or Load Sample -->
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">01</span>
                                    <h2 class="font-heading text-xl font-semibold text-[#111827]">Upload CSV file</h2>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        data-bk-template
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#E5E7EB] bg-white px-3.5 py-1.5 text-xs font-medium text-[#111827] transition hover:border-[#111827]"
                                    >
                                        <i class="ri-download-2-line text-sm"></i>
                                        <span>Download template</span>
                                    </button>
                                    <button
                                        type="button"
                                        data-bk-sample
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#E5E7EB] bg-[#FAFBFB] px-3.5 py-1.5 text-xs font-medium text-[#111827] transition hover:border-[#111827]"
                                    >
                                        <i class="ri-file-list-3-line text-sm"></i>
                                        <span>Load example rows</span>
                                    </button>
                                </div>
                            </div>

                            <label
                                for="bk-file"
                                data-bk-dropzone
                                class="flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-[#FAFBFB] px-6 py-10 text-center transition hover:border-[#2F5BFF] hover:bg-[#F5F8FF]"
                            >
                                <i class="ri-upload-cloud-2-line text-3xl text-[#2F5BFF]"></i>
                                <span class="mt-2.5 text-sm font-semibold text-[#111827]">Choose a CSV file or drop it here</span>
                                <span class="mt-1 text-xs text-[#6B7280]">Columns: <code>country,phone,amount</code>. Up to 1,000 rows. Stays strictly in your browser.</span>
                                <input id="bk-file" data-bk-file type="file" accept=".csv,text/csv" class="sr-only">
                            </label>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 02: Paste Rows Directly -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">02</span>
                                <h2 class="font-heading text-xl font-semibold text-[#111827]">Or paste rows directly</h2>
                            </div>
                            <label for="bk-text" class="sr-only">Paste CSV rows</label>
                            <textarea
                                id="bk-text"
                                data-bk-text
                                rows="6"
                                spellcheck="false"
                                placeholder="country,phone,amount&#10;NG,2348031234567,10&#10;GH,233241234567,5&#10;KE,254712345678,8"
                                class="w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] p-4 font-mono text-[13px] leading-relaxed text-[#111827] placeholder:text-slate-400 focus:border-[#2F5BFF] focus:bg-white focus:outline-none"
                            ></textarea>
                            <p class="text-xs text-[#6B7280]">Include the header row or paste values straight from Excel / Google Sheets.</p>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <!-- Step 03: Live Validation Table -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] font-heading text-xs font-semibold text-[#2F5BFF]">03</span>
                                    <h2 class="font-heading text-xl font-semibold text-[#111827]">Preview &amp; validation</h2>
                                </div>
                                <button type="button" data-bk-clear class="hidden cursor-pointer text-xs font-medium text-slate-500 hover:text-rose-600">Clear rows</button>
                            </div>

                            <div data-bk-empty class="border-y border-[#EAECEF] py-8 text-center text-sm text-[#6B7280]">
                                Upload a CSV or click <strong>Load example rows</strong> above to validate recipients before paying.
                            </div>

                            <div data-bk-table-wrap class="hidden overflow-x-auto border-y border-[#EAECEF]">
                                <table class="w-full border-collapse text-left text-[13.5px]">
                                    <thead>
                                        <tr class="border-b border-[#EAECEF] text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                            <th class="py-2.5 pr-3">#</th>
                                            <th class="py-2.5 pr-3">Country</th>
                                            <th class="py-2.5 pr-3">Phone</th>
                                            <th class="py-2.5 pr-3">Amount (USD)</th>
                                            <th class="py-2.5">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody data-bk-tbody class="divide-y divide-[#EAECEF]"></tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- FLAT RIGHT RAIL (4 cols, single hairline divider) -->
                    <aside class="space-y-6 border-t border-[#EAECEF] pt-8 lg:sticky lg:top-28 lg:col-span-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8" data-aos="fade-up" data-aos-delay="100">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#111827]">Batch summary</h2>
                            <div class="mt-4 space-y-2.5 text-sm">
                                <div class="flex justify-between text-[#4B5563]">
                                    <span>Total rows</span>
                                    <strong data-bk-sum-rows class="text-[#111827]">0</strong>
                                </div>
                                <div class="flex justify-between text-[#4B5563]">
                                    <span>Valid recipients</span>
                                    <strong data-bk-sum-valid class="text-emerald-700">0</strong>
                                </div>
                                <div class="flex justify-between text-[#4B5563]">
                                    <span>Needs review</span>
                                    <strong data-bk-sum-invalid class="text-amber-700">0</strong>
                                </div>
                                <div class="flex items-baseline justify-between border-t border-[#EAECEF] pt-3">
                                    <span class="font-heading text-base font-semibold text-[#111827]">Estimated total</span>
                                    <span data-bk-sum-total class="font-heading text-2xl font-semibold text-royal">$0.00</span>
                                </div>
                            </div>

                            <button
                                type="button"
                                data-bk-submit
                                disabled
                                class="group btn-primary mt-6 w-full justify-center py-3 text-sm disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <span>Queue bulk recharge</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <p data-bk-feedback class="mt-3 hidden text-xs font-semibold text-emerald-700"></p>
                        </div>

                        <hr class="border-[#EAECEF]">

                        <div class="space-y-2 text-[13px] text-[#4B5563]">
                            <p class="font-semibold text-[#111827]">Looking for another option?</p>
                            <a href="airtime.php" class="flex items-center gap-1.5 text-[#2F5BFF] hover:underline">
                                <i class="ri-smartphone-line text-xs"></i><span>Send single airtime</span>
                            </a>
                            <a href="mobile-data.php" class="flex items-center gap-1.5 text-[#2F5BFF] hover:underline">
                                <i class="ri-wifi-line text-xs"></i><span>Buy mobile data bundles</span>
                            </a>
                        </div>
                    </aside>

                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
