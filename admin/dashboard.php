<?php
require_once '../config.php';
require_role('admin');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Your session expired. Reload the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($id < 1) {
            $error = 'The requested record is invalid.';
        } elseif ($action === 'approve_vendor') {
            $stmt = $conn->prepare("UPDATE users SET status='approved' WHERE id=? AND role='vendor' AND status='pending'");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            if ($stmt->affected_rows === 1) {
                $sent=approval_mail($id); header('Location: dashboard.php?updated=vendor&mail='.(int)$sent);
                exit;
            }
            $error = 'That vendor is no longer pending approval.';
        } elseif ($action === 'remove_vendor') {
            $stmt = $conn->prepare("UPDATE users SET status='pending' WHERE id=? AND role='vendor'");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            if ($stmt->affected_rows === 1) {
                header('Location: dashboard.php?updated=vendor-removed');
                exit;
            }
            $error = 'That vendor could not be found.';
        } elseif ($action === 'delete_product') {
            $stmt = $conn->prepare('UPDATE products SET active=0 WHERE id=?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            if ($stmt->affected_rows === 1) {
                header('Location: dashboard.php?updated=product');
                exit;
            }
            $error = 'That product could not be found.';
        } else {
            $error = 'The requested action is invalid.';
        }
    }
}

$count = fn($sql) => $conn->query($sql)->fetch_assoc()['c'];
$pendingVendors = $count("SELECT COUNT(*) c FROM users WHERE role='vendor' AND status='pending'");
$customerCount = $count("SELECT COUNT(*) c FROM users WHERE role='customer'");
$vendorCount = $count("SELECT COUNT(*) c FROM users WHERE role='vendor'");
$productCount = $count("SELECT COUNT(*) c FROM products");
$orderCount = $count("SELECT COUNT(*) c FROM orders");
$vendors   = $conn->query("SELECT id, name, shop_name, email, phone, address, nid_front, nid_back, status, created_at FROM users WHERE role='vendor' ORDER BY status, id DESC");
$products  = $conn->query("SELECT p.*, u.shop_name FROM products p JOIN users u ON u.id=p.vendor_id ORDER BY p.id DESC");
$orders    = $conn->query("SELECT o.*, COALESCE(u.name, o.full_name) AS cname FROM orders o LEFT JOIN users u ON u.id=o.customer_id ORDER BY o.id DESC");

include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">MULTISHOP CONTROL CENTER</span>
      <h1>Overview</h1>
      <p>Monitor your marketplace and manage sellers, products, and orders.</p>
    </div>
    <time class="admin-date" datetime="<?= date('Y-m-d') ?>"><?= date('l, d F Y') ?></time>
  </div>

  <?php if (($_GET['updated'] ?? '') === 'vendor'): ?><div class="alert success">Vendor approved. <?= ($_GET["mail"] ?? "0") === "1" ? "Confirmation accepted by mail transport." : "Email not sent; configure mail and retry from Marketplace controls." ?></div><?php endif; ?>
  <?php if (($_GET['updated'] ?? '') === 'vendor-removed'): ?><div class="alert success">Vendor suspended; historical records retained.</div><?php endif; ?>
  <?php if (($_GET['updated'] ?? '') === 'product'): ?><div class="alert success">Product removed.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

<?php if ($pendingVendors > 0): ?>
  <div class="admin-notice">
    <span class="admin-notice-icon" aria-hidden="true">!</span>
    <div>
      <strong><?= $pendingVendors ?> pending vendor <?= $pendingVendors === 1 ? 'application' : 'applications' ?></strong>
      <p>Review new sellers before they can list products.</p>
    </div>
    <a class="btn" href="#vendor-management">Review vendors <span aria-hidden="true">→</span></a>
  </div>
