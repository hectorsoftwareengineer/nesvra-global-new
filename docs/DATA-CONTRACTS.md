# Data contracts

Canonical entities the backend returns. Types use: `id` (prefixed string), `money` (`{amount: decimal string, currency: ISO 4217}`), `datetime` (ISO 8601 UTC), `country` (ISO 3166-1 alpha-2), `enum`.

## Core entities

| Entity | Key fields | Statuses / notes |
|---|---|---|
| User | id, email, phone (E.164), first_name, last_name, country, language, currency, kyc_level, status, created_at | active, suspended, frozen, closed |
| Organisation | id, type (agent, merchant, corporate, developer, partner), legal_name, trading_name, registration_no, country, kyb_status, tenant_id | in_review, approved, rejected, suspended |
| Tenant | id, brand{name, logo_url, colors}, domains[], modules{}, countries[], default_currency, languages[] | pending, active, suspended |
| Role / Permission | role_id, name, permissions[] (dot notation, for example `merchant.payout.approve`), requires_dual_control | Enforced server-side |
| Product | id, slug, name, brand, division, sub_category, countries[] or `*`, denominations[money], variable_range{min,max}, discount_pct, source (provider, manual), delivery_method, delivery_estimate, redemption_html, restrictions[], seo{} | draft, published, unpublished |
| Category | id, slug, division, name, parent_id, order | |
| Provider | id, family, name, environment, priority, timeout_ms, status_checks, markup_pct, capabilities[] | candidate, sandbox, enabled, disabled, maintenance |
| Country | code, name, region, currency, dial_code, nsn_length, timezone, services[] | |
| Currency | code, symbol, decimals, rate_source | |
| Plan (eSIM) | id, scope (country, regional, global), target, data_gb (0 = fair use unlimited), validity_days, price, networks[], five_g, hotspot | |
| Order | id, reference, customer_id, channel, items[], totals{subtotal, fees, discounts, tax, total}, payment_id, status, created_at | pending_payment, paid, fulfilling, delivered, partially_delivered, failed, refunded, cancelled, unknown |
| OrderItem | id, order_id, product_id, unit_price, qty, recipient{phone, email, name, message}, fulfilment_attempts[], provider_reference, delivered_at | pending, processing, delivered, failed, unknown, refunded |
| Payment | id, order_id, method, gateway, amount, gateway_reference, idempotency_key, status | initiated, authorised, captured, failed, refunded, chargeback |
| Transaction | id, type, account_id, amount, balance_type (available, pending, reserved), journal_id, status | completed, pending, failed, reversed, unknown |
| Wallet | id, owner_id, currency, available, pending, reserved | Derived from ledger, never edited directly |
| LedgerEntry | journal_id, account_code, debit, credit, currency, source_ref, posted_at | Journals must balance (sum debit = sum credit). Immutable; corrections by reversing journals. |
| Recipient | id, owner_id, type (phone, email, bank, biller), masked_detail, country, last_used_at | |
| GiftCardInventory | id, product_id, value, code_encrypted, pin_encrypted, expiry, batch_id | available, reserved, sold, delivered, expired, disabled, under_review. One code is reserved by exactly one order item. |
| Booking | id, type (flight, hotel), supplier, supplier_reference, offer_expires_at, travellers[], amount | quoted, requested, confirmed, ticketed, cancelled, failed |
| Invoice | id, org_id, customer, lines[], due_date, total | draft, open, paid, overdue, cancelled |
| Settlement | id, org_id, period, gross, fees, net, currency | pending, processing, settled, failed |
| Commission | id, earner_id, sale_ref, rate, amount | pending, settled, reversed |
| Payout | id, beneficiary_id, amount, approvals[{user_id, at}] | requested, awaiting_approval, processing, paid, rejected |
| Notification | id, user_id, category, channel, template_id, read_at | |
| SupportCase | id, reference, customer_id, queue, priority, subject, linked{order, transaction, provider_ref}, messages[], sla_due_at | open, in_progress, escalated, resolved, closed |
| RihanaConversation | id, user_id or anon_token, page_context, messages[{role, text_redacted, at}], outcome, rating, handover_case_id | open, resolved, escalated |
| Module | key, enabled, countries[], roles[], tenants[], providers[], public, dashboard, api, limits{}, message, scheduled_at | |
| ConfigurationChange | id, key, before, after, actor_id, reason, approved_by, version, created_at | Versioned, auditable, reversible |

