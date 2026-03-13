<?php
// admin/reports.php — View & filter wildlife reports
$pageTitle  = 'Wildlife Reports';
$activePage = 'reports';
require_once '../config/db.php';
requireAdmin();
include 'includes/admin_header.php';

$pdo = getDB();

// Filters
$filterStatus   = $_GET['status']   ?? '';
$filterPriority = $_GET['priority'] ?? '';
$filterType     = $_GET['type']     ?? '';
$search         = trim($_GET['search'] ?? '');

$where  = ['1=1'];
$params = [];

if ($filterStatus && in_array($filterStatus, ['pending','investigating','resolved'])) {
    $where[] = 'status = ?';
    $params[] = $filterStatus;
}
if ($filterPriority && in_array($filterPriority, ['low','medium','high','critical'])) {
    $where[] = 'priority = ?';
    $params[] = $filterPriority;
}
if ($filterType && in_array($filterType, ['injured_animal','illegal_hunting','wildlife_trafficking','forest_destruction','animal_sighting'])) {
    $where[] = 'issue_type = ?';
    $params[] = $filterType;
}
if ($search) {
    $where[] = '(report_id LIKE ? OR name LIKE ? OR location LIKE ?)';
    $like = '%' . $search . '%';
    $params = array_merge($params, [$like, $like, $like]);
}

$whereStr = implode(' AND ', $where);
$reports  = $pdo->prepare("SELECT * FROM wildlife_reports WHERE $whereStr ORDER BY created_at DESC");
$reports->execute($params);
$reports  = $reports->fetchAll();

// Handle status update (inline)
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $upId     = (int)($_POST['report_db_id'] ?? 0);
    $upStatus = $_POST['new_status'] ?? '';
    if ($upId && in_array($upStatus, ['pending','investigating','resolved'])) {
        $s = $pdo->prepare("UPDATE wildlife_reports SET status=? WHERE id=?");
        $s->execute([$upStatus, $upId]);
        $updateMsg = 'Status updated successfully.';
    }
    header('Location: reports.php?' . http_build_query(array_filter(['status'=>$filterStatus,'priority'=>$filterPriority,'type'=>$filterType,'search'=>$search,'updated'=>1])));
    exit;
}
if (isset($_GET['updated'])) $updateMsg = 'Report status updated successfully.';
?>

<?php if ($updateMsg): ?>
<div class="adm-alert adm-alert-success" style="margin-bottom:1rem;">✅ <?= h($updateMsg) ?></div>
<?php endif; ?>

<div class="adm-content-header">
  <h2>Wildlife Reports</h2>
  <p><?= count($reports) ?> report(s) found<?= $filterStatus ? " — filtered by <strong>$filterStatus</strong>" : '' ?>.</p>
</div>

<!-- Filter bar -->
<div class="adm-table-wrap" style="margin-bottom:1.5rem;">
  <div style="padding:1rem 1.5rem;">
    <form method="GET" class="filter-bar">
      <input type="text" name="search" value="<?= h($search) ?>" placeholder="Search by ID, name, location…">
      <select name="status">
        <option value="">All Status</option>
        <option value="pending"       <?= $filterStatus==='pending'?'selected':'' ?>>Pending</option>
        <option value="investigating" <?= $filterStatus==='investigating'?'selected':'' ?>>Investigating</option>
        <option value="resolved"      <?= $filterStatus==='resolved'?'selected':'' ?>>Resolved</option>
      </select>
      <select name="priority">
        <option value="">All Priority</option>
        <option value="low"      <?= $filterPriority==='low'?'selected':'' ?>>Low</option>
        <option value="medium"   <?= $filterPriority==='medium'?'selected':'' ?>>Medium</option>
        <option value="high"     <?= $filterPriority==='high'?'selected':'' ?>>High</option>
        <option value="critical" <?= $filterPriority==='critical'?'selected':'' ?>>Critical</option>
      </select>
      <select name="type">
        <option value="">All Types</option>
        <option value="injured_animal"       <?= $filterType==='injured_animal'?'selected':'' ?>>Injured Animal</option>
        <option value="illegal_hunting"      <?= $filterType==='illegal_hunting'?'selected':'' ?>>Illegal Hunting</option>
        <option value="wildlife_trafficking" <?= $filterType==='wildlife_trafficking'?'selected':'' ?>>Trafficking</option>
        <option value="forest_destruction"   <?= $filterType==='forest_destruction'?'selected':'' ?>>Forest Destruction</option>
        <option value="animal_sighting"      <?= $filterType==='animal_sighting'?'selected':'' ?>>Animal Sighting</option>
      </select>
      <button type="submit" class="adm-btn adm-btn-primary">Filter</button>
      <a href="reports.php" class="adm-btn adm-btn-outline">Clear</a>
    </form>
  </div>
