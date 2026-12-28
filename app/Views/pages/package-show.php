<?php
/**
 * @var array      $package
 * @var array|null $destination
 * @var float      $price
 * @var array      $related
 * @var array      $testimonials
 */
use App\Models\Package;

$p          = $package;
$itinerary  = (array) $p['itinerary'];
$inclusions = (array) $p['inclusions'];
$exclusions = (array) $p['exclusions'];
$faqs       = (array) $p['faqs'];
$highlights = (array) $p['highlights'];
$gallery    = (array) $p['gallery'];
$hasDeal    = Package::hasLiveDiscount($p);
$rating     = (float) $p['rating'];
$url        = url('/packages/' . $p['slug']);
$waMessage  = 'Hi, I would like details and availability for the "' . $p['title'] . '" package (' . absolute_url('/packages/' . $p['slug']) . ').';
?>
<section class="page-hero">
    <?= picture((string) $p['image'], (string) $p['title'], '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>

        <div class="chip-row mb-md">
            <span class="badge badge--gold"><?= e(Package::categoryLabel((string) $p['category'])) ?></span>
            <?php if ($hasDeal): ?>
                <span class="badge badge--deal"><?= e((int) $p['discount_percent']) ?>% off until <?= e(nice_date((string) $p['valid_until'])) ?></span>
            <?php endif; ?>
        </div>

        <h1 class="page-hero__title"><?= e((string) $p['title']) ?></h1>
        <p class="page-hero__sub"><?= e((string) $p['subtitle']) ?></p>

        <div class="page-hero__meta">
            <div><?= e(__('common.duration')) ?><strong><?= (int) $p['duration_days'] ?>D / <?= (int) $p['duration_nights'] ?>N</strong></div>
            <?php if (!empty($p['location_label'])): ?>
                <div>Where<strong><?= e((string) $p['location_label']) ?></strong></div>
            <?php endif; ?>
            <?php if (!empty($p['difficulty'])): ?>
                <div>Effort<strong><?= e(Package::DIFFICULTIES[$p['difficulty']] ?? ucfirst((string) $p['difficulty'])) ?></strong></div>
            <?php endif; ?>
            <?php if (!empty($p['best_season'])): ?>
                <div><?= e(__('common.best_time')) ?><strong><?= e((string) $p['best_season']) ?></strong></div>
            <?php endif; ?>
            <?php if ($rating > 0): ?>
                <div>Rating<strong><?= e(number_format($rating, 1)) ?> / 5 &middot; <?= (int) $p['reviews_count'] ?> <?= e(__('common.reviews')) ?></strong></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="pkg-layout">

            <!-- ------------------------------------------------- content -->
            <div data-tabs>
                <div class="tabs" role="tablist">
                    <button class="tab is-active" type="button" role="tab" aria-selected="true" data-tab="overview">Overview</button>
                    <button class="tab" type="button" role="tab" aria-selected="false" data-tab="itinerary">Itinerary</button>
                    <button class="tab" type="button" role="tab" aria-selected="false" data-tab="included">What is included</button>
                    <?php if ($gallery): ?>
                        <button class="tab" type="button" role="tab" aria-selected="false" data-tab="gallery">Gallery</button>
                    <?php endif; ?>
                    <?php if ($faqs): ?>
                        <button class="tab" type="button" role="tab" aria-selected="false" data-tab="faqs">Questions</button>
                    <?php endif; ?>
                </div>

                <div data-panel="overview" class="tab-panel is-active">
                    <div class="prose"><?= $p['description'] ?></div>

                    <?php if ($highlights): ?>
                        <div class="panel panel--mist mt-lg">
                            <h3 class="panel__title"><?= icon('sparkles') ?> Trip highlights</h3>
                            <ul class="ticklist">
                                <?php foreach ($highlights as $highlight): ?>
                                    <li><?= e((string) $highlight) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <div data-panel="itinerary" class="tab-panel">
                    <div class="toolbar">
                        <p class="toolbar__count"><b><?= count($itinerary) ?></b> days, planned out</p>
                        <div class="cluster">
                            <button class="btn btn--ghost btn--sm" type="button" data-expand-all="#itinerary">Expand all days</button>
                            <a class="btn btn--ghost btn--sm" href="<?= e(url('/packages/' . $p['slug'] . '/itinerary')) ?>" target="_blank" rel="noopener">
                                <?= icon('download') ?> <?= e(__('common.download')) ?> PDF
                            </a>
                        </div>
                    </div>

                    <ol class="itin" id="itinerary" data-accordion>
                        <?php foreach ($itinerary as $i => $day): ?>
                            <li class="itin__item <?= $i === 0 ? 'is-open' : '' ?>" data-acc-item>
                                <span class="itin__num"><?= e((string) ($day['day'] ?? $i + 1)) ?></span>
                                <button class="itin__head" type="button" data-acc-toggle aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                                    <span>
                                        <span class="itin__day">Day <?= e((string) ($day['day'] ?? $i + 1)) ?></span>
                                        <span class="itin__title"><?= e((string) ($day['title'] ?? '')) ?></span>
                                    </span>
                                    <span class="itin__toggle"><?= icon('chevron-down') ?></span>
                                </button>
                                <div class="itin__body">
                                    <div>
                                        <p><?= e((string) ($day['detail'] ?? '')) ?></p>
                                        <?php if (!empty($day['stay']) || !empty($day['meals'])): ?>
                                            <div class="itin__tags">
                                                <?php if (!empty($day['stay'])): ?>
                                                    <span class="itin__tag"><?= icon('bed') ?> <?= e((string) $day['stay']) ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($day['meals'])): ?>
                                                    <span class="itin__tag"><?= icon('utensils') ?> <?= e((string) $day['meals']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>

                <div data-panel="included" class="tab-panel">
                    <div class="grid grid--2">
                        <div class="panel">
                            <h3 class="panel__title"><?= icon('check-circle') ?> Included in the price</h3>
                            <ul class="ticklist">
                                <?php foreach ($inclusions as $item): ?>
                                    <li><?= e((string) $item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="panel">
                            <h3 class="panel__title"><?= icon('x-circle') ?> Not included</h3>
                            <ul class="ticklist ticklist--x">
                                <?php foreach ($exclusions as $item): ?>
                                    <li><?= e((string) $item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <p class="notice mt-md">
                        <?= icon('info') ?>
                        <span>If something you expected is missing from either list, ask before you book — we would rather add it to the quote than surprise you with it on the road.</span>
                    </p>
                </div>

                <?php if ($gallery): ?>
                    <div data-panel="gallery" class="tab-panel">
                        <div class="gallery">
                            <?php foreach ($gallery as $i => $image): ?>
                                <button class="gallery__item" type="button"
                                        data-lightbox="<?= e(url((string) $image)) ?>"
                                        aria-label="View image <?= (int) $i + 1 ?>">
                                    <?= picture((string) $image, $p['title'] . ' — image ' . ($i + 1), '', false, '(max-width: 620px) 48vw, 23vw') ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($faqs): ?>
                    <div data-panel="faqs" class="tab-panel">
                        <div class="faq" data-accordion>
                            <?php foreach ($faqs as $i => $faq): ?>
                                <div class="faq__item" data-acc-item>
                                    <button class="faq__q" type="button" data-acc-toggle aria-expanded="false">
                                        <?= e((string) ($faq['q'] ?? '')) ?>
                                        <span class="faq__icon"><?= icon('plus') ?></span>
                                    </button>
                                    <div class="faq__a">
                                        <div><p><?= e((string) ($faq['a'] ?? '')) ?></p></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ------------------------------------------------- booking -->
            <aside class="pkg-sticky">
                <div class="booking-card">
                    <div class="booking-card__head">
                        <span class="price__from"><?= e(__('common.from')) ?></span>
                        <div class="price">
                            <span class="price__now" data-npr="<?= price_attr($price) ?>"><?= e(money($price)) ?></span>
                            <?php if ($hasDeal): ?>
                                <span class="price__was" data-npr="<?= price_attr((float) $p['old_price']) ?>"><?= e(money((float) $p['old_price'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="price__unit"><?= e(__('common.per_person')) ?></span>
                        <?php if ($hasDeal): ?>
                            <span class="booking-card__save">Save <?= e((int) $p['discount_percent']) ?>% until <?= e(nice_date((string) $p['valid_until'])) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="booking-card__body">
                        <div class="booking-card__facts">
                            <div class="booking-card__fact">
                                <?= icon('clock') ?>
                                <span><b><?= (int) $p['duration_days'] ?> days / <?= (int) $p['duration_nights'] ?> nights</b><br>Start to finish</span>
                            </div>
                            <?php if (!empty($p['group_size'])): ?>
                                <div class="booking-card__fact">
                                    <?= icon('users') ?>
                                    <span><b><?= e((string) $p['group_size']) ?></b><br>Group size</span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($p['departure_city'])): ?>
                                <div class="booking-card__fact">
                                    <?= icon('plane') ?>
                                    <span><b><?= e((string) $p['departure_city']) ?></b><br>Departs from</span>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($p['best_season'])): ?>
                                <div class="booking-card__fact">
                                    <?= icon('calendar') ?>
                                    <span><b><?= e((string) $p['best_season']) ?></b><br>Best season</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="booking-card__actions">
                            <a class="btn btn--gold btn--block" href="#inquiry"><?= icon('mail') ?> <?= e(__('common.enquire_now')) ?></a>
                            <a class="btn btn--whatsapp btn--block" href="<?= e(whatsapp_link($waMessage)) ?>" target="_blank" rel="noopener">
                                <?= icon('whatsapp') ?> Book on WhatsApp
                            </a>
                            <a class="btn btn--ghost btn--block" href="<?= e(tel_link()) ?>">
                                <?= icon('phone') ?> <?= e(config('company.phone')) ?>
                            </a>
                        </div>

                        <div class="cluster mt-md" style="justify-content:center">
                            <button class="btn btn--ghost btn--sm" type="button"
                                    data-wish="pkg-<?= e((string) $p['id']) ?>"
                                    data-wish-title="<?= attr($p['title']) ?>"
                                    data-wish-url="<?= attr($url) ?>"
                                    data-wish-image="<?= attr(url((string) $p['image'])) ?>"
                                    data-wish-price="<?= attr(price_attr($price)) ?>"
                                    data-wish-meta="<?= attr(((int) $p['duration_days']) . ' days · ' . $p['location_label']) ?>">
                                <?= icon('heart') ?> <?= e(__('common.save')) ?>
                            </button>
                            <button class="btn btn--ghost btn--sm" type="button"
                                    data-share="<?= attr(absolute_url('/packages/' . $p['slug'])) ?>"
                                    data-share-title="<?= attr($p['title']) ?>">
                                <?= icon('share') ?> <?= e(__('common.share')) ?>
                            </button>
                            <button class="btn btn--ghost btn--sm" type="button" data-print>
                                <?= icon('printer') ?> Print
                            </button>
                        </div>

                        <p class="booking-card__note">
                            No payment is taken on this site. We confirm availability and the final price first, and 25% holds the booking.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--mist" id="inquiry">
    <div class="shell shell--narrow">
        <div class="panel">
            <?= partial('partials/inquiry-form', [
                'formType'    => 'package',
                'formId'      => 'inquiryForm',
                'formTitle'   => 'Ask about ' . $p['title'],
                'formLead'    => 'Tell us your dates and who is travelling. A consultant replies within one working day with availability, the final price and anything they would change about the plan.',
                'package'     => $p,
                'submitLabel' => 'Send my inquiry',
            ]) ?>
        </div>
    </div>
</section>

<?php if ($testimonials): ?>
<section class="section">
    <div class="shell">
        <div class="section-head">
            <span class="eyebrow">Travellers</span>
            <h2>Feedback on this trip</h2>
        </div>
        <div class="grid grid--3">
            <?php foreach ($testimonials as $testimonial): ?>
                <?= partial('partials/testimonial-card', ['testimonial' => $testimonial]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($related): ?>
<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">You might also like</span>
                <h2>Similar trips</h2>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>"><?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--3">
            <?php foreach ($related as $other): ?>
                <?= partial('partials/package-card', ['package' => $other]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
