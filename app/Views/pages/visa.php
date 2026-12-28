<?php
/** @var array $services */
?>
<section class="page-hero">
    <?= picture('/assets/img/pages/visa.jpg', '', '', true, '100vw') ?>
    <div class="shell page-hero__inner">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('passport') ?> Visa &amp; travel assistance</span>
        <h1 class="page-hero__title">An honest read on your application, before you spend anything</h1>
        <p class="page-hero__sub">
            Document preparation, appointments, insurance and passport guidance for travellers from Nepal — with a
            candid assessment of how your file is likely to be received.
        </p>
    </div>
</section>

<section class="section">
    <div class="shell">
        <div class="section-head section-head--center">
            <span class="eyebrow">Five services</span>
            <h2>What the visa desk does</h2>
            <p>We are a travel agency with a documentation team, not an immigration consultancy. We prepare travel and
               tourist visa files and say so plainly when something falls outside that.</p>
        </div>

        <div class="grid grid--3">
            <?php foreach ($services as $slug => $service): ?>
                <a class="info-tile reveal" href="<?= e(url('/visa-services/' . $slug)) ?>">
                    <span class="usp__icon"><?= icon((string) $service['icon']) ?></span>
                    <h4 class="mt-sm"><?= e((string) $service['title']) ?></h4>
                    <p><?= e((string) $service['lead']) ?></p>
                    <span class="link-arrow mt-sm"><?= e(__('common.learn_more')) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="shell">
        <div class="split">
            <div>
                <span class="eyebrow">Our position</span>
                <h2>What we will not do</h2>
                <p class="lead">We do not produce bank statements, employment letters, property papers or any document
                   you cannot stand behind. An agency that offers to is not helping you — it is putting a long-term
                   entry ban on your passport and keeping your money either way.</p>
                <p>We also will not buy non-refundable flights before a visa decision, and we will tell you when we
                   think an application is not worth filing yet. Occasionally that costs us the booking. It is still
                   the right advice.</p>
            </div>
            <div class="stack">
                <div class="usp">
                    <span class="usp__icon"><?= icon('check-circle') ?></span>
                    <div>
                        <h4>Assessment before payment</h4>
                        <p>We read your passport history, employment position and finances and tell you how the file reads, before you commit to anything beyond our documentation fee.</p>
                    </div>
                </div>
                <div class="usp">
                    <span class="usp__icon"><?= icon('file-text') ?></span>
                    <div>
                        <h4>A file that holds together</h4>
                        <p>The itinerary matches the bookings, the cover letter matches the bank statement, and the sponsor relationship is documented. Most refusals are consistency failures, not money failures.</p>
                    </div>
                </div>
                <div class="usp">
                    <span class="usp__icon"><?= icon('clock') ?></span>
                    <div>
                        <h4>Realistic timelines</h4>
                        <p>Schengen three months out. UK and USA appointment waits can exceed two months. We plan backwards from the decision, not forwards from today.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="inquiry">
    <div class="shell shell--narrow">
        <div class="panel">
            <h2 class="panel__title"><?= icon('passport') ?> Ask about a visa</h2>
            <p class="lead mb-lg">Tell us the country, roughly when you want to travel and anything in your history we
               should know about — including previous refusals. Honesty here makes the assessment useful.</p>

            <div id="visaFormResult" class="hide"></div>

            <form id="visaForm" class="stack" action="<?= e(url('/inquiry')) ?>" method="post"
                  data-ajax data-success-target="#visaFormResult">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="visa">
                <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/visa-services') ?>">
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="visaCountry">Which country? <span class="req">*</span></label>
                        <input class="input" type="text" id="visaCountry" name="destination" required
                               placeholder="Schengen, UK, USA, Australia, UAE…" data-wa-field="Country">
                    </div>
                    <div class="field">
                        <label class="field__label" for="visaService">Service needed</label>
                        <select class="select" id="visaService" name="visa_service" data-wa-field="Service">
                            <?php foreach ($services as $slug => $service): ?>
                                <option value="<?= e($slug) ?>"><?= e((string) $service['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="visaDate">Intended travel date</label>
                        <input class="input" type="date" id="visaDate" name="travel_date" min="<?= e(date('Y-m-d')) ?>" data-wa-field="Travel date">
                        <span class="field__hint">Approximate is fine — it tells us whether the timeline works.</span>
                    </div>
                    <div class="field">
                        <label class="field__label" for="visaRefusal">Any previous refusal?</label>
                        <select class="select" id="visaRefusal" name="previous_refusal" data-wa-field="Previous refusal">
                            <option value="no">No</option>
                            <option value="yes-same">Yes — same country</option>
                            <option value="yes-other">Yes — a different country</option>
                        </select>
                        <span class="field__hint">A declared refusal is manageable. A hidden one is usually fatal.</span>
                    </div>
                </div>

                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="visaName"><?= e(__('form.name')) ?> <span class="req">*</span></label>
                        <input class="input" type="text" id="visaName" name="name" required autocomplete="name" data-wa-field="Name">
                    </div>
                    <div class="field">
                        <label class="field__label" for="visaPhone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
                        <input class="input" type="tel" id="visaPhone" name="phone" required autocomplete="tel" placeholder="+977 98…" data-wa-field="Phone">
                    </div>
                </div>

                <div class="field">
                    <label class="field__label" for="visaEmail"><?= e(__('form.email')) ?> <span class="req">*</span></label>
                    <input class="input" type="email" id="visaEmail" name="email" required autocomplete="email" data-wa-field="Email">
                </div>

                <div class="field">
                    <label class="field__label" for="visaNotes">Your situation</label>
                    <textarea class="textarea" id="visaNotes" name="message" data-wa-field="Notes"
                              placeholder="Employed or self-employed, who is travelling with you, whether anyone is sponsoring you, previous travel history…"></textarea>
                </div>

                <label class="check">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>I agree to be contacted about this inquiry. See our <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
                </label>

                <div class="cluster">
                    <button class="btn btn--ocean btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
                        <?= icon('passport') ?> Request an assessment
                    </button>
                    <button class="btn btn--whatsapp btn--lg" type="button" data-wa-compose="#visaForm">
                        <?= icon('whatsapp') ?> Send on WhatsApp
                    </button>
                </div>
            </form>
        </div>

        <p class="notice mt-md">
            <?= icon('info') ?>
            <span>Visa decisions are made by the mission, never by us. No agency can guarantee an outcome, and any
            that does is lying to you. What we can do is make sure your file is complete, consistent and submitted
            on time.</span>
        </p>
    </div>
</section>
