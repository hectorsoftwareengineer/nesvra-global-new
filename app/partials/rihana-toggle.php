<?php
/**
 * Rihana AI Chat Toggle (app/partials/rihana-toggle.php)
 *
 * Animated robot launcher that blinks, tracks cursor gaze, and greets visitors
 * with a dismissible "Hi, I'm Rihana! / How can I help?" bubble.
 * Adapted from Celebuild's toggle with NESVRA's Royal/Electric/Orange brand gradient.
 */

$rihana = array_merge([
    'theme'           => 'light',
    'greeting_title'  => "Hi, I'm Rihana!",
    'greeting'        => 'Ask Rihana anything',
    'label'           => 'Ask Rihana',
    'greet_delay_ms'  => 2400,
    'greet_hide_ms'   => 12000,
    'greet_repeat_ms' => 0,
    'right'           => 24,
    'bottom'          => 24,
    'vertical'        => 'bottom',
], (isset($rihana_chat_options) && is_array($rihana_chat_options)) ? $rihana_chat_options : []);

$rihana_e = static function ($s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
};
if (!in_array($rihana['theme'], ['auto', 'dark', 'light'], true)) {
    $rihana['theme'] = 'light';
}
if (!in_array($rihana['vertical'], ['bottom', 'middle'], true)) {
    $rihana['vertical'] = 'bottom';
}
?>
<style>
#rihana-chat{
  --nv-r:<?= (int) $rihana['right'] ?>px;--nv-b:<?= (int) $rihana['bottom'] ?>px;
  --nv-bg:#ffffff;--nv-ink:#081F5C;--nv-sub:#4B5563;
  --nv-blue:#2563FF;--nv-royal:#081F5C;--nv-orange:#FF8A00;
  --nv-grad:linear-gradient(135deg,#2563FF 0%,#081F5C 58%,#FF8A00 100%);
  --nv-shadow:0 14px 36px -10px rgba(37,99,255,.32),0 8px 24px -10px rgba(255,138,0,.25),0 2px 10px rgba(8,31,92,.08);
  --nv-drop:drop-shadow(0 12px 18px rgba(8,31,92,.24));
  position:fixed;right:var(--nv-r);bottom:var(--nv-b);z-index:2147482000;
  display:flex;align-items:center;gap:6px;font-family:"Figtree",system-ui,-apple-system,sans-serif;-webkit-font-smoothing:antialiased;
}
#rihana-chat[data-vertical="middle"]{bottom:auto;top:50%;transform:translateY(-50%)}
#rihana-chat[data-theme="dark"]{
  --nv-bg:#0B142C;--nv-ink:#FAFAFA;--nv-sub:#CBD5E1;
  --nv-shadow:0 14px 36px -10px rgba(37,99,255,.45),0 4px 16px rgba(0,0,0,.45);
  --nv-drop:drop-shadow(0 10px 18px rgba(0,0,0,.55));
}
@media (prefers-color-scheme:dark){
  #rihana-chat[data-theme="auto"]{
    --nv-bg:#0B142C;--nv-ink:#FAFAFA;--nv-sub:#CBD5E1;
    --nv-shadow:0 14px 36px -10px rgba(37,99,255,.45),0 4px 16px rgba(0,0,0,.45);
    --nv-drop:drop-shadow(0 10px 18px rgba(0,0,0,.55));
  }
}
#rihana-chat *{box-sizing:border-box}

