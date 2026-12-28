<?php

declare(strict_types=1);
/**
 * Partner Support Desk & Help Guides (app/partner/pages/support.php)
 * Delegates UI and interaction to the shared Support Module hydrated from partner-data.php.
 */
$nvSupCfg = array_merge($nvPartSupportMeta, [
    'sender_name' => (string) ($nvPartProfile['owner'] ?? 'Partner Owner'),
    'org_label'   => (string) ($nvPartProfile['org'] ?? 'Partner'),
    'default_tab' => (($requestedSlug ?? '') === 'help') ? 'help' : (string) ($nvPartSupportMeta['default_tab'] ?? 'tickets'),
    'tickets'     => $nvPartTickets,
    'guides'      => $nvPartHelpGuides,
]);

require dirname(__DIR__, 2) . '/dashboard/partials/support-module.php';