</div>

<!-- Reports Table -->
<div class="adm-table-wrap">
  <table class="adm-table">
    <thead>
      <tr>
        <th>Report ID</th>
        <th>Reporter</th>
        <th>Issue Type</th>
        <th>Location</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($reports)): ?>
      <tr><td colspan="8" style="text-align:center;padding:2.5rem;color:var(--adm-muted);">No reports match your filters.</td></tr>
      <?php else: foreach ($reports as $r): ?>
      <tr>
        <td><span style="font-family:monospace;color:var(--adm-accent);font-weight:700;"><?= h($r['report_id']) ?></span></td>
        <td>
          <div style="font-weight:600;font-size:.88rem;"><?= h($r['name']) ?></div>
          <div style="font-size:.74rem;color:var(--adm-muted);"><?= h($r['email']) ?></div>
        </td>
        <td><?= h(ucwords(str_replace('_',' ',$r['issue_type']))) ?></td>
        <td style="font-size:.85rem;"><?= h($r['location']) ?></td>
        <td><span class="badge badge-<?= h($r['priority']) ?>"><?= h(ucfirst($r['priority'])) ?></span></td>
        <td><span class="badge badge-<?= h($r['status']) ?>"><?= h(ucfirst($r['status'])) ?></span></td>
        <td style="font-size:.78rem;color:var(--adm-muted);white-space:nowrap;"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
        <td>
          <button class="adm-btn adm-btn-primary adm-btn-sm"
                  onclick="openModal('modal-<?= $r['id'] ?>')">✏️ Update</button>
        </td>
      </tr>

      <!-- Inline update modal -->
      <div class="adm-modal-backdrop" id="modal-<?= $r['id'] ?>" style="display:none;">
        <div class="adm-modal">
          <div class="adm-modal-title">Update Report: <?= h($r['report_id']) ?></div>
          <p style="font-size:.85rem;color:var(--adm-muted);margin-bottom:1rem;">
            <strong><?= h(ucwords(str_replace('_',' ',$r['issue_type']))) ?></strong> — <?= h($r['location']) ?>
          </p>
          <div style="background:rgba(255,255,255,0.04);border-radius:8px;padding:1rem;margin-bottom:1rem;font-size:.85rem;color:var(--adm-muted);line-height:1.6;">
            <?= h($r['description']) ?>
          </div>
          <?php if ($r['image_path']): ?>
          <img src="/wildlife_website/<?= h($r['image_path']) ?>" style="max-width:100%;border-radius:8px;margin-bottom:1rem;" alt="Evidence">
          <?php endif; ?>
          <form method="POST" action="">
            <input type="hidden" name="report_db_id" value="<?= $r['id'] ?>">
            <div class="adm-form-group">
              <label>Change Status</label>
              <select name="new_status">
                <option value="pending"       <?= $r['status']==='pending'?'selected':'' ?>>Pending</option>
                <option value="investigating" <?= $r['status']==='investigating'?'selected':'' ?>>Investigating</option>
                <option value="resolved"      <?= $r['status']==='resolved'?'selected':'' ?>>Resolved</option>
              </select>
            </div>
            <div style="display:flex;gap:.8rem;">
              <button type="submit" name="update_status" class="adm-btn adm-btn-primary">Save Status</button>
              <button type="button" class="adm-btn adm-btn-outline" onclick="closeModal('modal-<?= $r['id'] ?>')">Cancel</button>
            </div>
          </form>
        </div>
      </div>

      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