/* ---------- greeting bubble ---------- */
#rihana-chat .rihana-bubble{
  position:relative;max-width:min(270px,calc(100vw - var(--nv-r) - 118px));
  padding:13px 18px 14px 17px;border-radius:22px;
  background:linear-gradient(var(--nv-bg),var(--nv-bg)) padding-box,var(--nv-grad) border-box;
  border:2px solid transparent;
  color:var(--nv-ink);box-shadow:var(--nv-shadow);cursor:pointer;
  opacity:0;transform:translateX(18px) scale(.82);transform-origin:100% 70%;pointer-events:none;
  transition:opacity .25s ease,transform .55s cubic-bezier(.34,1.56,.64,1);
}
#rihana-chat .rihana-bubble.is-on{opacity:1;transform:none;pointer-events:auto}
#rihana-chat .rihana-bubble::after{
  content:"";position:absolute;right:-7px;bottom:18px;width:13px;height:13px;background:var(--nv-bg);
  border-right:2px solid var(--nv-orange);border-bottom:2px solid var(--nv-blue);border-bottom-right-radius:4px;transform:rotate(-45deg);
}
#rihana-chat .rihana-hi{margin:0 0 2px;font-size:17px;font-weight:700;line-height:1.2;letter-spacing:-.015em;color:var(--nv-ink)}
#rihana-chat .rihana-ask{margin:0;font-size:13.5px;font-weight:500;line-height:1.35;color:var(--nv-sub)}
#rihana-chat .rihana-wave{display:inline-block;transform-origin:70% 75%}
#rihana-chat .rihana-bubble.is-on .rihana-wave{animation:rihana-wave 1.7s .45s ease-in-out 2}
#rihana-chat .rihana-dismiss{
  position:absolute;left:-9px;top:-9px;width:22px;height:22px;padding:0;border:0;border-radius:50%;
  background:var(--nv-grad);color:#fff;font:700 14px/22px system-ui,sans-serif;text-align:center;cursor:pointer;
  opacity:0;transform:scale(.6);transition:opacity .2s,transform .2s;box-shadow:0 3px 8px rgba(8,31,92,.25);
}
#rihana-chat .rihana-bubble:hover .rihana-dismiss,#rihana-chat .rihana-dismiss:focus-visible{opacity:1;transform:none}
@media (hover:none){#rihana-chat .rihana-dismiss{opacity:1;transform:none}}

/* ---------- toggle ---------- */
#rihana-chat .rihana-toggle{
  position:relative;flex:none;width:clamp(74px,7vw,92px);aspect-ratio:1;padding:0;border:0;background:none;cursor:pointer;
  -webkit-tap-highlight-color:transparent;opacity:0;transform:scale(.5);
}
#rihana-chat .rihana-toggle::before{
  content:"";position:absolute;inset:10%;border-radius:50%;
  background:radial-gradient(circle,rgba(37,99,255,.32) 0%,rgba(255,138,0,.18) 45%,rgba(37,99,255,0) 72%);
  animation:rihana-halo 3.2s ease-in-out infinite;pointer-events:none;
}
#rihana-chat[data-state="open"] .rihana-toggle::before{animation:none;opacity:0}
#rihana-chat.is-ready .rihana-toggle{animation:rihana-pop .8s .15s cubic-bezier(.34,1.56,.64,1) forwards}
#rihana-chat .rihana-toggle:focus-visible{outline:3px solid var(--nv-blue);outline-offset:4px;border-radius:50%}
#rihana-chat .rihana-bot{position:absolute;inset:0;width:100%;height:100%;overflow:visible;filter:var(--nv-drop);
  transition:transform .45s cubic-bezier(.34,1.56,.64,1),opacity .25s ease}
#rihana-chat .rihana-toggle:hover .rihana-bot{transform:scale(1.07)}
#rihana-chat .rihana-toggle:active .rihana-bot{transform:scale(.96)}

#rihana-chat .rihana-xbtn{
  position:absolute;left:50%;top:50%;width:56px;height:56px;margin:-28px 0 0 -28px;border-radius:50%;
  background:linear-gradient(135deg,#2563FF 0%,#081F5C 60%,#FF8A00 100%);border:3px solid #fff;
  box-shadow:0 0 0 7px rgba(37,99,255,.18),0 10px 24px -6px rgba(8,31,92,.55);
  display:grid;place-items:center;opacity:0;transform:scale(.4) rotate(-90deg);pointer-events:none;
  transition:transform .5s cubic-bezier(.34,1.56,.64,1),opacity .2s ease;
}
#rihana-chat .rihana-xbtn svg{width:22px;height:22px}
#rihana-chat[data-state="open"] .rihana-bot{opacity:0;transform:scale(.55) rotate(-18deg)}
#rihana-chat[data-state="open"] .rihana-xbtn{opacity:1;transform:none}

