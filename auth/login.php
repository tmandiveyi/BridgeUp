
<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$errors = [];
$email = '';

// Redirect users who are already logged in.
$user = current_user();

if ($user) {
    redirect_to_dashboard($user);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    $password = $_POST['password'] ?? '';

    // Validate submitted information.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 190) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!is_string($password)
        || $password === ''
        || strlen($password) > 72
        || strpos($password, "\0") !== false) {
        $errors[] = 'Please enter a valid password.';
    }

    if (empty($errors)) {

        try {

            // Find the user by email address.
            $stmt = db()->prepare(
                'SELECT id, role, name, email,
                        password_hash, status, photo
                 FROM users
                 WHERE email = ?
                 LIMIT 1'
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify the submitted password.
            if (!$user || !password_verify(
                $password,
                $user['password_hash']
            )) {

                $errors[] = 'Incorrect email address or password.';

            } elseif ($user['status'] === 'pending') {

                $errors[] = 'Your account is awaiting administrator approval. Please try again once it has been approved.';

            } elseif ($user['status'] === 'rejected') {

                $errors[] = 'Your account has not been approved. Please contact the administrator.';

            } elseif ($user['status'] !== 'active') {

                $errors[] = 'Your account is currently inactive.';

            } else {

                // Create the authenticated session.
                login_user($user);

                flash(
                    'success',
                    'Welcome back, ' . $user['name'] . '!'
                );

                // Redirect according to the user's role.
                redirect_to_dashboard($user);
            }

        } catch (Throwable $exception) {

            error_log($exception->getMessage());

            $errors[] = 'Unable to log in at the moment. Please try again.';
        }
    }
}

$page_title = 'Log In';
$page_css = 'auth.css';

require __DIR__ . '/../includes/header.php';
?>

<section class="login-layout">

    <div class="login-card">

        <div class="login-icon" aria-hidden="true">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="34"
                height="34"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <rect x="3" y="11"
                      width="18" height="11" rx="2"/>

                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                <circle cx="12" cy="16" r="1"/>
            </svg>

        </div>

        <h1>Welcome back</h1>

        <p class="login-description">
            Log in to continue making a difference.
        </p>

        <?php if (!empty($errors)): ?>

            <div class="auth-errors" role="alert">

                <?php foreach ($errors as $error): ?>

                    <p><?= e($error) ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <?= csrf_field() ?>

            <div class="auth-field">

                <label for="email">
                    Email address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="<?= e($email) ?>"
                    autocomplete="email"
                    maxlength="190"
                    required
                >

            </div>

            <div class="auth-field">

                <label for="password">
                    Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        aria-controls="password"
                        aria-pressed="false"
                    >
                        Show
                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="auth-submit"
            >
                Log in
            </button>

            <p class="auth-bottom">

                Don't have an account?

                <a href="<?= e(base_url('auth/register.php')) ?>">
                    Register
                </a>

            </p>

        </form>

    </div>

</section>

<script>

const passwordInput = document.getElementById('password');

const togglePassword = document.getElementById(
    'togglePassword'
);

togglePassword.addEventListener('click', function () {

    const isHidden = passwordInput.type === 'password';

    passwordInput.type = isHidden
        ? 'text'
        : 'password';

    togglePassword.textContent = isHidden
        ? 'Hide'
        : 'Show';

    togglePassword.setAttribute(
        'aria-pressed',
        String(isHidden)
    );

});

</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
