<?php
/**
 * NGO review of submitted work.
 * "complete" closes the task and issues the student's volunteer record.
 * "revise" sends it back to the student for changes.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('ngo');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

csrf_check();

if ($user['status'] !== 'active') {
    abort_403('Your NGO account must be approved first.');
}

$taskId = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? 'complete';
$note = trim((string) ($_POST['ngo_note'] ?? ''));

$pdo = db();
$stmt = $pdo->prepare('SELECT id, ngo_id, hours, status, assigned_student_id FROM tasks WHERE id = ?');
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}
if ((int) $task['ngo_id'] !== (int) $user['id']) {
    abort_403('You can only review your own tasks.');
}
if ($task['status'] !== 'submitted' || !$task['assigned_student_id']) {
    flash('error', 'Only tasks with submitted work can be reviewed.');
    redirect('tasks/view.php?id=' . (int) $task['id']);
}
if (mb_strlen($note) > 1000) {
    flash('error', 'Keep your note under 1,000 characters.');
    redirect('tasks/view.php?id=' . (int) $task['id']);
}

if ($action === 'revise') {
    $pdo->prepare("UPDATE tasks SET status = 'assigned' WHERE id = ? AND status = 'submitted'")->execute([$task['id']]);

    // Leave the feedback on the task thread so the student sees it.
    if ($note !== '') {
        $pdo->prepare('INSERT INTO comments (task_id, user_id, body) VALUES (?, ?, ?)')
            ->execute([$task['id'], (int) $user['id'], 'Changes requested: ' . $note]);
    }
    flash('success', 'Sent back to the student for changes.');
    redirect('tasks/view.php?id=' . (int) $task['id']);
}

$pdo->beginTransaction();
try {
    $done = $pdo->prepare("UPDATE tasks SET status = 'completed' WHERE id = ? AND status = 'submitted'");
    $done->execute([$task['id']]);
    if ($done->rowCount() !== 1) {
        throw new RuntimeException('Task changed while completing.');
    }

    // Short, readable code people can use to verify the record later.
    $code = 'BU-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));

    $pdo->prepare('INSERT INTO volunteer_records (task_id, student_id, ngo_id, hours, ngo_note, record_code) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$task['id'], $task['assigned_student_id'], $user['id'], $task['hours'], $note === '' ? null : $note, $code]);

    $pdo->commit();
    flash('success', 'Task completed. A volunteer record (' . $code . ') has been issued to the student.');
} catch (Throwable $ex) {
    $pdo->rollBack();
    error_log($ex->getMessage());
    flash('error', 'Could not complete the task. Please try again.');
}

redirect('tasks/view.php?id=' . (int) $task['id']);
