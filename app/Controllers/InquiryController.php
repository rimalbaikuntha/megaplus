<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ActivityLog;
use App\Core\Flash;
use App\Core\Mailer;
use App\Core\Validator;
use App\Models\Destination;
use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Subscriber;

/**
 * Every public form posts here. One endpoint, one table, one pipeline.
 */
final class InquiryController extends Controller
{
    /** Fields that are not columns but are worth keeping, per inquiry type. */
    private const PAYLOAD_FIELDS = [
        'trip_type', 'cabin_class', 'flight_from', 'flight_to', 'airline_preference',
        'infants', 'rooms', 'hotel_category', 'check_in', 'check_out', 'meal_plan',
        'visa_country', 'visa_service', 'passport_type', 'previous_refusal',
        'experience', 'travel_style', 'pace', 'accommodation', 'interests',
        'duration_days', 'flexible_dates', 'occasion', 'company', 'group_size',
        'package_slug', 'destination_slug', 'estimate_total', 'itinerary_days',
        'heard_from', 'preferred_contact', 'best_time_to_call', 'budget_band',
        'region', 'days', 'people', 'style', 'estimated_budget', 'trip_days',
    ];

    public function store(): void
    {
        // Honeypot: a real person never fills a hidden field. Answer as if it worked.
        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            $this->respond(true, 'Thank you — your inquiry has been received.', null);
        }

        $type = (string) ($_POST['type'] ?? 'contact');
        if (!isset(Inquiry::TYPES[$type])) {
            $type = 'contact';
        }

        $rules = [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'max:40|phone',
            'message' => 'max:4000|no_links',
            'subject' => 'max:160',
        ];

        // Each type has one or two fields we genuinely need in order to reply usefully.
        $rules += match ($type) {
            'flight' => ['flight_from' => 'required|max:120', 'flight_to' => 'required|max:120', 'travel_date' => 'required|date'],
            'hotel'  => ['destination' => 'required|max:160', 'travel_date' => 'required|date'],
            'visa'   => ['destination' => 'required|max:160'],
            default  => [],
        };

        if ($type !== 'flight' && $type !== 'hotel' && $type !== 'visa') {
            $rules['message'] = 'required|min:5|max:4000|no_links';
        }

        $labels = [
            'flight_from' => 'Departure city',
            'flight_to'   => 'Destination city',
            'travel_date' => 'Travel date',
            'destination' => 'Destination',
        ];

        $validator = Validator::make($_POST, $rules, $labels);

        if ($validator->fails()) {
            $this->respond(false, 'Please check the highlighted fields.', null, $validator->errors());
        }

        $package     = $this->resolvePackage();
        $destination = $this->resolveDestination();
        $budget      = $this->budget();

        $data = [
            'type'                => $type,
            'name'                => str_input('name'),
            'email'               => mb_strtolower(str_input('email')),
            'phone'               => str_input('phone'),
            'country'             => str_input('country'),
            'subject'             => str_input('subject') ?: $this->defaultSubject($type, $package, $destination),
            'message'             => mb_substr(trim((string) ($_POST['message'] ?? '')), 0, 4000),
            'destination'         => str_input('destination') ?: ($destination['name'] ?? ''),
            'departure_city'      => str_input('departure_city'),
            'travel_date'         => str_input('travel_date'),
            'return_date'         => str_input('return_date'),
            'travellers_adults'   => max(1, min(60, int_input('travellers_adults', 1))),
            'travellers_children' => max(0, min(40, int_input('travellers_children', 0))),
            'budget_min'          => $budget[0],
            'budget_max'          => $budget[1],
            'package_id'          => $package['id'] ?? null,
            'destination_id'      => $destination['id'] ?? null,
            'priority'            => $this->priorityFor($type),
            'source'              => str_input('source') ?: 'website',
            'page'                => str_input('page') ?: (string) ($_SERVER['HTTP_REFERER'] ?? ''),
            'payload'             => $this->payload($package, $destination),
        ];

        $inquiry = Inquiry::store($data);

        if (!empty($_POST['newsletter'])) {
            Subscriber::subscribe($inquiry['email'], $inquiry['name'], 'inquiry');
        }

        Mailer::notifyInquiry($inquiry);
        Mailer::acknowledge($inquiry);
        ActivityLog::record('inquiry.received', 'inquiry', (int) $inquiry['id'], $inquiry['reference'] . ' · ' . Inquiry::typeLabel($type));

        $message = sprintf(
            'Thank you, %s. Your reference is %s — a consultant replies within one working day.',
            explode(' ', trim($inquiry['name']))[0] ?: 'there',
            $inquiry['reference']
        );

