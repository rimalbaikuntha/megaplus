<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Post;
use App\Models\Testimonial;

/**
 * Everything that is a page rather than a catalogue record.
 */
final class PageController extends Controller
{
    public function about(): void
    {
        $this->seo([
            'title'       => 'About Mega Plus Tours and Travels — Kathmandu',
            'description' => 'A Kathmandu travel company that has been planning domestic and international trips since 2012. Who we are, how we work, and what we will and will not promise you.',
            'image'       => '/assets/img/pages/about.jpg',
        ], ['About us' => '/about']);

        Seo::addSchema([
            '@context' => 'https://schema.org',
            '@type'    => 'AboutPage',
            'name'     => 'About Mega Plus Tours and Travels',
            'url'      => absolute_url('/about'),
            'mainEntity' => ['@id' => absolute_url('/') . '#organization'],
        ]);

        $this->render('pages/about', [
            'team' => [
                ['name' => 'Operations desk',  'role' => 'Trip planning & ground handling', 'blurb' => 'Builds the day-by-day, holds the hotel blocks and talks to the guides.'],
                ['name' => 'Visa desk',        'role' => 'Documentation & appointments',    'blurb' => 'Reads your file before you spend money on it and tells you honestly how it reads.'],
                ['name' => 'Ticketing desk',   'role' => 'Air & rail',                      'blurb' => 'Fare rules, baggage, date changes and the connections that actually work.'],
                ['name' => '24-hour support',  'role' => 'While you are travelling',        'blurb' => 'One number that is answered by a person who can change your booking.'],
            ],
            'milestones' => [
                ['year' => '2012', 'title' => 'Registered in Kathmandu',       'detail' => 'Started with Nepal trekking and Chitwan safaris for a handful of repeat clients.'],
                ['year' => '2015', 'title' => 'Rebuilt after the earthquake',  'detail' => 'Spent a season moving guests, refunding trips and helping operators get back on their feet.'],
                ['year' => '2018', 'title' => 'International desk opened',     'detail' => 'Thailand, Malaysia, Singapore and Dubai, with visa support built in rather than outsourced.'],
                ['year' => '2021', 'title' => 'Documentation practice formed', 'detail' => 'A dedicated visa and documentation team after two years of pandemic paperwork.'],
                ['year' => '2024', 'title' => 'Europe and Maldives added',     'detail' => 'Schengen files, honeymoon planning and long-haul itineraries for Nepali travellers.'],
            ],
            'values' => [
                ['icon' => 'scale',        'title' => 'We quote the real number',   'text' => 'The price you see includes what we know you will pay. Where something is genuinely outside our control — a visa fee, a park entry, a tip — we name it and give you the amount, rather than hiding it in fine print.'],
                ['icon' => 'shield-check', 'title' => 'We will talk you out of it', 'text' => 'If your visa is unlikely, if the season is wrong, if the trek is harder than you think, we say so before you pay. A refused visa or a miserable trip costs us more than one lost booking.'],
                ['icon' => 'users',        'title' => 'Small groups, named guides', 'text' => 'Our trekking and cultural departures run with guides we work with every season and know by name — not whoever the agency pool sends that week.'],
                ['icon' => 'phone',        'title' => 'Someone answers',            'text' => 'A single number, answered by a consultant with the authority to rebook you, for the whole time you are away.'],
            ],
            'stats' => [
                ['value' => 2012, 'suffix' => '', 'label' => 'Operating since'],
                ['value' => 48,   'suffix' => '+', 'label' => 'Destinations handled'],
                ['value' => 9600, 'suffix' => '+', 'label' => 'Travellers assisted'],
                ['value' => 24,   'suffix' => '/7', 'label' => 'On-trip support'],
            ],
            'testimonials' => Testimonial::approved(3),
        ]);
    }

    public function contact(): void
    {
        $this->seo([
            'title'       => 'Contact Mega Plus Tours and Travels — Kathmandu Office',
            'description' => 'Call, WhatsApp, email or visit our Kathmandu office. Send a trip inquiry and a consultant replies within one working day.',
            'image'       => '/assets/img/pages/contact.jpg',
        ], ['Contact' => '/contact']);

        Seo::addSchema([
            '@context'    => 'https://schema.org',
            '@type'       => 'ContactPage',
            'url'         => absolute_url('/contact'),
            'mainEntity'  => ['@id' => absolute_url('/') . '#organization'],
        ]);

        $this->render('pages/contact', [
            'subjects' => [
                'Tour package inquiry',
                'Custom trip planning',
                'Flight ticket',
                'Hotel booking',
                'Visa assistance',
                'Group or corporate travel',
                'Something else',
            ],
        ]);
    }

    /** Build Your Own Trip: planner, budget estimator and itinerary builder. */
    public function planTrip(): void
    {
        $this->seo([
            'title'       => 'Plan Your Journey — Build a Trip That Is Actually Yours',
            'description' => 'Tell us where, when, who with and what you want to spend. Use the budget estimator and itinerary builder, then send it over and a consultant turns it into a costed plan within one working day.',
            'image'       => '/assets/img/pages/plan-trip.jpg',
        ], ['Plan your journey' => '/plan-your-trip']);

        $this->render('pages/plan-trip', [
            'destinations' => Destination::options(),
            'experiences'  => Experience::published(),
            'regions'      => Destination::REGIONS,
            'range'        => Package::priceRange(),
            'steps'        => [
                ['title' => 'Tell us the shape of the trip', 'text' => 'Dates, travellers, the feeling you are after and a budget band. Two minutes.'],
                ['title' => 'We come back with a costed plan', 'text' => 'A day-by-day outline, real hotel names, what is included and what is not — within one working day.'],
                ['title' => 'We revise it until it fits',     'text' => 'As many rounds as it takes. No charge, no obligation, no pressure to book.'],
                ['title' => 'You confirm and we operate it',  'text' => 'Deposit, documents, visas where needed, and one number to call while you are away.'],
            ],
        ]);
    }

