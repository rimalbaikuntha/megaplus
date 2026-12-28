<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Key/value settings the admin can edit without touching config.php. */
final class Setting
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            try {
                foreach (Database::select('SELECT key_name, value FROM settings') as $row) {
                    self::$cache[(string) $row['key_name']] = (string) $row['value'];
                }
            } catch (\Throwable) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::all()[$key] ?? null;
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key);
        if ($value === null) {
            return $default;
        }
        return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
    }

    public static function set(string $key, mixed $value): void
    {
        $value = is_array($value) ? (json_encode($value) ?: '') : (string) $value;
        $exists = Database::scalar('SELECT COUNT(*) FROM settings WHERE key_name = ?', [$key]);

        if ((int) $exists > 0) {
            Database::run('UPDATE settings SET value = ?, updated_at = ? WHERE key_name = ?', [$value, date('Y-m-d H:i:s'), $key]);
        } else {
            Database::insert('settings', [
                'key_name'   => $key,
                'value'      => $value,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        self::$cache = null;
    }

    /**
     * Let saved settings override config.php for the handful of values the
     * admin screen owns. Called once per request, right after boot.
     */
    public static function applyOverrides(): void
    {
        $saved = self::all();
        if ($saved === []) {
            return;
        }

        $map = [
            'google_analytics'     => 'seo.google_analytics',
            'google_site_verify'   => 'seo.google_site_verify',
            'inquiry_notify_email' => 'mail.to_email',
            'mail_from_email'      => 'mail.from_email',
        ];
        foreach ($map as $key => $path) {
            if (($saved[$key] ?? '') !== '') {
                self::put($path, $saved[$key]);
            }
        }

        if (isset($saved['mail_enabled'])) {
            self::put('mail.enabled', in_array(strtolower($saved['mail_enabled']), ['1', 'true', 'yes', 'on'], true));
        }

        foreach (array_keys((array) config('currency.rates', [])) as $code) {
            $key = 'currency_rate_' . $code;
            if (isset($saved[$key]) && (float) $saved[$key] > 0) {
                self::put("currency.rates.{$code}.rate", (float) $saved[$key]);
            }
        }
    }

    /** Write one dotted path into the in-memory config array. */
    private static function put(string $path, mixed $value): void
    {
        $ref = &$GLOBALS['mp_config'];
        foreach (explode('.', $path) as $segment) {
            if (!is_array($ref)) {
                return;
            }
            if (!array_key_exists($segment, $ref)) {
                $ref[$segment] = [];
            }
            $ref = &$ref[$segment];
        }
        $ref = $value;
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::set((string) $key, $value);
        }
    }
}
