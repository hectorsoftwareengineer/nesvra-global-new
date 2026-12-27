<?php

declare(strict_types=1);
/**
 * Agent Security (app/agent/pages/security.php)
 * Delegates to the shared security module hydrated from agent-data.php.
 */
$nvSecCfg = [
    'email'          => $nvAgentProfile['email'],
    'phone'          => $nvAgentProfile['phone'],
    'totp_key'       => $nvAgentSecurity['totp_key'],
    'twofa_method'   => $nvAgentSecurity['twofa_method'],
    'alerts_enabled' => $nvAgentSecurity['alerts_enabled'],
    'pin_desc'       => $nvAgentSecurity['pin_desc'],
    'devices'        => $nvAgentSecurity['devices'],
    'sessions'       => $nvAgentSecurity['sessions'],
    'api'            => $nvAgentSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
