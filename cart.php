<?php
require_once 'config.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_guard();
    $pid = (int)($_POST['product_id'] ?? 0);
    if ($_POST['action'] === 'add') {
        $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
        header('Location: cart.php'); exit;
    }
    if ($_POST['action'] === 'update') {
        $qty = (int)$_POST['qty'];
        if ($qty <= 0) unset($_SESSION['cart'][$pid]); else $_SESSION['cart'][$pid] = $qty;
        header('Location: cart.php'); exit;
    }
}


include 'includes/header.php';
$total = 0;
?>
<h1>Your Cart</h1>
<?php if (empty($_SESSION['cart'])): ?>
  <p>Your cart is empty. <a href="index.php">Go shopping</a></p>
<?php else: ?>
<table>
  <tr><th>Product</th><th>Shop</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
  <?php foreach ($_SESSION['cart'] as $pid => $qty):
    $stmt = $conn->prepare("SELECT p.*, u.shop_name FROM products p JOIN users u ON u.id = p.vendor_id WHERE p.id = ? AND p.active=1 AND u.status='approved'");
    $stmt->bind_param('i', $pid); $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();
    if (!$p) { unset($_SESSION['cart'][$pid]); continue; }
    $displayPrice = $p['is_flash_sale'] && $p['sale_price'] ? $p['sale_price'] : $p['price'];
    $sub = $displayPrice * $qty; $total += $sub;
  ?>
  <tr>
    <td><?= e($p['name']) ?></td>
    <td><?= e($p['shop_name']) ?></td>
    <td><?= taka($displayPrice) ?></td>
    <td>
      <form method="post" style="display:flex;gap:6px"><?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="product_id" value="<?= $pid ?>">
        <input type="number" name="qty" value="<?= $qty ?>" min="0" max="<?= $p['stock'] ?>" style="width:70px">
        <button class="btn gray">Update</button>
      </form>
    </td>
    <td><?= taka($sub) ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$pid ?>"><input type="hidden" name="qty" value="0"><button name="action" value="update">Remove</button></form></td>
  </tr>
  <?php endforeach; ?>
</table>
<h2 style="margin-top:18px">Total: <?= taka($total) ?></h2>
<a class="btn green" href="checkout.php">Proceed to Checkout</a>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
