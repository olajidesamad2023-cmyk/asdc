<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$item = ['title'=>'','slug'=>'','category'=>'website','image_url'=>'','short_desc'=>'','challenge'=>'','solution'=>'','results'=>'','client_name'=>'','is_featured'=>0,'sort_order'=>0];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $item = $found; $isEdit = true; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['title']       = trim($_POST['title'] ?? '');
    $item['category']    = trim($_POST['category'] ?? 'website');
    $item['image_url']   = trim($_POST['image_url'] ?? '');
    $item['short_desc']  = trim($_POST['short_desc'] ?? '');
    $item['challenge']   = trim($_POST['challenge'] ?? '');
    $item['solution']    = trim($_POST['solution'] ?? '');
    $item['results']     = trim($_POST['results'] ?? '');
    $item['client_name'] = trim($_POST['client_name'] ?? '');
    $item['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $item['sort_order']  = (int) ($_POST['sort_order'] ?? 0);
    $slugInput           = trim($_POST['slug'] ?? '');
    $item['slug']        = $slugInput !== '' ? slugify($slugInput) : slugify($item['title']);

    if ($item['title'] === '') $errors[] = 'Title is required.';
    if ($item['slug'] === '') $errors[] = 'Could not generate a URL slug from the title.';

    if (!$errors) {
        // ensure slug uniqueness
        $checkSql = "SELECT id FROM portfolio WHERE slug = ?" . ($isEdit ? " AND id != ?" : "");
        $checkParams = $isEdit ? [$item['slug'], $id] : [$item['slug']];
        $check = $pdo->prepare($checkSql);
        $check->execute($checkParams);
        if ($check->fetch()) {
            $item['slug'] .= '-' . substr(md5(uniqid()), 0, 5);
        }

        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE portfolio SET title=?,slug=?,category=?,image_url=?,short_desc=?,challenge=?,solution=?,results=?,client_name=?,is_featured=?,sort_order=? WHERE id=?");
            $stmt->execute([$item['title'],$item['slug'],$item['category'],$item['image_url'],$item['short_desc'],$item['challenge'],$item['solution'],$item['results'],$item['client_name'],$item['is_featured'],$item['sort_order'],$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO portfolio (title,slug,category,image_url,short_desc,challenge,solution,results,client_name,is_featured,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$item['title'],$item['slug'],$item['category'],$item['image_url'],$item['short_desc'],$item['challenge'],$item['solution'],$item['results'],$item['client_name'],$item['is_featured'],$item['sort_order']]);
        }
        header('Location: portfolio.php?saved=1');
        exit;
    }
}

$adminPageTitle = $isEdit ? 'Edit Project' : 'Add Project';
include __DIR__ . '/includes/admin-header.php';
?>
<a href="portfolio.php" class="btn btn-ghost btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back to Portfolio</a>

<?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="panel">
  <form method="post">
    <div class="form-grid">
      <div class="field"><label>Project Title</label><input type="text" name="title" required value="<?= e($item['title']) ?>"></div>
      <div class="field"><label>URL Slug (optional — auto-generated if left blank)</label><input type="text" name="slug" value="<?= e($item['slug']) ?>" placeholder="e.g. greenfield-academy-website"></div>
      <div class="field">
        <label>Category</label>
        <select name="category">
          <?php foreach (['website'=>'Website','app'=>'Mobile App','branding'=>'Branding','graphic'=>'Graphic Design','software'=>'Software','ui'=>'UI Design'] as $val=>$label): ?>
            <option value="<?= $val ?>" <?= $item['category']===$val?'selected':'' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Client Name</label><input type="text" name="client_name" value="<?= e($item['client_name']) ?>"></div>
      <div class="field full"><label>Image URL (optional)</label><input type="text" name="image_url" value="<?= e($item['image_url']) ?>" placeholder="https://..."></div>
      <div class="field full"><label>Short Description</label><input type="text" name="short_desc" value="<?= e($item['short_desc']) ?>"></div>
      <div class="field full"><label>Challenge</label><textarea name="challenge"><?= e($item['challenge']) ?></textarea></div>
      <div class="field full"><label>Solution</label><textarea name="solution"><?= e($item['solution']) ?></textarea></div>
      <div class="field full"><label>Results</label><textarea name="results"><?= e($item['results']) ?></textarea></div>
      <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="<?= e($item['sort_order']) ?>"></div>
      <div class="field" style="display:flex;align-items:center;gap:10px;margin-top:26px;">
        <input type="checkbox" name="is_featured" id="is_featured" style="width:auto;" <?= $item['is_featured']?'checked':'' ?>>
        <label for="is_featured" style="margin:0;">Feature this project on the homepage</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Project</button>
  </form>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
