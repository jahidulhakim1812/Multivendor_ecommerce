<?php
require __DIR__ . '/includes/bootstrap.php';
$items = cart_items();
if (!$items) { flash('info', 'Your cart is empty.'); redirect('cart.php'); }
$cu = current_user('customer');
$f = ['name' => $cu['name'] ?? '', 'email' => $cu['email'] ?? '', 'phone' => $cu['phone'] ?? '', 'address' => $cu['address'] ?? '', 'city' => $cu['city'] ?? '', 'notes' => ''];
$zone = 'inside'; $method = key(pay_methods()) ?: 'cod'; $ref = ''; $errors = [];
if (is_post()) {
    foreach ($f as $k => $_) $f[$k] = trim((string)($_POST[$k] ?? ''));
    $zone = ($_POST['zone'] ?? '') === 'outside' ? 'outside' : 'inside';
    $method = $_POST['payment'] ?? ''; $ref = trim($_POST['payment_ref'] ?? '');
    if ($f['name'] === '') $errors[] = 'Please enter your full name.';
    if (!valid_email($f['email'])) $errors[] = 'Enter a valid email address (order updates are sent here).';
    if (!valid_phone($f['phone'])) $errors[] = 'Enter a valid phone number.';
    if (mb_strlen($f['address']) < 8) $errors[] = 'Enter your full delivery address.';
    if (!isset(pay_methods()[$method])) $errors[] = 'Choose a payment method.';
    elseif (in_array($method, ['bkash', 'nagad', 'rocket', 'bank']) && $ref === '') $errors[] = 'Enter the transaction ID of your ' . pay_label($method) . ' payment.';
    if (!$errors) {
        try {
            [$oid, $no] = place_order($f, $items, $zone, $method, $ref, $_SESSION['coupon'] ?? '', $cu['id'] ?? null);
            unset($_SESSION['coupon']); $_SESSION['last_order'] = $no;
            redirect('order-success.php?no=' . $no);
        } catch (RuntimeException $e) { $errors[] = $e->getMessage(); $items = cart_items(); if (!$items) redirect('cart.php'); }
    }
}
$t = cart_totals($items, $zone, $_SESSION['coupon'] ?? '');
store_header('Checkout');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / <a href="<?= url('cart.php') ?>">Cart</a> / Checkout</div><h1 class="h4 mb-3">Checkout</h1>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if (!$cu): ?><div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 py-2"><div><b>No registration required.</b> Enter your delivery details and place the order as a guest.</div><div><a href="<?= url('login.php?next=checkout.php') ?>" class="btn btn-sm btn-outline-primary">Sign in</a> <a href="<?= url('register.php?role=customer&next=checkout.php') ?>" class="btn btn-sm btn-primary">Create account</a></div></div><?php endif; ?>
<form method="post" class="row g-3" id="coForm"><?= csrf_field() ?>
<div class="col-lg-7"><div class="box mb-3"><h5 class="mb-3">Delivery details</h5><div class="row g-3">
  <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="name" value="<?= e($f['name']) ?>" required></div>
  <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($f['phone']) ?>" required></div>
  <div class="col-12"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($f['email']) ?>" required></div>
  <div class="col-12"><label class="form-label">Full address</label><textarea class="form-control" name="address" rows="2" required><?= e($f['address']) ?></textarea></div>
  <div class="col-md-6"><label class="form-label">City / District</label><input class="form-control" name="city" value="<?= e($f['city']) ?>"></div>
  <div class="col-md-6"><label class="form-label">Delivery area</label><select class="form-select" name="zone" id="zone"><option value="inside" <?= $zone === 'inside' ? 'selected' : '' ?>>Inside Dhaka — <?= e(money(shipping_fee('inside'))) ?></option><option value="outside" <?= $zone === 'outside' ? 'selected' : '' ?>>Outside Dhaka — <?= e(money(shipping_fee('outside'))) ?></option></select></div>
  <div class="col-12"><label class="form-label">Order note (optional)</label><input class="form-control" name="notes" value="<?= e($f['notes']) ?>" maxlength="250"></div></div></div>
  <div class="box"><h5 class="mb-3">Payment method</h5>
    <?php foreach (pay_methods() as $k => $label): ?><label class="d-flex align-items-center gap-3 border rounded-3 p-3 mb-2" style="cursor:pointer"><input class="form-check-input mt-0" type="radio" name="payment" value="<?= $k ?>" <?= $method === $k ? 'checked' : '' ?>><div><b><?= e($label) ?></b>
      <div class="small text-muted"><?php if ($k === 'cod'): ?>Pay in cash when your order arrives.<?php elseif ($k === 'bank'): ?><?= e(setting('bank_details')) ?><?php else: ?>Send money to <b><?= e(setting($k . '_number', '')) ?></b> (personal) and enter the transaction ID below.<?php endif; ?></div></div></label><?php endforeach; ?>
    <div id="refBox" class="mt-2" hidden><label class="form-label">Transaction ID</label><input class="form-control" name="payment_ref" value="<?= e($ref) ?>" maxlength="60" placeholder="e.g. 9AB3CD45EF"></div>
  </div></div>
