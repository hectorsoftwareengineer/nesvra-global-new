<?php
/**
 * API ENDPOINT REGISTRY. The single list of backend contracts used by both adapters
 * (core/lib/ApiClient.php and assets/js/api.js). See docs/API-INTEGRATION-SPECIFICATION.md.
 * Fields: method, path, purpose, auth (none|session|bearer|api_key|staff), perm, req, res, errors, page (pagination/filter/sort), upload, module, idempotent, used_by
 */
$E = [];
$ep = function (string $name, string $method, string $path, string $purpose, array $o = []) use (&$E) {
    $E[$name] = array_merge(['method' => $method, 'path' => '/v1' . $path, 'purpose' => $purpose, 'auth' => 'session', 'perm' => '', 'req' => '', 'res' => '', 'errors' => '400, 401, 403, 404, 422, 429, 500', 'page' => '', 'upload' => false, 'module' => '', 'idempotent' => $method === 'POST', 'used_by' => '', 'phase' => 2], $o);
};
$L = 'page, per_page (max 100), sort, filter[...]';

// Identity and access
$ep('auth.register', 'POST', '/auth/register', 'Create an account.', ['auth' => 'none', 'req' => 'email, phone?, password, country, account_type, consents{}', 'res' => 'user{id,status}, verification{channel}', 'module' => 'Identity', 'used_by' => '/register, /onboarding/*']);
$ep('auth.login', 'POST', '/auth/login', 'Start a session.', ['auth' => 'none', 'req' => 'email, password, device{}', 'res' => 'session or challenge{type: 2fa|captcha}', 'errors' => '401 invalid_credentials, 423 locked, 429', 'module' => 'Identity', 'idempotent' => false, 'used_by' => '/login']);
$ep('auth.verify', 'POST', '/auth/verify', 'Confirm a one-time code.', ['auth' => 'none', 'req' => 'challenge_id, code', 'res' => 'session', 'module' => 'Identity', 'idempotent' => false, 'used_by' => '/verify-code, /two-factor']);
$ep('auth.password.forgot', 'POST', '/auth/password/forgot', 'Send a reset link. Always returns 202.', ['auth' => 'none', 'req' => 'email', 'res' => '202 accepted', 'module' => 'Identity', 'used_by' => '/forgot-password']);
$ep('auth.password.reset', 'POST', '/auth/password/reset', 'Set a new password.', ['auth' => 'none', 'req' => 'token, password', 'module' => 'Identity', 'used_by' => '/reset-password']);
$ep('me.show', 'GET', '/me', 'Current user, roles, permissions, tenant and enabled modules.', ['res' => 'user, roles[], permissions[], tenant, modules{}', 'module' => 'Identity', 'used_by' => 'all workspaces']);
$ep('me.update', 'PATCH', '/me', 'Update profile.', ['req' => 'first_name, last_name, address{}, preferences{}', 'module' => 'Identity', 'used_by' => '/app/profile']);
$ep('me.sessions.list', 'GET', '/me/sessions', 'Active sessions.', ['page' => $L, 'module' => 'Security', 'used_by' => '/app/security/sessions']);
$ep('me.sessions.revoke', 'DELETE', '/me/sessions/{id}', 'Sign out a session.', ['module' => 'Security', 'used_by' => '/app/security/sessions']);
$ep('me.2fa.enable', 'POST', '/me/2fa', 'Enable 2-step verification.', ['req' => 'method, code', 'res' => 'recovery_codes[] (shown once)', 'module' => 'Security', 'used_by' => '/app/security/two-factor']);
$ep('me.pin.set', 'PUT', '/me/pin', 'Set transaction PIN (step-up required).', ['req' => 'pin (hashed server side)', 'module' => 'Security', 'used_by' => '/app/security/pin']);
$ep('kyc.submit', 'POST', '/kyc/submissions', 'Submit identity or business documents.', ['req' => 'level, documents[] (multipart)', 'upload' => true, 'res' => 'submission{id,status}', 'module' => 'Compliance', 'used_by' => '/app/verification, /onboarding/*']);
$ep('kyc.status', 'GET', '/kyc/submissions/{id}', 'Verification status.', ['module' => 'Compliance']);

