<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Subscriber;

/**
 * Newsletter list. Everyone here asked to be on it, and the unsubscribe link in
 * every email flips them to 'unsubscribed' — those rows stay so a later signup
 * form can never quietly re-add someone who opted out.
 */
final class SubscriberController extends AdminController
{
    private const PER_PAGE = 50;

    public function index(): void
    {
        $this->require('subscribers');

        $status = str_input('status');
        $search = str_input('q');

        $where    = [];
        $bindings = [];

        if (in_array($status, ['subscribed', 'unsubscribed'], true)) {
            $where[] = 'status = ?';
            $bindings[] = $status;
        }
        if ($search !== '') {
            $where[] = '(email LIKE ? OR name LIKE ?)';
            $bindings[] = '%' . $search . '%';
            $bindings[] = '%' . $search . '%';
        }

        $clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total  = (int) Database::scalar('SELECT COUNT(*) FROM subscribers' . $clause, $bindings);
        $page   = $this->page();
        $offset = ($page - 1) * self::PER_PAGE;

        $rows = Database::select(
            'SELECT * FROM subscribers' . $clause . ' ORDER BY id DESC LIMIT ' . self::PER_PAGE . ' OFFSET ' . $offset,
            $bindings
        );

        $this->render('admin/subscribers', [
            'title'   => 'Subscribers',
            'rows'    => $rows,
            'total'   => $total,
            'page'    => $page,
            'pages'   => (int) max(1, ceil($total / self::PER_PAGE)),
            'status'  => $status,
            'search'  => $search,
            'query'   => $this->query(),
            'counts'  => [
                'subscribed'   => (int) Database::scalar("SELECT COUNT(*) FROM subscribers WHERE status = 'subscribed'"),
                'unsubscribed' => (int) Database::scalar("SELECT COUNT(*) FROM subscribers WHERE status = 'unsubscribed'"),
                'month'        => (int) Database::scalar('SELECT COUNT(*) FROM subscribers WHERE created_at >= ?', [date('Y-m-d 00:00:00', strtotime('-30 days'))]),
            ],
            'sources' => Database::select(
                'SELECT source, COUNT(*) AS c FROM subscribers GROUP BY source ORDER BY c DESC'
            ),
        ]);
    }

    public function export(): void
    {
        // Both: working the inquiry pipeline does not entitle someone to the mailing list.
        $this->require('subscribers');
        $this->require('export');

        $rows = Database::select("SELECT * FROM subscribers WHERE status = 'subscribed' ORDER BY id DESC");
        $out  = [];
        foreach ($rows as $row) {
            $out[] = [
                'Email'       => (string) $row['email'],
                'Name'        => (string) ($row['name'] ?? ''),
                'Signed up'   => (string) $row['created_at'],
                'Source'      => (string) ($row['source'] ?? ''),
                'Language'    => (string) ($row['locale'] ?? 'en'),
            ];
        }

        ActivityLog::record('subscribers.exported', 'subscriber', 0, count($out) . ' rows');
        $this->csv('megaplus-subscribers-' . date('Y-m-d') . '.csv', $out);
    }

    public function destroy(array $params): void
    {
        $this->require('subscribers');
        Csrf::verify();

        $id  = (int) $params['id'];
        $row = Subscriber::find($id);
        if (!$row) {
            $this->back('/admin/subscribers', 'That subscriber no longer exists.', 'error');
        }

        Subscriber::delete($id);
        ActivityLog::record('subscriber.deleted', 'subscriber', $id, (string) $row['email']);

        $this->back('/admin/subscribers', 'Removed. If they signed up again they would be added back — to keep them off the list for good, leave them as unsubscribed instead.');
    }
}
