<section class="section section--tight section--dark">
    <div class="shell">
        <div class="split" style="align-items:center">
            <div class="reveal">
                <span class="eyebrow"><?= icon('mail') ?> Newsletter</span>
                <h2><?= e(__('newsletter.title')) ?></h2>
                <p class="lead" style="color:var(--ink-300)"><?= e(__('newsletter.lead')) ?></p>
            </div>
            <div class="reveal" data-delay="1">
                <div id="newsletterResult" class="hide"></div>
                <form class="newsletter-form" action="<?= e(url('/newsletter')) ?>" method="post"
                      data-ajax data-success-target="#newsletterResult">
                    <?= csrf_field() ?>
                    <input type="hidden" name="source" value="footer">
                    <div style="position:absolute;left:-9999px" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <label class="visually-hidden" for="newsletterEmail"><?= e(__('form.email')) ?></label>
                    <input class="input" type="email" id="newsletterEmail" name="email"
                           placeholder="<?= e(__('newsletter.ph')) ?>" required autocomplete="email">
                    <button class="btn btn--gold" type="submit" data-busy="…"><?= e(__('newsletter.submit')) ?></button>
                </form>
                <p class="form-note">One email a month. Unsubscribe with one click. We never share your address.</p>
            </div>
        </div>
    </div>
</section>
