
<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$user = require_login();
$pdo = db();

$userId = (int) $user['id'];
$isStudent = $user['role'] === 'student';
$isNgo = $user['role'] === 'ngo';

if (!$isStudent && !$isNgo) {
    abort_403();
}

$errors = [];
$profile = [];
$allSkills = [];
$selectedSkills = [];

// Load existing profile information.
if ($isStudent) {

    $stmt = $pdo->prepare(
        'SELECT * FROM student_profiles WHERE user_id = ?'
    );

    $stmt->execute([$userId]);
    $profile = $stmt->fetch() ?: [];

    $allSkills = $pdo->query(
        'SELECT id, name FROM skills ORDER BY name'
    )->fetchAll();

    $stmt = $pdo->prepare(
        'SELECT skill_id FROM user_skills WHERE user_id = ?'
    );

    $stmt->execute([$userId]);

    $selectedSkills = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

} elseif ($isNgo) {

    $stmt = $pdo->prepare(
        'SELECT * FROM ngo_profiles WHERE user_id = ?'
    );

    $stmt->execute([$userId]);
    $profile = $stmt->fetch() ?: [];
}

// Safely retrieve submitted text.
function profile_input(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

// Process submitted forms.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $action = profile_input('action');

    // ======================================
    // UPDATE PERSONAL INFORMATION
    // ======================================

    if ($action === 'update_profile') {

        $name = profile_input('name');
        $email = strtolower(profile_input('email'));

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Enter a valid full name (maximum 120 characters).';
        }

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 190
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        // Check whether the email is already registered.
        $stmt = $pdo->prepare(
            'SELECT id FROM users
             WHERE email = ? AND id != ?'
        );

        $stmt->execute([$email, $userId]);

        if ($stmt->fetch()) {
            $errors[] = 'This email address is already registered.';
        }

        // Require password confirmation for email changes.
        if ($email !== strtolower($user['email'])) {

            $stmt = $pdo->prepare(
                'SELECT password_hash FROM users WHERE id = ?'
            );

            $stmt->execute([$userId]);

            $hash = $stmt->fetchColumn();

            if (
                !$hash ||
                !password_verify(
                    profile_input('email_password'),
                    $hash
                )
            ) {
                $errors[] = 'Enter your current password to change your email.';
            }
        }

        if ($isStudent) {

            $university = profile_input('university');
            $bio = profile_input('bio');

            if (mb_strlen($university) > 160) {
                $errors[] = 'University name is too long.';
            }

            if (mb_strlen($bio) > 2000) {
                $errors[] = 'Biography cannot exceed 2000 characters.';
            }

            $submittedSkills = $_POST['skills'] ?? [];

            if (!is_array($submittedSkills)) {
                $submittedSkills = [];
            }

            $validSkillIds = array_map(
                'intval',
                array_column($allSkills, 'id')
            );

            $selectedSkills = [];

            foreach ($submittedSkills as $skillId) {

                if (
                    is_string($skillId)
                    && ctype_digit($skillId)
                    && in_array(
                        (int) $skillId,
                        $validSkillIds,
                        true
                    )
                ) {
                    $selectedSkills[] = (int) $skillId;
                }
            }

            $selectedSkills = array_unique($selectedSkills);

            $profile['university'] = $university;
            $profile['bio'] = $bio;

        } elseif ($isNgo) {

            $orgName = profile_input('org_name');
            $description = profile_input('description');
            $website = profile_input('website');
            $location = profile_input('location');

            if ($orgName === '' || mb_strlen($orgName) > 160) {
                $errors[] = 'Enter a valid organisation name.';
            }

            if (mb_strlen($description) > 2000) {
                $errors[] = 'Description cannot exceed 2000 characters.';
            }

            if (mb_strlen($location) > 160) {
                $errors[] = 'Location is too long.';
            }

            if ($website !== '') {

                $scheme = strtolower(
                    (string) parse_url($website, PHP_URL_SCHEME)
                );

                if (
                    !filter_var($website, FILTER_VALIDATE_URL)
                    || strlen($website) > 255
                    || !in_array($scheme, ['http', 'https'], true)
                ) {
                    $errors[] = 'Enter a valid HTTP or HTTPS website address.';
                }
            }

            $profile['org_name'] = $orgName;
            $profile['description'] = $description;
            $profile['website'] = $website;
            $profile['location'] = $location;
        }

        $user['name'] = $name;
        $user['email'] = $email;

        if (!$errors) {

            try {

                $pdo->beginTransaction();

                $stmt = $pdo->prepare(
                    'UPDATE users
                     SET name = ?, email = ?
                     WHERE id = ?'
                );

                $stmt->execute([$name, $email, $userId]);

                if ($isStudent) {

                    $stmt = $pdo->prepare(
                        'INSERT INTO student_profiles
                         (user_id, university, bio)
                         VALUES (?, ?, ?)
                         ON DUPLICATE KEY UPDATE
                         university = VALUES(university),
                         bio = VALUES(bio)'
                    );

                    $stmt->execute([
                        $userId,
                        $university,
                        $bio
                    ]);

                    // Replace previous skill selections.
                    $stmt = $pdo->prepare(
                        'DELETE FROM user_skills
                         WHERE user_id = ?'
                    );

                    $stmt->execute([$userId]);

                    $stmt = $pdo->prepare(
                        'INSERT INTO user_skills
                         (user_id, skill_id)
                         VALUES (?, ?)'
                    );

                    foreach ($selectedSkills as $skillId) {
                        $stmt->execute([$userId, $skillId]);
                    }

                } elseif ($isNgo) {

                    $stmt = $pdo->prepare(
                        'INSERT INTO ngo_profiles
                         (user_id, org_name, description, website, location)
                         VALUES (?, ?, ?, ?, ?)
                         ON DUPLICATE KEY UPDATE
                         org_name = VALUES(org_name),
                         description = VALUES(description),
                         website = VALUES(website),
                         location = VALUES(location)'
                    );

                    $stmt->execute([
                        $userId,
                        $orgName,
                        $description,
                        $website,
                        $location
                    ]);
                }

                $pdo->commit();

                flash('success', 'Your profile has been updated successfully.');

                redirect('profile/view.php');

            } catch (Throwable $exception) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($exception->getMessage());

                $errors[] = 'Unable to update your profile. Please try again.';
            }
        }
    }

    // ======================================
    // UPLOAD PROFILE PHOTO
    // ======================================

    elseif ($action === 'upload_photo') {

        $file = $_FILES['photo'] ?? null;

        if (
            !$file ||
            ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
        ) {

            $errors[] = 'Please select a valid image to upload.';

        } elseif (
            !is_uploaded_file($file['tmp_name'])
            || $file['size'] > 10 * 1024 * 1024
            || $file['size'] <= 0
        ) {

            $errors[] = 'Your image must be 10 MB or smaller.';

        } else {

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $imageInfo = @getimagesize($file['tmp_name']);

            if (
                !isset($allowedTypes[$mime])
                || !$imageInfo
                || $imageInfo['mime'] !== $mime
            ) {

                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';

            } elseif (
                $imageInfo[0] > 8000
                || $imageInfo[1] > 8000
                || $imageInfo[0] * $imageInfo[1] > 24000000
            ) {

                $errors[] = 'Please choose an image under 24 megapixels and 8000 pixels per side.';

            } else {

                $uploadDir = __DIR__ . '/../uploads/photos/';

                $extension = 'jpg';
                $newName = bin2hex(random_bytes(24)) . '.' . $extension;

                $destination = $uploadDir . $newName;

                if (
                    !is_dir($uploadDir)
                    || !is_writable($uploadDir)
                ) {
                    $errors[] = 'The photo upload folder is unavailable.';

                } else {

                    // Resize the photo before storing it.
                    $saved = false;
                    if (extension_loaded('gd')) {
                        $source = match ($mime) {
                            'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
                            'image/png' => @imagecreatefrompng($file['tmp_name']),
                            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file['tmp_name']) : false
                        };
                        if ($source) {
                            $scale = min(1, 1000 / max($imageInfo[0], $imageInfo[1]));
                            $width = max(1, (int) round($imageInfo[0] * $scale));
                            $height = max(1, (int) round($imageInfo[1] * $scale));
                            $photo = imagecreatetruecolor($width, $height);
                            imagefill($photo, 0, 0, imagecolorallocate($photo, 255, 255, 255));
                            imagecopyresampled($photo, $source, 0, 0, 0, 0, $width, $height, $imageInfo[0], $imageInfo[1]);
                            $saved = imagejpeg($photo, $destination, 85);
                            imagedestroy($photo);
                            imagedestroy($source);
                        }
                    }

                    // Without GD (not enabled in every PHP install) keep the checked file as it is.
                    if (!$saved && !extension_loaded('gd')) {
                        $newName = bin2hex(random_bytes(24)) . '.' . $allowedTypes[$mime];
                        $destination = $uploadDir . $newName;
                        $saved = move_uploaded_file($file['tmp_name'], $destination);
                    }

                    if (!$saved) {

                        $errors[] = 'Unable to save your profile photo.';

                    } else {

                        try {

                            $stmt = $pdo->prepare(
                                'UPDATE users
                                 SET photo = ?
                                 WHERE id = ?'
                            );

                            $stmt->execute([
                                $newName,
                                $userId
                            ]);

                        } catch (Throwable $exception) {

                            @unlink($destination);

                            error_log($exception->getMessage());

                            $errors[] = 'Unable to update your profile photo.';
                        }

                        if (!$errors) {

                            // Remove an older photo generated by this upload handler.
                            $oldPhoto = $user['photo'] ?? '';

                            if (
                                is_string($oldPhoto)
                                && preg_match(
                                    '/^[a-f0-9]{48}\.(?:jpg|png|webp)$/D',
                                    $oldPhoto
                                )
                            ) {
                                @unlink($uploadDir . $oldPhoto);
                            }

                            flash('success', 'Profile photo updated successfully.');

                            redirect('profile/view.php');
                        }
                    }
                }
            }
        }
    }

    // ======================================
    // CHANGE PASSWORD
    // ======================================

    elseif ($action === 'change_password') {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            !is_string($currentPassword)
            || !is_string($newPassword)
            || !is_string($confirmPassword)
        ) {
            abort_403('Invalid password submission.');
        }

        $stmt = $pdo->prepare(
            'SELECT password_hash FROM users WHERE id = ?'
        );

        $stmt->execute([$userId]);

        $passwordHash = $stmt->fetchColumn();

        if (
            !$passwordHash
            || !password_verify($currentPassword, $passwordHash)
        ) {
            $errors[] = 'Your current password is incorrect.';
        }

        if (
            strlen($newPassword) < 8
            || strlen($newPassword) > 72
            || str_contains($newPassword, "\0")
        ) {
            $errors[] = 'Use a password between 8 and 72 bytes.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'The new passwords do not match.';
        }

        if ($currentPassword === $newPassword) {
            $errors[] = 'Your new password must be different.';
        }

        if (!$errors) {

            try {

                $newHash = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    'UPDATE users
                     SET password_hash = ?
                     WHERE id = ? AND password_hash = ?'
                );

                $stmt->execute([
                    $newHash,
                    $userId,
                    $passwordHash
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new RuntimeException(
                        'Password changed concurrently.'
                    );
                }

                session_regenerate_id(true);

                unset($_SESSION['csrf_token']);

                flash('success', 'Your password has been changed successfully.');

                redirect('profile/view.php');

            } catch (Throwable $exception) {

                error_log($exception->getMessage());

                $errors[] = 'Unable to change your password. Please try again.';
            }
        }

    } else {

        abort_403('Invalid profile action.');
    }
}

