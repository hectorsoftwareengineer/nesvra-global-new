# NESVRA Agent Workspace Audit & Plan

## 1. Core Demo Audit
The core demo (`core/data/workspaces.php`) defines **41 separate sidebar routes** across 7 groups for the Agent workspace (`Kofi Mensah · Gold agent · Ikeja Main`).

### Key Structural Issues Found
1. **9 separate Sell pages**: Counter agents serving walk-in customers should not jump across 9 sidebar links (`sell`, `sell/airtime`, `sell/data`, `sell/gift-cards`, `sell/gaming`, `sell/esim`, `sell/digital`, `sell/bills`, `catalogue`).
2. **9 fragmented Network & Branch pages**: `sub-agents` and `sub-agents/applications` show the same dataset filtered by status; `branches`, `staff`, `permissions`, and `approvals` belong in one tabbed branch management hub.
3. **6 separate Float pages**: `float`, `ledger`, `top-up`, `allocations`, `reconciliation`, and `fx` belong in one tabbed **Float wallet** hub using the shared multi-currency `wallet-balance.php` hero card (with Pending and Reserved displayed inside the card).
4. **7 Commission & Payout pages**: Split into 4 commission links and 3 payout links; consolidated into 2 tabbed pages (`commissions` and `payouts`).
5. **Bulk & Scheduled split**: `bulk`, `batches`, and `scheduled` belong together with the Breakdown + Retry modal synced with Customer Bulk Recharge and Merchant Bulk Orders.
6. **Hardcoded USD display**: All USD-anchored sales, prices, commissions, and KPIs must use `nv_fmt_local()` so switching the header currency updates everything live, while native multi-currency wallet balances stay in `nv_fmt_money()`.
7. **External product detail redirect**: Product details must open in-dashboard via modal (never redirecting logged-in agents back to the public landing page).

## 2. Consolidated Architecture (41 Demo Routes to 16 Focused Pages)

| Group | Route | Label | Consolidated Tabs / Features |
|---|---|---|---|
| **Home** | `overview` | Agent overview | 4 KPIs (multi-currency float + sales/commission/pending), Quick Sell bar, Week/Month smooth area chart, Product Mix donut, Recent sales + Receipt modal |
| | `analytics` | Reports & exports | Tostra 4-tab layout: `Sales` \| `Products` \| `Branches` \| `Export centre` |
| | `notifications` | Alerts & tasks | Filterable feed (`All` \| `Approvals` \| `Float alerts` \| `Sales & system`), inline Approve/Decline, Alert Detail modal |
| **Point of Sale** | `sell` | Quick sell (POS) | Unified terminal: `Airtime` \| `Mobile data` \| `Bills` \| `Gift cards & Gaming` \| `eSIM`, double-confirm toggle, live float & commission preview |
| | `catalogue` | Catalogue & margins | Shared `catalog-data.php`, Visual/Table toggle, live `nv_fmt_local()`, buy price, retail, commission %, in-dashboard Detail & Quick Sell modal |
| | `bulk` | Bulk & scheduled | `Upload CSV` \| `Manual batch` \| `Batch history` (with Breakdown + Retry modal) \| `Scheduled sales` |
| | `sales` | Sales history | Search, service/branch/status filters, checkboxes, CSV export, global Receipt modal |
| **Network** | `customers` | Customers & recipients | `My customers` (Add customer + detail drawer) \| `Saved recipients` \| `Referral links` |
| | `sub-agents` | Sub-agents | `Active network` \| `Applications` (Approve/Decline) + Invite modal |
| | `branches` | Branches & staff | `Branches` \| `Branch staff` \| `Permissions` \| `Float approvals` |
| **Float & Earnings** | `float` | Float wallet | `Balances` (hero `wallet-balance.php` + low-float alert) \| `Ledger` \| `Top up` \| `Allocations` \| `Reconciliation` \| `Convert (FX)` |
| | `commissions` | Commissions | `Overview` \| `History` \| `Rate rules` \| `Statements` |
| | `payouts` | Payouts | `Payout history` \| `Request payout` (PIN + dual approval notice) \| `Payout methods` |
| **Account** | `profile` | Profile & settings | `Agent profile & KYB` \| `Selling & receipt settings` \| `Agent terms` \| `API credentials` |
| | `security` | Security | Progressive 2FA modals, Password & PIN step-up, Trusted devices, Active sessions |
| | `support` | Support & help | `Support tickets` (with New ticket modal) \| `Agent help guides` (accordion) |

## 3. Shared Standards
- Single source of truth data store: `app/agent/partials/agent-data.php` (`Kofi Mensah`, Gold Agent, Ikeja Main).
- Shared shell (`app/dashboard/partials/layout-start.php` & `layout-end.php`).
- Shared components: `wallet-balance.php`, `catalog-data.php`, `brands.php`, `receipt-modal.php`, `window.nvToast()`, `.nv-tstats`, Aurora summary cards.
- Every legacy core demo route is aliased in `app/agent/index.php` so zero dead links exist.
- Zero em-dash characters in newly created code or copy.

## 4. Phased Build Roadmap
- **Phase 1 (Complete):** `app/agent/index.php`, `partials/nav.php`, `partials/agent-data.php`, `pages/overview.php`, `pages/analytics.php`, `pages/notifications.php`.
- **Phase 2:** `pages/sell.php`, `pages/catalogue.php`, `pages/bulk.php`, `pages/sales.php`.
- **Phase 3:** `pages/customers.php`, `pages/sub-agents.php`, `pages/branches.php`, `pages/float.php`, `pages/commissions.php`, `pages/payouts.php`.
- **Phase 4:** `pages/profile.php`, `pages/security.php`, `pages/support.php` + full `E_ALL` route sweep.
