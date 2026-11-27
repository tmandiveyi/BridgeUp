<?php
/**
 * View a single confirmed volunteer record / certificate.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$page_title = 'Volunteer Record';
$page_css = 'records.css';
require __DIR__ . '/../includes/header.php';
?>

<section class="card">
    <h1>Volunteer Record</h1>
    <p class="todo-notice">TODO (owner: Serge)</p>
    <p class="muted">Stub for displaying a single confirmed volunteer record and its verification code.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
