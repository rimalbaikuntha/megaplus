<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Csrf;
use App\Models\Setting;

/**
 * The handful of values that genuinely need changing without a developer.
 *
 * Deliberately small: anything listed here really does take effect somewhere in
 * the site. Company contact details stay in app/config.php, in one clearly
 * marked block, because they belong with the deployment rather than the database.
 */
final class SettingsController extends AdminController
{
    /** key => [label, type, hint, default] */
    public const FIELDS = [
        'Homepage' => [
            'hero_video_url' => [
                'label' => 'Hero background video (MP4 URL)',
                'type'  => 'url',
                'hint'  => 'Leave empty to keep the photo slideshow. A hosted MP4 under about 6 MB, muted and loopable, works best; anything larger hurts mobile load times more than it helps.',
            ],
            'announcement_enabled' => [
                'label'   => 'Show the announcement bar',
                'type'    => 'bool',
                'default' => '1',
                'hint'    => 'The bar itself is edited under Banners — this only switches it on and off.',
            ],
        ],
        'Inquiries and email' => [
            'inquiry_notify_email' => [
                'label' => 'Send new inquiries to',
                'type'  => 'email',
                'hint'  => 'Overrides MAIL_TO from the environment file. Leave empty to use that value.',
            ],
            'mail_from_email' => [
                'label' => 'Send mail from',
                'type'  => 'email',
                'hint'  => 'Use an address on your own domain, or the host will mark the mail as spam.',
            ],
            'mail_enabled' => [
                'label' => 'Actually send email',
                'type'  => 'bool',
                'hint'  => 'Off means every message is written to storage/logs/mail.log instead of being sent — right for local work, wrong for a live site.',
            ],
        ],
        'Search engines' => [
            'google_analytics' => [
                'label' => 'Google Analytics measurement ID',
                'type'  => 'text',
                'hint'  => 'Looks like G-XXXXXXXXXX. The tag only loads when this is filled in.',
            ],
            'google_site_verify' => [
                'label' => 'Google Search Console verification code',
                'type'  => 'text',
                'hint'  => 'The content value of the meta tag Search Console gives you.',
            ],
        ],
    ];

    public function index(): void
    {
        $this->require('settings');

        $this->render('admin/settings', [
            'title'    => 'Settings',
            'groups'   => self::FIELDS,
            'values'   => Setting::all(),
            'rates'    => (array) config('currency.rates', []),
            'base'     => (string) config('currency.base', 'NPR'),
            'company'  => (array) config('company', []),
            'driver'   => (string) config('database.driver'),
            'env'      => (string) config('app.env'),
        ]);
    }

    public function save(): void
    {
        $this->require('settings');
        Csrf::verify();

        $saved = [];

        foreach (self::FIELDS as $fields) {
            foreach ($fields as $key => $meta) {
                $type = (string) $meta['type'];

                if ($type === 'bool') {
                    $saved[$key] = isset($_POST[$key]) ? '1' : '0';
                    continue;
                }

                $value = trim((string) ($_POST[$key] ?? ''));

                if ($value !== '' && $type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->back('/admin/settings', '"' . $meta['label'] . '" needs a valid email address.', 'error');
                }
                if ($value !== '' && $type === 'url' && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->back('/admin/settings', '"' . $meta['label'] . '" needs a full URL, starting with https://', 'error');
                }

                $saved[$key] = $value;
            }
        }

        // Display-only currency rates: 1 NPR = x.
        foreach (array_keys((array) config('currency.rates', [])) as $code) {
            $field = 'rate_' . $code;
            if (!isset($_POST[$field])) {
                continue;
            }
            $rate = (float) str_replace(',', '', (string) $_POST[$field]);
            if ($rate <= 0) {
                $this->back('/admin/settings', 'Currency rates must be greater than zero.', 'error');
            }
            $saved['currency_rate_' . $code] = (string) $rate;
        }

        if (($saved['mail_enabled'] ?? '0') === '1' && ($saved['inquiry_notify_email'] ?? '') === '' && (string) config('mail.to_email') === '') {
            $this->back('/admin/settings', 'Give an address to send inquiries to before switching email on.', 'error');
        }

        Setting::setMany($saved);
        ActivityLog::record('settings.saved', 'setting', 0, implode(', ', array_keys($saved)));

        $this->back('/admin/settings', 'Settings saved.');
    }
}
