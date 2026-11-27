<?php
/**
 * About BridgeUp, UN SDGs alignment, and project team.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'About';
require __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>About BridgeUp</h1>
    <p class="todo-notice">TODO (owner: Nasir) &mdash; Expand project background and team bios.</p>

    <h2>Problem Statement</h2>
    <p>
        Small and medium NGOs in Ghana often need quick, specialized help &mdash; from data spreadsheets and flyers
        to web updates and research &mdash; but lack the budget or bandwidth to manage long internships. At the same
        time, university students want practical, flexible ways to apply their classroom skills and build credible
        civic experience. BridgeUp bridges this gap through micro-volunteering tasks of 2 to 10 hours.
    </p>
</section>

<section class="card">
    <h2>UN Sustainable Development Goals (SDGs)</h2>
    <ul>
        <li>
            <strong>Primary &mdash; SDG 17: Partnerships for the Goals (Target 17.17):</strong>
            Encouraging effective public, civil society, and university-community partnerships that share skills and resources.
        </li>
        <li>
            <strong>SDG 1: No Poverty:</strong>
            Supporting local NGOs working directly with underserved communities across Ghana.
        </li>
        <li>
            <strong>SDG 4: Quality Education (Target 4.4):</strong>
            Increasing the number of youth with relevant technical and vocational skills through hands-on practice.
        </li>
        <li>
            <strong>SDG 8: Decent Work and Economic Growth (Target 8.6):</strong>
            Reducing youth disengagement by helping students build verified work experience and portfolios.
        </li>
    </ul>
</section>

<section class="card">
    <h2>Project Team (Ashesi University)</h2>
    <ul>
        <li><strong>Jacklyn</strong> &mdash; Authentication &amp; Profiles (<code>auth/</code>, <code>profile/</code>)</li>
        <li><strong>Tapiwa</strong> &mdash; Tasks &amp; Discussions (<code>tasks/</code>)</li>
        <li><strong>Serge</strong> &mdash; Applications, Deliverables &amp; Records (<code>applications/</code>, <code>deliverables/</code>, <code>records/</code>, <code>dashboard/student.php</code>, <code>tasks/complete.php</code>)</li>
        <li><strong>Nasir</strong> &mdash; Admin, NGO Dashboard &amp; Public Pages (<code>admin/</code>, <code>dashboard/ngo.php</code>, <code>index.php</code>, <code>about.php</code>)</li>
    </ul>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
