<?php
/**
 * @var array      $destinations
 * @var string     $region
 * @var string     $search
 * @var array      $counts
 * @var int        $total
 * @var array|null $banner
 */
use App\Models\Destination;
?>
<section class="page-hero">
    <?= picture($banner['image'] ?? '/assets/img/hero/hero-2.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= e(__('section.destinations.eyebrow')) ?></span>
        <h1 class="page-hero__title">
            <?= e($region !== 'all' ? Destination::regionLabel($region) : 'Where would you like to go?') ?>
        </h1>
        <p class="page-hero__sub">
            <?php if ($search !== ''): ?>
                <?= count($destinations) ?> <?= count($destinations) === 1 ? 'destination matches' : 'destinations match' ?> &ldquo;<?= e($search) ?>&rdquo;.
            <?php else: ?>
                <?= (int) $total ?> destinations across Nepal, Asia, the Gulf, the Indian Ocean and Europe — each with a starting price, a realistic trip length, and the season actually worth travelling in.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">

        <div class="toolbar">
            <div class="chip-scroll">
                <div class="chip-row">
                    <a class="chip <?= $region === 'all' && $search === '' ? 'is-active' : '' ?>" href="<?= e(url('/destinations')) ?>">
                        All <span class="muted"><?= (int) $total ?></span>
                    </a>
                    <?php foreach (Destination::REGIONS as $key => $label): ?>
                        <?php if (empty($counts[$key])) { continue; } ?>
                        <a class="chip <?= $region === $key ? 'is-active' : '' ?>" href="<?= e(url('/destinations?region=' . $key)) ?>">
                            <?= e($label) ?> <span class="muted"><?= (int) $counts[$key] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <form class="field field--icon" action="<?= e(url('/destinations')) ?>" method="get" role="search" style="max-width:280px">
                <label class="visually-hidden" for="destSearch">Search destinations</label>
                <?= icon('search') ?>
                <input class="input" type="search" id="destSearch" name="q" value="<?= e($search) ?>"
                       placeholder="Search a city or country">
            </form>
        </div>

        <?php if (!$destinations): ?>
            <div class="empty">
                <?= icon('map-pin') ?>
                <h3>Nothing matched that</h3>
                <p>We may still arrange it — we handle plenty of places that have no page here yet. Tell us where you have in mind.</p>
                <a class="btn btn--ocean mt-md" href="<?= e(url('/plan-your-trip')) ?>">Ask about a destination</a>
            </div>
        <?php else: ?>
            <div class="grid grid--4">
                <?php foreach ($destinations as $i => $destination): ?>
                    <div class="reveal" data-delay="<?= $i % 4 ?>">
                        <?= partial('partials/destination-card', [
                            'destination' => $destination,
                            'eager'       => $i < 4,
                        ]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">Not on the list?</span>
            <h2>We book a good deal more than we advertise</h2>
            <p>This catalogue holds the destinations we run most often. Vietnam, Sri Lanka, Türkiye, Japan, Australia, the United Kingdom and most of Europe are routine work for us — they simply have no page yet. Ask.</p>
        </div>
        <div class="cluster" style="justify-content:center">
            <a class="btn btn--ocean btn--lg" href="<?= e(url('/plan-your-trip')) ?>"><?= icon('route') ?> Build your own trip</a>
            <a class="btn btn--whatsapp btn--lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Ask on WhatsApp</a>
        </div>
    </div>
</section>

<?= partial('partials/newsletter') ?>
