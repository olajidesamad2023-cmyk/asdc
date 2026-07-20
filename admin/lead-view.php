<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

if (!$lead) {
    header('Location: leads.php');
    exit;
}

// Auto-mark as read the first time it's opened
if ($lead['status'] === 'new') {
    $pdo->prepare("UPDATE leads SET status = 'read' WHERE id = ?")->execute([$id]);
    $lead['status'] = 'read';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $newStatus = in_array($_POST['status'], ['new', 'read', 'replied']) ? $_POST['status'] : 'read';
    $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?")->execute([$newStatus, $id]);
    $lead['status'] = $newStatus;
}

$adminPageTitle = 'Lead Details';
include __DIR__ . '/includes/admin-header.php';
?>
<a href="leads.php" class="btn btn-ghost btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back to Leads</a>

<div class="panel">
  <div class="panel-head">
    <h3><?= e($lead['full_name']) ?></h3>
    <span class="badge badge-<?= e($lead['status']) ?>"><?= e(ucfirst($lead['status'])) ?></span>
  </div>
  <div class="form-grid">
    <div class="field"><label>Email</label><input type="text" value="<?= e($lead['email']) ?>" readonly></div>
    <div class="field"><label>Phone</label><input type="text" value="<?= e($lead['phone'] ?: '—') ?>" readonly></div>
    <div class="field"><label>Company</label><input type="text" value="<?= e($lead['company'] ?: '—') ?>" readonly></div>
    <div class="field"><label>Service Interested In</label><input type="text" value="<?= e($lead['service_interested'] ?: '—') ?>" readonly></div>
    <div class="field"><label>Budget</label><input type="text" value="<?= e($lead['budget'] ?: '—') ?>" readonly></div>
    <div class="field"><label>Request Type</label><input type="text" value="<?= e(ucfirst($lead['request_type'])) ?>" readonly></div>
    <div class="field full"><label>Message</label><textarea readonly style="min-height:140px;"><?= e($lead['message']) ?></textarea></div>
  </div>

  <form method="post" class="row-actions" style="margin-top:10px;">
    <select name="status" style="padding:11px 14px;border-radius:9px;border:1.5px solid var(--line);">
      <option value="new" <?= $lead['status']==='new'?'selected':'' ?>>New</option>
      <option value="read" <?= $lead['status']==='read'?'selected':'' ?>>Read</option>
      <option value="replied" <?= $lead['status']==='replied'?'selected':'' ?>>Replied</option>
    </select>
    <button type="submit" class="btn btn-primary">Update Status</button>
    <a href="mailto:<?= e($lead['email']) ?>" class="btn btn-ghost"><i class="fa-solid fa-envelope"></i> Reply by Email</a>
    <?php if ($lead['phone']): ?>
      <a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $lead['phone'])) ?>" target="_blank" class="btn btn-ghost"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
    <?php endif; ?>
    <a href="leads.php?delete=<?= $lead['id'] ?>" class="btn btn-danger" data-confirm="Delete this lead permanently?">Delete Lead</a>
  </form>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
