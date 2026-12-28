<?php
/**
 * @var array $experience
 * @var array $destinations
 * @var array $packages
 * @var array $others
 */
$x          = $experience;
$highlights = (array) $x['highlights'];
?>
<section class="page-hero">
    <?= picture((string) $x['image'], (string) $x['title'], '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.experiences.eyebrow')) ?></span>
        <h1 class="page-hero__title"><?= e((string) $x['title']) ?></h1>
        <p class="page-hero__sub"><?= e((string) ($x['subtitle'] ?: $x['summary'])) ?></p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <div class="prose"><?= $x['description'] ?></div>
            </div>

            <aside class="pkg-sticky">
                <?php if ($highlights): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('sparkles') ?> What this usually includes</h3>
                        <ul class="ticklist">
                            <?php foreach ($highlights as $highlight): ?>
                                <li><?= e((string) $highlight) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="panel panel--navy">
                    <h3 class="panel__title">Want this, somewhere specific?</h3>
                    <p>Tell us the dates and who is travelling. We will come back with two or three options at different price points.</p>
                    <a class="btn btn--gold btn--block" href="#inquiry"><?= icon('mail') ?> Ask a consultant</a>
                    <a class="btn btn--whatsapp btn--block mt-sm"
                       href="<?= e(whatsapp_link('Hi, I am interested in ' . strtolower((string) $x['title']) . '.')) ?>"
                       target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if ($destinations): ?>
<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">Where it works best</span>
                <h2>Destinations for <?= e(strtolower((string) $x['title'])) ?></h2>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/destinations')) ?>"><?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--4">
            <?php foreach ($destinations as $destination): ?>
                <?= partial('partials/destination-card', ['destination' => $destination]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($packages): ?>
<section class="section">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">Ready to go</span>
                <h2>Trips in this style</h2>
                <p>Starting points, all of them customisable.</p>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>"><?= e(__('nav.packages')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--3">
            <?php foreach ($packages as $package): ?>
                <?= partial('partials/package-card', ['package' => $package]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--mist" id="inquiry">
    <div class="shell shell--narrow">
        <div class="panel">
            <?= partial('partials/inquiry-form', [
                'formType'    => 'custom_trip',
                'formId'      => 'experienceInquiry',
                'formTitle'   => 'Plan a ' . strtolower((string) $x['title']) . ' trip',
                'formLead'    => 'Tell us the dates, who is travelling and roughly what you want to spend. A consultant replies within one working day.',
                'submitLabel' => 'Send my request',
            ]) ?>
        </div>
    </div>
</section>

<?php if ($others): ?>
<section class="section">
    <div class="shell">
        <div class="section-head">
            <span class="eyebrow">Other travel styles</span>
            <h2>Not quite it?</h2>
        </div>
        <div class="grid grid--4">
            <?php foreach (array_slice($others, 0, 4) as $other): ?>
                <?= partial('partials/experience-card', ['experience' => $other]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
