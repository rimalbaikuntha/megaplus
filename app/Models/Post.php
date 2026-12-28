<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Post extends Model
{
    protected static string $table = 'posts';
    protected static string $orderBy = 'published_at DESC, id DESC';
    protected static array $jsonColumns = ['tags'];

    public const CATEGORIES = [
        'destination-guides' => 'Destination Guides',
        'visa-information'   => 'Visa Information',
        'travel-tips'        => 'Travel Tips',
        'budget-travel'      => 'Budget Travel',
        'seasonal'           => 'Seasonal Picks',
        'hidden-gems'        => 'Hidden Gems',
        'travel-news'        => 'Travel News',
    ];

    public static function publishedList(?string $category = null, int $perPage = 9, int $page = 1, ?string $q = null): array
    {
        $where = ["status = 'published'", 'published_at <= ?'];
        $bindings = [date('Y-m-d H:i:s')];

        if ($category !== null && $category !== '' && $category !== 'all') {
            $where[] = 'category = ?';
            $bindings[] = $category;
        }
        if ($q !== null && $q !== '') {
            $like = '%' . $q . '%';
            $where[] = '(LOWER(title) LIKE LOWER(?) OR LOWER(excerpt) LIKE LOWER(?) OR LOWER(content) LIKE LOWER(?))';
            array_push($bindings, $like, $like, $like);
        }

        $clause  = ' WHERE ' . implode(' AND ', $where);
        $total   = (int) Database::scalar('SELECT COUNT(*) FROM posts' . $clause, $bindings);
        $perPage = max(1, min(48, $perPage));
        $offset  = (max(1, $page) - 1) * $perPage;

        $items = Database::select(
            'SELECT * FROM posts' . $clause . " ORDER BY featured DESC, published_at DESC LIMIT {$perPage} OFFSET {$offset}",
            $bindings
        );

        return ['items' => array_map([self::class, 'hydrate'], $items), 'total' => $total];
    }

    public static function publishedSlug(string $slug): ?array
    {
        $row = Database::selectOne(
            "SELECT * FROM posts WHERE slug = ? AND status = 'published' AND published_at <= ?",
            [$slug, date('Y-m-d H:i:s')]
        );
        return $row ? self::hydrate($row) : null;
    }

    public static function latest(int $limit = 3): array
    {
        return array_map([self::class, 'hydrate'], Database::select(
            "SELECT * FROM posts WHERE status = 'published' AND published_at <= ?
             ORDER BY published_at DESC LIMIT " . max(1, min(24, $limit)),
            [date('Y-m-d H:i:s')]
        ));
    }

    public static function related(array $post, int $limit = 3): array
    {
        return array_map([self::class, 'hydrate'], Database::select(
            "SELECT * FROM posts WHERE status = 'published' AND id <> ? AND category = ?
             ORDER BY published_at DESC LIMIT " . max(1, min(12, $limit)),
            [(int) $post['id'], (string) $post['category']]
        ));
    }

    public static function categoryCounts(): array
    {
        $rows = Database::select("SELECT category, COUNT(*) AS c FROM posts WHERE status = 'published' GROUP BY category");
        $out = [];
        foreach ($rows as $row) {
            $out[(string) $row['category']] = (int) $row['c'];
        }
        return $out;
    }

    public static function categoryLabel(?string $key): string
    {
        return self::CATEGORIES[(string) $key] ?? 'Travel';
    }

    public static function search(string $term, int $limit = 6): array
    {
        return self::publishedList(null, $limit, 1, $term)['items'];
    }

    /** Rough reading time from the body copy. */
    public static function readingMinutes(string $html): int
    {
        $words = str_word_count(strip_tags($html));
        return max(1, (int) round($words / 220));
    }
}
