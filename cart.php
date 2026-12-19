<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_post()) {
    $a = $_POST['action'] ?? '';
    if ($a === 'update') { foreach ((array)($_POST['qty'] ?? []) as $pid => $qty) cart_set((int)$pid, (int)$qty); flash('success', 'Cart updated.'); }
    elseif ($a === 'remove') { cart_set((int)($_POST['id'] ?? 0), 0); }
    elseif ($a === 'coupon') {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        if ($code === '') unset($_SESSION['coupon']);
        else { [$c, $err] = coupon_check($code, array_sum(array_column(cart_items(), 'line'))); if ($c) { $_SESSION['coupon'] = $c['code']; flash('success', 'Coupon applied: ' . $c['code']); } else flash('error', $err); }
    }
    elseif ($a === 'clear') { $_SESSION['cart'] = []; unset($_SESSION['coupon']); }
    redirect('cart.php');
}
$items = cart_items();
$t = cart_totals($items, 'inside', $_SESSION['coupon'] ?? '');
if (!empty($_SESSION['coupon']) && !$t['coupon']) unset($_SESSION['coupon']);
store_header('Shopping cart');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Cart</div><h1 class="h4 mb-3">Shopping cart</h1>
<?php if (!$items): ?><div class="box empty"><i class="bi bi-cart-x"></i><h5>Your cart is empty</h5><p>Add some products and they will show up here.</p><a href="<?= url('shop.php') ?>" class="btn btn-primary">Start shopping</a></div>
<?php else: ?>
<div class="row g-3"><div class="col-lg-8"><form method="post" class="box p-0"><?= csrf_field() ?><input type="hidden" name="action" value="update">
  <div class="table-responsive"><table class="table align-middle mb-0 tbl"><thead><tr><th>Product</th><th>Price</th><th style="width:130px">Qty</th><th class="text-end">Total</th><th></th></tr></thead><tbody>
  <?php foreach ($items as $i): ?><tr>
    <td><div class="d-flex gap-3 align-items-center"><div style="width:64px;height:64px;flex:none;border-radius:10px;overflow:hidden;background:#fbf9ff"><?= thumb($i) ?></div><div><a class="fw-semibold text-dark" href="<?= e(product_url($i)) ?>"><?= e($i['name']) ?></a><div class="small text-muted">Sold by <?= e($i['store_name']) ?></div><?php if ($i['stock'] <= 5): ?><div class="small text-danger">Only <?= (int)$i['stock'] ?> left</div><?php endif; ?></div></div></td>
    <td><?= e(money($i['unit'])) ?></td>
    <td><div class="qty"><button type="button" data-step="-1">−</button><input type="number" name="qty[<?= (int)$i['id'] ?>]" value="<?= (int)$i['qty'] ?>" min="1" max="<?= min(20, (int)$i['stock']) ?>"><button type="button" data-step="1">+</button></div></td>
    <td class="text-end fw-semibold"><?= e(money($i['line'])) ?></td>
    <td><button class="btn btn-sm btn-link text-danger" form="rm<?= (int)$i['id'] ?>" title="Remove"><i class="bi bi-trash"></i></button></td></tr><?php endforeach; ?></tbody></table></div>
  <div class="p-3 d-flex justify-content-between"><a href="<?= url('shop.php') ?>" class="btn btn-outline-primary">Continue shopping</a><button class="btn btn-primary">Update cart</button></div></form>
  <?php foreach ($items as $i): ?><form id="rm<?= (int)$i['id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"></form><?php endforeach; ?>
</div>
<div class="col-lg-4"><div class="box"><h5>Order summary</h5>
  <form method="post" class="d-flex gap-2 mb-3"><?= csrf_field() ?><input type="hidden" name="action" value="coupon"><input class="form-control" name="code" placeholder="Coupon code" value="<?= e($_SESSION['coupon'] ?? '') ?>"><button class="btn btn-outline-primary">Apply</button></form>
  <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><b><?= e(money($t['subtotal'])) ?></b></div>
  <?php if ($t['discount'] > 0): ?><div class="d-flex justify-content-between mb-2 text-success"><span>Coupon discount</span><b>-<?= e(money($t['discount'])) ?></b></div><?php endif; ?>
  <div class="d-flex justify-content-between mb-2 text-muted"><span>Shipping</span><span>calculated at checkout</span></div>
  <hr><div class="d-flex justify-content-between fs-5"><b>Estimated total</b><b class="text-primary"><?= e(money($t['subtotal'] - $t['discount'])) ?></b></div>
  <a class="btn btn-primary w-100 mt-3 py-2" href="<?= url('checkout.php') ?>">Proceed to checkout</a>
  <?php $free = (float)setting('free_shipping_over', 0); if ($free > 0): ?><div class="small text-muted mt-2 text-center"><i class="bi bi-truck"></i> Free shipping on orders over <?= e(money($free)) ?></div><?php endif; ?>
</div></div></div><?php endif; ?></div>
<?php store_footer();
