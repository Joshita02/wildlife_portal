<?php
// login.php — Admin Login
require_once 'config/db.php';
startSession();

// If already logged in, redirect to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: /wildlife_website/admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';    // intentionally no trim() — spaces are valid in passwords

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $valid = false;
        if ($user && $password === $user['password']) {
            $valid = true;
        }

        if ($valid) {
              session_regenerate_id(true);

              $_SESSION['admin_logged_in'] = true;
              $_SESSION['admin_id']        = $user['id'];
              $_SESSION['admin_username']  = $user['username'];

      header('Location: /wildlife_website/admin/dashboard.php');
      exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — WildGuard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/wildlife_website/css/style.css">
  <link rel="stylesheet" href="/wildlife_website/css/admin.css">
</head>
<body class="admin-body">

<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-icon">🌿</div>
      <h2>WildGuard Admin</h2>
      <p>Wildlife Awareness & Protection Portal</p>
    </div>

    <?php if ($error): ?>
    <div class="adm-alert adm-alert-error">❌ <?= h($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="adm-form-group">
        <label for="username">Username</label>
        <input type="text"
               id="username"
               name="username"
               value="<?= h($_POST['username'] ?? '') ?>"
               placeholder="Enter admin username"
               autocomplete="username"
               required>
      </div>
      <div class="adm-form-group">
        <label for="password">Password</label>
        <input type="password"
               id="password"
               name="password"
               placeholder="Enter password"
               autocomplete="current-password"
               required>
      </div>

      <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;padding:.8rem;font-size:.95rem;border-radius:8px;margin-top:.5rem;">
        🔐 Sign In to Admin Panel
      </button>
    </form>

    <div style="text-align:center;margin-top:1.5rem;padding-top:1.2rem;border-top:1px solid rgba(255,255,255,0.08);">
      <a href="/wildlife_website/index.php" style="color:var(--adm-muted);font-size:.82rem;text-decoration:none;">← Back to Public Site</a>
    </div>
  </div>
</div>

<script src="/wildlife_website/js/main.js"></script>
</body>
</html>
