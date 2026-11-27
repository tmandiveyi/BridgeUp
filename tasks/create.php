<?php
/**
 * Create a new task (NGO only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

$page_title = 'Post a Task';
$page_css = 'tasks.css';
$include_tasks_js = true;
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Post a Task</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">Stub for NGOs to create a 2&ndash;10 hour task and tag required skills.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
