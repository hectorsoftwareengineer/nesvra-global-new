/* NESVRA workspaces: data tables, charts, bulk CSV validation, module and configuration management. */
(function () {
  'use strict';
  var NV = window.NV, C = NV.config || {}, $ = NV.$, $$ = NV.$$, esc = NV.esc;

  /* ---------- Cell formatting ---------- */
  var TONES = {
    success: ['completed', 'delivered', 'active', 'approved', 'paid', 'settled', 'verified', 'resolved', 'published', 'healthy', 'enabled', 'available', 'live', 'matched', 'confirmed', 'sold', 'accepted', 'balanced', 'connected', 'open'],
    warning: ['pending', 'processing', 'in review', 'under review', 'scheduled', 'reserved', 'awaiting approval', 'queued', 'draft', 'follow-up', 'degraded', 'partial', 'submitted', 'investigating', 'low stock', 'ready', 'in progress', 'awaiting provider', 'requested', 'escalated', 'unmatched', 'sandbox only'],
    danger: ['failed', 'rejected', 'declined', 'suspended', 'cancelled', 'expired', 'disabled', 'blocked', 'frozen', 'overdue', 'down', 'breached', 'revoked', 'chargeback', 'high risk', 'closed'],
    info: ['unknown', 'refunded', 'reversed', 'candidate', 'evaluation', 'credentials required', 'indicative', 'new', 'standby', 'test', 'sandbox', 'not published', 'not configured', 'unavailable', 'maintenance', 'medium risk', 'low risk', 'assigned', 'secondary', 'primary']
  };
  NV.badge = function (s) {
    var l = String(s).toLowerCase(), tone = 'neutral';
    Object.keys(TONES).forEach(function (k) { if (TONES[k].indexOf(l) !== -1) tone = k; });
    return '<span class="badge badge-' + tone + '"><span class="badge-dot" aria-hidden="true"></span>' + esc(s) + '</span>';
  };
  function cell(v, col) {
    if (v == null || v === '') return '<span class="muted">-</span>';
    switch (col.t) {
      case 'status': return NV.badge(v);
      case 'money': return NV.money(v);
      case 'amount': return esc(v);
      case 'mono': return '<span class="t-mono">' + esc(v) + '</span>';
      case 'date': return esc(v);
      case 'num': return Number(v).toLocaleString();
      case 'pct': return esc(v) + '%';
      case 'bool': return v ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-neutral">No</span>';
      case 'person': return '<span class="flex items-center gap-8"><span class="avatar sm">' + esc(String(v).split(' ').map(function (x) { return x[0]; }).join('').slice(0, 2)) + '</span><span class="t-strong">' + esc(v) + '</span></span>';
      case 'strong': return '<span class="t-strong">' + esc(v) + '</span>';
      default: return esc(v);
    }
  }

  /* ---------- Data tables ---------- */
  $$('[data-table]').forEach(function (root) {
    var spec = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
    var cols = spec.columns, rows = spec.rows, per = spec.per || 10, page = 1, sortKey = null, sortDir = 1, q = '', filters = {};
    var tbody = root.querySelector('tbody'), thead = root.querySelector('thead tr'), info = root.querySelector('[data-t-info]'), pager = root.querySelector('[data-t-pager]'), emptyBox = root.querySelector('[data-t-empty]');
    var selected = {};
    thead.innerHTML = (spec.select ? '<th scope="col" style="width:36px"><input type="checkbox" aria-label="Select all rows on this page" data-sel-all></th>' : '') + cols.map(function (c) { return '<th scope="col"' + (c.t === 'money' || c.t === 'num' ? ' class="t-num"' : '') + '><button type="button" data-sort="' + esc(c.k) + '" >' + esc(c.l) + '</button></th>'; }).join('') + (spec.detail ? '<th scope="col"><span class="sr-only">Actions</span></th>' : '');
    var filterBox = root.querySelector('[data-t-filters]');
    if (filterBox && spec.filters) {
      filterBox.innerHTML = spec.filters.map(function (fk) {
        var col = cols.filter(function (c) { return c.k === fk; })[0]; if (!col) return '';
        var vals = Array.from(new Set(rows.map(function (r) { return r[fk]; }))).filter(function (x) { return x != null && x !== ''; }).sort();
        return '<label class="sr-only" for="f-' + esc(spec.id + fk) + '">Filter by ' + esc(col.l) + '</label><select class="select" id="f-' + esc(spec.id + fk) + '" data-tf="' + esc(fk) + '"><option value="">All ' + esc(col.l.toLowerCase()) + '</option>' + vals.map(function (v) { return '<option' + (spec.preset && spec.preset[fk] === v ? ' selected' : '') + '>' + esc(v) + '</option>'; }).join('') + '</select>';
      }).join('');
      if (spec.preset) Object.keys(spec.preset).forEach(function (k) { filters[k] = spec.preset[k]; });
    }
    function data() {
      var list = rows.filter(function (r) {
        for (var k in filters) if (filters[k] && String(r[k]) !== filters[k]) return false;
        if (q) { var hay = cols.map(function (c) { return r[c.k]; }).join(' ').toLowerCase(); if (hay.indexOf(q) === -1) return false; }
        return true;
      });
      if (sortKey) list.sort(function (a, b) { var x = a[sortKey], y = b[sortKey]; if (typeof x === 'number' && typeof y === 'number') return (x - y) * sortDir; return String(x).localeCompare(String(y)) * sortDir; });
      return list;
    }
    function draw() {
      var list = data(), pages = Math.max(1, Math.ceil(list.length / per)); if (page > pages) page = pages;
      var slice = list.slice((page - 1) * per, page * per);
      tbody.innerHTML = slice.map(function (r) {
        var href = spec.detail ? NV.url(spec.detail + '/' + encodeURIComponent(r[spec.idKey || 'id'])) : null;
        return '<tr' + (href ? ' class="is-clickable" data-href="' + esc(href) + '"' : '') + '>' + (spec.select ? '<td><input type="checkbox" aria-label="Select row ' + esc(r[spec.idKey || 'id']) + '" data-sel="' + esc(r[spec.idKey || 'id']) + '"' + (selected[r[spec.idKey || 'id']] ? ' checked' : '') + '></td>' : '') + cols.map(function (c) { return '<td data-label="' + esc(c.l) + '"' + (c.t === 'money' || c.t === 'num' ? ' class="t-num"' : '') + '>' + cell(r[c.k], c) + '</td>'; }).join('') + (href ? '<td><a class="btn btn-ghost btn-xs" href="' + esc(href) + '">View<span class="sr-only"> ' + esc(r[spec.idKey || 'id']) + '</span></a></td>' : '') + '</tr>';
      }).join('');
      if (emptyBox) emptyBox.hidden = list.length !== 0;
      root.querySelector('table').hidden = list.length === 0;
      if (info) info.textContent = list.length ? ('Showing ' + ((page - 1) * per + 1) + ' to ' + Math.min(page * per, list.length) + ' of ' + list.length + ' records') : 'No records';
      if (pager) {
        var h = '<button type="button" data-p="' + (page - 1) + '"' + (page === 1 ? ' disabled' : '') + ' aria-label="Previous page"><i class="ri-arrow-left-s-line"></i></button>';
        var start = Math.max(1, page - 2), end = Math.min(pages, start + 4);
        for (var i = start; i <= end; i++) h += '<button type="button" data-p="' + i + '"' + (i === page ? ' aria-current="page"' : '') + '>' + i + '</button>';
        h += '<button type="button" data-p="' + (page + 1) + '"' + (page === pages ? ' disabled' : '') + ' aria-label="Next page"><i class="ri-arrow-right-s-line"></i></button>';
        pager.innerHTML = h;
      }
      var bulk = root.querySelector('[data-t-bulk]'); if (bulk) { var n = Object.keys(selected).filter(function (k) { return selected[k]; }).length; bulk.hidden = n === 0; var bn = bulk.querySelector('[data-bulk-n]'); if (bn) bn.textContent = n; }
    }
    root.addEventListener('click', function (e) {
      var s = e.target.closest('[data-sort]');
      if (s) { var k = s.getAttribute('data-sort'); if (sortKey === k) sortDir = -sortDir; else { sortKey = k; sortDir = 1; } $$('[data-sort]', root).forEach(function (b) { var th = b.closest('th'); if (th) { if (b === s) th.setAttribute('aria-sort', sortDir === 1 ? 'ascending' : 'descending'); else th.removeAttribute('aria-sort'); } }); draw(); return; }
      var p = e.target.closest('[data-p]'); if (p) { page = +p.getAttribute('data-p'); draw(); return; }
      if (e.target.closest('[data-export]')) { exportCsv(); return; }
      if (e.target.closest('input[type="checkbox"]') || e.target.closest('a, button')) return;
      var tr = e.target.closest('tr[data-href]'); if (tr) location.href = tr.getAttribute('data-href');
    });
    root.addEventListener('change', function (e) {
      var f = e.target.closest('[data-tf]'); if (f) { filters[f.getAttribute('data-tf')] = f.value; page = 1; draw(); }
      var pp = e.target.closest('[data-per]'); if (pp) { per = +pp.value; page = 1; draw(); }
      var sel = e.target.closest('[data-sel]'); if (sel) { selected[sel.getAttribute('data-sel')] = sel.checked; draw(); }
      if (e.target.closest('[data-sel-all]')) { var on = e.target.checked; $$('[data-sel]', root).forEach(function (c) { selected[c.getAttribute('data-sel')] = on; }); draw(); }
    });
    var si = root.querySelector('[data-t-search]'); if (si) si.addEventListener('input', NV.debounce(function () { q = si.value.toLowerCase().trim(); page = 1; draw(); }, 150));
    function exportCsv() {
      var list = data();
      var csv = [cols.map(function (c) { return '"' + c.l.replace(/"/g, '""') + '"'; }).join(',')].concat(list.map(function (r) { return cols.map(function (c) { var v = r[c.k] == null ? '' : String(r[c.k]); if (/^[=+\-@]/.test(v)) v = "'" + v; return '"' + v.replace(/"/g, '""') + '"'; }).join(','); })).join('\r\n');
      var blob = new Blob(['﻿' + csv], { type: 'text/csv;charset=utf-8' });
      var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = (spec.id || 'export') + '-' + new Date().toISOString().slice(0, 10) + '.csv'; document.body.appendChild(a); a.click(); setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 500);
      NV.toast('Exported ' + list.length + ' records to CSV.', 'success');
    }
    // loading state then render (shows the skeleton briefly so the state is visible and tested)
    setTimeout(draw, 120);
  });

  /* ---------- Charts ---------- */
  var PALETTE = ['#7900D8', '#13C98B', '#20BCEB', '#F45191', '#FFC52E', '#FF8A3D', '#18243A', '#A6E3BD'];
  NV.initCharts = function () {
    if (!window.Chart) return;
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif'; Chart.defaults.color = '#5B6478';
    $$('canvas[data-chart]').forEach(function (cv) {
      if (cv._nv) return; cv._nv = 1;
      var s = JSON.parse(cv.getAttribute('data-chart'));
      var ds = s.datasets.map(function (d, i) {
        var col = d.color || PALETTE[i % PALETTE.length];
        var o = { label: d.label, data: d.data, borderColor: col, backgroundColor: s.type === 'line' ? col + '22' : (s.type === 'doughnut' || s.type === 'pie' ? PALETTE : col), borderWidth: s.type === 'line' ? 2.5 : 0, fill: s.type === 'line' && i === 0, tension: .38, pointRadius: 0, pointHoverRadius: 5, borderRadius: s.type === 'bar' ? 8 : 0, maxBarThickness: 28 };
        if (d.dashed) o.borderDash = [6, 5];
        return o;
      });
      new Chart(cv, {
        type: s.type, data: { labels: s.labels, datasets: ds },
        options: {
          responsive: true, maintainAspectRatio: false, animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 600 },
          plugins: { legend: { display: s.datasets.length > 1 || s.type === 'doughnut', position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { backgroundColor: '#18243A', padding: 10, cornerRadius: 10, callbacks: s.money ? { label: function (c) { return ' ' + c.dataset.label + ': ' + NV.money(c.parsed.y != null ? c.parsed.y : c.parsed); } } : {} } },
          scales: (s.type === 'doughnut' || s.type === 'pie') ? {} : { x: { grid: { display: false }, stacked: !!s.stacked }, y: { stacked: !!s.stacked, grid: { color: '#EEF2F8' }, border: { display: false }, ticks: s.money ? { callback: function (v) { return NV.money(v).replace(/\.00$/, ''); } } : {} } },
          cutout: s.type === 'doughnut' ? '68%' : undefined
        }
      });
    });
  };
  NV.initCharts();

  /* ---------- Live figures: with the http adapter, tiles and charts are filled from workspace.metrics ---------- */
  (function () {
    var tiles = $$('[data-kpi]'), boxes = $$('[data-chart-key]');
    if (NV.api.adapter !== 'http' || (!tiles.length && !boxes.length)) return;
    var C = NV.config || {};
    var path = location.pathname.replace(C.base || '', '') || '/';
    NV.api.call('workspace.metrics', { ws: C.env || '', page: path }).then(function (r) {
      if (!r.ok || !r.data) {
        tiles.forEach(function (t) { t.textContent = '–'; t.title = 'Not available right now'; });
        boxes.forEach(function (b) { var m = b.querySelector('.chart-empty'); if (m) m.insertAdjacentText('beforeend', ': not available right now.'); });
        return;
      }
      var k = r.data.kpis || {}, ch = r.data.charts || {};
      tiles.forEach(function (t) { var v = k[t.getAttribute('data-kpi')]; t.textContent = v == null ? '–' : String(v); });
      boxes.forEach(function (b) {
        var spec = ch[b.getAttribute('data-chart-key')]; if (!spec || !spec.datasets) return;
        var cv = document.createElement('canvas'); cv.setAttribute('role', 'img'); cv.setAttribute('aria-label', b.textContent.trim());
        cv.setAttribute('data-chart', JSON.stringify({ type: b.getAttribute('data-chart-type'), stacked: b.hasAttribute('data-chart-stacked'), labels: spec.labels || [], datasets: spec.datasets }));
        b.innerHTML = ''; b.appendChild(cv);
      });
      NV.initCharts();
    });
  })();

  /* ---------- Bulk CSV validation ---------- */
  $$('[data-bulk-csv]').forEach(function (root) {
    var input = root.querySelector('input[type="file"]'), out = root.querySelector('[data-bulk-out]'), sampleBtn = root.querySelector('[data-bulk-sample]'), paste = root.querySelector('textarea');
    var kind = root.getAttribute('data-bulk-csv');
    function parse(text) {
      var lines = text.replace(/\r/g, '').split('\n').filter(function (l) { return l.trim(); });
      if (!lines.length) return [];
      var head = lines[0].toLowerCase().split(',').map(function (h) { return h.trim(); });
      return lines.slice(1, 1001).map(function (l, i) {
        var cells = l.split(','), r = { line: i + 2 }; head.forEach(function (h, k) { r[h] = (cells[k] || '').trim(); });
        var errs = [];
        if (kind === 'recharge') {
          if (!/^[A-Z]{2}$/.test(r.country || '')) errs.push('Country must be a 2 letter code');
          if (!/^\+?\d{8,15}$/.test((r.phone || '').replace(/\s/g, ''))) errs.push('Phone must have 8 to 15 digits');
          if (!(+r.amount > 0 && +r.amount <= 200)) errs.push('Amount must be between 1 and 200');
        } else {
          if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(r.email || '')) errs.push('Invalid email');
          if (!r.name) errs.push('Name is missing');
          if (!(+r.amount > 0 && +r.amount <= 1000)) errs.push('Amount must be between 1 and 1000');
        }
        r.errors = errs; return r;
      });
    }
    function show(rows) {
      if (!rows.length) { out.innerHTML = '<div class="notice notice-warning"><i class="ri-error-warning-line"></i><p>No rows found. The first line must be a header row.</p></div>'; return; }
      var ok = rows.filter(function (r) { return !r.errors.length; }), bad = rows.length - ok.length;
      var total = ok.reduce(function (s, r) { return s + (+r.amount || 0); }, 0);
      out.innerHTML = '<div class="grid g-3 mb-16"><div class="card kpi"><span class="kpi-label">Rows checked</span><span class="kpi-value">' + rows.length + '</span></div><div class="card kpi"><span class="kpi-label">Valid rows</span><span class="kpi-value" style="color:var(--success)">' + ok.length + '</span></div><div class="card kpi"><span class="kpi-label">Rows with problems</span><span class="kpi-value" style="color:var(--danger)">' + bad + '</span></div></div>' +
        '<div class="card"><div class="table-wrap"><table class="table table-responsive-cards"><thead><tr><th>Line</th>' + (kind === 'recharge' ? '<th>Country</th><th>Phone</th>' : '<th>Name</th><th>Email</th>') + '<th class="t-num">Amount (USD)</th><th>Result</th></tr></thead><tbody>' +
        rows.slice(0, 50).map(function (r) { return '<tr><td data-label="Line">' + r.line + '</td>' + (kind === 'recharge' ? '<td data-label="Country">' + esc(r.country) + '</td><td data-label="Phone" class="t-mono">' + esc(r.phone) + '</td>' : '<td data-label="Name">' + esc(r.name) + '</td><td data-label="Email">' + esc(r.email) + '</td>') + '<td data-label="Amount" class="t-num">' + esc(r.amount) + '</td><td data-label="Result">' + (r.errors.length ? '<span class="badge badge-danger">' + esc(r.errors.join('; ')) + '</span>' : '<span class="badge badge-success">Ready</span>') + '</td></tr>'; }).join('') +
        '</tbody></table></div><div class="card-foot flex justify-between items-center wrap gap-12"><span class="small">Valid total <strong>' + NV.money(total) + '</strong> before fees. ' + (rows.length > 50 ? 'Showing the first 50 rows.' : '') + '</span><button class="btn btn-primary btn-sm" data-confirm="Submit batch of ' + ok.length + ' rows" data-confirm-body="The batch is checked again, priced, sent for any approval your rules require and then processed. Invalid rows are never sent." data-confirm-endpoint="bulk.batches.submit"' + (ok.length ? '' : ' disabled') + '>Submit ' + ok.length + ' valid rows</button></div></div>';
    }
    if (input) input.addEventListener('change', function () { var f = input.files[0]; if (!f) return; if (!/\.csv$/i.test(f.name)) return NV.toast('Choose a .csv file.', 'warning'); var r = new FileReader(); r.onload = function () { show(parse(String(r.result))); }; r.readAsText(f); });
    if (sampleBtn) sampleBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var txt = kind === 'recharge' ? 'country,phone,amount\nNG,+2348031234567,5\nGH,+233241234567,10\nKE,+254701234567,3\nNG,12345,5\nZA,+27821234567,250\nUS,+12125550123,20' : 'name,email,amount\nAda Okafor,ada@example.com,50\nKofi Mensah,kofi@example.com,25\nNo Email,,30\nLina Haddad,lina@example.com,2000';
      if (paste) paste.value = txt; show(parse(txt));
    });
    if (paste) paste.addEventListener('input', NV.debounce(function () { if (paste.value.trim()) show(parse(paste.value)); }, 400));
    var dl = root.querySelector('[data-bulk-template]');
    if (dl) dl.addEventListener('click', function (e) { e.preventDefault(); var t = kind === 'recharge' ? 'country,phone,amount\n' : 'name,email,amount\n'; var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([t], { type: 'text/csv' })); a.download = kind + '-template.csv'; document.body.appendChild(a); a.click(); a.remove(); });
  });

  /* ---------- Module management ---------- */
  $$('[data-module-toggle]').forEach(function (sw) {
    var key = sw.getAttribute('data-module-toggle'), m = NV.modules();
    sw.checked = m[key] !== false;
    sw.addEventListener('change', function () {
      var cur = NV.store.get('nv_modules', {}); cur[key] = sw.checked; NV.store.set('nv_modules', cur);
      var row = sw.closest('tr'); if (row) { var st = row.querySelector('[data-mod-status]'); if (st) st.innerHTML = NV.badge(sw.checked ? 'Enabled' : 'Disabled'); }
      var log = NV.store.get('nv_config_log', []); log.unshift({ at: new Date().toISOString(), key: key, value: sw.checked }); NV.store.set('nv_config_log', log.slice(0, 30));
      renderLog();
      NV.db.log('module:' + key, sw.checked ? 'enabled' : 'disabled');
      NV.toast('<strong>' + esc(sw.getAttribute('data-label') || key) + '</strong> ' + (sw.checked ? 'enabled' : 'disabled') + '. Menus, listings and pages update straight away.', sw.checked ? 'success' : 'warning');
    });
  });
  function renderLog() {
    var box = $('[data-config-log]'); if (!box) return;
    var log = NV.store.get('nv_config_log', []);
    box.innerHTML = log.length ? log.map(function (l) { return '<li class="is-done"><strong>' + esc(l.key) + '</strong> set to ' + (l.value ? 'enabled' : 'disabled') + '<time>' + new Date(l.at).toLocaleString() + '</time></li>'; }).join('') : '<li>No changes yet.</li>';
  }
  renderLog();
  $$('[data-reset-modules]').forEach(function (b) { b.addEventListener('click', function () { NV.store.del('nv_modules'); NV.store.del('nv_config_log'); NV.toast('Module settings reset to defaults.', 'success'); setTimeout(function () { location.reload(); }, 600); }); });

  /* ---------- Settings forms (central configuration store) ---------- */
  $$('[data-settings-form]').forEach(function (form) {
    var key = 'nv_settings_' + form.getAttribute('data-settings-form'), saved = NV.store.get(key, {});
    $$('input, select, textarea', form).forEach(function (f) { if (!f.name || f.type === 'password') return; if (saved[f.name] != null) { if (f.type === 'checkbox') f.checked = saved[f.name]; else f.value = saved[f.name]; } });
    form.addEventListener('nv:valid', function (e) {
      e.preventDefault();
      var d = {}; $$('input, select, textarea', form).forEach(function (f) { if (!f.name || f.type === 'password') return; d[f.name] = f.type === 'checkbox' ? f.checked : f.value; });
      NV.store.set(key, d);
      NV.db.log('settings:' + form.getAttribute('data-settings-form'), 'saved');
      document.dispatchEvent(new CustomEvent('nv:settings', { detail: { key: form.getAttribute('data-settings-form'), value: d } }));
      if (NV.applySettings) NV.applySettings();
      NV.toast('<strong>Settings saved.</strong> Changes apply straight away and are recorded in the activity log.', 'success', 5000);
    });
  });

  /* ---------- Key rotation ---------- */
  $$('[data-rotate-key]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault();
      NV.confirm({ title: 'Rotate this key?', body: '<p>A new secret is generated on the server and shown once. The old key keeps working for the grace period you choose, then stops.</p>', ok: 'Rotate key', onOk: function () {
        NV.guard('api_key', function () {
          NV.api.call('apps.keys.rotate', { key: b.getAttribute('data-rotate-key') }).then(function (r) {
            if (!r.ok) { NV.serviceNotice('apps.keys.rotate'); return; }
            if (NV.api.adapter === 'local') { NV.toast('Key rotation recorded. The new secret is issued by the API service and shown once.', 'success'); return; }
            var el = document.getElementById(b.getAttribute('data-rotate-key')); if (el && r.data && r.data.masked) el.textContent = r.data.masked;
            NV.toast('Key rotated.', 'success');
          });
        });
      } });
    });
  });

  /* ---------- Internal notes ---------- */
  $$('[data-notes]').forEach(function (root) {
    var key = 'nv_notes_' + root.getAttribute('data-notes'), list = root.querySelector('[data-notes-list]'), form = root.querySelector('form');
    function draw() { var n = NV.store.get(key, []); list.innerHTML = n.length ? n.map(function (x) { return '<li class="is-done"><strong>You</strong>: ' + esc(x.t) + '<time>' + new Date(x.at).toLocaleString() + '</time></li>'; }).join('') : '<li>No notes yet.</li>'; }
    form.addEventListener('submit', function (e) { e.preventDefault(); var t = form.querySelector('textarea'); if (!t.value.trim()) return; var n = NV.store.get(key, []); n.unshift({ t: t.value.trim().slice(0, 500), at: new Date().toISOString() }); NV.store.set(key, n.slice(0, 20)); t.value = ''; draw(); NV.db.log('note:' + root.getAttribute('data-notes'), 'added'); NV.toast('Note added.', 'success'); });
    draw();
  });


  /* ---------- Indicative FX quote ---------- */
  $$('[data-fx]').forEach(function (f) {
    var rates = JSON.parse(($('#fx-rates') || { textContent: '{}' }).textContent);
    function upd() {
      var a = +f.querySelector('[name="amount"]').value || 0, from = f.querySelector('[name="from"]').value, to = f.querySelector('[name="to"]').value;
      var r = (rates[to] / rates[from]) * (from === to ? 1 : 0.985), cur = C.currencies[to] || { symbol: '', decimals: 2 };
      f.querySelector('[data-fx-rate]').textContent = '1 ' + from + ' = ' + r.toFixed(4) + ' ' + to;
      f.querySelector('[data-fx-out]').textContent = cur.symbol + (a * r).toLocaleString('en-US', { minimumFractionDigits: cur.decimals, maximumFractionDigits: cur.decimals });
    }
    f.addEventListener('input', upd); f.addEventListener('change', upd); upd();
  });

  /* ---------- API console (example responses from the documented contracts) ---------- */
  $$('[data-api-console]').forEach(function (f) {
    var sample = JSON.parse(($('#api-sample') || { textContent: '{}' }).textContent), out = $('[data-api-out]');
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var ep = f.querySelector('[name="ep"]').value, body = f.querySelector('textarea').value, parsed;
      try { parsed = body.trim() ? JSON.parse(body) : {}; } catch (x) { out.textContent = JSON.stringify({ error: { code: 'invalid_json', message: 'The parameters are not valid JSON.' } }, null, 2); return; }
      var data = ep.indexOf('esim') !== -1 ? sample.esim : (ep.indexOf('orders') !== -1 ? { reference: NV.ref('ORD'), status: 'pending', note: 'Poll GET /v1/orders/{reference} for the final status.' } : sample.products);
      out.textContent = '// Example response for this request (documented contract)\nHTTP/1.1 ' + (ep.indexOf('create') !== -1 || ep.indexOf('public.orders') !== -1 ? '201 Created' : '200 OK') + '\nX-Request-Id: ' + NV.ref('req') + '\n\n' + JSON.stringify({ data: data, meta: { params: parsed, sandbox: true } }, null, 2);
    });
  });

  /* ---------- Branding live preview ---------- */
  $$('[data-brand-preview]').forEach(function (f) {
    function upd() {
      var n = f.querySelector('#br-name').value || 'Your store', c1 = f.querySelector('#br-c1').value, c2 = f.querySelector('#br-c2').value;
      var h = $('[data-bp-head]'); if (h) h.style.background = 'linear-gradient(120deg,' + c1 + ',' + c2 + ')';
      var nm = $('[data-bp-name]'); if (nm) nm.textContent = n;
      var b = $('[data-bp-btn]'); if (b) { b.style.background = c1; b.style.borderColor = c1; }
    }
    f.addEventListener('input', upd); upd();
  });

  /* ---------- Investigation lookup ---------- */
  $$('[data-investigate]').forEach(function (f) {
    var d = JSON.parse(($('#iv-data') || { textContent: '{}' }).textContent), out = $('[data-investigate-out]');
    f.addEventListener('nv:valid', function (e) {
      e.preventDefault();
      var q = f.querySelector('input').value.trim().toUpperCase(), num = q.replace(/\D/g, '');
      var o = (d.orders || []).filter(function (r) { return r.id === q || (num && r.id.replace(/\D/g, '') === num); })[0];
      var t = (d.txns || []).filter(function (r) { return r.id === q || (num && r.id.replace(/\D/g, '') === num); })[0];
      if (!o && !t) { out.innerHTML = '<div class="card"><div class="empty-state"><h3>No matching record found</h3><p>Try a reference from the orders or transactions lists, for example ' + esc((d.orders[0] || {}).id || '') + '.</p></div></div>'; return; }
      var row = function (k, v) { return '<dt>' + esc(k) + '</dt><dd>' + v + '</dd>'; };
      out.innerHTML = '<div class="grid g-2">' + (o ? '<div class="card card-pad"><h2 style="font-size:1.05rem">Order ' + esc(o.id) + '</h2><dl class="kv small">' + row('Customer', esc(o.customer)) + row('Item', esc(o.item)) + row('Amount', NV.money(o.amount)) + row('Provider', esc(o.provider)) + row('Status', NV.badge(o.status)) + '</dl></div>' : '') +
        (t ? '<div class="card card-pad"><h2 style="font-size:1.05rem">Transaction ' + esc(t.id) + '</h2><dl class="kv small">' + row('Type', esc(t.type)) + row('Method', esc(t.method)) + row('Amount', NV.money(t.amount)) + row('Provider reference', '<span class="mono">' + esc(t.provider_ref) + '</span>') + row('Idempotency key', '<span class="mono">' + esc(t.idempotency) + '</span>') + row('Status', NV.badge(t.status)) + '</dl></div>' : '') + '</div>' +
        '<div class="card card-pad mt-16"><h2 style="font-size:1.05rem">Linked timeline</h2><ul class="timeline mt-16"><li class="is-done">Order created</li><li class="is-done">Payment authorised by gateway</li><li class="is-current">Provider request sent, awaiting final status</li><li>Delivery verified</li></ul></div>';
    });
  });

  /* ---------- Rihana conversation tester ---------- */
  $$('[data-sim-form]').forEach(function (f) {
    f.addEventListener('submit', function (e) { e.preventDefault(); var v = f.querySelector('input').value.trim(); if (!v) return; var b = document.createElement('button'); b.setAttribute('data-rihana-launch', v); b.hidden = true; document.body.appendChild(b); var l = $('[data-rihana-open]'); if (l) l.click(); setTimeout(function () { var i = $('#r-in'); if (i) { i.value = v; i.form.dispatchEvent(new Event('submit', { cancelable: true })); } }, 120); });
  });

  /* ---------- Persisted checklist ---------- */
  $$('[data-persist-check]').forEach(function (c) {
    var k = 'nv_chk_' + c.getAttribute('data-persist-check'), v = NV.store.get(k, null);
    if (v !== null) c.checked = v; c.addEventListener('change', function () { NV.store.set(k, c.checked); });
  });

  /* ---------- View-as role switcher (interface only; permissions are enforced by the API) ---------- */
  $$('[data-role-preview]').forEach(function (sel) {
    var saved = NV.store.get('nv_role_' + sel.getAttribute('data-role-preview')); if (saved) sel.value = saved;
    function apply() {
      var role = sel.value;
      $$('[data-requires-role]').forEach(function (el) {
        var allowed = el.getAttribute('data-requires-role').split(',');
        var ok = allowed.indexOf(role) !== -1 || allowed.indexOf('*') !== -1;
        if (el.tagName === 'BUTTON' || el.classList.contains('btn')) { el.disabled = !ok; el.classList.toggle('is-disabled', !ok); el.title = ok ? '' : 'Your role does not include this permission'; }
        else el.hidden = !ok;
      });
    }
    sel.addEventListener('change', function () { NV.store.set('nv_role_' + sel.getAttribute('data-role-preview'), sel.value); apply(); NV.toast('Viewing as ' + esc(sel.options[sel.selectedIndex].text) + '. Actions outside this role are switched off.', 'info', 4000); });
    apply();
  });
})();
