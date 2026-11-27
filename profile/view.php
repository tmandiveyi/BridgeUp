<?php
/**
 * User profile view page.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$page_title = 'Profile';
$page_css = 'profile.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Profile</h1>
    <p class="todo-notice">TODO (owner: Jacklyn)</p>
    <p class="muted">Stub for viewing a student or NGO profile, photo, and skills.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
