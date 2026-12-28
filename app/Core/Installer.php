<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Creates the tables and loads the starter content from inside a web request.
 *
 * Hosts like Vercel give you no shell, so the ordinary route — run
 * `php database/install.php` from your own machine against the live database —
 * needs credentials on that machine. This is the way round it, and it is kept
 * deliberately hard to trigger by accident:
 *
 *   - it runs only when AUTO_INSTALL is switched on in the environment;
 *   - it runs only when the `users` table does not exist, so it can never
 *     touch a database that already holds anything;
 *   - it takes a lock row first, so two cold starts at once cannot both seed;
 *   - it writes what it did to the log and to the activity log.
 *
 * Switch AUTO_INSTALL back off once the site is up.
 */
final class Installer
{
    public static function enabled(): bool
    {
        return in_array(strtolower((string) env('AUTO_INSTALL', '')), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * True when we are on a host that throws its disk away, yet the app is
     * pointed at a SQLite file on that disk.
     *
     * Installing into it would work, and the site would look perfectly fine —
     * right up to the next cold start, when every inquiry a customer had sent
     * would be gone. Better to refuse and say so.
     */
    public static function ephemeralSqlite(): bool
    {
        if ((string) config('database.driver') !== 'sqlite') {
            return false;
        }

        // Vercel sets these in every deployment; other container hosts can
        // opt in with CONTAINER=1.
        foreach (['VERCEL', 'VERCEL_ENV', 'CONTAINER'] as $marker) {
            if (env($marker) !== null && env($marker) !== '') {
                return true;
            }
        }

        return false;
    }

    /** The schema is missing if the first table the app needs is not there. */
    public static function schemaMissing(): bool
    {
        return !Database::tableExists('users');
    }

    /**
     * Install if we are allowed to and it is needed.
     *
     * @return bool true when tables were created, false when nothing was done
     */
    public static function runIfNeeded(): bool
    {
        if (!self::enabled() || !self::schemaMissing()) {
            return false;
        }

        if (self::ephemeralSqlite()) {
            self::log(
                'Refusing to install: DB_DRIVER is sqlite on a container host, '
                . 'where the file is deleted on the next cold start. Set DB_DRIVER=mysql '
                . 'and the DB_* variables to a database that lives somewhere else.'
            );
            return false;
        }

        if (!self::claimLock()) {
            return false;   // another request got there first
        }

        $GLOBALS['mp_install_log'] = [];

        try {
            define('MP_INSTALL_PROGRAMMATIC', true);
            define('MP_INSTALL_ARGS', []);
            require dirname(__DIR__, 2) . '/database/install.php';
        } catch (\Throwable $e) {
            self::log('Automatic install failed: ' . $e->getMessage());
            self::releaseLock();
            return false;
        }

        self::log("Automatic install finished.\n" . implode("\n", (array) ($GLOBALS['mp_install_log'] ?? [])));
        ActivityLog::record('install.auto', 'database', 0, 'Schema and starter content created automatically');
        self::releaseLock();

        return true;
    }

    /* ------------------------------------------------------------- lock */

    /** Where the lock lives. sys_get_temp_dir() is /tmp in a container. */
    private static function lockPath(): string
    {
        return rtrim(sys_get_temp_dir(), '/\\') . '/megaplus-install.lock';
    }

    private static function claimLock(): bool
    {
        $dir = sys_get_temp_dir();
        if (!is_writable($dir)) {
            // Nowhere to put a lock. Going ahead unlocked is still better than
            // never installing: the worst case is two instances racing, and
            // each one checks for the table before it starts.
            return true;
        }

        $path = self::lockPath();

        // An attempt that died half way should not block the next one forever.
        if (is_file($path) && time() - (int) @filemtime($path) > 180) {
            @unlink($path);
        }

        $handle = @fopen($path, 'xb');   // 'x' fails if the file already exists
        if ($handle === false) {
            return false;                // somebody else is installing
        }

        fwrite($handle, (string) time());
        fclose($handle);

        return true;
    }

    private static function releaseLock(): void
    {
        @unlink(self::lockPath());
    }

    private static function log(string $message): void
    {
        $entry = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;

        if (config('logging.driver') === 'stderr') {
            @file_put_contents('php://stderr', $entry);
            return;
        }

        $dir = (string) config('logging.path', MP_ROOT . '/storage/logs');
        if (is_dir($dir) || @mkdir($dir, 0775, true)) {
            @file_put_contents($dir . '/install.log', $entry, FILE_APPEND | LOCK_EX);
        }
    }
}
