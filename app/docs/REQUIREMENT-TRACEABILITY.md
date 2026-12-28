# Requirement traceability register

> **Historical record (version 1.0).** This traceability was written for the first frontend release. The current requirement coverage is in `REQUIREMENTS-IMPLEMENTATION-MATRIX.md`; "Phase 1" below means the bundled walkthrough behaviour and "Phase 2" means the connected backend.

Requirements from the development assignment (master prompt) and the Universal Standard, with where each is implemented and how it was verified. Status: **Done** (implemented and verified in Phase 1), **Preview** (interface and behaviour complete, operation needs Phase 2), **Owner** (blocked on information or decisions from the project owner).

## Platform and structure

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R01 | PHP frontend deployable on cPanel without a backend | `index.php`, `core/`, `.htaccess`; PHP 8.1+, no database | Done | Lint, built-in server, extracted ZIP smoke test |
| R02 | Central configuration | `core/config.php` | Done | URL mode tests |
| R03 | Central route registry | `core/routes.php` (825 routes) | Done | Crawl of every route |
| R04 | API registry and data contracts | `core/data/api-endpoints.php`, `API-INTEGRATION-SPECIFICATION.md`, `DATA-CONTRACTS.md` | Done | Generated from code |
| R05 | Replaceable API adapter | `core/lib/ApiClient.php` (`PreviewAdapter`, `HttpApiAdapter`) | Done (transport) / Preview (endpoints) | Code review, lint |
| R06 | Works at root, in a subfolder and without mod_rewrite | `base_path()`, `url()`, `pretty_urls` | Done | Subfolder and query-URL tests |
| R07 | Public and authenticated environments separated | Three layouts, separate navigation, `noindex`, service worker exclusions | Done | Crawl checks robots meta |

## Public site and marketplace

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R10 | Home, about, how it works, services, countries, contact, careers, partnerships, security, accessibility, status, demo, app download | `core/views/public/*` | Done | Crawl, browser sweep |
| R11 | Marketplace with categories, brands, countries, popular, new, deals, search, compare, wishlist, recently viewed | Marketplace views, `commerce.js` | Done | Flow tests (filters, autocomplete) |
| R12 | Every division has landing, listing, product detail and purchase workflow | Gift cards, airtime, data, eSIM, gaming, digital products, bills, flights, hotels | Done / Preview (fulfilment) | Crawl, flow tests |
| R13 | Cart and multi-step checkout with honest result | `/cart`, `/checkout?step=1..4`, preview order and receipt | Preview | Flow tests (checkout blocks empty details, preview order created) |
| R14 | Order tracking and receipts | `/track-order`, receipt view | Preview | Crawl |
| R15 | Help Centre, support tickets, ticket lookup, FAQs, knowledge base | `/help/*`, `/support/*`, `/faqs`, `/knowledge` | Done / Preview (case creation) | Crawl |
| R16 | 12 blog articles, each with its own page | `core/data/content-blog.php` | Done | Crawl |
| R17 | 12 press releases, honest press coverage page | `core/data/content-press.php`, `/in-the-press` empty state | Done | Crawl, manual review |
| R18 | Legal pages | 15 drafts in `content-legal.php`, marked for legal review | Owner (review) | Crawl |

## Workspaces

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R20 | Customer workspace | `/app`, 69 pages | Preview | Crawl, browser sweep |
| R21 | Agent workspace | `/agent`, 46 pages | Preview | Crawl, browser sweep |
| R22 | Merchant workspace | `/merchant`, 51 pages | Preview | Crawl, browser sweep |
| R23 | Corporate workspace | `/corporate`, 37 pages | Preview | Crawl, browser sweep, bulk CSV test |
| R24 | Developer workspace and public developer docs | `/developer` (16 pages), `/developers/*` | Preview | Crawl |
| R25 | Partner and white-label workspace | `/partner`, 16 pages, branding preview | Preview | Crawl |
| R26 | Administration | `/admin`, 110 pages, including modules, providers, ledger, CMS, RBAC, audit | Preview | Crawl, module test |
| R27 | Operations and support console | `/ops`, 30 pages | Preview | Crawl |
| R28 | Rihana assistant and its administration | Panel on every public page, `/admin` Rihana pages, simulator | Preview | Flow tests (suggestion, handover) |
| R29 | Every list has search, filters, sort, pagination, export, record detail | `data_table()`, `workspace.js` | Done | Flow tests (paginate, filter, CSV) |
| R30 | Every sidebar item leads to an implemented page | Workspace registry and generic renderers | Done | Crawl (0 failures), link check |

