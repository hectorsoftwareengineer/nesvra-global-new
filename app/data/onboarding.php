<?php

declare(strict_types=1);

/**
 * Multi-Category Onboarding Journeys (app/data/onboarding.php)
 *
 * Defines step-by-step onboarding for all 6 NESVRA account categories:
 * customer, agent, merchant, corporate, developer, and partner.
 */

if (!function_exists('nv_onboarding_flows')) {
    /**
     * @return array<string, array<string, mixed>>
     */
    function nv_onboarding_flows(): array
    {
        $countries = [
            'NG' => 'Nigeria',
            'GH' => 'Ghana',
            'KE' => 'Kenya',
            'ZA' => 'South Africa',
            'GB' => 'United Kingdom',
            'US' => 'United States',
            'CA' => 'Canada',
            'AE' => 'United Arab Emirates',
            'FR' => 'France',
            'DE' => 'Germany',
        ];
        $languages = [
            'en' => 'English',
            'fr' => 'Français',
            'es' => 'Español',
            'ar' => 'العربية',
        ];
        $currencies = [
            'USD' => 'USD — US Dollar',
            'NGN' => 'NGN — Nigerian Naira',
            'GHS' => 'GHS — Ghanaian Cedi',
            'KES' => 'KES — Kenyan Shilling',
            'GBP' => 'GBP — British Pound',
            'EUR' => 'EUR — Euro',
        ];

        $doc = static fn(string $name, string $label): array => [
            $name,
            $label,
            'file',
            ['hint' => 'PDF, JPG or PNG up to 10 MB. Sent over an encrypted connection.'],
        ];

        return [
            'customer' => [
                'name'        => 'Personal account',
                'short'       => 'Personal',
                'tagline'     => 'Buy eSIMs, airtime, gift cards & travel for yourself.',
                'icon'        => 'ri-user-smile-line',
                'done'        => 'dashboard/index',
                'done_label'  => 'Open customer workspace',
                'steps'       => [
                    [
                        'slug'   => 'profile',
                        'title'  => 'Personal details',
                        'intro'  => 'Tell us your name as it appears on your ID. We use it on receipts and for verification.',
                        'fields' => [
                            ['first_name', 'First name', 'text', ['required' => true, 'placeholder' => 'Ada']],
                            ['last_name', 'Last name', 'text', ['required' => true, 'placeholder' => 'Okafor']],
                            ['dob', 'Date of birth', 'date', ['required' => true, 'hint' => 'You must be 18 or older to hold a wallet.']],
                            ['occupation', 'Occupation (optional)', 'text', ['placeholder' => 'Product designer']],
                        ],
                    ],
                    [
                        'slug'   => 'locale',
                        'title'  => 'Country and language',
                        'intro'  => 'Choose where you live and how you want prices and dates shown.',
                        'fields' => [
                            ['country', 'Country of residence', 'select', ['required' => true, 'options' => $countries]],
                            ['language', 'Language', 'select', ['options' => $languages]],
                            ['currency', 'Display currency', 'select', ['options' => $currencies]],
                        ],
                    ],
                    [
                        'slug'      => 'identity',
                        'title'     => 'Identity check',
                        'intro'     => 'Wallets and higher limits require a quick ID check. You can skip this and verify later.',
                        'skippable' => true,
                        'fields'    => [
                            ['id_type', 'Document type', 'select', ['options' => ['' => 'Choose document', 'passport' => 'Passport', 'national_id' => 'National ID card', 'driving' => 'Driving licence']]],
                            $doc('id_front', 'Front of document'),
                            $doc('selfie', 'Clear selfie'),
                        ],
                    ],
                    [
                        'slug'   => 'security',
                        'title'  => 'Secure your account',
                        'intro'  => 'Choose your two-step verification method and notification preferences.',
                        'fields' => [
                            ['twofa', 'Two-step method', 'select', ['options' => ['app' => 'Authenticator app (recommended)', 'sms' => 'Text message', 'passkey' => 'Passkey on this device']]],
                            ['news', 'Send me product news and offers by email', 'checkbox', []],
                            ['terms', 'I agree to the Terms and have read the Privacy Policy', 'checkbox', ['required' => true]],
                        ],
                    ],
                    [
                        'slug'   => 'complete',
                        'title'  => 'You are all set',
                        'intro'  => 'Your personal NESVRA account is ready. Jump straight into your workspace or explore the marketplace.',
                        'fields' => [],
                    ],
                ],
            ],

            'agent' => [
                'name'       => 'Agent application',
                'short'      => 'Agent',
                'tagline'    => 'Sell airtime, data, eSIMs & gift cards and earn commission.',
                'icon'       => 'ri-user-star-line',
                'done'       => 'agent/index',
                'done_label' => 'Open agent workspace',
                'steps'      => [
                    [
                        'slug'   => 'application',
                        'title'  => 'Start your agent application',
                        'intro'  => 'Agents sell NESVRA products to customers and earn commission. Tell us how you plan to sell.',
                        'fields' => [
                            ['agent_type', 'I am applying as', 'select', ['required' => true, 'options' => ['' => 'Choose one', 'individual' => 'An individual agent', 'business' => 'A registered business']]],
                            ['country', 'Country', 'select', ['required' => true, 'options' => $countries]],
                            ['channel', 'Where will you sell?', 'select', ['options' => ['shop' => 'From a shop or kiosk', 'mobile' => 'On the move', 'online' => 'Online', 'mixed' => 'A mix']]],
                            ['volume', 'Expected monthly sales (USD)', 'number', ['min' => 0, 'step' => 50, 'placeholder' => '2500']],
                        ],
                    ],
                    [
                        'slug'   => 'profile',
                        'title'  => 'Personal or business details',
                        'intro'  => 'Who is responsible for this agent account.',
                        'fields' => [
                            ['name', 'Full name or business name', 'text', ['required' => true, 'placeholder' => 'Kemi Stores Ltd']],
                            ['email', 'Email address', 'email', ['required' => true, 'placeholder' => 'agent@example.com']],
                            ['phone', 'Phone number', 'tel', ['required' => true, 'placeholder' => '+234 801 234 5678']],
                            ['address', 'Physical address', 'textarea', ['required' => true, 'placeholder' => '14 Broad Street, Lagos']],
                        ],
                    ],
                    [
                        'slug'   => 'verification',
                        'title'  => 'Identity and address checks',
                        'intro'  => 'Upload documents so our compliance team can confirm who you are.',
                        'fields' => [
                            $doc('gov_id', 'Government ID'),
                            $doc('proof_address', 'Proof of address (dated within 3 months)'),
                        ],
                    ],
                    [
                        'slug'   => 'business',
                        'title'  => 'Business information',
                        'intro'  => 'Only needed if you are applying as a registered business.',
                        'fields' => [
                            ['reg_no', 'Registration number', 'text', ['placeholder' => 'RC-1049281']],
                            ['tax_id', 'Tax ID', 'text', ['placeholder' => 'TIN-8842019']],
                            $doc('reg_cert', 'Certificate of registration'),
                        ],
                    ],
                    [
                        'slug'   => 'review',
                        'title'  => 'Review and submit',
                        'intro'  => 'Confirm your details to submit your application to our partner review team.',
                        'fields' => [
                            ['accept', 'I agree to the Agent Terms and confirm the information is accurate', 'checkbox', ['required' => true]],
                        ],
                    ],
                    [
                        'slug'   => 'status',
                        'title'  => 'Application status',
                        'intro'  => 'Your agent application has been logged. You can preview the agent workspace right away.',
                        'fields' => [],
                    ],
                ],
            ],

            'merchant' => [
                'name'       => 'Merchant application',
                'short'      => 'Merchant',
                'tagline'    => 'Sell through your own store, app or API at wholesale rates.',
                'icon'       => 'ri-store-2-line',
                'done'       => 'merchant/index',
                'done_label' => 'Open merchant workspace',
                'steps'      => [
                    [
                        'slug'   => 'application',
                        'title'  => 'Merchant application',
                        'intro'  => 'Merchants buy NESVRA products at merchant prices and sell through their own channels.',
                        'fields' => [
                            ['business_name', 'Registered business name', 'text', ['required' => true, 'placeholder' => 'PayHub Digital Ltd']],
                            ['country', 'Country of registration', 'select', ['required' => true, 'options' => $countries]],
                            ['website', 'Website or app link', 'url', ['placeholder' => 'https://example.com']],
                            ['use', 'How will you use NESVRA?', 'select', ['options' => ['portal' => 'Buy in the portal', 'api' => 'Integrate the API', 'both' => 'Both']]],
                        ],
                    ],
                    [
                        'slug'   => 'business',
                        'title'  => 'Business profile',
                        'intro'  => 'Legal and trading details for your merchant account.',
                        'fields' => [
                            ['trading_name', 'Trading name', 'text', ['placeholder' => 'PayHub']],
                            ['reg_no', 'Registration number', 'text', ['required' => true, 'placeholder' => 'RC-298410']],
                            ['industry', 'Industry', 'select', ['options' => ['retail' => 'Retail', 'ecommerce' => 'Ecommerce', 'telecom' => 'Telecom reseller', 'travel' => 'Travel', 'gaming' => 'Gaming', 'other' => 'Other']]],
                            ['address', 'Registered address', 'textarea', ['required' => true, 'placeholder' => '22 Marina Road, Lagos']],
                        ],
                    ],
                    [
                        'slug'   => 'owners',
                        'title'  => 'Owners and representatives',
                        'intro'  => 'Everyone who owns 25% or more, and the person applying.',
                        'fields' => [
                            ['owner_name', 'Owner full name', 'text', ['required' => true, 'placeholder' => 'Tunde Adeyemi']],
                            ['ownership', 'Ownership percentage', 'number', ['min' => 0, 'max' => 100, 'required' => true, 'placeholder' => '60']],
                            ['role', 'Role', 'text', ['placeholder' => 'Managing Director']],
                        ],
                    ],
                    [
                        'slug'   => 'verification',
                        'title'  => 'Business verification',
                        'intro'  => 'Upload company documents for KYB review.',
                        'fields' => [
                            $doc('inc_cert', 'Certificate of incorporation'),
                            $doc('biz_addr', 'Proof of business address'),
                            $doc('dir_id', 'Director ID'),
                        ],
                    ],
                    [
                        'slug'   => 'settlement',
                        'title'  => 'Settlement and payouts',
                        'intro'  => 'Where we send your settlements, where permitted in your country.',
                        'fields' => [
                            ['bank', 'Bank name', 'text', ['placeholder' => 'Access Bank']],
                            ['account_last4', 'Account number', 'text', ['placeholder' => '0123456789', 'hint' => 'Only the last 4 digits are shown after saving.']],
                            ['currency', 'Settlement currency', 'select', ['options' => $currencies]],
                        ],
                    ],
                    [
                        'slug'   => 'team',
                        'title'  => 'Staff and access',
                        'intro'  => 'Invite team members who will use the merchant portal.',
                        'fields' => [
                            ['invite1', 'Team member email', 'email', ['placeholder' => 'finance@example.com']],
                            ['role1', 'Their role', 'select', ['options' => ['admin' => 'Administrator', 'finance' => 'Finance', 'developer' => 'Developer', 'support' => 'Support']]],
                        ],
                    ],
                    [
                        'slug'   => 'status',
                        'title'  => 'Review and approval status',
                        'intro'  => 'Your merchant application is under review. You can explore the merchant workspace now.',
                        'fields' => [],
                    ],
                ],
            ],

            'corporate' => [
                'name'       => 'Corporate account',
                'short'      => 'Corporate',
                'tagline'    => 'Buy in bulk, reward staff & manage department budgets.',
                'icon'       => 'ri-building-2-line',
                'done'       => 'corporate/index',
                'done_label' => 'Open corporate workspace',
                'steps'      => [
                    [
                        'slug'   => 'application',
                        'title'  => 'Corporate application',
                        'intro'  => 'For organisations that buy in bulk, reward staff, or distribute digital products.',
                        'fields' => [
                            ['org', 'Organisation name', 'text', ['required' => true, 'placeholder' => 'Acme Global PLC']],
                            ['country', 'Country', 'select', ['required' => true, 'options' => $countries]],
                            ['size', 'Number of employees', 'select', ['options' => ['1-50' => '1 to 50', '51-250' => '51 to 250', '251-1000' => '251 to 1,000', '1000+' => 'More than 1,000']]],
                            ['contact', 'Work email', 'email', ['required' => true, 'placeholder' => 'procurement@acme.com']],
                        ],
                    ],
                    [
                        'slug'   => 'profile',
                        'title'  => 'Organisation profile',
                        'intro'  => 'Details shown on your corporate tax invoices.',
                        'fields' => [
                            ['legal', 'Legal name', 'text', ['required' => true]],
                            ['address', 'Billing address', 'textarea', ['required' => true]],
                            ['tax', 'Tax / VAT ID', 'text', ['placeholder' => 'VAT-992014']],
                        ],
                    ],
                    [
                        'slug'   => 'verification',
                        'title'  => 'Registration and ownership',
                        'intro'  => 'Documents that confirm your organisation.',
                        'fields' => [
                            $doc('corp_cert', 'Certificate of incorporation'),
                            $doc('sig_id', 'Authorised signatory ID'),
                        ],
                    ],
                    [
                        'slug'   => 'departments',
                        'title'  => 'Departments and cost centres',
                        'intro'  => 'Add the teams that will buy. You can add more inside the workspace.',
                        'fields' => [
                            ['dept1', 'Department name', 'text', ['required' => true, 'placeholder' => 'People & Rewards']],
                            ['cc1', 'Cost centre code', 'text', ['placeholder' => 'CC-104']],
                            ['budget1', 'Monthly budget (USD)', 'number', ['min' => 0, 'placeholder' => '5000']],
                        ],
                    ],
                    [
                        'slug'   => 'approvals',
                        'title'  => 'Approvers and spending rules',
                        'intro'  => 'Decide who approves purchases and above which amount.',
                        'fields' => [
                            ['approver', 'Approver email', 'email', ['required' => true, 'placeholder' => 'cfo@acme.com']],
                            ['threshold', 'Approval needed above (USD)', 'number', ['min' => 0, 'value' => '500']],
                            ['dual', 'Require two approvers above 5,000 USD', 'checkbox', []],
                        ],
                    ],
                    [
                        'slug'   => 'status',
                        'title'  => 'Review and activation',
                        'intro'  => 'Your corporate application is received. Open the corporate workspace to continue.',
                        'fields' => [],
                    ],
                ],
            ],

            'developer' => [
                'name'       => 'Developer access',
                'short'      => 'Developer',
                'tagline'    => 'Integrate eSIMs, airtime & gift cards via REST API.',
                'icon'       => 'ri-code-s-slash-line',
                'done'       => 'developer/index',
                'done_label' => 'Open developer workspace',
                'steps'      => [
                    [
                        'slug'   => 'register',
                        'title'  => 'Developer registration',
                        'intro'  => 'Create a developer account to explore the NESVRA API in Sandbox.',
                        'fields' => [
                            ['name', 'Your name', 'text', ['required' => true, 'placeholder' => 'Chidi Nwosu']],
                            ['email', 'Work email', 'email', ['required' => true, 'placeholder' => 'dev@example.com']],
                            ['company', 'Company / Team', 'text', ['placeholder' => 'Kikit Labs']],
                        ],
                    ],
                    [
                        'slug'   => 'project',
                        'title'  => 'Organisation and project',
                        'intro'  => 'Tell us what you are building.',
                        'fields' => [
                            ['project', 'Project name', 'text', ['required' => true, 'placeholder' => 'TravelApp eSIM Checkout']],
                            ['desc', 'What will it do?', 'textarea', ['required' => true, 'placeholder' => 'Instant eSIM provisioning inside our mobile travel app.']],
                            ['products', 'Products you need', 'select', ['options' => ['all' => 'All available', 'giftcards' => 'Gift cards', 'airtime' => 'Airtime and data', 'esim' => 'eSIM']]],
                        ],
                    ],
                    [
                        'slug'   => 'terms',
                        'title'  => 'Terms and permitted use',
                        'intro'  => 'Read and accept the NESVRA API Terms.',
                        'fields' => [
                            ['accept', 'I accept the API Terms and the Acceptable Use Policy', 'checkbox', ['required' => true]],
                        ],
                    ],
                    [
                        'slug'   => 'sandbox',
                        'title'  => 'Sandbox access request',
                        'intro'  => 'Request sandbox credentials. API keys are shown once inside the developer workspace.',
                        'fields' => [
                            ['ips', 'Server IP addresses (optional)', 'textarea', ['placeholder' => '192.0.2.10', 'hint' => 'One per line. Used for the IP allowlist.']],
                        ],
                    ],
                    [
                        'slug'   => 'status',
                        'title'  => 'Sandbox ready',
                        'intro'  => 'Your developer workspace is ready with sandbox keys, logs, and webhook testing.',
                        'fields' => [],
                    ],
                ],
            ],

            'partner' => [
                'name'       => 'Partner programme',
                'short'      => 'Partner',
                'tagline'    => 'Affiliate, reseller & white-label distribution programmes.',
                'icon'       => 'ri-shake-hands-line',
                'done'       => 'partner/index',
                'done_label' => 'Open partner workspace',
                'steps'      => [
                    [
                        'slug'   => 'programme',
                        'title'  => 'Choose your programme',
                        'intro'  => 'Partners distribute NESVRA through affiliate links, reseller networks, or white-label portals.',
                        'fields' => [
                            ['programme', 'Primary programme', 'select', ['required' => true, 'options' => ['affiliate' => 'Affiliate programme', 'reseller' => 'Reseller partner', 'whitelabel' => 'White-label partner']]],
                            ['org', 'Organisation / Brand name', 'text', ['required' => true, 'placeholder' => 'Horizon Telecom']],
                            ['country', 'Primary market', 'select', ['required' => true, 'options' => $countries]],
                            ['website', 'Website or portal URL', 'url', ['placeholder' => 'https://partner.example.com']],
                        ],
                    ],
                    [
                        'slug'   => 'verification',
                        'title'  => 'Company checks',
                        'intro'  => 'Upload your business registration and authorised contact ID.',
                        'fields' => [
                            $doc('partner_cert', 'Certificate of incorporation'),
                            $doc('partner_id', 'Authorised representative ID'),
                        ],
                    ],
                    [
                        'slug'   => 'whitelabel',
                        'title'  => 'White-label & domain setup',
                        'intro'  => 'Optional custom domain for white-label partners.',
                        'fields' => [
                            ['domain', 'Custom domain (optional)', 'text', ['placeholder' => 'shop.yourbrand.com']],
                            ['accept', 'I agree to the NESVRA Partner Programme Terms', 'checkbox', ['required' => true]],
                        ],
                    ],
                    [
                        'slug'   => 'status',
                        'title'  => 'Partner review',
                        'intro'  => 'Your partner application is active for review. Track DNS and programme status in your workspace.',
                        'fields' => [],
                    ],
                ],
            ],
        ];
    }
}
