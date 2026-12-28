# Frontend architecture

Version 2.0.0, 7 December 2026.

## 1. Goals that shaped the design

1. Runs on ordinary cPanel hosting with PHP only: no build step, no Composer, no Node, no database.
2. The backend connects **without redesigning pages**: server views read through one data provider, browser scripts call one API layer, and both swap their adapter by configuration.
3. Public marketing site and authenticated workspaces stay separate (layouts, navigation, caching, indexing) while sharing one design system.
4. Truthful behaviour: every control either completes a platform-owned action or says exactly what did not happen. Payments, fulfilment, payouts, bookings and messages are never simulated as successful.
5. One source of truth for every list that appears in more than one place (routes, navigation, countries, currencies, languages, modules, endpoints).

## 2. Stack

| Layer | Choice | Notes |
|---|---|---|
| Server | PHP 8.1+ front controller | Ports cleanly into Laravel controllers and Blade views. |
| Templates | Plain PHP views; `e()` escapes every dynamic value | Rich content passes through `rich()`, which only rewrites internal links. |
| Styles | `nesvra.css` (tokens, base components) and `nesvra-pro.css` (header, mega menus, footer, homepage, sales sections, mock-ups, authentication, step-up, country picker, RTL, reduced motion) | No CSS framework, no CDN. |
| Scripts | Vanilla JavaScript loaded in this order: `api.js`, `app.js`, `platform.js`, `commerce.js`, `workspace.js`, `rihana.js` | No inline scripts. Configuration arrives in a JSON data block. |
| Vendored libraries | Chart.js 4, qrcode-generator 1.4.4 (MIT), Remixicon, Inter and Plus Jakarta Sans (WOFF2), flag-icons 7.6.0 SVG flags (MIT) | All self-hosted. |

## 3. Request lifecycle

```
Browser -> .htaccess -> index.php -> core/bootstrap.php
  -> nesvra_headers()        CSP, HSTS (HTTPS only), COOP, nosniff, frame and referrer policy, permissions policy
  -> nesvra_request_path()   clean URL or ?route=
  -> machine endpoints       /sitemap.xml, /search-index.json, /robots.txt
  -> OAuth endpoints         /auth/oauth/{provider} and /auth/oauth/{provider}/callback
  -> nesvra_match()          route registry (exact, then {param} patterns), or redirect
  -> caching headers         private pages: Cache-Control no-store + X-Robots-Tag; public pages: no-cache
  -> render_page()           view + layout (public | auth | workspace)
```

## 4. Folder structure

```
core/
  config.php            central configuration (no secrets)
  bootstrap.php         loading, headers, dispatch
  routes.php            route registry; generates workspace routes from workspaces.php
  lib/
    helpers.php         url, asset, escaping, i18n (t, tt, tw), money, market, flags, SEO helpers, CSRF, session
    components.php      reusable UI (cards, tables, KPIs, charts, fields, country and dial-code options, notices)
    generator.php       deterministic record generator for workspace datasets
    DataProvider.php    NesvraData, the only data access point for views (db())
    ApiClient.php       NesvraAdapter interface, LocalAdapter (alias PreviewAdapter), HttpApiAdapter, external-operation list
    OAuth.php           Google and Facebook authorization code flow with PKCE, state and OIDC nonce
  data/                 registries and content (see section 5)
  views/
    layouts/            public, auth, workspace
    partials/           head, header (mega menus, drawer), footer, locale menu, overlays (step-up), sales sections, mock-ups
    public/             marketing, sales pages, catalogue, product, checkout and results, content, help, legal
    auth/               sign in, register, verification, 2-step verification, recovery, devices, closure, onboarding
    workspace/          dispatcher, generic list/detail/form/settings, overviews, specialised views
    system/             sitemap, search index, robots
docs/tools/             generators for geography data and route, inventory and API documentation
```

## 5. Registries (single sources of truth)

| Registry | File | Used by |
|---|---|---|
| Routes | `core/routes.php` | Dispatcher, sitemap, docs generator, crawler |
| Workspaces and their navigation | `core/data/workspaces.php` | Routes, sidebars, mobile bottom nav, overviews, workspace chooser |
| Header, footer and mega menus | `core/data/navigation.php` | Header, mobile drawer, footer, quick tiles; labels editable in Admin |
| Sales page content | `core/data/sales.php` | Sales sections on every product and service page |
| Modules (services) | `core/data/modules.php` | Menus, home, listings, product pages, cart, Admin module control |
| Countries | `core/data/geo-world.php` (249 ISO 3166-1) merged by `geo.php` with service availability | Every country selector, dial codes, flags, market pages, Admin countries |
| Currencies | `core/data/geo-currencies.php` (ISO 4217) merged with indicative rates in `geo.php` | Currency selector, price display, Admin currencies |
| Interface translations | `core/data/i18n.php`, `core/data/i18n-workspace.php` | `t()`, `tt()`, `tw()`, `NV.t()` |
| Datasets, forms, onboarding, settings | `datasets.php`, `forms.php`, `onboarding.php`, `settings.php` | Workspace pages |
| API endpoints and webhooks | `core/data/api-endpoints.php` (118) | Every form and action target, developer docs, API specification |
| Providers | `core/data/providers.php` | Admin provider pages, provider matrix |
| Content | `core/data/content-*.php` | Pages, guides, Help Centre (`content-help.php` extends `content-pages.php`), FAQs, legal, blog, press, knowledge base |

