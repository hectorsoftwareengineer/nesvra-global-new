# Merchant Workspace Audit, Multi-Currency Findings & Restructuring Plan

**Date:** 24 December 2026  
**Target workspace:** `app/merchant/` (replacing the raw demo structure in `core/`)  
**Reference sources audited:**
- `core/data/workspaces.php` (lines 165-241)
- `core/views/workspace/overview/merchant.php`
- `core/data/datasets.php`
- `core/data/forms.php`
- `core/data/settings.php`
- `core/data/geo.php` and `core/data/geo-currencies.php`
- `core/views/workspace/views/{wallet,exchange,treasury,kyb,agent-prices,api-overview,api-keys,fees,analytics,account-manager,permissions}.php`
- `docs/DATA-CONTRACTS.md`
- `docs/DECISIONS-AND-CONFLICTS.md`
- `docs/PHASE-2-BACKEND-REQUIREMENTS.md`

---

## 1. Core Demo Merchant Inventory (47 Pages across 7 Groups)

The core demo defines **47 separate sidebar routes** for the Merchant workspace (*Brightpath Retail*, role set: Owner, Finance, Developer, Support, Viewer).

### Overview (2 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `` (home) | Business dashboard | `overview` | KPI cards (Gross sales, Available balance, Orders, Fulfilment success), Sales & margin line chart, Integration health card, Next settlement card, Recent orders table |
| `notices` | Provider and service notices | `table` (`incidents`) | Platform and supplier service incidents that may affect orders |

### Business (5 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `profile` | Business profile | `form` (`business_profile`) | Legal name, trading name, registration number, country, website, email, registered address |
| `verification` | Verification and documents | `view` (`kyb`) | KYB verification status KPIs and business document upload table (`documents` dataset) |
| `owners` | Owners and representatives | `form` (`owners`) | Beneficial owners (UBO), ownership percentage, role, ID document upload |
| `locations` | Business locations | `table` (`branches`) | Stores and offices directory |
| `tax` | Tax and billing details | `form` (`tax`) | Tax ID, VAT/sales tax number, billing email and address |

### Products and buying (7 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `catalogue` | NESVRA catalogue | `view` (`shop`) | Wholesale-eligible products available to the merchant |
| `pricing` | Wholesale prices | `view` (`agent-prices`) | Retail from, merchant buy price, margin %, and availability in market |
| `bulk-order` | Create bulk order | `bulk` (`gift`) | CSV upload/paste tool to buy gift cards or vouchers in bulk |
| `orders` | Order history | `table` (`merchant_orders`) | Orders placed via Portal, API, or Bulk upload |
| `fulfilment` | Pending fulfilment | `table` (`merchant_orders`, preset `Pending`) | Exact same table as `orders`, pre-filtered to `Pending` |
| `inventory` | Merchant-owned inventory | `table` (`inventory`) | Encrypted voucher/code stock uploaded by the merchant for own products |
| `pricing-rules` | Customer pricing rules | `table` (`commission_rules`) | Markup rules applied to merchant's downstream customers |

### Customers and team (4 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `customers` | Customer list | `table` (`agent_customers`) | Customer directory (reuses walk-in agent customer schema) |
| `team` | Staff | `table` (`staff`) | Merchant team members with role, 2FA flag, and invite modal |
| `team/roles` | Roles and permissions | `view` (`permissions`) | Role permission matrix (Owner, Finance, Developer, Support, Viewer) |
| `team/activity` | Activity log | `table` (`activity`) | Audit log of team actions (sign-ins, payouts, key rotations, role edits) |

### Developers (8 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `developers` | API overview | `view` (`api-overview`) | KPIs (Applications, Requests today, Webhook success, Environment) and quick link cards |
| `developers/apps` | API applications | `table` (`api_apps`) | Sandbox and production API apps with scopes |
| `developers/keys` | API keys and rotation | `view` (`api-keys`) | Masked key list with Rotate and Revoke actions (step-up protected) |
| `developers/ip-allowlist` | IP allowlist | `form` (`ip_allowlist`) | Allowed server IP addresses and CIDR ranges |
| `developers/webhooks` | Webhook endpoints | `table` (`webhooks`) | Outbound webhook URLs, event subscriptions, success rates |
| `developers/events` | Webhook event logs | `table` (`webhook_events`) | Delivery attempts, HTTP response codes, latency, retry count |
| `developers/logs` | API request logs | `table` (`api_logs`) | Recent API requests (method, path, status code, duration, key prefix) |
| `developers/usage` | Usage and rate limits | `table` (`usage`) | Daily requests, errors, p95 latency, throttled count against rate limit |