/* ---------- robot animations ---------- */
#rihana-chat .rihana-float{animation:rihana-float 4.6s ease-in-out infinite}
#rihana-chat .rihana-ground{transform-box:fill-box;transform-origin:50% 50%;animation:rihana-ground 4.6s ease-in-out infinite}
#rihana-chat .rihana-head{transform-origin:110px 140px;transform:rotate(calc(var(--gx,0) * 4deg));transition:transform .55s cubic-bezier(.3,1.3,.5,1)}
#rihana-chat .rihana-face{transform:translate(calc(var(--gx,0) * 6px),calc(var(--gy,0) * 3px));transition:transform .45s cubic-bezier(.3,1.3,.5,1)}
#rihana-chat .rihana-pupil{transform:translate(calc(var(--gx,0) * 3px),calc(var(--gy,0) * 1.6px));transition:transform .4s cubic-bezier(.3,1.3,.5,1)}
#rihana-chat .rihana-eye{transform-box:fill-box;transform-origin:50% 50%;transition:transform .09s ease-in}
#rihana-chat .rihana-bot.is-blink .rihana-eye{transform:scaleY(.08)}
#rihana-chat .rihana-smile{transform-box:fill-box;transform-origin:50% 0;transition:transform .4s cubic-bezier(.34,1.56,.64,1)}
#rihana-chat .rihana-bot.is-happy .rihana-smile,#rihana-chat .rihana-toggle:hover .rihana-smile{transform:scale(1.3,1.25)}
#rihana-chat .rihana-spark{opacity:0;transform-box:fill-box;transform-origin:0 100%}
#rihana-chat .rihana-bot.is-happy .rihana-spark{animation:rihana-spark 1.5s ease-out both}
#rihana-chat .rihana-bot.is-happy .s2{animation-delay:.12s}

@keyframes rihana-pop{from{opacity:0;transform:scale(.5)}to{opacity:1;transform:scale(1)}}
@keyframes rihana-halo{0%,100%{transform:scale(.9);opacity:.35}50%{transform:scale(1.18);opacity:.85}}
@keyframes rihana-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
@keyframes rihana-ground{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(.82);opacity:.7}}
@keyframes rihana-spark{0%{opacity:0;transform:scale(.3)}25%{opacity:1;transform:scale(1.1)}60%{opacity:1;transform:scale(1)}100%{opacity:0;transform:scale(.8)}}
@keyframes rihana-wave{0%,100%{transform:rotate(0)}15%{transform:rotate(16deg)}30%{transform:rotate(-8deg)}45%{transform:rotate(16deg)}60%{transform:rotate(-4deg)}75%{transform:rotate(10deg)}}

@media (max-width:640px){
  #rihana-chat{--nv-r:14px;--nv-b:14px}
}
@media (prefers-reduced-motion:reduce){
  #rihana-chat .rihana-float,#rihana-chat .rihana-ground,#rihana-chat .rihana-bubble.is-on .rihana-wave,#rihana-chat .rihana-bot.is-happy .rihana-spark,#rihana-chat .rihana-toggle::before{animation:none}
  #rihana-chat.is-ready .rihana-toggle{animation:none;opacity:1;transform:none}
  #rihana-chat *{transition-duration:.01ms!important}
}
</style>

