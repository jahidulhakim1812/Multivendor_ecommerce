<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$o = one('SELECT o.* FROM orders o WHERE o.id = ? AND EXISTS (SELECT 1 FROM order_items x WHERE x.order_id = o.id AND x.vendor_id = ?)', [(int)($_GET['id'] ?? 0), $vid]);
if (!$o) redirect('vendor/orders.php');
$flow = ['pending' => ['confirmed', 'cancelled'], 'confirmed' => ['processing', 'shipped', 'cancelled'], 'processing' => ['shipped', 'cancelled'], 'shipped' => ['delivered'], 'delivered' => [], 'cancelled' => [], 'returned' => []];
if (is_post()) {
    $item = one('SELECT * FROM order_items WHERE id = ? AND vendor_id = ? AND order_id = ?', [(int)($_POST['item_id'] ?? 0), $vid, $o['id']]); $new = $_POST['status'] ?? '';
    if (!$item) flash('error', 'Item not found.');
    elseif (!in_array($new, $flow[$item['status']] ?? [])) flash('error', 'That status change is not allowed from "' . $item['status'] . '".');
    else { set_item_status((int)$item['id'], $new, 'vendor:' . $v['store_name'], trim($_POST['note'] ?? ''), ['courier' => trim($_POST['courier'] ?? ''), 'tracking_no' => trim($_POST['tracking_no'] ?? '')]); flash('success', 'Item marked ' . $new . '.'); }
    redirect('vendor/order.php?id=' . $o['id']);
}
$items = all('SELECT * FROM order_items WHERE order_id = ? AND vendor_id = ?', [$o['id'], $vid]);
$sum = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items)); $earn = array_sum(array_column($items, 'vendor_earning')); $com = array_sum(array_column($items, 'commission_amount'));
panel_header('vendor', 'Order ' . $o['order_no'], 'orders');
?>
<div class="row g-3"><div class="col-lg-8"><div class="card-box"><h5>Your items in this order</h5>
<?php foreach ($items as $i): $next = $flow[$i['status']] ?? []; ?><div class="border rounded-3 p-3 mb-2"><div class="d-flex justify-content-between flex-wrap gap-2"><div><b><?= e($i['name']) ?></b> × <?= (int)$i['qty'] ?><div class="small text-muted"><?= e(money($i['price'])) ?> each · you earn <?= e(money($i['vendor_earning'])) ?> after <?= e(money($i['commission_amount'])) ?> commission</div></div><?= badge($i['status']) ?></div>
  <?php if ($next): ?><form method="post" class="row g-2 mt-1 align-items-end"><?= csrf_field() ?><input type="hidden" name="item_id" value="<?= $i['id'] ?>"><div class="col-md-3"><select name="status" class="form-select form-select-sm"><?php foreach ($next as $s): ?><option value="<?= $s ?>"><?= $s === 'cancelled' ? 'Cancel item' : 'Mark ' . $s ?></option><?php endforeach; ?></select></div><div class="col-md-3"><input class="form-control form-control-sm" name="courier" placeholder="Courier (if shipping)" value="<?= e($i['courier']) ?>"></div><div class="col-md-4"><input class="form-control form-control-sm" name="tracking_no" placeholder="Tracking no." value="<?= e($i['tracking_no']) ?>"></div><div class="col-md-2"><button class="btn btn-sm btn-primary w-100">Update</button></div></form>
  <?php elseif ($i['tracking_no']): ?><div class="small text-muted mt-1"><?= e($i['courier']) ?> · <?= e($i['tracking_no']) ?></div><?php endif; ?></div><?php endforeach; ?>
<div class="d-flex justify-content-end gap-4 mt-3"><div>Items total <b><?= e(money($sum)) ?></b></div><div>Commission <b>-<?= e(money($com)) ?></b></div><div>Your earning <b class="profit"><?= e(money($earn)) ?></b></div></div></div></div>
<div class="col-lg-4"><div class="card-box mb-3"><h5>Ship to</h5><div class="small"><b><?= e($o['name']) ?></b><br><?= e($o['phone']) ?><br><?= nl2br(e($o['address'])) ?><br><?= e($o['city']) ?><?php if ($o['notes']): ?><div class="mt-2 text-muted">Customer note: <?= e($o['notes']) ?></div><?php endif; ?></div></div>
 <div class="card-box"><h5>Payment</h5><div class="small"><?= e(pay_label($o['payment_method'])) ?> · <?= badge($o['payment_status']) ?><div class="text-muted mt-1">Vendor earnings become available only after delivery and admin confirmation that payment was received. Delivery alone does not mark an order paid.</div></div></div></div>
<?php panel_footer();
