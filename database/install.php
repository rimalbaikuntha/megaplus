<?php
/**
 * Mega Plus — installer.
 *
 *   php database/install.php                 create schema + load starter content
 *   php database/install.php --seed-only     load content into an existing schema
 *   php database/install.php --fresh         drop everything and rebuild
 *
 * On MySQL, import database/schema.mysql.sql first (phpMyAdmin or the CLI),
 * then run this with --seed-only.
 */

declare(strict_types=1);

// Normally a command-line script. App\Core\Installer includes it instead,
// after defining MP_INSTALL_PROGRAMMATIC, so a host with no shell can still
// get its tables — see that class for the guard rails.
if (PHP_SAPI !== 'cli' && !defined('MP_INSTALL_PROGRAMMATIC')) {
    http_response_code(403);
    exit("The installer runs from the command line only.\n");
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;
use App\Models\Setting;

$args      = defined('MP_INSTALL_PROGRAMMATIC') ? (array) (MP_INSTALL_ARGS ?: []) : array_slice($argv, 1);
$seedOnly  = in_array('--seed-only', $args, true);
$fresh     = in_array('--fresh', $args, true);
$driver    = (string) config('database.driver');

if (!function_exists('say')) {
    function say(string $message, string $level = 'info'): void
    {
        // Colour codes belong in a terminal; when the installer is driven from
        // a web request the lines are collected for the log instead.
        if (defined('MP_INSTALL_PROGRAMMATIC')) {
            $GLOBALS['mp_install_log'][] = ($level === 'head' ? '' : '  ') . $message;
            return;
        }

        $prefix = match ($level) {
            'ok'    => "  \033[32m✓\033[0m ",
            'warn'  => "  \033[33m!\033[0m ",
            'error' => "  \033[31m✗\033[0m ",
            'head'  => "\n\033[1m",
            default => '    ',
        };
        $suffix = $level === 'head' ? "\033[0m" : '';
        echo $prefix . $message . $suffix . PHP_EOL;
    }
}

say('Mega Plus Tours and Travels — installer', 'head');
say('Driver: ' . $driver);

/* ---------------------------------------------------------------- schema */

if (!$seedOnly) {
    say('Building schema', 'head');

    if ($driver === 'sqlite') {
        $path = (string) config('database.sqlite.path');
        if ($fresh && is_file($path)) {
            Database::connection();   // close any WAL files cleanly
            @unlink($path);
            @unlink($path . '-wal');
            @unlink($path . '-shm');
            say('Removed the existing database file', 'ok');
        }

        $sql = file_get_contents(__DIR__ . '/schema.sqlite.sql');
        if ($sql === false) {
            say('Could not read schema.sqlite.sql', 'error');
            throw new RuntimeException('Could not read schema.sqlite.sql');
        }
        Database::connection()->exec($sql);
        say('SQLite schema created at ' . $path, 'ok');
    } else {
        $sql = file_get_contents(__DIR__ . '/schema.mysql.sql');
        if ($sql === false) {
            say('Could not read schema.mysql.sql', 'error');
            throw new RuntimeException('Could not read schema.mysql.sql');
        }
        // Strip comments, then run statement by statement.
        $sql = preg_replace('/^--.*$/m', '', $sql) ?? $sql;
        $pdo = Database::connection();
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
            $pdo->exec($statement);
        }
        say('MySQL schema created in database ' . config('database.mysql.database'), 'ok');
    }
}

/* ------------------------------------------------------------------ seed */

say('Loading starter content', 'head');

$seedDir = __DIR__ . '/seeds';

