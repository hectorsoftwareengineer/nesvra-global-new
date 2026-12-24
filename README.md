# NESVRA Global frontend

Version 2.0.0, 7 December 2026.

NESVRA Global is a global digital marketplace: eSIMs, airtime and data, gift cards, gaming credit, digital products, bills, flights and hotels, with a wallet where licensed. It includes workspaces for customers, agents, merchants, corporate buyers, developers and partners, and the internal Administration and Operations consoles.

This package is the complete PHP frontend for cPanel hosting. It needs no database, Composer or Node. Every page, menu, form and control is implemented. Operations that need the NESVRA backend and licensed providers (payments, supplier fulfilment, payouts, transfers, bookings, identity checks, messaging) are routed through one data-access layer and, until that backend is connected, state plainly that nothing was charged, sent or booked. Nothing is ever simulated as successful.

## What is in the package

| Path | Purpose |
|---|---|
| `index.php` | Front controller. Every page request goes through it. |
| `.htaccess` | Clean URLs, blocks `core/` and `docs/`, caching and compression. |
| `core/config.php` | The file you normally edit: name, URL, API adapter, access mode, OAuth providers, security, languages, SEO, company details. No secrets. |
| `core/routes.php` | Central route registry (827 routes, including generated workspace routes). |
| `core/bootstrap.php` | Request handling, security headers, caching headers, robots, sitemap, OAuth endpoints. |
| `core/lib/` | Helpers, components, data provider, API adapters (`LocalAdapter`, `HttpApiAdapter`), OAuth (`OAuth.php`). |
| `core/data/` | Catalogue, geography (249 ISO countries, ISO 4217 currencies), translations, navigation, sales content, Help Centre, workspaces, API endpoint registry. |
| `core/views/` | Layouts, partials, public pages, authentication, onboarding and workspace views. |
| `assets/` | CSS (`nesvra.css`, `nesvra-pro.css`), JavaScript, self-hosted fonts and icons, Chart.js, flags, Open Graph images, illustrations. |
| `manifest.webmanifest`, `sw.js` | Installable progressive web app. Private pages are never cached. |
| `docs/` | All documentation. Blocked from the web by `.htaccess`. |

## Requirements

- PHP 8.1 or newer (8.2 or 8.3 recommended) with `json` and `mbstring`. `curl` is needed only for Google and Facebook sign-in.
- Apache with `mod_rewrite` and `mod_headers` (standard on cPanel). Without rewrite, set `url.pretty_urls` to `false`.

## Quick start

- cPanel: follow `docs/CPANEL-INSTALLATION-GUIDE.md`.
- Local: `php -S 127.0.0.1:8080 index.php` from this folder, then open http://127.0.0.1:8080.
- Dashboards: `docs/DASHBOARD-ACCESS-GUIDE.md` (also supplied as a Word document).

## Two settings that decide behaviour

| Setting | Supplied value | Meaning |
|---|---|---|
| `api.adapter` | `local` | Platform-owned records are kept in the browser so every workflow can be reviewed; provider operations return `service_unavailable`. Set to `http` with `api.base_url` to use the NESVRA backend. |
| `access.mode` | `walkthrough` | Sign-in and verification screens run locally for review (no accounts exist). Set to `live` when the identity service is connected. |

## Where to start reading

| Question | Document |
|---|---|
| What was done in this release? | `docs/IMPLEMENTATION-REPORT.md`, `docs/CORRECTION-REGISTER.md` |
| Which requirements are covered? | `docs/REQUIREMENTS-IMPLEMENTATION-MATRIX.md` |
| How do I install and update it? | `docs/CPANEL-INSTALLATION-GUIDE.md`, `docs/URL-AND-PATH-CONFIGURATION.md` |
| How do I open each dashboard? | `docs/DASHBOARD-ACCESS-GUIDE.md` |
| How is the code organised? | `docs/FRONTEND-ARCHITECTURE.md` |
| How do sign-in, 2-step verification and social sign-in work? | `docs/AUTHENTICATION-AND-SECURITY.md` |
| Languages, countries and currencies | `docs/INTERNATIONALISATION.md` |
| Which pages exist? | `docs/PAGE-INVENTORY.md`, `docs/FRONTEND-ROUTES.md` |
| What was tested and how? | `docs/FRONTEND-TEST-REPORT.md` |
| What must the backend do? | `docs/PHASE-2-BACKEND-REQUIREMENTS.md`, `docs/API-INTEGRATION-SPECIFICATION.md`, `docs/DATA-CONTRACTS.md`, `docs/PROVIDER-MATRIX.md` |
| What was decided and why? | `docs/DECISIONS-AND-CONFLICTS.md` |
| Images, flags and third-party files | `docs/ASSET-USAGE-REPORT.md` |

## Information still needed from the project owner

Company legal entity and registration, address, support, sales and press contacts, verified social accounts, the production domain, app store listings, the contracted suppliers and payment providers, OAuth client credentials, and the licensing position for regulated services (wallet, transfers, FX, cards). The matching fields in `core/config.php` are empty, and the interface hides anything that depends on them rather than showing invented details.
