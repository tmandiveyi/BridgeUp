<?php
/**
 * Add a comment to a task (POST-only, authenticated users).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Tapiwa): Validate task_id and body, insert comment, redirect back to task view.
    flash('info', 'Add comment handler stub called.');
    redirect('tasks/index.php');
}

$page_title = 'Add Comment';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Add Comment</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">POST-only endpoint for posting a comment on a task.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
