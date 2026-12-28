<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Destination;
use App\Models\Package;

/**
 * Flights, hotels and the visa & travel assistance pages.
 */
final class ServiceController extends Controller
{
    /** Visa service sub-pages. Content lives here because it is editorial, not catalogue data. */
    public const VISA_SERVICES = [
        'visa-processing' => [
            'title' => 'Visa Processing Assistance',
            'icon'  => 'passport',
            'lead'  => 'We prepare the file, book the appointment and brief you for the interview — for Schengen, UK, USA, Australia, Canada, UAE, Malaysia, Singapore, China and Japan.',
            'body'  => "<p>A visa application is a document exercise with a narrative. The checklist gets you in the door; the coherence of your file decides the outcome. We have been preparing applications from Kathmandu for over a decade and we know what each mission looks for.</p>
<h2>What we actually do</h2>
<ul>
<li><strong>Eligibility review first.</strong> Before you spend anything beyond our documentation fee, we read your passport history, employment position and bank record and tell you candidly how your application is likely to be received.</li>
<li><strong>Document preparation.</strong> Cover letter, itinerary, hotel and flight reservations, sponsorship paperwork where relevant, and a financial pack assembled so it reads consistently.</li>
<li><strong>Appointment booking.</strong> We monitor VFS and embassy slots and book the earliest one that fits your timeline.</li>
<li><strong>Interview briefing.</strong> A run-through of the questions that come up, and the answers your file supports.</li>
<li><strong>Follow-up.</strong> We track the application and tell you the moment there is a decision.</li>
</ul>
<h2>What we will not do</h2>
<p>We do not produce bank statements, employment letters or documents you cannot stand behind. Falsified papers are the fastest route to a long-term ban, and any agency offering them is putting you at risk, not helping you. We also will not book non-refundable flights before a visa decision.</p>
<h2>Timelines</h2>
<p>Schengen: start three months out. UK and USA: appointment waits vary widely and can exceed two months. UAE: five to eight working days. Malaysia and Singapore: one to two weeks. Thailand visa on arrival needs no lead time but has a proof-of-funds requirement.</p>",
            'points' => ['Honest eligibility assessment before you commit', 'Complete document preparation', 'Appointment booking and tracking', 'Interview briefing', 'No flight purchases before a decision'],
        ],
        'travel-documentation' => [
            'title' => 'Travel Documentation',
            'icon'  => 'file-text',
            'lead'  => 'Itineraries, hotel confirmations, sponsorship letters, invitation letters and the paperwork that holds a visa file together.',
            'body'  => "<p>Most refusals we see are not about money. They are about a file that does not hold together — an itinerary that does not match the bookings, a sponsor whose relationship is undocumented, a cover letter that says one thing and a bank statement that says another.</p>
<h2>What we prepare</h2>
<ul>
<li>Day-by-day itineraries that match your actual bookings</li>
<li>Confirmed hotel reservations, held and refundable until the decision</li>
<li>Flight reservations suitable for submission</li>
<li>Cover letters written for the specific mission</li>
<li>Sponsorship and invitation letter formats, with the supporting documents each mission expects</li>
<li>Document translation and notarisation coordination</li>
</ul>
<h2>For students and work travellers</h2>
<p>We also prepare the travel component of student and employment visa files: flights, insurance, accommodation evidence and arrival logistics. We are a travel agency, not an education or recruitment consultancy, and we will say so rather than take work outside our competence.</p>",
            'points' => ['Itineraries that match your bookings', 'Refundable hotel confirmations', 'Mission-specific cover letters', 'Translation and notarisation coordination'],
        ],
        'travel-insurance' => [
            'title' => 'Travel Insurance Assistance',
            'icon'  => 'shield-check',
            'lead'  => 'Schengen-compliant policies, high-altitude trekking cover and helicopter evacuation — read properly before you buy.',
            'body'  => "<p>Travel insurance is the one purchase travellers make without reading, and the one that matters most when something goes wrong. We help you buy a policy that will actually pay.</p>
<h2>What to check</h2>
<ul>
<li><strong>Altitude limit.</strong> Standard policies exclude trekking above 3,000 or 4,000 metres. Everest Base Camp needs cover to 6,000 m. If the certificate does not name your maximum altitude, it will not pay.</li>
<li><strong>Helicopter evacuation.</strong> A Himalayan rescue can cost USD 5,000–12,000. Evacuation must be explicitly included, not implied.</li>
<li><strong>Schengen minimum.</strong> EUR 30,000 medical cover including repatriation, valid across the whole Schengen area for the full stay. Consulates check this.</li>
<li><strong>Pre-existing conditions.</strong> Declare them. An undeclared condition voids the whole policy, not just the related claim.</li>
<li><strong>Adventure activities.</strong> Paragliding, rafting, diving and climbing are commonly excluded unless added.</li>
</ul>
<h2>How we help</h2>
<p>We compare policies from Nepali and international insurers against your specific itinerary and tell you which exclusions apply to you. We are not an insurance broker and do not underwrite policies — we help you buy the right one and keep a copy of your certificate on file for the duration of your trip.</p>",
            'points' => ['Altitude and evacuation cover checked against your route', 'Schengen-compliant EUR 30,000 policies', 'Adventure activity add-ons', 'Your certificate kept on file during travel'],
        ],
        'passport-guidance' => [
            'title' => 'Passport Guidance',
            'icon'  => 'passport',
            'lead'  => 'New passports, renewals, lost-passport procedure and the validity rules that catch travellers out at check-in.',
            'body'  => "<p>Passport problems are the most avoidable reason a trip does not happen. A few rules decide almost all of them.</p>
<h2>The six-month rule</h2>
<p>Most countries require your passport to be valid for at least six months beyond your date of entry. Airlines enforce this at check-in and will deny boarding. Count from your travel date, not today.</p>
<h2>Blank pages</h2>
<p>Many missions need two or more blank visa pages. Stamps on a page do not make it unusable, but visa stickers need clean pages.</p>
<h2>Nepali passport applications</h2>
<p>Applications are made through the Department of Passports in Tripureshwor or your District Administration Office. The e-passport is issued in regular and fast-track service. We can walk you through the process, the documents and the realistic timelines, and tell you when to use fast-track.</p>
<h2>If your passport is lost abroad</h2>
<p>Report to local police, get a written report, then contact the nearest Nepali embassy or consulate for a travel document. Keep a photograph of your passport data page and your visa in your email — it shortens the process considerably. Clients travelling on our packages can call our 24-hour line and we will coordinate from Kathmandu.</p>",
            'points' => ['Six-month validity and blank-page checks before booking', 'Guidance on new and renewal applications', 'Fast-track advice', 'Lost-passport support while you are abroad'],
        ],
        'travel-consultation' => [
            'title' => 'International Travel Consultation',
            'icon'  => 'headset',
            'lead'  => 'A proper planning conversation — where to go, when, what it will cost and whether the visa is realistic.',
            'body'  => "<p>Sometimes what you need is not a package but a conversation. Book a consultation and we will spend an hour on your plans with no obligation to buy anything.</p>
<h2>What we cover</h2>
<ul>
<li>Destination choice for your dates, budget and who is travelling</li>
<li>A candid read on visa feasibility for your passport and profile</li>
<li>Realistic cost planning, including the things people forget — city taxes, tips, internal transport, data</li>
<li>Seasonality: what the weather and the crowds will actually be like</li>
<li>Health, vaccination and altitude considerations</li>
<li>Whether to book with us, book direct, or wait a season</li>
</ul>
<h2>How to book</h2>
<p>In person at our Kathmandu office, by phone, or over WhatsApp video. There is no charge for a first consultation.</p>",
            'points' => ['Free first consultation', 'Candid visa feasibility assessment', 'Honest cost planning', 'In person, by phone or over WhatsApp'],
        ],
    ];

