<?php
/** FAQ categories and questions. Answers may contain safe internal links (rewritten at render time). */
return [
  'orders' => ['name' => 'Orders and delivery', 'icon' => 'truck-line', 'q' => [
    ['How long does delivery take?', 'Most digital products arrive within minutes after payment is confirmed. The product page shows the usual delivery time. Manual deliveries can take a little longer.'],
    ['Where do I find my codes?', 'In your account under Orders and in the delivery email. Codes are masked until you choose to reveal them.'],
    ['What does pending mean?', 'We are waiting for the payment provider or supplier to confirm. We never mark an order as delivered until it is confirmed.'],
    ['Can I change the recipient after paying?', 'Usually not once delivery has started. Contact support straight away if you made a mistake.'],
  ]],
  'payments' => ['name' => 'Payments and refunds', 'icon' => 'bank-card-line', 'q' => [
    ['Which payment methods can I use?', 'Cards, bank transfer, mobile money, USSD and wallet balance are planned, depending on your country. Only enabled methods are shown at checkout.'],
    ['Why was I charged a service fee?', 'Recharges and bill payments include a small service fee, always shown before you pay.'],
    ['When can I get a refund?', 'When a product was not delivered or was faulty. Delivered codes and recharges usually cannot be refunded. See the <a href="/legal/refunds">refund policy</a>.'],
    ['I was charged twice. What now?', 'Contact support with both references. Our system is designed to prevent duplicate charges, and duplicates are refunded after checking.'],
  ]],
  'account' => ['name' => 'Account and security', 'icon' => 'shield-user-line', 'q' => [
    ['Do I need to verify my identity?', 'Only for some services and higher limits, such as wallets, depending on your country.'],
    ['How do I turn on 2-step verification?', 'Go to Security centre in your account and choose an authenticator app, text message or passkey.'],
    ['Will NESVRA ever ask for my password or PIN?', 'No. Never share your password, PIN, one-time codes or gift card codes with anyone.'],
  ]],
  'esim' => ['name' => 'eSIM', 'icon' => 'sim-card-2-line', 'q' => [
    ['Does my phone support eSIM?', 'Use the <a href="/esim/compatibility">compatibility checker</a> and check your settings for an "Add eSIM" option.'],
    ['When should I install my eSIM?', 'Before you travel, while connected to Wi-Fi. Turn it on when you arrive.'],
    ['Do I get a phone number?', 'Most travel plans are data only.'],
  ]],
  'recharge' => ['name' => 'Airtime and data', 'icon' => 'smartphone-line', 'q' => [
    ['What if I recharge the wrong number?', 'Airtime sent to a valid number is usually used straight away and cannot be reversed. Always check the number.'],
    ['Why was the network detected wrongly?', 'Numbers can move between networks. Choose the network manually if needed.'],
  ]],
  'business' => ['name' => 'Business accounts', 'icon' => 'briefcase-4-line', 'q' => [
    ['How do I become an agent?', 'Apply on the <a href="/business/agents">agent page</a>. We verify every applicant.'],
    ['Is there an API?', 'Yes, a developer platform is planned. See the <a href="/developers">developer pages</a>.'],
  ]],
];
