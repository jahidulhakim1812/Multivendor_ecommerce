<?php
require_once '../config.php';
require_role('vendor');
$vid = (int)$_SESSION['user']['id'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM products WHERE vendor_id = ?');
$stmt->bind_param('i', $vid);
$stmt->execute();
$productCount = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COUNT(DISTINCT order_id) AS total FROM order_items WHERE vendor_id = ?');
$stmt->bind_param('i', $vid);
$stmt->execute();
$orderCount = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COALESCE(SUM(price * quantity), 0) AS total FROM order_items WHERE vendor_id = ?');
$stmt->bind_param('i', $vid);
$stmt->execute();
$sales = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE vendor_id = ? AND stock <= 5");
$stmt->bind_param('i', $vid);
$stmt->execute();
$lowStockCount = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT oi.order_id, oi.quantity, oi.price, oi.status, p.name, o.created_at, o.full_name
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    JOIN orders o ON o.id = oi.order_id
    WHERE oi.vendor_id = ?
    ORDER BY oi.id DESC LIMIT 6");
$stmt->bind_param('i', $vid);
$stmt->execute();
$recentOrders = $stmt->get_result();

include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">SELLER WORKSPACE</span>
      <h1>Welcome back, <?= e($_SESSION['user']['name']) ?></h1>
      <p>Track your shop performance, inventory, and recent orders.</p>
    </div>
    <a class="admin-back-link" href="product_form.php">+ Add a product</a>
  </div>

  <section class="admin-stats" aria-label="Shop statistics">
    <article class="admin-stat-card"><span class="admin-stat-icon stat-products" aria-hidden="true">P</span><div><span>Products</span><strong><?= $productCount ?></strong><small>Active catalog items</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-orders" aria-hidden="true">O</span><div><span>Orders</span><strong><?= $orderCount ?></strong><small>Orders containing your products</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-customers" aria-hidden="true">৳</span><div><span>Sales</span><strong><?= taka($sales) ?></strong><small>Gross item sales</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-vendors" aria-hidden="true">!</span><div><span>Low stock</span><strong><?= $lowStockCount ?></strong><small>Products with 5 or fewer units</small></div></article>
  </section>

  <section class="admin-quick-actions" aria-label="Shop actions">
    <a href="product_form.php"><span class="quick-action-icon" aria-hidden="true">01</span><span><strong>Add a product</strong><small>List a new item in your shop</small></span><b aria-hidden="true">→</b></a>
    <a href="my_products.php"><span class="quick-action-icon" aria-hidden="true">02</span><span><strong>Manage products</strong><small>Update prices and stock</small></span><b aria-hidden="true">→</b></a>
    <a href="orders.php"><span class="quick-action-icon" aria-hidden="true">03</span><span><strong>Fulfil orders</strong><small>Review and update deliveries</small></span><b aria-hidden="true">→</b></a>
  </section>

  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">LATEST ACTIVITY</span><h2>Recent orders</h2></div>
      <a class="admin-back-link" href="orders.php">All orders →</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Order</th><th>Product</th><th>Customer</th><th>Qty</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($recentOrders->num_rows === 0): ?>
          <tr><td colspan="6" class="admin-empty-cell">Orders containing your products will appear here.</td></tr>
        <?php else: ?>
          <?php while ($order = $recentOrders->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= (int)$order['order_id'] ?></strong><br><span class="muted"><?= date('d M Y', strtotime($order['created_at'])) ?></span></td>
            <td><?= e($order['name']) ?></td>
            <td><?= e($order['full_name']) ?></td>
            <td><?= (int)$order['quantity'] ?></td>
            <td><?= taka($order['price'] * $order['quantity']) ?></td>
            <td><span class="status-badge status-<?= strtolower(e($order['status'])) ?>"><?= e($order['status']) ?></span></td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
