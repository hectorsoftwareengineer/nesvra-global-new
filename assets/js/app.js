/* NESVRA Global frontend core.
   Vanilla JavaScript, no build step, no runtime Node requirement.
   Data access goes through NV.api (assets/js/api.js); this file never performs payments or deliveries itself. */
(function () {
  'use strict';
  var NV = window.NV = window.NV || {};
  try { NV.config = JSON.parse(document.getElementById('nv-config').textContent); } catch (e) { NV.config = {}; }
  var C = NV.config;
  var T = NV.t = function (k, d) { return (C.i18n && C.i18n[k]) || d; };

  /* ---------- Utilities ---------- */
  NV.$ = function (s, r) { return (r || document).querySelector(s); };
  NV.$$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  NV.esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  /* Field names that are never kept in browser storage (identity, financial and credential data). */
  NV.SENSITIVE = /(pass|pwd|otp|pin|cvv|cvc|card|iban|account|acct|routing|swift|bvn|nin|ssn|passport|id_number|id_no|dob|birth|tax|reg_no|secret|token|key|selfie|document)/i;
  NV.url = function (path, q) {
    path = '/' + String(path || '/').replace(/^\/+/, '');
    var qs = q ? Object.keys(q).filter(function (k) { return k !== 'route' && q[k] !== '' && q[k] != null; }).map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(q[k]); }).join('&') : '';
    if (C.pretty) return C.base + (path === '/' ? '/' : path.replace(/\/$/, '')) + (qs ? '?' + qs : '');
    return C.base + '/index.php?route=' + encodeURIComponent(path) + (qs ? '&' + qs : '');
  };
  NV.store = {
    get: function (k, d) { try { var v = localStorage.getItem(k); return v == null ? d : JSON.parse(v); } catch (e) { return d; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* storage unavailable */ } },
    del: function (k) { try { localStorage.removeItem(k); } catch (e) {} }
  };
  NV.cookie = function (name, value, days) {
    var exp = new Date(Date.now() + (days || 365) * 864e5).toUTCString();
    document.cookie = name + '=' + encodeURIComponent(value) + '; expires=' + exp + '; path=' + (C.base || '/') + '; SameSite=Lax';
  };
  NV.money = function (usd, code) {
    code = code || C.currency || 'USD';
    var c = (C.currencies || {})[code] || { symbol: '$', rate: 1, decimals: 2 };
    var v = Number(usd || 0) * c.rate;
    return c.symbol + v.toLocaleString('en-US', { minimumFractionDigits: c.decimals, maximumFractionDigits: c.decimals });
  };
  NV.ref = function (prefix) {
    var s = ''; var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    for (var i = 0; i < 8; i++) s += chars[Math.floor(Math.random() * chars.length)];
    return (prefix || 'NV') + '-' + s;
  };
  NV.debounce = function (fn, ms) { var t; return function () { var a = arguments, me = this; clearTimeout(t); t = setTimeout(function () { fn.apply(me, a); }, ms || 200); }; };
  NV.seeded = function (seed) { var s = 0; for (var i = 0; i < seed.length; i++) s = (s * 31 + seed.charCodeAt(i)) >>> 0; return function () { s = (s * 1664525 + 1013904223) >>> 0; return s / 4294967296; }; };

  /* ---------- Toasts ---------- */
  NV.toast = function (msg, type, ms) {
    var box = NV.$('.toasts');
    if (!box) { box = document.createElement('div'); box.className = 'toasts'; box.setAttribute('role', 'status'); box.setAttribute('aria-live', 'polite'); document.body.appendChild(box); }
    var icons = { success: 'checkbox-circle-fill', warning: 'error-warning-fill', error: 'close-circle-fill', info: 'information-fill' };
    type = type || 'info';
    var el = document.createElement('div');
    el.className = 'toast t-' + type;
    el.innerHTML = '<i class="ri-' + icons[type] + '" aria-hidden="true"></i><div>' + msg + '</div><button class="toast-close" aria-label="Dismiss">&times;</button>';
    box.appendChild(el);
    var kill = function () { if (el.parentNode) el.parentNode.removeChild(el); };
    el.querySelector('button').onclick = kill;
    setTimeout(kill, ms || 5200);
  };
  /* Collect a form's non-sensitive values as a plain object (passwords, PINs, OTPs and account numbers are skipped). */
  NV.formData = function (form) {
    var o = {};
    NV.$$('input, select, textarea', form).forEach(function (f) {
      if (!f.name || f.type === 'password' || f.type === 'file' || f.disabled || NV.SENSITIVE.test(f.name)) return;
      if (f.type === 'radio') { if (f.checked) o[f.name] = f.value; return; }
      o[f.name] = f.type === 'checkbox' ? f.checked : f.value;
    });
    return o;
  };
  /* Run an action behind risk-based step-up verification when the action requires it. */
  NV.guard = function (action, fn) {
    var list = ((C.security || {}).step_up_actions) || [];
    if (action && list.indexOf(action) !== -1 && NV.stepUp) NV.stepUp(action, fn); else fn();
  };

  /* ---------- Modals ---------- */
  var lastFocus = null;
  NV.openModal = function (id) {
    var m = document.getElementById(id); if (!m) return;
    lastFocus = document.activeElement;
    m.classList.add('is-open'); m.setAttribute('aria-hidden', 'false');
    var f = m.querySelector('input, select, textarea, button:not(.modal-x), a[href]'); if (f) setTimeout(function () { f.focus(); }, 40);
    document.body.style.overflow = 'hidden';
  };
  NV.closeModal = function (m) {
    if (typeof m === 'string') m = document.getElementById(m);
    if (!m) return;
    m.classList.remove('is-open'); m.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastFocus) lastFocus.focus();
  };
  NV.confirm = function (opts) {
    var m = document.getElementById('nv-confirm');
    if (!m) return;
    m.querySelector('[data-c-title]').textContent = opts.title || 'Please confirm';
    m.querySelector('[data-c-body]').innerHTML = opts.body || '';
    var ok = m.querySelector('[data-c-ok]');
    ok.textContent = opts.ok || 'Confirm';
    ok.onclick = function () { NV.closeModal(m); if (opts.onOk) opts.onOk(); };
    NV.openModal('nv-confirm');
  };

  /* ---------- Drawers ---------- */
  function backdrop() {
    var b = NV.$('.drawer-backdrop');
    if (!b) { b = document.createElement('div'); b.className = 'drawer-backdrop'; document.body.appendChild(b); b.addEventListener('click', NV.closeDrawers); }
    return b;
  }
  NV.openDrawer = function (id) {
    var d = document.getElementById(id); if (!d) return;
    d.classList.add('is-open'); backdrop().classList.add('is-open'); d.setAttribute('aria-hidden', 'false'); d.inert = false;
    var f = d.querySelector('button, a, input'); if (f) f.focus();
  };
  NV.closeDrawers = function () {
    NV.$$('.drawer.is-open, .ws-sidebar.is-open').forEach(function (d) { d.classList.remove('is-open'); d.setAttribute('aria-hidden', 'true'); if (d.classList.contains('drawer')) d.inert = true; });
    var b = NV.$('.drawer-backdrop'); if (b) b.classList.remove('is-open');
  };

  /* ---------- Global click delegation ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-modal-open],[data-modal-close],[data-drawer-open],[data-drawer-close],[data-dropdown],[data-mega],[data-set-pref],[data-preview],[data-copy],[data-reveal],[data-confirm],[data-scroll],[data-print],[data-chip-toggle],[data-dismiss]');
    if (!t) {
      NV.$$('.dropdown-menu.is-open').forEach(function (m) { if (!m.contains(e.target)) { m.classList.remove('is-open'); var b = m.parentNode.querySelector('[data-dropdown]'); if (b) b.setAttribute('aria-expanded', 'false'); } });
      if (!e.target.closest('.mega')) NV.$$('.mega.is-open').forEach(function (m) { m.classList.remove('is-open'); NV.$$('[data-mega]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); }); });
      return;
    }
    if (t.hasAttribute('data-modal-open')) { e.preventDefault(); NV.openModal(t.getAttribute('data-modal-open')); }
    else if (t.hasAttribute('data-modal-close')) { e.preventDefault(); NV.closeModal(t.closest('.modal')); }
    else if (t.hasAttribute('data-drawer-open')) { e.preventDefault(); NV.openDrawer(t.getAttribute('data-drawer-open')); }
    else if (t.hasAttribute('data-drawer-close')) { e.preventDefault(); NV.closeDrawers(); }
    else if (t.hasAttribute('data-dropdown')) {
      e.preventDefault();
      var menu = t.parentNode.querySelector('.dropdown-menu');
      var open = !menu.classList.contains('is-open');
      NV.$$('.dropdown-menu.is-open').forEach(function (m) { m.classList.remove('is-open'); });
      menu.classList.toggle('is-open', open); t.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    else if (t.hasAttribute('data-mega')) {
      e.preventDefault();
      var id = t.getAttribute('data-mega'), panel = document.getElementById(id), was = panel.classList.contains('is-open');
      NV.$$('.mega').forEach(function (m) { m.classList.remove('is-open'); });
      NV.$$('[data-mega]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
      if (!was) { panel.classList.add('is-open'); t.setAttribute('aria-expanded', 'true'); var fi = panel.querySelector('input'); if (fi) setTimeout(function () { fi.focus(); }, 30); }
    }
    else if (t.hasAttribute('data-set-pref')) {
      e.preventDefault();
      NV.cookie(t.getAttribute('data-set-pref'), t.getAttribute('data-value'));
      NV.toast('Preference saved. Updating the page...', 'success', 1500);
      setTimeout(function () { location.reload(); }, 350);
    }
    else if (t.hasAttribute('data-preview')) { e.preventDefault(); NV.serviceNotice(t.getAttribute('data-endpoint') || 'generic'); }
    else if (t.hasAttribute('data-copy')) {
      e.preventDefault();
      var txt = t.getAttribute('data-copy');
      if (navigator.clipboard) navigator.clipboard.writeText(txt).then(function () { NV.toast(T('msg.copied', 'Copied to clipboard.'), 'success', 2000); }, function () { NV.toast('Copy is not available in this browser.', 'warning'); });
      else NV.toast('Copy is not available in this browser.', 'warning');
    }
    else if (t.hasAttribute('data-reveal')) {
      e.preventDefault();
      var target = document.getElementById(t.getAttribute('data-reveal'));
      if (target) { var shown = target.getAttribute('data-shown') === '1'; target.textContent = shown ? target.getAttribute('data-masked') : target.getAttribute('data-full'); target.setAttribute('data-shown', shown ? '0' : '1'); t.setAttribute('aria-pressed', shown ? 'false' : 'true'); }
    }
    else if (t.id === 'reset-local-data') {
      e.preventDefault();
      NV.confirm({ title: 'Clear NESVRA data on this device?', body: '<p>Removes the cart, wishlist, saved drafts, preferences and locally kept settings from this browser only. Your account is not affected.</p>', ok: 'Clear data', onOk: function () { try { Object.keys(localStorage).forEach(function (k) { if (k.indexOf('nv_') === 0) localStorage.removeItem(k); }); sessionStorage.clear(); } catch (x) {} NV.toast('Data on this device cleared.', 'success'); setTimeout(function () { location.reload(); }, 700); } });
    }
    else if (t.hasAttribute('data-confirm')) {
      e.preventDefault();
      var cEp = t.getAttribute('data-confirm-endpoint'), cAct = t.getAttribute('data-stepup');
      NV.confirm({ title: t.getAttribute('data-confirm'), body: '<p>' + NV.esc(t.getAttribute('data-confirm-body') || 'This action is checked against your permissions and recorded in the activity log.') + '</p>', ok: t.getAttribute('data-confirm-ok') || 'Confirm', onOk: function () {
        NV.guard(cAct, function () {
          var row = t.closest('tr, .list-row, [data-record]');
          var payload = { action: t.getAttribute('data-confirm'), record: (row && (row.getAttribute('data-id') || row.getAttribute('data-record'))) || '', page: location.pathname };
          NV.api.call(cEp || 'activity.record', payload, { collection: 'activity', action: t.getAttribute('data-confirm') }).then(function (r) {
            if (!r.ok) { NV.serviceNotice(cEp); return; }
            var st = t.getAttribute('data-confirm-status');
            if (st && row) { var b = row.querySelector('.badge'); if (b && NV.badge) b.outerHTML = NV.badge(st); }
            if (t.hasAttribute('data-confirm-remove') && row) row.remove();
            NV.toast(NV.esc(t.getAttribute('data-confirm-done') || 'Done. The action was recorded in the activity log.'), 'success');
          });
        });
      } });
    }
    else if (t.hasAttribute('data-scroll')) { var s = document.querySelector(t.getAttribute('data-scroll')); if (s) { e.preventDefault(); s.scrollIntoView({ behavior: 'smooth', block: 'start' }); } }
    else if (t.hasAttribute('data-print')) { e.preventDefault(); window.print(); }
    else if (t.hasAttribute('data-chip-toggle')) {
      e.preventDefault();
      var grp = t.closest('[data-chip-group]');
      if (grp && !grp.hasAttribute('data-multi')) NV.$$('[data-chip-toggle]', grp).forEach(function (c) { c.setAttribute('aria-pressed', 'false'); c.classList.remove('is-active'); });
      var on = t.getAttribute('aria-pressed') !== 'true';
      t.setAttribute('aria-pressed', on ? 'true' : 'false'); t.classList.toggle('is-active', on);
      t.dispatchEvent(new CustomEvent('nv:chip', { bubbles: true, detail: { value: t.getAttribute('data-chip-toggle'), on: on } }));
    }
    else if (t.hasAttribute('data-dismiss')) {
      e.preventDefault();
      var el = document.getElementById(t.getAttribute('data-dismiss'));
      if (el) { el.hidden = true; if (el.dataset.persist) NV.store.set('nv_dismiss_' + el.id, 1); }
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      NV.$$('.modal.is-open').forEach(NV.closeModal);
      NV.closeDrawers();
      NV.$$('.dropdown-menu.is-open,.mega.is-open').forEach(function (m) { m.classList.remove('is-open'); });
      NV.$$('.ac-panel').forEach(function (p) { p.hidden = true; });
    }
  });
  NV.$$('.modal').forEach(function (m) { m.addEventListener('click', function (e) { if (e.target === m) NV.closeModal(m); }); });

  /* ---------- Persisted dismissals ---------- */
  NV.$$('[data-persist]').forEach(function (el) { if (NV.store.get('nv_dismiss_' + el.id)) el.hidden = true; });

  /* ---------- Tabs ---------- */
  NV.$$('[role="tablist"]').forEach(function (list) {
    var tabs = NV.$$('[role="tab"]', list);
    function activate(tab, focus) {
      tabs.forEach(function (t) {
        var sel = t === tab; t.setAttribute('aria-selected', sel ? 'true' : 'false'); t.tabIndex = sel ? 0 : -1;
        var p = document.getElementById(t.getAttribute('aria-controls')); if (p) p.hidden = !sel;
      });
      if (focus) tab.focus();
      list.dispatchEvent(new CustomEvent('nv:tab', { detail: { id: tab.id } }));
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { activate(t); });
      t.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { e.preventDefault(); var n = tabs[(i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length]; activate(n, true); }
      });
    });
  });

  /* ---------- Accordion ---------- */
  NV.$$('.acc-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      var exp = b.getAttribute('aria-expanded') === 'true';
      b.setAttribute('aria-expanded', exp ? 'false' : 'true');
      var p = document.getElementById(b.getAttribute('aria-controls')); if (p) p.hidden = exp;
    });
  });

  /* ---------- Workspace sidebar groups ---------- */
  NV.$$('.ws-group-btn').forEach(function (b) {
    var key = 'nv_grp_' + b.getAttribute('aria-controls');
    var saved = NV.store.get(key, null);
    var list = document.getElementById(b.getAttribute('aria-controls'));
    if (saved === false && !list.querySelector('.is-active')) { b.setAttribute('aria-expanded', 'false'); list.hidden = true; }
    b.addEventListener('click', function () {
      var exp = b.getAttribute('aria-expanded') === 'true';
      b.setAttribute('aria-expanded', exp ? 'false' : 'true'); list.hidden = exp; NV.store.set(key, !exp);
    });
  });
  var sbBtn = NV.$('[data-sidebar-toggle]');
  if (sbBtn) sbBtn.addEventListener('click', function () { var sb = NV.$('.ws-sidebar'); sb.classList.add('is-open'); backdrop().classList.add('is-open'); });
  var activeLink = NV.$('.ws-link.is-active'); if (activeLink && activeLink.scrollIntoView) { var nav = NV.$('.ws-nav'); if (nav) nav.scrollTop = Math.max(0, activeLink.offsetTop - 200); }

  /* ---------- Form validation ---------- */
  NV.validateField = function (f) {
    var field = f.closest('.field'); if (!field) return true;
    var v = (f.type === 'checkbox') ? f.checked : String(f.value || '').trim();
    var msg = '';
    if (f.hasAttribute('required') && (f.type === 'checkbox' ? !v : v === '')) msg = f.getAttribute('data-msg-required') || T('val.required', 'This field is required.');
    else if (v && f.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) msg = T('val.email', 'Enter a valid email address, for example name@example.com.');
    else if (v && f.getAttribute('pattern') && !new RegExp('^(?:' + f.getAttribute('pattern') + ')$').test(v)) msg = f.getAttribute('data-msg-pattern') || T('val.format', 'Check the format of this field.');
    else if (v && f.getAttribute('minlength') && v.length < +f.getAttribute('minlength')) msg = T('val.min_len', 'Use at least {n} characters.').replace('{n}', f.getAttribute('minlength'));
    else if (v && f.type === 'number' && f.min !== '' && +v < +f.min) msg = 'The minimum is ' + f.min + '.';
    else if (v && f.type === 'number' && f.max !== '' && +v > +f.max) msg = 'The maximum is ' + f.max + '.';
    else if (f.getAttribute('data-match')) { var o = document.getElementById(f.getAttribute('data-match')); if (o && o.value !== f.value) msg = T('val.match', 'The values do not match.'); }
    else if (v && f.getAttribute('data-password') && !(/[A-Z]/.test(v) && /[a-z]/.test(v) && /\d/.test(v) && v.length >= 10)) msg = T('val.password', 'Use 10 or more characters with upper and lower case letters and a number.');
    field.classList.toggle('has-error', !!msg);
    var err = field.querySelector('.field-error');
    if (!err) { err = document.createElement('div'); err.className = 'field-error'; err.id = (f.id || ('f' + Math.random().toString(36).slice(2))) + '-err'; field.appendChild(err); }
    err.textContent = msg;
    if (msg) { f.setAttribute('aria-invalid', 'true'); f.setAttribute('aria-describedby', err.id); } else { f.removeAttribute('aria-invalid'); }
    return !msg;
  };
  NV.validateScope = function (scope) {
    var bad = [];
    NV.$$('input, select, textarea', scope).forEach(function (f) {
      if (f.disabled || f.closest('[hidden]') || f.type === 'hidden') return;
      if (!NV.validateField(f)) bad.push(f);
    });
    var sum = scope.querySelector('.error-summary');
    if (bad.length) {
      if (!sum) { sum = document.createElement('div'); sum.className = 'error-summary'; sum.setAttribute('role', 'alert'); sum.tabIndex = -1; scope.insertBefore(sum, scope.firstChild); }
      sum.innerHTML = '<strong>' + T('val.fix', 'Please fix') + ' ' + bad.length + ' ' + (bad.length === 1 ? T('val.problem', 'problem') : T('val.problems', 'problems')) + ':</strong><ul>' + bad.map(function (f) { var l = f.closest('.field').querySelector('label'); return '<li><a href="#' + f.id + '">' + NV.esc(l ? l.textContent.replace('*', '').trim() : 'Field') + '</a></li>'; }).join('') + '</ul>';
      sum.hidden = false; sum.focus();
    } else if (sum) sum.hidden = true;
    return bad.length === 0;
  };
  document.addEventListener('blur', function (e) { if (e.target.matches && e.target.matches('form[data-validate] .input, form[data-validate] .select, form[data-validate] .textarea') && e.target.value) NV.validateField(e.target); }, true);
  /* Clear an error as soon as the field becomes valid while typing, so the layout does not shift under the
     pointer when the person moves on to the submit button (a shift between press and release loses the click). */
  document.addEventListener('input', function (e) {
    var f = e.target, fld = f.closest && f.closest('form[data-validate] .field.has-error'); if (!fld) return;
    if (NV.validateField(f)) { var form = f.closest('form'), sum = form && form.querySelector('.error-summary'); if (sum && !form.querySelector('.field.has-error')) sum.hidden = true; }
  });
  document.addEventListener('change', function (e) { var f = e.target; if (f.closest && f.closest('form[data-validate] .field.has-error')) NV.validateField(f); });
  NV.$$('form[data-validate]').forEach(function (form) {
    form.setAttribute('novalidate', '');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!NV.validateScope(form)) return;
      if (form.hasAttribute('data-native')) { form.submit(); return; }
      var btn = form.querySelector('[type="submit"]');
      if (btn) { btn.classList.add('is-loading'); btn.disabled = true; }
      var finish = function () { if (btn) { btn.classList.remove('is-loading'); btn.disabled = false; } };
      var succeed = function (msg) {
        if (form.getAttribute('data-draft')) NV.store.del('nv_draft_' + form.getAttribute('data-draft'));
        if (form.getAttribute('data-next')) { location.href = form.getAttribute('data-next'); return; }
        var ok = form.querySelector('[data-success-panel]');
        if (ok) { ok.hidden = false; NV.$$('[data-hide-on-success]', form).forEach(function (x) { x.hidden = true; }); ok.focus && ok.focus(); }
        NV.toast(msg || form.getAttribute('data-success') || 'Saved.', 'success', 6000);
        if (form.hasAttribute('data-reset')) form.reset();
        var md = form.closest('.modal'); if (md) NV.closeModal(md);
      };
      setTimeout(function () {
        var ev = new CustomEvent('nv:valid', { bubbles: true, cancelable: true, detail: { form: form } });
        if (!form.dispatchEvent(ev)) { finish(); return; }
        NV.guard(form.getAttribute('data-stepup'), function () {
          var ep = form.getAttribute('data-endpoint');
          if (form.getAttribute('data-endpoint-files') && NV.$$('input[type="file"]', form).some(function (f) { return f.files && f.files.length; })) ep = form.getAttribute('data-endpoint-files');
          if (!ep) { finish(); succeed(); return; }
          NV.api.call(ep, NV.formData(form), { collection: form.getAttribute('data-collection') || null, action: form.getAttribute('data-action') || 'saved' }).then(function (r) {
            finish();
            if (r.ok) { form.dispatchEvent(new CustomEvent('nv:saved', { bubbles: true, detail: { form: form, result: r } })); succeed(); return; }
            var fail = form.querySelector('[data-fail-panel]');
            if (fail) {
              var m = NV.serviceMessage(ep), nx = form.getAttribute('data-next');
              fail.innerHTML = '<div class="notice notice-warning" role="alert"><i class="ri-error-warning-line" aria-hidden="true"></i><div><p><strong>' + NV.esc(m[0]) + '.</strong> ' + NV.esc(m[1]) + '</p>' + (nx && form.getAttribute('data-endpoint-files') ? '<p class="mb-0"><a href="' + NV.esc(nx) + '">Continue and add documents later</a></p>' : '') + '</div></div>';
              fail.hidden = false;
            }
            if (r.error && r.error.code === 'service_unavailable') NV.serviceNotice(ep); else NV.toast(NV.esc((r.error && r.error.message) || 'Something went wrong. Please try again.'), 'error', 7000);
          });
        });
      }, 300);
    });
    // non-sensitive draft persistence
    var dk = form.getAttribute('data-draft');
    if (dk) {
      var d = NV.store.get('nv_draft_' + dk, {});
      NV.$$('input, select, textarea', form).forEach(function (f) {
        if (!f.name || f.type === 'password' || f.type === 'file' || f.hasAttribute('data-no-draft') || NV.SENSITIVE.test(f.name)) return;
        if (d[f.name] != null) { if (f.type === 'checkbox') f.checked = !!d[f.name]; else f.value = d[f.name]; }
        f.addEventListener('change', function () { d[f.name] = f.type === 'checkbox' ? f.checked : f.value; NV.store.set('nv_draft_' + dk, d); });
      });
    }
  });

  /* ---------- Wizards ---------- */
  NV.$$('[data-wizard]').forEach(function (wz) {
    var steps = NV.$$('.wizard-step', wz), marks = NV.$$('.stepper li', wz), i = 0;
    function go(n) {
      i = Math.max(0, Math.min(steps.length - 1, n));
      steps.forEach(function (s, k) { s.classList.toggle('is-active', k === i); });
      marks.forEach(function (m, k) { m.classList.toggle('is-done', k < i); m.classList.toggle('is-current', k === i); if (k === i) m.setAttribute('aria-current', 'step'); else m.removeAttribute('aria-current'); });
      wz.dispatchEvent(new CustomEvent('nv:step', { detail: { index: i, step: steps[i] } }));
      var h = steps[i].querySelector('h2, h3'); if (h) { h.tabIndex = -1; h.focus({ preventScroll: true }); }
      wz.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    wz.addEventListener('click', function (e) {
      var n = e.target.closest('[data-wz-next]'), p = e.target.closest('[data-wz-prev]');
      if (n) { e.preventDefault(); if (NV.validateScope(steps[i])) go(i + 1); }
      if (p) { e.preventDefault(); go(i - 1); }
    });
    go(Math.max(0, (+wz.getAttribute('data-start') || 1) - 1));
    wz.nvGo = go;
  });

  /* ---------- File selection preview ---------- */
  NV.$$('input[type="file"][data-file-preview]').forEach(function (inp) {
    var out = document.getElementById(inp.getAttribute('data-file-preview'));
    var zone = inp.closest('.dropzone');
    function show(files) {
      if (!out) return;
      out.innerHTML = Array.prototype.map.call(files, function (f) { return '<div class="list-row"><i class="ri-file-3-line"></i><span class="grow">' + NV.esc(f.name) + '</span><span class="small muted">' + Math.max(1, Math.round(f.size / 1024)) + ' KB</span>' + '<span class="badge badge-info">Selected</span></div>'; }).join('');
    }
    inp.addEventListener('change', function () { show(inp.files); });
    if (zone) {
      ['dragenter', 'dragover'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('is-drag'); }); });
      ['dragleave', 'drop'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('is-drag'); }); });
      zone.addEventListener('drop', function (e) { if (e.dataTransfer && e.dataTransfer.files.length) { try { inp.files = e.dataTransfer.files; } catch (x) {} show(e.dataTransfer.files); inp.dispatchEvent(new Event('change')); } });
    }
  });

  /* ---------- OTP inputs ---------- */
  NV.$$('.otp-inputs').forEach(function (g) {
    var ins = NV.$$('input', g);
    ins.forEach(function (inp, k) {
      inp.addEventListener('input', function () { inp.value = inp.value.replace(/\D/g, '').slice(0, 1); if (inp.value && ins[k + 1]) ins[k + 1].focus(); });
      inp.addEventListener('keydown', function (e) { if (e.key === 'Backspace' && !inp.value && ins[k - 1]) ins[k - 1].focus(); });
      inp.addEventListener('paste', function (e) { var t = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, ''); if (t.length > 1) { e.preventDefault(); ins.forEach(function (x, j) { x.value = t[j] || ''; }); } });
    });
  });

  /* ---------- Password visibility ---------- */
  NV.$$('[data-toggle-password]').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = document.getElementById(b.getAttribute('data-toggle-password'));
      var show = i.type === 'password'; i.type = show ? 'text' : 'password';
      b.setAttribute('aria-pressed', show ? 'true' : 'false'); b.innerHTML = show ? '<i class="ri-eye-off-line"></i>' : '<i class="ri-eye-line"></i>';
    });
  });

  /* ---------- Search autocomplete ---------- */
  var searchIndex = null, searchLoading = null;
  NV.loadIndex = function () {
    if (searchIndex) return Promise.resolve(searchIndex);
    if (searchLoading) return searchLoading;
    searchLoading = fetch(NV.url('/search-index.json'), { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (d) { searchIndex = d; return d; }).catch(function () { searchIndex = { items: [], popular: [] }; return searchIndex; });
    return searchLoading;
  };
  function norm(s) { return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }
  function lev1(a, b) { // tolerant match: allow one typo for words of 4+ characters
    if (Math.abs(a.length - b.length) > 1) return false;
    if (a.length === b.length) { var diff = []; for (var z = 0; z < a.length; z++) if (a[z] !== b[z]) diff.push(z); if (diff.length === 2 && diff[1] === diff[0] + 1 && a[diff[0]] === b[diff[1]] && a[diff[1]] === b[diff[0]]) return true; }
    var i = 0, j = 0, d = 0;
    while (i < a.length && j < b.length) { if (a[i] === b[j]) { i++; j++; } else { if (++d > 1) return false; if (a.length > b.length) i++; else if (b.length > a.length) j++; else { i++; j++; } } }
    return d + (a.length - i) + (b.length - j) <= 1;
  }
  NV.searchItems = function (q, limit) {
    q = norm(q).trim(); if (!q || !searchIndex) return [];
    var words = q.split(/\s+/);
    return searchIndex.items.map(function (it) {
      var hay = norm(it.t + ' ' + (it.k || '') + ' ' + (it.c || '')), score = 0;
      words.forEach(function (w) {
        if (hay.indexOf(w) !== -1) score += norm(it.t).indexOf(w) === 0 ? 5 : 3;
        else if (w.length >= 4 && hay.split(/[^a-z0-9]+/).some(function (h) { return lev1(w, h.slice(0, w.length + 1)) || lev1(w, h); })) score += 1;
        else score -= 4;
      });
      return { it: it, s: score + (it.p || 0) / 100 };
    }).filter(function (x) { return x.s > 0; }).sort(function (a, b) { return b.s - a.s; }).slice(0, limit || 8).map(function (x) { return x.it; });
  };
  function hl(text, q) {
    var t = NV.esc(text); if (!q) return t;
    var w = q.trim().split(/\s+/)[0]; if (!w) return t;
    var i = norm(text).indexOf(norm(w)); if (i < 0) return t;
    return NV.esc(text.slice(0, i)) + '<mark>' + NV.esc(text.slice(i, i + w.length)) + '</mark>' + NV.esc(text.slice(i + w.length));
  }
  NV.$$('[data-search]').forEach(function (input) {
    var wrap = input.closest('.search-field') || input.parentNode;
    var panel = document.createElement('div'); panel.className = 'ac-panel'; panel.hidden = true; panel.id = (input.id || 'srch') + '-ac'; panel.setAttribute('role', 'listbox');
    wrap.style.position = 'relative'; wrap.appendChild(panel);
    input.setAttribute('autocomplete', 'off'); input.setAttribute('aria-autocomplete', 'list'); input.setAttribute('aria-controls', panel.id); input.setAttribute('role', 'combobox'); input.setAttribute('aria-expanded', 'false');
    var active = -1;
    function go(q) {
      if (!q.trim()) return;
      var rec = NV.store.get('nv_recent_search', []).filter(function (x) { return x !== q; }); rec.unshift(q); NV.store.set('nv_recent_search', rec.slice(0, 6));
      location.href = NV.url('/search', { q: q });
    }
    function render() {
      var q = input.value;
      NV.loadIndex().then(function () {
        var html = '';
        if (!q.trim()) {
          var rec = NV.store.get('nv_recent_search', []);
          if (rec.length) html += '<div class="ac-group">Recent searches</div><div class="ac-chips">' + rec.map(function (r) { return '<button type="button" class="chip" data-q="' + NV.esc(r) + '">' + NV.esc(r) + '</button>'; }).join('') + '<button type="button" class="chip" data-clear-recent>Clear</button></div>';
          html += '<div class="ac-group">Popular searches</div><div class="ac-chips">' + (searchIndex.popular || []).map(function (r) { return '<button type="button" class="chip" data-q="' + NV.esc(r) + '">' + NV.esc(r) + '</button>'; }).join('') + '</div>';
        } else {
          var res = NV.searchItems(q, 8);
          if (!res.length) html = '<div class="ac-empty"><strong>No matches for "' + NV.esc(q) + '"</strong><br>Try a brand, country, operator or category. Press Enter to see all results.</div>';
          else {
            var groups = {};
            res.forEach(function (r) { (groups[r.g] = groups[r.g] || []).push(r); });
            Object.keys(groups).forEach(function (g) {
              html += '<div class="ac-group">' + NV.esc(g) + '</div>' + groups[g].map(function (r) { return '<a class="ac-item" role="option" href="' + NV.esc(r.u) + '"><span class="ac-icon" style="background:' + NV.esc(r.bg || 'var(--grad-brand)') + '"><i class="ri-' + NV.esc(r.i || 'search-line') + '"></i></span><span>' + hl(r.t, q) + '<small>' + NV.esc(r.d || '') + '</small></span></a>'; }).join('');
            });
            html += '<a class="ac-item" href="' + NV.url('/search', { q: q }) + '"><span class="ac-icon" style="background:var(--navy)"><i class="ri-search-line"></i></span><span>See all results for "' + NV.esc(q) + '"</span></a>';
          }
        }
        panel.innerHTML = html; panel.hidden = false; input.setAttribute('aria-expanded', 'true'); active = -1;
      });
    }
    input.addEventListener('focus', render);
    input.addEventListener('input', NV.debounce(render, 120));
    input.addEventListener('keydown', function (e) {
      var items = NV.$$('.ac-item', panel);
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault(); if (!items.length) return;
        active = (active + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
        items.forEach(function (x, k) { x.classList.toggle('is-active', k === active); x.setAttribute('aria-selected', k === active ? 'true' : 'false'); });
        input.setAttribute('aria-activedescendant', ''); items[active].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter') {
        e.preventDefault();
        if (active >= 0 && items[active]) location.href = items[active].href; else go(input.value);
      }
    });
    panel.addEventListener('click', function (e) {
      var c = e.target.closest('[data-q]'); if (c) { e.preventDefault(); input.value = c.getAttribute('data-q'); go(input.value); }
      if (e.target.closest('[data-clear-recent]')) { e.preventDefault(); NV.store.del('nv_recent_search'); render(); }
    });
    document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) { panel.hidden = true; input.setAttribute('aria-expanded', 'false'); } });
    var form = input.closest('form');
    if (form) form.addEventListener('submit', function (e) { e.preventDefault(); go(input.value); });
  });

  /* ---------- Module availability (central module registry plus admin overrides) ---------- */
  NV.modules = function () { return Object.assign({}, C.modules || {}, NV.store.get('nv_modules', {})); };
  function applyModules() {
    var m = NV.modules();
    NV.$$('[data-module]').forEach(function (el) {
      var key = el.getAttribute('data-module');
      if (m[key] === false) { el.setAttribute('data-module-hidden', ''); el.hidden = true; }
    });
    var page = document.body.getAttribute('data-page-module');
    if (page && m[page] === false) {
      document.body.classList.add('nv-modoff');
      NV.$$('[data-module-content]').forEach(function (c) { c.hidden = true; });
    }
  }
  applyModules();

  /* ---------- Announcement / cookie consent ---------- */
  var consent = NV.$('#cookie-consent');
  if (consent && !NV.store.get('nv_consent')) consent.hidden = false;
  NV.$$('[data-consent]').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = b.getAttribute('data-consent');
      var rec = { necessary: true, analytics: v === 'all', marketing: v === 'all', at: new Date().toISOString() };
      if (v === 'custom') { rec.analytics = !!(NV.$('#cc-analytics') || {}).checked; rec.marketing = !!(NV.$('#cc-marketing') || {}).checked; }
      NV.store.set('nv_consent', rec); if (consent) consent.hidden = true;
      NV.toast('Cookie preferences saved.', 'success');
    });
  });
  var ccA = NV.$('#cc-analytics'), ccM = NV.$('#cc-marketing'), savedC = NV.store.get('nv_consent');
  if (savedC && ccA) { ccA.checked = !!savedC.analytics; if (ccM) ccM.checked = !!savedC.marketing; }

  /* ---------- Account type routing and OTP validation ---------- */
  var af = NV.$('#acct-form');
  if (af) af.addEventListener('nv:valid', function (e) { e.preventDefault(); var r = af.querySelector('input[name="type"]:checked'); location.href = r.getAttribute('data-next-url'); });
  NV.$$('form[data-otp]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      var v = NV.$$('.otp-inputs input', f).map(function (i) { return i.value; }).join('');
      if (!/^\d{6}$/.test(v)) { e.stopImmediatePropagation(); e.preventDefault(); NV.toast('Enter all 6 digits.', 'warning'); var first = NV.$$('.otp-inputs input', f).filter(function (i) { return !i.value; })[0]; if (first) first.focus(); }
    }, true);
  });

  /* ---------- Ticket lookup ---------- */
  NV.$$('[data-ticket-lookup]').forEach(function (f) { f.addEventListener('nv:valid', function (e) { e.preventDefault(); location.href = NV.url('/support/ticket/' + f.querySelector('input').value.trim().toUpperCase()); }); });

  /* ---------- Chip filters for card grids ---------- */
  NV.$$('[data-chip-filter]').forEach(function (g) {
    var grid = document.querySelector(g.getAttribute('data-chip-filter'));
    g.addEventListener('nv:chip', function (e) {
      var v = e.detail.on ? e.detail.value : '';
      if (!e.detail.on) { var all = g.querySelector('[data-chip-toggle=""]'); if (all) { all.setAttribute('aria-pressed', 'true'); all.classList.add('is-active'); } }
      NV.$$('[data-cat]', grid).forEach(function (c) { c.hidden = !!v && c.getAttribute('data-cat') !== v; });
    });
  });

  /* ---------- Country, language and currency preferences ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-apply-locale]'); if (!b) return;
    e.preventDefault();
    var box = b.closest('[data-locale-form]');
    NV.$$('[data-pref]', box).forEach(function (s) { NV.cookie(s.getAttribute('data-pref'), s.value); });
    NV.toast('Preferences saved. Updating the page...', 'success', 1500);
    var u = new URL(location.href); u.searchParams.delete('lang');
    setTimeout(function () { location.href = u.toString(); }, 300);
  });

  /* ---------- Simple client-side filter for static lists ---------- */
  NV.$$('[data-list-filter]').forEach(function (inp) {
    var target = document.querySelector(inp.getAttribute('data-list-filter'));
    var counter = inp.getAttribute('data-count') ? document.querySelector(inp.getAttribute('data-count')) : null;
    inp.addEventListener('input', function () {
      var q = norm(inp.value), n = 0;
      NV.$$('[data-filter-text]', target).forEach(function (el) { var show = norm(el.getAttribute('data-filter-text')).indexOf(q) !== -1; el.hidden = !show; if (show) n++; });
      if (counter) counter.textContent = n;
      var empty = target.parentNode.querySelector('[data-filter-empty]'); if (empty) empty.hidden = n !== 0;
    });
  });

  /* ---------- Service worker (PWA) ---------- */
  if ('serviceWorker' in navigator && C.sw && location.protocol === 'https:') {
    window.addEventListener('load', function () { navigator.serviceWorker.register(C.sw, { scope: (C.base || '') + '/' }).catch(function () {}); });
  }
  window.addEventListener('offline', function () { NV.toast('You are offline. Pages you have opened may still be available.', 'warning'); });
  window.addEventListener('online', function () { NV.toast('You are back online.', 'success', 2500); });
})();