// Catalogue and search
$ep('catalogue.products.list', 'GET', '/catalogue/products', 'List products available to the caller\'s market, role and tenant.', ['auth' => 'none', 'req' => 'division?, sub?, brand?, country?, q?', 'res' => 'Product[]', 'page' => $L, 'module' => 'Catalogue', 'idempotent' => false, 'used_by' => 'listing, division, search']);
$ep('catalogue.products.show', 'GET', '/catalogue/products/{slug}', 'Product detail with denominations, restrictions, delivery and FAQs.', ['auth' => 'none', 'res' => 'Product', 'module' => 'Catalogue', 'used_by' => 'product pages']);
$ep('catalogue.search', 'GET', '/search', 'Typo-tolerant search across products, countries, operators and content.', ['auth' => 'none', 'req' => 'q, types[]?', 'res' => 'SearchResult[] grouped', 'page' => 'limit', 'module' => 'Search', 'used_by' => 'header search, /search, Rihana']);
$ep('catalogue.countries', 'GET', '/catalogue/countries', 'Countries, currencies and enabled services.', ['auth' => 'none', 'module' => 'Configuration', 'used_by' => '/countries']);
$ep('recharge.lookup', 'POST', '/recharge/lookup', 'Validate number and detect operator.', ['auth' => 'none', 'req' => 'country, phone', 'res' => 'valid, operator{id,name,confidence}', 'module' => 'Connectivity', 'idempotent' => false, 'used_by' => 'recharge widget']);
$ep('recharge.products', 'GET', '/recharge/operators/{id}/products', 'Amounts and data bundles for an operator.', ['auth' => 'none', 'res' => 'fixed[], range{min,max}, bundles[]', 'module' => 'Connectivity', 'used_by' => 'recharge widget']);
$ep('esim.plans.list', 'GET', '/esim/plans', 'eSIM plans by country, region or global.', ['auth' => 'none', 'req' => 'country?, region?, scope?', 'page' => $L, 'module' => 'eSIM', 'used_by' => '/esim/*']);
$ep('esim.compatibility', 'GET', '/esim/devices', 'Device compatibility list.', ['auth' => 'none', 'module' => 'eSIM', 'used_by' => '/esim/compatibility']);
$ep('bills.billers', 'GET', '/bills/billers', 'Billers by country and category.', ['auth' => 'none', 'module' => 'Bills', 'used_by' => '/bills']);
$ep('bills.validate', 'POST', '/bills/validate', 'Validate customer reference with the biller.', ['req' => 'biller_id, reference', 'res' => 'customer_name (masked), outstanding?', 'module' => 'Bills', 'idempotent' => false, 'used_by' => '/bills']);
$ep('travel.flights.search', 'POST', '/travel/flights/search', 'Search flight offers (live supplier).', ['auth' => 'none', 'req' => 'slices[], passengers{}, cabin', 'res' => 'Offer[] with expires_at', 'module' => 'Travel', 'idempotent' => false, 'used_by' => '/flights/results']);
$ep('travel.flights.price', 'POST', '/travel/flights/offers/{id}/price', 'Revalidate live price and availability.', ['module' => 'Travel', 'used_by' => '/flights/review']);
$ep('travel.flights.book', 'POST', '/travel/flights/bookings', 'Create a booking after payment authorisation.', ['req' => 'offer_id, passengers[], payment_intent_id', 'res' => 'booking{reference,status}', 'module' => 'Travel', 'used_by' => '/flights/review']);
$ep('travel.hotels.search', 'POST', '/travel/hotels/search', 'Search accommodation.', ['auth' => 'none', 'module' => 'Travel', 'idempotent' => false, 'used_by' => '/hotels/results']);
$ep('travel.hotels.book', 'POST', '/travel/hotels/bookings', 'Book a room.', ['module' => 'Travel', 'used_by' => '/hotels/booking']);

