<?php
// ============================================================
// copy_images.php — One-time image setup script
// Visit: http://localhost/wildlife_website/copy_images.php
// DELETE this file after running it.
// ============================================================

$srcDir = 'C:/Users/manib/.gemini/antigravity/brain/e0921881-0086-4229-ae87-db527708a158/';
$dstDir = __DIR__ . '/images/';

if (!is_dir($dstDir)) {
    mkdir($dstDir, 0755, true);
}

// Map: source glob pattern => destination filename
$images = [
    'tiger_*.png'       => 'tiger.jpg',
    'elephant_*.png'    => 'elephant.jpg',
    'leopard_*.png'     => 'leopard.jpg',
    'peacock_*.png'     => 'peacock.jpg',
    'blackbuck_*.png'   => 'blackbuck.jpg',
    'rhino_*.png'       => 'rhino.jpg',
    'hornbill_*.png'    => 'hornbill.jpg',
    'gharial_*.png'     => 'gharial.jpg',
    'hero_bg_*.png'     => 'hero_bg.jpg',
    'placeholder_*.png' => 'placeholder.jpg',
];

$results = [];

foreach ($images as $pattern => $destName) {
    $matches = glob($srcDir . $pattern);
    if (!empty($matches)) {
        $src  = $matches[0]; // take first match
        $dest = $dstDir . $destName;
        if (copy($src, $dest)) {
            $results[] = ['ok', $destName, 'Copied ✅'];
        } else {
            $results[] = ['err', $destName, 'Copy failed — check permissions ❌'];
        }
    } else {
        $results[] = ['err', $pattern, 'Source file not found ❌'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Image Setup — WildGuard</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #0f1f0f; color: #d4e8d4; padding: 2rem; }
    h2 { color: #7aab8a; margin-bottom: 1.5rem; }
    table { border-collapse: collapse; width: 100%; max-width: 600px; }
    th, td { text-align: left; padding: .6rem 1rem; border-bottom: 1px solid rgba(255,255,255,.1); font-size: .9rem; }
    th { color: #7aab8a; font-weight: 600; }
    .ok  { color: #2ecc71; }
    .err { color: #e74c3c; }
    .warning { margin-top: 2rem; padding: 1rem; background: rgba(240,165,0,.1);
               border: 1px solid rgba(240,165,0,.4); border-radius: 8px; color: #f0a500; font-size: .88rem; }
  </style>
</head>
<body>
  <h2>🌿 Wildlife Image Setup</h2>
  <table>
    <thead><tr><th>File</th><th>Result</th></tr></thead>
    <tbody>
    <?php foreach ($results as [$status, $name, $msg]): ?>
      <tr>
        <td><code><?= htmlspecialchars($name) ?></code></td>
        <td class="<?= $status ?>"><?= $msg ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <div class="warning">
    ⚠️ <strong>Security:</strong> Delete <code>copy_images.php</code> from your project folder after this setup is complete.
  </div>
</body>
</html>
