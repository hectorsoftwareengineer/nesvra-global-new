/* NESVRA data access layer for the browser.
   Mirrors core/lib/ApiClient.php: one entry point (NV.api.call) with two adapters.
   - local: platform-owned records (profile, settings, CMS, configuration) are kept in a namespaced
            browser store. Operations that need an external service (payments, supplier fulfilment,
            messaging, payouts, bookings, identity checks) return 'service_unavailable'. They are never
            reported as successful.
   - http:  requests go to the configured API base URL with credentials, CSRF and idempotency headers.
   Sensitive values (passwords, PINs, OTPs, card or account numbers, secrets, documents) are never stored. */
(function () {
  'use strict';
  var NV = window.NV = window.NV || {};
  var C = NV.config || {};

  /* Status badge (workspace.js replaces this with the full tone map). */
  if (!NV.badge) NV.badge = function (st) {
    var l = String(st).toLowerCase(), tone = /complet|deliver|active|approv|paid|enabled|verified|operational|success|confirmed/.test(l) ? 'success' : /pending|await|process|review|limited|sandbox/.test(l) ? 'warning' : /fail|reject|declin|disabled|cancel|revoked|not completed/.test(l) ? 'danger' : 'neutral';
    return '<span class="badge badge-' + tone + '"><span class="badge-dot" aria-hidden="true"></span>' + NV.esc(st) + '</span>';
  };

  /* ---------- Local record store (namespaced, size-capped, never holds sensitive fields) ---------- */
  var NS = 'nv_db_';
  NV.db = {
    all: function (col) { return (NV.store.get(NS + col, []) || []).slice(); },
    get: function (col, id) { return NV.db.all(col).filter(function (r) { return String(r.id) === String(id); })[0] || null; },
    put: function (col, rec) {
      var list = NV.db.all(col), clean = NV.db.clean(rec);
      if (!clean.id) clean.id = NV.ref(col.slice(0, 3).toUpperCase());
      clean.updated_at = new Date().toISOString();
      var i = list.findIndex(function (r) { return String(r.id) === String(clean.id); });
      if (i >= 0) list[i] = Object.assign({}, list[i], clean); else { clean.created_at = clean.updated_at; list.unshift(clean); }
      NV.store.set(NS + col, list.slice(0, 500));
      document.dispatchEvent(new CustomEvent('nv:db', { detail: { col: col, rec: clean } }));
      return clean;
    },
    remove: function (col, id) { NV.store.set(NS + col, NV.db.all(col).filter(function (r) { return String(r.id) !== String(id); })); document.dispatchEvent(new CustomEvent('nv:db', { detail: { col: col } })); },
    clean: function (rec) {
      var out = {};
      Object.keys(rec || {}).forEach(function (k) { if (!NV.SENSITIVE.test(k)) out[k] = rec[k]; });
      return out;
    },
    /* Key/value configuration documents (site settings, CMS overrides, geography rules). */
    cfg: function (key, def) { return NV.store.get('nv_cfg_' + key, def); },
    setCfg: function (key, val) { NV.store.set('nv_cfg_' + key, val); document.dispatchEvent(new CustomEvent('nv:cfg', { detail: { key: key, value: val } })); NV.db.log(key, 'updated'); },
    log: function (what, action) {
      var l = NV.store.get('nv_activity_log', []);
      l.unshift({ what: what, action: action, at: new Date().toISOString(), env: C.env || '' });
      NV.store.set('nv_activity_log', l.slice(0, 200));
    }
  };

  /* ---------- External operation detection (same list as api_is_external in PHP) ---------- */
  var EXTERNAL = C.external || [];
  NV.isExternal = function (ep) { ep = String(ep || ''); return EXTERNAL.some(function (p) { return ep.indexOf(p) === 0; }); };

  /* ---------- Truthful result messages for operations that could not run ---------- */
  var MSG = {
    payment: ['We couldn\'t start your payment', 'Your order has not been placed and nothing has been charged. Your cart is saved, so you can try again later.'],
    deposit: ['Funding isn\'t available right now', 'No money has been taken. Wallet funding opens in your market once the payment service is available.'],
    withdrawal: ['Withdrawal not submitted', 'Your balance has not changed and nothing was sent. Please try again later.'],
    transfer: ['Transfer not sent', 'Nothing has left your balance. Transfers are available only where the service is licensed and active.'],
    payout: ['Payout not submitted', 'No payout was created and your balance is unchanged.'],
    travel: ['Live fares aren\'t available right now', 'Nothing has been booked or charged. Please try again shortly.'],
    booking: ['Booking not made', 'Nothing has been booked or charged. Your trip details are kept on this device.'],
    message: ['We couldn\'t send that right now', 'Nothing was sent. Please try again later, or use the Help Centre in the meantime.'],
    newsletter: ['Subscription not completed', 'We couldn\'t add your email right now. Nothing was stored. Please try again later.'],
    ticket: ['Request not sent', 'We couldn\'t submit your request online right now. Your answers are kept on this device. You can also ask Rihana or browse the Help Centre.'],
    kyc: ['Documents not submitted', 'Nothing was uploaded. Verification opens once the identity service is available in your market.'],
    card: ['Card action not completed', 'No card was created or changed.'],
    ledger: ['Not posted to the ledger', 'No balance, refund or journal was changed. Money movements are recorded only by the finance service.'],
    link: ['Payment link not created', 'No link was issued, so no one can pay against it. Payment links open once the payment service is available.'],
    oauth: ['Social sign-in isn\'t available', 'Please sign in with your email and password instead.'],
    generic: ['This service isn\'t available right now', 'Nothing was charged, sent or booked. Please try again later.']
  };
  NV.serviceKind = function (ep) {
    ep = String(ep || '');
    if (/^(payments|checkout|orders\.create|esim\.order|recharge\.send|bills\.pay|bulk\.submit)/.test(ep)) return 'payment';
    if (/deposit|float\.topup/.test(ep)) return 'deposit';
    if (/withdraw/.test(ep)) return 'withdrawal';
    if (/transfer|exchange/.test(ep)) return 'transfer';
    if (/payout/.test(ep)) return 'payout';
    if (/float\.allocate|adjustments|refunds\.decide/.test(ep)) return 'ledger';
    if (/payment_links/.test(ep)) return 'link';
    if (/travel\..*search/.test(ep)) return 'travel';
    if (/travel\..*book/.test(ep)) return 'booking';
    if (/newsletter/.test(ep)) return 'newsletter';
    if (/support\.tickets/.test(ep)) return 'ticket';
    if (/kyc/.test(ep)) return 'kyc';
    if (/^cards\./.test(ep)) return 'card';
    if (/oauth/.test(ep)) return 'oauth';
    if (/notifications|rihana/.test(ep)) return 'message';
    return 'generic';
  };
  NV.serviceMessage = function (ep) { return MSG[NV.serviceKind(ep)] || MSG.generic; };
  NV.serviceNotice = function (ep, extra) {
    var m = NV.serviceMessage(ep);
    NV.toast('<strong>' + NV.esc(m[0]) + '.</strong> ' + NV.esc(m[1]) + (extra ? ' ' + extra : ''), 'warning', 8000);
    return m;
  };
  /* Backwards-compatible name used by older markup (data-preview). */
  NV.previewNotice = function () { NV.serviceNotice('generic'); };

  /* ---------- Adapters ---------- */
  function ok(data) { return Promise.resolve({ ok: true, status: 200, data: data || {}, error: null }); }
  function fail(status, code, message) { return Promise.resolve({ ok: false, status: status, data: null, error: { code: code, message: message } }); }

  var Local = {
    call: function (ep, payload, opts) {
      opts = opts || {};
      if (NV.isExternal(ep)) { var m = NV.serviceMessage(ep); return fail(503, 'service_unavailable', m[0] + '. ' + m[1]); }
      if (/^auth\./.test(ep)) return Local.auth(ep, payload || {});
      if (opts.method === 'GET') return ok({ source: 'local' });
      var col = opts.collection || ep.replace(/\.(create|update|upsert|publish|set|save)$/, '');
      var rec = NV.db.put(col, Object.assign({}, payload || {}, opts.id ? { id: opts.id } : {}));
      NV.db.log(col, opts.action || 'saved');
      return ok({ record: rec, stored: 'local' });
    },
    /* Walkthrough identity flow. Never creates a real account and never sends a message. */
    auth: function (ep, p) {
      if (C.access !== 'walkthrough') return fail(503, 'service_unavailable', MSG.generic[0]);
      if (ep === 'auth.verify' || ep === 'auth.stepup.verify') {
        if (!/^\d{6}$/.test(String(p.code || ''))) return fail(422, 'invalid_code', 'Enter the 6-digit code.');
        if (String(p.code) === '000000') return fail(401, 'incorrect_code', 'That code is not correct.');
        return ok({ verified: true });
      }
      if (ep === 'auth.recovery') {
        if (!/^[A-Za-z0-9]{4}-?[A-Za-z0-9]{4}$/.test(String(p.code || ''))) return fail(422, 'invalid_code', 'Recovery codes look like ABCD-1234.');
        return ok({ verified: true });
      }
      if (ep === 'auth.code.resend') return ok({ resent: true, cooldown: (C.security || {}).otp_resend_seconds || 30 });
      return ok({ accepted: true });
    }
  };

  var Http = {
    call: function (ep, payload, opts) {
      opts = opts || {};
      var reg = (C.registry || {})[ep];
      if (!reg || !C.apiBase) return fail(503, 'not_configured', MSG.generic[0]);
      var method = opts.method || reg[0], path = reg[1];
      payload = Object.assign({}, payload || {});
      path = path.replace(/\{([a-z_]+)\}/g, function (_, k) { var v = payload[k]; delete payload[k]; return encodeURIComponent(v == null ? '' : v); });
      var url = C.apiBase.replace(/\/$/, '') + path, init = { method: method, credentials: 'include', headers: { 'Accept': 'application/json', 'X-Client': 'nesvra-web' } };
      if (method === 'GET') { var qs = Object.keys(payload).map(function (k) { return encodeURIComponent(k) + '=' + encodeURIComponent(payload[k]); }).join('&'); if (qs) url += '?' + qs; }
      else { init.headers['Content-Type'] = 'application/json'; init.body = JSON.stringify(payload); var xsrf = (document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/) || [])[1]; if (xsrf) init.headers['X-XSRF-TOKEN'] = decodeURIComponent(xsrf); else if (C.csrf) init.headers['X-CSRF-Token'] = C.csrf;
        if (reg[2]) init.headers['Idempotency-Key'] = opts.idempotencyKey || (NV.ref('IDK') + Date.now()); }
      var ctl = window.AbortController ? new AbortController() : null; if (ctl) { init.signal = ctl.signal; setTimeout(function () { ctl.abort(); }, C.apiTimeout || 15000); }
      return fetch(url, init).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) {
          if (!r.ok) return { ok: false, status: r.status, data: null, error: (j && j.error) || { code: 'http_' + r.status, message: 'The request failed.' } };
          return { ok: true, status: r.status, data: j.data || j, error: null };
        });
      }).catch(function () { return { ok: false, status: 504, data: null, error: { code: 'network_error', message: 'The service did not respond. The result is unknown, so please check the status before trying again.' } }; });
    }
  };

  NV.api = {
    adapter: C.adapter === 'http' ? 'http' : 'local',
    call: function (ep, payload, opts) { return (NV.api.adapter === 'http' ? Http : Local).call(ep, payload, opts); }
  };

  /* ---------- Risk-based step-up verification ---------- */
  var S = C.security || { otp_length: 6, otp_ttl_seconds: 300, otp_max_attempts: 5, otp_resend_seconds: 30, trusted_device_days: 30, methods: { totp: 'Authenticator app', email: 'Email code', sms: 'Text message (SMS)' } };
  var ACTIONS = {
    withdrawal: 'confirm this withdrawal', transfer: 'confirm this transfer', payout: 'approve this payout', beneficiary: 'save this beneficiary',
    wallet_funding: 'fund your wallet', virtual_card: 'manage this card', api_key: 'create or rotate API credentials', password_change: 'change your password',
    email_change: 'change your email address', phone_change: 'change your phone number', two_factor_change: 'change 2-step verification', pin_change: 'change your transaction PIN',
    account_close: 'close your account', role_change: 'change roles and permissions', module_change: 'change module availability', provider_change: 'change provider settings',
    security_policy: 'change security policies', code_reveal: 'show this code', login: 'finish signing in', new_device: 'confirm this new device'
  };
  NV.trustedDevice = function () { var u = NV.store.get('nv_trusted_until', 0); return u && u > Date.now(); };
  NV.stepUp = function (action, done) {
    var m = document.getElementById('nv-stepup'); if (!m) { if (done) done(); return; }
    var methods = S.methods || {}, keys = Object.keys(methods), method = NV.store.get('nv_2fa_method', keys[0] || 'totp');
    var attempts = 0, expiresAt = Date.now() + S.otp_ttl_seconds * 1000, resendAt = Date.now() + S.otp_resend_seconds * 1000, timer;
    var $ = function (s) { return m.querySelector(s); };
    $('[data-su-action]').textContent = ACTIONS[action] || 'continue';
    $('[data-su-methods]').innerHTML = keys.map(function (k) { return '<button type="button" class="chip' + (k === method ? ' is-active' : '') + '" aria-pressed="' + (k === method) + '" data-su-method="' + k + '">' + NV.esc(methods[k]) + '</button>'; }).join('');
    var boxes = m.querySelectorAll('.otp-inputs input'); Array.prototype.forEach.call(boxes, function (b) { b.value = ''; });
    var err = $('[data-su-error]'), info = $('[data-su-info]'), trust = $('[data-su-trust]'), resend = $('[data-su-resend]'), submit = $('[data-su-submit]');
    err.hidden = true; submit.disabled = false; if (trust) trust.checked = false;
    function hint() {
      info.textContent = method === 'totp' ? 'Open your authenticator app and enter the current 6-digit code.' : (method === 'email' ? 'Enter the 6-digit code from the verification email for your account.' : 'Enter the 6-digit code from the text message for your account.');
      resend.hidden = method === 'totp';
    }
    function tick() {
      var now = Date.now(), left = Math.max(0, Math.round((expiresAt - now) / 1000)), rl = Math.max(0, Math.round((resendAt - now) / 1000));
      $('[data-su-expiry]').textContent = left ? 'Code expires in ' + Math.floor(left / 60) + ':' + ('0' + left % 60).slice(-2) : 'This code has expired. Request a new one.';
      resend.disabled = rl > 0; resend.textContent = rl > 0 ? 'Request a new code in ' + rl + 's' : 'Request a new code';
      if (!left) submit.disabled = method !== 'totp';
    }
    hint(); tick(); clearInterval(m._t); timer = m._t = setInterval(tick, 1000);
    m.onclick = function (e) {
      var mb = e.target.closest('[data-su-method]');
      if (mb) { method = mb.getAttribute('data-su-method'); NV.store.set('nv_2fa_method', method); NV.$$('[data-su-method]', m).forEach(function (b) { var on = b === mb; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', on); }); hint(); }
      if (e.target.closest('[data-su-resend]')) {
        e.preventDefault();
        NV.api.call('auth.code.resend', { channel: method, action: action }).then(function (r) {
          if (r.ok) { expiresAt = Date.now() + S.otp_ttl_seconds * 1000; resendAt = Date.now() + S.otp_resend_seconds * 1000; attempts = 0; submit.disabled = false; NV.toast('A new code has been requested.', 'info', 3000); }
          else NV.toast(NV.esc(r.error.message), 'warning');
          tick();
        });
      }
    };
    m.querySelector('form').onsubmit = function (e) {
      e.preventDefault();
      var code = Array.prototype.map.call(boxes, function (b) { return b.value; }).join('');
      if (!/^\d{6}$/.test(code)) { err.textContent = 'Enter all 6 digits.'; err.hidden = false; boxes[0].focus(); return; }
      if (Date.now() > expiresAt && method !== 'totp') { err.textContent = 'This code has expired. Request a new one.'; err.hidden = false; return; }
      submit.classList.add('is-loading');
      NV.api.call('auth.stepup.verify', { action: action, method: method, code: code, trust_device: !!(trust && trust.checked) }).then(function (r) {
        submit.classList.remove('is-loading');
        Array.prototype.forEach.call(boxes, function (b) { b.value = ''; });
        if (r.ok) {
          clearInterval(timer);
          if (trust && trust.checked) NV.store.set('nv_trusted_until', Date.now() + S.trusted_device_days * 864e5);
          NV.db.log('security', 'Verified: ' + (ACTIONS[action] || action));
          NV.closeModal(m); if (done) done();
          return;
        }
        attempts++;
        var left = S.otp_max_attempts - attempts;
        if (left <= 0) { submit.disabled = true; err.textContent = 'Too many incorrect codes. For your security this action is locked for 15 minutes.'; NV.store.set('nv_stepup_lock', Date.now() + 15 * 60000); }
        else err.textContent = (r.error && r.error.message ? r.error.message : 'That code is not correct.') + ' ' + left + (left === 1 ? ' attempt' : ' attempts') + ' left.';
        err.hidden = false; boxes[0].focus();
      });
    };
    var lock = NV.store.get('nv_stepup_lock', 0);
    if (lock > Date.now()) { submit.disabled = true; err.textContent = 'Too many incorrect codes. Try again after ' + new Date(lock).toLocaleTimeString() + '.'; err.hidden = false; }
    NV.openModal('nv-stepup');
  };
})();
