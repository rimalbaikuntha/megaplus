<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Banner;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Package;
use App\Models\Post;
use App\Models\Testimonial;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->seo([
            'title'       => (string) config('seo.default_title'),
            'raw_title'   => true,
            'description' => (string) config('seo.default_description'),
            'image'       => '/assets/img/hero/hero-1.jpg',
        ]);

        Seo::addSchema(Seo::organisationSchema());
        Seo::addSchema(Seo::websiteSchema());

        $featuredPackages = Package::featured(6);
        if (count($featuredPackages) < 6) {
            $featuredPackages = Package::all(['status' => 'published'], 'featured DESC, rating DESC', 6);
        }

        $this->render('pages/home', [
            'headerFloat'  => true,
            'heroSlides'   => Banner::active('hero', 5),
            'destinations' => Destination::featured(8),
            'packages'     => $featuredPackages,
            'deals'        => Package::deals(4),
            'experiences'  => Experience::published(8),
            'testimonials' => Testimonial::approved(6),
            'posts'        => Post::latest(3),
            'promo'        => Banner::active('home_strip', 1)[0] ?? null,
            'regionCounts' => Destination::regionCounts(),
        ]);
    }
}
