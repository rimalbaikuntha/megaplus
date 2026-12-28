<?php

use App\Core\Lang;
use App\Core\Money;
use App\Models\Destination;
use App\Models\Package;

$headerMode = ($headerFloat ?? false) ? 'float' : 'solid';

$regionLinks = [
    'nepal'     => ['Nepal', 'Himalaya, jungle and heritage'],
    'india'     => ['India', 'Golden Triangle, Kerala, Goa'],
    'thailand'  => ['Thailand', 'Bangkok, Phuket, Krabi'],
    'dubai'     => ['Dubai & UAE', 'City, desert and luxury'],
    'malaysia'  => ['Malaysia', 'Kuala Lumpur and Langkawi'],
    'singapore' => ['Singapore', 'Family holidays and theme parks'],
    'maldives'  => ['Maldives', 'Water villas and honeymoons'],
    'europe'    => ['Europe', 'Switzerland, Italy, France, Greece'],
];
?>
<header class="site-header" data-mode="<?= e($headerMode) ?>">
    <div class="shell site-header__bar">

        <a class="logo" href="<?= e(url('/')) ?>" aria-label="<?= e((string) config('app.name')) ?> — home">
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
        </a>

        <nav class="nav" aria-label="Main">
            <div class="nav__item">
                <a class="nav__link <?= is_active('/destinations') ? 'is-active' : '' ?>" href="<?= e(url('/destinations')) ?>">
                    <?= e(__('nav.destinations')) ?> <?= icon('chevron-down', 'nav__caret') ?>
                </a>
                <div class="nav__panel nav__panel--wide">
                    <?php foreach ($regionLinks as $slug => [$label, $blurb]): ?>
                        <a class="nav__panel-link" href="<?= e(url('/destinations?region=' . $slug)) ?>">
                            <strong><?= e($label) ?></strong>
                            <span><?= e($blurb) ?></span>
                        </a>
                    <?php endforeach; ?>
                    <a class="nav__panel-link" href="<?= e(url('/destinations')) ?>">
                        <strong>All destinations</strong>
                        <span>Browse the full catalogue</span>
                    </a>
                </div>
            </div>

            <div class="nav__item">
                <a class="nav__link <?= is_active('/packages') ? 'is-active' : '' ?>" href="<?= e(url('/packages')) ?>">
                    <?= e(__('nav.packages')) ?> <?= icon('chevron-down', 'nav__caret') ?>
                </a>
                <div class="nav__panel nav__panel--wide">
                    <?php foreach (Package::CATEGORIES as $key => $meta): ?>
                        <a class="nav__panel-link" href="<?= e(url('/packages?category=' . $key)) ?>">
                            <strong><?= e($meta['label']) ?></strong>
                            <span><?= e($meta['blurb']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="nav__item">
                <a class="nav__link <?= is_active('/experiences') ? 'is-active' : '' ?>" href="<?= e(url('/experiences')) ?>">
                    <?= e(__('nav.experiences')) ?>
                </a>
            </div>

            <div class="nav__item">
                <span class="nav__link" role="button" tabindex="0" aria-haspopup="true">
                    <?= e(__('nav.services')) ?> <?= icon('chevron-down', 'nav__caret') ?>
                </span>
                <div class="nav__panel">
                    <a class="nav__panel-link" href="<?= e(url('/flights')) ?>">
                        <strong><?= e(__('nav.flights')) ?></strong><span>Fare search and ticketing inquiries</span>
                    </a>
                    <a class="nav__panel-link" href="<?= e(url('/hotels')) ?>">
                        <strong><?= e(__('nav.hotels')) ?></strong><span>Hotels and resorts worldwide</span>
                    </a>
                    <a class="nav__panel-link" href="<?= e(url('/visa-services')) ?>">
                        <strong><?= e(__('nav.visa')) ?></strong><span>Visa files, insurance and documents</span>
                    </a>
                    <a class="nav__panel-link" href="<?= e(url('/plan-your-trip')) ?>">
                        <strong>Build your own trip</strong><span>Tell us what you want and we will price it</span>
                    </a>
                    <a class="nav__panel-link" href="<?= e(url('/track-inquiry')) ?>">
                        <strong><?= e(__('nav.track')) ?></strong><span>Check progress with your reference</span>
                    </a>
                </div>
            </div>

            <div class="nav__item">
                <a class="nav__link <?= is_active('/blog') ? 'is-active' : '' ?>" href="<?= e(url('/blog')) ?>"><?= e(__('nav.blog')) ?></a>
            </div>
            <div class="nav__item">
                <a class="nav__link <?= is_active('/about') ? 'is-active' : '' ?>" href="<?= e(url('/about')) ?>"><?= e(__('nav.about')) ?></a>
            </div>
        </nav>

        <div class="header-utils">

            <div class="util util--currency" data-util>
                <button class="util-btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= e(__('currency.label')) ?>">
                    <?= icon('currency') ?><span data-currency-label><?= e(Money::active()) ?></span>
                </button>
                <div class="util__menu" role="menu">
                    <?php foreach (Money::options() as $code => $option): ?>
                        <a href="<?= e(url($option['url'])) ?>" data-currency="<?= e($code) ?>"
                           class="<?= $option['active'] ? 'is-active' : '' ?>" role="menuitem">
                            <span><?= e($option['label']) ?></span>
                            <span class="muted"><?= e($option['symbol']) ?> <?= e($code) ?></span>
                        </a>
                    <?php endforeach; ?>
                    <p class="util__note"><?= e(__('currency.note')) ?></p>
                </div>
            </div>

            <div class="util util--lang" data-util>
                <button class="util-btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= e(__('lang.label')) ?>">
                    <?= icon('languages') ?><span><?= e(strtoupper(Lang::locale())) ?></span>
                </button>
                <div class="util__menu" role="menu">
                    <?php foreach (Lang::options() as $code => $option): ?>
                        <a href="<?= e(url($option['url'])) ?>" class="<?= $option['active'] ? 'is-active' : '' ?>" role="menuitem">
                            <span><?= e($option['native']) ?></span>
                            <span class="muted"><?= e(strtoupper($code)) ?></span>
                        </a>
                    <?php endforeach; ?>
                    <p class="util__note">Site navigation is translated. Itineraries and guides are published in English.</p>
                </div>
            </div>

            <a class="util-btn" href="<?= e(url('/wishlist')) ?>" aria-label="<?= e(__('nav.wishlist')) ?>" style="position:relative">
                <?= icon('heart') ?>
                <span class="wish-count" data-wish-count data-count="0"></span>
            </a>

            <a class="btn btn--gold btn--sm" href="<?= e(url('/plan-your-trip')) ?>"><?= e(__('nav.plan')) ?></a>

            <button class="burger" type="button" data-nav-open aria-expanded="false" aria-controls="mobileNav" aria-label="<?= e(__('nav.menu')) ?>">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
