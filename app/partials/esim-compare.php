<?php

/**
 * Reusable eSIM Comparison Component:
 * - Floating compare bar ([data-compare-bar])
 * - Warning toast ([data-compare-toast])
 * - Side-by-side comparison modal ([data-compare-modal])
 *
 * Expects $esimPlans (array) in scope for client-side comparison rendering.
 */
$comparePlansData = $esimPlans ?? [];
?>

<!-- Floating eSIM Comparison Bar -->
<div
    data-compare-bar
    hidden
    class="fixed inset-x-0 bottom-5 z-40 px-4"
    role="region"
    aria-label="Selected eSIM plans for comparison">
    <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-4 rounded-2xl border border-white/15 bg-royal px-5 py-3.5 text-white shadow-[0_20px_50px_-12px_rgba(8,31,92,0.5)] backdrop-blur-md">
        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-orange/20 text-brand-orange">
                <i class="ri-arrow-left-right-line text-base"></i>
            </span>
            <div>
                <p class="text-sm font-medium leading-tight">
                    <strong data-compare-n>0</strong> <span data-compare-label>plans selected</span>
                </p>
                <p data-compare-hint class="text-xs text-slate-300">
                    Select 1 more plan to compare side by side.
                </p>
            </div>
            <div data-compare-chips class="flex flex-wrap items-center gap-1.5 sm:ml-2"></div>
        </div>

        <div class="flex items-center gap-2.5">
            <button
                type="button"
                data-compare-clear
                class="rounded-full border border-white/20 px-4 py-2 text-xs font-medium text-slate-200 transition hover:border-white/40 hover:bg-white/10 hover:text-white">
                Clear
            </button>
            <a
                href="../compare"
                data-compare-go
                aria-disabled="true"
                class="inline-flex items-center gap-1.5 rounded-full bg-brand-orange px-5 py-2 text-xs font-semibold uppercase tracking-[0.1em] text-white shadow-sm shadow-brand-orange/30 transition hover:bg-brand-orange/90 aria-disabled:pointer-events-none aria-disabled:opacity-45">
                <span>Compare plans</span>
                <i class="ri-arrow-right-line text-sm leading-none"></i>
            </a>
        </div>
    </div>
</div>

<!-- Comparison Limit Toast -->
<div
    data-compare-toast
    hidden
    role="status"
    aria-live="polite"
    class="fixed top-5 right-5 z-50 flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-900 shadow-lg">
    <i class="ri-error-warning-line text-base text-amber-600"></i>
    <span data-compare-toast-msg>You can compare up to 3 plans.</span>
</div>

<!-- Side-by-Side Comparison Modal -->
<div
    data-compare-modal
    hidden
    role="dialog"
    aria-modal="true"
    aria-labelledby="nv-compare-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-royal/10 text-royal">
                    <i class="ri-arrow-left-right-line text-base"></i>
                </span>
                <div>
                    <h3 id="nv-compare-modal-title" class="font-heading text-lg font-semibold text-dark">
                        Compare eSIM plans
                    </h3>
                    <p data-compare-modal-sub class="text-xs text-soft">
                        Side-by-side comparison of your selected plans.
                    </p>
                </div>
            </div>
            <button
                type="button"
                data-compare-modal-close
                aria-label="Close comparison"
                class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-slate-200 text-soft transition hover:border-royal/30 hover:bg-slate-50 hover:text-dark">
                <i class="ri-close-line text-lg"></i>
            </button>
        </div>

        <!-- Comparison Table -->
        <div class="max-h-[70vh] overflow-auto">
            <table class="w-full border-collapse">
                <thead data-compare-head class="sticky top-0 z-10 border-b border-slate-200 bg-slate-50"></thead>
                <tbody data-compare-body></tbody>
            </table>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-between border-t border-slate-100 bg-[#FAF8F5] px-6 py-3.5">
            <p class="text-xs text-soft">
                All plans are prepaid with no roaming bill or auto-renewal.
            </p>
            <button
                type="button"
                data-compare-modal-close
                class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-dark transition hover:border-royal/30 hover:text-royal">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Serialized eSIM plans for comparison UI -->
<script id="esim-plans-data" type="application/json">
    <?= json_encode($comparePlansData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>