<?php

/**
 * Mega Plus Tours and Travels — front controller.
 *
 * Every request that is not a real file on disk arrives here (see .htaccess).
 */

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Core\Analytics;
use App\Core\DatabaseUnavailable;
use App\Core\Installer;
use App\Core\Lang;
use App\Core\Money;
use App\Core\Router;
use App\Core\Seo;
use App\Core\View;
use App\Models\Setting;

Setting::applyOverrides();   // saved settings win over config.php defaults
Lang::boot();
Money::boot();

$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$path       = (string) (parse_url($requestUri, PHP_URL_PATH) ?: '/');

// Strip the sub-directory the app is installed in, if any.
$base = rtrim((string) config('app.base_path', ''), '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base)) ?: '/';
}
$path = '/' . trim($path, '/');

$GLOBALS['mp_path'] = $path;

View::share([
    'currentPath' => $path,
]);

Analytics::record($path);

$router = new Router();

/* ---------------------------------------------------------------- public */

$router->get('/',                       'HomeController@index');

$router->get('/destinations',           'DestinationController@index');
$router->get('/destinations/{slug}',    'DestinationController@show');

$router->get('/packages',               'PackageController@index');
$router->get('/offers',                 'PackageController@offers');
$router->get('/packages/{slug}',        'PackageController@show');
$router->get('/packages/{slug}/itinerary', 'PackageController@itinerary');

$router->get('/experiences',            'ExperienceController@index');
$router->get('/experiences/{slug}',     'ExperienceController@show');

$router->get('/flights',                'ServiceController@flights');
$router->get('/hotels',                 'ServiceController@hotels');
$router->get('/visa-services',          'ServiceController@visa');
$router->get('/visa-services/{slug}',   'ServiceController@visaDetail');

$router->get('/blog',                   'BlogController@index');
$router->get('/blog/{slug}',            'BlogController@show');

$router->get('/about',                  'PageController@about');
$router->get('/contact',                'PageController@contact');
$router->get('/plan-your-trip',         'PageController@planTrip');
$router->get('/wishlist',               'PageController@wishlist');
$router->get('/track-inquiry',          'PageController@trackInquiry');
$router->get('/search',                 'PageController@search');
$router->get('/privacy-policy',         'PageController@privacy');
$router->get('/terms',                  'PageController@terms');
$router->get('/unsubscribe',            'InquiryController@unsubscribe');

$router->post('/inquiry',               'InquiryController@store');
$router->post('/newsletter',            'InquiryController@newsletter');

// Files stored in the database (STORAGE_DRIVER=database); a no-op otherwise.
$router->get('/media/{id:\d+}/{name}', 'MediaFileController@show');

$router->get('/health',                 'PageController@health');

$router->get('/sitemap.xml',            'SitemapController@sitemap');
$router->get('/robots.txt',             'SitemapController@robots');

/* ----------------------------------------------------------------- admin */

$router->get('/admin/login',            'Admin\AuthController@showLogin');
$router->post('/admin/login',           'Admin\AuthController@login');
$router->post('/admin/logout',          'Admin\AuthController@logout');

