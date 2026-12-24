<?php
/**
 * Extended Help Centre and guide content. Blocks here are appended to the matching entries in
 * content-pages.php by page_blocks(), so each help topic and guide is a complete article.
 * Policy-related statements must stay consistent with the legal pages and are subject to legal review.
 */
return [
'help' => [
  'payments' => [
    ['h' => 'Which payment methods can I use?', 'p' => ['The methods shown at checkout depend on your country and the products in your cart. Cards are available in most markets; bank transfer, mobile money and USSD appear where they are supported locally. If a method is not shown, it is not available for that order.']],
    ['h' => 'Why is the amount slightly different from the price I saw?', 'p' => ['Prices on product pages are converted from the catalogue price at an indicative rate so you can compare quickly. The payment step shows the exact amount in your payment currency before you confirm, and that is the amount you are charged. Your bank may add its own foreign transaction fee, which NESVRA does not control.']],
    ['h' => 'My payment failed', 'ol' => ['Check that your card or account has enough funds and is enabled for online or international payments.', 'Try again once. Repeated attempts can trigger your bank\'s fraud checks.', 'Choose another payment method if it fails again.', 'If money left your account but the order shows <strong>Payment not completed</strong>, it is usually a temporary authorisation that your bank releases automatically, often within a few days. Contact support with the order reference if it does not.']],
    ['h' => 'Is it safe to pay?', 'p' => ['Card details are entered on the payment provider\'s secure page and are never stored by NESVRA. An order is marked as paid only when the payment provider confirms it, never from your browser.']],
  ],
  'wallet' => [
    ['h' => 'What the wallet does', 'ul' => ['Holds balances in one or more currencies.', 'Lets you pay at checkout without entering card details each time.', 'Keeps every deposit, purchase, refund and withdrawal in one statement.']],
    ['h' => 'Who can use it', 'p' => ['Wallet services are regulated. They are offered only in countries where NESVRA or a licensed partner is authorised, and only after you verify your identity. If the wallet is not available where you live, you can still buy everything on NESVRA with the other payment methods.']],
    ['h' => 'Balances explained', 'ul' => ['<strong>Available</strong>: you can spend or withdraw it.', '<strong>Pending</strong>: waiting for a deposit or refund to be confirmed.', '<strong>Reserved</strong>: set aside for an order that is still being delivered.']],
    ['h' => 'Security', 'p' => ['Withdrawals, transfers and new beneficiaries always need a verification code, even on a trusted device. Turn on <a href="/app/security/two-factor">2-step verification</a> before using the wallet.']],
  ],
  'account' => [
    ['h' => 'I cannot sign in', 'ol' => ['Check that you are using the email address you registered with.', 'Use <a href="/forgot-password">Forgot password</a> to choose a new password. The reset link is time-limited and works once.', 'If you are asked for a code and cannot access your authenticator app, use one of your recovery codes.', 'Still stuck? <a href="/support/new">Contact support</a> from the email address on your account.']],
    ['h' => 'I lost my phone with my authenticator app', 'p' => ['Sign in with a recovery code, then set up 2-step verification again on your new phone and generate new recovery codes. If you have no recovery codes, contact support: we verify your identity before removing 2-step verification, so allow time for this check.']],
    ['h' => 'Changing your email, phone or password', 'p' => ['Go to Security in your account. These changes need a verification code and send an alert to your existing email address, so you can act quickly if you did not make the change.']],
    ['h' => 'Closing your account', 'p' => ['You can request closure from your account settings. Undelivered orders must be completed or refunded and any wallet balance withdrawn first. We keep records that the law requires us to keep.']],
  ],
  'refunds' => [
    ['h' => 'When you get a refund', 'ul' => ['The order failed after payment and nothing was delivered.', 'A recharge or bill payment was rejected by the operator or biller.', 'A delivered code was invalid when issued, confirmed by the supplier.']],
    ['h' => 'When a refund is not possible', 'ul' => ['A code was delivered and revealed, because it can be used straight away.', 'A recharge was sent to a valid number you entered by mistake.', 'A travel fare or room rate was non-refundable under the conditions shown before booking.']],
    ['h' => 'How long refunds take', 'p' => ['Automatic refunds for failed orders are started straight away. How long a card refund takes to appear depends on your bank and can be several business days; wallet refunds appear as soon as the refund is confirmed.']],
    ['h' => 'How to ask for a refund', 'ol' => ['Open the order in your account.', 'Choose <strong>Get help</strong> and describe the problem.', 'Attach a screenshot of any error from the brand or operator.', 'We reply by email and in your support tickets.']],
  ],
  'delivery' => [
    ['h' => 'Where to find your codes', 'p' => ['Codes, PINs and licence keys appear in <strong>Digital delivery and codes</strong> in your account and are emailed to the address used at checkout. Codes are masked until you choose to reveal them.']],
    ['h' => 'How long delivery takes', 'p' => ['Most products are delivered within minutes of payment confirmation. Some brands or high-value orders go through an extra check, which can take up to a few hours. The product page shows the expected time.']],
    ['h' => 'My code has not arrived', 'ol' => ['Check that the order status is <strong>Completed</strong>. If it is still <strong>Pending</strong>, delivery is in progress.', 'Check your spam and promotions folders.', 'Make sure the email address on the order is correct.', 'Contact support from the order page if the order is complete but you cannot see the code.']],
    ['h' => 'A code does not work', 'p' => ['Check that you are redeeming it in the right region and on the brand\'s official site or app. If it still fails, contact support with a screenshot of the error; we investigate with the supplier.']],
  ],
  'recharge-recipient' => [
    ['h' => 'Getting the number right', 'ul' => ['Select the country first, then enter the number without the leading zero.', 'Do not include the country code twice.', 'Check the network we suggest: numbers can move between networks.', 'Save numbers you top up often so you do not have to type them again.']],
    ['h' => 'What the recipient receives', 'p' => ['The recipient gets airtime or a data bundle from their network in their local currency. The amount they receive is shown before you pay. Operators may send them a confirmation message.']],
    ['h' => 'Wrong number', 'p' => ['A recharge sent to a valid number cannot usually be reversed by the operator, so always double-check before paying. If the number was invalid, the recharge fails and you are refunded.']],
  ],
  'recharge-status' => [
    ['h' => 'Status meanings', 'ul' => ['<strong>Pending</strong>: sent to the operator, waiting for confirmation.', '<strong>Completed</strong>: the operator confirmed the recharge.', '<strong>Failed</strong>: the operator rejected it; you are refunded automatically.', '<strong>Unknown</strong>: the operator did not answer in time. We check the final result before doing anything else, so you are never charged twice.']],
    ['h' => 'How long to wait', 'p' => ['Most recharges complete within a minute. If a recharge stays pending for much longer than the time shown on the order, contact support with the order reference.']],
  ],
],
'esim' => [
  'how-it-works' => [
    ['h' => 'Why travellers use an eSIM', 'ul' => ['No shop to find and no physical SIM to swap at the airport.', 'Your normal number stays in the phone, so you can still receive calls and messages where your plan allows.', 'You see the data allowance, validity and networks before you buy.', 'One account keeps every plan, QR code and usage in one place.']],
    ['h' => 'What an eSIM plan includes', 'p' => ['Most travel plans are data only: they give you mobile internet for messaging, maps and calls over apps, but no local phone number. Each plan page states the data allowance, how many days it lasts, the countries covered and whether it can be topped up.']],
    ['h' => 'When the validity period starts', 'p' => ['Depending on the plan, validity starts when the eSIM first connects to a supported network or when it is installed. The plan page tells you which. Installing early on Wi-Fi is safe for plans that start on first connection.']],
  ],
  'installation' => [
    ['h' => 'Install in four steps', 'ol' => ['Open <strong>My eSIMs</strong> in your account and choose the plan.', 'On iPhone open Settings &rsaquo; Mobile Service &rsaquo; Add eSIM; on Android open Settings &rsaquo; Network &amp; internet &rsaquo; SIMs &rsaquo; Add eSIM. Menu names vary by model.', 'Scan the QR code, or enter the SM-DP+ address and activation code manually.', 'Give the line a clear label such as "Travel" and leave it switched off until you arrive if your plan starts on installation.']],
    ['h' => 'If the QR code will not scan', 'ul' => ['Increase the screen brightness of the device showing the code.', 'Use manual entry with the details shown under the QR code.', 'Check that the phone is connected to Wi-Fi and not a captive portal.']],
    ['note' => 'Most eSIM QR codes can be installed only once. Do not delete the eSIM from your phone unless you are sure you no longer need it.'],
  ],
  'activation' => [
    ['h' => 'Check these settings first', 'ul' => ['The eSIM line is switched on.', 'Mobile data is set to use the eSIM line.', 'Data roaming is on for the eSIM line. This is normal for travel eSIMs and does not use your home plan.', 'Data roaming is off for your home SIM if you want to avoid charges from your home operator.']],
    ['h' => 'Still no connection?', 'ol' => ['Switch airplane mode on and off.', 'Choose a network manually from the list on the plan page.', 'Check the APN shown on the plan page if your phone asks for one.', 'Contact support from the plan page with a screenshot of your mobile network settings.']],
  ],
  'top-up' => [
    ['h' => 'How a top-up works', 'ol' => ['Open the eSIM in your account.', 'Choose <strong>Add data</strong> if the plan supports top-ups.', 'Pick a package and pay. The extra data is added to the same eSIM, so you do not install anything new.']],
    ['h' => 'Keeping an eye on usage', 'p' => ['Your account shows the latest usage reported by the network partner. Usage reports can lag behind real use by a short time, so top up before you run out if you depend on the connection.']],
  ],
  'coverage' => [
    ['h' => 'Reading the coverage list', 'ul' => ['<strong>Networks</strong>: the local partner networks the plan can use.', '<strong>Speed</strong>: 4G or 5G where the partner offers it; speeds are not guaranteed.', '<strong>Regional plans</strong>: one eSIM across several countries, listed on the plan page.']],
    ['h' => 'Before a trip', 'p' => ['Check every country on your route, including transit countries. If a country is not listed, the plan will not work there.']],
  ],
],
'guides' => [
  'refunds' => [
    ['h' => 'Payment problems', 'p' => ['If you were charged but the order shows <strong>Payment not completed</strong>, the charge is usually a temporary authorisation that your bank releases automatically. Contact support with the order reference if it has not been released after a few business days.']],
    ['h' => 'Partial deliveries', 'p' => ['If only part of a multi-item order is delivered, you are refunded for the items that could not be delivered.']],
    ['h' => 'Full policy', 'p' => ['The <a href="/legal/refunds">refund policy</a> sets out every case in detail.']],
  ],
  'bills-help' => [
    ['h' => 'Tokens and receipts', 'p' => ['Prepaid electricity returns a token you enter on your meter. Other bills return a confirmation from the biller. Both are saved in your account and emailed to you.']],
    ['h' => 'If the token does not load', 'ol' => ['Check that you entered the full token on the right meter.', 'Some meters need the token entered in two parts; follow your meter instructions.', 'Contact support with the meter number and token if it still does not load.']],
    ['h' => 'Wrong reference', 'p' => ['We show the account name returned by the biller before you pay. If it is not the name you expect, stop and check the reference. Payments to a valid but wrong account usually cannot be reversed.']],
  ],
  'promo-terms' => [
    ['h' => 'How codes work', 'ul' => ['Enter a code in your cart before checkout.', 'The discount applies to eligible items only and is shown before you pay.', 'Codes cannot be combined unless the offer says so.', 'If an order is refunded, any code used on it may not be reissued.']],
    ['h' => 'Ending or changing offers', 'p' => ['We may end an offer early if it is misused or if a supplier withdraws a product. Orders already paid keep the discount they received.']],
  ],
  'redeem-gift-card' => [
    ['h' => 'Before you redeem', 'ul' => ['Check the region on the card matches the account you are redeeming on.', 'Use the brand\'s official website or app.', 'Never share a code with anyone who contacts you about it.']],
    ['h' => 'If it does not work', 'p' => ['Copy the code exactly, including any PIN. If the brand reports the code as already used or invalid, contact NESVRA support from the order page with a screenshot.']],
  ],
  'gaming-regions' => [
    ['h' => 'Find your account region', 'ul' => ['Console accounts: check the country in your account settings on the console or the platform website.', 'PC stores: check the store country in your account details.', 'Mobile games: the region usually follows your app store country.']],
    ['h' => 'Choosing the right product', 'p' => ['Every gaming product on NESVRA shows its region. Buy the product that matches your account region. A code for the wrong region cannot be changed after it is revealed.']],
  ],
  'activate-digital-product' => [
    ['h' => 'Subscriptions and memberships', 'ol' => ['Sign in to the service with the account you want to upgrade.', 'Open the redeem or activate page.', 'Enter the code; the new period starts immediately or when your current one ends, depending on the service.']],
    ['h' => 'Problems activating', 'p' => ['Make sure the product is for your operating system and region. If activation fails, contact support with the product name, the error message and your order reference.']],
  ],
  'travel-help' => [
    ['h' => 'Before you book', 'ul' => ['Enter names exactly as on each passport.', 'Check baggage allowances and fare conditions.', 'Check passport validity and visa rules for every country on the trip.']],
    ['h' => 'Changes and cancellations', 'p' => ['What you can change depends on the fare or room conditions shown before booking. Request changes from Manage booking; we confirm any fee before anything changes.']],
    ['h' => 'Stay connected', 'p' => ['Add a <a href="/esim">travel eSIM</a> for your destination and install it before you leave.']],
  ],
  'giftcard-delivery' => [
    ['h' => 'Sending to someone else', 'p' => ['Add the recipient\'s email and a message at checkout. They receive an email with the code and redemption steps; you keep a copy in your account.']],
    ['h' => 'Delivery times', 'p' => ['Most gift cards arrive within minutes of payment confirmation. Some high-value orders go through an extra check first.']],
  ],
],
];
