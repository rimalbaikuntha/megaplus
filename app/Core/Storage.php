<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Where uploaded files live.
 *
 *   local     a folder on disk — right for cPanel, XAMPP, a VPS
 *   database  rows in the media table, served by /media/… behind a long cache
 *             header — the only thing that works on a host whose disk is
 *             read-only and not shared between instances, such as Vercel
 *
 * The photographs that ship with the site are not touched by either driver:
 * they are part of the codebase and are served straight from /assets/img.
 */
final class Storage
{
    public static function driver(): string
    {
        return config('uploads.driver') === 'database' ? 'database' : 'local';
    }

    public static function isDatabase(): bool
    {
        return self::driver() === 'database';
    }

    /** Can we store anything at all right now? */
    public static function writable(): bool
    {
        if (self::isDatabase()) {
            return Database::tableExists('media');
        }

        $root = (string) config('uploads.path');
        return is_writable($root) || is_writable(dirname($root));
    }

    /**
     * Store a file and return ['ok' => true, 'url' => …] or ['ok' => false, 'error' => …].
     *
     * @param string $source   the file on disk to store
     * @param string $pathname where it belongs, e.g. "packages/2026-12/name.jpg"
     * @param bool   $uploaded true when $source came from an HTTP upload
     */
    public static function put(string $source, string $pathname, string $mime, bool $uploaded = true): array
    {
        $pathname = trim(str_replace('\\', '/', $pathname), '/');
        if ($pathname === '' || str_contains($pathname, '..')) {
            return ['ok' => false, 'error' => 'That file name is not allowed.'];
        }

        return self::isDatabase()
            ? self::putDatabase($source, $pathname, $mime)
            : self::putLocal($source, $pathname, $uploaded);
    }

    public static function delete(?string $url): bool
    {
        if (!$url) {
            return false;
        }

        if (str_starts_with($url, '/media/')) {
            $id = (int) (explode('/', trim($url, '/'))[1] ?? 0);
            if ($id <= 0 || !Database::tableExists('media')) {
                return false;
            }
            return Database::delete('media', $id) > 0;
        }

        // Local files. Never let a path climb out of the uploads folder.
        $prefix = (string) config('uploads.url');
        if (!str_starts_with($url, $prefix)) {
            return false;
        }
        $relative = ltrim(substr($url, strlen($prefix)), '/');
        if ($relative === '' || str_contains($relative, '..')) {
            return false;
        }
        $path = rtrim((string) config('uploads.path'), '/\\') . '/' . $relative;

        return is_file($path) && unlink($path);
    }

    /**
     * Everything stored, newest first.
     *
     * @return array<int, array{url:string, name:string, size:int, modified:int, folder:string}>
     */
    public static function library(int $limit = 200): array
    {
        return self::isDatabase() ? self::libraryDatabase($limit) : self::libraryLocal($limit);
    }

    /* ------------------------------------------------------------- local */

    private static function putLocal(string $source, string $pathname, bool $uploaded): array
    {
        $full = rtrim((string) config('uploads.path'), '/\\') . '/' . $pathname;
        $dir  = dirname($full);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['ok' => false, 'error' => 'The uploads folder is not writable.'];
        }

        $moved = $uploaded ? move_uploaded_file($source, $full) : copy($source, $full);
        if (!$moved) {
            return ['ok' => false, 'error' => 'Could not save the file.'];
        }

        @chmod($full, 0644);

        return [
            'ok'   => true,
            'path' => $full,
            'url'  => rtrim((string) config('uploads.url'), '/') . '/' . $pathname,
        ];
    }

    private static function libraryLocal(int $limit): array
    {
        $root = rtrim((string) config('uploads.path'), '/\\');
        if (!is_dir($root)) {
            return [];
        }

        $items    = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            if (!$file->isFile()) {
                continue;
            }
            if (!in_array(strtolower($file->getExtension()), (array) config('uploads.extensions', []), true)) {
                continue;
            }
            $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($root))), '/');
            $items[]  = [
                'url'      => rtrim((string) config('uploads.url'), '/') . '/' . $relative,
                'name'     => $file->getFilename(),
                'size'     => (int) $file->getSize(),
                'modified' => (int) $file->getMTime(),
                'folder'   => explode('/', $relative)[0] ?? '',
            ];
        }

        usort($items, static fn ($a, $b) => $b['modified'] <=> $a['modified']);

        return array_slice($items, 0, $limit);
    }

    /* ---------------------------------------------------------- database */

    private static function putDatabase(string $source, string $pathname, string $mime): array
    {
        if (!Database::tableExists('media')) {
            return ['ok' => false, 'error' => 'The media table is missing. Run the installer against this database.'];
        }

        $bytes = @file_get_contents($source);
        if ($bytes === false) {
            return ['ok' => false, 'error' => 'Could not read the uploaded file.'];
        }

        $name = basename($pathname);
        $now  = date('Y-m-d H:i:s');

        $id = Database::insert('media', [
            'pathname'   => $pathname,
            'filename'   => $name,
            'folder'     => explode('/', $pathname)[0] ?? 'media',
            'mime'       => $mime,
            'bytes'      => strlen($bytes),
            'checksum'   => hash('sha256', $bytes),
            'content'    => base64_encode($bytes),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if ($id <= 0) {
            return ['ok' => false, 'error' => 'Could not save the file.'];
        }

        if (is_file($source)) {
            @unlink($source);
        }

        return ['ok' => true, 'path' => $pathname, 'url' => '/media/' . $id . '/' . rawurlencode($name)];
    }

    private static function libraryDatabase(int $limit): array
    {
        if (!Database::tableExists('media')) {
            return [];
        }

        $rows = Database::select(
            'SELECT id, pathname, filename, folder, mime, bytes, created_at
             FROM media ORDER BY id DESC LIMIT ' . max(1, min(500, $limit))
        );

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'url'      => '/media/' . (int) $row['id'] . '/' . rawurlencode((string) $row['filename']),
                'name'     => (string) $row['filename'],
                'size'     => (int) $row['bytes'],
                'modified' => (int) strtotime((string) $row['created_at']),
                'folder'   => (string) ($row['folder'] ?: 'media'),
            ];
        }

        return $items;
    }

    /** One stored file, for the /media/… route. Returns null when it is gone. */
    public static function fetch(int $id): ?array
    {
        if (!Database::tableExists('media')) {
            return null;
        }

        $row = Database::selectOne('SELECT * FROM media WHERE id = ?', [$id]);
        if ($row === null) {
            return null;
        }

        $row['bytes_raw'] = base64_decode((string) $row['content'], true) ?: '';

        return $row;
    }
}
