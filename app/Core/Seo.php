<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Per-page meta tags, Open Graph, Twitter cards, canonical URLs and
 * schema.org JSON-LD for a travel agency and its tour products.
 */
final class Seo
{
    private static array $meta = [];
    /** @var array<int, array<string, mixed>> */
    private static array $schemas = [];
    /** @var array<int, array{name:string, url:string}> */
    private static array $breadcrumbs = [];

    public static function set(array $meta): void
    {
        self::$meta = array_merge(self::$meta, $meta);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$meta[$key] ?? $default;
    }

    public static function title(): string
    {
        $title = (string) (self::$meta['title'] ?? '');
        if ($title === '') {
            return (string) config('seo.default_title');
        }
        if (!empty(self::$meta['raw_title'])) {
            return $title;
        }
        return $title . (string) config('seo.title_suffix');
    }

    public static function description(): string
    {
        return excerpt((string) (self::$meta['description'] ?? config('seo.default_description')), 300);
    }

    public static function image(): string
    {
        $image = (string) (self::$meta['image'] ?? config('seo.default_image'));
        return absolute_url($image);
    }

    public static function canonical(): string
    {
        if (!empty(self::$meta['canonical'])) {
            return absolute_url((string) self::$meta['canonical']);
        }
        return absolute_url((string) ($GLOBALS['mp_path'] ?? '/'));
    }

    public static function robots(): string
    {
        return (string) (self::$meta['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
    }

    public static function type(): string
    {
        return (string) (self::$meta['og_type'] ?? 'website');
    }

    public static function addSchema(array $schema): void
    {
        self::$schemas[] = $schema;
    }

    public static function breadcrumb(string $name, string $url): void
    {
        self::$breadcrumbs[] = ['name' => $name, 'url' => $url];
    }

    public static function breadcrumbs(): array
    {
        return self::$breadcrumbs;
    }

    /* ------------------------------------------------------ JSON-LD blocks */

    public static function organisationSchema(): array
    {
        $company = (array) config('company');

        return [
            '@context' => 'https://schema.org',
            '@type'    => 'TravelAgency',
            '@id'      => absolute_url('/') . '#organization',
            'name'     => (string) config('app.name'),
            'legalName'=> $company['legal_name'] ?? '',
            'url'      => absolute_url('/'),
            'logo'     => absolute_url('/assets/img/brand/logo-mark.png'),
            'image'    => absolute_url((string) config('seo.default_image')),
            'description' => (string) config('seo.default_description'),
            'telephone'=> $company['phone'] ?? '',
            'email'    => $company['email'] ?? '',
            'foundingDate' => $company['founded'] ?? '',
            'priceRange'   => 'NPR 10,000 – NPR 1,000,000',
            'address' => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $company['address'] ?? '',
                'addressLocality' => $company['city'] ?? '',
                'addressRegion'   => $company['state'] ?? '',
                'postalCode'      => $company['postal_code'] ?? '',
                'addressCountry'  => $company['country_code'] ?? 'NP',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => $company['latitude'] ?? '',
                'longitude' => $company['longitude'] ?? '',
            ],
            'openingHoursSpecification' => [
                [
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens'     => '09:00',
                    'closes'    => '18:00',
                ],
            ],
            'areaServed' => ['Nepal', 'India', 'Thailand', 'United Arab Emirates', 'Malaysia', 'Singapore', 'Maldives', 'Europe'],
            'sameAs'     => array_values(array_filter((array) ($company['social'] ?? []))),
        ];
    }

    public static function websiteSchema(): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            '@id'             => absolute_url('/') . '#website',
            'url'             => absolute_url('/'),
            'name'            => (string) config('app.name'),
            'publisher'       => ['@id' => absolute_url('/') . '#organization'],
            'inLanguage'      => Lang::locale() === 'ne' ? 'ne-NP' : 'en-NP',
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => absolute_url('/search') . '?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    private static function breadcrumbSchema(): ?array
    {
        if (count(self::$breadcrumbs) < 2) {
            return null;
        }
        $items = [];
        foreach (self::$breadcrumbs as $i => $crumb) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $crumb['name'],
                'item'     => absolute_url($crumb['url']),
            ];
        }
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /** Everything the <head> needs, rendered. */
    public static function renderJsonLd(): string
    {
        $all = self::$schemas;
        if ($crumbs = self::breadcrumbSchema()) {
            $all[] = $crumbs;
        }
        if ($all === []) {
            return '';
        }

        $out = '';
        foreach ($all as $schema) {
            $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            if ($json === false) {
                continue;
            }
            $out .= '<script type="application/ld+json">' . $json . '</script>' . "\n";
        }
        return $out;
    }

    public static function reset(): void
    {
        self::$meta = [];
        self::$schemas = [];
        self::$breadcrumbs = [];
    }
}
