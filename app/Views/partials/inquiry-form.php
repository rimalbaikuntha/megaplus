<?php
/**
 * The general inquiry form, reused on contact, package, destination and
 * experience pages.
 *
 * @var string|null $formType       inquiry type (package, contact, quote…)
 * @var string|null $formTitle
 * @var string|null $formLead
 * @var string|null $formId
 * @var array|null  $package        pre-link an inquiry to a package
 * @var string|null $prefillDestination
 * @var bool|null   $compact        hide the extra travel fields
 * @var string|null $submitLabel
 */
$formId    = $formId ?? 'inquiryForm';
$formType  = $formType ?? 'contact';
$compact   = (bool) ($compact ?? false);
$resultId  = $formId . 'Result';
$today     = date('Y-m-d');
?>
<?php if (!empty($formTitle)): ?>
    <h2 class="mb-0"><?= e($formTitle) ?></h2>
<?php endif; ?>
<?php if (!empty($formLead)): ?>
    <p class="lead mt-sm mb-lg"><?= e($formLead) ?></p>
<?php endif; ?>

<div id="<?= e($resultId) ?>" class="hide"></div>

<form id="<?= e($formId) ?>" action="<?= e(url('/inquiry')) ?>" method="post"
      data-ajax data-success-target="#<?= e($resultId) ?>" data-hide-on-success="false" class="stack">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= e($formType) ?>">
    <input type="hidden" name="page" value="<?= attr($GLOBALS['mp_path'] ?? '/') ?>">
    <?php if (!empty($package['id'])): ?>
        <input type="hidden" name="package_id" value="<?= e((string) $package['id']) ?>">
        <input type="hidden" name="subject" value="<?= attr($package['title']) ?>">
    <?php endif; ?>

    <!-- honeypot: real visitors never fill this -->
    <div style="position:absolute;left:-9999px" aria-hidden="true">
        <label>Company website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <div class="grid grid--2">
        <div class="field">
            <label class="field__label" for="<?= e($formId) ?>-name"><?= e(__('form.name')) ?> <span class="req">*</span></label>
            <input class="input" type="text" id="<?= e($formId) ?>-name" name="name" required autocomplete="name"
                   data-wa-field="Name">
        </div>
        <div class="field">
            <label class="field__label" for="<?= e($formId) ?>-phone"><?= e(__('form.phone')) ?> <span class="req">*</span></label>
            <input class="input" type="tel" id="<?= e($formId) ?>-phone" name="phone" required autocomplete="tel"
                   placeholder="+977 98…" data-wa-field="Phone">
        </div>
    </div>

    <div class="grid grid--2">
        <div class="field">
            <label class="field__label" for="<?= e($formId) ?>-email"><?= e(__('form.email')) ?> <span class="req">*</span></label>
            <input class="input" type="email" id="<?= e($formId) ?>-email" name="email" required autocomplete="email"
                   data-wa-field="Email">
        </div>
        <div class="field">
            <label class="field__label" for="<?= e($formId) ?>-destination">
                <?= e(__('search.destination')) ?>
            </label>
            <input class="input" type="text" id="<?= e($formId) ?>-destination" name="destination"
                   value="<?= attr($prefillDestination ?? ($package['location_label'] ?? '')) ?>"
                   placeholder="<?= e(__('search.destination.ph')) ?>" data-wa-field="Destination">
        </div>
    </div>

    <?php if (!$compact): ?>
        <div class="grid grid--2">
            <div class="field">
                <label class="field__label" for="<?= e($formId) ?>-date"><?= e(__('form.travel_date')) ?></label>
                <input class="input" type="date" id="<?= e($formId) ?>-date" name="travel_date" min="<?= e($today) ?>"
                       data-wa-field="Travel date">
                <span class="field__hint">Approximate is fine — we will work around it.</span>
            </div>
            <div class="field">
                <label class="field__label"><?= e(__('search.travellers')) ?></label>
                <div class="grid grid--2" style="gap:.6rem">
                    <div class="counter" data-counter data-min="1" data-max="40">
                        <span class="counter__label"><?= e(__('form.adults')) ?></span>
                        <input type="hidden" name="travellers_adults" value="2" data-wa-field="Adults">
                        <span class="counter__controls">
                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer adults">&minus;</button>
                            <span class="counter__value" data-counter-value>2</span>
                            <button class="counter__btn" type="button" data-counter-plus aria-label="More adults">+</button>
                        </span>
                    </div>
                    <div class="counter" data-counter data-min="0" data-max="20">
                        <span class="counter__label"><?= e(__('form.children')) ?></span>
                        <input type="hidden" name="travellers_children" value="0" data-wa-field="Children">
                        <span class="counter__controls">
                            <button class="counter__btn" type="button" data-counter-minus aria-label="Fewer children">&minus;</button>
                            <span class="counter__value" data-counter-value>0</span>
                            <button class="counter__btn" type="button" data-counter-plus aria-label="More children">+</button>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="field">
            <label class="field__label" for="<?= e($formId) ?>-budget"><?= e(__('form.budget')) ?></label>
            <select class="select" id="<?= e($formId) ?>-budget" name="budget_band" data-wa-field="Budget">
                <option value="">Tell us later</option>
                <option value="0-30000">Under NPR 30,000</option>
                <option value="30000-75000">NPR 30,000 – 75,000</option>
                <option value="75000-150000">NPR 75,000 – 150,000</option>
                <option value="150000-300000">NPR 150,000 – 300,000</option>
                <option value="300000-600000">NPR 300,000 – 600,000</option>
                <option value="600000+">NPR 600,000+</option>
            </select>
            <span class="field__hint">A rough band helps us send options you would actually book.</span>
        </div>
    <?php endif; ?>

    <div class="field">
        <label class="field__label" for="<?= e($formId) ?>-message"><?= e(__('form.message')) ?></label>
        <textarea class="textarea" id="<?= e($formId) ?>-message" name="message"
                  placeholder="<?= e(__('form.message.ph')) ?>" data-wa-field="Notes"></textarea>
    </div>

    <label class="check">
        <input type="checkbox" name="consent" value="1" required>
        <span><?= e(__('form.consent')) ?> We use your details only to answer this inquiry — see our
            <a href="<?= e(url('/privacy-policy')) ?>">privacy policy</a>.</span>
    </label>

    <label class="check">
        <input type="checkbox" name="newsletter" value="1">
        <span><?= e(__('form.newsletter')) ?></span>
    </label>

    <div class="cluster">
        <button class="btn btn--gold btn--lg" type="submit" data-busy="<?= e(__('form.submitting')) ?>">
            <?= icon('mail') ?> <?= e($submitLabel ?? __('form.submit')) ?>
        </button>
        <a class="btn btn--whatsapp btn--lg" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"
           data-wa-compose data-wa-form="#<?= e($formId) ?>"
           data-wa-intro="<?= attr(!empty($package['title'])
                ? 'Hello Mega Plus, I am interested in: ' . $package['title']
                : __('whatsapp.default')) ?>">
            <?= icon('whatsapp') ?> <?= e(__('common.whatsapp')) ?>
        </a>
    </div>

    <p class="form-note">
        A consultant replies within one working day, usually sooner. You will get a reference
        number so you can <a href="<?= e(url('/track-inquiry')) ?>">track your inquiry</a>.
    </p>
</form>
