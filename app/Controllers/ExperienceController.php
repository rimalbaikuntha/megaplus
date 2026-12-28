<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Package;

final class ExperienceController extends Controller
{
    public function index(): void
    {
        $this->seo([
            'title'       => 'Travel Experiences — Find the Kind of Travel That Moves You',
            'description' => 'Mountain adventures, wildlife safaris, beach holidays, cultural journeys, trekking, luxury escapes, pilgrimage and road trips — start with the feeling and we will build the trip.',
            'image'       => '/assets/img/experiences/mountain-adventures.jpg',
        ], ['Experiences' => '/experiences']);

        $this->render('pages/experiences', [
            'experiences' => Experience::published(),
        ]);
    }

    public function show(array $args): void
    {
        $experience = Experience::publishedSlug((string) ($args['slug'] ?? ''));
        if (!$experience) {
            $this->notFound('We do not have a page for that travel style yet — but we almost certainly arrange it.');
        }

        // Destinations named by the experience, in the order it lists them.
        $destinations = [];
        foreach ((array) $experience['destinations'] as $slug) {
            $found = Destination::publishedSlug((string) $slug);
            if ($found) {
                $destinations[] = $found;
            }
        }

        // Packages that share a tag or category with this experience.
        $packages = Package::filter(['q' => $experience['title']], 3, 1)['items'];
        if (count($packages) < 3 && $destinations) {
            $packages = Package::byDestination((int) $destinations[0]['id'], 3);
        }
        if (!$packages) {
            $packages = Package::featured(3);
        }

        $this->seo([
            'title'       => (string) ($experience['meta_title'] ?: $experience['title']),
            'description' => (string) ($experience['meta_description'] ?: excerpt((string) $experience['summary'], 250)),
            'image'       => (string) $experience['image'],
        ], [
            'Experiences' => '/experiences',
            $experience['title'] => '/experiences/' . $experience['slug'],
        ]);

        $this->render('pages/experience-show', [
            'experience'   => $experience,
            'destinations' => $destinations,
            'packages'     => $packages,
            'others'       => array_values(array_filter(
                Experience::published(),
                static fn ($x) => $x['id'] !== $experience['id']
            )),
        ]);
    }
}