Adding a workspace page is one line in `workspaces.php`; its route, sidebar entry, mobile nav, detail route, sitemap exclusion and documentation follow automatically. Run `php docs/tools/generate-route-docs.php` to refresh the route, inventory and API documents.

## 6. Data access

**Server side.** Views call `db()->products()`, `db()->dataset('orders')`, `db()->record('orders', $id)`, `db()->pages()` and so on. `NesvraData` asks the adapter returned by `nesvra_adapter()`:

- `LocalAdapter` (`api.adapter = 'local'`): reads the registries, and for any write in `api_external_prefixes()` returns `service_unavailable`.
- `HttpApiAdapter` (`api.adapter = 'http'`): base URL, path parameters, JSON and multipart bodies, CSRF header, `Idempotency-Key`, connect and total timeouts, forwarding of the session cookies named in `api.forward_cookies`, and error mapping.

With the `http` adapter, `NesvraData` reads live data instead of the bundled files:

| Method | Endpoint |
|---|---|
| `products()`, `product()` | `catalogue.products.list`, `catalogue.products.show` (market passed automatically) |
| `esimPlans()`, `esimPlan()` | `esim.plans.list` |
| `dataset($name)` | The dedicated list endpoint where one exists (orders, wallet transactions, sessions, float ledger, commissions, settlements, departments, users, journals, audit), otherwise `workspace.datasets.list` |
| `record($name, $id)` | `workspace.datasets.show` |

A failed read never falls back to bundled records. The page shows "could not be loaded" (tables and record pages return 503 for a failed record read, 404 only when the API says the record does not exist), and `live_read_notice()` appears at the top of any page where a read failed. Navigation, taxonomy, content and configuration registries stay bundled in both modes.

**Figures.** Operational figures written into views go through `kpi()`, `fig()` or `chart()`. With the `http` adapter these render empty and `workspace.js` fills them from `workspace.metrics` (keys are slugs of the labels), so no illustrative figure is ever shown as live data. Counts computed from the registries in the same request use `kpi_fact()`.

**Browser side.** `NV.api.call(endpoint, payload, options)` in `assets/js/api.js` mirrors the same choice. Markup declares intent rather than calling code directly:

| Attribute | Effect |
|---|---|
| `data-endpoint="name"` on a form | Validates, calls the endpoint, shows the success panel or the truthful failure message |
| `data-endpoint-files` | Validates file type and size before the call |
| `data-stepup="action"` | Requires step-up verification first when the action is in `security.step_up_actions` |
| `data-confirm` with `data-confirm-endpoint` | Confirmation dialog, then the endpoint call |
| `data-secure-action` | Step-up, then call (for example revealing a delivered code) |

`NV.serviceMessage(endpoint)` returns the message for each kind of unavailable operation (payment, deposit, withdrawal, transfer, payout, ledger, payment link, travel search, booking, message, newsletter, ticket, identity check, card, social sign-in).

## 7. Workspaces

Eight environments share one layout: Customer (`/app`), Agent (`/agent`), Merchant (`/merchant`), Corporate (`/corporate`), Developer (`/developer`), Partner and white-label (`/partner`), Administration (`/admin`) and Operations and support (`/ops`). The chooser is `/workspaces`.

| Kind | Rendered by | Behaviour |
|---|---|---|
| overview | `workspace/overviews/<ws>.php` | KPIs, charts with text summaries, shortcuts, recent activity |
| table | `workspace/page.php` + `data_table()` | Search, filters, sort, pagination, CSV export, row actions, record detail page |
| form | `workspace/form.php` | Validation, draft saving (non-sensitive fields only), step-up where required, truthful result |
| settings | `workspace/settings.php` | Grouped settings that take effect immediately (`NV.applySettings`), change log, reset |
| bulk | `partials/bulk-tool.php` | CSV template, upload, row validation, totals, confirmation |
| view | `workspace/views/<slug>.php` | Specialised tools: wallet, ledger, module control, countries, currencies, languages, homepage manager, navigation manager, branding, API console, 2-step verification setup, provider health and others |

