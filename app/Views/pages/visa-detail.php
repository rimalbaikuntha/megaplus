<?php
/**
 * @var array  $service
 * @var string $slug
 * @var array  $others
 */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/visa.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon((string) $service['icon']) ?> Visa &amp; travel assistance</span>
        <h1 class="page-hero__title"><?= e((string) $service['title']) ?></h1>
        <p class="page-hero__sub"><?= e((string) $service['lead']) ?></p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div class="prose"><?= $service['body'] ?></div>

            <aside class="pkg-sticky">
                <?php if (!empty($service['points'])): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('check-circle') ?> In short</h3>
                        <ul class="ticklist">
                            <?php foreach ((array) $service['points'] as $point): ?>
                                <li><?= e((string) $point) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('headset') ?> Talk it through</h3>
                    <p>The first consultation is free and carries no obligation. In person in Kathmandu, by phone, or over WhatsApp video.</p>
                    <a class="btn btn--gold btn--block" href="<?= e(url('/visa-services#inquiry')) ?>"><?= icon('mail') ?> Request an assessment</a>
                    <a class="btn btn--ghost btn--block mt-sm" href="<?= e(tel_link()) ?>"><?= icon('phone') ?> <?= e(config('company.phone')) ?></a>
                </div>

                <?php if ($others): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('list') ?> Other services</h3>
                        <ul class="link-list">
                            <?php foreach ($others as $otherSlug => $other): ?>
                                <li>
                                    <a href="<?= e(url('/visa-services/' . $otherSlug)) ?>">
                                        <?= e((string) $other['title']) ?> <?= icon('chevron-right') ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?= partial('partials/cta-band', [
    'ctaTitle' => 'Start with the assessment',
    'ctaLead'  => 'Tell us the country and your situation. We will tell you honestly how the application reads before you spend anything on it.',
]) ?>
