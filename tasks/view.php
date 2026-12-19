<?php
/** Show a task, its skills, comments, and role-based links. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = db();
$taskId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$task = null;

// Get the task and NGO details together for the header and location card.
if ($taskId > 0) {
    $stmt = $pdo->prepare(
        'SELECT t.*, u.name AS ngo_name, u.status AS ngo_status, np.org_name, np.location
         FROM tasks t
         JOIN users u ON u.id = t.ngo_id
         LEFT JOIN ngo_profiles np ON np.user_id = u.id
         WHERE t.id = :id'
    );
    $stmt->execute([':id' => $taskId]);
    $task = $stmt->fetch();
}

$viewer = current_user();

// Hide tasks of unapproved NGOs from everyone except that NGO and admins.
if ($task && $task['ngo_status'] !== 'active') {
    $canPeek = $viewer && ($viewer['role'] === 'admin' || (int) $viewer['id'] === (int) $task['ngo_id']);
    if (!$canPeek) {
        $task = null;
    }
}

if (!$task) {
    http_response_code(404);
}

$skills = [];
$comments = [];
$application = false;
$deliverables = [];
$canSeeWork = false;
$recordCode = false;
$isOwner = $task
    && $viewer
    && $viewer['role'] === 'ngo'
    && $viewer['status'] === 'active'
    && (int) $viewer['id'] === (int) $task['ngo_id'];

if ($task) {
    // These records belong to this task, so the ID comes from the fetched task row.
    $skillStmt = $pdo->prepare(
        'SELECT s.name
         FROM task_skills ts
         JOIN skills s ON s.id = ts.skill_id
         WHERE ts.task_id = :id
         ORDER BY s.name'
    );
    $skillStmt->execute([':id' => $task['id']]);
    $skills = $skillStmt->fetchAll(PDO::FETCH_COLUMN);

    $commentStmt = $pdo->prepare(
        'SELECT c.id, c.user_id, c.body, c.created_at, u.name, u.role, u.photo
         FROM comments c
         JOIN users u ON u.id = c.user_id
         WHERE c.task_id = :id
         ORDER BY c.created_at, c.id'
    );
    $commentStmt->execute([':id' => $task['id']]);
    $comments = $commentStmt->fetchAll();

    // Show a student the state of their own application, if one exists.
    if ($viewer && $viewer['role'] === 'student') {
        $applicationStmt = $pdo->prepare(
            'SELECT status FROM applications
             WHERE task_id = :task_id AND student_id = :student_id'
        );
        $applicationStmt->execute([
            ':task_id' => $task['id'],
            ':student_id' => (int) $viewer['id'],
        ]);
        $application = $applicationStmt->fetchColumn();
    }

    // Deliverables are private to the NGO, the assigned student and admins.
    $canSeeWork = $viewer && (
        $isOwner
        || $viewer['role'] === 'admin'
        || (int) $viewer['id'] === (int) $task['assigned_student_id']
    );
    if ($canSeeWork) {
        $workStmt = $pdo->prepare(
            'SELECT d.id, d.original_name, d.note, d.uploaded_at, u.name
             FROM deliverables d JOIN users u ON u.id = d.student_id
             WHERE d.task_id = :id ORDER BY d.uploaded_at DESC, d.id DESC'
        );
        $workStmt->execute([':id' => $task['id']]);
        $deliverables = $workStmt->fetchAll();
    }

    if ($task['status'] === 'completed') {
        $recStmt = $pdo->prepare('SELECT record_code FROM volunteer_records WHERE task_id = :id');
        $recStmt->execute([':id' => $task['id']]);
        $recordCode = $recStmt->fetchColumn();
    }
}

$page_title = $task ? $task['title'] : 'Task not found';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';

$statusLabel = $task ? ucfirst($task['status']) : '';
$orgName = $task ? ($task['org_name'] ?: $task['ngo_name']) : '';
$location = $task ? ($task['location'] ?: 'Location not specified') : '';
?>
<div class="tasks-page">
    <?php if (!$task): ?>
        <div class="empty-state">
            <h1>Task not found</h1>
            <p>That opportunity may have been removed or the link is invalid.</p>
            <a class="btn btn-outline" href="<?= e(base_url('tasks/index.php')) ?>">Browse tasks</a>
        </div>
    <?php else: ?>
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?= e(base_url('tasks/index.php')) ?>">Tasks</a>
            <span>/</span>
            <span><?= e($task['title']) ?></span>
        </nav>

        <div class="detail-layout">
            <article class="detail-main">
                <div class="detail-title">
                    <div>
                        <span class="status status-<?= e($task['status']) ?>"><?= e($statusLabel) ?></span>
                        <h1><?= e($task['title']) ?></h1>
                        <p><?= e($orgName) ?></p>
                    </div>
                    <?php if ($isOwner && $task['status'] === 'open'): ?>
                        <div class="button-row">
                            <a class="btn btn-outline" href="<?= e(base_url('tasks/edit.php?id=' . (int) $task['id'])) ?>">Edit</a>
                            <form method="post" action="<?= e(base_url('tasks/cancel.php')) ?>" onsubmit="return confirm('Cancel this task?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="task_id" value="<?= e((string) $task['id']) ?>">
                                <button class="btn btn-outline" type="submit">Cancel task</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-meta">
                    <div><span aria-hidden="true">◷</span><span><small>Time needed</small><b><?= e((string) $task['hours']) ?> hours</b></span></div>
                    <div><span aria-hidden="true">⌖</span><span><small>Location</small><b><?= e($location) ?></b></span></div>
                </div>

                <h2>About this task</h2>
                <p class="task-detail-description"><?= nl2br(e($task['description'])) ?></p>

                <h2>Skills that fit</h2>
                <div class="tag-row">
                    <?php if ($skills): ?>
                        <?php foreach ($skills as $skill): ?>
                            <span class="tag"><?= e($skill) ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span class="muted">No skills listed.</span>
                    <?php endif; ?>
                </div>

                <?php if ($canSeeWork): ?>
                    <h2>Submitted work</h2>
                    <?php if (!$deliverables): ?>
                        <p class="muted">Nothing uploaded yet.</p>
                    <?php else: ?>
                        <ul class="file-list">
                            <?php foreach ($deliverables as $d): ?>
                                <li>
                                    <span>
                                        <a href="<?= e(base_url('deliverables/download.php?id=' . (int) $d['id'])) ?>"><?= e($d['original_name']) ?></a>
                                        <?php if ($d['note']): ?><br><small><?= e($d['note']) ?></small><?php endif; ?>
                                    </span>
                                    <small class="muted"><?= e($d['name']) ?>, <?= e(date('j M Y', strtotime($d['uploaded_at']))) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php endif; ?>

                <section class="comments" aria-labelledby="comments-heading">
                    <h2 id="comments-heading">Questions &amp; comments <span><?= e((string) count($comments)) ?></span></h2>
                    <?php if (!$comments): ?>
                        <p class="no-comments">No questions yet. Start the conversation.</p>
                    <?php endif; ?>

                    <?php foreach ($comments as $comment): ?>
                        <?php
                        $canDelete = $viewer && (
                            $viewer['role'] === 'admin'
                            || (int) $viewer['id'] === (int) $comment['user_id']
                        );
                        ?>
                        <div class="comment">
                            <div class="avatar" aria-hidden="true">
                                <img src="<?= e(photo_url(['photo' => $comment['photo']])) ?>" alt="">
                            </div>
                            <div>
                                <p class="comment-meta">
                                    <b><?= e($comment['name']) ?></b>
                                    <?php if ($comment['role'] === 'ngo'): ?><span>NGO</span><?php endif; ?>
                                    <small><?= e(date('j M Y, g:i a', strtotime($comment['created_at']))) ?></small>
                                </p>
                                <p><?= nl2br(e($comment['body'])) ?></p>
                                <?php if ($canDelete): ?>
                                    <form method="post" action="<?= e(base_url('tasks/comment_delete.php')) ?>" class="comment-delete-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="comment_id" value="<?= e((string) $comment['id']) ?>">
                                        <button type="submit" class="text-link">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($viewer && $viewer['status'] === 'active'): ?>
                        <form class="comment-input" method="post" action="<?= e(base_url('tasks/comment_add.php')) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="task_id" value="<?= e((string) $task['id']) ?>">
                            <div class="avatar" aria-hidden="true"><?= e(strtoupper(substr($viewer['name'] ?: 'U', 0, 1))) ?></div>
                            <label>
                                <span class="sr-only">Ask a question or add a comment</span>
                                <input type="text" name="body" placeholder="Ask a question or add a comment…" maxlength="1000" required>
                            </label>
                            <button class="btn btn-primary" type="submit">Post</button>
                        </form>
                    <?php else: ?>
                        <p class="no-comments">
                            <a href="<?= e(base_url('auth/login.php')) ?>">Log in</a> to ask a question or comment.
                        </p>
                    <?php endif; ?>
                </section>
            </article>

            <aside class="detail-side">
                <div class="action-card">
                    <div class="action-hours">
                        <strong><?= e((string) $task['hours']) ?></strong>
                        <span>volunteer<br>hours</span>
                    </div>
                    <p>A focused task with a clear deliverable and verified impact.</p>

                    <?php if ($isOwner && $task['status'] === 'submitted'): ?>
                        <form class="review-box" method="post" action="<?= e(base_url('tasks/complete.php')) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="task_id" value="<?= e((string) $task['id']) ?>">
                            <label for="ngo-note">Note for the student's record (optional)</label>
                            <textarea id="ngo-note" name="ngo_note" rows="3" maxlength="1000"></textarea>
                            <button class="btn btn-gold" type="submit" name="action" value="complete">Mark complete →</button>
                            <button class="btn btn-outline" type="submit" name="action" value="revise">Ask for changes</button>
                        </form>
                    <?php elseif ($task['status'] === 'completed' && $recordCode && $canSeeWork): ?>
                        <a class="btn btn-gold" href="<?= e(base_url('records/view.php?code=' . rawurlencode($recordCode))) ?>">View volunteer record →</a>
                    <?php elseif ($isOwner && in_array($task['status'], ['open', 'assigned'], true)): ?>
                        <a class="btn btn-gold" href="<?= e(base_url('applications/manage.php?task_id=' . (int) $task['id'])) ?>">View applicants →</a>
                    <?php elseif ($viewer && $viewer['role'] === 'student' && in_array($task['status'], ['assigned', 'submitted'], true) && (int) $task['assigned_student_id'] === (int) $viewer['id']): ?>
                        <a class="btn btn-gold" href="<?= e(base_url('deliverables/upload.php?task_id=' . (int) $task['id'])) ?>">Upload work →</a>
                    <?php elseif ($viewer && $viewer['role'] === 'student' && $application): ?>
                        <button class="btn btn-gold" type="button" disabled><?= e($application === 'pending' ? 'Applied' : ucfirst((string) $application)) ?></button>
                    <?php elseif ($task['status'] === 'open' && $viewer && $viewer['role'] === 'student' && $viewer['status'] === 'active'): ?>
                        <!-- Application saving and validation belong to the applications module. -->
                        <form class="apply-form" method="post" action="<?= e(base_url('applications/apply.php?task_id=' . (int) $task['id'])) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="task_id" value="<?= e((string) $task['id']) ?>">
                            <label for="application-message">Message (optional)</label>
                            <textarea id="application-message" name="message" rows="4"></textarea>
                            <button class="btn btn-gold" type="submit">Apply for this task →</button>
                        </form>
                    <?php elseif ($task['status'] === 'open' && !$viewer): ?>
                        <a class="btn btn-gold" href="<?= e(base_url('auth/login.php')) ?>">Log in to apply →</a>
                    <?php else: ?>
                        <span class="status status-<?= e($task['status']) ?>"><?= e($statusLabel) ?></span>
                    <?php endif; ?>
                    <small>Applications are reviewed by the NGO.</small>
                </div>

                <div class="ngo-card">
                    <div class="ngo-icon large" aria-hidden="true">▦</div>
                    <div>
                        <small>Posted by</small>
                        <h3><?= e($orgName) ?></h3>
                        <p><?= e($location) ?></p>
                        <?php if ($task['ngo_status'] === 'active'): ?>
                            <span class="verified">Verified NGO</span>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
