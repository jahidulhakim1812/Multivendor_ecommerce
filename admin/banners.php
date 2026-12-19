<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM banners WHERE id = ?', [(int)$_GET['edit']]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($act === 'save') {
            $title = trim($_POST['title'] ?? ''); if ($title === '') throw new RuntimeException('Title is required.');
            $cur = $id ? one('SELECT * FROM banners WHERE id = ?', [$id]) : null; $img = save_upload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], 6);
            $data = ['position' => ($_POST['position'] ?? '') === 'promo' ? 'promo' : 'hero', 'title' => $title, 'highlight' => trim($_POST['highlight'] ?? ''), 'subtitle' => trim($_POST['subtitle'] ?? ''), 'chips' => trim($_POST['chips'] ?? ''),
                'button_text' => trim($_POST['button_text'] ?? ''), 'link' => trim($_POST['link'] ?? ''), 'art' => trim($_POST['art'] ?? ''), 'bg_from' => hex_ok($_POST['bg_from'] ?? '', '#2563eb'), 'bg_to' => hex_ok($_POST['bg_to'] ?? '', '#1d4ed8'),
                'dark_text' => !empty($_POST['dark_text']) ? 1 : 0, 'sort_order' => (int)($_POST['sort_order'] ?? 0), 'active' => !empty($_POST['active']) ? 1 : 0];
            if ($img) { $data['image'] = $img; if ($cur) delete_upload($cur['image']); }
            if (!empty($_POST['remove_image']) && $cur && !$img) { delete_upload($cur['image']); $data['image'] = null; }
            $cur ? update('banners', $data, 'id = ?', [$id]) : insert('banners', $data); flash('success', 'Banner saved.');
        } elseif ($act === 'delete') { $b = one('SELECT image FROM banners WHERE id = ?', [$id]); if ($b) delete_upload($b['image']); q('DELETE FROM banners WHERE id = ?', [$id]); flash('success', 'Banner deleted.'); }
        elseif ($act === 'toggle') { q('UPDATE banners SET active = 1 - active WHERE id = ?', [$id]); }
    } catch (RuntimeException $ex) { flash('error', e($ex->getMessage())); }
    redirect('admin/banners.php');
}
$rows = all('SELECT * FROM banners ORDER BY position, sort_order, id');
$e = $edit ?: ['id' => 0, 'position' => 'hero', 'title' => '', 'highlight' => '', 'subtitle' => '', 'chips' => '', 'button_text' => 'Shop Now', 'link' => 'shop.php', 'art' => '', 'bg_from' => '#2563eb', 'bg_to' => '#1d4ed8', 'dark_text' => 0, 'sort_order' => 0, 'active' => 1, 'image' => null];
panel_header('admin', 'Banners & slider', 'banners');
?>
<div class="row g-3"><div class="col-lg-5"><div class="card-box"><h5><?= $edit ? 'Edit banner' : 'Add banner' ?></h5><form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
 <label class="form-label">Where</label><select class="form-select mb-3" name="position"><option value="hero" <?= $e['position'] === 'hero' ? 'selected' : '' ?>>Home slider (big)</option><option value="promo" <?= $e['position'] === 'promo' ? 'selected' : '' ?>>Promo banner (currently hidden on storefront)</option></select>
 <label class="form-label">Title</label><input class="form-control mb-3" name="title" value="<?= e($e['title']) ?>" required placeholder="Shop from">
 <label class="form-label">Highlighted line</label><input class="form-control mb-3" name="highlight" value="<?= e($e['highlight']) ?>" placeholder="Multiple Trusted Sellers at One Place!">
 <label class="form-label">Sub text / offer</label><input class="form-control mb-3" name="subtitle" value="<?= e($e['subtitle']) ?>" placeholder="Up to 50% OFF">
 <label class="form-label">Feature chips <span class="text-muted">(comma separated, slider only)</span></label><input class="form-control mb-3" name="chips" value="<?= e($e['chips']) ?>" placeholder="Secure Payment, Fast Delivery">
 <div class="row"><div class="col-6"><label class="form-label">Button text</label><input class="form-control mb-3" name="button_text" value="<?= e($e['button_text']) ?>"></div><div class="col-6"><label class="form-label">Button link</label><input class="form-control mb-3" name="link" value="<?= e($e['link']) ?>" placeholder="shop.php?cat=fashion"></div></div>
 <label class="form-label">Decoration icons <span class="text-muted">(up to 3 Bootstrap icon names)</span></label><input class="form-control mb-3" name="art" value="<?= e($e['art']) ?>" placeholder="bi-headphones,bi-camera,bi-smartwatch">
 <label class="form-label">Full-slide background image</label><input type="file" class="form-control mb-2" name="image" accept="image/*"><?php if ($e['image']): ?><img src="<?= e(upload_url($e['image'])) ?>" class="preview-img mb-2" alt=""><div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remove_image" id="ri" value="1"><label class="form-check-label" for="ri">Remove current image</label></div><?php endif; ?>
 <div class="row"><div class="col-4"><label class="form-label">From</label><input type="color" class="form-control form-control-color mb-3" name="bg_from" value="<?= e($e['bg_from']) ?>"></div><div class="col-4"><label class="form-label">To</label><input type="color" class="form-control form-control-color mb-3" name="bg_to" value="<?= e($e['bg_to']) ?>"></div><div class="col-4"><label class="form-label">Order</label><input type="number" class="form-control mb-3" name="sort_order" value="<?= (int)$e['sort_order'] ?>"></div></div>
 <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="dark_text" id="dt" value="1" <?= $e['dark_text'] ? 'checked' : '' ?>><label class="form-check-label" for="dt">Dark text (for light backgrounds)</label></div>
 <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="active" id="ba" value="1" <?= $e['active'] ? 'checked' : '' ?>><label class="form-check-label" for="ba">Active</label></div><button class="btn btn-primary">Save banner</button> <?php if ($edit): ?><a href="<?= url('admin/banners.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?></form></div></div>
<div class="col-lg-7"><?php foreach ($rows as $b): ?><div class="card-box mb-2 d-flex gap-3 align-items-center"><div style="width:120px;height:62px;border-radius:10px;overflow:hidden;flex:none;background:linear-gradient(120deg,<?= e(hex_ok($b['bg_from'])) ?>,<?= e(hex_ok($b['bg_to'])) ?>)"><?php if (!empty($b['image'])): ?><img src="<?= e(upload_url($b['image'])) ?>" alt="<?= e($b['title']) ?>" style="display:block;width:100%;height:100%;object-fit:cover"><?php endif; ?></div><div class="flex-grow-1"><b><?= e($b['title']) ?> <?= e($b['highlight']) ?></b><div class="small text-muted"><?= $b['position'] === 'hero' ? 'Slider' : 'Promo' ?> · order <?= (int)$b['sort_order'] ?> · <?= e($b['link']) ?></div></div><?= badge($b['active'] ? 'active' : 'hidden') ?>
  <div class="text-nowrap"><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-sm btn-outline-secondary"><?= $b['active'] ? 'Hide' : 'Show' ?></button></form> <a class="btn btn-sm btn-outline-primary" href="?edit=<?= $b['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete banner?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></div></div><?php endforeach; ?>
<?php if (!$rows): ?><div class="card-box empty">No banners yet</div><?php endif; ?></div></div>
<?php panel_footer();
