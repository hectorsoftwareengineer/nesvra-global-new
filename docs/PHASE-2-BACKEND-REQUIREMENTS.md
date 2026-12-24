# Backend requirements

Version 2.0.0, 7 December 2026. (File name kept for continuity with earlier releases.)

What the backend must provide so that this frontend becomes a live product. Read with `API-INTEGRATION-SPECIFICATION.md` (endpoints), `DATA-CONTRACTS.md` (entities) and `PROVIDER-MATRIX.md` (suppliers).

## 1. Stack and environments

- Laravel (current LTS) on PHP 8.2+, MySQL 8 or PostgreSQL 15, Redis for cache, queues and rate limits, a queue worker (Horizon or Supervisor) and a scheduler.
- Environments: local, staging (supplier sandboxes), production. Separate databases, keys and supplier accounts per environment.
- Secrets in environment variables or a secrets manager. Never in the repository, never in `core/config.php`, never sent to the browser.
- cPanel can host the web tier if it offers SSH, Composer, cron and a persistent queue worker; otherwise use a VPS or managed platform for the backend and keep the public site where it is.

## 2. Identity, sessions and access

| Requirement | Detail |
|---|---|
| Accounts | Customer, agent, merchant, corporate, developer, partner and staff accounts with the onboarding steps already designed in `core/data/onboarding.php`. |
| Authentication | Email or phone with password, verification codes, password reset, optional passkeys. Secure HttpOnly session cookies, SameSite=Lax, session rotation on sign-in. |
| MFA and step-up | TOTP or SMS codes; step-up required for withdrawals, payouts, key reveal, gift-code reveal, security changes and admin configuration changes. |
| RBAC | Permissions in dot notation (`merchant.payout.approve`). Roles per workspace as shown in the role preview. Enforced on every request server-side. |
| Tenancy | Partner and white-label tenants isolated by `tenant_id` on every query; branding, domains, modules and countries per tenant. |
| Dual control | Payouts, refunds above threshold, manual adjustments, module changes affecting money and provider routing changes need a second approver. |
| Audit | Every sign-in, permission change, configuration change, money movement and data export logged with actor, before and after, IP and device. Append-only. |

## 3. Ledger and money

1. Double-entry ledger: every movement is a balanced journal. Balances are derived, never edited.
2. Wallet balances split into available, pending and reserved.
3. Idempotency keys on every order, payment, payout and transfer. Same key returns the same result.
4. Unknown outcomes: a supplier timeout puts the item in `unknown`, holds funds as reserved, and polls the supplier. No automatic retry until the supplier confirms failure. The operations console views (`/ops/unknown`, `/ops/timeouts`, `/ops/retry`) are designed for this.
5. Refunds and reversals via reversing journals, with reasons and approvals.
6. Reconciliation daily against supplier statements and payment gateway reports; differences raise exceptions, never silent corrections.
7. FX: rate source, spread and quote expiry recorded on each conversion.
8. Regulated services (wallet stored value, transfers, FX, withdrawals, virtual cards) only through a licensed entity or partner, per market.

## 4. Orders and fulfilment

- Price and availability re-checked at checkout and at payment; `price_changed` returned if needed.
- Fulfilment through supplier adapters behind one interface per family (airtime and data, gift cards, eSIM, bills, travel). Priority, fallback, timeouts and circuit breakers per supplier.
- Manual gift card inventory: encrypted codes, one code reserved by one order item, reveal requires step-up, every reveal logged.
- Delivery by email and in the account; delivery status tracked per item.
- Travel: offer hold, price check, booking, ticketing and change or cancel through the supplier, never through the general cart.

## 5. Central configuration service

Replaces the browser-only module toggles. Per module: global on or off, countries, roles, tenants, eligible suppliers, public and dashboard visibility, API access, limits, unavailable message, scheduled activation. Versioned, audited, reversible, with dependency checks (for example a product needs its module, checkout, a payment path and a fulfilment source). Security, ledger and audit controls cannot be switched off from this service.

