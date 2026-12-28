<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;

/**
 * Thin PDO wrapper. Speaks SQLite and MySQL so the same models run on a local
 * box with no database server and on shared hosting with MySQL.
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static string $driver = 'sqlite';

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $driver = (string) config('database.driver', 'sqlite');
        self::$driver = $driver;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            if ($driver === 'mysql') {
                $cfg = (array) config('database.mysql');
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $cfg['host'], $cfg['port'], $cfg['database'], $cfg['charset']
                );

                // Managed MySQL (TiDB Cloud, Aiven, Azure…) only accepts TLS.
                if (!empty($cfg['ssl'])) {
                    $ca = (string) ($cfg['ssl_ca'] ?? '');
                    if ($ca === '') {
                        // Containers keep the trust store in one of these places.
                        foreach ([
                            '/etc/ssl/certs/ca-certificates.crt',
                            '/etc/ssl/cert.pem',
                            '/etc/pki/tls/certs/ca-bundle.crt',
                        ] as $candidate) {
                            if (is_readable($candidate)) {
                                $ca = $candidate;
                                break;
                            }
                        }
                    }
                    if ($ca !== '') {
                        $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
                    }
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = (bool) ($cfg['ssl_verify'] ?? true);
                }

                self::$pdo = new PDO($dsn, (string) $cfg['username'], (string) $cfg['password'], $options);
                self::$pdo->exec("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
            } else {
                $path = (string) config('database.sqlite.path');
                $dir  = dirname($path);
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                self::$pdo = new PDO('sqlite:' . $path, null, null, $options);
                self::$pdo->exec('PRAGMA foreign_keys = ON');
                self::$pdo->exec('PRAGMA journal_mode = WAL');
                self::$pdo->exec('PRAGMA busy_timeout = 5000');
            }
        } catch (PDOException $e) {
            if (config('app.debug')) {
                throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
            }
            throw new RuntimeException('The site database is unavailable. Please try again shortly.', 0, $e);
        }

        return self::$pdo;
    }

    public static function driver(): string
    {
        self::connection();
        return self::$driver;
    }

    public static function isMysql(): bool
    {
        return self::driver() === 'mysql';
    }

    public static function run(string $sql, array $bindings = []): PDOStatement
    {
        $statement = self::connection()->prepare($sql);
        foreach ($bindings as $key => $value) {
            $param = is_int($key) ? $key + 1 : (str_starts_with((string) $key, ':') ? $key : ':' . $key);
            $type = match (true) {
                is_int($value)  => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_INT,
                is_null($value) => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };
            $statement->bindValue($param, is_bool($value) ? (int) $value : $value, $type);
        }
        $statement->execute();
        return $statement;
    }

    /** @return array<int, array<string, mixed>> */
    public static function select(string $sql, array $bindings = []): array
    {
        return self::run($sql, $bindings)->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function selectOne(string $sql, array $bindings = []): ?array
    {
        $row = self::run($sql, $bindings)->fetch();
        return $row === false ? null : $row;
    }

    public static function scalar(string $sql, array $bindings = []): mixed
    {
        $value = self::run($sql, $bindings)->fetchColumn();
        return $value === false ? null : $value;
    }

    public static function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            self::quote($table),
            implode(', ', array_map([self::class, 'quote'], $columns)),
            implode(', ', array_map(static fn ($c) => ':' . $c, $columns))
        );
        self::run($sql, $data);
        return (int) self::connection()->lastInsertId();
    }

    public static function update(string $table, int|string $id, array $data, string $key = 'id'): int
    {
        if ($data === []) {
            return 0;
        }
        $sets = implode(', ', array_map(static fn ($c) => self::quote($c) . ' = :' . $c, array_keys($data)));
        $sql  = sprintf('UPDATE %s SET %s WHERE %s = :__id', self::quote($table), $sets, self::quote($key));
        return self::run($sql, $data + ['__id' => $id])->rowCount();
    }

    public static function delete(string $table, int|string $id, string $key = 'id'): int
    {
        $sql = sprintf('DELETE FROM %s WHERE %s = :id', self::quote($table), self::quote($key));
        return self::run($sql, ['id' => $id])->rowCount();
    }

    /** Identifier quoting that works on both drivers. */
    public static function quote(string $identifier): string
    {
        $identifier = preg_replace('/[^A-Za-z0-9_]/', '', $identifier) ?? '';
        return self::isMysql() ? '`' . $identifier . '`' : '"' . $identifier . '"';
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /** @var array<string, bool> */
    private static array $tableCache = [];

    public static function tableExists(string $table): bool
    {
        if (isset(self::$tableCache[$table])) {
            return self::$tableCache[$table];
        }
        return self::$tableCache[$table] = self::lookUpTable($table);
    }

    private static function lookUpTable(string $table): bool
    {
        try {
            if (self::isMysql()) {
                return (bool) self::scalar(
                    'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?',
                    [$table]
                );
            }
            return (bool) self::scalar(
                "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = ?",
                [$table]
            );
        } catch (\Throwable) {
            return false;
        }
    }

    /** Case-insensitive LIKE that behaves the same on both drivers. */
    public static function likeOperator(): string
    {
        return self::isMysql() ? 'LIKE' : 'LIKE';
    }
}
