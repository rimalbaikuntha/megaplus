<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;

/**
 * Shared behaviour for every admin screen.
 */
abstract class AdminController
{
    protected function render(string $template, array $data = []): void
    {
        echo View::render($template, $data, 'layouts/admin');
    }

    /** Stop unless the signed-in user holds this permission. */
    protected function require(string $permission): void
    {
        if (Auth::can($permission)) {
            return;
        }
        http_response_code(403);
        echo View::render('admin/403', [
            'title'      => 'Access denied',
            'permission' => $permission,
        ], 'layouts/admin');
        exit;
    }

    protected function back(string $path, string $message = '', string $type = 'success'): never
    {
        if ($message !== '') {
            Flash::add($type, $message);
        }
        redirect($path);
    }

    protected function page(): int
    {
        return max(1, (int) ($_GET['page'] ?? 1));
    }

    /** Current query string minus the given keys, for filter links. */
    protected function query(array $without = ['page']): array
    {
        $query = $_GET;
        foreach ($without as $key) {
            unset($query[$key]);
        }
        return array_filter($query, static fn ($v) => $v !== '' && $v !== null);
    }

    /** Stream rows as CSV with a BOM, which Excel opens natively. */
    protected function csv(string $filename, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');

        $out = fopen('php://output', 'wb');
        fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8 correctly

        if ($rows !== []) {
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($out, array_map(
                    static fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string) ($v ?? ''),
                    $row
                ));
            }
        }

        fclose($out);
        exit;
    }
}
