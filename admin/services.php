<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Services';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([(int) $_GET['delete']]);
    header('Location: services.php?deleted=1');
    exit;
}

$items = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC")->fetchAll();
include __DIR__ . '/includes/admin-header.php';
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Service deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Service saved.</div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>All Services</h3>
    <a href="services-form.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Service</a>
  </div>
  <?php if ($items): ?>
  <table>
    <thead><tr><th>Title</th><th>Short Description</th><th>Active</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $s): ?>
      <tr>
        <td><i class="<?= e($s['icon']) ?>" style="color:var(--royal-blue);margin-right:8px;"></i><b><?= e($s['title']) ?></b></td>
        <td><?= e($s['short_desc']) ?></td>
        <td><?= $s['is_active'] ? '<span class="badge badge-replied">Active</span>' : '<span class="badge badge-new">Hidden</span>' ?></td>
        <td>
          <div class="row-actions">
            <a href="services-form.php?id=<?= $s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="services.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this service permanently?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-layer-group"></i>No services yet. Click "Add Service" to create your first one.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
