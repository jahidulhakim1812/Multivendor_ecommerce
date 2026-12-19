<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$qt = input('q'); $st = input('status');
$w = ['1']; $a = [];
if ($qt !== '') { $w[] = '(v.store_name LIKE ? OR u.email LIKE ? OR u.name LIKE ?)'; array_push($a, "%$qt%", "%$qt%", "%$qt%"); }
if (in_array($st, ['active', 'suspended'])) { $w[] = 'v.status = ?'; $a[] = $st; }
$rows = all("SELECT v.*, u.email, u.name owner, u.last_login,
   (SELECT COUNT(*) FROM products p WHERE p.vendor_id = v.id AND p.status = 'active') products,
   (SELECT COALESCE(SUM(price*qty),0) FROM order_items oi WHERE oi.vendor_id = v.id AND oi.status = 'delivered') sales
   FROM vendors v JOIN users u ON u.id = v.user_id WHERE " . implode(' AND ', $w) . ' ORDER BY v.id DESC', $a);
panel_header('admin', 'Vendors', 'vendors');
?>
<div class="toolbar"><form class="d-flex gap-2 flex-wrap"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Search store, owner, email"><select class="form-select" name="status" onchange="this.form.submit()"><option value="">All statuses</option><option value="active" <?= $st === 'active' ? 'selected' : '' ?>>Active</option><option value="suspended" <?= $st === 'suspended' ? 'selected' : '' ?>>Suspended</option></select><button class="btn btn-primary">Search</button></form>
  <a class="btn btn-outline-primary ms-auto" href="<?= url('admin/applications.php') ?>"><i class="bi bi-person-plus"></i> Seller applications</a></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Store</th><th>Owner</th><th>Commission</th><th>Products</th><th>Delivered sales</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $v): ?><tr><td><div class="d-flex align-items-center gap-2"><?= vendor_avatar($v) ?><div><a class="fw-semibold" href="<?= url('admin/vendor.php?id=' . $v['id']) ?>"><?= e($v['store_name']) ?></a><div class="small text-muted">Joined <?= d($v['created_at']) ?></div></div></div></td>
<td><?= e($v['owner']) ?><div class="small text-muted"><?= e($v['email']) ?></div></td><td><?= e(rtrim(rtrim(number_format($v['commission_rate'], 2), '0'), '.')) ?>%</td><td><?= (int)$v['products'] ?></td><td><?= e(money($v['sales'])) ?></td><td><?= badge($v['status']) ?><?= $v['is_featured'] ? ' <span class="badge text-bg-warning">Featured</span>' : '' ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin/vendor.php?id=' . $v['id']) ?>">Manage</a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="empty"><i class="bi bi-shop"></i>No vendors found</td></tr><?php endif; ?></tbody></table></div></div>
<?php panel_footer();
