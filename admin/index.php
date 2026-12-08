<?php
/**
 * Landing page and public dashboard.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// 1. Fetch Platform Summary Counts
$total_ngos = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'ngo' AND status = 'active'")->fetchColumn();
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$total_tasks_completed = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status = 'completed'")->fetchColumn();

// 2. Fetch Featured Open Tasks (Limit to 3)
$stmt = $pdo->query("
    SELECT t.id, t.title, t.hours, t.created_at, u.name AS ngo_name 
    FROM tasks t 
    JOIN users u ON t.ngo_id = u.id 
    WHERE t.status = 'open' 
    ORDER BY t.created_at DESC 
    LIMIT 3
");
$featured_tasks = $stmt->fetchAll();

$page_title = 'Home';
require __DIR__ . '/includes/header.php';
?>

<section class="card" style="text-align: center; padding: 3rem 1rem;">
    <h1 style="font-size: 2.5rem; color: var(--color-primary);">BridgeUp</h1>
    <p style="font-size: 1.2rem; max-width: 800px; margin: 0 auto 1.5rem auto; color: var(--color-muted);">
        BridgeUp connects NGOs in Ghana with university students for focused, short-term volunteer tasks (2 to 10 hours). Students apply, deliver real work, and earn verified volunteer records confirmed by the NGO.
    </p>
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="<?= e(base_url('tasks/index.php')) ?>" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.8rem 1.5rem;">Browse Tasks</a>
        <a href="<?= e(base_url('auth/register.php')) ?>" class="btn btn-secondary" style="font-size: 1.1rem; padding: 0.8rem 1.5rem;">Register</a>
    </div>
</section>

<!-- Platform Summary Stats -->
<section class="container" style="margin-top: 2rem;">
    <div class="grid grid-3" style="text-align: center;">
        <div class="card">
            <h2 style="font-size: 2.5rem; color: var(--color-primary); margin: 0;"><?= $total_tasks_completed ?></h2>
            <p class="muted" style="margin-top: 0.5rem;">Tasks Completed</p>
        </div>
        <div class="card">
            <h2 style="font-size: 2.5rem; color: var(--color-primary); margin: 0;"><?= $total_students ?></h2>
            <p class="muted" style="margin-top: 0.5rem;">Student Volunteers</p>
        </div>
        <div class="card">
            <h2 style="font-size: 2.5rem; color: var(--color-primary); margin: 0;"><?= $total_ngos ?></h2>
            <p class="muted" style="margin-top: 0.5rem;">Partner NGOs</p>
        </div>
    </div>
</section>

<!-- Featured Tasks -->
<section class="container" style="margin-top: 2rem; margin-bottom: 3rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2>Featured Open Tasks</h2>
        <a href="<?= e(base_url('tasks/index.php')) ?>" style="font-weight: bold;">View all &rarr;</a>
    </div>
    
    <?php if (count($featured_tasks) > 0): ?>
        <div class="grid grid-3">
            <?php foreach ($featured_tasks as $task): ?>
                <div class="card" style="display: flex; flex-direction: column;">
                    <span class="badge badge-open" style="align-self: flex-start; margin-bottom: 0.5rem;">Open</span>
                    <h3 style="margin-bottom: 0.5rem;">
                        <a href="<?= e(base_url('tasks/view.php?id=' . $task['id'])) ?>">
                            <?= e($task['title']) ?>
                        </a>
                    </h3>
                    <p class="muted" style="font-size: 0.9rem; margin-bottom: 1rem;">
                        Posted by: <strong><?= e($task['ngo_name']) ?></strong><br>
                        Commitment: <?= e($task['hours']) ?> hours
                    </p>
                    <div style="margin-top: auto;">
                        <a href="<?= e(base_url('tasks/view.php?id=' . $task['id'])) ?>" class="btn btn-secondary btn-sm" style="width: 100%;">View Task</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="flash flash-info">No open tasks available at the moment. Check back soon!</div>
    <?php endif; ?>
</section>

<!-- How it Works (From your original screenshot) -->
<section class="container" style="margin-bottom: 3rem;">
    <div class="grid grid-3">
        <div class="card">
            <h3 class="card-title">1. NGOs Post Scoped Tasks</h3>
            <p class="muted">Approved NGOs publish clear 2–10 hour tasks tagged with needed skills.</p>
        </div>
        <div class="card">
            <h3 class="card-title">2. Students Apply & Deliver</h3>
            <p class="muted">Students apply, get assigned, collaborate via comments, and upload deliverables.</p>
        </div>
        <div class="card">
            <h3 class="card-title">3. Verified Volunteer Records</h3>
            <p class="muted">Once the NGO marks the task complete, the student receives a confirmed record.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>