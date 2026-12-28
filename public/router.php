<?php

/**
 * Router for PHP's built-in server:
 *
 *     php -S localhost:8080 -t public public/router.php
 *
 * Serves real files straight from disk and sends everything else to index.php.
 */

declare(strict_types=1);

$path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    $types = [
        'css' => 'text/css', 'js' => 'application/javascript', 'json' => 'application/json',
        'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'avif' => 'image/avif',
        'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'ico' => 'image/x-icon', 'woff2' => 'font/woff2', 'webmanifest' => 'application/manifest+json',
        'xml' => 'application/xml', 'txt' => 'text/plain',
    ];
    $extension = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));
    if (isset($types[$extension])) {
        header('Content-Type: ' . $types[$extension]);
    }
    return false;
}

require __DIR__ . '/index.php';
