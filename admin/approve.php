<?php
/**
 * Approve or reject an NGO account. POST only, admins only.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

csrf_check();

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$decision = $_POST['decision'] ?? '';
$back = ($_POST['back'] ?? '') === 'users' ? 'admin/users.php' : 'admin/index.php';

$statuses = ['approve' => 'active', 'reject' => 'rejected'];
if (!$userId || !isset($statuses[$decision])) {
    flash('error', 'Invalid request.');
    redirect($back);
}

// role = 'ngo' keeps this from touching student or admin accounts.
$stmt = db()->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'ngo'");
$stmt->execute([$statuses[$decision], $userId]);

if ($stmt->rowCount() === 1) {
    flash('success', $decision === 'approve' ? 'NGO approved. They can now post tasks.' : 'NGO account rejected.');
} else {
    flash('warning', 'Nothing changed. The account may already have that status.');
}

redirect($back);
