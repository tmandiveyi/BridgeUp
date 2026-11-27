<?php
/**
 * Mark a submitted task complete and issue a volunteer record (POST-only, NGO owner).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Serge): Verify NGO owns task, mark task 'completed', insert volunteer_records row.
    flash('info', 'Complete task handler stub called.');
    redirect('dashboard/ngo.php');
}

$page_title = 'Complete Task';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Complete Task</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">POST-only endpoint for NGOs to mark a task complete and issue a volunteer record.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
