<?php
// admin/includes/admin_header.php — Shared admin header
// __DIR__ = .../wildlife_website/admin/includes
// ../../config/db.php correctly resolves to .../wildlife_website/config/db.php
require_once __DIR__ . '/../../config/db.php';
requireAdmin();
if (!isset($pageTitle)) $pageTitle = 'Admin Panel';
if (!isset($activePage)) $activePage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?> — WildGuard Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/wildlife_website/css/style.css">
  <link rel="stylesheet" href="/wildlife_website/css/admin.css">
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="adm-sidebar" id="sidebar">
  <div class="sidebar-brand">
    <span class="sb-icon">🌿</span>
    <div>
      <div class="sb-name">WildGuard</div>
      <div class="sb-role">Admin Panel</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="/wildlife_website/admin/dashboard.php" class="<?= $activePage==='dashboard'?'active':'' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <div class="sidebar-section-label">Reports</div>
    <a href="/wildlife_website/admin/reports.php" class="<?= $activePage==='reports'?'active':'' ?>">
      <span class="nav-icon">📋</span> Wildlife Reports
    </a>

    <div class="sidebar-section-label">Content</div>
    <a href="/wildlife_website/admin/gallery_manage.php" class="<?= $activePage==='gallery'?'active':'' ?>">
      <span class="nav-icon">📷</span> Gallery Manager
    </a>
    <a href="/wildlife_website/admin/feedback.php" class="<?= $activePage==='feedback'?'active':'' ?>">
      <span class="nav-icon">💬</span> Feedback
    </a>

    <div class="sidebar-section-label">Public Site</div>
    <a href="/wildlife_website/index.php" target="_blank">
      <span class="nav-icon">🌐</span> View Site
    </a>
    <a href="/wildlife_website/report.php" target="_blank">
      <span class="nav-icon">🚨</span> Report Form
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="/wildlife_website/admin/logout.php">
      <span>🚪</span> Sign Out (<?= h($_SESSION['admin_username'] ?? 'admin') ?>)
    </a>
  </div>
</aside>

<!-- Main content wrapper -->
<div class="adm-main">
  <header class="adm-topbar">
    <div style="display:flex;align-items:center;gap:1rem;">
      <button id="sidebarToggle" style="display:none;background:none;border:none;color:var(--adm-text);font-size:1.4rem;cursor:pointer;">☰</button>
      <h1><?= h($pageTitle) ?></h1>
    </div>
    <div class="top-actions">
      <a href="/wildlife_website/index.php" target="_blank">🌐 Public Site</a>
      <a href="/wildlife_website/report.php" target="_blank">🚨 Reports</a>
      <div class="adm-avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
    </div>
  </header>
  <div class="adm-content">
