<?php
// update_gallery.php — One-time gallery DB image path fixer
// Visit: http://localhost/wildlife_website/update_gallery.php
// DELETE this file after running.

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';
$pdo = getDB();

// ── Step 1: Update existing rows with correct image paths ──────────────────
$updates = [
    'Bengal Tiger'      => 'images/tiger_1773248948516.png',
    'Asian Elephant'    => 'images/elephant_1773248966283.png',
    'Indian Leopard'    => 'images/leopard_1773248983449.png',
    'Peacock'           => 'images/peacock_1773249004822.png',
    'Indian Peacock'    => 'images/peacock_1773249004822.png',
    'Blackbuck'         => 'images/blackbuck_1773249037040.png',
    'Indian Rhinoceros' => 'images/rhino_1773249054593.png',
    'Great Hornbill'    => 'images/hornbill_1773249074788.png',
    'Gharial'           => 'images/gharial_1773249094891.png',
];

$results = [];
foreach ($updates as $name => $path) {
    $stmt = $pdo->prepare("UPDATE gallery SET image_path = ? WHERE animal_name = ?");
    $stmt->execute([$path, $name]);
    if ($stmt->rowCount() > 0) {
        $results[] = ['ok',   "Updated: $name", '✅ Updated'];
    } else {
        $results[] = ['skip', "Not found: $name", '⏭️ Not in DB yet — will insert below'];
    }
}

// ── Step 2: Insert any missing entries ─────────────────────────────────────
$inserts = [
    ['Indian Leopard',    'images/leopard_1773248983449.png',  'Spotted big cat found across India',                              'Mammals'],
    ['Blackbuck',         'images/blackbuck_1773249037040.png','Fast antelope with spiraling horns from Indian grasslands',       'Mammals'],
    ['Indian Rhinoceros', 'images/rhino_1773249054593.png',    'Greater one-horned rhino — a conservation success from Kaziranga','Mammals'],
    ['Great Hornbill',    'images/hornbill_1773249074788.png', 'Magnificent bird with a large yellow casque above its bill',      'Birds'],
    ['Gharial',           'images/gharial_1773249094891.png',  'Critically endangered crocodilian with a distinctive thin snout', 'Reptiles'],
];

foreach ($inserts as [$name, $path, $desc, $cat]) {
    // Only insert if not already present
    $check = $pdo->prepare("SELECT id FROM gallery WHERE animal_name = ?");
    $check->execute([$name]);
    if (!$check->fetch()) {
        $ins = $pdo->prepare(
            "INSERT INTO gallery (animal_name, image_path, description, category) VALUES (?, ?, ?, ?)"
        );
        $ins->execute([$name, $path, $desc, $cat]);
        $results[] = ['ok', "Inserted: $name", '✅ Added to gallery'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery Update — WildGuard</title>
  <style>
    body { font-family:'Segoe UI',sans-serif; background:#0f1f0f; color:#d4e8d4; padding:2rem; }
    h2   { color:#7aab8a; margin-bottom:1.2rem; }
    table{ border-collapse:collapse; width:100%; max-width:640px; }
    th,td{ text-align:left; padding:.55rem 1rem; border-bottom:1px solid rgba(255,255,255,.08); font-size:.88rem; }
    th   { color:#7aab8a; font-weight:600; }
    .ok  { color:#2ecc71; } .skip { color:#f0a500; }
    .warn{ margin-top:1.5rem; padding:.9rem 1.2rem; background:rgba(240,165,0,.1);
           border:1px solid rgba(240,165,0,.3); border-radius:8px; color:#f0a500; font-size:.85rem; }
    a    { color:#7aab8a; }
  </style>
</head>
<body>
  <h2>🐾 Gallery DB Update</h2>
  <table>
    <thead><tr><th>Action</th><th>Result</th></tr></thead>
    <tbody>
    <?php foreach ($results as [$cls, $label, $msg]): ?>
      <tr>
        <td><?= htmlspecialchars($label) ?></td>
        <td class="<?= $cls ?>"><?= $msg ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <p style="margin-top:1.5rem;font-size:.9rem;">
    ✅ Done! <a href="/wildlife_website/gallery.php">View Gallery →</a>
  </p>

  <div class="warn">
    ⚠️ Delete <code>update_gallery.php</code> from your project after this is done.
  </div>
</body>
</html>
