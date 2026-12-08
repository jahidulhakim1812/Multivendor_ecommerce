<?php
require_once '../config.php';
require_role('vendor');
$vid = (int)$_SESSION['user']['id'];
$id = (int)($_GET['id'] ?? 0);
$p = ['name' => '', 'description' => '', 'price' => '', 'sale_price' => '', 'is_featured' => 0, 'is_flash_sale' => 0, 'stock' => '', 'category_id' => 0, 'image' => ''];

if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ? AND vendor_id = ?');
    $stmt->bind_param('ii', $id, $vid);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if (!$product) {
        http_response_code(404);
        exit('Product not found.');
    }
    $p = $product;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cost = filter_var($_POST['unit_cost'] ?? '', FILTER_VALIDATE_FLOAT);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priceInput = trim($_POST['price'] ?? '');
    $saleInput = trim($_POST['sale_price'] ?? '');
    $stockInput = trim($_POST['stock'] ?? '');
    $price = is_numeric($priceInput) ? (float)$priceInput : 0;
    $salePrice = $saleInput === '' ? null : (is_numeric($saleInput) ? (float)$saleInput : 0);
    $stock = filter_var($stockInput, FILTER_VALIDATE_INT);
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isFlashSale = isset($_POST['is_flash_sale']) ? 1 : 0;
    $p = array_merge($p, [
        'name' => $name,
        'description' => $description,
        'price' => $priceInput,
        'sale_price' => $saleInput,
        'stock' => $stockInput,
        'category_id' => $categoryId,
        'is_featured' => $isFeatured,
        'is_flash_sale' => $isFlashSale
    ]);

    if (!verify_csrf_token()) {
        $error = 'Your session expired. Reload the page and try again.';
    } elseif (!preg_match('/^.{1,150}$/us', $name)) {
        $error = 'Enter a product name of 1 to 150 characters.';
    } elseif ($cost === false || $cost < 0) { $error='Enter a valid unit cost.';
    } elseif ($price <= 0) {
        $error = 'Enter a valid product price greater than zero.';
    } elseif ($salePrice !== null && ($salePrice <= 0 || $salePrice >= $price)) {
        $error = 'A sale price must be greater than zero and lower than the regular price.';
    } elseif ($stock === false || $stock < 0) {
        $error = 'Enter a valid stock quantity of zero or more.';
    } elseif ($categoryId < 1) {
        $error = 'Choose a product category.';
    } else {
        $categoryCheck = $conn->prepare('SELECT id FROM categories WHERE id = ?');
        $categoryCheck->bind_param('i', $categoryId);
        $categoryCheck->execute();
        if (!$categoryCheck->get_result()->fetch_assoc()) {
            $error = 'Choose a category that still exists.';
        }
    }

    if ($error === '') {
        try {
            $uploadedImage = upload_managed_image('image', 'product_');
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
            $uploadedImage = null;
        }

        if ($error === '') {
            $image = $uploadedImage ?: $p['image'];
            if ($id > 0) {
                $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=?, sale_price=?, stock=?, category_id=?, image=?, is_featured=?, is_flash_sale=? WHERE id=? AND vendor_id=?');
                $stmt->bind_param('ssddiisiiii', $name, $description, $price, $salePrice, $stock, $categoryId, $image, $isFeatured, $isFlashSale, $id, $vid);
            } else {
                $stmt = $conn->prepare('INSERT INTO products (vendor_id, category_id, name, description, price, sale_price, stock, image, is_featured, is_flash_sale) VALUES (?,?,?,?,?,?,?,?,?,?)');
                $stmt->bind_param('iissddisii', $vid, $categoryId, $name, $description, $price, $salePrice, $stock, $image, $isFeatured, $isFlashSale);
            }
            $stmt->execute();
            $savedId=$id ?: $conn->insert_id; db('UPDATE products SET unit_cost=? WHERE id=? AND vendor_id=?','dii',$cost,$savedId,$vid);
            header('Location: my_products.php?saved=1');
            exit;
        }
    }
}

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name');
include '../includes/header.php';
?>
<main class="admin-page">
  <div class="admin-page-header">
    <div>
      <span class="admin-eyebrow">SHOP CATALOG</span>
      <h1><?= $id > 0 ? 'Edit product' : 'Add a product' ?></h1>
      <p>Provide clear details so customers can find and order your item.</p>
    </div>
    <a class="admin-back-link" href="my_products.php">← Back to products</a>
  </div>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

  <form class="box panel-form vendor-product-form" method="post" enctype="multipart/form-data">
    <div class="admin-card-heading"><div><span class="admin-eyebrow">PRODUCT DETAILS</span><h2>Listing information</h2></div></div>
    <label>Unit purchase cost (BDT)</label><input type="number" name="unit_cost" min="0" step="0.01" required value="<?= e($p['unit_cost'] ?? 0) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label for="product-name">Product name</label>
    <input id="product-name" name="name" maxlength="150" value="<?= e($p['name']) ?>" required>

    <label for="product-category">Category</label>
    <select id="product-category" name="category_id" required>
      <option value="">Choose a category</option>
      <?php while ($category = $categories->fetch_assoc()): ?>
        <option value="<?= (int)$category['id'] ?>" <?= (int)$p['category_id'] === (int)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="product-description">Description</label>
    <textarea id="product-description" name="description" rows="5" placeholder="Describe the product, its features, and what customers should know."><?= e($p['description']) ?></textarea>

    <div class="vendor-form-grid">
      <div>
        <label for="product-price">Regular price (BDT)</label>
        <input id="product-price" type="number" step="0.01" min="0.01" name="price" value="<?= e($p['price']) ?>" required>
      </div>
      <div>
        <label for="product-sale-price">Sale price (optional)</label>
        <input id="product-sale-price" type="number" step="0.01" min="0.01" name="sale_price" value="<?= e($p['sale_price']) ?>">
      </div>
      <div>
        <label for="product-stock">Available stock</label>
        <input id="product-stock" type="number" min="0" name="stock" value="<?= e($p['stock']) ?>" required>
      </div>
    </div>

    <div class="vendor-product-options">
      <label><input type="checkbox" name="is_featured" <?= $p['is_featured'] ? 'checked' : '' ?>> Feature this product</label>
      <label><input type="checkbox" name="is_flash_sale" <?= $p['is_flash_sale'] ? 'checked' : '' ?>> Include in flash sale</label>
    </div>

    <label for="product-image">Product image (optional, JPG/PNG/GIF/WebP; max 5 MB)</label>
    <?php if (!empty($p['image'])): ?>
      <img class="vendor-current-image" src="<?= BASE ?>/uploads/<?= rawurlencode($p['image']) ?>" alt="Current product image">
    <?php endif; ?>
    <input id="product-image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">

    <div class="vendor-form-actions">
      <button class="btn" type="submit"><?= $id > 0 ? 'Save changes' : 'Create product' ?></button>
      <a class="admin-back-link" href="my_products.php">Cancel</a>
    </div>
  </form>
</main>
<?php include '../includes/footer.php'; ?>
