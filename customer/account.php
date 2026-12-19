<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
$u = require_role('customer');
$err = '';
$profile = ['name' => $u['name'], 'phone' => $u['phone'] ?? '', 'address' => $u['address'] ?? '', 'city' => $u['city'] ?? ''];
if (is_post()) {
    if (($_POST['action'] ?? '') === 'profile') {
        $profile = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
        ];
        $name = $profile['name']; $phone = $profile['phone'];
        if ($name === '') $err = 'Name is required.'; elseif ($phone !== '' && !valid_phone($phone)) $err = 'Enter a valid phone number.';
        else {
            try { $image = save_upload($_FILES['profile_image'] ?? ['error' => UPLOAD_ERR_NO_FILE]); }
            catch (RuntimeException $ex) { $err = $ex->getMessage(); $image = null; }
            if ($err === '') {
                $data = ['name' => $name, 'phone' => $phone ?: null, 'address' => $profile['address'], 'city' => $profile['city']];
                if ($image) $data['profile_image'] = $image;
                elseif (!empty($_POST['remove_profile_image'])) $data['profile_image'] = null;
                update('users', $data, 'id = ?', [$u['id']]);
                if ($image || !empty($_POST['remove_profile_image'])) delete_upload($u['profile_image'] ?? null);
                flash('success', 'Profile saved.'); redirect('customer/account.php');
            }
        }
    } elseif (($_POST['action'] ?? '') === 'password') {
        if (!password_verify($_POST['current'] ?? '', $u['password_hash'])) $err = 'Current password is incorrect.';
        elseif ($e = strong_password($_POST['new'] ?? '')) $err = $e;
        else { update('users', ['password_hash' => password_hash($_POST['new'], PASSWORD_DEFAULT), 'password_reset_required' => 0], 'id = ?', [$u['id']]); flash('success', 'Password changed.'); redirect('customer/account.php'); }
    }
}
$stats = one("SELECT COUNT(*) n, COALESCE(SUM(total),0) s FROM orders WHERE customer_id = ? AND status <> 'cancelled'", [$u['id']]);
$recent = all('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC LIMIT 5', [$u['id']]);
store_header('Profile settings');
?>
<div class="container account-settings">
  <div class="crumbs"><a href="<?= url() ?>">Home</a> / Profile settings</div>
  <header class="settings-page-heading">
    <span class="settings-page-icon"><i class="bi bi-person-gear"></i></span>
    <div><h1>Profile settings</h1><p>Manage your personal details, delivery address and account security.</p></div>
  </header>
  <div class="row g-4">
    <div class="col-lg-4">
      <section class="box account-summary">
        <div class="account-summary-user">
          <?= user_avatar($u, 'account-summary-avatar') ?>
          <div><h2><?= e($u['name']) ?></h2><p><?= e($u['email']) ?></p></div>
        </div>
        <div class="account-summary-stats">
          <div><strong><?= (int)$stats['n'] ?></strong><span>Orders</span></div>
          <div><strong><?= e(money($stats['s'])) ?></strong><span>Total spent</span></div>
        </div>
        <div class="account-summary-links">
          <a class="btn btn-outline-primary" href="<?= url('customer/orders.php') ?>"><i class="bi bi-box-seam"></i> View orders</a>
          <a class="btn btn-outline-secondary" href="<?= url('wishlist.php') ?>"><i class="bi bi-heart"></i> Wishlist</a>
        </div>
      </section>
    </div>
    <div class="col-lg-8">
      <?php if ($err): ?><div class="alert alert-danger" role="alert"><?= e($err) ?></div><?php endif; ?>
      <section class="box settings-card mb-4">
        <header class="settings-card-heading"><span><i class="bi bi-person-lines-fill"></i></span><div><h2>Personal details</h2><p>Keep your contact and delivery information up to date.</p></div></header>
        <form method="post" enctype="multipart/form-data" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="profile">
          <div class="col-12"><label class="form-label" for="profile-image">Profile photo</label><input id="profile-image" type="file" class="form-control" name="profile_image" accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text">JPG, PNG, WebP or GIF; up to 4 MB.</div><?php if (!empty($u['profile_image'])): ?><div class="d-flex align-items-center gap-2 mt-2"><img src="<?= e(upload_url($u['profile_image'])) ?>" class="profile-photo-preview" alt="Current profile photo"><label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="remove_profile_image" value="1">Remove current photo</label></div><?php endif; ?></div>
          <div class="col-md-6"><label class="form-label" for="profile-name">Full name</label><input id="profile-name" class="form-control" name="name" value="<?= e($profile['name']) ?>" autocomplete="name" required></div>
          <div class="col-md-6"><label class="form-label" for="profile-email">Email address</label><input id="profile-email" type="email" class="form-control" value="<?= e($u['email']) ?>" readonly><div class="form-text">Used to sign in and receive order updates.</div></div>
          <div class="col-md-6"><label class="form-label" for="profile-phone">Phone number</label><input id="profile-phone" type="tel" class="form-control" name="phone" value="<?= e($profile['phone']) ?>" autocomplete="tel"></div>
          <div class="col-md-6"><label class="form-label" for="profile-city">City</label><input id="profile-city" class="form-control" name="city" value="<?= e($profile['city']) ?>" autocomplete="address-level2"></div>
          <div class="col-12"><label class="form-label" for="profile-address">Default delivery address</label><textarea id="profile-address" class="form-control" name="address" rows="3" autocomplete="street-address"><?= e($profile['address']) ?></textarea></div>
          <div class="col-12"><button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save changes</button></div>
        </form>
      </section>
      <section class="box settings-card mb-4">
        <header class="settings-card-heading"><span><i class="bi bi-shield-lock"></i></span><div><h2>Password &amp; security</h2><p>Choose a strong password to protect your account.</p></div></header>
        <form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="password">
          <div class="col-md-6"><label class="form-label" for="current-password">Current password</label><input id="current-password" type="password" class="form-control" name="current" autocomplete="current-password" required></div>
          <div class="col-md-6"><label class="form-label" for="new-password">New password</label><input id="new-password" type="password" class="form-control" name="new" minlength="8" autocomplete="new-password" aria-describedby="password-hint" required><div class="form-text" id="password-hint">At least 8 characters, including letters and numbers.</div></div>
          <div class="col-12"><button class="btn btn-outline-primary"><i class="bi bi-key me-1"></i>Update password</button></div>
        </form>
      </section>
    </div>
    <div class="col-12">
      <section class="box settings-card">
        <header class="settings-card-heading settings-orders-heading"><span><i class="bi bi-receipt"></i></span><div><h2>Recent orders</h2><p>Your latest purchases at a glance.</p></div><a class="btn btn-outline-primary btn-sm ms-auto" href="<?= url('customer/orders.php') ?>">View all orders</a></header>
        <?php if ($recent): ?><div class="table-responsive"><table class="table tbl align-middle mb-0"><thead><tr><th>Order</th><th>Date</th><th>Status</th><th class="text-end">Total</th></tr></thead><tbody><?php foreach ($recent as $o): ?><tr><td><a href="<?= url('customer/order.php?no=' . $o['order_no']) ?>"><?= e($o['order_no']) ?></a></td><td><?= d($o['created_at']) ?></td><td><?= badge($o['status']) ?></td><td class="text-end"><?= e(money($o['total'])) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="account-empty-orders"><i class="bi bi-bag"></i><strong>No orders yet</strong><span>Your completed purchases will appear here.</span><a href="<?= url('shop.php') ?>" class="btn btn-outline-primary btn-sm">Start shopping</a></div><?php endif; ?>
      </section>
    </div>
  </div>
</div>
<?php store_footer();
