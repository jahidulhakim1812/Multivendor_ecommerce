<?php
require_once 'config.php';

$orderId = (int)($_SESSION['guest_order_id'] ?? 0);
if ($orderId < 1) {
    header('Location: ' . BASE . '/index.php');
    exit;
}

$stmt = $conn->prepare('SELECT id, full_name, total, created_at FROM orders WHERE id = ? AND customer_id IS NULL');
$stmt->bind_param('i', $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) {
    unset($_SESSION['guest_order_id']);
    http_response_code(404);
    exit('Order not found.');
}

$stmt = $conn->prepare('SELECT oi.quantity, oi.price, p.name, u.shop_name FROM order_items oi JOIN products p ON p.id = oi.product_id JOIN users u ON u.id = oi.vendor_id WHERE oi.order_id = ? ORDER BY oi.id');
$stmt->bind_param('i', $orderId);
$stmt->execute();
$items = $stmt->get_result();

include 'includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">ORDER RECEIVED</span>
      <h1>Thank you, <?= e($order['full_name']) ?>.</h1>
      <p>Your cash-on-delivery order has been placed. Keep your order number for reference.</p>
    </div>
    <span class="admin-date">Order #<?= (int)$order['id'] ?></span>
  </div>
  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">ORDER SUMMARY</span><h2>Items ordered</h2></div>
      <strong><?= taka($order['total']) ?></strong>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Product</th><th>Shop</th><th>Quantity</th><th>Price</th></tr></thead>
        <tbody>
        <?php while ($item = $items->fetch_assoc()): ?>
          <tr>
            <td><strong><?= e($item['name']) ?></strong></td>
            <td><?= e($item['shop_name'] ?: 'Multi Shop') ?></td>
            <td><?= (int)$item['quantity'] ?></td>
            <td><?= taka($item['price'] * $item['quantity']) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>
  <a class="btn" href="<?= BASE ?>/index.php">Continue shopping</a>
</main>
<?php include 'includes/footer.php'; ?>
