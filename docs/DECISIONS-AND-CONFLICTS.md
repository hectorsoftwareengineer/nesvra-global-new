# Decisions and conflicts

Each entry records what the sources said, what was decided and why. "Owner action" marks decisions the project owner should confirm.

## A. Source conflicts

| # | Conflict | Decision | Reason |
|---|---|---|---|
| A1 | The NESVRA Global Recharge document and the Universal Standard recommend Laravel. The assignment asks for a PHP frontend for cPanel with no production backend. | Plain PHP 8.1+ front controller in Phase 1, structured to port into Laravel in Phase 2 (`FRONTEND-ARCHITECTURE.md` section 12). | The assignment defines the phase and stack (Standard 3.3). Laravel without a backend adds weight and hosting requirements and gives no Phase 1 benefit. |
| A2 | The legacy PHP app (`assets.zip`) loads Tailwind, fonts and icons from CDNs. The Standard requires security headers and a production-minded frontend. | All assets self-hosted; compiled CSS; CSP `script-src 'self'`. | No third-party requests, works under CSP, works offline for the PWA. |
| A3 | The legacy site shows "PCI DSS Certified", "ISO 27001" and "Licensed" badges. No certificates were supplied. | Not carried over. The security page describes design intentions only. | Constraint: no fake security certification or licence claims. |
| A4 | The legacy app has four separate apps (User, Agent, Merchant, Admin). The architecture document lists customer, agent, merchant, corporate, developer, partner, admin, operations and Rihana environments. | Eight workspaces in one shared layout, Rihana administration inside Admin, a separate Operations and support console. | The architecture document is the newer, more complete source. One layout avoids four diverging codebases. |
| A5 | The architecture document lists flights and hotels in the product catalogue, while the checkout rules require price checks before payment. | Travel is not added to the general cart. Flights and hotels use their own search, offer, traveller, review and confirmation flow. | Fares and room prices expire quickly and need a supplier price check at booking time. Mixing them with instant products would create stale prices. |
| A6 | The blueprints include virtual cards, transfers, FX, withdrawals and wallet funding. No licence or licensed partner is documented. | Built as complete interfaces and marked **Regulated**. Every money movement ends in a clear "requires licensed partner and backend" state, never a success state. | Constraint: do not simulate a real financial operation as successful. Launch depends on licensing (owner action). |
| A7 | Reference dashboards (Celebuild, Delivo) were supplied as design references. | Used only for layout ideas (sidebar density, KPI rows, table toolbars). No names, logos, copy, colours or images imported. | Constraint: do not copy unrelated brands. |
| A8 | Design screenshots use a light, colourful style; the legacy app is mostly dark blue. | Token system built on the specified palette: emerald, purple, cyan, pink, yellow, navy and soft background. | The assignment specifies the palette. |

## B. Content and data decisions

| # | Decision | Reason |
|---|---|---|
| B1 | All product brands, mobile operators, billers, hotels and airlines in the catalogue are fictitious (for example "PlayVault" gift cards and the "NovaTel Nigeria" and "Volta Mobile" operators). | No supplier agreements exist. Using real brand names or logos would imply partnerships and could breach trademark rules. Phase 2 loads the real catalogue from suppliers. |
| B2 | Sample records are generated deterministically and labelled **Sample data**. | Pages look realistic and stay consistent between visits, without pretending to be live. |
| B3 | Company details, social accounts, app store links and demo credentials are empty in `config.php` and hidden in the interface. | Constraint: do not invent contact details, legal entities or social accounts. Owner action: supply verified values. |
| B4 | 12 blog articles and 12 press releases were written as original, company-authored content. Press release dates (2 to 24 November 2026) are labelled as proposed publication dates. | The assignment asks for this content. Labelling the dates avoids presenting a launch plan as past events. |
| B5 | "In the press" shows an honest empty state: no verified independent coverage. | Constraint: never fabricate third-party media mentions. |
| B6 | Legal pages (15) are drafts marked for legal review. | They must be reviewed by counsel in each market before launch (owner action). |
| B7 | Payment method logos are not shown. Methods are described in text with generic icons. | No processor agreements; logos would imply them. |
| B8 | No Android APK or iOS link. The app page explains the PWA install and states that native apps are not yet available. | No genuine packages were supplied. |
| B9 | Prices are stored in USD and converted at sample rates, labelled as estimates. | Consistent figures across all pages until live FX is connected. |
| B10 | Rihana uses scripted replies and the local catalogue, labelled as a preview, and masks digit sequences in saved history. | No AI provider is connected. Masking prevents phone or card numbers being stored in the browser. |

