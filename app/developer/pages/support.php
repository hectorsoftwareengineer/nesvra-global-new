<?php

declare(strict_types=1);
/**
 * Developer Support Desk & Help Guides (app/developer/pages/support.php)
 * Delegates UI and interaction to the shared Support Module hydrated from developer-data.php.
 */
$nvSupCfg = array_merge($nvDevSupportMeta, [
    'sender_name' => (string) ($nvDevProfile['owner'] ?? 'Developer Owner'),
    'org_label'   => (string) ($nvDevProfile['org'] ?? 'Developer'),
    'default_tab' => (($requestedSlug ?? '') === 'help') ? 'help' : (string) ($nvDevSupportMeta['default_tab'] ?? 'tickets'),
    'tickets'     => $nvDevTickets,
    'guides'      => $nvDevHelpGuides,
]);

require dirname(__DIR__, 2) . '/dashboard/partials/support-module.php';
