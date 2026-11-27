<?php
/**
 * Shared helper functions used across BridgeUp pages.
 */

/**
 * Loads and caches the application configuration array.
 */
function app_config(): array
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $localPath = __DIR__ . '/../config/config.php';
    $samplePath = __DIR__ . '/../config/config.sample.php';

    if (is_file($localPath)) {
        $config = require $localPath;
    } elseif (is_file($samplePath)) {
        $config = require $samplePath;
    } else {
        $config = ['base_url' => ''];
    }

    return $config;
}

/**
 * Escapes text safely for HTML output.
 */
function e(mixed $text): string
{
    return htmlspecialchars((string) ($text ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Returns the current session CSRF token, creating one if needed.
 */
function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Renders a hidden CSRF input field for POST forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifies the submitted CSRF token on POST requests, aborting with 403 on mismatch.
 */
function csrf_check(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $submitted = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';

    if (!is_string($submitted) || $expected === '' || !hash_equals($expected, $submitted)) {
        abort_403('Invalid or missing CSRF token. Please refresh the page and try again.');
    }
}

/**
 * Queues a flash message in the session for the next page render.
 */
function flash(string $type, string $msg): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash'][] = [
        'type'    => $type,
        'message' => $msg,
    ];
}

/**
 * Outputs and clears all queued session flash messages.
 */
function render_flash(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return;
    }

    $messages = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $allowedTypes = ['success', 'error', 'warning', 'info'];

    foreach ($messages as $item) {
        $type = in_array($item['type'] ?? '', $allowedTypes, true) ? $item['type'] : 'info';
        $message = $item['message'] ?? '';
        echo '<div class="flash flash-' . e($type) . '" role="alert">' . e($message) . '</div>' . "\n";
    }
}

/**
 * Builds an internal URL prefixed with the configured base_url.
 */
function base_url(string $path = ''): string
{
    $config = app_config();
    $base = rtrim((string) ($config['base_url'] ?? ''), '/');
    $cleanPath = ltrim($path, '/');

    if ($cleanPath === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base . '/' . $cleanPath;
}

/**
 * Redirects to an internal path using base_url() and exits.
 */
function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Sends an HTTP 403 Forbidden response and stops execution.
 */
function abort_403(string $message = 'You do not have permission to access this page.'): never
{
    http_response_code(403);
    $homeUrl = base_url('index.php');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>403 Forbidden - BridgeUp</title>'
        . '<link rel="stylesheet" href="' . e(base_url('assets/css/style.css')) . '">'
        . '</head><body><main class="container">'
        . '<div class="card"><h1>403 &mdash; Access Denied</h1>'
        . '<p>' . e($message) . '</p>'
        . '<p><a class="btn btn-secondary" href="' . e($homeUrl) . '">Back to Home</a></p>'
        . '</div></main></body></html>';
    exit;
}
