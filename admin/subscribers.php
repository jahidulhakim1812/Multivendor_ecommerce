<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
if (is_post()) { q('DELETE FROM newsletter WHERE id = ?', [(int)($_POST['id'] ?? 0)]); flash('success', 'Subscriber removed.'); redirect('admin/subscribers.php'); }
if (input('export') === 'csv') csv_download('subscribers.csv', ['Email', 'Subscribed'], array_map('array_values', all('SELECT email, created_at FROM newsletter ORDER BY id DESC')));
$rows = all('SELECT * FROM newsletter ORDER BY id DESC LIMIT 500');
panel_header('admin', 'Newsletter subscribers', 'subscribers');
?>
<div class="toolbar"><span class="text-muted"><?= count($rows) ?> subscribers</span><a class="btn btn-outline-secondary ms-auto" href="?export=csv"><i class="bi bi-download"></i> CSV</a></div>
<div class="card-box p-0"><table class="table tbl align-middle mb-0"><thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['email']) ?></td><td><?= dt($r['created_at']) ?></td><td class="text-end"><form method="post" data-confirm="Remove subscriber?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="3" class="empty">No subscribers yet</td></tr><?php endif; ?></tbody></table></div>
<?php panel_footer();
