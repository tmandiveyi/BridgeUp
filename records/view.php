<?php
/**
 * One volunteer record, laid out like a certificate.
 * It's public by code on purpose: a student can share the link with an employer
 * or scholarship panel and they can check it without an account.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$code = strtoupper(trim((string) ($_GET['code'] ?? '')));
$record = null;

if ($code !== '' && preg_match('/^BU-\d{4}-[A-F0-9]{8}$/', $code)) {
    $stmt = db()->prepare(
        'SELECT vr.hours, vr.record_code, vr.confirmed_at, vr.ngo_note,
                t.title, t.description,
                s.name AS student_name, sp.university,
                COALESCE(np.org_name, n.name) AS org_name, np.location
         FROM volunteer_records vr
         JOIN tasks t ON t.id = vr.task_id
         JOIN users s ON s.id = vr.student_id
         LEFT JOIN student_profiles sp ON sp.user_id = s.id
         JOIN users n ON n.id = vr.ngo_id
         LEFT JOIN ngo_profiles np ON np.user_id = n.id
         WHERE vr.record_code = ?'
    );
    $stmt->execute([$code]);
    $record = $stmt->fetch() ?: null;
}

$page_title = 'Volunteer record';
$page_css = ['tasks.css', 'records.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page tasks-narrow">
    <form class="record-lookup" method="get">
        <label for="code">Check a record code</label>
        <input id="code" name="code" placeholder="BU-2026-1A2B3C4D" value="<?= e($code) ?>" maxlength="20">
        <button class="btn btn-outline" type="submit">Check</button>
    </form>

    <?php if ($code === ''): ?>
        <p class="muted">Enter the code printed on a BridgeUp volunteer record to confirm it is genuine.</p>
    <?php elseif (!$record): ?>
        <div class="flash flash-error">No record matches that code.</div>
    <?php else: ?>
        <article class="certificate">
            <p class="eyebrow">BridgeUp verified volunteer record</p>
            <h1><?= e($record['student_name']) ?></h1>
            <?php if ($record['university']): ?><p class="muted"><?= e($record['university']) ?></p><?php endif; ?>

            <p class="cert-line">contributed <strong><?= (int) $record['hours'] ?> hours</strong> of volunteer work to</p>
            <h2><?= e($record['org_name']) ?></h2>
            <?php if ($record['location']): ?><p class="muted"><?= e($record['location']) ?></p><?php endif; ?>

            <p class="cert-line">on the task</p>
            <h3>“<?= e($record['title']) ?>”</h3>

            <?php if ($record['ngo_note']): ?>
                <blockquote>“<?= e($record['ngo_note']) ?>”<br><small>— <?= e($record['org_name']) ?></small></blockquote>
            <?php endif; ?>

            <div class="cert-foot">
                <span>Confirmed <?= e(date('j F Y', strtotime($record['confirmed_at']))) ?></span>
                <code><?= e($record['record_code']) ?></code>
            </div>
            <button class="btn btn-outline no-print" type="button" data-print>Print</button>
        </article>
    <?php endif; ?>
</div>
<script>
document.querySelectorAll('[data-print]').forEach(function (btn) {
    btn.addEventListener('click', function () { window.print(); });
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
