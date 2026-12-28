# NESVRA Global: Dashboard Access and Platform Navigation Guide

Version 2.0.0, 7 December 2026. A Word copy of this guide is supplied as `NESVRA-GLOBAL-Dashboard-Access-and-Platform-Navigation-Guide.docx`.

## 1. Read this first

- **Your domain.** This guide writes addresses as `https://YOUR-DOMAIN`. Replace it with the domain or subdomain you point at the installation (for example the subdomain you create in cPanel). If you install in a subfolder, add the folder after the domain, for example `https://YOUR-DOMAIN/nesvra`. See `docs/URL-AND-PATH-CONFIGURATION.md`.
- **No shared passwords exist.** The package contains no administrator account, no default password and no credential of any kind. Nothing in this guide is a password.
- **Two access models.** Set in `core/config.php` under `access.mode`:
  - `walkthrough` (the supplied setting). The sign-in, verification and workspace screens run against the browser's local data adapter so every dashboard can be reviewed on a cPanel host with no server accounts. Any well-formed email and password are accepted, any six-digit code is accepted except `000000` (kept to show the incorrect-code and lockout states), and no account is created and no email or SMS is sent. Use this model for review, training and acceptance testing only.
  - `live`. Sign-in is performed by the NESVRA identity service through the `http` API adapter (`api.adapter = 'http'`, `api.base_url` set). Accounts, passwords, roles and 2-step verification are held by the backend. In this model the procedure in section 4 is replaced by the real account issued to each person by an administrator.
- **What the walkthrough cannot do.** Payments, supplier fulfilment, payouts, transfers, bookings, identity checks and messaging need the backend and licensed providers. In walkthrough access these actions show their confirmation and step-up screens and then state plainly that nothing was charged, sent or booked.

## 2. The eight workspaces at a glance

| # | Workspace | Address | Who uses it | Roles available in the role selector |
|---|---|---|---|---|
| 1 | Customer workspace | `https://YOUR-DOMAIN/app` | Individual customers | Customer (verified level 1), Customer (not verified) |
| 2 | Agent workspace | `https://YOUR-DOMAIN/agent` | Retail agents, branches and tellers | Agent owner, Branch manager, Teller |
| 3 | Merchant workspace | `https://YOUR-DOMAIN/merchant` | Businesses that resell NESVRA products | Owner, Finance, Developer, Support, Viewer |
| 4 | Corporate workspace | `https://YOUR-DOMAIN/corporate` | Companies buying in bulk and rewarding staff | Corporate administrator, Approver, Requester, Finance viewer |
| 5 | Developer workspace | `https://YOUR-DOMAIN/developer` | Engineers integrating the API | Owner, Developer, Billing |
| 6 | Partner workspace | `https://YOUR-DOMAIN/partner` | Affiliates, white-label and reseller partners | Affiliate, White-label partner, Reseller partner |
| 7 | Administration | `https://YOUR-DOMAIN/admin` | NESVRA staff (staff only) | Super administrator, Finance manager, Operations agent, Support agent, Compliance officer, Content editor, Read only |
| 8 | Operations and support | `https://YOUR-DOMAIN/ops` | NESVRA operations and support staff (staff only) | Operations agent, Support agent, Finance operations, Supervisor |

The workspace chooser at `https://YOUR-DOMAIN/workspaces` lists all eight with their purpose. The older address `/demo` forwards there.

## 3. Common navigation in every workspace

- **Sidebar.** Sections grouped by task. On phones and small tablets it opens from the menu button at the top left.
- **Top bar.** Search, the role selector ("View as role"), notifications, the account menu and **Switch workspace**. Language, country and currency are changed in the account's preferences page or on the public site.
- **Role selector.** Shows the workspace as another role in the same organisation. Controls the selected role may not use are switched off and labelled. In live access the backend decides your role; the selector only narrows it.
- **Tables.** Search, filters, sorting, pagination and CSV export on every list. Selecting a row opens the record detail page.
- **Sensitive actions.** Withdrawals, payouts, transfers, new beneficiaries, key rotation, revealing codes, role changes and similar actions ask for a verification code (step-up verification) even on a trusted device. The list of protected actions is `security.step_up_actions` in `core/config.php`.
- **Sign out.** From the account menu. This clears the browser session for the site.

## 4. Walkthrough access procedure (access.mode = walkthrough)

Use this procedure for each workspace. It takes about one minute.

