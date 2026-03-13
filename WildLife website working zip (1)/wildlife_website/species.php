<?php
require_once 'config/db.php';
$pageTitle       = 'Wildlife Species — India\'s Biodiversity';
$pageDescription = 'Learn about India\'s incredible wildlife species including Bengal Tiger, Asian Elephant, Indian Leopard and more.';
include 'includes/header.php';

$species = [
  [
    'name'         => 'Bengal Tiger',
    'latin'        => 'Panthera tigris tigris',
    'image'        => 'images/tiger_1773248948516.png',
    'description'  => 'The Bengal Tiger is India\'s national animal and the world\'s most numerous tiger subspecies. A symbol of power and grace, tigers play a vital role as apex predators in forest ecosystems.',
    'habitat'      => 'Dense rainforests, grasslands, and mangroves of the Indian subcontinent',
    'status'       => 'Endangered',
    'status_class' => 'endangered',
    'population'   => '~3,160',
    'threat'       => 'Poaching, habitat loss',
  ],
  [
    'name'         => 'Asian Elephant',
    'latin'        => 'Elephas maximus',
    'image'        => 'images/elephant_1773248966283.png',
    'description'  => 'Asian Elephants are the continent\'s largest land animals. Revered in Indian culture, they are highly intelligent with complex social structures and renowned memory.',
    'habitat'      => 'Tropical and subtropical forests of South and Southeast Asia',
    'status'       => 'Endangered',
    'status_class' => 'endangered',
    'population'   => '~27,000',
    'threat'       => 'Habitat fragmentation, human-wildlife conflict',
  ],
  [
    'name'         => 'Indian Leopard',
    'latin'        => 'Panthera pardus fusca',
    'image'        => 'images/leopard_1773248983449.png',
    'description'  => 'The Indian Leopard is a versatile and adaptable predator found across a wide range of habitats. Known for incredible strength and stealth, they can drag prey twice their weight into trees.',
    'habitat'      => 'Forests, grasslands, semi-desert areas across India',
    'status'       => 'Vulnerable',
    'status_class' => 'vulnerable',
    'population'   => '~12,000–14,000',
    'threat'       => 'Poaching for skin and bones, retaliatory killings',
  ],
  [
    'name'         => 'Peacock',
    'latin'        => 'Pavo cristatus',
    'image'        => 'images/peacock_1773249004822.png',
    'description'  => 'India\'s national bird, the Indian Peacock is renowned for the male\'s spectacular iridescent plumage tail featuring distinctive eye-like markings displayed in elaborate courtship dances.',
    'habitat'      => 'Open forests, farmlands across the Indian subcontinent',
    'status'       => 'Least Concern',
    'status_class' => 'least-concern',
    'population'   => 'Stable (~100,000)',
    'threat'       => 'Illegal killing, habitat loss',
  ],
  [
    'name'         => 'Blackbuck',
    'latin'        => 'Antilope cervicapra',
    'image'        => 'images/blackbuck_1773249037040.png',
    'description'  => 'The Blackbuck is one of the fastest animals on Earth, capable of speeds up to 80 km/h. The males have distinctive spiraling horns and striking black-and-white coloration.',
    'habitat'      => 'Open grasslands and scrublands of India and Nepal',
    'status'       => 'Near Threatened',
    'status_class' => 'near-threatened',
    'population'   => '~50,000',
    'threat'       => 'Poaching, habitat conversion to agriculture',
  ],
  [
    'name'         => 'Indian Rhinoceros',
    'latin'        => 'Rhinoceros unicornis',
    'image'        => 'images/rhino_1773249054593.png',
    'description'  => 'The greater one-horned rhinoceros is a conservation success story. Numbers have risen from fewer than 200 in the early 1900s to over 4,000 today due to protection efforts.',
    'habitat'      => 'Alluvial grasslands and forests of Assam, India and Nepal',
    'status'       => 'Vulnerable',
    'status_class' => 'vulnerable',
    'population'   => '~4,000',
    'threat'       => 'Poaching for horn, habitat loss',
  ],
];
?>

<div class="page-hero">
  <div class="breadcrumb">
    <a href="/wildlife_website/index.php">Home</a> › <span>Species</span>
  </div>
  <h1>🦁 Wildlife Species of India</h1>
  <p>Discover the magnificent animals that share our planet — learn their stories, habitats, and conservation status.</p>
</div>

<section class="section">
  <div class="container">
    <div class="search-wrap reveal">
      <span class="search-icon">🔍</span>
      <input type="text" id="speciesSearch" placeholder="Search species by name…" autocomplete="off">
    </div>

    <div class="grid-3 stagger-children">
      <?php foreach ($species as $sp): ?>
      <div class="species-card reveal" data-name="<?= h(strtolower($sp['name'])) ?>">
        <img class="species-img"
             src="/wildlife_website/<?= h($sp['image']) ?>"
             alt="<?= h($sp['name']) ?>"
             onerror="this.src='/wildlife_website/images/placeholder.jpg'">
        <div class="species-body">
          <div class="species-name"><?= h($sp['name']) ?></div>
          <div class="species-latin"><?= h($sp['latin']) ?></div>
          <div class="species-desc"><?= h($sp['description']) ?></div>
          <div class="species-meta">
            <div class="meta-row">
              🏠 <strong>Habitat:</strong> <?= h($sp['habitat']) ?>
            </div>
            <div class="meta-row">
              👥 <strong>Population:</strong> <?= h($sp['population']) ?>
            </div>
            <div class="meta-row">
              ⚠️ <strong>Threat:</strong> <?= h($sp['threat']) ?>
            </div>
            <div class="meta-row">
              📋 <strong>Status:</strong>
              <span class="conservation <?= h($sp['status_class']) ?>"><?= h($sp['status']) ?></span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Conservation Status Key -->
    <div class="reveal" style="margin-top:3rem;background:var(--card-bg);border:1px solid var(--card-border);border-radius:var(--radius-lg);padding:1.8rem;">
      <h3 style="font-size:1rem;font-weight:700;margin-bottom:1.2rem;">🔑 IUCN Conservation Status Key</h3>
      <div style="display:flex;flex-wrap:wrap;gap:1rem;">
        <span class="conservation critical">Critically Endangered</span>
        <span class="conservation endangered">Endangered</span>
        <span class="conservation vulnerable">Vulnerable</span>
        <span class="conservation near-threatened">Near Threatened</span>
        <span class="conservation least-concern">Least Concern</span>
      </div>
      <p style="font-size:.8rem;color:var(--text-muted);margin-top:1rem;">Source: IUCN Red List of Threatened Species. Data updated periodically.</p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
