<?php
/**
 * Approve or reject a pending NGO account (POST-only, admin only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Nasir): Validate NGO user_id and decision ('active' or 'rejected'), update users.status.
    flash('info', 'NGO approval handler stub called.');
    redirect('admin/index.php');
}

$page_title = 'Approve NGO';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Approve NGO</h1>
    <p class="todo-notice">TODO (owner: Nasir)</p>
    <p class="muted">POST-only endpoint for approving or rejecting pending NGO accounts.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
