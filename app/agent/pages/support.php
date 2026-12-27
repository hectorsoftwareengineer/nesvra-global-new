<?php

declare(strict_types=1);
/**
 * Agent Support Tickets & Help Guides (app/agent/pages/support.php)
 * Delegates UI and interaction to the shared Support Module hydrated from agent-data.php.
 */
$agentOwnerName = (string) ($nvAgentProfile['name'] ?? 'Agent Owner');
$agentTickets = array_map(static function (array $tk) use ($agentOwnerName): array {
    $tk['category'] = (string) ($tk['category'] ?? 'Float & Money');
    $tk['priority'] = (string) ($tk['priority'] ?? 'Normal');
    if (empty($tk['messages']) || !is_array($tk['messages'])) {
        $subject = (string) ($tk['subject'] ?? 'Agent support request');
        $updated = (string) ($tk['updated'] ?? 'Recently');
        $status  = (string) ($tk['status'] ?? 'Open');
        $tk['messages'] = [
            [
                'from' => $agentOwnerName,
                'time' => $updated,
                'body' => 'Opened ticket regarding "' . $subject . '" under ' . $tk['category'] . '.',
            ],
            [
                'from' => 'Agent Support',
                'time' => $updated,
                'body' => 'Our Priority Agent Desk has logged this request. Current status: ' . $status . '.',
            ],
        ];
    }
    return $tk;
}, $nvAgentTickets);

$nvSupCfg = array_merge($nvAgentSupportMeta, [
    'sender_name' => $agentOwnerName,
    'org_label'   => (string) ($nvAgentProfile['business'] ?? 'Agent'),
    'default_tab' => (($requestedSlug ?? '') === 'help') ? 'help' : (string) ($nvAgentSupportMeta['default_tab'] ?? 'tickets'),
    'tickets'     => $agentTickets,
    'guides'      => $nvAgentHelpGuides,
]);

require dirname(__DIR__, 2) . '/dashboard/partials/support-module.php';
