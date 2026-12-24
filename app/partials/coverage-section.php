<?php
/**
 * Global coverage section: dotted globe with live markets lit in orange.
 *
 * Needs the data file nesvra-globe-land.js (set $globeDataSrc to where you put it).
 * To change the live markets, edit $markets below. 'id' is the country's ISO 3166-1 numeric code.
 * NOTE: the 22 markets below are PLACEHOLDERS. Replace them with your real list.
 */
$globeDataSrc = $globeDataSrc ?? 'assets/js/nesvra-globe-land.js';

$markets = [
    ['id' => 566, 'name' => 'Nigeria',        'lat' => 9.1,   'lon' => 8.7],
    ['id' => 288, 'name' => 'Ghana',          'lat' => 7.9,   'lon' => -1.0],
    ['id' => 404, 'name' => 'Kenya',          'lat' => 0.0,   'lon' => 37.9],
    ['id' => 710, 'name' => 'South Africa',   'lat' => -30.6, 'lon' => 22.9],
    ['id' => 818, 'name' => 'Egypt',          'lat' => 26.8,  'lon' => 30.8],
    ['id' => 504, 'name' => 'Morocco',        'lat' => 31.8,  'lon' => -7.1],
    ['id' => 686, 'name' => 'Senegal',        'lat' => 14.5,  'lon' => -14.5],
    ['id' => 384, 'name' => "C\u{f4}te d'Ivoire", 'lat' => 7.5, 'lon' => -5.5],
    ['id' => 834, 'name' => 'Tanzania',       'lat' => -6.4,  'lon' => 34.9],
    ['id' => 826, 'name' => 'United Kingdom', 'lat' => 54.0,  'lon' => -2.5],
    ['id' => 276, 'name' => 'Germany',        'lat' => 51.2,  'lon' => 10.4],
    ['id' => 250, 'name' => 'France',         'lat' => 46.6,  'lon' => 2.3],
    ['id' => 724, 'name' => 'Spain',          'lat' => 40.2,  'lon' => -3.7],
    ['id' => 840, 'name' => 'United States',  'lat' => 39.8,  'lon' => -98.6],
    ['id' => 124, 'name' => 'Canada',         'lat' => 56.1,  'lon' => -106.3],
    ['id' => 76,  'name' => 'Brazil',         'lat' => -10.8, 'lon' => -52.9],
    ['id' => 484, 'name' => 'Mexico',         'lat' => 23.6,  'lon' => -102.5],
    ['id' => 784, 'name' => 'United Arab Emirates', 'lat' => 23.4, 'lon' => 53.8],
    ['id' => 682, 'name' => 'Saudi Arabia',   'lat' => 24.0,  'lon' => 45.1],
    ['id' => 356, 'name' => 'India',          'lat' => 22.9,  'lon' => 79.6],
    ['id' => 392, 'name' => 'Japan',          'lat' => 36.2,  'lon' => 138.3],
    ['id' => 36,  'name' => 'Australia',      'lat' => -25.7, 'lon' => 134.5],
];

$coverageStats = [
    [
        'value' => '22',
        'label' => 'markets with local services',
    ],
    [
        'value' => '249',
        'label' => 'countries in our directory',
    ],
    [
        'value' => '13',
        'label' => 'display currencies',
    ],
    [
        'value' => '7',
        'label' => 'languages',
    ],
];

