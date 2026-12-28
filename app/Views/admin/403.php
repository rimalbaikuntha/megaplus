<?php /** @var string $permission */ ?>
<div class="adm-card">
    <div class="adm-card__body adm-empty">
        <?= icon('lock') ?>
        <h2>You do not have access to this</h2>
        <p class="adm-note" style="max-width:46ch;margin:.6rem auto 0">
            Your role (<?= e(\App\Core\Auth::roleLabel()) ?>) does not include the
            <code><?= e($permission) ?></code> permission. If you need it, ask an administrator to change your role
            under Staff accounts.
        </p>
        <div class="adm-row" style="justify-content:center;margin-top:1.4rem">
            <a class="btn btn--ocean" href="<?= e(url('/admin')) ?>">Back to the dashboard</a>
        </div>
    </div>
</div>
