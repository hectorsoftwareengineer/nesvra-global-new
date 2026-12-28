<?php
/**
 * Multi-Currency & Display Currency Helper (app/dashboard/partials/currency.php)
 * Delegates to the shared app/partials/geo-boot.php so landing pages and all
 * dashboards read/write the exact same nv_currency, nv_country, and nv_lang state.
 */
require_once dirname(__DIR__, 2) . '/partials/geo-boot.php';
