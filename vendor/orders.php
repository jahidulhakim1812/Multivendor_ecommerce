<?php
require_once '../config.php';
require_role('vendor');
$vid = (int)$_SESSION['user']['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = (int)($_POST['item_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (!verify_csrf_token()) {
        $error = 'Your session expired. Reload the page and try again.';
    } elseif ($itemId < 1 || !in_array($status, ['Pending', 'Shipped', 'Delivered'], true)) {
        $error = 'The order update is invalid.';
    } else {
        $check = $conn->prepare('SELECT id FROM order_items WHERE id = ? AND vendor_id = ?');
        $check->bind_param('ii', $itemId, $vid);
        $check->execute();
        if (!$check->get_result()->fetch_assoc()) {
            $error = 'That order item could not be found in your shop.';
        } else {
            $stmt = $conn->prepare("UPDATE order_items SET status = ? WHERE id = ? AND vendor_id = ? AND FIELD(status,'Pending','Shipped','Delivered') <= FIELD(?,'Pending','Shipped','Delivered')");
            $stmt->bind_param('siis', $status, $itemId, $vid, $status);
            $stmt->execute();
            header('Location: orders.php?updated=1');
            exit;
        }
    }
}

$stmt = $conn->prepare("SELECT oi.id AS item_id, oi.order_id, oi.quantity, oi.price, oi.status,
    p.name AS product_name, o.full_name, o.phone, o.address, o.created_at
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    JOIN orders o ON o.id = oi.order_id
    WHERE oi.vendor_id = ? ORDER BY oi.id DESC");
$stmt->bind_param('i', $vid);
$stmt->execute();
$rows = $stmt->get_result();

include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">FULFILMENT</span>
      <h1>Orders</h1>
      <p>Review purchases containing your products and keep delivery status up to date.</p>
    </div>
    <a class="admin-back-link" href="dashboard.php">← Back to overview</a>
  </div>
  <?php if (($_GET['updated'] ?? '') === '1'): ?><div class="alert success">Order status updated.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">CUSTOMER PURCHASES</span><h2>Order items</h2></div>
      <span class="admin-section-count"><?= $rows->num_rows ?> items</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table vendor-order-table">
        <thead><tr><th>Order</th><th>Product</th><th>Customer & delivery</th><th>Qty</th><th>Total</th><th>Update status</th></tr></thead>
        <tbody>
        <?php if ($rows->num_rows === 0): ?>
          <tr><td colspan="6" class="admin-empty-cell">Orders containing your products will appear here.</td></tr>
        <?php else: ?>
          <?php while ($order = $rows->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= (int)$order['order_id'] ?></strong><br><span class="muted"><?= date('d M Y', strtotime($order['created_at'])) ?></span></td>
            <td><strong><?= e($order['product_name']) ?></strong></td>
            <td><?= e($order['full_name']) ?><br><span class="muted"><?= e($order['phone']) ?><br><?= e($order['address']) ?></span></td>
            <td><?= (int)$order['quantity'] ?></td>
            <td><?= taka($order['price'] * $order['quantity']) ?></td>
            <td>
              <form class="vendor-status-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="item_id" value="<?= (int)$order['item_id'] ?>">
                <label class="sr-only" for="order-status-<?= (int)$order['item_id'] ?>">Status for order #<?= (int)$order['order_id'] ?></label>
                <select id="order-status-<?= (int)$order['item_id'] ?>" name="status">
                  <?php foreach (['Pending', 'Shipped', 'Delivered'] as $status): ?>
                    <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-small" type="submit">Save</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
