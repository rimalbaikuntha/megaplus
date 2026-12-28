<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Destination;
use App\Models\Experience;
use App\Models\Package;
use App\Models\Post;

final class SitemapController extends Controller
{
    /** Static pages and how often they are worth recrawling. */
    private const STATIC_PAGES = [
        '/'                 => ['1.0', 'daily'],
        '/destinations'     => ['0.9', 'weekly'],
        '/packages'         => ['0.9', 'daily'],
        '/experiences'      => ['0.8', 'weekly'],
        '/offers'           => ['0.8', 'daily'],
        '/flights'          => ['0.7', 'monthly'],
        '/hotels'           => ['0.7', 'monthly'],
        '/visa-services'    => ['0.8', 'monthly'],
        '/blog'             => ['0.8', 'daily'],
        '/plan-your-trip'   => ['0.8', 'monthly'],
        '/about'            => ['0.6', 'monthly'],
        '/contact'          => ['0.7', 'monthly'],
        '/privacy-policy'   => ['0.3', 'yearly'],
        '/terms'            => ['0.3', 'yearly'],
    ];

    public function sitemap(): void
    {
        $urls = [];

        foreach (self::STATIC_PAGES as $path => [$priority, $frequency]) {
            $urls[] = ['loc' => $path, 'priority' => $priority, 'freq' => $frequency, 'lastmod' => date('Y-m-d')];
        }

        foreach (ServiceController::VISA_SERVICES as $slug => $service) {
            $urls[] = ['loc' => '/visa-services/' . $slug, 'priority' => '0.6', 'freq' => 'monthly', 'lastmod' => date('Y-m-d')];
        }

        foreach (Destination::REGIONS as $region => $label) {
            $urls[] = ['loc' => '/destinations?region=' . $region, 'priority' => '0.5', 'freq' => 'weekly', 'lastmod' => date('Y-m-d')];
        }

        foreach (Package::CATEGORIES as $key => $category) {
            $urls[] = ['loc' => '/packages?category=' . $key, 'priority' => '0.7', 'freq' => 'weekly', 'lastmod' => date('Y-m-d')];
        }

        foreach (Destination::published() as $destination) {
            $urls[] = [
                'loc'      => '/destinations/' . $destination['slug'],
                'priority' => $destination['featured'] ? '0.8' : '0.7',
                'freq'     => 'weekly',
                'lastmod'  => $this->day($destination['updated_at'] ?? $destination['created_at'] ?? null),
                'image'    => $destination['image'] ?? '',
                'title'    => $destination['name'] ?? '',
            ];
        }

        foreach ($this->allPages(static fn (int $page) => Package::filter([], 48, $page)) as $package) {
            $urls[] = [
                'loc'      => '/packages/' . $package['slug'],
                'priority' => $package['featured'] ? '0.9' : '0.8',
                'freq'     => 'weekly',
                'lastmod'  => $this->day($package['updated_at'] ?? $package['created_at'] ?? null),
                'image'    => $package['image'] ?? '',
                'title'    => $package['title'] ?? '',
            ];
        }

        foreach (Experience::published() as $experience) {
            $urls[] = [
                'loc'      => '/experiences/' . $experience['slug'],
                'priority' => '0.7',
                'freq'     => 'monthly',
                'lastmod'  => $this->day($experience['updated_at'] ?? $experience['created_at'] ?? null),
                'image'    => $experience['image'] ?? '',
                'title'    => $experience['title'] ?? '',
            ];
        }

        foreach ($this->allPages(static fn (int $page) => Post::publishedList(null, 48, $page)) as $post) {
            $urls[] = [
                'loc'      => '/blog/' . $post['slug'],
                'priority' => '0.6',
                'freq'     => 'monthly',
                'lastmod'  => $this->day($post['updated_at'] ?? $post['published_at'] ?? null),
                'image'    => $post['image'] ?? '',
                'title'    => $post['title'] ?? '',
            ];
        }

        $locales = array_keys((array) config('locales', ['en' => []]));

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        echo '        xmlns:xhtml="http://www.w3.org/1999/xhtml"' . "\n";
        echo '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        foreach ($urls as $entry) {
            $loc = absolute_url($entry['loc']);
            echo "  <url>\n";
            echo '    <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
            echo '    <lastmod>' . $entry['lastmod'] . "</lastmod>\n";
            echo '    <changefreq>' . $entry['freq'] . "</changefreq>\n";
            echo '    <priority>' . $entry['priority'] . "</priority>\n";

            foreach ($locales as $code) {
                $alt = $loc . (str_contains($loc, '?') ? '&' : '?') . 'lang=' . $code;
                echo '    <xhtml:link rel="alternate" hreflang="' . $code . '" href="' . htmlspecialchars($alt, ENT_XML1) . "\"/>\n";
            }

            if (!empty($entry['image'])) {
                echo "    <image:image>\n";
                echo '      <image:loc>' . htmlspecialchars(absolute_url($entry['image']), ENT_XML1) . "</image:loc>\n";
                if (!empty($entry['title'])) {
                    echo '      <image:title>' . htmlspecialchars((string) $entry['title'], ENT_XML1) . "</image:title>\n";
                }
                echo "    </image:image>\n";
            }

            echo "  </url>\n";
        }

        echo "</urlset>\n";
        exit;
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');

        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            '# Nothing useful for a crawler behind these',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /search',
            'Disallow: /wishlist',
            'Disallow: /track-inquiry',
            'Disallow: /unsubscribe',
            'Disallow: /health',
            'Disallow: /*?*page=',
            '',
            '# Be polite rather than fast',
            'Crawl-delay: 1',
            '',
            'Sitemap: ' . absolute_url('/sitemap.xml'),
            '',
        ];

        if (config('app.env') !== 'production') {
            $lines = ['# Non-production environment — indexing disabled', 'User-agent: *', 'Disallow: /', ''];
        }

        echo implode("\n", $lines);
        exit;
    }

    /**
     * Walk a paginated model query to the end, so the sitemap stays complete
     * as the catalogue grows past one page.
     */
    private function allPages(callable $query, int $maxPages = 60): array
    {
        $all  = [];
        $page = 1;
        do {
            $result = $query($page);
            $items  = $result['items'] ?? [];
            $all    = array_merge($all, $items);
            $page++;
        } while ($items !== [] && count($all) < (int) ($result['total'] ?? 0) && $page <= $maxPages);

        return $all;
    }

    private function day(?string $value): string
    {
        $time = $value ? strtotime($value) : false;
        return date('Y-m-d', $time ?: time());
    }
}