<div id="rihana-chat" data-theme="<?= $rihana_e($rihana['theme']) ?>" data-vertical="<?= $rihana_e($rihana['vertical']) ?>" data-state="closed">
  <div class="rihana-bubble" role="status">
    <button type="button" class="rihana-dismiss" aria-label="Dismiss greeting">&times;</button>
    <p class="rihana-hi"><?= $rihana_e($rihana['greeting_title']) ?> <span class="rihana-wave" aria-hidden="true">👋</span></p>
    <p class="rihana-ask"><?= $rihana_e($rihana['greeting']) ?></p>
  </div>

  <button type="button" class="rihana-toggle" aria-label="<?= $rihana_e($rihana['label']) ?>" aria-expanded="false">
    <svg class="rihana-bot" viewBox="0 0 220 220" aria-hidden="true" focusable="false">
      <defs>
        <radialGradient id="rihana-head" cx=".34" cy=".2" r=".95">
          <stop offset="0" stop-color="#FFFFFF"/><stop offset=".55" stop-color="#F2F6FF"/><stop offset="1" stop-color="#D7E2FB"/>
        </radialGradient>
        <linearGradient id="rihana-band" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#FFFFFF"/><stop offset="1" stop-color="#DCE6FF"/>
        </linearGradient>
        <linearGradient id="rihana-cup" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#FFFFFF"/><stop offset="1" stop-color="#D6E0FA"/>
        </linearGradient>
        <linearGradient id="rihana-visor" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#0C2A78"/><stop offset=".55" stop-color="#081F5C"/><stop offset="1" stop-color="#041033"/>
        </linearGradient>
        <linearGradient id="rihana-accent-grad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stop-color="#2563FF"/><stop offset="1" stop-color="#FF8A00"/>
        </linearGradient>
        <linearGradient id="rihana-gloss" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".42"/><stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </linearGradient>
        <radialGradient id="rihana-ground">
          <stop offset="0" stop-color="#2563FF" stop-opacity=".42"/><stop offset=".6" stop-color="#FF8A00" stop-opacity=".18"/><stop offset="1" stop-color="#2563FF" stop-opacity="0"/>
        </radialGradient>
        <filter id="rihana-glow" x="-60%" y="-60%" width="220%" height="220%">
          <feGaussianBlur stdDeviation="3.2" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
      </defs>

      <ellipse class="rihana-ground" cx="112" cy="196" rx="52" ry="9" fill="url(#rihana-ground)"/>

      <g class="rihana-float">
        <g class="rihana-head">
          <path d="M46 100C42 22 178 22 174 100" fill="none" stroke="#CBD9FA" stroke-width="11" stroke-linecap="round"/>
          <path d="M46 100C42 22 178 22 174 100" fill="none" stroke="url(#rihana-band)" stroke-width="8.5" stroke-linecap="round"/>

          <ellipse cx="110" cy="114" rx="68" ry="58" fill="url(#rihana-head)"/>
          <path d="M62 84C76 62 108 56 132 62" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".8"/>

          <ellipse cx="45" cy="116" rx="16" ry="28" fill="url(#rihana-cup)" stroke="#D9E4FC" stroke-width="1"/>
          <ellipse cx="175" cy="116" rx="16" ry="28" fill="url(#rihana-cup)" stroke="#D9E4FC" stroke-width="1"/>
          <path d="M58 94C63 108 63 126 58 140" fill="none" stroke="#081F5C" stroke-width="7.5" stroke-linecap="round"/>
          <path d="M162 94C157 108 157 126 162 140" fill="none" stroke="#081F5C" stroke-width="7.5" stroke-linecap="round"/>
          <path d="M168.5 98C172 110 172 124 168.5 136" fill="none" stroke="url(#rihana-accent-grad)" stroke-width="3.8" stroke-linecap="round"/>

          <rect x="62" y="82" width="96" height="66" rx="33" fill="url(#rihana-visor)"/>
          <path d="M76 93C96 84 124 84 144 93" fill="none" stroke="url(#rihana-gloss)" stroke-width="2.6" stroke-linecap="round"/>

          <g class="rihana-face">
            <g class="rihana-eye"><ellipse cx="91" cy="112" rx="8.8" ry="10.4" fill="#EFF6FF" filter="url(#rihana-glow)"/><circle class="rihana-pupil" cx="93.2" cy="111.6" r="6.2" fill="#06143D"/></g>
            <g class="rihana-eye"><ellipse cx="129" cy="112" rx="8.8" ry="10.4" fill="#EFF6FF" filter="url(#rihana-glow)"/><circle class="rihana-pupil" cx="131.2" cy="111.6" r="6.2" fill="#06143D"/></g>
            <path class="rihana-smile" d="M100 128Q110 137 120 128" fill="none" stroke="#FF8A00" stroke-width="3.4" stroke-linecap="round" filter="url(#rihana-glow)"/>
          </g>

          <path d="M172 140C172 166 150 171 128 165" fill="none" stroke="#081F5C" stroke-width="5" stroke-linecap="round"/>
          <rect x="112" y="158" width="23" height="12" rx="6" fill="#081F5C" transform="rotate(-10 123 164)"/>
          <path d="M118 161.5h10" stroke="#FF8A00" stroke-opacity=".85" stroke-width="1.8" stroke-linecap="round" transform="rotate(-10 123 164)"/>
        </g>

        <g class="rihana-sparks" fill="none" stroke="url(#rihana-accent-grad)" stroke-width="5" stroke-linecap="round">
          <path class="rihana-spark s1" d="M188 52L194 41"/>
          <path class="rihana-spark s2" d="M197 62L208 56"/>
        </g>
      </g>
    </svg>
    <span class="rihana-xbtn" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round"><path d="M5 5l14 14M19 5L5 19"/></svg>
    </span>
  </button>
