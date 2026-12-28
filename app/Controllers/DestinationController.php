<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Banner;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Testimonial;

final class DestinationController extends Controller
{
    public function index(): void
    {
        $region = (string) ($_GET['region'] ?? 'all');
        $search = trim((string) ($_GET['q'] ?? ''));

        if ($search !== '') {
            $items = Destination::search($search, 60);
            $region = 'all';
        } else {
            $items = Destination::published($region === 'all' ? null : $region);
        }

        $label = $region !== 'all' ? Destination::regionLabel($region) : null;

        $this->seo([
            'title' => $label
                ? $label . ' Destinations — Tours & Holiday Packages from Nepal'
                : 'Travel Destinations — Where to Go with Mega Plus',
            'description' => $label
                ? sprintf('Holiday packages and tours to %s from Kathmandu: prices, best seasons, itineraries and visa guidance from Mega Plus Tours and Travels.', $label)
                : 'Explore 20 destinations across Nepal, India, Thailand, Dubai, Malaysia, Singapore, the Maldives and Europe — with starting prices, trip lengths and the best time to go.',
            'image' => $items[0]['image'] ?? '/assets/img/hero/hero-1.jpg',
        ], ['Destinations' => '/destinations']);

        if ($label) {
            Seo::breadcrumb($label, '/destinations?region=' . $region);
        }

        Seo::addSchema([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Travel destinations',
            'numberOfItems' => count($items),
            'itemListElement' => array_map(static function (array $d, int $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $d['name'] . ', ' . $d['country'],
                    'url'      => absolute_url('/destinations/' . $d['slug']),
                ];
            }, $items, array_keys($items)),
        ]);

        $this->render('pages/destinations', [
            'destinations' => $items,
            'region'       => $region,
            'search'       => $search,
            'counts'       => Destination::regionCounts(),
            'total'        => Destination::count(['status' => 'published']),
            'banner'       => Banner::active('destinations_top', 1)[0] ?? null,
        ]);
    }

    public function show(array $args): void
    {
        $destination = Destination::publishedSlug((string) ($args['slug'] ?? ''));
        if (!$destination) {
            $this->notFound('That destination is not in our catalogue.');
        }

        Destination::increment((int) $destination['id'], 'views');

        $packages = Package::byDestination((int) $destination['id'], 12);
        $priceFrom = Destination::priceFrom((int) $destination['id']) ?? (float) $destination['price_from'];

        $title = (string) ($destination['meta_title'] ?: $destination['name'] . ' Tours & Holiday Packages');
        $description = (string) ($destination['meta_description'] ?: excerpt((string) $destination['summary'], 250));

        $this->seo([
            'title'       => $title,
            'description' => $description,
            'image'       => (string) $destination['image'],
            'og_type'     => 'article',
        ], [
            'Destinations' => '/destinations',
            $destination['name'] => '/destinations/' . $destination['slug'],
        ]);

        Seo::addSchema([
            '@context'    => 'https://schema.org',
            '@type'       => 'TouristDestination',
            'name'        => $destination['name'],
            'description' => strip_tags((string) $destination['description']),
            'url'         => absolute_url('/destinations/' . $destination['slug']),
            'image'       => absolute_url((string) $destination['image']),
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => $destination['city'] ?: $destination['name'],
                'addressCountry'  => $destination['country'],
            ],
            'touristType' => $destination['tags'] ?: [],
            'includesAttraction' => array_map(static fn ($h) => [
                '@type' => 'TouristAttraction', 'name' => $h,
            ], array_slice((array) $destination['highlights'], 0, 6)),
        ]);

        $this->render('pages/destination-show', [
            'destination'  => $destination,
            'packages'     => $packages,
            'priceFrom'    => $priceFrom,
            'testimonials' => Testimonial::forDestination((int) $destination['id'], 3),
            'nearby'       => Destination::all(
                ['status' => 'published', 'region' => $destination['region'], 'id <> ' . (int) $destination['id']],
                'sort_order ASC',
                4
            ),
        ]);
    }
}
