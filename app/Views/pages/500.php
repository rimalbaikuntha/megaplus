<section class="section section--tall">
    <div class="shell shell--narrow" style="text-align:center">
        <span class="eyebrow">500</span>
        <h1>Something broke at our end</h1>
        <p class="lead">This is our fault, not yours. The error has been logged and someone will look at it.</p>
        <p>If you were sending an inquiry, nothing was lost — call or WhatsApp us and we will take the details directly.</p>
        <div class="cluster" style="justify-content:center">
            <a class="btn btn--primary btn--lg" href="<?= e(tel_link()) ?>"><?= icon('phone') ?> <?= e(config('company.phone')) ?></a>
            <a class="btn btn--whatsapp btn--lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
            <a class="btn btn--outline btn--lg" href="<?= e(url('/')) ?>">Back to the homepage</a>
        </div>
    </div>
</section>
