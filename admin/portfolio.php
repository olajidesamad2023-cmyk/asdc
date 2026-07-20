<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Portfolio Projects';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM portfolio WHERE id = ?")->execute([(int) $_GET['delete']]);
    header('Location: portfolio.php?deleted=1');
    exit;
}

$items = $pdo->query("SELECT * FROM portfolio ORDER BY sort_order ASC, created_at DESC")->fetchAll();
include __DIR__ . '/includes/admin-header.php';
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Project deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Project saved.</div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>All Portfolio Projects</h3>
    <a href="portfolio-form.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Project</a>
  </div>
  <?php if ($items): ?>
  <table>
    <thead><tr><th>Title</th><th>Category</th><th>Client</th><th>Featured</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $p): ?>
      <tr>
        <td><b><?= e($p['title']) ?></b></td>
        <td><?= e(ucfirst($p['category'])) ?></td>
        <td><?= e($p['client_name'] ?: '—') ?></td>
        <td><?= $p['is_featured'] ? '<span class="badge badge-replied">Yes</span>' : '—' ?></td>
        <td>
          <div class="row-actions">
            <a href="portfolio-form.php?id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="../portfolio-details.php?slug=<?= urlencode($p['slug']) ?>" target="_blank" class="btn btn-ghost btn-sm">View</a>
            <a href="portfolio.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this project permanently?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-briefcase"></i>No portfolio projects yet. Click "Add Project" to create your first one.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
