/* Rihana customer assistant.
   Rule-based answers drawn from the catalogue and Help Centre content. No AI model is called from the browser,
   no account data is read and nothing is purchased. Number sequences are masked before storage. */
(function () {
  'use strict';
  var NV = window.NV, $ = NV.$, $$ = NV.$$, esc = NV.esc;
  var panel = $('#rihana'), launcher = $('[data-rihana-open]');
  if (!panel || !launcher) return;
  var msgs = panel.querySelector('.r-msgs'), input = panel.querySelector('.r-input input'), form = panel.querySelector('.r-input');
  var KEY = 'nv_rihana_history';
  var history = [];
  try { history = JSON.parse(sessionStorage.getItem(KEY) || '[]'); } catch (e) { history = []; }

  function mask(t) { return String(t).replace(/\d{5,}/g, function (m) { return m.slice(0, 2) + '*'.repeat(Math.max(0, m.length - 4)) + m.slice(-2); }); }
  function persist() { try { sessionStorage.setItem(KEY, JSON.stringify(history.slice(-40))); } catch (e) {} }
  function add(role, html, store) {
    var d = document.createElement('div'); d.className = 'r-msg ' + role; d.innerHTML = html; msgs.appendChild(d); msgs.scrollTop = msgs.scrollHeight;
    if (store !== false) { history.push({ r: role, h: html }); persist(); }
    return d;
  }
  function typing(cb, ms) {
    var t = add('bot', '<span class="r-typing" aria-label="Rihana is typing"><span></span><span></span><span></span></span>', false);
    setTimeout(function () { t.remove(); cb(); }, ms || 650);
  }
  function link(path, label) { return '<a href="' + NV.url(path) + '">' + esc(label) + '</a>'; }
  function productCards(list) {
    return list.slice(0, 3).map(function (it) { return '<a class="r-product" href="' + esc(it.u) + '"><span class="ac-icon" style="background:' + esc(it.bg) + '"><i class="ri-' + esc(it.i) + '"></i></span><span><strong>' + esc(it.t) + '</strong><br><span class="xs muted">' + esc(it.d) + (it.pr ? ' · from ' + NV.money(it.pr) : '') + '</span></span></a>'; }).join('');
  }
  var ctx = document.body.getAttribute('data-rihana-context') || document.title.split('|')[0].trim();

  function reply(text) {
    var q = text.toLowerCase();
    var r;
    if (/\b(human|agent|person|representative|someone real|talk to staff|support team)\b/.test(q)) return handover();
    if (/are you (a )?(human|real|bot|robot|ai)/.test(q)) r = 'I am Rihana, NESVRA\'s digital assistant, not a person. I can help you find products and answers, and I can pass you to a member of the support team whenever you like.';
    else if (/(balance|wallet|how much (money|do i have))/.test(q)) r = 'I can\'t see account balances from this chat, and I would never guess one. Sign in and open ' + link('/app/wallet', 'your wallet') + ' to see your balance. Wallet features depend on your country and verification level.';
    else if (/(order|track|where is|status|delivered|not received)/.test(q)) r = 'To check an order I need you signed in, so I only share details with the account owner. You can also use ' + link('/track-order', 'Track an order') + ' with your order reference. If a code has not arrived after 30 minutes, I can connect you with support.';
    else if (/(refund|money back|charged twice|cancel)/.test(q)) r = 'I\'m sorry about that. Refunds depend on whether the product was delivered or redeemed. You can read the ' + link('/legal/refunds', 'refund policy') + ' or ' + link('/support/new', 'open a support request') + '. For a payment problem I recommend speaking to a person. Type "human" and I\'ll hand you over.';
    else if (/(hello|hi|hey|good (morning|afternoon|evening))\b/.test(q)) r = 'Hello! What can I help you find today? You can ask about gift cards, airtime, mobile data, eSIM plans, games or software.';
    else if (/(fraud|scam|hacked|stolen|suspicious)/.test(q)) return handover('This sounds like a security concern, so I\'m bringing in a person straight away. Never share your password, PIN or one-time codes with anyone, including me.');
    else if (/(price|cost|how much)/.test(q) && !NV.searchItems(text, 1).length) r = 'Prices depend on the product, country and currency. Tell me what you want to buy, for example "eSIM for France" or "gift card for gaming", and I\'ll show you current prices.';
    if (r) return typing(function () { add('bot', r); });

    NV.loadIndex().then(function () {
      var res = NV.searchItems(text, 5).filter(function (x) { return x.g !== 'Pages' && x.g !== 'Articles'; });
      var pages = NV.searchItems(text, 6).filter(function (x) { return x.g === 'Pages' || x.g === 'Articles' || x.g === 'Help'; });
      typing(function () {
        if (res.length) add('bot', 'Here is what I found. You will always see the full price, in your currency, before you pay.' + productCards(res));
        else if (pages.length) add('bot', 'This page might help: ' + pages.slice(0, 2).map(function (p) { return '<a href="' + esc(p.u) + '">' + esc(p.t) + '</a>'; }).join(' or ') + '.');
        else add('bot', 'I\'m not sure about that one, and I don\'t want to guess. You can browse the ' + link('/help', 'Help Centre') + ', or type "human" to talk to the support team.');
      });
    });
  }
  function handover(lead) {
    typing(function () {
      add('bot', (lead ? esc(lead) + ' ' : '') + 'I can pass this conversation to the support team. They will see our chat so you don\'t have to repeat yourself.<form class="mt-8" data-handover><label class="small bold" for="r-ho-email">Email for the reply</label><input id="r-ho-email" class="input mt-8" type="email" required placeholder="you@example.com"><label class="small bold mt-8" style="display:block" for="r-ho-topic">Topic</label><select id="r-ho-topic" class="select mt-8"><option>Order or delivery</option><option>Payment or refund</option><option>Account or security</option><option>Something else</option></select><button class="btn btn-primary btn-sm mt-8" type="submit">Request a person</button></form>');
    });
  }
  msgs.addEventListener('submit', function (e) {
    var f = e.target.closest('[data-handover]'); if (!f) return;
    e.preventDefault();
    var em = f.querySelector('input');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em.value)) { em.focus(); NV.toast('Enter a valid email address.', 'warning'); return; }
    var topic = f.querySelector('select').value;
    f.outerHTML = '<p class="small mt-8"><strong>Connecting you to the support team...</strong></p>';
    NV.api.call('rihana.handover', { topic: topic, email: em.value, transcript: history.slice(-20) }).then(function (r) {
      if (r.ok) { add('sys', 'Handover requested: ' + esc(topic) + '. A member of the support team will join this chat.'); return; }
      add('sys', 'Live support is not available right now.');
      typing(function () { add('bot', 'I couldn\'t reach a person just now, and nothing has been sent. You can ' + link('/support/new', 'submit a support request') + ' and keep your answers on this device, or browse the ' + link('/help', 'Help Centre') + '.'); }, 700);
    });
  });
  function welcome() {
    if (history.length) { history.forEach(function (m) { add(m.r, m.h, false); }); return; }
    add('sys', 'Rihana answers from the NESVRA catalogue and Help Centre. Ask for a person at any time.');
    add('bot', 'Hi, I\'m Rihana from NESVRA. I can help you find gift cards, recharge a phone, pick an eSIM for your trip or find an answer in the Help Centre.' + (ctx ? '<br><span class="xs muted">You are on: ' + esc(ctx) + '</span>' : ''));
  }
  var opened = false;
  function open() { panel.classList.add('is-open'); launcher.setAttribute('aria-expanded', 'true'); launcher.hidden = true; if (!opened) { welcome(); opened = true; } setTimeout(function () { input.focus(); }, 50); }
  function close() { panel.classList.remove('is-open'); launcher.setAttribute('aria-expanded', 'false'); launcher.hidden = false; launcher.focus(); }
  launcher.addEventListener('click', open);
  $$('[data-rihana-launch]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); open(); var p = b.getAttribute('data-rihana-launch'); if (p) { input.value = p; form.dispatchEvent(new Event('submit', { cancelable: true })); } }); });
  panel.querySelector('[data-rihana-close]').addEventListener('click', close);
  panel.querySelector('[data-rihana-end]').addEventListener('click', function () {
    add('sys', 'Conversation ended.');
    add('bot', 'Thanks for chatting. How did I do?<div class="r-rating mt-8"><button type="button" data-rate="up" aria-label="Helpful"><i class="ri-thumb-up-line"></i> Helpful</button><button type="button" data-rate="down" aria-label="Not helpful"><i class="ri-thumb-down-line"></i> Not helpful</button></div>');
  });
  panel.querySelector('[data-rihana-clear]').addEventListener('click', function () { history = []; persist(); msgs.innerHTML = ''; welcome(); });
  msgs.addEventListener('click', function (e) { var r = e.target.closest('[data-rate]'); if (r) { r.parentNode.innerHTML = '<span class="small">Thank you for your feedback.</span>'; NV.store.set('nv_rihana_feedback', { v: r.getAttribute('data-rate'), at: new Date().toISOString() }); } });
  $$('[data-rq]', panel).forEach(function (b) { b.addEventListener('click', function () { input.value = b.getAttribute('data-rq'); form.dispatchEvent(new Event('submit', { cancelable: true })); }); });
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var v = input.value.trim(); if (!v) return;
    add('me', esc(mask(v))); input.value = '';
    reply(v);
  });
})();
