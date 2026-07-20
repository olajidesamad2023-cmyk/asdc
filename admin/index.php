<?php
require_once __DIR__ . '/includes/auth.php';
$adminPageTitle = 'Dashboard';

$counts = [
    'leads'        => (int) $pdo->query("SELECT COUNT(*) c FROM leads")->fetch()['c'],
    'newLeads'     => (int) $pdo->query("SELECT COUNT(*) c FROM leads WHERE status = 'new'")->fetch()['c'],
    'portfolio'    => (int) $pdo->query("SELECT COUNT(*) c FROM portfolio")->fetch()['c'],
    'services'     => (int) $pdo->query("SELECT COUNT(*) c FROM services")->fetch()['c'],
    'testimonials' => (int) $pdo->query("SELECT COUNT(*) c FROM testimonials")->fetch()['c'],
    'posts'        => (int) $pdo->query("SELECT COUNT(*) c FROM blog_posts")->fetch()['c'],
];
$recentLeads = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 6")->fetchAll();

include __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-cards">
  <div class="admin-card"><i class="fa-solid fa-inbox"></i><div class="n"><?= $counts['leads'] ?></div><div class="l">Total Leads (<?= $counts['newLeads'] ?> new)</div></div>
  <div class="admin-card"><i class="fa-solid fa-briefcase"></i><div class="n"><?= $counts['portfolio'] ?></div><div class="l">Portfolio Projects</div></div>
  <div class="admin-card"><i class="fa-solid fa-layer-group"></i><div class="n"><?= $counts['services'] ?></div><div class="l">Services</div></div>
  <div class="admin-card"><i class="fa-solid fa-comment-dots"></i><div class="n"><?= $counts['testimonials'] ?></div><div class="l">Testimonials</div></div>
  <div class="admin-card"><i class="fa-solid fa-newspaper"></i><div class="n"><?= $counts['posts'] ?></div><div class="l">Blog Posts</div></div>
</div>

<div class="panel">
  <div class="panel-head">
    <h3>Recent Leads &amp; Messages</h3>
    <a href="leads.php" class="btn btn-ghost btn-sm">View All <i class="fa-solid fa-arrow-right"></i></a>
  </div>
  <?php if ($recentLeads): ?>
  <table>
    <thead><tr><th>Name</th><th>Service</th><th>Type</th><th>Status</th><th>Date</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($recentLeads as $l): ?>
      <tr>
        <td><b><?= e($l['full_name']) ?></b><br><span style="color:var(--muted);"><?= e($l['email']) ?></span></td>
        <td><?= e($l['service_interested'] ?: '—') ?></td>
        <td><?= e(ucfirst($l['request_type'])) ?></td>
        <td><span class="badge badge-<?= e($l['status']) ?>"><?= e(ucfirst($l['status'])) ?></span></td>
        <td><?= e(format_date($l['created_at'], 'M j, Y')) ?></td>
        <td><a href="lead-view.php?id=<?= $l['id'] ?>" class="btn btn-ghost btn-sm">View</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="empty-state"><i class="fa-solid fa-inbox"></i>No leads yet. Once visitors submit the contact form, they'll show up here.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
