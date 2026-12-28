<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Csrf;
use App\Core\Upload;

/**
 * The media library: images you upload, plus the photo set that ships with the
 * site. Shipped photos are listed so they can be picked, but never deleted from
 * here — they are part of the codebase, not user content.
 */
final class MediaController extends AdminController
{
    /** Folders under public/assets/img offered in the picker. */
    private const SHIPPED = ['hero', 'destinations', 'packages', 'experiences', 'blog', 'pages'];

    public function index(): void
    {
        $this->require('media');

        $uploads = Upload::library(400);

        if (($_GET['json'] ?? '') !== '') {
            $items = array_map(static fn (array $f): string => url((string) $f['url']), $uploads);
            foreach ($this->shipped() as $group) {
                foreach ($group['items'] as $path) {
                    $items[] = url($path);
                }
            }
            json_response(['items' => $items, 'count' => count($items)]);
        }

        $bytes = 0;
        foreach ($uploads as $file) {
            $bytes += (int) $file['size'];
        }

        $this->render('admin/media', [
            'title'    => 'Media',
            'uploads'  => $uploads,
            'shipped'  => $this->shipped(),
            'bytes'    => $bytes,
            'maxBytes' => (int) config('uploads.max_bytes', 6291456),
            'writable' => is_writable((string) config('uploads.path')) || is_writable(dirname((string) config('uploads.path'))),
        ]);
    }

    public function upload(): void
    {
        $this->require('media');
        Csrf::verify();

        $files = $_FILES['files'] ?? null;
        if (!is_array($files) || !isset($files['name'])) {
            $this->back('/admin/media', 'Choose at least one image.', 'error');
        }

        $names  = (array) $files['name'];
        $saved  = 0;
        $errors = [];

        foreach (array_keys($names) as $i) {
            $one = [
                'name'     => $files['name'][$i] ?? '',
                'type'     => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error'    => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size'     => $files['size'][$i] ?? 0,
            ];
            if ((int) $one['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $result = Upload::image($one, (string) ($_POST['folder'] ?? 'media'));
            if ($result['ok']) {
                $saved++;
                ActivityLog::record('media.uploaded', 'media', 0, (string) $result['url']);
            } else {
                $errors[] = (string) $one['name'] . ': ' . (string) $result['error'];
            }
        }

        if ($saved === 0) {
            $this->back('/admin/media', $errors ? implode(' ', array_slice($errors, 0, 3)) : 'Nothing was uploaded.', 'error');
        }

        $message = $saved . ' image' . ($saved === 1 ? '' : 's') . ' uploaded.';
        if ($errors) {
            $message .= ' ' . count($errors) . ' failed: ' . implode(' ', array_slice($errors, 0, 2));
        }

        $this->back('/admin/media', $message, $errors ? 'info' : 'success');
    }

    public function destroy(): void
    {
        $this->require('media');
        Csrf::verify();

        $target = (string) ($_POST['url'] ?? '');
        if (!Upload::remove($target)) {
            $this->back('/admin/media', 'That file could not be deleted. Shipped photos cannot be removed from here.', 'error');
        }

        ActivityLog::record('media.deleted', 'media', 0, $target);
        $this->back('/admin/media', 'File deleted. Anything still pointing at it will now show a blank image.');
    }

    /** The photo set bundled with the site, grouped by folder. */
    private function shipped(): array
    {
        $root   = dirname(__DIR__, 3) . '/public/assets/img';
        $groups = [];

        foreach (self::SHIPPED as $folder) {
            $dir = $root . '/' . $folder;
            if (!is_dir($dir)) {
                continue;
            }
            $items = [];
            foreach (glob($dir . '/*.jpg') ?: [] as $file) {
                $name = basename($file);
                // Only the full-size variant; -sm versions are served automatically.
                if (str_ends_with($name, '-sm.jpg')) {
                    continue;
                }
                $items[] = '/assets/img/' . $folder . '/' . $name;
            }
            sort($items);
            if ($items !== []) {
                $groups[] = ['folder' => $folder, 'items' => $items];
            }
        }

        return $groups;
    }
}
