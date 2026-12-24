/* NESVRA platform behaviour shared by the public site, authentication and workspaces:
   central configuration (settings, geography, modules, CMS text, announcements) applied on every page,
   authentication flows, 2-step setup, passkeys, secure actions, the country picker and local exports.
   Configuration documents are read with NV.db.cfg(); administrators change them from /admin. */
(function () {
  'use strict';
  var NV = window.NV, C = NV.config || {}, $ = NV.$, $$ = NV.$$, esc = NV.esc;
  var page = document.body;
  var isWs = page.classList.contains('ws-body');

  /* ---------- Helpers ---------- */
  function download(name, text, type) {
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['﻿' + text], { type: type || 'text/csv;charset=utf-8' }));
    a.download = name; document.body.appendChild(a); a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 400);
  }
  function csv(rows) { return rows.map(function (r) { return r.map(function (v) { v = String(v == null ? '' : v).replace(/\s+/g, ' ').trim(); return /[",\n]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v; }).join(','); }).join('\r\n'); }
  function session() { try { return JSON.parse(sessionStorage.getItem('nv_session') || 'null'); } catch (e) { return null; } }
  function setSession(s) { try { if (s) sessionStorage.setItem('nv_session', JSON.stringify(s)); else sessionStorage.removeItem('nv_session'); } catch (e) {} }
  function qs(name) { try { return new URL(location.href).searchParams.get(name); } catch (e) { return null; } }
  NV.session = session;

  /* ---------- Header behaviour ---------- */
  var hdr = $('[data-site-header]');
  if (hdr) { var onScroll = function () { hdr.classList.toggle('is-scrolled', window.scrollY > 8); }; window.addEventListener('scroll', onScroll, { passive: true }); onScroll(); }
  var s0 = session();
  if (s0 && s0.email) {
    $$('[data-account-link]').forEach(function (a) { a.href = NV.url('/workspaces'); var l = a.querySelector('[data-account-label]'); if (l) l.textContent = 'My account'; });
    $$('[data-register-link]').forEach(function (a) { a.hidden = true; });
  }
  $$('[data-signout]').forEach(function (a) { a.addEventListener('click', function () { setSession(null); NV.db.log('session', 'signed out'); }); });
  $$('[data-greet]').forEach(function (h) { var hr = new Date().getHours(); h.textContent = (hr < 12 ? 'Good morning, ' : hr < 18 ? 'Good afternoon, ' : 'Good evening, ') + h.getAttribute('data-greet'); });
  $$('[data-local-date]').forEach(function (t) { t.textContent = new Date().toLocaleString(); });

  /* ---------- Announcement (CMS) ---------- */
  (function () {
    var bar = $('#announce-bar'); if (!bar) return;
    var a = NV.db.cfg('announcement', null), now = Date.now();
    var def = { text: 'Going away? Install a travel eSIM before you fly and land connected.', link: '/esim', label: 'Shop eSIM plans', active: true };
    if (a && a.text) { a.active = a.active !== false && (!a.start || Date.parse(a.start) <= now) && (!a.end || Date.parse(a.end) >= now); } else a = def;
    if (!a.active || NV.store.get('nv_dismiss_announce-bar')) return;
    bar.querySelector('[data-announce-text]').textContent = a.text;
    var l = bar.querySelector('[data-announce-link]'); if (a.link && /^\/[^\/]/.test(a.link)) { l.href = NV.url(a.link); l.textContent = a.label || 'Learn more'; } else l.hidden = true;
    bar.hidden = false;
  })();

  /* ---------- Settings applied everywhere (admin and user settings forms) ---------- */
  function S(group) { return NV.store.get('nv_settings_' + group, {}) || {}; }
  NV.applySettings = function () {
    var root = document.documentElement;
    var br = S('branding'), hex = /^#[0-9a-f]{6}$/i;
    if (hex.test(br.primary || '')) { root.style.setProperty('--purple', br.primary); root.style.setProperty('--primary', br.primary); root.style.setProperty('--link', br.primary); }
    if (hex.test(br.accent || '')) { root.style.setProperty('--emerald', br.accent); root.style.setProperty('--accent', br.accent); }
    var mt = S('maintenance');
    var mb = $('.maint-bar');
    if (mt.maintenance_on && !isWs) {
      if (!mb) { mb = document.createElement('div'); mb.className = 'maint-bar'; mb.setAttribute('role', 'status'); document.body.insertBefore(mb, document.body.firstChild); }
      mb.textContent = (mt.message || 'We are making improvements and will be back shortly.') + (mt.window ? ' (' + mt.window + ')' : '') + ' New orders are paused.';
      $$('[data-add-cart], [data-place-order], [data-go-checkout]').forEach(function (b) { b.disabled = true; b.title = 'New orders are paused during maintenance'; });
    } else if (mb) mb.remove();
    var seo = S('seo');
    if (seo.index_site === false && !$('meta[name="robots"][data-nv]')) { var m = $('meta[name="robots"]'); if (m) m.setAttribute('content', 'noindex,nofollow'); }
    if (seo.title_suffix && document.title.indexOf(' | NESVRA Global') !== -1) document.title = document.title.replace(' | NESVRA Global', seo.title_suffix);
    var sp = S('security_policies');
    if (+sp.password_min >= 8) $$('[data-password]').forEach(function (f) { f.setAttribute('minlength', sp.password_min); });
    var g = S('global');
    if (g.guest_checkout === false && /\/checkout$/.test(location.pathname) && !session()) location.replace(NV.url('/login', { next: '/checkout' }));
    if (+g.max_cart > 0) NV.maxCart = +g.max_cart;
    var pv = S('privacy');
    if (pv.analytics != null) { var c = NV.store.get('nv_consent', { necessary: true }); c.analytics = !!pv.analytics; NV.store.set('nv_consent', c); }
  };
  NV.applySettings();

  /* Staff session timeout from the security policy (workspaces only, only when an administrator set one). */
  (function () {
    var mins = +S('security_policies').session_minutes;
    if (!isWs || !(mins > 0)) return;
    var t, reset = function () { clearTimeout(t); t = setTimeout(function () { setSession(null); location.href = NV.url('/session-expired', { next: location.pathname }); }, mins * 60000); };
    ['click', 'keydown', 'scroll', 'mousemove'].forEach(function (ev) { document.addEventListener(ev, NV.debounce(reset, 500), { passive: true }); }); reset();
  })();

  /* ---------- Geography, languages and currencies (admin controlled) ---------- */
  var GEO = NV.db.cfg('geo', { off: [] });
  function geoOff(k) { return (GEO.off || []).indexOf(k) !== -1; }
  $$('select[data-pref="nv_country"], select[data-country-picker]').forEach(function (s) { $$('option', s).forEach(function (o) { if (o.value && o.value !== 'GLOBAL' && geoOff('country:' + o.value) && !o.selected) o.remove(); }); });
  $$('select[data-pref="nv_lang"]').forEach(function (s) { $$('option', s).forEach(function (o) { if (geoOff('lang:' + o.value) && !o.selected) o.remove(); }); });
  $$('select[data-pref="nv_currency"]').forEach(function (s) { $$('option', s).forEach(function (o) { if (geoOff('cur:' + o.value) && !o.selected) o.remove(); }); });
  $$('[data-geo-toggle]').forEach(function (sw) {
    var k = sw.getAttribute('data-geo-toggle'); sw.checked = !geoOff(k);
    sw.addEventListener('change', function () {
      var want = sw.checked; sw.checked = !want; // stays unchanged unless verification succeeds
      NV.guard('module_change', function () {
        sw.checked = want;
        var g = NV.db.cfg('geo', { off: [] }); g.off = (g.off || []).filter(function (x) { return x !== k; }); if (!sw.checked) g.off.push(k);
        NV.db.setCfg('geo', g); GEO = g; countGeo();
        NV.toast('<strong>' + esc(sw.getAttribute('aria-label').replace(/ enabled$/, '').replace(/^Show /, '')) + '</strong> ' + (sw.checked ? 'enabled' : 'switched off') + ' across the platform.', sw.checked ? 'success' : 'warning');
      });
    });
  });
  function countGeo() { ['country', 'cur'].forEach(function (p) { var el = $('[data-geo-count="' + p + '"]'); if (el) el.textContent = $$('[data-geo-toggle^="' + p + ':"]').filter(function (x) { return x.checked; }).length; }); }
  countGeo();
  $$('[data-continent-filter]').forEach(function (s) { var body = $(s.getAttribute('data-continent-filter')); s.addEventListener('change', function () { $$('tr', body).forEach(function (r) { r.style.display = !s.value || r.getAttribute('data-continent') === s.value ? '' : 'none'; }); }); });
  $$('[data-geo-export]').forEach(function (b) { b.addEventListener('click', function () {
    var tbl = b.closest('.ws-content').querySelectorAll('table'), t = tbl[tbl.length - 1], rows = [];
    $$('tr', t).forEach(function (r) { if (r.style.display === 'none' || r.hidden) return; rows.push($$('th,td', r).map(function (c) { var cb = c.querySelector('input[type=checkbox]'); return cb ? (cb.checked ? 'yes' : 'no') : c.textContent; })); });
    download(b.getAttribute('data-geo-export') + '-' + new Date().toISOString().slice(0, 10) + '.csv', csv(rows)); NV.toast('Exported ' + (rows.length - 1) + ' rows.', 'success');
  }); });

  /* ---------- Country picker: searchable list with flags (enhances a normal select) ---------- */
  var flagUrl = function (cc) { return (C.base || '') + '/assets/img/flags/' + String(cc).toLowerCase() + '.svg'; };
  NV.countryPicker = function (sel) {
    if (sel.__cp || sel.multiple) return; sel.__cp = true;
    var wrap = document.createElement('div'); wrap.className = 'cp';
    sel.parentNode.insertBefore(wrap, sel); wrap.appendChild(sel); sel.classList.add('sr-only'); sel.tabIndex = -1; sel.setAttribute('aria-hidden', 'true');
    var lbl = sel.id ? document.querySelector('label[for="' + sel.id + '"]') : null;
    var btn = document.createElement('button'); btn.type = 'button'; btn.className = 'cp-btn'; btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false');
    if (lbl) { lbl.setAttribute('for', ''); lbl.id = lbl.id || sel.id + '-lbl'; btn.setAttribute('aria-labelledby', lbl.id + ' ' + sel.id + '-cpv'); }
    wrap.insertBefore(btn, sel);
    var pop = document.createElement('div'); pop.className = 'cp-pop'; pop.hidden = true;
    pop.innerHTML = '<input type="search" placeholder="Search countries" aria-label="Search countries" autocomplete="off"><ul class="cp-list" role="listbox" id="' + sel.id + '-cpl"></ul>';
    wrap.appendChild(pop);
    var inp = pop.querySelector('input'), list = pop.querySelector('ul'), active = -1;
    function label() { var o = sel.options[sel.selectedIndex]; var v = o ? o.value : ''; btn.innerHTML = (v && /^[A-Z]{2}$/.test(v) ? '<img class="flag" src="' + flagUrl(v) + '" alt="">' : '<i class="ri-global-line" aria-hidden="true"></i>') + '<span class="cp-label" id="' + sel.id + '-cpv">' + esc(o ? o.text : 'Choose country') + '</span><i class="ri-arrow-down-s-line" aria-hidden="true"></i>'; }
    function render() {
      var q = inp.value.trim().toLowerCase(), html = '', group = '';
      $$('option', sel).forEach(function (o, i) {
        if (!o.value && !q) return;
        if (q && o.text.toLowerCase().indexOf(q) === -1 && o.value.toLowerCase() !== q) return;
        var g = o.parentNode.tagName === 'OPTGROUP' ? o.parentNode.label : '';
        if (g !== group && !q) { html += '<li class="cp-group" role="presentation">' + esc(g) + '</li>'; group = g; }
        html += '<li role="option" data-i="' + i + '" aria-selected="' + (o.selected ? 'true' : 'false') + '">' + (/^[A-Z]{2}$/.test(o.value) ? '<img class="flag" src="' + flagUrl(o.value) + '" alt="" loading="lazy">' : '<i class="ri-global-line" aria-hidden="true"></i>') + '<span>' + esc(o.text) + '</span>' + (/^[A-Z]{2}$/.test(o.value) ? '<small>' + o.value + '</small>' : '') + '</li>';
      });
      list.innerHTML = html || '<li class="cp-group">No countries match</li>'; active = -1;
    }
    function open() { pop.hidden = false; btn.setAttribute('aria-expanded', 'true'); inp.value = ''; render(); inp.focus(); var s = list.querySelector('[aria-selected="true"]'); if (s) s.scrollIntoView({ block: 'nearest' }); }
    function close(focus) { pop.hidden = true; btn.setAttribute('aria-expanded', 'false'); if (focus) btn.focus(); }
    function pick(i) { sel.selectedIndex = +i; sel.dispatchEvent(new Event('change', { bubbles: true })); label(); close(true); NV.validateField && sel.closest('.field') && NV.validateField(sel); }
    btn.addEventListener('click', function () { pop.hidden ? open() : close(); });
    inp.addEventListener('input', render);
    inp.addEventListener('keydown', function (e) {
      var items = $$('[role=option]', list);
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(0, Math.min(items.length - 1, active + (e.key === 'ArrowDown' ? 1 : -1))); items.forEach(function (x, k) { x.classList.toggle('is-active', k === active); }); if (items[active]) items[active].scrollIntoView({ block: 'nearest' }); }
      else if (e.key === 'Enter') { e.preventDefault(); if (items[active] || items.length === 1) pick((items[active] || items[0]).getAttribute('data-i')); }
      else if (e.key === 'Escape') { e.stopPropagation(); close(true); }
    });
    list.addEventListener('click', function (e) { var li = e.target.closest('[role=option]'); if (li) pick(li.getAttribute('data-i')); });
    document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) close(); });
    sel.addEventListener('change', label);
    label();
  };
  $$('select[data-country-picker]').forEach(NV.countryPicker);

  /* Keep the phone dialling code in step with the chosen country. */
  $$('select[data-dial-for]').forEach(function (d) {
    var c = document.getElementById(d.getAttribute('data-dial-for')); if (!c) return;
    c.addEventListener('change', function () { if (c.value && d.querySelector('option[value="' + c.value + '"]')) d.value = c.value; });
  });

  /* ---------- Password strength ---------- */
  $$('[data-pw-meter]').forEach(function (m) {
    var inp = document.getElementById(m.getAttribute('data-pw-meter')), bar = m.querySelector('span'), txt = m.querySelector('small');
    if (!inp) return;
    inp.addEventListener('input', function () {
      var v = inp.value, s = 0;
      if (v.length >= 10) s++; if (v.length >= 14) s++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
      var lv = [['', '0%', 'var(--danger)'], ['Weak', '25%', 'var(--danger)'], ['Fair', '50%', 'var(--warning)'], ['Good', '75%', 'var(--info)'], ['Strong', '90%', 'var(--success)'], ['Very strong', '100%', 'var(--success)']][v ? s : 0];
      bar.style.setProperty('--pw', lv[1]); bar.style.setProperty('--pw-c', lv[2]); txt.textContent = v ? 'Password strength: ' + lv[0] : '';
    });
  });

  /* ---------- Authentication flows ---------- */
  function otpValue(form) { return $$('.otp-inputs input', form).map(function (i) { return i.value; }).join(''); }
  function fail(form, msg) { var p = form.querySelector('[data-fail-panel]'); if (p) { p.innerHTML = '<div class="notice notice-warning" role="alert"><i class="ri-error-warning-line" aria-hidden="true"></i><div><p>' + msg + '</p></div></div>'; p.hidden = false; } else NV.toast(msg, 'warning'); }
  var otpMethod = 'totp';
  $$('[data-otp-method]').forEach(function (b) { b.addEventListener('click', function () {
    otpMethod = b.getAttribute('data-otp-method');
    $$('[data-otp-method]').forEach(function (x) { var on = x === b; x.classList.toggle('is-active', on); x.setAttribute('aria-pressed', on); });
    var f = $('form[data-otp]'); if (f) f.setAttribute('data-channel', otpMethod);
    var r = $('[data-otp-resend]'); if (r) r.hidden = otpMethod === 'totp';
  }); });
  (function () {
    var exp = $('[data-otp-expiry]'), rs = $('[data-otp-resend]'); if (!exp && !rs) return;
    var S2 = C.security || {}, ttl = (S2.otp_ttl_seconds || 300) * 1000, cd = (S2.otp_resend_seconds || 30) * 1000;
    var expires = Date.now() + ttl, resendAt = Date.now() + cd;
    var f = $('form[data-otp]'); if (rs && f && f.getAttribute('data-channel') === 'totp') rs.hidden = true;
    function tick() {
      var l = Math.max(0, Math.round((expires - Date.now()) / 1000)), r = Math.max(0, Math.round((resendAt - Date.now()) / 1000));
      if (exp) exp.textContent = l ? 'Code expires in ' + Math.floor(l / 60) + ':' + ('0' + l % 60).slice(-2) : 'This code has expired. Request a new one.';
      if (rs) { rs.disabled = r > 0; rs.textContent = r ? 'Request a new code in ' + r + 's' : 'Request a new code'; }
    }
    tick(); setInterval(tick, 1000);
    if (rs) rs.addEventListener('click', function () {
      var ch = (f && f.getAttribute('data-channel')) || 'email';
      NV.api.call('auth.code.resend', { channel: ch }).then(function (r) {
        if (r.ok) { expires = Date.now() + ttl; resendAt = Date.now() + cd; NV.toast('A new code has been requested.', 'info', 3000); tick(); }
        else fail(f, NV.esc(r.error.message));
      });
    });
  })();
  var attempts = 0;
  $$('form[data-auth]').forEach(function (form) {
    form.addEventListener('nv:valid', function (e) {
      e.preventDefault();
      var kind = form.getAttribute('data-auth'), data = NV.formData(form), next = form.getAttribute('data-next'), btn = form.querySelector('[type=submit]');
      var ep = { login: 'auth.login', register: 'auth.register', verify: 'auth.verify', 'two-factor': 'auth.verify', 'send-code': 'auth.code.resend', recovery: 'auth.recovery', forgot: 'auth.password.forgot', reset: 'auth.password.reset', link: 'auth.oauth.link' }[kind];
      if (kind === 'verify' || kind === 'two-factor') data = { code: otpValue(form), channel: form.getAttribute('data-channel') };
      if (kind === 'recovery') data = { code: (form.querySelector('[name=code]') || {}).value };
      if (btn) btn.classList.add('is-loading');
      NV.api.call(ep, data).then(function (r) {
        if (btn) btn.classList.remove('is-loading');
        if (!r.ok) {
          if (r.error && r.error.code === 'service_unavailable') { fail(form, '<strong>Sign-in is not available right now.</strong> Please try again later.'); return; }
          if (kind === 'verify' || kind === 'two-factor') { attempts++; var left = ((C.security || {}).otp_max_attempts || 5) - attempts; $$('.otp-inputs input', form).forEach(function (i) { i.value = ''; }); var fi = form.querySelector('.otp-inputs input'); if (fi) fi.focus();
            fail(form, left > 0 ? esc(r.error.message) + ' ' + left + (left === 1 ? ' attempt' : ' attempts') + ' left.' : 'Too many incorrect codes. For your security, try again in 15 minutes or use a recovery code.');
            if (left <= 0 && btn) btn.disabled = true; return; }
          fail(form, esc((r.error && r.error.message) || 'Something went wrong. Please try again.')); return;
        }
        if (kind === 'login') {
          setSession({ email: data.email, at: Date.now(), verified: false }); NV.db.log('session', 'signed in');
          location.href = NV.trustedDevice() ? next : NV.url('/two-factor', { next: (new URL(next, location.href)).pathname.replace(C.base || '', '') || '/workspaces' }); return;
        }
        if (kind === 'register') { setSession({ email: data.email, name: (data.first || '') + ' ' + (data.last || ''), at: Date.now(), verified: false }); NV.db.put('profile', { id: 'me', first: data.first, last: data.last, email: data.email, country: data.country }); }
        if (kind === 'two-factor') { var s = session() || {}; s.verified = true; setSession(s); if (form.querySelector('[name=trust_device]:checked')) NV.store.set('nv_trusted_until', Date.now() + ((C.security || {}).trusted_device_days || 30) * 864e5); NV.db.log('session', '2-step verification passed'); }
        if (kind === 'forgot') { var sp = form.querySelector('[data-success-panel]'); if (sp) { sp.hidden = false; sp.focus(); } return; }
        if (kind === 'send-code') NV.toast('Code requested. Enter it on the next screen.', 'info', 3000);
        if (next) location.href = next;
      });
    });
  });
  $$('[data-auth-email]').forEach(function (el) { var s = session(); if (s && s.email) el.textContent = s.email; });

  /* ---------- Passkeys (WebAuthn needs a server challenge from the identity service) ---------- */
  $$('[data-passkey]').forEach(function (b) { b.addEventListener('click', function () {
    if (!window.PublicKeyCredential) { NV.toast('This browser does not support passkeys. Use your password and a verification code instead.', 'warning', 7000); return; }
    var purpose = b.getAttribute('data-passkey');
    NV.api.call('auth.passkeys.options', { purpose: purpose }).then(function (r) {
      if (!r.ok || !r.data || !r.data.challenge) { NV.toast('<strong>Passkeys are not available right now.</strong> Please use your password' + (purpose === 'login' ? ' and verification code.' : '.'), 'warning', 7000); return; }
      // WebAuthn options arrive with base64url-encoded binary fields; responses go back the same way.
      var b64 = function (str) { str = String(str).replace(/-/g, '+').replace(/_/g, '/'); while (str.length % 4) str += '='; return Uint8Array.from(atob(str), function (c) { return c.charCodeAt(0); }); };
      var enc = function (buf) { if (!buf) return null; var s2 = '', a = new Uint8Array(buf); for (var i = 0; i < a.length; i++) s2 += String.fromCharCode(a[i]); return btoa(s2).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, ''); };
      var opts = r.data; opts.challenge = b64(opts.challenge);
      if (opts.user && opts.user.id) opts.user.id = b64(opts.user.id);
      ['allowCredentials', 'excludeCredentials'].forEach(function (k) { if (opts[k]) opts[k] = opts[k].map(function (c) { return Object.assign({}, c, { id: b64(c.id) }); }); });
      (purpose === 'register' ? navigator.credentials.create({ publicKey: opts }) : navigator.credentials.get({ publicKey: opts })).then(function (cred) {
        var res = cred.response;
        return NV.api.call('auth.passkeys.verify', { purpose: purpose, id: cred.id, raw_id: enc(cred.rawId), type: cred.type, response: {
          client_data_json: enc(res.clientDataJSON), attestation_object: enc(res.attestationObject), authenticator_data: enc(res.authenticatorData),
          signature: enc(res.signature), user_handle: enc(res.userHandle), transports: res.getTransports ? res.getTransports() : [] } });
      }).then(function (v) {
        if (v && v.ok) { NV.toast('Passkey ' + (purpose === 'register' ? 'added.' : 'accepted.'), 'success'); if (purpose === 'login') location.href = NV.url('/workspaces'); }
        else if (v) NV.toast('<strong>That passkey could not be verified.</strong> Please try again or use your password.', 'warning', 7000);
      }).catch(function () { NV.toast('Passkey request was cancelled.', 'info'); });
    });
  }); });

  /* ---------- Secure actions: step-up first, then the backend decides ---------- */
  $$('[data-secure-action], [data-reveal-code]').forEach(function (b) { b.addEventListener('click', function (e) {
    e.preventDefault();
    var ep = b.getAttribute('data-secure-action') || 'orders.codes.reveal';
    NV.guard(b.getAttribute('data-stepup'), function () {
      NV.api.call(ep, { record: b.getAttribute('data-record') || b.getAttribute('data-reveal-code') || '' }).then(function (r) {
        if (!r.ok) { NV.serviceNotice(ep); return; }
        if (r.data && r.data.code) { var m = b.parentNode.querySelector('.mask'); if (m) m.textContent = r.data.code; }
        NV.toast('Done.', 'success');
      });
    });
  }); });

  /* ---------- Local report exports (built from the figures on the page) ---------- */
  function exportPage(name) {
    var rows = [['Section', 'Label', 'Value']];
    $$('.ws-content .kpi').forEach(function (k) { var l = k.querySelector('.kpi-label'), v = k.querySelector('.kpi-value'); if (l && v) rows.push(['Summary', l.textContent.trim(), v.textContent.trim()]); });
    $$('.ws-content canvas[aria-label]').forEach(function (c) { rows.push(['Chart', c.getAttribute('aria-label').split('.')[0], c.getAttribute('aria-label').split('. ').slice(1).join('; ')]); });
    $$('.ws-content table').forEach(function (t) { var cap = (t.querySelector('caption') || {}).textContent || 'Table'; $$('tbody tr', t).forEach(function (r) { if (r.hidden) return; rows.push([cap.trim(), $$('td,th', r).map(function (c) { return c.textContent.trim(); }).join(' | '), '']); }); });
    download(name + '-' + new Date().toISOString().slice(0, 10) + '.csv', csv(rows));
    NV.db.log('report:' + name, 'exported'); NV.toast('Report exported with ' + (rows.length - 1) + ' rows.', 'success');
  }
  $$('[data-export-report], [data-generate-report]').forEach(function (b) { b.addEventListener('click', function (e) { e.preventDefault(); exportPage(b.getAttribute('data-export-report') || b.getAttribute('data-generate-report')); }); });

  /* ---------- Branding, permissions and navigation labels ---------- */
  $$('[data-publish-branding]').forEach(function (b) { b.addEventListener('click', function () {
    var f = b.closest('form'), d = NV.formData(f); $$('input[type=color], input[id^="br-"]', f).forEach(function (i) { d[i.id] = i.value; });
    NV.db.setCfg('tenant_branding', d); NV.toast('Branding saved and applied to your storefront settings.', 'success');
  }); });
  $$('[data-save-permissions]').forEach(function (b) { b.addEventListener('click', function () {
    NV.guard('role_change', function () {
      var m = {}; $$('input[type=checkbox]', b.closest('.card')).forEach(function (c, i) { m[c.name || c.id || i] = c.checked; });
      NV.db.setCfg('permissions_' + (C.env || 'ws'), m); NV.toast('Permissions saved. They apply to every member with that role.', 'success');
    });
  }); });
  (function () {
    var labels = NV.db.cfg('nav_labels', {});
    Object.keys(labels).forEach(function (href) { $$('.site-header a[href$="' + href + '"] strong, .drawer a[href$="' + href + '"]').forEach(function (el) { if (labels[href]) { var ic = el.querySelector('i'); el.textContent = labels[href]; if (ic) el.insertBefore(ic, el.firstChild); } }); });
    var mgr = $('[data-nav-manager]'); if (!mgr) return;
    $$('[data-nav-label]', mgr).forEach(function (i) { i.value = labels[i.getAttribute('data-nav-label')] || ''; });
    $('[data-nav-save]').addEventListener('click', function () { var o = {}; $$('[data-nav-label]', mgr).forEach(function (i) { if (i.value.trim()) o[i.getAttribute('data-nav-label')] = i.value.trim().slice(0, 40); }); NV.db.setCfg('nav_labels', o); NV.toast('Navigation labels saved.', 'success'); });
    $('[data-nav-reset]').addEventListener('click', function () { NV.db.setCfg('nav_labels', {}); $$('[data-nav-label]', mgr).forEach(function (i) { i.value = ''; }); NV.toast('Navigation restored to defaults.', 'success'); });
  })();

  /* ---------- CMS: homepage sections and page text ---------- */
  (function () {
    var H = NV.db.cfg('home', null), P = NV.db.cfg('pages', {});
    var secs = $$('[data-home-section]');
    if (secs.length && H) {
      var parent = secs[0].parentNode, order = H.order || [];
      order.forEach(function (k) { var el = parent.querySelector('[data-home-section="' + k + '"]'); if (el) parent.appendChild(el); });
      (H.hidden || []).forEach(function (k) { var el = parent.querySelector('[data-home-section="' + k + '"]'); if (el) el.hidden = true; });
      Object.keys(H.text || {}).forEach(function (k) { var el = $('[data-cms-home="' + k + '"]'); if (el && H.text[k]) el.textContent = H.text[k]; });
    }
    $$('[data-cms-page]').forEach(function (s) { var o = P[s.getAttribute('data-cms-page')]; if (!o) return; $$('[data-cms-field]', s).forEach(function (f) { var v = o[f.getAttribute('data-cms-field')]; if (v) f.textContent = v; }); });
    var mgr = $('[data-home-manager]'); if (!mgr) return;
    var list = mgr.querySelector('ol'), H2 = H || { order: [], hidden: [], text: {} };
    (H2.order || []).forEach(function (k) { var li = list.querySelector('[data-sec="' + k + '"]'); if (li) list.appendChild(li); });
    $$('[data-sec]', list).forEach(function (li) { li.querySelector('[data-sec-on]').checked = (H2.hidden || []).indexOf(li.getAttribute('data-sec')) === -1; });
    function number() { $$('[data-sec]', list).forEach(function (li, i) { li.querySelector('[data-sec-n]').textContent = ('0' + (i + 1)).slice(-2); }); }
    number();
    list.addEventListener('click', function (e) {
      var up = e.target.closest('[data-sec-up]'), dn = e.target.closest('[data-sec-down]'); if (!up && !dn) return;
      var li = e.target.closest('[data-sec]');
      if (up && li.previousElementSibling) list.insertBefore(li, li.previousElementSibling);
      if (dn && li.nextElementSibling) list.insertBefore(li.nextElementSibling, li);
      number(); (up || dn).focus();
    });
    var tf = $('[data-home-text]');
    if (tf) Object.keys(H2.text || {}).forEach(function (k) { var i = tf.querySelector('[name="' + k + '"]'); if (i) i.value = H2.text[k]; });
    $('[data-home-publish]').addEventListener('click', function () {
      NV.guard('module_change', function () {
        var doc = { order: $$('[data-sec]', list).map(function (l) { return l.getAttribute('data-sec'); }), hidden: $$('[data-sec]', list).filter(function (l) { return !l.querySelector('[data-sec-on]').checked; }).map(function (l) { return l.getAttribute('data-sec'); }), text: tf ? NV.formData(tf) : {} };
        NV.db.setCfg('home', doc); NV.toast('Homepage published. Open the homepage to see the changes.', 'success');
      });
    });
    $('[data-home-reset]').addEventListener('click', function () { NV.db.setCfg('home', null); NV.toast('Homepage restored to the default layout.', 'success'); setTimeout(function () { location.reload(); }, 600); });
    var pf = $('[data-page-text]');
    if (pf) {
      var key = pf.querySelector('[name=key]'), load = function () { var o = P[key.value] || {}; pf.querySelector('[name=title]').value = o.title || ''; pf.querySelector('[name=lead]').value = o.lead || ''; };
      key.addEventListener('change', load); load();
      pf.querySelector('[data-page-save]').addEventListener('click', function () { P[key.value] = { title: pf.querySelector('[name=title]').value.trim(), lead: pf.querySelector('[name=lead]').value.trim() }; NV.db.setCfg('pages', P); NV.toast('Page text saved for ' + esc(key.value) + '.', 'success'); });
    }
  })();
  /* Announcement form in /admin/banners writes the live announcement. */
  document.addEventListener('nv:saved', function (e) {
    var f = e.detail.form; if (!f) return;
    if (f.getAttribute('data-collection') === 'announcement') { var d = NV.formData(f); NV.db.setCfg('announcement', { text: d.text, link: d.link, label: 'Learn more', start: d.start, end: d.end, active: true }); }
  });

  /* ---------- Translations export and import check (admin) ---------- */
  (function () {
    var data = $('#i18n-data'); if (!data) return;
    var D = JSON.parse(data.textContent);
    $$('[data-i18n-export]').forEach(function (b) { b.addEventListener('click', function () {
      var l = b.getAttribute('data-i18n-export'), rows = [['key', 'english', 'translation']];
      Object.keys(D.ui.en).forEach(function (k) { rows.push([k, D.ui.en[k], (D.ui[l] || {})[k] || '']); });
      Object.keys(D.ws).forEach(function (k) { rows.push(['ws:' + k, k, l === 'en' ? k : (D.ws[k][l] || '')]); });
      download('nesvra-translations-' + l + '.csv', csv(rows)); NV.toast('Exported ' + (rows.length - 1) + ' strings.', 'success');
    }); });
    var imp = $('[data-i18n-import]'), out = $('[data-i18n-report]');
    if (imp) imp.addEventListener('change', function () {
      var f = imp.files[0]; if (!f) return;
      if (!/\.csv$/i.test(f.name)) { out.innerHTML = '<div class="notice notice-warning"><p>Choose a .csv file.</p></div>'; return; }
      var r = new FileReader(); r.onload = function () {
        var lines = String(r.result).replace(/^﻿/, '').split(/\r?\n/).filter(Boolean), head = lines.shift() || '', ok = 0, empty = 0, ph = 0, unknown = 0;
        if (!/^key,english,translation/i.test(head)) { out.innerHTML = '<div class="notice notice-warning"><p>The first row must be <code>key,english,translation</code>.</p></div>'; return; }
        lines.forEach(function (ln) { var m = ln.match(/^([^,]+),(".*?"|[^,]*),(.*)$/); if (!m) { unknown++; return; } var k = m[1], en = m[2].replace(/^"|"$/g, ''), tr = m[3].replace(/^"|"$/g, '');
          var known = k.indexOf('ws:') === 0 ? D.ws[k.slice(3)] : D.ui.en[k]; if (!known) { unknown++; return; } if (!tr.trim()) { empty++; return; }
          var p1 = (en.match(/\{[a-z_]+\}/g) || []).sort().join(), p2 = (tr.match(/\{[a-z_]+\}/g) || []).sort().join(); if (p1 !== p2) { ph++; return; } ok++; });
        out.innerHTML = '<div class="notice ' + (empty || ph || unknown ? 'notice-warning' : 'notice-success') + '"><p><strong>' + ok + ' strings ready.</strong> ' + empty + ' empty, ' + ph + ' with placeholder mismatches, ' + unknown + ' unknown keys. Fix the reported rows, then send the file to the localisation team for publishing.</p></div>';
      }; r.readAsText(f);
    });
  })();

  /* ---------- 2-step verification setup ---------- */
  (function () {
    var wz = $('[data-twofa-setup]'); if (!wz) return;
    var st = NV.db.cfg('twofa', null);
    function status() { var s = NV.db.cfg('twofa', null), b = $('[data-twofa-status]'), m = $('[data-twofa-method]'); if (b) b.innerHTML = NV.badge(s && s.enabled ? 'Enabled' : 'Disabled'); if (m) m.textContent = s && s.enabled ? s.method : '-'; }
    status();
    var alpha = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567', bytes = new Uint8Array(20); (window.crypto || window.msCrypto).getRandomValues(bytes);
    var secret = '', bits = ''; bytes.forEach(function (b) { bits += ('00000000' + b.toString(2)).slice(-8); }); for (var i = 0; i + 5 <= bits.length; i += 5) secret += alpha[parseInt(bits.substr(i, 5), 2)];
    var acct = ((session() || {}).email) || 'your-account', uri = 'otpauth://totp/NESVRA:' + encodeURIComponent(acct) + '?secret=' + secret + '&issuer=NESVRA&algorithm=SHA1&digits=6&period=30';
    var sec = $('[data-totp-secret]'); if (sec) sec.textContent = secret.replace(/(.{4})/g, '$1 ').trim();
    var qr = $('[data-totp-qr]'); if (qr && window.qrcode) { var q = window.qrcode(0, 'M'); q.addData(uri); q.make(); qr.innerHTML = q.createSvgTag({ cellSize: 4, margin: 2, scalable: true }); }
    var cp = $('[data-totp-copy]'); if (cp) cp.addEventListener('click', function () { navigator.clipboard && navigator.clipboard.writeText(secret); NV.toast('Setup key copied.', 'success', 2000); });
    var codes = []; for (var j = 0; j < 8; j++) { var a = new Uint8Array(4); crypto.getRandomValues(a); var s = Array.prototype.map.call(a, function (x) { return 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[x % 32]; }).join(''); var b2 = new Uint8Array(4); crypto.getRandomValues(b2); codes.push(s + '-' + Array.prototype.map.call(b2, function (x) { return 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[x % 32]; }).join('')); }
    var rc = $('[data-recovery-codes]'); if (rc) rc.textContent = codes.join('\n');
    var dl = $('[data-recovery-download]'); if (dl) dl.addEventListener('click', function () { download('nesvra-recovery-codes.txt', 'NESVRA recovery codes for ' + acct + '\nEach code works once.\n\n' + codes.join('\n'), 'text/plain;charset=utf-8'); });
    var rcp = $('[data-recovery-copy]'); if (rcp) rcp.addEventListener('click', function () { navigator.clipboard && navigator.clipboard.writeText(codes.join('\n')); NV.toast('Recovery codes copied.', 'success', 2000); });
    var vb = $('[data-totp-verify]');
    if (vb) vb.addEventListener('click', function (e) {
      var c = $('#tf-code'); if (!c || !/^\d{6}$/.test(c.value)) return;
      e.stopImmediatePropagation(); e.preventDefault();
      NV.api.call('auth.stepup.verify', { action: 'two_factor_change', method: 'totp', code: c.value }).then(function (r) { if (r.ok) wz.nvGo(2); else NV.toast(esc(r.error.message), 'warning'); });
    }, true);
    var fin = $('[data-twofa-finish]');
    if (fin) fin.addEventListener('click', function (e) {
      e.preventDefault(); var ack = $('[data-recovery-ack]'); if (ack && !ack.checked) { NV.toast('Confirm that you saved your recovery codes.', 'warning'); ack.focus(); return; }
      var m = (wz.querySelector('[name="m2"]:checked') || {}).value || 'totp';
      NV.api.call('me.2fa.enable', { method: m }).then(function (r) {
        if (!r.ok) { NV.serviceNotice('me.2fa.enable'); return; }
        NV.db.setCfg('twofa', { enabled: true, method: { totp: 'Authenticator app', passkey: 'Passkey', sms: 'Text message', email: 'Email code' }[m] }); status();
        NV.toast('2-step verification is on. You will be asked for a code at sign-in and before sensitive actions.', 'success', 6000);
      });
    });
  })();

  /* ---------- Orders: retry payment and lookup ---------- */
  var retry = $('[data-order-retry]');
  if (retry) { var ref = (($('[data-order-confirm]') || {}).getAttribute || function () {})('data-order-confirm'); var o = NV.store.get('nv_orders', []).filter(function (x) { return x.ref === ref; })[0];
    if (o && /not completed/i.test(o.status || '')) { retry.hidden = false; retry.addEventListener('click', function () { NV.cart.save(o.items.map(function (i) { return Object.assign({ key: i.slug + '-' + Math.random().toString(36).slice(2, 6), qtyAllowed: true }, i); })); }); } }
  $$('form[data-track-order]').forEach(function (f) { f.addEventListener('nv:valid', function (e) {
    e.preventDefault(); var ref = (f.querySelector('[name=ref]').value || '').trim().toUpperCase();
    var o = NV.store.get('nv_orders', []).filter(function (x) { return x.ref === ref; })[0];
    if (o) { location.href = NV.url('/order/confirmation/' + ref); return; }
    NV.api.call('orders.lookup', { reference: ref, email: f.querySelector('[name=email]').value }, { method: 'GET' }).then(function (r) {
      if (r.ok && r.data && r.data.reference) location.href = NV.url('/order/confirmation/' + r.data.reference);
      else fail(f, '<strong>We couldn\'t find that order.</strong> Check the reference and the email address used for the order.');
    });
  }); });

  /* ---------- Install prompt (PWA) ---------- */
  var deferred = null;
  window.addEventListener('beforeinstallprompt', function (e) {
    if (S('pwa').install_prompt === false) return;
    e.preventDefault(); deferred = e; $$('[data-pwa-install]').forEach(function (b) { b.hidden = false; });
  });
  $$('[data-pwa-install]').forEach(function (b) { b.addEventListener('click', function () { if (!deferred) return; deferred.prompt(); deferred.userChoice.finally(function () { deferred = null; b.hidden = true; }); }); });
  if ('serviceWorker' in navigator) navigator.serviceWorker.addEventListener && navigator.serviceWorker.addEventListener('controllerchange', function () { if (!window.__nvReloaded) { window.__nvReloaded = true; } });
})();

