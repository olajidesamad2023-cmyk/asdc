<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1 LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $currentPage = 'blog';
    $pageTitle = 'Article Not Found | ' . SITE_NAME;
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container" style="text-align:center;">
            <h2>Article Not Found</h2>
            <p style="margin-top:12px;">This article may have been unpublished or the link is incorrect.</p>
            <a href="' . asset('blog.php') . '" class="btn btn-primary" style="margin-top:24px;">Back to Blog</a>
          </div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = e($post['title']) . ' | Blog | ' . SITE_NAME;
$pageDescription = $post['excerpt'];
$currentPage = 'blog';

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i><a href="<?= asset('blog.php') ?>">Blog</a><i class="fa-solid fa-chevron-right"></i>Article</div>
    <h1><?= e($post['title']) ?></h1>
    <p><?= e(format_date($post['created_at'], 'F j, Y')) ?> &middot; By <?= e($post['author']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="blog-single-body">
      <?php foreach (explode("\n", trim($post['content'])) as $para): if (trim($para) === '') continue; ?>
        <p><?= e($para) ?></p>
      <?php endforeach; ?>
      <div style="margin-top:44px;">
        <a href="<?= asset('blog.php') ?>" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Back to Blog</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
