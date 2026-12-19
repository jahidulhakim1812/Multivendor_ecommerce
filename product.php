<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = input('slug');
$p = one(PRODUCT_SELECT . ' WHERE p.slug = ? AND ' . VISIBLE, [$slug]);
if (!$p) { http_response_code(404); store_header('Not found'); echo '<div class="container"><div class="box empty my-5"><i class="bi bi-emoji-frown"></i><h4>Product not found</h4><a class="btn btn-primary" href="' . url('shop.php') . '">Browse products</a></div></div>'; store_footer(); exit; }
q('UPDATE products SET views = views + 1 WHERE id = ?', [$p['id']]);
$vendor = one('SELECT * FROM vendors WHERE id = ?', [$p['vendor_id']]);
$imgs = all('SELECT image FROM product_images WHERE product_id = ? ORDER BY sort_order, id', [$p['id']]);
$gallery = []; if ($p['image']) $gallery[] = $p['image']; foreach ($imgs as $i) $gallery[] = $i['image'];
$gallery = array_values(array_unique($gallery));

$cu = current_user('customer');
if (is_post() && ($_POST['action'] ?? '') === 'review') {
    if (!$cu) { flash('error', 'Please sign in to write a review.'); redirect('login.php?next=' . urlencode('product.php?slug=' . $p['slug'])); }
    $bought = val("SELECT 1 FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.product_id = ? AND o.customer_id = ? AND oi.status = 'delivered' LIMIT 1", [$p['id'], $cu['id']]);
    $rating = (int)($_POST['rating'] ?? 0);
    if (!$bought) flash('error', 'Only customers who received this product can review it.');
    elseif ($rating < 1 || $rating > 5) flash('error', 'Please choose a star rating.');
    else {
        q('INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), status = \'approved\'', [$p['id'], $cu['id'], $rating, mb_substr(trim($_POST['comment'] ?? ''), 0, 1000)]);
        update_ratings((int)$p['id']); flash('success', 'Thanks for your review!');
    }
    redirect('product.php?slug=' . urlencode($p['slug']) . '#reviews');
}
$reviews = all("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.product_id = ? AND r.status = 'approved' ORDER BY r.created_at DESC LIMIT 20", [$p['id']]);
$canReview = $cu && val("SELECT 1 FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.product_id = ? AND o.customer_id = ? AND oi.status = 'delivered' LIMIT 1", [$p['id'], $cu['id']]);
$related = all(PRODUCT_SELECT . ' WHERE ' . VISIBLE . ' AND p.category_id = ? AND p.id <> ? ORDER BY p.sold_count DESC LIMIT 5', [$p['category_id'], $p['id']]);
$price = eff_price($p); $d = discount_pct($p);
$wish = in_array((int)$p['id'], wishlist_ids());

