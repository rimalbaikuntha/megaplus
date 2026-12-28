<?php
/**
 * Global view & controller helpers. Deliberately small and dependency-free.
 */

declare(strict_types=1);

use App\Core\Lang;
use App\Core\Money;
use App\Core\Csrf;

/** Escape for HTML output. Every string printed in a view goes through this. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escape for use inside a HTML attribute that may hold JSON. */
function attr(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build an absolute-path URL, honouring a sub-folder install. */
function url(string $path = '/'): string
{
    $base = rtrim((string) config('app.base_path', ''), '/');
    if ($path === '' || $path === '/') {
        return $base === '' ? '/' : $base . '/';
    }
    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
        return $path;
    }
    return $base . '/' . ltrim($path, '/');
}

/** Fully-qualified URL — used for canonical tags, Open Graph and the sitemap. */
function absolute_url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return rtrim((string) config('app.url'), '/') . url($path);
}

/** Asset URL with a cache-busting fingerprint. */
function asset(string $path): string
{
    $path = '/assets/' . ltrim($path, '/');
    $file = MP_ROOT . '/public' . $path;
    $version = is_file($file) ? substr((string) filemtime($file), -6) : '1';
    return url($path) . '?v=' . $version;
}

/** Translate a key for the active locale. */
function __(string $key, array $replace = []): string
{
    return Lang::get($key, $replace);
}

/** Format an amount held in NPR into the visitor's chosen currency. */
function money(float|int|null $npr, ?string $currency = null): string
{
    return Money::format((float) ($npr ?? 0), $currency);
}

/** Raw numeric price, for data attributes the currency switcher reads. */
function price_attr(float|int|null $npr): string
{
    return number_format((float) ($npr ?? 0), 2, '.', '');
}

/** A hidden CSRF field for a form. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function csrf_token(): string
{
    return Csrf::token();
}

/** Old form input after a validation failure. */
function old(string $key, mixed $default = ''): string
{
    return (string) ($_SESSION['_old'][$key] ?? $default);
}

/** A validation error message for a field, if any. */
function error_for(string $key): string
{
    return (string) ($_SESSION['_errors'][$key] ?? '');
}

function has_errors(): bool
{
    return !empty($_SESSION['_errors']);
}

/** Is the current request path the given one (or below it)? */
function is_active(string $path, bool $exact = false): bool
{
    $current = '/' . trim((string) ($GLOBALS['mp_path'] ?? '/'), '/');
    $path    = '/' . trim($path, '/');
    return $exact ? $current === $path : ($current === $path || str_starts_with($current, $path . '/'));
}

/** Trim text to a word boundary. */
function excerpt(?string $text, int $limit = 160): string
{
    $text = trim(strip_tags((string) $text));
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit);
    $pos = mb_strrpos($cut, ' ');
    return rtrim($pos ? mb_substr($cut, 0, $pos) : $cut, " ,.;:-") . '…';
}

/** URL-safe slug. */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text) ?? '';
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower(trim(preg_replace('~[^-\w]+~', '', $text) ?? '', '-'));
    $text = preg_replace('~-+~', '-', $text) ?? '';
    return $text !== '' ? $text : 'item';
}

/**
 * Responsive <picture> markup. Every photo in the library ships as
 * name.jpg / name.webp / name-sm.jpg / name-sm.webp.
 */