1. Open `https://YOUR-DOMAIN/login`.
2. Enter an email address you control in the correct format and any password of at least 8 characters. Do not reuse a real password: this is a walkthrough and nothing is checked against a server.
3. On **2-step verification**, enter any six digits other than `000000`. Tick **Trust this device** if you do not want to be asked again for 30 days in this browser.
4. On **Choose your workspace**, select the workspace you want to review.
5. In the workspace, use the **View as role** selector to switch between the roles listed in section 2.
6. To test error handling, enter `000000` as a code: it is rejected, and after five incorrect codes the form locks as it would in live use.

To review registration and onboarding, start at `https://YOUR-DOMAIN/register`, then follow account type, email and phone verification, and the onboarding steps for the account type you chose.

**Shared computers.** Walkthrough data (cart, drafts, saved settings and the records you create) is kept in that browser only. Use **Clear data on this device** on the workspace chooser when you finish.

## 5. Live access procedure (access.mode = live)

1. The backend team creates the first super administrator directly in the identity service and enforces 2-step verification for that account. No account is ever created from this frontend package.
2. The super administrator signs in at `https://YOUR-DOMAIN/login`, completes 2-step verification and opens **Administration > Users and access**.
3. Staff accounts are invited from **Administration > Users and access > Staff users and administrators** with the narrowest role that fits. Staff must enrol 2-step verification before their first sign-in completes.
4. Agents, merchants, corporate customers, developers and partners apply through the public pages (`/business/agents`, `/business/merchants`, `/business/corporate`, `/developers`, `/business/partners`). Applications are approved in Administration, which grants access to the matching workspace.
5. Customers register themselves at `/register`.
6. Credentials are never sent by email in full, never shared between people and never written into documents.

## 6. Workspace guides

### 6.1 Customer workspace (`/app`)

**Purpose.** Everything an individual customer buys and manages: eSIMs, airtime and data, gift cards, gaming, software, travel, bills, orders and delivered codes, wallet (where licensed) and account security.

