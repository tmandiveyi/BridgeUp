<?php
/**
 * Handles NGO approval and rejection.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $status = ($_GET['action'] === 'approve') ? 'active' : 'rejected';
    
    // Update the user's status in the database
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'ngo'");
    $stmt->execute([$status, $id]);
    
    // Redirect back to the admin dashboard
    header("Location: index.php");
    exit;
} else {
    // If someone visits this page without clicking a button, send them back
    header("Location: index.php");
    exit;
}
?>