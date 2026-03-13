<?php
// admin/dashboard.php — Admin Dashboard
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
require_once '../config/db.php';
requireAdmin();
include 'includes/admin_header.php';

$pdo = getDB();

// ── Single aggregation query replaces 8 separate COUNT round-trips ──
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending')      AS pending,
        SUM(status = 'investigating') AS investigating,
        SUM(status = 'resolved')     AS resolved,
        SUM(priority = 'critical' AND status = 'pending') AS critical_pending
    FROM wildlife_reports
")->fetch();
$totalReports     = (int)$stats['total'];
$pendingReports   = (int)$stats['pending'];
$investigatingRep = (int)$stats['investigating'];
$resolvedReports  = (int)$stats['resolved'];
$criticalReports  = (int)$stats['critical_pending'];

$totalFeedback  = (int)$pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();
$totalGallery   = (int)$pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$unreadFeedback = (int)$pdo->query("SELECT COUNT(*) FROM feedback WHERE is_read=0")->fetchColumn();

// Recent reports — only needed columns (not SELECT *)
$recentReports = $pdo->query("
    SELECT id, report_id, issue_type, location, priority, status, created_at
    FROM wildlife_reports ORDER BY created_at DESC LIMIT 8
")->fetchAll();

// Issue distribution
$issueCounts = $pdo->query("SELECT issue_type, COUNT(*) AS cnt FROM wildlife_reports GROUP BY issue_type ORDER BY cnt DESC")->fetchAll();

// Recent feedback
$recentFeedback = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 4")->fetchAll();
?>

<!-- Stat Cards -->
<div class="adm-stat-grid" style="grid-template-columns:repeat(4,1fr);">
  <div class="adm-stat">
    <div class="stat-icon">📋</div>
    <div class="stat-num"><?= $totalReports ?></div>
    <div class="stat-label">Total Reports</div>
  </div>
  <div class="adm-stat yellow">
    <div class="stat-icon">⏳</div>
    <div class="stat-num"><?= $pendingReports ?></div>
    <div class="stat-label">Pending</div>
  </div>
  <div class="adm-stat blue">
    <div class="stat-icon">🔍</div>
    <div class="stat-num"><?= $investigatingRep ?></div>
    <div class="stat-label">Investigating</div>
  </div>
  <div class="adm-stat green">
    <div class="stat-icon">✅</div>
    <div class="stat-num"><?= $resolvedReports ?></div>
    <div class="stat-label">Resolved</div>
  </div>
</div>

<!-- Secondary stats row -->
<div class="adm-stat-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:1.8rem;">
  <div class="adm-stat">
    <div class="stat-icon">💬</div>
    <div class="stat-num"><?= $totalFeedback ?></div>
    <div class="stat-label">Feedback Messages</div>
  </div>
  <div class="adm-stat red">
    <div class="stat-icon">🚨</div>
    <div class="stat-num"><?= $criticalReports ?></div>
    <div class="stat-label">Critical Pending</div>
  </div>
  <div class="adm-stat">
    <div class="stat-icon">📷</div>
    <div class="stat-num"><?= $totalGallery ?></div>
    <div class="stat-label">Gallery Images</div>
  </div>
  <div class="adm-stat yellow">
    <div class="stat-icon">📬</div>
    <div class="stat-num"><?= $unreadFeedback ?></div>
    <div class="stat-label">Unread Feedback</div>
  </div>
</div>

<?php if ($criticalReports > 0): ?>
<div class="adm-alert adm-alert-error" style="margin-bottom:1.5rem;">
  🚨 <strong><?= $criticalReports ?> critical report(s)</strong> are pending and need immediate attention.
  <a href="reports.php?priority=critical" style="color:#e74c3c;text-decoration:underline;margin-left:.5rem;">View Critical Reports →</a>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

  <!-- Recent Reports Table -->
  <div class="adm-table-wrap">
    <div class="adm-table-header">
      <h3>Recent Reports</h3>
      <a href="reports.php" class="adm-btn adm-btn-outline adm-btn-sm">View All →</a>
    </div>
    <table class="adm-table">
      <thead>
        <tr>
          <th>Report ID</th>
          <th>Issue</th>
          <th>Location</th>
          <th>Priority</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentReports)): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--adm-muted);padding:2rem;">No reports yet</td></tr>
        <?php else: foreach ($recentReports as $r): ?>
        <tr>
          <td><a href="reports.php?id=<?= h($r['id']) ?>" style="color:var(--adm-accent);font-family:monospace;"><?= h($r['report_id']) ?></a></td>
          <td><?= h(ucwords(str_replace('_',' ',$r['issue_type']))) ?></td>
          <td><?= h($r['location']) ?></td>
          <td><span class="badge badge-<?= h($r['priority']) ?>"><?= h(ucfirst($r['priority'])) ?></span></td>
          <td><span class="badge badge-<?= h($r['status']) ?>"><?= h(ucfirst($r['status'])) ?></span></td>
          <td style="font-size:.78rem;color:var(--adm-muted);"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Issue distribution -->
  <div>
    <div class="adm-table-wrap" style="margin-bottom:1.5rem;">
      <div class="adm-table-header"><h3>Issue Breakdown</h3></div>
      <div style="padding:1rem 1.5rem;">
        <?php
        $issueLabels = [
          'injured_animal'      => ['🐾 Injured Animal', '#2ecc71'],
          'illegal_hunting'     => ['🚫 Illegal Hunting', '#e74c3c'],
          'wildlife_trafficking'=> ['🚢 Trafficking',    '#9b59b6'],
          'forest_destruction'  => ['🌲 Forest Destruction','#f39c12'],
          'animal_sighting'     => ['👁️ Animal Sighting',   '#3498db'],
        ];
        $maxCount = max(1, max(array_column($issueCounts, 'cnt')));
        foreach ($issueCounts as $ic):
          $label = $issueLabels[$ic['issue_type']] ?? [$ic['issue_type'],'#fff'];
          $pct   = round(($ic['cnt'] / $maxCount) * 100);
        ?>
        <div style="margin-bottom:.9rem;">
          <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:.2rem;">
            <span><?= $label[0] ?></span>
            <span style="color:var(--adm-muted);"><?= $ic['cnt'] ?></span>
          </div>
          <div style="background:rgba(255,255,255,0.07);border-radius:4px;height:6px;">
            <div style="height:6px;width:<?= $pct ?>%;background:<?= $label[1] ?>;border-radius:4px;transition:width .4s;"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($issueCounts)): ?>
        <p style="font-size:.85rem;color:var(--adm-muted);text-align:center;padding:1rem;">No reports yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent Feedback -->
    <div class="adm-table-wrap">
      <div class="adm-table-header">
        <h3>Recent Feedback</h3>
        <a href="feedback.php" class="adm-btn adm-btn-outline adm-btn-sm">View All →</a>
      </div>
      <div style="padding:.8rem 1.2rem;">
        <?php if (empty($recentFeedback)): ?>
        <p style="font-size:.85rem;color:var(--adm-muted);text-align:center;padding:.8rem;">No feedback yet.</p>
        <?php else: foreach ($recentFeedback as $fb): ?>
        <div style="padding:.7rem 0;border-bottom:1px solid rgba(255,255,255,0.06);">
          <div style="font-size:.82rem;font-weight:700;color:var(--adm-text);"><?= h($fb['name']) ?>
            <?php if (!$fb['is_read']): ?><span class="badge badge-yellow" style="font-size:.62rem;margin-left:.4rem;">New</span><?php endif; ?>
          </div>
          <div style="font-size:.78rem;color:var(--adm-muted);margin-top:.2rem;"><?= h(mb_substr($fb['message'],0,70)) ?>…</div>
          <div style="font-size:.7rem;color:rgba(122,171,138,.5);margin-top:.2rem;"><?= date('d M Y', strtotime($fb['created_at'])) ?></div>
        </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Quick actions -->
<div style="display:flex;gap:1rem;flex-wrap:wrap;">
  <a href="reports.php" class="adm-btn adm-btn-primary">📋 Manage Reports</a>
  <a href="gallery_manage.php" class="adm-btn adm-btn-outline">📷 Gallery Manager</a>
  <a href="feedback.php" class="adm-btn adm-btn-outline">💬 Feedback Inbox</a>
  <a href="/wildlife_website/index.php" target="_blank" class="adm-btn adm-btn-outline">🌐 View Public Site</a>
</div>

<?php include 'includes/admin_footer.php'; ?>
