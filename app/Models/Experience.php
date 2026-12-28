<?php

declare(strict_types=1);

namespace App\Models;

final class Experience extends Model
{
    protected static string $table = 'experiences';
    protected static string $orderBy = 'sort_order ASC, id ASC';
    protected static array $jsonColumns = ['highlights', 'destinations'];

    public static function published(?int $limit = null): array
    {
        return self::all(['status' => 'published'], 'sort_order ASC, id ASC', $limit);
    }

    public static function publishedSlug(string $slug): ?array
    {
        $row = self::findBySlug($slug);
        return ($row && ($row['status'] ?? '') === 'published') ? $row : null;
    }

    public static function options(): array
    {
        $out = [];
        foreach (self::published() as $row) {
            $out[(string) $row['slug']] = (string) $row['title'];
        }
        return $out;
    }
}
