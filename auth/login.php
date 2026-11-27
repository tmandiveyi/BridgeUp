<?php
/**
 * User login page.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Log In';
$page_css = 'auth.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Log In</h1>
    <p class="todo-notice">TODO (owner: Jacklyn)</p>
    <p class="muted">Stub for email/password login (verify password_hash and block pending/rejected NGOs).</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
