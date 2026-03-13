<?php
require_once 'config/db.php';
startSession();
$pageTitle       = 'Track Wildlife Report — WildGuard';
$pageDescription = 'Track the status of your wildlife incident report using your Report ID.';
include 'includes/header.php';

$pdo    = getDB();
$report = null;
$error  = null;
$searchId = '';

if (!empty($_GET['id'])) {
    $searchId = strtoupper(trim($_GET['id']));
} elseif (isset($_POST['report_id'])) {
    $searchId = strtoupper(trim($_POST['report_id']));
}

if ($searchId) {
    // Validate format before hitting the DB — prevents ID enumeration brute-force
    if (!preg_match('/^WRP\d{8}$/', $searchId)) {
        $error    = 'Invalid Report ID format. Expected format: <strong>WRP20261234</strong>';
        $searchId = ''; // don\'t query with invalid format
    } else {
        $stmt = $pdo->prepare("SELECT * FROM wildlife_reports WHERE report_id = ?");
        $stmt->execute([$searchId]);
        $report = $stmt->fetch();
        if (!$report) {
            $error = "No report found with ID <strong>" . h($searchId) . "</strong>. Please check the ID and try again.";
        }
    }
}
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Track Report</span>
  </div>
  <h1>🔍 Track Your Report</h1>
  <p>Enter your Report ID to check the latest status of your submission.</p>
</div>

<section class="section">
  <div class="container">
    <div style="max-width:520px;margin:0 auto;">

      <!-- Search form -->
      <div class="report-form-wrap reveal" style="margin-bottom:2rem;">
        <h3 style="font-weight:700;margin-bottom:1.2rem;font-size:1.05rem;">Enter Report ID</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label for="report_id">Report ID (e.g. WRP2045)</label>
            <input type="text"
                   class="form-control"
                   id="report_id"
                   name="report_id"
                   value="<?= h($searchId) ?>"
                   placeholder="e.g. WRP1234"
                   style="text-transform:uppercase;font-size:1.1rem;letter-spacing:.06em;"
                   required>
          </div>
          <button type="submit" class="btn btn-primary btn-full">🔍 Search Report</button>
        </form>
      </div>

      <!-- Error -->
      <?php if ($error): ?>
        <div class="alert alert-error" data-auto-dismiss><?= $error ?></div>
      <?php endif; ?>

      <!-- Result -->
      <?php if ($report): ?>
      <div class="track-result reveal fade-up">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem;padding-bottom:1rem;border-bottom:1px solid rgba(255,255,255,0.08);">
          <h3 style="font-size:1.05rem;font-weight:700;">Report Details</h3>
          <span class="badge badge-<?= h($report['status']) ?>"><?= h(ucfirst($report['status'])) ?></span>
        </div>

        <div class="track-row">
          <span class="track-label">📋 Report ID</span>
          <span class="track-val" style="font-family:monospace;font-weight:700;font-size:1rem;color:var(--accent);"><?= h($report['report_id']) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">⚠️ Issue Type</span>
          <span class="track-val"><?= h(ucwords(str_replace('_',' ',$report['issue_type']))) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">📍 Location</span>
          <span class="track-val"><?= h($report['location']) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">🔥 Priority</span>
          <span class="track-val"><span class="badge badge-<?= h($report['priority']) ?>"><?= h(ucfirst($report['priority'])) ?></span></span>
        </div>
        <div class="track-row">
          <span class="track-label">📝 Description</span>
          <span class="track-val" style="max-width:280px;"><?= h($report['description']) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">📅 Submitted</span>
          <span class="track-val"><?= date('d M Y, h:i A', strtotime($report['created_at'])) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">🔄 Last Updated</span>
          <span class="track-val"><?= date('d M Y, h:i A', strtotime($report['updated_at'])) ?></span>
        </div>
        <?php if ($report['image_path']): ?>
        <div class="track-row" style="flex-direction:column;align-items:flex-start;gap:.5rem;">
          <span class="track-label">📷 Evidence Photo</span>
          <img src="/wildlife_website/<?= h($report['image_path']) ?>"
               alt="Evidence"
               style="max-width:100%;border-radius:var(--radius-md);margin-top:.5rem;">
        </div>
        <?php endif; ?>

        <!-- Status timeline -->
        <div style="margin-top:1.5rem;padding-top:1.2rem;border-top:1px solid rgba(255,255,255,0.08);">
          <h4 style="font-size:.88rem;color:var(--text-muted);margin-bottom:1rem;">Status Timeline</h4>
          <?php
          $statuses = ['pending','investigating','resolved'];
          $labels   = ['Pending','Investigating','Resolved']; // defined once, outside loop
          $current  = array_search($report['status'], $statuses);
          if ($current === false) $current = 0;
          ?>
          <div style="display:flex;gap:0;position:relative;">
            <?php foreach ($statuses as $i => $s): ?>
            <?php
            $done    = $i <= $current;
            $active  = $i === $current;
            $color   = $done ? 'var(--primary-light)' : 'rgba(255,255,255,0.15)';
            $labels  = ['Pending','Investigating','Resolved'];
            ?>
            <div style="flex:1;text-align:center;position:relative;">
              <?php if ($i < count($statuses)-1): ?>
              <div style="position:absolute;top:12px;left:50%;right:-50%;height:2px;background:<?= $done && $i < $current ? 'var(--primary-light)' : 'rgba(255,255,255,0.1)' ?>;z-index:0;"></div>
              <?php endif; ?>
              <div style="width:26px;height:26px;border-radius:50%;background:<?= $color ?>;margin:0 auto .5rem;display:flex;align-items:center;justify-content:center;position:relative;z-index:1;font-size:.8rem;">
                <?= $done ? ($active ? '●' : '✓') : '' ?>
              </div>
              <div style="font-size:.72rem;color:<?= $active ? 'var(--text-main)' : 'var(--text-muted)' ?>;font-weight:<?= $active ? '700' : '400' ?>;"><?= $labels[$i] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
