<?php
use App\Models\Testimonial;
use App\Models\Package;
use App\Models\Destination;

$rating = Testimonial::averageRating();
$reviews = Testimonial::approvedCount();
?>
<section class="section--dark">
    <div class="stats">
        <div class="stat">
            <div class="stat__num"><span data-count-to="<?= (int) date('Y') - (int) config('company.founded') ?>"></span>+</div>
            <div class="stat__label">Years planning journeys from Kathmandu</div>
        </div>
        <div class="stat">
            <div class="stat__num"><span data-count-to="<?= Destination::count(['status' => 'published']) ?>"></span></div>
            <div class="stat__label">Destinations in our live catalogue</div>
        </div>
        <div class="stat">
            <div class="stat__num"><span data-count-to="<?= Package::count(['status' => 'published']) ?>"></span></div>
            <div class="stat__label">Ready-made itineraries, all customisable</div>
        </div>
        <div class="stat">
            <div class="stat__num"><span data-count-to="<?= e((string) $rating) ?>"></span>/5</div>
            <div class="stat__label">Average rating across <?= (int) $reviews ?> reviews</div>
        </div>
    </div>
</section>
