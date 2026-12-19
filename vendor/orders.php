<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor(); $vid = (int)$v['id'];
$st = input('status'); $qt = input('q');
$w = ['oi.vendor_id = ?']; $a = [$vid];
if (in_array($st, item_statuses())) { $w[] = 'oi.status = ?'; $a[] = $st; }
if ($qt !== '') { $w[] = '(o.order_no LIKE ? OR o.name LIKE ? OR o.phone LIKE ?)'; array_push($a, "%$qt%", "%$qt%", "%$qt%"); }
$where = implode(' AND ', $w); $per = 20;
$total = (int)val("SELECT COUNT(DISTINCT o.id) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE $where", $a);
$orders = all("SELECT o.id, o.order_no, o.name, o.phone, o.city, o.created_at, o.payment_method, o.payment_status FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE $where GROUP BY o.id ORDER BY o.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per), $a);
$items = [];
if ($orders) { $in = implode(',', array_map('intval', array_column($orders, 'id'))); foreach (all("SELECT * FROM order_items WHERE vendor_id = ? AND order_id IN ($in)", [$vid]) as $i) $items[$i['order_id']][] = $i; }
panel_header('vendor', 'Orders', 'orders');
?>
<div class="toolbar"><form class="d-flex gap-2 flex-wrap"><input class="form-control" name="q" value="<?= e($qt) ?>" placeholder="Order no, customer, phone"><select class="form-select" name="status" onchange="this.form.submit()"><option value="">All statuses</option><?php foreach (item_statuses() as $s): ?><option value="<?= $s ?>" <?= $st === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn-primary">Search</button></form></div>
<?php foreach ($orders as $o): $its = $items[$o['id']] ?? []; $sum = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $its)); ?>
<div class="card-box mb-2"><div class="d-flex justify-content-between flex-wrap gap-2"><div><a class="fw-bold" href="<?= url('vendor/order.php?id=' . $o['id']) ?>"><?= e($o['order_no']) ?></a> <span class="text-muted small ms-2"><?= dt($o['created_at']) ?></span><div class="small"><?= e($o['name']) ?> · <?= e($o['phone']) ?> · <?= e($o['city']) ?> · <?= e(pay_label($o['payment_method'])) ?> <?= badge($o['payment_status']) ?></div></div><div class="text-end"><b><?= e(money($sum)) ?></b><div><a class="btn btn-sm btn-primary mt-1" href="<?= url('vendor/order.php?id=' . $o['id']) ?>">Manage</a></div></div></div>
  <div class="mt-2 small"><?php foreach ($its as $i): ?><div class="d-flex justify-content-between border-top py-1"><span><?= e($i['name']) ?> × <?= (int)$i['qty'] ?></span><?= badge($i['status']) ?></div><?php endforeach; ?></div></div>
<?php endforeach; ?><?php if (!$orders): ?><div class="card-box empty"><i class="bi bi-receipt"></i>No orders found</div><?php endif; ?><?= pager($total, $per) ?>
<?php panel_footer();
