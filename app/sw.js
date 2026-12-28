/* NESVRA App Service Worker (app/sw.js)
   - Static assets & fonts: cache first, versioned (ASSET_CACHE).
   - Approved CDN styles/fonts/scripts: stale-while-revalidate (ASSET_CACHE).
   - Blog API & public pages (including cart & favourites): network first with PAGE_CACHE fallback.
   - Never cached: workspaces, account, auth, tracking & Rihana API. */
'use strict';

const VERSION = '4.0.0';
const ASSET_CACHE = 'nesvra-app-assets-' + VERSION;
const PAGE_CACHE = 'nesvra-app-pages-' + VERSION;
const ACTIVE_CACHES = [ASSET_CACHE, PAGE_CACHE];

const STATIC_ASSETS = [
  'assets/css/style.css',
  'assets/js/main.js',
  'assets/fonts/archivo-ext.woff2',
  'assets/fonts/archivo.woff2',
  'assets/fonts/inter-ext.woff2',
  'assets/fonts/inter.woff2',
  'assets/fonts/jakarta-ext.woff2',
  'assets/fonts/jakarta.woff2',
  'assets/fonts/remixicon.woff2',
  'assets/img/brand/nesvra-logo.png',
  'assets/img/brand/icon-192.png',
  'assets/img/brand/favicon-64.png',
  'assets/img/media/phone-hand.webp',
  'assets/img/media/happy-customer.webp',
  'assets/img/media/happy-traveller.webp',
  'assets/img/media/in-flight.webp',
  'assets/img/media/travel-flight.webp',
  'assets/img/media/phone-app.webp',
  'assets/img/media/security-shield.webp'
];

const CORE_PAGES = [
  './',
  'index.php',
  'blog.php',
  'blog-api.php',
  'cart.php',
  'marketplace.php',
  'gift-cards.php',
  'esim.php',
  'airtime.php',
  'mobile-data.php',
  'gaming.php',
  'software.php',
  'bills.php',
  'deals.php',
  'favourites.php',
  'help.php',
  'faqs.php'
];

const CDN_HOSTS = new Set([
  'fonts.googleapis.com',
  'fonts.gstatic.com',
  'cdn.jsdelivr.net',
  'unpkg.com'
]);

const PRIVATE = /\/(dashboard|agent|merchant|corporate|developer|partner|admin|ops|login|register|verify|account-type|onboarding|forgot-password|reset-password|track-order|rihana-api)(\.php|\/|$)/i;
const BLOG_API_PATH = /^\/blog-api(\.php)?$/i;
const BLOG_POST_PATH = /^\/blog-post(\.php)?$/i;

const OFFLINE_HTML = '<!doctype html>' +
  '<html lang="en">' +
  '<head>' +
  '<meta charset="utf-8">' +
  '<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">' +
  '<title>Offline | NESVRA Global</title>' +
  '<style>' +
  '*{box-sizing:border-box}' +
  'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px 20px;' +
  'font-family:Figtree,Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#121111;' +
  'background:linear-gradient(180deg,#EEF3FF 0%,#F8FAFC 52%,#FFFFFF 100%)}' +
  '.card{width:100%;max-width:480px;background:#fff;border:1px solid #E2E8F0;border-radius:28px;' +
  'padding:36px 28px;text-align:center;box-shadow:0 24px 60px -24px rgba(8,31,92,.18)}' +
  '.logo{display:inline-flex;align-items:center;gap:8px;margin-bottom:20px;font-weight:800;font-size:15px;' +
  'letter-spacing:.08em;color:#081F5C;text-transform:uppercase}' +
  '.dot{width:10px;height:10px;border-radius:50%;background:#FF8A00;display:inline-block}' +
  '.badge{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;' +
  'background:#FFF7ED;border:1px solid #FED7AA;color:#B45309;font-size:12px;font-weight:600;margin-bottom:14px}' +
  'h1{margin:0 0 10px;font-size:26px;line-height:1.18;letter-spacing:-.025em;color:#081F5C}' +
  'p{margin:0 0 10px;font-size:14.5px;line-height:1.55;color:#4B5563}' +
  '.note{font-size:12.5px;color:#64748B;margin-top:8px}' +
  '.links{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:24px}' +
  '.pill{display:inline-flex;align-items:center;justify-content:center;padding:10px 18px;border-radius:999px;' +
  'font-size:13.5px;font-weight:600;text-decoration:none;border:1px solid #CBD5E1;color:#081F5C;background:#fff;' +
  'transition:background .15s,border-color .15s}' +
  '.pill:hover{background:#EEF2FF;border-color:#93C5FD}' +
  '.pill-primary{background:#081F5C;border-color:#081F5C;color:#fff}' +
  '.pill-primary:hover{background:#2563FF;border-color:#2563FF}' +
  '.retry{margin-top:18px;background:none;border:0;color:#2563FF;font-size:13px;font-weight:600;cursor:pointer;padding:6px 10px}' +
  '.retry:hover{text-decoration:underline}' +
  '</style>' +
  '</head>' +
  '<body>' +
  '<main class="card" role="main">' +
  '<div class="logo"><span class="dot" aria-hidden="true"></span><span>NESVRA Global</span></div><br>' +
  '<div class="badge">Offline mode</div>' +
  '<h1>You are offline</h1>' +
  '<p>This page has not been saved on this device yet. Reconnect to load it, or continue browsing saved sections below.</p>' +
  '<p class="note">Your cart and saved blog articles stay available offline. Account actions and payments need a connection.</p>' +
  '<nav class="links" aria-label="Available offline sections">' +
  '<a class="pill pill-primary" href="./">Home</a>' +
  '<a class="pill" href="blog">Blog</a>' +
  '<a class="pill" href="marketplace">Marketplace</a>' +
  '<a class="pill" href="cart">Cart</a>' +
  '</nav>' +
  '<button type="button" class="retry" onclick="location.reload()">Try again</button>' +
  '</main>' +
  '</body>' +
  '</html>';

