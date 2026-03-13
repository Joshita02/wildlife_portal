<?php
require_once 'config/db.php';
$pageTitle       = 'Wildlife Laws & Protection Acts — WildGuard';
$pageDescription = 'Learn about India\'s wildlife protection laws, penalties for poaching and the legal framework that protects our wildlife.';
include 'includes/header.php';
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Wildlife Laws</span>
  </div>
  <h1>⚖️ Wildlife Laws & Protection Acts</h1>
  <p>Understanding India's legal framework for wildlife conservation — know your rights and responsibilities.</p>
</div>

<section class="section">
  <div class="container">

    <!-- Main Laws -->
    <div class="section-header reveal">
      <span class="eyebrow">Legal Framework</span>
      <h2>Key Wildlife Protection Laws</h2>
      <p>India has a robust legal structure to protect wildlife. Ignorance of the law is no excuse.</p>
      <div class="divider"></div>
    </div>

    <div class="grid-3 stagger-children" style="margin-bottom:3rem;">
      <div class="law-card reveal">
        <div class="law-icon">📜</div>
        <div class="law-title">Wildlife Protection Act, 1972</div>
        <div class="law-desc">India's primary wildlife law provides for the protection of wild animals, birds, and their habitats. It establishes Protected Areas and prohibits hunting.</div>
        <ul class="law-list">
          <li>Prohibits hunting of scheduled species</li>
          <li>Establishes National Parks & Sanctuaries</li>
          <li>Regulates wildlife trade</li>
          <li>Punishes violators with up to 7 years imprisonment</li>
        </ul>
      </div>
      <div class="law-card reveal">
        <div class="law-icon">🌲</div>
        <div class="law-title">Forest Conservation Act, 1980</div>
        <div class="law-desc">Restricts the de-reservation of forests and use of forest land for non-forest purposes without central government approval.</div>
        <ul class="law-list">
          <li>Requires central approval for diverting forest land</li>
          <li>Protects against illegal logging</li>
          <li>Compensatory afforestation required</li>
          <li>Penalties up to ₹10 lakh and imprisonment</li>
        </ul>
      </div>
      <div class="law-card reveal">
        <div class="law-icon">🌍</div>
        <div class="law-title">Environment Protection Act, 1986</div>
        <div class="law-desc">The umbrella legislation for environmental protection in India, allowing the government to take measures for protecting and improving environmental quality.</div>
        <ul class="law-list">
          <li>Controls pollution affecting wildlife</li>
          <li>Sets environmental quality standards</li>
          <li>Regulates industrial activities near forests</li>
          <li>Up to 5 years imprisonment for violations</li>
        </ul>
      </div>
      <div class="law-card reveal">
        <div class="law-icon">🐘</div>
        <div class="law-title">Project Tiger (1973)</div>
        <div class="law-desc">India's most celebrated conservation initiative, launched to protect the dwindling tiger population. Now covers 54 Tiger Reserves across India.</div>
        <ul class="law-list">
          <li>54 Tiger Reserves notified</li>
          <li>Core and buffer zone management</li>
          <li>Village relocation programmes</li>
          <li>Tiger census every 4 years</li>
        </ul>
      </div>
      <div class="law-card reveal">
        <div class="law-icon">🚢</div>
        <div class="law-title">CITES Membership</div>
        <div class="law-desc">India is a signatory to CITES (Convention on International Trade in Endangered Species), which regulates international trade in wildlife products.</div>
        <ul class="law-list">
          <li>Controls cross-border wildlife trade</li>
          <li>Tiger, leopard products strictly banned</li>
          <li>Ivory trade prohibition</li>
          <li>Permits required for any wildlife export</li>
        </ul>
      </div>
      <div class="law-card reveal">
        <div class="law-icon">🏛️</div>
        <div class="law-title">Biological Diversity Act, 2002</div>
        <div class="law-desc">Regulates access to India's biological resources and associated traditional knowledge to ensure fair and equitable sharing of benefits.</div>
        <ul class="law-list">
          <li>Protects India's biodiversity</li>
          <li>National Biodiversity Authority established</li>
          <li>Biodiversity Management Committees at local level</li>
          <li>Penalty up to ₹1 crore for violations</li>
        </ul>
      </div>
    </div>

    <!-- Penalty Table -->
    <div class="reveal" style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:3rem;">
      <div style="padding:1.5rem 2rem;border-bottom:1px solid var(--card-border);">
        <h3 style="font-size:1.1rem;font-weight:700;">⚠️ Penalties for Wildlife Crimes</h3>
        <p style="font-size:.85rem;color:var(--text-muted);margin-top:.3rem;">Under the Wildlife Protection Act (Amendment 2022)</p>
      </div>
      <div style="overflow-x:auto;">
        <table class="penalty-table">
          <thead>
            <tr>
              <th>Offence</th>
              <th>Imprisonment</th>
              <th>Fine</th>
              <th>Schedule</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Hunting Schedule I species (Tiger, Leopard, Elephant)</td>
              <td><span class="badge badge-red">3–7 years</span></td>
              <td>₹25,000–₹1 Lakh</td>
              <td>Schedule I</td>
            </tr>
            <tr>
              <td>Poaching any protected animal</td>
              <td><span class="badge badge-red">3–7 years</span></td>
              <td>₹10,000–₹25,000</td>
              <td>All Schedules</td>
            </tr>
            <tr>
              <td>Wildlife trafficking / trade</td>
              <td><span class="badge badge-red">3–7 years</span></td>
              <td>₹25,000+</td>
              <td>Schedule I & II</td>
            </tr>
            <tr>
              <td>Possession of trophy/ivory</td>
              <td><span class="badge badge-yellow">Up to 3 years</span></td>
              <td>₹10,000+</td>
              <td>All Schedules</td>
            </tr>
            <tr>
              <td>Destruction of Protected Area</td>
              <td><span class="badge badge-yellow">Up to 3 years</span></td>
              <td>₹25,000</td>
              <td>Protected Areas</td>
            </tr>
            <tr>
              <td>Illegal logging in Reserved Forest</td>
              <td><span class="badge badge-yellow">Up to 2 years</span></td>
              <td>₹10,000+</td>
              <td>Forest Act, 1980</td>
            </tr>
            <tr>
              <td>Encroachment on forest land</td>
              <td><span class="badge badge-blue">Up to 6 months</span></td>
              <td>₹5,000</td>
              <td>Forest Act, 1980</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- How to Report -->
    <div class="cta-section reveal">
      <span style="font-size:2.5rem;">🚨</span>
      <h2>Witnessed a Wildlife Crime?</h2>
      <p>Don't be a silent witness. Report illegal hunting, trafficking, or habitat destruction. Your report is confidential and helps protect our wildlife.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;position:relative;z-index:1;margin-top:1rem;">
        <a href="/wildlife_website/report.php" class="btn btn-accent">File a Report</a>
        <a href="tel:18002008888" class="btn btn-outline">📞 Call Anti-Poaching Helpline</a>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
