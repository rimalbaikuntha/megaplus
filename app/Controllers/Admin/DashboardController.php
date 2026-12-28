<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Analytics;
use App\Core\Auth;
use App\Core\Database;
use App\Models\Destination;
use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\Testimonial;

final class DashboardController extends AdminController
{
    public function index(): void
    {
        $this->require('dashboard');

        $statusCounts = Inquiry::statusCounts();
        $week    = Inquiry::countSince(date('Y-m-d H:i:s', strtotime('-7 days')));
        $prior   = (int) Database::scalar(
            'SELECT COUNT(*) FROM inquiries WHERE created_at >= ? AND created_at < ?',
            [date('Y-m-d H:i:s', strtotime('-14 days')), date('Y-m-d H:i:s', strtotime('-7 days'))]
        );

        $this->render('admin/dashboard', [
            'title'        => 'Overview',
            'statusCounts' => $statusCounts,
            'typeCounts'   => Inquiry::typeCounts(),
            'openCount'    => (int) ($statusCounts['new'] ?? 0) + (int) ($statusCounts['in_progress'] ?? 0),
            'week'         => $week,
            'weekChange'   => $prior > 0 ? (int) round((($week - $prior) / $prior) * 100) : null,
            'daily'        => Inquiry::daily(30),
            'recent'       => Inquiry::filter([], 8, 1)['items'],
            'needsAction'  => Inquiry::filter(['status' => 'new'], 5, 1)['items'],
            'analytics'    => Analytics::totals(30),
            'topPages'     => Analytics::topPages(30, 6),
            'activity'     => Auth::isAdmin() ? ActivityLog::recent(10) : [],
            'catalogue'    => [
                'destinations' => Destination::count(['status' => 'published']),
                'packages'     => Package::count(['status' => 'published']),
                'drafts'       => Package::count(['status' => 'draft']) + Post::count(['status' => 'draft']),
                'posts'        => Post::count(['status' => 'published']),
                'pending'      => Testimonial::count(['status' => 'pending']),
                'subscribers'  => Subscriber::activeCount(),
            ],
            'topPackages'  => Package::all(['status' => 'published'], 'views DESC', 5),
            'expiring'     => $this->expiringOffers(),
        ]);
    }

    /** Live discounts that run out within a fortnight, so nobody forgets them. */
    private function expiringOffers(): array
    {
        return Database::select(
            "SELECT id, title, slug, discount_percent, valid_until FROM packages
             WHERE status = 'published' AND discount_percent > 0
               AND valid_until <> '' AND valid_until >= ? AND valid_until <= ?
             ORDER BY valid_until ASC LIMIT 5",
            [date('Y-m-d'), date('Y-m-d', strtotime('+14 days'))]
        );
    }
}
