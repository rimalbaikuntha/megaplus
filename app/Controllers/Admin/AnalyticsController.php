<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Analytics;
use App\Core\Database;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Post;

/**
 * First-party traffic figures, counted on this server.
 *
 * Deliberately modest: page views, rough visitor counts, the pages people land
 * on, and how inquiries relate to them. Bots are filtered and visitors are a
 * salted daily hash, so nothing here identifies a person — and nothing here
 * tries to compete with Google Analytics, which you can switch on in Settings.
 */
final class AnalyticsController extends AdminController
{
    private const RANGES = [7 => 'Last 7 days', 30 => 'Last 30 days', 90 => 'Last 90 days'];

    public function index(): void
    {
        $this->require('analytics');

        $days = (int) (str_input('days') ?: 30);
        if (!isset(self::RANGES[$days])) {
            $days = 30;
        }

        $since    = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));
        $previous = date('Y-m-d 00:00:00', strtotime('-' . (($days * 2) - 1) . ' days'));

        $totals     = Analytics::totals($days);
        $priorViews = (int) Database::scalar(
            'SELECT COUNT(*) FROM page_views WHERE created_at >= ? AND created_at < ?',
            [$previous, $since]
        );

        $inquiries = (int) Database::scalar('SELECT COUNT(*) FROM inquiries WHERE created_at >= ?', [$since]);
        $visitors  = (int) $totals['visitors'];

        $this->render('admin/analytics', [
            'title'      => 'Analytics',
            'days'       => $days,
            'ranges'     => self::RANGES,
            'totals'     => $totals,
            'change'     => $priorViews > 0 ? round((($totals['views'] - $priorViews) / $priorViews) * 100) : null,
            'series'     => Analytics::daily($days),
            'topPages'   => Analytics::topPages($days, 15),
            'devices'    => Analytics::deviceSplit($days),
            'referrers'  => Analytics::topReferrers($days, 8),
            'inquiries'  => $inquiries,
            'conversion' => $visitors > 0 ? round($inquiries / $visitors * 100, 1) : null,
            'byType'     => Database::select(
                'SELECT type, COUNT(*) AS c FROM inquiries WHERE created_at >= ? GROUP BY type ORDER BY c DESC',
                [$since]
            ),
            'topPackages'     => Package::all([], 'views DESC', 8),
            'topDestinations' => Destination::all([], 'views DESC', 8),
            'topPosts'        => Post::all(['status' => 'published'], 'views DESC', 6),
            'firstView'       => (string) (Database::scalar('SELECT MIN(created_at) FROM page_views') ?: ''),
        ]);
    }
}
