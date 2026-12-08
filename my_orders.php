<?php
require_once 'config.php';
require_role('customer');
$uid = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT oi.*, o.created_at, p.name, u.shop_name
    FROM order_items oi
    JOIN orders o ON o.id = oi.order_id
    JOIN products p ON p.id = oi.product_id
    JOIN users u ON u.id = oi.vendor_id
    WHERE o.customer_id = ? ORDER BY o.id DESC");
$stmt->bind_param('i', $uid);
$stmt->execute();
$rows = $stmt->get_result();
include 'includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">PURCHASE HISTORY</span>
      <h1>My orders</h1>
      <p>Review items, sellers, and delivery progress for your purchases.</p>
    </div>
    <a class="admin-back-link" href="customer/dashboard.php">← Back to account</a>
  </div>
  <?php if (isset($_GET['placed'])): ?><div class="alert success">Your order was placed successfully.</div><?php endif; ?>
  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">ALL PURCHASES</span><h2>Order items</h2></div>
      <span class="admin-section-count"><?= $rows->num_rows ?> items</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Order</th><th>Date</th><th>Product</th><th>Shop</th><th>Qty</th><th>Price</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($rows->num_rows === 0): ?>
          <tr><td colspan="7" class="admin-empty-cell">No orders yet. Browse the storefront when you’re ready to shop.</td></tr>
        <?php else: ?>
          <?php while ($r = $rows->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= (int)$r['order_id'] ?></strong></td>
            <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            <td><?= e($r['name']) ?></td>
            <td><?= e($r['shop_name'] ?: 'Multi Shop') ?></td>
            <td><?= (int)$r['quantity'] ?></td>
            <td><?= taka($r['price'] * $r['quantity']) ?></td>
            <td><span class="status-badge status-<?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
