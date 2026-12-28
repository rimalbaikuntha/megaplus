<?php
/** @var array $post */
use App\Models\Post;

$p = $post;
$url = url('/blog/' . $p['slug']);
?>
<article class="card post-card">
    <div class="card__media">
        <a href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
            <?= picture((string) $p['image'], (string) $p['title'], '', false, '(max-width: 620px) 92vw, (max-width: 1040px) 46vw, 31vw') ?>
        </a>
    </div>
    <div class="card__body">
        <span class="post-card__cat"><?= e(Post::categoryLabel((string) $p['category'])) ?></span>
        <h3 class="card__title"><a href="<?= e($url) ?>"><?= e((string) $p['title']) ?></a></h3>
        <p class="card__text"><?= e(excerpt((string) $p['excerpt'], 120)) ?></p>
        <div class="card__foot">
            <span class="post-card__meta">
                <?= e(nice_date((string) $p['published_at'])) ?> &middot; <?= (int) $p['read_minutes'] ?> min read
            </span>
            <a class="link-arrow" href="<?= e($url) ?>"><?= e(__('common.read_more')) ?></a>
        </div>
    </div>
</article>
