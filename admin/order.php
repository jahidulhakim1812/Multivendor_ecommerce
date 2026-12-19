<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$admin = require_role('admin');
$o = one('SELECT * FROM orders WHERE id = ?', [(int)($_GET['id'] ?? 0)]);
if (!$o) redirect('admin/orders.php');
if (is_post()) {
    $act = $_POST['action'] ?? '';
    if ($act === 'item') {
        $ok = set_item_status((int)$_POST['item_id'], $_POST['status'] ?? '', 'admin', trim($_POST['note'] ?? ''), ['courier' => trim($_POST['courier'] ?? ''), 'tracking_no' => trim($_POST['tracking_no'] ?? '')]);
        flash($ok ? 'success' : 'info', $ok ? 'Item status updated.' : 'No change.');
    } elseif ($act === 'payment') {
        $ps = in_array($_POST['payment_status'] ?? '', ['unpaid', 'paid', 'refunded']) ? $_POST['payment_status'] : $o['payment_status'];
        update('orders', ['payment_status' => $ps], 'id = ?', [$o['id']]);
        insert('order_status_log', ['order_id' => $o['id'], 'status' => 'payment ' . $ps, 'note' => 'Payment marked ' . $ps . ' by admin', 'actor' => 'admin']); flash('success', 'Payment status updated.');
    } elseif ($act === 'cancel_all') {
        foreach (all("SELECT id FROM order_items WHERE order_id = ? AND status NOT IN ('delivered','cancelled','returned')", [$o['id']]) as $it) set_item_status((int)$it['id'], 'cancelled', 'admin', 'Cancelled by admin');
        flash('success', 'Open items cancelled and stock restored.');
    }
    redirect('admin/order.php?id=' . $o['id']);
}
$items = all('SELECT oi.*, v.store_name FROM order_items oi JOIN vendors v ON v.id = oi.vendor_id WHERE oi.order_id = ? ORDER BY oi.vendor_id, oi.id', [$o['id']]);
$log = all('SELECT * FROM order_status_log WHERE order_id = ? ORDER BY id DESC', [$o['id']]);
panel_header('admin', 'Order ' . $o['order_no'], 'orders');
?>
<div class="row g-3"><div class="col-lg-8"><div class="card-box mb-3"><div class="d-flex justify-content-between flex-wrap gap-2 mb-3"><div><?= badge($o['status']) ?> <?= badge($o['payment_status']) ?> <span class="text-muted small ms-2">Placed <?= dt($o['created_at']) ?></span></div>
  <form method="post" data-confirm="Cancel every open item in this order?"><?= csrf_field() ?><input type="hidden" name="action" value="cancel_all"><button class="btn btn-sm btn-outline-danger">Cancel open items</button></form></div>
<?php foreach ($items as $i): ?><div class="border rounded-3 p-3 mb-2"><div class="d-flex justify-content-between flex-wrap gap-2"><div><b><?= e($i['name']) ?></b> × <?= (int)$i['qty'] ?><div class="small text-muted">Seller <?= e($i['store_name']) ?> · <?= e(money($i['price'])) ?> each · commission <?= e(money($i['commission_amount'])) ?> (<?= e($i['commission_rate']) ?>%) · vendor earns <?= e(money($i['vendor_earning'])) ?></div></div><div><?= badge($i['status']) ?></div></div>
  <form method="post" class="row g-2 mt-1 align-items-end"><?= csrf_field() ?><input type="hidden" name="action" value="item"><input type="hidden" name="item_id" value="<?= $i['id'] ?>">
    <div class="col-md-3"><select name="status" class="form-select form-select-sm"><?php foreach (item_statuses() as $s): ?><option value="<?= $s ?>" <?= $i['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><input class="form-control form-control-sm" name="courier" placeholder="Courier" value="<?= e($i['courier']) ?>"></div><div class="col-md-4"><input class="form-control form-control-sm" name="tracking_no" placeholder="Tracking no." value="<?= e($i['tracking_no']) ?>"></div><div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Update</button></div></form></div><?php endforeach; ?>
  <div class="text-end mt-3"><div class="small text-muted">Subtotal <?= e(money($o['subtotal'])) ?> · Shipping <?= e(money($o['shipping'])) ?><?= $o['discount'] > 0 ? ' · Coupon ' . e($o['coupon_code']) . ' -' . e(money($o['discount'])) . ' (funded by marketplace)' : '' ?></div><b class="fs-5">Total <?= e(money($o['total'])) ?></b></div></div></div>
<div class="col-lg-4"><div class="card-box mb-3"><h5>Customer &amp; delivery</h5><div class="small"><b><?= e($o['name']) ?></b><br><?= e($o['email']) ?><br><?= e($o['phone']) ?><br><?= nl2br(e($o['address'])) ?><br><?= e($o['city']) ?> (<?= $o['zone'] === 'inside' ? 'Inside' : 'Outside' ?> Dhaka)<?php if ($o['notes']): ?><div class="mt-2 text-muted">Note: <?= e($o['notes']) ?></div><?php endif; ?></div></div>
  <div class="card-box mb-3"><h5>Payment</h5><div class="small mb-2"><?= e(pay_label($o['payment_method'])) ?><?= $o['payment_ref'] ? ' · Trx ID <b>' . e($o['payment_ref']) . '</b>' : '' ?></div><div class="small text-muted mb-2">Mark as paid only after you have verified receipt of the funds. For cash on delivery, confirm the courier settlement first; payment is not collected automatically by the app.</div><form method="post" class="d-flex gap-2"><?= csrf_field() ?><input type="hidden" name="action" value="payment"><select name="payment_status" class="form-select form-select-sm"><?php foreach (['unpaid', 'paid', 'refunded'] as $s): ?><option value="<?= $s ?>" <?= $o['payment_status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Save</button></form></div>
  <div class="card-box"><h5>History</h5><ul class="list-unstyled small mb-0"><?php foreach ($log as $l): ?><li class="mb-2"><b><?= e(ucfirst($l['status'])) ?></b> <span class="text-muted">by <?= e($l['actor']) ?></span><br><span class="text-muted"><?= e($l['note']) ?> · <?= dt($l['created_at'], 'd M, h:i A') ?></span></li><?php endforeach; ?></ul></div></div></div>
<?php panel_footer();
