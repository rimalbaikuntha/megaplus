<?php
/** @var array $subjects */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/contact.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow">Get in touch</span>
        <h1 class="page-hero__title">Talk to a travel consultant</h1>
        <p class="page-hero__sub">
            A person reads every message that comes through this page and replies within one working day. For
            anything urgent, call or WhatsApp — that is faster and always will be.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="article-layout">
            <div>
                <div class="panel">
                    <?= partial('partials/inquiry-form', [
                        'formType'    => 'contact',
                        'formId'      => 'contactForm',
                        'formTitle'   => 'Send us a message',
                        'formLead'    => 'The more you tell us, the more useful the reply. Dates, travellers and a rough budget are enough to get a real answer rather than a brochure.',
                        'submitLabel' => 'Send message',
                    ]) ?>
                </div>
            </div>

            <aside class="pkg-sticky">
                <div class="panel panel--navy">
                    <h3 class="panel__title"><?= icon('phone') ?> Faster than a form</h3>
                    <a class="btn btn--gold btn--block" href="<?= e(tel_link()) ?>"><?= e(config('company.phone')) ?></a>
                    <a class="btn btn--whatsapp btn--block mt-sm" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> WhatsApp us
                    </a>
                    <p class="mb-0 mt-sm" style="font-size:.82rem">
                        Travelling with us right now? Use the 24-hour number on your trip documents — it reaches a
                        consultant who can change your booking, not a call centre.
                    </p>
                </div>

                <div class="panel">
                    <h3 class="panel__title"><?= icon('map-pin') ?> Our office</h3>
                    <dl class="facts">
                        <div>
                            <?= icon('map-pin') ?>
                            <div>
                                <dt>Visit</dt>
                                <dd>
                                    <?= e(config('company.address')) ?><br>
                                    <?= e(config('company.city')) ?> <?= e(config('company.postal_code')) ?>, <?= e(config('company.country')) ?><br>
                                    <a href="<?= e(config('company.map_link')) ?>" target="_blank" rel="noopener">Open in Maps</a>
                                </dd>
                            </div>
                        </div>
                        <div>
                            <?= icon('phone') ?>
                            <div>
                                <dt>Call</dt>
                                <dd>
                                    <a href="<?= e(tel_link()) ?>"><?= e(config('company.phone')) ?></a><br>
                                    <a href="<?= e(tel_link(config('company.phone_alt'))) ?>"><?= e(config('company.phone_alt')) ?></a>
                                </dd>
                            </div>
                        </div>
                        <div>
                            <?= icon('mail') ?>
                            <div>
                                <dt>Email</dt>
                                <dd>
                                    <a href="mailto:<?= e(config('company.email')) ?>"><?= e(config('company.email')) ?></a><br>
                                    <a href="mailto:<?= e(config('company.email_sales')) ?>"><?= e(config('company.email_sales')) ?></a>
                                </dd>
                            </div>
                        </div>
                        <div>
                            <?= icon('clock') ?>
                            <div>
                                <dt><?= e(__('footer.hours')) ?></dt>
                                <dd>
                                    <?php foreach ((array) config('company.hours') as $days => $time): ?>
                                        <?= e((string) $days) ?>: <?= e((string) $time) ?><br>
                                    <?php endforeach; ?>
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="panel">
                    <h3 class="panel__title"><?= icon('shield-check') ?> Registration</h3>
                    <dl class="kv">
                        <div class="kv__row"><dt>Legal name</dt><dd><?= e(config('company.legal_name')) ?></dd></div>
                        <div class="kv__row"><dt>Licence</dt><dd><?= e(config('company.license_no')) ?></dd></div>
                        <div class="kv__row"><dt>PAN</dt><dd><?= e(config('company.pan_no')) ?></dd></div>
                        <div class="kv__row"><dt>Member of</dt><dd><?= e(implode(', ', (array) config('company.memberships'))) ?></dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="shell">
        <div class="map-frame">
            <iframe src="<?= e(config('company.map_embed')) ?>"
                    title="Map showing the Mega Plus Tours and Travels office in Kathmandu"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
        </div>
    </div>
</section>

<section class="section section--mist">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">Other ways in</span>
            <h2>Depending on what you need</h2>
        </div>
        <div class="grid grid--4">
            <a class="info-tile" href="<?= e(url('/plan-your-trip')) ?>">
                <span class="usp__icon"><?= icon('route') ?></span>
                <h4 class="mt-sm">Plan a custom trip</h4>
                <p>A guided brief that gets you a costed day-by-day plan.</p>
            </a>
            <a class="info-tile" href="<?= e(url('/flights')) ?>">
                <span class="usp__icon"><?= icon('plane') ?></span>
                <h4 class="mt-sm">Flight fares</h4>
                <p>Route and dates in, live options back the same day.</p>
            </a>
            <a class="info-tile" href="<?= e(url('/visa-services')) ?>">
                <span class="usp__icon"><?= icon('passport') ?></span>
                <h4 class="mt-sm">Visa assistance</h4>
                <p>An honest assessment before you spend on an application.</p>
            </a>
            <a class="info-tile" href="<?= e(url('/track-inquiry')) ?>">
                <span class="usp__icon"><?= icon('search') ?></span>
                <h4 class="mt-sm">Track an inquiry</h4>
                <p>Already sent one? See exactly where it has got to.</p>
            </a>
        </div>
    </div>
</section>
