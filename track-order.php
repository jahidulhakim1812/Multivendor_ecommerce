<?php
require __DIR__ . '/includes/bootstrap.php';
$no = strtoupper(input('no')); $who = input('who'); $o = null; $err = '';
$cu = current_user('customer');
if ($no !== '') {
    $o = one('SELECT * FROM orders WHERE order_no = ?', [$no]);
    $ok = $o && (($cu && (int)$o['customer_id'] === (int)$cu['id']) || (($_SESSION['last_order'] ?? '') === $no) || ($who !== '' && (strcasecmp($who, $o['email']) === 0 || preg_replace('/\D/', '', $who) === preg_replace('/\D/', '', $o['phone']) && preg_replace('/\D/', '', $who) !== '')));
    if (!$ok) { $o = null; if (is_post() || $who !== '') $err = 'We could not find an order with those details.'; elseif ($no !== '') $err = 'Enter the email or phone number used for the order.'; }
}
$items = $o ? all('SELECT oi.*, v.store_name FROM order_items oi JOIN vendors v ON v.id = oi.vendor_id WHERE oi.order_id = ?', [$o['id']]) : [];
$log = $o ? all('SELECT * FROM order_status_log WHERE order_id = ? ORDER BY id', [$o['id']]) : [];
store_header('Track order');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Track order</div>
<div class="box mb-3"><h1 class="h5">Track your order</h1><form class="row g-2" method="get"><div class="col-md-4"><input class="form-control" name="no" placeholder="Order number (e.g. MS241201ABCDE)" value="<?= e($no) ?>" required></div><div class="col-md-5"><input class="form-control" name="who" placeholder="Email or phone used at checkout" value="<?= e($who) ?>"></div><div class="col-md-3"><button class="btn btn-primary w-100">Track</button></div></form>
<?php if ($err): ?><div class="text-danger small mt-2"><?= e($err) ?></div><?php endif; ?></div>
<?php if ($o): ?><div class="row g-3"><div class="col-lg-8"><div class="box"><div class="d-flex justify-content-between flex-wrap"><h5>Order <?= e($o['order_no']) ?></h5><div><?= badge($o['status']) ?> <?= badge($o['payment_status']) ?></div></div><div class="small text-muted mb-3">Placed <?= dt($o['created_at']) ?></div>
  <div class="table-responsive"><table class="table align-middle tbl"><thead><tr><th>Item</th><th>Seller</th><th>Qty</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($items as $i): ?><tr><td><?= e($i['name']) ?><?php if ($i['tracking_no']): ?><div class="small text-muted"><?= e($i['courier']) ?> · <?= e($i['tracking_no']) ?></div><?php endif; ?></td><td class="small"><?= e($i['store_name']) ?></td><td><?= (int)$i['qty'] ?></td><td><?= e(money($i['price'] * $i['qty'])) ?></td><td><?= badge($i['status']) ?></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="text-end"><div class="small">Shipping: <?= e(money($o['shipping'])) ?><?= $o['discount'] > 0 ? ' · Discount: -' . e(money($o['discount'])) : '' ?></div><b class="fs-5">Total <?= e(money($o['total'])) ?></b></div></div></div>
  <div class="col-lg-4"><div class="box"><h6>Delivery to</h6><div class="small mb-3"><?= e($o['name']) ?><br><?= nl2br(e($o['address'])) ?><br><?= e($o['phone']) ?></div><h6>Timeline</h6><ul class="timeline small"><?php foreach ($log as $l): ?><li><b><?= e(ucfirst($l['status'])) ?></b><div class="text-muted"><?= e($l['note']) ?> · <?= dt($l['created_at'], 'd M, h:i A') ?></div></li><?php endforeach; ?></ul></div></div></div><?php endif; ?></div>
<?php store_footer();
