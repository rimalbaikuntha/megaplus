<?php
/**
 * @var array      $heroSlides
 * @var array      $destinations
 * @var array      $packages
 * @var array      $deals
 * @var array      $experiences
 * @var array      $testimonials
 * @var array      $posts
 * @var array|null $promo
 * @var array      $regionCounts
 */
use App\Models\Destination;
use App\Models\Package;

$slides = $heroSlides ?: [[
    'title' => 'Nepal Himalaya', 'subtitle' => '', 'image' => '/assets/img/hero/hero-1.jpg',
]];
$heroVideo = (string) \App\Models\Setting::get('hero_video_url', '');
?>

<section class="hero" data-hero>
    <div class="hero__media">
        <?php if ($heroVideo !== ''): ?>
            <video class="hero__video" autoplay muted loop playsinline
                   poster="<?= e(url('/assets/img/hero/hero-1.jpg')) ?>">
                <source src="<?= e($heroVideo) ?>" type="video/mp4">
            </video>
        <?php else: ?>
            <?php foreach ($slides as $i => $slide): ?>
                <div class="hero__slide <?= $i === 0 ? 'is-active' : '' ?>" aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                    <?= picture((string) ($slide['image'] ?: '/assets/img/hero/hero-1.jpg'), '', '', $i === 0, '100vw') ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div class="hero__scrim" aria-hidden="true"></div>

    <div class="hero__inner shell">
        <span class="hero__eyebrow"><b>Since <?= e(config('company.founded')) ?></b> <?= e(__('hero.eyebrow')) ?></span>
        <h1 class="hero__title">Explore More. Experience More. <em>Travel Beyond Limits.</em></h1>
        <p class="hero__sub"><?= e(__('hero.subtitle')) ?></p>

        <div class="hero__actions">
            <a class="btn btn--gold btn--lg" href="<?= e(url('/destinations')) ?>">
                <?= icon('compass') ?> <?= e(__('hero.cta.explore')) ?>
            </a>
            <a class="btn btn--light btn--lg" href="<?= e(url('/plan-your-trip')) ?>">
                <?= icon('route') ?> <?= e(__('hero.cta.plan')) ?>
            </a>
            <a class="btn btn--light btn--lg" href="<?= e(url('/contact')) ?>">
                <?= icon('headset') ?> <?= e(__('hero.cta.expert')) ?>
            </a>
        </div>
    </div>

    <?php if ($heroVideo === '' && count($slides) > 1): ?>
        <div class="hero__index">
            <?php foreach ($slides as $i => $slide): ?>
                <button class="hero__dot <?= $i === 0 ? 'is-active' : '' ?>" type="button"
                        aria-label="<?= attr($slide['title']) ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <a class="hero__scroll" href="#search"><i aria-hidden="true"></i> <?= e(__('hero.scroll')) ?></a>
</section>

<div class="shell" id="search">
    <?= partial('partials/search-widget', ['float' => true]) ?>
</div>

<?= partial('partials/trust-strip') ?>

