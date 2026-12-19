<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM brands WHERE id = ?', [(int)$_GET['edit']]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($act === 'save') {
            $name = trim($_POST['name'] ?? ''); if ($name === '') throw new RuntimeException('Brand name is required.');
            $cur = $id ? one('SELECT * FROM brands WHERE id = ?', [$id]) : null; $logo = save_upload($_FILES['logo'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            $data = ['name' => $name, 'active' => !empty($_POST['active']) ? 1 : 0]; if ($logo) { $data['logo'] = $logo; if ($cur) delete_upload($cur['logo']); }
            if ($cur) update('brands', $data, 'id = ?', [$id]); else { $data['slug'] = unique_slug('brands', $name); insert('brands', $data); }
            flash('success', 'Brand saved.');
        } elseif ($act === 'delete') { q('UPDATE products SET brand_id = NULL WHERE brand_id = ?', [$id]); $b = one('SELECT logo FROM brands WHERE id = ?', [$id]); if ($b) delete_upload($b['logo']); q('DELETE FROM brands WHERE id = ?', [$id]); flash('success', 'Brand deleted.'); }
    } catch (RuntimeException $ex) { flash('error', e($ex->getMessage())); }
    redirect('admin/brands.php');
}
$rows = all('SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id = b.id) pc FROM brands b ORDER BY b.name');
$e = $edit ?: ['id' => 0, 'name' => '', 'active' => 1, 'logo' => null];
panel_header('admin', 'Brands', 'brands');
?>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5><?= $edit ? 'Edit brand' : 'Add brand' ?></h5><form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
  <label class="form-label">Name</label><input class="form-control mb-3" name="name" value="<?= e($e['name']) ?>" required><label class="form-label">Logo</label><input type="file" class="form-control mb-3" name="logo" accept="image/*">
  <?php if ($e['logo']): ?><img src="<?= e(upload_url($e['logo'])) ?>" class="preview-img mb-3" alt=""><?php endif; ?>
  <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="active" id="a" value="1" <?= $e['active'] ? 'checked' : '' ?>><label class="form-check-label" for="a">Active</label></div><button class="btn btn-primary"><?= $edit ? 'Update' : 'Add brand' ?></button> <?php if ($edit): ?><a href="<?= url('admin/brands.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?></form></div></div>
<div class="col-lg-8"><div class="card-box p-0"><table class="table tbl align-middle mb-0"><thead><tr><th>Brand</th><th>Products</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($rows as $b): ?><tr><td><b><?= e($b['name']) ?></b></td><td><?= (int)$b['pc'] ?></td><td><?= badge($b['active'] ? 'active' : 'hidden') ?></td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $b['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete this brand?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php panel_footer();
