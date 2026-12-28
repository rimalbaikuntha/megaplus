<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Testimonial extends Model
{
    protected static string $table = 'testimonials';
    protected static string $orderBy = 'featured DESC, sort_order ASC, id DESC';

    public static function approved(int $limit = 8): array
    {
        return self::all(['status' => 'approved'], 'featured DESC, sort_order ASC, id DESC', $limit);
    }

    public static function forPackage(int $packageId, int $limit = 4): array
    {
        return self::all(['status' => 'approved', 'package_id' => $packageId], 'sort_order ASC, id DESC', $limit);
    }

    public static function forDestination(int $destinationId, int $limit = 3): array
    {
        return self::all(['status' => 'approved', 'destination_id' => $destinationId], 'sort_order ASC, id DESC', $limit);
    }

    public static function averageRating(): float
    {
        $value = Database::scalar("SELECT AVG(rating) FROM testimonials WHERE status = 'approved'");
        return $value === null ? 0.0 : round((float) $value, 1);
    }

    public static function approvedCount(): int
    {
        return self::count(['status' => 'approved']);
    }

    /** Initials for the monogram avatar used when there is no photo. */
    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last  = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';
        return mb_strtoupper($first . $last);
    }

    /** Stable accent colour per reviewer so the wall looks designed, not random. */
    public static function avatarTone(string $name): int
    {
        return (int) (hexdec(substr(md5($name), 0, 4)) % 6) + 1;
    }
}
