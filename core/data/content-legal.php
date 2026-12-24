<?php
/**
 * Legal and policy documents. DRAFTS FOR LEGAL REVIEW. They describe intended practice in plain language,
 * do not name a legal entity, address or governing law, and must be reviewed by qualified counsel in each market.
 * Each: title, summary, sections [heading => html]
 */
$L = [];
$doc = function (string $slug, string $title, string $summary, array $sections) use (&$L) { $L[$slug] = compact('slug', 'title', 'summary', 'sections'); };

$doc('terms', 'Terms and Conditions', 'The rules for using NESVRA and buying products on the platform.', [
 'Who we are' => '<p>These terms govern your use of the NESVRA website, apps and services. The legal entity that operates NESVRA in your country, its registered address and contact details will be stated here before launch.</p>',
 'Your account' => '<p>You must give accurate information, keep your password and one-time codes private and tell us straight away if you think someone else has used your account. You must be 18 or older to hold an account with money features.</p>',
 'Buying products' => '<p>Before you pay we show the product, the price, any fees, the delivery method and any country or region restriction. A contract is formed when we confirm your order. Prices can change until payment is confirmed.</p>',
 'Delivery' => '<p>Digital products are delivered electronically. Delivery times are estimates. Our <a href="/legal/digital-delivery">Digital Product Delivery Policy</a> explains what happens if delivery is delayed or fails.</p>',
 'Refunds' => '<p>Refunds are covered by our <a href="/legal/refunds">Refund Policy</a>. Nothing in these terms limits rights you have under consumer law in your country.</p>',
 'Acceptable use' => '<p>You must follow our <a href="/legal/acceptable-use">Acceptable Use Policy</a>. We may suspend accounts used for fraud or abuse.</p>',
 'Regulated services' => '<p>Wallets, transfers, withdrawals and cards are only offered where we or our partners hold the required licences. Separate terms apply when they are available.</p>',
 'Liability' => '<p>We are responsible for providing the services with reasonable care and skill. Limits on our liability will be set out here after legal review and will not exclude liability that cannot be excluded by law.</p>',
 'Changes and contact' => '<p>We will tell you about important changes in advance. You can contact us through the <a href="/support">support page</a>.</p>']);
$doc('privacy', 'Privacy Policy', 'What personal data we collect, why, and the choices you have.', [
 'Data we collect' => '<p>Account details (name, email, phone), order and payment records, recipient details you enter, device and sign-in information, support conversations, and identity documents where verification is required.</p>',
 'Why we use it' => '<p>To provide and secure your account, process orders, prevent fraud, meet legal obligations, provide support and, only with your consent, send marketing.</p>',
 'Sharing' => '<p>We share data with suppliers and payment providers only as needed to fulfil your order, with identity verification providers when you verify, and with authorities when the law requires it. We do not sell your personal data.</p>',
 'International transfers' => '<p>Because NESVRA works across countries, data may be processed outside your country with appropriate safeguards.</p>',
 'Retention' => '<p>We keep data only as long as needed. Financial records are kept for the period required by law.</p>',
 'Your rights' => '<p>Depending on where you live, you can ask to access, correct, export or delete your data, object to some uses and withdraw consent. Use the Privacy and consent page in your account or contact support.</p>',
 'Assistant conversations' => '<p>Conversations with Rihana are used to answer you and improve service. Do not share passwords, PINs or card numbers in chat.</p>']);
$doc('cookies', 'Cookie Policy', 'How cookies and similar storage are used on NESVRA.', [
 'Necessary' => '<p>Remember your country, language and currency, keep your cart and keep you signed in securely. These cannot be switched off.</p>',
 'Analytics' => '<p>Help us understand how the site is used. Only with your consent, and you can withdraw it at any time.</p>',
 'Marketing' => '<p>Measure campaigns and show relevant offers. Only with your consent, and you can withdraw it at any time.</p>',
 'Your choices' => '<p>Change your choices on the <a href="/cookie-settings">cookie preferences</a> page at any time.</p>']);
$doc('refunds', 'Refund Policy', 'When you can get your money back.', [
 'Not delivered' => '<p>If a product is not delivered and cannot be delivered, we refund you to the original payment method or, where available and with your agreement, to your wallet.</p>',
 'Faulty codes' => '<p>If a code does not work and has not been redeemed, contact us with the order reference. We check with the supplier and replace or refund.</p>',
 'Delivered products' => '<p>Delivered digital codes, recharges sent to the number you entered, and activated eSIMs usually cannot be refunded, because they can be used immediately.</p>',
 'Travel' => '<p>Flight and hotel refunds follow the fare or room conditions shown before booking. See the <a href="/legal/travel">travel terms</a>.</p>',
 'How long it takes' => '<p>We aim to start eligible refunds quickly once a failure is confirmed. How long the money takes to reach you depends on the payment method.</p>']);