## C. Technical decisions

| # | Decision | Reason |
|---|---|---|
| C1 | Code folder renamed from `app/` to `core/`. | `/app` is the customer workspace URL. A folder of the same name was blocked by `.htaccess` and shadowed the route on the built-in server. |
| C2 | Two URL modes: clean URLs (default) and query URLs (`pretty_urls = false`). | Some hosts disable `mod_rewrite`. Both modes are tested. |
| C3 | `robots.txt` disallows everything; workspace pages are `noindex`; production rules included as comments. | A preview full of sample data must not be indexed. |
| C4 | The service worker caches the public site only, network-first for pages. | Cart, checkout and workspace pages must never be served stale or from a shared cache. |
| C5 | Browser storage holds preview conveniences only, and form drafts skip any field that looks like a credential, code, card, bank, identity, tax or date-of-birth field. | Constraint: no sensitive data in local storage. |
| C6 | Module toggles and role preview change only the current browser and say so. | The Standard requires local preview toggles to be labelled as such (section 8.7). |
| C7 | Write operations return `preview_only` from the adapter rather than fake success. | Honest status; the same error shape the real API will use for unavailable actions. |
| C8 | Documentation for routes, pages, API endpoints, data contracts, providers and the legacy mapping is generated from the code registries. | Prevents the documents drifting from the implementation. |

## D. Gaps the owner needs to resolve

1. Legal entity, registered address, support and media contacts, social accounts.
2. Production domain and whether the site runs at a root or subfolder.
3. Regulatory route for wallet, transfers, FX and virtual cards in each launch market.
4. Supplier selection and contracts (see `PROVIDER-MATRIX.md`).
5. Launch countries, currencies and languages for content translation.
6. Approval of the press release schedule and legal drafts.
7. Real product imagery or brand assets licensed from suppliers.

## Version 2.0 decisions (7 December 2026)

Sections B to D above record version 1.0. Where a version 2.0 decision below changes one of them, the version 2.0 decision applies.

| # | Decision | Reason | Supersedes |
|---|---|---|---|
| V1 | Development-stage labels ("Sample data", "Preview only", "Requires backend", "Not connected", "Phase 1/2") removed from everything users see. Unavailable operations state the outcome instead ("Nothing has been charged", "No payout was created"). | The directive requires a clean, finished presentation; truthfulness is kept by describing what did and did not happen rather than the build stage. | B10, C6, C7 |
| V2 | `PreviewAdapter` replaced by `LocalAdapter` (alias kept). Platform-owned records complete locally; 40 external endpoint prefixes return `service_unavailable`. | Lets every workflow be reviewed end to end without ever simulating a payment, fulfilment, payout, booking, identity check, message or code reveal. | C7 |
| V3 | Access to dashboards is a walkthrough (`access.mode = walkthrough`) with no accounts or passwords. `000000` is always an incorrect code. | No genuine accounts are configured; the directive forbids invented or universal credentials. | `demo_credentials` setting |
| V4 | Generated `/robots.txt` that allows public marketing pages and excludes private routes, switchable with `seo.indexing`. | The directive requires public pages to be discoverable; staging copies can still switch indexing off. | C3 |
| V5 | Private pages send `Cache-Control: no-store` and `X-Robots-Tag`; the service worker also refuses any `no-store` response. | Defence in depth for shared caches and proxies. | C4 (extended) |
| V6 | Country and currency registries generated from ISO, CLDR and libphonenumber data; service availability kept separately for the 22 markets. | Authoritative data for selectors without implying NESVRA operates in every country. | B9 (extended) |
| V7 | Google and Facebook sign-in implemented server-side with PKCE, state and nonce; secrets only in environment variables; buttons hidden in live access until configured. | Real, secure implementation without fabricated success or exposed secrets. | new |
| V8 | With the `http` adapter, illustrative figures are suppressed and filled only from `workspace.metrics`; failed reads never fall back to bundled data. | Prevents walkthrough figures being mistaken for live business data in production. | new |
| V9 | Mock-ups are built in HTML and CSS with "NESVRA · /path" address bars, and no domain is assumed anywhere. | The production domain is not confirmed. | new |
| V10 | Rihana keeps rule-based replies; human handover returns "not available" until the messaging service is connected. | No AI or messaging provider is contracted. | B10 |
