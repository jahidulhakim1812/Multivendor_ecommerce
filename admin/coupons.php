<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_role('admin');
$edit = ($_GET['edit'] ?? '') !== '' ? one('SELECT * FROM coupons WHERE id = ?', [(int)$_GET['edit']]) : null;
if (is_post()) {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($act === 'save') {
            $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $_POST['code'] ?? '')); if ($code === '') throw new RuntimeException('Enter a coupon code (letters and numbers).');
            $type = ($_POST['type'] ?? '') === 'fixed' ? 'fixed' : 'percent'; $val = (float)($_POST['value'] ?? 0);
            if ($val <= 0 || ($type === 'percent' && $val > 100)) throw new RuntimeException('Enter a valid discount value.');
            $dup = val('SELECT id FROM coupons WHERE code = ? AND id <> ?', [$code, $id]); if ($dup) throw new RuntimeException('That code already exists.');
            $dt = fn($k) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST[$k] ?? '') ? $_POST[$k] : null;
            $data = ['code' => $code, 'type' => $type, 'value' => $val, 'min_order' => max(0, (float)($_POST['min_order'] ?? 0)), 'max_discount' => ($_POST['max_discount'] ?? '') !== '' ? (float)$_POST['max_discount'] : null,
                'usage_limit' => ($_POST['usage_limit'] ?? '') !== '' ? (int)$_POST['usage_limit'] : null, 'starts_at' => $dt('starts_at'), 'expires_at' => $dt('expires_at'), 'active' => !empty($_POST['active']) ? 1 : 0];
            $id ? update('coupons', $data, 'id = ?', [$id]) : insert('coupons', $data); flash('success', 'Coupon saved.');
        } elseif ($act === 'delete') { q('DELETE FROM coupons WHERE id = ?', [$id]); flash('success', 'Coupon deleted.'); }
    } catch (RuntimeException $ex) { flash('error', e($ex->getMessage())); }
    redirect('admin/coupons.php');
}
$rows = all('SELECT * FROM coupons ORDER BY id DESC');
$e = $edit ?: ['id' => 0, 'code' => '', 'type' => 'percent', 'value' => '', 'min_order' => 0, 'max_discount' => '', 'usage_limit' => '', 'starts_at' => '', 'expires_at' => '', 'active' => 1];
panel_header('admin', 'Coupons', 'coupons');
?>
<div class="row g-3"><div class="col-lg-4"><div class="card-box"><h5><?= $edit ? 'Edit coupon' : 'New coupon' ?></h5><p class="small text-muted">Coupon discounts are funded by the marketplace — vendors still receive their full share.</p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
  <label class="form-label">Code</label><input class="form-control mb-3 text-uppercase" name="code" value="<?= e($e['code']) ?>" required>
  <div class="row"><div class="col-6"><label class="form-label">Type</label><select class="form-select mb-3" name="type"><option value="percent" <?= $e['type'] === 'percent' ? 'selected' : '' ?>>Percent %</option><option value="fixed" <?= $e['type'] === 'fixed' ? 'selected' : '' ?>>Fixed amount</option></select></div><div class="col-6"><label class="form-label">Value</label><input type="number" step="0.01" class="form-control mb-3" name="value" value="<?= e($e['value']) ?>" required></div>
  <div class="col-6"><label class="form-label">Min order</label><input type="number" step="0.01" class="form-control mb-3" name="min_order" value="<?= e($e['min_order']) ?>"></div><div class="col-6"><label class="form-label">Max discount</label><input type="number" step="0.01" class="form-control mb-3" name="max_discount" value="<?= e($e['max_discount']) ?>"></div>
  <div class="col-6"><label class="form-label">Starts</label><input type="date" class="form-control mb-3" name="starts_at" value="<?= e($e['starts_at']) ?>"></div><div class="col-6"><label class="form-label">Expires</label><input type="date" class="form-control mb-3" name="expires_at" value="<?= e($e['expires_at']) ?>"></div></div>
  <label class="form-label">Usage limit</label><input type="number" class="form-control mb-3" name="usage_limit" value="<?= e($e['usage_limit']) ?>" placeholder="Unlimited">
  <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="active" id="ca" value="1" <?= $e['active'] ? 'checked' : '' ?>><label class="form-check-label" for="ca">Active</label></div><button class="btn btn-primary">Save coupon</button> <?php if ($edit): ?><a href="<?= url('admin/coupons.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?></form></div></div>
<div class="col-lg-8"><div class="card-box p-0"><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Code</th><th>Discount</th><th>Min order</th><th>Used</th><th>Valid until</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($rows as $c): ?><tr><td class="fw-bold"><?= e($c['code']) ?></td><td><?= $c['type'] === 'percent' ? e(rtrim(rtrim($c['value'], '0'), '.')) . '%' : e(money($c['value'])) ?></td><td><?= e(money($c['min_order'])) ?></td><td><?= (int)$c['used_count'] ?><?= $c['usage_limit'] ? ' / ' . (int)$c['usage_limit'] : '' ?></td><td><?= $c['expires_at'] ? d($c['expires_at']) : '—' ?></td><td><?= badge($c['active'] ? 'active' : 'hidden') ?></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $c['id'] ?>">Edit</a> <form method="post" class="d-inline" data-confirm="Delete coupon?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="7" class="empty">No coupons</td></tr><?php endif; ?></tbody></table></div></div></div></div>
<?php panel_footer();
