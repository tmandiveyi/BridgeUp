<?php
/**
 * Shared page header and role-aware navigation bar.
 * Optional variables supported by pages before including this file:
 *   - string $page_title
 *   - string|array $page_css (filename(s) inside assets/css/)
 */

$user = current_user();
$role = $user['role'] ?? null;
$documentTitle = isset($page_title) && $page_title !== '' ? $page_title . ' - BridgeUp' : 'BridgeUp';

$extraCss = [];
if (!empty($page_css)) {
    $extraCss = is_array($page_css) ? $page_css : [$page_css];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($documentTitle) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
    <?php foreach ($extraCss as $cssFile): ?>
        <link rel="stylesheet" href="<?= e(base_url('assets/css/' . ltrim((string) $cssFile, '/'))) ?>">
    <?php endforeach; ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(base_url('index.php')) ?>" aria-label="BridgeUp home">
            <img class="brand-logo" src="<?= e(base_url('assets/images/bridgeup-logo.png')) ?>" alt="BridgeUp — Where Student Skills Meet Community Needs" width="88" height="58">
        </a>
        <nav class="site-nav" aria-label="Main navigation">
            <?php if ($user === null): ?>
                <a href="<?= e(base_url('index.php')) ?>">Home</a>
                <a href="<?= e(base_url('tasks/index.php')) ?>">Browse tasks</a>
                <a href="<?= e(base_url('about.php')) ?>">About</a>
                <a href="<?= e(base_url('auth/login.php')) ?>">Log in</a>
                <a class="nav-cta" href="<?= e(base_url('auth/register.php')) ?>">Register</a>
            <?php elseif ($role === 'student'): ?>
                <a href="<?= e(base_url('tasks/index.php')) ?>">Tasks</a>
                <a href="<?= e(base_url('dashboard/student.php')) ?>">My applications</a>
                <a href="<?= e(base_url('records/index.php')) ?>">My records</a>
                <a href="<?= e(base_url('profile/view.php')) ?>">Profile</a>
                <form class="nav-logout-form" method="post" action="<?= e(base_url('auth/logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="nav-link-btn">Log out</button>
                </form>
            <?php elseif ($role === 'ngo'): ?>
                <a href="<?= e(base_url('tasks/index.php')) ?>">Tasks</a>
                <a href="<?= e(base_url('tasks/create.php')) ?>">Post a task</a>
                <a href="<?= e(base_url('dashboard/ngo.php')) ?>">My dashboard</a>
                <a href="<?= e(base_url('profile/view.php')) ?>">Profile</a>
                <form class="nav-logout-form" method="post" action="<?= e(base_url('auth/logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="nav-link-btn">Log out</button>
                </form>
            <?php elseif ($role === 'admin'): ?>
                <a href="<?= e(base_url('admin/index.php')) ?>">Admin</a>
                <a href="<?= e(base_url('admin/impact.php')) ?>">Impact</a>
                <a href="<?= e(base_url('admin/users.php')) ?>">Users</a>
                <form class="nav-logout-form" method="post" action="<?= e(base_url('auth/logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="nav-link-btn">Log out</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container page-main">
<?php render_flash(); ?>
