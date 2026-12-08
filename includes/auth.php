
<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Start a secure session if one does not exist.
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off'
    ]);
}

// Return the currently logged-in user.
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare(
        'SELECT id, role, name, email, status, photo
         FROM users
         WHERE id = ?'
    );

    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || $user['status'] !== 'active') {
        unset($_SESSION['user_id']);
        return null;
    }

    return $user;
}

// Protect pages from unauthenticated users.
function require_login(): array
{
    $user = current_user();

    if (!$user) {
        flash('error', 'Please log in to continue.');
        redirect('auth/login.php');
        exit;
    }

    return $user;
}

// Restrict pages to a specific user role.
function require_role(string $role): array
{
    $user = require_login();

    if ($user['role'] !== $role) {
        http_response_code(403);
        exit('Access denied. You do not have permission to access this page.');
    }

    return $user;
}

// Create an authenticated session.
function login_user(array $user): void
{
    if ($user['status'] !== 'active') {
        throw new RuntimeException('Account is not active.');
    }

    session_regenerate_id(true);

    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['id'];
}

// Destroy the authenticated session.
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

// Redirect users to the appropriate dashboard.
function redirect_to_dashboard(array $user): void
{
    switch ($user['role']) {
        case 'student':
            redirect('dashboard/student.php');
            break;

        case 'ngo':
            redirect('dashboard/ngo.php');
            break;

        case 'admin':
            redirect('admin/index.php');
            break;

        default:
            redirect('index.php');
    }

    exit;
}

// Return the user's profile photo or default avatar.
function photo_url(array $user): string
{
    $photo = $user['photo'] ?? '';

    if (is_string($photo) && $photo !== '') {
        return base_url(
            'profile/photo.php?file=' . rawurlencode(basename($photo))
        );
    }

    return base_url('assets/img/default-avatar.svg');
}
