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

        if (isset($_POST['delete_slide']) && $id > 0) {
            $stmt = $conn->prepare('DELETE FROM homepage_slides WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            header('Location: sliders.php?saved=deleted');
            exit;
        } elseif (isset($_POST['delete_slide'])) {
            $error = 'The slide request is invalid.';
        }

        if ($error === '' && $action === 'save_slide') {
            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            $validTitle = $id === 0
                ? preg_match('/^.{1,140}$/us', $title)
                : preg_match('/^.{1,150}$/us', $title);
            if (!$validTitle) {
                $error = $id === 0
                    ? 'Enter a slide title of 1 to 140 characters.'
                    : 'Enter a slide title of 1 to 150 characters.';
            } elseif ($id < 0) {
                $error = 'The slide request is invalid.';
            } else {
                $uploadedImages = [];
                $transactionOpen = false;
                try {
                    if ($id === 0) {
                        $images = $_FILES['images'] ?? null;
                        if (!$images || !isset($images['name']) || !is_array($images['name'])) {
                            throw new RuntimeException('Please choose one or more hero slide images.');
                        }
                        $imageCount = count($images['name']);
                        if ($imageCount === 0) {
                            throw new RuntimeException('Please choose one or more hero slide images.');
                        }
                        if ($imageCount > 10) {
                            throw new RuntimeException('Upload no more than 10 hero images at a time.');
                        }
                        foreach ($images['name'] as $imageIndex => $fileName) {
                            $file = [
                                'name' => $fileName,
                                'tmp_name' => $images['tmp_name'][$imageIndex] ?? '',
                                'error' => $images['error'][$imageIndex] ?? UPLOAD_ERR_NO_FILE,
                                'size' => $images['size'][$imageIndex] ?? 0
                            ];
                            $image = upload_managed_image_file($file, 'slide_');
                            if (!$image) {
                                throw new RuntimeException('Choose an image for every selected hero slide.');
                            }
                            $uploadedImages[] = $image;
                        }

                        $conn->begin_transaction();
                        $transactionOpen = true;
                        $stmt = $conn->prepare('INSERT INTO homepage_slides (title, subtitle, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?)');
                        foreach ($uploadedImages as $imageIndex => $image) {
                            $slideTitle = $imageCount > 1 ? $title . ' (' . ($imageIndex + 1) . ')' : $title;
                            $slideOrder = $sortOrder + $imageIndex;
                            $stmt->bind_param('sssii', $slideTitle, $subtitle, $image, $slideOrder, $isActive);
                            $stmt->execute();
                        }
                        $conn->commit();
                        $transactionOpen = false;
                    } else {
                        $current = $conn->prepare('SELECT image FROM homepage_slides WHERE id = ?');
                        $current->bind_param('i', $id);
                        $current->execute();
                        $slide = $current->get_result()->fetch_assoc();
                        if (!$slide) {
                            throw new RuntimeException('That hero slide no longer exists.');
                        }
                        $image = upload_managed_image('image', 'slide_') ?: $slide['image'];
                        $stmt = $conn->prepare('UPDATE homepage_slides SET title = ?, subtitle = ?, image = ?, sort_order = ?, is_active = ? WHERE id = ?');
                        $stmt->bind_param('sssiii', $title, $subtitle, $image, $sortOrder, $isActive, $id);
                        $stmt->execute();
                    }
                    header('Location: sliders.php?saved=1');
                    exit;
                } catch (RuntimeException $exception) {
                    if ($transactionOpen) {
                        $conn->rollback();
                    }
                    foreach ($uploadedImages as $image) {
                        $path = __DIR__ . '/../uploads/' . $image;
                        if (is_file($path) && !unlink($path)) {
                            error_log('Unable to remove failed hero slide upload: ' . $path);
                        }
                    }
                    $error = $exception->getMessage();
                }
            }
        } elseif ($error === '' && $action !== 'save_slide') {
            $error = 'The slide request is invalid.';
        }
    }
}