    public function flights(): void
    {
        $this->seo([
            'title'       => 'Flight Booking & Fare Inquiries from Kathmandu',
            'description' => 'Domestic and international air tickets from Kathmandu. Send us your route and dates and we reply with live fares, baggage allowances and the real all-in cost.',
            'image'       => '/assets/img/pages/flights.jpg',
        ], ['Flights' => '/flights']);

        $this->render('pages/flights', [
            'routes' => [
                ['city' => 'Bangkok',      'code' => 'BKK', 'from' => 42000,  'time' => '3h 40m', 'note' => 'Direct daily'],
                ['city' => 'Delhi',        'code' => 'DEL', 'from' => 24000,  'time' => '1h 45m', 'note' => 'Multiple daily'],
                ['city' => 'Dubai',        'code' => 'DXB', 'from' => 58000,  'time' => '4h 30m', 'note' => 'Direct daily'],
                ['city' => 'Kuala Lumpur', 'code' => 'KUL', 'from' => 48000,  'time' => '5h 00m', 'note' => 'Direct and via BKK'],
                ['city' => 'Singapore',    'code' => 'SIN', 'from' => 54000,  'time' => '5h 15m', 'note' => 'Via KUL or BKK'],
                ['city' => 'Doha',         'code' => 'DOH', 'from' => 56000,  'time' => '4h 50m', 'note' => 'Direct daily'],
                ['city' => 'Malé',         'code' => 'MLE', 'from' => 62000,  'time' => 'via CMB/DEL', 'note' => 'One stop'],
                ['city' => 'London',       'code' => 'LHR', 'from' => 148000, 'time' => 'via DOH/DXB/IST', 'note' => 'One stop'],
            ],
        ]);
    }

