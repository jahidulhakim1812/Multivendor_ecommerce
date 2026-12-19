<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('vendor'); $v = current_vendor();
$rows = all("SELECT r.*, u.name, p.name pname FROM reviews r JOIN users u ON u.id = r.user_id JOIN products p ON p.id = r.product_id WHERE p.vendor_id = ? AND r.status = 'approved' ORDER BY r.id DESC LIMIT 100", [$v['id']]);
panel_header('vendor', 'Customer reviews', 'reviews');
?>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Comment</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['pname']) ?></td><td><?= e($r['name']) ?><div class="small text-muted"><?= d($r['created_at']) ?></div></td><td><?= stars($r['rating'], null, false) ?></td><td class="small"><?= e($r['comment']) ?></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="4" class="empty"><i class="bi bi-star"></i>No reviews yet</td></tr><?php endif; ?></tbody></table></div></div>
<?php panel_footer();
