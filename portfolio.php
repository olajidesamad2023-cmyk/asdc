<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Portfolio | ' . SITE_NAME;
$pageDescription = 'Explore recent website, mobile app, branding, graphic design and software projects delivered by AbdulSomod Digital Concepts.';
$currentPage = 'portfolio';

$items = $pdo->query("SELECT * FROM portfolio ORDER BY sort_order ASC, created_at DESC")->fetchAll();

$categoryIcons = [
    'website'  => 'fa-globe',
    'app'      => 'fa-mobile-screen-button',
    'branding' => 'fa-fingerprint',
    'graphic'  => 'fa-palette',
    'software' => 'fa-desktop',
    'ui'       => 'fa-pen-ruler',
];

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Portfolio</div>
    <h1>Our Portfolio</h1>
    <p>A selection of projects across websites, apps, branding, software and design.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filters">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="website">Website</button>
      <button class="filter-btn" data-filter="app">Mobile Apps</button>
      <button class="filter-btn" data-filter="branding">Branding</button>
      <button class="filter-btn" data-filter="graphic">Graphic Design</button>
      <button class="filter-btn" data-filter="software">Software</button>
      <button class="filter-btn" data-filter="ui">UI Design</button>
    </div>
    <div class="portfolio-grid">
      <?php foreach ($items as $p):
        $icon = $categoryIcons[$p['category']] ?? 'fa-diagram-project'; ?>
      <div class="pf-card" data-category="<?= e($p['category']) ?>">
        <div class="pf-thumb" style="background:var(--royal-blue);<?= $p['image_url'] ? "background-image:url('".e($p['image_url'])."');" : '' ?>">
          <span><?= e($p['category']) ?></span><i class="fa-solid <?= e($icon) ?>"></i>
        </div>
        <div class="pf-body">
          <h4><?= e($p['title']) ?></h4>
          <p><?= e($p['short_desc']) ?></p>
          <div class="pf-meta">
            <div><b>Challenge</b><span><?= e(excerpt_words($p['challenge'], 8)) ?></span></div>
            <div><b>Solution</b><span><?= e(excerpt_words($p['solution'], 8)) ?></span></div>
          </div>
          <a class="more" href="<?= asset('portfolio-details.php?slug=' . urlencode($p['slug'])) ?>">View Case Study <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$items): ?>
        <p>Portfolio projects will appear here once added from the admin dashboard.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
