<?php
/**
 * @var array      $package
 * @var float      $price
 * @var array|null $destination
 */
use App\Models\Package;

$p          = $package;
$itinerary  = (array) $p['itinerary'];
$inclusions = (array) $p['inclusions'];
$exclusions = (array) $p['exclusions'];
?>
<div class="sheet__bar no-print">
    <a class="logo" href="<?= e(url('/')) ?>">
        <span class="logo__text"><?= e(config('app.name')) ?></span>
    </a>
    <div class="cluster">
        <button class="btn btn--ocean btn--sm" type="button" data-print><?= icon('printer') ?> Print or save as PDF</button>
        <a class="btn btn--ghost btn--sm" href="<?= e(url('/packages/' . $p['slug'])) ?>"><?= icon('arrow-left') ?> Back to the trip</a>
    </div>
</div>

<div class="print-only" style="display:none">
    <strong><?= e(config('app.name')) ?></strong> — <?= e(config('company.address')) ?> ·
    <?= e(config('company.phone')) ?> · <?= e(config('company.email')) ?>
</div>

<header class="mb-lg">
    <p class="eyebrow"><?= e(Package::categoryLabel((string) $p['category'])) ?> &middot; <?= e((string) $p['location_label']) ?></p>
    <h1><?= e((string) $p['title']) ?></h1>
    <p class="lead"><?= e((string) $p['summary']) ?></p>
</header>

<dl class="kv mb-lg">
    <div class="kv__row"><dt>Duration</dt><dd><?= (int) $p['duration_days'] ?> days / <?= (int) $p['duration_nights'] ?> nights</dd></div>
    <?php if (!empty($p['departure_city'])): ?>
        <div class="kv__row"><dt>Departs from</dt><dd><?= e((string) $p['departure_city']) ?></dd></div>
    <?php endif; ?>
    <?php if (!empty($p['group_size'])): ?>
        <div class="kv__row"><dt>Group size</dt><dd><?= e((string) $p['group_size']) ?></dd></div>
    <?php endif; ?>
    <?php if (!empty($p['difficulty'])): ?>
        <div class="kv__row"><dt>Effort</dt><dd><?= e(Package::DIFFICULTIES[$p['difficulty']] ?? ucfirst((string) $p['difficulty'])) ?></dd></div>
    <?php endif; ?>
    <?php if (!empty($p['best_season'])): ?>
        <div class="kv__row"><dt>Best season</dt><dd><?= e((string) $p['best_season']) ?></dd></div>
    <?php endif; ?>
    <div class="kv__row"><dt>Price from</dt><dd><?= e(money($price)) ?> per person</dd></div>
</dl>

<h2>Day by day</h2>
<ol class="itin mt-md mb-lg">
    <?php foreach ($itinerary as $i => $day): ?>
        <li class="itin__item is-open">
            <span class="itin__num"><?= e((string) ($day['day'] ?? $i + 1)) ?></span>
            <div class="itin__head" style="cursor:default">
                <span>
                    <span class="itin__day">Day <?= e((string) ($day['day'] ?? $i + 1)) ?></span>
                    <span class="itin__title"><?= e((string) ($day['title'] ?? '')) ?></span>
                </span>
            </div>
            <div class="itin__body">
                <div>
                    <p><?= e((string) ($day['detail'] ?? '')) ?></p>
                    <?php if (!empty($day['stay']) || !empty($day['meals'])): ?>
                        <div class="itin__tags">
                            <?php if (!empty($day['stay'])): ?><span class="itin__tag">Stay: <?= e((string) $day['stay']) ?></span><?php endif; ?>
                            <?php if (!empty($day['meals'])): ?><span class="itin__tag">Meals: <?= e((string) $day['meals']) ?></span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </li>
    <?php endforeach; ?>
</ol>

<div class="grid grid--2 mb-lg">
    <div>
        <h3>Included</h3>
        <ul class="ticklist mt-sm">
            <?php foreach ($inclusions as $item): ?><li><?= e((string) $item) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <div>
        <h3>Not included</h3>
        <ul class="ticklist ticklist--x mt-sm">
            <?php foreach ($exclusions as $item): ?><li><?= e((string) $item) ?></li><?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="notice">
    <span>
        <strong>This sheet is an outline, not a contract.</strong> Prices are per person on twin sharing and hold
        for the season shown; flights, permits and hotel availability are confirmed in writing before any booking is
        made. Printed <?= e(date('j F Y')) ?>. Contact <?= e(config('company.phone')) ?> or
        <?= e(config('company.email')) ?> to confirm current pricing.
    </span>
</div>
