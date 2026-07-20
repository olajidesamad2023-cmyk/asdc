<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Blog | ' . SITE_NAME;
$pageDescription = 'Practical articles on websites, apps, branding, SEO and digital growth from the AbdulSomod Digital Concepts team.';
$currentPage = 'blog';

$posts = $pdo->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY created_at DESC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Blog</div>
    <h1>Insights &amp; Articles</h1>
    <p>Practical guidance on websites, apps, branding and digital growth.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="blog-grid">
      <?php foreach ($posts as $post): ?>
      <div class="blog-card">
        <div class="blog-thumb"><i class="fa-solid fa-file-lines"></i></div>
        <div class="blog-body">
          <div class="blog-date"><?= e(format_date($post['created_at'])) ?> &middot; <?= e($post['author']) ?></div>
          <h4><?= e($post['title']) ?></h4>
          <p><?= e($post['excerpt']) ?></p>
          <a class="more" href="<?= asset('blog-single.php?slug=' . urlencode($post['slug'])) ?>">Read Article <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$posts): ?>
        <p>Articles will appear here once published from the admin dashboard.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
