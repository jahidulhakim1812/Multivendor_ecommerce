<?php
require __DIR__ . '/includes/bootstrap.php';
$no = input('no'); $cu = current_user('customer');
$o = one('SELECT * FROM orders WHERE order_no = ?', [$no]);
if (!$o || !(($_SESSION['last_order'] ?? '') === $no || ($cu && (int)$o['customer_id'] === (int)$cu['id']))) redirect('track-order.php');
$items = all('SELECT * FROM order_items WHERE order_id = ?', [$o['id']]);
store_header('Order placed');
?>
<div class="container"><div class="auth-card text-center" style="max-width:640px"><div class="display-3 text-success"><i class="bi bi-check-circle-fill"></i></div>
  <h1 class="h3">Thank you, <?= e(explode(' ', $o['name'])[0]) ?>!</h1><p class="text-muted">Your order <b><?= e($o['order_no']) ?></b> has been placed. A confirmation email is on its way to <?= e($o['email']) ?>.</p>
  <div class="text-start small border rounded-3 p-3 mb-3"><?php foreach ($items as $i): ?><div class="d-flex justify-content-between"><span><?= e($i['name']) ?> × <?= (int)$i['qty'] ?></span><b><?= e(money($i['price'] * $i['qty'])) ?></b></div><?php endforeach; ?>
    <hr class="my-2"><div class="d-flex justify-content-between"><span>Shipping</span><span><?= e(money($o['shipping'])) ?></span></div><?php if ($o['discount'] > 0): ?><div class="d-flex justify-content-between text-success"><span>Discount</span><span>-<?= e(money($o['discount'])) ?></span></div><?php endif; ?>
    <div class="d-flex justify-content-between fs-6"><b>Total</b><b><?= e(money($o['total'])) ?></b></div><div class="mt-2">Payment: <?= e(pay_label($o['payment_method'])) ?><?= $o['payment_ref'] ? ' (Trx ' . e($o['payment_ref']) . ')' : '' ?></div></div>
  <?php if (!$cu): ?><div class="alert alert-light border mt-3 mb-3"><b>Want easier order tracking?</b><br><span class="small text-muted">Create a customer account after checkout, or continue as a guest.</span><div class="mt-2"><a href="<?= url('register.php?role=customer&next=customer/orders.php') ?>" class="btn btn-sm btn-primary">Create customer account</a></div></div><?php endif; ?>
  <a href="<?= url('track-order.php?no=' . $o['order_no']) ?>" class="btn btn-primary">Track order</a> <a href="<?= url('shop.php') ?>" class="btn btn-outline-primary">Continue shopping</a></div></div>
<?php store_footer();
