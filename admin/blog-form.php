<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$item = ['title'=>'','slug'=>'','excerpt'=>'','content'=>'','cover_image'=>'','author'=>'ASDC Team','is_published'=>1];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) { $item = $found; $isEdit = true; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item['title']        = trim($_POST['title'] ?? '');
    $item['excerpt']      = trim($_POST['excerpt'] ?? '');
    $item['content']      = trim($_POST['content'] ?? '');
    $item['cover_image']  = trim($_POST['cover_image'] ?? '');
    $item['author']       = trim($_POST['author'] ?? 'ASDC Team');
    $item['is_published'] = isset($_POST['is_published']) ? 1 : 0;
    $slugInput            = trim($_POST['slug'] ?? '');
    $item['slug']         = $slugInput !== '' ? slugify($slugInput) : slugify($item['title']);

    if ($item['title'] === '') $errors[] = 'Title is required.';
    if ($item['content'] === '') $errors[] = 'Post content is required.';

    if (!$errors) {
        $checkSql = "SELECT id FROM blog_posts WHERE slug = ?" . ($isEdit ? " AND id != ?" : "");
        $checkParams = $isEdit ? [$item['slug'], $id] : [$item['slug']];
        $check = $pdo->prepare($checkSql);
        $check->execute($checkParams);
        if ($check->fetch()) $item['slug'] .= '-' . substr(md5(uniqid()), 0, 5);

        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE blog_posts SET title=?,slug=?,excerpt=?,content=?,cover_image=?,author=?,is_published=? WHERE id=?");
            $stmt->execute([$item['title'],$item['slug'],$item['excerpt'],$item['content'],$item['cover_image'],$item['author'],$item['is_published'],$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO blog_posts (title,slug,excerpt,content,cover_image,author,is_published) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$item['title'],$item['slug'],$item['excerpt'],$item['content'],$item['cover_image'],$item['author'],$item['is_published']]);
        }
        header('Location: blog.php?saved=1');
        exit;
    }
}

$adminPageTitle = $isEdit ? 'Edit Post' : 'Add Post';
include __DIR__ . '/includes/admin-header.php';
?>
<a href="blog.php" class="btn btn-ghost btn-sm" style="margin-bottom:20px;"><i class="fa-solid fa-arrow-left"></i> Back to Blog Posts</a>

<?php if ($errors): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e(implode(' ', $errors)) ?></div><?php endif; ?>

<div class="panel">
  <form method="post">
    <div class="form-grid">
      <div class="field full"><label>Post Title</label><input type="text" name="title" required value="<?= e($item['title']) ?>"></div>
      <div class="field"><label>URL Slug (optional)</label><input type="text" name="slug" value="<?= e($item['slug']) ?>"></div>
      <div class="field"><label>Author</label><input type="text" name="author" value="<?= e($item['author']) ?>"></div>
      <div class="field full"><label>Cover Image URL (optional)</label><input type="text" name="cover_image" value="<?= e($item['cover_image']) ?>" placeholder="https://..."></div>
      <div class="field full"><label>Excerpt (short summary shown on the blog list)</label><input type="text" name="excerpt" value="<?= e($item['excerpt']) ?>"></div>
      <div class="field full">
        <label>Post Content</label>
        <textarea name="content" required style="min-height:220px;"><?= e($item['content']) ?></textarea>
        <div class="hint">Separate paragraphs with a blank line — each will display as its own paragraph.</div>
      </div>
      <div class="field" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" name="is_published" id="is_published" style="width:auto;" <?= $item['is_published']?'checked':'' ?>>
        <label for="is_published" style="margin:0;">Publish this post on the website</label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Post</button>
  </form>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
