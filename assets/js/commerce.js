/* NESVRA commerce: cart, wishlist, product forms, recharge, eSIM, travel, bills, checkout.
   All operations are local to this browser. No payment, booking, recharge or delivery is performed. */
(function () {
  'use strict';
  var NV = window.NV, C = NV.config || {}, $ = NV.$, $$ = NV.$$, esc = NV.esc;
  var CART = 'nv_cart', SAVED = 'nv_saved', WISH = 'nv_wish', RECENT = 'nv_recent', ORDERS = 'nv_orders';

  /* ---------- Cart model ---------- */
  NV.cart = {
    items: function () { return NV.store.get(CART, []); },
    saved: function () { return NV.store.get(SAVED, []); },
    save: function (items) { NV.store.set(CART, items); NV.cart.badge(); },
    add: function (item) {
      var items = NV.cart.items();
      item.key = item.key || (item.slug + '|' + (item.unit) + '|' + JSON.stringify(item.meta || {}));
      var ex = items.filter(function (i) { return i.key === item.key; })[0];
      if (ex && item.qtyAllowed !== false) ex.qty = Math.min((ex.qty || 1) + (item.qty || 1), ex.maxQty || 10);
      else items.push(Object.assign({ qty: 1, maxQty: 10, qtyAllowed: true }, item));
      NV.cart.save(items);
      NV.toast('<strong>' + esc(item.name) + '</strong> added to your cart. <a href="' + NV.url('/cart') + '" style="color:#A6E3BD">View cart</a>', 'success');
    },
    remove: function (key) { NV.cart.save(NV.cart.items().filter(function (i) { return i.key !== key; })); },
    count: function () { return NV.cart.items().reduce(function (s, i) { return s + (i.qty || 1); }, 0); },
    badge: function () {
      var n = NV.cart.count();
      $$('[data-cart-count]').forEach(function (b) { b.textContent = n; b.hidden = n === 0; });
      var w = NV.store.get(WISH, []).length;
      $$('[data-wish-count]').forEach(function (b) { b.textContent = w; b.hidden = w === 0; });
    },
    totals: function (items) {
      items = items || NV.cart.items();
      var sub = 0, fee = 0;
      items.forEach(function (i) {
        var line = i.unit * (i.qty || 1); sub += line;
        if (i.feeRate != null) fee += line * i.feeRate + (i.feeFlat || 0) * (i.qty || 1);
      });
      var promo = NV.store.get('nv_promo', null), disc = 0;
      if (promo === 'WELCOME10') disc = Math.min(sub * 0.10, 10);
      if (promo === 'NESVRA5' && sub >= 50) disc = 5;
      var reward = NV.store.get('nv_use_reward', false) && sub > 0 ? Math.min(2, sub) : 0;
      fee = Math.round(fee * 100) / 100;
      var total = Math.max(0, sub + fee - disc - reward);
      return { sub: sub, fee: fee, disc: disc, promo: promo, reward: reward, tax: 0, total: total };
    }
  };
  NV.cart.badge();

  /* ---------- Wishlist and recently viewed ---------- */
  function syncWish() {
    var w = NV.store.get(WISH, []);
    $$('[data-wish]').forEach(function (b) { var on = w.indexOf(b.getAttribute('data-wish')) !== -1; b.setAttribute('aria-pressed', on ? 'true' : 'false'); b.setAttribute('aria-label', (on ? 'Remove from' : 'Add to') + ' wishlist'); });
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-wish]'); if (!b) return;
    e.preventDefault();
    var s = b.getAttribute('data-wish'), w = NV.store.get(WISH, []), i = w.indexOf(s);
    if (i === -1) { w.unshift(s); NV.toast('Saved to your wishlist on this device.', 'success', 2200); } else { w.splice(i, 1); NV.toast('Removed from your wishlist.', 'info', 2200); }
    NV.store.set(WISH, w); syncWish(); NV.cart.badge();
    if (document.querySelector('[data-wishlist-root]')) renderSlugList('[data-wishlist-root]', w, 'Your wishlist is empty', 'Tap the heart on any product to save it here.');
  });
  syncWish();
  var viewed = document.body.getAttribute('data-viewed');
  if (viewed) { var r = NV.store.get(RECENT, []).filter(function (x) { return x !== viewed; }); r.unshift(viewed); NV.store.set(RECENT, r.slice(0, 16)); }

  // Render a product list by slug using the search index
  function renderSlugList(sel, slugs, emptyTitle, emptyText) {
    var root = document.querySelector(sel); if (!root) return;
    NV.loadIndex().then(function (idx) {
      var map = {}; idx.items.forEach(function (it) { if (it.s) map[it.s] = it; });
      var list = slugs.map(function (s) { return map[s]; }).filter(Boolean);
      if (!list.length) { root.innerHTML = '<div class="card empty-state" style="grid-column:1/-1"><div class="icon-bubble ib-pink"><i class="ri-heart-3-line"></i></div><h3>' + esc(emptyTitle) + '</h3><p>' + esc(emptyText) + '</p><a class="btn btn-primary" href="' + NV.url('/marketplace') + '">Explore the marketplace</a></div>'; return; }
      root.innerHTML = list.map(function (it) {
        return '<article class="p-card"><a href="' + esc(it.u) + '" class="p-art" style="background:' + esc(it.bg) + '"><div class="p-art-row"><span class="p-brand">' + esc(it.b || it.t) + '</span></div><div class="p-art-row"><span class="p-chip"></span><i class="ri-' + esc(it.i) + ' p-art-icon"></i></div></a>' +
          '<button class="p-fav" data-wish="' + esc(it.s) + '" aria-pressed="true" aria-label="Remove from wishlist"><i class="ri-heart-3-line"></i></button>' +
          '<div class="p-body"><h3><a href="' + esc(it.u) + '">' + esc(it.t) + '</a></h3><div class="p-meta">' + esc(it.d) + '</div><div class="p-price"><span class="small muted">From</span><strong>' + NV.money(it.pr) + '</strong></div></div></article>';
      }).join('');
      syncWish();
    });
  }
  if ($('[data-wishlist-root]')) renderSlugList('[data-wishlist-root]', NV.store.get(WISH, []), 'Your wishlist is empty', 'Tap the heart on any product to save it here.');
  if ($('[data-recent-root]')) renderSlugList('[data-recent-root]', NV.store.get(RECENT, []), 'Nothing viewed yet', 'Products you open will appear here on this device.');

  /* ---------- Product page purchase form ---------- */
  $$('[data-product-form]').forEach(function (form) {
    var p = JSON.parse(form.getAttribute('data-product-form'));
    var priceEl = form.querySelector('[data-unit-price]'), qtyEl = form.querySelector('[name="qty"]');
    var customEl = form.querySelector('[name="custom_value"]');
    function value() {
      var chosen = form.querySelector('[data-denom][aria-pressed="true"]');
      if (customEl && customEl.value) return +customEl.value;
      return chosen ? +chosen.getAttribute('data-denom') : 0;
    }
    function unit() { return Math.round(value() * (1 - (p.discount || 0) / 100) * 100) / 100; }
    function upd() {
      var u = unit(), q = qtyEl ? Math.max(1, +qtyEl.value || 1) : 1;
      if (priceEl) priceEl.textContent = u ? NV.money(u * q) : 'Choose a value';
      var face = form.querySelector('[data-face-value]'); if (face) face.textContent = value() ? NV.money(value()) + ' face value' : '';
    }
    form.addEventListener('nv:chip', function () { if (customEl) customEl.value = ''; upd(); });
    form.addEventListener('input', upd);
    var del = form.querySelector('[name="delivery"]');
    function delUpd() { var g = form.querySelector('[data-gift-fields]'); if (g && del) g.hidden = del.value !== 'gift'; }
    if (del) { del.addEventListener('change', delUpd); delUpd(); }
    upd();
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!value()) { NV.toast('Choose a value first.', 'warning'); return; }
      if (customEl && customEl.value) { var v = +customEl.value; if (v < +customEl.min || v > +customEl.max) { NV.toast('Enter a value between ' + NV.money(+customEl.min) + ' and ' + NV.money(+customEl.max) + '.', 'warning'); return; } }
      if (!NV.validateScope(form)) return;
      var meta = { value: value() };
      if (del) { meta.delivery = del.value; if (del.value === 'gift') { meta.recipient_name = form.recipient_name.value; meta.recipient_email = form.recipient_email.value; meta.message = form.message ? form.message.value : ''; } }
      var item = { slug: p.slug, name: p.name, division: p.division, type: 'product', unit: unit(), qty: qtyEl ? Math.max(1, +qtyEl.value || 1) : 1, meta: meta, colors: p.colors, icon: p.icon, url: p.url, feeRate: 0, source: p.source };
      NV.cart.add(item);
      if (e.submitter && e.submitter.hasAttribute('data-buy-now')) location.href = NV.url('/checkout');
    });
  });

  /* ---------- Quick add buttons ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-add-cart]'); if (!b) return;
    e.preventDefault();
    if (b.hasAttribute('data-needs-check')) { var chk = document.getElementById(b.getAttribute('data-needs-check')); if (chk && !chk.checked) { chk.focus(); NV.toast('Please confirm your phone supports eSIM first. Use the compatibility checker if unsure.', 'warning'); return; } }
    var item = JSON.parse(b.getAttribute('data-add-cart'));
    NV.cart.add(item);
    if (b.hasAttribute('data-go-checkout')) location.href = NV.url('/checkout');
  });

  /* ---------- Listing grid filters ---------- */
  $$('[data-grid]').forEach(function (root) {
    var grid = root.querySelector('[data-grid-items]'), cards = $$('[data-card]', grid), per = +(root.getAttribute('data-per') || 12), page = 1;
    var countEl = root.querySelector('[data-grid-count]'), pager = root.querySelector('[data-grid-pager]'), empty = root.querySelector('[data-grid-empty]');
    var params = new URLSearchParams(location.search);
    $$('[data-f]', root).forEach(function (f) { var v = params.get(f.name); if (v != null) { if (f.type === 'checkbox') f.checked = v.split(',').indexOf(f.value) !== -1; else f.value = v; } });
    function vals(name) { return $$('[data-f][name="' + name + '"]:checked', root).map(function (x) { return x.value; }); }
    function apply() {
      var subs = vals('sub'), brands = vals('brand'), cats = vals('cat');
      var country = (root.querySelector('[data-f][name="country"]') || {}).value || '';
      var min = +((root.querySelector('[data-f][name="min"]') || {}).value || 0), max = +((root.querySelector('[data-f][name="max"]') || {}).value || 0);
      var q = NV.$('[data-f][name="q"]', root); q = q ? q.value.toLowerCase().trim() : '';
      var onlyAvail = (root.querySelector('[data-f][name="avail"]') || {}).checked;
      var sort = (root.querySelector('[data-f][name="sort"]') || {}).value || 'popular';
      var mk = C.market || 'GLOBAL';
      var shown = cards.filter(function (c) {
        var d = c.dataset, cs = (d.countries || '*').split(',');
        if (subs.length && subs.indexOf(d.sub) === -1) return false;
        if (cats.length && cats.indexOf(d.cat) === -1) return false;
        if (brands.length && brands.indexOf(d.brand) === -1) return false;
        if (country && cs[0] !== '*' && cs.indexOf(country) === -1) return false;
        if (min && +d.price < min) return false;
        if (max && +d.price > max) return false;
        if (q && d.name.toLowerCase().indexOf(q) === -1) return false;
        if (onlyAvail && mk !== 'GLOBAL' && cs[0] !== '*' && cs.indexOf(mk) === -1) return false;
        return true;
      });
      shown.sort(function (a, b) {
        if (sort === 'price-asc') return a.dataset.price - b.dataset.price;
        if (sort === 'price-desc') return b.dataset.price - a.dataset.price;
        if (sort === 'newest') return b.dataset.created.localeCompare(a.dataset.created);
        if (sort === 'name') return a.dataset.name.localeCompare(b.dataset.name);
        return b.dataset.pop - a.dataset.pop;
      });
      var pages = Math.max(1, Math.ceil(shown.length / per)); if (page > pages) page = pages;
      cards.forEach(function (c) { c.hidden = true; });
      shown.forEach(function (c, i) { grid.appendChild(c); c.hidden = !(i >= (page - 1) * per && i < page * per); });
      if (countEl) countEl.textContent = shown.length;
      if (empty) empty.hidden = shown.length !== 0;
      if (pager) {
        var h = '';
        if (pages > 1) { h += '<button type="button" data-pg="' + (page - 1) + '"' + (page === 1 ? ' disabled' : '') + ' aria-label="Previous page"><i class="ri-arrow-left-s-line"></i></button>'; for (var i = 1; i <= pages; i++) h += '<button type="button" data-pg="' + i + '"' + (i === page ? ' aria-current="page"' : '') + '>' + i + '</button>'; h += '<button type="button" data-pg="' + (page + 1) + '"' + (page === pages ? ' disabled' : '') + ' aria-label="Next page"><i class="ri-arrow-right-s-line"></i></button>'; }
        pager.innerHTML = h;
      }
      // keep URL shareable
      var qs = new URLSearchParams();
      ['sub', 'brand', 'cat'].forEach(function (n) { var v = vals(n); if (v.length) qs.set(n, v.join(',')); });
      if (country) qs.set('country', country); if (min) qs.set('min', min); if (max) qs.set('max', max); if (sort !== 'popular') qs.set('sort', sort); if (q) qs.set('q', q);
      var keep = params.get('route'); if (keep) qs.set('route', keep);
      history.replaceState(null, '', location.pathname + (qs.toString() ? '?' + qs.toString() : ''));
    }
    root.addEventListener('change', function (e) { if (e.target.matches('[data-f]')) { page = 1; apply(); } });
    root.addEventListener('input', NV.debounce(function (e) { if (e.target.matches('input[data-f]')) { page = 1; apply(); } }, 200));
    root.addEventListener('click', function (e) {
      var pg = e.target.closest('[data-pg]'); if (pg) { page = +pg.getAttribute('data-pg'); apply(); grid.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      if (e.target.closest('[data-grid-clear]')) { $$('[data-f]', root).forEach(function (f) { if (f.type === 'checkbox') f.checked = false; else if (f.name !== 'sort') f.value = ''; }); page = 1; apply(); }
      if (e.target.closest('[data-filter-toggle]')) { var fp = root.querySelector('.filter-panel'); fp.classList.toggle('is-open'); }
    });
    apply();
  });

  /* ---------- Airtime and data recharge ---------- */
  $$('[data-recharge]').forEach(function (root) {
    var cfg = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
    var mode = root.getAttribute('data-recharge');
    var f = function (n) { return root.querySelector('[name="' + n + '"]'); };
    var country = f('country'), phone = f('phone'), opSel = f('operator'), custom = f('custom_amount');
    var out = function (k) { return root.querySelector('[data-out="' + k + '"]'); };
    var state = { op: '', amount: 0, bundle: null };
    function cdata() { return cfg.countries[country.value] || null; }
    function fillOps() {
      var c = cdata(), ops = (cfg.operators[country.value] || []);
      opSel.innerHTML = '<option value="">Detect automatically</option>' + ops.map(function (o) { return '<option>' + esc(o[0]) + '</option>'; }).join('');
      if (out('dial')) out('dial').textContent = c ? c.dial : '+';
      if (out('cur')) out('cur').textContent = c ? c.currency : '';
      renderBundles();
    }
    function detect() {
      var c = cdata(); if (!c) return '';
      var digits = phone.value.replace(/\D/g, '').replace(/^0/, '');
      var ops = cfg.operators[country.value] || [], found = '';
      ops.forEach(function (o) { o[1].forEach(function (pre) { if (!found && digits.indexOf(pre) === 0) found = o[0]; }); });
      return found;
    }
    function phoneValid() { var c = cdata(); if (!c) return false; var d = phone.value.replace(/\D/g, '').replace(/^0/, ''); return d.length === c.len; }
    function renderBundles() {
      var box = root.querySelector('[data-bundles]'); if (!box) return;
      var ops = cfg.operators[country.value] || [], op = opSel.value || detect() || (ops[0] ? ops[0][0] : '');
      var tones = ['tone-mint', 'tone-sky', 'tone-lilac', 'tone-pink', 'tone-sun', 'tone-mint'];
      box.innerHTML = cfg.bundles.map(function (b, i) {
        return '<button type="button" class="plan-card ' + tones[i % tones.length] + '" style="text-align:start;cursor:pointer" data-bundle="' + i + '" aria-pressed="false"><div class="plan-top"><span class="plan-name"><span class="plan-ico"><i class="ri-wifi-line"></i></span>' + esc(b[0]) + '</span><i class="ri-arrow-right-up-line"></i></div><div class="flex justify-between items-end"><div><div class="plan-alloc">' + b[1] + ' GB</div><div class="plan-val">' + b[2] + (b[2] === 1 ? ' day' : ' days') + ' · ' + esc(op || 'Select operator') + '</div></div><div class="plan-price">' + NV.money(b[3]) + '</div></div></button>';
      }).join('');
    }
    function summary() {
      var c = cdata(), detected = detect(), op = opSel.value || detected;
      state.op = op;
      var st = out('detect');
      if (st) {
        if (!phone.value) st.innerHTML = '<span class="muted">Enter a number to detect the network.</span>';
        else if (!phoneValid()) st.innerHTML = '<span class="badge badge-warning">Check the number</span> <span class="small muted">' + (c ? c.name + ' numbers have ' + c.len + ' digits after the country code.' : '') + '</span>';
        else st.innerHTML = detected ? '<span class="badge badge-success">Network detected</span> <strong>' + esc(detected) + '</strong> <span class="small muted">(check the network before paying)</span>' : '<span class="badge badge-info">Not detected</span> <span class="small muted">Choose the network manually.</span>';
      }
      var amt = mode === 'data' ? (state.bundle ? state.bundle[3] : 0) : (custom && custom.value ? +custom.value : state.amount);
      var fee = amt ? Math.round((amt * 0.015 + 0.25) * 100) / 100 : 0;
      var cur = c ? (C.currencies[c.currency] ? c.currency : 'USD') : 'USD';
      if (out('amount')) out('amount').textContent = amt ? NV.money(amt) : '-';
      if (out('local')) out('local').textContent = amt && mode !== 'data' ? NV.money(amt, cur) + ' (indicative)' : (state.bundle ? state.bundle[1] + ' GB for ' + state.bundle[2] + ' days' : '-');
      if (out('fee')) out('fee').textContent = amt ? NV.money(fee) : '-';
      if (out('total')) out('total').textContent = amt ? NV.money(amt + fee) : '-';
      if (out('rate')) out('rate').textContent = '1 USD = ' + ((C.currencies[cur] || { rate: 1 }).rate) + ' ' + cur + ' (indicative rate)';
      return { amt: amt, fee: fee, op: op, c: c };
    }
    country.addEventListener('change', function () { fillOps(); summary(); });
    phone.addEventListener('input', function () { phone.value = phone.value.replace(/[^\d\s]/g, ''); summary(); renderBundles(); });
    opSel.addEventListener('change', function () { summary(); renderBundles(); });
    if (custom) custom.addEventListener('input', function () { $$('[data-amt]', root).forEach(function (b) { b.setAttribute('aria-pressed', 'false'); }); summary(); });
    root.addEventListener('click', function (e) {
      var a = e.target.closest('[data-amt]');
      if (a) { e.preventDefault(); $$('[data-amt]', root).forEach(function (b) { b.setAttribute('aria-pressed', 'false'); }); a.setAttribute('aria-pressed', 'true'); state.amount = +a.getAttribute('data-amt'); if (custom) custom.value = ''; summary(); }
      var b = e.target.closest('[data-bundle]');
      if (b) { e.preventDefault(); $$('[data-bundle]', root).forEach(function (x) { x.classList.remove('is-selected'); x.setAttribute('aria-pressed', 'false'); }); b.classList.add('is-selected'); b.setAttribute('aria-pressed', 'true'); state.bundle = cfg.bundles[+b.getAttribute('data-bundle')]; summary(); }
      var go = e.target.closest('[data-recharge-add]');
      if (go) {
        e.preventDefault();
        var s = summary();
        if (!s.c) return NV.toast('Choose the country first.', 'warning');
        if (!phoneValid()) { phone.focus(); return NV.toast('Enter a valid ' + s.c.name + ' number (' + s.c.len + ' digits).', 'warning'); }
        if (!s.op) { opSel.focus(); return NV.toast('Choose the network.', 'warning'); }
        if (!s.amt) return NV.toast(mode === 'data' ? 'Choose a data plan.' : 'Choose or enter an amount.', 'warning');
        if (mode !== 'data' && custom && custom.value && (+custom.value < 1 || +custom.value > 200)) return NV.toast('Custom amounts must be between ' + NV.money(1) + ' and ' + NV.money(200) + '.', 'warning');
        var num = s.c.dial + ' ' + phone.value.replace(/\D/g, '').replace(/^0/, '');
        var name = mode === 'data' ? (state.bundle[0] + ' for ' + num) : ('Airtime for ' + num);
        NV.cart.add({ slug: mode + '-' + country.value.toLowerCase(), name: name, division: mode === 'data' ? 'mobile-data' : 'airtime', type: mode, unit: s.amt, qty: 1, qtyAllowed: false, maxQty: 1, meta: { country: country.value, phone: num, operator: s.op }, colors: ['#13C98B', '#20BCEB'], icon: mode === 'data' ? 'wifi-line' : 'phone-line', url: NV.url(mode === 'data' ? '/mobile-data' : '/airtime'), feeRate: 0.015, feeFlat: 0.25, recipientRequired: false });
        if (go.hasAttribute('data-go-checkout')) location.href = NV.url('/checkout');
      }
      var sv = e.target.closest('[data-save-recipient]');
      if (sv) {
        e.preventDefault();
        if (!phoneValid()) return NV.toast('Enter a valid number before saving.', 'warning');
        var list = NV.store.get('nv_recipients_local', []), n = cdata().dial + ' ' + phone.value.replace(/\D/g, '').replace(/^0/, '');
        if (list.indexOf(n) === -1) list.unshift(n);
        NV.store.set('nv_recipients_local', list.slice(0, 8)); recents();
        NV.db.put('recipients', { id: n, type: 'Phone number', value: n }); NV.toast('Number saved to your recipients.', 'success');
      }
      var rn = e.target.closest('[data-recent-number]');
      if (rn) { e.preventDefault(); var v = rn.getAttribute('data-recent-number'); var parts = v.split(' '); var cc = Object.keys(cfg.countries).filter(function (k) { return cfg.countries[k].dial === parts[0]; })[0]; if (cc) { country.value = cc; fillOps(); } phone.value = parts.slice(1).join(''); summary(); renderBundles(); }
    });
    function recents() {
      var box = root.querySelector('[data-recents]'); if (!box) return;
      var list = NV.store.get('nv_recipients_local', []);
      box.innerHTML = list.length ? list.map(function (n) { return '<button type="button" class="chip" data-recent-number="' + esc(n) + '"><i class="ri-history-line"></i>' + esc(n) + '</button>'; }).join('') : '<span class="small muted">Numbers you save appear here.</span>';
    }
    var pre = new URLSearchParams(location.search).get('country'); if (pre && cfg.countries[pre]) country.value = pre;
    fillOps(); recents(); summary();
  });

  /* ---------- eSIM compatibility checker ---------- */
  $$('[data-esim-compat]').forEach(function (root) {
    var data = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
    var brand = root.querySelector('[name="brand"]'), model = root.querySelector('[name="model"]'), out = root.querySelector('[data-compat-out]');
    brand.innerHTML = '<option value="">Choose brand</option>' + Object.keys(data).map(function (b) { return '<option>' + esc(b) + '</option>'; }).join('');
    brand.addEventListener('change', function () { model.innerHTML = '<option value="">Choose model</option>' + (data[brand.value] || []).map(function (m) { return '<option value="' + (m[1] ? 1 : 0) + '">' + esc(m[0]) + '</option>'; }).join(''); out.innerHTML = ''; });
    model.addEventListener('change', function () {
      if (!model.value && model.value !== '0') return;
      var ok = model.value === '1', name = model.options[model.selectedIndex].text;
      out.innerHTML = ok ? '<div class="notice notice-success"><i class="ri-checkbox-circle-line"></i><p><strong>' + esc(name) + ' is listed as eSIM capable</strong> in our device list. Your phone must also be unlocked by your carrier. To be sure, dial *#06# and look for an EID number.</p></div>'
        : '<div class="notice notice-warning"><i class="ri-error-warning-line"></i><p><strong>' + esc(name) + ' is not listed as eSIM capable.</strong> Some regional versions differ. Check your phone settings for "Add eSIM" or contact the manufacturer before buying.</p></div>';
    });
  });

  /* ---------- eSIM plan filter and compare ---------- */
  $$('[data-compare-pick]').forEach(function () {});
  document.addEventListener('change', function (e) {
    if (!e.target.matches('[data-compare]')) return;
    var picked = $$('[data-compare]:checked');
    if (picked.length > 3) { e.target.checked = false; return NV.toast('You can compare up to 3 plans.', 'warning'); }
    var bar = $('[data-compare-bar]'); if (!bar) return;
    bar.hidden = picked.length < 2;
    var link = bar.querySelector('a'); if (link) link.href = NV.url('/compare', { plans: picked.map(function (p) { return p.value; }).join(',') });
    var n = bar.querySelector('[data-compare-n]'); if (n) n.textContent = picked.length;
  });

  /* ---------- Bills ---------- */
  $$('[data-bill]').forEach(function (root) {
    var cfg = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
    var cat = root.querySelector('[name="category"]'), ctry = root.querySelector('[name="country"]'), biller = root.querySelector('[name="biller"]'), ref = root.querySelector('[name="reference"]'), amt = root.querySelector('[name="amount"]'), pkg = root.querySelector('[name="package"]');
    var out = function (k) { return root.querySelector('[data-out="' + k + '"]'); };
    var validated = false;
    function billers() {
      var list = cfg.billers.filter(function (b) { return (!cat.value || b[2] === cat.value) && (!ctry.value || b[3] === ctry.value); });
      biller.innerHTML = '<option value="">' + (list.length ? 'Choose provider' : 'No billers for this selection yet') + '</option>' + list.map(function (b) { return '<option value="' + esc(b[0]) + '">' + esc(b[1]) + '</option>'; }).join('');
      upd();
    }
    function cur() { return cfg.billers.filter(function (b) { return b[0] === biller.value; })[0]; }
    function upd() {
      var b = cur(); validated = false;
      if (out('idlabel')) out('idlabel').textContent = b ? b[4] : 'Account, meter or smartcard number';
      if (out('verify')) out('verify').innerHTML = '';
      var pk = root.querySelector('[data-pkg-wrap]'), am = root.querySelector('[data-amt-wrap]');
      if (b && b[5]) { pk.hidden = false; am.hidden = true; pkg.innerHTML = b[5].map(function (p, i) { return '<option value="' + i + '">' + esc(p[0]) + ' · ' + NV.money(p[1]) + '</option>'; }).join(''); }
      else { pk.hidden = true; am.hidden = false; }
      totals();
    }
    function value() { var b = cur(); if (!b) return 0; return b[5] ? b[5][+pkg.value || 0][1] : (+amt.value || 0); }
    function totals() { var v = value(), fee = v ? Math.round((0.5 + v * 0.01) * 100) / 100 : 0; out('amount').textContent = v ? NV.money(v) : '-'; out('fee').textContent = v ? NV.money(fee) : '-'; out('total').textContent = v ? NV.money(v + fee) : '-'; return fee; }
    [cat, ctry].forEach(function (s) { s.addEventListener('change', billers); });
    biller.addEventListener('change', upd); if (amt) amt.addEventListener('input', totals); if (pkg) pkg.addEventListener('change', totals); ref.addEventListener('input', function () { validated = false; out('verify').innerHTML = ''; });
    root.addEventListener('click', function (e) {
      if (e.target.closest('[data-bill-verify]')) {
        e.preventDefault();
        if (!cur()) return NV.toast('Choose a provider first.', 'warning');
        if (!/^\d{6,13}$/.test(ref.value.replace(/\s/g, ''))) return NV.toast('Enter a 6 to 13 digit reference number.', 'warning');
        out('verify').innerHTML = '<div class="notice notice-info"><i class="ri-user-search-line"></i><p><strong>Reference format is valid.</strong> The biller confirms the account name before any payment is taken, and you will see it before you confirm.</p></div>';
        validated = true;
      }
      if (e.target.closest('[data-bill-add]')) {
        e.preventDefault();
        if (!validated) return NV.toast('Check the account details first.', 'warning');
        var v = value(); if (!v) return NV.toast('Enter an amount or choose a package.', 'warning');
        if (!cur()[5] && (v < 1 || v > 500)) return NV.toast('Amounts must be between ' + NV.money(1) + ' and ' + NV.money(500) + '.', 'warning');
        NV.cart.add({ slug: 'bill-' + biller.value, name: cur()[1] + ' payment', division: 'bills', type: 'bill', unit: v, qty: 1, qtyAllowed: false, maxQty: 1, meta: { reference: ref.value.replace(/\s/g, '').replace(/^(\d{2})\d+(\d{3})$/, '$1*****$2'), biller: cur()[1] }, colors: ['#FFC52E', '#FF8A3D'], icon: 'bill-line', url: NV.url('/bills'), feeRate: 0.01, feeFlat: 0.5 });
      }
    });
    var preCat = root.getAttribute('data-category'); if (preCat) cat.value = preCat;
    billers();
  });

  /* ---------- Flight form trip type ---------- */
  $$('[data-flight-form]').forEach(function (f) {
    function sync() { var t = (f.querySelector('[name="trip"]:checked') || {}).value; var r = f.querySelector('[name="return"]'); if (r) { r.closest('.field').hidden = t !== 'return'; r.required = t === 'return'; } var m = f.querySelector('[data-multicity]'); if (m) m.hidden = t !== 'multicity'; }
    f.addEventListener('change', function (e) { if (e.target.name === 'trip') sync(); }); sync();
  });

  /* ---------- Travel: flights ---------- */
  var AIRLINES = ['Skylark Air', 'Meridian Airways', 'Kestrel Air', 'Orbit Airlines', 'Coastal Jet'];
  function flightOffers(q) {
    var rnd = NV.seeded([q.from, q.to, q.depart, q.cabin, q.trip].join('|'));
    var mult = { economy: 1, premium: 1.7, business: 3.2, first: 5 }[q.cabin] || 1;
    var pax = (+q.adults || 1) + (+q.children || 0) * 0.75 + (+q.infants || 0) * 0.1;
    var list = [];
    for (var i = 0; i < 9; i++) {
      var dep = 6 + Math.floor(rnd() * 16), dur = 3 + Math.floor(rnd() * 12), stops = rnd() < 0.4 ? 0 : (rnd() < 0.75 ? 1 : 2);
      var base = Math.round((180 + rnd() * 720) * mult * (q.trip === 'return' ? 1.8 : 1));
      list.push({ ref: 'OFR' + (100000 + Math.floor(rnd() * 899999)), airline: AIRLINES[Math.floor(rnd() * AIRLINES.length)], dep: (dep < 10 ? '0' : '') + dep + ':' + (rnd() < .5 ? '05' : '40'), dur: dur + stops * 2, stops: stops, bag: rnd() < 0.6 ? '1 checked bag' : 'Cabin bag only', refundable: rnd() < 0.3, price: Math.round(base * pax) });
    }
    return list;
  }
  var fr = $('[data-flight-results]');
  if (fr) {
    var q = Object.fromEntries(new URLSearchParams(location.search));
    q.cabin = q.cabin || 'economy'; q.trip = q.trip || 'return';
    var offers = flightOffers(q), stopF = 'any', sortF = 'price', airF = '';
    function draw() {
      var list = offers.filter(function (o) { return (stopF === 'any' || String(o.stops) === stopF) && (!airF || o.airline === airF); });
      list.sort(function (a, b) { return sortF === 'price' ? a.price - b.price : sortF === 'duration' ? a.dur - b.dur : a.dep.localeCompare(b.dep); });
      $('[data-fr-count]').textContent = list.length;
      fr.innerHTML = list.length ? list.map(function (o) {
        var url = NV.url('/flights/offer/' + o.ref, q);
        return '<article class="card card-pad card-hover"><div class="flex wrap items-center justify-between gap-16"><div class="flex items-center gap-12"><div class="icon-bubble ib-cyan"><i class="ri-plane-line"></i></div><div><strong>' + esc(o.airline) + '</strong><div class="small muted">' + esc((q.from || '').toUpperCase()) + ' to ' + esc((q.to || '').toUpperCase()) + ' · departs ' + o.dep + ' · ' + o.dur + 'h · ' + (o.stops ? o.stops + (o.stops > 1 ? ' stops' : ' stop') : 'Direct') + '</div><div class="flex gap-8 mt-8 wrap"><span class="badge badge-neutral">' + esc(o.bag) + '</span>' + (o.refundable ? '<span class="badge badge-success">Refundable</span>' : '<span class="badge badge-warning">Non-refundable</span>') + '</div></div></div><div class="text-right"><div class="xs muted">Indicative total, not a live fare</div><div class="bold" style="font-family:var(--font-head);font-size:1.4rem">' + NV.money(o.price) + '</div><a class="btn btn-primary btn-sm mt-8" href="' + esc(url) + '">Select offer</a></div></div></article>';
      }).join('') : '<div class="card empty-state"><div class="icon-bubble ib-cyan"><i class="ri-plane-line"></i></div><h3>No offers match these filters</h3><p>Try a different airline or number of stops.</p></div>';
    }
    var airSel = $('[name="airline"]');
    if (airSel) airSel.innerHTML = '<option value="">All airlines</option>' + AIRLINES.map(function (a) { return '<option>' + a + '</option>'; }).join('');
    document.addEventListener('change', function (e) {
      if (e.target.name === 'stops') { stopF = e.target.value; draw(); }
      if (e.target.name === 'sort') { sortF = e.target.value; draw(); }
      if (e.target.name === 'airline') { airF = e.target.value; draw(); }
    });
    draw();
  }
  var fo = $('[data-flight-offer]');
  if (fo) {
    var qq = Object.fromEntries(new URLSearchParams(location.search)), ref = fo.getAttribute('data-flight-offer');
    qq.cabin = qq.cabin || 'economy'; qq.trip = qq.trip || 'return';
    var off = flightOffers(qq).filter(function (o) { return o.ref === ref; })[0];
    if (off) {
      $$('[data-fo]').forEach(function (el) { var k = el.getAttribute('data-fo'); el.textContent = k === 'price' ? NV.money(off.price) : (k === 'route' ? (qq.from || '').toUpperCase() + ' to ' + (qq.to || '').toUpperCase() : (k === 'stops' ? (off.stops ? off.stops + ' stop(s)' : 'Direct') : (off[k] != null ? off[k] : (qq[k] || '-')))); });
      sessionStorage.setItem('nv_flight', JSON.stringify({ offer: off, q: qq }));
    } else { fo.innerHTML = '<div class="notice notice-warning"><i class="ri-error-warning-line"></i><p>This offer is no longer available. Please <a href="' + NV.url('/flights') + '">search again</a>.</p></div>'; }
  }
  $$('[data-flight-summary]').forEach(function (box) {
    var s = JSON.parse(sessionStorage.getItem('nv_flight') || 'null');
    if (!s) { box.innerHTML = '<div class="notice notice-warning"><i class="ri-error-warning-line"></i><p>No flight selected yet. <a href="' + NV.url('/flights') + '">Start a flight search</a>.</p></div>'; return; }
    box.innerHTML = '<dl class="kv"><dt>Route</dt><dd>' + esc((s.q.from || '').toUpperCase()) + ' to ' + esc((s.q.to || '').toUpperCase()) + '</dd><dt>Airline</dt><dd>' + esc(s.offer.airline) + '</dd><dt>Departure</dt><dd>' + esc(s.q.depart || '-') + ' at ' + esc(s.offer.dep) + '</dd>' + (s.q.trip === 'return' ? '<dt>Return</dt><dd>' + esc(s.q.return || '-') + '</dd>' : '') + '<dt>Passengers</dt><dd>' + (+s.q.adults || 1) + ' adult(s), ' + (+s.q.children || 0) + ' child(ren), ' + (+s.q.infants || 0) + ' infant(s)</dd><dt>Cabin</dt><dd>' + esc(s.q.cabin) + '</dd><dt>Indicative total</dt><dd>' + NV.money(s.offer.price) + '</dd></dl>';
    var pax = $('[data-pax-forms]');
    if (pax && !pax.children.length) {
      var n = (+s.q.adults || 1) + (+s.q.children || 0) + (+s.q.infants || 0), h = '';
      for (var i = 1; i <= n; i++) h += '<fieldset class="card card-pad mb-16"><legend class="bold">Passenger ' + i + '</legend><div class="form-grid mt-8"><div class="field"><label for="p' + i + 'fn">First name as on passport <span class="req">*</span></label><input class="input" id="p' + i + 'fn" required autocomplete="off"></div><div class="field"><label for="p' + i + 'ln">Last name as on passport <span class="req">*</span></label><input class="input" id="p' + i + 'ln" required autocomplete="off"></div><div class="field"><label for="p' + i + 'dob">Date of birth <span class="req">*</span></label><input class="input" type="date" id="p' + i + 'dob" required></div><div class="field"><label for="p' + i + 'nat">Nationality <span class="req">*</span></label><input class="input" id="p' + i + 'nat" required></div></div></fieldset>';
      pax.innerHTML = h;
    }
  });

  /* ---------- Travel: hotels ---------- */
  var hr = $('[data-hotel-results]');
  if (hr) {
    var hq = Object.fromEntries(new URLSearchParams(location.search));
    var hotels = JSON.parse($('#nv-hotels').textContent).filter(function (h) { return !hq.city || h.city.toLowerCase() === String(hq.city).toLowerCase(); });
    var nights = Math.max(1, Math.round((new Date(hq.checkout) - new Date(hq.checkin)) / 864e5) || 1), rooms = +hq.rooms || 1;
    var hs = 'price', hstars = '';
    function hdraw() {
      var list = hotels.filter(function (h) { return !hstars || h.stars >= +hstars; });
      list.sort(function (a, b) { return hs === 'price' ? a.price - b.price : b.rating - a.rating; });
      $('[data-hr-count]').textContent = list.length;
      hr.innerHTML = list.length ? list.map(function (h) {
        return '<article class="card card-hover" style="overflow:hidden"><div class="flex wrap"><div class="p-art" style="width:240px;max-width:100%;aspect-ratio:auto;min-height:160px;background:linear-gradient(135deg,' + h.c1 + ',' + h.c2 + ')"><span class="p-brand">' + esc(h.name) + '</span><i class="ri-hotel-line p-art-icon"></i></div><div class="card-body grow"><div class="flex justify-between wrap gap-12"><div><h3 class="mb-0"><a href="' + NV.url('/hotels/' + h.slug, hq) + '">' + esc(h.name) + '</a></h3><div class="small muted">' + esc(h.area) + ', ' + esc(h.city) + ' · ' + '★'.repeat(h.stars) + ' · guest score ' + h.rating + '</div><div class="flex gap-8 wrap mt-8">' + h.amen.slice(0, 4).map(function (a) { return '<span class="badge badge-neutral">' + esc(a) + '</span>'; }).join('') + '</div></div><div class="text-right"><div class="xs muted">' + nights + ' night(s), ' + rooms + ' room(s), indicative</div><div class="bold" style="font-family:var(--font-head);font-size:1.4rem">' + NV.money(h.price * nights * rooms) + '</div><a class="btn btn-primary btn-sm mt-8" href="' + NV.url('/hotels/' + h.slug, hq) + '">View rooms</a></div></div></div></div></article>';
      }).join('') : '<div class="card empty-state"><div class="icon-bubble ib-pink"><i class="ri-hotel-line"></i></div><h3>No properties found for this search</h3><p>Try one of these destinations: Lagos, Accra, Nairobi, Cape Town, Dubai, London, Paris, Istanbul, New York or Tokyo.</p></div>';
    }
    document.addEventListener('change', function (e) { if (e.target.name === 'hsort') { hs = e.target.value; hdraw(); } if (e.target.name === 'stars') { hstars = e.target.value; hdraw(); } });
    hdraw();
  }
  $$('[data-room-select]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault();
      sessionStorage.setItem('nv_hotel', b.getAttribute('data-room-select'));
      location.href = NV.url('/hotels/booking', Object.fromEntries(new URLSearchParams(location.search)));
    });
  });
  $$('[data-hotel-summary]').forEach(function (box) {
    var s = JSON.parse(sessionStorage.getItem('nv_hotel') || 'null');
    if (!s) { box.innerHTML = '<div class="notice notice-warning"><i class="ri-error-warning-line"></i><p>No room selected yet. <a href="' + NV.url('/hotels') + '">Search hotels</a>.</p></div>'; return; }
    box.innerHTML = '<dl class="kv"><dt>Property</dt><dd>' + esc(s.hotel) + '</dd><dt>Room</dt><dd>' + esc(s.room) + '</dd><dt>Cancellation</dt><dd>' + esc(s.policy) + '</dd><dt>Indicative price per night</dt><dd>' + NV.money(s.price) + '</dd></dl>';
  });
  $$('form[data-travel-confirm]').forEach(function (form) {
    var kind = form.getAttribute('data-travel-confirm');
    if (!form.getAttribute('data-endpoint')) form.setAttribute('data-endpoint', kind === 'flights' ? 'travel.flights.book' : 'travel.hotels.book');
    /* Only a confirmed booking reference returned by the travel service opens the booking page. */
    form.addEventListener('nv:saved', function (e) {
      var d = (e.detail.result || {}).data || {};
      if (d.reference) location.href = NV.url('/' + kind + '/confirmation/' + d.reference);
    });
  });

  /* ---------- Cart page ---------- */
  var cartRoot = $('[data-cart-root]');
  function itemArt(i) { return '<span class="ac-icon" style="width:56px;height:56px;border-radius:16px;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,' + esc((i.colors || [])[0] || '#7900D8') + ',' + esc((i.colors || [])[1] || '#20BCEB') + ')"><i class="ri-' + esc(i.icon || 'gift-line') + '" style="font-size:1.5rem"></i></span>'; }
  function metaText(m) {
    if (!m) return '';
    var out = [];
    if (m.value) out.push('Value ' + NV.money(m.value)); if (m.phone) out.push(m.phone); if (m.operator) out.push(m.operator); if (m.reference) out.push('Ref ' + m.reference);
    if (m.delivery === 'gift') out.push('Gift to ' + (m.recipient_name || 'recipient')); if (m.plan) out.push(m.plan);
    return out.join(' · ');
  }
  function renderCart() {
    if (!cartRoot) return;
    var items = NV.cart.items(), saved = NV.cart.saved(), t = NV.cart.totals(items);
    var list = cartRoot.querySelector('[data-cart-items]'), side = cartRoot.querySelector('[data-cart-summary]'), sv = cartRoot.querySelector('[data-cart-saved]');
    if (!items.length) list.innerHTML = '<div class="card empty-state"><div class="icon-bubble ib-purple"><i class="ri-shopping-cart-2-line"></i></div><h3>Your cart is empty</h3><p>Browse gift cards, airtime, eSIM plans and more.</p><a class="btn btn-primary" href="' + NV.url('/marketplace') + '">Explore the marketplace</a></div>';
    else list.innerHTML = '<div class="card">' + items.map(function (i) {
      return '<div class="list-row" style="padding:16px 18px">' + itemArt(i) + '<div class="grow"><a class="bold" href="' + esc(i.url || '#') + '" style="color:var(--navy)">' + esc(i.name) + '</a><div class="small muted">' + esc(metaText(i.meta)) + '</div><div class="flex gap-8 mt-8 wrap">' +
        (i.qtyAllowed !== false ? '<label class="sr-only" for="q-' + esc(i.key) + '">Quantity</label><select class="select" style="width:90px;min-height:36px;padding:4px 30px 4px 10px" id="q-' + esc(i.key) + '" data-qty="' + esc(i.key) + '">' + [1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map(function (n) { return '<option' + (n === i.qty ? ' selected' : '') + '>' + n + '</option>'; }).join('') + '</select>' : '<span class="badge badge-info">One per recipient</span>') +
        '<button class="btn btn-ghost btn-xs" data-save-later="' + esc(i.key) + '"><i class="ri-bookmark-line"></i>Save for later</button><button class="btn btn-ghost btn-xs" data-remove="' + esc(i.key) + '" style="color:var(--danger)"><i class="ri-delete-bin-6-line"></i>Remove</button></div></div><div class="text-right bold nowrap">' + NV.money(i.unit * (i.qty || 1)) + '</div></div>';
    }).join('') + '</div>';
    if (sv) sv.innerHTML = saved.length ? '<h2 class="h3 mt-32" style="font-size:1.15rem">Saved for later (' + saved.length + ')</h2><div class="card">' + saved.map(function (i) { return '<div class="list-row" style="padding:14px 18px">' + itemArt(i) + '<div class="grow"><strong>' + esc(i.name) + '</strong><div class="small muted">' + NV.money(i.unit) + '</div></div><button class="btn btn-sm" data-move-cart="' + esc(i.key) + '">Move to cart</button></div>'; }).join('') + '</div>' : '';
    if (side) side.innerHTML = summaryHtml(t, items.length) + (items.length ? '<a class="btn btn-primary btn-block btn-lg mt-16" href="' + NV.url('/checkout') + '">Go to checkout <i class="ri-arrow-right-line flip-rtl"></i></a>' : '');
  }
  function summaryHtml(t, n) {
    return '<div class="summary-row"><span>Items subtotal</span><span>' + NV.money(t.sub) + '</span></div>' +
      '<div class="summary-row"><span>Service fee <span class="xs muted">(recharges and bills only)</span></span><span>' + NV.money(t.fee) + '</span></div>' +
      (t.disc ? '<div class="summary-row"><span>Promo ' + esc(t.promo) + '</span><span class="neg">-' + NV.money(t.disc) + '</span></div>' : '') +
      (t.reward ? '<div class="summary-row"><span>Reward credit</span><span class="neg">-' + NV.money(t.reward) + '</span></div>' : '') +
      '<div class="summary-row"><span>Tax</span><span class="small muted">Calculated where applicable</span></div>' +
      '<div class="summary-row total"><span>Total</span><span>' + NV.money(t.total) + '</span></div>' +
      '<p class="xs muted mt-8">Shown in ' + esc(C.currency) + ' at indicative exchange rates. The exact amount is confirmed on the payment page before you pay.</p>';
  }
  if (cartRoot) {
    cartRoot.addEventListener('change', function (e) {
      var q = e.target.closest('[data-qty]'); if (!q) return;
      var items = NV.cart.items(); items.forEach(function (i) { if (i.key === q.getAttribute('data-qty')) i.qty = +q.value; }); NV.cart.save(items); renderCart();
    });
    cartRoot.addEventListener('click', function (e) {
      var r = e.target.closest('[data-remove]'), s = e.target.closest('[data-save-later]'), m = e.target.closest('[data-move-cart]');
      if (r) { NV.cart.remove(r.getAttribute('data-remove')); renderCart(); NV.toast('Item removed.', 'info', 2000); }
      if (s) { var items = NV.cart.items(), it = items.filter(function (i) { return i.key === s.getAttribute('data-save-later'); })[0]; NV.store.set(SAVED, NV.cart.saved().concat([it])); NV.cart.remove(it.key); renderCart(); }
      if (m) { var sv = NV.cart.saved(), it2 = sv.filter(function (i) { return i.key === m.getAttribute('data-move-cart'); })[0]; NV.store.set(SAVED, sv.filter(function (i) { return i.key !== it2.key; })); var c = NV.cart.items(); c.push(it2); NV.cart.save(c); renderCart(); }
    });
    var pf = $('[data-promo-form]');
    if (pf) {
      var pin = pf.querySelector('input'), pout = cartRoot.querySelector('[data-promo-msg]') || document.createElement('div');
      if (NV.store.get('nv_promo')) { pin.value = NV.store.get('nv_promo'); pout.innerHTML = '<span class="badge badge-success">Applied</span>'; }
      pf.addEventListener('submit', function (e) {
        e.preventDefault();
        var code = pin.value.trim().toUpperCase();
        if (!code) { NV.store.del('nv_promo'); pout.innerHTML = ''; renderCart(); return; }
        if (code === 'WELCOME10' || code === 'NESVRA5') { NV.store.set('nv_promo', code); pout.innerHTML = '<span class="badge badge-success">Code applied</span>'; }
        else { NV.store.del('nv_promo'); pout.innerHTML = '<span class="badge badge-danger">Code not recognised</span> <span class="xs muted">Check the code and its expiry date.</span>'; }
        renderCart();
      });
    }
    var rw = $('#use-reward'); if (rw) { rw.checked = !!NV.store.get('nv_use_reward', false); rw.addEventListener('change', function () { NV.store.set('nv_use_reward', rw.checked); renderCart(); }); }
    renderCart();
  }

  /* ---------- Checkout ---------- */
  var co = $('[data-checkout]');
  if (co) {
    var items = NV.cart.items();
    if (!items.length) { co.innerHTML = '<div class="card empty-state"><div class="icon-bubble ib-purple"><i class="ri-shopping-cart-2-line"></i></div><h2>Your cart is empty</h2><p>Add something to your cart before checking out.</p><a class="btn btn-primary" href="' + NV.url('/marketplace') + '">Explore the marketplace</a></div>'; }
    else {
      var t = NV.cart.totals(items);
      $$('[data-co-summary]').forEach(function (s) { s.innerHTML = summaryHtml(t, items.length); });
      $$('[data-co-items]').forEach(function (b) { b.innerHTML = items.map(function (i) { return '<div class="list-row">' + itemArt(i) + '<div class="grow"><strong>' + esc(i.name) + '</strong><div class="small muted">' + esc(metaText(i.meta)) + ' · qty ' + (i.qty || 1) + '</div><div class="xs muted">' + (i.type === 'bill' ? 'Bill payment, confirmed by the provider after payment' : i.type === 'airtime' || i.type === 'data' ? 'Sent to the number above after payment' : 'Delivered by email and in your account after payment') + '</div></div><div class="bold nowrap">' + NV.money(i.unit * (i.qty || 1)) + '</div></div>'; }).join(''); });
      co.addEventListener('nv:step', function (e) {
        if (e.detail.index === 3) {
          var pm = (co.querySelector('[name="pay_method"]:checked') || {}).value || '-';
          $$('[data-co-pm]').forEach(function (x) { x.textContent = pm; });
          var em = co.querySelector('[name="email"]'); $$('[data-co-email]').forEach(function (x) { x.textContent = em ? em.value : '-'; });
        }
      });
      var place = co.querySelector('[data-place-order]');
      if (place) place.addEventListener('click', function (e) {
        e.preventDefault();
        var agree = co.querySelector('#co-terms');
        if (agree && !agree.checked) { NV.validateField(agree); return NV.toast('Please accept the terms to continue.', 'warning'); }
        place.classList.add('is-loading');
        var pm = (co.querySelector('[name="pay_method"]:checked') || {}).value, ref = NV.ref('NV');
        var payload = { reference: ref, items: items.map(function (i) { return { slug: i.slug, name: i.name, qty: i.qty, unit: i.unit, type: i.type, meta: i.meta }; }), currency: C.currency, payment_method: pm, email: (co.querySelector('[name="email"]') || {}).value };
        NV.api.call('checkout.create', payload).then(function (r) {
          place.classList.remove('is-loading');
          var orders = NV.store.get(ORDERS, []);
          orders.unshift({ ref: ref, at: new Date().toISOString(), items: payload.items, totals: t, method: pm, currency: C.currency, status: r.ok ? (r.data.status || 'Pending') : 'Payment not completed' });
          NV.store.set(ORDERS, orders.slice(0, 20));
          if (r.ok && r.data && r.data.redirect_url) { NV.cart.save([]); NV.store.del('nv_promo'); location.href = r.data.redirect_url; return; }
          if (r.ok) { NV.cart.save([]); NV.store.del('nv_promo'); location.href = NV.url('/order/confirmation/' + ref); return; }
          location.href = NV.url('/checkout/payment-result', { status: r.error && r.error.code === 'service_unavailable' ? 'unavailable' : 'failed', ref: ref });
        });
      });
    }
  }
  var oc = $('[data-order-confirm]');
  if (oc) {
    var ref2 = oc.getAttribute('data-order-confirm');
    var o = NV.store.get(ORDERS, []).filter(function (x) { return x.ref === ref2; })[0];
    var box = $('[data-order-items]');
    if (o && box) {
      box.innerHTML = o.items.map(function (i) { return '<div class="list-row"><div class="grow"><strong>' + esc(i.name) + '</strong><div class="small muted">qty ' + i.qty + '</div></div>' + NV.badge(o.status || 'Payment not completed') + '<span class="bold">' + NV.money(i.unit * i.qty) + '</span></div>'; }).join('') + '<div class="summary-row total"><span>Order total</span><span>' + NV.money(o.totals.total) + '</span></div>';
      $$('[data-order-method]').forEach(function (x) { x.textContent = o.method || '-'; });
    } else if (box) box.innerHTML = '<p class="muted">We couldn\'t find this order reference. Check the reference in your confirmation email, or <a href="' + NV.url('/track-order') + '">look it up with your email address</a>.</p>';
  }
  var po = $('[data-recent-orders]');
  if (po) {
    var orders2 = NV.store.get(ORDERS, []);
    po.innerHTML = orders2.length ? orders2.map(function (x) { return '<div class="list-row"><i class="ri-file-list-3-line"></i><div class="grow"><a class="bold" href="' + NV.url('/order/confirmation/' + x.ref) + '">' + esc(x.ref) + '</a><div class="small muted">' + new Date(x.at).toLocaleString() + ' · ' + x.items.length + ' item(s)</div></div>' + NV.badge(x.status || 'Payment not completed') + '<strong>' + NV.money(x.totals.total) + '</strong></div>'; }).join('') : '<p class="muted small">No recent orders on this device.</p>';
  }
})();
