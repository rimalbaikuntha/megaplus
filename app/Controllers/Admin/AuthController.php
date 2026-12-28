<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }

        echo View::render('admin/login', [
            'title' => 'Sign in',
            'bare'  => true,
            'email' => str_input('email'),
        ], 'layouts/admin');
    }

    public function login(): void
    {
        Csrf::verify();

        $email    = mb_strtolower(trim(str_input('email')));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Flash::error('Enter your email address and password.');
            redirect('/admin/login?email=' . urlencode($email));
        }

        if (!Auth::attempt($email, $password)) {
            ActivityLog::record('auth.failed', 'user', 0, $email);
            Flash::error('Those details did not work. After six failed attempts the account is locked for fifteen minutes.');
            redirect('/admin/login?email=' . urlencode($email));
        }

        ActivityLog::record('auth.login', 'user', Auth::id(), Auth::user()['email'] ?? '');

        $intended = (string) ($_SESSION['_intended'] ?? '/admin');
        unset($_SESSION['_intended']);

        // Only ever return to a path inside the dashboard.
        $path = (string) (parse_url($intended, PHP_URL_PATH) ?: '/admin');
        $base = rtrim((string) config('app.base_path', ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/admin';
        }
        if (!str_starts_with($path, '/admin')) {
            $path = '/admin';
        }

        Flash::success('Welcome back, ' . explode(' ', (string) (Auth::user()['name'] ?? 'there'))[0] . '.');
        redirect($path);
    }

    public function logout(): void
    {
        Csrf::verify();
        ActivityLog::record('auth.logout', 'user', Auth::id(), Auth::user()['email'] ?? '');
        Auth::logout();
        Flash::info('You are signed out.');
        redirect('/admin/login');
    }
}