    public function hotels(): void
    {
        $this->seo([
            'title'       => 'Hotel & Resort Booking — Nepal and Worldwide',
            'description' => 'Hotels, resorts and villas booked at contracted rates. Tell us the destination, dates, rooms and budget, and we come back with options you can actually compare.',
            'image'       => '/assets/img/pages/hotels.jpg',
        ], ['Hotels' => '/hotels']);

        $this->render('pages/hotels', [
            'destinations' => Destination::published(null, 8),
        ]);
    }

    public function visa(): void
    {
        $this->seo([
            'title'       => 'Visa & Travel Assistance from Kathmandu',
            'description' => 'Visa processing, travel documentation, insurance, passport guidance and international travel consultation — with an honest assessment before you spend anything.',
            'image'       => '/assets/img/pages/visa.jpg',
        ], ['Visa services' => '/visa-services']);

        Seo::addSchema([
            '@context'   => 'https://schema.org',
            '@type'      => 'Service',
            'serviceType'=> 'Visa and travel documentation assistance',
            'provider'   => ['@id' => absolute_url('/') . '#organization'],
            'areaServed' => 'Nepal',
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name'  => 'Visa and travel assistance',
                'itemListElement' => array_map(static fn (string $slug, array $s) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $s['title'], 'url' => absolute_url('/visa-services/' . $slug)],
                ], array_keys(self::VISA_SERVICES), array_values(self::VISA_SERVICES)),
            ],
        ]);

        $this->render('pages/visa', [
            'services' => self::VISA_SERVICES,
        ]);
    }

    public function visaDetail(array $args): void
    {
        $slug = (string) ($args['slug'] ?? '');
        $service = self::VISA_SERVICES[$slug] ?? null;
        if (!$service) {
            $this->notFound('We do not have a page for that service.');
        }

        $this->seo([
            'title'       => $service['title'] . ' — Mega Plus Tours and Travels',
            'description' => excerpt($service['lead'], 250),
            'image'       => '/assets/img/pages/visa.jpg',
        ], [
            'Visa services' => '/visa-services',
            $service['title'] => '/visa-services/' . $slug,
        ]);

        $this->render('pages/visa-detail', [
            'service' => $service,
            'slug'    => $slug,
            'others'  => array_filter(
                self::VISA_SERVICES,
                static fn ($key) => $key !== $slug,
                ARRAY_FILTER_USE_KEY
            ),
        ]);
    }
}
