<?php
/**
 * @var array      $packages
 * @var int        $total
 * @var int        $page
 * @var int        $pages
 * @var array      $filters
 * @var array      $query
 * @var array      $categoryCounts
 * @var array      $regionCounts
 * @var array      $priceRange
 * @var array|null $banner
 */
use App\Models\Destination;
use App\Models\Package;

$activeCategory = (string) $filters['category'];
$maxPrice   = max(50000, (int) ceil((float) ($priceRange['max'] ?? 500000) / 10000) * 10000);
$currentMax = $filters['price_max'] !== '' ? (int) $filters['price_max'] : $maxPrice;

$durations = [
    '1-4'   => 'Up to 4 days',
    '5-7'   => '5 – 7 days',
    '8-12'  => '8 – 12 days',
    '13-99' => '13 days or more',
];

/** Build a link that keeps the other filters intact. */
$filterUrl = static function (string $key, string $value) use ($query): string {
    $q = $query;
    if ($value === '') { unset($q[$key]); } else { $q[$key] = $value; }
    unset($q['page']);
    return url('/packages' . ($q ? '?' . http_build_query($q) : ''));
};
?>
<section class="page-hero">
    <?= picture($banner['image'] ?? '/assets/img/hero/hero-4.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.packages.eyebrow')) ?></span>
        <h1 class="page-hero__title">
            <?= e($activeCategory !== '' ? Package::categoryLabel($activeCategory) : 'Travel packages') ?>
        </h1>
        <p class="page-hero__sub">
            <?php if ($activeCategory !== '' && !empty(Package::CATEGORIES[$activeCategory]['blurb'])): ?>
                <?= e((string) Package::CATEGORIES[$activeCategory]['blurb']) ?>
            <?php else: ?>
                Fixed itineraries you can change. Every price is per person, every inclusion is listed in full, and every trip on this page can be rebuilt around your dates.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="index-layout">

            <!-- ------------------------------------------------ filters -->
            <div class="filters-sticky">
                <form class="filters" id="filters" action="<?= e(url('/packages')) ?>" method="get" data-autosubmit>
                    <div class="filters__head">
                        <h2><?= icon('sliders') ?> <?= e(__('common.filters')) ?></h2>
                        <a class="filters__clear" href="<?= e(url('/packages')) ?>"><?= e(__('common.clear')) ?></a>
                    </div>

                    <div class="filters__group">
                        <div class="field">
                            <label class="field__label" for="filterQ">Keyword</label>
                            <input class="input" type="search" id="filterQ" name="q" value="<?= e((string) $filters['q']) ?>"
                                   placeholder="Everest, honeymoon, Bali…">
                        </div>
                    </div>

                    <div class="filters__group">
                        <p class="filters__title">Trip type</p>
                        <ul class="filters__list">
                            <li>
                                <a class="filters__link <?= $activeCategory === '' ? 'is-active' : '' ?>" href="<?= e($filterUrl('category', '')) ?>">
                                    All types <span><?= (int) array_sum($categoryCounts) ?></span>
                                </a>
                            </li>
                            <?php foreach (Package::CATEGORIES as $key => $category): ?>
                                <?php if (empty($categoryCounts[$key])) { continue; } ?>
                                <li>
                                    <a class="filters__link <?= $activeCategory === $key ? 'is-active' : '' ?>" href="<?= e($filterUrl('category', $key)) ?>">
                                        <?= e((string) $category['label']) ?> <span><?= (int) $categoryCounts[$key] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="filters__group">
                        <p class="filters__title">Region</p>
                        <ul class="filters__list">
                            <li>
                                <a class="filters__link <?= $filters['region'] === '' ? 'is-active' : '' ?>" href="<?= e($filterUrl('region', '')) ?>">Anywhere</a>
                            </li>
                            <?php foreach (Destination::REGIONS as $key => $label): ?>
                                <?php if (empty($regionCounts[$key])) { continue; } ?>
                                <li>
                                    <a class="filters__link <?= $filters['region'] === $key ? 'is-active' : '' ?>" href="<?= e($filterUrl('region', $key)) ?>">
                                        <?= e($label) ?> <span><?= (int) $regionCounts[$key] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="filters__group">
                        <p class="filters__title"><?= e(__('common.duration')) ?></p>
                        <ul class="filters__list">
                            <li>
                                <a class="filters__link <?= $filters['duration'] === '' ? 'is-active' : '' ?>" href="<?= e($filterUrl('duration', '')) ?>">Any length</a>
                            </li>
                            <?php foreach ($durations as $value => $label): ?>
                                <li>
                                    <a class="filters__link <?= $filters['duration'] === $value ? 'is-active' : '' ?>" href="<?= e($filterUrl('duration', $value)) ?>">
                                        <?= e($label) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="filters__group">
                        <div class="field">
                            <label class="field__label field__label--split" for="filterPrice">
                                <span>Maximum price</span>
                                <output id="filterPriceOut" data-npr="<?= price_attr($currentMax) ?>"><?= e(money($currentMax)) ?></output>
                            </label>
                            <input class="range" type="range" id="filterPrice" name="price_max"
                                   min="10000" max="<?= (int) $maxPrice ?>" step="5000"
                                   value="<?= (int) $currentMax ?>" data-range-output="#filterPriceOut">
                            <p class="field__hint">Per person, twin sharing. Release the slider to apply.</p>
                        </div>
                    </div>

                    <div class="filters__group">
                        <label class="check">
                            <input type="checkbox" name="deals" value="1" <?= !empty($filters['deals']) ? 'checked' : '' ?>>
                            <span>Only trips with a live offer</span>
                        </label>
                    </div>

                    <?php foreach (['sort'] as $keep): ?>
                        <?php if (!empty($filters[$keep]) && $filters[$keep] !== 'recommended'): ?>
                            <input type="hidden" name="<?= e($keep) ?>" value="<?= e((string) $filters[$keep]) ?>">
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <button class="btn btn--ocean btn--block mt-md" type="submit"><?= e(__('common.apply')) ?></button>
                </form>
            </div>

            <!-- ------------------------------------------------- results -->
            <div>
                <div class="toolbar">
                    <p class="toolbar__count">
                        <b><?= (int) $total ?></b> <?= $total === 1 ? 'trip' : 'trips' ?>
                        <?= $activeCategory !== '' ? 'in ' . e(Package::categoryLabel($activeCategory)) : 'to choose from' ?>
                    </p>

                    <div class="cluster">
                        <button class="btn btn--ghost btn--sm filters__toggle" type="button" data-filter-toggle="#filters">
                            <?= icon('sliders') ?> <?= e(__('common.filters')) ?>
                        </button>
                        <form action="<?= e(url('/packages')) ?>" method="get" data-autosubmit>
                            <?php foreach ($query as $key => $value): ?>
                                <?php if ($key === 'sort' || is_array($value)) { continue; } ?>
                                <input type="hidden" name="<?= e((string) $key) ?>" value="<?= e((string) $value) ?>">
                            <?php endforeach; ?>
                            <label class="visually-hidden" for="sortBy"><?= e(__('common.sort')) ?></label>
                            <select class="select" id="sortBy" name="sort" style="min-width:200px">
                                <?php foreach ([
                                    'recommended' => 'Recommended',
                                    'price_low'   => 'Price: low to high',
                                    'price_high'  => 'Price: high to low',
                                    'duration'    => 'Shortest first',
                                    'rating'      => 'Best rated',
                                    'popular'     => 'Most viewed',
                                    'newest'      => 'Newest',
                                ] as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                </div>

                <?php if (!$packages): ?>
                    <div class="empty">
                        <?= icon('compass') ?>
                        <h3>Nothing matches those filters</h3>
                        <p>Loosen one of them, or let us build the trip from scratch — most of what we actually sell never appears on this page.</p>
                        <div class="cluster mt-md" style="justify-content:center">
                            <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>">Clear filters</a>
                            <a class="btn btn--ocean" href="<?= e(url('/plan-your-trip')) ?>">Build your own trip</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="grid grid--auto">
                        <?php foreach ($packages as $i => $package): ?>
                            <?= partial('partials/package-card', ['package' => $package, 'eager' => $i < 3]) ?>
                        <?php endforeach; ?>
                    </div>

                    <?= partial('partials/pagination', [
                        'page'    => $page,
                        'pages'   => $pages,
                        'baseUrl' => '/packages',
                        'query'   => $query,
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= partial('partials/cta-band', [
    'ctaTitle' => 'None of these quite right?',
    'ctaLead'  => 'Tell us what you actually want and we will build it — same consultants, same pricing, and no surcharge for a custom plan.',
]) ?>
