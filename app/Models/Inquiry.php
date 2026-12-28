<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Every lead the site produces lands here: package inquiries, custom trip
 * briefs, flight and hotel requests, visa questions and plain contact-form
 * messages. One table keeps the pipeline and the Excel export honest.
 */
final class Inquiry extends Model
{
    protected static string $table = 'inquiries';
    protected static string $orderBy = 'id DESC';
    protected static array $jsonColumns = ['payload'];

    public const TYPES = [
        'package'     => 'Package Inquiry',
        'custom_trip' => 'Custom Trip Request',
        'flight'      => 'Flight Inquiry',
        'hotel'       => 'Hotel Inquiry',
        'visa'        => 'Visa Assistance',
        'contact'     => 'General Contact',
        'callback'    => 'Callback Request',
        'group'       => 'Group / Corporate',
        'quote'       => 'Quotation Request',
    ];

    public const STATUSES = [
        'new'         => ['label' => 'New',          'tone' => 'blue'],
        'in_progress' => ['label' => 'In progress',  'tone' => 'amber'],
        'quoted'      => ['label' => 'Quoted',       'tone' => 'violet'],
        'confirmed'   => ['label' => 'Confirmed',    'tone' => 'green'],
        'closed'      => ['label' => 'Closed',       'tone' => 'slate'],
        'lost'        => ['label' => 'Lost',         'tone' => 'red'],
    ];

    public const PRIORITIES = ['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];

    /** Human-readable, non-sequential-looking reference. */
    public static function makeReference(string $type = 'general'): string
    {
        $prefix = match ($type) {
            'flight'      => 'FL',
            'hotel'       => 'HT',
            'visa'        => 'VS',
            'custom_trip' => 'CT',
            'package'     => 'PK',
            'group'       => 'GR',
            'quote'       => 'QT',
            default       => 'MP',
        };
        do {
            $reference = sprintf('%s-%s-%s', $prefix, date('ymd'), strtoupper(bin2hex(random_bytes(2))));
        } while (self::findBy('reference', $reference) !== null);

        return $reference;
    }

    public static function store(array $data): array
    {
        $type = (string) ($data['type'] ?? 'contact');
        $record = [
            'reference'           => self::makeReference($type),
            'type'                => $type,
            'name'                => (string) ($data['name'] ?? ''),
            'email'               => (string) ($data['email'] ?? ''),
            'phone'               => (string) ($data['phone'] ?? ''),
            'country'             => (string) ($data['country'] ?? ''),
            'subject'             => (string) ($data['subject'] ?? ''),
            'message'             => (string) ($data['message'] ?? ''),
            'destination'         => (string) ($data['destination'] ?? ''),
            'departure_city'      => (string) ($data['departure_city'] ?? ''),
            'travel_date'         => (string) ($data['travel_date'] ?? ''),
            'return_date'         => (string) ($data['return_date'] ?? ''),
            'travellers_adults'   => (int) ($data['travellers_adults'] ?? 1),
            'travellers_children' => (int) ($data['travellers_children'] ?? 0),
            'budget_min'          => $data['budget_min'] !== null && $data['budget_min'] !== '' ? (float) $data['budget_min'] : null,
            'budget_max'          => $data['budget_max'] !== null && $data['budget_max'] !== '' ? (float) $data['budget_max'] : null,
            'package_id'          => !empty($data['package_id']) ? (int) $data['package_id'] : null,
            'destination_id'      => !empty($data['destination_id']) ? (int) $data['destination_id'] : null,
            'payload'             => $data['payload'] ?? [],
            'status'              => 'new',
            'priority'            => (string) ($data['priority'] ?? 'normal'),
            'source'              => (string) ($data['source'] ?? 'website'),
            'page'                => mb_substr((string) ($data['page'] ?? ''), 0, 200),
            'ip'                  => \App\Core\ActivityLog::ip(),
            'user_agent'          => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
            'locale'              => \App\Core\Lang::locale(),
            'created_at'          => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        $id = self::create($record);
        $record['id'] = $id;
        return $record;
    }

    /** Dashboard pipeline query. */
    public static function filter(array $filters, int $perPage = 20, int $page = 1): array
    {
        $where = ['1 = 1'];
        $bindings = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $where[] = 'status = ?';
            $bindings[] = $filters['status'];
        }
        if (!empty($filters['type']) && $filters['type'] !== 'all') {
            $where[] = 'type = ?';
            $bindings[] = $filters['type'];
        }
        if (!empty($filters['priority']) && $filters['priority'] !== 'all') {
            $where[] = 'priority = ?';
            $bindings[] = $filters['priority'];
        }
        if (!empty($filters['assigned_to'])) {
            $where[] = 'assigned_to = ?';
            $bindings[] = (int) $filters['assigned_to'];
        }
        if (!empty($filters['q'])) {
            $like = '%' . $filters['q'] . '%';
            $where[] = '(LOWER(name) LIKE LOWER(?) OR LOWER(email) LIKE LOWER(?) OR phone LIKE ? OR LOWER(reference) LIKE LOWER(?) OR LOWER(destination) LIKE LOWER(?) OR LOWER(message) LIKE LOWER(?))';
            array_push($bindings, $like, $like, $like, $like, $like, $like);
        }
        if (!empty($filters['from'])) {
            $where[] = 'created_at >= ?';
            $bindings[] = $filters['from'] . ' 00:00:00';
        }
        if (!empty($filters['to'])) {
            $where[] = 'created_at <= ?';
            $bindings[] = $filters['to'] . ' 23:59:59';
        }

        $clause = ' WHERE ' . implode(' AND ', $where);
        $order = match ($filters['sort'] ?? 'newest') {
            'oldest'   => 'created_at ASC',
            'priority' => "CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END, created_at DESC",
            'name'     => 'name ASC',
            default    => 'created_at DESC',
        };

        $total   = (int) Database::scalar('SELECT COUNT(*) FROM inquiries' . $clause, $bindings);
        $perPage = max(1, min(200, $perPage));
        $offset  = (max(1, $page) - 1) * $perPage;

        $items = Database::select(
            'SELECT * FROM inquiries' . $clause . ' ORDER BY ' . $order . " LIMIT {$perPage} OFFSET {$offset}",
            $bindings
        );

        return ['items' => array_map([self::class, 'hydrate'], $items), 'total' => $total];
    }

    /** Counts per status, for the pipeline tabs. */
    public static function statusCounts(): array
    {
        $rows = Database::select('SELECT status, COUNT(*) AS c FROM inquiries GROUP BY status');
        $out = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($rows as $row) {
            $out[(string) $row['status']] = (int) $row['c'];
        }
        return $out;
    }

    public static function typeCounts(): array
    {
        $rows = Database::select('SELECT type, COUNT(*) AS c FROM inquiries GROUP BY type ORDER BY c DESC');
        $out = [];
        foreach ($rows as $row) {
            $out[(string) $row['type']] = (int) $row['c'];
        }
        return $out;
    }

    public static function countSince(string $datetime): int
    {
        return (int) Database::scalar('SELECT COUNT(*) FROM inquiries WHERE created_at >= ?', [$datetime]);
    }

    /** Daily lead volume for the dashboard chart. */
    public static function daily(int $days = 30): array
    {
        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $series[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        $since = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));
        foreach (Database::select(
            'SELECT substr(created_at, 1, 10) AS d, COUNT(*) AS c FROM inquiries WHERE created_at >= ? GROUP BY d',
            [$since]
        ) as $row) {
            if (isset($series[$row['d']])) {
                $series[$row['d']] = (int) $row['c'];
            }
        }
        return $series;
    }

