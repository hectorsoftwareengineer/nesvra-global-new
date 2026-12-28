# Source inventory and legacy-to-new mapping

Archives inspected: `assets.zip` (existing NESVRA PHP application), `Celebuild-Dashboard-v1.zip`, `Delivo-v1.zip`, and the four Word documents.

## assets.zip summary

| Area | PHP files |
|---|---|
| Public site (root) (`.`) | 29 |
| Customer workspace (`NesvraUser`) | 83 |
| Agent workspace (`NesvraAgent`) | 50 |
| Merchant workspace (`NesvraMerchant`) | 49 |
| Admin workspace (`NesvraAdmin`) | 102 |
| Shared includes (`includes`) | 10 |

## Findings from the audit

- Pages load Tailwind CSS from a CDN at runtime. The new build uses a compiled, self-hosted stylesheet with design tokens.
- Several pages state "PCI DSS Certified", "ISO 27001" or "Licensed" without supporting documents. These claims are **not** carried over (Universal Standard and assignment section 16).
- The legacy product is positioned as a payments and fintech dashboard. The blueprint positions NESVRA as a marketplace first; financial features are kept but labelled as licensed services.
- Legacy pages contain example contact addresses and brands. These are not reused; contact details stay empty until verified.
- Legacy markup duplicates header and sidebar code per page. The new build uses shared layouts, a route registry and a central data provider.

## Legacy file to new route mapping

Matched by file name keywords. "Covered by" means the capability is retained in the new route, often consolidated with related pages.