## Consistency rules used in the bundled walkthrough data

- Display prices are stored in USD in the bundled catalogue and converted with the same indicative rates everywhere (`core/data/geo.php`), including the FX table, so pages agree.
- Journal entries in the bundled admin ledger each debit and credit the same amount.
- Masked values (codes, account numbers, phone numbers) are generated already masked. No real codes, card numbers or identifiers exist in the package.

## Workspace dataset schemas

Generated from `core/data/datasets.php` (94 datasets). These are the exact fields each workspace table uses. The API must return at least these fields from the dedicated list endpoint or from `workspace.datasets.list` and `workspace.datasets.show`. Columns marked *detail only* appear on the record page but not in the list.

### `orders`

Identifier: `id`. Filterable: `status`, `service`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Order | mono | list and detail |
| `date` | Date | date | list and detail |
| `item` | Item | strong | list and detail |
| `service` | Service | text | list and detail |
| `recipient` | Recipient | text | list and detail |
| `amount` | Amount | money | list and detail |
| `method` | Paid with | text | detail only |
| `status` | Status | status | list and detail |
| `provider_ref` | Provider reference | mono | detail only |
| `channel` | Channel | text | detail only |

### `transactions`

Identifier: `id`. Filterable: `type`, `status`, `currency`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Reference | mono | list and detail |
| `date` | Date | date | list and detail |
| `type` | Type | text | list and detail |
| `description` | Description | strong | list and detail |
| `currency` | Currency | text | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |
| `balance_type` | Balance | text | detail only |
| `idempotency` | Idempotency key | mono | detail only |

### `deposits`

Identifier: `id`. Filterable: `method`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Deposit | mono | list and detail |
| `date` | Date | date | list and detail |
| `method` | Method | text | list and detail |
| `currency` | Currency | text | list and detail |
| `amount` | Amount | money | list and detail |
| `fee` | Fee | money | list and detail |
| `status` | Status | status | list and detail |

### `withdrawals`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Withdrawal | mono | list and detail |
| `date` | Requested | date | list and detail |
| `destination` | Destination | text | list and detail |
| `currency` | Currency | text | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `transfers`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Transfer | mono | list and detail |
| `date` | Date | date | list and detail |
| `recipient` | Recipient | person | list and detail |
| `country` | Country | text | list and detail |
| `amount` | Amount sent | money | list and detail |
| `rate` | Rate | text | list and detail |
| `status` | Status | status | list and detail |

### `recipients`

Identifier: `id`. Filterable: `type`, `country`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | ID | mono | list and detail |
| `name` | Name | person | list and detail |
| `type` | Type | text | list and detail |
| `detail` | Saved detail | mono | list and detail |
| `country` | Country | text | list and detail |
| `last_used` | Last used | date | list and detail |

### `bookings`

Identifier: `id`. Filterable: `type`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Booking | mono | list and detail |
| `date` | Created | date | list and detail |
| `type` | Type | text | list and detail |
| `summary` | Summary | strong | list and detail |
| `travel_date` | Travel date | date | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `bills`

Identifier: `id`. Filterable: `category`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Payment | mono | list and detail |
| `date` | Date | date | list and detail |
| `category` | Category | text | list and detail |
| `biller` | Provider | strong | list and detail |
| `reference` | Account | mono | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `esims`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | eSIM | mono | list and detail |
| `plan` | Plan | strong | list and detail |
| `iccid` | ICCID | mono | list and detail |
| `purchased` | Purchased | date | list and detail |
| `expires` | Expires | date | list and detail |
| `usage` | Data used | text | list and detail |
| `status` | Status | status | list and detail |

### `codes`

Identifier: `id`. Filterable: `type`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Item | mono | list and detail |
| `date` | Delivered | date | list and detail |
| `product` | Product | strong | list and detail |
| `type` | Type | text | list and detail |
| `code` | Code | mono | list and detail |
| `status` | Status | status | list and detail |

### `notifications`

Identifier: `id`. Filterable: `category`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | ID | mono | list and detail |
| `date` | Date | date | list and detail |
| `category` | Category | text | list and detail |
| `title` | Message | strong | list and detail |
| `read` | Read | bool | list and detail |

