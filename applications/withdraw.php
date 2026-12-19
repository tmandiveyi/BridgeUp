<?php
/**
 * Lets a student pull back an application while it is still pending.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

csrf_check();

$applicationId = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT);
if (!$applicationId) {
    http_response_code(400);
    exit('Invalid application.');
}

// student_id in the WHERE means nobody can withdraw someone else's application.
$stmt = db()->prepare("UPDATE applications SET status = 'withdrawn' WHERE id = ? AND student_id = ? AND status = 'pending'");
$stmt->execute([$applicationId, (int) $user['id']]);

if ($stmt->rowCount() === 1) {
    flash('success', 'Your application has been withdrawn.');
} else {
    flash('error', 'Only your own pending applications can be withdrawn.');
}

redirect('dashboard/student.php#applications');
