<?php
/** Floating travel-consultant dock + WhatsApp button. */
$phone = (string) config('company.phone_alt');
?>
<div class="dock" data-dock>
    <a class="dock__wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"
       aria-label="<?= e(__('whatsapp.label')) ?>"><?= icon('whatsapp') ?></a>

    <button class="dock__main" type="button" data-dock-toggle aria-expanded="false"
            aria-label="<?= e(__('consultant.title')) ?>"><?= icon('headset') ?></button>

    <div class="dock__items">
        <a class="dock__item dock__item--call" href="<?= e(tel_link($phone)) ?>">
            <i><?= icon('phone') ?></i> <span>Call <?= e($phone) ?></span>
        </a>
        <a class="dock__item dock__item--mail" href="mailto:<?= e((string) config('company.email')) ?>">
            <i><?= icon('mail') ?></i> <span>Email the travel desk</span>
        </a>
        <a class="dock__item dock__item--form" href="<?= e(url('/plan-your-trip')) ?>">
            <i><?= icon('route') ?></i> <span>Get a free quotation</span>
        </a>
    </div>
</div>
