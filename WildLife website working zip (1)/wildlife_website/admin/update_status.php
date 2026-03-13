<?php
// admin/update_status.php — Standalone status updater (POST only)
require_once '../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reports.php');
    exit;
}

$id     = (int)($_POST['report_id']  ?? 0);
$status = $_POST['status'] ?? '';

if (!$id || !in_array($status, ['pending','investigating','resolved'])) {
    header('Location: reports.php?error=invalid');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare("UPDATE wildlife_reports SET status=? WHERE id=?");
$stmt->execute([$status, $id]);

header('Location: reports.php?updated=1');
exit;