### Money (17 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `balances` | Business balances | `view` (`wallet`) | Multi-currency wallet cards (Available, Pending, Reserved) and recent activity |
| `top-up` | Fund balance | `form` (`deposit`) | Add funds to business wallet via bank/card/momo (regulated) |
| `transactions` | Transactions | `table` (`transactions`) | Every money movement across balances |
| `ledger` | Ledger | `table` (`ledger`) | Posted double-entry journal lines (debit/credit) |
| `invoices` | Invoices | `table` (`invoices`) | Invoices the merchant sends to its customers |
| `invoices/new` | Create invoice | `form` (`invoice`) | Form to bill a customer for products or services |
| `payment-links` | Payment links | `table` (`payment_links`) | Shareable payment URLs with payment count and status |
| `payouts` | Payouts | `table` (`payouts`) | Outbound payouts with approval progress |
| `payouts/new` | New payout | `form` (`payout`) | Create a payout to a verified beneficiary (dual control above $1,000) |
| `payouts/beneficiaries` | Beneficiaries | `table` (`beneficiaries`) | Verified bank and mobile money payout destinations |
| `payouts/approvals` | Payout approvals | `table` (`payouts`, preset `Awaiting approval`) | Maker-checker queue with bulk Approve / Reject |
| `settlements` | Settlements | `table` (`settlements`) | Gross, fees, and net amounts settled per period and currency |
| `statements` | Statements | `table` (`statements`) | Monthly downloadable account statements |
| `reconciliation` | Reconciliation | `table` (`reconciliation`) | Daily match runs against gateway, bank, and provider reports |
| `fx` | FX | `table` (`fx_rates`) | Indicative buy/sell FX conversion rates and spread table |
| `fees` | Fees and margins | `view` (`fees`) | Commercial margin ranges and transaction fees by product line |
| `billing` | Billing | `table` (`invoices`) | Invoices from NESVRA to the merchant |

### Reports and settings (8 pages)
| Slug | Label | Kind | What it does |
|---|---|---|---|
| `analytics` | Analytics | `view` (`analytics`) | Sales by month, share by product, orders by country, fulfilment outcomes |
| `exports` | Export centre | `table` (`reports`) | Generated CSV/PDF reports ready for download |
| `notifications` | Notifications | `table` (`notifications`) | Business alerts and notifications |
| `support` | Support tickets | `table` (`tickets`) | Merchant support conversations |
| `account-manager` | Account manager | `view` (`account-manager`) | Merchant success manager profile card and direct message form |
| `security` | Security | `view` (`security`) | Sign-in policies, 2FA, and team sessions |
| `settings` | Business settings | `settings` (`merchant_settings`) | Settlement emails, failed order alerts, default currency, receipt trading name |
| `terms` | Terms and permissions | `info` (`merchant_terms`) | Key rules from Merchant Terms |

---

## 2. Core Demo Audit Findings (What Looks Weird, Broken, or Unrealistic)

1. **Extreme sidebar bloat (47 routes):**
   - **17 separate pages under Money** and **8 under Developers**. Routine actions (`Create invoice`, `New payout`, `Fund balance`, `Payout approvals`, `Pending fulfilment`) are inflated into standalone sidebar pages instead of tabs or modals.
   - `Order history` (`orders`) and `Pending fulfilment` (`fulfilment`) render the exact same `merchant_orders` dataset with only a status preset difference.
2. **Duplicate dataset collision (`Invoices` vs `Billing`):**
   - Both `invoices` (invoices the merchant sends to customers) and `billing` (platform fee invoices from NESVRA to the merchant) point to the exact same `invoices` dataset.
3. **Contradictory KYB vs Production state:**
   - The merchant header badge states **Merchant · production access**, while `verification` (`kyb.php`) reports **In review (3 of 7 documents approved)** and asks for proof of address. Real payment and API platforms gate live production access and payouts behind approved KYB.
4. **Test API keys in a Production workspace (`api-keys.php`):**
   - Even with Production access enabled, every key shown uses the `nv_test_*` prefix, with no **Live / Sandbox** environment switcher.
5. **Fake product names in `inventory`:**
   - The `inventory` dataset lists fictional names (`ReelNight Cinema Card`, `Glow & Co Beauty Card`, `PhotoCraft Studio Licence`) instead of realistic global brands (Amazon, Apple, Netflix, Steam, Spotify, MTN, Microsoft 365, etc.).
6. **Mismatched customer table schema:**
   - `customers` reuses `agent_customers` (walk-in phone-only records) with no email address, acquisition channel (API / Payment Link / Invoice / Portal), or total spend column.
