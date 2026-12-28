<?php

declare(strict_types=1);

namespace App\Core;

/**
 * English / Nepali interface strings.
 *
 * The site chrome — navigation, buttons, form labels, section headings — is
 * fully translated. Catalogue content (package names, itineraries, blog posts)
 * stays in the language it was entered in; the admin can add Nepali copy per
 * record later without touching this layer.
 */
final class Lang
{
    private static string $locale = 'en';
    /** @var array<string, array<string, string>> */
    private static array $dictionaries = [];

    public static function boot(): void
    {
        $available = array_keys((array) config('locales', ['en' => []]));

        // ?lang=ne wins, then the cookie, then the configured default.
        $requested = isset($_GET['lang']) ? strtolower(trim((string) $_GET['lang'])) : null;

        if ($requested !== null && in_array($requested, $available, true)) {
            self::$locale = $requested;
            setcookie('mp_lang', $requested, [
                'expires'  => time() + 31536000,
                'path'     => '/',
                'samesite' => 'Lax',
            ]);
        } elseif (isset($_COOKIE['mp_lang']) && in_array($_COOKIE['mp_lang'], $available, true)) {
            self::$locale = (string) $_COOKIE['mp_lang'];
        } else {
            self::$locale = (string) config('app.locale', 'en');
        }
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function isNepali(): bool
    {
        return self::$locale === 'ne';
    }

    public static function direction(): string
    {
        return (string) config('locales.' . self::$locale . '.dir', 'ltr');
    }

    /** All locales with their switch URLs. */
    public static function options(): array
    {
        $out = [];
        foreach ((array) config('locales', []) as $code => $meta) {
            $query = $_GET;
            $query['lang'] = $code;
            $out[$code] = [
                'code'   => $code,
                'label'  => $meta['label'] ?? strtoupper($code),
                'native' => $meta['native'] ?? strtoupper($code),
                'active' => $code === self::$locale,
                'url'    => ($GLOBALS['mp_path'] ?? '/') . '?' . http_build_query($query),
            ];
        }
        return $out;
    }

    private static function dictionary(string $locale): array
    {
        if (!isset(self::$dictionaries[$locale])) {
            $file = MP_APP . '/Lang/' . $locale . '.php';
            self::$dictionaries[$locale] = is_file($file) ? (array) require $file : [];
        }
        return self::$dictionaries[$locale];
    }

    public static function get(string $key, array $replace = []): string
    {
        $value = self::dictionary(self::$locale)[$key]
            ?? self::dictionary('en')[$key]
            ?? $key;

        foreach ($replace as $search => $replacement) {
            $value = str_replace([':' . $search, '{' . $search . '}'], (string) $replacement, $value);
        }

        return (string) $value;
    }
}
