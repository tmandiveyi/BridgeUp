<?php
/**
 * Admin user directory and status management.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$page_title = 'Manage Users';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Manage Users</h1>
    <p class="todo-notice">TODO (owner: Nasir)</p>
    <p class="muted">Stub for listing all users (students, NGOs, admins) and filtering by role or status.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