### `tickets`

Identifier: `id`. Filterable: `status`, `topic`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Ticket | mono | list and detail |
| `subject` | Subject | strong | list and detail |
| `topic` | Topic | text | list and detail |
| `updated` | Updated | date | list and detail |
| `priority` | Priority | text | list and detail |
| `status` | Status | status | list and detail |

### `sessions`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Session | mono | list and detail |
| `device` | Device | strong | list and detail |
| `location` | Approximate location | text | list and detail |
| `ip` | IP address | mono | list and detail |
| `last` | Last active | date | list and detail |
| `status` | Status | status | list and detail |

### `login_history`

Identifier: `id`. Filterable: `result`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Event | mono | list and detail |
| `date` | Date | date | list and detail |
| `device` | Device | text | list and detail |
| `location` | Location | text | list and detail |
| `ip` | IP | mono | list and detail |
| `method` | Method | text | list and detail |
| `result` | Result | status | list and detail |

### `devices`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Device | mono | list and detail |
| `name` | Name | strong | list and detail |
| `added` | Trusted since | date | list and detail |
| `last` | Last used | date | list and detail |
| `status` | Status | status | list and detail |

### `referrals`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Referral | mono | list and detail |
| `friend` | Friend | person | list and detail |
| `joined` | Joined | date | list and detail |
| `first_order` | First order | bool | list and detail |
| `reward` | Reward | money | list and detail |
| `status` | Status | status | list and detail |

### `rewards`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Entry | mono | list and detail |
| `date` | Date | date | list and detail |
| `source` | Source | text | list and detail |
| `points` | Points | num | list and detail |
| `status` | Status | status | list and detail |

### `payment_methods`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | ID | mono | list and detail |
| `label` | Method | strong | list and detail |
| `added` | Added | date | list and detail |
| `default` | Default | bool | list and detail |
| `status` | Status | status | list and detail |

### `statements`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Statement | mono | list and detail |
| `period` | Period | strong | list and detail |
| `currency` | Currency | text | list and detail |
| `opening` | Opening | money | list and detail |
| `closing` | Closing | money | list and detail |
| `status` | Status | status | list and detail |

### `scheduled`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Schedule | mono | list and detail |
| `recipient` | Recipient | mono | list and detail |
| `product` | Product | strong | list and detail |
| `frequency` | Frequency | text | list and detail |
| `next` | Next run | date | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `agent_sales`

Identifier: `id`. Filterable: `service`, `status`, `branch`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Sale | mono | list and detail |
| `date` | Date | date | list and detail |
| `service` | Service | text | list and detail |
| `customer` | Customer | person | list and detail |
| `branch` | Branch | text | list and detail |
| `amount` | Sale value | money | list and detail |
| `commission` | Commission | money | list and detail |
| `status` | Status | status | list and detail |

### `agent_customers`

Identifier: `id`. Filterable: `country`, `segment`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Customer | mono | list and detail |
| `name` | Name | person | list and detail |
| `phone` | Phone | mono | list and detail |
| `country` | Country | text | list and detail |
| `segment` | Segment | text | list and detail |
| `orders` | Orders | num | list and detail |
| `since` | Customer since | date | list and detail |

### `sub_agents`

Identifier: `id`. Filterable: `status`, `tier`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Sub-agent | mono | list and detail |
| `name` | Name | person | list and detail |
| `location` | Location | text | list and detail |
| `tier` | Tier | text | list and detail |
| `sales_30d` | Sales (30 days) | money | list and detail |
| `float` | Float | money | list and detail |
| `status` | Status | status | list and detail |

### `branches`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Branch | mono | list and detail |
| `name` | Name | strong | list and detail |
| `manager` | Manager | person | list and detail |
| `staff` | Staff | num | list and detail |
| `float` | Float | money | list and detail |
| `sales_30d` | Sales (30 days) | money | list and detail |
| `status` | Status | status | list and detail |

### `branch_staff`

Identifier: `id`. Filterable: `role`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Staff | mono | list and detail |
| `name` | Name | person | list and detail |
| `role` | Role | text | list and detail |
| `branch` | Branch | text | list and detail |
| `limit` | Daily limit | money | list and detail |
| `status` | Status | status | list and detail |

