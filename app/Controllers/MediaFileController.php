<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Storage;

/**
 * Serves files kept in the database (STORAGE_DRIVER=database).
 *
 * The URL carries the id and the file name — /media/42/pokhara-sunrise.jpg —
 * so the bytes can be cached forever: a replacement upload gets a new id and
 * therefore a new URL. On Vercel the CDN keeps the copy, so this runs once per
 * file rather than once per visitor.
 */
final class MediaFileController extends Controller
{
    public function show(array $params): void
    {
        $file = Storage::fetch((int) ($params['id'] ?? 0));

        if ($file === null || $file['bytes_raw'] === '') {
            http_response_code(404);
            header('Cache-Control: public, max-age=60');
            echo 'Not found';
            return;
        }

        $etag = '"' . substr((string) $file['checksum'], 0, 32) . '"';

        header('Content-Type: ' . (string) $file['mime']);
        header('Cache-Control: public, max-age=31536000, immutable');
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', (int) strtotime((string) $file['created_at'])) . ' GMT');
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: inline; filename="' . str_replace('"', '', (string) $file['filename']) . '"');

        if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
            http_response_code(304);
            return;
        }

        header('Content-Length: ' . strlen((string) $file['bytes_raw']));
        echo $file['bytes_raw'];
    }
}
