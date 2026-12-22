<?php
/**
 * Everyone on the platform, filterable by role and status.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$roles = ['student', 'ngo', 'admin'];
$statuses = ['active', 'pending', 'rejected'];
$roleFilter = in_array($_GET['role'] ?? '', $roles, true) ? $_GET['role'] : '';
$status = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';

$where = [];
$params = [];
if ($roleFilter !== '') {
    $where[] = 'u.role = ?';
    $params[] = $roleFilter;
}
if ($status !== '') {
    $where[] = 'u.status = ?';
    $params[] = $status;
}

$stmt = db()->prepare(
    'SELECT u.id, u.name, u.email, u.role, u.status, u.created_at,
            COALESCE(np.org_name, sp.university) AS detail
     FROM users u
     LEFT JOIN ngo_profiles np ON np.user_id = u.id
     LEFT JOIN student_profiles sp ON sp.user_id = u.id'
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
    . ' ORDER BY u.role, u.name'
);
$stmt->execute($params);
$users = $stmt->fetchAll();

$badge = ['active' => 'completed', 'pending' => 'submitted', 'rejected' => 'cancelled'];

$page_title = 'Users';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page">
    <header class="page-head">
        <div>
            <p class="eyebrow">Admin</p>
            <h1>Users</h1>
            <p><?= count($users) ?> account<?= count($users) === 1 ? '' : 's' ?> shown.</p>
        </div>
    </header>

    <form class="filter-row" method="get">
        <select name="role" aria-label="Role">
            <option value="">All roles</option>
            <?php foreach ($roles as $r): ?>
                <option value="<?= e($r) ?>"<?= $roleFilter === $r ? ' selected' : '' ?>><?= e(strtoupper($r) === 'NGO' ? 'NGO' : ucfirst($r)) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" aria-label="Status">
            <option value="">All statuses</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= e($s) ?>"<?= $status === $s ? ' selected' : '' ?>><?= e(ucfirst($s)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-outline" type="submit">Filter</button>
    </form>

    <section class="dash-panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Organisation / university</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e($u['name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['role'] === 'ngo' ? 'NGO' : ucfirst($u['role'])) ?></td>
                        <td><?= e($u['detail'] ?? '') ?></td>
                        <td><span class="status status-<?= e($badge[$u['status']]) ?>"><?= e(ucfirst($u['status'])) ?></span></td>
                        <td>
                            <?php if ($u['role'] === 'ngo'): ?>
                                <?php foreach (['approve' => 'active', 'reject' => 'rejected'] as $decision => $target): ?>
                                    <?php if ($u['status'] !== $target): ?>
                                        <form class="inline-form" method="post" action="<?= e(base_url('admin/approve.php')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                            <input type="hidden" name="decision" value="<?= e($decision) ?>">
                                            <input type="hidden" name="back" value="users">
                                            <button class="text-link" type="submit"><?= e(ucfirst($decision)) ?></button>
                                        </form>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