### `float_ledger`

Identifier: `id`. Filterable: `entry`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Entry | mono | list and detail |
| `date` | Date | date | list and detail |
| `entry` | Entry | text | list and detail |
| `reference` | Reference | mono | list and detail |
| `debit` | Debit | money | list and detail |
| `credit` | Credit | money | list and detail |
| `status` | Status | status | list and detail |
| `note` | Note | text | detail only |

### `float_allocations`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Allocation | mono | list and detail |
| `date` | Date | date | list and detail |
| `to` | To | strong | list and detail |
| `amount` | Amount | money | list and detail |
| `approved_by` | Approved by | person | list and detail |
| `status` | Status | status | list and detail |

### `commissions`

Identifier: `id`. Filterable: `service`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Commission | mono | list and detail |
| `date` | Date | date | list and detail |
| `service` | Service | text | list and detail |
| `sale` | Sale reference | mono | list and detail |
| `rate` | Rate | pct | list and detail |
| `amount` | Commission | money | list and detail |
| `status` | Status | status | list and detail |

### `commission_rules`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Rule | mono | list and detail |
| `service` | Service | strong | list and detail |
| `market` | Market | text | list and detail |
| `rate` | Rate | pct | list and detail |
| `tier` | Applies to tier | text | list and detail |
| `effective` | Effective from | date | list and detail |

### `payouts`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Payout | mono | list and detail |
| `date` | Requested | date | list and detail |
| `beneficiary` | Beneficiary | strong | list and detail |
| `amount` | Amount | money | list and detail |
| `fee` | Fee | money | list and detail |
| `approvals` | Approvals | text | list and detail |
| `status` | Status | status | list and detail |

### `batches`

Identifier: `id`. Filterable: `type`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Batch | mono | list and detail |
| `date` | Created | date | list and detail |
| `type` | Type | text | list and detail |
| `rows` | Rows | num | list and detail |
| `failed` | Failed rows | num | list and detail |
| `value` | Value | money | list and detail |
| `status` | Status | status | list and detail |

### `reports`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Report | mono | list and detail |
| `name` | Report | strong | list and detail |
| `period` | Period | text | list and detail |
| `format` | Format | text | list and detail |
| `generated` | Generated | date | list and detail |
| `status` | Status | status | list and detail |

### `fx_rates`

Identifier: `pair`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `pair` | Pair | strong | list and detail |
| `buy` | Buy | text | list and detail |
| `sell` | Sell | text | list and detail |
| `spread` | Spread | pct | list and detail |
| `source` | Source | text | list and detail |
| `updated` | Updated | date | list and detail |

### `merchant_orders`

Identifier: `id`. Filterable: `status`, `channel`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Order | mono | list and detail |
| `date` | Date | date | list and detail |
| `product` | Product | strong | list and detail |
| `qty` | Quantity | num | list and detail |
| `channel` | Channel | text | list and detail |
| `value` | Value | money | list and detail |
| `margin` | Margin | money | list and detail |
| `status` | Status | status | list and detail |

### `staff`

Identifier: `id`. Filterable: `role`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Member | mono | list and detail |
| `name` | Name | person | list and detail |
| `email` | Email | text | list and detail |
| `role` | Role | text | list and detail |
| `twofa` | 2FA | bool | list and detail |
| `last` | Last active | date | list and detail |
| `status` | Status | status | list and detail |

### `invoices`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Invoice | mono | list and detail |
| `customer` | Customer | strong | list and detail |
| `issued` | Issued | date | list and detail |
| `due` | Due | date | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `payment_links`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Link | mono | list and detail |
| `title` | Title | strong | list and detail |
| `amount` | Amount | money | list and detail |
| `payments` | Payments | num | list and detail |
| `created` | Created | date | list and detail |
| `status` | Status | status | list and detail |

### `settlements`

Identifier: `id`. Filterable: `status`, `currency`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Settlement | mono | list and detail |
| `date` | Date | date | list and detail |
| `period` | Period | text | list and detail |
| `currency` | Currency | text | list and detail |
| `gross` | Gross | money | list and detail |
| `fees` | Fees | money | list and detail |
| `net` | Net | money | list and detail |
| `status` | Status | status | list and detail |

### `ledger`

