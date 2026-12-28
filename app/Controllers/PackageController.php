<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Banner;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Testimonial;

final class PackageController extends Controller
{
    private const PER_PAGE = 9;

    public function index(): void
    {
        $filters = [
            'category'   => (string) ($_GET['category'] ?? ''),
            'region'     => (string) ($_GET['region'] ?? ''),
            'q'          => trim((string) ($_GET['q'] ?? '')),
            'duration'   => (string) ($_GET['duration'] ?? ''),
            'difficulty' => (string) ($_GET['difficulty'] ?? ''),
            'price_max'  => (string) ($_GET['price_max'] ?? ''),
            'sort'       => (string) ($_GET['sort'] ?? 'recommended'),
            'deals'      => isset($_GET['deals']) ? 1 : 0,
        ];

        $page   = $this->page();
        $result = Package::filter($filters, self::PER_PAGE, $page);
        $pages  = (int) max(1, ceil($result['total'] / self::PER_PAGE));

        $categoryLabel = $filters['category'] !== ''
            ? Package::categoryLabel($filters['category'])
            : null;

        $title = $categoryLabel
            ? $categoryLabel . ' from Nepal — Prices & Itineraries'
            : 'Travel Packages & Tour Itineraries from Kathmandu';

        $this->seo([
            'title'       => $title,
            'description' => $categoryLabel
                ? sprintf('%s from Kathmandu with real itineraries, honest pricing and full visa support. Every trip is customisable.', $categoryLabel)
                : 'Browse 25 tour packages from Kathmandu — Nepal treks, Indian heritage, Thai beaches, Dubai, the Maldives and Europe. Prices, day-by-day itineraries, inclusions and FAQs.',
            'robots' => $page > 1 ? 'noindex, follow' : null,
        ], ['Packages' => '/packages']);

        if ($categoryLabel) {
            Seo::breadcrumb($categoryLabel, '/packages?category=' . $filters['category']);
        }

        $this->render('pages/packages', [
            'packages'       => $result['items'],
            'total'          => $result['total'],
            'page'           => $page,
            'pages'          => $pages,
            'filters'        => $filters,
            'query'          => $this->queryWithout(['page']),
            'categoryCounts' => Package::categoryCounts(),
            'regionCounts'   => Destination::regionCounts(),
            'priceRange'     => Package::priceRange(),
            'banner'         => Banner::active('packages_top', 1)[0] ?? null,
        ]);
    }

    public function show(array $args): void
    {
        $package = Package::publishedSlug((string) ($args['slug'] ?? ''));
        if (!$package) {
            $this->notFound('That package is no longer listed. Our consultants can still build it for you.');
        }

        Package::increment((int) $package['id'], 'views');

        $destination = !empty($package['destination_id'])
            ? Destination::find((int) $package['destination_id'])
            : null;

        $price = Package::effectivePrice($package);

        $this->seo([
            'title'       => (string) ($package['meta_title'] ?: $package['title'] . ' — ' . $package['duration_days'] . ' Days'),
            'description' => (string) ($package['meta_description'] ?: excerpt((string) $package['summary'], 250)),
            'image'       => (string) $package['image'],
            'og_type'     => 'product',
        ], [
            'Packages' => '/packages',
            $package['title'] => '/packages/' . $package['slug'],
        ]);

        /* Product + offer, so the price and rating can surface in search results. */
        $schema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'TouristTrip',
            'name'        => $package['title'],
            'description' => strip_tags((string) $package['summary']),
            'url'         => absolute_url('/packages/' . $package['slug']),
            'image'       => absolute_url((string) $package['image']),
            'touristType' => Package::categoryLabel((string) $package['category']),
            'provider'    => ['@id' => absolute_url('/') . '#organization'],
            'offers'      => [
                '@type'         => 'Offer',
                'price'         => (string) $price,
                'priceCurrency' => 'NPR',
                'availability'  => 'https://schema.org/InStock',
                'url'           => absolute_url('/packages/' . $package['slug']),
                'validFrom'     => date('Y-m-d'),
            ],
            'itinerary' => [
                '@type' => 'ItemList',
                'numberOfItems' => count((array) $package['itinerary']),
                'itemListElement' => array_map(static function (array $day, int $i) {
                    return [
                        '@type'    => 'ListItem',
                        'position' => $i + 1,
                        'item'     => [
                            '@type'       => 'TouristAttraction',
                            'name'        => $day['title'] ?? ('Day ' . ($i + 1)),
                            'description' => strip_tags((string) ($day['detail'] ?? '')),
                        ],
                    ];
                }, (array) $package['itinerary'], array_keys((array) $package['itinerary'])),
            ],
        ];

        if ((float) $package['rating'] > 0 && (int) $package['reviews_count'] > 0) {
            $schema['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => (string) $package['rating'],
                'reviewCount' => (string) $package['reviews_count'],
                'bestRating'  => '5',
            ];
        }
        Seo::addSchema($schema);

        if (!empty($package['faqs'])) {
            Seo::addSchema([
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => array_map(static fn (array $faq) => [
                    '@type' => 'Question',
                    'name'  => $faq['q'] ?? '',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a'] ?? ''],
                ], (array) $package['faqs']),
            ]);
        }

        $this->render('pages/package-show', [
            'package'      => $package,
            'destination'  => $destination,
            'price'        => $price,
            'related'      => Package::related($package, 3),
            'testimonials' => Testimonial::forPackage((int) $package['id'], 3),
        ]);
    }

    /** Printable / save-as-PDF itinerary sheet. */
    public function itinerary(array $args): void
    {
        $package = Package::publishedSlug((string) ($args['slug'] ?? ''));
        if (!$package) {
            $this->notFound();
        }

        $this->seo([
            'title'  => $package['title'] . ' — Itinerary',
            'robots' => 'noindex, nofollow',
        ]);

        $this->render('pages/package-itinerary', [
            'package'     => $package,
            'price'       => Package::effectivePrice($package),
            'destination' => !empty($package['destination_id']) ? Destination::find((int) $package['destination_id']) : null,
        ], 'layouts/print');
    }

    /** Current genuine offers. */
    public function offers(): void
    {
        $this->seo([
            'title'       => 'Current Travel Deals & Seasonal Offers',
            'description' => 'Live, genuine discounts on Mega Plus tour packages. Every offer shows the date it expires — no permanent "sales".',
        ], ['Deals' => '/offers']);

        $this->render('pages/offers', [
            'deals' => Package::deals(24),
        ]);
    }
}