// Cart, checkout, orders
$ep('cart.show', 'GET', '/cart', 'Server cart (guests use a cart token).', ['auth' => 'session or cart_token', 'module' => 'Commerce', 'used_by' => '/cart']);
$ep('cart.items.add', 'POST', '/cart/items', 'Add an item with recipient metadata.', ['req' => 'product_id|plan_id|operator_product_id, value, qty, recipient{}', 'module' => 'Commerce', 'used_by' => 'product pages']);
$ep('cart.revalidate', 'POST', '/cart/revalidate', 'Re-check prices and availability.', ['res' => 'cart with changes[]', 'module' => 'Commerce', 'idempotent' => false, 'used_by' => '/checkout']);
$ep('checkout.payment_methods', 'GET', '/checkout/payment-methods', 'Methods enabled for market, currency and amount.', ['module' => 'Payments', 'used_by' => '/checkout']);
$ep('checkout.create', 'POST', '/checkout', 'Create order and payment intent. Requires Idempotency-Key.', ['req' => 'cart_id, contact{}, method, promo?, use_rewards?', 'res' => 'order{reference,status}, payment{redirect_url|client_secret}', 'errors' => '409 price_changed, 422, 402 payment_declined', 'module' => 'Commerce', 'used_by' => '/checkout']);
$ep('orders.list', 'GET', '/orders', 'Caller\'s orders.', ['page' => $L, 'module' => 'Commerce', 'used_by' => '/app/orders']);
$ep('orders.show', 'GET', '/orders/{reference}', 'Order with items, payments, fulfilment attempts and timeline.', ['module' => 'Commerce', 'used_by' => '/order/confirmation/*']);
$ep('orders.lookup', 'POST', '/orders/lookup', 'Guest order lookup by reference and email.', ['auth' => 'none', 'req' => 'reference, email', 'module' => 'Commerce', 'idempotent' => false, 'used_by' => '/track-order']);
$ep('orders.delivery', 'GET', '/orders/{reference}/delivery', 'Codes and activation data. Step-up auth for reveal; every reveal is audited.', ['module' => 'Fulfilment', 'used_by' => '/orders/*/delivery']);
$ep('orders.receipt', 'GET', '/orders/{reference}/receipt', 'Receipt PDF.', ['module' => 'Commerce', 'used_by' => '/orders/*/receipt']);

// Wallet and money (regulated)
$ep('wallet.balances', 'GET', '/wallet/balances', 'Available, pending and reserved balances by currency.', ['perm' => 'wallet.read', 'module' => 'Wallet (licensed)', 'used_by' => '/app/wallet']);
$ep('wallet.transactions', 'GET', '/wallet/transactions', 'Wallet activity.', ['perm' => 'wallet.read', 'page' => $L, 'module' => 'Wallet (licensed)', 'used_by' => '/app/activity']);
$ep('wallet.deposits.create', 'POST', '/wallet/deposits', 'Start a deposit.', ['perm' => 'wallet.deposit', 'req' => 'currency, amount, method', 'module' => 'Wallet (licensed)', 'used_by' => '/app/add-money']);
$ep('wallet.withdrawals.create', 'POST', '/wallet/withdrawals', 'Request a withdrawal. Step-up and PIN required.', ['perm' => 'wallet.withdraw', 'req' => 'currency, amount, beneficiary_id, pin', 'module' => 'Wallet (licensed)', 'used_by' => '/app/withdraw']);
$ep('wallet.transfers.create', 'POST', '/wallet/transfers', 'Send money where approved.', ['perm' => 'wallet.transfer', 'module' => 'Wallet (licensed)', 'used_by' => '/app/send']);
$ep('wallet.fx.quote', 'POST', '/wallet/fx/quotes', 'Get an FX quote with expiry.', ['perm' => 'wallet.exchange', 'res' => 'quote{rate,spread,expires_at}', 'module' => 'Wallet (licensed)', 'idempotent' => false, 'used_by' => '/app/exchange']);
$ep('wallet.fx.execute', 'POST', '/wallet/fx/conversions', 'Execute a quote.', ['perm' => 'wallet.exchange', 'module' => 'Wallet (licensed)', 'used_by' => '/app/exchange']);
$ep('cards.list', 'GET', '/cards', 'Virtual cards (masked).', ['perm' => 'cards.read', 'module' => 'Cards (licensed)', 'used_by' => '/app/cards']);

