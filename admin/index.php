<?php
/**
 * Admin home: NGOs waiting for approval and a quick look at the platform.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/metrics.php';

require_role('admin');
$pdo = db();

$pending = $pdo->query(
    "SELECT u.id, u.name, u.email, u.created_at, np.org_name, np.location, np.description, np.website
     FROM users u
     LEFT JOIN ngo_profiles np ON np.user_id = u.id
     WHERE u.role = 'ngo' AND u.status = 'pending'
     ORDER BY u.created_at"
)->fetchAll();

$m = impact_metrics($pdo);

$recent = $pdo->query(
    "SELECT t.id, t.title, t.status, t.created_at, COALESCE(np.org_name, u.name) AS org_name
     FROM tasks t
     JOIN users u ON u.id = t.ngo_id
     LEFT JOIN ngo_profiles np ON np.user_id = t.ngo_id
     ORDER BY t.created_at DESC LIMIT 6"
)->fetchAll();

$page_title = 'Admin';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <header class="page-head">
        <div>
            <p class="eyebrow">Admin</p>
            <h1>Platform overview</h1>
            <p>Approve new NGOs and keep an eye on activity.</p>
        </div>
    </header>

    <section class="stat-row">
        <div class="stat"><strong><?= count($pending) ?></strong><span>NGOs awaiting approval</span></div>
        <div class="stat"><strong><?= $m['ngos'] ?></strong><span>Approved NGOs</span></div>
        <div class="stat"><strong><?= $m['students'] ?></strong><span>Students</span></div>
        <div class="stat"><strong><?= $m['tasks_posted'] ?></strong><span>Tasks posted</span></div>
        <div class="stat stat-gold"><strong><?= $m['hours'] ?></strong><span>Volunteer hours</span></div>
    </section>

    <section class="dash-panel dash-alert">
        <h2>NGOs waiting for approval</h2>
        <?php if (!$pending): ?>
            <p class="muted">Nothing to review right now.</p>
        <?php else: ?>
            <div class="applicant-list">
                <?php foreach ($pending as $ngo): ?>
                    <article class="applicant-card">
                        <div class="applicant-body">
                            <div class="applicant-head">
                                <h2><?= e($ngo['org_name'] ?: $ngo['name']) ?></h2>
                                <span class="muted small">Signed up <?= e(date('j M Y', strtotime($ngo['created_at']))) ?></span>
                            </div>
                            <p class="muted"><?= e($ngo['location'] ?: 'No location') ?> &middot; contact: <?= e($ngo['name']) ?>, <?= e($ngo['email']) ?></p>
                            <?php if ($ngo['description']): ?><p><?= e($ngo['description']) ?></p><?php endif; ?>
                            <?php if ($ngo['website'] && preg_match('#^https?://#i', $ngo['website'])): ?>
                                <p><a class="text-link" href="<?= e($ngo['website']) ?>" target="_blank" rel="noopener noreferrer"><?= e($ngo['website']) ?></a></p>
                            <?php endif; ?>
                            <div class="button-row">
                                <form method="post" action="<?= e(base_url('admin/approve.php')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="user_id" value="<?= (int) $ngo['id'] ?>">
                                    <input type="hidden" name="decision" value="approve">
                                    <button class="btn btn-gold" type="submit">Approve</button>
                                </form>
                                <form method="post" action="<?= e(base_url('admin/approve.php')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="user_id" value="<?= (int) $ngo['id'] ?>">
                                    <input type="hidden" name="decision" value="reject">
                                    <button class="btn btn-outline" type="submit">Reject</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="dash-panel">
        <h2>Latest tasks</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Task</th><th>NGO</th><th>Status</th><th>Posted</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $t): ?>
                    <tr>
                        <td><a href="<?= e(base_url('tasks/view.php?id=' . (int) $t['id'])) ?>"><?= e($t['title']) ?></a></td>
                        <td><?= e($t['org_name']) ?></td>
                        <td><span class="status status-<?= e($t['status']) ?>"><?= e(ucfirst($t['status'])) ?></span></td>
                        <td><?= e(date('j M Y', strtotime($t['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p><a class="text-link" href="<?= e(base_url('admin/impact.php')) ?>">See full impact report &rarr;</a></p>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
