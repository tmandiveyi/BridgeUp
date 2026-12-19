<?php
/**
 * Submit an application for an open task (student only).
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

csrf_check();

$user = current_user();
if (($user['status'] ?? '') !== 'active') {
    abort_403('Only active students can apply for tasks.');
}

$queryTaskId = filter_input(INPUT_GET, 'task_id', FILTER_VALIDATE_INT);
$postedTaskId = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
if (!$queryTaskId || !$postedTaskId || $queryTaskId !== $postedTaskId) {
    http_response_code(400);
    exit('Invalid task.');
}

$message = trim((string) ($_POST['message'] ?? ''));
$pdo = db();

$taskStmt = $pdo->prepare("SELECT t.id, t.status FROM tasks t JOIN users u ON u.id = t.ngo_id AND u.status = 'active' WHERE t.id = :id");
$taskStmt->execute([':id' => $queryTaskId]);
$task = $taskStmt->fetch();

if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}

if ($task['status'] !== 'open') {
    flash('error', 'This task is no longer open for applications.');
    redirect('tasks/view.php?id=' . $queryTaskId);
}

$existingStmt = $pdo->prepare(
    'SELECT id FROM applications WHERE task_id = :task_id AND student_id = :student_id'
);
$existingStmt->execute([
    ':task_id' => $queryTaskId,
    ':student_id' => (int) $user['id'],
]);

if ($existingStmt->fetchColumn()) {
    flash('warning', 'You have already applied for this task.');
    redirect('tasks/view.php?id=' . $queryTaskId);
}

$insertStmt = $pdo->prepare(
    'INSERT INTO applications (task_id, student_id, message) VALUES (:task_id, :student_id, :message)'
);
$insertStmt->execute([
    ':task_id' => $queryTaskId,
    ':student_id' => (int) $user['id'],
    ':message' => $message === '' ? null : $message,
]);

flash('success', 'Your application has been submitted.');
redirect('tasks/view.php?id=' . $queryTaskId);