// Agent
$ep('agent.overview', 'GET', '/agent/overview', 'Sales, float, commission summary.', ['perm' => 'agent.read', 'module' => 'Agent', 'used_by' => '/agent']);
$ep('agent.sales.create', 'POST', '/agent/sales', 'Create a sale paid from float.', ['perm' => 'agent.sell', 'req' => 'product, recipient, amount, customer_id?', 'module' => 'Agent', 'used_by' => '/agent/sell/*']);
$ep('agent.float.ledger', 'GET', '/agent/float/ledger', 'Float ledger lines.', ['perm' => 'agent.float.read', 'page' => $L, 'module' => 'Agent', 'used_by' => '/agent/float/ledger']);
$ep('agent.float.allocate', 'POST', '/agent/float/allocations', 'Allocate float to a branch or sub-agent (approval may apply).', ['perm' => 'agent.float.allocate', 'module' => 'Agent', 'used_by' => '/agent/float/allocations']);
$ep('agent.commissions', 'GET', '/agent/commissions', 'Commission lines and statements.', ['perm' => 'agent.commission.read', 'page' => $L, 'module' => 'Agent', 'used_by' => '/agent/commissions/*']);
$ep('agent.payouts.create', 'POST', '/agent/payouts', 'Request payout of eligible commission.', ['perm' => 'agent.payout', 'module' => 'Agent', 'used_by' => '/agent/payouts/new']);
$ep('bulk.batches.create', 'POST', '/bulk/batches', 'Upload a CSV batch for validation.', ['perm' => 'bulk.create', 'upload' => true, 'req' => 'file (multipart), type', 'res' => 'batch{id,rows,valid,invalid}', 'module' => 'Bulk', 'used_by' => 'bulk tools']);
$ep('bulk.batches.submit', 'POST', '/bulk/batches/{id}/submit', 'Submit valid rows (approval may apply).', ['perm' => 'bulk.submit', 'module' => 'Bulk', 'used_by' => 'bulk tools']);

// Merchant and developer
$ep('merchant.invoices.create', 'POST', '/merchant/invoices', 'Create an invoice.', ['perm' => 'merchant.invoice.write', 'module' => 'Merchant', 'used_by' => '/merchant/invoices/new']);
$ep('merchant.payment_links.create', 'POST', '/merchant/payment-links', 'Create a payment link.', ['perm' => 'merchant.links.write', 'module' => 'Merchant', 'used_by' => '/merchant/payment-links']);
$ep('merchant.payouts.create', 'POST', '/merchant/payouts', 'Create payout (dual approval above threshold).', ['perm' => 'merchant.payout.create', 'module' => 'Merchant', 'used_by' => '/merchant/payouts/new']);
$ep('merchant.payouts.approve', 'POST', '/merchant/payouts/{id}/approve', 'Approve payout (different user from creator).', ['perm' => 'merchant.payout.approve', 'module' => 'Merchant', 'used_by' => '/merchant/payouts/approvals']);
$ep('merchant.settlements', 'GET', '/merchant/settlements', 'Settlements and statements.', ['perm' => 'merchant.finance.read', 'page' => $L, 'module' => 'Merchant', 'used_by' => '/merchant/settlements']);
$ep('apps.create', 'POST', '/developer/applications', 'Create API application.', ['perm' => 'developer.apps.write', 'module' => 'Developer', 'used_by' => 'developer and merchant workspaces']);
$ep('apps.keys.rotate', 'POST', '/developer/applications/{id}/keys/rotate', 'Rotate key; new secret shown once; old key expires after grace period.', ['perm' => 'developer.keys.rotate', 'module' => 'Developer', 'used_by' => 'API keys pages']);
$ep('webhooks.create', 'POST', '/developer/webhooks', 'Register webhook endpoint; returns signing secret once.', ['perm' => 'developer.webhooks.write', 'module' => 'Developer', 'used_by' => 'webhook pages']);
$ep('webhooks.deliveries', 'GET', '/developer/webhooks/{id}/deliveries', 'Delivery attempts.', ['perm' => 'developer.webhooks.read', 'page' => $L, 'module' => 'Developer', 'used_by' => 'webhook logs']);
$ep('public.orders.create', 'POST', '/orders', 'Merchant API: create order with Idempotency-Key.', ['auth' => 'api_key', 'perm' => 'orders.write scope', 'module' => 'Public API', 'used_by' => 'merchant integrations']);