The role selector in the top bar narrows what the screen shows for a role. It never grants access; the backend enforces permissions.

## 8. Settings that change behaviour

| Setting (Admin) | Where it takes effect |
|---|---|
| Countries and regions (per service) | Every country selector and market list; disabled countries are removed |
| Currencies and languages | Header, footer and account selectors |
| Branding colours | All pages (CSS custom properties) |
| Maintenance notice | Banner on public pages |
| SEO indexing and title suffix | `robots` meta, `/robots.txt`, page titles |
| Password minimum length, guest checkout, cart limit | Registration, checkout and cart |
| Staff session timeout | Administration and Operations |
| Homepage sections (order, visibility, text) and page headlines | Homepage and listed pages |
| Header and footer navigation labels | Header, drawer and footer |
| Announcement banner | Top of public pages |

In walkthrough access these apply in the browser where they were made. With the `http` adapter the same actions call `admin.config.*` and `admin.cms.*` endpoints and apply for everyone.

## 9. Browser state

All keys use the `nv_` prefix. No password, OTP, recovery code, TOTP secret, card or bank detail, identity document, API secret or session token is stored.

| Key | Content |
|---|---|
| `nv_cart`, `nv_wish`, `nv_recent`, `nv_saved`, `nv_promo`, `nv_use_reward` | Shopping conveniences |
| `nv_orders` | Order requests started in walkthrough access, each with its real status (never "paid") |
| `nv_recipients_local`, `nv_recent_search`, `nv_flight`, `nv_hotel` | Saved numbers and search parameters the person chose to keep |
| `nv_draft_*` | Form drafts; sensitive field names are excluded by `NV.SENSITIVE` and password and file inputs are never saved |
| `nv_db_*` | Platform-owned records created through the local adapter |
| `nv_cfg_*`, `nv_settings_*`, `nv_modules`, `nv_config_log`, `nv_activity_log` | Configuration and settings changes made in walkthrough access, and their log |
| `nv_session` (sessionStorage) | Email and time of the walkthrough sign-in only |
| `nv_trusted_until`, `nv_stepup_lock` | Trusted-device expiry time and step-up lockout time (timestamps only) |
| `nv_role_*`, `nv_grp_*`, `nv_dismiss_*`, `nv_consent`, `nv_rihana_feedback` | Display preferences and consent choice |
| Cookies `nv_lang`, `nv_currency`, `nv_country` | Interface language, display currency, market |

Rihana history uses `sessionStorage` and masks digit sequences before storing. **Clear data on this device** on `/workspaces` removes every `nv_` key.

## 10. Security in the frontend

See `docs/AUTHENTICATION-AND-SECURITY.md`. In summary: `script-src 'self'` CSP with no inline scripts or `eval`; HSTS on HTTPS; `no-store` and `X-Robots-Tag: noindex` on every workspace, account, authentication and transactional page; CSRF token in forms; OAuth state, nonce and PKCE; secrets only in server environment variables; step-up verification for sensitive actions; `core/` and `docs/` blocked by `.htaccess` and deny files.

## 11. Progressive web app

`manifest.webmanifest` (name, theme, standard and maskable icons, shortcuts) and `sw.js` (cache `nesvra-2.0.1`). The service worker precaches the shell and offline page, serves versioned assets cache-first (asset URLs carry the file time, so a changed file is fetched fresh), serves public pages network-first, and never caches or serves from cache any workspace, account, authentication, checkout or API request, or any response marked `no-store`. A new worker activates on the next visit and removes older caches.

## 12. Accessibility and responsiveness

Semantic landmarks, skip link, visible focus, labelled controls, error summaries linked to fields, `aria-live` messages, keyboard-operable mega menus (arrow keys, Escape), modals with focus handling, chart text summaries, reduced-motion support and RTL layout for Arabic. Mobile-first layout tested at 390, 768, 1024, 1280 and 1440 px, with a navigation drawer on small screens, a collapsible workspace sidebar and a bottom navigation bar in workspaces on phones.

## 13. Internationalisation

See `docs/INTERNATIONALISATION.md`: seven interface languages including Arabic (RTL), 249 countries with flags and dial codes, ISO 4217 currencies with CLDR symbols and minor units.

## 14. Moving to Laravel

| This frontend | Laravel equivalent |
|---|---|
| `routes.php` registry | `routes/web.php` generated from the same arrays |
| `views/*.php` | Blade views (helpers become Blade directives or view composers) |
| `components.php` | Blade components |
| `NesvraData` + adapter | Service classes using repositories or the API client |
| `core/data/*.php` registries | Database seeders and the configuration service |
| `NV.api` endpoint names | Named API routes with the same names |
