<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Currency display. Everything is stored in NPR; this converts for display
 * only, which is why the note next to the switcher says so plainly.
 */
final class Money
{
    private static ?string $active = null;

    public static function boot(): void
    {
        $rates = (array) config('currency.rates', []);
        $requested = isset($_GET['currency']) ? strtoupper(trim((string) $_GET['currency'])) : null;

        if ($requested !== null && isset($rates[$requested])) {
            self::$active = $requested;
            setcookie('mp_currency', $requested, [
                'expires'  => time() + 31536000,
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        } elseif (isset($_COOKIE['mp_currency']) && isset($rates[strtoupper((string) $_COOKIE['mp_currency'])])) {
            self::$active = strtoupper((string) $_COOKIE['mp_currency']);
        } else {
            self::$active = (string) config('currency.base', 'NPR');
        }
    }

    public static function active(): string
    {
        return self::$active ?? (string) config('currency.base', 'NPR');
    }

    public static function symbol(?string $code = null): string
    {
        $code ??= self::active();
        return (string) config("currency.rates.{$code}.symbol", $code);
    }

    public static function convert(float $npr, ?string $code = null): float
    {
        $code ??= self::active();
        $rate = (float) config("currency.rates.{$code}.rate", 1.0);
        return $npr * $rate;
    }

    public static function format(float $npr, ?string $code = null): string
    {
        $code ??= self::active();
        $value    = self::convert($npr, $code);
        $decimals = (int) config("currency.rates.{$code}.decimals", 0);
        $symbol   = self::symbol($code);

        // Keep small converted amounts readable.
        if ($value > 0 && $value < 1) {
            $decimals = 2;
        }

        return $symbol . ' ' . number_format($value, $decimals);
    }

    /** All currencies with switch URLs, for the header dropdown. */
    public static function options(): array
    {
        $out = [];
        foreach ((array) config('currency.rates', []) as $code => $meta) {
            $query = $_GET;
            $query['currency'] = $code;
            $out[$code] = [
                'code'   => $code,
                'symbol' => $meta['symbol'] ?? $code,
                'label'  => $meta['label'] ?? $code,
                'active' => $code === self::active(),
                'url'    => ($GLOBALS['mp_path'] ?? '/') . '?' . http_build_query($query),
            ];
        }
        return $out;
    }

    /** JS needs the rate table for live switching without a page reload. */
    public static function clientRates(): string
    {
        $out = [];
        foreach ((array) config('currency.rates', []) as $code => $meta) {
            $out[$code] = [
                'symbol'   => $meta['symbol'] ?? $code,
                'rate'     => (float) ($meta['rate'] ?? 1),
                'decimals' => (int) ($meta['decimals'] ?? 0),
            ];
        }
        return json_encode(['active' => self::active(), 'rates' => $out], JSON_UNESCAPED_UNICODE) ?: '{}';
    }
}