function getRelativePath(url) {
  const scopePath = new URL(self.registration.scope).pathname.replace(/\/$/, '');
  return url.pathname.slice(scopePath.length) || '/';
}

function isCacheableResponse(res) {
  if (!res || !res.ok) return false;
  const cc = res.headers.get('Cache-Control') || '';
  return !/\bno-store\b/i.test(cc);
}

function resolveScopeUrl(item) {
  return new URL(item, self.registration.scope).toString();
}

function getAliasUrls(url) {
  const scopePath = new URL(self.registration.scope).pathname.replace(/\/$/, '');
  const rel = url.pathname.slice(scopePath.length) || '/';
  const aliases = [];

  if (rel === '/' || rel === '') {
    aliases.push(url.origin + scopePath + '/index.php' + url.search);
    aliases.push(url.origin + scopePath + '/' + url.search);
  } else if (/\/index\.php$/i.test(rel)) {
    aliases.push(url.origin + scopePath + '/' + url.search);
  } else if (/\.php$/i.test(rel)) {
    aliases.push(url.origin + scopePath + rel.replace(/\.php$/i, '') + url.search);
  } else if (!/\.[a-z0-9]{1,8}$/i.test(rel)) {
    aliases.push(url.origin + scopePath + rel.replace(/\/$/, '') + '.php' + url.search);
  }

  return aliases;
}

async function precacheList(cacheName, items, isPage) {
  const cache = await caches.open(cacheName);
  await Promise.all(
    items.map((item) => {
      const targetUrl = resolveScopeUrl(item);
      return fetch(targetUrl, { credentials: 'same-origin' })
        .then((res) => {
          if (isPage ? isCacheableResponse(res) : res && res.ok) {
            return cache.put(targetUrl, res);
          }
          return undefined;
        })
        .catch(() => {});
    })
  );
}

async function warmUrls(urls) {
  if (!Array.isArray(urls) || !urls.length) return;
  const cache = await caches.open(PAGE_CACHE);
  const limited = urls.slice(0, 40);
  await Promise.all(
    limited.map((raw) => {
      if (typeof raw !== 'string' || !raw.trim()) return Promise.resolve();
      let target;
      try {
        target = new URL(raw, self.registration.scope);
      } catch (_err) {
        return Promise.resolve();
      }
      if (target.origin !== self.location.origin) return Promise.resolve();
      const rel = getRelativePath(target);
      if (PRIVATE.test(rel)) return Promise.resolve();
      return fetch(target.toString(), { credentials: 'same-origin' })
        .then((res) => {
          if (isCacheableResponse(res)) {
            return cache.put(target.toString(), res);
          }
          return undefined;
        })
        .catch(() => {});
    })
  );
}

