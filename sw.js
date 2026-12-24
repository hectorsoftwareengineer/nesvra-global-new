/* NESVRA service worker.
   - Static assets: cache first, versioned (bump VERSION on every release).
   - Public pages: network first with an offline copy of pages already visited.
   - Never cached: workspaces, account, authentication, checkout, cart, orders, API calls and any request
     carrying credentials beyond same-origin page loads. Financial and personal data are never stored. */
const VERSION = 'nesvra-2.0.1';
const STATIC = ['assets/css/nesvra.css', 'assets/css/nesvra-pro.css', 'assets/css/remixicon.css', 'assets/js/app.js', 'assets/js/api.js', 'assets/js/platform.js', 'assets/js/commerce.js', 'assets/js/workspace.js', 'assets/js/rihana.js', 'assets/fonts/inter.woff2', 'assets/fonts/jakarta.woff2', 'assets/fonts/remixicon.woff2', 'assets/img/brand/nesvra-logo.png', 'assets/img/brand/icon-192.png'];
const PRIVATE = /\/(app|agent|merchant|corporate|developer|partner|admin|ops|workspaces|checkout|cart|order|orders|login|register|verify-[a-z]+|two-factor|forgot-password|reset-password|security|account|auth|onboarding|support\/ticket|track-order|search|wishlist|recently-viewed)(\/|$)/;
const OFFLINE = '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline | NESVRA</title><body style="font-family:system-ui;padding:48px 24px;text-align:center;color:#18243A"><h1>You are offline</h1><p>This page has not been opened on this device yet. Reconnect and try again.</p><p>Your account, orders and codes always need a connection.</p></body>';
self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(VERSION).then((c) => c.addAll(STATIC.map((p) => new URL(p, self.registration.scope).toString()))));
});
self.addEventListener('message', (e) => { if (e.data === 'skip-waiting') self.skipWaiting(); });
self.addEventListener('activate', (e) => {
  e.waitUntil(caches.keys().then((ks) => Promise.all(ks.filter((k) => k !== VERSION).map((k) => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== location.origin) return;
  const scopePath = new URL(self.registration.scope).pathname.replace(/\/$/, '');
  const path = url.pathname.slice(scopePath.length) || '/';
  if (PRIVATE.test(path) || url.searchParams.has('route') && PRIVATE.test(url.searchParams.get('route') || '')) return;
  if (path.startsWith('/assets/')) {
    // Asset URLs carry ?v=<file time>, so an exact match is always the current file. A changed file has a new
    // URL, is fetched from the network and cached; any older copy is used only when the network is unavailable.
    e.respondWith(caches.match(req).then((r) => r || fetch(req).then((res) => { if (res.ok) { const copy = res.clone(); caches.open(VERSION).then((c) => c.put(req, copy)); } return res; })
      .catch(() => caches.match(req, { ignoreSearch: true }))));
    return;
  }
  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).then((res) => {
      if (res.ok && !res.headers.get('Cache-Control')?.includes('no-store')) { const copy = res.clone(); caches.open(VERSION).then((c) => c.put(req, copy)); }
      return res;
    }).catch(() => caches.match(req).then((r) => r || new Response(OFFLINE, { headers: { 'Content-Type': 'text/html; charset=utf-8' } }))));
  }
});
