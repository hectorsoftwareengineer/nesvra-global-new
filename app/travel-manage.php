<?php

declare(strict_types=1);
$ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper(trim((string) ($_GET['ref'] ?? 'NV-TR-4821')))) ?: 'NV-TR-4821';
$type = strtolower(trim((string) ($_GET['type'] ?? 'flight'))) === 'hotel' ? 'hotel' : 'flight';
$tab = strtolower(trim((string) ($_GET['tab'] ?? 'details')));
if (!in_array($tab, ['details', 'cancel', 'refunds'], true)) {
    $tab = 'details';
}
$isFlight = $type === 'flight';
$pageTitle = 'Manage Booking ' . $ref . ' | NESVRA Global';

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Compact Dark Hero -->
        <section class="relative flex h-[44vh] min-h-[360px] max-h-[440px] w-full items-center overflow-hidden font-body text-white">
            <img
                src="<?= $isFlight
                    ? 'https://images.unsplash.com/photo-1530545124313-ce5e8eae55af?q=80&w=1400&auto=format&fit=crop'
                    : 'https://images.unsplash.com/photo-1649924305566-4b2c9b91d909?q=80&w=1400&auto=format&fit=crop' ?>"
                alt=""
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-0 bg-black/55" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto w-full max-w-[960px] px-6 pb-8 pt-28 sm:px-10">
                <div data-aos="fade-up">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/80">
                        <a href="index.php" class="transition hover:text-white">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <a href="travel.php" class="transition hover:text-white">Travel</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-brand-orange">Manage booking</span>
                    </nav>
                    <h1 class="mt-3 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-white sm:text-5xl">
                        Manage booking
                    </h1>
                    <p class="mt-2.5 max-w-xl text-[15px] leading-relaxed text-white/90">
                        Check your <?= $isFlight ? 'flight' : 'hotel stay' ?> details, request a change or cancellation, or track a refund.
                    </p>
                </div>
            </div>
        </section>

        <!-- Clean Aligned Single-Column Workspace -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-16" data-manage-tabs>
            <div class="mx-auto w-full max-w-[960px] px-6 sm:px-10">

                <!-- Aligned Booking Header + Quick Lookup -->
                <div class="flex flex-col gap-5 pb-8 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Reference</p>
                        <div class="mt-1.5 flex flex-wrap items-center gap-3">
                            <span class="font-mono text-2xl font-bold tracking-tight text-[#111827]"><?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                Awaiting confirmation
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-[#4B5563]"><?= $isFlight ? 'Flight booking' : 'Hotel stay booking' ?></p>
                    </div>

                    <form action="travel-manage.php" method="get" class="flex w-full items-center gap-2 sm:w-auto">
                        <input
                            type="text"
                            name="ref"
                            required
                            placeholder="Look up reference..."
                            aria-label="Look up booking reference"
                            class="w-full min-w-0 rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-3.5 py-2.5 font-mono text-xs font-medium uppercase text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none sm:w-48"
                        >
                        <select name="type" aria-label="Booking type" class="rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-3 py-2.5 text-xs font-medium text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                            <option value="flight" <?= $isFlight ? 'selected' : '' ?>>Flight</option>
                            <option value="hotel" <?= !$isFlight ? 'selected' : '' ?>>Hotel</option>
                        </select>
                        <button type="submit" class="shrink-0 cursor-pointer rounded-xl bg-[#0B1F5C] px-4 py-2.5 text-xs font-medium text-white transition hover:bg-[#14307A]">
                            Go
                        </button>
                    </form>
                </div>

                <!-- Filter Tabs: Travel Details | Change or Cancel | Refunds -->
                <div role="tablist" aria-label="Booking sections" class="flex items-center gap-6 border-b border-[#EAECEF]">
                    <?php
                    $tabs = [
                        'details' => ['ri-file-list-3-line', 'Travel details'],
                        'cancel'  => ['ri-close-circle-line', 'Change or cancel'],
                        'refunds' => ['ri-refund-2-line', 'Refunds'],
                    ];
                    foreach ($tabs as $key => $meta):
                        $active = $tab === $key;
                    ?>
                        <button
                            type="button"
                            role="tab"
                            data-tm-tab="<?= $key ?>"
                            aria-selected="<?= $active ? 'true' : 'false' ?>"
                            class="-mb-px inline-flex cursor-pointer items-center gap-2 border-b-2 pb-3.5 text-sm font-semibold transition <?= $active ? 'border-[#0B1F5C] text-[#0B1F5C]' : 'border-transparent text-[#6B7280] hover:text-[#111827]' ?>"
                        >
                            <i class="<?= $meta[0] ?> text-base leading-none"></i>
                            <span><?= $meta[1] ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Tab Panel 1: Travel Details -->
                <div data-tm-panel="details" class="<?= $tab === 'details' ? '' : 'hidden ' ?>pt-8">
                    <dl class="divide-y divide-[#EAECEF]">
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-center">
                            <dt class="text-sm text-[#6B7280] sm:col-span-4">Booking reference</dt>
                            <dd class="font-mono text-sm font-semibold text-[#111827] sm:col-span-8"><?= htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') ?></dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-center">
                            <dt class="text-sm text-[#6B7280] sm:col-span-4">Booking type</dt>
                            <dd class="text-sm font-semibold text-[#111827] sm:col-span-8"><?= $isFlight ? 'Flight' : 'Hotel stay' ?></dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-center">
                            <dt class="text-sm text-[#6B7280] sm:col-span-4">Current status</dt>
                            <dd class="text-sm font-semibold text-amber-700 sm:col-span-8">Awaiting supplier confirmation</dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-center">
                            <dt class="text-sm text-[#6B7280] sm:col-span-4"><?= $isFlight ? 'Airline reference' : 'Property reference' ?></dt>
                            <dd class="text-sm font-medium text-[#111827] sm:col-span-8">Issued automatically on confirmation</dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-center">
                            <dt class="text-sm text-[#6B7280] sm:col-span-4">Documents</dt>
                            <dd class="flex flex-wrap items-center gap-3 sm:col-span-8">
                                <button
                                    type="button"
                                    onclick="document.getElementById('doc-msg')?.classList.remove('hidden');"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#D1D5DB] bg-white px-4 py-2 text-xs font-medium text-[#111827] transition hover:border-[#111827]"
                                >
                                    <i class="ri-download-2-line text-sm"></i>
                                    <span>Download <?= $isFlight ? 'e-ticket' : 'voucher' ?></span>
                                </button>
                                <a href="travel-help.php" class="text-xs font-semibold text-[#0B1F5C] transition hover:text-brand-orange">
                                    Booking policies &rarr;
                                </a>
                            </dd>
                        </div>
                    </dl>
                    <p id="doc-msg" class="mt-4 hidden text-xs font-medium text-[#4B5563]">
                        Your <?= $isFlight ? 'e-ticket PDF' : 'stay voucher PDF' ?> will be generated automatically once live supplier confirmation is connected.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3 pt-2">
                        <button
                            type="button"
                            data-tm-jump="cancel"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-full bg-[#111827] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#0B1F5C]"
                        >
                            <span>Change or cancel booking</span>
                            <i class="ri-arrow-right-line text-base"></i>
                        </button>
                    </div>
                </div>

                <!-- Tab Panel 2: Change or Cancel -->
                <div data-tm-panel="cancel" class="<?= $tab === 'cancel' ? '' : 'hidden ' ?>pt-8">
                    <div class="max-w-2xl">
                        <h2 class="font-heading text-xl font-semibold text-[#111827]">Request a change or cancellation</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#4B5563]">
                            We check the <?= $isFlight ? 'airline fare rules' : 'room cancellation policy' ?> and confirm any fee with you before anything changes.
                        </p>

                        <form
                            onsubmit="event.preventDefault(); document.getElementById('change-msg')?.classList.remove('hidden');"
                            class="mt-6 space-y-5"
                        >
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="chg-type" class="block text-xs font-semibold text-[#374151]">What do you need?</label>
                                    <select id="chg-type" required class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                        <option value="">Choose an option</option>
                                        <option value="date">Change date</option>
                                        <?php if ($isFlight): ?>
                                            <option value="route">Change route</option>
                                            <option value="name">Correct a name</option>
                                        <?php else: ?>
                                            <option value="guests">Update guest count</option>
                                        <?php endif; ?>
                                        <option value="cancel">Cancel and request refund</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="chg-date" class="block text-xs font-semibold text-[#374151]">New date (optional)</label>
                                    <input id="chg-date" type="date" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="chg-details" class="block text-xs font-semibold text-[#374151]">Details</label>
                                <textarea id="chg-details" rows="4" required placeholder="Share any timing, passenger or room notes..." class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-dark focus:border-[#0B1F5C] focus:bg-white focus:outline-none"></textarea>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <button type="submit" class="btn-primary px-7 py-3 text-sm">
                                    <span>Submit request</span>
                                    <i class="ri-arrow-right-line text-base"></i>
                                </button>
                                <button
                                    type="button"
                                    data-tm-jump="details"
                                    class="cursor-pointer rounded-full px-4 py-2.5 text-sm font-medium text-[#4B5563] transition hover:text-[#111827]"
                                >
                                    Back to details
                                </button>
                            </div>

                            <p id="change-msg" class="hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                                Request prepared. We will confirm any fee before anything changes once live support routing is connected.
                            </p>
                        </form>
                    </div>
                </div>

                <!-- Tab Panel 3: Refunds -->
                <div data-tm-panel="refunds" class="<?= $tab === 'refunds' ? '' : 'hidden ' ?>pt-10">
                    <div class="max-w-lg py-6">
                        <i class="ri-refund-2-line text-3xl text-slate-300"></i>
                        <h2 class="mt-3 font-heading text-lg font-semibold text-[#111827]">No refund requests yet</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#4B5563]">
                            When you submit a cancellation, supplier confirmation and refund progress will appear right here automatically.
                        </p>
                        <button
                            type="button"
                            data-tm-jump="cancel"
                            class="mt-5 inline-flex cursor-pointer items-center gap-1.5 text-sm font-medium text-[#0B1F5C] transition hover:text-brand-orange"
                        >
                            <span>Request a cancellation</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>

            </div>
        </section>

        <script>
            (function() {
                var root = document.querySelector('[data-manage-tabs]');
                if (!root) return;
                var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-tm-tab]'));
                var panels = Array.prototype.slice.call(root.querySelectorAll('[data-tm-panel]'));
                var jumps = Array.prototype.slice.call(root.querySelectorAll('[data-tm-jump]'));

                function activate(key) {
                    tabs.forEach(function(t) {
                        var on = t.getAttribute('data-tm-tab') === key;
                        t.setAttribute('aria-selected', on ? 'true' : 'false');
                        t.classList.toggle('border-[#0B1F5C]', on);
                        t.classList.toggle('text-[#0B1F5C]', on);
                        t.classList.toggle('border-transparent', !on);
                        t.classList.toggle('text-[#6B7280]', !on);
                    });
                    panels.forEach(function(p) {
                        p.classList.toggle('hidden', p.getAttribute('data-tm-panel') !== key);
                    });
                }

                tabs.forEach(function(t) {
                    t.addEventListener('click', function() {
                        activate(t.getAttribute('data-tm-tab'));
                    });
                });
                jumps.forEach(function(j) {
                    j.addEventListener('click', function() {
                        activate(j.getAttribute('data-tm-jump'));
                    });
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
