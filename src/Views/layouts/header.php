<?php
use App\Services\Csrf;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\View;

$base      = View::base();
$user      = Auth::user();
$flash     = Flash::get();
$pageTitle = $pageTitle ?? 'TaskFlow — Task & Project Collaboration';
$reqPath   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($base !== '' && str_starts_with($reqPath, $base)) {
    $reqPath = substr($reqPath, strlen($base));
}
$reqPath    = rtrim($reqPath, '/') ?: '/';
$isAuthPage = in_array($reqPath, ['/login', '/register'], true);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= View::e(Csrf::token()) ?>">
    <meta name="app-base" content="<?= View::e($base) ?>">
    <meta name="is-authenticated" content="<?= $user ? '1' : '0' ?>">
    <title><?= View::e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= View::e($base) ?>/assets/style.css">
</head>
<body class="<?= $isAuthPage ? 'auth-body' : 'app-body' ?>">
<?php if (!$isAuthPage): ?>
<header class="topbar">
    <div class="container topbar-inner">
        <a href="<?= View::e($base) ?>/<?= $user ? 'dashboard' : '' ?>" class="brand" aria-label="TaskFlow Home">
            <span class="brand-mark" aria-hidden="true">TF</span>
            <span class="brand-text">
                <strong>TaskFlow</strong>
                <small>Team Collaboration</small>
            </span>
        </a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <?php if ($user): ?>
            <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
                <a href="<?= View::e($base) ?>/dashboard" class="nav-link <?= $reqPath === '/dashboard' ? 'is-active' : '' ?>">Dashboard</a>
                <a href="<?= View::e($base) ?>/projects" class="nav-link <?= str_starts_with($reqPath, '/projects') ? 'is-active' : '' ?>">Projects</a>
                <a href="<?= View::e($base) ?>/tasks" class="nav-link <?= str_starts_with($reqPath, '/tasks') ? 'is-active' : '' ?>">Tasks</a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= View::e($base) ?>/users" class="nav-link <?= str_starts_with($reqPath, '/users') ? 'is-active' : '' ?>">Team</a>
                <?php endif; ?>
            </nav>

            <div class="topbar-user">
                <div class="user-chip">
                    <span class="avatar-circle"><?= View::e(strtoupper(substr($user['username'], 0, 1))) ?></span>
                    <div class="user-meta">
                        <span class="user-name"><?= View::e($user['username']) ?></span>
                        <span class="role-badge role-<?= View::e($user['role']) ?>"><?= View::e(ucfirst($user['role'])) ?></span>
                    </div>
                </div>
                <form action="<?= View::e($base) ?>/logout" method="post" class="inline-form">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Sign Out</button>
                </form>
            </div>
        <?php else: ?>
            <nav class="main-nav" id="mainNav" aria-label="Public Navigation">
                <a href="<?= View::e($base) ?>/" class="nav-link <?= ($reqPath === '/' || $reqPath === '/home') ? 'is-active' : '' ?>">Home</a>
                <a href="<?= View::e($base) ?>/projects" class="nav-link" data-requires-auth="Projects Workspace">Projects</a>
                <a href="<?= View::e($base) ?>/tasks" class="nav-link" data-requires-auth="Task Board">Tasks</a>
            </nav>

            <div class="topbar-user">
                <a href="<?= View::e($base) ?>/login" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="<?= View::e($base) ?>/register" class="btn btn-primary btn-sm">Sign Up</a>
            </div>
        <?php endif; ?>
    </div>
</header>
<?php endif; ?>

<main class="<?= $isAuthPage ? 'auth-wrapper' : 'container main-content' ?>">
<?php if ($flash): ?>
    <div class="alert alert-<?= View::e($flash['type']) ?>" role="alert" data-auto-dismiss="5000">
        <span><?= View::e($flash['message']) ?></span>
        <button type="button" class="alert-close" aria-label="Dismiss">&times;</button>
    </div>
<?php endif; ?>
