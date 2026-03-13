<?php
require_once 'config/db.php';
$pageTitle       = 'Wildlife Safety Tips — WildGuard';
$pageDescription = 'Essential wildlife safety tips and guidelines for encounters with wild animals. Stay safe and protect wildlife.';
include 'includes/header.php';
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Safety Tips</span>
  </div>
  <h1>🛡️ Wildlife Safety Tips</h1>
  <p>Essential guidelines that keep both you and wildlife safe. Knowledge saves lives — human and animal.</p>
</div>

<section class="section">
  <div class="container">

    <!-- Filter buttons -->
    <div style="display:flex;justify-content:center;gap:.7rem;flex-wrap:wrap;margin-bottom:2.5rem;" class="reveal">
      <button class="btn btn-primary btn-sm" data-filter-btn="all">All Tips</button>
      <button class="btn btn-outline btn-sm" data-filter-btn="encounter">🐅 Wildlife Encounters</button>
      <button class="btn btn-outline btn-sm" data-filter-btn="forest">🌲 Forest Safety</button>
      <button class="btn btn-outline btn-sm" data-filter-btn="reporting">📢 Reporting</button>
      <button class="btn btn-outline btn-sm" data-filter-btn="habitat">🌿 Habitat</button>
    </div>

    <div class="grid-3 stagger-children">
      <?php
      $tips = [
        ['icon'=>'📏','title'=>'Maintain Safe Distance','desc'=>'Always stay at least 50 metres from wild animals in the open. In a safari vehicle, follow guide instructions. Never leave the vehicle when near dangerous animals.','cat'=>'encounter'],
        ['icon'=>'🍎','title'=>'Never Feed Wildlife','desc'=>'Feeding wild animals disrupts their natural foraging behaviour, causes dependency on humans, and creates dangerous animals that must be relocated or culled.','cat'=>'encounter'],
        ['icon'=>'📱','title'=>'Contact Authorities','desc'=>'If you encounter an injured, distressed, or threatening animal, immediately call the Forest Department (1800-11-2021) or use WildGuard to file a report.','cat'=>'reporting'],
        ['icon'=>'🔇','title'=>'Minimize Noise','desc'=>'Loud noises, music, and shouting disturb wildlife and can cause aggressive reactions. Maintain quiet in forest areas and near animal habitats.','cat'=>'forest'],
        ['icon'=>'🗑️','title'=>'No Littering','desc'=>'Never dispose of plastic, glass, or waste in forests or near water bodies. Animals ingest plastic and die. Always carry your waste back.','cat'=>'habitat'],
        ['icon'=>'📷','title'=>'Responsible Photography','desc'=>'Never use flash photography near animals. Never use drones without permits. Don\'t make noises or throw objects to get an animal\'s attention.','cat'=>'encounter'],
        ['icon'=>'🏕️','title'=>'Campfire Safety','desc'=>'Use designated fire pits only. Extinguish fires completely before sleeping. Uncontrolled campfires can devastate thousands of acres of habitat.','cat'=>'forest'],
        ['icon'=>'🚗','title'=>'Drive Carefully in Forest Zones','desc'=>'Slow down in forest areas especially at dawn and dusk. Animals crossing roads are a leading cause of human-wildlife conflict and road kills.','cat'=>'forest'],
        ['icon'=>'🐘','title'=>'If Confronted by Elephant','desc'=>'Stay calm and back away slowly without eye contact. Do not run. Seek shelter behind large trees. Never get between a mother and calf.','cat'=>'encounter'],
        ['icon'=>'🐆','title'=>'If You Encounter a Leopard','desc'=>'Stand tall, make yourself look bigger, speak in a firm voice. Back away slowly without turning your back. Do not crouch or bend over.','cat'=>'encounter'],
        ['icon'=>'🐍','title'=>'Snake Encounter Safety','desc'=>'Most snakebites occur when people accidentally step on snakes. Wear closed shoes, use a flashlight at night, watch where you step and place your hands.','cat'=>'encounter'],
        ['icon'=>'🌊','title'=>'Waterhole & River Safety','desc'=>'Many dangerous animals such as crocodiles, hippos, and elephants visit waterholes. Keep a safe distance and never swim in unknown jungle rivers.','cat'=>'forest'],
        ['icon'=>'🏷️','title'=>'Report Illegal Traps','desc'=>'If you find snares, traps, or hunting equipment in a forest, do NOT approach or touch them. Mark the GPS location and report immediately to authorities.','cat'=>'reporting'],
        ['icon'=>'🌱','title'=>'Do Not Pick Plants or Destroy Vegetation','desc'=>'Forest plants are critical habitat components. Picking plants, breaking branches, or damaging vegetation reduces food and shelter for animals.','cat'=>'habitat'],
        ['icon'=>'🤝','title'=>'Support Local Communities','desc'=>'Indigenous communities are the best wildlife protectors. Support eco-tourism, buy local produce, and engage respectfully with forest communities.','cat'=>'habitat'],
      ];
      foreach ($tips as $tip):
      ?>
      <div class="tip-card reveal" data-category="<?= h($tip['cat']) ?>">
        <div class="tip-icon"><?= $tip['icon'] ?></div>
        <div class="tip-title"><?= h($tip['title']) ?></div>
        <div class="tip-desc"><?= h($tip['desc']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Emergency Numbers -->
    <div class="reveal" style="margin-top:3.5rem;background:rgba(231,76,60,0.08);border:1px solid rgba(231,76,60,0.25);border-radius:var(--radius-lg);padding:2rem;">
      <h3 style="font-size:1.15rem;font-weight:700;color:#e74c3c;margin-bottom:1.4rem;">🆘 Emergency Wildlife Contacts</h3>
      <div class="grid-4">
        <?php $contacts = [
          ['🌲','Forest Department','1800-11-2021'],
          ['🐯','Wildlife Helpline','9999-628-226'],
          ['🚫','Anti-Poaching','1800-200-8888'],
          ['🐾','PETA India','1800-200-3869'],
        ]; foreach ($contacts as $c): ?>
        <div style="background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-md);padding:1.2rem;text-align:center;">
          <div style="font-size:2rem;margin-bottom:.5rem;"><?= $c[0] ?></div>
          <div style="font-size:.85rem;font-weight:700;color:var(--text-main);margin-bottom:.3rem;"><?= h($c[1]) ?></div>
          <div style="font-size:.9rem;color:var(--accent);font-weight:700;"><?= h($c[2]) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
