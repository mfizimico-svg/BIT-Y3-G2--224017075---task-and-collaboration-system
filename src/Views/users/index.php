<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
$isEdit = !empty($editing);

$formUsername = $old['username'] ?? ($editing['username'] ?? '');
$formEmail    = $old['email'] ?? ($editing['email'] ?? '');
$formRole     = $old['role'] ?? ($editing['role'] ?? 'member');
?>
<section class="page-header">
    <div>
        <span class="eyebrow">Administration</span>
        <h1>Team Members</h1>
        <p class="muted">Manage user accounts, roles, and access permissions.</p>
    </div>
</section>

<div class="split-layout">
    <section class="card form-card">
        <div class="card-header">
            <h2><?= $isEdit ? 'Edit Team Member' : 'Add Team Member' ?></h2>
            <?php if ($isEdit): ?>
                <a href="<?= View::e($base) ?>/users" class="btn btn-ghost btn-sm">Cancel Edit</a>
            <?php endif; ?>
        </div>

        <form action="<?= View::e($base) ?>/users/save" method="post" class="stack-form" data-validate-form novalidate>
            <?= Csrf::field() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="user_id" value="<?= (int)$editing['user_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= View::e($formUsername) ?>" minlength="3" maxlength="50" required>
                <?php if (!empty($errors['username'])): ?>
                    <small class="field-error"><?= View::e($errors['username']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= View::e($formEmail) ?>" required>
                <?php if (!empty($errors['email'])): ?>
                    <small class="field-error"><?= View::e($errors['email']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="member" <?= $formRole === 'member' ? 'selected' : '' ?>>Member</option>
                    <option value="manager" <?= $formRole === 'manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="admin" <?= $formRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password"><?= $isEdit ? 'New Password (leave blank to keep current)' : 'Password' ?></label>
                <input type="password" id="password" name="password" <?= $isEdit ? '' : 'required minlength="8"' ?> placeholder="<?= $isEdit ? 'Optional new password' : 'Min. 8 characters' ?>">
                <?php if (!empty($errors['password'])): ?>
                    <small class="field-error"><?= View::e($errors['password']) ?></small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <?= $isEdit ? 'Update Member' : 'Create Member' ?>
            </button>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Registered Users (<?= count($users) ?>)</h2>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Role</th>
                        <th>Projects</th>
                        <th>Tasks</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <strong><?= View::e($u['username']) ?></strong>
                            <div class="muted small"><?= View::e($u['email']) ?></div>
                        </td>
                        <td><span class="role-badge role-<?= View::e($u['role']) ?>"><?= View::e(ucfirst($u['role'])) ?></span></td>
                        <td><?= (int)$u['owned_projects'] ?></td>
                        <td><?= (int)$u['assigned_tasks'] ?></td>
                        <td class="text-right actions-cell">
                            <a href="<?= View::e($base) ?>/users?edit=<?= (int)$u['user_id'] ?>" class="btn btn-secondary btn-xs">Edit</a>
                            <?php if ((int)$u['user_id'] !== Auth::id()): ?>
                                <form action="<?= View::e($base) ?>/users/delete" method="post" class="inline-form" data-confirm="Delete user <?= View::e($u['username']) ?>?">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
