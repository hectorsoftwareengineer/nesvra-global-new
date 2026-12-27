<?php

declare(strict_types=1);
/**
 * Merchant Security (app/merchant/pages/security.php)
 * Delegates to the shared security module hydrated from merchant-data.php.
 */
$nvSecCfg = [
    'email'          => $nvMerchantProfile['email'],
    'phone'          => $nvMerchantProfile['phone'],
    'totp_key'       => $nvMerchantSecurity['totp_key'],
    'twofa_method'   => $nvMerchantSecurity['twofa_method'],
    'alerts_enabled' => $nvMerchantSecurity['alerts_enabled'],
    'pin_desc'       => $nvMerchantSecurity['pin_desc'],
    'devices'        => $nvMerchantSecurity['devices'],
    'sessions'       => $nvMerchantSecurity['sessions'],
    'api'            => $nvMerchantSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
