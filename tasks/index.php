<?php
/** Public task directory with bookmarkable search, filters, and pagination. */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$pdo = db();
// Read filters from the URL so people can bookmark or share a search.
$query = trim((string) ($_GET['q'] ?? ''));
$skillId = filter_input(INPUT_GET, 'skill', FILTER_VALIDATE_INT) ?: 0;
$minHours = filter_input(INPUT_GET, 'min_hours', FILTER_VALIDATE_INT);
$maxHours = filter_input(INPUT_GET, 'max_hours', FILTER_VALIDATE_INT);
$status = (string) ($_GET['status'] ?? '');
$allowedStatuses = ['open', 'assigned', 'submitted', 'completed', 'cancelled'];
if (!in_array($status, $allowedStatuses, true)) $status = '';
$page = max(1, (int) (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));
$perPage = 10;
$filtersOpen = $skillId || $minHours || $maxHours || $status;
$skillListStmt = $pdo->prepare('SELECT id, name FROM skills ORDER BY name');
$skillListStmt->execute();
$skills = $skillListStmt->fetchAll();

// Build the WHERE clause only from filters the visitor supplied.
// Search words and filter values stay in bound parameters below.
// Tasks from NGOs that are not approved (yet) stay hidden.
$conditions = $status === 'cancelled' ? ["u.status = 'active'"] : ["u.status = 'active'", "t.status <> 'cancelled'"];
$params = [];
if ($query !== '') {
    $conditions[] = '(t.title LIKE :q_title OR t.description LIKE :q_description OR u.name LIKE :q_name OR np.org_name LIKE :q_org OR np.location LIKE :q_loc OR EXISTS (SELECT 1 FROM task_skills qts JOIN skills qs ON qs.id = qts.skill_id WHERE qts.task_id = t.id AND qs.name LIKE :q_skill))';
    $like = '%' . $query . '%';
    $params += [':q_title' => $like, ':q_description' => $like, ':q_name' => $like, ':q_org' => $like, ':q_loc' => $like, ':q_skill' => $like];
}
if ($skillId > 0) {
    $conditions[] = 'EXISTS (SELECT 1 FROM task_skills fts WHERE fts.task_id = t.id AND fts.skill_id = :skill_id)';
    $params[':skill_id'] = $skillId;
}
if ($minHours !== false && $minHours !== null) {
    $conditions[] = 't.hours >= :min_hours';
    $params[':min_hours'] = max(2, min(10, $minHours));
}
if ($maxHours !== false && $maxHours !== null) {
    $conditions[] = 't.hours <= :max_hours';
    $params[':max_hours'] = max(2, min(10, $maxHours));
}
if ($status !== '') {
    $conditions[] = 't.status = :status';
    $params[':status'] = $status;
}
$where = implode(' AND ', $conditions);
$from = ' FROM tasks t JOIN users u ON u.id = t.ngo_id LEFT JOIN ngo_profiles np ON np.user_id = u.id';

// Count matching tasks first so we can keep the page number within range.
$countStmt = $pdo->prepare('SELECT COUNT(*)' . $from . ' WHERE ' . $where);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

// Fetch this page and its skills in one query; bind the page limits as integers.
$sql = 'SELECT t.id, t.title, t.description, t.hours, t.status, t.created_at, u.name AS ngo_name, COALESCE(np.org_name, u.name) AS org_name, np.location, GROUP_CONCAT(DISTINCT s.name ORDER BY s.name) AS skill_names'
    . $from . ' LEFT JOIN task_skills ts ON ts.task_id = t.id LEFT JOIN skills s ON s.id = ts.skill_id WHERE ' . $where
    . ' GROUP BY t.id ORDER BY t.created_at DESC, t.id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$tasks = $stmt->fetchAll();
