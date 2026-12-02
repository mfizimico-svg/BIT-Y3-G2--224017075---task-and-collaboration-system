<?php
use App\Services\Csrf;
use App\Support\Flash;
use App\Support\View;

$base   = View::base();
$old    = Flash::old();
$errors = $errors ?? [];
?>
<section class="auth-card">
    <div class="auth-header">
        <div class="brand-mark brand-mark-lg" aria-hidden="true">TF</div>
        <h1>Welcome back to TaskFlow</h1>
        <p class="muted">Sign in to manage projects, assign tasks, and collaborate with your team.</p>
    </div>

    <form action="<?= View::e($base) ?>/login" method="post" class="stack-form" data-validate-form novalidate>
        <?= Csrf::field() ?>

        <div class="form-group">
            <label for="identifier">Username or Email</label>
            <input
                type="text"
                id="identifier"
                name="identifier"
                value="<?= View::e($old['identifier'] ?? '') ?>"
                placeholder="e.g. mico_admin or admin@taskflow.local"
                required
                autocomplete="username"
            >
            <?php if (!empty($errors['identifier'])): ?>
                <small class="field-error"><?= View::e($errors['identifier']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >
            <?php if (!empty($errors['password'])): ?>
                <small class="field-error"><?= View::e($errors['password']) ?></small>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>

    <div class="auth-footer">
        <span>New to the team?</span>
        <a href="<?= View::e($base) ?>/register">Create an account</a>
    </div>

    <div class="demo-box">
        <div class="demo-box-title">Demo Accounts (Password: <code>Password123!</code>)</div>
        <div class="demo-chips">
            <button type="button" class="demo-chip" data-fill-login="mico_admin">Admin: mico_admin</button>
            <button type="button" class="demo-chip" data-fill-login="aline_lead">Manager: aline_lead</button>
            <button type="button" class="demo-chip" data-fill-login="eric_dev">Member: eric_dev</button>
        </div>
    </div>
</section>
