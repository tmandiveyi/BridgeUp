<?php
/**
 * List of confirmed volunteer records for the logged-in student.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$page_title = 'My Volunteer Records';
$page_css = 'records.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>My Volunteer Records</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for listing confirmed volunteer tasks, hours earned, and NGO confirmations.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
