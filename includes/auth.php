<?php
/**
 * Authentication and authorization stubs.
 *
 * NOTE: STUBS ONLY — Jacklyn replaces these implementations when building auth/.
 */

/**
 * Returns the currently logged-in user array or null if guest.
 * Expected keys: id, role, name, email, status, photo.
 */
function current_user(): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return null;
    }

    return [
        'id'     => $_SESSION['user']['id'] ?? null,
        'role'   => $_SESSION['user']['role'] ?? null,
        'name'   => $_SESSION['user']['name'] ?? '',
        'email'  => $_SESSION['user']['email'] ?? '',
        'status' => $_SESSION['user']['status'] ?? 'active',
        'photo'  => $_SESSION['user']['photo'] ?? null,
    ];
}

/**
 * Requires an authenticated user; redirects guests to the login page.
 * Jacklyn replaces/expands this if active-status checks are added here.
 */
function require_login(): void
{
    if (current_user() === null) {
        flash('warning', 'Please log in to continue.');
        redirect('auth/login.php');
    }
}

/**
 * Requires a specific role ('student', 'ngo', or 'admin').
 * Redirects guests to login and aborts with 403 if the role does not match.
 */
function require_role(string $role): void
{
    require_login();

    $user = current_user();
    if (($user['role'] ?? '') !== $role) {
        abort_403('This page is restricted to ' . $role . ' accounts.');
    }
}

/**
 * Logs a user in by ID.
 * STUB ONLY — Jacklyn replaces this with a database lookup and session regeneration.
 */
function login_user(int $id): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    session_regenerate_id(true);

    // TODO (Jacklyn): Replace stub with a PDO query for user $id and store real user fields.
    $_SESSION['user'] = [
        'id'     => $id,
        'role'   => 'student',
        'name'   => 'Stub User',
        'email'  => '',
        'status' => 'active',
        'photo'  => null,
    ];
}

/**
 * Logs out the current user.
 * STUB ONLY — Jacklyn may expand session cleanup as needed.
 */
function logout_user(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    unset($_SESSION['user']);
    session_regenerate_id(true);
}

/**
 * Returns the URL for a user's profile photo or the default SVG avatar.
 * STUB ONLY — Jacklyn updates this once photo serving/uploads are implemented.
 */
function photo_url($user): string
{
    if (is_array($user) && !empty($user['photo'])) {
        return base_url('uploads/photos/' . ltrim((string) $user['photo'], '/'));
    }

    return base_url('assets/img/default-avatar.svg');
}
