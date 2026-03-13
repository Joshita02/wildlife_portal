<?php
require_once 'config/db.php';
$pageTitle       = 'Home — Wildlife Awareness & Protection Portal';
$pageDescription = 'WildGuard — Protecting India\'s wildlife through awareness, education, and community action.';
include 'includes/header.php';

$pdo = getDB();
// Homepage stats
$totalReports   = $pdo->query("SELECT COUNT(*) FROM wildlife_reports")->fetchColumn();
$pendingReports = $pdo->query("SELECT COUNT(*) FROM wildlife_reports WHERE status='pending'")->fetchColumn();
$resolvedReports = $pdo->query("SELECT COUNT(*) FROM wildlife_reports WHERE status='resolved'")->fetchColumn();
$totalFeedback  = $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();

// Featured species for homepage (gallery items)
$galleryItems = $pdo->query("SELECT * FROM gallery ORDER BY id DESC LIMIT 6")->fetchAll();
?>

<!-- News Ticker -->
<div class="news-ticker">
  <span class="ticker-label">🔔 Latest</span>
  <div class="ticker-track">
    <span class="ticker-item"><span>🐯</span> Bengal Tiger population reaches 3,167 — India leads global conservation</span>
    <span class="ticker-item"><span>🚨</span> Report illegal poaching: Call 1800-200-8888</span>
    <span class="ticker-item"><span>🐘</span> Elephant corridor protection bill passed in Assam legislature</span>
    <span class="ticker-item"><span>🌿</span> Forest cover increases by 1,540 sq km across India in 2024</span>
    <span class="ticker-item"><span>⚠️</span> Forest fire alert: Bandipur National Park on high alert</span>
    <span class="ticker-item"><span>🦚</span> Peacock listed as national bird — new sanctuaries being established</span>
    <!-- duplicate for seamless loop -->
    <span class="ticker-item"><span>🐯</span> Bengal Tiger population reaches 3,167 — India leads global conservation</span>
    <span class="ticker-item"><span>🚨</span> Report illegal poaching: Call 1800-200-8888</span>
    <span class="ticker-item"><span>🐘</span> Elephant corridor protection bill passed in Assam legislature</span>
    <span class="ticker-item"><span>🌿</span> Forest cover increases by 1,540 sq km across India in 2024</span>
    <span class="ticker-item"><span>⚠️</span> Forest fire alert: Bandipur National Park on high alert</span>
    <span class="ticker-item"><span>🦚</span> Peacock listed as national bird — new sanctuaries being established</span>
  </div>
</div>

<!-- ══════ HERO ══════ -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-particles"></div>

  <div class="hero-content container">
    <div class="hero-badge">🌿 Wildlife Awareness Portal • India</div>
    <h1>Protect <span>Wildlife</span>,<br>Preserve Our Planet</h1>
    <p>Join thousands of citizens actively protecting India's endangered species. Report incidents, stay informed, and be part of the change.</p>

    <div class="hero-actions">
      <a href="/wildlife_website/report.php" class="btn btn-accent btn-lg">🚨 Report an Incident</a>
      <a href="/wildlife_website/species.php" class="btn btn-outline btn-lg">Explore Species →</a>
    </div>

    <div class="hero-stats">
      <div class="hero-stat">
        <span class="num" data-count="<?= $totalReports ?>"><?= $totalReports ?></span>
        <span class="label">Reports Filed</span>
      </div>
      <div class="hero-stat">
        <span class="num" data-count="<?= $resolvedReports ?>"><?= $resolvedReports ?></span>
        <span class="label">Cases Resolved</span>
      </div>
      <div class="hero-stat">
        <span class="num" data-count="523">523</span>
        <span class="label">Species Protected</span>
      </div>
      <div class="hero-stat">
        <span class="num" data-count="18">18</span>
        <span class="label">Tiger Reserves</span>
      </div>
    </div>
  </div>
</section>

<!-- ══════ AWARENESS CAMPAIGNS ══════ -->
<section class="section" style="background: linear-gradient(to bottom, var(--dark) 0%, var(--dark-2) 100%);">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">Our Mission</span>
      <h2>Wildlife Awareness Campaigns</h2>
      <p>Empowering communities to protect biodiversity through education and action.</p>
      <div class="divider"></div>
    </div>

    <div class="grid-3 stagger-children">
      <div class="campaign-card reveal">
        <div class="campaign-icon">🐯</div>
        <div class="campaign-title">Project Tiger</div>
        <div class="campaign-desc">India's flagship tiger conservation project has brought tigers back from the brink. Active monitoring and habitat protection keeps these apex predators safe.</div>
      </div>
      <div class="campaign-card reveal">
        <div class="campaign-icon">🌲</div>
        <div class="campaign-title">Stop Deforestation</div>
        <div class="campaign-desc">Every year millions of trees are lost to illegal logging. Protecting forest cover is essential to preserve ecosystems that support thousands of species.</div>
      </div>
      <div class="campaign-card reveal">
        <div class="campaign-icon">🚫</div>
        <div class="campaign-title">Anti-Poaching Drive</div>
        <div class="campaign-desc">Poaching destroys populations in days. Report illegal hunting and trafficking immediately. Your tip can save an entire species from extinction.</div>
      </div>
      <div class="campaign-card reveal">
        <div class="campaign-icon">🐘</div>
        <div class="campaign-title">Elephant Corridors</div>
        <div class="campaign-desc">We advocate for the protection of 101 identified elephant corridors, giving these gentle giants safe passage across vast landscapes.</div>
      </div>
      <div class="campaign-card reveal">
        <div class="campaign-icon">💧</div>
        <div class="campaign-title">Wetland Conservation</div>
        <div class="campaign-desc">Wetlands support extraordinary biodiversity. Protecting these vital habitats safeguards migratory birds, fish, and countless plant species.</div>
      </div>
      <div class="campaign-card reveal">
        <div class="campaign-icon">📢</div>
        <div class="campaign-title">Community Education</div>
        <div class="campaign-desc">Local communities are the first line of defense. WildGuard trains citizens to identify, report, and respond to wildlife threats effectively.</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ QUICK REPORT CTA ══════ -->
