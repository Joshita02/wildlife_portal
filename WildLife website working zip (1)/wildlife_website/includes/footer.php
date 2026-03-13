<?php
// includes/footer.php — Shared site footer
$base = '/wildlife_website';
?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand-name">🌿 WildGuard</div>
        <p>Protecting India's wildlife through awareness, education, and community action. Together we can preserve our natural heritage for future generations.</p>
      </div>
      <div class="footer-col">
        <h4>Explore</h4>
        <a href="<?= $base ?>/index.php">Home</a>
        <a href="<?= $base ?>/species.php">Species Info</a>
        <a href="<?= $base ?>/gallery.php">Gallery</a>
        <a href="<?= $base ?>/laws.php">Wildlife Laws</a>
        <a href="<?= $base ?>/tips.php">Safety Tips</a>
      </div>
      <div class="footer-col">
        <h4>Take Action</h4>
        <a href="<?= $base ?>/report.php">Report an Issue</a>
        <a href="<?= $base ?>/track.php">Track Report</a>
        <a href="<?= $base ?>/contact.php">Contact Us</a>
        <a href="<?= $base ?>/login.php">Admin Login</a>
      </div>
      <div class="footer-col">
        <h4>Emergency</h4>
        <a href="#">Forest Department: 1800-11-2021</a>
        <a href="#">Wildlife Helpline: 9999-628-226</a>
        <a href="#">Anti-Poaching: 1800-200-8888</a>
        <a href="#">PETA India: 1800-200-3869</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> WildGuard — Wildlife Awareness & Protection Portal. All rights reserved.</p>
      <div class="footer-socials">
        <a href="#" title="Twitter">🐦</a>
        <a href="#" title="Facebook">📘</a>
        <a href="#" title="Instagram">📷</a>
        <a href="#" title="YouTube">▶️</a>
      </div>
    </div>
  </div>
</footer>

<script src="<?= $base ?>/js/main.js"></script>
</body>
</html>