Identifier: `id`. Filterable: `account`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Entry | mono | list and detail |
| `date` | Posted | date | list and detail |
| `account` | Account | strong | list and detail |
| `reference` | Reference | mono | list and detail |
| `debit` | Debit | money | list and detail |
| `credit` | Credit | money | list and detail |
| `status` | Status | status | list and detail |

### `beneficiaries`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Beneficiary | mono | list and detail |
| `name` | Name | strong | list and detail |
| `type` | Type | text | list and detail |
| `detail` | Account | mono | list and detail |
| `country` | Country | text | list and detail |
| `verified` | Verified | bool | list and detail |
| `status` | Status | status | list and detail |

### `api_apps`

Identifier: `id`. Filterable: `env`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Application | mono | list and detail |
| `name` | Name | strong | list and detail |
| `env` | Environment | text | list and detail |
| `scopes` | Scopes | text | list and detail |
| `created` | Created | date | list and detail |
| `status` | Status | status | list and detail |

### `api_keys`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Key ID | mono | list and detail |
| `label` | Label | strong | list and detail |
| `prefix` | Key | mono | list and detail |
| `created` | Created | date | list and detail |
| `last_used` | Last used | date | list and detail |
| `status` | Status | status | list and detail |

### `webhooks`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Endpoint | mono | list and detail |
| `url` | URL | mono | list and detail |
| `events` | Events | text | list and detail |
| `success` | Success rate | pct | list and detail |
| `status` | Status | status | list and detail |

### `webhook_events`

Identifier: `id`. Filterable: `event`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Delivery | mono | list and detail |
| `date` | Sent | date | list and detail |
| `event` | Event | text | list and detail |
| `http` | Response | text | list and detail |
| `attempt` | Attempt | num | list and detail |
| `duration` | Time (ms) | num | list and detail |
| `status` | Status | status | list and detail |

### `api_logs`

Identifier: `id`. Filterable: `method`, `status_code`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Request | mono | list and detail |
| `date` | Time | date | list and detail |
| `method` | Method | text | list and detail |
| `path` | Path | mono | list and detail |
| `status_code` | Status | text | list and detail |
| `duration` | Time (ms) | num | list and detail |
| `key` | Key | mono | list and detail |

### `documents`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Document | mono | list and detail |
| `type` | Type | strong | list and detail |
| `uploaded` | Uploaded | date | list and detail |
| `reviewer` | Reviewer | text | list and detail |
| `status` | Status | status | list and detail |

### `activity`

Identifier: `id`. Filterable: `action`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Event | mono | list and detail |
| `date` | Time | date | list and detail |
| `actor` | User | person | list and detail |
| `action` | Action | text | list and detail |
| `ip` | IP | mono | list and detail |
| `result` | Result | status | list and detail |

### `departments`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Department | mono | list and detail |
| `name` | Name | strong | list and detail |
| `head` | Head | person | list and detail |
| `staff` | Staff | num | list and detail |
| `budget` | Monthly budget | money | list and detail |
| `spent` | Spent this month | money | list and detail |
| `cost_centre` | Cost centre | mono | list and detail |

### `approvals`

Identifier: `id`. Filterable: `status`, `type`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Request | mono | list and detail |
| `date` | Submitted | date | list and detail |
| `requester` | Requester | person | list and detail |
| `type` | Type | text | list and detail |
| `value` | Value | money | list and detail |
| `department` | Department | text | list and detail |
| `status` | Status | status | list and detail |

### `campaigns`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Campaign | mono | list and detail |
| `name` | Name | strong | list and detail |
| `recipients` | Recipients | num | list and detail |
| `delivered` | Delivered | num | list and detail |
| `failed` | Failed | num | list and detail |
| `scheduled` | Send date | date | list and detail |
| `status` | Status | status | list and detail |

### `dist_recipients`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Recipient | mono | list and detail |
| `name` | Name | person | list and detail |
| `email` | Email | text | list and detail |
| `product` | Gift | strong | list and detail |
| `amount` | Value | money | list and detail |
| `status` | Status | status | list and detail |

### `usage`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Day | mono | list and detail |
| `date` | Date | date | list and detail |
| `requests` | Requests | num | list and detail |
| `errors` | Errors | num | list and detail |
| `p95` | p95 latency (ms) | num | list and detail |
| `throttled` | Throttled | num | list and detail |

