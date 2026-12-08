<?php
/** A friendly introduction to BridgeUp and the work it supports. */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'About BridgeUp';
$page_css = 'about.css';
require __DIR__ . '/includes/header.php';
?>

<div class="about-page">
    <section class="about-hero">
        <div class="about-hero-copy">
            <p class="about-eyebrow">About BridgeUp</p>
            <h1>Good skills can make a real difference.</h1>
            <p>BridgeUp connects university students in Ghana with local organisations that need a hand. Short, practical volunteer tasks help both sides move forward.</p>
            <a class="about-button" href="<?= e(base_url('tasks/index.php')) ?>">Explore volunteer tasks <span aria-hidden="true">&rarr;</span></a>
        </div>
        <img src="<?= e(base_url('assets/images/community-partners.jpg')) ?>" alt="Students and community partners planning a local project together">
    </section>

    <section class="about-purpose" aria-labelledby="purpose-title">
        <div>
            <p class="about-eyebrow">Why we are here</p>
            <h2 id="purpose-title">Small tasks. Shared progress.</h2>
        </div>
        <p>Many community organisations need help with focused work like a poster, a spreadsheet, a short report or a website update. Students want useful experience beyond the classroom. BridgeUp makes it easier to match those needs through clear projects that take 2–10 hours.</p>
    </section>

    <section class="about-steps" aria-labelledby="steps-title">
        <div class="about-section-heading">
            <p class="about-eyebrow">How it works</p>
            <h2 id="steps-title">A simple path from need to impact.</h2>
        </div>
        <div class="about-step-grid">
            <article>
                <span>01</span>
                <h3>Organisations share a need</h3>
                <p>An NGO posts a focused task with the skills, time and deliverables it needs.</p>
            </article>
            <article>
                <span>02</span>
                <h3>Students apply their skills</h3>
                <p>Students find a good fit, ask questions and work with the organisation.</p>
            </article>
            <article>
                <span>03</span>
                <h3>Good work gets recognised</h3>
                <p>Completed work can be confirmed and recorded as meaningful volunteer experience.</p>
            </article>
        </div>
    </section>

    <section class="about-community">
        <img src="<?= e(base_url('assets/images/clean-energy-volunteers.jpg')) ?>" alt="Ghanaian volunteers working together on a community solar project">
        <div>
            <p class="about-eyebrow">Our purpose</p>
            <h2>Stronger partnerships build stronger communities.</h2>
            <p>BridgeUp supports the spirit of UN Sustainable Development Goal 17 by helping universities and community organisations share skills and resources. The projects also support learning, decent work and local development.</p>
        </div>
    </section>

    <section class="about-focus" aria-label="The kind of impact BridgeUp supports">
        <article>
            <img src="<?= e(base_url('assets/images/digital-learning.jpg')) ?>" alt="Students helping young learners practise computer skills">
            <div><h3>Learning that lasts</h3><p>Students practise useful skills while supporting education in their communities.</p></div>
        </article>
        <article>
            <img src="<?= e(base_url('assets/images/tree-planting.jpg')) ?>" alt="Volunteers planting a young tree together">
            <div><h3>Local action</h3><p>Small, focused contributions help organisations make steady progress on their goals.</p></div>
        </article>
        <article>
            <img src="<?= e(base_url('assets/images/community-health.jpg')) ?>" alt="Community health workers meeting with a family">
            <div><h3>People first</h3><p>Every task starts with a real need shared by a community organisation.</p></div>
        </article>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
