<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$item = ['client_name'=>'','client_role'=>'','message'=>'','rating'=>5,'sort_order'=>0,'is_active'=>1];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $item = $found; $isEdit = true; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['client_name'] = trim($_POST['client_name'] ?? '');
    $item['client_role'] = trim($_POST['client_role'] ?? '');
    $item['message']     = trim($_POST['message'] ?? '');
    $item['rating']      = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
    $item['sort_order']  = (int) ($_POST['sort_order'] ?? 0);
    $item['is_active']   = isset($_POST['is_active']) ? 1 : 0;

    if ($item['client_name'] === '') $errors[] = 'Client name is required.';
    if ($item['message'] === '') $errors[] = 'Testimonial message is required.';

    if (!$errors) {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE testimonials SET client_name=?,client_role=?,message=?,rating=?,sort_order=?,is_active=? WHERE id=?");
            $stmt->execute([$item['client_name'],$item['client_role'],$item['message'],$item['rating'],$item['sort_order'],$item['is_active'],$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO testimonials (client_name,client_role,message,rating,sort_order,is_active) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$item['client_name'],$item['client_role'],$item['message'],$item['rating'],$item['sort_order'],$item['is_active']]);
        }
        header('Location: testimonials.php?saved=1');
        exit;
    }
}

$adminPageTitle = $isEdit ? 'Edit Testimonial' : 'Add Testimonial';
include __DIR__ . '/includes/admin-header.php';
?>
<a href="testimonials.php" class="btn btn-ghost btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back to Testimonials</a>

<?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="panel">
  <form method="post">
    <div class="form-grid">
      <div class="field"><label>Client Name</label><input type="text" name="client_name" required value="<?= e($item['client_name']) ?>"></div>
      <div class="field"><label>Client Role / Company</label><input type="text" name="client_role" value="<?= e($item['client_role']) ?>"></div>
      <div class="field full"><label>Testimonial Message</label><textarea name="message" required><?= e($item['message']) ?></textarea></div>
      <div class="field">
        <label>Rating</label>
        <select name="rating">
          <?php for ($r=5;$r>=1;$r--): ?><option value="<?= $r ?>" <?= $item['rating']==$r?'selected':'' ?>><?= $r ?> Star<?= $r>1?'s':'' ?></option><?php endfor; ?>
        </select>
      </div>
      <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="<?= e($item['sort_order']) ?>"></div>
      <div class="field" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" name="is_active" id="is_active" style="width:auto;" <?= $item['is_active']?'checked':'' ?>>
        <label for="is_active" style="margin:0;">Show this testimonial on the website</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Testimonial</button>
  </form>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
