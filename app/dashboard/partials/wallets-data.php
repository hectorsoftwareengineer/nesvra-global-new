<?php

declare(strict_types=1);
/**
 * Shared Multi-Currency Wallet Data & Helpers (app/dashboard/partials/wallets-data.php)
 * Matches core/views/workspace/views/wallet.php and docs/DATA-CONTRACTS.md Wallet(owner_id, currency).
 * Reused across Customer, Merchant, Corporate, and future NESVRA workspaces.
 */
require_once __DIR__ . '/currency.php';

if (!function_exists('nv_wallet_currency_meta')) {
    function nv_wallet_currency_meta(string $code): array
    {
        global $nvCurrencies;
        $code = strtoupper($code);
        $fallback = [
            'USD' => ['name' => 'US Dollar',       'symbol' => '$',    'rate' => 1.0,    'decimals' => 2],
            'NGN' => ['name' => 'Nigerian Naira',  'symbol' => '₦',    'rate' => 1520.0, 'decimals' => 0],
            'EUR' => ['name' => 'Euro',            'symbol' => '€',    'rate' => 0.92,   'decimals' => 2],
            'GBP' => ['name' => 'British Pound',   'symbol' => '£',    'rate' => 0.79,   'decimals' => 2],
            'GHS' => ['name' => 'Ghanaian Cedi',   'symbol' => 'GH₵',  'rate' => 15.4,   'decimals' => 2],
            'KES' => ['name' => 'Kenyan Shilling', 'symbol' => 'KSh ', 'rate' => 129.0,  'decimals' => 0],
        ];
        if (isset($nvCurrencies[$code]) && is_array($nvCurrencies[$code])) {
            return $nvCurrencies[$code];
        }
        return $fallback[$code] ?? $fallback['USD'];
    }
}

if (!function_exists('nv_get_wallets')) {
    /**
     * Returns the 6 core multi-currency wallets with Available, Pending, and Reserved balances.
     * Pass $scale (e.g. 40.0 for Merchant walkthrough) to scale balances cleanly.
     */
    function nv_get_wallets(float $scale = 1.0): array
    {
        $base = [
            ['code' => 'USD', 'flag' => 'us', 'amount' => 248.50,   'pending' => 12.00, 'reserved' => 0.00],
            ['code' => 'NGN', 'flag' => 'ng', 'amount' => 85400.00, 'pending' => 0.00,  'reserved' => 5000.00],
            ['code' => 'EUR', 'flag' => 'eu', 'amount' => 32.10,    'pending' => 0.00,  'reserved' => 0.00],
            ['code' => 'GBP', 'flag' => 'gb', 'amount' => 0.00,     'pending' => 0.00,  'reserved' => 0.00],
            ['code' => 'GHS', 'flag' => 'gh', 'amount' => 140.00,   'pending' => 20.00, 'reserved' => 0.00],
            ['code' => 'KES', 'flag' => 'ke', 'amount' => 0.00,     'pending' => 0.00,  'reserved' => 0.00],
        ];

        $out = [];
        foreach ($base as $w) {
            $meta = nv_wallet_currency_meta($w['code']);
            $dec = (int) ($meta['decimals'] ?? 2);
            $out[] = [
                'code'     => $w['code'],
                'name'     => (string) ($meta['name'] ?? $w['code']),
                'symbol'   => (string) ($meta['symbol'] ?? '$'),
                'flag'     => $w['flag'],
                'amount'   => round($w['amount'] * $scale, $dec),
                'pending'  => round($w['pending'] * $scale, $dec),
                'reserved' => round($w['reserved'] * $scale, $dec),
                'decimals' => $dec,
                'rate'     => (float) ($meta['rate'] ?? 1.0),
            ];
        }
        return $out;
    }
}

if (!function_exists('nv_find_wallet')) {
    function nv_find_wallet(array $wallets, string $code): array
    {
        $code = strtoupper($code);
        foreach ($wallets as $w) {
            if (strtoupper((string) ($w['code'] ?? '')) === $code) {
                return $w;
            }
        }
        return $wallets[0];
    }
}

