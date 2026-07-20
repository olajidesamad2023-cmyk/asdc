<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$item = ['title'=>'','slug'=>'','icon'=>'fa-solid fa-layer-group','short_desc'=>'','description'=>'','tags'=>'','sort_order'=>0,'is_active'=>1];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $item = $found; $isEdit = true; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['title']       = trim($_POST['title'] ?? '');
    $item['icon']        = trim($_POST['icon'] ?? 'fa-solid fa-layer-group');
    $item['short_desc']  = trim($_POST['short_desc'] ?? '');
    $item['description'] = trim($_POST['description'] ?? '');
    $item['tags']        = trim($_POST['tags'] ?? '');
    $item['sort_order']  = (int) ($_POST['sort_order'] ?? 0);
    $item['is_active']   = isset($_POST['is_active']) ? 1 : 0;
    $slugInput           = trim($_POST['slug'] ?? '');
    $item['slug']        = $slugInput !== '' ? slugify($slugInput) : slugify($item['title']);

    if ($item['title'] === '') $errors[] = 'Title is required.';

    if (!$errors) {
        $checkSql = "SELECT id FROM services WHERE slug = ?" . ($isEdit ? " AND id != ?" : "");
        $checkParams = $isEdit ? [$item['slug'], $id] : [$item['slug']];
        $check = $pdo->prepare($checkSql);
        $check->execute($checkParams);
        if ($check->fetch()) $item['slug'] .= '-' . substr(md5(uniqid()), 0, 5);

        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE services SET title=?,slug=?,icon=?,short_desc=?,description=?,tags=?,sort_order=?,is_active=? WHERE id=?");
            $stmt->execute([$item['title'],$item['slug'],$item['icon'],$item['short_desc'],$item['description'],$item['tags'],$item['sort_order'],$item['is_active'],$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO services (title,slug,icon,short_desc,description,tags,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$item['title'],$item['slug'],$item['icon'],$item['short_desc'],$item['description'],$item['tags'],$item['sort_order'],$item['is_active']]);
        }
        header('Location: services.php?saved=1');
        exit;
    }
}

$adminPageTitle = $isEdit ? 'Edit Service' : 'Add Service';
include __DIR__ . '/includes/admin-header.php';
?>
<a href="services.php" class="btn btn-ghost btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back to Services</a>

<?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="panel">
  <form method="post">
    <div class="form-grid">
      <div class="field"><label>Service Title</label><input type="text" name="title" required value="<?= e($item['title']) ?>"></div>
      <div class="field"><label>URL Slug (optional)</label><input type="text" name="slug" value="<?= e($item['slug']) ?>"></div>
      <div class="field">
        <label>Icon (Font Awesome class)</label>
        <input type="text" name="icon" value="<?= e($item['icon']) ?>" placeholder="fa-solid fa-globe">
        <div class="hint">Browse icon names at fontawesome.com/icons</div>
      </div>
      <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="<?= e($item['sort_order']) ?>"></div>
      <div class="field full"><label>Short Description (shown on homepage cards)</label><input type="text" name="short_desc" value="<?= e($item['short_desc']) ?>"></div>
      <div class="field full"><label>Full Description (shown on Services page)</label><textarea name="description"><?= e($item['description']) ?></textarea></div>
      <div class="field full"><label>Tags (comma-separated)</label><input type="text" name="tags" value="<?= e($item['tags']) ?>" placeholder="Corporate Sites, E-commerce, Landing Pages"></div>
      <div class="field" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" name="is_active" id="is_active" style="width:auto;" <?= $item['is_active']?'checked':'' ?>>
        <label for="is_active" style="margin:0;">Show this service on the website</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Service</button>
  </form>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
