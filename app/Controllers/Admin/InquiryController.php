<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Mailer;
use App\Models\Inquiry;
use App\Models\User;

final class InquiryController extends AdminController
{
    private const PER_PAGE = 25;

    public function index(): void
    {
        $this->require('inquiries');

        $filters = [
            'status'   => str_input('status'),
            'type'     => str_input('type'),
            'priority' => str_input('priority'),
            'q'        => str_input('q'),
            'from'     => str_input('from'),
            'to'       => str_input('to'),
            'sort'     => str_input('sort') ?: 'newest',
        ];
        if (str_input('mine') === '1') {
            $filters['assigned_to'] = Auth::id();
        } elseif (int_input('assigned') > 0) {
            $filters['assigned_to'] = int_input('assigned');
        }

        $page   = $this->page();
        $result = Inquiry::filter($filters, self::PER_PAGE, $page);

        $this->render('admin/inquiries', [
            'title'        => 'Inquiries',
            'items'        => $result['items'],
            'total'        => $result['total'],
            'page'         => $page,
            'pages'        => (int) max(1, ceil($result['total'] / self::PER_PAGE)),
            'filters'      => $filters,
            'query'        => $this->query(),
            'statusCounts' => Inquiry::statusCounts(),
            'staff'        => User::assignableOptions(),
        ]);
    }

    public function show(array $args): void
    {
        $this->require('inquiries');

        $inquiry = Inquiry::find((int) ($args['id'] ?? 0));
        if (!$inquiry) {
            $this->back('/admin/inquiries', 'That inquiry no longer exists.', 'error');
        }

        $this->render('admin/inquiry-show', [
            'title'   => $inquiry['reference'],
            'inquiry' => $inquiry,
            'staff'   => User::assignableOptions(),
            'related' => Inquiry::all(
                ['email' => $inquiry['email'], 'id <> ' . (int) $inquiry['id']],
                'id DESC',
                5
            ),
        ]);
    }

    public function update(array $args): void
    {
        $this->require('inquiries');
        Csrf::verify();

        $id = (int) ($args['id'] ?? 0);
        $inquiry = Inquiry::find($id);
        if (!$inquiry) {
            $this->back('/admin/inquiries', 'That inquiry no longer exists.', 'error');
        }

        $status   = str_input('status');
        $priority = str_input('priority');

        $data = [
            'admin_notes'   => mb_substr(trim((string) ($_POST['admin_notes'] ?? '')), 0, 4000),
            'assigned_to'   => int_input('assigned_to') ?: null,
            'quoted_amount' => str_input('quoted_amount') !== '' ? (float) str_input('quoted_amount') : null,
        ];
        if (isset(Inquiry::STATUSES[$status])) {
            $data['status'] = $status;
        }
        if (isset(Inquiry::PRIORITIES[$priority])) {
            $data['priority'] = $priority;
        }

        Inquiry::update($id, $data);
        ActivityLog::record('inquiry.updated', 'inquiry', $id, $inquiry['reference'] . ' → ' . ($data['status'] ?? $inquiry['status']));

        $this->back('/admin/inquiries/' . $id, 'Inquiry updated.');
    }

    /** Send the customer a written reply and record it against the inquiry. */
    public function reply(array $args): void
    {
        $this->require('inquiries');
        Csrf::verify();

        $id = (int) ($args['id'] ?? 0);
        $inquiry = Inquiry::find($id);
        if (!$inquiry) {
            $this->back('/admin/inquiries', 'That inquiry no longer exists.', 'error');
        }

        $body = trim((string) ($_POST['reply'] ?? ''));
        if ($body === '') {
            $this->back('/admin/inquiries/' . $id, 'Write something before sending.', 'error');
        }
        if (!filter_var((string) $inquiry['email'], FILTER_VALIDATE_EMAIL)) {
            $this->back('/admin/inquiries/' . $id, 'This inquiry has no usable email address — call or WhatsApp them instead.', 'error');
        }

        $sent = Mailer::send(
            (string) $inquiry['email'],
            'Re: your inquiry ' . $inquiry['reference'] . ' — ' . config('app.name'),
            $this->replyHtml($inquiry, $body)
        );

        Inquiry::update($id, [
            'admin_reply' => $body,
            'status'      => $inquiry['status'] === 'new' ? 'in_progress' : $inquiry['status'],
        ]);
        ActivityLog::record('inquiry.replied', 'inquiry', $id, (string) $inquiry['reference']);

        $this->back(
            '/admin/inquiries/' . $id,
            $sent
                ? 'Reply sent to ' . $inquiry['email'] . '.'
                : 'Reply saved against the inquiry, but not sent: email is switched off here, so it went to '
                    . Mailer::logLocation() . ' instead. Set MAIL_DRIVER and MAIL_ENABLED to send for real.',
            $sent ? 'success' : 'info'
        );
    }

