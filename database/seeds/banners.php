<?php

declare(strict_types=1);

/**
 * Promotional banners. Each has a schedule window so an offer disappears by
 * itself rather than sitting on the homepage months after it expired.
 */

return [
    [
        'title' => 'Explore More. Experience More. Travel Beyond Limits.',
        'subtitle' => 'Your journey begins here. Discover extraordinary destinations, unforgettable experiences, and personalized travel packages with Mega Plus Tours and Travels.',
        'image' => '/assets/img/hero/hero-1.jpg',
        'link_url' => '/destinations', 'link_text' => 'Explore Destinations',
        'placement' => 'hero', 'status' => 'active', 'sort_order' => 1,
        'starts_at' => '', 'ends_at' => '',
    ],
    [
        'title' => 'The Himalaya starts at your doorstep',
        'subtitle' => 'Everest Base Camp, the Annapurna Sanctuary and the quiet trails in between — walked with licensed Sherpa guides and insured crews.',
        'image' => '/assets/img/hero/hero-2.jpg',
        'link_url' => '/experiences/trekking-and-hiking', 'link_text' => 'See trekking routes',
        'placement' => 'hero', 'status' => 'active', 'sort_order' => 2,
        'starts_at' => '', 'ends_at' => '',
    ],
    [
        'title' => 'Islands, when you need to stop',
        'subtitle' => 'Maldives water villas, the Andaman coast and Bali pool villas — arranged privately, priced honestly.',
        'image' => '/assets/img/hero/hero-3.jpg',
        'link_url' => '/experiences/beach-holidays', 'link_text' => 'Find a beach',
        'placement' => 'hero', 'status' => 'active', 'sort_order' => 3,
        'starts_at' => '', 'ends_at' => '',
    ],
    [
        'title' => 'Europe, with the visa handled',
        'subtitle' => 'We prepare the Schengen file, book the appointment and brief you for the interview — and we will not book flights before a decision.',
        'image' => '/assets/img/hero/hero-4.jpg',
        'link_url' => '/visa-services', 'link_text' => 'Visa assistance',
        'placement' => 'hero', 'status' => 'active', 'sort_order' => 4,
        'starts_at' => '', 'ends_at' => '',
    ],

    [
        'title' => 'Low-season rates on Poon Hill, Goa and Bali',
        'subtitle' => 'Genuine off-peak pricing on three of our most-booked trips — on departures through April 2027.',
        'image' => '/assets/img/packages/goa-beach.jpg',
        'link_url' => '/offers', 'link_text' => 'See current deals',
        'placement' => 'home_strip', 'status' => 'active', 'sort_order' => 1,
        'starts_at' => '', 'ends_at' => '2027-04-30',
    ],

    [
        'title' => 'Planning Europe for 2027? Start the Schengen file now.',
        'subtitle' => 'Appointment slots in Kathmandu are booking six to eight weeks ahead.',
        'image' => '',
        'link_url' => '/visa-services', 'link_text' => 'Talk to our visa desk',
        'placement' => 'announcement', 'status' => 'active', 'sort_order' => 1,
        'starts_at' => '', 'ends_at' => '2027-06-30',
    ],

    [
        'title' => 'Not finding the right trip?',
        'subtitle' => 'Tell us your dates, budget and who is travelling. A consultant will send a real itinerary within one working day.',
        'image' => '/assets/img/pages/plan-trip.jpg',
        'link_url' => '/plan-your-trip', 'link_text' => 'Build your own trip',
        'placement' => 'packages_top', 'status' => 'active', 'sort_order' => 1,
        'starts_at' => '', 'ends_at' => '',
    ],
];
