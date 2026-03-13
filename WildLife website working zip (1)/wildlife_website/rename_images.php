<?php
// rename_images.php — One-time image rename script
// Visit: http://localhost/wildlife_website/rename_images.php
// DELETE this file after running it.

$dir = __DIR__ . '/images/';

// Map: glob pattern => new filename
$renames = [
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

foreach ($renames as $pattern => $newName) {
    $matches = glob($dir . $pattern);
    if (!empty($matches)) {
        $src  = $matches[0];
        $dest = $dir . $newName;
        if (file_exists($dest)) {
            $results[] = ['skip', $newName, 'Already exists — skipped ⏭️'];
        } elseif (rename($src, $dest)) {
            $results[] = ['ok', basename($src) . ' → ' . $newName, 'Renamed ✅'];
        } else {
            $results[] = ['err', basename($src), 'Rename failed ❌'];
        }
    } else {
        $results[] = ['err', $pattern, 'No file matched ❌'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Image Rename — WildGuard</title>
  <style>
    body { font-family:'Segoe UI',sans-serif; background:#0f1f0f; color:#d4e8d4; padding:2rem; }
    h2   { color:#7aab8a; margin-bottom:1.2rem; }
    table{ border-collapse:collapse; width:100%; max-width:680px; }
    th,td{ text-align:left; padding:.55rem 1rem; border-bottom:1px solid rgba(255,255,255,.08); font-size:.88rem; }
    th   { color:#7aab8a; font-weight:600; }
    .ok  { color:#2ecc71; } .err { color:#e74c3c; } .skip { color:#f0a500; }
    .warn{ margin-top:1.6rem; padding:.9rem 1.2rem; background:rgba(240,165,0,.1);
           border:1px solid rgba(240,165,0,.35); border-radius:8px; color:#f0a500; font-size:.85rem; }
  </style>
</head>
<body>
  <h2>🌿 Image Rename Utility</h2>
  <table>
    <thead><tr><th>Operation</th><th>Result</th></tr></thead>
    <tbody>
    <?php foreach ($results as [$cls, $label, $msg]): ?>
      <tr>
        <td><code><?= htmlspecialchars($label) ?></code></td>
        <td class="<?= $cls ?>"><?= $msg ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="warn">
    ⚠️ Delete <code>rename_images.php</code> from your project after this is done.
  </div>
</body>
</html>
