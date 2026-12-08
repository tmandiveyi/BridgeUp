<?php
/**
 * Admin Global Impact Page
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

// 1. Total Tasks Posted vs Completed
$total_posted = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$total_completed = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status = 'completed'")->fetchColumn();

// 2. Total Volunteer Hours Generated
$total_hours = $pdo->query("SELECT SUM(hours) FROM tasks WHERE status = 'completed'")->fetchColumn() ?? 0;

// 3. Total Users by Role
$total_ngos = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'ngo' AND status = 'active'")->fetchColumn();
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();

$page_title = 'Platform Impact';
require __DIR__ . '/../includes/header.php';
?>

<section class="container" style="margin-top: 2rem;">
    
    <!-- Header with a Back Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h1 style="margin: 0;">BridgeUp Global Impact</h1>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
    </div>
    
    <p class="muted">A live snapshot of how the platform is performing.</p>
    
    <div class="grid grid-3" style="margin-top: 1.5rem;">
        <div class="card text-center" style="text-align: center;">
            <h3 class="card-title muted">Tasks Completed</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--color-primary); margin: 0;">
                <?= $total_completed ?> <span style="font-size: 1.2rem; color: var(--color-muted); font-weight: normal;">/ <?= $total_posted ?> posted</span>
            </p>
        </div>
        
        <div class="card text-center" style="text-align: center;">
            <h3 class="card-title muted">Volunteer Hours</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--color-primary); margin: 0;">
                <?= $total_hours ?>
            </p>
        </div>
        
        <div class="card text-center" style="text-align: center;">
            <h3 class="card-title muted">Active Community</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--color-primary); margin: 0;">
                <?= $total_students + $total_ngos ?>
            </p>
            <p class="muted" style="margin-top: 0.5rem; font-size: 0.9rem;">
                <?= $total_ngos ?> NGOs &bull; <?= $total_students ?> Students
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>