| Legacy file | New route |
|---|---|
| `NesvraUser/add-recipient.php` | `/app/beneficiaries` |
| `NesvraUser/balances.php` | `/app/wallet` |
| `NesvraUser/business-upgrade.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/business-verification.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/deposit.php` | `/app/add-money` |
| `NesvraUser/downloadairtime.php` | `/app/buy-airtime` |
| `NesvraUser/downloadbill.php` | `/app/pay-bill` |
| `NesvraUser/downloaddata.php` | `/app/buy-data` |
| `NesvraUser/downloadgiftcard.php` | `/app/giftcards` |
| `NesvraUser/downloadsend.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/downloadwithdraw.php` | `/app/withdraw` |
| `NesvraUser/exchange.php` | `/app/exchange` |
| `NesvraUser/help.php` | `/app/help` |
| `NesvraUser/history.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/index.php` | `/app` |
| `NesvraUser/insight.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/logout.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/notifications.php` | `/app/notifications` |
| `NesvraUser/profile-close-account.php` | `/app/profile` |
| `NesvraUser/profile-connected-apps.php` | `/app/profile` |
| `NesvraUser/profile-limits.php` | `/app/profile` |
| `NesvraUser/profile-notifications.php` | `/app/profile` |
| `NesvraUser/profile-payment-methods.php` | `/app/profile` |
| `NesvraUser/profile-personal-details.php` | `/app/profile` |
| `NesvraUser/profile-preferences.php` | `/app/profile` |
| `NesvraUser/profile.php` | `/app/profile` |
| `NesvraUser/rates.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/receive-money.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/recepient-detail.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/recipients.php` | `/app/beneficiaries` |
| `NesvraUser/refer.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/register-kyc.php` | `/app/verification` |
| `NesvraUser/request-money.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/saved_wallet_address.php` | `/app/wallet` |
| `NesvraUser/security-2fa.php` | `/app/security` |
| `NesvraUser/security-account-protection.php` | `/app/security` |
| `NesvraUser/security-active-sessions.php` | `/app/security` |
| `NesvraUser/security-alerts.php` | `/app/security` |
| `NesvraUser/security-biometrics.php` | `/app/security` |
| `NesvraUser/security-kyc.php` | `/app/verification` |
| `NesvraUser/security-login-history.php` | `/app/security` |
| `NesvraUser/security-password.php` | `/app/security` |
| `NesvraUser/security-recovery.php` | `/app/security` |
| `NesvraUser/security-transaction-pin.php` | `/app/security` |
| `NesvraUser/security-trusted-devices.php` | `/app/security` |
| `NesvraUser/security.php` | `/app/security` |
| `NesvraUser/send-airtime.php` | `/app/buy-airtime` |
| `NesvraUser/send-bills.php` | `/app/pay-bill` |
| `NesvraUser/send-crypto.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/send-data.php` | `/app/buy-data` |
| `NesvraUser/send-giftcard.php` | `/app/giftcards` |
| `NesvraUser/send-money.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/send.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/track.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/transaction-details.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/transactions.php` | Covered by /app workspace navigation (consolidated) |
| `NesvraUser/withdraw.php` | `/app/withdraw` |
| `NesvraAgent/branch-approvals.php` | `/agent/branches` |
| `NesvraAgent/branch-detail.php` | `/agent/branches` |
| `NesvraAgent/branch-performance.php` | `/agent/branches` |
| `NesvraAgent/branch-permissions.php` | `/agent/branches` |
| `NesvraAgent/branch-staff.php` | `/agent/branches` |
| `NesvraAgent/branches.php` | `/agent/branches` |
| `NesvraAgent/commission-withdraw.php` | `/agent/commissions` |
| `NesvraAgent/float-allocations.php` | `/agent/float` |
| `NesvraAgent/float-ledger.php` | `/agent/float` |
| `NesvraAgent/float-reconciliation.php` | `/agent/float` |
| `NesvraAgent/float-topup.php` | `/agent/float` |
| `NesvraAgent/float.php` | `/agent/float` |
| `NesvraAgent/fx-rates.php` | `/agent/fx` |
| `NesvraAgent/help-center.php` | `/agent/help` |
| `NesvraAgent/index.php` | `/agent` |
| `NesvraAgent/kyc.php` | Covered by /agent workspace navigation (consolidated) |
| `NesvraAgent/logout.php` | Covered by /agent workspace navigation (consolidated) |
| `NesvraAgent/notifications.php` | `/agent/notifications` |
| `NesvraAgent/payout-detail.php` | `/agent/payouts` |
| `NesvraAgent/payouts.php` | `/agent/payouts` |
| `NesvraAgent/reports.php` | `/agent/reports` |
| `NesvraAgent/settings-api-keys.php` | `/agent/settings` |
| `NesvraAgent/settings-business-details.php` | `/agent/settings` |
| `NesvraAgent/settings-commission.php` | `/agent/commissions` |
| `NesvraAgent/settings-preferences.php` | `/agent/settings` |
| `NesvraAgent/settings-security.php` | `/agent/security` |
| `NesvraAgent/settings-settlement-accounts.php` | `/agent/settings` |
| `NesvraAgent/settings.php` | `/agent/settings` |
| `NesvraAgent/sub-agent-commission.php` | `/agent/sub-agents` |
| `NesvraAgent/sub-agent-detail.php` | `/agent/sub-agents` |
| `NesvraAgent/sub-agents.php` | `/agent/sub-agents` |
| `NesvraAgent/transactions.php` | Covered by /agent workspace navigation (consolidated) |
| `NesvraMerchant/help-center.php` | Covered by /merchant workspace navigation (consolidated) |
| `NesvraMerchant/index.php` | `/merchant` |
| `NesvraMerchant/logout.php` | Covered by /merchant workspace navigation (consolidated) |
| `NesvraMerchant/merchant-analytics.php` | `/merchant/analytics` |
| `NesvraMerchant/merchant-api-keys.php` | `/merchant/developers` |
| `NesvraMerchant/merchant-balances.php` | Covered by /merchant workspace navigation (consolidated) |
| `NesvraMerchant/merchant-billing.php` | `/merchant/billing` |
| `NesvraMerchant/merchant-catalog.php` | `/merchant/catalogue` |
| `NesvraMerchant/merchant-fx.php` | `/merchant/fx` |
| `NesvraMerchant/merchant-invoice-create.php` | `/merchant/invoices` |
| `NesvraMerchant/merchant-invoice-detail.php` | `/merchant/invoices` |
| `NesvraMerchant/merchant-invoices.php` | `/merchant/invoices` |
| `NesvraMerchant/merchant-ledger.php` | `/merchant/ledger` |
| `NesvraMerchant/merchant-payment-links.php` | `/merchant/payment-links` |
| `NesvraMerchant/merchant-settlements.php` | `/merchant/settlements` |
| `NesvraMerchant/merchant-team.php` | `/merchant/team` |
| `NesvraMerchant/merchant-topup.php` | `/merchant/top-up` |
| `NesvraMerchant/merchant-webhooks.php` | `/merchant/developers/webhooks` |
| `NesvraMerchant/notifications.php` | `/merchant/notifications` |
| `NesvraMerchant/payout-approvals.php` | `/merchant/payouts` |
| `NesvraMerchant/payout-beneficiaries.php` | `/merchant/payouts` |
| `NesvraMerchant/payout-beneficiary-add.php` | `/merchant/payouts` |
| `NesvraMerchant/payout-create.php` | `/merchant/payouts` |
| `NesvraMerchant/payout-detail.php` | `/merchant/payouts` |
| `NesvraMerchant/payout-single.php` | `/merchant/payouts` |
| `NesvraMerchant/payouts.php` | `/merchant/payouts` |
| `NesvraMerchant/settings-business.php` | `/merchant/settings` |
| `NesvraMerchant/settings-preferences.php` | `/merchant/settings` |
| `NesvraMerchant/settings-security.php` | `/merchant/security` |
| `NesvraMerchant/settings.php` | `/merchant/settings` |
| `NesvraAdmin/admin-agent-detail.php` | `/admin/agents` |
| `NesvraAdmin/admin-agents.php` | `/admin/agents` |
| `NesvraAdmin/admin-campaign-detail.php` | `/admin/marketing` |
| `NesvraAdmin/admin-campaigns.php` | `/admin/marketing` |
| `NesvraAdmin/admin-cases.php` | `/admin/disputes` |
| `NesvraAdmin/admin-cms-detail.php` | `/admin/cms` |
| `NesvraAdmin/admin-cms.php` | `/admin/cms` |
| `NesvraAdmin/admin-compliance.php` | `/admin/compliance` |
| `NesvraAdmin/admin-countries.php` | `/admin/countries` |
| `NesvraAdmin/admin-country-detail.php` | `/admin/countries` |
| `NesvraAdmin/admin-currencies.php` | `/admin/currencies` |
| `NesvraAdmin/admin-delivery-rail-detail.php` | `/admin/delivery-rails` |
| `NesvraAdmin/admin-disputes.php` | `/admin/disputes` |
| `NesvraAdmin/admin-feature-detail.php` | `/admin/modules` |
| `NesvraAdmin/admin-features.php` | `/admin/modules` |
| `NesvraAdmin/admin-fraud.php` | `/admin/fraud` |
| `NesvraAdmin/admin-general-ledger-detail.php` | `/admin/ledger` |
| `NesvraAdmin/admin-general-ledger.php` | `/admin/ledger` |
| `NesvraAdmin/admin-license-detail.php` | `/admin/licensing` |
| `NesvraAdmin/admin-licensing.php` | `/admin/licensing` |
| `NesvraAdmin/admin-location-detail.php` | Covered by /admin workspace navigation (consolidated) |
| `NesvraAdmin/admin-locations.php` | Covered by /admin workspace navigation (consolidated) |
| `NesvraAdmin/admin-merchant-detail.php` | `/admin/merchants` |
| `NesvraAdmin/admin-merchants.php` | `/admin/merchants` |
| `NesvraAdmin/admin-modules.php` | `/admin/modules` |
| `NesvraAdmin/admin-notification-detail.php` | `/admin/notifications` |
| `NesvraAdmin/admin-notifications.php` | `/admin/notifications` |
| `NesvraAdmin/admin-provider-detail.php` | `/admin/providers` |
| `NesvraAdmin/admin-providers.php` | `/admin/providers` |
| `NesvraAdmin/admin-reconciliation.php` | `/admin/reconciliation` |
| `NesvraAdmin/admin-remittance-options.php` | Covered by /admin workspace navigation (consolidated) |
| `NesvraAdmin/admin-security-audit-detail.php` | `/admin/audit` |
| `NesvraAdmin/admin-security-audit.php` | `/admin/audit` |
| `NesvraAdmin/admin-settlements.php` | `/admin/settlements` |
| `NesvraAdmin/admin-tenant-detail.php` | `/admin/tenants` |
| `NesvraAdmin/admin-tenants.php` | `/admin/tenants` |
| `NesvraAdmin/admin-transactions.php` | `/admin/transactions` |
| `NesvraAdmin/admin-treasury-ledger.php` | `/admin/ledger` |
| `NesvraAdmin/admin-treasury.php` | `/admin/treasury` |
| `NesvraAdmin/admin-user-detail.php` | `/admin/users` |
| `NesvraAdmin/admin-users.php` | `/admin/users` |
| `NesvraAdmin/admin-value-added-detail.php` | `/admin/service-ops` |
| `NesvraAdmin/admin-value-added.php` | `/admin/service-ops` |
| `NesvraAdmin/index.php` | `/admin` |
| `NesvraAdmin/logout.php` | Covered by /admin workspace navigation (consolidated) |
| `about.php` | `/about` |
| `blog-post.php` | Replaced by the marketplace information architecture |
| `blog.php` | `/blog` |
| `careers.php` | `/careers` |
| `compliance.php` | Replaced by the marketplace information architecture |
| `contact-us.php` | Replaced by the marketplace information architecture |
| `cookies.php` | Replaced by the marketplace information architecture |
| `crypto-currency.php` | Replaced by the marketplace information architecture |
| `digital-services.php` | Replaced by the marketplace information architecture |
| `faq.php` | Replaced by the marketplace information architecture |
| `fee.php` | Replaced by the marketplace information architecture |
| `fees.php` | Replaced by the marketplace information architecture |
| `forgot-password.php` | `/forgot-password` |
| `fundings.php` | Replaced by the marketplace information architecture |
| `global-payments.php` | Replaced by the marketplace information architecture |
| `help-center.php` | Replaced by the marketplace information architecture |
| `help-centre.php` | Replaced by the marketplace information architecture |
| `index.php` | `/` |
| `login.php` | `/login` |
| `multi-currency-wallet.php` | Replaced by the marketplace information architecture |
| `partners.php` | Replaced by the marketplace information architecture |
| `press.php` | Replaced by the marketplace information architecture |
| `privacy.php` | Replaced by the marketplace information architecture |
| `security.php` | `/security` |
| `signup.php` | Replaced by the marketplace information architecture |
| `sitemap.php` | Replaced by the marketplace information architecture |
| `system-status.php` | Replaced by the marketplace information architecture |
| `terms.php` | Replaced by the marketplace information architecture |
| `virtual-card.php` | Replaced by the marketplace information architecture |

## Reference archives

- **Celebuild-Dashboard-v1**: used for structural lessons only (shared includes, dashboard shell, sidebar and header separation). No names, content or branding imported.
- **Delivo-v1**: used for structural lessons only (public and dashboard layout separation, component folders, centralised mock data). No names, content or branding imported.
