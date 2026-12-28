<?php
/**
 * @var string      $reference
 * @var string      $contact
 * @var array|null  $result
 * @var string|null $error
 */
use App\Models\Inquiry;
?>
<div class="page-head">
    <div class="shell">
        <?= partial('partials/breadcrumbs') ?>
        <span class="eyebrow"><?= icon('search') ?> <?= e(__('nav.track')) ?></span>
        <h1>Track your inquiry</h1>
        <p class="lead">Enter the reference from your acknowledgement email, plus the email address or phone number
           you used. We ask for both so that a reference number alone cannot be used to read someone else's details.</p>
    </div>
</div>

<section class="section">
    <div class="shell shell--narrow">
        <div class="panel">
            <form action="<?= e(url('/track-inquiry')) ?>" method="get" class="stack">
                <div class="grid grid--2">
                    <div class="field">
                        <label class="field__label" for="trackRef">Reference number <span class="req">*</span></label>
                        <input class="input" type="text" id="trackRef" name="reference" value="<?= e($reference) ?>"
                               placeholder="PK-260312-4A9F" required>
                    </div>
                    <div class="field">
                        <label class="field__label" for="trackContact">Email or phone used <span class="req">*</span></label>
                        <input class="input" type="text" id="trackContact" name="contact" value="<?= e($contact) ?>"
                               placeholder="you@example.com" required>
                    </div>
                </div>
                <button class="btn btn--ocean btn--lg" type="submit"><?= icon('search') ?> Look it up</button>
            </form>
        </div>

        <?php if ($error): ?>
            <div class="alert alert--error mt-md">
                <?= icon('alert') ?>
                <span><?= e($error) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($result): ?>
            <div class="panel mt-md">
                <h2 class="panel__title"><?= icon('inbox') ?> <?= e((string) $result['reference']) ?></h2>

                <dl class="kv">
                    <div class="kv__row">
                        <dt>Status</dt>
                        <dd><span class="badge badge--soft"><?= e(Inquiry::statusLabel((string) $result['status'])) ?></span></dd>
                    </div>
                    <div class="kv__row"><dt>Type</dt><dd><?= e(Inquiry::typeLabel((string) $result['type'])) ?></dd></div>
                    <div class="kv__row"><dt>Subject</dt><dd><?= e((string) $result['subject']) ?></dd></div>
                    <div class="kv__row"><dt>Received</dt><dd><?= e(nice_date((string) $result['created_at'], 'j M Y, g:i a')) ?></dd></div>
                    <?php if (!empty($result['travel_date'])): ?>
                        <div class="kv__row"><dt>Travel date</dt><dd><?= e(nice_date((string) $result['travel_date'])) ?></dd></div>
                    <?php endif; ?>
                    <?php if (!empty($result['quoted_amount'])): ?>
                        <div class="kv__row">
                            <dt>Quoted</dt>
                            <dd data-npr="<?= price_attr((float) $result['quoted_amount']) ?>"><?= e(money((float) $result['quoted_amount'])) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <?php if (!empty($result['admin_reply'])): ?>
                    <div class="alert alert--info mt-md">
                        <?= icon('mail') ?>
                        <span><strong>From your consultant:</strong><br><?= nl2br(e((string) $result['admin_reply'])) ?></span>
                    </div>
                <?php endif; ?>

                <div class="cluster mt-md">
                    <a class="btn btn--whatsapp" href="<?= e(whatsapp_link('Hi, I am following up on inquiry ' . $result['reference'] . '.')) ?>" target="_blank" rel="noopener">
                        <?= icon('whatsapp') ?> Chase it up
                    </a>
                    <a class="btn btn--ghost" href="<?= e(tel_link()) ?>"><?= icon('phone') ?> <?= e(config('company.phone')) ?></a>
                </div>
            </div>
        <?php endif; ?>

        <div class="notice mt-md">
            <?= icon('info') ?>
            <span>Lost the reference? Call or WhatsApp us with the email address you used and we will find it.
            Most inquiries are answered within one working day — if yours is older than that and still shows as
            new, please chase us.</span>
        </div>
    </div>
</section>
