<?php /** @var bool $done */ ?>
<section class="section section--tall">
    <div class="shell shell--narrow" style="text-align:center">
        <?php if ($done): ?>
            <span class="eyebrow">Done</span>
            <h1>You are unsubscribed</h1>
            <p class="lead">You will not get another newsletter from us. Your inquiry history is untouched — this only affects marketing email.</p>
        <?php else: ?>
            <span class="eyebrow">Hmm</span>
            <h1>That link did not work</h1>
            <p class="lead">The unsubscribe link may have expired, or the address may already be off the list. Email <a href="<?= e('mailto:' . config('company.email')) ?>"><?= e(config('company.email')) ?></a> and we will remove it by hand.</p>
        <?php endif; ?>
        <div class="cluster" style="justify-content:center">
            <a class="btn btn--outline btn--lg" href="<?= e(url('/')) ?>">Back to the homepage</a>
        </div>
    </div>
</section>
