<?php
/**
 * Provider matrix. Candidates named in the supplied NESVRA Page Architecture document (section 18).
 * NONE are contracted or connected. Status values are honest: "Candidate, not connected".
 * [category => ['role' => text, 'candidates' => [...], 'dependency' => text]]
 */
return [
    'Airtime and data' => ['role' => 'International and local recharge, operator lookup, data bundles', 'icon' => 'smartphone-line', 'candidates' => ['Reloadly', 'DT One', 'DingConnect', 'VTpass', 'Baxi'], 'dependency' => 'Commercial agreement, sandbox credentials, operator coverage confirmation per country'],
    'Gift cards, vouchers and gaming' => ['role' => 'Gift card and gaming code supply', 'icon' => 'gift-2-line', 'candidates' => ['Reloadly', 'DT One', 'Tillo', 'Tremendous', 'Giftbit', 'Runa'], 'dependency' => 'Brand approvals per country, pricing, settlement terms'],
    'eSIM' => ['role' => 'eSIM plan catalogue, provisioning, usage', 'icon' => 'sim-card-2-line', 'candidates' => ['eSIM Go', 'Airalo', 'DT One', '1GLOBAL', 'BNESIM'], 'dependency' => 'Reseller agreement, coverage data, top-up support'],
    'Flights' => ['role' => 'Flight search, pricing, booking and ticketing', 'icon' => 'plane-line', 'candidates' => ['Amadeus', 'Duffel', 'Travelport', 'Mystifly'], 'dependency' => 'Travel agency accreditation or supplier programme approval'],
    'Hotels' => ['role' => 'Accommodation search and booking', 'icon' => 'hotel-line', 'candidates' => ['Hotelbeds', 'Expedia Rapid', 'WebBeds'], 'dependency' => 'Supplier approval, payment model (merchant or agency)'],
    'Payments' => ['role' => 'Card, bank, mobile money and USSD collection', 'icon' => 'bank-card-line', 'candidates' => ['Stripe', 'Adyen', 'Checkout.com', 'Flutterwave', 'Paystack', 'Interswitch', 'Monnify'], 'dependency' => 'Merchant onboarding per market, risk review, settlement accounts'],
    'Collections and payouts' => ['role' => 'Bank payouts, settlements', 'icon' => 'bank-line', 'candidates' => ['Eligible payment partners and approved banking partners'], 'dependency' => 'Licensing and banking relationships'],
    'Virtual card issuing' => ['role' => 'Card issuing and processing', 'icon' => 'bank-card-2-line', 'candidates' => ['Stripe Issuing', 'Marqeta', 'Lithic', 'Enfuce', 'Paymentology', 'Adyen Issuing'], 'dependency' => 'Programme manager approval, BIN sponsor, licensing'],
    'SMS and OTP' => ['role' => 'One-time codes and alerts', 'icon' => 'message-2-line', 'candidates' => ['Twilio', 'Vonage', 'Infobip', 'Termii'], 'dependency' => 'Sender ID registration per country'],
    'KYC' => ['role' => 'Identity and business verification', 'icon' => 'shield-user-line', 'candidates' => ['Sumsub', 'Veriff', 'Smile ID', 'Dojah'], 'dependency' => 'Data processing agreement, coverage of ID types'],
    'Fraud and risk' => ['role' => 'Device, behaviour and transaction risk', 'icon' => 'spy-line', 'candidates' => ['SEON', 'Sift', 'Fingerprint'], 'dependency' => 'Data processing agreement'],
    'Email' => ['role' => 'Transactional and marketing email', 'icon' => 'mail-line', 'candidates' => ['Amazon SES', 'Resend', 'Postmark', 'SendGrid'], 'dependency' => 'Domain verification (SPF, DKIM, DMARC)'],
    'Push' => ['role' => 'Mobile and web push', 'icon' => 'notification-3-line', 'candidates' => ['Firebase Cloud Messaging', 'OneSignal'], 'dependency' => 'App registration'],
    'FX rates' => ['role' => 'Exchange rate source', 'icon' => 'exchange-line', 'candidates' => ['Open Exchange Rates', 'CurrencyLayer', 'ExchangeRate API'], 'dependency' => 'Commercial plan, rate refresh policy'],
    'AI' => ['role' => 'Rihana language model', 'icon' => 'robot-2-line', 'candidates' => ['OpenAI', 'Anthropic', 'Google Gemini'], 'dependency' => 'API agreement, data handling review, safety evaluation'],
    'Maps' => ['role' => 'Agent locator, address search', 'icon' => 'map-pin-line', 'candidates' => ['Google Maps', 'Mapbox'], 'dependency' => 'API key and billing'],
    'Storage and CDN' => ['role' => 'Media, documents, CDN', 'icon' => 'cloud-line', 'candidates' => ['Amazon S3', 'Cloudflare R2', 'Cloudflare', 'AWS CloudFront'], 'dependency' => 'Account and encryption configuration'],
    'Analytics and monitoring' => ['role' => 'Product analytics, error tracking', 'icon' => 'bar-chart-box-line', 'candidates' => ['Google Analytics', 'Matomo', 'PostHog', 'Sentry', 'Bugsnag'], 'dependency' => 'Consent model, data residency'],
    'Support' => ['role' => 'Ticketing and help desk', 'icon' => 'customer-service-2-line', 'candidates' => ['Freshdesk', 'Zendesk', 'Internal Rihana and human support'], 'dependency' => 'Decision on build or buy'],
    'Accounting' => ['role' => 'General ledger export', 'icon' => 'book-2-line', 'candidates' => ['Xero', 'QuickBooks'], 'dependency' => 'Chart of accounts mapping'],
    'Search' => ['role' => 'Catalogue and content search', 'icon' => 'search-line', 'candidates' => ['Meilisearch', 'Elasticsearch'], 'dependency' => 'Hosting decision'],
];
