<?php

declare(strict_types=1);
/**
 * Developer Security (app/developer/pages/security.php)
 * Delegates to the shared security module hydrated from developer-data.php.
 */
$nvSecCfg = [
    'email'          => $nvDevProfile['email'],
    'phone'          => $nvDevProfile['phone'],
    'totp_key'       => $nvDevSecurity['totp_key'],
    'twofa_method'   => $nvDevSecurity['twofa_method'],
    'alerts_enabled' => $nvDevSecurity['alerts_enabled'],
    'pin_desc'       => $nvDevSecurity['pin_desc'],
    'devices'        => $nvDevSecurity['devices'],
    'sessions'       => $nvDevSecurity['sessions'],
    'api'            => $nvDevSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