### `affiliate_links`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Link | mono | list and detail |
| `name` | Campaign | strong | list and detail |
| `clicks` | Clicks | num | list and detail |
| `conversions` | Conversions | num | list and detail |
| `earned` | Earned | money | list and detail |
| `status` | Status | status | list and detail |

### `conversions`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Conversion | mono | list and detail |
| `date` | Date | date | list and detail |
| `link` | Link | text | list and detail |
| `order_value` | Order value | money | list and detail |
| `commission` | Commission | money | list and detail |
| `status` | Status | status | list and detail |

### `tenants`

Identifier: `id`. Filterable: `status`, `plan`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Tenant | mono | list and detail |
| `name` | Brand | strong | list and detail |
| `domain` | Domain | mono | list and detail |
| `plan` | Plan | text | list and detail |
| `modules` | Modules | num | list and detail |
| `countries` | Countries | num | list and detail |
| `status` | Status | status | list and detail |

### `users`

Identifier: `id`. Filterable: `type`, `kyc`, `status`, `country`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | User | mono | list and detail |
| `name` | Name | person | list and detail |
| `email` | Email | text | list and detail |
| `type` | Account type | text | list and detail |
| `country` | Country | text | list and detail |
| `kyc` | Verification | status | list and detail |
| `joined` | Joined | date | list and detail |
| `status` | Status | status | list and detail |
| `risk` | Risk | status | detail only |

### `agents_dir`

Identifier: `id`. Filterable: `tier`, `status`, `country`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Agent | mono | list and detail |
| `name` | Name | strong | list and detail |
| `country` | Country | text | list and detail |
| `tier` | Tier | text | list and detail |
| `branches` | Branches | num | list and detail |
| `float` | Float | money | list and detail |
| `sales_30d` | Sales (30 days) | money | list and detail |
| `status` | Status | status | list and detail |

### `merchants_dir`

Identifier: `id`. Filterable: `status`, `country`, `api`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Merchant | mono | list and detail |
| `name` | Business | strong | list and detail |
| `country` | Country | text | list and detail |
| `category` | Category | text | list and detail |
| `api` | API access | text | list and detail |
| `volume_30d` | Volume (30 days) | money | list and detail |
| `status` | Status | status | list and detail |

### `corporates_dir`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Organisation | mono | list and detail |
| `name` | Name | strong | list and detail |
| `country` | Country | text | list and detail |
| `staff` | Staff | num | list and detail |
| `spend_30d` | Spend (30 days) | money | list and detail |
| `status` | Status | status | list and detail |

### `staff_users`

Identifier: `id`. Filterable: `role`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Staff | mono | list and detail |
| `name` | Name | person | list and detail |
| `role` | Role | text | list and detail |
| `twofa` | 2FA | bool | list and detail |
| `last` | Last sign-in | date | list and detail |
| `status` | Status | status | list and detail |

### `roles`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Role | mono | list and detail |
| `name` | Role | strong | list and detail |
| `permissions` | Permissions | num | list and detail |
| `members` | Members | num | list and detail |
| `dual_control` | Needs second approver | bool | list and detail |
| `updated` | Updated | date | list and detail |

### `kyc_queue`

Identifier: `id`. Filterable: `level`, `status`, `country`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Case | mono | list and detail |
| `name` | Applicant | person | list and detail |
| `type` | Type | text | list and detail |
| `country` | Country | text | list and detail |
| `level` | Level | text | list and detail |
| `submitted` | Submitted | date | list and detail |
| `checks` | Automated checks | text | list and detail |
| `status` | Status | status | list and detail |

### `catalogue`

Identifier: `id`. Filterable: `division`, `source`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Product | mono | list and detail |
| `name` | Name | strong | list and detail |
| `division` | Division | text | list and detail |
| `source` | Source | text | list and detail |
| `countries` | Countries | num | list and detail |
| `retail` | Retail from | money | list and detail |
| `margin` | Margin | pct | list and detail |
| `status` | Status | status | list and detail |

### `categories`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Category | mono | list and detail |
| `name` | Name | strong | list and detail |
| `parent` | Division | text | list and detail |
| `products` | Products | num | list and detail |
| `order` | Menu order | num | list and detail |
| `status` | Status | status | list and detail |

