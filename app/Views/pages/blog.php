<?php
/**
 * @var array  $posts
 * @var int    $total
 * @var int    $page
 * @var int    $pages
 * @var string $category
 * @var string $query
 * @var array  $categories
 * @var array  $counts
 * @var array  $popular
 * @var array  $baseQuery
 */
use App\Models\Post;
?>
<section class="page-hero">
    <?= picture('/assets/img/blog/schengen-visa.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.blog.eyebrow')) ?></span>
        <h1 class="page-hero__title">
            <?= e($category !== '' ? Post::categoryLabel($category) : 'Travel guides, written by the people who book the trips') ?>
        </h1>
        <p class="page-hero__sub">
            No affiliate padding and no listicles. Destination guides, visa explainers, honest budgets and seasonal
            advice from consultants who handle these bookings every week.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <?php if ($query !== ''): ?>
                    <p class="toolbar__count mb-md">
                        <b><?= (int) $total ?></b> <?= $total === 1 ? 'article matches' : 'articles match' ?>
                        &ldquo;<?= e($query) ?>&rdquo;
                        &middot; <a href="<?= e(url('/blog')) ?>">clear</a>
                    </p>
                <?php endif; ?>

                <?php if (!$posts): ?>
                    <div class="empty">
                        <?= icon('file-text') ?>
                        <h3>Nothing here yet</h3>
                        <p>No article matches that. Try another term, or ask us the question directly — we answer
                           travel questions whether or not you book with us.</p>
                        <a class="btn btn--ocean mt-md" href="<?= e(url('/contact')) ?>">Ask a consultant</a>
                    </div>
                <?php else: ?>
                    <div class="grid grid--2">
                        <?php foreach ($posts as $post): ?>
                            <?= partial('partials/post-card', ['post' => $post]) ?>
                        <?php endforeach; ?>
                    </div>

                    <?= partial('partials/pagination', [
                        'page'    => $page,
                        'pages'   => $pages,
                        'baseUrl' => '/blog',
                        'query'   => $baseQuery,
                    ]) ?>
                <?php endif; ?>
            </div>

            <aside class="pkg-sticky">
                <div class="panel">
                    <h3 class="panel__title"><?= icon('search') ?> Search the blog</h3>
                    <form action="<?= e(url('/blog')) ?>" method="get" class="field">
                        <label class="visually-hidden" for="blogSearch">Search articles</label>
                        <input class="input" type="search" id="blogSearch" name="q" value="<?= e($query) ?>"
                               placeholder="Visa, Everest, budget…">
                        <button class="btn btn--ocean btn--block mt-sm" type="submit">Search</button>
                    </form>
                </div>

                <div class="panel">
                    <h3 class="panel__title"><?= icon('list') ?> Topics</h3>
                    <ul class="link-list">
                        <li>
                            <a class="<?= $category === '' ? 'is-active' : '' ?>" href="<?= e(url('/blog')) ?>">
                                All articles <span><?= (int) array_sum($counts) ?></span>
                            </a>
                        </li>
                        <?php foreach ($categories as $key => $label): ?>
                            <?php if (empty($counts[$key])) { continue; } ?>
                            <li>
                                <a class="<?= $category === $key ? 'is-active' : '' ?>" href="<?= e(url('/blog?category=' . $key)) ?>">
                                    <?= e($label) ?> <span><?= (int) $counts[$key] ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if ($popular): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('star') ?> Latest</h3>
                        <ul class="link-list">
                            <?php foreach ($popular as $item): ?>
                                <li>
                                    <a href="<?= e(url('/blog/' . $item['slug'])) ?>">
                                        <?= e(excerpt((string) $item['title'], 62)) ?> <?= icon('chevron-right') ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('mail') ?> One email a month</h3>
                    <p>Seasonal advice, visa rule changes and genuine offers. Nothing else, and one click to leave.</p>
                    <a class="btn btn--gold btn--block" href="#newsletter"><?= e(__('newsletter.submit')) ?></a>
                </div>
            </aside>
        </div>
    </div>
</section>

<div id="newsletter"><?= partial('partials/newsletter') ?></div>
