<?php
/**
 * Delete a comment from a task (POST-only, comment author or admin).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Tapiwa): Verify comment ownership/permissions, delete comment, redirect back.
    flash('info', 'Delete comment handler stub called.');
    redirect('tasks/index.php');
}

$page_title = 'Delete Comment';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Delete Comment</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">POST-only endpoint for deleting a comment.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
