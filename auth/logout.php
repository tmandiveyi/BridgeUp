<?php
/**
 * Logout handler (POST-only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    logout_user();
    flash('info', 'You have been logged out.');
    redirect('index.php');
}

$page_title = 'Log Out';
$page_css = 'auth.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Log Out</h1>
    <p class="todo-notice">TODO (owner: Jacklyn)</p>
    <form method="post" action="<?= e(base_url('auth/logout.php')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary">Confirm Log Out</button>
    </form>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
