<?php
/**
 * @var array $destination
 * @var array $packages
 * @var float $priceFrom
 * @var array $testimonials
 * @var array $nearby
 */
use App\Models\Destination;

$d          = $destination;
$highlights = (array) $d['highlights'];
$gallery    = (array) $d['gallery'];
$tags       = (array) $d['tags'];
?>
<section class="page-hero">
    <?= picture((string) $d['image'], (string) $d['name'], '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(Destination::regionLabel((string) $d['region'])) ?> &middot; <?= e((string) $d['country']) ?></span>
        <h1 class="page-hero__title"><?= e((string) $d['name']) ?></h1>
        <p class="page-hero__sub"><?= e((string) $d['summary']) ?></p>

        <div class="page-hero__meta">
            <?php if ($priceFrom > 0): ?>
                <div><?= e(__('common.from')) ?><strong data-npr="<?= price_attr($priceFrom) ?>"><?= e(money($priceFrom)) ?></strong></div>
            <?php endif; ?>
            <?php if ((int) $d['duration_days'] > 0): ?>
                <div>Typical trip<strong><?= (int) $d['duration_days'] ?> <?= e(__('common.days')) ?></strong></div>
            <?php endif; ?>
            <?php if (!empty($d['best_time'])): ?>
                <div><?= e(__('common.best_time')) ?><strong><?= e((string) $d['best_time']) ?></strong></div>
            <?php endif; ?>
            <div>Trips listed<strong><?= count($packages) ?></strong></div>
        </div>
        </div>

        <div class="cluster">
            <a class="btn btn--gold btn--lg" href="#trips"><?= icon('compass') ?> See the trips</a>
            <a class="btn btn--light btn--lg" href="#inquiry"><?= icon('mail') ?> <?= e(__('common.enquire')) ?></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <div class="prose">
                    <?= $d['description'] ?>
                </div>

                <?php if ($tags): ?>
                    <div class="chip-row mt-md">
                        <?php foreach ($tags as $tag): ?>
                            <span class="chip"><?= e((string) $tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="pkg-sticky">
                <?php if ($highlights): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('sparkles') ?> Why people go</h3>
                        <ul class="ticklist">
                            <?php foreach ($highlights as $highlight): ?>
                                <li><?= e((string) $highlight) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="panel panel--navy">
                    <h3 class="panel__title">Planning <?= e((string) $d['name']) ?>?</h3>
                    <p>Tell a consultant your dates and budget. You get a costed day-by-day plan within one working day, and no one will chase you about it.</p>
                    <a class="btn btn--gold btn--block" href="#inquiry"><?= icon('mail') ?> Get a plan and a price</a>
                    <a class="btn btn--whatsapp btn--block mt-sm" href="<?= e(whatsapp_link('Hi, I am interested in travelling to ' . $d['name'] . '.')) ?>" target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
                    </a>
                    <a class="btn btn--ghost btn--block mt-sm" href="<?= e(tel_link()) ?>">
                        <?= icon('phone') ?> <?= e(config('company.phone')) ?>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if ($gallery): ?>
<section class="section section--tight">
    <div class="shell">
        <header class="section-head section-head--split">
            <div>
                <span class="eyebrow">Gallery</span>
                <h2><?= e((string) $d['name']) ?> in pictures</h2>
            </div>
        </header>
        <div class="gallery" data-lightbox>
            <?php foreach ($gallery as $i => $image): ?>
                <button class="gallery__item" type="button" data-lightbox-src="<?= e(url((string) $image)) ?>"
                        aria-label="View image <?= (int) $i + 1 ?>">
                    <?= picture((string) $image, $d['name'] . ' — image ' . ($i + 1), '', false, '(max-width: 620px) 48vw, 24vw') ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--soft" id="trips">
    <div class="shell">
        <header class="section-head section-head--split">
            <div>
                <span class="eyebrow">Ready-made itineraries</span>
                <h2>Trips to <?= e((string) $d['name']) ?></h2>
                <p>Every one of these is a starting point. Change the hotels, the length, the pace or the route and we will re-cost it for you.</p>
            </div>
        </header>

        <?php if ($packages): ?>
            <div class="grid grid--3">
                <?php foreach ($packages as $package): ?>
                    <?= partial('partials/package-card', ['package' => $package]) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <?= icon('compass') ?>
                <h3>No packaged trip listed yet</h3>
                <p>We arrange <?= e((string) $d['name']) ?> regularly — it just has no fixed itinerary on the site. Send us your dates and we will build one.</p>
                <a class="btn btn--ocean" href="#inquiry">Ask for an itinerary</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ($testimonials): ?>
<section class="section">
    <div class="shell">
        <header class="section-head section-head--split">
            <div>
                <span class="eyebrow">Travellers</span>
                <h2>Feedback from this destination</h2>
            </div>
        </header>
        <div class="grid grid--3">
            <?php foreach ($testimonials as $testimonial): ?>
                <?= partial('partials/testimonial-card', ['testimonial' => $testimonial]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--tight" id="inquiry">
    <div class="shell shell--narrow">
        <div class="panel">
            <?= partial('partials/inquiry-form', [
                'formType'           => 'custom_trip',
                'formId'             => 'destinationInquiry',
                'formTitle'          => 'Plan a trip to ' . $d['name'],
                'formLead'           => 'Dates, travellers and roughly what you want to spend. A consultant replies within one working day with a costed plan — no charge, no obligation.',
                'prefillDestination' => $d['name'],
                'submitLabel'        => 'Send my request',
            ]) ?>
        </div>
    </div>
</section>

<?php if ($nearby): ?>
<section class="section section--soft">
    <div class="shell">
        <header class="section-head section-head--split">
            <div>
                <span class="eyebrow">Nearby</span>
                <h2>Often combined with <?= e((string) $d['name']) ?></h2>
            </div>
        </header>
        <div class="grid grid--4">
            <?php foreach ($nearby as $other): ?>
                <?= partial('partials/destination-card', ['destination' => $other]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
