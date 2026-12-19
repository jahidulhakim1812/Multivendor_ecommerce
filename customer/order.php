<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('customer');
$o = one('SELECT * FROM orders WHERE order_no = ? AND customer_id = ?', [input('no'), $u['id']]);
if (!$o) redirect('customer/orders.php');
if (is_post() && ($_POST['action'] ?? '') === 'cancel') {
    $n = 0;
    foreach (all("SELECT id FROM order_items WHERE order_id = ? AND status IN ('pending','confirmed')", [$o['id']]) as $it) if (set_item_status((int)$it['id'], 'cancelled', 'customer', 'Cancelled by customer')) $n++;
    flash($n ? 'success' : 'error', $n ? 'Order cancelled.' : 'This order can no longer be cancelled because it is already being processed.');
    redirect('customer/order.php?no=' . $o['order_no']);
}
$items = all('SELECT oi.*, v.store_name, p.slug FROM order_items oi JOIN vendors v ON v.id = oi.vendor_id LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?', [$o['id']]);
$log = all('SELECT * FROM order_status_log WHERE order_id = ? ORDER BY id', [$o['id']]);
$canCancel = (bool)array_filter($items, fn($i) => in_array($i['status'], ['pending', 'confirmed']));
store_header('Order ' . $o['order_no']);
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / <a href="<?= url('customer/orders.php') ?>">Orders</a> / <?= e($o['order_no']) ?></div>
<div class="row g-3"><div class="col-lg-8"><div class="box"><div class="d-flex justify-content-between flex-wrap gap-2 mb-2"><h5 class="mb-0">Order <?= e($o['order_no']) ?></h5><div><?= badge($o['status']) ?> <?= badge($o['payment_status']) ?></div></div>
  <div class="table-responsive"><table class="table align-middle tbl"><thead><tr><th>Item</th><th>Qty</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($items as $i): ?><tr><td><?= $i['slug'] ? '<a class="text-dark fw-semibold" href="' . e(url('product.php?slug=' . $i['slug'])) . '">' . e($i['name']) . '</a>' : e($i['name']) ?><div class="small text-muted"><?= e($i['store_name']) ?><?= $i['tracking_no'] ? ' · ' . e($i['courier']) . ' ' . e($i['tracking_no']) : '' ?></div><?php if ($i['status'] === 'delivered' && $i['slug']): ?><a class="small" href="<?= url('product.php?slug=' . $i['slug'] . '#reviews') ?>">Write a review</a><?php endif; ?></td><td><?= (int)$i['qty'] ?></td><td><?= e(money($i['price'] * $i['qty'])) ?></td><td><?= badge($i['status']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="text-end"><div class="small">Subtotal <?= e(money($o['subtotal'])) ?> · Shipping <?= e(money($o['shipping'])) ?><?= $o['discount'] > 0 ? ' · Discount -' . e(money($o['discount'])) : '' ?></div><b class="fs-5">Total <?= e(money($o['total'])) ?></b></div>
  <?php if ($canCancel): ?><form method="post" class="mt-3" onsubmit="return confirm('Cancel the items that have not shipped yet?')"><?= csrf_field() ?><input type="hidden" name="action" value="cancel"><button class="btn btn-outline-danger btn-sm">Cancel order</button></form><?php endif; ?></div></div>
<div class="col-lg-4"><div class="box mb-3"><h6>Delivery</h6><div class="small"><?= e($o['name']) ?><br><?= nl2br(e($o['address'])) ?><br><?= e($o['phone']) ?></div><div class="small mt-2">Payment: <?= e(pay_label($o['payment_method'])) ?><?= $o['payment_ref'] ? ' · ' . e($o['payment_ref']) : '' ?></div></div>
  <div class="box"><h6>Timeline</h6><ul class="timeline small"><?php foreach ($log as $l): ?><li><b><?= e(ucfirst($l['status'])) ?></b><div class="text-muted"><?= e($l['note']) ?> · <?= dt($l['created_at'], 'd M, h:i A') ?></div></li><?php endforeach; ?></ul></div></div></div></div>
<?php store_footer();
