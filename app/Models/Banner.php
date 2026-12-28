<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Banner extends Model
{
    protected static string $table = 'banners';
    protected static string $orderBy = 'sort_order ASC, id DESC';

    public const PLACEMENTS = [
        'hero'            => 'Homepage hero slide',
        'home_strip'      => 'Homepage promo strip',
        'packages_top'    => 'Packages page banner',
        'destinations_top'=> 'Destinations page banner',
        'sidebar'         => 'Blog sidebar',
        'announcement'    => 'Site-wide announcement bar',
    ];

    /** Active banners for a placement, respecting the schedule window. */
    public static function active(string $placement, int $limit = 5): array
    {
        $now = date('Y-m-d H:i:s');
        return array_map([self::class, 'hydrate'], Database::select(
            "SELECT * FROM banners
             WHERE placement = ? AND status = 'active'
               AND (starts_at IS NULL OR starts_at = '' OR starts_at <= ?)
               AND (ends_at   IS NULL OR ends_at   = '' OR ends_at   >= ?)
             ORDER BY sort_order ASC, id DESC LIMIT " . max(1, min(20, $limit)),
            [$placement, $now, $now]
        ));
    }

    public static function announcement(): ?array
    {
        return self::active('announcement', 1)[0] ?? null;
    }

    public static function placementLabel(?string $key): string
    {
        return self::PLACEMENTS[(string) $key] ?? 'Banner';
    }
}