### `inventory`

Identifier: `id`. Filterable: `product`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Inventory ID | mono | list and detail |
| `product` | Product | strong | list and detail |
| `denomination` | Value | money | list and detail |
| `code` | Code (masked) | mono | list and detail |
| `expiry` | Expires | date | list and detail |
| `upload` | Upload source | text | list and detail |
| `status` | Status | status | list and detail |

### `admin_orders`

Identifier: `id`. Filterable: `status`, `service`, `channel`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Order | mono | list and detail |
| `date` | Date | date | list and detail |
| `customer` | Customer | person | list and detail |
| `service` | Service | text | list and detail |
| `item` | Item | strong | list and detail |
| `amount` | Amount | money | list and detail |
| `channel` | Channel | text | list and detail |
| `provider` | Provider | text | detail only |
| `status` | Status | status | list and detail |

### `admin_transactions`

Identifier: `id`. Filterable: `type`, `status`, `currency`, `method`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Transaction | mono | list and detail |
| `date` | Date | date | list and detail |
| `type` | Type | text | list and detail |
| `account` | Account | person | list and detail |
| `method` | Method | text | list and detail |
| `currency` | Currency | text | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |
| `provider_ref` | Provider reference | mono | detail only |
| `idempotency` | Idempotency key | mono | detail only |

### `refunds`

Identifier: `id`. Filterable: `status`, `reason`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Refund | mono | list and detail |
| `date` | Requested | date | list and detail |
| `order` | Order | mono | list and detail |
| `customer` | Customer | person | list and detail |
| `reason` | Reason | text | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `disputes`

Identifier: `id`. Filterable: `status`, `type`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Case | mono | list and detail |
| `date` | Opened | date | list and detail |
| `type` | Type | text | list and detail |
| `customer` | Customer | person | list and detail |
| `amount` | Amount | money | list and detail |
| `deadline` | Respond by | date | list and detail |
| `status` | Status | status | list and detail |

### `ledger_accounts`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Code | mono | list and detail |
| `name` | Account | strong | list and detail |
| `type` | Type | text | list and detail |
| `currency` | Currency | text | list and detail |
| `balance` | Balance | money | list and detail |
| `status` | Status | status | list and detail |

### `journal`

Identifier: `id`. Filterable: `type`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Journal | mono | list and detail |
| `date` | Posted | date | list and detail |
| `type` | Event | text | list and detail |
| `debit_account` | Debit account | text | list and detail |
| `credit_account` | Credit account | text | list and detail |
| `amount` | Amount (debit = credit) | money | list and detail |
| `status` | Status | status | list and detail |
| `source_ref` | Source reference | mono | detail only |

### `reconciliation`

Identifier: `id`. Filterable: `source`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Run | mono | list and detail |
| `date` | Date | date | list and detail |
| `source` | Source | text | list and detail |
| `records` | Records | num | list and detail |
| `matched` | Matched | num | list and detail |
| `exceptions` | Exceptions | num | list and detail |
| `status` | Status | status | list and detail |

### `fraud`

Identifier: `id`. Filterable: `rule`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Alert | mono | list and detail |
| `date` | Raised | date | list and detail |
| `rule` | Rule | text | list and detail |
| `account` | Account | person | list and detail |
| `score` | Risk score | num | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `audit`

Identifier: `id`. Filterable: `area`, `result`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Event | mono | list and detail |
| `date` | Time | date | list and detail |
| `actor` | Staff | person | list and detail |
| `area` | Area | text | list and detail |
| `action` | Action | text | list and detail |
| `ip` | IP | mono | list and detail |
| `result` | Result | status | list and detail |

### `privacy_requests`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Request | mono | list and detail |
| `type` | Type | strong | list and detail |
| `requester` | Requester | person | list and detail |
| `received` | Received | date | list and detail |
| `due` | Due by | date | list and detail |
| `status` | Status | status | list and detail |

### `incidents`

Identifier: `id`. Filterable: `severity`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Incident | mono | list and detail |
| `date` | Opened | date | list and detail |
| `title` | Title | strong | list and detail |
| `severity` | Severity | text | list and detail |
| `owner` | Owner | person | list and detail |
| `status` | Status | status | list and detail |

### `templates`

