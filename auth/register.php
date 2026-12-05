
<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$errors = [];

function registration_input(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$role = registration_input('role') ?: 'student';
$name = registration_input('name');
$email = registration_input('email');
$university = registration_input('university');
$org_name = registration_input('org_name');
$location = registration_input('location');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate account type.
    if (!in_array($role, ['student', 'ngo'], true)) {
        $errors[] = 'Please select a valid account type.';
    }

    // Validate personal information.
    if ($name === '' || mb_strlen($name) > 120) {
        $errors[] = 'Enter a valid full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 190) {
        $errors[] = 'Enter a valid email address.';
    }

    // Validate passwords.
    if (!is_string($password)
        || strlen($password) < 8
        || strlen($password) > 72
        || strpos($password, "\0") !== false) {
        $errors[] = 'Password must contain 8 to 72 bytes.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    // Validate role-specific information.
    if ($role === 'student'
        && ($university === '' || mb_strlen($university) > 160)) {
        $errors[] = 'Enter your university name.';
    }

    if ($role === 'ngo') {
        if ($org_name === '' || mb_strlen($org_name) > 160) {
            $errors[] = 'Enter your organisation name.';
        }

        if ($location === '' || mb_strlen($location) > 160) {
            $errors[] = 'Enter your organisation location.';
        }
    }

    if (empty($errors)) {

        $pdo = null;

        try {
            $pdo = db();

            // Check whether the email already exists.
            $stmt = $pdo->prepare(
                'SELECT id FROM users WHERE email = ?'
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errors[] = 'This email is already registered.';
            } else {

                // Students are active; NGOs require approval.
                $status = $role === 'student'
                    ? 'active'
                    : 'pending';

                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $pdo->beginTransaction();

                // Create the user account.
                $stmt = $pdo->prepare(
                    'INSERT INTO users
                    (role, name, email, password_hash, status)
                    VALUES (?, ?, ?, ?, ?)'
                );

                $stmt->execute([
                    $role,
                    $name,
                    $email,
                    $password_hash,
                    $status
                ]);

                $user_id = $pdo->lastInsertId();

                // Create the corresponding profile.
                if ($role === 'student') {

                    $stmt = $pdo->prepare(
                        'INSERT INTO student_profiles
                        (user_id, university)
                        VALUES (?, ?)'
                    );

                    $stmt->execute([
                        $user_id,
                        $university
                    ]);

                } else {

                    $stmt = $pdo->prepare(
                        'INSERT INTO ngo_profiles
                        (user_id, org_name, location)
                        VALUES (?, ?, ?)'
                    );

                    $stmt->execute([
                        $user_id,
                        $org_name,
                        $location
                    ]);
                }

                $pdo->commit();

                if ($role === 'student') {
                    flash(
                        'success',
                        'Account created successfully. Please log in.'
                    );
                } else {
                    flash(
                        'success',
                        'Registration successful. Your NGO account is awaiting admin approval.'
                    );
                }

                redirect('auth/login.php');
            }

        } catch (Throwable $exception) {

            if ($pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($exception->getMessage());

            $errors[] = 'Registration could not be completed. Please try again.';
        }
    }
}

$page_title = 'Register';
$page_css = 'auth.css';

require __DIR__ . '/../includes/header.php';
?>

<section class="register-layout">

    <div class="register-intro">

        <span class="auth-eyebrow">JOIN BRIDGEUP</span>

        <h1>Choose how you'll make an impact.</h1>

        <p>
            Create your free account. Student profiles
            are active immediately; new NGO accounts
            are reviewed to keep the community trusted.
        </p>

        <div class="auth-benefits">
            <p>✓ Build practical skills</p>
            <p>✓ Support local communities</p>
            <p>✓ Make meaningful connections</p>
        </div>

    </div>

    <div class="register-card">

        <?php if (!empty($errors)): ?>
            <div class="auth-errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm">

            <?= csrf_field() ?>

            <fieldset class="role-selection">

                <legend>Choose your account type</legend>

                <label class="role-option">
                    <input
                        type="radio"
                        name="role"
                        value="student"
                        <?= $role !== 'ngo' ? 'checked' : '' ?>
                    >
                    <span>
                        <strong>Student</strong>
                        <small>Volunteer your skills</small>
                    </span>
                </label>

                <label class="role-option">
                    <input
                        type="radio"
                        name="role"
                        value="ngo"
                        <?= $role === 'ngo' ? 'checked' : '' ?>
                    >
                    <span>
                        <strong>NGO</strong>
                        <small>Find skilled support</small>
                    </span>
                </label>

            </fieldset>

            <h2 id="formTitle">Create your student account</h2>

            <p class="auth-muted">
                Fields marked with * are required.
            </p>

            <div class="auth-form-grid">

                <div class="auth-field">
                    <label for="name">Full name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="e.g. Ama Mensah"
                        value="<?= e($name) ?>"
                        maxlength="120"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="email">Email address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?= e($email) ?>"
                        maxlength="190"
                        autocomplete="email"
                        required
                    >
                </div>

            </div>

            <div id="studentFields">

                <div class="auth-field">
                    <label for="university">University *</label>
                    <input
                        type="text"
                        id="university"
                        name="university"
                        placeholder="e.g. Ashesi University"
                        value="<?= e($university) ?>"
                        maxlength="160"
                    >
                </div>

            </div>

            <div id="ngoFields" hidden>

                <div class="auth-field">
                    <label for="org_name">Organisation name *</label>
                    <input
                        type="text"
                        id="org_name"
                        name="org_name"
                        value="<?= e($org_name) ?>"
                        maxlength="160"
                        placeholder="Enter organisation name"
                    >
                </div>

                <div class="auth-field">
                    <label for="location">Location *</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="<?= e($location) ?>"
                        maxlength="160"
                        placeholder="e.g. Accra, Ghana"
                    >
                </div>

                <p class="approval-notice">
                    Your NGO account requires administrator
                    approval before activation.
                </p>

            </div>

            <div class="auth-form-grid">

                <div class="auth-field">
                    <label for="password">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="confirm_password">
                        Confirm password *
                    </label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Repeat your password"
                        autocomplete="new-password"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="auth-submit">
                Create account
            </button>

            <p class="auth-bottom">
                Already have an account?
                <a href="<?= e(base_url('auth/login.php')) ?>">
                    Log in
                </a>
            </p>

        </form>

    </div>

</section>

<script>
const roleInputs = document.querySelectorAll(
    'input[name="role"]'
);

function updateRegistrationForm() {

    const role = document.querySelector(
        'input[name="role"]:checked'
    ).value;

    const isStudent = role === 'student';

    document.getElementById('studentFields').hidden =
        !isStudent;

    document.getElementById('ngoFields').hidden =
        isStudent;

    document.getElementById('university').required =
        isStudent;

    document.getElementById('org_name').required =
        !isStudent;

    document.getElementById('location').required =
        !isStudent;

    document.getElementById('formTitle').textContent =
        isStudent
            ? 'Create your student account'
            : 'Create your NGO account';
}

roleInputs.forEach(input => {
    input.addEventListener(
        'change',
        updateRegistrationForm
    );
});

updateRegistrationForm();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
