<?php
/**
 * Student dashboard: applications, active tasks, and hours summary.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$page_title = 'Student Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Student Dashboard</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for tracking submitted applications, assigned tasks, and earned volunteer hours.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
