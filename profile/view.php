<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

// Only logged-in users can access their profile.
$user = require_login();

$pdo = db();
$isStudent = $user['role'] === 'student';
$isNgo = $user['role'] === 'ngo';

$profile = [];
$skills = [];
$totalHours = 0;
$completedTasks = 0;

// Retrieve student information.
if ($isStudent) {

    $stmt = $pdo->prepare(
        'SELECT * FROM student_profiles WHERE user_id = ?'
    );

    $stmt->execute([$user['id']]);
    $profile = $stmt->fetch() ?: [];

    // Retrieve student skills.
    $stmt = $pdo->prepare(
        'SELECT skills.name
         FROM skills
         INNER JOIN user_skills
         ON skills.id = user_skills.skill_id
         WHERE user_skills.user_id = ?
         ORDER BY skills.name'
    );

    $stmt->execute([$user['id']]);
    $skills = $stmt->fetchAll();

    // Retrieve verified volunteer statistics.
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS completed_tasks,
                COALESCE(SUM(hours), 0) AS total_hours
         FROM volunteer_records
         WHERE student_id = ?'
    );

    $stmt->execute([$user['id']]);
    $stats = $stmt->fetch();

    $totalHours = (int) $stats['total_hours'];
    $completedTasks = (int) $stats['completed_tasks'];

}

// Retrieve NGO information.
if ($isNgo) {

    $stmt = $pdo->prepare(
        'SELECT * FROM ngo_profiles WHERE user_id = ?'
    );

    $stmt->execute([$user['id']]);
    $profile = $stmt->fetch() ?: [];

}

$roleLabel = match ($user['role']) {
    'student' => 'Student Volunteer',
    'ngo' => 'NGO Partner',
    'admin' => 'Administrator',
    default => 'Member'
};

$displayName = $isNgo
    ? ($profile['org_name'] ?? $user['name'])
    : $user['name'];

$dashboard = match ($user['role']) {
    'student' => 'dashboard/student.php',
    'ngo' => 'dashboard/ngo.php',
    'admin' => 'admin/index.php',
    default => 'index.php'
};

$page_title = 'My Profile';
$page_css = 'profile.css';

require __DIR__ . '/../includes/header.php';
?>

<div class="profile-page">

    <div class="profile-heading">

        <div>
            <span class="profile-eyebrow">
                YOUR BRIDGEUP ACCOUNT
            </span>

            <h1>My Profile</h1>

            <p>
                Manage your information and showcase
                your contribution to the community.
            </p>
        </div>

        <a class="profile-btn profile-btn-outline"
           href="<?= e(base_url($dashboard)) ?>">
            Back to dashboard
        </a>

    </div>

    <section class="profile-hero">

        <div class="profile-cover"></div>

        <div class="profile-identity">

            <img
                class="profile-avatar"
                src="<?= e(photo_url($user)) ?>"
                alt="Profile photo"
            >

            <div class="profile-identity-text">

                <h2><?= e($displayName) ?></h2>

                <span class="profile-role">
                    <?= e($roleLabel) ?>
                </span>

                <?php if ($isStudent): ?>

                    <p>
                        <?= e($profile['university']
                            ?: 'University not specified') ?>
                    </p>

                <?php elseif ($isNgo): ?>

                    <p>
                        <?= e($profile['location']
                            ?: 'Location not specified') ?>
                    </p>

                <?php endif; ?>

            </div>

            <a class="profile-btn profile-btn-primary"
               href="<?= e(base_url('profile/edit.php')) ?>">
                Edit profile
            </a>

        </div>

    </section>

    <?php if ($isStudent): ?>

        <div class="profile-stats">

            <div class="profile-stat">

                <span>Verified volunteer hours</span>

                <strong><?= $totalHours ?></strong>

                <p>Hours of community impact</p>

            </div>

            <div class="profile-stat">

                <span>Verified completed tasks</span>

                <strong><?= $completedTasks ?></strong>

                <p>Confirmed by partner NGOs</p>

            </div>

        </div>

    <?php endif; ?>

    <div class="profile-grid">

        <div class="profile-main">

            <?php if ($isStudent): ?>

                <section class="profile-card">

                    <h2>About me</h2>

                    <p class="profile-description">
                        <?= nl2br(e(
                            $profile['bio']
                            ?: 'You have not added a biography yet.'
                        )) ?>
                    </p>

                </section>

                <section class="profile-card">

                    <h2>My skills</h2>

                    <p class="profile-muted">
                        Skills you can contribute to
                        volunteer opportunities.
                    </p>

                    <?php if ($skills): ?>

                        <div class="profile-skills">

                            <?php foreach ($skills as $skill): ?>

                                <span class="profile-skill">
                                    <?= e($skill['name']) ?>
                                </span>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="profile-empty">
                            No skills added yet.
                            Edit your profile to add skills.
                        </div>

                    <?php endif; ?>

                </section>

            <?php elseif ($isNgo): ?>

                <section class="profile-card">

                    <h2>About our organisation</h2>

                    <p class="profile-description">

                        <?= nl2br(e(
                            $profile['description']
                            ?: 'No organisation description added yet.'
                        )) ?>

                    </p>

                </section>

                <section class="profile-card">

                    <h2>Organisation details</h2>

                    <div class="profile-detail">

                        <span>Organisation name</span>

                        <strong>
                            <?= e($profile['org_name'] ?? '') ?>
                        </strong>

                    </div>

                    <div class="profile-detail">

                        <span>Location</span>

                        <strong>
                            <?= e($profile['location']
                                ?: 'Not provided') ?>
                        </strong>

                    </div>

                    <div class="profile-detail">

                        <span>Website</span>

                        <strong>
                            <?= e($profile['website']
                                ?: 'Not provided') ?>
                        </strong>

                    </div>

                </section>

            <?php endif; ?>

        </div>

        <aside class="profile-sidebar">

            <section class="profile-card">

                <h2>Account information</h2>

                <div class="profile-detail">

                    <span>Full name</span>

                    <strong><?= e($user['name']) ?></strong>

                </div>

                <div class="profile-detail">

                    <span>Email address</span>

                    <strong><?= e($user['email']) ?></strong>

                </div>

                <div class="profile-detail">

                    <span>Account type</span>

                    <strong><?= e($roleLabel) ?></strong>

                </div>

                <div class="profile-detail">

                    <span>Account status</span>

                    <span class="profile-status">
                        <?= e(ucfirst($user['status'])) ?>
                    </span>

                </div>

            </section>

            <section class="profile-card">

                <h2>Account settings</h2>

                <p class="profile-muted">
                    Keep your personal information
                    and account credentials up to date.
                </p>

                <a class="profile-setting-link"
                   href="<?= e(base_url('profile/edit.php')) ?>">
                    Edit personal information
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <a class="profile-setting-link"
                   href="<?= e(base_url('profile/edit.php#photo')) ?>">
                    Update profile photo
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <a class="profile-setting-link"
                   href="<?= e(base_url('profile/edit.php#password')) ?>">
                    Change password
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <form method="POST"
                      action="<?= e(base_url('auth/logout.php')) ?>">

                    <?= csrf_field() ?>

                    <button type="submit"
                            class="profile-logout">
                        Log out
                    </button>

                </form>

            </section>

        </aside>

    </div>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

