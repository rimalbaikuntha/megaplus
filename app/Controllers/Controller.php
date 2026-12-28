<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Core\View;

abstract class Controller
{
    protected function render(string $template, array $data = [], string $layout = 'layouts/main'): void
    {
        echo View::render($template, $data, $layout);
    }

    /** Set page meta and open the breadcrumb trail. */
    protected function seo(array $meta, array $breadcrumbs = []): void
    {
        Seo::set($meta);
        Seo::breadcrumb('Home', '/');
        foreach ($breadcrumbs as $name => $url) {
            Seo::breadcrumb((string) $name, (string) $url);
        }
    }

    protected function notFound(string $message = 'We could not find that page.'): void
    {
        http_response_code(404);
        Seo::set(['title' => 'Page not found', 'robots' => 'noindex, follow']);
        $this->render('pages/404', ['message' => $message]);
        exit;
    }

    /** Current page number from ?page=. */
    protected function page(): int
    {
        return max(1, (int) ($_GET['page'] ?? 1));
    }

    /** Query string without the paging key, for filter links. */
    protected function queryWithout(array $keys = ['page']): array
    {
        $query = $_GET;
        foreach ($keys as $key) {
            unset($query[$key]);
        }
        return $query;
    }
}
