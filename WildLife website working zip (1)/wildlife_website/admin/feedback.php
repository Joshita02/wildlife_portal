<?php
// admin/feedback.php — View feedback messages
$pageTitle  = 'Feedback Messages';
$activePage = 'feedback';
require_once '../config/db.php';
requireAdmin();
include 'includes/admin_header.php';

$pdo = getDB();

// Mark as read on view
// Handle delete
$msg = '';
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $d = $pdo->prepare("DELETE FROM feedback WHERE id=?");
    $d->execute([(int)$_GET['delete']]);
    $msg = 'Feedback message deleted.';
}
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $m = $pdo->prepare("UPDATE feedback SET is_read=1 WHERE id=?");
    $m->execute([(int)$_GET['read']]);
}

$feedback = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
$unread   = $pdo->query("SELECT COUNT(*) FROM feedback WHERE is_read=0")->fetchColumn();
?>

<?php if ($msg): ?>
<div class="adm-alert adm-alert-success" style="margin-bottom:1rem;">✅ <?= h($msg) ?></div>
<?php endif; ?>

<div class="adm-content-header">
  <h2>Feedback Messages</h2>
  <p><?= count($feedback) ?> total message(s)<?= $unread ? " — <strong>$unread unread</strong>" : '' ?>.</p>
</div>

<?php if (empty($feedback)): ?>
<div class="adm-table-wrap" style="padding:3rem;text-align:center;color:var(--adm-muted);">
  📭 No feedback messages yet.
</div>
<?php else: ?>
<div style="display:flex;flex-direction:column;gap:1rem;">
  <?php foreach ($feedback as $fb):
    // Mark as read when first viewed
    if (!$fb['is_read']) {
      $upd = $pdo->prepare("UPDATE feedback SET is_read=1 WHERE id=?");
      $upd->execute([$fb['id']]);
    }
  ?>
  <div style="background:var(--adm-card);border:1px solid <?= $fb['is_read'] ? 'var(--adm-border)' : 'rgba(240,165,0,0.35)' ?>;border-radius:12px;padding:1.4rem;position:relative;">
    <?php if (!$fb['is_read']): ?>
    <span class="badge badge-yellow" style="position:absolute;top:1rem;right:1rem;">New</span>
    <?php endif; ?>
    <div style="display:flex;align-items:flex-start;gap:1rem;">
      <div style="width:42px;height:42px;background:var(--adm-accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;font-weight:700;flex-shrink:0;">
        <?= strtoupper(substr($fb['name'],0,1)) ?>
      </div>
      <div style="flex:1;">
        <div style="display:flex;align-items:center;gap:.8rem;margin-bottom:.3rem;">
          <span style="font-weight:700;font-size:.92rem;"><?= h($fb['name']) ?></span>
          <?php if ($fb['email']): ?>
          <span style="font-size:.78rem;color:var(--adm-muted);"><?= h($fb['email']) ?></span>
          <?php endif; ?>
          <span style="font-size:.72rem;color:rgba(122,171,138,.5);margin-left:auto;"><?= date('d M Y, h:i A', strtotime($fb['created_at'])) ?></span>
        </div>
        <p style="font-size:.88rem;color:var(--adm-muted);line-height:1.65;"><?= h($fb['message']) ?></p>
        <div style="margin-top:.8rem;display:flex;gap:.6rem;">
          <?php if ($fb['email']): ?>
          <a href="mailto:<?= h($fb['email']) ?>" class="adm-btn adm-btn-outline adm-btn-sm">✉️ Reply</a>
          <?php endif; ?>
          <a href="feedback.php?delete=<?= $fb['id'] ?>"
             class="adm-btn adm-btn-danger adm-btn-sm"
             onclick="return confirm('Delete this message?')">🗑️ Delete</a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'includes/admin_footer.php'; ?>
