<?php
// submit_report.php — Handles report form submission
// ⚠️  session_start() MUST come before require_once so the CSRF token
//      set in report.php is available in the same session scope.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wildlife_website/report.php');
    exit;
}

// ── CSRF protection ──────────────────────────────────────────────
$sessionToken = $_SESSION['csrf_token'] ?? '';
$postToken    = $_POST['csrf_token']    ?? '';

if (empty($sessionToken) || empty($postToken) || !hash_equals($sessionToken, $postToken)) {
    // Regenerate a fresh token so the user can resubmit
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    header('Location: /wildlife_website/report.php?csrf_error=1');
    exit;
}
// Rotate the token after each successful validation (one-time use)
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$pdo = getDB();

// Sanitize inputs
$name        = trim($_POST['name']        ?? '');
$email       = trim($_POST['email']       ?? '');
$phone       = trim($_POST['phone']       ?? '');
$location    = trim($_POST['location']    ?? '');
$issue_type  = trim($_POST['issue_type']  ?? '');
$priority    = trim($_POST['priority']    ?? '');
$description = trim($_POST['description'] ?? '');

// Validate required fields
$errors = [];
if (empty($name))        $errors[] = 'Name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if (empty($location))    $errors[] = 'Location is required.';
if (empty($issue_type) || !in_array($issue_type, ['injured_animal','illegal_hunting','wildlife_trafficking','forest_destruction','animal_sighting']))
    $errors[] = 'Please select a valid issue type.';
if (empty($priority) || !in_array($priority, ['low','medium','high','critical']))
    $errors[] = 'Please select a valid priority level.';
if (empty(trim($description)) || strlen(trim($description)) < 20)
    $errors[] = 'Please provide a detailed description (minimum 20 characters, no blank spaces).';

// Handle image upload
$imagePath = null;
if (!empty($_FILES['image']['name'])) {
    // ── Check for PHP upload errors first ────────────────────────
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error (code ' . $_FILES['image']['error'] . '). Please try again.';
    } else {
    $allowed  = [
        'jpg'  => 'image/jpeg',   // image/jpg is non-standard; both extensions map to image/jpeg
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
    ];
    $ext         = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $mimeType    = mime_content_type($_FILES['image']['tmp_name']);
    $maxSize     = 5 * 1024 * 1024; // 5MB

    if (!array_key_exists($ext, $allowed)) {
        $errors[] = 'Invalid file type. Only JPG, JPEG, PNG allowed.';
    } elseif (!in_array($mimeType, $allowed)) {
        $errors[] = 'Invalid file MIME type detected.';
    } elseif ($_FILES['image']['size'] > $maxSize) {
        $errors[] = 'Image size must not exceed 5MB.';
    } else {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        // bin2hex(random_bytes(16)) = 32 hex chars, cryptographically unpredictable
        $fileName  = 'rpt_' . bin2hex(random_bytes(16)) . '.' . $ext;
        $destPath  = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
            $imagePath = 'uploads/' . $fileName;
        } else {
            $errors[] = 'Failed to save the image. Check folder permissions.';
        }
    }
    } // end UPLOAD_ERR_OK block
}

if (!empty($errors)) {
    // Redirect back with errors in session
    startSession();
    $_SESSION['report_errors'] = $errors;
    $_SESSION['report_old']    = ['name'=>$name,'email'=>$email,'phone'=>$phone,'location'=>$location];
    header('Location: /wildlife_website/report.php');
    exit;
}

// Generate unique report ID
$reportId = generateReportId($pdo);

// Insert report
$stmt = $pdo->prepare("
    INSERT INTO wildlife_reports 
        (report_id, name, email, phone, location, issue_type, priority, description, image_path, status)
    VALUES 
        (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
");
$stmt->execute([$reportId, $name, $email, $phone, $location, $issue_type, $priority, $description, $imagePath]);

// Show success page
$pageTitle = 'Report Submitted — WildGuard';
include 'includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="success-box reveal">
      <div class="check-icon">✅</div>
      <h2>Report Submitted Successfully!</h2>
      <p>Thank you, <strong><?= h($name) ?></strong>. Your wildlife incident has been reported. Authorities will review and take action.</p>

      <p style="font-size:.85rem;color:var(--text-muted);">Your Report ID is:</p>
      <div class="report-id-display" id="reportIdDisplay"><?= h($reportId) ?></div>

      <p style="font-size:.82rem;color:var(--text-muted);margin-top:.5rem;">
        Save this ID to track the status of your report.
      </p>
      <?php
        // Fetch the actual DB timestamp rather than using PHP server time
        $fetchStmt = $pdo->prepare("SELECT created_at FROM wildlife_reports WHERE report_id = ?");
        $fetchStmt->execute([$reportId]);
        $dbTime = $fetchStmt->fetchColumn();
        $displayTime = $dbTime ? date('d M Y, h:i A', strtotime($dbTime)) : date('d M Y, h:i A');
      ?>

      <button class="btn btn-outline btn-sm"
              onclick="copyToClipboard('<?= h($reportId) ?>')"
              style="margin-bottom:1.5rem;">
        📋 Copy Report ID
      </button>

      <div style="background:rgba(255,255,255,0.05);border-radius:var(--radius-md);padding:1.2rem;margin-bottom:1.5rem;text-align:left;">
        <h4 style="font-size:.9rem;margin-bottom:.8rem;color:var(--text-muted);">Report Summary</h4>
        <div class="track-row">
          <span class="track-label">Issue Type</span>
          <span class="track-val"><?= h(ucwords(str_replace('_',' ',$issue_type))) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">Location</span>
          <span class="track-val"><?= h($location) ?></span>
        </div>
        <div class="track-row">
          <span class="track-label">Priority</span>
          <span class="track-val"><span class="badge badge-<?= h($priority) ?>"><?= h(ucfirst($priority)) ?></span></span>
        </div>
        <div class="track-row">
          <span class="track-label">Status</span>
          <span class="track-val"><span class="badge badge-pending">Pending</span></span>
        </div>
        <div class="track-row">
          <span class="track-label">Submitted</span>
          <span class="track-val"><?= h($displayTime) ?></span>
        </div>
      </div>

      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="/wildlife_website/track.php?id=<?= urlencode($reportId) ?>" class="btn btn-primary">Track This Report</a>
        <a href="/wildlife_website/report.php" class="btn btn-outline">File Another Report</a>
        <a href="/wildlife_website/index.php" class="btn btn-outline">Go Home</a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
