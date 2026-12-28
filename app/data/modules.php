<?php
/**
 * Central module registry. With the http adapter the authoritative copy comes from the configuration service;
 * admin overrides made in /admin/modules apply on top of these defaults.
 * Fields: name, group, enabled, public, dashboard, api, roles, countries, provider_status, status, depends, message, regulated
 */
$all = ['customer', 'agent', 'merchant', 'corporate', 'developer', 'partner'];
return [
    'registration'     => ['User registration', 'Platform', true, true, true, true, $all, '*', 'Internal', 'Enabled', [], '', false],
    'gift_cards'       => ['Gift cards', 'Marketplace', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'manual_gift_cards'=> ['Manual gift card inventory', 'Marketplace', true, false, true, false, ['admin'], '*', 'Internal inventory', 'Enabled', ['gift_cards'], '', false],
    'airtime'          => ['Airtime', 'Connectivity', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'mobile_data'      => ['Mobile data', 'Connectivity', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'esim'             => ['eSIM', 'Connectivity', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'gaming'           => ['Gaming', 'Marketplace', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'digital_products' => ['Digital products', 'Marketplace', true, true, true, true, $all, '*', 'Supplier credentials required', 'Enabled', ['checkout'], '', false],
    'travel'           => ['Flights and hotels', 'Travel', true, true, true, false, ['customer', 'corporate'], '*', 'Supplier credentials required', 'Enabled', [], 'Live travel booking needs an approved supplier.', false],
    'utilities'        => ['Utility payments', 'Bills', true, true, true, true, ['customer', 'agent', 'merchant'], ['NG', 'GH', 'KE', 'ZA'], 'Biller credentials required', 'Enabled', ['checkout'], '', false],
    'checkout'         => ['Cart and checkout', 'Commerce', true, true, true, true, $all, '*', 'Gateway credentials required', 'Enabled', [], '', false],
    'wallet'           => ['Wallet', 'Financial', true, false, true, false, ['customer', 'agent', 'merchant', 'corporate'], [], 'Licence required', 'Licence required', ['kyc'], 'Wallet services need licensing and approval in each country.', true],
    'deposits'         => ['Deposits', 'Financial', true, false, true, false, ['customer', 'agent', 'merchant', 'corporate'], [], 'Licence required', 'Licence required', ['wallet'], 'Available once wallet services are approved.', true],
    'withdrawals'      => ['Withdrawals', 'Financial', true, false, true, false, ['customer', 'agent', 'merchant'], [], 'Licence required', 'Licence required', ['wallet', 'kyc'], '', true],
    'transfers'        => ['Transfers and remittance', 'Financial', true, false, true, false, ['customer', 'agent'], [], 'Licence required', 'Licence required', ['wallet', 'kyc'], '', true],
    'virtual_cards'    => ['Virtual cards', 'Financial', true, false, true, false, ['customer', 'corporate'], [], 'Issuing partner required', 'Licence required', ['wallet', 'kyc'], 'Card issuing needs an approved issuing partner.', true],
    'rewards'          => ['Rewards and cashback', 'Growth', true, true, true, false, ['customer'], '*', 'Internal', 'Enabled', [], '', false],
    'referrals'        => ['Referrals', 'Growth', true, true, true, false, ['customer', 'agent'], '*', 'Internal', 'Enabled', [], '', false],
    'bulk'             => ['Bulk purchasing', 'Business', true, true, true, true, ['agent', 'merchant', 'corporate'], '*', 'Internal', 'Enabled', ['checkout'], '', false],
    'recurring'        => ['Scheduled and recurring recharge', 'Connectivity', true, true, true, false, ['customer', 'corporate'], '*', 'Internal scheduler', 'Enabled', ['airtime'], '', false],
    'api'              => ['Developer API', 'Business', true, true, true, true, ['developer', 'merchant'], '*', 'Internal', 'Enabled', [], '', false],
    'rihana'           => ['Rihana assistant', 'Support', true, true, true, false, $all, '*', 'Rule-based assistant', 'Enabled', [], '', false],
    'human_support'    => ['Human support', 'Support', true, true, true, false, $all, '*', 'Internal', 'Enabled', [], '', false],
    'kyc'              => ['Identity verification', 'Compliance', true, false, true, false, $all, '*', 'Verification partner required', 'Enabled', [], '', false],
    'cms'              => ['CMS and blog', 'Content', true, true, false, false, ['admin'], '*', 'Internal', 'Enabled', [], '', false],
    'newsroom'         => ['Newsroom and media', 'Content', true, true, false, false, ['admin'], '*', 'Internal', 'Enabled', [], '', false],
    'affiliate'        => ['Affiliate programme', 'Business', true, true, true, false, ['partner'], '*', 'Internal', 'Enabled', [], '', false],
    'white_label'      => ['White-label services', 'Business', true, true, true, false, ['partner'], '*', 'Internal', 'Enabled', [], '', false],
];
