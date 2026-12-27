<?php

declare(strict_types=1);
/**
 * Corporate Security (app/corporate/pages/security.php)
 * Delegates to the shared security module hydrated from corporate-data.php.
 */
$nvSecCfg = [
    'email'          => $nvCorpProfile['email'],
    'phone'          => $nvCorpProfile['phone'],
    'totp_key'       => $nvCorpSecurity['totp_key'],
    'twofa_method'   => $nvCorpSecurity['twofa_method'],
    'alerts_enabled' => $nvCorpSecurity['alerts_enabled'],
    'pin_desc'       => $nvCorpSecurity['pin_desc'],
    'devices'        => $nvCorpSecurity['devices'],
    'sessions'       => $nvCorpSecurity['sessions'],
    'api'            => $nvCorpSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
