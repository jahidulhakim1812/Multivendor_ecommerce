<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM categories WHERE id = ?', [(int)$_GET['edit']]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($act === 'save') {
            $name = trim($_POST['name'] ?? ''); if ($name === '') throw new RuntimeException('Category name is required.');
            $parent = ((int)($_POST['parent_id'] ?? 0)) ?: null; if ($parent === $id) $parent = null;
            $cur = $id ? one('SELECT * FROM categories WHERE id = ?', [$id]) : null;
            $img = save_upload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
            $data = ['name' => $name, 'parent_id' => $parent, 'icon' => icon_ok(trim($_POST['icon'] ?? ''), 'bi-tag'), 'color' => hex_ok($_POST['color'] ?? ''), 'sort_order' => (int)($_POST['sort_order'] ?? 0), 'active' => !empty($_POST['active']) ? 1 : 0];
            if ($img) { $data['image'] = $img; if ($cur) delete_upload($cur['image']); }
            if ($cur) { update('categories', $data, 'id = ?', [$id]); } else { $data['slug'] = unique_slug('categories', $name); insert('categories', $data); }
            flash('success', 'Category saved.');
        } elseif ($act === 'delete') {
            if (val('SELECT COUNT(*) FROM products WHERE category_id = ?', [$id]) || val('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$id])) throw new RuntimeException('This category has products or sub-categories. Move them first, or just deactivate the category.');
            $c = one('SELECT image FROM categories WHERE id = ?', [$id]); if ($c) delete_upload($c['image']); q('DELETE FROM categories WHERE id = ?', [$id]); flash('success', 'Category deleted.');
        }
    } catch (RuntimeException $ex) { flash('error', e($ex->getMessage())); }
    redirect('admin/categories.php');
}
$cats = all('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) pc, par.name parent_name FROM categories c LEFT JOIN categories par ON par.id = c.parent_id ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.sort_order, c.name');
$tops = all('SELECT id, name FROM categories WHERE parent_id IS NULL ORDER BY name');
$e = $edit ?: ['id' => 0, 'name' => '', 'parent_id' => null, 'icon' => 'bi-tag', 'color' => '#2563eb', 'sort_order' => 0, 'active' => 1, 'image' => null];
panel_header('admin', 'Categories', 'categories');
?>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5><?= $edit ? 'Edit category' : 'Add category' ?></h5>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
  <label class="form-label">Name</label><input class="form-control mb-3" name="name" value="<?= e($e['name']) ?>" required>
  <label class="form-label">Parent category</label><select class="form-select mb-3" name="parent_id"><option value="0">— top level —</option><?php foreach ($tops as $t): if ($t['id'] != $e['id']): ?><option value="<?= $t['id'] ?>" <?= $e['parent_id'] == $t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option><?php endif; endforeach; ?></select>
  <div class="row"><div class="col-8"><label class="form-label">Icon <a href="https://icons.getbootstrap.com/" target="_blank" class="small">(browse)</a></label><div class="input-group mb-3"><span class="input-group-text"><i class="bi <?= e($e['icon']) ?>" id="icoPrev"></i></span><input class="form-control" name="icon" value="<?= e($e['icon']) ?>" placeholder="bi-phone" oninput="document.getElementById('icoPrev').className='bi '+this.value"></div></div>
  <div class="col-4"><label class="form-label">Colour</label><input type="color" class="form-control form-control-color mb-3" name="color" value="<?= e($e['color']) ?>"></div></div>
  <label class="form-label">Image <span class="text-muted">(optional, replaces icon)</span></label><input type="file" class="form-control mb-3" name="image" accept="image/*">
  <?php if ($e['image']): ?><img src="<?= e(upload_url($e['image'])) ?>" class="preview-img mb-3" alt=""><?php endif; ?>
  <label class="form-label">Sort order</label><input type="number" class="form-control mb-3" name="sort_order" value="<?= (int)$e['sort_order'] ?>">
  <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="active" id="act" value="1" <?= $e['active'] ? 'checked' : '' ?>><label class="form-check-label" for="act">Visible on the shop</label></div>
  <button class="btn btn-primary"><?= $edit ? 'Update' : 'Add category' ?></button> <?php if ($edit): ?><a class="btn btn-outline-secondary" href="<?= url('admin/categories.php') ?>">Cancel</a><?php endif; ?></form></div></div>
<div class="col-lg-8"><div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Category</th><th>Products</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($cats as $c): ?><tr><td><span class="<?= $c['parent_id'] ? 'ms-4' : '' ?>"><i class="bi <?= e($c['icon']) ?> me-2" style="color:<?= e(hex_ok($c['color'])) ?>"></i><b><?= e($c['name']) ?></b></span><?= $c['parent_name'] ? ' <small class="text-muted">in ' . e($c['parent_name']) . '</small>' : '' ?></td><td><?= (int)$c['pc'] ?></td><td><?= badge($c['active'] ? 'active' : 'hidden') ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $c['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete this category?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php panel_footer();
