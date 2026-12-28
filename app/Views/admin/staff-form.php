<?php
/**
 * @var array $user
 * @var bool  $isNew
 * @var array $roles
 */
$id     = (int) ($user['id'] ?? 0);
$action = $isNew ? url('/admin/staff') : url('/admin/staff/' . $id);
$value  = static function (string $key, string $default = '') use ($user): string {
    $posted = old($key);
    if ($posted !== '') {
        return $posted;
    }
    $stored = (string) ($user[$key] ?? '');
    return $stored !== '' ? $stored : $default;
};
?>

<form class="adm-form" action="<?= e($action) ?>" method="post" data-dirty-guard>
    <?= csrf_field() ?>

    <div>
        <div class="adm-card">
            <div class="adm-card__head"><h2><?= $isNew ? 'New account' : 'Account details' ?></h2></div>
            <div class="adm-card__body">
                <div class="adm-grid">
                    <div class="field">
                        <label class="field__label" for="f-name">Full name <span class="req">*</span></label>
                        <input class="input" type="text" id="f-name" name="name" required maxlength="120"
                               value="<?= e($value('name')) ?>" autocomplete="name">
                        <?= error_for('name') ?>
                    </div>

                    <div class="field">
                        <label class="field__label" for="f-email">Email (this is the login) <span class="req">*</span></label>
                        <input class="input" type="email" id="f-email" name="email" required maxlength="160"
                               value="<?= e($value('email')) ?>" autocomplete="off">
                        <?= error_for('email') ?>
                    </div>

                    <div class="field">
                        <label class="field__label" for="f-phone">Phone</label>
                        <input class="input" type="tel" id="f-phone" name="phone" maxlength="40"
                               value="<?= e($value('phone')) ?>">
                    </div>

                    <div class="field">
                        <label class="field__label" for="f-status">Status</label>
                        <select class="select" id="f-status" name="status">
                            <option value="active" <?= $value('status', 'active') === 'active' ? 'selected' : '' ?>>Active — can sign in</option>
                            <option value="disabled" <?= $value('status', 'active') === 'disabled' ? 'selected' : '' ?>>Disabled — cannot sign in</option>
                        </select>
                        <p class="adm-note">Disabling keeps their history and their name on past inquiries.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-card" style="margin-top:1.2rem">
            <div class="adm-card__head"><h2><?= $isNew ? 'First password' : 'Reset password' ?></h2></div>
            <div class="adm-card__body">
                <div class="field">
                    <label class="field__label" for="f-password">
                        Password <?= $isNew ? '<span class="req">*</span>' : '' ?>
                    </label>
                    <input class="input" type="text" id="f-password" name="password"
                           <?= $isNew ? 'required' : '' ?> minlength="10" autocomplete="new-password"
                           placeholder="<?= $isNew ? 'At least 10 characters, letters and numbers' : 'Leave blank to keep the current password' ?>">
                    <p class="adm-note">
                        Shown as plain text on purpose so you can copy it once. Send it by phone or in person —
                        not by email — and ask the person to change it on their first sign-in from
                        <strong>My account</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <aside class="adm-sticky">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Role</h2></div>
            <div class="adm-card__body">
                <?php $current = $value('role', 'consultant'); ?>
                <?php foreach ($roles as $key => $meta): ?>
                    <label class="check" style="align-items:flex-start;margin-bottom:.8rem">
                        <input type="radio" name="role" value="<?= e((string) $key) ?>" <?= $current === (string) $key ? 'checked' : '' ?>>
                        <span>
                            <strong><?= e((string) $meta['label']) ?></strong>
                            <span class="adm-note" style="display:block"><?= e((string) $meta['description']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
                <p class="adm-note">Give the narrowest role that still lets the person do their job.</p>
            </div>
            <div class="adm-card__foot adm-row">
                <button class="btn btn--ocean btn--sm" type="submit">
                    <?= icon('check') ?> <?= $isNew ? 'Create account' : 'Save changes' ?>
                </button>
                <a class="btn btn--ghost btn--sm" href="<?= e(url('/admin/staff')) ?>">Cancel</a>
            </div>
        </div>
    </aside>
</form>