**Main sections.**
- Overview and notifications.
- Shop: marketplace, wishlist, recently viewed, compare, cart, offers.
- Orders and delivery: all orders by status, digital delivery and codes (masked until revealed with verification).
- Connectivity: airtime, data, saved numbers, bulk recharge, eSIMs, top-ups and usage.
- Gift cards, gaming and digital: purchases, recipients, redemption help.
- Travel and bills: flight and hotel search, bookings, passenger profiles, bill payment and history.
- Wallet and money: balance, add money, activity, transfers, beneficiaries (shown only where the wallet is licensed in the customer's country).
- Support: tickets, Help Centre, feedback.
- Account and security: personal details, preferences, payment methods, verification, security centre, password, 2-step verification with recovery codes, passkeys, trusted devices, sessions, account closure.

**Try first.** Security centre > 2-step verification (scan the QR code with an authenticator app and save the recovery codes); Orders > Digital delivery and codes; Connectivity > eSIMs.

### 6.2 Agent workspace (`/agent`)

**Purpose.** Selling to walk-in customers and running an agent network.

**Main sections.** Home and alerts; Sell (quick sell, airtime, data, gift cards, gaming, eSIM, bills); Customers and network (customers, saved recipients, referral links, sub-agents and applications, branches); Float and money (float balance, ledger, top-up, allocations, reconciliation, FX rates); Commissions and payouts (rules, history, statements, payouts, request payout); Bulk and reports (bulk airtime and data, batch results, scheduled transactions, sales, exports); Account (profile and documents, terms, notifications, support, help, security).

**Role notes.** A Teller sells and views their own sales; a Branch manager also manages the branch float and tellers; the Agent owner manages everything, including payouts.

### 6.3 Merchant workspace (`/merchant`)

**Purpose.** Businesses that sell NESVRA products in their own store, app or website.

**Main sections.** Business dashboard and provider notices; Business (profile, verification, owners, locations, tax); Products and buying (catalogue, wholesale prices, bulk orders, order history, fulfilment, inventory); Customers and team (customers, staff, roles, activity log); Developers (API applications, keys and rotation, IP allowlist, webhooks and event logs); Money (balances, funding, transactions, ledger, invoices, payouts and settlement); Reports and settings (analytics, export centre, notifications, support, account manager, security).

### 6.4 Corporate workspace (`/corporate`)

**Purpose.** Companies buying in bulk, rewarding employees and controlling spend.

**Main sections.** Organisation overview; Organisation (company profile, verification, departments, cost centres, locations, billing); Staff and access (directory, roles, approvers, activity); Purchasing and rewards (corporate catalogue, bulk orders, bulk airtime and data, employee rewards, gift campaigns, recipients); Approvals and budgets (approval inbox, purchase requests, history, budgets and limits, exceptions); Finance and reports (corporate wallet, payment methods, invoices, transactions, statements, refunds, reports); Settings.

**Role notes.** Requesters raise purchase requests; Approvers approve within their limits; the Finance viewer sees money but cannot approve; the Corporate administrator configures everything.

### 6.5 Developer workspace (`/developer`)

**Purpose.** Integrating the NESVRA API.

**Main sections.** Overview and integration checklist; Build (applications, sandbox credentials, API keys, production access request, webhooks and delivery history); Monitor (API logs, usage and limits, API status); Team and support (team, billing, support, documentation).

**Security.** Secret keys are shown once at creation and never again; rotation and revocation need a verification code.

### 6.6 Partner workspace (`/partner`)

**Purpose.** Affiliates earning commission and white-label partners running their own storefront.

**Main sections.** Partner overview and application status; Affiliate (referral links, campaigns, attributed conversions, commissions, eligible payouts, reports); White-label (tenant settings, branding, domain configuration, product and country access, usage); Account (profile, permission model, support).

### 6.7 Administration (`/admin`), staff only

**Purpose.** Running the platform.

**Main sections.**
- Executive: overview, business performance, platform health.
- Users and access: all users, customers, agents and applications, merchants and applications, corporate accounts, staff and roles.
- Catalogue and inventory: products, categories and brands, pricing and margins, promotions, digital inventory.
- Orders and transactions: orders, transactions by status (pending, failed, unknown or timed-out), refunds.
- Finance: financial overview, wallets, deposits, withdrawal approvals, transfers, general ledger.
- Business accounts: agent pricing, sub-agents, merchant API permissions, corporate approval workflows, tenants.
- Providers and payments: provider directory, routing and failover, provider health and incidents, payment gateways, delivery rails.
- Platform configuration: modules, **Countries and regions** (all 249 ISO countries with per-service switches), **Currencies** (ISO 4217), **Languages and translations** (export and import), licensing and jurisdictions, global settings, branding, security and SEO settings, app links, environment.
- Content and growth: CMS overview, page and article editor, **Homepage section manager** (reorder, hide and edit sections), header and footer navigation, blog, newsroom, banners and announcements.
- Rihana Management Centre: the assistant's persona, knowledge, conversations, human handover and escalation rules.
- Risk, compliance and security: KYC settings, fraud alerts, risk cases, audit log, access logs, privacy requests.
- Reports: reports dashboard and export centre.

**How settings take effect.** Country, currency, language, module, branding, SEO, homepage and navigation changes made here apply across the public site and the workspaces. In walkthrough access they apply in the browser where they were made; in live access they are saved by the backend and apply for everyone.

### 6.8 Operations and support (`/ops`), staff only

**Purpose.** Day-to-day transaction, finance, support and provider operations.

**Main sections.** Work queues; Transaction operations (live monitor, pending, unknown status, provider timeouts, retry review, manual fulfilment); Finance operations (finance queue, payment matching, deposit review, refund and reversal review, settlement review, dual approval); Customer support (inbox, assigned and unassigned conversations, Rihana handover, escalations, refund and dispute cases); Provider operations (health board, incidents, routing controls, coverage, provider logs, provider reconciliation).

**Rule.** A transaction in **Unknown** status is never retried until the provider's final result is known, so customers are never charged or fulfilled twice.

## 7. Public site starting points

| Area | Address |
|---|---|
| Home | `/` |
| eSIM | `/esim` |
| Airtime and data | `/airtime`, `/mobile-data` |
| Gift cards, gaming, digital | `/gift-cards`, `/gaming`, `/digital-products` |
| Travel | `/travel`, `/flights`, `/hotels` |
| Bills | `/bills` |
| Business | `/business`, `/business/agents`, `/business/merchants`, `/business/corporate`, `/developers`, `/business/partners`, `/business/white-label` |
| Help and legal | `/help`, `/legal/terms`, `/legal/privacy`, `/legal/refunds` |
| Service status | `/status` |

## 8. Troubleshooting

| Problem | What to do |
|---|---|
| A workspace address shows "page not found" | Check `.htaccess` was uploaded and mod_rewrite is on, or set `url.pretty_urls` to `false`. |
| Sign-in says it is not available | `access.mode` is `live` but the backend is not reachable. Check `api.base_url`, or set `access.mode` to `walkthrough` for review. |
| Google or Facebook sign-in says it is not available, or the buttons are missing | In walkthrough access the buttons are shown so the flow can be reviewed, and they always return "not available". In live access a button appears only when that provider's credentials are set as server environment variables and `api.adapter` is `http`. See `docs/AUTHENTICATION-AND-SECURITY.md`. |
| Old styling after an update | Hard-refresh the browser; the service worker updates itself on the next visit. |
| Asked for a code on every action | Expected for protected actions (section 3). Trusted devices skip the sign-in code only. |
