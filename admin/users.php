<?php
/**
 * Admin User Management List
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

// Fetch all users, ordered by role and then name
$stmt = $pdo->query("SELECT id, name, email, role, status FROM users ORDER BY role ASC, name ASC");
$users = $stmt->fetchAll();

$page_title = 'Manage Users';
require __DIR__ . '/../includes/header.php';
?>

<section class="container" style="margin-top: 2rem;">
    <h1>Manage Users</h1>
    
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td style="text-transform: capitalize;"><?= htmlspecialchars($user['role']) ?></td>
                        <td>
                            <?php if ($user['status'] === 'active'): ?>
                                <span class="badge badge-open">Active</span>
                            <?php elseif ($user['status'] === 'pending'): ?>
                                <span class="badge badge-assigned">Pending</span>
                            <?php else: ?>
                                <span class="badge badge-cancelled">Rejected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>