<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Destination extends Model
{
    protected static string $table = 'destinations';
    protected static string $orderBy = 'sort_order ASC, name ASC';
    protected static array $jsonColumns = ['gallery', 'highlights', 'tags'];

    public const REGIONS = [
        'nepal'         => 'Nepal',
        'india'         => 'India',
        'thailand'      => 'Thailand',
        'dubai'         => 'Dubai & UAE',
        'malaysia'      => 'Malaysia',
        'singapore'     => 'Singapore',
        'europe'        => 'Europe',
        'maldives'      => 'Maldives',
        'international' => 'Other International',
    ];

    /** @return array<int, array<string, mixed>> */
    public static function published(?string $region = null, ?int $limit = null, int $offset = 0): array
    {
        $where = ['status' => 'published'];
        if ($region !== null && $region !== '' && $region !== 'all') {
            $where['region'] = $region;
        }
        return self::all($where, 'sort_order ASC, name ASC', $limit, $offset);
    }

    public static function featured(int $limit = 8): array
    {
        return self::all(['status' => 'published', 'featured' => 1], 'sort_order ASC, name ASC', $limit);
    }

    public static function publishedSlug(string $slug): ?array
    {
        $row = Database::selectOne(
            'SELECT * FROM destinations WHERE slug = ? AND status = ?',
            [$slug, 'published']
        );
        return $row ? self::hydrate($row) : null;
    }

    /** Region facets with counts, for the destinations filter bar. */
    public static function regionCounts(): array
    {
        $rows = Database::select(
            "SELECT region, COUNT(*) AS c FROM destinations WHERE status = 'published' GROUP BY region"
        );
        $counts = [];
        foreach ($rows as $row) {
            $counts[(string) $row['region']] = (int) $row['c'];
        }
        return $counts;
    }

    public static function search(string $term, int $limit = 8): array
    {
        $like = '%' . $term . '%';
        return array_map([self::class, 'hydrate'], Database::select(
            "SELECT * FROM destinations
             WHERE status = 'published'
               AND (LOWER(name) LIKE LOWER(?) OR LOWER(country) LIKE LOWER(?) OR LOWER(city) LIKE LOWER(?) OR LOWER(summary) LIKE LOWER(?))
             ORDER BY featured DESC, sort_order ASC LIMIT " . max(1, min(50, $limit)),
            [$like, $like, $like, $like]
        ));
    }

    /** Lightweight list for <select> and autocomplete. */
    public static function options(): array
    {
        $rows = Database::select(
            "SELECT id, name, country, slug FROM destinations WHERE status = 'published' ORDER BY country ASC, name ASC"
        );
        $out = [];
        foreach ($rows as $row) {
            $out[(int) $row['id']] = $row['name'] . ', ' . $row['country'];
        }
        return $out;
    }

    public static function names(): array
    {
        return array_values(array_map(
            static fn ($r) => $r['name'] . ', ' . $r['country'],
            Database::select("SELECT name, country FROM destinations WHERE status = 'published' ORDER BY name ASC")
        ));
    }

    public static function regionLabel(?string $region): string
    {
        return self::REGIONS[(string) $region] ?? 'International';
    }

    /** Cheapest package price for a destination, used on the cards. */
    public static function priceFrom(int $destinationId): ?float
    {
        $value = Database::scalar(
            "SELECT MIN(price) FROM packages WHERE destination_id = ? AND status = 'published'",
            [$destinationId]
        );
        return $value === null ? null : (float) $value;
    }
}
