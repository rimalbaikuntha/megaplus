<?php
/**
 * @var array $users
 * @var array $stats
 * @var array $roles
 */
use App\Core\Auth;

$pillFor = static fn (string $role): string => match ($role) {
    'admin'      => 'pill--gold',
    'manager'    => 'pill--blue',
    'consultant' => 'pill--green',
    default      => 'pill--violet',
};
?>

<div class="adm-toolbar">
    <p class="adm-note" style="max-width:62ch">
        Every person who signs in needs their own account — shared logins make the activity log
        useless and leave you unable to revoke access for one person.
    </p>
    <span class="adm-toolbar__spacer"></span>
    <a class="btn btn--ocean btn--sm" href="<?= e(url('/admin/staff/create')) ?>">
        <?= icon('plus') ?> New account
    </a>
</div>

<div class="adm-card">
    <div class="adm-card__head">
        <h2><?= count($users) ?> account<?= count($users) === 1 ? '' : 's' ?></h2>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Person</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="num">Open inquiries</th>
                    <th>Last signed in</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <?php $id = (int) $user['id']; $role = (string) $user['role']; ?>
                <tr>
                    <td>
                        <a class="adm-table__title" href="<?= e(url('/admin/staff/' . $id . '/edit')) ?>">
                            <?= e((string) $user['name']) ?><?= $id === Auth::id() ? ' (you)' : '' ?>
                        </a>
                        <span class="adm-table__sub"><?= e((string) $user['email']) ?><?= $user['phone'] ? ' &middot; ' . e((string) $user['phone']) : '' ?></span>
                    </td>
                    <td>
                        <span class="pill <?= e($pillFor($role)) ?>"><?= e((string) ($roles[$role]['label'] ?? $role)) ?></span>
                    </td>
                    <td>
                        <span class="pill <?= (string) $user['status'] === 'active' ? 'pill--green' : 'pill--slate' ?>">
                            <?= e(ucfirst((string) $user['status'])) ?>
                        </span>
                    </td>
                    <td class="num">
                        <?php $open = (int) ($stats[$id]['open'] ?? 0); ?>
                        <?php if ($open > 0): ?>
                            <a href="<?= e(url('/admin/inquiries?assigned=' . $id)) ?>"><?= $open ?></a>
                        <?php else: ?>
                            <span class="adm-note">—</span>
                        <?php endif; ?>
                        <span class="adm-table__sub"><?= (int) ($stats[$id]['total'] ?? 0) ?> all time</span>
                    </td>
                    <td>
                        <?= $user['last_login_at'] ? e(nice_date((string) $user['last_login_at'], 'j M Y, g:i a')) : '<span class="adm-note">Never</span>' ?>
                    </td>
                    <td>
                        <div class="adm-table__actions">
                            <a class="adm-iconbtn" href="<?= e(url('/admin/staff/' . $id . '/edit')) ?>" title="Edit"><?= icon('edit') ?></a>
                            <?php if ($id !== Auth::id()): ?>
                                <form action="<?= e(url('/admin/staff/' . $id . '/delete')) ?>" method="post"
                                      data-confirm="Delete <?= attr((string) $user['name']) ?>? Their inquiries stay, but become unassigned.">
                                    <?= csrf_field() ?>
                                    <button class="adm-iconbtn adm-iconbtn--danger" type="submit" title="Delete"><?= icon('trash') ?></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="adm-card" style="margin-top:1.2rem">
    <div class="adm-card__head"><h2>What each role can do</h2></div>
    <div class="adm-card__body">
        <div class="adm-grid">
            <?php foreach ($roles as $key => $meta): ?>
                <div class="field">
                    <strong><?= e((string) $meta['label']) ?></strong>
                    <p class="adm-note"><?= e((string) $meta['description']) ?></p>
                    <p class="adm-note" style="margin-top:.3rem">
                        <?= in_array('*', (array) $meta['permissions'], true)
                            ? 'Every screen, including staff accounts and settings.'
                            : e(implode(', ', (array) $meta['permissions'])) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
