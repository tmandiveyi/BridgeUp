<?php
/**
 * The assigned student uploads their finished work here.
 * Uploading moves the task to "submitted" so the NGO can review it.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_role('student');
$pdo = db();

$taskId = filter_input(INPUT_GET, 'task_id', FILTER_VALIDATE_INT);
if (!$taskId) {
    http_response_code(400);
    exit('Invalid task.');
}

$stmt = $pdo->prepare(
    'SELECT t.id, t.title, t.hours, t.status, t.assigned_student_id, COALESCE(np.org_name, u.name) AS org_name
     FROM tasks t
     JOIN users u ON u.id = t.ngo_id
     LEFT JOIN ngo_profiles np ON np.user_id = t.ngo_id
     WHERE t.id = ?'
);
$stmt->execute([$taskId]);
$task = $stmt->fetch();

if (!$task) {
    http_response_code(404);
    exit('Task not found.');
}
if ((int) $task['assigned_student_id'] !== (int) $user['id']) {
    abort_403('Only the student assigned to this task can upload work for it.');
}

$canUpload = in_array($task['status'], ['assigned', 'submitted'], true);

// Office docs are zip files underneath, so finfo may report them as application/zip.
$allowed = [
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    'xls'  => ['application/vnd.ms-excel'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
    'csv'  => ['text/csv', 'text/plain', 'application/csv'],
    'txt'  => ['text/plain'],
    'png'  => ['image/png'],
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'zip'  => ['application/zip', 'application/x-zip-compressed'],
];
$maxBytes = 10 * 1024 * 1024;
$errors = [];
$note = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $note = trim((string) ($_POST['note'] ?? ''));
    $file = $_FILES['deliverable'] ?? null;

    if (!$canUpload) {
        $errors[] = 'This task is no longer accepting uploads.';
    }
    if (mb_strlen($note) > 1000) {
        $errors[] = 'Keep your note under 1,000 characters.';
    }

    if (!$file || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Choose a file to upload.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxBytes) {
        $errors[] = 'Files must be 10 MB or smaller.';
    } else {
        $originalName = basename((string) $file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        if (!isset($allowed[$ext]) || !in_array($mime, $allowed[$ext], true)) {
            $errors[] = 'That file type is not allowed. Use PDF, Word, Excel, PowerPoint, CSV, TXT, PNG, JPG or ZIP.';
        }
    }

    if (!$errors) {
        // Random name on disk; the real name is only kept in the database.
        $storedName = bin2hex(random_bytes(24)) . '.' . $ext;
        $target = __DIR__ . '/../uploads/deliverables/' . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            $errors[] = 'Could not save the file. Please try again.';
        } else {
            $pdo->beginTransaction();
            try {
                $pdo->prepare('INSERT INTO deliverables (task_id, student_id, stored_name, original_name, note) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$taskId, (int) $user['id'], $storedName, mb_substr($originalName, 0, 255), $note === '' ? null : $note]);
                $pdo->prepare("UPDATE tasks SET status = 'submitted' WHERE id = ? AND status IN ('assigned', 'submitted')")
                    ->execute([$taskId]);
                $pdo->commit();

                flash('success', 'Your work has been submitted. The NGO will review it.');
                redirect('tasks/view.php?id=' . $taskId);
            } catch (Throwable $ex) {
                $pdo->rollBack();
                @unlink($target);
                error_log($ex->getMessage());
                $errors[] = 'Could not save your submission. Please try again.';
            }
        }
    }
}

$prev = $pdo->prepare('SELECT id, original_name, note, uploaded_at FROM deliverables WHERE task_id = ? AND student_id = ? ORDER BY uploaded_at DESC, id DESC');
$prev->execute([$taskId, (int) $user['id']]);
$previous = $prev->fetchAll();

$page_title = 'Upload work';
$page_css = ['tasks.css', 'dashboard.css'];
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page tasks-narrow">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a href="<?= e(base_url('dashboard/student.php')) ?>">Dashboard</a>
        <span>/</span>
        <a href="<?= e(base_url('tasks/view.php?id=' . (int) $task['id'])) ?>"><?= e($task['title']) ?></a>
        <span>/</span>
        <span>Upload work</span>
    </nav>

    <div class="form-card">
        <p class="eyebrow"><?= e($task['org_name']) ?> &middot; <?= (int) $task['hours'] ?> hours</p>
        <h1>Submit your work</h1>
        <p class="muted">Upload the finished file for “<?= e($task['title']) ?>”. You can upload a new version until the NGO marks the task complete.</p>

        <?php if ($errors): ?>
            <div class="flash flash-error" role="alert">
                <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($canUpload): ?>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="deliverable">File (max 10 MB)</label>
                    <input type="file" id="deliverable" name="deliverable" required
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.pptx,.csv,.txt,.png,.jpg,.jpeg,.zip">
                    <p class="field-hint">PDF, Word, Excel, PowerPoint, CSV, TXT, PNG, JPG or ZIP.</p>
                </div>
                <div class="field">
                    <label for="note">Note to the NGO (optional)</label>
                    <textarea id="note" name="note" rows="4" maxlength="1000"><?= e($note) ?></textarea>
                </div>
                <button class="btn btn-gold" type="submit">Submit work</button>
            </form>
        <?php else: ?>
            <p class="flash flash-info">This task is <?= e($task['status']) ?>, so uploads are closed.</p>
        <?php endif; ?>

        <?php if ($previous): ?>
            <h2>Your uploads</h2>
            <ul class="file-list">
                <?php foreach ($previous as $d): ?>
                    <li>
                        <a href="<?= e(base_url('deliverables/download.php?id=' . (int) $d['id'])) ?>"><?= e($d['original_name']) ?></a>
                        <small class="muted"><?= e(date('j M Y, g:i a', strtotime($d['uploaded_at']))) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
