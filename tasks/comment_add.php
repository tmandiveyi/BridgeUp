<?php
/** Add a comment to an existing task. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
csrf_check();
$user = current_user();
if (($user['status'] ?? '') !== 'active') abort_403('Only active users can comment.');
$taskId = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
$body = trim((string) ($_POST['body'] ?? ''));
if (!$taskId) {
    http_response_code(400);
    exit('Invalid task.');
}
// Confirm the task exists before adding a comment to it.
$pdo = db();
$taskCheck = $pdo->prepare('SELECT id FROM tasks WHERE id = :id');
$taskCheck->execute([':id' => $taskId]);
if (!$taskCheck->fetchColumn()) {
    http_response_code(404);
    exit('Task not found.');
}
if (preg_match('/^.{1,1000}$/us', $body) !== 1) {
    flash('error', 'Write a comment of 1 to 1,000 characters.');
    redirect('tasks/view.php?id=' . $taskId . '#comments-heading');
}
// Store the signed-in user's ID from the session, never a submitted author ID.
$insert = $pdo->prepare('INSERT INTO comments (task_id, user_id, body) VALUES (:task_id, :user_id, :body)');
$insert->execute([':task_id' => $taskId, ':user_id' => (int) $user['id'], ':body' => $body]);
flash('success', 'Your comment has been posted.');
redirect('tasks/view.php?id=' . $taskId . '#comments-heading');
