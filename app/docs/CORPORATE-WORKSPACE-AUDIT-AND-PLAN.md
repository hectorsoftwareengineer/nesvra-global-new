# NESVRA Corporate Workspace Audit & Plan

## 1. Core Demo Audit
The core demo (`core/data/workspaces.php`) defines **37 standalone sidebar routes** across 7 groups for the Corporate workspace (`Northstar Trading · Corporate · 3 approvers`).

### Key Structural Issues Resolved
1. **Duplicate/single-filter pages consolidated**: `departments` + `cost-centres`; `recipients` + `delivery` (Failed filter); `approvals` + `approval-history` + `exceptions`; `bulk-order` + `bulk-airtime`.
2. **Real brands replacing fake demo cards**: Swapped fictional cards (*NESVRA Rewards Card*, *TeamThanks Multi-Brand Card*) for real global brands (`Amazon`, `Apple`, `Netflix`, `Spotify`, `Steam`, `Airalo`, `MTN`, `Airtel`).
3. **Approval governance enforced**: Live single-approval (`$500`) and dual-approval (`$5,000`) threshold badges across Catalogue, Bulk orders, and New purchase request.
4. **Delivery recovery**: Added failure reason column, failed CSV export, and live **Resend failed** action.
5. **Live display currency**: All USD-anchored spend, budgets, approvals, and catalogue items convert live via `nv_fmt_local()`. Native multi-currency wallets stay in `nv_fmt_money()`.

## 2. New Shared Modules (`app/dashboard/partials/`)
- `security-module.php` — Parameterized 3-tab Security UI (`Sign-in & 2FA` | `Trusted devices` | `Active sessions`) with method-specific 2FA modal and 2-step OTP Password & PIN modals.
- `support-module.php` — Parameterized 2-tab Support UI (`Support tickets` with View Thread + New Ticket modals | `Help guides` accordion).
- `catalogue-module.php` — Parameterized Visual/Table real-brand catalogue (`catalog-data.php`) with in-dashboard Detail/Order modal & approval threshold preview.

## 3. Consolidated Sidebar (37 Demo Routes to 14 Focused Pages)
| Group | Route | Page | Tabs & Features |
|---|---|---|---|
| **Home** | `overview` | Organisation overview | Multi-currency wallet + 3 KPIs, Quick actions, Department budgets, Approval inbox preview, Spend by product chart |
| | `analytics` | Spend reports & exports | Tostra 4-tab layout: `Spend` \| `Departments` \| `Campaigns` \| `Export centre` |
| | `notifications` | Notifications | Filterable org alerts (`All` \| `Approvals` \| `Budgets` \| `Delivery`), inline Approve/Reject, Detail modal |
| **Approvals & Budgets** | `approvals` | Approvals & requests | `Approval inbox` \| `New purchase request` \| `Exceptions` \| `History` |
| | `budgets` | Departments & budgets | `Departments & cost centres` \| `Monthly budgets` |
| **Purchasing & Rewards** | `catalogue` | Corporate catalogue | Shared `catalogue-module.php` (Visual/Table + in-dashboard Detail/Request modal) |
| | `bulk` | Bulk orders | `Upload CSV` \| `Manual batch` \| `Order & batch history` (Breakdown + retry modal) |
| | `campaigns` | Rewards & campaigns | `Employee rewards` \| `Campaigns` \| `Recipients` \| `Delivery tracking` |
| **Finance** | `wallet` | Corporate wallet | `Balances` \| `Fund wallet` \| `Payment methods` \| `Transactions` \| `Statements` |
| | `invoices` | Invoices & refunds | `NESVRA invoices` \| `Refunds` |
| **Organisation** | `organisation` | Organisation & policy | `Company profile & KYB` \| `Locations & billing/tax` \| `Policy settings` \| `Corporate terms` |
| | `staff` | Staff & access | `Staff directory` \| `Roles & permissions` \| `Approver setup` \| `Staff activity log` |
| | `security` | Security | Shared `security-module.php` |
| | `support` | Corporate support | Shared `support-module.php` |

## 4. Phased Build Roadmap
- **Phase 1 (Complete):** 3 shared modules + `app/corporate/` shell + `overview.php`, `analytics.php`, `notifications.php`.
- **Phase 2:** `approvals.php`, `budgets.php`, `catalogue.php`, `bulk.php`, `campaigns.php`.
- **Phase 3:** `wallet.php`, `invoices.php`, `organisation.php`, `staff.php`.
- **Phase 4:** Wire `security.php` & `support.php` to shared modules + full 14-page `E_ALL` verification sweep.
