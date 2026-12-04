<?php
/** Delete a comment only when the requester authored it or is an admin. */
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
if (($user['status'] ?? '') !== 'active') abort_403('Only active users can delete comments.');
$commentId = filter_input(INPUT_POST, 'comment_id', FILTER_VALIDATE_INT);
if (!$commentId) {
    http_response_code(400);
    exit('Invalid comment.');
}
$pdo = db();
// Load the comment's real author and task before checking delete permission.
$find = $pdo->prepare('SELECT id, task_id, user_id FROM comments WHERE id = :id');
$find->execute([':id' => $commentId]);
$comment = $find->fetch();
if (!$comment) {
    http_response_code(404);
    exit('Comment not found.');
}
if (($user['role'] ?? '') !== 'admin' && (int) $comment['user_id'] !== (int) $user['id']) abort_403('You can delete only your own comments.');
$delete = $pdo->prepare('DELETE FROM comments WHERE id = :id');
$delete->execute([':id' => $commentId]);
flash('success', 'The comment has been deleted.');
redirect('tasks/view.php?id=' . (int) $comment['task_id'] . '#comments-heading');