<?php endif; ?>

  <section class="admin-stats" aria-label="Marketplace statistics">
    <article class="admin-stat-card"><span class="admin-stat-icon stat-customers" aria-hidden="true">C</span><div><span>Customers</span><strong><?= $customerCount ?></strong><small>Registered accounts</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-vendors" aria-hidden="true">V</span><div><span>Vendors</span><strong><?= $vendorCount ?></strong><small><?= $pendingVendors ?> pending approval</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-products" aria-hidden="true">P</span><div><span>Products</span><strong><?= $productCount ?></strong><small>Across all shops</small></div></article>
    <article class="admin-stat-card"><span class="admin-stat-icon stat-orders" aria-hidden="true">O</span><div><span>Orders</span><strong><?= $orderCount ?></strong><small>Customer purchases</small></div></article>
  </section>

  <section class="admin-quick-actions" aria-label="Quick actions">
    <a href="categories.php"><span class="quick-action-icon" aria-hidden="true">01</span><span><strong>Manage categories</strong><small>Names and homepage images</small></span><b aria-hidden="true">→</b></a>
    <a href="sliders.php"><span class="quick-action-icon" aria-hidden="true">02</span><span><strong>Homepage hero</strong><small>Upload and organize slides</small></span><b aria-hidden="true">→</b></a>
    <a href="<?= BASE ?>/index.php" target="_blank" rel="noopener"><span class="quick-action-icon" aria-hidden="true">03</span><span><strong>View storefront</strong><small>See the customer experience</small></span><b aria-hidden="true">↗</b></a>
  </section>

  <section class="admin-data-section" id="vendor-management">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">SELLER ACCOUNTS</span><h2>Vendors</h2></div>
      <span class="admin-section-count"><?= $vendorCount ?> total</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Vendor</th><th>Shop</th><th>Email</th><th>Phone</th><th>Status</th><th>NID documents</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($vendors->num_rows === 0): ?>
          <tr><td colspan="8" class="admin-empty-cell">No vendors have registered yet.</td></tr>
        <?php else: ?>
          <?php while ($v = $vendors->fetch_assoc()): ?>
          <tr>
            <td><strong><?= e($v['name']) ?></strong></td>
            <td><?= e($v['shop_name'] ?: '—') ?></td>
            <td><?= e($v['email']) ?></td>
            <td>
              <?= e($v['phone'] ?: '—') ?>
              <?php if ($v['address']): ?><details><summary>Address</summary><?= nl2br(e($v['address'])) ?></details><?php endif; ?>
            </td>
            <td><span class="status-badge status-<?= e($v['status']) ?>"><?= e(ucfirst($v['status'])) ?></span></td>
            <td>
              <?php if ($v['nid_front'] && $v['nid_back']): ?>
                <a href="<?= BASE ?>/admin/vendor-document.php?vendor_id=<?= (int)$v['id'] ?>&amp;side=front" target="_blank" rel="noopener">Front</a>
                ·
                <a href="<?= BASE ?>/admin/vendor-document.php?vendor_id=<?= (int)$v['id'] ?>&amp;side=back" target="_blank" rel="noopener">Back</a>
              <?php else: ?>
                <span class="muted">Not submitted</span>
              <?php endif; ?>
            </td>
            <td><?= date('d M Y', strtotime($v['created_at'])) ?></td>
            <td>
              <div class="admin-row-actions">
                <?php if ($v['status'] === 'pending'): ?>
                  <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="approve_vendor">
                    <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                    <button class="btn btn-small" type="submit">Approve</button>
                  </form>
                <?php endif; ?>
                <form method="post" onsubmit="return confirm('Suspend this vendor?')">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="remove_vendor">
                  <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                  <button class="btn btn-small btn-danger-outline" type="submit">Suspend</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">CATALOG</span><h2>All products</h2></div>
      <span class="admin-section-count"><?= $productCount ?> total</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Product</th><th>Shop</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
        <tbody>
        <?php if ($products->num_rows === 0): ?>
          <tr><td colspan="5" class="admin-empty-cell">Products will appear here when vendors add them.</td></tr>
        <?php else: ?>
          <?php while ($p = $products->fetch_assoc()): ?>
          <tr>
            <td><strong><?= e($p['name']) ?></strong></td>
            <td><?= e($p['shop_name']) ?></td>
            <td><?= taka($p['sale_price'] ?: $p['price']) ?></td>
            <td><span class="stock-badge <?= (int)$p['stock'] > 0 ? 'stock-available' : 'stock-empty' ?>"><?= (int)$p['stock'] ?> in stock</span></td>
            <td>
              <form method="post" onsubmit="return confirm('Delete this product?')">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete_product">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-small btn-danger-outline" type="submit">Delete</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">CUSTOMER ACTIVITY</span><h2>All orders</h2></div>
      <span class="admin-section-count"><?= $orderCount ?> total</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table">
        <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Placed</th></tr></thead>
        <tbody>
        <?php if ($orders->num_rows === 0): ?>
          <tr><td colspan="5" class="admin-empty-cell">Orders will appear here after a customer checks out.</td></tr>
        <?php else: ?>
          <?php while ($o = $orders->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= (int)$o['id'] ?></strong></td>
            <td><?= e($o['cname']) ?></td>
            <td><?= e($o['phone']) ?></td>
            <td><?= taka($o['total']) ?></td>
            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include '../includes/footer.php'; ?>
