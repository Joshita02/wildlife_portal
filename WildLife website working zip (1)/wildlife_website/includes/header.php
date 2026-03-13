<?php
// includes/header.php — Shared site header
// Usage: include 'includes/header.php'; at top of each page
// Expects: $pageTitle, $pageDescription (optional), $activePage (optional)
if (!isset($pageTitle)) $pageTitle = 'Wildlife Awareness & Protection Portal';
if (!isset($pageDescription)) $pageDescription = 'Spread wildlife awareness, educate people about wildlife protection, and report wildlife-related incidents.';
$siteName = 'WildGuard';
$base = '/wildlife_website';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <title><?= htmlspecialchars($pageTitle) ?> | <?= $siteName ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/css/style.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar" id="navbar">
  <a href="<?= $base ?>/index.php" class="nav-brand">
    <span class="leaf-icon">🌿</span>
    <span><?= $siteName ?></span>
  </a>

  <button class="hamburger" id="hamburger" aria-label="Toggle menu">
    <span></span><span></span><span></span>
  </button>

  <div class="nav-menu" id="navMenu">
    <a href="<?= $base ?>/index.php">Home</a>
    <a href="<?= $base ?>/species.php">Species</a>
    <a href="<?= $base ?>/laws.php">Wildlife Laws</a>
    <a href="<?= $base ?>/gallery.php">Gallery</a>
    <a href="<?= $base ?>/tips.php">Safety Tips</a>
    <a href="<?= $base ?>/contact.php">Contact</a>
    <a href="<?= $base ?>/track.php">Track Report</a>
    <a href="<?= $base ?>/report.php" class="btn-nav-report">🚨 Report Issue</a>
    <a href="<?= $base ?>/login.php" class="btn-nav-admin">⚙ Admin</a>
  </div>
</nav>

<!-- Scroll to top -->
<button id="scrollTop" aria-label="Scroll to top">↑</button>
