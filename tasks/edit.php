<?php
/** Edit an open task owned by the active NGO. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('ngo');
$user = current_user();
if (($user['status'] ?? '') !== 'active') abort_403('Only active NGO accounts can edit tasks.');
$taskId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
if (!$taskId) {
    http_response_code(404);
    exit('Task not found.');
}
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = :id');
$stmt->execute([':id' => $taskId]);
$task = $stmt->fetch();
if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}
// Check ownership and status on the server, even if the edit form is hidden.
if ((int) $task['ngo_id'] !== (int) $user['id']) abort_403('You can only edit tasks posted by your NGO.');
if ($task['status'] !== 'open') abort_403('Only open tasks can be edited.');
$skillListStmt = $pdo->prepare('SELECT id, name FROM skills ORDER BY name');
$skillListStmt->execute();
$skills = $skillListStmt->fetchAll();
$skillStmt = $pdo->prepare('SELECT skill_id FROM task_skills WHERE task_id = :id');
$skillStmt->execute([':id' => $taskId]);
$selectedSkills = array_map('intval', $skillStmt->fetchAll(PDO::FETCH_COLUMN));
$errors = [];
$title = (string) $task['title'];
$description = (string) $task['description'];
$hours = (string) $task['hours'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $hours = (string) ($_POST['hours'] ?? '');
    // Keep only valid, unique skill IDs from the submitted checkboxes.
    $selectedSkills = [];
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
    if (!preg_match('/^(?:[2-9]|10)$/', $hours)) {
        $errors[] = 'Estimated hours must be a whole number from 2 to 10.';
    }
    $validIds = array_map('intval', array_column($skills, 'id'));
    if (!$selectedSkills || array_diff($selectedSkills, $validIds)) {
        $errors[] = 'Choose at least one available skill.';
    }
    if (!$errors) {
        try {
            // Update the task and replace its skill links in one transaction.
            $pdo->beginTransaction();
            $update = $pdo->prepare("UPDATE tasks SET title = :title, description = :description, hours = :hours WHERE id = :id AND ngo_id = :ngo_id AND status = 'open'");
            $update->execute([':title' => $title, ':description' => $description, ':hours' => (int) $hours, ':id' => $taskId, ':ngo_id' => (int) $user['id']]);
            if ($update->rowCount() === 0) {
                // No changed values can also mean rowCount is zero, so confirm it is still editable.
                $verify = $pdo->prepare("SELECT id FROM tasks WHERE id = :id AND ngo_id = :ngo_id AND status = 'open'");
                $verify->execute([':id' => $taskId, ':ngo_id' => (int) $user['id']]);
                if (!$verify->fetchColumn()) throw new RuntimeException('Task is no longer editable.');
            }
            $delete = $pdo->prepare('DELETE FROM task_skills WHERE task_id = :id');
            $delete->execute([':id' => $taskId]);
            $attach = $pdo->prepare('INSERT INTO task_skills (task_id, skill_id) VALUES (:task_id, :skill_id)');
            foreach ($selectedSkills as $skillId) {
                $attach->execute([':task_id' => $taskId, ':skill_id' => $skillId]);
            }
            $pdo->commit();
            flash('success', 'Your task has been updated.');
            redirect('tasks/view.php?id=' . $taskId);
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'The task could not be updated. Please try again.';
        }
    }
}
$page_title = 'Edit task';
$page_css = 'tasks.css';
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page tasks-narrow">
    <header class="page-head">
        <div>
            <p class="eyebrow">NGO workspace</p>
            <h1>Edit task</h1>
            <p>Update the scope while this task is still open.</p>
        </div>
    </header>

    <?php foreach ($errors as $error): ?>
        <div class="flash flash-error" role="alert"><?= e($error) ?></div>
    <?php endforeach; ?>

    <form class="form-card" method="post" action="<?= e(base_url('tasks/edit.php?id=' . $taskId)) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="task_id" value="<?= e((string) $taskId) ?>">
        <div class="field">
            <label for="task-title">Task title *</label>
            <input id="task-title" name="title" maxlength="180" required value="<?= e($title) ?>">
        </div>
        <div class="field">
            <label for="task-description">Description *</label>
            <textarea id="task-description" name="description" rows="5" required><?= e($description) ?></textarea>
        </div>
        <div class="field">
            <label for="task-hours">Estimated hours *</label>
            <input id="task-hours" name="hours" type="number" min="2" max="10" step="1" required value="<?= e($hours) ?>">
        </div>
        <fieldset class="field">
            <legend>Skills *</legend>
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
            <a class="btn btn-outline" href="<?= e(base_url('tasks/view.php?id=' . $taskId)) ?>">Cancel</a>
            <button class="btn btn-gold" type="submit">Save changes</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
