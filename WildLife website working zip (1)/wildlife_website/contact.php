<?php
require_once 'config/db.php';
$pageTitle       = 'Contact Us — WildGuard';
$pageDescription = 'Get in touch with WildGuard. Send feedback, questions, or report concerns about wildlife issues.';

$pdo     = getDB();
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($message) < 10) {
        $error = 'Message is too short (minimum 10 characters).';
    } else {
        $stmt = $pdo->prepare("INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $success = 'Thank you, ' . htmlspecialchars($name) . '! Your message has been received. We\'ll get back to you soon.';
    }
}

include 'includes/header.php';
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Contact</span>
  </div>
  <h1>📬 Contact & Feedback</h1>
  <p>Have a question, suggestion, or feedback? We'd love to hear from you.</p>
</div>

<section class="section">
  <div class="container">
    <div class="contact-grid reveal">
      <!-- Contact Info -->
      <div>
        <div class="contact-info-card" style="margin-bottom:1.5rem;">
          <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1.4rem;">Get in Touch</h3>

          <div class="contact-item">
            <div class="contact-item-icon">📍</div>
            <div class="contact-item-text">
              <div class="ctitle">Address</div>
              <div class="cval">Wildlife Conservation Centre, New Delhi, India 110001</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">📞</div>
            <div class="contact-item-text">
              <div class="ctitle">Wildlife Helpline</div>
              <div class="cval">1800-11-2021 (Toll Free)</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">🚨</div>
            <div class="contact-item-text">
              <div class="ctitle">Anti-Poaching Hotline</div>
              <div class="cval">1800-200-8888 (24/7)</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">✉️</div>
            <div class="contact-item-text">
              <div class="ctitle">Email</div>
              <div class="cval">info@wildguard.in</div>
            </div>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">⏰</div>
            <div class="contact-item-text">
              <div class="ctitle">Office Hours</div>
              <div class="cval">Mon–Fri: 9 AM – 6 PM IST<br>Emergency: 24/7</div>
            </div>
          </div>
        </div>

        <!-- Quick emergency -->
        <div style="background:rgba(231,76,60,0.08);border:1px solid rgba(231,76,60,0.25);border-radius:var(--radius-lg);padding:1.5rem;">
          <h4 style="color:#e74c3c;font-size:.92rem;font-weight:700;margin-bottom:.8rem;">🆘 Wildlife Emergency?</h4>
          <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1rem;">Don't use this form for emergencies. Use our dedicated report system.</p>
          <a href="/wildlife_website/report.php" class="btn btn-danger btn-sm btn-full">🚨 File Emergency Report</a>
        </div>
      </div>

      <!-- Feedback Form -->
      <div class="form-card">
        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:1.4rem;">Send a Message</h3>

        <?php if ($success): ?>
        <div class="alert alert-success" data-auto-dismiss>✅ <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error" data-auto-dismiss>❌ <?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="<?= h($_POST['name'] ?? '') ?>"
                   placeholder="Your full name" required>
          </div>
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= h($_POST['email'] ?? '') ?>"
                   placeholder="your@email.com" required>
          </div>
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea class="form-control" id="message" name="message"
                      placeholder="Type your message here…"
                      required style="min-height:160px;"><?= h($_POST['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">
            📬 Send Message
          </button>
        </form>
      </div>
    </div>

    <!-- FAQ -->
    <div class="reveal" style="margin-top:4rem;">
      <div class="section-header" style="margin-bottom:2rem;">
        <span class="eyebrow">FAQ</span>
        <h2>Frequently Asked Questions</h2>
        <div class="divider"></div>
      </div>
      <div class="grid-2">
        <?php $faqs = [
          ['Q: How long does it take to process a wildlife report?','A: High and critical priority reports are typically reviewed within 2–4 hours. Other reports within 24–48 hours.'],
          ['Q: Is my identity kept confidential?','A: Yes. Reporter information is strictly confidential and never shared without legal requirement.'],
          ['Q: Can I submit a report anonymously?','A: While we recommend providing contact details for follow-up, you may use minimal information. Report accuracy improves with full details.'],
          ['Q: What happens after I submit a report?','A: Your report is reviewed by our team, escalated to local forest authorities, and tracked until resolution. You can check status anytime with your Report ID.'],
        ]; foreach ($faqs as $faq): ?>
        <div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-md);padding:1.5rem;">
          <p style="font-weight:700;font-size:.9rem;color:var(--text-main);margin-bottom:.5rem;"><?= h($faq[0]) ?></p>
          <p style="font-size:.85rem;color:var(--text-muted);line-height:1.6;"><?= h($faq[1]) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
