<?php

declare(strict_types=1);

namespace App\Core;

/** Per-session CSRF token. */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function check(?string $token = null): bool
    {
        $token ??= (string) ($_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $stored = (string) ($_SESSION['_csrf'] ?? '');
        return $stored !== '' && $token !== '' && hash_equals($stored, $token);
    }

    /** Verify or abort the request. */
    public static function verify(): void
    {
        if (self::check()) {
            return;
        }
        if (is_ajax()) {
            json_response([
                'ok'      => false,
                'message' => 'Your session expired. Please refresh the page and try again.',
            ], 419);
        }
        http_response_code(419);
        echo 'Your session expired. Please go back, refresh the page and try again.';
        exit;
    }

    public static function rotate(): void
    {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
}
