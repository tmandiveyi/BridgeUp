<?php
/**
 * Impact report built around the measures we promised in the proposal:
 * tasks posted vs completed, hours delivered, sign-ups and returning NGOs.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/metrics.php';

require_role('admin');
$pdo = db();
$m = impact_metrics($pdo);

$byNgo = $pdo->query(
    "SELECT COALESCE(np.org_name, u.name) AS org_name, np.location,
            COUNT(t.id) AS posted,
            SUM(t.status = 'completed') AS completed,
            (SELECT COALESCE(SUM(vr.hours), 0) FROM volunteer_records vr WHERE vr.ngo_id = u.id) AS hours
     FROM users u
     LEFT JOIN ngo_profiles np ON np.user_id = u.id
     LEFT JOIN tasks t ON t.ngo_id = u.id AND t.status <> 'cancelled'
     WHERE u.role = 'ngo' AND u.status = 'active'
     GROUP BY u.id, org_name, np.location
     ORDER BY hours DESC, posted DESC"
)->fetchAll();

$bySkill = $pdo->query(
    "SELECT s.name, COUNT(DISTINCT ts.task_id) AS tasks
     FROM skills s
     JOIN task_skills ts ON ts.skill_id = s.id
     JOIN tasks t ON t.id = ts.task_id AND t.status <> 'cancelled'
     GROUP BY s.id, s.name
     ORDER BY tasks DESC"
)->fetchAll();
$maxSkill = $bySkill ? max(array_column($bySkill, 'tasks')) : 1;

$byMonth = $pdo->query(
    "SELECT DATE_FORMAT(confirmed_at, '%Y-%m') AS ym, COUNT(*) AS tasks, SUM(hours) AS hours
     FROM volunteer_records
     GROUP BY ym ORDER BY ym DESC LIMIT 6"
)->fetchAll();

$page_title = 'Impact';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <header class="page-head">
        <div>
            <p class="eyebrow">SDG 17 &middot; SDG 4 &middot; SDG 8 &middot; SDG 1</p>
            <h1>Impact report</h1>
            <p>Live numbers from the database.</p>
        </div>
    </header>

    <section class="stat-row">
        <div class="stat"><strong><?= $m['tasks_completed'] ?> / <?= $m['tasks_posted'] ?></strong><span>Tasks completed / posted (<?= $m['completion_rate'] ?>%)</span></div>
        <div class="stat stat-gold"><strong><?= $m['hours'] ?></strong><span>Volunteer hours delivered</span></div>
        <div class="stat"><strong><?= $m['ngos'] ?></strong><span>NGOs signed up</span></div>
        <div class="stat"><strong><?= $m['students'] ?></strong><span>Students signed up</span></div>
        <div class="stat"><strong><?= $m['returning_ngos'] ?></strong><span>NGOs who posted a second task (<?= $m['return_rate'] ?>%)</span></div>
        <div class="stat"><strong><?= $m['active_volunteers'] ?></strong><span>Students with a record</span></div>
    </section>

    <section class="dash-panel">
        <h2>By organisation</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>NGO</th><th>Location</th><th>Posted</th><th>Completed</th><th>Hours received</th></tr></thead>
                <tbody>
                <?php foreach ($byNgo as $row): ?>
                    <tr>
                        <td><?= e($row['org_name']) ?></td>
                        <td><?= e($row['location'] ?? '') ?></td>
                        <td><?= (int) $row['posted'] ?></td>
                        <td><?= (int) $row['completed'] ?></td>
                        <td><?= (int) $row['hours'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="dash-panel">
        <h2>Skills NGOs ask for most</h2>
        <?php foreach ($bySkill as $s): ?>
            <p class="small"><?= e($s['name']) ?> (<?= (int) $s['tasks'] ?>)</p>
            <div class="bar"><span style="width: <?= (int) round($s['tasks'] / $maxSkill * 100) ?>%"></span></div>
        <?php endforeach; ?>
    </section>

    <section class="dash-panel">
        <h2>Records issued by month</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Month</th><th>Tasks completed</th><th>Hours</th></tr></thead>
                <tbody>
                <?php foreach ($byMonth as $row): ?>
                    <tr>
                        <td><?= e(date('F Y', strtotime($row['ym'] . '-01'))) ?></td>
                        <td><?= (int) $row['tasks'] ?></td>
                        <td><?= (int) $row['hours'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