$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$marketCount = count($markets);
?>
<style>
    /* ---------- Coverage: dotted globe ---------- */
    .nvg-grid { display: grid; grid-template-columns: 1fr; gap: 48px; align-items: center; }
    @media (min-width: 1024px) { .nvg-grid { grid-template-columns: minmax(0, 540px) minmax(0, 1fr); gap: 32px; } }

    .nvg-stage { position: relative; width: 100%; }
    @media (min-width: 1024px) { .nvg-stage { max-width: 660px; margin-left: auto; } }

    /* Mobile: show the top of a larger globe, cropped at the bottom, instead of a shrunken full globe */
    .nvg-view { position: relative; width: 100%; aspect-ratio: 1 / .7; overflow: hidden; }
    .nvg-view canvas { position: absolute; top: 0; left: -10%; width: 120%; height: auto; aspect-ratio: 1; touch-action: pan-y; cursor: grab; }
    .nvg-view canvas:active { cursor: grabbing; }
    @media (min-width: 1024px) {
        .nvg-view { aspect-ratio: 1; overflow: visible; }
        .nvg-view canvas { left: 0; width: 100%; }
    }
    .nvg-view.is-off canvas { display: none; }

    .nvg-legend { margin-top: 18px; display: flex; flex-wrap: wrap; gap: 8px 22px; font-size: 12px; font-weight: 500; color: #94a3b8; }
    .nvg-legend span { display: inline-flex; align-items: center; gap: 8px; }
    .nvg-legend i { width: 8px; height: 8px; border-radius: 999px; display: inline-block; }
    .nvg-key-live { background: #ff8a00; }
    .nvg-key-dim  { background: #64748b; }

    /* Text alternative to the map */
    .nvg-list { margin-top: 28px; }
    .nvg-list summary { cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #e2e8f0; list-style: none; }
    .nvg-list summary::-webkit-details-marker { display: none; }
    .nvg-list summary::after { content: "+"; font-size: 16px; line-height: 1; color: #ff8a00; }
    .nvg-list[open] summary::after { content: "\2212"; }
    .nvg-list summary:focus-visible { outline: 2px solid #ff8a00; outline-offset: 4px; border-radius: 4px; }
    .nvg-list ul { margin: 14px 0 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 8px; }
    .nvg-list li { padding: 5px 12px; border: 1px solid rgba(255, 255, 255, .16); border-radius: 999px; font-size: 13px; color: #cbd5e1; }

    .nvg-stat { transition: opacity .3s ease; }
</style>

<!-- Global Coverage Section (Framed #0F0F0F 32px Rounded Dark Shell) -->
<section id="coverage" class="nv-dark-frame font-body">
    <div class="nv-dark-shell py-20 sm:py-28">
    <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-14">
        <div class="nvg-grid">

            <!-- Left content -->
            <div class="max-w-xl lg:max-w-[540px]">

                <div data-aos="fade-up">
                    <span class="eyebrow text-brand-orange">
                        <i class="ri-global-line text-sm leading-none"></i>
                        <span>Global coverage</span>
                    </span>
                </div>

                <h2 class="section-title text-white" data-aos="fade-up" data-aos-delay="75">
                    Shop from anywhere. Send to the people you care about.
                </h2>

                <p class="section-lead mt-5" data-aos="fade-up" data-aos-delay="125">
                    NESVRA lists services in markets across Africa, Europe, the Americas, the Middle East and Asia Pacific, and you can browse from any country. Every product shows where it can be used before you buy.
                </p>

                <div class="mt-10 grid grid-cols-2 gap-x-8 gap-y-7" data-aos="fade-up" data-aos-delay="175">
                    <?php foreach ($coverageStats as $i => $stat): ?>
                        <div class="nvg-stat"<?= $i === 0 ? ' data-globe-focus="live"' : '' ?>>
                            <div class="font-heading text-3xl font-semibold tracking-[-0.03em] text-white sm:text-4xl">
                                <?= $e($stat['value']) ?>
                            </div>
                            <div class="mt-1 text-xs font-medium leading-snug text-white/65 sm:text-sm">
                                <?= $e($stat['label']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Text version of the map -->
                <details class="nvg-list" data-aos="fade-up" data-aos-delay="200">
                    <summary>View the <?= $marketCount ?> markets</summary>
                    <ul>
                        <?php foreach ($markets as $m): ?>
                            <li><?= $e($m['name']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </details>

                <div class="mt-10" data-aos="fade-up" data-aos-delay="225">
                    <a href="country-guides.php" class="group btn-primary">
                        <span>See countries and coverage</span>
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </div>
            </div>

            <!-- Globe -->
            <div class="nvg-stage" data-aos="fade-up" data-aos-delay="150">
                <div class="nvg-view" data-globe-view>
                    <canvas data-globe role="img" aria-label="Globe with the <?= $marketCount ?> markets that have local services highlighted in orange"></canvas>
                </div>
                <div class="nvg-legend">
                    <span><i class="nvg-key-live"></i>Local services &middot; <?= $e($coverageStats[0]['value']) ?> markets</span>
                    <span><i class="nvg-key-dim"></i>Browse from anywhere &middot; <?= $e($coverageStats[1]['value']) ?> countries</span>
                </div>
            </div>

        </div>
    </div>
    </div>
</section>

<script src="<?= $e($globeDataSrc) ?>"></script>
<script>
    /* NESVRA globe: dots on land only, live markets in orange. Canvas 2D, no dependencies. */
    (function () {
        var canvas = document.querySelector('[data-globe]');
        var view = document.querySelector('[data-globe-view]');
        var land = window.NV_GLOBE_LAND;
        if (!canvas || !view || !land) return;
        var ctx = canvas.getContext('2d');
        if (!ctx) { view.classList.add('is-off'); return; }

        var MARKETS = <?= json_encode(array_map(static fn($m) => [(int) $m['id'], (float) $m['lat'], (float) $m['lon']], $markets)) ?>;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var live = {};
        MARKETS.forEach(function (m) { live[m[0]] = 1; });

        /* Rebuild dot positions from Fibonacci indices */
        var GA = Math.PI * (3 - Math.sqrt(5));
        var count = land.d.length;
        var sinLat = new Float32Array(count), cosLat = new Float32Array(count), lon = new Float32Array(count);
        var isLive = new Uint8Array(count);
        var idx = 0;
        for (var k = 0; k < count; k++) {
            idx += land.d[k];
            var z = 1 - 2 * (idx + 0.5) / land.n;
            sinLat[k] = z;
            cosLat[k] = Math.sqrt(1 - z * z);
            var l = (GA * idx) % (2 * Math.PI);
            lon[k] = l > Math.PI ? l - 2 * Math.PI : l;
            isLive[k] = live[land.c[k]] ? 1 : 0;
        }
        var mk = MARKETS.map(function (m) {
            var la = m[1] * Math.PI / 180;
            return { s: Math.sin(la), c: Math.cos(la), lon: m[2] * Math.PI / 180 };
        });

        var lam0 = 15 * Math.PI / 180;      // centre longitude (starts on Africa / Europe)
        var tilt = 0.38;                    // centre latitude in radians
        var dpr = 1, size = 0, R = 0, cx = 0, cy = 0;
        var focus = 0, focusTarget = 0;
        var dragging = false, lastX = 0, lastY = 0, resumeAt = 0;
        var visible = true, raf = null, last = 0, t = 0;

        function resize() {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            size = canvas.clientWidth;
            canvas.width = Math.round(size * dpr);
            canvas.height = Math.round(size * dpr);
            R = canvas.width * 0.42;
            cx = canvas.width / 2;
            cy = canvas.height / 2;
        }

        function project(sl, cl, lo) {
            var dl = lo - lam0, ct = Math.cos(tilt), st = Math.sin(tilt);
            var x = cl * Math.sin(dl), zz = cl * Math.cos(dl);
            return [x, sl * ct - zz * st, sl * st + zz * ct];
        }

        function draw() {
            var w = canvas.width;
            ctx.clearRect(0, 0, w, w);

            // Globe disc + rim (flat, no gradient)
            ctx.globalAlpha = 1;
            ctx.beginPath(); ctx.arc(cx, cy, R, 0, 6.2832);
            ctx.fillStyle = 'rgba(255,255,255,0.035)'; ctx.fill();
            ctx.lineWidth = Math.max(1, dpr); ctx.strokeStyle = 'rgba(255,255,255,0.14)'; ctx.stroke();

            var rDim = R * 0.0052, rLive = R * 0.0078;
            var dimFade = 1 - 0.45 * focus;
            var p, a, k;

            // Dim land dots
            ctx.fillStyle = '#94a3b8';
            for (k = 0; k < count; k++) {
                if (isLive[k]) continue;
                p = project(sinLat[k], cosLat[k], lon[k]);
                if (p[2] <= 0.03) continue;
                ctx.globalAlpha = (0.18 + 0.55 * p[2]) * dimFade;
                ctx.beginPath(); ctx.arc(cx + p[0] * R, cy - p[1] * R, rDim, 0, 6.2832); ctx.fill();
            }

            // Live land dots (orange, slight twinkle)
            ctx.fillStyle = '#ff8a00';
            for (k = 0; k < count; k++) {
                if (!isLive[k]) continue;
                p = project(sinLat[k], cosLat[k], lon[k]);
                if (p[2] <= 0.03) continue;
                a = 0.55 + 0.45 * p[2];
                var tw = reduce ? 1 : 1 + 0.12 * Math.sin(t * 2.2 + k);
                ctx.globalAlpha = Math.min(1, a);
                ctx.beginPath(); ctx.arc(cx + p[0] * R, cy - p[1] * R, rLive * tw * (1 + 0.25 * focus), 0, 6.2832); ctx.fill();
            }

            // Market pins with a slow pulse ring (keeps tiny countries visible)
            ctx.lineWidth = Math.max(1, dpr);
            for (k = 0; k < mk.length; k++) {
                p = project(mk[k].s, mk[k].c, mk[k].lon);
                if (p[2] <= 0.08) continue;
                var px = cx + p[0] * R, py = cy - p[1] * R;
                ctx.globalAlpha = Math.min(1, p[2] * 1.2);
                ctx.fillStyle = '#ff8a00';
                ctx.beginPath(); ctx.arc(px, py, R * 0.012, 0, 6.2832); ctx.fill();
                var ph = reduce ? 0.35 : ((t * 0.45 + k * 0.173) % 1);
                ctx.globalAlpha = (1 - ph) * 0.65 * p[2];
                ctx.strokeStyle = '#ff8a00';
                ctx.beginPath(); ctx.arc(px, py, R * (0.014 + ph * 0.05), 0, 6.2832); ctx.stroke();
            }
            ctx.globalAlpha = 1;
        }

        function tick(now) {
            raf = null;
            var dt = Math.min((now - (last || now)) / 1000, 0.05);
            last = now; t += dt;
            focus += (focusTarget - focus) * Math.min(1, dt * 8);
            if (!dragging && now > resumeAt) lam0 -= dt * 0.1;   // slow eastward spin
            draw();
            if (visible && !document.hidden) raf = requestAnimationFrame(tick);
        }

        function start() { if (!reduce && !raf) { last = 0; raf = requestAnimationFrame(tick); } }
        function stop() { if (raf) { cancelAnimationFrame(raf); raf = null; } }

        /* Drag to rotate */
        canvas.addEventListener('pointerdown', function (e) {
            dragging = true; lastX = e.clientX; lastY = e.clientY;
            try { canvas.setPointerCapture(e.pointerId); } catch (err) {}
        });
        canvas.addEventListener('pointermove', function (e) {
            if (!dragging) return;
            var k = (canvas.width / canvas.getBoundingClientRect().width) / R;
            lam0 -= (e.clientX - lastX) * k;
            tilt = Math.max(-0.25, Math.min(0.9, tilt + (e.clientY - lastY) * k));
            lastX = e.clientX; lastY = e.clientY;
            if (reduce) draw();
        });
        function release() { dragging = false; resumeAt = performance.now() + 1500; }
        canvas.addEventListener('pointerup', release);
        canvas.addEventListener('pointercancel', release);

        /* Hovering the "markets" stat spotlights the live countries */
        var spot = document.querySelector('[data-globe-focus="live"]');
        if (spot) {
            var setFocus = function (v) { focusTarget = v; if (reduce) { focus = v; draw(); } };
            spot.addEventListener('mouseenter', function () { setFocus(1); });
            spot.addEventListener('mouseleave', function () { setFocus(0); });
        }

        /* Only run while on screen */
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                visible ? start() : stop();
            }, { threshold: 0.05 }).observe(view);
        }
        document.addEventListener('visibilitychange', function () { document.hidden ? stop() : (visible && start()); });

        if ('ResizeObserver' in window) {
            new ResizeObserver(function () { resize(); draw(); }).observe(canvas);
        } else {
            window.addEventListener('resize', function () { resize(); draw(); });
        }

        resize();
        draw();
        start();
    })();
</script>
