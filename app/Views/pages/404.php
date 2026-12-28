<?php
/** @var string|null $message */
use App\Models\Destination;
use App\Models\Package;
?>
<section class="page-hero page-hero--compact">
    <?= picture('/assets/img/hero/hero-3.jpg', '', 'page-hero__img', true, '100vw') ?>
    <div class="page-hero__scrim" aria-hidden="true"></div>
    <div class="shell page-hero__inner">
        <span class="eyebrow">404</span>
        <h1 class="page-hero__title">This road does not go anywhere</h1>
        <p class="page-hero__lead"><?= e($message ?? 'That page is not here. It may have moved, or the link may have a typo in it.') ?></p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="split split--wide">
            <div>
                <h2>Try one of these instead</h2>
                <ul class="kv">
                    <li><a class="link-arrow" href="<?= e(url('/destinations')) ?>">Browse every destination</a></li>
                    <li><a class="link-arrow" href="<?= e(url('/packages')) ?>">All tour packages</a></li>
                    <li><a class="link-arrow" href="<?= e(url('/plan-your-trip')) ?>">Build your own trip</a></li>
                    <li><a class="link-arrow" href="<?= e(url('/blog')) ?>">Travel guides and advice</a></li>
                    <li><a class="link-arrow" href="<?= e(url('/contact')) ?>">Talk to a consultant</a></li>
                </ul>

                <form class="searchbox__row mt-3" action="<?= e(url('/search')) ?>" method="get" role="search">
                    <label class="visually-hidden" for="notFoundSearch">Search the site</label>
                    <input class="input" type="search" id="notFoundSearch" name="q" placeholder="Search destinations, trips and guides">
                    <button class="btn btn--primary" type="submit"><?= icon('search') ?> Search</button>
                </form>
            </div>

            <div>
                <h2>Popular right now</h2>
                <div class="grid grid--1">
                    <?php foreach (Package::featured(2) as $package): ?>
                        <?= partial('partials/package-card', ['package' => $package]) ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
