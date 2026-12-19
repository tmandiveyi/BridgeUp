<?php
/**
 * Landing page for BridgeUp.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Home';
$page_css = 'home.css';

$impact = [
    'completed_tasks' => 0,
    'volunteer_hours' => 0,
    'ngo_partners' => 0,
];
$featuredTask = null;
$featuredSkills = [];

try {
    $pdo = db();

    $impactStmt = $pdo->query(
        'SELECT COUNT(*) AS completed_tasks, COALESCE(SUM(hours), 0) AS volunteer_hours FROM volunteer_records'
    );
    $impact = array_merge($impact, $impactStmt->fetch() ?: []);

    $ngoStmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'ngo' AND status = 'active'");
    $impact['ngo_partners'] = (int) $ngoStmt->fetchColumn();

    $taskStmt = $pdo->query(
        "SELECT t.id, t.title, t.description, t.hours, COALESCE(np.org_name, u.name) AS ngo_name
         FROM tasks t
         JOIN users u ON u.id = t.ngo_id
         LEFT JOIN ngo_profiles np ON np.user_id = u.id
         WHERE t.status = 'open' AND u.status = 'active'
         ORDER BY t.created_at DESC, t.id DESC
         LIMIT 1"
    );
    $featuredTask = $taskStmt->fetch() ?: null;

    if ($featuredTask !== null) {
        $skillStmt = $pdo->prepare(
            'SELECT s.name
             FROM task_skills ts
             JOIN skills s ON s.id = ts.skill_id
             WHERE ts.task_id = :task_id
             ORDER BY s.name
             LIMIT 3'
        );
        $skillStmt->execute([':task_id' => (int) $featuredTask['id']]);
        $featuredSkills = $skillStmt->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (PDOException $exception) {
    // Keep the public landing page usable while the local database is unavailable.
}

$impact['completed_tasks'] = (int) $impact['completed_tasks'];
$impact['volunteer_hours'] = (int) $impact['volunteer_hours'];

require __DIR__ . '/includes/header.php';
?>

<div class="home-page">
    <section class="home-hero" aria-labelledby="home-title">
        <div class="home-hero-copy">
            <p class="home-eyebrow">A better way to give back</p>
            <h1 id="home-title">Where student skills meet <span>community needs.</span></h1>
            <p class="home-intro">
                Short, meaningful volunteer projects help local organisations move their work forward while students build experience that matters.
            </p>
            <div class="home-actions">
                <a class="home-button home-button-primary" href="<?= e(base_url('tasks/index.php')) ?>">Find a task <span aria-hidden="true">&rarr;</span></a>
                <a class="home-button home-button-secondary" href="<?= e(base_url('auth/register.php')) ?>">Join BridgeUp</a>
            </div>
            <p class="home-trust">Focused projects. Real community impact. Every hour counts.</p>
        </div>

        <aside class="featured-task" aria-label="Featured volunteer task">
            <img class="featured-image" src="<?= e(base_url('assets/images/digital-learning.jpg')) ?>" alt="Students and volunteers learning together in a community classroom">
            <div class="featured-task-topline">
                <span class="featured-label">A chance to contribute</span>
                <?php if ($featuredTask !== null): ?>
                    <span class="featured-open"><span aria-hidden="true"></span> Open</span>
                <?php endif; ?>
            </div>
            <?php if ($featuredTask !== null): ?>
                <p class="featured-kicker">Featured task</p>
                <h2><?= e($featuredTask['title']) ?></h2>
                <p class="featured-organization">With <?= e($featuredTask['ngo_name']) ?></p>
                <p class="featured-description"><?= e($featuredTask['description']) ?></p>
                <div class="featured-details">
                    <span><strong><?= e((string) $featuredTask['hours']) ?></strong> hours</span>
                    <?php if ($featuredSkills !== []): ?>
                        <div class="featured-skills" aria-label="Required skills">
                            <?php foreach ($featuredSkills as $skill): ?>
                                <span><?= e($skill) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <a class="featured-link" href="<?= e(base_url('tasks/view.php?id=' . (int) $featuredTask['id'])) ?>">See task details <span aria-hidden="true">&rarr;</span></a>
            <?php else: ?>
                <p class="featured-kicker">Your next good thing</p>
                <h2>Find a small way to make a difference.</h2>
                <p class="featured-organization">Volunteer tasks take just 2 to 10 hours.</p>
                <p class="featured-description">New opportunities are added by community organisations. Browse the task board and find one that fits your skills.</p>
                <a class="featured-link" href="<?= e(base_url('tasks/index.php')) ?>">Explore open tasks <span aria-hidden="true">&rarr;</span></a>
            <?php endif; ?>
        </aside>
    </section>

    <section class="home-impact" aria-label="BridgeUp impact">
        <div class="impact-intro">
            <p class="home-eyebrow">Small tasks, lasting value</p>
            <h2>A little help goes a long way.</h2>
        </div>
        <div class="impact-grid">
            <article class="impact-item">
                <strong><?= e(number_format($impact['completed_tasks'])) ?></strong>
                <span>tasks completed</span>
            </article>
            <article class="impact-item">
                <strong><?= e(number_format($impact['volunteer_hours'])) ?></strong>
                <span>volunteer hours</span>
            </article>
            <article class="impact-item">
                <strong><?= e(number_format($impact['ngo_partners'])) ?></strong>
                <span>community partners</span>
            </article>
        </div>
    </section>

    <section class="home-how" aria-labelledby="how-title">
        <div class="home-section-heading">
            <p class="home-eyebrow">Made to work together</p>
            <h2 id="how-title">Good work, made simple.</h2>
        </div>
        <div class="home-steps">
            <article class="home-step">
                <span class="step-number">01</span>
                <h3>Post a task</h3>
                <p>NGOs share a clear, focused project that can be completed in a few hours.</p>
            </article>
            <article class="home-step">
                <span class="step-number">02</span>
                <h3>Apply and deliver</h3>
                <p>Students bring the right skills, work with the organisation, and share their work.</p>
            </article>
            <article class="home-step">
                <span class="step-number">03</span>
                <h3>Get your record</h3>
                <p>Once the NGO confirms the work, students receive a verified volunteer record.</p>
            </article>
        </div>
    </section>

    <section class="home-community" aria-labelledby="community-title">
        <div class="home-section-heading">
            <p class="home-eyebrow">Local people, shared progress</p>
            <h2 id="community-title">Skills make a difference in every community.</h2>
        </div>
        <div class="community-gallery">
            <figure>
                <img src="<?= e(base_url('assets/images/community-partners.jpg')) ?>" alt="A local organisation meeting with community members">
                <figcaption>Working side by side</figcaption>
            </figure>
            <figure>
                <img src="<?= e(base_url('assets/images/tree-planting.jpg')) ?>" alt="Young volunteers planting a tree together">
                <figcaption>Building a greener future</figcaption>
            </figure>
            <figure>
                <img src="<?= e(base_url('assets/images/community-health.jpg')) ?>" alt="Community health workers supporting a family">
                <figcaption>Supporting healthier communities</figcaption>
            </figure>
        </div>
    </section>

    <section class="home-partnership" aria-label="Our community partnership mission">
        <span class="sdg-mark">SDG 17</span>
        <p><strong>Partnerships make progress possible.</strong> BridgeUp brings students and local organisations together to support stronger communities.</p>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
