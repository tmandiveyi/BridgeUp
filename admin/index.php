<?php
/**
 * Admin overview and pending NGO approvals queue.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

// Fetch pending NGOs from the database
$stmt = $pdo->query("SELECT id, name, email FROM users WHERE role = 'ngo' AND status = 'pending'");
$pending_ngos = $stmt->fetchAll();

$page_title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<section class="container" style="margin-top: 2rem;">
    
    <!-- Header with Navigation Buttons -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 10px;">
        <h1 style="margin: 0;">Admin Dashboard</h1>
        <div>
            <a href="users.php" class="btn btn-secondary">Manage All Users</a>
            <a href="impact.php" class="btn btn-primary">View Platform Impact</a>
        </div>
    </div>
    
    <div class="card">
        <h2 class="card-title">Pending NGO Approvals</h2>
        
        <?php if (count($pending_ngos) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NGO Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_ngos as $ngo): ?>
                        <tr>
                            <td><?= htmlspecialchars($ngo['name']) ?></td>
                            <td><?= htmlspecialchars($ngo['email']) ?></td>
                            <td><span class="badge badge-assigned">Pending</span></td>
                            <td>
                                <a href="approve.php?id=<?= $ngo['id'] ?>&action=approve" class="btn btn-primary btn-sm">Approve</a>
                                <a href="approve.php?id=<?= $ngo['id'] ?>&action=reject" class="btn btn-danger btn-sm">Reject</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="flash flash-info">No pending NGOs at the moment.</div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>