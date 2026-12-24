# Requirements implementation matrix

Version 2.0.0, 7 December 2026. Maps each section of the master implementation directive to what was delivered, where, and how it was verified.

Status values:

- **Done**: implemented and verified in this release.
- **Done; live operation needs backend**: the interface, validation, states and data contract are complete; the real operation runs once the NESVRA backend and licensed providers are connected. The interface never reports such an operation as successful.
- **Partly done**: implemented with a stated limit.
- **Owner input**: cannot be completed without information or decisions only the project owner can supply.

Test references: **Crawl**, **Flow**, **Sweep**, **Apache**, **Live** (see `FRONTEND-TEST-REPORT.md`). Correction IDs refer to `CORRECTION-REGISTER.md`.

## 2-3. Understand and preserve the existing project

| Requirement | Status | Evidence |
|---|---|---|
| Audit before modifying; preserve routes, components, configuration, data provider, conventions | Done | All 825 original routes kept (827 now, plus redirects `/demo` to `/workspaces` and `/admin/demo-access` to `/admin/app-links`); `NesvraData` and the adapter interface extended, not replaced; `nesvra.css` tokens kept and extended by `nesvra-pro.css` |
| Eight workspaces preserved | Done | `/app`, `/agent`, `/merchant`, `/corporate`, `/developer`, `/partner`, `/admin`, `/ops` |
| No incompatible dependencies, no URL changes, no security weakening | Done | No build step or package manager; CSP unchanged in strictness (`script-src 'self'`) |

## 4. Primary implementation

| Requirement | Status | Evidence |
|---|---|---|
| 4.1 Complete system audit and correction | Done | `CORRECTION-REGISTER.md` (43 entries) |
| 4.2 Complete all pages and sections | Done | Crawl: 896 pages, all 200, 0 broken links or assets, 0 untested templates |
| 4.3 Header: logo, mega menus, country, language, currency, search, account, register, mobile drawer, keyboard access | Done | `partials/header.php`, `locale-menu.php`, `navigation.php`; Flow (drawer), keyboard test (D2) |
| 4.3 Footer: all required groups, newsletter, verified-only social links, copyright | Done | `partials/footer.php`; social links render only from `company.social` |

## 5. Marketing website

| Requirement | Status | Evidence |
|---|---|---|
| 5.1 Three-second rule (what, outcome, who, access, value, next action) | Done | Homepage hero and every sales page lead |
| 5.2 Decision-based copy | Done | `sales.php` (21 services): outcomes, who it is for, how it works, proof points, objections, FAQs, calls to action |
| 5.3 Homepage with the 26 listed parts | Done | 25 sections in `public/home.php` plus the footer; order, visibility and text editable in Administration (Flow) |
| 5.4 Dedicated sales page for every product and service | Done | eSIM (country, regional, global), airtime, international airtime, mobile data, gift cards, gaming, digital products, bills, travel, flights, hotels, marketplace, business, agents, merchants, corporate, developers, white-label |
| 5.5 Premium visual design | Done | `nesvra-pro.css`; Sweep at 390-1440 px |

## 6. Images and graphical assets

| Requirement | Status | Evidence |
|---|---|---|
| Relevant local images, licensed | Done | Existing media kept; flags (flag-icons, MIT); world dot map generated from land-mask data |
| NESVRA dashboard and product mock-ups | Done | `partials/mock-dashboard.php` (6 kinds), `partials/mock-phone.php`, built in HTML and CSS, no invented domain |
| SEO and social images | Done | 22 Open Graph images, 1200x630, per section |
| Photographs of real people specific to NESVRA | Owner input | Only existing licensed media used; no stock people added |

## 7. Authentication and security

