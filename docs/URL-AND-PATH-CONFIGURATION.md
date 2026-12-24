# URL and path configuration

## Summary

Every link, form action, asset, canonical tag, sitemap entry and JavaScript request is built by four helpers in `core/lib/helpers.php`. No view writes a hard-coded root-relative URL, so the site works at a domain root, in a subfolder, and with or without clean URLs.

| Helper | Returns | Example (subfolder `/nesvra`, clean URLs) |
|---|---|---|
| `base_path()` | The install folder, no trailing slash | `/nesvra` |
| `url('/gift-cards', ['q' => 'x'])` | A page URL | `/nesvra/gift-cards?q=x` |
| `asset('css/nesvra.css')` | A static file URL with a version query | `/nesvra/assets/css/nesvra.css?v=123456` (the version is taken from the file modification time, so browsers fetch updated files after an upload) |
| `abs_url('/gift-cards')` | An absolute URL for canonical, Open Graph, sitemap | `https://example.com/nesvra/gift-cards` |

With `pretty_urls = false`, `url('/gift-cards')` returns `/nesvra/index.php?route=/gift-cards`.

## How the base path is found

1. If `url.base_url` in `core/config.php` is set, its path is used.
2. Otherwise the folder of the running `index.php` (`SCRIPT_NAME`) is used. At a domain root this is empty.

## How a request is resolved

1. Apache: an existing file (CSS, image, `sw.js`) is served directly. `core/` and `docs/` and dotfiles return 403. Everything else goes to `index.php`.
2. `nesvra_request_path()` takes `?route=` if present, otherwise the request URI minus the base path and `index.php`.
3. A trailing slash is ignored (`/gift-cards/` renders the same page, and its canonical tag points to `/gift-cards`, so search engines see one URL).
4. `nesvra_match()` looks for an exact entry in the route registry, then tries the `{param}` patterns.
5. A matched route renders its view inside its layout. Redirect routes return 301 or 302. No match returns the NESVRA 404 page with status 404.

## Browser-side URLs

JavaScript never builds URLs from `location`. The page includes a JSON block `<script id="nv-config" type="application/json">` containing `base`, `pretty`, language, currency, market, currency rates and the service worker URL, and `app.js` exposes `NV.url(path)` which follows the same rules as PHP.

## PWA scope

`manifest.webmanifest` uses relative `start_url` and `scope` (`./`) so it works in a subfolder. The service worker is registered with the base path and skips cart, checkout and all workspace paths so private or transactional pages are never served from cache.

## Tested configurations

See `FRONTEND-TEST-REPORT.md` for the actual results: domain root with clean URLs, a subfolder install, and query URLs (`pretty_urls = false`).

## Changing the domain later

Set `url.canonical_host` to the production origin. Canonical tags, `hreflang`, Open Graph URLs and the sitemap switch to it. No other file changes.
