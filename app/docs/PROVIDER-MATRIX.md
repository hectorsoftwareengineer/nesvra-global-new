# Provider matrix

Candidates named in the supplied Page Architecture document (section 18). **No provider is contracted, credentialed or connected.** Do not treat any name below as a partner.

| Service family | Role | Candidates | Status | Unresolved dependency |
|---|---|---|---|---|
| Airtime and data | International and local recharge, operator lookup, data bundles | Reloadly, DT One, DingConnect, VTpass, Baxi | Candidate, not connected | Commercial agreement, sandbox credentials, operator coverage confirmation per country |
| Gift cards, vouchers and gaming | Gift card and gaming code supply | Reloadly, DT One, Tillo, Tremendous, Giftbit, Runa | Candidate, not connected | Brand approvals per country, pricing, settlement terms |
| eSIM | eSIM plan catalogue, provisioning, usage | eSIM Go, Airalo, DT One, 1GLOBAL, BNESIM | Candidate, not connected | Reseller agreement, coverage data, top-up support |
| Flights | Flight search, pricing, booking and ticketing | Amadeus, Duffel, Travelport, Mystifly | Candidate, not connected | Travel agency accreditation or supplier programme approval |
| Hotels | Accommodation search and booking | Hotelbeds, Expedia Rapid, WebBeds | Candidate, not connected | Supplier approval, payment model (merchant or agency) |
| Payments | Card, bank, mobile money and USSD collection | Stripe, Adyen, Checkout.com, Flutterwave, Paystack, Interswitch, Monnify | Candidate, not connected | Merchant onboarding per market, risk review, settlement accounts |
| Collections and payouts | Bank payouts, settlements | Eligible payment partners and approved banking partners | Candidate, not connected | Licensing and banking relationships |
| Virtual card issuing | Card issuing and processing | Stripe Issuing, Marqeta, Lithic, Enfuce, Paymentology, Adyen Issuing | Candidate, not connected | Programme manager approval, BIN sponsor, licensing |
| SMS and OTP | One-time codes and alerts | Twilio, Vonage, Infobip, Termii | Candidate, not connected | Sender ID registration per country |
| KYC | Identity and business verification | Sumsub, Veriff, Smile ID, Dojah | Candidate, not connected | Data processing agreement, coverage of ID types |
| Fraud and risk | Device, behaviour and transaction risk | SEON, Sift, Fingerprint | Candidate, not connected | Data processing agreement |
| Email | Transactional and marketing email | Amazon SES, Resend, Postmark, SendGrid | Candidate, not connected | Domain verification (SPF, DKIM, DMARC) |
| Push | Mobile and web push | Firebase Cloud Messaging, OneSignal | Candidate, not connected | App registration |
| FX rates | Exchange rate source | Open Exchange Rates, CurrencyLayer, ExchangeRate API | Candidate, not connected | Commercial plan, rate refresh policy |
| AI | Rihana language model | OpenAI, Anthropic, Google Gemini | Candidate, not connected | API agreement, data handling review, safety evaluation |
| Maps | Agent locator, address search | Google Maps, Mapbox | Candidate, not connected | API key and billing |
| Storage and CDN | Media, documents, CDN | Amazon S3, Cloudflare R2, Cloudflare, AWS CloudFront | Candidate, not connected | Account and encryption configuration |
| Analytics and monitoring | Product analytics, error tracking | Google Analytics, Matomo, PostHog, Sentry, Bugsnag | Candidate, not connected | Consent model, data residency |
| Support | Ticketing and help desk | Freshdesk, Zendesk, Internal Rihana and human support | Candidate, not connected | Decision on build or buy |
| Accounting | General ledger export | Xero, QuickBooks | Candidate, not connected | Chart of accounts mapping |
| Search | Catalogue and content search | Meilisearch, Elasticsearch | Candidate, not connected | Hosting decision |

## Adapter contract (Phase 2)

Each provider is wrapped by an adapter implementing: `capabilities()`, `quote()`, `submit(idempotencyKey)`, `status(reference)`, `cancel()` where supported, `balance()` where supported, `parseWebhook(signedPayload)`. Routing chooses primary, secondary and standby per service and market. Timeouts produce an *unknown* state that must be resolved by `status()` before any failover; this prevents double fulfilment. Credentials live in a server-side secrets store with sandbox and production kept separate.
