<?php
require_once 'config.php';
if (empty($_SESSION['cart'])) { header('Location: cart.php'); exit; }

$user = $_SESSION['user'] ?? null;
$customer = $user && $user['role'] === 'customer' ? $user : null;
$name = $customer ? $customer['name'] : '';
$phone = '';
$address = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_guard();
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || strlen($name) > 100 || $phone === '' || strlen($phone) > 30 || $address === '') {
        $error = 'Enter a name (up to 100 characters), phone number (up to 30 characters), and delivery address.';
    } else {
        try { $conn->begin_transaction();
        // Load cart products & calculate total
        $items = []; $total = 0;
        foreach ($_SESSION['cart'] as $pid => $qty) {
            $stmt = $conn->prepare("SELECT p.*,u.commission_rate FROM products p JOIN users u ON u.id=p.vendor_id WHERE p.id = ? AND p.active=1 AND u.status='approved' FOR UPDATE");
            $stmt->bind_param('i', $pid); $stmt->execute();
            $p = $stmt->get_result()->fetch_assoc();
            if (!$p || $qty < 1 || $p['stock'] < $qty) { $error = 'Not enough stock for: ' . ($p['name'] ?? 'a product'); break; }
            $orderPrice = $p['is_flash_sale'] && $p['sale_price'] ? $p['sale_price'] : $p['price'];
            $items[] = [$p, $qty, $orderPrice]; $total += $orderPrice * $qty;
        }

        if (!$error) {
            $uid = $customer ? (int)$customer['id'] : null;
            $stmt = $conn->prepare("INSERT INTO orders (customer_id, full_name, phone, address, total) VALUES (?,?,?,?,?)");
            $stmt->bind_param('isssd', $uid, $name, $phone, $address, $total);
            $stmt->execute();
            $orderId = $conn->insert_id;

            foreach ($items as [$p, $qty, $orderPrice]) {
                $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, vendor_id, quantity, price, unit_cost, commission_rate) VALUES (?,?,?,?,?,?,?)");
                $stmt->bind_param('iiiiddd', $orderId, $p['id'], $p['vendor_id'], $qty, $orderPrice, $p['unit_cost'], $p['commission_rate']);
                $stmt->execute();
                $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->bind_param('ii', $qty, $p['id']);
                $stmt->execute();
            }
            $conn->commit();
            $_SESSION['cart'] = [];
            if ($customer) {
                header('Location: my_orders.php?placed=1');
            } else {
                $_SESSION['guest_order_id'] = $orderId;
                header('Location: order-confirmation.php');
            }
            exit;
        }
        $conn->rollback();
        } catch (Throwable $ex) { $conn->rollback(); $error='Order could not be placed. Please retry.'; }
    }
}
include 'includes/header.php';
?>
<form class="box checkout-form" method="post"><?= csrf_field() ?>
  <h2>Checkout (Cash on Delivery)</h2>
  <?php if (!$customer): ?>
    <p class="muted">You can place an order without an account. <a href="<?= BASE ?>/login.php?return=checkout">Already have an account? Log in</a></p>
  <?php else: ?>
    <p class="muted">Signed in as <?= e($customer['name']) ?>. You can also check out using your account.</p>
  <?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <label for="checkout-name">Full Name</label><input id="checkout-name" name="full_name" maxlength="100" autocomplete="name" value="<?= e($name) ?>" required>
  <label for="checkout-phone">Phone</label><input id="checkout-phone" type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?= e($phone) ?>" required>
  <label for="checkout-address">Delivery Address</label><textarea id="checkout-address" name="address" rows="3" autocomplete="street-address" required><?= e($address) ?></textarea>
  <br><button class="btn green">Place Order</button>
</form>
<?php include 'includes/footer.php'; ?>
