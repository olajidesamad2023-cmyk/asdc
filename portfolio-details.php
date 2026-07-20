<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    $pageTitle = 'Project Not Found | ' . SITE_NAME;
    $currentPage = 'portfolio';
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container" style="text-align:center;">
            <h2>Project Not Found</h2>
            <p style="margin-top:12px;">This case study may have been removed or the link is incorrect.</p>
            <a href="' . asset('portfolio.php') . '" class="btn btn-primary" style="margin-top:24px;">Back to Portfolio</a>
          </div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = e($item['title']) . ' | Portfolio | ' . SITE_NAME;
$pageDescription = $item['short_desc'];
$currentPage = 'portfolio';

$related = $pdo->prepare("SELECT * FROM portfolio WHERE category = ? AND id != ? ORDER BY sort_order ASC LIMIT 3");
$related->execute([$item['category'], $item['id']]);
$relatedItems = $related->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i><a href="<?= asset('portfolio.php') ?>">Portfolio</a><i class="fa-solid fa-chevron-right"></i><?= e($item['title']) ?></div>
    <h1><?= e($item['title']) ?></h1>
    <p><?= e($item['short_desc']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="max-width:820px;margin:0 auto;">
      <?php if ($item['image_url']): ?>
        <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['title']) ?>" style="border-radius:18px;margin-bottom:40px;box-shadow:var(--shadow);">
      <?php endif; ?>

      <?php if ($item['client_name']): ?>
        <p style="font-size:13px;font-weight:700;color:var(--royal-blue);text-transform:uppercase;letter-spacing:.05em;margin-bottom:30px;">Client: <?= e($item['client_name']) ?> &middot; Category: <?= e(ucfirst($item['category'])) ?></p>
      <?php endif; ?>

      <div class="mission-vision">
        <div class="mv-card"><i class="fa-solid fa-triangle-exclamation"></i><h4>The Challenge</h4><p><?= e($item['challenge']) ?></p></div>
        <div class="mv-card"><i class="fa-solid fa-lightbulb"></i><h4>Our Solution</h4><p><?= e($item['solution']) ?></p></div>
      </div>
      <div class="mv-card" style="margin-top:20px;"><i class="fa-solid fa-chart-line"></i><h4>The Results</h4><p><?= e($item['results']) ?></p></div>

      <div style="margin-top:44px;">
        <a href="<?= asset('portfolio.php') ?>" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Back to Portfolio</a>
        <a href="<?= asset('contact.php') ?>" class="btn btn-primary">Start a Similar Project</a>
      </div>
    </div>
  </div>
</section>

<?php if ($relatedItems): ?>
<section class="section" style="background:var(--panel);padding-top:0;">
  <div class="container">
    <div class="section-head center"><h2>Related Projects</h2></div>
    <div class="portfolio-grid">
      <?php foreach ($relatedItems as $r): ?>
      <div class="pf-card">
        <div class="pf-thumb" style="background:var(--deep-blue);"><span><?= e($r['category']) ?></span><i class="fa-solid fa-diagram-project"></i></div>
        <div class="pf-body">
          <h4><?= e($r['title']) ?></h4>
          <p><?= e($r['short_desc']) ?></p>
          <a class="more" href="<?= asset('portfolio-details.php?slug=' . urlencode($r['slug'])) ?>">View Case Study <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
