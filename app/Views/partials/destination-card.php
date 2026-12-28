<?php
/**
 * @var array $destination
 * @var string|null $variant  'tall' | 'wide' | null
 * @var bool|null $eager
 */
use App\Models\Destination;

$d = $destination;
$priceFrom = (float) ($d['price_from'] ?? 0);
$variant = $variant ?? '';
$classes = 'dest-card' . ($variant ? ' dest-card--' . $variant : '');
?>
<a class="<?= e($classes) ?>" href="<?= e(url('/destinations/' . $d['slug'])) ?>">
    <?= picture(
        (string) $d['image'],
        $d['name'] . ', ' . $d['country'],
        '',
        (bool) ($eager ?? false),
        '(max-width: 620px) 92vw, (max-width: 1040px) 46vw, 24vw'
    ) ?>

    <?php if ($priceFrom > 0): ?>
        <span class="dest-card__price">
            <small><?= e(__('common.from')) ?></small>
            <span data-npr="<?= e(price_attr($priceFrom)) ?>"><?= e(money($priceFrom)) ?></span>
        </span>
    <?php endif; ?>

    <div class="dest-card__body">
        <span class="dest-card__country">
            <?= icon('map-pin') ?><?= e((string) $d['country']) ?>
        </span>
        <h3 class="dest-card__name"><?= e((string) $d['name']) ?></h3>
        <p class="dest-card__text"><?= e(excerpt((string) $d['summary'], 110)) ?></p>

        <div class="dest-card__reveal">
            <div>
                <div class="dest-card__meta">
                    <?php if (!empty($d['duration_days'])): ?>
                        <span><?= icon('clock') ?> <b><?= (int) $d['duration_days'] ?></b> <?= e(__('common.days')) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($d['best_time'])): ?>
                        <span><?= icon('sun') ?> <b><?= e((string) $d['best_time']) ?></b></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</a>
