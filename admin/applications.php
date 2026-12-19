<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$status = $_GET['status'] ?? 'pending';
if (!in_array($status, ['pending', 'approved', 'rejected', 'all'])) $status = 'pending';
$w = $status === 'all' ? '1' : 'status = ?'; $a = $status === 'all' ? [] : [$status];
$rows = all("SELECT * FROM vendor_applications WHERE $w ORDER BY id DESC LIMIT 200", $a);
$counts = array_column(all('SELECT status, COUNT(*) n FROM vendor_applications GROUP BY status'), 'n', 'status');
panel_header('admin', 'Seller applications', 'applications');
?>
<ul class="nav nav-pills mb-3"><?php foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $k => $l): ?><li class="nav-item"><a class="nav-link <?= $status === $k ? 'active' : '' ?>" href="?status=<?= $k ?>"><?= $l ?><?= isset($counts[$k]) ? ' (' . $counts[$k] . ')' : '' ?></a></li><?php endforeach; ?></ul>
<div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Ref</th><th>Store / owner</th><th>Contact</th><th>Applied</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td class="fw-semibold"><?= e($r['ref']) ?></td><td><b><?= e($r['store_name']) ?></b><div class="small text-muted"><?= e($r['owner_name']) ?> · <?= e($r['category_interest']) ?></div></td><td class="small"><?= e($r['email']) ?><br><?= e($r['phone']) ?></td><td><?= dt($r['created_at'], 'd M Y') ?></td><td><?= badge($r['status']) ?></td><td class="text-end"><a class="btn btn-sm btn-<?= $r['status'] === 'pending' ? 'primary' : 'outline-primary' ?>" href="<?= url('admin/application.php?id=' . $r['id']) ?>"><?= $r['status'] === 'pending' ? 'Review' : 'View' ?></a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6" class="empty"><i class="bi bi-inbox"></i>No <?= $status === 'all' ? '' : e($status) ?> applications</td></tr><?php endif; ?></tbody></table></div></div>
<?php panel_footer();
