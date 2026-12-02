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
        <h1>Create your account</h1>
        <p class="muted">Join TaskFlow to collaborate on projects and track deliverables.</p>
    </div>

    <form action="<?= View::e($base) ?>/register" method="post" class="stack-form" data-validate-form novalidate>
        <?= Csrf::field() ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= View::e($old['username'] ?? '') ?>"
                placeholder="e.g. john_doe"
                minlength="3"
                maxlength="50"
                required
                autocomplete="username"
            >
            <?php if (!empty($errors['username'])): ?>
                <small class="field-error"><?= View::e($errors['username']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= View::e($old['email'] ?? '') ?>"
                placeholder="you@example.com"
                required
                autocomplete="email"
            >
            <?php if (!empty($errors['email'])): ?>
                <small class="field-error"><?= View::e($errors['email']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Min. 8 characters"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
                <?php if (!empty($errors['password'])): ?>
                    <small class="field-error"><?= View::e($errors['password']) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input
                    type="password"
                    id="password_confirm"
                    name="password_confirm"
                    placeholder="Repeat password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >
                <?php if (!empty($errors['password_confirm'])): ?>
                    <small class="field-error"><?= View::e($errors['password_confirm']) ?></small>
                <?php endif; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>

    <div class="auth-footer">
        <span>Already have an account?</span>
        <a href="<?= View::e($base) ?>/login">Sign in</a>
    </div>
</section>
