# Correction register

Version 2.0.0, 7 December 2026. Every defect, gap or risk found while auditing the supplied frontend (version 1.0.0-phase1), what was changed, and how the change was verified. Severity: **High** (wrong behaviour, security or truthfulness risk), **Medium** (missing capability or broken experience), **Low** (polish or documentation).

Verification methods: **Crawl** (all 827 routes and every parameterised template, 896 pages, under PHP's server and Apache 2.4), **Flow** (scripted Chrome tests in `docs/FRONTEND-TEST-REPORT.md`), **Sweep** (Chrome at 390, 768, 1024, 1280 and 1440 px for console errors, overflow and broken images), **Apache** (real Apache with the supplied `.htaccess`), **Review** (code reading), **Lint** (`php -l`, `node --check`).

## A. Truthfulness and development-stage language

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| A1 | High | Customer-facing text contained development-stage language: about 254 uses of "preview", 90 of "Phase 2", 34 "not connected", 23 "Preview only", 23 "demo", 15 "Phase 1", 10 "Sample data", 3 "Coming soon", plus `sample_tag()` badges on 22 views. | Rewrote every message in operational language. `sample_tag()` returns nothing; badges use a factual vocabulary (Indicative, Credentials required, Licence required, Not configured, Unavailable). | Crawl banned-word scan: 0 visible occurrences (two remaining hits are an HTML attribute and a form label) |
| A2 | High | Writes returned `501 preview_only`, and several flows (checkout, travel booking, code reveal, top-ups) simulated success in the browser. | New `LocalAdapter`: platform-owned records are stored; external operations return `service_unavailable` with a specific message saying nothing was charged, sent or booked. Checkout ends on `/checkout/payment-result?status=unavailable`. | Flow tests 7, 9; Review |
| A3 | High | Float allocation, payment-link creation, refund decisions and ledger adjustments completed locally as if money had moved. | Added to the external list with "Not posted to the ledger" and "Payment link not created" messages. | Review; API spec "Service" column |
| A4 | High | With the `http` adapter, workspace KPI tiles, balances, charts and lists would still show the bundled illustrative figures as if live. | `kpi()`, `fig()` and `chart()` render empty in live mode and are filled from `workspace.metrics`; lists and records come from the API; failed reads show "could not be loaded" and never fall back to bundled data. | Live-mode render scan of all 8 overviews and 7 specialised views |
| A5 | Medium | `config.php` carried a `demo_credentials` block, and a `preview` block. | Removed. Access is documented as a walkthrough procedure with no credentials (`DASHBOARD-ACCESS-GUIDE.md`). | Review |
| A6 | Medium | Mock-ups and a code sample showed an invented domain. | Mock-ups show "NESVRA · /path"; code samples use `$NESVRA_API`; config comments use `YOUR-DOMAIN`. | grep for domain strings: 0 |
| A7 | Medium | Organization structured data and footer could show social links and contacts that were not verified. | JSON-LD `sameAs` and `contactPoint`, and footer social icons, render only when configured in `company.*`. | Review |

## B. Security and privacy

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| B1 | High | Workspace, account, authentication and checkout pages sent no `Cache-Control`, so shared caches could store them. | `Cache-Control: no-store, private, max-age=0`, `Pragma: no-cache` and `X-Robots-Tag` on every private page; public pages `no-cache`. | Flow test "workspace: noindex and no-store"; Apache header check |
| B2 | High | No step-up verification existed; sensitive buttons opened a "preview" message. | Risk-based step-up dialog (`NV.stepUp`, `NV.guard`) driven by `security.step_up_actions` (18 actions), with attempts, lockout, resend timer and trusted device. | Flow tests 3, 4 |
| B3 | High | The step-up error message was never visible (`.field-error` only displays inside `.field.has-error`). | Standalone alerts with `role="alert"` now display. | Flow "step-up: wrong code shows error" |
| B4 | Medium | No HSTS or Cross-Origin-Opener-Policy. | HSTS sent over HTTPS only; COOP `same-origin`. | Review; header check |
| B5 | Medium | With the `http` adapter, CSP `connect-src 'self'` would block the API, and no CSRF token reached the browser. | CSP adds the configured API origin; writes send `X-XSRF-TOKEN` from the backend cookie (or the page token); idempotency keys can be supplied by the caller. | Header check with a test API origin |
| B6 | Medium | Revealing a delivered code used the "API key" step-up label. | Own action `code_reveal` ("show this code"). | Flow test 3 |
| B7 | Medium | Duplicate `X-Content-Type-Options` and `Referrer-Policy` under Apache. | `.htaccess` uses `Header set` so Apache replaces PHP's value. | Apache header check |
| B8 | Low | Storage audit. | Confirmed no password, OTP, recovery code, TOTP secret, card, bank, identity or token data is stored; drafts exclude sensitive names; 2-step setup stores only "enabled" and the method name. | Flow "storage" test; Review |

## C. Authentication

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| C1 | High | No social sign-in. | Google and Facebook authorization code flow with PKCE, single-use state, OIDC nonce and audience checks, ten-minute expiry, account-exists linking (`/auth/link`), and plain messages for cancelled, expired, failed and unavailable attempts. Credentials only from environment variables. | Review; route checks |
| C2 | Medium | Social buttons would show in live access even when unusable. | Live access shows only configured providers; walkthrough shows them and returns "not available". | Render check in both modes |
| C3 | Medium | Passkey buttons were placeholders, then sent only the credential id. | Full WebAuthn options decoding and attestation/assertion payload (`auth.passkeys.options`, `auth.passkeys.verify`). | Review |
| C4 | Medium | No 2-step setup. | Authenticator setup with QR code (vendored qrcode-generator), manual key, confirmation and eight downloadable recovery codes, in every workspace's security area. | Flow "2FA setup: QR code rendered" |
| C5 | Medium | Verification screens lacked attempt counts, resend timers, method choice, recovery and lockout. | Added to verify-email, verify-phone, two-factor, recovery; `000000` demonstrates the incorrect-code path in walkthrough access. | Flow tests 2 |
| C6 | Medium | Registration lacked a full country list, dial codes and password guidance. | Searchable country picker with flags (249 countries), dial code synced to phone, strength meter and rules. | Flow "register: country select" |
| C7 | High | After a failed submit, the first click on Submit was lost: the error text under a field was removed on blur, moving the button between press and release. | Errors clear while typing, so the layout is stable before the click. | Flow tests 1 (reproduced, then passing) |

## D. Navigation, header and footer

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| D1 | Medium | Header (84 lines) had simple menus without descriptions, no top bar or country, language and currency selectors in one place. | Top bar, five mega menus with descriptions and a featured panel, locale menu, search, account and register actions, and a mobile drawer, all from `navigation.php`. | Sweep; Flow "mobile drawer" |
| D2 | Medium | Mega menus could not be used with arrow keys. | ArrowDown opens and focuses; ArrowUp/Down, Home, End move; Escape closes and returns focus. | Scripted keyboard test |
| D3 | Medium | Footer (32 lines) lacked most required groups. | Company, products, eSIM, gift cards and digital, gaming, travel, business, agents and partners, developers, help, legal, country and language, newsletter, verified-only social links, copyright. | Crawl links: 0 broken |

## E. Content, marketing and SEO

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| E1 | Medium | Homepage did not follow a decision-led structure. | 25 sections with `data-home-section` keys, editable order, visibility and text from Administration. | Flow "homepage section hidden / reset" |
| E2 | Medium | Product and service pages shared generic copy. | Sales content for 21 services (`sales.php`) rendered by `sales-sections.php`; dashboard and phone mock-ups. | Crawl; visual review |
| E3 | Medium | 112 public pages had fewer than 150 words, including Help Centre topics of 28 to 40 words. | Help topics, guides, eSIM guides, careers and brand pages expanded with substantive, policy-consistent content (`content-help.php`). Functional screens (search, booking steps) are intentionally short. | Crawl word counts |
| E4 | Medium | One Open Graph image (the app icon) for every page; no `summary_large_image`. | 22 section-specific 1200x630 images, `og:locale`, Twitter large cards. | Review; Crawl assets |
| E5 | High | Static `robots.txt` blocked all indexing. | Generated `/robots.txt` honouring `seo.indexing` and the install path, excluding private routes, listing the sitemap. | Apache root and subfolder checks |

## F. Internationalisation

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| F1 | High | Only 22 countries and 13 currencies existed. | 249 ISO 3166-1 countries and 163 ISO 4217 currencies from authoritative sources, reproducible with `docs/tools/generate-geo.py` (output byte-identical). | Generator diff |
| F2 | Medium | Interface translation covered a small set of keys; workspaces were English only. | Expanded keys across public, authentication and validation; 411 workspace labels in six languages; RTL for Arabic. | Flow "Arabic renders RTL", "French html lang" |
| F3 | Medium | Administration could not change countries, currencies or languages platform-wide. | Countries, currencies and languages pages with switches that apply to every selector; translation CSV export and checked import. | Flow "France removed / restored" |
| F4 | Low | A switched country toggle stayed changed when verification was cancelled. | Toggle reverts unless verification succeeds. | Flow "cancelled verification keeps toggle on" |

## G. Layout, accessibility and PWA

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| G1 | Medium | At tablet width, wide tables pushed the whole page sideways: absolutely positioned screen-reader labels escaped the scroll container. | `.table-wrap` is a containing block. | Sweep at 390, 768, 1024 |
| G2 | Low | Onboarding upload fields generated `id` values containing spaces. | Slugged ids. | Crawl |
| G3 | Medium | Service worker served assets with `ignoreSearch`, so updated CSS and JS stayed stale until a manual version bump; manifest lacked maskable icons and shortcuts. | Exact-match asset caching (new versions fetched), offline fallback to any cached copy, new manifest and icons; private routes and `no-store` responses never cached. | Review |

## H. Data access and integration readiness

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| H1 | High | `NesvraData` claimed to call the API with the `http` adapter but always read bundled files. | Live reads for products, eSIM plans, datasets and records; new generic contracts `workspace.datasets.list`, `workspace.datasets.show`, `workspace.metrics`. | Live-mode render checks (503 on failed record read, notices) |
| H2 | Medium | Browser actions were wired ad hoc; no shared endpoint layer. | `NV.api.call` and declarative `data-endpoint`, `data-stepup`, `data-confirm-endpoint`, `data-secure-action`; 121 registered endpoints. | Flow tests; Review |
| H3 | Low | API, data-contract, route and inventory documents were hand-maintained and out of date. | Generated by `docs/tools/generate-route-docs.php`. | Generator run |

## I. Deployment

| ID | Severity | Finding | Correction | Verified |
|---|---|---|---|---|
| I1 | High | Regression introduced during this release and corrected before delivery: an editing command damaged the `<FilesMatch>` line in `.htaccess`, which would have caused HTTP 500 on Apache. | Restored and verified under real Apache; the file now matches the original apart from the header comment and header directives in B7. | Apache: 896 pages 200 |
| I2 | Low | A stray file created by the same command. | Removed; packaging excludes it. | Directory listing |
| I3 | Low | Installation guide referred to the old static `robots.txt` and had no backup or rollback steps. | Rewritten deployment guide. | Review |

## Not changed (outside the frontend or needing the owner's decision)

- Product catalogue brands and prices are illustrative and must be replaced by the contracted suppliers' catalogue through `catalogue.products.list`.
- Legal pages are drafts subject to legal review in each market.
- Non-English strings need native-speaker review.
- Company details, social accounts, app listings, the domain and OAuth credentials are empty until supplied.
