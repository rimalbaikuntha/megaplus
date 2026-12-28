<?php
/** @var string $email */
use App\Core\Flash;
?>
<div class="adm-login">
    <div class="adm-login__art">
        <img src="<?= e(url('/assets/img/hero/hero-2.jpg')) ?>" alt="">
        <div class="adm-login__quote">
            <h2>Explore More. Experience More.</h2>
            <p>Staff dashboard — <?= e(config('app.name')) ?>, <?= e(config('company.city')) ?>.</p>
        </div>
    </div>

    <div class="adm-login__form">
        <div class="adm-login__inner">
            <img src="<?= e(url('/assets/img/brand/logo-mark.png')) ?>" alt="" width="52" height="52" style="border-radius:13px">
            <h1 style="margin:1.2rem 0 .4rem;font-size:1.6rem">Sign in</h1>
            <p class="adm-note" style="margin-bottom:1.6rem">
                This area is for <?= e(config('app.name')) ?> staff. If you are a customer looking for your booking,
                use <a href="<?= e(url('/track-inquiry')) ?>">track your inquiry</a> instead.
            </p>

            <?php foreach (Flash::pull() as $flash): ?>
                <div class="alert alert--<?= e($flash['type'] === 'error' ? 'error' : 'info') ?>">
                    <?= icon($flash['type'] === 'error' ? 'alert' : 'info') ?>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endforeach; ?>

            <form action="<?= e(url('/admin/login')) ?>" method="post" class="stack">
                <?= csrf_field() ?>

                <div class="field">
                    <label class="field__label" for="loginEmail">Email address</label>
                    <input class="input" type="email" id="loginEmail" name="email" value="<?= e($email) ?>"
                           required autocomplete="username" autofocus>
                </div>

                <div class="field">
                    <label class="field__label" for="loginPassword">Password</label>
                    <input class="input" type="password" id="loginPassword" name="password"
                           required autocomplete="current-password">
                </div>

                <button class="btn btn--ocean btn--lg btn--block" type="submit"><?= icon('lock') ?> Sign in</button>
            </form>

            <p class="adm-note" style="margin-top:1.6rem">
                Six failed attempts lock the account for fifteen minutes. Locked out, or forgotten your password?
                An administrator can reset it from Staff accounts.
            </p>
        </div>
    </div>
</div>
