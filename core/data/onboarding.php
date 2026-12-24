<?php
/**
 * Onboarding journeys. Each step: [route, title, intro, fields]
 * fields: [name, label, type, options]
 */
$countryOpts = country_options();
$langOpts = [];
foreach (cfg('locale.languages') as $c => $l) $langOpts[$c] = $l['native'];
$curOpts = array_combine(array_keys($GLOBALS['NV_DATA']['currencies']), array_keys($GLOBALS['NV_DATA']['currencies']));
$doc = fn($label) => ['doc', $label, 'file', ['hint' => 'PDF, JPG or PNG up to 10 MB. Files are sent over an encrypted connection to our verification partner.']];

return [
  'customer' => ['name' => 'Customer setup', 'icon' => 'user-smile-line', 'done' => '/app', 'steps' => [
    ['/onboarding/customer/profile', 'Personal details', 'Tell us your name as it appears on your ID. We use it on receipts and, if needed, for verification.', [
      ['first_name', 'First name', 'text', ['required' => true, 'autocomplete' => 'given-name']], ['last_name', 'Last name', 'text', ['required' => true, 'autocomplete' => 'family-name']],
      ['dob', 'Date of birth', 'date', ['required' => true, 'hint' => 'You must be 18 or older to hold a wallet.']], ['occupation', 'Occupation (optional)', 'text', []]]],
    ['/onboarding/customer/locale', 'Country and language', 'Choose where you live and how you want prices and dates shown.', [
      ['country', 'Country of residence', 'select', ['required' => true, 'options' => $countryOpts]], ['language', 'Language', 'select', ['options' => $langOpts]], ['currency', 'Display currency', 'select', ['options' => $curOpts]]]],
    ['/onboarding/customer/verify', 'Verify your contact details', 'Confirm your email and phone with one-time codes. We use them for sign-in alerts and account recovery.', [
      ['email', 'Email address', 'email', ['required' => true, 'autocomplete' => 'email']], ['phone', 'Mobile number', 'tel', ['required' => true, 'pattern' => '\+?[0-9 ]{8,16}', 'data-msg-pattern' => 'Use 8 to 16 digits, with an optional + at the start.', 'autocomplete' => 'tel']],
      ['code', 'Code from your phone', 'text', ['required' => true, 'pattern' => '[0-9]{6}', 'data-msg-pattern' => 'Enter the 6 digit code.', 'inputmode' => 'numeric']]]],
    ['/onboarding/customer/identity', 'Identity check', 'Some services, like wallets and higher limits, need an identity check. You can skip this and do it later.', [
      ['id_type', 'Document type', 'select', ['options' => ['' => 'Choose document', 'passport' => 'Passport', 'national_id' => 'National ID card', 'driving' => 'Driving licence']]], $doc('Front of document'), ['selfie', 'Selfie', 'file', ['hint' => 'A clear photo of your face. Not uploaded in this preview.']]]],
    ['/onboarding/customer/security', 'Secure your account', 'Choose a password and add a second step to protect your account.', [
      ['password', 'Password', 'password', ['required' => true, 'password_rules' => true, 'autocomplete' => 'new-password', 'hint' => '10 or more characters with upper and lower case letters and a number.']],
      ['password2', 'Confirm password', 'password', ['required' => true, 'autocomplete' => 'new-password']], ['twofa', 'Two-step method', 'select', ['options' => ['app' => 'Authenticator app (recommended)', 'sms' => 'Text message', 'passkey' => 'Passkey on this device']]]]],
    ['/onboarding/customer/preferences', 'Preferences and consent', 'Choose what we can send you. You can change this any time.', [
      ['news', 'Send me product news and offers by email', 'checkbox', []], ['sms', 'Send me offers by text message', 'checkbox', []], ['terms', 'I agree to the Terms and Conditions and have read the Privacy Policy', 'checkbox', ['required' => true]]]],
    ['/onboarding/customer/complete', 'All set', 'Your setup is complete. Here is what you can do next.', []],
  ]],
  'agent' => ['name' => 'Agent application', 'icon' => 'user-star-line', 'done' => '/agent', 'steps' => [
    ['/onboarding/agent/application', 'Start your application', 'Agents sell NESVRA products to customers and earn commission. Tell us how you plan to sell.', [
      ['agent_type', 'I am applying as', 'select', ['required' => true, 'options' => ['' => 'Choose one', 'individual' => 'An individual agent', 'business' => 'A registered business']]], ['country', 'Country', 'select', ['required' => true, 'options' => $countryOpts]],
      ['channel', 'Where will you sell?', 'select', ['options' => ['shop' => 'From a shop or kiosk', 'mobile' => 'On the move', 'online' => 'Online', 'mixed' => 'A mix']]], ['volume', 'Expected monthly sales (USD)', 'number', ['min' => 0, 'step' => 50]]]],
    ['/onboarding/agent/profile', 'Personal or business details', 'Who is responsible for this agent account.', [
      ['name', 'Full name or business name', 'text', ['required' => true]], ['email', 'Email', 'email', ['required' => true]], ['phone', 'Phone', 'tel', ['required' => true]], ['address', 'Address', 'textarea', ['required' => true, 'full' => true]]]],
    ['/onboarding/agent/verification', 'Identity and address checks', 'Upload documents so we can confirm who you are.', [$doc('Government ID'), $doc('Proof of address (dated within 3 months)')]],
    ['/onboarding/agent/business', 'Business information', 'Only needed if you are applying as a business.', [['reg_no', 'Registration number', 'text', []], ['tax_id', 'Tax ID', 'text', []], $doc('Certificate of registration')]],
    ['/onboarding/agent/review', 'Review and submit', 'Check your answers. Submitting starts a review by our partner team.', [['accept', 'I agree to the Agent Terms and confirm the information is accurate', 'checkbox', ['required' => true]]]],
    ['/onboarding/agent/status', 'Application status', 'Track where your application is.', []],
    ['/onboarding/agent/activation', 'Agent activation', 'Once approved, set up your float and staff to start selling.', []],
  ]],
  'merchant' => ['name' => 'Merchant application', 'icon' => 'store-2-line', 'done' => '/merchant', 'steps' => [
    ['/onboarding/merchant/application', 'Merchant application', 'Merchants buy NESVRA products at merchant prices and sell them through their own channels.', [
      ['business_name', 'Registered business name', 'text', ['required' => true]], ['country', 'Country of registration', 'select', ['required' => true, 'options' => $countryOpts]],
      ['website', 'Website or app link', 'url', ['placeholder' => 'https://']], ['use', 'How will you use NESVRA?', 'select', ['options' => ['portal' => 'Buy in the portal', 'api' => 'Integrate the API', 'both' => 'Both']]]]],
    ['/onboarding/merchant/business', 'Business profile', 'Legal and trading details.', [['trading_name', 'Trading name', 'text', []], ['reg_no', 'Registration number', 'text', ['required' => true]], ['industry', 'Industry', 'select', ['options' => ['retail' => 'Retail', 'ecommerce' => 'Ecommerce', 'telecom' => 'Telecom reseller', 'travel' => 'Travel', 'gaming' => 'Gaming', 'other' => 'Other']]], ['address', 'Registered address', 'textarea', ['required' => true, 'full' => true]]]],
    ['/onboarding/merchant/owners', 'Owners and representatives', 'Everyone who owns 25 percent or more, and the person applying.', [['owner_name', 'Owner full name', 'text', ['required' => true]], ['ownership', 'Ownership percentage', 'number', ['min' => 0, 'max' => 100, 'required' => true]], ['role', 'Role', 'text', []]]],
    ['/onboarding/merchant/verification', 'Business verification', 'Upload company documents.', [$doc('Certificate of incorporation'), $doc('Proof of business address'), $doc('Director ID')]],
    ['/onboarding/merchant/settlement', 'Settlement and payouts', 'Where we send your settlements, where this is permitted in your country.', [['bank', 'Bank name', 'text', []], ['account_last4', 'Account number', 'text', ['pattern' => '[0-9]{6,18}', 'data-msg-pattern' => 'Use 6 to 18 digits.', 'hint' => 'Only the last 4 digits are shown after saving.']], ['currency', 'Settlement currency', 'select', ['options' => $curOpts]]]],
    ['/onboarding/merchant/team', 'Staff and access', 'Invite the people who will use the portal. You can add more later.', [['invite1', 'Email of a team member', 'email', []], ['role1', 'Their role', 'select', ['options' => ['admin' => 'Administrator', 'finance' => 'Finance', 'developer' => 'Developer', 'support' => 'Support']]]]],
    ['/onboarding/merchant/status', 'Review and approval status', 'Track your merchant review.', []],
  ]],
  'corporate' => ['name' => 'Corporate account', 'icon' => 'building-2-line', 'done' => '/corporate', 'steps' => [
    ['/onboarding/corporate/application', 'Corporate application', 'For organisations that buy in bulk, reward staff or distribute digital products.', [['org', 'Organisation name', 'text', ['required' => true]], ['country', 'Country', 'select', ['required' => true, 'options' => $countryOpts]], ['size', 'Number of employees', 'select', ['options' => ['1-50' => '1 to 50', '51-250' => '51 to 250', '251-1000' => '251 to 1,000', '1000+' => 'More than 1,000']]], ['contact', 'Your work email', 'email', ['required' => true]]]],
    ['/onboarding/corporate/profile', 'Organisation profile', 'Details shown on invoices.', [['legal', 'Legal name', 'text', ['required' => true]], ['address', 'Billing address', 'textarea', ['required' => true, 'full' => true]], ['tax', 'Tax ID', 'text', []]]],
    ['/onboarding/corporate/verification', 'Registration and ownership', 'Documents that confirm your organisation.', [$doc('Certificate of incorporation'), $doc('Authorised signatory ID')]],
    ['/onboarding/corporate/departments', 'Departments and cost centres', 'Add the teams that will buy. You can add more later.', [['dept1', 'Department name', 'text', ['required' => true]], ['cc1', 'Cost centre code', 'text', []], ['budget1', 'Monthly budget (USD)', 'number', ['min' => 0]]]],
    ['/onboarding/corporate/approvals', 'Approvers and spending rules', 'Decide who approves purchases and above which amount.', [['approver', 'Approver email', 'email', ['required' => true]], ['threshold', 'Approval needed above (USD)', 'number', ['min' => 0, 'value' => '500']], ['dual', 'Require two approvers above 5,000 USD', 'checkbox', []]]],
    ['/onboarding/corporate/status', 'Review and activation', 'Track your corporate account review.', []],
  ]],
  'developer' => ['name' => 'Developer access', 'icon' => 'code-s-slash-line', 'done' => '/developer', 'steps' => [
    ['/onboarding/developer', 'Developer registration', 'Create a developer account to explore the API in the sandbox.', [['name', 'Your name', 'text', ['required' => true]], ['email', 'Work email', 'email', ['required' => true]], ['company', 'Company', 'text', []]]],
    ['/onboarding/developer/project', 'Organisation and project', 'Tell us what you are building.', [['project', 'Project name', 'text', ['required' => true]], ['desc', 'What will it do?', 'textarea', ['required' => true, 'full' => true]], ['products', 'Products you need', 'select', ['options' => ['all' => 'All available', 'giftcards' => 'Gift cards', 'airtime' => 'Airtime and data', 'esim' => 'eSIM']]]]],
    ['/onboarding/developer/terms', 'Terms and permitted use', 'Read and accept the API terms.', [['accept', 'I accept the API Terms and the Acceptable Use Policy', 'checkbox', ['required' => true]]]],
    ['/onboarding/developer/sandbox', 'Sandbox access request', 'Request sandbox credentials. Keys are shown once in the developer workspace.', [['ips', 'Server IP addresses (optional)', 'textarea', ['full' => true, 'hint' => 'One per line. Used for the IP allowlist.']]]],
    ['/onboarding/developer/status', 'Approval status', 'Track your access request.', []],
  ]],
];
