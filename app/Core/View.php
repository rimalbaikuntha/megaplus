<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Plain-PHP template rendering with layouts, partials and section capture.
 */
final class View
{
    /** @var array<string, mixed> */
    private static array $shared = [];
    /** @var array<string, string> */
    private static array $sections = [];
    private static array $stack = [];

    /** Share one value, or a whole map of them, with every template. */
    public static function share(string|array $key, mixed $value = null): void
    {
        if (is_array($key)) {
            self::$shared = $key + self::$shared;
            return;
        }
        self::$shared[$key] = $value;
    }

    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = [], string $layout = 'layouts/main'): string
    {
        $content = self::partial($template, $data);
        if ($layout === '') {
            return $content;
        }
        return self::partial($layout, $data + ['content' => $content]);
    }

    /** Render a template and echo it. */
    public static function display(string $template, array $data = [], string $layout = 'layouts/main'): void
    {
        echo self::render($template, $data, $layout);
    }

    /** Render a template fragment and return it. */
    public static function partial(string $template, array $data = []): string
    {
        $file = MP_APP . '/Views/' . ltrim($template, '/') . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View [{$template}] not found at {$file}");
        }

        extract(self::$shared, EXTR_SKIP);
        extract($data, EXTR_OVERWRITE);

        ob_start();
        try {
            include $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }

    /* ------------------------------------------------------------ sections */

    public static function start(string $name): void
    {
        self::$stack[] = $name;
        ob_start();
    }

    public static function stop(): void
    {
        $name = array_pop(self::$stack);
        if ($name === null) {
            return;
        }
        self::$sections[$name] = (self::$sections[$name] ?? '') . (string) ob_get_clean();
    }

    public static function section(string $name, string $default = ''): string
    {
        return self::$sections[$name] ?? $default;
    }

    public static function hasSection(string $name): bool
    {
        return isset(self::$sections[$name]) && trim(self::$sections[$name]) !== '';
    }

    public static function reset(): void
    {
        self::$sections = [];
        self::$stack = [];
    }
}
