<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use SessionHandlerInterface;
use SessionIdInterface;
use SessionUpdateTimestampHandlerInterface;

/**
 * Sessions kept in the database instead of in files.
 *
 * PHP's own session files live on local disk, which is fine on one server and
 * useless on a host that runs several short-lived containers: a visitor signs
 * in on one instance and the next request lands on another that has never
 * heard of them, so logins drop and every form fails its CSRF check. One row
 * per session fixes that, at the cost of two small queries per request.
 */
final class SessionStore implements SessionHandlerInterface, SessionIdInterface, SessionUpdateTimestampHandlerInterface
{
    private const TABLE = 'sessions';

    /** Install the handler. Returns false if the table is missing, so the caller can fall back. */
    public static function register(): bool
    {
        if (!Database::tableExists(self::TABLE)) {
            return false;
        }

        $handler = new self();
        return session_set_save_handler($handler, true);
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function create_sid(): string
    {
        return bin2hex(random_bytes(26));
    }

    public function read(string $id): string|false
    {
        $row = Database::selectOne(
            'SELECT payload FROM ' . self::TABLE . ' WHERE id = ? AND expires_at > ?',
            [$id, time()]
        );

        return $row === null ? '' : (string) $row['payload'];
    }

    public function write(string $id, string $data): bool
    {
        // An empty session is not worth a row: every crawler that touches the
        // site would otherwise leave one behind.
        if ($data === '') {
            return true;
        }

        $lifetime = (int) config('security.session_lifetime', 7200);
        $now      = time();

        $updated = Database::run(
            'UPDATE ' . self::TABLE . ' SET payload = ?, expires_at = ?, updated_at = ? WHERE id = ?',
            [$data, $now + $lifetime, date('Y-m-d H:i:s', $now), $id]
        )->rowCount();

        if ($updated > 0) {
            return true;
        }

        try {
            Database::insert(self::TABLE, [
                'id'         => $id,
                'payload'    => $data,
                'expires_at' => $now + $lifetime,
                'ip'         => substr(ActivityLog::ip(), 0, 45),
                'created_at' => date('Y-m-d H:i:s', $now),
                'updated_at' => date('Y-m-d H:i:s', $now),
            ]);
        } catch (\Throwable) {
            // A parallel request created the row first: its copy is as good as ours.
            return true;
        }

        return true;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        Database::run(
            'UPDATE ' . self::TABLE . ' SET expires_at = ? WHERE id = ?',
            [time() + (int) config('security.session_lifetime', 7200), $id]
        );
        return true;
    }

    public function validateId(string $id): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9,\-]{22,128}$/', $id);
    }

    public function destroy(string $id): bool
    {
        Database::run('DELETE FROM ' . self::TABLE . ' WHERE id = ?', [$id]);
        return true;
    }

    public function gc(int $maxLifetime): int|false
    {
        // Sweep on roughly one request in fifty; there is no cron on a
        // serverless host, and expired rows are already ignored by read().
        if (random_int(1, 50) !== 1) {
            return 0;
        }

        return Database::run(
            'DELETE FROM ' . self::TABLE . ' WHERE expires_at < ?',
            [time()]
        )->rowCount();
    }
}