    public function destroy(array $args): void
    {
        $this->require('inquiries');
        Csrf::verify();

        $id = (int) ($args['id'] ?? 0);
        $inquiry = Inquiry::find($id);
        if ($inquiry) {
            Inquiry::delete($id);
            ActivityLog::record('inquiry.deleted', 'inquiry', $id, (string) $inquiry['reference']);
        }

        $this->back('/admin/inquiries', 'Inquiry deleted.');
    }

    /** Status changes applied to a tick-box selection. */
    public function bulk(): void
    {
        $this->require('inquiries');
        Csrf::verify();

        $ids    = array_filter(array_map('intval', (array) ($_POST['ids'] ?? [])));
        $action = str_input('action');

        if ($ids === []) {
            $this->back('/admin/inquiries', 'Nothing was selected.', 'error');
        }

        $changed = 0;
        foreach ($ids as $id) {
            if ($action === 'delete') {
                Inquiry::delete($id);
                $changed++;
                continue;
            }
            if (isset(Inquiry::STATUSES[$action])) {
                Inquiry::update($id, ['status' => $action]);
                $changed++;
            }
        }

        ActivityLog::record('inquiry.bulk', 'inquiry', 0, $action . ' × ' . $changed);
        $this->back('/admin/inquiries', $changed . ' ' . ($changed === 1 ? 'inquiry' : 'inquiries') . ' updated.');
    }

    /** CSV with a BOM — opens straight into Excel, Numbers or Sheets. */
    public function export(): void
    {
        $this->require('export');

        $filters = [
            'status'   => str_input('status'),
            'type'     => str_input('type'),
            'priority' => str_input('priority'),
            'q'        => str_input('q'),
            'from'     => str_input('from'),
            'to'       => str_input('to'),
            'sort'     => 'oldest',
        ];

        $rows = Inquiry::forExport($filters);
        ActivityLog::record('inquiry.exported', 'inquiry', 0, count($rows) . ' rows');

        $this->csv('megaplus-inquiries-' . date('Y-m-d') . '.csv', $rows);
    }

    private function replyHtml(array $inquiry, string $body): string
    {
        $paragraphs = '';
        foreach (preg_split('/\n\s*\n/', $body) ?: [] as $block) {
            $paragraphs .= '<p style="margin:0 0 14px;line-height:1.65">' . nl2br(e(trim($block))) . '</p>';
        }

        return '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#243B53;max-width:600px">'
            . '<p style="margin:0 0 14px">Dear ' . e((string) $inquiry['name']) . ',</p>'
            . $paragraphs
            . '<p style="margin:22px 0 6px;font-size:13px;color:#5B748D">'
            . 'Your reference is <strong>' . e((string) $inquiry['reference']) . '</strong>. '
            . 'Reply to this email and it reaches the same consultant.</p>'
            . '<hr style="border:0;border-top:1px solid #D7E1EA;margin:18px 0">'
            . '<p style="margin:0;font-size:13px;color:#5B748D">'
            . e((string) config('company.legal_name')) . '<br>'
            . e((string) config('company.address')) . ', ' . e((string) config('company.city')) . '<br>'
            . e((string) config('company.phone')) . ' &middot; ' . e((string) config('company.email'))
            . '</p></div>';
    }
}
