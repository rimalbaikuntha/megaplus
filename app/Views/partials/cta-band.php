<?php
/**
 * @var string|null $ctaTitle
 * @var string|null $ctaLead
 * @var string|null $ctaImage
 */
?>
<section class="section">
    <div class="shell">
        <div class="cta-band reveal">
            <?= picture($ctaImage ?? '/assets/img/hero/cta-stars.jpg', '', '', false, '100vw') ?>
            <span class="eyebrow" style="color:var(--gold-400)">Start planning</span>
            <h2><?= e($ctaTitle ?? __('section.cta.title')) ?></h2>
            <p><?= e($ctaLead ?? __('section.cta.lead')) ?></p>
            <div class="cluster">
                <a class="btn btn--gold btn--lg" href="<?= e(url('/plan-your-trip')) ?>">
                    <?= icon('route') ?> Build your own trip
                </a>
                <a class="btn btn--light btn--lg" href="<?= e(url('/contact')) ?>">
                    <?= icon('headset') ?> <?= e(__('hero.cta.expert')) ?>
                </a>
                <a class="btn btn--whatsapp btn--lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                    <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
                </a>
            </div>
        </div>
    </div>
</section>