$page_title = 'Browse tasks';
$page_css = 'tasks.css';
$include_tasks_js = true;
require __DIR__ . '/../includes/header.php';
?>
<div class="tasks-page" data-task-browser>
    <header class="page-head">
        <div>
            <p class="eyebrow">Skills-based volunteering</p>
            <h1>Find a task that fits your skills</h1>
            <p>Make a meaningful contribution in 2–10 hours, from wherever you are.</p>
        </div>
    </header>

    <form id="task-search-form" class="task-toolbar" method="get" action="<?= e(base_url('tasks/index.php')) ?>" role="search" data-task-search-form>
        <label class="search-box">
            <span class="task-icon" aria-hidden="true">⌕</span>
            <span class="sr-only">Search tasks</span>
            <input type="search" name="q" value="<?= e($query) ?>" placeholder="Search by task, skill or NGO">
        </label>
        <button class="btn btn-outline" type="button" data-filter-toggle aria-expanded="<?= $filtersOpen ? 'true' : 'false' ?>" aria-controls="task-filters">Filters</button>
        <button class="btn btn-gold" type="submit">Search</button>
    </form>

    <div class="filter-panel" id="task-filters" data-filter-panel <?= $filtersOpen ? '' : 'hidden' ?>>
        <div class="field">
            <label for="skill-filter">Skill</label>
            <select id="skill-filter" name="skill" form="task-search-form">
                <option value="">All skills</option>
                <?php foreach ($skills as $skill): ?>
                    <option value="<?= e((string) $skill['id']) ?>"<?= $skillId === (int) $skill['id'] ? ' selected' : '' ?>><?= e($skill['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="min-hours">Minimum hours</label>
            <select id="min-hours" name="min_hours" form="task-search-form">
                <option value="">Any</option>
                <?php for ($hours = 2; $hours <= 10; $hours++): ?>
                    <option value="<?= $hours ?>"<?= $minHours === $hours ? ' selected' : '' ?>><?= $hours ?>+</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="field">
            <label for="max-hours">Maximum hours</label>
            <select id="max-hours" name="max_hours" form="task-search-form">
                <option value="">Any</option>
                <?php for ($hours = 2; $hours <= 10; $hours++): ?>
                    <option value="<?= $hours ?>"<?= $maxHours === $hours ? ' selected' : '' ?>>Up to <?= $hours ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="field">
            <label for="status-filter">Status</label>
            <select id="status-filter" name="status" form="task-search-form">
                <option value="">Any status</option>
                <?php foreach ($allowedStatuses as $option): ?>
                    <option value="<?= e($option) ?>"<?= $status === $option ? ' selected' : '' ?>><?= e(ucfirst($option)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-outline" type="submit" form="task-search-form">Apply filters</button>
        <a class="text-link" href="<?= e(base_url('tasks/index.php')) ?>">Clear all</a>
    </div>
    <div class="results-meta">
        <b><?= e((string) $total) ?> <?= $total === 1 ? 'opportunity' : 'opportunities' ?></b>
        <span>Sorted by newest</span>
    </div>

    <?php if ($tasks): ?>
        <div class="task-grid">
            <?php foreach ($tasks as $task): ?>
                <?php
                $taskUrl = base_url('tasks/view.php?id=' . (int) $task['id']);
                $taskSkills = $task['skill_names'] ? explode(',', $task['skill_names']) : [];
                ?>
                <article class="task-card">
                    <div class="task-card-top">
                        <div class="ngo-icon" aria-hidden="true">▦</div>
                        <span class="status status-<?= e($task['status']) ?>"><?= e(ucfirst($task['status'])) ?></span>
                    </div>
                    <div>
                        <h2><a href="<?= e($taskUrl) ?>"><?= e($task['title']) ?></a></h2>
                        <p class="ngo-name"><?= e($task['org_name']) ?></p>
                    </div>
                    <p class="task-desc"><?= e($task['description']) ?></p>
                    <div class="tag-row">
                        <?php foreach ($taskSkills as $taskSkill): ?>
                            <span class="tag"><?= e($taskSkill) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="task-card-foot">
                        <span><?= e((string) $task['hours']) ?> hours</span>
                        <span><?= e($task['location'] ?: 'Location not specified') ?></span>
                        <a href="<?= e($taskUrl) ?>" aria-label="View <?= e($task['title']) ?>">→</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>No tasks found</h2>
            <p>Try a different search or clear your filters.</p>
            <a class="btn btn-outline" href="<?= e(base_url('tasks/index.php')) ?>">Clear search</a>
        </div>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Task pages">
            <?php for ($number = 1; $number <= $pages; $number++): ?>
                <?php
                $pageParams = $_GET;
                $pageParams['page'] = $number;
                ?>
                <a class="<?= $number === $page ? 'current' : '' ?>" <?= $number === $page ? 'aria-current="page"' : '' ?> href="<?= e(base_url('tasks/index.php?' . http_build_query($pageParams))) ?>"><?= e((string) $number) ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