// Corporate
$ep('corporate.departments', 'GET', '/corporate/departments', 'Departments and budgets.', ['perm' => 'corporate.read', 'module' => 'Corporate', 'used_by' => '/corporate/departments']);
$ep('corporate.requests.create', 'POST', '/corporate/purchase-requests', 'Create a purchase request.', ['perm' => 'corporate.request', 'module' => 'Corporate', 'used_by' => '/corporate/request']);
$ep('corporate.requests.decide', 'POST', '/corporate/purchase-requests/{id}/decision', 'Approve or reject.', ['perm' => 'corporate.approve', 'req' => 'decision, reason', 'module' => 'Corporate', 'used_by' => '/corporate/approvals']);
$ep('corporate.campaigns.create', 'POST', '/corporate/campaigns', 'Create a distribution campaign.', ['perm' => 'corporate.campaign.write', 'module' => 'Corporate', 'used_by' => '/corporate/campaigns']);

// Support and Rihana
$ep('support.tickets.create', 'POST', '/support/tickets', 'Create a ticket.', ['auth' => 'session or none (with email)', 'upload' => true, 'module' => 'Support', 'used_by' => '/support/new']);
$ep('support.tickets.show', 'GET', '/support/tickets/{reference}', 'Ticket thread.', ['module' => 'Support', 'used_by' => '/support/ticket/*']);
$ep('rihana.message', 'POST', '/rihana/conversations/{id}/messages', 'Send a message; server calls the AI provider with permitted tools only.', ['auth' => 'session or anonymous token', 'req' => 'text, page_context', 'res' => 'reply{text, cards[], actions[]}', 'module' => 'Rihana', 'idempotent' => false, 'used_by' => 'Rihana panel']);
$ep('rihana.handover', 'POST', '/rihana/conversations/{id}/handover', 'Request a human.', ['req' => 'email?, topic', 'res' => 'ticket{reference}, queue_position', 'module' => 'Rihana', 'used_by' => 'Rihana panel']);

