<?php
// setup_admin.php — Run ONCE to set correct admin password hash
// Visit: http://localhost/wildlife_website/setup_admin.php
// DELETE this file after running!

require_once 'config/db.php';

$password = 'admin123';

$pdo = getDB();
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->execute([$password]);

echo "<div style='font-family:sans-serif;padding:2rem;max-width:500px;'>";
echo "<h2>✅ Admin password updated!</h2>";
echo "<p>Username: <strong>admin</strong></p>";
echo "<p>Password: <strong>admin123</strong></p>";
echo "<p>Hash: <code style='font-size:.8rem;'>" . htmlspecialchars($hash) . "</code></p>";
echo "<br><p><strong>⚠️ IMPORTANT: Delete this file immediately after running it!</strong></p>";
echo "<a href='/wildlife_website/login.php' style='color:#1a6b44;'>→ Go to Admin Login</a>";
echo "</div>";
