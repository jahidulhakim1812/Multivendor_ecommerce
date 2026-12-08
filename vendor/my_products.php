<?php
require_once '../config.php';
require_role('vendor');
$vid = (int)$_SESSION['user']['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Your session expired. Reload the page and try again.';
    } elseif (($_POST['action'] ?? '') !== 'delete_product' || (int)($_POST['id'] ?? 0) < 1) {
        $error = 'The product request is invalid.';
    } else {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare('UPDATE products SET active=0 WHERE id = ? AND vendor_id = ?');
        $stmt->bind_param('ii', $id, $vid);
        $stmt->execute();
        if ($stmt->affected_rows === 1) {
            header('Location: my_products.php?deleted=1');
            exit;
        }
        $error = 'That product could not be found in your shop.';
    }
}

$stmt = $conn->prepare('SELECT p.id, p.name, p.image, p.price, p.sale_price, p.stock, c.name AS category
    FROM products p JOIN categories c ON c.id = p.category_id
    WHERE p.vendor_id = ? AND p.active=1 ORDER BY p.id DESC');
$stmt->bind_param('i', $vid);
$stmt->execute();
$rows = $stmt->get_result();

include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">SHOP CATALOG</span>
      <h1>My products</h1>
      <p>Manage your listings, prices, and available stock.</p>
    </div>
    <a class="admin-back-link" href="product_form.php">+ Add a product</a>
  </div>
  <?php if (($_GET['saved'] ?? '') === '1'): ?><div class="alert success">Product saved.</div><?php endif; ?>
  <?php if (($_GET['deleted'] ?? '') === '1'): ?><div class="alert success">Product deleted.</div><?php endif; ?>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <section class="admin-data-section">
    <div class="admin-section-heading">
      <div><span class="admin-eyebrow">YOUR LISTINGS</span><h2>Product inventory</h2></div>
      <span class="admin-section-count"><?= $rows->num_rows ?> products</span>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-data-table vendor-product-table">
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($rows->num_rows === 0): ?>
          <tr><td colspan="5" class="admin-empty-cell">You haven’t listed any products yet. Add your first product to start building your shop.</td></tr>
        <?php else: ?>
          <?php while ($product = $rows->fetch_assoc()): ?>
          <tr>
            <td>
              <div class="vendor-product-identity">
                <?php if ($product['image']): ?>
                  <img src="<?= BASE ?>/uploads/<?= rawurlencode($product['image']) ?>" alt="">
                <?php else: ?>
                  <span class="vendor-product-placeholder" aria-hidden="true"><?= e(strtoupper(substr($product['name'], 0, 1))) ?></span>
                <?php endif; ?>
                <strong><?= e($product['name']) ?></strong>
              </div>
            </td>
            <td><?= e($product['category']) ?></td>
            <td><?= taka($product['sale_price'] ?: $product['price']) ?></td>
            <td><span class="stock-badge <?= (int)$product['stock'] > 5 ? 'stock-available' : 'stock-empty' ?>"><?= (int)$product['stock'] ?> in stock</span></td>
            <td>
              <div class="admin-row-actions admin-row-actions-horizontal">
                <a class="btn btn-small" href="product_form.php?id=<?= (int)$product['id'] ?>">Edit</a>
                <form method="post" onsubmit="return confirm('Delete this product?')">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_product">
                  <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                  <button class="btn btn-small btn-danger-outline" type="submit">Delete</button>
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
</main>
<?php include '../includes/footer.php'; ?>
