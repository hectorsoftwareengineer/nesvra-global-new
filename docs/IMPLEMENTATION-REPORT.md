# Implementation report

NESVRA Global frontend, version 2.0.0, 7 December 2026. Supersedes version 1.0.0-phase1 (26 November 2026).

## 1. Summary

The supplied plain-PHP frontend was audited and extended without changing its architecture: the front controller, route registry, workspace generator, component library, data provider and configuration file all remain, and every original URL still works. The release completes the public marketing site, authentication and security experience, internationalisation, administration controls, CMS, SEO and PWA, connects every control to one data-access layer, and removes all development-stage language from what customers see without making a single false operational claim.

| Measure | Version 1.0 | Version 2.0 |
|---|---|---|
| Registered routes | 825 | 827 (plus two redirects for old addresses) |
| Pages crawled with status 200 | not recorded | 896 of 896, on PHP's server and on Apache |
| Countries / currencies | 22 / 13 | 249 ISO countries with flags and dial codes / 163 ISO currencies (13 display currencies) |
| Interface languages | 7, partial | 7 including Arabic RTL, plus 411 workspace labels in each |
| API endpoints in the registry | 95 | 121 |
| Open Graph images | 1 (app icon) | 22 section images |
| Development-stage terms ("preview", "Phase 2", "sample data", "demo", "not connected" and similar) | over 450 occurrences in views, data and scripts | 0 visible to users |
| Scripted browser checks | none recorded | 38 functional, 1 keyboard, 88-page responsive sweep at five widths |

## 2. Requested work and where it was delivered

| Directive section | Delivered | Main files |
|---|---|---|
| 4.1 Audit and correction | 43 findings corrected | `docs/CORRECTION-REGISTER.md` |
| 4.2 Complete pages | Every route renders complete content; thin Help Centre, guide, eSIM, careers and brand pages expanded | `core/data/content-help.php`, `content-pages.php`, `views/public/brand.php` |
| 4.3 Header and footer | Top bar, five mega menus with descriptions, locale menu, search, account, mobile drawer, keyboard support; full footer | `partials/header.php`, `footer.php`, `locale-menu.php`, `data/navigation.php` |
| 5 Marketing transformation | 25-section homepage; sales content for 21 services; dashboard and phone mock-ups | `public/home.php`, `data/sales.php`, `partials/sales-sections.php`, `mock-*.php` |
| 6 Images | 22 Open Graph images, 249 flags, world dot map, icons and maskable icons | `assets/img/` |
| 7 Authentication and security | Full sign-in, registration, verification, 2-step, recovery, devices, passkeys, closure, step-up, Google and Facebook OAuth | `views/auth/auth.php`, `lib/OAuth.php`, `assets/js/api.js`, `platform.js` |
| 8 Internationalisation | Countries, currencies, languages, RTL, admin management | `data/geo-*.php`, `i18n*.php`, `docs/tools/generate-geo.py` |
| 9 Frontend functionality | `NV.api` layer, declarative forms and actions, truthful results for external operations | `assets/js/api.js`, `app.js`, `core/lib/ApiClient.php` |
| 10 Workspaces | Eight workspaces audited, translated navigation, chooser, role selector, live-data readiness | `layouts/workspace.php`, `public/demo.php` (chooser), `data/workspaces.php` |
| 11 Charts | Accessible charts; deterministic datasets; live figures only from the API | `lib/components.php`, `assets/js/workspace.js` |
| 12 CMS | Homepage manager, page headline editor, navigation manager, announcements, article editor with SEO, status, scheduling and social image | `workspace/views/homepage-sections.php`, `nav-manager.php`, `data/forms.php` |
| 13 SEO | Unique titles and descriptions on all 285 public and authentication pages, canonical, Open Graph, Twitter, structured data, generated robots and sitemap | `partials/head.php`, `views/system/` |
| 14 Settings | Settings apply across the platform | `assets/js/platform.js` (`NV.applySettings`) |
| 15 PWA | New manifest and service worker | `manifest.webmanifest`, `sw.js` |
| 16 Integration readiness | Live reads, generic workspace contracts, generated API and data-contract documents | `lib/DataProvider.php`, `docs/API-INTEGRATION-SPECIFICATION.md` |
| 17 Clean presentation | Operational language throughout | all views and data files |
| 19 Responsiveness and accessibility | Fixed overflow, lost clicks, focus handling | see register |
| 20 QA | Lint, crawl, functional, responsive, security, Apache deployment tests | `docs/FRONTEND-TEST-REPORT.md` |
| 23 Deliverables | ZIP, report, matrix, documentation, Word access guide, cPanel guide | see section 6 |