if (!function_exists('nv_fmt_money')) {
    /**
     * Formats a native currency amount without USD conversion.
     */
    function nv_fmt_money(float $amount, string $code = 'USD', bool $spaceAfterSymbol = false): string
    {
        $meta = nv_wallet_currency_meta($code);
        $sym = (string) ($meta['symbol'] ?? '$');
        $dec = (int) ($meta['decimals'] ?? 2);
        $sep = ($spaceAfterSymbol && !str_ends_with($sym, ' ')) ? ' ' : '';
        return $sym . $sep . number_format($amount, $dec);
    }
}

if (!function_exists('nv_wallet_to_usd')) {
    function nv_wallet_to_usd(float $amount, string $code): float
    {
        $meta = nv_wallet_currency_meta($code);
        $rate = (float) ($meta['rate'] ?? 1.0);
        if ($rate <= 0) {
            return $amount;
        }
        return $amount / $rate;
    }
}

if (!function_exists('nv_wallets_usd_total')) {
    function nv_wallets_usd_total(array $wallets): float
    {
        $total = 0.0;
        foreach ($wallets as $w) {
            $rate = (float) ($w['rate'] ?? nv_wallet_currency_meta((string) $w['code'])['rate']);
            if ($rate > 0) {
                $total += ((float) $w['amount']) / $rate;
            }
        }
        return round($total, 2);
    }
}

if (!function_exists('nv_fx_quote')) {
    /**
     * Computes an indicative cross-currency quote using admin rates from core/data/geo.php.
     */
    function nv_fx_quote(string $from, string $to, float $amount, float $spreadPct = 0.6): array
    {
        $from = strtoupper($from);
        $to = strtoupper($to);
        $mFrom = nv_wallet_currency_meta($from);
        $mTo = nv_wallet_currency_meta($to);
        $rFrom = max(0.000001, (float) ($mFrom['rate'] ?? 1.0));
        $rTo = max(0.000001, (float) ($mTo['rate'] ?? 1.0));
        $midRate = $rTo / $rFrom;
        $appliedRate = ($from === $to) ? 1.0 : $midRate * (1 - ($spreadPct / 100));
        $decTo = (int) ($mTo['decimals'] ?? 2);
        $output = round(max(0.0, $amount) * $appliedRate, $decTo);

        return [
            'from'       => $from,
            'to'         => $to,
            'amount'     => $amount,
            'mid_rate'   => $midRate,
            'rate'       => $appliedRate,
            'spread_pct' => $from === $to ? 0.0 : $spreadPct,
            'output'     => $output,
        ];
    }
}

if (!function_exists('nv_render_wallet_select')) {
    /**
     * Compact inline "Pay from wallet" selector shared across checkout pages
     * (airtime, mobile data, bulk recharge, pay bill).
     */
    function nv_render_wallet_select(string $id, string $selected = 'USD', string $label = 'Pay from'): void
    {
        $wallets = nv_get_wallets();
        $selected = strtoupper($selected);
        $esc = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        echo '<span class="nv-pay-wal" style="display:inline-flex;align-items:center;gap:6px;font-size:11.5px;color:var(--nv-muted)">';
        if ($label !== '') {
            echo '<span>' . $esc($label) . ':</span>';
        }
        echo '<select id="' . $esc($id) . '" aria-label="Choose wallet currency" style="height:28px;padding:0 8px;border-radius:8px;border:1px solid var(--nv-line-2);background:var(--nv-card);color:var(--nv-ink);font:600 11.5px/1 var(--nv-mono);outline:0;cursor:pointer">';
        foreach ($wallets as $w) {
            $sel = strtoupper($w['code']) === $selected ? ' selected' : '';
            $balTxt = nv_fmt_money((float) $w['amount'], $w['code']);
            echo '<option value="' . $esc($w['code']) . '"' . $sel . '>' . $esc($w['code'] . ' (' . $balTxt . ')') . '</option>';
        }
        echo '</select></span>';
    }
}
