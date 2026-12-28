<?php
/** @var array $suggested */
?>
<div class="page-head">
    <div class="shell">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('heart') ?> <?= e(__('common.saved')) ?></span>
        <h1>Your saved trips</h1>
        <p class="lead">Kept in this browser only — we do not store them on our servers and you do not need an
           account. Send the whole list over and you get one quotation covering all of it.</p>
    </div>
</div>

<section class="section">
    <div class="shell">
        <div class="toolbar">
            <p class="toolbar__count"><span data-wish-count>0</span> saved</p>
            <button class="btn btn--ghost btn--sm hide" type="button" data-wishlist-clear>
                <?= icon('trash') ?> Clear the list
            </button>
        </div>

        <div class="empty hide" data-wishlist-empty>
            <?= icon('heart') ?>
            <h3>Nothing saved yet</h3>
            <p>Tap the heart on any trip and it lands here. Handy when you are comparing three Maldives resorts at
               eleven at night and do not want to lose them.</p>
            <a class="btn btn--ocean mt-md" href="<?= e(url('/packages')) ?>">Browse packages</a>
        </div>

        <div class="grid grid--auto hide" data-wishlist-mount></div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell shell--narrow">
        <div class="panel">
            <h2 class="panel__title"><?= icon('mail') ?> Get one quote for the whole list</h2>
            <p class="lead mb-lg">A consultant compares them properly — what each actually costs once flights,
               transfers and the season are in — and tells you which gives you the most for your money.</p>

            <button class="btn btn--ghost btn--sm mb-md hide" type="button" data-wishlist-enquire>
                <?= icon('list') ?> Add my saved trips to the message
            </button>

            <div id="wishlistFormResult" class="hide"></div>

            <form id="wishlistForm" class="stack" action="<?= e(url('/inquiry')) ?>" method="post"
                  data-ajax data-success-target="#wishlistFormResult">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="quote">
                <input type="hidden" name="subject" value="Saved trips — comparison quote">
                <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/wishlist') ?>">
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="wishName"><?= e(__('form.name')) ?> <span class="req">*</span></label>
                        <input class="input" type="text" id="wishName" name="name" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label class="field__label" for="wishPhone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
                        <input class="input" type="tel" id="wishPhone" name="phone" required autocomplete="tel" placeholder="+977 98…">
                    </div>
                </div>

                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="wishEmail"><?= e(__('form.email')) ?> <span class="req">*</span></label>
                        <input class="input" type="email" id="wishEmail" name="email" required autocomplete="email">
                    </div>
                    <div class="field">
                        <label class="field__label" for="wishDate"><?= e(__('form.travel_date')) ?></label>
                        <input class="input" type="date" id="wishDate" name="travel_date" min="<?= e(date('Y-m-d')) ?>">
                    </div>
                </div>

                <div class="field">
                    <label class="field__label" for="wishlistMessage"><?= e(__('form.message')) ?> <span class="req">*</span></label>
                    <textarea class="textarea" id="wishlistMessage" name="message" required
                              placeholder="Which of these appeals most, and why? Anything that would decide it for you?"></textarea>
                </div>

                <label class="check">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>I agree to be contacted about this inquiry. See our <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
                </label>

                <button class="btn btn--ocean btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                    <?= icon('mail') ?> Request a comparison
                </button>
            </form>
        </div>
    </div>
</section>

<?php if ($suggested): ?>
<section class="section">
    <div class="shell">
        <div class="section-head section-head--split">
            <div>
                <span class="eyebrow">While you are here</span>
                <h2>Popular this season</h2>
            </div>
            <a class="btn btn--ghost" href="<?= e(url('/packages')) ?>"><?= e(__('common.view_all')) ?> <?= icon('arrow-right') ?></a>
        </div>
        <div class="grid grid--3">
            <?php foreach ($suggested as $package): ?>
                <?= partial('partials/package-card', ['package' => $package]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
