<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('customer');
$per = 10; $total = (int)val('SELECT COUNT(*) FROM orders WHERE customer_id = ?', [$u['id']]);
$orders = all('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT ' . $per . ' OFFSET ' . ((page_no() - 1) * $per), [$u['id']]);
store_header('My orders');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / <a href="<?= url('customer/account.php') ?>">My account</a> / Orders</div><h1 class="h4 mb-3">My orders</h1>
<?php if (!$orders): ?><div class="box empty"><i class="bi bi-receipt"></i>You have not placed any orders yet.<div class="mt-3"><a class="btn btn-primary" href="<?= url('shop.php') ?>">Start shopping</a></div></div><?php else: ?>
<div class="box p-0"><div class="table-responsive"><table class="table align-middle mb-0 tbl"><thead><tr><th>Order</th><th>Date</th><th>Payment</th><th>Status</th><th class="text-end">Total</th><th></th></tr></thead><tbody><?php foreach ($orders as $o): ?><tr><td class="fw-semibold"><?= e($o['order_no']) ?></td><td><?= d($o['created_at']) ?></td><td><?= e(pay_label($o['payment_method'])) ?> <?= badge($o['payment_status']) ?></td><td><?= badge($o['status']) ?></td><td class="text-end"><?= e(money($o['total'])) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= url('customer/order.php?no=' . $o['order_no']) ?>">View</a></td></tr><?php endforeach; ?></tbody></table></div></div><?= pager($total, $per) ?><?php endif; ?></div>
<?php store_footer();
