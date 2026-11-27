<?php
/**
 * Admin platform impact metrics and SDG reporting summary.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$page_title = 'Platform Impact';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Platform Impact</h1>
    <p class="todo-notice">TODO (owner: Nasir)</p>
    <p class="muted">Stub for aggregate volunteer hours, completed tasks, active NGOs, and student participation stats.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
