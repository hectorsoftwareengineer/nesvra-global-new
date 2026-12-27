<?php

declare(strict_types=1);
/**
 * Merchant Support Desk & Help Guides (app/merchant/pages/support.php)
 * Delegates UI and interaction to the shared Support Module hydrated from merchant-data.php.
 */
$merchantOwnerName = (string) ($nvMerchantProfile['owner_name'] ?? 'Merchant Owner');
$merchantTickets = array_map(static function (array $tk) use ($merchantOwnerName): array {
    $tk['category'] = (string) ($tk['category'] ?? $tk['topic'] ?? 'API & Fulfilment');
    $tk['priority'] = (string) ($tk['priority'] ?? 'Normal');
    if (empty($tk['messages']) || !is_array($tk['messages'])) {
        $subject = (string) ($tk['subject'] ?? 'Merchant support request');
        $updated = (string) ($tk['updated'] ?? 'Recently');
        $status  = (string) ($tk['status'] ?? 'Open');
        $tk['messages'] = [
            [
                'from' => $merchantOwnerName,
                'time' => $updated,
                'body' => 'Opened ticket regarding "' . $subject . '" under ' . $tk['category'] . '.',
            ],
            [
                'from' => 'NESVRA Support',
                'time' => $updated,
                'body' => 'Our Merchant Priority Desk has logged this request. Current status: ' . $status . '.',
            ],
        ];
    }
    return $tk;
}, $nvMerchantTickets);

$nvSupCfg = array_merge($nvMerchantSupportMeta, [
    'sender_name' => $merchantOwnerName,
    'org_label'   => (string) ($nvMerchantProfile['trading'] ?? 'Merchant'),
    'tickets'     => $merchantTickets,
    'guides'      => $nvMerchantHelpGuides,
]);

require dirname(__DIR__, 2) . '/dashboard/partials/support-module.php';
