<?php
/**
 * The impact numbers from our proposal, in one place so the About page
 * and the admin impact page always agree.
 */

function impact_metrics(PDO $pdo): array
{
    $m = $pdo->query(
        "SELECT
            (SELECT COUNT(*) FROM tasks t JOIN users u ON u.id = t.ngo_id AND u.status = 'active' WHERE t.status <> 'cancelled') AS tasks_posted,
            (SELECT COUNT(*) FROM tasks WHERE status = 'completed') AS tasks_completed,
            (SELECT COALESCE(SUM(hours), 0) FROM volunteer_records) AS hours,
            (SELECT COUNT(*) FROM users WHERE role = 'ngo' AND status = 'active') AS ngos,
            (SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 'active') AS students,
            (SELECT COUNT(DISTINCT student_id) FROM volunteer_records) AS active_volunteers"
    )->fetch();

    // NGOs that came back to post a second task.
    $m['returning_ngos'] = (int) $pdo->query(
        "SELECT COUNT(*) FROM (SELECT ngo_id FROM tasks GROUP BY ngo_id HAVING COUNT(*) >= 2) x"
    )->fetchColumn();

    $m = array_map('intval', $m);
    $m['completion_rate'] = $m['tasks_posted'] > 0 ? round($m['tasks_completed'] / $m['tasks_posted'] * 100) : 0;
    $m['return_rate'] = $m['ngos'] > 0 ? round($m['returning_ngos'] / $m['ngos'] * 100) : 0;

    return $m;
}
