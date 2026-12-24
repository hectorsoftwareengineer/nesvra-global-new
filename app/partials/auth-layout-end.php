                </div>
            </main>

            <!-- Subtle Bottom Links -->
            <footer class="relative z-10 px-6 pb-5 pt-2 text-center text-[11.5px] text-[#94A3B8]">
                <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                    <a href="index.php" class="font-medium transition hover:text-[#334155]">NESVRA Home</a>
                    <span aria-hidden="true">&middot;</span>
                    <a href="help.php" class="font-medium transition hover:text-[#334155]">Help</a>
                    <span aria-hidden="true">&middot;</span>
                    <a href="legal.php?doc=terms" class="font-medium underline decoration-slate-300 underline-offset-2 transition hover:text-[#334155]">Terms</a>
                    <span aria-hidden="true">&middot;</span>
                    <a href="legal.php?doc=privacy" class="font-medium underline decoration-slate-300 underline-offset-2 transition hover:text-[#334155]">Privacy</a>
                </div>
            </footer>
        </div>

        <!-- =========================================================
             RIGHT PANE: Sticky Full-Height Hero Photo + Seamless Notch + Bottom Story Card
             ========================================================= -->
        <?php
        $authSlides = [
            [
                'img'    => '../assets/img/media/cta-wide.webp',
                'pos'    => 'object-[68%_center]',
                'quote'  => 'I installed my travel eSIM in two minutes before takeoff and had 5G working the moment we landed, plus all my gift cards and receipts live in one place.',
                'author' => 'Amara Mensah',
                'role'   => 'Product Consultant · London & Accra',
            ],
            [
                'img'    => 'assets/images/hero-image.png',
                'pos'    => 'object-[72%_center]',
                'quote'  => 'Sending mobile data home and paying household electricity bills used to take three separate apps. On NESVRA everything clears from one account in seconds.',
                'author' => 'David Okafor',
                'role'   => 'Software Engineer · Toronto, Canada',
            ],
            [
                'img'    => '../assets/img/media/happy-customer.webp',
                'pos'    => 'object-center',
                'quote'  => 'Our store added digital gift cards and airtime through NESVRA without holding extra inventory. Settlements and customer receipts are effortless.',
                'author' => 'Zainab Bello',
                'role'   => 'Merchant Partner · Lagos, Nigeria',
            ],
        ];
        ?>
        <aside class="hidden lg:sticky lg:top-0 lg:col-span-6 lg:block lg:h-screen lg:p-3.5" aria-label="Customer stories">
            <div class="relative h-full w-full" data-auth-showcase>

                <!-- Clipped Rounded Photo Layer -->
                <div class="relative h-full w-full overflow-hidden rounded-[28px] bg-[#0B1F5C]">
                    <?php foreach ($authSlides as $si => $sl): ?>
                        <img
                            src="<?= htmlspecialchars($sl['img'], ENT_QUOTES, 'UTF-8') ?>"
                            alt=""
                            data-auth-img="<?= $si ?>"
                            class="pointer-events-none absolute inset-0 h-full w-full object-cover <?= htmlspecialchars($sl['pos'], ENT_QUOTES, 'UTF-8') ?> transition-opacity duration-500 <?= $si === 0 ? 'opacity-100' : 'opacity-0' ?>"
                        >
                    <?php endforeach; ?>

                    <!-- Bottom vignette for caption legibility -->
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent" aria-hidden="true"></div>

                    <!-- Bottom Frosted Glass Story Card + Stacked Next/Prev Controls -->
                    <div class="absolute inset-x-5 bottom-5 z-20 flex items-end gap-3">
                        <div class="min-w-0 flex-1 rounded-2xl border border-white/20 bg-black/30 p-5 text-white backdrop-blur-md">
                            <p data-auth-quote class="text-[13.5px] font-normal leading-relaxed text-white/95">
                                <?= htmlspecialchars($authSlides[0]['quote'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <div class="mt-3">
                                <p data-auth-author class="font-heading text-sm font-semibold leading-snug text-white">
                                    <?= htmlspecialchars($authSlides[0]['author'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <p data-auth-role class="mt-0.5 text-xs font-normal text-white/75">
                                    <?= htmlspecialchars($authSlides[0]['role'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col gap-2">
                            <button
                                type="button"
                                data-auth-next
                                aria-label="Next story"
                                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-white/25 bg-black/30 text-white backdrop-blur-md transition hover:bg-white/25"
                            >
                                <i class="ri-arrow-right-line text-base leading-none"></i>
                            </button>
                            <button
                                type="button"
                                data-auth-prev
                                aria-label="Previous story"
                                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-white/25 bg-black/30 text-white backdrop-blur-md transition hover:bg-white/25"
                            >
                                <i class="ri-arrow-left-line text-base leading-none"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Seamless Top-Left White Cutout Notch (outside overflow-hidden so zero corner artifacts!) -->
                <div class="absolute -left-px -top-px z-30 rounded-br-[26px] bg-white pb-3 pr-3 pt-px pl-px">
                    <span
                        aria-hidden="true"
                        class="pointer-events-none absolute -right-[22px] top-0 h-[22px] w-[22px]"
                        style="background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);"
                    ></span>
                    <span
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-[22px] left-0 h-[22px] w-[22px]"
                        style="background: radial-gradient(circle at 100% 100%, transparent 22px, #ffffff 22.5px);"
                    ></span>

                    <a
                        href="index.php"
                        aria-label="Back to home page"
                        title="Back to NESVRA"
                        class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F1F5F9] text-[#334155] transition hover:bg-[#E2E8F0] hover:text-[#0F172A]"
                    >
                        <i class="ri-arrow-left-line text-lg leading-none"></i>
                    </a>
                </div>

            </div>
        </aside>

    </div>

    <script>
        (function() {
            // Password show / hide toggle
            document.querySelectorAll('[data-pw-toggle]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var input = document.getElementById(btn.getAttribute('data-pw-toggle'));
                    if (!input) return;
                    var isPw = input.type === 'password';
                    input.type = isPw ? 'text' : 'password';
                    var icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = isPw ? 'ri-eye-off-line text-base' : 'ri-eye-line text-base';
                    }
                });
            });

            // Live password strength meter
            document.querySelectorAll('[data-pw-meter]').forEach(function(meter) {
                var input = document.getElementById(meter.getAttribute('data-pw-meter'));
                var bar = meter.querySelector('[data-pw-bar]');
                var label = meter.querySelector('[data-pw-label]');
                if (!input || !bar || !label) return;
                input.addEventListener('input', function() {
                    var v = input.value;
                    var score = 0;
                    if (v.length >= 8) score++;
                    if (v.length >= 10) score++;
                    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
                    if (/[0-9]/.test(v) || /[^A-Za-z0-9]/.test(v)) score++;
                    var pct = v ? (score * 25) : 0;
                    bar.style.width = pct + '%';
                    bar.className = 'h-full rounded-full transition-all duration-300 ' + (
                        score <= 1 ? 'bg-rose-500' : (score === 2 ? 'bg-amber-500' : (score === 3 ? 'bg-blue-500' : 'bg-emerald-500'))
                    );
                    label.textContent = !v ? '' : (score <= 1 ? 'Weak' : (score === 2 ? 'Fair' : (score === 3 ? 'Good' : 'Strong')));
                });
            });

            // Right-pane hero story slider
            var showcase = document.querySelector('[data-auth-showcase]');
            if (showcase) {
                var slides = <?= json_encode(array_map(static fn(array $s): array => [
                    'quote'  => $s['quote'],
                    'author' => $s['author'],
                    'role'   => $s['role'],
                ], $authSlides), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                var imgs = Array.prototype.slice.call(showcase.querySelectorAll('[data-auth-img]'));
                var quoteEl = showcase.querySelector('[data-auth-quote]');
                var authorEl = showcase.querySelector('[data-auth-author]');
                var roleEl = showcase.querySelector('[data-auth-role]');
                var idx = 0;

                function showSlide(n) {
                    idx = (n + slides.length) % slides.length;
                    imgs.forEach(function(im, k) {
                        im.classList.toggle('opacity-100', k === idx);
                        im.classList.toggle('opacity-0', k !== idx);
                    });
                    if (quoteEl) quoteEl.textContent = slides[idx].quote;
                    if (authorEl) authorEl.textContent = slides[idx].author;
                    if (roleEl) roleEl.textContent = slides[idx].role;
                }

                var nextBtn = showcase.querySelector('[data-auth-next]');
                var prevBtn = showcase.querySelector('[data-auth-prev]');
                if (nextBtn) nextBtn.addEventListener('click', function() { showSlide(idx + 1); });
                if (prevBtn) prevBtn.addEventListener('click', function() { showSlide(idx - 1); });
            }
        })();
    </script>
</body>

</html>