// Administration
$ep('admin.users.list', 'GET', '/admin/users', 'Search users.', ['auth' => 'staff', 'perm' => 'admin.users.read', 'page' => $L, 'module' => 'Admin', 'used_by' => '/admin/users']);
$ep('admin.users.suspend', 'POST', '/admin/users/{id}/suspend', 'Suspend with reason (audited).', ['auth' => 'staff', 'perm' => 'admin.users.suspend', 'module' => 'Admin', 'used_by' => 'user detail']);
$ep('admin.kyc.decide', 'POST', '/admin/kyc/{id}/decision', 'Approve or reject verification.', ['auth' => 'staff', 'perm' => 'compliance.kyc.decide', 'module' => 'Compliance', 'used_by' => '/admin/kyc']);
$ep('admin.products.upsert', 'PUT', '/admin/products/{id}', 'Create or update a product.', ['auth' => 'staff', 'perm' => 'catalogue.write', 'module' => 'Catalogue', 'used_by' => '/admin/products/new']);
$ep('admin.inventory.import', 'POST', '/admin/inventory/imports', 'Import codes; encrypted at rest; duplicates rejected.', ['auth' => 'staff', 'perm' => 'inventory.import', 'upload' => true, 'module' => 'Inventory', 'used_by' => '/admin/inventory/upload']);
$ep('admin.orders.retry', 'POST', '/admin/orders/{id}/retry', 'Retry fulfilment only after status check returns definitive failure.', ['auth' => 'staff', 'perm' => 'ops.retry', 'module' => 'Operations', 'used_by' => '/ops/retry']);
$ep('admin.refunds.decide', 'POST', '/admin/refunds/{id}/decision', 'Approve refund; posts reversing journal.', ['auth' => 'staff', 'perm' => 'finance.refund.approve', 'module' => 'Finance', 'used_by' => '/admin/refunds']);
$ep('admin.ledger.journals', 'GET', '/admin/ledger/journals', 'Immutable journal entries.', ['auth' => 'staff', 'perm' => 'finance.ledger.read', 'page' => $L, 'module' => 'Finance', 'used_by' => '/admin/journal']);
$ep('admin.adjustments.create', 'POST', '/admin/adjustments', 'Request adjustment (maker); needs checker approval.', ['auth' => 'staff', 'perm' => 'finance.adjust.request', 'module' => 'Finance', 'used_by' => '/admin/adjustments']);
$ep('admin.providers.update', 'PATCH', '/admin/providers/{id}', 'Enable, disable, priority, timeouts. Credentials via secrets store only.', ['auth' => 'staff', 'perm' => 'providers.manage', 'module' => 'Providers', 'used_by' => '/admin/providers']);
$ep('admin.providers.test', 'POST', '/admin/providers/{id}/test', 'Connection test against sandbox or production.', ['auth' => 'staff', 'perm' => 'providers.manage', 'module' => 'Providers', 'idempotent' => false, 'used_by' => '/admin/providers']);
$ep('admin.config.modules', 'PATCH', '/admin/config/modules/{key}', 'Change module availability (versioned, audited, cache invalidated).', ['auth' => 'staff', 'perm' => 'config.modules.write', 'req' => 'enabled, countries[], roles[], channels{}, message, schedule?', 'module' => 'Configuration', 'used_by' => '/admin/modules']);
$ep('admin.config.history', 'GET', '/admin/config/changes', 'Configuration change history with rollback.', ['auth' => 'staff', 'perm' => 'config.read', 'page' => $L, 'module' => 'Configuration', 'used_by' => '/admin/modules']);
$ep('admin.cms.publish', 'POST', '/admin/cms/entries/{id}/publish', 'Publish or schedule content.', ['auth' => 'staff', 'perm' => 'cms.publish', 'module' => 'CMS', 'used_by' => '/admin/cms']);
$ep('admin.audit', 'GET', '/admin/audit', 'Audit log (read-only).', ['auth' => 'staff', 'perm' => 'security.audit.read', 'page' => $L, 'module' => 'Security', 'used_by' => '/admin/audit']);
$ep('admin.reports.export', 'POST', '/admin/reports/{type}/exports', 'Generate export asynchronously.', ['auth' => 'staff', 'perm' => 'reports.export', 'module' => 'Reports', 'used_by' => '/admin/reports']);


