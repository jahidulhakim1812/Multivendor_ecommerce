<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
if (is_post()) {
    $id = (int)($_POST['id'] ?? 0); $p = one('SELECT * FROM products WHERE id = ? AND vendor_id = ?', [$id, $vid]); $act = $_POST['action'] ?? '';
    if ($p && $act === 'delete') {
        if (val('SELECT COUNT(*) FROM order_items WHERE product_id = ?', [$id])) { update('products', ['status' => 'draft'], 'id = ?', [$id]); flash('warning', 'This product has past orders, so it was hidden (draft) instead of deleted.'); }
        else { foreach (all('SELECT image FROM product_images WHERE product_id = ?', [$id]) as $i) delete_upload($i['image']); delete_upload($p['image']); q('DELETE FROM products WHERE id = ?', [$id]); flash('success', 'Product deleted.'); }
    } elseif ($p && $act === 'toggle') {
        if ($p['status'] === 'active') { update('products', ['status' => 'draft'], 'id = ?', [$id]); flash('success', 'Product hidden from the shop.'); }
        elseif (in_array($p['status'], ['draft', 'rejected'])) { $new = setting('require_product_approval', '1') === '1' ? 'pending' : 'active'; update('products', ['status' => $new, 'reject_reason' => null], 'id = ?', [$id]); flash('success', $new === 'pending' ? 'Sent for admin approval.' : 'Product is live.'); }
    }
    redirect('vendor/products.php' . qs([], ['page']));
}
$w = ['p.vendor_id = ?']; $a = [$vid];
$st = input('status'); if (in_array($st, ['pending', 'active', 'rejected', 'draft'])) { $w[] = 'p.status = ?'; $a[] = $st; }
if (input('stock') === 'low') $w[] = 'p.stock <= 5';
$qt = input('q'); if ($qt !== '') { $w[] = '(p.name LIKE ? OR p.sku LIKE ?)'; array_push($a, "%$qt%", "%$qt%"); }
$where = implode(' AND ', $w); $per = 20; $total = (int)val("SELECT COUNT(*) FROM products p WHERE $where", $a);
$rows = all(PRODUCT_SELECT . " WHERE $where ORDER BY p.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per), $a);
panel_header('vendor', 'My products', 'products');
?>
<div class="toolbar"><form class="d-flex gap-2 flex-wrap"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Search name or SKU"><select class="form-select" name="status" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (['active', 'pending', 'rejected', 'draft'] as $s): ?><option value="<?= $s ?>" <?= $st === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn-primary">Search</button></form>
  <a href="<?= url('vendor/product-form.php') ?>" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg"></i> Add product</a></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Product</th><th>Price</th><th>Cost</th><th>Margin / unit</th><th>Stock</th><th>Sold</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $p): $net = eff_price($p) - (float)$p['cost_price'] - eff_price($p) * (float)$v['commission_rate'] / 100; ?><tr><td><div class="d-flex align-items-center gap-2"><div class="thumb-sm"><?= thumb($p) ?></div><div><a class="fw-semibold" href="<?= url('vendor/product-form.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a><div class="small text-muted"><?= e($p['cat_name']) ?><?= $p['sku'] ? ' · ' . e($p['sku']) : '' ?></div><?php if ($p['status'] === 'rejected' && $p['reject_reason']): ?><div class="small text-danger">Rejected: <?= e($p['reject_reason']) ?></div><?php endif; ?></div></div></td>
<td><?= e(money(eff_price($p))) ?><?php if (discount_pct($p)): ?> <small class="text-muted"><s><?= e(money($p['price'])) ?></s></small><?php endif; ?></td><td><?= e(money($p['cost_price'])) ?></td><td class="<?= money_tone($net) ?>"><?= e(money($net)) ?></td><td class="<?= $p['stock'] <= 5 ? 'text-danger fw-semibold' : '' ?>"><?= (int)$p['stock'] ?></td><td><?= (int)$p['sold_count'] ?></td><td><?= badge($p['status']) ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= url('vendor/product-form.php?id=' . $p['id']) ?>">Edit</a>
 <?php if ($p['status'] !== 'pending'): ?><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-secondary"><?= $p['status'] === 'active' ? 'Hide' : 'Publish' ?></button></form><?php endif; ?>
 <form method="post" class="d-inline" data-confirm="Delete this product?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="8" class="empty"><i class="bi bi-box-seam"></i>No products yet. <a href="<?= url('vendor/product-form.php') ?>">Add your first product</a></td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
