<?php
/**
 * Authorized download endpoint for uploaded deliverables (assigned student, task NGO, or admin).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$page_title = 'Download Deliverable';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Download Deliverable</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for verifying permission and streaming a file from uploads/deliverables/.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