    /** Public, privacy-safe status lookup for the "track my inquiry" page. */
    public static function track(string $reference, string $emailOrPhone): ?array
    {
        $row = Database::selectOne(
            'SELECT reference, type, status, destination, travel_date, created_at, updated_at, admin_reply, name
             FROM inquiries WHERE UPPER(reference) = UPPER(?)',
            [trim($reference)]
        );
        if (!$row) {
            return null;
        }

        $full = Database::selectOne('SELECT email, phone FROM inquiries WHERE UPPER(reference) = UPPER(?)', [trim($reference)]);
        $needle = strtolower(trim($emailOrPhone));
        $email  = strtolower((string) ($full['email'] ?? ''));
        $phone  = preg_replace('/\D+/', '', (string) ($full['phone'] ?? '')) ?? '';
        $needleDigits = preg_replace('/\D+/', '', $needle) ?? '';

        $matches = ($email !== '' && hash_equals($email, $needle))
            || ($phone !== '' && $needleDigits !== '' && str_ends_with($phone, substr($needleDigits, -8)));

        return $matches ? $row : null;
    }

    public static function statusLabel(?string $status): string
    {
        return self::STATUSES[(string) $status]['label'] ?? 'New';
    }

    public static function statusTone(?string $status): string
    {
        return self::STATUSES[(string) $status]['tone'] ?? 'blue';
    }

    public static function typeLabel(?string $type): string
    {
        return self::TYPES[(string) $type] ?? 'Inquiry';
    }

    /** Rows shaped for the Excel/CSV export. */
    public static function forExport(array $filters): array
    {
        $result = self::filter($filters, 5000, 1);
        $rows = [];
        foreach ($result['items'] as $item) {
            $rows[] = [
                'Reference'   => $item['reference'],
                'Date'        => $item['created_at'],
                'Type'        => self::typeLabel($item['type']),
                'Status'      => self::statusLabel($item['status']),
                'Priority'    => ucfirst((string) $item['priority']),
                'Name'        => $item['name'],
                'Email'       => $item['email'],
                'Phone'       => $item['phone'],
                'Country'     => $item['country'],
                'Destination' => $item['destination'],
                'Departing'   => $item['departure_city'],
                'Travel date' => $item['travel_date'],
                'Return date' => $item['return_date'],
                'Adults'      => $item['travellers_adults'],
                'Children'    => $item['travellers_children'],
                'Budget min'  => $item['budget_min'],
                'Budget max'  => $item['budget_max'],
                'Message'     => preg_replace('/\s+/', ' ', (string) $item['message']),
                'Admin notes' => preg_replace('/\s+/', ' ', (string) ($item['admin_notes'] ?? '')),
                'Source'      => $item['source'],
                'Page'        => $item['page'],
            ];
        }
        return $rows;
    }
}
