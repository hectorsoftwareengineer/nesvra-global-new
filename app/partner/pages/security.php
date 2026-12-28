<?php

declare(strict_types=1);
/**
 * Partner Security (app/partner/pages/security.php)
 * Delegates to the shared security module hydrated from partner-data.php.
 */
$nvSecCfg = [
    'email'          => $nvPartProfile['email'],
    'phone'          => $nvPartProfile['phone'],
    'totp_key'       => $nvPartSecurity['totp_key'],
    'twofa_method'   => $nvPartSecurity['twofa_method'],
    'alerts_enabled' => $nvPartSecurity['alerts_enabled'],
    'pin_desc'       => $nvPartSecurity['pin_desc'],
    'devices'        => $nvPartSecurity['devices'],
    'sessions'       => $nvPartSecurity['sessions'],
    'api'            => $nvPartSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
