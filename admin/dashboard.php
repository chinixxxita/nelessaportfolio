<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/_header.php';
$counts = [];
foreach (['skills','projects','experience'] as $table) {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$profile = $pdo->query("SELECT * FROM personal_info ORDER BY id ASC LIMIT 1")->fetch();
$personalCount = $profile ? 1 : 0;
?>
<div class="admin-top"><div><p class="eyebrow">YOUR PORTFOLIO CONTROL CENTER</p><h1>Dashboard</h1><p>Welcome, <?= e($_SESSION['admin_username']) ?>. Manage your content here.</p></div><a class="pill" href="../index.php" target="_blank">View live site ↗</a></div>
<?php show_flash(); ?>
<section class="profile-card panel">
    <div class="profile-avatar">
        <?php if (!empty($profile['profile_picture'])): ?>
            <img src="../<?= e($profile['profile_picture']) ?>" alt="Profile picture">
        <?php else: ?>
            <span><?= e(strtoupper(substr($profile['full_name'] ?? 'NM', 0, 1))) ?></span>
        <?php endif; ?>
    </div>
    <div class="profile-details">
        <p class="eyebrow">NM PROFILE</p>
        <h2><?= e($profile['full_name'] ?? 'Your name') ?></h2>
        <p class="profile-title"><?= e($profile['title'] ?? 'Add your professional title') ?></p>
        <p><?= e($profile['short_bio'] ?? 'Add a short introduction in Personal Info.') ?></p>
        <div class="profile-meta">
            <?php if (!empty($profile['email'])): ?><span>✉ <?= e($profile['email']) ?></span><?php endif; ?>
            <?php if (!empty($profile['phone'])): ?><span>☎ <?= e($profile['phone']) ?></span><?php endif; ?>
            <?php if (!empty($profile['location'])): ?><span>⌖ <?= e($profile['location']) ?></span><?php endif; ?>
        </div>
        <a class="profile-edit" href="manage_personal_info.php">Edit NM Profile →</a>
    </div>
</section>
<div class="welcome"><p class="eyebrow">A FRESH SPACE TO CREATE</p><h2>Your story, beautifully organized.</h2><p>Update your portfolio details and your public website will reflect the changes.</p></div>
<div class="stats"><div class="stat"><small>PERSONAL PROFILE</small><strong><?= $personalCount ?></strong></div><div class="stat"><small>SKILLS</small><strong><?= $counts['skills'] ?></strong></div><div class="stat"><small>PROJECTS</small><strong><?= $counts['projects'] ?></strong></div><div class="stat"><small>EXPERIENCE</small><strong><?= $counts['experience'] ?></strong></div></div>
<div class="panel"><h2>Manage your sections</h2><div class="quick-links"><a href="manage_personal_info.php">♡ &nbsp; Edit Personal Info →</a><a href="manage_skills.php">✳ &nbsp; Manage Skills →</a><a href="manage_projects.php">▧ &nbsp; Manage Projects →</a><a href="manage_experience.php">◷ &nbsp; Manage Experience →</a></div></div>
<?php require __DIR__ . '/_footer.php'; ?>
