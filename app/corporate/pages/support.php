<?php

declare(strict_types=1);
/**
 * Corporate Support Desk & Help Guides (app/corporate/pages/support.php)
 * Delegates UI and interaction to the shared Support Module.
 */
$nvSupCfg = array_merge($nvCorpSupportMeta, [
    'sender_name' => (string) $nvCorpProfile['owner_name'],
    'org_label'   => (string) $nvCorpProfile['trading'],
    'tickets'     => $nvCorpTickets,
    'guides'      => $nvCorpHelpGuides,
]);

require dirname(__DIR__, 2) . '/dashboard/partials/support-module.php';