| Requirement | Status | Evidence |
|---|---|---|
| 7.1 Registration, login, account type, email and phone verification, recovery, reset, devices, sessions, restrictions, closure | Done; live operation needs backend | `AUTHENTICATION-AND-SECURITY.md` section 2; Flow tests 1-2 |
| 7.2 2-step verification with authenticator, email, SMS, recovery codes, trusted devices, risk-based step-up | Done; live operation needs backend | Step-up on 18 actions; QR setup; Flow tests 3, 4, 2FA setup |
| Passkeys | Done; live operation needs backend | Full WebAuthn payloads (C3) |
| 7.3 Google and Facebook (state, nonce, PKCE, callback, linking, conflicts, no fabricated success) | Done; live operation needs backend and credentials | `core/lib/OAuth.php` |

## 8. Internationalisation

| Requirement | Status | Evidence |
|---|---|---|
| 8.1 Authoritative country list with flags and dial codes | Done | 249 countries, flags, dial codes; generator reproduces data exactly |
| 8.2 ISO 4217 currencies, symbols, minor units | Done | 163 currencies; 13 display currencies with indicative rates |
| 8.3 Languages across public pages, authentication and dashboards; RTL | Partly done | Interface strings and all 411 workspace labels in 7 languages, Arabic RTL (Flow). Long-form articles and legal pages are English and need professional translation; non-English strings need native review |
| 8.4 Administrative management propagating everywhere | Done | Countries, currencies, languages pages; Flow (France off and on) |

## 9. Frontend functionality

| Requirement | Status | Evidence |
|---|---|---|
| Every control functional (search, filters, sorting, pagination, exports, uploads with validation, forms, modals, confirmations) | Done | Flow (CSV export, search, cart, forms); Crawl |
| 9.1 Consistent data-access layer | Done | `NV.api` and `NesvraData` with `local` and `http` adapters; 121 registered endpoints |
| No sensitive data in browser storage | Done | Flow storage test; `FRONTEND-ARCHITECTURE.md` section 9 |
| 9.2 Never fabricate payments, eSIMs, bookings, accounts, emails, withdrawals | Done | `service_unavailable` for 40 external endpoint prefixes; A2, A3 |

## 10. Workspaces

| Requirement | Status | Evidence |
|---|---|---|
| 10.1-10.8 All eight workspaces audited and completed | Done; live operation needs backend | 375 workspace pages; every page crawled; `DASHBOARD-ACCESS-GUIDE.md` |
| 10.9 Shared dashboard design, workspace switching, role selector, translated navigation | Done | `layouts/workspace.php`; chooser at `/workspaces` |

## 11. Charts and data consistency

| Requirement | Status | Evidence |
|---|---|---|
| Charts work, legends, tooltips, responsive, text alternatives | Done | `chart()` with accessible summaries; Sweep |
| Related figures reconcile; no random numbers | Partly done | Datasets are generated deterministically from fixed seeds and FX tables use the same rates as prices; overview figures are fixed illustrative values for walkthrough access and are never shown with the live adapter (A4). Cross-page reconciliation of every walkthrough figure was not exhaustively audited |
| Live data separate from walkthrough data | Done | With `http`, figures come only from `workspace.metrics`; failed reads show "could not be loaded" |

## 12. CMS and content

| Requirement | Status | Evidence |
|---|---|---|
| Pages, sections, headlines, banners, announcements, navigation | Done | Homepage manager, page headline editor, navigation manager, announcement form (Flow) |
| Articles with slug, language, SEO title, meta description, canonical, status, schedule, indexing, featured and social image | Done; live persistence needs backend | Page and article editor |
| 12.1 Substantive publications (help, guides, eSIM, account, payments, refunds, legal) | Done | `content-help.php` and existing content; legal pages marked for legal review |

## 13. SEO

| Requirement | Status | Evidence |
|---|---|---|
| 13.1 Unique titles and descriptions, canonical, Open Graph, Twitter, indexing, structured data | Done | Every route has its own title and description; Organization, WebSite with SearchAction, FAQPage, BreadcrumbList and Product with Offer structured data |
| 13.2 SEO images | Done | 22 images |
| 13.3 Sitemap, robots, clean URLs, indexing rules, private routes excluded | Done | Generated `/robots.txt` (E5), sitemap index, `noindex` and `no-store` on private pages (Flow, Apache) |
| 13.4 Search and AI discoverability | Done | Factual sales and help content, FAQ structured data |