    public function wishlist(): void
    {
        $this->seo([
            'title'       => 'Your Saved Trips',
            'description' => 'The packages you have saved, kept in this browser. Send the whole list to a consultant and get one quotation covering all of them.',
            'robots'      => 'noindex, follow',
        ], ['Saved trips' => '/wishlist']);

        $this->render('pages/wishlist', [
            'suggested' => Package::featured(3),
        ]);
    }

    public function trackInquiry(): void
    {
        $reference = str_input('reference');
        $contact   = str_input('contact');
        $result    = null;
        $error     = null;

        if ($reference !== '' || $contact !== '') {
            if ($reference === '' || $contact === '') {
                $error = 'Enter both your reference number and the email or phone you used.';
            } else {
                $result = Inquiry::track($reference, $contact);
                if (!$result) {
                    $error = 'We could not match that reference to those contact details. Check both, or call us and we will look it up.';
                }
            }
        }

        $this->seo([
            'title'       => 'Track Your Inquiry',
            'description' => 'Enter your reference number and the email or phone you used, and see exactly where your inquiry has got to.',
            'robots'      => 'noindex, follow',
        ], ['Track inquiry' => '/track-inquiry']);

        $this->render('pages/track-inquiry', [
            'reference' => $reference,
            'contact'   => $contact,
            'result'    => $result,
            'error'     => $error,
        ]);
    }

    /** Site-wide search across packages, destinations and articles. */
    public function search(): void
    {
        $query = str_input('q');

        $packages     = $query !== '' ? Package::search($query, 12) : [];
        $destinations = $query !== '' ? Destination::search($query, 8) : [];
        $posts        = $query !== '' ? Post::search($query, 6) : [];
        $count        = count($packages) + count($destinations) + count($posts);

        if (is_ajax()) {
            json_response([
                'query'   => $query,
                'count'   => $count,
                'results' => array_merge(
                    array_map(static fn (array $d) => [
                        'type'  => 'Destination',
                        'title' => $d['name'],
                        'meta'  => Destination::regionLabel($d['region']),
                        'url'   => url('/destinations/' . $d['slug']),
                    ], array_slice($destinations, 0, 4)),
                    array_map(static fn (array $p) => [
                        'type'  => 'Package',
                        'title' => $p['title'],
                        'meta'  => $p['duration_days'] . ' days · from ' . money(Package::effectivePrice($p)),
                        'url'   => url('/packages/' . $p['slug']),
                    ], array_slice($packages, 0, 5)),
                    array_map(static fn (array $a) => [
                        'type'  => 'Article',
                        'title' => $a['title'],
                        'meta'  => Post::categoryLabel($a['category']),
                        'url'   => url('/blog/' . $a['slug']),
                    ], array_slice($posts, 0, 3)),
                ),
            ]);
        }

        $this->seo([
            'title'       => $query !== '' ? 'Search: ' . $query : 'Search',
            'description' => 'Search packages, destinations and travel guides across Mega Plus Tours and Travels.',
            'robots'      => 'noindex, follow',
        ], ['Search' => '/search']);

        $this->render('pages/search', [
            'query'        => $query,
            'packages'     => $packages,
            'destinations' => $destinations,
            'posts'        => $posts,
            'count'        => $count,
        ]);
    }

    /**
     * A one-line answer to "did that deploy work?".
     *
     * Deliberately dull: whether the database answers and whether the content
     * is there. No versions, no paths, no credentials — this URL is public.
     */
    public function health(): void
    {
        $checks = ['database' => false, 'content' => false];

        try {
            $checks['database'] = \App\Core\Database::scalar('SELECT 1') !== null;
            $checks['content']  = (int) \App\Models\Package::count() > 0;
        } catch (\Throwable) {
            // Leave the failed check false; the status code carries the news.
        }

        $ok = !in_array(false, $checks, true);

        json_response([
            'ok'      => $ok,
            'checks'  => $checks,
            // Which drivers are in play. Shapes, never secrets: no host, no
            // user, no password — just enough to see a misconfigured deploy.
            'using'   => [
                'database' => (string) config('database.driver'),
                'session'  => (string) config('session.driver'),
                'storage'  => (string) config('uploads.driver'),
                'mail'     => (string) config('mail.driver'),
                'env'      => (string) config('app.env'),
            ],
            'time'    => gmdate('c'),
        ], $ok ? 200 : 503);
    }

    public function privacy(): void
    {
        $this->seo([
            'title'       => 'Privacy Policy',
            'description' => 'What data Mega Plus Tours and Travels collects when you send an inquiry, why we hold it, how long we keep it and how to have it removed.',
        ], ['Privacy policy' => '/privacy-policy']);

        $this->render('pages/privacy');
    }

    public function terms(): void
    {
        $this->seo([
            'title'       => 'Booking Terms & Conditions',
            'description' => 'Deposits, balance dates, cancellation and refund terms, changes to itineraries, insurance requirements and the limits of our liability.',
        ], ['Terms & conditions' => '/terms']);

        $this->render('pages/terms');
    }

    public function notFoundPage(): void
    {
        $this->notFound();
    }
}
