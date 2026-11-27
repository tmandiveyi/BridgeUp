<?php
/**
 * User registration page (student or NGO).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Register';
$page_css = 'auth.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Register</h1>
    <p class="todo-notice">TODO (owner: Jacklyn)</p>
    <p class="muted">Stub for student and NGO account registration (NGOs start as pending until approved by an admin).</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
