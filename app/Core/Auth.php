<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/**
 * Staff authentication for the admin dashboard, with role-based permissions
 * and throttled login attempts.
 */
final class Auth
{
    private const KEY = '_admin_user';

    /** role => permissions. '*' means everything. */
    public const ROLES = [
        'admin' => [
            'label'       => 'Administrator',
            'description' => 'Full access, including staff accounts and settings.',
            'permissions' => ['*'],
        ],
        'manager' => [
            'label'       => 'Travel Manager',
            'description' => 'Manages content, packages, pricing and inquiries.',
            'permissions' => [
                'dashboard', 'destinations', 'packages', 'experiences', 'inquiries',
                'testimonials', 'blog', 'banners', 'subscribers', 'media', 'analytics', 'export',
            ],
        ],
        'consultant' => [
            'label'       => 'Travel Consultant',
            'description' => 'Works the inquiry pipeline; read-only on content.',
            'permissions' => ['dashboard', 'inquiries', 'export'],
        ],
        'editor' => [
            'label'       => 'Content Editor',
            'description' => 'Writes blog posts and manages testimonials and banners.',
            'permissions' => ['dashboard', 'blog', 'testimonials', 'banners', 'media'],
        ],
    ];

    public static function attempt(string $email, string $password): bool
    {
        if (self::throttled($email)) {
            return false;
        }

        $user = User::findByEmail($email);
        if (!$user || ($user['status'] ?? '') !== 'active' || !password_verify($password, (string) $user['password_hash'])) {
            self::recordFailure($email);
            return false;
        }

        // Transparently upgrade legacy hashes.
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            User::update((int) $user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        self::clearFailures($email);
        session_regenerate_id(true);
        Csrf::rotate();

        $_SESSION[self::KEY] = [
            'id'    => (int) $user['id'],
            'name'  => (string) $user['name'],
            'email' => (string) $user['email'],
            'role'  => (string) $user['role'],
        ];

        User::update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        ActivityLog::record('login', 'user', (int) $user['id'], 'Signed in to the dashboard');

        return true;
    }

    public static function logout(): void
    {
        if (self::check()) {
            ActivityLog::record('logout', 'user', self::id(), 'Signed out');
        }
        unset($_SESSION[self::KEY]);
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return isset($_SESSION[self::KEY]['id']);
    }

    /** @return array{id:int,name:string,email:string,role:string}|null */
    public static function user(): ?array
    {
        return $_SESSION[self::KEY] ?? null;
    }

    public static function id(): int
    {
        return (int) ($_SESSION[self::KEY]['id'] ?? 0);
    }

    public static function role(): string
    {
        return (string) ($_SESSION[self::KEY]['role'] ?? '');
    }

    public static function roleLabel(): string
    {
        return self::ROLES[self::role()]['label'] ?? 'Staff';
    }

    public static function can(string $permission): bool
    {
        if (!self::check()) {
            return false;
        }
        $permissions = self::ROLES[self::role()]['permissions'] ?? [];
        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    /* ------------------------------------------------------- throttling */

    private static function bucket(string $email): string
    {
        return 'login:' . strtolower(trim($email));
    }

    public static function throttled(string $email): bool
    {
        $entry = $_SESSION[self::bucket($email)] ?? null;
        if (!$entry) {
            return false;
        }
        $max     = (int) config('security.login_max_attempts', 6);
        $lockout = (int) config('security.login_lockout', 900);

        if (($entry['count'] ?? 0) >= $max && (time() - (int) ($entry['at'] ?? 0)) < $lockout) {
            return true;
        }
        if ((time() - (int) ($entry['at'] ?? 0)) >= $lockout) {
            unset($_SESSION[self::bucket($email)]);
        }
        return false;
    }

    public static function secondsUntilUnlock(string $email): int
    {
        $entry = $_SESSION[self::bucket($email)] ?? null;
        if (!$entry) {
            return 0;
        }
        $remaining = (int) config('security.login_lockout', 900) - (time() - (int) $entry['at']);
        return max(0, $remaining);
    }

    private static function recordFailure(string $email): void
    {
        $key = self::bucket($email);
        $entry = $_SESSION[$key] ?? ['count' => 0, 'at' => time()];
        $entry['count'] = (int) $entry['count'] + 1;
        $entry['at']    = time();
        $_SESSION[$key] = $entry;
    }

    private static function clearFailures(string $email): void
    {
        unset($_SESSION[self::bucket($email)]);
    }
}
