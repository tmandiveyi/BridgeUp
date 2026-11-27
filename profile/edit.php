<?php
/**
 * Edit own profile page.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$page_title = 'Edit Profile';
$page_css = 'profile.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Edit Profile</h1>
    <p class="todo-notice">TODO (owner: Jacklyn)</p>
    <p class="muted">Stub for updating profile details, photo upload, and skills.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
