<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Image uploads for the admin dashboard. Validates by real MIME type, never by
 * the name the browser sent, and writes with a generated filename.
 */
final class Upload
{
    /**
     * @return array{ok:bool, path?:string, url?:string, error?:string}
     */
    public static function image(array $file, string $folder = 'general'): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'error' => 'No file was selected.'];
        }

        if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => match ((int) $file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'That file is larger than the server allows.',
                UPLOAD_ERR_PARTIAL                        => 'The upload was interrupted. Try again.',
                default                                   => 'The upload failed. Try again.',
            }];
        }

        $maxBytes = (int) config('uploads.max_bytes', 6291456);
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'Images must be under ' . round($maxBytes / 1048576, 1) . ' MB.'];
        }

        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            return ['ok' => false, 'error' => 'Invalid upload.'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = (string) $finfo->file($file['tmp_name']);
        if (!in_array($mime, (array) config('uploads.mimes', []), true)) {
            return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, AVIF and GIF images are accepted.'];
        }

        // Confirm it really decodes as an image.
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            return ['ok' => false, 'error' => 'That file is not a readable image.'];
        }

        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
            'image/gif'  => 'gif',
            default      => 'jpg',
        };

        $folder   = preg_replace('/[^a-z0-9\-]/', '', strtolower($folder)) ?: 'general';
        $subPath  = $folder . '/' . date('Y-m');
        $dir      = rtrim((string) config('uploads.path'), '/\\') . '/' . $subPath;

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            return ['ok' => false, 'error' => 'The uploads folder is not writable.'];
        }

        $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
        $dest = $dir . '/' . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'Could not save the file.'];
        }

        @chmod($dest, 0644);
        $url = rtrim((string) config('uploads.url'), '/') . '/' . $subPath . '/' . $name;

        return ['ok' => true, 'path' => $dest, 'url' => $url];
    }

    /** Remove an uploaded file by its public URL. Never touches the shipped library. */
    public static function remove(?string $url): bool
    {
        if (!$url || !str_starts_with($url, (string) config('uploads.url'))) {
            return false;
        }
        $relative = ltrim(substr($url, strlen((string) config('uploads.url'))), '/');
        if ($relative === '' || str_contains($relative, '..')) {
            return false;
        }
        $path = rtrim((string) config('uploads.path'), '/\\') . '/' . $relative;
        return is_file($path) && unlink($path);
    }

    /** Files currently in the uploads folder, newest first. */
    public static function library(int $limit = 200): array
    {
        $root = rtrim((string) config('uploads.path'), '/\\');
        if (!is_dir($root)) {
            return [];
        }

        $items = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            if (!$file->isFile()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, (array) config('uploads.extensions', []), true)) {
                continue;
            }
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root)));
            $items[] = [
                'url'      => rtrim((string) config('uploads.url'), '/') . $relative,
                'name'     => $file->getFilename(),
                'size'     => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        }

        usort($items, static fn ($a, $b) => $b['modified'] <=> $a['modified']);
        return array_slice($items, 0, $limit);
    }
}