Identifier: `id`. Filterable: `channel`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Template | mono | list and detail |
| `name` | Event | strong | list and detail |
| `channel` | Channel | text | list and detail |
| `languages` | Languages | num | list and detail |
| `updated` | Updated | date | list and detail |
| `status` | Status | status | list and detail |

### `cms_pages`

Identifier: `id`. Filterable: `status`, `type`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Page | mono | list and detail |
| `title` | Title | strong | list and detail |
| `type` | Type | text | list and detail |
| `language` | Language | text | list and detail |
| `updated` | Updated | date | list and detail |
| `author` | Editor | person | list and detail |
| `status` | Status | status | list and detail |

### `subscribers`

Identifier: `id`. Filterable: `status`, `language`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Subscriber | mono | list and detail |
| `email` | Email | text | list and detail |
| `language` | Language | text | list and detail |
| `source` | Source | text | list and detail |
| `consent` | Consent recorded | date | list and detail |
| `status` | Status | status | list and detail |

### `coupons`

Identifier: `code`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `code` | Code | mono | list and detail |
| `type` | Type | text | list and detail |
| `value` | Value | text | list and detail |
| `uses` | Uses | num | list and detail |
| `ends` | Ends | date | list and detail |
| `status` | Status | status | list and detail |

### `segments`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Segment | mono | list and detail |
| `name` | Name | strong | list and detail |
| `size` | Size | num | list and detail |
| `consent` | With marketing consent | pct | list and detail |
| `updated` | Updated | date | list and detail |

### `redirects`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Rule | mono | list and detail |
| `from` | From | mono | list and detail |
| `to` | To | mono | list and detail |
| `code` | Type | text | list and detail |
| `hits` | Hits | num | list and detail |

### `rihana_convos`

Identifier: `id`. Filterable: `outcome`, `channel`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Conversation | mono | list and detail |
| `date` | Started | date | list and detail |
| `customer` | Customer | text | list and detail |
| `topic` | Topic | strong | list and detail |
| `channel` | Channel | text | list and detail |
| `messages` | Messages | num | list and detail |
| `csat` | Rating | text | list and detail |
| `outcome` | Outcome | status | list and detail |

### `rihana_knowledge`

Identifier: `id`. Filterable: `type`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Source | mono | list and detail |
| `title` | Title | strong | list and detail |
| `type` | Type | text | list and detail |
| `chunks` | Chunks | num | list and detail |
| `synced` | Last synced | date | list and detail |
| `status` | Status | status | list and detail |

### `support_tickets`

Identifier: `id`. Filterable: `status`, `priority`, `queue`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Ticket | mono | list and detail |
| `subject` | Subject | strong | list and detail |
| `customer` | Customer | person | list and detail |
| `queue` | Queue | text | list and detail |
| `priority` | Priority | text | list and detail |
| `assignee` | Assignee | text | list and detail |
| `updated` | Updated | date | list and detail |
| `sla` | SLA | status | list and detail |
| `status` | Status | status | list and detail |

### `queues`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Queue | mono | list and detail |
| `name` | Queue | strong | list and detail |
| `pending` | Pending jobs | num | list and detail |
| `failed` | Failed | num | list and detail |
| `workers` | Workers | num | list and detail |
| `status` | Status | status | list and detail |

### `backups`

Identifier: `id`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Backup | mono | list and detail |
| `date` | Taken | date | list and detail |
| `type` | Type | text | list and detail |
| `size` | Size | text | list and detail |
| `retention` | Kept until | date | list and detail |
| `status` | Status | status | list and detail |

### `bookings_admin`

Identifier: `id`. Filterable: `type`, `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | Booking | mono | list and detail |
| `date` | Created | date | list and detail |
| `type` | Type | text | list and detail |
| `customer` | Customer | person | list and detail |
| `supplier` | Supplier | text | list and detail |
| `amount` | Amount | money | list and detail |
| `status` | Status | status | list and detail |

### `esim_ops`

Identifier: `id`. Filterable: `status`.

| Field | Label | Display type | Shown |
|---|---|---|---|
| `id` | eSIM order | mono | list and detail |
| `date` | Date | date | list and detail |
| `plan` | Plan | strong | list and detail |
| `provider` | Provider | text | list and detail |
| `issue` | Issue | text | list and detail |
| `status` | Status | status | list and detail |