store_header($p['name']);
?>
<div class="container">
  <div class="crumbs"><a href="<?= url() ?>">Home</a> / <a href="<?= url('shop.php?cat=' . $p['cat_slug']) ?>"><?= e($p['cat_name']) ?></a> / <span><?= e($p['name']) ?></span></div>
  <div class="box"><div class="row g-4">
    <div class="col-md-5">
      <div class="gallery-main" id="mainImg"><?php if ($gallery): ?><img src="<?= e(upload_url($gallery[0])) ?>" alt="<?= e($p['name']) ?>"><?php else: echo thumb($p); endif; ?></div>
      <?php if (count($gallery) > 1): ?><div class="thumbs"><?php foreach ($gallery as $i => $g): ?><button type="button" class="<?= $i ? '' : 'on' ?>" data-thumb data-html="<?= e('<img src="' . upload_url($g) . '" alt="">') ?>"><img src="<?= e(upload_url($g)) ?>" alt=""></button><?php endforeach; ?></div><?php endif; ?>
    </div>
    <div class="col-md-7">
      <?php if ($p['brand_name']): ?><a class="small text-muted" href="<?= url('shop.php?brand=' . urlencode(slugify($p['brand_name']))) ?>"><?= e($p['brand_name']) ?></a><?php endif; ?>
      <h1 class="h3 mt-1"><?= e($p['name']) ?></h1>
      <div class="d-flex align-items-center gap-3 mb-2"><?= stars($p['rating_avg'], null, false) ?> <span class="small text-muted"><?= number_format($p['rating_avg'], 1) ?> (<?= num($p['rating_count']) ?> reviews) &middot; <?= num($p['sold_count']) ?> sold</span></div>
      <div class="mb-3"><span class="price-big"><?= e(money($price)) ?></span><?php if ($d): ?> <s class="text-muted ms-2"><?= e(money($p['price'])) ?></s> <span class="badge text-bg-danger ms-1">-<?= $d ?>%</span><?php endif; ?></div>
      <?php if ($p['short_desc']): ?><p class="text-muted"><?= e($p['short_desc']) ?></p><?php endif; ?>
      <div class="mb-3 small"><?php if ($p['stock'] > 0): ?><span class="text-success"><i class="bi bi-check-circle-fill"></i> In stock<?= $p['stock'] <= 10 ? ' — only ' . (int)$p['stock'] . ' left' : '' ?></span><?php else: ?><span class="text-danger"><i class="bi bi-x-circle-fill"></i> Out of stock</span><?php endif; ?> &nbsp;&middot;&nbsp; Sold by <a class="fw-semibold" href="<?= url('store.php?slug=' . urlencode($p['store_slug'])) ?>"><?= e($p['store_name']) ?></a><?= $vendor['is_verified'] ? ' <i class="bi bi-patch-check-fill text-success" title="Verified seller"></i>' : '' ?></div>
      <?php if ($p['stock'] > 0): ?>
      <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <div class="qty"><button type="button" data-step="-1">−</button><input type="number" id="qtyIn" value="1" min="1" max="<?= min(20, (int)$p['stock']) ?>" aria-label="Quantity"><button type="button" data-step="1">+</button></div>
        <button class="btn btn-primary px-4" data-add="<?= (int)$p['id'] ?>" data-qty="#qtyIn"><i class="bi bi-cart-plus me-1"></i> Add to cart</button>
        <button class="btn btn-accent px-4" data-add="<?= (int)$p['id'] ?>" data-qty="#qtyIn" data-buy="1">Buy now</button>
      </div><?php endif; ?>
      <div class="d-flex gap-3 small"><button class="btn btn-link p-0 <?= $wish ? 'on' : '' ?>" data-wish="<?= (int)$p['id'] ?>"><i class="bi bi-heart<?= $wish ? '-fill' : '' ?>"></i> Wishlist</button><button class="btn btn-link p-0" data-compare="<?= (int)$p['id'] ?>"><i class="bi bi-arrow-left-right"></i> Compare</button></div>
      <hr><div class="row small g-2 text-muted"><div class="col-6"><i class="bi bi-truck text-primary"></i> Delivery from <?= e(money(shipping_fee('inside'))) ?></div><div class="col-6"><i class="bi bi-arrow-repeat text-primary"></i> 7-day easy returns</div><div class="col-6"><i class="bi bi-shield-check text-primary"></i> Secure payment</div><div class="col-6"><i class="bi bi-upc text-primary"></i> SKU: <?= e($p['sku'] ?: '—') ?></div></div>
    </div></div></div>
  <div class="box mt-3"><h5>Description</h5><div><?= $p['description'] ? $p['description'] : '<p class="text-muted">No description provided.</p>' ?></div></div>
  <div class="box mt-3" id="reviews"><h5>Customer reviews (<?= count($reviews) ?>)</h5>
    <?php foreach ($reviews as $r): ?><div class="border-bottom py-2"><b><?= e($r['name']) ?></b> <?= stars($r['rating'], null, false) ?> <small class="text-muted ms-2"><?= d($r['created_at']) ?></small><div><?= e($r['comment']) ?></div></div><?php endforeach; ?>
    <?php if (!$reviews): ?><p class="text-muted">No reviews yet.</p><?php endif; ?>
    <?php if ($canReview): ?><form method="post" class="mt-3"><?= csrf_field() ?><input type="hidden" name="action" value="review"><h6>Write a review</h6>
      <select name="rating" class="form-select w-auto mb-2" required><option value="">Rating…</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= str_repeat('★', $i) ?> (<?= $i ?>)</option><?php endfor; ?></select>
      <textarea name="comment" class="form-control mb-2" rows="3" maxlength="1000" placeholder="Share your experience"></textarea><button class="btn btn-primary btn-sm">Submit review</button></form><?php endif; ?>
  </div>
  <?php if ($related): ?><section class="sec mt-4"><div class="sec-head"><h2>You may also like</h2></div><div class="grid5"><?php foreach ($related as $r) echo product_card($r); ?></div></section><?php endif; ?>
</div>
<?php store_footer();