## 14. Settings

| Requirement | Status | Evidence |
|---|---|---|
| Settings change behaviour, not only appearance | Done | `FRONTEND-ARCHITECTURE.md` section 8; Flow (countries, homepage) |
| Applies platform-wide | Done; global persistence needs backend | In walkthrough access the change applies in that browser; with the backend, through `admin.config.*` |

## 15. PWA

| Requirement | Status | Evidence |
|---|---|---|
| Manifest, icons, shortcuts, offline page, update handling, never cache sensitive pages | Done | `manifest.webmanifest`, `sw.js` (G3) |
| Installation tested on a device | Not tested | Needs HTTPS hosting |

## 16. Provider and backend readiness

| Requirement | Status | Evidence |
|---|---|---|
| NesvraData, adapters, endpoint registry, contracts, provider matrix | Done | H1, H2; `API-INTEGRATION-SPECIFICATION.md`, `DATA-CONTRACTS.md`, `PROVIDER-MATRIX.md`, `PHASE-2-BACKEND-REQUIREMENTS.md` |
| No claim that a provider is contracted | Done | Providers shown as "Credentials required" |

## 17. Clean presentation

| Requirement | Status | Evidence |
|---|---|---|
| Remove development-stage language, without false operational claims | Done | A1; Crawl scan |

## 18. Administrative control

| Requirement | Status | Evidence |
|---|---|---|
| Modules, countries, currencies, languages, branding, security, SEO, CMS, providers, Rihana, users and roles | Done; global persistence needs backend | Administration workspace |

## 19. Responsiveness and accessibility

| Requirement | Status | Evidence |
|---|---|---|
| Responsive at phone, tablet, laptop, desktop | Done | Sweep at 390, 768, 1024, 1280, 1440 px |
| Keyboard access, labels, focus, error summaries, reduced motion | Done | Keyboard tests; C7 |
| Screen reader testing | Not tested | |

## 20. Quality assurance

| Requirement | Status | Evidence |
|---|---|---|
| 20.1 PHP lint; PHP 8.1, 8.2, 8.3 | Partly done | Lint on 8.3; static compatibility check for 8.1 and 8.2 (not executed) |
| 20.2 JavaScript checks | Done | `node --check`; no console errors in Sweep and Flow |
| 20.3 Route crawl including parameterised routes | Done | Crawl on two servers |
| 20.4 Functional testing | Done | 38 scripted checks plus keyboard test |
| 20.5 Chrome desktop and mobile | Done | Chrome headless with mobile emulation |
| 20.6 Security testing | Done | Headers, blocked paths, storage audit, secrets scan |
| 20.7 Fix regressions | Done | I1 caught and fixed before delivery |

## 23. Deliverables

| Deliverable | File |
|---|---|
| Complete modified project | `NESVRA-Global-PHP-Frontend-v2.0.0-CPANEL-READY.zip` |
| Implementation report | `docs/IMPLEMENTATION-REPORT.md` |
| Requirements implementation matrix | This file |
| Correction register | `docs/CORRECTION-REGISTER.md` |
| Updated technical documentation | `docs/` (README lists every document) |
| Dashboard access and navigation guide (Word) | `NESVRA-GLOBAL-Dashboard-Access-and-Platform-Navigation-Guide.docx` and `docs/DASHBOARD-ACCESS-GUIDE.md` |
| cPanel deployment guide | `docs/CPANEL-INSTALLATION-GUIDE.md` |
| Test report | `docs/FRONTEND-TEST-REPORT.md` |

## Owner input still needed

Production domain; company legal details and contacts; verified social accounts; app store listings; contracted suppliers, payment providers and their credentials; OAuth client credentials; licensing position for wallet, transfers, FX and cards; legal review of policies per market; native review of translations; real photography if wanted.
