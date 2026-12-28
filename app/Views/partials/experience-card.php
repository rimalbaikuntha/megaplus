<?php
/** @var array $experience */
$x = $experience;
?>
<a class="exp-card" href="<?= e(url('/experiences/' . $x['slug'])) ?>">
    <?= picture((string) $x['image'], (string) $x['title'], '', false, '(max-width: 620px) 92vw, (max-width: 1040px) 46vw, 31vw') ?>
    <span class="exp-card__icon"><?= icon((string) ($x['icon'] ?: 'compass')) ?></span>
    <h3 class="exp-card__title"><?= e((string) $x['title']) ?></h3>
    <p class="exp-card__text"><?= e(excerpt((string) $x['summary'], 100)) ?></p>
</a>
