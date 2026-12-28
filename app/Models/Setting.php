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

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::set((string) $key, $value);
        }
    }
}
