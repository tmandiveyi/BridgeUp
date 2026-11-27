<?php
/**
 * Admin overview and pending NGO approvals queue.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$page_title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Admin Dashboard</h1>
    <p class="todo-notice">TODO (owner: Nasir)</p>
    <p class="muted">Stub for reviewing pending NGO registrations and platform moderation queues.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
