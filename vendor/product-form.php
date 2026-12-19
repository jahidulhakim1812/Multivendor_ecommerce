<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$id = (int)($_GET['id'] ?? 0);
$p = $id ? one('SELECT * FROM products WHERE id = ? AND vendor_id = ?', [$id, $vid]) : null;
if ($id && !$p) redirect('vendor/products.php');
$errors = [];
if (is_post()) {
    $d = [
        'name' => trim($_POST['name'] ?? ''), 'category_id' => (int)($_POST['category_id'] ?? 0), 'brand_id' => ((int)($_POST['brand_id'] ?? 0)) ?: null, 'sku' => trim($_POST['sku'] ?? '') ?: null,
        'short_desc' => mb_substr(trim($_POST['short_desc'] ?? ''), 0, 300), 'description' => text_to_html($_POST['description'] ?? ''), 'price' => (float)($_POST['price'] ?? 0),
        'sale_price' => ($_POST['sale_price'] ?? '') !== '' ? (float)$_POST['sale_price'] : null, 'cost_price' => max(0, (float)($_POST['cost_price'] ?? 0)), 'stock' => max(0, (int)($_POST['stock'] ?? 0)),
    ];
    if (mb_strlen($d['name']) < 3) $errors[] = 'Product name must be at least 3 characters.';
    if (!val('SELECT id FROM categories WHERE id = ? AND active = 1', [$d['category_id']])) $errors[] = 'Choose a category.';
    if ($d['price'] <= 0) $errors[] = 'Enter a regular price above zero.';
    if ($d['sale_price'] !== null && ($d['sale_price'] <= 0 || $d['sale_price'] >= $d['price'])) $errors[] = 'Sale price must be above zero and lower than the regular price (or leave it empty).';
    $wantDraft = ($_POST['visibility'] ?? 'publish') === 'draft';
    if (!$errors) {
        try {
            $main = save_upload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]); $extra = save_uploads_multi('gallery', 6);
        } catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
    }
    if (!$errors) {
        $needApproval = setting('require_product_approval', '1') === '1';
        if ($wantDraft) $status = 'draft';
        elseif ($p && $p['status'] === 'active') $status = 'active';
        else $status = $needApproval ? 'pending' : 'active';
        $d['status'] = $status; if ($status !== 'rejected') $d['reject_reason'] = null;
        if ($main) { $d['image'] = $main; if ($p) delete_upload($p['image']); }
        if ($p) { update('products', $d, 'id = ?', [$p['id']]); $pid = (int)$p['id']; }
        else { $d['vendor_id'] = $vid; $d['slug'] = unique_slug('products', $d['name']); $pid = insert('products', $d); }
        foreach (array_map('intval', (array)($_POST['del_img'] ?? [])) as $di) { $im = one('SELECT * FROM product_images WHERE id = ? AND product_id = ?', [$di, $pid]); if ($im) { delete_upload($im['image']); q('DELETE FROM product_images WHERE id = ?', [$di]); } }
        foreach ($extra as $n => $img) insert('product_images', ['product_id' => $pid, 'image' => $img, 'sort_order' => $n]);
        flash('success', $status === 'pending' ? 'Product saved and sent to the admin for approval. It goes live once approved.' : ($status === 'draft' ? 'Saved as draft (hidden from the shop).' : 'Product saved and live.'));
        redirect('vendor/products.php');
    }
    $p = array_merge($p ?: [], $d, ['id' => $p['id'] ?? 0, 'image' => $p['image'] ?? null, 'status' => $p['status'] ?? 'draft']);
    $p['description'] = $_POST['description'] ?? '';
} elseif ($p) { $p['description'] = html_to_text($p['description']); }
$f = $p ?: ['id' => 0, 'name' => '', 'category_id' => 0, 'brand_id' => 0, 'sku' => '', 'short_desc' => '', 'description' => '', 'price' => '', 'sale_price' => '', 'cost_price' => '', 'stock' => 10, 'image' => null, 'status' => 'draft'];
$cats = all('SELECT id, name, parent_id FROM categories WHERE active = 1 ORDER BY sort_order, name'); $brands = all('SELECT id, name FROM brands WHERE active = 1 ORDER BY name');
$gallery = $f['id'] ? all('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$f['id']]) : [];
panel_header('vendor', $f['id'] ? 'Edit product' : 'Add product', 'products');
?>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if (!empty($f['reject_reason']) && ($f['status'] ?? '') === 'rejected'): ?><div class="alert alert-danger">Admin rejected this product: <b><?= e($f['reject_reason']) ?></b>. Fix the issue and save to send it for review again.</div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3"><?= csrf_field() ?>
<div class="col-lg-8"><div class="card-box mb-3"><h5>Basic information</h5><div class="row g-3">
  <div class="col-12"><label class="form-label">Product name *</label><input class="form-control" name="name" value="<?= e($f['name']) ?>" required maxlength="200"></div>
  <div class="col-md-6"><label class="form-label">Category *</label><select class="form-select" name="category_id" required><option value="">Select…</option><?php foreach ($cats as $c) if (!$c['parent_id']): ?><optgroup label="<?= e($c['name']) ?>"><option value="<?= $c['id'] ?>" <?= $f['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?> (general)</option><?php foreach ($cats as $s) if ($s['parent_id'] == $c['id']): ?><option value="<?= $s['id'] ?>" <?= $f['category_id'] == $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endif; ?></optgroup><?php endif; ?></select></div>
  <div class="col-md-6"><label class="form-label">Brand</label><select class="form-select" name="brand_id"><option value="0">— none / unbranded —</option><?php foreach ($brands as $b): ?><option value="<?= $b['id'] ?>" <?= $f['brand_id'] == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-12"><label class="form-label">Short summary</label><input class="form-control" name="short_desc" value="<?= e($f['short_desc']) ?>" maxlength="300" placeholder="One or two lines shown in search and cards"></div>
  <div class="col-12"><label class="form-label">Full description</label><textarea class="form-control" name="description" rows="7" placeholder="Features, size, warranty, what is in the box…"><?= e($f['description']) ?></textarea><div class="form-text">Blank line = new paragraph. Basic tags (&lt;ul&gt;, &lt;li&gt;, &lt;b&gt;) are allowed.</div></div></div></div>
 <div class="card-box"><h5>Images</h5><div class="d-flex gap-3 align-items-center mb-3"><img id="mainPrev" class="preview-img" src="<?= $f['image'] ? e(upload_url($f['image'])) : '' ?>" <?= $f['image'] ? '' : 'hidden' ?> alt=""><div class="flex-grow-1"><label class="form-label">Main image</label><input type="file" class="form-control" name="image" accept="image/*" data-preview="#mainPrev"><div class="form-text">JPG, PNG or WebP, up to 4 MB. Square images look best.</div></div></div>
  <label class="form-label">More photos (up to 6)</label><input type="file" class="form-control mb-2" name="gallery[]" accept="image/*" multiple>
  <?php if ($gallery): ?><div class="gal mt-2"><?php foreach ($gallery as $g): ?><figure><img src="<?= e(upload_url($g['image'])) ?>" alt=""><label class="small d-block text-center"><input type="checkbox" name="del_img[]" value="<?= $g['id'] ?>"> remove</label></figure><?php endforeach; ?></div><?php endif; ?></div></div>
<div class="col-lg-4"><div class="card-box mb-3"><h5>Pricing &amp; stock</h5>
  <label class="form-label">Regular price *</label><input type="number" step="0.01" min="0" class="form-control mb-3" name="price" id="f_price" value="<?= e($f['price']) ?>" required>
  <label class="form-label">Sale price</label><input type="number" step="0.01" min="0" class="form-control mb-3" name="sale_price" id="f_sale" value="<?= e($f['sale_price']) ?>" placeholder="optional">
  <label class="form-label">Your cost per unit <span class="text-muted">(private — used for profit reports)</span></label><input type="number" step="0.01" min="0" class="form-control mb-3" name="cost_price" id="f_cost" value="<?= e($f['cost_price']) ?>">
  <input type="hidden" id="f_rate" value="<?= e($v['commission_rate']) ?>"><div class="small bg-light rounded p-2 mb-3" id="marginOut">—</div>
  <div class="row"><div class="col-6"><label class="form-label">Stock *</label><input type="number" min="0" class="form-control mb-3" name="stock" value="<?= e($f['stock']) ?>" required></div><div class="col-6"><label class="form-label">SKU</label><input class="form-control mb-3" name="sku" value="<?= e($f['sku']) ?>"></div></div></div>
 <div class="card-box"><h5>Visibility</h5><select class="form-select mb-2" name="visibility"><option value="publish" <?= ($f['status'] ?? '') !== 'draft' ? 'selected' : '' ?>>Publish<?= setting('require_product_approval', '1') === '1' ? ' (admin approval first)' : '' ?></option><option value="draft" <?= ($f['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Save as draft (hidden)</option></select>
  <?php if ($f['id']): ?><div class="small text-muted mb-2">Current status: <?= badge($f['status']) ?></div><?php endif; ?><button class="btn btn-primary w-100">Save product</button><a class="btn btn-link w-100" href="<?= url('vendor/products.php') ?>">Cancel</a></div></div></form>
<?php panel_footer();
