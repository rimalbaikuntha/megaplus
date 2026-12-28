<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Subscriber extends Model
{
    protected static string $table = 'subscribers';
    protected static string $orderBy = 'id DESC';

    /** @return array{ok:bool, message:string} */
    public static function subscribe(string $email, string $name = '', string $source = 'footer'): array
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Please enter a valid email address.'];
        }

        $existing = Database::selectOne('SELECT id, status FROM subscribers WHERE email = ?', [$email]);
        if ($existing) {
            if (($existing['status'] ?? '') !== 'subscribed') {
                self::update((int) $existing['id'], ['status' => 'subscribed']);
            }
            return ['ok' => true, 'message' => __('newsletter.success')];
        }

        self::create([
            'email'      => $email,
            'name'       => mb_substr($name, 0, 120),
            'status'     => 'subscribed',
            'source'     => $source,
            'token'      => bin2hex(random_bytes(16)),
            'ip'         => \App\Core\ActivityLog::ip(),
            'locale'     => \App\Core\Lang::locale(),
        ]);

        return ['ok' => true, 'message' => __('newsletter.success')];
    }

    public static function unsubscribe(string $token): bool
    {
        $row = self::findBy('token', $token);
        if (!$row) {
            return false;
        }
        self::update((int) $row['id'], ['status' => 'unsubscribed']);
        return true;
    }

    public static function activeCount(): int
    {
        return self::count(['status' => 'subscribed']);
    }
}
