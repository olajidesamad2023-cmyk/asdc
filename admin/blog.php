<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Blog Posts';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([(int) $_GET['delete']]);
    header('Location: blog.php?deleted=1');
    exit;
}

$items = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
include __DIR__ . '/includes/admin-header.php';
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Post deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Post saved.</div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>All Blog Posts</h3>
    <a href="blog-form.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Post</a>
  </div>
  <?php if ($items): ?>
  <table>
    <thead><tr><th>Title</th><th>Author</th><th>Published</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $p): ?>
      <tr>
        <td><b><?= e($p['title']) ?></b></td>
        <td><?= e($p['author']) ?></td>
        <td><?= $p['is_published'] ? '<span class="badge badge-replied">Published</span>' : '<span class="badge badge-new">Draft</span>' ?></td>
        <td><?= e(format_date($p['created_at'])) ?></td>
        <td>
          <div class="row-actions">
            <a href="blog-form.php?id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="../blog-single.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" class="btn btn-ghost btn-sm">View</a>
            <a href="blog.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this post permanently?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-newspaper"></i>No blog posts yet. Click "Add Post" to publish your first article.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