7. **Pricing split across 3 disconnected pages:**
   - `pricing` (Wholesale prices), `pricing-rules` (Customer pricing rules), and `fees` (Fees and margins) are scattered across two separate sidebar groups even though they belong to one commercial pricing hub.
8. **Tiny 3-line standalone pages:**
   - `account-manager`, `ip-allowlist`, `owners`, `tax`, and `terms` contain very little content on their own and clutter navigation instead of sitting as tabs inside parent hubs.
9. **Unclear boundary between Wholesale Buying and Payment Collection:**
   - The demo mixes Buying (wholesale catalogue, bulk orders, API fulfilment) with Collecting (invoices, payment links, settlements, payouts) inside one long list without showing how funds flow between the two sides.

---

## 3. Multi-Currency Wallet Findings (Inline with Core Spec)

### What the core platform contracts require
1. **`docs/DATA-CONTRACTS.md`:**
   - `Wallet` is explicitly keyed by currency: `{ id, owner_id, currency, available, pending, reserved }`.
   - `LedgerEntry` records `{ journal_id, account_code, debit, credit, currency, source_ref, posted_at }` with balanced double-entry journals per currency.
   - `Transaction`, `Deposit`, `Withdrawal`, `Settlement`, and `Statements` all carry a `currency` field.
2. **`core/views/workspace/views/wallet.php`:**
   - Renders 6 currency wallet cards (`USD`, `NGN`, `EUR`, `GBP`, `GHS`, `KES`), scaled 40x for Merchant accounts compared to Customer accounts.
3. **`core/views/workspace/views/exchange.php` & `docs/PHASE-2-BACKEND-REQUIREMENTS.md` §3.7:**
   - Specifies live conversion via `wallet.fx.execute` where rate source, spread, and quote expiry are recorded on every conversion.
4. **`core/views/workspace/views/treasury.php`:**
   - Admin treasury monitors available vs committed liquidity by currency (`USD`, `NGN`, `GHS`, `KES`, `ZAR`, `EUR`, `GBP`).
5. **`docs/DECISIONS-AND-CONFLICTS.md` (Entry A6):**
   - Wallet stored value, transfers, FX, withdrawals, and virtual cards are **Regulated** services enabled per market based on licensing and partner availability.

### Verdict: Yes, Multi-Currency Wallet makes sense for Merchant (and aligns 100% with the platform)
Unlike a casual retail customer who mostly buys a single digital item at a time, a B2B Merchant operates on both sides of the ledger:
- **Avoids forced double FX conversion:** When a merchant collects payment in `NGN`, `GHS`, `KES`, `GBP`, or `EUR` via Payment Links or Invoices, settling straight into that currency's wallet avoids converting `NGN -> USD` at settlement and `USD -> NGN` again at payout (which would erode thin reseller margins of 1% to 8%).
- **Matches real local payout rails:** Merchants can withdraw `NGN` to a Nigerian bank, `GHS` to Ghana MoMo, or `KES` to Kenyan rails directly from native balances.
- **Keeps treasury & API fulfilment flexible:** Merchants can hold `USD`/`EUR`/`GBP` for wholesale catalogue/API purchases and convert balances explicitly via locked FX quotes (`wallet.fx.execute`) when they choose.
- **Matches backend contracts cleanly:** Using multi-currency wallets on Merchant aligns directly with `Wallet(owner_id, currency)`, per-currency `LedgerEntry`, `Settlement`, and Admin `Treasury`.

### How to design Multi-Currency cleanly (without the core demo's clutter)
Instead of dumping 6 loud rainbow cards onto the screen (including empty `$0` wallets), follow the modern fintech pattern (Wise Business / Stripe / Airwallex):
1. **Consolidated USD-equivalent header + compact active wallet strip:** Show total portfolio value converted to USD at the top, followed by compact currency selector cards only for active/funded wallets (`USD`, `NGN`, `EUR`, `GHS`, etc.), with unused currencies tucked behind a `+ Add currency` modal.
2. **Wallet-scoped view:** Clicking any currency card updates the displayed `Available`, `Pending`, and `Reserved` figures, currency-matched funding rails (e.g., Bank/USSD for `NGN`, MoMo for `GHS`, Wire/Card for `USD`), payout options, and statements.
3. **Inline `Convert (FX)` tab inside Business Wallet:** Fold the standalone `fx` page directly into **Business Wallet** as a tab with a live From -> To converter, displayed spread, quote expiry countdown, and the indicative rates table.
4. **Keep Wholesale Catalogue anchored in USD:** Wholesale prices stay anchored in USD (with live local currency display), showing an inline FX debit preview whenever a merchant checks out from a non-USD balance.