## 6. Payments

Gateway adapters with hosted or tokenised card capture (the platform never receives raw card numbers), bank transfer and local methods per market, webhooks verified by signature and timestamp, 3-D Secure where applicable, chargeback handling.

## 7. Webhooks and events

- Outbound webhooks for developers and partners (events listed in `API-INTEGRATION-SPECIFICATION.md`), signed with HMAC-SHA256, retried with backoff for 24 hours, then dead-lettered and visible in the developer workspace.
- Inbound supplier and gateway webhooks verified, de-duplicated and processed idempotently.
- Outbox pattern so database changes and events cannot diverge.

## 8. Rihana

- LLM provider behind an adapter, grounded on an approved knowledge base (the help, FAQ, knowledge and legal content in `core/data`).
- Read-only tools first (order status, product search), with the customer's permission scope. No money movement from Rihana.
- Redaction of card numbers, codes and identity numbers before storage or sending to the model.
- Human handover creates a support case with the conversation attached.
- Administration screens already designed: knowledge, intents, guardrails, conversations, evaluations, simulator.

## 9. Notifications

Email, SMS, push and in-app via a notification service with templates, preferences, quiet hours, delivery logs and provider fallback.

## 10. Security baseline

- Server-side validation for every form (client checks are convenience only).
- CSRF tokens on all state-changing requests (the `HttpApiAdapter` already sends `X-CSRF-Token`).
- Keep the Phase 1 CSP (`script-src 'self'`) and add HSTS.
- Rate limits on sign-in, codes, search, checkout and API keys.
- Fraud scoring at registration, checkout and payout (candidates in the provider matrix).
- Encryption at rest for codes, keys, identity documents and bank details; key rotation.
- Dependency scanning, secret scanning and a penetration test before launch.

## 11. Data protection and retention

| Data | Retention proposal (to confirm with counsel) |
|---|---|
| Ledger, orders, payments | As required by financial record rules in each market (commonly 5 to 7 years) |
| Identity documents | Only as long as required by the KYC rules, then deleted |
| Support and Rihana transcripts | 24 months, redacted |
| Logs | 90 days hot, 12 months archived |
| Marketing consent | Until withdrawn, with history |

Data subject requests (access, correction, deletion, export) handled from the admin workspace, with the screens already designed.

## 12. Search, content and SEO

- Search index from the live catalogue (the Phase 1 `/search-index.json` shape can be kept).
- CMS for blog, press, knowledge, FAQs and legal pages with drafts, approvals and revision history (admin screens exist).
- Sitemap generated from the live catalogue; `robots.txt` switched to production rules at launch.

## 13. Observability and operations

Structured logs, metrics and traces; uptime checks; alerts for supplier failure rates, unknown outcomes, reconciliation exceptions and queue backlogs; status page fed by real checks; backups with tested restores.

## 14. Connecting the frontend

1. Implement the endpoints in `API-INTEGRATION-SPECIFICATION.md`, starting with identity (`auth.*`, `me.*`), catalogue, cart and checkout, orders, then the generic workspace contracts `workspace.datasets.list`, `workspace.datasets.show` and `workspace.metrics`, which serve every workspace table, record page and figure that has no dedicated endpoint.
2. Set the session cookie on the shared parent domain, list its name in `api.forward_cookies`, and set an `XSRF-TOKEN` cookie readable by the page (double-submit CSRF).
3. Set `api.adapter = 'http'`, `api.base_url` (API origin without `/v1`) and `access.mode = 'live'` in `core/config.php`. The CSP adds the API origin automatically.
4. Configure the OAuth environment variables and implement `auth.oauth.complete` and `auth.oauth.link` (see `AUTHENTICATION-AND-SECURITY.md`).
5. Implement the external operations (rows marked **Service** in the API specification) against the contracted providers. Until each is live, the frontend keeps saying plainly that nothing was charged, sent or booked.
6. Mirror `security.step_up_actions` on the server and enforce step-up there; the frontend dialog is a convenience, not a control.
