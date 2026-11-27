<?php
/**
 * Edit an existing task (NGO owner only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

$page_title = 'Edit Task';
$page_css = 'tasks.css';
$include_tasks_js = true;
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Edit Task</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">Stub for NGOs to edit an open task they own.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