/* Mega menu keyboard support: ArrowDown on a menu button opens it and focuses the first link;
   inside an open panel ArrowDown/ArrowUp move between links, Home/End jump, Escape returns to the button. */
(function () {
  document.addEventListener('keydown', function (e) {
    var btn = e.target.closest && e.target.closest('[data-mega]');
    if (btn && e.key === 'ArrowDown') {
      e.preventDefault();
      var panel = document.getElementById(btn.getAttribute('data-mega'));
      if (panel && !panel.classList.contains('is-open')) btn.click();
      var first = panel && panel.querySelector('a[href], button');
      if (first) first.focus();
      return;
    }
    var open = e.target.closest && e.target.closest('.mega.is-open');
    if (!open) return;
    var links = Array.prototype.slice.call(open.querySelectorAll('a[href], button')).filter(function (x) { return x.offsetParent !== null; });
    var i = links.indexOf(e.target);
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); var n = links[(i + (e.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length]; if (n) n.focus(); }
    else if (e.key === 'Home') { e.preventDefault(); links[0] && links[0].focus(); }
    else if (e.key === 'End') { e.preventDefault(); links[links.length - 1] && links[links.length - 1].focus(); }
    else if (e.key === 'Escape') { var b = document.querySelector('[data-mega="' + open.id + '"]'); open.classList.remove('is-open'); if (b) { b.setAttribute('aria-expanded', 'false'); b.focus(); } }
  }, true);
})();