Database::transaction(static function () use ($seedDir): void {

    /* -- staff accounts ------------------------------------------------ */
    $staff = [
        ['name' => 'Site Administrator', 'email' => 'admin@megaplustours.com',      'role' => 'admin',      'password' => 'MegaPlus@2027'],
        ['name' => 'Sujata Rajbhandari', 'email' => 'sujata@megaplustours.com',     'role' => 'manager',    'password' => 'MegaPlus@2027'],
        ['name' => 'Pemba Sherpa',       'email' => 'pemba@megaplustours.com',      'role' => 'consultant', 'password' => 'MegaPlus@2027'],
        ['name' => 'Anup Shrestha',      'email' => 'anup@megaplustours.com',       'role' => 'editor',     'password' => 'MegaPlus@2027'],
    ];
    foreach ($staff as $person) {
        Database::insert('users', [
            'name'          => $person['name'],
            'email'         => $person['email'],
            'password_hash' => password_hash($person['password'], PASSWORD_DEFAULT),
            'role'          => $person['role'],
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
    say(count($staff) . ' staff accounts created', 'ok');

    /* -- destinations -------------------------------------------------- */
    $destinationIds = [];
    foreach (require $seedDir . '/destinations.php' as $row) {
        $row['gallery']    = json_encode($row['gallery'] ?? [], JSON_UNESCAPED_SLASHES);
        $row['highlights'] = json_encode($row['highlights'] ?? [], JSON_UNESCAPED_UNICODE);
        $row['tags']       = json_encode($row['tags'] ?? [], JSON_UNESCAPED_UNICODE);
        $row['status']     = 'published';
        $row['created_at'] = date('Y-m-d H:i:s');
        $destinationIds[$row['slug']] = Database::insert('destinations', $row);
    }
    say(count($destinationIds) . ' destinations loaded', 'ok');

    /* -- packages ------------------------------------------------------ */
    $packageIds = [];
    foreach (require $seedDir . '/packages.php' as $row) {
        $slug = (string) $row['slug'];
        $destinationSlug = (string) ($row['destination'] ?? '');
        unset($row['destination']);
        $row['destination_id'] = $destinationIds[$destinationSlug] ?? null;

        foreach (['gallery', 'itinerary', 'inclusions', 'exclusions', 'faqs', 'highlights', 'tags'] as $column) {
            $row[$column] = json_encode($row[$column] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        $row['status']     = 'published';
        $row['views']      = random_int(120, 2400);
        $row['created_at'] = date('Y-m-d H:i:s', strtotime('-' . random_int(10, 300) . ' days'));
        $row['updated_at'] = date('Y-m-d H:i:s');
        $packageIds[$slug] = Database::insert('packages', $row);
    }
    say(count($packageIds) . ' travel packages loaded', 'ok');

    /* -- experiences --------------------------------------------------- */
    $count = 0;
    foreach (require $seedDir . '/experiences.php' as $row) {
        $row['highlights']   = json_encode($row['highlights'] ?? [], JSON_UNESCAPED_UNICODE);
        $row['destinations'] = json_encode($row['destinations'] ?? [], JSON_UNESCAPED_SLASHES);
        $row['status']       = 'published';
        $row['created_at']   = date('Y-m-d H:i:s');
        Database::insert('experiences', $row);
        $count++;
    }
    say($count . ' experiences loaded', 'ok');

    /* -- testimonials -------------------------------------------------- */
    $count = 0;
    foreach (require $seedDir . '/testimonials.php' as $row) {
        $packageSlug = (string) ($row['package'] ?? '');
        unset($row['package']);
        $row['package_id'] = $packageIds[$packageSlug] ?? null;
        $row['status']     = 'approved';
        $row['created_at'] = date('Y-m-d H:i:s', strtotime('-' . random_int(5, 400) . ' days'));
        Database::insert('testimonials', $row);
        $count++;
    }
    say($count . ' testimonials loaded (sample content — replace before launch)', 'warn');

    /* -- blog ---------------------------------------------------------- */
    $count = 0;
    foreach (require $seedDir . '/posts.php' as $row) {
        $row['tags']         = json_encode($row['tags'] ?? [], JSON_UNESCAPED_UNICODE);
        $row['status']       = 'published';
        $row['views']        = random_int(80, 3200);
        $row['read_minutes'] = max(1, (int) round(str_word_count(strip_tags((string) $row['content'])) / 220));
        $row['created_at']   = $row['published_at'];
        Database::insert('posts', $row);
        $count++;
    }
    say($count . ' blog posts loaded', 'ok');

    /* -- banners ------------------------------------------------------- */
    $count = 0;
    foreach (require $seedDir . '/banners.php' as $row) {
        $row['created_at'] = date('Y-m-d H:i:s');
        Database::insert('banners', $row);
        $count++;
    }
    say($count . ' promotional banners loaded', 'ok');

    /* -- a few sample inquiries so the dashboard is not empty ---------- */
    $samples = [
        ['type' => 'package',     'name' => 'Ramesh Pokharel', 'email' => 'ramesh.sample@example.com', 'phone' => '+977-9800000001', 'destination' => 'Maldives',  'status' => 'new',         'priority' => 'high',   'message' => 'Looking at the 4-night Maldives honeymoon for mid-February. Is a beach villa upgrade possible for two nights?'],
        ['type' => 'flight',      'name' => 'Sita Lama',        'email' => 'sita.sample@example.com',   'phone' => '+977-9800000002', 'destination' => 'Dubai',     'status' => 'in_progress', 'priority' => 'normal', 'message' => 'Return Kathmandu to Dubai for two adults, flexible dates in March. Prefer direct.'],
        ['type' => 'visa',        'name' => 'Hari Bahadur Thapa','email' => 'hari.sample@example.com',  'phone' => '+977-9800000003', 'destination' => 'Schengen',  'status' => 'quoted',      'priority' => 'urgent', 'message' => 'Need help with a Schengen file for a family of four travelling in June. First time applying.'],
        ['type' => 'custom_trip', 'name' => 'Maya Gurung',      'email' => 'maya.sample@example.com',   'phone' => '+977-9800000004', 'destination' => 'Bali',      'status' => 'confirmed',   'priority' => 'normal', 'message' => 'Honeymoon in Bali, seven nights, budget around NPR 130,000 each. Want a private villa in Ubud.'],
        ['type' => 'hotel',       'name' => 'Binod Chaudhary',  'email' => 'binod.sample@example.com',  'phone' => '+977-9800000005', 'destination' => 'Pokhara',   'status' => 'closed',      'priority' => 'low',    'message' => 'Lakeside hotel in Pokhara, two rooms, this weekend.'],
        ['type' => 'group',       'name' => 'Nabin Khadka',     'email' => 'nabin.sample@example.com',  'phone' => '+977-9800000006', 'destination' => 'Thailand',  'status' => 'new',         'priority' => 'high',   'message' => 'Office group of 28 to Bangkok and Pattaya in April. Need a quote with group airfare.'],
    ];
    foreach ($samples as $i => $sample) {
        Database::insert('inquiries', array_merge([
            'reference'         => sprintf('MP-SAMPLE-%02d', $i + 1),
            'country'           => 'Nepal',
            'travellers_adults' => random_int(1, 4),
            'travellers_children' => random_int(0, 2),
            'source'            => 'website',
            'page'              => '/',
            'locale'            => 'en',
            'created_at'        => date('Y-m-d H:i:s', strtotime('-' . random_int(0, 21) . ' days')),
            'updated_at'        => date('Y-m-d H:i:s'),
        ], $sample));
    }
    say(count($samples) . ' sample inquiries loaded (delete these before launch)', 'warn');
});

/* -------------------------------------------------------------- settings */

Setting::setMany([
    'site_tagline'        => 'Explore More. Experience More. Travel Beyond Limits.',
    'hero_video_url'      => '',
    'announcement_enabled'=> '1',
    'inquiry_notify_email'=> (string) config('mail.to_email'),
    'installed_at'        => date('Y-m-d H:i:s'),
    'content_version'     => '1.0',
]);

say('Done', 'head');
say('Public site:     ' . config('app.url'), 'ok');
say('Admin dashboard: ' . config('app.url') . '/admin', 'ok');
echo PHP_EOL;
say('Sign in with admin@megaplustours.com / MegaPlus@2027', 'warn');
say('Change that password immediately — it is published in this repository.', 'warn');
echo PHP_EOL;