### Customer vs Merchant alignment options (for stakeholder/PR confirmation)
- **Option A (Hybrid, recommended short term):** Keep the completed Customer Dashboard simplified (Single-USD display ledger + admin FX conversion) while Merchant, Corporate, and Admin expose full Multi-Currency Wallets. This is very common in production fintech platforms.
- **Option B (Uniform Multi-Currency):** Later upgrade the Customer Wallet page to use the same compact multi-currency wallet switcher so both workspaces mirror the `Wallet(owner_id, currency)` contract identically.

---

## 4. Revised 23-Page Merchant Sidebar & Tabbed Architecture (`app/merchant/`)

Consolidates **47 bloated demo routes into 23 focused, single-purpose pages** across **6 groups**, using collapsible dropdowns matching the Customer Dashboard shell and Tostra `.nv-tabs` inside multi-part hubs.

### Group 1: Overview
1. **Business Overview** (`overview`)
   - 4 KPI cards: *Gross Sales (30d)*, *Total Balance (USD equiv.)* + active currency breakdown, *Orders & Net Margin (30d)*, *Fulfilment Success Rate*.
   - Sales vs Margin trend chart + right stack (*API & Webhook Health* + *Next Settlement* spotlight card).
   - Recent Orders table with Order Detail modal and downloadable branded receipt.
2. **Analytics & Reports** (`analytics`)
   - Tabs: `Sales & performance` (Revenue, Margin, Product mix, Countries, Fulfilment outcomes) | `Export centre` (generated CSV/PDF reports).
3. **Notifications** (`notifications`) *(with unread badge synced to header bell)*
   - Tabs: `Business alerts` | `Provider & service notices` (merges `notices` and `notifications`).

### Group 2: Commerce & Products *(Dropdown: "Products & orders")*
4. **Wholesale Catalogue** (`catalogue`)
   - Real global brands (Gift cards, Airtime, Data, eSIM, Gaming, Software) anchored in USD with live local display, Wholesale Buy Price, Suggested Retail, Margin %, and Quick Order action.
5. **Orders & Fulfilment** (`orders`)
   - Unified table with Royal Blue status filter pills (`All`, `Completed`, `Pending`, `Processing`, `Failed`) + Channel filter (`Portal`, `API`, `Bulk upload`). Replaces separate `Pending fulfilment` page. Includes Order Detail modal + branded Receipt.
6. **Bulk Orders** (`bulk-orders`)
   - Tabs: `Upload CSV` (dropzone, instant validation, Batch Queue shown only after upload/row added) | `Manual builder` | `Batch history`.
7. **Code Vault (Inventory)** (`inventory`)
   - Tabs: `Uploaded codes` (encrypted voucher stock, real brand names, masked codes, lifecycle statuses: Available / Reserved / Delivered / Expired) | `Import CSV`.
8. **Pricing & Margins** (`pricing`)
   - Tabs: `Wholesale price list` | `Customer markup rules` | `Plan & fee schedule` (merges 3 scattered pricing pages).

### Group 3: Sales & Customers *(Dropdown: "Sales & billing")*
9. **Customers** (`customers`)
   - Dedicated Merchant customer schema: Name, Email & Phone, Acquisition Channel (API / Payment Link / Invoice / Portal), Orders, Total Spent (native currency + USD equiv.), Last Active, Status + Detail drawer & Add customer modal.
10. **Invoices** (`invoices`)
    - Tabs: `Customer invoices` (multi-currency per invoice, branded preview/PDF download, send reminder) | `Create invoice` (line-item builder + currency selector) | `NESVRA billing` (separate platform fee dataset; fixes duplicate dataset bug).
11. **Payment Links** (`payment-links`)
    - Tabs: `Active links` (selectable currency, copy URL, QR preview, payment count, enable/disable) | `Create payment link` (fixed or custom amount).

### Group 4: Finance & Payouts *(Dropdown: "Finance & money")*
12. **Business Wallet** (`balances`) *(Multi-Currency)*
    - Consolidated USD-equivalent total + compact active currency wallet switcher (`USD`, `NGN`, `EUR`, `GBP`, `GHS`, `KES`, plus `+ Add currency` modal).
    - Tabs: `Balances` (scoped Available / Pending / Reserved + recent activity) | `Fund balance` (currency-matched rails + step-up confirmation) | `Convert (FX)` (live From -> To quote, spread, expiry countdown, indicative rates table).
13. **Payouts** (`payouts`)
    - Tabs: `Payout history` | `New payout` (currency-aware destination, dual-control notice above $1,000, Transaction PIN) | `Approvals` (maker-checker queue with Approve / Reject) | `Beneficiaries` (verified bank and mobile money accounts per currency).
