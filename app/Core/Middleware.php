<?php

declare(strict_types=1);

namespace App\Core;

final class Middleware
{
    public static function run(string $name): void
    {
        [$name, $param] = array_pad(explode(':', $name, 2), 2, null);

        match ($name) {
            'auth'  => self::auth(),
            'guest' => self::guest(),
            'can'   => self::can((string) $param),
            'csrf'  => Csrf::verify(),
            default => null,
        };
    }

    private static function auth(): void
    {
        if (Auth::check()) {
            return;
        }
        $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? '/admin';
        Flash::add('error', 'Please sign in to continue.');
        redirect('/admin/login');
    }

    private static function guest(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
    }

    private static function can(string $permission): void
    {
        if (Auth::can($permission)) {
            return;
        }
        http_response_code(403);
        View::reset();
        echo View::render('admin/403', [
            'title'      => 'Access denied',
            'permission' => $permission,
        ], 'layouts/admin');
        exit;
    }
}