$page_title = 'Edit Profile';
$page_css = 'profile.css';

require __DIR__ . '/../includes/header.php';

?>

<div class="profile-page">

    <div class="profile-heading">

        <div>

            <span class="profile-eyebrow">
                YOUR BRIDGEUP ACCOUNT
            </span>

            <h1>Edit Profile</h1>

            <p>
                Update your information, skills
                and account preferences.
            </p>

        </div>

        <a class="profile-btn profile-btn-outline"
           href="<?= e(base_url('profile/view.php')) ?>">
            Back to profile
        </a>

    </div>

    <?php if ($errors): ?>

        <div class="profile-errors" role="alert">

            <strong>Please correct the following:</strong>

            <?php foreach ($errors as $error): ?>

                <p><?= e($error) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <div class="profile-edit-layout">

        <!-- Settings navigation -->

        <aside class="profile-card profile-edit-nav">

            <img
                class="profile-edit-avatar"
                src="<?= e(photo_url($user)) ?>"
                alt="Current profile photo"
            >

            <h2><?= e($user['name']) ?></h2>

            <p class="profile-muted">

                <?= $isStudent
                    ? 'Student Volunteer'
                    : 'NGO Partner' ?>

            </p>

            <a href="#personal">Personal information</a>

            <?php if ($isStudent): ?>

                <a href="#skills">My skills</a>

            <?php endif; ?>

            <a href="#photo">Profile photo</a>

            <a href="#password">Change password</a>

        </aside>

        <div class="profile-form">

            <!-- Personal information -->

            <form method="POST">

                <?= csrf_field() ?>

                <input type="hidden"
                       name="action"
                       value="update_profile">

                <section class="profile-card" id="personal">

                    <h2>Personal information</h2>

                    <p class="profile-muted">
                        Keep your account information up to date.
                    </p>

                    <div class="profile-form-grid">

                        <div class="profile-field">

                            <label for="name">Full name *</label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                maxlength="120"
                                value="<?= e($user['name']) ?>"
                                required
                            >

                        </div>

                        <div class="profile-field">

                            <label for="email">Email address *</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                maxlength="190"
                                value="<?= e($user['email']) ?>"
                                required
                            >

                        </div>

                    </div>

                    <div class="profile-field">

                        <label for="email_password">
                            Confirm current password
                        </label>

                        <input
                            type="password"
                            id="email_password"
                            name="email_password"
                            autocomplete="current-password"
                        >

                        <small>
                            Only required when changing your email address.
                        </small>

                    </div>

                    <?php if ($isStudent): ?>

                        <div class="profile-field">

                            <label for="university">
                                University
                            </label>

                            <input
                                type="text"
                                id="university"
                                name="university"
                                maxlength="160"
                                placeholder="e.g. Ashesi University"
                                value="<?= e($profile['university'] ?? '') ?>"
                            >

                        </div>

                        <div class="profile-field">

                            <label for="bio">About me</label>

                            <textarea
                                id="bio"
                                name="bio"
                                maxlength="2000"
                                placeholder="Tell NGOs about yourself, your interests and experience."
                            ><?= e($profile['bio'] ?? '') ?></textarea>

                            <small>
                                Maximum 2000 characters.
                            </small>

                        </div>

                    <?php else: ?>

                        <div class="profile-field">

                            <label for="org_name">
                                Organisation name *
                            </label>

                            <input
                                type="text"
                                id="org_name"
                                name="org_name"
                                maxlength="160"
                                value="<?= e($profile['org_name'] ?? '') ?>"
                                required
                            >

                        </div>

                        <div class="profile-field">

                            <label for="description">
                                Organisation description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                maxlength="2000"
                                placeholder="Tell students about your organisation and its mission."
                            ><?= e($profile['description'] ?? '') ?></textarea>

                        </div>

                        <div class="profile-form-grid">

                            <div class="profile-field">

                                <label for="website">Website</label>

                                <input
                                    type="url"
                                    id="website"
                                    name="website"
                                    maxlength="255"
                                    placeholder="https://example.org"
                                    value="<?= e($profile['website'] ?? '') ?>"
                                >

                            </div>

                            <div class="profile-field">

                                <label for="location">Location</label>

                                <input
                                    type="text"
                                    id="location"
                                    name="location"
                                    maxlength="160"
                                    placeholder="e.g. Accra, Ghana"
                                    value="<?= e($profile['location'] ?? '') ?>"
                                >

                            </div>

                        </div>

                    <?php endif; ?>

                    <?php if ($isStudent): ?>

                        <div id="skills" class="profile-section">

                            <h2>My skills</h2>

                            <p class="profile-muted">
                                Select the skills you can contribute
                                to volunteer tasks.
                            </p>

                            <div class="profile-checkbox-grid">

                                <?php foreach ($allSkills as $skill): ?>

                                    <label class="profile-checkbox">

                                        <input
                                            type="checkbox"
                                            name="skills[]"
                                            value="<?= (int) $skill['id'] ?>"
                                            <?= in_array(
                                                (int) $skill['id'],
                                                $selectedSkills,
                                                true
                                            ) ? 'checked' : '' ?>
                                        >

                                        <span><?= e($skill['name']) ?></span>

                                    </label>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php endif; ?>

                    <div class="profile-actions">

                        <a class="profile-btn profile-btn-outline"
                           href="<?= e(base_url('profile/view.php')) ?>">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                        >
                            Save changes
                        </button>

                    </div>

                </section>

            </form>

            <!-- Profile photo -->

            <section class="profile-card" id="photo">

                <h2>Profile photo</h2>

                <p class="profile-muted">
                    Upload a clear photo for your BridgeUp account.
                </p>

                <form method="POST"
                      enctype="multipart/form-data">

                    <?= csrf_field() ?>

                    <input
                        type="hidden"
                        name="action"
                        value="upload_photo"
                    >

                    <div class="profile-photo-upload">

                        <img
                            class="profile-upload-preview"
                            src="<?= e(photo_url($user)) ?>"
                            alt="Current profile photo"
                        >

                        <div class="profile-field">

                            <label for="photo_file">
                                Choose an image
                            </label>

                            <input
                                type="file"
                                id="photo_file"
                                name="photo"
                                accept="image/jpeg,image/png,image/webp"
                                required
                            >

                            <small>
                                JPG, PNG or WEBP. Maximum 10 MB.
                            </small>

                        </div>

                    </div>

                    <div class="profile-actions">

                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                        >
                            Upload photo
                        </button>

                    </div>

                </form>

            </section>

            <!-- Change password -->

            <section class="profile-card" id="password">

                <h2>Change password</h2>

                <p class="profile-muted">
                    Protect your account with a strong password.
                </p>

                <form method="POST">

                    <?= csrf_field() ?>

                    <input
                        type="hidden"
                        name="action"
                        value="change_password"
                    >

                    <div class="profile-field">

                        <label for="current_password">
                            Current password *
                        </label>

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <div class="profile-form-grid">

                        <div class="profile-field">

                            <label for="new_password">
                                New password *
                            </label>

                            <input
                                type="password"
                                id="new_password"
                                name="new_password"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="72"
                                required
                            >

                            <small>
                                Use at least 8 characters.
                            </small>

                        </div>

                        <div class="profile-field">

                            <label for="confirm_password">
                                Confirm new password *
                            </label>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="72"
                                required
                            >

                        </div>

                    </div>

                    <div class="profile-actions">

                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                        >
                            Change password
                        </button>

                    </div>

                </form>

            </section>

        </div>

    </div>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

