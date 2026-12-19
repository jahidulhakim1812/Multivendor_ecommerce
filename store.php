<?php
require __DIR__ . '/includes/bootstrap.php';
$v = one("SELECT * FROM vendors WHERE slug = ? AND status = 'active'", [input('slug')]);
if (!$v) { http_response_code(404); store_header('Store not found'); echo '<div class="container"><div class="box empty my-5"><i class="bi bi-shop"></i><h4>Store not found</h4><a class="btn btn-primary" href="' . url('sellers.php') . '">All sellers</a></div></div>'; store_footer(); exit; }
$per = 20; $total = (int)val("SELECT COUNT(*) FROM products WHERE vendor_id = ? AND status = 'active'", [$v['id']]);
$off = (page_no() - 1) * $per;
$items = all(PRODUCT_SELECT . " WHERE p.vendor_id = ? AND p.status = 'active' ORDER BY p.is_featured DESC, p.created_at DESC LIMIT $per OFFSET $off", [$v['id']]);
$sold = (int)val("SELECT COALESCE(SUM(qty),0) FROM order_items WHERE vendor_id = ? AND status = 'delivered'", [$v['id']]);
store_header($v['store_name'], 'sellers');
?>
<div class="container pt-3">
  <div class="store-banner" style="<?= $v['banner'] ? 'background-image:url(' . e(upload_url($v['banner'])) . ')' : '' ?>"></div>
  <div class="store-head"><?= vendor_avatar($v) ?><div class="pb-2 flex-grow-1"><h1 class="h3 mb-0"><?= e($v['store_name']) ?> <?php if ($v['is_verified']): ?><i class="bi bi-patch-check-fill text-success fs-5" title="Verified seller"></i><?php endif; ?></h1>
    <div class="small text-muted"><?= e($v['tagline']) ?></div></div>
    <div class="pb-2 d-flex gap-4 small"><div><b class="d-block fs-5"><?= number_format($v['rating_avg'], 1) ?></b>Rating</div><div><b class="d-block fs-5"><?= num($total) ?></b>Products</div><div><b class="d-block fs-5"><?= num($sold) ?></b>Items sold</div><div><b class="d-block fs-5"><?= date('Y', strtotime($v['created_at'])) ?></b>Joined</div></div></div>
  <?php if ($v['description']): ?><div class="box mt-3 small"><?= nl2br(e($v['description'])) ?><?php if ($v['city']): ?><div class="text-muted mt-2"><i class="bi bi-geo-alt"></i> <?= e($v['city']) ?></div><?php endif; ?></div><?php endif; ?>
  <h5 class="mt-4 mb-3">Products from this store</h5>
  <?php if ($items): ?><div class="grid-shop"><?php foreach ($items as $p) echo product_card($p); ?></div><?= pager($total, $per) ?><?php else: ?><div class="box empty"><i class="bi bi-box-seam"></i>This store has not listed any products yet.</div><?php endif; ?>
</div>
<?php store_footer();
