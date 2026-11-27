<?php
/**
 * Cancel an open/assigned task (POST-only, NGO owner).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Tapiwa): Verify task ownership and update status to 'cancelled'.
    flash('info', 'Task cancel handler stub called.');
    redirect('dashboard/ngo.php');
}

$page_title = 'Cancel Task';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Cancel Task</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">POST-only endpoint for cancelling a task.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
