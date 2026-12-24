# Frontend test report

Version 2.0.0, 7 December 2026. Only tests that were actually run are reported as passed. Section 9 lists what was not tested.

## 1. Environment

| Item | Value |
|---|---|
| PHP | 8.3.6 (CLI and Apache module). PHP 8.1 and 8.2 were not available to install in the test environment. |
| Web servers | PHP built-in server (`php -S`) and Apache 2.4 with `mod_rewrite`, `mod_headers`, `mod_deflate`, `AllowOverride All`, using the supplied `.htaccess`, at a domain root and in a subfolder (`/nesvra/`) |
| Browser | Google Chrome (headless) driven by Playwright |
| Configuration | Supplied settings (`api.adapter = local`, `access.mode = walkthrough`) unless stated; live-mode checks used `api.adapter = http` with an unreachable API origin |

## 2. Static checks

| Check | Result |
|---|---|
| `php -l` on all 214 PHP files | 0 errors |
| `node --check` on all application JavaScript and `sw.js` | 0 errors |
| PHP 8.2/8.3-only syntax or functions (`json_validate`, typed class constants, readonly classes, `#[Override]`, DNF types, `mb_str_pad`, `str_increment`, `array_find`) | None found, so the code is expected to run on PHP 8.1; not executed on 8.1 |
| Geography generator reproduces `geo-world.php` and `geo-currencies.php` | Byte-identical |
| Secrets or credentials in the package | None (no keys, passwords or tokens; OAuth secrets are read from environment variables) |
| Invented domains | None (`YOUR-DOMAIN` placeholders in documentation and comments only) |

## 3. Full route crawl

Every registered route (827) plus a real sample for every parameterised template, 896 pages, crawled under both servers.

| Measure | PHP server | Apache 2.4 |
|---|---|---|
| Pages crawled | 896 | 896 |
| HTTP status | 896 x 200 | 896 x 200 |
| Broken internal links | 0 | 0 |
| Broken assets (CSS, JS, images, fonts) | 0 | 0 |
| Templates without a tested sample | 0 | 0 |
| PHP warnings, notices or errors in logs | 0 | 0 |
| Development-stage words visible to users | 0 | 0 |

The scanner reports two false positives, both reviewed: the word "preview" in a `data-file-preview` attribute on the identity upload step, and the label "Notice text" on the maintenance settings form.

## 4. Apache deployment checks

| Address | Expected | Result |
|---|---|---|
| `/`, `/esim`, `/admin`, `/index.php?route=/esim` | 200 | Pass |
| `/core/config.php`, `/docs/README.md`, `/README.md`, `/.git/config` | 403 | Pass |
| `/nope-404` | 404 with the NESVRA page | Pass |
| Subfolder `/nesvra/…` pages, links and assets | Paths include `/nesvra/` | Pass |
| Subfolder `/nesvra/core/config.php` | 403 | Pass |
| `/robots.txt` in subfolder | Rules prefixed with `/nesvra/` | Pass |
| Asset caching | `public, max-age=2592000`; `sw.js` `no-cache` | Pass |
| Private page headers on `/admin` | `no-store, private, max-age=0`, `X-Robots-Tag: noindex, nofollow`, one `X-Content-Type-Options` | Pass |
| Compression | gzip applied to HTML | Pass |

## 5. Functional tests in Chrome (38 checks)

Script `flows.py` (23 checks): login validation; redirect to 2-step verification; incorrect code rejected with attempts left; correct code opens the workspace chooser; chooser lists 8 workspaces; step-up dialog opens for code reveal; wrong step-up code shows an error; correct code closes the dialog; code reveal gives a truthful "not available" result and no code; 249 country switches in Administration; homepage manager controls; Arabic renders right to left; French sets `lang`; payment result says nothing has been charged; registration lists 250 country options; CSP `script-src 'self'`; `nosniff`; private pages `noindex` and `no-store`; dynamic `robots.txt`; sitemap index; `core/` not served; no password or code in browser storage; no JavaScript errors. **23 of 23 passed.**

Script `flows2.py` (15 checks): switching France off requires verification, persists, and removes France from the registration list; switching it back restores it; cancelling verification leaves a switch unchanged; hiding a homepage section in Administration hides it on the homepage, and reset restores it; table CSV export downloads a file; table search filters rows; add to cart; newsletter shows no false confirmation; 2-step setup renders a QR code; mobile drawer opens and Escape closes it; no JavaScript errors. **15 of 15 passed.**

Keyboard: mega menu opens with ArrowDown, moves with ArrowDown, closes with Escape and returns focus to its button. **Passed.**

Each suite was also run against Apache: 23 of 23 and 15 of 15.

## 6. Responsive and console sweep

88 representative pages (all public sections, authentication, every workspace overview, data tables, admin configuration pages and a random sample of detail pages), each loaded, scrolled to the bottom so lazy images load, and checked for JavaScript errors, failed requests, horizontal overflow and broken images.

| Widths | Result |
|---|---|
| 390, 768, 1280 px (first run) | Overflow on 11 table pages at 768 px, caused by screen-reader labels escaping the table scroller. Fixed (correction G1). |
| 390, 768, 1024 px on the 11 affected pages after the fix | 0 issues |
| 390, 1440 px (all 88 pages) | 0 issues |
| 390, 768, 1024, 1440 px on Apache, final build | 0 issues (section 6.1) |

### 6.1 Final sweep

All 88 pages at 390, 768, 1024 and 1440 px (352 page loads) on Apache with the final build: **0 issues** (no JavaScript errors, no failed requests, no horizontal overflow, no broken images).

## 7. Live-mode checks (`api.adapter = http`, API unreachable)

| Check | Result |
|---|---|
| Public and workspace pages render | 200, under 1 second each |
| KPI tiles, balances and figures on all 8 overviews and 7 specialised views | Empty ("–"), filled only by `workspace.metrics`; no fixed figures remain apart from policy limits, alert thresholds and product denominations |
| Workspace table with failed read | "These records could not be loaded right now" notice, no rows |
| Record page with failed read | HTTP 503 and "could not be loaded" (404 is kept for records the API reports missing) |
| Catalogue pages with failed read | Page-level notice, no bundled products |
| CSP `connect-src` | Includes the configured API origin |

## 8. Bugs found by testing and fixed

C7 (lost click after validation), B3 (invisible step-up error), G1 (table overflow), B1 (missing `no-store`), F4 (toggle not reverting), D2 (mega menu keys), H1 (provider never called the API), I1 (`.htaccess` regression introduced during the work). Details in `CORRECTION-REGISTER.md`.

## 9. Not tested

- PHP 8.1 and 8.2 at runtime (static check only).
- Safari, Firefox and Edge; real iOS and Android devices (Chrome mobile emulation only).
- Screen readers (structure, labels and focus order were checked in code and with keyboard tests).
- Real Google and Facebook sign-in, passkeys with a real authenticator, and any live API, payment or supplier integration (no credentials or backend exist).
- Installation as a PWA on a device over HTTPS.
- Load and performance testing.
- Native-speaker review of translations.
