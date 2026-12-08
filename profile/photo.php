<?php
require_once __DIR__ . '/../includes/auth.php';

$file = $_GET['file'] ?? '';
if (!is_string($file) || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/D', $file)) {
    http_response_code(404);
    exit;
}
$path = __DIR__ . '/../uploads/photos/' . $file;
if (!is_file($path)) {
    http_response_code(404);
    exit;
}
$types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
header('Content-Type: ' . $types[pathinfo($file, PATHINFO_EXTENSION)]);
header('X-Content-Type-Options: nosniff');
readfile($path);
