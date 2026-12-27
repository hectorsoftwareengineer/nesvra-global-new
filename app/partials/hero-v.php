<?php
/**
 * Homepage hero, poster layout: sky, person, a big phone that breaks over a tilted white sheet.
 * Needs: assets/images/hero-woman.webp and ../assets/img/media/phone-hand.webp
 * The phone screen is HTML, so its wording can be edited below.
 */
$nxSteps = [
    ['ri-smartphone-line', 'Choose top-up', 'MTN Nigeria airtime'],
    ['ri-price-tag-3-line', 'See the price', 'Shown before you pay'],
    ['ri-bank-card-line', 'Pay', 'Card or wallet'],
    ['ri-send-plane-line', 'Deliver', 'To the number you chose'],
];
$nxHand = '../assets/img/media/phone-hand.webp';
?>
<style>
.nx{--navy:#081f5c;--blue:#1d5cff;--s:452px;--hw:372px;--hx:calc(50% - 205px);position:relative;overflow:hidden;background:#fff;font-family:var(--font-body,"Figtree",sans-serif);color:var(--navy)}
.nx-sky{position:relative;height:calc(var(--s) + 70px);margin-bottom:-70px;background:linear-gradient(180deg,#0a9fe4 0%,#3cc0ee 48%,#bdeaf8 100%)}
.nx-sky::before{content:"";position:absolute;inset:0;background:
 radial-gradient(34% 26% at 12% 62%,rgba(255,255,255,.85),transparent 70%),
 radial-gradient(22% 20% at 26% 70%,rgba(255,255,255,.7),transparent 70%),
 radial-gradient(30% 24% at 90% 74%,rgba(255,255,255,.8),transparent 70%),
 radial-gradient(18% 16% at 74% 30%,rgba(255,255,255,.35),transparent 70%)}
.nx-lines{position:absolute;inset:0;width:100%;height:100%;fill:none;stroke:#fff;stroke-width:1;opacity:.55}
.nx-lines path{vector-effect:non-scaling-stroke}
.nx-woman{position:absolute;z-index:1;width:510px;max-width:none;left:calc(50% - 124px);top:0}
.nx-hand{position:absolute;width:var(--hw);aspect-ratio:620/880;left:var(--hx);top:calc(var(--s) - var(--hw) * .871)}
.nx-hand img{display:block;width:100%;height:100%;max-width:none}
.nx-hand--back{z-index:2}
/* Only the phone is repeated above the white sheet, so the arm tucks under it */
.nx-hand--front{z-index:4;pointer-events:none;filter:drop-shadow(0 18px 22px rgba(8,31,92,.28))}
.nx-hand--front > img{clip-path:inset(0 44.7% 31.7% 8.4% round 13% / 7%)}
.nx-screen{position:absolute;left:10.5%;top:1.5%;width:42.4%;height:65.3%;container-type:inline-size;border-radius:13% / 6%;overflow:hidden;background:radial-gradient(120% 60% at 50% 0%,#12358f,#06133a 62%);color:#fff}
.nx-in{display:flex;flex-direction:column;height:100%;padding:3.5cqw 6cqw 5cqw}
.nx-island{width:32cqw;height:9cqw;margin:0 auto;border-radius:99px;background:#000}
.nx-bar{display:flex;justify-content:space-between;align-items:center;margin-top:5cqw;font-size:5.2cqw;font-weight:700;letter-spacing:.02em}
.nx-bar em{font-style:normal;font-weight:600;font-size:4.6cqw;padding:1cqw 3cqw;border-radius:99px;background:rgba(255,255,255,.14)}
.nx-sum{margin-top:6cqw;text-align:center}
.nx-sum small{display:block;font-size:5cqw;color:#b9c8f2}
.nx-sum b{display:block;font-size:15cqw;line-height:1.15;letter-spacing:-.02em;color:#fff}
.nx-sum span{display:block;font-size:5cqw;color:#b9c8f2}
.nx-steps{list-style:none;margin:6cqw 0 0;padding:0;display:grid;gap:3.4cqw}
.nx-steps li{display:flex;align-items:center;gap:3.5cqw;padding:3.2cqw 3.5cqw;border-radius:4.5cqw;background:rgba(255,255,255,.09)}
.nx-steps li > i:first-child{display:grid;place-items:center;width:11cqw;height:11cqw;border-radius:3cqw;background:rgba(255,255,255,.12);font-size:6cqw;font-style:normal}
.nx-steps span{flex:1;min-width:0;line-height:1.3}
.nx-steps strong{display:block;font-size:5.6cqw}
.nx-steps small{display:block;font-size:4.4cqw;color:#b9c8f2;white-space:nowrap}
.nx-tick{font-size:7.5cqw;color:#3ee08f}
.nx-done{margin-top:auto;display:flex;align-items:center;gap:4cqw;padding:5cqw;border-radius:5cqw;background:#1fd27c;color:#04301b}
.nx-done i{font-size:11cqw}
.nx-done strong{display:block;font-size:6.2cqw;line-height:1.2}
.nx-done small{display:block;font-size:4.6cqw}
.nx-sheet{position:relative;z-index:3;text-align:center;padding:62px 22px 30px}
.nx-sheet::before{content:"";position:absolute;z-index:-1;left:-4%;right:-4%;top:-6px;bottom:40px;background:#fff;border-radius:40px 40px 0 0;transform:rotate(-2.6deg);box-shadow:0 -14px 34px -18px rgba(8,31,92,.35)}
.nx-sheet::after{content:"";position:absolute;z-index:-1;left:0;right:0;bottom:0;top:70px;background:#fff}
.nx-wrap{max-width:1200px;margin:0 auto}
.nx h1{margin:0;font-family:var(--font-heading,inherit);font-size:clamp(2.45rem,10.6vw,3.4rem);line-height:1.02;letter-spacing:-.045em;font-weight:800;color:var(--navy)}
.nx h1 span{display:block}
.nx h1 span + span{color:var(--blue)}
.nx-sub{margin:16px 0 0;font-size:clamp(1.1rem,1.6vw,1.4rem);line-height:1.35;font-weight:700}
.nx-muted{margin:6px 0 0;font-size:15px;color:#5b6784}
.nx-pill{display:inline-flex;align-items:center;justify-content:center;margin-top:20px;padding:5px;border-radius:999px;background:#eef3ff;border:1px solid #dde6fb}
.nx-pill a{display:inline-flex;align-items:center;gap:6px;min-height:40px;padding:0 11px;border-radius:999px;font-size:13.5px;font-weight:700;color:var(--navy);text-decoration:none;white-space:nowrap;transition:background .2s}
.nx-pill a i{font-size:17px;color:var(--blue)}
.nx-pill a:hover{background:#fff}
.nx-pill b{width:4px;height:4px;border-radius:9px;background:#9fb0d8;flex:none}
.nx-btn{display:flex;align-items:center;justify-content:center;gap:9px;min-height:54px;margin:18px auto 0;max-width:340px;padding:0 34px;border-radius:999px;background:#ff8a00;color:#14100a;font-size:17px;font-weight:800;text-decoration:none;transition:transform .2s,box-shadow .2s}
.nx-btn:hover{transform:translateY(-2px);box-shadow:0 14px 26px -12px rgba(255,138,0,.9)}
.nx-foot{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:6px 24px;margin-top:20px;padding-top:16px;border-top:1px solid #e6ebf5;font-size:13.5px;color:#5b6784}
.nx-foot span{display:inline-flex;align-items:center;gap:8px}
.nx-foot i{font-size:18px;color:var(--blue)}
.nx-foot a{color:var(--navy);font-weight:700;text-decoration:underline;text-underline-offset:4px}
.nx a:focus-visible{outline:3px solid var(--navy);outline-offset:3px}
@media (max-width:370px){.nx-pill a i{display:none}}
@media (min-width:640px){
 .nx{--s:600px;--hw:540px;--hx:calc(50% - 340px)}
 .nx-woman{width:680px;left:calc(50% - 100px)}
 .nx-sheet{padding:92px 40px 30px}
 .nx-sheet::before{border-radius:64px 64px 0 0;transform:rotate(-2.2deg)}
}
@media (min-width:1024px){
 .nx{--s:clamp(520px,60vh,620px);--hw:calc(var(--s) * .93);--hx:calc(50% - var(--s) * .68)}
 .nx-woman{width:calc(var(--s) * 1.19);left:calc(50% - 80px)}
 .nx-sheet{text-align:left;padding:82px 56px 20px}
 .nx-main{display:grid;grid-template-columns:1.25fr 1fr;align-items:center;gap:56px}
 .nx h1{font-size:clamp(3.8rem,6vw,5.4rem)}
 .nx-sub{margin-top:0}
 .nx-btn{display:inline-flex;margin:18px 0 0}
 .nx-foot{justify-content:space-between}
}
@media (prefers-reduced-motion:no-preference){
 .nx-hand{animation:nx-up .9s cubic-bezier(.22,1,.36,1) both}
 .nx-woman{animation:nx-fade .9s ease both}
 .nx-steps li,.nx-done{animation:nx-row .45s ease both;animation-delay:calc(.7s + var(--i) * .28s)}
}
@keyframes nx-up{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:none}}
@keyframes nx-fade{from{opacity:0}to{opacity:1}}
@keyframes nx-row{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
/* Smaller cookie notice on the homepage, so it does not cover the hero */
#nv-cookie-banner{max-width:400px}
#nv-cookie-banner > div > div[aria-hidden=true],#nv-cookie-banner h2 + *,#nv-cookie-banner h2 ~ svg{display:none}
#nv-cookie-banner > div > div:last-child{margin-top:0;padding:16px}
#nv-cookie-banner h2{font-size:15px}
#nv-cookie-banner h2 ~ *,#nv-cookie-banner .h-12.w-12{display:none}
#nv-cookie-banner p{margin-top:6px;max-width:calc(100% - 8px);font-size:12px}
#nv-cookie-banner [data-nv-cookie]:not([aria-label]){min-height:0;padding:8px 12px;font-size:12px;white-space:nowrap;justify-content:center}
#nv-cookie-banner [data-nv-cookie]:not([aria-label]) i{display:none}
@media (min-width:1024px){#nv-cookie-banner{left:auto;right:20px;bottom:20px}}
@media (max-width:639px){#nv-cookie-banner{bottom:8px;left:8px;right:8px}#nv-cookie-banner p{font-size:11.5px;line-height:1.45}#nv-cookie-banner > div > div:last-child{padding:12px 14px}#nv-cookie-banner p + div{display:grid;grid-template-columns:repeat(3,1fr);gap:6px}#nv-cookie-banner p + div button{padding-left:4px;padding-right:4px}}
</style>

<section id="hero" class="nx">
    <div class="nx-sky">
        <svg class="nx-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <path d="M-5 78 L48 8"/><path d="M8 100 L70 14"/><path d="M52 100 L105 30"/><path d="M-5 34 Q40 4 105 16"/>
        </svg>
        <img class="nx-woman" src="assets/images/hero-woman.webp" width="660" height="613" alt="A woman laughing under a clear blue sky">
        <div class="nx-hand nx-hand--back"><img src="<?= $nxHand ?>" width="620" height="880" alt=""></div>
    </div>

    <div class="nx-hand nx-hand--front" role="img" aria-label="Example of an airtime top-up on the NESVRA app">
        <img src="<?= $nxHand ?>" width="620" height="880" alt="">
        <div class="nx-screen" aria-hidden="true">
            <div class="nx-in">
                <div class="nx-island"></div>
                <div class="nx-bar">NESVRA<em>Example</em></div>
                <div class="nx-sum"><small>Airtime top-up</small><b>&#8358;5,000</b><span>to 0803 ••• 4821</span></div>
                <ul class="nx-steps">
                    <?php foreach ($nxSteps as $i => [$icon, $title, $note]): ?>
                    <li style="--i:<?= (int) $i ?>"><i class="<?= $icon ?>"></i><span><strong><?= htmlspecialchars($title) ?></strong><small><?= htmlspecialchars($note) ?></small></span><i class="nx-tick ri-checkbox-circle-fill"></i></li>
                    <?php endforeach; ?>
                </ul>
                <div class="nx-done" style="--i:4"><i class="ri-checkbox-circle-fill"></i><div><strong>Top-up successful</strong><small>Delivered to their phone</small></div></div>
            </div>
        </div>
    </div>

    <div class="nx-sheet">
        <div class="nx-wrap">
            <div class="nx-main">
                <h1><span>Send airtime.</span> <span>Stay close.</span></h1>
                <div>
                    <p class="nx-sub">Top-ups and gift cards for the people you love.</p>
                    <p class="nx-muted">Airtime. Data. eSIMs. Gift cards.</p>
                    <nav class="nx-pill" aria-label="Popular services">
                        <a href="airtime.php"><i class="ri-smartphone-line" aria-hidden="true"></i>Top up</a><b></b>
                        <a href="esim.php"><i class="ri-sim-card-2-line" aria-hidden="true"></i>eSIM</a><b></b>
                        <a href="gift-cards.php"><i class="ri-gift-line" aria-hidden="true"></i>Gift cards</a>
                    </nav>
                    <div><a class="nx-btn" href="#marketplace">Get started <i class="ri-arrow-down-line" aria-hidden="true"></i></a></div>
                </div>
            </div>
            <div class="nx-foot">
                <span><i class="ri-global-line" aria-hidden="true"></i>Airtime, data and gift cards, sent worldwide.</span>
                <a href="security.php">How we protect you</a>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    var btn = document.querySelector('#hero .nx-btn');
    btn.addEventListener('click', function (e) {
        var next = document.getElementById('marketplace');
        if (!next) return;
        e.preventDefault();
        var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        next.scrollIntoView({ behavior: calm ? 'auto' : 'smooth' });
    });
})();
</script>