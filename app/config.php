<?php
/**
 * Mega Plus Tours and Travels — application configuration.
 *
 * Values are read from the environment first (see .env / .env.example), so the
 * same codebase runs unchanged on a local XAMPP box and on shared cPanel hosting.
 */

declare(strict_types=1);

/** Read a value from .env / real environment with a fallback. */
function env(string $key, mixed $default = null): mixed
{
    static $vars = null;

    if ($vars === null) {
        $vars = [];
        $file = dirname(__DIR__) . '/.env';
        if (is_readable($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (!str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $v = trim($v);
                if (strlen($v) > 1 && ($v[0] === '"' || $v[0] === "'") && $v[0] === substr($v, -1)) {
                    $v = substr($v, 1, -1);
                }
                $vars[trim($k)] = $v;
            }
        }
    }

    // Real environment variables win over the .env file: on a container host
    // such as Vercel there is no .env at all, only the process environment.
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        $value = $vars[$key] ?? null;
    }
    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return match (strtolower((string) $value)) {
        'true', '(true)'   => true,
        'false', '(false)' => false,
        'null', '(null)'   => null,
        default            => $value,
    };
}

return [

    /* ---------------------------------------------------------------- app */
    'app' => [
        'name'        => 'Mega Plus Tours and Travels',
        'short_name'  => 'Mega Plus',
        'tagline'     => 'Explore More. Experience More. Travel Beyond Limits.',
        'env'         => env('APP_ENV', 'production'),
        'debug'       => (bool) env('APP_DEBUG', false),
        'url'         => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
        'timezone'    => env('APP_TIMEZONE', 'Asia/Kathmandu'),
        'locale'      => env('APP_LOCALE', 'en'),
        'key'         => env('APP_KEY', 'change-this-to-a-long-random-string-in-dot-env'),
        'base_path'   => '', // set this if the site lives in a sub-folder, e.g. '/megaplus'
    ],

    /* --------------------------------------------------------------- data */
    'database' => [
        // 'sqlite' needs zero setup and is perfect for local work and small sites.
        // Switch to 'mysql' on shared hosting — the schema ships for both.
        'driver'   => env('DB_DRIVER', 'sqlite'),
        'sqlite'   => [
            'path' => dirname(__DIR__) . '/storage/megaplus.sqlite',
        ],
        'mysql'    => [
            'host'     => env('DB_HOST', '127.0.0.1'),
            'port'     => (int) env('DB_PORT', 3306),
            'database' => env('DB_DATABASE', 'megaplus'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset'  => 'utf8mb4',
            // Managed MySQL (TiDB Cloud, Aiven, PlanetScale…) requires TLS.
            // Leave DB_SSL_CA empty to use the system trust store.
            'ssl'      => (bool) env('DB_SSL', false),
            'ssl_ca'   => env('DB_SSL_CA', ''),
            'ssl_verify' => (bool) env('DB_SSL_VERIFY', true),
        ],
    ],

    /* ------------------------------------------------------- the business */
    // PLACEHOLDERS — replace every value in this block with Mega Plus's real
    // details before the site goes live. Nothing else in the codebase hard-codes
    // contact information.
    'company' => [
        'legal_name'   => 'Mega Plus Tours and Travels Pvt. Ltd.',
        'phone'        => '+977-1-4000000',            // PLACEHOLDER
        'phone_alt'    => '+977-9800000000',           // PLACEHOLDER
        'whatsapp'     => '9779800000000',             // PLACEHOLDER — digits only, with country code
        'email'        => 'info@megaplustours.com',    // PLACEHOLDER
        'email_sales'  => 'sales@megaplustours.com',   // PLACEHOLDER
        'address'      => 'Kamaladi Marg, Ward No. 28',// PLACEHOLDER
        'city'         => 'Kathmandu',
        'state'        => 'Bagmati Province',
        'postal_code'  => '44600',
        'country'      => 'Nepal',
        'country_code' => 'NP',
        'latitude'     => '27.7089',
        'longitude'    => '85.3206',
        'map_embed'    => 'https://www.google.com/maps?q=Kamaladi,Kathmandu,Nepal&output=embed',
        'map_link'     => 'https://maps.google.com/?q=Kamaladi,Kathmandu,Nepal',
        'license_no'   => 'Tourism Licence No. 0000/2024',  // PLACEHOLDER
        'pan_no'       => '600000000',                       // PLACEHOLDER
        'founded'      => '2012',
        'hours'        => [
            'Sunday – Friday'  => '9:00 AM – 6:00 PM',
            'Saturday'         => '10:00 AM – 2:00 PM (by appointment)',
            'Public holidays'  => 'Closed — WhatsApp monitored',
        ],
        'social' => [
            'facebook'  => 'https://facebook.com/',   // PLACEHOLDER
            'instagram' => 'https://instagram.com/',  // PLACEHOLDER
            'tiktok'    => 'https://tiktok.com/',     // PLACEHOLDER
            'youtube'   => 'https://youtube.com/',    // PLACEHOLDER
            'linkedin'  => 'https://linkedin.com/',   // PLACEHOLDER
            'twitter'   => 'https://x.com/',          // PLACEHOLDER
        ],
        'memberships' => ['NATTA', 'IATA Accredited Agent', 'Nepal Tourism Board'], // PLACEHOLDER
    ],

    /* ----------------------------------------------------------- currency */
    'currency' => [
        'base'  => 'NPR',
        // Indicative display rates: 1 NPR = x. Update from the admin settings
        // screen or wire a rates API — these are for display only.
        'rates' => [
            'NPR' => ['symbol' => 'Rs.', 'rate' => 1.0,       'label' => 'Nepali Rupee',  'decimals' => 0],
            'USD' => ['symbol' => '$',   'rate' => 0.0075,    'label' => 'US Dollar',     'decimals' => 0],
            'EUR' => ['symbol' => '€',   'rate' => 0.0069,    'label' => 'Euro',          'decimals' => 0],
            'INR' => ['symbol' => '₹',   'rate' => 0.625,     'label' => 'Indian Rupee',  'decimals' => 0],
            'AUD' => ['symbol' => 'A$',  'rate' => 0.0114,    'label' => 'Australian Dollar', 'decimals' => 0],
            'GBP' => ['symbol' => '£',   'rate' => 0.0059,    'label' => 'Pound Sterling','decimals' => 0],
        ],
    ],

    /* ----------------------------------------------------------- language */
    'locales' => [
        'en' => ['label' => 'English', 'native' => 'English', 'dir' => 'ltr'],
        'ne' => ['label' => 'Nepali',  'native' => 'नेपाली',   'dir' => 'ltr'],
    ],

    /* ---------------------------------------------------------------- SEO */
    'seo' => [
        'default_title'       => 'Mega Plus Tours and Travels — Holiday Packages from Nepal',
        'title_suffix'        => ' | Mega Plus Tours and Travels',
        'default_description' => 'Plan domestic and international holidays with Mega Plus Tours and Travels. Tailor-made tour packages, flights, hotels and visa assistance from Kathmandu, Nepal.',
        'default_image'       => '/assets/img/brand/og-default.jpg',
        'twitter_handle'      => '@megaplustours', // PLACEHOLDER
        'google_analytics'    => env('GA_MEASUREMENT_ID', ''),     // e.g. G-XXXXXXXXXX
        'google_site_verify'  => env('GOOGLE_SITE_VERIFICATION', ''),
        'facebook_pixel'      => env('FACEBOOK_PIXEL_ID', ''),
    ],

    /* ---------------------------------------------------------------- mail */
    'mail' => [
        'from_name'  => 'Mega Plus Tours and Travels',
        'from_email' => env('MAIL_FROM', 'noreply@megaplustours.com'),
        'to_email'   => env('MAIL_TO', 'info@megaplustours.com'),
        'enabled'    => (bool) env('MAIL_ENABLED', false),

        // log  — write the message to the log and send nothing (local default)
        // mail — PHP's mail(), which needs a local MTA: cPanel yes, container no
        // smtp — talk to a real SMTP server; the only option that works on Vercel
        'driver'     => env('MAIL_DRIVER', 'log'),
        'smtp' => [
            'host'       => env('SMTP_HOST', ''),
            'port'       => (int) env('SMTP_PORT', 587),
            'username'   => env('SMTP_USERNAME', ''),
            'password'   => env('SMTP_PASSWORD', ''),
            'encryption' => env('SMTP_ENCRYPTION', 'tls'),  // tls (STARTTLS) | ssl | none
            'timeout'    => (int) env('SMTP_TIMEOUT', 12),
        ],
    ],

    /* -------------------------------------------------------------- session */
    'session' => [
        // files    — PHP's own file sessions (cPanel, XAMPP)
        // database — a row per session, so logins survive on a host where the
        //            filesystem is not shared between instances (Vercel)
        'driver' => env('SESSION_DRIVER', 'files'),
    ],

    /* -------------------------------------------------------------- logging */
    'logging' => [
        // file   — storage/logs/*.log
        // stderr — the platform's log stream (Vercel, Docker)
        'driver' => env('LOG_DRIVER', 'file'),
        'path'   => dirname(__DIR__) . '/storage/logs',
    ],

    /* -------------------------------------------------------------- media */
    'uploads' => [
        // local    — files under public/uploads (cPanel, XAMPP)
        // database — bytes in the media table, served by /media/… with a long
        //            cache header; needed where the disk is not writable or not
        //            shared between instances (Vercel)
        'driver'     => env('STORAGE_DRIVER', 'local'),
        'path'       => dirname(__DIR__) . '/public/uploads',
        'url'        => '/uploads',
        'max_bytes'  => 6 * 1024 * 1024,
        'mimes'      => ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'],
        'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'],
    ],

    /* ------------------------------------------------------------ security */
    'security' => [
        'session_name'      => 'megaplus_session',
        'session_lifetime'  => 7200,
        'login_max_attempts'=> 6,
        'login_lockout'     => 900, // seconds
    ],
];
