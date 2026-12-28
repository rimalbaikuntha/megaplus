<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Package extends Model
{
    protected static string $table = 'packages';
    protected static string $orderBy = 'featured DESC, sort_order ASC, id DESC';
    protected static array $jsonColumns = ['gallery', 'itinerary', 'inclusions', 'exclusions', 'faqs', 'highlights', 'tags'];

    public const CATEGORIES = [
        'domestic'     => ['label' => 'Domestic Tours',        'icon' => 'mountain',  'blurb' => 'Nepal, end to end — from Himalayan trails to jungle lodges.'],
        'international'=> ['label' => 'International Holidays','icon' => 'globe',     'blurb' => 'Asia, the Gulf and Europe, planned from Kathmandu.'],
        'honeymoon'    => ['label' => 'Honeymoon',             'icon' => 'heart',     'blurb' => 'Private transfers, quiet resorts, nothing to organise.'],
        'family'       => ['label' => 'Family Vacations',      'icon' => 'family',    'blurb' => 'Paced for children and grandparents alike.'],
        'adventure'    => ['label' => 'Adventure Tours',       'icon' => 'compass',   'blurb' => 'Trekking, rafting, paragliding and high passes.'],
        'group'        => ['label' => 'Group Tours',           'icon' => 'group',     'blurb' => 'Fixed departures with a Nepali tour leader.'],
        'corporate'    => ['label' => 'Corporate Travel',      'icon' => 'briefcase', 'blurb' => 'MICE, incentives and managed business travel.'],
        'pilgrimage'   => ['label' => 'Religious & Pilgrimage','icon' => 'temple',    'blurb' => 'Muktinath, Kailash, Char Dham, Buddhist circuits.'],
        'luxury'       => ['label' => 'Luxury Travel',         'icon' => 'diamond',   'blurb' => 'Five-star stays, private guides, seamless logistics.'],
        'budget'       => ['label' => 'Budget Friendly',       'icon' => 'wallet',    'blurb' => 'Honest, well-run trips that respect a tight budget.'],
    ];

    public const DIFFICULTIES = ['easy' => 'Easy', 'moderate' => 'Moderate', 'challenging' => 'Challenging', 'strenuous' => 'Strenuous'];

    public static function publishedSlug(string $slug): ?array
    {
        $row = Database::selectOne("SELECT * FROM packages WHERE slug = ? AND status = 'published'", [$slug]);
        return $row ? self::hydrate($row) : null;
    }

    public static function featured(int $limit = 6): array
    {
        return self::all(['status' => 'published', 'featured' => 1], 'sort_order ASC, id DESC', $limit);
    }

    public static function trending(int $limit = 8): array
    {
        return self::all(['status' => 'published', 'trending' => 1], 'views DESC, id DESC', $limit);
    }

    public static function deals(int $limit = 6): array
    {
        $today = date('Y-m-d');
        return array_map([self::class, 'hydrate'], Database::select(
            "SELECT * FROM packages
             WHERE status = 'published' AND discount_percent > 0
               AND (valid_until IS NULL OR valid_until = '' OR valid_until >= ?)
             ORDER BY discount_percent DESC, id DESC LIMIT " . max(1, min(24, $limit)),
            [$today]
        ));
    }

    public static function byDestination(int $destinationId, int $limit = 12, ?int $excludeId = null): array
    {
        $sql = "SELECT * FROM packages WHERE destination_id = ? AND status = 'published'";
        $bindings = [$destinationId];
        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $bindings[] = $excludeId;
        }
        $sql .= ' ORDER BY featured DESC, price ASC LIMIT ' . max(1, min(50, $limit));
        return array_map([self::class, 'hydrate'], Database::select($sql, $bindings));
    }

    public static function byCategory(string $category, int $limit = 12): array
    {
        return self::all(['status' => 'published', 'category' => $category], 'featured DESC, price ASC', $limit);
    }

    /**
     * The main catalogue query: filters, sorting and pagination in one place.
     *
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public static function filter(array $filters, int $perPage = 9, int $page = 1): array
    {
        $where = ["status = 'published'"];
        $bindings = [];

        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $where[] = 'category = ?';
            $bindings[] = $filters['category'];
        }

        if (!empty($filters['destination_id'])) {
            $where[] = 'destination_id = ?';
            $bindings[] = (int) $filters['destination_id'];
        }

        if (!empty($filters['region']) && $filters['region'] !== 'all') {
            $where[] = 'destination_id IN (SELECT id FROM destinations WHERE region = ?)';
            $bindings[] = $filters['region'];
        }

        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $where[] = '(LOWER(title) LIKE LOWER(?) OR LOWER(summary) LIKE LOWER(?) OR LOWER(subtitle) LIKE LOWER(?) OR LOWER(location_label) LIKE LOWER(?))';
            array_push($bindings, $like, $like, $like, $like);
        }

        if (!empty($filters['price_max'])) {
            $where[] = 'price <= ?';
            $bindings[] = (float) $filters['price_max'];
        }
        if (!empty($filters['price_min'])) {
            $where[] = 'price >= ?';
            $bindings[] = (float) $filters['price_min'];
        }

        if (!empty($filters['duration'])) {
            match ($filters['duration']) {
                'short'  => $where[] = 'duration_days <= 4',
                'medium' => $where[] = 'duration_days BETWEEN 5 AND 8',
                'long'   => $where[] = 'duration_days BETWEEN 9 AND 14',
                'epic'   => $where[] = 'duration_days >= 15',
                default  => null,
            };
        }

        if (!empty($filters['difficulty']) && $filters['difficulty'] !== 'all') {
            $where[] = 'difficulty = ?';
            $bindings[] = $filters['difficulty'];
        }

        if (!empty($filters['deals'])) {
            $where[] = 'discount_percent > 0';
        }

        $clause = ' WHERE ' . implode(' AND ', $where);

        $order = match ($filters['sort'] ?? 'recommended') {
            'price_low'  => 'price ASC',
            'price_high' => 'price DESC',
            'duration'   => 'duration_days ASC',
            'rating'     => 'rating DESC, reviews_count DESC',
            'popular'    => 'views DESC, reviews_count DESC',
            'newest'     => 'id DESC',
            default      => 'featured DESC, trending DESC, sort_order ASC, id DESC',
        };

        $total = (int) Database::scalar('SELECT COUNT(*) FROM packages' . $clause, $bindings);

        $perPage = max(1, min(48, $perPage));
        $page    = max(1, $page);
        $offset  = ($page - 1) * $perPage;

        $items = Database::select(
            'SELECT * FROM packages' . $clause . ' ORDER BY ' . $order . " LIMIT {$perPage} OFFSET {$offset}",
            $bindings
        );

        return ['items' => array_map([self::class, 'hydrate'], $items), 'total' => $total];
    }

    /** Related trips: same destination first, then same category. */
    public static function related(array $package, int $limit = 3): array
    {
        $items = self::byDestination((int) ($package['destination_id'] ?? 0), $limit, (int) $package['id']);
        if (count($items) >= $limit) {
            return array_slice($items, 0, $limit);
        }
        $seen = array_column($items, 'id');
        $seen[] = (int) $package['id'];
        $placeholders = implode(',', array_fill(0, count($seen), '?'));
        $extra = Database::select(
            "SELECT * FROM packages WHERE status = 'published' AND category = ? AND id NOT IN ({$placeholders})
             ORDER BY featured DESC, rating DESC LIMIT " . ($limit - count($items)),
            array_merge([(string) $package['category']], $seen)
        );
        return array_merge($items, array_map([self::class, 'hydrate'], $extra));
    }

    /** Smart recommendations from a visitor's search intent. */
    public static function recommend(array $signals, int $limit = 3): array
    {
        $filters = [
            'category'  => $signals['category'] ?? null,
            'region'    => $signals['region'] ?? null,
            'q'         => $signals['q'] ?? null,
            'price_max' => $signals['budget'] ?? null,
        ];
        $result = self::filter(array_filter($filters), $limit, 1);
        if ($result['items'] !== []) {
            return $result['items'];
        }
        // Nothing matched that tightly — fall back to best sellers.
        return self::featured($limit);
    }

    public static function priceRange(): array
    {
        $row = Database::selectOne("SELECT MIN(price) AS lo, MAX(price) AS hi FROM packages WHERE status = 'published'");
        return [
            'min' => (float) ($row['lo'] ?? 0),
            'max' => (float) ($row['hi'] ?? 500000),
        ];
    }

    public static function categoryCounts(): array
    {
        $rows = Database::select("SELECT category, COUNT(*) AS c FROM packages WHERE status = 'published' GROUP BY category");
        $out = [];
        foreach ($rows as $row) {
            $out[(string) $row['category']] = (int) $row['c'];
        }
        return $out;
    }

    public static function categoryLabel(?string $key): string
    {
        return self::CATEGORIES[(string) $key]['label'] ?? 'Tour Package';
    }

    /** Price after any live discount. */
    public static function effectivePrice(array $package): float
    {
        $price = (float) ($package['price'] ?? 0);
        $discount = (float) ($package['discount_percent'] ?? 0);
        if ($discount <= 0) {
            return $price;
        }
        $validUntil = (string) ($package['valid_until'] ?? '');
        if ($validUntil !== '' && strtotime($validUntil) !== false && strtotime($validUntil) < strtotime('today')) {
            return $price;
        }
        return round($price * (1 - $discount / 100));
    }

    public static function hasLiveDiscount(array $package): bool
    {
        if ((float) ($package['discount_percent'] ?? 0) <= 0) {
            return false;
        }
        $validUntil = (string) ($package['valid_until'] ?? '');
        if ($validUntil === '') {
            return true;
        }
        $ts = strtotime($validUntil);
        return $ts === false || $ts >= strtotime('today');
    }

    public static function search(string $term, int $limit = 8): array
    {
        return self::filter(['q' => $term], $limit, 1)['items'];
    }
}
