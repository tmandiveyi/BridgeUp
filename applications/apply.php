<?php
/**
 * Apply to an open task (student only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$page_title = 'Apply for Task';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Apply for Task</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for students to submit an application message for an open task.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