14. **Settlements** (`settlements`)
    - Tabs: `Settlement batches` (per-currency Gross, Fees, Net settled) | `Reconciliation` (matched vs exception runs) | `Monthly statements` (per-currency downloadable PDF/CSV).
15. **Transactions & Ledger** (`transactions`)
    - Tabs: `All transactions` (currency + type + status filters) | `Double-entry ledger` (currency-filtered balanced Debit/Credit journal entries).

### Group 5: Developers & API *(Dropdown: "Developers")*
16. **API & Keys** (`developers`)
    - Global **Live / Sandbox** environment switcher.
    - Tabs: `Overview` (KPIs + integration checklist) | `Applications` (scopes, environment, create app modal) | `API keys` (`nv_live_*` / `nv_test_*`, reveal-once create, rotate/revoke with 2FA step-up) | `IP allowlist` (CIDR management).
17. **Webhooks** (`webhooks`)
    - Tabs: `Endpoints` (URL, subscribed events, signing secret, test ping, enable/disable) | `Event delivery logs` (HTTP status, latency, JSON payload viewer, Retry failed).
18. **API Logs & Usage** (`api-logs`)
    - Tabs: `Request logs` (method, path, status pill, latency ms, API key) | `Usage & rate limits` (daily volume, error rate, p95 latency, throttled calls vs 600 req/min quota).

### Group 6: Business & Settings *(Dropdown: "Business & team" + Support)*
19. **Business & KYB** (`business`)
    - Tabs: `Business profile` | `KYB verification` (consistent **Verified · Production active** status + document table & upload) | `Owners (UBOs)` | `Locations` | `Tax & billing`.
20. **Team & Access** (`team`)
    - Tabs: `Staff members` (invite modal, 2FA status, role badge) | `Roles & permissions` (interactive toggle matrix: Owner, Finance, Developer, Support, Viewer) | `Activity log` (immutable audit trail).
21. **Security** (`security`)
    - 1-per-row progressive settings cards matching Customer Security UX.
    - Tabs: `Team policies & 2FA` | `Active sessions & devices` | `Login history`.
22. **Settings & Terms** (`settings`)
    - Tabs: `General & receipts` (default display currency, trading name on receipts, settlement rules) | `Notifications` | `Merchant terms`.
23. **Support** (`support`)
    - Tabs: `Support tickets` | `New ticket` | `Account manager` (Merchant Success Manager card, direct message form, SLA badge).

---

## 5. Technical Architecture & 6-Phase Build Plan

### Shared workspace integration
- Plugs straight into `app/dashboard/partials/layout-start.php` and `app/dashboard/partials/layout-end.php` via `$nvWorkspace` (`id => 'merchant'`, `assetBase => '../dashboard/assets/'`, `showCart => false`).
- Reuses `dashboard.css` (reset wrapped in `@layer base`), `tables.css` (universal pagination + mobile key-value cards), `forms.css` (settings/form/split-card primitives), `dashboard.js`, and Tailwind v4 utilities with NESVRA tokens (`#FF8A00` primary orange CTAs with white text, `#2B5BFF` royal blue filter pills & active pagination, `#061B52` deep navy spotlight cards & `.nv-rcp-btn`).
- Single source of truth data store: `app/merchant/partials/merchant-data.php` keeping wallet balances across currencies, USD-equivalent totals, pending settlements, orders, invoices, payouts, and API stats mathematically consistent.
- Backwards-compatible slug aliases in `app/merchant/index.php` mapping old demo slugs (`fulfilment`, `top-up`, `fx`, `owners`, `tax`, `billing`, `exports`, etc.) directly to the right page and active tab.

### Build phases
1. **Phase 1 (Foundation & Core):** `app/merchant/index.php`, `partials/nav.php`, `partials/merchant-data.php`, `pages/overview.php`, `pages/analytics.php`, `pages/notifications.php`.
2. **Phase 2 (Commerce & Products):** `catalogue.php`, `orders.php`, `bulk-orders.php`, `inventory.php`, `pricing.php`.
3. **Phase 3 (Sales & Customers):** `customers.php`, `invoices.php`, `payment-links.php`.
4. **Phase 4 (Finance & Payouts with Multi-Currency Wallets):** `balances.php`, `payouts.php`, `settlements.php`, `transactions.php`.
5. **Phase 5 (Developers & API):** `developers.php`, `webhooks.php`, `api-logs.php`.
6. **Phase 6 (Business, Team, Security, Settings & Support):** `business.php`, `team.php`, `security.php`, `settings.php`, `support.php` + full `E_ALL` route verification and CSS brace balance check.
