<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Leads & Messages';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: leads.php?deleted=1');
    exit;
}

$statusFilter = $_GET['status'] ?? 'all';
$sql = "SELECT * FROM leads";
$params = [];
if (in_array($statusFilter, ['new', 'read', 'replied'])) {
    $sql .= " WHERE status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

include __DIR__ . '/includes/admin-header.php';
?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Lead deleted.</div><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h3>All Leads &amp; Messages</h3>
    <div class="row-actions">
      <a href="leads.php" class="btn btn-sm <?= $statusFilter==='all'?'btn-primary':'btn-ghost' ?>">All</a>
      <a href="leads.php?status=new" class="btn btn-sm <?= $statusFilter==='new'?'btn-primary':'btn-ghost' ?>">New</a>
      <a href="leads.php?status=read" class="btn btn-sm <?= $statusFilter==='read'?'btn-primary':'btn-ghost' ?>">Read</a>
      <a href="leads.php?status=replied" class="btn btn-sm <?= $statusFilter==='replied'?'btn-primary':'btn-ghost' ?>">Replied</a>
    </div>
  </div>
  <?php if ($leads): ?>
  <table>
    <thead><tr><th>Name</th><th>Contact</th><th>Service</th><th>Type</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($leads as $l): ?>
      <tr>
        <td><b><?= e($l['full_name']) ?></b><?= $l['company'] ? '<br><span style="color:var(--muted);">'.e($l['company']).'</span>' : '' ?></td>
        <td><?= e($l['email']) ?><?= $l['phone'] ? '<br>'.e($l['phone']) : '' ?></td>
        <td><?= e($l['service_interested'] ?: '—') ?></td>
        <td><?= e(ucfirst($l['request_type'])) ?></td>
        <td><span class="badge badge-<?= e($l['status']) ?>"><?= e(ucfirst($l['status'])) ?></span></td>
        <td><?= e(format_date($l['created_at'], 'M j, Y g:ia')) ?></td>
        <td>
          <div class="row-actions">
            <a href="lead-view.php?id=<?= $l['id'] ?>" class="btn btn-ghost btn-sm">View</a>
            <a href="leads.php?delete=<?= $l['id'] ?>&status=<?= e($statusFilter) ?>" class="btn btn-danger btn-sm" data-confirm="Delete this lead permanently?">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-inbox"></i>No leads found for this filter.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
