<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
if (is_post()) {
    $r = one('SELECT * FROM reviews WHERE id = ?', [(int)($_POST['id'] ?? 0)]);
    if ($r) { if (($_POST['action'] ?? '') === 'delete') q('DELETE FROM reviews WHERE id = ?', [$r['id']]); else update('reviews', ['status' => $r['status'] === 'approved' ? 'hidden' : 'approved'], 'id = ?', [$r['id']]); update_ratings((int)$r['product_id']); flash('success', 'Review updated.'); }
    redirect('admin/reviews.php');
}
$per = 25; $total = (int)val('SELECT COUNT(*) FROM reviews');
$rows = all("SELECT r.*, u.name, p.name pname FROM reviews r JOIN users u ON u.id = r.user_id JOIN products p ON p.id = r.product_id ORDER BY r.id DESC LIMIT $per OFFSET " . ((page_no() - 1) * $per));
panel_header('admin', 'Reviews', 'reviews');
?>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Comment</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['pname']) ?></td><td><?= e($r['name']) ?><div class="small text-muted"><?= d($r['created_at']) ?></div></td><td><?= stars($r['rating'], null, false) ?></td><td class="small" style="max-width:300px"><?= e($r['comment']) ?></td><td><?= badge($r['status']) ?></td>
<td class="text-end text-nowrap"><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-secondary"><?= $r['status'] === 'approved' ? 'Hide' : 'Show' ?></button></form> <form method="post" class="d-inline" data-confirm="Delete this review?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="empty"><i class="bi bi-chat-square-text"></i>No reviews yet</td></tr><?php endif; ?></tbody></table></div></div><?= pager($total, $per) ?>
<?php panel_footer();
