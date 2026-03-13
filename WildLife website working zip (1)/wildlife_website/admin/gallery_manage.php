<?php
// admin/gallery_manage.php — Gallery management
$pageTitle  = 'Gallery Manager';
$activePage = 'gallery';
require_once '../config/db.php';
requireAdmin();
include 'includes/admin_header.php';

$pdo = getDB();
$msg = $err = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $g = $pdo->prepare("SELECT image_path FROM gallery WHERE id=?");
    $g->execute([(int)$_GET['delete']]);
    $imgPath = $g->fetchColumn();
    if ($imgPath) {
        $fullPath = dirname(__DIR__) . '/' . $imgPath;
        if (file_exists($fullPath)) @unlink($fullPath);
    }
    $d = $pdo->prepare("DELETE FROM gallery WHERE id=?");
    $d->execute([(int)$_GET['delete']]);
    $msg = 'Gallery image deleted.';
}

// Handle add new image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_image'])) {
    $animalName  = trim($_POST['animal_name']  ?? '');
    $description = trim($_POST['description']  ?? '');
    $category    = trim($_POST['category']     ?? '');
    $imagePath   = null;

    if (empty($animalName)) {
        $err = 'Animal name is required.';
    } elseif (empty($_FILES['image']['name'])) {
        $err = 'Please select an image to upload.';
    } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $err = 'Upload error (code ' . $_FILES['image']['error'] . '). Please try again.';
    } else {
        $allowed  = [
            'jpg'  => 'image/jpeg',   // 'image/jpg' is non-standard
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
        ];
        $ext      = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $mime     = mime_content_type($_FILES['image']['tmp_name']);
        $maxSize  = 5 * 1024 * 1024;

        if (!array_key_exists($ext, $allowed)) {
            $err = 'Invalid image type. Use JPG or PNG.';
        } elseif (!in_array($mime, $allowed)) {
            $err = 'Invalid file MIME type detected.';
        } elseif ($_FILES['image']['size'] > $maxSize) {
            $err = 'Image exceeds 5MB limit.';
        } else {
            $uploadDir = dirname(__DIR__) . '/images/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $fileName  = uniqid('gal_', true) . '.' . $ext;
            $destPath  = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
                $imagePath = 'images/' . $fileName;
                $ins = $pdo->prepare("INSERT INTO gallery (animal_name, image_path, description, category, added_by) VALUES (?,?,?,?,?)");
                $ins->execute([$animalName, $imagePath, $description, $category, $_SESSION['admin_id']]);
                $msg = 'Gallery image added successfully!';
            } else {
                $err = 'Failed to save image. Check uploads folder permissions.';
            }
        }
    }
}

$images = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
?>

<?php if ($msg): ?>
<div class="adm-alert adm-alert-success" style="margin-bottom:1rem;">✅ <?= h($msg) ?></div>
<?php endif; ?>
<?php if ($err): ?>
<div class="adm-alert adm-alert-error" style="margin-bottom:1rem;">❌ <?= h($err) ?></div>
<?php endif; ?>

<div class="adm-content-header">
  <h2>Gallery Manager</h2>
  <p><?= count($images) ?> image(s) in gallery.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start;">
  <!-- Add Image Form -->
  <div class="adm-table-wrap" style="padding:1.4rem;">
    <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.2rem;">➕ Add New Image</h3>
    <form method="POST" enctype="multipart/form-data">
      <div class="adm-form-group">
        <label>Animal Name *</label>
        <input type="text" name="animal_name" placeholder="e.g. Bengal Tiger" required>
      </div>
      <div class="adm-form-group">
        <label>Category</label>
        <select name="category">
          <option value="">Select category</option>
          <option value="Mammals">Mammals</option>
          <option value="Birds">Birds</option>
          <option value="Reptiles">Reptiles</option>
          <option value="Amphibians">Amphibians</option>
          <option value="Fish">Fish</option>
          <option value="Insects">Insects</option>
        </select>
      </div>
      <div class="adm-form-group">
        <label>Description</label>
        <textarea name="description" placeholder="Short description of the animal…"></textarea>
      </div>
      <div class="adm-form-group">
        <label>Image *</label>
        <input type="file" name="image" accept="image/jpg,image/jpeg,image/png" required
               style="background:rgba(255,255,255,0.06);border:1px dashed rgba(255,255,255,0.15);border-radius:8px;padding:.7rem;width:100%;">
        <p style="font-size:.72rem;color:var(--adm-muted);margin-top:.3rem;">JPG, PNG • Max 5MB</p>
      </div>
      <button type="submit" name="add_image" class="adm-btn adm-btn-primary" style="width:100%;">📤 Upload & Add</button>
    </form>
  </div>

  <!-- Gallery Grid -->
  <div>
    <?php if (empty($images)): ?>
    <div class="adm-table-wrap" style="padding:3rem;text-align:center;color:var(--adm-muted);">
      📷 No gallery images yet. Add your first one!
    </div>
    <?php else: ?>
    <div class="gallery-manage-grid">
      <?php foreach ($images as $img): ?>
      <div class="gallery-manage-item">
        <img src="/wildlife_website/<?= h($img['image_path']) ?>"
             alt="<?= h($img['animal_name']) ?>"
             onerror="this.src='/wildlife_website/images/placeholder.jpg'">
        <div class="gallery-manage-info">
          <h4><?= h($img['animal_name']) ?></h4>
          <?php if ($img['category']): ?>
          <span class="badge badge-green" style="font-size:.65rem;margin-bottom:.4rem;"><?= h($img['category']) ?></span>
          <?php endif; ?>
          <p><?= h(mb_substr($img['description'] ?? '', 0, 70)) ?></p>
          <div class="gallery-manage-actions">
            <a href="gallery_manage.php?delete=<?= $img['id'] ?>"
               class="adm-btn adm-btn-danger adm-btn-sm"
               onclick="return confirm('Delete this image?')">🗑️ Delete</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
