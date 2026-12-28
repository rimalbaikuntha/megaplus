<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Notification mail via PHP's mail(), which is what shared hosting gives you.
 * When mail is disabled (local development) messages are written to
 * storage/logs/mail.log instead so nothing is silently lost.
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody, array $options = []): bool
    {
        $fromName  = (string) ($options['from_name'] ?? config('mail.from_name'));
        $fromEmail = (string) ($options['from_email'] ?? config('mail.from_email'));
        $replyTo   = (string) ($options['reply_to'] ?? $fromEmail);

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . self::encodeName($fromName) . ' <' . $fromEmail . '>',
            'Reply-To: ' . $replyTo,
            'X-Mailer: MegaPlus/1.0',
        ];

        $subjectEncoded = '=?UTF-8?B?' . base64_encode($subject) . '?=';

        if (!config('mail.enabled')) {
            self::log($to, $subject, $htmlBody, 'mail disabled — logged only');
            return true;
        }

        $sent = @mail($to, $subjectEncoded, $htmlBody, implode("\r\n", $headers));
        if (!$sent) {
            self::log($to, $subject, $htmlBody, 'mail() returned false');
        }
        return $sent;
    }

    /** Notify the office about a new inquiry. */
    public static function notifyInquiry(array $inquiry): void
    {
        $subject = sprintf('[%s] New %s inquiry — %s',
            (string) config('app.short_name'),
            str_replace('_', ' ', (string) ($inquiry['type'] ?? 'general')),
            (string) ($inquiry['reference'] ?? '')
        );

        $rows = '';
        $fields = [
            'Reference'   => $inquiry['reference'] ?? '',
            'Type'        => ucwords(str_replace('_', ' ', (string) ($inquiry['type'] ?? ''))),
            'Name'        => $inquiry['name'] ?? '',
            'Email'       => $inquiry['email'] ?? '',
            'Phone'       => $inquiry['phone'] ?? '',
            'Destination' => $inquiry['destination'] ?? '',
            'Travel date' => $inquiry['travel_date'] ?? '',
            'Travellers'  => trim(((string) ($inquiry['travellers_adults'] ?? '')) . ' adults, ' . ((string) ($inquiry['travellers_children'] ?? '0')) . ' children'),
            'Budget'      => $inquiry['budget_max'] ? 'up to NPR ' . number_format((float) $inquiry['budget_max']) : '',
            'Message'     => $inquiry['message'] ?? '',
        ];

        foreach ($fields as $label => $value) {
            if ((string) $value === '') {
                continue;
            }
            $rows .= '<tr><td style="padding:8px 14px;border-bottom:1px solid #e6edf3;color:#486581;font:600 13px system-ui">'
                . e($label)
                . '</td><td style="padding:8px 14px;border-bottom:1px solid #e6edf3;color:#102A43;font:400 14px system-ui">'
                . nl2br(e((string) $value))
                . '</td></tr>';
        }

        $body = '<div style="background:#f5f8fa;padding:28px;font-family:system-ui,sans-serif">'
            . '<div style="max-width:620px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;border:1px solid #e6edf3">'
            . '<div style="background:#102A43;padding:20px 24px;color:#fff">'
            . '<div style="font:700 17px system-ui;letter-spacing:.2px">New inquiry received</div>'
            . '<div style="font:400 13px system-ui;color:#9FB3C8;margin-top:4px">' . e((string) config('app.name')) . '</div>'
            . '</div><table style="width:100%;border-collapse:collapse">' . $rows . '</table>'
            . '<div style="padding:18px 24px;background:#f5f8fa;color:#627D98;font:400 12px system-ui">'
            . 'Open the dashboard to respond: ' . e(absolute_url('/admin/inquiries'))
            . '</div></div></div>';

        self::send((string) config('mail.to_email'), $subject, $body, [
            'reply_to' => (string) ($inquiry['email'] ?? config('mail.from_email')),
        ]);
    }

    /** Acknowledge an inquiry to the traveller. */
    public static function acknowledge(array $inquiry): void
    {
        $email = (string) ($inquiry['email'] ?? '');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $reference = (string) ($inquiry['reference'] ?? '');
        $name      = (string) ($inquiry['name'] ?? 'there');

        $body = '<div style="background:#f5f8fa;padding:28px;font-family:system-ui,sans-serif">'
            . '<div style="max-width:560px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;border:1px solid #e6edf3">'
            . '<div style="background:#102A43;padding:26px 28px;color:#fff">'
            . '<div style="font:700 20px Georgia,serif">Thank you, ' . e($name) . '</div>'
            . '<div style="font:400 14px system-ui;color:#9FB3C8;margin-top:6px">We have your inquiry and a consultant is on it.</div>'
            . '</div>'
            . '<div style="padding:26px 28px;color:#334E68;font:400 15px/1.65 system-ui">'
            . '<p style="margin:0 0 14px">Your reference number is <strong style="color:#102A43">' . e($reference) . '</strong>. '
            . 'Keep it handy — you can check progress any time at ' . e(absolute_url('/track-inquiry')) . '.</p>'
            . '<p style="margin:0 0 14px">One of our travel consultants will reply within one working day with options, '
            . 'real pricing and anything you need to know about visas or timing.</p>'
            . '<p style="margin:0 0 20px">In a hurry? Message us on WhatsApp at ' . e((string) config('company.phone_alt')) . '.</p>'
            . '<a href="' . e(absolute_url('/packages')) . '" style="display:inline-block;background:#E5AD4A;color:#102A43;'
            . 'text-decoration:none;font:700 14px system-ui;padding:12px 22px;border-radius:999px">Browse our packages</a>'
            . '</div>'
            . '<div style="padding:18px 28px;background:#f5f8fa;color:#829AB1;font:400 12px/1.6 system-ui">'
            . e((string) config('company.legal_name')) . '<br>'
            . e((string) config('company.address')) . ', ' . e((string) config('company.city')) . ', ' . e((string) config('company.country'))
            . '</div></div></div>';

        self::send($email, 'We received your inquiry — ' . $reference, $body);
    }

    private static function encodeName(string $name): string
    {
        return preg_match('/[^\x20-\x7E]/', $name)
            ? '=?UTF-8?B?' . base64_encode($name) . '?='
            : '"' . str_replace('"', '', $name) . '"';
    }

    private static function log(string $to, string $subject, string $body, string $note): void
    {
        $dir = MP_ROOT . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        // Keep the logged copy readable: block tags become line breaks first,
        // otherwise every paragraph runs into the next one.
        $text = preg_replace('#<br\s*/?>#i', "\n", $body) ?? $body;
        $text = preg_replace('#</(td|th)>#i', "\t", $text) ?? $text;
        $text = preg_replace('#</(p|div|tr|li|h[1-6]|table|blockquote)>#i', "\n", $text) ?? $text;
        $text = trim(preg_replace("/\n{3,}/", "\n\n", strip_tags($text)) ?? '');

        $entry = sprintf(
            "[%s] %s\nTo: %s\nSubject: %s\n%s\n%s\n\n",
            date('Y-m-d H:i:s'), $note, $to, $subject, str_repeat('-', 60), $text
        );
        @file_put_contents($dir . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
    }
}
