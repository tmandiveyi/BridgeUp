<?php
/** Cancel an open task owned by the active NGO. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('ngo');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
csrf_check();
$user = current_user();
if (($user['status'] ?? '') !== 'active') abort_403('Only active NGO accounts can cancel tasks.');
$taskId = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
if (!$taskId) {
    http_response_code(400);
    exit('Invalid task.');
}
// The owner and open-status rules are part of the update itself, not just the page UI.
$stmt = db()->prepare("UPDATE tasks SET status = 'cancelled' WHERE id = :id AND ngo_id = :ngo_id AND status = 'open'");
$stmt->execute([':id' => $taskId, ':ngo_id' => (int) $user['id']]);
if ($stmt->rowCount() !== 1) {
    $check = db()->prepare('SELECT ngo_id, status FROM tasks WHERE id = :id');
    $check->execute([':id' => $taskId]);
    $task = $check->fetch();
    if (!$task) {
        http_response_code(404);
        exit('Task not found.');
    }
    if ((int) $task['ngo_id'] !== (int) $user['id']) abort_403('You can only cancel tasks posted by your NGO.');
    flash('error', 'Only open tasks can be cancelled.');
    redirect('tasks/view.php?id=' . $taskId);
}
flash('success', 'Your task has been cancelled.');
redirect('tasks/view.php?id=' . $taskId);