<div class="col-lg-5"><div class="box"><h5>Your order</h5>
  <?php foreach ($items as $i): ?><div class="d-flex gap-2 py-2 border-bottom small"><div style="width:46px;height:46px;flex:none;border-radius:8px;overflow:hidden;background:#fbf9ff"><?= thumb($i) ?></div><div class="flex-grow-1"><?= e($i['name']) ?><div class="text-muted"><?= (int)$i['qty'] ?> × <?= e(money($i['unit'])) ?> &middot; <?= e($i['store_name']) ?></div></div><b><?= e(money($i['line'])) ?></b></div><?php endforeach; ?>
  <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><b><?= e(money($t['subtotal'])) ?></b></div>
  <?php if ($t['discount'] > 0): ?><div class="d-flex justify-content-between text-success"><span>Discount (<?= e($_SESSION['coupon'] ?? '') ?>)</span><b>-<?= e(money($t['discount'])) ?></b></div><?php endif; ?>
  <div class="d-flex justify-content-between"><span>Shipping</span><b id="shipAmt"><?= $t['shipping'] > 0 ? e(money($t['shipping'])) : 'Free' ?></b></div>
  <hr><div class="d-flex justify-content-between fs-5"><b>Total</b><b class="text-primary" id="totAmt"><?= e(money($t['total'])) ?></b></div>
  <button class="btn btn-primary w-100 mt-3 py-2" type="submit"><i class="bi bi-bag-check me-1"></i> Place order</button>
  <div class="small text-muted text-center mt-2">Your order is split automatically between the sellers. Payment is confirmed manually after funds are received.</div></div></div></form></div>
<script>
(function(){
  var ship={inside:<?= json_encode(shipping_fee('inside')) ?>,outside:<?= json_encode(shipping_fee('outside')) ?>},free=<?= json_encode((float)setting('free_shipping_over', 0)) ?>,sub=<?= json_encode((float)$t['subtotal']) ?>,disc=<?= json_encode((float)$t['discount']) ?>,cur=<?= json_encode(setting('currency_symbol', '৳')) ?>;
  var z=document.getElementById('zone');function fmt(n){return cur+n.toLocaleString('en-US',{maximumFractionDigits:2});}
  function calc(){var s=ship[z.value];if(free>0&&sub>=free)s=0;document.getElementById('shipAmt').textContent=s?fmt(s):'Free';document.getElementById('totAmt').textContent=fmt(sub-disc+s);}
  function pay(){var m=document.querySelector('input[name=payment]:checked');document.getElementById('refBox').hidden=!m||m.value==='cod';}
  z.addEventListener('change',calc);document.querySelectorAll('input[name=payment]').forEach(function(r){r.addEventListener('change',pay);});calc();pay();
})();
</script>
<?php store_footer();