        $this->respond(true, $message, $inquiry['reference']);
    }

    public function newsletter(): void
    {
        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            $this->respond(true, 'You are on the list.', null);
        }

        $validator = Validator::make($_POST, ['email' => 'required|email|max:160', 'name' => 'max:120']);
        if ($validator->fails()) {
            $this->respond(false, 'That email address does not look right.', null, $validator->errors());
        }

        $result = Subscriber::subscribe(
            mb_strtolower(str_input('email')),
            str_input('name'),
            str_input('source') ?: 'footer'
        );

        $this->respond(
            (bool) ($result['ok'] ?? false),
            (string) ($result['message'] ?? 'You are on the list.'),
            null
        );
    }

    /** One-click unsubscribe from the token in the footer of every email. */
    public function unsubscribe(): void
    {
        $token = str_input('token');
        $done  = $token !== '' && Subscriber::unsubscribe($token);

        $this->seo([
            'title'  => $done ? 'Unsubscribed' : 'Unsubscribe',
            'robots' => 'noindex, nofollow',
        ]);

        $this->render('pages/unsubscribe', ['done' => $done]);
    }

    /**
     * Budget comes either as an explicit min/max pair or as a band like
     * "75000-150000" or "600000+" from the select on the inquiry form.
     *
     * @return array{0: string, 1: string}
     */
    private function budget(): array
    {
        $min = str_input('budget_min');
        $max = str_input('budget_max');
        if ($min !== '' || $max !== '') {
            return [$min, $max];
        }

        $band = str_input('budget_band');
        if ($band === '') {
            return ['', ''];
        }
        if (str_ends_with($band, '+')) {
            return [rtrim($band, '+'), ''];
        }
        $parts = explode('-', $band, 2);
        return [$parts[0] ?? '', $parts[1] ?? ''];
    }

    /** Resolve ?package= / package_slug / package_id to a record. */
    private function resolvePackage(): ?array
    {
        $id = int_input('package_id');
        if ($id > 0) {
            return Package::find($id);
        }
        $slug = str_input('package_slug') ?: str_input('package');
        return $slug !== '' ? Package::findBySlug($slug) : null;
    }

    private function resolveDestination(): ?array
    {
        $id = int_input('destination_id');
        if ($id > 0) {
            return Destination::find($id);
        }
        $slug = str_input('destination_slug');
        return $slug !== '' ? Destination::findBySlug($slug) : null;
    }

    private function payload(?array $package, ?array $destination): array
    {
        $payload = [];
        foreach (self::PAYLOAD_FIELDS as $field) {
            $value = $_POST[$field] ?? null;
            if (is_array($value)) {
                $value = array_values(array_filter(array_map(
                    static fn ($v) => mb_substr(trim((string) $v), 0, 120),
                    $value
                )));
                if ($value !== []) {
                    $payload[$field] = array_slice($value, 0, 30);
                }
                continue;
            }
            $value = trim((string) $value);
            if ($value !== '') {
                $payload[$field] = mb_substr($value, 0, 600);
            }
        }

        if ($package) {
            $payload['package_title'] = $package['title'];
            $payload['package_url']   = absolute_url('/packages/' . $package['slug']);
            $payload['package_price'] = Package::effectivePrice($package);
        }
        if ($destination) {
            $payload['destination_name'] = $destination['name'];
        }
        // Day-by-day sketch from the itinerary builder on /plan-your-trip
        $titles = (array) ($_POST['day_title'] ?? []);
        $notes  = (array) ($_POST['day_note'] ?? []);
        $days   = [];
        foreach (array_slice($titles, 0, 40) as $i => $title) {
            $title = trim((string) $title);
            $note  = trim((string) ($notes[$i] ?? ''));
            if ($title === '' && $note === '') {
                continue;
            }
            $days[] = [
                'day'   => count($days) + 1,
                'title' => mb_substr($title, 0, 160),
                'note'  => mb_substr($note, 0, 400),
            ];
        }
        if ($days !== []) {
            $payload['itinerary'] = $days;
        }

        // An estimate the visitor produced themselves is worth keeping as a number
        $estimate = str_input('estimated_budget');
        if ($estimate !== '' && is_numeric($estimate)) {
            $payload['estimate_total'] = (float) $estimate;
        }

        return $payload;
    }

    private function defaultSubject(string $type, ?array $package, ?array $destination): string
    {
        if ($package) {
            return $package['title'];
        }
        if ($destination) {
            return $destination['name'] . ' — ' . Inquiry::typeLabel($type);
        }
        return Inquiry::typeLabel($type);
    }

    /** Group, corporate and dated-departure leads need answering sooner. */
    private function priorityFor(string $type): string
    {
        if (in_array($type, ['group', 'quote'], true)) {
            return 'high';
        }
        $date = strtotime(str_input('travel_date') ?: '');
        if ($date && $date < strtotime('+21 days')) {
            return 'high';
        }
        return 'normal';
    }

    /**
     * AJAX gets JSON; a no-JavaScript submit gets a flash message and a redirect
     * back to the page the form was on. Both paths work.
     */
    private function respond(bool $ok, string $message, ?string $reference, array $errors = []): never
    {
        if (is_ajax()) {
            json_response([
                'ok'        => $ok,
                'message'   => $message,
                'reference' => $reference,
                'errors'    => $errors,
            ], $ok ? 200 : 422);
        }

        if ($ok) {
            Flash::success($message);
        } else {
            Flash::error($message);
            if ($errors !== []) {
                $_SESSION['errors'] = $errors;
                $_SESSION['old']    = array_diff_key($_POST, ['_token' => 1, 'website' => 1]);
            }
        }

        redirect($this->backTo() . ($ok && $reference ? '#inquiry-sent' : '#inquiry'));
    }

    /** The page the form was submitted from, as an app-relative path. */
    private function backTo(): string
    {
        $back = (string) ($_POST['page'] ?? $_SERVER['HTTP_REFERER'] ?? '/');
        $path = (string) (parse_url($back, PHP_URL_PATH) ?: '/');
        $base = rtrim((string) config('app.base_path', ''), '/');

        if ($base !== '' && str_starts_with($path, $base . '/')) {
            $path = substr($path, strlen($base));
        }
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }

        $qs = parse_url($back, PHP_URL_QUERY);
        return $path . ($qs ? '?' . $qs : '');
    }
}