async function matchPageFallback(req, url, path) {
  const cache = await caches.open(PAGE_CACHE);
  const exact = await cache.match(req);
  if (exact) return exact;

  const aliases = getAliasUrls(url);
  for (let i = 0; i < aliases.length; i += 1) {
    const found = await cache.match(aliases[i]);
    if (found) return found;
  }

  // Only relax query-string matching when NOT viewing a specific blog post,
  // so an uncached slug never shows the wrong article.
  if (!BLOG_POST_PATH.test(path)) {
    const loose = await cache.match(req, { ignoreSearch: true });
    if (loose) return loose;
    for (let i = 0; i < aliases.length; i += 1) {
      const looseAlias = await cache.match(aliases[i], { ignoreSearch: true });
      if (looseAlias) return looseAlias;
    }
  }

  return null;
}

self.addEventListener('install', (e) => {
  e.waitUntil(
    Promise.all([
      precacheList(ASSET_CACHE, STATIC_ASSETS, false),
      precacheList(PAGE_CACHE, CORE_PAGES, true)
    ]).catch(() => {})
  );
});

self.addEventListener('message', (e) => {
  const data = e.data;
  if (data === 'skip-waiting') {
    self.skipWaiting();
    return;
  }
  if (data && typeof data === 'object' && data.type === 'WARM_URLS' && Array.isArray(data.urls)) {
    e.waitUntil(warmUrls(data.urls));
  }
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches
      .keys()
      .then((keys) =>
        Promise.all(
          keys
            .filter((key) => !ACTIVE_CACHES.includes(key))
            .map((key) => caches.delete(key))
        )
      )
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);

  // Cross-origin CDN styles/fonts/scripts: Stale-While-Revalidate in ASSET_CACHE
  if (url.origin !== self.location.origin) {
    if (!CDN_HOSTS.has(url.hostname)) return;
    e.respondWith(
      caches.open(ASSET_CACHE).then((cache) =>
        cache.match(req).then((cached) => {
          const networkPromise = fetch(req)
            .then((res) => {
              if (res && (res.ok || res.type === 'opaque')) {
                cache.put(req, res.clone());
              }
              return res;
            })
            .catch(() => cached);
          return cached || networkPromise;
        })
      )
    );
    return;
  }

  const path = getRelativePath(url);
  if (PRIVATE.test(path)) return;

  // Blog API: Network-First with PAGE_CACHE fallback
  if (BLOG_API_PATH.test(path)) {
    e.respondWith(
      fetch(req)
        .then((res) => {
          if (isCacheableResponse(res)) {
            const copy = res.clone();
            caches.open(PAGE_CACHE).then((c) => c.put(req, copy));
          }
          return res;
        })
        .catch(() =>
          caches.open(PAGE_CACHE).then(async (cache) => {
            const exact = await cache.match(req);
            if (exact) return exact;
            const aliases = getAliasUrls(url);
            for (let i = 0; i < aliases.length; i += 1) {
              const found = await cache.match(aliases[i]);
              if (found) return found;
            }
            return new Response(
              JSON.stringify({ ok: false, offline: true, error: 'Offline and no cached copy available.' }),
              { status: 503, headers: { 'Content-Type': 'application/json; charset=utf-8' } }
            );
          })
        )
    );
    return;
  }

  // Same-origin /assets/: Cache-First -> Network -> Cache (ASSET_CACHE)
  if (path.startsWith('/assets/')) {
    e.respondWith(
      caches.open(ASSET_CACHE).then((cache) =>
        cache.match(req).then((cached) => {
          if (cached) return cached;
          return fetch(req)
            .then((res) => {
              if (res && res.ok) {
                cache.put(req, res.clone());
              }
              return res;
            })
            .catch(() => cache.match(req, { ignoreSearch: true }));
        })
      )
    );
    return;
  }

  // Navigation requests: Network-First -> PAGE_CACHE fallback -> branded offline page
  if (req.mode === 'navigate') {
    e.respondWith(
      fetch(req)
        .then((res) => {
          if (isCacheableResponse(res)) {
            const copy = res.clone();
            caches.open(PAGE_CACHE).then((c) => c.put(req, copy));
          }
          return res;
        })
        .catch(async () => {
          const fallback = await matchPageFallback(req, url, path);
          if (fallback) return fallback;
          return new Response(OFFLINE_HTML, {
            headers: {
              'Content-Type': 'text/html; charset=utf-8',
              'Cache-Control': 'no-store'
            }
          });
        })
    );
  }
});