// Identity: verification, step-up, social sign-in and passkeys
$ep('auth.code.resend', 'POST', '/auth/codes/resend', 'Send a new one-time code on the chosen channel. Rate limited; returns the cooldown.', ['auth' => 'none', 'req' => 'challenge_id, channel (email|sms)', 'res' => 'cooldown_seconds, expires_at', 'errors' => '429 too_many_requests', 'module' => 'Identity', 'used_by' => '/verify-email, /verify-code, /two-factor, step-up dialog']);
$ep('auth.stepup.verify', 'POST', '/auth/step-up', 'Verify a code before a sensitive action. Returns a short-lived step-up token bound to the action.', ['req' => 'action, method (totp|email|sms), code, trust_device?', 'res' => 'step_up_token, expires_at', 'errors' => '401 incorrect_code, 410 code_expired, 423 locked', 'module' => 'Security', 'used_by' => 'withdrawals, transfers, payouts, beneficiaries, API keys, security changes']);
$ep('auth.recovery', 'POST', '/auth/recovery', 'Sign in with a one-time recovery code.', ['auth' => 'none', 'req' => 'challenge_id, code', 'res' => 'session', 'module' => 'Identity', 'used_by' => '/two-factor/recovery']);
$ep('auth.oauth.complete', 'POST', '/auth/oauth/complete', 'Finish a Google or Facebook sign-in after the server-side code exchange: sign in, register or report an account conflict.', ['auth' => 'none', 'req' => 'provider, mode (login|register|link), id_token?, subject, email, email_verified, name', 'res' => 'session, needs_profile?', 'errors' => '409 account_exists, 422 email_unverified', 'module' => 'Identity', 'used_by' => '/auth/oauth/{provider}/callback']);
$ep('auth.oauth.link', 'POST', '/auth/oauth/link', 'Link a social identity to an existing account after password confirmation.', ['req' => 'provider, password', 'module' => 'Identity', 'used_by' => '/auth/link']);
$ep('auth.passkeys.options', 'POST', '/auth/passkeys/options', 'WebAuthn registration or authentication options (challenge).', ['req' => 'purpose (register|login)', 'res' => 'PublicKeyCredentialCreationOptions or RequestOptions JSON; challenge, user.id and credential ids base64url', 'module' => 'Security', 'used_by' => '/login, /security/devices']);
$ep('auth.passkeys.verify', 'POST', '/auth/passkeys/verify', 'Verify a WebAuthn attestation or assertion.', ['req' => 'purpose, id, raw_id, type, response{client_data_json, attestation_object (register) or authenticator_data + signature + user_handle (login), transports}; binary fields base64url', 'res' => 'session or passkey{id,name}', 'module' => 'Security', 'used_by' => '/login, /security/devices']);
$ep('me.close', 'POST', '/me/closure-requests', 'Request account closure (step-up required).', ['req' => 'reason?', 'module' => 'Identity', 'used_by' => '/account/close, /app/close-account']);
$ep('me.devices.revoke', 'DELETE', '/me/devices/{id}', 'Remove a trusted device.', ['module' => 'Security', 'used_by' => '/security/devices, /app/security/devices']);
// Codes, cards and keys that are only released by the secure backend
$ep('orders.codes.reveal', 'POST', '/orders/{reference}/codes/{id}/reveal', 'Reveal a delivered code (step-up required, audited).', ['req' => 'step_up_token', 'res' => 'code, pin?, expires_at?', 'module' => 'Orders', 'used_by' => '/app/deliveries, /orders/{ref}/delivery']);
$ep('cards.reveal', 'POST', '/cards/{id}/reveal', 'Issuer secure display session for full card details.', ['req' => 'step_up_token', 'res' => 'display_url (issuer iframe)', 'module' => 'Cards', 'used_by' => '/app/cards']);
$ep('cards.freeze', 'POST', '/cards/{id}/freeze', 'Freeze or unfreeze a card.', ['req' => 'frozen (bool), step_up_token', 'module' => 'Cards', 'used_by' => '/app/cards']);
$ep('cards.pin', 'POST', '/cards/{id}/pin', 'Start a PIN change through the issuer.', ['req' => 'step_up_token', 'module' => 'Cards', 'used_by' => '/app/cards']);
$ep('apps.keys.revoke', 'POST', '/apps/{id}/keys/{key}/revoke', 'Revoke an API key immediately.', ['req' => 'step_up_token', 'module' => 'Developer', 'used_by' => 'API key pages']);
// Growth, content and configuration managed from the administration workspace
$ep('newsletter.subscribe', 'POST', '/newsletter/subscriptions', 'Subscribe with double opt-in. Always returns 202.', ['auth' => 'none', 'req' => 'email, consent, locale', 'res' => '202 accepted', 'module' => 'Growth', 'used_by' => 'footer, homepage']);
$ep('admin.cms.pages', 'PUT', '/admin/cms/pages/{slug}', 'Create or update a CMS page or homepage section, per language, with SEO fields and schedule.', ['auth' => 'staff', 'perm' => 'cms.write', 'req' => 'slug, locale, title, body, sections[], seo{title,description,image,canonical,robots}, status, publish_at?', 'module' => 'Content', 'used_by' => '/admin/cms/*']);
$ep('admin.config.geography', 'PATCH', '/admin/config/geography', 'Enable markets, languages and display currencies and set indicative rates.', ['auth' => 'staff', 'perm' => 'config.write', 'req' => 'countries{}, languages{}, currencies{}', 'module' => 'Configuration', 'used_by' => '/admin/countries, /admin/languages, /admin/currencies']);
$ep('admin.config.settings', 'PATCH', '/admin/config/settings/{group}', 'Save a settings group (global, branding, security, SEO, PWA, maintenance).', ['auth' => 'staff', 'perm' => 'config.write', 'module' => 'Configuration', 'used_by' => '/admin/settings and related pages']);
$ep('admin.config.rihana', 'PATCH', '/admin/rihana/config', 'Rihana persona, escalation, policy and provider settings.', ['auth' => 'staff', 'perm' => 'rihana.manage', 'module' => 'Support', 'used_by' => '/admin/rihana/*']);
$ep('admin.coverage.upsert', 'PUT', '/admin/coverage/{id}', 'Service coverage by country and provider route.', ['auth' => 'staff', 'perm' => 'config.write', 'module' => 'Configuration', 'used_by' => '/ops/coverage']);
$ep('admin.reports.schedule', 'POST', '/admin/reports/schedules', 'Schedule a recurring report export.', ['auth' => 'staff', 'perm' => 'reports.read', 'module' => 'Reports', 'used_by' => '/admin/reports']);
$ep('team.invite', 'POST', '/team/invitations', 'Invite a team member with a role. Sends an email invitation.', ['req' => 'email, role, require_2fa', 'module' => 'Identity', 'used_by' => 'team pages in every business workspace']);
$ep('beneficiaries.create', 'POST', '/beneficiaries', 'Add a payout or transfer beneficiary (step-up required).', ['req' => 'name, type, account (encrypted), country, step_up_token', 'module' => 'Wallet', 'used_by' => '/app/beneficiaries, /merchant/payouts/beneficiaries']);

