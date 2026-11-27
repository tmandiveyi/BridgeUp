<?php
/**
 * Landing page for BridgeUp.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Home';
require __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>BridgeUp</h1>
    <p>
        BridgeUp connects NGOs in Ghana with university students for focused, short-term volunteer tasks
        (2 to 10 hours). Students apply, deliver real work, and earn verified volunteer records confirmed by the NGO.
    </p>
    <p>
        <a class="btn btn-primary" href="<?= e(base_url('tasks/index.php')) ?>">Browse Tasks</a>
        <a class="btn btn-secondary" href="<?= e(base_url('auth/register.php')) ?>">Register</a>
    </p>
    <p class="todo-notice">TODO (owner: Nasir) &mdash; Add featured open tasks and platform summary counts.</p>
</section>

<section class="grid grid-3">
    <article class="card">
        <h2 class="card-title">1. NGOs Post Scoped Tasks</h2>
        <p class="muted">Approved NGOs publish clear 2&ndash;10 hour tasks tagged with needed skills.</p>
    </article>
    <article class="card">
        <h2 class="card-title">2. Students Apply &amp; Deliver</h2>
        <p class="muted">Students apply, get assigned, collaborate via comments, and upload deliverables.</p>
    </article>
    <article class="card">
        <h2 class="card-title">3. Verified Volunteer Records</h2>
        <p class="muted">Once the NGO marks the task complete, the student receives a confirmed record.</p>
    </article>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
