<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('customer');
$err = '';
if (is_post()) {
    if (($_POST['action'] ?? '') === 'profile') {
        $name = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? '');
        if ($name === '') $err = 'Name is required.'; elseif ($phone !== '' && !valid_phone($phone)) $err = 'Enter a valid phone number.';
        else { update('users', ['name' => $name, 'phone' => $phone ?: null, 'address' => trim($_POST['address'] ?? ''), 'city' => trim($_POST['city'] ?? '')], 'id = ?', [$u['id']]); flash('success', 'Profile saved.'); redirect('customer/account.php'); }
    } elseif (($_POST['action'] ?? '') === 'password') {
        if (!password_verify($_POST['current'] ?? '', $u['password_hash'])) $err = 'Current password is incorrect.';
        elseif ($e = strong_password($_POST['new'] ?? '')) $err = $e;
        else { update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT)], 'id = ?', [$u['id']]); flash('success', 'Password changed.'); redirect('customer/account.php'); }
    }
}
$stats = one("SELECT COUNT(*) n, COALESCE(SUM(total),0) s FROM orders WHERE customer_id = ? AND status <> 'cancelled'", [$u['id']]);
$recent = all('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 5', [$u['id']]);
store_header('My account');
?>
<div class="container"><div class="crumbs"><a href="<?= url() ?>">Home</a> / My account</div>
<div class="row g-3"><div class="col-lg-4"><div class="box mb-3"><h6>Hello, <?= e($u['name']) ?></h6><div class="small text-muted mb-3"><?= e($u['email']) ?></div><div class="d-flex gap-4"><div><b class="fs-4 d-block"><?= (int)$stats['n'] ?></b><small class="text-muted">Orders</small></div><div><b class="fs-4 d-block"><?= e(money($stats['s'])) ?></b><small class="text-muted">Spent</small></div></div><hr><a class="btn btn-outline-primary btn-sm" href="<?= url('customer/orders.php') ?>">All orders</a> <a class="btn btn-outline-secondary btn-sm" href="<?= url('wishlist.php') ?>">Wishlist</a></div></div>
<div class="col-lg-8"><?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<div class="box mb-3"><h5>Profile &amp; default delivery address</h5><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="profile">
  <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($u['name']) ?>" required></div><div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($u['phone']) ?>"></div>
  <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address" rows="2"><?= e($u['address']) ?></textarea></div><div class="col-md-6"><label class="form-label">City</label><input class="form-control" name="city" value="<?= e($u['city']) ?>"></div><div class="col-12"><button class="btn btn-primary">Save profile</button></div></form></div>
<div class="box mb-3"><h5>Change password</h5><form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="password"><div class="col-md-6"><label class="form-label">Current password</label><input type="password" class="form-control" name="current" required></div><div class="col-md-6"><label class="form-label">New password</label><input type="password" class="form-control" name="new" minlength="8" required></div><div class="col-12"><button class="btn btn-outline-primary">Update password</button></div></form></div>
<div class="box"><h5>Recent orders</h5><?php if ($recent): ?><div class="table-responsive"><table class="table tbl"><tbody><?php foreach ($recent as $o): ?><tr><td><a href="<?= url('customer/order.php?no=' . $o['order_no']) ?>"><?= e($o['order_no']) ?></a></td><td><?= d($o['created_at']) ?></td><td><?= badge($o['status']) ?></td><td class="text-end"><?= e(money($o['total'])) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="text-muted mb-0">No orders yet.</p><?php endif; ?></div></div></div></div>
<?php store_footer();
