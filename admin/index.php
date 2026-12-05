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
    <h1>Admin Dashboard</h1>
    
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
                                <!-- These link to approve.php -->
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