<?php
/**
 * @var array $package
 * @var bool|null $eager
 */
use App\Models\Package;

$p = $package;
$url = url('/packages/' . $p['slug']);
$price = Package::effectivePrice($p);
$hasDeal = Package::hasLiveDiscount($p);
$rating = (float) ($p['rating'] ?? 0);
?>
<article class="card pkg-card">
    <div class="card__media">
        <a href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
            <?= picture(
                (string) $p['image'],
                (string) $p['title'],
                '',
                (bool) ($eager ?? false),
                '(max-width: 620px) 92vw, (max-width: 1040px) 46vw, 31vw'
            ) ?>
        </a>

        <div class="card__badges">
            <?php if ($hasDeal): ?>
                <span class="badge badge--deal"><?= e((int) $p['discount_percent']) ?>% off</span>
            <?php endif; ?>
            <?php if (!empty($p['featured'])): ?>
                <span class="badge badge--gold"><?= e(__('common.featured')) ?></span>
            <?php elseif (!empty($p['trending'])): ?>
                <span class="badge badge--ocean"><?= e(__('common.trending')) ?></span>
            <?php endif; ?>
        </div>

        <button class="wish-btn" type="button"
                data-wish="pkg-<?= e((string) $p['id']) ?>"
                data-wish-title="<?= attr($p['title']) ?>"
                data-wish-url="<?= attr($url) ?>"
                data-wish-image="<?= attr(url((string) $p['image'])) ?>"
                data-wish-price="<?= attr(price_attr($price)) ?>"
                data-wish-meta="<?= attr(((int) $p['duration_days']) . ' days · ' . $p['location_label']) ?>"
                aria-pressed="false" aria-label="Save to wishlist">
            <?= icon('heart') ?>
        </button>
    </div>

    <div class="card__body">
        <span class="pkg-card__loc"><?= icon('map-pin') ?><?= e((string) $p['location_label']) ?></span>

        <h3 class="card__title"><a href="<?= e($url) ?>"><?= e((string) $p['title']) ?></a></h3>

        <p class="card__text"><?= e(excerpt((string) $p['summary'], 108)) ?></p>

        <div class="pkg-card__meta">
            <span><?= icon('clock') ?><?= (int) $p['duration_days'] ?>D / <?= (int) $p['duration_nights'] ?>N</span>
            <?php if (!empty($p['difficulty'])): ?>
                <span><?= icon('compass') ?><?= e(Package::DIFFICULTIES[$p['difficulty']] ?? ucfirst((string) $p['difficulty'])) ?></span>
            <?php endif; ?>
            <?php if ($rating > 0): ?>
                <span class="rating-line"><?= stars($rating) ?> <b><?= e(number_format($rating, 1)) ?></b> (<?= (int) $p['reviews_count'] ?>)</span>
            <?php endif; ?>
        </div>

        <div class="card__foot">
            <div class="price">
                <span class="price__from"><?= e(__('common.from')) ?></span>
                <span class="price__now" data-npr="<?= e(price_attr($price)) ?>"><?= e(money($price)) ?></span>
                <?php if ($hasDeal): ?>
                    <span class="price__was" data-npr="<?= e(price_attr((float) $p['price'])) ?>"><?= e(money((float) $p['price'])) ?></span>
                <?php endif; ?>
                <span class="price__unit"><?= e(__('common.per_person')) ?></span>
            </div>
            <a class="btn btn--ghost btn--sm" href="<?= e($url) ?>"><?= e(__('common.view_details')) ?></a>
        </div>
    </div>
</article>
