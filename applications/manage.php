<?php
/**
 * Review and accept/reject applications for an NGO's task (NGO only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('ngo');

$page_title = 'Manage Applications';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Manage Applications</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for NGOs to review applicants and assign one student to a task.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
