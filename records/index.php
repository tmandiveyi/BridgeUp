<?php
/**
 * A student's list of confirmed volunteer records.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('student');

$stmt = db()->prepare(
    'SELECT vr.id, vr.hours, vr.record_code, vr.confirmed_at, vr.ngo_note,
            t.title, COALESCE(np.org_name, u.name) AS org_name
     FROM volunteer_records vr
     JOIN tasks t ON t.id = vr.task_id
     JOIN users u ON u.id = vr.ngo_id
     LEFT JOIN ngo_profiles np ON np.user_id = vr.ngo_id
     WHERE vr.student_id = ?
     ORDER BY vr.confirmed_at DESC'
);
$stmt->execute([(int) $user['id']]);
$records = $stmt->fetchAll();

$totalHours = array_sum(array_column($records, 'hours'));
$ngoCount = count(array_unique(array_column($records, 'org_name')));

$page_title = 'My volunteer records';
$page_css = ['tasks.css', 'records.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <header class="page-head">
        <div>
            <p class="eyebrow">Confirmed by the NGOs you helped</p>
            <h1>My volunteer records</h1>
            <p>Each record has a code anyone can use to check it on BridgeUp.</p>
        </div>
    </header>

    <div class="record-totals">
        <div><strong><?= (int) $totalHours ?></strong><span>verified hours</span></div>
        <div><strong><?= count($records) ?></strong><span>tasks completed</span></div>
        <div><strong><?= (int) $ngoCount ?></strong><span>organisations helped</span></div>
    </div>

    <?php if (!$records): ?>
        <div class="empty-state">
            <h2>No records yet</h2>
            <p>When an NGO marks one of your tasks complete, the record shows up here.</p>
            <a class="btn btn-gold" href="<?= e(base_url('tasks/index.php')) ?>">Find a task</a>
        </div>
    <?php else: ?>
        <div class="record-list">
            <?php foreach ($records as $r): ?>
                <article class="record-row">
                    <div>
                        <h2><?= e($r['title']) ?></h2>
                        <p class="muted"><?= e($r['org_name']) ?> &middot; confirmed <?= e(date('j M Y', strtotime($r['confirmed_at']))) ?></p>
                        <?php if ($r['ngo_note']): ?><p class="record-quote">“<?= e($r['ngo_note']) ?>”</p><?php endif; ?>
                    </div>
                    <div class="record-side">
                        <strong><?= (int) $r['hours'] ?> hrs</strong>
                        <code><?= e($r['record_code']) ?></code>
                        <a class="text-link" href="<?= e(base_url('records/view.php?code=' . rawurlencode($r['record_code']))) ?>">View certificate</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