<section class="section" style="background: var(--dark-2);">
  <div class="container">
    <div class="cta-section reveal">
      <span style="font-size:3rem;">🚨</span>
      <h2>Witnessed a Wildlife Emergency?</h2>
      <p>Don't wait. Every minute counts when an animal is in danger or poachers are active. Your report reaches forest authorities immediately.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;position:relative;z-index:1;">
        <a href="/wildlife_website/report.php" class="btn btn-accent btn-lg">File a Report Now</a>
        <a href="/wildlife_website/track.php" class="btn btn-outline">Track Existing Report</a>
      </div>
    </div>
  </div>
</section>

<!-- ══════ FEATURED GALLERY PREVIEW ══════ -->
<?php if (!empty($galleryItems)): ?>
<section class="section" style="background: var(--dark);">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">Wildlife Gallery</span>
      <h2>India's Magnificent Wildlife</h2>
      <p>Explore the incredible diversity of species that call India home.</p>
      <div class="divider"></div>
    </div>

    <div class="gallery-grid stagger-children">
      <?php foreach ($galleryItems as $item): ?>
      <div class="gallery-item reveal">
        <img src="/wildlife_website/<?= h($item['image_path']) ?>"
             alt="<?= h($item['animal_name']) ?>"
             onerror="this.src='/wildlife_website/images/placeholder.jpg'">
        <div class="gallery-overlay">
          <h3><?= h($item['animal_name']) ?></h3>
          <p><?= h(mb_substr($item['description'] ?? '', 0, 90)) ?>...</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
      <a href="/wildlife_website/gallery.php" class="btn btn-outline">View Full Gallery →</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════ PROTECTION TIPS ══════ -->
<section class="section" style="background: var(--dark-2);">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">Stay Safe</span>
      <h2>Wildlife Protection Tips</h2>
      <p>Simple actions that make a big difference for wildlife and your safety.</p>
      <div class="divider"></div>
    </div>

    <div class="grid-4 stagger-children">
      <div class="tip-card reveal">
        <div class="tip-icon">📏</div>
        <div class="tip-title">Keep Your Distance</div>
        <div class="tip-desc">Maintain at least 50 meters from wild animals. Never approach or corner a wild animal.</div>
      </div>
      <div class="tip-card reveal">
        <div class="tip-icon">🍎</div>
        <div class="tip-title">Don't Feed Wildlife</div>
        <div class="tip-desc">Feeding wild animals disrupts natural foraging behaviour and can make them dependent on humans.</div>
      </div>
      <div class="tip-card reveal">
        <div class="tip-icon">📱</div>
        <div class="tip-title">Report Incidents</div>
        <div class="tip-desc">See something, say something. Use WildGuard to report any wildlife emergency instantly.</div>
      </div>
      <div class="tip-card reveal">
        <div class="tip-icon">🌿</div>
        <div class="tip-title">Respect Habitats</div>
        <div class="tip-desc">Never litter in nature reserves. Plastic and waste harms animals and pollutes water sources.</div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="/wildlife_website/tips.php" class="btn btn-primary">All Safety Tips →</a>
    </div>
  </div>
</section>

<!-- ══════ HOW IT WORKS ══════ -->
<section class="section" style="background: var(--dark);">
  <div class="container">
    <div class="section-header reveal">
      <span class="eyebrow">Process</span>
      <h2>How WildGuard Works</h2>
      <p>Three easy steps from your report to resolution.</p>
      <div class="divider"></div>
    </div>

    <div class="grid-3 reveal" style="gap:3rem;">
      <div style="text-align:center;padding:2rem;">
        <div style="width:70px;height:70px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 1.2rem;">📝</div>
        <h3 style="font-size:1.1rem;color:var(--text-main);margin-bottom:.6rem;">1. Submit Report</h3>
        <p style="font-size:.88rem;color:var(--text-muted);line-height:1.65;">Fill our simple form with details of the incident. Upload photos if available. Get a unique Report ID instantly.</p>
      </div>
      <div style="text-align:center;padding:2rem;">
        <div style="width:70px;height:70px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 1.2rem;">🔍</div>
        <h3 style="font-size:1.1rem;color:var(--text-main);margin-bottom:.6rem;">2. Investigation</h3>
        <p style="font-size:.88rem;color:var(--text-muted);line-height:1.65;">Forest authorities and our team review and investigate each report, dispatching rescue teams when needed.</p>
      </div>
      <div style="text-align:center;padding:2rem;">
        <div style="width:70px;height:70px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 1.2rem;">✅</div>
        <h3 style="font-size:1.1rem;color:var(--text-main);margin-bottom:.6rem;">3. Resolution</h3>
        <p style="font-size:.88rem;color:var(--text-muted);line-height:1.65;">Track your report status in real-time. Get updates when the incident is investigated and resolved.</p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