$doc('digital-delivery', 'Digital Product Delivery Policy', 'How codes, keys and recharges are delivered.', [
 'Delivery methods' => '<p>Codes and keys appear in your account and in a delivery email. Recharges are sent to the network. eSIMs are delivered as a QR code and activation details.</p>',
 'Delivery times' => '<p>Most deliveries complete within minutes of payment confirmation. Some can take longer due to supplier checks or manual fulfilment.</p>',
 'Pending and unknown results' => '<p>If a supplier does not confirm in time, your order shows as pending while we check. We do not retry until we know the result, to avoid duplicate delivery or charges.</p>',
 'Keeping codes safe' => '<p>Treat codes like cash. We mask codes in lists and show them only when you choose to reveal them.</p>']);
$doc('acceptable-use', 'Acceptable Use Policy', 'What you may and may not do on NESVRA.', [
 'Not allowed' => '<ul><li>Fraud, money laundering or financing illegal activity.</li><li>Using stolen payment details or accounts.</li><li>Reselling without an agent, merchant or partner agreement.</li><li>Attempting to bypass security, limits or region restrictions.</li><li>Automated scraping or abuse of the API outside its terms.</li></ul>',
 'Our response' => '<p>We may block transactions, suspend accounts and report to authorities where required.</p>']);
$doc('payments', 'Payment Terms', 'How payments, currencies and fees work.', ['Currencies' => '<p>Prices may be displayed in your chosen currency using an indicative rate. The final amount is confirmed at payment.</p>', 'Fees' => '<p>Any service fee is shown before you pay.</p>', 'Failed payments' => '<p>If a payment fails, no order is created. If you are charged but the order is not created, we refund the payment.</p>']);
$doc('wallet', 'Wallet Terms', 'Terms for wallet services where they are available.', ['Availability' => '<p>Wallet services are only offered in countries where NESVRA or its partner holds the required licence. Availability for your account is shown in your wallet.</p>', 'Balances' => '<p>Available, pending and reserved balances are shown separately. Only available balance can be spent or withdrawn.</p>', 'Limits and verification' => '<p>Limits depend on your verification level and country.</p>']);
$doc('agent-terms', 'Agent Terms', 'Terms for the NESVRA agent programme.', ['Approval' => '<p>Agents must be verified and approved.</p>', 'Float' => '<p>Sales are made from a pre-funded float. You are responsible for your staff and devices.</p>', 'Commission' => '<p>Commission is calculated on confirmed sales using the rules shown in your workspace. Reversed sales reverse the commission.</p>', 'Conduct' => '<p>You must show customers the correct price and never ask for their passwords or PINs.</p>']);
$doc('merchant-terms', 'Merchant Terms', 'Terms for merchants buying and reselling NESVRA products.', ['Pricing' => '<p>Merchant prices are confirmed in your workspace.</p>', 'API use' => '<p>Keep API keys secret, use idempotency keys for orders and verify webhook signatures.</p>', 'Settlement' => '<p>Settlement schedules and fees are set out in your merchant agreement.</p>']);
$doc('corporate-terms', 'Corporate Terms', 'Terms for corporate accounts.', ['Accounts' => '<p>The organisation is responsible for staff it invites and the approval rules it sets.</p>', 'Invoicing' => '<p>Invoices are issued according to your agreement.</p>', 'Recipient data' => '<p>You must have a lawful basis to share recipient details with us.</p>']);
$doc('api-terms', 'API Terms', 'Terms for developers using the NESVRA API.', ['Access' => '<p>Sandbox access is for testing only. Production access requires approval.</p>', 'Security' => '<p>Never expose secret keys in client-side code. Rotate keys if you suspect exposure.</p>', 'Limits' => '<p>Rate limits apply. Abusive traffic may be blocked.</p>']);
$doc('travel', 'Travel Booking Terms', 'Terms for flight and hotel bookings.', ['Prices and availability' => '<p>Travel prices and availability come from suppliers and can change until the booking is confirmed by the supplier.</p>', 'Confirmation' => '<p>A booking is only confirmed when you receive a booking reference from the supplier.</p>', 'Changes and refunds' => '<p>Follow the fare or room conditions shown before booking.</p>', 'Confirmation' => '<p>A booking is confirmed only when the airline or property issues its own reference and we send your e-ticket or voucher. Until then nothing is charged.</p>']);
$doc('esim', 'eSIM Terms', 'Terms for eSIM data plans.', ['Compatibility' => '<p>You are responsible for checking that your device supports eSIM and is unlocked.</p>', 'Validity' => '<p>Validity periods and start rules are shown on each plan.</p>', 'Refunds' => '<p>Installed or activated eSIMs usually cannot be refunded.</p>']);
$doc('complaints', 'Complaints Procedure', 'How to raise a complaint and what happens next.', ['How to complain' => '<p>Use the <a href="/app/feedback">feedback and complaints form</a> or <a href="/support/new">contact support</a>. Include your order reference.</p>', 'What happens next' => '<p>We acknowledge your complaint, investigate and reply with our decision and reasons.</p>', 'If you are not satisfied' => '<p>Details of any independent dispute resolution available in your country will be listed here after legal review.</p>']);
return $L;
