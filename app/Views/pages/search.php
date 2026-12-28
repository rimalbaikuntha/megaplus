<?php
/**
 * @var string $query
 * @var array  $packages
 * @var array  $destinations
 * @var array  $posts
 * @var int    $count
 */
use App\Models\Destination;
use App\Models\Post;
?>
<div class="page-head">
    <div class="shell">
        <?= partial('partials/breadcrumbs') ?>
        <h1><?= $query !== '' ? 'Results for &ldquo;' . e($query) . '&rdquo;' : 'Search' ?></h1>
        <?php if ($query !== ''): ?>
            <p class="lead"><?= (int) $count ?> <?= $count === 1 ? 'result' : 'results' ?> across trips, destinations and guides.</p>
        <?php endif; ?>

        <form class="field field--icon mt-md" action="<?= e(url('/search')) ?>" method="get" role="search" style="max-width:520px">
            <label class="visually-hidden" for="siteSearch">Search</label>
            <?= icon('search') ?>
            <input class="input" type="search" id="siteSearch" name="q" value="<?= e($query) ?>"
                   placeholder="Everest, honeymoon, Schengen visa, Bali…" autofocus>
        </form>
    </div>
</div>

<section class="section">
    <div class="shell">
        <?php if ($query === ''): ?>
            <div class="empty">
                <?= icon('search') ?>
                <h3>What are you looking for?</h3>
                <p>Search a destination, a kind of trip, or a question you have — the blog covers visas, budgets
                   and seasons in some detail.</p>
            </div>

        <?php elseif ($count === 0): ?>
            <div class="empty">
                <?= icon('search') ?>
                <h3>Nothing matched &ldquo;<?= e($query) ?>&rdquo;</h3>
                <p>We may still arrange it — the catalogue is a fraction of what we book. Ask a consultant directly
                   and you will get a real answer rather than a search result.</p>
                <div class="cluster mt-md" style="justify-content:center">
                    <a class="btn btn--ocean" href="<?= e(url('/contact')) ?>">Ask a consultant</a>
                    <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>">Browse everything</a>
                </div>
            </div>

        <?php else: ?>
            <?php if ($destinations): ?>
                <div class="section-head">
                    <span class="eyebrow">Destinations</span>
                    <h2><?= count($destinations) ?> <?= count($destinations) === 1 ? 'destination' : 'destinations' ?></h2>
                </div>
                <div class="grid grid--4 mb-lg">
                    <?php foreach ($destinations as $destination): ?>
                        <?= partial('partials/destination-card', ['destination' => $destination]) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($packages): ?>
                <div class="section-head">
                    <span class="eyebrow">Trips</span>
                    <h2><?= count($packages) ?> <?= count($packages) === 1 ? 'package' : 'packages' ?></h2>
                </div>
                <div class="grid grid--3 mb-lg">
                    <?php foreach ($packages as $package): ?>
                        <?= partial('partials/package-card', ['package' => $package]) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($posts): ?>
                <div class="section-head">
                    <span class="eyebrow">Guides</span>
                    <h2><?= count($posts) ?> <?= count($posts) === 1 ? 'article' : 'articles' ?></h2>
                </div>
                <div class="grid grid--3">
                    <?php foreach ($posts as $post): ?>
                        <?= partial('partials/post-card', ['post' => $post]) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
