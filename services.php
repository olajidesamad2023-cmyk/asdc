<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Our Services | ' . SITE_NAME;
$pageDescription = 'Website development, mobile apps, software, branding, digital marketing, SEO and more — explore the full range of services offered by AbdulSomod Digital Concepts.';
$currentPage = 'services';

$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Services</div>
    <h1>Our Services</h1>
    <p>End-to-end digital services for startups, schools, NGOs, retail businesses and enterprises alike.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="services-grid">
      <?php foreach ($services as $s): ?>
      <div class="service-card" id="<?= e($s['slug']) ?>">
        <div class="ic"><i class="<?= e($s['icon']) ?>"></i></div>
        <h3><?= e($s['title']) ?></h3>
        <p><?= e($s['description'] ?: $s['short_desc']) ?></p>
        <ul><?php foreach (tags_to_array($s['tags']) as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endforeach; ?>
      <?php if (!$services): ?>
        <p>Services will appear here once added from the admin dashboard.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="cta-band">
      <h2>Not Sure Which Service You Need?</h2>
      <p>Tell us about your business and we'll recommend the right starting point.</p>
      <div class="hero-cta">
        <a href="<?= asset('contact.php') ?>" class="btn btn-primary"><i class="fa-solid fa-file-invoice-dollar"></i> Get a Custom Quote</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
