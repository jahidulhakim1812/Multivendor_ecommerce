<?php
require_once '../config.php';
require_role('admin');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Your session expired. Reload the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if (!in_array($action, ['add_category', 'update_category'], true)
            || ($action === 'update_category' && $id < 1)) {
            $error = 'The category request is invalid.';
        } elseif (!preg_match('/^.{1,80}$/us', $name)) {
            $error = 'Enter a category name of 1 to 80 characters.';
        } else {
            $duplicate = $conn->prepare('SELECT id FROM categories WHERE name = ? AND id <> ? LIMIT 1');
            $duplicate->bind_param('si', $name, $id);
            $duplicate->execute();
            if ($duplicate->get_result()->fetch_assoc()) {
                $error = 'A category with that name already exists.';
            } else {
                try {
                    if ($action === 'add_category') {
                        $image = upload_managed_image('image', 'category_');
                        if (!$image) {
                            throw new RuntimeException('Please choose a category image.');
                        }
                        $stmt = $conn->prepare('INSERT INTO categories (name, image) VALUES (?, ?)');
                        $stmt->bind_param('ss', $name, $image);
                    } else {
                        $current = $conn->prepare('SELECT image FROM categories WHERE id = ?');
                        $current->bind_param('i', $id);
                        $current->execute();
                        $category = $current->get_result()->fetch_assoc();
                        if (!$category) {
                            throw new RuntimeException('That category no longer exists.');
                        }
                        $image = upload_managed_image('image', 'category_') ?: $category['image'];
                        $stmt = $conn->prepare('UPDATE categories SET name = ?, image = ? WHERE id = ?');
                        $stmt->bind_param('ssi', $name, $image, $id);
                    }
                    $stmt->execute();
                    header('Location: categories.php?saved=1');
                    exit;
                } catch (RuntimeException $exception) {
                    $error = $exception->getMessage();
                }
            }
        }
    }
}

$categories = $conn->query('SELECT id, name, image FROM categories ORDER BY name');
include '../includes/header.php';
?>
<main class="admin-page">
<div class="admin-page-header">
  <div>
    <span class="admin-eyebrow">STOREFRONT CONTENT</span>
    <h1>Categories</h1>
    <p>Add and maintain the categories and images displayed on your homepage.</p>
  </div>
  <a class="admin-back-link" href="dashboard.php">← Back to overview</a>
</div>
<?php if (isset($_GET['saved'])): ?><div class="alert success">Category saved.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<form class="box admin-form" method="post" enctype="multipart/form-data">
  <div class="admin-card-heading"><div><span class="admin-eyebrow">NEW CATEGORY</span><h2>Add a category</h2></div></div>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="add_category">
  <label for="new-category-name">Category name</label>
  <input id="new-category-name" name="name" maxlength="80" required>
  <label for="new-category-image">Category image (JPG, PNG, GIF or WebP; max 5 MB)</label>
  <input id="new-category-image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp" required>
  <button class="btn" type="submit">Add Category</button>
</form>

<div class="admin-section-heading admin-section-title">
  <div><span class="admin-eyebrow">HOMEPAGE TAXONOMY</span><h2>Existing categories</h2></div>
  <span class="admin-section-count"><?= $categories->num_rows ?> categories</span>
</div>
<div class="admin-table-wrap">
  <table class="admin-data-table admin-category-table">
    <thead><tr><th>Image</th><th>Category</th><th>Replace image</th><th>Action</th></tr></thead>
    <tbody>
    <?php if ($categories->num_rows === 0): ?>
    <tr><td colspan="4" class="admin-empty-cell">No categories have been created yet.</td></tr>
    <?php endif; ?>
    <?php while ($category = $categories->fetch_assoc()): ?>
    <tr>
      <td colspan="4">
        <form class="admin-category-edit" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="update_category">
          <input type="hidden" name="id" value="<?= (int)$category['id'] ?>">
          <?php if ($category['image']): ?>
            <img class="admin-image-preview" src="<?= BASE ?>/uploads/<?= rawurlencode($category['image']) ?>" alt="<?= e($category['name']) ?>">
          <?php else: ?>
            <span class="muted">No image</span>
          <?php endif; ?>
          <label class="sr-only" for="category-name-<?= (int)$category['id'] ?>">Category name</label>
          <input id="category-name-<?= (int)$category['id'] ?>" name="name" value="<?= e($category['name']) ?>" maxlength="80" required>
          <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp" aria-label="Replace category image">
          <button class="btn" type="submit">Save</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</main>
<?php include '../includes/footer.php'; ?>