function picture(
    ?string $src,
    string $alt,
    string $class = '',
    bool $eager = false,
    string $sizes = '(max-width: 760px) 100vw, 50vw'
): string {
    $src = (string) ($src ?: '/assets/img/brand/placeholder.jpg');

    // Uploaded files have no responsive variants — render a plain <img>.
    $isLibrary = str_starts_with($src, '/assets/img/') && str_ends_with($src, '.jpg');
    $loading   = $eager ? 'eager' : 'lazy';
    $priority  = $eager ? ' fetchpriority="high" decoding="sync"' : ' decoding="async"';

    if (!$isLibrary) {
        return sprintf(
            '<img src="%s" alt="%s" class="%s" loading="%s"%s>',
            e(url($src)), e($alt), e($class), $loading, $priority
        );
    }

    $base = substr($src, 0, -4);
    $webp = url($base . '.webp');
    $webpSm = url($base . '-sm.webp');
    $jpgSm  = url($base . '-sm.jpg');
    $jpg    = url($src);

    return sprintf(
        '<picture>' .
        '<source type="image/webp" srcset="%s 640w, %s 1400w" sizes="%s">' .
        '<source type="image/jpeg" srcset="%s 640w, %s 1400w" sizes="%s">' .
        '<img src="%s" alt="%s" class="%s" loading="%s"%s>' .
        '</picture>',
        e($webpSm), e($webp), e($sizes),
        e($jpgSm), e($jpg), e($sizes),
        e($jpg), e($alt), e($class), $loading, $priority
    );
}

/** Decode a JSON column that may already be an array. */
function json_col(mixed $value, array $default = []): array
{
    if (is_array($value)) {
        return $value;
    }
    if (!is_string($value) || trim($value) === '') {
        return $default;
    }
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : $default;
}

/** Pre-filled WhatsApp deep link. */
function whatsapp_link(string $message = ''): string
{
    $number = preg_replace('/\D+/', '', (string) config('company.whatsapp')) ?? '';
    $message = $message !== '' ? $message : __('whatsapp.default');
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

function tel_link(?string $number = null): string
{
    $number = $number ?: (string) config('company.phone');
    return 'tel:' . preg_replace('/[^\d+]/', '', $number);
}

/** Human-friendly date. */
function nice_date(?string $date, string $format = 'j M Y'): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '';
}

/** "3 days ago" style stamp for the admin screens. */
function time_ago(?string $date): string
{
    if (!$date || !($ts = strtotime($date))) {
        return '';
    }
    $diff = time() - $ts;
    if ($diff < 60)      return 'just now';
    if ($diff < 3600)    return intdiv($diff, 60) . 'm ago';
    if ($diff < 86400)   return intdiv($diff, 3600) . 'h ago';
    if ($diff < 2592000) return intdiv($diff, 86400) . 'd ago';
    return date('j M Y', $ts);
}

/** Star rating markup. */
function stars(float $rating, string $class = ''): string
{
    $full = (int) floor($rating);
    $half = ($rating - $full) >= 0.5;
    $out  = '<span class="stars ' . e($class) . '" aria-label="' . e(number_format($rating, 1)) . ' out of 5">';
    for ($i = 1; $i <= 5; $i++) {
        $state = $i <= $full ? 'is-full' : (($i === $full + 1 && $half) ? 'is-half' : '');
        $out .= '<i class="star ' . $state . '" aria-hidden="true"></i>';
    }
    return $out . '</span>';
}

/** Redirect and stop. */
function redirect(string $path, int $status = 302): never
{
    header('Location: ' . (preg_match('#^https?://#i', $path) ? $path : url($path)), true, $status);
    exit;
}

/** Emit JSON and stop. */
function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function is_ajax(): bool
{
    return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
        || str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
}

/** Read a request value. */
function input(string $key, mixed $default = null): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function str_input(string $key, string $default = ''): string
{
    $v = input($key, $default);
    return is_scalar($v) ? trim((string) $v) : $default;
}

function int_input(string $key, int $default = 0): int
{
    $v = input($key, $default);
    return is_numeric($v) ? (int) $v : $default;
}

/** Shorten big numbers for stat tiles. */
function compact_number(int|float $n): string
{
    if ($n >= 1000000) return rtrim(rtrim(number_format($n / 1000000, 1), '0'), '.') . 'M';
    if ($n >= 1000)    return rtrim(rtrim(number_format($n / 1000, 1), '0'), '.') . 'k';
    return (string) $n;
}

/** Inline SVG icon. */
function icon(string $name, string $class = '', array $attributes = []): string
{
    return \App\Core\Icon::render($name, $class, $attributes);
}

/** Render a view partial. */
function partial(string $template, array $data = []): string
{
    return \App\Core\View::partial($template, $data);
}
