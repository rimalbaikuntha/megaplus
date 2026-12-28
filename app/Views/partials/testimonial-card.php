<?php
/** @var array $testimonial */
use App\Models\Testimonial;

$t = $testimonial;
$tone = Testimonial::avatarTone((string) $t['name']);
?>
<figure class="quote-card">
    <?= stars((float) $t['rating']) ?>
    <?php if (!empty($t['title'])): ?>
        <h3 class="quote-card__title"><?= e((string) $t['title']) ?></h3>
    <?php endif; ?>
    <blockquote class="quote-card__text" style="border:0;padding:0;margin:0;font-family:inherit;font-size:inherit;font-style:normal;color:inherit">
        <?= e((string) $t['content']) ?>
    </blockquote>
    <figcaption class="quote-card__who">
        <?php if (!empty($t['avatar'])): ?>
            <img class="avatar" src="<?= e(url((string) $t['avatar'])) ?>" alt="" width="44" height="44" loading="lazy">
        <?php else: ?>
            <span class="avatar avatar--<?= (int) $tone ?>" aria-hidden="true"><?= e(Testimonial::initials((string) $t['name'])) ?></span>
        <?php endif; ?>
        <span>
            <span class="quote-card__name"><?= e((string) $t['name']) ?></span>
            <span class="quote-card__from"><?= e((string) $t['location']) ?><?= !empty($t['travel_date']) ? ' · ' . e((string) $t['travel_date']) : '' ?></span>
            <?php if (!empty($t['trip'])): ?>
                <span class="quote-card__trip"><?= e((string) $t['trip']) ?></span>
            <?php endif; ?>
        </span>
    </figcaption>
</figure>