$ep('workspace.datasets.list', 'GET', '/workspace/datasets/{name}', 'Generic list for any workspace table that has no dedicated endpoint; rows use the column keys in core/data/datasets.php.', ['req' => 'name, ' . $L, 'res' => 'data[] (rows keyed by column), meta{page, per_page, total}', 'page' => $L, 'module' => 'Configuration', 'used_by' => 'every workspace table page']);
$ep('workspace.metrics', 'GET', '/workspace/metrics/{ws}', 'Figures and chart series for a workspace page, scoped to the caller.', ['req' => 'ws, page (path)', 'res' => 'kpis{key: value}, charts{key: {labels[], datasets[{label, data[]}]}} (keys are slugs of the labels shown)', 'module' => 'Configuration', 'used_by' => 'every workspace overview and figure tile']);
$ep('workspace.datasets.show', 'GET', '/workspace/datasets/{name}/{id}', 'One record of a workspace table, with every column in core/data/datasets.php.', ['req' => 'name, id (path)', 'res' => 'record keyed by column', 'errors' => '401, 403, 404, 500', 'module' => 'Configuration', 'used_by' => 'every workspace record detail page']);
// Webhooks sent by NESVRA
foreach (['order.completed', 'order.failed', 'order.pending', 'payout.paid', 'settlement.created', 'esim.activated', 'batch.completed'] as $ev) {
    $E['event.' . $ev] = ['method' => 'EVENT', 'path' => 'POST to subscriber URL', 'purpose' => 'Webhook event ' . $ev . ', signed with HMAC-SHA256 in X-Nesvra-Signature with timestamp.', 'auth' => 'signature', 'perm' => '', 'req' => '', 'res' => '{id, type, created_at, data}', 'errors' => 'Retries with backoff for non-2xx', 'page' => '', 'upload' => false, 'module' => 'Webhooks', 'idempotent' => true, 'used_by' => 'merchant and developer endpoints', 'phase' => 2];
}
return $E;
