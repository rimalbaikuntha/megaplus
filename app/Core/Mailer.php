<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Notification mail.
 *
 *   log   write the message to the log and send nothing (local default)
 *   mail  PHP's mail(), which is what shared hosting gives you
 *   smtp  talk to a real SMTP server over a socket — needed on a container
 *         host such as Vercel, which has no local mail transfer agent
 *
 * Whatever the driver, a message that cannot be sent is written to the log
 * rather than silently dropped: an inquiry nobody hears about is worse than a
 * noisy log.
 */
final class Mailer
{
    /** True when a message would actually leave the server. */
    public static function delivers(): bool
    {
        return (bool) config('mail.enabled') && (string) config('mail.driver', 'log') !== 'log';
    }

    /** Where an undelivered message ends up, in words a human can act on. */
    public static function logLocation(): string
    {
        return config('logging.driver') === 'stderr'
            ? 'the platform log stream'
            : 'storage/logs/mail.log';
    }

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
        $driver         = (string) config('mail.driver', 'log');

        if (!self::delivers()) {
            self::log($to, $subject, $htmlBody, 'mail disabled — logged only');
            // Deliberately false: the message was kept, not sent, and a caller
            // that tells someone "sent" when it was not is lying for us.
            return false;
        }

        if ($driver === 'smtp') {
            $error = self::smtp($to, $subjectEncoded, $htmlBody, $fromEmail, $fromName, $replyTo);
            if ($error !== null) {
                self::log($to, $subject, $htmlBody, 'SMTP failed: ' . $error);
                // Hosts keep runtime logs for an hour or two; the activity log
                // is in the database, where you will still find this next week.
                ActivityLog::record('mail.failed', 'mail', 0, $to . ' — ' . $error);
                return false;
            }
            return true;
        }

        if (!function_exists('mail')) {
            self::log($to, $subject, $htmlBody, 'no mail() on this host — set MAIL_DRIVER=smtp');
            return false;
        }

        $sent = @mail($to, $subjectEncoded, $htmlBody, implode("\r\n", $headers));
        if (!$sent) {
            self::log($to, $subject, $htmlBody, 'mail() returned false');
        }
        return $sent;
    }

    /**
     * Minimal SMTP client: EHLO, optional STARTTLS, AUTH, MAIL FROM, RCPT TO,
     * DATA. Enough for Brevo, Resend, Postmark, Gmail or a cPanel mailbox, and
     * small enough to read in one sitting.
     *
     * @return string|null null on success, otherwise what went wrong
     */
    private static function smtp(
        string $to,
        string $encodedSubject,
        string $htmlBody,
        string $fromEmail,
        string $fromName,
        string $replyTo
    ): ?string {
        $cfg        = (array) config('mail.smtp', []);
        $host       = (string) ($cfg['host'] ?? '');
        $port       = (int) ($cfg['port'] ?? 587);
        $encryption = strtolower((string) ($cfg['encryption'] ?? 'tls'));
        $timeout    = max(5, (int) ($cfg['timeout'] ?? 12));

        if ($host === '') {
            return 'SMTP_HOST is not set';
        }

        $endpoint = ($encryption === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $context  = stream_context_create(['ssl' => ['SNI_enabled' => true]]);
        $socket   = @stream_socket_client($endpoint, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);

        if (!$socket) {
            return 'could not connect to ' . $host . ':' . $port . ' (' . $errstr . ')';
        }

        stream_set_timeout($socket, $timeout);

        $read = static function () use ($socket): string {
            $data = '';
            while (($line = fgets($socket, 1024)) !== false) {
                $data .= $line;
                // The last line of a reply has a space in the fourth column.
                if (strlen($line) < 4 || $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };
        $write = static function (string $line) use ($socket): void {
            fwrite($socket, $line . "\r\n");
        };
        $expect = static function (string $reply, string $codes): ?string {
            $code = substr(trim($reply), 0, 3);
            return str_contains($codes, $code) ? null : trim($reply);
        };

        $hostname = (string) (parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost');

        try {
            if ($problem = $expect($read(), '220')) {
                return 'greeting: ' . $problem;
            }

            $write('EHLO ' . $hostname);
            $capabilities = $read();
            if ($problem = $expect($capabilities, '250')) {
                return 'EHLO: ' . $problem;
            }

            if ($encryption === 'tls') {
                $write('STARTTLS');
                if ($problem = $expect($read(), '220')) {
                    return 'STARTTLS: ' . $problem;
                }
                if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    return 'the TLS handshake failed';
                }
                $write('EHLO ' . $hostname);
                $capabilities = $read();
                if ($problem = $expect($capabilities, '250')) {
                    return 'EHLO after STARTTLS: ' . $problem;
                }
            }

            $username = (string) ($cfg['username'] ?? '');
            $password = (string) ($cfg['password'] ?? '');

            if ($username !== '') {
                if (stripos($capabilities, 'AUTH') === false) {
                    return 'the server does not offer AUTH';
                }
                $write('AUTH LOGIN');
                if ($problem = $expect($read(), '334')) {
                    return 'AUTH: ' . $problem;
                }
                $write(base64_encode($username));
                if ($problem = $expect($read(), '334')) {
                    return 'username rejected: ' . $problem;
                }
                $write(base64_encode($password));
                if ($problem = $expect($read(), '235')) {
                    return 'password rejected: ' . $problem;
                }
            }

            $write('MAIL FROM:<' . $fromEmail . '>');
            if ($problem = $expect($read(), '250')) {
                return 'MAIL FROM: ' . $problem;
            }

            $write('RCPT TO:<' . $to . '>');
            if ($problem = $expect($read(), '250251')) {
                return 'RCPT TO: ' . $problem;
            }

            $write('DATA');
            if ($problem = $expect($read(), '354')) {
                return 'DATA: ' . $problem;
            }

            $headers = [
                'Date: ' . date('r'),
                'From: ' . self::encodeName($fromName) . ' <' . $fromEmail . '>',
                'To: <' . $to . '>',
                'Reply-To: ' . $replyTo,
                'Subject: ' . $encodedSubject,
                'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $hostname . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
                'X-Mailer: MegaPlus/1.0',
            ];

            $write(implode("\r\n", $headers) . "\r\n");
            $write(trim(chunk_split(base64_encode($htmlBody), 76, "\r\n")));
            $write('.');

            if ($problem = $expect($read(), '250')) {
                return 'the message was refused: ' . $problem;
            }

            $write('QUIT');

            return null;
        } finally {
            @fclose($socket);
        }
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

        if (config('logging.driver') === 'stderr') {
            @file_put_contents('php://stderr', $entry);
            return;
        }

        $dir = (string) config('logging.path', MP_ROOT . '/storage/logs');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($dir . '/mail.log', $entry, FILE_APPEND | LOCK_EX);
    }
}
