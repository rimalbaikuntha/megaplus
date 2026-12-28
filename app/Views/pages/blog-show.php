<?php
/**
 * @var array $post
 * @var array $related
 * @var array $latest
 * @var int   $minutes
 */
use App\Models\Post;

$p    = $post;
$tags = (array) $p['tags'];
?>
<section class="page-hero">
    <?= picture((string) ($p['image'] ?: '/assets/img/blog/schengen-visa.jpg'), (string) $p['title'], '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(Post::categoryLabel((string) $p['category'])) ?></span>
        <h1 class="page-hero__title"><?= e((string) $p['title']) ?></h1>
        <p class="page-hero__sub"><?= e((string) $p['excerpt']) ?></p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <article>
                <div class="article-meta">
                    <span><?= icon('user') ?> <b><?= e((string) ($p['author'] ?: config('app.name'))) ?></b></span>
                    <span><?= icon('calendar') ?> <?= e(nice_date((string) ($p['published_at'] ?: $p['created_at']))) ?></span>
                    <span><?= icon('clock') ?> <?= (int) $minutes ?> min read</span>
                    <button class="btn btn--ghost btn--sm" type="button"
                            data-share="<?= attr(absolute_url('/blog/' . $p['slug'])) ?>"
                            data-share-title="<?= attr($p['title']) ?>">
                        <?= icon('share') ?> <?= e(__('common.share')) ?>
                    </button>
                </div>

                <div class="prose"><?= $p['content'] ?></div>

                <?php if ($tags): ?>
                    <div class="chip-row mt-lg">
                        <?php foreach ($tags as $tag): ?>
                            <a class="chip" href="<?= e(url('/blog?q=' . urlencode((string) $tag))) ?>"><?= e((string) $tag) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <p class="notice mt-lg">
                    <?= icon('info') ?>
                    <span>Rules, fees and timings change. This article reflects what we knew when it was last
                    reviewed — confirm anything time-sensitive with the relevant embassy, airline or authority, or
                    call us and we will check it for you.</span>
                </p>
            </article>

            <aside class="pkg-sticky">
                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('headset') ?> Question about this?</h3>
                    <p>We answer travel questions whether or not you book with us. It costs nothing to ask.</p>
                    <a class="btn btn--gold btn--block" href="<?= e(url('/contact')) ?>"><?= icon('mail') ?> Ask a consultant</a>
                    <a class="btn btn--ghost btn--block mt-sm" href="<?= e(whatsapp_link('Hi, I have a question about your article: ' . $p['title'])) ?>" target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
                    </a>
                </div>

                <?php if ($latest): ?>
                    <div class="panel">
                        <h3 class="panel__title"><?= icon('file-text') ?> More from the blog</h3>
                        <ul class="link-list">
                            <?php foreach ($latest as $item): ?>
                                <?php if ((int) $item['id'] === (int) $p['id']) { continue; } ?>
                                <li>
                                    <a href="<?= e(url('/blog/' . $item['slug'])) ?>">
                                        <?= e(excerpt((string) $item['title'], 62)) ?> <?= icon('chevron-right') ?>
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

<?php if ($related): ?>
<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">Related reading</span>
                <h2>More on <?= e(strtolower(Post::categoryLabel((string) $p['category']))) ?></h2>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/blog')) ?>"><?= e(__('nav.blog')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--3">
            <?php foreach ($related as $item): ?>
                <?= partial('partials/post-card', ['post' => $item]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= partial('partials/newsletter') ?>
