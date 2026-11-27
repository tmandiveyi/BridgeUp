<?php
/**
 * Public task directory with search and filters.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Browse Tasks';
$page_css = 'tasks.css';
$include_tasks_js = true;
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Browse Tasks</h1>
    <p class="todo-notice">TODO (owner: Tapiwa)</p>
    <p class="muted">Stub for listing open tasks with keyword, skill, and hours filters.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
