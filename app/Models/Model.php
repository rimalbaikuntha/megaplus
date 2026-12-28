<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Minimal active-record-ish base: enough querying for a content site,
 * no magic, no ORM weight.
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $orderBy = 'id DESC';
    /** Columns stored as JSON text. */
    protected static array $jsonColumns = [];

    public static function table(): string
    {
        return static::$table;
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(array $where = [], ?string $orderBy = null, ?int $limit = null, int $offset = 0): array
    {
        [$clause, $bindings] = self::buildWhere($where);
        $sql = 'SELECT * FROM ' . Database::quote(static::$table) . $clause
            . ' ORDER BY ' . ($orderBy ?? static::$orderBy);
        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(0, $limit) . ' OFFSET ' . max(0, $offset);
        }
        return array_map([static::class, 'hydrate'], Database::select($sql, $bindings));
    }

    public static function find(int $id): ?array
    {
        $row = Database::selectOne(
            'SELECT * FROM ' . Database::quote(static::$table) . ' WHERE id = ?',
            [$id]
        );
        return $row ? static::hydrate($row) : null;
    }

    public static function findBy(string $column, mixed $value): ?array
    {
        $row = Database::selectOne(
            'SELECT * FROM ' . Database::quote(static::$table) . ' WHERE ' . Database::quote($column) . ' = ?',
            [$value]
        );
        return $row ? static::hydrate($row) : null;
    }

    public static function findBySlug(string $slug): ?array
    {
        return static::findBy('slug', $slug);
    }

    public static function count(array $where = []): int
    {
        [$clause, $bindings] = self::buildWhere($where);
        return (int) Database::scalar(
            'SELECT COUNT(*) FROM ' . Database::quote(static::$table) . $clause,
            $bindings
        );
    }

    public static function create(array $data): int
    {
        $data = static::encode($data);
        $data['created_at'] ??= date('Y-m-d H:i:s');
        if (static::hasColumn('updated_at')) {
            $data['updated_at'] ??= date('Y-m-d H:i:s');
        }
        return Database::insert(static::$table, $data);
    }

    public static function update(int $id, array $data): int
    {
        $data = static::encode($data);
        if (static::hasColumn('updated_at')) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        return Database::update(static::$table, $id, $data);
    }

    public static function delete(int $id): int
    {
        return Database::delete(static::$table, $id);
    }

    /** Bump a counter column without a read-modify-write race. */
    public static function increment(int $id, string $column, int $by = 1): void
    {
        try {
            Database::run(
                'UPDATE ' . Database::quote(static::$table) . ' SET ' . Database::quote($column)
                . ' = COALESCE(' . Database::quote($column) . ', 0) + ? WHERE id = ?',
                [$by, $id]
            );
        } catch (\Throwable) {
            // non-critical
        }
    }

    /** Make a slug that is not already taken. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = slugify($text);
        $slug = $base;
        $n = 2;
        while (true) {
            $sql = 'SELECT COUNT(*) FROM ' . Database::quote(static::$table) . ' WHERE slug = ?';
            $bindings = [$slug];
            if ($ignoreId !== null) {
                $sql .= ' AND id <> ?';
                $bindings[] = $ignoreId;
            }
            if ((int) Database::scalar($sql, $bindings) === 0) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }

    /* ---------------------------------------------------------- internals */

    /** @return array{0:string, 1:array<int, mixed>} */
    protected static function buildWhere(array $where): array
    {
        if ($where === []) {
            return ['', []];
        }
        $parts = [];
        $bindings = [];
        foreach ($where as $column => $value) {
            if (is_int($column) && is_string($value)) {   // raw fragment
                $parts[] = $value;
                continue;
            }
            if (is_array($value)) {
                if ($value === []) {
                    $parts[] = '1 = 0';
                    continue;
                }
                $parts[] = Database::quote((string) $column) . ' IN (' . implode(', ', array_fill(0, count($value), '?')) . ')';
                array_push($bindings, ...array_values($value));
                continue;
            }
            if ($value === null) {
                $parts[] = Database::quote((string) $column) . ' IS NULL';
                continue;
            }
            $parts[] = Database::quote((string) $column) . ' = ?';
            $bindings[] = $value;
        }
        return [' WHERE ' . implode(' AND ', $parts), $bindings];
    }

    protected static function hydrate(array $row): array
    {
        foreach (static::$jsonColumns as $column) {
            if (array_key_exists($column, $row)) {
                $row[$column] = json_col($row[$column]);
            }
        }
        return $row;
    }

    protected static function encode(array $data): array
    {
        foreach (static::$jsonColumns as $column) {
            if (!array_key_exists($column, $data) || !is_array($data[$column])) {
                continue;
            }

            $value = array_filter(
                $data[$column],
                static fn ($v) => $v !== '' && $v !== null && $v !== []
            );

            // Lists (highlights, tags, gallery) are re-indexed so they stay JSON
            // arrays; maps (an inquiry payload) must keep their keys.
            if (array_is_list($data[$column])) {
                $value = array_values($value);
            }

            $data[$column] = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        return $data;
    }

    protected static function hasColumn(string $column): bool
    {
        static $cache = [];
        $table = static::$table;
        if (!isset($cache[$table])) {
            try {
                $cache[$table] = Database::isMysql()
                    ? array_column(Database::select('SHOW COLUMNS FROM ' . Database::quote($table)), 'Field')
                    : array_column(Database::select('PRAGMA table_info(' . Database::quote($table) . ')'), 'name');
            } catch (\Throwable) {
                $cache[$table] = [];
            }
        }
        return in_array($column, $cache[$table], true);
    }
}