$router->group('/admin', ['auth'], static function (Router $r): void {
    $r->get('',                              'Admin\DashboardController@index');

    /* ------------------------------------------------------- inquiries */
    $r->get('/inquiries',                    'Admin\InquiryController@index');
    $r->get('/inquiries/export',             'Admin\InquiryController@export');
    $r->get('/inquiries/{id:\d+}',           'Admin\InquiryController@show');
    $r->post('/inquiries/{id:\d+}',          'Admin\InquiryController@update');
    $r->post('/inquiries/{id:\d+}/reply',    'Admin\InquiryController@reply');
    $r->post('/inquiries/{id:\d+}/delete',   'Admin\InquiryController@destroy');
    $r->post('/inquiries/bulk',              'Admin\InquiryController@bulk');

    /* -------------------------------------------------- people & setup */
    $r->get('/staff',                        'Admin\StaffController@index');
    $r->get('/staff/create',                 'Admin\StaffController@create');
    $r->post('/staff',                       'Admin\StaffController@store');
    $r->get('/staff/{id:\d+}/edit',          'Admin\StaffController@edit');
    $r->post('/staff/{id:\d+}',              'Admin\StaffController@update');
    $r->post('/staff/{id:\d+}/delete',       'Admin\StaffController@destroy');
    $r->get('/account',                      'Admin\StaffController@account');
    $r->post('/account',                     'Admin\StaffController@saveAccount');

    $r->get('/settings',                     'Admin\SettingsController@index');
    $r->post('/settings',                    'Admin\SettingsController@save');

    $r->get('/media',                        'Admin\MediaController@index');
    $r->post('/media',                       'Admin\MediaController@upload');
    $r->post('/media/delete',                'Admin\MediaController@destroy');

    $r->get('/subscribers',                  'Admin\SubscriberController@index');
    $r->get('/subscribers/export',           'Admin\SubscriberController@export');
    $r->post('/subscribers/{id:\d+}/delete', 'Admin\SubscriberController@destroy');

    $r->get('/analytics',                    'Admin\AnalyticsController@index');

    /* ------------------------------------------------------- catalogue -
     | destinations, packages, experiences, testimonials, posts, banners —
     | all driven by one controller and the field map in app/Admin/resources.php
     */
    $r->get('/{resource}',                        'Admin\ResourceController@index');
    $r->get('/{resource}/create',                 'Admin\ResourceController@create');
    $r->post('/{resource}',                       'Admin\ResourceController@store');
    $r->get('/{resource}/{id:\d+}/edit',          'Admin\ResourceController@edit');
    $r->post('/{resource}/{id:\d+}',              'Admin\ResourceController@update');
    $r->post('/{resource}/{id:\d+}/delete',       'Admin\ResourceController@destroy');
    $r->post('/{resource}/{id:\d+}/duplicate',    'Admin\ResourceController@duplicate');
    $r->post('/{resource}/{id:\d+}/toggle',       'Admin\ResourceController@toggle');
});

$router->fallback(static function (): void {
    http_response_code(404);
    Seo::set(['title' => 'Page not found', 'robots' => 'noindex, follow']);
    echo View::render('pages/404', [
        'message' => 'That page is not here. It may have moved, or the link may have a typo in it.',
    ], 'layouts/main');
});

/* -------------------------------------------------------------- dispatch */

try {
    $router->dispatch((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'), $path);
} catch (\Throwable $exception) {

    // A deployment whose database is not ready yet is a setup problem, not a
    // bug: say which, and what to do about it, instead of "something broke".
    $missingSchema = $exception instanceof \PDOException
        && preg_match('/no such table|doesn\'t exist|Base table or view not found/i', $exception->getMessage());

    if ($missingSchema && Installer::runIfNeeded()) {
        // The tables exist now. Send the visitor to the same URL rather than
        // trying to finish a request that already failed half way through.
        header('Cache-Control: no-store');
        redirect($path);
    }

    if ($exception instanceof DatabaseUnavailable || $missingSchema) {
        http_response_code(503);
        header('Retry-After: 120');
        header('Cache-Control: no-store');
        echo View::render('pages/setup', [
            'reason'  => $missingSchema ? 'schema' : 'connection',
            'debug'   => (bool) config('app.debug'),
            'detail'  => config('app.debug') ? $exception->getMessage() : '',
            'canAuto'   => $missingSchema && !Installer::enabled() && !Installer::ephemeralSqlite(),
            'ephemeral' => Installer::ephemeralSqlite(),
        ], '');
        exit;
    }

    http_response_code(500);

    $entry = sprintf(
        "[%s] %s: %s in %s:%d\n%s\n\n",
        date('Y-m-d H:i:s'),
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    );

    if (config('logging.driver') === 'stderr') {
        // Container hosts collect stderr; the disk there is read-only anyway.
        @file_put_contents('php://stderr', $entry);
    } else {
        $logDir = (string) config('logging.path', MP_ROOT . '/storage/logs');
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }
        @file_put_contents($logDir . '/error.log', $entry, FILE_APPEND | LOCK_EX);
    }

    if (config('app.debug')) {
        echo '<pre style="padding:2rem;font:14px/1.6 ui-monospace,monospace;background:#102A43;color:#fff">';
        echo e($exception::class . ': ' . $exception->getMessage()) . "\n";
        echo e($exception->getFile() . ':' . $exception->getLine()) . "\n\n";
        echo e($exception->getTraceAsString());
        echo '</pre>';
        exit;
    }

    View::reset();
    Seo::set(['title' => 'Something went wrong', 'robots' => 'noindex, nofollow']);
    echo View::render('pages/500', [], 'layouts/main');
}