## 3. Additional improvements beyond the directive

These were not explicitly requested but were needed for a dependable product:

1. **Live-mode honesty.** With the `http` adapter, figures written into views are never displayed; tiles, balances and charts are filled from a new `workspace.metrics` contract, lists and records from `workspace.datasets.list` and `workspace.datasets.show`, and failed reads show "could not be loaded" (record pages return 503, not 404).
2. **Generated documentation.** Routes, page inventory, the API registry and dataset schemas are generated from the code (`docs/tools/generate-route-docs.php`), so they cannot drift again.
3. **Reproducible geography.** `docs/tools/generate-geo.py` regenerates the country and currency registries byte-for-byte from pycountry, Unicode CLDR, libphonenumber and flag-icons.
4. **Private-page caching headers** (`no-store` and `X-Robots-Tag`) and **HSTS/COOP**.
5. **CSP that follows the API origin** and double-submit CSRF support for the `http` adapter.
6. **Service worker versioned asset caching** so updates reach users without a manual cache bump.
7. **Real Apache testing** of the supplied `.htaccess` at a domain root and in a subfolder.
8. **Workspace chooser** at `/workspaces` with "Clear data on this device".

## 4. Key decisions

Recorded in `docs/DECISIONS-AND-CONFLICTS.md` (section "Version 2.0 decisions"). The most important:

- **Walkthrough access instead of demo accounts.** The directive asks for dashboard credentials only if genuinely configured. None exist, so access is a documented role-based walkthrough (`access.mode = walkthrough`) and no password appears anywhere.
- **Local adapter keeps platform-owned records, never external outcomes.** Profiles, saved recipients, CMS and configuration changes work end to end in the browser; payments, fulfilment, payouts, bookings, identity checks, messages and code reveals return `service_unavailable`.
- **`000000` is always an incorrect code in walkthrough access,** so reviewers can see the error, attempts and lockout states.
- **Social sign-in is real code, not a simulation.** It completes only with environment-variable credentials and the backend.

## 5. Limitations and owner actions

| Item | Action needed |
|---|---|
| Live operations (payments, supplier fulfilment, payouts, bookings, identity checks, messaging) | Backend and contracted providers (`PHASE-2-BACKEND-REQUIREMENTS.md`) |
| Catalogue brands and prices | Replace with the contracted catalogue through `catalogue.products.list` |
| Company details, domain, social accounts, app listings | Fill `core/config.php` with verified values |
| OAuth credentials | Set the four environment variables |
| Legal pages | Legal review per market |
| Translations | Native-speaker review; translate long-form articles |
| PHP 8.1 and 8.2 | Expected to work (no newer syntax found) but only PHP 8.3 was executed |
| Other browsers, real devices, screen readers, PWA installation | Test on the staging host over HTTPS |
| Walkthrough figures on overviews | Illustrative; they disappear automatically with the live adapter |

## 6. Delivered files

| File | Content |
|---|---|
| `NESVRA-Global-PHP-Frontend-v2.0.0-CPANEL-READY.zip` | Complete project in a `nesvra-global` folder (no development history) |
| `NESVRA-GLOBAL-Dashboard-Access-and-Platform-Navigation-Guide.docx` | Word guide to the eight dashboards |
| `docs/IMPLEMENTATION-REPORT.md` | This report |
| `docs/REQUIREMENTS-IMPLEMENTATION-MATRIX.md` | Section-by-section coverage |
| `docs/CORRECTION-REGISTER.md` | Every finding and fix |
| `docs/FRONTEND-TEST-REPORT.md` | What was tested, how, and what was not |
| `docs/CPANEL-INSTALLATION-GUIDE.md` | Deployment, verification, backup and rollback |
| `docs/DASHBOARD-ACCESS-GUIDE.md` | Markdown source of the Word guide |
| Other documents in `docs/` | Architecture, authentication and security, internationalisation, API specification, data contracts, backend requirements, provider matrix, routes, page inventory, decisions, assets, URL configuration |
