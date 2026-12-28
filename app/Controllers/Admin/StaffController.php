<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Models\User;

/**
 * Staff accounts and the signed-in user's own profile.
 *
 * Everything but /account is administrator-only: staff management is where a
 * compromised account does the most damage, so the gate is deliberately tight.
 */
final class StaffController extends AdminController
{
    /* ------------------------------------------------------------- list */

    public function index(): void
    {
        $this->require('staff');

        $users = User::all([], 'name ASC');
        $stats = [];
        foreach ($users as $user) {
            $stats[(int) $user['id']] = [
                'open' => (int) Database::scalar(
                    "SELECT COUNT(*) FROM inquiries WHERE assigned_to = ? AND status IN ('new','in_progress','quoted')",
                    [(int) $user['id']]
                ),
                'total' => (int) Database::scalar(
                    'SELECT COUNT(*) FROM inquiries WHERE assigned_to = ?',
                    [(int) $user['id']]
                ),
            ];
        }

        $this->render('admin/staff', [
            'title' => 'Staff accounts',
            'users' => $users,
            'stats' => $stats,
            'roles' => Auth::ROLES,
        ]);
    }

    /* ------------------------------------------------------------ forms */

    public function create(): void
    {
        $this->require('staff');
        $this->form([], true);
    }

    public function edit(array $params): void
    {
        $this->require('staff');

        $user = User::find((int) $params['id']);
        if (!$user) {
            $this->back('/admin/staff', 'That account no longer exists.', 'error');
        }

        $this->form($user, false);
    }

    private function form(array $user, bool $isNew): void
    {
        $this->render('admin/staff-form', [
            'title'  => $isNew ? 'New staff account' : 'Edit ' . (string) ($user['name'] ?? 'account'),
            'user'   => $user,
            'isNew'  => $isNew,
            'roles'  => Auth::ROLES,
        ]);
    }

    /* ------------------------------------------------------------ write */

    public function store(): void
    {
        $this->require('staff');
        Csrf::verify();

        $validator = Validator::make($_POST, [
            'name'     => 'required|max:120',
            'email'    => 'required|email|max:160',
            'role'     => 'required|in:' . implode(',', array_keys(Auth::ROLES)),
            'phone'    => 'max:40',
            'password' => 'required|min:10|max:200',
        ]);

        if ($validator->fails()) {
            $validator->flash();
            $this->back('/admin/staff/create', $validator->firstError(), 'error');
        }

        $password = (string) $_POST['password'];
        if ($problem = User::passwordProblem($password)) {
            $this->back('/admin/staff/create', $problem, 'error');
        }
        if (User::emailTaken((string) $_POST['email'])) {
            $this->back('/admin/staff/create', 'Another account already uses that email address.', 'error');
        }

        $id = User::createStaff([
            'name'   => (string) $_POST['name'],
            'email'  => (string) $_POST['email'],
            'role'   => (string) $_POST['role'],
            'phone'  => (string) ($_POST['phone'] ?? ''),
            'status' => ($_POST['status'] ?? 'active') === 'disabled' ? 'disabled' : 'active',
        ], $password);

        Validator::clearFlash();
        ActivityLog::record('staff.created', 'user', $id, (string) $_POST['email']);
        $this->back('/admin/staff', 'Account created. Share the password through a channel other than email, and ask them to change it.');
    }

    public function update(array $params): void
    {
        $this->require('staff');
        Csrf::verify();

        $id   = (int) $params['id'];
        $user = User::find($id);
        if (!$user) {
            $this->back('/admin/staff', 'That account no longer exists.', 'error');
        }

        $validator = Validator::make($_POST, [
            'name'  => 'required|max:120',
            'email' => 'required|email|max:160',
            'role'  => 'required|in:' . implode(',', array_keys(Auth::ROLES)),
            'phone' => 'max:40',
        ]);

        if ($validator->fails()) {
            $validator->flash();
            $this->back('/admin/staff/' . $id . '/edit', $validator->firstError(), 'error');
        }
        if (User::emailTaken((string) $_POST['email'], $id)) {
            $this->back('/admin/staff/' . $id . '/edit', 'Another account already uses that email address.', 'error');
        }

        $status = ($_POST['status'] ?? 'active') === 'disabled' ? 'disabled' : 'active';
        $role   = (string) $_POST['role'];

        // Never let the last administrator lock everyone out.
        if ((string) $user['role'] === 'admin' && ($role !== 'admin' || $status !== 'active') && $this->activeAdmins($id) === 0) {
            $this->back('/admin/staff/' . $id . '/edit', 'This is the only active administrator. Promote someone else first.', 'error');
        }

        User::update($id, [
            'name'   => (string) $_POST['name'],
            'email'  => strtolower(trim((string) $_POST['email'])),
            'role'   => $role,
            'phone'  => (string) ($_POST['phone'] ?? ''),
            'status' => $status,
        ]);

        $password = trim((string) ($_POST['password'] ?? ''));
        if ($password !== '') {
            if ($problem = User::passwordProblem($password)) {
                $this->back('/admin/staff/' . $id . '/edit', $problem, 'error');
            }
            User::setPassword($id, $password);
            ActivityLog::record('staff.password_reset', 'user', $id, (string) $user['email']);
        }

        Validator::clearFlash();
        ActivityLog::record('staff.updated', 'user', $id, (string) $_POST['email']);
        $this->back('/admin/staff', 'Account updated.');
    }

