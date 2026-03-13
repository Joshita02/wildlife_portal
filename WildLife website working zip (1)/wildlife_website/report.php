<?php
require_once 'config/db.php';
startSession();

// Always regenerate CSRF token on fresh page load (also resets after rotation)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Pull any errors/old values set by submit_report.php redirect
$formErrors = $_SESSION['report_errors'] ?? [];
$formOld    = $_SESSION['report_old']    ?? [];
$csrfError  = isset($_GET['csrf_error']);
unset($_SESSION['report_errors'], $_SESSION['report_old']);

$pageTitle       = 'Report Wildlife Issue — WildGuard';
$pageDescription = 'Report wildlife incidents including injured animals, illegal hunting, poaching, and forest destruction.';
include 'includes/header.php';
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Report Issue</span>
  </div>
  <h1>🚨 Report a Wildlife Issue</h1>
  <p>Your report reaches forest authorities immediately. Every report helps protect our wildlife.</p>
</div>

<?php if ($csrfError): ?>
<div style="max-width:720px;margin:1rem auto;padding:1rem 1.4rem;background:rgba(231,76,60,0.12);border:1px solid rgba(231,76,60,0.35);border-radius:8px;color:#e74c3c;font-size:.9rem;">
  ⚠️ Your session expired. Your form was <strong>not submitted</strong> — please fill it in again and click Submit.
</div>
<?php endif; ?>

<?php if (!empty($formErrors)): ?>
<div style="max-width:720px;margin:1rem auto;padding:1rem 1.4rem;background:rgba(231,76,60,0.12);border:1px solid rgba(231,76,60,0.35);border-radius:8px;color:#e74c3c;font-size:.9rem;">
  <strong>Please fix these errors:</strong>
  <ul style="margin:.5rem 0 0 1.2rem;">
    <?php foreach ($formErrors as $e): ?>
    <li><?= htmlspecialchars($e) ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="report-form-wrap reveal">

      <!-- Priority info -->
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.8rem;margin-bottom:2rem;">
        <div style="background:rgba(46,204,113,0.08);border:1px solid rgba(46,204,113,0.25);border-radius:var(--radius-md);padding:.9rem;text-align:center;">
          <div style="font-size:1.2rem;margin-bottom:.2rem;">🟢</div>
          <div style="font-size:.72rem;font-weight:700;color:#2ecc71;text-transform:uppercase;">Low</div>
          <div style="font-size:.7rem;color:var(--text-muted);">Animal sighting</div>
        </div>
        <div style="background:rgba(243,156,18,0.08);border:1px solid rgba(243,156,18,0.25);border-radius:var(--radius-md);padding:.9rem;text-align:center;">
          <div style="font-size:1.2rem;margin-bottom:.2rem;">🟡</div>
          <div style="font-size:.72rem;font-weight:700;color:#f39c12;text-transform:uppercase;">Medium</div>
          <div style="font-size:.7rem;color:var(--text-muted);">Habitat damage</div>
        </div>
        <div style="background:rgba(231,76,60,0.08);border:1px solid rgba(231,76,60,0.25);border-radius:var(--radius-md);padding:.9rem;text-align:center;">
          <div style="font-size:1.2rem;margin-bottom:.2rem;">🔴</div>
          <div style="font-size:.72rem;font-weight:700;color:#e74c3c;text-transform:uppercase;">High</div>
          <div style="font-size:.7rem;color:var(--text-muted);">Injured animal</div>
        </div>
        <div style="background:rgba(155,89,182,0.08);border:1px solid rgba(155,89,182,0.25);border-radius:var(--radius-md);padding:.9rem;text-align:center;">
          <div style="font-size:1.2rem;margin-bottom:.2rem;">🟣</div>
          <div style="font-size:.72rem;font-weight:700;color:#9b59b6;text-transform:uppercase;">Critical</div>
          <div style="font-size:.7rem;color:var(--text-muted);">Poaching / active</div>
        </div>
      </div>

      <form action="/wildlife_website/submit_report.php" method="POST" enctype="multipart/form-data" id="reportForm" novalidate>

        <!-- CSRF Token (protects against cross-site request forgery) -->
        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">

        <div class="form-row">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" class="form-control" id="name" name="name" required placeholder="Your full name">
          </div>
          <div class="form-group">

            <label for="email">Email Address *</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="your@email.com">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="10-digit mobile number">
          </div>
          <div class="form-group">
            <label for="location">Location (City / District) *</label>
            <input type="text" class="form-control" id="location" name="location" required placeholder="e.g. Corbett, Uttarakhand">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="issue_type">Issue Type *</label>
            <select class="form-control" id="issue_type" name="issue_type" required>
              <option value="" disabled selected>Select issue type</option>
              <option value="injured_animal">🐾 Injured Animal</option>
              <option value="illegal_hunting">🚫 Illegal Hunting</option>
              <option value="wildlife_trafficking">🚢 Wildlife Trafficking</option>
              <option value="forest_destruction">🌲 Forest Destruction</option>
              <option value="animal_sighting">👁️ Animal Sighting</option>
            </select>
          </div>
          <div class="form-group">
            <label for="priority">Priority Level *</label>
            <select class="form-control" id="priority" name="priority" required>
              <option value="" disabled selected>Select priority</option>
              <option value="low">🟢 Low</option>
              <option value="medium">🟡 Medium</option>
              <option value="high">🔴 High</option>
              <option value="critical">🟣 Critical</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="description">Description of Incident *</label>
          <textarea class="form-control" id="description" name="description" required placeholder="Describe what you witnessed. Include time, number of animals, any suspicious persons, vehicle descriptions etc." maxlength="2000"></textarea>
          <div style="text-align:right;font-size:.75rem;color:var(--text-muted);margin-top:.3rem;" id="charCount">0 / 2000</div>
        </div>

        <div class="form-group">
          <label>Photo Evidence (Optional)</label>
          <div class="file-upload-wrap" id="uploadZone">
            <input type="file" id="imageUpload" name="image" accept="image/jpg,image/jpeg,image/png">
            <div class="upload-icon">📷</div>
            <p>Click to upload photo evidence</p>
            <p style="font-size:.75rem;margin-top:.3rem;">Allowed: JPG, JPEG, PNG • Max size: 5MB</p>
          </div>
          <div id="imagePreview"></div>
        </div>

        <div class="alert alert-info">
          ℹ️ Your personal information is kept confidential and used only to follow up on your report.
        </div>

        <button type="submit" class="btn btn-accent btn-full btn-lg">
          🚨 Submit Wildlife Report
        </button>
      </form>

      <!-- Client-side validation -->
      <script>
      document.getElementById('reportForm').addEventListener('submit', function(e) {
        const req = ['name','email','location','issue_type','priority','description'];
        let valid = true;
        req.forEach(id => {
          const el = document.getElementById(id);
          if(!el.value.trim()) { el.style.borderColor = '#e74c3c'; valid = false; }
          else el.style.borderColor = '';
        });
        if(!valid) { e.preventDefault(); alert('Please fill in all required fields.'); }
      });
      </script>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
