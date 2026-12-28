<?php
/**
 * @var array $team
 * @var array $milestones
 * @var array $values
 * @var array $stats
 * @var array $testimonials
 */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/about.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow">About us</span>
        <h1 class="page-hero__title">A Kathmandu travel company, since <?= e(config('company.founded')) ?></h1>
        <p class="page-hero__sub">
            We plan trips for people leaving Nepal and for people arriving in it. Small team, long relationships with
            the operators we use, and a habit of telling clients things they would rather not hear.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow">Who we are</span>
                <h2>We started with trekking, and kept the habits</h2>
                <p class="lead">Mega Plus began in <?= e(config('company.founded')) ?> arranging Nepal treks and
                   Chitwan safaris for a handful of repeat clients. The international desk came later, and the visa
                   and documentation practice later still — but the way we work has not changed much.</p>
                <p>Mountain operations teach you three things: plan for the day that goes wrong, never promise weather,
                   and be reachable. Those turned out to be good rules for a Schengen application and a Maldives
                   honeymoon too.</p>
                <p>We are registered with Nepal's Department of Tourism and a member of NATTA. Our licence and PAN
                   numbers are published in the footer of every page on this site. Please check them — with any
                   travel company, anywhere, you should.</p>
            </div>
            <div class="split__media media-frame">
                <?= picture('/assets/img/experiences/trekking.jpg', 'Trekking in the Nepal Himalaya', '', false, '(max-width: 860px) 100vw, 44vw') ?>
            </div>
        </div>
    </div>
</section>

<section class="section--dark">
    <div class="stats">
        <?php foreach ($stats as $stat): ?>
            <div class="stat">
                <div class="stat__num"><span data-count-to="<?= (int) $stat['value'] ?>"></span><?= e((string) $stat['suffix']) ?></div>
                <div class="stat__label"><?= e((string) $stat['label']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">How we work</span>
            <h2>Four things we hold to</h2>
            <p>These are not slogans. Each one costs us money on a regular basis, which is how you can tell we mean them.</p>
        </div>

        <div class="grid grid--2">
            <?php foreach ($values as $value): ?>
                <div class="panel reveal">
                    <h3 class="panel__title"><?= icon((string) $value['icon']) ?> <?= e((string) $value['title']) ?></h3>
                    <p class="mb-0"><?= e((string) $value['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow">The desks</span>
                <h2>Four desks, one phone number</h2>
                <p class="lead mb-md">You will deal with one consultant throughout, but behind them sit the people who
                   actually hold the hotel blocks, file the visas and issue the tickets.</p>
                <div class="stack">
                    <?php foreach ($team as $member): ?>
                        <div class="usp">
                            <span class="usp__icon"><?= icon('users') ?></span>
                            <div>
                                <h4><?= e((string) $member['name']) ?> — <span class="muted"><?= e((string) $member['role']) ?></span></h4>
                                <p><?= e((string) $member['blurb']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <span class="eyebrow">History</span>
                <h2>How we got here</h2>
                <ul class="timeline mt-md">
                    <?php foreach ($milestones as $milestone): ?>
                        <li>
                            <b><?= e((string) $milestone['year']) ?></b>
                            <h4><?= e((string) $milestone['title']) ?></h4>
                            <p><?= e((string) $milestone['detail']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="shell shell--narrow">
        <div class="section-head section-head--center">
            <span class="eyebrow">Being straight with you</span>
            <h2>What we are not</h2>
        </div>
        <div class="prose">
            <p>We are not the cheapest. We buy from operators who insure their staff and pay porters properly, and
               that shows up in the price. If the lowest number is what matters most, a comparison site will beat us.</p>
            <p>We are not an online booking engine. Nothing on this site takes a payment. You send an inquiry, a
               person reads it, and you get a reply with a real price and a real plan. That takes up to a working day
               and is slower than clicking &ldquo;book now&rdquo; — it is also why fewer things go wrong.</p>
            <p>We are not an immigration or education consultancy. We prepare travel and tourist visa files. For
               student visas, work permits or settlement, we will tell you plainly that it is not our field and point
               you somewhere better.</p>
            <p>And we will not guarantee a visa outcome. Nobody can. Any agency that does is taking your money on a
               promise it has no power to keep.</p>
        </div>
    </div>
</section>

<?php if ($testimonials): ?>
<section class="section section--mist">
    <div class="shell">
        <div class="section-head">
            <span class="eyebrow"><?= e(__('section.testimonials.eyebrow')) ?></span>
            <h2><?= e(__('section.testimonials.title')) ?></h2>
            <p><?= e(__('section.testimonials.lead')) ?></p>
        </div>
        <div class="grid grid--3">
            <?php foreach ($testimonials as $testimonial): ?>
                <?= partial('partials/testimonial-card', ['testimonial' => $testimonial]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= partial('partials/cta-band') ?>
