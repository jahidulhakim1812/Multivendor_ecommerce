<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
if (is_post()) {
    $id = (int)($_POST['id'] ?? 0); $p = one('SELECT * FROM products WHERE id = ?', [$id]); $act = $_POST['action'] ?? '';
    if ($p) {
        if ($act === 'approve') { update('products', ['status' => 'active', 'reject_reason' => null], 'id = ?', [$id]); flash('success', '“' . e($p['name']) . '” approved and live.'); }
        elseif ($act === 'reject') { update('products', ['status' => 'rejected', 'reject_reason' => mb_substr(trim($_POST['reason'] ?? 'Does not meet marketplace guidelines.'), 0, 250)], 'id = ?', [$id]); flash('success', 'Product rejected.'); }
        elseif ($act === 'feature') { update('products', ['is_featured' => $p['is_featured'] ? 0 : 1], 'id = ?', [$id]); }
        elseif ($act === 'flash') { update('products', ['is_flash' => $p['is_flash'] ? 0 : 1], 'id = ?', [$id]); }
        elseif ($act === 'delete') {
            if (val('SELECT COUNT(*) FROM order_items WHERE product_id = ?', [$id])) { update('products', ['status' => 'draft'], 'id = ?', [$id]); flash('warning', 'This product has orders, so it was hidden (set to draft) instead of deleted.'); }
            else { foreach (all('SELECT image FROM product_images WHERE product_id = ?', [$id]) as $i) delete_upload($i['image']); delete_upload($p['image']); q('DELETE FROM products WHERE id = ?', [$id]); flash('success', 'Product deleted.'); }
        }
    }
    redirect('admin/products.php' . qs([], ['page']));
}
$w = ['1']; $a = [];
$st = input('status'); if (in_array($st, ['pending', 'active', 'rejected', 'draft'])) { $w[] = 'p.status = ?'; $a[] = $st; }
$vid = (int)input('vendor'); if ($vid) { $w[] = 'p.vendor_id = ?'; $a[] = $vid; }
$cat = (int)input('category'); if ($cat) { $w[] = 'p.category_id = ?'; $a[] = $cat; }
if (input('stock') === 'low') $w[] = 'p.stock <= 5';
$qt = input('q'); if ($qt !== '') { $w[] = '(p.name LIKE ? OR p.sku LIKE ?)'; array_push($a, "%$qt%", "%$qt%"); }
$per = 20; $where = implode(' AND ', $w);
$total = (int)val("SELECT COUNT(*) FROM products p WHERE $where", $a);
$rows = all(PRODUCT_SELECT . " WHERE $where ORDER BY (p.status = 'pending') DESC, p.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per), $a);
$vendors = all('SELECT id, store_name FROM vendors ORDER BY store_name'); $cats = all('SELECT id, name FROM categories ORDER BY name');
panel_header('admin', 'Products', 'products');
?>
<div class="toolbar"><form class="d-flex gap-2 flex-wrap"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Search name or SKU">
  <select class="form-select" name="status"><option value="">All statuses</option><?php foreach (['pending', 'active', 'rejected', 'draft'] as $s): ?><option value="<?= $s ?>" <?= $st === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
  <select class="form-select" name="vendor"><option value="">All vendors</option><?php foreach ($vendors as $v): ?><option value="<?= $v['id'] ?>" <?= $vid == $v['id'] ? 'selected' : '' ?>><?= e($v['store_name']) ?></option><?php endforeach; ?></select>
  <select class="form-select" name="category"><option value="">All categories</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
  <button class="btn btn-primary">Filter</button></form><span class="ms-auto text-muted small"><?= num($total) ?> products</span></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Product</th><th>Vendor</th><th>Price</th><th>Stock</th><th>Status</th><th>Promote</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): ?><tr><td><div class="d-flex align-items-center gap-2"><div class="thumb-sm"><?= thumb($p) ?></div><div><a class="fw-semibold" href="<?= url('admin/product.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a><div class="small text-muted"><?= e($p['cat_name']) ?></div></div></div></td>
<td class="small"><?= e($p['store_name']) ?></td><td><?= e(money(eff_price($p))) ?><?php if (discount_pct($p)): ?><div class="small text-muted"><s><?= e(money($p['price'])) ?></s></div><?php endif; ?></td><td class="<?= $p['stock'] <= 5 ? 'text-danger fw-semibold' : '' ?>"><?= (int)$p['stock'] ?></td><td><?= badge($p['status']) ?></td>
<td class="text-nowrap"><?= csrf_meta_form('feature', '<input type="hidden" name="id" value="' . $p['id'] . '">') ?><button class="btn btn-sm <?= $p['is_featured'] ? 'btn-warning' : 'btn-outline-secondary' ?>" title="Featured"><i class="bi bi-star<?= $p['is_featured'] ? '-fill' : '' ?>"></i></button></form>
 <?= csrf_meta_form('flash', '<input type="hidden" name="id" value="' . $p['id'] . '">') ?><button class="btn btn-sm <?= $p['is_flash'] ? 'btn-danger' : 'btn-outline-secondary' ?>" title="Flash sale"><i class="bi bi-lightning-charge<?= $p['is_flash'] ? '-fill' : '' ?>"></i></button></form></td>
<td class="text-end text-nowrap"><?php if ($p['status'] === 'pending' || $p['status'] === 'rejected'): ?><?= csrf_meta_form('approve', '<input type="hidden" name="id" value="' . $p['id'] . '">') ?><button class="btn btn-sm btn-success">Approve</button></form> <?php endif; ?>
 <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/product.php?id=' . $p['id']) ?>">Edit</a>
 <?= '<form method="post" class="d-inline" data-confirm="Delete this product?">' . csrf_field() . '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' . $p['id'] . '">' ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="empty"><i class="bi bi-box-seam"></i>No products match</td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
