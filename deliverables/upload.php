<?php
/**
 * Upload a deliverable for an assigned task (student only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$page_title = 'Upload Deliverable';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Upload Deliverable</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for assigned students to upload a deliverable file and transition the task to submitted.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
