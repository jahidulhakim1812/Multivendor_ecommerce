<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$st = input('status'); $pay = input('payment'); $qt = input('q'); $vid = (int)input('vendor');
[$from, $to] = [input('from'), input('to')];
$w = ['1']; $a = [];
if (in_array($st, ['pending', 'processing', 'shipped', 'completed', 'cancelled'])) { $w[] = 'o.status = ?'; $a[] = $st; }
if (in_array($pay, ['unpaid', 'paid', 'refunded'])) { $w[] = 'o.payment_status = ?'; $a[] = $pay; }
if ($qt !== '') { $w[] = '(o.order_no LIKE ? OR o.name LIKE ? OR o.phone LIKE ? OR o.email LIKE ?)'; array_push($a, "%$qt%", "%$qt%", "%$qt%", "%$qt%"); }
if ($vid) { $w[] = 'EXISTS (SELECT 1 FROM order_items x WHERE x.order_id = o.id AND x.vendor_id = ?)'; $a[] = $vid; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) { $w[] = 'DATE(o.created_at) >= ?'; $a[] = $from; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) { $w[] = 'DATE(o.created_at) <= ?'; $a[] = $to; }
$where = implode(' AND ', $w); $per = 20;
if (input('export') === 'csv') {
    $rows = all("SELECT o.order_no, o.created_at, o.name, o.phone, o.city, o.payment_method, o.payment_status, o.status, o.subtotal, o.shipping, o.discount, o.total FROM orders o WHERE $where ORDER BY o.id DESC", $a);
    csv_download('orders-' . date('Ymd') . '.csv', ['Order', 'Date', 'Customer', 'Phone', 'City', 'Payment', 'Pay status', 'Status', 'Subtotal', 'Shipping', 'Discount', 'Total'], array_map('array_values', $rows));
}
$total = (int)val("SELECT COUNT(*) FROM orders o WHERE $where", $a);
$rows = all("SELECT o.*, (SELECT COUNT(DISTINCT vendor_id) FROM order_items WHERE order_id = o.id) vc, (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) ic FROM orders o WHERE $where ORDER BY o.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per), $a);
$vendors = all('SELECT id, store_name FROM vendors ORDER BY store_name');
panel_header('admin', 'Orders', 'orders');
?>
<div class="toolbar"><form class="d-flex gap-2 flex-wrap"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Order no, name, phone, email">
 <select class="form-select" name="status"><option value="">All statuses</option><?php foreach (['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $s): ?><option value="<?= $s ?>" <?= $st === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
 <select class="form-select" name="payment"><option value="">Any payment</option><?php foreach (['unpaid', 'paid', 'refunded'] as $s): ?><option value="<?= $s ?>" <?= $pay === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select>
 <select class="form-select" name="vendor"><option value="">All vendors</option><?php foreach ($vendors as $v): ?><option value="<?= $v['id'] ?>" <?= $vid == $v['id'] ? 'selected' : '' ?>><?= e($v['store_name']) ?></option><?php endforeach; ?></select>
 <input type="date" class="form-control" name="from" value="<?= e($from) ?>" title="From"><input type="date" class="form-control" name="to" value="<?= e($to) ?>" title="To"><button class="btn btn-primary">Filter</button></form>
 <a class="btn btn-outline-secondary ms-auto" href="<?= e(qs(['export' => 'csv'])) ?>"><i class="bi bi-download"></i> CSV</a></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Payment</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $o): ?><tr><td><a class="fw-semibold" href="<?= url('admin/order.php?id=' . $o['id']) ?>"><?= e($o['order_no']) ?></a><div class="small text-muted"><?= dt($o['created_at'], 'd M Y, h:i A') ?></div></td><td><?= e($o['name']) ?><div class="small text-muted"><?= e($o['phone']) ?></div></td><td><?= (int)$o['ic'] ?> <small class="text-muted">from <?= (int)$o['vc'] ?> seller<?= $o['vc'] > 1 ? 's' : '' ?></small></td><td><?= e(pay_label($o['payment_method'])) ?><br><?= badge($o['payment_status']) ?></td><td><?= badge($o['status']) ?></td><td class="text-end fw-semibold"><?= e(money($o['total'])) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('admin/order.php?id=' . $o['id']) ?>">Open</a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="empty"><i class="bi bi-receipt"></i>No orders found</td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
