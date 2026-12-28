<?php
/**
 * @var array $user
 * @var array $role
 * @var array $recent
 */
use App\Core\Auth;
?>

<div class="adm-split">
    <div class="adm-gap">
        <form class="adm-card" action="<?= e(url('/admin/account')) ?>" method="post">
            <?= csrf_field() ?>
            <div class="adm-card__head"><h2>Your details</h2></div>
            <div class="adm-card__body">
                <div class="adm-grid">
                    <div class="field">
                        <label class="field__label" for="a-name">Full name <span class="req">*</span></label>
                        <input class="input" type="text" id="a-name" name="name" required maxlength="120"
                               value="<?= e(old('name') ?: (string) $user['name']) ?>" autocomplete="name">
                        <?= error_for('name') ?>
                    </div>
                    <div class="field">
                        <label class="field__label" for="a-email">Email (your login) <span class="req">*</span></label>
                        <input class="input" type="email" id="a-email" name="email" required maxlength="160"
                               value="<?= e(old('email') ?: (string) $user['email']) ?>" autocomplete="username">
                        <?= error_for('email') ?>
                    </div>
                    <div class="field">
                        <label class="field__label" for="a-phone">Phone</label>
                        <input class="input" type="tel" id="a-phone" name="phone" maxlength="40"
                               value="<?= e(old('phone') ?: (string) ($user['phone'] ?? '')) ?>">
                    </div>
                </div>

                <fieldset class="adm-fieldset" style="margin-top:1.2rem">
                    <legend class="adm-fieldset__legend">Change password</legend>
                    <div class="adm-grid">
                        <div class="field">
                            <label class="field__label" for="a-current">Current password</label>
                            <input class="input" type="password" id="a-current" name="current_password" autocomplete="current-password">
                        </div>
                        <div class="field"></div>
                        <div class="field">
                            <label class="field__label" for="a-new">New password</label>
                            <input class="input" type="password" id="a-new" name="new_password"
                                   minlength="10" autocomplete="new-password">
                        </div>
                        <div class="field">
                            <label class="field__label" for="a-confirm">Repeat new password</label>
                            <input class="input" type="password" id="a-confirm" name="confirm_password" autocomplete="new-password">
                        </div>
                    </div>
                    <p class="adm-note">
                        At least 10 characters with letters and numbers. Leave all three boxes empty to keep
                        the password you have.
                    </p>
                </fieldset>
            </div>
            <div class="adm-card__foot">
                <button class="btn btn--ocean btn--sm" type="submit"><?= icon('check') ?> Save</button>
            </div>
        </form>

        <?php if ($recent): ?>
            <div class="adm-card">
                <div class="adm-card__head"><h2>Recent activity on this site</h2></div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <tbody>
                        <?php foreach ($recent as $entry): ?>
                            <tr>
                                <td>
                                    <span class="adm-table__title"><?= e((string) $entry['action']) ?></span>
                                    <?php if (!empty($entry['detail'])): ?>
                                        <span class="adm-table__sub"><?= e((string) $entry['detail']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="num">
                                    <?= e((string) ($entry['user_name'] ?? 'System')) ?>
                                    <span class="adm-table__sub"><?= e(time_ago((string) $entry['created_at'])) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <aside class="adm-sticky adm-gap">
        <div class="adm-card">
            <div class="adm-card__head"><h2>Your access</h2></div>
            <div class="adm-card__body">
                <p><strong><?= e((string) $role['label']) ?></strong></p>
                <p class="adm-note"><?= e((string) ($role['description'] ?? '')) ?></p>
                <p class="adm-note" style="margin-top:.7rem">
                    Signed in since <?= e(nice_date((string) ($user['last_login_at'] ?? date('Y-m-d H:i:s')), 'j M Y, g:i a')) ?>.
                    Account created <?= e(nice_date((string) $user['created_at'])) ?>.
                </p>
                <?php if (!Auth::isAdmin()): ?>
                    <p class="adm-note" style="margin-top:.7rem">
                        Need access to something you cannot see? Ask an administrator — roles are set on the
                        staff screen, not here.
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="adm-card">
            <div class="adm-card__head"><h2>Keep the account safe</h2></div>
            <div class="adm-card__body">
                <ul class="adm-note" style="display:grid;gap:.5rem;padding-left:1.1rem;list-style:disc">
                    <li>Use a password you do not use anywhere else.</li>
                    <li>Sign out on shared or public computers.</li>
                    <li>Never email a password — send it by phone or in person.</li>
                    <li>Tell an administrator the moment a colleague leaves, so the account can be disabled.</li>
                </ul>
            </div>
        </div>
    </aside>
</div>
