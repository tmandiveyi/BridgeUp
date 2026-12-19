<?php
/**
 * NGO dashboard: the organisation's tasks, hours received and the students who helped.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('ngo');
$ngoId = (int) $user['id'];
$pdo = db();

$stmt = $pdo->prepare('SELECT org_name, location FROM ngo_profiles WHERE user_id = ?');
$stmt->execute([$ngoId]);
$profile = $stmt->fetch() ?: ['org_name' => $user['name'], 'location' => ''];

$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS posted,
            SUM(status = 'open') AS open_count,
            SUM(status IN ('assigned', 'submitted')) AS in_progress,
            SUM(status = 'completed') AS completed
     FROM tasks WHERE ngo_id = ?"
);
$stmt->execute([$ngoId]);
$counts = array_map('intval', $stmt->fetch());

$stmt = $pdo->prepare('SELECT COALESCE(SUM(hours), 0) AS hours, COUNT(DISTINCT student_id) AS volunteers FROM volunteer_records WHERE ngo_id = ?');
$stmt->execute([$ngoId]);
$impact = array_map('intval', $stmt->fetch());

// Everything except cancelled tasks, with how many people are waiting on a decision.
$stmt = $pdo->prepare(
    "SELECT t.id, t.title, t.hours, t.status, t.created_at, s.name AS student_name,
            (SELECT COUNT(*) FROM applications a WHERE a.task_id = t.id AND a.status = 'pending') AS pending_apps
     FROM tasks t
     LEFT JOIN users s ON s.id = t.assigned_student_id
     WHERE t.ngo_id = ? AND t.status <> 'cancelled'
     ORDER BY FIELD(t.status, 'submitted', 'open', 'assigned', 'completed'), t.created_at DESC"
);
$stmt->execute([$ngoId]);
$tasks = $stmt->fetchAll();

$needsReview = array_filter($tasks, fn ($t) => $t['status'] === 'submitted');

$stmt = $pdo->prepare(
    'SELECT u.name, u.photo, sp.university, COUNT(*) AS tasks_done, SUM(vr.hours) AS hours, MAX(vr.confirmed_at) AS last_done
     FROM volunteer_records vr
     JOIN users u ON u.id = vr.student_id
     LEFT JOIN student_profiles sp ON sp.user_id = u.id
     WHERE vr.ngo_id = ?
     GROUP BY u.id, u.name, u.photo, sp.university
     ORDER BY hours DESC'
);
$stmt->execute([$ngoId]);
$volunteers = $stmt->fetchAll();

$page_title = 'NGO dashboard';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <header class="page-head dash-head">
        <div>
            <p class="eyebrow"><?= e($profile['location'] ?: 'Ghana') ?></p>
            <h1><?= e($profile['org_name']) ?></h1>
            <p>Your tasks, the hours students have given and who helped.</p>
        </div>
        <?php if ($user['status'] === 'active'): ?>
            <a class="btn btn-gold" href="<?= e(base_url('tasks/create.php')) ?>">Post a task</a>
        <?php endif; ?>
    </header>

    <?php if ($user['status'] !== 'active'): ?>
        <div class="flash flash-warning">Your account is waiting for admin approval. You can post tasks once it is approved.</div>
    <?php endif; ?>

    <section class="stat-row" aria-label="Summary">
        <div class="stat"><strong><?= $counts['posted'] ?></strong><span>Tasks posted</span></div>
        <div class="stat"><strong><?= $counts['open_count'] ?></strong><span>Open</span></div>
        <div class="stat"><strong><?= $counts['in_progress'] ?></strong><span>In progress</span></div>
        <div class="stat"><strong><?= $counts['completed'] ?></strong><span>Completed</span></div>
        <div class="stat stat-gold"><strong><?= $impact['hours'] ?></strong><span>Volunteer hours received</span></div>
        <div class="stat"><strong><?= $impact['volunteers'] ?></strong><span>Volunteers</span></div>
    </section>

    <?php if ($needsReview): ?>
        <section class="dash-panel dash-alert">
            <h2>Waiting for your review</h2>
            <?php foreach ($needsReview as $t): ?>
                <p><a href="<?= e(base_url('tasks/view.php?id=' . (int) $t['id'])) ?>"><?= e($t['title']) ?></a> — <?= e($t['student_name']) ?> has submitted their work.</p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="dash-panel">
        <h2>My tasks</h2>
        <?php if (!$tasks): ?>
            <p class="muted">You haven't posted anything yet. A good first task is something one student can finish in an afternoon.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Task</th><th>Hours</th><th>Status</th><th>Volunteer</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td><a href="<?= e(base_url('tasks/view.php?id=' . (int) $t['id'])) ?>"><?= e($t['title']) ?></a></td>
                            <td><?= (int) $t['hours'] ?></td>
                            <td><span class="status status-<?= e($t['status']) ?>"><?= e(ucfirst($t['status'])) ?></span></td>
                            <td><?= e($t['student_name'] ?? '—') ?></td>
                            <td>
                                <?php if ($t['status'] === 'open'): ?>
                                    <a class="text-link" href="<?= e(base_url('applications/manage.php?task_id=' . (int) $t['id'])) ?>">
                                        <?= (int) $t['pending_apps'] ?> applicant<?= (int) $t['pending_apps'] === 1 ? '' : 's' ?>
                                    </a>
                                <?php elseif ($t['status'] === 'submitted'): ?>
                                    <a class="text-link" href="<?= e(base_url('tasks/view.php?id=' . (int) $t['id'])) ?>">Review work</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="dash-panel">
        <h2>Volunteers who helped</h2>
        <?php if (!$volunteers): ?>
            <p class="muted">Students show up here once you mark their work complete.</p>
        <?php else: ?>
            <div class="volunteer-grid">
                <?php foreach ($volunteers as $v): ?>
                    <div class="volunteer">
                        <img src="<?= e(photo_url(['photo' => $v['photo']])) ?>" alt="">
                        <div>
                            <strong><?= e($v['name']) ?></strong>
                            <span class="muted"><?= e($v['university'] ?: '') ?></span>
                            <span><?= (int) $v['hours'] ?> hrs over <?= (int) $v['tasks_done'] ?> task<?= (int) $v['tasks_done'] === 1 ? '' : 's' ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
