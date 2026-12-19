<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_post() && ($_POST['action'] ?? '') === 'clear') { $_SESSION['compare'] = []; redirect('compare.php'); }
$ids = array_map('intval', $_SESSION['compare'] ?? []);
$items = [];
if ($ids) { $in = implode(',', array_fill(0, count($ids), '?')); $items = all(PRODUCT_SELECT . " WHERE p.id IN ($in) AND " . VISIBLE, $ids); }
store_header('Compare products');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / Compare</div><div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Compare products</h1><?php if ($items): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="btn btn-sm btn-outline-secondary">Clear all</button></form><?php endif; ?></div>
<?php if (!$items): ?><div class="box empty"><i class="bi bi-arrow-left-right"></i><h5>Nothing to compare yet</h5><p>Use the compare icon on up to 4 products to see them side by side.</p><a class="btn btn-primary" href="<?= url('shop.php') ?>">Browse products</a></div>
<?php else: $rows = ['Price' => fn($p) => '<b class="text-primary">' . e(money(eff_price($p))) . '</b>' . (discount_pct($p) ? ' <s class="text-muted small">' . e(money($p['price'])) . '</s>' : ''), 'Brand' => fn($p) => e($p['brand_name'] ?: '—'), 'Category' => fn($p) => e($p['cat_name']), 'Seller' => fn($p) => e($p['store_name']), 'Rating' => fn($p) => stars($p['rating_avg'], $p['rating_count']), 'Availability' => fn($p) => $p['stock'] > 0 ? '<span class="text-success">In stock</span>' : '<span class="text-danger">Out of stock</span>', 'Summary' => fn($p) => '<span class="small">' . e(text_excerpt($p['short_desc'], 110)) . '</span>']; ?>
<div class="box p-0"><div class="table-responsive"><table class="table align-top mb-0"><tr><th style="width:140px"></th><?php foreach ($items as $p): ?><td style="min-width:200px"><div style="height:120px;border-radius:10px;overflow:hidden;background:#fbf9ff" class="mb-2"><?= thumb($p) ?></div><a class="fw-semibold text-dark" href="<?= e(product_url($p)) ?>"><?= e($p['name']) ?></a><div class="mt-2 d-flex gap-2"><button class="btn btn-primary btn-sm" data-add="<?= (int)$p['id'] ?>"><i class="bi bi-cart3"></i> Add</button><button class="btn btn-outline-danger btn-sm" data-compare="<?= (int)$p['id'] ?>" onclick="setTimeout(function(){location.reload()},500)">Remove</button></div></td><?php endforeach; ?></tr>
<?php foreach ($rows as $label => $fn): ?><tr><th class="text-muted small"><?= $label ?></th><?php foreach ($items as $p): ?><td><?= $fn($p) ?></td><?php endforeach; ?></tr><?php endforeach; ?></table></div></div><?php endif; ?></div>
<?php store_footer();
