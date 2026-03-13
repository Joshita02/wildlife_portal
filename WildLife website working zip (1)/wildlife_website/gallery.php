<?php
require_once 'config/db.php';
$pageTitle       = 'Wildlife Gallery — WildGuard';
$pageDescription = 'Browse our wildlife photo gallery featuring India\'s incredible animals. Search and filter by species.';
include 'includes/header.php';

$pdo      = getDB();
$gallery  = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
$categories = array_unique(array_column($gallery, 'category'));
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Gallery</span>
  </div>
  <h1>📸 Wildlife Gallery</h1>
  <p>A stunning visual journey through India's diverse wildlife. Search for your favourite species below.</p>
</div>

<section class="section">
  <div class="container">

    <!-- Search -->
    <div class="search-wrap reveal">
      <span class="search-icon">🔍</span>
      <input type="text" id="gallerySearch" placeholder="Search animals…" autocomplete="off">
    </div>

    <!-- Category filters -->
    <div style="display:flex;justify-content:center;gap:.7rem;flex-wrap:wrap;margin-bottom:2rem;" class="reveal">
      <button class="btn btn-primary btn-sm" data-filter-btn="all">All</button>
      <?php foreach ($categories as $cat): ?>
        <?php if ($cat): ?>
        <button class="btn btn-outline btn-sm" data-filter-btn="<?= h($cat) ?>"><?= h($cat) ?></button>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?php if (empty($gallery)): ?>
      <div class="alert alert-info" style="text-align:center;max-width:480px;margin:3rem auto;">
        📷 No gallery images yet. Check back soon or <a href="/wildlife_website/admin/gallery_manage.php">add images via admin panel</a>.
      </div>
    <?php else: ?>
    <div class="gallery-grid stagger-children" id="galleryContainer">
      <?php foreach ($gallery as $item): ?>
      <div class="gallery-item reveal"
           data-name="<?= h(strtolower($item['animal_name'])) ?>"
           data-category="<?= h($item['category'] ?? '') ?>">
        <img src="/wildlife_website/<?= h($item['image_path']) ?>"
             alt="<?= h($item['animal_name']) ?>"
             onerror="this.src='/wildlife_website/images/placeholder.jpg'"
             loading="lazy">
        <div class="gallery-overlay">
          <h3><?= h($item['animal_name']) ?></h3>
          <p><?= h(mb_substr($item['description'] ?? '', 0, 100)) ?></p>
          <?php if ($item['category']): ?>
          <span class="badge badge-green" style="margin-top:.4rem;"><?= h($item['category']) ?></span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- No results message -->
    <div id="noResults" style="display:none;text-align:center;padding:3rem;color:var(--text-muted);">
      🔍 No animals found matching your search. Try a different name.
    </div>

    <script>
    // Enhance gallery search to show "no results"
    (function(){
      const input = document.getElementById('gallerySearch');
      if(!input) return;
      input.addEventListener('input', function(){
        const q = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.gallery-item');
        let visible = 0;
        items.forEach(item => {
          const match = !q || item.dataset.name.includes(q) || (item.dataset.category||'').toLowerCase().includes(q);
          item.style.display = match ? '' : 'none';
          if(match) visible++;
        });
        document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
      });
    })();
    </script>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