$slides = $conn->query('SELECT id, title, subtitle, image, sort_order, is_active FROM homepage_slides ORDER BY sort_order, id');
include '../includes/header.php';
?>
<main class="admin-page">
<div class="admin-page-header">
  <div>
    <span class="admin-eyebrow">STOREFRONT CONTENT</span>
    <h1>Homepage hero</h1>
    <p>Upload slides that fill the storefront hero area. Active slides rotate automatically, and visitors can also browse them with the carousel controls.</p>
  </div>
  <a class="admin-back-link" href="dashboard.php">← Back to overview</a>
</div>
<?php if (($_GET['saved'] ?? '') === '1'): ?><div class="alert success">Slide saved.</div><?php endif; ?>
<?php if (($_GET['saved'] ?? '') === 'deleted'): ?><div class="alert success">Slide removed.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<form class="box admin-form" method="post" enctype="multipart/form-data">
  <div class="admin-card-heading"><div><span class="admin-eyebrow">NEW SLIDES</span><h2>Add hero slides</h2></div></div>
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save_slide">
  <input type="hidden" name="id" value="0">
  <label for="new-slide-title">Title</label>
  <input id="new-slide-title" name="title" maxlength="140" required>
  <label for="new-slide-subtitle">Description</label>
  <textarea id="new-slide-subtitle" name="subtitle" rows="3"></textarea>
  <label for="new-slide-image">Hero images (JPG, PNG, GIF or WebP; max 5 MB each, up to 10)</label>
  <input id="new-slide-image" type="file" name="images[]" accept=".jpg,.jpeg,.png,.gif,.webp" multiple required>
  <p class="muted">Each image becomes a separate full-width slide. Multiple images are numbered after the title; you can edit each slide below.</p>
  <label for="new-slide-order">Display order</label>
  <input id="new-slide-order" type="number" name="sort_order" value="0">
  <label class="admin-checkbox"><input type="checkbox" name="is_active" checked> Show on homepage</label>
  <button class="btn" type="submit">Add Slides</button>
</form>

<div class="admin-section-heading admin-section-title">
  <div><span class="admin-eyebrow">CAROUSEL CONTENT</span><h2>Existing slides</h2></div>
  <span class="admin-section-count"><?= $slides->num_rows ?> slides</span>
</div>
<?php if ($slides->num_rows === 0): ?>
  <p class="admin-empty-panel">No hero slides yet. The homepage will show its default hero until you add one.</p>
<?php else: ?>
<div class="admin-slide-list">
  <?php while ($slide = $slides->fetch_assoc()): ?>
    <form class="admin-slide-card" method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save_slide">
      <input type="hidden" name="id" value="<?= (int)$slide['id'] ?>">
      <img class="admin-slide-preview" src="<?= BASE ?>/uploads/<?= rawurlencode($slide['image']) ?>" alt="<?= e($slide['title']) ?>">
      <div class="admin-slide-fields">
        <label for="slide-title-<?= (int)$slide['id'] ?>">Title</label>
        <input id="slide-title-<?= (int)$slide['id'] ?>" name="title" value="<?= e($slide['title']) ?>" maxlength="150" required>
        <label for="slide-subtitle-<?= (int)$slide['id'] ?>">Description</label>
        <textarea id="slide-subtitle-<?= (int)$slide['id'] ?>" name="subtitle" rows="2"><?= e($slide['subtitle']) ?></textarea>
        <label for="slide-image-<?= (int)$slide['id'] ?>">Replace image (optional)</label>
        <input id="slide-image-<?= (int)$slide['id'] ?>" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
        <label for="slide-order-<?= (int)$slide['id'] ?>">Display order</label>
        <input id="slide-order-<?= (int)$slide['id'] ?>" type="number" name="sort_order" value="<?= (int)$slide['sort_order'] ?>">
        <label class="admin-checkbox"><input type="checkbox" name="is_active" <?= $slide['is_active'] ? 'checked' : '' ?>> Show on homepage</label>
        <div class="admin-slide-actions">
          <button class="btn" type="submit">Save Slide</button>
          <button class="btn red" type="submit" name="delete_slide" value="1" onclick="return confirm('Remove this hero slide?')">Remove</button>
        </div>
      </div>
    </form>
  <?php endwhile; ?>
</div>
<?php endif; ?>
</main>
<?php include '../includes/footer.php'; ?>