## Behaviour and honesty

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R40 | Every visible control does something meaningful | `data-*` behaviours, forms, wizards, modals, confirmations | Done | Flow tests, browser sweep (no console errors) |
| R41 | Preview operations labelled honestly | **Sample data**, **Preview only**, **Requires backend**, **Regulated** labels | Done | Manual review |
| R42 | No successful simulation of financial or supplier operations | Adapter returns `preview_only`; results say what Phase 2 does | Done | Manual review |
| R43 | Module availability controls | `core/data/modules.php`, `/admin/modules`, `data-module` | Preview | Flow test (disabled module shows unavailable) |
| R44 | Role-based views | Role preview in workspace top bar | Preview | Manual check |
| R45 | Loading, empty, error, validation, unavailable states | Components `empty_state`, `notice`, `module_unavailable`, validation messages, 404 page | Done | Crawl, flow tests |

## Design, accessibility, languages

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R50 | Colourful design-token system with the specified palette | `assets/css/nesvra.css` tokens | Done | Screenshots |
| R51 | Mobile-first, no horizontal overflow | Responsive CSS and overflow guards | Done | Browser sweep at 390 and 1366 px |
| R52 | Accessibility basics | Landmarks, skip link, labels, focus, `aria-live`, chart summaries, reduced motion | Done | Manual review (no automated audit tool run) |
| R53 | Multiple languages including RTL | 7 interface languages, Arabic RTL | Done (interface) / Owner (content translation) | Flow tests (French, Arabic RTL) |
| R54 | Currency and market selection | Cookies, sample FX rates | Done (sample rates) | Flow test (currency conversion) |

## SEO, PWA, security

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R60 | SEO metadata, canonical, hreflang, Open Graph, JSON-LD, sitemap, robots | `partials/head.php`, `system/sitemap.php`, `robots.txt` | Done | Crawl, manual review |
| R61 | PWA where correct | `manifest.webmanifest`, `sw.js` (public pages only) | Done | Manual review |
| R62 | Security headers and CSP | `nesvra_headers()` | Done | Header check |
| R63 | No secrets, no sensitive data in browser storage | Secret scan, `NV.SENSITIVE` draft filter | Done | Secret scan in test report |
| R64 | No invented contacts, certifications, payment logos or press coverage | Empty config values, decisions A3, B3, B5, B7 | Done | Manual review |
| R65 | No em dash characters | Repository-wide check | Done | Character scan in test report |

## Assets and sources

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R70 | Use the supplied NESVRA assets where suitable | 11 images optimised to WebP (two edited to remove third-party names), logos and favicon | Done | `ASSET-USAGE-REPORT.md` |
| R71 | Do not import Celebuild or Delivo branding | Layout ideas only | Done | Text and file search |
| R72 | Legacy application reviewed and mapped | `SOURCE-INVENTORY.md` | Done | Generated from archive |

## Delivery

| ID | Requirement | Implementation | Status | Verified by |
|---|---|---|---|---|
| R80 | Documentation set | `README.md` and `docs/` | Done | |
| R81 | Real tests, honestly reported | `FRONTEND-TEST-REPORT.md` | Done | |
| R82 | cPanel-ready ZIP, extracted and verified | `NESVRA-Global-PHP-Frontend-CPANEL-READY.zip` | Done | Integrity test, extraction, lint and smoke test of the extracted copy |
