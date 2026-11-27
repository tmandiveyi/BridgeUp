<?php
/**
 * NGO dashboard: posted tasks, applicant counts, and pending reviews.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

$page_title = 'NGO Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>NGO Dashboard</h1>
    <p class="todo-notice">TODO (owner: Nasir)</p>
    <p class="muted">Stub for managing posted tasks, incoming applications, and submitted deliverables.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
