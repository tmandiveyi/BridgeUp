<?php
/**
 * Withdraw a pending application (POST-only, student only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // TODO (Serge): Verify student owns application and set status to 'withdrawn'.
    flash('info', 'Withdraw application handler stub called.');
    redirect('dashboard/student.php');
}

$page_title = 'Withdraw Application';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Withdraw Application</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">POST-only endpoint for withdrawing a pending task application.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
