<?php
/** @var array $deals */
?>
<section class="page-hero">
    <?= picture('/assets/img/hero/hero-3.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.offers.eyebrow')) ?></span>
        <h1 class="page-hero__title">Current offers</h1>
        <p class="page-hero__sub">
            Every discount here has a reason behind it and a date on it. When the date passes, the offer leaves this page
            automatically — we do not run a permanent sale.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <?php if (!$deals): ?>
            <div class="empty">
                <?= icon('tag') ?>
                <h3>No live offers this week</h3>
                <p>That is not a sales tactic — there is genuinely nothing discounted right now. Shoulder-season rates
                   usually appear in late spring and again in November. Join the newsletter and we will tell you when they do.</p>
                <a class="btn btn--ocean mt-md" href="<?= e(url('/packages')) ?>">Browse all packages</a>
            </div>
        <?php else: ?>
            <div class="panel panel--mist mb-lg">
                <h2 class="panel__title"><?= icon('info') ?> How our pricing works</h2>
                <p class="mb-0">
                    We discount a trip for one of three reasons: a hotel or operator has given us a shoulder-season rate
                    we can pass on, a confirmed group departure still has beds to fill, or an airline has released a
                    promotional fare on that route. Each card below says which, and when the price goes back up. There is
                    no inflated &ldquo;was&rdquo; price — the struck-through figure is what the same trip costs outside
                    the offer window.
                </p>
            </div>

            <div class="grid grid--auto">
                <?php foreach ($deals as $i => $deal): ?>
                    <?= partial('partials/package-card', ['package' => $deal, 'eager' => $i < 3]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= partial('partials/newsletter') ?>
