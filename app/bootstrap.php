<?php
/**
 * Boots the application: autoloading, configuration, session, helpers.
 */

declare(strict_types=1);

define('MP_START', microtime(true));
define('MP_ROOT', dirname(__DIR__));
define('MP_APP', __DIR__);

/* ------------------------------------------------------------ autoloader */
spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 4));
    $file = MP_APP . DIRECTORY_SEPARATOR . $relative . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

/* --------------------------------------------------------- configuration */
$GLOBALS['mp_config'] = require MP_APP . '/config.php';

/** Dot-notation config reader: config('company.phone'). */
function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['mp_config'];
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}

date_default_timezone_set((string) config('app.timezone', 'Asia/Kathmandu'));
mb_internal_encoding('UTF-8');

/* ------------------------------------------------------- error behaviour */
if (config('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    // On a container host the disk is not writable and nobody reads a file
    // nobody can download: send the log to the platform's stream instead.
    ini_set(
        'error_log',
        config('logging.driver') === 'stderr'
            ? 'php://stderr'
            : MP_ROOT . '/storage/logs/php-error.log'
    );
}

/* ----------------------------------------------------------- the session */
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_name((string) config('security.session_name', 'megaplus_session'));
    session_set_cookie_params([
        'lifetime' => (int) config('security.session_lifetime', 7200),
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
    ]);

    if (config('session.driver') === 'database') {
        // Falls back to files if the table is not there yet, so a half-finished
        // install still shows you a page instead of a stack trace.
        \App\Core\SessionStore::register();
    }

    session_start();

    // Containers are killed without warning; flush the session early rather
    // than hoping the shutdown handler gets its turn.
    register_shutdown_function(static function (): void {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
    });
}

/* --------------------------------------------------------------- helpers */
require_once MP_APP . '/helpers.php';
