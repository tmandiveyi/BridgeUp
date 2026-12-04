<?php
/** Create a task for the active NGO account. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('ngo');
$user = current_user();
if (($user['status'] ?? '') !== 'active') {
    abort_403('Only active NGO accounts can post tasks.');
}
$pdo = db();
// Use the skills already in the database so submitted tasks reference valid skill IDs.
$skillStmt = $pdo->prepare('SELECT id, name FROM skills ORDER BY name');
$skillStmt->execute();
$skills = $skillStmt->fetchAll();
$errors = [];
$title = '';
$description = '';
$hours = '';
$selectedSkills = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $hoursInput = (string) ($_POST['hours'] ?? '');
    $hours = $hoursInput;
    // Ignore malformed IDs and remove repeated selections before checking them.
    foreach ((array) ($_POST['skills'] ?? []) as $skillId) {
        if (filter_var($skillId, FILTER_VALIDATE_INT) !== false && (int) $skillId > 0) {
            $selectedSkills[] = (int) $skillId;
        }
    }
    $selectedSkills = array_values(array_unique($selectedSkills));

    if (preg_match('/^.{1,180}$/us', $title) !== 1) {
        $errors[] = 'Enter a task title up to 180 characters.';
    }
    if ($description === '') {
        $errors[] = 'Enter a description for the task.';
    }
    if (!preg_match('/^(?:[2-9]|10)$/', $hoursInput)) {
        $errors[] = 'Estimated hours must be a whole number from 2 to 10.';
    }
    $validIds = array_map('intval', array_column($skills, 'id'));
    if (!$selectedSkills || array_diff($selectedSkills, $validIds)) {
        $errors[] = 'Choose at least one available skill.';
    }
    if (!$errors) {
        try {
            // Save the task and its skill links together so they cannot get out of sync.
            $pdo->beginTransaction();
            $insert = $pdo->prepare("INSERT INTO tasks (ngo_id, title, description, hours, status) VALUES (:ngo_id, :title, :description, :hours, 'open')");
            $insert->execute([':ngo_id' => (int) $user['id'], ':title' => $title, ':description' => $description, ':hours' => (int) $hours]);
            $taskId = (int) $pdo->lastInsertId();
            $attach = $pdo->prepare('INSERT INTO task_skills (task_id, skill_id) VALUES (:task_id, :skill_id)');
            foreach ($selectedSkills as $skillId) {
                $attach->execute([':task_id' => $taskId, ':skill_id' => $skillId]);
            }
            $pdo->commit();
            flash('success', 'Your task has been published.');
            redirect('tasks/view.php?id=' . $taskId);
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'The task could not be published. Please try again.';
        }
    }
}
$page_title = 'Post a new task';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page tasks-narrow">
    <header class="page-head">
        <div>
            <p class="eyebrow">NGO workspace</p>
            <h1>Post a new task</h1>
            <p>Keep the scope focused so a student can deliver useful work in 2–10 hours.</p>
        </div>
    </header>

    <?php foreach ($errors as $error): ?>
        <div class="flash flash-error" role="alert"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form class="form-card" method="post" action="<?= e(base_url('tasks/create.php')) ?>">
        <?= csrf_field() ?>
        <div class="field">
            <label for="task-title">Task title *</label>
            <input id="task-title" name="title" type="text" maxlength="180" required placeholder="e.g. Design a fundraising poster" value="<?= e($title) ?>">
        </div>
        <div class="field">
            <label for="task-description">Description *</label>
            <textarea id="task-description" name="description" rows="5" required placeholder="Explain the context, what help you need and what a successful result looks like."><?= e($description) ?></textarea>
            <small>Be clear about the final deliverable.</small>
        </div>
        <div class="field">
            <label for="task-hours">Estimated hours *</label>
            <input id="task-hours" name="hours" type="number" min="2" max="10" step="1" required value="<?= e($hours) ?>">
            <small>Tasks must take between 2 and 10 hours.</small>
        </div>
        <fieldset class="field">
            <legend>Skills *</legend>
            <p class="field-hint">Choose all that apply.</p>
            <div class="check-grid">
                <?php foreach ($skills as $skill): ?>
                    <label>
                        <input type="checkbox" name="skills[]" value="<?= e((string) $skill['id']) ?>"<?= in_array((int) $skill['id'], $selectedSkills, true) ? ' checked' : '' ?>>
                        <span><?= e($skill['name']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="button-row">
            <a class="btn btn-outline" href="<?= e(base_url('dashboard/ngo.php')) ?>">Cancel</a>
            <button class="btn btn-gold" type="submit">Publish task →</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
