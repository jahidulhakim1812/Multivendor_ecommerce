<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
$p = one('SELECT p.*, v.store_name FROM products p JOIN vendors v ON v.id = p.vendor_id WHERE p.id = ?', [(int)($_GET['id'] ?? 0)]);
if (!$p) redirect('admin/products.php');
if (is_post()) {
    $price = (float)$_POST['price']; $sale = ($_POST['sale_price'] ?? '') !== '' ? (float)$_POST['sale_price'] : null;
    if ($price <= 0 || ($sale !== null && $sale >= $price)) { flash('error', 'Price must be above zero and the sale price lower than the regular price.'); redirect('admin/product.php?id=' . $p['id']); }
    $status = in_array($_POST['status'] ?? '', ['pending', 'active', 'rejected', 'draft']) ? $_POST['status'] : $p['status'];
    update('products', ['name' => trim($_POST['name']), 'category_id' => (int)$_POST['category_id'], 'brand_id' => ((int)$_POST['brand_id']) ?: null, 'price' => $price, 'sale_price' => $sale, 'stock' => max(0, (int)$_POST['stock']),
        'status' => $status, 'reject_reason' => $status === 'rejected' ? mb_substr(trim($_POST['reject_reason'] ?? ''), 0, 250) : null, 'is_featured' => !empty($_POST['is_featured']) ? 1 : 0, 'is_flash' => !empty($_POST['is_flash']) ? 1 : 0], 'id = ?', [$p['id']]);
    flash('success', 'Product saved.'); redirect('admin/product.php?id=' . $p['id']);
}
$cats = all('SELECT id, name FROM categories ORDER BY name'); $brands = all('SELECT id, name FROM brands ORDER BY name');
panel_header('admin', 'Edit product', 'products');
?>
<div class="row g-3"><div class="col-lg-8"><form method="post" class="card-box"><?= csrf_field() ?>
  <div class="d-flex gap-3 mb-3 align-items-center"><div class="thumb-sm" style="width:70px;height:70px"><?= thumb($p) ?></div><div><b class="d-block"><?= e($p['name']) ?></b><span class="text-muted small">Vendor: <a href="<?= url('admin/vendor.php?id=' . $p['vendor_id']) ?>"><?= e($p['store_name']) ?></a> · cost price <?= e(money($p['cost_price'])) ?> (private to vendor &amp; admin)</span></div></div>
  <div class="row g-3"><div class="col-12"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($p['name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category_id"><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id'] == $p['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Brand</label><select class="form-select" name="brand_id"><option value="0">— none —</option><?php foreach ($brands as $b): ?><option value="<?= $b['id'] ?>" <?= $b['id'] == $p['brand_id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-4"><label class="form-label">Price</label><input type="number" step="0.01" min="0" class="form-control" name="price" value="<?= e($p['price']) ?>" required></div>
  <div class="col-md-4"><label class="form-label">Sale price</label><input type="number" step="0.01" min="0" class="form-control" name="sale_price" value="<?= e($p['sale_price']) ?>"></div>
  <div class="col-md-4"><label class="form-label">Stock</label><input type="number" min="0" class="form-control" name="stock" value="<?= e($p['stock']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['pending', 'active', 'rejected', 'draft'] as $s): ?><option value="<?= $s ?>" <?= $p['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Rejection reason (shown to vendor)</label><input class="form-control" name="reject_reason" value="<?= e($p['reject_reason']) ?>"></div>
  <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_featured" id="ft" value="1" <?= $p['is_featured'] ? 'checked' : '' ?>><label class="form-check-label" for="ft">Featured on home page</label></div></div>
  <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_flash" id="fl" value="1" <?= $p['is_flash'] ? 'checked' : '' ?>><label class="form-check-label" for="fl">Include in flash sale</label></div></div>
  <div class="col-12"><button class="btn btn-primary">Save product</button> <a href="<?= url('admin/products.php') ?>" class="btn btn-outline-secondary">Back</a> <?php if ($p['status'] === 'active'): ?><a class="btn btn-outline-primary" target="_blank" href="<?= url('product.php?slug=' . urlencode($p['slug'])) ?>">View on site</a><?php endif; ?></div></div></form></div>
  <div class="col-lg-4"><div class="card-box"><h5>Description</h5><div class="small"><?= $p['description'] ?: '<span class="text-muted">No description.</span>' ?></div></div></div></div>
<?php panel_footer();
