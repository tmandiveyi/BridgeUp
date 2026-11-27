<?php
/**
 * Task detail page (public).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Task Details';
$page_css = 'tasks.css';
$include_tasks_js = true;
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Task Details</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">Stub for viewing task details, required skills, comments, and role actions.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