    public function destroy(array $params): void
    {
        $this->require('staff');
        Csrf::verify();

        $id   = (int) $params['id'];
        $user = User::find($id);
        if (!$user) {
            $this->back('/admin/staff', 'That account no longer exists.', 'error');
        }
        if ($id === Auth::id()) {
            $this->back('/admin/staff', 'You cannot delete the account you are signed in with.', 'error');
        }
        if ((string) $user['role'] === 'admin' && $this->activeAdmins($id) === 0) {
            $this->back('/admin/staff', 'This is the only active administrator. Promote someone else first.', 'error');
        }

        // Inquiries keep their history; they simply go back to the unassigned pile.
        Database::run('UPDATE inquiries SET assigned_to = 0 WHERE assigned_to = ?', [$id]);
        User::delete($id);

        ActivityLog::record('staff.deleted', 'user', $id, (string) $user['email']);
        $this->back('/admin/staff', 'Account deleted. Their inquiries are now unassigned.');
    }

    /* ---------------------------------------------------------- account */

    public function account(): void
    {
        $user = User::find(Auth::id());
        if (!$user) {
            Auth::logout();
            redirect('/admin/login');
        }

        $this->render('admin/account', [
            'title'  => 'My account',
            'user'   => $user,
            'role'   => Auth::ROLES[(string) $user['role']] ?? ['label' => 'Staff', 'description' => '', 'permissions' => []],
            'recent' => ActivityLog::recent(8),
        ]);
    }

    public function saveAccount(): void
    {
        Csrf::verify();

        $id   = Auth::id();
        $user = User::find($id);
        if (!$user) {
            redirect('/admin/login');
        }

        $validator = Validator::make($_POST, [
            'name'  => 'required|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'max:40',
        ]);

        if ($validator->fails()) {
            $validator->flash();
            $this->back('/admin/account', $validator->firstError(), 'error');
        }
        if (User::emailTaken((string) $_POST['email'], $id)) {
            $this->back('/admin/account', 'Another account already uses that email address.', 'error');
        }

        User::update($id, [
            'name'  => (string) $_POST['name'],
            'email' => strtolower(trim((string) $_POST['email'])),
            'phone' => (string) ($_POST['phone'] ?? ''),
        ]);

        $new = trim((string) ($_POST['new_password'] ?? ''));
        if ($new !== '') {
            $current = (string) ($_POST['current_password'] ?? '');
            if (!password_verify($current, (string) $user['password_hash'])) {
                $this->back('/admin/account', 'That is not your current password.', 'error');
            }
            if ($new !== (string) ($_POST['confirm_password'] ?? '')) {
                $this->back('/admin/account', 'The two new passwords do not match.', 'error');
            }
            if ($problem = User::passwordProblem($new)) {
                $this->back('/admin/account', $problem, 'error');
            }
            User::setPassword($id, $new);
            ActivityLog::record('account.password_changed', 'user', $id);
            $this->back('/admin/account', 'Profile and password updated.');
        }

        Validator::clearFlash();
        ActivityLog::record('account.updated', 'user', $id);
        $this->back('/admin/account', 'Profile updated.');
    }

    /** Active administrators other than $exceptId. */
    private function activeAdmins(int $exceptId): int
    {
        return (int) Database::scalar(
            "SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active' AND id <> ?",
            [$exceptId]
        );
    }
}
