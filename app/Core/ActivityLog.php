<?php

declare(strict_types=1);

namespace App\Core;

/** Audit trail for staff actions in the dashboard. */
final class ActivityLog
{
    public static function record(string $action, string $entity = '', int $entityId = 0, string $detail = ''): void
    {
        try {
            if (!Database::tableExists('activity_log')) {
                return;
            }
            Database::insert('activity_log', [
                'user_id'    => Auth::id() ?: null,
                'user_name'  => Auth::user()['name'] ?? 'system',
                'action'     => $action,
                'entity'     => $entity,
                'entity_id'  => $entityId ?: null,
                'detail'     => mb_substr($detail, 0, 500),
                'ip'         => self::ip(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // Logging must never break a request.
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function recent(int $limit = 20): array
    {
        try {
            return Database::select(
                'SELECT * FROM activity_log ORDER BY id DESC LIMIT ' . max(1, min(200, $limit))
            );
        } catch (\Throwable) {
            return [];
        }
    }

    public static function ip(): string
    {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
            $value = $_SERVER[$key] ?? '';
            if ($value === '') {
                continue;
            }
            $ip = trim(explode(',', (string) $value)[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
        return '';
    }
}
