<?php

use App\Core\Lang;
use App\Core\Money;

$links = [
    ['/',               __('nav.home'),         ''],
    ['/destinations',   __('nav.destinations'), '20 places'],
    ['/packages',       __('nav.packages'),     '25 trips'],
    ['/experiences',    __('nav.experiences'),  ''],
    ['/offers',         __('nav.offers'),       'Deals'],
    ['/flights',        __('nav.flights'),      ''],
    ['/hotels',         __('nav.hotels'),       ''],
    ['/visa-services',  __('nav.visa'),         ''],
    ['/blog',           __('nav.blog'),         ''],
    ['/about',          __('nav.about'),        ''],
    ['/contact',        __('nav.contact'),      ''],
];
?>
<div class="mobile-nav" id="mobileNav" role="dialog" aria-modal="true" aria-label="<?= e(__('nav.menu')) ?>">
    <div class="mobile-nav__top">
        <span class="logo">
            <span class="logo__mark">
                <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M4 23.5L13 9l5 8 3-4.5 7 11z" fill="#E5AD4A"/>
                    <path d="M4 23.5L13 9l5 8z" fill="#fff" fill-opacity=".9"/>
                    <circle cx="23" cy="8" r="2.6" fill="#fff" fill-opacity=".85"/>
                </svg>
            </span>
            <span>
                <span class="logo__text">Mega Plus</span>
                <span class="logo__tag">Tours &amp; Travels</span>
            </span>
        </span>
        <button class="mobile-nav__close" type="button" data-nav-close aria-label="<?= e(__('nav.close')) ?>">
            <?= icon('close') ?>
        </button>
    </div>

    <div class="mobile-nav__body">
        <nav aria-label="Mobile">
            <?php foreach ($links as [$href, $label, $note]): ?>
                <a class="mnav-link" href="<?= e(url($href)) ?>">
                    <span><?= e($label) ?></span>
                    <?php if ($note !== ''): ?><small><?= e($note) ?></small><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mobile-nav__cta">
            <a class="btn btn--gold btn--block" href="<?= e(url('/plan-your-trip')) ?>"><?= e(__('nav.plan')) ?></a>
            <a class="btn btn--whatsapp btn--block" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
            </a>
            <a class="btn btn--light btn--block" href="<?= e(url('/wishlist')) ?>">
                <?= icon('heart') ?> <?= e(__('nav.wishlist')) ?>
            </a>
        </div>

        <div class="mobile-nav__switches">
            <?php foreach (Lang::options() as $code => $option): ?>
                <a href="<?= e(url($option['url'])) ?>" class="<?= $option['active'] ? 'is-active' : '' ?>"><?= e($option['native']) ?></a>
            <?php endforeach; ?>
            <?php foreach (Money::options() as $code => $option): ?>
                <a href="<?= e(url($option['url'])) ?>" data-currency="<?= e($code) ?>" class="<?= $option['active'] ? 'is-active' : '' ?>"><?= e($code) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="mobile-nav__meta">
            <p>
                <a href="<?= e(tel_link()) ?>"><?= e((string) config('company.phone')) ?></a><br>
                <a href="mailto:<?= e((string) config('company.email')) ?>"><?= e((string) config('company.email')) ?></a><br>
                <?= e((string) config('company.address')) ?>, <?= e((string) config('company.city')) ?>
            </p>
            <p class="small"><a href="<?= e(url('/track-inquiry')) ?>"><?= e(__('nav.track')) ?> &rarr;</a></p>
        </div>
    </div>
</div>
