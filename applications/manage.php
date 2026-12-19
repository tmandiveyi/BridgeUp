<?php
/**
 * NGO view of everyone who applied for one of its tasks.
 * Accepting a student assigns the task to them and closes the other applications.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('ngo');
if ($user['status'] !== 'active') {
    abort_403('Your NGO account must be approved before you can manage applications.');
}

$pdo = db();
$taskId = filter_input(INPUT_GET, 'task_id', FILTER_VALIDATE_INT);
if (!$taskId) {
    http_response_code(400);
    exit('Invalid task.');
}

$stmt = $pdo->prepare('SELECT id, ngo_id, title, hours, status, assigned_student_id FROM tasks WHERE id = ?');
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}
if ((int) $task['ngo_id'] !== (int) $user['id']) {
    abort_403('You can only manage applications for your own tasks.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $applicationId = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';

    $find = $pdo->prepare("SELECT id, student_id, status FROM applications WHERE id = ? AND task_id = ?");
    $find->execute([$applicationId, $taskId]);
    $application = $find->fetch();

    if (!$application || $application['status'] !== 'pending') {
        flash('error', 'That application can no longer be changed.');
        redirect('applications/manage.php?task_id=' . $taskId);
    }

    if ($action === 'accept') {
        if ($task['status'] !== 'open') {
            flash('error', 'This task already has a volunteer.');
            redirect('applications/manage.php?task_id=' . $taskId);
        }

        $pdo->beginTransaction();
        try {
            // The status check in the WHERE stops two accepts racing each other.
            $assign = $pdo->prepare("UPDATE tasks SET status = 'assigned', assigned_student_id = ? WHERE id = ? AND status = 'open'");
            $assign->execute([(int) $application['student_id'], $taskId]);

            if ($assign->rowCount() !== 1) {
                throw new RuntimeException('Task was already assigned.');
            }

            $pdo->prepare("UPDATE applications SET status = 'accepted' WHERE id = ?")->execute([$application['id']]);
            $pdo->prepare("UPDATE applications SET status = 'rejected' WHERE task_id = ? AND id <> ? AND status = 'pending'")
                ->execute([$taskId, $application['id']]);

            $pdo->commit();
            flash('success', 'Student accepted. The task is now assigned to them.');
        } catch (Throwable $ex) {
            $pdo->rollBack();
            error_log($ex->getMessage());
            flash('error', 'Could not assign the task. Please try again.');
        }
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE applications SET status = 'rejected' WHERE id = ?")->execute([$application['id']]);
        flash('success', 'Application declined.');
    } else {
        flash('error', 'Unknown action.');
    }

    redirect('applications/manage.php?task_id=' . $taskId);
}

$stmt = $pdo->prepare(
    "SELECT a.id, a.message, a.status, a.created_at,
            u.id AS student_id, u.name, u.email, u.photo,
            sp.university, sp.bio,
            (SELECT GROUP_CONCAT(s.name ORDER BY s.name SEPARATOR ', ')
               FROM user_skills us JOIN skills s ON s.id = us.skill_id
              WHERE us.user_id = u.id) AS skills,
            (SELECT COALESCE(SUM(vr.hours), 0) FROM volunteer_records vr WHERE vr.student_id = u.id) AS verified_hours
     FROM applications a
     JOIN users u ON u.id = a.student_id
     LEFT JOIN student_profiles sp ON sp.user_id = u.id
     WHERE a.task_id = ?
     ORDER BY FIELD(a.status, 'accepted', 'pending', 'rejected', 'withdrawn'), a.created_at"
);
$stmt->execute([$taskId]);
$applications = $stmt->fetchAll();

$page_title = 'Applicants';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="<?= e(base_url('dashboard/ngo.php')) ?>">Dashboard</a>
        <span>/</span>
        <a href="<?= e(base_url('tasks/view.php?id=' . (int) $task['id'])) ?>"><?= e($task['title']) ?></a>
        <span>/</span>
        <span>Applicants</span>
    </nav>

    <header class="page-head">
        <div>
            <p class="eyebrow"><?= (int) $task['hours'] ?> hour task &middot; <?= e(ucfirst($task['status'])) ?></p>
            <h1>Applicants for “<?= e($task['title']) ?>”</h1>
            <p>Pick one student. Everyone else who applied will be told the spot is taken.</p>
        </div>
    </header>

    <?php if (!$applications): ?>
        <div class="empty-state">
            <h2>No applications yet</h2>
            <p>Students who apply will show up here. Sharing the task link can help.</p>
        </div>
    <?php else: ?>
        <div class="applicant-list">
            <?php foreach ($applications as $app): ?>
                <article class="applicant-card">
                    <img class="applicant-photo" src="<?= e(photo_url(['photo' => $app['photo']])) ?>" alt="">
                    <div class="applicant-body">
                        <div class="applicant-head">
                            <h2><?= e($app['name']) ?></h2>
                            <span class="status status-<?= e($app['status'] === 'accepted' ? 'completed' : ($app['status'] === 'pending' ? 'open' : 'cancelled')) ?>"><?= e(ucfirst($app['status'])) ?></span>
                        </div>
                        <p class="muted"><?= e($app['university'] ?: 'University not given') ?> &middot; <?= (int) $app['verified_hours'] ?> verified hours so far</p>
                        <?php if ($app['skills']): ?>
                            <p><strong>Skills:</strong> <?= e($app['skills']) ?></p>
                        <?php endif; ?>
                        <?php if ($app['bio']): ?>
                            <p><?= e($app['bio']) ?></p>
                        <?php endif; ?>
                        <?php if ($app['message']): ?>
                            <blockquote class="applicant-message"><?= nl2br(e($app['message'])) ?></blockquote>
                        <?php endif; ?>
                        <p class="muted small">Applied <?= e(date('j M Y', strtotime($app['created_at']))) ?></p>

                        <?php if ($app['status'] === 'pending' && $task['status'] === 'open'): ?>
                            <div class="button-row">
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="application_id" value="<?= (int) $app['id'] ?>">
                                    <input type="hidden" name="action" value="accept">
                                    <button class="btn btn-gold" type="submit">Accept</button>
                                </form>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="application_id" value="<?= (int) $app['id'] ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button class="btn btn-outline" type="submit">Decline</button>
                                </form>
                            </div>
                        <?php elseif ($app['status'] === 'accepted'): ?>
                            <p><a class="text-link" href="mailto:<?= e($app['email']) ?>">Email <?= e($app['name']) ?></a></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
