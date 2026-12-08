<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

require_login();

// Add the profile picture field automatically for existing installations.
$columns = $pdo->query(
    "SHOW COLUMNS FROM personal_info LIKE 'profile_picture'"
)->fetch();

if (!$columns) {
    $pdo->exec(
        "ALTER TABLE personal_info ADD profile_picture VARCHAR(255) NULL AFTER phone"
    );
}

// GET CURRENT PERSONAL INFORMATION
$info = $pdo->query(
    "SELECT * FROM personal_info ORDER BY id ASC LIMIT 1"
)->fetch();

// PROCESS FORM BEFORE LOADING HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'full_name',
        'title',
        'short_bio',
        'about_me',
        'education',
        'location',
        'career_interest',
        'email',
        'phone'
    ];

    $currentPicture = $info['profile_picture'] ?? null;

    if (!empty($_FILES['profile_picture']['name'])) {
        $file = $_FILES['profile_picture'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            flash('Profile picture upload failed. Please try again.');
            header('Location: manage_personal_info.php');
            exit;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            flash('Profile picture must be 5 MB or smaller.');
            header('Location: manage_personal_info.php');
            exit;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensions[$mime])) {
            flash('Use a JPG, PNG, or WEBP image.');
            header('Location: manage_personal_info.php');
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'profile_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
            flash('Could not save the profile picture.');
            header('Location: manage_personal_info.php');
            exit;
        }

        $currentPicture = 'uploads/' . $filename;
    }

    $data = [];

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? '');
    }

    if ($info) {
        $stmt = $pdo->prepare(
            "UPDATE personal_info
             SET full_name=?, title=?, short_bio=?, about_me=?,
                 education=?, location=?, career_interest=?, email=?,
                 phone=?, profile_picture=?
             WHERE id=?"
        );

        $stmt->execute([
            ...array_values($data),
            $currentPicture,
            $info['id']
        ]);
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO personal_info
             (full_name, title, short_bio, about_me, education,
              location, career_interest, email, phone, profile_picture)
             VALUES (?,?,?,?,?,?,?,?,?,?)"
        );

        $stmt->execute([
            ...array_values($data),
            $currentPicture
        ]);
    }

    flash('Personal information updated successfully.');
    header('Location: manage_personal_info.php');
    exit;
}

// PREPARE DATA FOR DISPLAY
$info = $info ?: [];

// LOAD HTML ONLY AFTER ALL REDIRECT LOGIC
require_once __DIR__ . '/_header.php';
?>

<div class="admin-top">
    <div>
        <p class="eyebrow">PROFILE SETTINGS</p>
        <h1>Personal Info</h1>
        <p>Edit the information shown in your public portfolio.</p>
    </div>
</div>

<?php show_flash(); ?>

<form class="panel" method="post" enctype="multipart/form-data">

    <div class="profile-upload">
        <div class="current-photo">
            <img src="../assets/images/nelessa-profile.webp"
                 alt="Bundled public profile picture">
        </div>

        <div class="field">
            <label>PUBLIC PROFILE PICTURE</label>
            <small class="muted">
                This photo is bundled with the website at
                assets/images/nelessa-profile.webp, so it remains
                available after Render restarts and redeploys.
                To change it, replace that image file in your project
                and push the update to GitHub.
            </small>
        </div>
    </div>

    <div class="form-grid">

        <?php
        $inputs = [
            'full_name' => 'Full name',
            'title' => 'Professional title',
            'short_bio' => 'Short introduction',
            'about_me' => 'About me',
            'education' => 'Education',
            'location' => 'Location',
            'career_interest' => 'Career interests',
            'email' => 'Email address',
            'phone' => 'Phone number'
        ];

        foreach ($inputs as $key => $label):
        ?>

            <div class="field <?= in_array($key, ['short_bio', 'about_me']) ? 'full' : '' ?>">
                <label><?= e(strtoupper($label)) ?></label>

                <?php if (in_array($key, ['short_bio', 'about_me'])): ?>

                    <textarea name="<?= e($key) ?>"><?= e($info[$key] ?? '') ?></textarea>

                <?php else: ?>

                    <input
                        name="<?= e($key) ?>"
                        value="<?= e($info[$key] ?? '') ?>"
                        <?= $key === 'email' ? 'type="email"' : 'type="text"' ?>
                    >

                <?php endif; ?>
            </div>

        <?php endforeach; ?>

    </div>

    <button class="btn">Save changes</button>

</form>

<?php require __DIR__ . '/_footer.php'; ?>