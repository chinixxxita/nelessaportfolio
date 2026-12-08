<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><link rel="stylesheet" href="admin_style.css"></head><body><div class="login-wrap"><form class="login-card" method="post">
<p class="side-label">PRIVATE WORKSPACE</p><h1>Welcome back.</h1><p>Sign in to manage your portfolio content.</p>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<div class="field"><label>USERNAME</label><input name="username" required autocomplete="username"></div>
<div class="field"><label>PASSWORD</label><input type="password" name="password" required autocomplete="current-password"></div>
<button class="btn" type="submit">Sign in →</button><p class="muted"><a href="../index.php">← Back to portfolio</a></p>
</form></div></body></html>
