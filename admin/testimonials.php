<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Testimonials';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([(int) $_GET['delete']]);
    header('Location: testimonials.php?deleted=1');
    exit;
}

$items = $pdo->query("SELECT * FROM testimonials ORDER BY sort_order ASC")->fetchAll();
include __DIR__ . '/includes/admin-header.php';
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Testimonial deleted.</div><?php endif; ?>
<?php if (isset($_GET['saved'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Testimonial saved.</div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>All Testimonials</h3>
    <a href="testimonials-form.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Testimonial</a>
  </div>
  <?php if ($items): ?>
  <table>
    <thead><tr><th>Client</th><th>Message</th><th>Rating</th><th>Active</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $t): ?>
      <tr>
        <td><b><?= e($t['client_name']) ?></b><br><span style="color:var(--muted);"><?= e($t['client_role']) ?></span></td>
        <td><?= e(excerpt_words($t['message'], 14)) ?></td>
        <td><?= str_repeat('★', (int) $t['rating']) ?></td>
        <td><?= $t['is_active'] ? '<span class="badge badge-replied">Active</span>' : '<span class="badge badge-new">Hidden</span>' ?></td>
        <td>
          <div class="row-actions">
            <a href="testimonials-form.php?id=<?= $t['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="testimonials.php?delete=<?= $t['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Delete this testimonial permanently?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-comment-dots"></i>No testimonials yet. Click "Add Testimonial" to create your first one.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
