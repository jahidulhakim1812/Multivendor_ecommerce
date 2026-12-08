<?php
require_once 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT p.*, u.shop_name, c.name AS cat_name FROM products p
    JOIN users u ON u.id = p.vendor_id JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.active=1 AND u.status='approved'");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
include 'includes/header.php';
if (!$p) { echo '<p>Product not found.</p>'; include 'includes/footer.php'; exit; }
?>
<div class="detail">
  <div class="detail-image">
    <?php if ($p['image']): ?>
      <img src="<?= BASE ?>/uploads/<?= rawurlencode($p['image']) ?>" alt="<?= e($p['name']) ?>">
    <?php else: ?>
      <div class="detail-image-placeholder" role="img" aria-label="No product image available">
        <span aria-hidden="true">M</span>
        <strong>No product image</strong>
      </div>
    <?php endif; ?>
  </div>
  <div>
    <h1><?= e($p['name']) ?></h1>
    <p class="muted">Category: <?= e($p['cat_name']) ?> | Sold by <b><?= e($p['shop_name']) ?></b></p>
    <div class="price" style="font-size:26px"><?= taka($p['is_flash_sale'] && $p['sale_price'] ? $p['sale_price'] : $p['price']) ?></div>
    <p><?= nl2br(e($p['description'])) ?></p>
    <p>Stock: <?= (int)$p['stock'] ?></p>
    <?php if ($p['stock'] > 0): ?>
    <form method="post" action="cart.php"><?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
      <button class="btn">Add to Cart</button>
    </form>
    <?php else: ?><p style="color:red">Out of stock</p><?php endif; ?>
  </div>
</div>
<?php if(($_SESSION['user']['role']??'')==='customer'): ?><form method="post" action="wishlist.php"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><button class="btn">Save to wishlist</button></form><?php endif; ?><p><a href="reviews.php?id=<?= $id ?>">Read or write verified purchase reviews</a></p><?php include 'includes/footer.php'; ?>