<!-- ------------------------------------------------------- destinations -->
<section class="section" id="destinations">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.destinations.eyebrow')) ?></span>
                <h2><?= e(__('section.destinations.title')) ?></h2>
                <p><?= e(__('section.destinations.lead')) ?></p>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/destinations')) ?>">
                <?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?>
            </a>
        </div>

        <div class="chip-scroll mb-md">
            <div class="chip-row">
                <?php foreach (Destination::REGIONS as $key => $label): ?>
                    <?php if (empty($regionCounts[$key])) { continue; } ?>
                    <a class="chip" href="<?= e(url('/destinations?region=' . $key)) ?>">
                        <?= e($label) ?> <span class="muted"><?= (int) $regionCounts[$key] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid--4">
            <?php foreach ($destinations as $i => $destination): ?>
                <div class="reveal" data-delay="<?= $i % 4 ?>">
                    <?= partial('partials/destination-card', [
                        'destination' => $destination,
                        'eager'       => $i < 4,
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ----------------------------------------------------------- packages -->
<section class="section section--mist" id="packages">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.packages.eyebrow')) ?></span>
                <h2><?= e(__('section.packages.title')) ?></h2>
                <p><?= e(__('section.packages.lead')) ?></p>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>">
                <?= e(__('nav.packages')) ?> <?= icon('arrow-right') ?>
            </a>
        </div>

        <div class="chip-scroll mb-md">
            <div class="chip-row">
                <?php foreach (Package::CATEGORIES as $key => $category): ?>
                    <a class="chip" href="<?= e(url('/packages?category=' . $key)) ?>">
                        <?= icon((string) $category['icon']) ?> <?= e((string) $category['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid--3">
            <?php foreach ($packages as $i => $package): ?>
                <div class="reveal" data-delay="<?= $i % 3 ?>">
                    <?= partial('partials/package-card', ['package' => $package]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- -------------------------------------------------------- how we work -->
<section class="section">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow">How we work</span>
                <h2>Four steps, and no pressure at any of them</h2>
                <p class="lead mb-md">Planning with us costs nothing until you decide to book. Most people take two or three rounds to get a trip right — that is normal, and it is the part we are good at.</p>
                <a class="btn btn--ocean" href="<?= e(url('/plan-your-trip')) ?>"><?= icon('route') ?> Start planning</a>
            </div>
            <ol class="step-list">
                <li>
                    <div>
                        <h4>Tell us the shape of it</h4>
                        <p>Dates, travellers, roughly what you want to spend, and the feeling you are after. A package you like is a fine starting point — so is a blank page.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h4>We send a costed plan</h4>
                        <p>Day by day, with real hotel names, what is included, what is not, and the total you will actually pay. Within one working day.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h4>We revise it until it fits</h4>
                        <p>Swap a hotel, add a day, cut the budget, change the route. As many rounds as you need, at no charge.</p>
                    </div>
                </li>
                <li>
                    <div>
                        <h4>You travel, we stay reachable</h4>
                        <p>Deposit, documents, visas where needed — then one number, answered by a person who can change your booking, for the whole time you are away.</p>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</section>

<!-- --------------------------------------------------------------- deals -->
<?php if ($deals): ?>
<section class="section section--dark" id="offers">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.offers.eyebrow')) ?></span>
                <h2><?= e(__('section.offers.title')) ?></h2>
                <p>We discount a trip only when there is a real reason — a shoulder-season rate, a confirmed group with beds left, an airline promotion we can pass on. Every offer carries the date it ends, and it leaves the site when it does.</p>
            </div>
            <a class="btn btn--gold" href="<?= e(url('/offers')) ?>">All offers <?= icon('arrow-right') ?></a>
        </div>

        <div class="grid grid--4">
            <?php foreach ($deals as $deal): ?>
                <?= partial('partials/package-card', ['package' => $deal]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ------------------------------------------------------- experiences -->
<section class="section" id="experiences">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.experiences.eyebrow')) ?></span>
                <h2><?= e(__('section.experiences.title')) ?></h2>
                <p><?= e(__('section.experiences.lead')) ?></p>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/experiences')) ?>">
                <?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?>
            </a>
        </div>

        <div class="grid grid--4">
            <?php foreach ($experiences as $experience): ?>
                <?= partial('partials/experience-card', ['experience' => $experience]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ------------------------------------------------------------- promo -->
<?php if ($promo): ?>
<section class="section section--tight">
    <div class="shell">
        <div class="split">
            <div class="split__media media-frame">
                <?= picture((string) $promo['image'], (string) $promo['title'], '', false, '(max-width: 860px) 100vw, 44vw') ?>
            </div>
            <div>
                <span class="eyebrow"><?= icon('sparkles') ?> Featured</span>
                <h2><?= e((string) $promo['title']) ?></h2>
                <p class="lead mb-md"><?= e((string) $promo['subtitle']) ?></p>
                <?php if (!empty($promo['link_url'])): ?>
                    <a class="btn btn--ocean btn--lg" href="<?= e(url((string) $promo['link_url'])) ?>">
                        <?= e((string) ($promo['link_text'] ?: 'Find out more')) ?> <?= icon('arrow-right') ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ----------------------------------------------------------- services -->
<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">Everything else a trip needs</span>
            <h2>Flights, hotels and the paperwork</h2>
            <p>We are a full travel desk, not only a tour operator. Book one piece of your trip or all of it.</p>
        </div>

        <div class="grid grid--3">
            <a class="info-tile reveal" href="<?= e(url('/flights')) ?>">
                <span class="usp__icon"><?= icon('plane') ?></span>
                <h4 class="mt-sm">Flight tickets</h4>
                <p>Domestic and international fares from Kathmandu, with baggage rules and change fees spelled out before you pay.</p>
                <span class="link-arrow mt-sm">Flight inquiry</span>
            </a>
            <a class="info-tile reveal" data-delay="1" href="<?= e(url('/hotels')) ?>">
                <span class="usp__icon"><?= icon('bed') ?></span>
                <h4 class="mt-sm">Hotels &amp; resorts</h4>
                <p>Contracted rates in Nepal and abroad. We will tell you which room category actually has the view.</p>
                <span class="link-arrow mt-sm">Hotel inquiry</span>
            </a>
            <a class="info-tile reveal" data-delay="2" href="<?= e(url('/visa-services')) ?>">
                <span class="usp__icon"><?= icon('passport') ?></span>
                <h4 class="mt-sm">Visa &amp; documentation</h4>
                <p>File preparation, appointments, and an honest read on your chances before you spend anything.</p>
                <span class="link-arrow mt-sm">Visa services</span>
            </a>
        </div>
    </div>
</section>

<!-- -------------------------------------------------------------- why us -->
<section class="section" id="why-us">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow"><?= e(__('section.why.eyebrow')) ?></span>
                <h2><?= e(__('section.why.title')) ?></h2>
                <p class="lead"><?= e(__('section.why.lead')) ?></p>
                <div class="cluster mt-md">
                    <a class="btn btn--ocean" href="<?= e(url('/about')) ?>"><?= e(__('nav.about')) ?></a>
                    <a class="link-arrow" href="<?= e(url('/contact')) ?>"><?= e(__('nav.contact')) ?></a>
                </div>
            </div>

            <div class="stack">
                <div class="usp reveal">
                    <span class="usp__icon"><?= icon('shield-check') ?></span>
                    <div>
                        <h4>Licensed and registered</h4>
                        <p>Registered with the Department of Tourism and a member of NATTA. Our licence and PAN numbers sit in the footer of every page — check them.</p>
                    </div>
                </div>
                <div class="usp reveal" data-delay="1">
                    <span class="usp__icon"><?= icon('scale') ?></span>
                    <div>
                        <h4>The quoted price is the price</h4>
                        <p>Inclusions and exclusions are listed in full on every package page. Where a cost is genuinely outside our control, we name it and give you the amount.</p>
                    </div>
                </div>
                <div class="usp reveal" data-delay="2">
                    <span class="usp__icon"><?= icon('users') ?></span>
                    <div>
                        <h4>Guides we know by name</h4>
                        <p>Our trekking and cultural departures run with the same guides season after season — licensed, insured and paid properly.</p>
                    </div>
                </div>
                <div class="usp reveal" data-delay="3">
                    <span class="usp__icon"><?= icon('headset') ?></span>
                    <div>
                        <h4>Someone answers at 2am</h4>
                        <p>One number for the whole time you are away, answered by a consultant with the authority to rebook you.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ------------------------------------------------------ testimonials -->
<?php if ($testimonials): ?>
<section class="section section--mist" id="testimonials">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.testimonials.eyebrow')) ?></span>
                <h2><?= e(__('section.testimonials.title')) ?></h2>
                <p><?= e(__('section.testimonials.lead')) ?></p>
            </div>
            <div class="slider__nav">
                <button class="slider__btn" type="button" data-slide-prev="quotes" aria-label="<?= e(__('common.previous')) ?>"><?= icon('chevron-left') ?></button>
                <button class="slider__btn" type="button" data-slide-next="quotes" aria-label="<?= e(__('common.next')) ?>"><?= icon('chevron-right') ?></button>
            </div>
        </div>

        <div class="slider" data-slider="quotes">
            <div class="slider__track">
                <?php foreach ($testimonials as $testimonial): ?>
                    <?= partial('partials/testimonial-card', ['testimonial' => $testimonial]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- --------------------------------------------------------------- blog -->
<?php if ($posts): ?>
<section class="section">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow"><?= e(__('section.blog.eyebrow')) ?></span>
                <h2><?= e(__('section.blog.title')) ?></h2>
                <p><?= e(__('section.blog.lead')) ?></p>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/blog')) ?>">
                <?= e(__('nav.blog')) ?> <?= icon('arrow-right') ?>
            </a>
        </div>

        <div class="grid grid--3">
            <?php foreach ($posts as $post): ?>
                <?= partial('partials/post-card', ['post' => $post]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= partial('partials/cta-band') ?>
<?= partial('partials/newsletter') ?>
