<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User extends Model
{
    protected static string $table = 'users';
    protected static string $orderBy = 'name ASC';

    public static function findByEmail(string $email): ?array
    {
        return Database::selectOne(
            'SELECT * FROM users WHERE LOWER(email) = LOWER(?)',
            [trim($email)]
        );
    }

    public static function emailTaken(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(?)';
        $bindings = [trim($email)];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $bindings[] = $ignoreId;
        }
        return (int) Database::scalar($sql, $bindings) > 0;
    }

    public static function active(): array
    {
        return self::all(['status' => 'active'], 'name ASC');
    }

    /** id => name, for the "assigned to" dropdown. */
    public static function assignableOptions(): array
    {
        $out = [0 => 'Unassigned'];
        foreach (self::active() as $user) {
            $out[(int) $user['id']] = (string) $user['name'];
        }
        return $out;
    }

    public static function createStaff(array $data, string $password): int
    {
        return self::create([
            'name'          => (string) $data['name'],
            'email'         => strtolower(trim((string) $data['email'])),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => (string) ($data['role'] ?? 'consultant'),
            'phone'         => (string) ($data['phone'] ?? ''),
            'status'        => (string) ($data['status'] ?? 'active'),
        ]);
    }

    public static function setPassword(int $id, string $password): void
    {
        self::update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    /** Password strength gate used by both the staff form and the profile screen. */
    public static function passwordProblem(string $password): ?string
    {
        if (mb_strlen($password) < 10) {
            return 'Use at least 10 characters.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return 'Mix letters and numbers.';
        }
        $weak = ['password', '12345678', 'megaplus', 'qwerty', 'admin123'];
        foreach ($weak as $candidate) {
            if (stripos($password, $candidate) !== false) {
                return 'That password is too easy to guess.';
            }
        }
        return null;
    }
}
