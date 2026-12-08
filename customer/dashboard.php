<?php
require_once '../config.php';
require_role('customer');
$uid = (int)$_SESSION['user']['id'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total, COALESCE(SUM(total), 0) AS spent FROM orders WHERE customer_id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$orderStats = $stmt->get_result()->fetch_assoc();
$orderCount = (int)$orderStats['total'];
$totalSpent = $orderStats['spent'];

$stmt = $conn->prepare("SELECT COUNT(DISTINCT oi.order_id) AS total
    FROM order_items oi
    JOIN orders o ON o.id = oi.order_id
    WHERE o.customer_id = ? AND oi.status <> 'Delivered'");
$stmt->bind_param('i', $uid);
$stmt->execute();
$openOrderCount = (int)$stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT id, created_at, total,
    (SELECT COUNT(*) FROM order_items WHERE order_id = orders.id) AS item_count
    FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 5");
$stmt->bind_param('i', $uid);
$stmt->execute();
$recentOrders = $stmt->get_result();

include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">YOUR MULTISHOP ACCOUNT</span>
      <h1>Hello, <?= e($_SESSION['user']['name']) ?></h1>
      <p>Keep track of your purchases and discover something new.</p>
    </div>
    <a class="admin-back-link" href="<?= BASE ?>/index.php#latest-products">Continue shopping →</a>
  </div>

  <section class="admin-stats" aria-label="Account overview">
    <article class="admin-stat-card"><span class="admin-stat-icon stat-orders" aria-hidden="true">O</span><div><span>Orders placed</span><strong><?= $orderCount ?></strong><small>Across all your purchases</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-vendors" aria-hidden="true">↗</span><div><span>In progress</span><strong><?= $openOrderCount ?></strong><small>Orders not yet delivered</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-products" aria-hidden="true">৳</span><div><span>Total spent</span><strong><?= taka($totalSpent) ?></strong><small>Lifetime order total</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-customers" aria-hidden="true">C</span><div><span>Cart items</span><strong><?= (int)$cartCount ?></strong><small>Ready when you are</small></div></article>
  </section>

  <section class="admin-quick-actions" aria-label="Account actions">
    <a href="my_orders.php"><span class="quick-action-icon" aria-hidden="true">01</span><span><strong>View my orders</strong><small>Check status and purchase details</small></span><b aria-hidden="true">→</b></a>
    <a href="<?= BASE ?>/cart.php"><span class="quick-action-icon" aria-hidden="true">02</span><span><strong>Shopping cart</strong><small><?= (int)$cartCount ?> items in your cart</small></span><b aria-hidden="true">→</b></a>
    <a href="<?= BASE ?>/index.php#category-section"><span class="quick-action-icon" aria-hidden="true">03</span><span><strong>Explore categories</strong><small>Find something from a new shop</small></span><b aria-hidden="true">→</b></a>
  </section>

  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">PURCHASE HISTORY</span><h2>Recent orders</h2></div>
      <a class="admin-back-link" href="my_orders.php">All orders →</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Details</th></tr></thead>
        <tbody>
        <?php if ($recentOrders->num_rows === 0): ?>
          <tr><td colspan="5" class="admin-empty-cell">You haven’t placed an order yet. Browse the storefront to find your first favorite.</td></tr>
        <?php else: ?>
          <?php while ($order = $recentOrders->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= (int)$order['id'] ?></strong></td>
            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
            <td><?= (int)$order['item_count'] ?></td>
            <td><?= taka($order['total']) ?></td>
            <td><a class="text-link" href="my_orders.php">View order items</a></td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
