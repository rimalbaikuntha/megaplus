<?php

declare(strict_types=1);

namespace App\Core;

/**
 * First-party page-view counting. Google Analytics is wired separately in the
 * layout; this gives the dashboard numbers that work even when a visitor
 * blocks third-party scripts.
 */
final class Analytics
{
    private const BOTS = '/bot|crawl|spider|slurp|facebookexternalhit|bingpreview|headless|lighthouse|pingdom|uptime/i';

    public static function record(string $path): void
    {
        if (PHP_SAPI === 'cli' || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            return;
        }
        if (str_starts_with($path, '/admin') || str_starts_with($path, '/assets') || str_starts_with($path, '/uploads')) {
            return;
        }
        $agent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        if ($agent === '' || preg_match(self::BOTS, $agent)) {
            return;
        }

        try {
            if (!Database::tableExists('page_views')) {
                return;
            }
            Database::insert('page_views', [
                'path'       => mb_substr($path, 0, 255),
                'referrer'   => mb_substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 255),
                'visitor'    => self::visitorHash(),
                'device'     => self::device($agent),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // Never break a page render over analytics.
        }
    }

    /** A rotating, salted hash — enough to count unique visitors, not to identify one. */
    private static function visitorHash(): string
    {
        return substr(hash_hmac(
            'sha256',
            ActivityLog::ip() . ($_SERVER['HTTP_USER_AGENT'] ?? '') . date('Y-m-d'),
            (string) config('app.key')
        ), 0, 24);
    }

    private static function device(string $agent): string
    {
        if (preg_match('/ipad|tablet|playbook|silk/i', $agent)) {
            return 'tablet';
        }
        if (preg_match('/mobile|android|iphone|ipod|blackberry|windows phone/i', $agent)) {
            return 'mobile';
        }
        return 'desktop';
    }

    /* ------------------------------------------------------- reporting */

    public static function totals(int $days = 30): array
    {
        $since = date('Y-m-d 00:00:00', strtotime("-{$days} days"));
        try {
            return [
                'views'    => (int) Database::scalar('SELECT COUNT(*) FROM page_views WHERE created_at >= ?', [$since]),
                'visitors' => (int) Database::scalar('SELECT COUNT(DISTINCT visitor) FROM page_views WHERE created_at >= ?', [$since]),
                'today'    => (int) Database::scalar('SELECT COUNT(*) FROM page_views WHERE created_at >= ?', [date('Y-m-d 00:00:00')]),
            ];
        } catch (\Throwable) {
            return ['views' => 0, 'visitors' => 0, 'today' => 0];
        }
    }

    /** Daily series for the dashboard chart. */
    public static function daily(int $days = 30): array
    {
        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $series[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        try {
            $since = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));
            $rows = Database::select(
                "SELECT substr(created_at, 1, 10) AS d, COUNT(*) AS c
                 FROM page_views WHERE created_at >= ? GROUP BY d",
                [$since]
            );
            foreach ($rows as $row) {
                if (isset($series[$row['d']])) {
                    $series[$row['d']] = (int) $row['c'];
                }
            }
        } catch (\Throwable) {
            // empty series is fine
        }
        return $series;
    }

    public static function topPages(int $days = 30, int $limit = 10): array
    {
        try {
            $since = date('Y-m-d 00:00:00', strtotime("-{$days} days"));
            return Database::select(
                'SELECT path, COUNT(*) AS views FROM page_views WHERE created_at >= ?
                 GROUP BY path ORDER BY views DESC LIMIT ' . max(1, min(50, $limit)),
                [$since]
            );
        } catch (\Throwable) {
            return [];
        }
    }

    public static function deviceSplit(int $days = 30): array
    {
        try {
            $since = date('Y-m-d 00:00:00', strtotime("-{$days} days"));
            $rows = Database::select(
                'SELECT device, COUNT(*) AS c FROM page_views WHERE created_at >= ? GROUP BY device',
                [$since]
            );
            $out = ['mobile' => 0, 'desktop' => 0, 'tablet' => 0];
            foreach ($rows as $row) {
                $out[$row['device'] ?? 'desktop'] = (int) $row['c'];
            }
            return $out;
        } catch (\Throwable) {
            return ['mobile' => 0, 'desktop' => 0, 'tablet' => 0];
        }
    }

    public static function topReferrers(int $days = 30, int $limit = 8): array
    {
        try {
            $since = date('Y-m-d 00:00:00', strtotime("-{$days} days"));
            $rows = Database::select(
                "SELECT referrer, COUNT(*) AS c FROM page_views
                 WHERE created_at >= ? AND referrer <> '' GROUP BY referrer ORDER BY c DESC LIMIT 40",
                [$since]
            );
            $hosts = [];
            foreach ($rows as $row) {
                $host = parse_url((string) $row['referrer'], PHP_URL_HOST) ?: 'direct';
                $host = preg_replace('/^www\./', '', (string) $host) ?? $host;
                if (str_contains((string) config('app.url'), (string) $host)) {
                    continue;
                }
                $hosts[$host] = ($hosts[$host] ?? 0) + (int) $row['c'];
            }
            arsort($hosts);
            return array_slice($hosts, 0, $limit, true);
        } catch (\Throwable) {
            return [];
        }
    }
}