</div>

<script>
(function () {
  var root = document.getElementById('rihana-chat');
  if (!root) return;
  var html = document.documentElement;
  var bot = root.querySelector('.rihana-bot');
  var toggle = root.querySelector('.rihana-toggle');
  var bubble = root.querySelector('.rihana-bubble');
  var dismissBtn = root.querySelector('.rihana-dismiss');
  var DELAY = <?= (int) $rihana['greet_delay_ms'] ?>;
  var HIDE = <?= (int) $rihana['greet_hide_ms'] ?>;
  var REPEAT = <?= (int) $rihana['greet_repeat_ms'] ?>;
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function resolveTheme() {
    if (root.getAttribute('data-theme-src') === 'fixed') return;
    var v = (html.getAttribute('data-theme') || '').toLowerCase();
    if (v === 'dark' || v === 'light') root.setAttribute('data-theme', v);
  }
  if (root.getAttribute('data-theme') !== 'auto') root.setAttribute('data-theme-src', 'fixed');
  resolveTheme();

  function clamp(x, a, b) { return x < a ? a : x > b ? b : x; }
  var state = { open: false, hover: false, alive: true };

  /* ---------- gaze: look left and right, follow cursor ---------- */
  var gx = 0, gy = 0, lastPtr = 0, scanT, blinkT, greetT, hideT, repeatT, raf = 0;
  function setGaze(x, y) {
    gx = x; gy = y;
    bot.style.setProperty('--gx', x.toFixed(2));
    bot.style.setProperty('--gy', y.toFixed(2));
  }
  var STOPS = [-1, .85, -.55, 1, 0, -.8, .5, 0];
  function scan() {
    if (state.alive && !state.open && !state.hover && Date.now() - lastPtr > 2500) {
      var n = STOPS[Math.floor(Math.random() * STOPS.length)];
      if (Math.abs(n - gx) < .3) n = gx > 0 ? -.9 : .9;
      setGaze(n, (Math.random() - .5) * .7);
    }
    scanT = setTimeout(scan, 1000 + Math.random() * 1700);
  }
  function blink() {
    if (state.alive && !state.open) {
      bot.classList.add('is-blink');
      setTimeout(function () {
        bot.classList.remove('is-blink');
        if (Math.random() < .25) {
          setTimeout(function () {
            bot.classList.add('is-blink');
            setTimeout(function () { bot.classList.remove('is-blink'); }, 110);
          }, 150);
        }
      }, 120);
    }
    blinkT = setTimeout(blink, 2200 + Math.random() * 3200);
  }
  window.addEventListener('pointermove', function (e) {
    if (e.pointerType === 'touch' || reduced || state.open || raf) return;
    raf = requestAnimationFrame(function () {
      raf = 0;
      var r = toggle.getBoundingClientRect();
      var dx = (e.clientX - (r.left + r.width / 2)) / (window.innerWidth * .4);
      var dy = (e.clientY - (r.top + r.height / 2)) / (window.innerHeight * .5);
      setGaze(clamp(dx, -1, 1), clamp(dy, -1, 1) * .7);
      lastPtr = Date.now();
    });
  }, { passive: true });
  toggle.addEventListener('pointerenter', function () { state.hover = true; setGaze(0, .1); });
  toggle.addEventListener('pointerleave', function () { state.hover = false; });
  document.addEventListener('visibilitychange', function () { state.alive = !document.hidden; });

  /* ---------- greeting bubble ---------- */
  var dismissed = false;
  function showBubble() {
    if (state.open || dismissed) return;
    clearTimeout(repeatT);
    bubble.classList.add('is-on');
    bot.classList.add('is-happy');
    setTimeout(function () { bot.classList.remove('is-happy'); }, 1700);
    if (HIDE > 0) {
      clearTimeout(hideT);
      hideT = setTimeout(function () {
        hideBubble();
        if (REPEAT > 0 && !state.open && !dismissed) {
          repeatT = setTimeout(showBubble, REPEAT);
        }
      }, HIDE);
    }
  }
  function hideBubble() { clearTimeout(hideT); clearTimeout(repeatT); bubble.classList.remove('is-on'); }
  dismissBtn.addEventListener('click', function (e) {
    e.stopPropagation(); dismissed = true; clearTimeout(greetT); hideBubble();
  });
  bubble.addEventListener('click', function () { setOpen(true); });

  /* ---------- open / close ---------- */
  function setOpen(v) {
    v = !!v;
    if (state.open === v) return;
    state.open = v;
    root.setAttribute('data-state', v ? 'open' : 'closed');
    toggle.setAttribute('aria-expanded', v ? 'true' : 'false');
    if (v) { hideBubble(); dismissed = true; setGaze(0, 0); }
    try { window.dispatchEvent(new CustomEvent('rihana:toggle', { detail: { open: v } })); } catch (e) {}
  }
  toggle.addEventListener('click', function () { setOpen(!state.open); });
  document.addEventListener('click', function (e) {
    var t = e.target && e.target.closest ? e.target.closest('[data-rihana-open],[data-rihana-launch]') : null;
    if (!t) return;
    e.preventDefault();
    var prompt = t.getAttribute('data-rihana-launch');
    setOpen(true);
    if (prompt && window.RihanaAI && typeof window.RihanaAI.ask === 'function') {
      setTimeout(function () { window.RihanaAI.ask(prompt); }, 280);
    }
  });
  window.RihanaChat = {
    open: function () { setOpen(true); },
    close: function () { setOpen(false); },
    toggle: function () { setOpen(!state.open); },
    greet: function () { dismissed = false; showBubble(); },
    setTheme: function (m) { root.setAttribute('data-theme-src', 'fixed'); root.setAttribute('data-theme', m); }
  };

  /* ---------- start ---------- */
  root.classList.add('is-ready');
  if (!reduced) { scanT = setTimeout(scan, 900); blinkT = setTimeout(blink, 1500); }
  greetT = setTimeout(showBubble, reduced ? 600 : DELAY);
})();
</script>
