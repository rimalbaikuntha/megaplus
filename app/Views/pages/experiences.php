<?php
/** @var array $experiences */
?>
<section class="page-hero">
    <?= picture('/assets/img/experiences/mountain-adventures.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.experiences.eyebrow')) ?></span>
        <h1 class="page-hero__title">Start with the feeling, not the map</h1>
        <p class="page-hero__sub">
            Most people do not begin with a country. They begin with wanting height, or quiet, or warm water, or
            something to walk off. Pick the kind of travel that sounds right and we will find the place for it.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="grid grid--3">
            <?php foreach ($experiences as $experience): ?>
                <?= partial('partials/experience-card', ['experience' => $experience]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow">Mixing them</span>
                <h2>Most good trips are two of these at once</h2>
                <p class="lead">A week in Nepal that is three days of trekking and three days of temples. A Kerala
                    honeymoon that is backwaters, then a beach. Dubai for the city, then two nights in the desert.
                    Tell us which two, and roughly how long, and we will balance them properly — the usual mistake
                    is cramming three when two would have been better.</p>
                <div class="cluster mt-md">
                    <a class="btn btn--ocean" href="<?= e(url('/plan-your-trip')) ?>"><?= icon('route') ?> Build your own trip</a>
                    <a class="link-arrow" href="<?= e(url('/packages')) ?>">Browse ready-made trips</a>
                </div>
            </div>
            <div class="split__media media-frame">
                <?= picture('/assets/img/experiences/cultural.jpg', 'Cultural travel in Nepal', '', false, '(max-width: 860px) 100vw, 44vw') ?>
            </div>
        </div>
    </div>
</section>

<?= partial('partials/cta-band') ?>
