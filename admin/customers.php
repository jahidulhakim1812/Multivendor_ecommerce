<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
if (is_post()) {
    $id = (int)($_POST['id'] ?? 0); $u = one("SELECT * FROM users WHERE id = ? AND role = 'customer'", [$id]);
    if ($u) { $new = $u['status'] === 'active' ? 'suspended' : 'active'; update('users', ['status' => $new], 'id = ?', [$id]); flash('success', e($u['name']) . ' is now ' . $new . '.'); }
    redirect('admin/customers.php' . qs([], ['page']));
}
$qt = input('q'); $w = "u.role = 'customer'"; $a = [];
if ($qt !== '') { $w .= ' AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)'; array_push($a, "%$qt%", "%$qt%", "%$qt%"); }
$per = 25; $total = (int)val("SELECT COUNT(*) FROM users u WHERE $w", $a);
$rows = all("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = u.id) oc, (SELECT COALESCE(SUM(total),0) FROM orders o WHERE o.customer_id = u.id AND o.status <> 'cancelled') spent FROM users u WHERE $w ORDER BY u.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per), $a);
panel_header('admin', 'Customers', 'customers');
?>
<div class="toolbar"><form class="d-flex gap-2"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Search name, email, phone"><button class="btn btn-primary">Search</button></form><span class="ms-auto text-muted small"><?= num($total) ?> customers</span></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Customer</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $u): ?><tr><td><b><?= e($u['name']) ?></b><div class="small text-muted"><?= e($u['email']) ?></div></td><td><?= e($u['phone'] ?: '—') ?></td><td><?= (int)$u['oc'] ?></td><td><?= e(money($u['spent'])) ?></td><td><?= d($u['created_at']) ?></td><td><?= badge($u['status']) ?></td>
<td class="text-end"><form method="post" data-confirm="Change this customer's account status?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-outline-<?= $u['status'] === 'active' ? 'danger' : 'success' ?>"><?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?></button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="empty"><i class="bi bi-people"></i>No customers yet</td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
