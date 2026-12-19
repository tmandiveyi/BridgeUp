<?php
/**
 * BridgeUp Student Dashboard
 * Displays applications, assigned tasks and verified volunteer hours.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');

$student = current_user();
$studentId = (int) $student['id'];
$pdo = db();

// Student profile information
$stmt = $pdo->prepare("
    SELECT university, bio
    FROM student_profiles
    WHERE user_id = ?
");
$stmt->execute([$studentId]);
$profile = $stmt->fetch() ?: [];

// Total applications
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM applications
    WHERE student_id = ?
");
$stmt->execute([$studentId]);
$totalApplications = (int) $stmt->fetchColumn();

// Active tasks
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM tasks
    WHERE assigned_student_id = ?
    AND status IN ('assigned', 'submitted')
");
$stmt->execute([$studentId]);
$activeTasks = (int) $stmt->fetchColumn();

// Completed tasks
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM tasks
    WHERE assigned_student_id = ?
    AND status = 'completed'
");
$stmt->execute([$studentId]);
$completedTasks = (int) $stmt->fetchColumn();

// Verified volunteer hours
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(hours), 0)
    FROM volunteer_records
    WHERE student_id = ?
");
$stmt->execute([$studentId]);
$verifiedHours = (int) $stmt->fetchColumn();

// Student applications
$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.status,
        a.created_at,
        t.id AS task_id,
        t.title,
        t.hours,
        COALESCE(n.org_name, u.name) AS org_name
    FROM applications a
    INNER JOIN tasks t ON a.task_id = t.id
    INNER JOIN users u ON t.ngo_id = u.id
    LEFT JOIN ngo_profiles n ON t.ngo_id = n.user_id
    WHERE a.student_id = ?
    ORDER BY a.created_at DESC, a.id DESC
");
$stmt->execute([$studentId]);
$applications = $stmt->fetchAll();

// Assigned and submitted tasks
$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.title,
        t.description,
        t.hours,
        t.status,
        COALESCE(n.org_name, u.name) AS org_name
    FROM tasks t
    INNER JOIN users u ON t.ngo_id = u.id
    LEFT JOIN ngo_profiles n ON t.ngo_id = n.user_id
    WHERE t.assigned_student_id = ?
    AND t.status IN ('assigned', 'submitted')
    ORDER BY t.created_at DESC
");
$stmt->execute([$studentId]);
$assignedTasks = $stmt->fetchAll();

// Recent verified volunteer records
$stmt = $pdo->prepare("
    SELECT
        vr.id,
        vr.hours,
        vr.confirmed_at,
        vr.record_code,
        t.title,
        COALESCE(n.org_name, u.name) AS org_name
    FROM volunteer_records vr
    INNER JOIN tasks t ON vr.task_id = t.id
    INNER JOIN users u ON vr.ngo_id = u.id
    LEFT JOIN ngo_profiles n ON vr.ngo_id = n.user_id
    WHERE vr.student_id = ?
    ORDER BY vr.confirmed_at DESC
    LIMIT 5
");
$stmt->execute([$studentId]);
$recentRecords = $stmt->fetchAll();

// First name for personalized greeting
$nameParts = preg_split('/\s+/', trim($student['name']));
$firstName = $nameParts[0] ?? 'Student';

$page_title = 'Student Dashboard';
$page_css = 'student-dashboard.css';

require __DIR__ . '/../includes/header.php';
?>

<div class="sd-layout">
    <aside class="sd-sidebar" aria-label="Student navigation">
        <strong>Student portal</strong>
        <a class="sd-current" href="<?= e(base_url('dashboard/student.php')) ?>">Dashboard</a>
        <a href="<?= e(base_url('tasks/index.php')) ?>">Find opportunities</a>
        <a href="#applications">My applications</a>
        <a href="<?= e(base_url('records/index.php')) ?>">Volunteer records</a>
        <a href="<?= e(base_url('profile/view.php')) ?>">My profile</a>
        <a href="<?= e(base_url('about.php')) ?>">About &amp; SDGs</a>
    </aside>
<div class="student-dashboard">

    <!-- Welcome section -->
    <section class="sd-welcome">
        <div class="sd-welcome-content">
            <span class="sd-eyebrow">
                STUDENT DASHBOARD
            </span>

            <h1>Welcome back, <?= e($firstName) ?>!</h1>

            <p>
                Make a difference, develop your skills
                and build your volunteering journey.
            </p>

            <a class="sd-btn sd-btn-gold"
               href="<?= e(base_url('tasks/index.php')) ?>">
                Find opportunities &rarr;
            </a>
        </div>

        <div class="sd-welcome-profile">
            <img
                class="sd-avatar"
                src="<?= e(photo_url($student)) ?>"
                alt="Your profile picture"
            >

            <strong><?= e($student['name']) ?></strong>

            <span>
                <?= e($profile['university'] ?? 'Student Volunteer') ?>
            </span>

            <a href="<?= e(base_url('profile/edit.php')) ?>">
                Edit profile
            </a>
        </div>
    </section>

    <!-- Dashboard statistics -->
    <section class="sd-stats" aria-label="Dashboard statistics">

        <article class="sd-stat">
            <span class="sd-stat-label">
                Total Applications
            </span>

            <strong><?= $totalApplications ?></strong>

            <span class="sd-stat-description">
                Opportunities applied for
            </span>
        </article>

        <article class="sd-stat">
            <span class="sd-stat-label">
                Active Tasks
            </span>

            <strong><?= $activeTasks ?></strong>

            <span class="sd-stat-description">
                Assigned or submitted
            </span>
        </article>

        <article class="sd-stat">
            <span class="sd-stat-label">
                Completed Tasks
            </span>

            <strong><?= $completedTasks ?></strong>

            <span class="sd-stat-description">
                Successfully completed
            </span>
        </article>

        <article class="sd-stat sd-stat-highlight">
            <span class="sd-stat-label">
                Verified Hours
            </span>

            <strong><?= $verifiedHours ?></strong>

            <span class="sd-stat-description">
                Hours confirmed by NGOs
            </span>
        </article>

    </section>

    <!-- Applications -->
    <section class="sd-panel" id="applications">

        <div class="sd-panel-header">
            <div>
                <h2>My Applications</h2>
                <p>Track your volunteering applications.</p>
            </div>

            <a class="sd-text-link"
               href="<?= e(base_url('tasks/index.php')) ?>">
                Browse tasks &rarr;
            </a>
        </div>

        <?php if (empty($applications)): ?>

            <div class="sd-empty">
                <div class="sd-empty-symbol">01</div>

                <h3>No applications yet</h3>

                <p>
                    Discover opportunities that match your
                    interests and skills.
                </p>

                <a class="sd-btn sd-btn-primary"
                   href="<?= e(base_url('tasks/index.php')) ?>">
                    Explore opportunities
                </a>
            </div>

        <?php else: ?>

            <div class="sd-table-wrapper">
                <table class="sd-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Organization</th>
                            <th>Hours</th>
                            <th>Applied on</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($applications as $application): ?>
                            <tr>
                                <td>
                                    <strong>
                                        <?= e($application['title']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e($application['org_name']) ?>
                                </td>

                                <td>
                                    <?= (int) $application['hours'] ?> hrs
                                </td>

                                <td>
                                    <?= e(date(
                                        'd M Y',
                                        strtotime($application['created_at'])
                                    )) ?>
                                </td>

                                <td>
                                    <span class="sd-status sd-status-<?= e($application['status']) ?>">
                                        <?= e(ucfirst($application['status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <a class="sd-text-link"
                                       href="<?= e(base_url(
                                           'tasks/view.php?id=' .
                                           (int) $application['task_id']
                                       )) ?>">
                                        View task
                                    </a>
                                    <?php if ($application['status'] === 'pending'): ?>
                                        <form method="post" action="<?= e(base_url('applications/withdraw.php')) ?>" style="display:inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="application_id" value="<?= (int) $application['id'] ?>">
                                            <button type="submit" class="sd-text-link" style="background:none;border:0;cursor:pointer;padding:0 0 0 8px">Withdraw</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

    <!-- Active tasks -->
    <section class="sd-panel" id="active-tasks">

        <div class="sd-panel-header">
            <div>
                <h2>Active Tasks</h2>
                <p>Manage your current volunteering commitments.</p>
            </div>
        </div>

        <?php if (empty($assignedTasks)): ?>

            <div class="sd-empty">
                <div class="sd-empty-symbol">02</div>

                <h3>No active tasks</h3>

                <p>
                    Tasks assigned to you by NGOs will appear here.
                </p>
            </div>

        <?php else: ?>

            <div class="sd-task-grid">

                <?php foreach ($assignedTasks as $task): ?>

                    <article class="sd-task-card">

                        <div class="sd-task-top">
                            <span class="sd-task-hours">
                                <?= (int) $task['hours'] ?> hours
                            </span>

                            <span class="sd-status sd-status-<?= e($task['status']) ?>">
                                <?= e(ucfirst($task['status'])) ?>
                            </span>
                        </div>

                        <h3><?= e($task['title']) ?></h3>

                        <p class="sd-org">
                            <?= e($task['org_name']) ?>
                        </p>

                        <p class="sd-task-description">
                            <?= e($task['description']) ?>
                        </p>

                        <a class="sd-btn sd-btn-primary"
                           href="<?= e(base_url(
                               'tasks/view.php?id=' . (int) $task['id']
                           )) ?>">
                            Open task &rarr;
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

    <!-- Verified volunteer records -->
    <section class="sd-panel">

        <div class="sd-panel-header">
            <div>
                <h2>Recent Volunteer Records</h2>
                <p>Your confirmed contributions and achievements.</p>
            </div>

            <a class="sd-text-link"
               href="<?= e(base_url('records/index.php')) ?>">
                All records &rarr;
            </a>
        </div>

        <?php if (empty($recentRecords)): ?>

            <div class="sd-empty">
                <div class="sd-empty-symbol">03</div>

                <h3>No verified records yet</h3>

                <p>
                    Complete tasks and receive confirmation from
                    NGOs to build your volunteering record.
                </p>
            </div>

        <?php else: ?>

            <div class="sd-table-wrapper">
                <table class="sd-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Organization</th>
                            <th>Verified hours</th>
                            <th>Confirmed on</th>
                            <th>Record code</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($recentRecords as $record): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($record['title']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e($record['org_name']) ?>
                                </td>

                                <td>
                                    <span class="sd-status sd-status-completed">
                                        <?= (int) $record['hours'] ?> hrs
                                    </span>
                                </td>

                                <td>
                                    <?= e(date(
                                        'd M Y',
                                        strtotime($record['confirmed_at'])
                                    )) ?>
                                </td>

                                <td>
                                    <?= e($record['record_code']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

    <!-- Quick actions -->
    <section class="sd-panel">

        <div class="sd-panel-header">
            <div>
                <h2>Quick Actions</h2>
                <p>Everything you need in one place.</p>
            </div>
        </div>

        <div class="sd-quick-grid">

            <a class="sd-quick-card"
               href="<?= e(base_url('tasks/index.php')) ?>">

                <span class="sd-quick-number">01</span>

                <strong>Find Opportunities</strong>

                <span>
                    Discover available volunteering tasks.
                </span>

                <span class="sd-quick-arrow">&rarr;</span>
            </a>

            <a class="sd-quick-card"
               href="<?= e(base_url('records/index.php')) ?>">

                <span class="sd-quick-number">02</span>

                <strong>My Volunteer Records</strong>

                <span>
                    View your verified contributions.
                </span>

                <span class="sd-quick-arrow">&rarr;</span>
            </a>

            <a class="sd-quick-card"
               href="<?= e(base_url('profile/edit.php')) ?>">

                <span class="sd-quick-number">03</span>

                <strong>Edit My Profile</strong>

                <span>
                    Update your information and skills.
                </span>

                <span class="sd-quick-arrow">&rarr;</span>
            </a>

        </div>

    </section>

    <div class="sd-bottom-message">
        Every contribution counts. Keep building bridges,
        one task at a time.
    </div>

</div>

</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
